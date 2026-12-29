<?php
/**
 * Kochar Tech back compat functionality
 *
 * Prevents Kochar Tech from running on WordPress versions prior to 4.7,
 * since this theme is not meant to be backward compatible beyond that and
 * relies on many newer functions and markup changes introduced in 4.7.
 *
 * @package WordPress
 * @subpackage Kochar_Tech
 * @since Kochar Tech 1.0.0
 */

/**
 * Prevent switching to Kochar Tech on old versions of WordPress.
 *
 * Switches to the default theme.
 *
 * @since Kochar Tech 1.0.0
 */
function kochartech_switch_theme() {
	switch_theme( WP_DEFAULT_THEME );
	unset( $_GET['activated'] );
	add_action( 'admin_notices', 'kochartech_upgrade_notice' );
}
add_action( 'after_switch_theme', 'kochartech_switch_theme' );

/**
 * Adds a message for unsuccessful theme switch.
 *
 * Prints an update nag after an unsuccessful attempt to switch to
 * Kochar Tech on WordPress versions prior to 4.7.
 *
 * @since Kochar Tech 1.0.0
 *
 * @global string $wp_version WordPress version.
 */
function kochartech_upgrade_notice() {
	$message = sprintf( __( 'Kochar Tech requires at least WordPress version 4.7. You are running version %s. Please upgrade and try again.', 'kochartech' ), $GLOBALS['wp_version'] );
	printf( '<div class="error"><p>%s</p></div>', $message );
}

/**
 * Prevents the Customizer from being loaded on WordPress versions prior to 4.7.
 *
 * @since Kochar Tech 1.0.0
 *
 * @global string $wp_version WordPress version.
 */
function kochartech_customize() {
	wp_die(
		sprintf(
			__( 'Kochar Tech requires at least WordPress version 4.7. You are running version %s. Please upgrade and try again.', 'kochartech' ),
			$GLOBALS['wp_version']
		),
		'',
		array(
			'back_link' => true,
		)
	);
}
add_action( 'load-customize.php', 'kochartech_customize' );

/**
 * Prevents the Theme Preview from being loaded on WordPress versions prior to 4.7.
 *
 * @since Kochar Tech 1.0.0
 *
 * @global string $wp_version WordPress version.
 */
function kochartech_preview() {
	if ( isset( $_GET['preview'] ) ) {
		wp_die( sprintf( __( 'Kochar Tech requires at least WordPress version 4.7. You are running version %s. Please upgrade and try again.', 'kochartech' ), $GLOBALS['wp_version'] ) );
	}
}
add_action( 'template_redirect', 'kochartech_preview' );
