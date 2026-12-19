<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'auth/login';
$route['login'] = 'auth/login';
$route['home'] = 'home';
$route['profil'] = 'profil/index';
$route['logout'] = 'auth/logout';

$route['api/user-sync']['post']       = 'User/syncApi';
$route['api/user-desync']             = 'User/desyncApi'; 
$route['api/activation']['post']      = 'User/activation';
$route['api/password-change']['post'] = 'User/changePassword';

// $route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE; 

// AKSES CONTROL
$route['access_control'] = 'access_control/index';
$route['access_roles'] = 'access_roles/index';
$route['access_roles/create'] = 'access_roles/create';
$route['access_roles/store']['post'] = 'access_roles/store';
$route['access_roles/edit/(:num)'] = 'access_roles/edit/$1';
$route['access_roles/update/(:num)']['post'] = 'access_roles/update/$1';
$route['access_roles/permissions/(:num)'] = 'access_roles/permissions/$1';
$route['access_roles/save_permissions/(:num)']['post'] = 'access_roles/save_permissions/$1';
$route['access_roles/delete/(:num)']['post'] = 'access_roles/delete/$1';
$route['access_permissions'] = 'access_permissions/index';
$route['access_permissions/create'] = 'access_permissions/create';
$route['access_permissions/store']['post'] = 'access_permissions/store';
$route['access_permissions/edit/(:num)'] = 'access_permissions/edit/$1';
$route['access_permissions/update/(:num)']['post'] = 'access_permissions/update/$1';
$route['access_permissions/delete/(:num)']['post'] = 'access_permissions/delete/$1';

$route['traceability'] = 'traceability/index';
$route['traceability/search'] = 'traceability/search';
$route['traceability/mixing-details'] = 'traceability/mixing_details';

$route['departemen'] = 'departemen';
$route['departemen/tambah'] = 'departemen/tambah';
$route['departemen/edit/(:any)'] = 'departemen/edit/$1'; 
$route['departemen/delete/(:any)'] = 'departemen/delete/$1';

$route['plant'] = 'plant';
$route['plant/tambah'] = 'plant/tambah';
$route['plant/edit/(:any)'] = 'plant/edit/$1';
$route['plant/delete/(:any)'] = 'plant/delete/$1';

$route['pegawai'] = 'pegawai';
$route['pegawai/tambah'] = 'pegawai/tambah';
$route['pegawai/edit/(:any)'] = 'pegawai/edit/$1';
$route['pegawai/edituser/(:any)'] = 'pegawai/edituser/$1';
$route['pegawai/editpass/(:any)'] = 'pegawai/editpass/$1';
$route['pegawai/delete/(:any)'] = 'pegawai/delete/$1';

$route['master_audit'] = 'master_audit/index';
$route['master_audit/tambah'] = 'master_audit/tambah';
$route['master_audit/edit/(:any)'] = 'master_audit/edit/$1';
$route['master_audit/nonaktifkan/(:any)'] = 'master_audit/nonaktifkan/$1';
$route['master_audit/edit_sanitasi'] = 'master_audit/edit_sanitasi';
$route['master_audit/edit_kebersihankaryawan'] = 'master_audit/edit_kebersihankaryawan';
$route['master_audit/edit_kondisi_kerja'] = 'master_audit/edit_kondisi_kerja';

$route['pengayakan'] = 'form/pengayakan';
$route['pengayakan/tambah'] = 'form/pengayakan/tambah';
$route['pengayakan/edit/(:any)'] = 'form/pengayakan/edit/$1';
$route['pengayakan/detail/(:any)'] = 'form/pengayakan/detail/$1';
$route['pengayakan/verifikasi'] = 'form/pengayakan/verifikasi';
$route['pengayakan/status/(:any)'] = 'form/pengayakan/status/$1';
$route['pengayakan/cetak'] = 'form/pengayakan/cetak';
$route['pengayakan/diketahui'] = 'form/pengayakan/diketahui';
$route['pengayakan/statusprod/(:any)'] = 'form/pengayakan/statusprod/$1';
$route['pengayakan/delete/(:any)'] = 'form/pengayakan/delete/$1';
$route['pengayakan/audit'] = 'form/pengayakan/audit';
$route['pengayakan/copy-to-audit/(:any)'] = 'form/pengayakan/copy_to_audit/$1';
$route['pengayakan/trash'] = 'form/pengayakan/trash';
$route['pengayakan/restore/(:any)'] = 'form/pengayakan/restore/$1';
$route['pengayakan/approve/(:any)'] = 'form/pengayakan/approve/$1';
$route['pengayakan/approve-multi']    = 'form/pengayakan/approve_multi';
$route['pengayakan/verifikasi-multi'] = 'form/pengayakan/verifikasi_multi';
$route['pengayakan/summary'] = 'form/pengayakan/summary';
$route['pengayakan/download-template'] = 'form/pengayakan/download_template';
$route['pengayakan/import-excel']      = 'form/pengayakan/import_excel';

