<?php
/**
 * Plugin Name: Logi3D
 * Description: Animations pédagogiques 3D pour la logistique (fichiers HTML). Chaque animation a son code court, utilisable dans une page, un article ou une leçon Sensei. Nouvelles animations : menu « Logi3D » → téléverser un fichier .html.
 * Version: 1.8.1
 * Requires at least: 5.8
 * Requires PHP: 7.0
 * License: GPL-2.0-or-later
 * Text Domain: logi3d
 * Author: logiProf
 * Plugin URI: https://github.com/logiprof/logi3D
 * Update URI: https://github.com/logiprof/logi3D
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Deux copies de Logi3D actives (ancienne copie dans un autre dossier) :
 * on ne charge pas cette copie, pour éviter l'erreur fatale « Cannot redeclare ».
 */
if ( function_exists( 'logi3d_upload_base' ) ) {
	add_action(
		'admin_notices',
		function () {
			if ( current_user_can( 'activate_plugins' ) ) {
				echo '<div class="notice notice-error"><p><strong>Logi3D est installée deux fois.</strong> Dans Extensions, désactivez puis supprimez l’ancienne copie de Logi3D, et gardez une seule copie.</p></div>';
			}
		}
	);
	return;
}

define( 'LOGI3D_VERSION', '1.8.1' );
$logi3d_file = __FILE__;
require __DIR__ . '/includes/logi3d-main.php';
