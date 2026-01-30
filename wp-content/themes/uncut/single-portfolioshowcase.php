<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'showcase-carousel');
?>
<?php 
    while (have_posts()): the_post();
?>
<?php $portfolioshowcase_description = get_post_meta(get_the_ID(),'_cmb_portfolioshowcase_description', true); ?>
<?php $portfolioshowcase_facebook = get_post_meta(get_the_ID(),'_cmb_portfolioshowcase_facebook', true); ?>
<?php $portfolioshowcase_linkedin = get_post_meta(get_the_ID(),'_cmb_portfolioshowcase_linkedin', true); ?>
<?php $portfolioshowcase_x = get_post_meta(get_the_ID(),'_cmb_portfolioshowcase_x', true); ?>
<?php $portfolioshowcase_label = get_post_meta(get_the_ID(),'_cmb_portfolioshowcase_label', true); ?>
<?php $portfolioshowcase_info = get_post_meta(get_the_ID(),'_cmb_portfolioshowcase_info', true); ?>
<div class="tp-hero-area tp-hero-digi-bg-2 tp-hero-digi-space-3 p-relative fix">
   <?php if(isset($uncut_redux_demo['portfolio_showcase_details_shape_image']['url']) && $uncut_redux_demo['portfolio_showcase_details_shape_image']['url'] != ''){ ?>
   <img class="tp-hero-digi-top-shape-1 d-none d-lg-block p-absolute updown" src="<?php echo esc_url($uncut_redux_demo['portfolio_showcase_details_shape_image']['url']); ?>" alt="shape">
   <?php } ?>
   <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-12">
            <div class="tp-hero-digi-content-3 mb-50" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
               <div class="d-block">
                  <span class="tp-digi-section-subtitle mb-20 fw-500 tp-text-common-black">
                     <?php if(isset($uncut_redux_demo['portfolio_showcase_details_subtitle'])){?>
                     <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['portfolio_showcase_details_subtitle']));?>
                     <?php }else{?>
                     <?php echo esc_html__( 'Portfolio details', 'uncut' );
                     }
                     ?>
                  </span>
               </div>
               <h2 class="lh-1 fs-60 fs-lg-43 fs-xs-40 mb-20 d-inline-block"><?php the_title(); ?></h2>
               <?php if (!empty($portfolioshowcase_description)) : ?>
               <p><?php echo wp_kses_post($portfolioshowcase_description); ?></p>
               <?php endif; ?>
            </div>
         </div>
         <div class="col-xxl-7 col-xl-8 col-lg-10 ">
            <div class="tp-portfolio-digi-meta">
               <div class="row align-content-end" data-anime='{ "el": "childs", "translateX": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  <div class="col-lg-3 col-md-3 col-sm-6 mb-20">
                     <div>
                        <h5 class="fw-600 fs-16 ls-m-2 tp-text-common-black tp-ff-body mb-0">
                           <?php if(isset($uncut_redux_demo['portfolio_showcase_type_label'])){?>
                           <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['portfolio_showcase_type_label']));?>
                           <?php }else{?>
                           <?php echo esc_html__( 'Project Type:', 'uncut' );
                           }
                           ?>
                        </h5>
                        <span class="d-inline-block fs-14">
                           <?php 
                           $terms = get_the_terms( get_the_ID(), 'Type' );
                           if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                               $count = count($terms);
                               $i = 0;
                               foreach ( $terms as $term ) {
                                   $i++;
                                   $name = esc_html( $term->name );
                                   $class = ($i < $count) ? 'mr-5' : '';
                                   $comma = ($i < $count) ? ',' : '';
                                   echo '<span class="' . $class . '">' . $name . $comma . '</span>';
                               }
                           }
                           ?>
                        </span>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-6 mb-20">
                     <div>
                        <h5 class="fw-600 fs-16 ls-m-2 tp-text-common-black tp-ff-body mb-0">
                           <?php if(isset($uncut_redux_demo['portfolio_showcase_cat_label'])){?>
                           <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['portfolio_showcase_cat_label']));?>
                           <?php }else{?>
                           <?php echo esc_html__( 'Role:', 'uncut' );
                           }
                           ?>
                        </h5>
                        <span class="d-inline-block fs-14">
                           <?php 
                           $terms = get_the_terms( get_the_ID(), 'category3' );
                           if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                               $count = count($terms);
                               $i = 0;
                               foreach ( $terms as $term ) {
                                   $i++;
                                   $name = esc_html( $term->name );
                                   $class = ($i < $count) ? 'mr-5' : '';
                                   $comma = ($i < $count) ? ',' : '';
                                   echo '<span class="' . $class . '">' . $name . $comma . '</span>';
                               }
                           }
                           ?></span>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-6 mb-20">
                     <div>
                        <?php if (!empty($portfolioshowcase_label)) : ?>
                        <h5 class="fw-600 fs-16 ls-m-2 tp-text-common-black tp-ff-body mb-0"><?php echo wp_kses_post($portfolioshowcase_label); ?></h5>
                        <?php endif; ?>
                        <?php if (!empty($portfolioshowcase_info)) : ?>
                        <span class="d-inline-block fs-14"><?php echo wp_kses_post($portfolioshowcase_info); ?></span>
                        <?php endif; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-6 mb-20">
                     <div>
                        <h5 class="fw-600 fs-16 ls-m-2 tp-text-common-black tp-ff-body mb-5">
                           <?php if(isset($uncut_redux_demo['portfolio_showcase_share_label'])){?>
                           <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['portfolio_showcase_share_label']));?>
                           <?php }else{?>
                           <?php echo esc_html__( 'Share:', 'uncut' );
                           }
                           ?>
                        </h5>
                        <div class="tp-portfolio-digi-social">
                           <?php if (!empty($portfolioshowcase_facebook)) : ?>
                           <a href="<?php echo esc_url($portfolioshowcase_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($portfolioshowcase_linkedin)) : ?>
                           <a href="<?php echo esc_url($portfolioshowcase_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($portfolioshowcase_x)) : ?>
                           <a href="<?php echo esc_url($portfolioshowcase_x); ?>">
                              <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M9.33161 6.77486L15.1688 0H13.7856L8.71722 5.8826L4.66907 0H0L6.12155 8.89546L0 16H1.38336L6.73581 9.78785L11.0109 16H15.68L9.33148 6.77486H9.33187H9.33161ZM7.43696 8.97374L6.81669 8.088L1.88171 1.03969H4.00634L7.98902 6.72789L8.60929 7.61362L13.7863 15.0074H11.6616L7.43709 8.974V8.97361L7.43696 8.97374Z" fill="currentColor" />
                              </svg>
                           </a>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div> 
            </div>
         </div>
      </div>
   </div>
</div>
<div class="tp-portfolio-digi-slider-space pb-120">
   <div class="container">
      <div class="row">
         <?php the_content(); ?>
      </div>
   </div>
</div>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'digital2');
?>