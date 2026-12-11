<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Pemeriksaan Proses Pengemasan</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('pengemasan') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Proses Pengemasan
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <?php
    $produksi_input = $this->session->userdata('produksi_input');
    $tanggal = set_value('date', isset($produksi_input['tanggal']) ? $produksi_input['tanggal'] : date("Y-m-d"));
    $shift = set_value('shift', isset($produksi_input['shift']) ? $produksi_input['shift'] : '');

    // [name, label, type, step]
    $berat_fields = [
        ['berat_pack', 'Berat Kotor per pack (gr)'],
        ['berat_renceng', 'Berat Kotor per Renceng (gr)'],
        ['berat_inner', 'Berat Kotor per Inner Box (gr)'],
        ['berat_binded', 'Berat Kotor per Binded (gr)'],
        ['berat_carton', 'Berat Kotor per carton (Kg)'],
    ];
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('pengemasan/tambah'); ?>" enctype="multipart/form-data">

                <!-- Informasi Pemeriksaan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= $tanggal ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Shift</label>
                            <select class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>" name="shift">
                                <option disabled <?= empty($shift) ? 'selected' : '' ?>>Pilih Shift</option>
                                <option value="1" <?= $shift == '1' ? 'selected' : '' ?>>Shift 1</option>
                                <option value="2" <?= $shift == '2' ? 'selected' : '' ?>>Shift 2</option>
                                <option value="3" <?= $shift == '3' ? 'selected' : '' ?>>Shift 3</option>
                            </select>
                            <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Pukul</label>
                            <input type="time" name="waktu" class="form-control <?= form_error('waktu') ? 'is-invalid' : '' ?>" value="<?= set_value('waktu', date('H:i')) ?>">
                            <div class="invalid-feedback <?= form_error('waktu') ? 'd-block' : '' ?>"><?= form_error('waktu') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Produk</div>

                    <div class="alert alert-warning small py-2 mb-3">
                        Kode produksi diambil dari data <i>Verifikasi Proses Produksi</i> dan <i>Giling Lada</i>. <br>Pilih <u>Nama Produk</u> lalu <u>Kode Produksi</u> sesuai data yang ada atau input manual <u>Kode Produksi</u> untuk batch kode yang belum selesai dikemas.
                    </div>

                    <div class="form-row">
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
                        <div class="col-md-4 mb-3">
                            <label>Best Before</label>
                            <input type="date" name="best_before" class="form-control <?= form_error('best_before') ? 'is-invalid' : '' ?>" value="<?= set_value('best_before', date('Y-m-d', strtotime('+1 year'))) ?>">
                            <div class="invalid-feedback <?= form_error('best_before') ? 'd-block' : '' ?>"><?= form_error('best_before') ?></div>
                        </div>
                    </div> 
                </div>

                <!-- Kondisi Kemasan -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-check-circle"></i> Kondisi Kemasan</div>
                    <div class="form-row">
                        <div class="col-md-4 mb-3">
                            <label>Kondisi Produk</label>
                            <input type="text" name="kondisi_produk" class="form-control <?= form_error('kondisi_produk') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kondisi_produk')) ?>">
                            <div class="invalid-feedback <?= form_error('kondisi_produk') ? 'd-block' : '' ?>"><?= form_error('kondisi_produk') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kondisi Seal Kemasan</label>
                            <input type="text" name="kondisi_seal" class="form-control <?= form_error('kondisi_seal') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kondisi_seal')) ?>">
                            <div class="invalid-feedback <?= form_error('kondisi_seal') ? 'd-block' : '' ?>"><?= form_error('kondisi_seal') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Kondisi Seal Karton Box</label>
                            <input type="text" name="kondisi_karton" class="form-control <?= form_error('kondisi_karton') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kondisi_karton')) ?>">
                            <div class="invalid-feedback <?= form_error('kondisi_karton') ? 'd-block' : '' ?>"><?= form_error('kondisi_karton') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Labelisasi Karton Box</label>
                            <input type="text" name="labelisasi" class="form-control <?= form_error('labelisasi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('labelisasi')) ?>">
                            <div class="invalid-feedback <?= form_error('labelisasi') ? 'd-block' : '' ?>"><?= form_error('labelisasi') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Berat -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-weight"></i> Berat Kotor</div>
                    <div class="form-row">
                        <?php foreach ($berat_fields as $f): ?>
                            <div class="col-md-4 mb-3">
                                <label><?= $f[1] ?></label>
                                <input type="number" name="<?= $f[0] ?>" step="0.01" class="form-control <?= form_error($f[0]) ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value($f[0])) ?>">
                                <div class="invalid-feedback <?= form_error($f[0]) ? 'd-block' : '' ?>"><?= form_error($f[0]) ?></div>
                            </div>
                        <?php endforeach; ?>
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
                    <a href="<?= base_url('pengemasan') ?>" class="btn btn-danger px-4">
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
    const dataPengemasan = <?= json_encode($pengemasan) ?>;

    const MANUAL_KODE = '__INPUT_MANUAL__';

    const namaProduk = Object.keys(dataProduk);

    if (!namaProduk.includes('Lada Putih Giling')) {
        namaProduk.push('Lada Putih Giling');
    }

    let kodeProduksi = [];

    function kodeSudahDigunakan(nama, kode) {
        return dataPengemasan.some(function(item) {
            return item.nama_produk === nama &&
            item.kode_produksi === kode;
        });
    }

    function loadKode(nama) {
        if (nama === 'Lada Putih Giling') {
            kodeProduksi = dataLada || [];
        } else {
            kodeProduksi = dataProduk[nama] || [];
        }

        kodeProduksi = kodeProduksi.filter(function(kode) {
            return !kodeSudahDigunakan(nama, kode);
        });
    }

    // SELECT SEARCH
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
                const label = o === MANUAL_KODE ? 'Input Manual' : String(o);
                return label.toLowerCase().includes(keyword);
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
                const $button = $('<button>', {
                    type: 'button',
                    class: 'list-group-item list-group-item-action'
                }).attr('data-value', o);

                if (o === MANUAL_KODE) {
                    $button.append(
                        $('<i>', {
                            class: 'fas fa-keyboard mr-2'
                        })
                    );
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
            if (!$display.prop('readonly')) {
                return;
            }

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

            close();

            if (value === MANUAL_KODE) {
                $display
                .val('')
                .prop('readonly', false)
                .attr('placeholder', 'Input kode produksi manual')
                .removeClass('is-invalid');

                $hidden.val('');
                $display.trigger('focus');
                return;
            }

            $display
            .val(value)
            .prop('readonly', true)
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
        function(value) {
            $('#wrap_kode_produksi .select-display')
            .prop('readonly', true)
            .attr('placeholder', 'Pilih Kode Produksi');
        }
    );

    // Simpan input manual ke hidden field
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

    // PULIHKAN DATA JIKA VALIDASI GAGAL
    const namaAwal = $('#nama_produk').val();

    if (namaAwal) {
        loadKode(namaAwal);
    }
</script>
