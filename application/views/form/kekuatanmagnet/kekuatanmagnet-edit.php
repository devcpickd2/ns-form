<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $kekuatanmagnet->is_audit === 1 && !is_mode_audit();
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
        <?= $is_audit ? '' : 'Detail Pemeriksaan Kekuatan Magnet'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'kekuatanmagnet/audit' : 'kekuatanmagnet') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Pemeriksaan Kekuatan Magnet' : 'Daftar Laporan Pemeriksaan Kekuatan Magnet'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kekuatanmagnet/edit/' . $kekuatanmagnet->uuid); ?>">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $kekuatanmagnet->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Nama Alat</label>
                            <input type="text" name="nama_alat" class="form-control <?= form_error('nama_alat') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_alat', $kekuatanmagnet->nama_alat)) ?>">
                            <div class="invalid-feedback <?= form_error('nama_alat') ? 'd-block' : '' ?>"><?= form_error('nama_alat') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Hasil Pengukuran -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-magnet"></i> Hasil Pengukuran</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nilai Pengukuran (Gauss)</label>
                            <input type="text" name="nilai" class="form-control <?= form_error('nilai') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nilai', $kekuatanmagnet->nilai)) ?>">
                            <div class="invalid-feedback <?= form_error('nilai') ? 'd-block' : '' ?>"><?= form_error('nilai') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('keterangan', $kekuatanmagnet->keterangan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('catatan', $kekuatanmagnet->catatan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'kekuatanmagnet/audit' : 'kekuatanmagnet') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>