<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'digital');
?>
<?php 
    while (have_posts()): the_post();
?>
<?php $teamdigital_facebook = get_post_meta(get_the_ID(),'_cmb_teamdigital_facebook', true); ?>
<?php $teamdigital_vimeo = get_post_meta(get_the_ID(),'_cmb_teamdigital_vimeo', true); ?>
<?php $teamdigital_linkedin = get_post_meta(get_the_ID(),'_cmb_teamdigital_linkedin', true); ?>
<?php $teamdigital_x = get_post_meta(get_the_ID(),'_cmb_teamdigital_x', true); ?>
<?php $teamdigital_job = get_post_meta(get_the_ID(),'_cmb_teamdigital_job', true); ?>
<?php $teamdigital_description = get_post_meta(get_the_ID(),'_cmb_teamdigital_description', true); ?>
<?php $teamdigital_phone = get_post_meta(get_the_ID(),'_cmb_teamdigital_phone', true); ?>
<?php $teamdigital_link_phone = get_post_meta(get_the_ID(),'_cmb_teamdigital_link_phone', true); ?>
<?php $teamdigital_email = get_post_meta(get_the_ID(),'_cmb_teamdigital_email', true); ?>
<?php $teamdigital_link_email = get_post_meta(get_the_ID(),'_cmb_teamdigital_link_email', true); ?>
<div class="tp-breadcrumb-area scene tp-breadcrumb-digi-space-2 tp-bg-common-fruit p-relative">
   <?php if(isset($uncut_redux_demo['teamdigital_details_shape_image']['url']) && $uncut_redux_demo['teamdigital_details_shape_image']['url'] != ''){ ?>
   <div class="tp-breadcrumb-digi-shape-3 p-absolute d-none d-sm-block">
      <img class="layer" data-depth="0.2" src="<?php echo esc_url($uncut_redux_demo['teamdigital_details_shape_image']['url']); ?>" alt="<?php the_title_attribute(); ?>">
   </div>
   <?php } ?>
   <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-12">
            <div class="tp-breadcrumb-title-wrap text-center mb-20"  data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
               <span class="tp-digi-section-subtitle mb-20 fw-500 tp-text-common-black">
                  <?php if(isset($uncut_redux_demo['teamdigital_details_subtitle'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['teamdigital_details_subtitle']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'Our team members', 'uncut' );
                  }
                  ?>
               </span>
               <h2 class="fs-60 fs-md-50 lh-1">
                  <?php if(isset($uncut_redux_demo['teamdigital_details_title'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['teamdigital_details_title']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'Team details', 'uncut' );
                  }
                  ?>
               </h2>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="tp-team-details pt-160 pb-120 p-relative">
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
                    <?php if (!empty($teamdigital_job)) : ?>
                    <span class="tp-digi-section-subtitle mb-20 fw-600 tp-text-common-black"><?php echo esc_html($teamdigital_job); ?></span>
                    <?php endif; ?>
                    <h2 class="lh-1 fs-40 fs-lg-45 mb-25 fs-xl-55"><?php the_title(); ?></h2>
                    <?php if (!empty($teamdigital_description)) : ?>
                    <p class="lh-26 ls-1"><?php echo wp_kses_post($teamdigital_description); ?></p>
                    <?php endif; ?>
                 </div>
                 <div class="tp-bg-grey-10 tp-team-med-details-social team-digital p-relative">
                    <span class="tp-team-med-details-tringle">
                       <svg width="26" height="23" viewBox="0 0 26 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M13 23L25.9904 0.5H0.00961876L13 23Z" fill="white" />
                        </svg>
                    </span>
                    <?php if (!empty($teamdigital_phone)) : ?>
                    <span class="d-block mb-15">
                       <a href="<?php echo esc_attr($teamdigital_link_phone);?>" class="fw-500 fs-20 ls-m-6 tp-text-common-black-4">
                          <svg class="mr-10" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M11 1C11 1 13.1999 1.19999 15.9998 3.9999C18.7997 6.79981 18.9997 8.99973 18.9997 8.99973" stroke="#9cee69" stroke-width="1.5" stroke-linecap="round" />
                             <path d="M11.208 4.53467C11.208 4.53467 12.1979 4.8175 13.6828 6.30238C15.1677 7.78725 15.4505 8.77716 15.4505 8.77716" stroke="#9cee69" stroke-width="1.5" stroke-linecap="round" />
                             <path d="M1.00655 6.93344C0.934217 8.84152 1.41711 12.0819 4.66758 15.3324C5.45176 16.1166 6.23536 16.7397 6.9998 17.2327M2.53775 3.93769C3.93066 2.54479 6.153 2.73193 7.03739 4.31662L7.68638 5.47951C8.27206 6.52895 8.03695 7.90565 7.11451 8.82809C7.1145 8.82809 7.1145 8.82809 7.1145 8.8281C7.11439 8.82821 5.99571 9.9471 8.02428 11.9757C10.0522 14.0036 11.171 12.8863 11.1719 12.8854C11.1719 12.8854 11.1719 12.8854 11.1719 12.8854C12.0943 11.963 13.471 11.7279 14.5204 12.3136L15.6833 12.9626C17.268 13.8469 17.4552 16.0693 16.0623 17.4622C15.2253 18.2992 14.2 18.9504 13.0665 18.9934C12.2525 19.0243 11.196 18.9541 9.9997 18.611" stroke="#9cee69" stroke-width="1.5" stroke-linecap="round" />
                          </svg>
                          <?php echo esc_html($teamdigital_phone); ?></a>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($teamdigital_email)) : ?>
                    <span class="d-block">
                       <a href="<?php echo esc_attr($teamdigital_link_email);?>" class="fw-500 fs-20 ls-m-6 tp-text-common-black-4">
                          <svg class="mr-10" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M6.8 9.99937C6.8 10.2203 6.62091 10.3994 6.4 10.3994C6.17909 10.3994 6 10.2203 6 9.99937C6 9.77845 6.17909 9.59937 6.4 9.59937C6.62091 9.59937 6.8 9.77845 6.8 9.99937ZM10.4 9.99937C10.4 10.2203 10.2209 10.3994 10 10.3994C9.77909 10.3994 9.6 10.2203 9.6 9.99937C9.6 9.77845 9.77909 9.59937 10 9.59937C10.2209 9.59937 10.4 9.77845 10.4 9.99937ZM14 9.99937C14 10.2203 13.8209 10.3994 13.6 10.3994C13.3791 10.3994 13.2 10.2203 13.2 9.99937C13.2 9.77845 13.3791 9.59937 13.6 9.59937C13.8209 9.59937 14 9.77845 14 9.99937Z" fill="#072032" stroke="#9cee69" />
                             <path d="M14.5 2.20404C13.1762 1.43827 11.6393 1 10 1C5.02944 1 1 5.02944 1 10C1 11.4397 1.33805 12.8005 1.93912 14.0072C2.09884 14.3279 2.15201 14.6945 2.05941 15.0406L1.52336 17.044C1.29066 17.9137 2.08631 18.7093 2.95601 18.4766L4.95945 17.9406C5.30554 17.848 5.67209 17.9012 5.99278 18.0609C7.19953 18.6619 8.56029 19 10 19C14.9706 19 19 14.9706 19 10C19 8.36071 18.5617 6.82378 17.796 5.5" stroke="#9cee69" stroke-width="1.5" stroke-linecap="round" />
                          </svg>
                          <?php echo esc_html($teamdigital_email); ?></a>
                    </span>
                    <?php endif; ?>
                    <span class="tp-process-med-border d-block w-100 mt-35 pb-35"></span>
                    <div class="tp-footer-digi-sicial tp-team-lwr-social">
                        <?php if (!empty($teamdigital_facebook)) : ?>
                            <a href="<?php echo esc_url($teamdigital_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($teamdigital_vimeo)) : ?>
                        <a href="<?php echo esc_url($teamdigital_vimeo); ?>"><i class="fa-brands fa-vimeo-v"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($teamdigital_linkedin)) : ?>
                        <a href="<?php echo esc_url($teamdigital_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($teamdigital_x)) : ?>
                        <a href="<?php echo esc_url($teamdigital_x); ?>">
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
    get_template_part('footer/footer', 'digital');
?>