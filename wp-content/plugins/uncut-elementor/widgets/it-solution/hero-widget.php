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
class BdevsHeroITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-hero-it-solution';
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
		return __( 'Hero IT Solution', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Hero widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-ehp-hero';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Hero widget belongs to.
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
		return [ 'hero' ];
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
	        'section_content',
	        [
	            'label' => esc_html__( 'Hero Content', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'bg_image',
	        [
	            'label' => esc_html__( 'Background Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
			'shape_image',
			[
				'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
	        'big_text',
	        [
	            'label' => esc_html__( 'Big Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Technology', 'bdevs-elementor' ),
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
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your short description here.', 'bdevs-elementor'),
	            'label_block' => true,
	         ]
      	);

	    $this->add_control(
	        'btn_text',
	        [
	            'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'btn_link',
	        [	
	            'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	        ]
	    );

	    $this->add_control(
	         'video',
	         [
	            'label'       => __( 'URL Video', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('https://www.youtube.com/watch?v=go7QYaQR494', 'bdevs-elementor'),
	         ]
      	);

      	$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Feature List', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                  [
                     'name'    => 'icon_image',
                     'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
                     'type'    => Controls_Manager::MEDIA,
                     'dynamic' => [ 'active' => true ],
                     'default'     => esc_html__( '' , 'bdevs-elementor' ),
                  ],
                  [
                     'name' => 'text',
                     'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'default' => 'Text',
                  ],
                ],
                'default' => [],
                'title_field' => '{{{ text }}}',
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
		<div class="tp-hero-it-area bg-position fix p-relative" data-background="<?php echo esc_url($settings['bg_image']['url']); ?>">
			 <?php if (!empty($settings['shape_image']['url'])): ?>
	         <img class="tp-hero-it-shape p-absolute" data-parallax='{"y": 100, "smoothness": 20}' src="<?php echo esc_url($settings['shape_image']['url']); ?>" alt="">
	     	 <?php endif; ?>
	     	 <?php if (!empty($settings['big_text'])): ?>
	         <span class="tp-hero-it-bigtext tp-ff-grotesk fw-700 p-absolute ls-m-4 m-0" data-parallax='{"x": -100, "smoothness": 20}'><?php echo wp_kses_post($settings['big_text']); ?></span>
	         <?php endif; ?>
	         <span class="tp-hero-it-border p-absolute"></span>
	         <div class="container container-1230">
	            <div class="row gx-24 align-items-center">
	               <div class="col-lg-6">
	                  <div class="tp-hero-med-content tp-hero-it-spacing" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="tp-ff-grotesk fw-700 mb-25 fs-90 fs-xl-70 fs-xs-50 ls-m-4 tp-text-common-white lh-1"><?php echo wp_kses_post($settings['title']); ?></h2>
	                     <?php if (!empty($settings['description'])): ?>
	                     <p class="tp-text-rgba-1 lh-26 tp-ff-inter fs-18 ls-0 mb-45"><?php echo wp_kses_post($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['btn_text'])): ?>
	                     <div class="tp-hero-med-btn-wrap d-flex flex-wrap mb-30">
	                        <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text d-none d-sm-block fs-16 tp-bg-theme-4 hover-bg-white p-relative tp-round-4 d-inline-block hover-text-black tp-text-common-white fw-500 tp-ff-grotesk ls-m-2 lh-26">
	                           <span class="tp-btn-it-lg">
	                              <span class="btn-double-text" data-text="<?php echo wp_kses_post($settings['btn_text']); ?>"><?php echo wp_kses_post($settings['btn_text']); ?></span>
	                           </span>
	                        </a>
	                     </div>
	                     <?php endif; ?>
	                     <div class="d-flex flex-wrap">
	                     	<?php
                                 $total = count($settings['tabs']);
                                 $i=0;
                                 foreach ( $settings['tabs'] as $item ) : 
                                 $i++;
                                 $mr_class = ($i === $total) ? '' : 'mr-45';
                            ?>
	                        <span class="tp-ff-inter <?php echo esc_attr($mr_class); ?> mb-10 fw-500 ls-m-2 tp-text-common-white d-flex align-items-center">
	                           <?php if (!empty($item['icon_image']['url'])): ?>
	                           <img class="mr-10" src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
	                           <?php endif; ?>
	                           <?php print wp_kses_post($item['text']); ?>
	                        </span>
	                        <?php endforeach; ?>
	                     </div>
	                  </div>
	               </div>
	               <?php if (!empty($settings['video'])): ?>
	               <div class="col-lg-6">
	                  <div class="tp-hero-it-video text-end p-relative">
	                     <a class="tp-hero-it-video-btn popup-video d-inline-block text-center"
	                        href="<?php echo wp_kses_post($settings['video']); ?>">
	                        <span class="tp-text-common-white"><i class="fa-sharp fa-solid fa-play"></i></span>
	                     </a>
	                  </div>
	               </div>
	               <?php endif; ?>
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