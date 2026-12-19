<?php
// Persiapan data Raw Material
$rawmat = $produksi->raw_mat ?? [];
if (is_string($rawmat)) {
  $rawmat = json_decode($rawmat) ?: [];
} elseif (!is_array($rawmat) && !is_object($rawmat)) {
  $rawmat = [];
}

// Persiapan data Premix
$premix = $produksi->premix ?? [];
if (is_string($premix)) {
  $premix = json_decode($premix) ?: [];
} elseif (!is_array($premix) && !is_object($premix)) {
  $premix = [];
}

// Durasi mixing
$durasi = '-';
if (!empty($produksi->waktu_mulai_mixing) && !empty($produksi->waktu_selesai_mixing)) {
  $selisih = (strtotime($produksi->waktu_selesai_mixing) - strtotime($produksi->waktu_mulai_mixing)) / 60;
  if ($selisih >= 0) {
    $durasi = round($selisih) . ' menit';
  }
}

$status_produksi = (string) ($produksi->status_produksi ?? '0');
$status_spv = (string) ($produksi->status_spv ?? '0');

$status_produksi_badge = [
  '0' => '<span class="badge badge-secondary">Created</span>',
  '1' => '<span class="badge badge-success">Checked</span>',
  '2' => '<span class="badge badge-danger">Re-Check</span>',
];

$status_spv_badge = [
  '0' => '<span class="badge badge-secondary">Created</span>',
  '1' => '<span class="badge badge-success">Verified</span>',
  '2' => '<span class="badge badge-danger">Revision</span>',
];

// Helper badge sensori
if (!function_exists('sens_badge')) {
  function sens_badge($val) {
    if ($val === 'oke') {
      return '<span class="badge badge-success"><i class="fas fa-check mr-1"></i>Oke</span>';
    }
    if ($val === 'tidak') {
      return '<span class="badge badge-danger"><i class="fas fa-times mr-1"></i>Tidak</span>';
    }
    return '<span class="text-muted">-</span>';
  }
}

// Helper badge kondisi packing
if (!function_exists('kondisi_packing_badge')) {
  function kondisi_packing_badge($val) {
    if ($val === 'Oke') {
      return '<span class="badge badge-success">Oke</span>';
    }
    if ($val === 'Tidak Oke') {
      return '<span class="badge badge-danger">Tidak Oke</span>';
    }
    return '<span class="text-muted">-</span>';
  }
}

$fmt = function ($tgl) {
  return !empty($tgl) ? date('d-m-Y H:i', strtotime($tgl)) : '-';
};
?>

