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
class BdevsWhyChooseMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-whychoose-medical';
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
		return __( 'Why Choose Medical', 'bdevs-elementor' );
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
		return [ 'medical-elementor' ];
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
					'style_1' => esc_html__( 'Home Page', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'About Page', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
			'featured_image',
			[
				'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
                    'chose_style' => ['style_1']
                ],
			]
		);

		$this->add_control(
			'video_image',
			[
				'label'   => esc_html__( 'Video Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_1']
                ],
			]
		);

		$this->add_control(
			'video',
			[
				'label'       => __( 'Link Video', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('https://video-link.com', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_1']
                ],
			]
		);

		$this->add_control(
			'video_text',
			[
				'label'       => __( 'Video Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Video Text', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_1']
                ],
			]
		);

		$this->add_control(
			'box_icon_image',
			[
				'label'   => esc_html__( 'Box Icon Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_2']
                ],
			]
		);

		$this->add_control(
			'box_text',
			[
				'label'       => __( 'Box Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Box Text', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_2']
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
	        'btn_text',
	        [
	            'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	     $this->add_control(
	        'btn_image',
	        [
	            'label' => esc_html__( 'Button Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'btn_link',
	        [
	            'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	        ]
	    );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading2',
			[
				'label' => esc_html__( 'Check List', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'check_list',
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
		<div class="tp-chose-area pt-135 pb-70 p-relative">
			 <?php if (!empty($settings['shape_image']['url'])): ?>
	         <img class="tp-chose-med-shape p-absolute z-index-10 updown" src="<?php echo esc_url($settings['shape_image']['url']); ?>" alt="">
	         <?php endif; ?>
	         <div class="container-1230 container">
	            <div class="row gx-24">
	               <div class="col-lg-6">
	                  <div class="tp-chose-med-thumb tp-round-10 p-relative ml-80 mr-20 mb-30">
	                  	 <?php if (!empty($settings['featured_image']['url'])): ?>
	                     <img class="w-100 tp-round-10 thumb" src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="thumb">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['video'])) : ?>
	                     <div class="tp-expert-video tp-round-10 tp-bg-common-white text-center lh-125-per" data-parallax='{"y": 150, "smoothness": 20}'>
	                        <div class="p-relative d-inline-block mb-20">
	                           <?php if (!empty($settings['video_image']['url'])): ?>
	                           <img class="w-100 tp-round-10" src="<?php echo esc_url($settings['video_image']['url']); ?>" alt="thumb">
	                           <?php endif; ?>
	                           <a class="tp-btn-video tp-expert-play-video popup-video d-inline-block text-center mr-15"
	                              href="<?php echo wp_kses_post($settings['video']); ?>">
	                              <span class="tp-text-theme-1 fs-12"><i class="fa-sharp fa-solid fa-play"></i></span>
	                           </a>
	                        </div>
	                        <?php if (!empty($settings['video_text'])) : ?>
	                        <h3 class="tp-text-common-black-4 tp-ff-roboto lh-20 fs-16 pb-15 fw-400"><?php echo wp_kses_post($settings['video_text']); ?></h3>
	                        <?php endif; ?>
	                     </div>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-lg-6">
	                  <div class="tp-chose-med-content mb-15 mr-55 ml-55" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])) : ?>
	                     <span class="tp-ff-poppins fw-600 tp-text-theme-1 d-inline-block mb-15 lh-1"><?php echo esc_html($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-poppins tp-text-common-black-4 fs-50 fs-lg-45 fs-xs-35 fw-600 ls-m-2 lh-110-per mb-20"><?php echo esc_html($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['description'])) : ?>
	                     <p class="tp-text-grey-9 tp-ff-roboto ls-0 lh-30 mb-30"><?php echo esc_html($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['check_list'])) : ?>
	                     <div class="tp-about-cpr-feature-list mb-50">
	                        <ul>
	                        	<?php foreach ($settings['check_list'] as $item) : ?>
	                           <li>
	                              <span>
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.54528 1.27356L3.92028 7.04896L1.36346 4.42378" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                              <?php echo esc_html($item['title']); ?>
	                           </li>
	                           <?php endforeach; ?>
	                        </ul>
	                     </div>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['btn_text'])) : ?>
	                     <div class="tp-chose-med-btn-wrap">
	                        <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text btn-lg mr-20 bg-hover-black p-relative tp-round-100 d-inline-block hover-text-white tp-bg-theme-1 tp-text-common-white fw-500 tp-ff-poppins lh-26 ls-m-2">
	                           <span>
	                              <span class="mr-5">
	                              	 <?php if (!empty($settings['btn_image']['url'])): ?>
							         <img src="<?php echo esc_url($settings['btn_image']['url']); ?>" alt="">
								     <?php endif; ?>
	                              </span>
	                              <span class="btn-double-text" data-text="<?php echo esc_attr($settings['btn_text']); ?>"><?php echo esc_html($settings['btn_text']); ?></span>
	                           </span>
	                        </a>
	                     </div>
	                     <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	         </div>
	      </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-about-area pb-120 p-relative">
         	<div class="container-1430 container">
	            <div class="tp-about-med-2-inner tp-bg-common-white">
	               <div class="row gx-24">
	                  <div class="col-lg-6">
	                     <div class="tp-about-med-2-thumb p-relative h-100">
	                     	<?php if (!empty($settings['featured_image']['url'])): ?>
		                    <img class="w-100 thumb" src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="thumb">
		                    <?php endif; ?>
		                    <?php if (!empty($settings['box_text'])) : ?>
	                        <div class="tp-about-med-2-shape p-absolute d-flex align-items-center tp-bg-common-white tp-round-10 updown">
	                           <span class="tp-bg-grey-10 text-center d-inline-block rounded-circle mr-10">
	                              	<?php if (!empty($settings['box_icon_image']['url'])): ?>
				                    <img src="<?php echo esc_url($settings['box_icon_image']['url']); ?>" alt="thumb">
				                    <?php endif; ?>
	                           </span>
	                           <h3 class="tp-ff-poppins fw-500 fs-16 ls-m-2 tp-text-common-black-4 mb-0 lh-18"><?php echo esc_html($settings['box_text']); ?></h3>
	                        </div>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	                  <div class="col-lg-6 d-flex align-items-center">
	                     <div class="tp-about-med-2-content" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     	<?php if (!empty($settings['subtitle'])) : ?>
	                        <span class="tp-ff-poppins fw-600 tp-text-theme-1 d-inline-block mb-15 lh-1"><?php echo esc_html($settings['subtitle']); ?></span>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['title'])) : ?>
	                        <h2 class="tp-ff-poppins tp-text-common-black-4 fs-50 fs-xl-42 fs-xs-35 fw-600 ls-m-2 lh-110-per mb-20"><?php echo esc_html($settings['title']); ?></h2>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['description'])) : ?>
	                        <p class="tp-text-grey-9 tp-ff-roboto ls-0 lh-30 mb-30"><?php echo esc_html($settings['description']); ?></p>
	                        <?php endif; ?>
	                        <div class="tp-about-cpr-feature-list mb-50">
	                           <ul>
	                           	    <?php foreach ($settings['check_list'] as $item) : ?>
		                           <li>
		                              <span>
	                                    <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                       <path d="M9.54528 1.27356L3.92028 7.04896L1.36346 4.42378" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                    </svg>
	                                  </span>
		                              <?php echo esc_html($item['title']); ?>
		                           </li>
		                           <?php endforeach; ?>
	                           </ul>
	                        </div>
	                        <?php if (!empty($settings['btn_text'])) : ?>
	                     	<div class="tp-chose-med-btn-wrap">
		                        <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text btn-lg mr-20 bg-hover-black p-relative tp-round-100 d-inline-block hover-text-white tp-bg-theme-1 tp-text-common-white fw-500 tp-ff-poppins lh-26 ls-m-2">
		                           <span>
		                              <span class="mr-5">
		                              	 <?php if (!empty($settings['btn_image']['url'])): ?>
								         <img src="<?php echo esc_url($settings['btn_image']['url']); ?>" alt="">
									     <?php endif; ?>
		                              </span>
		                              <span class="btn-double-text" data-text="<?php echo esc_attr($settings['btn_text']); ?>"><?php echo esc_html($settings['btn_text']); ?></span>
		                           </span>
		                        </a>
	                     	</div>
	                     	<?php endif; ?>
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