<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Data Release Packing</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('releasepacking') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Data Release Packing
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol> 
    </nav>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('releasepacking/tambah'); ?>" enctype="multipart/form-data">

                <!-- Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Produk</div>

                    <div class="alert alert-warning small py-2 mb-3">
                        Kode produksi diambil dari data <i>Metal Detector</i>. <br>Pilih <u>Nama Produk</u> lalu <u>Kode Produksi</u> sesuai data yang ada atau input manual <u>Kode Produksi</u> untuk batch kode yang belum selesai direlease.
                    </div>

                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', date('Y-m-d')) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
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
                        <div class="col-md-4 mb-3">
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
                        <div class="col-md-6 mb-3">
                            <label>Best Before</label>
                            <input type="date" name="best_before" class="form-control <?= form_error('best_before') ? 'is-invalid' : '' ?>" value="<?= set_value('best_before', date('Y-m-d', strtotime('+1 year'))) ?>">
                            <div class="invalid-feedback <?= form_error('best_before') ? 'd-block' : '' ?>"><?= form_error('best_before') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Jumlah</label>
                            <input type="text" name="jumlah" class="form-control <?= form_error('jumlah') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('jumlah')) ?>">
                            <div class="invalid-feedback <?= form_error('jumlah') ? 'd-block' : '' ?>"><?= form_error('jumlah') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Keterangan</label>
                    <textarea class="form-control" name="keterangan" rows="2" placeholder="Opsional..."><?= set_value('keterangan') ?></textarea>
                    <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('releasepacking') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<script>

    const dataProduk = <?= json_encode($data_produk) ?>;
    const dataReleasePacking = <?= json_encode($releasepacking) ?>;

    const MANUAL_KODE = '__INPUT_MANUAL__';

    const namaProduk = Object.keys(dataProduk);
    let kodeProduksi = [];

    function kodeSudahDigunakan(nama, kode) {
        return dataReleasePacking.some(function(item) {
            return item.nama_produk === nama && item.kode_produksi === kode;
        });
    }

    function loadKode(nama) {
        kodeProduksi = (dataProduk[nama] || []).filter(function(kode) {
            return !kodeSudahDigunakan(nama, kode);
        });
    }

    function initSelectSearch(wrapSelector, getOptions, emptyMessage, onSelect, isManual = false) {
        const $wrap = $(wrapSelector);
        const $display = $wrap.find('.select-display');
        const $hidden = $wrap.find('input[type=hidden]');
        const $panel = $wrap.find('.select-panel');
        const $search = $wrap.find('.select-search-box');
        const $list = $wrap.find('.select-list');

        function render() {
            const keyword = ($search.val() || '').toLowerCase();

            const options = getOptions().filter(function(o) {
                const label = o === MANUAL_KODE ? 'Input Manual' : String(o);
                return label.toLowerCase().includes(keyword);
            });

            $list.empty();

            if (!options.length) {
                $list.append($('<div>', {
                    class: 'list-group-item text-muted small',
                    text: getOptions().length ? 'Data tidak ditemukan' : emptyMessage
                }));
                return;
            }

            options.forEach(function(o) {
                const $button = $('<button>', {
                    type: 'button',
                    class: 'list-group-item list-group-item-action'
                }).attr('data-value', o);

                if (o === MANUAL_KODE) {
                    $button.append($('<i>', {
                        class: 'fas fa-keyboard mr-2'
                    }));
                    $button.append('Input Manual');
                } else {
                    $button.text(o);
                }

                $list.append($button);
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
            if (isManual && !$display.prop('readonly')) return;

            $panel.is(':visible') ? close() : open();
        });

        $search.on('input', render);

        $list.on('click', 'button[data-value]', function() {
            const value = $(this).attr('data-value');

            close();

            if (isManual && value === MANUAL_KODE) {
                $display
                .val('')
                .prop('readonly', false)
                .css('cursor', 'text')
                .attr('placeholder', 'Input kode produksi manual')
                .removeClass('is-invalid')
                .trigger('focus');

                $hidden.val('');
                return;
            }

            $display
            .val(value)
            .prop('readonly', true)
            .css('cursor', 'pointer')
            .attr('placeholder', 'Pilih Kode Produksi')
            .removeClass('is-invalid');

            $hidden.val(value);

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
                $display
                .val('')
                .prop('readonly', true)
                .css('cursor', 'pointer')
                .attr('placeholder', 'Pilih Kode Produksi');

                $hidden.val('');
            }
        };
    }

// KODE PRODUKSI
    const kodeField = initSelectSearch(
        '#wrap_kode_produksi',
        function() {
            return [MANUAL_KODE, ...kodeProduksi];
        },
        'Pilih nama produk terlebih dahulu',
        null,
        true
    );

// Sinkronisasi input manual ke hidden input
    $('#wrap_kode_produksi .select-display').on('input', function() {
        $('#kode_produksi').val($(this).val());
    });

// NAMA PRODUK
    initSelectSearch(
        '#wrap_nama_produk',
        function() {
            return namaProduk;
        },
        'Tidak ada data produk',
        function(nama) {
            loadKode(nama);
            kodeField.clear();
        }
    );

// Pulihkan data jika validasi gagal
    const namaAwal = $('#nama_produk').val();

    if (namaAwal) {
        loadKode(namaAwal);
    }
</script>