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
class BdevsWorkCharity extends \Elementor\Widget_Base {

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
		return 'bdevs-work-charity';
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
		return __( 'Work Charity', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Process widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-time-line';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Process widget belongs to.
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
		return [ 'work' ];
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
				'label' => esc_html__( 'Process', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'bg_image_1',
			[
				'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
            'tabs',
            [
                'label' => esc_html__( 'Process Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'number',
                        'label' => esc_html__( 'Number', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => '01',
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

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading2',
			[
				'label' => esc_html__( 'CTA', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'bg_image_2',
			[
				'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'featured_image',
			[
				'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'shape_image_3',
			[
				'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
           'count',
           [
               'label' => esc_html__( 'Count', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( '4k+', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      	);

      	$this->add_control(
           'text',
           [
               'label' => esc_html__( 'Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Total volunteer', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      	);

      	$this->add_control(
	        'transparent_text',
	        [
	            'label' => esc_html__( 'Transparent Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Transparent', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

      	$this->add_control(
			'icon_image',
			[
				'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
           'cta_title',
           [
               'label' => esc_html__( 'CTA Title', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'default' => esc_html__( 'CTA Title', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      	);

      	$this->add_control(
           'description',
           [
               'label' => esc_html__( 'Description', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'default' => esc_html__( 'Write your short description here.', 'bdevs-elementor' ),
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

		$this->add_control(
			'show_cta',
			[
				'label'   => esc_html__( 'Show CTA', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

	}

	public function render() {
		$settings  = $this->get_settings_for_display();
		extract($settings); ?>
		<div class="tp-work-area p-relative pt-75 z-index-1">
			<?php if (!empty($settings['shape_image_1']['url'])): ?>
         	<span class="tp-work-crt-border p-absolute d-none d-xl-block"></span>
         	<img class="tp-work-crt-bg-shape-2 d-none d-lg-block" data-parallax='{"y": 300, "smoothness": 30}' src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
         	<?php endif; ?>
         	<?php if (!empty($settings['title'])): ?>
         	<div class="container container-1230">
	            <div class="row">
	               <div class="col-12">
	                  <div class="tp-work-section-title mb-60" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="tp-ff-libre fs-40 ls-m-1 tp-text-common-black-2"><?php echo wp_kses_post($settings['title']); ?>
	                     	<?php if (!empty($settings['text_underline'])): ?>
	                        <span class="title-underline">
	                           <?php echo wp_kses_post($settings['text_underline']); ?>
	                           <svg width="145" height="15" viewBox="0 0 145 15" fill="none" xmlns="http://www.w3.org/2000/svg">
	                              <path fill-rule="evenodd" clip-rule="evenodd" d="M0.264924 14.9966C47.4457 4.3766 94.9821 3.22026 141.797 9.81808C142.726 9.94945 144.108 8.81146 144.223 7.05592C144.34 5.26818 143.044 3.86426 142.112 3.71676C94.9457 -3.7761 47.5923 0.255328 0.190245 14.0472C-0.111048 14.1352 -0.0307319 15.0634 0.264924 14.9966Z" fill="#FCB006" />
	                           </svg>
	                        </span>
	                        <?php endif; ?>
	                     </h2>
	                  </div>
	               </div>
	            </div>
	         </div>
	         <?php endif; ?>
	         <div class="bg-position tp-work-crt-content-bg p-relative" data-background="<?php echo esc_url($settings['bg_image_1']['url']); ?>">
	         	<?php if (!empty($settings['shape_image_2']['url'])): ?>
	            <img class="tp-work-crt-bg-shape" src="<?php echo esc_url($settings['shape_image_2']['url']); ?>" alt="">
	            <?php endif; ?>
	            <div class="container container-1230">
	               <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [0, 0], "translateX": [-30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
	               	  <?php  
		               	foreach ($settings['tabs'] as $item) :
		              ?>
	                  <div class="col-lg-4 col-md-6">
	                     <div class="tp-work-crt-item">
	                     	<?php if (!empty($item['number'])) : ?>
	                        <h3 class="tp-work-crt-count tp-ff-libre ls-m-2"><?php print wp_kses_post($item['number']); ?></h3>
	                        <?php endif; ?>
	                        <h5 class="tp-ff-libre fs-20 ls-m-2 tp-text-common-black-2 mb-15"><?php print wp_kses_post($item['title']); ?></h5>
	                        <p class="tp-ff-open tp-text-grey-4 ls-0 fs-16"><?php print wp_kses_post($item['description']); ?></p>
	                     </div>
	                  </div>
	              	  <?php endforeach; ?>
	               </div>
	            </div>
	         </div>
	         <?php if ( $settings['show_cta'] ) : ?>
	         <div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-12">
	                  <div class="tp-work-crt-banner-wrap tp-round-6 fix" data-background="<?php echo esc_url($settings['bg_image_2']['url']); ?>">
	                     <div class="row  align-items-center">
	                        <div class="col-lg-6">
	                           <div class="tp-work-crt-banner-thumb text-end pt-30 p-relative">
	                           	  <?php if (!empty($settings['featured_image']['url'])): ?>
	                              <img src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="">
	                              <?php endif; ?>
	                              <div class="tp-work-crt-valu p-absolute" data-parallax='{"y": -50, "smoothness": 20}'>
	                                 <div class="p-relative d-inline-block">
	                                 	<?php if (!empty($settings['shape_image_3']['url'])): ?>
	                                    <img src="<?php echo esc_url($settings['shape_image_3']['url']); ?>" alt="">
	                                    <?php endif; ?>
	                                    <?php if (!empty($settings['count']) || !empty($settings['text'])): ?>
	                                    <div class="crt-text-position p-absolute">
	                                       <?php if (!empty($settings['count'])): ?>
	                                       <h3 class="tp-text-common-black-4 tp-ff-libre fs-48 ls-m-2 mb-0 lh-1"><?php echo wp_kses_post($settings['count']); ?></h3>
	                                       <?php endif; ?>
	                                       <?php if (!empty($settings['text'])): ?>
	                                       <span class="tp-ff-open fs-14 tp-text-grey-4"><?php echo wp_kses_post($settings['text']); ?></span>
	                                       <?php endif; ?>
	                                    </div>
	                                    <?php endif; ?>
	                                 </div>
	                              </div>
	                           </div>
	                        </div>
	                        <div class="col-lg-6">
	                           <div class="tp-work-crt-banner-content mr-100 p-relative">
	                              <h3 class="tp-work-crt-transparent-text mb-0 ls-m-4 tp-ff-libre" data-parallax='{"x": -300, "smoothness": 20}'><?php echo wp_kses_post($settings['transparent_text']); ?></h3>
	                              <div data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                              	 <?php if (!empty($settings['icon_image']['url'])): ?>
	                                 <span class="tp-work-crt-icon tp-bg-common-yellow mb-25 rounded-circle text-center d-inline-block">
	                                    <img src="<?php echo esc_url($settings['icon_image']['url']); ?>" alt="">
	                                 </span>
	                                 <?php endif; ?>
	                                 <?php if (!empty($settings['cta_title'])): ?>
	                                 <h2 class="tp-ff-libre mb-20 fs-40 la-m-1 tp-text-common-white"><?php echo wp_kses_post($settings['cta_title']); ?></h2>
	                                 <?php endif; ?>
	                                 <?php if (!empty($settings['description'])): ?>
	                                 <p class="tp-text-common-white mb-40 fw-400 fs-16 tp-ff-open"><?php echo wp_kses_post($settings['description']); ?></p>
	                                 <?php endif; ?>
	                                 <?php if (!empty($settings['btn_text'])): ?>
	                                 <div class="tp-work-crt-btn">
	                                    <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text fs-16 hover-bg-white p-relative tp-round-4 d-inline-block hover-text-black tp-bg-common-yellow tp-text-common-black-2 fw-600 tp-ff-open ls-m-1 lh-26">
	                                       <span class="tp-btn-salon-lg">
	                                          <span class="btn-double-text" data-text="<?php echo wp_kses_post($settings['btn_text']); ?>"><?php echo wp_kses_post($settings['btn_text']); ?></span>
	                                       </span>
	                                    </a>
	                                 </div>
	                                 <?php endif; ?>
	                              </div>
	                           </div>
	                        </div>
	                     </div>
	                  </div>
	               </div>
	            </div>
         	</div>
         	<?php endif; ?>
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