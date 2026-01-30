<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'charity'); 
?>
<?php 
    while (have_posts()): the_post();
   $causes_charity_goal = get_post_meta(get_the_ID(),'_cmb_causes_charity_goal', true);
   $causes_charity_raised = get_post_meta(get_the_ID(),'_cmb_causes_charity_raised', true);
   $goal = floatval($causes_charity_goal);
   $raised = floatval($causes_charity_raised);
   $progress = 0;

   if ( $goal > 0 ) {
       $progress = round( ( $raised / $goal ) * 100 );
   }
?>
<?php if(isset($uncut_redux_demo['causes_details_image']['url']) && $uncut_redux_demo['causes_details_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-chr-area bg-position p-relative z-index-1" data-background="<?php echo esc_url($uncut_redux_demo['causes_details_image']['url']); ?>">
<?php }else{ ?>
<div class="tp-breadcrumb-chr-area bg-position p-relative z-index-1" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/breadcrumb/bg.jpg">
<?php } ?>
   <?php if(isset($uncut_redux_demo['causes_details_shape_image_1']['url']) && $uncut_redux_demo['causes_details_shape_image_1']['url'] != ''){ ?>
   <img class="p-absolute tp-breadcrumb-chr-shape" src="<?php echo esc_url($uncut_redux_demo['causes_details_shape_image_1']['url']); ?>" alt="<?php the_title_attribute(); ?>">
   <?php } ?>
   <?php if(isset($uncut_redux_demo['causes_details_shape_image_2']['url']) && $uncut_redux_demo['causes_details_shape_image_2']['url'] != ''){ ?>
   <img class="p-absolute tp-breadcrumb-chr-shape-2" data-parallax='{"y": -200, "smoothness": 30}' src="<?php echo esc_url($uncut_redux_demo['causes_details_shape_image_2']['url']); ?>" alt="<?php the_title_attribute(); ?>">
   <?php } ?>
   <?php if(isset($uncut_redux_demo['causes_details_shape_image_3']['url']) && $uncut_redux_demo['causes_details_shape_image_3']['url'] != ''){ ?>
   <img class="p-absolute tp-breadcrumb-chr-shape-3 d-none d-sm-block" data-parallax='{"y": -100, "smoothness": 30}' src="<?php echo esc_url($uncut_redux_demo['causes_details_shape_image_3']['url']); ?>" alt="<?php the_title_attribute(); ?>">
   <?php } ?>
   <div class="container container-1230">
      <div class="row gx-24 align-items-end">
         <div class="col-lg-8">
            <div class="tp-breadcrumb-chr-content tp-breadcrumb-chr-spacing" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
               <h2 class="tp-ff-libre fs-50 fs-xs-42 ls-m-2 tp-text-common-black-2 mb-5">
                  <?php the_title(); ?>
               </h2>
               <p class="tp-ff-open fw-600 fs-16 ls-m-1 ">
                  <?php if(isset($uncut_redux_demo['causes_details_subtitle'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['causes_details_subtitle']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'We should help who need really help!', 'uncut' );
                  }
                  ?>
               </p>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="tp-breadcrumb-chr-thumb text-end p-relative">
               <?php if(isset($uncut_redux_demo['causes_details_featured_image']['url']) && $uncut_redux_demo['causes_details_featured_image']['url'] != ''){ ?>
               <div data-anime='{ "el": "childs", "translateX": [100, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  <img class="tp-breadcrumb-chr-meinus" src="<?php echo esc_url($uncut_redux_demo['causes_details_featured_image']['url']); ?>" alt="<?php the_title_attribute(); ?>">
               </div>
               <?php } ?>
               <?php if(isset($uncut_redux_demo['causes_details_shape_image_4']['url']) && $uncut_redux_demo['causes_details_shape_image_4']['url'] != ''){ ?>
               <img class="tp-breadcrumb-chr-shape-4 p-absolute rotate-infinite-2" src="<?php echo esc_url($uncut_redux_demo['causes_details_shape_image_4']['url']); ?>" alt="<?php the_title_attribute(); ?>">
               <?php } ?>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="tp-service-crt-spacing p-relative z-index-1 pt-120 pb-140">
   <div class="container container-1230">
      <div class="row gx-24">
         <div class="col-lg-4"> 
           <div class="tp-service-cpr-details-sidebar top-sticky mr-35 mb-30">
              <div class="tp-service-digi-category-list tp-service-cpr-category-list tp-round-10 mb-60">
                 <?php 
                     wp_nav_menu( 
                        array( 
                           'theme_location' => 'causes-charity',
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
              <div class="mb-30">
                 <?php if ( is_active_sidebar( 'sidebar-causes-charity' ) ){?>
                 <?php get_sidebar('causes-charity');?>
                 <?php } ?>
              </div>
              <?php if (!empty($progress)) : ?>
               <div class="tp-about-single-progress tp-service-crt-progress fix mb-5">
                  <div class="tp-about-progress">
                     <div class="progress-bar" role="progressbar" aria-valuenow="<?php echo esc_attr($progress); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Value for results">
                        <span class="tp-text-common-black-2 fw-700 fs-12 tp-ff-open tp-bg-common-white"><?php echo wp_kses_post($progress); ?></span>
                     </div>
                  </div>
               </div>
               <?php endif; ?>
               <div class="mb-40 tp-service-crt-price d-flex justify-content-between">
                  <?php if (!empty($causes_charity_goal)) : ?>
                  <div class="tp-ff-open tp-text-grey-4"><?php echo esc_html__('Goal:','uncut'); ?> <span class="fw-600 tp-text-common-black-2">$<?php echo esc_attr($causes_charity_goal); ?></span></div>
                  <?php endif; ?>
                  <?php if (!empty($causes_charity_raised)) : ?>
                  <div class="tp-ff-open tp-text-grey-4"><?php echo esc_html__('Raised:','uncut'); ?> <span class="fw-600 tp-text-common-black-2">$<?php echo esc_attr($causes_charity_raised); ?></span></div>
                  <?php endif; ?>
               </div>
           </div>
        </div>
        <div class="col-lg-8">
           <div class="tp-service-cpr-details-content tp-causes-crt-details-content">
            <?php the_content(); ?>
           </div>
        </div>
      </div>
   </div>
</div>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'charity');
?>