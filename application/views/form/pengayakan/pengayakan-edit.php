<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $pengayakan->is_audit === 1 && !is_mode_audit();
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
        <?= $is_audit ? '' : 'Detail Pemeriksaan Pengayakan'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'pengayakan/audit' : 'pengayakan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Pemeriksaan Pengayakan' : 'Daftar Laporan Pemeriksaan Pengayakan'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('pengayakan/edit/' . $pengayakan->uuid); ?>">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $pengayakan->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="1" <?= set_value('shift', $pengayakan->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $pengayakan->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $pengayakan->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Barang -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Barang</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control <?= form_error('nama_barang') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_barang', $pengayakan->nama_barang)) ?>" <?= !$is_audit ? 'readonly' : ''; ?>>
                            <div class="invalid-feedback <?= form_error('nama_barang') ? 'd-block' : '' ?>"><?= form_error('nama_barang') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi', $pengayakan->kode_produksi)) ?>" <?= !$is_audit ? 'readonly' : ''; ?>>
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Expired Date</label>
                            <input type="date" name="expired_date" class="form-control <?= form_error('expired_date') ? 'is-invalid' : '' ?>" value="<?= set_value('expired_date', $pengayakan->expired_date) ?>">
                            <div class="invalid-feedback <?= form_error('expired_date') ? 'd-block' : '' ?>"><?= form_error('expired_date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Jumlah Barang</label>
                            <input type="text" name="jumlah_barang" class="form-control <?= form_error('jumlah_barang') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('jumlah_barang', $pengayakan->jumlah_barang)) ?>">
                            <div class="invalid-feedback <?= form_error('jumlah_barang') ? 'd-block' : '' ?>"><?= form_error('jumlah_barang') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Kontaminasi Benda Asing -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-search"></i> Kontaminasi Benda Asing</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Screen Mess</label>
                            <input type="text" name="kba_screenmess" class="form-control <?= form_error('kba_screenmess') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kba_screenmess', $pengayakan->kba_screenmess)) ?>">
                            <div class="invalid-feedback <?= form_error('kba_screenmess') ? 'd-block' : '' ?>"><?= form_error('kba_screenmess') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kerikil</label>
                            <input type="text" name="kba_kerikil" class="form-control <?= form_error('kba_kerikil') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kba_kerikil', $pengayakan->kba_kerikil)) ?>">
                            <div class="invalid-feedback <?= form_error('kba_kerikil') ? 'd-block' : '' ?>"><?= form_error('kba_kerikil') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Benang</label>
                            <input type="text" name="kba_benang" class="form-control <?= form_error('kba_benang') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kba_benang', $pengayakan->kba_benang)) ?>">
                            <div class="invalid-feedback <?= form_error('kba_benang') ? 'd-block' : '' ?>"><?= form_error('kba_benang') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Kondisi Screen Ayakan</label>
                        <textarea class="form-control" name="kondisi" rows="2"><?= html_escape(set_value('kondisi', $pengayakan->kondisi)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('kondisi') ? 'd-block' : '' ?>"><?= form_error('kondisi') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('catatan', $pengayakan->catatan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'pengayakan/audit' : 'pengayakan') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>