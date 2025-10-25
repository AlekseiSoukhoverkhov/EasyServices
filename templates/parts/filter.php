<?php
/**
 * Template part for displaying the Services filter form.
 *
 * This template is loaded by archive-services.php.
 * It expects variables like $selected_location, $selected_price, etc.
 * to be defined in the global scope by the parent template.
 *
 * @package     EasyServices
 * @subpackage  Templates
 * @since       1.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if accessed directly.

// --- CRITICAL FIX: Explicitly declare global variables ---
// These variables are set and sanitized in archive-services.php and must
// be explicitly declared global here to be used for retaining form state.
global $selected_location, $selected_services_types, $selected_price, $selected_type, $selected_expert;


// Ensure the EasyServices helper class is available
$easyServices = null;
if ( class_exists( 'EasyServices' ) ) {
    $easyServices = new EasyServices();
}
?>

<div class="wrapper filter_form">
    <form method="post" action="<?php echo esc_url( get_post_type_archive_link( 'services' ) ); ?>">

        <?php
        /**
         * SECURITY FIX: Added Nonce field.
         * This is required for verifying the request in archive-services.php
         * and protecting against CSRF attacks.
         */
        wp_nonce_field( 'easyservices_filter_action', 'easyservices_filter_nonce' );
        ?>

        <select name="easyservices_location">
            <option value=""><?php echo esc_html__( 'Select Location', 'easyservices' ); ?></option>
            <?php
            // Use plugin helper for hierarchical output if available; otherwise, use standard get_terms
            if ( isset( $easyServices ) && method_exists( $easyServices, 'get_terms_hierarchical' ) ) {
                $easyServices->get_terms_hierarchical( 'location', $selected_location );
            } else {
                $terms = get_terms(
                    array(
                        'taxonomy'   => 'location',
                        'hide_empty' => false,
                        'parent'     => 0,
                    )
                );

                if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                    foreach ( $terms as $term ) {
                        // Use selected() with false for string return
                        echo '<option value="' . esc_attr( $term->term_id ) . '"' . selected( $selected_location, (int) $term->term_id, false ) . '>' . esc_html( $term->name ) . '</option>';

                        $children = get_terms(
                            array(
                                'taxonomy'   => 'location',
                                'hide_empty' => false,
                                'parent'     => $term->term_id,
                            )
                        );

                        if ( ! empty( $children ) && ! is_wp_error( $children ) ) {
                            foreach ( $children as $child ) {
                                // Use selected() with false for string return
                                echo '<option value="' . esc_attr( $child->term_id ) . '"' . selected( $selected_location, (int) $child->term_id, false ) . '>-- ' . esc_html( $child->name ) . '</option>';
                            }
                        }
                    }
                }
            }
            ?>
        </select>

        <select name="easyservices_services-types">
            <option value=""><?php echo esc_html__( 'Select Services Type', 'easyservices' ); ?></option>
            <?php
            if ( isset( $easyServices ) && method_exists( $easyServices, 'get_terms_hierarchical' ) ) {
                $easyServices->get_terms_hierarchical( 'services-types', $selected_services_types );
            } else {
                $terms = get_terms(
                    array(
                        'taxonomy'   => 'services-types',
                        'hide_empty' => false,
                        'parent'     => 0,
                    )
                );

                if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                    foreach ( $terms as $term ) {
                        // Use selected() with false for string return
                        echo '<option value="' . esc_attr( $term->term_id ) . '"' . selected( $selected_services_types, (int) $term->term_id, false ) . '>' . esc_html( $term->name ) . '</option>';

                        $children = get_terms(
                            array(
                                'taxonomy'   => 'services-types',
                                'hide_empty' => false,
                                'parent'     => $term->term_id,
                            )
                        );

                        if ( ! empty( $children ) && ! is_wp_error( $children ) ) {
                            foreach ( $children as $child ) {
                                // Use selected() with false for string return
                                echo '<option value="' . esc_attr( $child->term_id ) . '"' . selected( $selected_services_types, (int) $child->term_id, false ) . '>-- ' . esc_html( $child->name ) . '</option>';
                            }
                        }
                    }
                }
            }
            ?>
        </select>

        <input
                type="text"
                name="easyservices_price"
                placeholder="<?php echo esc_attr__( 'Max Price', 'easyservices' ); ?>"
                value="<?php echo esc_attr( $selected_price ); ?>"
        >

        <select name="easyservices_type">
            <option value=""><?php echo esc_html__( 'Select Type', 'easyservices' ); ?></option>
            <option value="On Line" <?php selected( $selected_type, 'On Line' ); ?>><?php echo esc_html__( 'On Line', 'easyservices' ); ?></option>
            <option value="Off Line" <?php selected( $selected_type, 'Off Line' ); ?>><?php echo esc_html__( 'Off Line', 'easyservices' ); ?></option>
            <option value="Not Available" <?php selected( $selected_type, 'Not Available' ); ?>><?php echo esc_html__( 'Not Available', 'easyservices' ); ?></option>
        </select>

        <select name="easyservices_expert">
            <option value=""><?php echo esc_html__( 'Select Expert', 'easyservices' ); ?></option>
            <?php
            $experts = get_posts(
                array(
                    'post_type'   => 'experts',
                    'numberposts' => -1,
                    'post_status' => 'publish',
                )
            );

            if ( ! empty( $experts ) ) {
                foreach ( $experts as $expert ) {
                    // Use selected() with false for string return
                    echo '<option value="' . esc_attr( $expert->ID ) . '"' . selected( $selected_expert, (int) $expert->ID, false ) . '>' . esc_html( $expert->post_title ) . '</option>';
                }
            }
            ?>
        </select>

        <input type="submit" name="submit" value="<?php echo esc_attr__( 'Filter', 'easyservices' ); ?>">
    </form>
</div>