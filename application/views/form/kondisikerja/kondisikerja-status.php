<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">Detail Kondisi Kerja Selama Produksi</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a class="text-white" href="<?= base_url('kondisikerja'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Kondisi Kerja Selama Produksi
                </a>
            </li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <?php
            $tanggal = (new DateTime($kondisikerja->date))->format('d-m-Y');
            $waktu = (new DateTime($kondisikerja->waktu))->format('H:i');
            $nilai_keterangan = [
                '1' => 'Berdebu',
                '2' => 'Basah, ada genangan air',
                '3' => 'Sisa produksi (remah-remah roti, tepung, sisa adonan)',
                '4' => 'Kosmetik',
                '5' => 'Pertumbuhan Mikroorganisme (jamur, bau busuk, biofilm)',
                '6' => 'Kontak / kontaminasi material non halal',
                '7' => 'Higiene karyawan tidak sesuai GMP',
                '✓' => 'Ok, Sesuai SSOP, bersih, bebas najis / material non halal',
                'X' => 'Tidak Ok, tidak sesuai SSOP',
                '-' => 'Tidak ada / Tidak digunakan'
            ];
            $tampilkan_kondisi = function ($nilai) use ($nilai_keterangan) {
                return $nilai_keterangan[$nilai] ?? $nilai;
            };
            ?>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light text-center">
                        <tr>
                            <th colspan="4">KONDISI KERJA SELAMA PRODUKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Tanggal</strong></td>
                            <td><?= $tanggal; ?></td>
                            <td><strong>Shift</strong></td>
                            <td><?= $kondisikerja->shift; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Pukul</strong></td>
                            <td><?= $waktu; ?></td>
                            <td><strong>Area</strong></td>
                            <td><?= $kondisikerja->area; ?></td>
                        </tr>
                        <tr class="table-secondary text-center font-weight-bold">
                            <td>Item</td>
                            <td>Kondisi</td>
                            <td>Problem</td>
                            <td>Tindakan Koreksi</td>
                        </tr>
                        <tr>
                            <td>Higiene Karyawan</td>
                            <td><?= $tampilkan_kondisi($kondisikerja->kondisi_higiene); ?></td>
                            <td><?= $kondisikerja->problem_higiene ?: '-'; ?></td>
                            <td><?= $kondisikerja->tindakan_higiene ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <td>Kebersihan Area</td>
                            <td><?= $tampilkan_kondisi($kondisikerja->kondisi_kebersihan); ?></td>
                            <td><?= $kondisikerja->problem_kebersihan ?: '-'; ?></td>
                            <td><?= $kondisikerja->tindakan_kebersihan ?: '-'; ?></td>
                        </tr>
                        <tr class="table-info text-center font-weight-bold">
                            <td colspan="4">VERIFIKASI</td>
                        </tr>
                        <tr>
                            <td>QC</td>
                            <td colspan="3"><?= $kondisikerja->username; ?></td>
                        </tr>
                        <tr>
                            <td>Produksi</td>
                            <td colspan="3"><?= !empty($kondisikerja->nama_produksi) ? $kondisikerja->nama_produksi : 'Belum dikoreksi'; ?></td>
                        </tr>
                        <tr>
                            <td>Status Supervisor</td>
                            <td colspan="3">
                                <?php
                                $status_spv = [
                                    0 => ['label' => 'Created', 'color' => '#99a3a4'],
                                    1 => ['label' => 'Verified', 'color' => '#28b463'],
                                    2 => ['label' => 'Revision', 'color' => 'red']
                                ];
                                $ss = $kondisikerja->status_spv;
                                echo "<span style='color: {$status_spv[$ss]['color']}; font-weight: bold;'>{$status_spv[$ss]['label']}</span>";
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>Catatan Supervisor</td>
                            <td colspan="3"><?= !empty($kondisikerja->catatan_spv) ? $kondisikerja->catatan_spv : 'Tidak ada'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-body">
            <form method="post" action="<?= base_url('kondisikerja/status/' . $kondisikerja->uuid); ?>">
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="font-weight-bold">Status</label>
                        <select name="status_spv" class="form-control <?= form_error('status_spv') ? 'is-invalid' : ''; ?>">
                            <option value="1" <?= set_select('status_spv', '1'); ?> <?= $kondisikerja->status_spv == 1 ? 'selected' : ''; ?>>Verified</option>
                            <option value="2" <?= set_select('status_spv', '2'); ?> <?= $kondisikerja->status_spv == 2 ? 'selected' : ''; ?>>Revision</option>
                        </select>
                        <div class="invalid-feedback <?= form_error('status_spv') ? 'd-block' : ''; ?>">
                            <?= form_error('status_spv'); ?>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="font-weight-bold">Catatan Revisi</label>
                        <textarea name="catatan_spv" class="form-control"><?= $kondisikerja->catatan_spv; ?></textarea>
                        <div class="invalid-feedback <?= form_error('catatan_spv') ? 'd-block' : ''; ?>">
                            <?= form_error('catatan_spv'); ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <button type="submit" class="btn btn-success mr-2">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('kondisikerja'); ?>" class="btn btn-danger">
                            <i class="fa fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
