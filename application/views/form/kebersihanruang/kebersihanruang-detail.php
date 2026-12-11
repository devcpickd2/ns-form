<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Kebersihan Ruang Produksi</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('kebersihanruang'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Kebersihan Ruang Produksi
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $details = json_decode($kebersihanruang->detail ?? '', true);
    $status_produksi = (string) ($kebersihanruang->status_produksi ?? '0');
    $status_spv = (string) ($kebersihanruang->status_spv ?? '0');
    $fmt = function ($tgl) {
        return !empty($tgl) ? date('d-m-Y H:i', strtotime($tgl)) : '-';
    };

    $kondisiMap = [
        '0' => 'Bersih',
        '1' => 'Berdebu',
        '2' => 'Basah',
        '3' => 'Pecah/Retak',
        '4' => 'Sisa produksi (terigu/produk)',
        '5' => 'Noda (tinta, karat)',
        '6' => 'Pertumbuhan mikroorganisme (jamur/bau busuk)',
    ];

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
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold">
                            <?= !empty($kebersihanruang->date) ? date('d-m-Y', strtotime($kebersihanruang->date)) : '-'; ?>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold">
                            Shift <?= html_escape($kebersihanruang->shift ?? '-'); ?>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Lokasi</div>
                        <div class="font-weight-bold">
                            <?= html_escape($kebersihanruang->lokasi ?? '-'); ?>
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
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Bagian</th>
                                <th>Kondisi</th>
                                <th>Problem</th>
                                <th>Tindakan Koreksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($details) && is_array($details)): ?>
                            <?php foreach ($details as $i => $row): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1; ?></td>
                                    <td><?= html_escape($row['bagian'] ?? '-'); ?></td>
                                    <td>
                                        <?php
                                        $kodeList = array_filter(array_map('trim', explode(',', (string) ($row['kondisi'] ?? ''))), 'strlen');
                                        if (empty($kodeList)) {
                                            echo '-';
                                        }
                                        foreach ($kodeList as $k) {
                                            $k      = strtolower($k);
                                            $bersih = in_array($k, ['0', 'bersih'], true);
                                            $teks   = $bersih ? 'Bersih' : ($kondisiMap[$k] ?? $k);
                                            echo '<span class="nilai-pill ' . ($bersih ? 'is-ok' : 'is-out') . ' mb-1" style="white-space:normal;">'
                                            . html_escape($teks) . '</span> ';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?= !empty($row['problem']) ? nl2br(html_escape($row['problem'])) : '-'; ?>
                                    </td>
                                    <td>
                                        <?= !empty($row['tindakan']) ? nl2br(html_escape($row['tindakan'])) : '-'; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Tidak ada data detail
                                </td>
                            </tr>
                        <?php endif; ?>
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
                        <td class="text-center">
                            <span class="badge badge-info">Created</span>
                        </td>
                        <td><?= html_escape($kebersihanruang->username ?? '-'); ?></td>
                        <td class="text-center">
                            <?= $fmt($kebersihanruang->created_at ?? null); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><b>Produksi</b></td>
                        <td class="text-center">
                            <?= $status_produksi_badge[$status_produksi] ?? $status_produksi_badge['0']; ?>
                        </td>
                        <td>
                            <?= $status_produksi === '1' ? html_escape($kebersihanruang->nama_produksi ?? '-') : '-'; ?>
                        </td>
                        <td class="text-center">
                            <?= $status_produksi !== '0' ? $fmt($kebersihanruang->tgl_update_produksi ?? null) : '-'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td><b>Supervisor</b></td>
                        <td class="text-center">
                            <?= $status_spv_badge[$status_spv] ?? $status_spv_badge['0']; ?>
                        </td>
                        <td>
                            <?= $status_spv !== '0' ? html_escape($kebersihanruang->nama_spv ?? '-') : '-'; ?>
                        </td>
                        <td class="text-center">
                            <?= $status_spv !== '0' ? $fmt($kebersihanruang->tgl_update_spv ?? null) : '-'; ?>
                        </td>
                    </tr>

                    <?php if ($status_produksi === '2' || !empty($kebersihanruang->catatan_produksi)): ?>
                        <tr>
                            <th class="bg-light">Catatan Produksi</th>
                            <td colspan="3">
                                <?= !empty($kebersihanruang->catatan_produksi) ? nl2br(html_escape($kebersihanruang->catatan_produksi)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($status_spv === '2' || !empty($kebersihanruang->catatan_spv)): ?>
                        <tr>
                            <th class="bg-light">Catatan Supervisor</th>
                            <td colspan="3">
                                <?= !empty($kebersihanruang->catatan_spv) ? nl2br(html_escape($kebersihanruang->catatan_spv)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>