$route['produksi'] = 'form/produksi';
$route['produksi/tambah'] = 'form/produksi/tambah';
$route['produksi/detail/(:any)'] = 'form/produksi/detail/$1';
$route['produksi/edit/(:any)'] = 'form/produksi/edit/$1';
$route['produksi/packing/(:any)'] = 'form/produksi/packing/$1';
$route['produksi/verifikasi'] = 'form/produksi/verifikasi';
$route['produksi/status/(:any)'] = 'form/produksi/status/$1';
$route['produksi/diketahui'] = 'form/produksi/diketahui';
$route['produksi/statusprod/(:any)'] = 'form/produksi/statusprod/$1';
$route['produksi/delete/(:any)'] = 'form/produksi/delete/$1';
$route['produksi/get_nama_produk_by_tanggal'] = 'form/produksi/get_nama_produk_by_tanggal';
$route['produksi/cetak'] = 'form/produksi/cetak';
$route['produksi/export_excel'] = 'form/produksi/export_excel';
$route['produksi/audit'] = 'form/produksi/audit';
$route['produksi/copy-to-audit/(:any)'] = 'form/produksi/copy_to_audit/$1';
$route['produksi/trash'] = 'form/produksi/trash';
$route['produksi/restore/(:any)'] = 'form/produksi/restore/$1';
$route['produksi/approve/(:any)'] = 'form/produksi/approve/$1';
$route['produksi/approve-multi']    = 'form/produksi/approve_multi';
$route['produksi/verifikasi-multi'] = 'form/produksi/verifikasi_multi';
$route['produksi/summary'] = 'form/produksi/summary';
$route['produksi/download-template'] = 'form/produksi/download_template';
$route['produksi/import-excel']      = 'form/produksi/import_excel';
// $route['remove-premix'] = 'form/removePremix';

$route['metal'] = 'form/metal';
$route['metal/tambah'] = 'form/metal/tambah';
$route['metal/detail/(:any)'] = 'form/metal/detail/$1';
$route['metal/edit/(:any)'] = 'form/metal/edit/$1';
$route['metal/edit2/(:any)'] = 'form/metal/edit2/$1';
$route['metal/edit3/(:any)'] = 'form/metal/edit3/$1';
$route['metal/verifikasi'] = 'form/metal/verifikasi';
$route['metal/status/(:any)'] = 'form/metal/status/$1';
$route['metal/cetak'] = 'form/metal/cetak';
$route['metal/diketahui'] = 'form/metal/diketahui';
$route['metal/statusprod/(:any)'] = 'form/metal/statusprod/$1';
$route['metal/delete/(:any)'] = 'form/metal/delete/$1';
$route['metal/audit'] = 'form/metal/audit';
$route['metal/copy-to-audit/(:any)'] = 'form/metal/copy_to_audit/$1';
$route['metal/trash'] = 'form/metal/trash';
$route['metal/restore/(:any)'] = 'form/metal/restore/$1';
$route['metal/approve/(:any)'] = 'form/metal/approve/$1';
$route['metal/approve-multi']    = 'form/metal/approve_multi';
$route['metal/verifikasi-multi'] = 'form/metal/verifikasi_multi';
$route['metal/summary'] = 'form/metal/summary';
$route['metal/download-template'] = 'form/metal/download_template';
$route['metal/import-excel']      = 'form/metal/import_excel';

// $route['falserejection'] = 'form/falserejection';
// $route['falserejection/tambah'] = 'form/falserejection/tambah';
// $route['falserejection/detail/(:any)'] = 'form/falserejection/detail/$1';
// $route['falserejection/edit/(:any)'] = 'form/falserejection/edit/$1';
// $route['falserejection/verifikasi'] = 'form/falserejection/verifikasi';
// $route['falserejection/status/(:any)'] = 'form/falserejection/status/$1';
// $route['falserejection/cetak'] = 'form/falserejection/cetak';
// $route['falserejection/diketahui'] = 'form/falserejection/diketahui';
// $route['falserejection/statusprod/(:any)'] = 'form/falserejection/statusprod/$1';
// $route['falserejection/delete/(:any)'] = 'form/falserejection/delete/$1';

