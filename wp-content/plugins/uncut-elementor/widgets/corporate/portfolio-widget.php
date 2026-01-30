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
class BdevsPortfolioCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-portfolio-corporate';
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
		return __( 'Portfolio Corporate', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Portfolio widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-nested-carousel';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Portfolio widget belongs to.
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
		return [ 'portfolio' ];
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
				'label' => esc_html__( 'Portfolio', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Portfolios', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'    => 'tab_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
				],
			]
		);

		$this->add_control(
            'list',
            [
                'label' => esc_html__( 'List Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'title',
                        'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                        'type' => Controls_Manager::TEXTAREA,
                        'default' => 'Title',
                        'label_block' => true,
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
		<div class="tp-portfolio-area pb-125 fix">
	         <div class="container container-1230">
	            <div class="row">
	               <div class="col-lg-12">
	                  <div class="swiper-container tp-portfolio-cpr-slide overflow-visible pb-80 tp-cursor-point-area" data-anime='{ "translateX": [100, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 250, "easing": "easeOutQuad" }'>
	                     <div class="swiper-wrapper">
	                     	<?php 
				                foreach ( $settings['tabs'] as $item ) : 
					  	  	?>
	                        <div class="swiper-slide">
	                           <div class="tp-portfolio-cpr-thumb">
	                             <img class="w-100 tp-round-10" src="<?php print wp_kses_post($item['tab_image']['url']); ?>" alt="portfolio">
	                           </div>
	                        </div>
	                    	<?php endforeach; ?>
	                     </div>
	                  </div>
	               </div>
	               <?php if (!empty($settings['list'])) : ?>
	               <div class="col-12" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  <div class="tp-portfolio-cpr-list">
	                     <ul>
	                     	<?php 
				                foreach ( $settings['list'] as $item ) : 
					  	  	?>
	                        <li>
	                           <span>
	                              <svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                 <path d="M16.3064 0.215277L6.1976 10.3233C6.12963 10.3916 6.04886 10.4457 5.95992 10.4827C5.87099 10.5196 5.77563 10.5386 5.67932 10.5386C5.58301 10.5386 5.48765 10.5196 5.39871 10.4827C5.30978 10.4457 5.22901 10.3916 5.16104 10.3233L1.25183 6.41047C1.18387 6.34223 1.1031 6.28809 1.01416 6.25115C0.925219 6.21421 0.829861 6.19519 0.733554 6.19519C0.637248 6.19519 0.541889 6.21421 0.45295 6.25115C0.36401 6.28809 0.283241 6.34223 0.215277 6.41047C0.147043 6.47843 0.0929022 6.5592 0.0559596 6.64814C0.0190169 6.73708 0 6.83244 0 6.92874C0 7.02505 0.0190169 7.12041 0.0559596 7.20935C0.0929022 7.29829 0.147043 7.37906 0.215277 7.44702L4.12595 11.357C4.53849 11.7687 5.09754 12 5.68042 12C6.26329 12 6.82235 11.7687 7.23488 11.357L17.3429 1.2511C17.4111 1.18315 17.4651 1.10243 17.502 1.01355C17.5389 0.924682 17.5579 0.829408 17.5579 0.733189C17.5579 0.636969 17.5389 0.541695 17.502 0.452823C17.4651 0.363951 17.4111 0.283228 17.3429 0.215277C17.275 0.147044 17.1942 0.0929024 17.1053 0.0559597C17.0163 0.0190171 16.921 0 16.8247 0C16.7284 0 16.633 0.0190171 16.5441 0.0559597C16.4551 0.0929024 16.3744 0.147044 16.3064 0.215277Z" fill="#AA3FFF" />
	                              </svg>
	                           </span>
	                           <?php echo wp_kses_post( $item['title'] ); ?>
	                        </li>
	                    	<?php endforeach; ?>
	                     </ul>
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	         </div>
	      </div>
      		<?php if (is_admin())
			  	{ ?>
			<script type="text/javascript">
				var slider = new Swiper('.tp-portfolio-cpr-slide', {
					slidesPerView: 1,
					speed: 700,
					spaceBetween: 70,
					loop: true,
					autoplay: {
						delay: 4000,
					},
				});
			</script>
		  	<?php }  ?>
	<?php
	}

}