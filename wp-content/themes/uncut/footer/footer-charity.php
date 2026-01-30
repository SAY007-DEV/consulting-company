<?php $uncut_redux_demo = get_option('redux_demo');?> 
            </main>

            <footer>
                <?php if(isset($uncut_redux_demo['footer_charity_bg']['url']) && $uncut_redux_demo['footer_charity_bg']['url'] != ''){?>
                <div class="tp-footer-area pt-85 bg-position p-relative z-index-1" data-background="<?php echo esc_url($uncut_redux_demo['footer_charity_bg']['url']); ?>">
                <?php }else{ ?>
                <div class="tp-footer-area pt-85 bg-position p-relative z-index-1" data-background="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/footer/footer-bg.jpg">
                <?php } ?>
                     <?php if(isset($uncut_redux_demo['footer_charity_shape_image']['url']) && $uncut_redux_demo['footer_charity_shape_image']['url'] != ''){?>
                     <img class="tp-footer-crt-shape p-absolute z-index-m-1" data-parallax='{"y": -300, "smoothness": 30}' src="<?php echo esc_url($uncut_redux_demo['footer_charity_shape_image']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                     <?php }else{ ?>
                     <img class="tp-footer-crt-shape p-absolute z-index-m-1" data-parallax='{"y": -300, "smoothness": 30}' src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/footer/wood.png" alt="<?php bloginfo( 'name' ); ?>">
                     <?php } ?>
                     <div class="container container-1230 pb-15">
                        <div class="row gx-24">
                           <div class="col-lg-2 col-md-4">
                              <div class="tp-footer-crt-logo mb-40">
                                 <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php if(isset($uncut_redux_demo['footer_logo_charity']['url']) && $uncut_redux_demo['footer_logo_charity']['url'] != ''){?>
                                    <img data-width="96" src="<?php echo esc_url($uncut_redux_demo['footer_logo_charity']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                    <?php }else{ ?>
                                    <img data-width="96" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/logo/logo-white.png" alt="<?php bloginfo( 'name' ); ?>">
                                    <?php } ?>
                                 </a>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-4">
                              <div class="tp-footer-crt-widget ml-10 mr-30 mb-40">
                                 <?php if ( is_active_sidebar( 'footer-charity-widget-1' )  ) : ?>
                                 <?php dynamic_sidebar( 'footer-charity-widget-1' ); ?>
                                 <?php endif; ?>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4">
                              <div class="tp-footer-crt-widget ml-40 mr-60 mb-40">
                                 <?php if ( is_active_sidebar( 'footer-charity-widget-2' )  ) : ?>
                                 <?php dynamic_sidebar( 'footer-charity-widget-2' ); ?>
                                 <?php endif; ?>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-4">
                              <div class="tp-footer-crt-widget mb-40">
                                 <?php if ( is_active_sidebar( 'footer-charity-widget-3' )  ) : ?>
                                 <?php dynamic_sidebar( 'footer-charity-widget-3' ); ?>
                                 <?php endif; ?>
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
                        </div>
                     </div>
                     <div class="tp-footer-crt-bottom tp-footer-crt-border">
                        <div class="container container-1230">
                           <div class="row gx-24 align-items-center">
                              <div class="col-lg-8">
                                 <div class="tp-footer-crt-menu">
                                    <nav>
                                       <?php 
                                          wp_nav_menu( 
                                          array( 
                                             'theme_location' => 'footer-charity',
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
                                    </nav>
                                 </div>
                              </div>
                              <?php if ( !empty($uncut_redux_demo['footer_charity_description'])) {?>
                              <div class="col-lg-4">
                                 <div class="tp-footer-crt-copyright text-end">
                                    <p class="tp-ff-open fw-600 fs-16 fs-lg-15 tp-text-rgba-3 mb-0"><?php echo html_entity_decode(esc_attr($uncut_redux_demo['footer_charity_description']));?></p>
                                 </div>
                              </div>
                              <?php } ?>
                           </div>
                        </div>
                    </div>
                </div>
            </footer>
        <?php wp_footer(); ?>
    </body>
</html>