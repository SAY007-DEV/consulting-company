<?php $uncut_redux_demo = get_option('redux_demo');?> 
            <span class="tp-cta-transparent-bg tp-whitest-bg"></span>
           </main>
           <footer>
              <div class="tp-footer-area tp-whitest-bg pt-155">
                 <div class="container">
                    <div class="pb-70">
                       <div class="row">
                          <div class="col-xl-5 col-lg-4 col-md-6">
                             <div class="tp-footer-digi-widget mb-40">
                                 <?php if ( !empty($uncut_redux_demo['footer_digital_form_title'])) {?>
                                 <h4 class="tp-ff-body fs-28 mb-30"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_digital_form_title']));?></h4>
                                 <?php } ?>
                                 <?php if ( !empty($uncut_redux_demo['footer_digital_form'])) {?>
                                 <div class="tp-footer-digi-news-form">
                                    <?php echo do_shortcode($uncut_redux_demo['footer_digital_form']); ?>
                                 </div>
                                 <?php } ?>
                             </div>
                          </div>
                          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                             <div class="tp-footer-digi-widget space mb-40 ml-160">
                                <?php if ( is_active_sidebar( 'footer-digital-widget-1' )  ) : ?>
                                <?php dynamic_sidebar( 'footer-digital-widget-1' ); ?>
                                <?php endif; ?>
                             </div>
                          </div>
                          <div class="col-xl-3 col-lg-4 col-md-12 col-sm-6">
                             <div class="tp-footer-digi-widget mb-40">
                                <?php if ( is_active_sidebar( 'footer-digital-widget-2' )  ) : ?>
                                <?php dynamic_sidebar( 'footer-digital-widget-2' ); ?>
                                <?php endif; ?>
                             </div>
                          </div>
                       </div>
                    </div>
                 </div>
                 <div class="tp-footer-digi-bottom">
                    <div class="container">
                       <div class="row gx-0 tp-footer-digi-border align-items-center">
                          <div class="col-xxl-3 col-xl-2 col-lg-2">
                             <div class="mb-10">
                                 <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php if(isset($uncut_redux_demo['footer_logo_digital']['url']) && $uncut_redux_demo['footer_logo_digital']['url'] != ''){?>
                                    <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['footer_logo_digital']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                    <?php }else{ ?>
                                    <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/digital/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                                    <?php } ?>
                                 </a>  
                             </div>
                          </div>
                          <div class="col-xxl-6 col-xl-8 col-lg-8">
                             <div class="tp-footer-digi-copyright text-center mb-20">
                                <?php if ( !empty($uncut_redux_demo['footer_digital_description'])) {?>
                                <p class="mb-0 fs-10 mt-10"><?php echo html_entity_decode(esc_attr($uncut_redux_demo['footer_digital_description']));?></p>
                                <?php } ?>
                             </div>
                          </div>
                          <div class="col-xxl-3 col-xl-2 col-lg-2">
                             <div class="tp-footer-digi-sicial d-flex justify-content-end mb-10">
                                <?php if ( !empty($uncut_redux_demo['footer_facebook'])) {?>
                                <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_facebook']));?>"><i class="fa-brands fa-facebook-f"></i></a>
                                <?php } ?>
                                <?php if ( !empty($uncut_redux_demo['footer_vimeo'])) {?>
                                <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_vimeo']));?>"><i class="fa-brands fa-vimeo-v"></i></a>
                                <?php } ?>
                                <?php if ( !empty($uncut_redux_demo['footer_linkedin'])) {?>
                                <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['footer_linkedin']));?>"><i class="fa-brands fa-linkedin-in"></i></a>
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
                    </div>
                 </div>
              </div>
           </footer>
        <?php wp_footer(); ?>
    </body>
</html>