$route['kontaminasi'] = 'form/kontaminasi';
$route['kontaminasi/tambah'] = 'form/kontaminasi/tambah';
$route['kontaminasi/detail/(:any)'] = 'form/kontaminasi/detail/$1';
$route['kontaminasi/edit/(:any)'] = 'form/kontaminasi/edit/$1';
$route['kontaminasi/verifikasi'] = 'form/kontaminasi/verifikasi';
$route['kontaminasi/status/(:any)'] = 'form/kontaminasi/status/$1';
$route['kontaminasi/cetak'] = 'form/kontaminasi/cetak';
$route['kontaminasi/diketahui'] = 'form/kontaminasi/diketahui';
$route['kontaminasi/statusprod/(:any)'] = 'form/kontaminasi/statusprod/$1';
$route['kontaminasi/delete/(:any)'] = 'form/kontaminasi/delete/$1';
$route['kontaminasi/audit'] = 'form/kontaminasi/audit';
$route['kontaminasi/copy-to-audit/(:any)'] = 'form/kontaminasi/copy_to_audit/$1';
$route['kontaminasi/trash'] = 'form/kontaminasi/trash';
$route['kontaminasi/restore/(:any)'] = 'form/kontaminasi/restore/$1';
$route['kontaminasi/approve/(:any)'] = 'form/kontaminasi/approve/$1';
$route['kontaminasi/approve-multi']    = 'form/kontaminasi/approve_multi';
$route['kontaminasi/verifikasi-multi'] = 'form/kontaminasi/verifikasi_multi';
$route['kontaminasi/summary'] = 'form/kontaminasi/summary';
$route['kontaminasi/download-template'] = 'form/kontaminasi/download_template';
$route['kontaminasi/import-excel']      = 'form/kontaminasi/import_excel';

$route['kekuatanmagnet'] = 'form/kekuatanmagnet';
$route['kekuatanmagnet/tambah'] = 'form/kekuatanmagnet/tambah';
$route['kekuatanmagnet/detail/(:any)'] = 'form/kekuatanmagnet/detail/$1';
$route['kekuatanmagnet/edit/(:any)'] = 'form/kekuatanmagnet/edit/$1';
$route['kekuatanmagnet/verifikasi'] = 'form/kekuatanmagnet/verifikasi';
$route['kekuatanmagnet/status/(:any)'] = 'form/kekuatanmagnet/status/$1';
$route['kekuatanmagnet/cetak'] = 'form/kekuatanmagnet/cetak';
$route['kekuatanmagnet/diketahui'] = 'form/kekuatanmagnet/diketahui';
$route['kekuatanmagnet/statusprod/(:any)'] = 'form/kekuatanmagnet/statusprod/$1';
$route['kekuatanmagnet/delete/(:any)'] = 'form/kekuatanmagnet/delete/$1';
$route['kekuatanmagnet/audit'] = 'form/kekuatanmagnet/audit';
$route['kekuatanmagnet/copy-to-audit/(:any)'] = 'form/kekuatanmagnet/copy_to_audit/$1';
$route['kekuatanmagnet/trash'] = 'form/kekuatanmagnet/trash';
$route['kekuatanmagnet/restore/(:any)'] = 'form/kekuatanmagnet/restore/$1';
$route['kekuatanmagnet/approve/(:any)'] = 'form/kekuatanmagnet/approve/$1';
$route['kekuatanmagnet/approve-multi']    = 'form/kekuatanmagnet/approve_multi';
$route['kekuatanmagnet/verifikasi-multi'] = 'form/kekuatanmagnet/verifikasi_multi';
$route['kekuatanmagnet/summary'] = 'form/kekuatanmagnet/summary';
$route['kekuatanmagnet/download-template'] = 'form/kekuatanmagnet/download_template';
$route['kekuatanmagnet/import-excel']      = 'form/kekuatanmagnet/import_excel';

$route['verifikasimagnet'] = 'form/verifikasimagnet';
$route['verifikasimagnet/tambah'] = 'form/verifikasimagnet/tambah';
$route['verifikasimagnet/detail/(:any)'] = 'form/verifikasimagnet/detail/$1';
$route['verifikasimagnet/edit/(:any)'] = 'form/verifikasimagnet/edit/$1';
$route['verifikasimagnet/verifikasi'] = 'form/verifikasimagnet/verifikasi';
$route['verifikasimagnet/status/(:any)'] = 'form/verifikasimagnet/status/$1';
$route['verifikasimagnet/cetak'] = 'form/verifikasimagnet/cetak';
$route['verifikasimagnet/diketahui'] = 'form/verifikasimagnet/diketahui';
$route['verifikasimagnet/statusprod/(:any)'] = 'form/verifikasimagnet/statusprod/$1';
$route['verifikasimagnet/delete/(:any)'] = 'form/verifikasimagnet/delete/$1';
$route['verifikasimagnet/audit'] = 'form/verifikasimagnet/audit';
$route['verifikasimagnet/copy-to-audit/(:any)'] = 'form/verifikasimagnet/copy_to_audit/$1';
$route['verifikasimagnet/trash'] = 'form/verifikasimagnet/trash';
$route['verifikasimagnet/restore/(:any)'] = 'form/verifikasimagnet/restore/$1';
$route['verifikasimagnet/approve/(:any)'] = 'form/verifikasimagnet/approve/$1';
$route['verifikasimagnet/approve-multi']    = 'form/verifikasimagnet/approve_multi';
$route['verifikasimagnet/verifikasi-multi'] = 'form/verifikasimagnet/verifikasi_multi';
$route['verifikasimagnet/summary'] = 'form/verifikasimagnet/summary';
$route['verifikasimagnet/download-template'] = 'form/verifikasimagnet/download_template';
$route['verifikasimagnet/import-excel']      = 'form/verifikasimagnet/import_excel';

