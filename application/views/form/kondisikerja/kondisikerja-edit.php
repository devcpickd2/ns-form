<?php
$is_audit = (int) $kondisikerja->is_audit === 1 && !is_mode_audit();
$standar_audit = [];

foreach ($audit_rules ?? [] as $rule) {
    $standar_audit[$rule->field_name] = $rule->standard_value;
}

if ($is_audit) {
    foreach (['kondisi_higiene', 'kondisi_kebersihan'] as $field) {
        if (isset($standar_audit[$field])) {
            $kondisikerja->$field = $standar_audit[$field];
        }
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
        <?= $is_audit ? '' : 'Detail Kondisi Kerja Selama Produksi'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'kondisikerja/audit' : 'kondisikerja') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Kondisi Kerja Selama Produksi Audit' : 'Daftar Kondisi Kerja Selama Produksi'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php
    $options = [
        '1' => '1. Berdebu',
        '2' => '2. Basah, ada genangan air',
        '3' => '3. Sisa produksi (remah-remah roti, tepung, sisa adonan)',
        '4' => '4. Noda (karat, cat, tinta)',
        '5' => '5. Pertumbuhan Mikroorganisme (jamur, bau busuk, biofilm)',
        '6' => '6. Kontak / kontaminasi material non halal',
        '7' => '7. Higiene karyawan tidak sesuai GMP',
        '✓' => '✓ Ok, Sesuai SSOP, bersih, bebas najis / material non halal',
        'X' => 'X Tidak Ok, tidak sesuai SSOP',
        '-' => '- Tidak ada / Tidak digunakan'
    ];

    // Samakan tanda minus lama (−) dengan tanda hubung (-)
    $sel_higiene    = str_replace('−', '-', set_value('kondisi_higiene', $kondisikerja->kondisi_higiene ?? ''));
    $sel_kebersihan = str_replace('−', '-', set_value('kondisi_kebersihan', $kondisikerja->kondisi_kebersihan ?? ''));
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kondisikerja/edit/' . $kondisikerja->uuid); ?>">

                <!-- Informasi Umum -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-3 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $kondisikerja->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="1" <?= set_value('shift', $kondisikerja->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $kondisikerja->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $kondisikerja->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Area</label>
                            <input type="text" name="area" class="form-control <?= form_error('area') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('area', $kondisikerja->area)) ?>">
                            <div class="invalid-feedback <?= form_error('area') ? 'd-block' : '' ?>"><?= form_error('area') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="waktu" class="form-control <?= form_error('waktu') ? 'is-invalid' : '' ?>" value="<?= set_value('waktu', $kondisikerja->waktu) ?>">
                            <div class="invalid-feedback <?= form_error('waktu') ? 'd-block' : '' ?>"><?= form_error('waktu') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Higiene Karyawan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-user-check"></i> Higiene Karyawan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Kondisi</label>
                            <select name="kondisi_higiene" class="form-control <?= form_error('kondisi_higiene') ? 'is-invalid' : '' ?>">
                                <option value="">-- Pilih Kondisi --</option>
                                <?php foreach ($options as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= $sel_higiene == $value ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('kondisi_higiene') ? 'd-block' : '' ?>"><?= form_error('kondisi_higiene') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Problem</label>
                            <textarea class="form-control" name="problem_higiene" rows="2" placeholder="Opsional..."><?= html_escape($kondisikerja->problem_higiene) ?></textarea>
                            <div class="invalid-feedback <?= form_error('problem_higiene') ? 'd-block' : '' ?>"><?= form_error('problem_higiene') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Tindakan Koreksi</label>
                            <textarea class="form-control" name="tindakan_higiene" rows="2" placeholder="Opsional..."><?= html_escape($kondisikerja->tindakan_higiene) ?></textarea>
                            <div class="invalid-feedback <?= form_error('tindakan_higiene') ? 'd-block' : '' ?>"><?= form_error('tindakan_higiene') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Kebersihan Area -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-broom"></i> Kebersihan Area/Ruangan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Kondisi</label>
                            <select name="kondisi_kebersihan" class="form-control <?= form_error('kondisi_kebersihan') ? 'is-invalid' : '' ?>">
                                <option value="">-- Pilih Kondisi --</option>
                                <?php foreach ($options as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= $sel_kebersihan == $value ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('kondisi_kebersihan') ? 'd-block' : '' ?>"><?= form_error('kondisi_kebersihan') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Problem</label>
                            <textarea class="form-control" name="problem_kebersihan" rows="2" placeholder="Opsional..."><?= html_escape($kondisikerja->problem_kebersihan) ?></textarea>
                            <div class="invalid-feedback <?= form_error('problem_kebersihan') ? 'd-block' : '' ?>"><?= form_error('problem_kebersihan') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Tindakan Koreksi</label>
                            <textarea class="form-control" name="tindakan_kebersihan" rows="2" placeholder="Opsional..."><?= html_escape($kondisikerja->tindakan_kebersihan) ?></textarea>
                            <div class="invalid-feedback <?= form_error('tindakan_kebersihan') ? 'd-block' : '' ?>"><?= form_error('tindakan_kebersihan') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape($kondisikerja->catatan) ?></textarea>
                    <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'kondisikerja/audit' : 'kondisikerja') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>