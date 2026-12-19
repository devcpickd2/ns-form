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
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                <h1 class="h3 mb-2 text-gray-800">Pemeriksaan Suhu Ruang dan Kelembaban Ruang</h1>
                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                    <?php if (can_access('can access recycle')): ?>
                        <a href="<?= base_url('suhu/trash') ?>" class="btn btn-secondary"> 
                            <i class="fas fa-trash-restore"></i> Recycle Bin
                        </a>
                    <?php endif; ?>
                    <?php if (can_access('can access add button')): ?>
                        <a href="<?= base_url('suhu/tambah') ?>" class="btn btn-primary shadow-sm">
                            <i class="fas fa-plus text-white-50"></i> Tambah
                        </a>
                    <?php endif; ?> 
                    <?php if (can_access('can access import')): ?>
                        <button type="button" class="btn btn-success shadow-sm" data-toggle="modal" data-target="#modalImport">
                            <i class="fas fa-file-import"></i> Import Excel
                        </button>
                    <?php endif; ?>                    
                    <?php if (can_access('can access audit mode')): ?>
                        <a href="<?= base_url('suhu/audit') ?>" class="btn btn-audit" title="Audit Mode">
                            <i class="fas fa-user-shield btn-audit__icon"></i> Audit
                        </a> 
                    <?php endif; ?>
                </div>
            </div>
            <hr>

            <!-- [BARU] pesan sukses approve/verifikasi massal -->
            <div id="bulkAlert" class="alert alert-success d-none"
            style="position:fixed; top:20px; left:50%; transform:translateX(-50%); z-index:2000; min-width:300px; text-align:center; box-shadow:0 4px 12px rgba(0,0,0,.2);"></div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr class="text-center">
                            <th class="text-center">No</th>
                            <th class="text-center">Tanggal / Shift</th>
                            <th class="text-center">Pukul</th>
                            <th class="text-center">Lokasi</th>
                            <th class="text-center">Suhu (°C) / RH (%)</th>
                            <th class="text-center">Dibuat Oleh</th>
                            <th class="text-center">Status</th>
                            <?php if (can_access('can access action column')): ?>
                                <th class="text-center">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- ada di model datatable row -->
                    </tbody>
                </table>
            </div>
            <?php if (can_access('can access export')): ?>
                <hr>
                <form action="<?= base_url('suhu/cetak') ?>" method="post" target="_blank" class="form-inline mb-2">
                    <?php if (config_item('csrf_protection')): ?>
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <?php endif; ?>
                    <div class="form-group mr-3">
                        <label for="tanggal" class="mr-2 font-weight-bold">
                            Pilih Tanggal:
                        </label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                    </div>
                    <br>
                    <button type="submit" class="btn btn-danger mr-1">
                        <i class="fas fa-file-pdf"></i>
                    </button>
                    <button type="submit" formaction="<?= base_url('suhu/export-excel') ?>" class="btn btn-success">
                        <i class="fas fa-file-excel"></i>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- [BARU] modal detail pemeriksaan -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pemeriksaan Suhu Ruang dan Kelembaban Ruang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="detailBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- [HAPUS] modal lama "MODAL SPV REVISION" (modalSpv) dan "MODAL SPV VERIFIED" (modalVerified) -->
