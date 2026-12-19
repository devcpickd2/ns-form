<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $disposisi->is_audit === 1 && !is_mode_audit();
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
        <?= $is_audit ? '' : 'Detail Pemeriksaan Disposisi'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'disposisi/audit' : 'disposisi') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Disposisi Produk dan Prosedur' : 'Daftar Laporan Disposisi Produk dan Prosedur'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php
    $options = ['Produk', 'Prosedur', 'Material'];
    $selected = set_value('disposisi', isset($disposisi->disposisi) ? $disposisi->disposisi : '');
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('disposisi/edit/' . $disposisi->uuid); ?>">

                <!-- Informasi Disposisi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Disposisi</div>
                    <div class="form-row">
                        <div class="col-md-3 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $disposisi->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Nomor</label>
                            <input type="text" name="nomor" class="form-control <?= form_error('nomor') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nomor', $disposisi->nomor)) ?>">
                            <div class="invalid-feedback <?= form_error('nomor') ? 'd-block' : '' ?>"><?= form_error('nomor') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kepada</label>
                            <input type="text" name="kepada" class="form-control <?= form_error('kepada') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kepada', $disposisi->kepada)) ?>">
                            <div class="invalid-feedback <?= form_error('kepada') ? 'd-block' : '' ?>"><?= form_error('kepada') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Disposisi</label>
                            <div class="radio-pills">
                                <?php foreach ($options as $option): ?>
                                    <label class="radio-pill is-ok">
                                        <input type="radio" name="disposisi" value="<?= $option ?>" <?= $selected === $option ? 'checked' : '' ?>>
                                        <span><?= $option ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <div class="invalid-feedback d-block"><?= form_error('disposisi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>CC</label>
                            <input type="text" name="cc" class="form-control <?= form_error('cc') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('cc', $disposisi->cc)) ?>">
                            <div class="invalid-feedback <?= form_error('cc') ? 'd-block' : '' ?>"><?= form_error('cc') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Isi Disposisi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-file-alt"></i> Isi Disposisi</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Dasar Disposisi</label>
                            <textarea class="form-control" name="dasar_disposisi" rows="5"><?= html_escape(set_value('dasar_disposisi', $disposisi->dasar_disposisi)) ?></textarea>
                            <div class="invalid-feedback <?= form_error('dasar_disposisi') ? 'd-block' : '' ?>"><?= form_error('dasar_disposisi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Uraian Disposisi</label>
                            <textarea class="form-control" name="uraian_disposisi" rows="5"><?= html_escape(set_value('uraian_disposisi', $disposisi->uraian_disposisi)) ?></textarea>
                            <div class="invalid-feedback <?= form_error('uraian_disposisi') ? 'd-block' : '' ?>"><?= form_error('uraian_disposisi') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea class="form-control" name="catatan" rows="3" placeholder="Opsional..."><?= html_escape(set_value('catatan', $disposisi->catatan)) ?></textarea>
                    <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'disposisi/audit' : 'disposisi') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>