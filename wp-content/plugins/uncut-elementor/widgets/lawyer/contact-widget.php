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
class BdevsContactLawyer extends \Elementor\Widget_Base {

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
		return 'bdevs-contact-lawyer';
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
		return __( 'Contact Lawyer', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Contact widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-headphones';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Contact widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'lawyer-elementor' ];
	}

	public function get_keywords() {
		return [ 'contact', 'carousel' ];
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
				'label' => esc_html__( 'Contact', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
         'tabs',
         [
             'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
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
							],
							'default'   => '2',
						'label_block' => true,
					],
					[
						'name'    => 'tab_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
               [
                     'name' => 'contact_title',
                     'label' => esc_html__( 'Contact Title', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'default' => 'Contact Title',
               ],
               [
	                'name' => 'contact_info',
	                'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
	                'type' => \Elementor\Controls_Manager::TEXTAREA,
	                'default' => 'Contact Info',
	            ],
               [
                     'name' => 'contact_link',
                     'label' => esc_html__( 'Contact Link', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'placeholder' => 'https://your-link.com',
               ],
             ],
             'default' => [],
             'title_field' => '{{{ contact_title }}}',
         ]
     );

      $this->end_controls_section();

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
		extract($settings);
		?>
		<div class="tp-contact-lwr-info-area pt-140 pb-115">
        	<div class="container container-1230">
            <div class="row gx-24" data-anime='{ "el": "childs", "scale": [0, 1], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 100, "easing": "easeOutQuad" }'>
            	 <?php foreach ($settings['tabs'] as $item) : ?>
            	 <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="tp-contact-lwr-item text-center tp-bg-grey-8 tp-round-10 mb-25 tp-transition">
                    		<?php if (!empty($item['tab_image']['url'])) : ?>
                        <img class="tp-round-100 mb-30" src="<?php echo wp_kses_post($item['tab_image']['url']); ?>" alt="">
                        <?php endif; ?>
                        <h3 class="tp-ff-dmserif tp-text-theme-2 text-decoration-underline fs-26 fw-400 mb-15"><a class="hover-text-black" href="<?php echo wp_kses_post($item['contact_link']); ?>"><?php echo wp_kses_post($item['contact_title']); ?></a></h3>
                        <p class="tp-text-grey-7 fs-18"><?php echo wp_kses_post($item['contact_info']); ?></p>
                    </div>
                </div>
                <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="tp-contact-lwr-item text-center tp-bg-grey-8 tp-round-10 mb-25 tp-transition">
                    		<?php if (!empty($item['tab_image']['url'])) : ?>
                        <img class="tp-round-100 mb-30" src="<?php echo wp_kses_post($item['tab_image']['url']); ?>" alt="">
                        <?php endif; ?>
                        <h3 class="tp-ff-dmserif tp-text-theme-2 text-decoration-underline fs-26 fw-400 mb-15"><a class="hover-text-black" href="<?php echo wp_kses_post($item['contact_link']); ?>"><?php echo wp_kses_post($item['contact_title']); ?></a></h3>
                        <p class="tp-text-grey-7 fs-18"><?php echo wp_kses_post($item['contact_info']); ?></p>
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