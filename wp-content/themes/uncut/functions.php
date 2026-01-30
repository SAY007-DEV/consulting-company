<?php
$uncut_redux_demo = get_option('redux_demo');

//Custom fields:
require_once get_template_directory() . '/framework/wp_bootstrap_navwalker.php';
require_once get_template_directory() . '/framework/class-ocdi-importer.php';
//Theme Set up:
function uncut_theme_setup() {
  /*
   * This theme uses a custom image size for featured images, displayed on
   * "standard" posts and pages.
   */
  add_theme_support('post-formats', array('image', 'video') );
  add_theme_support('custom-header' ); 
  add_theme_support('custom-background' );
  $lang = get_template_directory_uri() . '/languages';
  load_theme_textdomain('uncut', $lang);
  add_theme_support('post-thumbnails' );
  // Adds RSS feed links to <head> for posts and comments.
  add_theme_support('automatic-feed-links' );
  // Switches default core markup for search form, comment form, and comments
  // to output valid HTML5.
  add_theme_support('title-tag' );
  add_theme_support('html5', array( 'search-form', 'comment-form', 'comment-list' ) );
  // This theme uses wp_nav_menu() in one location.
  register_nav_menus( array(
    'primary' =>  esc_html__('Primary Menu', 'uncut' ),
    'medical' =>  esc_html__('Menu of Medical Pages.', 'uncut' ),
    'corporate' =>  esc_html__('Menu of Corporate Pages.', 'uncut' ),
    'beauty' =>  esc_html__('Menu of Beauty Salon Pages.', 'uncut' ),
    'pizza' =>  esc_html__('Menu of Pizza Pages.', 'uncut' ),
    'lawyer' =>  esc_html__('Menu of Lawyer Pages.', 'uncut' ),
    'currency' =>  esc_html__('Menu of Crypto Currency Pages.', 'uncut' ),
    'charity' =>  esc_html__('Menu of Charity Pages.', 'uncut' ),
    'it-solution' =>  esc_html__('Menu of IT Solution Pages.', 'uncut' ),
    'digital' =>  esc_html__('Menu of Digital Agency Pages.', 'uncut' ),
    'footer-medical' =>  esc_html__('Menu of Footer Medical Pages.', 'uncut' ),
    'footer-beauty' =>  esc_html__('Menu of Footer Beauty Salon Pages.', 'uncut' ),
    'footer-pizza' =>  esc_html__('Menu of Footer Pizza Pages.', 'uncut' ),
    'footer-lawyer' =>  esc_html__('Menu of Footer Lawyer Pages.', 'uncut' ),
    'footer-charity' =>  esc_html__('Menu of Footer Charity Pages.', 'uncut' ),
    'showcase' =>  esc_html__('Menu of Portfolio Showcase Pages.', 'uncut' ),
    'service-corporate' =>  esc_html__('Menu of Sidebar Service Details Corporate.', 'uncut' ),
    'service-itsolution' =>  esc_html__('Menu of Sidebar Service Details IT Solution.', 'uncut' ),
    'service-digital' =>  esc_html__('Menu of Sidebar Service Details Digital.', 'uncut' ),
    'service-lawyer' =>  esc_html__('Menu of Sidebar Service Details Lawyer.', 'uncut' ),
    'service-beauty' =>  esc_html__('Menu of Sidebar Service Details Beauty Salon.', 'uncut' ),
    'causes-charity' =>  esc_html__('Menu of Sidebar Causes Charity Details.', 'uncut' ),
  ) );
    // This theme uses its own gallery styles.
}
add_action( 'after_setup_theme', 'uncut_theme_setup' );
if ( ! isset( $content_width ) ) $content_width = 900;

