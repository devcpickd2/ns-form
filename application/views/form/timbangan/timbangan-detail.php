<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Pemeriksaan Timbangan</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('timbangan'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Pemeriksaan Timbangan
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_spv = (string) ($timbangan->status_spv ?? '0');

    $datetime = !empty($timbangan->date) ? strtotime($timbangan->date) : false;
    $result = json_decode($timbangan->peneraan_hasil ?? '[]', true);

    if (!is_array($result)) {
        $result = [];
    }

    $fmt = function ($tgl) {
        return !empty($tgl) ? date('d-m-Y H:i', strtotime($tgl)) : '-';
    };

    $status_spv_badge = [
        '0' => '<span class="badge badge-secondary">Created</span>',
        '1' => '<span class="badge badge-success">Verified</span>',
        '2' => '<span class="badge badge-danger">Revision</span>',
    ];
    ?>
    <div id="detailContent">
        <!-- INFORMASI PEMERIKSAAN -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-info-circle mr-1"></i> Informasi Pemeriksaan
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold">
                            <?= $datetime ? date('d-m-Y', $datetime) : '-'; ?>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold">
                            Shift <?= html_escape($timbangan->shift ?? '-'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- HASIL PEMERIKSAAN -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-clipboard-check mr-1"></i> Hasil Pemeriksaan
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-4">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 25%;">Kode Timbangan</th>
                                <td><?= html_escape($timbangan->kode_timbangan ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kapasitas</th>
                                <td><?= html_escape($timbangan->kapasitas ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Model</th>
                                <td><?= html_escape($timbangan->model ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Lokasi</th>
                                <td><?= html_escape($timbangan->lokasi ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Standar Peneraan</th>
                                <td><?= html_escape($timbangan->peneraan_standar ?? '-'); ?></td>
                            </tr>
                        </tbody>
                    </table>

                    <h6 class="font-weight-bold text-gray-800 mb-3">Daftar Hasil Pemeriksaan</h6>

                    <table class="table table-bordered mb-0">
                        <thead class="thead-light text-center">
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th>Waktu</th>
                                <th>Hasil</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($result)): ?>
                                <?php $no = 1; ?>
                                <?php foreach ($result as $row): ?>
                                    <tr class="text-center">
                                        <td><?= $no++; ?></td>
                                        <td><?= html_escape($row['pukul'] ?? '-'); ?></td>
                                        <td><?= html_escape($row['hasil'] ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Tidak ada data hasil pemeriksaan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- VERIFIKASI -->
    <div class="card shadow mb-4">
        <div class="card-header font-weight-bold">
            <i class="fas fa-user-check mr-1"></i> Verifikasi
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="thead-light text-center">
                        <tr>
                            <th>Peran</th>
                            <th>Status</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><b>QC</b></td>
                            <td class="text-center">
                                <span class="badge badge-info">Created</span>
                            </td>
                            <td><?= html_escape($timbangan->username ?? '-'); ?></td>
                            <td class="text-center">
                                <?= $fmt($timbangan->created_at ?? null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Supervisor</b></td>
                            <td class="text-center">
                                <?= $status_spv_badge[$status_spv] ?? $status_spv_badge['0']; ?>
                            </td>
                            <td>
                                <?= $status_spv !== '0' ? html_escape($timbangan->nama_spv ?? '-') : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?= $status_spv !== '0' ? $fmt($timbangan->tgl_update_spv ?? null) : '-'; ?>
                            </td>
                        </tr>

                        <?php if ($status_spv === '2' || !empty($timbangan->catatan_spv)): ?>
                            <tr>
                                <th class="bg-light">Catatan Supervisor</th>
                                <td colspan="3">
                                    <?= !empty($timbangan->catatan_spv) ? nl2br(html_escape($timbangan->catatan_spv)) : 'Tidak ada'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>