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
class BdevsOfferBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-offer-beauty';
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
		return __( 'Offer Beauty', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Offer widget icon.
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
	 * Retrieve the list of categories the Bdevs Offer widget belongs to.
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
		return [ 'offer' ];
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
				'label' => esc_html__( 'Offer', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
					[
						'name'    => 'bg_image',
						'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
                        'name' => 'subtitle',
                        'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Subtitle',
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
		<div class="tp-offer-area pb-105">
	         <div class="container container-1230">
	            <div class="row gx-24" data-anime='{"el": "childs", "translateY": [30, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	            	<?php $i=0;
                     	foreach ( $settings['tabs'] as $item ) : 
                     	$i++;
                	?>
                	<?php if($i%2==1){ ?>
	               <div class="col-lg-6">
	                  <div class="tp-offer-salon-item bg-position mb-30 tp-round-10" data-background="<?php print wp_kses_post($item['bg_image']['url']); ?>">
	                     <div class="tp-offer-salon-content p-relative">
	                     	<?php if (!empty($item['subtitle'])) : ?>
	                        <span class="tp-ff-roboto fs-18 mb-5 d-inline-block tp-text-common-white"><?php echo wp_kses_post($item['subtitle']); ?></span>
	                        <?php endif; ?>
	                        <?php if (!empty($item['title'])) : ?>
	                        <h3 class="tp-ff-yeseva mb-25 fw-400 fs-36 ls-m-2 tp-text-common-white"><?php echo wp_kses_post($item['title']); ?></h3>
	                        <?php endif; ?>
	                        <?php if (!empty($item['btn_text'])) : ?>
	                        <a href="<?php echo wp_kses_post($item['btn_link']); ?>" class="tp-btn-switch-text fs-16 hover-bg-white p-relative tp-round-6 d-inline-block hover-text-theme-3 tp-bg-theme-3 tp-text-common-white fw-500 tp-ff-roboto lh-26">
	                           <span class="tp-btn-salon-lg">
	                              <span class="btn-double-text" data-text="<?php echo wp_kses_post($item['btn_text']); ?>"><?php echo wp_kses_post($item['btn_text']); ?></span>
	                           </span>
	                        </a>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	           	   <?php }else{ ?>
	           	   <div class="col-lg-6">
	                  <div class="tp-offer-salon-item bg-position mb-30 tp-round-10" data-background="<?php print wp_kses_post($item['bg_image']['url']); ?>">
	                     <div class="tp-offer-salon-content p-relative">
	                     	<?php if (!empty($item['subtitle'])) : ?>
	                        <span class="tp-ff-roboto fs-18 mb-5 d-inline-block tp-text-common-white"><?php echo wp_kses_post($item['subtitle']); ?></span>
	                        <?php endif; ?>
	                        <?php if (!empty($item['title'])) : ?>
	                        <h3 class="tp-ff-yeseva mb-25 fw-400 fs-36 ls-m-2 tp-text-common-white"><?php echo wp_kses_post($item['title']); ?></h3>
	                        <?php endif; ?>
	                        <?php if (!empty($item['btn_text'])) : ?>
	                        <a href="<?php echo wp_kses_post($item['btn_link']); ?>" class="tp-btn-switch-text fs-16 hover-bg-theme-3 p-relative tp-round-6 d-inline-block hover-text-white tp-bg-common-white tp-text-theme-3 fw-500 tp-ff-roboto lh-26">
	                           <span class="tp-btn-salon-lg">
	                              <span class="btn-double-text" data-text="<?php echo wp_kses_post($item['btn_text']); ?>"><?php echo wp_kses_post($item['btn_text']); ?></span>
	                           </span>
	                        </a>
	                        <?php endif; ?>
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
				$("[data-background").each(function () {
					$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
				});
			</script>
		  	<?php }  ?>
	<?php
	}

}