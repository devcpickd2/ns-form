<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Pemeriksaan Kekuatan Magnet Trap</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('kekuatanmagnet') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Kekuatan Magnet Trap
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kekuatanmagnet/tambah'); ?>" enctype="multipart/form-data">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', date('Y-m-d')) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Nama Alat</label>
                            <input type="text" name="nama_alat" class="form-control <?= form_error('nama_alat') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_alat')); ?>">
                            <div class="invalid-feedback <?= form_error('nama_alat') ? 'd-block' : '' ?>"><?= form_error('nama_alat') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Hasil Pengukuran -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-magnet"></i> Hasil Pengukuran</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nilai Pengukuran (Gauss)</label>
                            <input type="text" name="nilai" class="form-control <?= form_error('nilai') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nilai')); ?>">
                            <div class="invalid-feedback <?= form_error('nilai') ? 'd-block' : '' ?>"><?= form_error('nilai') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="2" placeholder="Opsional..."><?= set_value('keterangan') ?></textarea>
                        <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= set_value('catatan') ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('kekuatanmagnet') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>