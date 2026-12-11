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
                <h1 class="h3 mb-2 text-gray-800"><i class="fas fa-user-shield mr-1"></i>Pemeriksaan Metal Detector</h1>
                <div class="d-flex align-items-center">
                    <a href="<?= base_url('metal') ?>" class="btn btn-secondary btn-sm d-flex align-items-center justify-content-center" style="height: 31px; gap: 6px;" title="Kembali ke Data Operasional">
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
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Pukul</th>
                            <th class="text-center">Nama Produk</th>
                            <th class="text-center">Kode Produksi</th>
                            <th class="text-center">Fe</th>
                            <th class="text-center">Non Fe</th>
                            <th class="text-center">SUS 316</th>
                            <th class="text-center">Dibuat Oleh</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- data SSR -->
                    </tbody>
                </table>
            </div>
            <hr>
            <div class="mb-3">
                <form action="<?= base_url('metal/cetak') ?>" method="post" class="form-inline">
                    <input type="hidden" name="mode" value="audit">
                    <label for="tanggal" class="mr-2 font-weight-bold">
                        Pilih Tanggal:
                    </label>
                    <input type="date" name="tanggal" class="form-control mr-2" required>
                    <button type="submit" class="btn btn-danger mr-2">
                        <i class="fas fa-file-pdf"></i>
                    </button>
                </form>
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
            ordering: false,
            autoWidth: false,
            order: [],

            ajax: {
                url: '<?= base_url('metal/audit') ?>',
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

        $('.dataTables_filter').prepend(
            '<label class="mb-0 mr-2">Date</label>' +
            '<input type="date" id="filterTanggal" class="form-control mr-2" style="width:180px; display:inline-block;">'
        );

        $('#filterTanggal').on('change', function () {
            table.ajax.reload(null, false);
        });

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