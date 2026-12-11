
<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">
        Detail Pemeriksaan Metal Detector
    </h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a class="text-white" href="<?= base_url('metal'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Metal Detector
                </a>
            </li>
        </ol>
    </nav>

    <!-- Detail Metal -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <?php
                $datetime = (new DateTime($metal->date_metal))->format('d-m-Y');
                $timing = (new DateTime($metal->time))->format('H:i');

                function tampilkanIkon($nilai) {
                    if ($nilai === null || $nilai === '') return '<span style="color: gray; font-weight: bold;">-</span>';
                    if ($nilai == 'terdeteksi') return '<span style="color: green; font-weight: bold;">&#10004;</span>';
                    return '<span style="color: red; font-weight: bold;">&#10006;</span>';
                }
                ?>
                <table class="table table-bordered">
                    <thead class="text-center">
                        <tr>
                            <th colspan="5" class="font-weight-bold text-center">PEMERIKSAAN METAL DETECTOR</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><b>Tanggal</b></td>
                            <td colspan="4"><?= $datetime; ?></td>
                        </tr>
                        <tr>
                            <td><b>Shift</b></td>
                            <td colspan="4"><?= $metal->shift; ?></td>
                        </tr>
                        <tr>
                            <td>Jenis Produk</td>
                            <td colspan="4"><?= $metal->nama_produk; ?></td>
                        </tr>
                        <tr>
                            <td>Kode Produksi</td>
                            <td colspan="4"><?= $metal->kode_produksi; ?></td>
                        </tr>
                        <tr>
                            <td>No. Program</td>
                            <td colspan="4"><?= $metal->no_program; ?></td>
                        </tr>
                        <tr class="table-primary text-center">
                            <td><b>STD. Spesimen</b></td>
                            <td class="text-center"><b>Deteksi Depan</b></td>
                            <td class="text-center"><b>Deteksi Tengah</b></td>
                            <td class="text-center"><b>Deteksi Belakang</b></td>
                        </tr> 
                        <tr>
                            <td><b>Fe (<?= $metal->std_fe; ?>)</b></td>
                            <td class="text-center"><?= tampilkanIkon($metal->fe_d); ?></td>
                            <td class="text-center"><?= tampilkanIkon($metal->fe_t); ?></td>
                            <td class="text-center"><?= tampilkanIkon($metal->fe_b); ?></td>
                        </tr>
                        <tr>
                            <td><b>Non Fe (<?= $metal->std_nonfe; ?>)</b></td>
                            <td class="text-center"><?= tampilkanIkon($metal->nonfe_d); ?></td>
                            <td class="text-center"><?= tampilkanIkon($metal->nonfe_t); ?></td>
                            <td class="text-center"><?= tampilkanIkon($metal->nonfe_b); ?></td>
                        </tr>
                        <tr>
                            <td><b>SUS 316 (<?= $metal->std_sus316; ?>)</b></td>
                            <td class="text-center"><?= tampilkanIkon($metal->sus_d); ?></td>
                            <td class="text-center"><?= tampilkanIkon($metal->sus_t); ?></td>
                            <td class="text-center"><?= tampilkanIkon($metal->sus_b); ?></td>
                        </tr>
                        <tr>
                            <td>Keterangan</td>
                            <td colspan="4"><?= $metal->keterangan; ?></td>
                        </tr>
                        <tr>
                            <td>Catatan</td>
                            <td colspan="4"><?= !empty($metal->catatan_metal) ? $metal->catatan_metal : 'Tidak ada'; ?></td>
                        </tr>
                        <tr class="table-primary text-center text-uppercase">
                            <td colspan="5"><b>Verifikasi</b></td>
                        </tr>
                        <tr>
                            <td>QC</td>
                            <td colspan="4"><?= $metal->username_1; ?></td>
                        </tr>
                        <tr>
                            <td>Produksi</td>
                            <td colspan="4"><?= $metal->nama_produksi_metal ?? 'Belum dikoreksi'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Form Verifikasi SPV -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('metal/status/' . $metal->uuid); ?>">
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="font-weight-bold">Status</label>
                        <select class="form-control <?= form_error('status_spv') ? 'is-invalid' : ''; ?>" name="status_spv">
                            <option value="1" <?= set_select('status_spv', '1'); ?> <?= $metal->status_spv == 1 ? 'selected' : ''; ?>>Verified</option>
                            <option value="2" <?= set_select('status_spv', '2'); ?> <?= $metal->status_spv == 2 ? 'selected' : ''; ?>>Revision</option>
                        </select>
                        <div class="invalid-feedback"><?= form_error('status_spv'); ?></div>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="font-weight-bold">Catatan Revisi</label>
                        <textarea class="form-control <?= form_error('catatan_spv') ? 'is-invalid' : ''; ?>" name="catatan_spv"><?= $metal->catatan_spv; ?></textarea>
                        <div class="invalid-feedback"><?= form_error('catatan_spv'); ?></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <button type="submit" class="btn btn-success mr-2">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('metal'); ?>" class="btn btn-danger">
                            <i class="fa fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