$route['timbangan'] = 'form/timbangan';
$route['timbangan/tambah'] = 'form/timbangan/tambah';
$route['timbangan/detail/(:any)'] = 'form/timbangan/detail/$1';
$route['timbangan/edit/(:any)'] = 'form/timbangan/edit/$1';
$route['timbangan/verifikasi'] = 'form/timbangan/verifikasi';
$route['timbangan/status/(:any)'] = 'form/timbangan/status/$1';
$route['timbangan/cetak'] = 'form/timbangan/cetak';
$route['timbangan/diketahui'] = 'form/timbangan/diketahui';
$route['timbangan/statusprod/(:any)'] = 'form/timbangan/statusprod/$1';
$route['timbangan/delete/(:any)'] = 'form/timbangan/delete/$1';
$route['timbangan/audit'] = 'form/timbangan/audit';
$route['timbangan/copy-to-audit/(:any)'] = 'form/timbangan/copy_to_audit/$1';
$route['timbangan/trash'] = 'form/timbangan/trash';
$route['timbangan/restore/(:any)'] = 'form/timbangan/restore/$1';
$route['timbangan/approve/(:any)'] = 'form/timbangan/approve/$1';
$route['timbangan/approve-multi']    = 'form/timbangan/approve_multi';
$route['timbangan/verifikasi-multi'] = 'form/timbangan/verifikasi_multi';
$route['timbangan/summary'] = 'form/timbangan/summary';
$route['timbangan/download-template'] = 'form/timbangan/download_template';
$route['timbangan/import-excel']      = 'form/timbangan/import_excel';

$route['releasepacking'] = 'form/releasepacking';
$route['releasepacking/tambah'] = 'form/releasepacking/tambah';
$route['releasepacking/detail/(:any)'] = 'form/releasepacking/detail/$1';
$route['releasepacking/edit/(:any)'] = 'form/releasepacking/edit/$1';
$route['releasepacking/verifikasi'] = 'form/releasepacking/verifikasi';
$route['releasepacking/status/(:any)'] = 'form/releasepacking/status/$1';
$route['releasepacking/cetak'] = 'form/releasepacking/cetak';
$route['releasepacking/diketahui'] = 'form/releasepacking/diketahui';
$route['releasepacking/statusprod/(:any)'] = 'form/releasepacking/statusprod/$1';
$route['releasepacking/delete/(:any)'] = 'form/releasepacking/delete/$1';
$route['releasepacking/audit'] = 'form/releasepacking/audit';
$route['releasepacking/copy-to-audit/(:any)'] = 'form/releasepacking/copy_to_audit/$1';
$route['releasepacking/trash'] = 'form/releasepacking/trash';
$route['releasepacking/restore/(:any)'] = 'form/releasepacking/restore/$1';
$route['releasepacking/approve/(:any)'] = 'form/releasepacking/approve/$1';
$route['releasepacking/approve-multi']    = 'form/releasepacking/approve_multi';
$route['releasepacking/verifikasi-multi'] = 'form/releasepacking/verifikasi_multi';
$route['releasepacking/summary'] = 'form/releasepacking/summary';
$route['releasepacking/download-template'] = 'form/releasepacking/download_template';
$route['releasepacking/import-excel']      = 'form/releasepacking/import_excel';

$route['pengemasan'] = 'form/pengemasan';
$route['pengemasan/tambah'] = 'form/pengemasan/tambah';
$route['pengemasan/detail/(:any)'] = 'form/pengemasan/detail/$1';
$route['pengemasan/edit/(:any)'] = 'form/pengemasan/edit/$1';
$route['pengemasan/verifikasi'] = 'form/pengemasan/verifikasi';
$route['pengemasan/status/(:any)'] = 'form/pengemasan/status/$1';
$route['pengemasan/cetak'] = 'form/pengemasan/cetak';
$route['pengemasan/diketahui'] = 'form/pengemasan/diketahui';
$route['pengemasan/statusprod/(:any)'] = 'form/pengemasan/statusprod/$1';
$route['pengemasan/delete/(:any)'] = 'form/pengemasan/delete/$1';
$route['pengemasan/audit'] = 'form/pengemasan/audit';
$route['pengemasan/copy-to-audit/(:any)'] = 'form/pengemasan/copy_to_audit/$1';
$route['pengemasan/trash'] = 'form/pengemasan/trash';
$route['pengemasan/restore/(:any)'] = 'form/pengemasan/restore/$1';
$route['pengemasan/approve/(:any)'] = 'form/pengemasan/approve/$1';
$route['pengemasan/approve-multi']    = 'form/pengemasan/approve_multi';
$route['pengemasan/verifikasi-multi'] = 'form/pengemasan/verifikasi_multi';
$route['pengemasan/summary'] = 'form/pengemasan/summary';
$route['pengemasan/download-template'] = 'form/pengemasan/download_template';
$route['pengemasan/import-excel']      = 'form/pengemasan/import_excel';

