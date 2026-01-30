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
class BdevsFeaturesPizza extends \Elementor\Widget_Base {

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
		return 'bdevs-features-pizza';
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
		return __( 'Features Pizza', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Features widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-favorite';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Features widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'pizza-elementor' ];
	}

	public function get_keywords() {
		return [ 'features' ];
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
				'label' => esc_html__( 'Features', 'bdevs-elementor' ),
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
            'features_list',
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
								'1' => esc_html__( '4 Columns', 'bdevs-elementor' ),
								'2'  => esc_html__( '3 Columns', 'bdevs-elementor' ),
								'3'  => esc_html__( '2 Columns', 'bdevs-elementor' ),
							],
							'default'   => '2',
						'label_block' => true,
					],
					[
						'name'    => 'icon_image',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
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
                        'name' => 'description',
                        'label' => esc_html__( 'Description', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => __('Write your short description here.', 'bdevs-elementor'),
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
		<div class="tp-service-area pb-130 p-relative">
			 <?php if (!empty($settings['shape_image']['url'])): ?>
	         <img class="tp-service-pizza-shape p-absolute d-none d-xxl-block" data-parallax='{"y": -180, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
	         <?php endif; ?>
	         <div class="container container-1230">
	            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [0, 0], "translateX": [-30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
	               <?php foreach ($settings['features_list'] as $item) : ?>
	               <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
	               <div class="col-lg-3 col-md-6">
	                  <div class="tp-service-pizza-item d-flex align-items-center mb-30 ml-35">
	                  	 <?php if (!empty($item['icon_image']['url'])) : ?>
	                     <span class="icon p-relative text-center rounded-circle d-inline-block mr-25">
	                        <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <div>
	                        <h4 class="tp-ff-staat fw-400 fs-26 ls-4 tp-text-common-black-2 mb-5"><?php echo wp_kses_post($item['title']); ?></h4>
	                        <p class="mb-0 tp-ff-roboto tp-text-grey-4"><?php echo wp_kses_post($item['description']); ?></p>
	                     </div>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	               <div class="col-lg-4 col-md-6">
	                  <div class="tp-service-pizza-item d-flex align-items-center mb-30 ml-35">
	                     <?php if (!empty($item['icon_image']['url'])) : ?>
	                     <span class="icon p-relative text-center rounded-circle d-inline-block mr-25">
	                        <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <div>
	                        <h4 class="tp-ff-staat fw-400 fs-26 ls-4 tp-text-common-black-2 mb-5"><?php echo wp_kses_post($item['title']); ?></h4>
	                        <p class="mb-0 tp-ff-roboto tp-text-grey-4"><?php echo wp_kses_post($item['description']); ?></p>
	                     </div>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
	               <div class="col-lg-6 col-md-6">
	                  <div class="tp-service-pizza-item d-flex align-items-center mb-30 ml-35">
	                     <?php if (!empty($item['icon_image']['url'])) : ?>
	                     <span class="icon p-relative text-center rounded-circle d-inline-block mr-25">
	                        <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <div>
	                        <h4 class="tp-ff-staat fw-400 fs-26 ls-4 tp-text-common-black-2 mb-5"><?php echo wp_kses_post($item['title']); ?></h4>
	                        <p class="mb-0 tp-ff-roboto tp-text-grey-4"><?php echo wp_kses_post($item['description']); ?></p>
	                     </div>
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