<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Pemeriksaan Suhu Ruang</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('suhu') ?>" class="text-white"><i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Suhu Ruang</a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('suhu/tambah'); ?>" id="formSuhu">
                <?php
                $produksi_input = $this->session->userdata('produksi_input');

                $jam = date('H:i');

                if ($jam >= '07:00' && $jam <= '14:59') {
                    $shift_otomatis = 1;
                } elseif ($jam >= '15:00' && $jam <= '22:59') {
                    $shift_otomatis = 2;
                } else {
                    $shift_otomatis = 3;
                }

                $selected_shift = isset($produksi_input['shift'])
                ? $produksi_input['shift']
                : $shift_otomatis;
                ?>

                <!-- Informasi Umum -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control"
                            value="<?= isset($produksi_input['tanggal']) ? $produksi_input['tanggal'] : date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select class="form-control" name="shift" required>
                                <option value="1" <?= $selected_shift == 1 ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $selected_shift == 2 ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $selected_shift == 3 ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="pukul" class="form-control" value="<?= date('H:00') ?>" step="3600" required>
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
                            <input type="number" step="0.01" class="form-control" id="suhu_produksi" data-min="20" data-max="30" data-unit="°C" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>RH (40 - 70 %)</label>
                            <input type="number" step="0.01" class="form-control" id="rh_produksi" data-min="40" data-max="70" data-unit="%" required>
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
                            <input type="number" step="0.01" class="form-control" id="suhu_packing" data-min="20" data-max="30" data-unit="°C" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>RH (40 - 70 %)</label>
                            <input type="number" step="0.01" class="form-control" id="rh_packing" data-min="40" data-max="70" data-unit="%" required>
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
                            <input type="number" step="0.01" class="form-control" id="suhu_gudang" data-min="28" data-max="36" data-unit="°C" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>RH (40 - 80 %)</label>
                            <input type="number" step="0.01" class="form-control" id="rh_gudang" data-min="40" data-max="80" data-unit="%" required>
                        </div>
                    </div>
                    <input type="hidden" name="lokasi[]" id="lokasi_gudang" value="">
                </div>

                <div class="form-group mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Opsional..."></textarea>
                </div>

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea name="catatan" class="form-control" rows="2" placeholder="Opsional..."></textarea>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('suhu') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('input[data-min][data-max]').forEach(function (input) {
        const note = document.createElement('small');
        note.className = 'form-warning';
        input.insertAdjacentElement('afterend', note);

        input.addEventListener('input', function () {
            const val = parseFloat(input.value);
            const min = parseFloat(input.dataset.min);
            const max = parseFloat(input.dataset.max);
            const out = !isNaN(val) && (val < min || val > max);

            note.textContent = out
            ? `⚠ Di luar standar (${min} - ${max} ${input.dataset.unit})`
            : '';
            input.classList.toggle('is-out-of-range', out);
        });
    });
    document.getElementById('formSuhu').addEventListener('submit', function (e) {
        const suhu_produksi = document.getElementById('suhu_produksi').value.trim();
        const rh_produksi = document.getElementById('rh_produksi').value.trim();
        document.getElementById('lokasi_produksi').value = `Ruang Produksi|${suhu_produksi}|${rh_produksi}`;

        const suhu_packing = document.getElementById('suhu_packing').value.trim();
        const rh_packing = document.getElementById('rh_packing').value.trim();
        document.getElementById('lokasi_packing').value = `Area Packing|${suhu_packing}|${rh_packing}`;

        const suhu_gudang = document.getElementById('suhu_gudang').value.trim();
        const rh_gudang = document.getElementById('rh_gudang').value.trim();
        document.getElementById('lokasi_gudang').value = `Gudang Finish Good|${suhu_gudang}|${rh_gudang}`;
    });
</script>