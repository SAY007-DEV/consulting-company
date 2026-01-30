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
class BdevsProvideDigital extends \Elementor\Widget_Base {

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
		return 'bdevs-provide-digital';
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
		return __( 'Provide Digital', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Provide widget icon.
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
	 * Retrieve the list of categories the Bdevs Provide widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'digital-elementor' ];
	}

	public function get_keywords() {
		return [ 'provide' ];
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
				'label' => esc_html__( 'Provide', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
         'chose_style',
         [
            'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
            'type'      => Controls_Manager::SELECT,
            'options'   => [
               'style_1' => esc_html__( 'Style 1', 'bdevs-elementor' ),
               'style_2' => esc_html__( 'Style 2', 'bdevs-elementor' ),
            ],
            'default'   => 'style_1',
         ]
      );

	   $this->add_control(
	        'title',
	        [
	            'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Title', 'bdevs-elementor' ),
	        ]
	   );

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Provide Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'condition' => [
	                 'chose_style' => ['style_1']
	            	],
                'fields' => [

               [
						'name'        => 'chose_style',
						'label'       => esc_html__( 'Select Style', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( 'Title + Description + Image', 'bdevs-elementor' ),
								'2'  => esc_html__( 'Title + Description', 'bdevs-elementor' ),
								'3'  => esc_html__( 'Title + Image', 'bdevs-elementor' ),
							],
							'default'   => '2',
						'label_block' => true,
					],
               [
						'name'        => 'column_style',
						'label'       => esc_html__( 'Select Column', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( '2 Columns', 'bdevs-elementor' ),
								'2'  => esc_html__( '3 Columns', 'bdevs-elementor' ),
								'3'  => esc_html__( '4 Columns', 'bdevs-elementor' ),
							],
							'default'   => '3',
						'label_block' => true,
					],
					[
                  'name' => 'bg_color',
                  'label' => esc_html__( 'Background Color', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'default' => '#b0f6ff',
             	],
					[
						'name'    => 'shape_image',
						'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
              	[
                  'name' => 'title',
                  'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => 'Title',
                  'label_block' => true,
              ],
              [
                  'name' => 'description',
                  'label' => esc_html__( 'Description', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'default' => 'Write your description here.',
              ],
              [
                  'name' => 'count',
                  'label' => esc_html__( 'Count', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => '100%',
                  'label_block' => true,
              ],
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
            ]
        );

		$this->add_control(
            'tabs3',
            [
                'label' => esc_html__( 'Provide Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'condition' => [
	                 'chose_style' => ['style_2']
	            	],
                'fields' => [

	               [
							'name'        => 'chose_style_3',
							'label'       => esc_html__( 'Select Style', 'bdevs-elementor' ),
							'type'        => Controls_Manager::SELECT,
							'dynamic'     => [ 'active' => true ],
							'options'   => [
									'1' => esc_html__( 'With Button', 'bdevs-elementor' ),
									'2'  => esc_html__( 'With Images', 'bdevs-elementor' ),
								],
								'default'   => '1',
							'label_block' => true,
						],
						[
	                  'name' => 'bg_color_3',
	                  'label' => esc_html__( 'Background Color', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXTAREA,
	                  'default' => '#b0f6ff',
	             	],
	             	[
	                  'name' => 'number',
	                  'label' => esc_html__( 'Number', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXT,
	                  'default' => '01',
	                  'label_block' => true,
	              	],
						[
							'name'    => 'shape_image_3',
							'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
							'type'    => Controls_Manager::MEDIA,
							'dynamic' => [ 'active' => true ],
							'default'     => esc_html__( '' , 'bdevs-elementor' ),
						],

						[
							'name'    => 'shape_image_4',
							'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
							'type'    => Controls_Manager::MEDIA,
							'dynamic' => [ 'active' => true ],
							'default'     => esc_html__( '' , 'bdevs-elementor' ),
							'condition' => [
		                 'chose_style_3' => ['2']
		            	],
						],
	              	[
	                  'name' => 'title_3',
	                  'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXTAREA,
	                  'default' => 'Title',
	                  'label_block' => true,
	              ],
	              	[
	                  'name' => 'description_3',
	                  'label' => esc_html__( 'Description', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXTAREA,
	                  'default' => 'Write your description here.',
	              	],
	              	[
	                  'name' => 'btn_text_1',
	                  'label' => esc_html__( 'Button Text 1', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXT,
	                  'default' => 'Button 1',
	                  'label_block' => true,
	                  'condition' => [
		                 'chose_style_3' => ['1']
		            	],
	              	],
	              	[
	                  'name' => 'btn_link_1',
	                  'label' => esc_html__( 'Button Link 1', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXTAREA,
	                  'placeholder' => 'https://your-link.com',
	                  'condition' => [
		                 'chose_style_3' => ['1']
		            	],
	              	],
	              	[
	                  'name' => 'btn_text_2',
	                  'label' => esc_html__( 'Button Text 2', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXT,
	                  'default' => 'Button 2',
	                  'label_block' => true,
	                  'condition' => [
		                 'chose_style_3' => ['1']
		            	],
	              	],
	              	[
	                  'name' => 'btn_link_2',
	                  'label' => esc_html__( 'Button Link 2', 'bdevs-elementor' ),
	                  'type' => Controls_Manager::TEXTAREA,
	                  'placeholder' => 'https://your-link.com',
	                  'condition' => [
		                 'chose_style_3' => ['1']
		            	],
	              	],
               ],
               'default' => [],
               'title_field' => '{{{ title_3 }}}',
            ]
        );

		$this->add_control(
            'tabs2',
            [
                'label' => esc_html__( 'Provide Lists', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
              	[
                  'name' => 'provide_list',
                  'label' => esc_html__( 'List Text', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'default' => 'Write your Text here.',
              	],
                ],
                'default' => [],
                'title_field' => '{{{ provide_list }}}',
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
		<div class="tp-provide-area tp-whitest-bg pt-145 pb-140">
         <div class="container">
         	<?php if (!empty($settings['title'])): ?>
            <div class="row justify-content-center">
               <div class="col-lg-10">
                  <div class="tp-provide-digi-title text-center mb-70" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="lh-1 fs-60 fs-lg-45 fs-xs-40"><?php echo wp_kses_post($settings['title']); ?></h2>
                  </div>
               </div>
            </div>
            <?php endif; ?>
            <div class="row" data-anime='{"el": "childs", "translateY": [30, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
            	<?php  
                  foreach ($settings['tabs'] as $item) :
               ?>
               <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
               <?php if( wp_kses_post($item['column_style']) == '1'): ?>
               <div class="col-xl-6 col-lg-12 mb-30">
               <?php elseif( wp_kses_post($item['column_style']) == '2'): ?>
               <div class="col-xl-4 col-lg-6 col-md-6 mb-30">
               <?php elseif( wp_kses_post($item['column_style']) == '3'): ?>
               <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
               <?php endif; ?>
                  <div class="tp-provide-digi-item gradiant-bg tp-round-10 p-relative z-index-1" style="background: <?php print wp_kses_post($item['bg_color']); ?>;">
                  	<?php if (!empty($item['shape_image']['url'])) : ?>
                     <img class="tp-provide-digi-shape" src="<?php echo esc_url($item['shape_image']['url']); ?>" alt="">
                     <?php endif; ?>
                     <h3 class="fs-52 mb-160"><?php print wp_kses_post($item['count']); ?></h3>
                     <h6 class="fs-20 tp-ff-body"><?php print wp_kses_post($item['title']); ?></h6>
                     <p class="fs-14 fw-500 lg-22"><?php print wp_kses_post($item['description']); ?></p>
                  </div>
               </div>
               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
               <?php if( wp_kses_post($item['column_style']) == '1'): ?>
               <div class="col-xl-6 col-lg-12 mb-30">
               <?php elseif( wp_kses_post($item['column_style']) == '2'): ?>
               <div class="col-xl-4 col-lg-6 col-md-6 mb-30">
               <?php elseif( wp_kses_post($item['column_style']) == '3'): ?>
               <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
               <?php endif; ?>
                  <div class="tp-provide-digi-item gradiant-bg-2 tp-round-10" style="background: <?php print wp_kses_post($item['bg_color']); ?>;">
                     <h3 class="fs-52 mb-160"><?php print wp_kses_post($item['count']); ?></h3>
                     <h6 class="fs-20 tp-ff-body"><?php print wp_kses_post($item['title']); ?></h6>
                     <p class="fs-14 fw-500 lg-22"><?php print wp_kses_post($item['description']); ?></p>
                  </div>
               </div>
               <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
               <?php if( wp_kses_post($item['column_style']) == '1'): ?>
               <div class="col-xl-6 col-lg-12 mb-30">
               <?php elseif( wp_kses_post($item['column_style']) == '2'): ?>
               <div class="col-xl-4 col-lg-6 col-md-6 mb-30">
               <?php elseif( wp_kses_post($item['column_style']) == '3'): ?>
               <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
               <?php endif; ?>
                  <div class="tp-provide-digi-item gradiant-bg-3 tp-round-10 p-relative z-index-1" style="background: <?php print wp_kses_post($item['bg_color']); ?>;">
                     <h6 class="fs-20 tp-ff-body mb-20 ml-40"><?php print wp_kses_post($item['title']); ?></h6>
                     <?php if (!empty($item['shape_image']['url'])) : ?>
                     <img class="tp-provide-digi-shape-2" src="<?php echo esc_url($item['shape_image']['url']); ?>" alt="">
                     <?php endif; ?>
                  </div>
               </div>
            	<?php endif; ?>
               <?php endforeach; ?>
               <?php if (!empty($settings['tabs2'])): ?>
               <div class="col-lg-12">
                  <div class="tp-provide-digi-list pt-30">
                     <ul>
                     	<?php  
			                  foreach ($settings['tabs2'] as $item) :
			               ?>
                        <li>
                           <span>
                              <svg width="12" height="9" viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M11 1L4.125 7.875L1 4.75" stroke="#072032" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </span>
                           <?php print wp_kses_post($item['provide_list']); ?>
                        </li>
                     	<?php endforeach; ?>
                     </ul>
                  </div>
               </div>
               <?php endif; ?>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-provide-area pt-145 pb-140">
         <div class="container">
         	<?php if (!empty($settings['title'])): ?>
            <div class="row">
               <div class="col-xl-9 col-lg-10">
                  <div class="tp-provide-digi-title mb-60" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="lh-1 fs-60 fs-lg-45 fs-xs-40"><?php echo wp_kses_post($settings['title']); ?></h2>
                  </div>
               </div>
            </div>
            <?php endif; ?>
            <div class="row" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
            	<?php  
                  foreach ($settings['tabs3'] as $item) :
               ?>
               <?php if( wp_kses_post($item['chose_style_3']) == '1'): ?>
               <div class="col-xl-7 col-lg-9 mb-30">
                  <div class="tp-provide-digi-item gradiant-bg-4 tp-round-10 p-relative z-index-1" style="background: <?php print wp_kses_post($item['bg_color_3']); ?>;">
                  	<?php if (!empty($item['shape_image_3']['url'])) : ?>
                     <img class="tp-provide-digi-shape-3" src="<?php echo esc_url($item['shape_image_3']['url']); ?>" alt="">
                     <?php endif; ?>
                     <h3 class="tp-provide-digi-number"><?php print wp_kses_post($item['number']); ?></h3>
                     <h6 class="fs-36 fs-xs-28 tp-ff-body lh-117-per mb-15"><?php print wp_kses_post($item['title_3']); ?></h6>
                     <p class="fs-16 lh-26 mb-40"><?php print wp_kses_post($item['description_3']); ?></p>
                     <div class="tp-hero-btn">
                     	<?php if (!empty($item['btn_text_1'])) : ?>
                        <a href="<?php print wp_kses_post($item['btn_link_1']); ?>" class="tp-btn-lg mb-10 tp-round-10 mr-15 fs-16 tp-bg-common-white border-1px border-white tp-text-common-black fw-600 d-inline-block tp-btn-switch-animation">
                           <span class="d-flex align-items-center justify-content-center">
                              <span class="btn-text"><?php print wp_kses_post($item['btn_text_1']); ?></span>
                              <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                              <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                           </span> 
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($item['btn_text_2'])) : ?>
                        <a href="<?php print wp_kses_post($item['btn_link_2']); ?>" class="tp-btn-lg mb-10 tp-round-10 fs-16 bg-transparent border-1px border-dark tp-text-common-black fw-600 d-inline-block tp-btn-switch-animation">
                           <span class="d-flex align-items-center justify-content-center">
                              <span class="btn-text"><?php print wp_kses_post($item['btn_text_2']); ?></span>
                              <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                              <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                           </span> 
                        </a>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
            	<?php elseif( wp_kses_post($item['chose_style_3']) == '2'): ?>
               <div class="col-xl-5 col-lg-8 mb-30">
                  <div class="tp-provide-digi-item gradiant-bg-5 tp-round-10 text-center p-relative z-index-1" style="background: <?php print wp_kses_post($item['bg_color_3']); ?>;">
                     <h3 class="tp-provide-digi-number number-2"><?php print wp_kses_post($item['number']); ?></h3>
                     <h6 class="fs-26 tp-ff-body"><?php print wp_kses_post($item['title_3']); ?></h6>
                     <p class="fs-16 fw-500 lg-22 mb-55"><?php print wp_kses_post($item['description_3']); ?></p>
                     <div class="row gx-20 justify-content-end">
                     	<?php if (!empty($item['shape_image_3']['url'])) : ?>
                        <div class="col-6 align-content-end">
                           <div class="tp-provide-digi-chart">
                              <img class="w-100" src="<?php echo esc_url($item['shape_image_3']['url']); ?>" alt="">
                           </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($item['shape_image_4']['url'])) : ?>
                        <div class="col-6 align-content-end">
                           <div class="tp-provide-digi-chart">
                              <img class="w-100" src="<?php echo esc_url($item['shape_image_4']['url']); ?>" alt="">
                           </div>
                        </div>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <?php endif; ?>
               <?php endforeach; ?>
               <?php if (!empty($settings['tabs2'])): ?>
               <div class="col-lg-12">
                  <div class="tp-provide-digi-list list-2 pt-30">
                     <ul>
                     	<?php  
			                  foreach ($settings['tabs2'] as $item) :
			               ?>
                        <li>
                           <span>
                              <svg width="12" height="9" viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M11 1L4.125 7.875L1 4.75" stroke="#072032" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </span>
                           <?php print wp_kses_post($item['provide_list']); ?>
                        </li>
                     	<?php endforeach; ?>
                     </ul>
                  </div>
               </div>
               <?php endif; ?>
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