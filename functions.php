<?php
/**
 * Hall of the Gods Child Theme Bootstrap
 *
 * Hooks into Xophz Magic Hat App Mode filters to serve the dedicated
 * Hall of the Gods Vite SPA bundle, PWA icons, and boot metadata.
 *
 * @package Xophz_Hall_Of_The_Gods
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'XOPHZ_HOG_THEME_VERSION', '0.1.0' );

/**
 * Enqueue parent theme stylesheet for Classic mode fallback.
 */
function xophz_hog_enqueue_styles() {
	wp_enqueue_style(
		'xophz-magic-hat-parent',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'xophz_hog_enqueue_styles' );

/**
 * Point Magic Hat App Mode to this child theme's built Vite bundle when present.
 *
 * @param array{dir: string, uri: string} $bundle Default parent bundle paths.
 * @return array{dir: string, uri: string}
 */
function xophz_hog_filter_app_bundle( $bundle ) {
	$child_dir = get_stylesheet_directory() . '/assets/app';
	if ( ! file_exists( $child_dir . '/.vite/manifest.json' ) ) {
		return $bundle;
	}

	return array(
		'dir' => $child_dir,
		'uri' => trailingslashit( get_stylesheet_directory_uri() ) . 'assets/app/',
	);
}
add_filter( 'magic_hat_app_bundle', 'xophz_hog_filter_app_bundle' );

/**
 * Override Magic Hat App Mode PWA icons with Hall of the Gods icons.
 *
 * @param array{apple_touch: string, icons: array<int, array<string, string>>} $icons Default icons.
 * @return array{apple_touch: string, icons: array<int, array<string, string>>}
 */
function xophz_hog_filter_app_icons( $icons ) {
	$icon_base = trailingslashit( get_stylesheet_directory_uri() ) . 'assets/icons/';

	return array(
		'apple_touch' => $icon_base . 'hall-apple-180.png',
		'icons'       => array(
			array(
				'src'     => $icon_base . 'hall-192.png',
				'sizes'   => '192x192',
				'type'    => 'image/png',
				'purpose' => 'any',
			),
			array(
				'src'     => $icon_base . 'hall-512.png',
				'sizes'   => '512x512',
				'type'    => 'image/png',
				'purpose' => 'any',
			),
			array(
				'src'     => $icon_base . 'hall-maskable-512.png',
				'sizes'   => '512x512',
				'type'    => 'image/png',
				'purpose' => 'maskable',
			),
		),
	);
}
add_filter( 'magic_hat_app_icons', 'xophz_hog_filter_app_icons' );

/**
 * Customize the PWA webmanifest for Hall of the Gods.
 *
 * @param array<string, mixed> $manifest Default manifest payload.
 * @return array<string, mixed>
 */
function xophz_hog_filter_webmanifest( $manifest ) {
	$manifest['background_color'] = '#07080D';
	$manifest['theme_color']      = '#07080D';

	return $manifest;
}
add_filter( 'magic_hat_app_webmanifest', 'xophz_hog_filter_webmanifest' );

/**
 * Tag window.__MAGIC_HAT__ boot data with the active child theme slug.
 *
 * @param array<string, mixed> $boot Default boot payload.
 * @return array<string, mixed>
 */
function xophz_hog_filter_boot_data( $boot ) {
	$boot['theme'] = 'xophz-hall-of-the-gods';

	return $boot;
}
add_filter( 'magic_hat_app_boot_data', 'xophz_hog_filter_boot_data' );

/**
 * Default Hall of the Gods child theme to App Mode unless explicitly overridden in Customizer.
 *
 * @param mixed $value Current mh_site_mode value.
 * @return string
 */
function xophz_hog_default_app_mode( $value ) {
	$mods = get_theme_mods();
	if ( ! is_array( $mods ) || ! array_key_exists( 'mh_site_mode', $mods ) ) {
		return 'app';
	}

	return (string) $value;
}
add_filter( 'theme_mod_mh_site_mode', 'xophz_hog_default_app_mode' );

/**
 * Keep the site's Customizer settings when this theme replaces Magic Hat. WordPress stores them per
 * theme, so they would otherwise start empty. Settings this theme already has are left alone, and
 * WordPress moves menus and widgets itself.
 *
 * @param string   $old_name  Name of the previous theme.
 * @param WP_Theme $old_theme The previous theme.
 */
function xophz_hog_carry_settings( $old_name, $old_theme ) {
	$is_from_parent = $old_theme instanceof WP_Theme && get_template() === $old_theme->get_stylesheet();
	if ( ! $is_from_parent ) {
		return;
	}

	$parent_mods  = (array) get_option( 'theme_mods_' . get_template(), array() );
	$own_mods     = (array) get_option( 'theme_mods_' . get_stylesheet(), array() );
	$moved_by_wp  = array( 'nav_menu_locations', 'sidebars_widgets', 'wp_classic_sidebars', 'custom_css_post_id' );
	$mods_to_copy = array_diff_key( $parent_mods, $own_mods, array_flip( $moved_by_wp ) );
	foreach ( $mods_to_copy as $name => $value ) {
		if ( is_string( $name ) ) {
			set_theme_mod( $name, $value );
		}
	}

	$parent_css = wp_get_custom_css( get_template() );
	if ( '' !== $parent_css && '' === wp_get_custom_css( get_stylesheet() ) ) {
		wp_update_custom_css_post( $parent_css, array( 'stylesheet' => get_stylesheet() ) );
	}
}
add_action( 'after_switch_theme', 'xophz_hog_carry_settings', 10, 2 );
