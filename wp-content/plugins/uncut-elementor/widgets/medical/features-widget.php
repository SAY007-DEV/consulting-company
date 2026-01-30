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
class BdevsFeaturesMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-features-medical';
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
		return __( 'Features Medical', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Features widget icon.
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
	 * Retrieve the list of categories the Bdevs Features widget belongs to.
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
		return [ 'features' ];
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
				'label' => esc_html__( 'Features', 'bdevs-elementor' ),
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
			'featured_image',
			[
				'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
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
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_3']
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
                    'chose_style' => ['style_3']
                ],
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
                    'chose_style' => ['style_3']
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
                    'chose_style' => ['style_2']
                ],
			]
		);

		$this->add_control(
			'icon_image',
			[
				'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_2']
                ],
			]
		);

		$this->add_control(
			'phone',
			[
				'label'       => __( 'Phone', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('123 456 4890', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_2']
                ],
			]
		);

		$this->add_control(
			'link_phone',
			[
				'label'       => __( 'Link Phone', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('tel:123 456 4890', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_2']
                ],
			]
		);

		$this->add_control(
			'badge_text',
			[
				'label'       => __( 'Badge Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Badge', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_2']
                ],
			]
		);

		$this->add_control(
			'title2',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_3']
                ],
			]
		);

		$this->add_control(
			'description2',
			[
				'label'       => __( 'Description', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Write your short description here.', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_3']
                ],
			]
		);

		$this->add_control(
            'features_list',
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
                        'type' => Controls_Manager::TEXT,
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

        $this->add_control(
            'features_list_2',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
                    'chose_style' => ['style_2']
                ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'    => 'icon_image_2',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                    [
                        'name' => 'title_2',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'text_2',
                        'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Write your text here.',
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title_2 }}}',
            ]
        );

        $this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Left Items', 'bdevs-elementor' ),
                'condition' => [
                    'chose_style' => ['style_3']
                ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'    => 'icon_image2',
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
                ],
                'default' => [],
                'title_field' => '{{{ title2 }}}',
            ]
        );

        $this->add_control(
            'tabs2',
            [
                'label' => esc_html__( 'Right Items', 'bdevs-elementor' ),
                'condition' => [
                    'chose_style' => ['style_3']
                ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'    => 'icon_image22',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                    [
                        'name' => 'title22',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title22 }}}',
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
		<div class="tp-feature-area pt-100" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	         <div class="container-1230 container">
	            <div class="tp-feature-med-wrap tp-round-100 d-flex flex-wrap justify-content-between">
	            	<?php foreach ($settings['features_list'] as $index => $item) : ?>
	            	<?php 
				      $extra_class = (($index + 1) % 3 === 0) ? '' : 'mr-20'; 
				   	?>
	               <div class="tp-feature-med-content d-flex align-items-center mb-20 <?= $extra_class; ?>">
	               	  <?php if (!empty($item['icon_image']['url'])) : ?>
	                  <span class="icon d-inline-block mr-20 rounded-circle tp-text-theme-1 tp-bg-common-white text-center">
	                     <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                  </span>
	              	  <?php endif; ?>
	                  <div>
	                     <h3 class="tp-ff-poppins fw-500 fs-22 ls-m-2 tp-text-common-black-4 mb-5"><?php echo esc_html($item['title']); ?></h3>
	                     <span class="tp-ff-roboto fs-17 tp-text-grey-9 ls-m-0"><?php echo esc_html($item['text']); ?></span>
	                  </div>
	               </div>
	               <?php endforeach; ?>
	            </div>
	         </div>
	    </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-feature-area tp-feature-med-bg pt-140 pb-120">
	        <div class="container-1230 container">
	            <div class="row gx-24 align-items-center" data-anime='{ "el": "childs", "scale": [0, 1], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 100, "easing": "easeOutQuad" }'>
	            	<?php if (!empty($settings['title']) || !empty($settings['phone'])) : ?>
	               	<div class="col-xl-3 col-lg-12 col-md-6 col-sm-6">
	                  <div class="tp-feature-med-title-wrap mb-20">
	                  	 <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-poppins fw-600 fs-36 ls-m-2 tp-text-common-black-4 lh-110-per mb-25"><?php echo esc_html($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['phone'])) : ?>
                         <a href="<?php echo wp_kses_post($settings['link_phone']); ?>" class="tp-ff-poppins d-flex align-items-center fw-500 fs-16 tp-text-common-black-4">
                           <?php if (!empty($settings['icon_image']['url'])): ?>
                           <span class="mr-5 tp-transfrom">
                              <img src="<?php echo esc_url($settings['icon_image']['url']); ?>" alt="">
                           </span>
                           <?php endif; ?>
                           <?php echo esc_html($settings['phone']); ?>
                           <span class="badge tp-ff-roboto tp-transfrom ml-5 fs-13 tp-text-common-white tp-bg-theme-1 d-inline-block lh-1 tp-round-4"><?php echo esc_html($settings['badge_text']); ?></span>
                           <?php endif; ?>
                         </a>
                         <?php endif; ?>
	                  </div>
	               </div>
	               <?php foreach ($settings['features_list_2'] as $item) : ?>
	               <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
	                  	<div class="tp-feature-med-content tp-feature-med-content-2 tp-round-10 text-center mb-20">
	                  	    <?php if (!empty($item['icon_image_2']['url'])) : ?>
		                  	<span class="icon d-inline-block mb-20 rounded-circle tp-text-theme-1 tp-bg-common-white text-center">
			                     <img src="<?php echo esc_url($item['icon_image_2']['url']); ?>" alt="">
		                  	</span>
		              	  	<?php endif; ?>
	                     	<div>
	                        	<h3 class="tp-ff-poppins fw-500 fs-24 ls-m-2 tp-text-common-black-4 mb-10"><?php echo esc_html($item['title_2']); ?></h3>
	                        	<span class="tp-ff-roboto fs-16 tp-text-grey-9 ls-m-0"><?php echo esc_html($item['text_2']); ?></span>
	                     	</div>
	                  	</div>
	               </div>
	               <?php endforeach; ?>
	            </div>
	        </div>
	    </div>
		<?php elseif( $chose_style == 'style_3' ): ?>
		<div class="tp-service-area pt-120 pb-80">
	         <div class="container container-1230">
	            <div class="row gx-24 align-items-center">
	               <div class="col-xl-7 col-lg-6">
	                  <div class="tp-faq-cpr-thumb tp-service-med-2-thumb p-relative mb-30 mr-55 ml-20">
	                     <div class="atropos" data-atropos>
	                        <div class="atropos-scale">
	                            <div class="atropos-rotate">
	                                <div class="atropos-inner text-center w-100 overflow-visible">
	                                    <div data-atropos-offset="-5">
	                                       <?php if (!empty($settings['featured_image']['url'])): ?>
	                                       <img class="w-100" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="faq">
	                                   <?php endif; ?>	
	                                    </div>
	                                </div> 
	                            </div>
	                        </div>
	                    </div>
	                     <?php if (!empty($settings['shape_image_1']['url'])): ?>
	                     <img class="tp-faq-cpr-shape p-absolute updown" src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_2']['url'])): ?>
	                     <img class="tp-faq-cpr-shape-2 p-absolute left-right d-none d-sm-block" src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_3']['url'])): ?>
	                     <img class="tp-service-med-2-shape p-absolute updown d-none d-sm-block" src="<?php echo wp_kses_post($settings['shape_image_3']['url']); ?>" alt="">
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-xl-5 col-lg-6">
	                  <div class="tp-service-med-2-content-wrap mb-30">
	                     <div class="tp-service-title-wrap" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     	<?php if (!empty($settings['title2'])) : ?>
	                        <h2 class="tp-ff-poppins fs-50 fs-lg-45 fs-xs-35 ls-m-2 tp-text-common-black-4 mb-20"><?php echo esc_html($settings['title2']); ?></h2>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['description2'])) : ?>
	                        <p class="tp-ff-roboto tp-text-grey-9 fs-16 lh-30 ls-0 mb-55"><?php echo esc_html($settings['description2']); ?></p>
	                        <?php endif; ?>
	                        <div class="row gx-0">
	                           <div class="col-lg-6 col-md-4 col-sm-6">
	                              <div class="tp-service-med-2-list">
	                                 <ul>
	                                 	<?php foreach ($settings['tabs'] as $item) : ?>
	                                    <li class="borders">
	                                       <?php if (!empty($item['icon_image2']['url'])) : ?>
	                                       <span class="mr-20">
	                                          <img src="<?php echo esc_url($item['icon_image2']['url']); ?>" alt="">
	                                       </span>
	                                       <?php endif; ?>
	                                       <h3 class="tp-ff-poppins fw-500 fs-20 ls-m-2 tp-text-common-black-4 mb-0"><?php echo wp_kses_post($item['title2']); ?></h3>
	                                    </li>
	                                	<?php endforeach; ?>
	                                 </ul>
	                              </div>
	                           </div>
	                           <div class="col-lg-6 col-md-4 col-sm-6">
	                              <div class="tp-service-med-2-list list-2">
	                                 <ul>
	                                    <?php foreach ($settings['tabs2'] as $item) : ?>
	                                    <li>
	                                       <?php if (!empty($item['icon_image22']['url'])) : ?>
	                                       <span class="mr-20">
	                                          <img src="<?php echo esc_url($item['icon_image22']['url']); ?>" alt="">
	                                       </span>
	                                       <?php endif; ?>
	                                       <h3 class="tp-ff-poppins fw-500 fs-20 ls-m-2 tp-text-common-black-4 mb-0"><?php echo wp_kses_post($item['title22']); ?></h3>
	                                    </li>
	                                	<?php endforeach; ?>
	                                 </ul>
	                              </div>
	                           </div>
	                        </div>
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
				var animeBreakPoint = 1199;
				$(".vertical-counter, .counter, .progress-bar, .pie-chart-style-01, .attractive-hover, .splitting-animation, .section-dark, footer, [data-anime], [data-fancy-text]").each(function () {
					$(this).appear().trigger("resize");
				});
			
				// custom-function
				function getWindowHeight() {
					return $(window).height();
				}
				function getWindowWidth() {
					return $(window).width();
				}
			
				// animeAnimation-active
				function animeAnimation(target, options) {
					let child = target;
					let staggerValue = options.staggervalue || 0;
					let delay = options.delay || 0;
					let anime_animation = anime.timeline();
					function applyTransitionStyles(elements) {
						for (let i = 0; i < elements.length; i++) {
							const element = elements[i];
							element.style.transition = "none";
							if (options.willchange) {
								element.style.willChange = "transform";
							}
						}
					}
					if (options.el === "childs") {
						child = target.children;
						applyTransitionStyles(target.children);
					}
					if (options.el === "lines") {
						function lineSplitting() {
							const lines = Splitting({ target: target, by: "lines" });
							const line = lines[0].lines.map((item) => item.map((i) => i.innerHTML).join(" "));
							target.innerHTML = line.map((item) => `<span class="d-inline-flex">${item}</span>`).join(" ");
						}
						lineSplitting();
						applyTransitionStyles(target.children);
						child = target.children;
					}
					if (options.el === "words") {
						function lineSplitting() {
							const words = Splitting({ target: target, by: "words" });
							const word = words[0].words.join(" ");
						}
						lineSplitting();
						applyTransitionStyles(target.children);
						child = target.children;
					}
					if (options.perspective) {
						target.style.perspective = `${options.perspective}px`;
					}
					if (options.willchange) {
						target.style.willChange = options.willchange;
					}
					anime_animation.add({
						targets: child,
						...options,
						delay: anime.stagger(staggerValue, { start: delay }),
						complete: function () {
							if (options.el) {
								target.classList.add("anime-child");
								target.classList.add("anime-complete");
								for (let i = 0; i < target.children.length; i++) {
									const element = target.children[i];
									element.style.removeProperty("opacity");
									element.style.removeProperty("transform");
									element.style.removeProperty("transition");
									if (target.classList.contains("grid")) {
										element.style.transition = "none";
									}
								}
								if (options.el === "lines") {
									for (let i = 0; i < target.children.length; i++) {
										const element = target.children[i];
										element.classList.remove("d-inline-flex");
										element.classList.add("d-inline");
										element.style.willChange = "inherit";
									}
								}
							} else {
								target.classList.add("anime-complete");
								target.style.removeProperty("opacity");
								target.style.removeProperty("transform");
								target.style.removeProperty("transition");
							}
						},
					});
				}
				
				const $dataAnimeElements = $("[data-anime]:not(.swiper [data-anime])");
				$dataAnimeElements.each(function () {
					const $self = $(this);
					const animeOptions = $self.data("anime");
					if (animeOptions && getWindowWidth() > animeBreakPoint) {
						try {
							const effect = animeOptions.effect && animeOptions.effect.toLowerCase();
							$self.on("appear", function () {
								if (!$self.hasClass("appear")) {
									$self.addClass("appear");
									if (effect === "slide") {
										slideAnimation(this, animeOptions);
									} else {
										animeAnimation(this, animeOptions);
									}
								}
								if ($self.hasClass("grid")) {
									$self.find(".grid-sizer").removeAttr("style");
								}
							});
						} catch (error) {
							console.error("Error parsing anime options:", error);
						}
					} else {
						$self.removeAttr("data-anime");
						$("body").addClass("no-animation");
					}
				});
			</script>
		  	<?php }  ?>
	<?php
	}

}