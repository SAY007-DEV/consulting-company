<?php $uncut_redux_demo = get_option('redux_demo');?> 
           </main>
           <footer>
              <div class="tp-footer-area tp-footer-cpc-wrap tp-currency-bg p-relative pt-120 fix">
                  <?php if(isset($uncut_redux_demo['footer_currency_shape_image']['url']) && $uncut_redux_demo['footer_currency_shape_image']['url'] != ''){?>
                  <span class="tp-testimonial-cpc-sideshape footers d-none d-lg-block"></span>
                  <img class="tp-footer-cpc-coin p-absolute d-none d-lg-block" data-parallax='{"y": -200, "smoothness": 30}' src="<?php echo esc_url($uncut_redux_demo['footer_currency_shape_image']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                  <?php }else{ ?>
                  <span class="tp-testimonial-cpc-sideshape footers d-none d-lg-block"></span>
                  <img class="tp-footer-cpc-coin p-absolute d-none d-lg-block" data-parallax='{"y": -200, "smoothness": 30}' src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/currency/footer/coin.png" alt="<?php bloginfo( 'name' ); ?>">
                  <?php } ?>
                  <div class="container container-1230">
                    <div class="mb-35">
                       <div class="row">
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget mb-40">
                                <a class="mb-35 d-inline-block" href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php if(isset($uncut_redux_demo['footer_logo_currency']['url']) && $uncut_redux_demo['footer_logo_currency']['url'] != ''){?>
                                    <img data-width="184" src="<?php echo esc_url($uncut_redux_demo['footer_logo_currency']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                    <?php }else{ ?>
                                    <img data-width="184" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/currency/logo/logo-white.png" alt="<?php bloginfo( 'name' ); ?>">
                                    <?php } ?>
                                </a>
                                <?php if ( !empty($uncut_redux_demo['footer_currency_form'])) {?>
                                <div class="tp-footer-cpr-form tp-crc">
                                   <?php echo do_shortcode($uncut_redux_demo['footer_currency_form']); ?>
                                </div>
                                <?php } ?>
                             </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget ml-100 mb-40">
                                <?php if ( is_active_sidebar( 'footer-currency-widget-1' )  ) : ?>
                                <?php dynamic_sidebar( 'footer-currency-widget-1' ); ?>
                                <?php endif; ?>
                                <div class="tp-footer-cpr-widget-social-icon d-flex">
                                    <?php if ( !empty($uncut_redux_demo['footer_facebook'])) {?>
                                    <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_facebook']));?>"><i class="fa-brands fa-facebook-f"></i></a>
                                    <?php } ?>
                                    <?php if ( !empty($uncut_redux_demo['footer_x'])) {?>
                                    <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_x']));?>">
                                       <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M9.33161 6.77486L15.1688 0H13.7856L8.71722 5.8826L4.66907 0H0L6.12155 8.89546L0 16H1.38336L6.73581 9.78785L11.0109 16H15.68L9.33148 6.77486H9.33187H9.33161ZM7.43696 8.97374L6.81669 8.088L1.88171 1.03969H4.00634L7.98902 6.72789L8.60929 7.61362L13.7863 15.0074H11.6616L7.43709 8.974V8.97361L7.43696 8.97374Z" fill="currentColor" />
                                       </svg>
                                    </a>
                                    <?php } ?>
                                    <?php if ( !empty($uncut_redux_demo['footer_linkedin'])) {?>
                                    <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_linkedin']));?>"><i class="fa-brands fa-linkedin-in"></i></a>
                                    <?php } ?>
                                 </div>
                             </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget ml-90 mb-40">
                                <?php if ( is_active_sidebar( 'footer-currency-widget-2' )  ) : ?>
                                <?php dynamic_sidebar( 'footer-currency-widget-2' ); ?>
                                <?php endif; ?>
                             </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget mb-40">
                                <?php if ( is_active_sidebar( 'footer-currency-widget-3' )  ) : ?>
                                <?php dynamic_sidebar( 'footer-currency-widget-3' ); ?>
                                <?php endif; ?>
                             </div>
                          </div>
                       </div>
                    </div>
                    <?php if ( !empty($uncut_redux_demo['footer_currency_description'])) {?>
                    <div class="tp-footer-cpr-bottom pb-10">
                       <div class="row justify-content-center">
                          <div class="col-12 col-lg-8">
                             <div class="text-center">
                                <p class="tp-ff-roboto tp-text-rgba-3 lh-22"><?php echo html_entity_decode(esc_attr($uncut_redux_demo['footer_currency_description']));?></p>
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