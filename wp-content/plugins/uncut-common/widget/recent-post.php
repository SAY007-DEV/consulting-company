<?php
/**
 * Recent_Posts widget class
 *
 * @since 2.8.0
 */
class uncut_widget_newss extends WP_Widget {

    function __construct() {
        $widget_ops = array('classname' => 'widget_news', 'description' => esc_html__( "The most recent posts on your site", 'uncut') );
        parent::__construct('recent-posts', esc_html__(' Recent Posts', 'uncut'), $widget_ops);
        $this->alt_option_name = 'widget_news';

    }

    function widget($args, $instance) {
        $cache = wp_cache_get('uncut_widget_newss', 'widget');

        if ( !is_array($cache) )
            $cache = array();

        if ( ! isset( $args['widget_id'] ) )
            $args['widget_id'] = $this->id;

        if ( isset( $cache[ $args['widget_id'] ] ) ) {
            echo wp_specialchars_decode(esc_attr($cache[ $args['widget_id'] ]));
            return;
        }

        ob_start();
        extract($args);

        $title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( '', 'uncut' );
        $title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
        $number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 10;
        if ( ! $number )
            $number = 10;
        $show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;

        $r = new WP_Query( apply_filters( 'widget_posts_args', array( 'posts_per_page' => $number, 'no_found_rows' => true, 'post_status' => 'publish', 'ignore_sticky_posts' => true ) ) );
        if ($r->have_posts()) :
?>
        <?php echo wp_specialchars_decode(esc_attr($before_widget),ENT_QUOTES); ?>
        <?php if ( $title ) echo wp_specialchars_decode(esc_attr($before_title),ENT_QUOTES) . esc_attr($title) . wp_specialchars_decode(esc_attr($after_title),ENT_QUOTES); ?>
            <div class="sidebar-post">
                <?php while ( $r->have_posts() ) : $r->the_post(); ?>
                <?php $featured_image_2 = get_post_meta(get_the_ID(),'_cmb_featured_image_2', true); ?>
                <div class="rc-post d-flex align-items-center">
                     <?php if (wp_get_attachment_url($featured_image_2) !='')  { ?>
                     <div class="rc-post-thumb">
                        <a href="<?php the_permalink() ?>"><img src="<?php echo wp_get_attachment_url($featured_image_2);?>" alt="<?php the_title_attribute(); ?>"></a>
                     </div>
                     <?php }else{ ?>
                     <div class="rc-post-thumb">
                        <a href="<?php the_permalink() ?>"><img src="https://shtheme.com/test/test6/wp-content/uploads/2025/06/rc-1-1.jpg" alt="<?php the_title_attribute(); ?>"></a>
                     </div>
                     <?php } ?>
                     <div class="rc-post-content">
                        <h3 class="rc-post-title tp-ff-jakarta fw-600 fs-22 ls-m-2 lh-26 tp-text-common-black-3">
                           <a href="<?php the_permalink() ?>"><?php the_title(); ?></a>
                        </h3>
                        <div class="rc-meta">
                           <span><?php the_time(get_option('date_format')); ?></span>
                           <span><?php echo get_the_category_list(); ?></span>
                        </div>
                     </div>
                </div>
                <?php endwhile; ?>
            </div>
            
        <?php echo wp_specialchars_decode(esc_attr($after_widget)); ?>
    <?php
        // Reset the global $the_post as this query will have stomped on it
        wp_reset_postdata();

        endif;

        $cache[$args['widget_id']] = ob_get_flush();
        wp_cache_set('uncut_widget_newss', $cache, 'widget');
    }

function update( $new_instance, $old_instance ) {
    $instance = $old_instance;
    $instance['title'] = strip_tags($new_instance['title']);
    $instance['number'] = (int) $new_instance['number'];
    $instance['show_date'] = (bool) $new_instance['show_date'];

    $alloptions = wp_cache_get( 'alloptions', 'options' );
    if ( isset($alloptions['widget_news']) )
        delete_option('widget_news');

    return $instance;
}


function form( $instance ) {
    $title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
    $number    = isset( $instance['number'] ) ? absint( $instance['number'] ) : 3;
    $show_date = isset( $instance['show_date'] ) ? (bool) $instance['show_date'] : false;
?>
    <p><label for="<?php echo esc_attr($this->get_field_id( 'title' )); ?>"><?php esc_html_e( 'Title:', 'uncut' ); ?></label>
    <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'title' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'title' )); ?>" type="text" value="<?php echo esc_attr($title); ?>" /></p>

    <p><label for="<?php echo esc_attr($this->get_field_id( 'number' )); ?>"><?php esc_html_e( 'Number of posts to show:', 'uncut' ); ?></label>
    <input id="<?php echo esc_attr($this->get_field_id( 'number' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'number' )); ?>" type="text" value="<?php echo esc_attr($number); ?>" size="3" /></p>

    <p><input class="checkbox" type="checkbox" <?php checked( $show_date ); ?> id="<?php echo esc_attr($this->get_field_id( 'show_date' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'show_date' )); ?>" />
    <label for="<?php echo esc_attr($this->get_field_id( 'show_date' )); ?>"><?php esc_html_e( 'Display post date?', 'uncut' ); ?></label></p>
