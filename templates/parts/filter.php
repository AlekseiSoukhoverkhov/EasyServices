<?php
/**
 * Template part for displaying the Services filter form.
 *
 * @package     EasyServices
 * @subpackage  Templates
 * @since       1.0.0
 */

defined( 'ABSPATH' ) || exit; // Exit if accessed directly.

// Explicitly declare global variables
// FIX: Updated variable names to match those in archive-services.php (added 'easyl_' prefix)
global $easyl_selected_location, $easyl_selected_services_types, $easyl_selected_price, $easyl_selected_type, $easyl_selected_expert, $easyServices;


// Ensure the EasyServices helper class is available
if ( ! isset( $easyServices ) && class_exists( 'EasyServices' ) ) {
    $easyServices = new EasyServices();
}
?>

<div class="wrapper filter_form">
    <form method="post" action="<?php echo esc_url( get_post_type_archive_link( 'easyl_services' ) ); ?>">

        <?php
        // Nonce field for security
        wp_nonce_field( 'easyservices_filter_action', 'easyservices_filter_nonce' );
        ?>

        <select name="f_location">
            <option value=""><?php echo esc_html__( 'Select Location', 'easyservices' ); ?></option>
            <?php
            if ( isset( $easyServices ) && method_exists( $easyServices, 'get_terms_hierarchical' ) ) {
                // Use the prefixed variable
                $easyServices->get_terms_hierarchical( 'easyl_location', $easyl_selected_location );
            }
            ?>
        </select>

        <select name="f_services-types">
            <option value=""><?php echo esc_html__( 'Select Services Type', 'easyservices' ); ?></option>
            <?php
            if ( isset( $easyServices ) && method_exists( $easyServices, 'get_terms_hierarchical' ) ) {
                // Use the prefixed variable
                $easyServices->get_terms_hierarchical( 'easyl_services-types', $easyl_selected_services_types );
            }
            ?>
        </select>

        <input
                type="text"
                name="easyl_price"
                placeholder="<?php echo esc_attr__( 'Max Price', 'easyservices' ); ?>"
                value="<?php echo esc_attr( $easyl_selected_price ); // Use prefixed variable ?>"
        >

        <select name="easyl_type">
            <option value=""><?php echo esc_html__( 'Select Type', 'easyservices' ); ?></option>
            <option value="On Line" <?php selected( $easyl_selected_type, 'On Line' ); ?>><?php echo esc_html__( 'On Line', 'easyservices' ); ?></option>
            <option value="Off Line" <?php selected( $easyl_selected_type, 'Off Line' ); ?>><?php echo esc_html__( 'Off Line', 'easyservices' ); ?></option>
            <option value="Not Available" <?php selected( $easyl_selected_type, 'Not Available' ); ?>><?php echo esc_html__( 'Not Available', 'easyservices' ); ?></option>
        </select>

        <select name="easyl_expert">
            <option value=""><?php echo esc_html__( 'Select Expert', 'easyservices' ); ?></option>
            <?php
            // FIX: Rename $experts to $easyl_filter_experts to comply with naming conventions
            $easyl_filter_experts = get_posts(
                array(
                    'post_type'   => 'easyl_experts',
                    'numberposts' => -1,
                    'post_status' => 'publish',
                )
            );

            if ( ! empty( $easyl_filter_experts ) ) {
                // FIX: Rename $expert to $easyl_filter_expert_post
                foreach ( $easyl_filter_experts as $easyl_filter_expert_post ) {
                    // Use prefixed variables
                    echo '<option value="' . esc_attr( $easyl_filter_expert_post->ID ) . '"' . selected( $easyl_selected_expert, (int) $easyl_filter_expert_post->ID, false ) . '>' . esc_html( $easyl_filter_expert_post->post_title ) . '</option>';
                }
            }
            ?>
        </select>

        <input type="submit" name="submit" value="<?php echo esc_attr__( 'Filter', 'easyservices' ); ?>">
    </form>
</div>