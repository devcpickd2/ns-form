<div class="container-fluid">
  <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Pemeriksaan Metal Detector</h1>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="<?= base_url('metal') ?>" class="text-white">
          <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Metal Detector
        </a>
      </li>
      <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
    </ol>
  </nav>

  <?php
  $produksi_input = $this->session->userdata('produksi_input');
  $tanggal = set_value('date_metal', isset($produksi_input['tanggal']) ? $produksi_input['tanggal'] : date("Y-m-d"));
  $shift = set_value('shift', isset($produksi_input['shift']) ? $produksi_input['shift'] : '');
  $deteksi = [
    'fe' => 'Deteksi Fe',
    'nonfe' => 'Deteksi Non Fe',
    'sus' => 'Deteksi SUS 316'
  ]; 
  ?>

  <div class="card form-card mb-4">
    <div class="card-body">
      <form method="post" action="<?= base_url('metal/tambah'); ?>">

        <!-- Informasi Pemeriksaan -->
        <div class="form-section">
          <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
          <div class="form-row">
            <div class="col-md-3 mb-3">
              <label>Tanggal</label>
              <input type="date" name="date_metal" class="form-control <?= form_error('date_metal') ? 'is-invalid' : '' ?>" value="<?= $tanggal ?>">
              <div class="invalid-feedback <?= form_error('date_metal') ? 'd-block' : '' ?>"><?= form_error('date_metal') ?></div>
            </div>
            <div class="col-md-3 mb-3">
              <label>Shift</label>
              <select name="shift" class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>">
                <option disabled <?= empty($shift) ? 'selected' : '' ?>>Pilih Shift</option>
                <option value="1" <?= $shift == '1' ? 'selected' : '' ?>>Shift 1</option>
                <option value="2" <?= $shift == '2' ? 'selected' : '' ?>>Shift 2</option>
                <option value="3" <?= $shift == '3' ? 'selected' : '' ?>>Shift 3</option>
              </select>
              <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
            </div>
            <div class="col-md-3 mb-3">
              <label>Pukul</label>
              <input type="time" name="time" class="form-control <?= form_error('time') ? 'is-invalid' : '' ?>" value="<?= set_value('time', date('H:i')) ?>">
              <div class="invalid-feedback <?= form_error('time') ? 'd-block' : '' ?>"><?= form_error('time') ?></div>
            </div>
            <div class="col-md-3 mb-3">
              <label>No. Program</label>
              <input type="text" name="no_program" class="form-control <?= form_error('no_program') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('no_program')) ?>">
              <div class="invalid-feedback <?= form_error('no_program') ? 'd-block' : '' ?>"><?= form_error('no_program') ?></div>
            </div>
          </div>
        </div>

        <!-- Produk -->
        <div class="form-section">
          <div class="form-section__title"><i class="fas fa-box-open"></i> Produk</div>

          <div class="alert alert-warning small py-2 mb-3">
            Kode produksi diambil dari data <i>Verifikasi Proses Produksi</i>, <i>Proses Pengemasan</i>, dan <i>Giling Lada</i>. <br>Pilih <u>Nama Produk</u> lalu <u>Kode Produksi</u> sesuai data yang ada atau input manual <u>Kode Produksi</u> untuk batch kode yang belum selesai diperiksa.
          </div>

          <div class="form-row">
            <div class="col-md-6 mb-3">
              <label>Nama Produk</label>
              <div class="position-relative select-search" id="wrap_nama_produk">
                <input type="text" class="form-control bg-white select-display <?= form_error('nama_produk') ? 'is-invalid' : '' ?>" placeholder="Pilih Nama Produk" readonly style="cursor:pointer" value="<?= html_escape(set_value('nama_produk')) ?>">
                <input type="hidden" name="nama_produk" id="nama_produk" value="<?= html_escape(set_value('nama_produk')) ?>">
                <div class="select-panel border rounded bg-white shadow-sm position-absolute w-100 p-2" style="z-index:1000;display:none;">
                  <input type="text" class="form-control form-control-sm mb-2 select-search-box" placeholder="Cari..." autocomplete="off">
                  <div class="list-group select-list" style="max-height:200px;overflow-y:auto;"></div>
                </div>
              </div>
              <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
            </div>
            <div class="col-md-6 mb-3">
              <label>Kode Produksi</label>
              <div class="position-relative select-search" id="wrap_kode_produksi">
                <input type="text" class="form-control bg-white select-display <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" placeholder="Pilih Kode Produksi" readonly style="cursor:pointer" value="<?= html_escape(set_value('kode_produksi')) ?>">
                <input type="hidden" name="kode_produksi" id="kode_produksi" value="<?= html_escape(set_value('kode_produksi')) ?>">
                <div class="select-panel border rounded bg-white shadow-sm position-absolute w-100 p-2" style="z-index:1000;display:none;">
                  <input type="text" class="form-control form-control-sm mb-2 select-search-box" placeholder="Cari..." autocomplete="off">
                  <div class="list-group select-list" style="max-height:200px;overflow-y:auto;"></div>
                </div>
              </div>
              <div class="invalid-feedback <?= form_error('kode_produksi') ? 'd-block' : '' ?>"><?= form_error('kode_produksi') ?></div>
            </div>
          </div>
        </div>

        <!-- Standar -->
        <div class="form-section">
          <div class="form-section__title"><i class="fas fa-ruler"></i> Standar</div>
          <div class="form-row">
           <div class="col-md-4 mb-3 text-center">
            <label><strong>Fe</strong></label>
            <select name="std_fe" class="form-control text-center">
              <option value="1.5" <?= set_value('std_fe') == '1.5' ? 'selected' : '' ?>>1.5</option>
              <option value="2.0" <?= set_value('std_fe') == '2.0' ? 'selected' : '' ?>>2.0</option>
            </select>
          </div>
          <div class="col-md-4 mb-3 text-center">
            <label><strong>Non Fe</strong></label>
            <input type="text" readonly class="form-control text-center" name="std_nonfe" value="2.0">
          </div>
          <div class="col-md-4 mb-3 text-center">
            <label><strong>SUS 316</strong></label>
            <input type="text" readonly class="form-control text-center" name="std_sus316" value="2.5">
          </div>
        </div>
      </div>

      <!-- Hasil Deteksi -->
      <div class="form-section">
        <div class="form-section__title"><i class="fas fa-magnet"></i> Hasil Deteksi</div>
        <div class="table-responsive">
          <table class="table table-bordered mb-0 text-center">
            <thead>
              <tr>
                <th></th>
                <th>Depan</th>
                <th>Tengah</th>
                <th>Belakang</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($deteksi as $key => $label): ?>
                <tr>
                  <td class="text-left font-weight-bold"><?= $label ?></td>
                  <?php foreach (['d', 't', 'b'] as $pos): ?>
                    <td>
                      <input type="checkbox" style="width:22px;height:22px;" name="<?= $key . '_' . $pos ?>" value="terdeteksi" <?= set_value($key . '_' . $pos) == 'terdeteksi' ? 'checked' : '' ?>>
                    </td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="form-row">
        <div class="col-md-6 mb-3">
          <label>Keterangan</label>
          <textarea name="keterangan" class="form-control" rows="2" placeholder="Opsional..."><?= set_value('keterangan') ?></textarea>
        </div>
        <div class="col-md-6 mb-3">
          <label>Catatan</label>
          <textarea name="catatan_metal" class="form-control" rows="2" placeholder="Opsional..."><?= set_value('catatan_metal') ?></textarea>
        </div>
      </div>

      <div class="form-actions text-left">
        <button type="submit" class="btn btn-success px-4">
          <i class="fa fa-save"></i> Simpan
        </button>
        <a href="<?= base_url('metal') ?>" class="btn btn-danger px-4">
          <i class="fa fa-times"></i> Batal
        </a>
      </div>
    </form>
  </div>
