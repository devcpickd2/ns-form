<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Ketidaksesuaian Produk</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('ketidaksesuaian') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Ketidaksesuaian Produk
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
            <form method="post" action="<?= base_url('ketidaksesuaian/tambah'); ?>" enctype="multipart/form-data">

                <!-- Informasi Pemeriksaan -->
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
                            <label>Pukul</label>
                            <input type="time" name="waktu" class="form-control <?= form_error('waktu') ? 'is-invalid' : '' ?>" value="<?= set_value('waktu', date('H:i')) ?>">
                            <div class="invalid-feedback <?= form_error('waktu') ? 'd-block' : '' ?>"><?= form_error('waktu') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Nama Produk</label>
                            <select name="nama_produk" class="form-control <?= form_error('nama_produk') ? 'is-invalid' : '' ?>">
                                <option value="">Pilih Produk</option>
                                <?php foreach ($produk as $p): ?>
                                    <option value="<?= html_escape($p->nama_produk) ?>" <?= set_value('nama_produk') == $p->nama_produk ? 'selected' : '' ?>>
                                        <?= html_escape($p->nama_produk) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Ketidaksesuaian -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-exclamation-triangle"></i> Ketidaksesuaian</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Uraian Ketidaksesuaian</label>
                            <textarea class="form-control" name="ketidaksesuaian" rows="3"><?= set_value('ketidaksesuaian') ?></textarea>
                            <div class="invalid-feedback <?= form_error('ketidaksesuaian') ? 'd-block' : '' ?>"><?= form_error('ketidaksesuaian') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Analisis Penyebab / Kategori Bahaya</label>
                            <textarea class="form-control" name="penyebab" rows="3"><?= set_value('penyebab') ?></textarea>
                            <div class="invalid-feedback <?= form_error('penyebab') ? 'd-block' : '' ?>"><?= form_error('penyebab') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tindakan / Disposisi</label>
                            <textarea class="form-control" name="tindakan" rows="3"><?= set_value('tindakan') ?></textarea>
                            <div class="invalid-feedback <?= form_error('tindakan') ? 'd-block' : '' ?>"><?= form_error('tindakan') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Verifikasi</label>
                            <textarea class="form-control" name="verifikasi" rows="3"><?= set_value('verifikasi') ?></textarea>
                            <div class="invalid-feedback <?= form_error('verifikasi') ? 'd-block' : '' ?>"><?= form_error('verifikasi') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= set_value('catatan') ?></textarea>
                    <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('ketidaksesuaian') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>