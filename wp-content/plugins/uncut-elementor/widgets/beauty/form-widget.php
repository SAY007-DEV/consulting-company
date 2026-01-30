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
class BdevsFormBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-form-beauty';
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
		return __( 'Form Beauty', 'bdevs-elementor' );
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
		return [ 'beauty-elementor' ];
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
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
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
				'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'    => 'tab_image',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
                        'name' => 'contact_label',
                        'label' => esc_html__( 'Contact Label', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'placeholder' => 'Contact Label',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'contact_info',
                        'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'Contact Info',
                    ],
					[
                        'name' => 'contact_link',
                        'label' => esc_html__( 'Link Contact', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'https://your-link.com',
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
		<div class="tp-apoinment-form-area pb-100 pt-140">
	         <div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-xl-5 col-lg-4">
	                  <div class="tp-contact-salon-content mb-30" data-anime='{ "el": "childs", "opacity": [0, 1], "translateY": [30, 0], "duration": 600, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="tp-ff-yeseva fw-400 tp-text-common-sky lh-110-per ls-m-2 fs-50 mb-55"><?php print wp_kses_post($settings['title']); ?> </h2>
	                     <?php
						    $total_items = count($settings['tabs']);
						    foreach ( $settings['tabs'] as $index => $item ) :
						        $class_mb = ($index === $total_items - 1) ? '' : 'mb-20';
						?>
	                     <div class="tp-contact-salon-info d-flex align-items-center <?php echo esc_attr($class_mb); ?>">
	                     	<?php if (!empty($item['tab_image']['url'])) : ?>
	                        <span class="tp-contact-salon-icon text-center rounded-circle d-inline-block mr-20">
	                           <img src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <div>
	                           <span class="tp-ff-roboto fw-600 fs-12 text-uppercase tp-text-grey-11 d-block lh-18"> <?php print wp_kses_post($item['contact_label']); ?></span>
	                           <a href="<?php print wp_kses_post($item['contact_link']); ?>" class="tp-ff-roboto fw-600 fs-16 ls-m-2 tp-text-common-sky hover-text-theme-3"><?php print wp_kses_post($item['contact_info']); ?></a>
	                        </div>
	                     </div>
	                     <?php endforeach; ?>
	                  </div>
	               </div>
	               <div class="col-xl-7 col-lg-8">
	                  <div class="tp-service-digi-dt-form tp-apoinment-form tp-contact-salon-form mb-40 ml-35" data-anime='{ "el": "childs", "opacity": [0, 1], "translateY": [30, 0], "duration": 600, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <?php print do_shortcode(html_entity_decode( $settings['shortcode'] )); ?>
	                  </div>
	               </div>
	            </div>
	         </div>
	    </div>
		<?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
			</script>
		<?php }  ?>
	<?php
	}

}