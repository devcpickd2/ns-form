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

    <div class="audit-banner-container container-fluid px-0">
        <div class="audit-info-banner" role="note" aria-label="Informasi mode audit">
            <div class="audit-info-banner__main">
                <div class="audit-info-banner__icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="audit-info-banner__content">
                    <h4 class="audit-info-banner__title">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        MODE DATA AUDIT
                    </h4>
                    <p class="audit-info-banner__text">
                        Anda sedang mengedit <strong>salinan data audit</strong> untuk keperluan <strong>Audit QC System</strong>. Perubahan hanya berlaku pada salinan audit dan tidak memengaruhi data operasional utama.
                    </p>
                    <div class="audit-info-banner__chips">
                        <span class="audit-info-banner__chip">
                            <i class="fas fa-shield-alt"></i>
                            Data operasional aman
                        </span>
                        <span class="audit-info-banner__chip">
                            <i class="fas fa-history"></i>
                            Perubahan tercatat
                        </span>
                    </div>
                </div>
            </div>
            <div class="audit-info-banner__status">
                <span class="audit-info-banner__badge">
                    <i class="fas fa-check-double"></i>
                    AUDIT PERSISTENCE ACTIVE
                </span>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-2 text-gray-800"><i class="fas fa-user-shield mr-1"></i>Kebersihan Ruang Produksi</h1>
                <div class="d-flex align-items-center">
                    <a href="<?= base_url('kebersihanruang') ?>" class="btn btn-secondary btn-sm d-flex align-items-center justify-content-center" style="height: 31px; gap: 6px;" title="Kembali ke Data Operasional">
                        <i class="fas fa-arrow-left"></i>
                        <span>Data Operasional</span>
                    </a>
                </div>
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
                            <th class="text-center">Dibuat Oleh</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data SSR -->
                    </tbody>
                </table>
            </div>
            <hr>
            <form action="<?= base_url('kebersihanruang/cetak') ?>" method="post" id="form_cetak_pdf">
                <input type="hidden" name="mode" value="audit">
                <div class="mt-4">
                    <label class="font-weight-bold">Pilih tanggal: </label>
                    <div class="form-inline">
                        <input type="date" name="tanggal" class="form-control mr-2" required>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i>
                        </button>
                    </div>
                </div>
            </form>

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
        </div>
    </div>
</div>
<!-- MODAL DETAIL STATUS -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header text-white" id="mdHeader">
                <h5 class="modal-title" id="mdTitle"></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered mb-0">
                    <tr><th style="width:40%">Status</th><td id="mdStatus"></td></tr>
                    <tr><th>Nama</th><td id="mdNama"></td></tr>
                    <tr><th>Tanggal</th><td id="mdTgl"></td></tr>
                    <tr id="mdCatatanRow"><th>Catatan</th><td id="mdCatatan"></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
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
                url: '<?= base_url('kebersihanruang/audit') ?>',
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

        $(document).on('click', '.btn-modal', function (e) {
            e.preventDefault();
            var d = $(this).data();

            $('#mdHeader').removeClass('bg-success bg-danger');

            if (d.type === 'detail_spv') {
                var rev = d.status === 'Revisi';
                $('#mdTitle').text('Detail Supervisor (' + d.status + ')');
                $('#mdHeader').addClass(rev ? 'bg-danger' : 'bg-success');
                $('#mdStatus').html('<b class="' + (rev ? 'text-danger' : 'text-success') + '">' + d.status + '</b>');
                $('#mdCatatan').text(d.catatan || 'Tidak ada');
                $('#mdCatatanRow').toggle(rev);
            } else {
                $('#mdTitle').text('Detail Produksi (Disetujui)');
                $('#mdHeader').addClass('bg-success');
                $('#mdStatus').html('<b class="text-success">Disetujui</b>');
                $('#mdCatatanRow').hide();
            }

            $('#mdNama').text(d.nama || '-');
            $('#mdTgl').text(d.tgl || '-');
            $('#modalDetail').modal('show');
        });

    });
</script>