<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'it-solution');
?>
<?php 
    while (have_posts()): the_post();
?>
<?php if(isset($uncut_redux_demo['serviceit_details_image']['url']) && $uncut_redux_demo['serviceit_details_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-it-area pt-120 pb-130 bg-position fix p-relative" data-background="<?php echo esc_url($uncut_redux_demo['serviceit_details_image']['url']); ?>">
<?php }else{ ?>
<div class="tp-breadcrumb-it-area pt-120 pb-130 bg-position fix p-relative" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/it-solution/breadcrumb/breadcam-3.jpg">
<?php } ?>
   <?php if(isset($uncut_redux_demo['serviceit_details_shape_image']['url']) && $uncut_redux_demo['serviceit_details_shape_image']['url'] != ''){ ?>
   <img class="tp-hero-it-shape p-absolute" src="<?php echo esc_url($uncut_redux_demo['serviceit_details_shape_image']['url']); ?>" alt="<?php the_title_attribute(); ?>">
   <?php } ?>
   <div class="container container-1230">
      <div class="row">
         <div class="col-lg-12">
            <div class="tp-breadcrumb-it-content">
               <h2 class="tp-ff-grotesk fs-60 ls-m-4 tp-text-common-white">
                  <?php the_title(); ?>
               </h2>
               <p class="tp-ff-inter tp-text-rgba-1 lh-26 mb-30">
                  <?php if(isset($uncut_redux_demo['serviceit_details_subtitle'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['serviceit_details_subtitle']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'We are a UK based IT agency and the creators of the main to famous website crawler', 'uncut' );
                  }
                  ?>
               </p>
               <span class="tp-breadcrumb-it-border d-block"></span>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="tp-service-cpr-details-area pt-140 pb-110">
  <div class="container container-1230">
     <div class="row">
        <div class="col-lg-4"> 
           <div class="tp-service-cpr-details-sidebar tp-service-it-sidebar top-sticky mr-35 mb-30">
              <div class="tp-service-digi-category-list tp-service-cpr-category-list tp-round-10 mb-60">
                 <?php 
                     wp_nav_menu( 
                        array( 
                           'theme_location' => 'service-itsolution',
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
              <?php if ( is_active_sidebar( 'sidebar-service-it' ) ){?>
              <?php get_sidebar('service-it');?>
              <?php } ?>
           </div>
        </div>
        <div class="col-lg-8">
           <div class="tp-service-cpr-details-content tp-service-it-details-content">
            <?php the_content(); ?>
           </div>
        </div>
     </div>
  </div>
</div>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'it-solution');
?>