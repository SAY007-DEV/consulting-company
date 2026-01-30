<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'charity'); 
?>
<?php 
    while (have_posts()): the_post();
?>
<?php $volunteer_facebook = get_post_meta(get_the_ID(),'_cmb_volunteer_facebook', true); ?>
<?php $volunteer_vimeo = get_post_meta(get_the_ID(),'_cmb_volunteer_vimeo', true); ?>
<?php $volunteer_linkedin = get_post_meta(get_the_ID(),'_cmb_volunteer_linkedin', true); ?>
<?php $volunteer_x = get_post_meta(get_the_ID(),'_cmb_volunteer_x', true); ?>
<?php $volunteer_job = get_post_meta(get_the_ID(),'_cmb_volunteer_job', true); ?>
<?php $volunteer_description = get_post_meta(get_the_ID(),'_cmb_volunteer_description', true); ?>
<?php $volunteer_phone = get_post_meta(get_the_ID(),'_cmb_volunteer_phone', true); ?>
<?php $volunteer_link_phone = get_post_meta(get_the_ID(),'_cmb_volunteer_link_phone', true); ?>
<?php $volunteer_email = get_post_meta(get_the_ID(),'_cmb_volunteer_email', true); ?>
<?php $volunteer_link_email = get_post_meta(get_the_ID(),'_cmb_volunteer_link_email', true); ?>
<?php if(isset($uncut_redux_demo['volunteer_details_image']['url']) && $uncut_redux_demo['volunteer_details_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-chr-area bg-position p-relative z-index-1" data-background="<?php echo esc_url($uncut_redux_demo['volunteer_details_image']['url']); ?>">
<?php }else{ ?>
<div class="tp-breadcrumb-chr-area bg-position p-relative z-index-1" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/breadcrumb/bg.jpg">
<?php } ?>
   <?php if(isset($uncut_redux_demo['volunteer_details_shape_image_1']['url']) && $uncut_redux_demo['volunteer_details_shape_image_1']['url'] != ''){ ?>
   <img class="p-absolute tp-breadcrumb-chr-shape" src="<?php echo esc_url($uncut_redux_demo['volunteer_details_shape_image_1']['url']); ?>" alt="<?php the_title_attribute(); ?>">
   <?php } ?>
   <?php if(isset($uncut_redux_demo['volunteer_details_shape_image_2']['url']) && $uncut_redux_demo['volunteer_details_shape_image_2']['url'] != ''){ ?>
   <img class="p-absolute tp-breadcrumb-chr-shape-2" data-parallax='{"y": -200, "smoothness": 30}' src="<?php echo esc_url($uncut_redux_demo['volunteer_details_shape_image_2']['url']); ?>" alt="<?php the_title_attribute(); ?>">
   <?php } ?>
   <?php if(isset($uncut_redux_demo['volunteer_details_shape_image_3']['url']) && $uncut_redux_demo['volunteer_details_shape_image_3']['url'] != ''){ ?>
   <img class="p-absolute tp-breadcrumb-chr-shape-3 d-none d-sm-block" data-parallax='{"y": -100, "smoothness": 30}' src="<?php echo esc_url($uncut_redux_demo['volunteer_details_shape_image_3']['url']); ?>" alt="<?php the_title_attribute(); ?>">
   <?php } ?>
   <div class="container container-1230">
      <div class="row gx-24 align-items-end">
         <div class="col-lg-6">
            <div class="tp-breadcrumb-chr-content tp-breadcrumb-chr-spacing" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
               <h2 class="tp-ff-libre fs-50 fs-xs-42 ls-m-2 tp-text-common-black-2 mb-5">
                  <?php if(isset($uncut_redux_demo['volunteer_details_title'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['volunteer_details_title']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'Volunteer Details', 'uncut' );
                  }
                  ?>
               </h2>
               <p class="tp-ff-open fw-600 fs-16 ls-m-1 ">
                  <?php if(isset($uncut_redux_demo['volunteer_details_subtitle'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['volunteer_details_subtitle']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'We should help who need really help!', 'uncut' );
                  }
                  ?>
               </p>
            </div>
         </div>
         <div class="col-lg-6">
            <div class="tp-breadcrumb-chr-thumb text-end p-relative">
               <?php if(isset($uncut_redux_demo['volunteer_details_featured_image']['url']) && $uncut_redux_demo['volunteer_details_featured_image']['url'] != ''){ ?>
               <div data-anime='{ "el": "childs", "translateX": [100, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  <img class="tp-breadcrumb-chr-meinus" src="<?php echo esc_url($uncut_redux_demo['volunteer_details_featured_image']['url']); ?>" alt="<?php the_title_attribute(); ?>">
               </div>
               <?php } ?>
               <?php if(isset($uncut_redux_demo['volunteer_details_shape_image_4']['url']) && $uncut_redux_demo['volunteer_details_shape_image_4']['url'] != ''){ ?>
               <img class="tp-breadcrumb-chr-shape-4 p-absolute rotate-infinite-2" src="<?php echo esc_url($uncut_redux_demo['volunteer_details_shape_image_4']['url']); ?>" alt="<?php the_title_attribute(); ?>">
               <?php } ?>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="tp-team-details pb-120 pt-100 p-relative">
    <div class="container-1230 container">
        <div class="row gx-24">
           <div class="col-lg-6 mb-30" data-anime='{ "translateX": [-50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
              <div class="atropos">
                 <div class="atropos-scale">
                     <div class="atropos-rotate">
                         <div class="atropos-inner text-center w-100 overflow-visible">
                             <div data-atropos-offset="-5">
                                <?php if( has_post_thumbnail() ) { ?>
                                <div class="tp-team-med-details-thumb p-relative h-100 mr-40">
                                   <img class="w-100 thumb tp-round-6" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="<?php the_title_attribute(); ?>">
                                   <?php if (!empty($volunteer_operation_label) || !empty($volunteer_operation_count)): ?>
                                   <div class="complite-operation p-absolute tp-round-10 text-center">
                                      <?php if (wp_get_attachment_url($volunteer_icon_image) !='')  { ?>
                                      <span class="icon mb-15 tp-bg-theme-1 text-center rounded-circle d-inline-block">
                                         <img src="<?php echo wp_get_attachment_url($volunteer_icon_image);?>" alt="<?php the_title_attribute(); ?>">
                                      </span>
                                      <?php } ?>
                                      <?php if (!empty($volunteer_operation_count)) : ?>
                                      <h3 class="tp-ff-poppins fw-600 mb-0 fs-48 ls-m-4 tp-text-common-white"><?php echo esc_html($volunteer_operation_count); ?></h3>
                                      <?php endif; ?>
                                      <?php if (!empty($volunteer_operation_label)) : ?>
                                      <span class="tp-ff-roboto fs-16 tp-text-common-white"><?php echo esc_html($volunteer_operation_label); ?></span>
                                      <?php endif; ?>
                                   </div>
                                   <?php endif; ?>
                                </div>
                                <?php } ?>
                             </div>
                         </div> 
                     </div>
                 </div>
             </div>
           </div>
           <div class="col-lg-6"  data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
              <div class="tp-team-med-details-content ml-40 tp-round-10 mb-30">
                 <div class="tp-team-med-details-title">
                    <?php if (!empty($volunteer_job)) : ?>
                    <span class="tp-ff-open fw-600 fs-18 tp-text-theme-4 mb-15 d-inline-block"><?php echo esc_html($volunteer_job); ?></span>
                    <?php endif; ?>
                    <h2 class="tp-ff-libre fs-40 fs-xs-35 ls-m-1 tp-text-common-black-2 mb-30"><?php the_title(); ?></h2>
                    <?php if (!empty($volunteer_description)) : ?>
                    <p class="tp-text-grey-4 tp-ff-open ls-0 lh-30 mb-35"><?php echo wp_kses_post($volunteer_description); ?></p>
                    <?php endif; ?>
                 </div>
                 <div class="tp-bg-grey-10 tp-team-med-details-social team-charity p-relative">
                    <span class="tp-team-med-details-tringle">
                       <svg width="26" height="23" viewBox="0 0 26 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M13 23L25.9904 0.5H0.00961876L13 23Z" fill="white" />
                        </svg>
                    </span>
                    <?php if (!empty($volunteer_phone)) : ?>
                    <span class="d-block mb-15">
                       <a href="<?php echo esc_attr($volunteer_link_phone);?>" class="tp-ff-open fw-600 mb-10 fs-18 d-block tp-text-common-black-4">
                          <svg class="mr-10" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M11 1C11 1 13.1999 1.19999 15.9998 3.9999C18.7997 6.79981 18.9997 8.99973 18.9997 8.99973" stroke="#02a95c" stroke-width="1.5" stroke-linecap="round" />
                             <path d="M11.208 4.53467C11.208 4.53467 12.1979 4.8175 13.6828 6.30238C15.1677 7.78725 15.4505 8.77716 15.4505 8.77716" stroke="#02a95c" stroke-width="1.5" stroke-linecap="round" />
                             <path d="M1.00655 6.93344C0.934217 8.84152 1.41711 12.0819 4.66758 15.3324C5.45176 16.1166 6.23536 16.7397 6.9998 17.2327M2.53775 3.93769C3.93066 2.54479 6.153 2.73193 7.03739 4.31662L7.68638 5.47951C8.27206 6.52895 8.03695 7.90565 7.11451 8.82809C7.1145 8.82809 7.1145 8.82809 7.1145 8.8281C7.11439 8.82821 5.99571 9.9471 8.02428 11.9757C10.0522 14.0036 11.171 12.8863 11.1719 12.8854C11.1719 12.8854 11.1719 12.8854 11.1719 12.8854C12.0943 11.963 13.471 11.7279 14.5204 12.3136L15.6833 12.9626C17.268 13.8469 17.4552 16.0693 16.0623 17.4622C15.2253 18.2992 14.2 18.9504 13.0665 18.9934C12.2525 19.0243 11.196 18.9541 9.9997 18.611" stroke="#02a95c" stroke-width="1.5" stroke-linecap="round" />
                          </svg>
                          <?php echo esc_html($volunteer_phone); ?></a>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($volunteer_email)) : ?>
                    <span class="d-block">
                       <a href="<?php echo esc_attr($volunteer_link_email);?>" class="tp-ff-open fw-500 mb-10 fs-18 tp-text-common-black-4">
                          <svg class="mr-10" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M6.8 9.99937C6.8 10.2203 6.62091 10.3994 6.4 10.3994C6.17909 10.3994 6 10.2203 6 9.99937C6 9.77845 6.17909 9.59937 6.4 9.59937C6.62091 9.59937 6.8 9.77845 6.8 9.99937ZM10.4 9.99937C10.4 10.2203 10.2209 10.3994 10 10.3994C9.77909 10.3994 9.6 10.2203 9.6 9.99937C9.6 9.77845 9.77909 9.59937 10 9.59937C10.2209 9.59937 10.4 9.77845 10.4 9.99937ZM14 9.99937C14 10.2203 13.8209 10.3994 13.6 10.3994C13.3791 10.3994 13.2 10.2203 13.2 9.99937C13.2 9.77845 13.3791 9.59937 13.6 9.59937C13.8209 9.59937 14 9.77845 14 9.99937Z" fill="#072032" stroke="#02a95c" />
                             <path d="M14.5 2.20404C13.1762 1.43827 11.6393 1 10 1C5.02944 1 1 5.02944 1 10C1 11.4397 1.33805 12.8005 1.93912 14.0072C2.09884 14.3279 2.15201 14.6945 2.05941 15.0406L1.52336 17.044C1.29066 17.9137 2.08631 18.7093 2.95601 18.4766L4.95945 17.9406C5.30554 17.848 5.67209 17.9012 5.99278 18.0609C7.19953 18.6619 8.56029 19 10 19C14.9706 19 19 14.9706 19 10C19 8.36071 18.5617 6.82378 17.796 5.5" stroke="#02a95c" stroke-width="1.5" stroke-linecap="round" />
                          </svg>
                          <?php echo esc_html($volunteer_email); ?></a>
                    </span>
                    <?php endif; ?>
                    <span class="tp-process-med-border d-block w-100 mt-35 pb-35"></span>
                    <div class="tp-footer-digi-sicial tp-team-lwr-social">
                        <?php if (!empty($volunteer_facebook)) : ?>
                            <a href="<?php echo esc_url($volunteer_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($volunteer_vimeo)) : ?>
                        <a href="<?php echo esc_url($volunteer_vimeo); ?>"><i class="fa-brands fa-vimeo-v"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($volunteer_linkedin)) : ?>
                        <a href="<?php echo esc_url($volunteer_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($volunteer_x)) : ?>
                        <a href="<?php echo esc_url($volunteer_x); ?>">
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
<?php the_content(); ?>
<?php endwhile; ?>
<?php
    get_template_part('footer/footer', 'charity');
?>