<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>document.documentElement.classList.add('ns-dark');</script>

<?php if ($this->session->flashdata('success_msg')): ?>
  <script>
    Swal.fire({ icon: 'success', title: 'Berhasil', text: '<?= $this->session->flashdata('success_msg'); ?>', showConfirmButton: false, timer: 2000 });
  </script>
<?php endif; ?>
<?php if ($this->session->flashdata('error_msg')): ?>
  <script>
    Swal.fire({ icon: 'error', title: 'Oops!', text: '<?= $this->session->flashdata('error_msg'); ?>' });
  </script>
<?php endif; ?>

<?php
$bulanIndo = ['01'=>'JANUARI','02'=>'FEBRUARI','03'=>'MARET','04'=>'APRIL','05'=>'MEI','06'=>'JUNI',
'07'=>'JULI','08'=>'AGUSTUS','09'=>'SEPTEMBER','10'=>'OKTOBER','11'=>'NOVEMBER','12'=>'DESEMBER'];
$bulanSekarang = $bulanIndo[date('m')] . ' ' . date('Y');

// Temuan kontaminasi bulan ini
$totalTemuan = 0;
foreach ($temuan as $r) { $totalTemuan += (int) $r['jumlah_temuan']; }

// Tonase (slide per tahun) 
$tonaseSlides = [];
foreach ($tonase as $t) {
  $th = $t['tahun'];
  if (!isset($tonaseSlides[$th])) {
    $tonaseSlides[$th] = ['judul' => (string) $th, 'labels' => [], 'values' => [], 'bulan' => []];
  }
  $tonaseSlides[$th]['labels'][] = (int) $t['hk'] . ' HK';
  $tonaseSlides[$th]['values'][] = (float) $t['total'];
  $tonaseSlides[$th]['bulan'][]  = $bulanIndo[str_pad($t['bulan'], 2, '0', STR_PAD_LEFT)];
}
$tonaseSlides = array_values($tonaseSlides);
if (!$tonaseSlides) {
  $tonaseSlides[] = ['judul' => '-', 'labels' => [], 'values' => [], 'bulan' => []];
}

// Ketidaksesuaian
// $totalKasus = 0;
// foreach ($ketidaksesuaian as $k) { $totalKasus += (int) $k['jumlah']; }
$palette = [
    '#FF6B6B', // Coral Red
    '#FFA94D', // Orange
    '#FFD43B', // Yellow
    '#69DB7C', // Green
    '#38D9A9', // Mint
    '#4DABF7', // Blue
    '#748FFC', // Indigo
    '#DA77F2', // Purple
    '#F783AC', // Pink
    '#20C997', // Teal
    '#FCC419', // Gold
    '#9775FA'  // Violet
  ];
  ?>

  <div class="container-fluid">

    <!-- Bar atas: badge + periode -->
    <form method="get" action="<?= site_url('home'); ?>" class="ns-toolbar" id="periodeForm">
      <div class="ns-chip"><i class="fas fa-star"></i> NEW SEASONING</div>
      <div class="ns-period">
        <i class="far fa-calendar-alt"></i>
        <span>Periode:</span>
        <input type="date" name="start" value="<?= $start; ?>" class="ns-input">
        <b>-</b>
        <input type="date" name="end" value="<?= $end; ?>" class="ns-input">
      </div>
    </form>

    <div class="row">

      <!-- CARD 1: Suhu & RH -->