$route['sanitasi'] = 'form/sanitasi';
$route['sanitasi/tambah'] = 'form/sanitasi/tambah';
$route['sanitasi/detail/(:any)'] = 'form/sanitasi/detail/$1';
$route['sanitasi/edit/(:any)'] = 'form/sanitasi/edit/$1';
$route['sanitasi/verifikasi'] = 'form/sanitasi/verifikasi';
$route['sanitasi/status/(:any)'] = 'form/sanitasi/status/$1';
$route['sanitasi/cetak'] = 'form/sanitasi/cetak';
$route['sanitasi/diketahui'] = 'form/sanitasi/diketahui';
$route['sanitasi/statusprod/(:any)'] = 'form/sanitasi/statusprod/$1';
$route['sanitasi/delete/(:any)'] = 'form/sanitasi/delete/$1';
$route['sanitasi/audit'] = 'form/sanitasi/audit';
$route['sanitasi/copy-to-audit/(:any)'] = 'form/sanitasi/copy_to_audit/$1';
$route['sanitasi/trash'] = 'form/sanitasi/trash';
$route['sanitasi/restore/(:any)'] = 'form/sanitasi/restore/$1';
$route['sanitasi/approve/(:any)'] = 'form/sanitasi/approve/$1';
$route['sanitasi/approve-multi']    = 'form/sanitasi/approve_multi';
$route['sanitasi/verifikasi-multi'] = 'form/sanitasi/verifikasi_multi';
$route['sanitasi/summary'] = 'form/sanitasi/summary';
$route['sanitasi/download-template'] = 'form/sanitasi/download_template';
$route['sanitasi/import-excel']      = 'form/sanitasi/import_excel';

$route['ketidaksesuaian'] = 'form/ketidaksesuaian';
$route['ketidaksesuaian/tambah'] = 'form/ketidaksesuaian/tambah';
$route['ketidaksesuaian/detail/(:any)'] = 'form/ketidaksesuaian/detail/$1';
$route['ketidaksesuaian/edit/(:any)'] = 'form/ketidaksesuaian/edit/$1';
$route['ketidaksesuaian/verifikasi'] = 'form/ketidaksesuaian/verifikasi';
$route['ketidaksesuaian/status/(:any)'] = 'form/ketidaksesuaian/status/$1';
$route['ketidaksesuaian/cetak'] = 'form/ketidaksesuaian/cetak';
$route['ketidaksesuaian/diketahui'] = 'form/ketidaksesuaian/diketahui';
$route['ketidaksesuaian/statusprod/(:any)'] = 'form/ketidaksesuaian/statusprod/$1';
$route['ketidaksesuaian/delete/(:any)'] = 'form/ketidaksesuaian/delete/$1';
$route['ketidaksesuaian/audit'] = 'form/ketidaksesuaian/audit';
$route['ketidaksesuaian/copy-to-audit/(:any)'] = 'form/ketidaksesuaian/copy_to_audit/$1';
$route['ketidaksesuaian/trash'] = 'form/ketidaksesuaian/trash';
$route['ketidaksesuaian/restore/(:any)'] = 'form/ketidaksesuaian/restore/$1';
$route['ketidaksesuaian/approve/(:any)'] = 'form/ketidaksesuaian/approve/$1';
$route['ketidaksesuaian/approve-multi']    = 'form/ketidaksesuaian/approve_multi';
$route['ketidaksesuaian/verifikasi-multi'] = 'form/ketidaksesuaian/verifikasi_multi';
$route['ketidaksesuaian/summary'] = 'form/ketidaksesuaian/summary';
$route['ketidaksesuaian/download-template'] = 'form/ketidaksesuaian/download_template';
$route['ketidaksesuaian/import-excel']      = 'form/ketidaksesuaian/import_excel';

