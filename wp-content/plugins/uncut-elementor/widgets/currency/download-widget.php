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
class BdevsDownloadCurrency extends \Elementor\Widget_Base {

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
		return 'bdevs-download-currency';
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
		return __( 'Download Currency', 'bdevs-elementor' );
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
		return 'eicon-download-button';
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
		return [ 'download-elementor' ];
	}

	public function get_keywords() {
		return [ 'download' ];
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
				'label' => esc_html__( 'Download', 'bdevs-elementor' ),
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
	         'description',
	         [
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your short description here.', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
			'btn1_image',
			[
				'label'   => esc_html__( 'Button 1 Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

	    $this->add_control(
	         'btn1_subtitle',
	         [
	            'label'       => __( 'Button 1 Subtitle', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('GET IT ON', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
	         'btn1_title',
	         [
	            'label'       => __( 'Button 1 Title', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('Google Play', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
           'btn1_link',
           [
               'label' => esc_html__( 'Button 1 Link', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
           ]
       	);

       	$this->add_control(
			'btn2_image',
			[
				'label'   => esc_html__( 'Button 2 Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

       	$this->add_control(
	         'btn2_subtitle',
	         [
	            'label'       => __( 'Button 2 Subtitle', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('GET IT ON', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
	         'btn2_title',
	         [
	            'label'       => __( 'Button 2 Title', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('App Store', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
           'btn2_link',
           [
               'label' => esc_html__( 'Button 2 Link', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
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
		<div class="tp-apps-area tp-currency-bg pt-190 pb-140 p-relative">
			<?php if (!empty($settings['shape_image']['url'])): ?>
            <span class="tp-testimonial-cpc-sideshape apps d-none d-xl-block"></span>
            <img class="tp-feature-cpc-coin apps p-absolute d-none d-xl-block" data-parallax='{"y": 300, "smoothness": 30}' src="<?php echo esc_url($settings['shape_image']['url']); ?>" alt="">
            <?php endif; ?>
            <div class="container container-1230">
               <div class="row gx-24 align-items-center">
                  <div class="col-lg-6">
                     <div class="tp-apps-cpc-thumb mb-30">
                     	<?php if (!empty($settings['featured_image']['url'])): ?>
                        <img data-parallax='{"y": -80, "smoothness": 20}' src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="">
                        <?php endif; ?>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="tp-about-cpc-content mb-20" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     	<?php if (!empty($settings['subtitle'])) : ?>
                        <span class="tp-section-cpc-subtitle tp-round-4 mb-20 tp-ff-poppins fw-600 tp-text-common-greyish d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])) : ?>
                        <h2 class="tp-ff-poppins tp-text-common-white fs-50 fs-lg-45 fw-600 ls-m-2 mb-20"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($settings['description'])) : ?>
                        <p class="tp-text-rgba-3 tp-ff-roboto ls-0 lh-30 mb-50"><?php print wp_kses_post($settings['description']); ?></p>
                        <?php endif; ?>
                        <div class="d-flex align-items-center flex-wrap">
                           <?php if (!empty($settings['btn1_subtitle']) || !empty($settings['btn1_title'])) : ?>
                           <div class="tp-apps-cpc-item tp-round-4 mb-10 d-inline-block mr-20">
                              <a href="<?php print wp_kses_post($settings['btn1_link']); ?>" class="d-flex align-items-center">
                                 <?php if (!empty($settings['btn1_image']['url'])): ?>
                                 <img class="mr-15" src="<?php echo esc_url($settings['btn1_image']['url']); ?>" alt="">
                                 <?php endif; ?>
                                 <div>
                                    <span class="tp-ff-poppins fw-500 tp-text-rgba-3"><?php print wp_kses_post($settings['btn1_subtitle']); ?></span>
                                    <h5 class="mb-0 tp-ff-poppins fw-500 fs-22 tp-text-common-white"><?php print wp_kses_post($settings['btn1_title']); ?></h5>
                                 </div>
                              </a>
                           </div>
                           <?php endif; ?>
                           <?php if (!empty($settings['btn2_subtitle']) || !empty($settings['btn2_title'])) : ?>
                           <div class="tp-apps-cpc-item mb-10 tp-round-4 d-inline-block">
                              <a href="<?php print wp_kses_post($settings['btn2_link']); ?>" class="d-flex align-items-center">
                              	 <?php if (!empty($settings['btn2_image']['url'])): ?>
                                 <img class="mr-15" src="<?php echo esc_url($settings['btn2_image']['url']); ?>" alt="">
                                 <?php endif; ?>
                                 <div>
                                    <span class="tp-ff-poppins fw-500 tp-text-rgba-3"><?php print wp_kses_post($settings['btn2_subtitle']); ?></span>
                                    <h5 class="mb-0 tp-ff-poppins fw-500 fs-22 tp-text-common-white"><?php print wp_kses_post($settings['btn2_title']); ?></h5>
                                 </div>
                              </a>
                           </div>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
        </div>
	<?php
	}

}