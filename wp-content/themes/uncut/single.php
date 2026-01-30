<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_header(); 
?>
<?php 
    while (have_posts()): the_post();
    uncut_set_post_views(get_the_ID());
?>
<?php $link_facebook_share = get_post_meta(get_the_ID(),'_cmb_link_facebook_share', true); ?>
<?php $link_twitter_share = get_post_meta(get_the_ID(),'_cmb_link_twitter_share', true); ?>
<?php $link_instagram_share = get_post_meta(get_the_ID(),'_cmb_link_instagram_share', true); ?>
<?php $link_linkedin_share = get_post_meta(get_the_ID(),'_cmb_link_linkedin_share', true); ?>
<?php $link_youtube_share = get_post_meta(get_the_ID(),'_cmb_link_youtube_share', true); ?>
<?php $link_x_share = get_post_meta(get_the_ID(),'_cmb_link_x_share', true); ?>
<?php $featured_image = get_post_meta(get_the_ID(),'_cmb_featured_image', true); ?>
<?php if(isset($uncut_redux_demo['blog_details_banner_image']['url']) && $uncut_redux_demo['blog_details_banner_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing-2 fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url($uncut_redux_demo['blog_details_banner_image']['url']); ?>" >
<?php }else{ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing-2 fix p-relative z-index-1 bg-position" >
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
                    <div class="tp-breadcrumb-cpr-list tp-ff-jakarta fs-14 tp-text-common-white mb-40 d-flex align-items-center">
                        <span class="fw-600 d-flex align-items-center img-avatar">
                            <?php echo get_avatar(get_the_author_meta('user_email'),$size='30', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=30' );?> <?php the_author_posts_link(); ?></span>
                        <span class="dvdr"></span>
                        <span class="fw-500"><i class="fa-sharp fa-regular fa-clock mr-5"></i> <?php the_time(get_option('date_format')); ?></span>
                    </div>
                    <h2 class="tp-text-common-white tp-ff-jakarta fs-60 fs-md-50 fs-sm-45 ls-m-4 mb-5"><?php the_title(); ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="tp-postbox-area pt-110 pb-120">
    <div class="container container-1230">
        <div class="row gx-24">
           <div class="col-lg-2">
              <div class="tp-postbox-cpr-left-social mb-50">
                 <?php if ($link_facebook_share !='')  { ?>
                 <a href="<?php echo html_entity_decode(esc_attr($link_facebook_share));?>"><i class="fa-brands fa-facebook-f"></i></a>
                 <?php } ?>
                 <?php if ($link_x_share !='')  { ?>
                 <a href="<?php echo html_entity_decode(esc_attr($link_x_share));?>">
                    <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                       <path d="M9.33161 6.77486L15.1688 0H13.7856L8.71722 5.8826L4.66907 0H0L6.12155 8.89546L0 16H1.38336L6.73581 9.78785L11.0109 16H15.68L9.33148 6.77486H9.33187H9.33161ZM7.43696 8.97374L6.81669 8.088L1.88171 1.03969H4.00634L7.98902 6.72789L8.60929 7.61362L13.7863 15.0074H11.6616L7.43709 8.974V8.97361L7.43696 8.97374Z" fill="currentColor" />
                    </svg>
                 </a>
                 <?php } ?>
                 <?php if ($link_linkedin_share !='')  { ?>
                 <a href="<?php echo html_entity_decode(esc_attr($link_linkedin_share));?>"><i class="fa-brands fa-linkedin-in"></i></a>
                 <?php } ?>
              </div>
           </div>

           <div class="col-lg-8">
              <div class="tp-postbox-cpr-details-wrapper">
                 <?php if ( is_sticky() ) echo '<span class="sticky">' . esc_html__( 'Sticky', 'uncut' ) . '</span>';?>
                 <?php the_content(); ?>
                 <?php wp_link_pages( array(
                    'before'      => '<div class="pagination page">' . esc_html__( 'Pages:', 'uncut' ),
                    'after'       => '</div>',
                    'link_before' => '<span class="page-number">',
                    'link_after'  => '</span>',) ); 
                 ?>
                 <?php if(isset($uncut_redux_demo['blog_tag_share'])  && $uncut_redux_demo['blog_tag_share'] == 1){ ?>
                 <div class="tp-postbox-cpr-social-wrap d-flex flex-wrap align-items-center justify-content-between mb-60">
                    <div class="tagcloud mr-20 mb-10">
                        <?php $tags = get_the_tags();
                        if ( $tags ) {
                            foreach ( $tags as $tag ) {
                                $tag_link = get_tag_link( $tag->term_id );
                                echo '<a href="' . esc_url( $tag_link ) . '">' . esc_html( $tag->name ) . '</a>';
                            }
                        } ?>
                    </div>
                    <div class="tp-postbox-cpr-social mb-10">
                        <?php if ($link_facebook_share !='')  { ?>
                        <a class="facebook" href="<?php echo html_entity_decode(esc_attr($link_facebook_share));?>"><i class="fa-brands fa-facebook-f"></i></a>
                        <?php } ?>
                        <?php if ($link_twitter_share !='')  { ?>
                        <a class="twitter" href="<?php echo html_entity_decode(esc_attr($link_twitter_share));?>">
                            <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.33161 6.77486L15.1688 0H13.7856L8.71722 5.8826L4.66907 0H0L6.12155 8.89546L0 16H1.38336L6.73581 9.78785L11.0109 16H15.68L9.33148 6.77486H9.33187H9.33161ZM7.43696 8.97374L6.81669 8.088L1.88171 1.03969H4.00634L7.98902 6.72789L8.60929 7.61362L13.7863 15.0074H11.6616L7.43709 8.974V8.97361L7.43696 8.97374Z" fill="currentColor" />
                            </svg>
                        </a>
                        <?php } ?>
                        <?php if ($link_instagram_share !='')  { ?>
                        <a class="instagram" href="<?php echo html_entity_decode(esc_attr($link_instagram_share));?>"><i class="fa-brands fa-instagram"></i></a>
                        <?php } ?>
                        <?php if ($link_youtube_share !='')  { ?>
                        <a class="youtube" href="<?php echo html_entity_decode(esc_attr($link_instagram_share));?>"><i class="fa-brands fa-youtube"></i></a>
                        <?php } ?>
                    </div>
                 </div>
                 <?php } ?>
                 <?php if(isset($uncut_redux_demo['blog_author'])  && $uncut_redux_demo['blog_author'] == 1){ ?>
                 <div class="tp-postbox-cpr-comment tp-round-10 d-flex align-items-start">
                    <?php echo get_avatar(get_the_author_meta('user_email'),$size='70', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=70' );?>
                    <div>
                       <span class="tp-ff-jakarta fw-600 fs-22 tp-text-common-black-3 mb-5"><?php the_author_posts_link(); ?></span>
                       <p class="tp-ff-jakarta fs-17 tp-text-grey-3 ls-0 lh-28 mb-0"><?php echo get_the_author_meta( 'description'); ?></p>
                    </div>
                 </div>
                 <?php } ?>
              </div>
           </div>
        </div>
    </div>
</div>
<?php if(isset($uncut_redux_demo['blog_related'])  && $uncut_redux_demo['blog_related'] == 1){ ?>
<div class="tp-blog-area pt-110 pb-90 tp-bg-grey-6">
     <div class="container container-1230">
        <div class="row gx-24">
           <div class="col-lg-12">
                <div class="tp-blog-cpr-title mb-55" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <h2 class="tp-ff-jakarta fs-60 fs-sm-40 lh-1 ls-m-4 tp-text-common-black-3">
                         <?php if(isset($uncut_redux_demo['blog_related_title'])){?>
                         <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['blog_related_title']));?>
                         <?php }else{?>
                         <?php echo esc_html__( 'You may also like!', 'uncut' );
                         }
                         ?>
                    </h2>
                </div>
           </div>
           <?php
                $args = array(
                    'post_type' => 'post',
                    'posts_per_page' => 3,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'post__not_in' => array(get_the_ID()),
                );
                $related_query = new WP_Query($args);
                if ($related_query->have_posts()) :
                    while ($related_query->have_posts()) : $related_query->the_post();
            ?>
           <div class="col-xl-4 col-lg-6 col-md-6" data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                <div class="tp-blog-cpr-item tp-round-10 tp-img-hover tp-bg-common-white p-relative mb-30">
                        <?php 
                            $categories = get_the_category();
                            if ( ! empty( $categories ) ) {
                                $links = array();
                                foreach ( $categories as $category ) {
                                    $link = sprintf(
                                        '<a class="tp-blog-cpr-tag tp-ff-jakarta z-index-2 fw-600 tp-round-20 tp-bg-common-white d-inline-block fs-14 text-uppercase tp-text-common-black-3" href="%1$s">%2$s</a>',
                                        esc_url( get_category_link( $category->term_id ) ),
                                        esc_html( $category->name )
                                    );
                                    $links[] = $link;
                                }
                                echo implode( ', ', $links ); 
                            }
                        ?>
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
            <?php endwhile;
                wp_reset_postdata();
                endif; 
            ?>
        </div> 
    </div>
</div>
<div class="tp-postbox-details-form pt-115 pb-125">
    <div class="container container-1230">
        <div class="row gx-24 justify-content-center">
            <div class="col-12">
                <?php comments_template();?>
            </div>
        </div>
    </div>
</div>
<?php }else{ ?>
<div class="tp-postbox-details-form pb-125">
    <div class="container container-1230">
        <div class="row gx-24 justify-content-center">
            <div class="col-12">
                <?php comments_template();?>
            </div>
        </div>
    </div>
</div>
<?php } ?>
<?php endwhile; ?>
<?php
    get_footer();
?>