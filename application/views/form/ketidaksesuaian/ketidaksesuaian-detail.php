<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Ketidaksesuaian Produk</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('ketidaksesuaian'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Proses Ketidaksesuaian
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_produksi = (string) ($ketidaksesuaian->status_produksi ?? '0');
    $status_spv = (string) ($ketidaksesuaian->status_spv ?? '0');

    $datetime = !empty($ketidaksesuaian->date) ? strtotime($ketidaksesuaian->date) : false;
    $formattedTime = !empty($ketidaksesuaian->waktu)
    ? date('H:i', strtotime($ketidaksesuaian->waktu))
    : '-';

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
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold">
                            <?= $datetime ? date('d-m-Y', $datetime) : '-'; ?>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold">
                            Shift <?= html_escape($ketidaksesuaian->shift ?? '-'); ?>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Pukul</div>
                        <div class="font-weight-bold">
                            <?= html_escape($formattedTime); ?>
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
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 30%;">Nama Produk</th>
                                <td><?= html_escape($ketidaksesuaian->nama_produk ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Uraian Ketidaksesuaian</th>
                                <td>
                                    <?= !empty($ketidaksesuaian->ketidaksesuaian) ? nl2br(html_escape($ketidaksesuaian->ketidaksesuaian)) : '-'; ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Analisis Penyebab / Kategori Bahaya</th>
                                <td>
                                    <?= !empty($ketidaksesuaian->penyebab) ? nl2br(html_escape($ketidaksesuaian->penyebab)) : '-'; ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tindakan / Disposisi</th>
                                <td>
                                    <?= !empty($ketidaksesuaian->tindakan) ? nl2br(html_escape($ketidaksesuaian->tindakan)) : '-'; ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Verifikasi</th>
                                <td>
                                    <?= !empty($ketidaksesuaian->verifikasi) ? nl2br(html_escape($ketidaksesuaian->verifikasi)) : '-'; ?>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Catatan</th>
                                <td>
                                    <?= !empty($ketidaksesuaian->catatan) ? nl2br(html_escape($ketidaksesuaian->catatan)) : 'Tidak ada'; ?>
                                </td>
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
                            <td><?= html_escape($ketidaksesuaian->username ?? '-'); ?></td>
                            <td class="text-center">
                                <?= $fmt($ketidaksesuaian->created_at ?? null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Produksi</b></td>
                            <td class="text-center">
                                <?= $status_produksi_badge[$status_produksi] ?? $status_produksi_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_produksi !== '0' ? html_escape($ketidaksesuaian->nama_produksi ?? '-') : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_produksi !== '0' ? $fmt($ketidaksesuaian->tgl_update_produksi ?? null) : '-'; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Supervisor</b></td>
                            <td class="text-center">
                                <?= $status_spv_badge[$status_spv] ?? $status_spv_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_spv !== '0' ? html_escape($ketidaksesuaian->nama_spv ?? '-') : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_spv !== '0' ? $fmt($ketidaksesuaian->tgl_update_spv ?? null) : '-'; ?>
                            </td>
                        </tr>

                        <?php if ($status_produksi === '2' || !empty($ketidaksesuaian->catatan_produksi)): ?>
                            <tr>
                                <th class="bg-light">Catatan Produksi</th>
                                <td colspan="3">
                                    <?= !empty($ketidaksesuaian->catatan_produksi) ? nl2br(html_escape($ketidaksesuaian->catatan_produksi)) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php if ($status_spv === '2' || !empty($ketidaksesuaian->catatan_spv)): ?>
                            <tr>
                                <th class="bg-light">Catatan Supervisor</th>
                                <td colspan="3">
                                    <?= !empty($ketidaksesuaian->catatan_spv) ? nl2br(html_escape($ketidaksesuaian->catatan_spv)) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
