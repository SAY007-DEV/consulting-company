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
class BdevsAboutCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-about-corporate';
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
		return __( 'About Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
	}

	public function get_keywords() {
		return [ 'about' ];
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
				'label' => esc_html__( 'About', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1' => esc_html__( 'Home Page', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'About Pages', 'bdevs-elementor' ),
					'style_3' => esc_html__( 'Service Pages', 'bdevs-elementor' ),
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
			]
		);

		$this->add_control(
			'featured_image_2',
			[
				'label'   => esc_html__( 'Featured Image 2', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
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
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_1']
                ],
			]
		);

		$this->add_control(
			'shape_image',
			[
				'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_3']
                ],
			]
		);

		$this->add_control(
			'box_text',
			[
				'label'       => __( 'Box Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('More traffic', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                 'chose_style' => ['style_3']
            ],
			]
		);

		$this->add_control(
			'count',
			[
				'label'       => __( 'Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('72', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                 'chose_style' => ['style_3']
            ],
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

		$this->add_control(
			'description',
			[
				'label'       => __( 'Description', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Write your short description here.', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
	        'btn1_text',
	        [
	            'label' => esc_html__( 'Button 1 Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button 1', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
                    'chose_style' => ['style_1']
                ],
	        ]
	    );

	    $this->add_control(
	        'btn1_link',
	        [
	            'label' => esc_html__( 'Button 1 Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	            'condition' => [
                    'chose_style' => ['style_1']
                ],
	        ]
	    );

	    $this->add_control(
	        'btn2_text',
	        [
	            'label' => esc_html__( 'Button 2 Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button 2', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
                    'chose_style' => ['style_1']
                ],
	        ]
	    );

	    $this->add_control(
	        'btn2_link',
	        [
	            'label' => esc_html__( 'Button 2 Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	            'condition' => [
                    'chose_style' => ['style_1']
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

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading2',
			[
				'label' => esc_html__( 'About List', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'about_list',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'title',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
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
		<div class="tp-about-area pt-140 pb-110">
	         <div class="container-1230 container">
	            <div class="row">
	               <div class="col-lg-6">
	                  <div class="tp-about-cpr-thumb-wrap mb-30">
	                     <div class="tp-about-cpr-thumb p-relative mr-200">
	                     	<?php if (!empty($settings['featured_image_1']['url'])): ?>
	                        <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="thumb">
	                        <?php endif; ?>
	                        <?php if (!empty($settings['shape_image_1']['url']) || !empty($settings['shape_image_2']['url'])): ?>
	                        <div class="tp-about-cpr-round" data-parallax='{"y": -50, "smoothness": 30}' >
	                           <div class="tp-about-cpr-round-text tp-bg-common-white p-relative d-inline-block rounded-circle">
	                           	  <?php if (!empty($settings['shape_image_1']['url'])): ?>
	                              <img class="rotate-infinite-2" src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
	                              <?php endif; ?>
	                              <?php if (!empty($settings['shape_image_2']['url'])): ?>
	                              <span class="tp-funfact-digi-round-icon rounded-circle rotate-infinite">
	                                 <img src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
	                              </span>
	                              <?php endif; ?>
	                           </div>
	                        </div>
	                        <?php endif; ?>
	                     </div>
	                     <?php if (!empty($settings['featured_image_2']['url'])): ?>
	                     <div class="tp-about-cpr-thumb-2 p-relative z-index-1 ml-200 mr-80">
	                        <img class="w-100 tp-round-10" data-parallax='{"y": -50, "smoothness": 30}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="thumb">
	                     </div>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-lg-6">
	                  <div class="tp-about-cpr-content mb-15" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])) : ?>
	                     <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print esc_html($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-jakarta fs-58 fs-lg-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-black-3 mb-25"><?php print esc_html($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['description'])) : ?>
	                     <p class="tp-text-grey-3 mb-30 lh-32 tp-ff-jakarta fs-17"><?php print esc_html($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['about_list'])) : ?>
	                     <div class="tp-about-cpr-feature-list mb-55">
	                        <ul>
	                        	<?php foreach ($settings['about_list'] as $item) : ?>
	                           <li>
	                              <span>
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.54528 1.27356L3.92028 7.04896L1.36346 4.42378" stroke="#AA3FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                              <?php echo wp_kses_post($item['title']); ?>
	                           </li>
	                       	   <?php endforeach; ?>
	                        </ul>
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-about-cpr-btn">
	                     	<?php if (!empty($settings['btn1_text'])) : ?>
	                        <a href="<?php print wp_kses_post($settings['btn1_link']); ?>" class="tp-btn-lg mb-15 tp-btn-gradient tp-btn-switch-animation mr-15 tp-round-10 fs-18 tp-text-common-white hover-text-white fw-700 d-inline-block text-center tp-ff-jakarta">
	                           <span class="d-flex align-items-center justify-content-center">
	                              <span class="btn-text"><?php print esc_html($settings['btn1_text']); ?></span>
	                              <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
	                              <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
	                          </span> 
	                        </a>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['btn2_text'])) : ?>
	                        <a href="<?php print wp_kses_post($settings['btn2_link']); ?>" class="tp-btn-lg mb-15 tp-btn-cpr-border-2 d-inline-block tp-round-10 fs-18 tp-text-common-pisces fw-600 text-center tp-ff-jakarta">
	                           <?php print esc_html($settings['btn2_text']); ?>
	                        </a>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	            </div>
	         </div>
	      </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-about-area pb-110">
         <div class="container-1230 container">
            <div class="row align-items-center">
               <div class="col-lg-6">
                  <div class="tp-about-cpr-2-thumb p-relative mb-30 mr-80 pl-75">
                  	 <?php if (!empty($settings['featured_image_1']['url'])): ?>
                     <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="thumb">
                     <?php endif; ?>
                     <?php if (!empty($settings['featured_image_2']['url'])): ?>
                     <img class="tp-about-cpr-shape-2 tp-round-10 tp-bg-common-white p-absolute" data-parallax='{"y": -100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="shape">
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-about-cpr-content mb-30" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	 <?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-jakarta fs-58 fs-xl-50 fs-lg-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-black-3 mb-25"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['description'])) : ?>
                     <p class="tp-text-grey-3 mb-30 lh-32 tp-ff-jakarta fs-17"><?php print wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                     <?php if (!empty($settings['about_list'])) : ?>
                     <div class="tp-about-cpr-feature-list mb-55">
                        <ul>
                        	<?php foreach ($settings['about_list'] as $item) : ?>
                           <li>
                              <span>
                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.54528 1.27356L3.92028 7.04896L1.36346 4.42378" stroke="#AA3FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                 </svg>
                              </span>
                              <?php echo wp_kses_post($item['title']); ?>
                           </li>
                       	   <?php endforeach; ?>
                        </ul>
                     </div>
                     <?php endif; ?>
                     <?php if (!empty($settings['btn_text'])) : ?>
                     <div class="tp-about-cpr-btn">
                        <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-lg mb-15 tp-btn-gradient tp-btn-switch-animation tp-round-10 fs-18 tp-text-common-white hover-text-white fw-700 d-inline-block text-center tp-ff-jakarta">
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
            </div>
         </div>
      	</div>
      	<?php elseif( $chose_style == 'style_3' ): ?>
      	<div class="tp-service-area pt-140 pb-110">
         <div class="container-1230 container">
            <div class="row align-items-center">
               <div class="col-lg-6">
                  <div class="tp-service-cpr-2-thumb p-relative mb-30 mr-80">
                  	<?php if (!empty($settings['featured_image_1']['url'])): ?>
                     <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="thumb">
                     <?php endif; ?>
                     <?php if (!empty($settings['featured_image_2']['url'])): ?>
                     <img class="tp-service-cpr-2-circale" data-parallax='{"y": 100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
                     <?php endif; ?>
                     <?php if (!empty($settings['count']) || !empty($settings['box_text'])) : ?>
                     <div class="tp-service-cpr-2-count counter-style-01 tp-bg-common-white tp-round-10 text-center" data-parallax='{"y": -100, "smoothness": 20}'>
                     	<?php if (!empty($settings['shape_image']['url'])): ?>
                        <span class="tp-service-cpr-2-count-icon mb-10">
                           <img src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>">
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($settings['count'])) : ?>
                        <div class="d-block">
                           <span class="fw-700 vertical-counter lh-110-per tp-text-common-black-3 ls-m-6 d-inline-flex fs-48 tp-ff-jakarta mb-0" data-text="%" data-to="<?php print wp_kses_post($settings['count']); ?>"></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['box_text'])) : ?>
                        <p class="tp-ff-jakarta fw-500 fs-17 tp-text-grey-3"><?php print wp_kses_post($settings['box_text']); ?></p>
                        <?php endif; ?>
                     </div>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-service-cpr-2-content mb-30" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	 <?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-jakarta fs-58 fs-xl-50 fs-lg-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-black-3 mb-25"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['description'])) : ?>
                     <p class="tp-text-grey-3 mb-35 lh-32 tp-ff-jakarta fs-17"><?php print wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                     <div class="tp-service-cpr-list">
                        <ul>
                        	<?php foreach ($settings['about_list'] as $item) : ?>
                           <li>
                              <span>
                                 <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.4303 12.9975H2.40034C0.580337 12.9975 -0.579665 11.0475 0.300335 9.44752L2.63034 5.2075L4.81034 1.2375C5.72034 -0.4125 8.10033 -0.4125 9.01033 1.2375L11.2003 5.2075L12.2503 7.11751L13.5303 9.44752C14.4103 11.0475 13.2503 12.9975 11.4303 12.9975Z" fill="#242E45" />
                                    <path opacity="0.2" d="M20.0005 13.4976C20.0005 17.0876 17.0905 19.9976 13.5005 19.9976C9.91049 19.9976 7.00049 17.0876 7.00049 13.4976C7.00049 13.3276 7.01049 13.1676 7.02049 12.9976H11.4305C13.2505 12.9976 14.4105 11.0476 13.5305 9.44757L12.2505 7.11755C12.6505 7.03755 13.0705 6.99756 13.5005 6.99756C17.0905 6.99756 20.0005 9.90756 20.0005 13.4976Z" fill="#242E45" />
                                 </svg>
                              </span>
                              <?php echo wp_kses_post($item['title']); ?>
                           </li>
                       	   <?php endforeach; ?>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
	   	<?php endif; ?>
	<?php
	}

}