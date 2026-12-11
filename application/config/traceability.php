<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['traceability_modules'] = [
	'mixing' => [
		'table' => 'mixing',
		'id_column' => 'id',
		'uuid_column' => 'uuid',
		'date_column' => 'date',
		'shift_column' => 'shift',
		'nama_produk_column' => 'nama_produk',
		'kode_produksi_column' => 'kode_produksi',
		'raw_mat_column' => 'raw_mat',
		'premix_column' => 'premix',
		'hasil_mixing_column' => 'hasil_mixing',
		'waktu_mulai_mixing_column' =>
		'waktu_mulai_mixing',
		'waktu_selesai_mixing_column' =>
		'waktu_selesai_mixing',
		'explore_controller' => 'produksi',
		'explore_method' => 'cetak_pdf' 
	]
];
 