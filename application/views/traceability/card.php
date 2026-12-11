<?php
/* =========================================================
   traceability/card.php
   Variabel: $result, $is_lada, $nama_produk, $kode_produksi
   ========================================================= */

   if (!function_exists('tr_val')) {

   	function tr_val($v, $d = '-') { return ($v === null || $v === '') ? $d : html_escape($v); }

   	function tr_date($v)
   	{
   		$t = $v ? strtotime($v) : false;
   		return $t ? date('d-m-Y', $t) : '-';
   	} 

	// Tombol PDF (form tersembunyi)
      function tr_pdf($url, array $fields = [], $method = 'post')
      {
         $h = '<form action="' . $url . '" method="' . html_escape(strtolower($method)) . '" target="_blank" class="tr-pdf-form">';
         if (get_instance()->is_audit) {
            $h .= '<input type="hidden" name="mode" value="audit">';
         }
         foreach ($fields as $k => $v) {
            $h .= '<input type="hidden" name="' . html_escape($k) . '" value="' . html_escape($v) . '">';
         }
         return $h . '<button type="submit" class="btn btn-danger" title="Lihat PDF"><i class="fas fa-file-pdf"></i></button></form>';
      }

	// PDF dari baris yang membawa explore_controller / explore_params
      function tr_explore_pdf(array $row)
      {
       if (empty($row['explore_controller']) || empty($row['explore_method'])) { return ''; }
       $f = [];
       foreach (($row['explore_params'] ?? []) as $name => $key) { $f[$name] = $row[$key] ?? ''; }
       return tr_pdf(base_url($row['explore_controller'] . '/' . $row['explore_method']), $f, $row['explore_method_http'] ?? 'post');
    }

	// Tabel; $head = HTML literal, $rows = array sel yang SUDAH di-escape
    function tr_table(array $head, array $rows, $class = '')
    {
       if (!$rows) { return '<div class="tr-empty-inline">Tidak ada data.</div>'; }
       $h = '<div class="table-wrapper"><table class="data-table ' . $class . '"><thead><tr>';
       foreach ($head as $t) { $h .= '<th>' . $t . '</th>'; }
       $h .= '</tr></thead><tbody>';
       foreach ($rows as $r) {
         $h .= '<tr>';
         foreach ($r as $c) { $h .= '<td>' . $c . '</td>'; }
         $h .= '</tr>';
      }
      return $h . '</tbody></table></div>';
   }

	// Kartu seksi
   function tr_section($icon, $title, $body, $pdf = '')
   {
    return '<section class="tr-section"><div class="tr-section-head"><div class="tr-section-title">'
    . '<span class="tr-section-icon"><i class="fas fa-' . $icon . '"></i></span>' . $title . '</div>'
    . ($pdf ? '<div>' . $pdf . '</div>' : '')
    . '</div><div class="tr-section-body">' . $body . '</div></section>';
 }

	// Blok lipat (buka/tutup tanpa JavaScript)
 function tr_fold($icon, $label, $count, $body, $side = '')
 {
    return '<details class="tr-fold"><summary><span class="tr-fold-title"><i class="fas fa-' . $icon . '"></i>'
    . '<span>' . $label . ($count !== null ? ' <small>(' . (int) $count . ' data)</small>' : '') . '</span></span>'
    . '<span class="tr-fold-side">' . $side . '<i class="fas fa-chevron-down tr-chevron"></i></span></summary>'
    . '<div class="tr-fold-body">' . $body . '</div></details>';
 }

	// Baris info ringkas
 function tr_info(array $pairs)
 {
    $h = '<div class="metal-info">';
    foreach ($pairs as $label => $value) { $h .= '<span>' . $label . ': <strong>' . $value . '</strong></span>'; }
    return $h . '</div>';
 }

 function tr_empty($icon, $html)
 {
    return '<div class="tr-empty"><i class="fas fa-' . $icon . '"></i><div>' . $html . '</div></div>';
 }

 function tr_group_by(array $rows, $key)
 {
    $g = [];
    foreach ($rows as $r) { $g[($r[$key] ?? '') !== '' ? $r[$key] : '-'][] = $r; }
    return $g;
 }
}