<!--       <div class="col-lg-6 mb-4">
        <div class="ns-card">
          <div class="ns-card-head">
            <div class="d-flex align-items-center">
              <div class="ns-icon"><i class="fas fa-thermometer-half"></i></div>
              <div>
                <h2 class="ns-title">Rekap Suhu & RH Ruang Produksi NS & Gudang NS</h2>
                <p class="ns-sub" id="suhuJudul">-</p>
              </div>
            </div>
            <span class="ns-live">● Live</span>
          </div>
          <div class="ns-slider">
            <button type="button" class="ns-nav" id="suhuPrev" title="Sebelumnya"><i class="fas fa-chevron-left"></i></button>
            <span class="ns-counter" id="suhuCounter"></span>
            <button type="button" class="ns-nav" id="suhuNext" title="Berikutnya"><i class="fas fa-chevron-right"></i></button>
            <button type="button" class="ns-nav" id="suhuPlay" title="Putar otomatis"><i class="fas fa-play"></i></button>
          </div>
          <div class="ns-body">
           <div class="ns-chart ns-chart-empty" id="suhuChartWrap">
            <canvas id="chartSuhuRH"></canvas>
            <div class="ns-empty-message" id="suhuEmpty" style="display:none;">
              <i class="fas fa-chart-line"></i>
              <span>Tidak ada data suhu hari ini</span>
            </div>
          </div>
        </div>
        <div class="ns-foot">
          <div class="ns-keys">
            <span><i class="ns-dot" style="background:#fde047"></i>Suhu Produksi</span>
            <span><i class="ns-dot" style="background:#22d3ee"></i>Suhu Gudang FG</span>
            <span><i class="ns-dot" style="background:#4ade80"></i>Suhu Packing</span>
            <span><i class="ns-dot" style="background:#f43f5e"></i>RH Produksi</span>
            <span><i class="ns-dot" style="background:#a855f7"></i>RH Gudang FG</span>
            <span><i class="ns-dot" style="background:#fb923c"></i>RH Packing</span>
          </div>
          <button type="button" class="ns-btn" onclick="detailSuhu()">View Details <i class="fas fa-chevron-right"></i></button>
        </div>
      </div>
    </div> -->

    <!-- CARD 1: Suhu (Grafana) -->
    <div class="col-lg-6 mb-4">
      <div class="ns-card">
        <div class="ns-card-head">
          <div class="d-flex align-items-center">
            <div class="ns-icon"><i class="fas fa-thermometer-half"></i></div>
            <div>
              <h2 class="ns-title">Rekap Suhu & RH Ruang Produksi NS & Gudang NS</h2>
              <p class="ns-sub" id="suhuJudul">Grafana</p>
            </div>
          </div>
          <span class="ns-live">● Live</span>
        </div>
        <div class="ns-slider">
          <button type="button" class="ns-nav" id="suhuPrev"><i class="fas fa-chevron-left"></i></button>
          <span class="ns-counter" id="suhuCounter"></span>
          <button type="button" class="ns-nav" id="suhuNext"><i class="fas fa-chevron-right"></i></button>
          <button type="button" class="ns-nav" id="suhuPlay"><i class="fas fa-play"></i></button>
        </div>
        <div class="ns-body">
          <div style="height:230px; overflow:hidden; border-radius:0px;">
           <iframe id="suhuFrame"
           style="width:100%; height:230px; border:0; margin-top:0px;"
           loading="lazy"></iframe>
         </div>
         <div style="display:flex; flex-wrap:wrap; gap:5px 6px; font-size:10px; margin-top:6px;">
          <span><i class="ns-dot" style="background:#73BF69"></i>Suhu Produksi</span>
          <span><i class="ns-dot" style="background:#F2CC0C"></i>Suhu Gudang FG</span>
          <span><i class="ns-dot" style="background:#5794F2"></i>Suhu Packing</span>
          <span><i class="ns-dot" style="background:#FF9830"></i>RH Produksi</span>
          <span><i class="ns-dot" style="background:#F2495C"></i>RH Gudang FG</span>
          <span><i class="ns-dot" style="background:#B877D9"></i>RH Packing</span>
        </div>
      </div>
      <div class="ns-foot">
        <div class="ns-total muted">Data suhu & RH per jam</div>
        <button type="button" class="ns-btn" onclick="detailSuhu()">View Details <i class="fas fa-chevron-right"></i></button>
      </div>
    </div>
  </div>

  <!-- CARD 2: Tonase Produksi -->
  <div class="col-lg-6 mb-4">
    <div class="ns-card">
      <div class="ns-card-head">
        <div class="d-flex align-items-center">
          <div class="ns-icon"><i class="fas fa-boxes"></i></div>
          <div>
            <h2 class="ns-title">Tonase Produksi</h2>
            <p class="ns-sub" id="tonaseJudul">Total Output per Hari Kerja (HK)</p>
          </div>
        </div>
        <?php if (can_access('can access tonnage')): ?>
          <a href="<?= base_url('tonase/tambah')?>" class="ns-btn"><i class="fas fa-plus"></i> Tambah</a>
        <?php endif; ?>
      </div>
      <div class="ns-slider">
        <button type="button" class="ns-nav" id="tonasePrev"><i class="fas fa-chevron-left"></i></button>
        <span class="ns-counter" id="tonaseCounter"></span>
        <button type="button" class="ns-nav" id="tonaseNext"><i class="fas fa-chevron-right"></i></button>
        <button type="button" class="ns-nav" id="tonasePlay"><i class="fas fa-play"></i></button>
      </div>
      <div class="ns-body">
       <div class="ns-chart ns-chart-empty" id="tonaseChartWrap">
        <canvas id="chartTonase"></canvas>
        <?php if (empty($tonase)): ?>
          <div class="ns-empty-message">
            <i class="fas fa-chart-bar"></i>
            <span>Tidak ada data pada periode ini</span>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="ns-foot">
     <div class="ns-total">Total Tonase: <b id="tonaseTotal">0 Ton</b></div>
     <button type="button" class="ns-btn" onclick="detailTonase()">View Details <i class="fas fa-chevron-right"></i></button>
   </div>
 </div>
</div>

<!-- CARD 3: Kontaminasi Benda Asing -->
<div class="col-lg-6 mb-4">
  <div class="ns-card">
    <div class="ns-card-head">
      <div class="d-flex align-items-center">
        <div class="ns-icon"><i class="fas fa-shield-alt"></i></div>
        <div>
          <h2 class="ns-title">Kontaminasi Benda Asing</h2>
          <p class="ns-sub" id="kontamJudul">-</p>
        </div>
      </div>
      <span class="ns-badge" id="kontamTotal">0 Temuan</span>
    </div>
    <div class="ns-slider">
      <button type="button" class="ns-nav" id="kontamPrev"><i class="fas fa-chevron-left"></i></button>
      <span class="ns-counter" id="kontamCounter"></span>
      <button type="button" class="ns-nav" id="kontamNext"><i class="fas fa-chevron-right"></i></button>
      <button type="button" class="ns-nav" id="kontamPlay"><i class="fas fa-play"></i></button>
    </div>
    <div class="ns-body">
      <div class="ns-chart ns-chart-empty" id="kontamChartWrap">
        <canvas id="kontaminasiChart"></canvas>
      </div>
    </div>
    <div class="ns-foot">
      <div class="ns-total muted">Target zero contamination standard</div>
      <button type="button" class="ns-btn" onclick="detailKontam()">View Details <i class="fas fa-chevron-right"></i></button>
    </div>
  </div>
</div>

