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
class BdevsCounterDigital extends \Elementor\Widget_Base {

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
		return 'bdevs-counter-digital';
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
		return __( 'Counter Digital', 'bdevs-elementor' );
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
		return [ 'digital-elementor' ];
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
	         'title',
	         [
	            'label'       => __( 'Title', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Title', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
      	);

		$this->add_control(
	         'text',
	         [
	            'label'       => __( 'Text', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('Text', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
      	);

		$this->add_control(
	         'description',
	         [
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your description here.', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
      	);

      	$this->add_control(
	         'shape_image_1',
	         [
	            'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	         ]
	    );

      	$this->add_control(
	         'shape_image_2',
	         [
	            'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	         ]
	    );

		$this->add_control(
            'counter_list',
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
		<div class="tp-funtact-area pt-145 pb-150">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-8 col-lg-10">
                  <div class="tp-funfact-digi-content mb-70" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="lh-1 fs-60 fs-sm-45"><?php echo wp_kses_post($settings['title']); ?><br> 
                     	<span class="d-inline-block ml-150"><?php echo wp_kses_post($settings['text']); ?></span> 
                     </h2>
                     <div class="tp-funfact-digi-round-text p-relative d-inline-block rounded-circle">
                     	<?php if (!empty($settings['shape_image_1']['url'])): ?>
                        <img class="rotate-infinite-2" src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
                        <?php endif; ?>
                        <?php if (!empty($settings['shape_image_2']['url'])): ?>
                        <span class="tp-funfact-digi-round-icon tp-bg-theme-primary rounded-circle rotate-infinite">
                           <img src="<?php echo esc_url($settings['shape_image_2']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                     </div>
                     <?php if (!empty($settings['description'])): ?>
                     <p class="lh-26 ls-1"><?php echo wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
            <div class="row gx-0 tp-funfact-digi-top-border counter-style-01" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
            	<?php  
                    foreach ($settings['counter_list'] as $item) :
                ?>
                <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
               	<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
               	<?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
               	<div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
               	<?php endif; ?>
                  	<div class="tp-funfact-digi-item pt-55 pb-45 text-center">
	                     <p class="fs-18 fw-500 mb-55"><?php print wp_kses_post($item['title']); ?></p>
	                     <div class="d-inline-block">
	                        <span class="vertical-counter lh-117-per fw-700 tp-text-common-black d-inline-flex fs-80 fs-sm-50 tp-ff-grotesk" data-text="<?php print wp_kses_post($item['suffix']); ?>" data-to="<?php print wp_kses_post($item['count']); ?>"></span>
	                        <div class="tp-funfact-digi-border"></div>
	                     </div>
                  	</div>
               	</div>
               <?php endforeach; ?>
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
	<?php
	}

}