function uncut_theme_scripts_styles() {
    $uncut_redux_demo = get_option('redux_demo');
    $protocol = is_ssl() ? 'https' : 'http';
    wp_enqueue_style('bootstrap', get_template_directory_uri().'/assets/css/bootstrap.css');
    wp_enqueue_style('swiper-bundle', get_template_directory_uri().'/assets/css/swiper-bundle.css'); 
    wp_enqueue_style('magnific-popup', get_template_directory_uri().'/assets/css/magnific-popup.css');
    wp_enqueue_style('font-awesome-pro', get_template_directory_uri().'/assets/css/font-awesome-pro.css');
    wp_enqueue_style('spacing', get_template_directory_uri().'/assets/css/spacing.css');
    wp_enqueue_style('uncut-main', get_template_directory_uri().'/assets/css/main.css');
    wp_enqueue_style('uncut-css', get_stylesheet_uri(), array(), '2025-08-30' );  

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) )
    wp_enqueue_script( 'comment-reply' );

    //Javascript
    wp_enqueue_script('bootstrap', get_template_directory_uri().'/assets/js/bootstrap.min.js',array(),false,true);
    wp_enqueue_script('swiper', get_template_directory_uri().'/assets/js/swiper.min.js',array(),false,true);
    wp_enqueue_script('magnific-popup', get_template_directory_uri().'/assets/js/magnific-popup.min.js',array(),false,true);
    wp_enqueue_script('jquery-nice-select', get_template_directory_uri().'/assets/js/jquery.nice-select.min.js',array(),false,true);
    wp_enqueue_script('isotope', get_template_directory_uri().'/assets/js/isotope.min.js',array(),false,true);
    wp_enqueue_script('imagesloaded-pkgd', get_template_directory_uri().'/assets/js/imagesloaded.pkgd.min.js',array(),false,true);
    wp_enqueue_script('anime', get_template_directory_uri().'/assets/js/anime.min.js',array(),false,true);
    wp_enqueue_script('jquery-parallax', get_template_directory_uri().'/assets/js/jquery.parallax.js',array(),false,true);
    wp_enqueue_script('jarallax', get_template_directory_uri().'/assets/js/jarallax.min.js',array(),false,true);
    wp_enqueue_script('atropos', get_template_directory_uri().'/assets/js/Atropos.min.js',array(),false,true);
    wp_enqueue_script('easy-pie-chart', get_template_directory_uri().'/assets/js/easy-pie-chart.min.js',array(),false,true);
    wp_enqueue_script('slider-init', get_template_directory_uri().'/assets/js/slider-init.js',array(),false,true); 
    wp_enqueue_script('uncut-main', get_template_directory_uri().'/assets/js/main.js',array(),false,true);
}
  
add_action( 'wp_enqueue_scripts', 'uncut_theme_scripts_styles' );

