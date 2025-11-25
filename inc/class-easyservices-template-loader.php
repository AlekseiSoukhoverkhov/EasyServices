<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * EasyServices Template Loader.
 *
 * Extends the renamed Gamajo_Template_Loader to provide custom template loading logic
 * for the 'services' and 'experts' custom post types and archives.
 *
 * @package EasyServices
 */

if ( ! class_exists( 'EasyServices_Template_Loader' ) ) {

    class EasyServices_Template_Loader extends EasyServices_Gamajo_Template_Loader {

        /**
         * Filter prefix for Gamajo loader
         *
         * @var string
         */
        protected $filter_prefix = 'easyservices';

        /**
         * Theme folder to look for templates
         *
         * @var string
         */
        protected $theme_template_directory = 'easyservices';

        /**
         * Plugin directory
         *
         * @var string
         */
        protected $plugin_directory = EASYSERVICES_PATH;

        /**
         * Plugin template folder
         *
         * @var string
         */
        protected $plugin_template_directory = 'templates';

        /**
         * Register filters
         *
         * @return void
         */
        public function register() {
            add_filter( 'template_include', [ $this, 'load_templates' ] );
        }

        /**
         * Load CPT templates
         *
         * @param string $template The path of the template file to include.
         * @return string
         */
        public function load_templates( $template ) {

            // Archive Services
            if ( is_post_type_archive( 'easyl_services' ) ) {
                $theme_files = [ 'archive-services.php', 'easyservices/archive-services.php' ];
                $found = $this->locate_template( $theme_files, false );
                if ( $found ) {
                    return $found;
                } else {
                    return trailingslashit( $this->plugin_directory ) . $this->plugin_template_directory . '/archive-services.php';
                }
            }

            // Archive Experts
            if ( is_post_type_archive( 'easyl_experts' ) ) {
                $theme_files = [ 'archive-experts.php', 'easyservices/archive-experts.php' ];
                $found = $this->locate_template( $theme_files, false );
                if ( $found ) {
                    return $found;
                } else {
                    return trailingslashit( $this->plugin_directory ) . $this->plugin_template_directory . '/archive-experts.php';
                }
            }

            // Single Service
            if ( is_singular( 'easyl_services' ) ) {
                $theme_files = [ 'single-service.php', 'easyservices/single-service.php' ];
                $found = $this->locate_template( $theme_files, false );
                if ( $found ) {
                    return $found;
                } else {
                    return trailingslashit( $this->plugin_directory ) . $this->plugin_template_directory . '/single-service.php';
                }
            }

            // Single Expert
            if ( is_singular( 'easyl_experts' ) ) {
                $theme_files = [ 'single-expert.php', 'easyservices/single-expert.php' ];
                $found = $this->locate_template( $theme_files, false );
                if ( $found ) {
                    return $found;
                } else {
                    return trailingslashit( $this->plugin_directory ) . $this->plugin_template_directory . '/single-expert.php';
                }
            }

            return $template;
        }
    }
}

// Initialize template loader
if ( class_exists( 'EasyServices_Template_Loader' ) ) {
    $easyServices_Template = new EasyServices_Template_Loader();
    $easyServices_Template->register();
}