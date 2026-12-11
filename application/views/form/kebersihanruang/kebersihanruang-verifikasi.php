<div class="container-fluid">
    <?php if($this->session->flashdata('success_msg')): ?>
        <div class="alert alert-success text-center">
            <i class="fas fa-check"></i>
            <?= $this->session->flashdata('success_msg') ?>
        </div>
    <?php endif ?>

    <?php if($this->session->flashdata('error_msg')): ?>
        <div class="alert alert-danger text-center">
            <i class="fas fa-times"></i>
            <?= $this->session->flashdata('error_msg') ?>
        </div>
    <?php endif ?>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-2 text-gray-800">Kebersihan Ruang Produksi</h1>
                <?php if ($this->session->userdata('tipe_user') != 1): ?>
                    <a href="<?= base_url('kebersihanruang/audit') ?>" class="btn btn-audit btn-sm" title="Audit Mode">
                     <i class="fas fa-user-shield btn-audit__icon"></i>
                     Audit
                 </a>
             <?php endif; ?>
         </div>
         <hr>
         <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Tanggal / Shift</th>
                        <th class="text-center">Lokasi</th>
                        <th class="text-center">Kondisi Ruang</th>
                        <th class="text-center">Last Updated</th>
                        <th class="text-center">SPV</th>
                        <?php if ($this->session->userdata('tipe_user') != 1): ?>
                            <th class="text-center">Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data SSR -->
                </tbody>
            </table>
        </div>

        <hr>

        <form action="<?= base_url('kebersihanruang/cetak') ?>" method="post" id="form_cetak_pdf">
            <div class="mt-2">
                <label class="font-weight-bold">
                    Pilih tanggal:
                </label>

                <div class="form-inline">
                    <input type="date" name="tanggal" class="form-control mr-2" required>

                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i>
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetailRuang" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header modal-detail-header text-white">
                <h5 class="modal-title" id="modalDetailRuangTitle">
                    Detail Kondisi Ruang
                </h5>

                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered table-sm">
                    <thead class="modal-detail-header text-white text-center">
                        <tr>
                            <th width="40">No</th>
                            <th>Bagian</th>
                            <th>Kondisi</th>
                            <th>Problem</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody id="modalDetailRuangBody">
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
                url: '<?= base_url('kebersihanruang/verifikasi') ?>',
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
            table.ajax.reload(null, false);
        });

        $(document).on('click', '.btn-detail-ruang', function () {

            var data = JSON.parse(
                $('<textarea/>').html($(this).attr('data-detail')).text()
            );

            $('#modalDetailRuangTitle').text(
                'Detail Kondisi Ruang - ' + data.lokasi
            );

            var html = '';

            if (data.details.length > 0) {
                $.each(data.details, function (i, row) {

                    var kondisi = $.trim(
                        String(row.kondisi || '')
                    ).toLowerCase();

                    var kondisiText;

                    if (!isNaN(kondisi) && kondisi !== '') {
                        kondisiText = data.kondisiMap[kondisi] || '-';
                    } else {
                        kondisiText = kondisi
                        ? kondisi.charAt(0).toUpperCase() + kondisi.slice(1)
                        : '-';
                    }

                    html +=
                    '<tr>' +
                    '<td class="text-center">' + (i + 1) + '</td>' +
                    '<td>' + escapeHtml(row.bagian || '') + '</td>' +
                    '<td>' + escapeHtml(kondisiText) + '</td>' +
                    '<td>' + escapeHtml(row.problem || '-') + '</td>' +
                    '<td>' + escapeHtml(row.tindakan || '-') + '</td>' +
                    '</tr>';
                });
            } else {
                html =
                '<tr>' +
                '<td colspan="5" class="text-center">' +
                'Tidak ada data detail' +
                '</td>' +
                '</tr>';
            }

            $('#modalDetailRuangBody').html(html);
            $('#modalDetailRuang').modal('show');
        });

        function escapeHtml(text) {
            return $('<div>').text(text).html();
        }

    });
</script>