<?php $uncut_redux_demo = get_option('redux_demo');?> 
         </main>
         <footer>
            <div class="tp-footer-area pt-80 tp-bg-common-black-4 pb-40">
               <div class="container container-1230">
                  <div class="row gx-24">
                     <div class="col-lg-4 col-md-6">
                        <div class="tp-footer-med-widget mr-75 mb-50">
                           <a class="mb-35 d-inline-block" href="<?php echo esc_url(home_url('/')); ?>">
                              <?php if(isset($uncut_redux_demo['footer_logo_medical']['url']) && $uncut_redux_demo['footer_logo_medical']['url'] != ''){?>
                              <img data-width="108" src="<?php echo esc_url($uncut_redux_demo['footer_logo_medical']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                              <?php }else{ ?>
                              <img data-width="108" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/medical/logo/logo-white.png" alt="<?php bloginfo( 'name' ); ?>">  
                              <?php } ?>
                           </a>
                           <?php if ( !empty($uncut_redux_demo['footer_medical_text'])) {?>
                           <p class="tp-text-rgba-3 tp-ff-roboto fw-500 mb-20 lh-30"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_medical_text']));?></p>
                           <?php } ?>
                           <div class="tp-footer-med-social d-flex">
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
                     <div class="col-lg-4 col-md-6">
                        <div class="tp-footer-med-widget mr-85 mb-50">
                           <?php if ( is_active_sidebar( 'footer-medical-widget-1' )  ) : ?>
                           <?php dynamic_sidebar( 'footer-medical-widget-1' ); ?>
                           <?php endif; ?>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-8">
                        <div class="tp-footer-med-widget mb-50">
                           <?php if ( is_active_sidebar( 'footer-medical-widget-2' )  ) : ?>
                           <?php dynamic_sidebar( 'footer-medical-widget-2' ); ?>
                           <?php endif; ?>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <div class="tp-footer-med-bottom tp-round-6 d-flex mt-50 flex-wrap justify-content-between">
                           <?php if ( !empty($uncut_redux_demo['footer_medical_description'])) {?>
                           <div class="tp-footer-med-copyright mr-30">
                              <p class="tp-ff-roboto fw-500 tp-text-rgba-3 mb-10"><?php echo html_entity_decode(esc_attr($uncut_redux_demo['footer_medical_description']));?>
                           </div>
                           <?php } ?>
                           <div class="tp-footer-med-bottom-menu">
                              <?php 
                                 wp_nav_menu( 
                                 array( 
                                    'theme_location' => 'footer-medical',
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