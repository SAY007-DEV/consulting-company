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
class BdevsTestimonialMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-testimonial-medical';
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
		return __( 'Testimonial Medical', 'bdevs-elementor' );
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
		return [ 'medical-elementor' ];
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
                        'name' => 'rate_count',
                        'label' => esc_html__( 'Rate Count', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '4.5',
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
		$items = $settings['testimonials'];
		extract($settings); ?>
		<div class="tp-testimonial-area pb-85">
			<?php if (!empty($settings['title'])) : ?>
	        <div class="container">
	            <div class="row align-items-end">
	               <div class="col-lg-12">
	                  <div class="tp-testimonial-title-wrap text-center mb-65" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="tp-ff-poppins tp-text-common-black-4 lh-110-per fs-50 fs-lg-45 fs-sm-40 fw-600 ls-m-2 mb-20"><?php echo esc_html($settings['title']); ?></h2>
	                  </div>
	               </div>
	            </div>
	        </div>
	        <?php endif; ?>
	         <div class="tp-testimonial-digi-slide-wrap p-relative fix">
	            <span class="tp-testimonial-digi-shadow left med p-absolute"></span>
	            <span class="tp-testimonial-digi-shadow right med p-absolute"></span>
	            <div class="swiper-container tp-testimonial-med-slide pb-55">
	               <div class="swiper-wrapper">
	               	  <?php foreach ($settings['testimonial_list'] as $item) : ?>
	                  <div class="swiper-slide">
	                     <div class="tp-testimonial-med-item tp-round-10 d-flex">
	                        <div class="tp-testimonial-med-qoute p-relative pr-30">
	                           <span class="d-block">
	                              <svg width="56" height="40" viewBox="0 0 56 40" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                 <path d="M56.0001 16H44.0001L52.0002 0H40.0002L32.0001 16V40H56.0001V16Z" fill="black" fill-opacity="0.06" />
	                                 <path d="M24 40V16H12L20.0001 0H8.00004L-3.43323e-05 16V40H24Z" fill="black" fill-opacity="0.06" />
	                              </svg>
	                           </span>
	                           <?php if (!empty($item['rate_count'])) : ?>
	                           <span class="ratings tp-ff-roboto fw-600 fs-14 tp-text-common-black-4"><?php echo wp_kses_post($item['rate_count']); ?> <i class="fa-sharp fa-solid fa-star fs-12 tp-text-common-yellow"></i></span>
	                           <?php endif; ?>
	                        </div>
	                        <div class="tp-testimonial-med">
	                           <p class="lh-30 tp-ff-roboto mb-25 tp-text-grey-9"><?php echo esc_html($item['quote']); ?></p>
	                           <div class="d-flex align-items-center">
	                           	  <?php if (!empty($item['client_image']['url'])) : ?>
	                              <img class="rounded-circle mr-15" src="<?php echo esc_url($item['client_image']['url']); ?>" alt="">
	                              <?php endif; ?>
	                              <div class="info">
	                              	 <?php if (!empty($item['name'])) : ?>
	                                 <h5 class="tp-ff-poppins tp-text-common-black-4 fw-500 ls-m-2 fs-20 lh-1 mb-5"><?php echo esc_html($item['name']); ?></h5>
	                                 <?php endif; ?>
	                                 <?php if (!empty($item['info'])) : ?>
	                                 <span class="tp-ff-roboto tp-text-grey-9 fs-16"><?php echo esc_html($item['info']); ?></span>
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
	    </div>
       	<?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				var slider = new Swiper('.tp-testimonial-med-slide', {
					slidesPerView: 1,
					speed: 700,
					spaceBetween: 24,
					loop: true,
					centeredSlides:true,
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
			</script>
		<?php }  ?>
	<?php
	}

}