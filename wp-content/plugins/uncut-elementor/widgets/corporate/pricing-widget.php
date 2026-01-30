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
class BdevsPricingCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-pricing-corporate';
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
		return __( 'Pricing Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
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
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1' => esc_html__( 'Home Page', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Pricing Page', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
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
			'icon_image',
			[
				'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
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
				'default'     => __( 'Individual', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'subtitle',
			[
				'label'       => __( 'Subtitle', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Perfect for your small business', 'bdevs-elementor' ),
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
			'period',
			[
				'label'       => __( 'Period', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( '/month', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'btn_text',
			[
				'label'       => __( 'Button Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Button', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'btn_link',
			[
				'label'       => __( 'Button Link', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
				'label_block' => true,
			]
		);

		$repeater2 = new \Elementor\Repeater();
		$repeater2->add_control(
			'switcher_sp_item',
			[
				'label' => esc_html__( 'Enabled?', 'bdevs-elementor' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'bdevs-elementor' ),
				'label_off' => esc_html__( 'No', 'bdevs-elementor' ),
				'default' => 'yes',
			]
		);
		$repeater2->add_control(
			'text_item',
			[
				'label'       => __( 'List Item', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => __( 'List Item', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'list_item',
			[
				'label' 		=> esc_html__( 'List Items', 'bdevs-elementor' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater2->get_controls(),
				'default' 		=> [
					[
						
					],
				],
				'title_field' 	=> '{{{ text_item }}}',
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-pricing-area tp-bg-common-black-3 p-relative pt-140 pb-110 z-index-1">
			 <?php if (!empty($settings['shape_image']['url'])): ?>
	         <img class="tp-price-cpr-shape p-absolute" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="shape">
	         <?php endif; ?>
	         <div class="container container-1230">
	         	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
	            <div class="row">
	               <div class="col-lg-12">
	                  <div class="tp-price-cpr-title mb-55 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])) : ?>
	                     <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-white fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-jakarta fs-60 fs-sm-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-white"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	            <?php endif; ?>
	            <div class="row">
	            	<?php $i=0;
			            foreach ( $settings['tabs'] as $item ) : 
			            $i++;
				   	?>
				   	<?php if($i % 3 == 2){ ?>
				   	<div class="col-xl-4 col-lg-6 col-md-6" data-anime='{ "translateX": [<?php $i*(-50) + 100; ?>, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  <div class="tp-price-cpr-item tp-price-cpr-item-main mb-30">
	                     <div class="tp-price-cpr-head">
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <div class="tp-price-cpr-icon mb-20">
	                           <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                        </div>
	                        <?php endif; ?>
	                        <?php if (!empty($item['title'])) : ?>
	                        <h5 class="tp-ff-jakarta fs-24 ls-m-2 tp-text-common-white"><?php print wp_kses_post($item['title']); ?></h5>
	                        <?php endif; ?>
	                        <?php if (!empty($item['subtitle'])) : ?>
	                        <p class="tp-text-grey-3 mb-25 tp-ff-jakarta fs-17 fw-500 ls-m-2 tp-text-common-white"><?php print wp_kses_post($item['subtitle']); ?></p>
	                        <?php endif; ?>
	                        <div class="d-flex align-items-end mb-40">
	                           <h3 class="tp-text-common-white fs-42 ls-m-4 tp-ff-jakarta mb-0"><?php print wp_kses_post($item['price']); ?></h3>
	                           <span class="tp-ff-jakarta fs-17 ls-m-2 tp-text-common-white mb-5"><?php print wp_kses_post($item['period']); ?></span>
	                        </div>
	                     </div>
	                     <?php if (!empty($item['btn_text'])) : ?>
	                     <div class="tp-about-cpr-btn mb-20">
	                        <a href="<?php print wp_kses_post($item['btn_link']); ?>" class="tp-btn-cpr-border-3 d-block w-100 tp-btn-gradient mr-15 tp-round-6 fs-18 tp-text-common-white hover-text-white fw-700 d-inline-block text-center tp-ff-jakarta">
	                           <?php print wp_kses_post($item['btn_text']); ?>
	                        </a>
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-price-digi-list tp-price-cpr-list tp-round-6">
	                        <ul>
	                           <?php
									foreach ( $item['list_item'] as $list ) :
							   	?>
							   	<?php if ($list['switcher_sp_item'] === 'yes') { ?>
	                           <li>
	                              <span class="icon">
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                              <span><?php echo wp_kses_post($list['text_item']); ?></span>
	                           </li>
	                           <?php } else { ?>
	                           <li class="disable">
	                              <span class="icon">
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                             <span> <?php echo wp_kses_post($list['text_item']); ?></span>
	                           </li>
	                           <?php } ?>
	                           <?php endforeach; ?>
	                        </ul>
	                     </div>
	                  </div>
	               </div>
	           	   <?php }else{ ?>
	               <div class="col-xl-4 col-lg-6 col-md-6" data-anime='{ "translateX": [<?php $i*(-50) + 100; ?>, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  <div class="tp-price-cpr-item mb-30">
	                     <div class="tp-price-cpr-head">
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <div class="tp-price-cpr-icon mb-20">
	                           <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                        </div>
	                        <?php endif; ?>
	                        <?php if (!empty($item['title'])) : ?>
	                        <h5 class="tp-ff-jakarta fs-24 ls-m-2 tp-text-common-white"><?php print wp_kses_post($item['title']); ?></h5>
	                        <?php endif; ?>
	                        <?php if (!empty($item['subtitle'])) : ?>
	                        <p class="tp-text-grey-3 mb-25 tp-ff-jakarta fs-17 fw-500 ls-m-2 tp-text-common-white"><?php print wp_kses_post($item['subtitle']); ?></p>
	                        <?php endif; ?>
	                        <div class="d-flex align-items-end mb-40">
	                           <h3 class="tp-text-common-white fs-42 ls-m-4 tp-ff-jakarta mb-0"><?php print wp_kses_post($item['price']); ?></h3>
	                           <span class="tp-ff-jakarta fs-17 ls-m-2 tp-text-common-white mb-5"><?php print wp_kses_post($item['period']); ?></span>
	                        </div>
	                     </div>
	                     <?php if (!empty($item['btn_text'])) : ?>
	                     <div class="tp-about-cpr-btn mb-20">
	                        <a href="<?php print wp_kses_post($item['btn_link']); ?>" class="tp-btn-cpr-border-3 w-100 d-block hover-bg-white hover-text-black tp-round-6 fs-18 tp-text-common-white fw-600 text-center tp-ff-jakarta">
	                           <?php print wp_kses_post($item['btn_text']); ?>
	                        </a>
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-price-digi-list tp-price-cpr-list tp-round-6">
	                        <ul>
	                        	<?php
									foreach ( $item['list_item'] as $list ) :
							   	?>
							   	<?php if ($list['switcher_sp_item'] === 'yes') { ?>
	                           <li>
	                              <span class="icon">
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                              <span><?php echo wp_kses_post($list['text_item']); ?></span>
	                           </li>
	                           <?php } else { ?>
	                           <li class="disable">
	                              <span class="icon">
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                             <span> <?php echo wp_kses_post($list['text_item']); ?></span>
	                           </li>
	                           <?php } ?>
	                           <?php endforeach; ?>
	                        </ul>
	                     </div>
	                  </div>
	               </div>
	           		<?php } ?>	
	           		<?php endforeach; ?>
	            </div>
	         </div>
	      </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-pricing-area p-relative pt-140 pb-110 tp-bg-grey-5 z-index-1">
	    	 <?php if (!empty($settings['shape_image']['url'])): ?>
	         <img class="tp-price-cpr-shape p-absolute" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="shape">
	         <?php endif; ?>
	         <div class="container container-1230">
	            <div class="row">
	               <?php $i=0;
			            foreach ( $settings['tabs'] as $item ) : 
			            $i++;
				   	?>
				   	<?php if($i % 3 == 2){ ?>
				   	<div class="col-xl-4 col-lg-6 col-md-6" data-anime='{ "translateX": [<?php $i*(-50) + 100; ?>, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  <div class="tp-price-cpr-item tp-price-cpr-item-main tp-price-cpr-2-item-main mb-30">
	                     <div class="tp-price-cpr-head">
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <div class="tp-price-cpr-icon mb-20">
	                           <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                        </div>
	                        <?php endif; ?>
	                        <?php if (!empty($item['title'])) : ?>
	                        <h5 class="tp-ff-jakarta fs-24 ls-m-2 tp-text-common-black-3"><?php print wp_kses_post($item['title']); ?></h5>
	                        <?php endif; ?>
	                        <?php if (!empty($item['subtitle'])) : ?>
	                        <p class="tp-text-grey-3 mb-25 tp-ff-jakarta fs-17 fw-500 ls-m-2 tp-text-common-white"><?php print wp_kses_post($item['subtitle']); ?></p>
	                        <?php endif; ?>
	                        <div class="d-flex align-items-end mb-40">
	                           <h3 class="tp-text-common-black-3 fs-42 ls-m-4 tp-ff-jakarta mb-0"><?php print wp_kses_post($item['price']); ?></h3>
	                           <span class="tp-ff-jakarta fs-17 ls-m-2 tp-text-common-black-3 mb-5"><?php print wp_kses_post($item['period']); ?></span>
	                        </div>
	                     </div>
	                     <?php if (!empty($item['btn_text'])) : ?>
	                     <div class="tp-about-cpr-btn mb-20">
	                        <a href="<?php print wp_kses_post($item['btn_link']); ?>" class="tp-btn-cpr-border-3 d-block w-100 tp-btn-gradient mr-15 tp-round-6 fs-18 tp-text-common-white hover-text-white fw-700 d-inline-block text-center tp-ff-jakarta">
	                           <?php print wp_kses_post($item['btn_text']); ?>
	                        </a>
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-price-digi-list tp-price-cpr-list tp-round-6">
	                        <ul>
	                           <?php
									foreach ( $item['list_item'] as $list ) :
							   	?>
							   	<?php if ($list['switcher_sp_item'] === 'yes') { ?>
	                           <li>
	                              <span class="icon">
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                              <span><?php echo wp_kses_post($list['text_item']); ?></span>
	                           </li>
	                           <?php } else { ?>
	                           <li class="disable">
	                              <span class="icon">
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                             <span> <?php echo wp_kses_post($list['text_item']); ?></span>
	                           </li>
	                           <?php } ?>
	                           <?php endforeach; ?>
	                        </ul>
	                     </div>
	                  </div>
	               </div>
	           	   <?php }else{ ?>
	               <div class="col-xl-4 col-lg-6 col-md-6" data-anime='{ "translateX": [<?php $i*(-50) + 100; ?>, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  <div class="tp-price-cpr-item tp-price-cpr-2-item mb-30">
	                     <div class="tp-price-cpr-head">
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <div class="tp-price-cpr-icon mb-20">
	                           <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                        </div>
	                        <?php endif; ?>
	                        <?php if (!empty($item['title'])) : ?>
	                        <h5 class="tp-ff-jakarta fs-24 ls-m-2 tp-text-common-black-3"><?php print wp_kses_post($item['title']); ?></h5>
	                        <?php endif; ?>
	                        <?php if (!empty($item['subtitle'])) : ?>
	                        <p class="tp-text-grey-3 mb-25 tp-ff-jakarta fs-17 fw-500 ls-m-2 tp-text-common-white"><?php print wp_kses_post($item['subtitle']); ?></p>
	                        <?php endif; ?>
	                        <div class="d-flex align-items-end mb-40">
	                           <h3 class="tp-text-common-black-3 fs-42 ls-m-4 tp-ff-jakarta mb-0"><?php print wp_kses_post($item['price']); ?></h3>
	                           <span class="tp-ff-jakarta fs-17 ls-m-2 tp-text-common-black-3 mb-5"><?php print wp_kses_post($item['period']); ?></span>
	                        </div>
	                     </div>
	                     <?php if (!empty($item['btn_text'])) : ?>
	                     <div class="tp-about-cpr-btn mb-20">
	                        <a href="<?php print wp_kses_post($item['btn_link']); ?>" class="tp-btn-cpr-border-3 w-100 d-block hover-bg-white hover-text-black tp-round-6 fs-18 tp-text-common-black-3 fw-600 text-center tp-ff-jakarta">
	                           <?php print wp_kses_post($item['btn_text']); ?>
	                        </a>
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-price-digi-list tp-price-cpr-list tp-round-6">
	                        <ul>
	                        	<?php
									foreach ( $item['list_item'] as $list ) :
							   	?>
							   	<?php if ($list['switcher_sp_item'] === 'yes') { ?>
	                           <li>
	                              <span class="icon">
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                              <span><?php echo wp_kses_post($list['text_item']); ?></span>
	                           </li>
	                           <?php } else { ?>
	                           <li class="disable">
	                              <span class="icon">
	                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
	                                 </svg>
	                              </span>
	                             <span> <?php echo wp_kses_post($list['text_item']); ?></span>
	                           </li>
	                           <?php } ?>
	                           <?php endforeach; ?>
	                        </ul>
	                     </div>
	                  </div>
	               	</div>
	           		<?php } ?>	
	           		<?php endforeach; ?>
	            </div>
	         </div>
	      </div>
	    <?php endif; ?>
      	<?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
			</script>
		<?php }  ?>
	<?php
	}

}