$route['pemusnahan'] = 'form/pemusnahan';
$route['pemusnahan/tambah'] = 'form/pemusnahan/tambah';
$route['pemusnahan/detail/(:any)'] = 'form/pemusnahan/detail/$1';
$route['pemusnahan/edit/(:any)'] = 'form/pemusnahan/edit/$1';
$route['pemusnahan/verifikasi'] = 'form/pemusnahan/verifikasi';
$route['pemusnahan/status/(:any)'] = 'form/pemusnahan/status/$1';
$route['pemusnahan/cetak'] = 'form/pemusnahan/cetak';
$route['pemusnahan/diketahui'] = 'form/pemusnahan/diketahui';
$route['pemusnahan/statusprod/(:any)'] = 'form/pemusnahan/statusprod/$1';
$route['pemusnahan/delete/(:any)'] = 'form/pemusnahan/delete/$1';
$route['pemusnahan/audit'] = 'form/pemusnahan/audit';
$route['pemusnahan/copy-to-audit/(:any)'] = 'form/pemusnahan/copy_to_audit/$1';
$route['pemusnahan/trash'] = 'form/pemusnahan/trash';
$route['pemusnahan/restore/(:any)'] = 'form/pemusnahan/restore/$1';
$route['pemusnahan/approve/(:any)'] = 'form/pemusnahan/approve/$1';
$route['pemusnahan/approve-multi']    = 'form/pemusnahan/approve_multi';
$route['pemusnahan/verifikasi-multi'] = 'form/pemusnahan/verifikasi_multi';
$route['pemusnahan/summary'] = 'form/pemusnahan/summary';
$route['pemusnahan/download-template'] = 'form/pemusnahan/download_template';
$route['pemusnahan/import-excel']      = 'form/pemusnahan/import_excel';

$route['kondisikerja'] = 'form/kondisikerja';
$route['kondisikerja/tambah'] = 'form/kondisikerja/tambah';
$route['kondisikerja/detail/(:any)'] = 'form/kondisikerja/detail/$1';
$route['kondisikerja/edit/(:any)'] = 'form/kondisikerja/edit/$1';
$route['kondisikerja/verifikasi'] = 'form/kondisikerja/verifikasi';
$route['kondisikerja/status/(:any)'] = 'form/kondisikerja/status/$1';
$route['kondisikerja/cetak'] = 'form/kondisikerja/cetak';
$route['kondisikerja/diketahui'] = 'form/kondisikerja/diketahui';
$route['kondisikerja/statusprod/(:any)'] = 'form/kondisikerja/statusprod/$1';
$route['kondisikerja/delete/(:any)'] = 'form/kondisikerja/delete/$1';
$route['kondisikerja/audit'] = 'form/kondisikerja/audit';
$route['kondisikerja/copy-to-audit/(:any)'] = 'form/kondisikerja/copy_to_audit/$1';
$route['kondisikerja/trash'] = 'form/kondisikerja/trash';
$route['kondisikerja/restore/(:any)'] = 'form/kondisikerja/restore/$1';
$route['kondisikerja/approve/(:any)'] = 'form/kondisikerja/approve/$1';
$route['kondisikerja/approve-multi']    = 'form/kondisikerja/approve_multi';
$route['kondisikerja/verifikasi-multi'] = 'form/kondisikerja/verifikasi_multi';
$route['kondisikerja/summary'] = 'form/kondisikerja/summary';
$route['kondisikerja/download-template'] = 'form/kondisikerja/download_template';
$route['kondisikerja/import-excel']      = 'form/kondisikerja/import_excel';

$route['retain'] = 'form/retain';
$route['retain/tambah'] = 'form/retain/tambah';
$route['retain/detail/(:any)'] = 'form/retain/detail/$1';
$route['retain/edit/(:any)'] = 'form/retain/edit/$1';
$route['retain/verifikasi'] = 'form/retain/verifikasi';
$route['retain/status/(:any)'] = 'form/retain/status/$1';
$route['retain/cetak'] = 'form/retain/cetak';
$route['retain/diketahui'] = 'form/retain/diketahui';
$route['retain/statusprod/(:any)'] = 'form/retain/statusprod/$1';
$route['retain/delete/(:any)'] = 'form/retain/delete/$1';
$route['retain/audit'] = 'form/retain/audit';
$route['retain/copy-to-audit/(:any)'] = 'form/retain/copy_to_audit/$1';
$route['retain/trash'] = 'form/retain/trash';
$route['retain/restore/(:any)'] = 'form/retain/restore/$1';
$route['retain/approve/(:any)'] = 'form/retain/approve/$1';
$route['retain/approve-multi']    = 'form/retain/approve_multi';
$route['retain/verifikasi-multi'] = 'form/retain/verifikasi_multi';
$route['retain/summary'] = 'form/retain/summary';
$route['retain/download-template'] = 'form/retain/download_template';
$route['retain/import-excel']      = 'form/retain/import_excel';

