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
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Data Pemeriksaan Pengayakan yang Dihapus</h1>
                <a href="<?= base_url('pengayakan') ?>" class="btn btn-danger shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Nama Barang</th>
                            <th class="text-center">Kode Produksi</th>
                            <th class="text-center">Expired Date</th>
                            <th class="text-center">Dibuat Oleh</th>
                            <th class="text-center">Tgl Dihapus</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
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
            paging: true,
            pageLength: 10,
            ordering: false,
            autoWidth: false,
            order: [],
            ajax: {
                url: '<?= base_url('pengayakan/trash') ?>',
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
                    targets: '_all',
                    orderable: false,
                    className: 'text-center align-middle'
                }
            ],
            dom:
            '<"row"<"col-sm-6"l><"col-sm-6 text-right"f>>' +
            '<"row"<"col-sm-12"tr>>' +
            '<"row"<"col-sm-5"i><"col-sm-7"p>>',

            drawCallback: function () {
                var info = this.api().page.info();
                var params = new URLSearchParams(window.location.search);

                params.set('page', info.page + 1);

                var query = params.toString();
                var newUrl = window.location.pathname + (query ? '?' + query : '');

                window.history.replaceState(null, '', newUrl);
            }
        });

        $('.dataTables_filter').prepend(
            '<label class="mb-0 mr-2">Date</label>' +
            '<input type="date" id="filterTanggal" class="form-control mr-2" style="width:180px; display:inline-block;">'
        );

        $('#filterTanggal').on('change', function () {
            table.ajax.reload(null, false);
        });
    });
</script>