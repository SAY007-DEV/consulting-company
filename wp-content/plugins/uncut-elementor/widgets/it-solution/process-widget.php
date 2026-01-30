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
class BdevsProcessITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-process-it-solution';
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
		return __( 'Process IT Solution', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Process widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-time-line';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Process widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'it-solution-elementor' ];
	}

	public function get_keywords() {
		return [ 'process' ];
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
				'label' => esc_html__( 'Process', 'bdevs-elementor' ),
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
			'featured_image',
			[
				'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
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
			]
		);

		$this->add_control(
			'big_text',
			[
				'label'       => __( 'Big Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('ITHUB', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
			'box1_text',
			[
				'label'       => __( 'Box 1 Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Box 1 Text', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
			'count1',
			[
				'label'       => __( 'Count 1', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('2586', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
			'box2_text',
			[
				'label'       => __( 'Box 2 Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Box 2 Text', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
			'count2',
			[
				'label'       => __( 'Count 2', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('589', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
	         'btn_text',
	         [
	            'label'       => __( 'Button Text', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('Button', 'bdevs-elementor'),
	            'label_block' => true,
	            'condition' => [
	              'chose_style' => ['style_2']
	            ],
	         ]
	    );

	    $this->add_control(
	         'btn_link',
	         [
	            'label'       => __( 'Button Link', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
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
				'label' => esc_html__( 'Process Items', 'bdevs-elementor' ),
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]	
		);

		$this->add_control(
            'process_list',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'number',
                        'label' => esc_html__( 'Number', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '01',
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
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
            ]
        );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading3',
			[
				'label' => esc_html__( 'Process Items', 'bdevs-elementor' ),
				'condition' => [
	                 'chose_style' => ['style_2']
	            ],
			]	
		);

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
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
							'default'   => '1',
						'label_block' => true,
					],
                    [
                        'name' => 'number_2',
                        'label' => esc_html__( 'Number', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Step 01',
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
                        'default' => 'Write your short description here.',
                    ],
                    [
                        'name' => 'link_2',
                        'label' => esc_html__( 'Link', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'https://your-link.com',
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
		<div class="tp-process-area pb-110">
	         <div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-lg-5">
	                  <div class="tp-process-cpr-content mb-30"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="mb-15 d-inline-block tp-text-theme-4 fw-600 fs-16 ls-2 tp-ff-inter"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-grotesk fs-50 fs-lg-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-black mb-55"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <div class="tp-process-cpr-step tp-process-it-step">
	                        <ul>
	                        	<?php
								$process_list = $settings['process_list'];
								$total_items = count($process_list);
								foreach ($process_list as $index => $item) :
								?>
	                           <li class="d-flex <?php echo ($index + 1 !== $total_items) ? 'pb-35' : ''; ?>">
	                              <span class="tp-ff-inter mr-20 d-inline-block rounded-circle fw-600 fs-17 tp-text-common-black-3 tp-bg-common-white"><?php echo wp_kses_post($item['number']); ?></span>
	                              <div>
	                                 <h4 class="tp-ff-grotesk fs-20 ls-m-2 mb-10 tp-text-common-black"><?php echo wp_kses_post($item['title']); ?></h4>
	                                 <p class="tp-text-grey-4 tp-ff-inter"><?php echo wp_kses_post($item['description']); ?></p>
	                              </div>
	                           </li>
	                       	   <?php endforeach; ?>
	                        </ul>
	                     </div>
	                  </div>
	               </div>
	               <div class="col-lg-7">
	                  <div class="tp-process-cpr-thumb tp-process-it-thumb p-relative fix pl-100 mb-30">
	                  	 <?php if (!empty($settings['featured_image']['url'])): ?>
	                     <img class="tp-round-10 w-100" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="process">
	                     <?php endif; ?>
	                     <span class="tp-process-it-bigtext tp-ff-grotesk fw-700"><?php print wp_kses_post($settings['big_text']); ?></span>
	                     <div class="tp-process-cpr-count counter-style-01 p-absolute d-flex align-items-center flex-wrap" data-parallax='{"y": -100, "smoothness": 20}'>
	                     	<?php if (!empty($settings['box1_text'])): ?>
	                        <div class="tp-round-4 tp-process-cpr-item mb-20 mr-10 pt-30 pb-20 pl-40 pr-60 counter-style-01 tp-bg-common-black d-inline-block">
	                           <div class="d-inline-block">
	                              <span class="vertical-counter fw-700 lh-110-per tp-text-common-white d-inline-flex fs-46 tp-ff-grotesk mb-10" data-to="<?php print wp_kses_post($settings['count1']); ?>"></span>
	                           </div>
	                           <p class="fs-20 fw-500 tp-ff-inter ls-m-2 tp-text-rgba-1 lh-24"><?php print wp_kses_post($settings['box1_text']); ?></p>
	                        </div>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['box2_text'])): ?>
	                        <div class="tp-round-4 tp-process-cpr-item mb-20 pt-30 pb-20 pl-40 pr-60 counter-style-01 tp-bg-common-white d-inline-block">
	                           <div class="d-inline-block">
	                              <span class="vertical-counter fw-700 lh-110-per tp-text-theme-4 d-inline-flex fs-46 tp-ff-grotesk mb-10" data-to="<?php print wp_kses_post($settings['count2']); ?>"></span>
	                           </div>
	                           <p class="fs-20 fw-500 tp-ff-inter ls-m-2 tp-text-grey-4 lh-24"><?php print wp_kses_post($settings['box2_text']); ?></p>
	                        </div>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	            </div>
	         </div>
	      </div>
	      <?php if (is_admin())
			  	{ ?>
			<script type="text/javascript">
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
	      <?php elseif( $chose_style == 'style_2' ): ?>
	      <div class="tp-process-area pb-120">
            <div class="container container-1230">
               <div class="row gx-24 align-items-end mb-25" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
               	  <?php if (!empty($settings['title'])): ?>
                  <div class="col-lg-8">
                     <div class="tp-section-title-wrap mb-30">
                        <h2 class="tp-ff-grotesk fs-50 fs-lg-45 fs-xs-35 lh-1 ls-m-3 tp-text-common-black"><?php print wp_kses_post($settings['title']); ?></h2>
                     </div>
                  </div>
                  <?php endif; ?>
                  <?php if (!empty($settings['btn_text'])): ?>
                  <div class="col-lg-4">
                     <div class="tp-portfolio-it-btn text-end mb-30">
                        <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text tp-btn-it-border-2 fs-16 hover-bg-theme-4 p-relative tp-round-4 d-inline-block hover-text-white tp-text-common-black fw-500 tp-ff-grotesk ls-m-2 lh-26">
                           <span class="tp-btn-it-xl">
                              <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
                           </span>
                        </a>
                     </div>
                  </div>
                  <?php endif; ?>
               </div>
               <div class="row" data-anime='{ "el": "childs", "translateY": [0, 0], "translateX": [-30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
               	  <?php 
                 	foreach ( $settings['tabs'] as $item ) : 
             	  ?>
             	  <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
                  <div class="col-lg-3 col-sm-6">
                     <div class="tp-process-it-2-item p-relative">
                        <span class="tp-ff-inter fw-500 fs-14 ls-m-2 tp-text-grey-4"><?php echo wp_kses_post($item['number_2']); ?></span>
                        <?php if (!empty($item['link_2'])): ?>
                        <h4 class="tp-step-4-item-title tp-ff-grotesk fw-700 fs-22 ls-m-2 tp-text-common-black">
                        	<a href="<?php echo wp_kses_post($item['link_2']); ?>"><?php echo wp_kses_post($item['title_2']); ?></a>
                        </h4>
                    	<?php else: ?>
                    	<h4 class="tp-step-4-item-title tp-ff-grotesk fw-700 fs-22 ls-m-2 tp-text-common-black">
                        	<?php echo wp_kses_post($item['title_2']); ?>
                        </h4>
                    	<?php endif; ?>
                        <p class="tp-ff-inter tp-text-grey-4 lh-28"><?php echo wp_kses_post($item['description_2']); ?></p>
                     </div>
                  </div>
                  <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                  <div class="col-lg-4 col-sm-6">
                     <div class="tp-process-it-2-item p-relative">
                        <span class="tp-ff-inter fw-500 fs-14 ls-m-2 tp-text-grey-4"><?php echo wp_kses_post($item['number_2']); ?></span>
                        <?php if (!empty($item['link_2'])): ?>
                        <h4 class="tp-step-4-item-title tp-ff-grotesk fw-700 fs-22 ls-m-2 tp-text-common-black">
                        	<a href="<?php echo wp_kses_post($item['link_2']); ?>"><?php echo wp_kses_post($item['title_2']); ?></a>
                        </h4>
                    	<?php else: ?>
                    	<h4 class="tp-step-4-item-title tp-ff-grotesk fw-700 fs-22 ls-m-2 tp-text-common-black">
                        	<?php echo wp_kses_post($item['title_2']); ?>
                        </h4>
                    	<?php endif; ?>
                        <p class="tp-ff-inter tp-text-grey-4 lh-28"><?php echo wp_kses_post($item['description_2']); ?></p>
                     </div>
                  </div>
                  <?php endif; ?>
                  <?php endforeach; ?>
               </div>
            </div>
         </div>
	      <?php endif; ?>
	<?php
	}

}