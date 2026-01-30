<?php
    $uncut_redux_demo = get_option('redux_demo');
    get_header(); 
?>
<?php if(isset($uncut_redux_demo['blog_banner_image']['url']) && $uncut_redux_demo['blog_banner_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing pt-140 fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url($uncut_redux_demo['blog_banner_image']['url']); ?>" >
<?php }else{ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing pt-140 fix p-relative z-index-1 bg-position">
<?php } ?>
    <?php if(isset($uncut_redux_demo['blog_animation'])  && $uncut_redux_demo['blog_animation'] == 1){ ?>
    <div class="shape-image-animation tp-hero-cpr-shape p-0 w-100 d-none d-md-block">
        <svg xmlns="http://www.w3.org/2000/svg" height="400" viewBox="0 180 2500 200" fill="#ffffff"> 
            <path class="st1" d="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250">
            <animate
                attributeName="d"
                dur="5s"
                values="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250;
                        M 0 250 C 400 50 400 400 3000 250 L 3000 550 L 0 550 L 0 250;
                        M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250"
                repeatCount="indefinite"
                />
            </path>
        </svg>
    </div> 
    <?php } ?>
    <div class="tp-breadcrumb-cpr-overly"></div> 
    <div class="container-1230 container">
        <div class="row">
            <div class="col-12">
                <div class="text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <h2 class="tp-text-common-white tp-ff-jakarta fs-60 ls-m-4 mb-5">
                        <?php if(isset($uncut_redux_demo['blog_title'])){?>
                        <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['blog_title']));?>
                        <?php }else{?>
                        <?php echo esc_html__( 'Blog', 'uncut' );
                        }
                        ?>
                    </h2>
                    <p class="tp-text-border-2 lh-28 fs-17 fw-500 tp-ff-jakarta">
                        <?php if(isset($uncut_redux_demo['blog_subtitle'])){?>
                        <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['blog_subtitle']));?>
                        <?php }else{?>
                        <?php echo esc_html__( 'Latest articles from our blog post', 'uncut' );
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="tp-blog-area pt-140 pb-140">
    <div class="container container-1230">
        <div class="row">
            <?php if ( is_active_sidebar( 'sidebar-1' ) ){?>
            <div class="col-xl-8  col-lg-8  col-md-12">
            <?php }else{ ?>
            <div class="col-xl-12  col-lg-12  col-md-12">
            <?php } ?>
                <?php
                    while (have_posts()): the_post();
                ?>
                <?php $link_facebook_share = get_post_meta(get_the_ID(),'_cmb_link_facebook_share', true); ?>
                <?php $link_twitter_share = get_post_meta(get_the_ID(),'_cmb_link_twitter_share', true); ?>
                <?php $link_instagram_share = get_post_meta(get_the_ID(),'_cmb_link_instagram_share', true); ?>
                <?php $link_youtube_share = get_post_meta(get_the_ID(),'_cmb_link_youtube_share', true); ?>
                <?php $video_link = get_post_meta(get_the_ID(),'_cmb_video_link', true); ?>
                <?php $featured_image_3 = get_post_meta(get_the_ID(),'_cmb_featured_image_3', true); ?>
                <?php if( has_post_format( 'image' ) ) {?>
                <div class="postbox-wrapper tp-blog-cpr-item tp-round-10 p-relative mb-40">
                    <?php if (wp_get_attachment_url($featured_image_3) !='')  { ?>
                    <div class="postbox-thumb p-relative">
                       <a href="<?php the_permalink(); ?>">
                          <img class="w-100 tp-round-6" src="<?php echo wp_get_attachment_url($featured_image_3);?>" alt="<?php the_title_attribute(); ?>">
                       </a>
                    </div>
                    <?php }elseif( has_post_thumbnail() ) { ?>
                    <div class="postbox-thumb p-relative">
                       <a href="<?php the_permalink(); ?>">
                          <img class="w-100 tp-round-6" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="<?php the_title_attribute(); ?>">
                       </a>
                    </div>
                    <?php } ?>
                    <div class="postbox-content">
                       <div class="postbox-meta d-block align-items-center">
                                <?php 
                                    $categories = get_the_category();
                                    if ( ! empty( $categories ) ) {
                                        $links = array();
                                        foreach ( $categories as $category ) {
                                            $link = sprintf(
                                                '<a class="cat" href="%1$s">%2$s</a>',
                                                esc_url( get_category_link( $category->term_id ) ),
                                                esc_html( $category->name )
                                            );
                                            $links[] = $link;
                                        }
                                        echo implode( ' ', $links ); 
                                    }
                                ?>
                            <span><?php the_time(get_option('date_format')); ?></span>
                            <?php if ( is_sticky() ) echo '<span class="sticky">' . esc_html__( 'Sticky', 'uncut' ) . '</span>';?>
                       </div>
                       <h3 class="tp-ff-jakarta fw-600 mb-15 fs-28 ls-m-2 lh-32 tp-text-common-black-3">
                          <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                       </h3>
                       <div class="postbox-text">
                          <p class="lh-32 tp-ff-jakarta fs-17 tp-text-grey-4 mb-20">
                            <?php if(isset($uncut_redux_demo['blog_excerpt'])){?>
                            <?php echo esc_attr(uncut_excerpt($uncut_redux_demo['blog_excerpt'])); ?>
                            <?php }else{?>
                            <?php echo esc_attr(uncut_excerpt(40)); ?>
                            <?php } ?>
                          </p>
                       </div>
                       <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="postbox-author-thumb">
                                    <?php echo get_avatar(get_the_author_meta('user_email'),$size='44', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=44' );?>
                                </div>
                                <div class="postbox-author-info">
                                    <span class="postbox-author-title tp-ff-jakarta fw-500 fs-15 tp-text-common-black-3"><?php the_author_posts_link(); ?></span>
                                </div>
                            </div>
                       </div>
                    </div>
                </div>
                <?php } elseif ( has_post_format( 'video' )) { ?>
                <div class="postbox-wrapper tp-blog-cpr-item tp-round-10 p-relative mb-40">
                    <div class="postbox-thumb-wrap p-relative">
                       <div class="postbox-thumb postbox-thumb-gradient p-relative">
                          <?php if (wp_get_attachment_url($featured_image_3) !='')  { ?>
                          <a href="<?php the_permalink(); ?>">
                             <img class="w-100 tp-round-6" src="<?php echo wp_get_attachment_url($featured_image_3);?>" alt="<?php the_title_attribute(); ?>">
                          </a>
                          <?php }elseif( has_post_thumbnail() ) { ?>
                          <a href="<?php the_permalink(); ?>">
                             <img class="w-100 tp-round-6" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="<?php the_title_attribute(); ?>">
                          </a>
                          <?php } ?>
                          <?php if (!empty($video_link)) : ?>
                          <div class="postbox-play-btn z-index-1">
                             <a class="popup-video" href="<?php echo esc_url($video_link); ?>">
                                <span>
                                   <svg width="15" height="18" viewBox="0 0 15 18" fill="none"
                                      xmlns="http://www.w3.org/2000/svg">
                                      <path d="M15 9L0 17.6603L0 0.339746L15 9Z" fill="#141820" />
                                   </svg>
                                </span>
                             </a>
                          </div>
                          <?php endif; ?>
                       </div>
                    </div>
                    <div class="postbox-content">
                       <div class="postbox-meta d-block align-items-center">
                            <?php 
                                    $categories = get_the_category();
                                    if ( ! empty( $categories ) ) {
                                        $links = array();
                                        foreach ( $categories as $category ) {
                                            $link = sprintf(
                                                '<a class="cat" href="%1$s">%2$s</a>',
                                                esc_url( get_category_link( $category->term_id ) ),
                                                esc_html( $category->name )
                                            );
                                            $links[] = $link;
                                        }
                                        echo implode( ' ', $links ); 
                                    }
                                ?>
                            <span><?php the_time(get_option('date_format')); ?></span>
                            <?php if ( is_sticky() ) echo '<span class="sticky">' . esc_html__( 'Sticky', 'uncut' ) . '</span>';?>
                       </div>
                       <h3 class="tp-ff-jakarta fw-600 mb-15 fs-28 ls-m-2 lh-32 tp-text-common-black-3">
                          <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                       </h3>
                       <div class="postbox-text">
                          <p class="lh-32 tp-ff-jakarta fs-17 tp-text-grey-4 mb-20">
                            <?php if(isset($uncut_redux_demo['blog_excerpt'])){?>
                            <?php echo esc_attr(uncut_excerpt($uncut_redux_demo['blog_excerpt'])); ?>
                            <?php }else{?>
                            <?php echo esc_attr(uncut_excerpt(40)); ?>
                            <?php } ?>
                          </p>
                       </div>
                       <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="postbox-author-thumb">
                                    <?php echo get_avatar(get_the_author_meta('user_email'),$size='44', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=44' );?>
                                </div>
                                <div class="postbox-author-info">
                                    <span class="postbox-author-title tp-ff-jakarta fw-500 fs-15 tp-text-common-black-3"><?php the_author_posts_link(); ?></span>
                                </div>
                            </div>
                       </div>
                    </div>
                </div>
                <?php }else{ ?>
                <div class="postbox-wrapper tp-blog-cpr-item tp-round-10 p-relative mb-40">
                    <?php if (wp_get_attachment_url($featured_image_3) !='')  { ?>
                    <div class="postbox-thumb p-relative">
                       <a href="<?php the_permalink(); ?>">
                          <img class="w-100 tp-round-6" src="<?php echo wp_get_attachment_url($featured_image_3);?>" alt="<?php the_title_attribute(); ?>">
                       </a>
                    </div>
                    <?php }elseif( has_post_thumbnail() ) { ?>
                    <div class="postbox-thumb p-relative">
                       <a href="<?php the_permalink(); ?>">
                          <img class="w-100 tp-round-6" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="<?php the_title_attribute(); ?>">
                       </a>
                    </div>
                    <?php } ?>
                    <div class="postbox-content">
                       <div class="postbox-meta d-block align-items-center">
                            <?php 
                                    $categories = get_the_category();
                                    if ( ! empty( $categories ) ) {
                                        $links = array();
                                        foreach ( $categories as $category ) {
                                            $link = sprintf(
                                                '<a class="cat" href="%1$s">%2$s</a>',
                                                esc_url( get_category_link( $category->term_id ) ),
                                                esc_html( $category->name )
                                            );
                                            $links[] = $link;
                                        }
                                        echo implode( '', $links ); 
                                    }
                                ?>
                            <span><?php the_time(get_option('date_format')); ?></span>
                            <?php if ( is_sticky() ) echo '<span class="sticky">' . esc_html__( 'Sticky', 'uncut' ) . '</span>';?>
                       </div>
                       <h3 class="tp-ff-jakarta fw-600 mb-15 fs-28 ls-m-2 lh-32 tp-text-common-black-3">
                          <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                       </h3>
                       <div class="postbox-text">
                          <p class="lh-32 tp-ff-jakarta fs-17 tp-text-grey-4 mb-20">
                            <?php if(isset($uncut_redux_demo['blog_excerpt'])){?>
                            <?php echo esc_attr(uncut_excerpt($uncut_redux_demo['blog_excerpt'])); ?>
                            <?php }else{?>
                            <?php echo esc_attr(uncut_excerpt(40)); ?>
                            <?php } ?>
                          </p>
                       </div>
                       <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="postbox-author-thumb">
                                    <?php echo get_avatar(get_the_author_meta('user_email'),$size='44', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=44' );?>
                                </div>
                                <div class="postbox-author-info">
                                    <span class="postbox-author-title tp-ff-jakarta fw-500 fs-15 tp-text-common-black-3"><?php the_author_posts_link(); ?></span>
                                </div>
                            </div>
                       </div>
                    </div>
                </div>
                <?php } ?>
                <?php endwhile; ?>
                <div class="col-12">
                    <div class="tp-pagenation text-center mt-60">
                        <nav>
                            <?php 
                                $pagination = array(
                                    'base'      => str_replace( 999999999, '%#%', get_pagenum_link( 999999999 ) ),
                                    'format'    => '',
                                    'prev_text' => wp_specialchars_decode('<i class="fa-sharp fa-solid fa-arrow-left-long"></i> Prev',ENT_QUOTES),
                                    'next_text' => wp_specialchars_decode('Next <i class="fa-sharp fa-solid fa-arrow-right-long"></i>',ENT_QUOTES),
                                    'type'      => 'list',
                                    'end_size'    => 3,
                                    'mid_size'    => 3
                                );
                                if(paginate_links( $pagination ) != ''){
                                    $return =  paginate_links( $pagination );
                                    echo str_replace( "<ul class='page-numbers'>", '<ul>', $return );
                                }
                            ?>  
                        </nav>
                    </div>
                </div>
            </div>
            <?php if ( is_active_sidebar( 'sidebar-1' ) ){?>
            <div class="col-xl-4  col-lg-4 col-md-12">
                <div class="sidebar-wrapper">
                    <div class="sidebar-widget mb-45">
                        <div class="sidebar-widget-content">
                            <?php get_sidebar();?>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>         
    </div>
</div>
<?php
    get_footer();
?>