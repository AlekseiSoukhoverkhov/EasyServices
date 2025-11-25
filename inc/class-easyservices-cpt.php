<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if ( ! class_exists( 'EasyServicesCpt' ) ) {

    class EasyServicesCpt {

        /**
         * Register hooks
         */
        public function register() {
            // Register CPTs
            add_action( 'init', [ $this, 'custom_post_type' ] );

            // Register taxonomies
            add_action( 'init', [ $this, 'register_taxonomies' ] );

            // Metaboxes
            add_action( 'add_meta_boxes', [ $this, 'add_meta_box_services' ] );

            // Save post meta
            add_action( 'save_post', [ $this, 'save_metabox' ] );

            // Enqueue admin scripts
            add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin' ] );
        }

        /**
         * Register Custom Post Types (easyl_services, easyl_experts)
         */
        public function custom_post_type() {
            // Services CPT
            register_post_type( 'easyl_services', [
                'label'        => esc_html__( 'Services', 'easyservices' ),
                'public'       => true,
                'show_in_menu' => true,
                'menu_position'=> 5,
                'menu_icon'    => 'dashicons-hammer',
                'has_archive'  => true,
                'rewrite'      => [ 'slug' => 'services' ],
                'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
                'labels'       => [
                    'name'          => esc_html__( 'Services', 'easyservices' ),
                    'singular_name' => esc_html__( 'Service', 'easyservices' ),
                    'add_new_item'  => esc_html__( 'Add New Service', 'easyservices' ),
                    'edit_item'     => esc_html__( 'Edit Service', 'easyservices' ),
                    'all_items'     => esc_html__( 'All Services', 'easyservices' ),
                ],
            ] );

            // Experts CPT
            register_post_type( 'easyl_experts', [
                'label'        => esc_html__( 'Experts', 'easyservices' ),
                'public'       => true,
                'show_in_menu' => true,
                'menu_position'=> 6,
                'menu_icon'    => 'dashicons-groups',
                'has_archive'  => true,
                'rewrite'      => [ 'slug' => 'experts' ],
                'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
                'labels'       => [
                    'name'          => esc_html__( 'Experts', 'easyservices' ),
                    'singular_name' => esc_html__( 'Expert', 'easyservices' ),
                    'add_new_item'  => esc_html__( 'Add New Expert', 'easyservices' ),
                    'edit_item'     => esc_html__( 'Edit Expert', 'easyservices' ),
                    'all_items'     => esc_html__( 'All Experts', 'easyservices' ),
                ],
            ] );
        }

        /**
         * Register Taxonomies
         */
        public function register_taxonomies() {

            // Location Taxonomy (Slug: easyl_location)
            register_taxonomy( 'easyl_location', 'easyl_services', [
                'label'             => esc_html__( 'Locations', 'easyservices' ),
                'hierarchical'      => true,
                'public'            => true,
                'show_admin_column' => true,
                'show_in_rest'      => true,
                'rewrite'           => [ 'slug' => 'location' ],
                'labels'            => [
                    'name'          => esc_html__( 'Locations', 'easyservices' ),
                    'singular_name' => esc_html__( 'Location', 'easyservices' ),
                    'menu_name'     => esc_html__( 'Locations', 'easyservices' ),
                ],
            ] );

            // Services Type Taxonomy (Slug: easyl_services-types)
            register_taxonomy( 'easyl_services-types', 'easyl_services', [
                'label'             => esc_html__( 'Service Types', 'easyservices' ),
                'hierarchical'      => true,
                'public'            => true,
                'show_admin_column' => true,
                'show_in_rest'      => true,
                'rewrite'           => [ 'slug' => 'service-type' ],
                'labels'            => [
                    'name'          => esc_html__( 'Service Types', 'easyservices' ),
                    'singular_name' => esc_html__( 'Service Type', 'easyservices' ),
                    'menu_name'     => esc_html__( 'Service Types', 'easyservices' ),
                ],
            ] );
        }

        /**
         * Adds the Services metabox.
         */
        public function add_meta_box_services() {
            add_meta_box(
                'easyservices_meta_box',
                esc_html__( 'Service Details', 'easyservices' ),
                [ $this, 'display_metabox_services' ],
                'easyl_services',
                'normal',
                'high'
            );
        }

        /**
         * Displays the Services metabox fields.
         */
        public function display_metabox_services( $post ) {
            // Nonce for security
            wp_nonce_field( basename( __FILE__ ), 'easyservices_nonce' );

            // Fetch current meta values (using new, correct meta keys)
            $current_price  = get_post_meta( $post->ID, 'easyl_price', true );
            $current_period = get_post_meta( $post->ID, 'easyl_period', true );
            $current_type   = get_post_meta( $post->ID, 'easyl_type', true );
            $current_expert = get_post_meta( $post->ID, 'easyl_expert', true );

            // Price Field
            ?>
            <p>
                <label for="easyl_price"><?php esc_html_e( 'Price (Max limit for filter)', 'easyservices' ); ?>:</label>
                <input type="number" id="easyl_price" name="easyl_price" value="<?php echo esc_attr( $current_price ); ?>" min="0" />
            </p>

            <p>
                <label for="easyl_period"><?php esc_html_e( 'Period/Offer', 'easyservices' ); ?>:</label>
                <input type="text" id="easyl_period" name="easyl_period" value="<?php echo esc_attr( $current_period ); ?>" />
            </p>

            <p>
                <label for="easyl_type"><?php esc_html_e( 'Type', 'easyservices' ); ?>:</label>
                <select id="easyl_type" name="easyl_type">
                    <option value="On Line" <?php selected( $current_type, 'On Line' ); ?>><?php echo esc_html__( 'On Line', 'easyservices' ); ?></option>
                    <option value="Off Line" <?php selected( $current_type, 'Off Line' ); ?>><?php echo esc_html__( 'Off Line', 'easyservices' ); ?></option>
                    <option value="Not Available" <?php selected( $current_type, 'Not Available' ); ?>><?php esc_html__( 'Not Available', 'easyservices' ); ?></option>
                </select>
            </p>

            <p>
                <label for="easyl_expert"><?php esc_html_e( 'Expert', 'easyservices' ); ?>:</label>
                <?php
                $experts = get_posts( [
                    'post_type' => 'easyl_experts',
                    'numberposts' => -1,
                    'post_status' => 'publish',
                ] );
                ?>
                <select id="easyl_expert" name="easyl_expert">
                    <option value="0"><?php esc_html_e( 'Select Expert', 'easyservices' ); ?></option>
                    <?php
                    if ( ! empty( $experts ) ) {
                        foreach ( $experts as $expert ) {
                            echo '<option value="' . esc_attr( $expert->ID ) . '"' . selected( $current_expert, (int) $expert->ID, false ) . '>' . esc_html( $expert->post_title ) . '</option>';
                        }
                    }
                    ?>
                </select>
            </p>
            <?php
        }

        /**
         * Saves the Services metabox data.
         */
        public function save_metabox( $post_id ) {
            // Check nonce and capabilities
            // FIX: Sanitize and unslash nonce before verification to satisfy security checks.
            if ( ! isset( $_POST['easyservices_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['easyservices_nonce'] ) ), basename( __FILE__ ) ) ) {
                return $post_id;
            }

            if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
                return $post_id;
            }
            if ( ! current_user_can( 'edit_post', $post_id ) ) {
                return $post_id;
            }

            // Only save for 'easyl_services' post type
            if ( isset( $_POST['post_type'] ) && 'easyl_services' === $_POST['post_type'] ) {

                // Price - integer value. Use absint for guaranteed positive integer.
                $price_value = isset( $_POST['easyl_price'] ) ? absint( $_POST['easyl_price'] ) : '';
                update_post_meta( $post_id, 'easyl_price', $price_value );

                // Period - text field. Sanitize with sanitize_text_field.
                $period_value = isset( $_POST['easyl_period'] ) ? sanitize_text_field( wp_unslash( $_POST['easyl_period'] ) ) : '';
                update_post_meta( $post_id, 'easyl_period', $period_value );

                // Type - text field (select). Sanitize.
                $type_value = isset( $_POST['easyl_type'] ) ? sanitize_text_field( wp_unslash( $_POST['easyl_type'] ) ) : '';
                update_post_meta( $post_id, 'easyl_type', $type_value );

                // Expert - integer value (ID). Use absint for guaranteed positive integer.
                $expert_value = isset( $_POST['easyl_expert'] ) ? absint( $_POST['easyl_expert'] ) : '';
                update_post_meta( $post_id, 'easyl_expert', $expert_value );
            }
        }

        /**
         * Enqueue admin styles and scripts
         *
         * @param string $hook The current admin page.
         */
        public function enqueue_admin( $hook ) {
            // Placeholder for admin scripts
        }
    }
}