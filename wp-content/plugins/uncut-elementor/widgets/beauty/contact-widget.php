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
class BdevsContactBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-contact-beauty';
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
		return __( 'Contact Beauty', 'bdevs-elementor' );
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
		return [ 'beauty-elementor' ];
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
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1'  => esc_html__( 'Home Page', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Contact Page', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
			'iframe1',
			[
				'label'       => __( 'Map IFrame Source', 'bdevs-elementor' ),
				'description'       => __( 'Access maps.google.com, choose your place, click "Share", then click "Embed Map" and copy iframe source in "".', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( '' , 'bdevs-elementor' ),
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
            'default'      => __('Write your short description here.', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

      $this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout2',
			[
				'label' => esc_html__( 'Contact Time', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
		    'tabs',
		    [
		        'label' => esc_html__('Time Schedule', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => [
		            [
		                'name' => 'day',
		                'label' => esc_html__('Day', 'bdevs-elementor'),
		                'type' => \Elementor\Controls_Manager::TEXT,
		                'default' => 'Saturday',
		                'label_block' => true,
		            ],
		            [
		                'name' => 'time',
		                'label' => esc_html__('Time', 'bdevs-elementor'),
		                'type' => \Elementor\Controls_Manager::TEXT,
		                'default' => '07 AM - 12PM',
		                'label_block' => true,
		            ],
		            [
		                'name' => 'block',
		                'label' => esc_html__('Button Text', 'bdevs-elementor'),
		                'type' => \Elementor\Controls_Manager::TEXT,
		                'default' => 'Block',
		                'label_block' => true,
		            ],
		            [
		                'name' => 'link',
		                'label' => esc_html__('Button Link', 'bdevs-elementor'),
		                'type' => \Elementor\Controls_Manager::TEXTAREA,
		                'placeholder' => 'https://your-link.com',
		            ],
		        ],
		        'default' => [],
		        'title_field' => '{{{ day }}}',
		    ]
		);

		$this->end_controls_section();

		$this->start_controls_section(
		    'section_content_layout33',
		    [
		        'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
		    ]
		);

		// Repeater con: Links
		$link_repeater = new \Elementor\Repeater();

		$link_repeater->add_control(
		    'contact_info',
		    [
		        'label' => esc_html__( 'Contact Info', 'textdomain' ),
		        'type' => \Elementor\Controls_Manager::TEXTAREA,
		        'default' => esc_html__( 'info@example.com', 'textdomain' ),
		        'label_block' => true,
		    ]
		);

		$link_repeater->add_control(
		    'link_contact',
		    [
		        'label' => esc_html__( 'Link Contact', 'textdomain' ),
		        'type' => \Elementor\Controls_Manager::URL,
		        'placeholder' => 'https://...',
		        'label_block' => true,
		    ]
		);	

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
		    'icon_image',
		    [
		        'label' => esc_html__( 'Icon Image', 'textdomain' ),
		        'type' => \Elementor\Controls_Manager::MEDIA,
		        'default' => [
		            'url' => \Elementor\Utils::get_placeholder_image_src(),
		        ],
		    ]
		);

		$repeater->add_control(
		    'label',
		    [
		        'label' => esc_html__( 'Label', 'textdomain' ),
		        'type' => \Elementor\Controls_Manager::TEXT,
		        'default' => esc_html__( 'Salon Address', 'textdomain' ),
		        'label_block' => true,
		    ]
		);

		$repeater->add_control(
		    'links',
		    [
		        'label' => esc_html__( 'Contact Links', 'textdomain' ),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => $link_repeater->get_controls(),
		        'title_field' => '{{{ contact_info }}}',
		    ]
		);

		$this->add_control(
		    'salon_contacts',
		    [
		        'label' => esc_html__( 'Contact Items', 'textdomain' ),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => $repeater->get_controls(),
		        'title_field' => '{{{ label }}}',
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-map-area fix p-relative">
         <div class="container-fluid p-0">
            <div class="row">
               <div class="col-xl-12">
                  <div class="tp-map-box tp-map-lwr-box tp-map-salon-box">
                     <iframe src="<?php print wp_kses_post($settings['iframe1']); ?>" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                  </div>
                  <div data-anime='{ "el": "childs", "translateY": [-20, 0], "perspective": [300,800], "scale": [1.02, 1], "rotateY": [-20, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
                     <div class="tp-map-salon-location-info tp-round-10 tp-bg-common-white">
                        <h5 class="tp-ff-yeseva fs-24 tp-text-common-sky fw-400"><?php print wp_kses_post($settings['title']); ?></h5>
                        <p class="tp-ff-roboto tp-text-grey-11 mb-20"><?php print wp_kses_post($settings['description']); ?></p>
                        <div class="tp-map-salon-time-wrap mb-45">
                        	<?php foreach ($settings['tabs'] as $item) : ?>
								      <div class="tp-map-salon-time d-flex justify-content-between align-items-center">
								         <span class="day tp-ff-roboto fw-500 tp-text-common-sky"><?php echo wp_kses_post($item['day']); ?></span>
								         <span class="time tp-ff-roboto tp-text-grey-11"><?php echo wp_kses_post($item['time']); ?></span>
								         <?php if (!empty($item['block'])) : ?>
								            <a href="<?php echo wp_kses_post($item['link']); ?>" class="block tp-ff-roboto tp-text-common-white tp-bg-theme-3 hover-text-white tp-round-4 d-inline-block"><?php echo wp_kses_post($item['block']); ?></a>
								         <?php endif; ?>
								      </div>
								   <?php endforeach; ?>
                        </div>
                        <div class="tp-map-salon-addres">
								   <?php
									$contacts = $settings['salon_contacts'];
									$total_contacts = count($contacts);
									foreach ($contacts as $index => $contact) :
										$is_last = ($index === $total_contacts - 1);
									?>
								      <div class="d-flex <?php echo !$is_last ? 'mb-20' : ''; ?>">
								      	<?php if (!empty($contact['icon_image']['url'])) : ?>
								         <span class="mr-20">
								             <img src="<?php echo esc_url($contact['icon_image']['url']); ?>" alt="">
								         </span>
								         <?php endif; ?>
								         <div>
								            <?php if (!empty($contact['label'])) : ?>
								               <span class="tp-ff-roboto fw-500 fs-18 ls-m-2 tp-text-common-sky d-block mb-10"><?php echo wp_kses_post($contact['label']); ?></span>
								            <?php endif; ?>
								            
								            <?php if (!empty($contact['links']) && is_array($contact['links'])) : ?>
												   <?php foreach ($contact['links'] as $link) : ?>
												      <?php if (!empty($link['link_contact']) && !empty($link['contact_info'])) : ?>
												         <?php
															$url = !empty($link['link_contact']['url']) ? $link['link_contact']['url'] : '#';
															?>
															<a href="<?php echo esc_url($url); ?>" class="tp-ff-roboto underline-salon hover-text-black d-block tp-text-grey-11 lh-24">
												            <?php echo wp_kses_post($link['contact_info']); ?>
												         </a>
												      <?php endif; ?>
												   <?php endforeach; ?>
												<?php endif; ?>
								         </div>
								      </div>
								   <?php endforeach; ?>
								</div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-map-area tp-map-salon-spacing fix pt-80 p-relative">
         <div class="container-fluid p-0">
            <div class="row">
               <div class="col-xl-12">
                  <div class="tp-map-box tp-map-lwr-box tp-map-salon-box">
                     <iframe src="<?php print wp_kses_post($settings['iframe1']); ?>" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                  </div>
                  <div data-anime='{ "el": "childs", "translateY": [20, 0], "perspective": [300,800], "scale": [1.02, 1], "rotateY": [-20, 0], "opacity": [0,1], "duration": 800, "delay": 50, "staggervalue": 200, "easing": "easeOutQuad" }'>
                     <div class="tp-map-salon-location-info tp-map-salon-location-info-2 tp-round-10 tp-bg-common-sky">
                        <h5 class="tp-ff-yeseva fs-24 tp-text-common-white fw-400"><?php print wp_kses_post($settings['title']); ?></h5>
                        <p class="tp-ff-roboto tp-text-rgba-3 mb-20"><?php print wp_kses_post($settings['description']); ?></p>
                        <div class="tp-map-salon-time-wrap mb-45">
                        	<?php foreach ($settings['tabs'] as $item) : ?>
								      <div class="tp-map-salon-time d-flex justify-content-between align-items-center">
								         <span class="day tp-ff-roboto fw-500 tp-text-common-white"><?php echo wp_kses_post($item['day']); ?></span>
								         <span class="time tp-ff-roboto tp-text-rgba-3"><?php echo wp_kses_post($item['time']); ?></span>
								         <?php if (!empty($item['block'])) : ?>
								            <a href="<?php echo wp_kses_post($item['link']); ?>" class="block tp-ff-roboto tp-text-common-white tp-bg-theme-3 hover-text-white tp-round-4 d-inline-block"><?php echo wp_kses_post($item['block']); ?></a>
								         <?php endif; ?>
								      </div>
								   <?php endforeach; ?>
                        </div>
                        <div class="tp-map-salon-addres">
								   <?php
									$contacts = $settings['salon_contacts'];
									$total_contacts = count($contacts);
									foreach ($contacts as $index => $contact) :
										$is_last = ($index === $total_contacts - 1);
									?>
								      <div class="d-flex <?php echo !$is_last ? 'mb-20' : ''; ?>">
								      	<?php if (!empty($contact['icon_image']['url'])) : ?>
								         <span class="mr-20">
								             <img src="<?php echo esc_url($contact['icon_image']['url']); ?>" alt="">
								         </span>
								         <?php endif; ?>
								         <div>
								            <?php if (!empty($contact['label'])) : ?>
								               <span class="tp-ff-roboto fw-500 fs-18 ls-m-2 tp-text-common-white d-block mb-10"><?php echo wp_kses_post($contact['label']); ?></span>
								            <?php endif; ?>
								            
								            <?php if (!empty($contact['links']) && is_array($contact['links'])) : ?>
												   <?php foreach ($contact['links'] as $link) : ?>
												      <?php if (!empty($link['link_contact']) && !empty($link['contact_info'])) : ?>
												         <?php
															$url = !empty($link['link_contact']['url']) ? $link['link_contact']['url'] : '#';
															?>
															<a href="<?php echo esc_url($url); ?>" class="tp-ff-roboto underline-white hover-text-white tp-text-rgba-3 lh-24">
												            <?php echo wp_kses_post($link['contact_info']); ?>
												         </a>
												      <?php endif; ?>
												   <?php endforeach; ?>
												<?php endif; ?>
								         </div>
								      </div>
								   <?php endforeach; ?>
								</div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php endif; ?>
	    <?php if (is_admin())
		  { ?>
		<script type="text/javascript">
		</script>
		<?php }  ?>
	<?php
	}

}