<?php
/**
 * EasyServices Filter Widget
 *
 * This file contains the class for the EasyServices filter widget.
 *
 * @package     EasyServices
 * @subpackage  Widgets
 * @since       1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

if ( ! class_exists( 'EasyServices_Filter_Widget' ) ) :

    /**
     * EasyServices Filter Widget Class.
     *
     * @since 1.0
     */
    class EasyServices_Filter_Widget extends WP_Widget {

        /**
         * Widget constructor.
         *
         * @since 1.0
         */
        public function __construct() {
            parent::__construct(
                'easyservices_filter_widget',
                esc_html__( 'EasyServices Filter', 'easyservices' ),
                array( 'description' => esc_html__( 'Displays a filter for Services with results below.', 'easyservices' ) )
            );
        }

        /**
         * Widget Front-end Display.
         *
         * @since 1.0
         * @param array $args     Widget arguments (before_widget, after_widget, etc.).
         * @param array $instance Saved widget settings.
         */
        public function widget( $args, $instance ) {

            echo isset( $args['before_widget'] ) ? wp_kses_post( $args['before_widget'] ) : '';

            // Title
            $title = ! empty( $instance['title'] ) ? apply_filters( 'widget_title', $instance['title'] ) : '';
            if ( $title ) {
                echo ( isset( $args['before_title'] ) ? wp_kses_post( $args['before_title'] ) : '' )
                    . esc_html( $title )
                    . ( isset( $args['after_title'] ) ? wp_kses_post( $args['after_title'] ) : '' );
            }

            // Check if form was submitted
            $form_submitted = isset( $_POST['easyservices_filter_submit'] );

            // --- SECURITY FIX: NONCE VERIFICATION ---
            $nonce_passed = false;
            if ( $form_submitted ) {
                $nonce_field = isset( $_POST['_easyservices_filter_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_easyservices_filter_nonce'] ) ) : '';
                if ( $nonce_field && wp_verify_nonce( $nonce_field, 'easyservices_filter_action' ) ) {
                    $nonce_passed = true;
                }
            }

            // Which fields are enabled in widget settings
            $show_location       = ! empty( $instance['show_location'] );
            $show_services_types = ! empty( $instance['show_services_types'] );
            $show_price          = ! empty( $instance['show_price'] );
            $show_type           = ! empty( $instance['show_type'] );
            $show_expert         = ! empty( $instance['show_expert'] );

            // Read sanitized values from POST only if form was submitted and nonce passed
            if ( $nonce_passed ) {
                // All $_POST variables are now sanitized here, resolving warnings 70-74, 204.
                $selected_location       = isset( $_POST['easyservices_location'] ) ? intval( wp_unslash( $_POST['easyservices_location'] ) ) : '';
                $selected_services_types = isset( $_POST['easyservices_services-types'] ) ? intval( wp_unslash( $_POST['easyservices_services-types'] ) ) : '';
                $selected_price          = isset( $_POST['easyservices_price'] ) ? sanitize_text_field( wp_unslash( $_POST['easyservices_price'] ) ) : '';
                $selected_type           = isset( $_POST['easyservices_type'] ) ? sanitize_text_field( wp_unslash( $_POST['easyservices_type'] ) ) : '';
                $selected_expert         = isset( $_POST['easyservices_expert'] ) ? intval( wp_unslash( $_POST['easyservices_expert'] ) ) : '';
            } else {
                // If not submitted or nonce failed, fields are empty
                $selected_location       = '';
                $selected_services_types = '';
                $selected_price          = '';
                $selected_type           = '';
                $selected_expert         = '';
            }


            // Render form (POST, same field names as in archive)
            ?>
            <form method="post" class="easyservices-filter-widget-form" action="">
                <?php
                // --- SECURITY FIX: NONCE FIELD ADDED TO FORM ---
                wp_nonce_field( 'easyservices_filter_action', '_easyservices_filter_nonce' );
                ?>
                <?php if ( $show_location ) : ?>
                    <p>
                        <label for="<?php echo esc_attr( $this->get_field_id( 'easyservices_location' ) ); ?>">
                            <?php echo esc_html__( 'Location', 'easyservices' ); ?>
                        </label><br>
                        <select id="<?php echo esc_attr( $this->get_field_id( 'easyservices_location' ) ); ?>" name="easyservices_location">
                            <option value=""><?php echo esc_html__( 'Select Location', 'easyservices' ); ?></option>
                            <?php
                            if ( class_exists( 'EasyServices' ) ) {
                                $es = new EasyServices();
                                if ( method_exists( $es, 'get_terms_hierarchical' ) ) {
                                    $es->get_terms_hierarchical( 'location', $selected_location );
                                }
                            } else {
                                $terms = get_terms( array( 'taxonomy' => 'location', 'hide_empty' => false, 'parent' => 0 ) );
                                if ( $terms && ! is_wp_error( $terms ) ) {
                                    foreach ( $terms as $term ) {
                                        // Use selected() with false to return the string
                                        echo '<option value="' . esc_attr( $term->term_id ) . '"' . selected( $selected_location, (int) $term->term_id, false ) . '>' . esc_html( $term->name ) . '</option>';
                                        $children = get_terms( array( 'taxonomy' => 'location', 'hide_empty' => false, 'parent' => $term->term_id ) );
                                        if ( $children && ! is_wp_error( $children ) ) {
                                            foreach ( $children as $child ) {
                                                // Use selected() with false to return the string
                                                echo '<option value="' . esc_attr( $child->term_id ) . '"' . selected( $selected_location, (int) $child->term_id, false ) . '>-- ' . esc_html( $child->name ) . '</option>';
                                            }
                                        }
                                    }
                                }
                            }
                            ?>
                        </select>
                    </p>
                <?php endif; ?>

                <?php if ( $show_services_types ) : ?>
                    <p>
                        <label for="<?php echo esc_attr( $this->get_field_id( 'easyservices_services-types' ) ); ?>">
                            <?php echo esc_html__( 'Service Type', 'easyservices' ); ?>
                        </label><br>
                        <select id="<?php echo esc_attr( $this->get_field_id( 'easyservices_services-types' ) ); ?>" name="easyservices_services-types">
                            <option value=""><?php echo esc_html__( 'Select Services Type', 'easyservices' ); ?></option>
                            <?php
                            if ( class_exists( 'EasyServices' ) ) {
                                $es = new EasyServices();
                                if ( method_exists( $es, 'get_terms_hierarchical' ) ) {
                                    $es->get_terms_hierarchical( 'services-types', $selected_services_types );
                                }
                            } else {
                                $terms = get_terms( array( 'taxonomy' => 'services-types', 'hide_empty' => false, 'parent' => 0 ) );
                                if ( $terms && ! is_wp_error( $terms ) ) {
                                    foreach ( $terms as $term ) {
                                        // Use selected() with false to return the string
                                        echo '<option value="' . esc_attr( $term->term_id ) . '"' . selected( $selected_services_types, (int) $term->term_id, false ) . '>' . esc_html( $term->name ) . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                    </p>
                <?php endif; ?>

                <?php if ( $show_price ) : ?>
                    <p>
                        <label for="<?php echo esc_attr( $this->get_field_id( 'easyservices_price' ) ); ?>">
                            <?php echo esc_html__( 'Max Price', 'easyservices' ); ?>
                        </label><br>
                        <input id="<?php echo esc_attr( $this->get_field_id( 'easyservices_price' ) ); ?>" type="number" name="easyservices_price" value="<?php echo esc_attr( $selected_price ); ?>">
                    </p>
                <?php endif; ?>

                <?php if ( $show_type ) : ?>
                    <p>
                        <label for="<?php echo esc_attr( $this->get_field_id( 'easyservices_type' ) ); ?>">
                            <?php echo esc_html__( 'Type', 'easyservices' ); ?>
                        </label><br>
                        <select id="<?php echo esc_attr( $this->get_field_id( 'easyservices_type' ) ); ?>" name="easyservices_type">
                            <option value=""><?php echo esc_html__( 'Select Type', 'easyservices' ); ?></option>
                            <option value="On Line" <?php selected( $selected_type, 'On Line' ); ?>><?php echo esc_html__( 'On Line', 'easyservices' ); ?></option>
                            <option value="Off Line" <?php selected( $selected_type, 'Off Line' ); ?>><?php echo esc_html__( 'Off Line', 'easyservices' ); ?></option>
                            <option value="Not Available" <?php selected( $selected_type, 'Not Available' ); ?>><?php echo esc_html__( 'Not Available', 'easyservices' ); ?></option>
                        </select>
                    </p>
                <?php endif; ?>

                <?php if ( $show_expert ) : ?>
                    <p>
                        <label for="<?php echo esc_attr( $this->get_field_id( 'easyservices_expert' ) ); ?>">
                            <?php echo esc_html__( 'Expert', 'easyservices' ); ?>
                        </label><br>
                        <select id="<?php echo esc_attr( $this->get_field_id( 'easyservices_expert' ) ); ?>" name="easyservices_expert">
                            <option value=""><?php echo esc_html__( 'Select Expert', 'easyservices' ); ?></option>
                            <?php
                            $experts = get_posts(
                                array(
                                    'post_type'      => 'experts',
                                    'posts_per_page' => -1,
                                    'post_status'    => 'publish',
                                    'orderby'        => 'title',
                                    'order'          => 'ASC',
                                )
                            );
                            if ( $experts ) {
                                foreach ( $experts as $expert ) {
                                    // Use selected() with false to return the string
                                    echo '<option value="' . esc_attr( $expert->ID ) . '"' . selected( $selected_expert, (int) $expert->ID, false ) . '>' . esc_html( $expert->post_title ) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </p>
                <?php endif; ?>

                <p><br>
                    <input type="submit" name="easyservices_filter_submit" value="<?php echo esc_attr__( 'Filter', 'easyservices' ); ?>">
                </p>
            </form>
            <?php

            // If form was submitted and nonce passed, build the query
            if ( $form_submitted && $nonce_passed ) {

                $query_args = array(
                    'post_type'      => 'services',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish',
                    'meta_query'     => array( 'relation' => 'AND' ),
                    'tax_query'      => array( 'relation' => 'AND' ),
                );

                if ( ! empty( $selected_type ) ) {
                    $query_args['meta_query'][] = array(
                        'key'     => 'easyservices_type',
                        'value'   => $selected_type,
                        'compare' => '=',
                    );
                }

                if ( $selected_price !== '' ) {
                    // Sanitize numeric price value
                    $numeric_price = preg_replace( '/[^\d]/', '', $selected_price );
                    if ( $numeric_price !== '' ) {
                        $query_args['meta_query'][] = array(
                            'key'     => 'easyservices_price',
                            'value'   => intval( $numeric_price ),
                            'type'    => 'NUMERIC',
                            'compare' => '<=',
                        );
                    }
                }

                if ( ! empty( $selected_expert ) ) {
                    $query_args['meta_query'][] = array(
                        'key'     => 'easyservices_expert',
                        'value'   => intval( $selected_expert ),
                        'type'    => 'NUMERIC',
                        'compare' => '=',
                    );
                }

                if ( ! empty( $selected_location ) ) {
                    $query_args['tax_query'][] = array(
                        'taxonomy' => 'location',
                        'field'    => 'term_id',
                        'terms'    => $selected_location,
                    );
                }

                if ( ! empty( $selected_services_types ) ) {
                    $query_args['tax_query'][] = array(
                        'taxonomy' => 'services-types',
                        'field'    => 'term_id',
                        'terms'    => $selected_services_types,
                    );
                }

                // WARNINGS 210, 211 (meta_query, tax_query) are unavoidable here for filtering.
                $q = new WP_Query( $query_args );

                echo '<div class="easyservices-widget-results">';
                if ( $q->have_posts() ) {
                    echo '<ul>';
                    while ( $q->have_posts() ) {
                        $q->the_post();
                        echo '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></li>';
                    }
                    echo '</ul>';
                    wp_reset_postdata();
                } else {
                    echo '<p>' . esc_html__( 'No Services found.', 'easyservices' ) . '</p>';
                }
                echo '</div>';
            }

            echo isset( $args['after_widget'] ) ? wp_kses_post( $args['after_widget'] ) : '';
        }

        /**
         * Widget Admin Form (backend).
         *
         * @since 1.0
         * @param array $instance Saved widget settings.
         */
        public function form( $instance ) {
            $title                 = isset( $instance['title'] ) ? $instance['title'] : '';
            $show_location         = ! empty( $instance['show_location'] );
            $show_services_types   = ! empty( $instance['show_services_types'] );
            $show_price            = ! empty( $instance['show_price'] );
            $show_type             = ! empty( $instance['show_type'] );
            $show_expert           = ! empty( $instance['show_expert'] );
            ?>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php echo esc_html__( 'Title:', 'easyservices' ); ?></label>
                <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
            </p>

            <p><strong><?php echo esc_html__( 'Show fields:', 'easyservices' ); ?></strong></p>

            <p>
                <label>
                    <input class="checkbox" type="checkbox" <?php checked( $show_location ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_location' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_location' ) ); ?>" />
                    <?php echo esc_html__( 'Location', 'easyservices' ); ?>
                </label>
            </p>

            <p>
                <label>
                    <input class="checkbox" type="checkbox" <?php checked( $show_services_types ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_services_types' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_services_types' ) ); ?>" />
                    <?php echo esc_html__( 'Service Types (taxonomy)', 'easyservices' ); ?>
                </label>
            </p>

            <p>
                <label>
                    <input class="checkbox" type="checkbox" <?php checked( $show_price ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_price' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_price' ) ); ?>" />
                    <?php echo esc_html__( 'Max Price', 'easyservices' ); ?>
                </label>
            </p>

            <p>
                <label>
                    <input class="checkbox" type="checkbox" <?php checked( $show_type ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_type' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_type' ) ); ?>" />
                    <?php echo esc_html__( 'Type (On Line / Off Line)', 'easyservices' ); ?>
                </label>
            </p>

            <p>
                <label>
                    <input class="checkbox" type="checkbox" <?php checked( $show_expert ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_expert' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_expert' ) ); ?>" />
                    <?php echo esc_html__( 'Expert (post)', 'easyservices' ); ?>
                </label>
            </p>
            <?php
        }

        /**
         * Sanitize widget settings when they are saved.
         *
         * @since 1.0
         * @param array $new_instance New settings.
         * @param array $old_instance Old settings.
         * @return array Sanitized settings.
         */
        public function update( $new_instance, $old_instance ) {
            // Nonce verification is NOT required here because WordPress handles this internally for widget updates.
            $instance                            = array();
            $instance['title']                   = isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
            $instance['show_location']           = ! empty( $new_instance['show_location'] );
            $instance['show_services_types'] = ! empty( $new_instance['show_services_types'] );
            $instance['show_price']              = ! empty( $new_instance['show_price'] );
            $instance['show_type']               = ! empty( $new_instance['show_type'] );
            $instance['show_expert']             = ! empty( $new_instance['show_expert'] );
            return $instance;
        }
    }

endif;

/**
 * Registers the EasyServices_Filter_Widget.
 *
 * @since 1.0
 */
function easyservices_register_filter_widget() {
    register_widget( 'EasyServices_Filter_Widget' );
}
// Hook the widget registration function to the widgets_init action.
add_action( 'widgets_init', 'easyservices_register_filter_widget' );