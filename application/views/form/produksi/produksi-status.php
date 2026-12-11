<?php
// Persiapan data
$rawmat = $produksi->raw_mat;
if (is_string($rawmat)) $rawmat = json_decode($rawmat) ?: [];
elseif (!is_array($rawmat)) $rawmat = [];

$premix = $produksi->premix;
if (is_string($premix)) $premix = json_decode($premix) ?: [];
elseif (!is_array($premix)) $premix = [];

// Durasi mixing (menit)
$durasi = '-';
if (!empty($produksi->waktu_mulai_mixing) && !empty($produksi->waktu_selesai_mixing)) {
  $selisih = (strtotime($produksi->waktu_selesai_mixing) - strtotime($produksi->waktu_mulai_mixing)) / 60;
  if ($selisih >= 0) $durasi = round($selisih) . ' menit';
}

// Status produksi
$statusMap = [
  1 => ['Checked', 'success'],
  2 => ['Re-Check', 'warning'],
];
[$statusLabel, $statusClass] = $statusMap[$produksi->status_produksi] ?? ['Created', 'secondary'];

// Helper badge sensori
if (!function_exists('sens_badge')) {
  function sens_badge($val) {
    if ($val === 'oke') return '<span class="badge badge-pill badge-success"><i class="fas fa-check mr-1"></i>Oke</span>';
    if ($val === 'tidak') return '<span class="badge badge-pill badge-danger"><i class="fas fa-times mr-1"></i>Tidak</span>';
    return '<span class="text-muted">-</span>';
  }
}
?>

