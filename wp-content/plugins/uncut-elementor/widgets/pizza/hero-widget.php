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
class BdevsHeroPizza extends \Elementor\Widget_Base {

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
		return 'bdevs-hero-pizza';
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
		return __( 'Hero Pizza', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Hero widget icon.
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
	 * Retrieve the list of categories the Bdevs Hero widget belongs to.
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
	        'featured_image',
	        [
	            'label' => esc_html__( 'Featured Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
	        'btn_text',
	        [
	            'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'btn_link',
	        [
	            'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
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
	        'shape_text',
	        [
	            'label' => esc_html__( 'Shape Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Shape Text', 'bdevs-elementor' ),
	            'label_block' => true,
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
			'shape_image_4',
			[
				'label'   => esc_html__( 'Shape Image 4', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_5',
			[
				'label'   => esc_html__( 'Shape Image 5', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
		<div class="tp-hero-area bg-position scene p-relative fix" data-background="<?php echo esc_url($settings['bg_image']['url']); ?>">
			 <?php if (!empty($settings['shape_image_1']['url'])): ?>
	         <img class="tp-hero-pizza-shape-2 p-absolute" data-parallax='{"y": -180, "smoothness": 20}' src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
	         <?php endif; ?>
	         <?php if (!empty($settings['shape_image_2']['url'])): ?>
	         <div class="tp-hero-pizza-shape-5 p-absolute d-none d-xl-block">
	            <span class="layer" data-depth="0.2">
	               <img src="<?php echo esc_url($settings['shape_image_2']['url']); ?>" alt="">
	            </span>
	         </div>
	         <?php endif; ?>
	         <div class="container container-1550">
	            <div class="row gx-24 align-items-end">
	               <div class="col-xxl-6  col-xl-5 col-lg-6">
	                  <div class="tp-hero-pizza-content tp-hero-pizza-spacing ml-160 mr-100" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="tp-ff-staat fw-400 fs-100 fs-md-60 lh-1 tp-text-theme-5 mb-40"><?php echo wp_kses_post($settings['title']); ?></h2>
	                     <?php if (!empty($settings['btn_text'])): ?>
	                     <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text tp-btn-pizza-border fs-18 p-relative tp-round-5 d-inline-block tp-text-common-black-2 hover-text-black fw-400 tp-ff-staat ls-6 lh-1 text-uppercase">
	                        <span class="tp-btn-pizza-xl">
	                           <span class="btn-double-text" data-text="<?php echo wp_kses_post($settings['btn_text']); ?>"><?php echo wp_kses_post($settings['btn_text']); ?></span>
	                        </span>
	                     </a>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-xxl-6 col-xl-7 col-lg-6">
	                  <div class="tp-hero-pizza-thumb text-end p-relative pb-65" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['shape_text'])): ?>
	                     <div class="tp-hero-pizza-round p-absolute z-index-9">
	                        <span class="tp-hero-pizza-round-text layer p-relative text-center rounded-circle tp-bg-common-lime tp-ff-staat fw-400 fs-36 fs-lg-30 lh-1 ls-m-2 tp-text-common-black-2" data-depth="0.2">
	                           <span class="d-inline-block mt-85 ls-4"><?php echo wp_kses_post($settings['shape_text']); ?></span>
	                        </span>
	                     </div>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['featured_image']['url'])): ?>
	                     <img class="tp-hero-pizza-main p-relative z-index-1 tp-round-100" src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_3']['url'])): ?>
	                     <div class="tp-hero-pizza-shape p-absolute">
	                        <img class="layer position-static" data-depth="0.2" src="<?php echo esc_url($settings['shape_image_3']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_4']['url'])): ?>
	                     <div class="tp-hero-pizza-shape-3 p-absolute">
	                        <img  data-parallax='{"x": -180, "smoothness": 20}' src="<?php echo esc_url($settings['shape_image_4']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_5']['url'])): ?>
	                     <div class="tp-hero-pizza-shape-4 p-absolute ">
	                        <span class="layer"  data-depth="0.2">
	                           <img src="<?php echo esc_url($settings['shape_image_5']['url']); ?>" alt="">
	                        </span>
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
		</script>
	  	<?php }  ?>
	<?php
	}

}