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
class BdevsServicesITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-services-it-solution';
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
		return __( 'Services IT Solution', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Services widget icon.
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
	 * Retrieve the list of categories the Bdevs Services widget belongs to.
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
		return [ 'services' ];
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
					'style_1'  => esc_html__( 'Carousel', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Grid', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
	        'bg_image',
	        [
	            'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	        ]
	   );

	   $this->add_control(
	        'shape_image',
	        [
	            'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	        ]
	   );

		$this->add_control(
			'subtitle',
			[
				'label'       => __( 'Subtitle', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Subtitle', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
	                 'chose_style' => ['style_1']
	            ],
			]
		);

		$this->add_control(
         	'description',
         	[
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your short description here.', 'bdevs-elementor'),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
         	]
      	);

		$this->add_control(
	        'bottom_image',
	        [
	            'label'   => esc_html__( 'Bottom Icon Image', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	        ]
	   );

		$this->add_control(
	        'bottom_text',
	        [
	            'label' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	        ]
	   	);

		$this->add_control(
	        'text_link',
	        [
	            'label' => esc_html__( 'Text Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Text Link', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	        ]
	   	);

	   	$this->add_control(
	         'link_text',
	         [
	            'label'       => __( 'Link Text', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	         ]
	    );

	    $this->add_control(
	         'btn_text',
	         [
	            'label'       => __( 'Button Text', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default' => esc_html__( 'Read More', 'bdevs-elementor' ),
	            'label_block' => true,
	         ]
	    );

	    $this->add_control(
			'post_number',
			[
				'label'     => esc_html__( 'Service Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your count', 'bdevs-elementor' ),
				'default'   => '6',
				'label_block' => true,
			]
		);

		$this->add_control(
			'orderpost',
			[
				'label'     => esc_html__( 'Post Order', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'asc'  => esc_html__( 'ASC', 'bdevs-elementor' ),
					'desc' => esc_html__( 'DESC', 'bdevs-elementor' ),
				],
				'default'   => 'desc',
			]
		);

		$this->add_control(
			'orderby',
			[
				'label'     => esc_html__( 'Order By', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'date'  => esc_html__( 'Date', 'bdevs-elementor' ),
					'title' => esc_html__( 'Title', 'bdevs-elementor' ),
					'rand' => esc_html__( 'Random', 'bdevs-elementor' ),
				],
				'default'   => '',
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
		$wp_query = new \WP_Query(array('post_type' => 'ServiceITSolution', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-service-area p-relative z-index-1 pt-135 pb-140">
			<?php if (!empty($settings['bg_image']['url'])): ?>
         <img class="tp-service-it-bg p-absolute" src="<?php echo wp_kses_post($settings['bg_image']['url']); ?>" alt="">
         <?php endif; ?>
         <?php if (!empty($settings['shape_image']['url'])): ?>
         <img class="tp-service-it-shape p-absolute d-none d-xxl-block" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
         <?php endif; ?>
         <div class="container container-1230">
            <div class="row gx-24 align-items-end mb-25" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
               <div class="col-lg-5">
                  <div class="tp-section-title-wrap mb-30">
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="mb-15 d-inline-block tp-text-theme-4 fw-600 fs-16 ls-2 tp-ff-inter"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <h2 class="tp-ff-grotesk fs-50 fs-lg-45 fs-xs-35 lh-1 ls-m-3 tp-text-common-white"><?php print wp_kses_post($settings['title']); ?></h2>
                  </div>
               </div>
               <div class="col-lg-5">
                  <div class="tp-section-it-para mb-30 ml-100">
                     <p class="tp-text-rgba-1 fs-17 ls-m-0 lh-26"><?php print wp_kses_post($settings['description']); ?></p>
                  </div>
               </div>
               <div class="col-lg-2">
                  <div class="tp-service-it-navigation text-end mb-30">
                     <span class="tp-service-it-prev rounded-circle text-center tp-text-common-white d-inline-block">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M13 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                     <span class="tp-service-it-next ml-5 rounded-circle text-center tp-text-common-white d-inline-block">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-12">
                  <div class="swiper-container tp-service-it-slide" data-anime='{ "translateX": [100, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 250, "easing": "easeOutQuad" }'>
                     <div class="swiper-wrapper">
                     	<?php 
						            $args = new \WP_Query(array(   
						                        'post_type' => 'ServiceITSolution', 
						                    ));  
						            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
						            $uncut_redux_demo = get_option('redux_demo');
					         ?>
				            <?php $service_it_icon_image = get_post_meta(get_the_ID(),'_cmb_service_it_icon_image', true); ?>
				            <?php $service_it_excerpt = get_post_meta(get_the_ID(),'_cmb_service_it_excerpt', true); ?>
                        <div class="swiper-slide">
                           <div class="tp-service-it-item tp-bg-common-white tp-round-4 mb-30">
                           	<?php if (wp_get_attachment_url($service_it_icon_image) !='')  { ?>
                              <span class="d-inline-block icon">
                                 <img src="<?php echo wp_get_attachment_url($service_it_icon_image);?>" alt="">
                              </span>
                              <?php } ?>
                              <div class="tp-service-it-content">
                                 <h3 class="tp-ff-grotesk title mt-35 fs-22 ls-m-2 tp-text-common-black"><a class="underline-white" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                 <?php if (!empty($service_it_excerpt)) : ?>
                                 <p class="tp-ff-inter para tp-text-grey-4 lh-24"><?php echo html_entity_decode(esc_attr($service_it_excerpt));?></p>
                                 <?php endif; ?>
                                 <a href="<?php the_permalink(); ?>" class="tp-service-it-btn tp-ff-grotesk fw-500 ls-m-2 text-decoration-underline text-white"><?php print wp_kses_post($settings['btn_text']); ?></a>
                              </div>
                           </div>
                        </div>
                        <?php
								    endwhile;
								    wp_reset_postdata();
								?>
                     </div>
                  </div>
               </div>
               <?php if (!empty($settings['subtitle']) || !empty($settings['text_link']) ) : ?>
               <div class="col-12">
                  <div class="tp-service-it-bottom text-center mt-35" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <p class="mb-0 fw-500 d-inline-block tp-text-common-black tp-ff-inter">
                     	<?php if (!empty($settings['bottom_image']['url'])): ?>
                        <img class="mr-10 tp-transfrom-2" src="<?php echo wp_kses_post($settings['bottom_image']['url']); ?>" alt="">
                        <?php endif; ?>
                        <?php print wp_kses_post($settings['bottom_text']); ?> <a href="<?php print wp_kses_post($settings['link_text']); ?>" class="tp-text-theme-4 text-decoration-underline tp-ff-grotesk"><?php print wp_kses_post($settings['text_link']); ?></a>
                     </p>
                  </div>
               </div>
            	<?php endif; ?>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-service-area tp-bg-common-conifer pt-140 pb-110">
         <div class="container container-1230">
            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
            	<?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'ServiceITSolution', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		         ?>
               <div class="col-lg-4 col-md-6">
                  <div class="tp-service-it-2-item tp-round-4 tp-transition mb-30 tp-img-hover">
                     <div class="content mb-30">
                        <span class="tp-ff-inter fw-500 fs-14 tp-text-grey-4">
	                        <?php 
									$terms = get_the_terms( get_the_ID(), 'category88' );
									if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
									    $names = array();
									    foreach ( $terms as $term ) {
									        $names[] = esc_html( $term->name );
									    }
									    echo implode( ', ', $names );
									}
									?>
	                     </span>
                        <h3 class="tp-ff-grotesk fs-24 ls-m-2 tp-text-common-black"><a href="<?php the_permalink(); ?>" class="underline-black"><?php the_title(); ?></a></h3>
                     </div>
                     <div class="thumb tp-round-4 fix p-relative">
                     	<?php if( has_post_thumbnail() ) { ?>
                        <img class="w-100 tp-round-4 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
                        <?php } ?>
                        <div class="service-btn p-absolute">
                           <a href="<?php the_permalink(); ?>" class="tp-btn-switch-text fs-16 tp-bg-theme-4 p-relative tp-round-4 d-inline-block hover-text-white tp-text-common-white fw-500 tp-ff-grotesk ls-m-2 lh-26">
                              <span class="tp-btn-it-md">
                                 <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
                              </span>
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
               <?php
					    endwhile;
					    wp_reset_postdata();
					?>
            </div>
         </div>
      </div>
      <?php endif; ?>
  		<?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
			var slider = new Swiper('.tp-service-it-slide', {
				slidesPerView: 1,
				speed: 500,
				spaceBetween: 24,
				loop: true,
				navigation: {
					nextEl: ".tp-service-it-next",
					prevEl: ".tp-service-it-prev",
				},
				autoplay: {
					delay: 4000,
				  },
				breakpoints: {
					'1400': {
						slidesPerView: 4,
					},
					'1200': {
						slidesPerView: 3,
					},
					'991': {
						slidesPerView: 3,
					},
					'768': {
						slidesPerView: 2,
					},
					'576': {
						slidesPerView: 1,
					},
					'0': {
						slidesPerView: 1,
					},
				},
			});
		</script>
	  	<?php }  ?>
	<?php
	}

}