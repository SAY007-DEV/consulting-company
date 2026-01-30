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
class BdevsPortfolioITShareContent extends \Elementor\Widget_Base {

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
		return 'bdevs-portfolio-it-share-content';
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
		return __( 'Portfolio IT Solution Details Share', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Blockquote widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-share';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Blockquote widget belongs to.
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
		return [ 'portfolio-it-share' ];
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
				'label' => esc_html__( 'Portfolio Share', 'bdevs-elementor' ),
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
			'tabs',
			[
				'label' => esc_html__( 'Items', 'bdevs-elementor' ),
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
                        'name' => 'icon_class',
                        'label' => esc_html__( 'Icon Class', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'fa-facebook-f',
                        'label_block' => true,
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
                        'name' => 'color',
                        'label' => esc_html__( 'Icon Background Color', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => '#1877f2',
                    ],
					[
                        'name' => 'link_share',
                        'label' => esc_html__( 'Link Share', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'https://your-link.com',
                    ],
					
				],
				'default' => [],
            	'title_field' => '{{{ icon_class }}}',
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
		<div class="tp-portfolio-it-social pt-120 pb-130" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8">
                        <div class="tp-portfolio-it-social-icon d-flex align-items-center justify-content-center">
                            <h5 class="tp-ff-grotesk fw-600 fs-20 text-uppercase tp-text-common-black mr-20"><?php print wp_kses_post($settings['title']); ?></h5>
                            <span class="it-border d-inline-block d-none d-md-block"></span>
                            <div class="tp-postbox-cpr-social">
                            	<?php foreach ($settings['tabs'] as $item) : ?>
                            	<?php if( wp_kses_post($item['chose_style']) == '1'): ?> 
                                <a class="facebook" href="<?php echo wp_kses_post($item['link_share']); ?>" style="background: <?php echo wp_kses_post($item['color']); ?>;"><i class="fa-brands <?php echo wp_kses_post($item['icon_class']); ?>"></i></a>
                                <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                                <a class="twitter" href="<?php echo wp_kses_post($item['link_share']); ?>" style="background: <?php echo wp_kses_post($item['color']); ?>;">
                                    <img src="<?php echo wp_kses_post($item['icon_image']['url']); ?>" alt="">
                                </a>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	<?php
	}

}