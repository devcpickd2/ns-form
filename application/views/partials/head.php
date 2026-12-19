<!DOCTYPE html>
<html lang="en" class="ns-theme <?= (isset($active_nav) && $active_nav == 'home') ? 'ns-dark' : 'ns-light'; ?>">
<!-- MODE AUDIT: sembunyikan aksi massal -->
<?php if (is_mode_audit()): ?>
    <style>
        #btnBulkApprove, #btnBulkVerify, .multi-approval-title { display: none !important; }
    </style>
<?php endif; ?>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">  
    <meta name="author" content="">
    <link rel="icon" href="<?php echo base_url('assets\img\favicon.ico');?>" type="image/x-icon">
    <title>E-NS</title>
    <!-- Custom fonts for this template -->
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css')?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css')?>" rel="stylesheet">
    <!-- Custom styles for this page -->
    <!-- Bootstrap 4 Datatable -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css" integrity="sha512-34s5cpvaNG3BknEWSuOncX28vz97bRI59UnVtEEpFX536A7BtZSJHsDyFoCl8S7Dt2TPzcrCEoHBGeM4SUBDBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Tempus Dominus Styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tempusdominus-bootstrap-4/5.39.0/css/tempusdominus-bootstrap-4.min.css" integrity="sha512-3JRrEUwaCkFUBLK1N8HehwQgu8e23jTH4np5NHOmQOobuC4ROQxFwFgBLTnhcnQRMs84muMh0PnnwXlPq5MGjg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" integrity="sha512-ZKX+BvQihRJPA8CROKBhDNvoc2aDMOdAlcm7TUQY+35XYtrd3yh95QOOhsPDQY9QnKE0Wqag9y38OIgEvb88cA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/style.css'); ?>?v=<?= filemtime(FCPATH . 'assets/css/style.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/traceability.css'); ?>">
    <!-- <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/bubble-theme.css'); ?>?v=<?= filemtime(FCPATH . 'assets/css/bubble-theme.css'); ?>"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js')?>"></script>
