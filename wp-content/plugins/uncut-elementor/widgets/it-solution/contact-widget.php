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
class BdevsContactITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-contact-it-solution';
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
		return __( 'Contact IT Solution', 'bdevs-elementor' );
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
		return [ 'it-solution-elementor' ];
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
         'subtitle',
         [
            'label'       => __( 'Subtitle', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Subtitle', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

		$this->add_control(
	         'title',
	         [
	            'label'       => __( 'Title', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Title', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	   );

	   $this->add_control(
	         'description',
	         [
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your short description 1 here.', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	   );

	   $this->add_control(
         'form_title',
         [
            'label'       => __( 'Form Title', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Form Title', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

		$this->add_control(
	         'form_subtitle',
	         [
	            'label'       => __( 'Form Subtitle', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('Form Subtitle', 'bdevs-elementor'),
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

		$this->add_control(
         'tabs',
         [
             'label' => esc_html__( 'Contact Left', 'bdevs-elementor' ),
             'type' => Controls_Manager::REPEATER,
             'fields' => [
					[
						'name'    => 'icon_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
               [
	                'name' => 'contact_info',
	                'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
	                'type' => \Elementor\Controls_Manager::TEXTAREA,
	                'default' => 'Contact Info',
	            ],
	            [
	                'name' => 'is_link',
	                'label' => esc_html__( 'Is Link?', 'bdevs-elementor' ),
	                'type' => \Elementor\Controls_Manager::SWITCHER,
	                'default' => '',
	                'label_block' => true,
	            ],
               [
                  'name' => 'link_url',
                  'label' => esc_html__( 'Link Contact (if applicable)', 'bdevs-elementor' ),
                  'type' => Controls_Manager::URL,
                  'placeholder' => 'https://your-link.com',
                  'condition' => [
			            'is_link' => 'yes',
			        ],
			        'label_block' => true,
               ],
             ],
             'default' => [],
             'title_field' => '{{{ contact_info }}}',
         ]
     	);

     	$this->add_control(
         'tabs2',
         [
             'label' => esc_html__( 'Contact Right', 'bdevs-elementor' ),
             'type' => Controls_Manager::REPEATER,
             'fields' => [
					[
						'name'    => 'icon_image_2',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
               [
	                'name' => 'contact_info_2',
	                'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
	                'type' => \Elementor\Controls_Manager::TEXTAREA,
	                'default' => 'Contact Info',
	            ],
	            [
	                'name' => 'is_link_2',
	                'label' => esc_html__( 'Is Link?', 'bdevs-elementor' ),
	                'type' => \Elementor\Controls_Manager::SWITCHER,
	                'default' => '',
	                'label_block' => true,
	            ],
               [
                  'name' => 'link_url_2',
                  'label' => esc_html__( 'Link Contact (if applicable)', 'bdevs-elementor' ),
                  'type' => Controls_Manager::URL,
                  'placeholder' => 'https://your-link.com',
                  'condition' => [
			            'is_link_2' => 'yes',
			        ],
			        'label_block' => true,
               ],
             ],
             'default' => [],
             'title_field' => '{{{ contact_info_2 }}}',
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
		<div class="tp-bg-common-conifer tp-postbox-it-comments pt-135 pb-110">
            <div class="container container-1230">
                <div class="row " data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="col-lg-7">
                        <div class="tp-contact-it-content mr-100 mb-30">
                        	<?php if (!empty($settings['subtitle'])): ?>
                            <span class="tp-text-theme-4 tp-ff-inter fw-600 ls-m-2 d-inline-block mb-15"><?php print wp_kses_post($settings['subtitle']); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($settings['title'])): ?>
                            <h3 class="tp-ff-grotesk fs-50 fs-xs-40 ls-m-3 lh-1 tp-text-common-black mb-20"><?php print wp_kses_post($settings['title']); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($settings['description'])): ?>
                            <p class="tp-ff-inter tp-text-grey-4 lh-30 mb-35"><?php print wp_kses_post($settings['description']); ?></p>
                            <?php endif; ?>
                            <div class="tp-contact-it-info-wrap">
                                <div class="row row-cols-sm-2 row-cols-1">
                                    <div class="col">
                                        <div class="tp-contact-it-info tp-border">
                                	  		<?php 
						                 		foreach ( $settings['tabs'] as $item ) : 
						            	  	?>
                                            <span>
                                        		<?php if (!empty($item['icon_image']['url'])): ?>
                                                <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
                                                <?php endif; ?>
                                                <?php if (!empty($item['is_link']) && !empty($item['link_url']['url'])) : ?>
						                      	<a  href="<?php echo esc_url($item['link_url']['url']); ?>" <?php echo $item['link_url']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo wp_kses_post($item['contact_info']); ?>
						                        </a>
						                        <?php else : ?>
						                        <?php echo wp_kses_post($item['contact_info']); ?>
						                        <?php endif; ?>
                                            </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="tp-contact-it-info ml-20">
                                            <?php 
							                 	foreach ( $settings['tabs2'] as $item ) : 
							            	?>
                                            <span>
                                                <?php if (!empty($item['icon_image_2']['url'])): ?>
                                                <img src="<?php print wp_kses_post($item['icon_image_2']['url']); ?>" alt="">
                                                <?php endif; ?>
                                                <?php if (!empty($item['is_link_2']) && !empty($item['link_url_2']['url'])) : ?>
						                      	<a href="<?php echo esc_url($item['link_url_2']['url']); ?>" <?php echo $item['link_url_2']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo wp_kses_post($item['contact_info_2']); ?>
						                        </a>
						                        <?php else : ?>
						                        <?php echo wp_kses_post($item['contact_info_2']); ?>
						                        <?php endif; ?>
                                            </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="tp-service-cpr-contact tp-contact-it-form tp-round-4 mb-30">
                        	 <?php if (!empty($settings['form_title'])): ?>
                            <h4 class="tp-ff-grotesk fs-26 ls-m-3 tp-common-black mb-5"><?php print wp_kses_post($settings['form_title']); ?></h4>
                            <?php endif; ?>
                            <?php if (!empty($settings['form_subtitle'])): ?>
                            <p class="tp-ff-inter fs-17 ls-m-2 tp-text-grey-4 mb-30"><?php print wp_kses_post($settings['form_subtitle']); ?></p>
                            <?php endif; ?>
                            <div class="tp-footer-cpr-form">
                               <?php print do_shortcode(html_entity_decode( $settings['shortcode'] )); ?>
                            </div>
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