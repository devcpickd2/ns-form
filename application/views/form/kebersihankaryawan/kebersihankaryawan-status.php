
<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">Detail Kebersihan Karyawan</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a class="text-white" href="<?= base_url('kebersihankaryawan'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Kebersihan Karyawan
                </a>
            </li>
        </ol>
    </nav>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6 col-12">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light text-center">
                            <tr><th colspan="2">Keterangan Pemeriksaan</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>1. Seragam</td><td>5. Perhiasan</td></tr>
                            <tr><td>2. Apron</td><td>6. Masker</td></tr>
                            <tr><td>3. Tangan dan Kuku</td><td>7. Topi / Hairnet</td></tr>
                            <tr><td>4. Kosmetik</td><td>8. Sepatu Kerja</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6 col-12">
                    <table class="table table-bordered table-sm text-center">
                        <thead class="thead-light">
                            <tr><th colspan="2">Simbol Keterangan</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>✔️</td><td>Ok</td></tr>
                            <tr><td>❌</td><td>Tidak Ok</td></tr>
                            <tr><td>−</td><td>Tidak Ada / Tidak Digunakan</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="text-center bg-light font-weight-bold">
                        <tr><th colspan="9">PEMERIKSAAN KEBERSIHAN KARYAWAN</th></tr>
                    </thead>
                    <tbody>
                        <?php $tanggal = (new DateTime($kebersihankaryawan->date))->format('d-m-Y'); ?>
                        <tr>
                            <td><strong>Tanggal</strong></td>
                            <td colspan="8"><?= $tanggal; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Shift</strong></td>
                            <td colspan="8"><?= $kebersihankaryawan->shift; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Nama Karyawan</strong></td>
                            <td colspan="8"><?= $kebersihankaryawan->nama; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Bagian</strong></td>
                            <td colspan="8"><?= $kebersihankaryawan->bagian; ?></td>
                        </tr>
                        <tr class="text-center bg-light font-weight-bold">
                            <td>Keterangan</td>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <td><?= $i; ?></td>
                            <?php endfor; ?>
                        </tr>
                        <tr class="text-center">
                            <td><strong>Hasil</strong></td>
                            <td><?= simbol($kebersihankaryawan->seragam); ?></td>
                            <td><?= simbol($kebersihankaryawan->apron); ?></td>
                            <td><?= simbol($kebersihankaryawan->tangan_kuku); ?></td>
                            <td><?= simbol($kebersihankaryawan->kosmetik); ?></td>
                            <td><?= simbol($kebersihankaryawan->perhiasan); ?></td>
                            <td><?= simbol($kebersihankaryawan->masker); ?></td>
                            <td><?= simbol($kebersihankaryawan->topi_hairnet); ?></td>
                            <td><?= simbol($kebersihankaryawan->sepatu); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Tindakan Koreksi</strong></td>
                            <td colspan="8"><?= $kebersihankaryawan->tindakan; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Catatan</strong></td>
                            <td colspan="8"><?= !empty($kebersihankaryawan->catatan) ? $kebersihankaryawan->catatan : 'Tidak ada'; ?></td>
                        </tr>
                        <tr class="text-center table-primary font-weight-bold">
                            <td colspan="9">VERIFIKASI</td>
                        </tr>
                        <tr>
                            <td><strong>QC</strong></td>
                            <td colspan="8"><?= $kebersihankaryawan->username; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Produksi</strong></td>
                            <td colspan="8"><?= !empty($kebersihankaryawan->nama_produksi) ? $kebersihankaryawan->nama_produksi : 'Belum dikoreksi'; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status Supervisor</strong></td>
                            <td colspan="8">
                                <?php
                                $status_spv = [
                                    0 => ['label' => 'Created', 'color' => '#99a3a4'],
                                    1 => ['label' => 'Verified', 'color' => '#28b463'],
                                    2 => ['label' => 'Revision', 'color' => 'red']
                                ];
                                $ss = $kebersihankaryawan->status_spv;
                                echo "<span style='color: {$status_spv[$ss]['color']}; font-weight: bold;'>{$status_spv[$ss]['label']}</span>";
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Catatan Supervisor</strong></td>
                            <td colspan="8"><?= !empty($kebersihankaryawan->catatan_spv) ? $kebersihankaryawan->catatan_spv : 'Tidak ada'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow mb-5">
        <div class="card-body">
            <form method="post" action="<?= base_url('kebersihankaryawan/status/' . $kebersihankaryawan->uuid); ?>">
                <div class="form-group row">
                    <div class="col-md-6">
                        <label class="font-weight-bold">Status</label>
                        <select class="form-control <?= form_error('status_spv') ? 'is-invalid' : ''; ?>" name="status_spv">
                            <option value="1" <?= set_select('status_spv', '1'); ?> <?= $kebersihankaryawan->status_spv == 1 ? 'selected' : ''; ?>>Verified</option>
                            <option value="2" <?= set_select('status_spv', '2'); ?> <?= $kebersihankaryawan->status_spv == 2 ? 'selected' : ''; ?>>Revision</option>
                        </select>
                        <div class="invalid-feedback <?= form_error('status_spv') ? 'd-block' : ''; ?>">
                            <?= form_error('status_spv'); ?>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-md-6">
                        <label class="font-weight-bold">Catatan Revisi</label>
                        <textarea class="form-control <?= form_error('catatan_spv') ? 'is-invalid' : ''; ?>" name="catatan_spv"><?= $kebersihankaryawan->catatan_spv; ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan_spv') ? 'd-block' : ''; ?>">
                            <?= form_error('catatan_spv'); ?>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col">
                        <button type="submit" class="btn btn-success mr-2">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('kebersihankaryawan'); ?>" class="btn btn-danger">
                            <i class="fa fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
function simbol($val) {
    return $val == 'ok' ? '✔️' : ($val == 'tidak oke' ? '❌' : '−');
}
?>