<!-- CARD 4: Ketidaksesuaian Produk -->
<div class="col-lg-6 mb-4">
  <div class="ns-card">
    <div class="ns-card-head">
      <div class="d-flex align-items-center">
        <div class="ns-icon"><i class="fas fa-chart-pie"></i></div>
        <div>
          <h2 class="ns-title">Ketidaksesuaian Produk</h2>
          <p class="ns-sub" id="ketJudul">-</p>
        </div>
      </div>
    </div>
    <div class="ns-slider">
      <button type="button" class="ns-nav" id="ketPrev"><i class="fas fa-chevron-left"></i></button>
      <span class="ns-counter" id="ketCounter"></span>
      <button type="button" class="ns-nav" id="ketNext"><i class="fas fa-chevron-right"></i></button>
      <button type="button" class="ns-nav" id="ketPlay"><i class="fas fa-play"></i></button>
    </div>
    <div class="ns-body">
      <div class="row align-items-center" id="ketRow">
        <div class="col-sm-6 ns-pie"><div class="ns-chart"><canvas id="donutChart"></canvas></div></div>
        <div class="col-sm-6 ns-legend-wrap" id="ketLegend"></div>
      </div>
      <div class="ns-chart ns-chart-empty" id="ketEmpty" style="display:none;">
        <div class="ns-empty-message">
          <i class="fas fa-chart-pie"></i>
          <span>Tidak ada data pada bulan ini</span>
        </div>
      </div>
    </div>
    <div class="ns-foot">
      <div class="ns-total">Total Evaluasi: <b id="ketTotal">0 Kasus</b></div>
      <button type="button" class="ns-btn" onclick="detailKet()">View Details <i class="fas fa-chevron-right"></i></button>
    </div>
  </div>
</div>
</div>
</div>

<script>
  Chart.defaults.color = '#4b3a7a';       
  Chart.defaults.borderColor = 'rgba(90,67,144,0.15)';
  Chart.defaults.font.size = 10;
  Chart.defaults.font.family = 'Inter, sans-serif';

  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  let curSuhu = 0, curKontam = 0;

  function showDetail(title, html) {
    document.getElementById('detailTitle').textContent = title;
    document.getElementById('detailBody').innerHTML = html;
    $('#detailModal').modal('show');
  }
  const emptyMsg = '<p class="text-center text-muted my-4">Tidak ada data pada periode ini</p>';

  const rgbaHex = (hex, a) => {
    const n = parseInt(hex.slice(1), 16);
    return `rgba(${n >> 16 & 255},${n >> 8 & 255},${n & 255},${a})`;
  };

// Garis vertikal mengikuti kursor
  const crosshair = {
    id: 'crosshair',
    afterDatasetsDraw(chart) {
      const act = chart.tooltip && chart.tooltip.getActiveElements();
      if (!act || !act.length) return;
      const x = act[0].element.x, { top, bottom } = chart.chartArea, ctx = chart.ctx;
      ctx.save();
      ctx.setLineDash([4, 4]);
      ctx.strokeStyle = 'rgba(255,255,255,.4)';
      ctx.lineWidth = 1;
      ctx.beginPath(); ctx.moveTo(x, top); ctx.lineTo(x, bottom); ctx.stroke();
      ctx.restore();
    }
  };

  let t;
  document.querySelectorAll('#periodeForm .ns-input').forEach(inp => {
    inp.addEventListener('change', () => {
      clearTimeout(t);
      if (inp.value) t = setTimeout(() => document.getElementById('periodeForm').submit(), 800);
    });
  });
  
// ---------- Helper slideshow ----------
  function makeSlider(id, total, render) {
    const el = s => document.getElementById(id + s);
    let i = 0, timer = null;

    function go(n) {
      i = (n + total) % total;
      render(i);
      el('Counter').textContent = (i + 1) + ' / ' + total;
    }
    function setPlay(on) {
      if (on && !timer) timer = setInterval(() => go(i + 1), 5000);
      if (!on && timer) { clearInterval(timer); timer = null; }
      el('Play').innerHTML = '<i class="fas fa-' + (on ? 'pause' : 'play') + '"></i>';
    }

    el('Prev').onclick = () => { setPlay(false); go(i - 1); };
    el('Next').onclick = () => { setPlay(false); go(i + 1); };
    el('Play').onclick = () => setPlay(!timer);

    if (total < 2) {
      ['Prev', 'Next', 'Play'].forEach(s => el(s).style.display = 'none');
      el('Counter').style.display = 'none';
    }
    go(0);
  }

// ---------- Suhu (Grafana, slide per hari) ----------
  const suhuDays = <?= json_encode($suhu_days) ?>;
  const suhuKeys = ['suhu_produksi', 'suhu_gudang', 'suhu_packing', 'rh_produksi', 'rh_gudang', 'rh_packing'];
  const STD = [[20,30],[28,36],[20,30],[40,70],[40,80],[40,70]];
  const SUHU_LABELS = ['Suhu Ruang Produksi','Suhu Gudang FG','Suhu Area Packing','RH Ruang Produksi','RH Gudang FG','RH Area Packing'];
  const isOut = (di, v) => v != null && (v < STD[di][0] || v > STD[di][1]);

  makeSlider('suhu', suhuDays.length, function (i) {
    curSuhu = i;
    document.getElementById('suhuFrame').src = suhuDays[i].url;
    document.getElementById('suhuJudul').textContent = suhuDays[i].judul;
  });

  const suhuSlides = <?= json_encode($suhu_slides) ?>;

  function detailSuhu() {
    const day = suhuDays[curSuhu];
    const s = suhuSlides[curSuhu];
    if (!s || !s.labels || !s.labels.length) {
      return showDetail('Rekap Suhu & RH · ' + day.judul,
        '<p class="text-center text-muted my-4">Tidak ada data</p>');
        // '<small class="text-muted">debug: tanggal=' + day.tanggal + ', slide=' + curSuhu +
        // ', labels=' + (s && s.labels ? s.labels.length : 'null') + '</small>');
    }
    const head = SUHU_LABELS.map((l, di) => `<th>${l}<br>(${di < 3 ? '°C' : '%'})</th>`).join('');
    const rows = s.labels.map((t, r) => {
      const tds = suhuKeys.map((k, di) => {
        const v = (s[k] || [])[r];
        if (v === null || v === undefined || v === '') return '<td>-</td>';
        return isOut(di, +v) ? `<td class="text-danger font-weight-bold">${esc(v)}</td>` : `<td>${esc(v)}</td>`;
      }).join('');
      return `<tr><td>${esc(t)}</td>${tds}</tr>`;
    }).join('');
    showDetail('Rekap Suhu & RH · ' + day.judul,
      `<div class="table-responsive"><table class="table text-center"><thead><tr><th>Pukul</th>${head}</tr></thead><tbody>${rows}</tbody></table></div>
      <small class="text-muted">Angka merah = di luar standar</small>`);
  }

