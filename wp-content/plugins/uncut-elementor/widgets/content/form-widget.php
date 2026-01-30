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
class BdevsFormContent extends \Elementor\Widget_Base {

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
		return 'bdevs-form-content';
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
		return __( 'Form Content Single', 'bdevs-elementor' );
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
		return [ 'content-elementor' ];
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
					'style_1' => esc_html__( 'IT Solution', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Corporate', 'bdevs-elementor' ),
					'style_3' => esc_html__( 'Digital', 'bdevs-elementor' ),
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
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
				'label_block' => true,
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
		<div class="tp-service-cpr-contact-wrap">
           <div class="row gx-24">
           	  <?php if (!empty($settings['featured_image']['url'])): ?>
              <div class="col-xl-6 col-lg-12 col-md-6 mb-30">
                 <div class="tp-service-cpr-contact-thumb h-100">
                    <img class="tp-round-4 h-100 w-100" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
                 </div>
              </div>
              <?php endif; ?>
              <div class="col-xl-6 col-lg-12 col-md-6">
                 <div class="tp-service-cpr-contact tp-round-4 mb-30">
                 	<?php if (!empty($settings['title'])): ?>
                    <h4 class="tp-ff-grotesk fs-26 ls-m-3 tp-common-black mb-5"><?php print wp_kses_post($settings['title']); ?></h4>
                    <?php endif; ?>
                    <?php if (!empty($settings['subtitle'])): ?>
                    <p class="tp-ff-inter fs-17 ls-m-2 tp-text-grey-4 mb-30"><?php print wp_kses_post($settings['subtitle']); ?></p>
                    <?php endif; ?>
                    <div class="tp-footer-cpr-form">
                       <?php print do_shortcode(html_entity_decode( $settings['shortcode'] )); ?>
                    </div>
                 </div>
              </div>
           </div>
        </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-service-cpr-contact-wrap">
        	<div class="row">
        	  <?php if (!empty($settings['featured_image']['url'])): ?>
           <div class="col-xl-6 col-lg-12 col-md-6 mb-30">
              <div class="tp-service-cpr-contact-thumb h-100">
                 <img class="tp-round-10 h-100 w-100" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
              </div>
           </div>
           <?php endif; ?>
           <div class="col-xl-6 col-lg-12 col-md-6">
              <div class="tp-service-cpr-contact tp-round-10 mb-30">
              	<?php if (!empty($settings['title'])): ?>
                 <h4 class="tp-ff-jakarta fw-600 fs-26 ls-m-2 tp-common-black-3 mb-5"><?php print wp_kses_post($settings['title']); ?></h4>
                 <?php endif; ?>
                 <?php if (!empty($settings['subtitle'])): ?>
                 <p class="tp-ff-jakarta fs-17 ls-m-2 tp-text-grey-3 mb-30"><?php print wp_kses_post($settings['subtitle']); ?></p>
                 <?php endif; ?>
                 <div class="tp-footer-cpr-form">
                    <?php print do_shortcode(html_entity_decode( $settings['shortcode'] )); ?>
                 </div>
              </div>
           </div>
        </div>
     </div>
     <?php elseif( $chose_style == 'style_3' ): ?>
     	<div class="tp-service-digi-dt-form">
         <h2 class="mb-30"><?php print wp_kses_post($settings['title']); ?></h2>
         <?php print do_shortcode(html_entity_decode( $settings['shortcode'] )); ?>
      </div>
      <?php endif; ?>
		<?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
			</script>
		<?php }  ?>
	<?php
	}

}