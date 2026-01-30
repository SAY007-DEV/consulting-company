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
class BdevsCTAPizza extends \Elementor\Widget_Base {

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
		return 'bdevs-cta-pizza';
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
		return __( 'CTA Pizza', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Benefit widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-call-to-action';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Benefit widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'pizza-elementor' ];
	}

	public function get_keywords() {
		return [ 'cta' ];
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
				'label' => esc_html__( 'Call To Action', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Items', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'        => 'chose_style',
						'label'       => esc_html__( 'Select Style', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( 'Style 1', 'bdevs-elementor' ),
								'2'  => esc_html__( 'Style 2', 'bdevs-elementor' ),
							],
							'default'   => '1',
						'label_block' => true,
					],
					[
						'name'    => 'bg_image',
						'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
						'name'    => 'featured_image',
						'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
                        'name' => 'shape_text',
                        'label' => esc_html__( 'Shape Text', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Text',
                        'label_block' => true,
                        'condition' => [
			                 'chose_style' => ['2']
			            ],
                    ],
					[
						'name'        => 'subtitle',
						'label'       => esc_html__( 'Subtitle', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Subtitle' , 'bdevs-elementor' ),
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

		$this->end_controls_section();

	}

	public function render() {
		$settings  = $this->get_settings_for_display();
		extract($settings); ?>
		<div class="tp-order-area pb-125">
	        <div class="container container-1230">
	            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [800,1200], "scale": [1.1, 1], "rotateX": [50, 0], "opacity": [0,0.7], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	               <?php $i=0;
                     foreach ( $settings['tabs'] as $item ) : 
                     $i++;
                   ?>
                   <?php if( wp_kses_post($item['chose_style']) == '1'): ?> 
	               <div class="col-lg-6">
	                  <div class="tp-order-pizza-item mb-30 fix tp-round-6 p-relative bg-position" data-background="<?php print wp_kses_post($item['bg_image']['url']); ?>">
	                  	 <?php if (!empty($item['featured_image']['url'])): ?>
	                     <img class="tp-order-pizza-shape p-absolute" src="<?php print wp_kses_post($item['featured_image']['url']); ?>" alt="">
	                 	 <?php endif; ?>
	                 	 <?php if (!empty($item['subtitle'])): ?>
	                     <span class="tp-ff-roboto fw-400 fs-22 ls-m-2 tp-text-common-white mb-15 d-inline-block"><?php print wp_kses_post($item['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['title'])): ?>
	                     <h4 class="tp-ff-staat fw-400 fs-40 lh-1 tp-text-common-white mb-35"><?php print wp_kses_post($item['title']); ?></h4>
	                     <?php endif; ?>
	                     <?php if (!empty($item['btn_text'])): ?>
	                     <a href="<?php print wp_kses_post($item['btn_link']); ?>" class="tp-btn-switch-text fs-18 tp-bg-common-yellow p-relative tp-round-5 d-inline-block tp-text-common-black-2 hover-text-black fw-400 tp-ff-staat ls-6 lh-1">
	                        <span class="tp-btn-pizza-lg">
	                           <span class="btn-double-text" data-text="<?php print wp_kses_post($item['btn_text']); ?>"><?php print wp_kses_post($item['btn_text']); ?></span>
	                        </span>
	                     </a>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	               <div class="col-lg-6">
	                  <div class="tp-order-pizza-item-2 fix mb-30 tp-round-6 p-relative bg-position" data-background="<?php print wp_kses_post($item['bg_image']['url']); ?>">
	                     <div class="row align-items-end">
	                        <div class="col-xl-7 col-lg-6 col-md-6 col-sm-6">
	                           <div class="tp-order-pizza-2-thumb p-relative">
	                           	  <?php if (!empty($item['featured_image']['url'])): ?>
	                              <img class="tp-order-pizza-shape-2 p-relative z-index-1" src="<?php print wp_kses_post($item['featured_image']['url']); ?>" alt="">
	                              <?php endif; ?>
	                              <?php if (!empty($item['shape_text'])): ?>
	                              <div class="tp-hero-pizza-round p-absolute">
	                                 <span class="tp-hero-pizza-round-text p-relative text-center rounded-circle tp-bg-common-yellow tp-ff-staat fw-400 fs-14 lh-1 ls-m-2 tp-text-common-black-2">
	                                    <span class="d-inline-block pt-35 ls-4"><?php print wp_kses_post($item['shape_text']); ?></span>
	                                 </span>
	                              </div>
	                              <?php endif; ?>
	                           </div>
	                        </div>
	                        <div class="col-xl-5 col-lg-6 col-md-6 col-sm-6">
	                           <div class="tp-order-pizza-2-content">
	                           	  <?php if (!empty($item['subtitle'])): ?>
	                              <span class="tp-ff-roboto fw-400 fs-22 ls-m-2 tp-text-theme-5 mb-15 d-inline-block"><?php print wp_kses_post($item['subtitle']); ?></span>
	                              <?php endif; ?>
	                              <?php if (!empty($item['title'])): ?>
	                              <h4 class="tp-ff-staat fw-400 fs-40 lh-1 tp-text-common-black-2 mb-35"><?php print wp_kses_post($item['title']); ?></h4>
	                              <?php endif; ?>
	                              <?php if (!empty($item['btn_text'])): ?>
	                              <a href="<?php print wp_kses_post($item['btn_link']); ?>" class="tp-btn-switch-text fs-18 tp-bg-common-white p-relative tp-round-5 d-inline-block tp-text-common-black-2 hover-text-black fw-400 tp-ff-staat ls-6 lh-1">
	                                 <span class="tp-btn-pizza-lg">
	                                    <span class="btn-double-text" data-text="<?php print wp_kses_post($item['btn_text']); ?>"><?php print wp_kses_post($item['btn_text']); ?></span>
	                                 </span>
	                              </a>
	                              <?php endif; ?>
	                           </div>
	                        </div>
	                     </div>
	                  </div>
	               </div>
	               <?php endif; ?>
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
		</script>
	  	<?php }  ?>
	<?php
	}

}