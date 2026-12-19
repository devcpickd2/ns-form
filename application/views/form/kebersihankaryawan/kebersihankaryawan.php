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
            <h1 class="h3 mb-2 text-gray-800">Kebersihan Karyawan</h1>
            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                <?php if (can_access('can access recycle')): ?>
                    <a href="<?= base_url('kebersihankaryawan/trash') ?>" class="btn btn-secondary">
                        <i class="fas fa-trash-restore"></i> Recycle Bin
                    </a>
                <?php endif; ?>
                <?php if (can_access('can access add button')): ?>
                    <a href="<?= base_url('kebersihankaryawan/tambah') ?>" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus text-white-50"></i> Tambah
                    </a>
                <?php endif; ?>
                <?php if (can_access('can access import')): ?>
                  <button type="button" class="btn btn-success shadow-sm" data-toggle="modal" data-target="#modalImport">
                    <i class="fas fa-file-import"></i> Import Excel</button>
                <?php endif; ?>    
                <?php if (can_access('can access audit mode')): ?>
                    <a href="<?= base_url('kebersihankaryawan/audit') ?>" class="btn btn-audit" title="Audit Mode">
                        <i class="fas fa-user-shield btn-audit__icon"></i> Audit
                    </a>
                <?php endif; ?>
            </div>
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
<!-- [BARU] pesan sukses approve/verifikasi massal -->
<div id="bulkAlert" class="alert alert-success d-none"></div>
<div class="table-responsive">
    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th class="text-center" rowspan="2">No</th>
                <th rowspan="2" class="text-center">Tanggal</th>
                <th rowspan="2" class="text-center">Nama</th>
                <th rowspan="2" class="text-center">Bagian</th>
                <th colspan="8" class="text-center">Kebersihan</th>
                <th rowspan="2" class="text-center">Tindakan Koreksi</th>
                <th rowspan="2" class="text-center">Dibuat Oleh</th>
                <th rowspan="2" class="text-center">Status</th>
                <?php if (can_access('can access action column')): ?>
                    <th rowspan="2" class="text-center">Aksi</th>
                <?php endif; ?>
            </tr>
            <tr>
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <th><?= $i ?></th>
                <?php endfor; ?>
            </tr>
        </thead>
        <tbody>
            <!-- ada di model datatable row -->
        </tbody>
    </table>
</div>
<?php if (can_access('can access export')): ?>
    <hr>
    <form action="<?= base_url('kebersihankaryawan/cetak') ?>" method="post" class="form-inline mb-4">
        <label class="mr-2">Pilih Tanggal:</label>
        <input type="date" name="tanggal" class="form-control mr-2" required>
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i>
        </button>
    </form>
<?php endif; ?>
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

<!-- [BARU] modal detail pemeriksaan -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pemeriksaan Kebersihan Karyawan</h5>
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

<div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-labelledby="modalImportTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form class="modal-content border-0 shadow-lg" id="formImport" action="<?= base_url('kebersihankaryawan/import-excel') ?>" method="post" enctype="multipart/form-data">
            <?php if (config_item('csrf_protection')): ?>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
            <?php endif; ?>

            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalImportTitle"><i class="fas fa-file-import mr-2"></i>Import Data Kebersihan Karyawan</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between border rounded p-3 mb-3 bg-light">
                    <div class="mr-2">
                        <div class="font-weight-bold text-gray-800">1. Siapkan template</div>
                        <small class="text-muted">Isi data di sheet <b>Data Import</b>, lalu simpan.</small>
                    </div>
                    <a href="<?= base_url('kebersihankaryawan/download-template') ?>" class="btn btn-outline-success btn-sm text-nowrap">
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
                url: '<?= base_url('kebersihankaryawan') ?>',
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

             // [GANTI] dom: kolom filter dibuang, diganti slot .dt-toolbar sebaris dengan "Show entries"
            dom:
            '<"row align-items-center mb-1"<"col-md-12 dt-toolbar">>' +
            '<"row"<"col-sm-12"tr>>' +
            '<"row align-items-center mt-1"<"col-sm-5"i><"col-sm-7"p>>' +
            '<"d-none"l>'
        });

        function loadSummary() {
            $.getJSON('<?= base_url("kebersihankaryawan/summary") ?>', {
                tanggal: $('#filterTanggal').val() || ''
            }, function (s) {
                $('#summary').html(
                    'Disetujui Produksi: <span class="text-success">' + s.approved + '</span> / ' + s.total +
                    ' &nbsp;|&nbsp; Diverifikasi SPV: <span class="text-success">' + s.verified + '</span> / ' + s.total
                );
            });
        }
        table.on('draw', loadSummary);

  // [GANTI] menggantikan $('.dataTables_filter').html(...) yang lama
        // isi: filter tanggal, tombol Approve Semua, tombol Verifikasi Semua
        $('.dt-toolbar').html(`
            <div class="multi-approval-toolbar">
                <?php if (can_access('can access approve button') || can_access('can access verify button')): ?>
                    <div class="multi-approval-title">
                        <i class="fas fa-tasks mr-1"></i> Multi Approval
                    </div>
                <?php endif; ?>
                <div class="multi-approval-controls">
                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                        <label class="mb-0 font-weight-bold">Date</label>
                        <input type="date" id="filterTanggal" class="form-control" style="width:180px;" lang="en-GB">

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
        $('#filterTanggal').on('change', function () {
            table.ajax.reload();
            $('#btnBulkApprove, #btnBulkVerify').prop('disabled', !$(this).val());
        });

        $('#btnResetTanggal').on('click', function () {
            $('#filterTanggal').val('');
            $('#btnBulkApprove, #btnBulkVerify').prop('disabled', true);
            table.ajax.reload();
            loadSummary();
        });

        // [HAPUS] handler lama .btn-revision dan .btn-verified

        // [BARU] handler satu modal untuk 4 mode (menggantikan .btn-revision dan .btn-verified)
        var baseSpv  = '<?= base_url("kebersihankaryawan/status/") ?>';
        var baseProd = '<?= base_url("kebersihankaryawan/approve/") ?>';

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

            $('#maMsg').addClass('d-none').text('');
            $('#maInfo, #maFormSpv, #maFormProd').addClass('d-none');
            $('#maHeader').removeClass('bg-primary bg-success bg-danger').addClass('bg-primary');

            $('#maTitle').text(isApprove ? 'Setujui Semua' : 'Verifikasi Semua');
            $('#maBulk').text((isApprove ? 'Setujui' : 'Verifikasi') + ' semua data tanggal ' + tgl +
                '? Hanya data yang memenuhi syarat yang diproses.').removeClass('d-none');

            $('#maTanggal').val(tgl);
            $('#formAction').attr('action', '<?= base_url("kebersihankaryawan/") ?>' + (isApprove ? 'approve-multi' : 'verifikasi-multi'));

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

                if (res.status) {
                    $('#modalAction').modal('hide');
                    table.ajax.reload(null, false);
                    if (res.message) {
                        $('#bulkAlert').text(res.message).removeClass('d-none');
                        setTimeout(function () { $('#bulkAlert').addClass('d-none'); }, 4000);
                    }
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