<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Kebersihan Karyawan</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a class="text-white" href="<?= base_url('kebersihankaryawan') ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Kebersihan Karyawan
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <?php
    $produksi_input = $this->session->userdata('produksi_input');
    $tanggal = set_value('date', isset($produksi_input['tanggal']) ? $produksi_input['tanggal'] : date("Y-m-d"));
    $shift = set_value('shift', isset($produksi_input['shift']) ? $produksi_input['shift'] : '');

    $kebersihan_items = [
        'seragam' => 'Seragam',
        'apron' => 'Apron',
        'tangan_kuku' => 'Tangan dan Kuku',
        'kosmetik' => 'Kosmetik',
        'perhiasan' => 'Perhiasan',
        'masker' => 'Masker',
        'topi_hairnet' => 'Topi / Hairnet',
        'sepatu' => 'Sepatu Kerja'
    ];
    $opsi = [
        'ok' => ['Oke', 'is-ok'],
        'tidak oke' => ['Tidak Oke', 'is-out'],
        'tidak dipakai' => ['Tidak Dipakai', 'is-na']
    ];
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kebersihankaryawan/tambah'); ?>" enctype="multipart/form-data">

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
                            <label>Nama</label>
                            <input type="text" name="nama" value="<?= set_value('nama'); ?>" class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>">
                            <div class="invalid-feedback <?= form_error('nama') ? 'd-block' : '' ?>"><?= form_error('nama') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Bagian</label>
                            <input type="text" name="bagian" value="<?= set_value('bagian'); ?>" class="form-control <?= form_error('bagian') ? 'is-invalid' : '' ?>">
                            <div class="invalid-feedback <?= form_error('bagian') ? 'd-block' : '' ?>"><?= form_error('bagian') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Kebersihan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-user-check"></i> Kebersihan</div>
                    <div class="form-row">
                        <?php foreach ($kebersihan_items as $name => $label): ?>
                            <div class="col-md-3 mb-3">
                                <div class="radio-item">
                                    <label><?= $label ?></label>
                                    <div class="radio-pills">
                                        <?php foreach ($opsi as $val => $o): ?>
                                            <label class="radio-pill <?= $o[1] ?>">
                                                <input type="radio" name="<?= $name ?>" value="<?= $val ?>" <?= set_value($name) == $val ? 'checked' : '' ?>>
                                                <span><?= $o[0] ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="invalid-feedback d-block"><?= form_error($name) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Tindakan Koreksi</label>
                        <textarea name="tindakan" rows="2" placeholder="Opsional..." class="form-control <?= form_error('tindakan') ? 'is-invalid' : '' ?>"><?= set_value('tindakan'); ?></textarea>
                        <div class="invalid-feedback"><?= form_error('tindakan') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea name="catatan" rows="2" placeholder="Opsional..." class="form-control <?= form_error('catatan') ? 'is-invalid' : '' ?>"><?= set_value('catatan'); ?></textarea>
                        <div class="invalid-feedback"><?= form_error('catatan') ?></div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('kebersihankaryawan') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>