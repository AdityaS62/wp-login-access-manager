<?php
/**
 * Plugin Name: WP Login & Access Manager
 * Description: Manage WordPress login customization and role-based access control.
 * Version: 1.0.0
 * Author: Aditya Kumar Singh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require_once plugin_dir_path( __FILE__ ) . 'includes/login-customizer.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/role-restrictions.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/admin-settings.php';

