<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'lawyer');
?>
<?php 
    while (have_posts()): the_post();
?>
<?php $lawyer_facebook = get_post_meta(get_the_ID(),'_cmb_lawyer_facebook', true); ?>
<?php $lawyer_vimeo = get_post_meta(get_the_ID(),'_cmb_lawyer_vimeo', true); ?>
<?php $lawyer_linkedin = get_post_meta(get_the_ID(),'_cmb_lawyer_linkedin', true); ?>
<?php $lawyer_x = get_post_meta(get_the_ID(),'_cmb_lawyer_x', true); ?>
<?php $lawyer_job = get_post_meta(get_the_ID(),'_cmb_lawyer_job', true); ?>
<?php $lawyer_description = get_post_meta(get_the_ID(),'_cmb_lawyer_description', true); ?>
<?php $lawyer_phone = get_post_meta(get_the_ID(),'_cmb_lawyer_phone', true); ?>
<?php $lawyer_link_phone = get_post_meta(get_the_ID(),'_cmb_lawyer_link_phone', true); ?>
<?php $lawyer_email = get_post_meta(get_the_ID(),'_cmb_lawyer_email', true); ?>
<?php $lawyer_link_email = get_post_meta(get_the_ID(),'_cmb_lawyer_link_email', true); ?>
<?php $lawyer_rate = get_post_meta(get_the_ID(),'_cmb_lawyer_rate', true); ?>
<?php $lawyer_button = get_post_meta(get_the_ID(),'_cmb_lawyer_button', true); ?>
<?php $lawyer_link_button = get_post_meta(get_the_ID(),'_cmb_lawyer_link_button', true); ?>
<?php if(isset($uncut_redux_demo['lawyer_details_image']['url']) && $uncut_redux_demo['lawyer_details_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-lwr-spacing fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url($uncut_redux_demo['lawyer_details_image']['url']); ?>">
<?php }else{ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-lwr-spacing fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/lawyer/bradcrumb/bradcrumb-7.jpg">
<?php } ?>
   <div class="tp-breadcrumb-cpr-overly tp-breadcrumb-lwr-overly"></div> 
      <div class="container-1230 container">
         <div class="row">
            <div class="col-12">
               <div class="text-center" data-anime='{ "el": "childs", "opacity": [0, 1], "rotateY": [90, 0], "rotateZ": [-10, 0], "translateY": [80, 0], "translateZ": [50, 0], "staggervalue": 200, "duration": 600, "delay": 100, "easing": "easeOutCirc" }'>
                  <h2 class="tp-text-common-white tp-ff-dmserif fs-60 fs-xs-50 ls-m-1 lh-1 fw-400">
                     <?php if(isset($uncut_redux_demo['lawyer_details_title'])){?>
                     <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['lawyer_details_title']));?>
                     <?php }else{?>
                     <?php echo esc_html__( 'Single lawyers', 'uncut' );
                     }
                     ?>
                  </h2>
               </div>
            </div>
         </div>
   </div>