$rid          = $result['id'] ?? uniqid();
$nama_produk  = $nama_produk ?? '';
$kode_produksi = $kode_produksi ?? '';
$produk_label = tr_val($result['nama_produk'] ?? '');
$kode_label   = tr_val($result['kode_produksi'] ?? '');
$info_produk  = ['Nama Produk' => $produk_label, 'Kode Produksi' => $kode_label];
?>

<div class="trace-card">

  <!-- ================= HEADER ================= -->
  <div class="trace-header">
    <div>
      <div class="trace-form-title"><?= tr_val($result['no_dokumen'] ?? '', '') ?></div>
      <div class="trace-form-name"><?= tr_val($result['nama_dokumen'] ?? '', '') ?></div>
      <div class="trace-code">Kode Produksi: <strong><?= $kode_label ?></strong></div>
      <div class="trace-meta">
        <span class="badge badge-primary"><i class="far fa-calendar"></i> <?= tr_date($result['date'] ?? '') ?></span>
        <span class="badge badge-secondary"><i class="far fa-clock"></i> Shift <?= tr_val($result['shift'] ?? '') ?></span>
     </div>
  </div>
  <div><?= tr_explore_pdf($result) ?></div>
</div>

<!-- ================= BODY ================= -->
<div class="trace-body">

 <?php if ($is_lada): ?>

   <div class="section-title">Form Lada</div>
   <?= tr_table(
     ['Tanggal', 'Shift', 'Pukul', 'Kode Produksi', 'Suhu Produk', 'Hasil Giling', 'Kadar Air', 'Keterangan'],
     [[
       tr_date($result['date'] ?? ''), tr_val($result['shift'] ?? ''), tr_val($result['pukul'] ?? ''),
       $kode_label, tr_val($result['suhu_produk'] ?? ''), tr_val($result['hasil_giling'] ?? ''),
       tr_val($result['kadar_air'] ?? ''), tr_val($result['keterangan'] ?? '')
    ]]
 ) ?>

<?php else: ?>

   <div class="detail-grid">
     <?php
     $details = [
       'Nama Produk'          => $result['nama_produk'] ?? '',
       'Kode Produksi'        => $result['kode_produksi'] ?? '',
       'Hasil Mixing'         => $result['hasil_mixing'] ?? '',
       'Waktu Mulai Mixing'   => $result['waktu_mulai_mixing'] ?? '',
       'Waktu Selesai Mixing' => $result['waktu_selesai_mixing'] ?? '',
       'User'                 => $result['username'] ?? '',
    ];
    foreach ($details as $label => $value): ?>
       <div class="detail-item">
         <div class="detail-label"><?= $label ?></div>
         <div class="detail-value"><?= tr_val($value) ?></div>
      </div>
   <?php endforeach; ?>
</div>

<?php foreach (['raw_mat' => 'Raw Material', 'premix' => 'Premix'] as $key => $title):
  $rows = [];
  foreach (($result[$key] ?? []) as $item) {
    $rows[] = [tr_val($item['nama'] ?? ''), tr_val($item['kode'] ?? ''), tr_val($item['berat'] ?? ''), tr_val($item['sens'] ?? '')];
 } ?>
 <div class="section-title"><?= $title ?></div>
 <?= $rows ? tr_table(['Nama', 'Kode', 'Berat', 'Sensori'], $rows) : tr_empty('info-circle', 'Tidak ada data ' . $title . '.') ?>
<?php endforeach; ?>

<?php endif; ?>

