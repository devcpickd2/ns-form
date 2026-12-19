<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>document.documentElement.classList.add('ns-dark');</script>

<?php if ($this->session->flashdata('success_msg')): ?>
  <script>
    Swal.fire({ icon: 'success', title: 'Berhasil', text: <?= json_encode($this->session->flashdata('success_msg')); ?>, showConfirmButton: false, timer: 2000 });
  </script>
<?php endif; ?>
<?php if ($this->session->flashdata('error_msg')): ?>
  <script>
    Swal.fire({ icon: 'error', title: 'Oops!', text: <?= json_encode($this->session->flashdata('error_msg')); ?> });
  </script>
<?php endif; ?>

<?php
$bulanIndo = ['01'=>'JANUARI','02'=>'FEBRUARI','03'=>'MARET','04'=>'APRIL','05'=>'MEI','06'=>'JUNI',
'07'=>'JULI','08'=>'AGUSTUS','09'=>'SEPTEMBER','10'=>'OKTOBER','11'=>'NOVEMBER','12'=>'DESEMBER'];

$start = $start ?? date('Y-m-01');
$end   = $end   ?? date('Y-m-d');

// Tonase (slide per tahun), urut tahun lalu bulan
$tonase = is_array($tonase ?? null) ? $tonase : [];
usort($tonase, function ($a, $b) {
  return [(int)($a['tahun'] ?? 0), (int)($a['bulan'] ?? 0)] <=> [(int)($b['tahun'] ?? 0), (int)($b['bulan'] ?? 0)];
});
$tonaseSlides = [];
foreach ($tonase as $t) {
  $th  = (string) ($t['tahun'] ?? date('Y'));
  $bln = str_pad((string) ($t['bulan'] ?? '0'), 2, '0', STR_PAD_LEFT);
  if (!isset($tonaseSlides[$th])) {
    $tonaseSlides[$th] = ['judul' => $th, 'labels' => [], 'values' => [], 'bulan' => []];
  }
  $tonaseSlides[$th]['labels'][] = (int) ($t['hk'] ?? 0);
  $tonaseSlides[$th]['values'][] = (float) ($t['total'] ?? 0);
  $tonaseSlides[$th]['bulan'][]  = $bulanIndo[$bln] ?? $bln;
}
$tonaseSlides = array_values($tonaseSlides);
if (!$tonaseSlides) {
  $tonaseSlides[] = ['judul' => '-', 'labels' => [], 'values' => [], 'bulan' => []];
}

$palette = ['#553894', '#E11D48', '#F59E0B', '#0D9488', '#6F4DB8', '#3B82F6', '#DB2777', '#84CC16', '#06B6D4', '#F97316', '#9333EA', '#64748B'];
?>

