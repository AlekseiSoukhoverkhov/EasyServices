<?php
/**
 * Plugin Name: EasyServices
 * Plugin URI: https://easylaunch.eu/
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
    define( 'EASYSERVICES_PATH', plugin_dir_path( __FILE__ ) );
}

// --- ACTIVATION / DEACTIVATION HOOKS ---

// Register activation & deactivation hooks BEFORE instantiating the class,
// ensuring the static methods are available when called by WordPress.
register_activation_hook( EASYSERVICES_PLUGIN_FILE, [ 'EasyServices', 'activation' ] );
register_deactivation_hook( EASYSERVICES_PLUGIN_FILE, [ 'EasyServices', 'deactivation' ] );


/**
 * Main EasyServices Plugin Class
 *
 * @since 1.0.0
 */
class EasyServices {

    /**
     * Class constructor.
     *
     * @since 1.0.0
     */
    public function __construct() {
        // Register actions and hooks immediately.
        $this->register();
    }

    /**
     * Register main actions and hooks.
     *
     * @return void
     */
    public function register() {
        // Assets
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_front' ] );

        // Translations - Removed maybe_load_textdomain hook, as WP.org handles translations automatically.

        // Widget registration
        add_action( 'widgets_init', [ $this, 'register_widget' ] );
    }

    /**
     * Register the EasyServices Filter Widget.
     *
     * @return void
     */
    public function register_widget() {
        if ( class_exists( 'EasyServices_Filter_Widget' ) ) {
            register_widget( 'EasyServices_Filter_Widget' );
        }
    }

    /**
     * Load translation files.
     *
     * @return void
     */
    // Removed maybe_load_textdomain() method entirely to comply with WP 4.6+ standards.
    // WordPress automatically loads translations from the /languages/plugins directory.
    // public function maybe_load_textdomain() {
    //     load_plugin_textdomain(
    //         'easyservices',
    //         false,
    //         dirname( plugin_basename( EASYSERVICES_PLUGIN_FILE ) ) . '/lang'
    //     );
    // }

    /**
     * Enqueue admin styles & scripts.
     *
     * @return void
     */
    public function enqueue_admin() {
        wp_enqueue_style(
            'easyservices_style_admin',
            plugins_url( '/assets/css/admin/style.css', EASYSERVICES_PLUGIN_FILE ),
            [],
            EASYSERVICES_VERSION
        );

        wp_enqueue_script(
            'easyservices_script_admin',
            plugins_url( '/assets/js/admin/scripts.js', EASYSERVICES_PLUGIN_FILE ),
            [ 'jquery' ],
            EASYSERVICES_VERSION,
            true
        );
    }

    /**
     * Enqueue frontend styles & scripts.
     *
     * @return void
     */
    public function enqueue_front() {
        wp_enqueue_style(
            'easyservices_style',
            plugins_url( '/assets/css/front/style.css', EASYSERVICES_PLUGIN_FILE ),
            [],
            EASYSERVICES_VERSION
        );

        wp_enqueue_script(
            'easyservices_script',
            plugins_url( '/assets/js/front/scripts.js', EASYSERVICES_PLUGIN_FILE ),
            [ 'jquery' ],
            EASYSERVICES_VERSION,
            true
        );
    }

    /**
     * Helper: Output hierarchical taxonomy terms (parent + children)
     * Used by the filter form to retain state and display options.
     *
     * @param string $tax_name The taxonomy slug.
     * @param int    $current_term The ID of the currently selected term.
     * @return void
     */
    public function get_terms_hierarchical( $tax_name, $current_term ) {
        $taxonomy_terms = get_terms( [
            'taxonomy'   => $tax_name,
            'hide_empty' => false,
            'parent'     => 0,
        ] );

        if ( ! empty( $taxonomy_terms ) && ! is_wp_error( $taxonomy_terms ) ) {
            foreach ( $taxonomy_terms as $term ) {
                $selected = selected( $current_term, (int) $term->term_id, false );

                // Security fix: Proper escaping for selected attribute output.
                echo '<option value="' . esc_attr( $term->term_id ) . '"' . ( ! empty( $selected ) ? esc_attr( $selected ) : '' ) . '>' . esc_html( $term->name ) . '</option>';

                $child_terms = get_terms( [
                    'taxonomy'   => $tax_name,
                    'hide_empty' => false,
                    'parent'     => $term->term_id,
                ] );

                if ( ! empty( $child_terms ) && ! is_wp_error( $child_terms ) ) {
                    foreach ( $child_terms as $child ) {
                        $selected_child = selected( $current_term, (int) $child->term_id, false );
                        // Security fix: Proper escaping for selected attribute output.
                        echo '<option value="' . esc_attr( $child->term_id ) . '"' . ( ! empty( $selected_child ) ? esc_attr( $selected_child ) : '' ) . '>-- ' . esc_html( $child->name ) . '</option>';
                    }
                }
            }
        }
    }

    /**
     * Activation callback: register CPT and flush rules.
     *
     * @since 1.0.0
     * @return void
     */
    public static function activation() {
        // Ensure the CPT class is available before calling its methods.
        if ( ! class_exists( 'EasyServicesCpt' ) ) {
            require_once EASYSERVICES_PATH . 'inc/class-easyservices-cpt.php';
        }

        if ( class_exists( 'EasyServicesCpt' ) ) {
            $cpt = new EasyServicesCpt();
            $cpt->custom_post_type();
            $cpt->register_taxonomies();
        }
        flush_rewrite_rules();
        // Store plugin version on activation.
        update_option( 'easyservices_version', EASYSERVICES_VERSION );
    }

    /**
     * Deactivation callback: flush rewrite rules.
     *
     * @since 1.0.0
     * @return void
     */
    public static function deactivation() {
        flush_rewrite_rules();
    }
}


// --- COMPONENT INCLUSION & INITIALIZATION ---

/**
 * Include required files and instantiate classes.
 */
$includes = [
    'inc/class-easyservices-cpt.php',
    'inc/class-easyservices-shortcodes.php',
    'inc/class-easyservices-filter-widget.php',
    'inc/class-gamajo-template-loader.php', // Check for this external dependency
    'inc/class-easyservices-template-loader.php',
];

foreach ( $includes as $file ) {
    if ( file_exists( EASYSERVICES_PATH . $file ) ) {
        require_once EASYSERVICES_PATH . $file;
    }
}

// Instantiate and register main plugin hooks
if ( class_exists( 'EasyServices' ) ) {
    $GLOBALS['easyServices'] = new EasyServices(); // Make the main class helper globally accessible.

    // Register CPT class actions immediately after main class (if CPT class is loaded)
    if ( class_exists( 'EasyServicesCpt' ) ) {
        $easyServicesCpt = new EasyServicesCpt();
        $easyServicesCpt->register();
    }

    // Initialize Template Loader globally
    if ( class_exists( 'EasyServices_Template_Loader' ) ) {
        // FIX: The class uses a standard constructor (new Class()), not a static get_instance() method.
        $GLOBALS['easyServices_Template'] = new EasyServices_Template_Loader();
    }
}