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
class BdevsWhyChoosePizza extends \Elementor\Widget_Base {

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
		return 'bdevs-whychoose-pizza';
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
		return __( 'Why Choose Pizza', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs About widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-favorite';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs About widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'pizza-elementor' ];
	}

	public function get_keywords() {
		return [ 'whychoose' ];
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
				'label' => esc_html__( 'Why Choose', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
         'chose_style',
         [
            'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
            'type'      => Controls_Manager::SELECT,
            'options'   => [
               'style_1' => esc_html__( 'Style 1', 'bdevs-elementor' ),
               'style_2' => esc_html__( 'Style 2', 'bdevs-elementor' ),
            ],
            'default'   => 'style_1',
         ]
      );

		$this->add_control(
			'featured_image_1',
			[
				'label'   => esc_html__( 'Featured Image 1', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
			'featured_image_2',
			[
				'label'   => esc_html__( 'Featured Image 2', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
			'featured_image',
			[
				'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
	                 'chose_style' => ['style_2']
	            ],
			]
		);

		$this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_3',
			[
				'label'   => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
	                 'chose_style' => ['style_2']
	            ],
			]
		);

		$this->add_control(
			'text',
			[
				'label'       => __( 'Blur Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Text', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_2']
	            ],
			]
		);

		$this->add_control(
			'shape_text',
			[
				'label'       => __( 'Shape Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Shape Text', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => __( 'Subtitle', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Subtitle', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
	         'description',
	         [
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your short description here.', 'bdevs-elementor'),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	         ]
	    );   

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading2',
			[
				'label' => esc_html__( 'Feature List', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
	                 'chose_style' => ['style_1']
	            ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'    => 'icon_image',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                    [
                        'name' => 'title',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'description',
                        'label' => esc_html__( 'Description', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Description',
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->add_control(
            'tabs2',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
	                 'chose_style' => ['style_2']
	            ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
                        'name' => 'subtitle_2',
                        'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Subtitle',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'title_2',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'description_2',
                        'label' => esc_html__( 'Description', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Description',
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title_2 }}}',
            ]
        );

		$this->end_controls_section();

		/** 
		*	Layout section 
		**/
		$this->start_controls_section(
			'section_content_layout',
			[
				'label' => esc_html__( 'Layout', 'bdevs-elementor' ),
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Alignment', 'bdevs-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'bdevs-elementor' ),
						'icon'  => 'fa fa-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'bdevs-elementor' ),
						'icon'  => 'fa fa-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'bdevs-elementor' ),
						'icon'  => 'fa fa-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'bdevs-elementor' ),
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-chose-pizza-area pt-160 pb-160 p-relative">
			 <?php if (!empty($settings['shape_image_1']['url'])): ?>
	         <img class="tp-chose-pizza-shape p-absolute" data-parallax='{"y": -200, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
	         <?php endif; ?>
	         <div class="container container-1230">
	            <div class="row">
	               <div class="col-lg-7">
	                  <div class="tp-chose-pizza-thumb p-relative mr-80 mb-40">
	                  	 <?php if (!empty($settings['shape_image_2']['url'])): ?>
	                     <img class="tp-chose-pizza-shape-2 p-absolute updown" src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_text'])) : ?>
	                     <div class="tp-hero-pizza-round p-absolute">
	                        <span class="tp-hero-pizza-round-text p-relative text-center rounded-circle tp-bg-common-lime tp-ff-staat fw-400 fs-36 lh-1 ls-m-2 tp-text-common-black-2">
	                           <span class="d-inline-block mt-45 ls-4"><?php print wp_kses_post($settings['shape_text']); ?></span>
	                        </span>
	                     </div>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['featured_image_1']['url'])): ?>
	                     <img class="tp-round-6"  data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['featured_image_2']['url'])): ?>
	                     <img class="tp-chose-pizza-thumb-2 f-right tp-round-6"  data-parallax='{"y": 50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-lg-5">
	                  <div class="tp-chose-pizza-content mb-40" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <div class="tp-pizza-title-wrap">
	                     	<?php if (!empty($settings['subtitle'])) : ?>
	                        <span class="mb-20 d-inline-block tp-text-theme-5 fw-600 fs-16 ls-2 tp-ff-roboto"><i class="fa-sharp fa-solid fa-minus"></i> <?php print wp_kses_post($settings['subtitle']); ?></span>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['title'])) : ?>
	                        <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2 mb-15"><?php print wp_kses_post($settings['title']); ?></h2>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['description'])) : ?>
	                        <p class="tp-text-grey-3 mb-40 ls-2 lh-30 tp-ff-roboto fs-16"><?php print wp_kses_post($settings['description']); ?></p>
	                        <?php endif; ?>
	                     </div>
	                     <?php if (!empty($settings['tabs'])) : ?>
	                     <?php 	
				            foreach ( $settings['tabs'] as $item ) : 
					   	 ?>
	                     <div class="tp-service-pizza-item d-flex align-items-center mb-30">
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <span class="icon text-center rounded-circle tp-text-common-black-2 d-inline-block mr-25">
	                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <div>
	                           <h4 class="tp-ff-staat fw-400 fs-24 ls-4 tp-text-common-black-2 mb-5"><?php print wp_kses_post($item['title']); ?> </h4>
	                           <p class="mb-0 tp-ff-roboto tp-text-grey-4"><?php print wp_kses_post($item['description']); ?></p>
	                        </div>
	                     </div>
	                 	 <?php endforeach; ?>
	                 	 <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	         </div>
	      </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-chose-pizza-slider fix pb-100 p-relative">
	    	<?php if (!empty($settings['shape_image_1']['url'])): ?>
	        <img class="leaf p-absolute d-none d-sm-block" data-parallax='{"x": 100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
	        <?php endif; ?>
	        <?php if (!empty($settings['text'])) : ?>
	        <h3 class="big-title tp-ff-staat fw-400 ls-2" data-parallax='{"x": -400, "smoothness": 20}'><?php print wp_kses_post($settings['text']); ?></h3>
	        <?php endif; ?>
	        <div class="container container-1230">
	           <div class="row align-items-center">
	              <div class="col-lg-7">
	                 <div class="tp-chose-pizza-thumb p-relative mr-70 mb-40" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                 	<?php if (!empty($settings['shape_text'])) : ?>
	                    <div class="tp-hero-pizza-round p-absolute z-index-3" data-parallax='{"y": 50, "smoothness": 20}'>
	                       <span class="tp-hero-pizza-round-text p-relative text-center rounded-circle tp-bg-common-lime tp-ff-staat fw-400 fs-36 lh-1 ls-m-2 tp-text-common-black-2">
	                          <span class="d-inline-block mt-45 ls-4"><?php print wp_kses_post($settings['shape_text']); ?></span>
	                       </span>
	                    </div>
	                    <?php endif; ?>
	                    <?php if (!empty($settings['featured_image']['url'])): ?>
	                    <img class="pizza rounded-circle" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
	                    <?php endif; ?>
	                    <?php if (!empty($settings['shape_image_2']['url'])): ?>
	                    <img class="tometo p-absolute" data-parallax='{"y": 50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
	                    <?php endif; ?>
	                    <?php if (!empty($settings['shape_image_3']['url'])): ?>
	                    <img class="chili p-absolute d-none d-sm-block" data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_3']['url']); ?>" alt="">
	                    <?php endif; ?>
	                 </div>
	              </div>
	              <div class="col-lg-5">
	                <div class="swiper-container tp-testimonial-lwr-slide tp-testimonial-pizza-wrap p-relative mb-40" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                    <div class="swiper-wrapper tp-cursor-point-area">
	                    	<?php if (!empty($settings['tabs2'])) : ?>
		                    <?php 	
					            foreach ( $settings['tabs2'] as $item ) : 
						   	?>
	                        <div class="swiper-slide">
	                            <div class="tp-about-pizza-content-4 mb-30">
	                                <div class="tp-pizza-title-wrap">
	                                   <span class="mb-20 d-inline-block tp-text-theme-5 fw-600 fs-16 ls-2 tp-ff-roboto"><i class="fa-sharp fa-solid fa-minus"></i><?php print wp_kses_post($item['subtitle_2']); ?></span>
	                                   <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2 mb-15"><?php print wp_kses_post($item['title_2']); ?></h2>
	                                   <p class="tp-text-grey-3 mb-30 ls-2 lh-30 tp-ff-roboto fs-16"><?php print wp_kses_post($item['description_2']); ?></p>
	                                </div>
	                             </div>
	                        </div>
	                        <?php endforeach; ?>
	                 	 	<?php endif; ?>
	                    </div>
	                    <div class="tp-testimonial-lwr-navigation pt-25">
	                        <span class="tp-testimonial-lwr-prev mr-5">
	                           <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
	                              <path d="M13 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                              <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                           </svg>
	                        </span>
	                        <span class="tp-testimonial-lwr-next">
	                           <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
	                              <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                              <path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                           </svg>
	                        </span>
	                    </div>
	                </div>
	              </div>
	           </div>
	        </div>
	    </div>
	    <?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
			var slider = new Swiper('.tp-testimonial-lwr-slide', {
				slidesPerView: 1,
				speed: 700,
				spaceBetween: 30,
				loop: true,
				navigation: {
					nextEl: ".tp-testimonial-lwr-next",
					prevEl: ".tp-testimonial-lwr-prev",
				},
				autoplay: {
					delay: 4000,
				},
			});
		</script>
	  	<?php }  ?>
	    <?php endif; ?>
	<?php
	}

}