<!-- [BARU] satu modal untuk: detail SPV, detail Produksi, form verifikasi SPV, form approve Produksi, dan bulk -->
<div class="modal fade" id="modalAction" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="formAction" method="post">
                <!-- dipakai untuk bulk (tanggal + shift) -->
                <input type="hidden" name="tanggal" id="maTanggal">
                <input type="hidden" name="shift" id="maShift">
                <?php if (config_item('csrf_protection')): ?>
                    <input type="hidden" id="maCsrf" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>

                <div class="modal-header text-white" id="maHeader">
                    <h5 class="modal-title" id="maTitle"></h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p id="maBulk" class="d-none mb-0"></p>
                    <div class="alert alert-danger d-none" id="maMsg"></div>

                    <!-- mode detail -->
                    <table class="table table-bordered mb-0 d-none" id="maInfo">
                        <tr><th style="width:40%">Status</th><td id="maStatus"></td></tr>
                        <tr><th>Nama</th><td id="maNama"></td></tr>
                        <tr><th>Tanggal</th><td id="maTgl"></td></tr>
                        <tr id="maCatatanRow"><th>Catatan</th><td id="maCatatan"></td></tr>
                    </table>

                    <!-- mode form SPV -->
                    <div id="maFormSpv" class="d-none">
                        <div class="form-group">
                            <label class="font-weight-bold">Status</label>
                            <select class="form-control" name="status_spv" id="maStatusSpv">
                                <option value="1">Verified</option>
                                <option value="2">Revision</option>
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Catatan Revisi</label>
                            <textarea class="form-control" name="catatan_spv" id="maCatatanSpv"></textarea>
                        </div>
                    </div>

                    <!-- mode form produksi -->
                    <p id="maFormProd" class="d-none mb-0">
                        Approve data pemeriksaan ini? Setelah di-approve tidak dapat diubah lagi.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" id="maSubmit"><i class="fa fa-save"></i> Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" id="maClose">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-labelledby="modalImportTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form class="modal-content border-0 shadow-lg" id="formImport" action="<?= base_url('suhu/import-excel') ?>" method="post" enctype="multipart/form-data">
            <?php if (config_item('csrf_protection')): ?>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <?php endif; ?>

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalImportTitle"><i class="fas fa-file-import mr-2"></i>Import Data Suhu</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between border rounded p-3 mb-3 bg-light">
                    <div class="mr-2">
                        <div class="font-weight-bold text-gray-800">1. Siapkan template</div>
                        <small class="text-muted">Isi data di sheet <b>Data Import</b>, lalu simpan.</small>
                    </div>
                    <a href="<?= base_url('suhu/download-template') ?>" class="btn btn-outline-success btn-sm text-nowrap">
                        <i class="fas fa-download mr-1"></i> Template
                    </a>
                </div>

                <div class="font-weight-bold text-gray-800 mb-2">2. Upload file</div>
                <div class="import-drop" id="importDrop">
                    <input type="file" name="file" id="importFile" accept=".xlsx,.xls" required>
                    <i class="fas fa-cloud-upload-alt fa-2x text-success mb-2" id="importIcon"></i>
                    <div class="font-weight-bold text-gray-800 text-break" id="importName">Klik atau tarik file ke sini</div>
                    <small class="text-muted" id="importInfo">Format .xlsx / .xls, maksimal 10MB</small>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success px-4" id="importSubmit" disabled>
                    <i class="fas fa-upload mr-1"></i> Import
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    $(function () {
        var $drop = $('#importDrop'), $btn = $('#importSubmit');

        function resetImport() {
            $('#formImport')[0].reset();
            $drop.removeClass('has-file is-active');
            $('#importIcon').attr('class', 'fas fa-cloud-upload-alt fa-2x text-success mb-2');
            $('#importName').text('Klik atau tarik file ke sini');
            $('#importInfo').attr('class', 'text-muted').text('Format .xlsx / .xls, maksimal 10MB');
            $btn.prop('disabled', true).html('<i class="fas fa-upload mr-1"></i> Import');
        }

        $('#importFile').on('change', function () {
            var f = this.files[0];
            if (!f) return resetImport();

            var error = !/\.xlsx?$/i.test(f.name) ? 'File harus .xlsx atau .xls'
            : f.size > 10 * 1024 * 1024 ? 'Ukuran file lebih dari 10MB' : '';
            if (error) {
                resetImport();
                $('#importInfo').attr('class', 'text-danger').text(error);
                return;
            }

            $drop.addClass('has-file').removeClass('is-active');
            $('#importIcon').attr('class', 'fas fa-file-excel fa-2x text-success mb-2');
            $('#importName').text(f.name);
            $('#importInfo').attr('class', 'text-muted').text((f.size / 1024).toFixed(1) + ' KB · klik untuk ganti file');
            $btn.prop('disabled', false);
        }).on('dragenter', function () { $drop.addClass('is-active'); })
        .on('dragleave drop', function () { $drop.removeClass('is-active'); });

        // cegah klik dobel (data bisa masuk dua kali)
        $('#formImport').on('submit', function () {
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');
        });

        $('#modalImport').on('hidden.bs.modal', resetImport);
    });
</script>

