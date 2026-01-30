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
        <div class="preloader pizza-loading">
            <div class="pizza-loader"></div>
        </div>
        <div class="back-to-top-wrapper">
            <button id="back_to_top" type="button" class="back-to-top-btn back-to-top-btn-pizza">
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                   stroke-linejoin="round" />
                </svg>
            </button>
        </div>
        <div class="mouseCursor cursor-outer"></div>
        <div class="mouseCursor cursor-inner cursor-inner-pizza"><span><img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/cursor/cursor.svg" alt="<?php bloginfo( 'name' ); ?>"></span></div>
        <div class="tp-offcanvas-area">
            <div class="tp-offcanvas-wrapper">
                 <div class="tp-offcanvas-top d-flex align-items-center justify-content-between">
                    <div class="tp-offcanvas-logo">
                       <a href="<?php echo esc_url(home_url('/')); ?>">
                            <?php if(isset($uncut_redux_demo['logo_offcanvas_pizza']['url']) && $uncut_redux_demo['logo_offcanvas_pizza']['url'] != ''){?>
                            <img data-width="120" src="<?php echo esc_url($uncut_redux_demo['logo_offcanvas_pizza']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                            <?php }else{ ?>
                            <img data-width="120" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/pizza/logo/logo-black.png" alt="<?php bloginfo( 'name' ); ?>">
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
            <div id="tp-header-sticky" class="tp-header-area tp-header-md-space tp-header-transparent med-sticky-bg-2">
               <div class="container container-1550">
                  <div class="row align-items-center p-relative">
                     <div class="col-xl-8 col-md-4 col-5">
                        <div class="tp-header-digi-menu-wrap d-flex align-items-center">
                           <div class="tp-header-logo lh-1 d-flex align-content-center">
                              <a href="<?php echo esc_url(home_url('/')); ?>">
                                 <?php if(isset($uncut_redux_demo['logo_pizza_white']['url']) && $uncut_redux_demo['logo_pizza_white']['url'] != ''){?>
                                 <img data-width="120" src="<?php echo esc_url($uncut_redux_demo['logo_pizza_white']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                 <?php }else{ ?>
                                 <img data-width="120" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/pizza/logo/logo-white.png" alt="<?php bloginfo( 'name' ); ?>">
                                 <?php } ?>
                              </a>
                           </div>
                           <div class="tp-main-menu tp-main-menu-pizza tp-main-menu-pizza-white ml-90 d-none d-xl-block">
                              <nav class="tp-mobile-menu-active">
                                 <?php 
                                    wp_nav_menu( 
                                    array( 
                                       'theme_location' => 'pizza',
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
                                       'items_wrap'      => '<ul class="%2$s">%3$s</ul>',
                                       'depth'           => 0,        
                                       )
                                 ); ?>
                              </nav>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-4 col-md-8 col-7">
                        <div class="tp-header-digi-btn tp-header-pizza-btn d-flex align-items-center justify-content-end">
                           <?php if ( !empty($uncut_redux_demo['header_pizza_link_phone']) && !empty($uncut_redux_demo['header_pizza_phone'])) {?>
                           <a class="fw-600 tp-text-common-white underline-white hover-text-white ls-m-2 d-none d-sm-block tp-ff-roboto" href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_pizza_link_phone']));?>">
                              <span class="icon d-inline-block tp-transfrom-2 mr-5">
                                 <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.62 8.7501C15.19 8.7501 14.85 8.4001 14.85 7.9801C14.85 7.6101 14.48 6.8401 13.86 6.1701C13.25 5.5201 12.58 5.1401 12.02 5.1401C11.59 5.1401 11.25 4.7901 11.25 4.3701C11.25 3.9501 11.6 3.6001 12.02 3.6001C13.02 3.6001 14.07 4.1401 14.99 5.1101C15.85 6.0201 16.4 7.1501 16.4 7.9701C16.4 8.4001 16.05 8.7501 15.62 8.7501Z" fill="white" />
                                    <path d="M19.23 8.75C18.8 8.75 18.46 8.4 18.46 7.98C18.46 4.43 15.57 1.55 12.03 1.55C11.6 1.55 11.26 1.2 11.26 0.78C11.26 0.36 11.6 0 12.02 0C16.42 0 20 3.58 20 7.98C20 8.4 19.65 8.75 19.23 8.75Z" fill="white" />
                                    <path d="M9.79 12.21L6.52 15.48C6.16 15.16 5.81 14.83 5.47 14.49C4.44 13.45 3.51 12.36 2.68 11.22C1.86 10.08 1.2 8.94 0.72 7.81C0.24 6.67 0 5.58 0 4.54C0 3.86 0.12 3.21 0.36 2.61C0.6 2 0.98 1.44 1.51 0.94C2.15 0.31 2.85 0 3.59 0C3.87 0 4.15 0.0600001 4.4 0.18C4.66 0.3 4.89 0.48 5.07 0.74L7.39 4.01C7.57 4.26 7.7 4.49 7.79 4.71C7.88 4.92 7.93 5.13 7.93 5.32C7.93 5.56 7.86 5.8 7.72 6.03C7.59 6.26 7.4 6.5 7.16 6.74L6.4 7.53C6.29 7.64 6.24 7.77 6.24 7.93C6.24 8.01 6.25 8.08 6.27 8.16C6.3 8.24 6.33 8.3 6.35 8.36C6.53 8.69 6.84 9.12 7.28 9.64C7.73 10.16 8.21 10.69 8.73 11.22C9.09 11.57 9.44 11.91 9.79 12.21Z" fill="white" />
                                    <path d="M19.9701 16.33C19.9701 16.61 19.9201 16.9 19.8201 17.18C19.7901 17.26 19.7601 17.34 19.7201 17.42C19.5501 17.78 19.3301 18.12 19.0401 18.44C18.5501 18.98 18.0101 19.37 17.4001 19.62C17.3901 19.62 17.3801 19.63 17.3701 19.63C16.7801 19.87 16.1401 20 15.4501 20C14.4301 20 13.3401 19.76 12.1901 19.27C11.0401 18.78 9.8901 18.12 8.7501 17.29C8.3601 17 7.9701 16.71 7.6001 16.4L10.8701 13.13C11.1501 13.34 11.4001 13.5 11.6101 13.61C11.6601 13.63 11.7201 13.66 11.7901 13.69C11.8701 13.72 11.9501 13.73 12.0401 13.73C12.2101 13.73 12.3401 13.67 12.4501 13.56L13.2101 12.81C13.4601 12.56 13.7001 12.37 13.9301 12.25C14.1601 12.11 14.3901 12.04 14.6401 12.04C14.8301 12.04 15.0301 12.08 15.2501 12.17C15.4701 12.26 15.7001 12.39 15.9501 12.56L19.2601 14.91C19.5201 15.09 19.7001 15.3 19.8101 15.55C19.9101 15.8 19.9701 16.05 19.9701 16.33Z" fill="white" />
                                 </svg>
                              </span>
                              <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_pizza_phone']));?>
                           </a>
                           <?php } ?>
                           <?php if ( !empty($uncut_redux_demo['header_pizza_link_button']) && !empty($uncut_redux_demo['header_pizza_button'])) {?>
                           <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_pizza_link_button']));?>" class="tp-btn-switch-text pizza d-none d-md-block ml-40 fs-18 tp-bg-common-yellow p-relative tp-round-5 d-inline-block tp-text-common-black-2 hover-text-black fw-400 tp-ff-staat ls-6 lh-1">
                              <span class="tp-btn-pizza-lg">
                                 <span class="btn-double-text" data-text="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_pizza_button']));?>"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_pizza_button']));?></span>
                                 <span class="d-inline-block tp-transfrom-2">
                                    <svg class="ml-5" width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M1.37756 5.58008L8.00005 9.41257L14.5775 5.60255" stroke="#232323" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                       <path d="M8 16.2075V9.40503" stroke="#232323" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                       <path d="M6.44746 1.86L2.44247 4.08752C1.53497 4.59002 0.79248 5.85001 0.79248 6.88501V11.1225C0.79248 12.1575 1.53497 13.4175 2.44247 13.92L6.44746 16.1475C7.30246 16.62 8.70496 16.62 9.55996 16.1475L13.565 13.92C14.4725 13.4175 15.215 12.1575 15.215 11.1225V6.88501C15.215 5.85001 14.4725 4.59002 13.565 4.08752L9.55996 1.86C8.69746 1.38 7.30246 1.38 6.44746 1.86Z" stroke="#232323" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </span>
                              </span>
                           </a>
                           <?php } ?>
                           <button class="tp-header-bar tp-header-bar-pizza tp-offcanvas-open-btn d-xl-none ml-10">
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