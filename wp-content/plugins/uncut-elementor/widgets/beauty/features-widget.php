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
class BdevsFeaturesBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-features-beauty';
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
		return __( 'Features Beauty', 'bdevs-elementor' );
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
		return [ 'beauty-elementor' ];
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
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
                    'chose_style' => ['style_1']
                ],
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

        $this->add_control(
            'tabs2',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'condition' => [
                    'chose_style' => ['style_2']
                ],
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'        => 'chose_style_2',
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
						'name'    => 'shape_image_2',
						'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
						'name'    => 'icon_image_2',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                    [
                        'name' => 'title_2',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => 'Title',
                        'label_block' => true,
                    ],
					[
                        'name' => 'link_2',
                        'label' => esc_html__( 'Link', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'placeholder' => 'https://your-link.com',
                    ],
                ],
                'default' => [],
                'title_field' => '{{{ title_2 }}}',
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-feature-salon-area tp-bg-common-cherubic pt-120 pb-135">
	         <div class="container container-1230">
	            <div class="row gx-0 tp-feature-salon-border" data-anime='{ "el": "childs", "rotateZ": [5, 0], "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	            	<?php
                     	foreach ( $settings['tabs'] as $item ) : 
                	?>
                	<?php if( wp_kses_post($item['chose_style']) == '1'): ?>
	               <div class="col-lg-3 col-md-6">
	                  <div class="text-center pl-25 pr-25 mb-35 pt-10">
	                  	 <?php if (!empty($item['icon_image']['url'])) : ?>
	                     <span class="mb-25 d-inline-block">
	                        <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['title'])) : ?>
	                     <h3 class="tp-ff-yeseva fw-400 fs-24 ls-m-1 tp-text-common-sky mb-10"><a class="underline-salon" href="<?php print wp_kses_post($item['link']); ?>"><?php print wp_kses_post($item['title']); ?></a></h3>
	                     <?php endif; ?>
	                     <?php if (!empty($item['description'])) : ?>
	                     <p class="tp-ff-roboto fs-18 tp-text-grey-11"><?php print wp_kses_post($item['description']); ?></p>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	               <div class="col-lg-4 col-md-6">
	                  <div class="text-center pl-25 pr-25 mb-35 pt-10">
	                  	 <?php if (!empty($item['icon_image']['url'])) : ?>
	                     <span class="mb-25 d-inline-block">
	                        <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['title'])) : ?>
	                     <h3 class="tp-ff-yeseva fw-400 fs-24 ls-m-1 tp-text-common-sky mb-10"><a class="underline-salon" href="<?php print wp_kses_post($item['link']); ?>"><?php print wp_kses_post($item['title']); ?></a></h3>
	                     <?php endif; ?>
	                     <?php if (!empty($item['description'])) : ?>
	                     <p class="tp-ff-roboto fs-18 tp-text-grey-11"><?php print wp_kses_post($item['description']); ?></p>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
	               <div class="col-lg-6 col-md-6">
	                  <div class="text-center pl-25 pr-25 mb-35 pt-10">
	                  	 <?php if (!empty($item['icon_image']['url'])) : ?>
	                     <span class="mb-25 d-inline-block">
	                        <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <?php if (!empty($item['title'])) : ?>
	                     <h3 class="tp-ff-yeseva fw-400 fs-24 ls-m-1 tp-text-common-sky mb-10"><a class="underline-salon" href="<?php print wp_kses_post($item['link']); ?>"><?php print wp_kses_post($item['title']); ?></a></h3>
	                     <?php endif; ?>
	                     <?php if (!empty($item['description'])) : ?>
	                     <p class="tp-ff-roboto fs-18 tp-text-grey-11"><?php print wp_kses_post($item['description']); ?></p>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php endif; ?>
	           		<?php endforeach; ?>
	            </div>
	         </div>
	      </div>
	      <?php elseif( $chose_style == 'style_2' ): ?>
	      <div class="tp-feature-area pt-140 pb-110">
	         <div class="container container-1230">
	            <div class="row gx-24" data-anime='{ "el": "childs", "willchange": "transform", "translateY": [30, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateY": [-30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
	            	<?php
                     	foreach ( $settings['tabs2'] as $item ) : 
                	?>
                	<?php if( wp_kses_post($item['chose_style_2']) == '1'): ?>
	               <div class="col-lg-3 col-md-6">
	                  <div class="tp-feature-salon-2-item tp-bg-common-cherubic tp-round-10 mb-30 p-relative">
	                  	 <?php if (!empty($item['shape_image_2']['url'])) : ?>
	                     <img class="tp-feature-salon-2-shape p-absolute" src="<?php print wp_kses_post($item['shape_image_2']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($item['icon_image_2']['url'])) : ?>
	                     <span class="icon mb-30 pb-35 d-block">
	                        <img src="<?php print wp_kses_post($item['icon_image_2']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <h3 class="tp-ff-yeseva z-index-1 p-relative fw-400 fs-20 tp-text-common-sky"><a href="<?php print wp_kses_post($item['link_2']); ?>" class="underline-salon"><?php print wp_kses_post($item['title_2']); ?></a></h3>
	                  </div>
	               </div>
	               <?php elseif( wp_kses_post($item['chose_style_2']) == '2'): ?>
	               	<div class="col-lg-4 col-md-6">
	                  <div class="tp-feature-salon-2-item tp-bg-common-cherubic tp-round-10 mb-30 p-relative">
	                  	 <?php if (!empty($item['shape_image_2']['url'])) : ?>
	                     <img class="tp-feature-salon-2-shape p-absolute" src="<?php print wp_kses_post($item['shape_image_2']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($item['icon_image_2']['url'])) : ?>
	                     <span class="icon mb-30 pb-35 d-block">
	                        <img src="<?php print wp_kses_post($item['icon_image_2']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <h3 class="tp-ff-yeseva z-index-1 p-relative fw-400 fs-20 tp-text-common-sky"><a href="<?php print wp_kses_post($item['link_2']); ?>" class="underline-salon"><?php print wp_kses_post($item['title_2']); ?></a></h3>
	                  </div>
	               </div>
	               	<?php elseif( wp_kses_post($item['chose_style_2']) == '3'): ?>
	               	<div class="col-lg-6 col-md-6">
	                  <div class="tp-feature-salon-2-item tp-bg-common-cherubic tp-round-10 mb-30 p-relative">
	                  	 <?php if (!empty($item['shape_image_2']['url'])) : ?>
	                     <img class="tp-feature-salon-2-shape p-absolute" src="<?php print wp_kses_post($item['shape_image_2']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($item['icon_image_2']['url'])) : ?>
	                     <span class="icon mb-30 pb-35 d-block">
	                        <img src="<?php print wp_kses_post($item['icon_image_2']['url']); ?>" alt="">
	                     </span>
	                     <?php endif; ?>
	                     <h3 class="tp-ff-yeseva z-index-1 p-relative fw-400 fs-20 tp-text-common-sky"><a href="<?php print wp_kses_post($item['link_2']); ?>" class="underline-salon"><?php print wp_kses_post($item['title_2']); ?></a></h3>
	                  </div>
	               </div>
	               	<?php endif; ?>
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