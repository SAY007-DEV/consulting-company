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
class BdevsServiceITContent extends \Elementor\Widget_Base {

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
		return 'bdevs-service-it-content';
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
		return __( 'Service Content Single', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Blockquote widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-site-identity';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Blockquote widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'content-elementor' ];
	}

	public function get_keywords() {
		return [ 'service-it' ];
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
				'label' => esc_html__( 'Services', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1' => esc_html__( 'IT Solution', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Corporate', 'bdevs-elementor' ),
					'style_3' => esc_html__( 'Digital', 'bdevs-elementor' ),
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
                  'default' => 'Write your short description here.',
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
						'name'    => 'icon_image2',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
                  'name' => 'title2',
                  'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => 'Title',
                  'label_block' => true,
              ],
              [
                  'name' => 'description2',
                  'label' => esc_html__( 'Description', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'default' => 'Write your short description here.',
              ],
				],
				'default' => [],
             'title_field' => '{{{ title2 }}}',
			]
		);

		$this->add_control(
			'tabs3',
			[
				'label' => esc_html__( 'Items', 'bdevs-elementor' ),
				'condition' => [
                 'chose_style' => ['style_3']
             ],
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'    => 'icon_image3',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
                  'name' => 'color',
                  'label' => esc_html__( 'Background Image Color', 'bdevs-elementor' ),
                  'type' => Controls_Manager::COLOR,
                  'default' => '#c8f7fd',
              ],
					[
                  'name' => 'title3',
                  'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => 'Title',
                  'label_block' => true,
              ],
				],
				'default' => [],
             'title_field' => '{{{ title3 }}}',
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
		<div class="tp-service-cpr-assistance mb-25">
           <div class="row">
           	  <?php foreach ($settings['tabs'] as $item) : ?>
              <div class="col-xl-6 col-lg-12 col-md-6">
                 <div class="tp-service-cpr-assistance-item d-flex mb-25">
                 	<?php if (!empty($item['icon_image']['url'])): ?>
                    <span class="mr-20">
                       <img src="<?php echo wp_kses_post($item['icon_image']['url']); ?>" alt="">
                    </span>
                    <?php endif; ?>
                    <div>
                       <h5 class="tp-ff-grotesk fs-20 tp-text-common-black ls-m-2"><?php echo wp_kses_post($item['title']); ?></h5>
                       <p class="tp-ff-inter tp-text-grey-4"><?php echo wp_kses_post($item['description']); ?></p>
                    </div>
                 </div>
              </div>
              <?php endforeach; ?>
           </div>
        </div>
        <?php elseif( $chose_style == 'style_2' ): ?>
        <div class="tp-service-cpr-assistance mb-25">
           <div class="row">
           	  <?php foreach ($settings['tabs2'] as $item) : ?>
              <div class="col-xl-6 col-lg-12 col-md-6">
                 <div class="tp-service-cpr-assistance-item d-flex mb-25">
                 	  <?php if (!empty($item['icon_image2']['url'])): ?>
                    <span class="mr-20">
                       <img src="<?php echo wp_kses_post($item['icon_image2']['url']); ?>" alt="">
                    </span>
                    <?php endif; ?>
                    <div>
                       <h5 class="tp-ff-jakarta fs-20 tp-text-common-black-3"><?php echo wp_kses_post($item['title2']); ?></h5>
                       <p class="tp-ff-jakarta tp-text-grey-3"><?php echo wp_kses_post($item['description2']); ?></p>
                    </div>
                 </div>
              </div>
              <?php endforeach; ?>
           </div>
        </div>
     	  <?php elseif( $chose_style == 'style_3' ): ?>
     	  <div class="row">
     	  		<?php foreach ($settings['tabs3'] as $item) : ?>
            <div class="col-lg-4 col-md-4">
               <div class="d-flex align-items-center mb-20">
               	<?php if (!empty($item['icon_image3']['url'])): ?>
                 	<span class="tp-service-digi-feature-icon d-inline-block rounded-circle mr-15" style="background: <?php echo wp_kses_post($item['color']); ?>;">
                    <img src="<?php echo wp_kses_post($item['icon_image3']['url']); ?>" alt="">
                 	</span>
                 	<?php endif; ?>
                  <span class="fs-16 fw-600 ls-m-2 lh-20 tp-text-common-black"><?php echo wp_kses_post($item['title3']); ?></span>
               </div>
            </div>
            <?php endforeach; ?>
         </div>
        <?php endif; ?>
	<?php
	}

}