</head>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
           <a class="sidebar-brand brand-modern" href="<?= base_url('home'); ?>">
            <span class="brand-icon"><i class="fas fa-mortar-pestle"></i></span>
            <span class="brand-text">
                <span class="brand-row">
                    <span class="brand-title">New<b>Seasoning</b></span>
                    <span class="brand-version">v1.5</span>
                </span>
                <span class="brand-tag">Paperless QC</span>
            </span>
        </a>
        <hr class="sidebar-divider my-0">
        <li class="nav-item <?= $active_nav == 'home' ? 'active' : ''; ?>">
            <a class="nav-link" href="<?= base_url('home');?>">
                <i class="fa fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- MASTER DATA -->
        <?php if (can_access('can access master data')): ?>
            <?php $masterData = in_array($active_nav, ['data_master','pegawai','departemen','plant','data_form','produk','peralatan','ruang','master_audit']); ?>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">MASTER DATA</div>
            <li class="nav-item <?= $masterData ? 'active' : ''; ?>">
                <a class="nav-link <?= $masterData ? 'active' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseDataMaster" aria-expanded="<?= $masterData ? 'true' : 'false'; ?>">
                    <i class="fas fa-briefcase"></i>
                    <span>Data Master</span>
                </a>
                <div id="collapseDataMaster" class="collapse <?= $masterData ? 'show' : ''; ?>" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?= $active_nav == 'pegawai' ? 'active' : ''; ?>" href="<?= base_url('pegawai') ?>">Pegawai</a>
                        <a class="collapse-item <?= $active_nav == 'departemen' ? 'active' : ''; ?>" href="<?= base_url('departemen') ?>">Departemen</a>
                        <a class="collapse-item <?= $active_nav == 'plant' ? 'active' : ''; ?>" href="<?= base_url('plant') ?>">Plant</a>
                        <a class="collapse-item <?= $active_nav == 'produk' ? 'active' : ''; ?>" href="<?= base_url('produk') ?>">Produk</a>
                        <a class="collapse-item <?= $active_nav == 'peralatan' ? 'active' : ''; ?>" href="<?= base_url('peralatan') ?>">Peralatan</a>
                        <a class="collapse-item <?= $active_nav == 'ruang' ? 'active' : ''; ?>" href="<?= base_url('ruang') ?>">Ruangan</a>
                        <a class="collapse-item <?= $active_nav == 'data_form' ? 'active' : ''; ?>" href="<?= base_url('data_form') ?>">Form</a>
                        <a class="collapse-item <?= $active_nav == 'master_audit' ? 'active' : ''; ?>" href="<?= base_url('master_audit') ?>">Standar Audit</a>
                    </div>
                </div>
            </li>
        <?php endif; ?>

        <!-- ACCESS CONTROL (khusus Superadmin) -->
        <?php if ((int) $this->session->userdata('tipe_user') === 9): ?>
        <?php
        $ac_class      = $this->router->fetch_class();
        $isRole        = in_array($ac_class, ['access_roles', 'access_control']);
        $isPermission  = ($ac_class === 'access_permissions');
        $accessControl = $isRole || $isPermission;
        ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">ACCESS CONTROL</div>
        <li class="nav-item <?= $accessControl ? 'active' : ''; ?>">
            <a class="nav-link <?= $accessControl ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseAccessControl" aria-expanded="<?= $accessControl ? 'true' : 'false'; ?>">
                <i class="fas fa-user-shield"></i>
                <span>Access Control</span>
            </a>
            <div id="collapseAccessControl" class="collapse <?= $accessControl ? 'show' : ''; ?>" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item <?= $isRole ? 'active' : ''; ?>" href="<?= site_url('access_roles'); ?>">Role</a>
                    <a class="collapse-item <?= $isPermission ? 'active' : ''; ?>" href="<?= site_url('access_permissions'); ?>">Permission</a>
                </div>
            </div>
        </li>
    <?php endif; ?>

    <!-- TRACEABILITY -->
    <?php if (can_access('can access traceability')): ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">TRACEABILITY</div>
        <li class="nav-item <?= $active_nav == 'traceability' ? 'active' : ''; ?>">
            <a class="nav-link" href="<?= base_url('traceability'); ?>">
                <i class="fas fa-route"></i>
                <span>Traceability</span>
            </a>
        </li>
    <?php endif; ?>

    <!-- TONASE -->
    <?php if (can_access('can access tonnage')): ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">TONASE</div>
        <li class="nav-item <?= $active_nav == 'tonase' ? 'active' : ''; ?>">
            <a class="nav-link" href="<?= base_url('tonase'); ?>">
                <i class="fas fa-weight-hanging"></i>
                <span>Tonase Produksi</span>
            </a>
        </li>
    <?php endif; ?>

    <!-- FORM QC -->
    <?php
    $showQc1 = can_access('can access form kebersihan');
    $showQc2 = can_access('can access form produksi');
    $showQc3 = can_access('can access form packing');
    ?>
    <?php if ($showQc1 || $showQc2 || $showQc3): ?>
        <?php
        $qc1 = in_array($active_nav, ['suhu','sanitasi','kondisikerja','kebersihankaryawan','kebersihanperalatan','kebersihanruang']);
        $qc2 = in_array($active_nav, ['pengayakan','kekuatanmagnet','verifikasimagnet','timbangan','produksi','ketidaksesuaian','lada','disposisi','pemusnahan','retain']);
        $qc3 = in_array($active_nav, ['metal','falserejection','kontaminasi','releasepacking','pengemasan']);
        ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">FORM QC</div>

        <!-- KEBERSIHAN & SUHU -->
        <?php if ($showQc1): ?>
            <li class="nav-item <?= $qc1 ? 'active' : ''; ?>">
                <a class="nav-link <?= $qc1 ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseQC1" aria-expanded="<?= $qc1 ? 'true' : 'false'; ?>">
                    <i class="fas fa-broom"></i><span>KEBERSIHAN & SUHU</span>
                </a>
                <div id="collapseQC1" class="collapse <?= $qc1 ? 'show' : ''; ?>" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?= $active_nav == 'suhu' ? 'active' : ''; ?>" href="<?= base_url('suhu') ?>">Pemeriksaan Suhu Ruang</a>
                        <a class="collapse-item <?= $active_nav == 'sanitasi' ? 'active' : ''; ?>" href="<?= base_url('sanitasi') ?>">Pemeriksaan Sanitasi</a>
                        <a class="collapse-item <?= $active_nav == 'kondisikerja' ? 'active' : ''; ?>" href="<?= base_url('kondisikerja') ?>">Kondisi Kerja Selama Produksi</a>
                        <a class="collapse-item <?= $active_nav == 'kebersihankaryawan' ? 'active' : ''; ?>" href="<?= base_url('kebersihankaryawan') ?>">Kebersihan Karyawan</a>
                        <a class="collapse-item <?= $active_nav == 'kebersihanperalatan' ? 'active' : ''; ?>" href="<?= base_url('kebersihanperalatan') ?>">Kebersihan Peralatan</a>
                        <a class="collapse-item <?= $active_nav == 'kebersihanruang' ? 'active' : ''; ?>" href="<?= base_url('kebersihanruang') ?>">Kebersihan Ruang Produksi</a>
                    </div>
                </div>
            </li>
        <?php endif; ?>

        <!-- PRODUKSI -->
        <?php if ($showQc2): ?>
            <li class="nav-item <?= $qc2 ? 'active' : ''; ?>">
                <a class="nav-link <?= $qc2 ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseQC2" aria-expanded="<?= $qc2 ? 'true' : 'false'; ?>">
                    <i class="fas fa-database"></i><span>PRODUKSI</span>
                </a>
                <div id="collapseQC2" class="collapse <?= $qc2 ? 'show' : ''; ?>" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?= $active_nav == 'kekuatanmagnet' ? 'active' : ''; ?>" href="<?= base_url('kekuatanmagnet') ?>">Pemeriksaan Kekuatan Magnet Trap</a>
                        <a class="collapse-item <?= $active_nav == 'verifikasimagnet' ? 'active' : ''; ?>" href="<?= base_url('verifikasimagnet') ?>">Verifikasi Magnet Trap</a>
                        <a class="collapse-item <?= $active_nav == 'timbangan' ? 'active' : ''; ?>" href="<?= base_url('timbangan') ?>">Pemeriksaan Timbangan</a>
                        <a class="collapse-item <?= $active_nav == 'ketidaksesuaian' ? 'active' : ''; ?>" href="<?= base_url('ketidaksesuaian') ?>">Ketidaksesuaian Produk</a>
                        <a class="collapse-item <?= $active_nav == 'pengayakan' ? 'active' : ''; ?>" href="<?= base_url('pengayakan') ?>">Pemeriksaan Pengayakan</a>
                        <a class="collapse-item <?= $active_nav == 'lada' ? 'active' : ''; ?>" href="<?= base_url('lada') ?>">Pemeriksaan Giling Lada</a>
                        <a class="collapse-item <?= $active_nav == 'produksi' ? 'active' : ''; ?>" href="<?= base_url('produksi') ?>">Verifikasi Proses Produksi</a>
                        <a class="collapse-item <?= $active_nav == 'disposisi' ? 'active' : ''; ?>" href="<?= base_url('disposisi') ?>">Disposisi Produk dan Prosedur</a>
                        <a class="collapse-item <?= $active_nav == 'pemusnahan' ? 'active' : ''; ?>" href="<?= base_url('pemusnahan') ?>">Pemusnahan Barang / Produk</a>
                        <a class="collapse-item <?= $active_nav == 'retain' ? 'active' : ''; ?>" href="<?= base_url('retain') ?>">Retain Sample Report</a>
                    </div>
                </div>
            </li>
        <?php endif; ?>

        <!-- PACKING -->
        <?php if ($showQc3): ?>
            <li class="nav-item <?= $qc3 ? 'active' : ''; ?>">
                <a class="nav-link <?= $qc3 ? '' : 'collapsed'; ?>" href="#" data-toggle="collapse" data-target="#collapseQC3" aria-expanded="<?= $qc3 ? 'true' : 'false'; ?>">
                    <i class="fas fa-cube"></i><span>PACKING</span>
                </a>
                <div id="collapseQC3" class="collapse <?= $qc3 ? 'show' : ''; ?>" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?= $active_nav == 'metal' ? 'active' : ''; ?>" href="<?= base_url('metal') ?>">Pemeriksaan Metal Detector</a>
                        <a class="collapse-item <?= $active_nav == 'kontaminasi' ? 'active' : ''; ?>" href="<?= base_url('kontaminasi') ?>">Kontaminasi Benda Asing</a>
                        <a class="collapse-item <?= $active_nav == 'pengemasan' ? 'active' : ''; ?>" href="<?= base_url('pengemasan') ?>">Pemeriksaan Proses Pengemasan</a>
                        <a class="collapse-item <?= $active_nav == 'releasepacking' ? 'active' : ''; ?>" href="<?= base_url('releasepacking') ?>">Release Packing</a>
                    </div>
                </div>
            </li>
        <?php endif; ?>
    <?php endif; ?>
    <!-- Batas Form QC -->

    <hr class="sidebar-divider">
    <div class="text-center d-none d-lg-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
