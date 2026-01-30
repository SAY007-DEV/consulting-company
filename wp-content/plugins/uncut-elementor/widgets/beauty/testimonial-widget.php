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
class BdevsTestimonialBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-testimonial-beauty';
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
		return __( 'Testimonial Beauty', 'bdevs-elementor' );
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
		return [ 'beauty-elementor' ];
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
					'style_1' => esc_html__( 'Home Page', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Other Pages', 'bdevs-elementor' ),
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
                 'chose_style' => ['style_1']
             ],
			]
		);

		$this->add_control(
			'featured_image_1',
			[
				'label'   => esc_html__( 'Featured Image 1', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
             ],
			]
		);

		$this->add_control(
			'featured_image_2',
			[
				'label'   => esc_html__( 'Featured Image 2', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
             ],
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
            'default'      => __('Write your short description here.', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
             ],
         ]
      );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout2',
			[
				'label' => esc_html__( 'Testimonial Items', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_1']
             ],
			]
		);

		$this->add_control(
			'quote_image',
			[
				'label'   => esc_html__( 'Quote Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'        => 'chose_style',
						'label'       => esc_html__( 'Select Stars', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options' => [
			            '5' => '★★★★★',
			            '4' => '★★★★☆',
			            '3' => '★★★☆☆',
			            '2' => '★★☆☆☆',
			            '1' => '★☆☆☆☆',
			        	],
						'default'   => '5',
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

		$this->start_controls_section(
			'section_content_layout3',
			[
				'label' => esc_html__( 'Testimonial Items', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_2']
             ],
			]
		);

		$this->add_control(
            'tabs2',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
							'name'    => 'tab_image_2',
							'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
							'type'    => Controls_Manager::MEDIA,
							'dynamic' => [ 'active' => true ],
							'default'     => esc_html__( '' , 'bdevs-elementor' ),
						],
             		[
                     'name' => 'quote_2',
                     'label' => esc_html__( 'Testimonial Content', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'default' => 'Testimonial content here.',
                     'label_block' => true,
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
                 [
                     'name' => 'rate_count',
                     'label' => esc_html__( 'Rate Count', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXT,
                     'default' => '4.5',
                     'label_block' => true,
                 ],
                ],
                'default' => [],
                'title_field' => '{{{ name_2 }}}',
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
		<div class="tp-testimonial-area tp-bg-common-cherubic p-relative z-index-1 pt-140 pb-110">
			<?php if (!empty($settings['bg_image']['url'])): ?>
         <img class="tp-testimonial-salon-map p-absolute" src="<?php echo wp_kses_post($settings['bg_image']['url']); ?>" alt="">
      	<?php endif; ?>
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-lg-4" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  <div class="tp-testimonial-section-title mb-40 pt-70">
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-ff-roboto fw-700 fs-16 tp-text-theme-3 ls-0 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-yeseva mb-30 fw-400 fs-50 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['description'])) : ?>
                     <p class="tp-ff-roboto tp-text-grey-11 lh-30"><?php print wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                  </div>
                  <div class="tp-testimonial-cpr-navigation tp-testimonial-salon-navigation mb-30">
                     <span class="tp-testimonial-salon-prev">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M13 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                     <span class="tp-testimonial-salon-next">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                  </div>
               </div>
               <div class="col-lg-5 col-md-7">
                  <div class="tp-testimonial-salon-comment-wrap p-relative tp-bg-common-white ml-55 z-index-1 mb-30">
                     <div class="swiper-container tp-testimonial-salon-slide">
                        <div class="swiper-wrapper">
                        	<?php
			                     	foreach ( $settings['tabs'] as $item ) : 
			                	?>
                           <div class="swiper-slide">
                              <div class="parent">
                                 <div class="tp-testimonial-salon-header d-flex mb-35">
                                 	<?php if (!empty($item['name'])) : ?>
                                    <h5 class="tp-ff-yeseva fw-400 fs-20 ls-m-1 tp-text-common-white mb-0"><?php echo wp_kses_post($item['name']); ?></h5>
                                    <?php endif; ?>
                                    <?php if (!empty($item['info'])) : ?>
                                    <span class="tp-ff-roboto tp-text-rgba-3 subtitle p-relative pl-20 ml-20"><?php echo wp_kses_post($item['info']); ?></span>
                                    <?php endif; ?>
                                 </div>
                                 <div class="ml-35 mr-30">
                                    <span class="tp-testimonial-salon-rating mb-15">
                                    	<?php if( wp_kses_post($item['chose_style']) == '5'): ?> 
		                                 <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
		                                 <?php elseif( wp_kses_post($item['chose_style']) == '4'): ?>
		                                 <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
		                                 <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
		                                 <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
		                                 <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
		                                 <i class="fa-sharp fa-solid fa-star"></i>
                                       <i class="fa-sharp fa-solid fa-star"></i>
		                                 <?php elseif( wp_kses_post($item['chose_style']) == '1'): ?>
		                                 <i class="fa-sharp fa-solid fa-star"></i>
		                                 <?php endif; ?>
                                    </span>
                                    <p class="tp-ff-roboto fs-18 ls-m-1 tp-text-common-sky lh-32"><?php echo wp_kses_post($item['quote']); ?> </p>
                                 </div>
                              </div>
                           </div>
                           <?php endforeach; ?>
                        </div>
                     </div>
                     <?php if (!empty($settings['quote_image']['url'])): ?>
                     <span class="tp-testimonial-salon-shape">
                        <img src="<?php echo wp_kses_post($settings['quote_image']['url']); ?>" alt="">
                     </span>
                  	<?php endif; ?>
                  </div>
               </div>
               <div class="col-lg-3 col-md-5">
                  <div class="tp-testimonial-salon-avatar-wrap p-relative mb-30"  data-parallax='{"y": -60, "smoothness": 20}'>
                  	<?php if (!empty($settings['featured_image_1']['url'])): ?>
                     <img class="mt-50" src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="">
                     <?php endif; ?>
                     <?php if (!empty($settings['featured_image_2']['url'])): ?>
                     <img class="tp-testimonial-salon-avatar" src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
                     <?php endif; ?>
                     <?php if (!empty($settings['shape_image']['url'])): ?>
                     <img class="tp-testimonial-salon-avatar-2 rotate-infinite-2 " src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				var slider = new Swiper('.tp-testimonial-salon-slide', {
					slidesPerView: 1,
					speed: 700,
					spaceBetween: 24,
					loop: true,
					navigation: {
						prevEl: ".tp-testimonial-salon-prev",
						nextEl: ".tp-testimonial-salon-next",
					},
					autoplay: {
						delay: 4000,
					},
				});
			</script>
		<?php }  ?>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-testimonial-area pt-135 pb-130 fix tp-bg-common-cherubic">
         <div class="container-fluid container-1775 p-0">
         	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
            <div class="row align-items-end">
               <div class="col-lg-12">
                  <div class="tp-testimonial-title-wrap text-center mb-55"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-text-theme-3 fw-600 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-yeseva fw-400 mb-20 fs-50 fs-xs-45 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
            <?php endif; ?>
            <div class="tp-testimonial-digi-slide-wrap p-relative" data-anime='{ "translateX": [100, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 250, "easing": "easeOutQuad" }'>
               <div class="swiper-container tp-testimonial-salon-2-slide pb-60">
                  <div class="swiper-wrapper">
                  	<?php
	                     	foreach ( $settings['tabs2'] as $item ) : 
	                	?>
                     <div class="swiper-slide">
                        <div class="tp-testimonial-med-item tp-round-10 d-flex tp-bg-common-white">
                           <div class="tp-testimonial-med-qoute p-relative pr-30">
                              <span class="d-block">
                                 <svg width="56" height="40" viewBox="0 0 56 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M56 16H44L52.0001 0H40L32 16V40H56V16Z" fill="#FFE6F1" />
                                    <path d="M24 40V16H12L20.0001 0H8.00004L-3.43323e-05 16V40H24Z" fill="#FFE6F1" />
                                 </svg>
                              </span>
                              <?php if (!empty($item['rate_count'])) : ?>
                              <span class="ratings tp-ff-roboto fw-600 fs-14 tp-text-common-sky"><?php echo wp_kses_post($item['rate_count']); ?> <i class="fa-sharp fa-solid fa-star fs-12 tp-text-common-yellow"></i></span>
                              <?php endif; ?>
                           </div>
                           <div class="tp-testimonial-med">
                              <p class="lh-30 tp-ff-roboto mb-25 tp-text-grey-11"><?php echo wp_kses_post($item['quote_2']); ?></p>
                              <div class="d-flex align-items-center">
                              	<?php if (!empty($item['tab_image_2']['url'])): ?>
                                 <img class="rounded-circle mr-15" src="<?php print wp_kses_post($item['tab_image_2']['url']); ?>" alt="">
                                 <?php endif; ?>
                                 <div class="info">
                                    <h5 class="tp-ff-roboto tp-text-common-sky fw-500 ls-m-1 fs-20 lh-1 mb-5"><?php echo wp_kses_post($item['name_2']); ?></h5>
                                    <span class="tp-ff-roboto tp-text-grey-11 fs-16"><?php echo wp_kses_post($item['info_2']); ?></span>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
               <div class="tp-testimonial-salon-pagination text-center"></div>
            </div>
         </div>
      </div>
      <?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				var slider = new Swiper('.tp-testimonial-salon-2-slide', {
					slidesPerView: 1,
					speed: 700,
					spaceBetween: 24,
					loop: true,
					centeredSlides:true,
					autoplay: {
						delay: 4000,
					},
					pagination: {
						el: ".tp-testimonial-salon-pagination",
						clickable: true,
					},
					breakpoints: {
						'1400': {
							slidesPerView: 3,
						},
						'1200': {
							slidesPerView: 2,
						},
						'991': {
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