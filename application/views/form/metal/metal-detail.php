<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Pemeriksaan Metal Detector</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('metal'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Metal Detector
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_produksi = (string) ($metal->status_produksi ?? '0');
    $status_spv = (string) ($metal->status_spv ?? '0');

    $fmt = function ($tgl) {
        return !empty($tgl) ? date('d-m-Y H:i', strtotime($tgl)) : '-';
    };

    $datetime = !empty($metal->date_metal) ? date('d-m-Y', strtotime($metal->date_metal)) : '-';
    $timing = !empty($metal->time) ? date('H:i', strtotime($metal->time)) : '-';

    function tampilkanIkon($nilai) {
        if ($nilai === null || $nilai === '') {
            return '<span class="text-muted font-weight-bold">-</span>';
        }

        if ($nilai == 'terdeteksi') {
            return '<span class="text-success font-weight-bold">&#10004;</span>';
        }

        return '<span class="text-danger font-weight-bold">&#10006;</span>';
    }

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
                        <div class="font-weight-bold"><?= $datetime; ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Waktu</div>
                        <div class="font-weight-bold"><?= $timing; ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold"><?= html_escape($metal->shift ?? '-'); ?></div>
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
                    <table class="table table-bordered mb-4">
                        <tbody>
                            <tr>
                                <th class="bg-light" width="25%">Jenis Produk</th>
                                <td><?= html_escape($metal->nama_produk ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kode Produksi</th>
                                <td><?= html_escape($metal->kode_produksi ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">No. Program</th>
                                <td><?= html_escape($metal->no_program ?? '-'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php
                $ikon = function ($nilai, $label) {
                    $ok = ($nilai === 'terdeteksi');
                    return '<span class="simbol-badge ' . ($ok ? 'is-ok' : 'is-out') . '" title="' . html_escape($label . ': ' . ($ok ? 'Terdeteksi' : 'Tidak terdeteksi')) . '">'
                    . '<i class="fas fa-' . ($ok ? 'check' : 'times') . '"></i></span>';
                };

// prefix kolom => [label, kolom standar]
                $baris_metal = [
                    'fe'    => ['Fe', $metal->std_fe ?? '-'],
                    'nonfe' => ['Non Fe', $metal->std_nonfe ?? '-'],
                    'sus'   => ['SUS 316', $metal->std_sus316 ?? '-'],
                ];
                ?>
                <div class="table-responsive">
                    <table class="table table-bordered text-center mb-4">
                        <thead>
                            <tr>
                                <th>STD. Spesimen</th>
                                <th>Deteksi Depan</th>
                                <th>Deteksi Tengah</th>
                                <th>Deteksi Belakang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($baris_metal as $prefix => $m): ?>
                                <tr>
                                    <th class="text-left"><?= $m[0] ?> (<?= html_escape($m[1]); ?>)</th>
                                    <td><?= $ikon($metal->{$prefix . '_d'}, $m[0] . ' Depan'); ?></td>
                                    <td><?= $ikon($metal->{$prefix . '_t'}, $m[0] . ' Tengah'); ?></td>
                                    <td><?= $ikon($metal->{$prefix . '_b'}, $m[0] . ' Belakang'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th class="bg-light" width="25%">Keterangan</th>
                            <td><?= !empty($metal->keterangan) ? nl2br(html_escape($metal->keterangan)) : 'Tidak ada'; ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Catatan</th>
                            <td><?= !empty($metal->catatan_metal) ? nl2br(html_escape($metal->catatan_metal)) : 'Tidak ada'; ?></td>
                        </tr>
                    </tbody>
                </table>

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
                            <td><?= html_escape($metal->username_1 ?? '-'); ?></td>
                            <td class="text-center">
                                <?= $fmt($metal->created_at ?? null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Produksi</b></td>
                            <td class="text-center">
                                <?= $status_produksi_badge[$status_produksi] ?? $status_produksi_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_produksi === '1' ? html_escape($metal->nama_produksi_metal ?? '-') : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_produksi !== '0' ? $fmt($metal->tgl_update_produksi ?? null) : '-'; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Supervisor</b></td>
                            <td class="text-center">
                                <?= $status_spv_badge[$status_spv] ?? $status_spv_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_spv !== '0' ? html_escape($metal->nama_spv ?? '-') : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_spv !== '0' ? $fmt($metal->tgl_update_spv ?? null) : '-'; ?>
                            </td>
                        </tr>

                        <?php if ($status_produksi === '2' || !empty($metal->catatan_produksi)): ?>
                            <tr>
                                <th class="bg-light">Catatan Produksi</th>
                                <td colspan="3">
                                    <?= !empty($metal->catatan_produksi) ? nl2br(html_escape($metal->catatan_produksi)) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php if ($status_spv === '2' || !empty($metal->catatan_spv)): ?>
                            <tr>
                                <th class="bg-light">Catatan Supervisor</th>
                                <td colspan="3">
                                    <?= !empty($metal->catatan_spv) ? nl2br(html_escape($metal->catatan_spv)) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>