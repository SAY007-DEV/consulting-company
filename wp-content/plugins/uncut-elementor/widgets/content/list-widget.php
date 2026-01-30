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
class BdevsListContent extends \Elementor\Widget_Base {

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
		return 'bdevs-list-content';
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
		return __( 'List Content Single', 'bdevs-elementor' );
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
		return 'eicon-editor-list-ul';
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
		return [ 'list' ];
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
				'label' => esc_html__( 'List', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1' => esc_html__( '2 Columns', 'bdevs-elementor' ),
					'style_2' => esc_html__( '1 Column', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Left List', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
            ],
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
	                  'name' => 'text',
	                  'label' => esc_html__( 'Text', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXT,
	                  'default' => 'Text',
	                  'label_block' => true,
	              	],
				],
				'default' => [],
             'title_field' => '{{{ text }}}',
			]
		);

		$this->add_control(
			'tabs2',
			[
				'label' => esc_html__( 'Right List', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
            ],
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
	                  'name' => 'text2',
	                  'label' => esc_html__( 'Text', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXT,
	                  'default' => 'Text',
	                  'label_block' => true,
	              	],
				],
				'default' => [],
             'title_field' => '{{{ text2 }}}',
			]
		);

		$this->add_control(
			'tabs3',
			[
				'label' => esc_html__( 'List', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_2']
            ],
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
	                  'name' => 'text3',
	                  'label' => esc_html__( 'Text', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXTAREA,
	                  'default' => 'Text',
	                  'label_block' => true,
	              	],
				],
				'default' => [],
             'title_field' => '{{{ text3 }}}',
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
		<div class="tp-about-lwr-list tp-team-lwr-list mr-200">
         <ul class="mr-80">
            <?php foreach ($settings['tabs'] as $item) : ?>
            <li>
               <i class="fa-sharp fa-solid fa-angle-right"></i>
               <?php echo wp_kses_post($item['text']); ?>
            </li>
            <?php endforeach; ?>
         </ul>
         <ul>
            <?php foreach ($settings['tabs2'] as $item) : ?>
            <li>
               <i class="fa-sharp fa-solid fa-angle-right"></i>
               <?php echo wp_kses_post($item['text2']); ?>
            </li>
            <?php endforeach; ?>
          </ul>
       </div>
       <?php elseif( $chose_style == 'style_2' ): ?>
       	<div class="tp-portfolio-digi-details-list">
		       <ul>
		       	<?php foreach ($settings['tabs3'] as $item) : ?>
		         <li><?php echo wp_kses_post($item['text3']); ?></li>
		         <?php endforeach; ?>
		       </ul>
	    	</div>
       <?php endif; ?>
	<?php
	}

}