<div class="container-fluid bb-dash">

  <form method="get" action="<?= site_url('home'); ?>" class="bb-bar" id="periodeForm">
    <div class="bb-seg" id="bbSeg">
      <button type="button" data-r="today">Hari Ini</button>
      <button type="button" data-r="week">7 Hari</button>
      <button type="button" data-r="month">Bulan Ini</button>
    </div>
    <div class="bb-range">
      <i class="far fa-calendar-alt"></i>
      <input type="date" name="start" value="<?= html_escape($start); ?>" class="bb-input">
      <span>–</span>
      <input type="date" name="end" value="<?= html_escape($end); ?>" class="bb-input">
    </div>
  </form>

  <div class="bb-grid">

    <!-- CARD 1: Suhu & RH -->
    <div class="bb-card">
      <div class="bb-head">
        <div class="bb-head-l">
          <i class="fas fa-chart-line bb-ico"></i>
          <div>
            <h2 class="bb-title">Suhu &amp; RH Ruang Produksi NS &amp; Gudang NS</h2>
            <p class="bb-sub" id="suhuJudul">Sensor lingkungan per jam</p>
          </div>
        </div>
        <div class="bb-head-r">
          <div class="bb-slider">
            <button type="button" class="bb-nav" id="suhuPrev" title="Sebelumnya"><i class="fas fa-chevron-left"></i></button>
            <span class="bb-counter" id="suhuCounter"></span>
            <button type="button" class="bb-nav" id="suhuNext" title="Berikutnya"><i class="fas fa-chevron-right"></i></button>
            <button type="button" class="bb-nav" id="suhuPlay" title="Putar otomatis"><i class="fas fa-play"></i></button>
          </div>
        </div>
      </div>
      <div class="bb-body">
        <div class="bb-frame"><iframe id="suhuFrame" loading="lazy"></iframe></div>
      </div>
      <div class="bb-foot">
        <div class="bb-keys">
          <span><i class="bb-dot" style="background:#73BF69"></i>Suhu Produksi</span>
          <span><i class="bb-dot" style="background:#F2CC0C"></i>Suhu Gudang FG</span>
          <span><i class="bb-dot" style="background:#5794F2"></i>Suhu Packing</span>
          <span><i class="bb-dot" style="background:#FF9830"></i>RH Produksi</span>
          <span><i class="bb-dot" style="background:#F2495C"></i>RH Gudang FG</span>
          <span><i class="bb-dot" style="background:#B877D9"></i>RH Packing</span>
        </div>
        <button type="button" class="bb-link" onclick="detailSuhu()">Lihat Detail <i class="fas fa-external-link-alt"></i></button>
      </div>
    </div>

    <!-- CARD 2: Tonase Produksi -->
    <div class="bb-card">
      <div class="bb-head">
        <div class="bb-head-l">
          <i class="fas fa-boxes bb-ico"></i>
          <div>
            <h2 class="bb-title">Tonase Produksi</h2>
            <p class="bb-sub" id="tonaseJudul">Total output per bulan</p>
          </div>
        </div>
        <div class="bb-head-r">
          <div class="bb-slider">
            <button type="button" class="bb-nav" id="tonasePrev"><i class="fas fa-chevron-left"></i></button>
            <span class="bb-counter" id="tonaseCounter"></span>
            <button type="button" class="bb-nav" id="tonaseNext"><i class="fas fa-chevron-right"></i></button>
            <button type="button" class="bb-nav" id="tonasePlay"><i class="fas fa-play"></i></button>
          </div>
          <?php if (can_access('can access tonnage')): ?>
            <a href="<?= base_url('tonase/tambah') ?>" class="bb-add"><i class="fas fa-plus"></i>Tambah</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="bb-body">
        <div class="bb-kpis">
          <div><small id="tonaseTotalLabel">Total Output</small><b><span id="tonaseTotal">0</span> <em>Ton</em></b></div>
          <div><small>Rata-rata / Bulan</small><b class="is-accent"><span id="tonaseAvg">0</span> <em>Ton</em></b></div>
          <span id="tonaseCount">0 bulan tercatat</span>
        </div>
        <div class="bb-chart" id="tonaseWrap" style="height:var(--bb-ch, 200px)">
          <canvas id="chartTonase"></canvas>
          <?php if (empty($tonase)): ?>
            <div class="bb-empty"><i class="fas fa-chart-bar"></i><span>Tidak ada data tonase</span></div>
          <?php endif; ?>
        </div>
      </div>
      <div class="bb-foot">
        <div class="bb-keys"><span><span class="bb-dash-line"></span>Garis Rata-rata</span></div>
        <button type="button" class="bb-link" onclick="detailTonase()">Lihat Detail <i class="fas fa-external-link-alt"></i></button>
      </div>
    </div>

    <!-- CARD 3: Kontaminasi Benda Asing -->
    <div class="bb-card">
      <div class="bb-head">
        <div class="bb-head-l">
          <i class="fas fa-shield-alt bb-ico"></i>
          <div>
            <h2 class="bb-title">Kontaminasi Benda Asing</h2>
            <p class="bb-sub" id="kontamJudul">-</p>
          </div>
        </div>
        <div class="bb-head-r">
          <div class="bb-slider">
            <button type="button" class="bb-nav" id="kontamPrev"><i class="fas fa-chevron-left"></i></button>
            <span class="bb-counter" id="kontamCounter"></span>
            <button type="button" class="bb-nav" id="kontamNext"><i class="fas fa-chevron-right"></i></button>
            <button type="button" class="bb-nav" id="kontamPlay"><i class="fas fa-play"></i></button>
          </div>
          <span class="bb-pill is-bad" id="kontamBadge">0 Temuan</span>
        </div>
      </div>
      <div class="bb-body">
        <div class="bb-chart" id="kontamWrap"><canvas id="kontamChart"></canvas></div>
      </div>
      <div class="bb-foot">
        <span id="kontamStatus">-</span>
        <button type="button" class="bb-link" onclick="detailKontam()">Lihat Detail <i class="fas fa-external-link-alt"></i></button>
      </div>
    </div>

    <!-- CARD 4: Ketidaksesuaian Produk -->
    <div class="bb-card">
      <div class="bb-head">
        <div class="bb-head-l">
          <i class="fas fa-chart-pie bb-ico"></i>
          <div>
            <h2 class="bb-title">Ketidaksesuaian Produk</h2>
            <p class="bb-sub" id="ketJudul">-</p>
          </div>
        </div>
        <div class="bb-head-r">
          <div class="bb-slider">
            <button type="button" class="bb-nav" id="ketPrev"><i class="fas fa-chevron-left"></i></button>
            <span class="bb-counter" id="ketCounter"></span>
            <button type="button" class="bb-nav" id="ketNext"><i class="fas fa-chevron-right"></i></button>
            <button type="button" class="bb-nav" id="ketPlay"><i class="fas fa-play"></i></button>
          </div>
          <span class="bb-pill is-plain" id="ketBadge">0 Kasus</span>
        </div>
      </div>
      <div class="bb-body">
        <div class="bb-pie" id="ketPie">
          <div class="bb-donut">
            <canvas id="ketChart"></canvas>
            <div class="bb-center"><b id="ketCenter">0</b><small>Kasus</small></div>
          </div>
          <div class="bb-list" id="ketList"></div>
        </div>
      </div>
      <div class="bb-foot">
        <span>Total: <b id="ketTotal">0 Kasus</b></span>
        <button type="button" class="bb-link" onclick="detailKet()">Lihat Detail <i class="fas fa-external-link-alt"></i></button>
      </div>
    </div>

  </div>
