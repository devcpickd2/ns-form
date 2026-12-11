<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Retain Sample Report</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('retain') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Retain Sample Report
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('retain/tambah'); ?>" enctype="multipart/form-data">

                <!-- Informasi Sample -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Sample</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', date('Y-m-d')) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Plant</label>
                            <select name="plant" class="form-control <?= form_error('plant') ? 'is-invalid' : '' ?>">
                                <option disabled <?= set_value('plant') == '' ? 'selected' : '' ?>>Pilih Plant</option>
                                <?php foreach ($plant as $val): ?>
                                    <option value="<?= $val->uuid; ?>" <?= set_select('plant', $val->uuid); ?>><?= html_escape($val->plant); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('plant') ? 'd-block' : '' ?>"><?= form_error('plant') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Sample Type</label>
                            <input type="text" name="sample_type" class="form-control <?= form_error('sample_type') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('sample_type')) ?>">
                            <div class="invalid-feedback <?= form_error('sample_type') ? 'd-block' : '' ?>"><?= form_error('sample_type') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Sample Storage</label>
                            <select name="sample_storage" class="form-control <?= form_error('sample_storage') ? 'is-invalid' : '' ?>">
                                <option value="">Pilih Kondisi</option>
                                <option value="Dry" <?= set_value('sample_storage') == 'Dry' ? 'selected' : '' ?>>Dry</option>
                                <option value="Other" <?= set_value('sample_storage') == 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('sample_storage') ? 'd-block' : '' ?>"><?= form_error('sample_storage') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Produk</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Description</label>
                            <select name="deskripsi" class="form-control <?= form_error('deskripsi') ? 'is-invalid' : '' ?>">
                                <option value="">Pilih Produk</option>
                                <?php foreach ($produk as $p): ?>
                                    <option value="<?= html_escape($p->nama_produk) ?>" <?= set_value('deskripsi') == $p->nama_produk ? 'selected' : '' ?>>
                                        <?= html_escape($p->nama_produk) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('deskripsi') ? 'd-block' : '' ?>"><?= form_error('deskripsi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Production Code</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi')) ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Best Before</label>
                            <input type="date" name="best_before" class="form-control <?= form_error('best_before') ? 'is-invalid' : '' ?>" value="<?= set_value('best_before', date('Y-m-d')) ?>">
                            <div class="invalid-feedback <?= form_error('best_before') ? 'd-block' : '' ?>"><?= form_error('best_before') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Quantity</label>
                            <input type="text" name="quantity" class="form-control <?= form_error('quantity') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('quantity')) ?>">
                            <div class="invalid-feedback <?= form_error('quantity') ? 'd-block' : '' ?>"><?= form_error('quantity') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Remarks</label>
                        <textarea class="form-control" name="remark" rows="2" placeholder="Opsional..."><?= set_value('remark') ?></textarea>
                        <div class="invalid-feedback <?= form_error('remark') ? 'd-block' : '' ?>"><?= form_error('remark') ?></div>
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
                    <a href="<?= base_url('retain') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>