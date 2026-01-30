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
class BdevsFormMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-form-medical';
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
		return __( 'Form Medical', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Form widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Form widget belongs to.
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
		return [ 'form' ];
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
				'label' => esc_html__( 'Contact Form', 'Bdevs-elementor' ),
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
				'condition' => [
                    'chose_style' => ['style_2']
                ],
			]
		);

		$this->add_control(
			'form_title',
			[
				'label'       => __( 'Form Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Form Title', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'shortcode',
			[
				'label'   => esc_html__( 'Contact Form', 'bdevs-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => [ 'active' => true ],
				'default'		=> __('Contact Form', 'bdevs-elementor'),
				'description' => esc_html__( 'Add your contact form here', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Portfolio', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_1']
                ],
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'    => 'tab_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
				],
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-contact-area p-relative">
	        <div class="fix">
	            <div class="container-fluid p-0">
	               <div class="row">
	                  <div class="col-12">
	                     <div class="swiper-container tp-contact-med-slide-active">
	                        <div class="swiper-wrapper">
	                           <?php foreach ($settings['tabs'] as $item) : ?>
	                           <div class="swiper-slide">
	                              <div class="tp-contact-med-thumb tp-img-hover fix p-relative tp-round-10">
	                                 <img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo esc_url($item['tab_image']['url']); ?>" alt="contact">
	                              </div>
	                           </div>
	                           <?php endforeach; ?>
	                        </div>
	                     </div>
	                  </div>
	               </div>
	            </div>
	         </div>
	         <div class="tp-service-cpr-contact tp-contact-med-form text-center tp-round-10">
	         	<?php if (!empty($settings['form_title'])): ?>
	            <h4 class="tp-ff-poppins fw-600 fs-20 ls-m-2 tp-text-common-black-4 mb-25"><?php print wp_kses_post($settings['form_title']); ?></h4>
	            <?php endif; ?>
	            <div class="tp-footer-cpr-form">
	               <?php print do_shortcode(html_entity_decode( $settings['shortcode'] )); ?>
	            </div>
	        </div>
	    </div>
		<?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
				var swiper_2 = new Swiper(".tp-contact-med-slide-active", {
					spaceBetween: 5,
					speed:1000,
					loop: true,
					autoplay:true,
					breakpoints: {
						'1400': {
							slidesPerView: 4,
						},
						'1200': {
							slidesPerView: 3,
						},
						'991': {
							slidesPerView: 2,
						},
						'768': {
							slidesPerView: 2,
						},
						'576': {
							slidesPerView: 1,
						},
						'0': {
							slidesPerView: 1,
						},
					},
				});
			</script>
		<?php }  ?>
		<?php elseif( $chose_style == 'style_2' ): ?>
		<div class="tp-apoinment-form-area tp-bg-grey-10 pb-90">
         <div class="container container-1230">
            <div class="row gx-24">
               <?php if (!empty($settings['form_title'])): ?>
               <div class="col-lg-12">
                  <div class="tp-apoinment-med-title text-center pt-135" data-anime='{"el": "childs", "translateY": [15, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="tp-ff-poppins fs-50 fs-xs-35 ls-m-2 tp-text-common-black-4 mb-50"><?php print wp_kses_post($settings['form_title']); ?></h2>
                  </div>
               </div>
               <?php endif; ?>
               <div class="col-lg-7"  data-anime='{ "translateX": [-50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                  <div class="tp-service-digi-dt-form tp-apoinment-form mb-40 mr-35">
                     <?php print do_shortcode(html_entity_decode( $settings['shortcode'] )); ?>
                  </div>
               </div>
               <?php if (!empty($settings['featured_image']['url'])): ?>
               <div class="col-lg-5"  data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                  <div class="tp-apoinment-form-thumb ml-45">
                     <img class="w-100 tp-round-6" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
                  </div>
               </div>
               <?php endif; ?>
            </div>
         </div>
      </div>
		<?php endif; ?>
	<?php
	}

}