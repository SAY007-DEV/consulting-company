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
class BdevsFeaturesDigital extends \Elementor\Widget_Base {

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
		return 'bdevs-features-digital';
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
		return __( 'Features Digital', 'bdevs-elementor' );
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
		return [ 'digital-elementor' ];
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
	        'subtitle',
	        [
	            'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	   );

	   $this->add_control(
	        'title',
	        [
	            'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Title', 'bdevs-elementor' ),
	        ]
	   );

	   $this->add_control(
        	'description',
        	[
            'label' => esc_html__( 'Description', 'bdevs-elementor' ),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => esc_html__( 'Write your short description here.', 'bdevs-elementor' ),
        	]
      );

      $this->add_control(
         'bottom_image',
         [
            'label'   => esc_html__( 'Bottom Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

      $this->add_control(
         'bottom_text',
         [
            'label'       => __( 'Bottom Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Bottom Text', 'bdevs-elementor'),
            'label_block' => true,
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
							],
							'default'   => '1',
						'label_block' => true,
					],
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
                  'name' => 'description',
                  'label' => esc_html__( 'Description', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'default' => 'Write your description here.',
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
		<div class="tp-success-area pb-135">
         <div class="container">
            <div class="row align-items-end">
               <div class="col-lg-7">
                  <div class="tp-success-digi-title-wrap mb-50" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])): ?>
                     <span class="tp-digi-section-subtitle mb-20 fw-600 tp-text-common-black"><?php echo wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])): ?>
                     <h2 class="lh-1 fs-60 fs-lg-45 fs-xl-55"><?php echo wp_kses_post($settings['title']); ?> </h2>
                     <?php endif; ?>
                  </div>
               </div>
               <?php if (!empty($settings['description'])): ?>
               <div class="col-lg-5">
                  <div class="tp-success-digi-title-para mb-50" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <p class="lh-26 ls-1 ml-50"><?php echo wp_kses_post($settings['description']); ?> </p>
                  </div>
               </div>
               <?php endif; ?>
            </div>
            <div class="row" data-anime='{ "el": "childs", "translateX": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
            	<?php foreach ( $settings['tabs'] as $index => $item ) : ?>
            	<?php
		            $row_classes = 'tp-success-digi-item text-center mb-30';
		            if ( $index == 0 ) {
		                $row_classes .= ' mr-40';
		            } elseif ( $index == 1 ) {
		                $row_classes .= ' mr-20';
		            } elseif ( $index == 2 ) {
		                $row_classes .= ' ml-20';
		            } elseif ( $index == 3 ) {
		                $row_classes .= ' ml-40';
		            }
		        	?>
		        	<?php
		            $row_classes2 = 'tp-success-digi-item text-center mb-30';
		            if ( $index == 0 ) {
		                $row_classes .= ' mr-40';
		            } elseif ( $index == 1 ) {
		                $row_classes .= ' mr-20';
		            } elseif ( $index == 2 ) {
		                $row_classes .= ' ml-20';
		            }
		        	?>
		        	<?php if( wp_kses_post($item['chose_style']) == '1'): ?>
               <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                  <div class="<?php echo esc_attr( $row_classes ); ?>">
                  	<?php if (!empty($item['icon_image']['url'])): ?>
                     <span class="tp-success-digi-icon mb-25">
                        <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                     </span>
                     <?php endif; ?>
                     <h3 class="tp-ff-body fw-800 fs-26"><?php print wp_kses_post($item['title']); ?></h3>
                     <p class="fs-14 lh-22"><?php print wp_kses_post($item['description']); ?></p>
                  </div>
               </div>
               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
               <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                  <div class="<?php echo esc_attr( $row_classes2 ); ?>">
                  	<?php if (!empty($item['icon_image']['url'])): ?>
                     <span class="tp-success-digi-icon mb-25">
                        <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                     </span>
                     <?php endif; ?>
                     <h3 class="tp-ff-body fw-800 fs-26"><?php print wp_kses_post($item['title']); ?></h3>
                     <p class="fs-14 lh-22"><?php print wp_kses_post($item['description']); ?></p>
                  </div>
               </div>
               <?php endif; ?>
               <?php endforeach; ?>
               <?php if (!empty($settings['bottom_text'])): ?>
               <div class="col-lg-12">
                  <div class="tp-success-bottom-text mt-40">
                     <p class="fw-500 fs-18 d-flex align-items-center justify-content-center">
                     	<?php if (!empty($settings['bottom_image']['url'])): ?>
                        <span class="mr-10 d-inline-block">
                           <img src="<?php echo wp_kses_post($settings['bottom_image']['url']); ?>" alt="">	
                        </span>
                        <?php endif; ?>
                        <?php echo wp_kses_post($settings['bottom_text']); ?>
                     </p>
                  </div>
               </div>
               <?php endif; ?>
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