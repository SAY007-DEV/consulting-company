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
class BdevsBrandITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-brand-it-solution';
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
		return __( 'Brand IT Solution', 'bdevs-elementor' );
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
		return [ 'it-solution-elementor' ];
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
	        'bottom_text',
	        [
	            'label' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-brand-area pt-100">
	        <div class="container container-1230">
	            <div class="tp-brand-slide-box-2">
	               <div class="row">
	                  <div class="col-xl-12">
	                     <div class="tp-brand-cpr-slider mb-80">
	                        <div class="swiper-container tp-brand-digi-slider-active">
	                           <div class="swiper-wrapper slide-transtion">
	                           	  <?php 
				                	  foreach ( $settings['tabs'] as $item ) : 
			  	  				  ?>
	                              <div class="swiper-slide">
	                                 <div class="tp-brand-item text-center">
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
	                     <?php if (!empty($settings['bottom_text'])): ?>
	                     <div class="tp-brand-it-content text-center">
	                        <span class="tp-brand-it-border d-block"></span>
	                        <p class="tp-ff-jakarta fw-500 fs-16 tp-text-grey-4 mb-0 d-inline-block"><?php echo wp_kses_post($settings['bottom_text']); ?></p>
	                     </div>
	                     <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	        </div>
	    </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-brand-area pt-120">
         <div class="container container-1230">
            <div class="tp-brand-slide-box-2">
               <div class="row">
                  <div class="col-xl-12">
                     <div class="tp-brand-cpr-slider pb-140">
                        <div class="swiper-container tp-brand-digi-slider-active">
                           <div class="swiper-wrapper slide-transtion">
                              <?php 
			                	  foreach ( $settings['tabs'] as $item ) : 
		  	  				  ?>
                              <div class="swiper-slide">
                                 <div class="tp-brand-item text-center">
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
               </div>
            </div>
         </div>
      </div>
	    <?php endif; ?>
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