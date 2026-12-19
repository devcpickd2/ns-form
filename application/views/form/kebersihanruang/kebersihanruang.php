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
                <h1 class="h3 mb-2 text-gray-800">Kebersihan Ruang Produksi</h1>
                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                    <?php if (can_access('can access recycle')): ?>
                        <a href="<?= base_url('kebersihanruang/trash') ?>" class="btn btn-secondary">
                            <i class="fas fa-trash-restore"></i> Recycle Bin
                        </a>
                    <?php endif; ?>
                    <?php if (can_access('can access add button')): ?>
                        <a href="<?= base_url('kebersihanruang/tambah') ?>" class="btn btn-primary shadow-sm">
                            <i class="fas fa-plus text-white-50"></i> Tambah
                        </a>
                    <?php endif; ?>
                    <?php if (can_access('can access import')): ?>
                      <button type="button" class="btn btn-success shadow-sm" data-toggle="modal" data-target="#modalImport">
                        <i class="fas fa-file-import"></i> Import Excel</button>
                    <?php endif; ?>    
                    <?php if (can_access('can access audit mode')): ?>
                        <a href="<?= base_url('kebersihanruang/audit') ?>" class="btn btn-audit" title="Audit Mode">
                            <i class="fas fa-user-shield btn-audit__icon"></i> Audit
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <div id="bulkAlert" class="alert alert-success d-none"></div>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Tanggal / Shift</th>
                            <th class="text-center">Lokasi</th>
                            <!-- <th class="text-center">Kondisi Ruang</th> -->
                            <th class="text-center">Dibuat Oleh</th>
                            <th class="text-center">Status</th>
                            <?php if (can_access('can access action column')): ?>
                                <th class="text-center">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- data SSR -->
                    </tbody>
                </table>
            </div>
            <?php if (can_access('can access export')): ?>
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
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetailRuang" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header modal-detail-header text-white">
                <h5 class="modal-title" id="modalDetailRuangTitle">Detail Kondisi Ruang</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm detail-ruang-table mb-0">
                        <thead class="modal-detail-header text-white text-center">
                            <tr>
                                <th class="col-no">No</th>
                                <th>Bagian</th>
                                <th>Kondisi</th>
                                <th>Problem</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody id="modalDetailRuangBody"></tbody>
                    </table>
                </div>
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
                <h5 class="modal-title">Detail Pemeriksaan Kebersihan Ruang</h5>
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
    <form class="modal-content border-0 shadow-lg" id="formImport" action="<?= base_url('kebersihanruang/import-excel') ?>" method="post" enctype="multipart/form-data">
      <?php if (config_item('csrf_protection')): ?>
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <?php endif; ?>

    <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalImportTitle"><i class="fas fa-file-import mr-2"></i>Import Data Kebersihan Ruang</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>

    <div class="modal-body p-4">
        <div class="border rounded p-3 mb-3 bg-light">
            <div class="font-weight-bold text-gray-800">1. Pilih lokasi, lalu download template</div>
            <small class="text-muted d-block mb-2">Boleh lebih dari satu. Bagian terisi otomatis sesuai lokasi. Isi sheet <b>Data Import</b>, lalu simpan.</small>
            <div class="border rounded bg-white p-2 mb-2" style="max-height:160px; overflow-y:auto;">
                <div class="custom-control custom-checkbox mb-1">
                    <input type="checkbox" class="custom-control-input" id="lokasiAll">
                    <label class="custom-control-label font-weight-bold" for="lokasiAll">Pilih semua</label>
                </div>
                <?php foreach ($ruang as $i => $r): ?>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input importLokasi" id="lokasi<?= $i ?>" value="<?= html_escape($r->lokasi) ?>">
                        <label class="custom-control-label" for="lokasi<?= $i ?>"><?= html_escape($r->lokasi) ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <a href="#" id="btnTemplate" class="btn btn-outline-success btn-sm disabled text-nowrap">
                <i class="fas fa-download mr-1"></i> Download Template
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
  function updateTemplate() {
    var q = $('.importLokasi:checked').map(function () {
        return 'lokasi[]=' + encodeURIComponent(this.value);
    }).get();
    $('#btnTemplate')
    .toggleClass('disabled', !q.length)
    .attr('href', q.length ? '<?= base_url("kebersihanruang/download-template") ?>?' + q.join('&') : '#');
    $('#lokasiAll').prop('checked', $('.importLokasi:checked').length === $('.importLokasi').length);
}

$('.importLokasi').on('change', updateTemplate);
$('#lokasiAll').on('change', function () {
    $('.importLokasi').prop('checked', this.checked);
    updateTemplate();
});

$('#importLokasi').on('change', function () {
    var v = $(this).val();
    $('#btnTemplate')
    .toggleClass('disabled', !v)
    .attr('href', v ? '<?= base_url("kebersihanruang/download-template") ?>?lokasi=' + encodeURIComponent(v) : '#');
});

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
            ordering: false,
            autoWidth: false,
            order: [],

            ajax: {
                url: '<?= base_url('kebersihanruang') ?>',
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
            '<"row align-items-center mb-1"<"col-md-12 dt-toolbar">>' +
            '<"row"<"col-sm-12"tr>>' +
            '<"row align-items-center mt-1"<"col-sm-5"i><"col-sm-7"p>>' +
            '<"d-none"l>'
        });

        function loadSummary() {
            $.getJSON('<?= base_url("kebersihanruang/summary") ?>', {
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

        // [BARU] handler satu modal untuk 4 mode (menggantikan .btn-revision dan .btn-verified)
        var baseSpv  = '<?= base_url("kebersihanruang/status/") ?>';
        var baseProd = '<?= base_url("kebersihanruang/approve/") ?>';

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
            $('#formAction').attr('action', '<?= base_url("kebersihanruang/") ?>' + (isApprove ? 'approve-multi' : 'verifikasi-multi'));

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