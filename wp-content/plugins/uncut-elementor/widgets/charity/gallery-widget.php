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
class BdevsGalleryCharity extends \Elementor\Widget_Base {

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
		return 'bdevs-gallery-charity';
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
		return __( 'Gallery Charity', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Gallery widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-gallery-masonry';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Gallery widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'charity-elementor' ];
	}

	public function get_keywords() {
		return [ 'gallery' ];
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
				'label' => esc_html__( 'Gallery', 'Bdevs-elementor' ),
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
								'3'  => esc_html__( '2 Columns', 'bdevs-elementor' ),
							],
							'default'   => '2',
						'label_block' => true,
					],
					[
						'name'    => 'tab_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default' => [
			            'url' => \Elementor\Utils::get_placeholder_image_src(),
			        ],
					],
              [
                  'name' => 'text',
                  'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => 'Text',
                  'label_block' => true,
              ],
              [
                  'name' => 'icon',
                  'label' => esc_html__( 'Icon', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => 'fa-instagram',
                  'label_block' => true,
              ],
             ],
            ]
        );

		$this->end_controls_section();

		/** 
		*	Layout section 
		**/
		$this->start_controls_section(
			'section_content_layout',
			[
				'label' => esc_html__( 'Layout', 'Bdevs-elementor' ),
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Alignment', 'Bdevs-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'Bdevs-elementor' ),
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
		<div class="tp-gellary-area pb-115 pt-110">
         <div class="container container-1230">
            <div class="row gx-24"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            	<?php
                  foreach ( $settings['tabs'] as $item ) : 
             	?>
             	<?php if( wp_kses_post($item['chose_style']) == '1'): ?>
               <div class="col-lg-3 col-md-6 col-sm-6">
               <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
               <div class="col-lg-4 col-md-6 col-sm-6">
               <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <?php endif; ?>
                  <div class="atropos" data-atropos data-atropos-perspective="1150">
                     <div class="atropos-scale">
                        <div class="atropos-rotate">
                           <div class="atropos-inner" data-atropos-offset="3"> 
                              <div class="tp-gellary-crt-item p-relative tp-img-hover fix tp-round-6 mb-25">
                                    <a class="popup-image tp-ff-open hover-text-white tp-round-6 fw-700 fs-14 text-uppercase tp-text-common-white" href="<?php print wp_kses_post($item['tab_image']['url']); ?>">
                                       <img class="w-100 tp-round-6 tp-img-hover-inner" src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="instagram">
                                       <?php if (!empty($item['text'])) : ?>
                                       <div class="tp-instagram-icon p-absolute">
                                          <span><?php print wp_kses_post($item['text']); ?>
                                          <?php if (!empty($item['icon'])) : ?>
                                          <i class="fa-brands <?php print wp_kses_post($item['icon']); ?>"></i>
                                          <?php endif; ?>
                                       </span>
                                       </div>
                                       <?php endif; ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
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