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
        <div class="tp-offcanvas-area showcase">
            <div class="tp-offcanvas-wrapper">
                <div class="tp-offcanvas-top d-flex align-items-center justify-content-between">
                    <div class="tp-offcanvas-logo">
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                           <?php if(isset($uncut_redux_demo['logo_offcanvas_showcase']['url']) && $uncut_redux_demo['logo_offcanvas_showcase']['url'] != ''){?>
                           <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['logo_offcanvas_showcase']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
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
           <header>
               <div class="tp-header-area tp-header-md-space pt-25 tp-header-transparent">
                  <div class="container-fluid container-1693">
                     <div class="row align-items-center p-relative">
                        <div class="col-xl-12">
                           <div class="tp-header-digi-menu-wrap d-flex align-items-center justify-content-between">
                              <div class="tp-header-logo lh-1 d-flex align-content-center">
                                 <a href="<?php echo esc_url(home_url('/')); ?>">
                                     <?php if(isset($uncut_redux_demo['logo_showcase']['url']) && $uncut_redux_demo['logo_showcase']['url'] != ''){?>
                                     <img data-width="100" src="<?php echo esc_url($uncut_redux_demo['logo_showcase']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                     <?php }else{ ?>
                                     <img data-width="100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/digital/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                                     <?php } ?>
                                 </a>
                              </div>
                              <div class="tp-main-menu d-none">
                                 <nav class="tp-mobile-menu-active">
                                    <?php 
                                       wp_nav_menu( 
                                          array( 
                                             'theme_location' => 'showcase',
                                             'container' => '',
                                             'menu_class' => '', 
                                             'menu_id' => '',
                                             'menu'            => '',
                                             'container_class' => '',
                                             'container_id'    => '',
                                             'echo'            => true,
                                             'fallback_cb'       => 'wp_bootstrap_navwalker::fallback',
                                             'walker'            => new Uncut4_Wp_Bootstrap_Navwalker(),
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
                              <div>
                                 <button class="tp-header-bar tp-header-bar-port tp-offcanvas-open-btn ml-10">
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