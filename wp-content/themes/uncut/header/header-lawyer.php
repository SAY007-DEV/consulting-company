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
        <div class="preloader lwr-loading">
            <div class="lwr-loader"></div>
        </div>
        <div class="back-to-top-wrapper">
            <button id="back_to_top" type="button" class="back-to-top-btn back-to-top-btn-lwr">
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                       stroke-linejoin="round" />
                </svg>
            </button>
        </div>
        <div class="tp-offcanvas-area">
            <div class="tp-offcanvas-wrapper">
                <div class="tp-offcanvas-top d-flex align-items-center justify-content-between">
                    <div class="tp-offcanvas-logo">
                       <a href="<?php echo esc_url(home_url('/')); ?>">
                            <?php if(isset($uncut_redux_demo['logo_offcanvas_lawyer']['url']) && $uncut_redux_demo['logo_offcanvas_lawyer']['url'] != ''){?>
                            <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['logo_offcanvas_lawyer']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                            <?php }else{ ?>
                            <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/lawyer/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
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
            <div id="tp-header-sticky" class="tp-header-area lwr-sticky-bg">
                <div class="container container-1670">
                    <div class="tp-header-lwr-wrapper tp-header-md-space-2 tp-round-100 p-relative">
                       <div class="row align-items-center">
                          <div class="col-xl-8 col-md-4 col-5">
                             <div class="tp-header-digi-menu-wrap tp-header-lwr-menu-wrap d-flex align-items-center">
                                <div class="tp-header-logo lh-1 d-flex align-content-center">
                                    <a href="<?php echo esc_url(home_url('/')); ?>">
                                       <?php if(isset($uncut_redux_demo['logo_lawyer']['url']) && $uncut_redux_demo['logo_lawyer']['url'] != ''){?>
                                       <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['logo_lawyer']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                       <?php }else{ ?>
                                       <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/lawyer/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                                       <?php } ?>
                                   </a>
                                </div>
                                <div class="tp-main-menu tp-main-menu-lwr ml-85 d-none d-xl-block">
                                   <nav class="tp-mobile-menu-active">
                                      <?php 
                                       wp_nav_menu( 
                                       array( 
                                          'theme_location' => 'lawyer',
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
                             <div class="tp-header-lwr-btn d-flex align-items-center justify-content-end">
                                <?php if ( !empty($uncut_redux_demo['header_lawyer_phone']) && !empty($uncut_redux_demo['header_lawyer_link_phone'])) {?>
                                <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_lawyer_link_phone']));?>" class="fw-500 fs-18 tp-text-theme-2 ls-0 d-none d-md-block">
                                   <span>
                                      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                         <path d="M2.10938 19.7812H3.51562C3.90399 19.7812 4.21875 19.4665 4.21875 19.0781V12C4.21875 11.6116 3.90399 11.2969 3.51562 11.2969H2.10938C0.944458 11.2969 0 12.2413 0 13.4062V17.6719C0 18.8368 0.944458 19.7812 2.10938 19.7812Z" fill="#B17856" />
                                         <path d="M21.8906 11.2969H20.4844C20.096 11.2969 19.7812 11.6116 19.7812 12V20.4844C19.7812 20.8724 19.4661 21.1875 19.0781 21.1875H15.433C15.1417 20.3708 14.3687 19.7812 13.4531 19.7812H10.5938C9.43066 19.7812 8.48438 20.7275 8.48438 21.8906C8.48438 23.0537 9.43066 24 10.5938 24H13.4531C14.3687 24 15.1417 23.4104 15.433 22.5938H19.0781C20.2412 22.5938 21.1875 21.6475 21.1875 20.4844V19.7812H21.8906C23.0555 19.7812 24 18.8368 24 17.6719V13.4062C24 12.2413 23.0555 11.2969 21.8906 11.2969Z" fill="#B17856" />
                                         <path d="M1.43829 9.95856C1.65582 9.91626 1.87958 9.89062 2.10938 9.89062H3.51562C3.7738 9.89062 4.01843 9.94373 4.24731 10.0291C4.53754 6.02216 7.91895 2.8125 12 2.8125C16.0811 2.8125 19.4625 6.02216 19.7527 10.0291C19.9816 9.94373 20.2262 9.89062 20.4844 9.89062H21.8906C22.1204 9.89062 22.3442 9.91626 22.5617 9.95856C22.2316 4.43115 17.6104 0 12 0C6.38965 0 1.76843 4.43115 1.43829 9.95856Z" fill="#B17856" />
                                      </svg>
                                   </span>
                                <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_lawyer_phone']));?></a>
                                <?php } ?>
                                <?php if ( !empty($uncut_redux_demo['header_lawyer_button']) && !empty($uncut_redux_demo['header_lawyer_link_button'])) {?>
                                <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_lawyer_link_button']));?>" class="tp-btn-lwr-lg ml-30 d-none d-sm-block d-inline-block lh-0 tp-round-6 fs-16 tp-bg-theme-2 ls-0 tp-btn-switch-animation tp-text-common-white hover-text-white fw-500">
                                   <span class="d-flex align-items-center justify-content-center">
                                      <span class="btn-text"> <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_lawyer_button']));?> </span>
                                      <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                                      <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                                  </span> 
                                </a>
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
        </header>
        <main>