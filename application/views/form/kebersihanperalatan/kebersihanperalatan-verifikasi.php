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
                <h1 class="h3 mb-2 text-gray-800">Kebersihan Peralatan</h1>
                <?php if ($this->session->userdata('tipe_user') != 1): ?>
                    <a href="<?= base_url('kebersihanperalatan/audit') ?>" class="btn btn-audit btn-sm" title="Audit Mode">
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
                        <th class="text-center">Last Updated</th>
                        <th class="text-center">SPV</th>
                        <?php if ($this->session->userdata('tipe_user') != 1): ?>
                            <th class="text-center">Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <!-- ada di model format verifikasi row -->
                </tbody>
            </table>
        </div>
        <hr>
        <div class="form-group">
            <form action="<?= base_url('kebersihanperalatan/cetak') ?>" method="post" class="form-inline">
                <label for="tanggal" class="mr-2 font-weight-bold">Pilih Tanggal:</label>
                <input type="date" name="tanggal" class="form-control mr-2" required>

                <label for="shift" class="mr-2 font-weight-bold">Shift:</label>
                <select name="shift" class="form-control mr-2" required>
                    <option value=""> Pilih Shift </option>
                    <option value="1">Shift 1</option>
                    <option value="2">Shift 2</option>
                    <option value="3">Shift 3</option>
                </select>

                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i>
                </button>
            </form>
        </div>
    </div>
</div>
</div>
<style> 
    th {
        background-color: #f8f9fc;
    }
</style>
<script>
    $(document).ready(function () {

        var table = $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            order: [],

            ajax: {
                url: '<?= base_url('kebersihanperalatan/verifikasi') ?>',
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

    });
</script>