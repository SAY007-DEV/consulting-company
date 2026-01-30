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
class BdevsVideoITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-video-it-solution';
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
		return __( 'Video IT Solution', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Video widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-play';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Video widget belongs to.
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
		return [ 'video' ];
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
				'label' => esc_html__( 'Video', 'Bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'bg_image',
			[
				'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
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
			'big_text',
			[
				'label'       => __( 'Big Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Solutions', 'bdevs-elementor'),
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
			'video',
			[
				'label'       => __( 'URL Video', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
				'label_block' => true,
			]
		);

		$this->add_control(
			'video_subtitle',
			[
				'label'       => __( 'Video Subtitle', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Click to watch', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'video_title',
			[
				'label'       => __( 'Video Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('See how it works', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		/** 
		*	Layout section 
		**/
		$this->start_controls_section(
			'section_content_layout',
			[
				'label' => esc_html__( 'Layout', 'Bdevs-elementor' ),
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Alignment', 'Bdevs-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'Bdevs-elementor' ),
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
		<div class="tp-video-area tp-video-it-main bg-position p-relative fix jarallax">
			<div class="jarallax-img" style="background-image: url('<?php echo esc_url($settings['bg_image']['url']); ?>');
				         		background-size: cover;
				    background-repeat: no-repeat;
				    background-position: center center;">
				    </div>
			<?php if (!empty($settings['shape_image']['url'])) : ?>
	        <span class="tp-hero-it-border p-absolute"></span>
	        <span class="tp-hero-it-bigtext tp-ff-grotesk fw-700 p-absolute ls-m-4 m-0" data-parallax='{"x": -100, "smoothness": 20}'><?php print wp_kses_post($settings['big_text']); ?></span>
	        <img class="tp-hero-it-shape p-absolute" data-parallax='{"y": -160, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
	        <?php endif; ?>
	        <div class="container container-1230">
	            <div class="row">
	               <div class="col-lg-7">
	                  <div class="tp-video-cpr-content tp-video-it-content mb-90">
	                  	 <?php if (!empty($settings['title'])) : ?>
	                     <h3 class="tp-ff-grotesk fs-36 ls-m-3 tp-text-common-white lh-117-per mb-20"><?php print wp_kses_post($settings['title']); ?></h3>
	                     <?php endif; ?>
	                     <div class="tp-video-cpr-inner d-flex align-items-center">
	                        <a class="tp-btn-video popup-video d-inline-block text-center mr-15"
	                           href="<?php print wp_kses_post($settings['video']); ?>">
	                           <span class="tp-text-common-white"><i class="fa-sharp fa-solid fa-play"></i></span>
	                        </a>
	                        <div class="d-block">
	                           <?php if (!empty($settings['video_subtitle'])) : ?>
	                           <span class="tp-ff-inter fs-14 ls-0 tp-text-rgba-1 fw-600"><?php print wp_kses_post($settings['video_subtitle']); ?></span>
	                           <?php endif; ?>
	                           <?php if (!empty($settings['video_subtitle'])) : ?>
	                           <h6 class="fs-20 tp-ff-grotesk tp-text-common-white ls-m-2 lh-1 mb-0"><?php print wp_kses_post($settings['video_title']); ?></h6>
	                           <?php endif; ?>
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
				$("[data-background").each(function () {
					$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
				});
			</script>
		<?php }  ?>
	<?php
	}

}