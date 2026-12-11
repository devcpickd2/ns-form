<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Kebersihan Ruang Produksi</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('kebersihanruang') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Kebersihan Ruang Produksi
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <?php
    $produksi_input = $this->session->userdata('produksi_input');
    $tanggal = set_value('date', isset($produksi_input['tanggal']) ? $produksi_input['tanggal'] : date("Y-m-d"));
    $shift = set_value('shift', isset($produksi_input['shift']) ? $produksi_input['shift'] : '');
    $kondisi_options = array_merge(['bersih'], range(1, 6));
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kebersihanruang/tambah'); ?>" enctype="multipart/form-data">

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
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= $tanggal ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option disabled <?= empty($shift) ? 'selected' : '' ?>>Pilih Shift</option>
                                <option value="1" <?= $shift == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $shift == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $shift == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Lokasi</label>
                            <select name="lokasi" id="lokasiDropdown" class="form-control <?= form_error('lokasi') ? 'is-invalid' : '' ?>">
                                <option value="">-- Pilih Lokasi --</option>
                                <?php foreach ($ruang as $item): ?>
                                    <option value="<?= html_escape($item->lokasi); ?>" <?= set_value('lokasi') == $item->lokasi ? 'selected' : ''; ?>><?= html_escape($item->lokasi); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('lokasi') ? 'd-block' : '' ?>"><?= form_error('lokasi') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Detail per lokasi (ditampilkan lewat JS sesuai Lokasi) -->
                <?php foreach ($ruang as $ruangItem): ?>
                    <?php
                    $areaList = json_decode($ruangItem->area, true);
                    if (!is_array($areaList)) {
                        $areaList = array();
                    }
                    $formId = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($ruangItem->lokasi)), '-');
                    ?>
                    <div id="form-<?= $formId; ?>" class="form-section form-area d-none">
                        <div class="form-section__title"><i class="fas fa-broom"></i> <?= html_escape($ruangItem->lokasi); ?></div>

                        <?php foreach ($areaList as $index => $area): ?>
                            <?php
                            $namaBagian = isset($area['nama']) ? $area['nama'] : '';
                            $indexArea = $formId . '-' . $index;
                            ?>
                            <div class="area-row border rounded p-3 mb-3 bg-white">
                                <div class="form-row">
                                    <div class="col-md-3 mb-2">
                                        <label>Bagian</label>
                                        <input type="text" name="bagian[]" class="form-control <?= form_error('bagian[]') ? 'is-invalid' : '' ?>" value="<?= html_escape($namaBagian); ?>" readonly>
                                        <div class="invalid-feedback <?= form_error('bagian[]') ? 'd-block' : '' ?>"><?= form_error('bagian[]') ?></div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label>Kondisi</label>
                                        <div class="radio-pills">
                                            <?php foreach ($kondisi_options as $opt): ?>
                                                <?php $value = (string) $opt; ?>
                                                <label class="radio-pill <?= $value === 'bersih' ? 'is-ok' : 'is-out' ?>">
                                                    <input class="kondisi-checkbox" type="checkbox" name="kondisi[<?= $index ?>][]" value="<?= $value ?>" <?= set_checkbox("kondisi[$index][]", $value) ?>>
                                                    <span><?= ucfirst($value) ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="invalid-feedback d-block"><?= form_error("kondisi[$index][]") ?></div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label>Problem</label>
                                        <input type="text" name="problem[]" class="form-control <?= form_error('problem[]') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('problem[]')); ?>">
                                        <div class="invalid-feedback <?= form_error('problem[]') ? 'd-block' : '' ?>"><?= form_error('problem[]') ?></div>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label>Tindakan</label>
                                        <input type="text" name="tindakan[]" class="form-control <?= form_error('tindakan[]') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('tindakan[]')); ?>">
                                        <div class="invalid-feedback <?= form_error('tindakan[]') ? 'd-block' : '' ?>"><?= form_error('tindakan[]') ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('kebersihanruang') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const lokasiDropdown = document.getElementById('lokasiDropdown');

    function buatFormId(lokasi) {
        return lokasi.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    }

    function tampilkanFormLokasi() {
        const selected = lokasiDropdown.value;
        document.querySelectorAll('.form-area').forEach(function (form) {
            form.classList.add('d-none');
            form.querySelectorAll('input, select, textarea').forEach(function (el) {
                el.disabled = true;
            });
        });

        if (selected === '') {
            return;
        }

        const targetForm = document.getElementById('form-' + buatFormId(selected));
        if (targetForm) {
            targetForm.classList.remove('d-none');
            targetForm.querySelectorAll('input, select, textarea').forEach(function (el) {
                el.disabled = false;
            });
        }
    }

    lokasiDropdown.addEventListener('change', tampilkanFormLokasi);
    document.addEventListener('DOMContentLoaded', tampilkanFormLokasi);
</script>

<!-- Checkbox kondisi: "Bersih" tidak bisa dipilih bersamaan dengan kondisi 1-6 -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.area-row').forEach(function (row) {
            const checkboxes = row.querySelectorAll('.kondisi-checkbox');
            const bersih = Array.from(checkboxes).find(function (cb) { return cb.value === 'bersih'; });

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    if (checkbox === bersih) {
                        checkboxes.forEach(function (cb) {
                            if (cb !== bersih) {
                                if (bersih.checked) { cb.checked = false; }
                                cb.disabled = bersih.checked;
                            }
                        });
                    } else {
                        const adaLain = Array.from(checkboxes).some(function (cb) {
                            return cb !== bersih && cb.checked;
                        });
                        if (adaLain) { bersih.checked = false; }
                        bersih.disabled = adaLain;
                    }
                });
            });
        });
    });
</script>