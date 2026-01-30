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
class BdevsWhyChooseLawyer extends \Elementor\Widget_Base {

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
		return 'bdevs-whychoose-lawyer';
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
		return __( 'Why Choose Lawyer', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs About widget icon.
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
	 * Retrieve the list of categories the Bdevs About widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'lawyer-elementor' ];
	}

	public function get_keywords() {
		return [ 'whychoose' ];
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
				'label' => esc_html__( 'Why Choose', 'bdevs-elementor' ),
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
			'ex_image',
			[
				'label'   => esc_html__( 'Exp Icon Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'number',
			[
				'label'       => __( 'Number', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('12', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'ex_text',
			[
				'label'       => __( 'Exp Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Years of<br> experience', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'video_image',
			[
				'label'   => esc_html__( 'Video Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'video',
			[
				'label'       => __( 'URL Video', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('https://www.youtube.com/watch?v=go7QYaQR494', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'video_text',
			[
				'label'       => __( 'Video Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Watch our<br> video', 'bdevs-elementor'),
				'label_block' => true,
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
         'icon_image',
         [
            'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

       $this->add_control(
           'phone',
           [
               'label' => esc_html__( 'Phone Number', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => '999 2365 4656',
               'label_block' => true,
           ]
       );

       $this->add_control(
           'link_phone',
           [
               'label' => esc_html__( 'Link Phone', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'tel:999 2365 4656', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      ); 

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading2',
			[
				'label' => esc_html__( 'Skill List', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'skill_title',
                        'label' => esc_html__( 'Skill Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Skill Title',
                    ],
                    [
		                'name'  => 'skill_percent',
		                'label' => __( 'Skill Percent', 'bdevs-elementor' ),
		                'type'  => \Elementor\Controls_Manager::NUMBER,
		                'default' => 80,
		            ],
                ],
                'default' => [],
                'title_field' => '{{{ skill_title }}}',
            ]
        );

        $this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading3',
			[
				'label' => esc_html__( 'Bottom', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
	         'bottom_image',
	         [
	            'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	         ]
      	);

       	$this->add_control(
           'bottom_text',
           [
               'label' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'default' => 'Bottom Text',
           ]
       	);

        $this->add_control(
            'tabs2',
            [
                'label' => esc_html__( 'Brand', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                	[
						'name'    => 'brand_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
                ],
                'default' => [],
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
		<div class="tp-expert-area pt-135 pb-125">
	        <div class="container container-1230">
	            <div class="row gx-24 mb-70">
	               <div class="col-xxl-5 col-xl-6 col-lg-6">
	                  <div class="tp-expert-lwr-content mb-20">
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="fw-600 tp-text-common-apricot mb-20 lh-1"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-dmserif tp-text-theme-2 fs-50 fs-lg-45 fw-400 ls-m-1 mb-20"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['description'])): ?>
	                     <p class="tp-text-grey-7 ls-0 mb-40"><?php print wp_kses_post($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['tabs'])): ?>
	                     <div class="tp-about-3-progress-wrapper tp-expert-lwr-progress-wrapper fix mb-40">
	                     	<?php 
							    $total = count($settings['tabs']);
							    $i = 0;
							    foreach ( $settings['tabs'] as $item ) : 
							        $i++;
							        $mb_class = ($i === $total) ? '' : 'mb-30';
							?>
	                        <div class="tp-about-single-progress <?php echo esc_attr($mb_class); ?>">
	                           <h5 class="tp-about-progress-title fw-500 fs-16 tp-text-theme-2 ls-m-2 tp-ff-body mb-5"><?php print wp_kses_post($item['skill_title']); ?></h5>
	                           <div class="tp-about-progress">
	                              <div class="progress-bar" role="progressbar" aria-valuenow="<?php print wp_kses_post($item['skill_percent']); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Value for results">
	                                 <span class="tp-text-common-black fw-500 fs-14 ls-m-4 tp-bg-common-white"><?php print wp_kses_post($item['skill_percent']); ?>%</span>
	                              </div>
	                           </div>
	                        </div>
	                        <?php endforeach; ?>
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-hero-lwr-btn">
	                     	<?php if (!empty($settings['btn_text'])): ?>
	                        <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-lwr-xl mr-25 mb-10 d-inline-block lh-0 tp-round-6 fs-16 tp-bg-theme-2 ls-0 tp-btn-switch-animation tp-text-common-white hover-text-white fw-500">
	                           <span class="d-flex align-items-center justify-content-center">
	                              <span class="btn-text"> <?php print wp_kses_post($settings['btn_text']); ?></span>
	                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                           </span> 
	                        </a>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['phone'])): ?>
	                        <a href="<?php print wp_kses_post($settings['link_phone']); ?>" class="fw-500 d-inline-block mb-10 fs-16 tp-text-theme-2 ls-0">
	                           <?php if (!empty($settings['icon_image']['url'])): ?>
	                           <span class="mr-5">
	                              <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
	                           </span>
	                           <?php endif; ?>
	                           <?php print wp_kses_post($settings['phone']); ?>
	                        </a>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	               <div class="col-xxl-7 col-xl-6 col-lg-6">
	                  <div class="tp-expert-video-thumb tp-round-10 p-relative ml-200 mb-30">
	                  	 <?php if (!empty($settings['featured_image']['url'])): ?>
	                     <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="thumb">
	                     <?php endif; ?>
	                     <?php if (!empty($settings['video_image']['url']) || !empty($settings['video']) || !empty($settings['video_text'])): ?>
	                     <div class="tp-expert-video tp-round-10 tp-bg-common-white text-center lh-125-per" data-parallax='{"y": 100, "smoothness": 20}'>
	                        <div class="p-relative d-inline-block mb-20">
	                           <?php if (!empty($settings['video_image']['url'])): ?>
	                           <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['video_image']['url']); ?>" alt="thumb">
	                           <?php endif; ?>
	                           <a class="tp-btn-video tp-expert-play-video popup-video d-inline-block text-center mr-15"
	                              href="<?php print wp_kses_post($settings['video']); ?>">
	                              <span class="tp-text-theme-2 fs-12"><i class="fa-sharp fa-solid fa-play"></i></span>
	                           </a>
	                        </div>
	                        <?php if (!empty($settings['video_text'])): ?>
	                        <h3 class="tp-text-theme-2 tp-ff-dmserif fs-16 pb-15 fw-400"><?php print wp_kses_post($settings['video_text']); ?></h3>
	                        <?php endif; ?>
	                     </div>
	                     <?php endif; ?>
	                     <div class="tp-expert-expreance p-absolute d-flex align-items-center justify-content-center align-items-end">
	                     	<?php if (!empty($settings['ex_image']['url'])): ?>
	                        <span class="d-inline-block tp-bg-common-apricot tp-round-100 mr-10">
	                           <img src="<?php echo wp_kses_post($settings['ex_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['number'])): ?>
	                        <h3 class="fs-80 text-white tp-ff-body mr-10"><?php print wp_kses_post($settings['number']); ?></h3>
	                        <?php endif; ?>
	                        <?php if (!empty($settings['ex_text'])): ?>
	                        <p class="fw-500 text-white lh-17"><?php print wp_kses_post($settings['ex_text']); ?></p>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	            </div>
	            
	            <div class="tp-expert-lwr-brand ml-90">
	               <div class="row justify-content-center">
	                  <div class="col-xl-10 col-lg-12">
	                     <div class="tp-expert-lwr-brand-wrap d-flex flex-wrap align-items-center" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                     	<?php if (!empty($settings['tabs2'])): ?>
	                     	<?php 	
					            foreach ( $settings['tabs2'] as $item ) : 
						   	?>
						   	<?php if (!empty($item['brand_image']['url'])): ?>
	                        <img class="mr-60 mb-10" src="<?php echo esc_url($item['brand_image']['url']); ?>" alt="brands">
	                        <?php endif; ?>
	                    	<?php endforeach; ?>
	                    	<?php endif; ?>
	                    	<?php if (!empty($settings['bottom_image']['url'])): ?>
	                        <span class="mr-30 mb-10">
	                           <img src="<?php echo wp_kses_post($settings['bottom_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <h4 class="tp-ff-dmserif text-italic fw-400 fs-26 tp-text-theme-2 lh-26"><?php print wp_kses_post($settings['bottom_text']); ?></h4>
	                     </div>
	                  </div>
	               </div>
	            </div>
	            
	        </div>
	    </div>
	    <?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
			var animeBreakPoint = 1199;
			$(".vertical-counter, .counter, .progress-bar, .pie-chart-style-01, .attractive-hover, .splitting-animation, .section-dark, footer, [data-anime], [data-fancy-text]").each(function () {
				$(this).appear().trigger("resize");
			});
			if ($(".progress-bar").length) {
			$(document).on("appear", ".progress-bar", function (e) {
				if (!$(this).hasClass("appear")) {
					$(this).addClass("appear");
					var total = $(this).attr("aria-valuenow"),
						delay = 300;
					$(this).animate(
						{ width: total + "%" },
						{
							duration: delay,
							easing: "swing",
							progress: function (animation, progress, msRemaining) {
								var counter = Number(total * progress);
							},
						}
					);
				}
			});
		}
		</script>
	  	<?php }  ?>
	<?php
	}

}