$route['kebersihankaryawan'] = 'form/kebersihankaryawan';
$route['kebersihankaryawan/tambah'] = 'form/kebersihankaryawan/tambah';
$route['kebersihankaryawan/detail/(:any)'] = 'form/kebersihankaryawan/detail/$1';
$route['kebersihankaryawan/edit/(:any)'] = 'form/kebersihankaryawan/edit/$1';
$route['kebersihankaryawan/verifikasi'] = 'form/kebersihankaryawan/verifikasi';
$route['kebersihankaryawan/status/(:any)'] = 'form/kebersihankaryawan/status/$1';
$route['kebersihankaryawan/cetak'] = 'form/kebersihankaryawan/cetak';
$route['kebersihankaryawan/diketahui'] = 'form/kebersihankaryawan/diketahui';
$route['kebersihankaryawan/statusprod/(:any)'] = 'form/kebersihankaryawan/statusprod/$1';
$route['kebersihankaryawan/delete/(:any)'] = 'form/kebersihankaryawan/delete/$1';
$route['kebersihankaryawan/audit'] = 'form/kebersihankaryawan/audit';
$route['kebersihankaryawan/copy-to-audit/(:any)'] = 'form/kebersihankaryawan/copy_to_audit/$1';
$route['kebersihankaryawan/trash'] = 'form/kebersihankaryawan/trash';
$route['kebersihankaryawan/restore/(:any)'] = 'form/kebersihankaryawan/restore/$1';
$route['kebersihankaryawan/approve/(:any)'] = 'form/kebersihankaryawan/approve/$1';
$route['kebersihankaryawan/approve-multi']    = 'form/kebersihankaryawan/approve_multi';
$route['kebersihankaryawan/verifikasi-multi'] = 'form/kebersihankaryawan/verifikasi_multi';
$route['kebersihankaryawan/summary'] = 'form/kebersihankaryawan/summary';
$route['kebersihankaryawan/download-template'] = 'form/kebersihankaryawan/download_template';
$route['kebersihankaryawan/import-excel']      = 'form/kebersihankaryawan/import_excel';

$route['kebersihanperalatan'] = 'form/kebersihanperalatan';
$route['kebersihanperalatan/tambah'] = 'form/kebersihanperalatan/tambah';
$route['kebersihanperalatan/detail/(:any)'] = 'form/kebersihanperalatan/detail/$1';
$route['kebersihanperalatan/edit/(:any)'] = 'form/kebersihanperalatan/edit/$1';
$route['kebersihanperalatan/verifikasi'] = 'form/kebersihanperalatan/verifikasi';
$route['kebersihanperalatan/status/(:any)'] = 'form/kebersihanperalatan/status/$1';
$route['kebersihanperalatan/cetak'] = 'form/kebersihanperalatan/cetak';
$route['kebersihanperalatan/diketahui'] = 'form/kebersihanperalatan/diketahui';
$route['kebersihanperalatan/statusprod/(:any)'] = 'form/kebersihanperalatan/statusprod/$1';
$route['kebersihanperalatan/delete/(:any)'] = 'form/kebersihanperalatan/delete/$1';
$route['kebersihanperalatan/audit'] = 'form/kebersihanperalatan/audit';
$route['kebersihanperalatan/copy-to-audit/(:any)'] = 'form/kebersihanperalatan/copy_to_audit/$1';
$route['kebersihanperalatan/trash'] = 'form/kebersihanperalatan/trash';
$route['kebersihanperalatan/restore/(:any)'] = 'form/kebersihanperalatan/restore/$1';
$route['kebersihanperalatan/approve/(:any)'] = 'form/kebersihanperalatan/approve/$1';
$route['kebersihanperalatan/approve-multi']    = 'form/kebersihanperalatan/approve_multi';
$route['kebersihanperalatan/verifikasi-multi'] = 'form/kebersihanperalatan/verifikasi_multi';
$route['kebersihanperalatan/summary'] = 'form/kebersihanperalatan/summary';
$route['kebersihanperalatan/download-template'] = 'form/kebersihanperalatan/download_template';
$route['kebersihanperalatan/import-excel']      = 'form/kebersihanperalatan/import_excel';

$route['kebersihanruang'] = 'form/kebersihanruang';
$route['kebersihanruang/tambah'] = 'form/kebersihanruang/tambah';
$route['kebersihanruang/detail/(:any)'] = 'form/kebersihanruang/detail/$1';
$route['kebersihanruang/edit/(:any)'] = 'form/kebersihanruang/edit/$1';
$route['kebersihanruang/verifikasi'] = 'form/kebersihanruang/verifikasi';
$route['kebersihanruang/status/(:any)'] = 'form/kebersihanruang/status/$1';
$route['kebersihanruang/cetak'] = 'form/kebersihanruang/cetak';
$route['kebersihanruang/diketahui'] = 'form/kebersihanruang/diketahui';
$route['kebersihanruang/statusprod/(:any)'] = 'form/kebersihanruang/statusprod/$1';
$route['kebersihanruang/delete/(:any)'] = 'form/kebersihanruang/delete/$1';
$route['kebersihanruang/audit'] = 'form/kebersihanruang/audit';
$route['kebersihanruang/copy-to-audit/(:any)'] = 'form/kebersihanruang/copy_to_audit/$1';
$route['kebersihanruang/trash'] = 'form/kebersihanruang/trash';
$route['kebersihanruang/restore/(:any)'] = 'form/kebersihanruang/restore/$1';
$route['kebersihanruang/approve/(:any)'] = 'form/kebersihanruang/approve/$1';
$route['kebersihanruang/approve-multi']    = 'form/kebersihanruang/approve_multi';
$route['kebersihanruang/verifikasi-multi'] = 'form/kebersihanruang/verifikasi_multi';
$route['kebersihanruang/summary'] = 'form/kebersihanruang/summary';
$route['kebersihanruang/download-template'] = 'form/kebersihanruang/download_template';
$route['kebersihanruang/import-excel']      = 'form/kebersihanruang/import_excel';

