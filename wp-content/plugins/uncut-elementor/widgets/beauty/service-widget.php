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
class BdevsServicesBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-service-beauty';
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
		return __( 'Services Beauty', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Team volunteer widget icon.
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
	 * Retrieve the list of categories the Bdevs Team volunteer widget belongs to.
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
               'style_1' => esc_html__( 'Carousel', 'bdevs-elementor' ),
               'style_2' => esc_html__( 'Grid', 'bdevs-elementor' ),
            ],
            'default'   => 'style_1',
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
         'bottom_text',
         [
            'label'       => __( 'Bottom Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Bottom Text', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

      $this->add_control(
		    'text_link',
		    [
		        'label'       => esc_html__('Text Link', 'bdevs-elementor'),
		        'type'        => \Elementor\Controls_Manager::TEXT,
		        'default'     => esc_html__('Let’s Talk', 'bdevs-elementor'),
		        'label_block' => true,
		    ]
		);

		$this->add_control(
		    'link_text',
		    [
		        'label'       => esc_html__('Link Text', 'bdevs-elementor'),
		        'type'        => \Elementor\Controls_Manager::TEXTAREA,
		        'placeholder' => 'https://your-link.com',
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
		$wp_query = new \WP_Query(array('post_type' => 'ServiceBeauty', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-service-area  tp-bg-common-cherubic p-relative">
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-lg-12">
               	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
                  <div class="text-center mb-55"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-ff-roboto fw-700 fs-16 tp-text-theme-3 ls-0 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-yeseva fw-400 fs-50 fs-xs-40 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                  </div>
                  <?php endif; ?>
                  <div class="tp-testimonial-cpr-navigation tp-service-salon-navigation">
                     <span class="tp-service-salon-prev">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M13 7H1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L1 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                     <span class="tp-service-salon-next">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1 7H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </span>
                  </div>
               </div>
               <div class="col-lg-12">
                  <div class="swiper-container tp-service-salon-slide pb-45 z-index-9 p-relative" data-anime='{ "translateX": [100, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 250, "easing": "easeOutQuad" }'>
                     <div class="swiper-wrapper">
                     	<?php 
						            $args = new \WP_Query(array(   
						                        'post_type' => 'ServiceBeauty', 
						                    ));  
						            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
						            $uncut_redux_demo = get_option('redux_demo');
					         ?>
                        <div class="swiper-slide">
                           <div class="tp-img-hover tp-service-salon-wrap tp-round-10">
                           	<?php if( has_post_thumbnail() ) { ?>
                              <div class="overflow-hidden tp-service-salon-thumb">
                                 <a href="<?php the_permalink(); ?>"><img class="w-100 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt=""></a>
                              </div>
                              <?php } ?>
                              <div class="text-center">
                                 <h3 class="tp-ff-yeseva tp-service-salon-title mb-0 tp-bg-common-white fw-400 fs-20 ls-m-1 tp-text-common-sky"><a class="underline-white" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                              </div>
                           </div>
                        </div>
                        <?php endwhile; ?>
                     </div>
                  </div>
               </div>
               <?php if (!empty($settings['bottom_text']) || !empty($settings['text_link'])) : ?>
               <div class="col-lg-12">
                  <div class="text-center tp-service-salon-border z-index-9 p-relative"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <p class="tp-ff-roboto fw-400 fs-16 tp-text-grey-11"><?php print wp_kses_post($settings['bottom_text']); ?> 
                     	<?php if (!empty($settings['text_link'])) : ?>
	                     <a href="<?php print wp_kses_post($settings['link_text']); ?>" class="text-decoration-underline fw-500 tp-text-common-black-4 hover-text-theme-3"> <?php print wp_kses_post($settings['text_link']); ?></a>
	                     <?php endif; ?>
	                  </p>
                  </div>
               </div>
               <?php endif; ?>
            </div>
         </div>
      </div>
      <div class="tp-service-salon-trans-bg tp-bg-common-white"></div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-service-area  tp-bg-common-cherubic fix p-relative mb-140">
         <div class="container container-1230">
            <div class="row gx-24 z-index-9 p-relative"  data-anime='{ "el": "childs", "willchange": "transform", "translateY": [30, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateY": [-30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
               <?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
               <div class="col-lg-12">
                  <div class="text-center mb-55">
                  	<?php if (!empty($settings['subtitle'])) : ?>
	                  <span class="tp-ff-roboto fw-700 fs-16 tp-text-theme-3 ls-0 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                  <?php endif; ?>
	                  <?php if (!empty($settings['title'])) : ?>
	                  <h2 class="tp-ff-yeseva fw-400 fs-50 fs-xs-40 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
	                  <?php endif; ?>
                  </div>
               </div>
               <?php endif; ?>
               <?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'ServiceBeauty', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		         ?>
               <div class="col-lg-4 col-md-6 col-sm-6">
                  <div class="tp-img-hover tp-service-salon-wrap tp-round-10 mb-40">
                  	<?php if( has_post_thumbnail() ) { ?>
                     <div class="overflow-hidden tp-service-salon-thumb">
                        <a href="<?php the_permalink(); ?>"><img class="w-100 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt=""></a>
                     </div>
                     <?php } ?>
                     <div class="text-center">
                        <h3 class="tp-ff-yeseva tp-service-salon-title mb-0 tp-bg-common-white fw-400 fs-20 ls-m-1 tp-text-common-sky"><a class="underline-white" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                     </div>
                  </div>
               </div>
               <?php endwhile; ?>

               <?php if (!empty($settings['bottom_text']) || !empty($settings['text_link'])) : ?>
               <div class="col-lg-12 col-md-6 col-sm-6">
                  <div class="text-center tp-service-salon-border z-index-9 p-relative pt-5">
                     <p class="tp-ff-roboto fw-400 fs-16 tp-text-grey-11"><?php print wp_kses_post($settings['bottom_text']); ?> 
                     	<?php if (!empty($settings['text_link'])) : ?>
	                     <a href="<?php print wp_kses_post($settings['link_text']); ?>" class="text-decoration-underline fw-500 tp-text-common-black-4 hover-text-theme-3"> <?php print wp_kses_post($settings['text_link']); ?></a>
	                     <?php endif; ?>
	                  </p>
                  </div>
               </div>
               <?php endif; ?>
            </div>
         </div>
         <div class="tp-service-salon-trans-bg tp-bg-common-white"></div>
      </div>
      <?php endif; ?>
      <?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
				var slider = new Swiper('.tp-service-salon-slide', {
					slidesPerView: 1,
					speed: 700,
					spaceBetween: 24,
					loop: true,
					navigation: {
						nextEl: ".tp-service-salon-next",
						prevEl: ".tp-service-salon-prev",
					},
					autoplay: {
						delay: 4000,
					  },
					breakpoints: {
						'1400': {
							slidesPerView: 3,
						},
						'1200': {
							slidesPerView: 3,
						},
						'991': {
							slidesPerView: 2,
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