<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Kebersihan Peralatan</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('kebersihanperalatan'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Kebersihan Peralatan
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_produksi = (string) ($kebersihanperalatan->status_produksi ?? '0');
    $status_spv = (string) ($kebersihanperalatan->status_spv ?? '0');

    $fmt = function ($tgl) {
        return !empty($tgl) ? date('d-m-Y H:i', strtotime($tgl)) : '-';
    };

    $CI =& get_instance();
    $nama = function ($username) use ($CI) {
        if (empty($username)) return '-';
        return $CI->pegawai_model->get_nama_lengkap($username) ?: $username;
    };

    $status_produksi_badge = [
        '0' => '<span class="badge badge-secondary">Created</span>',
        '1' => '<span class="badge badge-success">Checked</span>',
        '2' => '<span class="badge badge-danger">Re-Check</span>',
    ];

    $status_spv_badge = [
        '0' => '<span class="badge badge-secondary">Created</span>',
        '1' => '<span class="badge badge-success">Verified</span>',
        '2' => '<span class="badge badge-danger">Revision</span>',
    ];

    $peralatan = json_decode($kebersihanperalatan->peralatan ?? '');
    ?>

    <div id="detailContent">

        <!-- INFORMASI PEMERIKSAAN -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-info-circle mr-1"></i> Informasi Pemeriksaan
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-2">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold">
                            <?= !empty($kebersihanperalatan->date) ? date('d-m-Y', strtotime($kebersihanperalatan->date)) : '-'; ?>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="text-muted small">Shift</div>
                        <div class="font-weight-bold">
                            Shift <?= html_escape($kebersihanperalatan->shift ?? '-'); ?>
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="text-muted small">QC</div>
                        <div class="font-weight-bold">
                          <?= html_escape($nama($kebersihanperalatan->username ?? '')); ?>
                      </div>
                  </div>
                  <div class="col-md-3 mb-2">
                    <div class="text-muted small">Produksi</div>
                    <div class="font-weight-bold">
                     <?= !empty($kebersihanperalatan->nama_produksi) ? html_escape($nama($kebersihanperalatan->nama_produksi)) : 'Belum dikoreksi'; ?>
                 </div>
             </div>
         </div>
     </div> 
 </div>

 <!-- HASIL PEMERIKSAAN -->
 <div class="card shadow mb-4">
    <div class="card-header font-weight-bold">
        <i class="fas fa-clipboard-check mr-1"></i> Hasil Pemeriksaan Peralatan
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Peralatan</th>
                        <th width="15%">Kondisi</th>
                        <th>Problem</th>
                        <th>Tindakan Koreksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($peralatan) && is_array($peralatan)): ?>
                    <?php foreach ($peralatan as $i => $item): ?>
                        <tr>
                            <td class="text-center"><?= $i + 1; ?></td>
                            <td><?= html_escape($item->nama ?? '-'); ?></td>
                            <td class="text-center">
                                <?= html_escape($item->kondisi ?? '-'); ?>
                            </td>
                            <td>
                                <?= !empty($item->problem) ? nl2br(html_escape($item->problem)) : '-'; ?>
                            </td>
                            <td>
                                <?= !empty($item->tindakan) ? nl2br(html_escape($item->tindakan)) : '-'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Tidak ada data peralatan
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <br>
    <table class="table table-bordered mb-2">
        <tbody>
            <tr>
                <th class="bg-light" style="width: 25%;">Catatan</th>
                <td>
                    <?= !empty($kebersihanperalatan->catatan)
                    ? nl2br(html_escape($kebersihanperalatan->catatan))
                    : 'Tidak ada'; ?>
                </td>
            </tr>
        </tbody>
    </table>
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
                        <td><?= html_escape($kebersihanperalatan->username ?? '-'); ?></td>
                        <td class="text-center">
                            <?= $fmt($kebersihanperalatan->created_at ?? null); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><b>Produksi</b></td>
                        <td class="text-center">
                            <?= $status_produksi_badge[$status_produksi] ?? $status_produksi_badge['0']; ?>
                        </td>
                        <td>
                            <?= $status_produksi === '1' ? html_escape($kebersihanperalatan->nama_produksi ?? '-') : '-'; ?>
                        </td>
                        <td class="text-center">
                            <?= $status_produksi !== '0' ? $fmt($kebersihanperalatan->tgl_update_produksi ?? null) : '-'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td><b>Supervisor</b></td>
                        <td class="text-center">
                            <?= $status_spv_badge[$status_spv] ?? $status_spv_badge['0']; ?>
                        </td>
                        <td>
                            <?= $status_spv !== '0' ? html_escape($kebersihanperalatan->nama_spv ?? '-') : '-'; ?>
                        </td>
                        <td class="text-center">
                            <?= $status_spv !== '0' ? $fmt($kebersihanperalatan->tgl_update_spv ?? null) : '-'; ?>
                        </td>
                    </tr>

                    <?php if ($status_produksi === '2' || !empty($kebersihanperalatan->catatan_produksi)): ?>
                        <tr>
                            <th class="bg-light">Catatan Produksi</th>
                            <td colspan="3">
                                <?= !empty($kebersihanperalatan->catatan_produksi) ? nl2br(html_escape($kebersihanperalatan->catatan_produksi)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($status_spv === '2' || !empty($kebersihanperalatan->catatan_spv)): ?>
                        <tr>
                            <th class="bg-light">Catatan Supervisor</th>
                            <td colspan="3">
                                <?= !empty($kebersihanperalatan->catatan_spv) ? nl2br(html_escape($kebersihanperalatan->catatan_spv)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>