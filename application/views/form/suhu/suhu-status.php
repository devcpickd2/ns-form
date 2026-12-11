<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">Detail Pemeriksaan Suhu Ruang dan Kelembaban Ruang</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a class="text-white" href="<?= base_url('suhu'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Suhu Ruang dan Kelembaban Ruang
                </a>
            </li>
        </ol>
    </nav>

    <div class="card shadow mb-4">
        <div class="card-body">
            <?php
            $datetime = new DateTime($suhu->date);
            $lokasi_data = json_decode($suhu->lokasi, true);
            ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped" cellspacing="0">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th colspan="2">PEMERIKSAAN SUHU RUANG</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><b>Tanggal</b></td>
                            <td><?= $datetime->format('d-m-Y'); ?></td>
                        </tr>
                        <tr>
                            <td><b>Shift</b></td>
                            <td>Shift <?= $suhu->shift; ?></td>
                        </tr>
                        <tr>
                            <td><b>Pukul</b></td>
                            <td><?= date('H:i', strtotime($suhu->pukul)); ?></td>
                        </tr>

                        <?php if (is_array($lokasi_data)): ?>
                            <?php foreach ($lokasi_data as $lok): ?>
                                <tr>
                                    <td><b>Lokasi</b></td>
                                    <td><?= $lok['nama']; ?></td>
                                </tr>
                                <tr>
                                    <td><b>Suhu</b></td>
                                    <td><?= $lok['suhu']; ?> °C</td>
                                </tr>
                                <tr>
                                    <td><b>RH</b></td>
                                    <td><?= $lok['rh']; ?> %</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td><b>Lokasi</b></td>
                                <td><em>Format tidak valid</em></td>
                            </tr>
                        <?php endif; ?>

                        <tr>
                            <td><b>Keterangan</b></td>
                            <td><?= !empty($suhu->keterangan) ? $suhu->keterangan : 'Tidak ada'; ?></td>
                        </tr>
                        <tr>
                            <td><b>Catatan</b></td>
                            <td><?= !empty($suhu->catatan) ? $suhu->catatan : 'Tidak ada'; ?></td>
                        </tr>
                        <tr class="table-secondary text-center">
                            <th colspan="2">VERIFIKASI</th>
                        </tr>
                        <tr>
                            <td><b>QC</b></td>
                            <td><?= $suhu->username; ?></td>
                        </tr>
                        <tr>
                            <td><b>Produksi</b></td>
                            <td><?= !empty($suhu->nama_produksi) ? $suhu->nama_produksi : 'Belum dikoreksi'; ?></td>
                        </tr>
                        <tr>
                            <td><b>Status Supervisor</b></td>
                            <td>
                                <?php
                                $status_spv = [
                                    0 => ['label' => 'Created', 'color' => '#99a3a4'],
                                    1 => ['label' => 'Verified', 'color' => '#28b463'],
                                    2 => ['label' => 'Revision', 'color' => 'red']
                                ];
                                $ss = $suhu->status_spv;
                                echo "<span style='color: {$status_spv[$ss]['color']}; font-weight: bold;'>{$status_spv[$ss]['label']}</span>";
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Catatan Supervisor</b></td>
                            <td><?= !empty($suhu->catatan_spv) ? $suhu->catatan_spv : 'Tidak ada'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form class="user" method="post" action="<?= base_url('suhu/status/' . $suhu->uuid); ?>">
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="form-label font-weight-bold">Status</label>
                        <select class="form-control <?= form_error('status_spv') ? 'is-invalid' : ''; ?>" name="status_spv">
                            <option value="1" <?= set_select('status_spv', '1'); ?> <?= $suhu->status_spv == 1 ? 'selected' : ''; ?>>Verified</option>
                            <option value="2" <?= set_select('status_spv', '2'); ?> <?= $suhu->status_spv == 2 ? 'selected' : ''; ?>>Revision</option>
                        </select>
                        <div class="invalid-feedback <?= !empty(form_error('status_spv')) ? 'd-block' : ''; ?>">
                            <?= form_error('status_spv'); ?>
                        </div>
                    </div>
                </div> 

                <div class="row form-group">
                    <div class="col-sm-6">
                        <label class="form-label font-weight-bold">Catatan Revisi</label>
                        <textarea class="form-control <?= form_error('catatan_spv') ? 'is-invalid' : ''; ?>" name="catatan_spv"><?= $suhu->catatan_spv; ?></textarea>
                        <div class="invalid-feedback <?= !empty(form_error('catatan_spv')) ? 'd-block' : ''; ?>">
                            <?= form_error('catatan_spv'); ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <button type="submit" class="btn btn-md btn-success mr-2">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('suhu'); ?>" class="btn btn-md btn-danger">
                            <i class="fa fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