// Widget Sidebar
function uncut_widgets_init() {
  register_sidebar( array(
    'name'          => esc_html__( 'Primary Sidebar', 'uncut' ),
    'id'            => 'sidebar-1',        
    'description'   => esc_html__( 'Appears in the sidebar section of blog pages.', 'uncut' ),        
    'before_widget' => '<div class="col-xl-12  col-lg-12  col-md-6  col-sm-12 col-12">
                            <div id="%1$s" class="sidebar-widget mb-45 %2$s">',        
    'after_widget'  => '</div></div>',        
    'before_title'  => '<h3 class="tp-ff-jakarta fs-24 fs-sm-40 lh-1 ls-m-4 tp-text-common-black-3 mb-30">',        
    'after_title'   => '</h3>'
  ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Medical Widget 1', 'uncut' ),
    'id'            => 'footer-medical-widget-1',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-ff-poppins fw-600 fs-26 ls-m-2 tp-text-common-white mb-40">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Medical Widget 2', 'uncut' ),
    'id'            => 'footer-medical-widget-2',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-ff-poppins fw-600 fs-26 ls-m-2 tp-text-common-white mb-40">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Corporate Widget 1', 'uncut' ),
    'id'            => 'footer-corporate-widget-1',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-35 tp-ff-jakarta fs-20 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Corporate Widget 2', 'uncut' ),
    'id'            => 'footer-corporate-widget-2',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-35 tp-ff-jakarta fs-20 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Corporate Widget 3', 'uncut' ),
    'id'            => 'footer-corporate-widget-3',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-40 tp-ff-jakarta fs-20 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Beauty Widget 1', 'uncut' ),
    'id'            => 'footer-beauty-widget-1',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-25 tp-ff-yeseva fw-400 fs-24 tp-text-common-white ls-m-1">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Beauty Widget 2', 'uncut' ),
    'id'            => 'footer-beauty-widget-2',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-30 tp-ff-yeseva fw-400 fs-24 tp-text-common-white ls-m-1">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Beauty Widget 3', 'uncut' ),
    'id'            => 'footer-beauty-widget-3',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-30 tp-ff-yeseva fw-400 fs-24 tp-text-common-white ls-m-1">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Pizza Widget 1', 'uncut' ),
    'id'            => 'footer-pizza-widget-1',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-ff-roboto fs-26 tp-text-common-black-2 mb-40">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Pizza Widget 2', 'uncut' ),
    'id'            => 'footer-pizza-widget-2',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-ff-roboto fs-26 tp-text-common-black-2 mb-40">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Lawyer Widget 1', 'uncut' ),
    'id'            => 'footer-lawyer-widget-1',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-30 tp-ff-body fw-600 fs-24 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Lawyer Widget 2', 'uncut' ),
    'id'            => 'footer-lawyer-widget-2',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-30 tp-ff-body fw-600 fs-24 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Lawyer Widget 3', 'uncut' ),
    'id'            => 'footer-lawyer-widget-3',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-30 tp-ff-body fw-600 fs-24 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Currency Widget 1', 'uncut' ),
    'id'            => 'footer-currency-widget-1',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-35 tp-ff-poppins fw-600 fs-20 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Currency Widget 2', 'uncut' ),
    'id'            => 'footer-currency-widget-2',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-25 tp-ff-poppins fw-600 fs-20 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Currency Widget 3', 'uncut' ),
    'id'            => 'footer-currency-widget-3',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-25 tp-ff-poppins fw-600 fs-20 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Charity Widget 1', 'uncut' ),
    'id'            => 'footer-charity-widget-1',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-ff-libre fs-18 tp-text-common-white lh-26 mb-20">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Charity Widget 2', 'uncut' ),
    'id'            => 'footer-charity-widget-2',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-ff-libre fs-18 tp-text-common-white lh-26 mb-20">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Charity Widget 3', 'uncut' ),
    'id'            => 'footer-charity-widget-3',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-ff-libre fs-18 tp-text-common-white lh-26 mb-25">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer IT Solution Widget 1', 'uncut' ),
    'id'            => 'footer-it-widget-1',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-20 tp-ff-grotesk fs-24 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer IT Solution Widget 2', 'uncut' ),
    'id'            => 'footer-it-widget-2',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-20 tp-ff-grotesk fs-24 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer IT Solution Widget 3', 'uncut' ),
    'id'            => 'footer-it-widget-3',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h3 class="tp-footer-cpr-title mb-20 tp-ff-grotesk fs-24 tp-text-common-white ls-m-2">',        
    'after_title'   => '</h3>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Digital & Showcase Widget 1', 'uncut' ),
    'id'            => 'footer-digital-widget-1',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h4 class="tp-ff-body fs-22 mb-30">',        
    'after_title'   => '</h4>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Footer Digital & Showcase Widget 2', 'uncut' ),
    'id'            => 'footer-digital-widget-2',               
    'before_widget' => '',        
    'after_widget'  => '',    
    'before_title'  => '<h4 class="tp-ff-body fs-22 mb-30">',        
    'after_title'   => '</h4>'
    ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Service Corporate Sidebar', 'uncut' ),
    'id'            => 'sidebar-service-corporate',        
    'description'   => esc_html__( 'Appears in the sidebar section of service corporate details .', 'uncut' ),        
    'before_widget' => '',        
    'after_widget'  => '',        
    'before_title'  => '',        
    'after_title'   => ''
  ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Service Beauty Details Sidebar', 'uncut' ),
    'id'            => 'sidebar-service-beauty',        
    'description'   => esc_html__( 'Appears in the sidebar section of service beauty details .', 'uncut' ),        
    'before_widget' => '',        
    'after_widget'  => '',        
    'before_title'  => '',        
    'after_title'   => ''
  ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Service IT Solution Sidebar', 'uncut' ),
    'id'            => 'sidebar-service-it',        
    'description'   => esc_html__( 'Appears in the sidebar section of service it solution details .', 'uncut' ),        
    'before_widget' => '',        
    'after_widget'  => '',        
    'before_title'  => '',        
    'after_title'   => ''
  ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Service Digital Sidebar', 'uncut' ),
    'id'            => 'sidebar-service-digital',        
    'description'   => esc_html__( 'Appears in the sidebar section of service digital details .', 'uncut' ),        
    'before_widget' => '',        
    'after_widget'  => '',        
    'before_title'  => '',        
    'after_title'   => ''
  ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Causes Charity Details Sidebar', 'uncut' ),
    'id'            => 'sidebar-causes-charity',        
    'description'   => esc_html__( 'Appears in the sidebar section of causes charity details .', 'uncut' ),        
    'before_widget' => '',        
    'after_widget'  => '',        
    'before_title'  => '',        
    'after_title'   => ''
  ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Service Lawyer Details Sidebar', 'uncut' ),
    'id'            => 'sidebar-service-lawyer',        
    'description'   => esc_html__( 'Appears in the sidebar section of service lawyer details .', 'uncut' ),        
    'before_widget' => '',        
    'after_widget'  => '',        
    'before_title'  => '',        
    'after_title'   => ''
  ) );

  register_sidebar( array(
    'name'          => esc_html__( 'Lawyer Details Sidebar', 'uncut' ),
    'id'            => 'sidebar-lawyer',        
    'description'   => esc_html__( 'Appears in the sidebar section of lawyer details .', 'uncut' ),        
    'before_widget' => '',        
    'after_widget'  => '',        
    'before_title'  => '',        
    'after_title'   => ''
  ) );

  register_sidebar(array(
    'name'          => 'Mega Menu Widgets',
    'id'            => 'mega_menu_widgets',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => '',
  ));

}
add_action( 'widgets_init', 'uncut_widgets_init' );

