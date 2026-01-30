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
        <div class="preloader digi-loading">
            <div class="digi-loader"></div>
        </div>
        <div class="back-to-top-wrapper back-to-top-digi">
            <button id="back_to_top" type="button" class="back-to-top-btn">
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
            </button>
        </div>
        <?php if(isset($uncut_redux_demo['header_digital_popup'])  && $uncut_redux_demo['header_digital_popup'] == 1){ ?>
        <div class="subscribe-popup">
           <div class="tp-subscribe-digi-form p-relative tp-round-10 text-center">
                <div class="close">
                    <i class="fa-light fa-xmark"></i>
                </div>
                <?php if ( !empty($uncut_redux_demo['header_digital_popup_form'])) {?>
                <div class="tp-subscribe-digi-form-input tp-footer-digi-news-form mb-50">
                    <?php echo do_shortcode($uncut_redux_demo['header_digital_popup_form']); ?>
                </div>
                <?php } ?>
                <?php if(isset($uncut_redux_demo['header_digital_popup_image']['url']) && $uncut_redux_demo['header_digital_popup_image']['url'] != ''){?>
                <img class="tp-round-6" src="<?php echo esc_url($uncut_redux_demo['header_digital_popup_image']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                <?php }else{ ?>
                <img class="tp-round-6" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/digital/subscribe/subscribe.jpg" alt="<?php bloginfo( 'name' ); ?>">
                <?php } ?>
            </div>
        </div>
        <?php } ?>
        <div class="tp-offcanvas-area">
            <div class="tp-offcanvas-wrapper">
                <div class="tp-offcanvas-top d-flex align-items-center justify-content-between">
                    <div class="tp-offcanvas-logo">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                           <?php if(isset($uncut_redux_demo['logo_offcanvas_digital']['url']) && $uncut_redux_demo['logo_offcanvas_digital']['url'] != ''){?>
                           <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['logo_offcanvas_digital']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                           <?php }else{ ?>
                           <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/digital/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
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
            <header class="tp-header-height digital">
              <div class="tp-header-area">
                 <div class="tp-header-digi-top d-none d-lg-block">
                    <div class="container">
                       <div class="row align-items-center">
                          <div class="col-md-6">
                             <div class="tp-header-digi-discount">
                                 <p class="mb-0 fs-15 tp-ff-jakarta">
                                    <?php if(isset($uncut_redux_demo['header_greeting_image']['url']) && $uncut_redux_demo['header_greeting_image']['url'] != ''){?>
                                    <img class="mr-5" src="<?php echo esc_url($uncut_redux_demo['header_greeting_image']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                    <?php }else{ ?>
                                    <img class="mr-5" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/digital/header/rocket.png" alt="<?php bloginfo( 'name' ); ?>">
                                    <?php } ?>
                                    <?php if ( !empty($uncut_redux_demo['header_digital_greeting'])) {?>
                                    <?php echo html_entity_decode(esc_attr($uncut_redux_demo['header_digital_greeting']));?>
                                    <?php } ?>
                                 </p>
                             </div>
                          </div>
                          <div class="col-md-6">
                             <div class="tp-header-digi-right d-flex align-items-center justify-content-end">
                                <?php if(isset($uncut_redux_demo['header_digital_lang'])  && $uncut_redux_demo['header_digital_lang'] == 1){ ?>
                                <div class="tp-header-lang">
                                   <span class="tp-header-lang-selected tp-lang-toggle pr-15 p-relative fs-14 tp-ff-jakarta tp-text-common-black" id="tp-header-lang-toggle"><i class="fa-light fa-globe"></i> <?php echo esc_html__('English', 'uncut' );?></span>
                                   <ul class="tp-header-lang-list tp-lang-list">
                                      <li><a href="#"><?php echo esc_html__('Spanish', 'uncut' );?></a></li>
                                      <li><a href="#"><?php echo esc_html__('English', 'uncut' );?></a></li>
                                      <li><a href="#"><?php echo esc_html__('Canada', 'uncut' );?></a></li>
                                   </ul>
                                </div>
                                <?php } ?>
                                <div class="tp-header-digi-social">
                                   <?php if ( !empty($uncut_redux_demo['header_digital_facebook'])) {?>
                                   <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_digital_facebook']));?>"><i class="fa-brands fa-facebook"></i></a>
                                   <?php } ?>
                                   <?php if ( !empty($uncut_redux_demo['header_digital_x'])) {?>
                                   <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_digital_x']));?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg></a>
                                   <?php } ?>
                                   <?php if ( !empty($uncut_redux_demo['header_digital_instagram'])) {?>
                                   <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_digital_instagram']));?>"><i class="fa-brands fa-instagram"></i></a>
                                   <?php } ?>
                                   <?php if ( !empty($uncut_redux_demo['header_digital_pinterest'])) {?>
                                   <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_digital_pinterest']));?>"><i class="fa-brands fa-pinterest"></i></a>
                                   <?php } ?>
                                </div>
                             </div>
                          </div>
                       </div>
                    </div>
                 </div>
                 <div  id="tp-header-sticky" class="tp-header-digi-bottom digi-sticky-bg">
                    <div class="container">
                       <div class="tp-header-digi-wrapper tp-header-md-space tp-round-100 p-relative">
                          <div class="row align-items-center">
                             <div class="col-xl-9 col-md-4 col-5">
                                <div class="tp-header-digi-menu-wrap d-flex align-items-center">
                                   <div class="tp-header-logo lh-1 d-flex align-content-center">
                                       <a href="<?php echo esc_url(home_url('/')); ?>">
                                          <?php if(isset($uncut_redux_demo['logo_digital']['url']) && $uncut_redux_demo['logo_digital']['url'] != ''){?>
                                          <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['logo_digital']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                          <?php }else{ ?>
                                          <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/digital/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                                          <?php } ?>
                                       </a>
                                   </div>
                                   <div class="tp-main-menu tp-main-menu-digi ml-90 d-none d-xl-block">
                                      <nav class="tp-mobile-menu-active">
                                         <?php 
                                             wp_nav_menu( 
                                                array( 
                                                   'theme_location' => 'digital',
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
                             <div class="col-xl-3 col-md-8 col-7">
                                <div class="tp-header-digi-btn d-flex align-items-center justify-content-end">
                                   <?php if ( !empty($uncut_redux_demo['header_digital_link_button']) && !empty($uncut_redux_demo['header_digital_button'])) {?>
                                   <a class="tp-btn fw-600 tp-text-common-black tp-bg-theme-primary d-none d-sm-block tp-round-100" href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_digital_link_button']));?>"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_digital_button']));?></a>
                                   <?php } ?>
                                   <button class="tp-header-bar tp-offcanvas-open-btn d-xl-none ml-10">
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
                </div> 
            </div>
        </header>
        <main>