<?php
    }
}

class uncut_widget_search extends WP_Widget {

    function __construct() {
        $widget_ops = array('classname' => 'widget_search', 'description' => esc_html__( "Search on your site", 'uncut') );
        parent::__construct('search', esc_html__('Search', 'uncut'), $widget_ops);
        $this->alt_option_name = 'widget_search';

    }

    function widget($args, $instance) {
        $cache = wp_cache_get('uncut_widget_search', 'widget');

        if ( !is_array($cache) )
            $cache = array();

        if ( ! isset( $args['widget_id'] ) )
            $args['widget_id'] = $this->id;

        if ( isset( $cache[ $args['widget_id'] ] ) ) {
            echo wp_specialchars_decode(esc_attr($cache[ $args['widget_id'] ]));
            return;
        }

        ob_start();
        extract($args);

        $title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'Search', 'uncut' );
        $title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

        ?>
        <?php echo wp_specialchars_decode(esc_attr($before_widget),ENT_QUOTES); ?>
        <div class="sidebar-widget-content">
           <div class="sidebar-search">
              <form action="<?php echo esc_url(home_url('/')); ?>">
                 <div class="sidebar-search-input">
                    <input type="search" name="s" placeholder="<?php echo esc_attr__('Search...', 'uncut' );?>">
                    <button type="submit">
                       <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                             d="M7.22222 13.4444C10.6587 13.4444 13.4444 10.6587 13.4444 7.22222C13.4444 3.78578 10.6587 1 7.22222 1C3.78578 1 1 3.78578 1 7.22222C1 10.6587 3.78578 13.4444 7.22222 13.4444Z"
                             stroke="#141820" stroke-width="1.5" stroke-linecap="round"
                             stroke-linejoin="round" />
                          <path d="M15 15.0002L11.6167 11.6169" stroke="#141820"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                       </svg>
                    </button>
                 </div>
              </form>
           </div>
        </div>
        <?php echo wp_specialchars_decode(esc_attr($after_widget)); ?>
    <?php
        // Reset the global $the_post as this query will have stomped on it
   

        $cache[$args['widget_id']] = ob_get_flush();
        wp_cache_set('uncut_widget_search', $cache, 'widget');
    }

    function update( $new_instance, $old_instance ) {
        $instance = $old_instance;
        $instance['title'] = strip_tags($new_instance['title']);

        $alloptions = wp_cache_get( 'alloptions', 'options' );
        if ( isset($alloptions['widget_search']) )
            delete_option('widget_search');

        return $instance;
    }

    function form( $instance ) {
        $title     = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
?>
        <p><label for="<?php echo esc_attr($this->get_field_id( 'title' )); ?>"><?php esc_html_e( 'Title:', 'uncut' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'title' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'title' )); ?>" type="text" value="<?php echo esc_attr($title); ?>" /></p>

      
<?php
    }
}

class uncut_widget_menu extends WP_Widget {

    function __construct() {
        $widget_ops = array('classname' => 'widget_menu', 'description' => esc_html__( "Mega Menu Item", 'uncut') );
        parent::__construct('menu', esc_html__('Menu Item', 'uncut'), $widget_ops);
        $this->alt_option_name = 'widget_menu';

    }

