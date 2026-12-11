<div class="container-fluid">
    <?php if($this->session->flashdata('success_msg')): ?>
        <div class="alert alert-success text-center">
            <i class="fas fa-check"></i> <?= $this->session->flashdata('success_msg') ?>
        </div>
    <?php endif ?>

    <?php if($this->session->flashdata('error_msg')): ?>
        <div class="alert alert-danger text-center">
            <i class="fas fa-times"></i> <?= $this->session->flashdata('error_msg') ?>
        </div>
    <?php endif ?> 

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-2 text-gray-800">Kebersihan Karyawan</h1>
                <!-- button ke mode audit -->
                <?php if ($this->session->userdata('tipe_user') != 1): ?>
                    <a href="<?= base_url('kebersihankaryawan/audit') ?>" class="btn btn-audit btn-sm" title="Audit Mode">
                       <i class="fas fa-user-shield btn-audit__icon"></i>
                        Audit
                   </a>
               <?php endif; ?>
           </div>
           <hr>
           <div class="row mb-1">
            <div class="col-md-6">
              <div class="table-responsive">
                <table class="table table-bordered table-sm text-sm">
                  <thead class="bg-light text-center">
                    <tr>
                        <th colspan="2" class="bg-info text-white">Keterangan Pemeriksaan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1. Seragam</td>
                        <td>5. Perhiasan</td>
                    </tr>
                    <tr>
                        <td>2. Apron</td> 
                        <td>6. Masker</td>
                    </tr>
                    <tr>
                        <td>3. Tangan dan Kuku</td>
                        <td>7. Topi / Hairnet</td>
                    </tr>
                    <tr>
                        <td>4. Kosmetik</td>
                        <td>8. Sepatu Kerja</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-6">
      <div class="table-responsive">
        <table class="table table-bordered table-sm text-sm">
          <thead class="bg-light text-center">
            <tr>
              <th colspan="2" class="bg-info text-white">Simbol Keterangan</th>
          </tr>
      </thead>
      <tbody>
        <tr>
            <td class="text-center">✔️</td>
            <td>Ok</td>
        </tr>
        <tr>
            <td class="text-center">❌</td>
            <td>Tidak Ok</td>
        </tr>
        <tr>
            <td class="text-center">−</td>
            <td>Tidak ada / Tidak digunakan</td>
        </tr>
    </tbody>
</table>
</div>
</div>
</div>

<!-- Data Table -->
<div class="table-responsive">
    <table class="table table-bordered table-hover" id="dataTable" width="100%">
        <thead>
            <tr>
                <th class="text-center" rowspan="2">No</th>
                <th rowspan="2" class="text-center">Tanggal</th>
                <th rowspan="2" class="text-center">Nama</th>
                <th rowspan="2" class="text-center">Bagian</th>
                <th colspan="8" class="text-center">Kebersihan</th>
                <th rowspan="2" class="text-center">Tindakan Koreksi</th>
                <th rowspan="2" class="text-center">Last Updated</th>
                <th rowspan="2" class="text-center">SPV</th>
                <?php if ($this->session->userdata('tipe_user') != 1): ?>
                    <th rowspan="2" class="text-center">Action</th>
                <?php endif; ?>
            </tr>
            <tr>
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <th><?= $i ?></th>
                <?php endfor; ?>
            </tr>
        </thead>
        <tbody>
            <!-- ada di model format verifikasi row -->
        </tbody>
    </table>
</div>
<hr>
<!-- Filter Tanggal Cetak -->
<form action="<?= base_url('kebersihankaryawan/cetak') ?>" method="post" class="form-inline mb-4">
    <label class="mr-2">Pilih Tanggal:</label>
    <input type="date" name="tanggal" class="form-control mr-2" required>
    <button type="submit" class="btn btn-danger">
        <i class="fas fa-file-pdf"></i>
    </button>
</form>
</div>  
</div>
</div>

<script>
    $(document).ready(function () {
        var table = $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '<?= base_url('kebersihankaryawan/verifikasi') ?>',
                type: 'POST',
                data: function (d) {
                    d.tanggal = $('#filterTanggal').val() || '';
                },
                error: function (xhr, error, thrown) {
                    console.log('AJAX ERROR');
                    console.log(xhr.status);
                    console.log(xhr.responseText);
                    console.log(error);
                    console.log(thrown);
                }
            },
            columnDefs: [
                {
                    targets: [0, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14],
                    orderable: false
                },
                {
                    targets: '_all',
                    className: 'text-center align-middle'
                }
            ],
            dom:
            '<"row"<"col-sm-6"l><"col-sm-6 text-right"f>>' +
            '<"row"<"col-sm-12"tr>>' +
            '<"row"<"col-sm-5"i><"col-sm-7"p>>'
        });

        $('.dataTables_filter').html(
            '<label class="mb-0 d-flex align-items-center justify-content-end">' +
            '<span class="mr-2 font-weight-bold">Date</span>' +
            '<input type="date" id="filterTanggal" class="form-control" style="width:180px;">' +
            '</label>'
        );

        $('#filterTanggal').on('change', function () {
            table.ajax.reload();
        });

    });
</script>