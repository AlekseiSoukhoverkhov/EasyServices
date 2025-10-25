<?php get_header(); ?>

<div class="wrapper single_service">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('services'); ?>>

                <!-- Featured image -->
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="service-thumb">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <!-- Title -->
                <h1><?php the_title(); ?></h1>

                <!-- Content -->
                <div class="service-text">
                    <?php the_content(); ?>
                </div>

                <!-- Info block -->
                <div class="services_info">

                    <?php
                    // Location
                    $locations = get_the_terms( get_the_ID(), 'location' );
                    if ( $locations && ! is_wp_error( $locations ) ) :
                        $location_names = wp_list_pluck( $locations, 'name' ); ?>
                        <p><strong>Location:</strong> <?php echo esc_html( implode( ', ', $location_names ) ); ?></p>
                    <?php endif; ?>

                    <?php
                    // Type
                    $type = get_post_meta( get_the_ID(), 'easyservices_type', true );
                    if ( $type ) : ?>
                        <p><strong>Type:</strong> <?php echo esc_html( $type ); ?></p>
                    <?php endif; ?>

                    <?php
                    // Price
                    $price = get_post_meta( get_the_ID(), 'easyservices_price', true );
                    if ( $price ) : ?>
                        <p><strong>Price:</strong> <?php echo esc_html( $price ); ?></p>
                    <?php endif; ?>

                    <?php
                    // Period / Offer
                    $period = get_post_meta( get_the_ID(), 'easyservices_period', true );
                    if ( $period ) : ?>
                        <p><strong>Period:</strong> <?php echo esc_html( $period ); ?></p>
                    <?php endif; ?>

                    <?php
                    // Expert
                    $expert_id = get_post_meta( get_the_ID(), 'easyservices_expert', true );
                    if ( $expert_id ) {
                        $expert = get_post( $expert_id );
                        if ( $expert ) : ?>
                            <p><strong>Expert:</strong> <?php echo esc_html( $expert->post_title ); ?></p>
                        <?php endif;
                    } ?>

                </div>

                <!-- Back link -->
                <div class="back-to-archive">
                    <a href="<?php echo esc_url( get_post_type_archive_link('services') ); ?>">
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
