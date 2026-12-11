<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Pemeriksaan Timbangan</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('timbangan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Timbangan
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
            <form method="post" action="<?= base_url('timbangan/tambah'); ?>" enctype="multipart/form-data">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= $tanggal ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option disabled <?= empty($shift) ? 'selected' : '' ?>>Pilih Shift</option>
                                <option value="1" <?= $shift == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $shift == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $shift == '3' ? 'selected' : '' ?>>Shift 3</option>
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
                            <input type="text" name="kode_timbangan" class="form-control <?= form_error('kode_timbangan') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_timbangan')); ?>">
                            <div class="invalid-feedback <?= form_error('kode_timbangan') ? 'd-block' : '' ?>"><?= form_error('kode_timbangan') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kapasitas</label>
                            <input type="text" name="kapasitas" class="form-control <?= form_error('kapasitas') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kapasitas')); ?>">
                            <div class="invalid-feedback <?= form_error('kapasitas') ? 'd-block' : '' ?>"><?= form_error('kapasitas') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Model</label>
                            <input type="text" name="model" class="form-control <?= form_error('model') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('model')); ?>">
                            <div class="invalid-feedback <?= form_error('model') ? 'd-block' : '' ?>"><?= form_error('model') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Lokasi</label>
                            <input type="text" name="lokasi" class="form-control <?= form_error('lokasi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('lokasi')); ?>">
                            <div class="invalid-feedback <?= form_error('lokasi') ? 'd-block' : '' ?>"><?= form_error('lokasi') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Standar Berat (g)</label>
                            <input type="text" name="peneraan_standar" class="form-control <?= form_error('peneraan_standar') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('peneraan_standar')); ?>">
                            <div class="invalid-feedback <?= form_error('peneraan_standar') ? 'd-block' : '' ?>"><?= form_error('peneraan_standar') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Hasil Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-clipboard-check"></i> Hasil Pemeriksaan</div>
                    <div id="form-timbangan-wrapper">
                        <div class="timbangan-group border rounded p-3 mb-3 bg-white">
                            <div class="form-row">
                                <div class="col-md-4 mb-2">
                                    <label>Pukul</label>
                                    <input type="time" name="pukul[]" class="form-control">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label>Hasil</label>
                                    <input type="text" name="hasil[]" class="form-control">
                                </div>
                                <div class="col-md-4 mb-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger btn-remove"><i class="fa fa-trash"></i> Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary mb-3" id="add-timbangan">
                        <i class="fa fa-plus"></i> Tambah Pemeriksaan
                    </button>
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
                    <a href="<?= base_url('timbangan') ?>" class="btn btn-danger px-4">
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