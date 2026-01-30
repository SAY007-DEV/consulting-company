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
class BdevsBannerMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-banner-medical';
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
		return __( 'Banner Medical', 'bdevs-elementor' );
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
		return [ 'medical-elementor' ];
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
					'style_4' => esc_html__( 'Style 4', 'bdevs-elementor' ),
					'style_5' => esc_html__( 'Style 5', 'bdevs-elementor' ),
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
		<div class="tp-breadcrumb-area tp-breadcrumb-med-spacing tp-breadcrumb-med-bg p-relative">
			 <?php if (!empty($settings['shape_image']['url'])): ?>
	         <img class="tp-breadcrumb-med-shape p-absolute" data-parallax='{"y": 100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="shape">
	         <?php endif; ?>
	         <div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-12">
	                  <div  data-anime='{"el": "childs", "translateY": [15, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="fw-600 fs-50 fs-sm-40 ls-m-4 tp-ff-poppins tp-text-common-black-4"><?php print esc_html($settings['title']); ?></h2>
	                  </div>
	               </div>
	            </div>
	         </div>
      	</div>
      	<?php elseif( $chose_style == 'style_2' ): ?>
      	<div class="tp-breadcrumb-area tp-breadcrumb-med-bg p-relative fix">
		    <div class="container container-1230">
		        <div class="row gx-24 align-items-end">
		           <div class="col-lg-6">
		              <div class="tp-breadcrumb-med-spacing-2" data-anime='{"el": "childs", "translateY": [15, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
		                 <h2 class="fw-600 fs-50 fs-sm-40 ls-m-4 tp-ff-poppins tp-text-common-black-4"><?php print esc_html($settings['title']); ?></h2>
		              </div>
		           </div>
		           <div class="col-lg-6">
		              <div class="tp-breadcrumb-med-thumb-2 text-end p-relative">
		              	 <?php if (!empty($settings['featured_image']['url'])): ?>
		                 <img data-parallax='{"y": 150, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
		                 <?php endif; ?>
		                 <?php if (!empty($settings['shape_image']['url'])): ?>
		                 <img class="tp-breadcrumb-med-3-shape p-absolute updown" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
		                 <?php endif; ?>
		              </div>
		           </div>
		        </div>
		    </div>
	  	</div>
	  	<?php elseif( $chose_style == 'style_3' ): ?>
	  	<div class="tp-breadcrumb-area fix tp-breadcrumb-med-bg p-relative z-index-1">
	        <div class="container container-1230">
	            <div class="row gx-24 align-items-end">
	               <div class="col-lg-6">
	                  <div class="tp-breadcrumb-med-spacing-2" data-anime='{"el": "childs", "translateY": [15, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="fw-600 fs-50 fs-sm-40 ls-m-4 tp-ff-poppins tp-text-common-black-4"><?php print esc_html($settings['title']); ?></h2>
	                  </div>
	               </div>
	               <?php if (!empty($settings['featured_image']['url'])): ?>
	               <div class="col-lg-6">
	                  <div class="tp-breadcrumb-med-thumb-3 text-end z-index-1 p-absolute" data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                     <img src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	        </div>
	     </div>
	    <?php elseif( $chose_style == 'style_4' ): ?>
	    <div class="tp-breadcrumb-area fix tp-breadcrumb-med-bg p-relative z-index-1 fix">
	        <div class="container container-1230">
	            <div class="row gx-24 align-items-end">
	               <div class="col-lg-6">
	                  <div class="tp-breadcrumb-med-spacing-2" data-anime='{"el": "childs", "translateY": [15, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="fw-600 fs-50 fs-sm-40 ls-m-4 tp-ff-poppins tp-text-common-black-4"><?php print esc_html($settings['title']); ?></h2>
	                  </div>
	               </div>
	               <?php if (!empty($settings['featured_image']['url'])): ?>
	               <div class="col-lg-6">
	                  <div class="tp-breadcrumb-med-thumb-4 text-end">
	                     <img data-parallax='{"y": 150, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	        </div>
	    </div>
	    <?php elseif( $chose_style == 'style_5' ): ?>
	    <div class="tp-breadcrumb-area fix tp-breadcrumb-med-bg p-relative z-index-1">
	        <div class="container container-1230">
	            <div class="row gx-24 align-items-end">
	               <div class="col-lg-6">
	                  <div class="tp-breadcrumb-med-spacing-2 p-relative z-index-10" data-anime='{"el": "childs", "translateY": [15, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="fw-600 fs-50 fs-sm-40 ls-m-4 tp-ff-poppins tp-text-common-black-4"><?php print esc_html($settings['title']); ?></h2>
	                  </div>
	               </div>
	               <?php if (!empty($settings['featured_image']['url'])): ?>
	               <div class="col-lg-6">
	                  <div class="tp-breadcrumb-med-thumb-5 text-end" data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                     <img src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
	                  </div>
	               </div>
	               <?php endif; ?>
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