// ---------- Kontaminasi (slide per bulan) ----------
  const kontamSlides = <?= json_encode($kontam_slides) ?>;
  let detailK = {};
  const ctxK = document.getElementById('kontaminasiChart').getContext('2d');
// 1. Gradien area di bawah garis
  const grad = ctxK.createLinearGradient(0, 0, 0, 300);
  grad.addColorStop(0, 'rgba(142,114,207,0.35)');
  grad.addColorStop(1, 'rgba(142,114,207,0)');
  const kontamPlugin = {
    id: 'kontamPlugin',
    afterDatasetsDraw(chart) {
      const { ctx, chartArea: a } = chart;
      const vals = chart.data.datasets[0].data;
      const bars = chart.getDatasetMeta(0).data;
      const max = Math.max(0, ...vals);
      ctx.save();
      if (max === 0) {
        ctx.font = '600 12px Inter, sans-serif';
        ctx.fillStyle = '#a99bc9'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        ctx.fillText('✓ Tidak ada temuan pada bulan ini', (a.left + a.right) / 2, (a.top + a.bottom) / 2 - 10);
      } else {
        const i = vals.indexOf(max), p = bars[i];
        const txt = 'Puncak ' + max;
        ctx.font = '700 10px Inter, sans-serif';
        const w = ctx.measureText(txt).width + 14;
        const x = Math.min(Math.max(p.x, a.left + w / 2), a.right - w / 2);
        ctx.fillStyle = '#fb7185';
        ctx.beginPath(); ctx.roundRect(x - w / 2, p.y - 30, w, 18, 9); ctx.fill();
        ctx.fillStyle = '#fff'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        ctx.fillText(txt, x, p.y - 21);
      }
      ctx.restore();
    }
  };

  const chartK = new Chart(ctxK, {
    type: 'line',
    plugins: [crosshair, kontamPlugin],
    data: { labels: [], datasets: [{
      label: 'Temuan Kontaminasi', data: [], fill: true, borderColor: '#8E72CF', backgroundColor: grad,
      borderWidth: 2.5, tension: 0.35,
      pointRadius: c => (c.raw > 0 ? 5 : 2),
      pointHoverRadius: 8,
      pointBackgroundColor: c => (c.raw > 0 ? '#fb7185' : '#ddd6fe'),      
      pointBackgroundColor: c => (c.raw > 0 ? '#fb7185' : '#A58BDB'),
      pointBorderColor: c => (c.raw > 0 ? '#fff' : '#5A4390'),
    }] },
    options: {
      responsive: true, maintainAspectRatio: false,
      layout: { padding: { top: 30, right: 8 } },
      animation: { duration: 700, easing: 'easeOutQuart' },
      interaction: { mode: 'index', intersect: false },
      onHover: (e, els) => { e.native.target.style.cursor = els.length ? 'pointer' : 'default'; },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: 'rgba(30,11,74,.95)', borderColor: 'rgba(255,255,255,.25)', borderWidth: 1,
          padding: 12, cornerRadius: 10, displayColors: false,
          titleFont: { size: 13, weight: '700' },
          callbacks: {
            title: c => 'Tanggal ' + c[0].label,
            label: c => detailK[parseInt(c.label)] || ['✓ Tidak ada temuan']
          }
        }
      },
      scales: {
        x: { grid: { display: false }, ticks: { font: { size: 9 } } },
        y: { beginAtZero: true, suggestedMax: 10, ticks: { stepSize: 2 },
        grid: { color: 'rgba(255,255,255,.08)' }, border: { display: false } }
      }
    }
  });
  makeSlider('kontam', kontamSlides.length, function (i) {
    curKontam = i;
    const s = kontamSlides[i];
    const data = Array(s.hari).fill(0);
    detailK = {};
    (s.rows || []).forEach(item => {
      const t = parseInt(item.tanggal.split('-')[2]);
      const n = parseInt(item.jumlah_temuan) || 0;
      data[t - 1] += n;
      (detailK[t] = detailK[t] || []).push(`${n} - ${item.nama_produk} (${item.jenis_kontaminasi})`);
    });
    chartK.data.labels = Array.from({ length: s.hari }, (_, d) => String(d + 1));
    chartK.data.datasets[0].data = data;
    chartK.update();
    document.getElementById('kontamJudul').textContent = 'Tren Kejadian ' + s.judul;
    document.getElementById('kontamTotal').textContent = s.total + ' Temuan';
  });

