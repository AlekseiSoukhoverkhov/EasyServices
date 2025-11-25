<?php
/**
 * EasyServices Shortcodes Class
 *
 * Provides shortcode-based filter functionality for Services.
 * Shortcode: [easyservices_filter]
 *
 * @package EasyServices
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'EasyServices_Shortcodes' ) ) {

    class EasyServices_Shortcodes {

        public function register() {
            add_action( 'init', [ $this, 'register_shortcode' ] );
        }

        public function register_shortcode() {
            add_shortcode( 'easyservices_filter', [ $this, 'filter_shortcode' ] );
        }

        public function filter_shortcode( $atts ) {

            // Enqueue main styles
            wp_enqueue_style( 'easyservices-style' );

            // Attributes
            $atts = shortcode_atts(
                [
                    'location' => '1',
                    'type'     => '1',
                    'offer'    => '1',
                    'price'    => '1',
                    'expert'   => '1',
                ],
                $atts,
                'easyservices_filter'
            );

            ob_start();

            global $easyServices_Template, $easyServices;

            if ( ! isset( $easyServices ) && class_exists( 'EasyServices' ) ) {
                $easyServices = new EasyServices();
            }

            // --- 1. PROCESS POST DATA ---

            // Initialize variables
            $selected_location       = '';
            $selected_services_types = '';
            $selected_price          = '';
            $selected_type           = '';
            $selected_expert         = '';

            $args = array(
                'post_type'      => 'easyl_services',
                'posts_per_page' => -1,
            );

            $meta_query_args = array( 'relation' => 'AND' );
            $tax_query_args  = array( 'relation' => 'AND' );

            if ( isset( $_POST['easyservices_filter_submit'] ) ) {
                if ( isset( $_POST['easyservices_filter_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['easyservices_filter_nonce'] ) ), 'easyservices_filter_action' ) ) {

                    $selected_location       = isset( $_POST['f_location'] ) ? intval( wp_unslash( $_POST['f_location'] ) ) : '';
                    $selected_services_types = isset( $_POST['f_services-types'] ) ? intval( wp_unslash( $_POST['f_services-types'] ) ) : '';
                    $selected_price          = isset( $_POST['easyl_price'] ) ? sanitize_text_field( wp_unslash( $_POST['easyl_price'] ) ) : '';
                    $selected_type           = isset( $_POST['easyl_type'] ) ? sanitize_text_field( wp_unslash( $_POST['easyl_type'] ) ) : '';
                    $selected_expert         = isset( $_POST['easyl_expert'] ) ? intval( wp_unslash( $_POST['easyl_expert'] ) ) : '';

                    if ( ! empty( $selected_type ) ) {
                        $meta_query_args[] = array( 'key' => 'easyl_type', 'value' => $selected_type, 'compare' => '=' );
                    }
                    if ( ! empty( $selected_price ) ) {
                        $numeric_price = preg_replace( '/[^\d]/', '', $selected_price );
                        if ( ! empty( $numeric_price ) ) {
                            $meta_query_args[] = array( 'key' => 'easyl_price', 'value' => intval( $numeric_price ), 'type' => 'NUMERIC', 'compare' => '<=' );
                        }
                    }
                    if ( ! empty( $selected_expert ) ) {
                        $meta_query_args[] = array( 'key' => 'easyl_expert', 'value' => $selected_expert, 'type' => 'NUMERIC', 'compare' => '=' );
                    }

                    if ( ! empty( $selected_location ) ) {
                        $tax_query_args[] = array( 'taxonomy' => 'easyl_location', 'field' => 'term_id', 'terms' => $selected_location );
                    }
                    if ( ! empty( $selected_services_types ) ) {
                        $tax_query_args[] = array( 'taxonomy' => 'easyl_services-types', 'field' => 'term_id', 'terms' => $selected_services_types );
                    }
                }
            }

            // Apply queries
            if ( count( $meta_query_args ) > 1 ) {
                // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering relies on meta queries.
                $args['meta_query'] = $meta_query_args;
            }
            if ( count( $tax_query_args ) > 1 ) {
                // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering relies on tax queries.
                $args['tax_query'] = $tax_query_args;
            }


            // --- 2. RENDER FILTER FORM ---

            global $wp;
            $current_url = home_url( add_query_arg( array(), $wp->request ) );
            ?>

            <div class="wrapper filter_form">
                <form method="post" action="<?php echo esc_url( $current_url ); ?>">

                    <?php wp_nonce_field( 'easyservices_filter_action', 'easyservices_filter_nonce' ); ?>

                    <?php if ( '1' === $atts['location'] ) : ?>
                        <select name="f_location">
                            <option value=""><?php echo esc_html__( 'Select Location', 'easyservices' ); ?></option>
                            <?php
                            if ( isset( $easyServices ) && method_exists( $easyServices, 'get_terms_hierarchical' ) ) {
                                $easyServices->get_terms_hierarchical( 'easyl_location', $selected_location );
                            }
                            ?>
                        </select>
                    <?php endif; ?>

                    <?php if ( '1' === $atts['type'] ) : ?>
                        <select name="f_services-types">
                            <option value=""><?php echo esc_html__( 'Select Services Type', 'easyservices' ); ?></option>
                            <?php
                            if ( isset( $easyServices ) && method_exists( $easyServices, 'get_terms_hierarchical' ) ) {
                                $easyServices->get_terms_hierarchical( 'easyl_services-types', $selected_services_types );
                            }
                            ?>
                        </select>
                    <?php endif; ?>

                    <?php if ( '1' === $atts['price'] ) : ?>
                        <input type="text" name="easyl_price" placeholder="<?php echo esc_attr__( 'Max Price', 'easyservices' ); ?>" value="<?php echo esc_attr( $selected_price ); ?>">
                    <?php endif; ?>

                    <?php if ( '1' === $atts['offer'] ) : ?>
                        <select name="easyl_type">
                            <option value=""><?php echo esc_html__( 'Select Type', 'easyservices' ); ?></option>
                            <option value="On Line" <?php selected( $selected_type, 'On Line' ); ?>><?php echo esc_html__( 'On Line', 'easyservices' ); ?></option>
                            <option value="Off Line" <?php selected( $selected_type, 'Off Line' ); ?>><?php echo esc_html__( 'Off Line', 'easyservices' ); ?></option>
                            <option value="Not Available" <?php selected( $selected_type, 'Not Available' ); ?>><?php echo esc_html__( 'Not Available', 'easyservices' ); ?></option>
                        </select>
                    <?php endif; ?>

                    <?php if ( '1' === $atts['expert'] ) : ?>
                        <select name="easyl_expert">
                            <option value=""><?php echo esc_html__( 'Select Expert', 'easyservices' ); ?></option>
                            <?php
                            $experts = get_posts( array(
                                'post_type'   => 'easyl_experts',
                                'numberposts' => -1,
                                'post_status' => 'publish',
                            ) );

                            if ( ! empty( $experts ) ) {
                                foreach ( $experts as $expert ) {
                                    echo '<option value="' . esc_attr( $expert->ID ) . '"' . selected( $selected_expert, (int) $expert->ID, false ) . '>' . esc_html( $expert->post_title ) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    <?php endif; ?>

                    <input type="submit" name="easyservices_filter_submit" value="<?php echo esc_attr__( 'Filter', 'easyservices' ); ?>">
                </form>
            </div>

            <?php
            // --- 3. RENDER RESULTS (SERVICE CARDS) ---

            $services = new WP_Query( $args );
            ?>

            <div class="wrapper archive_services easyservices-list-embed">
                <?php
                if ( $services->have_posts() ) :
                    while ( $services->have_posts() ) :
                        $services->the_post();

                        if ( isset( $easyServices_Template ) ) {
                            $easyServices_Template->get_template_part( 'parts/content' );
                        }
                    endwhile;

                    wp_reset_postdata();

                else :
                    ?>
                    <p><?php esc_html_e( 'No services found based on your filter criteria.', 'easyservices' ); ?></p>
                <?php
                endif;
                ?>
            </div>
            <?php

            return ob_get_clean();
        }
    }
}