<div class="container-fluid">
    <?php if($this->session->flashdata('success_msg')): ?>
        <div class="alert alert-success text-center">
            <i class="fas fa-check"></i>
            <?= $this->session->flashdata('success_msg') ?>
        </div>
    <?php endif ?>

    <?php if($this->session->flashdata('error_msg')): ?>
        <div class="alert alert-danger text-center">
            <i class="fas fa-exclamation-triangle"></i>
            <?= $this->session->flashdata('error_msg') ?>
        </div>
    <?php endif ?>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-2 text-gray-800">Verifikasi Proses Produksi</h1>
                <?php if ($this->session->userdata('tipe_user') != 1): ?>
                    <a href="<?= base_url('produksi/audit') ?>" class="btn btn-audit btn-sm" title="Audit Mode">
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
                        <th class="text-center">Date / Shift</th>
                        <th class="text-center">Nama Produk</th>
                        <th class="text-center">Kode Produksi</th>
                        <th class="text-center">Packing Date</th>
                        <th class="text-center">Last Updated</th>
                        <th class="text-center">Status SPV</th>
                        <?php if ($this->session->userdata('tipe_user') != 1): ?>
                            <th class="text-center">Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
        <hr>
        <form action="<?= base_url('produksi/cetak') ?>" method="post" id="form-produk">
            <div class="mt-6">
                <label class="font-weight-bold">Pilih Tanggal & Produk:</label>
                <div class="form-inline">
                    <input type="date" name="tanggal" id="tanggal" class="form-control mr-2" required>
                    <select name="produk_uuid" id="nama_produk" class="form-control mr-2" required>
                        <option value="">Nama Produk</option>
                    </select>
                    <button type="submit" class="btn btn-danger mr-2">
                        <i class="fas fa-file-pdf"></i>
                    </button>
                </div>
            </div>
        </form>

        <!-- FORM EXPORT EXCEL -->
            <!--
            <form action="<?= base_url('produksi/export_excel') ?>" method="post" id="form-excel">
                <input type="hidden" name="tanggal" id="excel_tanggal">
                <input type="hidden" name="nama_produk" id="excel_nama_produk">

                <button type="submit" class="btn btn-info mt-2">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </form>
        -->

    </div>
</div>
</div>

<script>
    $(document).ready(function () {
    // DataTable SSR
        var table = $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            ordering: false,
            autoWidth: false,
            order: [],
            ajax: {
                url: '<?= base_url('produksi/verifikasi') ?>',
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

    // Filter tanggal DataTable
        $('.dataTables_filter').prepend(
            '<label class="mb-0 mr-2">Date</label>' +
            '<input type="date" id="filterTanggal" class="form-control mr-2" style="width:180px; display:inline-block;">'
        );

        $('#filterTanggal').on('change', function () {
            table.ajax.reload(null, false);
        });


    // Ambil nama produk berdasarkan tanggal
        $('#tanggal').on('change', function () {
            var tanggal = $(this).val();

            $('#nama_produk')
            .empty()
            .append('<option value="">-- Pilih Nama Produk --</option>');

            if (!tanggal) {
                return;
            }

            $.ajax({
                url: "<?= base_url('produksi/get_nama_produk_by_tanggal') ?>",
                method: "POST",
                data: {
                    tanggal: tanggal
                },
                dataType: "json",

                success: function (data) {
                    if (data.length > 0) {
                        $.each(data, function (i, item) {
                            $('#nama_produk').append(
                                '<option value="' + item.uuid + '">' +
                                item.nama_produk +
                                '</option>'
                            );
                        });
                    } else {
                        $('#nama_produk').append(
                            '<option value="">Tidak ada produk</option>'
                        );
                    }
                },

                error: function (xhr) {
                    console.log('AJAX PRODUK ERROR');
                    console.log(xhr.status);
                    console.log(xhr.responseText);

                    alert('Gagal mengambil data produk');
                }
            });
        });

    // Form Excel
        $('#form-excel').on('submit', function (e) {
            var tanggal = $('#tanggal').val();
            var namaProduk = $('#nama_produk').val();
            if (!tanggal || !namaProduk) {
                alert('Tanggal dan Nama Produk harus diisi terlebih dahulu.');
                e.preventDefault();
                return false;
            }
            $('#excel_tanggal').val(tanggal);
            $('#excel_nama_produk').val(namaProduk);
        });

    });
</script>

<style>
    th {
        background-color: #f8f9fc;
    }
</style>