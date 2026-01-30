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
class BdevsTestimonialDigital extends \Elementor\Widget_Base {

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
		return 'bdevs-testimonial-digital';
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
		return __( 'Testimonial Digital', 'bdevs-elementor' );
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
		return [ 'digital-elementor' ];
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
			'text_link',
			[
				'label'       => __( 'Text Link', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Text', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'link_text',
			[
				'label'       => __( 'Link Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('https://your-link.com', 'bdevs-elementor'),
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
		<div class="tp-testimonial-area pt-145 pb-130">
         <div class="container">
            <div class="row align-items-end">
               <div class="col-lg-7">
                  <div class="tp-testimonial-title-wrap mb-65" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="lh-1 fs-60 fs-lg-45"><?php print wp_kses_post($settings['title']); ?></h2>
                  </div>
               </div>
               <div class="col-lg-5">
                  <div class="tp-testimonial-digi-navigation text-start text-lg-end mb-65">
                     <span class="tp-testimonial-digi-prev">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M13 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                     <span class="tp-testimonial-digi-next ml-5">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                  </div>
               </div>
            </div>
         </div>
         <div class="tp-testimonial-digi-slide-wrap p-relative fix">
            <span class="tp-testimonial-digi-shadow left p-absolute"></span>
            <span class="tp-testimonial-digi-shadow right p-absolute"></span>
            <div class="swiper-container tp-testimonial-digi-slide mb-55 tp-cursor-point-area">
               <div class="swiper-wrapper">
               	<?php foreach ($settings['testimonial_list'] as $item) : ?>
                  <div class="swiper-slide">
                     <div class="tp-testimonial-digi-item tp-round-10">
                        <div class="tp-testimonial-digi-top mb-25 pb-30 d-flex align-items-center justify-content-between">
                           <div class="d-flex align-items-center">
                           	<?php if (!empty($item['client_image']['url'])): ?>
                              <img class="rounded-circle mr-15" src="<?php echo esc_url($item['client_image']['url']); ?>" alt="">
                              <?php endif; ?>
                              <div class="info">
                                 <h5 class="tp-ff-body fs-18 lh-1 mb-0"><?php echo wp_kses_post($item['name']); ?></h5>
                                 <span class="fs-14"><?php echo wp_kses_post($item['info']); ?></span>
                              </div>
                           </div>
                           <div class="tp-testimonial-digi-ratings d-flex">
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
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
                              <span><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                              <span><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <?php elseif( wp_kses_post($item['chose_style']) == '1'): ?>
                              <span><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <span class="sharp"><i class="fa-sharp fa-solid fa-star"></i></span>
                              <?php endif; ?>
                           </div>
                        </div>
                        <p class="lh-30"><?php echo wp_kses_post($item['quote']); ?></p>
                     </div>
                  </div>
               	<?php endforeach; ?>
               </div>
            </div>
            <div class="text-center">
               <p class="tp-text-common-black"><?php print wp_kses_post($settings['bottom_text']); ?> <a class="fw-500 underline-black" href="<?php print wp_kses_post($settings['link_text']); ?>"><?php print wp_kses_post($settings['text_link']); ?></a></p>
            </div>
         </div>
      </div>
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
				function tpCursor() {
					var myCursor = $(".mouseCursor");
					if (myCursor.length) {
						if ($("body").length > 0) {
							const $cursorInner = $(".cursor-inner");
							const $cursorOuter = $(".cursor-outer");
						
							let mouseX = 0, 
								mouseY = 0, 
								isMoving = false;
						
							$(window).on("mousemove", function (event) {
								if (!isMoving) {
									$cursorOuter.css("transform", `translate(${event.clientX}px, ${event.clientY}px)`);
									$cursorInner.css("transform", `translate(${event.clientX}px, ${event.clientY}px)`);
									mouseX = event.clientX;
									mouseY = event.clientY;
								}
							});
						
							$("body").on("mouseenter", "button, a, .cursor-pointer", function () {
								$cursorInner.addClass("cursor-hover");
								$cursorOuter.addClass("cursor-hover");
							});
						
							$("body").on("mouseleave", "button, a, .cursor-pointer", function () {
								if (!$(this).is("a, button") || !$(this).closest(".cursor-pointer").length) {
									$cursorInner.removeClass("cursor-hover");
									$cursorOuter.removeClass("cursor-hover");
								}
							});
						
							$cursorInner.css("visibility", "visible");
							$cursorOuter.css("visibility", "visible");
						}
					}
				}
				tpCursor();

				$(".tp-cursor-point-area").on("mouseenter", function () {
					$(".mouseCursor").addClass("cursor-big");
				}).on("mouseleave", function(){
					$(".mouseCursor").removeClass("cursor-big");
				});
			</script>
		<?php }  ?>
	<?php
	}

}