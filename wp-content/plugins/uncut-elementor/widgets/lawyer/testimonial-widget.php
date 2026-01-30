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
class BdevsTestimonialLawyer extends \Elementor\Widget_Base {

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
		return 'bdevs-testimonial-lawyer';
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
		return __( 'Testimonial Lawyer', 'bdevs-elementor' );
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
		return [ 'lawyer-elementor' ];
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
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
			'shape_image',
			[
				'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
            ],
			]
		);

      $this->add_control(
         'title',
         [
            'label'       => __( 'Title', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Title', 'bdevs-elementor'),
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
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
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
							'name'    => 'tab_image',
							'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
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
		<div class="tp-testimonial-lwr-spacing tp-bg-grey-8"></div>
	      <div class="tp-testimonial-area">
	         <div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-lg-12">
	                  <div class="tp-testimonial-lwr-wrap tp-bg-common-white p-relative z-index-1 tp-round-17">
	                  	<?php if (!empty($settings['shape_image']['url'])): ?>
	                     <span class="tp-testimonial-lwr-comment p-absolute">
	                        <img src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <div class="swiper-container tp-testimonial-lwr-slide">
	                        <div class="swiper-wrapper">
	                        	<?php
			                     	foreach ( $settings['tabs'] as $item ) : 
			                		?>
	                           <div class="swiper-slide">
	                              <div class="p-relative z-index-1">
	                                 <div class="tp-testimonial-lwr-content mb-30 pb-40">
	                                 	<?php if (!empty($item['title'])) : ?>
	                                    <h3 class="tp-ff-dmserif fw-400 fs-50 ls-m-1 lh-1 tp-text-common-apricot mb-50"><?php echo wp_kses_post($item['title']); ?></h3>
	                                    <?php endif; ?>
	                                    <p class="fs-26 fs-sm-18 fw-500 ls-m-2 tp-text-theme-2 lh-36"><?php echo wp_kses_post($item['quote']); ?></p>
	                                 </div>
	                                 <div class="tp-testimonial-lwr-author d-flex align-items-center">
	                                 	<?php if (!empty($item['tab_image']['url'])) : ?>
	                                    <img class="rounded-circle mr-20" src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="tes">
	                                    <?php endif; ?>
	                                    <div>
	                                       <span class="fs-14 tp-text-grey-7"><?php echo wp_kses_post($item['info']); ?></span>
	                                       <h6 class="tp-ff-body fw-600 fs-18 ls-m-2 tp-text-theme-2"><?php echo wp_kses_post($item['name']); ?> </h6>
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
      <div class="tp-testimonial-area pb-110">
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-lg-6 mb-30">
                  <div class="tp-testimonial-lwr-2-content mr-165" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['title'])) : ?>
                     <h2 class="lh-110-per tp-ff-dmserif fs-50 fs-xs-40 tp-text-theme-2 fw-400 ls-m-1 mb-40"><?php echo wp_kses_post($settings['title']); ?> </h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['subtitle'])) : ?>
                     <p class="fs-18 ls-m-2 tp-text-common-apricot"><?php echo wp_kses_post($settings['subtitle']); ?> </p>
                     <?php endif; ?>
                     <?php if (!empty($settings['icon_image']['url'])) : ?>
                     <div class="tp-testimonial-lwr-2-shape float-end d-inline-block mt-70 updown">
                        <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                     </div>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-testimonial-lwr-2-slide-wrap mb-30">
                     <div class="swiper-container tp-testimonial-lwr-2-slide mb-35">
                        <div class="swiper-wrapper">
                        	<?php
		                     	foreach ( $settings['tabs'] as $item ) : 
		                		?>
                           <div class="swiper-slide">
                              <div>
                              	<?php if (!empty($item['tab_image']['url'])) : ?>
                                 <div class="d-block mb-15">
                                    <img class="rounded-circle" src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="avatar">
                                 </div>
                                 <?php endif; ?>
                                 <?php if (!empty($item['title'])) : ?>
                                 <span class="badges tp-text-grey-7 mb-20 tp-round-10 ls-m-2 fw-500 d-inline-block"><?php echo wp_kses_post($item['title']); ?></span>
                                 <?php endif; ?>
                                 <p class="fw-500 fs-20 tp-text-theme-2 lh-26 mb-20"><?php echo wp_kses_post($item['quote']); ?></p>
                                 <div>
                                    <span class="tp-text-grey-7 fs-14"><?php echo wp_kses_post($item['info']); ?></span>
                                    <h5 class="tp-ff-dmserif fw-400 fs-20 tp-text-theme-2"><?php echo wp_kses_post($item['name']); ?></h5>
                                 </div>
                              </div>
                           </div>
                        	<?php endforeach; ?>
                        </div>
                     </div>
                     <div class="tp-testimonial-lwr-2-wrap d-flex justify-content-between align-items-center">
                        <div class="tp-testimonial-lwr-2-pagination"></div>
                        <div class="tp-testimonial-lwr-2-navigation d-flex align-items-center">
                           <span class="tp-testimonial-lwr-2-prev mr-5">
                              <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M13 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </span>
                           <span class="tp-testimonial-lwr-2-next">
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
      </div>
      <?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				var swiper = new Swiper(".tp-testimonial-lwr-2-slide", {
					slidesPerView: 1,
					speed:1000,
					spaceBetween: 40,
					loop: true,
						pagination: {
							el: ".tp-testimonial-lwr-2-pagination",
							type: "fraction",
						},
						navigation: {
							nextEl: ".tp-testimonial-lwr-2-next",
							prevEl: ".tp-testimonial-lwr-2-prev",
						},
				  });
			</script>
		<?php }  ?>
      <?php endif; ?>
	<?php
	}

}