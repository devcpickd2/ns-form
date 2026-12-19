<?php
// MODE AUDIT: tampilan dibuat seperti edit biasa
$is_audit = (int) $metal->is_audit === 1 && !is_mode_audit();
?><div class="container-fluid">
  <?php if ($is_audit): ?>
    <div class="audit-banner-container container-fluid px-0">
      <div class="alert audit-banner mb-3 d-flex align-items-center justify-content-between flex-wrap">
        <div class="d-flex align-items-center">
          <div class="audit-banner-icon rounded-circle bg-white d-flex align-items-center justify-content-center mr-3 shadow-sm">
            <i class="fas fa-user-shield"></i>
          </div>
          <div>
            <h5 class="audit-banner-title">
              <i class="fas fa-edit mr-1"></i>
              MODE EDIT DATA AUDIT
            </h5>
            <small class="audit-banner-text">
              Anda sedang mengedit salinan data khusus untuk keperluan <strong>Audit QC System</strong>. Data operasional utama tidak terpengaruh.
            </small>
          </div>
        </div>
        <div class="mt-2 mt-sm-0">
          <span class="badge badge-light audit-banner-badge px-3 py-2 font-weight-bold shadow-sm">
            <i class="fas fa-check-double mr-1 text-success"></i>
            AUDIT PERSISTENCE ACTIVE
          </span>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Page Heading -->
  <h1 class="h3 mb-3 text-gray-800 font-weight-bold text-center">
    <?= $is_audit ? '' : 'Detail Pemeriksaan Metal Detector'; ?>
  </h1>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="<?= base_url($is_audit ? 'metal/audit' : 'metal') ?>" class="text-white">
          <i class="fas fa-arrow-left"></i>
          <?= $is_audit ? 'Daftar Pemeriksaan Metal Detector' : 'Daftar Laporan Pemeriksaan Metal Detector'; ?>
        </a>
      </li>

      <?php if (!$is_audit): ?>
        <li class="breadcrumb-item active text-white" aria-current="page">Update</li>
      <?php endif; ?>
    </ol>
  </nav>

  <?php
  $deteksi = [
    'fe' => 'Deteksi Fe',
    'nonfe' => 'Deteksi Non Fe',
    'sus' => 'Deteksi SUS 316'
  ];
  ?>

  <div class="card form-card mb-4">
    <div class="card-body">
      <form method="post" action="<?= base_url('metal/edit/' . $metal->uuid); ?>">

        <!-- Informasi Pemeriksaan -->
        <div class="form-section">
          <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Pemeriksaan</div>
          <div class="form-row">
            <div class="col-md-3 mb-3">
              <label>Tanggal</label>
              <input type="date" name="date_metal" class="form-control <?= form_error('date_metal') ? 'is-invalid' : '' ?>" value="<?= set_value('date_metal', $metal->date_metal) ?>">
              <div class="invalid-feedback <?= form_error('date_metal') ? 'd-block' : '' ?>"><?= form_error('date_metal') ?></div>
            </div>
            <div class="col-md-3 mb-3">
              <label>Shift</label>
              <select name="shift" class="form-control <?= form_error('shift') ? 'is-invalid' : '' ?>">
                <option value="1" <?= set_value('shift', $metal->shift) == '1' ? 'selected' : '' ?>>Shift 1</option>
                <option value="2" <?= set_value('shift', $metal->shift) == '2' ? 'selected' : '' ?>>Shift 2</option>
                <option value="3" <?= set_value('shift', $metal->shift) == '3' ? 'selected' : '' ?>>Shift 3</option>
              </select>
              <div class="invalid-feedback <?= form_error('shift') ? 'd-block' : '' ?>"><?= form_error('shift') ?></div>
            </div>
            <div class="col-md-3 mb-3">
              <label>Pukul</label>
              <input type="time" name="time" class="form-control <?= form_error('time') ? 'is-invalid' : '' ?>" value="<?= set_value('time', $metal->time) ?>">
              <div class="invalid-feedback <?= form_error('time') ? 'd-block' : '' ?>"><?= form_error('time') ?></div>
            </div>
            <div class="col-md-3 mb-3">
              <label>No. Program</label>
              <input type="text" name="no_program" class="form-control <?= form_error('no_program') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('no_program', $metal->no_program)) ?>">
              <div class="invalid-feedback <?= form_error('no_program') ? 'd-block' : '' ?>"><?= form_error('no_program') ?></div>
            </div>
          </div>
        </div>

        <!-- Produk -->
        <div class="form-section">
          <div class="form-section__title"><i class="fas fa-box-open"></i> Produk</div>
          <div class="form-row">
            <div class="col-md-6 mb-3">
              <label>Nama Produk</label>
              <input type="text" name="nama_produk" class="form-control <?= form_error('nama_produk') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_produk', $metal->nama_produk)) ?>" <?= !$is_audit ? 'readonly' : ''; ?>>
              <div class="invalid-feedback <?= form_error('nama_produk') ? 'd-block' : '' ?>"><?= form_error('nama_produk') ?></div>
            </div>
            <div class="col-md-6 mb-3">
              <label>Kode Produksi</label>
              <input type="text" name="kode_produksi" class="form-control <?= form_error('kode_produksi') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kode_produksi', $metal->kode_produksi)) ?>" <?= !$is_audit ? 'readonly' : ''; ?>>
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
                <option value="1.5" <?= set_value('std_fe', $metal->std_fe) == '1.5' ? 'selected' : '' ?>>1.5</option>
                <option value="2.0" <?= set_value('std_fe', $metal->std_fe) == '2.0' ? 'selected' : '' ?>>2.0</option>
              </select>
            </div>
            <div class="col-md-4 mb-3 text-center">
              <label><strong>Non Fe</strong></label>
              <input type="text" <?= !$is_audit ? 'readonly' : ''; ?> class="form-control text-center" name="std_nonfe" value="<?= html_escape($metal->std_nonfe) ?>">
            </div>
            <div class="col-md-4 mb-3 text-center">
              <label><strong>SUS 316</strong></label>
              <input type="text" <?= !$is_audit ? 'readonly' : ''; ?> class="form-control text-center" name="std_sus316" value="<?= html_escape($metal->std_sus316) ?>">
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
                        <input type="checkbox" style="width:22px;height:22px;" name="<?= $key . '_' . $pos ?>" value="terdeteksi" <?= $metal->{$key . '_' . $pos} == 'terdeteksi' ? 'checked' : '' ?>>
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
            <textarea name="keterangan" class="form-control" rows="2" placeholder="Opsional..."><?= html_escape(set_value('keterangan', $metal->keterangan)) ?></textarea>
          </div>
          <div class="col-md-6 mb-3">
            <label>Catatan</label>
            <textarea name="catatan_metal" class="form-control" rows="2" placeholder="Opsional..."><?= html_escape(set_value('catatan_metal', $metal->catatan_metal)) ?></textarea>
          </div>
        </div>

        <div class="form-actions text-left">
          <button type="submit" class="btn btn-success px-4">
            <i class="fa fa-save"></i> Simpan
          </button>
          <a href="<?= base_url($is_audit ? 'metal/audit' : 'metal') ?>" class="btn btn-danger px-4">
            <i class="fa fa-times"></i> Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</div>