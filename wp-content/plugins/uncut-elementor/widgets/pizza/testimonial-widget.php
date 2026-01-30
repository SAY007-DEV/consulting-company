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
class BdevsTestimonialPizza extends \Elementor\Widget_Base {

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
		return 'bdevs-testimonial-pizza';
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
		return __( 'Testimonial Pizza', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Testimonial widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-testimonial';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Testimonial widget belongs to.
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
		return [ 'testimonial' ];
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
				'label' => esc_html__( 'Testimonial', 'Bdevs-elementor' ),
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
               'style_3' => esc_html__( 'Style 3', 'bdevs-elementor' ),
            ],
            'default'   => 'style_1',
         ]
      );

		$this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
            ],
			]
		);

		$this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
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
			'icon_image',
			[
				'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_2']
            ],
			]
		);

		$this->add_control(
         'text',
         [
            'label'       => __( 'Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Text', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'title_3',
         [
            'label'       => __( 'Title', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Title', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_3']
            ],
         ]
      );

      $this->add_control(
			'icon_image_3',
			[
				'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_3']
            ],
			]
		);

		$this->add_control(
         'text_3',
         [
            'label'       => __( 'Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Text', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_3']
            ],
         ]
      );

		$this->add_control(
            'testimonial_list',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
	                 'chose_style' => ['style_1']
	             ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
                        'name' => 'title',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                	[
                        'name' => 'quote',
                        'label' => esc_html__( 'Testimonial Content', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Testimonial content here.',
                        'label_block' => true,
                    ],
                		[
								'name'    => 'client_image',
								'label'   => esc_html__( 'Client Image', 'bdevs-elementor' ),
								'type'    => Controls_Manager::MEDIA,
								'dynamic' => [ 'active' => true ],
								'default'     => esc_html__( '' , 'bdevs-elementor' ),
							],
                    [
                        'name' => 'name',
                        'label' => esc_html__( 'Name', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Name',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'info',
                        'label' => esc_html__( 'Info', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Info',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ name }}}',
            ]
        );

		$this->add_control(
            'testimonial_list_2',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
	                 'chose_style' => ['style_2']
	             ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                		[
                        'name' => 'quote_2',
                        'label' => esc_html__( 'Testimonial Content', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Testimonial content here.',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'rate_count',
                        'label' => esc_html__( 'Rate Count', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '4.5',
                        'label_block' => true,
                    ],
                		[
								'name'    => 'client_image_2',
								'label'   => esc_html__( 'Client Image', 'bdevs-elementor' ),
								'type'    => Controls_Manager::MEDIA,
								'dynamic' => [ 'active' => true ],
								'default'     => esc_html__( '' , 'bdevs-elementor' ),
							],
                    [
                        'name' => 'name_2',
                        'label' => esc_html__( 'Name', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Name',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'info_2',
                        'label' => esc_html__( 'Info', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Info',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ name }}}',
            ]
      );

      $this->add_control(
            'testimonial_list_3',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
	                 'chose_style' => ['style_3']
	             ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                		[
                        'name' => 'quote_3',
                        'label' => esc_html__( 'Testimonial Content', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Testimonial content here.',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'rate_count_3',
                        'label' => esc_html__( 'Rate Count', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '4.5',
                        'label_block' => true,
                    ],
                		[
								'name'    => 'client_image_3',
								'label'   => esc_html__( 'Client Image', 'bdevs-elementor' ),
								'type'    => Controls_Manager::MEDIA,
								'dynamic' => [ 'active' => true ],
								'default'     => esc_html__( '' , 'bdevs-elementor' ),
							],
                    [
                        'name' => 'name_3',
                        'label' => esc_html__( 'Name', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Name',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'info_3',
                        'label' => esc_html__( 'Info', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Info',
                        'label_block' => true,
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ name_3 }}}',
            ]
      );

		$this->end_controls_section();

		/** 
		*	Layout section 
		**/
		$this->start_controls_section(
			'section_content_layout',
			[
				'label' => esc_html__( 'Layout', 'Bdevs-elementor' ),
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Alignment', 'Bdevs-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'Bdevs-elementor' ),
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
		<div class="tp-testimonial-area tp-bg-common-black pt-155 pb-150 p-relative">
			<?php if (!empty($settings['shape_image_1']['url'])): ?>
         <img class="tp-testimonial-pizza-shape p-absolute" data-parallax='{"y": -80, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
         <?php endif; ?>
         <?php if (!empty($settings['shape_image_2']['url'])): ?>
         <span class="tp-testimonial-pizza-shape-2 p-absolute d-none d-lg-block" data-parallax='{"y": 80, "smoothness": 20}'>
            <img src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
         </span>
         <?php endif; ?>
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-lg-12">
                  <div class="tp-testimonial-pizza-wrap p-relative z-index-1 tp-round-17 tp-cursor-point-area">
                     <div class="swiper-container tp-testimonial-lwr-slide">
                        <div class="swiper-wrapper">
                        	<?php foreach ($settings['testimonial_list'] as $item) : ?>
                           <div class="swiper-slide">
                              <div class="p-relative z-index-1">
                                 <div class="tp-testimonial-lwr-content mb-60 pb-60">
                                    <div class="d-flex justify-content-between">
                                    	<?php if (!empty($item['title'])) : ?>
                                       <h3 class="tp-ff-staat fw-400 fs-60 fs-xs-40 ls-2 lh-1 tp-text-common-yellow mb-50"><?php echo wp_kses_post($item['title']); ?></h3>
                                       <?php endif; ?>
                                       <span>
                                          <svg width="60" height="36" viewBox="0 0 60 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M21.3281 18H30.1172C30.1172 22.854 26.1821 26.7891 21.3281 26.7891V35.5781C31.0363 35.5781 38.9062 27.7082 38.9062 18V0.421875H21.3281V18Z" fill="white" />
                                             <path d="M42.4219 0.421875V18H51.2109C51.2109 22.854 47.2759 26.7891 42.4219 26.7891V35.5781C52.13 35.5781 60 27.7082 60 18V0.421875H42.4219Z" fill="white" />
                                             <path d="M14.0625 32.0625H17.5781V35.5781H14.0625V32.0625Z" fill="white" />
                                             <path d="M7.03125 32.0625H10.5469V35.5781H7.03125V32.0625Z" fill="white" />
                                             <path d="M0 32.0625H3.51562V35.5781H0V32.0625Z" fill="white" />
                                          </svg>
                                       </span>
                                    </div>
                                    <p class="tp-ff-roboto fs-36 fs-sm-18 fw-500 tp-text-common-white lh-117-per"><?php echo wp_kses_post($item['quote']); ?></p>
                                 </div>
                                 <div class="tp-testimonial-lwr-author d-flex align-items-center">
                                 	<?php if (!empty($item['client_image']['url'])) : ?>
                                    <img class="rounded-circle mr-20" src="<?php echo esc_url($item['client_image']['url']); ?>" alt="tes">
                                    <?php endif; ?>
                                    <div>
                                    	<?php if (!empty($item['name'])) : ?>
                                       <h6 class="tp-ff-roboto fs-24 tp-text-common-white mb-0"><?php echo wp_kses_post($item['name']); ?> </h6>
                                       <?php endif; ?>
                                       <?php if (!empty($item['info'])) : ?>
                                       <span class="tp-ff-roboto fs-16 tp-text-rgba-2"><?php echo wp_kses_post($item['info']); ?></span>
                                       <?php endif; ?>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <?php endforeach; ?>
                        </div>
                     </div>
                     <div class="tp-testimonial-lwr-navigation">
                        <span class="tp-testimonial-lwr-prev mr-5">
                           <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M13 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           </svg>
                        </span>
                        <span class="tp-testimonial-lwr-next">
                           <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           </svg>
                        </span>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
       	<?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				var slider = new Swiper('.tp-testimonial-lwr-slide', {
					slidesPerView: 1,
					speed: 700,
					spaceBetween: 30,
					loop: true,
					navigation: {
						nextEl: ".tp-testimonial-lwr-next",
						prevEl: ".tp-testimonial-lwr-prev",
					},
					autoplay: {
						delay: 4000,
					},
				});
			</script>
		<?php }  ?>
		<?php elseif( $chose_style == 'style_2' ): ?>
		<div class="tp-testimonial-area pt-155 pb-155 fix bg-position" data-background="<?php echo wp_kses_post($settings['bg_image']['url']); ?>">
         <div class="container container-1230">
            <div class="row">
               <div class="col-xl-4">
                  <div class="tp-pizza-title-wrap mb-50" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['title'])): ?>
                     <h2 class="tp-ff-staat mb-45 fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-white"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['text'])): ?>
                     <span class="tp-ff-staat fw-400 fs-24 ls-2 tp-text-common-white d-flex align-items-center">
                     	<?php if (!empty($settings['icon_image']['url'])): ?>
                        <span class="mr-10">
                           <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                        <?php print wp_kses_post($settings['text']); ?>
                     </span>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-xl-8">
                  <div class="swiper-container tp-testimonial-pizza-2-slide tp-cursor-point-area" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <div class="swiper-wrapper">
                     	<?php foreach ($settings['testimonial_list_2'] as $item) : ?>
                        <div class="swiper-slide">
                           <div class="tp-testimonial-med-item tp-testimonial-pizza-2-item tp-round-10">
                              <div class="tp-testimonial-med-qoute mb-20 d-flex align-items-center justify-content-between">
                                 <div class="user d-flex align-items-center">
                                 	<?php if (!empty($item['client_image_2']['url'])) : ?>
                                    <img class="rounded-circle mr-15 tp-transfrom-4" src="<?php echo esc_url($item['client_image_2']['url']); ?>" alt="">
                                    <?php endif; ?>
                                    <div class="info">
                                       <h5 class="tp-ff-roboto tp-text-common-white ls-m-2 fs-18 lh-1 mb-0"><?php echo wp_kses_post($item['name_2']); ?></h5>
                                       <?php if (!empty($item['info_2'])) : ?>
                                       <span class="tp-ff-roboto tp-text-rgba-2 fs-14"><?php echo wp_kses_post($item['info_2']); ?></span>
                                       <?php endif; ?>
                                    </div>
                                 </div>
                                 <?php if (!empty($item['rate_count'])) : ?>
                                 <span class="ratings tp-ff-roboto fw-600 fs-12 tp-text-common-white"><?php echo wp_kses_post($item['rate_count']); ?> <i class="fa-sharp ml-5 fa-solid fa-star fs-12 tp-text-common-yellow"></i></span>
                                 <?php endif; ?>
                              </div>
                              <div class="tp-testimonial-med d-flex">
                                 <span class="mr-20">
                                    <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M12.2915 14.8741V10.2519C12.2915 9.18519 12.7532 7.9605 13.6766 6.57778L17.832 0.592596C18.113 0.197535 18.4944 0 18.9762 0C19.6587 0 20 0.395065 20 1.18519V14.8148C20 15.6049 19.5985 16 18.7955 16H13.4357C12.6729 16 12.2915 15.6247 12.2915 14.8741Z" fill="#F43B00" />
                                       <path d="M0 14.8741V10.2519C0 9.18519 0.461708 7.9605 1.38512 6.57778L5.54048 0.592596C5.82151 0.197535 6.20292 0 6.6847 0C7.36722 0 7.70849 0.395065 7.70849 1.18519V14.8148C7.70849 15.6049 7.307 16 6.50404 16H1.14423C0.381411 16 0 15.6247 0 14.8741Z" fill="#F43B00" />
                                    </svg>
                                 </span>
                                 <p class="fw-500 fs-14 tp-ff-roboto mb-25 tp-text-rgba-1 lh-22"><?php echo wp_kses_post($item['quote_2']); ?></p>
                              </div>
                           </div>
                        </div>
                     	<?php endforeach; ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				$("[data-background").each(function () {
					$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
				});
				var swiper = new Swiper(".tp-testimonial-pizza-2-slide", {
					slidesPerView: 1,
					spaceBetween: 24,
					loop: true,
					breakpoints: {
						'1200': {
							slidesPerView: 2,
						},
						'991': {
							slidesPerView: 2,
						},
						'768': {
							slidesPerView: 2,
						},
						'576': {
							slidesPerView: 1,
						},
						'0': {
							slidesPerView: 1,
						},
					},
				});
			</script>
		<?php }  ?>
		<?php elseif( $chose_style == 'style_3' ): ?>
		<div class="tp-testimonial-area tp-testimonial-pizza-wrap-2 pt-70 pb-110 fix">
	      <div class="container container-1230">
	         <div class="row">
	            <div class="col-xl-4">
	               <div class="tp-pizza-title-wrap mb-50 pt-20" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	               	<?php if (!empty($settings['title_3'])): ?>
                     <h2 class="tp-ff-staat mb-45 fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2"><?php print wp_kses_post($settings['title_3']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['text_3'])): ?>
                     <span class="tp-ff-staat fw-400 fs-24 ls-2 tp-text-grey-4 d-flex align-items-center">
                     	<?php if (!empty($settings['icon_image_3']['url'])): ?>
                        <span class="mr-10">
                           <img src="<?php echo wp_kses_post($settings['icon_image_3']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                        <?php print wp_kses_post($settings['text_3']); ?>
                     </span>
                     <?php endif; ?>
	               </div>
	            </div>
	            <div class="col-xl-8">
	               <div class="swiper-container tp-testimonial-pizza-2-slide tp-cursor-point-area" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  <div class="swiper-wrapper pb-50 pt-20">
	                  	<?php foreach ($settings['testimonial_list_3'] as $item) : ?>
                        <div class="swiper-slide">
                           <div class="tp-testimonial-med-item tp-testimonial-pizza-2-item tp-round-10">
                              <div class="tp-testimonial-med-qoute mb-20 d-flex align-items-center justify-content-between">
                                 <div class="user d-flex align-items-center">
                                 	<?php if (!empty($item['client_image_3']['url'])) : ?>
                                    <img class="rounded-circle mr-15 tp-transfrom-4" src="<?php echo esc_url($item['client_image_3']['url']); ?>" alt="">
                                    <?php endif; ?>
                                    <div class="info">
                                       <h5 class="tp-ff-roboto tp-text-common-black-2 ls-m-2 fs-18 lh-1 mb-0"><?php echo wp_kses_post($item['name_3']); ?></h5>
                                       <?php if (!empty($item['info_3'])) : ?>
                                       <span class="tp-ff-roboto tp-text-grey-4 fs-14"><?php echo wp_kses_post($item['info_3']); ?></span>
                                       <?php endif; ?>
                                    </div>
                                 </div>
                                 <?php if (!empty($item['rate_count_3'])) : ?>
                                 <span class="ratings tp-ff-roboto fw-600 fs-12 tp-text-common-black-2"><?php echo wp_kses_post($item['rate_count_3']); ?> <i class="fa-sharp ml-5 fa-solid fa-star fs-12 tp-text-common-yellow"></i></span>
                                 <?php endif; ?>
                              </div>
                              <div class="tp-testimonial-med d-flex">
                                 <span class="mr-20">
                                    <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M12.2915 14.8741V10.2519C12.2915 9.18519 12.7532 7.9605 13.6766 6.57778L17.832 0.592596C18.113 0.197535 18.4944 0 18.9762 0C19.6587 0 20 0.395065 20 1.18519V14.8148C20 15.6049 19.5985 16 18.7955 16H13.4357C12.6729 16 12.2915 15.6247 12.2915 14.8741Z" fill="#F43B00" />
	                                    <path d="M0 14.8741V10.2519C0 9.18519 0.461708 7.9605 1.38512 6.57778L5.54048 0.592596C5.82151 0.197535 6.20292 0 6.6847 0C7.36722 0 7.70849 0.395065 7.70849 1.18519V14.8148C7.70849 15.6049 7.307 16 6.50404 16H1.14423C0.381411 16 0 15.6247 0 14.8741Z" fill="#F43B00" />
	                                 </svg>
                                 </span>
                                 <p class="fw-500 fs-14 tp-ff-roboto mb-25 tp-text-grey-4 lh-22"><?php echo wp_kses_post($item['quote_3']); ?></p>
                              </div>
                           </div>
                        </div>
                     	<?php endforeach; ?>

	                  </div>
	               </div>
	            </div>
	         </div>
	      </div>
	   </div>
	   <?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				$("[data-background").each(function () {
					$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
				});
				var swiper = new Swiper(".tp-testimonial-pizza-2-slide", {
					slidesPerView: 1,
					spaceBetween: 24,
					loop: true,
					breakpoints: {
						'1200': {
							slidesPerView: 2,
						},
						'991': {
							slidesPerView: 2,
						},
						'768': {
							slidesPerView: 2,
						},
						'576': {
							slidesPerView: 1,
						},
						'0': {
							slidesPerView: 1,
						},
					},
				});
			</script>
		<?php }  ?>
		<?php endif; ?>
	<?php
	}

}