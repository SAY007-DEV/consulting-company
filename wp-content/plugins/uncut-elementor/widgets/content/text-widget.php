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
class BdevsTextContent extends \Elementor\Widget_Base {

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
		return 'bdevs-text-content';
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
		return __( 'Text Content Single', 'bdevs-elementor' );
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
		return 'eicon-text';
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
		return [ 'text' ];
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
				'label' => esc_html__( 'Text', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'first_letter',
			[
				'label'       => __( 'First Letter', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('', 'bdevs-elementor'),
			]
		);

		$this->add_control(
			'color_2',
			[
				'label'       => __( 'First Letter Background Color', 'bdevs-elementor' ),
				'type'        => Controls_Manager::COLOR,
				'default'		=> __('#02a95c', 'bdevs-elementor'),
			]
		);

		$this->add_control(
			'text',
			[
				'label'       => __( 'Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Text', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'color',
			[
				'label'       => __( 'Color', 'bdevs-elementor' ),
				'type'        => Controls_Manager::COLOR,
				'default'		=> __('#525356', 'bdevs-elementor'),
			]
		);

		$this->add_control(
			'fontsize',
			[
				'label'       => __( 'Font Size', 'bdevs-elementor' ),
				'type'        => Controls_Manager::NUMBER,
				'default'		=> __('17', 'bdevs-elementor'),
			]
		);

		$this->add_control(
			'lineheight',
			[
				'label'       => __( 'Line Height', 'bdevs-elementor' ),
				'type'        => Controls_Manager::NUMBER,
				'default'		=> __('32', 'bdevs-elementor'),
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
		<p class="para tp-ff-inter" style="color: <?php print wp_kses_post($settings['color']); ?>; font-size: <?php print wp_kses_post($settings['fontsize']); ?>px; line-height: <?php print wp_kses_post($settings['lineheight']); ?>px;">
			<?php if (!empty($settings['first_letter'])) : ?>
			<span style="background: <?php print wp_kses_post($settings['color_2']); ?>;"><?php print wp_kses_post($settings['first_letter']); ?></span> 
			<?php endif; ?>
			<?php print wp_kses_post($settings['text']); ?>
		</p>
	<?php
	}

}