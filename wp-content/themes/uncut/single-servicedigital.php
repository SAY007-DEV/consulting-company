<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'digital');
?>
<?php 
    while (have_posts()): the_post();
?>
<div class="tp-breadcrumb-area tp-breadcrumb-digi-space p-relative z-index-1">
   <?php if(isset($uncut_redux_demo['service_digital_details_shape_image']['url']) && $uncut_redux_demo['service_digital_details_shape_image']['url'] != ''){ ?>
   <img class="tp-breadcrumb-shape" src="<?php echo esc_url($uncut_redux_demo['service_digital_details_shape_image']['url']); ?>" alt="shape">
   <?php } ?>
   <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-8">
            <div class="tp-breadcrumb-title-wrap text-center text-lg-start mb-20" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
               <h2 class="fs-60 fs-md-50 lh-1"><?php the_title(); ?></h2>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="tp-breadcrumb-list text-center mb-20">
               <span class="tp-text-common-black fw-500 d-inline-block">
                  <a href="<?php echo esc_url(home_url('/')); ?>">
                     <?php if(isset($uncut_redux_demo['home_text'])){?>
                     <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['home_text']));?>
                     <?php }else{?>
                     <?php echo esc_html__( 'Home', 'uncut' );
                     }
                     ?>
                  </a>
               </span>
               <span class="tp-breadcrumb-dvdr d-inline-block tp-bg-grey-1 rounded-circle"></span>
               <span class="fw-500 d-inline-block">
                  <?php if(isset($uncut_redux_demo['service_digital_details_title'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['service_digital_details_title']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'Service details', 'uncut' );
                  }
                  ?>
               </span>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="tp-service-digi-details pb-120">
   <div class="container">
      <div class="row">
         <div class="col-lg-8">
            <div class="tp-service-digi-dt-right mr-50 mb-40">
               <?php the_content(); ?>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="tp-service-digi-sidebar-wrap mb-40 top-sticky">
               <div class="tp-service-digi-category-list tp-round-10 tp-bg-common-white mb-40">
                  <?php 
                     wp_nav_menu( 
                        array( 
                           'theme_location' => 'service-digital',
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
               <?php if ( is_active_sidebar( 'sidebar-service-digital' ) ){?>
               <?php get_sidebar('service-digital');?>
               <?php } ?>
            </div>
         </div>
      </div>
   </div>
</div>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'digital2');
?>