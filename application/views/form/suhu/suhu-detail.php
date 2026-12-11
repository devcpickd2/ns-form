<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Pemeriksaan Suhu Ruang</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('suhu'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Suhu Ruang
                </a>
            </li> 
        </ol>
    </nav>

    <?php
    $lokasi_data = json_decode($suhu->lokasi, true);
    $spv_st      = (string) $suhu->status_spv;
    $prod_ok     = ((string) $suhu->status_produksi === '1');

    // Standar per lokasi: [min, max]
    $standar = [
        'Ruang Produksi'     => ['suhu' => [20, 30], 'rh' => [40, 70]],
        'Area Packing'       => ['suhu' => [20, 30], 'rh' => [40, 70]],
        'Gudang Finish Good' => ['suhu' => [28, 36], 'rh' => [40, 80]],
    ];

    $is_out = function ($nilai, $range) {
        return $range && is_numeric($nilai) && ($nilai < $range[0] || $nilai > $range[1]);
    };

    $pill = function ($nilai, $unit, $range) use ($is_out) {
        $out   = $is_out($nilai, $range);
        $title = $out ? ' title="Di luar standar (' . $range[0] . ' - ' . $range[1] . ' ' . $unit . ')"' : '';
        return '<span class="nilai-pill' . ($out ? ' is-out' : '') . '"' . $title . '>' . html_escape($nilai) . ' ' . $unit . '</span>';
    };

    $fmt = function ($tgl) {
        return !empty($tgl) ? date('d-m-Y H:i', strtotime($tgl)) : '-';
    };

    if ($spv_st === '1') {
        $spv_badge = '<span class="badge badge-success">Verified</span>';
    } elseif ($spv_st === '2') {
        $spv_badge = '<span class="badge badge-danger">Revisi</span>';
    } else {
        $spv_badge = '<span class="badge badge-secondary">Created</span>';
    }
    ?>
    <div id="detailContent">
        <!-- INFO UMUM -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-thermometer-half mr-1"></i> Pemeriksaan Suhu Ruang
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-2">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold"><?= date('d-m-Y', strtotime($suhu->date)); ?></div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold">Shift <?= html_escape($suhu->shift); ?></div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="text-muted small">Pukul</div>
                        <div class="font-weight-bold"><?= date('H:i', strtotime($suhu->pukul)); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- HASIL PENGUKURAN -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">Hasil Pengukuran</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-3">
                        <thead class="thead-light text-center">
                            <tr>
                                <th style="width:50%">Lokasi</th>
                                <th>Suhu (°C)</th>
                                <th>RH (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                         <?php if (is_array($lokasi_data) && !empty($lokasi_data)): ?>
                         <?php foreach ($lokasi_data as $lok): ?>
                            <?php
                            $nama = $lok['nama'] ?? '-';
                            $suhu = $lok['suhu'] ?? '-';
                            $rh   = $lok['rh'] ?? '-';
                            $std  = $standar[$nama] ?? ['suhu' => null, 'rh' => null];
                            $row_out = $is_out($suhu, $std['suhu']) || $is_out($rh, $std['rh']);
                            ?>
                            <tr class="<?= $row_out ? 'row-out' : '' ?>">
                                <td><i class="fas fa-map-marker-alt lokasi-icon mr-1"></i><?= html_escape($nama); ?></td>
                                <td class="text-center"><?= $pill($suhu, '&deg;C', $std['suhu']); ?></td>
                                <td class="text-center"><?= $pill($rh, '%', $std['rh']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center"><em>Format lokasi tidak valid</em></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <table class="table table-bordered mb-0">
            <tr>
                <th class="bg-light" style="width:20%">Keterangan</th>
                <td><?= !empty($suhu->keterangan) ? html_escape($suhu->keterangan) : 'Tidak ada'; ?></td>
            </tr>
            <tr>
                <th class="bg-light">Catatan</th>
                <td><?= !empty($suhu->catatan) ? html_escape($suhu->catatan) : 'Tidak ada'; ?></td>
            </tr>
        </table>
    </div>
</div>
</div>
<!-- VERIFIKASI -->
<div class="card shadow mb-4">
    <div class="card-header font-weight-bold">Verifikasi</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="thead-light text-center">
                    <tr>
                        <th style="width:20%">Peran</th>
                        <th style="width:20%">Status</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><b>QC</b></td>
                        <td class="text-center"><span class="badge badge-info">Dibuat</span></td>
                        <td><?= html_escape($suhu->username); ?></td>
                        <td class="text-center"><?= $fmt($suhu->created_at ?? null); ?></td>
                    </tr>
                    <tr>
                        <td><b>Produksi</b></td>
                        <td class="text-center">
                            <?= $prod_ok
                            ? '<span class="badge badge-success">Disetujui</span>'
                            : '<span class="badge badge-secondary">Belum</span>'; ?>
                        </td>
                        <td><?= $prod_ok ? html_escape($suhu->nama_produksi) : '-'; ?></td>
                        <td class="text-center"><?= $prod_ok ? $fmt($suhu->tgl_update_produksi) : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><b>Supervisor</b></td>
                        <td class="text-center"><?= $spv_badge; ?></td>
                        <td><?= $spv_st !== '0' ? html_escape($suhu->nama_spv) : '-'; ?></td>
                        <td class="text-center"><?= $spv_st !== '0' ? $fmt($suhu->tgl_update_spv) : '-'; ?></td>
                    </tr>
                    <?php if ($spv_st === '2' || !empty($suhu->catatan_spv)): ?>
                        <tr>
                            <td><b>Catatan SPV</b></td>
                            <td colspan="3"><?= !empty($suhu->catatan_spv) ? html_escape($suhu->catatan_spv) : 'Tidak ada'; ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>