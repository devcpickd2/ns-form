<div class="container-fluid">
  <?php if($this->session->flashdata('success_msg')): ?>
    <div class="alert alert-success text-center">
      <i class="fas fa-check"></i>
      <?= $this->session->flashdata('success_msg') ?>
    </div>
  <?php endif; ?>

  <?php if($this->session->flashdata('error_msg')): ?>
    <div class="alert alert-danger text-center">
      <i class="fas fa-times"></i>
      <?= $this->session->flashdata('error_msg') ?>
    </div>
  <?php endif; ?>

  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h1 class="h3 mb-0 text-gray-800">Data Kondisi Kerja Selama Produksi yang Dihapus</h1>
      <a href="<?= base_url('kondisikerja') ?>" class="btn btn-danger shadow-sm">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>

    <div class="card-body">
      <div class="row mb-1">
        <div class="col-md-6">
          <div class="table-responsive">
            <table class="table table-bordered table-sm text-sm">
              <thead class="bg-light text-center">
                <tr>
                  <th colspan="2" class="bg-info text-white">
                    Keterangan Pemeriksaan
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1. Berdebu</td>
                  <td>5. Pertumbuhan Mikroorganisme</td>
                </tr>
                <tr>
                  <td>2. Basah / ada genangan air</td>
                  <td>6. Kontaminasi non halal</td>
                </tr>
                <tr>
                  <td>3. Sisa produksi</td>
                  <td>7. Higiene tidak sesuai GMP</td>
                </tr>
                <tr>
                  <td>4. Noda (karat, cat, tinta)</td>
                  <td>-</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="col-md-6">
          <div class="table-responsive">
            <table class="table table-bordered table-sm text-center">
              <thead class="bg-light">
                <tr>
                  <th colspan="2" class="bg-info text-white">
                    Simbol Keterangan
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>✔️</td>
                  <td class="text-left">Ok, sesuai SSOP</td>
                </tr>
                <tr>
                  <td>❌</td>
                  <td class="text-left">Tidak sesuai SSOP</td>
                </tr>
                <tr>
                  <td>−</td>
                  <td class="text-left">Tidak ada / Tidak digunakan</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%">
          <thead class="thead-light text-center">
            <tr>
              <th class="text-center">No</th>
              <th class="text-center">Tanggal / Shift</th>
              <th class="text-center">Area</th>
              <th class="text-center">Item</th>
              <th class="text-center">Kondisi</th>
              <th class="text-center">Problem</th>
              <th class="text-center">Tindakan</th>
              <th class="text-center">Dibuat Oleh</th>
              <th class="text-center">Tgl Hapus</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <!-- ada di model format datatable row -->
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
        url: '<?= base_url('kondisikerja/trash') ?>',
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
          targets: [0, 2, 3, 4, 5, 6, 7, 8],
          orderable: false
        },
        {
          targets: '_all',
          className: 'align-middle'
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
      table.ajax.reload();
    });

  });
</script>