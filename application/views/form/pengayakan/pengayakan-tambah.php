<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Pengayakan</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('pengayakan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Laporan Pemeriksaan Pengayakan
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
            <form method="post" action="<?= base_url('pengayakan/tambah'); ?>">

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

                <!-- Barang -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Barang</div>

                    <div class="alert alert-warning small py-2 mb-3">
                        Pilih <u>Nama Barang</u> dari daftar, lalu isi <u>Kode Produksi</u> secara manual. Mohon sesuaikan <u>Nama Material</u> dan <u>Kode Produksi</u> yang dipakai pada verifikasi proses produksi untuk mempermudah proses traceability.
                    </div>

                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Barang</label>
                            <div class="position-relative select-search" id="wrap_nama_barang">
                                <input type="text" class="form-control bg-white select-display <?= form_error('nama_barang') ? 'is-invalid' : '' ?>" placeholder="Pilih Nama Barang" readonly style="cursor:pointer" value="<?= html_escape(set_value('nama_barang')) ?>">
                                <input type="hidden" name="nama_barang" id="nama_barang" value="<?= html_escape(set_value('nama_barang')) ?>">
                                <div class="select-panel border rounded bg-white shadow-sm position-absolute w-100 p-2" style="z-index:1000;display:none;">
                                    <input type="text" class="form-control form-control-sm mb-2 select-search-box" placeholder="Cari..." autocomplete="off">
                                    <div class="list-group select-list" style="max-height:200px;overflow-y:auto;"></div>
                                </div>
                            </div>
                            <div class="invalid-feedback <?= form_error('nama_barang') ? 'd-block' : '' ?>"><?= form_error('nama_barang') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" placeholder="Masukkan Kode Produksi" autocomplete="off" value="<?= html_escape(set_value('kode_produksi')) ?>">
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Expired Date</label>
                            <input type="date" name="expired_date" class="form-control <?= form_error('expired_date') ? 'is-invalid' : '' ?>" value="<?= set_value('expired_date', date('Y-m-d', strtotime('+1 year'))) ?>">
                            <div class="invalid-feedback <?= form_error('expired_date') ? 'd-block' : '' ?>"><?= form_error('expired_date') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Jumlah Barang</label>
                            <input type="text" name="jumlah_barang" class="form-control <?= form_error('jumlah_barang') ? 'is-invalid' : '' ?>" placeholder="Masukkan Jumlah Barang" value="<?= html_escape(set_value('jumlah_barang')) ?>">
                            <div class="invalid-feedback <?= form_error('jumlah_barang') ? 'd-block' : '' ?>"><?= form_error('jumlah_barang') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Kontaminasi Benda Asing -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-search"></i> Kontaminasi Benda Asing</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Screen Mess</label>
                            <input type="text" name="kba_screenmess" class="form-control <?= form_error('kba_screenmess') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kba_screenmess')) ?>">
                            <div class="invalid-feedback <?= form_error('kba_screenmess') ? 'd-block' : '' ?>"><?= form_error('kba_screenmess') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kerikil</label>
                            <input type="text" name="kba_kerikil" class="form-control <?= form_error('kba_kerikil') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kba_kerikil')) ?>">
                            <div class="invalid-feedback <?= form_error('kba_kerikil') ? 'd-block' : '' ?>"><?= form_error('kba_kerikil') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Benang</label>
                            <input type="text" name="kba_benang" class="form-control <?= form_error('kba_benang') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kba_benang')) ?>">
                            <div class="invalid-feedback <?= form_error('kba_benang') ? 'd-block' : '' ?>"><?= form_error('kba_benang') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Kondisi Screen Ayakan</label>
                        <textarea class="form-control" name="kondisi" rows="2"><?= set_value('kondisi') ?></textarea>
                        <div class="invalid-feedback <?= form_error('kondisi') ? 'd-block' : '' ?>"><?= form_error('kondisi') ?></div>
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
                    <a href="<?= base_url('pengayakan') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    const namaBarang = <?= json_encode($data_barang) ?>;

    function initSelectSearch(wrapSelector, getOptions, emptyMessage) {
        const $wrap    = $(wrapSelector);
        const $display = $wrap.find('.select-display');
        const $hidden  = $wrap.find('input[type=hidden]');
        const $panel   = $wrap.find('.select-panel');
        const $search  = $wrap.find('.select-search-box');
        const $list    = $wrap.find('.select-list');

        function render() {
            const keyword = $search.val().toLowerCase();
            const options = getOptions().filter(function (o) {
                return String(o).toLowerCase().includes(keyword);
            });

            $list.empty();

            if (!options.length) {
                $list.append($('<div>', {
                    class: 'list-group-item text-muted small',
                    text: getOptions().length ? 'Data tidak ditemukan' : emptyMessage
                }));
                return;
            }

            options.forEach(function (o) {
                $list.append($('<button>', {
                    type: 'button',
                    class: 'list-group-item list-group-item-action',
                    text: o
                }).attr('data-value', o));
            });
        }

        function open() {
            $search.val('');
            render();
            $panel.show();
            $search.trigger('focus');
        }

        function close() {
            $panel.hide();
            $search.val('');
        }

        $display.on('click', function () {
            $panel.is(':visible') ? close() : open();
        });

        $search.on('input', render);

        $list.on('click', 'button[data-value]', function () {
            const value = $(this).attr('data-value');
            $display.val(value).removeClass('is-invalid');
            $hidden.val(value);
            close();
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest(wrapSelector).length) close();
        });
    }

    initSelectSearch('#wrap_nama_barang', function () { return namaBarang; }, 'Tidak ada data barang');
</script>