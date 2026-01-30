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
class BdevsServicesCurrency extends \Elementor\Widget_Base {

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
		return 'bdevs-services-currency';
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
		return __( 'Services Currency', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Services widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-site-identity';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Services widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'currency-elementor' ];
	}

	public function get_keywords() {
		return [ 'Services' ];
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
				'label' => esc_html__( 'Services', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'        => 'chose_style',
						'label'       => esc_html__( 'Select Column', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( '6 Columns', 'bdevs-elementor' ),
								'2'  => esc_html__( '4 Columns', 'bdevs-elementor' ),
								'3'  => esc_html__( '3 Columns', 'bdevs-elementor' ),
							],
							'default'   => '2',
						'label_block' => true,
					],
					[
                        'name' => 'badge',
                        'label' => esc_html__( 'Badge', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Badge',
                        'label_block' => true,
                    ],
					[
						'name'    => 'icon_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                    [
                        'name' => 'title',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'subtitle',
                        'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Subtitle',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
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
		<div class="tp-service-area tp-currency-bg pb-110">
	         <div class="container container-1230">
	            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	               <?php  $i=0;
	               		foreach ($settings['tabs'] as $item) :
	               		$i++;
	               ?>
	               <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
	               <div class="col-lg-2 col-md-6">
	                  <div class="tp-service-cpc-item item-<?php echo $i;?> text-center p-relative z-index-1 tp-round-4 mb-30">
	                  	 <?php if (!empty($item['badge'])) : ?>
	                     <span class="tp-service-cpc-discount lh-1 p-absolute text-uppercase tp-round-20 d-inline-block fw-500 fs-12 tp-ff-poppins tp-text-common-white"><?php print wp_kses_post($item['badge']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['icon_image']['url'])) : ?>
	                     <span class="tp-service-cpc-icon  mb-25 d-inline-block tp-round-100 text-center">
	                        <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <h4 class="tp-ff-poppins fw-600 fs-18 ls-m-2 tp-text-common-white mb-5"><?php print wp_kses_post($item['title']); ?></h4>
	                     <?php if (!empty($item['subtitle'])) : ?>
	                     <span class="tp-text-rgba-3 fs-14 tp-ff-poppins "><?php print wp_kses_post($item['subtitle']); ?></span>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	               <div class="col-lg-3 col-md-6">
	                  <div class="tp-service-cpc-item item-<?php echo $i;?> text-center p-relative z-index-1 tp-round-4 mb-30">
	                  	 <?php if (!empty($item['badge'])) : ?>
	                     <span class="tp-service-cpc-discount lh-1 p-absolute text-uppercase tp-round-20 d-inline-block fw-500 fs-12 tp-ff-poppins tp-text-common-white"><?php print wp_kses_post($item['badge']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['icon_image']['url'])) : ?>
	                     <span class="tp-service-cpc-icon  mb-25 d-inline-block tp-round-100 text-center">
	                        <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <h4 class="tp-ff-poppins fw-600 fs-18 ls-m-2 tp-text-common-white mb-5"><?php print wp_kses_post($item['title']); ?></h4>
	                     <?php if (!empty($item['subtitle'])) : ?>
	                     <span class="tp-text-rgba-3 fs-14 tp-ff-poppins "><?php print wp_kses_post($item['subtitle']); ?></span>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
	               <div class="col-lg-4 col-md-6">
	                  <div class="tp-service-cpc-item item-<?php echo $i;?> text-center p-relative z-index-1 tp-round-4 mb-30">
	                  	 <?php if (!empty($item['badge'])) : ?>
	                     <span class="tp-service-cpc-discount lh-1 p-absolute text-uppercase tp-round-20 d-inline-block fw-500 fs-12 tp-ff-poppins tp-text-common-white"><?php print wp_kses_post($item['badge']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['icon_image']['url'])) : ?>
	                     <span class="tp-service-cpc-icon  mb-25 d-inline-block tp-round-100 text-center">
	                        <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <h4 class="tp-ff-poppins fw-600 fs-18 ls-m-2 tp-text-common-white mb-5"><?php print wp_kses_post($item['title']); ?></h4>
	                     <?php if (!empty($item['subtitle'])) : ?>
	                     <span class="tp-text-rgba-3 fs-14 tp-ff-poppins "><?php print wp_kses_post($item['subtitle']); ?></span>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <?php endforeach; ?>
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