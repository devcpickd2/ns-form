<div class="container-fluid">
    <?php if ($this->session->flashdata('success_msg')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle mr-1"></i>
            <?= html_escape($this->session->flashdata('success_msg')) ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card profile-card shadow border-0">

                <!-- Banner -->
                <div class="profile-cover"></div>

                <div class="card-body pt-0">
                    <!-- Foto -->
                    <div class="profile-pic-wrapper mx-auto">
                        <?php if (!empty($pegawai->foto) && file_exists(FCPATH . 'uploads/foto/' . $pegawai->foto)): ?>
                        <img src="<?= base_url('uploads/foto/' . $pegawai->foto); ?>" alt="Foto Profil">
                    <?php else: ?>
                        <div class="default-user-icon">
                            <i class="fa fa-user"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Nama & username -->
                <div class="text-center mt-3 mb-4"> 
                    <h4 class="profile-name mb-1"><?= html_escape($pegawai->nama) ?></h4>
                    <span class="badge badge-pill badge-primary px-3 py-2">
                        <i class="fa fa-at mr-1"></i><?= html_escape($pegawai->username) ?>
                    </span>
                </div>

                <!-- Informasi -->
                <div class="section-title">Informasi Pegawai</div>
                <div class="profile-info">
                    <div class="info-item">
                        <div class="info-icon"><i class="fa fa-envelope"></i></div>
                        <div class="info-text">
                            <div class="info-label">Email</div>
                            <div class="info-value"><?= html_escape($pegawai->email ?: '-') ?></div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="fa fa-building"></i></div>
                        <div class="info-text">
                            <div class="info-label">Plant</div>
                            <div class="info-value"><?= html_escape($pegawai->nama_plant ?: '-') ?></div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="fa fa-sitemap"></i></div>
                        <div class="info-text">
                            <div class="info-label">Departemen</div>
                            <div class="info-value"><?= html_escape($pegawai->nama_departemen ?: '-') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<style>
    .profile-card { 
        border-radius: 16px;
        overflow: hidden;
    }

    .profile-cover {
        height: 110px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .profile-pic-wrapper {
        width: 120px;
        height: 120px;
        margin-top: -60px;
        position: relative;
    }

    .profile-pic-wrapper img,
    .default-user-icon {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        background: #fff;
    }

    .default-user-icon {
        background-color: #eaeaea;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: #aaa;
    }

    .profile-name {
        font-weight: 700;
        color: #3a3b45;
    }

    .section-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #858796;
        margin-bottom: 8px;
    }

    .profile-info {
        border: 1px solid #e3e6f0;
        border-radius: 12px;
        overflow: hidden;
    }

    .info-item {
        display: flex;
        align-items: center;
        padding: 14px 16px;
        border-bottom: 1px solid #e3e6f0;
        transition: background .2s;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item:hover {
        background: #f8f9fc;
    }

    .info-icon {
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #eaecf4;
        color: #4e73df;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 14px;
    }

    .info-text {
        min-width: 0;
    }

    .info-label {
        font-size: 12px;
        color: #858796;
        margin-bottom: 2px;
    }

    .info-value {
        font-size: 15px;
        color: #3a3b45;
        font-weight: 600;
        word-break: break-word;
    }
</style>