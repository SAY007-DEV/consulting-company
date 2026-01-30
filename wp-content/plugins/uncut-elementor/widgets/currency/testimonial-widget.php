<?php
namespace BdevsElementor\Widget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Scheme_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

/**
 * Bdevs Elementor Widget.
 *
 * Elementor widget that inserts an embbedable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
class BdevsTestimonialCurrency extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * Retrieve Bdevs Elementor widget name.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'bdevs-testimonial-currency';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve Bdevs Elementor widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Testimonial Currency', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Testimonial widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-testimonial';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Testimonial widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'currency-elementor' ];
	}

	public function get_keywords() {
		return [ 'testimonial' ];
	}

	public function get_script_depends() {
		return [ 'bdevs-elementor'];
	}

	// BDT Position
	protected function element_pack_position() {
	    $position_options = [
	        ''              => esc_html__('Default', 'bdevs-elementor'),
	        'top-left'      => esc_html__('Top Left', 'bdevs-elementor') ,
	        'top-center'    => esc_html__('Top Center', 'bdevs-elementor') ,
	        'top-right'     => esc_html__('Top Right', 'bdevs-elementor') ,
	        'center'        => esc_html__('Center', 'bdevs-elementor') ,
	        'center-left'   => esc_html__('Center Left', 'bdevs-elementor') ,
	        'center-right'  => esc_html__('Center Right', 'bdevs-elementor') ,
	        'bottom-left'   => esc_html__('Bottom Left', 'bdevs-elementor') ,
	        'bottom-center' => esc_html__('Bottom Center', 'bdevs-elementor') ,
	        'bottom-right'  => esc_html__('Bottom Right', 'bdevs-elementor') ,
	    ];

	    return $position_options;
	}

	protected function _register_controls() {
		$this->start_controls_section(
			'section_content_heading',
			[
				'label' => esc_html__( 'Testimonial', 'Bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => __( 'Subtitle', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Subtitle', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout2',
			[
				'label' => esc_html__( 'Testimonial Items', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
            'testimonial_list',
            [
                'label' => esc_html__( 'Top Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
							'name'        => 'chose_style',
							'label'       => esc_html__( 'Select Stars', 'bdevs-elementor' ),
							'type'        => Controls_Manager::SELECT,
							'dynamic'     => [ 'active' => true ],
							'options' => [
				            '5' => '★★★★★',
				            '4' => '★★★★☆',
				            '3' => '★★★☆☆',
				            '2' => '★★☆☆☆',
				            '1' => '★☆☆☆☆',
				        	],
							'default'   => '5',
							'label_block' => true,
						],
                	[
                        'name' => 'quote',
                        'label' => esc_html__( 'Testimonial Content', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Testimonial content here.',
                        'label_block' => true,
                    ],
                		[
								'name'    => 'client_image',
								'label'   => esc_html__( 'Client Image', 'bdevs-elementor' ),
								'type'    => Controls_Manager::MEDIA,
								'dynamic' => [ 'active' => true ],
								'default'     => esc_html__( '' , 'bdevs-elementor' ),
							],
                    [
                        'name' => 'name',
                        'label' => esc_html__( 'Name', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Name',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ name }}}',
            ]
      );

      $this->add_control(
            'testimonial_list_2',
            [
                'label' => esc_html__( 'Bot Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
							'name'        => 'chose_style_2',
							'label'       => esc_html__( 'Select Stars', 'bdevs-elementor' ),
							'type'        => Controls_Manager::SELECT,
							'dynamic'     => [ 'active' => true ],
							'options' => [
				            '5' => '★★★★★',
				            '4' => '★★★★☆',
				            '3' => '★★★☆☆',
				            '2' => '★★☆☆☆',
				            '1' => '★☆☆☆☆',
				        	],
							'default'   => '5',
							'label_block' => true,
						],
                	[
                        'name' => 'quote_2',
                        'label' => esc_html__( 'Testimonial Content', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Testimonial content here.',
                        'label_block' => true,
                    ],
                		[
								'name'    => 'client_image_2',
								'label'   => esc_html__( 'Client Image', 'bdevs-elementor' ),
								'type'    => Controls_Manager::MEDIA,
								'dynamic' => [ 'active' => true ],
								'default'     => esc_html__( '' , 'bdevs-elementor' ),
							],
                    [
                        'name' => 'name_2',
                        'label' => esc_html__( 'Name', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Name',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ name_2 }}}',
            ]
      );

		$this->end_controls_section();

		/** 
		*	Layout section 
		**/
		$this->start_controls_section(
			'section_content_layout',
			[
				'label' => esc_html__( 'Layout', 'Bdevs-elementor' ),
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Alignment', 'Bdevs-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-justify',
					],
				],
				'prefix_class' => 'elementor%s-align-',
				'description'  => 'Use align to match position',
				'default'      => 'left',
			]
		);	

		$this->end_controls_section();

	}

	public function render() {
		$settings  = $this->get_settings_for_display();
		extract($settings); ?>
		<div id="reviews" class="tp-testimonial-cpc-area tp-currency-bg pt-130 p-relative">
         <span class="tp-testimonial-cpc-sideshape d-none d-md-block"></span>
         <?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
         <div class="container container-1230">
            <div class="row">
               <div class="col-12">
                  <div class="tp-feature-cpc-content text-center mb-50" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-section-cpc-subtitle tp-round-4 mb-20 tp-ff-poppins fw-600 tp-text-common-greyish d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-poppins tp-text-common-white fs-50 fs-lg-45 fw-600 ls-m-2 mb-20"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>
         <?php endif; ?>
         <div class="tp-testimonial-cpc-slide-wrap p-relative fix">
            <span class="tp-testimonial-cpc-shadow left p-absolute d-none d-lg-block"></span>
            <span class="tp-testimonial-cpc-shadow right p-absolute d-none d-lg-block"></span>
            <?php if (!empty($settings['testimonial_list'])) : ?>
            <div class="col-12 mb-25">
               <div class="swiper-container tp-testimonial-cpc-slider-active">
                  <div class="swiper-wrapper slide-transtion">
                  	<?php foreach ($settings['testimonial_list'] as $item) : ?>
                     <div class="swiper-slide">
                        <div class="tp-testimonial-cpc-item tp-round-4 p-relative z-index-1">
                           <div class="tp-testimonial-cpc-shape p-absolute z-index-m-1">
                              <svg width="384" height="326" viewBox="0 0 384 326" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <g filter="url(#filter0_f_1655_613)">
                                 <circle cx="319.5" cy="5.5" r="154.5" fill="#AE72F6" fill-opacity="0.25" />
                                 </g>
                                 <defs>
                                 <filter id="filter0_f_1655_6136" x="-135" y="-449" width="909" height="909" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                    <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                                    <feGaussianBlur stdDeviation="150" result="effect1_foregroundBlur_1655_613" />
                                 </filter>
                                 </defs>
                              </svg>
                           </div>
                           <div class="tp-testimonial-cpc-ratings mb-25">
                           	<?php if( wp_kses_post($item['chose_style']) == '5'): ?> 
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style']) == '4'): ?>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style']) == '1'): ?>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php endif; ?>
                           </div>
                           <p class="tp-text-grey-3 lh-24 mb-35"><?php echo wp_kses_post($item['quote']); ?></p>
                           <div class="d-flex align-items-center">
                           	<?php if (!empty($item['client_image']['url'])) : ?>
                              <img class="tp-round-100 mr-15" src="<?php echo esc_url($item['client_image']['url']); ?>" alt="">
                              <?php endif; ?>
                              <span class="tp-ff-roboto fw-500 fs-16 tp-text-common-white"><?php echo wp_kses_post($item['name']); ?></span>
                           </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
            </div>
            <?php endif; ?>
            <?php if (!empty($settings['testimonial_list_2'])) : ?>
            <div class="col-12">
               <div class="swiper-container tp-testimonial-cpc-slider-active" dir="rtl">
                  <div class="swiper-wrapper slide-transtion">
                  	<?php foreach ($settings['testimonial_list_2'] as $item) : ?>
                     <div class="swiper-slide">
                        <div class="tp-testimonial-cpc-item tp-round-4 p-relative z-index-1">
                           <div class="tp-testimonial-cpc-shape p-absolute z-index-m-1">
                              <svg width="384" height="326" viewBox="0 0 384 326" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <g filter="url(#filter0_f_1655_613)">
                                 <circle cx="319.5" cy="5.5" r="154.5" fill="#AE72F6" fill-opacity="0.25" />
                                 </g>
                                 <defs>
                                 <filter id="filter0_f_1655_6136" x="-135" y="-449" width="909" height="909" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                    <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                                    <feGaussianBlur stdDeviation="150" result="effect1_foregroundBlur_1655_613" />
                                 </filter>
                                 </defs>
                              </svg>
                           </div>
                           <div class="tp-testimonial-cpc-ratings mb-25">
                           	<?php if( wp_kses_post($item['chose_style_2']) == '5'): ?> 
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style_2']) == '4'): ?>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style_2']) == '3'): ?>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style_2']) == '2'): ?>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style_2']) == '1'): ?>
                              <span><i class="fa-solid fa-star-sharp"></i></span>
                              <?php endif; ?>
                           </div>
                           <p class="tp-text-grey-3 lh-24 mb-35"><?php echo wp_kses_post($item['quote_2']); ?></p>
                           <div class="d-inline-flex flex-row-reverse align-items-center">
                           	<?php if (!empty($item['client_image_2']['url'])) : ?>
                              <img class="tp-round-100 mr-15" src="<?php echo esc_url($item['client_image_2']['url']); ?>" alt="">
                              <?php endif; ?>
                              <span class="tp-ff-roboto fw-500 fs-16 tp-text-common-white"><?php echo wp_kses_post($item['name_2']); ?></span>
                           </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
            </div>
            <?php endif; ?>
         </div>
      </div>
       	<?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				var tp_brand_slide = new Swiper(".tp-testimonial-cpc-slider-active", {
			        loop: true,
			        freemode: true,
			        slidesPerView: 'auto',
			        spaceBetween: 0,
			        allowTouchMove: false,
			        speed: 4000,
			        autoplay: {
			            delay: 1,
			            disableOnInteraction: true,
			        },
			    });
			</script>
		<?php }  ?>
	<?php
	}

}