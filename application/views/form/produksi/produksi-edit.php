<?php
// $is_audit_row : baris ini salinan audit (packing dan nama bahan terbuka)
// $is_audit     : tampilan khusus audit (banner, judul, breadcrumb), disembunyikan di Mode Audit
$is_audit_row = (int) $produksi->is_audit === 1;
$is_audit     = $is_audit_row && !is_mode_audit();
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
        <?= $is_audit ? '' : 'Detail Verifikasi Proses Produksi'; ?>
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url($is_audit ? 'produksi/audit' : 'produksi') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i>
                    <?= $is_audit ? 'Daftar Verifikasi Proses Produksi Audit' : 'Daftar Verifikasi Proses Produksi'; ?>
                </a>
            </li>

            <?php if (!$is_audit): ?>
                <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
            <?php endif; ?>
        </ol>
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('produksi/edit/' . $produksi->uuid); ?>" enctype="multipart/form-data">

                <!-- Informasi Produksi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Produksi</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', $produksi->date); ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="1" <?= set_value('shift', $produksi->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= set_value('shift', $produksi->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= set_value('shift', $produksi->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Produk</label>
                            <select id="nama-produk" name="nama_produk" class="form-control <?= form_error('nama_produk') ? 'is-invalid' : '' ?>">
                                <option value="" disabled>Pilih Produk</option>
                                <?php foreach ($produk as $val): ?>
                                    <option value="<?= $val->uuid; ?>"
                                        data-nama="<?= html_escape($val->nama_produk); ?>"
                                        data-spesifikasi="<?= html_escape($val->spesifikasi ?? '{}'); ?>"
                                        <?= $produksi->nama_produk == $val->uuid ? 'selected' : ''; ?>>
                                        <?= html_escape($val->nama_produk); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi', $produksi->kode_produksi)); ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Raw Material -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-seedling"></i> Raw Material</div>
                    <div id="form-rawmat-wrapper"></div>
                </div>

                <!-- Premix -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-flask"></i> Premix</div>
                    <div id="form-premix-wrapper"></div>
                </div>

                <!-- Mixing -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-blender"></i> Mixing</div>
                    <!-- Baris 1: Hasil Mixing -->
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Hasil Mixing</label>
                            <select name="hasil_mixing" class="form-control <?= form_error('hasil_mixing') ? 'is-invalid' : '' ?>">
                                <option value="Oke" <?= set_value('hasil_mixing', $produksi->hasil_mixing) == 'Oke' ? 'selected' : '' ?>>Oke</option>
                                <option value="Tidak Oke" <?= set_value('hasil_mixing', $produksi->hasil_mixing) == 'Tidak Oke' ? 'selected' : '' ?>>Tidak Oke</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('hasil_mixing') ? 'd-block' : '' ?>">
                                <?= form_error('hasil_mixing') ?>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 2: Waktu Mixing -->
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Waktu Mulai Mixing</label>
                            <input type="time" name="waktu_mulai_mixing" class="form-control <?= form_error('waktu_mulai_mixing') ? 'is-invalid' : '' ?>" value="<?= set_value('waktu_mulai_mixing', $produksi->waktu_mulai_mixing); ?>">
                            <div class="invalid-feedback <?= form_error('waktu_mulai_mixing') ? 'd-block' : '' ?>">
                                <?= form_error('waktu_mulai_mixing') ?>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Waktu Selesai Mixing</label>
                            <input type="time" name="waktu_selesai_mixing" class="form-control <?= form_error('waktu_selesai_mixing') ? 'is-invalid' : '' ?>" value="<?= set_value('waktu_selesai_mixing', $produksi->waktu_selesai_mixing); ?>">
                            <div class="invalid-feedback <?= form_error('waktu_selesai_mixing') ? 'd-block' : '' ?>">
                                <?= form_error('waktu_selesai_mixing') ?>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 3: Kadar Garam -->
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Kadar Garam (%)</label>
                            <input type="number" name="kadar_garam" step="0.1" class="form-control <?= form_error('kadar_garam') ? 'is-invalid' : '' ?>" value="<?= set_value('kadar_garam', $produksi->kadar_garam); ?>">
                            <div class="invalid-feedback <?= form_error('kadar_garam') ? 'd-block' : '' ?>">
                                <?= form_error('kadar_garam') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sensori -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-eye"></i> Sensori</div>
                    <div class="form-row">
                        <?php foreach (['rasa', 'aroma', 'warna', 'tekstur'] as $sens): ?>
                            <?php $sensValue = set_value('sens_' . $sens, $produksi->{'sens_' . $sens} ?? 'oke'); ?>
                            <div class="col-md-3 mb-3">
                                <label><?= ucfirst($sens) ?></label>
                                <input type="hidden" name="sens_<?= $sens ?>" id="sens-<?= $sens ?>" value="<?= html_escape($sensValue) ?>">
                                <div class="sensori-buttons">
                                    <button type="button" class="btn <?= $sensValue == 'oke' ? 'btn-success' : 'btn-outline-success' ?> btn-sensori" data-target="#sens-<?= $sens ?>" data-value="oke">Oke</button>
                                    <button type="button" class="btn <?= $sensValue == 'tidak' ? 'btn-danger' : 'btn-outline-danger' ?> btn-sensori" data-target="#sens-<?= $sens ?>" data-value="tidak">Tidak</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if ($is_audit_row): ?>
                    <?php
                    $tanggal_packing = (!empty($produksi->date_packing) && $produksi->date_packing != '0000-00-00')
                    ? date('Y-m-d', strtotime($produksi->date_packing))
                    : '';
                    $pukul_packing = (!empty($produksi->pukul_packing) && $produksi->pukul_packing != '00:00:00')
                    ? date('H:i', strtotime($produksi->pukul_packing))
                    : '';
                    ?>

                    <!-- Informasi Packing -->
                    <div class="form-section">
                        <div class="form-section__title"><i class="fas fa-box-open"></i> Informasi Packing</div>
                        <div class="form-row">
                            <div class="col-md-4 mb-3">
                                <label>Tanggal Packing</label>
                                <input type="date" name="date_packing" class="form-control" value="<?= set_value('date_packing', $tanggal_packing) ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Shift Packing</label>
                                <select name="shift_packing" class="form-control">
                                    <option value="">-- Pilih Shift --</option>
                                    <?php for ($i = 1; $i <= 3; $i++): ?>
                                        <option value="<?= $i ?>" <?= set_value('shift_packing', $produksi->shift_packing ?? '') == (string) $i ? 'selected' : '' ?>>Shift <?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label>Pukul Packing</label>
                                <input type="time" name="pukul_packing" class="form-control" value="<?= set_value('pukul_packing', $pukul_packing) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Kondisi Produk</label>
                                <select name="kondisi_produk" class="form-control">
                                    <option value="">-- Pilih Kondisi --</option>
                                    <option value="Oke" <?= set_value('kondisi_produk', $produksi->kondisi_produk ?? '') == 'Oke' ? 'selected' : '' ?>>Oke</option>
                                    <option value="Tidak Oke" <?= set_value('kondisi_produk', $produksi->kondisi_produk ?? '') == 'Tidak Oke' ? 'selected' : '' ?>>Tidak Oke</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Kondisi Seal</label>
                                <select name="kondisi_seal" class="form-control">
                                    <option value="">-- Pilih Kondisi --</option>
                                    <option value="Oke" <?= set_value('kondisi_seal', $produksi->kondisi_seal ?? '') == 'Oke' ? 'selected' : '' ?>>Oke</option>
                                    <option value="Tidak Oke" <?= set_value('kondisi_seal', $produksi->kondisi_seal ?? '') == 'Tidak Oke' ? 'selected' : '' ?>>Tidak Oke</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Jenis Kemasan</label>
                                <select name="jenis_packing" class="form-control">
                                    <option value="">-- Pilih Jenis Kemasan --</option>
                                    <?php foreach (['Per Pack', 'Per Renceng', 'Per Inner Box', 'Per Binded'] as $jenis): ?>
                                        <option value="<?= $jenis ?>" <?= set_value('jenis_packing', $produksi->jenis_packing ?? '') == $jenis ? 'selected' : '' ?>><?= $jenis ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Berat Kemasan (Gram)</label>
                                <input type="number" step="0.01" name="berat" class="form-control" value="<?= set_value('berat', $produksi->berat ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Berat Kotor Karton</label>
                                <input type="number" step="0.01" name="berat_kotor_karton" class="form-control" value="<?= set_value('berat_kotor_karton', $produksi->berat_kotor_karton ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Kondisi Seal Karton</label>
                                <select name="kondisi_seal_karton" class="form-control">
                                    <option value="">-- Pilih Kondisi --</option>
                                    <option value="Oke" <?= set_value('kondisi_seal_karton', $produksi->kondisi_seal_karton ?? '') == 'Oke' ? 'selected' : '' ?>>Oke</option>
                                    <option value="Tidak Oke" <?= set_value('kondisi_seal_karton', $produksi->kondisi_seal_karton ?? '') == 'Tidak Oke' ? 'selected' : '' ?>>Tidak Oke</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Labelisasi Karton</label>
                                <input type="file" name="labelisasi_karton" class="form-control" accept="image/*,application/pdf">
                                <input type="hidden" name="bukti_lama" value="<?= html_escape($produksi->labelisasi_karton ?? '') ?>">
                                <?php if (!empty($produksi->labelisasi_karton)): ?>
                                    <small class="d-block mt-2">
                                        <a href="<?= base_url('uploads/packing/' . rawurlencode($produksi->labelisasi_karton)) ?>" target="_blank" rel="noopener noreferrer">
                                            <i class="fas fa-paperclip"></i> Lihat File Sebelumnya
                                        </a>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea class="form-control <?= form_error('catatan') ? 'is-invalid' : '' ?>" name="catatan" rows="2" placeholder="Opsional..."><?= html_escape(set_value('catatan', $produksi->catatan)); ?></textarea>
                    <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4"><i class="fa fa-save"></i> Simpan</button>
                    <a href="<?= base_url($is_audit ? 'produksi/audit' : 'produksi') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        const rawmatData = <?= json_encode($produksi->raw_mat ?? []); ?>;
        const premixData = <?= json_encode($produksi->premix ?? []); ?>;
        const namaReadonly = <?= !$is_audit_row ? 'true' : 'false'; ?>;

        function esc(t) {
            return $('<div>').text(t == null ? '' : t).html().replace(/"/g, '&quot;');
        }

        function renderBahan(list, prefix, target) {
            let html = '';
            $.each(list || [], function (i, v) {
                const sens = v.sens || 'oke';
                html += `
                <div class="border rounded p-3 mb-3 bg-white">
                    <div class="form-row">
                        <div class="col-md-3 mb-2">
                            <label>Nama</label>
                            <input type="text" name="${prefix}_nama[]" class="form-control" value="${esc(v.nama)}" ${namaReadonly ? 'readonly' : ''}>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label>Kode</label>
                            <input type="text" name="${prefix}_kode[]" class="form-control" value="${esc(v.kode)}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label>Berat</label>
                            <input type="text" name="${prefix}_berat[]" class="form-control" value="${esc(v.berat)}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label>Sensori</label>
                            <input type="hidden" name="${prefix}_sens[${i}]" id="${prefix}-sens-${i}" value="${esc(sens)}">
                            <div class="bahan-sensori-buttons">
                                <button type="button" class="btn ${sens == 'oke' ? 'btn-success' : 'btn-outline-success'} btn-bahan-sensori" data-target="#${prefix}-sens-${i}" data-value="oke">Oke</button>
                                <button type="button" class="btn ${sens == 'tidak' ? 'btn-danger' : 'btn-outline-danger'} btn-bahan-sensori" data-target="#${prefix}-sens-${i}" data-value="tidak">Tidak</button>
                            </div>
                        </div>
                    </div>
                </div>`;
            });
            $(target).html(html || '<small class="text-muted">Tidak ada data.</small>');
        }

        $(document).on('click', '.btn-sensori, .btn-bahan-sensori', function () {
            const button = $(this);
            const value = button.data('value');

            $(button.data('target')).val(value);

            button.closest('.sensori-buttons, .bahan-sensori-buttons').find('.btn').each(function () {
                $(this).removeClass('btn-success btn-danger btn-outline-success btn-outline-danger')
                .addClass($(this).data('value') === 'oke' ? 'btn-outline-success' : 'btn-outline-danger');
            });

            button.removeClass('btn-outline-success btn-outline-danger')
            .addClass(value === 'oke' ? 'btn-success' : 'btn-danger');
        });

        renderBahan(rawmatData, 'raw', '#form-rawmat-wrapper');
        renderBahan(premixData, 'premix', '#form-premix-wrapper');
    });
</script>