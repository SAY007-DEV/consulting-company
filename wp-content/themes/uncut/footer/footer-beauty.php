<?php $uncut_redux_demo = get_option('redux_demo');?> 
            </main>
           <footer class="beauty">
              <?php if(isset($uncut_redux_demo['footer_beauty_bg']['url']) && $uncut_redux_demo['footer_beauty_bg']['url'] != ''){?>
              <div class="tp-footer-area bg-position p-relative pt-60" data-background="<?php echo esc_url($uncut_redux_demo['footer_beauty_bg']['url']); ?>">
              <?php }else{ ?>
              <div class="tp-footer-area bg-position p-relative pt-60" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/salon/footer/footer.jpg">  
              <?php } ?>
                  <?php if(isset($uncut_redux_demo['footer_beauty_shape_image']['url']) && $uncut_redux_demo['footer_beauty_shape_image']['url'] != ''){?>
                  <img class="tp-footer-salon-shape" data-parallax='{"y": -200, "smoothness": 30}' src="<?php echo esc_url($uncut_redux_demo['footer_beauty_shape_image']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                  <?php }else{ ?>
                  <img class="tp-footer-salon-shape" data-parallax='{"y": -200, "smoothness": 30}' src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/salon/footer/leaf.png" alt="<?php bloginfo( 'name' ); ?>">  
                  <?php } ?>
                 <div class="container container-1230">
                    <div class="mb-30">
                       <div class="row">
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget tp-footer-salon-widget mb-40 mr-20">
                                <a href="<?php echo esc_url(home_url('/')); ?>" class="mb-20 d-inline-block">
                                  <?php if(isset($uncut_redux_demo['footer_logo_beauty']['url']) && $uncut_redux_demo['footer_logo_beauty']['url'] != ''){?>
                                  <img data-width="150" src="<?php echo esc_url($uncut_redux_demo['footer_logo_beauty']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                  <?php }else{ ?>
                                  <img data-width="150" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/salon/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                                  <?php } ?>
                                </a>
                                <?php if ( !empty($uncut_redux_demo['footer_beauty_text'])) {?>
                                <p class="tp-text-rgba-2 lh-26 mb-25 tp-ff-roboto"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_beauty_text']));?></p>
                                <?php } ?>
                                <div class="tp-footer-cpr-widget-social-icon lwr-icon d-flex">
                                    <?php if ( !empty($uncut_redux_demo['footer_facebook'])) {?>
                                    <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_facebook']));?>"><i class="fa-brands fa-facebook-f"></i></a>
                                    <?php } ?>
                                    <?php if ( !empty($uncut_redux_demo['footer_linkedin'])) {?>
                                    <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_linkedin']));?>"><i class="fa-brands fa-linkedin-in"></i></a>
                                    <?php } ?>
                                    <?php if ( !empty($uncut_redux_demo['footer_vimeo'])) {?>
                                    <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_vimeo']));?>"><i class="fa-brands fa-vimeo-v"></i></a>
                                    <?php } ?>
                                    <?php if ( !empty($uncut_redux_demo['footer_x'])) {?>
                                    <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_x']));?>">
                                       <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                         <path d="M9.33161 6.77486L15.1688 0H13.7856L8.71722 5.8826L4.66907 0H0L6.12155 8.89546L0 16H1.38336L6.73581 9.78785L11.0109 16H15.68L9.33148 6.77486H9.33187H9.33161ZM7.43696 8.97374L6.81669 8.088L1.88171 1.03969H4.00634L7.98902 6.72789L8.60929 7.61362L13.7863 15.0074H11.6616L7.43709 8.974V8.97361L7.43696 8.97374Z" fill="currentColor" />
                                       </svg>
                                    </a>
                                    <?php } ?>
                                </div>
                             </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget tp-footer-lwr-widget tp-footer-salon-widget  ml-50 mb-40">
                                 <?php if ( is_active_sidebar( 'footer-beauty-widget-1' )  ) : ?>
                                 <?php dynamic_sidebar( 'footer-beauty-widget-1' ); ?>
                                 <?php endif; ?>
                             </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget tp-footer-lwr-widget tp-footer-salon-widget mb-40 ml-20">
                                 <?php if ( is_active_sidebar( 'footer-beauty-widget-2' )  ) : ?>
                                 <?php dynamic_sidebar( 'footer-beauty-widget-2' ); ?>
                                 <?php endif; ?>
                             </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget mb-40">
                                 <?php if ( is_active_sidebar( 'footer-beauty-widget-3' )  ) : ?>
                                 <?php dynamic_sidebar( 'footer-beauty-widget-3' ); ?>
                                 <?php endif; ?>
                             </div>
                          </div>
                       </div>
                    </div>
                 </div>
                 <div class="tp-footer-cpr-bottom tp-footer-salon-bottom">
                    <div class="container container-1230">
                       <div class="row gx-24 align-items-center">
                          <?php if ( !empty($uncut_redux_demo['footer_beauty_description'])) {?>
                          <div class="col-lg-6">
                             <div class="tp-footer-cpr-bottm-text mb-30">
                                <p class="fw-500 fs-16 tp-text-rgba-2 mb-0"><?php echo html_entity_decode(esc_attr($uncut_redux_demo['footer_beauty_description']));?></a></p>
                             </div>
                          </div>
                          <?php } ?>
                          <div class="col-lg-6 ">
                             <div class="tp-footer-lwr-bootom-link text-end mb-30">
                                <?php 
                                    wp_nav_menu( 
                                    array( 
                                       'theme_location' => 'footer-beauty',
                                       'container' => '',
                                       'menu_class' => '', 
                                       'menu_id' => '',
                                       'menu'            => '',
                                       'container_class' => '',
                                       'container_id'    => '',
                                       'echo'            => true,
                                       'fallback_cb'       => 'wp_bootstrap_navwalker::fallback',
                                       'walker'            => new Uncut_Wp_Bootstrap_Navwalker(),
                                       'before'          => '',
                                       'after'           => '',
                                       'link_before'     => '',
                                       'link_after'      => '',
                                       'items_wrap'      => '<ul class=" %2$s">%3$s</ul>',
                                       'depth'           => 0,        
                                   )
                                 ); ?>
                             </div>
                          </div>
                       </div>
                    </div>
                 </div>
              </div>
           </footer>
        <?php wp_footer(); ?>
    </body>
</html>