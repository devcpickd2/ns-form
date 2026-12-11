<div class="container-fluid">
  <?php
  $editing = !empty($role);
  $action = $editing ? 'access_roles/update/' . (int) $role->id : 'access_roles/store';

  $labels = array(
    0 => 'Admin',
    1 => 'Manager',
    2 => 'SPV QC',
    3 => 'Produksi', 
    4 => 'QC Inspector',
    5 => 'Enginer',
    7 => 'Audit',
    8 => 'Foreman/Forelady QC',
    9 => 'Superadmin'
  );
  ?>

  <!-- Page Heading -->
  <h1 class="h3 mb-2 text-gray-800"><?= html_escape($title) ?></h1>
  <p class="text-muted mb-3 small">
    <?= $editing ? 'Perbarui informasi role.' : 'Tambahkan role untuk pengaturan hak akses pengguna.' ?>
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
        <?= $editing ? 'Edit' : 'Tambah' ?>
      </li>
    </ol>
  </nav>

  <!-- Alert -->
  <?php if (validation_errors()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= validation_errors() ?>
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

  <!-- Form -->
  <div class="card shadow mb-4">
    <div class="card-body">
      <form method="post" action="<?= site_url($action) ?>">
        <?php if (config_item('csrf_protection')): ?>
          <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
        <?php endif; ?>

        <!-- Tipe User -->
        <?php if (!$editing): ?>
          <div class="form-group row">
            <div class="col-sm-6">
              <label for="tipe_user" class="font-weight-bold">
                Tipe User
              </label>

              <select class="form-control <?= form_error('tipe_user') ? 'is-invalid' : '' ?>" id="tipe_user" name="tipe_user" required>
                <option value="">Pilih tipe user</option>
                <?php foreach ($allowed_types as $value => $unused): ?>
                  <option value="<?= (int) $value ?>"
                    <?= set_select('tipe_user', (string) $value) ?>>
                    <?= (int) $value ?> —
                    <?= html_escape(isset($labels[$value]) ? $labels[$value] : 'Role tambahan') ?>
                  </option>
                <?php endforeach; ?>
              </select>

              <small class="form-text text-muted font-italic">
                Pilih tipe_user yang belum terdaftar dan sesuai dengan sistem login NS.
              </small>

              <div class="invalid-feedback <?= form_error('tipe_user') ? 'd-block' : '' ?>">
                <?= form_error('tipe_user') ?>
              </div>
            </div>
          </div>
        <?php else: ?>
          <div class="form-group row">
            <div class="col-sm-6">
              <label class="font-weight-bold">Tipe User</label>
              <input type="text" class="form-control" value="<?= (int) $role->tipe_user ?> — <?= html_escape(isset($labels[(int) $role->tipe_user]) ? $labels[(int) $role->tipe_user] : 'Role tambahan') ?>" readonly>
              <small class="form-text text-muted font-italic">
                Tipe user tidak dapat diubah agar hubungan dengan akun yang sudah ada tetap aman.
              </small>
            </div>
          </div>
        <?php endif; ?>

        <!-- Nama Role -->
        <div class="form-group row">
          <div class="col-sm-6">
            <label for="nama_role" class="font-weight-bold">
              Nama Role
            </label>
            <input type="text" class="form-control <?= form_error('nama_role') ? 'is-invalid' : '' ?>" id="nama_role" name="nama_role" maxlength="100" required value="<?= html_escape(set_value('nama_role', $editing ? $role->nama_role : '')) ?>" placeholder="Contoh: QC Inspector">
            <div class="invalid-feedback">
              <?= form_error('nama_role') ?>
            </div>
          </div>
        </div>

        <!-- Deskripsi -->
        <div class="form-group row">
          <div class="col-sm-6">
            <label for="deskripsi" class="font-weight-bold">
              Deskripsi
            </label>
            <textarea class="form-control <?= form_error('deskripsi') ? 'is-invalid' : '' ?>" id="deskripsi" name="deskripsi" maxlength="255" rows="3" placeholder="Penjelasan fungsi role"><?= html_escape(set_value('deskripsi', $editing ? $role->deskripsi : '')) ?></textarea>
            <div class="invalid-feedback">
              <?= form_error('deskripsi') ?>
            </div>
          </div>
        </div>

        <!-- Buttons -->
        <div class="row">
          <div class="col">
            <button type="submit" class="btn btn-md btn-success">
              <i class="fas fa-save mr-1"></i>
              Simpan
            </button>

            <a href="<?= site_url('access_roles') ?>"
             class="btn btn-md btn-danger">
             <i class="fas fa-times mr-1"></i>
             Batal
           </a>
         </div>
       </div>
     </form>
   </div>
 </div>
</div>
