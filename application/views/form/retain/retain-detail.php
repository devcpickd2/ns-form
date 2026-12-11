<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Retain Sample Report</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('retain'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Retain Sample Report
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_spv = (string) ($retain->status_spv ?? '0');

    $status_spv_badge = [
        '0' => '<span class="badge badge-secondary">Created</span>',
        '1' => '<span class="badge badge-success">Verified</span>',
        '2' => '<span class="badge badge-danger">Revision</span>',
    ];

    $tanggal = !empty($retain->date)
    ? date('d-m-Y', strtotime($retain->date))
    : '-';

    $best_before = !empty($retain->best_before)
    ? date('d-m-Y', strtotime($retain->best_before))
    : '-';

    $tanggal_spv = !empty($retain->tgl_update_spv)
    ? date('d-m-Y H:i', strtotime($retain->tgl_update_spv))
    : '-';
    ?>

    <div id="detailContent">

        <!-- Informasi Pemeriksaan -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-info-circle mr-1"></i> Informasi Pemeriksaan
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold"><?= html_escape($tanggal); ?></div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Plant</div>
                        <div class="font-weight-bold"><?= !empty($retain->plant) ? html_escape($retain->plant) : '-'; ?></div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Sample Type</div>
                        <div class="font-weight-bold"><?= !empty($retain->sample_type) ? html_escape($retain->sample_type) : '-'; ?></div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Sample Storage</div>
                        <div class="font-weight-bold"><?= !empty($retain->sample_storage) ? html_escape($retain->sample_storage) : '-'; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hasil Pemeriksaan -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-clipboard-check mr-1"></i> Hasil Pemeriksaan
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="25%">Production Code</th>
                                <td><?= !empty($retain->kode_produksi) ? nl2br(html_escape($retain->kode_produksi)) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>Best Before</th>
                                <td><?= html_escape($best_before); ?></td>
                            </tr>
                            <tr>
                                <th>Quantity</th>
                                <td><?= ($retain->quantity ?? '') !== '' ? html_escape($retain->quantity) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td><?= !empty($retain->deskripsi) ? nl2br(html_escape($retain->deskripsi)) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>Remarks</th>
                                <td><?= !empty($retain->remark) ? nl2br(html_escape($retain->remark)) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>Catatan</th>
                                <td><?= !empty($retain->catatan) ? nl2br(html_escape($retain->catatan)) : 'Tidak ada'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Verifikasi -->
    <div class="card shadow mb-4">
        <div class="card-header font-weight-bold">
            <i class="fas fa-user-check mr-1"></i> Verifikasi
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="thead-light text-center">
                        <tr>
                            <th width="20%">Peran</th>
                            <th width="20%">Status</th>
                            <th width="30%">Nama</th>
                            <th width="30%">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>QC</td>
                            <td><span class="badge badge-success">Created</span></td>
                            <td><?= !empty($retain->username) ? html_escape($retain->username) : '-'; ?></td>
                            <td><?= !empty($retain->created_at) ? date('d-m-Y H:i', strtotime($retain->created_at)) : '-'; ?></td>
                        </tr>
                        <tr>
                            <td>Supervisor</td>
                            <td><?= $status_spv_badge[$status_spv] ?? '<span class="badge badge-secondary">Created</span>'; ?></td>
                            <td><?= !empty($retain->nama_spv) ? html_escape($retain->nama_spv) : '-'; ?></td>
                            <td><?= $status_spv !== '0' ? html_escape($tanggal_spv) : '-'; ?></td>
                        </tr>
                        <?php if ($status_spv === '2' || !empty($retain->catatan_spv)): ?>
                            <tr>
                                <td colspan="4">
                                    <strong>Catatan Supervisor:</strong><br>
                                    <?= !empty($retain->catatan_spv) ? nl2br(html_escape($retain->catatan_spv)) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>