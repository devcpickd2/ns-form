<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Kondisi Kerja Selama Produksi</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('kondisikerja') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Kondisi Kerja Selama Produksi
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <?php
    $produksi_input = $this->session->userdata('produksi_input');
    $tanggal = set_value('date', isset($produksi_input['tanggal']) ? $produksi_input['tanggal'] : date("Y-m-d"));
    $shift = set_value('shift', isset($produksi_input['shift']) ? $produksi_input['shift'] : '');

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
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kondisikerja/tambah'); ?>" enctype="multipart/form-data">

                <!-- Informasi Umum -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-3 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= $tanggal ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option disabled <?= empty($shift) ? 'selected' : '' ?>>Pilih Shift</option>
                                <option value="1" <?= $shift == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $shift == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $shift == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Area</label>
                            <input type="text" name="area" class="form-control <?= form_error('area') ? 'is-invalid' : '' ?>" value="<?= set_value('area'); ?>">
                            <div class="invalid-feedback <?= form_error('area') ? 'd-block' : '' ?>"><?= form_error('area') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="waktu" class="form-control <?= form_error('waktu') ? 'is-invalid' : '' ?>" value="<?= date("H:i") ?>">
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
                                    <option value="<?= $value ?>" <?= set_value('kondisi_higiene') == $value ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('kondisi_higiene') ? 'd-block' : '' ?>"><?= form_error('kondisi_higiene') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Problem</label>
                            <textarea class="form-control" name="problem_higiene" rows="2" placeholder="Opsional..."></textarea>
                            <div class="invalid-feedback <?= form_error('problem_higiene') ? 'd-block' : '' ?>"><?= form_error('problem_higiene') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Tindakan Koreksi</label>
                            <textarea class="form-control" name="tindakan_higiene" rows="2" placeholder="Opsional..."></textarea>
                            <div class="invalid-feedback <?= form_error('tindakan_higiene') ? 'd-block' : '' ?>"><?= form_error('tindakan_higiene') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Kebersihan Area -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-broom"></i> Kebersihan Area</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Kondisi</label>
                            <select name="kondisi_kebersihan" class="form-control <?= form_error('kondisi_kebersihan') ? 'is-invalid' : '' ?>">
                                <option value="">-- Pilih Kondisi --</option>
                                <?php foreach ($options as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= set_value('kondisi_kebersihan') == $value ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('kondisi_kebersihan') ? 'd-block' : '' ?>"><?= form_error('kondisi_kebersihan') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Problem</label>
                            <textarea class="form-control" name="problem_kebersihan" rows="2" placeholder="Opsional..."></textarea>
                            <div class="invalid-feedback <?= form_error('problem_kebersihan') ? 'd-block' : '' ?>"><?= form_error('problem_kebersihan') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Tindakan Koreksi</label>
                            <textarea class="form-control" name="tindakan_kebersihan" rows="2" placeholder="Opsional..."></textarea>
                            <div class="invalid-feedback <?= form_error('tindakan_kebersihan') ? 'd-block' : '' ?>"><?= form_error('tindakan_kebersihan') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."></textarea>
                    <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('kondisikerja') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>