function uncut_override_mce_options($initArray) {
    $opts = '*[*]';
    $initArray['valid_elements'] = $opts;
    $initArray['extended_valid_elements'] = $opts;
    return $initArray;
} 
add_filter('tiny_mce_before_init', 'uncut_override_mce_options');

function uncut_move_comment_field_to_bottom( $fields ) {
    $comment_field = $fields['comment'];
    unset( $fields['comment'] );
    $fields['comment'] = $comment_field;
    return $fields;
}
add_filter( 'comment_form_fields', 'uncut_move_comment_field_to_bottom');

//function tag widgets
function uncut_tag_cloud_widget($args) {
  $args['number'] = 0; //adding a 0 will display all tags
  $args['largest'] = 18; //largest tag
  $args['smallest'] = 11; //smallest tag
  $args['unit'] = 'px'; //tag font unit
  $args['format'] = 'list'; //ul with a class of wp-tag-cloud
  $args['exclude'] = array(20, 80, 92); //exclude tags by ID
  return $args;
}

add_filter( 'widget_tag_cloud_args', 'uncut_tag_cloud_widget' );

add_filter('wpcf7_autop_or_not', '__return_false');

function uncut_excerpt() {
  $uncut_redux_demo = get_option('redux_demo');
  if(isset($uncut_redux_demo['blog_excerpt'])){
    $limit = $uncut_redux_demo['blog_excerpt'];
  }else{
    $limit = 30;
  }
  $excerpt = explode(' ', get_the_excerpt(), $limit);
  if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'';
  } else {
    $excerpt = implode(" ",$excerpt);
  }
  $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
  return $excerpt;
}

function uncut_set_post_views($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);

    if ($count == '') {
        $count = 0;
        delete_post_meta($postID, $count_key); 
        add_post_meta($postID, $count_key, '1');
    } else {
        $count++;
        update_post_meta($postID, $count_key, $count);
    }
}

add_action( 'ocdi/after_import', 'uncut_my_ocdi_after_import_elementor', 20 );
function uncut_my_ocdi_after_import_elementor( $selected_import = null ) {
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }

    if ( method_exists( '\Elementor\Plugin', 'instance' ) && isset( \Elementor\Plugin::instance()->files_manager ) ) {
        try {
            \Elementor\Plugin::instance()->files_manager->clear_cache();
        } catch ( \Exception $e ) {

        }
    }

    $args = [
        'post_type'      => [ 'page', 'post' ],
        'posts_per_page' => -1,
        'meta_query'     => [
            [
                'key'     => '_elementor_data',
                'compare' => 'EXISTS',
            ],
        ],
        'fields' => 'ids',
    ];
    $posts = get_posts( $args );

    if ( ! empty( $posts ) && method_exists( '\Elementor\Plugin', 'instance' ) && isset( \Elementor\Plugin::instance()->documents ) ) {
        foreach ( $posts as $post_id ) {
            try {
                $doc = \Elementor\Plugin::instance()->documents->get( $post_id );
                if ( $doc && method_exists( $doc, 'save' ) ) {
                    $doc->save( [] );
                }
            } catch ( \Exception $e ) {
            }
        }
    }
}

function uncut_get_post_views($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);

    if ($count == '') {
        return "0";
    }

    return $count . ' ';
}

function uncut_search_form( $form ) {
  $form = '
  <form  method="get" action="' . esc_url(home_url('/')) . '"> 
    <input type="text"  placeholder="'.esc_attr__('Search', 'uncut').'" value="' . get_search_query() . '" name="s" > 
    <button type="submit"><i class="icon fa fa-search"></i></button>
  </form>
  ';
  return $form;
}
add_filter( 'get_search_form', 'uncut_search_form' );

