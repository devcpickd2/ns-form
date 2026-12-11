<div class="container-fluid">
    <?php if($this->session->flashdata('success_msg')): ?>
        <div class="alert alert-success text-center">
            <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success_msg') ?>
        </div>
    <?php endif ?>

    <?php if($this->session->flashdata('error_msg')): ?>
        <div class="alert alert-danger text-center"> 
            <i class="fas fa-times-circle"></i> <?= $this->session->flashdata('error_msg') ?>
        </div>
    <?php endif ?> 

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="y-3 d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Data Pemeriksaan Sanitasi yang Dihapus</h1>
                <a href="<?= base_url('sanitasi') ?>" class="btn btn-danger shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Tanggal / Shift</th>
                            <th class="text-center">Pukul</th>
                            <th class="text-center">Standar (50 ppm)</th>
                            <th class="text-center">Aktual Hand Basin</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center">Dibuat Oleh</th>
                            <th class="text-center">Tgl Hapus</th>
                            <th class="text-center">Action</th>
                        </tr> 
                    </thead> 
                    <tbody>
                        <!-- ada di controller ajax-->
                    </tbody>
                </table>
            </div>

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
                url: '<?= base_url('sanitasi/trash') ?>',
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
                    targets: [0, 3, 4, 7],
                    orderable: false
                },
                {
                    targets: [0, 1, 2, 3, 4, 5, 6, 7],
                    className: 'text-center align-middle'
                }
            ],
            dom:
            '<"row"<"col-sm-6"l><"col-sm-6 text-right"f>>' +
            '<"row"<"col-sm-12"tr>>' +
            '<"row"<"col-sm-5"i><"col-sm-7"p>>'
        });
        // GANTI SEARCH DATATABLES DENGAN FILTER TANGGAL
        $('.dataTables_filter').html(
            '<label class="mb-0 d-flex align-items-center justify-content-end">' +
            '<span class="mr-2 font-weight-bold">Date</span>' +
            '<input type="date" id="filterTanggal" class="form-control" style="width:180px;">' +
            '</label>'
        );
        // FILTER TANGGAL
        $('#filterTanggal').on('change', function () {
            table.ajax.reload();
        });

    });
</script>