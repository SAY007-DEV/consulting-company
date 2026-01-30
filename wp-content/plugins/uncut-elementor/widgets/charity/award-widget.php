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
class BdevsAwardCharity extends \Elementor\Widget_Base {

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
		return 'bdevs-award-charity';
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
		return __( 'Award Charity', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Award widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-upgrade-crown';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Award widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'charity-elementor' ];
	}

	public function get_keywords() {
		return [ 'Award', 'carousel' ];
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
				'label' => esc_html__( 'Awards', 'bdevs-elementor' ),
			]
		);	

		$this->add_control(
	        'shape_image',
	        [
	            'label' => esc_html__( 'Shape Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
	        'title',
	        [
	            'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Title', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
           'text_underline',
           [
               'label' => esc_html__( 'Text Underline', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Underline', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      	);

      	$this->add_control(
	         'description',
	         [
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your short description here.', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
           'count',
           [
               'label' => esc_html__( 'Count', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( '58', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      	);

      	$this->add_control(
           'suffix',
           [
               'label' => esc_html__( 'Suffix', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( '+', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      	);

      	$this->add_control(
           'info_text',
           [
               'label' => esc_html__( 'Info Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'default' => esc_html__( 'Info Text', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      	);

		$this->end_controls_section();

		$this->start_controls_section(
		    'section_awards',
		    [
		        'label' => esc_html__( 'Awards List', 'bdevs-elementor' ),
		    ]
		);

		$this->add_control(
		    'tabs',
		    [
		        'label' => esc_html__( 'Awards List', 'bdevs-elementor' ),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => [
		            [
		                'name' => 'award_image',
		                'label' => esc_html__( 'Award Logo', 'bdevs-elementor' ),
		                'type' => \Elementor\Controls_Manager::MEDIA,
		                'default'     => esc_html__( '' , 'bdevs-elementor' ),
		            ],
		            [
		                'name' => 'award_title',
		                'label' => esc_html__( 'Award Title', 'bdevs-elementor' ),
		                'type' => \Elementor\Controls_Manager::TEXT,
		                'default' => 'Best campaign events',
		                'label_block' => true,
		            ],
		            [
		                'name' => 'award_year',
		                'label' => esc_html__( 'Award Year', 'bdevs-elementor' ),
		                'type' => \Elementor\Controls_Manager::TEXT,
		                'default' => '2002',
		                'label_block' => true,
		            ],
		        ],
		        'title_field' => '{{{ award_title }}}',
		    ]
		);

		$this->end_controls_section();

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
				'description'  => 'Use align to match po
				sition',
				'default'      => 'left',
			]
		);

		$this->end_controls_section();

	}

	public function render() {

		$settings  = $this->get_settings_for_display();
		extract($settings);
		?>
		<div class="tp-awards-area pt-135">
         	<div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-xl-6 col-lg-5">
	                  <div class="pb-55 tp-service-section-title p-relative counter-style-01 z-index-1" data-anime='{ "el": "childs", "rotateZ": [5, 0], "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['shape_image']['url'])): ?>
	                     <img class="tp-awards-crt-map" src="<?php echo esc_url($settings['shape_image']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="tp-ff-open fw-600 fs-18 tp-text-theme-4 mb-15 d-inline-block"><?php echo wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <h2 class="tp-ff-libre fs-40 ls-m-1 tp-text-common-black-2 mb-60"><?php echo wp_kses_post($settings['title']); ?> 
	                     	<?php if (!empty($settings['text_underline'])): ?>
	                        <span class="title-underline">
	                           <?php echo wp_kses_post($settings['text_underline']); ?>
	                           <svg width="145" height="15" viewBox="0 0 145 15" fill="none" xmlns="http://www.w3.org/2000/svg">
	                              <path fill-rule="evenodd" clip-rule="evenodd" d="M0.264924 14.9966C47.4457 4.3766 94.9821 3.22026 141.797 9.81808C142.726 9.94945 144.108 8.81146 144.223 7.05592C144.34 5.26818 143.044 3.86426 142.112 3.71676C94.9457 -3.7761 47.5923 0.255328 0.190245 14.0472C-0.111048 14.1352 -0.0307319 15.0634 0.264924 14.9966Z" fill="#FCB006" />
	                           </svg>
	                        </span>
	                        <?php endif; ?>
	                     </h2>
	                     <div class="d-inline-block p-relative">
	                     	<?php if (!empty($settings['count'])): ?>
	                        <span class="fw-700 tp-awards-crt-counter lh-1 ls-0 vertical-counter mb-0 d-inline-flex tp-ff-libre tp-text-common-yellow" data-to="<?php echo wp_kses_post($settings['count']); ?>"></span>
	                        <?php endif; ?>
	                        <span class="tp-awards-crt-plus p-absolute fw-600 fs-30 tp-text-common-black-2"><?php echo wp_kses_post($settings['suffix']); ?></span>
	                     </div>
	                     <?php if (!empty($settings['info_text'])): ?>
	                     <p class="tp-ff-open ls-m-1 tp-text-grey-4 mb-0"><?php echo wp_kses_post($settings['info_text']); ?></p>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-xl-6 col-lg-7">
	                  <div class="tp-awards-crt-right-content pt-30 mb-30" data-anime='{ "el": "childs", "rotateZ": [5, 0], "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['description'])): ?>
	                     <p class="tp-ff-open tp-text-grey-4 lh-30 mb-65"><?php echo wp_kses_post($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <div class="tp-awards-crt-inner">
	                        <div class="row gx-0 overflow-hidden">
	                        	<?php  
				               		foreach ($settings['tabs'] as $item) :
				               ?>
	                           <div class="col-lg-4 col-md-4">
	                              <div class="tp-awards-crt-item text-center">
	                              	 <?php if (!empty($item['award_image']['url'])) : ?>
	                                 <img class="mb-10" src="<?php echo esc_url($item['award_image']['url']); ?>" alt="">
	                                 <?php endif; ?>
	                                 <p class="tp-ff-open fw-600 fs-16 ls-m-2 tp-text-grey-4 mb-0"><?php print wp_kses_post($item['award_title']); ?></p>
	                                 <span class="tp-ff-open fw-600 fs-14 tp-text-theme-4"><?php print wp_kses_post($item['award_year']); ?></span>
	                              </div>
	                           </div>
	                           <?php endforeach; ?>
	                        </div>
	                     </div>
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