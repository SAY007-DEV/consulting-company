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
class BdevsHeroCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-hero-corporate';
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
		return __( 'Hero Corporate', 'bdevs-elementor' );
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
		return 'eicon-ehp-hero';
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
		return [ 'corporate-elementor' ];
	}

	public function get_keywords() {
		return [ 'hero' ];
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
	        'section_content',
	        [
	            'label' => esc_html__( 'Hero Content', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
            'hero_list',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'    => 'bg_image',
						'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                	[
                        'name' => 'subtitle',
                        'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Subtitle',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'title',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'description',
                        'label' => esc_html__( 'Description', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Write your description here.',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'badge_text',
                        'label' => esc_html__( 'Badge', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Badge',
                        'label_block' => true,
                    ],
                    [
						'name'    => 'badge_image',
						'label'   => esc_html__( 'Badge Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
						'name'    => 'thumb_image',
						'label'   => esc_html__( 'Thumb Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
                        'name' => 'btn_text',
                        'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Button',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'btn_link',
                        'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'https://your-link.com',
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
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

		$this->add_control(
			'show_shape',
			[
				'label'   => esc_html__( 'Show Shape Animation', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

	}

	public function render() {
		$settings  = $this->get_settings_for_display();
		extract($settings); ?>
		<div class="tp-hero-area fix p-relative">
			<?php if ( $settings['show_shape'] ) : ?>
	         <div class="shape-image-animation tp-hero-cpr-shape p-0 w-100 d-none d-md-block"> 
	            <svg xmlns="http://www.w3.org/2000/svg" height="400" viewBox="0 180 2500 200" fill="#ffffff"> 
	            <path class="st1" d="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250">
	            <animate
	                attributeName="d"
	                dur="5s"
	                values="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250;
	                        M 0 250 C 400 50 400 400 3000 250 L 3000 550 L 0 550 L 0 250;
	                        M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250"
	                repeatCount="indefinite"
	                />
	            </path>
	            </svg>
	        </div> 
	        <?php endif; ?>
	         <div class="swiper-container tp-hero-cpr-zoom tp-cursor-point-area">
	            <div class="swiper-wrapper">
	            	<?php foreach ($settings['hero_list'] as $item) : ?>
	               <div class="swiper-slide">
	                  <div class="tp-hero-cpr-item">       
	                     <?php if (!empty($item['bg_image']['url'])) : ?>         
	                     <div class="tp-hero-cpr-bg bg-position" data-background="<?php echo esc_url($item['bg_image']['url']); ?>" data-swiper-parallax="1000"></div>
	                     <?php endif; ?>
	                     <div class="tp-hero-cpr-shadow p-absolute"></div>
	                     <div class="container-1230 container">
	                        <div class="tp-hero-cpr-spacing">
	                           <div class="row align-items-end">
	                              <div class="col-lg-8">
	                                 <div class="tp-hero-cpr-content mb-40">
	                                 	<?php if (!empty($item['subtitle'])) : ?>
	                                    <span class="tp-hero-cpr-subtitle text tp-round-17 mb-20 tp-ff-jakarta d-inline-block text-uppercase fs-14 tp-text-common-white ls-2 fw-700"><?php echo esc_html($item['subtitle']); ?></span>
	                                    <?php endif; ?>
	                                    <?php if (!empty($item['title'])) : ?>
	                                    <h2 class="tp-hero-cpr-title text2 mb-45 tp-ff-jakarta fs-80 fs-lg-65 fs-sm-50 fs-xs-40 lh-1 ls-m-4 tp-text-common-white"><?php echo wp_kses_post($item['title']); ?></h2>
	                                    <?php endif; ?>
	                                    <div class="tp-hero-cpr-badge-wrap d-flex align-items-center">
	                                       <?php if (!empty($item['badge_text'])) : ?>
	                                       <div class="tp-hero-cpr-badge text3 mr-50 tp-round-30 d-flex align-items-center">
	                                       	  <?php if (!empty($item['badge_image']['url'])) : ?>
	                                          <span class="d-inline-block mr-10">
	                                             <img src="<?php echo esc_url($item['badge_image']['url']); ?>" alt="">
	                                          </span>
	                                          <?php endif; ?>
	                                          <span class="d-inline-block tp-ff-manrope fw-700 fs-14 lh-17 ls-m-2 tp-text-common-white"><?php echo wp_kses_post($item['badge_text']); ?></span>
	                                       </div>
	                                       <?php endif; ?>
	                                       <?php if (!empty($item['description'])) : ?>
	                                       <p class="m-0 text4 lh-32 tp-ff-jakarta fs-18 tp-text-common-white"><?php echo wp_kses_post($item['description']); ?></p>
	                                       <?php endif; ?>
	                                    </div>
	                                 </div>
	                              </div>
	                              <?php if (!empty($item['thumb_image']['url']) || !empty($item['btn_text'])) : ?>
	                              <div class="col-lg-4">
	                                 <div class="tp-hero-cpr-card text5 mb-40 d-inline-block text-center tp-round-10 f-right">
	                                 	<?php if (!empty($item['thumb_image']['url'])) : ?>
	                                    <img class="w-100" src="<?php echo esc_url($item['thumb_image']['url']); ?>" alt="thumb">
	                                    <?php endif; ?>
	                                    <?php if (!empty($item['btn_text'])) : ?>
	                                    <a href="<?php echo esc_html($item['btn_link']); ?>" class="fs-18 tp-btn-switch-animation d-inline-block tp-text-common-white hover-text-white tp-ff-jakarta fw-700">
	                                       <span class="d-flex align-items-center justify-content-center">
	                                          <span class="btn-text"> <?php echo esc_html($item['btn_text']); ?> </span>
	                                          <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
	                                          <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
	                                      </span> 
	                                    </a>
	                                    <?php endif; ?>
	                                 </div>
	                              </div>
	                              <?php endif; ?>
	                           </div>
	                        </div>
	                     </div>
	                  </div>
	               </div>
	               <?php endforeach; ?>
	            </div>
	         </div>
	      </div>
		    <?php if (is_admin())
			  	{ ?>
			<script type="text/javascript">
				$("[data-background").each(function () {
					$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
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
			var slider = new Swiper('.tp-hero-cpr-zoom', {
				slidesPerView: 1,
				speed:1500,
				spaceBetween: 0,
				loop: true,
				parallax: true,
				autoplay: {
					delay: 3500,
				},
			});
			</script>
		  	<?php }  ?>
	<?php
	}

}