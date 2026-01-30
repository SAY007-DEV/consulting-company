<?php
/**
 * The Template for displaying all single posts
 */
 $uncut_redux_demo = get_option('redux_demo');
get_header(); ?>
<?php 
    while (have_posts()): the_post();
?>
<?php if(isset($uncut_redux_demo['blog_details_banner_image']['url']) && $uncut_redux_demo['blog_details_banner_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing-2 page fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url($uncut_redux_demo['blog_details_banner_image']['url']); ?>" >
<?php }else{ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing-2 page fix p-relative z-index-1 bg-position" >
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
            <div class="col-lg-9">
                <div class="tp-breadcrumb-cpr-wrap" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <h2 class="tp-text-common-white tp-ff-jakarta fs-60 fs-md-50 fs-sm-45 ls-m-4 mb-5 lh-1"><?php the_title(); ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="tp-blog-area pt-110 pb-120">
    <div class="container container-1230">
        <div class="row">
            <div class="col-xl-12  col-lg-12  col-md-12" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div class="blog-details-content tp-postbox-cpr-details-wrapper">
                    <?php if ( has_post_thumbnail() ) { ?>
                    <div class="blog__details-thumb">
                        <a href="<?php the_permalink();?>">
                            <img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="<?php the_title_attribute(); ?>" />
                        </a>
                    </div>
                    <?php } ?>
                    <div class="blog_content">
                        <div class="content">
                            <?php the_content(); ?>
                        </div>
                        <?php wp_link_pages( array(
                        'before'      => '<div class="pagination page">' . esc_html__( 'Pages:', 'uncut' ),
                        'after'       => '</div>',
                        'link_before' => '<span class="page-number">',
                        'link_after'  => '</span>',
                        ) ); ?>
                    </div>
                </div>        
            </div>
        </div>
    </div>
</div>
<div class="tp-postbox-details-form pb-125">
    <div class="container container-1230">
        <div class="row gx-24 justify-content-center">
            <div class="col-12">
                <?php comments_template();?>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>
<?php get_footer();?>