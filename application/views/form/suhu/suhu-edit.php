<?php
$is_audit = (int) $suhu->is_audit === 1 && !is_mode_audit();

$lokasi_data = json_decode($suhu->lokasi, true) ?: [];
$suhu_val = '';
$rh_produksi_val = '';
$suhu_packing_val = '';
$rh_packing_val = '';
$suhu_gudang_val = '';
$rh_gudang_val = '';

foreach ($lokasi_data as $lok) {
    if ($lok['nama'] == 'Ruang Produksi') {
        $suhu_val = $lok['suhu'];
        $rh_produksi_val = $lok['rh'];
    } elseif ($lok['nama'] == 'Area Packing') {
        $suhu_packing_val = $lok['suhu'];
        $rh_packing_val = $lok['rh'];
    } elseif ($lok['nama'] == 'Gudang Finish Good') {
        $suhu_gudang_val = $lok['suhu'];
        $rh_gudang_val = $lok['rh'];
    }
}

$nilai_sebelumnya = [
    'suhu_produksi' => $suhu_val,
    'rh_produksi' => $rh_produksi_val,
    'suhu_packing' => $suhu_packing_val,
    'rh_packing' => $rh_packing_val,
    'suhu_gudang' => $suhu_gudang_val,
    'rh_gudang' => $rh_gudang_val
];

$standar_suhu = [];
foreach ($audit_rules ?? [] as $rule) {
    $standar_suhu[$rule->field_name] = [
        'standard_min' => (float) $rule->standard_min,
        'standard_max' => (float) $rule->standard_max
    ];
}

function nilai_audit_suhu($field, $standar_suhu, $nilai_lama, $is_audit)
{
    if (!$is_audit || !isset($standar_suhu[$field]) || !is_numeric($nilai_lama)) {
        return $nilai_lama;
    }

    $min = $standar_suhu[$field]['standard_min'];
    $max = $standar_suhu[$field]['standard_max'];

    // Jika nilai lama masih sesuai standar, pertahankan
    if ((float) $nilai_lama >= $min && (float) $nilai_lama <= $max) {
        return $nilai_lama;
    }

    // Jika di luar standar, isi angka desimal 1 digit dalam rentang standar
    $min_int = (int) round($min * 10);
    $max_int = (int) round($max * 10);

    if ($min_int <= $max_int) {
        return number_format(mt_rand($min_int, $max_int) / 10, 1, '.', '');
    }

    return $nilai_lama;
}

