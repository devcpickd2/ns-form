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
      <h1 class="h3 mb-2 text-gray-800">Access Control — Role</h1>
      <p class="text-muted mb-0 small">
        Kelola role dan permission untuk setiap role.
      </p>
    </div>
    <!-- Card Body -->
    <div class="card-body">
      <!-- Action Buttons -->
      <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h6 class="m-0 font-weight-bold text-primary">
          <i class="fas fa-users-cog mr-1"></i>
          Daftar Role
        </h6>

        <div class="mt-2 mt-md-0">
          <a href="<?= site_url('access_permissions') ?>" class="btn btn-secondary">
            <i class="fas fa-key mr-1"></i> Permission
          </a>
          <a href="<?= site_url('access_roles/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Role
          </a>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
          <thead class="thead-light">
            <tr>
              <th class="text-center" style="width: 100px;">Tipe User</th>
              <th class="text-center">Nama Role</th>
              <th class="text-center">Deskripsi</th>
              <th class="text-center" style="width: 330px;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($roles)): ?>
              <tr>
                <td colspan="4" class="text-center text-muted">
                  Belum ada role.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($roles as $role): ?>
                <tr>
                  <td class="text-center"><?= (int) $role->tipe_user ?></td>
                  <td><strong><?= html_escape($role->nama_role) ?></strong></td>
                  <td><?= html_escape($role->deskripsi) ?></td>
                  <td class="text-center">
                    <a href="<?= site_url('access_roles/permissions/' . (int) $role->id) ?>" class="btn btn-info btn-icon-split" title="Atur Permission">
                      <span class="text">Permission</span>
                    </a>
                    <a href="<?= site_url('access_roles/edit/' . (int) $role->id) ?>" class="btn btn-warning btn-icon-split" title="Edit">
                      <span class="text">Edit</span>
                    </a>
                    <?php if (!in_array((int) $role->tipe_user, array(0, 9), true)): ?>
                    <form class="d-inline" method="post" action="<?= site_url('access_roles/delete/' . (int) $role->id) ?>" onsubmit="return confirm('Hapus role ini? Pastikan tidak dipakai user yang ada.');">
                      <?php if (config_item('csrf_protection')): ?>
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                      <?php endif; ?>
                      <button class="btn btn-danger btn-icon-split" type="submit" title="Hapus">
                        <span class="text">Delete</span>
                      </button>
                    </form>
                  <?php else: ?>
                    <span class="badge badge-secondary">Role sistem</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="alert alert-warning small">
  <i class="fas fa-exclamation-triangle mr-1"></i>
  Sebelum menghapus role, pastikan tidak ada akun pengguna NS yang masih memakai nilai
  <code>tipe_user</code> tersebut. Role Admin (0) dan Superadmin (9) dilindungi.
</div>
</div>