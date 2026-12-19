<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $lada->is_audit === 1 && !is_mode_audit();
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

    <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">
        <?= $is_audit ? '' : 'Detail Pemeriksaan Giling Lada'; ?>
    </h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'lada/audit' : 'lada') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Pemeriksaan Giling Lada' : 'Daftar Laporan Pemeriksaan Giling Lada'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('lada/edit/' . $lada->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title">
                        <i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan
                    </div>

                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('date', $lada->date)) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>">
                                <?= form_error('date') ?>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="1" <?= set_value('shift', $lada->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $lada->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $lada->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>">
                                <?= form_error('shift') ?>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="pukul" class="form-control <?= form_error('pukul') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('pukul', $lada->pukul)) ?>">
                            <div class="invalid-feedback <?= form_error('pukul') ? 'd-block' : '' ?>">
                                <?= form_error('pukul') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hasil Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title">
                        <i class="fas fa-mortar-pestle"></i> Hasil Pemeriksaan
                    </div>

                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi', $lada->kode_produksi)) ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>">
                                <?= form_error('kode_produksi') ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Suhu Produk (STD Min 35°C)</label>
                            <input type="number" name="suhu_produk" step="0.01" class="form-control <?= form_error('suhu_produk') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('suhu_produk', $lada->suhu_produk)) ?>">
                            <div class="invalid-feedback <?= form_error('suhu_produk') ? 'd-block' : '' ?>">
                                <?= form_error('suhu_produk') ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Hasil Giling</label>
                            <input type="text" name="hasil_giling" class="form-control <?= form_error('hasil_giling') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('hasil_giling', $lada->hasil_giling)) ?>">
                            <div class="invalid-feedback <?= form_error('hasil_giling') ? 'd-block' : '' ?>">
                                <?= form_error('hasil_giling') ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Kadar Air (STD 9 - 12 %)</label>
                            <input type="number" step="0.01" name="kadar_air" class="form-control <?= form_error('kadar_air') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kadar_air', $lada->kadar_air)) ?>">
                            <div class="invalid-feedback <?= form_error('kadar_air') ? 'd-block' : '' ?>">
                                <?= form_error('kadar_air') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Keterangan dan Catatan -->
                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Keterangan</label>
                        <textarea class="form-control <?= form_error('keterangan') ? 'is-invalid' : '' ?>" name="keterangan" rows="2"><?= html_escape(set_value('keterangan', $lada->keterangan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>">
                            <?= form_error('keterangan') ?>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control <?= form_error('catatan') ? 'is-invalid' : '' ?>" name="catatan" rows="2"><?= html_escape(set_value('catatan', $lada->catatan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>">
                            <?= form_error('catatan') ?>
                        </div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'lada/audit' : 'lada') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>