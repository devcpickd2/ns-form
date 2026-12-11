<div class="container-fluid">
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

  <!-- Main Card -->
  <div class="card shadow mb-4">
    <!-- Card Header -->
    <div class="card-header py-3">
      <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
          <h1 class="h3 mb-2 text-gray-800">Access Control - Permission</h1>
          <p class="mb-0 text-muted small">Kelola hak akses yang digunakan pada view dan controller.</p>
        </div>
        <div class="mt-3 mt-sm-0">
          <a href="<?= site_url('access_roles') ?>" class="btn btn-secondary">
            <i class="fas fa-user-tag mr-1"></i> Role
          </a>
          <a href="<?= site_url('access_permissions/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Permission
          </a>
        </div>
      </div>
    </div>
    <!-- Card Body -->
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="m-0 font-weight-bold text-primary">
          <i class="fas fa-key mr-1"></i>
          Daftar Permission
        </h6>

        <span class="badge badge-primary">
          <?= is_array($permissions) ? count($permissions) : 0 ?>
          Permission
        </span>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">No.</th>
              <th class="text-center">Modul</th>
              <th class="text-center">Nama Permission</th>
              <th class="text-center">Permission Key</th>
              <th class="text-center">Deskripsi</th>
              <th style="width: 145px;" class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($permissions)): ?>
              <tr>
                <td colspan="6" class="text-center text-muted py-4">
                  <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                  Belum ada permission.
                </td>
              </tr>
            <?php else: ?>
              <?php $no = 1; ?>
              <?php foreach ($permissions as $permission): ?>
                <tr>
                  <td class="text-center"><?= $no++ ?></td>
                  <td>
                    <?= html_escape($permission->modul) ?>
                  </td>
                  <td><?= html_escape($permission->nama_permission) ?></td>
                  <td>
                    <code><?= html_escape($permission->permission_key) ?></code>
                  </td>
                  <td><?= html_escape($permission->deskripsi ?: '-') ?></td>
                  <td class="text-center">
                    <a href="<?= site_url('access_permissions/edit/' . (int) $permission->id) ?>" class="btn btn-warning btn-icon-split" title="Edit">
                      <span class="text">Edit</span>
                    </a>
                    <form class="d-inline" method="post" action="<?= site_url('access_permissions/delete/' . (int) $permission->id) ?>" onsubmit="return confirm('Hapus permission ini? Assignment pada semua role juga akan dihapus.');">
                     <?php if (config_item('csrf_protection')): ?>
                      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <?php endif; ?>
                    <button class="btn btn-danger btn-icon-split" type="submit" title="Hapus">
                      <span class="text">Delete</span>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>