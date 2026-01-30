<?php
/**
 * The template for displaying 404 pages (Not Found)
 */
    $uncut_redux_demo = get_option('redux_demo');
    get_header(); 
?> 
<?php if(isset($uncut_redux_demo['404_banner_image']['url']) && $uncut_redux_demo['404_banner_image']['url'] != ''){ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing-2 page fix p-relative z-index-1 bg-position" data-background="<?php echo esc_url($uncut_redux_demo['404_banner_image']['url']); ?>" >
<?php }else{ ?>
<div class="tp-breadcrumb-area tp-breadcrumb-cpr-spacing-2 page fix p-relative z-index-1 bg-position">
<?php } ?>
    <?php if(isset($uncut_redux_demo['blog_animation'])  && $uncut_redux_demo['blog_animation'] == 1){ ?>
    <div class="shape-image-animation tp-hero-cpr-shape p-0 w-100 d-none d-md-block">
        <svg xmlns="http://www.w3.org/2000/svg" height="400" viewBox="0 180 2500 200" fill="#ffffff"> 
            <path class="st1" d="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250">
            <animate
                attributeName="d"
                dur="5s"
                values="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250;
                        M 0 250 C 400 50 400 400 3000 250 L 3000 550 L 0 550 L 0 250;
                        M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250"
                repeatCount="indefinite"
                />
            </path>
        </svg>
    </div> 
    <?php } ?>
    <div class="tp-breadcrumb-cpr-overly"></div> 
    <div class="container-1230 container">
        <div class="row">
            <div class="col-12">
                <div class="text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <h2 class="tp-text-common-white tp-ff-jakarta fs-60 ls-m-4 mb-5">
                        <?php if(isset($uncut_redux_demo['404_heading'])){?>
                        <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['404_heading']));?>
                        <?php }else{?>
                        <?php echo esc_html__( '404 Page', 'uncut' );
                        }
                        ?>
                    </h2>
                </div>
            </div>
        </div>
    </div>
</div>
<section class="error_area pt-120 pb-140 over-hidden">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="error__content text-center">
                    <h1 class="title mb-30 tp-ff-jakarta">
                        <?php if(isset($uncut_redux_demo['404_title'])){?>
                        <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['404_title']));?>
                        <?php }else{?>
                        <?php echo esc_html__( 'OOPS! Nothing Was Found', 'uncut' );
                        }
                        ?>
                    </h1>
                    <p class="mb-40 tp-ff-jakarta fs-17">
                        <?php if(isset($uncut_redux_demo['404_description'])){?>
                        <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['404_description']));?>
                        <?php }else{?>
                        <?php echo esc_html__( 'Oops! it could be you or us, there is no page here. It might have been moved or deleted', 'uncut' );
                        }
                        ?>
                    </p>
                    <div class="my-btn d-inline-block">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="tp-btn-lg mb-15 tp-btn-gradient tp-btn-switch-animation mr-15 tp-round-10 fs-18 tp-text-common-white hover-text-white fw-700 d-inline-block text-center tp-ff-jakarta">
                           <span class="d-flex align-items-center justify-content-center">
                                <span class="btn-text">
                                    <?php if(isset($uncut_redux_demo['404_button'])){?>
                                    <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['404_button']));?>
                                    <?php }else{?>
                                    <?php echo esc_html__( 'Back To Home', 'uncut' );
                                    }
                                    ?>
                                </span>
                              <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                              <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                          </span> 
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
  get_footer();
?> 