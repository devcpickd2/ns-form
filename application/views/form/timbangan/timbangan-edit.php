<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $timbangan->is_audit === 1 && !is_mode_audit();
?><div class="container-fluid">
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
        <?= $is_audit ? '' : 'Detail Pemeriksaan Timbangan'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'timbangan/audit' : 'timbangan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Pemeriksaan Timbangan' : 'Daftar Laporan Pemeriksaan Timbangan'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <?php
    $timbangan_data = json_decode($timbangan->peneraan_hasil, true);
    $hasil_valid = is_array($timbangan_data);
    if (!$hasil_valid || empty($timbangan_data)) {
        $timbangan_data = [[]]; // satu baris kosong agar tombol tambah tetap berfungsi
    }
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('timbangan/edit/' . $timbangan->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $timbangan->date) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="1" <?= set_value('shift', $timbangan->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $timbangan->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $timbangan->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Data Timbangan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-weight"></i> Data Timbangan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Kode Timbangan</label>
                            <input type="text" name="kode_timbangan" class="form-control <?= form_error('kode_timbangan') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_timbangan', $timbangan->kode_timbangan)) ?>">
                            <div class="invalid-feedback <?= form_error('kode_timbangan') ? 'd-block' : '' ?>"><?= form_error('kode_timbangan') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kapasitas</label>
                            <input type="text" name="kapasitas" class="form-control <?= form_error('kapasitas') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kapasitas', $timbangan->kapasitas)) ?>">
                            <div class="invalid-feedback <?= form_error('kapasitas') ? 'd-block' : '' ?>"><?= form_error('kapasitas') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Model</label>
                            <input type="text" name="model" class="form-control <?= form_error('model') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('model', $timbangan->model)) ?>">
                            <div class="invalid-feedback <?= form_error('model') ? 'd-block' : '' ?>"><?= form_error('model') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Lokasi</label>
                            <input type="text" name="lokasi" class="form-control <?= form_error('lokasi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('lokasi', $timbangan->lokasi)) ?>">
                            <div class="invalid-feedback <?= form_error('lokasi') ? 'd-block' : '' ?>"><?= form_error('lokasi') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Standar Berat (g)</label>
                            <input type="text" name="peneraan_standar" class="form-control <?= form_error('peneraan_standar') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('peneraan_standar', $timbangan->peneraan_standar)) ?>">
                            <div class="invalid-feedback <?= form_error('peneraan_standar') ? 'd-block' : '' ?>"><?= form_error('peneraan_standar') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Hasil Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-clipboard-check"></i> Hasil Pemeriksaan</div>

                    <?php if (!$hasil_valid): ?>
                        <div class="alert alert-danger">Data hasil pemeriksaan tidak valid atau kosong.</div>
                    <?php endif; ?>

                    <div id="form-timbangan-wrapper">
                        <?php foreach ($timbangan_data as $detail): ?>
                            <div class="timbangan-group border rounded p-3 mb-3 bg-white">
                                <div class="form-row">
                                    <div class="col-md-4 mb-2">
                                        <label>Pukul</label>
                                        <input type="time" name="pukul[]" class="form-control" value="<?= html_escape($detail['pukul'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label>Hasil</label>
                                        <input type="text" name="hasil[]" class="form-control" value="<?= html_escape($detail['hasil'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-4 mb-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger btn-remove"><i class="fa fa-trash"></i> Hapus</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn btn-primary mb-3" id="add-timbangan">
                        <i class="fa fa-plus"></i> Tambah Pemeriksaan
                    </button>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('keterangan', $timbangan->keterangan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('catatan', $timbangan->catatan)) ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url($is_audit ? 'timbangan/audit' : 'timbangan') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#add-timbangan').on('click', function () {
            const baris = $('.timbangan-group').first().clone();
            baris.find('input').val('');
            $('#form-timbangan-wrapper').append(baris);
        });

        $(document).on('click', '.btn-remove', function () {
            if ($('.timbangan-group').length > 1) {
                $(this).closest('.timbangan-group').remove();
            } else {
                alert('Minimal satu baris harus ada.');
            }
        });
    });
</script>