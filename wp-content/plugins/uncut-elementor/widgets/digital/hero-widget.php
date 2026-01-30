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
class BdevsHeroDigital extends \Elementor\Widget_Base {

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
		return 'bdevs-hero-digital';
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
		return __( 'Hero Digital', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Hero widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-ehp-hero';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Hero widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'digital-elementor' ];
	}

	public function get_keywords() {
		return [ 'hero' ];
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
	        'section_content',
	        [
	            'label' => esc_html__( 'Hero Content', 'bdevs-elementor' ),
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
               'style_3' => esc_html__( 'Style 3', 'bdevs-elementor' ),
            ],
            'default'   => 'style_1',
         ]
      );

	   $this->add_control(
	        'featured_image_1',
	        [
	            'label' => esc_html__( 'Featured Image 1', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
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
	            'label' => esc_html__( 'Featured Image 2', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
					'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
					'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	        ]
	    );

	   $this->add_control(
	        'featured_image_11',
	        [
	            'label' => esc_html__( 'Featured Image 1', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
					'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
					'condition' => [
	                 'chose_style' => ['style_3']
	            ],
	        ]
	   );

	   $this->add_control(
	        'featured_image_22',
	        [
	            'label' => esc_html__( 'Featured Image 2', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
					'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
					'condition' => [
	                 'chose_style' => ['style_3']
	            ],
	        ]
	   );

	   $this->add_control(
	        'featured_image_33',
	        [
	            'label' => esc_html__( 'Featured Image 3', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
					'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
					'condition' => [
	                 'chose_style' => ['style_3']
	            ],
	        ]
	   );

	   $this->add_control(
	        'shape_image_333',
	        [
	            'label' => esc_html__( 'Shape Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
					'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
					'condition' => [
	                 'chose_style' => ['style_3']
	            ],
	        ]
	   );

	    $this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
            ],
			]
		 );

		 $this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
            ],
			]
		 );

		 $this->add_control(
	        'subtitle',
	        [
	            'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_2']
	            ],
	        ]
	    );

	    $this->add_control(
	        'subtitle_3',
	        [
	            'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_3']
	            ],
	        ]
	    );

	    $this->add_control(
	        'title',
	        [
	            'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Title', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'title_shape_image',
	        [
	            'label' => esc_html__( 'Title Shape Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
					'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
					'condition' => [
	                 'chose_style' => ['style_3']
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
                 'chose_style' => ['style_2']
            ],
         ]
      );

	   $this->add_control(
           'btn_text',
           [
               'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Button', 'bdevs-elementor' ),
               'label_block' => true,
               'condition' => [
                    'chose_style' => ['style_2']
                ],
           ]
       );

       $this->add_control(
           'btn_link',
           [
               'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
               'condition' => [
                    'chose_style' => ['style_2']
                ],
           ]
       );

      $this->add_control(
           'btn_text_3',
           [
               'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Button', 'bdevs-elementor' ),
               'label_block' => true,
               'condition' => [
                    'chose_style' => ['style_3']
                ],
           ]
       );

       $this->add_control(
           'btn_link_3',
           [
               'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
               'condition' => [
                    'chose_style' => ['style_3']
                ],
           ]
       );

	    $this->add_control(
	        'count',
	        [
	            'label' => esc_html__( 'Count', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( '3.5k', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
                 'chose_style' => ['style_1']
            	],
	        ]
	    );

	    $this->add_control(
	        'text',
	        [
	            'label' => esc_html__( 'Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Text', 'bdevs-elementor' ),
	            'condition' => [
                 'chose_style' => ['style_1']
            	],
	        ]
	    );

	    $this->add_control(
			'client_image',
			[
				'label'   => esc_html__( 'Client Image', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
            	],
				]
		 );

		 $this->add_control(
			'shortcode',
			[
				'label'   => esc_html__( 'Contact Form', 'bdevs-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'default'		=> __('Contact Form', 'bdevs-elementor'),
				'description' => esc_html__( 'Add your contact form here', 'bdevs-elementor' ),
				'condition' => [
              'chose_style' => ['style_1']
         	],

			]
		 );

		$this->end_controls_section();

      $this->start_controls_section(
         'section_content_heading3',
         [
            'label' => esc_html__( 'Shape Images', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_2']
            ],
         ]  
      );

      $this->add_control(
			'shape_image_11',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_22',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_33',
			[
				'label'   => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_44',
			[
				'label'   => esc_html__( 'Shape Image 4', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_55',
			[
				'label'   => esc_html__( 'Shape Image 5', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
		<div class="tp-hero-area pt-150 pb-40 fix">
         <div class="container-fluid container-1825">
            <div class="row">
               <div class="col-lg-12">
                  <div class="tp-hero-digi-content" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <div class="tp-hero-digi-title-wrap mb-55 text-center">
                        <h2 class="tp-hero-digi-title fs-90 fs-xl-70 fs-md-50 fs-sm-40"><?php echo wp_kses_post($settings['title']); ?></h2>
                     </div>
                     <?php if (!empty($settings['shortcode'])): ?>
                     <div class="tp-hero-digi-form">
                        <?php print do_shortcode(html_entity_decode( $settings['shortcode'] )); ?>
                     </div>
                     <?php endif; ?>
                  </div>
                  <div class="tp-hero-digi-thumb-wrap d-flex align-items-end justify-content-between gap-3" data-anime='{"el": "childs", "translateY": [30, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['shape_image_1']['url'])): ?>
                     <div class="tp-hero-digi-thumb mb-30 thumb-1">
                        <img class="w-100 tp-round-35" src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
                     </div>
                  	<?php endif; ?>
                  	<?php if (!empty($settings['client_image']['url']) || !empty($settings['count']) || !empty($settings['text'])): ?>
                     <div class="tp-hero-digi-thumb thumb-2 mb-30">
                        <div class="tp-hero-digi-clients tp-round-35">
                        	<?php if (!empty($settings['count'])): ?>
                           <h2 class="tp-ff-heading fs-60 fs-xl-50 mb-0"><?php echo wp_kses_post($settings['count']); ?></h2>
                           <?php endif; ?>
                           <?php if (!empty($settings['text'])): ?>
                           <p class="tp-hero-digi-clients-content tp-text-grey-2 fw-500 lh-24 mb-25"><?php echo wp_kses_post($settings['text']); ?></p>
                           <?php endif; ?>
                           <span class="d-block mb-15">
                              <svg width="26" height="69" viewBox="0 0 26 69" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M12.6239 0.0640251L12.6239 68.3188" stroke="#19191A" stroke-width="1.5" stroke-miterlimit="10" />
                                 <path d="M25.5913 56.0205C18.5186 56.0205 12.7956 61.5263 12.7956 68.3305" stroke="#19191A" stroke-width="1.5" stroke-miterlimit="10" />
                                 <path d="M12.7957 68.3305C12.7957 61.5263 7.07261 56.0205 -5.06759e-05 56.0205" stroke="#19191A" stroke-width="1.5" stroke-miterlimit="10" />
                              </svg>
                           </span>
                           <?php if (!empty($settings['client_image']['url'])): ?>
                           <img class="d-block" src="<?php echo esc_url($settings['client_image']['url']); ?>" alt="">
                           <?php endif; ?>
                        </div>
                     </div>
                     <?php endif; ?>
                     <?php if (!empty($settings['featured_image_1']['url'])): ?>
                     <div class="tp-hero-digi-thumb thumb-3 mb-30">
                        <img class="w-100 tp-round-35" src="<?php echo esc_url($settings['featured_image_1']['url']); ?>" alt="">
                     </div>
                     <?php endif; ?>
                     <?php if (!empty($settings['shape_image_2']['url'])): ?>
                     <div class="tp-hero-digi-thumb thumb-2 mb-30">
                        <img class="w-100 tp-round-35" src="<?php echo esc_url($settings['shape_image_2']['url']); ?>" alt="">
                     </div>
                     <?php endif; ?>
                     <?php if (!empty($settings['featured_image_2']['url'])): ?>
                     <div class="tp-hero-digi-thumb mb-30 thumb-1">
                        <img class="w-100 tp-round-35" src="<?php echo esc_url($settings['featured_image_2']['url']); ?>" alt="">
                     </div>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-hero-area tp-hero-digi-bg scene tp-hero-digi-space p-relative fix">
      	<?php if (!empty($settings['shape_image_11']['url'])): ?>
         <div class="tp-hero-digi-top-shape d-none d-lg-block">
            <img class="layer" data-depth="0.2" src="<?php echo esc_url($settings['shape_image_11']['url']); ?>" alt="">
         </div>
         <?php endif; ?>
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-6">
                  <div class="tp-hero-digi-content-2 mb-30" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-digi-section-subtitle mb-20 fw-600 tp-text-common-black"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="lh-1 fs-60 fs-lg-43 fs-xs-40 mb-25"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['description'])) : ?>
                     <p class="lh-26 ls-1 mb-35"><?php print wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                     <?php if (!empty($settings['btn_text'])) : ?>
                     <div class="tp-hero-btn">
                        <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-lg tp-round-10 fs-16 tp-bg-theme-primary tp-text-common-black fw-600 d-inline-block tp-btn-switch-animation">
                           <span class="d-flex align-items-center justify-content-center">
                              <span class="btn-text"><?php print wp_kses_post($settings['btn_text']); ?></span>
                              <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                              <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                          </span> 
                        </a>
                     </div>
                     <?php endif; ?>
                  </div> 
               </div>
               <div class="col-lg-6">
                  <div class="tp-hero-digi-shape-wrap mb-30 layer p-inherit" data-depth="0.3">
                     <div class="row gx-20">
                     	<?php if (!empty($settings['shape_image_22']['url'])): ?>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="tp-hero-digi-shape">
                              <img class="w-100" src="<?php echo esc_url($settings['shape_image_22']['url']); ?>" alt="">
                           </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['shape_image_33']['url'])): ?>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="tp-hero-digi-shape-2">
                              <img src="<?php echo esc_url($settings['shape_image_33']['url']); ?>" alt="">
                           </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="col-lg-12 col-md-12">
                           <div class="tp-hero-digi-shape-3 float-end">
                           	<?php if (!empty($settings['shape_image_44']['url'])): ?>
                              <img src="<?php echo esc_url($settings['shape_image_44']['url']); ?>" alt="">
                              <?php endif; ?>
                              <?php if (!empty($settings['shape_image_55']['url'])): ?>
                              <img class="shape-2" src="<?php echo esc_url($settings['shape_image_55']['url']); ?>" alt="">
                              <?php endif; ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   	<?php elseif( $chose_style == 'style_3' ): ?>
   	<div class="tp-hero-area tp-hero-digi-bg-2 scene tp-hero-digi-space-2 p-relative fix">
   		<?php if (!empty($settings['shape_image_333']['url'])): ?>
         <div class="tp-hero-digi-top-shape d-none d-lg-block">
            <img class="layer" data-depth="0.2" src="<?php echo esc_url($settings['shape_image_333']['url']); ?>" alt="">
         </div>
         <?php endif; ?>
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-12">
                  <div class="tp-hero-digi-content-2 text-center pb-120" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle_3'])) : ?>
                     <div class="d-block">
                        <span class="tp-digi-section-subtitle mb-20 fw-600 tp-text-common-black"><?php print wp_kses_post($settings['subtitle_3']); ?></span>
                     </div>
                     <?php endif; ?>
                     <h2 class="lh-1 fs-60 fs-lg-43 fs-xs-40 mb-40 p-relative d-inline-block"><?php print wp_kses_post($settings['title']); ?>
                     	<?php if (!empty($settings['title_shape_image']['url'])) : ?>
                        <img class="tp-hero-digi-shape-4 d-none d-md-block" src="<?php echo esc_url($settings['title_shape_image']['url']); ?>" alt="">
                        <?php endif; ?>
                     </h2>
                     <?php if (!empty($settings['btn_text_3'])) : ?>
                     <div class="tp-hero-btn">
                        <a href="<?php print wp_kses_post($settings['btn_link_3']); ?>" class="tp-btn-lg tp-round-10 fs-16 tp-bg-theme-primary tp-text-common-black fw-600 d-inline-block tp-btn-switch-animation">
                           <span class="d-flex align-items-center justify-content-center">
                              <span class="btn-text"><?php print wp_kses_post($settings['btn_text_3']); ?></span>
                              <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                              <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                          </span> 
                        </a>
                     </div>
                     <?php endif; ?>
                  </div>
                  <div class="tp-hero-digi-bottom">
                     <div class="row align-content-end">
                     	<?php if (!empty($settings['featured_image_11']['url'])): ?>
                        <div class="col-lg-3 col-md-5 col-sm-5 align-content-end">
                           <div class="tp-hero-digi-thumb service-1" data-parallax='{"y": -40, "smoothness": 20}'>
                              <img class="w-100" src="<?php echo esc_url($settings['featured_image_11']['url']); ?>" alt="service">
                           </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['featured_image_22']['url'])): ?>
                        <div class="col-lg-6 col-md-7 col-sm-7">
                           <div class="tp-hero-digi-thumb service-2" data-parallax='{"y": 40, "smoothness": 20}'>
                              <img class="w-100" src="<?php echo esc_url($settings['featured_image_22']['url']); ?>" alt="service">
                           </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['featured_image_33']['url'])): ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 align-content-end" data-parallax='{"y": -40, "smoothness": 20}'>
                           <div class="tp-hero-digi-thumb service-3">
                              <img class="w-100" src="<?php echo esc_url($settings['featured_image_33']['url']); ?>" alt="service">
                           </div>
                        </div>
                        <?php endif; ?>
                     </div> 
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php endif; ?>
	    <?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
			$("[data-background").each(function () {
				$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
			});
		</script>
	  	<?php }  ?>
	<?php
	}

}