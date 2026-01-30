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
class BdevsSkillBarContent extends \Elementor\Widget_Base {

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
		return 'bdevs-skillbar-content';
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
		return __( 'Skill Bar Content Single', 'bdevs-elementor' );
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
		return 'eicon-skill-bar';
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
		return [ 'skill-bar' ];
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
				'label' => esc_html__( 'Skill Bar', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Skill Bar List', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
                  'name' => 'title',
                  'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => 'Title',
                  'label_block' => true,
              	],
              	[
                  'name' => 'bg_color',
                  'label' => esc_html__( 'Skill Bar Color', 'bdevs-elementor' ),
                  'type' => Controls_Manager::COLOR,
                  'default' => '#b17856',
              	],
              	[
                  'name' => 'value',
                  'label' => esc_html__( 'Value', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => '85',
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
		<div class="tp-about-3-progress-wrapper tp-expert-lwr-progress-wrapper fix mb-40">
			 <?php
            $total = count($settings['tabs']);
            $i=0;
            foreach ( $settings['tabs'] as $item ) : 
            $i++;
            $mb_class = ($i === $total) ? '' : 'mb-30';
          ?>
          <div class="tp-about-single-progress <?php echo esc_attr($mb_class); ?>">
             <h5 class="tp-about-progress-title fw-500 fs-16 tp-text-theme-2 ls-m-2 tp-ff-body mb-5"><?php echo wp_kses_post($item['title']); ?></h5>
             <div class="tp-about-progress">
                <div class="progress-bar" role="progressbar" aria-valuenow="<?php echo wp_kses_post($item['value']); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Value for results" style="background-color: <?php echo wp_kses_post($item['bg_color']); ?>;">
                   <span class="tp-text-common-black fw-500 fs-14 ls-m-4 tp-bg-common-white"><?php echo wp_kses_post($item['value']); ?>%</span>
                </div>
             </div>
          </div>
          <?php endforeach; ?>
      </div>
      <?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
				var animeBreakPoint = 1199;
				$(".vertical-counter, .counter, .progress-bar, .pie-chart-style-01, .attractive-hover, .splitting-animation, .section-dark, footer, [data-anime], [data-fancy-text]").each(function () {
					$(this).appear().trigger("resize");
				});
				if ($(".progress-bar").length) {
					$(document).on("appear", ".progress-bar", function (e) {
						if (!$(this).hasClass("appear")) {
							$(this).addClass("appear");
							var total = $(this).attr("aria-valuenow"),
								delay = 300;
							$(this).animate(
								{ width: total + "%" },
								{
									duration: delay,
									easing: "swing",
									progress: function (animation, progress, msRemaining) {
										var counter = Number(total * progress);
									},
								}
							);
						}
					});
				}
			</script>
		<?php }  ?>
	<?php
	}

}