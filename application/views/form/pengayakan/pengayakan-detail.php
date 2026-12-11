<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Pemeriksaan Pengayakan</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('pengayakan'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Pengayakan
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_produksi = (string) ($pengayakan->status_produksi ?? '0');
    $status_spv = (string) ($pengayakan->status_spv ?? '0');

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

    $tanggal = !empty($pengayakan->date)
    ? date('d-m-Y', strtotime($pengayakan->date))
    : '-';

    $expired_date = !empty($pengayakan->expired_date)
    ? date('d-m-Y', strtotime($pengayakan->expired_date))
    : '-';

    $tanggal_produksi = !empty($pengayakan->tgl_update_produksi)
    ? date('d-m-Y H:i', strtotime($pengayakan->tgl_update_produksi))
    : '-';

    $tanggal_spv = !empty($pengayakan->tgl_update_spv)
    ? date('d-m-Y H:i', strtotime($pengayakan->tgl_update_spv))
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
                        <div class="font-weight-bold"><?= !empty($pengayakan->shift) ? html_escape($pengayakan->shift) : '-'; ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Nama Barang</div>
                        <div class="font-weight-bold"><?= !empty($pengayakan->nama_barang) ? html_escape($pengayakan->nama_barang) : '-'; ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Kode Produksi</div>
                        <div class="font-weight-bold"><?= !empty($pengayakan->kode_produksi) ? html_escape($pengayakan->kode_produksi) : '-'; ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Expired Date</div>
                        <div class="font-weight-bold"><?= html_escape($expired_date); ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Jumlah Barang</div>
                        <div class="font-weight-bold"><?= ($pengayakan->jumlah_barang ?? '') !== '' ? html_escape($pengayakan->jumlah_barang) : '-'; ?></div>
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

                <h6 class="font-weight-bold text-gray-800 mb-3">Kontaminasi Benda Asing</h6>

                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="thead-light text-center">
                            <tr>
                                <th>Jenis Kontaminasi</th>
                                <th width="30%">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Screen Mess</td>
                                <td class="text-center"><?= ($pengayakan->kba_screenmess ?? '') !== '' ? html_escape($pengayakan->kba_screenmess) : '-'; ?></td>
                            </tr>
                            <tr>
                                <td>Kerikil</td>
                                <td class="text-center"><?= ($pengayakan->kba_kerikil ?? '') !== '' ? html_escape($pengayakan->kba_kerikil) : '-'; ?></td>
                            </tr>
                            <tr>
                                <td>Benang</td>
                                <td class="text-center"><?= ($pengayakan->kba_benang ?? '') !== '' ? html_escape($pengayakan->kba_benang) : '-'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br>
                <table class="table table-bordered mb-2">
                    <tbody>
                        <tr>
                            <th class="bg-light" style="width: 25%;">Kondisi Screen Ayakan</th>
                            <td><?= !empty($pengayakan->kondisi) ? nl2br(html_escape($pengayakan->kondisi)) : '-'; ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light" style="width: 25%;">Catatan</th>
                            <td><?= !empty($pengayakan->catatan) ? nl2br(html_escape($pengayakan->catatan)) : '-'; ?></td>
                        </tr>
                    </tbody>
                </table>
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
                        <td><?= !empty($pengayakan->username) ? html_escape($pengayakan->username) : '-'; ?></td>
                        <td><?= !empty($pengayakan->created_at) ? date('d-m-Y H:i', strtotime($pengayakan->created_at)) : '-'; ?></td>
                    </tr>
                    <tr>
                        <td>Produksi</td>
                        <td><?= $status_produksi_badge[$status_produksi] ?? '<span class="badge badge-secondary">Created</span>'; ?></td>
                        <td><?= !empty($pengayakan->nama_produksi) ? html_escape($pengayakan->nama_produksi) : '-'; ?></td>
                        <td><?= $status_produksi !== '0' ? html_escape($tanggal_produksi) : '-'; ?></td>
                    </tr>
                    <?php if ($status_produksi === '2' || !empty($pengayakan->catatan_produksi)): ?>
                        <tr>
                            <td colspan="4">
                                <strong>Catatan Produksi:</strong><br>
                                <?= !empty($pengayakan->catatan_produksi) ? nl2br(html_escape($pengayakan->catatan_produksi)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td>Supervisor</td>
                        <td><?= $status_spv_badge[$status_spv] ?? '<span class="badge badge-secondary">Created</span>'; ?></td>
                        <td><?= !empty($pengayakan->nama_spv) ? html_escape($pengayakan->nama_spv) : '-'; ?></td>
                        <td><?= $status_spv !== '0' ? html_escape($tanggal_spv) : '-'; ?></td>
                    </tr>
                    <?php if ($status_spv === '2' || !empty($pengayakan->catatan_spv)): ?>
                        <tr>
                            <td colspan="4">
                                <strong>Catatan Supervisor:</strong><br>
                                <?= !empty($pengayakan->catatan_spv) ? nl2br(html_escape($pengayakan->catatan_spv)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