    function widget($args, $instance) {
        $cache = wp_cache_get('uncut_widget_menu', 'widget');

        if ( !is_array($cache) )
            $cache = array();

        if ( ! isset( $args['widget_id'] ) )
            $args['widget_id'] = $this->id;

        if ( isset( $cache[ $args['widget_id'] ] ) ) {
            echo wp_specialchars_decode(esc_attr($cache[ $args['widget_id'] ]));
            return;
        }

        ob_start();
        extract($args);

        $title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : esc_html__( 'Title', 'uncut' );
        $title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

        $link_button = ( ! empty( $instance['link_button'] ) ) ? $instance['link_button'] : esc_html__( 'Link', 'uncut' );
        $link_button = apply_filters( 'widget_link_button', $link_button, $instance, $this->id_base );

        $image_upload = ( ! empty( $instance['image_upload'] ) ) ? $instance['image_upload'] : esc_html__( 'Image', 'uncut' );
        $image_upload = apply_filters( 'widget_image_upload', $image_upload, $instance, $this->id_base );

        ?>
        <?php echo wp_specialchars_decode(esc_attr($before_widget),ENT_QUOTES); ?>
        <div class="col homemenu">
            <div class="homemenu-thumb-wrap mb-20">
               <div class="homemenu-thumb fix">
                  <a href="<?php echo ( $instance['link_button'] ); ?>"><img src="<?php echo esc_url( $image_upload ); ?>" alt=""></a>
               </div>
            </div>
            <div class="homemenu-content text-center">
               <?php if ( ! empty( $instance['title'] ) ) : ?>
               <h4 class="homemenu-title">
                  <a href="<?php echo ( $instance['link_button'] ); ?>"><?php echo ( $instance['title'] ); ?></a>
               </h4>
               <?php endif; ?>
            </div>
        </div>

        <?php echo wp_specialchars_decode(esc_attr($after_widget)); ?>
    <?php
        // Reset the global $the_post as this query will have stomped on it
   

        $cache[$args['widget_id']] = ob_get_flush();
        wp_cache_set('uncut_widget_menu', $cache, 'widget');
    }

    function update( $new_instance, $old_instance ) {
        $instance = $old_instance;
        $instance['title'] = strip_tags($new_instance['title']);
        $instance['link_button'] = strip_tags($new_instance['link_button']);
        $instance['image_upload'] = strip_tags($new_instance['image_upload']);

        $alloptions = wp_cache_get( 'alloptions', 'options' );
        if ( isset($alloptions['widget_menu']) )
            delete_option('widget_menu');

        return $instance;
    }

    function form( $instance ) {
        $title = isset( $instance['title'] ) ? esc_attr( $instance['title'] ) : '';
        $link_button = isset( $instance['link_button'] ) ? esc_attr( $instance['link_button'] ) : '';
        $image_upload = isset( $instance['image_upload'] ) ? esc_url( $instance['image_upload'] ) : '';
        $image_field_id = $this->get_field_id( 'image_upload' );
        $image_field_name = $this->get_field_name( 'image_upload' );
    ?>
        <p><label for="<?php echo esc_attr($this->get_field_id( 'title' )); ?>"><?php esc_html_e( 'Title:', 'uncut' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'title' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'title' )); ?>" type="text" value="<?php echo esc_attr($title); ?>" /></p>

        <p><label for="<?php echo esc_attr($this->get_field_id( 'link_button' )); ?>"><?php esc_html_e( 'Link:', 'uncut' ); ?></label>
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id( 'link_button' )); ?>" name="<?php echo esc_attr($this->get_field_name( 'link_button' )); ?>" type="text" value="<?php echo esc_attr($link_button); ?>" /></p>

        <p>
            <label for="<?php echo esc_attr( $image_field_id ); ?>"><?php esc_html_e( 'Image:', 'uncut' ); ?></label><br>
            <img class="uncut-img-preview" src="<?php echo $image_upload; ?>" style="max-width:100%; height:auto; display: <?php echo ($image_upload ? 'block' : 'none'); ?>; margin-bottom:10px;">
            <input type="hidden" class="widefat image-url-field" id="<?php echo esc_attr($image_field_id); ?>" name="<?php echo esc_attr($image_field_name); ?>" value="<?php echo esc_attr($image_upload); ?>" />
            <button class="button select-media-button"><?php esc_html_e('Select Image', 'uncut'); ?></button>
        </p>
    <?php
    }
}


function uncut_register_custom_widgets() {
    register_widget( 'uncut_widget_search' );
    register_widget( 'uncut_widget_newss' );
    register_widget( 'uncut_widget_menu' );
}
add_action( 'widgets_init', 'uncut_register_custom_widgets' );    