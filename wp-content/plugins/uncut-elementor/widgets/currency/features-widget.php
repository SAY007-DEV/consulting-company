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
class BdevsFeaturesCurrency extends \Elementor\Widget_Base {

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
		return 'bdevs-features-currency';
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
		return __( 'Features Currency', 'bdevs-elementor' );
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
		return [ 'currency-elementor' ];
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
	        ]
	    );

	    $this->add_control(
	        'big_text',
	        [
	            'label' => esc_html__( 'Big Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'CRYPTOCURRENCY', 'bdevs-elementor' ),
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
                        'name' => 'link_title',
                        'label' => esc_html__( 'Link', 'bdevs-elementor' ),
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
		<div id="feature" class="tp-feature-cpc-area tp-currency-bg p-relative">
			<?php if (!empty($settings['featured_image']['url'])): ?>
            <div class="tp-feature-cpc-shape-2 d-none d-lg-block"></div>
            <span class="tp-feature-cpc-border d-none d-lg-block"></span>
            <img class="tp-feature-cpc-coin p-absolute d-none d-lg-block" data-parallax='{"y": -100, "smoothness": 30}' src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="">
            <?php endif; ?>
            <div class="container container-1230">
               <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
               	  <?php if (!empty($settings['subtitle']) || !empty($settings['title'])): ?>
                  <div class="col-lg-12">
                     <div class="tp-feature-cpc-content text-center mb-50">
                     	<?php if (!empty($settings['subtitle'])): ?>
                        <span class="tp-section-cpc-subtitle tp-round-4 mb-20 tp-ff-poppins fw-600 tp-text-common-greyish d-inline-block"><?php echo wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])): ?>
                        <h2 class="tp-ff-poppins tp-text-common-white fs-50 fs-lg-45 fw-600 ls-m-2 mb-20"><?php echo wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                     </div>
                  </div>
                  <?php endif; ?>
                  <?php  
	               		foreach ($settings['tabs'] as $item) :
	               ?>
	               <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
                  <div class="col-lg-3 col-md-6">
                     <div class="tp-feature-cpc-item tp-round-4 mb-30 p-relative z-index-1 tp-currency-bg">
                        <div class="tp-feature-cpc-shape p-absolute tp-transition z-index-m-1">
                           <svg width="384" height="326" viewBox="0 0 384 326" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <g filter="url(#filter0_f_1655_613)">
                              <circle cx="319.5" cy="5.5" r="154.5" fill="#AE72F6" fill-opacity="0.25" />
                              </g>
                              <defs>
                              <filter id="filter0_f_1655_613" x="-135" y="-449" width="909" height="909" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                 <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                 <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                                 <feGaussianBlur stdDeviation="150" result="effect1_foregroundBlur_1655_613" />
                              </filter>
                              </defs>
                           </svg>
                        </div>
                        <?php if (!empty($item['icon_image']['url'])) : ?>
                        <span class="d-inline-block mb-40">
                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                        <h3 class="text-white fw-500 fs-24 ls-m-2 lh-30 tp-ff-poppins mb-10"><a href="<?php print wp_kses_post($item['link_title']); ?>" class="underline-white"><?php print wp_kses_post($item['title']); ?></a></h3>
                        <?php if (!empty($item['description'])) : ?>
                        <p class="tp-ff-roboto lh-24 tp-text-rgba-3"><?php print wp_kses_post($item['description']); ?></p>
                        <?php endif; ?>
                     </div>
                  </div>
                  <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                  <div class="col-lg-4 col-md-6">
                     <div class="tp-feature-cpc-item tp-round-4 mb-30 p-relative z-index-1 tp-currency-bg">
                        <div class="tp-feature-cpc-shape p-absolute tp-transition z-index-m-1">
                           <svg width="384" height="326" viewBox="0 0 384 326" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <g filter="url(#filter0_f_1655_613)">
                              <circle cx="319.5" cy="5.5" r="154.5" fill="#AE72F6" fill-opacity="0.25" />
                              </g>
                              <defs>
                              <filter id="filter0_f_1655_613" x="-135" y="-449" width="909" height="909" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                 <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                 <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                                 <feGaussianBlur stdDeviation="150" result="effect1_foregroundBlur_1655_613" />
                              </filter>
                              </defs>
                           </svg>
                        </div>
                        <?php if (!empty($item['icon_image']['url'])) : ?>
                        <span class="d-inline-block mb-40">
                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                        <h3 class="text-white fw-500 fs-24 ls-m-2 lh-30 tp-ff-poppins mb-10"><a href="<?php print wp_kses_post($item['link_title']); ?>" class="underline-white"><?php print wp_kses_post($item['title']); ?></a></h3>
                        <?php if (!empty($item['description'])) : ?>
                        <p class="tp-ff-roboto lh-24 tp-text-rgba-3"><?php print wp_kses_post($item['description']); ?></p>
                        <?php endif; ?>
                     </div>
                  </div>
                  <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
                  <div class="col-lg-6 col-md-6">
                     <div class="tp-feature-cpc-item tp-round-4 mb-30 p-relative z-index-1 tp-currency-bg">
                        <div class="tp-feature-cpc-shape p-absolute tp-transition z-index-m-1">
                           <svg width="384" height="326" viewBox="0 0 384 326" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <g filter="url(#filter0_f_1655_613)">
                              <circle cx="319.5" cy="5.5" r="154.5" fill="#AE72F6" fill-opacity="0.25" />
                              </g>
                              <defs>
                              <filter id="filter0_f_1655_613" x="-135" y="-449" width="909" height="909" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                 <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                 <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape" />
                                 <feGaussianBlur stdDeviation="150" result="effect1_foregroundBlur_1655_613" />
                              </filter>
                              </defs>
                           </svg>
                        </div>
                        <?php if (!empty($item['icon_image']['url'])) : ?>
                        <span class="d-inline-block mb-40">
                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                        <h3 class="text-white fw-500 fs-24 ls-m-2 lh-30 tp-ff-poppins mb-10"><a href="<?php print wp_kses_post($item['link_title']); ?>" class="underline-white"><?php print wp_kses_post($item['title']); ?></a></h3>
                        <?php if (!empty($item['description'])) : ?>
                        <p class="tp-ff-roboto lh-24 tp-text-rgba-3"><?php print wp_kses_post($item['description']); ?></p>
                        <?php endif; ?>
                     </div>
                  </div>
                  <?php endif; ?>
              	  <?php endforeach; ?>
               </div>
            </div>
            <?php if (!empty($settings['big_text'])): ?>
            <h2 class="tp-feature-cpc-big-text ls-m-2 tp-ff-poppins fw-800 mb-0 text-center pt-20"><?php echo wp_kses_post($settings['big_text']); ?></h2>
            <?php endif; ?>
         </div>
         <!-- tp-feature-cpc-area-end -->
      	<?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
		</script>
	  	<?php }  ?>
	<?php
	}

}