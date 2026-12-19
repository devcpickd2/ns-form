<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $ketidaksesuaian->is_audit === 1 && !is_mode_audit();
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
        <?= $is_audit ? '' : 'Detail Ketidaksesuaian Produk'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'ketidaksesuaian/audit' : 'ketidaksesuaian') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Ketidaksesuaian Produk' : 'Daftar Laporan Ketidaksesuaian Produk'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php $nama_produk_val = set_value('nama_produk', $ketidaksesuaian->nama_produk); ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('ketidaksesuaian/edit/' . $ketidaksesuaian->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-3 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $ketidaksesuaian->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="1" <?= set_value('shift', $ketidaksesuaian->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $ketidaksesuaian->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $ketidaksesuaian->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="waktu" class="form-control <?= form_error('waktu') ? 'is-invalid' : '' ?>" value="<?= set_value('waktu', $ketidaksesuaian->waktu) ?>">
                            <div class="invalid-feedback <?= form_error('waktu') ? 'd-block' : '' ?>"><?= form_error('waktu') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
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
                    </div>
                </div>

                <!-- Ketidaksesuaian -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-exclamation-triangle"></i> Ketidaksesuaian</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Uraian Ketidaksesuaian</label>
                            <textarea class="form-control" name="ketidaksesuaian" rows="3"><?= html_escape(set_value('ketidaksesuaian', $ketidaksesuaian->ketidaksesuaian)) ?></textarea>
                            <div class="invalid-feedback <?= form_error('ketidaksesuaian') ? 'd-block' : '' ?>"><?= form_error('ketidaksesuaian') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Analisis Penyebab / Kategori Bahaya</label>
                            <textarea class="form-control" name="penyebab" rows="3"><?= html_escape(set_value('penyebab', $ketidaksesuaian->penyebab)) ?></textarea>
                            <div class="invalid-feedback <?= form_error('penyebab') ? 'd-block' : '' ?>"><?= form_error('penyebab') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tindakan / Disposisi</label>
                            <textarea class="form-control" name="tindakan" rows="3"><?= html_escape(set_value('tindakan', $ketidaksesuaian->tindakan)) ?></textarea>
                            <div class="invalid-feedback <?= form_error('tindakan') ? 'd-block' : '' ?>"><?= form_error('tindakan') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Verifikasi</label>
                            <textarea class="form-control" name="verifikasi" rows="3"><?= html_escape(set_value('verifikasi', $ketidaksesuaian->verifikasi)) ?></textarea>
                            <div class="invalid-feedback <?= form_error('verifikasi') ? 'd-block' : '' ?>"><?= form_error('verifikasi') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('catatan', $ketidaksesuaian->catatan)) ?></textarea>
                    <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'ketidaksesuaian/audit' : 'ketidaksesuaian') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>