/**
 * Activating this theme over Magic Hat keeps the site's Customizer settings. functions.php runs in a
 * bare PHP process with in-memory stand-ins for WordPress storage, so no real setting is touched.
 * Run with `node tests/carry-settings.test.mjs`.
 */

import { spawnSync } from 'node:child_process';
import assert from 'node:assert/strict';
import test from 'node:test';

const FUNCTIONS = '/var/www/html/wp-content/themes/xophz-hall-of-the-gods/functions.php';

function activate({ from = 'xophz-magic-hat', parent = {}, child = {}, css = {} }) {
  const code = `<?php
    define( 'ABSPATH', '/' );
    $store = json_decode( '${JSON.stringify({ parent, child, css })}', true );
    $hooks = array();
    class WP_Theme { public $slug; function __construct( $s ) { $this->slug = $s; } function get_stylesheet() { return $this->slug; } }
    function add_action( $name, $cb, $p = 10, $n = 1 ) { global $hooks; $hooks[ $name ] = $cb; }
    function add_filter() {}
    function get_template() { return 'xophz-magic-hat'; }
    function get_stylesheet() { return 'xophz-hall-of-the-gods'; }
    function get_option( $k, $d = false ) { global $store; return array( 'theme_mods_xophz-magic-hat' => $store['parent'], 'theme_mods_xophz-hall-of-the-gods' => $store['child'] )[ $k ] ?? $d; }
    function set_theme_mod( $k, $v ) { global $store; $store['child'][ $k ] = $v; }
    function wp_get_custom_css( $s ) { global $store; return $store['css'][ $s ] ?? ''; }
    function wp_update_custom_css_post( $c, $a ) { global $store; $store['css'][ $a['stylesheet'] ] = $c; }
    require '${FUNCTIONS}';
    if ( isset( $hooks['after_switch_theme'] ) ) { $hooks['after_switch_theme']( 'Old', new WP_Theme( '${from}' ) ); }
    echo json_encode( $store );`;
  const res = spawnSync('docker', ['exec', '-i', 'u-wordpress', 'php'], { input: code, encoding: 'utf8', timeout: 30000 });
  assert.equal(res.status, 0, res.stderr || res.stdout);
  return JSON.parse(res.stdout);
}

test('copies Magic Hat settings and custom CSS, but not what WordPress moves itself', () => {
  const out = activate({
    parent: { 0: false, mh_header_layout: 'split', mh_site_mode: 'app', nav_menu_locations: { primary: 9 }, sidebars_widgets: {}, wp_classic_sidebars: {}, custom_css_post_id: 7 },
    child: { nav_menu_locations: { primary: 1 } },
    css: { 'xophz-magic-hat': 'b{}' },
  });
  assert.deepEqual(out.child, { nav_menu_locations: { primary: 1 }, mh_header_layout: 'split', mh_site_mode: 'app' });
  assert.equal(out.css['xophz-hall-of-the-gods'], 'b{}');
});

test('never replaces what this theme already has', () => {
  const out = activate({
    parent: { mh_header_layout: 'split', mh_bg_mode: 'dark' },
    child: { mh_header_layout: 'own' },
    css: { 'xophz-magic-hat': 'b{}', 'xophz-hall-of-the-gods': 'own{}' },
  });
  assert.deepEqual(out.child, { mh_header_layout: 'own', mh_bg_mode: 'dark' });
  assert.equal(out.css['xophz-hall-of-the-gods'], 'own{}');
});

test('copies nothing when the site used another theme before', () => {
  const out = activate({ from: 'twentytwentyfive', parent: { mh_bg_mode: 'dark' }, child: { a: 1 }, css: { 'xophz-magic-hat': 'b{}' } });
  assert.deepEqual(out.child, { a: 1 });
  assert.equal(out.css['xophz-hall-of-the-gods'], undefined);
});
