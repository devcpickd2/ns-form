<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Data Pemusnahan Barang / Produk</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('pemusnahan'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Data Pemusnahan Barang / Produk
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_spv = (string) ($pemusnahan->status_spv ?? '0');

    $status_spv_badge = [
        '0' => '<span class="badge badge-secondary">Created</span>',
        '1' => '<span class="badge badge-success">Verified</span>',
        '2' => '<span class="badge badge-danger">Revision</span>',
    ];

    $tanggal = !empty($pemusnahan->date)
    ? date('d-m-Y', strtotime($pemusnahan->date))
    : '-';

    $best_before = !empty($pemusnahan->best_before)
    ? date('d-m-Y', strtotime($pemusnahan->best_before))
    : '-';

    $tanggal_spv = !empty($pemusnahan->tgl_update_spv)
    ? date('d-m-Y H:i', strtotime($pemusnahan->tgl_update_spv))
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
                        <div class="text-muted small">Tanggal Pemusnahan</div>
                        <div class="font-weight-bold"><?= html_escape($tanggal); ?></div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Nama Produk</div>
                        <div class="font-weight-bold"><?= !empty($pemusnahan->nama_produk) ? html_escape($pemusnahan->nama_produk) : '-'; ?></div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Kode Produksi</div>
                        <div class="font-weight-bold"><?= !empty($pemusnahan->kode_produksi) ? html_escape($pemusnahan->kode_produksi) : '-'; ?></div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Best Before</div>
                        <div class="font-weight-bold"><?= html_escape($best_before); ?></div>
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
                <div class="mb-3">
                    <div class="font-weight-bold text-gray-800">Analisa Masalah</div>
                    <div><?= !empty($pemusnahan->analisa) ? nl2br(html_escape($pemusnahan->analisa)) : '-'; ?></div>
                </div>

                <div>
                    <div class="font-weight-bold text-gray-800">Keterangan</div>
                    <div><?= !empty($pemusnahan->keterangan) ? nl2br(html_escape($pemusnahan->keterangan)) : '-'; ?></div>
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
                            <td><?= !empty($pemusnahan->username) ? html_escape($pemusnahan->username) : '-'; ?></td>
                            <td><?= !empty($pemusnahan->created_at) ? date('d-m-Y H:i', strtotime($pemusnahan->created_at)) : '-'; ?></td>
                        </tr>
                        <tr>
                            <td>Supervisor</td>
                            <td><?= $status_spv_badge[$status_spv] ?? '<span class="badge badge-secondary">Created</span>'; ?></td>
                            <td><?= !empty($pemusnahan->nama_spv) ? html_escape($pemusnahan->nama_spv) : '-'; ?></td>
                            <td><?= $status_spv !== '0' ? html_escape($tanggal_spv) : '-'; ?></td>
                        </tr>
                        <?php if ($status_spv === '2' || !empty($pemusnahan->catatan_spv)): ?>
                            <tr>
                                <td colspan="4">
                                    <strong>Catatan Supervisor:</strong><br>
                                    <?= !empty($pemusnahan->catatan_spv) ? nl2br(html_escape($pemusnahan->catatan_spv)) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>