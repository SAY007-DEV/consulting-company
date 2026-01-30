<?php $uncut_redux_demo = get_option('redux_demo');?> 
       </main>
       <footer>
          <?php if ( is_active_sidebar( 'footer-corporate-widget-1' ) ){?>
          <div class="tp-footer-area tp-bg-common-black-3 p-relative pt-155">
             <?php if(isset($uncut_redux_demo['footer_corporate_animation'])  && $uncut_redux_demo['footer_corporate_animation'] == 1){ ?>
             <div class="shape-image-animation tp-hero-cpr-shape tp-footer-cpr-shape p-0 w-100 d-none d-md-block"> 
                <svg xmlns="http://www.w3.org/2000/svg" height="400" viewBox="0 180 2500 200" fill="#242e45"> 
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
             <?php } ?>
             <div class="container container-1230">
                <div class="mb-50">
                   <div class="row">
                      <div class="col-lg-3 col-md-6 col-sm-6">
                         <div class="tp-footer-cpr-widget mb-40">
                            <?php if ( !empty($uncut_redux_demo['footer_corporate_text'])) {?>
                            <h3 class="tp-ff-jakarta fs-19 mb-35 ls-m-2 lh-28 tp-text-common-white"><span class="tp-text-common-pisces"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_corporate_text']));?></h3>
                            <?php } ?>
                            <?php if ( !empty($uncut_redux_demo['footer_corporate_form'])) {?>
                            <div class="tp-footer-cpr-form tp-ft-cpr">
                               <?php echo do_shortcode($uncut_redux_demo['footer_corporate_form']); ?>
                            </div>
                            <?php } ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6">
                         <div class="tp-footer-cpr-widget ml-100 mb-40">
                            <?php if ( is_active_sidebar( 'footer-corporate-widget-1' )  ) : ?>
                            <?php dynamic_sidebar( 'footer-corporate-widget-1' ); ?>
                            <?php endif; ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-7 col-sm-6">
                         <div class="tp-footer-cpr-widget ml-75 mb-40">
                            <?php if ( is_active_sidebar( 'footer-corporate-widget-2' )  ) : ?>
                            <?php dynamic_sidebar( 'footer-corporate-widget-2' ); ?>
                            <?php endif; ?>
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-5 col-sm-6">
                         <div class="tp-footer-cpr-widget mb-40">
                            <?php if ( is_active_sidebar( 'footer-corporate-widget-3' )  ) : ?>
                            <?php dynamic_sidebar( 'footer-corporate-widget-3' ); ?>
                            <?php endif; ?>
                            <div class="tp-footer-cpr-widget-social-icon d-flex">
                               <?php if ( !empty($uncut_redux_demo['footer_facebook'])) {?>
                               <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_facebook']));?>"><i class="fa-brands fa-facebook-f"></i></a>
                               <?php } ?>
                               <?php if ( !empty($uncut_redux_demo['footer_x'])) {?>
                               <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_x']));?>">
                                 <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M5.25954 0.646484H0.588257L6.12678 7.92395L0.942558 14.0288H3.33782L7.25882 9.41152L10.7405 13.9864H15.4118L9.71235 6.49747L9.72244 6.51039L14.6297 0.731499H12.2345L8.59022 5.02298L5.25954 0.646484ZM3.16672 1.921H4.62096L12.8333 12.7118H11.3791L3.16672 1.921Z" fill="currentColor"/>
                                 </svg>
                               </a>
                               <?php } ?>
                               <?php if ( !empty($uncut_redux_demo['footer_linkedin'])) {?>
                               <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_linkedin']));?>"><i class="fa-brands fa-linkedin-in"></i></a>
                               <?php } ?>
                            </div>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="tp-footer-cpr-bottom">
                   <div class="row align-items-center">
                      <div class="col-lg-3 col-md-3">
                         <div class="tp-footer-cpr-logo mb-30">
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                              <?php if(isset($uncut_redux_demo['footer_logo_corporate']['url']) && $uncut_redux_demo['footer_logo_corporate']['url'] != ''){?>
                              <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['footer_logo_corporate']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                              <?php }else{ ?>
                              <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/logo/logo-white.png" alt="<?php bloginfo( 'name' ); ?>">
                              <?php } ?>
                            </a>
                         </div>
                      </div>
                      <div class="col-lg-9 col-md-9 ">
                          <div class="tp-footer-cpr-bottm-text text-end mb-30">
                              <?php if ( !empty($uncut_redux_demo['footer_corporate_description'])) {?>
                              <p class="mb-0 fw-500 fs-17 tp-ff-jakarta mb-0 tp-text-common-white"><?php echo html_entity_decode(esc_attr($uncut_redux_demo['footer_corporate_description']));?></p>
                              <?php }else{ ?>
                              <p class="mb-0 fw-500 fs-17 tp-ff-jakarta mb-0 tp-text-common-white"><?php echo esc_html__( '© 2025 Uncut. All Rights Reserved.', 'uncut' );?></p>
                              <?php } ?>
                          </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
          <?php }else{ ?>
          <div class="tp-footer-area tp-bg-common-black-3 p-relative">
             <?php if(isset($uncut_redux_demo['footer_corporate_animation'])  && $uncut_redux_demo['footer_corporate_animation'] == 1){ ?>
             <div class="shape-image-animation tp-hero-cpr-shape tp-footer-cpr-shape p-0 w-100 d-none d-md-block"> 
                <svg xmlns="http://www.w3.org/2000/svg" height="400" viewBox="0 180 2500 200" fill="#242e45"> 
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
             <?php } ?>
             <div class="container container-1230">
                <div class="tp-footer-cpr-bottom">
                   <div class="row align-items-center">
                      <div class="col-lg-3 col-md-3">
                         <div class="tp-footer-cpr-logo mb-30">
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                              <?php if(isset($uncut_redux_demo['footer_logo_corporate']['url']) && $uncut_redux_demo['footer_logo_corporate']['url'] != ''){?>
                              <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['footer_logo_corporate']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                              <?php }else{ ?>
                              <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/logo/logo-white.png" alt="<?php bloginfo( 'name' ); ?>">
                              <?php } ?>
                            </a>
                         </div>
                      </div>
                      <div class="col-lg-9 col-md-9 ">
                          <div class="tp-footer-cpr-bottm-text text-end mb-30">
                              <?php if ( !empty($uncut_redux_demo['footer_corporate_description'])) {?>
                              <p class="mb-0 fw-500 fs-17 tp-ff-jakarta mb-0 tp-text-common-white"><?php echo html_entity_decode(esc_attr($uncut_redux_demo['footer_corporate_description']));?></p>
                              <?php }else{ ?>
                              <p class="mb-0 fw-500 fs-17 tp-ff-jakarta mb-0 tp-text-common-white"><?php echo esc_html__( '© 2025 Bizon. All Rights Reserved.', 'uncut' );?></p>
                              <?php } ?>
                          </div>
                      </div>
                   </div>
                </div>
             </div>
          </div>
          <?php } ?>
       </footer>
    <?php wp_footer(); ?>
    </body>
</html>