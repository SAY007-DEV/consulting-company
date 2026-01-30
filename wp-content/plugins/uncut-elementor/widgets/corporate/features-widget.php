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
class BdevsFeaturesCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-features-corporate';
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
		return __( 'Features Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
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
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1' => esc_html__( 'Home Page', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'About Page', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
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
							'default'   => '1',
						'label_block' => true,
					],
					[
                        'name' => 'number',
                        'label' => esc_html__( 'Number', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '01',
                        'label_block' => true,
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
                        'default' => 'Write your description here.',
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-success-area pb-135">
	        <div class="container container-1230">
	            <div class="row"  data-anime='{ "el": "childs", "translateX": [50, 0], "opacity": [0,1], "duration": 800, "delay": 0, "staggervalue": 500, "easing": "easeOutQuad" }'>
	               <?php foreach ($settings['features_list'] as $item) : ?>
	               <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
	               <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
	                  <div class="tp-success-digi-item tp-success-cpr-item text-center mb-30">
	                  	 <?php if (!empty($item['number'])) : ?>
	                     <span class="tp-success-digi-icon mb-25 tp-ff-jakarta fw-600 fs-30 ls-m-4 tp-text-grey-3"><?php echo wp_kses_post($item['number']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['title'])) : ?>
	                     <h3 class="tp-text-common-black-3 fw-700 fs-20 tp-ff-jakarta mb-10"><?php echo wp_kses_post($item['title']); ?></h3>
	                     <?php endif; ?>
	                     <?php if (!empty($item['description'])) : ?>
	                     <p class="lh-24 tp-text-grey-3 tp-ff-jakarta"><?php echo wp_kses_post($item['description']); ?></p>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	               <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
	                  <div class="tp-success-digi-item tp-success-cpr-item text-center mb-30">
	                     <?php if (!empty($item['number'])) : ?>
	                     <span class="tp-success-digi-icon mb-25 tp-ff-jakarta fw-600 fs-30 ls-m-4 tp-text-grey-3"><?php echo wp_kses_post($item['number']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['title'])) : ?>
	                     <h3 class="tp-text-common-black-3 fw-700 fs-20 tp-ff-jakarta mb-10"><?php echo wp_kses_post($item['title']); ?></h3>
	                     <?php endif; ?>
	                     <?php if (!empty($item['description'])) : ?>
	                     <p class="lh-24 tp-text-grey-3 tp-ff-jakarta"><?php echo wp_kses_post($item['description']); ?></p>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
	               <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
	                  <div class="tp-success-digi-item tp-success-cpr-item text-center mb-30">
	                     <?php if (!empty($item['number'])) : ?>
	                     <span class="tp-success-digi-icon mb-25 tp-ff-jakarta fw-600 fs-30 ls-m-4 tp-text-grey-3"><?php echo wp_kses_post($item['number']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['title'])) : ?>
	                     <h3 class="tp-text-common-black-3 fw-700 fs-20 tp-ff-jakarta mb-10"><?php echo wp_kses_post($item['title']); ?></h3>
	                     <?php endif; ?>
	                     <?php if (!empty($item['description'])) : ?>
	                     <p class="lh-24 tp-text-grey-3 tp-ff-jakarta"><?php echo wp_kses_post($item['description']); ?></p>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <?php endforeach; ?>
	            </div>
	        </div>
	    </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <?php endif; ?>
      	<?php if (is_admin())
			  	{ ?>
			<script type="text/javascript">
			</script>
		  	<?php }  ?>
	<?php
	}

}