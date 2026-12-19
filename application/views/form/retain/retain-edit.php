<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $retain->is_audit === 1 && !is_mode_audit();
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
        <?= $is_audit ? '' : 'Detail Retain Sample Report'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'retain/audit' : 'retain') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Retain Sample Report
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php
    $plant_val   = set_value('plant', $retain->plant);
    $storage_val = set_value('sample_storage', $retain->sample_storage);
    $deskripsi_val = set_value('deskripsi', $retain->deskripsi);
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('retain/edit/' . $retain->uuid); ?>">

                <!-- Informasi Sample -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Sample</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $retain->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Plant</label>
                            <select name="plant" class="form-control <?= form_error('plant') ? 'is-invalid' : '' ?>">
                                <option disabled>Pilih Plant</option>
                                <?php foreach ($plant as $val): ?>
                                    <option value="<?= $val->uuid; ?>" <?= $plant_val == $val->uuid ? 'selected' : '' ?>><?= html_escape($val->plant); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('plant') ? 'd-block' : '' ?>"><?= form_error('plant') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Sample Type</label>
                            <input type="text" name="sample_type" class="form-control <?= form_error('sample_type') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('sample_type', $retain->sample_type)) ?>">
                            <div class="invalid-feedback <?= form_error('sample_type') ? 'd-block' : '' ?>"><?= form_error('sample_type') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Sample Storage</label>
                            <select name="sample_storage" class="form-control <?= form_error('sample_storage') ? 'is-invalid' : '' ?>">
                                <option value="">Pilih Kondisi</option>
                                <option value="Dry" <?= $storage_val == 'Dry' ? 'selected' : '' ?>>Dry</option>
                                <option value="Other" <?= $storage_val == 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('sample_storage') ? 'd-block' : '' ?>"><?= form_error('sample_storage') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Produk</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Description</label>
                            <select name="deskripsi" class="form-control <?= form_error('deskripsi') ? 'is-invalid' : '' ?>">
                                <option value="">Pilih Produk</option>
                                <?php foreach ($produk as $p): ?>
                                    <option value="<?= html_escape($p->nama_produk) ?>" <?= $deskripsi_val == $p->nama_produk ? 'selected' : '' ?>>
                                        <?= html_escape($p->nama_produk) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('deskripsi') ? 'd-block' : '' ?>"><?= form_error('deskripsi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Production Code</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi', $retain->kode_produksi)) ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Best Before</label>
                            <input type="date" name="best_before" class="form-control <?= form_error('best_before') ? 'is-invalid' : '' ?>" value="<?= set_value('best_before', $retain->best_before) ?>">
                            <div class="invalid-feedback <?= form_error('best_before') ? 'd-block' : '' ?>"><?= form_error('best_before') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Quantity</label>
                            <input type="text" name="quantity" class="form-control <?= form_error('quantity') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('quantity', $retain->quantity)) ?>">
                            <div class="invalid-feedback <?= form_error('quantity') ? 'd-block' : '' ?>"><?= form_error('quantity') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Remarks</label>
                        <textarea class="form-control" name="remark" rows="2" placeholder="Opsional..."><?= html_escape(set_value('remark', $retain->remark)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('remark') ? 'd-block' : '' ?>"><?= form_error('remark') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('catatan', $retain->catatan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'retain/audit' : 'retain') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>