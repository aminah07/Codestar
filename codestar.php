<?php
/*
Plugin Name: CodeStar Demo
Description: Demonstration of CodeStar Framework.
Version: 1.0
License: GPLv2 or later
Text Domain: codestar-demo
Domain Path: /languages/
*/

defined( 'ABSPATH' ) || exit;

/**
 * CodeStar Framework feature toggles Step - 2
 */
define( 'CS_ACTIVE_FRAMEWORK', false );
define( 'CS_ACTIVE_TAXONOMY',  false );
define( 'CS_ACTIVE_SHORTCODE', false );
define( 'CS_ACTIVE_CUSTOMIZE', false );
define( 'CS_ACTIVE_LIGHT_THEME', true );

/**
 * Include CodeStar Framework Step - 1
 */
require_once plugin_dir_path( __FILE__ ) . 'lib/csf/cs-framework.php';

/**
 * Include plugin metabox definitions
 */
require_once plugin_dir_path( __FILE__ ) . 'inc/metabox.php';

/**
 * Load plugin textdomain Step - 1
 */
function csdemo_load_textdomain() {
	load_plugin_textdomain(
		'codestar-demo',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'plugins_loaded', 'csdemo_load_textdomain' );