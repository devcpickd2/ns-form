<?php
// 1. Persiapan data
$selected_module = $selected_module ?? '';

// table_name => nama_form (hanya form yang punya table_name)
$module_list = [];
foreach ($form_list as $form) {
    if (!empty($form->table_name)) {
        $module_list[$form->table_name] = $form->nama_form;
    }
}

$success = $this->session->flashdata('success'); 
$error   = $this->session->flashdata('error');

// Konfigurasi parameter modul Suhu: satu-satunya tempat yang perlu diubah
// bila ada area / parameter baru.
$parameter_suhu = [
    'produksi' => [
        'label' => 'Ruang Produksi',
        'items' => [
            ['field' => 'suhu_produksi', 'label' => 'Suhu', 'unit' => '°C'],
            ['field' => 'rh_produksi',   'label' => 'RH',   'unit' => '%'],
        ],
    ],
    'packing' => [
        'label' => 'Area Packing',
        'items' => [
            ['field' => 'suhu_packing', 'label' => 'Suhu', 'unit' => '°C'],
            ['field' => 'rh_packing',   'label' => 'RH',   'unit' => '%'],
        ],
    ],
    'gudang' => [
        'label' => 'Gudang Finish Good',
        'items' => [
            ['field' => 'suhu_gudang', 'label' => 'Suhu', 'unit' => '°C'],
            ['field' => 'rh_gudang',   'label' => 'RH',   'unit' => '%'],
        ],
    ],
];

// Peta field => area dan field => satuan, diturunkan dari $parameter_suhu
$field_area = [];
$field_unit = [];
foreach ($parameter_suhu as $area_key => $area) {
    foreach ($area['items'] as $parameter) {
        $field_area[$parameter['field']] = $area_key;
        $field_unit[$parameter['field']] = $parameter['unit'];
    }
}

// field kolom berdasarkan label
$field_label = [];
foreach ($parameter_suhu as $area_key => $area) {
    foreach ($area['items'] as $parameter) {
        $field_label[$parameter['field']] = $parameter['label'] . ' ' . $area['label'];
    }
} 

// Aturan suhu yang sudah tersimpan (dipakai modal edit)
$aturan_suhu = [];
foreach ($master_audit as $item) {
    if ($item->form_type === 'suhu') {
        $aturan_suhu[$item->field_name] = [
            'standard_min' => $item->standard_min,
            'standard_max' => $item->standard_max,
            'is_active'    => (int) $item->is_active,
        ];
    }
}

// aturan standar sanitasi
$parameter_sanitasi = [
    'std_handbasin' => [
        'label' => 'Standar Handbasin (50 ppm)',
        'options' => ['Sesuai', 'Tidak Sesuai']
    ]
];
$field_label['std_handbasin'] = 'Sanitasi Handbasin (50 ppm)';

// aturan kebersihan karyawan
$parameter_kebersihan_karyawan = [
    'seragam' => [
        'label' => 'Seragam',
        'options' => ['ok' => 'Oke', 'tidak oke' => 'Tidak Oke', 'tidak dipakai' => 'Tidak Dipakai']
    ],
    'apron' => [
        'label' => 'Apron',
        'options' => ['ok' => 'Oke', 'tidak oke' => 'Tidak Oke', 'tidak dipakai' => 'Tidak Dipakai']
    ],
    'tangan_kuku' => [
        'label' => 'Tangan dan Kuku',
        'options' => ['ok' => 'Oke', 'tidak oke' => 'Tidak Oke', 'tidak dipakai' => 'Tidak Dipakai']
    ],
    'kosmetik' => [
        'label' => 'Kosmetik',
        'options' => ['ok' => 'Oke', 'tidak oke' => 'Tidak Oke', 'tidak dipakai' => 'Tidak Dipakai']
    ],
    'perhiasan' => [
        'label' => 'Perhiasan',
        'options' => ['ok' => 'Oke', 'tidak oke' => 'Tidak Oke', 'tidak dipakai' => 'Tidak Dipakai']
    ],
    'masker' => [
        'label' => 'Masker',
        'options' => ['ok' => 'Oke', 'tidak oke' => 'Tidak Oke', 'tidak dipakai' => 'Tidak Dipakai']
    ],
    'topi_hairnet' => [
        'label' => 'Topi / Hairnet',
        'options' => ['ok' => 'Oke', 'tidak oke' => 'Tidak Oke', 'tidak dipakai' => 'Tidak Dipakai']
    ],
    'sepatu' => [
        'label' => 'Sepatu Kerja',
        'options' => ['ok' => 'Oke', 'tidak oke' => 'Tidak Oke', 'tidak dipakai' => 'Tidak Dipakai']
    ]
];

$field_label = $field_label ?? [];
foreach ($parameter_kebersihan_karyawan as $field => $parameter) {
    $field_label[$field] = $parameter['label'];
}
$field_label['kebersihan_karyawan'] = 'Kebersihan Karyawan';

// Aturan kebersihan peralatan
$parameter_kebersihan_peralatan = [
    'kondisi' => [
        'label' => 'Kondisi Peralatan',
        'options' => [
            'Bersih' => 'Bersih',
            'Kotor' => 'Kotor'
        ]
    ]
];

$field_label['kebersihan_peralatan'] = 'Kebersihan Peralatan';
$field_label['kondisi'] = 'Kondisi Peralatan';

// Aturan Kondisi Kerja
$parameter_kondisi_kerja = [
    'kondisi_higiene' => [
        'label' => 'Higiene Karyawan',
        'options' => ['1' => '1 - Berdebu', '2' => '2 - Basah, ada genangan air', '3' => '3 - Sisa produksi (remah-remah roti, tepung, sisa adonan)', '4' => '4 - Noda (karat, cat, tinta)', '5' => '5 - Pertumbuhan Mikroorganisme (jamur, bau busuk, biofilm)', '6' => '6 - Kontak / kontaminasi material non halal', '7' => '7 - Higiene karyawan tidak sesuai GMP', '✓' => '✓ - Ok, Sesuai SSOP, bersih, bebas najis / material non halal', 'X' => 'X - Tidak Ok, tidak sesuai SSOP', '−' => '− - Tidak ada / Tidak digunakan']
    ],
    'kondisi_kebersihan' => [
        'label' => 'Kebersihan Area/Ruangan',
        'options' => ['1' => '1 - Berdebu', '2' => '2 - Basah, ada genangan air', '3' => '3 - Sisa produksi (remah-remah roti, tepung, sisa adonan)', '4' => '4 - Noda (karat, cat, tinta)', '5' => '5 - Pertumbuhan Mikroorganisme (jamur, bau busuk, biofilm)', '6' => '6 - Kontak / kontaminasi material non halal', '7' => '7 - Higiene karyawan tidak sesuai GMP', '✓' => '✓ - Ok, Sesuai SSOP, bersih, bebas najis / material non halal', 'X' => 'X - Tidak Ok, tidak sesuai SSOP', '−' => '− - Tidak ada / Tidak digunakan']
    ]
];
$field_label['kondisi_higiene'] = 'Higiene Karyawan';
$field_label['kondisi_kebersihan'] = 'Kebersihan Area/Ruangan';
$field_label['kondisi_kerja'] = 'Kondisi Kerja';

// Aturan Kebersihan Ruang
$kondisi_ruang_options = [
    '0' => '0 - Bersih',
    '1' => '1 - Berdebu',
    '2' => '2 - Basah',
    '3' => '3 - Pecah/Retak',
    '4' => '4 - Sisa produksi',
    '5' => '5 - Noda (tinta/karat)',
    '6' => '6 - Pertumbuhan mikroorganisme',
];
$parameter_kebersihan_ruang = [
    'kondisi' => [
        'label' => 'Kondisi Kebersihan Ruang',
        'options' => $kondisi_ruang_options
    ]
];
$field_label['kebersihan_ruang'] = 'Kebersihan Ruang';

$total_nonaktif = max(0, (int) $total_aturan - (int) $total_aktif);
$json_flags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;

function format_standard($value) {
    if ($value === null || $value === '') return $value;
    $formatted = (string) $value;
    return preg_replace('/\.0+$/', '', $formatted);
}
?>

