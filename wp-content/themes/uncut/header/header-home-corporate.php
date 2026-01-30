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
    <div class="preloader cpr-loading">
        <div class="cpr-loader"></div>
    </div>
    <div class="back-to-top-wrapper">
      <button id="back_to_top" type="button" class="back-to-top-btn back-to-top-btn-cpr">
        <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
               stroke-linejoin="round" />
        </svg>
      </button>
    </div>
    <?php if(isset($uncut_redux_demo['header_corporate_popup'])  && $uncut_redux_demo['header_corporate_popup'] == 1){ ?>
    <div class="subscribe-popup">
      <div class="tp-subscribe-digi-form tp-subscribe-cpr-form p-relative tp-round-10 text-center">
         <div class="close">
            <i class="fa-light fa-xmark"></i>
         </div>
         <div class="tp-subscribe-cpr-wrap">
            <?php if(isset($uncut_redux_demo['header_corporate_popup_image']['url']) && $uncut_redux_demo['header_corporate_popup_image']['url'] != ''){?>
            <img class="tp-round-6 w-100" src="<?php echo esc_url($uncut_redux_demo['header_corporate_popup_image']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
            <?php }else{ ?>
            <img class="tp-round-6 w-100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/subscribe/subscribe.jpg" alt="<?php bloginfo( 'name' ); ?>">
            <?php } ?>
            <div class="tp-subscribe-cpr-content">
               <?php if(isset($uncut_redux_demo['header_corporate_popup_icon_image']['url']) && $uncut_redux_demo['header_corporate_popup_icon_image']['url'] != ''){?>
               <span class="icon mb-10">
                  <img src="<?php echo esc_url($uncut_redux_demo['header_corporate_popup_icon_image']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
               </span>
               <?php } ?>
               <?php if ( !empty($uncut_redux_demo['header_corporate_popup_title'])) {?>
               <h3 class="tp-ff-jakarta mb-15 fs-36 ls-m-4 tp-text-common-black-3 fs-xs-30"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_corporate_popup_title']));?></h3>
               <?php } ?>
               <?php if ( !empty($uncut_redux_demo['header_corporate_popup_description'])) {?>
               <p class="tp-ff-jakarta tp-text-grey-3 mb-40"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_corporate_popup_description']));?></p>
               <?php } ?>
               <?php if ( !empty($uncut_redux_demo['header_corporate_popup_link_button']) && !empty($uncut_redux_demo['header_corporate_popup_button'])) {?>
               <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_corporate_popup_link_button']));?>" class="tp-btn-lg tp-btn-gradient tp-btn-switch-animation mr-15 tp-round-10 fs-18 tp-text-common-white hover-text-white fw-700 d-inline-block text-center tp-ff-jakarta">
                  <span class="d-flex align-items-center justify-content-center">
                     <span class="btn-text"><?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_corporate_popup_button']));?></span>
                     <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                     <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                  </span> 
               </a>
               <?php } ?>
            </div>
         </div>  
      </div>
   </div>
   <?php } ?>
   <div class="mouseCursor cursor-outer"></div>
   <div class="mouseCursor cursor-inner"><span><img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/cursor/cursor.svg" alt="<?php bloginfo( 'name' ); ?>"></span></div>
   <div class="search__popup tp-search-form-toggle search-form-cpr">
      <div class="container">
         <div class="row">
            <div class="col-xxl-12">
               <div class="search__wrapper">
                  <div class="search__top mb-100 d-flex justify-content-between align-items-center">
                     <div class="search__logo">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <?php if(isset($uncut_redux_demo['logo_corporate']['url']) && $uncut_redux_demo['logo_corporate']['url'] != ''){?>
                            <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['logo_corporate']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                            <?php }else{ ?>
                            <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                            <?php } ?>
                        </a>
                     </div>
                     <div class="tp-search-close">
                        <button type="button" class="search__close-btn search-close-btn">
                           <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M17 1L1 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                              <path d="M1 1L17 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                           </svg>                                 
                        </button>
                     </div>
                  </div>
                  <div class="search__form">
                     <form action="<?php echo esc_url(home_url('/')); ?>" method="post">
                        <div class="search__input">
                           <input class="search-input-field" type="search" name="s" placeholder="<?php echo esc_attr__('Type here to search...', 'uncut' );?>">
                           <span class="search-focus-border"></span>
                           <button type="submit">
                              <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M8.55556 16.1111C12.7284 16.1111 16.1111 12.7284 16.1111 8.55556C16.1111 4.38274 12.7284 1 8.55556 1C4.38274 1 1 4.38274 1 8.55556C1 12.7284 4.38274 16.1111 8.55556 16.1111Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M18.0001 18.0002L13.8917 13.8918" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </button>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="tp-offcanvas-area">
      <div class="tp-offcanvas-wrapper">
         <div class="tp-offcanvas-top d-flex align-items-center justify-content-between">
            <div class="tp-offcanvas-logo">
               <a href="<?php echo esc_url(home_url('/')); ?>">
                  <?php if(isset($uncut_redux_demo['logo_offcanvas_corporate']['url']) && $uncut_redux_demo['logo_offcanvas_corporate']['url'] != ''){?>
                  <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['logo_offcanvas_corporate']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                  <?php }else{ ?>
                  <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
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
      <div id="tp-header-sticky" class="tp-header-area tp-header-md-space cpr-sticky-bg">
         <div class="container-fluid container-1510">
            <div class="row align-items-center p-relative">
               <div class="col-xl-9 col-md-4 col-5">
                  <div class="tp-header-digi-menu-wrap d-flex align-items-center">
                     <div class="tp-header-logo lh-1 d-flex align-content-center">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <?php if(isset($uncut_redux_demo['logo_corporate']['url']) && $uncut_redux_demo['logo_corporate']['url'] != ''){?>
                            <img data-width="98" src="<?php echo esc_url($uncut_redux_demo['logo_corporate']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                            <?php }else{ ?>
                            <img data-width="98" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                            <?php } ?>
                        </a>
                     </div>
                     <div class="tp-main-menu tp-main-menu-cpr ml-125 d-none d-xl-block">
                        <nav class="tp-mobile-menu-active">
                           <?php 
                              wp_nav_menu( 
                              array( 
                                 'theme_location' => 'corporate',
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
                     <div class="tp-header-search d-none d-md-block">
                        <button class="search-click tp-text-grey-3 hover-text-black">
                           <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M8.55556 16.1111C12.7284 16.1111 16.1111 12.7284 16.1111 8.55556C16.1111 4.38274 12.7284 1 8.55556 1C4.38274 1 1 4.38274 1 8.55556C1 12.7284 4.38274 16.1111 8.55556 16.1111Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M18.0001 18.0002L13.8917 13.8918" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           </svg>
                        </button>
                     </div>
                     <?php if ( !empty($uncut_redux_demo['header_corporate_link_button']) && !empty($uncut_redux_demo['header_corporate_button'])) {?>
                     <a href="<?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_corporate_link_button']));?>" class="tp-btn-cpr-border d-none d-md-block ml-30 tp-round-10 fs-17 bg-transparent tp-btn-switch-animation tp-text-common-black-3 ls-m-2 tp-ff-jakarta fw-600">
                        <span class="d-flex align-items-center justify-content-center">
                           <span class="btn-text"> <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['header_corporate_button']));?> </span>
                           <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                           <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                       </span> 
                     </a>
                     <?php } ?>
                     <button class="tp-header-bar tp-header-bar-cpr tp-offcanvas-open-btn d-xl-none ml-10">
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