<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'beauty');
?>
<?php 
    while (have_posts()): the_post();
?>
<?php if(isset($uncut_redux_demo['service_salon_details_image']['url']) && $uncut_redux_demo['service_salon_details_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-salon-area scene bg-position fix p-relative" data-background="<?php echo esc_url($uncut_redux_demo['service_salon_details_image']['url']); ?>">
<?php }else{ ?>
<div class="tp-breadcrumb-salon-area scene bg-position fix p-relative" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/salon/bradcrumb/bg.jpg">
<?php } ?>
   <?php if(isset($uncut_redux_demo['service_salon_details_shape_image_1']['url']) && $uncut_redux_demo['service_salon_details_shape_image_1']['url'] != ''){ ?>
   <div class="tp-breadcrumb-salon-shape p-absolute d-none d-sm-block">
      <img class="layer" data-depth="0.2" src="<?php echo esc_url($uncut_redux_demo['service_salon_details_shape_image_1']['url']); ?>" alt="<?php the_title_attribute(); ?>">
   </div>
   <?php } ?>
   <div class="container container-1230">
      <div class="row gx-24 align-items-end">
         <div class="col-lg-6">
            <div class="tp-breadcrumb-salon-content tp-breadcrumb-salon-spacing p-relative">
               <?php if(isset($uncut_redux_demo['service_salon_details_shape_image_2']['url']) && $uncut_redux_demo['service_salon_details_shape_image_2']['url'] != ''){ ?>
               <div class="tp-hero-salon-shape">
                  <img class="layer position-static" data-depth="0.4" src="<?php echo esc_url($uncut_redux_demo['service_salon_details_shape_image_2']['url']); ?>" alt="<?php the_title_attribute(); ?>">
               </div>
               <?php } ?>
               <div data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  <span class="tp-text-theme-3 fw-600 mb-10 d-inline-block">
                     <?php if(isset($uncut_redux_demo['service_salon_details_subtitle'])){?>
                     <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['service_salon_details_subtitle']));?>
                     <?php }else{?>
                     <?php echo esc_html__( 'OUR SERVICE', 'uncut' );
                     }
                     ?>
                  </span>
                  <h2 class="tp-ff-yeseva fw-400 mb-20 fs-58 fs-xs-45 ls-m-2 tp-text-common-white lh-1">
                     <?php the_title(); ?>
                  </h2>
               </div>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="tp-breadcrumb-salon-right text-end p-relative">
               <div class="tp-breadcrumb-salon-thumb p-relative">
                  <?php if(isset($uncut_redux_demo['service_salon_details_featured_image']['url']) && $uncut_redux_demo['service_salon_details_featured_image']['url'] != ''){ ?>
                  <img class="tp-breadcrumb-salon-thumb-img-2 p-relative z-index-1" data-parallax='{"y": 300, "smoothness": 20}' src="<?php echo esc_url($uncut_redux_demo['service_salon_details_featured_image']['url']); ?>" alt="doctor">
                  <?php } ?>
                  <?php if(isset($uncut_redux_demo['service_salon_details_shape_image_3']['url']) && $uncut_redux_demo['service_salon_details_shape_image_3']['url'] != ''){ ?>
                  <div class="tp-breadcrumb-salon-shape-2 p-absolute d-none d-xl-block">
                     <img class="layer position-static"  data-depth="0.6" src="<?php echo esc_url($uncut_redux_demo['service_salon_details_shape_image_3']['url']); ?>" alt="<?php the_title_attribute(); ?>">
                  </div>
                  <?php } ?>
               </div>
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
                           'theme_location' => 'service-beauty',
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
               <?php if ( is_active_sidebar( 'sidebar-service-beauty' ) ){?>
               <?php get_sidebar('service-beauty');?>
               <?php } ?>
            </div>
         </div>
         <div class="col-lg-8">
            <div class="tp-service-cpr-details-content tp-service-salon-details-content">
               <?php the_content(); ?>
            </div>
         </div>
      </div>
   </div>
</div>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'beauty');
?>