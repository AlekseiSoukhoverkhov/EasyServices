<?php
/**
 * The template for displaying the Services archive (archive-services.php).
 *
 * This template handles the display and filtering of the 'easyl_services' custom post type.
 *
 * @package     EasyServices
 * @subpackage  Templates
 * @since       1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// --- GLOBAL VARIABLES SETUP ---

// Fix: Rename variables to include plugin prefix to comply with WordPress standards
global $easyl_selected_location, $easyl_selected_services_types, $easyl_selected_price, $easyl_selected_type, $easyl_selected_expert;

// Initialize variables outside the POST block.
$easyl_selected_location       = '';
$easyl_selected_services_types = '';
$easyl_selected_price          = '';
$easyl_selected_type           = '';
$easyl_selected_expert         = '';


// --- QUERY ARGUMENTS INIT ---

$easyl_args = array(
    'post_type'      => 'easyl_services',
    'posts_per_page' => -1,
);

// FIX: Initialize query arrays separately with prefix
$easyl_meta_query_args = array( 'relation' => 'AND' );
$easyl_tax_query_args  = array( 'relation' => 'AND' );


// --- PROCESS FORM SUBMISSION ---

if ( isset( $_POST['submit'] ) ) {

    // CRITICAL SECURITY: Check the nonce
    if ( ! isset( $_POST['easyservices_filter_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['easyservices_filter_nonce'] ) ), 'easyservices_filter_action' ) ) {
        // Nonce is invalid, stop processing the filter.
    } else {

        // 1. Sanitize input
        $easyl_selected_location       = isset( $_POST['f_location'] ) ? intval( wp_unslash( $_POST['f_location'] ) ) : '';
        $easyl_selected_services_types = isset( $_POST['f_services-types'] ) ? intval( wp_unslash( $_POST['f_services-types'] ) ) : '';
        $easyl_selected_price          = isset( $_POST['easyl_price'] ) ? sanitize_text_field( wp_unslash( $_POST['easyl_price'] ) ) : '';
        $easyl_selected_type           = isset( $_POST['easyl_type'] ) ? sanitize_text_field( wp_unslash( $_POST['easyl_type'] ) ) : '';
        $easyl_selected_expert         = isset( $_POST['easyl_expert'] ) ? intval( wp_unslash( $_POST['easyl_expert'] ) ) : '';

        // 2. Build Meta Query
        if ( ! empty( $easyl_selected_type ) ) {
            $easyl_meta_query_args[] = array(
                'key'     => 'easyl_type',
                'value'   => $easyl_selected_type,
                'compare' => '=',
            );
        }

        if ( ! empty( $easyl_selected_price ) ) {
            $easyl_numeric_price = preg_replace( '/[^\d]/', '', $easyl_selected_price );
            if ( ! empty( $easyl_numeric_price ) ) {
                $easyl_meta_query_args[] = array(
                    'key'     => 'easyl_price',
                    'value'   => intval( $easyl_numeric_price ),
                    'type'    => 'NUMERIC',
                    'compare' => '<=',
                );
            }
        }

        if ( ! empty( $easyl_selected_expert ) ) {
            $easyl_meta_query_args[] = array(
                'key'     => 'easyl_expert',
                'value'   => $easyl_selected_expert,
                'type'    => 'NUMERIC',
                'compare' => '=',
            );
        }

        // 3. Build Taxonomy Query
        if ( ! empty( $easyl_selected_location ) ) {
            $easyl_tax_query_args[] = array(
                'taxonomy' => 'easyl_location',
                'field'    => 'term_id',
                'terms'    => $easyl_selected_location,
            );
        }

        if ( ! empty( $easyl_selected_services_types ) ) {
            $easyl_tax_query_args[] = array(
                'taxonomy' => 'easyl_services-types',
                'field'    => 'term_id',
                'terms'    => $easyl_selected_services_types,
            );
        }
    }
}

// --- RENDER FILTER FORM ---

global $easyServices_Template;
if ( isset( $easyServices_Template ) ) {
    $easyServices_Template->get_template_part( 'parts/filter' );
}


// --- ADD QUERIES TO ARGS ---

// FIX: Only add meta_query if filters were added (count > 1 because 'relation' is 1)
if ( count( $easyl_meta_query_args ) > 1 ) {
    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Filtering relies on meta queries.
    $easyl_args['meta_query'] = $easyl_meta_query_args;
}

// FIX: Only add tax_query if filters were added
if ( count( $easyl_tax_query_args ) > 1 ) {
    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering relies on tax queries.
    $easyl_args['tax_query'] = $easyl_tax_query_args;
}


// --- RUN QUERY ---
$easyl_services = new WP_Query( $easyl_args );
?>

    <div class="wrapper archive_services">
        <?php
        if ( $easyl_services->have_posts() ) :
            while ( $easyl_services->have_posts() ) :
                $easyl_services->the_post();

                // Connect the content template part (parts/content.php)
                if ( isset( $easyServices_Template ) ) {
                    $easyServices_Template->get_template_part( 'parts/content' );
                }
            endwhile;

            wp_reset_postdata();

            the_posts_pagination();
        else :
            ?>
            <p><?php esc_html_e( 'No services found based on your filter criteria.', 'easyservices' ); ?></p>
        <?php
        endif;
        ?>
    </div>

<?php get_footer(); ?>