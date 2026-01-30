<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'it-solution2');
?>
<?php 
    while (have_posts()): the_post();
?>
<?php $portfolioit_label_1 = get_post_meta(get_the_ID(),'_cmb_portfolioit_label_1', true); ?>
<?php $portfolioit_info_1 = get_post_meta(get_the_ID(),'_cmb_portfolioit_info_1', true); ?>
<?php $portfolioit_label_2 = get_post_meta(get_the_ID(),'_cmb_portfolioit_label_2', true); ?>
<?php $portfolioit_info_2 = get_post_meta(get_the_ID(),'_cmb_portfolioit_info_2', true); ?>
<?php if(isset($uncut_redux_demo['portfolioit_details_image']['url']) && $uncut_redux_demo['portfolioit_details_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-it-area tp-breadcrumb-it-spacing bg-position fix" data-background="<?php echo esc_url($uncut_redux_demo['portfolioit_details_image']['url']); ?>">
<?php }else{ ?>
<div class="tp-breadcrumb-it-area tp-breadcrumb-it-spacing bg-position fix" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/it-solution/breadcrumb/breadcam-5.jpg">
<?php } ?>
   <div class="mb-50">
       <div class="container container-1230">
           <div class="row">
               <div class="col-lg-7">
                   <div class="tp-breadcrumb-it-content mb-40" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                       <h2 class="tp-ff-grotesk fs-90 fs-md-60 ls-m-4 tp-text-common-white mb-20"><?php the_title(); ?></h2>
                       <p class="tp-ff-inter tp-text-rgba-1 lh-26">
                           <?php if(isset($uncut_redux_demo['portfolioit_details_description'])){?>
                           <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['portfolioit_details_description']));?>
                           <?php }else{?>
                           <?php echo esc_html__( 'Running a startup should not feel like an uphill battle. At Tectron <br>our  intuitive SaaS empowers you to ditch the repetitive tasks and focus on  what matters.', 'uncut' );
                           }
                           ?>
                       </p>
                   </div>
               </div>
               <div class="col-lg-5">
                   <div class="tp-breadcrumb-it-company mb-40" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                       <div class="item-border mb-35">
                           <?php if (!empty($portfolioit_label_1)) : ?>
                           <span class="tp-ff-inter fw-500 tp-text-theme-4 d-inline-block"><?php echo wp_kses_post($portfolioit_label_1); ?></span>
                           <?php endif; ?>
                           <?php if (!empty($portfolioit_info_1)) : ?>
                           <h6 class="tp-ff-grotesk fs-24 ls-m-2 tp-text-common-white mb-30"><?php echo wp_kses_post($portfolioit_info_1); ?></h6>
                           <?php endif; ?>
                       </div>
                       <div class="item-border mb-35">
                           <?php if (!empty($portfolioit_label_2)) : ?>
                           <span class="tp-ff-inter fw-500 tp-text-theme-4 d-inline-block"><?php echo wp_kses_post($portfolioit_label_2); ?></span>
                           <?php endif; ?>
                           <?php if (!empty($portfolioit_info_2)) : ?>
                           <h6 class="tp-ff-grotesk fs-24 ls-m-2 tp-text-common-white mb-30"><?php echo wp_kses_post($portfolioit_info_2); ?></h6>
                           <?php endif; ?>
                       </div>
                       <div class="item">
                           <span class="tp-ff-inter fw-500 tp-text-theme-4 d-inline-block">
                              <?php if(isset($uncut_redux_demo['portfolioit_cat_text'])){?>
                              <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['portfolioit_cat_text']));?>
                              <?php }else{?>
                              <?php echo esc_html__( 'Category:', 'uncut' );
                              }
                              ?>
                              
                           </span>
                           <h6 class="tp-ff-grotesk fs-24 ls-m-2 tp-text-common-white mb-30">
                              <?php 
                              $terms = get_the_terms( get_the_ID(), 'category8' );
                              if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                                  $names = array();
                                  foreach ( $terms as $term ) {
                                      $names[] = esc_html( $term->name );
                                  }
                                  echo implode( ', ', $names );
                              }
                              ?>
                           </h6>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
   <?php if(isset($uncut_redux_demo['portfolioit_details_shape_image']['url']) && $uncut_redux_demo['portfolioit_details_shape_image']['url'] != ''){ ?>
   <div class="tp-breadcrumb-it-shapes text-end">
       <img src="<?php echo esc_url($uncut_redux_demo['portfolioit_details_shape_image']['url']); ?>" alt="<?php the_title_attribute(); ?>"  data-anime='{ "opacity": [0, 1], "translateX": [100, 0], "duration": 1000, "delay": 200, "easing": "easeOutQuad" }'>
   </div>
   <?php } ?>
</div>
<?php the_content(); ?>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'it-solution');
?>