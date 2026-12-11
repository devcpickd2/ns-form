<div class="container-fluid">
    <?php if ($this->session->flashdata('success_msg')): ?>
        <div class="alert alert-success text-center">
            <i class="fas fa-check-circle"></i>
            <?= $this->session->flashdata('success_msg') ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error_msg')): ?>
        <div class="alert alert-danger text-center">
            <i class="fas fa-times-circle"></i>
            <?= $this->session->flashdata('error_msg') ?>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Data Kebersihan Ruang yang Dihapus</h1>
                <a href="<?= base_url('kebersihanruang') ?>" class="btn btn-danger shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Tanggal / Shift</th>
                            <th class="text-center">Lokasi</th>
                            <th class="text-center">Kondisi Ruang</th>
                            <th class="text-center">Dibuat Oleh</th>
                            <th class="text-center">Tgl Hapus</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- data SSR -->
                    </tbody>
                </table>
            </div>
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
            ordering: false,
            autoWidth: false,
            order: [],

            ajax: {
                url: '<?= base_url('kebersihanruang/trash') ?>',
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
                $('<textarea/>')
                .html($(this).attr('data-detail'))
                .text()
            );

            $('#modalDetailRuangTitle').text(
                'Detail Kondisi Ruang - ' + data.lokasi
            );

            var html = '';

            if (data.details && data.details.length > 0) {

                $.each(data.details, function (i, row) {

                   var kodeList = String(row.kondisi || '')
                   .split(',')
                   .map(function (k) { return $.trim(k).toLowerCase(); })
                   .filter(Boolean);

                   var kondisiHtml = '-';
                   if (kodeList.length) {
                    kondisiHtml = kodeList.map(function (k) {
                        var bersih = (k === '0' || k === 'bersih');
                        var teks   = bersih ? 'Bersih' : (data.kondisiMap[k] || k);
                        return '<span class="nilai-pill ' + (bersih ? 'is-ok' : 'is-out') + '" style="white-space:normal;">' +
                        escapeHtml(teks) + '</span>';
                    }).join(' ');
                }

                html +=
                '<tr>' +
                '<td class="text-center">' + (i + 1) + '</td>' +
                '<td>' + escapeHtml(row.bagian || '') + '</td>' +
                '<td>' + kondisiHtml + '</td>' +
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