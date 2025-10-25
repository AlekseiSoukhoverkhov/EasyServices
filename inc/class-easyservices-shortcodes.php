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

if ( ! class_exists( 'EasyServices_Shortcodes' ) ) { // Class name convention fix: use CamelCase

    /**
     * Handles shortcode registration and rendering for EasyServices plugin.
     */
    class EasyServices_Shortcodes { // Class name convention fix

        /**
         * Registers WordPress hooks.
         *
         * @return void
         */
        public function register() {
            add_action( 'init', [ $this, 'register_shortcode' ] );
        }

        /**
         * Registers the [easyservices_filter] shortcode.
         *
         * @return void
         */
        public function register_shortcode() {
            add_shortcode( 'easyservices_filter', [ $this, 'filter_shortcode' ] );
        }

        /**
         * Renders the main filter form and service listing.
         *
         * @param array $atts Shortcode attributes.
         * @return string HTML output for the filter form and results.
         */
        public function filter_shortcode( $atts ) {
            // Default shortcode attributes.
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

            global $easyServices_Template;

            // Check and verify nonce before processing request data.
            $nonce_verified = false;
            if ( isset( $_REQUEST['easyservices_filter_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['easyservices_filter_nonce'] ) ), 'easyservices_filter_action' ) ) {
                $nonce_verified = true;
            }

            // Read and sanitize input values only if nonce is verified.
            $selected_location       = $nonce_verified && isset( $_REQUEST['easyservices_location'] ) ? intval( wp_unslash( $_REQUEST['easyservices_location'] ) ) : '';
            $selected_services_types = $nonce_verified && isset( $_REQUEST['easyservices_services-types'] ) ? intval( wp_unslash( $_REQUEST['easyservices_services-types'] ) ) : '';
            $selected_price          = $nonce_verified && isset( $_REQUEST['easyservices_price'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['easyservices_price'] ) ) : '';
            $selected_type           = $nonce_verified && isset( $_REQUEST['easyservices_type'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['easyservices_type'] ) ) : '';
            $selected_expert         = $nonce_verified && isset( $_REQUEST['easyservices_expert'] ) ? intval( wp_unslash( $_REQUEST['easyservices_expert'] ) ) : '';

            // Begin filter form output.
            echo '<div class="wrapper filter_form">';
            echo '<form method="post" action="">';

            // Add nonce for verification.
            wp_nonce_field( 'easyservices_filter_action', 'easyservices_filter_nonce' );

            /**
             * LOCATION FILTER (Taxonomy: location)
             */
            if ( $atts['location'] === '1' ) {
                $terms = get_terms(
                    [
                        'taxonomy'   => 'location',
                        'hide_empty' => false,
                        'parent'     => 0,
                    ]
                );

                echo '<select name="easyservices_location">';
                echo '<option value="">' . esc_html__( 'Select Location', 'easyservices' ) . '</option>';

                if ( $terms && ! is_wp_error( $terms ) ) {
                    foreach ( $terms as $term ) {
                        // Use selected() for cleaner code.
                        $selected_attr = selected( $selected_location, (int) $term->term_id, false );
                        echo '<option value="' . esc_attr( $term->term_id ) . '"' . esc_attr( $selected_attr ) . '>' . esc_html( $term->name ) . '</option>';

                        $children = get_terms(
                            [
                                'taxonomy'   => 'location',
                                'hide_empty' => false,
                                'parent'     => $term->term_id,
                            ]
                        );

                        if ( $children && ! is_wp_error( $children ) ) {
                            foreach ( $children as $child ) {
                                // Use selected() for cleaner code.
                                $selected_child_attr = selected( $selected_location, (int) $child->term_id, false );
                                echo '<option value="' . esc_attr( $child->term_id ) . '"' . esc_attr( $selected_child_attr ) . '>-- ' . esc_html( $child->name ) . '</option>';
                            }
                        }
                    }
                }

                echo '</select>';
            }

            /**
             * SERVICE TYPE FILTER (Taxonomy: services-types)
             */
            if ( $atts['type'] === '1' ) {
                $terms = get_terms(
                    [
                        'taxonomy'   => 'services-types',
                        'hide_empty' => false,
                        'parent'     => 0,
                    ]
                );

                echo '<select name="easyservices_services-types">';
                echo '<option value="">' . esc_html__( 'Select Service Type', 'easyservices' ) . '</option>';

                if ( $terms && ! is_wp_error( $terms ) ) {
                    foreach ( $terms as $term ) {
                        // Use selected() for cleaner code.
                        $selected_attr = selected( $selected_services_types, (int) $term->term_id, false );
                        echo '<option value="' . esc_attr( $term->term_id ) . '"' . esc_attr( $selected_attr ) . '>' . esc_html( $term->name ) . '</option>';

                        $children = get_terms(
                            [
                                'taxonomy'   => 'services-types',
                                'hide_empty' => false,
                                'parent'     => $term->term_id,
                            ]
                        );

                        if ( $children && ! is_wp_error( $children ) ) {
                            foreach ( $children as $child ) {
                                // Use selected() for cleaner code.
                                $selected_child_attr = selected( $selected_services_types, (int) $child->term_id, false );
                                echo '<option value="' . esc_attr( $child->term_id ) . '"' . esc_attr( $selected_child_attr ) . '>-- ' . esc_html( $child->name ) . '</option>';
                            }
                        }
                    }
                }

                echo '</select>';
            }

            /**
             * PRICE FILTER (Meta: easyservices_price)
             * Retains state using $selected_price.
             */
            if ( $atts['price'] === '1' ) {
                // $selected_price is already sanitized text field value from $_REQUEST.
                echo '<input type="text" name="easyservices_price" placeholder="' . esc_attr__( 'Max Price', 'easyservices' ) . '" value="' . esc_attr( $selected_price ) . '">';
            }

            /**
             * OFFER TYPE FILTER (Meta: easyservices_type)
             */
            if ( $atts['offer'] === '1' ) {
                echo '<select name="easyservices_type">';
                echo '<option value="">' . esc_html__( 'Select Type', 'easyservices' ) . '</option>';
                // Use selected() for cleaner code.
                echo '<option value="On Line"' . selected( $selected_type, 'On Line', false ) . '>' . esc_html__( 'On Line', 'easyservices' ) . '</option>';
                echo '<option value="Off Line"' . selected( $selected_type, 'Off Line', false ) . '>' . esc_html__( 'Off Line', 'easyservices' ) . '</option>';
                echo '<option value="Not Available"' . selected( $selected_type, 'Not Available', false ) . '>' . esc_html__( 'Not Available', 'easyservices' ) . '</option>';
                echo '</select>';
            }

            /**
             * EXPERT FILTER (Meta: easyservices_expert)
             */
            if ( $atts['expert'] === '1' ) {
                $experts = get_posts(
                    [
                        'post_type'      => 'experts',
                        'posts_per_page' => -1,
                        'post_status'    => 'publish',
                        'orderby'        => 'title',
                        'order'          => 'ASC',
                    ]
                );

                echo '<select name="easyservices_expert">';
                echo '<option value="">' . esc_html__( 'Select Expert', 'easyservices' ) . '</option>';

                if ( $experts ) {
                    foreach ( $experts as $exp ) {
                        // Use selected() for cleaner code.
                        $selected_attr = selected( $selected_expert, (int) $exp->ID, false );
                        echo '<option value="' . esc_attr( $exp->ID ) . '"' . esc_attr( $selected_attr ) . '>' . esc_html( $exp->post_title ) . '</option>';
                    }
                }
                echo '</select>';
            }

            // Filter submit button.
            echo '<input type="submit" name="submit" value="' . esc_attr__( 'Filter', 'easyservices' ) . '">';

            echo '</form>';
            echo '</div>'; // End .wrapper.filter_form

            // Only process query and display results if nonce was verified (i.e., form was submitted).
            if ( ! $nonce_verified ) {
                return ob_get_clean();
            }

            $args = [
                'post_type'      => 'services',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            ];

            // --- Tax Query Building ---
            $tax_query = [];
            if ( $selected_location ) {
                $tax_query[] = [
                    'taxonomy' => 'location',
                    'field'    => 'term_id',
                    'terms'    => intval( $selected_location ),
                ];
            }
            if ( $selected_services_types ) {
                $tax_query[] = [
                    'taxonomy' => 'services-types',
                    'field'    => 'term_id',
                    'terms'    => intval( $selected_services_types ),
                ];
            }
            if ( ! empty( $tax_query ) ) {
                // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
                $args['tax_query'] = array_merge( [ 'relation' => 'AND' ], $tax_query );
            }

            // --- Meta Query Building ---
            $meta_query = [];
            if ( $selected_type ) {
                $meta_query[] = [
                    'key'     => 'easyservices_type',
                    'value'   => sanitize_text_field( $selected_type ),
                    'compare' => '=',
                ];
            }
            if ( $selected_price !== '' ) {
                $numeric_price = preg_replace( '/[^\d]/', '', $selected_price );
                if ( $numeric_price !== '' ) {
                    $meta_query[] = [
                        'key'     => 'easyservices_price',
                        'value'   => intval( $numeric_price ),
                        'type'    => 'NUMERIC',
                        'compare' => '<=',
                    ];
                }
            }
            if ( $selected_expert ) {
                $meta_query[] = [
                    'key'     => 'easyservices_expert',
                    'value'   => intval( $selected_expert ),
                    'type'    => 'NUMERIC',
                    'compare' => '=',
                ];
            }
            if ( ! empty( $meta_query ) ) {
                // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
                $args['meta_query'] = array_merge( [ 'relation' => 'AND' ], $meta_query );
            }

            // Execute the query.
            $services = new WP_Query( $args );

            // FIX: Added the easyservices-list-embed class to ensure Grid styles apply from style.css.
            echo '<div class="wrapper archive_services easyservices-list-embed">';

            if ( $services->have_posts() ) {
                while ( $services->have_posts() ) {
                    $services->the_post();

                    // Use template loader if available, otherwise fall back to basic display.
                    if ( isset( $easyServices_Template ) && is_object( $easyServices_Template ) && method_exists( $easyServices_Template, 'get_template_part' ) ) {
                        $easyServices_Template->get_template_part( 'parts/content' );
                    } else {
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'services' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="service-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
                            <?php endif; ?>
                            <h2><?php the_title(); ?></h2>
                            <div class="description"><?php the_excerpt(); ?></div>
                        </article>
                        <?php
                    }
                }
                wp_reset_postdata();
            } else {
                echo '<p>' . esc_html__( 'No Services found.', 'easyservices' ) . '</p>';
            }

            echo '</div>'; // End .wrapper.archive_services.easyservices-list-embed

            return ob_get_clean();
        }
    }

    // Initialize the shortcode class.
    $easyServices_Shortcodes = new EasyServices_Shortcodes();
    $easyServices_Shortcodes->register();
}