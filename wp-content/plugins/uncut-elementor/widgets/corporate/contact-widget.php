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
class BdevsContactCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-contact-corporate';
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
		return __( 'Contact Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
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
			'title_1',
			[
				'label'       => __( 'Contact Title 1', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Contact Title 1', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
         'tabs',
         [
             'label' => esc_html__( 'Contact Info 1', 'bdevs-elementor' ),
             'type' => Controls_Manager::REPEATER,
             'fields' => [
                [
                    'name' => 'contact_label_1',
                    'label' => esc_html__( 'Label 1', 'bdevs-elementor' ),
                    'type' => Controls_Manager::TEXT,
                    'default' => 'Label 1',
                    'label_block' => true,
                ],
                [
                    'name' => 'contact_info_link',
                    'label' => esc_html__( 'Contact Info With Link', 'bdevs-elementor' ),
                    'type' => Controls_Manager::TEXTAREA,
                    'default' => 'Contact Info With Link',
                ],
                [
                    'name' => 'contact_link',
                    'label' => esc_html__( 'Link Contact ', 'bdevs-elementor' ),
                    'type' => Controls_Manager::TEXTAREA,
                    'placeholder' => 'https://your-link.com',
                ],
                [
                    'name' => 'contact_label_2',
                    'label' => esc_html__( 'Label 2', 'bdevs-elementor' ),
                    'type' => Controls_Manager::TEXT,
                    'default' => 'Label 2',
                    'label_block' => true,
                ],
                [
                    'name' => 'contact_info_1',
                    'label' => esc_html__( 'Contact Info 1', 'bdevs-elementor' ),
                    'type' => Controls_Manager::TEXTAREA,
                    'default' => 'Contact Info 1',
                ],
                [
                    'name' => 'contact_info_2',
                    'label' => esc_html__( 'Contact Info 2', 'bdevs-elementor' ),
                    'type' => Controls_Manager::TEXTAREA,
                    'default' => 'Contact Info 2',
                ],
             ],
             'title_field' => '{{{ contact_label_1 }}}',
         ]
   	);

   	$this->add_control(
			'title_2',
			[
				'label'       => __( 'Contact Title 2', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Contact Title 2', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'contact_info',
			[
				'label'       => __( 'Contact Info', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Contact Info', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'link_contact',
			[
				'label'       => __( 'Link Contact', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
				'label_block' => true,
			]
		);

		$this->add_control(
			'title_3',
			[
				'label'       => __( 'Contact Title 3', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Contact Title 3', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
         'tabs2',
         [
             'label' => esc_html__( 'Social Network', 'bdevs-elementor' ),
             'type' => Controls_Manager::REPEATER,
             'fields' => [
                [
                    'name' => 'social_text',
                    'label' => esc_html__( 'Social Text', 'bdevs-elementor' ),
                    'type' => Controls_Manager::TEXT,
                    'default' => 'Facebook',
                    'label_block' => true,
                ],
                [
                    'name' => 'social_link',
                    'label' => esc_html__( 'Link Social ', 'bdevs-elementor' ),
                    'type' => Controls_Manager::TEXTAREA,
                    'placeholder' => 'https://your-link.com',
                ],
             ],
             'title_field' => '{{{ social_text }}}',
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
		<div class="tp-contact-info-area pt-160 pb-135">
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-lg-5">
                  <div class="tp-contact-cpr-info">
                  	<?php if (!empty($settings['title_1'])) : ?>
                     <h3 class="tp-ff-jakarta fw-600 fs-26 ls-m-2 tp-text-common-black-3 mb-25"><?php echo wp_kses_post($settings['title_1']); ?></h3>
                     <?php endif; ?>
                     <div class="row" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     	<?php foreach ($settings['tabs'] as $item) : ?>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="mb-25">
                           	<?php if (!empty($item['contact_label_1'])) : ?>
                              <span class="tp-ff-jakarta fs-17 ls-0 tp-text-grey-3 d-block"><?php echo wp_kses_post( $item['contact_label_1'] ); ?></span>
                              <?php endif; ?>
                              <a href="<?php echo wp_kses_post( $item['contact_link'] ); ?>" class="tp-ff-jakarta fw-600 fs-20 ls-m-2 tp-text-common-black-3 underline-black hover-text-black"><?php echo wp_kses_post( $item['contact_info_link'] ); ?></a>
                           </div>
                           <div class="mb-20">
                           	<?php if (!empty($item['contact_label_2'])) : ?>
                              <span class="tp-ff-jakarta fs-17 ls-0 tp-text-grey-3 d-block mb-15"><?php echo wp_kses_post( $item['contact_label_2'] ); ?></span>
                              <?php endif; ?>
                              <span class="tp-ff-jakarta fw-600 fs-17 ls-m-2 tp-text-common-black-3 d-block"><?php echo wp_kses_post( $item['contact_info_1'] ); ?></span>
                              <span class="tp-ff-jakarta fw-600 fs-17 ls-m-2 tp-text-common-black-3 d-block"><?php echo wp_kses_post( $item['contact_info_2'] ); ?></span>
                           </div>
                        </div>
                        <?php endforeach; ?>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6 col-sm-6">
                  <div class="tp-contact-cpr-info mb-25 ml-55" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['title_2'])) : ?>
                     <h3 class="tp-ff-jakarta fw-600 fs-26 ls-m-2 tp-text-common-black-3 mb-25"><?php echo wp_kses_post($settings['title_2']); ?></h3>
                     <?php endif; ?>
                     <a href="<?php echo wp_kses_post($settings['link_contact']); ?>" target="_blank" class="tp-ff-jakarta fs-17 ls-0 tp-text-grey-3 underline-black hover-text-black"><?php echo wp_kses_post($settings['contact_info']); ?></a>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6">
                  <div class="tp-contact-cpr-info mb-25 ml-55" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['title_3'])) : ?>
                     <h3 class="tp-ff-jakarta fw-600 fs-26 ls-m-2 tp-text-common-black-3 mb-25"><?php echo wp_kses_post($settings['title_3']); ?></h3>
                     <?php endif; ?>
                     <?php foreach ($settings['tabs2'] as $item) : ?>
                     <a href="<?php echo wp_kses_post( $item['social_link'] ); ?>" class="tp-ff-jakarta fs-17 ls-0 mb-5 tp-text-grey-3 hover-text-black d-block"><?php echo wp_kses_post( $item['social_text'] ); ?></a>
                     <?php endforeach; ?>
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