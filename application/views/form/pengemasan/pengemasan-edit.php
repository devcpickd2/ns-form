<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $pengemasan->is_audit === 1 && !is_mode_audit();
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
        <?= $is_audit ? '' : 'Detail Pemeriksaan Proses Pengemasan'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'pengemasan/audit' : 'pengemasan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Pemeriksaan Proses Pengemasan Audit' : 'Daftar Pemeriksaan Proses Pengemasan'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php
    $berat_fields = [
        ['berat_pack', 'Berat Kotor per pack (gr)'],
        ['berat_renceng', 'Berat Kotor per Renceng (gr)'],
        ['berat_inner', 'Berat Kotor per Inner Box (gr)'],
        ['berat_binded', 'Berat Kotor per Binded (gr)'],
        ['berat_carton', 'Berat Kotor per carton (Kg)'],
    ];
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('pengemasan/edit/' . $pengemasan->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $pengemasan->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="1" <?= set_value('shift', $pengemasan->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $pengemasan->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $pengemasan->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="waktu" class="form-control <?= form_error('waktu') ? 'is-invalid' : '' ?>" value="<?= set_value('waktu', $pengemasan->waktu) ?>">
                            <div class="invalid-feedback <?= form_error('waktu') ? 'd-block' : '' ?>"><?= form_error('waktu') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Produk</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control <?= form_error('nama_produk') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_produk', $pengemasan->nama_produk)) ?>" <?= !$is_audit ? 'readonly' : ''; ?>>
                            <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi', $pengemasan->kode_produksi)) ?>" <?= !$is_audit ? 'readonly' : ''; ?>>
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Best Before</label>
                            <input type="date" name="best_before" class="form-control <?= form_error('best_before') ? 'is-invalid' : '' ?>" value="<?= set_value('best_before', $pengemasan->best_before) ?>">
                            <div class="invalid-feedback <?= form_error('best_before') ? 'd-block' : '' ?>"><?= form_error('best_before') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Kondisi Kemasan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-check-circle"></i> Kondisi Kemasan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Kondisi Produk</label>
                            <input type="text" name="kondisi_produk" class="form-control <?= form_error('kondisi_produk') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kondisi_produk', $pengemasan->kondisi_produk)) ?>">
                            <div class="invalid-feedback <?= form_error('kondisi_produk') ? 'd-block' : '' ?>"><?= form_error('kondisi_produk') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kondisi Seal Kemasan</label>
                            <input type="text" name="kondisi_seal" class="form-control <?= form_error('kondisi_seal') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kondisi_seal', $pengemasan->kondisi_seal)) ?>">
                            <div class="invalid-feedback <?= form_error('kondisi_seal') ? 'd-block' : '' ?>"><?= form_error('kondisi_seal') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kondisi Seal Karton Box</label>
                            <input type="text" name="kondisi_karton" class="form-control <?= form_error('kondisi_karton') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kondisi_karton', $pengemasan->kondisi_karton)) ?>">
                            <div class="invalid-feedback <?= form_error('kondisi_karton') ? 'd-block' : '' ?>"><?= form_error('kondisi_karton') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Labelisasi Karton Box</label>
                            <input type="text" name="labelisasi" class="form-control <?= form_error('labelisasi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('labelisasi', $pengemasan->labelisasi)) ?>">
                            <div class="invalid-feedback <?= form_error('labelisasi') ? 'd-block' : '' ?>"><?= form_error('labelisasi') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Berat -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-weight"></i> Berat Kotor</div>
                    <div class="form-row">
                        <?php foreach ($berat_fields as $f): ?>
                            <div class="col-md-4 mb-3">
                                <label><?= $f[1] ?></label>
                                <input type="number" name="<?= $f[0] ?>" step="0.01" class="form-control <?= form_error($f[0]) ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value($f[0], $pengemasan->{$f[0]})) ?>">
                                <div class="invalid-feedback <?= form_error($f[0]) ? 'd-block' : '' ?>"><?= form_error($f[0]) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Keterangan</label>
                    <textarea class="form-control" name="keterangan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('keterangan', $pengemasan->keterangan)) ?></textarea>
                    <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'pengemasan/audit' : 'pengemasan') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>