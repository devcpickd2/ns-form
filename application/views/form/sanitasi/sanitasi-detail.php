<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Pemeriksaan Sanitasi</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('sanitasi'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Sanitasi
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $area_data = json_decode($sanitasi->area ?? '', true);
    $status_produksi = (string) ($sanitasi->status_produksi ?? '0');
    $status_spv = (string) ($sanitasi->status_spv ?? '0');

    $fmt = function ($tgl) {
        return !empty($tgl) ? date('d-m-Y H:i', strtotime($tgl)) : '-';
    };

    $status_produksi_badge = [
        '0' => '<span class="badge badge-secondary">Created</span>',
        '1' => '<span class="badge badge-success">Checked</span>',
        '2' => '<span class="badge badge-danger">Re-Check</span>',
    ];

    $status_spv_badge = [
        '0' => '<span class="badge badge-secondary">Created</span>',
        '1' => '<span class="badge badge-success">Verified</span>',
        '2' => '<span class="badge badge-danger">Revision</span>',
    ];
    ?>

    <div id="detailContent">
        <!-- INFORMASI PEMERIKSAAN -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-info-circle mr-1"></i> Informasi Pemeriksaan
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-2">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold">
                            <?= !empty($sanitasi->date) ? date('d-m-Y', strtotime($sanitasi->date)) : '-'; ?>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold">
                            Shift <?= html_escape($sanitasi->shift ?? '-'); ?>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="text-muted small">Pukul</div>
                        <div class="font-weight-bold">
                            <?= !empty($sanitasi->waktu) ? date('H:i', strtotime($sanitasi->waktu)) : '-'; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- HASIL PEMERIKSAAN -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-clipboard-check mr-1"></i> Hasil Pemeriksaan
            </div>
            <div class="card-body">
                <div class="card-body">
                    <?php
    // Standar Hand Basin
                    if (($sanitasi->std_handbasin ?? '') == 'Sesuai') {
                        $html_standar = '<span class="nilai-pill is-ok"><i class="fas fa-check mr-1"></i>Sesuai</span>';
                    } else {
                        $html_standar = '<span class="nilai-pill is-out"><i class="fas fa-times mr-1"></i>Tidak Sesuai</span>';
                    }

    // Bukti Hand Basin
                    if (!empty($sanitasi->hand_basin)) {
                        $url_foto = base_url('uploads/' . rawurlencode(basename($sanitasi->hand_basin)));
                        $ext      = strtolower(pathinfo($sanitasi->hand_basin, PATHINFO_EXTENSION));

                        if ($ext === 'pdf') {
                            $isi_thumb = '<i class="fas fa-file-pdf"></i>';
                        } else {
                            $isi_thumb = '<img src="' . $url_foto . '" alt="Aktual Hand Basin" loading="lazy">';
                        }

                        $html_handbasin = '<a href="' . $url_foto . '" target="_blank" rel="noopener noreferrer" class="thumb-file" title="Lihat file">' . $isi_thumb . '</a>';
                    } else {
                        $html_handbasin = '-';
                    }
                    ?>

                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width:30%">Standar Hand Basin</th>
                                <td><?= $html_standar; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Bukti Hand Basin</th>
                                <td><?= $html_handbasin; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Keterangan</th>
                                <td><?= !empty($sanitasi->keterangan) ? html_escape($sanitasi->keterangan) : 'Tidak ada'; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Catatan</th>
                                <td><?= !empty($sanitasi->catatan) ? html_escape($sanitasi->catatan) : 'Tidak ada'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- VERIFIKASI -->
    <div class="card shadow mb-4">
        <div class="card-header font-weight-bold">
            <i class="fas fa-user-check mr-1"></i> Verifikasi
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="thead-light text-center">
                        <tr>
                            <th>Peran</th>
                            <th>Status</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><b>QC</b></td>
                            <td class="text-center"><span class="badge badge-info">Created</span></td>
                            <td><?= html_escape($sanitasi->username ?? '-'); ?></td>
                            <td class="text-center"><?= $fmt($sanitasi->created_at ?? null); ?></td>
                        </tr>
                        <tr>
                            <td><b>Produksi</b></td>
                            <td class="text-center">
                                <?= $status_produksi_badge[$status_produksi] ?? $status_produksi_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_produksi === '1' ? html_escape($sanitasi->nama_produksi ?? '-') : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_produksi !== '0' ? $fmt($sanitasi->tgl_update_produksi ?? null) : '-'; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Supervisor</b></td>
                            <td class="text-center">
                                <?= $status_spv_badge[$status_spv] ?? $status_spv_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_spv !== '0' ? html_escape($sanitasi->nama_spv ?? '-') : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_spv !== '0' ? $fmt($sanitasi->tgl_update_spv ?? null) : '-'; ?>
                            </td>
                        </tr>
                        <?php if ($status_produksi === '2' || !empty($sanitasi->catatan_produksi)): ?>
                            <tr>
                                <th>Catatan Produksi</th>
                                <td colspan="3">
                                    <?= !empty($sanitasi->catatan_produksi) ? html_escape($sanitasi->catatan_produksi) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php if ($status_spv === '2' || !empty($sanitasi->catatan_spv)): ?>
                            <tr>
                                <th>Catatan Supervisor</th>
                                <td colspan="3">
                                    <?= !empty($sanitasi->catatan_spv) ? html_escape($sanitasi->catatan_spv) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
