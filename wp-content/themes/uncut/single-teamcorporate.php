<?php
   $uncut_redux_demo = get_option('redux_demo');
   get_template_part('header/header', 'other-corporate');
?>
<?php 
    while (have_posts()): the_post();
?>
<?php $teamcorporate_facebook = get_post_meta(get_the_ID(),'_cmb_teamcorporate_facebook', true); ?>
<?php $teamcorporate_vimeo = get_post_meta(get_the_ID(),'_cmb_teamcorporate_vimeo', true); ?>
<?php $teamcorporate_linkedin = get_post_meta(get_the_ID(),'_cmb_teamcorporate_linkedin', true); ?>
<?php $teamcorporate_x = get_post_meta(get_the_ID(),'_cmb_teamcorporate_x', true); ?>
<?php $teamcorporate_job = get_post_meta(get_the_ID(),'_cmb_teamcorporate_job', true); ?>
<?php $teamcorporate_description = get_post_meta(get_the_ID(),'_cmb_teamcorporate_description', true); ?>
<?php $teamcorporate_phone = get_post_meta(get_the_ID(),'_cmb_teamcorporate_phone', true); ?>
<?php $teamcorporate_link_phone = get_post_meta(get_the_ID(),'_cmb_teamcorporate_link_phone', true); ?>
<?php $teamcorporate_email = get_post_meta(get_the_ID(),'_cmb_teamcorporate_email', true); ?>
<?php $teamcorporate_link_email = get_post_meta(get_the_ID(),'_cmb_teamcorporate_link_email', true); ?>
<?php if(isset($uncut_redux_demo['team_corporate_details_banner_image']['url']) && $uncut_redux_demo['team_corporate_details_banner_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing pt-140 fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url($uncut_redux_demo['team_corporate_details_banner_image']['url']); ?>">
<?php }else{ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing pt-140 fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/bradcrumb/bradcrumb-3.jpg">
<?php } ?>
   <div class="shape-image-animation tp-hero-cpr-shape p-0 w-100 d-none d-md-block">
      <svg xmlns="http://www.w3.org/2000/svg" height="400" viewBox="0 180 2500 200" fill="#ffffff"> 
      <path class="st1" d="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250">
      <animate
          attributeName="d"
          dur="5s"
          values="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250;
                  M 0 250 C 400 50 400 400 3000 250 L 3000 550 L 0 550 L 0 250;
                  M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250"
          repeatCount="indefinite"
          />
      </path>
      </svg>
  </div> 
  <div class="tp-breadcrumb-cpr-overly"></div> 
   <div class="container-1230 container">
      <div class="row">
         <div class="col-12">
            <div class="text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
               <h2 class="tp-text-common-white tp-ff-jakarta fs-60 ls-m-4 mb-5">
                  <?php if(isset($uncut_redux_demo['team_corporate_details_title'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['team_corporate_details_title']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'Team Details', 'uncut' );
                  }
                  ?>
               </h2>
               <p class="tp-text-border-2 lh-28 fs-17 fw-500 tp-ff-jakarta">
                  <?php if(isset($uncut_redux_demo['team_corporate_details_subtitle'])){?>
                  <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['team_corporate_details_subtitle']));?>
                  <?php }else{?>
                  <?php echo esc_html__( 'Meet our fantastic team.', 'uncut' );
                  }
                  ?>
               </p>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="tp-team-details pb-140 pt-140 p-relative">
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
                    <?php if (!empty($teamcorporate_job)) : ?>
                    <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta text-uppercase"><?php echo esc_html($teamcorporate_job); ?></span>
                    <?php endif; ?>
                    <h2 class="tp-ff-jakarta fs-58 fs-xl-50 fs-lg-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-black-3 mb-25"><?php the_title(); ?></h2>
                    <?php if (!empty($teamcorporate_description)) : ?>
                    <p class="tp-text-grey-3 mb-30 lh-32 tp-ff-jakarta fs-17"><?php echo wp_kses_post($teamcorporate_description); ?></p>
                    <?php endif; ?>
                 </div>
                 <div class="tp-bg-grey-10 tp-team-med-details-social team-corporate p-relative">
                    <span class="tp-team-med-details-tringle">
                       <svg width="26" height="23" viewBox="0 0 26 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M13 23L25.9904 0.5H0.00961876L13 23Z" fill="white" />
                        </svg>
                    </span>
                    <?php if (!empty($teamcorporate_phone)) : ?>
                    <span class="d-block mb-15">
                       <a href="<?php echo esc_attr($teamcorporate_link_phone);?>" class="tp-ff-jakarta fw-600 fs-18 ls-m-2 tp-text-common-black-3">
                          <svg class="mr-10" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M11 1C11 1 13.1999 1.19999 15.9998 3.9999C18.7997 6.79981 18.9997 8.99973 18.9997 8.99973" stroke="#aa3fff" stroke-width="1.5" stroke-linecap="round" />
                             <path d="M11.208 4.53467C11.208 4.53467 12.1979 4.8175 13.6828 6.30238C15.1677 7.78725 15.4505 8.77716 15.4505 8.77716" stroke="#aa3fff" stroke-width="1.5" stroke-linecap="round" />
                             <path d="M1.00655 6.93344C0.934217 8.84152 1.41711 12.0819 4.66758 15.3324C5.45176 16.1166 6.23536 16.7397 6.9998 17.2327M2.53775 3.93769C3.93066 2.54479 6.153 2.73193 7.03739 4.31662L7.68638 5.47951C8.27206 6.52895 8.03695 7.90565 7.11451 8.82809C7.1145 8.82809 7.1145 8.82809 7.1145 8.8281C7.11439 8.82821 5.99571 9.9471 8.02428 11.9757C10.0522 14.0036 11.171 12.8863 11.1719 12.8854C11.1719 12.8854 11.1719 12.8854 11.1719 12.8854C12.0943 11.963 13.471 11.7279 14.5204 12.3136L15.6833 12.9626C17.268 13.8469 17.4552 16.0693 16.0623 17.4622C15.2253 18.2992 14.2 18.9504 13.0665 18.9934C12.2525 19.0243 11.196 18.9541 9.9997 18.611" stroke="#aa3fff" stroke-width="1.5" stroke-linecap="round" />
                          </svg>
                          <?php echo esc_html($teamcorporate_phone); ?></a>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($teamcorporate_email)) : ?>
                    <span class="d-block">
                       <a href="<?php echo esc_attr($teamcorporate_link_email);?>" class="tp-ff-jakarta fw-600 fs-18 ls-m-2 tp-text-common-black-3">
                          <svg class="mr-10" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <path d="M6.8 9.99937C6.8 10.2203 6.62091 10.3994 6.4 10.3994C6.17909 10.3994 6 10.2203 6 9.99937C6 9.77845 6.17909 9.59937 6.4 9.59937C6.62091 9.59937 6.8 9.77845 6.8 9.99937ZM10.4 9.99937C10.4 10.2203 10.2209 10.3994 10 10.3994C9.77909 10.3994 9.6 10.2203 9.6 9.99937C9.6 9.77845 9.77909 9.59937 10 9.59937C10.2209 9.59937 10.4 9.77845 10.4 9.99937ZM14 9.99937C14 10.2203 13.8209 10.3994 13.6 10.3994C13.3791 10.3994 13.2 10.2203 13.2 9.99937C13.2 9.77845 13.3791 9.59937 13.6 9.59937C13.8209 9.59937 14 9.77845 14 9.99937Z" fill="#072032" stroke="#aa3fff" />
                             <path d="M14.5 2.20404C13.1762 1.43827 11.6393 1 10 1C5.02944 1 1 5.02944 1 10C1 11.4397 1.33805 12.8005 1.93912 14.0072C2.09884 14.3279 2.15201 14.6945 2.05941 15.0406L1.52336 17.044C1.29066 17.9137 2.08631 18.7093 2.95601 18.4766L4.95945 17.9406C5.30554 17.848 5.67209 17.9012 5.99278 18.0609C7.19953 18.6619 8.56029 19 10 19C14.9706 19 19 14.9706 19 10C19 8.36071 18.5617 6.82378 17.796 5.5" stroke="#aa3fff" stroke-width="1.5" stroke-linecap="round" />
                          </svg>
                          <?php echo esc_html($teamcorporate_email); ?></a>
                    </span>
                    <?php endif; ?>
                    <span class="tp-process-med-border d-block w-100 mt-35 pb-35"></span>
                    <div class="tp-footer-digi-sicial tp-team-lwr-social">
                        <?php if (!empty($teamcorporate_facebook)) : ?>
                            <a href="<?php echo esc_url($teamcorporate_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($teamcorporate_vimeo)) : ?>
                        <a href="<?php echo esc_url($teamcorporate_vimeo); ?>"><i class="fa-brands fa-vimeo-v"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($teamcorporate_linkedin)) : ?>
                        <a href="<?php echo esc_url($teamcorporate_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($teamcorporate_x)) : ?>
                        <a href="<?php echo esc_url($teamcorporate_x); ?>">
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
    get_template_part('footer/footer', 'corporate');
?>