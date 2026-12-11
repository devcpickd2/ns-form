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
				<h1 class="h3 mb-2 text-gray-800"><i class="fas fa-user-shield mr-1"></i>Pemeriksaan Sanitasi</h1>
				<div class="d-flex align-items-center">
					<a href="<?= base_url('sanitasi') ?>" class="btn btn-secondary btn-sm d-flex align-items-center justify-content-center" style="height: 31px; gap: 6px;" title="Kembali ke Data Operasional">
						<i class="fas fa-arrow-left"></i>
						<span>Data Operasional</span>
					</a>
				</div>
			</div>
			<hr>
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
							<th class="text-center">Dibuat Oleh</th>
							<th class="text-center">Status</th>
							<th class="text-center">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<!-- ada di controller -->
					</tbody>
				</table>
			</div>
			<hr>
			<form action="<?= base_url('sanitasi/cetak') ?>" method="post" id="form_cetak_pdf">
				<div class="mt-4">
					<input type="hidden" name="mode" value="audit">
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
				url: '<?= base_url('sanitasi/audit') ?>',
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
					targets: isManager ? [0, 3, 4] : [0, 3, 4, 7],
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
			table.ajax.reload();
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