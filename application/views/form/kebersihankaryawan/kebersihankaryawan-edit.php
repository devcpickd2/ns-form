<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $kebersihankaryawan->is_audit === 1 && !is_mode_audit();
$audit_rules = $audit_rules ?? [];
$parameter_aktif = [];

foreach ($audit_rules as $rule) {
    $parameter_aktif[$rule->field_name] = $rule->standard_value;
}

$parameter_kebersihan = [
    'seragam' => 'Seragam',
    'apron' => 'Apron',
    'tangan_kuku' => 'Tangan dan Kuku',
    'kosmetik' => 'Kosmetik',
    'perhiasan' => 'Perhiasan',
    'masker' => 'Masker',
    'topi_hairnet' => 'Topi / Hairnet',
    'sepatu' => 'Sepatu Kerja'
];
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
        <?= $is_audit ? '' : 'Detail Kebersihan Karyawan'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'kebersihankaryawan/audit' : 'kebersihankaryawan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Kebersihan Karyawan Audit' : 'Daftar Kebersihan Karyawan'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php
    $opsi = [
        'ok' => ['Oke', 'is-ok'],
        'tidak oke' => ['Tidak Oke', 'is-out'],
        'tidak dipakai' => ['Tidak Dipakai', 'is-na']
    ];
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kebersihankaryawan/edit/' . $kebersihankaryawan->uuid); ?>">

                <!-- Informasi Umum -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-3 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $kebersihankaryawan->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="1" <?= set_value('shift', $kebersihankaryawan->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $kebersihankaryawan->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $kebersihankaryawan->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama', $kebersihankaryawan->nama)) ?>">
                            <div class="invalid-feedback <?= form_error('nama') ? 'd-block' : '' ?>"><?= form_error('nama') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Bagian</label>
                            <input type="text" name="bagian" class="form-control <?= form_error('bagian') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('bagian', $kebersihankaryawan->bagian)) ?>">
                            <div class="invalid-feedback <?= form_error('bagian') ? 'd-block' : '' ?>"><?= form_error('bagian') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Kebersihan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-user-check"></i> Kebersihan</div>
                    <div class="form-row">
                        <?php foreach ($parameter_kebersihan as $field => $label): ?>
                            <?php
                            // Edit reguler menampilkan semua parameter.
                            // Edit audit hanya menampilkan parameter aktif.
                            if ($is_audit && !array_key_exists($field, $parameter_aktif)) {
                                continue;
                            }

                            $nilai_awal = $is_audit
                            ? ($parameter_aktif[$field] ?? '')
                            : ($kebersihankaryawan->$field ?? '');

                            $nilai = set_value($field, $nilai_awal);
                            ?>
                            <div class="col-md-3 mb-3">
                                <div class="radio-item">
                                    <label><?= html_escape($label) ?></label>
                                    <div class="radio-pills">
                                        <?php foreach ($opsi as $val => $o): ?>
                                            <label class="radio-pill <?= $o[1] ?>">
                                                <input type="radio" name="<?= html_escape($field) ?>" value="<?= html_escape($val) ?>" <?= $nilai === $val ? 'checked' : '' ?>>
                                                <span><?= $o[0] ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="invalid-feedback <?= form_error($field) ? 'd-block' : '' ?>"><?= form_error($field) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Tindakan Koreksi</label>
                        <textarea class="form-control" name="tindakan" rows="2" placeholder="Opsional..."><?= html_escape($kebersihankaryawan->tindakan) ?></textarea>
                        <div class="invalid-feedback <?= form_error('tindakan') ? 'd-block' : '' ?>"><?= form_error('tindakan') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape($kebersihankaryawan->catatan) ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'kebersihankaryawan/audit' : 'kebersihankaryawan') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>