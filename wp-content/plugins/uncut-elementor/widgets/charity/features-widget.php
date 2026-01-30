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
class BdevsFeaturesCharity extends \Elementor\Widget_Base {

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
		return 'bdevs-features-charity';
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
		return __( 'Features Charity', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Features widget icon.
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
	 * Retrieve the list of categories the Bdevs Features widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'charity-elementor' ];
	}

	public function get_keywords() {
		return [ 'features' ];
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
				'label' => esc_html__( 'Features', 'bdevs-elementor' ),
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
	        'shape_image',
	        [
            'label' => esc_html__( 'Shape Image', 'bdevs-elementor' ),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
            ],
	        ]
	    );

		$this->add_control(
	        'bg_image',
	        [
            'label' => esc_html__( 'Background Image', 'bdevs-elementor' ),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_2']
            ],
	        ]
	    );

		$this->add_control(
	        'shape_image_1',
	        [
            'label' => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_2']
            ],
	        ]
	   );

	   $this->add_control(
	        'shape_image_2',
	        [
            'label' => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_2']
            ],
	        ]
	   );

	   $this->add_control(
	        'shape_image_3',
	        [
            'label' => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_2']
            ],
	        ]
	   );

	   $this->add_control(
	        'subtitle',
	        [
	            'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'label_block' => true,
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
           'text_underline',
           [
               'label' => esc_html__( 'Text Underline', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Underline', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      );

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
	                 'chose_style' => ['style_1']
	             ],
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
								'3'  => esc_html__( '2 Columns', 'bdevs-elementor' ),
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
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
            ]
        );

		$this->add_control(
         'tabs2',
         [
             'label' => esc_html__( 'Items', 'bdevs-elementor' ),
             'condition' => [
                 'chose_style' => ['style_2']
             ],
             'type' => Controls_Manager::REPEATER,
             'fields' => [
             	[
					'name'        => 'chose_style2',
					'label'       => esc_html__( 'Select Column', 'bdevs-elementor' ),
					'type'        => Controls_Manager::SELECT,
					'dynamic'     => [ 'active' => true ],
					'options'   => [
							'1' => esc_html__( '4 Columns', 'bdevs-elementor' ),
							'2'  => esc_html__( '3 Columns', 'bdevs-elementor' ),
							'3'  => esc_html__( '2 Columns', 'bdevs-elementor' ),
						],
						'default'   => '1',
					'label_block' => true,
				],
				[
					'name'    => 'featured_image2',
					'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
					'type'    => Controls_Manager::MEDIA,
					'dynamic' => [ 'active' => true ],
					'default'     => esc_html__( '' , 'bdevs-elementor' ),
				],
				[
					'name'    => 'icon_image2',
					'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
					'type'    => Controls_Manager::MEDIA,
					'dynamic' => [ 'active' => true ],
					'default'     => esc_html__( '' , 'bdevs-elementor' ),
				],
           [
               'name' => 'title2',
               'label' => esc_html__( 'Title', 'bdevs-elementor' ),
               'type' => Controls_Manager::TEXT,
               'default' => 'Title',
               'label_block' => true,
           ],
           [
               'name' => 'description2',
               'label' => esc_html__( 'Description', 'bdevs-elementor' ),
               'type' => Controls_Manager::TEXTAREA,
               'default' => 'Write your description here.',
           ],
           [
               'name' => 'link2',
               'label' => esc_html__( 'Link', 'bdevs-elementor' ),
               'type' => Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
           ],
          ],
          'default' => [],
          'title_field' => '{{{ title2 }}}',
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
		<div class="tp-feature-area p-relative pb-105">
			<?php if (!empty($settings['shape_image']['url'])): ?>
         <img class="tp-feature-crt-shape p-absolute" data-parallax='{"y": -300, "smoothness": 30}' src="<?php echo esc_url($settings['shape_image']['url']); ?>" alt="">
         <?php endif; ?>
         <div class="container container-1230">
         	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])): ?>
            <div class="row gx-24">
               <div class="col-lg-12">
                  <div class="mb-65" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])): ?>
                     <span class="tp-ff-open fw-600 fs-18 tp-text-theme-4 mb-15 d-inline-block"><?php echo wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <h2 class="tp-crt-section-title tp-ff-libre fs-40 fs-xs-35 ls-m-1 tp-text-common-black-2"><?php echo wp_kses_post($settings['title']); ?>
                     	<?php if (!empty($settings['text_underline'])): ?>
                        <span class="title-underline">
                           <?php echo wp_kses_post($settings['text_underline']); ?>
                           <svg width="145" height="15" viewBox="0 0 145 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" clip-rule="evenodd" d="M0.264924 14.9966C47.4457 4.3766 94.9821 3.22026 141.797 9.81808C142.726 9.94945 144.108 8.81146 144.223 7.05592C144.34 5.26818 143.044 3.86426 142.112 3.71676C94.9457 -3.7761 47.5923 0.255328 0.190245 14.0472C-0.111048 14.1352 -0.0307319 15.0634 0.264924 14.9966Z" fill="#FCB006" />
                           </svg>
                        </span>
                        <?php endif; ?>
                     </h2>
                  </div>
               </div>
            </div>
            <?php endif; ?>
            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [0, 0], "translateX": [-30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
            	<?php  
               	foreach ($settings['tabs'] as $item) :
               ?>
               <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
               <div class="col-lg-3 col-md-6">
                  <div class="tp-feature-crt-item text-center mb-30">
                     <div class="p-relative d-inline-block mb-35">
                        <img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/feature/shape.png" alt="">
                        <?php if (!empty($item['icon_image']['url'])) : ?>
                        <span class="tp-feature-crt-icon p-absolute tp-text-theme-4">
                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                     </div>
                     <h3 class="tp-ff-libre fs-22 ls-m-2 tp-text-common-black-2 mb-10"><?php print wp_kses_post($item['title']); ?></h3>
                     <p class="tp-ff-open tp-text-grey-4"><?php print wp_kses_post($item['description']); ?></p>
                  </div>
               </div>
               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
               <div class="col-lg-4 col-md-6">
                  <div class="tp-feature-crt-item text-center mb-30">
                     <div class="p-relative d-inline-block mb-35">
                        <img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/feature/shape.png" alt="">
                        <?php if (!empty($item['icon_image']['url'])) : ?>
                        <span class="tp-feature-crt-icon p-absolute tp-text-theme-4">
                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                     </div>
                     <h3 class="tp-ff-libre fs-22 ls-m-2 tp-text-common-black-2 mb-10"><?php print wp_kses_post($item['title']); ?></h3>
                     <p class="tp-ff-open tp-text-grey-4"><?php print wp_kses_post($item['description']); ?></p>
                  </div>
               </div>
            	<?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
            	<div class="col-lg-6 col-md-6">
                  <div class="tp-feature-crt-item text-center mb-30">
                     <div class="p-relative d-inline-block mb-35">
                        <img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/feature/shape.png" alt="">
                        <?php if (!empty($item['icon_image']['url'])) : ?>
                        <span class="tp-feature-crt-icon p-absolute tp-text-theme-4">
                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                     </div>
                     <h3 class="tp-ff-libre fs-22 ls-m-2 tp-text-common-black-2 mb-10"><?php print wp_kses_post($item['title']); ?></h3>
                     <p class="tp-ff-open tp-text-grey-4"><?php print wp_kses_post($item['description']); ?></p>
                  </div>
               </div>
               <?php endif; ?>
               <?php endforeach; ?>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-service-area tp-service-crt-spacing-2 bg-position z-index-1 pt-135 p-relative" data-background="<?php echo esc_url($settings['bg_image']['url']); ?>">  
      	<?php if (!empty($settings['shape_image_1']['url'])): ?>
         <img class="p-absolute tp-breadcrumb-chr-shape" src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
         <?php endif; ?>
         <?php if (!empty($settings['shape_image_2']['url'])): ?>
         <img class="tp-service-crt-shape-2 p-absolute"  data-parallax='{"y": -200, "smoothness": 30}' src="<?php echo esc_url($settings['shape_image_2']['url']); ?>" alt="">
         <?php endif; ?>
         <?php if (!empty($settings['shape_image_3']['url'])): ?>
         <img class="tp-service-crt-shape-3 p-absolute" src="<?php echo esc_url($settings['shape_image_3']['url']); ?>" alt="">
         <?php endif; ?>
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-lg-12">
                  <div class="mb-55 tp-service-section-title text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])): ?>
                     <span class="tp-ff-open fw-600 fs-18 tp-text-theme-4 mb-15 d-inline-block"><?php echo wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <h2 class="tp-ff-libre fs-40 fs-xs-35 ls-m-1 tp-text-common-black-2"><?php echo wp_kses_post($settings['title']); ?>
                     	<?php if (!empty($settings['text_underline'])): ?>
                        <span class="title-underline">
                           <?php echo wp_kses_post($settings['text_underline']); ?>
                           <svg width="145" height="15" viewBox="0 0 145 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" clip-rule="evenodd" d="M0.264924 14.9966C47.4457 4.3766 94.9821 3.22026 141.797 9.81808C142.726 9.94945 144.108 8.81146 144.223 7.05592C144.34 5.26818 143.044 3.86426 142.112 3.71676C94.9457 -3.7761 47.5923 0.255328 0.190245 14.0472C-0.111048 14.1352 -0.0307319 15.0634 0.264924 14.9966Z" fill="#FCB006" />
                           </svg>
                        </span>
                        <?php endif; ?>
                     </h2>
                  </div>
               </div>
            </div>
            <div class="row gx-24" data-anime='{ "el": "childs", "perspective": [1200,1200], "scale": [1.1, 1], "rotateX": [50, 0], "opacity": [0,1], "duration": 600, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
            	<?php  
               	foreach ($settings['tabs2'] as $item) :
               ?>
               <?php if( wp_kses_post($item['chose_style2']) == '1'): ?>
               <div class="col-lg-3 col-md-6 col-sm-6">
               <?php elseif( wp_kses_post($item['chose_style2']) == '2'): ?>
               <div class="col-lg-4 col-md-6 col-sm-6">
               <?php elseif( wp_kses_post($item['chose_style2']) == '3'): ?>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <?php endif; ?>
                  <div class="tp-service-crt-wrap-2 tp-img-hover mb-40">
                     <div class="tp-service-crt-thumb p-relative fix">
                     	<?php if (!empty($item['featured_image2']['url'])) : ?>
                        <img class="tp-img-hover-inner w-100" src="<?php echo esc_url($item['featured_image2']['url']); ?>" alt="">
                        <?php endif; ?>
                        <img class="tp-service-crt-line-shape" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/service/service-2/vector.png" alt="">
                     </div>
                     <div class="tp-service-crt-content-2 text-center tp-bg-common-white">
                     	<?php if (!empty($item['icon_image2']['url'])) : ?>
                        <span class="tp-service-crt-icon-2 text-center mb-25 tp-bg-theme-4 rounded-circle d-inline-block">
                           <img src="<?php echo esc_url($item['icon_image2']['url']); ?>" alt="">
                            <span></span>
                        </span>
                        <?php endif; ?>
                        <h3 class="tp-ff-libre fs-20 ls-m-2 tp-text-common-black-2 mb-10"><a href="<?php print wp_kses_post($item['link2']); ?>" class="underline-black"><?php print wp_kses_post($item['title2']); ?></a></h3>
                        <p class="tp-ff-open ls-p tp-text-grey-4"><?php print wp_kses_post($item['description2']); ?></p>
                     </div>
                  </div>
               </div>
               
               <?php endforeach; ?>
            </div>
         </div>
      </div>
      <?php endif; ?>
      <?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
			$("[data-background").each(function () {
				$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
			});
		</script>
	  	<?php }  ?>
	<?php
	}

}