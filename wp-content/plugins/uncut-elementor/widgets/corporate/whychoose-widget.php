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
class BdevsWhyChooseCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-whychoose-corporate';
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
		return __( 'Why Choose Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
	}

	public function get_keywords() {
		return [ 'whychoose' ];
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
				'label' => esc_html__( 'Why Choose', 'bdevs-elementor' ),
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
	        'progress_bar_title',
	        [
	            'label' => esc_html__( 'Progress Bar Title', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Progress Bar Title', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
			'count',
			[
				'label'       => __( 'Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('93', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

	    $this->add_control(
			'shape_image',
			[
				'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_text',
			[
				'label'       => __( 'Shape Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Text', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading2',
			[
				'label' => esc_html__( 'Feature List', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'tabs',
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

		$this->add_control(
			'show_progress_bar',
			[
				'label'   => esc_html__( 'Show Progress Bar', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

	}

	public function render() {
		$settings  = $this->get_settings_for_display();
		extract($settings); ?>
		<div class="tp-chose-area pt-140 pb-110 fix p-relative">
	         <div class="container container-1230">
	            <div class="row">
	               <div class="col-lg-7">
	                  <div class="tp-service-title-wrap mb-65" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])) : ?>
	                     <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-jakarta fs-58 fs-lg-47 fs-xs-35 lh-1 ls-m-4 tp-text-common-black-3"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	            <div class="row">
	            	<?php if (!empty($settings['featured_image_1']['url'])): ?>
	               <div class="col-lg-5 col-md-6">
	                  <div class="tp-chose-cpr-thumb mb-30">
	                     <div class="atropos" data-atropos>
	                        <div class="atropos-scale">
	                            <div class="atropos-rotate">
	                                <div class="atropos-inner">
	                                    <div data-atropos-offset="-5">
	                                       <img class="tp-round-6 w-100" src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="thumb">
	                                    </div>
	                                </div> 
	                            </div>
	                        </div>
	                    </div>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <div class="col-lg-4 col-md-6 align-items-end d-flex">
	                  <div class="tp-chose-cpr-content counter-style-01 ml-100 mb-55" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	<?php if ( $settings['show_progress_bar'] ) : ?>
	                     <div class="d-inline-block">
	                        <span class="fw-600 lh-110-per vertical-counter tp-text-common-black-3 ls-m-4 d-inline-flex fs-80 fs-sm-50 tp-ff-jakarta mb-5" data-text="%" data-to="<?php print wp_kses_post($settings['count']); ?>"></span>
	                     </div>
	                     <?php if (!empty($settings['progress_bar_title'])) : ?>
	                     <p class="tp-ff-jakarta fw-600 fs-22 lh-28 tp-text-common-black-3 mb-35"><?php print wp_kses_post($settings['progress_bar_title']); ?></p>
	                 	 <?php endif; ?>
	                     <div class="tp-about-progress tp-about-progress-purple mb-50">
	                        <div class="progress-bar "  role="progressbar" aria-valuenow="<?php print wp_kses_post($settings['count']); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Value for results"></div>
	                     </div>
	                    <?php endif; ?>
	                     <div class="tp-about-cpr-feature-list">
	                        <ul>
	                        	<?php 	
						            foreach ( $settings['tabs'] as $item ) : 
							   	?>
	                           	<li>
	                              <span>
	                                 <svg width="12" height="9" viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M10.9998 1L4.12482 7.875L0.999817 4.75" stroke="#AA3FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                              <?php print wp_kses_post($item['title']); ?>
	                           	</li>
	                       		<?php endforeach; ?>
	                        </ul>
	                     </div>
	                  </div>
	               </div>
	               <?php if (!empty($settings['featured_image_2']['url'])): ?>
	               <div class="col-lg-3 col-md-6">
	                  <div class="tp-chose-cpr-chart mb-30">
	                     <img class="w-100" src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="chart">
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	         </div>
	         <div class="tp-chose-cpr-big-text text-center p-absolute">
	         	<?php if (!empty($settings['shape_image']['url'])): ?>
	            <img  data-parallax='{"x": 100, "smoothness": 30}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
	            <?php endif; ?>
	            <?php if (!empty($settings['shape_text'])) : ?>
	            <h2  data-parallax='{"x": -200, "smoothness": 30}' class="tp-ff-jakarta ls-m-4"><?php print wp_kses_post($settings['shape_text']); ?></h2>
	            <?php endif; ?>
	         </div>
	      </div>
	<?php
	}

}