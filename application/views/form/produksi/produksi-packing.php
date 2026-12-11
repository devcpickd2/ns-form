<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Proses Verifikasi Pengemasan Produksi</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('produksi') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Verifikasi Proses Pengemasan Produksi
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $produksi_input = $this->session->userdata('produksi_input');
    $shift_default = !empty($produksi->shift_packing)
    ? $produksi->shift_packing
    : ($produksi_input['shift'] ?? '');

    if (!empty($produksi->date_packing) && $produksi->date_packing != '0000-00-00' && $produksi->date_packing != '30-11-0000') {
        $tanggal_default = date('Y-m-d', strtotime($produksi->date_packing));
    } else {
        $tanggal_default = date('Y-m-d');
    }

    $pukul_val = (!empty($produksi->pukul_packing) && $produksi->pukul_packing != "00:00:00")
    ? date("H:i", strtotime($produksi->pukul_packing))
    : date("H:i");

    $date_packing   = set_value('date_packing', $tanggal_default);
    $shift_val      = set_value('shift_packing', $shift_default);
    $pukul_packing  = set_value('pukul_packing', $pukul_val);
    $kondisi_produk = set_value('kondisi_produk', $produksi->kondisi_produk ?? '');
    $kondisi_seal   = set_value('kondisi_seal', $produksi->kondisi_seal ?? '');
    $jenis_packing  = set_value('jenis_packing', $produksi->jenis_packing ?? '');
    $berat          = set_value('berat', $produksi->berat ?? '');
    $berat_kotor    = set_value('berat_kotor_karton', $produksi->berat_kotor_karton ?? '');
    $seal_karton    = set_value('kondisi_seal_karton', $produksi->kondisi_seal_karton ?? '');
    $catatan        = set_value('catatan', $produksi->catatan ?? '');

    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('produksi/packing/' . $produksi->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Packing -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Packing</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-2">
                            <label>Nama Produk</label>
                            <div class="form-control-plaintext font-weight-bold">
                                <?= html_escape($produksi->nama_produk_asli ?? '-') ?>
                            </div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <label>Kode Produksi</label>
                            <div class="form-control-plaintext font-weight-bold">
                                <?= html_escape($produksi->kode_produksi ?? '-') ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date_packing" class="form-control <?= form_error('date_packing') ? 'is-invalid' : '' ?>" value="<?= $date_packing ?>">
                            <div class="invalid-feedback <?= form_error('date_packing') ? 'd-block' : '' ?>"><?= form_error('date_packing') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select name="shift_packing" class="form-control <?= form_error('shift_packing') ? 'is-invalid' : '' ?>">
                                <option value="">-- Pilih Shift --</option>
                                <option value="1" <?= $shift_val == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $shift_val == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $shift_val == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift_packing') ? 'd-block' : '' ?>"><?= form_error('shift_packing') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="pukul_packing" class="form-control <?= form_error('pukul_packing') ? 'is-invalid' : '' ?>" value="<?= $pukul_packing ?>">
                            <div class="invalid-feedback <?= form_error('pukul_packing') ? 'd-block' : '' ?>"><?= form_error('pukul_packing') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Kondisi Kemasan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Kondisi Kemasan</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Kondisi Produk</label>
                            <select name="kondisi_produk" class="form-control <?= form_error('kondisi_produk') ? 'is-invalid' : '' ?>">
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Oke" <?= $kondisi_produk == 'Oke' ? 'selected' : '' ?>>Oke</option>
                                <option value="Tidak Oke" <?= $kondisi_produk == 'Tidak Oke' ? 'selected' : '' ?>>Tidak Oke</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('kondisi_produk') ? 'd-block' : '' ?>"><?= form_error('kondisi_produk') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kondisi Seal</label>
                            <select name="kondisi_seal" class="form-control <?= form_error('kondisi_seal') ? 'is-invalid' : '' ?>">
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Oke" <?= $kondisi_seal == 'Oke' ? 'selected' : '' ?>>Oke</option>
                                <option value="Tidak Oke" <?= $kondisi_seal == 'Tidak Oke' ? 'selected' : '' ?>>Tidak Oke</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('kondisi_seal') ? 'd-block' : '' ?>"><?= form_error('kondisi_seal') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Jenis Kemasan</label>
                            <select name="jenis_packing" class="form-control <?= form_error('jenis_packing') ? 'is-invalid' : '' ?>">
                                <option value="">-- Pilih Jenis Kemasan --</option>
                                <?php foreach (['Per Pack', 'Per Renceng', 'Per Inner Box', 'Per Binded'] as $jenis): ?>
                                    <option value="<?= $jenis ?>" <?= $jenis_packing == $jenis ? 'selected' : '' ?>><?= $jenis ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('jenis_packing') ? 'd-block' : '' ?>"><?= form_error('jenis_packing') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Berat Kemasan (Gram)</label>
                            <input type="number" name="berat" step="0.01" class="form-control <?= form_error('berat') ? 'is-invalid' : '' ?>" value="<?= $berat ?>">
                            <div class="invalid-feedback <?= form_error('berat') ? 'd-block' : '' ?>"><?= form_error('berat') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Karton -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-boxes"></i> Karton</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Berat Kotor Karton</label>
                            <input type="number" name="berat_kotor_karton" step="0.01" class="form-control <?= form_error('berat_kotor_karton') ? 'is-invalid' : '' ?>" value="<?= $berat_kotor ?>">
                            <div class="invalid-feedback <?= form_error('berat_kotor_karton') ? 'd-block' : '' ?>"><?= form_error('berat_kotor_karton') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kondisi Seal Karton</label>
                            <select name="kondisi_seal_karton" class="form-control <?= form_error('kondisi_seal_karton') ? 'is-invalid' : '' ?>">
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Oke" <?= $seal_karton == 'Oke' ? 'selected' : '' ?>>Oke</option>
                                <option value="Tidak Oke" <?= $seal_karton == 'Tidak Oke' ? 'selected' : '' ?>>Tidak Oke</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('kondisi_seal_karton') ? 'd-block' : '' ?>"><?= form_error('kondisi_seal_karton') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Labelisasi Karton</label>
                            <input type="file" name="labelisasi_karton" class="form-control <?= form_error('labelisasi_karton') ? 'is-invalid' : '' ?>" accept="image/*,application/pdf">
                            <input type="hidden" name="bukti_lama" value="<?= html_escape($produksi->labelisasi_karton ?? '') ?>">
                            <?php if (!empty($produksi->labelisasi_karton)): ?>
                                <small class="d-block mt-2">
                                    <a href="<?= base_url('uploads/packing/' . rawurlencode($produksi->labelisasi_karton)); ?>" target="_blank" rel="noopener noreferrer">
                                        <i class="fas fa-paperclip"></i> Lihat File Sebelumnya
                                    </a>
                                </small>
                            <?php endif; ?>
                            <div class="invalid-feedback <?= form_error('labelisasi_karton') ? 'd-block' : '' ?>"><?= form_error('labelisasi_karton') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Catatan</label>
                            <textarea class="form-control <?= form_error('catatan') ? 'is-invalid' : '' ?>" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape($catatan) ?></textarea>
                            <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4"><i class="fa fa-save"></i> Simpan</button>
                    <a href="<?= base_url('produksi') ?>" class="btn btn-danger px-4"><i class="fa fa-times"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>