// ---------- Suhu & RH (slide per tanggal) ----------
//   const suhuSlides = <?= json_encode($suhu_slides) ?>;
//   const suhuKeys = ['suhu_produksi', 'suhu_gudang', 'suhu_packing', 'rh_produksi', 'rh_gudang', 'rh_packing'];
// // Standar [min, max] sesuai urutan suhuKeys
//   const STD = [[20,30],[28,36],[20,30],[40,70],[40,80],[40,70]];
//   const SUHU_COLORS = ['#fde047','#22d3ee','#4ade80','#f43f5e','#a855f7','#fb923c'];
//   const SUHU_LABELS = ['Suhu Ruang Produksi','Suhu Gudang FG','Suhu Area Packing','RH Ruang Produksi','RH Gudang FG','RH Area Packing'];
//   let hoverS = -1;

//   const isOut = (di, v) => v != null && (v < STD[di][0] || v > STD[di][1]);

//   const chartS = new Chart(document.getElementById('chartSuhuRH'), {
//     type: 'line',
//     plugins: [],
//     data: {
//       labels: [],
//       datasets: SUHU_COLORS.map((col, di) => ({
//         label: SUHU_LABELS[di] + (di < 3 ? ' (°C)' : ' (%)'),
//         data: [],
//         yAxisID: di < 3 ? 'ySuhu' : 'yRH',
//         borderDash: di < 3 ? [] : [5, 5],
//         borderWidth: c => (hoverS === di ? 4 : (di < 3 ? 2.5 : 2)),
//         borderColor: () => rgbaHex(col, hoverS === -1 || hoverS === di ? 1 : .2),
//         pointBackgroundColor: c => isOut(di, c.raw) ? '#ef4444' : rgbaHex(col, hoverS === -1 || hoverS === di ? 1 : .2),
//         pointBorderColor: c => isOut(di, c.raw) ? '#fff' : 'transparent',
//         pointBorderWidth: 2,
//         pointRadius: c => isOut(di, c.raw) ? 6 : 3,
//         pointHoverRadius: 8,
//         pointHitRadius: 10,
//         tension: 0.3,
//         spanGaps: true
//       }))
//     },
//     options: {
//       responsive: true, maintainAspectRatio: false,
//       animation: { duration: 600, easing: 'easeOutQuart' },
//       interaction: { mode: 'nearest', intersect: true },
//       plugins: {
//         legend: { display: false },
//         tooltip: {
//           mode: 'nearest', intersect: true,
//           backgroundColor: 'rgba(30,11,74,.95)', borderColor: 'rgba(255,255,255,.25)', borderWidth: 1,
//           padding: 12, cornerRadius: 10, usePointStyle: true,
//           titleFont: { size: 13, weight: '700' },
//           filter: (item, i, items) => item.raw != null && i === 0,
//           callbacks: {
//             title: c => SUHU_LABELS[c[0].datasetIndex],
//             label: c => {
//               const di = c.datasetIndex, unit = di < 3 ? '°C' : '%';
//               return [
//                 ' Pukul ' + c.label,
//                 ' Nilai: ' + c.parsed.y + unit,
//                 ' Standar: ' + STD[di][0] + '–' + STD[di][1] + unit,
//                 isOut(di, c.parsed.y) ? ' ⚠ Di luar standar' : ' ✓ Sesuai standar'
//               ];
//             },
//             labelColor: c => ({ borderColor: SUHU_COLORS[c.datasetIndex], backgroundColor: SUHU_COLORS[c.datasetIndex] })
//           }
//         }
//       },
//       scales: {
//         x: { grid: { display: false } },
//         ySuhu: { type: 'linear', position: 'left', title: { display: true, text: '°C',   color: '#5A4390' },
//         grid: { color: 'rgba(255,255,255,.08)' }, border: { display: false } },
//         yRH: { type: 'linear', position: 'right', beginAtZero: true, suggestedMax: 100,
//          title: { display: true, text: '% RH', color: '#5A4390' },
//          grid: { drawOnChartArea: false }, border: { display: false } }
//        }
//      }
//    });

// // Legenda interaktif: hover = sorot, klik = sembunyikan/tampilkan
//   document.querySelectorAll('.ns-card .ns-keys span').forEach((el, i) => {
//     if (!el.closest('.ns-foot') || !el.parentElement.querySelector('.ns-dot[style*="#fde047"]')) return;
//     el.addEventListener('mouseenter', () => { hoverS = i; chartS.update('none'); });
//     el.addEventListener('mouseleave', () => { hoverS = -1; chartS.update('none'); });
//     el.addEventListener('click', () => {
//       const vis = chartS.isDatasetVisible(i);
//       chartS.setDatasetVisibility(i, !vis);
//       el.classList.toggle('is-off', vis);
//       chartS.update();
//     });
//   });
//   document.getElementById('chartSuhuRH').addEventListener('mouseleave', () => { hoverS = -1; chartS.update('none'); });

//   makeSlider('suhu', suhuSlides.length, function (i) {
//    curSuhu = i;
//    const s = suhuSlides[i];
//    const hasData = s.labels && s.labels.length > 0 &&
//    suhuKeys.some(k => (s[k] || []).some(v => v !== null && v !== ''));