function uncut_theme_comment($comment, $args, $depth) {
   $GLOBALS['comment'] = $comment; ?>
    <?php if(get_avatar($comment,$size='80' )!=''){?>
    <li class="d-block">
       <div class="tp-postbox-comment-avatar mr-25">
          <?php echo get_avatar($comment,$size='80' ); ?>
       </div>
       <div class="pl-120">
          <span class="fs-15 tp-ff-jakarta tp-text-grey-3 d-block fw-500 ls-m-2 lh-1.1 mb-15"> <?php comment_time(get_option('date_format')); ?></span>
          <h5 class="tp-ff-jakarta fs-24 tp-text-common-black-3 ls-m-2 fw-600 lh-1 mb-20"><?php printf( get_comment_author_link()) ?></h5>
          <?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?>
          <?php comment_text() ?>
       </div>
    </li>
    <?php }else{?>
    <li class="nopd d-block">
       <div class="pl-120">
          <span class="fs-15 tp-ff-jakarta tp-text-grey-3 d-block fw-500 ls-m-2 lh-1.1 mb-15"> <?php comment_time(get_option('date_format')); ?></span>
          <h5 class="tp-ff-jakarta fs-24 tp-text-common-black-3 ls-m-2 fw-600 lh-1 mb-20"><?php printf( get_comment_author_link()) ?></h5>
          <?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?>
          <?php comment_text() ?>
       </div>
    </li>
    <?php }?>
<?php
}

/**
 * This file represents an example of the code that themes would use to register
 * the required plugins.
 *
 * It is expected that theme authors would copy and paste this code into their
 * functions.php file, and amend to suit.
 *
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.6.1
 * @author     Thomas Griffin <thomasgriffinmedia.com>
 * @author     Gary Jones <gamajo.com>
 * @copyright  Copyright (c) 2014, Thomas Griffin
 * @license    http://opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       https://github.com/thomasgriffin/TGM-Plugin-Activation
 */
/**
 * Include the TGM_Plugin_Activation class.
 */
require_once get_template_directory() . '/framework/class-tgm-plugin-activation.php';
add_action( 'tgmpa_register', 'uncut_theme_register_required_plugins' );
/**
 * Register the required plugins for this theme.
 *
 * In this example, we register two plugins - one included with the TGMPA library
 * and one from the .org repo.
 *
 * The variable passed to tgmpa_register_plugins() should be an array of plugin
 * arrays.
 *
 * This function is hooked into tgmpa_init, which is fired within the
 * TGM_Plugin_Activation class constructor.
 */

