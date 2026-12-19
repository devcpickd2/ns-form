<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $kebersihanruang->is_audit === 1 && !is_mode_audit();

$standar_audit = [];
foreach ($audit_rules ?? [] as $rule) {
    $standar_audit[$rule->field_name] = $rule->standard_value;
}

$detail = json_decode($kebersihanruang->detail, true);
$detail_valid = is_array($detail);
if (!$detail_valid) {
    $detail = [];
}

// Mode audit: kondisi setiap bagian diisi atau dikoreksi sesuai Master Audit.
// User tetap bisa mengubahnya di form karena standar hanya nilai awal.
$kondisiMap = [
    '1' => 'Berdebu',
    '2' => 'Basah',
    '3' => 'Pecah/Retak',
    '4' => 'Sisa produksi',
    '5' => 'Noda (tinta/karat)',
    '6' => 'Pertumbuhan mikroorganisme',
];
$opsi_kondisi = ['0' => 'Bersih'] + $kondisiMap;

if ($is_audit && isset($standar_audit['kondisi']) && $standar_audit['kondisi'] !== '') {
    foreach ($detail as $i => $row) {
        $detail[$i]['kondisi'] = (string) $standar_audit['kondisi'];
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
        <?= $is_audit ? '' : 'Detail Kebersihan Ruang Produksi'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'kebersihanruang/audit' : 'kebersihanruang') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Kebersihan Ruang Produksi' : 'Daftar Laporan Kebersihan Ruang Produksi'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php
    $detail = array_slice($detail, 0, 100);
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kebersihanruang/edit/' . $kebersihanruang->uuid); ?>">
                <!-- Keterangan Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-info"></i> Keterangan Pemeriksaan</div>
                    <div class="row small text-secondary mb-2">
                        <div class="col-md-6 mb-1">1. Berdebu</div>
                        <div class="col-md-6 mb-1">4. Sisa produksi seperti sisa terigu/produk</div>
                        <div class="col-md-6 mb-1">2. Basah</div>
                        <div class="col-md-6 mb-1">5. Noda seperti tinta, karat</div>
                        <div class="col-md-6 mb-1">3. Pecah &amp; Retak</div>
                        <div class="col-md-6 mb-1">6. Pertumbuhan mikroorganisme, seperti jamur dan bau busuk</div>
                    </div>
                </div>
                <!-- Informasi Umum -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $kebersihanruang->date); ?>">
                            <div class="invalid-feedback"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select name="shift" class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>">
                                <option value="1" <?= set_select('shift', '1', $kebersihanruang->shift == 1); ?>>Shift 1</option>
                                <option value="2" <?= set_select('shift', '2', $kebersihanruang->shift == 2); ?>>Shift 2</option>
                                <option value="3" <?= set_select('shift', '3', $kebersihanruang->shift == 3); ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback"><?= form_error('shift') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="<?= html_escape($kebersihanruang->lokasi); ?>" <?= !$is_audit ? 'readonly' : ''; ?>>
                        </div>
                    </div>
                </div>

                <!-- Detail Kebersihan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-broom"></i> Detail Kebersihan</div>

                    <?php if (!$detail_valid): ?>
                        <div class="alert alert-danger">Data detail kebersihan tidak valid.</div>
                    <?php endif; ?>

                    <?php foreach ($detail as $i => $row): ?>
                        <div class="area-row border rounded p-3 mb-3 bg-white">
                            <div class="form-row">
                                <div class="col-md-3 mb-2">
                                    <label>Bagian</label>
                                    <input type="text" name="bagian[]" class="form-control" value="<?= html_escape($row['bagian'] ?? '') ?>" <?= !$is_audit ? 'readonly' : ''; ?>>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label>Kondisi</label>
                                    <?php
                                    $dipilih = array_map('trim', explode(',', (string) ($row['kondisi'] ?? '')));
                                    $bersih  = (count($dipilih) === 1 && in_array($dipilih[0], ['', '0', 'bersih'], true));
                                    ?>
                                    <div class="radio-pills">
                                        <?php foreach ($opsi_kondisi as $key => $label): ?>
                                            <?php $checked = ((string) $key === '0') ? $bersih : in_array((string) $key, $dipilih, true); ?>
                                            <label class="radio-pill <?= (string) $key === '0' ? 'is-ok' : 'is-out' ?>">
                                                <input class="kondisi-checkbox" type="checkbox" name="kondisi[<?= $i ?>][]" value="<?= $key ?>" <?= $checked ? 'checked' : '' ?>>
                                                <span title="<?= html_escape($label) ?>"><?= (string) $key === '0' ? 'Bersih' : $key ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label>Problem</label>
                                    <input type="text" name="problem[]" class="form-control" value="<?= html_escape($row['problem'] ?? '') ?>">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label>Tindakan</label>
                                    <input type="text" name="tindakan[]" class="form-control" value="<?= html_escape($row['tindakan'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'kebersihanruang/audit' : 'kebersihanruang') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.area-row').forEach(function (row) {
            const checkboxes = row.querySelectorAll('.kondisi-checkbox');
            const bersih = Array.from(checkboxes).find(function (cb) { return cb.value === '0'; });

            function sinkron() {
                const adaLain = Array.from(checkboxes).some(function (cb) { return cb !== bersih && cb.checked; });
                bersih.disabled = adaLain;
                checkboxes.forEach(function (cb) {
                    if (cb !== bersih) { cb.disabled = bersih.checked; }
                });
            }

            checkboxes.forEach(function (cb) {
                cb.addEventListener('change', function () {
                    if (cb === bersih && bersih.checked) {
                        checkboxes.forEach(function (x) { if (x !== bersih) { x.checked = false; } });
                    } else if (cb !== bersih && cb.checked) {
                        bersih.checked = false;
                    }
                    sinkron();
                });
            });
            sinkron();
        });
    });
</script>