</div>
<div class="tp-team-single-area pt-115 pb-90">
   <div class="container-1230 container">
      <div class="row gx-0">
          <?php if( has_post_thumbnail() ) { ?>
          <div class="col-lg-6">
              <div class="tp-team-lwr-single text-center tp-whitest-bg-2">
                  <img class="tp-team-lwr-single-thumb" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="<?php the_title_attribute(); ?>">
              </div>
          </div>
          <?php } ?>
          <div class="col-lg-6">
              <div class="tp-team-lwr-single-details tp-bg-grey-8 h-100">
                  <div class="tp-team-lwr-single-social mb-45 tp-bg-common-white tp-round-10">
                      <div class="d-flex align-items-start justify-content-between mb-10">
                          <div>
                              <?php if (!empty($lawyer_job)) : ?>
                              <span class="tp-text-grey-7 d-inline-block mb-5"><?php echo esc_html($lawyer_job); ?></span>
                              <?php endif; ?>
                              <h2 class="tp-ff-dmserif fw-400 fs-40 ls-m-1 tp-text-theme-2 lh-1"><?php the_title(); ?></h2>
                          </div>
                          <?php if (!empty($lawyer_rate)) : ?>
                          <span class="tp-text-theme-2 fw-500 tp-team-lwr-ratings mt-5"><i class="fa-sharp fa-solid fa-star tp-text-common-yellow"></i> <?php echo wp_kses_post($lawyer_rate); ?></span>
                          <?php endif; ?>
                      </div>
                      <?php if (!empty($lawyer_description)) : ?>
                      <p class="tp-text-grey-7 lh-26 mb-30"><?php echo wp_kses_post($lawyer_description); ?></p>
                      <?php endif; ?>
                      <div class="tp-footer-digi-sicial tp-team-lwr-social">
                          <?php if (!empty($lawyer_facebook)) : ?>
                          <a href="<?php echo esc_url($lawyer_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
                          <?php endif; ?>
                          <?php if (!empty($lawyer_vimeo)) : ?>
                          <a href="<?php echo esc_url($lawyer_vimeo); ?>"><i class="fa-brands fa-vimeo-v"></i></a>
                          <?php endif; ?>
                          <?php if (!empty($lawyer_linkedin)) : ?>
                          <a href="<?php echo esc_url($lawyer_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                          <?php endif; ?>
                          <?php if (!empty($lawyer_x)) : ?>
                          <a href="<?php echo esc_url($lawyer_x); ?>">
                                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M9.33161 6.77486L15.1688 0H13.7856L8.71722 5.8826L4.66907 0H0L6.12155 8.89546L0 16H1.38336L6.73581 9.78785L11.0109 16H15.68L9.33148 6.77486H9.33187H9.33161ZM7.43696 8.97374L6.81669 8.088L1.88171 1.03969H4.00634L7.98902 6.72789L8.60929 7.61362L13.7863 15.0074H11.6616L7.43709 8.974V8.97361L7.43696 8.97374Z" fill="currentColor" />
                               </svg>
                          </a>
                          <?php endif; ?>
                       </div>
                  </div>
                  <div class="tp-team-lwr-contact ml-50">
                      <?php if (!empty($lawyer_phone)) : ?>
                      <span class="d-block mb-15">
                          <a class="fw-500 tp-text-theme-2" href="<?php echo wp_kses_post($lawyer_link_phone); ?>">
                              <span class="mr-5">
                                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <path d="M8.65482 0.66883C8.65482 0.491728 8.72517 0.32188 8.8504 0.19665C8.97563 0.0714199 9.14548 0.0010664 9.32258 0.0010664C11.093 0.00301066 12.7904 0.70717 14.0422 1.95905C15.2941 3.21093 15.9983 4.90828 16.0002 6.6787C16.0002 6.8558 15.9299 7.02565 15.8046 7.15088C15.6794 7.27611 15.5095 7.34647 15.3324 7.34647C15.1553 7.34647 14.9855 7.27611 14.8603 7.15088C14.735 7.02565 14.6647 6.8558 14.6647 6.6787C14.6631 5.26237 14.0998 3.90451 13.0983 2.90302C12.0968 1.90152 10.7389 1.33818 9.32258 1.33659C9.14548 1.33659 8.97563 1.26624 8.8504 1.14101C8.72517 1.01578 8.65482 0.845932 8.65482 0.66883ZM9.32258 4.00765C10.031 4.00765 10.7104 4.28906 11.2113 4.78998C11.7122 5.2909 11.9936 5.97029 11.9936 6.6787C11.9936 6.8558 12.064 7.02565 12.1892 7.15088C12.3144 7.27611 12.4843 7.34647 12.6614 7.34647C12.8385 7.34647 13.0083 7.27611 13.1336 7.15088C13.2588 7.02565 13.3292 6.8558 13.3292 6.6787C13.3281 5.61642 12.9056 4.59794 12.1545 3.84679C11.4033 3.09564 10.3849 2.67318 9.32258 2.67212C9.14548 2.67212 8.97563 2.74247 8.8504 2.8677C8.72517 2.99293 8.65482 3.16278 8.65482 3.33988C8.65482 3.51699 8.72517 3.68683 8.8504 3.81206C8.97563 3.93729 9.14548 4.00765 9.32258 4.00765ZM15.3945 11.1788C15.7815 11.5668 15.9988 12.0925 15.9988 12.6405C15.9988 13.1885 15.7815 13.7142 15.3945 14.1022L14.7869 14.8027C9.31791 20.0386 -3.9906 6.73346 1.16453 1.24711L1.93245 0.57935C2.32094 0.203183 2.8419 -0.0049107 3.38264 8.80176e-05C3.92337 0.00508674 4.4404 0.222776 4.82186 0.60606C4.84256 0.626761 6.07993 2.23407 6.07993 2.23407C6.44708 2.61979 6.65147 3.13216 6.6506 3.66469C6.64973 4.19721 6.44367 4.70891 6.07525 5.09343L5.30198 6.06569C5.72992 7.10548 6.3591 8.05045 7.15336 8.84633C7.94763 9.6422 8.89133 10.2733 9.93025 10.7033L10.9085 9.92537C11.2931 9.55724 11.8047 9.35142 12.3371 9.35068C12.8694 9.34993 13.3816 9.55431 13.7672 9.92136C13.7672 9.92136 15.3738 11.1581 15.3945 11.1788ZM14.4757 12.1497C14.4757 12.1497 12.8778 10.9203 12.8571 10.8996C12.7195 10.7632 12.5336 10.6867 12.3399 10.6867C12.1461 10.6867 11.9603 10.7632 11.8227 10.8996C11.8047 10.9183 10.4578 11.9914 10.4578 11.9914C10.367 12.0637 10.259 12.111 10.1444 12.1288C10.0297 12.1466 9.91244 12.1343 9.80404 12.0929C8.45814 11.5918 7.23565 10.8073 6.21938 9.79254C5.20311 8.77776 4.4168 7.55643 3.91371 6.21127C3.8691 6.10139 3.85456 5.98162 3.87157 5.86426C3.88859 5.7469 3.93655 5.63619 4.01053 5.5435C4.01053 5.5435 5.08363 4.19596 5.10166 4.1786C5.23806 4.04103 5.31459 3.85514 5.31459 3.66141C5.31459 3.46768 5.23806 3.2818 5.10166 3.14423C5.08096 3.1242 3.8516 1.5249 3.8516 1.5249C3.71197 1.3997 3.52974 1.33265 3.34227 1.33749C3.15479 1.34233 2.97626 1.4187 2.84328 1.55095L2.07536 2.21871C-1.69216 6.74882 9.84077 17.642 13.8106 13.8905L14.4189 13.1894C14.5615 13.0574 14.6471 12.8751 14.6577 12.681C14.6683 12.487 14.603 12.2965 14.4757 12.1497Z" fill="#B17856" />
                                  </svg>
                              </span>
                              <?php echo wp_kses_post($lawyer_phone); ?>
                          </a>
                      </span>
                      <?php endif; ?>
                      <?php if (!empty($lawyer_email)) : ?>
                      <span class="d-block mb-35">
                          <a class="fw-500 tp-text-theme-2" href="<?php echo wp_kses_post($lawyer_link_email); ?>">
                              <span class="mr-5">
                                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <path d="M14.9793 5.3953L10.3613 0.969345C9.73541 0.350068 8.89104 0.00187955 8.0106 7.58713e-06C7.13015 -0.00186438 6.28431 0.342731 5.65584 0.95934L1.02712 5.3953C0.703388 5.70711 0.445639 6.08081 0.269192 6.4942C0.0927447 6.90759 0.00120068 7.35223 0 7.8017L0 12.6652C0.00105904 13.5493 0.352744 14.3969 0.977913 15.0221C1.60308 15.6473 2.45069 15.9989 3.33481 16H12.6723C13.5564 15.9989 14.404 15.6473 15.0292 15.0221C15.6543 14.3969 16.006 13.5493 16.0071 12.6652V7.8017C16.0059 7.35217 15.9143 6.90746 15.7377 6.49405C15.5612 6.08064 15.3032 5.70698 14.9793 5.3953ZM6.58892 1.91243C6.96711 1.53759 7.47861 1.32818 8.01109 1.33018C8.54356 1.33218 9.05347 1.54543 9.42884 1.9231L13.9288 6.23434L9.41817 10.7457C9.03688 11.1091 8.53032 11.3119 8.00354 11.3119C7.47677 11.3119 6.97021 11.1091 6.58892 10.7457L2.07759 6.23434L6.58892 1.91243ZM14.6732 12.6652C14.6732 13.1959 14.4624 13.7048 14.0871 14.08C13.7119 14.4553 13.2029 14.6661 12.6723 14.6661H3.33481C2.80414 14.6661 2.29521 14.4553 1.91997 14.08C1.54473 13.7048 1.33392 13.1959 1.33392 12.6652V7.8017C1.3346 7.67223 1.34777 7.54313 1.37327 7.4162L5.64583 11.6888C6.27326 12.31 7.12056 12.6586 8.00354 12.6586C8.88653 12.6586 9.73383 12.31 10.3613 11.6888L14.6338 7.4162C14.6593 7.54313 14.6725 7.67223 14.6732 7.8017V12.6652Z" fill="#B17856" />
                                  </svg>
                              </span>
                              <?php echo wp_kses_post($lawyer_email); ?>
                          </a>
                      </span>
                      <?php endif; ?>
                      <?php if (!empty($lawyer_button)) : ?>
                      <a href="<?php echo wp_kses_post($lawyer_link_button); ?>" class="tp-btn-lwr-lg d-inline-block lh-0 tp-round-6 fs-16 tp-bg-theme-2 ls-0 tp-btn-switch-animation tp-text-common-white hover-text-white fw-500">
                          <span class="d-flex align-items-center justify-content-center">
                             <span class="btn-text"> <?php echo wp_kses_post($lawyer_button); ?> </span>
                             <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                             <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                         </span> 
                      </a>
                      <?php endif; ?>
                  </div>
              </div>
          </div>
      </div>
   </div>
</div>
<div class="tp-team-lwr-details-area pb-110">
   <div class="container-1230 container">
      <div class="row gx-24">
          <?php if ( is_active_sidebar( 'sidebar-lawyer' ) ){?>
          <div class="col-lg-8">
          <?php }else{ ?>
          <div class="col-lg-12">
          <?php } ?>
              <div class="tp-team-lwr-info mb-30">
                  <?php the_content(); ?>
              </div>
          </div>
          <?php if ( is_active_sidebar( 'sidebar-lawyer' ) ){?>
          <div class="col-lg-4">
              <div class="tp-team-lwr-right ml-100 mb-30 top-sticky">
                  <?php get_sidebar('lawyer');?>
              </div>
          </div>
          <?php } ?>
      </div>
   </div>
</div>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'lawyer');
?>