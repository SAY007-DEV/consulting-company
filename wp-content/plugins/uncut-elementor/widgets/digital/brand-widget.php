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
class BdevsBrandDigital extends \Elementor\Widget_Base {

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
		return 'bdevs-brand-digital';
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
		return __( 'Brand Digital', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Brand widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-carousel';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Brand widget belongs to.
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
		return [ 'brand' ];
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
				'label' => esc_html__( 'Brand', 'Bdevs-elementor' ),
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
			'tabs',
			[
				'label' => esc_html__( 'Brand Items', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'    => 'tab_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
                  'name' => 'link',
                  'label' => esc_html__( 'Link', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'placeholder' => 'https://your-link.com',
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
		<div class="tp-brand-area pb-130">
         <div class="container">
            <div class="row">
            	<?php if (!empty($settings['description'])): ?>
               <div class="col-lg-2">
                  <div class="tp-brand-digi-content" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <p class=" fw-600 fs-16 fs-18 tp-text-common-black lh-20"><?php print wp_kses_post($settings['description']); ?></p>
                  </div>
               </div>
               <div class="col-lg-10">
                  <div class="tp-brand-digi-slider">
                     <div class="swiper-container tp-brand-digi-slider-active">
                        <div class="swiper-wrapper slide-transtion">
                        	<?php 
		                	  		foreach ( $settings['tabs'] as $item ) : 
	  	  				  			?>
	  	  				  			<div class="swiper-slide">
	  	  				  				<div class="tp-brand-item">
			  	  				  			<?php if (!empty($item['link'])) : ?>
		                         	<a href="<?php echo wp_kses_post($item['link']); ?>">
		                           	<img src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="">
		                         	</a>
		                         	<?php else: ?>
		                         	<img src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="">
		                         	<?php endif; ?>
	                         	</div>
                         	</div>
                           <?php endforeach; ?>
                        </div>
                     </div>
                  </div>
               </div>
            	<?php else: ?>
            	<div class="col-lg-12">
                  <div class="tp-brand-digi-slider">
                     <div class="swiper-container tp-brand-digi-slider-active">
                        <div class="swiper-wrapper slide-transtion">
                        	<?php 
		                	  		foreach ( $settings['tabs'] as $item ) : 
	  	  				  			?>
	  	  				  			<div class="swiper-slide">
	  	  				  				<div class="tp-brand-item">
			  	  				  			<?php if (!empty($item['link'])) : ?>
		                         	<a href="<?php echo wp_kses_post($item['link']); ?>">
		                           	<img src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="">
		                         	</a>
		                         	<?php else: ?>
		                         	<img src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="">
		                         	<?php endif; ?>
	                         	</div>
                         	</div>
                           <?php endforeach; ?>
                        </div>
                     </div>
                  </div>
               </div>
            	<?php endif; ?>
            </div>
         </div>
      </div>
		<?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
				var tp_brand_slide = new Swiper(".tp-brand-digi-slider-active", {
		        loop: true,
		        freemode: true,
		        slidesPerView: 'auto',
		        spaceBetween: 30,
		        centeredSlides: true,
		        allowTouchMove: false,
		        speed: 4000,
		        autoplay: {
		            delay: 1,
		            disableOnInteraction: true,
		        },
		    });
			</script>
		<?php }  ?>
	<?php
	}

}