<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Data Pemusnahan Barang / Produk</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('pemusnahan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Data Pemusnahan Barang / Produk
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('pemusnahan/tambah'); ?>" enctype="multipart/form-data">

                <!-- Informasi Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Informasi Produk</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', date('Y-m-d')) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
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
                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi')) ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Best Before</label>
                            <input type="date" name="best_before" class="form-control <?= form_error('best_before') ? 'is-invalid' : '' ?>" value="<?= set_value('best_before', date('Y-m-d', strtotime('+1 year'))) ?>">
                            <div class="invalid-feedback <?= form_error('best_before') ? 'd-block' : '' ?>"><?= form_error('best_before') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Analisa -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-search"></i> Analisa</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Analisa Masalah</label>
                            <textarea class="form-control" name="analisa" rows="3"><?= set_value('analisa') ?></textarea>
                            <div class="invalid-feedback <?= form_error('analisa') ? 'd-block' : '' ?>"><?= form_error('analisa') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Opsional..."><?= set_value('keterangan') ?></textarea>
                            <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('pemusnahan') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>