</div>
</div>

<script>

  const dataProduk = <?= json_encode($data_produk) ?>;
  const dataLada = <?= json_encode($data_lada ?? []) ?>;
  const dataMetal = <?= json_encode($metal) ?>;

  const MANUAL_KODE = '__INPUT_MANUAL__';

  const NAMA_PRODUK_LADA = 'Lada Putih Giling';

// Bersihkan spasi dan hilangkan nama produk duplikat
  const namaProduk = [
    ...new Set(
      Object.keys(dataProduk).map(function(nama) {
        return nama.trim();
      })
      )
  ];

// Tambahkan Lada Putih Giling hanya jika belum tersedia
  if (!namaProduk.some(nama => nama.toLowerCase() === NAMA_PRODUK_LADA.toLowerCase())) {
    namaProduk.push(NAMA_PRODUK_LADA);
  }

  let kodeProduksi = [];

  function kodeSudahDigunakan(nama, kode) {
    return dataMetal.some(function(item) {
      return item.nama_produk === nama &&
      item.kode_produksi === kode;
    });
  }

  function loadKode(nama) {
    let kode = nama.trim().toLowerCase() === NAMA_PRODUK_LADA.toLowerCase()
    ? dataLada
    : (dataProduk[nama] || []);

    kodeProduksi = kode.filter(function(kode) {
      return !kodeSudahDigunakan(nama, kode);
    });
  }
  
