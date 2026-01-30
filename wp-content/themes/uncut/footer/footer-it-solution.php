<?php $uncut_redux_demo = get_option('redux_demo');?> 
      </main>
      <footer class="it">
         <div class="tp-footer-area tp-black-it-bg p-relative pt-80 pb-40">
            <div class="container container-1230">
               <div class="pb-50">
                  <div class="row">
                     <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="tp-footer-cpr-widget tp-footer-it-widget mb-40 mr-30">
                           <a class="mb-20 d-inline-block" href="<?php echo esc_url(home_url('/')); ?>">
                              <?php if(isset($uncut_redux_demo['footer_logo_it']['url']) && $uncut_redux_demo['footer_logo_it']['url'] != ''){?>
                              <img data-width="123" src="<?php echo esc_url($uncut_redux_demo['footer_logo_it']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                              <?php }else{ ?>
                              <img data-width="123" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/it-solution/logo/logo-white.png" alt="<?php bloginfo( 'name' ); ?>">
                              <?php } ?>
                           </a>
                           <?php if ( !empty($uncut_redux_demo['footer_it_text'])) {?>
                           <p class="tp-text-rgba-3 tp-ff-inter  lh-26 mb-25"><?php echo do_shortcode($uncut_redux_demo['footer_it_text']); ?> </p>
                           <?php } ?>
                           <div class="tp-footer-crt-social tp-social-icon-style">
                              <?php if ( !empty($uncut_redux_demo['footer_facebook'])) {?>
                              <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_facebook']));?>">
                                 <i class="fa-brands fa-facebook-f"></i>
                                 <span></span>
                              </a>
                              <?php } ?>
                              <?php if ( !empty($uncut_redux_demo['footer_vimeo'])) {?>
                              <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_vimeo']));?>">
                                 <i class="fa-brands fa-vimeo-v"></i>
                                 <span></span>
                              </a>
                              <?php } ?>
                              <?php if ( !empty($uncut_redux_demo['footer_linkedin'])) {?>
                              <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_linkedin']));?>">
                                 <i class="fa-brands fa-linkedin-in"></i>
                                 <span></span>
                              </a>
                              <?php } ?>
                              <?php if ( !empty($uncut_redux_demo['footer_x'])) {?>
                              <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_x']));?>">
                                 <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.33161 6.77486L15.1688 0H13.7856L8.71722 5.8826L4.66907 0H0L6.12155 8.89546L0 16H1.38336L6.73581 9.78785L11.0109 16H15.68L9.33148 6.77486H9.33187H9.33161ZM7.43696 8.97374L6.81669 8.088L1.88171 1.03969H4.00634L7.98902 6.72789L8.60929 7.61362L13.7863 15.0074H11.6616L7.43709 8.974V8.97361L7.43696 8.97374Z" fill="currentColor" />
                                 </svg>
                                 <span></span>
                              </a>
                              <?php } ?>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="tp-footer-cpr-widget tp-footer-it-widget  ml-50 mb-40">
                           <?php if ( is_active_sidebar( 'footer-it-widget-1' )  ) : ?>
                           <?php dynamic_sidebar( 'footer-it-widget-1' ); ?>
                           <?php endif; ?>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-6 col-sm-6">
                        <div class="tp-footer-cpr-widget tp-footer-it-widget mb-40">
                           <?php if ( is_active_sidebar( 'footer-it-widget-2' )  ) : ?>
                           <?php dynamic_sidebar( 'footer-it-widget-2' ); ?>
                           <?php endif; ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="tp-footer-cpr-widget tp-footer-it-widget forms mb-40 ml-90">
                           <?php if ( is_active_sidebar( 'footer-it-widget-3' )  ) : ?>
                           <?php dynamic_sidebar( 'footer-it-widget-3' ); ?>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div>
               <?php if ( !empty($uncut_redux_demo['footer_it_description'])) {?>
               <div class="tp-footer-it-bottom tp-round-4">
                  <div class="row align-items-center">
                     <div class="col-lg-12">
                        <div class="text-center">
                           <p class="fw-500 fs-14 tp-ff-inter tp-text-rgba-2 mb-0"><?php echo html_entity_decode(esc_attr($uncut_redux_demo['footer_it_description']));?></p>
                        </div>
                     </div>
                  </div>
               </div>
               <?php } ?>
            </div>
         </div>
      </footer>
      <?php wp_footer(); ?>
   </body>
</html>