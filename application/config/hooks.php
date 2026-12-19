<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/userguide3/general/hooks.html
|
*/

/*
 * MODE AUDIT
 * Menjalankan Audit_gate::handle() setelah constructor controller
 * dan sebelum method (index, edit, dst).
 * Syarat: $config['enable_hooks'] = TRUE di config.php
 */
$hook['post_controller_constructor'][] = array(
	'class'    => 'Audit_gate',
	'function' => 'handle',
	'filename' => 'Audit_gate.php',
	'filepath' => 'hooks'
);