$suhu_val = nilai_audit_suhu('suhu_produksi', $standar_suhu, $suhu_val, $is_audit);
$rh_produksi_val = nilai_audit_suhu('rh_produksi', $standar_suhu, $rh_produksi_val, $is_audit);
$suhu_packing_val = nilai_audit_suhu('suhu_packing', $standar_suhu, $suhu_packing_val, $is_audit);
$rh_packing_val = nilai_audit_suhu('rh_packing', $standar_suhu, $rh_packing_val, $is_audit);
$suhu_gudang_val = nilai_audit_suhu('suhu_gudang', $standar_suhu, $suhu_gudang_val, $is_audit);
$rh_gudang_val = nilai_audit_suhu('rh_gudang', $standar_suhu, $rh_gudang_val, $is_audit);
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
        <?= $is_audit ? '' : 'Detail Pemeriksaan Suhu Ruang dan Kelembaban Ruang'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'suhu/audit' : 'suhu') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Pemeriksaan Suhu Ruang dan Kelembaban Ruang Audit' : 'Daftar Pemeriksaan Suhu Ruang dan Kelembaban Ruang'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('suhu/edit/' . $suhu->uuid); ?>" id="formEditSuhu">

                <!-- Informasi Umum -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control" value="<?= set_value('date', $suhu->date) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select class="form-control" name="shift" required>
                                <option value="1" <?= $suhu->shift == 1 ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $suhu->shift == 2 ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $suhu->shift == 3 ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="pukul" class="form-control" value="<?= set_value('pukul', $suhu->pukul) ?>" min="01:00" max="23:00" step="3600" required>
                        </div>
                    </div>
                </div>

                <h5 class="form-heading"><i class="fas fa-thermometer-half"></i> Input Suhu &amp; RH</h5>

                <!-- Ruang Produksi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-industry"></i> Ruang Produksi</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Suhu (20 - 30 °C)</label>
                            <input type="number" step="0.1" class="form-control" id="suhu_produksi"
                            data-min="20" data-max="30" data-unit="°C"
                            value="<?= html_escape($suhu_val) ?>" required>
                            <?php if ($is_audit && isset($standar_suhu['suhu_produksi']) && is_numeric($nilai_sebelumnya['suhu_produksi']) && ((float) $nilai_sebelumnya['suhu_produksi'] < $standar_suhu['suhu_produksi']['standard_min'] || (float) $nilai_sebelumnya['suhu_produksi'] > $standar_suhu['suhu_produksi']['standard_max'])): ?>
                            <small class="text-danger d-block">Nilai sebelumnya: <?= html_escape($nilai_sebelumnya['suhu_produksi']) ?> °C</small>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>RH (40 - 70 %)</label>
                        <input type="number" step="0.1" class="form-control" id="rh_produksi"
                        data-min="40" data-max="70" data-unit="%"
                        value="<?= html_escape($rh_produksi_val) ?>" required>
                        <?php if ($is_audit && isset($standar_suhu['rh_produksi']) && is_numeric($nilai_sebelumnya['rh_produksi']) && ((float) $nilai_sebelumnya['rh_produksi'] < $standar_suhu['rh_produksi']['standard_min'] || (float) $nilai_sebelumnya['rh_produksi'] > $standar_suhu['rh_produksi']['standard_max'])): ?>
                        <small class="text-danger d-block">Nilai sebelumnya: <?= html_escape($nilai_sebelumnya['rh_produksi']) ?> %</small>
                    <?php endif; ?>
                </div>
            </div>
            <input type="hidden" name="lokasi[]" id="lokasi_produksi" value="">
        </div>

        <!-- Area Packing -->
        <div class="form-section">
            <div class="form-section__title"><i class="fas fa-box"></i> Area Packing</div>
            <div class="form-row">
                <div class="col-md-6 mb-3">
                    <label>Suhu (20 - 30 °C)</label>
                    <input type="number" step="0.1" class="form-control" id="suhu_packing"
                    data-min="20" data-max="30" data-unit="°C"
                    value="<?= html_escape($suhu_packing_val) ?>" required>
                    <?php if ($is_audit && isset($standar_suhu['suhu_packing']) && is_numeric($nilai_sebelumnya['suhu_packing']) && ((float) $nilai_sebelumnya['suhu_packing'] < $standar_suhu['suhu_packing']['standard_min'] || (float) $nilai_sebelumnya['suhu_packing'] > $standar_suhu['suhu_packing']['standard_max'])): ?>
                    <small class="text-danger d-block">Nilai sebelumnya: <?= html_escape($nilai_sebelumnya['suhu_packing']) ?> °C</small>
                <?php endif; ?>
            </div>
            <div class="col-md-6 mb-3">
                <label>RH (40 - 70 %)</label>
                <input type="number" step="0.1" class="form-control" id="rh_packing"
                data-min="40" data-max="70" data-unit="%"
                value="<?= html_escape($rh_packing_val) ?>" required>
                <?php if ($is_audit && isset($standar_suhu['rh_packing']) && is_numeric($nilai_sebelumnya['rh_packing']) && ((float) $nilai_sebelumnya['rh_packing'] < $standar_suhu['rh_packing']['standard_min'] || (float) $nilai_sebelumnya['rh_packing'] > $standar_suhu['rh_packing']['standard_max'])): ?>
                <small class="text-danger d-block">Nilai sebelumnya: <?= html_escape($nilai_sebelumnya['rh_packing']) ?> %</small>
            <?php endif; ?>
        </div>
    </div>
    <input type="hidden" name="lokasi[]" id="lokasi_packing" value="">
</div>