//    document.getElementById('suhuChartWrap').classList.toggle('is-empty', !hasData);
//    document.getElementById('suhuEmpty').style.display = hasData ? 'none' : 'flex';
//    chartS.data.labels = s.labels;
//    suhuKeys.forEach((k, idx) => chartS.data.datasets[idx].data = s[k]);
//    chartS.update();
//    document.getElementById('suhuJudul').textContent =
//    s.judul + (s.labels.length ? '' : ' · Belum ada data');
//  });

  // function detailSuhu() {
  //   const s = suhuSlides[curSuhu];
  //   if (!s || !s.labels || !s.labels.length) return showDetail('Rekap Suhu & RH', emptyMsg);
  //   const head = SUHU_LABELS.map((l, di) => `<th>${l}<br>(${di < 3 ? '°C' : '%'})</th>`).join('');
  //   const rows = s.labels.map((t, r) => {
  //     const tds = suhuKeys.map((k, di) => {
  //       const v = (s[k] || [])[r];
  //       if (v === null || v === undefined || v === '') return '<td>-</td>';
  //       return isOut(di, +v) ? `<td class="text-danger font-weight-bold">${esc(v)}</td>` : `<td>${esc(v)}</td>`;
  //     }).join('');
  //     return `<tr><td>${esc(t)}</td>${tds}</tr>`;
  //   }).join('');
  //   showDetail('Rekap Suhu & RH · ' + s.judul,
  //     `<div class="table-responsive"><table class="table text-center"><thead><tr><th>Pukul</th>${head}</tr></thead><tbody>${rows}</tbody></table></div>
  //     <small class="text-muted">Angka merah = di luar standar</small>`);
  // }

  function detailKontam() {
    const s = kontamSlides[curKontam];
    if (!s || !(s.rows || []).length) return showDetail('Kontaminasi Benda Asing', emptyMsg);
    const rows = s.rows.map(r =>
  `<tr><td>${esc(r.tanggal)}</td><td>${esc(r.nama_produk)}</td><td>${esc(r.jenis_kontaminasi)}</td><td class="text-center">${esc(r.jumlah_temuan)}</td></tr>`
).join('');
    showDetail('Kontaminasi Benda Asing · ' + s.judul,
      `<div class="table-responsive"><table class="table"><thead><tr><th>Tanggal</th><th>Produk</th><th>Jenis Kontaminasi</th><th class="text-center">Temuan</th></tr></thead><tbody>${rows}</tbody></table></div>
      <p class="mb-0 font-weight-bold">Total: ${esc(s.total)} Temuan</p>`);
  }

//   const ketData = <?= json_encode($ketidaksesuaian) ?>;
//   function detailKet() {
//     if (!ketData.length) return showDetail('Ketidaksesuaian Produk', emptyMsg);
//     const total = ketData.reduce((a, k) => a + (+k.jumlah), 0);
//     const rows = ketData.map((k, i) =>
//   `<tr><td>${i + 1}</td><td>${esc(k.nama)}</td><td class="text-center">${esc(k.jumlah)}</td><td class="text-center">${(k.jumlah / total * 100).toFixed(1)}%</td></tr>`
// ).join('');
//     showDetail('Ketidaksesuaian Produk',
//       `<div class="table-responsive"><table class="table"><thead><tr><th>No</th><th>Kategori</th><th class="text-center">Kasus</th><th class="text-center">Persentase</th></tr></thead><tbody>${rows}</tbody></table></div>
//       <p class="mb-0 font-weight-bold">Total Evaluasi: ${total} Kasus</p>`);
//   }


  // ---------- Tonase ----------
  (function () {
    const colors = [['#f43f5e','#e11d48'],['#fb923c','#ea580c'],['#a3e635','#65a30d'],['#22d3ee','#0891b2'],['#4ade80','#16a34a'],['#facc15','#ca8a04'],
    ['#c084fc','#9333ea'],['#60a5fa','#2563eb'],['#34d399','#059669'],['#f472b6','#db2777'],['#fbbf24','#d97706'],['#f97316','#c2410c']];
    const slides = <?= json_encode($tonaseSlides) ?>;
    let labels = [], values = [], bulan = [], avg = 0;
    const fmt = n => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 }).format(n);
    let hoverT = -1;

    const rgba = (hex, a) => {
      const n = parseInt(hex.slice(1), 16);
      return `rgba(${n >> 16 & 255},${n >> 8 & 255},${n & 255},${a})`;
    };

      // Label angka di atas batang + garis rata-rata
    const tonasePlugin = {
      id: 'tonasePlugin',
      afterDatasetsDraw(chart) {
        const { ctx, chartArea: area, scales: { y } } = chart;
        const bars = chart.getDatasetMeta(0).data;
        ctx.save();

        if (values.length) {
          const ay = y.getPixelForValue(avg);
          ctx.setLineDash([6, 5]);
          ctx.strokeStyle = 'rgba(255,255,255,.55)';
          ctx.lineWidth = 1.2;
          ctx.beginPath(); ctx.moveTo(area.left, ay); ctx.lineTo(area.right, ay); ctx.stroke();
          ctx.setLineDash([]);

          const txt = 'Rata-rata ' + fmt(avg);
          ctx.font = '600 10px Inter, sans-serif';
          const w = ctx.measureText(txt).width + 14;
          ctx.fillStyle = '#059669';  
          ctx.beginPath(); ctx.roundRect(area.right - w, ay - 20, w, 17, 8); ctx.fill();
          ctx.fillStyle = '#fff'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
          ctx.fillText(txt, area.right - w / 2, ay - 11.5);
        }

        bars.forEach((bar, i) => {
          const active = i === hoverT;
          const dim = hoverT !== -1 && !active;
          ctx.font = (active ? '700 13px' : '600 10px') + ' Inter, sans-serif';
          ctx.fillStyle = dim ? 'rgba(75,58,122,.35)' : '#4b3a7a';
          ctx.textAlign = 'center'; ctx.textBaseline = 'bottom';
          ctx.fillText(fmt(values[i]), bar.x, bar.y - (active ? 8 : 5));
        });
        ctx.restore();
      }
    };

    const gradient = (c, dataIndex, chart, dim) => {
      if (!c) return 'rgba(142,114,207,.6)';
      const a = chart.chartArea;
      if (!a) return c[0];
      const g = chart.ctx.createLinearGradient(0, a.top, 0, a.bottom);
      g.addColorStop(0, rgba(c[0], dim ? .3 : 1));
      g.addColorStop(1, rgba(c[1], dim ? .15 : .8));
      return g;
    };

    window.detailTonase = function () {
      if (!values.length) return showDetail('Tonase Produksi', emptyMsg);
      const rows = values.map((v, i) =>
    `<tr><td>${esc(bulan[i])}</td><td>${esc(labels[i])}</td><td class="text-right">${fmt(v)} Ton</td></tr>`
  ).join('');
      showDetail('Tonase Produksi',
        `<div class="table-responsive"><table class="table"><thead><tr><th>Bulan</th><th>Hari Kerja</th><th class="text-right">Tonase</th></tr></thead><tbody>${rows}</tbody></table></div>
        <p class="mb-0 font-weight-bold">Total: ${fmt(values.reduce((a, b) => a + b, 0))} Ton · Rata-rata: ${fmt(avg)} Ton</p>`);
    };

    const chartT = new Chart(document.getElementById('chartTonase'), {
      type: 'bar',
      plugins: [tonasePlugin],
      data: {
        labels: labels,
        datasets: [{
          label: 'Tonase (Ton)',
          data: values,
          backgroundColor: c => gradient(colors[c.dataIndex % colors.length], c.dataIndex, c.chart, hoverT !== -1 && hoverT !== c.dataIndex),
          borderColor: c => hoverT === c.dataIndex ? '#ffffff' : 'rgba(255,255,255,0)',
          borderWidth: c => hoverT === c.dataIndex ? 2 : 0,
          borderRadius: 10, borderSkipped: false,
          maxBarThickness: 46
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        layout: { padding: { top: 26, right: 6 } },
        animation: { duration: 800, easing: 'easeOutQuart', delay: c => c.dataIndex * 60 },
        interaction: { mode: 'index', intersect: false },
        onHover(e, els, chart) {
          const idx = els.length ? els[0].index : -1;
          e.native.target.style.cursor = idx >= 0 ? 'pointer' : 'default';
          if (idx !== hoverT) { hoverT = idx; chart.update('none'); }
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: 'rgba(30,11,74,.95)',
            borderColor: 'rgba(255,255,255,.25)', borderWidth: 1,
            padding: 12, cornerRadius: 10, displayColors: false,
            titleFont: { size: 13, weight: '700' }, bodyFont: { size: 12 },
            callbacks: {
              title: c => bulan[c[0].dataIndex] + ' · ' + labels[c[0].dataIndex],
              label: c => ' ' + fmt(c.parsed.y) + ' Ton',
              afterLabel: c => {
                if (!avg) return '';
                const d = (c.parsed.y - avg) / avg * 100;
                return ' ' + (d >= 0 ? '▲ +' : '▼ ') + d.toFixed(1) + '% dari rata-rata';
              }
            }
          }
        },
        scales: {
          x: { grid: { display: false }, ticks: { font: { size: 10, weight: '600' } } },
          y: {
            beginAtZero: true,
            grid: { color: 'rgba(255,255,255,.08)', borderDash: [4, 4] },
            border: { display: false },
            ticks: { font: { size: 10 }, callback: v => fmt(v) }
          }
        }
      }
    });

    makeSlider('tonase', slides.length, function (i) {
      const s = slides[i];
      labels = s.labels; values = s.values; bulan = s.bulan;
      const sum = values.reduce((a, b) => a + b, 0);
      avg = values.length ? sum / values.length : 0;
      chartT.data.labels = labels;
      chartT.data.datasets[0].data = values;
      chartT.update();
      document.getElementById('tonaseJudul').textContent = 'Total Output per HK · ' + s.judul;
      document.getElementById('tonaseTotal').textContent = fmt(sum) + ' Ton';
    });

    document.getElementById('chartTonase').addEventListener('mouseleave', () => {
      hoverT = -1;
      Chart.getChart('chartTonase').update('none');
    });
  })();

