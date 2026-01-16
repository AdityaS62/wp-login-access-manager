<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'login_message', 'wplam_add_login_message' );

function wplam_add_login_message() {
	$message  = '<div style="margin-bottom:15px;padding:12px;';
	$message .= 'background:#f0f6fc;border-left:4px solid #2271b1;">';
	$message .= '<strong>Notice:</strong> Authorized users only.';
	$message .= '</div>';

	return $message;
}