<!-- Gudang Finish Good -->
<div class="form-section">
    <div class="form-section__title"><i class="fas fa-warehouse"></i> Gudang Finish Good</div>
    <div class="form-row">
        <div class="col-md-6 mb-3">
            <label>Suhu (28 - 36 °C)</label>
            <input type="number" step="0.1" class="form-control" id="suhu_gudang"
            data-min="28" data-max="36" data-unit="°C"
            value="<?= html_escape($suhu_gudang_val) ?>" required>
            <?php if ($is_audit && isset($standar_suhu['suhu_gudang']) && is_numeric($nilai_sebelumnya['suhu_gudang']) && ((float) $nilai_sebelumnya['suhu_gudang'] < $standar_suhu['suhu_gudang']['standard_min'] || (float) $nilai_sebelumnya['suhu_gudang'] > $standar_suhu['suhu_gudang']['standard_max'])): ?>
            <small class="text-danger d-block">Nilai sebelumnya: <?= html_escape($nilai_sebelumnya['suhu_gudang']) ?> °C</small>
        <?php endif; ?>
    </div>
    <div class="col-md-6 mb-3">
        <label>RH (40 - 80 %)</label>
        <input type="number" step="0.1" class="form-control" id="rh_gudang"
        data-min="40" data-max="80" data-unit="%"
        value="<?= html_escape($rh_gudang_val) ?>" required>
        <?php if ($is_audit && isset($standar_suhu['rh_gudang']) && is_numeric($nilai_sebelumnya['rh_gudang']) && ((float) $nilai_sebelumnya['rh_gudang'] < $standar_suhu['rh_gudang']['standard_min'] || (float) $nilai_sebelumnya['rh_gudang'] > $standar_suhu['rh_gudang']['standard_max'])): ?>
        <small class="text-danger d-block">Nilai sebelumnya: <?= html_escape($nilai_sebelumnya['rh_gudang']) ?> %</small>
    <?php endif; ?>
</div>
</div>
<input type="hidden" name="lokasi[]" id="lokasi_gudang" value="">
</div>

<div class="form-group mb-3">
    <label>Keterangan</label>
    <textarea name="keterangan" class="form-control" rows="2" placeholder="Opsional..."><?= set_value('keterangan', $suhu->keterangan) ?></textarea>
</div>

<div class="form-group mb-4">
    <label>Catatan</label>
    <textarea name="catatan" class="form-control" rows="2" placeholder="Opsional..."><?= set_value('catatan', $suhu->catatan) ?></textarea>
</div>

<div class="form-actions text-left">
    <button type="submit" class="btn btn-success px-4">
        <i class="fa fa-save"></i> Simpan
    </button>
    <a href="<?= base_url($is_audit ? 'suhu/audit' : 'suhu') ?>" class="btn btn-danger px-4">
        <i class="fa fa-times"></i> Batal
    </a>
</div>
</form>
</div>
</div>
</div>

<script>
    // Alert di luar standar (dicek juga saat halaman dibuka, karena form edit sudah berisi nilai)
    document.querySelectorAll('input[data-min][data-max]').forEach(function (input) {
        const note = document.createElement('small');
        note.className = 'form-warning';
        input.insertAdjacentElement('afterend', note);

        function cek() {
            const val = parseFloat(input.value);
            const min = parseFloat(input.dataset.min);
            const max = parseFloat(input.dataset.max);
            const out = !isNaN(val) && (val < min || val > max);

            note.textContent = out
            ? `⚠ Di luar standar (${min} - ${max} ${input.dataset.unit})`
            : '';
            input.classList.toggle('is-out-of-range', out);
        }

        input.addEventListener('input', cek);
        cek();
    });

    document.getElementById('formEditSuhu').addEventListener('submit', function () {
        // Ruang Produksi
        const suhu_produksi = document.getElementById('suhu_produksi').value.trim();
        const rh_produksi = document.getElementById('rh_produksi').value.trim();
        document.getElementById('lokasi_produksi').value = `Ruang Produksi|${suhu_produksi}|${rh_produksi}`;

        // Area Packing
        const suhu_packing = document.getElementById('suhu_packing').value.trim();
        const rh_packing = document.getElementById('rh_packing').value.trim();
        document.getElementById('lokasi_packing').value = `Area Packing|${suhu_packing}|${rh_packing}`;

        // Gudang Finish Good
        const suhu_gudang = document.getElementById('suhu_gudang').value.trim();
        const rh_gudang = document.getElementById('rh_gudang').value.trim();
        document.getElementById('lokasi_gudang').value = `Gudang Finish Good|${suhu_gudang}|${rh_gudang}`;
    });
</script>