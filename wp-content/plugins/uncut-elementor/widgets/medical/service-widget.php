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
class BdevsServiceMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-service-medical';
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
		return __( 'Service Medical', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Service Medical widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-site-identity';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Service Medical widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'medical-elementor' ];
	}

	public function get_keywords() {
		return [ 'service' ];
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
				'label' => esc_html__( 'Service', 'bdevs-elementor' ),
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
	        'shape_image',
	        [
	            'label' => esc_html__( 'Shape Image', 'bdevs-elementor' ),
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
                    'chose_style' => ['style_1']
                ],
	        ]
	    );

		$this->add_control(
	        'title',
	        [
	            'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Title', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'bottom_text',
	        [
	            'label' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
                    'chose_style' => ['style_2']
                ],
	        ]
	    );

		$this->add_control(
			'text_link',
			[
				'label'       => __( 'Text Link', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Text', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
	        'link_text',
	        [
	            'label' => esc_html__( 'Text Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	        ]
	    );

	    $this->end_controls_section();

	    $this->start_controls_section(
	         'section_content_layout3',
	         [
	            'label' => esc_html__( 'Service Items', 'bdevs-elementor' ),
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
						'name'        => 'chose_style',
						'label'       => esc_html__( 'Select Column', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( '4 Columns', 'bdevs-elementor' ),
								'2'  => esc_html__( '3 Columns', 'bdevs-elementor' ),
							],
							'default'   => '2',
						'label_block' => true,
					],
					[
						'name'    => 'tab_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
	                [
	                    'name' => 'title',
	                    'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXT,
	                    'default' => 'Title',
	                    'label_block' => true,
	                ],
	                [
	                    'name' => 'description',
	                    'label' => esc_html__( 'Description', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'default' => 'Write your short description here.',
	                    'label_block' => true,
	                ],
	                [
	                    'name' => 'btn_text',
	                    'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXT,
	                    'default' => 'Button',
	                    'label_block' => true,
	                ],
	                [
	                    'name' => 'link_title',
	                    'label' => esc_html__( 'Link', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'placeholder' => 'https://your-link.com',
	                ],
                ],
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
						'name'        => 'chose_style22',
						'label'       => esc_html__( 'Select Column', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( '4 Columns', 'bdevs-elementor' ),
								'2'  => esc_html__( '3 Columns', 'bdevs-elementor' ),
							],
							'default'   => '2',
						'label_block' => true,
					],
					[
						'name'        => 'chose_style2',
						'label'       => esc_html__( 'Select Type', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( 'Featured Image', 'bdevs-elementor' ),
								'2'  => esc_html__( 'No Featured Image', 'bdevs-elementor' ),
							],
							'default'   => '1',
						'label_block' => true,
					],
					[
						'name'    => 'featured_image',
						'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
						'condition' => [
		                    'chose_style2' => ['1']
		                ],
					],
					[
						'name'    => 'icon_image',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
	                [
	                    'name' => 'title2',
	                    'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXT,
	                    'default' => 'Title',
	                    'label_block' => true,
	                ],
	                [
	                    'name' => 'description2',
	                    'label' => esc_html__( 'Description', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'default' => 'Write your short description here.',
	                    'label_block' => true,
	                ],
	                [
	                    'name' => 'btn_text2',
	                    'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXT,
	                    'default' => 'Button',
	                    'label_block' => true,
	                    'condition' => [
		                    'chose_style2' => ['2']
		                ],
	                ],
	                [
	                    'name' => 'link_title2',
	                    'label' => esc_html__( 'Link', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'placeholder' => 'https://your-link.com',
	                ],
                ],
                'title_field' => '{{{ title2 }}}',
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
		<div class="tp-work-area tp-bg-grey-10 pt-135 pb-120 z-index-1 p-relative">
			 <?php if (!empty($settings['shape_image']['url'])) : ?>
	         <img class="tp-work-med-shape p-absolute z-index-m-1" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
	         <?php endif; ?>
	         <div class="container container-1230">
	         	<?php if (!empty($settings['text_link']) || !empty($settings['subtitle']) || !empty($settings['title'])) : ?>
	            <div class="row gx-24 align-items-end mb-30" data-anime='{ "el": "childs", "rotateZ": [5, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	               <div class="col-lg-8">
	                  <div class="tp-work-title-wrap mb-25">
	                     <span class="tp-ff-poppins fw-600 tp-text-theme-1 d-inline-block mb-15 lh-1"><?php print esc_html($settings['subtitle']); ?></span>
	                     <h2 class="tp-ff-poppins tp-text-common-black-4 fs-50 fw-600 ls-m-2 lh-110-per"><?php print esc_html($settings['title']); ?></h2>
	                  </div>
	               </div>
	               <?php if (!empty($settings['text_link'])) : ?>
	               <div class="col-lg-4">
	                  <div class="tp-work-med-btn-wrap text-end mb-30">
	                     <a class="tp-work-med-btn fs-16 fw-500  ls-m-2 lh-26 tp-text-theme-1" href="<?php print wp_kses_post($settings['link_text']); ?>"><?php print esc_html($settings['text_link']); ?></a>
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	            <?php endif; ?>
	            <div class="row gx-0 tp-work-lwr-border" data-anime='{ "el": "childs", "translateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	               <?php
                       foreach ( $settings['tabs'] as $item ) : 
                   ?>
                   <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
	               <div class="col-lg-3 col-md-6">
	               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	               <div class="col-lg-4 col-md-6">
	               <?php endif; ?>
	                  <div class="tp-work-lwr-item tp-team-med-item tp-img-hover text-center mb-30">
	                  	 <?php if (!empty($item['tab_image']['url'])) : ?>
	                     <div class="fix lwr-shadow tp-round-6 mb-35  p-relative">
	                        <img class="w-100 tp-round-6 tp-img-hover-inner-up" src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="work">
	                        <span class="tp-team-med-overly"></span>
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-work-lwr-conent">
	                        <h4 class="tp-ff-poppins ls-m-2 fw-500 fs-26 tp-text-common-black-4"><a class="underline-lwr" href="<?php print wp_kses_post($item['link_title']); ?>"><?php print wp_kses_post($item['title']); ?></a></h4>
	                        <?php if (!empty($item['description'])) : ?>
	                        <p class="tp-text-grey-9 tp-ff-roboto mb-25"><?php print wp_kses_post($item['description']); ?></p>
	                        <?php endif; ?>
	                        <?php if (!empty($item['btn_text'])) : ?>
	                        <a href="<?php print wp_kses_post($item['link_title']); ?>" class="tp-btn-switch-animation ml-5 d-inline-block fw-500 tp-text-common-black-4 hover-text-black tp-ff-poppins ls-m-2 ">
	                           <span class="d-flex align-items-center justify-content-center">
	                              <span class="btn-text"> <?php print wp_kses_post($item['btn_text']); ?></span>
	                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                           </span> 
	                        </a>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	               <?php endforeach; ?>
	            </div>
	        </div>
	    </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-service-area pb-130">
	         <div class="container-1310 container">
	            <div class="row gx-24">
	               <div class="col-12">
	               	  <?php if (!empty($settings['title'])): ?>
	                  <div class="text-center mb-50" data-anime='{"el": "childs", "translateX": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 100, "easing": "easeOutQuad" }'>
	                     <h2 class="tp-ff-poppins tp-text-common-black-4 fs-50 fs-xl-42 fs-xs-35 fw-600 ls-m-2 lh-110-per"><?php print esc_html($settings['title']); ?></h2>
	                  </div>
	                  <?php endif; ?>
	                  <div class="tp-service-med-item-wrap tp-bg-common-white tp-round-10 fix mb-55">
	                     <div class="row gx-0" data-anime='{"el": "childs", "translateX": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 100, "easing": "easeOutQuad" }'>
	                     	<?php
		                       foreach ( $settings['tabs2'] as $item ) : 
		                    ?>
		                    <?php if( wp_kses_post($item['chose_style2']) == '1'): ?>
		                    <?php if( wp_kses_post($item['chose_style22']) == '1'): ?>
			               	<div class="col-lg-3 col-md-6 col-sm-6">
			               	<?php elseif( wp_kses_post($item['chose_style22']) == '2'): ?>
			               	<div class="col-lg-4 col-md-6 col-sm-6">
			               	<?php endif; ?>
	                           <div class="tp-service-med-item tp-img-hover">
	                           	  <?php if (!empty($item['featured_image']['url'])): ?>
	                              <div class="tp-service-med-thumb tp-round-10 fix ">
	                                 <img class="w-100 tp-round-10 tp-img-hover-inner-up" src="<?php echo wp_kses_post($item['featured_image']['url']); ?>" alt="service">
	                              </div>
	                              <?php endif; ?>
	                              <div class="tp-service-med-content space text-center">
	                              	 <?php if (!empty($item['icon_image']['url'])): ?>
	                                 <span class="icon mb-20 tp-bg-common-white rounded-circle text-center d-inline-block">
	                                    <img src="<?php echo wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                                 </span>
	                                 <?php endif; ?>
	                                 <h4 class="tp-ff-poppins fw-500 fs-26 ls-m-2 tp-text-common-black-4"><a class="underline-black" href="<?php print wp_kses_post($item['link_title2']); ?>"><?php print wp_kses_post($item['title2']); ?></a></h4>
	                                 <p class="tp-ff-roboto tp-text-grey-9"><?php print wp_kses_post($item['description2']); ?></p>
	                              </div>
	                           </div>
	                        </div>
	                        <?php elseif( wp_kses_post($item['chose_style2']) == '2'): ?>
	                        <?php if( wp_kses_post($item['chose_style22']) == '1'): ?>
			               	<div class="col-lg-3 col-md-6 col-sm-6">
			               	<?php elseif( wp_kses_post($item['chose_style22']) == '2'): ?>
			               	<div class="col-lg-4 col-md-6 col-sm-6">
			               	<?php endif; ?>
	                           <div class="tp-service-med-item">
	                              <div class="tp-service-med-content pt-25 text-center">
	                              	 <?php if (!empty($item['icon_image']['url'])): ?>
	                                 <span class="icon mb-20 tp-bg-theme-1 rounded-circle text-center d-inline-block">
	                                    <img src="<?php echo wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                                 </span>
	                                 <?php endif; ?>
	                                 <h4 class="tp-ff-poppins fw-500 fs-26 ls-m-2 tp-text-common-black-4"><a class="underline-black" href="<?php print wp_kses_post($item['link_title2']); ?>"><?php print wp_kses_post($item['title2']); ?></a></h4>
	                                 <p class="tp-ff-roboto tp-text-grey-9 mb-20"><?php print wp_kses_post($item['description2']); ?></p>
	                                 <?php if (!empty($item['btn_text2'])): ?>
	                                 <a href="<?php print wp_kses_post($item['link_title2']); ?>" class="tp-btn-switch-animation d-inline-block fw-500 tp-text-theme-1">
	                                    <span class="d-flex align-items-center justify-content-center">
	                                       <span class="btn-text"> <?php print wp_kses_post($item['btn_text2']); ?></span>
	                                       <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                                       <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                                    </span> 
	                                 </a>
	                                 <?php endif; ?>
	                              </div>
	                           </div>
	                        </div>
	                    	<?php endif; ?>
	                        <?php endforeach; ?>
	                     </div>
	                  </div>
	               </div>
	               <?php if (!empty($settings['title']) || !empty($settings['text_link'])): ?>
	               <div class="col-12">
	                  <div class="text-center">
	                     <p class="tp-ff-poppins fw-500 ls-m-1 tp-text-grey-9 lh-26 mb-0"><?php echo wp_kses_post($settings['bottom_text']); ?> <a class="tp-text-theme-1 underline-black hover-text-black" href="<?php echo wp_kses_post($settings['link_text']); ?>"><?php echo wp_kses_post($settings['text_link']); ?></a></p>
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	         </div>
	      </div>
	    <?php endif; ?>
	<?php
	}

}