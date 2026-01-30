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
class BdevsContactPizza extends \Elementor\Widget_Base {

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
		return 'bdevs-contact-pizza';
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
		return __( 'Contact Pizza', 'bdevs-elementor' );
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
		return [ 'pizza-elementor' ];
	}

	public function get_keywords() {
		return [ 'contact'];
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

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout2',
			[
				'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
		    'contact_info',
		    [
		        'label' => __('Info', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::TEXTAREA,
		        'default' => 'Info',
		        'label_block' => true,
		    ]
		);

		$repeater->add_control(
		    'is_link',
		    [
		        'label' => __('Is Link?', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::SWITCHER,
		        'default' => '',
		        'label_block' => true,
		    ]
		);

		$repeater->add_control(
		    'link_url',
		    [
		        'label' => __('Link Contact (if applicable)', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::URL,
		        'placeholder' => 'https://example.com',
		        'condition' => [
		            'is_link' => 'yes',
		        ],
		    ]
		);

		$repeater2 = new \Elementor\Repeater();

		$repeater2->add_control(
	        'contact_title',
	        [
	            'label' => esc_html__( 'Contact Title', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Contact Title', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $repeater2->add_control(
	        'list_item',
	        [
	            'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::REPEATER,
	            'fields' => $repeater->get_controls(),
	            'title_field' => '{{{ contact_info }}}',
	        ]
	    );

	    $this->add_control(
	        'tabs',
	        [
	            'label' => esc_html__( 'Contact List', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::REPEATER,
	            'fields' => $repeater2->get_controls(),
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
		<div class="tp-contact-details-form pt-60 pb-140">
        <div class="container container-1230">
            <div class="row gx-24 align-items-center mb-25" data-anime='{ "el": "childs", "translateY": [15,0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            	 <?php if (!empty($settings['title'])): ?>
                <div class="col-lg-7">
                    <div>
                        <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2 mb-40"><?php print wp_kses_post($settings['title']); ?></h2>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!empty($settings['description'])): ?>
                <div class="col-lg-5">
                    <div>
                        <p class="tp-text-grey-4 ls-2 tp-ff-roboto lh-30  mb-40"><?php print wp_kses_post($settings['description']); ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="row gx-24 pb-75" data-anime='{ "el": "childs", "translateY": [15,0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            	 <?php 
                 	foreach ( $settings['tabs'] as $item ) : 
            	 ?>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="tp-contact-pizza-info mb-30">
                        <h4 class="tp-ff-staat fw-400 fs-20 ls-3 tp-text-theme-5"><?php print wp_kses_post($item['contact_title']); ?></h4>
                        <?php
									foreach ( $item['list_item'] as $list ) :
							   ?>
							   <?php if (!empty($list['is_link']) && !empty($list['link_url']['url'])) : ?>
                      	<a class="tp-ff-poppins fs-16 tp-text-grey-4 lh-24 underline-black" href="<?php echo esc_url($list['link_url']['url']); ?>" <?php echo $list['link_url']['is_external'] ? 'target="_blank"' : ''; ?>>
                                <?php echo wp_kses_post($list['contact_info']); ?>
                            </a>
                            <br>
                        <?php else : ?>
                        <p class="tp-ff-poppins fs-16 tp-text-grey-4 lh-24"><?php echo wp_kses_post($list['contact_info']); ?></p>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($settings['shortcode'])): ?>
           <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [15,0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
              <div class="col-12">
                 <div class="tp-postbox-cpr-form-inner tp-contact-pizza-form-inner">
                    <?php print do_shortcode(html_entity_decode( $settings['shortcode'] )); ?>
                 </div>
              </div>
           </div>
           <?php endif; ?>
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