<script>
    (function () {
        var w = window.innerWidth, sb = document.getElementById('accordionSidebar');
        if (w < 992) {
            if (w >= 768) sb.classList.add('toggled');
            try {
                if (sessionStorage.getItem('sbOpen') === '1') {
                    document.body.classList.add('sidebar-open');
                    sb.style.setProperty('display', 'flex', 'important');
                } else {
                    sb.style.setProperty('display', 'none', 'important');
                }
            } catch (e) {}
        }
    })();
</script>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top">

            <button id="sidebarToggleTop" class="btn btn-link d-lg-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>

            <!-- Nama Perusahaan -->
            <div class="topbar-brand mr-auto ml-md-2">
                <div class="topbar-company">PT. CHAROEN POKPHAND INDONESIA</div>
                <div class="topbar-division">FOOD DIVISION</div>
            </div>

            <?php
            date_default_timezone_set('Asia/Jakarta');

            $days = [
                'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
            ];
            $months = [
                'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret', 'April' => 'April',
                'May' => 'Mei', 'June' => 'Juni', 'July' => 'Juli', 'August' => 'Agustus',
                'September' => 'September', 'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
            ];

            $today = $days[date('l')];
            $month = $months[date('F')];

            $tipe_user = (int) $this->session->userdata('tipe_user');
            $role_user = [
                0 => 'Admin', 1 => 'Manager', 2 => 'Supervisor QC', 3 => 'Foreman/Forelady Produksi',
                4 => 'QC Inspector', 5 => 'Engineer', 7 => 'Audit', 8 => 'Foreman/Forelady QC', 9 => 'Superadmin'
            ];
            $nama_role = $role_user[$tipe_user] ?? 'Unknown Role';
            ?>

            <!-- Tanggal -->
            <div class="topbar-chip d-none d-md-flex">
                <i class="fas fa-calendar-alt"></i>
                <span><?= $today ?>, <?= date('j') ?> <?= $month ?> <?= date('Y') ?></span>
            </div>

            <!-- Jam real time -->
            <div class="topbar-chip topbar-clock d-none d-md-flex">
                <i class="fas fa-clock"></i>
                <span id="jamSekarang">--:--:--</span>
                <small class="ml-1">WIB</small>
            </div>

            <!-- Role -->
            <div class="topbar-chip d-none d-md-flex">
                <i class="fas fa-user-tag"></i>
                <span><?= $nama_role; ?></span>
            </div>

            <div class="topbar-divider d-none d-sm-block"></div>

            <!-- User -->
            <ul class="navbar-nav">
                <?php
                $foto = $this->session->userdata('foto') ?? 'profil.png';
                $foto_url = base_url('uploads/foto/' . $foto);
                ?>
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="topbar-username mr-2 d-none d-lg-inline">
                            Hai, <?= $this->session->userdata('nama'); ?>
                        </span>
                        <img class="img-profile topbar-avatar rounded-circle" src="<?= $foto_url ?>" alt="Foto Profil"
                        onerror="this.onerror=null;this.src='<?= base_url('uploads/foto/profil.png') ?>';">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="<?= base_url('profil'); ?>">
                            <i class="fas fa-user-edit fa-sm fa-fw mr-2 text-primary"></i>Profil
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?= base_url('logout'); ?>">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <script>
            (function () {
                const el = document.getElementById('jamSekarang');
                if (!el) return;

                const fmt = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    hour: '2-digit', minute: '2-digit', second: '2-digit',
                    hour12: false
                });

                function tick() {
        // id-ID memakai titik sebagai pemisah, ganti jadi titik dua
                    el.textContent = fmt.format(new Date()).replace(/\./g, ':');
                }

                tick();
    // sinkron ke pergantian detik berikutnya, lalu tiap 1 detik
                setTimeout(function () {
                    tick();
                    setInterval(tick, 1000);
                }, 1000 - (Date.now() % 1000));
            })();
        </script>