<div class="container-fluid msa-page">
    <div class="msa-hero">
        <div class="ico"><i class="fas fa-sliders-h"></i></div>
        <div>
            <h1>Master standar audit</h1>
            <p>Atur standar parameter audit berdasarkan modul QC. Setiap modul dapat memiliki konfigurasi sendiri.</p>
        </div>
    </div>

    <!-- Notifikasi -->
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i><?= html_escape($success) ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-1"></i><?= html_escape($error) ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>

    <!-- Ringkasan -->
    <div class="row">
        <div class="col-md-4">
            <div class="msa-stat">
                <div class="dot" style="background:#f3edfc;color:#7043bf"><i class="fas fa-layer-group"></i></div>
                <div><b><?= (int) $total_aturan ?></b><span>Total aturan pada daftar</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="msa-stat">
                <div class="dot" style="background:#dcfce7;color:#166534"><i class="fas fa-check-circle"></i></div>
                <div><b><?= (int) $total_aktif ?></b><span>Aturan aktif</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="msa-stat">
                <div class="dot" style="background:#f1f3f5;color:#6c757d"><i class="fas fa-ban"></i></div>
                <div><b><?= $total_nonaktif ?></b><span>Aturan nonaktif</span></div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- ========== Form input ========== -->
        <div class="col-lg-5 mb-2">
            <div class="card msa-card msa-sticky">
                <div class="card-header">
                    <h6><i class="fas fa-plus-circle mr-1"></i> Tambah aturan master audit</h6>
                </div>
                <div class="card-body">
                    <?= form_open('master_audit/tambah', ['class' => 'msa-form', 'id' => 'formMasterAudit', 'novalidate' => 'novalidate']) ?>
                    <div class="form-group">
                        <label class="msa-label" for="form_type">Modul QC <span class="text-danger">*</span></label>
                        <select name="form_type" id="form_type" class="form-control" required>
                            <option value="">Pilih modul QC</option>
                            <?php foreach ($module_list as $table_name => $nama_form): ?>
                                <option value="<?= html_escape($table_name) ?>" <?= set_select('form_type', $table_name) ?>><?= html_escape($nama_form) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih modul QC yang akan dikonfigurasi.</small>
                    </div>

                    <!-- Konfigurasi modul Suhu -->
                    <div id="parameterSuhu" style="display:none">
                        <div class="form-group">
                            <label class="msa-label" for="area_suhu">Area pemeriksaan <span class="text-danger">*</span></label>
                            <select name="area_suhu" id="area_suhu" class="form-control">
                                <option value="">Pilih area</option>
                                <?php foreach ($parameter_suhu as $key => $area): ?>
                                    <option value="<?= html_escape($key) ?>"><?= html_escape($area['label']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <?php foreach ($parameter_suhu as $key => $area): ?>
                            <div class="area-suhu" id="area_<?= html_escape($key) ?>" style="display:none">
                                <p class="small text-muted mb-3">
                                    Standar untuk area <strong><?= html_escape($area['label']) ?></strong>.
                                    Aktifkan parameter yang ingin diatur, lalu isi batas minimum dan maksimum.
                                </p>

                                <?php foreach ($area['items'] as $i => $parameter): ?>
                                    <?php $index = $key . '_' . $i; ?>
                                    <div class="msa-parameter">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <div class="parameter-title"><?= html_escape($parameter['label']) ?> – <?= html_escape($area['label']) ?></div>
                                                <code><?= html_escape($parameter['field']) ?></code>
                                            </div>
                                            <div class="custom-control custom-switch ml-2">
                                                <input type="checkbox" class="custom-control-input parameter-enabled" id="aktif_<?= $index ?>" name="items[<?= $index ?>][enabled]" value="1">
                                                <label class="custom-control-label" for="aktif_<?= $index ?>">Aktif</label>
                                            </div>
                                        </div>

                                        <input type="hidden" name="items[<?= $index ?>][field_name]" value="<?= html_escape($parameter['field']) ?>">

                                        <div class="form-row">
                                            <div class="col-6">
                                                <label class="msa-label" for="min_<?= $index ?>">Standar minimum</label>
                                                <div class="input-group">
                                                    <input type="number" step="any" id="min_<?= $index ?>" name="items[<?= $index ?>][standard_min]" class="form-control parameter-value" placeholder="Minimum" disabled>
                                                    <div class="input-group-append"><span class="input-group-text"><?= html_escape($parameter['unit']) ?></span></div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <label class="msa-label" for="max_<?= $index ?>">Standar maksimum</label>
                                                <div class="input-group">
                                                    <input type="number" step="any" id="max_<?= $index ?>" name="items[<?= $index ?>][standard_max]" class="form-control parameter-value" placeholder="Maksimum" disabled>
                                                    <div class="input-group-append"><span class="input-group-text"><?= html_escape($parameter['unit']) ?></span></div>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="parameter-hint"><i class="fas fa-info-circle mr-1"></i>Aktifkan parameter ini untuk mengisi standar.</p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Konfigurasi modul Sanitasi -->
                    <div id="parameterSanitasi" style="display:none">
                        <?php foreach ($parameter_sanitasi as $field => $parameter): ?>
                            <div class="msa-parameter">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="parameter-title">
                                        <?= html_escape($parameter['label']) ?>
                                    </div>
                                    <div class="custom-control custom-switch ml-2">
                                        <input type="checkbox" class="custom-control-input sanitasi-enabled" id="aktif_sanitasi" name="items[sanitasi_0][enabled]" value="1">
                                        <label class="custom-control-label" for="aktif_sanitasi">Aktif</label>
                                    </div>
                                </div>
                                <input type="hidden" name="items[sanitasi_0][field_name]" value="<?= html_escape($field) ?>">
                                <div class="form-group mb-0">
                                    <label class="msa-label" for="std_handbasin">Standar</label>
                                    <select id="std_handbasin" name="items[sanitasi_0][standard_value]" class="form-control sanitasi-value" disabled>
                                        <option value="">Pilih standar</option>
                                        <?php foreach ($parameter['options'] as $option): ?>
                                            <option value="<?= html_escape($option) ?>"><?= html_escape($option) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <p class="parameter-hint">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Aktifkan parameter untuk memilih standar sanitasi.
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Konfigurasi Kebersihan Karyawan -->
                    <div id="parameterKebersihanKaryawan" style="display:none">
                        <?php foreach ($parameter_kebersihan_karyawan as $field => $parameter): ?>
                            <?php $key = 'kebersihan_' . array_search($field, array_keys($parameter_kebersihan_karyawan), true); ?>
                            <div class="msa-parameter mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="parameter-title"><?= html_escape($parameter['label']) ?></div>
                                        <code><?= html_escape($field) ?></code>
                                    </div>
                                    <div class="custom-control custom-switch ml-2">
                                        <input type="checkbox" class="custom-control-input kebersihan-karyawan-enabled" id="aktif_<?= $key ?>" name="items[<?= $key ?>][enabled]" value="1">
                                        <label class="custom-control-label" for="aktif_<?= $key ?>">Aktif</label>
                                    </div>
                                </div>
                                <input type="hidden" name="items[<?= $key ?>][field_name]" value="<?= html_escape($field) ?>">
                                <div class="form-group mb-0">
                                    <label class="msa-label" for="std_<?= $key ?>">Standar <?= html_escape($parameter['label']) ?></label>
                                    <select id="std_<?= $key ?>" name="items[<?= $key ?>][standard_value]" class="form-control kebersihan-karyawan-value" disabled>
                                        <option value="">Pilih standar</option>
                                        <?php foreach ($parameter['options'] as $value => $label): ?>
                                            <option value="<?= html_escape($value) ?>"><?= html_escape($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Konfigurasi Kebersihan Peralatan -->
                    <div id="parameterKebersihanPeralatan" style="display:none">
                        <?php foreach ($parameter_kebersihan_peralatan as $field => $parameter): ?>
                            <div class="msa-parameter mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="parameter-title"><?= html_escape($parameter['label']) ?></div>
                                        <code><?= html_escape($field) ?></code>
                                    </div>
                                    <div class="custom-control custom-switch ml-2">
                                        <input type="checkbox" class="custom-control-input kebersihan-peralatan-enabled" id="aktif_peralatan_<?= html_escape($field) ?>" name="items[kebersihan_peralatan_0][enabled]" value="1">
                                        <label class="custom-control-label" for="aktif_peralatan_<?= html_escape($field) ?>">Aktif</label>
                                    </div>
                                </div>
                                <input type="hidden" name="items[kebersihan_peralatan_0][field_name]" value="<?= html_escape($field) ?>">
                                <div class="form-group mb-0">
                                    <label class="msa-label" for="std_peralatan_<?= html_escape($field) ?>">Standar kondisi</label>
                                    <select id="std_peralatan_<?= html_escape($field) ?>" name="items[kebersihan_peralatan_0][standard_value]" class="form-control kebersihan-peralatan-value" disabled>
                                        <option value="">Pilih standar</option>
                                        <?php foreach ($parameter['options'] as $value => $label): ?>
                                            <option value="<?= html_escape($value) ?>"><?= html_escape($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <p class="parameter-hint">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Standar ini berlaku untuk seluruh nama peralatan.
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Konfigurasi Kondisi Kerja -->
                    <div id="parameterKondisiKerja" style="display:none">
                        <?php foreach ($parameter_kondisi_kerja as $field => $parameter): ?>
                            <?php $key = 'kondisi_kerja_' . array_search($field, array_keys($parameter_kondisi_kerja), true); ?>
                            <div class="msa-parameter mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div><div class="parameter-title"><?= html_escape($parameter['label']) ?></div><code><?= html_escape($field) ?></code></div>
                                    <div class="custom-control custom-switch ml-2">
                                        <input type="checkbox" class="custom-control-input kondisi-kerja-enabled" id="aktif_<?= $key ?>" name="items[<?= $key ?>][enabled]" value="1">
                                        <label class="custom-control-label" for="aktif_<?= $key ?>">Aktif</label>
                                    </div>
                                </div>
                                <input type="hidden" name="items[<?= $key ?>][field_name]" value="<?= html_escape($field) ?>">
                                <div class="form-group mb-0">
                                    <label class="msa-label" for="std_<?= $key ?>">Standar <?= html_escape($parameter['label']) ?></label>
                                    <select id="std_<?= $key ?>" name="items[<?= $key ?>][standard_value]" class="form-control kondisi-kerja-value" disabled>
                                        <option value="">Pilih standar</option>
                                        <?php foreach ($parameter['options'] as $value => $label): ?>
                                            <option value="<?= html_escape($value) ?>"><?= html_escape($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Konfigurasi Kebersihan Ruang -->
                    <div id="parameterKebersihanRuang" style="display:none">
                        <?php foreach ($parameter_kebersihan_ruang as $field => $parameter): ?>
                            <div class="msa-parameter mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <div class="parameter-title"><?= html_escape($parameter['label']) ?></div>
                                        <code><?= html_escape($field) ?></code>
                                    </div>
                                    <div class="custom-control custom-switch ml-2">
                                        <input type="checkbox" class="custom-control-input kebersihan-ruang-enabled" id="aktif_ruang_<?= html_escape($field) ?>" name="items[kebersihan_ruang_0][enabled]" value="1">
                                        <label class="custom-control-label" for="aktif_ruang_<?= html_escape($field) ?>">Aktif</label>
                                    </div>
                                </div>
                                <input type="hidden" name="items[kebersihan_ruang_0][field_name]" value="<?= html_escape($field) ?>">
                                <div class="form-group mb-0">
                                    <label class="msa-label" for="std_ruang_<?= html_escape($field) ?>">Standar kondisi</label>
                                    <select id="std_ruang_<?= html_escape($field) ?>" name="items[kebersihan_ruang_0][standard_value]" class="form-control kebersihan-ruang-value" disabled>
                                        <option value="">Pilih standar</option>
                                        <?php foreach ($parameter['options'] as $value => $label): ?>
                                            <option value="<?= html_escape($value) ?>"><?= html_escape($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <p class="parameter-hint">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Standar ini berlaku untuk seluruh bagian ruangan (Lantai, Dinding, dst).
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- pilih modul -->
                    <div id="pesanPilihModul" class="alert alert-light border small">
                        <i class="fas fa-info-circle text-primary mr-1"></i>
                        Pilih modul QC untuk mengatur standar audit.
                    </div>
                    <div id="addError" class="alert alert-danger msa-form-error" role="alert"></div>
                    <!-- button save aturan -->
                    <button type="submit" id="btnSimpanAudit" class="btn btn-success btn-block shadow-sm" style="display:none">
                        <i class="fas fa-check-double mr-1"></i> Simpan aturan audit
                    </button>
                    <?= form_close() ?>
                </div>
            </div>
        </div>

        <!-- ========== Daftar aturan ========== -->
        <div class="col-lg-7 mb-2">
            <div class="card msa-card">
                <div class="card-header">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <h6 class="mb-2 mb-md-0"><i class="fas fa-list mr-1"></i> Daftar aturan</h6>
                        <form method="get" action="<?= base_url('master_audit') ?>" class="form-inline">
                            <label class="sr-only" for="filter_module">Filter modul</label>
                            <select name="module" id="filter_module" class="form-control form-control-sm mr-2 mb-1" onchange="this.form.submit()">
                                <option value="">Semua modul</option>
                                <?php foreach ($module_list as $table_name => $nama_form): ?>
                                    <option value="<?= html_escape($table_name) ?>" <?= $selected_module === $table_name ? 'selected' : '' ?>>
                                        <?= html_escape($nama_form) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (!empty($selected_module)): ?>
                                <a href="<?= base_url('master_audit') ?>" class="btn btn-outline-danger btn-sm mb-1" title="Reset filter">
                                    <i class="fas fa-times"></i> Reset
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table msa-table">
                        <thead>
                            <tr>
                                <th>Modul</th>
                                <th>Kolom</th>
                                <th>Standar</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($master_audit)): ?>
                                <?php foreach ($master_audit as $item): ?>
                                    <?php
                                    $is_active = (int) $item->is_active === 1;
                                    $has_range = $item->standard_min !== null || $item->standard_max !== null;
                                    $has_value = $item->standard_value !== null && $item->standard_value !== '';
                                    $unit      = $field_unit[$item->field_name] ?? '';
                                    $edit_area = ($item->form_type === 'suhu' && isset($field_area[$item->field_name]));
                                    $is_ruang    = $item->form_type === 'kebersihan_ruang';
                                    $label_kolom = ($is_ruang && $item->field_name === 'kondisi') ? 'Kondisi Kebersihan Ruang' : ($field_label[$item->field_name] ?? ucwords(str_replace('_', ' ', $item->field_name)));
                                    $tampil_nilai = $is_ruang ? ($kondisi_ruang_options[$item->standard_value] ?? $item->standard_value) : format_standard($item->standard_value);
                                    ?>
                                    <tr class="<?= $is_active ? '' : 'is-inactive' ?>">
                                        <td><div class="cell-title"><?= html_escape($module_list[$item->form_type] ?? $item->form_type) ?></div></td>
                                        <td>
                                            <div class="cell-title">
                                                <?= html_escape($field_label[$item->field_name] ?? ucwords(str_replace('_', ' ', $item->field_name))) ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($has_range): ?>
                                                <span class="msa-tag">
                                                    <?= $item->standard_min !== null ? html_escape(format_standard($item->standard_min)) : '−∞' ?>
                                                    s.d.
                                                    <?= $item->standard_max !== null ? html_escape(format_standard($item->standard_max)) : '+∞' ?>
                                                    <?= html_escape($unit) ?>
                                                </span>
                                            <?php endif; ?>

                                            <?php if ($has_value): ?>
                                                <div class="<?= $has_range ? 'mt-1' : '' ?>">
                                                    <span class="msa-tag"><?= html_escape(format_standard($item->standard_value)) ?></span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!$has_range && !$has_value): ?>
                                                <span class="text-muted">Belum ditentukan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($is_active): ?>
                                                <span class="badge badge-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <!-- editor -->
                                            <?php if ($edit_area): ?>
                                                <button type="button" class="btn btn-sm btn-light text-warning btn-action btn-edit-area" data-area="<?= html_escape($field_area[$item->field_name]) ?>" data-field="<?= html_escape($item->field_name) ?>" title="Edit konfigurasi">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php elseif ($item->form_type === 'sanitasi'): ?>
                                                <button type="button" class="btn btn-sm btn-light text-warning btn-action btn-edit-sanitasi" data-uuid="<?= html_escape($item->uuid) ?>" data-field="<?= html_escape($item->field_name) ?>" data-label="<?= html_escape($field_label[$item->field_name] ?? $item->field_name) ?>" data-value="<?= html_escape($item->standard_value) ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php elseif ($item->form_type === 'kebersihan_karyawan'): ?>
                                                <button type="button" class="btn btn-sm btn-light text-warning btn-action btn-edit-kebersihan" data-uuid="<?= html_escape($item->uuid) ?>" data-field="<?= html_escape($item->field_name) ?>" data-label="<?= html_escape($field_label[$item->field_name] ?? $item->field_name) ?>" data-value="<?= html_escape($item->standard_value) ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php elseif ($item->form_type === 'kebersihan_peralatan'): ?>
                                                <button type="button" class="btn btn-sm btn-light text-warning btn-action btn-edit-peralatan" data-uuid="<?= html_escape($item->uuid) ?>" data-field="<?= html_escape($item->field_name) ?>" data-label="<?= html_escape($field_label[$item->field_name] ?? $item->field_name) ?>" data-value="<?= html_escape($item->standard_value) ?>" data-active="<?= $is_active ? '1' : '0' ?>" title="Edit konfigurasi">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php elseif ($item->form_type === 'kondisi_kerja'): ?>
                                                <button type="button" class="btn btn-sm btn-light text-warning btn-action btn-edit-kondisi-kerja" data-uuid="<?= html_escape($item->uuid) ?>" data-field="<?= html_escape($item->field_name) ?>" data-label="<?= html_escape($field_label[$item->field_name] ?? $item->field_name) ?>" data-value="<?= html_escape($item->standard_value) ?>" data-active="<?= $is_active ? '1' : '0' ?>" title="Edit konfigurasi"><i class="fas fa-edit"></i>
                                                </button>
                                            <?php elseif ($item->form_type === 'kebersihan_ruang'): ?>
                                                <button type="button" class="btn btn-sm btn-light text-warning btn-action btn-edit-ruang" data-uuid="<?= html_escape($item->uuid) ?>" data-field="<?= html_escape($item->field_name) ?>" data-label="Kondisi Kebersihan Ruang" data-value="<?= html_escape($item->standard_value) ?>" data-active="<?= $is_active ? '1' : '0' ?>" title="Edit konfigurasi">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php else: ?>
                                                <a href="<?= base_url('master_audit/edit/' . rawurlencode($item->uuid)) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($is_active): ?>
                                                <?= form_open('master_audit/nonaktifkan/' . rawurlencode($item->uuid), ['style' => 'display:inline-block', 'onsubmit' => "return confirm('Nonaktifkan aturan ini?')"]) ?>
                                                <button type="submit" class="btn btn-sm btn-light text-danger btn-action" title="Nonaktifkan" aria-label="Nonaktifkan <?= html_escape($item->field_name) ?>">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                                <?= form_close() ?>
                                            <?php endif; ?>
                                            <?= form_open( 'master_audit/hapus/' . rawurlencode($item->uuid), ['style' => 'display:inline-block', 'onsubmit' => "return confirm('Yakin ingin menghapus aturan audit ini secara permanen?')"] ) ?> <button type="submit" class="btn btn-sm btn-light text-danger btn-action" title="Hapus permanen" aria-label="Hapus <?= html_escape($item->field_name) ?>"> <i class="fas fa-trash"></i> </button> <?= form_close() ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">
                                        <div class="msa-empty">
                                            <i class="fas fa-clipboard-list"></i>
                                            Belum ada aturan audit untuk form ini.
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($total_halaman > 1): ?>
                    <div class="card-footer d-flex flex-wrap justify-content-between align-items-center">
                        <small class="text-muted mb-2 mb-md-0">
                            Menampilkan <?= $offset + 1 ?>–<?= min($offset + count($master_audit), $total_aturan) ?>
                            dari <?= $total_aturan ?> aturan
                        </small>
                        <nav aria-label="Pagination aturan audit">
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item <?= $halaman_sekarang <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= base_url('master_audit') ?>?<?= http_build_query(array_filter(['module' => $selected_module, 'page' => $halaman_sekarang - 1], function ($value) { return $value !== null && $value !== ''; })) ?>"> 
                                        &laquo;
                                    </a>
                                </li>

                                <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                                    <li class="page-item <?= $i === $halaman_sekarang ? 'active' : '' ?>">
                                        <a class="page-link" href="<?= base_url('master_audit') ?>?<?= http_build_query(array_filter(['module' => $selected_module, 'page' => $i], function ($value) { return $value !== null && $value !== ''; })) ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <li class="page-item <?= $halaman_sekarang >= $total_halaman ? 'disabled' : '' ?>">
                                    <a class="page-link" href="<?= base_url('master_audit') ?>?<?= http_build_query(array_filter(['module' => $selected_module, 'page' => $halaman_sekarang + 1], function ($value) { return $value !== null && $value !== ''; })) ?>">
                                        &raquo;
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
                <!-- batas tabel -->
            </div>

            <!-- Informasi penerapan -->
            <div class="card msa-card mt-3">
                <div class="card-body">
                    <h6 class="text-purple font-weight-bold mb-"><i class="fas fa-sort-amount-down mr-1"></i> Informasi penerapan aturan</h6>
                    <div class="msa-priority">
                        <i class="fas fa-sliders-h text-purple"></i>
                        <div><b>Standar minimum / maksimum</b><p>Menentukan rentang nilai sesuai standar yang diinput user.</p></div>
                    </div>
                    <div class="msa-priority">
                        <i class="fas fa-check-circle text-success"></i>
                        <div><b>Parameter aktif</b><p>Hanya parameter yang dicentang dan tersimpan sebagai aturan aktif yang digunakan dalam penerapan audit.</p></div>
                    </div>
                    <div class="msa-priority">
                        <i class="fas fa-shield-alt text-secondary"></i>
                        <div><b>Data asli tetap aman</b><p>Penerapan audit harus dibatasi pada salinan audit, bukan data produksi asli.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- batas container -->

<!-- ========== Modal edit (format input sama dengan form Suhu) ========== -->
<div class="modal fade" id="modalEditAudit" tabindex="-1" role="dialog" aria-labelledby="modalEditAuditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <?= form_open('master_audit/edit_area/produksi', ['id' => 'formEditAudit', 'class' => 'msa-form', 'novalidate' => 'novalidate']) ?>
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditAuditLabel">Edit konfigurasi suhu</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="msa-label" for="edit_area_suhu">Area pemeriksaan</label>
                    <select id="edit_area_suhu" class="form-control" disabled>
                        <?php foreach ($parameter_suhu as $key => $area): ?>
                            <option value="<?= html_escape($key) ?>"><?= html_escape($area['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="edit_parameter_suhu"></div>
                <div id="editError" class="alert alert-danger msa-form-error mb-0" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan perubahan</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Modal Edit Sanitasi -->
<div class="modal fade" id="modalEditSanitasi" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <?= form_open('master_audit/edit_sanitasi', ['id' => 'formEditSanitasi']) ?>
            <div class="modal-header">
                <h5 class="modal-title">Edit konfigurasi Sanitasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php foreach ($parameter_sanitasi as $field => $parameter): ?>
                    <?php
                    $aturan = null;
                    foreach ($master_audit as $item) {
                        if ($item->form_type === 'sanitasi' && $item->field_name === $field) {
                            $aturan = $item;
                            break;
                        }
                    }
                    $aktif = $aturan && (int) $aturan->is_active === 1;
                    ?>
                    <div class="msa-parameter <?= $aktif ? 'active' : '' ?>">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="parameter-title"><?= html_escape($parameter['label']) ?></div>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input edit-sanitasi-enabled" id="edit_aktif_sanitasi" name="items[sanitasi_0][enabled]" value="1" <?= $aktif ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="edit_aktif_sanitasi">Aktif</label>
                            </div>
                        </div>
                        <input type="hidden" name="items[sanitasi_0][field_name]" value="<?= html_escape($field) ?>">
                        <label class="msa-label" for="edit_std_handbasin">Standar</label>
                        <select id="edit_std_handbasin" name="items[sanitasi_0][standard_value]" class="form-control edit-sanitasi-value" <?= $aktif ? '' : 'disabled' ?>>
                            <option value="">Pilih standar</option>
                            <?php foreach ($parameter['options'] as $option): ?>
                                <option value="<?= html_escape($option) ?>"
                                    <?= $aktif && $aturan->standard_value === $option ? 'selected' : '' ?>>
                                    <?= html_escape($option) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
                <div id="editSanitasiError" class="alert alert-danger msa-form-error mb-0"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Simpan perubahan
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Modal Edit Kebersihan Karyawan -->
<div class="modal fade" id="modalEditKebersihan" tabindex="-1" role="dialog" aria-labelledby="modalEditKebersihanLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <?= form_open('master_audit/edit_kebersihankaryawan', ['id' => 'formEditKebersihan']) ?>
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditKebersihanLabel">Edit Kebersihan Karyawan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="uuid" id="edit_kebersihan_uuid">
                <input type="hidden" name="field_name" id="edit_kebersihan_field">
                <div class="msa-parameter" id="editKebersihanCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="parameter-title" id="edit_kebersihan_label">Parameter</div>
                            <code id="edit_kebersihan_code"></code>
                        </div>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="edit_kebersihan_enabled" name="enabled" value="1">
                            <label class="custom-control-label" for="edit_kebersihan_enabled">Aktif</label>
                        </div>
                    </div>
                    <label class="msa-label" for="edit_kebersihan_value">Standar</label>
                    <select name="standard_value" id="edit_kebersihan_value" class="form-control" disabled>
                        <option value="">Pilih standar</option>
                        <?php foreach ($parameter_kebersihan_karyawan['seragam']['options'] as $value => $label): ?>
                            <option value="<?= html_escape($value) ?>"><?= html_escape($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="editKebersihanError" class="alert alert-danger msa-form-error mb-0"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Simpan perubahan
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Modal Edit Kebersihan Peralatan -->
<div class="modal fade" id="modalEditPeralatan" tabindex="-1" role="dialog" aria-labelledby="modalEditPeralatanLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <?= form_open('master_audit/edit_kebersihanperalatan', ['id' => 'formEditPeralatan']) ?>
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditPeralatanLabel">Edit Kebersihan Peralatan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="uuid" id="edit_peralatan_uuid">
                <input type="hidden" name="field_name" id="edit_peralatan_field">
                <div class="msa-parameter" id="editPeralatanCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="parameter-title" id="edit_peralatan_label">Kondisi Peralatan</div>
                            <code id="edit_peralatan_code">kondisi</code>
                        </div>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="edit_peralatan_enabled" name="enabled" value="1">
                            <label class="custom-control-label" for="edit_peralatan_enabled">Aktif</label>
                        </div>
                    </div>
                    <label class="msa-label" for="edit_peralatan_value">Standar kondisi</label>
                    <select name="standard_value" id="edit_peralatan_value" class="form-control">
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="Bersih">Bersih</option>
                        <option value="Kotor">Kotor</option>
                    </select>
                </div>
                <div id="editPeralatanError" class="alert alert-danger msa-form-error mb-0"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Simpan perubahan
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Modal Edit Kondisi Kerja -->
<div class="modal fade" id="modalEditKondisiKerja" tabindex="-1" role="dialog" aria-labelledby="modalEditKondisiKerjaLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <?= form_open('master_audit/edit_kondisi_kerja', ['id' => 'formEditKondisiKerja']) ?>
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditKondisiKerjaLabel">Edit Kondisi Kerja</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="uuid" id="edit_kondisi_kerja_uuid">
                <input type="hidden" name="field_name" id="edit_kondisi_kerja_field">
                <div class="msa-parameter" id="editKondisiKerjaCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="parameter-title" id="edit_kondisi_kerja_label">Parameter</div>
                            <code id="edit_kondisi_kerja_code"></code>
                        </div>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="edit_kondisi_kerja_enabled" name="enabled" value="1">
                            <label class="custom-control-label" for="edit_kondisi_kerja_enabled">Aktif</label>
                        </div>
                    </div>
                    <label class="msa-label" for="edit_kondisi_kerja_value">Standar</label>
                    <select name="standard_value" id="edit_kondisi_kerja_value" class="form-control" disabled>
                        <option value="">Pilih standar</option>
                        <?php foreach ($parameter_kondisi_kerja['kondisi_higiene']['options'] as $value => $label): ?>
                            <option value="<?= html_escape($value) ?>"><?= html_escape($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="editKondisiKerjaError" class="alert alert-danger msa-form-error mb-0"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan perubahan</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Modal Edit Kebersihan Ruang -->
<div class="modal fade" id="modalEditRuang" tabindex="-1" role="dialog" aria-labelledby="modalEditRuangLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <?= form_open('master_audit/edit_kebersihanruang', ['id' => 'formEditRuang']) ?>
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditRuangLabel">Edit Kebersihan Ruang</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="uuid" id="edit_ruang_uuid">
                <input type="hidden" name="field_name" id="edit_ruang_field">
                <div class="msa-parameter" id="editRuangCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="parameter-title" id="edit_ruang_label">Kondisi Kebersihan Ruang</div>
                            <code id="edit_ruang_code">kondisi</code>
                        </div>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="edit_ruang_enabled" name="enabled" value="1">
                            <label class="custom-control-label" for="edit_ruang_enabled">Aktif</label>
                        </div>
                    </div>
                    <label class="msa-label" for="edit_ruang_value">Standar kondisi</label>
                    <select name="standard_value" id="edit_ruang_value" class="form-control" disabled>
                        <option value="">Pilih standar</option>
                        <?php foreach ($kondisi_ruang_options as $value => $label): ?>
                            <option value="<?= html_escape($value) ?>"><?= html_escape($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="editRuangError" class="alert alert-danger msa-form-error mb-0"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Simpan perubahan</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
    $(function () {
        'use strict';
        const aturanSuhu    = <?= json_encode($aturan_suhu, $json_flags) ?>;
        const parameterSuhu = <?= json_encode($parameter_suhu, $json_flags) ?>;
        const EDIT_URL      = <?= json_encode(base_url('master_audit/edit_area/'), $json_flags) ?>;
        const MODUL_SUHU    = 'suhu';

        // Helper
        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        function showError($box, message) {
            $box.text(message).stop(true, true).slideDown(120);
        }

        function clearError($box) {
            $box.hide().text('');
        }

    /**
     * Validasi kartu parameter yang dicentang.
     * Mengembalikan pesan error, atau '' bila semua valid.
     */
        function validateParameters($checked) {
            let message = '';
            let firstInvalid = null;

            $checked.each(function () {
                const $card    = $(this).closest('.msa-parameter');
                const $min     = $card.find('[name$="[standard_min]"]');
                const $max     = $card.find('[name$="[standard_max]"]');
                const min      = $min.val();
                const max      = $max.val();
                const isEmpty  = min === '' || max === '';
                const notNum   = !Number.isFinite(Number(min)) || !Number.isFinite(Number(max));
                const reversed = !isEmpty && !notNum && Number(min) > Number(max);

                if (isEmpty || notNum || reversed) {
                    $min.add($max).addClass('is-invalid');
                    firstInvalid = firstInvalid || $min;
                    message = message || (reversed
                        ? 'Standar minimum tidak boleh lebih besar dari maksimum.'
                        : 'Isi standar minimum dan maksimum dengan angka yang benar.');
                } else {
                    $min.add($max).removeClass('is-invalid');
                }
            });

            if (firstInvalid) { firstInvalid.trigger('focus'); }
            return message;
        }

        // Hapus tanda error begitu user mengetik ulang
        $(document).on('input', '.parameter-value, .edit-parameter-value', function () {
            $(this).removeClass('is-invalid');
        });
        // Form tambah aturan
        const $formAdd   = $('#formMasterAudit');
        const $formType  = $('#form_type');
        const $areaSuhu  = $('#area_suhu');
        const $addError  = $('#addError');
        const $btnSimpan = $('#btnSimpanAudit');

        function toggleArea() {
            const isSuhu = $formType.val() === MODUL_SUHU;
            const area   = $areaSuhu.val();

            $('.area-suhu').hide();
            if (isSuhu && area) {
                $('#area_' + area).show();
            }

            $('.parameter-enabled').each(function () {
                const $card   = $(this).closest('.msa-parameter');
                const enabled = $(this).is(':checked');
                const visible = isSuhu && $card.closest('.area-suhu').is(':visible');

                $card.toggleClass('active', enabled && visible);
                $card.find('.parameter-value').prop('disabled', !enabled || !visible);
            });
        }

        function toggleModul() {
            const modul = $formType.val();
            const isSuhu = modul === 'suhu';
            const isSanitasi = modul === 'sanitasi';
            const isKebersihanKaryawan = modul === 'kebersihan_karyawan';
            const isKebersihanPeralatan = modul === 'kebersihan_peralatan';
            const isKondisiKerja = modul === 'kondisi_kerja';
            const isKebersihanRuang = modul === 'kebersihan_ruang';
            const tersedia = isSuhu || isSanitasi || isKebersihanKaryawan || isKebersihanPeralatan || isKondisiKerja || isKebersihanRuang;

            $('#parameterSuhu').toggle(isSuhu);
            $('#parameterSanitasi').toggle(isSanitasi);
            $('#parameterKebersihanKaryawan').toggle(isKebersihanKaryawan);
            $('#parameterKebersihanPeralatan').toggle(isKebersihanPeralatan);
            $('#parameterKondisiKerja').toggle(isKondisiKerja);
            $('#parameterKebersihanRuang').toggle(isKebersihanRuang);

            if (!modul) {
                $('#pesanPilihModul').html('<i class="fas fa-info-circle text-primary mr-1"></i>  Pilih modul QC yang ingin dikonfigurasi untuk mengatur standar nilai audit sesuai parameter masing-masing modul.');
            } else if (!tersedia) {
                $('#pesanPilihModul').html('<i class="fas fa-exclamation-circle text-warning mr-1"></i> Modul yang kamu pilih belum tersedia, mohon menghubungi developer untuk penambahan modul yang diinginkan.');
            }

            $('#pesanPilihModul').toggle(!tersedia);
            $btnSimpan.toggle(tersedia);

            clearError($addError);

            if (!isSuhu) {
                $areaSuhu.val('');
                $('.area-suhu').hide();
            }

            toggleArea();

            const $sanitasiCard = $('#parameterSanitasi .msa-parameter');
            const sanitasiAktif = $('#aktif_sanitasi').is(':checked') && isSanitasi;
            $sanitasiCard.toggleClass('active', sanitasiAktif);
            $sanitasiCard.find('.sanitasi-value').prop('disabled', !sanitasiAktif);

            $('#parameterKebersihanKaryawan .msa-parameter').each(function () {
                const $card = $(this);
                const aktif = $card.find('.kebersihan-karyawan-enabled').is(':checked') && isKebersihanKaryawan;
                $card.toggleClass('active', aktif);
                $card.find('.kebersihan-karyawan-value').prop('disabled', !aktif);
            });

            $('#parameterKebersihanPeralatan .msa-parameter').each(function () {
                const $card = $(this);
                const aktif = $card.find('.kebersihan-peralatan-enabled').is(':checked') && isKebersihanPeralatan;
                $card.toggleClass('active', aktif);
                $card.find('.kebersihan-peralatan-value').prop('disabled', !aktif);
            });

            $('#parameterKondisiKerja .msa-parameter').each(function () {
                const $card = $(this);
                const aktif = $card.find('.kondisi-kerja-enabled').is(':checked') && isKondisiKerja;
                $card.toggleClass('active', aktif);
                $card.find('.kondisi-kerja-value').prop('disabled', !aktif);
            });

            $('#parameterKebersihanRuang .msa-parameter').each(function () {
                const $card = $(this);
                const aktif = $card.find('.kebersihan-ruang-enabled').is(':checked') && isKebersihanRuang;
                $card.toggleClass('active', aktif);
                $card.find('.kebersihan-ruang-value').prop('disabled', !aktif);
            });
        }

        $formType.on('change', toggleModul);
        $areaSuhu.on('change', function () {
            $(this).removeClass('is-invalid');
            clearError($addError);
            toggleArea();
        });

        // event checkbox suhu ruang
        $('.parameter-enabled').on('change', function () {
            const $card = $(this).closest('.msa-parameter');
            if (!$(this).is(':checked')) {
                $card.find('.parameter-value').val('').removeClass('is-invalid');
            } else {
            // Langsung fokus ke kolom pertama agar user bisa mengetik
                setTimeout(function () { $card.find('.parameter-value:first').trigger('focus'); }, 0);
            }
            toggleArea();
        });

        // event checkbox sanitasi
        $('.sanitasi-enabled').on('change', function () {
            const aktif = $(this).is(':checked');
            const $card = $(this).closest('.msa-parameter');

            $card.toggleClass('active', aktif);
            $card.find('.sanitasi-value').prop('disabled', !aktif);

            if (!aktif) {
                $card.find('.sanitasi-value').val('').removeClass('is-invalid');
            } else {
                $card.find('.sanitasi-value').trigger('focus');
            }
        });

        // event checkbox kebersihan karyawan
        $('.kebersihan-karyawan-enabled').on('change', function () {
            const aktif = $(this).is(':checked');
            const $card = $(this).closest('.msa-parameter');

            $card.toggleClass('active', aktif);
            $card.find('.kebersihan-karyawan-value').prop('disabled', !aktif);

            if (!aktif) {
                $card.find('.kebersihan-karyawan-value').val('').removeClass('is-invalid');
            } else {
                $card.find('.kebersihan-karyawan-value').trigger('focus');
            }
        });

        // Event checkbox Kebersihan Peralatan
        $('.kebersihan-peralatan-enabled').on('change', function () {
            const aktif = $(this).is(':checked');
            const $card = $(this).closest('.msa-parameter');

            $card.toggleClass('active', aktif);
            $card.find('.kebersihan-peralatan-value').prop('disabled', !aktif);

            if (!aktif) {
                $card.find('.kebersihan-peralatan-value').val('').removeClass('is-invalid');
            } else {
                $card.find('.kebersihan-peralatan-value').trigger('focus');
            }
        });

        $('.kondisi-kerja-enabled').on('change', function () {
            const aktif = $(this).is(':checked');
            const $card = $(this).closest('.msa-parameter');
            $card.toggleClass('active', aktif);
            $card.find('.kondisi-kerja-value').prop('disabled', !aktif);
            if (!aktif) $card.find('.kondisi-kerja-value').val('').removeClass('is-invalid');
            else $card.find('.kondisi-kerja-value').trigger('focus');
        });

        $('.kebersihan-ruang-enabled').on('change', function () {
            const aktif = $(this).is(':checked');
            const $card = $(this).closest('.msa-parameter');
            $card.toggleClass('active', aktif);
            $card.find('.kebersihan-ruang-value').prop('disabled', !aktif);
            if (!aktif) $card.find('.kebersihan-ruang-value').val('').removeClass('is-invalid');
            else $card.find('.kebersihan-ruang-value').trigger('focus');
        });

        $formAdd.on('submit', function (e) {
            clearError($addError);
            const modul = $formType.val();

            if (modul === 'sanitasi') {
                const $checked = $('#parameterSanitasi .sanitasi-enabled:checked');
                const $nilai = $('#std_handbasin');
                if (!$checked.length) {
                    e.preventDefault();
                    showError($addError, 'Aktifkan parameter Sanitasi terlebih dahulu.');
                    return;
                }

                if (!$nilai.val()) {
                    e.preventDefault();
                    showError($addError, 'Pilih standar Sanitasi: Sesuai atau Tidak Sesuai.');
                    $nilai.trigger('focus');
                    return;
                }

                $btnSimpan.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
                return;
            }

            if (modul === 'kebersihan_karyawan') {
                const $checked = $('#parameterKebersihanKaryawan .kebersihan-karyawan-enabled:checked');
                let invalid = false;

                if (!$checked.length) {
                    e.preventDefault();
                    showError($addError, 'Aktifkan minimal satu parameter Kebersihan Karyawan.');
                    return;
                }

                $checked.each(function () {
                    const $nilai = $(this).closest('.msa-parameter').find('.kebersihan-karyawan-value');
                    if (!['ok', 'tidak oke', 'tidak dipakai'].includes($nilai.val())) {
                        invalid = true;
                        $nilai.addClass('is-invalid');
                    } else {
                        $nilai.removeClass('is-invalid');
                    }
                });

                if (invalid) {
                    e.preventDefault();
                    showError($addError, 'Pilih standar untuk setiap parameter yang diaktifkan.');
                    return;
                }

                $btnSimpan.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
                return;
            }

            if (modul === 'kebersihan_peralatan') {
                const $checked = $('#parameterKebersihanPeralatan .kebersihan-peralatan-enabled:checked');
                if (!$checked.length) {
                    e.preventDefault();
                    showError($addError, 'Aktifkan parameter Kondisi Peralatan terlebih dahulu.');
                    return;
                }
                let invalid = false;

                $checked.each(function () {
                    const $nilai = $(this).closest('.msa-parameter').find('.kebersihan-peralatan-value');

                    if (!['Bersih', 'Kotor'].includes($nilai.val())) {
                        invalid = true;
                        $nilai.addClass('is-invalid');
                    } else {
                        $nilai.removeClass('is-invalid');
                    }
                });

                if (invalid) {
                    e.preventDefault();
                    showError($addError, 'Pilih standar kondisi peralatan: Bersih atau Kotor.');
                    return;
                }

                $btnSimpan.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
                return;
            }

            if (modul === 'kondisi_kerja') {
                const $checked = $('#parameterKondisiKerja input[type="checkbox"]:checked');
                if (!$checked.length) {
                    e.preventDefault();
                    showError($addError, 'Aktifkan minimal satu parameter Kondisi Kerja.');
                    return;
                }
                let invalid = false;
                $checked.each(function () {
                    const $nilai = $(this).closest('.msa-parameter').find('.kondisi-kerja-value');
                    if (!$nilai.val()) { invalid = true; $nilai.addClass('is-invalid'); }
                    else $nilai.removeClass('is-invalid');
                });
                if (invalid) {
                    e.preventDefault();
                    showError($addError, 'Pilih standar untuk setiap parameter Kondisi Kerja yang diaktifkan.');
                    return;
                }
                $btnSimpan.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
                return;
            }

            if (modul === 'kebersihan_ruang') {
                const $checked = $('#parameterKebersihanRuang .kebersihan-ruang-enabled:checked');
                if (!$checked.length) {
                    e.preventDefault();
                    showError($addError, 'Aktifkan parameter Kondisi Kebersihan Ruang terlebih dahulu.');
                    return;
                }
                let invalid = false;
                $checked.each(function () {
                    const $nilai = $(this).closest('.msa-parameter').find('.kebersihan-ruang-value');
                    if (!['0','1','2','3','4','5','6'].includes($nilai.val())) {
                        invalid = true;
                        $nilai.addClass('is-invalid');
                    } else {
                        $nilai.removeClass('is-invalid');
                    }
                });
                if (invalid) {
                    e.preventDefault();
                    showError($addError, 'Pilih standar kondisi kebersihan ruang.');
                    return;
                }
                $btnSimpan.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
                return;
            }

            if (modul !== MODUL_SUHU) {
                e.preventDefault();
                return;
            }

            const area = $areaSuhu.val();
            if (!area) {
                e.preventDefault();
                $areaSuhu.addClass('is-invalid').trigger('focus');
                showError($addError, 'Pilih area pemeriksaan terlebih dahulu.');
                return;
            }

            const $checked = $('#area_' + area + ' .parameter-enabled:checked');
            if (!$checked.length) {
                e.preventDefault();
                showError($addError, 'Aktifkan minimal satu parameter Suhu atau RH.');
                return;
            }

            const message = validateParameters($checked);
            if (message) {
                e.preventDefault();
                showError($addError, message);
                return;
            }

            $btnSimpan.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
        });

        // modal edit
const $formEdit  = $('#formEditAudit');
const $editError = $('#editError');

function renderEditArea(area, field) {
    const config = parameterSuhu[area];
    if (!config) {
        alert('Konfigurasi area tidak ditemukan.');
        return false;
    }

    const paramIndex = config.items.findIndex(function (item) { return item.field === field; });
    if (paramIndex === -1) {
        alert('Parameter tidak ditemukan.');
        return false;
    }

    const parameter = config.items[paramIndex];
    const saved     = aturanSuhu[field] || {};
    const active    = Number(saved.is_active) === 1;
    const min       = active && saved.standard_min != null ? saved.standard_min : '';
    const max       = active && saved.standard_max != null ? saved.standard_max : '';
    const key       = area + '_' + paramIndex;
    const unit      = escapeHtml(parameter.unit);

    $('#edit_area_suhu').val(area);
    clearError($editError);
    $formEdit.attr('action', EDIT_URL + encodeURIComponent(area));

    $('#edit_parameter_suhu').html(`
            <div class="msa-parameter ${active ? 'active' : ''}">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="parameter-title">${escapeHtml(parameter.label)} – ${escapeHtml(config.label)}</div>
                        <code>${escapeHtml(field)}</code>
                    </div>
                    <div class="custom-control custom-switch ml-2">
                        <input type="checkbox" class="custom-control-input edit-parameter-enabled" id="edit_aktif_${key}" name="items[${key}][enabled]" value="1" ${active ? 'checked' : ''}>
                        <label class="custom-control-label" for="edit_aktif_${key}">Aktif</label>
                    </div>
                </div>
                <input type="hidden" name="items[${key}][field_name]" value="${escapeHtml(field)}">
                <div class="form-row">
                    <div class="col-6">
                        <label class="msa-label" for="edit_min_${key}">Standar minimum</label>
                        <div class="input-group">
                            <input type="number" step="any" id="edit_min_${key}" name="items[${key}][standard_min]" class="form-control edit-parameter-value" placeholder="Minimum" value="${escapeHtml(min)}" ${active ? '' : 'disabled'}>
                            <div class="input-group-append"><span class="input-group-text">${unit}</span></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <label class="msa-label" for="edit_max_${key}">Standar maksimum</label>
                        <div class="input-group">
                            <input type="number" step="any" id="edit_max_${key}" name="items[${key}][standard_max]" class="form-control edit-parameter-value" placeholder="Maksimum" value="${escapeHtml(max)}" ${active ? '' : 'disabled'}>
                            <div class="input-group-append"><span class="input-group-text">${unit}</span></div>
                        </div>
                    </div>
                </div>
                <p class="parameter-hint"><i class="fas fa-info-circle mr-1"></i>Aktifkan parameter ini untuk mengisi standar.</p>
            </div>
    `);

    return true;
}

$(document).on('click', '.btn-edit-area', function () {
    if (renderEditArea($(this).data('area'), $(this).data('field'))) {
        $('#modalEditAudit').modal('show');
    }
});

// Fokus ke kolom pertama yang aktif saat modal terbuka
$('#modalEditAudit').on('shown.bs.modal', function () {
    $('#edit_parameter_suhu .edit-parameter-value:enabled:first').trigger('focus');
});

$(document).on('change', '.edit-parameter-enabled', function () {
    const $card  = $(this).closest('.msa-parameter');
    const active = $(this).is(':checked');

    $card.toggleClass('active', active);
    $card.find('.edit-parameter-value').prop('disabled', !active);

    if (!active) {
        $card.find('.edit-parameter-value').val('').removeClass('is-invalid');
    } else {
        $card.find('.edit-parameter-value:first').trigger('focus');
    }
});

$formEdit.on('submit', function (e) {
    clearError($editError);

    const $checked = $('.edit-parameter-enabled:checked');

    if ($checked.length) {
        const message = validateParameters($checked);
        if (message) {
            e.preventDefault();
            showError($editError, message);
            return;
        }
    } else if (!confirm('Nonaktifkan semua parameter Suhu atau RH pada area ini?')) {
        e.preventDefault();
        return;
    }
});

// Edit Sanitasi
$(document).on('click', '.btn-edit-sanitasi', function () {
    const $btn = $(this);
    const aktif = $btn.closest('tr').find('.badge-success').length > 0;

    $('#editSanitasiError').hide().text('');
    $('#edit_std_handbasin').val($btn.data('value'));
    $('.edit-sanitasi-enabled').prop('checked', aktif);
    $('.edit-sanitasi-value').prop('disabled', !aktif);
    $('.edit-sanitasi-value').closest('.msa-parameter').toggleClass('active', aktif);
    $('#modalEditSanitasi').modal('show');
});

$(document).on('change', '.edit-sanitasi-enabled', function () {
    const aktif = $(this).is(':checked');
    const $card = $(this).closest('.msa-parameter');

    $card.toggleClass('active', aktif);
    $card.find('.edit-sanitasi-value').prop('disabled', !aktif);

    if (!aktif) {
        $card.find('.edit-sanitasi-value').val('');
    } else {
        $card.find('.edit-sanitasi-value').trigger('focus');
    }
});

$('#formEditSanitasi').on('submit', function (e) {
    const aktif = $('.edit-sanitasi-enabled').is(':checked');
    const nilai = $('#edit_std_handbasin').val();
    const $error = $('#editSanitasiError');

    $error.hide().text('');

    if (aktif && !nilai) {
        e.preventDefault();
        showError($error, 'Pilih standar Sanitasi terlebih dahulu.');
        $('#edit_std_handbasin').trigger('focus');
        return;
    }

    if (!aktif && !confirm('Nonaktifkan aturan Sanitasi ini?')) {
        e.preventDefault();
    }
});

        // Edit Kebersihan Karyawan
$(document).on('click', '.btn-edit-kebersihan', function () {
    const $btn = $(this);
    const aktif = $btn.closest('tr').find('.badge-success').length > 0;

    $('#edit_kebersihan_uuid').val($btn.data('uuid'));
    $('#edit_kebersihan_field').val($btn.data('field'));
    $('#edit_kebersihan_label').text($btn.data('label'));
    $('#edit_kebersihan_code').text($btn.data('field'));
    $('#edit_kebersihan_value').val($btn.data('value'));
    $('#edit_kebersihan_enabled').prop('checked', aktif);
    $('#edit_kebersihan_value').prop('disabled', !aktif);
    $('#editKebersihanCard').toggleClass('active', aktif);
    $('#editKebersihanError').hide().text('');
    $('#modalEditKebersihan').modal('show');
});

$('#edit_kebersihan_enabled').on('change', function () {
    const aktif = $(this).is(':checked');
    $('#editKebersihanCard').toggleClass('active', aktif);
    $('#edit_kebersihan_value').prop('disabled', !aktif);

    if (!aktif) {
        $('#edit_kebersihan_value').val('');
    } else {
        $('#edit_kebersihan_value').trigger('focus');
    }
});

$('#formEditKebersihan').on('submit', function (e) {
    const aktif = $('#edit_kebersihan_enabled').is(':checked');
    const nilai = $('#edit_kebersihan_value').val();
    const $error = $('#editKebersihanError');

    $error.hide().text('');

    if (aktif && !['ok', 'tidak oke', 'tidak dipakai'].includes(nilai)) {
        e.preventDefault();
        showError($error, 'Pilih standar kebersihan karyawan terlebih dahulu.');
        $('#edit_kebersihan_value').trigger('focus');
        return;
    }

    if (!aktif && !confirm('Nonaktifkan aturan parameter ini?')) {
        e.preventDefault();
    }
});

$(document).on('change', '.edit-kebersihan-enabled', function () {
    const aktif = $(this).is(':checked');
    const $card = $(this).closest('.msa-parameter');
    $card.toggleClass('active', aktif);
    $card.find('.edit-kebersihan-value').prop('disabled', !aktif);
    if (!aktif) {
        $card.find('.edit-kebersihan-value').val('');
    } else {
        $card.find('.edit-kebersihan-value').trigger('focus');
    }
});

        // Edit Kebersihan Peralatan
$(document).on('click', '.btn-edit-peralatan', function () {
    const $btn = $(this);
    const aktif = String($btn.data('active')) === '1';

    $('#edit_peralatan_uuid').val($btn.data('uuid'));
    $('#edit_peralatan_field').val($btn.data('field'));
    $('#edit_peralatan_label').text($btn.data('label'));
    $('#edit_peralatan_code').text($btn.data('field'));

    // Tampilkan nilai sebelumnya dari database
    $('#edit_peralatan_value').val($btn.data('value'));

    $('#edit_peralatan_enabled').prop('checked', aktif);
    $('#edit_peralatan_value').prop('disabled', !aktif);
    $('#editPeralatanCard').toggleClass('active', aktif);
    $('#editPeralatanError').hide().text('');

    $('#modalEditPeralatan').modal('show');
});

$('#edit_peralatan_enabled').on('change', function () {
    const aktif = $(this).is(':checked');

    $('#editPeralatanCard').toggleClass('active', aktif);
    $('#edit_peralatan_value').prop('disabled', !aktif);

    if (!aktif) {
        $('#edit_peralatan_value').val('');
    } else {
        $('#edit_peralatan_value').trigger('focus');
    }
});

$('#formEditPeralatan').on('submit', function (e) {
    const aktif = $('#edit_peralatan_enabled').is(':checked');
    const nilai = $('#edit_peralatan_value').val();
    const $error = $('#editPeralatanError');

    $error.hide().text('');

    if (aktif && !['Bersih', 'Kotor'].includes(nilai)) {
        e.preventDefault();
        showError($error, 'Pilih standar kondisi peralatan: Bersih atau Kotor.');
        $('#edit_peralatan_value').trigger('focus');
        return;
    }

    if (!aktif && !confirm('Nonaktifkan aturan Kebersihan Peralatan ini?')) {
        e.preventDefault();
        return;
    }

    $(this).find('button[type="submit"]')
    .prop('disabled', true)
    .html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
});
// Edit Kondisi Kerja
$(document).on('click', '.btn-edit-kondisi-kerja', function () {
    const $btn = $(this);
    const aktif = String($btn.data('active')) === '1';
    $('#edit_kondisi_kerja_uuid').val($btn.data('uuid'));
    $('#edit_kondisi_kerja_field').val($btn.data('field'));
    $('#edit_kondisi_kerja_label').text($btn.data('label'));
    $('#edit_kondisi_kerja_code').text($btn.data('field'));
    $('#edit_kondisi_kerja_value').val(String($btn.data('value')));
    $('#edit_kondisi_kerja_enabled').prop('checked', aktif);
    $('#edit_kondisi_kerja_value').prop('disabled', !aktif);
    $('#editKondisiKerjaCard').toggleClass('active', aktif);
    $('#editKondisiKerjaError').hide().text('');
    $('#modalEditKondisiKerja').modal('show');
});
$('#edit_kondisi_kerja_enabled').on('change', function () {
    const aktif = $(this).is(':checked');
    $('#editKondisiKerjaCard').toggleClass('active', aktif);
    $('#edit_kondisi_kerja_value').prop('disabled', !aktif);
    if (!aktif) $('#edit_kondisi_kerja_value').val('');
    else $('#edit_kondisi_kerja_value').trigger('focus');
});
$('#formEditKondisiKerja').on('submit', function (e) {
    const aktif = $('#edit_kondisi_kerja_enabled').is(':checked');
    const nilai = $('#edit_kondisi_kerja_value').val();
    const $error = $('#editKondisiKerjaError');
    $error.hide().text('');
    if (aktif && !nilai) {
        e.preventDefault();
        showError($error, 'Pilih standar Kondisi Kerja.');
        $('#edit_kondisi_kerja_value').trigger('focus');
        return;
    }
    if (!aktif && !confirm('Nonaktifkan aturan Kondisi Kerja ini?')) { e.preventDefault(); return; }
    $(this).find('button[type="submit"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
});

// Edit Kebersihan Ruang
$(document).on('click', '.btn-edit-ruang', function () {
    const $btn = $(this);
    const aktif = String($btn.data('active')) === '1';
    $('#edit_ruang_uuid').val($btn.data('uuid'));
    $('#edit_ruang_field').val($btn.data('field'));
    $('#edit_ruang_label').text($btn.data('label'));
    $('#edit_ruang_code').text($btn.data('field'));
    $('#edit_ruang_value').val(String($btn.data('value')));
    $('#edit_ruang_enabled').prop('checked', aktif);
    $('#edit_ruang_value').prop('disabled', !aktif);
    $('#editRuangCard').toggleClass('active', aktif);
    $('#editRuangError').hide().text('');
    $('#modalEditRuang').modal('show');
});

$('#edit_ruang_enabled').on('change', function () {
    const aktif = $(this).is(':checked');
    $('#editRuangCard').toggleClass('active', aktif);
    $('#edit_ruang_value').prop('disabled', !aktif);
    if (!aktif) $('#edit_ruang_value').val('');
    else $('#edit_ruang_value').trigger('focus');
});

$('#formEditRuang').on('submit', function (e) {
    const aktif = $('#edit_ruang_enabled').is(':checked');
    const nilai = $('#edit_ruang_value').val();
    const $error = $('#editRuangError');
    $error.hide().text('');

    if (aktif && !['0','1','2','3','4','5','6'].includes(nilai)) {
        e.preventDefault();
        showError($error, 'Pilih standar kondisi kebersihan ruang.');
        $('#edit_ruang_value').trigger('focus');
        return;
    }
    if (!aktif && !confirm('Nonaktifkan aturan Kebersihan Ruang ini?')) {
        e.preventDefault();
        return;
    }
    $(this).find('button[type="submit"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
});

// Inisialisasi
toggleModul();
});
</script>

<style>
    :root {
        --msa-primary: #7043bf;
        --msa-primary-dark: #5a34a0;
        --msa-primary-soft: #f3edfc;
        --msa-border: #eaecf4;
        --msa-surface: #f8f9fc;
        --msa-text: #4e515b;
        --msa-muted: #858796;
    }

    /* Header halaman */
    .msa-hero {
        display: flex;
        align-items: center;
        gap: 16px;
        background: var(--msa-primary);
        color: #fff;
        border-radius: 12px;
        padding: 22px 24px;
        margin-bottom: 20px;
    }
    .msa-hero .ico {
        width: 52px; height: 52px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        border-radius: 12px;
        background: rgba(255, 255, 255, .18);
        font-size: 24px;
    }
    .msa-hero h1 { font-size: 22px; font-weight: 700; margin: 0 0 4px; }
    .msa-hero p  { font-size: 13px; margin: 0; opacity: .92; max-width: 640px; }

    /* Ringkasan angka */
    .msa-stat {
        display: flex; align-items: center; gap: 14px;
        background: #fff;
        border: 1px solid var(--msa-border);
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 16px;
    }
    .msa-stat .dot {
        width: 42px; height: 42px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        border-radius: 10px; font-size: 17px;
    }
    .msa-stat b    { display: block; font-size: 22px; line-height: 1.2; color: #343a40; }
    .msa-stat span { font-size: 12px; color: var(--msa-muted); }

    /* Kartu */
    .msa-card {
        border: 1px solid var(--msa-border);
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }
    .msa-card .card-header {
        background: #fff;
        border-bottom: 1px solid var(--msa-border);
        padding: 14px 18px;
    }
    .msa-card .card-header h6 { font-weight: 700; color: var(--msa-primary); margin: 0; }
    .msa-card .card-body { padding: 18px; }

    @media (min-width: 992px) {
        .msa-sticky { position: sticky; top: 80px; }
    }

    /* Form */
    .msa-form .form-control { border-radius: 7px; font-size: 13px; }
    .msa-form .form-control:focus,
    .msa-form .custom-control-input:focus ~ .custom-control-label::before {
        border-color: var(--msa-primary);
        box-shadow: 0 0 0 .2rem rgba(112, 67, 191, .18);
    }
    .msa-form .custom-control-input:checked ~ .custom-control-label::before {
        background-color: var(--msa-primary);
        border-color: var(--msa-primary);
    }
    .msa-label { font-size: 12px; font-weight: 700; color: #5a5c69; margin-bottom: 6px; }
    .msa-form .input-group-text { font-size: 12px; background: var(--msa-surface); color: var(--msa-muted); }

    .msa-parameter {
        border: 1px solid var(--msa-border);
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 12px;
        background: #fff;
        transition: border-color .15s, background-color .15s;
    }
    .msa-parameter.active { border-color: #b7a0e8; background: #fbf9ff; }
    .msa-parameter .parameter-title { font-size: 13px; font-weight: 700; color: var(--msa-text); }
    .msa-parameter .custom-control-label { font-size: 12px; font-weight: 600; cursor: pointer; }
    .msa-parameter .parameter-hint { font-size: 11px; color: var(--msa-muted); margin: 10px 0 0; }
    .msa-parameter.active .parameter-hint { display: none; }

    .msa-parameter code,
    .msa-table code {
        color: var(--msa-primary);
        background: var(--msa-primary-soft);
        padding: 3px 6px;
        border-radius: 5px;
        font-size: 11px;
    }

    .msa-form-error { display: none; font-size: 12px; margin-bottom: 12px; }

    /* Tabel */
    .msa-table { font-size: 12px; margin: 0; }
    .msa-table thead th {
        background: var(--msa-surface);
        color: #6e707e;
        border-top: 0;
        border-bottom: 1px solid #e3e6f0;
        padding: 12px 10px;
        white-space: nowrap;
    }
    .msa-table td { padding: 12px 10px; vertical-align: middle; border-color: var(--msa-border); }
    .msa-table tbody tr:hover { background: #fbfaff; }
    .msa-table tr.is-inactive .cell-title,
    .msa-table tr.is-inactive code { opacity: .55; }
    .msa-table .cell-title { font-weight: 700; color: var(--msa-text); }
    .msa-table .btn-action { width: 32px; height: 32px; padding: 0; line-height: 32px; }

    .msa-tag {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        background: var(--msa-primary-soft);
        color: var(--msa-primary);
    }
    .msa-empty { text-align: center; color: var(--msa-muted); padding: 36px 15px; }
    .msa-empty i { display: block; margin-bottom: 10px; font-size: 28px; color: #c5c8d4; }

    /* Info penerapan */
    .msa-priority { display: flex; gap: 12px; padding: 12px 14px; border-radius: 9px; background: var(--msa-surface); margin-bottom: 8px; }
    .msa-priority:last-child { margin-bottom: 0; }
    .msa-priority > i { margin-top: 3px; }
    .msa-priority b { font-size: 12px; color: var(--msa-text); }
    .msa-priority p { font-size: 11px; color: var(--msa-muted); margin: 3px 0 0; }

    .text-purple { color: var(--msa-primary) !important; }

    @media (max-width: 767px) {
        .msa-hero { padding: 18px; }
        .msa-hero h1 { font-size: 19px; }
        .msa-table { min-width: 650px; }
    }
    #filter_module {
        font-family: inherit;
        font-size: 12px;
        font-weight: 400;
        height: 31px;
        padding: 4px 8px;
        line-height: 1.4;
    }

    #filter_module option {
        font-family: inherit;
        font-size: 12px;
        font-weight: 400;
    }
    /* Hero: teks putih */
    html.ns-light .msa-hero h1,
    html.ns-light .msa-hero p { color: #fff !important; }

/* Judul kartu & info penerapan: ungu msa */
html.ns-light .msa-card .card-header h6,
html.ns-light .msa-card h6.text-purple { color: var(--msa-primary) !important; }

/* Kartu tetap putih solid */
html.ns-theme .msa-card,
html.ns-theme .msa-stat { background: #fff; color: var(--msa-text); }
html.ns-light .msa-card .table { color: var(--msa-text); }

/* Header tabel pakai gaya msa, bukan gradasi global */
html.ns-theme .msa-table thead th {
    background: var(--msa-surface) !important;
    color: #6e707e !important;
    border-color: #e3e6f0 !important;
}
</style>