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
class BdevsServicesPizza extends \Elementor\Widget_Base {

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
		return 'bdevs-services-pizza';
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
		return __( 'Services Pizza', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Services widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-site-identity';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Services widget belongs to.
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
		return [ 'Services' ];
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
				'label' => esc_html__( 'Services', 'bdevs-elementor' ),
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
	         'bg_image',
	         [
	            'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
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
	            'label'       => __( 'Subtitle', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('Subtitle', 'bdevs-elementor'),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_2']
	            ],
	         ]
	      );

	      $this->add_control(
	         'title',
	         [
	            'label'       => __( 'Title', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Title', 'bdevs-elementor'),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_2']
	            ],
	         ]
	      );

		$this->add_control(
            'features_list',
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
								'1' => esc_html__( '6 Columns', 'bdevs-elementor' ),
								'2'  => esc_html__( '4 Columns', 'bdevs-elementor' ),
								'3'  => esc_html__( '3 Columns', 'bdevs-elementor' ),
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
                        'name' => 'count',
                        'label' => esc_html__( 'Count', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '01',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'title',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'link',
                        'label' => esc_html__( 'Link', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'https://your-link.com',
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
	                 'chose_style' => ['style_2']
	            ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'        => 'chose_style_2',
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
						'name'    => 'featured_image',
						'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
						'name'    => 'icon_image_2',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                    [
                        'name' => 'title_2',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'description_2',
                        'label' => esc_html__( 'Description', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Description',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'link_2',
                        'label' => esc_html__( 'Link', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'https://your-link.com',
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title_2 }}}',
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
		<div class="tp-feature-area pt-100 pb-85">
	         <div class="container">
	            <div class="row" data-anime='{ "el": "childs", "scale": [0, 1], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 100, "easing": "easeOutQuad" }'>
	            	<?php foreach ($settings['features_list'] as $item) : ?>
	            	<?php if( wp_kses_post($item['chose_style']) == '1'): ?>
	               <div class="col-lg-2 col-md-4 col-sm-4 col-6">
	                  <div class="tp-feature-pizza-item text-center mb-30">
	                  	 <?php if (!empty($item['link'])) : ?>
	                     <a href="<?php echo wp_kses_post($item['link']); ?>">
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <span class="d-inline-block mb-20">
	                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <h4 class="title tp-ff-staat fw-400 fs-24 ls-4 tp-text-common-black-2 p-relative"><?php echo wp_kses_post($item['title']); ?>
	                           <?php if (!empty($item['count'])) : ?>
	                           <span class="tp-feature-pizza-count tp-ff-roboto tp-bg-common-black-2 p-absolute d-inline-block rounded-circle fw-600 fs-16 tp-text-common-white"><?php echo wp_kses_post($item['count']); ?></span>
	                           <?php endif; ?>
	                        </h4>
	                     </a>
	                     <?php else: ?>
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <span class="d-inline-block mb-20">
	                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <h4 class="title tp-ff-staat fw-400 fs-24 ls-4 tp-text-common-black-2 p-relative"><?php echo wp_kses_post($item['title']); ?>
	                           <?php if (!empty($item['count'])) : ?>
	                           <span class="tp-feature-pizza-count tp-ff-roboto tp-bg-common-black-2 p-absolute d-inline-block rounded-circle fw-600 fs-16 tp-text-common-white"><?php echo wp_kses_post($item['count']); ?></span>
	                           <?php endif; ?>
	                        </h4>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	               <div class="col-lg-3 col-md-4 col-sm-4 col-6">
	                  <div class="tp-feature-pizza-item text-center mb-30">
	                  	 <?php if (!empty($item['link'])) : ?>
	                     <a href="<?php echo wp_kses_post($item['link']); ?>">
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <span class="d-inline-block mb-20">
	                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <h4 class="title tp-ff-staat fw-400 fs-24 ls-4 tp-text-common-black-2 p-relative"><?php echo wp_kses_post($item['title']); ?>
	                           <?php if (!empty($item['count'])) : ?>
	                           <span class="tp-feature-pizza-count tp-ff-roboto tp-bg-common-black-2 p-absolute d-inline-block rounded-circle fw-600 fs-16 tp-text-common-white"><?php echo wp_kses_post($item['count']); ?></span>
	                           <?php endif; ?>
	                        </h4>
	                     </a>
	                     <?php else: ?>
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <span class="d-inline-block mb-20">
	                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <h4 class="title tp-ff-staat fw-400 fs-24 ls-4 tp-text-common-black-2 p-relative"><?php echo wp_kses_post($item['title']); ?>
	                           <?php if (!empty($item['count'])) : ?>
	                           <span class="tp-feature-pizza-count tp-ff-roboto tp-bg-common-black-2 p-absolute d-inline-block rounded-circle fw-600 fs-16 tp-text-common-white"><?php echo wp_kses_post($item['count']); ?></span>
	                           <?php endif; ?>
	                        </h4>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
	               <div class="col-lg-4 col-md-4 col-sm-4 col-6">
	                  <div class="tp-feature-pizza-item text-center mb-30">
	                  	 <?php if (!empty($item['link'])) : ?>
	                     <a href="<?php echo wp_kses_post($item['link']); ?>">
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <span class="d-inline-block mb-20">
	                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <h4 class="title tp-ff-staat fw-400 fs-24 ls-4 tp-text-common-black-2 p-relative"><?php echo wp_kses_post($item['title']); ?>
	                           <?php if (!empty($item['count'])) : ?>
	                           <span class="tp-feature-pizza-count tp-ff-roboto tp-bg-common-black-2 p-absolute d-inline-block rounded-circle fw-600 fs-16 tp-text-common-white"><?php echo wp_kses_post($item['count']); ?></span>
	                           <?php endif; ?>
	                        </h4>
	                     </a>
	                     <?php else: ?>
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <span class="d-inline-block mb-20">
	                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <h4 class="title tp-ff-staat fw-400 fs-24 ls-4 tp-text-common-black-2 p-relative"><?php echo wp_kses_post($item['title']); ?>
	                           <?php if (!empty($item['count'])) : ?>
	                           <span class="tp-feature-pizza-count tp-ff-roboto tp-bg-common-black-2 p-absolute d-inline-block rounded-circle fw-600 fs-16 tp-text-common-white"><?php echo wp_kses_post($item['count']); ?></span>
	                           <?php endif; ?>
	                        </h4>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <?php endforeach; ?>
	            </div>
	         </div>
	      </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-service-area tp-service-pizza-2 bg-position pt-155 pb-120" data-background="<?php echo wp_kses_post($settings['bg_image']['url']); ?>">
	         <div class="container container-1230">
	            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	               <?php if (!empty($settings['subtitle']) || !empty($settings['title'])): ?>
	               <div class="col-lg-12">
	                  <div class="tp-pizza-title-wrap text-center mb-50">
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="mb-20 d-inline-block tp-text-theme-5 fw-600 fs-16 ls-2 tp-ff-roboto"><i class="fa-sharp fa-solid fa-minus"></i> <?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <?php foreach ($settings['tabs'] as $item) : ?>
	               <?php if( wp_kses_post($item['chose_style_2']) == '1'): ?>
	               <div class="col-lg-3 col-md-6 col-sm-6">
	                  <div class="tp-service-crt-wrap-2 tp-img-hover mb-40">
	                  	 <?php if (!empty($item['featured_image']['url'])) : ?>
	                     <div class="tp-service-crt-thumb p-relative fix">
	                        <img class="tp-img-hover-inner w-100" src="<?php echo esc_url($item['featured_image']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-service-crt-content-2 text-center tp-bg-common-white">
	                     	<?php if (!empty($item['icon_image_2']['url'])) : ?>
	                        <span class="tp-service-crt-icon-2 text-center mb-25 tp-bg-common-white rounded-circle d-inline-block">
	                           <img src="<?php echo esc_url($item['icon_image_2']['url']); ?>" alt="">
	                           <span></span>
	                        </span>
	                        <?php endif; ?>
	                        <h3 class="tp-ff-staat fw-400 fs-20 ls-3 tp-text-common-black-2 mb-10"><a href="<?php echo wp_kses_post($item['link_2']); ?>" class="underline-black"><?php echo wp_kses_post($item['title_2']); ?></a></h3>
	                        <p class="tp-ff-roboto lh-24 tp-text-grey-4"><?php echo wp_kses_post($item['description_2']); ?></p>
	                     </div>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style_2']) == '2'): ?>
	               <div class="col-lg-4 col-md-6 col-sm-6">
	                  <div class="tp-service-crt-wrap-2 tp-img-hover mb-40">
	                  	 <?php if (!empty($item['featured_image']['url'])) : ?>
	                     <div class="tp-service-crt-thumb p-relative fix">
	                        <img class="tp-img-hover-inner w-100" src="<?php echo esc_url($item['featured_image']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-service-crt-content-2 text-center tp-bg-common-white">
	                     	<?php if (!empty($item['icon_image_2']['url'])) : ?>
	                        <span class="tp-service-crt-icon-2 text-center mb-25 tp-bg-common-white rounded-circle d-inline-block">
	                           <img src="<?php echo esc_url($item['icon_image_2']['url']); ?>" alt="">
	                           <span></span>
	                        </span>

	                        <?php endif; ?>
	                        <h3 class="tp-ff-staat fw-400 fs-20 ls-3 tp-text-common-black-2 mb-10"><a href="<?php echo wp_kses_post($item['link_2']); ?>" class="underline-black"><?php echo wp_kses_post($item['title_2']); ?></a></h3>
	                        <p class="tp-ff-roboto lh-24 tp-text-grey-4"><?php echo wp_kses_post($item['description_2']); ?></p>
	                     </div>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style_2']) == '3'): ?>
	               <div class="col-lg-6 col-md-6 col-sm-6">
	                  <div class="tp-service-crt-wrap-2 tp-img-hover mb-40">
	                  	 <?php if (!empty($item['featured_image']['url'])) : ?>
	                     <div class="tp-service-crt-thumb p-relative fix">
	                        <img class="tp-img-hover-inner w-100" src="<?php echo esc_url($item['featured_image']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-service-crt-content-2 text-center tp-bg-common-white">
	                     	<?php if (!empty($item['icon_image_2']['url'])) : ?>
	                        <span class="tp-service-crt-icon-2 text-center mb-25 tp-bg-common-white rounded-circle d-inline-block">
	                           <img src="<?php echo esc_url($item['icon_image_2']['url']); ?>" alt="">
	                           <span></span>
	                        </span>
	                        <?php endif; ?>
	                        <h3 class="tp-ff-staat fw-400 fs-20 ls-3 tp-text-common-black-2 mb-10"><a href="<?php echo wp_kses_post($item['link_2']); ?>" class="underline-black"><?php echo wp_kses_post($item['title_2']); ?></a></h3>
	                        <p class="tp-ff-roboto lh-24 tp-text-grey-4"><?php echo wp_kses_post($item['description_2']); ?></p>
	                     </div>
	                  </div>
	               </div>
	               <?php endif; ?>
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