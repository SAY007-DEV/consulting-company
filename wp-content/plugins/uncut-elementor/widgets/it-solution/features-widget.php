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
class BdevsFeaturesITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-features-it-solution';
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
		return __( 'Features IT Solution', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Features widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-favorite';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Features widget belongs to.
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
		return [ 'features' ];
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
				'label' => esc_html__( 'Features', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'big_text',
			[
				'label'       => __( 'Big Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Big Text', 'bdevs-elementor'),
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

		$repeater2 = new \Elementor\Repeater();

		$repeater2->add_control(
			'text',
			[
				'label'       => __( 'Slide Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Text', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'list_item',
			[
				'label' 		=> esc_html__( 'Slide Text', 'bdevs-elementor' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater2->get_controls(),
				'default' 		=> [
					[
						
					],
				],
				'title_field' 	=> '{{{ text }}}',
			]
		);

		$this->add_control(
			'tabs',
			[
				'label' 		=> esc_html__( 'Feature List', 'bdevs-elementor' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						
					],
				],
				'title_field' 	=> esc_html__( 'Item', 'bdevs-elementor' ),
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
		<div class="tp-brand-area pb-120">
            <div class="container container-1230">
               <div class="row">
                  <div class="tp-brand-it-2-content text-center p-relative z-index-1 mb-70">
                  	<?php if (!empty($settings['title'])): ?>
                     <h2 class="tp-ff-grotesk fs-50 fs-lg-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-black"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['big_text'])): ?>
                     <h3 class="tp-brand-it-2-big-text p-absolute tp-ff-grotesk ls-m-4 tp-text-common-white"><?php print wp_kses_post($settings['big_text']); ?></h3>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="tp-brand-it-2-grid">
               	  <?php $i=0;
                 	foreach ( $settings['tabs'] as $item ) : 
                 	$i++;
             	  ?>
             	  <?php if($i% 2 == 1){ ?>
                  <div class="item mt-60" data-parallax='{"y": -70, "smoothness": 20}'>
                  <?php }else{ ?>
                  <div class="item" data-parallax='{"y": 70, "smoothness": 20}'>
                  <?php } ?>
                     <div class="tp-brand-it-2-item mb-20 text-center hover-bg-theme-4 tp-transition rounded-circle p-relative fix">
                     	<?php if (!empty($item['icon_image']['url'])): ?>
                        <span class="tp-brand-it-2-icon tp-transition tp-text-theme-4">
                           <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($item['list_item'])): ?>
                        <div class="tp-brand-it-2-slider d-flex align-items-cebter">
                           <div class="d-flex animate-right align-items-start">
                           	  <?php
								foreach ( $item['list_item'] as $list ) :
					   	 	  ?>
                              <span class="tp-ff-inter fw-500 fs-18 tp-text-common-white lh-1 d-inline-block mr-10"><?php echo wp_kses_post($list['text']); ?></span>
                          	  <?php endforeach; ?>
                           </div>
                           <div class="d-flex animate-right align-items-start">
                           	  <?php
								foreach ( $item['list_item'] as $list ) :
					   	 	  ?>
                              <span class="tp-ff-inter fw-500 fs-18 tp-text-common-white lh-1 d-inline-block mr-10"><?php echo wp_kses_post($list['text']); ?></span>
                          	  <?php endforeach; ?>
                           </div>
                        </div>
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
			</script>
		  	<?php }  ?>
	<?php
	}

}