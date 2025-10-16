<?php
/**
 * Plugin Name: Test Nom Widget Final
 * Plugin URI:  https://example.com
 * Description: Widget Elementor unique avec champ de nom et interaction JavaScript.
 * Version:     1.0.0
 * Author:      Adil
 * Text Domain: test-nom-widget-final
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define constants
if ( ! defined( 'TNWF_VERSION' ) ) {
    define( 'TNWF_VERSION', '1.0.0' );
}
if ( ! defined( 'TNWF_PLUGIN_FILE' ) ) {
    define( 'TNWF_PLUGIN_FILE', __FILE__ );
}

// Load textdomain
add_action( 'plugins_loaded', function() {
    load_plugin_textdomain( 'test-nom-widget-final', false, dirname( plugin_basename( TNWF_PLUGIN_FILE ) ) . '/languages' );
} );

// Register scripts (registered so Elementor can enqueue them via get_script_depends())
add_action( 'init', function() {
    wp_register_script(
        'tnwf-widget-script',
        plugins_url( 'assets/js/widget-script.js', TNWF_PLUGIN_FILE ),
        array(),
        TNWF_VERSION,
        true
    );
} );

// Register the Elementor widget only if Elementor is active
add_action( 'elementor/widgets/register', function( $widgets_manager ) {

    // Require the widget class file
    if ( ! class_exists( 'Test_Nom_Widget' ) ) {
        require_once __DIR__ . '/includes/class-test-nom-widget.php';
    }

    // Register widget
    if ( class_exists( 'Test_Nom_Widget' ) ) {
        $widgets_manager->register( new \Test_Nom_Widget() );
    }
} );