</div>

<script>
  Chart.defaults.color = '#4b3a7a';
  Chart.defaults.borderColor = 'rgba(85,56,148,0.10)';
  Chart.defaults.font.size = 11;
  Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const fmt = n => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 }).format(n);
  const palette = <?= json_encode($palette) ?>;
  const emptyMsg = '<p class="text-center text-muted my-4">Tidak ada data pada periode ini</p>';
  let curSuhu = 0, curKontam = 0, curKet = 0;

  // kotak membulat tanpa ctx.roundRect (aman di browser lama)
  function pillPath(ctx, x, y, w, h, r) {
    ctx.beginPath();
    ctx.moveTo(x + r, y);
    ctx.arcTo(x + w, y, x + w, y + h, r);
    ctx.arcTo(x + w, y + h, x, y + h, r);
    ctx.arcTo(x, y + h, x, y, r);
    ctx.arcTo(x, y, x + w, y, r);
    ctx.closePath();
  }

  // ---------- Panel detail ----------
  function showDetail(title, html) {
    document.getElementById('detailTitle').textContent = title;
    const body = document.getElementById('detailBody');
    body.innerHTML = html;
    body.scrollTop = 0;
    document.getElementById('detailPanel').classList.add('is-open');
    document.getElementById('detailBackdrop').classList.add('is-open');
  }
  function closeDetail() {
    document.getElementById('detailPanel').classList.remove('is-open');
    document.getElementById('detailBackdrop').classList.remove('is-open');
  }
  window.addEventListener('load', function () {
    ['detailBackdrop', 'detailPanel'].forEach(id => document.body.appendChild(document.getElementById(id)));
    document.getElementById('detailBackdrop').addEventListener('click', closeDetail);
    document.getElementById('detailClose').addEventListener('click', closeDetail);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDetail(); });
  });

  // ---------- Periode ----------
  (function () { try {
    const form = document.getElementById('periodeForm');
    const inputs = form.querySelectorAll('.bb-input');
    const pad = n => String(n).padStart(2, '0');
    const ymd = d => d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    const now = new Date();
    const ranges = {
      today: [ymd(now), ymd(now)],
      week:  [ymd(new Date(now.getFullYear(), now.getMonth(), now.getDate() - 6)), ymd(now)],
      month: [ymd(new Date(now.getFullYear(), now.getMonth(), 1)), ymd(now)]
    };
    const cur = [<?= json_encode($start) ?>, <?= json_encode($end) ?>];

    document.querySelectorAll('#bbSeg button').forEach(b => {
      const r = ranges[b.dataset.r];
      b.classList.toggle('is-active', r[0] === cur[0] && r[1] === cur[1]);
      b.addEventListener('click', () => { inputs[0].value = r[0]; inputs[1].value = r[1]; form.submit(); });
    });

    let t;
    inputs.forEach(inp => inp.addEventListener('change', () => {
      clearTimeout(t);
      if (inp.value) t = setTimeout(() => form.submit(), 800);
    }));

    if (window.flatpickr) {
      const bln = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
      const hr = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
      flatpickr('#periodeForm .bb-input', {
        dateFormat: 'Y-m-d', altInput: true, altFormat: 'j M Y', disableMobile: true,
        locale: { firstDayOfWeek: 1,
          months: { longhand: bln, shorthand: bln.map(b => b.slice(0, 3)) },
          weekdays: { longhand: hr, shorthand: hr.map(h => h.slice(0, 3)) } }
        });
    }
  } catch (e) { console.error('Periode:', e); } })();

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
    if (total < 2) ['Prev', 'Next', 'Play', 'Counter'].forEach(s => el(s).style.display = 'none');
    if (total > 0) go(0);
  }

  // ---------- Donut + daftar berbar ----------
  function makeDonut(canvasId) {
    return new Chart(document.getElementById(canvasId), {
      type: 'doughnut',
      data: { labels: [], datasets: [{ data: [], backgroundColor: [], borderWidth: 3, borderColor: '#fff', hoverOffset: 6 }] },
      options: {
        responsive: true, maintainAspectRatio: false, cutout: '68%',
        animation: { duration: 600, easing: 'easeOutQuart' },
        layout: { padding: 6 },
        plugins: {
          legend: { display: false },
          tooltip: { enabled: true, backgroundColor: 'rgba(38,22,74,.95)', padding: 10, cornerRadius: 8, displayColors: false,
            callbacks: { label: c => ' ' + c.label + ': ' + c.parsed } }
          }
        }
      });
  }

  function fillDonut(chart, listId, rows, total, unit) {
    const has = total > 0;
    chart.data.labels = has ? rows.map(r => r.n) : ['-'];
    chart.data.datasets[0].data = has ? rows.map(r => r.v) : [1];
    chart.data.datasets[0].backgroundColor = has ? rows.map((_, k) => palette[k % palette.length]) : ['#ECE8F4'];
    chart.options.plugins.tooltip.enabled = has;
    chart.update();

    const list = document.getElementById(listId);
    if (!has) {
      list.innerHTML = '<div class="bb-empty"><i class="fas fa-check-circle"></i><span>Tidak ada data pada bulan ini</span></div>';
      return;
    }
    list.innerHTML = rows.map((r, k) => {
      const c = palette[k % palette.length], pct = r.v / total * 100;
      return `<div class="bb-item" data-idx="${k}" style="--c:${c}">
        <span class="n">${esc(r.n)}</span><span class="v">${r.v} ${unit}</span>
      <span class="t"><i style="width:${pct}%"></i></span><span class="p">${pct.toFixed(1)}%</span></div>`;
    }).join('');
    list.querySelectorAll('.bb-item').forEach(it => {
      it.addEventListener('mouseenter', () => {
        chart.setActiveElements([{ datasetIndex: 0, index: +it.dataset.idx }]);
        chart.tooltip.setActiveElements([{ datasetIndex: 0, index: +it.dataset.idx }], { x: 0, y: 0 });
        chart.update('none');
      });
      it.addEventListener('mouseleave', () => {
        chart.setActiveElements([]); chart.tooltip.setActiveElements([], { x: 0, y: 0 }); chart.update('none');
      });
    });
  }

  // ---------- Suhu (Grafana, slide per hari) ----------
  (function () { try {
    const suhuDays = <?= json_encode($suhu_days ?? []) ?>;
    const suhuSlides = <?= json_encode($suhu_slides ?? []) ?>;
    const suhuKeys = ['suhu_produksi', 'suhu_gudang', 'suhu_packing', 'rh_produksi', 'rh_gudang', 'rh_packing'];
    const STD = [[20,30],[28,36],[20,30],[40,70],[40,80],[40,70]];
    const LABELS = ['Suhu Ruang Produksi','Suhu Gudang FG','Suhu Area Packing','RH Ruang Produksi','RH Gudang FG','RH Area Packing'];
    const isOut = (di, v) => v != null && (v < STD[di][0] || v > STD[di][1]);
    const list = Array.isArray(suhuSlides) ? suhuSlides : Object.values(suhuSlides || {});
    const ok = x => x && Array.isArray(x.labels) && x.labels.length;

    function slideFor(day, idx) {
      if (ok(list[idx])) return list[idx];
      return list.find(x => ok(x) && ((day.tanggal && x.tanggal === day.tanggal) || (x.judul && x.judul === day.judul))) || list[idx];
    }

    window.detailSuhu = function () {
      const day = suhuDays[curSuhu] || {};
      const s = slideFor(day, curSuhu);
      const title = 'Suhu & RH · ' + (day.judul || '');
      if (!ok(s)) return showDetail(title, '<p class="text-center text-muted my-4">Tidak ada data suhu untuk hari ini.</p>');
      const head = LABELS.map((l, di) => `<th>${l}<br>(${di < 3 ? '°C' : '%'})</th>`).join('');
      const rows = s.labels.map((t, r) => {
        const tds = suhuKeys.map((k, di) => {
          const v = (s[k] || [])[r];
          if (v === null || v === undefined || v === '') return '<td>-</td>';
          return isOut(di, +v) ? `<td class="text-danger font-weight-bold">${esc(v)}</td>` : `<td>${esc(v)}</td>`;
        }).join('');
        return `<tr><td>${esc(t)}</td>${tds}</tr>`;
      }).join('');
      showDetail(title,
        `<div class="table-responsive"><table class="table text-center"><thead><tr><th>Pukul</th>${head}</tr></thead><tbody>${rows}</tbody></table></div>
        <small class="text-muted">Angka merah = di luar standar</small>`);
    };

    makeSlider('suhu', suhuDays.length, function (i) {
      curSuhu = i;
      document.getElementById('suhuFrame').src = suhuDays[i].url;
      document.getElementById('suhuJudul').textContent = 'Sensor lingkungan per jam · ' + suhuDays[i].judul;
    });
  } catch (e) { console.error('Suhu:', e); } })();

  // ---------- Tonase (slide per tahun) ----------
  (function () { try {
    const slides = <?= json_encode($tonaseSlides) ?>;
    let labels = [], values = [], bulan = [], avg = 0, tahun = '';
    const colors = [['#f43f5e','#e11d48'],['#fb923c','#ea580c'],['#a3e635','#65a30d'],['#22d3ee','#0891b2'],['#4ade80','#16a34a'],['#facc15','#ca8a04'],
    ['#c084fc','#9333ea'],['#60a5fa','#2563eb'],['#34d399','#059669'],['#f472b6','#db2777'],['#fbbf24','#d97706'],['#f97316','#c2410c']];
    const rgba = (hex, a) => { const n = parseInt(hex.slice(1), 16); return `rgba(${n >> 16 & 255},${n >> 8 & 255},${n & 255},${a})`; };

    // gradien aman: kalau ukuran chart belum siap, pakai warna solid
    // gradien aman: tahan terhadap dataIndex kosong dan ukuran chart yang belum siap
    const barFill = c => {
      const idx = Number.isInteger(c.dataIndex) ? c.dataIndex : 0;
      const col = colors[idx % colors.length];
      const a = c.chart && c.chart.chartArea;
      if (!Number.isInteger(c.dataIndex) || !a || !isFinite(a.top) || !isFinite(a.bottom) || a.bottom <= a.top) return col[0];
      try {
        const g = c.chart.ctx.createLinearGradient(0, a.top, 0, a.bottom);
        g.addColorStop(0, rgba(col[0], 1)); g.addColorStop(1, rgba(col[1], .85));
        return g;
      } catch (e) { return col[0]; }
    };

    const tonasePlugin = {
      id: 'tonasePlugin',
      afterDatasetsDraw(chart) {
        const { ctx, chartArea: a, scales: { y } } = chart;
        const bars = chart.getDatasetMeta(0).data;
        if (!a || !y) return;
        ctx.save();
        if (values.length && avg) {
          const ay = y.getPixelForValue(avg);
          if (isFinite(ay)) {
            ctx.setLineDash([6, 5]); ctx.strokeStyle = '#7B4CE2'; ctx.lineWidth = 1.2;
            ctx.beginPath(); ctx.moveTo(a.left, ay); ctx.lineTo(a.right, ay); ctx.stroke();
            ctx.setLineDash([]);
          }
        }
        ctx.font = '700 11px "Plus Jakarta Sans", sans-serif';
        ctx.fillStyle = '#26164A'; ctx.textAlign = 'center'; ctx.textBaseline = 'bottom';
        bars.forEach((bar, i) => {
          if (values[i] === undefined || !isFinite(bar.y)) return;
          const lift = 8 * ((chart.$pop && chart.$pop.cur[i]) || 0);
          ctx.fillText(fmt(values[i]), bar.x, bar.y - 5 - lift);
        });
        ctx.restore();
      }
    };

    const barPop = {
      id: 'barPop',
      afterUpdate(chart) { if (chart.$pop) { chart.$pop.cur = []; chart.$pop.tgt = -1; } },
      afterEvent(chart, args) {
        const e = args.event;
        const st = chart.$pop || (chart.$pop = { cur: [], tgt: -1, raf: 0 });
        let tgt = -1;
        if (e.type !== 'mouseout') {
          const hit = chart.getElementsAtEventForMode(e, 'nearest', { intersect: true }, false);
          if (hit.length) tgt = hit[0].index;
        }
        chart.canvas.style.cursor = tgt >= 0 ? 'pointer' : '';
        if (tgt === st.tgt) return;
        st.tgt = tgt;
        if (st.raf) return;
        const step = () => {
          let busy = false;
          for (let i = 0; i < chart.data.labels.length; i++) {
            const goal = i === st.tgt ? 1 : 0;
            const c = st.cur[i] || 0;
            st.cur[i] = Math.abs(goal - c) < .01 ? goal : c + (goal - c) * .22;
            if (st.cur[i] !== goal) busy = true;
          }
          chart.draw();
          st.raf = busy ? requestAnimationFrame(step) : 0;
        };
        st.raf = requestAnimationFrame(step);
      },
      afterDatasetsDraw(chart) {
        const st = chart.$pop;
        if (!st) return;
        const ctx = chart.ctx, meta = chart.getDatasetMeta(0);
        st.cur.forEach((p, i) => {
          const bar = meta.data[i];
          if (!p || !bar) return;
          const { x, y, base, width } = bar.getProps(['x', 'y', 'base', 'width'], true);
          if (![x, y, base, width].every(isFinite)) return;
          const w = width + 6 * p;
          const top = Math.min(y, base) - 8 * p;
          const h = Math.abs(base - y) + 8 * p;
          const col = colors[i % colors.length];
          const g = ctx.createLinearGradient(0, top, 0, top + h);
          g.addColorStop(0, rgba(col[0], 1));
          g.addColorStop(1, rgba(col[1], .9));
          ctx.save();
          ctx.shadowColor = 'rgba(52, 31, 99, ' + (.4 * p) + ')';
          ctx.shadowBlur = 18 * p;
          ctx.shadowOffsetY = 8 * p;
          ctx.fillStyle = g;
          pillPath(ctx, x - w / 2, top, w, h, Math.min(8, w / 2, h / 2));
          ctx.fill();
          ctx.restore();
        });
      }
    };
    
    const chartT = new Chart(document.getElementById('chartTonase'), {
      type: 'bar',
      plugins: [barPop, tonasePlugin],
      data: { labels: [], datasets: [{ label: 'Tonase (Ton)', data: [], backgroundColor: barFill, hoverBackgroundColor: barFill, borderRadius: 8, borderSkipped: false, maxBarThickness: 64 }] },
      options: {
        responsive: true, maintainAspectRatio: false,
        layout: { padding: { top: 22, right: 4 } },
        animation: { duration: 900, easing: 'easeOutQuart' },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: 'rgba(38,22,74,.95)', padding: 10, cornerRadius: 8, displayColors: false,
            callbacks: {
              title: c => bulan[c[0].dataIndex] + ' · ' + labels[c[0].dataIndex] + ' HK',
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
          x: { grid: { display: false }, ticks: { font: { size: 11, weight: '700' } } },
          y: { beginAtZero: true, border: { display: false }, grid: { color: 'rgba(85,56,148,.08)' }, ticks: { callback: v => fmt(v) } }
        }
      }
    });

    window.detailTonase = function () {
      if (!values.length) return showDetail('Tonase Produksi', emptyMsg);
      const max = Math.max(...values);
      const sum = values.reduce((a, b) => a + b, 0);
      const rows = values.map((v, i) => {
        const col = colors[i % colors.length];
        return `<tr><td><i class="bb-sq" style="background:${col[0]}"></i>${esc(bulan[i])} ${esc(tahun)}</td><td class="text-center">${esc(labels[i])}</td>
          <td class="text-right font-weight-bold">${fmt(v)} Ton</td>
        <td><div class="bb-cmp"><i style="width:${max ? v / max * 100 : 0}%;background:${col[0]}"></i></div></td></tr>`;
      }).join('');
      showDetail('Tonase Produksi · Tahun ' + tahun,
        `<div class="bb-chips"><span>Total<b>${fmt(sum)} Ton</b></span><span>Rata-rata<b>${fmt(avg)} Ton</b></span><span>Jumlah bulan<b>${values.length}</b></span></div>
        <div class="table-responsive"><table class="table"><thead><tr><th>Bulan</th><th class="text-center">Hari Kerja</th><th class="text-right">Tonase</th><th>Perbandingan</th></tr></thead><tbody>${rows}</tbody></table></div>`);
    };

    makeSlider('tonase', slides.length, function (i) {
      const s = slides[i];
      labels = s.labels; values = s.values; bulan = s.bulan; tahun = s.judul;
      const sum = values.reduce((a, b) => a + b, 0);
      avg = values.length ? sum / values.length : 0;

      // angka KPI diisi lebih dulu supaya tampil walau chart bermasalah
      document.getElementById('tonaseJudul').textContent = 'Total output per bulan · Tahun ' + tahun;
      document.getElementById('tonaseTotalLabel').textContent = 'Total Output ' + tahun;
      document.getElementById('tonaseTotal').textContent = fmt(sum);
      document.getElementById('tonaseAvg').textContent = fmt(avg);
      document.getElementById('tonaseCount').textContent = values.length + ' bulan tercatat';

      chartT.data.labels = bulan.map(b => b.slice(0, 3));
      chartT.data.datasets[0].data = values;
      chartT.update();
    });
  } catch (e) {
    console.error('Tonase:', e);
    const w = document.getElementById('tonaseWrap');
    if (w) w.insertAdjacentHTML('beforeend', '<div class="bb-empty"><i class="fas fa-exclamation-triangle"></i><span>Chart tonase gagal: ' + esc(e.message) + '</span></div>');
  } })();

  // ---------- Kontaminasi benda asing ----------
  (function () { try {
    const slides = <?= json_encode($kontam_slides ?? []) ?>;
    let detailK = {};
    const ctxK = document.getElementById('kontamChart').getContext('2d');
    const grad = ctxK.createLinearGradient(0, 0, 0, 260);
    grad.addColorStop(0, 'rgba(111,77,184,0.32)');
    grad.addColorStop(1, 'rgba(111,77,184,0)');

    const crosshair = {
      id: 'crosshair',
      afterDatasetsDraw(chart) {
        const act = chart.tooltip && chart.tooltip.getActiveElements();
        if (!act || !act.length) return;
        const x = act[0].element.x, { top, bottom } = chart.chartArea, ctx = chart.ctx;
        ctx.save();
        ctx.setLineDash([4, 4]); ctx.strokeStyle = 'rgba(85,56,148,.35)'; ctx.lineWidth = 1;
        ctx.beginPath(); ctx.moveTo(x, top); ctx.lineTo(x, bottom); ctx.stroke();
        ctx.restore();
      }
    };

    const kontamPlugin = {
      id: 'kontamPlugin',
      afterDatasetsDraw(chart) {
        const { ctx, chartArea: a } = chart;
        const vals = chart.data.datasets[0].data;
        const pts = chart.getDatasetMeta(0).data;
        const max = Math.max(0, ...vals);
        ctx.save();
        if (max === 0) {
          ctx.font = '600 12px "Plus Jakarta Sans", sans-serif';
          ctx.fillStyle = '#a99bc9'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
          ctx.fillText('✓ Tidak ada temuan pada bulan ini', (a.left + a.right) / 2, (a.top + a.bottom) / 2 - 10);
        } else {
          const p = pts[vals.indexOf(max)];
          if (p) {
            const txt = 'Puncak ' + max;
            ctx.font = '700 10px "Plus Jakarta Sans", sans-serif';
            const w = ctx.measureText(txt).width + 14;
            const x = Math.min(Math.max(p.x, a.left + w / 2), a.right - w / 2);
            ctx.fillStyle = '#fb7185';
            pillPath(ctx, x - w / 2, p.y - 30, w, 18, 9); ctx.fill();
            ctx.fillStyle = '#fff'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
            ctx.fillText(txt, x, p.y - 21);
          }
        }
        ctx.restore();
      }
    };

    const chartK = new Chart(ctxK, {
      type: 'line',
      plugins: [crosshair, kontamPlugin],
      data: { labels: [], datasets: [{
        label: 'Temuan Kontaminasi', data: [], fill: true, borderColor: '#6F4DB8', backgroundColor: grad,
        borderWidth: 2.5, tension: 0.35,
        pointRadius: c => (c.raw > 0 ? 5 : 2), pointHoverRadius: 8,
        pointBackgroundColor: c => (c.raw > 0 ? '#fb7185' : '#A58BDB'),
        pointBorderColor: c => (c.raw > 0 ? '#fff' : '#553894'),
      }] },
      options: {
        responsive: true, maintainAspectRatio: false,
        layout: { padding: { top: 30, right: 8 } },
        animation: {
          duration: 900,
          easing: 'easeOutQuart',
        // batang naik bergantian dari kiri ke kanan
          delay: (ctx) => (ctx.type === 'data' && ctx.mode === 'default') ? ctx.dataIndex * 60 : 0
        },
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: 'rgba(38,22,74,.95)', padding: 12, cornerRadius: 10, displayColors: false,
            titleFont: { size: 13, weight: '700' },
            callbacks: {
              title: c => 'Tanggal ' + c[0].label,
              label: c => detailK[parseInt(c.label)] || ['✓ Tidak ada temuan']
            }
          }
        },
        scales: {
          x: { grid: { display: false }, ticks: { font: { size: 10 } } },
          y: { beginAtZero: true, suggestedMax: 10, ticks: { stepSize: 2 }, grid: { color: 'rgba(85,56,148,.08)' }, border: { display: false } }
        }
      }
    });

    window.detailKontam = function () {
      const s = slides[curKontam];
      if (!s || !(s.rows || []).length) return showDetail('Kontaminasi Benda Asing', emptyMsg);
      const rows = s.rows.map(r =>
    `<tr><td>${esc(r.tanggal)}</td><td>${esc(r.nama_produk)}</td><td>${esc(r.jenis_kontaminasi)}</td><td class="text-center">${esc(r.jumlah_temuan)}</td></tr>`
  ).join('');
      showDetail('Kontaminasi Benda Asing · ' + s.judul,
        `<div class="bb-chips"><span>Total<b>${esc(s.total)} Temuan</b></span><span>Target<b>0</b></span></div>
        <div class="table-responsive"><table class="table"><thead><tr><th>Tanggal</th><th>Produk</th><th>Jenis</th><th class="text-center">Temuan</th></tr></thead><tbody>${rows}</tbody></table></div>`);
    };

    makeSlider('kontam', slides.length, function (i) {
      curKontam = i;
      const s = slides[i];
      const data = Array(+s.hari || 0).fill(0);
      detailK = {};
      (s.rows || []).forEach(item => {
        const t = parseInt(item.tanggal.split('-')[2]);
        const n = parseInt(item.jumlah_temuan) || 0;
        if (t >= 1 && t <= data.length) data[t - 1] += n;
        (detailK[t] = detailK[t] || []).push(`${n} - ${item.nama_produk} (${item.jenis_kontaminasi})`);
      });
      chartK.data.labels = Array.from({ length: data.length }, (_, d) => String(d + 1));
      chartK.data.datasets[0].data = data;
      chartK.update();

      const total = +s.total || 0;
      document.getElementById('kontamJudul').textContent = 'Tren kejadian · ' + s.judul;
      const badge = document.getElementById('kontamBadge');
      badge.className = 'bb-pill ' + (total > 0 ? 'is-bad' : 'is-live');
      badge.innerHTML = (total > 0 ? '<i class="fas fa-exclamation-circle"></i> ' : '<i class="fas fa-check-circle"></i> ') + total + ' Temuan';
      const st = document.getElementById('kontamStatus');
      st.className = total > 0 ? 'is-bad' : 'is-good';
      st.textContent = total > 0 ? 'Zero Tolerance Not Achieved' : 'Zero Tolerance Achieved';
    });
  } catch (e) { console.error('Kontaminasi:', e); } })();

  // ---------- Ketidaksesuaian produk ----------
  (function () { try {
    const slides = <?= json_encode($ket_slides ?? []) ?>;
    const chart = makeDonut('ketChart');

    window.detailKet = function () {
      const s = slides[curKet];
      if (!s || !(s.rows || []).length) return showDetail('Ketidaksesuaian Produk', emptyMsg);
      const rows = s.rows.map((k, i) =>
    `<tr><td>${i + 1}</td><td>${esc(k.nama)}</td><td class="text-center">${esc(k.jumlah)}</td><td class="text-center">${(k.jumlah / s.total * 100).toFixed(1)}%</td></tr>`
  ).join('');
      showDetail('Ketidaksesuaian Produk · ' + s.judul,
        `<div class="bb-chips"><span>Total evaluasi<b>${s.total} Kasus</b></span><span>Kategori<b>${s.rows.length}</b></span></div>
        <div class="table-responsive"><table class="table"><thead><tr><th>No</th><th>Kategori</th><th class="text-center">Kasus</th><th class="text-center">Persentase</th></tr></thead><tbody>${rows}</tbody></table></div>`);
    };

    makeSlider('ket', slides.length, function (i) {
      curKet = i;
      const s = slides[i];
      const rows = (s.rows || []).map(r => ({ n: r.nama, v: +r.jumlah }));
      fillDonut(chart, 'ketList', rows, +s.total || 0, 'kasus');
      document.getElementById('ketJudul').textContent = 'Distribusi rasio kategori reject · ' + s.judul;
      document.getElementById('ketCenter').textContent = s.total;
      document.getElementById('ketBadge').textContent = s.total + ' Kasus';
      document.getElementById('ketTotal').textContent = s.total + ' Kasus';
    });
  } catch (e) { console.error('Ketidaksesuaian:', e); } })();
</script>

<?php if (!empty($show_modal)): ?>
  <div class="modal fade" id="produksiModal" tabindex="-1" role="dialog" aria-labelledby="produksiModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
      <form action="<?= site_url('home/set_produksi_data') ?>" method="post">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="produksiModalLabel">Input Tanggal Produksi &amp; Shift</h5>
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
      if (window.jQuery && $('#produksiModal').length && typeof $.fn.modal === 'function') $('#produksiModal').modal('show');
    });
  </script>
<?php endif; ?>

<div class="bb-panel-backdrop" id="detailBackdrop"></div>
<aside class="bb-panel" id="detailPanel" aria-hidden="true">
  <div class="bb-panel-head">
    <h5 id="detailTitle"></h5>
    <button type="button" class="bb-panel-close" id="detailClose" aria-label="Tutup">&times;</button>
  </div>
  <div class="bb-panel-body" id="detailBody"></div>
</aside>