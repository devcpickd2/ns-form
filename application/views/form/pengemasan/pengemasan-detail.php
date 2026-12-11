<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Pemeriksaan Proses Pengemasan</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('pengemasan'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Proses Pengemasan
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_produksi = (string) ($pengemasan->status_produksi ?? '0');
    $status_spv = (string) ($pengemasan->status_spv ?? '0');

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

    $tanggal = !empty($pengemasan->date)
    ? date('d-m-Y', strtotime($pengemasan->date))
    : '-';

    $best_before = !empty($pengemasan->best_before)
    ? date('d-m-Y', strtotime($pengemasan->best_before))
    : '-';

    $waktu = !empty($pengemasan->waktu)
    ? date('H:i', strtotime($pengemasan->waktu))
    : '-';

    $tanggal_produksi = !empty($pengemasan->tgl_update_produksi)
    ? date('d-m-Y H:i', strtotime($pengemasan->tgl_update_produksi))
    : '-';

    $tanggal_spv = !empty($pengemasan->tgl_update_spv)
    ? date('d-m-Y H:i', strtotime($pengemasan->tgl_update_spv))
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
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold"><?= html_escape($tanggal); ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold"><?= !empty($pengemasan->shift) ? html_escape($pengemasan->shift) : '-'; ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Waktu</div>
                        <div class="font-weight-bold"><?= html_escape($waktu); ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Nama Produk</div>
                        <div class="font-weight-bold"><?= !empty($pengemasan->nama_produk) ? html_escape($pengemasan->nama_produk) : '-'; ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Kode Produksi</div>
                        <div class="font-weight-bold"><?= !empty($pengemasan->kode_produksi) ? html_escape($pengemasan->kode_produksi) : '-'; ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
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

                <!-- Kondisi Produk -->
                <div class="font-weight-bold text-primary mb-2">
                    <i class="fas fa-box-open mr-1"></i> Kondisi Produk dan Kemasan
                </div>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light" width="35%">Kondisi Produk</th>
                                <td><?= !empty($pengemasan->kondisi_produk) ? html_escape($pengemasan->kondisi_produk) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light" width="35%">Kondisi Seal Kemasan</th>
                                <td><?= !empty($pengemasan->kondisi_seal) ? html_escape($pengemasan->kondisi_seal) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Labelisasi</th>
                                <td><?= !empty($pengemasan->labelisasi) ? html_escape($pengemasan->labelisasi) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kondisi Seal Karton Box</th>
                                <td><?= !empty($pengemasan->kondisi_karton) ? html_escape($pengemasan->kondisi_karton) : '-'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pemeriksaan Berat -->
                <div class="font-weight-bold text-primary mb-2">
                    <i class="fas fa-weight-hanging mr-1"></i> Pemeriksaan Berat
                </div>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light" width="35%">Berat Kotor per Pack (gram)</th>
                                <td><?= ($pengemasan->berat_pack ?? '') !== '' ? html_escape($pengemasan->berat_pack) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Berat Kotor per Renceng (gram)</th>
                                <td><?= ($pengemasan->berat_renceng ?? '') !== '' ? html_escape($pengemasan->berat_renceng) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Berat Kotor per Inner (gram)</th>
                                <td><?= ($pengemasan->berat_inner ?? '') !== '' ? html_escape($pengemasan->berat_inner) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Berat Kotor per Binded (gram)</th>
                                <td><?= ($pengemasan->berat_binded ?? '') !== '' ? html_escape($pengemasan->berat_binded) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Berat Kotor per Carton (Kg)</th>
                                <td><?= ($pengemasan->berat_carton ?? '') !== '' ? html_escape($pengemasan->berat_carton) : '-'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Keterangan -->
                <div class="font-weight-bold text-primary mb-2">
                    <i class="fas fa-sticky-note mr-1"></i> Keterangan
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <td><?= !empty($pengemasan->keterangan) ? nl2br(html_escape($pengemasan->keterangan)) : 'Tidak ada'; ?></td>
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
                        <td><?= !empty($pengemasan->username) ? html_escape($pengemasan->username) : '-'; ?></td>
                        <td><?= !empty($pengemasan->created_at) ? date('d-m-Y H:i', strtotime($pengemasan->created_at)) : '-'; ?></td>
                    </tr>
                    <tr>
                        <td>Produksi</td>
                        <td><?= $status_produksi_badge[$status_produksi] ?? '<span class="badge badge-secondary">Created</span>'; ?></td>
                        <td><?= !empty($pengemasan->nama_produksi) ? html_escape($pengemasan->nama_produksi) : '-'; ?></td>
                        <td><?= $status_produksi !== '0' ? html_escape($tanggal_produksi) : '-'; ?></td>
                    </tr>
                    <?php if ($status_produksi === '2' || !empty($pengemasan->catatan_produksi)): ?>
                        <tr>
                            <td colspan="4">
                                <strong>Catatan Produksi:</strong><br>
                                <?= !empty($pengemasan->catatan_produksi) ? nl2br(html_escape($pengemasan->catatan_produksi)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td>Supervisor</td>
                        <td><?= $status_spv_badge[$status_spv] ?? '<span class="badge badge-secondary">Created</span>'; ?></td>
                        <td><?= !empty($pengemasan->nama_spv) ? html_escape($pengemasan->nama_spv) : '-'; ?></td>
                        <td><?= $status_spv !== '0' ? html_escape($tanggal_spv) : '-'; ?></td>
                    </tr>
                    <?php if ($status_spv === '2' || !empty($pengemasan->catatan_spv)): ?>
                        <tr>
                            <td colspan="4">
                                <strong>Catatan Supervisor:</strong><br>
                                <?= !empty($pengemasan->catatan_spv) ? nl2br(html_escape($pengemasan->catatan_spv)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>