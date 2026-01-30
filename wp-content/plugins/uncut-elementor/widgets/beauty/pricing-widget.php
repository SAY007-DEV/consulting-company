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
class BdevsPricingBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-pricing-beauty';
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
		return __( 'Pricing Beauty', 'bdevs-elementor' );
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
		return [ 'beauty-elementor' ];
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
			'shape_image',
			[
				'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
		        'label' => esc_html__( 'Pricing List', 'bdevs-elementor' ),
		    ]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'bg_image',
			[
				'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Title', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'       => __( 'Description', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => __( 'Write your description here.', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'price',
			[
				'label'       => __( 'Price', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( '$55', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'link',
			[
				'label'       => __( 'Link', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
				'label_block' => true,
			]
		);

		$this->add_control(
			'tabs',
			[
				'label' 		=> esc_html__( 'Pricing List', 'bdevs-elementor' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						
					],
				],
				'title_field' 	=> '{{{ title }}}',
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
		<div class="tp-pricing-area p-relative pb-140">
			 <?php if (!empty($settings['shape_image']['url'])): ?>
	         <img class="tp-price-salon-shape p-absolute" data-parallax='{"y": 300, "smoothness": 30}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
	         <?php endif; ?>
	         <div class="container container-1230">
	         	<?php if (!empty($settings['title']) || !empty($settings['subtitle'])) : ?>
	            <div class="row gx-24">
	               <div class="col-lg-12">
	                  <div class="tp-pricing-section-title text-center mb-50" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])) : ?>
	                     <span class="tp-ff-roboto fw-700 fs-16 tp-text-theme-3 ls-0 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-yeseva mb-35 fw-400 fs-50 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	            <?php endif; ?>
	            <div class="row g-0 tp-price-salon-border" data-anime='{ "el": "childs", "translateX": [-30, 1], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue":200, "easing": "easeOutQuad" }'>
	            	<?php 
	            		$total = count($settings['tabs']);
	            		$i=0;
                     	foreach ( $settings['tabs'] as $item ) : 
                     	$i++;
                     	$pt_class = ($i > 2) ? 'pt-40' : '';
                     	$pb_class = ($i <= $total - 2) ? 'pb-40' : '';
                	?>
                	<?php if($i % 2 == 1){ ?>
	               <div class="col-lg-6 <?php echo esc_attr($pt_class); ?> <?php echo esc_attr($pb_class); ?>">
	                  <div class="tp-price-salon-wrap tp-img-hover d-flex align-items-center justify-content-between mr-60">
	                     <div class="d-flex align-items-center mr-10">
	                     	<?php if (!empty($item['bg_image']['url'])) : ?>
	                        <div class="mr-30 overflow-hidden rounded-circle">
	                           <img class="rounded-circle tp-img-hover-inner" src="<?php print wp_kses_post($item['bg_image']['url']); ?>" alt="pricing">
	                        </div>
	                        <?php endif; ?>
	                        <div>
	                           <h4 class="tp-ff-yeseva title fw-400 fs-22 ls-m-1 tp-text-common-sky mb-5"><a href="<?php print wp_kses_post($item['link']); ?>"><?php print wp_kses_post($item['title']); ?></a></h4>
	                           <p class="tp-ff-roboto tp-text-grey-11 mb-0"><?php print wp_kses_post($item['description']); ?></p>
	                        </div>
	                     </div>
	                     <h5 class="tp-ff-yeseva price fw-400 fs-35 tp-text-grey-11"><?php print wp_kses_post($item['price']); ?></h5>
	                  </div>
	               </div>
	           	   <?php }else{ ?>
	           	   <div class="col-lg-6 <?php echo esc_attr($pt_class); ?> <?php echo esc_attr($pb_class); ?>">
	                  <div class="tp-price-salon-wrap tp-img-hover d-flex align-items-center justify-content-between">
	                     <div class="d-flex align-items-center mr-10">
	                     	<?php if (!empty($item['bg_image']['url'])) : ?>
	                        <div class="mr-30 overflow-hidden rounded-circle">
	                           <img class="rounded-circle tp-img-hover-inner" src="<?php print wp_kses_post($item['bg_image']['url']); ?>" alt="pricing">
	                        </div>
	                        <?php endif; ?>
	                        <div>
	                           <h4 class="tp-ff-yeseva title fw-400 fs-22 ls-m-1 tp-text-common-sky mb-5"><a href="<?php print wp_kses_post($item['link']); ?>"><?php print wp_kses_post($item['title']); ?></a></h4>
	                           <p class="tp-ff-roboto tp-text-grey-11 mb-0"><?php print wp_kses_post($item['description']); ?></p>
	                        </div>
	                     </div>
	                     <h5 class="tp-ff-yeseva price fw-400 fs-35 tp-text-grey-11"><?php print wp_kses_post($item['price']); ?></h5>
	                  </div>
	               </div>
	           	   <?php } ?>
	           	   <?php endforeach; ?>
	            </div>
	         </div>
	      </div>
      	<?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
			</script>
		<?php }  ?>
	<?php
	}

}