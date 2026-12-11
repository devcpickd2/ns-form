<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">Detail Ketidaksesuaian Produk</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a class="text-white" href="<?= base_url('ketidaksesuaian'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Ketidaksesuaian Produk
                </a>
            </li>
        </ol>
    </nav>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <?php
                $datetime = new DateTime($ketidaksesuaian->date);
                $formattedDate = $datetime->format('d-m-Y');
                $formattedTime = date('H:i', strtotime($ketidaksesuaian->waktu));
                ?>
                <table class="table table-bordered" cellspacing="0">
                    <thead class="text-center">
                        <tr>
                            <th colspan="7" class="text-center font-weight-bold">KETIDAKSESUAIAN PRODUK</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><b>Tanggal:</b> <?= $formattedDate; ?></td>
                            <td colspan="2"><b>Shift:</b> <?= $ketidaksesuaian->shift; ?></td>
                            <td colspan="4"><b>Pukul:</b> <?= $formattedTime; ?></td>
                        </tr>
                        <tr>
                            <td><b>Nama Produk</b></td>
                            <td colspan="6"><?= $ketidaksesuaian->nama_produk; ?></td>
                        </tr>
                        <tr>
                            <td><b>Uraian Ketidaksesuaian</b></td>
                            <td colspan="6"><?= $ketidaksesuaian->ketidaksesuaian; ?></td>
                        </tr>
                        <tr>
                            <td><b>Jumlah</b></td>
                            <td colspan="6"><?= $ketidaksesuaian->jumlah; ?></td>
                        </tr>
                        <tr>
                            <td><b>Analisis Penyebab / Kategori Bahaya</b></td>
                            <td colspan="6"><?= $ketidaksesuaian->penyebab; ?></td>
                        </tr>
                        <tr>
                            <td><b>Tindakan / Disposisi</b></td>
                            <td colspan="6"><?= $ketidaksesuaian->tindakan; ?></td>
                        </tr>
                        <tr>
                            <td><b>Verifikasi</b></td>
                            <td colspan="6"><?= $ketidaksesuaian->verifikasi; ?></td>
                        </tr>
                        <tr>
                            <td><b>Catatan</b></td>
                            <td colspan="6"><?= !empty($ketidaksesuaian->catatan) ? $ketidaksesuaian->catatan : 'Tidak ada'; ?></td>
                        </tr>
                        <tr>
                            <td><b>QC</b></td>
                            <td colspan="6"><?= $ketidaksesuaian->username; ?></td>
                        </tr>
                        <tr>
                            <td><b>Produksi</b></td>
                            <td colspan="6"><?= $ketidaksesuaian->nama_produksi; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('ketidaksesuaian/status/'.$ketidaksesuaian->uuid); ?>">
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="form-label font-weight-bold">Status</label>
                        <select class="form-control <?= form_error('status_spv') ? 'is-invalid' : '' ?>" name="status_spv">
                            <option value="1" <?= set_select('status_spv', '1'); ?> <?= $ketidaksesuaian->status_spv == 1 ? 'selected' : ''; ?>>Verified</option>
                            <option value="2" <?= set_select('status_spv', '2'); ?> <?= $ketidaksesuaian->status_spv == 2 ? 'selected' : ''; ?>>Revision</option>
                        </select>
                        <div class="invalid-feedback <?= !empty(form_error('status_spv')) ? 'd-block' : ''; ?>">
                            <?= form_error('status_spv'); ?>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="form-label font-weight-bold">Catatan Revisi</label>
                        <textarea class="form-control <?= form_error('catatan_spv') ? 'is-invalid' : '' ?>" name="catatan_spv"><?= $ketidaksesuaian->catatan_spv; ?></textarea>
                        <div class="invalid-feedback <?= !empty(form_error('catatan_spv')) ? 'd-block' : ''; ?>">
                            <?= form_error('catatan_spv'); ?>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col">
                        <button type="submit" class="btn btn-success btn-md mr-2">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('ketidaksesuaian'); ?>" class="btn btn-danger btn-md">
                            <i class="fa fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