<div class="container-fluid">
  <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Verifikasi Proses Produksi</h1>

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="<?= base_url('produksi'); ?>">
          <i class="fas fa-arrow-left"></i> Daftar Verifikasi Proses Produksi
        </a>
      </li>
    </ol>
  </nav>

  <div id="detailContent">
    <!-- INFORMASI PEMERIKSAAN -->
    <div class="card shadow mb-4">
      <div class="card-header font-weight-bold">
        <i class="fas fa-info-circle mr-1"></i> Informasi Pemeriksaan
      </div>
      <div class="card-body">
        <div class="row text-center">
          <div class="col-md-3 col-6 mb-3">
            <div class="text-muted small">Tanggal</div>
            <div class="font-weight-bold">
              <?= !empty($produksi->date) ? date('d-m-Y', strtotime($produksi->date)) : '-'; ?>
            </div>
          </div>
          <div class="col-md-3 col-6 mb-3">
            <div class="text-muted small">Shift</div>
            <div class="font-weight-bold">
              Shift <?= html_escape($produksi->shift ?? '-'); ?>
            </div>
          </div>
          <div class="col-md-3 col-6 mb-3">
            <div class="text-muted small">Nama Produk</div>
            <div class="font-weight-bold">
              <?= html_escape($produksi->nama_produk_asli ?? $produksi->nama_produk ?? '-'); ?>
            </div>
          </div>
          <div class="col-md-3 col-6 mb-3">
            <div class="text-muted small">Kode Produksi</div>
            <div class="font-weight-bold">
              <?= html_escape($produksi->kode_produksi ?? '-'); ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- RAW MATERIAL -->
    <div class="card shadow mb-4">
      <div class="card-header font-weight-bold">
        <i class="fas fa-cubes mr-1"></i> Raw Material
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered mb-0">
            <thead class="thead-light text-center">
              <tr>
                <th>Nama Bahan</th>
                <th>Kode Bahan</th>
                <th>Berat</th>
                <th>Sensori</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($rawmat)): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted">Tidak ada data</td>
                </tr>
              <?php else: ?>
                <?php foreach ($rawmat as $r): ?>
                  <tr>
                    <td><?= html_escape($r->nama ?? '-'); ?></td>
                    <td class="text-center"><?= html_escape($r->kode ?? '-'); ?></td>
                    <td class="text-center"><?= html_escape($r->berat ?? '-'); ?></td>
                    <td class="text-center"><?= sens_badge($r->sens ?? null); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- PREMIX -->
    <div class="card shadow mb-4">
      <div class="card-header font-weight-bold">
        <i class="fas fa-flask mr-1"></i> Premix
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered mb-0">
            <thead class="thead-light text-center">
              <tr>
                <th>Nama Premix</th>
                <th>Kode Premix</th>
                <th>Berat</th>
                <th>Sensori</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($premix)): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted">Tidak ada data</td>
                </tr>
              <?php else: ?>
                <?php foreach ($premix as $p): ?>
                  <tr>
                    <td><?= html_escape($p->nama ?? '-'); ?></td>
                    <td class="text-center"><?= html_escape($p->kode ?? '-'); ?></td>
                    <td class="text-center"><?= html_escape($p->berat ?? '-'); ?></td>
                    <td class="text-center"><?= sens_badge($p->sens ?? null); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- HASIL MIXING DAN SENSORI -->
    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="card shadow h-100">
          <div class="card-header font-weight-bold">
            <i class="fas fa-blender mr-1"></i> Hasil Mixing
          </div>
          <div class="card-body">
            <table class="table table-bordered mb-0">
              <tbody>
                <tr>
                  <th class="bg-light" style="width: 45%;">Hasil Mixing</th>
                  <td><?= html_escape($produksi->hasil_mixing ?? '-'); ?></td>
                </tr>
                <tr>
                  <th class="bg-light">Waktu Mixing Premix</th>
                  <td><?= html_escape($durasi); ?></td>
                </tr>
                <tr>
                  <th class="bg-light" style="width: 45%;">Kadar Garam</th>
                  <td><?= html_escape($produksi->kadar_garam ?? '-'); ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-6 mb-4">
        <div class="card shadow h-100">
          <div class="card-header font-weight-bold">
            <i class="fas fa-tasks mr-1"></i> Sensori
          </div>
          <div class="card-body">
            <table class="table table-bordered mb-0">
              <tbody>
                <tr>
                  <th class="bg-light" style="width: 45%;">Rasa</th>
                  <td><?= sens_badge($produksi->sens_rasa ?? null); ?></td>
                </tr>
                <tr>
                  <th class="bg-light">Aroma</th>
                  <td><?= sens_badge($produksi->sens_aroma ?? null); ?></td>
                </tr>
                <tr>
                  <th class="bg-light">Warna</th>
                  <td><?= sens_badge($produksi->sens_warna ?? null); ?></td>
                </tr>
                <tr>
                  <th class="bg-light">Tekstur</th>
                  <td><?= sens_badge($produksi->sens_tekstur ?? null); ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- INFORMASI PACKING -->
    <div class="card shadow mb-4">
      <div class="card-header font-weight-bold">
        <i class="fas fa-box-open mr-1"></i> Informasi Packing
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered mb-0">
            <tbody>
              <tr>
                <th class="bg-light" style="width: 30%;">Tanggal Packing</th>
                <td>
                  <?= !empty($produksi->date_packing) && $produksi->date_packing !== '0000-00-00' ? date('d-m-Y', strtotime($produksi->date_packing)) : '-'; ?>
                </td>
              </tr>
              <tr>
                <th class="bg-light">Shift Packing</th>
                <td>
                  <?= !empty($produksi->shift_packing) ? 'Shift ' . html_escape($produksi->shift_packing) : '-'; ?>
                </td>
              </tr>
              <tr>
                <th class="bg-light">Pukul Packing</th>
                <td>
                  <?= !empty($produksi->pukul_packing) && $produksi->pukul_packing !== '00:00:00' ? date('H:i', strtotime($produksi->pukul_packing)) : '-'; ?>
                </td>
              </tr>
              <tr>
                <th class="bg-light">Kondisi Produk</th>
                <td><?= kondisi_packing_badge($produksi->kondisi_produk ?? ''); ?></td>
              </tr>
              <tr>
                <th class="bg-light">Kondisi Seal</th>
                <td><?= kondisi_packing_badge($produksi->kondisi_seal ?? ''); ?></td>
              </tr>
              <tr>
                <th class="bg-light">Jenis Kemasan</th>
                <td><?= !empty($produksi->jenis_packing) ? html_escape($produksi->jenis_packing) : '-'; ?></td>
              </tr>
              <tr>
                <th class="bg-light">Berat Kemasan (Gram)</th>
                <td>
                  <?= ($produksi->berat ?? '') !== '' && $produksi->berat !== null ? html_escape($produksi->berat) : '-'; ?>
                </td>
              </tr>
              <tr>
                <th class="bg-light">Berat Kotor Karton</th>
                <td>
                  <?= ($produksi->berat_kotor_karton ?? '') !== '' && $produksi->berat_kotor_karton !== null ? html_escape($produksi->berat_kotor_karton) : '-'; ?>
                </td>
              </tr>
              <tr>
                <th class="bg-light">Kondisi Seal Karton</th>
                <td><?= kondisi_packing_badge($produksi->kondisi_seal_karton ?? ''); ?></td>
              </tr>
              <tr>
                <th class="bg-light">Labelisasi Karton</th>
                <td>
                  <?php if (!empty($produksi->labelisasi_karton)): ?>
                    <a href="<?= base_url('uploads/packing/' . rawurlencode($produksi->labelisasi_karton)); ?>"
                     target="_blank"
                     rel="noopener noreferrer"
                     class="btn btn-sm btn-outline-primary">
                     <i class="fas fa-file-alt mr-1"></i> Lihat Bukti
                   </a>
                 <?php else: ?>
                  <span class="text-muted">Tidak ada bukti</span>
                <?php endif; ?>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- CATATAN -->
