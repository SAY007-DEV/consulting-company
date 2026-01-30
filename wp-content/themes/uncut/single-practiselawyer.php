<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'lawyer');
?>
<?php 
    while (have_posts()): the_post();
?>
<?php if(isset($uncut_redux_demo['service_lawyer_details_image']['url']) && $uncut_redux_demo['service_lawyer_details_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-lwr-spacing fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url($uncut_redux_demo['service_lawyer_details_image']['url']); ?>">
<?php }else{ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-lwr-spacing fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/lawyer/bradcrumb/bradcrumb-5.jpg">
<?php } ?>
   <div class="tp-breadcrumb-cpr-overly tp-breadcrumb-lwr-overly"></div> 
      <div class="container-1230 container">
         <div class="row">
            <div class="col-12">
               <div class="text-center">
                  <h2 class="tp-text-common-white tp-ff-dmserif fs-60 fs-xs-50 ls-m-1 lh-1 fw-400">
                     <?php the_title(); ?>
                  </h2>
               </div>
            </div>
         </div>
   </div>
</div>
<div class="tp-service-cpr-details-area pt-160 pb-130">
   <div class="container container-1230">
      <div class="row">
         <div class="col-lg-4">
            <div class="tp-service-cpr-details-sidebar tp-blog-lwr-details-sidebar top-sticky mr-35 mb-30">
               <div class="tp-service-digi-category-list tp-service-cpr-category-list tp-round-10 mb-40">
                  <?php 
                     wp_nav_menu( 
                        array( 
                           'theme_location' => 'service-lawyer',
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
               <?php if ( is_active_sidebar( 'sidebar-service-lawyer' ) ){?>
               <?php get_sidebar('service-lawyer');?>
               <?php } ?>
            </div>
         </div>
         <div class="col-lg-8">
            <div class="tp-service-cpr-details-content tp-service-lawyer-details-content">
               <?php the_content(); ?>
            </div>
         </div>
      </div>
   </div>
</div>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'lawyer');
?>