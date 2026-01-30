<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'other-corporate');
?>
<?php 
    while (have_posts()): the_post();
?>
<?php if(isset($uncut_redux_demo['service_corporate_details_banner_image']['url']) && $uncut_redux_demo['service_corporate_details_banner_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing pt-140 fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url($uncut_redux_demo['service_corporate_details_banner_image']['url']); ?>">
<?php }else{ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing pt-140 fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/bradcrumb/bradcrumb-3.jpg">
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
                  <?php the_title(); ?>
               </h2>
               <p class="tp-text-border-2 lh-28 fs-17 fw-500 tp-ff-jakarta">
                  <?php if(isset($uncut_redux_demo['service_corporate_details_subtitle'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['service_corporate_details_subtitle']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'Grow your business with us', 'uncut' );
                  }
                  ?>
               </p>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="tp-service-cpr-details-area pt-160 pb-130">
   <div class="container container-1230">
      <div class="row">
         <div class="col-lg-4">
            <div class="tp-service-cpr-details-sidebar top-sticky mr-35 mb-30">
               <div class="tp-service-digi-category-list tp-service-cpr-category-list tp-round-10 mb-60">
                  <?php 
                     wp_nav_menu( 
                        array( 
                           'theme_location' => 'service-corporate',
                           'container' => '',
                           'menu_class' => '', 
                           'menu_id' => '',
                           'menu'            => '',
                           'container_class' => '',
                           'container_id'    => '',
                           'echo'            => true,
                           'fallback_cb'       => 'wp_bootstrap_navwalker::fallback',
                           'walker'            => new Uncut2_Wp_Bootstrap_Navwalker(),
                           'before'          => '',
                           'after'           => '',
                           'link_before'     => '',
                           'link_after'      => '',
                           'items_wrap'      => '<ul class=" %2$s">%3$s</ul>',
                           'depth'           => 0,        
                       )
                  ); ?>
               </div>
               <?php if ( is_active_sidebar( 'sidebar-service-corporate' ) ){?>
               <?php get_sidebar('service-corporate');?>
               <?php } ?>
            </div>
         </div>
         <div class="col-lg-8">
            <div class="tp-service-cpr-details-content">
               <?php the_content(); ?>
            </div>
         </div>
      </div>
   </div>
</div>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'corporate');
?>