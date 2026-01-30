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
class BdevsAboutMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-about-medical';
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
		return __( 'About Medical', 'bdevs-elementor' );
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
			'featured_image_3',
			[
				'label'   => esc_html__( 'Featured Image 3', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
	        'btn2_image',
	        [
	            'label' => esc_html__( 'Button 2 Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
				'label' => esc_html__( 'About Items', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'about_list',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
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
                        'name' => 'text',
                        'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Write your text here.',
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
		<div class="tp-about-area pb-110">
	         <div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-xxl-7 col-xxl-6 col-lg-6">
	                  <div class="tp-about-lwr-left tp-about-med-left mr-80 mb-30">
	                     <div class="row">
	                     	<?php if (!empty($settings['featured_image_1']['url'])): ?>
	                        <div class="col-lg-6 col-md-6 col-sm-6">
	                           <div class="tp-about-lwr-thumb mr-30">
	                              <img class="w-100 tp-round-10" data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="">
	                           </div>
	                        </div>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['featured_image_2']['url'])): ?>
	                        <div class="col-lg-6 col-md-6 col-sm-6">
	                           <div class="tp-about-lwr-thumb ml-25 mt-70">
	                              <img class="w-100 tp-round-10" data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
	                           </div>
	                        </div>
	                        <?php endif; ?>
	                     </div>
	                     <?php if (!empty($settings['featured_image_3']['url'])): ?>
	                     <div class="tp-about-lwr-thumb-3 ml-125 mr-175">
	                        <img class="w-100 tp-round-10" data-parallax='{"y": 50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_3']['url']); ?>" alt="about">
	                     </div>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-xxl-5 col-xl-6 col-lg-6">
	                  <div class="tp-about-lwr-content mt-20 mb-20"  data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-poppins tp-text-common-black-4 fs-50 fs-lg-45 fw-600 ls-m-2 mb-20"><?php print esc_html($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['description'])): ?>
	                     <p class="tp-text-grey-9 tp-ff-roboto ls-0 lh-30 mb-30"><?php print esc_html($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['about_list'])) : ?>
	                     <div class="tp-about-med-list mb-50">
	                        <ul>
	                           	<?php
								$about_list = $settings['about_list'];
								$total_items = count($about_list);
								foreach ($about_list as $index => $item) :
								?>
	                           <li>
	                           	  <div class="d-flex align-items-center dvdr <?php echo ($index + 1 !== $total_items) ? 'mb-15' : ''; ?>">
	                              	 <?php if (!empty($item['icon_image']['url'])) : ?>
	                                 <span class="icon rounded-circle text-center mr-15">
	                                    <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                                 </span>
	                                 <?php endif; ?>
	                                 <?php if (!empty($item['title'])) : ?>
	                                 <h5 class="tp-ff-poppins fw-500 fs-18 ls-m-2 tp-text-common-black-4 lh-22"><?php echo wp_kses_post($item['title']); ?></h5>
	                                 <?php endif; ?>
	                              </div>
	                              <?php if (!empty($item['text'])) : ?>
	                              <p class="tp-text-grey-9 tp-ff-roboto ls-0 lh-24"><?php echo wp_kses_post($item['text']); ?></p>
	                              <?php endif; ?>
	                           </li>
	                       	   <?php endforeach; ?>
	                        </ul>
	                     </div>
			             <?php endif; ?>
	                     <div class="tp-about-med-btn-wrap d-flex flex-wrap">
	                     	<?php if (!empty($settings['btn1_text'])): ?>
	                            <a href="<?php echo wp_kses_post($settings['btn1_link']); ?>" class="tp-btn-switch-text mb-10 btn-lg mr-20 bg-hover-black p-relative tp-round-100 d-inline-block hover-text-white tp-bg-theme-1 tp-text-common-white fw-500 tp-ff-poppins lh-26 ls-m-2">
	                                <span>
	                                    <span class="btn-double-text" data-text="<?php echo esc_attr($settings['btn1_text']); ?>"><?php echo esc_html($settings['btn1_text']); ?></span>
	                                </span>
	                            </a>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['btn2_text'])): ?>
	                            <a href="<?php echo wp_kses_post($settings['btn2_link']); ?>" class="tp-btn-switch-text mb-10 tp-btn-med-border btn-lg bg-hover-theme-1 p-relative tp-round-100 d-inline-block hover-text-white tp-bg-common-white tp-text-common-black-4 fw-500 tp-ff-poppins lh-26 ls-m-2">
	                                <span>
	                                    <span class="mr-5">
	                                        <?php if (!empty($settings['btn2_image']['url'])): ?>
									        <img src="<?php echo esc_url($settings['btn2_image']['url']); ?>" alt="">
										    <?php endif; ?>
	                                    </span>
	                                    <span class="btn-double-text" data-text="<?php echo esc_attr($settings['btn2_text']); ?>"><?php echo esc_html($settings['btn2_text']); ?></span>
	                                </span>
	                            </a>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	            </div>
	        </div>
	    </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-about-area pb-120">
         	<div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-xxl-7 col-xxl-6 col-lg-6">
	                  <div class="tp-about-med-3-left mb-30">
	                  	 <?php if (!empty($settings['featured_image_1']['url'])): ?>
	                     <div class="tp-about-med-3-thumb">
	                        <img class="tp-round-6 w-100" data-parallax='{"y": 20, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['featured_image_2']['url'])): ?>
	                     <div class="tp-about-med-3-thumb-2">
	                        <img class="tp-round-4 w-100" data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-xxl-5 col-xl-6 col-lg-6">
	                  <div class="tp-about-lwr-content tp-about-med-3-content mb-30" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-poppins tp-text-common-black-4 lh-110-per fs-50 fs-sm-40 fs-lg-45 fw-600 ls-m-2 mb-20"><?php print esc_html($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['description'])): ?>
	                     <p class="tp-text-grey-9 tp-ff-roboto ls-0 lh-30 mb-30"><?php print esc_html($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <div class="tp-about-med-list mb-50">
	                        <ul>
	                        	<?php
								$about_list = $settings['about_list'];
								$total_items = count($about_list);
								foreach ($about_list as $index => $item) :
								?>
								<li>
		                           	  <div class="d-flex align-items-center <?php echo ($index + 1 !== $total_items) ? 'mb-15' : ''; ?>">
		                              	 <?php if (!empty($item['icon_image']['url'])) : ?>
		                                 <span class="icon rounded-circle text-center mr-15">
		                                    <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
		                                 </span>
		                                 <?php endif; ?>
		                                 <?php if (!empty($item['title'])) : ?>
		                                 <h5 class="tp-ff-poppins fw-500 fs-18 ls-m-2 tp-text-common-black-4 lh-22"><?php echo wp_kses_post($item['title']); ?></h5>
		                                 <?php endif; ?>
		                              </div>
	                           	</li>
	                           	<?php endforeach; ?>
	                        </ul>
	                     </div>
	                     <?php if (!empty($settings['btn_text'])): ?>
	                     <div class="tp-about-med-btn-wrap d-flex flex-wrap">
	                        <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text mb-10 btn-lg bg-hover-black p-relative tp-round-100 d-inline-block hover-text-white tp-bg-theme-1 tp-text-common-white fw-500 tp-ff-poppins lh-26 ls-m-2">
	                           <span>
	                              <span class="btn-double-text" data-text="<?php echo esc_attr($settings['btn_text']); ?>"><?php print esc_html($settings['btn_text']); ?></span>
	                           </span>
	                        </a>
	                     </div>
	                 	 <?php endif; ?>
	                  </div>
	               </div>
	            </div>
         	</div>
      	</div>
	    <?php endif; ?>
	<?php
	}

}