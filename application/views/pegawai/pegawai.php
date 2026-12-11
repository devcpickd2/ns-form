<!-- Begin Page Content -->
<div class="container-fluid">
    <?php if($this->session->flashdata('success_msg')): ?>
        <div class="alert alert-success text-center">
            <i class="fas fa-check"></i>
            <?= $this->session->flashdata('success_msg') ?>
        </div>
        <br>
    <?php endif ?>

    <?php if($this->session->flashdata('error_msg')): ?>
        <div class="alert alert-danger text-center">
            <i class="fas fa-check"></i>
            <?= $this->session->flashdata('error_msg') ?>
        </div>
        <br>
    <?php endif ?> 

    <!-- DataTales Example -->
    <div class="card shadow mb-4">

        <div class="form-group" id="cpi">
          <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-2 text-gray-800">Daftar Pegawai</h1>
                <?php if (can_access('can access add master')): ?>
                    <a href="<?= base_url('pegawai/tambah')?>" class="btn btn-md btn-primary shadow-sm">
                        <i class="fas fa-plus fa-sm text-white-50"></i>Tambah
                    </a>
                <?php endif; ?>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center align-middle">No</th>
                            <th class="text-center align-middle">Nama Karyawan</th>
                            <th class="text-center align-middle">Email</th>
                            <th class="text-center align-middle">Username</th>
                            <th class="text-center align-middle">Plant</th>
                            <th class="text-center align-middle">Departemen</th>
                            <!-- <th>Tipe User</th> -->
                            <?php if (can_access('can access edit master')): ?>
                                <th>Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($pegawai as $val) {
                            ?>
                            <tr>
                                <td class="text-center align-middle"><?= $no; ?></td>
                                <td class="align-middle"><?= $val->nama; ?></td>
                                <td class="align-middle"><?= $val->email; ?></td>
                                <td class="text-center align-middle"><?= $val->username; ?></td>
                                <td class="text-center align-middle"><?= $val->plant; ?></td>
                                <td class="text-center align-middle"><?= $val->departemen; ?></td>
                                <!-- <td>
                                    <?php
                                    if ($val->tipe_user == 0) {
                                        echo "Admin";
                                    } elseif ($val->tipe_user == 1) {
                                        echo "Manager";
                                    } elseif ($val->tipe_user == 2) {
                                        echo "Supervisor";
                                    } elseif ($val->tipe_user == 3) {
                                        echo "Foreman/Forelady";
                                    } elseif ($val->tipe_user == 4) {
                                        echo "Staff";
                                    }
                                    ?>
                                </td> -->
                                <?php if (can_access('can access edit master')): ?>
                                    <td class="text-center">
                                        <a href="<?= base_url('pegawai/edit/'.$val->uuid);?>" class="btn btn-warning btn-icon-split">
                                            <span class="text">Edit</span>
                                        </a> 
                                    <!-- <a href="<?= base_url('pegawai/edit/'.$val->uuid);?>" class="btn btn-warning btn-icon-split">
                                        <span class="text">Edit</span>
                                    </a> -->
                                    <!-- <a href="<?= base_url('pegawai/edituser/'.$val->uuid);?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-info-circle">Uname</i>
                                    </a>
                                    <a href="<?= base_url('pegawai/editpass/'.$val->uuid);?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-info-circle">Pass</i>
                                    </a> -->
                                    <!-- <a href="<?= base_url('pegawai/delete/'.$val->uuid);?>" class="btn btn-danger btn-icon-split" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <span class="text">Delete</span>
                                    </a> -->
                                </td>
                            <?php endif; ?>
                        </tr>
                        <?php 
                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>  
</div>
</div>
</div>