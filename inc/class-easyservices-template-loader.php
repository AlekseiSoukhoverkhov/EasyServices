<?php

if ( ! class_exists( 'easyservices_Template_loader' ) ) {

    class easyservices_Template_loader extends Gamajo_Template_Loader {

        /**
         * Filter prefix for Gamajo loader
         */
        protected $filter_prefix = 'easyservices';

        /**
         * Theme folder to look for templates
         */
        protected $theme_template_directory = 'easyservices';

        /**
         * Plugin directory
         */
        protected $plugin_directory = EASYSERVICES_PATH;

        /**
         * Plugin template folder
         */
        protected $plugin_template_directory = 'templates';

        /**
         * Register filters
         */
        public function register() {
            add_filter( 'template_include', [ $this, 'load_templates' ] );
        }

        /**
         * Load CPT templates
         */
        public function load_templates( $template ) {

            // Archive Services
            if ( is_post_type_archive( 'services' ) ) {
                $theme_files = [ 'archive-services.php', 'easyservices/archive-services.php' ];
                $found = $this->locate_template( $theme_files, false );
                if ( $found ) {
                    return $found;
                } else {
                    return trailingslashit( $this->plugin_directory ) . $this->plugin_template_directory . '/archive-services.php';
                }
            }

            // Archive Experts
            if ( is_post_type_archive( 'experts' ) ) {
                $theme_files = [ 'archive-experts.php', 'easyservices/archive-experts.php' ];
                $found = $this->locate_template( $theme_files, false );
                if ( $found ) {
                    return $found;
                } else {
                    return trailingslashit( $this->plugin_directory ) . $this->plugin_template_directory . '/archive-experts.php';
                }
            }

            // Single Service
            if ( is_singular( 'services' ) ) {
                $theme_files = [ 'single-service.php', 'easyservices/single-service.php' ];
                $found = $this->locate_template( $theme_files, false );
                if ( $found ) {
                    return $found;
                } else {
                    return trailingslashit( $this->plugin_directory ) . $this->plugin_template_directory . '/single-services.php';
                }
            }

            // Single Expert
            if ( is_singular( 'experts' ) ) {
                $theme_files = [ 'single-expert.php', 'easyservices/single-expert.php' ];
                $found = $this->locate_template( $theme_files, false );
                if ( $found ) {
                    return $found;
                } else {
                    return trailingslashit( $this->plugin_directory ) . $this->plugin_template_directory . '/single-experts.php';
                }
            }

            return $template;
        }
    }
}

// Initialize template loader
if ( class_exists( 'easyservices_Template_loader' ) ) {
    $easyServices_Template = new easyservices_Template_loader();
    $easyServices_Template->register();
}