<div class="container-fluid">
  <!-- Page Heading -->
  <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">
    Detail Verifikasi Proses Produksi
  </h1>

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a class="text-white" href="<?= base_url('produksi'); ?>">
          <i class="fas fa-arrow-left"></i> Daftar Verifikasi Proses Produksi
        </a>
      </li>
    </ol>
  </nav>

  <!-- Info Umum -->
  <div class="card shadow border-0 mb-4">
    <div class="card-body">
      <div class="row summary">
        <div class="col-6 col-md-3 mb-3 mb-md-0">
          <div class="summary-label"><i class="far fa-calendar-alt mr-1"></i> Tanggal</div>
          <div class="summary-value"><?= date('d-m-Y', strtotime($produksi->date)) ?></div>
        </div>
        <div class="col-6 col-md-3 mb-3 mb-md-0">
          <div class="summary-label"><i class="far fa-clock mr-1"></i> Shift</div>
          <div class="summary-value"><?= html_escape($produksi->shift) ?></div>
        </div>
        <div class="col-6 col-md-3">
          <div class="summary-label"><i class="fas fa-box mr-1"></i> Nama Produk</div>
          <div class="summary-value"><?= html_escape($produksi->nama_produk_asli ?? $produksi->nama_produk) ?></div>
        </div>
        <div class="col-6 col-md-3">
          <div class="summary-label"><i class="fas fa-barcode mr-1"></i> Kode Produksi</div>
          <div class="summary-value"><?= html_escape($produksi->kode_produksi) ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Raw Material -->
  <div class="card shadow border-0 mb-4">
    <div class="card-header section-header">
      <i class="fas fa-cubes mr-2"></i> Raw Material
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover text-center mb-0">
          <thead class="thead-light">
            <tr><th>Nama Bahan</th><th>Kode Bahan</th><th>Berat</th><th>Sensori</th></tr>
          </thead>
          <tbody>
            <?php if (empty($rawmat)): ?>
              <tr><td colspan="4" class="text-muted">Tidak ada data</td></tr>
            <?php else: foreach ($rawmat as $r): ?>
              <tr>
                <td class="text-left"><?= html_escape($r->nama ?? '-') ?></td>
                <td><?= html_escape($r->kode ?? '-') ?></td>
                <td><?= html_escape($r->berat ?? '-') ?></td>
                <td><?= sens_badge($r->sens ?? null) ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Premix -->
  <div class="card shadow border-0 mb-4">
    <div class="card-header section-header">
      <i class="fas fa-flask mr-2"></i> Premix
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover text-center mb-0">
          <thead class="thead-light">
            <tr><th>Nama Premix</th><th>Kode Premix</th><th>Berat</th><th>Sensori</th></tr>
          </thead>
          <tbody>
            <?php if (empty($premix)): ?>
              <tr><td colspan="4" class="text-muted">Tidak ada data</td></tr>
            <?php else: foreach ($premix as $p): ?>
              <tr>
                <td class="text-left"><?= html_escape($p->nama ?? '-') ?></td>
                <td><?= html_escape($p->kode ?? '-') ?></td>
                <td><?= html_escape($p->berat ?? '-') ?></td>
                <td><?= sens_badge($p->sens ?? null) ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Hasil Mixing & Sensori -->
  <div class="row">
    <div class="col-lg-6 mb-4">
      <div class="card shadow border-0 h-100">
        <div class="card-header section-header">
          <i class="fas fa-blender mr-2"></i> Hasil Mixing
        </div>
        <div class="card-body">
          <table class="table detail-table mb-0">
            <tr><th width="45%">Hasil Mixing</th><td><?= html_escape($produksi->hasil_mixing) ?></td></tr>
            <tr><th>Waktu Mixing Premix</th><td><?= $durasi ?></td></tr>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-6 mb-4">
      <div class="card shadow border-0 h-100">
        <div class="card-header section-header">
          <i class="fas fa-tasks mr-2"></i> Sensori
        </div>
        <div class="card-body">
          <table class="table detail-table mb-0">
            <tr><th width="45%">Rasa</th><td><?= sens_badge($produksi->sens_rasa) ?></td></tr>
            <tr><th>Aroma</th><td><?= sens_badge($produksi->sens_aroma) ?></td></tr>
            <tr><th>Warna</th><td><?= sens_badge($produksi->sens_warna) ?></td></tr>
            <tr><th>Tekstur</th><td><?= sens_badge($produksi->sens_tekstur) ?></td></tr>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Informasi Packing -->
  <div class="card shadow border-0 mb-4">
    <div class="card-header section-header">
      <i class="fas fa-box-open mr-2"></i> Informasi Packing
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table detail-table mb-0">
          <tr>
            <th width="30%">Tanggal Packing</th>
            <td><?= !empty($produksi->date_packing) && $produksi->date_packing != '0000-00-00' ? date('d-m-Y', strtotime($produksi->date_packing)) : '-' ?></td>
          </tr>
          <tr>
            <th>Shift Packing</th>
            <td><?= !empty($produksi->shift_packing) ? 'Shift ' . html_escape($produksi->shift_packing) : '-' ?></td>
          </tr>
          <tr>
            <th>Pukul Packing</th>
            <td><?= !empty($produksi->pukul_packing) && $produksi->pukul_packing != '00:00:00' ? date('H:i', strtotime($produksi->pukul_packing)) : '-' ?></td>
          </tr>
          <tr>
            <th>Kondisi Produk</th>
            <td>
              <?php if (($produksi->kondisi_produk ?? '') === 'Oke'): ?>
                <span class="badge badge-success">Oke</span>
              <?php elseif (($produksi->kondisi_produk ?? '') === 'Tidak Oke'): ?>
                <span class="badge badge-danger">Tidak Oke</span>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
          </tr>
          <tr>
            <th>Kondisi Seal</th>
            <td>
              <?php if (($produksi->kondisi_seal ?? '') === 'Oke'): ?>
                <span class="badge badge-success">Oke</span>
              <?php elseif (($produksi->kondisi_seal ?? '') === 'Tidak Oke'): ?>
                <span class="badge badge-danger">Tidak Oke</span>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
          </tr>
          <tr>
            <th>Jenis Kemasan</th>
            <td><?= !empty($produksi->jenis_packing) ? html_escape($produksi->jenis_packing) : '-' ?></td>
          </tr>
          <tr>
            <th>Berat Kemasan (Gram)</th>
            <td><?= ($produksi->berat ?? '') !== '' && $produksi->berat !== null ? html_escape($produksi->berat) : '-' ?></td>
          </tr>
          <tr>
            <th>Berat Kotor Karton</th>
            <td><?= ($produksi->berat_kotor_karton ?? '') !== '' && $produksi->berat_kotor_karton !== null ? html_escape($produksi->berat_kotor_karton) : '-' ?></td>
          </tr>
          <tr>
            <th>Kondisi Seal Karton</th>
            <td>
              <?php if (($produksi->kondisi_seal_karton ?? '') === 'Oke'): ?>
                <span class="badge badge-success">Oke</span>
              <?php elseif (($produksi->kondisi_seal_karton ?? '') === 'Tidak Oke'): ?>
                <span class="badge badge-danger">Tidak Oke</span>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
          </tr>
          <tr>
            <th>Labelisasi Karton</th>
            <td>
              <?php if (!empty($produksi->labelisasi_karton)): ?>
                <a href="<?= base_url('uploads/packing/' . rawurlencode($produksi->labelisasi_karton)); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                  <i class="fas fa-file-alt mr-1"></i> Lihat Bukti
                </a>
              <?php else: ?>
                <span class="text-muted">Tidak ada bukti</span>
              <?php endif; ?>
            </td>
          </tr>
        </table>
      </div>
    </div>
  </div>

  <!-- Catatan -->
  <div class="card shadow border-0 mb-4">
    <div class="card-header section-header">
      <i class="fas fa-sticky-note mr-2"></i> Catatan
    </div>
    <div class="card-body">
      <?= !empty($produksi->catatan) ? nl2br(html_escape($produksi->catatan)) : '<em class="text-muted">Tidak ada catatan</em>'; ?>
    </div>
  </div>

  <!-- Verifikasi -->
  <div class="card shadow border-0 mb-4">
    <div class="card-header section-header">
      <i class="fas fa-user-check mr-2"></i> Verifikasi
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table detail-table mb-0">
          <tr><th width="30%">QC</th><td><?= html_escape($produksi->username) ?></td></tr>
          <tr><th>Produksi</th><td><?= html_escape($produksi->nama_produksi) ?></td></tr>
          <tr>
            <th>Status Produksi</th>
            <td><span class="badge badge-<?= $statusClass ?>"><?= $statusLabel ?></span></td>
          </tr>
          <tr>
            <th>Catatan Produksi</th>
            <td><?= !empty($produksi->catatan_produksi) ? nl2br(html_escape($produksi->catatan_produksi)) : '<span class="text-muted">Tidak ada</span>'; ?></td>
          </tr>
        </table>
      </div>
    </div>
  </div>

  <!-- Form Verifikasi SPV -->
  <div class="card shadow border-0 mb-4">
    <div class="card-header section-header">
      <i class="fas fa-clipboard-check mr-2"></i> Verifikasi SPV
    </div>
    <div class="card-body">
      <form method="post" action="<?= base_url('produksi/status/' . $produksi->uuid); ?>">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label class="font-weight-bold">Status</label>
            <select class="form-control <?= form_error('status_spv') ? 'is-invalid' : '' ?>" name="status_spv">
              <option value="1" <?= set_select('status_spv', '1', $produksi->status_spv == 1); ?>>Verified</option>
              <option value="2" <?= set_select('status_spv', '2', $produksi->status_spv == 2); ?>>Revision</option>
            </select>
            <div class="invalid-feedback"><?= form_error('status_spv') ?></div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label class="font-weight-bold">Catatan Revisi</label>
            <textarea class="form-control <?= form_error('catatan_spv') ? 'is-invalid' : '' ?>" name="catatan_spv" rows="3" placeholder="Tulis catatan revisi bila diperlukan..."><?= html_escape(set_value('catatan_spv', $produksi->catatan_spv)); ?></textarea>
            <div class="invalid-feedback"><?= form_error('catatan_spv') ?></div>
          </div>
        </div>

        <button type="submit" class="btn btn-success">
          <i class="fa fa-save mr-1"></i> Simpan
        </button>
        <a href="<?= base_url('produksi'); ?>" class="btn btn-outline-danger">
          <i class="fa fa-times mr-1"></i> Batal
        </a>
      </form>
    </div>
  </div>
</div>

<style>
  /* Link kembali */
  .back-link { color: #667eea; font-size: 14px; text-decoration: none; }
  .back-link:hover { color: #764ba2; text-decoration: none; }

  /* Badge status di header */
  .status-badge { font-size: 14px; padding: 8px 18px; }

  /* Kartu */
  .card { border-radius: 12px; overflow: hidden; }
  .section-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    font-weight: 700;
    font-size: 15px;
    border: 0;
  }

  /* Ringkasan info umum */
  .summary-label { font-size: 12px; color: #858796; margin-bottom: 2px; }
  .summary-value { font-size: 16px; font-weight: 700; color: #3a3b45; word-break: break-word; }

  /* Tabel */
  .table td, .table th { vertical-align: middle; }
  .table thead th { font-size: 13px; text-transform: uppercase; letter-spacing: .04em; color: #5a5c69; }
  .detail-table th { background: #f8f9fc; color: #5a5c69; font-weight: 600; }
  .detail-table td, .detail-table th { border-color: #e3e6f0; padding: 12px 14px; }

  /* Fokus form */
  .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 .2rem rgba(102, 126, 234, .2);
  }
</style>
