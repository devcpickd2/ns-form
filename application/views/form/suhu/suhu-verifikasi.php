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

	<div class="card shadow mb-4">
		<div class="card-body">
			<div class="d-sm-flex align-items-center justify-content-between mb-4">
				<h1 class="h3 mb-2 text-gray-800">
					Pemeriksaan Suhu Ruang dan Kelembaban Ruang
				</h1>
				<?php if ($this->session->userdata('tipe_user') != 1): ?>
					<a href="<?= base_url('suhu/audit') ?>" class="btn btn-audit btn-sm" title="Audit Mode">
						<i class="fas fa-user-shield btn-audit__icon"></i>
						Audit
					</a>
				<?php endif; ?>
			</div>
			<hr>
			<div class="table-responsive">
				<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" >
					<thead class="thead-light">
						<tr>
							<th class="text-center">No</th>
							<th class="text-center">Tanggal / Shift</th>
							<th class="text-center">Pukul</th>
							<th class="text-center">Lokasi</th>
							<th class="text-center">Suhu (°C) / RH (%)</th>
							<th class="text-center">Last Updated</th>
							<th class="text-center">SPV</th>
							<?php if ($this->session->userdata('tipe_user') != 1): ?>
								<th class="text-center">Action</th>
							<?php endif; ?>
						</tr>
					</thead>
					<tbody>
						<!-- di model format verifikasi -->
					</tbody>
				</table>
			</div>
			<hr>
			<form action="<?= base_url('suhu/cetak') ?>" method="post" target="_blank" class="form-inline mb-2">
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
		</div>
	</div>
</div>
<style>
	th {
		background-color: #f8f9fc;
	}

	ul {
		list-style: disc;
	}
</style>
<script>
	$(document).ready(function () {
		var table = $('#dataTable').DataTable({
			processing: true,
			serverSide: true,
			order: [],
			ajax: {
				url: '<?= base_url('suhu/verifikasi') ?>',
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
					targets: [0, 3, 4, 6],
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
			table.ajax.reload();
		});

		$('#dataTable').on('click', '.btn-revision', function (e) {
			e.preventDefault();
			$('#modalSpvCatatan').text($(this).data('catatan'));
			$('#modalSpv').modal('show');
		});
	});
</script>