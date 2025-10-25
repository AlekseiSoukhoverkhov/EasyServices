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

    <h2><?php the_title(); ?></h2>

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
        $parts = [];

        // Location taxonomy terms
        $locations = get_the_terms( get_the_ID(), 'location' );
        if ( $locations && ! is_wp_error( $locations ) ) {
            $location_names = wp_list_pluck( $locations, 'name' );
            $parts[] = esc_html__( 'Location:', 'easyservices' ) . ' ' . esc_html( implode( ', ', $location_names ) );
        }

        // Type meta field
        $type = get_post_meta( get_the_ID(), 'easyservices_type', true );
        if ( $type ) {
            $parts[] = esc_html__( 'Type:', 'easyservices' ) . ' ' . esc_html( $type );
        }

        // Price meta field
        $price = get_post_meta( get_the_ID(), 'easyservices_price', true );
        if ( $price ) {
            $parts[] = esc_html__( 'Price:', 'easyservices' ) . ' ' . esc_html( $price );
        }

        // Period meta field
        $period = get_post_meta( get_the_ID(), 'easyservices_period', true );
        if ( $period ) {
            $parts[] = esc_html__( 'Period:', 'easyservices' ) . ' ' . esc_html( $period );
        }

        // Expert meta field (post reference)
        $expert_id = get_post_meta( get_the_ID(), 'easyservices_expert', true );
        if ( $expert_id ) {
            $expert = get_post( $expert_id );
            if ( $expert ) {
                $parts[] = esc_html__( 'Expert:', 'easyservices' ) . ' ' . esc_html( $expert->post_title );
            }
        }

        // Securely output the concatenated string
        echo wp_kses_post( implode( ' | ', $parts ) );
        ?>
    </div>

    <a href="<?php the_permalink(); ?>" class="learn-more">
        <?php esc_html_e( 'Learn more...', 'easyservices' ); ?>
    </a>

</article>
