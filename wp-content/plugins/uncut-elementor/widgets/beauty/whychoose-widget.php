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
class BdevsWhyChooseBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-whychoose-beauty';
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
		return __( 'Why Choose Beauty', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs About widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-favorite';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs About widget belongs to.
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
		return [ 'whychoose' ];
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
				'label' => esc_html__( 'Why Choose', 'bdevs-elementor' ),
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
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_3',
			[
				'label'   => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
			'btn_image',
			[
				'label'   => esc_html__( 'Button Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

	    $this->add_control(
	         'btn_text',
	         [
	            'label'       => __( 'Button Text', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('Button', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
           'btn_link',
           [
               'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
           ]
       	);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading2',
			[
				'label' => esc_html__( 'Feature List', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Left Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
	                     'name'    => 'icon_image',
	                     'label'   => esc_html__('Icon Image', 'bdevs-elementor' ),
	                     'type'    => Controls_Manager::MEDIA,
	                     'dynamic' => [ 'active' => true ],
	                     'default'     => esc_html__( '' , 'bdevs-elementor' ),
	                ],
                    [
                        'name' => 'text',
                        'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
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
                'label' => esc_html__( 'Right Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
	                     'name'    => 'icon_image_2',
	                     'label'   => esc_html__('Icon Image', 'bdevs-elementor' ),
	                     'type'    => Controls_Manager::MEDIA,
	                     'dynamic' => [ 'active' => true ],
	                     'default'     => esc_html__( '' , 'bdevs-elementor' ),
	                ],
                    [
                        'name' => 'text_2',
                        'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Text',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ text_2 }}}',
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
		<div class="tp-service-area pt-120 pb-65">
	         <div class="container container-1230">
	            <div class="row gx-24 align-items-center">
	               <div class="col-xl-7 col-lg-6">
	                  <div class="tp-faq-cpr-thumb tp-service-med-2-thumb p-relative mb-30 mr-80">
	                     <div class="atropos" data-atropos>
	                        <div class="atropos-scale">
	                            <div class="atropos-rotate">
	                                <div class="atropos-inner text-center w-100 overflow-visible">
	                                	<?php if (!empty($settings['featured_image']['url'])): ?>
	                                    <div data-atropos-offset="-5">
	                                       <img class="w-100" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="faq">
	                                    </div>
	                                    <?php endif; ?>
	                                </div> 
	                            </div>
	                        </div>
	                    </div>
	                     <?php if (!empty($settings['shape_image_1']['url'])): ?>
	                     <img class="tp-faq-cpr-shape p-absolute updown" src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_2']['url'])): ?>
	                     <img class="tp-faq-cpr-shape-2 p-absolute left-right d-none d-sm-block" src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_3']['url'])): ?>
	                     <img class="tp-service-med-2-shape p-absolute updown d-none d-sm-block" src="<?php echo wp_kses_post($settings['shape_image_3']['url']); ?>" alt="">
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-xl-5 col-lg-6">
	                  <div class="tp-service-med-2-content-wrap mb-30">
	                     <div class="tp-service-title-wrap" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     	<?php if (!empty($settings['title'])) : ?>
	                        <h2 class="tp-ff-yeseva fw-400 fs-50 fs-lg-45 fs-xs-35 ls-m-2 tp-text-common-sky mb-20"><?php print wp_kses_post($settings['title']); ?></h2>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['description'])) : ?>
	                        <p class="tp-ff-roboto tp-text-grey-11 fs-16 lh-30 ls-0 mb-55"><?php print wp_kses_post($settings['description']); ?></p>
	                        <?php endif; ?>
	                        <div class="row gx-0 mb-55">
	                           <div class="col-lg-6 col-md-4 col-sm-6">
	                              <div class="tp-service-med-2-list">
	                                 <ul>
	                                 	<?php
					                     	foreach ( $settings['tabs'] as $item ) : 
					                	?>
	                                    <li class="borders">
	                                       <span class="mr-20">
	                                          <img src="<?php echo wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                                       </span>
	                                       <h3 class="tp-ff-roboto fw-500 fs-20 ls-m-2 tp-text-common-sky mb-0"><?php echo wp_kses_post($item['text']); ?></h3>
	                                    </li>
	                                    <?php endforeach; ?>
	                                 </ul>
	                              </div>
	                           </div>
	                           <div class="col-lg-6 col-md-4 col-sm-6">
	                              <div class="tp-service-med-2-list list-2">
	                                 <ul>
	                                 	<?php
					                     	foreach ( $settings['tabs2'] as $item ) : 
					                	?>
	                                    <li>
	                                       <span class="mr-20">
	                                          <img src="<?php echo wp_kses_post($item['icon_image_2']['url']); ?>">
	                                       </span>
	                                       <h3 class="tp-ff-roboto fw-500 fs-20 ls-m-2 tp-text-common-sky mb-0"><?php echo wp_kses_post($item['text_2']); ?></h3>
	                                    </li>
	                                    <?php endforeach; ?>
	                                 </ul>
	                              </div>
	                           </div>
	                        </div>
	                        <?php if (!empty($settings['btn_text'])) : ?>
	                        <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text fs-16 bg-hover-black p-relative tp-round-10 d-inline-block hover-text-white tp-bg-theme-3 tp-text-common-white fw-500 tp-ff-roboto lh-26">
	                           <span class="tp-btn-salon-lg">
	                              <span class="mr-5">
	                                 <img src="<?php print wp_kses_post($settings['btn_image']['url']); ?>" alt="">
	                              </span>
	                              <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
	                           </span>
	                        </a>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	            </div>
	         </div>
	      </div>
	<?php
	}

}