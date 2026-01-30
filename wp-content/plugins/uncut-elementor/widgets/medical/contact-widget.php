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
class BdevsContactMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-contact-medical';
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
		return __( 'Contact Medical', 'bdevs-elementor' );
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
		return [ 'medical-elementor' ];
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
					'style_1' => esc_html__( 'Contact Area', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Contact Address', 'bdevs-elementor' ),
					'style_3' => esc_html__( 'Contact Services', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout2',
			[
				'label' => esc_html__( 'Contact Area', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_1']
                ],
			]
		);

		$this->add_control(
			'title_1',
			[
				'label'       => __( 'Time Work Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Time Work Title', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Time Work', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
	                [
	                    'name' => 'label',
	                    'label' => esc_html__( 'Label', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXT,
	                    'default' => '07:00 AM - 12:00PM',
	                    'label_block' => true,
	                ],
	                [
	                    'name' => 'info',
	                    'label' => esc_html__( 'Info', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'default' => 'Saturday - Monday',
	                ],
                ],
                'title_field' => '{{{ label }}}',
            ]
      	);

		$this->add_control(
			'title_2',
			[
				'label'       => __( 'Location Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Location Title', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'location',
			[
				'label'       => __( 'Location', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Enter your location.', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'link_location',
			[
				'label'       => __( 'Link Location', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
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
						'name'        => 'chose_style',
						'label'       => esc_html__( 'Select Type', 'bdevs-elementor' ),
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
	                    'name' => 'icon',
	                    'label' => esc_html__( 'Icon Class', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXT,
	                    'default' => 'fa-facebook-f',
	                    'label_block' => true,
	                    'condition' => [
		                    'chose_style' => ['1']
		                ],
	                ],
	                [
	                    'name' => 'link_social',
	                    'label' => esc_html__( 'Link Social', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'placeholder' => 'https://your-link.com',
	                ],
                ],
                'title_field' => '{{{ icon }}}',
            ]
      	);

      	$this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout3',
			[
				'label' => esc_html__( 'Contact Address', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_2']
                ],
			]
		);

		$this->add_control(
			'bg_image',
			[
				'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'address_1',
			[
				'label'       => __( 'Address 1', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('China', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'address_2',
			[
				'label'       => __( 'Address 2', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Australia', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
            'tabs3',
            [
                'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
	                    'name' => 'label_3',
	                    'label' => esc_html__( 'Label', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXT,
	                    'default' => 'Label',
	                    'label_block' => true,
	                ],
	                [
	                    'name' => 'description_3',
	                    'label' => esc_html__( 'Description', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'default' => __('Write your short description here.', 'bdevs-elementor'),
	                ],
	                [
	                    'name' => 'contact_info',
	                    'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'default' => 'Contact Info',
	                    'label_block' => true,
	                ],
	                [
	                    'name' => 'link_contact',
	                    'label' => esc_html__( 'Link Contact', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'placeholder' => 'https://your-link.com',
	                ],
                ],
                'title_field' => '{{{ label_3 }}}',
            ]
      	);

      	$this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout4',
			[
				'label' => esc_html__( 'Contact Services', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_3']
                ],
			]
		);

		$this->add_control(
			'featured_image',
			[
				'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'title_3',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'tabs4',
			[
				'label' => esc_html__( 'Items', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'        => 'chose_style4',
						'label'       => esc_html__( 'Select Style', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( 'Normal', 'bdevs-elementor' ),
								'2'  => esc_html__( 'Active', 'bdevs-elementor' ),
							],
							'default'   => '1',
						'label_block' => true,
					],
					[
						'name'        => 'contact_title',
						'label'       => esc_html__( 'Contact Title', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Contact Title' , 'bdevs-elementor' ),
						'label_block' => true,
					],
					[
						'name'        => 'contact_info_4',
						'label'       => esc_html__( 'Contact Info', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Contact Info' , 'bdevs-elementor' ),
						'label_block' => true,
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-contact-area pt-165 mb-30">
	        <div class="container">
	            <div class="row" data-anime='{"el": "childs", "translateY": [15, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
	               <div class="col-lg-5 col-md-6">
	                  <div class="tp-contact-med-time mb-25">
	                     <h3 class="tp-ff-poppins fw-500 fs-26 ls-m-2 tp-text-common-black-4 mb-25"><?php echo wp_kses_post($settings['title_1']); ?></h3>
	                     <ul>
	                     	<?php
		                       foreach ( $settings['tabs'] as $item ) : 
		                   	?>
	                        <li>
	                           <span class="time tp-ff-roboto tp-text-grey-9 mr-35"><?php print wp_kses_post($item['label']); ?></span>
	                           <span class="tp-ff-roboto fw-500 tp-text-common-black-4"><?php print wp_kses_post($item['info']); ?></span>
	                        </li>
	                        <?php endforeach; ?>
	                     </ul>
	                  </div>
	               </div>
	               <div class="col-lg-3 col-md-6">
	                  <div class="tp-contact-med-address mb-25">
	                     <h3 class="tp-ff-poppins fw-500 fs-26 ls-m-2 tp-text-common-black-4 mb-25"><?php echo wp_kses_post($settings['title_2']); ?></h3>
	                     <a class="tp-ff-roboto tp-text-grey-3 lh-32" href="<?php echo wp_kses_post($settings['link_location']); ?>" target="_blank"><?php echo wp_kses_post($settings['location']); ?></a>
	                  </div>
	               </div>
	               <div class="col-lg-4 col-md-6">
	                  <div class="tp-footer-digi-sicial tp-contact-med-social-ico mb-25">
	                  	   <?php
		                       foreach ( $settings['tabs2'] as $item ) : 
		                   ?>
		                   <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
                           <a href="<?php print wp_kses_post($item['link_social']); ?>"><i class="fa-brands <?php print wp_kses_post($item['icon']); ?>"></i></a>
                           <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                           <a href="<?php print wp_kses_post($item['link_social']); ?>">
                              <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
                           </a>
                           <?php endif; ?>
                           <?php endforeach; ?>
	                  </div>
	               </div>
	            </div>
	        </div>
	    </div>
    	<?php elseif( $chose_style == 'style_2' ): ?>
    	<div class="tp-contact-country-img-wrap fix p-relative pt-175">
	        <div class="container-fluid p-0">
	            <div class="row">
	               <div class="col-lg-12">
	                  <div class="tp-contact-country-img">
	                  	 <?php if (!empty($settings['bg_image']['url'])): ?>
	                     <img class="w-100" src="<?php echo wp_kses_post($settings['bg_image']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <div class="tp-contact-country-info" data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                        <div class="d-flex flex-wrap">
	                           <h4 class="tp-ff-poppins fw-600 fs-50 ls-m-2 tp-text-common-white mr-80 mb-20"><?php echo wp_kses_post($settings['address_1']); ?></h4>
	                           <h4 class="tp-ff-poppins fw-600 fs-50 ls-m-2 tp-text-rgba-3 mb-20"><?php echo wp_kses_post($settings['address_2']); ?></h4>
	                        </div>
	                        <div class="row">
	                           <?php
			                       foreach ( $settings['tabs3'] as $item ) : 
			                   ?>
	                           <div class="col-lg-6 col-md-6">
	                              <div class="mb-30">
	                              	 <?php if (!empty($item['label_3'])) : ?>
	                                 <span class="tp-ff-poppins fw-500 fs-20 ls-m-2 tp-text-common-white mb-10 d-inline-block"><?php print wp_kses_post($item['label_3']); ?></span>
	                                 <?php endif; ?>
	                                 <?php if (!empty($item['description_3'])) : ?>
	                                 <p class="tp-ff-roboto lh-26 tp-text-rgba-3 mb-25"><?php print wp_kses_post($item['description_3']); ?></p>
	                                 <?php endif; ?>
	                                 <a class="tp-ff-poppins fw-500 fs-20 ls-m-2 tp-text-common-white hover-text-white underline-white" href="<?php print wp_kses_post($item['link_contact']); ?>"><?php print wp_kses_post($item['contact_info']); ?></a>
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
    	<?php elseif( $chose_style == 'style_3' ): ?>
    	<div class="tp-contact-service-area pt-140 pb-110">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-7">
                  <div class="atropos" data-atropos>
                     <div class="atropos-scale">
                         <div class="atropos-rotate">
                             <div class="atropos-inner text-center w-100 overflow-visible">
                                 <div data-atropos-offset="-5">
                                    <div class="tp-contact-service-thumb mr-100 mb-30">
                                       <?php if (!empty($settings['featured_image']['url'])): ?>
                                       <img class="w-100" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="faq">
                                       <?php endif; ?>
                                    </div>
                                 </div>
                             </div> 
                         </div>
                     </div>
                 </div>
               </div>
               <div class="col-lg-5">
                  <div class="tp-faq-digi-wrap tp-custom-accordion tp-faq-med-wrap">
                     <h2 class="tp-ff-poppins tp-text-common-black-4 fs-50 fs-lg-40 fs-md-45 fw-600 ls-m-2 lh-110-per mb-50"><?php echo wp_kses_post($settings['title_3']); ?></h2>
                     <div class="tp-faq-digi-wrap-accordion tp-faq-cpr-2-wrap">
                        <div class="accordion" id="accordionExample"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        	<?php $i=0;
                             foreach ( $settings['tabs4'] as $item ) : 
                             $i++;
                        	?>
                        	<?php if( wp_kses_post($item['chose_style4']) == '1'): ?> 
                        	<div class="accordion-items mb-20">
                              <h2 class="accordion-header tp-ff-poppins fw-500 fs-20 lh-16 ls-m-2">
                                 <button class="accordion-buttons collapsed fw-500" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                    <?php print wp_kses_post($item['contact_title']); ?>
                                    <span class="accordion-icon"></span>
                                 </button>
                              </h2>
                              <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse"
                                 data-bs-parent="#accordionExample">
                                 <div class="accordion-body">
                                    <p>
                                       <?php print wp_kses_post($item['contact_info_4']); ?>
                                    </p>
                                 </div>
                              </div>
                           </div>
                           <?php elseif( wp_kses_post($item['chose_style4']) == '2'): ?>
                           <div class="accordion-items tp-faq-active mb-20">
                              <h2 class="accordion-header  tp-ff-poppins fw-500 fs-20 lh-16 ls-m-2">
                                 <button class="accordion-buttons fw-500" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                    <?php print wp_kses_post($item['contact_title']); ?>
                                    <span class="accordion-icon"></span>
                                 </button>
                              </h2>
                              <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse show"
                                 data-bs-parent="#accordionExample">
                                 <div class="accordion-body">
                                    <p>
                                       <?php print wp_kses_post($item['contact_info_4']); ?>
                                    </p>
                                 </div>
                              </div>
                           </div>
                           <?php endif; ?>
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