<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class CBP_Plugin {

    private static $instance = null;

    public static function instance() {

        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct() {

    }

    public function init() {

        // Plugin initialization
        require_once CBP_PATH . 'includes/class-cbp-checkout-fields.php';
        CBP_Checkout_Fields::init();
        if ( is_admin() ) 
        {
            require_once CBP_PATH . 'admin/class-cbp-admin.php';
            $admin = new CBP_Admin();
            $admin->init();

        }
    }
}