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
class BdevsCounterMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-counter-medical';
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
		return __( 'Counter Medical', 'bdevs-elementor' );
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
		return [ 'medical-elementor' ];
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
            'counter_list',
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
		<div class="tp-counter-area pb-80">
         	<div class="container-1230 container">
	            <div class="row gx-24">
	               <?php foreach ($settings['counter_list'] as $item) : ?>
	               <div class="col-lg-4 col-md-6 col-sm-6">
	                  <div class="tp-counter-med-item counter-style-01 text-center">
	                     <div class="d-inline-block p-relative">
	                        <span class="vertical-counter lh-1 d-inline-flex mb-5 p-relative z-index-1 tp-text-common-black-4 fw-600 tp-ff-poppins fs-80 fs-sm-50 ls-m-4" data-text="<?php echo esc_attr($item['suffix']); ?>" data-to="<?php echo esc_attr($item['count']); ?>"></span>
	                        <div class="tp-funfact-digi-border"></div>
	                     </div>
	                     <p class="tp-text-grey-9 tp-ff-poppins ls-m-1 fs-18 fw-500 mb-55"><?php echo esc_html($item['title']); ?></p>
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