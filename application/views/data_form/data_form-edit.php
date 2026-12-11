<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Edit Form New Seasoning</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('data_form') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Dokumen New Seasoning
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Edit</li>
        </ol>
    </nav>

    <?php
    $revisi_list = !empty($data_form->revisi) ? $data_form->revisi : [['nomor' => '', 'isi' => '']];
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('data_form/edit/' . $data_form->uuid); ?>">
                <!-- Informasi Dokumen -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-file-alt"></i> Informasi Dokumen</div>
                    <div class="alert alert-warning small py-2 mb-3">
                        Identitas Dokumen NS menggunakan awalan QN. Jika nomor dokumen atau nomor revisi masih satuan, tambahkan angka 0 di depan.
                    </div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Form</label>
                            <input type="text" name="nama_form" class="form-control <?= form_error('nama_form') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_form', $data_form->nama_form)); ?>">
                            <div class="invalid-feedback <?= form_error('nama_form') ? 'd-block' : '' ?>"><?= form_error('nama_form') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Nomor Dokumen</label>
                            <input type="text" name="nomor_dokumen" placeholder="QN .." class="form-control <?= form_error('nomor_dokumen') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nomor_dokumen', $data_form->nomor_dokumen)); ?>">
                            <div class="invalid-feedback <?= form_error('nomor_dokumen') ? 'd-block' : '' ?>"><?= form_error('nomor_dokumen') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Nomor Revisi</label>
                            <input type="text" name="nomor_revisi" class="form-control <?= form_error('nomor_revisi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nomor_revisi', $data_form->nomor_revisi)); ?>">
                            <div class="invalid-feedback <?= form_error('nomor_revisi') ? 'd-block' : '' ?>"><?= form_error('nomor_revisi') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Revisi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-history"></i> Riwayat Revisi</div>

                    <div id="revisi-container">
                        <?php foreach ($revisi_list as $index => $item): ?>
                            <div class="revisi-item border rounded p-3 mb-3 bg-white">
                                <div class="form-row">
                                    <div class="col-md-2 mb-2">
                                        <label>No. Revisi</label>
                                        <input type="text" name="revisi[<?= $index ?>][nomor]" class="form-control" value="<?= html_escape($item['nomor'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-8 mb-2">
                                        <label>Isi Revisi</label>
                                        <textarea name="revisi[<?= $index ?>][isi]" class="form-control" rows="2" placeholder="Isi revisi"><?= html_escape($item['isi'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="col-md-2 mb-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger btn-hapus-revisi"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm mb-3" id="btn-tambah-revisi">
                        <i class="fas fa-plus"></i> Tambah Revisi
                    </button>
                    <div class="invalid-feedback <?= form_error('revisi') ? 'd-block' : '' ?>"><?= form_error('revisi') ?></div>
                </div>

                <div class="form-group mb-4">
                    <label>Keterangan</label>
                    <textarea class="form-control" name="keterangan" rows="4" placeholder="Opsional..."><?= html_escape(set_value('keterangan', $data_form->keterangan)); ?></textarea>
                    <div class="invalid-feedback <?= form_error('keterangan') ? 'd-block' : '' ?>"><?= form_error('keterangan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('data_form') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        let revisiIndex = $('#revisi-container .revisi-item').length;

        $('#btn-tambah-revisi').on('click', function () {
            $('#revisi-container').append(`
            <div class="revisi-item border rounded p-3 mb-3 bg-white">
                <div class="form-row">
                    <div class="col-md-2 mb-2">
                        <label>No. Revisi</label>
                        <input type="text" name="revisi[${revisiIndex}][nomor]" class="form-control">
                    </div>
                    <div class="col-md-8 mb-2">
                        <label>Isi Revisi</label>
                        <textarea name="revisi[${revisiIndex}][isi]" class="form-control" rows="2" placeholder="Isi revisi"></textarea>
                    </div>
                    <div class="col-md-2 mb-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-hapus-revisi"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </div>`);
            revisiIndex++;
        });

        $(document).on('click', '.btn-hapus-revisi', function () {
            $(this).closest('.revisi-item').remove();
        });
    });
</script>