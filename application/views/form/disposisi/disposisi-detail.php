<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Detail Disposisi Produk dan Prosedur</h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] . '?search=' . urlencode($this->input->get('search')) : base_url('disposisi-verifikasi'); ?>">
                    <i class="fas fa-arrow-left"></i> Daftar Disposisi Produk dan Prosedur
                </a>
            </li>
        </ol>
    </nav>

    <?php
    $status_produksi = (string) ($disposisi->status_produksi ?? '0');
    $status_spv = (string) ($disposisi->status_spv ?? '0');

    $datetime = !empty($disposisi->date) ? strtotime($disposisi->date) : false;

    $fmt = function ($tgl) {
        return !empty($tgl) ? date('d-m-Y H:i', strtotime($tgl)) : '-';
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
    ?>

    <div id="detailContent">
        <!-- INFORMASI DISPOSISI -->
        <div class="card shadow mb-4">
            <div class="card-header font-weight-bold">
                <i class="fas fa-info-circle mr-1"></i> Informasi Disposisi
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Tanggal</div>
                        <div class="font-weight-bold">
                            <?= $datetime ? date('d-m-Y', $datetime) : '-'; ?>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Nomor</div>
                        <div class="font-weight-bold">
                            <?= html_escape($disposisi->nomor ?? '-'); ?>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">Kepada</div>
                        <div class="font-weight-bold">
                            <?= html_escape($disposisi->kepada ?? '-'); ?>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small">CC</div>
                        <div class="font-weight-bold">
                          <?= !empty($disposisi->cc) ? nl2br(html_escape($disposisi->cc)) : '-'; ?>
                      </div>
                  </div>
              </div>
          </div>
      </div>

      <!-- DETAIL DISPOSISI -->
      <div class="card shadow mb-4">
        <div class="card-header font-weight-bold">
            <i class="fas fa-clipboard-list mr-1"></i> Detail Disposisi
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th class="bg-light">Disposisi</th>
                            <td><?= !empty($disposisi->disposisi) ? nl2br(html_escape($disposisi->disposisi)) : '-'; ?></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Dasar Disposisi</th>
                            <td>
                                <?= !empty($disposisi->dasar_disposisi) ? nl2br(html_escape($disposisi->dasar_disposisi)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Uraian Disposisi</th>
                            <td>
                                <?= !empty($disposisi->uraian_disposisi) ? nl2br(html_escape($disposisi->uraian_disposisi)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Catatan</th>
                            <td>
                                <?= !empty($disposisi->catatan) ? nl2br(html_escape($disposisi->catatan)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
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
                        <td><?= html_escape($disposisi->username ?? '-'); ?></td>
                        <td class="text-center">
                            <?= $fmt($disposisi->created_at ?? null); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><b>Produksi</b></td>
                        <td class="text-center">
                            <?= $status_produksi_badge[$status_produksi] ?? $status_produksi_badge['0']; ?>
                        </td>
                        <td>
                            <?= $status_produksi !== '0' ? html_escape($disposisi->nama_produksi ?? '-') : '-'; ?>
                        </td>
                        <td class="text-center">
                            <?= $status_produksi !== '0' ? $fmt($disposisi->tgl_update_produksi ?? null) : '-'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td><b>Supervisor</b></td>
                        <td class="text-center">
                            <?= $status_spv_badge[$status_spv] ?? $status_spv_badge['0']; ?>
                        </td>
                        <td>
                            <?= $status_spv !== '0' ? html_escape($disposisi->nama_spv ?? '-') : '-'; ?>
                        </td>
                        <td class="text-center">
                            <?= $status_spv !== '0' ? $fmt($disposisi->tgl_update_spv ?? null) : '-'; ?>
                        </td>
                    </tr>

                    <?php if ($status_produksi === '2' || !empty($disposisi->catatan_produksi)): ?>
                        <tr>
                            <th class="bg-light">Catatan Produksi</th>
                            <td colspan="3">
                                <?= !empty($disposisi->catatan_produksi) ? nl2br(html_escape($disposisi->catatan_produksi)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($status_spv === '2' || !empty($disposisi->catatan_spv)): ?>
                        <tr>
                            <th class="bg-light">Catatan Supervisor</th>
                            <td colspan="3">
                                <?= !empty($disposisi->catatan_spv) ? nl2br(html_escape($disposisi->catatan_spv)) : 'Tidak ada'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>