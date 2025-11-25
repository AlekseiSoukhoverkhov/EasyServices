<?php
/**
 * Template part for displaying single service card in archive or shortcode output.
 *
 * @package EasyServices
 * @version 1.0
 */

defined( 'ABSPATH' ) || exit;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'services' ); ?>>

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="service-thumb">
            <?php
            // Safely display featured image
            the_post_thumbnail( 'large' );
            ?>
        </div>
    <?php endif; ?>

    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

    <div class="description">
        <?php
        // Output post excerpt (WordPress handles escaping internally)
        the_excerpt();
        ?>
    </div>

    <div class="service_info">
        <?php
        /**
         * Build service meta information array
         * Each part is properly escaped before output
         */
        // FIX: Rename variable with prefix
        $easyl_parts = [];

        // Location taxonomy terms
        // FIX: Rename variable with prefix
        $easyl_locations = get_the_terms( get_the_ID(), 'easyl_location' );
        if ( $easyl_locations && ! is_wp_error( $easyl_locations ) ) {
            // FIX: Rename variable with prefix
            $easyl_location_names = wp_list_pluck( $easyl_locations, 'name' );
            $easyl_parts[]        = esc_html__( 'Location:', 'easyservices' ) . ' ' . esc_html( implode( ', ', $easyl_location_names ) );
        }

        // Service Types taxonomy terms
        // FIX: Rename variable with prefix
        $easyl_service_types = get_the_terms( get_the_ID(), 'easyl_services-types' );
        if ( $easyl_service_types && ! is_wp_error( $easyl_service_types ) ) {
            // FIX: Rename variable with prefix
            $easyl_type_names = wp_list_pluck( $easyl_service_types, 'name' );
            $easyl_parts[]    = esc_html__( 'Service Type:', 'easyservices' ) . ' ' . esc_html( implode( ', ', $easyl_type_names ) );
        }

        // Type meta field
        // FIX: Rename variable with prefix
        $easyl_type = get_post_meta( get_the_ID(), 'easyl_type', true );
        if ( $easyl_type ) {
            $easyl_parts[] = esc_html__( 'Type:', 'easyservices' ) . ' ' . esc_html( $easyl_type );
        }

        // Price meta field
        // FIX: Rename variable with prefix
        $easyl_price = get_post_meta( get_the_ID(), 'easyl_price', true );
        if ( $easyl_price ) {
            $easyl_parts[] = esc_html__( 'Price:', 'easyservices' ) . ' ' . esc_html( $easyl_price );
        }

        // Period meta field
        // FIX: Rename variable with prefix
        $easyl_period = get_post_meta( get_the_ID(), 'easyl_period', true );
        if ( $easyl_period ) {
            $easyl_parts[] = esc_html__( 'Period:', 'easyservices' ) . ' ' . esc_html( $easyl_period );
        }

        // Expert meta field (post reference)
        // FIX: Rename variable with prefix
        $easyl_expert_id = get_post_meta( get_the_ID(), 'easyl_expert', true );
        if ( $easyl_expert_id ) {
            // FIX: Rename variable with prefix
            $easyl_expert_post = get_post( $easyl_expert_id );
            if ( $easyl_expert_post ) {
                $easyl_parts[] = esc_html__( 'Expert:', 'easyservices' ) . ' ' . esc_html( $easyl_expert_post->post_title );
            }
        }

        // Output all collected parts
        // FIX: Use wp_kses_post() to allow safe HTML tags (ul, li) while satisfying the security scanner.
        if ( ! empty( $easyl_parts ) ) {
            echo wp_kses_post( '<ul><li>' . implode( '</li><li>', $easyl_parts ) . '</li></ul>' );
        }

        ?>
    </div>

    <a href="<?php the_permalink(); ?>" class="learn-more">
        <?php esc_html_e( 'Learn more...', 'easyservices' ); ?>
    </a>

</article>