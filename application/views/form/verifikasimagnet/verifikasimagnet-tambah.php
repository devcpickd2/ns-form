<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Verifikasi Magnet Trap</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('verifikasimagnet') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Verifikasi Magnet Trap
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
            <form method="post" action="<?= base_url('verifikasimagnet/tambah'); ?>" enctype="multipart/form-data">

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

                <!-- Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Produk</div>

                    <div class="alert alert-warning small py-2 mb-3">
                        Kode produksi diambil dari data <i>Verifikasi Produksi</i> dan <i>Giling Lada</i>. Pilih <u>Nama Produk</u> lalu <u>Kode Produksi</u> sesuai data yang ada. Kode Produksi yang sudah terinput tidak bisa dipilih kembali.
                    </div>

                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Produk</label>
                            <div class="position-relative select-search" id="wrap_nama_produk">
                                <input type="text" class="form-control bg-white select-display <?= form_error('nama_produk') ? 'is-invalid' : '' ?>" placeholder="Pilih Nama Produk" readonly style="cursor:pointer" value="<?= html_escape(set_value('nama_produk')) ?>">
                                <input type="hidden" name="nama_produk" id="nama_produk" value="<?= html_escape(set_value('nama_produk')) ?>">
                                <div class="select-panel border rounded bg-white shadow-sm position-absolute w-100 p-2" style="z-index:1000;display:none;">
                                    <input type="text" class="form-control form-control-sm mb-2 select-search-box" placeholder="Cari..." autocomplete="off">
                                    <div class="list-group select-list" style="max-height:200px;overflow-y:auto;"></div>
                                </div>
                            </div>
                            <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Kode Produksi</label>
                            <div class="position-relative select-search" id="wrap_kode_produksi">
                                <input type="text" class="form-control bg-white select-display <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" placeholder="Pilih Kode Produksi" readonly style="cursor:pointer" value="<?= html_escape(set_value('kode_produksi')) ?>">
                                <input type="hidden" name="kode_produksi" id="kode_produksi" value="<?= html_escape(set_value('kode_produksi')) ?>">
                                <div class="select-panel border rounded bg-white shadow-sm position-absolute w-100 p-2" style="z-index:1000;display:none;">
                                    <input type="text" class="form-control form-control-sm mb-2 select-search-box" placeholder="Cari..." autocomplete="off">
                                    <div class="list-group select-list" style="max-height:200px;overflow-y:auto;"></div>
                                </div>
                            </div>
                            <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Hasil Verifikasi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-magnet"></i> Hasil Verifikasi</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Jumlah Temuan</label>
                            <input type="text" name="jumlah_temuan" class="form-control <?= form_error('jumlah_temuan') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('jumlah_temuan')); ?>">
                            <div class="invalid-feedback <?= form_error('jumlah_temuan') ? 'd-block' : '' ?>"><?= form_error('jumlah_temuan') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-6 mb-3">
                        <label>Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="2" placeholder="Opsional..."><?= set_value('keterangan') ?></textarea>
                        <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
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
                    <a href="<?= base_url('verifikasimagnet') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    const dataProduk = <?= json_encode($data_produk) ?>;
    const dataLada = <?= json_encode($data_lada) ?>;
    const dataVerifikasiMagnet = <?= json_encode($verifikasimagnet) ?>;

    const namaProduk = Object.keys(dataProduk);

    // Tambahkan produk khusus Lada
    if (!namaProduk.includes('Lada Putih Giling')) {
        namaProduk.push('Lada Putih Giling');
    }

    let kodeProduksi = [];

    // Cek kombinasi nama produk + kode produksi
    // yang sudah pernah digunakan
    function kodeSudahDigunakan(nama, kode) {
        return dataVerifikasiMagnet.some(function(item) {
            return item.nama_produk === nama &&
            item.kode_produksi === kode;
        });
    }

    // Ambil kode produksi berdasarkan nama produk
    function loadKode(nama) {

        if (nama === 'Lada Putih Giling') {
            kodeProduksi = dataLada || [];
        } else {
            kodeProduksi = dataProduk[nama] || [];
        }

        // Hilangkan kode yang sudah pernah digunakan
        kodeProduksi = kodeProduksi.filter(function(kode) {
            return !kodeSudahDigunakan(nama, kode);
        });
    }

    // ============================================================
    // SELECT SEARCH
    // ============================================================

    function initSelectSearch(wrapSelector, getOptions, emptyMessage, onSelect) {

        const $wrap = $(wrapSelector);
        const $display = $wrap.find('.select-display');
        const $hidden = $wrap.find('input[type=hidden]');
        const $panel = $wrap.find('.select-panel');
        const $search = $wrap.find('.select-search-box');
        const $list = $wrap.find('.select-list');

        function render() {

            const keyword = $search.val().toLowerCase();

            const options = getOptions().filter(function(o) {
                return String(o).toLowerCase().includes(keyword);
            });

            $list.empty();

            if (!options.length) {

                $list.append(
                    $('<div>', {
                        class: 'list-group-item text-muted small',
                        text: getOptions().length
                        ? 'Data tidak ditemukan'
                        : emptyMessage
                    })
                );

                return;
            }

            options.forEach(function(o) {

                $list.append(
                    $('<button>', {
                        type: 'button',
                        class: 'list-group-item list-group-item-action',
                        text: o
                    }).attr('data-value', o)
                );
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

        $display.on('click', function() {

            if ($panel.is(':visible')) {
                close();
            } else {
                open();
            }

        });

        $search.on('input', function() {
            render();
        });

        $list.on('click', 'button[data-value]', function() {

            const value = $(this).attr('data-value');

            $display
            .val(value)
            .removeClass('is-invalid');

            $hidden.val(value);

            close();

            if (onSelect) {
                onSelect(value);
            }
        });

        $(document).on('click', function(e) {

            if (!$(e.target).closest(wrapSelector).length) {
                close();
            }

        });

        return {

            clear: function() {

                $display.val('');

                $hidden.val('');

            }

        };
    }

    // ============================================================
    // KODE PRODUKSI
    // ============================================================

    const kodeField = initSelectSearch(
        '#wrap_kode_produksi',

        function() {
            return kodeProduksi;
        },

        'Pilih nama produk terlebih dahulu'
    );

    // ============================================================
    // NAMA PRODUK
    // ============================================================

    initSelectSearch(
        '#wrap_nama_produk',

        function() {
            return namaProduk;
        },

        'Tidak ada data produk',

        function(nama) {

            // Ambil kode produksi berdasarkan produk
            loadKode(nama);

            // Reset kode produksi sebelumnya
            kodeField.clear();
        }
    );

    // ============================================================
    // PULIHKAN DATA JIKA VALIDASI GAGAL
    // ============================================================

    const namaAwal = $('#nama_produk').val();

    if (namaAwal) {

        loadKode(namaAwal);

    }
</script>