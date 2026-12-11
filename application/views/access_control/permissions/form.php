<div class="container-fluid">
  <?php
  $editing = !empty($permission);
  $action = $editing ? 'access_permissions/update/' . (int) $permission->id : 'access_permissions/store';
  ?>

  <h1 class="h3 mb-1 text-gray-800"><?= html_escape($title) ?></h1>
  <p class="text-muted mb-1 small">
    <?= $editing ? 'Perbarui informasi permission.' : 'Tambahkan permission baru untuk pengaturan hak akses.' ?>
  </p>
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="<?= site_url('access_permissions') ?>">
          <i class="fas fa-arrow-left mr-1"></i>
          Daftar Permission
        </a>
      </li>
      <li class="breadcrumb-item active" aria-current="page">
        <?= $editing ? 'Edit' : 'Tambah' ?>
      </li>
    </ol>
  </nav>

  <!-- Alert Validasi -->
  <?php if (validation_errors()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= validation_errors() ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

  <!-- Alert Error -->
  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= html_escape($this->session->flashdata('error')) ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

  <!-- Form -->
  <div class="card shadow mb-4">
    <div class="card-body">
      <form method="post" action="<?= site_url($action) ?>">
        <?php if (config_item('csrf_protection')): ?>
          <input type="hidden"
          name="<?= $this->security->get_csrf_token_name() ?>"
          value="<?= $this->security->get_csrf_hash() ?>">
        <?php endif; ?>
        <!-- Nama Permission -->
        <div class="form-group row">
          <div class="col-sm-6">
            <label for="nama_permission" class="font-weight-bold">
              Nama Permission
            </label>
            <input type="text" name="nama_permission" id="nama_permission" maxlength="150" required class="form-control <?= form_error('nama_permission') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nama_permission', $editing ? $permission->nama_permission : '')) ?>" placeholder="Contoh: Akses Recycle Bin">
            <div class="invalid-feedback">
              <?= form_error('nama_permission') ?>
            </div>
          </div>
        </div>

        <!-- Permission Key -->
        <div class="form-group row">
          <div class="col-sm-6">
            <label for="permission_key" class="font-weight-bold">
              Permission Key
            </label>
            <input type="text" name="permission_key" id="permission_key" maxlength="150" pattern="[a-zA-Z0-9 _.-]+" required class="form-control <?= form_error('permission_key') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('permission_key', $editing ? $permission->permission_key : '')) ?>" placeholder="Contoh: can access recycle">
            <small class="form-text text-muted font-italic">
              Key digunakan pada view atau controller, misalnya
              <code>can_access('can access recycle')</code>.
              Jika key diubah, sesuaikan juga pemakaiannya pada kode.
            </small>
            <div class="invalid-feedback <?= form_error('permission_key') ? 'd-block' : '' ?>">
              <?= form_error('permission_key') ?>
            </div>
          </div>
        </div>

        <!-- Modul -->
        <div class="form-group row">
          <div class="col-sm-6">
            <label for="modul" class="font-weight-bold">
              Modul
            </label>
            <input type="text" name="modul" id="modul" maxlength="100" required class="form-control <?= form_error('modul') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('modul', $editing ? $permission->modul : 'Umum')) ?>" placeholder="Contoh: QC">
            <div class="invalid-feedback">
              <?= form_error('modul') ?>
            </div>
          </div>
        </div>

        <!-- Deskripsi -->
        <div class="form-group row">
          <div class="col-sm-6">
            <label for="deskripsi" class="font-weight-bold">
              Deskripsi
            </label>
            <textarea name="deskripsi" id="deskripsi" maxlength="255" rows="3" class="form-control <?= form_error('deskripsi') ? 'is-invalid' : '' ?>" placeholder="Penjelasan fungsi permission"><?= html_escape(set_value('deskripsi', $editing ? $permission->deskripsi : '')) ?></textarea>
            <div class="invalid-feedback">
              <?= form_error('deskripsi') ?>
            </div>
          </div>
        </div>

        <!-- Tombol -->
        <div class="row">
          <div class="col">
            <button type="submit" class="btn btn-md btn-success">
              <i class="fas fa-save mr-1"></i>
              Simpan
            </button>
            <a href="<?= site_url('access_permissions') ?>" class="btn btn-md btn-danger">
              <i class="fas fa-times mr-1"></i>
              Batal
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