$route['disposisi'] = 'form/disposisi';
$route['disposisi/tambah'] = 'form/disposisi/tambah';
$route['disposisi/detail/(:any)'] = 'form/disposisi/detail/$1';
$route['disposisi/edit/(:any)'] = 'form/disposisi/edit/$1';
$route['disposisi/verifikasi'] = 'form/disposisi/verifikasi';
$route['disposisi/status/(:any)'] = 'form/disposisi/status/$1';
$route['disposisi/cetak'] = 'form/disposisi/cetak';
$route['disposisi/diketahui'] = 'form/disposisi/diketahui';
$route['disposisi/statusprod/(:any)'] = 'form/disposisi/statusprod/$1';
$route['disposisi/delete/(:any)'] = 'form/disposisi/delete/$1';
$route['disposisi/audit'] = 'form/disposisi/audit';
$route['disposisi/copy-to-audit/(:any)'] = 'form/disposisi/copy_to_audit/$1';
$route['disposisi/trash'] = 'form/disposisi/trash';
$route['disposisi/restore/(:any)'] = 'form/disposisi/restore/$1';
$route['disposisi/approve/(:any)'] = 'form/disposisi/approve/$1';
$route['disposisi/approve-multi']    = 'form/disposisi/approve_multi';
$route['disposisi/verifikasi-multi'] = 'form/disposisi/verifikasi_multi';
$route['disposisi/summary'] = 'form/disposisi/summary';
$route['disposisi/download-template'] = 'form/disposisi/download_template';
$route['disposisi/import-excel']      = 'form/disposisi/import_excel';

$route['suhu'] = 'form/suhu';
$route['suhu/tambah'] = 'form/suhu/tambah';
$route['suhu/detail/(:any)'] = 'form/suhu/detail/$1';
$route['suhu/edit/(:any)'] = 'form/suhu/edit/$1';
$route['suhu/verifikasi'] = 'form/suhu/verifikasi';
$route['suhu/status/(:any)'] = 'form/suhu/status/$1';
$route['suhu/cetak'] = 'form/suhu/cetak';
$route['suhu/diketahui'] = 'form/suhu/diketahui';
$route['suhu/statusprod/(:any)'] = 'form/suhu/statusprod/$1';
$route['suhu/delete/(:any)'] = 'form/suhu/delete/$1';
$route['suhu/export-excel'] = 'form/suhu/export_excel';
$route['suhu/audit'] = 'form/suhu/audit';
$route['suhu/copy-to-audit/(:any)'] = 'form/suhu/copy_to_audit/$1';
$route['suhu/trash'] = 'form/suhu/trash';
$route['suhu/restore/(:any)'] = 'form/suhu/restore/$1';
$route['suhu/approve/(:any)'] = 'form/suhu/approve/$1';
$route['suhu/approve-multi']    = 'form/suhu/approve_multi';
$route['suhu/verifikasi-multi'] = 'form/suhu/verifikasi_multi';
$route['suhu/summary'] = 'form/suhu/summary';
$route['suhu/download-template'] = 'form/suhu/download_template';
$route['suhu/import-excel']      = 'form/suhu/import_excel';

$route['lada'] = 'form/lada';
$route['lada/tambah'] = 'form/lada/tambah';
$route['lada/detail/(:any)'] = 'form/lada/detail/$1';
$route['lada/edit/(:any)'] = 'form/lada/edit/$1';
$route['lada/verifikasi'] = 'form/lada/verifikasi';
$route['lada/status/(:any)'] = 'form/lada/status/$1';
$route['lada/cetak'] = 'form/lada/cetak';
$route['lada/diketahui'] = 'form/lada/diketahui';
$route['lada/statusprod/(:any)'] = 'form/lada/statusprod/$1';
$route['lada/delete/(:any)'] = 'form/lada/delete/$1';
$route['lada/audit'] = 'form/lada/audit';
$route['lada/copy-to-audit/(:any)'] = 'form/lada/copy_to_audit/$1';
$route['lada/trash'] = 'form/lada/trash';
$route['lada/restore/(:any)'] = 'form/lada/restore/$1';
$route['lada/approve/(:any)'] = 'form/lada/approve/$1';
$route['lada/approve-multi']    = 'form/lada/approve_multi';
$route['lada/verifikasi-multi'] = 'form/lada/verifikasi_multi';
$route['lada/summary'] = 'form/lada/summary';
$route['lada/download-template'] = 'form/lada/download_template';
$route['lada/import-excel']      = 'form/lada/import_excel';
