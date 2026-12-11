<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Edit Produk New Seasoning</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('produk') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar List Produk New Seasoning
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Edit</li>
        </ol>
    </nav>

    <?php
    $spesifikasi = json_decode($produk->spesifikasi ?? '{}', true);
    $raw = isset($spesifikasi['raw']) && is_array($spesifikasi['raw']) ? $spesifikasi['raw'] : [];
    $premix = isset($spesifikasi['premix']) && is_array($spesifikasi['premix']) ? $spesifikasi['premix'] : [];
    $semua_bahan = [];

    foreach ($raw as $bahan) {
        $bahan['jenis'] = 'raw';
        $semua_bahan[] = $bahan;
    }
    foreach ($premix as $bahan) {
        $bahan['jenis'] = 'premix';
        $semua_bahan[] = $bahan;
    }
    if (empty($semua_bahan)) {
        $semua_bahan[] = ['jenis' => 'raw', 'nama' => '', 'berat' => ''];
    }
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('produk/edit/' . $produk->uuid); ?>" id="formProduk">

                <!-- Informasi Produk -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-box-open"></i> Informasi Produk</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control <?= form_error('nama_produk') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_produk', $produk->nama_produk)); ?>">
                            <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Spesifikasi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-flask"></i> Spesifikasi Produk</div>
                    <div class="alert alert-warning small py-2 mb-3">
                        Maksimal desimal 3 angka di belakang koma.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered mb-3" id="tabelSpesifikasi">
                            <thead>
                                <tr>
                                    <th width="15%">Jenis</th>
                                    <th>Nama Bahan</th>
                                    <th width="15%">Berat</th>
                                    <th width="8%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="spesifikasiBody">
                                <?php foreach ($semua_bahan as $bahan): ?>
                                 <tr class="row-<?= $bahan['jenis'] ?>">
                                    <td>
                                        <select class="form-control jenis is-<?= $bahan['jenis'] ?>">
                                            <option value="raw" <?= $bahan['jenis'] == 'raw' ? 'selected' : '' ?>>Raw</option>
                                            <option value="premix" <?= $bahan['jenis'] == 'premix' ? 'selected' : '' ?>>Premix</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control nama" placeholder="Nama bahan" value="<?= html_escape($bahan['nama'] ?? ''); ?>"></td>
                                    <td><input type="number" step="0.001" class="form-control berat" placeholder="Berat" value="<?= html_escape($bahan['berat'] ?? ''); ?>"></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm hapus-baris"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-primary btn-sm" id="tambahBaris">
                    <i class="fa fa-plus"></i> Tambah Bahan
                </button>
            </div>

            <input type="hidden" name="spesifikasi" id="spesifikasi" value="<?= html_escape($produk->spesifikasi ?? ''); ?>">

            <div class="form-actions text-left">
                <button type="submit" class="btn btn-success px-4">
                    <i class="fa fa-save"></i> Simpan
                </button>
                <a href="<?= base_url('produk') ?>" class="btn btn-danger px-4">
                    <i class="fa fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
</div>
<style>
    /* Dropdown glass */
    #spesifikasiBody select.jenis {
        font-weight: 700;
        border-radius: 10px !important;
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 14px rgba(31, 38, 135, .12),
        inset 0 1px 0 rgba(255, 255, 255, .7) !important;
        transition: all .2s ease;
    }

    #spesifikasiBody select.jenis.is-raw {
        background: linear-gradient(135deg, rgba(255, 214, 120, .55), rgba(255, 244, 214, .35)) !important;
        border: 1px solid rgba(240, 173, 78, .55) !important;
        color: #7a4a00 !important;
    }

    #spesifikasiBody select.jenis.is-premix {
        background: linear-gradient(135deg, rgba(120, 150, 255, .5), rgba(190, 160, 255, .3)) !important;
        border: 1px solid rgba(102, 126, 234, .55) !important;
        color: #3a2f8f !important;
    }

    #spesifikasiBody select.jenis:focus {
        box-shadow: 0 0 0 .2rem rgba(102, 126, 234, .2),
        inset 0 1px 0 rgba(255, 255, 255, .7) !important;
    }

    /* Baris: latar tipis + garis kiri glass */
    #spesifikasiBody tr.row-raw > td {
        background: linear-gradient(90deg, rgba(255, 214, 120, .14), rgba(255, 255, 255, 0)) !important;
    }

    #spesifikasiBody tr.row-premix > td {
        background: linear-gradient(90deg, rgba(120, 150, 255, .14), rgba(255, 255, 255, 0)) !important;
    }

    #spesifikasiBody tr.row-raw > td:first-child {
        border-left: 4px solid rgba(240, 173, 78, .8) !important;
    }

    #spesifikasiBody tr.row-premix > td:first-child {
        border-left: 4px solid rgba(102, 126, 234, .85) !important;
    }
</style>
<script>
    $(document).ready(function () {
        function warnaJenis() {
            $('select.jenis').each(function () {
                const v = $(this).val();
                $(this).removeClass('is-raw is-premix').addClass('is-' + v);
                $(this).closest('tr').removeClass('row-raw row-premix').addClass('row-' + v);
            });
        }
        $(document).on('change', 'select.jenis', warnaJenis);

        $('#tambahBaris').on('click', function () {
            $('#spesifikasiBody').append(`
                <tr class="row-raw">
                    <td>
                        <select class="form-control jenis is-raw">
                            <option value="raw">Raw</option>
                            <option value="premix">Premix</option>
                        </select>
                    </td>
                    <td><input type="text" class="form-control nama" placeholder="Nama bahan"></td>
                    <td><input type="number" step="0.001" class="form-control berat" placeholder="Berat"></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm hapus-baris"><i class="fa fa-trash"></i></button>
                    </td>
            </tr>`);
            warnaJenis();
        });

        $(document).on('click', '.hapus-baris', function () {
            if ($('#spesifikasiBody tr').length > 1) {
                $(this).closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 bahan.');
            }
        });

        $('#formProduk').on('submit', function () {
            let raw = [], premix = [];

            $('#spesifikasiBody tr').each(function () {
                let jenis = $(this).find('.jenis').val();
                let nama = $(this).find('.nama').val().trim();
                let berat = $(this).find('.berat').val().trim();

                if (nama === '' && berat === '') return;

                let bahan = { nama: nama, berat: berat };
                if (jenis === 'raw') {
                    raw.push(bahan);
                } else if (jenis === 'premix') {
                    premix.push(bahan);
                }
            });

            $('#spesifikasi').val(JSON.stringify({ raw: raw, premix: premix }));
        });

        warnaJenis();
    });
</script>