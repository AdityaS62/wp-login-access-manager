<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'authenticate', 'wplam_restrict_login_by_role', 30, 3 );

function wplam_restrict_login_by_role( $user, $username, $password ) {

	// If authentication already failed, return it.
	if ( is_wp_error( $user ) ) {
		return $user;
	}

	// If user object is not available yet, stop.
	if ( ! $user instanceof WP_User ) {
		return $user;
	}

	// Get blocked roles from settings.
	$blocked_roles = (array) get_option( 'wplam_blocked_roles', array() );

	if ( empty( $blocked_roles ) ) {
		return $user;
	}

	foreach ( $blocked_roles as $role ) {
		if ( in_array( $role, (array) $user->roles, true ) ) {
			return new WP_Error(
				'wplam_login_blocked',
				__( 'Your role is not allowed to log in.', 'wp-login-access-manager' )
			);
		}
	}

	return $user;
}
