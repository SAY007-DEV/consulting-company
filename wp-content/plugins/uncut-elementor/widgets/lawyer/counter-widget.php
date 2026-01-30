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
class BdevsCounterLawyer extends \Elementor\Widget_Base {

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
		return 'bdevs-counter-lawyer';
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
		return __( 'Counter Lawyer', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Counter widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-counter';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Counter widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'lawyer-elementor' ];
	}

	public function get_keywords() {
		return [ 'counter' ];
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
				'label' => esc_html__( 'Counter', 'bdevs-elementor' ),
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
	         'bg_image',
	         [
	            'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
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
	            'default'      => __('Title', 'bdevs-elementor'),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_2']
	            ],
	         ]
	    );

	    $this->add_control(
	         'signature_image',
	         [
	            'label'   => esc_html__( 'Signature Image', 'bdevs-elementor' ),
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
	            'label'       => __( 'Text', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('Criminal lawyer', 'bdevs-elementor'),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_2']
	            ],
	         ]
	    );

		$this->add_control(
            'counter_list',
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
								'1' => esc_html__( '6 Columns', 'bdevs-elementor' ),
								'2'  => esc_html__( '4 Columns', 'bdevs-elementor' ),
								'3'  => esc_html__( '3 Columns', 'bdevs-elementor' ),
							],
							'default'   => '2',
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
		                'name' => 'count',
		                'label' => esc_html__( 'Count To (Override)', 'bdevs-elementor' ),
		                'type' => \Elementor\Controls_Manager::NUMBER,
		                'default' => '',
		            ],
                    [
                        'name' => 'suffix',
                        'label' => esc_html__( 'Suffix', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '+',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->add_control(
            'counter_list_2',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
	                 'chose_style' => ['style_2']
	            ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'title_2',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                    [
		                'name' => 'count_2',
		                'label' => esc_html__( 'Count To (Override)', 'bdevs-elementor' ),
		                'type' => \Elementor\Controls_Manager::NUMBER,
		                'default' => '',
		            ],
                    [
                        'name' => 'suffix_2',
                        'label' => esc_html__( 'Suffix', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '+',
                        'label_block' => true,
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
		<div class="tp-counter-area">
         	<div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-12">
	                  <div class="tp-counter-lwr-wrap bg-position tp-round-10 pt-60 pb-35 pr-35 pl-35" data-background="<?php echo wp_kses_post($settings['bg_image']['url']); ?>">
	                     <div class="row">
	                     	<?php foreach ($settings['counter_list'] as $item) : ?>
	                     	<?php if( wp_kses_post($item['chose_style']) == '1'): ?>
	                        <div class="col-lg-2 col-md-6 col-sm-6">
	                           <div class="tp-counter-lwr-item counter-style-01 mb-30 text-center">
	                              <div class="d-inline-block lh-0">
	                                 <span class="vertical-counter d-inline-flex lh-1 mb-5 fs-60 fw-400 text-uppercase tp-text-common-white tp-ff-dmserif" data-text="<?php echo wp_kses_post($item['suffix']); ?>" data-to="<?php echo wp_kses_post($item['count']); ?>"></span>
	                              </div>
	                              <span class="fs-18 ls-m-2 tp-text-common-white d-block"><?php echo wp_kses_post($item['title']); ?></span>
	                           </div>
	                        </div>
	                        <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	                        <div class="col-lg-3 col-md-6 col-sm-6">
	                           <div class="tp-counter-lwr-item counter-style-01 mb-30 text-center">
	                              <div class="d-inline-block lh-0">
	                                 <span class="vertical-counter d-inline-flex lh-1 mb-5 fs-60 fw-400 text-uppercase tp-text-common-white tp-ff-dmserif" data-text="<?php echo wp_kses_post($item['suffix']); ?>" data-to="<?php echo wp_kses_post($item['count']); ?>"></span>
	                              </div>
	                              <span class="fs-18 ls-m-2 tp-text-common-white d-block"><?php echo wp_kses_post($item['title']); ?></span>
	                           </div>
	                        </div>
	                        <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
	                        <div class="col-lg-4 col-md-6 col-sm-6">
	                           <div class="tp-counter-lwr-item counter-style-01 mb-30 text-center">
	                              <div class="d-inline-block lh-0">
	                                 <span class="vertical-counter d-inline-flex lh-1 mb-5 fs-60 fw-400 text-uppercase tp-text-common-white tp-ff-dmserif" data-text="<?php echo wp_kses_post($item['suffix']); ?>" data-to="<?php echo wp_kses_post($item['count']); ?>"></span>
	                              </div>
	                              <span class="fs-18 ls-m-2 tp-text-common-white d-block"><?php echo wp_kses_post($item['title']); ?></span>
	                           </div>
	                        </div>
	                        <?php endif; ?>
	                        <?php endforeach; ?>
	                     </div>
	                  </div>
	               </div>
	            </div>
         	</div>
      	</div>
      	<div class="tp-about-default-bg tp-bg-grey-8"></div>
      	<?php elseif( $chose_style == 'style_2' ): ?>
      	<div class="tp-counter-area pt-130 tp-bg-grey-8 pb-85">
	         <div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-lg-6">
	                  <div class="row">
	                  	 <?php $i=0;
	                  	 	foreach ($settings['counter_list_2'] as $item) : 
	                  	 	$i++;
	                  	 ?>
	                  	 <?php if($i % 2 == 1){ ?>
	                     <div class="col-lg-5 col-md-5 col-sm-6">
	                        <div class="tp-counter-lwr-item counter-style-01 mb-60">
	                           <div class="d-inline-block lh-0">
	                              <span class="vertical-counter d-inline-flex lh-1 mb-5 fs-60 fw-400 text-uppercase tp-text-common-apricot tp-ff-dmserif" data-text="<?php echo wp_kses_post($item['suffix_2']); ?>" data-to="<?php echo wp_kses_post($item['count_2']); ?>"></span>
	                           </div>
	                           <span class="fs-18 ls-m-2 tp-text-theme-2 d-block"><?php echo wp_kses_post($item['title_2']); ?></span>
	                        </div>
	                     </div>
	                 	 <?php }else{ ?>
	                     <div class="col-lg-7 col-md-7 col-sm-6">
	                        <div class="tp-counter-lwr-item counter-style-01 mb-60 ml-20">
	                           <div class="d-inline-block lh-0">
	                              <span class="vertical-counter d-inline-flex lh-1 mb-5 fs-60 fw-400 text-uppercase tp-text-common-apricot tp-ff-dmserif" data-text="<?php echo wp_kses_post($item['suffix_2']); ?>" data-to="<?php echo wp_kses_post($item['count_2']); ?>"></span>
	                           </div>
	                           <span class="fs-18 ls-m-2 tp-text-theme-2 d-block"><?php echo wp_kses_post($item['title_2']); ?></span>
	                        </div>
	                     </div>
	                 	 <?php } ?>
	                     <?php endforeach; ?>
	                  </div>
	               </div>
	               <div class="col-lg-6">
	                  <div class="tp-counter-lwr-content mb-30" data-anime='{ "el": "childs", "opacity": [0, 1], "rotateY": [90, 0], "rotateZ": [-10, 0], "translateY": [80, 0], "translateZ": [50, 0], "staggervalue": 200, "duration": 600, "delay": 100, "easing": "easeOutCirc" }'>
	                     <p class="tp-ff-dmserif fs-36 fs-lg-32 ls-m-1 tp-text-theme-2 lh-117-per mb-40"><?php print wp_kses_post($settings['title']); ?></p>
	                     <?php if (!empty($settings['signature_image']['url'])): ?>
	                     <img class="mb-15" src="<?php echo wp_kses_post($settings['signature_image']['url']); ?>" alt="signature">
	                     <?php endif; ?>
	                     <p class="tp-text-grey-7"><?php print wp_kses_post($settings['text']); ?></p>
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
				$(".vertical-counter, .counter, .progress-bar, .pie-chart-style-01, .attractive-hover, .splitting-animation, .section-dark, footer, [data-anime], [data-fancy-text]").each(function () {
					$(this).appear().trigger("resize");
				});
				$(".vertical-counter").each(function () {
					var _this = $(this),
						counterValue = _this.attr("data-to"),
						individualValue = counterValue.toString().split(""),
						valueLength = counterValue.length;
					for (var i = 0; i < valueLength; i++) {
						_this.append('<span class="vertical-counter-number"><ul><li>0</li><li>1</li><li>2</li><li>3</li><li>4</li><li>5</li><li>6</li><li>7</li><li>8</li><li>9</li></ul></span>');
					}
					_this.find(".vertical-counter-number").each(function (index) {
						$(this).attr("data-to", individualValue[index]);
					});
				});
			
				if ($(".vertical-counter").length) {
					function calculateHeight() {
						$(".vertical-counter").each(function () {
							var _this = $(this),
								divHeight = _this.find(".vertical-counter-number").find("li").height();
							$(this).height(divHeight);
						});
					}
					calculateHeight();

					$(window).on('resize', function(){
						calculateHeight();
					})

					$(document).on("appear", ".vertical-counter", function (e) {
						if (!$(this).hasClass("appear")) {
							$(this).addClass("appear");
							if ($(window).scrollTop() + getWindowHeight() >= $(".vertical-counter").offset().top) {
								$(this).find(".vertical-counter-number").each(function () {
									var _this = $(this),
										value = _this.attr("data-to");
									if (value <= 9) {
										anime({ targets: this.querySelector("ul"), translateY: [0, `${-value * 10}%`], duration: 2000, easing: "easeOutCubic" });
									}
								});
							}
						}
					});
					$('a[data-bs-toggle="tab"]').on("shown.bs.tab", function (e) {
						let hrefT = $(this).attr("href");
						let activeTabPane = $(`${hrefT}`);
						activeTabPane.find(".vertical-counter").each(function () {
							var _this = $(this),
								value = _this.attr("data-to"),
								divHeight = _this.find("li").height();
							_this.height(divHeight);
							if (value <= 9) {
								_this.find("ul").css({ transform: "translateY(-" + value * 10 + "%)" });
							}
						});
					});
				}
			</script>
		  	<?php }  ?>
	<?php
	}

}