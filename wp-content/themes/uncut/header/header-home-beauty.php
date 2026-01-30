<!doctype html>
<html class="no-js" <?php language_attributes(); ?>>
<?php $uncut_redux_demo = get_option('redux_demo'); ?>
    <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ( ! function_exists( 'has_site_icon' ) || ! has_site_icon() ) { ?>
        <?php if(isset($uncut_redux_demo['favicon']['url'])){?>
        <link rel="shortcut icon" href="<?php echo esc_url($uncut_redux_demo['favicon']['url']); ?>">
        <?php }?>
    <?php }?>
    <?php wp_head(); ?> 
    </head>
    <body id="post-<?php the_ID(); ?>" <?php body_class(); ?>>
        <?php wp_body_open(); ?>
        <div class="preloader salon-loading">
            <div class="salon-loader"></div>
        </div>
        <div class="back-to-top-wrapper">
            <button id="back_to_top" type="button" class="back-to-top-btn back-to-top-btn-salon">
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                   stroke-linejoin="round" />
                </svg>
            </button>
        </div>
        <?php if(isset($uncut_redux_demo['header_beauty_popup'])  && $uncut_redux_demo['header_beauty_popup'] == 1){ ?>
        <div class="subscribe-popup d-none d-md-block">
            <div class="tp-subscribe-salon-form p-relative tp-round-10 text-center tp-bg-common-white">
                <div class="tp-subscribe-salon-form-input d-flex align-items-center">
                    <?php if(isset($uncut_redux_demo['header_beauty_popup_image']['url']) && $uncut_redux_demo['header_beauty_popup_image']['url'] != ''){?>
                    <div class="tp-subscribe-salon-thumb">
                       <img class="w-100" src="<?php echo esc_url($uncut_redux_demo['header_beauty_popup_image']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                    </div>
                    <?php }else{ ?>
                    <div class="tp-subscribe-salon-thumb">
                       <img class="w-100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/salon/subscribe/thumb.jpg" alt="<?php bloginfo( 'name' ); ?>">
                    </div>
                    <?php } ?>
                    <div class="tp-footer-cpr-form tp-subscribe-salon-content">
                       <?php if(isset($uncut_redux_demo['header_beauty_popup_shape_image']['url']) && $uncut_redux_demo['header_beauty_popup_shape_image']['url'] != ''){?>
                       <img class="tp-subscribe-salon-shape" src="<?php echo esc_url($uncut_redux_demo['header_beauty_popup_shape_image']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                       <?php }else{ ?>
                       <img class="tp-subscribe-salon-shape" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/salon/subscribe/shape.png" alt="<?php bloginfo( 'name' ); ?>">
                       <?php } ?>
                       <div class="close">
                          <i class="fa-light fa-xmark"></i>
                       </div>
                       <?php if ( !empty($uncut_redux_demo['header_beauty_popup_description'])) {?>
                       <p class="tp-ff-roboto fs-18 ls-m-1 lh-24 tp-text-grey-11 mb-5"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_beauty_popup_description']));?></p>
                       <?php } ?>
                       <?php if ( !empty($uncut_redux_demo['header_beauty_popup_title'])) {?>
                       <h2 class="tp-ff-yeseva fw-400 fs-90 fs-xs-50 ls-m-5 tp-text-theme-3 lh-1"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_beauty_popup_title']));?></h2>
                       <?php } ?>
                       <?php if ( !empty($uncut_redux_demo['header_beauty_popup_subtitle'])) {?>
                       <span class="tp-ff-poppins fw-700 fs-16 tp-text-common-sky d-block mb-30"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_beauty_popup_subtitle']));?></span>
                       <?php } ?>
                       <?php if ( !empty($uncut_redux_demo['header_beauty_popup_button']) && !empty($uncut_redux_demo['header_beauty_popup_link_button'])) {?>
                       <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_beauty_popup_link_button']));?>" class="tp-btn-switch-text mb-10 fs-16 bg-hover-black p-relative tp-round-10 d-inline-block hover-text-white tp-bg-common-sky tp-text-common-white fw-500 tp-ff-roboto lh-26">
                          <span class="tp-btn-salon-lg">
                             <span class="mr-5">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                   <path d="M11.0133 3.7666L8.94665 2.1666C8.67998 1.89993 8.07998 1.7666 7.67998 1.7666H5.14665C4.34665 1.7666 3.47998 2.3666 3.27998 3.1666L1.67998 8.03327C1.34665 8.9666 1.94665 9.7666 2.94665 9.7666H5.61332C6.01332 9.7666 6.34665 10.0999 6.27998 10.5666L5.94665 12.6999C5.81332 13.2999 6.21332 13.9666 6.81332 14.1666C7.34665 14.3666 8.01332 14.0999 8.27998 13.6999L11.0133 9.63327" stroke="white" stroke-width="1.5" stroke-miterlimit="10" />
                                   <path d="M14.4133 3.76667V10.3C14.4133 11.2333 14.0133 11.5667 13.08 11.5667H12.4133C11.48 11.5667 11.08 11.2333 11.08 10.3V3.76667C11.08 2.83333 11.48 2.5 12.4133 2.5H13.08C14.0133 2.5 14.4133 2.83333 14.4133 3.76667Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                             </span>
                             <span class="btn-double-text" data-text="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_beauty_popup_button']));?>"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_beauty_popup_button']));?></span>
                          </span>
                       </a>
                       <?php } ?>
                       <?php if ( !empty($uncut_redux_demo['header_beauty_popup_bottom_text'])) {?>
                       <div class="checkbox d-flex justify-content-center">
                          <input class="tp-checkbox" type="checkbox" id="checkbox">
                          <label for="checkbox" class="fw-400 tp-ff-roboto fs-14 ls-0 tp-text-grey-11"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_beauty_popup_bottom_text']));?></label>
                       </div>
                       <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
        <div class="tp-offcanvas-area">
          <div class="tp-offcanvas-wrapper">
             <div class="tp-offcanvas-top d-flex align-items-center justify-content-between">
                <div class="tp-offcanvas-logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <?php if(isset($uncut_redux_demo['logo_offcanvas_beauty']['url']) && $uncut_redux_demo['logo_offcanvas_beauty']['url'] != ''){?>
                        <img data-width="150" src="<?php echo esc_url($uncut_redux_demo['logo_offcanvas_beauty']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                        <?php }else{ ?>
                        <img data-width="150" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/salon/logo/logo-2.png" alt="<?php bloginfo( 'name' ); ?>">
                        <?php } ?>
                    </a>
                </div>
                <div class="tp-offcanvas-close">
                   <button class="tp-offcanvas-close-btn">
                      <svg width="37" height="38" viewBox="0 0 37 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                         <path d="M9.19141 9.80762L27.5762 28.1924" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                         <path d="M9.19141 28.1924L27.5762 9.80761" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                   </button>
                </div>
             </div>
             <div class="tp-offcanvas-main">
                <div class="tp-offcanvas-content">
                     <?php if ( !empty($uncut_redux_demo['header_offcanvas_title'])) {?>
                     <h3 class="tp-offcanvas-title"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_title']));?></h3>
                     <?php } ?>
                     <?php if ( !empty($uncut_redux_demo['header_offcanvas_description'])) {?>
                     <p><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_description']));?> </p>
                     <?php } ?>
                </div>
                <div class="tp-offcanvas-menu d-xl-none">
                   <nav></nav>
                </div>
                <div class="tp-offcanvas-contact">
                     <?php if ( !empty($uncut_redux_demo['header_offcanvas_contact_title'])) {?>
                     <h3 class="tp-offcanvas-title fs-20"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_contact_title']));?></h3>
                     <?php } ?>
                     <ul>
                        <?php if ( !empty($uncut_redux_demo['header_offcanvas_link_phone']) && !empty($uncut_redux_demo['header_offcanvas_phone'])) {?>
                        <li><a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_link_phone']));?>"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_phone']));?></a></li>
                        <?php } ?>
                        <?php if ( !empty($uncut_redux_demo['header_offcanvas_email']) && !empty($uncut_redux_demo['header_offcanvas_link_email'])) {?>
                        <li><a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_link_email']));?>"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_email']));?></a></li>
                        <?php } ?>
                        <?php if ( !empty($uncut_redux_demo['header_offcanvas_location']) && !empty($uncut_redux_demo['header_offcanvas_link_location'])) {?>
                        <li><a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_link_location']));?>"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_location']));?></a></li>
                        <?php } ?>
                     </ul>
                </div>
                <?php if(isset($uncut_redux_demo['header_offcanvas_social'])  && $uncut_redux_demo['header_offcanvas_social'] == 1){ ?>
                <div class="tp-offcanvas-social">
                  <?php if ( !empty($uncut_redux_demo['header_offcanvas_social_title'])) {?>
                  <h3 class="tp-offcanvas-title sm"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_offcanvas_social_title']));?></h3>
                  <?php } ?>
                  <?php
                  global $redux_demo;
                  $data = $redux_demo['social_links'] ?? [];

                  if ( empty( $data['text-field'] ) ) {
                     } else {
                      $count = count( $data['text-field'] );
                      echo '<ul class="social social-bg d-flex">';
                      for ( $i = 0; $i < $count; $i++ ) {
                          $title     = $data['text-field'][ $i ] ?? '';
                          $url       = $data['link-field'][ $i ] ?? '#';
                          $icon_img  = $data['icon-image'][ $i ]['url'] ?? '';

                          if ( empty( $icon_img ) ) {
                              continue;
                          }
                          ?>
                          <li class="mr-2 rotate-hover" title="<?php echo esc_attr( $title ); ?>">
                              <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"
                                 class="text-center pr-0 text-white d-block transition-3 rotate">
                                  <img src="<?php echo esc_url( $icon_img ); ?>" alt="<?php echo esc_attr( $title ); ?>">
                              </a>
                          </li>
                          <?php
                      }
                      echo '</ul>';
                  }
                  ?>
                </div>
                <?php } ?>
             </div>
          </div>
       </div>
       <div class="body-overlay"></div>
       <header class="tp-header-height">
          <div id="tp-header-sticky" class="tp-header-area tp-header-md-space tp-header-transparent salon-sticky-bg">
             <div class="container container-1710">
                <div class="row align-items-center p-relative">
                   <div class="col-xl-2 col-5">
                      <div class="tp-header-logo lh-1">
                         <a href="<?php echo esc_url(home_url('/')); ?>">
                            <?php if(isset($uncut_redux_demo['logo_beauty']['url']) && $uncut_redux_demo['logo_beauty']['url'] != ''){?>
                            <img data-width="150" src="<?php echo esc_url($uncut_redux_demo['logo_beauty']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                            <?php }else{ ?>
                            <img data-width="150" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/salon/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                            <?php } ?>
                         </a>
                      </div>
                   </div>
                   <div class="col-xl-8 d-none d-xl-block">
                      <div class="tp-header-digi-menu-wrap d-flex">
                         <div class="tp-main-menu tp-main-menu-salon d-none d-xl-block">
                            <nav class="tp-mobile-menu-active">
                               <?php 
                                 wp_nav_menu( 
                                 array( 
                                    'theme_location' => 'beauty',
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
                   </div>
                   <div class="col-xl-2 col-7">
                      <div class="tp-header-med-btn d-flex align-items-center justify-content-end">
                         <?php if ( !empty($uncut_redux_demo['header_beauty_link_phone']) && !empty($uncut_redux_demo['header_beauty_phone'])) {?>
                         <a class="fw-500 tp-text-common-white underline-white hover-text-white fw-500 d-none d-sm-block tp-ff-poppins" href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_beauty_link_phone']));?>">
                            <span class="icon d-inline-block">
                               <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M16.4774 13.7473C16.4774 14.0173 16.4174 14.2948 16.2899 14.5648C16.1624 14.8348 15.9974 15.0898 15.7799 15.3298C15.4124 15.7348 15.0074 16.0273 14.5499 16.2148C14.0999 16.4023 13.6124 16.4998 13.0874 16.4998C12.3224 16.4998 11.5049 16.3198 10.6424 15.9523C9.77994 15.5848 8.91744 15.0898 8.06244 14.4673C7.19994 13.8373 6.38244 13.1398 5.60244 12.3673C4.82994 11.5873 4.13244 10.7698 3.50994 9.91476C2.89494 9.05976 2.39994 8.20476 2.03994 7.35726C1.67994 6.50226 1.49994 5.68476 1.49994 4.90476C1.49994 4.39476 1.58994 3.90726 1.76994 3.45726C1.94994 2.99976 2.23494 2.57976 2.63244 2.20476C3.11244 1.73226 3.63744 1.49976 4.19244 1.49976C4.40244 1.49976 4.61244 1.54476 4.79994 1.63476C4.99494 1.72476 5.16744 1.85976 5.30244 2.05476L7.04244 4.50726C7.17744 4.69476 7.27494 4.86726 7.34244 5.03226C7.40994 5.18976 7.44744 5.34726 7.44744 5.48976C7.44744 5.66976 7.39494 5.84976 7.28994 6.02226C7.19244 6.19476 7.04994 6.37476 6.86994 6.55476L6.29994 7.14726C6.21744 7.22976 6.17994 7.32726 6.17994 7.44726C6.17994 7.50726 6.18744 7.55976 6.20244 7.61976C6.22494 7.67976 6.24744 7.72476 6.26244 7.76976C6.39744 8.01726 6.62994 8.33976 6.95994 8.72976C7.29744 9.11976 7.65744 9.51726 8.04744 9.91476C8.45244 10.3123 8.84244 10.6798 9.23994 11.0173C9.62994 11.3473 9.95244 11.5723 10.2074 11.7073C10.2449 11.7223 10.2899 11.7448 10.3424 11.7673C10.4024 11.7898 10.4624 11.7973 10.5299 11.7973C10.6574 11.7973 10.7549 11.7523 10.8374 11.6698L11.4074 11.1073C11.5949 10.9198 11.7749 10.7773 11.9474 10.6873C12.1199 10.5823 12.2924 10.5298 12.4799 10.5298C12.6224 10.5298 12.7724 10.5598 12.9374 10.6273C13.1024 10.6948 13.2749 10.7923 13.4624 10.9198L15.9449 12.6823C16.1399 12.8173 16.2749 12.9748 16.3574 13.1623C16.4324 13.3498 16.4774 13.5373 16.4774 13.7473Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" />
                                  <path d="M12.15 5.85H15.75M12.15 5.85V2.25V5.85Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                               </svg>
                            </span>
                            <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_beauty_phone']));?>
                         </a>
                         <?php } ?>
                         <button class="tp-header-bar tp-header-salon-bar tp-offcanvas-open-btn d-xl-none ml-10">
                            <span>
                               <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M21.8808 10.2976H3.8808" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                  <path d="M21.8808 6.29756H3.8808" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                  <path d="M21.8808 14.2976H3.8808" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                  <path d="M21.8808 18.2976H3.8808" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                               </svg>
                            </span>
                         </button>
                      </div>
                   </div>
                </div>
             </div>
          </div>
       </header>
       <main>