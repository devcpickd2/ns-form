<div class="container-fluid">

  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800">Atur Permission</h1>
  <p class="text-muted mb-3 small">
    Atur hak akses yang diberikan kepada role.
  </p>

  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="<?= site_url('access_roles') ?>">
          <i class="fas fa-arrow-left mr-1"></i>
          Daftar Role
        </a>
      </li>
      <li class="breadcrumb-item active" aria-current="page">
        Atur Permission
      </li>
    </ol>
  </nav>

  <!-- Role Information -->
  <div class="card shadow mb-4">
    <div class="card-body py-3">
      <div class="row">
        <div class="col-md-6">
          <small class="text-muted d-block">Nama Role</small>
          <strong><?= html_escape($role->nama_role) ?></strong>
        </div>
        <div class="col-md-6 mt-3 mt-md-0">
          <small class="text-muted d-block">Tipe User</small>
          <strong><?= (int) $role->tipe_user ?></strong>
        </div>
      </div>
    </div>
  </div>

  <!-- Flash Message -->
  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= html_escape($this->session->flashdata('success')) ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= html_escape($this->session->flashdata('error')) ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  <?php endif; ?>

  <?php if ((int) $role->tipe_user === 9): ?>
    <div class="alert alert-info">
      <i class="fas fa-info-circle mr-1"></i>
      Superadmin mendapatkan akses penuh melalui helper
      <code>can_access()</code>. Assignment di bawah tidak membatasi Superadmin.
    </div>
  <?php endif; ?>

  <!-- Permissions Form -->
  <form method="post" action="<?= site_url('access_roles/save_permissions/' . (int) $role->id) ?>">
    <?php if (config_item('csrf_protection')): ?>
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <?php endif; ?>

    <?php if (empty($permissions)): ?>
      <div class="alert alert-warning">
        Belum ada permission. Buat terlebih dahulu di halaman Permission.
        <a href="<?= site_url('access_permissions') ?>" class="alert-link">
          Buka Permission
        </a>
      </div>
    <?php else: ?>

      <?php
      $grouped = array();

      foreach ($permissions as $permission) {
        $modul = !empty($permission->modul) ? $permission->modul : 'Umum';
        $grouped[$modul][] = $permission;
      }
      ?>

      <?php foreach ($grouped as $modul => $items): ?>
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
              <i class="fas fa-folder-open mr-1"></i>
              <?= html_escape($modul) ?>
            </h6>
          </div>

          <div class="card-body">
            <div class="row">
              <?php foreach ($items as $permission): ?>
                <div class="col-md-6 mb-3">
                  <div class="border rounded p-3 h-100">
                    <div class="custom-control custom-checkbox">
                      <input class="custom-control-input" type="checkbox" name="permission_ids[]" id="permission_<?= (int) $permission->id ?>" value="<?= (int) $permission->id ?>" <?= in_array((int) $permission->id, $selected_ids, true) ? 'checked' : '' ?>>
                      <label class="custom-control-label" for="permission_<?= (int) $permission->id ?>">
                        <strong>
                          <?= html_escape($permission->nama_permission) ?>
                        </strong>
                      </label>
                    </div>
                    <div class="mt-2 ml-4">
                      <code><?= html_escape($permission->permission_key) ?></code>
                      <?php if (!empty($permission->deskripsi)): ?>
                        <p class="text-muted small mb-0 mt-1">
                          <?= html_escape($permission->deskripsi) ?>
                        </p>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- Buttons -->
      <div class="row mb-4">
        <div class="col">
          <button class="btn btn-md btn-success" type="submit">
            <i class="fas fa-save mr-1"></i>
            Simpan Permission
          </button>
          <a href="<?= site_url('access_roles') ?>" class="btn btn-md btn-danger">
            <i class="fas fa-times mr-1"></i>
            Batal
          </a>
        </div>
      </div>
    <?php endif; ?>
  </form>
</div>