<?php
/* ================= PENGAYAKAN ================= */
if (isset($result['pengayakan'])):
   $rows = [];
   foreach ($result['pengayakan'] as $p) {
     $rows[] = [
       tr_date($p['date'] ?? ''), tr_val($p['shift'] ?? ''), tr_val($p['nama_barang'] ?? ''), tr_val($p['kode_produksi'] ?? ''),
       tr_date($p['expired_date'] ?? ''), tr_val($p['jumlah_barang'] ?? ''), tr_val($p['kba_screenmess'] ?? ''),
       tr_val($p['kba_kerikil'] ?? ''), tr_val($p['kba_benang'] ?? '')
    ];
 }
 $body = $rows
 ? tr_fold('filter', 'Data Pengayakan', count($rows), tr_table(
  ['Tanggal', 'Shift', 'Nama Barang', 'Kode Produksi', 'Expired', 'Jumlah', 'KBA Screenmess', 'KBA Kerikil', 'KBA Benang'], $rows))
 : tr_empty('info-circle', 'Tidak ditemukan data Form Pengayakan berdasarkan Raw Material pada proses Mixing.');
 echo tr_section('filter', 'Form Pengayakan', $body, tr_explore_pdf($result['pengayakan'][0] ?? []));
endif;

/* ================= PENGEMASAN ================= */
if (!empty($result['pengemasan'])):
   $folds = '';
   foreach (tr_group_by($result['pengemasan'], 'shift') as $shift => $items) {
     $rows = [];
     foreach ($items as $k) {
       $rows[] = [
         tr_date($k['date'] ?? ''), tr_val($k['waktu'] ?? ''), tr_val($k['nama_produk'] ?? ''), tr_val($k['kode_produksi'] ?? ''),
         tr_val($k['best_before'] ?? ''), tr_val($k['kondisi_produk'] ?? ''), tr_val($k['kondisi_seal'] ?? ''),
         tr_val($k['labelisasi'] ?? ''), tr_val($k['kondisi_karton'] ?? '')
      ];
   }
   $folds .= tr_fold('clock', 'Shift ' . html_escape($shift), count($rows), tr_table(
    ['Tanggal', 'Waktu', 'Nama Produk', 'Kode Produksi', 'Best Before', 'Kondisi Produk', 'Kondisi Seal', 'Labelisasi', 'Kondisi Karton'], $rows));
}
echo tr_section('box', 'Pengemasan', tr_info($info_produk) . $folds,
  tr_pdf(site_url('pengemasan/cetak'), ['tanggal' => $result['pengemasan'][0]['date'] ?? '']));
endif;

/* ================= METAL DETECTOR ================= */
if (!empty($result['metal'])):
   $m0   = $result['metal'][0];
   $mark = function ($a, $b, $c) { return ($a === 'terdeteksi' && $b === 'terdeteksi' && $c === 'terdeteksi') ? '<span class="tr-ok">✔</span>' : '<span class="tr-bad">✘</span>'; };
   $rows = [];
   foreach ($result['metal'] as $v) {
     $rows[] = [
       tr_val($v['shift'] ?? ''), tr_val($v['time'] ?? ''), tr_val($v['no_program'] ?? ''),
       $mark($v['fe_d'] ?? '', $v['nonfe_d'] ?? '', $v['sus_d'] ?? ''),
       $mark($v['fe_t'] ?? '', $v['nonfe_t'] ?? '', $v['sus_t'] ?? ''),
       $mark($v['fe_b'] ?? '', $v['nonfe_b'] ?? '', $v['sus_b'] ?? '')
    ];
 }
 $head = ['Shift', 'Waktu', 'No Program',
 'Fe<small>' . tr_val($m0['std_fe'] ?? '') . '</small>',
 'Non Fe<small>' . tr_val($m0['std_nonfe'] ?? '') . '</small>',
 'SUS 316<small>' . tr_val($m0['std_sus316'] ?? '') . '</small>'];
 echo tr_section('magnet', 'Metal Detector',
  tr_info(['Tanggal' => tr_date($m0['date_metal'] ?? ''), 'Nama Produk' => tr_val($m0['nama_produk'] ?? ''), 'Kode Produksi' => tr_val($m0['kode_produksi'] ?? '')])
  . tr_fold('magnet', 'Data Metal Detector', count($rows), tr_table($head, $rows, 'metal-table')),
  tr_pdf(site_url('metal/cetak'), ['tanggal' => $m0['date_metal'] ?? '', 'id' => $m0['id'] ?? '']));
endif;

