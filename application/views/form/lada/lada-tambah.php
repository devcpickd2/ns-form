<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Pemeriksaan Giling Lada</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('lada') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    Daftar Laporan Pemeriksaan Giling Lada
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <?php
    $produksi_input = $this->session->userdata('produksi_input');
    $tanggal = set_value('date', isset($produksi_input['tanggal']) ? $produksi_input['tanggal'] : date("Y-m-d"));
    $shift = set_value('shift', isset($produksi_input['shift']) ? $produksi_input['shift'] : '');
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('lada/tambah'); ?>">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title">
                        <i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan
                    </div>

                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= $tanggal ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>">
                                <?= form_error('date') ?>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option disabled <?= empty($shift) ? 'selected' : '' ?>>Pilih Shift</option>
                                <option value="1" <?= $shift == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $shift == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $shift == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>">
                                <?= form_error('shift') ?>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="pukul" class="form-control <?= form_error('pukul') ? 'is-invalid' : '' ?>" value="<?= set_value('pukul', date('H:i')) ?>">
                            <div class="invalid-feedback <?= form_error('pukul') ? 'd-block' : '' ?>">
                                <?= form_error('pukul') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hasil Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title">
                        <i class="fas fa-mortar-pestle"></i> Hasil Pemeriksaan
                    </div>

                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi')) ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>">
                                <?= form_error('kode_produksi') ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Suhu Produk (STD Min 35°C)</label>
                            <input type="number" name="suhu_produk" step="0.01" class="form-control <?= form_error('suhu_produk') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('suhu_produk')) ?>">
                            <div class="invalid-feedback <?= form_error('suhu_produk') ? 'd-block' : '' ?>">
                                <?= form_error('suhu_produk') ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Hasil Giling</label>
                            <input type="text" name="hasil_giling" class="form-control <?= form_error('hasil_giling') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('hasil_giling')) ?>">
                            <div class="invalid-feedback <?= form_error('hasil_giling') ? 'd-block' : '' ?>">
                                <?= form_error('hasil_giling') ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Kadar Air (STD 9 - 12 %)</label>
                            <input type="number" step="0.01" name="kadar_air" class="form-control <?= form_error('kadar_air') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kadar_air')) ?>">
                            <div class="invalid-feedback <?= form_error('kadar_air') ? 'd-block' : '' ?>">
                                <?= form_error('kadar_air') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Keterangan dan Catatan -->
                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Keterangan</label>
                        <textarea class="form-control <?= form_error('keterangan') ? 'is-invalid' : '' ?>" name="keterangan" rows="2"><?= html_escape(set_value('keterangan')) ?></textarea>
                        <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>">
                            <?= form_error('keterangan') ?>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control <?= form_error('catatan') ? 'is-invalid' : '' ?>" name="catatan" rows="2"><?= html_escape(set_value('catatan')) ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>">
                            <?= form_error('catatan') ?>
                        </div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('lada') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>