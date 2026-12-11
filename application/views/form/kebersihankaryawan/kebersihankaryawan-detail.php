<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Kebersihan Karyawan</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('kebersihankaryawan'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Kebersihan Karyawan
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $fmt = function ($tgl) {
        return !empty($tgl) ? date('d-m-Y H:i', strtotime($tgl)) : '-';
    };

    $status_spv = (string) ($kebersihankaryawan->status_spv ?? '0');
    $status_produksi = (string) ($kebersihankaryawan->status_produksi ?? '0');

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

    $hasil_pemeriksaan = [
        'Seragam'         => $kebersihankaryawan->seragam ?? '',
        'Apron'           => $kebersihankaryawan->apron ?? '',
        'Tangan dan Kuku' => $kebersihankaryawan->tangan_kuku ?? '',
        'Kosmetik'        => $kebersihankaryawan->kosmetik ?? '',
        'Perhiasan'       => $kebersihankaryawan->perhiasan ?? '',
        'Masker'          => $kebersihankaryawan->masker ?? '',
        'Topi / Hairnet'  => $kebersihankaryawan->topi_hairnet ?? '',
        'Sepatu Kerja'    => $kebersihankaryawan->sepatu ?? '',
    ];

    $simbol_hasil = function ($nilai) {
        $nilai = trim((string) $nilai);

        if (in_array($nilai, ['✔', '✔️', '✓', 'Ok', 'OK', 'Sesuai'])) {
            return '<span class="text-success"><i class="fas fa-check-circle mr-1"></i> Ok</span>';
        }

        if (in_array($nilai, ['❌', '✘', 'X', 'Tidak Ok', 'Tidak OK', 'Tidak Sesuai'])) {
            return '<span class="text-danger"><i class="fas fa-times-circle mr-1"></i> Tidak Ok</span>';
        }

        if (in_array($nilai, ['−', '-', '–', 'Tidak Ada', 'Tidak Digunakan'])) {
            return '<span class="text-secondary"><i class="fas fa-minus-circle mr-1"></i> Tidak Ada / Tidak Digunakan</span>';
        }

        return !empty($nilai) ? html_escape($nilai) : '-';
    };
    ?>

    <div id="detailContent">
        <!-- INFORMASI PEMERIKSAAN -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-info-circle mr-1"></i> Informasi Pemeriksaan
            </div>

            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold">
                            <?= !empty($kebersihankaryawan->date)
                            ? date('d-m-Y', strtotime($kebersihankaryawan->date))
                            : '-'; ?>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold">
                            Shift <?= html_escape($kebersihankaryawan->shift ?? '-'); ?>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="text-muted small">Nama Karyawan</div>
                        <div class="font-weight-bold">
                            <?= html_escape($kebersihankaryawan->nama ?? '-'); ?>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="text-muted small">Bagian</div>
                        <div class="font-weight-bold">
                            <?= html_escape($kebersihankaryawan->bagian ?? '-'); ?>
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
                    <table class="table table-bordered mb-3">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width: 8%;">No</th>
                                <th style="width: 45%;">Keterangan</th>
                                <th>Hasil</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($hasil_pemeriksaan as $label => $nilai): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?>.</td>
                                    <td><?= html_escape($label); ?></td>
                                    <td><?= $simbol_hasil($nilai); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th class="bg-light" style="width: 25%;">Tindakan Koreksi</th>
                            <td>
                                <?= !empty($kebersihankaryawan->tindakan)
                                ? nl2br(html_escape($kebersihankaryawan->tindakan))
                                : 'Tidak ada'; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Catatan</th>
                            <td>
                                <?= !empty($kebersihankaryawan->catatan)
                                ? nl2br(html_escape($kebersihankaryawan->catatan))
                                : 'Tidak ada'; ?>
                            </td>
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
                            <td><?= html_escape($kebersihankaryawan->username ?? '-'); ?></td>
                            <td class="text-center">
                                <?= $fmt($kebersihankaryawan->created_at ?? null); ?>
                            </td>
                        </tr>

                        <tr>
                            <td><b>Produksi</b></td>
                            <td class="text-center">
                                <?= $status_produksi_badge[$status_produksi]
                                ?? $status_produksi_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_produksi === '1'
                                ? html_escape($kebersihankaryawan->nama_produksi ?? '-')
                                : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_produksi !== '0'
                                ? $fmt($kebersihankaryawan->tgl_update_produksi ?? null)
                                : '-'; ?>
                            </td>
                        </tr>

                        <tr>
                            <td><b>Supervisor</b></td>
                            <td class="text-center">
                                <?= $status_spv_badge[$status_spv]
                                ?? $status_spv_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_spv !== '0'
                                ? html_escape($kebersihankaryawan->nama_spv ?? '-')
                                : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_spv !== '0'
                                ? $fmt($kebersihankaryawan->tgl_update_spv ?? null)
                                : '-'; ?>
                            </td>
                        </tr>

                        <?php if ($status_produksi === '2' || !empty($kebersihankaryawan->catatan_produksi)): ?>
                            <tr>
                                <th class="bg-light">Catatan Produksi</th>
                                <td colspan="3">
                                    <?= !empty($kebersihankaryawan->catatan_produksi)
                                    ? nl2br(html_escape($kebersihankaryawan->catatan_produksi))
                                    : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php if ($status_spv === '2' || !empty($kebersihankaryawan->catatan_spv)): ?>
                            <tr>
                                <th class="bg-light">Catatan Supervisor</th>
                                <td colspan="3">
                                    <?= !empty($kebersihankaryawan->catatan_spv)
                                    ? nl2br(html_escape($kebersihankaryawan->catatan_spv))
                                    : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