<script>
    $(document).ready(function () {
        var table = $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '<?= base_url("suhu") ?>',
                type: 'POST',
                data: function (d) {
                    d.tanggal = $('#filterTanggal').val() || '';
                    d.shift   = $('#filterShift').val() || '';   // [TAMBAH] kirim filter shift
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
                { targets: [0, 3, 4, 6], orderable: false },
                { targets: [0, 1, 2, 5, 6], className: 'text-center align-middle' }
            ],
            // [GANTI] dom: kolom filter dibuang, diganti slot .dt-toolbar sebaris dengan "Show entries"
            dom:
            '<"row align-items-center mb-1"<"col-md-12 dt-toolbar">>' +
            '<"row"<"col-sm-12"tr>>' +
            '<"row align-items-center mt-1"<"col-sm-5"i><"col-sm-7"p>>' +
            '<"d-none"l>'
        });
        
        function loadSummary() {
            $.getJSON('<?= base_url("suhu/summary") ?>', {
                tanggal: $('#filterTanggal').val() || '',
                shift: $('#filterShift').val() || ''
            }, function (s) {
                $('#summary').html(
                    'Disetujui Produksi: <span class="text-success">' + s.approved + '</span> / ' + s.total +
                    ' &nbsp;|&nbsp; Diverifikasi SPV: <span class="text-success">' + s.verified + '</span> / ' + s.total
                );
            });
        }
        table.on('draw', loadSummary);
        // [GANTI] menggantikan $('.dataTables_filter').html(...) yang lama
        // isi: filter tanggal + shift, tombol Approve Semua, tombol Verifikasi Semua
        $('.dt-toolbar').addClass('d-flex align-items-center flex-wrap').css('gap', '8px').html(`
            <div class="multi-approval-toolbar">
                <?php if (can_access('can access approve button') || can_access('can access verify button')): ?>
                    <div class="multi-approval-title">
                        <i class="fas fa-tasks mr-1"></i> Multi Approval
                    </div>
                <?php endif; ?>
             <div class="multi-approval-controls">
                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                    <label class="mb-0 font-weight-bold">Date</label>
                    <input type="date" id="filterTanggal" class="form-control" style="width:180px;">

                    <label class="mb-0 font-weight-bold ml-2">Shift</label>
                    <select id="filterShift" class="form-control" style="width:120px;">
                        <option value="">Semua</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                    </select>

                    <?php if (can_access('can access approve button')): ?>
                        <button type="button" class="btn btn-success ml-2" id="btnBulkApprove" disabled>
                            <i class="fas fa-check"></i> Setujui Semua
                        </button>
                    <?php endif; ?>

                    <?php if (can_access('can access verify button')): ?>
                        <button type="button" class="btn btn-success" id="btnBulkVerify" disabled>
                            <i class="fas fa-check-double"></i> Verifikasi Semua
                        </button>
                    <?php endif; ?>

                     <button type="button" class="btn btn-secondary" id="btnResetTanggal">
                         <i class="fas fa-sync-alt"></i> Reset
                     </button>
                </div>
             </div>
                <div class="d-flex align-items-center justify-content-between flex-wrap mt-1" style="gap: 12px;">
                    <div id="summary" class="multi-approval-summary"></div>
                    <div id="summaryLength"></div>
                </div>
            </div>
                `);

        $('#summaryLength').append($('#dataTable_length'));

        // [GANTI] handler filter: sekarang ikut shift, dan mengaktifkan tombol bulk
        $('#filterTanggal, #filterShift').on('change', function () {
            table.ajax.reload();
            var ok = $('#filterTanggal').val() && $('#filterShift').val();
            $('#btnBulkApprove, #btnBulkVerify').prop('disabled', !ok);
        });

        $('#btnResetTanggal').on('click', function () {
            $('#filterTanggal, #filterShift').val('');
            $('#btnBulkApprove, #btnBulkVerify').prop('disabled', true);
            table.ajax.reload();
            loadSummary();
        });
        // [HAPUS] handler lama .btn-revision dan .btn-verified

        // [BARU] handler satu modal untuk 4 mode (menggantikan .btn-revision dan .btn-verified)
        var baseSpv  = '<?= base_url("suhu/status/") ?>';
        var baseProd = '<?= base_url("suhu/approve/") ?>';

        $(document).on('click', '.btn-modal', function (e) {
            e.preventDefault();
            var d      = $(this).data();
            var isForm = d.type.indexOf('form_') === 0;

            // reset
            $('#maMsg').addClass('d-none').text('');
            $('#maInfo, #maFormSpv, #maFormProd, #maBulk').addClass('d-none');
            $('#maHeader').removeClass('bg-primary bg-success bg-danger');
            $('#maStatusSpv').val('1');
            $('#maCatatanSpv').val('');

            if (d.type === 'detail_spv') {
                var rev = d.status === 'Revisi';
                $('#maTitle').text('Detail Supervisor (' + d.status + ')');
                $('#maHeader').addClass(rev ? 'bg-danger' : 'bg-success');
                $('#maStatus').html('<b class="' + (rev ? 'text-danger' : 'text-success') + '">' + d.status + '</b>');
                $('#maNama').text(d.nama || '-');
                $('#maTgl').text(d.tgl || '-');
                $('#maCatatan').text(d.catatan || 'Tidak ada');
                $('#maCatatanRow').toggle(rev);
                $('#maInfo').removeClass('d-none');
            } else if (d.type === 'detail_produksi') {
                $('#maTitle').text('Detail Produksi (Disetujui)');
                $('#maHeader').addClass('bg-success');
                $('#maStatus').html('<b class="text-success">Disetujui</b>');
                $('#maNama').text(d.nama || '-');
                $('#maTgl').text(d.tgl || '-');
                $('#maCatatanRow').hide();
                $('#maInfo').removeClass('d-none');
            } else if (d.type === 'form_spv') {
                $('#maTitle').text('Verifikasi Supervisor');
                $('#maHeader').addClass('bg-primary');
                $('#maFormSpv').removeClass('d-none');
                $('#formAction').attr('action', baseSpv + d.uuid);
            } else {
                $('#maTitle').text('Setujui Produksi');
                $('#maHeader').addClass('bg-primary');
                $('#maFormProd').removeClass('d-none');
                $('#formAction').attr('action', baseProd + d.uuid);
            }

            $('#maSubmit').toggle(isForm);
            $('#maClose').text(isForm ? 'Batal' : 'Tutup');
            $('#modalAction').modal('show');
        });

        // [BARU] tombol Approve Semua / Verifikasi Semua
        $(document).on('click', '#btnBulkApprove, #btnBulkVerify', function () {
            var isApprove = this.id === 'btnBulkApprove';
            var tgl = $('#filterTanggal').val();
            var shf = $('#filterShift').val();

            $('#maMsg').addClass('d-none').text('');
            $('#maInfo, #maFormSpv, #maFormProd').addClass('d-none');
            $('#maHeader').removeClass('bg-primary bg-success bg-danger').addClass('bg-primary');

            $('#maTitle').text(isApprove ? 'Setujui Semua' : 'Verifikasi Semua');
            $('#maBulk').text((isApprove ? 'Setujui' : 'Verifikasi') + ' semua data tanggal ' + tgl +
                ' shift ' + shf + '? Hanya data yang memenuhi syarat yang diproses.').removeClass('d-none');

            $('#maTanggal').val(tgl);
            $('#maShift').val(shf);
            $('#formAction').attr('action', '<?= base_url("suhu/") ?>' + (isApprove ? 'approve-multi' : 'verifikasi-multi'));

            $('#maSubmit').show();
            $('#maClose').text('Batal');
            $('#modalAction').modal('show');
        });

        // [BARU] submit via AJAX (satuan dan bulk), tabel reload tanpa pindah halaman
        $('#formAction').on('submit', function (e) {
            e.preventDefault();
            var $f = $(this);
            if (!$f.attr('action')) return;

            $.post($f.attr('action'), $f.serialize(), function (res) {
                if (res.csrf) $('#maCsrf').val(res.csrf);

                // alert diverifikasi
                if (res.status) {
                    var url    = $f.attr('action');
                    var isSpv  = url.indexOf('/status') !== -1;
                    var isRev  = isSpv && $('#maStatusSpv').val() === '2';
                    var pesan  = 'Berhasil disimpan.';

                    if (url.indexOf('/approve') !== -1) pesan = 'Berhasil Disetujui.';
                    else if (isSpv) pesan = isRev ? 'Berhasil dikirim untuk revisi.' : 'Berhasil Diverifikasi.';

                    $('#modalAction').modal('hide');
                    table.ajax.reload(null, false);
                    $('#bulkAlert')
                    .text(res.message || pesan)
                    .toggleClass('alert-success', !isRev)
                    .toggleClass('alert-warning', isRev)
                    .removeClass('d-none');
                    setTimeout(function () { $('#bulkAlert').addClass('d-none'); }, 4000);
                } else {
                    $('#maMsg').text(res.message).removeClass('d-none');
                }

            }, 'json').fail(function (xhr) {
                console.log(xhr.status, xhr.responseText);
                $('#maMsg').text('Error ' + xhr.status + ': ' + $('<div>').html(xhr.responseText).text().substring(0, 200))
                .removeClass('d-none');
            });
        });

        // [BARU] detail tampil di pop up, tidak pindah halaman
        $(document).on('click', '.btn-detail', function (e) {
            e.preventDefault();
            var url = $(this).attr('href');

            $('#detailBody').html('<div class="text-center py-4">Memuat...</div>');
            $('#modalDetail').modal('show');

            $('#detailBody').load(url + ' #detailContent', function (res, status) {
                if (status === 'error') {
                    $('#detailBody').html('<div class="alert alert-danger mb-0">Gagal memuat detail.</div>');
                }
            });
        });
    });
</script>