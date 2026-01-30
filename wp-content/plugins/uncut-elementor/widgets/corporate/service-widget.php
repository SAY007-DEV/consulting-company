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
class BdevsServiceCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-service-corporate';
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
		return __( 'Services Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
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
			'shape_image',
			[
				'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
			'post_number',
			[
				'label'     => esc_html__( 'Team Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your count', 'bdevs-elementor' ),
				'default'   => '9',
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
		$wp_query = new \WP_Query(array('post_type' => 'ServiceCorporate', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<div class="tp-service-area tp-gradient-bg pt-140 pb-80 p-relative z-index-1">
			<?php if (!empty($settings['shape_image']['url'])): ?>
         <img class="tp-service-cpr-shape" data-parallax='{"y": 200, "smoothness": 30}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="shape">
         <?php endif; ?>
         <div class="container-1230 container">
            <div class="row align-items-end mb-30">
               <div class="col-lg-9">
                  <div class="tp-service-title-wrap" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-jakarta fs-58 fs-xs-35 lh-1 ls-m-4 tp-text-common-black-3 mb-25"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-lg-3">
                  <div class="tp-service-cpr-navigation text-right mb-30">
                     <span class="tp-service-cpr-prev d-inline-block">
                        <svg width="31" height="16" viewBox="0 0 31 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M1.11216 5.33156L6.01804 0.374974C6.13588 0.256158 6.27609 0.16185 6.43057 0.0974922C6.58504 0.0331343 6.75073 0 6.91808 0C7.08543 0 7.25112 0.0331343 7.4056 0.0974922C7.56007 0.16185 7.70028 0.256158 7.81812 0.374974C8.05423 0.612488 8.18675 0.93378 8.18675 1.26868C8.18675 1.60358 8.05423 1.92487 7.81812 2.16239L3.30523 6.71332H29.153C29.4892 6.71332 29.8116 6.84687 30.0494 7.08461C30.2871 7.32234 30.4207 7.64478 30.4207 7.98099V7.98099C30.4207 8.31719 30.2871 8.63963 30.0494 8.87736C29.8116 9.1151 29.4892 9.24865 29.153 9.24865H3.22916L7.81812 13.8249C7.93694 13.9428 8.03125 14.083 8.09561 14.2375C8.15996 14.3919 8.1931 14.5576 8.1931 14.725C8.1931 14.8923 8.15996 15.058 8.09561 15.2125C8.03125 15.367 7.93694 15.5072 7.81812 15.625C7.70028 15.7438 7.56007 15.8382 7.4056 15.9025C7.25112 15.9669 7.08543 16 6.91808 16C6.75073 16 6.58504 15.9669 6.43057 15.9025C6.27609 15.8382 6.13588 15.7438 6.01804 15.625L1.11216 10.7065C0.399979 9.99341 -4.3869e-05 9.02681 -4.3869e-05 8.01901C-4.3869e-05 7.01122 0.399979 6.04462 1.11216 5.33156Z" fill="currentColor" fill-opacity="1" />
                        </svg>
                     </span>
                     <span class="tp-service-cpr-next ml-15 d-inline-block">
                        <svg width="31" height="16" viewBox="0 0 31 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M29.3085 5.33156L24.4026 0.374974C24.2848 0.256158 24.1446 0.16185 23.9901 0.0974922C23.8356 0.0331343 23.6699 0 23.5026 0C23.3352 0 23.1695 0.0331343 23.0151 0.0974922C22.8606 0.16185 22.7204 0.256158 22.6025 0.374974C22.3664 0.612488 22.2339 0.93378 22.2339 1.26868C22.2339 1.60358 22.3664 1.92487 22.6025 2.16239L27.1154 6.71332H1.26767C0.931462 6.71332 0.609025 6.84687 0.371292 7.08461C0.133558 7.32234 0 7.64478 0 7.98099H0C0 8.31719 0.133558 8.63963 0.371292 8.87736C0.609025 9.1151 0.931462 9.24865 1.26767 9.24865H27.1915L22.6025 13.8249C22.4837 13.9428 22.3894 14.083 22.325 14.2375C22.2607 14.3919 22.2276 14.5576 22.2276 14.725C22.2276 14.8923 22.2607 15.058 22.325 15.2125C22.3894 15.367 22.4837 15.5072 22.6025 15.625C22.7204 15.7438 22.8606 15.8382 23.0151 15.9025C23.1695 15.9669 23.3352 16 23.5026 16C23.6699 16 23.8356 15.9669 23.9901 15.9025C24.1446 15.8382 24.2848 15.7438 24.4026 15.625L29.3085 10.7065C30.0207 9.99341 30.4207 9.02681 30.4207 8.01901C30.4207 7.01122 30.0207 6.04462 29.3085 5.33156Z" fill="currentColor" />
                        </svg>
                     </span>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="tp-service-cpr-slider-wrap">
                  <div class="swiper-container tp-service-cpr-slider" data-anime='{ "translateX": [100, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 250, "easing": "easeOutQuad" }'>
                     <div class="swiper-wrapper mb-60">
                     	<?php 
						            $args = new \WP_Query(array(   
						                        'post_type' => 'ServiceCorporate', 
						                    ));  
						            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
						            $uncut_redux_demo = get_option('redux_demo');
					         ?>
                        <div class="swiper-slide">
                           <div class="tp-service-cpr-item tp-round-10 tp-bg-common-white tp-img-hover">
                           	<?php if( has_post_thumbnail() ) { ?>
                              <div class="fix tp-round-6 mb-25">
                                 <a href="<?php the_permalink(); ?>"><img class="tp-round-6 w-100 tp-img-hover-inner-up" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
                              </div></a>
                              <?php } ?>
                              <div class="tp-service-cpr-content">
                                 <h3 class="tp-service-cpr-title mb-15 tp-ff-jakarta fs-600 fs-22 tp-text-common-black-3 ls-m-2"><a class="underline-black" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                 <div class="tp-service-cpr-btn d-flex align-items-center justify-content-between">
                                    <a class="d-inline-block text-center rounded-circle hover-text-white" href="<?php the_permalink(); ?>">
                                       <svg width="11" height="10" viewBox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M1.24264 9.24267L9.72792 0.757385M9.72792 0.757385H1.24264M9.72792 0.757385V9.24267" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                       </svg>
                                    </a>
                                    <span class="tp-service-cpr-border"></span>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <?php endwhile; ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
				var slider = new Swiper('.tp-service-cpr-slider', {
				slidesPerView: 1,
				speed: 700,
				spaceBetween: 30,
				loop: true,
				navigation: {
					nextEl: ".tp-service-cpr-next",
					prevEl: ".tp-service-cpr-prev",
				},
				autoplay: {
					delay: 4000,
				  },
				breakpoints: {
					'1400': {
						slidesPerView: 3,
					},
					'1200': {
						slidesPerView: 2,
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