<?php
/*
 * Template Name: Blog Grid 
 * Description: A Page Template with a Page Builder design.
 */
     $uncut_redux_demo = get_option('redux_demo');
     get_header(); 
?>
<?php if(isset($uncut_redux_demo['blog_banner_image']['url']) && $uncut_redux_demo['blog_banner_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing pt-140 fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url($uncut_redux_demo['blog_banner_image']['url']); ?>" >
<?php }else{ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing pt-140 fix p-relative z-index-1 bg-position">
<?php } ?>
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
        <div class="row" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
            <?php
                $args = array(    
                  'paged' => $paged,
                  'post_type' => 'post',
                  'orderby'        => 'date', 
                  'order'          => 'DESC', 
                  'posts_per_page'          => 6, 
                  );
                $wp_query = new WP_Query($args);
                while (have_posts()): the_post();
            ?>
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="tp-blog-cpr-item tp-round-10 tp-img-hover p-relative mb-40">
                    <span class="tp-blog-cpr-tag tp-ff-jakarta z-index-2 fw-600 tp-round-20 tp-bg-common-white d-inline-block fs-14 text-uppercase tp-text-common-black-3">
                        <?php 
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) {
                                foreach ( $categories as $category ) {
                                    echo esc_html( $category->name ) . ' ';
                                }
                            }
                        ?>
                    </span>
                    <?php if( has_post_thumbnail() ) { ?>
                    <div class="tp-blog-cpr-thumb tp-round-6 fix">
                        <img class="w-100 tp-round-6 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="<?php the_title_attribute(); ?>">
                    </div>
                    <?php } ?>
                    <div class="tp-blog-cpr-content">
                        <h3 class="tp-ff-jakarta fw-600 mb-30 fs-22 ls-m-2 lh-26 tp-text-common-black-3"><a href="<?php the_permalink(); ?>" class="underline-black"><?php the_title(); ?></a></h3>
                        <div class="d-flex align-items-center justify-content-between">
                           <div class="d-flex align-items-center">
                              <?php echo get_avatar(get_the_author_meta('user_email'),$size='30', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=30' );?>
                              <span class="tp-ff-jakarta fw-500 fs-14 tp-text-common-black-3"><?php the_author_posts_link(); ?></span>
                           </div>
                           <span class="tp-ff-jakarta fw-500 fs-14 tp-text-common-black-3"><i class="fa-regular fa-clock"></i> <?php the_time(get_option('date_format')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <div class="col-12">
                <div class="tp-pagenation text-center mt-25">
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
    </div>
</div>
<?php
    get_template_part('footer/footer', 'corporate');
?>