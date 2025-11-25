<?php
/**
 * Plugin Name: EasyServices
 * Plugin URI: https://easylaunch.eu/easyservices/
 * Description: Custom post type and filter system for adding a catalogue of services to a WordPress website.
 * Version: 1.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.2
 * Author: Aleksei Sukhvoverkhov
 * Author URI: https://easylaunch.eu
 * License: GPLv2 or later
 * Text Domain: easyservices
 * Domain Path: /lang
 *
 * @package EasyServices
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// --- CORE CONSTANTS ---

/**
 * Define the plugin version.
 *
 * @since 1.0.0
 */
if ( ! defined( 'EASYSERVICES_VERSION' ) ) {
    define( 'EASYSERVICES_VERSION', '1.0.0' );
}

/**
 * The main file path to the plugin. Used for hooks and registration.
 *
 * @since 1.0.0
 */
if ( ! defined( 'EASYSERVICES_PLUGIN_FILE' ) ) {
    define( 'EASYSERVICES_PLUGIN_FILE', __FILE__ );
}

/**
 * Define the main plugin directory path.
 *
 * @since 1.0.0
 */
if ( ! defined( 'EASYSERVICES_PATH' ) ) {
    define( 'EASYSERVICES_PATH', trailingslashit( plugin_dir_path( EASYSERVICES_PLUGIN_FILE ) ) );
}

/**
 * Define the main plugin URL.
 *
 * @since 1.0.0
 */
if ( ! defined( 'EASYSERVICES_URL' ) ) {
    define( 'EASYSERVICES_URL', trailingslashit( plugin_dir_url( EASYSERVICES_PLUGIN_FILE ) ) );
}


// --- MAIN CLASS ---

if ( ! class_exists( 'EasyServices' ) ) {

    /**
     * Main EasyServices Class.
     */
    class EasyServices {

        /**
         * EasyServices constructor.
         *
         * @since 1.0.0
         */
        public function __construct() {
            $this->load_dependencies();
            $this->register_hooks();
        }

        /**
         * Loads required files.
         *
         * @return void
         */
        private function load_dependencies() {
            // Load necessary files
        }

        /**
         * Registers core hooks and actions.
         *
         * @return void
         */
        private function register_hooks() {
            // CRITICAL FIX: Enqueue front-end styles
            add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
        }

        /**
         * Enqueues front-end styles and scripts.
         *
         * @since 1.0.0
         * @return void
         */
        public function enqueue_scripts() {
            wp_enqueue_style( 'easyservices-style', EASYSERVICES_URL . 'assets/css/front/style.css', [], EASYSERVICES_VERSION );
        }

        // Helper function for terms (used in parts/filter.php)
        public function get_terms_hierarchical( $taxonomy, $selected_term_id = 0, $parent_id = 0, $depth = 0 ) {
            $terms = get_terms( array(
                'taxonomy'   => $taxonomy,
                'parent'     => $parent_id,
                'hide_empty' => true,
            ) );

            if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
                $padding = str_repeat( '— ', $depth );
                foreach ( $terms as $term ) {
                    echo '<option value="' . esc_attr( $term->term_id ) . '" ' . selected( $selected_term_id, $term->term_id, false ) . '>' . esc_html( $padding . $term->name ) . '</option>';
                    $this->get_terms_hierarchical( $taxonomy, $selected_term_id, $term->term_id, $depth + 1 );
                }
            }
        }
    }
}


// --- INCLUSIONS ---

// Note: Ensure these file paths are correct relative to easyservices.php
$easyservices_includes = [
    'inc/class-easyservices-cpt.php',
    'inc/class-easyservices-shortcodes.php',
    'inc/class-easyservices-filter-widget.php',
    'inc/class-easyservices-gamajo-template-loader.php',
    'inc/class-easyservices-template-loader.php',
];

foreach ( $easyservices_includes as $easyservices_file ) {
    if ( file_exists( EASYSERVICES_PATH . $easyservices_file ) ) {
        require_once EASYSERVICES_PATH . $easyservices_file;
    }
}

// Instantiate and register main plugin hooks
if ( class_exists( 'EasyServices' ) ) {
    $GLOBALS['easyServices'] = new EasyServices();

    // Register CPT class actions (which includes metaboxes and admin styles)
    if ( class_exists( 'EasyServicesCpt' ) ) {
        $easyServicesCpt = new EasyServicesCpt();
        $easyServicesCpt->register();
    }

    // Initialize Template Loader globally
    if ( class_exists( 'EasyServices_Template_Loader' ) ) {
        $easyServices_Template = new EasyServices_Template_Loader();
        $easyServices_Template->register(); // Register the template_include filter
    }

    // Initialize Shortcodes class
    if ( class_exists( 'EasyServices_Shortcodes' ) ) {
        $easyServices_Shortcodes = new EasyServices_Shortcodes();
        $easyServices_Shortcodes->register();
    }
}