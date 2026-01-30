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
class BdevsHeroBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-hero-beauty';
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
		return __( 'Hero Beauty', 'bdevs-elementor' );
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
		return [ 'beauty-elementor' ];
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
	        'featured_image',
	        [
	            'label' => esc_html__( 'Featured Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
	            'label_block' => true,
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
	        'btn_text',
	        [
	            'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'btn_image',
	        [
	            'label' => esc_html__( 'Button Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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

	    $this->end_controls_section();

	    $this->start_controls_section(
			'section_content_layout2',
			[
				'label' => esc_html__( 'Social Network', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'social_list',
			[
				'label' => esc_html__( 'Social Network', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'        => 'chose_style',
						'label'       => esc_html__( 'Select Style', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( 'Icon', 'bdevs-elementor' ),
								'2'  => esc_html__( 'Image', 'bdevs-elementor' ),
							],
							'default'   => '1',
						'label_block' => true,
					],
					[
						'name'        => 'social_link',
						'label'       => esc_html__( 'Social Link', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXTAREA,
						'placeholder' => 'https://your-link.com',
					],
					[
						'name'        => 'social_icon',
						'label'       => esc_html__( 'Icon', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'fa-facebook-f' , 'bdevs-elementor' ),
						'label_block' => true,
						'condition'   => [
							'chose_style' => '1',
						],
					],
					[
						'name'    => 'social_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
						'condition'   => [
							'chose_style' => '2',
						],
					],
				],
				'default' => [],
            	'title_field' => '{{{ social_icon }}}',
			]
		);

	    $this->end_controls_section();

	    $this->start_controls_section(
			'section_content_layout3',
			[
				'label' => esc_html__( 'Shape Images', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_3',
			[
				'label'   => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_4',
			[
				'label'   => esc_html__( 'Shape Image 4', 'bdevs-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
		<div class="tp-hero-salon-area bg-position scene fix p-relative" data-background="<?php echo esc_url($settings['bg_image']['url']); ?>">
			 <?php if (!empty($settings['shape_image_1']['url'])): ?>
	         <div class="tp-hero-salon-shape-2">
	            <img class="layer position-static" data-depth="0.2" src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
	         </div>
	         <?php endif; ?>
	         <div class="container container-1230">
	            <div class="row gx-24 align-items-end">
	               <div class="col-lg-6">
	                  <div class="tp-hero-salon-content tp-hero-salon-spacing p-relative">
	                  	 <?php if (!empty($settings['shape_image_2']['url'])): ?>
	                     <div class="tp-hero-salon-shape z-index-m-1">
	                        <img class="layer position-static" data-depth="0.3" src="<?php echo esc_url($settings['shape_image_2']['url']); ?>" alt="">
	                     </div>
	                     <?php endif; ?>
	                     <div data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     	<?php if (!empty($settings['subtitle'])): ?>
	                        <span class="tp-text-theme-3 fw-600 mb-10 d-inline-block"><?php echo wp_kses_post($settings['subtitle']); ?></span>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['title'])): ?>
	                        <h2 class="tp-ff-yeseva fw-400 mb-20 fs-90 fs-xs-60 ls-m-2 tp-text-common-white lh-1"><?php echo wp_kses_post($settings['title']); ?></h2>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['description'])): ?>
	                        <p class="tp-text-rgba-1 lh-26 tp-ff-roboto ls-0 mb-45"><?php echo wp_kses_post($settings['description']); ?></p>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['btn_text'])): ?>
	                        <div class="tp-hero-med-btn-wrap d-flex flex-wrap mb-170">
	                           <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text fs-16 bg-hover-black p-relative tp-round-10 d-inline-block hover-text-white tp-bg-theme-3 tp-text-common-white fw-500 tp-ff-roboto lh-26">
	                              <span class="tp-btn-salon-lg">
	                                 <span class="mr-5">
	                                    <img src="<?php echo esc_url($settings['btn_image']['url']); ?>">
	                                 </span>
	                                 <span class="btn-double-text" data-text="<?php echo wp_kses_post($settings['btn_text']); ?>"><?php echo wp_kses_post($settings['btn_text']); ?></span>
	                              </span>
	                           </a>
	                        </div>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['social_list'])) : ?>
			                
	                        <div class="tp-hero-salon-social d-flex align-items-center">
	                           <span class="tp-hero-salon-social-border"></span>
	                           <?php foreach ($settings['social_list'] as $item) : ?>
	                           <?php if( wp_kses_post($item['chose_style']) == '1'): ?> 
	                           <a href="<?php print wp_kses_post($item['social_link']); ?>"><i class="fa-brands <?php print wp_kses_post($item['social_icon']); ?>"></i></a>
	                           <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	                           <a href="<?php print wp_kses_post($item['social_link']); ?>">
	                              <span>
	                                 <img src="<?php echo wp_kses_post($item['social_image']['url']); ?>">
	                              </span>
	                           </a>
	                       	   <?php endif; ?>
	                       		<?php endforeach; ?>
	                        </div>
	                    	<?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	               <div class="col-lg-6">
	                  <div class="tp-hero-med-right tp-hero-salon-right text-end p-relative">
	                  	 <?php if (!empty($settings['featured_image']['url'])): ?>
	                     <div class="tp-hero-med-thumb">
	                        <img data-parallax='{"y": 300, "smoothness": 20}' src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="doctor">
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-hero-med-thumb-shape p-absolute d-none d-sm-block">
	                        <div class="p-relative d-inline-block layer"  data-depth="0.4">
	                           <?php if (!empty($settings['shape_image_3']['url'])): ?>
	                           <img class="rounded-circle tp-hero-salon-text-rotate p-absolute" src="<?php echo esc_url($settings['shape_image_3']['url']); ?>" alt="">
	                           <?php endif; ?>
	                           <?php if (!empty($settings['shape_image_4']['url'])): ?>
	                           <img class="rounded-circle rotate-infinite-2" src="<?php echo esc_url($settings['shape_image_4']['url']); ?>" alt="">
	                           <?php endif; ?>
	                       </div>
	                     </div>
	                  </div>
	               </div>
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