add_action( 'admin_enqueue_scripts', function() {
    wp_enqueue_media();
    wp_add_inline_script( 'jquery', "
        jQuery(document).ready(function($){
            function initUploader(container){
                container.find('.select-media-button').off('click').on('click', function(e){
                    e.preventDefault();
                    var button = $(this);
                    var preview = button.siblings('.uncut-img-preview');
                    var input = button.siblings('.image-url-field');

                    var frame = wp.media({
                        title: 'Select or Upload an Image',
                        button: {
                            text: 'Use this image'
                        },
                        multiple: false
                    });

                    frame.on('select', function() {
                        var attachment = frame.state().get('selection').first().toJSON();
                        input.val(attachment.url).trigger('change');
                        preview.attr('src', attachment.url).show();
                    });

                    frame.open();
                });
            }

            // Run on init
            $('.widget-content').each(function(){
                initUploader($(this));
            });

            // When widgets are updated or added
            $(document).on('widget-updated widget-added', function(event, widget){
                initUploader(widget);
            });
        });
    ");
});
 
function uncut_theme_register_required_plugins() {
    /**
     * Array of plugin arrays. Required keys are name and slug.
     * If the source is NOT from the .org repo, then source is also required.
     */
    $plugins = array(
        // This is an example of how to include a plugin from the WordPress Plugin Repository.
      array(
            'name'      => esc_html__( 'One Click Demo Import', 'uncut' ),
            'slug'      => 'one-click-demo-import',
            'required'  => true,
        ), 
      array(
            'name'      => esc_html__( 'Contact Form 7', 'uncut' ),
            'slug'      => 'contact-form-7',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'Classic Editor', 'uncut' ),
            'slug'      => 'classic-editor',
            'required'  => true,
        ), 
      array(
            'name'      => esc_html__( 'Classic Widgets', 'uncut' ),
            'slug'      => 'classic-widgets',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'Widget Importer & Exporter', 'uncut' ),
            'slug'      => 'widget-importer-&-exporter',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'Elementor', 'uncut' ),
            'slug'      => 'elementor',
            'required'  => true,
        ),
      array(
            'name'                     => esc_html__( 'Uncut Common', 'uncut' ),
            'slug'                     => 'uncut-common',
            'required'                 => true,
            'source'                   => get_template_directory() . '/framework/plugins/uncut-common.zip',
        ),
      array(
            'name'                     => esc_html__( 'Uncut Elementor', 'uncut' ),
            'slug'                     => 'uncut-elementor',
            'required'                 => true,
            'source'                   => get_template_directory() . '/framework/plugins/uncut-elementor.zip',
        ),
    );
    /**
     * Array of configuration settings. Amend each line as needed.
     * If you want the default strings to be available under your own theme domain,
     * leave the strings uncommented.
     * Some of the strings are added into a sprintf, so see the comments at the
     * end of each line for what each argument will be.
     */
    $config = array(
        'default_path' => '',                      // Default absolute path to pre-packaged plugins.
        'menu'         => 'tgmpa-install-plugins', // Menu slug.
        'has_notices'  => true,                    // Show admin notices or not.
        'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
        'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
        'is_automatic' => false,                   // Automatically activate plugins after installation or not.
        'message'      => '',                      // Message to output right before the plugins table.
        'strings'      => array(
            'page_title'                      => esc_html__( 'Install Required Plugins', 'uncut' ),
            'menu_title'                      => esc_html__( 'Install Plugins', 'uncut' ),
            'installing'                      => esc_html__( 'Installing Plugin: %s', 'uncut' ), // %s = plugin name.
            'oops'                            => esc_html__( 'Something went wrong with the plugin API.', 'uncut' ),
            'notice_can_install_required'     => _n_noop( 'This theme requires the following plugin: %1$s.', 'This theme requires the following plugins: %1$s.', 'uncut' ), // %1$s = plugin name(s).
            'notice_can_install_recommended'  => _n_noop( 'This theme recommends the following plugin: %1$s.', 'This theme recommends the following plugins: %1$s.', 'uncut' ), // %1$s = plugin name(s).
            'notice_cannot_install'           => _n_noop( 'Sorry, but you do not have the correct permissions to install the %s plugin. Contact the administrator of this site for help on getting the plugin installed.', 'Sorry, but you do not have the correct permissions to install the %s plugins. Contact the administrator of this site for help on getting the plugins installed.', 'uncut' ), // %1$s = plugin name(s).
            'notice_can_activate_required'    => _n_noop( 'The following required plugin is currently inactive: %1$s.', 'The following required plugins are currently inactive: %1$s.', 'uncut' ), // %1$s = plugin name(s).
            'notice_can_activate_recommended' => _n_noop( 'The following recommended plugin is currently inactive: %1$s.', 'The following recommended plugins are currently inactive: %1$s.', 'uncut' ), // %1$s = plugin name(s).
            'notice_cannot_activate'          => _n_noop( 'Sorry, but you do not have the correct permissions to activate the %s plugin. Contact the administrator of this site for help on getting the plugin activated.', 'Sorry, but you do not have the correct permissions to activate the %s plugins. Contact the administrator of this site for help on getting the plugins activated.', 'uncut' ), // %1$s = plugin name(s).
            'notice_ask_to_update'            => _n_noop( 'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.', 'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.', 'uncut' ), // %1$s = plugin name(s).
            'notice_cannot_update'            => _n_noop( 'Sorry, but you do not have the correct permissions to update the %s plugin. Contact the administrator of this site for help on getting the plugin updated.', 'Sorry, but you do not have the correct permissions to update the %s plugins. Contact the administrator of this site for help on getting the plugins updated.', 'uncut' ), // %1$s = plugin name(s).
            'install_link'                    => _n_noop( 'Begin installing plugin', 'Begin installing plugins', 'uncut' ),
            'activate_link'                   => _n_noop( 'Begin activating plugin', 'Begin activating plugins', 'uncut' ),
            'return'                          => esc_html__( 'Return to Required Plugins Installer', 'uncut' ),
            'plugin_activated'                => esc_html__( 'Plugin activated successfully.', 'uncut' ),
            'complete'                        => esc_html__( 'All plugins installed and activated successfully. %s', 'uncut' ), // %s = dashboard link.
            'nag_type'                        => 'updated' // Determines admin notice type - can only be 'updated', 'update-nag' or 'error'.
        )
    );
    tgmpa( $plugins, $config );
}

?>