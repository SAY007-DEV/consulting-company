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
class BdevsHeroMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-hero-medical';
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
		return __( 'Hero Medical', 'bdevs-elementor' );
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
		return 'eicon-ehp-hero';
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
	        'bg_image',
	        [
	            'label' => esc_html__( 'Background Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'featured_image_1',
	        [
	            'label' => esc_html__( 'Featured Image 1', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'featured_image_2',
	        [
	            'label' => esc_html__( 'Featured Image 2', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'featured_image_2_text',
	        [
	            'label' => esc_html__( 'Image Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Dr. Stella', 'bdevs-elementor' ),
	            'label_block' => true,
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
	        'subtitle',
	        [
	            'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'description',
	        [
	            'label' => esc_html__( 'Description', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Write your short description here.', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'btn1_text',
	        [
	            'label' => esc_html__( 'Button 1 Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button 1', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'btn1_image',
	        [
	            'label' => esc_html__( 'Button 1 Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'btn1_link',
	        [
	            'label' => esc_html__( 'Button 1 Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	        ]
	    );

	    $this->add_control(
	        'btn2_text',
	        [
	            'label' => esc_html__( 'Button 2 Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button 2', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'btn2_image',
	        [
	            'label' => esc_html__( 'Button 2 Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'btn2_link',
	        [
	            'label' => esc_html__( 'Button 2 Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	        ]
	    );

	    $this->add_control(
	        'bottom_text_1',
	        [
	            'label' => esc_html__( 'Bottom Text 1', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Talk to over 285 doctors', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'text_1_image',
	        [
	            'label' => esc_html__( 'Bottom Text 1 Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'bottom_text_2',
	        [
	            'label' => esc_html__( 'Bottom Text 2', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( '96% Satisfaction rate', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'text_2_image',
	        [
	            'label' => esc_html__( 'Bottom Text 2 Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->end_controls_section();

	    $this->start_controls_section(
			'section_content_layout3',
			[
				'label' => esc_html__( 'Shape Images & Text', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_3',
			[
				'label'   => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_text',
			[
				'label'       => __( 'Shape Text', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default'		=> __('Shape Text', 'bdevs-elementor'),
				'label_block' => true,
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
		<div class="tp-hero-med-area bg-position fix p-relative" data-background="<?php echo esc_url($settings['bg_image']['url']); ?>">
			<?php if (!empty($settings['shape_image_1']['url'])): ?>
	        <img class="tp-hero-med-shape p-absolute updown d-none d-md-block" src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
		    <?php endif; ?>
	        <div class="container container-1230">
	            <div class="row gx-24 align-items-end">
	               	<div class="col-xl-5 col-lg-6">
	                  	<div class="tp-hero-med-content tp-hero-med-spacing"  data-anime='{ "el": "childs", "rotateX": [90, 0], "opacity": [0,1], "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  	 	<?php if (!empty($settings['title'])): ?>
	                        <h2 class="tp-ff-poppins fw-600 mb-25 fs-80 fs-xl-70 fs-xs-50 ls-m-4 tp-text-common-black-4 lh-1">
	                            <?php echo esc_html($settings['title']); ?>
	                            <?php if (!empty($settings['subtitle'])): ?>
	                                <span class="fw-500 tp-hero-med-text-underline lh-1"><?php echo esc_html($settings['subtitle']); ?></span>
	                            <?php endif; ?>
	                        </h2>
	                    	<?php endif; ?>
	                    	<?php if (!empty($settings['description'])): ?>
	                        <p class="tp-text-grey-9 lh-26 tp-ff-roboto ls-0 mb-40">
	                            <?php echo esc_html($settings['description']); ?>
	                        </p>
		                    <?php endif; ?>
		                    <div class="tp-hero-med-btn-wrap d-flex flex-wrap mb-150">
		                    	<?php if (!empty($settings['btn1_text'])): ?>
		                            <a href="<?php echo wp_kses_post($settings['btn1_link']); ?>" class="med-btn-shadow mb-15 tp-btn-switch-text btn-lg mr-20 bg-hover-black p-relative tp-round-100 d-inline-block hover-text-white tp-bg-theme-1 tp-text-common-white fw-500 tp-ff-poppins lh-26 ls-m-2">
		                                <span>
		                                    <span class="mr-5">
		                                        <?php if (!empty($settings['btn1_image']['url'])): ?>
										        <img src="<?php echo esc_url($settings['btn1_image']['url']); ?>" alt="">
											    <?php endif; ?>
		                                    </span>
		                                    <span class="btn-double-text" data-text="<?php echo esc_attr($settings['btn1_text']); ?>"><?php echo esc_html($settings['btn1_text']); ?></span>
		                                </span>
		                            </a>
		                        <?php endif; ?>
		                        <?php if (!empty($settings['btn2_text'])): ?>
		                            <a href="<?php echo wp_kses_post($settings['btn2_link']); ?>" class="tp-btn-switch-text mb-15 btn-lg bg-hover-theme-1 p-relative tp-round-100 d-inline-block hover-text-white tp-bg-common-white tp-text-common-black-4 fw-500 tp-ff-poppins lh-26 ls-m-2">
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
		                    <?php if (!empty($settings['bottom_text_1']) || !empty($settings['bottom_text_2'])): ?>
	                        <div class="d-flex flex-wrap mb-30">
	                            <?php if (!empty($settings['bottom_text_1'])): ?>
                                <span class="tp-ff-poppins mr-45 mb-10 fw-500 ls-m-2 tp-text-common-black-2 d-flex align-items-end">
                                	<?php if (!empty($settings['text_1_image']['url'])): ?>
							        <img class="mr-10" src="<?php echo esc_url($settings['text_1_image']['url']); ?>" alt="">
								    <?php endif; ?>
                                    <?php echo esc_html($settings['bottom_text_1']); ?>
                                </span>
	                            <?php endif; ?>

	                            <?php if (!empty($settings['bottom_text_2'])): ?>
                                <span class="tp-ff-poppins mb-10 fw-500 ls-m-2 tp-text-common-black-2 d-flex align-items-end">
                                	<?php if (!empty($settings['text_2_image']['url'])): ?>
							        <img class="mr-10" src="<?php echo esc_url($settings['text_2_image']['url']); ?>" alt="">
								    <?php endif; ?>
                                    <?php echo esc_html($settings['bottom_text_2']); ?>
                                </span>
	                            <?php endif; ?>
	                        </div>
		                    <?php endif; ?>
		                  </div>
		               </div>
		               <div class="col-xl-7 col-lg-6">
		                  <div class="tp-hero-med-right text-end p-relative">
		                  	 <?php if (!empty($settings['shape_image_2']['url'])): ?>
		                     <img class="tp-hero-med-heart animate-pulse rounded-circle z-index-9" src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
		                     <?php endif; ?>
		                     <?php if (!empty($settings['featured_image_1']['url'])): ?>
		                     <div class="tp-hero-med-thumb">
		                        <img data-parallax='{"y": 300, "smoothness":15}' src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="doctor">
		                     </div>
		                     <?php endif; ?>
		                     <?php if (!empty($settings['shape_text'])): ?>
		                     <div class="tp-hero-med-checkup d-flex align-items-center p-absolute updown">
		                        <span class="fw-500 ls-m-2 tp-text-common-white"><i class="fa-sharp fa-solid fa-check mr-5 tp-bg-theme-1 tp-text-common-white text-center fs-14"></i> <?php echo esc_html($settings['shape_text']); ?></span>
		                     </div>
		                     <?php endif; ?>
		                     <?php if (!empty($settings['featured_image_2']['url']) || !empty($settings['featured_image_2_text'])): ?>
		                     <div class="tp-hero-med-thumb-shape tp-bg-theme-1 tp-round-25 text-center p-absolute d-none d-sm-block updown">
		                       <div class="p-relative">
		                       	   <?php if (!empty($settings['shape_image_3']['url'])): ?>
		                           <img class="tp-hero-med-plus" src="<?php echo wp_kses_post($settings['shape_image_3']['url']); ?>" alt="">
		                           <?php endif; ?>
		                           <?php if (!empty($settings['featured_image_2']['url'])): ?>
		                           <img class="tp-round-20" src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
		                           <?php endif; ?>
		                           <?php if (!empty($settings['featured_image_2_text'])): ?>
		                           <span class="tp-ff-poppins tp-text-common-white fw-500 pt-10 d-inline-block pb-10"><?php echo esc_html($settings['featured_image_2_text']); ?></span>
		                           <?php endif; ?>
		                       </div>
		                     </div>
		                     <?php endif; ?>
		                  </div>
		               </div>
		            </div>
		        </div>
	      	</div>
		    <?php if (is_admin())
			  	{ ?>
			<script type="text/javascript">
				$("[data-background").each(function () {
					$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
				});
				$("[data-text-color]").each(function () {
					$(this).css("color", $(this).attr("data-text-color"));
				});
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