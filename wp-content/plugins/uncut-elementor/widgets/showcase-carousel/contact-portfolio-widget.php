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
class BdevsContactPortfolioShowcase extends \Elementor\Widget_Base {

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
		return 'bdevs-contact-portfolio-showcase';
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
		return __( 'Contact Portfolio Showcase', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Portfolio widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-nested-carousel';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Portfolio widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'showcase-carousel-elementor' ];
	}

	public function get_keywords() {
		return [ 'contact-portfolio' ];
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
				'label' => esc_html__( 'Contact Portfolio', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
	         'location',
	         [
	            'label'       => __( 'Location', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Location', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
	         'link_location',
	         [
	            'label'       => __( 'Location Link', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
	         'time_work',
	         [
	            'label'       => __( 'Time Work', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('Time Work', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
	         'email_text',
	         [
	            'label'       => __( 'Email Text', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('Email Text', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
	         'icon',
	         [
	            'label'       => __( 'Icon', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default'      => __('fa-phone', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
	         'link_email',
	         [
	            'label'       => __( 'Link Email', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	            'label_block' => true,
	         ]
	    );

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Portfolios', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'    => 'tab_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
				],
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
		<div class="tp-portfolio-digi-slider-space pb-120">
	        <div class="container">
	            <div class="row">
	               <div class="col-12">
	                  <div class="p-relative">
	                     <div class="tp-testimonial-digi-navigation tp-contact-digi-navigation">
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
	                     <div class="swiper-container tp-portfolio-digi-slide p-relative mb-55 tp-cursor-point-area">
	                        <span class="tp-contact-digi-shadow"></span>
	                        <div class="swiper-wrapper">
	                           <?php 
				                	foreach ( $settings['tabs'] as $item ) : 
					  	  	   ?>
	                           <div class="swiper-slide">
	                              <img class="w-100 tp-round-10" src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="portfolio">
	                           </div>
	                       	   <?php endforeach; ?>
	                        </div>
	                        <div class="tp-contact-digi-location d-none d-md-block">
	                           <?php if (!empty($settings['location'])): ?>
	                           <h2 class="tp-ff-body fs-30 ls-m-2 tp-text-common-white"><a class="underline-white" href="<?php echo wp_kses_post($settings['link_location']); ?>" target="_blank"><?php echo wp_kses_post($settings['location']); ?></a></h2>
	                           <?php endif; ?>
	                           <?php if (!empty($settings['time_work'])): ?>
	                           <span class="fw-600 fs-14 ls-m-2 tp-text-common-white mb-20 d-inline-block"><?php echo wp_kses_post($settings['time_work']); ?></span>
	                           <?php endif; ?>
	                           <?php if (!empty($settings['email_text'])): ?>
	                           <div class="tp-contact-digi-call">
	                              <a href="<?php echo wp_kses_post($settings['link_email']); ?>" class="fw-700 fs-12 text-uppercase tp-text-common-white hover-text-white d-flex align-items-center justify-content-around">
	                                 <span class="tp-contact-digi-border p-relative"><?php echo wp_kses_post($settings['email_text']); ?></span>
	                                 <i class="fa-sharp fa-solid <?php echo wp_kses_post($settings['icon']); ?>"></i>
	                              </a>
	                           </div>
	                           <?php endif; ?>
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
			var slider = new Swiper('.tp-portfolio-digi-slide', {
				slidesPerView: 1,
				speed: 700,
				spaceBetween: 30,
				loop: true,
				navigation: {
					nextEl: ".tp-testimonial-digi-next",
					prevEl: ".tp-testimonial-digi-prev",
				},
				autoplay: {
					delay: 4000,
				},
			});
		</script>
	  	<?php }  ?>
	<?php
	}

}