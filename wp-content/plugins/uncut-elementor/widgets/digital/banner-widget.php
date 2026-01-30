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
class BdevsBannerDigital extends \Elementor\Widget_Base {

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
		return 'bdevs-banner-digital';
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
		return __( 'Banner Digital', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Banner widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-banner';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Banner widget belongs to.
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
		return [ 'banner', 'carousel' ];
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
				'label' => esc_html__( 'Banner', 'bdevs-elementor' ),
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
	               'style_3' => esc_html__( 'Style 3', 'bdevs-elementor' ),
	            ],
	            'default'   => 'style_1',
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
				'description'  => 'Use align to match position',
				'default'      => 'left',
			]
		);

		$this->end_controls_section();

	}

	public function render() {

		$settings  = $this->get_settings_for_display();
		extract($settings);
		?>
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-breadcrumb-area tp-breadcrumb-digi-space-2 tp-bg-common-fruit p-relative">
			 <?php if (!empty($settings['shape_image_1']['url'])): ?>
	         <img class="tp-breadcrumb-digi-shape p-absolute"  data-parallax='{"y": -100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="shape">
	         <?php endif; ?>
	         <?php if (!empty($settings['shape_image_2']['url'])): ?>
	         <img class="tp-breadcrumb-digi-shape-2 p-absolute"  data-parallax='{"x": -100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="shape">
	         <?php endif; ?>
	         <div class="container">
	            <div class="row align-items-center">
	               <div class="col-lg-12">
	                  <div class="tp-breadcrumb-title-wrap text-center mb-20" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="tp-digi-section-subtitle mb-20 fw-500 tp-text-common-black"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <h2 class="fs-60 fs-md-50 lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
	                  </div>
	               </div>
	            </div>
	        </div>
	    </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-hero-area tp-hero-digi-bg-2 tp-hero-digi-space-4 p-relative fix">
	    	 <?php if (!empty($settings['shape_image_1']['url'])): ?>
	         <img class="tp-hero-digi-top-shape d-none d-lg-block moving-2" data-parallax='{"y": -100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
	         <?php endif; ?>
	         <?php if (!empty($settings['shape_image_2']['url'])): ?>
	         <img class="tp-hero-digi-top-shape-2 p-absolute d-none d-lg-block updown" data-parallax='{"y": -100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
	         <?php endif; ?>
	         <div class="container">
	            <div class="row align-items-center">
	               <div class="col-lg-12">
	                  <div class="tp-hero-digi-content-2 text-center" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <div class="d-block">
	                        <span class="tp-digi-section-subtitle mb-20 fw-500 tp-text-common-black"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     </div>
	                     <?php endif; ?>
	                     <h2 class="lh-1 fs-60 fs-lg-43 fs-xs-40 mb-40"><?php print wp_kses_post($settings['title']); ?></h2>
	                  </div>
	               </div>
	            </div>
	         </div>
	    </div>
	    <?php elseif( $chose_style == 'style_3' ): ?>
	    <div class="tp-breadcrumb-area scene tp-breadcrumb-digi-space-2 tp-bg-common-fruit p-relative">
	    	<?php if (!empty($settings['shape_image_1']['url'])): ?>
	        <div class="tp-breadcrumb-digi-shape-3 p-absolute d-none d-sm-block">
	            <img class="layer" data-depth="0.2" src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
	        </div>
	        <?php endif; ?>
	        <?php if (!empty($settings['shape_image_2']['url'])): ?>
	        <div class="tp-breadcrumb-digi-shape-2 p-absolute mb-55 d-none d-sm-block">
	            <img class="layer p-relative" data-depth="0.2" src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
	        </div>
	        <?php endif; ?>
	        <div class="container">
	            <div class="row align-items-center">
	               <div class="col-lg-12">
	                  <div class="tp-breadcrumb-title-wrap text-center mb-20"  data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="tp-digi-section-subtitle mb-20 fw-500 tp-text-common-black"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <h2 class="fs-60 fs-md-50 lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
	                  </div>
	               </div>
	            </div>
	        </div>
	    </div>
	    <?php endif; ?>
      	<?php if (is_admin())
	  	{ ?>
			<script type="text/javascript">
				$("[data-background]").each(function (){
				    $(this).css("background-image","url(" + $(this).attr("data-background") + ")");
				});
			</script>
	  	<?php }  ?>
	<?php
	}

}