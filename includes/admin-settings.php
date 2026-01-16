<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'wplam_register_settings_page' );
add_action( 'admin_init', 'wplam_register_settings' );

function wplam_register_settings_page() {
	add_options_page(
		'Login Access Manager',
		'Login Access Manager',
		'manage_options',
		'wplam-settings',
		'wplam_render_settings_page'
	);
}

function wplam_register_settings() {

	register_setting(
		'wplam_settings_group',
		'wplam_blocked_roles',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'wplam_sanitize_roles',
			'default'           => array(),
		)
	);
}

function wplam_sanitize_roles( $roles ) {
	return array_map( 'sanitize_text_field', (array) $roles );
}

function wplam_render_settings_page() {
	$blocked_roles = (array) get_option( 'wplam_blocked_roles', array() );
	$roles         = wp_roles()->roles;
	?>

	<div class="wrap">
		<h1>Login Access Manager</h1>

		<form method="post" action="options.php">
			<?php
			settings_fields( 'wplam_settings_group' );
			?>

			<table class="form-table">
				<tr>
					<th scope="row">Blocked Roles</th>
					<td>
						<?php foreach ( $roles as $role_key => $role_data ) : ?>
							<label>
								<input
									type="checkbox"
									name="wplam_blocked_roles[]"
									value="<?php echo esc_attr( $role_key ); ?>"
									<?php checked( in_array( $role_key, $blocked_roles, true ) ); ?>
								/>
								<?php echo esc_html( $role_data['name'] ); ?>
							</label><br>
						<?php endforeach; ?>
					</td>
				</tr>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>

	<?php
}