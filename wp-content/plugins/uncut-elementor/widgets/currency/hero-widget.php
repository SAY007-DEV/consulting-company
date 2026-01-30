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
class BdevsHeroCurrency extends \Elementor\Widget_Base {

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
		return 'bdevs-hero-currency';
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
		return __( 'Hero Currency', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Hero widget icon.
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
	 * Retrieve the list of categories the Bdevs Hero widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'currency-elementor' ];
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
	        'featured_image',
	        [
	            'label' => esc_html__( 'Featured Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_3',
			[
				'label'   => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

	    $this->add_control(
	        'title',
	        [
	            'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Title', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'text_color',
	        [
	            'label' => esc_html__( 'Text Color', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Text', 'bdevs-elementor' ),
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
	        ]
      	);

	    $this->add_control(
	        'btn1_text',
	        [
	            'label' => esc_html__( 'Button Text 1', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button 1', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'btn1_link',
	        [
	            'label' => esc_html__( 'Button Link 1', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	        ]
	    );

	    $this->add_control(
	        'btn2_text',
	        [
	            'label' => esc_html__( 'Button Text 2', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button 2', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'btn2_link',
	        [
	            'label' => esc_html__( 'Button Link 2', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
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
		<div class="tp-hero-area tp-currency-bg tp-hero-cpc-spacing p-relative z-index-1">
         	<span class="tp-hero-cpc-shape p-absolute d-none d-xl-block">
	            <svg width="1071" height="1419" viewBox="0 0 1071 1419" fill="none" xmlns="http://www.w3.org/2000/svg">
	               <g filter="url(#filter0_f_1619_931)">
	                 <path d="M-101.5 -500C-14.6667 -442.833 148.6 -287.2 107 -122C55 84.5 519.5 183.5 454 426C388.5 668.5 -415 1080.5 -678 551" stroke="#C0B1FF" stroke-opacity="0.6" stroke-width="220" />
	               </g>
	               <defs>
	                 <filter id="filter0_f_1619_931" x="-1276.52" y="-1091.88" width="2346.91" height="2510.55" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
	                   <feFlood flood-opacity="0" result="BackgroundImageFix" />
	                   <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
	                   <feGaussianBlur stdDeviation="250" result="effect1_foregroundBlur_1619_931" />
	                 </filter>
	               </defs>
	             </svg>
	         </span>
	         <div class="container container-1230">
	            <div class="row gx-24 align-items-center">
	               <div class="col-lg-7">
	                  <div class="tp-hero-cpc-content mb-20" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-hero-cpc-title tp-text-common-white tp-ff-poppins fw-600 fs-70 fs-xl-60 fs-sm-40 ls-m-3 mb-20 lh-110-per"><?php echo wp_kses_post($settings['title']); ?>
	                     	<?php if (!empty($settings['text_color'])): ?>
	                     	<span class="currency"><?php echo wp_kses_post($settings['text_color']); ?></span>
	                     	<?php endif; ?>
	                     </h2>
	                 	 <?php endif; ?>
	                 	 <?php if (!empty($settings['description'])): ?>
	                     <p class="tp-text-rgba-2  tp-ff-roboto lh-26 mb-40"><?php echo wp_kses_post($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <div class="d-flex flex-wrap align-items-center">
	                     	<?php if (!empty($settings['btn1_text'])): ?>
	                        <a href="<?php echo wp_kses_post($settings['btn1_link']); ?>" class="tp-btn-switch-text mr-30 mb-10 p-relative tp-bg-common-black tp-round-4 fs-16 ls-m-2 tp-text-common-white hover-text-white fw-500 d-inline-block text-center tp-ff-poppins">
	                           <span class="tp-btn-cpc-lg">
	                              <span class="btn-double-text" data-text="<?php echo wp_kses_post($settings['btn1_text']); ?>"><?php echo wp_kses_post($settings['btn1_text']); ?></span>
	                           </span>
	                        </a>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['btn2_text'])): ?>
	                        <a href="<?php echo wp_kses_post($settings['btn2_link']); ?>" class="tp-ff-poppins fw-500 mb-10 ls-m-2 tp-text-common-greyish hover-text-white underline-white tp-transition"><?php echo wp_kses_post($settings['btn2_text']); ?></a>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	               <div class="col-lg-5">
	                  <div class="tp-hero-cpc-thumb mb-30 p-relative">
	                  	 <?php if (!empty($settings['featured_image']['url'])): ?>
	                     <img class="updown" src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_1']['url'])): ?>
	                     <img class="coin-1 p-absolute moving" src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_2']['url'])): ?>
	                     <img class="coin-2 p-absolute moving-2" src="<?php echo esc_url($settings['shape_image_2']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['shape_image_3']['url'])): ?>
	                     <img class="coin-3 p-absolute moving" src="<?php echo esc_url($settings['shape_image_3']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <span class="dot dot-1 p-absolute moving"></span>
	                     <span class="dot dot-2 p-absolute moving-2"></span>
	                     <span class="dot dot-3 p-absolute moving"></span>
	                     <span class="dot dot-4 p-absolute moving-2"></span>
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
		</script>
	  	<?php }  ?>
	<?php
	}

}