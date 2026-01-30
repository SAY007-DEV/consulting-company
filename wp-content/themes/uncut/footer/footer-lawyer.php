<?php $uncut_redux_demo = get_option('redux_demo');?> 
        </main>
        <footer class="lawyer">
            <div class="tp-footer-area tp-bg-theme-2 p-relative pt-90">
                <div class="container container-1230">
                    <div class="mb-30">
                       <div class="row">
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget mb-40">
                                <a class="mb-30 d-inline-block" href="<?php echo esc_url(home_url('/')); ?>">
                                   <?php if(isset($uncut_redux_demo['footer_logo_lawyer']['url']) && $uncut_redux_demo['footer_logo_lawyer']['url'] != ''){?>
                                   <img data-width="107" src="<?php echo esc_url($uncut_redux_demo['footer_logo_lawyer']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                   <?php }else{ ?>
                                   <img data-width="107" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/lawyer/logo/logo-white.png" alt="<?php bloginfo( 'name' ); ?>">
                                   <?php } ?>
                                </a>
                                <?php if ( !empty($uncut_redux_demo['footer_lawyer_text'])) {?>
                                <p class="tp-text-rgba-2 lh-26 mb-25"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_lawyer_text']));?></p>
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
                             <div class="tp-footer-cpr-widget tp-footer-lwr-widget  ml-50 mb-40">
                                 <?php if ( is_active_sidebar( 'footer-lawyer-widget-1' )  ) : ?>
                                 <?php dynamic_sidebar( 'footer-lawyer-widget-1' ); ?>
                                 <?php endif; ?>
                             </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget tp-footer-lwr-widget mb-40 ml-20">
                                 <?php if ( is_active_sidebar( 'footer-lawyer-widget-2' )  ) : ?>
                                 <?php dynamic_sidebar( 'footer-lawyer-widget-2' ); ?>
                                 <?php endif; ?>
                             </div>
                          </div>
                          <div class="col-lg-3 col-md-6 col-sm-6">
                             <div class="tp-footer-cpr-widget mb-40">
                                 <?php if ( is_active_sidebar( 'footer-lawyer-widget-3' )  ) : ?>
                                 <?php dynamic_sidebar( 'footer-lawyer-widget-3' ); ?>
                                 <?php endif; ?>
                             </div>
                          </div>
                       </div>
                    </div>
                    <div class="tp-footer-cpr-bottom">
                       <div class="row align-items-center">
                          <?php if ( !empty($uncut_redux_demo['footer_lawyer_description'])) {?>
                          <div class="col-lg-6">
                             <div class="tp-footer-cpr-bottm-text mb-30">
                                <p class="fw-500 fs-16 tp-text-rgba-2 mb-0"><?php echo html_entity_decode(esc_attr($uncut_redux_demo['footer_lawyer_description']));?></p>
                             </div>
                          </div>
                          <?php } ?>
                          <div class="col-lg-6 ">
                             <div class="tp-footer-lwr-bootom-link text-end mb-30">
                                <?php 
                                    wp_nav_menu( 
                                    array( 
                                       'theme_location' => 'footer-lawyer',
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