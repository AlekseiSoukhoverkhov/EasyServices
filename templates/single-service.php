<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
get_header(); ?>

    <div class="wrapper single_service">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('services'); ?>>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="service-thumb">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <h1><?php the_title(); ?></h1>

                    <div class="service-text">
                        <?php the_content(); ?>
                    </div>

                    <div class="services_info">

                        <?php
                        // Location
                        // FIX: Rename variable to include prefix
                        $easyl_locations = get_the_terms( get_the_ID(), 'easyl_location' );
                        if ( $easyl_locations && ! is_wp_error( $easyl_locations ) ) :
                            // FIX: Rename variable to include prefix
                            $easyl_location_names = wp_list_pluck( $easyl_locations, 'name' ); ?>
                            <p><strong><?php esc_html_e('Location:', 'easyservices'); ?></strong> <?php echo esc_html( implode( ', ', $easyl_location_names ) ); ?></p>
                        <?php endif; ?>

                        <?php
                        // Type
                        // FIX: Rename variable to include prefix
                        $easyl_type = get_post_meta( get_the_ID(), 'easyl_type', true );
                        if ( $easyl_type ) : ?>
                            <p><strong><?php esc_html_e('Type:', 'easyservices'); ?></strong> <?php echo esc_html( $easyl_type ); ?></p>
                        <?php endif; ?>

                        <?php
                        // Price
                        // FIX: Rename variable to include prefix
                        $easyl_price = get_post_meta( get_the_ID(), 'easyl_price', true );
                        if ( $easyl_price ) : ?>
                            <p><strong><?php esc_html_e('Price:', 'easyservices'); ?></strong> <?php echo esc_html( $easyl_price ); ?></p>
                        <?php endif; ?>

                        <?php
                        // Period / Offer
                        // FIX: Rename variable to include prefix
                        $easyl_period = get_post_meta( get_the_ID(), 'easyl_period', true );
                        if ( $easyl_period ) : ?>
                            <p><strong><?php esc_html_e('Period:', 'easyservices'); ?></strong> <?php echo esc_html( $easyl_period ); ?></p>
                        <?php endif; ?>

                        <?php
                        // Expert
                        // FIX: Rename variable to include prefix
                        $easyl_expert_id = get_post_meta( get_the_ID(), 'easyl_expert', true );
                        if ( $easyl_expert_id ) {
                            // FIX: Rename variable to include prefix
                            $easyl_expert = get_post( $easyl_expert_id );
                            if ( $easyl_expert ) : ?>
                                <p><strong><?php esc_html_e('Expert:', 'easyservices'); ?></strong> <?php echo esc_html( $easyl_expert->post_title ); ?></p>
                            <?php endif;
                        } ?>

                    </div>

                    <div class="back-to-archive">
                        <a href="<?php echo esc_url( get_post_type_archive_link('easyl_services') ); ?>">
                            <?php esc_html_e('Back to Services', 'easyservices'); ?>
                        </a>
                    </div>

                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p><?php esc_html_e('No services found.', 'easyservices'); ?></p>
        <?php endif; ?>
    </div>

<?php get_footer(); ?>