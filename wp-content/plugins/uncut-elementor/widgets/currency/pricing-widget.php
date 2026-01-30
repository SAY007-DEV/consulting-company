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
class BdevsPricingCurrency extends \Elementor\Widget_Base {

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
		return 'bdevs-pricing-currency';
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
		return __( 'Pricing Currency', 'bdevs-elementor' );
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
		return [ 'currency-elementor' ];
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

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Column Title', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                  [
                     'name' => 'tab_title',
                     'label' => esc_html__( 'Column Title', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'default' => 'Column Title',
                     'label_block' => true,
                  ],
                ],
                'default' => [],
                'title_field' => '{{{ tab_title }}}',
            ]
      	);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
		    'chose_style',
		    [
		        'label' => esc_html__( 'Select Type', 'bdevs-elementor' ),
		        'type' => \Elementor\Controls_Manager::SELECT,
		        'default' => '1',
		        'options' => [
		            '1' => esc_html__( 'Icon + Title + Subtitle', 'bdevs-elementor' ),
		            '2' => esc_html__( 'Info Text', 'bdevs-elementor' ),
		            '3' => esc_html__( 'Button', 'bdevs-elementor' ),
		        ],
		        'label_block' => true,
		    ]
		);

		$repeater->add_control(
			'icon_image',
			[
				'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
		            'chose_style' => '1',
		        ],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Title', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => '1',
		        ],
			]
		);

		$repeater->add_control(
			'subtitle',
			[
				'label'       => __( 'Subtitle', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Subtitle', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => '1',
		        ],
			]
		);

		$repeater->add_control(
			'info',
			[
				'label'       => __( 'Info Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => __( 'Info Text', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => '2',
		        ],
			]
		);

		$repeater->add_control(
			'btn_text',
			[
				'label'       => __( 'Button Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Button', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => '3',
		        ],
			]
		);

		$repeater->add_control(
			'btn_link',
			[
				'label'       => __( 'Button Link', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
				'label_block' => true,
				'condition' => [
		            'chose_style' => '3',
		        ],
			]
		);

		$repeater2 = new \Elementor\Repeater();

		$repeater2->add_control(
		    'list_item',
		    [
		        'label' => esc_html__( 'Table Row', 'textdomain' ),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => $repeater->get_controls(),
		        'title_field' => '{{chose_style}}',
		    ]
		);

		$this->add_control(
		    'tabs2',
		    [
		        'label' => esc_html__( 'Table Rows', 'textdomain' ),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => $repeater2->get_controls(),
		        'title_field' => esc_html__( 'Row', 'textdomain' ),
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
		<div id="crypto" class="tp-pricing-cpc-area tp-currency-bg pt-160">
            <div class="container container-1230">
               <div class="row gx-24">
               	  <?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
                  <div class="col-12">
                     <div class="tp-feature-cpc-content text-center mb-75" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     	<?php if (!empty($settings['subtitle'])) : ?>
                        <span class="tp-section-cpc-subtitle tp-round-4 mb-20 tp-ff-poppins fw-600 tp-text-common-greyish d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])) : ?>
                        <h2 class="tp-ff-poppins tp-text-common-white fs-50 fs-lg-45 fw-600 ls-m-2 mb-20"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                     </div>
                  </div>
                  <?php endif; ?>
                  <div class="col-lg-12">
                     <div class="tp-price-cpc-table table-responsive table-responsive-lg table-responsive-md table-responsive-sm">
                        <table class="table">
                        <thead data-anime='{ "el": "childs", "translateY": [15, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue":100, "easing": "easeOutQuad" }'>
                           <tr>
                     	  	<?php
		                     	 foreach ( $settings['tabs'] as $item ) : 
			                  ?>
                              <th scope="col" class="tp-ff-poppins fw-600 fs-22 ls-m-2 tp-text-rgba-3"><?php print wp_kses_post($item['tab_title']); ?></th>
                          	  <?php endforeach; ?>
                           </tr>
                        </thead>
                           <tbody data-anime='{ "el": "childs", "translateY": [15, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue":100, "easing": "easeOutQuad" }'>
                           	  <?php
		                     	 foreach ( $settings['tabs2'] as $item ) : 
			                  ?>
                              <tr>
                              	<?php
												foreach ( $item['list_item'] as $list ) :
							   	 		?>
                              	<?php if( wp_kses_post($list['chose_style']) == '1'): ?>
                                 <td>
                                    <div class="d-flex align-items-center lh-1">
                                       <?php if (!empty($list['icon_image']['url'])) : ?>
                                       <span class="icon mr-15">
                                          <img src="<?php print wp_kses_post($list['icon_image']['url']); ?>" alt="">
                                       </span>
                                       <?php endif; ?>
                                       <div>
                                          <h6 class="tp-ff-poppins fw-500 fs-18 ls-m-2 tp-text-common-white mb-5 lh-1"><?php echo wp_kses_post($list['title']); ?></h6>
                                          <span class="tp-text-grey-3 tp-ff-poppins fw-500 fs-14 ls-m-2 lh-1"><?php echo wp_kses_post($list['subtitle']); ?></span>
                                       </div>
                                    </div>
                                 </td>
                                 <?php elseif( wp_kses_post($list['chose_style']) == '2'): ?>
                                 <td class="tp-text-common-white fw-500 fs-18 ls-m-2 tp-ff-poppins"><?php echo wp_kses_post($list['info']); ?></td>
                                 <?php elseif( wp_kses_post($list['chose_style']) == '3'): ?>
                                 <td><a href="<?php echo wp_kses_post($list['btn_link']); ?>" class="tp-cpc-btn tp-text-common-white fw-500 fs-16 tp-round-4 d-inline-block ls-m-2 tp-ff-poppins"><?php echo wp_kses_post($list['btn_text']); ?></a></td>
                                 <?php endif; ?>
                                 <?php endforeach; ?>
                              </tr>
                          	  <?php endforeach; ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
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