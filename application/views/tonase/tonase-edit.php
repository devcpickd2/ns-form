<?php
$nama_bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$pilih = set_value('bulan', substr($tonase->bulan, 0, 7)); // 2026-11-01 -> 2026-11
?>
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Edit Tonase Produksi</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('tonase') ?>" class="text-white"><i class="fas fa-arrow-left"></i> Data Tonase Produksi</a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Edit</li>
        </ol>
    </nav>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('tonase/edit/' . $tonase->uuid) ?>">
                <div class="form-group row">
                    <div class="col-sm-4">
                        <label class="font-weight-bold">Bulan</label>
                        <input type="month" name="bulan" class="form-control <?= form_error('bulan') ? 'is-invalid' : '' ?>"
                        value="<?= set_value('bulan', substr($tonase->bulan, 0, 7)) ?>">
                        <div class="invalid-feedback"><?= form_error('bulan') ?></div>
                    </div>

                    <div class="col-sm-4">
                        <label class="font-weight-bold">Hari Kerja (HK)</label>
                        <input type="number" name="hk" class="form-control <?= form_error('hk') ? 'is-invalid' : '' ?>"
                        value="<?= set_value('hk', $tonase->hk) ?>">
                        <div class="invalid-feedback"><?= form_error('hk') ?></div>
                    </div>

                    <div class="col-sm-4">
                        <label class="font-weight-bold">Jumlah Tonase</label>
                        <input type="number" name="jumlah_tonase" step="0.01"
                        class="form-control <?= form_error('jumlah_tonase') ? 'is-invalid' : '' ?>"
                        value="<?= set_value('jumlah_tonase', $tonase->jumlah_tonase) ?>">
                        <div class="invalid-feedback"><?= form_error('jumlah_tonase') ?></div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"><?= set_value('keterangan', $tonase->keterangan) ?></textarea>
                </div>

                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Update</button>
                <a href="<?= base_url('tonase') ?>" class="btn btn-danger"><i class="fa fa-times"></i> Batal</a>
            </form>
        </div>
    </div>
</div>