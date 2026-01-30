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
class BdevsOfferSliderCurrency extends \Elementor\Widget_Base {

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
		return 'bdevs-offerslider-currency';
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
		return __( 'Offer Slider Currency', 'bdevs-elementor' );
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
		return 'eicon-carousel-loop';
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
		return [ 'currency-elementor' ];
	}

	public function get_keywords() {
		return [ 'Offer Slider' ];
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
				'label' => esc_html__( 'Offer Slider', 'Bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                		[
								'name'    => 'icon_image',
								'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
								'type'    => Controls_Manager::MEDIA,
								'dynamic' => [ 'active' => true ],
								'default'     => esc_html__( '' , 'bdevs-elementor' ),
							],
                    	[
                        'name' => 'title',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title',
                        'label_block' => true,
                    	],
                    	[
                        'name' => 'text',
                        'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Text',
                        'label_block' => true,
                    	],
                    	[
                        'name' => 'price',
                        'label' => esc_html__( 'Price', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Price',
                        'label_block' => true,
                    	],
                    	[
                        'name' => 'percent',
                        'label' => esc_html__( ' %  Increase/Decrease', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '-0.26%',
                        'label_block' => true,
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
		<div id="app" class="tp-offer-cpc-slider tp-currency-bg fix">
         <div class="swiper-container tp-offer-cpc-slider-active">
            <div class="swiper-wrapper slide-transtion">
            	<?php 
               	foreach ($settings['tabs'] as $item) :
               ?>
               <div class="swiper-slide">
                  <div class="tp-offer-cpc-item d-flex align-items-center">
                  	<?php if (!empty($item['icon_image']['url'])) : ?>
                     <span class="mr-10">
                        <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                     </span>
                     <?php endif; ?>
                     <?php if (!empty($item['title'])) : ?>
                     <span class="tp-text-common-white fw-500 ls-m-2 tp-ff-poppins mr-10"><?php print wp_kses_post($item['title']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($item['text'])) : ?>
                     <span class="tp-text-rgba-3 fs-14 fw-500 ls-m-2 tp-ff-poppins mr-15"><?php print wp_kses_post($item['text']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($item['price'])) : ?>
                     <span class="tp-text-common-white fw-500 ls-m-2 tp-ff-poppins mr-15"><?php print wp_kses_post($item['price']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($item['percent'])) : ?>
                     <span class="tp-text-theme-4 fw-500 ls-m-2 tp-ff-poppins"><?php print wp_kses_post($item['percent']); ?></span>
                     <?php endif; ?>
                  </div>
               </div>
               <?php endforeach; ?>
            </div>
         </div>
      </div>
      <?php if (is_admin())
		  { ?>
			<script type="text/javascript">
				var tp_brand_slide = new Swiper(".tp-offer-cpc-slider-active", {
			        loop: true,
			        freemode: true,
			        slidesPerView: 'auto',
			        spaceBetween: 0,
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