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
class BdevsTestimonialCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-testimonial-corporate';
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
		return __( 'Testimonial Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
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
			'shape_image',
			[
				'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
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
			'bottom_text',
			[
				'label'       => __( 'Bottom Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Bottom Text', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'count',
			[
				'label'       => __( 'Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('98', 'bdevs-elementor'),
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
		<div class="tp-testimonial-area tp-testimonial-cpr-bg pt-145 pb-90 p-relative z-index-1">
		 <?php if (!empty($settings['shape_image']['url'])): ?>
         <img class="tp-testimonial-cpr-shape-2 p-absolute" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="map">
         <?php endif; ?>
         <div class="container container-1230">
            <div class="row">
               <?php if (!empty($settings['title'])) : ?>
               <div class="col-lg-12">
                  <div class="tp-testimonial-title-wrap text-center mb-65" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="lh-1 fs-60 fs-lg-45 tp-text-common-black-3 tp-ff-jakarta ls-m-2"><?php print wp_kses_post($settings['title']); ?></h2>
                  </div>
               </div>
               <?php endif; ?>
               <div class="col-12">
                  <div class="swiper-container tp-testimonial-digi-slide mb-55 tp-cursor-point-area" data-anime='{ "translateX": [100, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 250, "easing": "easeOutQuad" }'>
                     <div class="swiper-wrapper">
                     	<?php foreach ($settings['testimonial_list'] as $item) : ?>
                        <div class="swiper-slide">
                           <div class="tp-testimonial-cpr-item tp-bg-common-white z-index-1 p-relative tp-round-10">
                              <div class="tp-testimonial-cpr-shape p-absolute">
                                 <span>
                                    <svg width="210" height="211" viewBox="0 0 210 211" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M169.699 153.299L173.599 184.898C174.599 193.198 165.699 198.998 158.599 194.698L116.7 169.798C112.1 169.798 107.6 169.498 103.2 168.898C110.6 160.199 115 149.198 115 137.298C115 108.899 90.4 85.8994 60.0003 85.8994C48.4005 85.8994 37.7006 89.1991 28.8007 94.9991C28.5007 92.4991 28.4006 89.999 28.4006 87.3991C28.4006 41.8995 67.9002 5 116.7 5C165.499 5 204.999 41.8995 204.999 87.3991C204.999 114.399 191.099 138.299 169.699 153.299Z" stroke="#FBFBFB" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" />
                                       <path d="M114.999 137.293C114.999 149.192 110.599 160.193 103.199 168.893C93.2992 180.892 77.5993 188.592 59.9994 188.592L33.8997 204.092C29.4997 206.792 23.8998 203.092 24.4998 197.992L26.9997 178.293C13.5999 168.993 5 154.092 5 137.293C5 119.693 14.4 104.193 28.7998 94.9932C37.6997 89.1933 48.3996 85.8936 59.9994 85.8936C90.3991 85.8936 114.999 108.893 114.999 137.293Z" stroke="#FBFBFB" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </span>
                              </div>
                              <div class="tp-testimonial-digi-ratings d-flex mb-15">
                              	 <?php if( wp_kses_post($item['chose_style']) == '5'): ?> 
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php elseif( wp_kses_post($item['chose_style']) == '4'): ?>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php elseif( wp_kses_post($item['chose_style']) == '1'): ?>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php endif; ?>
                              </div>
                              <p class="lh-26 tp-ff-jakarta fs-17 tp-text-common-black-3 fw-500 mb-35"><?php echo wp_kses_post($item['quote']); ?></p>
                              <div class="d-flex align-items-center">
                                 <img class="rounded-circle mr-20" src="<?php echo esc_url($item['client_image']['url']); ?>" alt="">
                                 <div class="info">
                                 	<?php if (!empty($item['info'])) : ?>
                                    <span class="fs-14 tp-ff-jakarta tp-text-grey-3"><?php echo wp_kses_post($item['info']); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($item['name'])) : ?>
                                    <h5 class="tp-ff-jakarta fs-17 tp-text-common-black-3 ls-m-2 fw-600 lh-1 mb-0"><?php echo wp_kses_post($item['name']); ?> </h5>
                                    <?php endif; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <?php endforeach; ?>
                     </div>
                  </div>      
               </div>
            </div>
            <div class="row">
               <div class="col-lg-6 col-md-4 col-sm-4">
                  <div class="tp-testimonial-cpr-navigation mb-30">
                     <span class="tp-testimonial-digi-prev">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M13 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                     <span class="tp-testimonial-digi-next">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                  </div>
               </div>
               <?php if (!empty($settings['bottom_text'])) : ?>
               <div class="col-lg-6 col-md-8 col-sm-8">
                  <div class="tp-testimonial-cpr-customers counter-style-01 d-flex align-items-center justify-content-end mb-30">
                     <div class="d-inline-block mr-15">
                        <span class="fw-700 lh-110-per vertical-counter tp-text-common-pisces ls-m-4 d-inline-flex fs-60 fs-sm-50 tp-ff-jakarta" data-text="%" data-to="<?php print wp_kses_post($settings['count']); ?>"></span>
                     </div>
                     <h3 class="tp-ff-jakarta fw-500 fs-17 tp-text-common-black-2 lh-26"><?php print wp_kses_post($settings['bottom_text']); ?></h3>
                  </div>
               </div>
               <?php endif; ?>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-testimonial-area tp-testimonial-cpr-bg-2 pt-135 pb-95 p-relative z-index-1">
         <?php if (!empty($settings['shape_image']['url'])): ?>
         <img class="tp-testimonial-cpr-shape-2 p-absolute" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="map">
         <?php endif; ?>
         <div class="container container-1230">
            <div class="row">
               <?php if (!empty($settings['title'])) : ?>
               <div class="col-lg-12">
                  <div class="tp-testimonial-title-wrap text-center mb-60" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="lh-1 fs-60 fs-lg-45 tp-text-common-black-3 tp-ff-jakarta ls-m-2"><?php print wp_kses_post($settings['title']); ?></h2>
                  </div>
               </div>
               <?php endif; ?>
               <div class="col-12">
                  <div class="swiper-container tp-testimonial-digi-slide mb-55" data-anime='{ "translateX": [100, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 250, "easing": "easeOutQuad" }'>
                     <div class="swiper-wrapper">
                     	<?php foreach ($settings['testimonial_list'] as $item) : ?>
                        <div class="swiper-slide">
                           <div class="tp-testimonial-cpr-item tp-bg-common-white z-index-1 p-relative tp-round-10">
                              <div class="tp-testimonial-cpr-shape p-absolute">
                                 <span>
                                    <svg width="210" height="211" viewBox="0 0 210 211" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M169.699 153.299L173.599 184.898C174.599 193.198 165.699 198.998 158.599 194.698L116.7 169.798C112.1 169.798 107.6 169.498 103.2 168.898C110.6 160.199 115 149.198 115 137.298C115 108.899 90.4 85.8994 60.0003 85.8994C48.4005 85.8994 37.7006 89.1991 28.8007 94.9991C28.5007 92.4991 28.4006 89.999 28.4006 87.3991C28.4006 41.8995 67.9002 5 116.7 5C165.499 5 204.999 41.8995 204.999 87.3991C204.999 114.399 191.099 138.299 169.699 153.299Z" stroke="#FBFBFB" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" />
                                       <path d="M114.999 137.293C114.999 149.192 110.599 160.193 103.199 168.893C93.2992 180.892 77.5993 188.592 59.9994 188.592L33.8997 204.092C29.4997 206.792 23.8998 203.092 24.4998 197.992L26.9997 178.293C13.5999 168.993 5 154.092 5 137.293C5 119.693 14.4 104.193 28.7998 94.9932C37.6997 89.1933 48.3996 85.8936 59.9994 85.8936C90.3991 85.8936 114.999 108.893 114.999 137.293Z" stroke="#FBFBFB" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </span>
                              </div>
                              <div class="tp-testimonial-digi-ratings d-flex mb-15">
                              	<?php if( wp_kses_post($item['chose_style']) == '5'): ?> 
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php elseif( wp_kses_post($item['chose_style']) == '4'): ?>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php elseif( wp_kses_post($item['chose_style']) == '1'): ?>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <?php endif; ?>
                              </div>
                              <p class="lh-26 tp-ff-jakarta fs-17 tp-text-common-black-3 fw-500 mb-35"><?php echo wp_kses_post($item['quote']); ?></p>
                              <div class="d-flex align-items-center">
                                 <img class="rounded-circle mr-20" src="<?php echo esc_url($item['client_image']['url']); ?>" alt="">
                                 <div class="info">
                                 	<?php if (!empty($item['info'])) : ?>
                                    <span class="fs-14 tp-ff-jakarta tp-text-grey-3"><?php echo wp_kses_post($item['info']); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($item['name'])) : ?>
                                    <h5 class="tp-ff-jakarta fs-17 tp-text-common-black-3 ls-m-2 fw-600 lh-1 mb-0"><?php echo wp_kses_post($item['name']); ?> </h5>
                                    <?php endif; ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <?php endforeach; ?>
                     </div>
                  </div>      
               </div>
            </div>
            <div class="row">
               <div class="col-lg-6 col-md-4 col-sm-4">
                  <div class="tp-testimonial-cpr-navigation mb-30">
                     <span class="tp-testimonial-digi-prev">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M13 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                     <span class="tp-testimonial-digi-next">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                  </div>
               </div>
               <?php if (!empty($settings['bottom_text'])) : ?>
               <div class="col-lg-6 col-md-8 col-sm-8">
                  <div class="tp-testimonial-cpr-customers counter-style-01 d-flex align-items-center justify-content-end mb-30">
                     <div class="d-inline-block mr-15">
                        <span class="fw-700 lh-110-per vertical-counter tp-text-common-pisces ls-m-4 d-inline-flex fs-60 fs-sm-50 tp-ff-jakarta" data-text="%" data-to="<?php print wp_kses_post($settings['count']); ?>"></span>
                     </div>
                     <h3 class="tp-ff-jakarta fw-500 fs-17 tp-text-common-black-2 lh-26"><?php print wp_kses_post($settings['bottom_text']); ?></h3>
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
				var slider = new Swiper('.tp-testimonial-digi-slide', {
					slidesPerView: 1,
					speed: 700,
					spaceBetween: 30,
					centeredSlides:true,
					loop: true,
					navigation: {
						nextEl: ".tp-testimonial-digi-next",
						prevEl: ".tp-testimonial-digi-prev",
					},
					autoplay: {
						delay: 4000,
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
				$(".vertical-counter, .counter, .progress-bar, .pie-chart-style-01, .attractive-hover, .splitting-animation, .section-dark, footer, [data-anime], [data-fancy-text]").each(function () {
					$(this).appear().trigger("resize");
				});
				$(".vertical-counter").each(function () {
					var _this = $(this),
						counterValue = _this.attr("data-to"),
						individualValue = counterValue.toString().split(""),
						valueLength = counterValue.length;
					for (var i = 0; i < valueLength; i++) {
						_this.append('<span class="vertical-counter-number"><ul><li>0</li><li>1</li><li>2</li><li>3</li><li>4</li><li>5</li><li>6</li><li>7</li><li>8</li><li>9</li></ul></span>');
					}
					_this.find(".vertical-counter-number").each(function (index) {
						$(this).attr("data-to", individualValue[index]);
					});
				});
			
				if ($(".vertical-counter").length) {
					function calculateHeight() {
						$(".vertical-counter").each(function () {
							var _this = $(this),
								divHeight = _this.find(".vertical-counter-number").find("li").height();
							$(this).height(divHeight);
						});
					}
					calculateHeight();

					$(window).on('resize', function(){
						calculateHeight();
					})

					$(document).on("appear", ".vertical-counter", function (e) {
						if (!$(this).hasClass("appear")) {
							$(this).addClass("appear");
							if ($(window).scrollTop() + getWindowHeight() >= $(".vertical-counter").offset().top) {
								$(this).find(".vertical-counter-number").each(function () {
									var _this = $(this),
										value = _this.attr("data-to");
									if (value <= 9) {
										anime({ targets: this.querySelector("ul"), translateY: [0, `${-value * 10}%`], duration: 2000, easing: "easeOutCubic" });
									}
								});
							}
						}
					});
					$('a[data-bs-toggle="tab"]').on("shown.bs.tab", function (e) {
						let hrefT = $(this).attr("href");
						let activeTabPane = $(`${hrefT}`);
						activeTabPane.find(".vertical-counter").each(function () {
							var _this = $(this),
								value = _this.attr("data-to"),
								divHeight = _this.find("li").height();
							_this.height(divHeight);
							if (value <= 9) {
								_this.find("ul").css({ transform: "translateY(-" + value * 10 + "%)" });
							}
						});
					});
				}
			</script>
		<?php }  ?>
	<?php
	}

}