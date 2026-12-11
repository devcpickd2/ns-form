<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Kondisi Kerja Selama Produksi</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? html_escape($_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search'))) : base_url('kondisikerja'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Kondisi Kerja Selama Produksi
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_produksi = (string) ($kondisikerja->status_produksi ?? '0');
    $status_spv = (string) ($kondisikerja->status_spv ?? '0');

    $fmt = function ($tgl, $format = 'd-m-Y H:i') {
        return !empty($tgl) ? date($format, strtotime($tgl)) : '-';
    };

    $nilai_keterangan = [
        '1' => 'Berdebu',
        '2' => 'Basah, ada genangan air',
        '3' => 'Sisa produksi (remah-remah roti, tepung, sisa adonan)',
        '4' => 'Kosmetik',
        '5' => 'Pertumbuhan Mikroorganisme (jamur, bau busuk, biofilm)',
        '6' => 'Kontak / kontaminasi material non halal',
        '7' => 'Higiene karyawan tidak sesuai GMP',
        '✓' => 'Ok, Sesuai SSOP, bersih, bebas najis / material non halal',
        'X' => 'Tidak Ok, tidak sesuai SSOP',
        '-' => 'Tidak ada / Tidak digunakan'
    ];

    $tampilkan_kondisi = function ($nilai) use ($nilai_keterangan) {
        $nilai = (string) ($nilai ?? '');
        return html_escape($nilai_keterangan[$nilai] ?? ($nilai !== '' ? $nilai : '-'));
    };

    $status_produksi_badge = [
        '0' => '<span class="badge badge-secondary">Created</span>',
        '1' => '<span class="badge badge-success">Checked</span>',
        '2' => '<span class="badge badge-danger">Re-Check</span>'
    ];

    $status_spv_badge = [
        '0' => '<span class="badge badge-secondary">Created</span>',
        '1' => '<span class="badge badge-success">Verified</span>',
        '2' => '<span class="badge badge-danger">Revision</span>'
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
                    <div class="col-md-3 mb-2">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold">
                            <?= $fmt($kondisikerja->date ?? null, 'd-m-Y'); ?>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold">
                            Shift <?= html_escape($kondisikerja->shift ?? '-'); ?>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="text-muted small">Pukul</div>
                        <div class="font-weight-bold">
                            <?= $fmt($kondisikerja->waktu ?? null, 'H:i'); ?>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="text-muted small">Area</div>
                        <div class="font-weight-bold">
                            Shift <?= html_escape($kondisikerja->area ?? '-'); ?>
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
                    <table class="table table-bordered mb-0">
                        <thead class="thead-light text-center">
                            <tr>
                                <th style="width: 20%;">Item</th>
                                <th style="width: 30%;">Kondisi</th>
                                <th style="width: 25%;">Problem</th>
                                <th style="width: 25%;">Tindakan Koreksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th class="bg-light">Higiene Karyawan</th>
                                <td><?= $tampilkan_kondisi($kondisikerja->kondisi_higiene ?? ''); ?></td>
                                <td><?= !empty($kondisikerja->problem_higiene) ? nl2br(html_escape($kondisikerja->problem_higiene)) : '-'; ?></td>
                                <td><?= !empty($kondisikerja->tindakan_higiene) ? nl2br(html_escape($kondisikerja->tindakan_higiene)) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kebersihan Area</th>
                                <td><?= $tampilkan_kondisi($kondisikerja->kondisi_kebersihan ?? ''); ?></td>
                                <td><?= !empty($kondisikerja->problem_kebersihan) ? nl2br(html_escape($kondisikerja->problem_kebersihan)) : '-'; ?></td>
                                <td><?= !empty($kondisikerja->tindakan_kebersihan) ? nl2br(html_escape($kondisikerja->tindakan_kebersihan)) : '-'; ?></td>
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
                            <td class="text-center">
                                <span class="badge badge-info">Created</span>
                            </td>
                            <td><?= html_escape($kondisikerja->username ?? '-'); ?></td>
                            <td class="text-center">
                                <?= $fmt($kondisikerja->created_at ?? null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Produksi</b></td>
                            <td class="text-center">
                                <?= $status_produksi_badge[$status_produksi] ?? $status_produksi_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_produksi !== '0' ? html_escape($kondisikerja->nama_produksi ?? '-') : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_produksi !== '0' ? $fmt($kondisikerja->tgl_update_produksi ?? null) : '-'; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Supervisor</b></td>
                            <td class="text-center">
                                <?= $status_spv_badge[$status_spv] ?? $status_spv_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_spv !== '0' ? html_escape($kondisikerja->nama_spv ?? '-') : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_spv !== '0' ? $fmt($kondisikerja->tgl_update_spv ?? null) : '-'; ?>
                            </td>
                        </tr>

                        <?php if ($status_produksi === '2' || !empty($kondisikerja->catatan_produksi)): ?>
                            <tr>
                                <th>Catatan Produksi</th>
                                <td colspan="3">
                                    <?= !empty($kondisikerja->catatan_produksi) ? nl2br(html_escape($kondisikerja->catatan_produksi)) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php if ($status_spv === '2' || !empty($kondisikerja->catatan_spv)): ?>
                            <tr>
                                <th>Catatan Supervisor</th>
                                <td colspan="3">
                                    <?= !empty($kondisikerja->catatan_spv) ? nl2br(html_escape($kondisikerja->catatan_spv)) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>