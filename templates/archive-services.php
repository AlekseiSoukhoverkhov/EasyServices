<?php
/**
 * The template for displaying the Services archive (archive-services.php).
 *
 * This template handles the display and filtering of the 'services' custom post type.
 *
 * @package     EasyServices
 * @subpackage  Templates
 * @since       1.0.0
 */

// Exit if accessed directly (though unlikely for a template file)
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// --- GLOBAL VARIABLES SETUP ---

// These variables must be globally available so they can be accessed
// and used by the filter form in parts/filter.php to retain state.
global $selected_location, $selected_services_types, $selected_price, $selected_type, $selected_expert;

// Initialize variables outside the POST block.
// This ensures they are always defined when parts/filter.php is loaded.
$selected_location       = '';
$selected_services_types = '';
$selected_price          = '';
$selected_type           = '';
$selected_expert         = '';


// --- QUERY ARGUMENTS INIT ---

$args = array(
    'post_type'      => 'services',
    'posts_per_page' => -1,
    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering relies on meta_query.
    'meta_query'     => array( 'relation' => 'AND' ),
    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering relies on tax_query.
    'tax_query'      => array( 'relation' => 'AND' ),
);


// --- POST DATA PROCESSING AND SANITIZATION ---

// Process data ONLY if the form was submitted AND the security nonce is valid.
$is_submitted = ! empty( $_POST['submit'] );
$nonce_valid  = isset( $_POST['easyservices_filter_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['easyservices_filter_nonce'] ), 'easyservices_filter_action' );

if ( $is_submitted && $nonce_valid ) {

    // Retrieve and sanitize integer IDs (intval is enough).
    $selected_location       = isset( $_POST['easyservices_location'] ) ? intval( $_POST['easyservices_location'] ) : '';
    $selected_services_types = isset( $_POST['easyservices_services-types'] ) ? intval( $_POST['easyservices_services-types'] ) : '';
    $selected_expert         = isset( $_POST['easyservices_expert'] ) ? intval( $_POST['easyservices_expert'] ) : '';

    // Retrieve and sanitize text fields (wp_unslash then sanitize_text_field).
    $selected_price = isset( $_POST['easyservices_price'] ) ? sanitize_text_field( wp_unslash( $_POST['easyservices_price'] ) ) : '';
    $selected_type  = isset( $_POST['easyservices_type'] ) ? sanitize_text_field( wp_unslash( $_POST['easyservices_type'] ) ) : '';

    // --- Build Meta Filters ---
    if ( ! empty( $selected_type ) ) {
        $args['meta_query'][] = array(
            'key'     => 'easyservices_type',
            'value'   => $selected_type,
            'compare' => '=',
        );
    }

    // Only process price if a valid numeric value exists.
    if ( ! empty( $selected_price ) ) {
        // Ensure price is numeric before adding to meta_query.
        $numeric_price = preg_replace( '/[^\d]/', '', $selected_price );
        if ( ! empty( $numeric_price ) ) {
            $args['meta_query'][] = array(
                'key'     => 'easyservices_price',
                'value'   => intval( $numeric_price ),
                'type'    => 'NUMERIC',
                'compare' => '<=',
            );
        }
    }

    if ( ! empty( $selected_expert ) ) {
        $args['meta_query'][] = array(
            'key'     => 'easyservices_expert',
            'value'   => $selected_expert,
            'type'    => 'NUMERIC',
            'compare' => '=',
        );
    }

    // --- Build Taxonomy Filters ---
    if ( ! empty( $selected_location ) ) {
        $args['tax_query'][] = array(
            'taxonomy' => 'location',
            'field'    => 'term_id',
            'terms'    => $selected_location,
        );
    }

    if ( ! empty( $selected_services_types ) ) {
        $args['tax_query'][] = array(
            'taxonomy' => 'services-types',
            'field'    => 'term_id',
            'terms'    => $selected_services_types,
        );
    }
}

// --- RENDER FILTER FORM ---

// Load the filter template (parts/filter.php) AFTER variables are set.
global $easyServices_Template;
if ( isset( $easyServices_Template ) ) {
    $easyServices_Template->get_template_part( 'parts/filter' );
}

// --- RUN QUERY ---
$services = new WP_Query( $args );
?>

    <div class="wrapper archive_services">
        <?php
        if ( $services->have_posts() ) :
            while ( $services->have_posts() ) :
                $services->the_post();

                // Connect the content template part (parts/content.php)
                if ( isset( $easyServices_Template ) ) {
                    $easyServices_Template->get_template_part( 'parts/content' );
                }
            endwhile;

            // Reset $post after the custom WP_Query loop
            wp_reset_postdata();
        else :
            // No Services found
            echo '<p>' . esc_html__( 'No Services found.', 'easyservices' ) . '</p>';
        endif;
        ?>
    </div>

<?php
get_footer();