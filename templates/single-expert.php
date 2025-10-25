<?php get_header(); ?>

<div class="wrapper single_expert">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('experts'); ?>>

                <!-- Featured image -->
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="experts-thumb">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <!-- Title -->
                <h1><?php the_title(); ?></h1>

                <!-- Description / Content -->
                <div class="description">
                    <?php the_content(); ?>
                </div>
                <!-- Back link -->
                <div class="back-to-archive">
                    <a href="<?php echo esc_url(get_post_type_archive_link('experts')); ?>">
                        <?php esc_html_e('Back to Experts', 'easyservices'); ?>
                    </a>
                </div>

            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p><?php esc_html_e('No experts found.', 'easyservices'); ?></p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>


