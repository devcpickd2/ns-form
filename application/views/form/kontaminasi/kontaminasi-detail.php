<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Kontaminasi Benda Asing</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('kontaminasi'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Kontaminasi Benda Asing
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_produksi = (string) ($kontaminasi->status_produksi ?? '0');
    $status_spv = (string) ($kontaminasi->status_spv ?? '0');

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

    $tanggal = !empty($kontaminasi->date)
    ? date('d-m-Y', strtotime($kontaminasi->date))
    : '-';

    $waktu = !empty($kontaminasi->time)
    ? date('H:i', strtotime($kontaminasi->time))
    : '-';
    ?>

    <div id="detailContent">
        <!-- Informasi Kontaminasi -->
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
                        <div class="font-weight-bold"><?= !empty($kontaminasi->shift) ? html_escape($kontaminasi->shift) : '-'; ?></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small">Pukul</div>
                        <div class="font-weight-bold"><div><?= html_escape($waktu); ?></div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-clipboard-check mr-1"></i> Hasil Pemeriksaan
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th class="bg-light">Nama Produk</th>
                            <td><?= !empty($kontaminasi->nama_produk) ? html_escape($kontaminasi->nama_produk) : '-'; ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Kode Produksi</th>
                            <td>
                                <?= !empty($kontaminasi->kode_produksi) ? html_escape($kontaminasi->kode_produksi) : '-'; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Jenis Kontaminasi</th>
                            <td>
                                <?= !empty($kontaminasi->jenis_kontaminasi) ? html_escape($kontaminasi->jenis_kontaminasi) : '-'; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tahapan</th>
                            <td>
                               <?= !empty($kontaminasi->tahapan) ? html_escape($kontaminasi->tahapan) : '-'; ?></div>
                           </td>
                       </tr>
                       <tr>
                        <th class="bg-light">Jumlah Temuan</th>
                        <td>
                            <?= ($kontaminasi->jumlah_temuan ?? '') !== '' ? html_escape($kontaminasi->jumlah_temuan) : '-'; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bukti Temuan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-image mr-1"></i> Bukti Temuan
            </h6>
        </div>
        <div class="card-body">
            <?php if (!empty($kontaminasi->bukti)): ?>
                <a href="<?= base_url('uploads/' . rawurlencode($kontaminasi->bukti)); ?>" target="_blank">
                    <img
                    src="<?= base_url('uploads/' . rawurlencode($kontaminasi->bukti)); ?>"
                    alt="Bukti Temuan"
                    class="img-fluid rounded border"
                    style="max-width: 400px; max-height: 300px; object-fit: contain;"
                    >
                </a>
                <p class="text-muted small mt-2 mb-0">
                    <i class="fas fa-search-plus"></i> Klik gambar untuk melihat ukuran penuh.
                </p>
            <?php else: ?>
                <p class="text-muted mb-0">
                    <i class="fas fa-image mr-1"></i> Tidak ada gambar.
                </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Analisis dan Tindakan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-clipboard-list mr-1"></i> Analisis dan Tindakan
            </h6>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="font-weight-bold text-gray-800">Analisis Temuan</label>
                <div><?= !empty($kontaminasi->analisis) ? nl2br(html_escape($kontaminasi->analisis)) : '-'; ?></div>
            </div>
            <hr>
            <div class="mb-3">
                <label class="font-weight-bold text-gray-800">Tindakan Koreksi</label>
                <div><?= !empty($kontaminasi->tindakan) ? nl2br(html_escape($kontaminasi->tindakan)) : '-'; ?></div>
            </div>
            <hr>
            <div>
                <label class="font-weight-bold text-gray-800">Keterangan</label>
                <div><?= !empty($kontaminasi->keterangan) ? nl2br(html_escape($kontaminasi->keterangan)) : 'Tidak ada'; ?></div>
            </div>
        </div>
    </div>
</div>
<!-- Verifikasi -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-user-check mr-1"></i> Verifikasi
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="25%">Keterangan</th>
                        <th>Nama / Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>QC</th>
                        <td><?= !empty($kontaminasi->username) ? html_escape($kontaminasi->username) : '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Produksi</th>
                        <td><?= !empty($kontaminasi->nama_produksi) ? html_escape($kontaminasi->nama_produksi) : '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Diketahui Produksi</th>
                        <td><?= $status_produksi_badge[$status_produksi] ?? '<span class="badge badge-secondary">Created</span>'; ?></td>
                    </tr>
                    <tr>
                        <th>Catatan Produksi</th>
                        <td><?= !empty($kontaminasi->catatan_produksi) ? nl2br(html_escape($kontaminasi->catatan_produksi)) : 'Tidak ada'; ?></td>
                    </tr>
                    <tr>
                        <th>Disetujui Supervisor</th>
                        <td><?= $status_spv_badge[$status_spv] ?? '<span class="badge badge-secondary">Created</span>'; ?></td>
                    </tr>
                    <tr>
                        <th>Catatan Supervisor</th>
                        <td><?= !empty($kontaminasi->catatan_spv) ? nl2br(html_escape($kontaminasi->catatan_spv)) : 'Tidak ada'; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
