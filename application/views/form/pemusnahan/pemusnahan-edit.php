<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $pemusnahan->is_audit === 1 && !is_mode_audit();
?>

<div class="container-fluid">
    <?php if ($is_audit): ?>
        <div class="audit-banner-container container-fluid px-0">
            <div class="alert audit-banner mb-3 d-flex align-items-center justify-content-between flex-wrap">
                <div class="d-flex align-items-center">
                    <div class="audit-banner-icon rounded-circle bg-white d-flex align-items-center justify-content-center mr-3 shadow-sm">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <h5 class="audit-banner-title">
                            <i class="fas fa-edit mr-1"></i>
                            MODE EDIT DATA AUDIT
                        </h5>
                        <small class="audit-banner-text">
                            Anda sedang mengedit salinan data khusus untuk keperluan <strong>Audit QC System</strong>. Data operasional utama tidak terpengaruh.
                        </small>
                    </div>
                </div>
                <div class="mt-2 mt-sm-0">
                    <span class="badge badge-light audit-banner-badge px-3 py-2 font-weight-bold shadow-sm">
                        <i class="fas fa-check-double mr-1 text-success"></i>
                        AUDIT PERSISTENCE ACTIVE
                    </span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Page Heading -->
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">
        <?= $is_audit ? '' : 'Detail Pemusnahan Barang/Produk'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'pemusnahan/audit' : 'pemusnahan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Pemusnahan Barang/Produk' : 'Daftar Laporan Pemusnahan Barang/Produk'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php $nama_produk_val = set_value('nama_produk', $pemusnahan->nama_produk); ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('pemusnahan/edit/' . $pemusnahan->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Informasi Produk</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $pemusnahan->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Nama Produk</label>
                            <select name="nama_produk" class="form-control <?= form_error('nama_produk') ? 'is-invalid' : '' ?>">
                                <option value="">Pilih Produk</option>
                                <?php foreach ($produk as $p): ?>
                                    <option value="<?= html_escape($p->nama_produk) ?>" <?= $nama_produk_val == $p->nama_produk ? 'selected' : '' ?>>
                                        <?= html_escape($p->nama_produk) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi', $pemusnahan->kode_produksi)) ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Best Before</label>
                            <input type="date" name="best_before" class="form-control <?= form_error('best_before') ? 'is-invalid' : '' ?>" value="<?= set_value('best_before', $pemusnahan->best_before) ?>">
                            <div class="invalid-feedback <?= form_error('best_before') ? 'd-block' : '' ?>"><?= form_error('best_before') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Analisa -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-search"></i> Analisa</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Analisa Masalah</label>
                            <textarea class="form-control" name="analisa" rows="3"><?= html_escape(set_value('analisa', $pemusnahan->analisa)) ?></textarea>
                            <div class="invalid-feedback <?= form_error('analisa') ? 'd-block' : '' ?>"><?= form_error('analisa') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Opsional..."><?= html_escape(set_value('keterangan', $pemusnahan->keterangan)) ?></textarea>
                            <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'pemusnahan/audit' : 'pemusnahan') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>