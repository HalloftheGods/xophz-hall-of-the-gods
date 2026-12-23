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
		XOPHZ_HOG_THEME_VERSION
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
