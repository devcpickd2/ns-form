<div class="container-fluid">
    <?php if($this->session->flashdata('success_msg')): ?>
        <div class="alert alert-success text-center">
            <i class="fas fa-check"></i>
            <?= $this->session->flashdata('success_msg') ?>
        </div>
        <br>
    <?php endif ?>

    <?php if($this->session->flashdata('error_msg')): ?>
        <div class="alert alert-danger text-center">
            <i class="fas fa-check"></i>
            <?= $this->session->flashdata('error_msg') ?>
        </div>
        <br>
    <?php endif ?> 

    <div class="card shadow mb-4">
        <div class="form-group" id="cpi">
          <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-2 text-gray-800">Daftar Nomor Dokumen New Seasoning</h1>
                <a href="<?= base_url('data_form/tambah')?>" class="btn btn-md btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i>Tambah</a>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th style="text-align: center;">No</th>
                            <th style="text-align: center;">Nomor Dokumen</th>
                            <th style="text-align: center;">Nama Form</th>
                            <th style="text-align: center;">Revisi</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($data_form as $val) {
                            ?>
                            <tr>
                                <td class="text-center align-middle"><?= $no; ?></td>
                                <td class="text-center align-middle"><?= $val->nomor_dokumen . '/' . $val->nomor_revisi ?></td>
                                <td class="text-left align-middle"><?= $val->nama_form; ?></td>
                                <td class="text-center align-middle">
                                    <button type="button" class="btn btn-info btn-icon-split btn-lihat-revisi" data-revisi="<?= htmlspecialchars($val->revisi ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="icon"><i class="fas fa-eye"></i></span>
                                    </button>
                                </td>
                                <td class="text-center align-middle">
                                    <a href="<?= base_url('data_form/edit/'.$val->uuid);?>" class="btn btn-warning btn-icon-split">
                                        <span class="text">Edit</span>
                                    </a> 
                                    <a href="<?= base_url('data_form/delete/'.$val->uuid);?>" class="btn btn-danger btn-icon-split" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <span class="text">Delete</span>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>  
    </div>
</div>
<!-- Modal Revisi -->
<div class="modal fade" id="modalRevisi" tabindex="-1" role="dialog" aria-labelledby="modalRevisiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRevisiLabel">
                    <i class="fas fa-history"></i> Daftar Revisi
                </h5>
                <button type="button"
                class="close"
                data-dismiss="modal"
                aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <div class="modal-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 120px;">No. Revisi</th>
                            <th>Isi Revisi</th>
                        </tr>
                    </thead>
                    <tbody id="list-revisi">
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button"
            class="btn btn-secondary"
            data-dismiss="modal">
            Tutup
        </button>
    </div>
</div>
</div>
</div>
</div>
<script>
    $(document).on('click', '.btn-lihat-revisi', function(e) {
        e.preventDefault();
        let revisiJson = $(this).attr('data-revisi');
        let revisi = [];
        try {
            revisi = JSON.parse(revisiJson);
        } catch (error) {
            console.error('JSON revisi tidak valid:', error);
        }

        let html = '';

        if (Array.isArray(revisi) && revisi.length > 0) {

            revisi.forEach(function(item) {

                html += `
                <tr>
                    <td class="text-center">
                        ${item.nomor ?? '-'}
                    </td>
                    <td>
                        ${item.isi ?? '-'}
                    </td>
                </tr>
                `;

            });
        } else {
            html = `
            <tr>
                <td colspan="2" class="text-center text-muted">
                    Tidak ada data revisi
                </td>
            </tr>
            `;

        }

        $('#list-revisi').html(html);
        $('#modalRevisi').modal('show');

    });
</script>