<?php
/**
 * Plugin Name: checkout-builder-plus
 * Description: Advanced WooCommerce Checkout Customizer
 * Version: 1.0.0
 * Author: AX
 * Text Domain: checkout-builder-plus
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CBP_PATH', plugin_dir_path( __FILE__ ) );

require_once CBP_PATH . 'includes/class-cbp-plugin.php';

add_action( 'plugins_loaded', function() {
    CBP_Plugin::instance()->init();
});