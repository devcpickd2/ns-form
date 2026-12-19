<?php 
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $sanitasi->is_audit === 1 && !is_mode_audit();
$standar_handbasin = null;

foreach ($audit_rules ?? [] as $rule) {
    if ($rule->field_name === 'std_handbasin') {
        $standar_handbasin = $rule->standard_value;
        break;
    }
}

$nilai_handbasin = (($mode_audit || $is_audit)
    && in_array($standar_handbasin, ['Sesuai', 'Tidak Sesuai'], true))
? $standar_handbasin
: $sanitasi->std_handbasin;

// Gunakan nilai POST hanya setelah form disubmit
$selected_handbasin = $this->input->post('std_handbasin') !== null
? $this->input->post('std_handbasin')
: $nilai_handbasin;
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
        <?= $is_audit ? '' : 'Detail Pemeriksaan Sanitasi'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'sanitasi/audit' : 'sanitasi') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Pemeriksaan Sanitasi' : 'Daftar Laporan Pemeriksaan Sanitasi'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('sanitasi/edit/' . $sanitasi->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Umum -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date"
                            class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>"
                            value="<?= set_value('date', $sanitasi->date) ?>">
                            <div class="invalid-feedback <?= !empty(form_error('date')) ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option disabled>Pilih Shift</option>
                                <option value="1" <?= set_value('shift', $sanitasi->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $sanitasi->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $sanitasi->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= !empty(form_error('shift')) ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="waktu"
                            class="form-control <?= form_error('waktu') ? 'is-invalid' : '' ?>"
                            value="<?= set_value('waktu', $sanitasi->waktu) ?>">
                            <div class="invalid-feedback <?= !empty(form_error('waktu')) ? 'd-block' : '' ?>"><?= form_error('waktu') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Hasil Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-clipboard-check"></i> Hasil Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Standar (50 ppm)</label>
                            <select name="std_handbasin" class="form-control <?= form_error('std_handbasin') ? 'is-invalid' : '' ?>">
                                <option value="Sesuai" <?= $selected_handbasin === 'Sesuai' ? 'selected' : '' ?>>Sesuai</option>
                                <option value="Tidak Sesuai" <?= $selected_handbasin === 'Tidak Sesuai' ? 'selected' : '' ?>>Tidak Sesuai</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('std_handbasin') ? 'd-block' : '' ?>"><?= form_error('std_handbasin') ?></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Aktual Hand Basin</label>
                            <input type="file" name="hand_basin" class="form-control <?= form_error('hand_basin') ? 'is-invalid' : '' ?>" accept="image/*,application/pdf">
                            <div class="invalid-feedback"><?= form_error('hand_basin') ?></div>
                            <?php if (!empty($sanitasi->hand_basin)) : ?>
                                <small class="d-block mt-2">
                                    <a href="<?= base_url('uploads/' . $sanitasi->hand_basin) ?>" target="_blank">
                                        <i class="fas fa-paperclip"></i> Lihat File Sebelumnya
                                    </a>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="2" placeholder="Opsional..."><?= set_value('keterangan', $sanitasi->keterangan) ?></textarea>
                        <div class="invalid-feedback <?= !empty(form_error('keterangan')) ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= set_value('catatan', $sanitasi->catatan) ?></textarea>
                        <div class="invalid-feedback <?= !empty(form_error('catatan')) ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'sanitasi/audit' : 'sanitasi') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>