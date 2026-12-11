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
            <i class="fas fa-check"></i>
            <?= $this->session->flashdata('error_msg') ?>
        </div>
        <br>
    <?php endif ?> 

    <div class="card shadow mb-4">
        <div class="form-group" id="cpi">
          <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-2 text-gray-800">Daftar Nama Produk New Seasoning</h1>
                <a href="<?= base_url('produk/tambah')?>" class="btn btn-md btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i>Tambah</a>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center align-middle">No</th>
                            <th class="text-center align-middle">Nama Produk</th>
                            <th class="text-center align-middle">Spesifikasi</th>
                            <th class="text-center align-middle">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($produk as $val) {
                            ?>
                            <tr>
                                <td class="text-center align-middle"><?= $no; ?></td>
                                <td class="align-middle"><?= $val->nama_produk; ?></td>
                                <td class="text-center align-middle">
                                    <button type="button" class="btn btn-info btn-icon-split btn-lihat-spesifikasi" data-spesifikasi="<?= htmlspecialchars($val->spesifikasi, ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="icon"><i class="fas fa-eye"></i></span>
                                    </button>
                                </td> 
                                <td class="text-center align-middle">
                                    <a href="<?= base_url('produk/edit/'.$val->uuid);?>" class="btn btn-warning btn-icon-split">
                                        <span class="text">Edit</span>
                                    </a> 
                                    <a href="<?= base_url('produk/delete/'.$val->uuid);?>" class="btn btn-danger btn-icon-split" onclick="return confirm('Yakin ingin menghapus data ini?')">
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
</div>
</div>
<!-- Modal Spesifikasi -->
<div class="modal fade" id="modalSpesifikasi" tabindex="-1" role="dialog" aria-labelledby="modalSpesifikasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSpesifikasiLabel">
                    <i class="fas fa-list"></i> Detail Spesifikasi
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <h6 class="font-weight-bold">Raw Material</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama</th>
                                <th style="width: 120px;">Berat</th>
                            </tr>
                        </thead>
                        <tbody id="list-raw"></tbody>
                    </table>
                </div>

                <h6 class="font-weight-bold">Premix</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama</th>
                                <th style="width: 120px;">Berat</th>
                            </tr>
                        </thead>
                        <tbody id="list-premix"></tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    <script>
        $(document).on('click', '.btn-lihat-spesifikasi', function(e) {
            e.preventDefault();

            let spesifikasiJson = $(this).attr('data-spesifikasi');
            let spesifikasi = {};

            try {
                spesifikasi = JSON.parse(spesifikasiJson);
            } catch (error) {
                console.error('JSON spesifikasi tidak valid:', error);
            }

            let rawHtml = '';
            let premixHtml = '';

            if (Array.isArray(spesifikasi.raw) && spesifikasi.raw.length > 0) {
                spesifikasi.raw.forEach(function(item, index) {
                    rawHtml += `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${item.nama ?? '-'}</td>
                    <td class="text-center">${item.berat ?? '-'}</td>
                </tr>
                    `;
                });
            } else {
                rawHtml = `
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Tidak ada data raw material
                </td>
            </tr>
                `;
            }

            if (Array.isArray(spesifikasi.premix) && spesifikasi.premix.length > 0) {
                spesifikasi.premix.forEach(function(item, index) {
                    premixHtml += `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${item.nama ?? '-'}</td>
                    <td class="text-center">${item.berat ?? '-'}</td>
                </tr>
                    `;
                });
            } else {
                premixHtml = `
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Tidak ada data premix
                </td>
            </tr>
                `;
            }

            $('#list-raw').html(rawHtml);
            $('#list-premix').html(premixHtml);
            $('#modalSpesifikasi').modal('show');
        });
    </script>