/* ================= VERIFIKASI MAGNET TRAP ================= */
if (isset($result['verifikasi_mt'])):
   if (!empty($result['verifikasi_mt'])) {
     $mt0  = $result['verifikasi_mt'][0];
     $rows = [];
     foreach ($result['verifikasi_mt'] as $mt) {
       $rows[] = [tr_date($mt['date'] ?? ''), tr_val($mt['shift'] ?? ''), tr_val($mt['nama_produk'] ?? ''), tr_val($mt['kode_produksi'] ?? ''), tr_val($mt['jumlah_temuan'] ?? ''), tr_val($mt['keterangan'] ?? '')];
    }
    $body = tr_info(['Tanggal' => tr_date($mt0['date'] ?? ''), 'Nama Produk' => tr_val($mt0['nama_produk'] ?? ''), 'Kode Produksi' => tr_val($mt0['kode_produksi'] ?? '')])
    . tr_fold('magnet', 'Data Verifikasi Magnet Trap', count($rows), tr_table(['Tanggal', 'Shift', 'Nama Produk', 'Kode Produksi', 'Jumlah Temuan', 'Keterangan'], $rows));
    $pdf = tr_pdf(site_url('verifikasimagnet/cetak'), ['tanggal' => $mt0['date'] ?? '']);
 } else {
  $body = tr_empty('info-circle', '<strong>Data Verifikasi Magnet Trap tidak ditemukan</strong><br>Tidak ada data untuk produk <strong>' . $produk_label . '</strong> dengan kode produksi <strong>' . $kode_label . '</strong>.');
  $pdf = '';
}
echo tr_section('magnet', 'Verifikasi Magnet Trap', $body, $pdf);
endif;

/* ================= KONTAMINASI ================= */
if (!empty($result['kontaminasi'])):
   $k0   = $result['kontaminasi'][0];
   $rows = [];
   foreach ($result['kontaminasi'] as $k) {
     $rows[] = [tr_date($k['date'] ?? ''), tr_val($k['shift'] ?? ''), tr_val($k['time'] ?? ''), tr_val($k['jenis_kontaminasi'] ?? ''), tr_val($k['nama_produk'] ?? ''), tr_val($k['kode_produksi'] ?? ''), tr_val($k['jumlah_temuan'] ?? ''), tr_val($k['tahapan'] ?? '')];
  }
  echo tr_section('exclamation-triangle', 'Kontaminasi',
     tr_info(['Tanggal' => tr_date($k0['date'] ?? ''), 'Nama Produk' => tr_val($k0['nama_produk'] ?? ''), 'Kode Produksi' => tr_val($k0['kode_produksi'] ?? '')])
     . tr_fold('exclamation-triangle', 'Data Kontaminasi', count($rows), tr_table(['Tanggal', 'Shift', 'Waktu', 'Jenis Kontaminasi', 'Nama Produk', 'Kode Produksi', 'Jumlah Temuan', 'Tahapan'], $rows)),
     tr_pdf(site_url('kontaminasi/cetak'), ['tanggal' => $k0['date'] ?? '']));
else:
   echo tr_section('exclamation-triangle', 'Kontaminasi',
     tr_empty('info-circle', 'Tidak ada data kontaminasi untuk produk <strong>' . $produk_label . '</strong> dengan kode produksi <strong>' . $kode_label . '</strong>.'));
endif;

/* ================= RELEASE PACKING ================= */
if (!empty($result['release_packing'])):
   $rows = [];
   foreach ($result['release_packing'] as $r) {
     $rows[] = [tr_date($r['date'] ?? ''), tr_val($r['nama_produk'] ?? ''), tr_val($r['kode_produksi'] ?? ''), tr_val($r['best_before'] ?? ''), tr_val($r['jumlah'] ?? ''), tr_val($r['keterangan'] ?? '')];
  }
  echo tr_section('box-open', 'Release Packing',
     tr_info($info_produk)
     . tr_fold('box-open', 'Data Release Packing', count($rows), tr_table(['Tanggal', 'Nama Produk', 'Kode Produksi', 'Best Before', 'Jumlah', 'Keterangan'], $rows)),
     tr_pdf(site_url('releasepacking/cetak'), ['tanggal' => $result['release_packing'][0]['date'] ?? '']));
