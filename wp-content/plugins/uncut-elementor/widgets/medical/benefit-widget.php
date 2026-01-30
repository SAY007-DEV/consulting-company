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
class BdevsBenefitMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-benefit-medical';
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
		return __( 'Benefit Medical', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Benefit widget icon.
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
	 * Retrieve the list of categories the Bdevs Benefit widget belongs to.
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
		return [ 'benefit' ];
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
				'label' => esc_html__( 'Benefit', 'bdevs-elementor' ),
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
			'link',
			[
				'label'       => __( 'Link Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading2',
			[
				'label' => esc_html__( 'Features Items', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'features_list',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'subtitle',
                        'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Subtitle',
                        'label_block' => true,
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
                        'default' => 'Write your short description here.',
                    ],
                    [
                        'name' => 'link',
                        'label' => esc_html__( 'Link', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'https://your-link.com',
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
		<div class="tp-capabili-area pt-115 pb-65">
         	<div class="container container-1230">
	            <div class="row">
	               <div class="col-xl-6 col-lg-5" data-anime='{ "el": "childs", "rotateZ": [5, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  <div class="tp-capabili-content mr-100 mb-30">
	                  	 <?php if (!empty($settings['subtitle'])) : ?>
	                     <span class="tp-ff-poppins fs-17 fw-500 tp-text-theme-1 mb-20 d-block"><?php print esc_html($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <span class="tp-capabili-border d-block mb-15"></span>
	                     <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-poppins fw-500 tp-text-common-black-4 ls-m-2"><a class="underline-black" href="<?php print wp_kses_post($settings['link']); ?>"><?php print esc_html($settings['title']); ?></a></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-xl-6 col-lg-7">
	                  <div class="row" data-anime='{ "el": "childs", "rotateZ": [5, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['features_list'])) : ?>
			                <?php foreach ($settings['features_list'] as $item) : ?>
		                     <div class="col-lg-6 col-md-6">
		                        <div class="tp-capabili-content mb-65">
		                           <?php if (!empty($item['subtitle'])) : ?>
		                           <span class="tp-ff-poppins fs-17 fw-500 tp-text-theme-1 mb-20 d-block"><?php echo esc_html( $item['subtitle'] ); ?></span>
		                           <?php endif; ?>
		                           <span class="tp-capabili-border d-block mb-15"></span>
		                           <?php if (!empty($item['title'])) : ?>
		                           <h2 class="tp-ff-poppins fs-24 fw-500 tp-text-common-black-4 ls-m-2 mb-20"><a class="underline-black" href="<?php echo wp_kses_post($item['link']); ?>"><?php echo esc_html($item['title']); ?></a></h2>
		                           <?php endif; ?>
		                           <?php if (!empty($item['description'])) : ?>
		                           <p class="tp-ff-roboto fs-17 lh-28 tp-text-grey-9 mr-30"><?php echo esc_html($item['description']); ?></p>
		                           <?php endif; ?>
		                        </div>
		                     </div>
		                     <?php endforeach; ?>
			            <?php endif; ?>
	                  </div>
	               </div>
	            </div>
         	</div>
      	</div>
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