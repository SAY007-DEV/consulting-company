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
class BdevsTestimonialITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-testimonial-it-solution';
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
		return __( 'Testimonial IT Solution', 'bdevs-elementor' );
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
		return [ 'it-solution-elementor' ];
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
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'rate_title',
			[
				'label'       => __( 'Rating Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Average rating', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'rate_count',
			[
				'label'       => __( 'Rating Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('4.9', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'star_style',
			[
				'label'     => esc_html__( 'Select Stars Rating', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'5' => '★★★★★',
	            '4' => '★★★★☆',
	            '3' => '★★★☆☆',
	            '2' => '★★☆☆☆',
	            '1' => '★☆☆☆☆',
				],
				'default'   => '5',
			]
		);

		$this->add_control(
			'client_text',
			[
				'label'       => __( 'Client Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('(30+) Customers reviews', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout2',
			[
				'label' => esc_html__( 'Testimonial Items', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
            'testimonial_list',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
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
								'name'    => 'logo_image',
								'label'   => esc_html__( 'Logo Image', 'bdevs-elementor' ),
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
		
         <div class="tp-testimonial-area fix pt-140 pb-135">
            <div class="container container-1230">
               <div class="row gx-24">
               	<?php if (!empty($settings['title'])): ?>
                  <div class="col-lg-12">
                     <div class="tp-testimonial-3-title-box mb-65">
                        <h2 class="tp-ff-grotesk fs-50 fs-lg-45 fs-xs-35 lh-110-per ls-m-4 tp-text-common-black"><?php print wp_kses_post($settings['title']); ?></h2>
                     </div>
                  </div>
                  <?php endif; ?>
                  <div class="col-12">
                     <div class="tp-testimonial-it-bg tp-bg-common-white tp-round-4 p-relative">
                     	<?php if (!empty($settings['shape_image_1']['url'])): ?>
                        <img class="tp-testimonial-it-shape p-absolute" data-parallax='{"x": -50, "smoothness": 20}' src="<?php print wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
                        <?php endif; ?>
                        <div class="row">
                           <div class="col-lg-3 col-md-4">
                              <div class="tp-testimonial-it-ratting-wrap text-center">
                              	<?php if (!empty($settings['rate_title'])): ?>
                                 <h6 class="mb-35 text-decoration-underline tp-ff-grotesk fw-600 fs-16 tp-text-common-black"><?php print wp_kses_post($settings['rate_title']); ?> </h6>
                                 <?php endif; ?>
                                 <?php if (!empty($settings['rate_count'])): ?>
                                 <h2 class="tp-ff-grotesk lh-1 mb-0 fs-60 ls-m-4 tp-text-theme-4"><?php print wp_kses_post($settings['rate_count']); ?></h2>
                                 <?php endif; ?>
                                 <?php if( $star_style == '5' ): ?>
                                 <div class="tp-testimonial-it-ratting-star mb-5">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                 </div>
                                 <?php elseif( $star_style == '4' ): ?>
                                 <div class="tp-testimonial-it-ratting-star mb-5">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                 </div>
                                 <?php elseif( $star_style == '3' ): ?>
                                 <div class="tp-testimonial-it-ratting-star mb-5">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                 </div>
                                 <?php elseif( $star_style == '2' ): ?>
                                 <div class="tp-testimonial-it-ratting-star mb-5">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                 </div>
                                 <?php elseif( $star_style == '1' ): ?>
                                 <div class="tp-testimonial-it-ratting-star mb-5">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                    <i class="fa-solid fa-star fa-sharp"></i>
                                 </div>
                                 <?php endif; ?>
                                 <?php if (!empty($settings['client_text'])): ?>
                                 <h6 class="text-decoration-underline tp-ff-inter fw-500 ls-m-4 lh-22 fs-16 tp-text-common-black mb-40"><?php print wp_kses_post($settings['client_text']); ?></h6>
                                 <?php endif; ?>
                                 <div class="tp-testimonial-it-navigation">
                                    <span class="tp-testimonial-it-prev"><i class="fa-sharp fa-regular fa-arrow-left"></i></span>
                                    <span class="tp-testimonial-it-next"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-9 col-md-8">
                              <div class="tp-testimonial-it-slide-wrapper p-relative">
                              	<?php if (!empty($settings['shape_image_2']['url'])): ?>
                                 <img class="tp-testimonial-it-map" src="<?php print wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
                                 <?php endif; ?>
                                 <div class="swiper-container tp-testimonial-it-active fix">
                                    <div class="swiper-wrapper">
                                    	<?php foreach ($settings['testimonial_list'] as $item) : ?>
                                       <div class="swiper-slide">
                                          <div class="tp-testimonial-it-content">
                                             <div class="tp-testimonial-it-qoute mb-10">
                                                <span>
                                                   <svg width="40" height="32" viewBox="0 0 40 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                      <path d="M15.417 2.25185V11.4963C15.417 13.6296 14.4936 16.079 12.6467 18.8444L4.33602 30.8148C3.77395 31.6049 3.01113 32 2.04757 32C0.682522 32 0 31.2099 0 29.6296V2.37037C0 0.790124 0.802967 0 2.4089 0H13.1285C14.6542 0 15.417 0.750615 15.417 2.25185Z" fill="#00B956" />
                                                      <path d="M40 2.25185V11.4963C40 13.6296 39.0766 16.079 37.2298 18.8444L28.919 30.8148C28.357 31.6049 27.5942 32 26.6306 32C25.2656 32 24.583 31.2099 24.583 29.6296V2.37037C24.583 0.790124 25.386 0 26.9919 0H37.7115C39.2372 0 40 0.750615 40 2.25185Z" fill="#00B956" />
                                                   </svg>
                                                </span>
                                             </div>
                                             <p class="mb-30 tp-ff-inter fw-400 fs-16 tp-text-grey-4"><?php echo wp_kses_post($item['quote']); ?></p>
                                             <div class="d-flex align-items-center">
                                                <div class="p-relative mr-15">
                                                	<?php if (!empty($item['client_image']['url'])): ?>
                                                   <img class="rounded-circle" src="<?php echo esc_url($item['client_image']['url']); ?>" alt="">
                                                   <?php endif; ?>
                                                   <?php if (!empty($item['logo_image']['url'])): ?>
                                                   <img class="tp-testimonial-it-author-logo" src="<?php echo esc_url($item['logo_image']['url']); ?>" alt="">
                                                   <?php endif; ?>
                                                </div>
                                                <div class="tp-testimonial-5-author-content">
                                                   <h5 class="tp-ff-grotesk fs-18 ls-m-2 tp-text-common-black mb-0"><?php echo wp_kses_post($item['name']); ?></h5>
                                                   <span class="tp-ff-inter fw-500 fs-14 tp-text-grey-4"><?php echo wp_kses_post($item['info']); ?></span>
                                                </div>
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
                  </div>
               </div>
            </div>
         </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <?php endif; ?>
       	<?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				var swiper = new Swiper(".tp-testimonial-it-active", {
					spaceBetween: 60,
					speed:1000,
					loop: true,
					autoplay:true,
					navigation: {
						nextEl: ".tp-testimonial-it-next",
						prevEl: ".tp-testimonial-it-prev",
					},
					breakpoints: {
						'1200': {
							slidesPerView: 2,
						},
						'991': {
							slidesPerView: 2,
						},
						'768': {
							slidesPerView: 1,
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
	<?php
	}

}