endif;

/* ================= DATA SUHU ================= */
if (!$is_lada && isset($result['suhu'])):
   ob_start(); ?>
   <div class="temperature-filter">
     <form action="<?= site_url(($base ?? 'traceability') . '/search') ?>" method="GET">
       <input type="hidden" name="nama_produk" value="<?= html_escape($nama_produk) ?>">
       <input type="hidden" name="kode_produksi" value="<?= html_escape($kode_produksi) ?>">
       <input type="hidden" name="tanggal" value="<?= html_escape($tanggal ?? '') ?>">
       <div class="temperature-filter-group">
         <div class="temperature-filter-item">
           <label>Dari tanggal</label>
           <input type="date" name="tanggal_mulai" class="form-control" required
           value="<?= html_escape($result['suhu_start_date'] ?? ($result['date'] ?? '')) ?>">
        </div>
        <div class="temperature-filter-item">
           <label>Sampai tanggal</label>
           <input type="date" name="tanggal_akhir" class="form-control" required
           value="<?= html_escape($result['suhu_end_date'] ?? ($result['date'] ?? '')) ?>">
        </div>
        <div class="temperature-filter-button">
           <button type="submit" class="btn btn-primary" title="Terapkan filter"><i class="fas fa-search"></i></button>
        </div>
     </div>
  </form>
</div>
<?php
$suhu_by_date = [];
foreach ($result['suhu'] as $row) {
  if (empty($row['date'])) { continue; }
  $suhu_by_date[date('Y-m-d', strtotime($row['date']))][] = $row;
}
ksort($suhu_by_date);

if ($suhu_by_date):
  foreach ($suhu_by_date as $tanggal => $date_rows):
    $by_pukul = [];
    foreach ($date_rows as $row) {
      $pukul = trim($row['pukul'] ?? '') ?: '-';
      $by_pukul[$pukul][trim($row['area'] ?? '')] = ['suhu' => $row['suhu'] ?? '-', 'rh' => $row['rh'] ?? '-'];
   }
   uksort($by_pukul, function ($a, $b) {
      if ($a === '-' && $b !== '-') { return 1; }
      if ($b === '-' && $a !== '-') { return -1; }
      return strcmp($a, $b);
   });

   $areas = [];
   foreach (['Produksi', 'Packing', 'FG'] as $a) {
      foreach ($by_pukul as $av) { if (isset($av[$a])) { $areas[] = $a; break; } }
   }
   foreach ($by_pukul as $av) {
      foreach ($av as $a => $_) { if ($a !== '' && !in_array($a, $areas, true)) { $areas[] = $a; } }
   }

   $t  = '<div class="table-wrapper"><table class="data-table temperature-table"><thead><tr><th rowspan="2">Pukul</th>';
   foreach ($areas as $a) { $t .= '<th colspan="2">' . html_escape($a) . '</th>'; }
   $t .= '</tr><tr>';
   foreach ($areas as $a) { $t .= '<th>Suhu</th><th>RH</th>'; }
   $t .= '</tr></thead><tbody>';
   foreach ($by_pukul as $pukul => $av) {
      $t .= '<tr><td class="temperature-time">' . html_escape($pukul) . '</td>';
      foreach ($areas as $a) {
        $d = $av[$a] ?? ['suhu' => '-', 'rh' => '-'];
        $t .= '<td>' . tr_val($d['suhu']) . '</td><td>' . tr_val($d['rh']) . '</td>';
     }
     $t .= '</tr>';
  }
  $t .= '</tbody></table></div>';

  $side = '';
  $first = $date_rows[0];
  if (!empty($first['explore_controller'])) {
   $f = [];
   foreach (($first['explore_params'] ?? []) as $name => $key) { $f[$name] = ($name === 'tanggal') ? $tanggal : ($first[$key] ?? ''); }
   $side = tr_pdf(base_url($first['explore_controller'] . '/' . $first['explore_method']), $f, $first['explore_method_http'] ?? 'post');
}
echo tr_fold('calendar-day', 'Tanggal: ' . tr_date($tanggal), null, $t, $side);
endforeach;
else:
  echo tr_empty('thermometer-half', '<strong>Tidak ditemukan data suhu</strong><br>Tidak ada data suhu untuk rentang tanggal tersebut.');
