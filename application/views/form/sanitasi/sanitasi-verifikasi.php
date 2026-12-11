<div class="container-fluid">
	<?php if($this->session->flashdata('success_msg')): ?>
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			<i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success_msg') ?>
			<button type="button" class="close" data-dismiss="alert">&times;</button>
		</div>
	<?php endif ?>

	<?php if($this->session->flashdata('error_msg')): ?>
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
			<i class="fas fa-times-circle"></i> <?= $this->session->flashdata('error_msg') ?>
			<button type="button" class="close" data-dismiss="alert">&times;</button>
		</div>
	<?php endif ?>

	<div class="card shadow mb-4">
		<div class="card-body">
			<div class="d-sm-flex align-items-center justify-content-between mb-4">
				<h1 class="h3 mb-2 text-gray-800">Pemeriksaan Sanitasi</h1>
				<?php if ($this->session->userdata('tipe_user') != 1): ?>
					<a href="<?= base_url('sanitasi/audit') ?>" class="btn btn-audit btn-sm" title="Audit Mode">
						<i class="fas fa-user-shield btn-audit__icon"></i>
						Audit
					</a>
				<?php endif; ?>
			</div>
			<hr>
			<form action="<?= base_url('sanitasi/cetak') ?>" method="post" id="form_cetak_pdf">
				<div class="table-responsive">
					<table class="table table-bordered" id="dataTable" width="100%">
						<thead class="thead-light">
							<tr>
								<th class="text-center">No</th>
								<th class="text-center">Tanggal / Shift</th>
								<th class="text-center">Pukul</th>
								<th class="text-center">Standar (50 ppm)</th>
								<th class="text-center">Aktual Hand Basin</th>
								<th class="text-center">Keterangan</th>
								<th class="text-center">Last Updated</th>
								<th class="text-center">SPV</th>
								<?php if ($this->session->userdata('tipe_user') != 1): ?>
									<th class="text-center">Aksi</th>
								<?php endif; ?>
							</tr>
						</thead>
						<tbody>
							<!-- ada di controller -->
						</tbody>
					</table>
				</div>
				<hr>
				<div class="mt-4">
					<label class="font-weight-bold">Pilih tanggal:</label>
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

<style>
	.breadcrumb {
		background-color: #2E86C1;
		color: white;
	}
	.breadcrumb .breadcrumb-item.active {
		color: white;
	}
	.table td ul {
		padding-left: 1rem;
	}
	th {
		background-color: #f8f9fc;
	}
</style>
<script>
	$(document).ready(function () {
		// CEK TIPE USER
		// tipe_user = 1 berarti Manager.
		// Nilai ini digunakan untuk menentukan kolom Aksi yang ditampilkan.
		var isManager = <?= $this->session->userdata('tipe_user') == 1 ? 'true' : 'false' ?>;
		// INISIALISASI DATATABLES
		var table = $('#dataTable').DataTable({
			// Menampilkan indikator "Processing..." saat DataTables
			// sedang meminta data ke server.
			processing: true,
			// Data tidak diambil sekaligus dari HTML.
			// DataTables meminta data ke server menggunakan AJAX
			// sesuai halaman, pencarian, sorting, dan jumlah data.
			serverSide: true,
			// Tidak melakukan sorting otomatis saat tabel pertama kali
			// ditampilkan.
			order: [],
			// AJAX
			// DataTables akan mengirim request POST ke method
			// Sanitasi::verifikasi().
			ajax: {
				url: '<?= base_url('sanitasi/verifikasi') ?>',
				type: 'POST',
				// DATA YANG DIKIRIM KE SERVER
				// "d" berisi parameter bawaan DataTables seperti:
				// start
				// length
				// search
				// order
				// draw
				// Di sini kita menambahkan parameter custom "tanggal".
				data: function (d) {
					// Mengambil nilai dari input #filterTanggal.
					// Jika user memilih:
					// 2026-10-02
					// maka yang dikirim:
					// tanggal = 2026-10-02
					// Jika belum memilih tanggal:
					// tanggal = ''
					d.tanggal = $('#filterTanggal').val() || '';
				},
				// MENANGANI ERROR AJAX
				// Dipanggil apabila request ke server gagal.
				error: function (xhr, error, thrown) {
					console.log('AJAX ERROR');
					// HTTP status dari server.
					// Contoh:
					// 200 = berhasil
					// 404 = URL tidak ditemukan
					// 500 = error PHP/server
					console.log(xhr.status);
					// Menampilkan response dari server.
					// Berguna untuk melihat pesan error PHP/CodeIgniter.
					console.log(xhr.responseText);
					console.log(error);
					console.log(thrown);
				}
			},
			// PENGATURAN KOLOM
			columnDefs: [
				// Menentukan kolom mana yang tidak boleh di-sort.
				// Manager:
				// [0, 3, 4]
				// User selain Manager:
				// [0, 3, 4, 8]
				// Kolom:
				// 0 = No
				// 3 = Standar
				// 4 = Aktual Hand Basin
				// 8 = Aksi
				{
					targets: isManager ? [0, 3, 4] : [0, 3, 4, 8],
					orderable: false
				},
				// Semua kolom dibuat rata tengah secara vertikal
				// dan horizontal menggunakan Bootstrap.
				{
					targets: '_all',
					className: 'text-center align-middle'
				}
			],
			// LAYOUT DATATABLES
			// l = jumlah data per halaman
			// f = search/filter
			// t = table
			// r = processing
			// i = informasi jumlah data
			// p = pagination
			dom:
			'<"row"<"col-sm-6"l><"col-sm-6 text-right"f>>' +
			'<"row"<"col-sm-12"tr>>' + '<"row"<"col-sm-5"i><"col-sm-7"p>>'
		});
		// GANTI SEARCH DEFAULT DATATABLES DENGAN FILTER TANGGAL
		// Secara default DataTables menyediakan input pencarian.
		// Kita menggantinya dengan input tanggal.
		$('.dataTables_filter').html(
			'<label class="mb-0 d-flex align-items-center justify-content-end">' +
			'<span class="mr-2 font-weight-bold">Date</span>' +
			'<input type="date" id="filterTanggal" class="form-control" style="width:180px;">' +
			'</label>'
		);
		// EVENT FILTER TANGGAL
		// Event ini dijalankan setiap kali user memilih tanggal.
		$('#filterTanggal').on('change', function () {
			// Meminta DataTables mengambil data ulang dari server.
			// Saat reload:
			// 1. data() dijalankan
			// 2. nilai tanggal dibaca
			// 3. tanggal dikirim melalui POST
			// 4. Controller menerima tanggal
			// 5. datatable_ssr meneruskan tanggal ke Model
			// 6. Model melakukan filter database
			// 7. Data hasil filter dikembalikan ke DataTables
			table.ajax.reload();
		});
	});
</script>