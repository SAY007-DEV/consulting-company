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
class BdevsMenuPizza extends \Elementor\Widget_Base {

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
		return 'bdevs-menu-pizza';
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
		return __( 'Menu Pizza', 'bdevs-elementor' );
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
		return 'eicon-menu-toggle';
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
				'label' => esc_html__( 'Menu', 'bdevs-elementor' ),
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
			'section_content_heading2',
			[
				'label' => esc_html__( 'Discount', 'bdevs-elementor' ),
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
			'discount_image',
			[
				'label'   => esc_html__( 'Discount Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'discount_subtitle',
			[
				'label'       => __( 'Discount Subtitle', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Discount Subtitle', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'discount_title',
			[
				'label'       => __( 'Discount Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Discount Title', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'btn_text',
			[
				'label'       => __( 'Button Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Button', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'btn_link',
			[
				'label'       => __( 'Button Link', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
				'label_block' => true,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
		    'section_awards',
		    [
		        'label' => esc_html__( 'Menu Items', 'bdevs-elementor' ),
		    ]
		);

		$repeater2  = new \Elementor\Repeater();

		$repeater2 ->add_control(
		    'title',
		    [
		        'label' => esc_html__('Title', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::TEXT,
		        'default' => 'Title',
		        'label_block' => true,
		    ]
		);

		$repeater2->add_control(
			'link_title',
			[
				'label'       => __( 'Link', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
				'label_block' => true,
			]
		);

		$repeater2 ->add_control(
		    'description',
		    [
		        'label' => esc_html__('Description', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::TEXTAREA,
		        'default' => 'Write your description here.',
		    ]
		);

		$repeater2->add_control(
			'product_image',
			[
				'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$repeater2 ->add_control(
		    'price',
		    [
		        'label' => esc_html__('Price', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::TEXT,
		        'default' => '$9.99',
		    ]
		);

		$repeater2 ->add_control(
		    'badge',
		    [
		        'label' => esc_html__('Badge Text', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::TEXT,
		        'default' => 'HOT',
		    ]
		);

		$repeater2 ->add_control(
		    'color',
		    [
		        'label' => esc_html__('Badge Text Color', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'default' => '#000000',
		    ]
		);

		$repeater2 ->add_control(
		    'bg_color',
		    [
		        'label' => esc_html__('Badge Background', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::COLOR,
		        'default' => '#ffb72e',
		    ]
		);

		$repeater2 ->add_control(
		    'chose_style',
		    [
		        'label' => esc_html__('Rating (Stars)', 'bdevs-elementor'),
		        'type' => \Elementor\Controls_Manager::SELECT,
		        'options' => [
		            '5' => '★★★★★',
		            '4' => '★★★★☆',
		            '3' => '★★★☆☆',
		            '2' => '★★☆☆☆',
		            '1' => '★☆☆☆☆',
		        ],
		        'default' => '5',
		    ]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
		    'tab_title',
		    [
		        'label' => esc_html__( 'Tab Title', 'bdevs-elementor' ),
		        'type' => \Elementor\Controls_Manager::TEXT,
		        'default' => '',
		    ]
		);

		$repeater->add_control(
		    'list_item',
		    [
		        'label' => esc_html__( 'List Items', 'bdevs-elementor' ),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => $repeater2->get_controls(),
		        'title_field' => '{{{ title }}}',
		    ]
		);

		$this->add_control(
		    'tabs',
		    [
		        'label' => esc_html__( 'Tabs', 'bdevs-elementor' ),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => $repeater->get_controls(),
		        'title_field' => '{{{ tab_title }}}',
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

		$this->add_control(
			'show_discount',
			[
				'label'   => esc_html__( 'Show Discount', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

	}

	public function render() {

		$settings  = $this->get_settings_for_display();
		extract($settings);
		?>
		<div class="tp-price-pizza-area pt-160">
	         <div class="container container-1230">
	            <div class="row gx-24">
	               <?php if (!empty($settings['subtitle']) || !empty($settings['title'])): ?>
	               <div class="col-12">
	                  <div class="tp-pizza-title-wrap text-center mb-50" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="mb-15 d-inline-block tp-text-theme-5 fw-600 fs-16 ls-2 tp-ff-roboto"><i class="fa-sharp fa-solid fa-minus"></i> 
	                     	<?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <?php if ( $settings['show_discount'] ) : ?>
	               <div class="col-xl-4 col-lg-8" data-anime='{ "el": "childs", "translateX": [-30, 1], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue":200, "easing": "easeOutQuad" }'>
	                  <div class="tp-price-pizza-discount text-center bg-position tp-round-6 mr-50 mb-30" data-background="<?php echo wp_kses_post($settings['bg_image']['url']); ?>">
	                  	<?php if (!empty($settings['discount_subtitle'])): ?>
	                     <span class="tp-ff-roboto fw-500 fs-18 tp-text-common-white d-inline-block mb-15"><?php print wp_kses_post($settings['discount_subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['discount_title'])): ?>
	                     <h3 class="tp-ff-staat fw-400 fs-40 tp-text-common-white lh-1 mb-35"><?php print wp_kses_post($settings['discount_title']); ?> </h3>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['btn_text'])): ?>
	                     <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text mb-45 tp-bg-common-yellow fs-18 p-relative tp-round-5 d-inline-block tp-text-common-white hover-text-white fw-400 tp-ff-staat ls-6 lh-1 text-uppercase">
	                        <span class="tp-btn-pizza-lg">
	                           <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
	                        </span>
	                     </a>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['discount_image']['url'])): ?>
	                     <div class="d-block">
	                        <img src="<?php echo wp_kses_post($settings['discount_image']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <?php 
                     	foreach ( $settings['tabs'] as $item ) : 
                	?>
                	
	               <div class="col-xl-4 col-lg-6 col-md-6" data-anime='{ "el": "childs", "translateX": [-30, 1], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue":200, "easing": "easeOutQuad" }'>
	               	<div class="tab_title"><?php echo wp_kses_post($item['tab_title']); ?></div>	
	               	  <?php
							foreach ( $item['list_item'] as $list ) :
					  ?>

	                  <div class="tp-price-pizza-content-wrap tp-round-5 tp-transition tp-bg-common-white mb-10">
	                     <div class="row align-items-center gx-20">
	                        <div class="col-5">
	                           <div class="tp-price-pizza-item p-relative">
	                           	  <?php if (!empty($list['product_image']['url'])) : ?>
	                              <img src="<?php echo esc_url($list['product_image']['url']); ?>" alt="">
	                              <?php endif; ?>
	                              <?php if (!empty($list['badge'])) : ?>
	                              <span class="hot p-absolute  fw-700 fs-14 ls-m-2 tp-ff-roboto d-inline-block" style="color: <?php echo wp_kses_post($list['color']); ?>; background-color: <?php echo wp_kses_post($list['bg_color']); ?>"><?php echo wp_kses_post($list['badge']); ?></span>
	                              <?php endif; ?>
	                           </div>
	                        </div>
	                        <div class="col-7">
	                           <div class="tp-price-pizza-content">
	                           	  <?php if (!empty($list['link_title'])) : ?>
	                              <h4 class="tp-ff-staat fw-400 fs-18 ls-3 tp-text-common-black-2 mb-0">
	                              	<a class="link underline-black" href="<?php echo wp_kses_post($list['link_title']); ?>"><?php echo wp_kses_post($list['title']); ?></a>
	                              </h4>
	                          	  <?php else: ?>
	                          	  <h4 class="tp-ff-staat fw-400 fs-18 ls-3 tp-text-common-black-2 mb-0">
	                              	<?php echo wp_kses_post($list['title']); ?>
	                              </h4>
	                          	  <?php endif; ?>
	                              <?php if (!empty($list['description'])) : ?>
	                              <p class="tp-ff-roboto fw-400 fs-14 tp-text-grey-4 mb-5"><?php echo wp_kses_post($list['description']); ?></p>
	                              <?php endif; ?>
	                              <div class="ratings mb-5">
	                              	 <?php if( wp_kses_post($list['chose_style']) == '5'): ?> 
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <?php elseif( wp_kses_post($list['chose_style']) == '4'): ?>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <?php elseif( wp_kses_post($list['chose_style']) == '3'): ?>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <?php elseif( wp_kses_post($list['chose_style']) == '2'): ?>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <?php elseif( wp_kses_post($list['chose_style']) == '1'): ?>
	                                 <span><i class="fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
	                                 <?php endif; ?>
	                              </div>
	                              <span class="tp-ff-staat fw-400 fs-18 tp-text-theme-5"><?php echo wp_kses_post($list['price']); ?></span>
	                           </div>
	                        </div>
	                     </div>
	                  </div>
	                  <?php endforeach; ?>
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
			</script>
		<?php }  ?>
	<?php
	}

}