endif;
echo tr_section('thermometer-half', 'Data Suhu', ob_get_clean());
endif;

/* ================= KEBERSIHAN RUANG ================= */
if (!empty($result['kebersihan_ruang'])):
   $kondisiMap = ['0' => 'Bersih', '1' => 'Berdebu', '2' => 'Basah', '3' => 'Pecah/Retak', '4' => 'Sisa produksi (terigu/produk)', '5' => 'Noda (tinta, karat)', '6' => 'Pertumbuhan mikroorganisme (jamur/bau busuk)'];
   $kr_explore = $result['kebersihan_ruang_explore'] ?? [];
   $pdf = '';
   if ($kr_explore) {
     $f = [];
     foreach (($kr_explore['params'] ?? []) as $name => $key) { $f[$name] = $kr_explore[$key] ?? ''; }
     $pdf = tr_pdf(base_url($kr_explore['controller'] . '/' . $kr_explore['method']), $f, $kr_explore['method_http'] ?? 'post');
  }
  $folds = '';
  foreach ($result['kebersihan_ruang'] as $shift_data) {
     $inner = '';
     foreach (($shift_data['locations'] ?? []) as $lok) {
       $rows = [];
       foreach ((is_array($lok['detail'] ?? null) ? $lok['detail'] : []) as $d) {
         $kv = $d['kondisi'] ?? '-';
         $rows[] = [tr_val($d['bagian'] ?? ''), html_escape($kondisiMap[$kv] ?? $kv), tr_val($d['problem'] ?? ''), tr_val($d['tindakan'] ?? '')];
      }
      $inner .= '<div class="tr-location"><div class="tr-sub-title"><i class="fas fa-map-marker-alt"></i>Lokasi: <strong>' . tr_val($lok['lokasi'] ?? '') . '</strong></div>'
      . ($rows ? tr_table(['Bagian', 'Kondisi', 'Problem', 'Tindakan'], $rows) : '<div class="tr-empty-inline">Tidak ada detail pemeriksaan.</div>') . '</div>';
   }
   $folds .= tr_fold('clock', 'Shift ' . tr_val($shift_data['shift'] ?? ''), null, $inner);
}
echo tr_section('broom', 'Kebersihan Ruang Produksi',
  tr_info(['Tanggal' => tr_date($result['kebersihan_ruang'][0]['date'] ?? '')]) . $folds, $pdf);
endif;

