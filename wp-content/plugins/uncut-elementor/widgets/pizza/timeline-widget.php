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
class BdevsTimelinePizza extends \Elementor\Widget_Base {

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
		return 'bdevs-timeline-pizza';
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
		return __( 'Timeline Pizza', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Timeline widget icon.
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
	 * Retrieve the list of categories the Bdevs Timeline widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'pizza-elementor' ];
	}

	public function get_keywords() {
		return [ 'Timeline' ];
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
				'label' => esc_html__( 'Timeline', 'bdevs-elementor' ),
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
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
					[
						'name'    => 'featured_image_1',
						'label'   => esc_html__( 'Featured Image 1', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                    [
                        'name' => 'year_1',
                        'label' => esc_html__( 'Year 1', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '1990',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'title_1',
                        'label' => esc_html__( 'Title 1', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title 1',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'description_1',
                        'label' => esc_html__( 'Description 1', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Description 1',
                        'label_block' => true,
                    ],

                    [
						'name'    => 'featured_image_2',
						'label'   => esc_html__( 'Featured Image 2', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                    [
                        'name' => 'year_2',
                        'label' => esc_html__( 'Year 2', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '1990',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'title_2',
                        'label' => esc_html__( 'Title 2', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title 2',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'description_2',
                        'label' => esc_html__( 'Description 2', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Description 2',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title_1 }}}',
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
		<div class="tp-history-pizza-area pt-165 pb-160 fix">
	         <div class="container">
	            <div class="row">
	               <?php if (!empty($settings['title'])): ?>
	               <div class="col-12">
	                  <div class="tp-pizza-title-wrap text-center mb-90" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2"><?php print wp_kses_post($settings['title']); ?></h2>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <div class="col-lg-12">
	                  <div class="swiper-container tp-history-pizza-slider-active tp-cursor-point-area">
	                     <div class="swiper-wrapper slide-transtion">
	                     	<?php
                                foreach ( $settings['tabs'] as $item ) : 
                           	?>
	                        <div class="swiper-slide">
	                           <div class="tp-history-pizza-wrap">
	                              <div class="row align-items-end">
	                                 <div class="col-6">
	                                    <div class="tp-history-pizza-thumb p-relative pb-65">
	                                       <?php if (!empty($item['featured_image_1']['url'])): ?>
	                                       <img class="tp-round-6 p-relative z-index-1" src="<?php print wp_kses_post($item['featured_image_1']['url']); ?>" alt="">
	                                       <?php endif; ?>
	                                       <span class="border"></span>
	                                       <span class="border border-rounded"></span>
	                                    </div>
	                                 </div>
	                                 <div class="col-6">
	                                    <div class="tp-history-pizza-cntent text-center pb-65">
	                                       <?php if (!empty($item['year_1'])): ?>
	                                       <h3 class="tp-ff-staat fw-400 fs-60 ls-2 tp-text-theme-5"><?php print wp_kses_post($item['year_1']); ?></h3>
	                                       <?php endif; ?>
	                                       <?php if (!empty($item['title_1'])): ?>
	                                       <h5 class="tp-ff-roboto fw-500 fs-26 tp-text-common-black-2 mb-10"><?php print wp_kses_post($item['title_1']); ?></h5>
	                                       <?php endif; ?>
	                                       <?php if (!empty($item['description_1'])): ?>
	                                       <p class="tp-ff-roboto tp-text-grey-4 mb-0"><?php print wp_kses_post($item['description_1']); ?></p>
	                                       <?php endif; ?>
	                                    </div>
	                                 </div>
	                              </div>
	                              <div class="tp-history-pizza-border"></div>
	                              <div class="row align-items-start">
	                                 <div class="col-6">
	                                    <div class="tp-history-pizza-cntent text-center pt-65">
	                                       <?php if (!empty($item['year_2'])): ?>
	                                       <h3 class="tp-ff-staat fw-400 fs-60 ls-2 tp-text-theme-5"><?php print wp_kses_post($item['year_2']); ?></h3>
	                                       <?php endif; ?>
	                                       <?php if (!empty($item['title_2'])): ?>
	                                       <h5 class="tp-ff-roboto fw-500 fs-26 tp-text-common-black-2 mb-10"><?php print wp_kses_post($item['title_2']); ?></h5>
	                                       <?php endif; ?>
	                                       <?php if (!empty($item['description_2'])): ?>
	                                       <p class="tp-ff-roboto tp-text-grey-4 mb-0"><?php print wp_kses_post($item['description_2']); ?></p>
	                                       <?php endif; ?>
	                                    </div>
	                                 </div>
	                                 <div class="col-6">
	                                    <div class="tp-history-pizza-thumb thumb-2 p-relative pt-65">
	                                       <?php if (!empty($item['featured_image_2']['url'])): ?>
	                                       <img class="tp-round-6 p-relative z-index-1" src="<?php print wp_kses_post($item['featured_image_2']['url']); ?>" alt="">
	                                       <?php endif; ?>
	                                       <span class="border"></span>
	                                       <span class="border border-rounded"></span>
	                                    </div>
	                                 </div>
	                              </div>
	                           </div>
	                        </div>
	                        <?php endforeach; ?>
	                     </div>
	                  </div>
	               </div>
	            </div>
	         </div>
	      </div>
	    <?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
			var tp_brand_slide = new Swiper(".tp-history-pizza-slider-active", {
		        loop: true,
		        freemode: true,
		        slidesPerView: 'auto',
		        spaceBetween: 0,
		        centeredSlides: true,
		        allowTouchMove: false,
		        speed: 4000,
		        autoplay: {
		            delay: 1,
		            disableOnInteraction: true,
		        },
		    });
		</script>
	  	<?php }  ?>
	<?php
	}

}