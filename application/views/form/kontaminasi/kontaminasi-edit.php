<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $kontaminasi->is_audit === 1 && !is_mode_audit();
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
        <?= $is_audit ? '' : 'Detail Kontaminasi Benda Asing'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'kontaminasi/audit' : 'kontaminasi') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Kontaminasi Benda Asing Audit' : 'Daftar Kontaminasi Benda Asing'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php $nama_produk_val = set_value('nama_produk', $kontaminasi->nama_produk); ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('kontaminasi/edit/' . $kontaminasi->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $kontaminasi->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="1" <?= set_value('shift', $kontaminasi->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $kontaminasi->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $kontaminasi->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="time" class="form-control <?= form_error('time') ? 'is-invalid' : '' ?>" value="<?= set_value('time', $kontaminasi->time) ?>">
                            <div class="invalid-feedback <?= form_error('time') ? 'd-block' : '' ?>"><?= form_error('time') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Produk</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Produk</label>
                            <select name="nama_produk" class="form-control <?= form_error('nama_produk') ? 'is-invalid' : '' ?>">
                                <option value="">Pilih Produk</option>
                                <?php foreach ($produk as $p): ?>
                                    <option value="<?= html_escape($p->nama_produk) ?>" <?= $nama_produk_val == $p->nama_produk ? 'selected' : '' ?>>
                                        <?= html_escape($p->nama_produk) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi', $kontaminasi->kode_produksi)) ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Temuan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-exclamation-triangle"></i> Temuan</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Jenis Kontaminasi</label>
                            <input type="text" name="jenis_kontaminasi" class="form-control <?= form_error('jenis_kontaminasi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('jenis_kontaminasi', $kontaminasi->jenis_kontaminasi)) ?>">
                            <div class="invalid-feedback <?= form_error('jenis_kontaminasi') ? 'd-block' : '' ?>"><?= form_error('jenis_kontaminasi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Jumlah Temuan</label>
                            <input type="number" name="jumlah_temuan" class="form-control <?= form_error('jumlah_temuan') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('jumlah_temuan', $kontaminasi->jumlah_temuan)) ?>">
                            <div class="invalid-feedback <?= form_error('jumlah_temuan') ? 'd-block' : '' ?>"><?= form_error('jumlah_temuan') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Update Bukti Temuan</label>
                            <input type="file" name="bukti" id="bukti" class="form-control <?= form_error('bukti') ? 'is-invalid' : '' ?>" accept="image/*,application/pdf" capture="camera">
                            <input type="hidden" name="bukti_lama" value="<?= html_escape($kontaminasi->bukti) ?>">
                            <?php if (!empty($kontaminasi->bukti)): ?>
                                <small class="d-block mt-2">
                                    <a href="<?= base_url('uploads/' . $kontaminasi->bukti); ?>" target="_blank">
                                        <i class="fas fa-paperclip"></i> Lihat Bukti Sebelumnya
                                    </a>
                                </small>
                            <?php endif; ?>
                            <div class="invalid-feedback <?= form_error('bukti') ? 'd-block' : '' ?>"><?= form_error('bukti') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tahapan</label>
                            <textarea class="form-control" name="tahapan" rows="2"><?= html_escape(set_value('tahapan', $kontaminasi->tahapan)) ?></textarea>
                            <div class="invalid-feedback <?= form_error('tahapan') ? 'd-block' : '' ?>"><?= form_error('tahapan') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('keterangan', $kontaminasi->keterangan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('catatan', $kontaminasi->catatan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'kontaminasi/audit' : 'kontaminasi') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>