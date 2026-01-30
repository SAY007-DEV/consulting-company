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
class BdevsExperienceMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-experience-medical';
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
		return __( 'Experience Medical', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Experience widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-number-field';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Experience widget belongs to.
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
		return [ 'Experience' ];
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
				'label' => esc_html__( 'Experience', 'bdevs-elementor' ),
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
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
	        'description',
	        [
	            'label' => esc_html__( 'Description', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Write your short description here.', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'text_link',
	        [
	            'label' => esc_html__( 'Text Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Find Your Doctor', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

		$this->add_control(
			'link_text',
			[
				'label'       => __( 'Link Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
			]
		);

		$this->add_control(
	        'count',
	        [
	            'label' => esc_html__( 'Count', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( '9', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'exp_text',
	        [
	            'label' => esc_html__( 'Experience Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Years experience', 'bdevs-elementor' ),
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
		<div class="tp-banner-area pb-140">
	        <div class="container-1230 container">
	            <div class="tp-banner-med-bg bg-position tp-round-10 fix" data-background="<?php echo wp_kses_post($settings['bg_image']['url']); ?>">
	               <div class="row gx-24 align-items-end">
	                  <div class="col-lg-7">
	                     <div class="tp-banner-med-left tp-round-10 ml-80 mr-70 mt-120 mb-120" data-parallax='{"y": -50, "smoothness": 20}'>
	                        <div class="row align-items-center">
	                           <div class="col-lg-5 col-md-5">
	                              <div class="tp-banner-med-experience">
	                              	 <?php if (!empty($settings['count'])): ?>
	                                 <h2 class="tp-ff-jakarta fw-700 ls-m-4"><?php print wp_kses_post($settings['count']); ?></h2>
	                                 <?php endif; ?>
	                                 <?php if (!empty($settings['exp_text'])): ?>
	                                 <span class="tp-ff-poppins fw-500 fs-18 ls-m-1"><?php print wp_kses_post($settings['exp_text']); ?></span>
	                                 <?php endif; ?>
	                              </div>
	                           </div>
	                           <div class="col-lg-7 col-md-7">
	                              <div class="tp-banner-med-para">
	                              	 <?php if (!empty($settings['title'])): ?>
	                                 <h4 class="tp-ff-poppins fw-500 fs-24 ls-m-2 tp-text-common-white mb-20"><?php print wp_kses_post($settings['title']); ?></h4>
	                                 <?php endif; ?>
	                                 <?php if (!empty($settings['description'])): ?>
	                                 <p class="fs-17 tp-ff-poppins mb-30"><?php print wp_kses_post($settings['description']); ?></p>
	                                 <?php endif; ?>
	                                 <?php if (!empty($settings['text_link'])): ?>
	                                 <a href="<?php print wp_kses_post($settings['link_text']); ?>" class="tp-ff-poppins fw-500 ls-m-2 tp-text-common-white hover-text-white"><?php print wp_kses_post($settings['text_link']); ?></a>
	                                 <?php endif; ?>
	                              </div>
	                           </div>
	                        </div>
	                     </div>
	                  </div>
	                  <?php if (!empty($settings['featured_image']['url'])): ?>
	                  <div class="col-lg-5">
	                     <div class="tp-banner-med-right h-100 mr-30">
	                        <img class="w-100" data-parallax='{"y": 100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
	                     </div>
	                  </div>
	                  <?php endif; ?>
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