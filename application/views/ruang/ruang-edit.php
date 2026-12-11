<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Edit Lokasi Kebersihan Ruang</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('ruang') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar List Ruangan Kebersihan
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Edit</li>
        </ol>
    </nav>

    <?php
    $area = json_decode($ruang->area, true);
    if (empty($area) || !is_array($area)) {
        $area = [['nama' => '']];
    }
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('ruang/edit/' . $ruang->uuid); ?>" id="formRuang">

                <!-- Informasi Lokasi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-map-marker-alt"></i> Informasi Lokasi</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Lokasi</label>
                            <input type="text" name="lokasi" class="form-control <?= form_error('lokasi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('lokasi', $ruang->lokasi)); ?>">
                            <div class="invalid-feedback <?= form_error('lokasi') ? 'd-block' : '' ?>"><?= form_error('lokasi') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Sub Area -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-th-large"></i> Sub Area</div>

                    <div class="table-responsive">
                        <table class="table table-bordered mb-3" id="tabelArea">
                            <thead>
                                <tr>
                                    <th width="85%">Area</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="areaBody">
                                <?php foreach ($area as $item): ?>
                                    <tr>
                                        <td><input type="text" class="form-control nama" placeholder="Sub Area" value="<?= html_escape($item['nama'] ?? ''); ?>"></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-danger btn-sm hapus-baris"><i class="fa fa-trash"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm" id="tambahBaris">
                        <i class="fa fa-plus"></i> Tambah Area
                    </button>
                </div>

                <input type="hidden" name="area" id="area" value="<?= html_escape($ruang->area); ?>">

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('ruang') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#tambahBaris').on('click', function () {
            $('#areaBody').append(`
            <tr>
                <td><input type="text" class="form-control nama" placeholder="Sub Area"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm hapus-baris"><i class="fa fa-trash"></i></button>
                </td>
            </tr>`);
        });

        $(document).on('click', '.hapus-baris', function () {
            $(this).closest('tr').remove();
            if ($('#areaBody tr').length === 0) {
                $('#tambahBaris').click();
            }
        });

        $('#formRuang').on('submit', function () {
            let area = [];
            $('#areaBody tr').each(function () {
                let nama = $(this).find('.nama').val().trim();
                if (nama !== '') {
                    area.push({ nama: nama });
                }
            });
            $('#area').val(JSON.stringify(area));
        });
    });
</script>