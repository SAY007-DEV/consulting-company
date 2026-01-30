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
class BdevsPricingDigital extends \Elementor\Widget_Base {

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
		return 'bdevs-pricing-digital';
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
		return __( 'Pricing Digital', 'bdevs-elementor' );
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
		return [ 'digital-elementor' ];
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
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Basic plan', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'bg_color',
			[
				'label'       => __( 'Title Background Color', 'bdevs-elementor' ),
				'type'        => Controls_Manager::COLOR,
				'default'     => __( '#c8f7fd', 'bdevs-elementor' ),
			]
		);

		$repeater->add_control(
			'currency',
			[
				'label'       => __( 'Currency', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( '$', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'price',
			[
				'label'       => __( 'Price', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( '49', 'bdevs-elementor' ),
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
			'description',
			[
				'label'       => __( 'Description', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => __( 'Write your description here.', 'bdevs-elementor' ),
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
		<div class="tp-pricing-area pt-145 pb-120">
         <div class="container">
            <div class="row">
            	<?php if (!empty($settings['title'])) : ?>
               <div class="col-lg-12">
                  <div class="text-center mb-60" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="lh-1 fs-60 fs-lg-45 fs-sm-40"><?php print wp_kses_post($settings['title']); ?></h2>
                  </div>                                                   
               </div>
               <?php endif; ?>
               <?php $i=0;
			            foreach ( $settings['tabs'] as $item ) : 
			            $i++;
			   	?>
			   	<?php if($i % 3 == 2){ ?>
               <div class="col-xl-4 col-lg-6 col-md-6" data-anime='{ "translateX": [0, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                  <div class="tp-price-digi-item tp-bg-common-white tp-round-10 mb-30">
                    <div class="text-center">
                     <div class="tp-price-digi-head mb-20">
                        <h5 class="tp-ff-body d-inline-block mb-55 fs-14 ls-2 tp-round-17" style="background: <?php print wp_kses_post($item['bg_color']); ?>;"><?php print wp_kses_post($item['title']); ?></h5>
                        <div class="d-block">
                           <span class="fs-30 mt-meinus d-inline-block tp-text-common-black fw-700 tp-ff-heading"><?php print wp_kses_post($item['currency']); ?></span>
                           <span class="fs-48 d-inline-block tp-text-common-black fw-700 tp-ff-heading"><?php print wp_kses_post($item['price']); ?></span>
                           <span class="fs-18 d-inline-block tp-text-common-black fw-700"><?php print wp_kses_post($item['period']); ?></span>
                        </div>
                     </div>
                     <?php if (!empty($item['description'])) : ?>
                     <p class="fs-14 lh-22 mb-40"><?php print wp_kses_post($item['description']); ?></p>
                     <?php endif; ?>
                    </div>
                    <?php if (!empty($item['btn_text'])) : ?>
                     <div class="mb-40">
                        <a href="<?php print wp_kses_post($item['btn_link']); ?>" class="tp-btn-lg tp-bg-theme-primary tp-btn-switch-animation tp-round-10 fs-16 tp-text-common-black fw-600 d-inline-block w-100 text-center">
                           <span class="d-flex align-items-center justify-content-center">
                              <span class="btn-text"><?php print wp_kses_post($item['btn_text']); ?></span>
                              <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                              <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                          </span> 
                        </a>
                     </div>
                     <?php endif; ?>
                     <div class="tp-price-digi-list">
                        <ul>
                        	<?php
										foreach ( $item['list_item'] as $list ) :
					   	 		?>
					   	 		<?php if ($list['switcher_sp_item'] === 'yes') { ?>
                           <li>
                              <span class="icon">
                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="#072032" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                 </svg>
                              </span>
                              <span><?php echo wp_kses_post($list['text_item']); ?></span>
                           </li>
                           <?php } else { ?>
                           <li class="disable">
                              <span class="icon">
                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="#072032" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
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
               <div class="col-xl-4 col-lg-6 col-md-6" data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                  <div class="tp-price-digi-item tp-bg-common-white tp-round-10 mb-30">
                    <div class="text-center">
                     <div class="tp-price-digi-head mb-20">
                        <h5 class="tp-ff-body d-inline-block mb-55 fs-14 ls-2 tp-round-17" style="background: <?php print wp_kses_post($item['bg_color']); ?>;"><?php print wp_kses_post($item['title']); ?></h5>
                        <div class="d-block">
                           <span class="fs-30 mt-meinus d-inline-block tp-text-common-black fw-700 tp-ff-heading"><?php print wp_kses_post($item['currency']); ?></span>
                           <span class="fs-48 d-inline-block tp-text-common-black fw-700 tp-ff-heading"><?php print wp_kses_post($item['price']); ?></span>
                           <span class="fs-18 d-inline-block tp-text-common-black fw-700"><?php print wp_kses_post($item['period']); ?></span>
                        </div>
                     </div>
                     <?php if (!empty($item['description'])) : ?>
                     <p class="fs-14 lh-22 mb-40"><?php print wp_kses_post($item['description']); ?></p>
                     <?php endif; ?>
                    </div>
                    <?php if (!empty($item['btn_text'])) : ?>
                     <div class="mb-40">
                        <a href="<?php print wp_kses_post($item['btn_link']); ?>" class="tp-btn-lg tp-btn-lg-border tp-btn-switch-animation tp-round-10 fs-16 tp-text-common-black fw-600 d-inline-block w-100 text-center">
                           <span class="d-flex align-items-center justify-content-center">
                              <span class="btn-text"><?php print wp_kses_post($item['btn_text']); ?></span>
                              <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                              <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                          </span> 
                        </a>
                     </div>
                     <?php endif; ?>
                     <div class="tp-price-digi-list">
                        <ul>
                        	<?php
										foreach ( $item['list_item'] as $list ) :
					   	 		?>
					   	 		<?php if ($list['switcher_sp_item'] === 'yes') { ?>
                           <li>
                              <span class="icon">
                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="#072032" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                 </svg>
                              </span>
                              <span><?php echo wp_kses_post($list['text_item']); ?></span>
                           </li>
                           <?php } else { ?>
                           <li class="disable">
                              <span class="icon">
                                 <svg width="11" height="9" viewBox="0 0 11 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.5451 1.27295L3.9201 7.04835L1.36328 4.42317" stroke="#072032" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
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
      	<?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
			</script>
		<?php }  ?>
	<?php
	}

}