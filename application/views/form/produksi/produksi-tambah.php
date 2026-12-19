<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Proses Produksi</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('produksi') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Laporan Verifikasi Proses Produksi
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
            <form method="post" action="<?= base_url('produksi/tambah'); ?>">

                <!-- Informasi Produksi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Produksi</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= $tanggal ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option value="" disabled <?= empty($shift) ? 'selected' : '' ?>>Pilih Shift</option>
                                <option value="1" <?= $shift == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $shift == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $shift == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Produk</label>
                            <select id="nama-produk" name="nama_produk" class="form-control <?= form_error('nama_produk') ? 'is-invalid' : '' ?>">
                                <option value="" disabled selected>Pilih Produk</option>
                                <?php foreach ($produk as $val): ?>
                                    <option value="<?= $val->uuid; ?>"
                                        data-nama="<?= html_escape($val->nama_produk); ?>"
                                        data-spesifikasi="<?= html_escape($val->spesifikasi ?? '{}'); ?>"
                                        <?= set_select('nama_produk', $val->uuid); ?>>
                                        <?= html_escape($val->nama_produk); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi', $last_kode)); ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                            <?php if (!empty($last_kode)): ?>
                                <small class="text-muted font-italic">kode terakhir hari ini (<span class="font-weight-bold text-danger"><?= html_escape($last_kode); ?></span>)</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Raw Material -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-seedling"></i> Raw Material</div>
                    <div class="alert alert-warning small py-2 mb-3">
                        Jika ada ketidaksesuaian <u>Nama Material</u> yang digunakan pada produk existing dengan data spesifikasi pada verifikasi proses produksi, mohon konfirmasi kepada atasan agar dilakukan perubahan data.
                    </div>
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
                    <div class="form-row">
                        <!-- Baris 1: Hasil Mixing -->
                        <div class="col-md-6 mb-3">
                            <label>Hasil Mixing</label>
                            <select name="hasil_mixing" class="form-control <?= form_error('hasil_mixing') ? 'is-invalid' : '' ?>">
                                <option value="Oke" <?= set_value('hasil_mixing') == 'Oke' ? 'selected' : '' ?>>Oke</option>
                                <option value="Tidak Oke" <?= set_value('hasil_mixing') == 'Tidak Oke' ? 'selected' : '' ?>>Tidak Oke</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('hasil_mixing') ? 'd-block' : '' ?>">
                                <?= form_error('hasil_mixing') ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <!-- Baris 2: Waktu Mixing -->
                        <div class="col-md-6 mb-3">
                            <label>Waktu Mulai Mixing</label>
                            <input type="time" name="waktu_mulai_mixing" class="form-control <?= form_error('waktu_mulai_mixing') ? 'is-invalid' : '' ?>" value="<?= set_value('waktu_mulai_mixing'); ?>">
                            <div class="invalid-feedback <?= form_error('waktu_mulai_mixing') ? 'd-block' : '' ?>">
                                <?= form_error('waktu_mulai_mixing') ?>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Waktu Selesai Mixing</label>
                            <input type="time" name="waktu_selesai_mixing" class="form-control <?= form_error('waktu_selesai_mixing') ? 'is-invalid' : '' ?>" value="<?= set_value('waktu_selesai_mixing'); ?>">
                            <div class="invalid-feedback <?= form_error('waktu_selesai_mixing') ? 'd-block' : '' ?>">
                                <?= form_error('waktu_selesai_mixing') ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <!-- Baris 3: Kadar Garam -->
                        <div class="col-md-6 mb-3">
                            <label>Kadar Garam (%)</label>
                            <input type="number" name="kadar_garam" step="0.1" class="form-control <?= form_error('kadar_garam') ? 'is-invalid' : '' ?>" value="<?= set_value('kadar_garam'); ?>">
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
                            <?php $sensValue = set_value('sens_' . $sens, 'oke'); ?>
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

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea class="form-control <?= form_error('catatan') ? 'is-invalid' : '' ?>" name="catatan" rows="2" placeholder="Opsional..."><?= set_value('catatan'); ?></textarea>
                    <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4"><i class="fa fa-save"></i> Simpan</button>
                    <a href="<?= base_url('produksi') ?>" class="btn btn-danger px-4"><i class="fa fa-times"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        function esc(t) {
            return $('<div>').text(t == null ? '' : t).html().replace(/"/g, '&quot;');
        }

        function renderBahan(list, prefix, target) {
            let html = '';
            $.each(list || [], function (i, v) {
                html += `
                <div class="border rounded p-3 mb-3 bg-white">
                    <div class="form-row">
                        <div class="col-md-3 mb-2">
                            <label>Nama</label>
                            <input type="text" name="${prefix}_nama[]" class="form-control" value="${esc(v.nama)}" readonly>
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
                            <input type="hidden" name="${prefix}_sens[${i}]" id="${prefix}-sens-${i}" value="oke">
                            <div class="bahan-sensori-buttons">
                                <button type="button" class="btn btn-success btn-bahan-sensori" data-target="#${prefix}-sens-${i}" data-value="oke">Oke</button>
                                <button type="button" class="btn btn-outline-danger btn-bahan-sensori" data-target="#${prefix}-sens-${i}" data-value="tidak">Tidak</button>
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

        $('#nama-produk').on('change', function () {
            let spesifikasi = {};
            try {
                spesifikasi = JSON.parse($(this).find(':selected').attr('data-spesifikasi') || '{}');
            } catch (error) {
                console.error('JSON spesifikasi tidak valid:', error);
            }
            renderBahan(spesifikasi.raw, 'raw', '#form-rawmat-wrapper');
            renderBahan(spesifikasi.premix, 'premix', '#form-premix-wrapper');
        });

        $('#nama-produk').trigger('change');
    });
</script>