// ---------- Pie 3D ketidaksesuaian (slide per bulan) ----------
  (function () {
    const TILT = 0.82, DEPTH = 14, EXPLODE = 22, SHIFT = 8;
    const slides  = <?= json_encode($ket_slides) ?>;
    const palette = <?= json_encode($palette) ?>;
    const pieCanvas = document.getElementById('donutChart');
    let pieData = [], curKet = 0, hoverIdx = -1, legends = [];

    const pie3d = {
      id: 'pie3d',
      beforeDatasetDraw(chart, args) {
        const ctx = chart.ctx, arcs = args.meta.data;
        if (!arcs.length) return;
        const cx = arcs[0].x, cy = arcs[0].y;
        ctx.save();
        ctx.translate(cx, cy);
        ctx.scale(1, TILT);
        ctx.translate(-cx, -cy + SHIFT);
        for (let d = DEPTH; d >= 1; d--) {
          arcs.forEach(a => {
            const mid = (a.startAngle + a.endAngle) / 2;
            const off = a.options.offset || 0;
            const x = a.x + Math.cos(mid) * off;
            const y = a.y + Math.sin(mid) * off + d;
            ctx.beginPath();
            ctx.moveTo(x, y);
            ctx.arc(x, y, a.outerRadius, a.startAngle, a.endAngle);
            ctx.closePath();
            ctx.fillStyle = a.options.backgroundColor;
            ctx.fill();
            ctx.fillStyle = 'rgba(0,0,0,0.4)';
            ctx.fill();
          });
        }
      },
      afterDatasetDraw(chart) { chart.ctx.restore(); }
    };

    const pieChart = new Chart(pieCanvas, {
      type: 'pie',
      plugins: [pie3d],
      data: {
        labels: [],
        datasets: [{
          data: [], backgroundColor: palette,
          borderColor: 'rgba(255,255,255,0.6)', borderWidth: 1, offset: []
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        layout: { padding: { top: 10, bottom: 10, left: 24, right: 24 } },
        animation: { duration: 200 },
        events: [],
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: c => {
                const total = c.dataset.data.reduce((a, b) => a + b, 0);
                return ` ${c.label}: ${c.parsed} kasus (${(c.parsed / total * 100).toFixed(1)}%)`;
              }
            }
          }
        }
      }
    });

    function pieIndexAt(mx, my) {
      const arcs = pieChart.getDatasetMeta(0).data;
      if (!arcs.length) return -1;
      const cx = arcs[0].x, cy = arcs[0].y;
      const py = cy - SHIFT + (my - cy) / TILT;
      for (let i = 0; i < arcs.length; i++) {
        const a = arcs[i];
        const mid = (a.startAngle + a.endAngle) / 2;
        const off = pieChart.data.datasets[0].offset[i] || 0;
        const dx = mx - (cx + Math.cos(mid) * off);
        const dy = py - (cy + Math.sin(mid) * off);
        let ang = Math.atan2(dy, dx);
        if (ang < a.startAngle - 1e-6) ang += Math.PI * 2;
        if (Math.hypot(dx, dy) <= a.outerRadius && ang >= a.startAngle && ang <= a.endAngle) return i;
      }
      return -1;
    }

    function setActive(idx, mx, my) {
      hoverIdx = idx;
      pieChart.data.datasets[0].offset = pieData.map((_, i) => i === idx ? EXPLODE : 0);
      const pos = { x: mx ?? pieCanvas.clientWidth / 2, y: my ?? pieCanvas.clientHeight / 2 };
      pieChart.tooltip.setActiveElements(idx < 0 ? [] : [{ datasetIndex: 0, index: idx }], pos);
      pieChart.update();
      legends.forEach(l => l.classList.toggle('is-active', +l.dataset.idx === idx));
    }

    pieCanvas.addEventListener('mousemove', e => {
      const r = pieCanvas.getBoundingClientRect();
      const mx = e.clientX - r.left, my = e.clientY - r.top;
      const idx = pieIndexAt(mx, my);
      if (idx !== hoverIdx) setActive(idx, mx, my);
    });
    pieCanvas.addEventListener('mouseleave', () => setActive(-1));

    window.detailKet = function () {
      const s = slides[curKet];
      if (!s || !s.rows.length) return showDetail('Ketidaksesuaian Produk', emptyMsg);
      const rows = s.rows.map((k, i) =>
    `<tr><td>${i + 1}</td><td>${esc(k.nama)}</td><td class="text-center">${esc(k.jumlah)}</td><td class="text-center">${(k.jumlah / s.total * 100).toFixed(1)}%</td></tr>`
  ).join('');
      showDetail('Ketidaksesuaian Produk · ' + s.judul,
        `<div class="table-responsive"><table class="table"><thead><tr><th>No</th><th>Kategori</th><th class="text-center">Kasus</th><th class="text-center">Persentase</th></tr></thead><tbody>${rows}</tbody></table></div>
        <p class="mb-0 font-weight-bold">Total Evaluasi: ${s.total} Kasus</p>`);
    };

    makeSlider('ket', slides.length, function (i) {
      curKet = i;
      const s = slides[i];
      const has = s.total > 0;
      document.getElementById('ketRow').style.display   = has ? '' : 'none';
      document.getElementById('ketEmpty').style.display = has ? 'none' : '';
      document.getElementById('ketJudul').textContent = 'Distribusi Rasio Kategori Reject · ' + s.judul;
      document.getElementById('ketTotal').textContent = s.total + ' Kasus';

      pieData = s.rows.map(r => +r.jumlah);
      hoverIdx = -1;
      pieChart.tooltip.setActiveElements([], { x: 0, y: 0 });
      pieChart.data.labels = s.rows.map(r => r.nama);
      pieChart.data.datasets[0].data = pieData;
      pieChart.data.datasets[0].offset = pieData.map(() => 0);
      pieChart.update();

      document.getElementById('ketLegend').innerHTML = s.rows.map((r, k) => {
        const c = palette[k % palette.length];
        return `<div class="ns-legend" data-idx="${k}" style="--c:${c}">
        <span><i class="ns-dot sq" style="background:${c}"></i>${esc(r.nama)}</span>
        <b style="color:${c}">${(r.jumlah / s.total * 100).toFixed(1)}%</b></div>`;
      }).join('');
      legends = document.querySelectorAll('#ketLegend .ns-legend');
      legends.forEach(l => {
        l.addEventListener('mouseenter', () => setActive(+l.dataset.idx));
        l.addEventListener('mouseleave', () => setActive(-1));
      });
    });
  })();
</script>

<?php if ($show_modal): ?>
  <div class="modal fade" id="produksiModal" tabindex="-1" role="dialog"
  aria-labelledby="produksiModalLabel" aria-hidden="true"
  data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <form action="<?= site_url('home/set_produksi_data') ?>" method="post">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Input Tanggal Produksi & Shift</h5>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="tanggal">Tanggal Produksi</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
          </div>
          <div class="form-group">
            <label for="shift">Shift</label>
            <select name="shift" id="shift" class="form-control" required>
              <option value="">-- Pilih Shift --</option>
              <option value="1">Shift 1</option>
              <option value="2">Shift 2</option>
              <option value="3">Shift 3</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
  window.addEventListener('load', function () {
    if ($('#produksiModal').length && typeof $.fn.modal === 'function') {
      $('#produksiModal').modal('show');
    }
  });
</script>
<?php endif; ?>

<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailTitle"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span>&times;</span></button>
      </div>
      <div class="modal-body" id="detailBody"></div>
    </div>
  </div>
</div>