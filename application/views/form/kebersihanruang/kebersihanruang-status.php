<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">
        Detail Kebersihan Ruang Produksi
    </h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a class="text-white" href="<?= base_url('kebersihanruang'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Kebersihan Ruang Produksi
                </a>
            </li>
        </ol>
    </nav>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <?php
                $datetime = new DateTime($kebersihanruang->date);
                $formattedDate = $datetime->format('d-m-Y');
                $details = json_decode($kebersihanruang->detail, true);
                $kondisiMap = [
                    '0' => 'Bersih',
                    '1' => 'Berdebu',
                    '2' => 'Basah',
                    '3' => 'Pecah/Retak',
                    '4' => 'Sisa produksi (terigu/produk)',
                    '5' => 'Noda (tinta, karat)',
                    '6' => 'Pertumbuhan mikroorganisme (jamur/bau busuk)',
                ];
                ?>

                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th colspan="6" style="text-align:center;">KEBERSIHAN RUANG PRODUKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="2"><b>Tanggal:</b> <?= $formattedDate; ?></td>
                            <td colspan="4"><b>Shift:</b> <?= $kebersihanruang->shift; ?></td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>Lokasi</b></td>
                            <td colspan="4"><?= htmlspecialchars($kebersihanruang->lokasi); ?></td>
                        </tr>
                        <tr>
                            <th colspan="6" style="text-align:center;">DETAIL PEMERIKSAAN</th>
                        </tr>
                        <tr class="table-header-custom text-center">
                            <th>No</th>
                            <th colspan="2">Bagian</th>
                            <th>Kondisi</th>
                            <th>Problem</th>
                            <th>Tindakan</th>
                        </tr>

                        <?php if (!empty($details) && is_array($details)): ?>
                            <?php foreach ($details as $i => $row): ?>
                                <tr>
                                    <td style="text-align:center;"><?= $i + 1; ?></td>
                                    <td colspan="2"><?= htmlspecialchars($row['bagian']); ?></td>
                                    <td style="text-align:center;">
                                        <?= $kondisiMap[$row['kondisi']] ?? htmlspecialchars($row['kondisi']); ?>
                                    </td>
                                    <td><?= !empty($row['problem']) ? htmlspecialchars($row['problem']) : '-'; ?></td>
                                    <td><?= !empty($row['tindakan']) ? htmlspecialchars($row['tindakan']) : '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center;">Tidak ada data detail</td>
                            </tr>
                        <?php endif; ?>

                        <tr>
                            <th colspan="6" style="text-align:center;">VERIFIKASI</th>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: left;">QC</td>
                            <td colspan="4"><?= htmlspecialchars($kebersihanruang->username); ?></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: left;">Produksi</td>
                            <td colspan="4"><?= htmlspecialchars($kebersihanruang->nama_produksi); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form class="user" method="post" action="<?= base_url('kebersihanruang/status/' . $kebersihanruang->uuid); ?>">
                <div class="form-group row">
                    <div class="col-sm-6">
                        <label class="form-label font-weight-bold">Status</label>
                        <select class="form-control <?= form_error('status_spv') ? 'is-invalid' : ''; ?>" name="status_spv">
                            <option value="1" <?= set_select('status_spv', '1', $kebersihanruang->status_spv == 1); ?>>Verified</option>
                            <option value="2" <?= set_select('status_spv', '2', $kebersihanruang->status_spv == 2); ?>>Revision</option>
                        </select>
                        <div class="invalid-feedback <?= !empty(form_error('status_spv')) ? 'd-block' : ''; ?>">
                            <?= form_error('status_spv'); ?>
                        </div>
                    </div>
                </div>

                <div class="row form-group">
                    <div class="col-sm-6">
                        <label class="form-label font-weight-bold">Catatan Revisi</label>
                        <textarea class="form-control" name="catatan_spv"><?= set_value('catatan_spv', $kebersihanruang->catatan_spv); ?></textarea>
                        <div class="invalid-feedback <?= !empty(form_error('catatan_spv')) ? 'd-block' : ''; ?>">
                            <?= form_error('catatan_spv'); ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <button type="submit" class="btn btn-md btn-success">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <a href="<?= base_url('kebersihanruang'); ?>" class="btn btn-md btn-danger">
                            <i class="fa fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
