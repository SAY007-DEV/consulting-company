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
class BdevsFormShowcase extends \Elementor\Widget_Base {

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
		return 'bdevs-form-chowcase';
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
		return __( 'Form Showcase', 'bdevs-elementor' );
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
		return [ 'showcase-carousel-elementor' ];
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

		$this->add_control(
	         'description',
	         [
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your short description here.', 'bdevs-elementor'),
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
	             'label' => esc_html__( 'Social Network', 'bdevs-elementor' ),
	             'type' => Controls_Manager::REPEATER,
	             'fields' => [
	             	[
						'name'        => 'chose_style',
						'label'       => esc_html__( 'Select Style', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( 'Icon Class', 'bdevs-elementor' ),
								'2'  => esc_html__( 'Icon Image', 'bdevs-elementor' ),
							],
							'default'   => '1',
						'label_block' => true,
					],
					[
	                  'name' => 'icon',
	                  'label' => esc_html__( 'Icon Class', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXT,
	                  'default' => 'fa-facebook-f',
	                  'label_block' => true,
	                  'condition' => [
			               'chose_style' => ['1']
			           ],
	               ],
	               [
	                  'name'    => 'icon_image',
	                  'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
	                  'type'    => Controls_Manager::MEDIA,
	                  'dynamic' => [ 'active' => true ],
	                  'default'     => esc_html__( '' , 'bdevs-elementor' ),
	                  'condition' => [
			               'chose_style' => ['2']
			           ],
	               ],
	               [
	                  'name' => 'link_social',
	                  'label' => esc_html__( 'Social Link', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXTAREA,
	                  'placeholder' => 'https://your-link.com',
	               ],
	             ],
	             'default' => [],
	             'title_field' => '{{{ icon }}}',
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
		<div class="tp-contact-form pb-110">
	        <div class="container">
	            <div class="row">
	               <div class="col-xl-4 col-lg-5">
	                  <div class="tp-contact-form-title p-relative z-index-1 h-100 mb-40">
	                  	 <?php if (!empty($settings['shape_image']['url'])): ?>
	                     <img class="tp-contact-digi-form-shape" data-parallax='{"x": -40, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="shape">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="fs-50 mb-20 fs-sm-35"><?php echo wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['description'])): ?>
	                     <p class="mb-105"><?php echo wp_kses_post($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['tabs'])): ?>
	                     <div class="tp-contact-digi-form-social">
	                     	<?php  
		                        foreach ($settings['tabs'] as $item) :
		                    ?>
		                    <?php if( wp_kses_post($item['chose_style']) == '1'): ?> 
	                        <a href="<?php print wp_kses_post($item['link_social']); ?>"><i class="fa-brands <?php print wp_kses_post($item['icon']); ?>"></i></a>
	                        <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	                        <a href="<?php print wp_kses_post($item['link_social']); ?>">
	                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                        </a>
	                    	<?php endif; ?>
	                        <?php endforeach; ?>
	                     </div>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-xl-8 col-lg-7">
	                  <div class="tp-service-digi-dt-form tp-contact-digi-form-inner mb-40 ml-50">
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