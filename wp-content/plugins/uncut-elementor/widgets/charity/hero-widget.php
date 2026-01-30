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
class BdevsHeroCharity extends \Elementor\Widget_Base {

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
		return 'bdevs-hero-charity';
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
		return __( 'Hero Charity', 'bdevs-elementor' );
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
		return [ 'charity-elementor' ];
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
			'subtitle_image',
			[
				'label'   => esc_html__( 'Subtitle Icon Image', 'bdevs-elementor' ),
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
	        'title_1',
	        [
	            'label' => esc_html__( 'Title 1', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Title 1', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'text_underline',
	        [
	            'label' => esc_html__( 'Text Underline', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Underline', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'title_2',
	        [
	            'label' => esc_html__( 'Title 2', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Title 2', 'bdevs-elementor' ),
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
	        'text',
	        [
	            'label' => esc_html__( 'Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Text', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'text_link',
	        [
	            'label' => esc_html__( 'Text Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Text Link', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'link_text',
	        [
	            'label' => esc_html__( 'Link Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	        ]
	    );

	    $this->add_control(
	        'number',
	        [
	            'label' => esc_html__( 'Number', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( '50', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'bottom_text',
	        [
	            'label' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'label_block' => true,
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
		<div class="tp-hero-area bg-position p-relative" data-background="<?php echo esc_url($settings['bg_image']['url']); ?>">
			<?php if (!empty($settings['shape_image_1']['url'])): ?>
         	<img class="tp-hero-crt-shape p-absolute d-none d-md-block"  data-parallax='{"y": -100, "smoothness": 30}' src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
         	<?php endif; ?>
         	<?php if (!empty($settings['shape_image_2']['url'])): ?>
         	<img class="tp-hero-crt-shape-2 p-absolute"  data-parallax='{"y": 200, "smoothness": 30}' src="<?php echo esc_url($settings['shape_image_2']['url']); ?>" alt="">
         	<?php endif; ?>
         	<div class="container container-1230">
	            <div class="row gx-24 align-items-center">
	               <div class="col-lg-7">
	                  <div class="tp-hero-crt-content" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="tp-ff-open fw-600 fs-18 tp-text-theme-4 mb-25 d-inline-block">
	                     	<?php if (!empty($settings['subtitle_image']['url'])): ?>
	                        <img src="<?php echo esc_url($settings['subtitle_image']['url']); ?>" alt="">
	                        <?php endif; ?>
	                        <?php echo wp_kses_post($settings['subtitle']); ?>
	                     </span>
	                     <?php endif; ?>
	                     <h3 class="tp-ff-libre mb-50 fw-700 fs-70 fs-lg-60 fs-sm-50 ls-m-2 tp-text-common-black-2 lh-1"><?php echo wp_kses_post($settings['title_1']); ?> 
	                     	<?php if (!empty($settings['text_underline'])): ?>
	                     	<span class="title-underline">
	                        	<?php echo wp_kses_post($settings['text_underline']); ?>
		                        <svg class="d-none d-sm-block" width="250" height="26" viewBox="0 0 250 26" fill="none" xmlns="http://www.w3.org/2000/svg">
		                           <path fill-rule="evenodd" clip-rule="evenodd" d="M0.459262 25.994C82.2393 7.58611 164.636 5.58178 245.781 17.018C247.393 17.2457 249.788 15.2732 249.987 12.2303C250.189 9.13152 247.943 6.69806 246.327 6.44239C164.573 -6.54524 82.4934 0.442568 0.32982 24.3485C-0.192423 24.501 -0.0532076 26.1099 0.459262 25.994Z" fill="#FCB006" />
		                        </svg>
	                     	</span>
	                     	<?php endif; ?>
	                        <?php echo wp_kses_post($settings['title_2']); ?>
	                     </h3>
	                     <div>
	                     	<?php if (!empty($settings['btn_text'])): ?>
	                        <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text mr-30 mb-15 fs-16 hover-bg-yellow p-relative tp-round-4 d-inline-block tp-bg-theme-4 tp-text-common-white hover-text-black fw-600 tp-ff-open ls-m-1 lh-26">
	                           <span class="tp-btn-salon-lg">
	                              <span class="btn-double-text" data-text="<?php echo wp_kses_post($settings['btn_text']); ?>"><?php echo wp_kses_post($settings['btn_text']); ?></span>
	                           </span>
	                        </a>
	                        <?php endif; ?>
	                        <span class="tp-ff-open mb-15 d-inline-block fw-600 fs-16 ls-m-1 tp-text-grey-9"><?php echo wp_kses_post($settings['text']); ?> 
	                        	<?php if (!empty($settings['text_link'])): ?>
		                        <a href="<?php echo wp_kses_post($settings['link_text']); ?>" class="tp-text-common-black-2 hover-text-theme-4"><?php echo wp_kses_post($settings['text_link']); ?></a>
		                        <?php endif; ?>
		                    </span>
	                     </div>
	                  </div>
	               </div>
	               <div class="col-lg-5">
	                  <div class="tp-hero-crt-thumb p-relative" data-anime='{ "el": "childs", "translateX": [100, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['shape_image_3']['url'])): ?>
	                     <img class="rotate-infinite-2 " src="<?php echo esc_url($settings['shape_image_3']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['featured_image']['url'])): ?>
	                     <img src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="">
	                     <?php endif; ?>
	                     <div class="tp-hero-crt-text p-absolute text-center">
	                     	<?php if (!empty($settings['number'])): ?>
	                        <h3 class="tp-ff-libre fw-700 ls-m-2 tp-text-theme-4 lh-1"><?php echo wp_kses_post($settings['number']); ?></h3>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['bottom_text'])): ?>
	                        <span class="d-inline-block lh-30 tp-ff-open fw-600 fs-24 ls-m-2 tp-text-common-black-2"><?php echo wp_kses_post($settings['bottom_text']); ?></span>
	                        <?php endif; ?>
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