<div class="card shadow mb-4">
  <div class="card-header font-weight-bold">
    <i class="fas fa-sticky-note mr-1"></i> Catatan
  </div>
  <div class="card-body">
    <?= !empty($produksi->catatan) ? nl2br(html_escape($produksi->catatan)) : '<span class="text-muted">Tidak ada catatan</span>'; ?>
  </div>
</div>

<!-- VERIFIKASI -->
<div class="card shadow mb-4">
  <div class="card-header font-weight-bold">
    <i class="fas fa-user-check mr-1"></i> Verifikasi
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered mb-0">
        <thead class="thead-light text-center">
          <tr>
            <th>Peran</th>
            <th>Status</th>
            <th>Nama</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><b>QC</b></td>
            <td class="text-center">
              <span class="badge badge-info">Created</span>
            </td>
            <td><?= html_escape($produksi->username ?? '-'); ?></td>
            <td class="text-center">
              <?= $fmt($produksi->created_at ?? null); ?>
            </td>
          </tr>
          <tr>
            <td><b>Produksi</b></td>
            <td class="text-center">
              <?= $status_produksi_badge[$status_produksi] ?? $status_produksi_badge['0']; ?>
            </td>
            <td>
              <?= $status_produksi !== '0' ? html_escape($produksi->nama_produksi ?? '-') : '-'; ?>
            </td>
            <td class="text-center">
              <?= $status_produksi !== '0' ? $fmt($produksi->tgl_update_prod ?? null) : '-'; ?>
            </td>
          </tr>
          <tr>
            <td><b>Supervisor</b></td>
            <td class="text-center">
              <?= $status_spv_badge[$status_spv] ?? $status_spv_badge['0']; ?>
            </td>
            <td>
              <?= $status_spv !== '0' ? html_escape($produksi->nama_spv ?? '-') : '-'; ?>
            </td>
            <td class="text-center">
              <?= $status_spv !== '0' ? $fmt($produksi->tgl_update ?? null) : '-'; ?>
            </td>
          </tr>

          <?php if ($status_produksi === '2' || !empty($produksi->catatan_produksi)): ?>
            <tr>
              <th class="bg-light">Catatan Produksi</th>
              <td colspan="3">
                <?= !empty($produksi->catatan_produksi) ? nl2br(html_escape($produksi->catatan_produksi)) : 'Tidak ada'; ?>
              </td>
            </tr>
          <?php endif; ?>

          <?php if ($status_spv === '2' || !empty($produksi->catatan_spv)): ?>
            <tr>
              <th class="bg-light">Catatan Supervisor</th>
              <td colspan="3">
                <?= !empty($produksi->catatan_spv) ? nl2br(html_escape($produksi->catatan_spv)) : 'Tidak ada'; ?>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>