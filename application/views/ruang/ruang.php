<!-- Begin Page Content -->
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
            <i class="fas fa-times"></i>
            <?= $this->session->flashdata('error_msg') ?>
        </div>
        <br>
    <?php endif ?>

    <div class="card shadow mb-4">
        <div class="form-group" id="cpi">
            <div class="card-body">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-2 text-gray-800">
                        Daftar Lokasi Kebersihan Ruang
                    </h1>
                    <a href="<?= base_url('ruang/tambah') ?>"
                       class="btn btn-md btn-primary shadow-sm">
                       <i class="fas fa-plus fa-sm text-white-50"></i>
                       Tambah
                   </a>
               </div>
               <hr>
               <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center align-middle">No</th>
                            <th class="text-center align-middle">Lokasi</th>
                            <th width="15%" class="text-center align-middle">Area</th>
                            <th width="20%" class="text-center align-middle">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach($ruang as $val):
                            ?>
                            <tr>
                                <td class="text-center align-middle"><?= $no++; ?></td>
                                <td class="text-center align-middle">
                                    <?= htmlspecialchars($val->lokasi, ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td class="text-center align-middle">
                                    <button type="button" class="btn btn-info btn-icon-split btn-lihat-area" data-area="<?= htmlspecialchars($val->area, ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="icon"><i class="fas fa-eye"></i></span>
                                    </button>
                                </td>
                            </td> 
                            <td class="text-center align-middle">
                                <a href="<?= base_url('ruang/edit/'.$val->uuid);?>" class="btn btn-warning btn-icon-split">
                                    <span class="text">Edit</span>
                                </a> 
                                <a href="<?= base_url('ruang/delete/'.$val->uuid);?>" class="btn btn-danger btn-icon-split" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <span class="text">Delete</span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>

<!-- MODAL AREA -->
<div class="modal fade" id="modalArea" tabindex="-1" role="dialog" aria-labelledby="modalAreaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header modal-detail-header text-white">
                <h5 class="modal-title" id="modalAreaLabel">
                    <i class="fas fa-list"></i>
                    Daftar Sub Area
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="areaKosong" class="alert alert-warning text-center d-none">
                    Belum ada Sub Area.
                </div>

                <table class="table table-bordered" id="tabelAreaModal">
                    <thead class="modal-detail-header text-white text-center">
                        <tr>
                            <th width="10%">No</th>
                            <th>Sub Area</th>
                        </tr>
                    </thead>
                    <tbody id="areaModalBody"></tbody>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    #dataTable th,
    #dataTable td {
        vertical-align: middle;
    }
    #tabelAreaModal th,
    #tabelAreaModal td {
        vertical-align: middle;
    }
</style>
<script>
    $(document).ready(function() {
    // LIHAT AREA
        $(document).on('click', '.btn-lihat-area', function() {
            let areaJson = $(this).attr('data-area');
            let areaBody = $('#areaModalBody');
            areaBody.empty();
            $('#areaKosong').addClass('d-none');
            $('#tabelAreaModal').show();
            if (!areaJson || areaJson.trim() === '') {
                $('#tabelAreaModal').hide();
                $('#areaKosong').removeClass('d-none');
                $('#modalArea').modal('show');
                return;
            }
            try {
                let area = JSON.parse(areaJson);
                if (!Array.isArray(area) || area.length === 0) {
                    $('#tabelAreaModal').hide();
                    $('#areaKosong').removeClass('d-none');
                } else {
                    $.each(area, function(index, item) {
                        let nama = '';
                        if (typeof item === 'object' && item !== null) {
                            nama = item.nama || '';
                        } else {
                            nama = item;
                        }
                        if (nama !== '') {
                            areaBody.append(`
                            <tr>
                                <td class="text-center">${index + 1}</td>
                                <td>${escapeHtml(nama)}</td>
                            </tr>
                            `);
                        }
                    });
                    if (areaBody.children().length === 0) {
                        $('#tabelAreaModal').hide();
                        $('#areaKosong').removeClass('d-none');
                    }
                }
            } catch (e) {
                $('#tabelAreaModal').hide();
                $('#areaKosong')
                .removeClass('d-none')
                .text('Data Sub Area tidak valid.');
            }
            $('#modalArea').modal('show');
        });
    // ESCAPE HTML
        function escapeHtml(text) {
            return $('<div>').text(text).html();
        }
    });
</script>