// SELECT SEARCH
  function initSelectSearch(wrapSelector, getOptions, emptyMessage, onSelect) {
    const $wrap = $(wrapSelector);
    const $display = $wrap.find('.select-display');
    const $hidden = $wrap.find('input[type=hidden]');
    const $panel = $wrap.find('.select-panel');
    const $search = $wrap.find('.select-search-box');
    const $list = $wrap.find('.select-list');

    function render() {
      const keyword = ($search.val() || '').toLowerCase();

      const options = getOptions().filter(function(o) {
        const label = o === MANUAL_KODE ? 'Input Manual' : String(o);
        return label.toLowerCase().includes(keyword);
      });

      $list.empty();

      if (!options.length) {
        $list.append($('<div>', {
          class: 'list-group-item text-muted small',
          text: getOptions().length ? 'Data tidak ditemukan' : emptyMessage
        }));
        return;
      }

      options.forEach(function(o) {
        const $button = $('<button>', {
          type: 'button',
          class: 'list-group-item list-group-item-action'
        }).attr('data-value', o);

        if (o === MANUAL_KODE) {
          $button.append($('<i>', {
            class: 'fas fa-keyboard mr-2'
          }));
          $button.append('Input Manual');
        } else {
          $button.text(o);
        }

        $list.append($button);
      });
    }

    function open() {
      $search.val('');
      render();
      $panel.show();
      $search.trigger('focus');
    }

    function close() {
      $panel.hide();
      $search.val('');
    }

    $display.on('click', function() {
      if (!$display.prop('readonly')) return;

      $panel.is(':visible') ? close() : open();
    });

    $search.on('input', render);

    $list.on('click', 'button[data-value]', function() {
      const value = $(this).attr('data-value');

      close();

      if (value === MANUAL_KODE) {
        $display
        .val('')
        .prop('readonly', false)
        .attr('placeholder', 'Input kode produksi manual')
        .removeClass('is-invalid');

        $hidden.val('');
        $display.trigger('focus');
        return;
      }

      $display
      .val(value)
      .prop('readonly', true)
      .attr('placeholder', 'Pilih Kode Produksi')
      .removeClass('is-invalid');

      $hidden.val(value);

      if (onSelect) onSelect(value);
    });

    $(document).on('click', function(e) {
      if (!$(e.target).closest(wrapSelector).length) close();
    });

    return {
      clear: function() {
        $display
        .val('')
        .prop('readonly', true)
        .attr('placeholder', 'Pilih Kode Produksi');

        $hidden.val('');
      }
    };
  }

// KODE PRODUKSI
  const kodeField = initSelectSearch(
    '#wrap_kode_produksi',
    function() {
     return [MANUAL_KODE, ...kodeProduksi];
   },
   'Pilih nama produk terlebih dahulu'
 );

// Sinkronisasi input manual
  $('#wrap_kode_produksi .select-display').on('input', function() {
    $('#kode_produksi').val($(this).val());
  });

// NAMA PRODUK
  initSelectSearch(
    '#wrap_nama_produk',
    function() {
      return namaProduk;
    },
    'Tidak ada data produk',
    function(nama) {
      loadKode(nama);
      kodeField.clear();
    }
  );

// Pulihkan data jika validasi gagal
  const namaAwal = $('#nama_produk').val();

  if (namaAwal) {
    loadKode(namaAwal);
  }

</script>