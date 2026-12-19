<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $kebersihanperalatan->is_audit === 1 && !is_mode_audit();
$audit_rules = $audit_rules ?? [];
$standar_kondisi = '';

foreach ($audit_rules as $rule) {
    if ($rule->field_name === 'kondisi') {
        $standar_kondisi = $rule->standard_value;
        break;
    }
}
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
        <?= $is_audit ? '' : 'Detail Kebersihan Peralatan'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'kebersihanperalatan/audit' : 'kebersihanperalatan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Kebersihan Peralatan Audit' : 'Daftar Laporan Kebersihan Peralatan'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kebersihanperalatan/edit/' . $kebersihanperalatan->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Umum -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $kebersihanperalatan->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Shift</label>
                            <select name="shift" class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>">
                                <option disabled value="">Pilih Shift</option>
                                <option value="1" <?= set_select('shift', '1', $kebersihanperalatan->shift == 1); ?>>Shift 1</option>
                                <option value="2" <?= set_select('shift', '2', $kebersihanperalatan->shift == 2); ?>>Shift 2</option>
                                <option value="3" <?= set_select('shift', '3', $kebersihanperalatan->shift == 3); ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Detail Peralatan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-tools"></i> Detail Kebersihan Peralatan</div>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="text-center">
                                <tr>
                                    <th style="width: 20%;">Nama Peralatan</th>
                                    <th style="width: 15%;">Kondisi</th>
                                    <th style="width: 30%;">Problem</th>
                                    <th style="width: 30%;">Tindakan Koreksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $peralatan = json_decode($kebersihanperalatan->peralatan);
                                if (is_array($peralatan)):
                                    foreach ($peralatan as $i => $item): ?>
                                        <tr>
                                            <td>
                                                <?= html_escape($item->nama) ?>
                                                <input type="hidden" name="peralatan[]" value="<?= html_escape($item->nama) ?>">
                                            </td>
                                            <td>
                                                <?php $nilai_kondisi = set_value("kondisi[$i]", $item->kondisi ?? ''); ?>
                                                <select name="kondisi[]" class="form-control <?= form_error("kondisi[$i]") ? 'is-invalid' : '' ?>">
                                                    <option value="">-- Pilih --</option>
                                                    <option value="Bersih" <?= $nilai_kondisi === 'Bersih' ? 'selected' : '' ?>>Bersih</option>
                                                    <option value="Kotor" <?= $nilai_kondisi === 'Kotor' ? 'selected' : '' ?>>Kotor</option>
                                                </select>
                                                <div class="invalid-feedback text-left"><?= form_error("kondisi[$i]") ?></div>
                                            </td>
                                            <td>
                                                <textarea name="problem[]" class="form-control" rows="1"><?= html_escape($item->problem ?? '') ?></textarea>
                                            </td>
                                            <td>
                                                <textarea name="tindakan[]" class="form-control" rows="1"><?= html_escape($item->tindakan ?? '') ?></textarea>
                                            </td>
                                        </tr>
                                    <?php endforeach;
                                else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-danger">Data peralatan tidak ditemukan atau format tidak valid.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea class="form-control <?= form_error('catatan') ? 'is-invalid' : '' ?>" name="catatan" rows="2" placeholder="Opsional..."><?= set_value('catatan', $kebersihanperalatan->catatan) ?></textarea>
                    <div class="invalid-feedback"><?= form_error('catatan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Perbarui
                    </button>
                    <a href="<?= base_url($is_audit ? 'kebersihanperalatan/audit' : 'kebersihanperalatan') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>