/* ================= KONDISI KERJA ================= */
if (!empty($result['kondisi_kerja'])):
   $ket = [
     '1' => 'Berdebu', '2' => 'Basah, ada genangan air', '3' => 'Sisa produksi (remah-remah roti, tepung, sisa adonan)', '4' => 'Kosmetik',
     '5' => 'Pertumbuhan Mikroorganisme (jamur, bau busuk, biofilm)', '6' => 'Kontak / kontaminasi material non halal',
     '7' => 'Higiene karyawan tidak sesuai GMP', '✓' => 'Ok, Sesuai SSOP, bersih, bebas najis / material non halal',
     'X' => 'Tidak Ok, tidak sesuai SSOP', '-' => 'Tidak ada / Tidak digunakan'
  ];
  $pdf = '';
  if (!empty($result['kondisi_kerja_explore'])) {
     $e = $result['kondisi_kerja_explore'];
     $f = [];
     foreach (($e['params'] ?? []) as $name => $key) { $f[$name] = $e[$key] ?? ''; }
     $pdf = tr_pdf(base_url($e['controller'] . '/' . $e['method']), $f, $e['method_http'] ?? 'post');
  }
  $folds = '';
  foreach (tr_group_by($result['kondisi_kerja'], 'shift') as $shift => $items) {
     $t = '<div class="table-wrapper"><table class="data-table"><thead><tr><th>Area</th><th>Waktu</th><th>Kondisi</th><th>Problem</th><th>Tindakan</th></tr></thead><tbody>';
     foreach ($items as $row) {
       $hk = $row['higiene']['kondisi'] ?? '';
       $bk = $row['kebersihan']['kondisi'] ?? '';
       $t .= '<tr><td rowspan="2">' . tr_val($row['area'] ?? '') . '</td><td rowspan="2">' . tr_val($row['waktu'] ?? '') . '</td>'
       . '<td><strong>Higiene Karyawan</strong><br>' . html_escape($ket[$hk] ?? $hk) . '</td><td>' . tr_val($row['higiene']['problem'] ?? '') . '</td><td>' . tr_val($row['higiene']['tindakan'] ?? '') . '</td></tr>'
       . '<tr><td><strong>Kebersihan Area</strong><br>' . html_escape($ket[$bk] ?? $bk) . '</td><td>' . tr_val($row['kebersihan']['problem'] ?? '') . '</td><td>' . tr_val($row['kebersihan']['tindakan'] ?? '') . '</td></tr>';
    }
    $folds .= tr_fold('clock', 'Shift ' . html_escape($shift), count($items), $t . '</tbody></table></div>');
 }
 echo tr_section('user-clock', 'Kondisi Kerja', tr_info(['Tanggal' => tr_date($result['kondisi_kerja'][0]['date'] ?? '')]) . $folds, $pdf);
endif;

/* ================= KEBERSIHAN KARYAWAN ================= */
if (!empty($result['kebersihan_karyawan'])):
   $rows = [];
   foreach ($result['kebersihan_karyawan'] as $k) {
     $rows[] = [
       tr_val($k['shift'] ?? ''), tr_val($k['nama'] ?? ''), tr_val($k['bagian'] ?? ''), tr_val($k['seragam'] ?? ''), tr_val($k['apron'] ?? ''),
       tr_val($k['tangan_kuku'] ?? ''), tr_val($k['kosmetik'] ?? ''), tr_val($k['perhiasan'] ?? ''), tr_val($k['masker'] ?? ''),
       tr_val($k['topi_hairnet'] ?? ''), tr_val($k['sepatu'] ?? ''), tr_val($k['tindakan'] ?? '')
    ];
 }
 echo tr_section('user', 'Kebersihan Karyawan',
  tr_info(['Tanggal' => tr_date($result['date'] ?? '')])
  . tr_fold('users', 'Data Kebersihan Karyawan', count($rows), tr_table(
    ['Shift', 'Nama', 'Bagian', 'Seragam', 'Apron', 'Tangan &amp; Kuku', 'Kosmetik', 'Perhiasan', 'Masker', 'Topi / Hairnet', 'Sepatu', 'Tindakan'], $rows)),
  tr_pdf(site_url('kebersihankaryawan/cetak'), ['tanggal' => $result['date'] ?? '']));
endif;

/* ================= KEBERSIHAN PERALATAN ================= */
if (!empty($result['kebersihan_peralatan'])):
   $rows = [];
   foreach ($result['kebersihan_peralatan'] as $row) {
     $items = $row['peralatan'] ?? [];
     if (is_string($items)) { $items = json_decode($items, true); }
     foreach ((is_array($items) ? $items : []) as $it) {
       $rows[] = [tr_val($it['nama'] ?? ''), tr_val($it['kondisi'] ?? ''), tr_val($it['problem'] ?? ''), tr_val($it['tindakan'] ?? '')];
    }
 }
 echo tr_section('tools', 'Kebersihan Peralatan',
  tr_info(['Tanggal' => tr_date($result['date'] ?? ''), 'Shift' => tr_val($result['shift'] ?? '')])
  . tr_fold('tools', 'Data Kebersihan Peralatan', count($rows), tr_table(['Peralatan', 'Kondisi', 'Problem', 'Tindakan'], $rows)),
  tr_pdf(site_url('kebersihanperalatan/cetak'), ['tanggal' => $result['date'] ?? '']));
endif;
?>

</div><!-- /trace-body -->
</div><!-- /trace-card -->
