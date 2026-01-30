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
class BdevsPricingPizza extends \Elementor\Widget_Base {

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
		return 'bdevs-pricing-pizza';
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
		return __( 'Pricing Pizza', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Price widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-price-table';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Price widget belongs to.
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
		return [ 'pricing' ];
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
				'label' => esc_html__( 'Pricing', 'bdevs-elementor' ),
			]
		);	

		$this->add_control(
			'bg_image',
			[
				'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_text',
			[
				'label'       => __( 'Shape Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Text', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => __( 'Subtitle', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Subtitle', 'bdevs-elementor'),
				'label_block' => true,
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

		$this->end_controls_section();

		$this->start_controls_section(
		    'section_awards',
		    [
		        'label' => esc_html__( 'Items', 'bdevs-elementor' ),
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
						'label'       => esc_html__( 'Select Column', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( '4 Columns', 'bdevs-elementor' ),
								'2'  => esc_html__( '3 Columns', 'bdevs-elementor' ),
								'3'  => esc_html__( '2 Columns', 'bdevs-elementor' ),
							],
							'default'   => '2',
						'label_block' => true,
					],
					[
						'name'    => 'product_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
                        'name' => 'rate_count',
                        'label' => esc_html__( 'Rate', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '4.9',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'title',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'regular_price',
                        'label' => esc_html__( 'Regular Price', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '$57',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'sale_price',
                        'label' => esc_html__( 'Sale Price', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '$36',
                        'label_block' => true,
                    ],
                    [
                        'name' => 'link',
                        'label' => esc_html__( 'Link', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'https://your-link.com',
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
            ]
        );

		$this->end_controls_section();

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
				'description'  => 'Use align to match po
				sition',
				'default'      => 'left',
			]
		);

		$this->end_controls_section();

	}

	public function render() {

		$settings  = $this->get_settings_for_display();
		extract($settings);
		?>
		<div class="tp-product-area bg-position p-relative fix pt-155 pb-130" data-background="<?php echo wp_kses_post($settings['bg_image']['url']); ?>">
			 <?php if (!empty($settings['shape_image_1']['url'])) : ?>
	         <img class="tp-product-pizza-shape p-absolute d-none d-lg-block" data-parallax='{"y": 50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
	         <?php endif; ?>
	         <?php if (!empty($settings['shape_image_2']['url'])) : ?>
	         <img class="tp-product-pizza-shape-2 p-absolute d-none d-lg-block" data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
	         <?php endif; ?>
	         <?php if (!empty($settings['shape_text'])) : ?>
	         <span class="tp-product-pizza-shape-3 p-absolute d-none d-lg-block" data-parallax='{"x": 200, "smoothness": 20}'><?php print wp_kses_post($settings['shape_text']); ?></span>
	         <?php endif; ?>
	         <div class="container container-1230">
	            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	               <?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
	               <div class="col-12">
	                  <div class="tp-pizza-title-wrap text-center mb-55">
	                  	 <?php if (!empty($settings['subtitle'])) : ?>
	                     <span class="mb-20 d-inline-block tp-text-theme-5 fw-600 fs-16 ls-2 tp-ff-roboto"><i class="fa-sharp fa-solid fa-minus"></i> <?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2 mb-15"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <?php foreach ($settings['tabs'] as $item) : ?>
	               <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
	               <div class="col-lg-3 col-md-6">
	                  <div class="tp-product-pizza-item tp-round-5 text-center mb-30">
	                  	 <?php if (!empty($item['product_image']['url'])) : ?>
	                     <div class="mb-45">
	                        <img class="thumb rounded-circle" src="<?php echo esc_url($item['product_image']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <div class="d-block mb-20">
	                     	<?php if (!empty($item['count'])) : ?>
	                        <span class="tp-product-pizza-ratings tp-ff-roboto fw-600 fs-20 ls-m-2 tp-text-common-black-2"><?php echo wp_kses_post($item['rate_count']); ?>
	                           <span class="d-inline-block tp-bg-theme-5 tp-text-common-white"><i class="fa-sharp fa-solid fa-star"></i></span>
	                        </span>
	                        <?php endif; ?>
	                     </div>
	                     <h4 class="tp-ff-staat fw-400 fs-26 ls-2 tp-text-common-black-2 mb-5"><a href="<?php echo wp_kses_post($item['link']); ?>" class="underline-black"><?php echo wp_kses_post($item['title']); ?></a></h4>
	                     <span class="tp-ff-staat fw-400 fs-22 ls-2 tp-text-theme-5">
	                     	<?php if (!empty($item['regular_price'])) : ?>
	                     	<del class="tp-text-grey-4 mr-5"><?php echo wp_kses_post($item['regular_price']); ?> </del>
	                     	<?php endif; ?>
	                     	<?php if (!empty($item['sale_price'])) : ?>
	                     	<?php echo wp_kses_post($item['sale_price']); ?> 
	                     	<?php endif; ?>
	                     </span>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	               <div class="col-lg-4 col-md-6">
	                  <div class="tp-product-pizza-item tp-round-5 text-center mb-30">
	                  	 <?php if (!empty($item['product_image']['url'])) : ?>
	                     <div class="mb-45">
	                        <img class="thumb rounded-circle" src="<?php echo esc_url($item['product_image']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <div class="d-block mb-20">
	                     	<?php if (!empty($item['rate_count'])) : ?>
	                        <span class="tp-product-pizza-ratings tp-ff-roboto fw-600 fs-20 ls-m-2 tp-text-common-black-2"><?php echo wp_kses_post($item['rate_count']); ?>
	                           <span class="d-inline-block tp-bg-theme-5 tp-text-common-white"><i class="fa-sharp fa-solid fa-star"></i></span>
	                        </span>
	                        <?php endif; ?>
	                     </div>
	                     <h4 class="tp-ff-staat fw-400 fs-26 ls-2 tp-text-common-black-2 mb-5"><a href="<?php echo wp_kses_post($item['link']); ?>" class="underline-black"><?php echo wp_kses_post($item['title']); ?></a></h4>
	                     <span class="tp-ff-staat fw-400 fs-22 ls-2 tp-text-theme-5">
	                     	<?php if (!empty($item['regular_price'])) : ?>
	                     	<del class="tp-text-grey-4 mr-5"><?php echo wp_kses_post($item['regular_price']); ?> </del>
	                     	<?php endif; ?>
	                     	<?php if (!empty($item['sale_price'])) : ?>
	                     	<?php echo wp_kses_post($item['sale_price']); ?> 
	                     	<?php endif; ?>
	                     </span>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
	               <div class="col-lg-6 col-md-6">
	                  <div class="tp-product-pizza-item tp-round-5 text-center mb-30">
	                  	 <?php if (!empty($item['product_image']['url'])) : ?>
	                     <div class="mb-45">
	                        <img class="thumb rounded-circle" src="<?php echo esc_url($item['product_image']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <div class="d-block mb-20">
	                     	<?php if (!empty($item['count'])) : ?>
	                        <span class="tp-product-pizza-ratings tp-ff-roboto fw-600 fs-20 ls-m-2 tp-text-common-black-2"><?php echo wp_kses_post($item['rate_count']); ?>
	                           <span class="d-inline-block tp-bg-theme-5 tp-text-common-white"><i class="fa-sharp fa-solid fa-star"></i></span>
	                        </span>
	                        <?php endif; ?>
	                     </div>
	                     <h4 class="tp-ff-staat fw-400 fs-26 ls-2 tp-text-common-black-2 mb-5"><a href="<?php echo wp_kses_post($item['link']); ?>" class="underline-black"><?php echo wp_kses_post($item['title']); ?></a></h4>
	                     <span class="tp-ff-staat fw-400 fs-22 ls-2 tp-text-theme-5">
	                     	<?php if (!empty($item['regular_price'])) : ?>
	                     	<del class="tp-text-grey-4 mr-5"><?php echo wp_kses_post($item['regular_price']); ?> </del>
	                     	<?php endif; ?>
	                     	<?php if (!empty($item['sale_price'])) : ?>
	                     	<?php echo wp_kses_post($item['sale_price']); ?> 
	                     	<?php endif; ?>
	                     </span>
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