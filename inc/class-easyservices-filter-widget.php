<?php
/**
 * EasyServices List Widget
 *
 * Displays a list of services with various sorting options (Newest, Price, etc.).
 *
 * @package     EasyServices
 * @subpackage  Widgets
 * @since       1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'EasyServices_Filter_Widget' ) ) :

    /**
     * EasyServices List Widget Class.
     */
    class EasyServices_Filter_Widget extends WP_Widget {

        /**
         * Widget constructor.
         */
        public function __construct() {
            parent::__construct(
                'easyl_list_widget', // Base ID
                esc_html__( 'EasyServices List', 'easyservices' ), // Name
                array( 'description' => esc_html__( 'Displays a list of services sorted by date, price, or popularity.', 'easyservices' ) )
            );
        }

        /**
         * Front-end display of widget.
         *
         * @see WP_Widget::widget()
         *
         * @param array $args     Widget arguments.
         * @param array $instance Saved values from database.
         */
        public function widget( $args, $instance ) {
            $title    = ! empty( $instance['title'] ) ? $instance['title'] : '';
            $number   = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 5;
            $sort_by  = ! empty( $instance['sort_by'] ) ? $instance['sort_by'] : 'newest';

            // Build Query Arguments
            $query_args = array(
                'post_type'           => 'easyl_services',
                'posts_per_page'      => $number,
                'post_status'         => 'publish',
                'ignore_sticky_posts' => true,
            );

            // Handle Sorting Logic
            switch ( $sort_by ) {
                case 'oldest':
                    $query_args['orderby'] = 'date';
                    $query_args['order']   = 'ASC';
                    break;

                case 'popular':
                    // Sorting by comment count is the standard WP way to determine popularity without custom tracking
                    $query_args['orderby'] = 'comment_count';
                    $query_args['order']   = 'DESC';
                    break;

                case 'price_high':
                    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Meta key is required for price sorting.
                    $query_args['meta_key'] = 'easyl_price';
                    $query_args['orderby']  = 'meta_value_num';
                    $query_args['order']    = 'DESC';
                    break;

                case 'price_low':
                    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Meta key is required for price sorting.
                    $query_args['meta_key'] = 'easyl_price';
                    $query_args['orderby']  = 'meta_value_num';
                    $query_args['order']    = 'ASC';
                    break;

                case 'newest':
                default:
                    $query_args['orderby'] = 'date';
                    $query_args['order']   = 'DESC';
                    break;
            }

            $services_query = new WP_Query( $query_args );

            // Output Widget
            echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

            if ( ! empty( $title ) ) {
                echo $args['before_title'] . apply_filters( 'widget_title', $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }

            if ( $services_query->have_posts() ) {
                echo '<ul class="easyl-services-list-widget">';
                while ( $services_query->have_posts() ) {
                    $services_query->the_post();
                    ?>
                    <li>
                        <a href="<?php the_permalink(); ?>">
                            <?php get_the_title() ? the_title() : the_ID(); ?>
                        </a>
                    </li>
                    <?php
                }
                echo '</ul>';
                wp_reset_postdata();
            } else {
                echo '<p>' . esc_html__( 'No services found.', 'easyservices' ) . '</p>';
            }

            echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }

        /**
         * Back-end widget form.
         *
         * @see WP_Widget::form()
         *
         * @param array $instance Previously saved values from database.
         */
        public function form( $instance ) {
            $title   = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Our Services', 'easyservices' );
            $number  = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 5;
            $sort_by = ! empty( $instance['sort_by'] ) ? $instance['sort_by'] : 'newest';
            ?>

            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'easyservices' ); ?></label>
                <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
            </p>

            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Number of services to show:', 'easyservices' ); ?></label>
                <input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" step="1" min="1" value="<?php echo esc_attr( $number ); ?>" size="3">
            </p>

            <p>
                <label for="<?php echo esc_attr( $this->get_field_id( 'sort_by' ) ); ?>"><?php esc_html_e( 'Sort by:', 'easyservices' ); ?></label>
                <select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'sort_by' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'sort_by' ) ); ?>">
                    <option value="newest" <?php selected( $sort_by, 'newest' ); ?>><?php esc_html_e( 'Newest first', 'easyservices' ); ?></option>
                    <option value="oldest" <?php selected( $sort_by, 'oldest' ); ?>><?php esc_html_e( 'Oldest first', 'easyservices' ); ?></option>
                    <option value="popular" <?php selected( $sort_by, 'popular' ); ?>><?php esc_html_e( 'Most Popular', 'easyservices' ); ?></option>
                    <option value="price_high" <?php selected( $sort_by, 'price_high' ); ?>><?php esc_html_e( 'Highest Price', 'easyservices' ); ?></option>
                    <option value="price_low" <?php selected( $sort_by, 'price_low' ); ?>><?php esc_html_e( 'Lowest Price', 'easyservices' ); ?></option>
                </select>
            </p>
            <?php
        }

        /**
         * Sanitize widget form values as they are saved.
         *
         * @see WP_Widget::update()
         *
         * @param array $new_instance Values just sent to be saved.
         * @param array $old_instance Previously saved values from database.
         *
         * @return array Updated safe values to be saved.
         */
        public function update( $new_instance, $old_instance ) {
            $instance = array();
            $instance['title']   = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
            $instance['number']  = ( ! empty( $new_instance['number'] ) ) ? absint( $new_instance['number'] ) : 5;
            $instance['sort_by'] = ( ! empty( $new_instance['sort_by'] ) ) ? sanitize_key( $new_instance['sort_by'] ) : 'newest';

            return $instance;
        }
    }

endif;

/**
 * Register the widget.
 */
function easyl_register_widget() {
    register_widget( 'EasyServices_Filter_Widget' );
}
add_action( 'widgets_init', 'easyl_register_widget' );