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
class BdevsProjectCharity extends \Elementor\Widget_Base {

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
		return 'bdevs-project-charity';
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
		return __( 'Project Charity', 'bdevs-elementor' );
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
		return 'eicon-favorite';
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
		return [ 'charity-elementor' ];
	}

	public function get_keywords() {
		return [ 'project' ];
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
				'label' => esc_html__( 'Project', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'bg_image',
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
			'shape_image_3',
			[
				'label'   => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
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
           'text_underline',
           [
               'label' => esc_html__( 'Text Underline', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Underline', 'bdevs-elementor' ),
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

      $this->add_control(
           'text_link',
           [
               'label' => esc_html__( 'Text With Link', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Text With Link', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      );

      $this->add_control(
           'link_text',
           [
               'label' => esc_html__( 'Link Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
               'label_block' => true,
           ]
      );

      $this->add_control(
	        'goal_text',
	        [
	            'label' => esc_html__( 'Goal Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Goal:', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	   );

	   $this->add_control(
	        'raised_text',
	        [
	            'label' => esc_html__( 'Raised Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Raised:', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	   );

	   $this->add_control(
	        'currency',
	        [
	            'label' => esc_html__( 'Currency', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( '$', 'bdevs-elementor' ),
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
			'post_number',
			[
				'label'     => esc_html__( 'Project Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your count', 'bdevs-elementor' ),
				'default'   => '3',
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
		$wp_query = new \WP_Query(array('post_type' => 'CausesCharity', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<div class="tp-service-area tp-service-crt-spacing bg-position p-relative z-index-1 pt-135 pb-190" data-background="<?php echo wp_kses_post($settings['bg_image']['url']); ?>">
			<?php if (!empty($settings['shape_image_1']['url'])): ?>
         <img class="tp-service-crt-shape p-absolute" src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
         <?php endif; ?>
         <?php if (!empty($settings['shape_image_2']['url'])): ?>
         <img class="tp-service-crt-shape-2 p-absolute" data-parallax='{"y": -200, "smoothness": 30}' src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
         <?php endif; ?>
         <?php if (!empty($settings['shape_image_3']['url'])): ?>
         <img class="tp-service-crt-shape-3 p-absolute" src="<?php echo wp_kses_post($settings['shape_image_3']['url']); ?>" alt="">
         <?php endif; ?>
         <div class="container container-1230">
         	<?php if (!empty($settings['subtitle']) || !empty($settings['title']) || !empty($settings['text_underline'])) : ?>
            <div class="row gx-24">
               <div class="col-lg-12">
                  <div class="mb-55 tp-service-section-title text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-ff-open fw-600 fs-18 tp-text-theme-4 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <h2 class="tp-ff-libre fs-40 ls-m-1 tp-text-common-black-2"><?php print wp_kses_post($settings['title']); ?>
                     	<?php if (!empty($settings['text_underline'])) : ?>
                        <span class="title-underline">
                           <?php print wp_kses_post($settings['text_underline']); ?>
                           <svg width="145" height="15" viewBox="0 0 145 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" clip-rule="evenodd" d="M0.264924 14.9966C47.4457 4.3766 94.9821 3.22026 141.797 9.81808C142.726 9.94945 144.108 8.81146 144.223 7.05592C144.34 5.26818 143.044 3.86426 142.112 3.71676C94.9457 -3.7761 47.5923 0.255328 0.190245 14.0472C-0.111048 14.1352 -0.0307319 15.0634 0.264924 14.9966Z" fill="#FCB006" />
                           </svg>
                        </span>
                        <?php endif; ?>
                     </h2>
                  </div>
               </div>
            </div>
            <?php endif; ?>
            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
            	<?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'CausesCharity', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
			            $causes_charity_excerpt = get_post_meta(get_the_ID(),'_cmb_causes_charity_excerpt', true);
				         $causes_charity_goal = get_post_meta(get_the_ID(),'_cmb_causes_charity_goal', true);
				         $causes_charity_raised = get_post_meta(get_the_ID(),'_cmb_causes_charity_raised', true);
			            $goal = floatval($causes_charity_goal);
							$raised = floatval($causes_charity_raised);
							$progress = 0;

							if ( $goal > 0 ) {
							    $progress = round( ( $raised / $goal ) * 100 );
							}
		         ?>
               <div class="col-lg-4 col-md-6">
                  <div class="tp-service-crt-item tp-round-6 tp-img-hover mb-30 tp-bg-common-white">
                  	<?php if( has_post_thumbnail() ) { ?>
                     <div class="tp-service-crt-thumb fix mb-25">
                        <a href="<?php the_permalink(); ?>"><img class="w-100 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt=""></a>
                     </div>
                     <?php } ?>
                     <div class="tp-service-crt-content">
                        <span class="tp-ff-open fw-600 fs-16 ls-m-2 tp-text-theme-4 d-inline-block mb-5">
	                        <?php 
									$terms = get_the_terms( get_the_ID(), 'category7' );
									if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
									    $names = array();
									    foreach ( $terms as $term ) {
									        $names[] = esc_html( $term->name );
									    }
									    echo implode( ', ', $names );
									}
									?>
	                     </span>
                        <h5 class="tp-ff-libre mb-15 fs-20 ls-m-2 tp-text-common-black-2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                        <?php if (!empty($causes_charity_excerpt)) : ?>
                        <p class="tp-ff-open tp-text-grey-4 ls-0 mb-25"><?php echo html_entity_decode(esc_attr($causes_charity_excerpt));?></p>
                        <?php endif; ?>
                        <?php if (!empty($progress)) : ?>
                        <!-- Progress bar -->
					         <div class="tp-about-single-progress tp-service-crt-progress fix mb-5">
					            <div class="tp-about-progress">
					               <div class="progress-bar" role="progressbar" aria-valuenow="<?php echo esc_attr($progress); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Value for results">
					                  <span class="tp-text-common-black-2 fw-700 fs-12 tp-ff-open tp-bg-common-white"><?php echo esc_attr($progress); ?></span>
					               </div>
					            </div>
					         </div>
					         <?php endif; ?>
					         <div class="mb-40 tp-service-crt-price d-flex justify-content-between">
					         	<?php if (!empty($causes_charity_goal)) : ?>
					            <div class="tp-ff-open tp-text-grey-4"><?php echo wp_kses_post($settings['goal_text']); ?> <span class="fw-600 tp-text-common-black-2"><?php echo wp_kses_post($settings['currency']); ?><?php echo esc_attr($causes_charity_goal); ?></span></div>
					            <?php endif; ?>
					            <?php if (!empty($causes_charity_raised)) : ?>
					            <div class="tp-ff-open tp-text-grey-4"><?php echo wp_kses_post($settings['raised_text']); ?> <span class="fw-600 tp-text-common-black-2"><?php echo wp_kses_post($settings['currency']); ?><?php echo esc_attr($causes_charity_raised); ?></span></div>
					            <?php endif; ?>
					         </div>

					         <div class="text-center tp-service-crt-btn">
					            <a href="<?php the_permalink(); ?>" class="tp-btn-lwr-xl d-inline-block w-100 lh-0 tp-round-4 fs-16 tp-bg-common-freckles hover-bg-theme-4 ls-m-1 tp-btn-switch-animation tp-text-common-black-2 tp-ff-open hover-text-white fw-600">
					               <span class="d-flex align-items-center justify-content-center">
					                  <span class="btn-text"><?php echo wp_kses_post($settings['btn_text']); ?></span>
					                  <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
					                  <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
					              </span> 
					            </a>
					         </div>
                     </div>
                  </div>
               </div>
            	<?php endwhile; wp_reset_postdata(); ?>
               <?php if (!empty($settings['bottom_text']) || !empty($settings['text_link'])) : ?>
               <div class="col-lg-12">
                  <div class="text-center pt-25">
                     <p class="tp-ff-open fw-600 mb-0 ls-m-1 tp-text-grey-4"><?php print wp_kses_post($settings['bottom_text']); ?> <a class="tp-text-common-black-2" href="<?php print wp_kses_post($settings['link_text']); ?>"><?php print wp_kses_post($settings['text_link']); ?></a></p>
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
			var animeBreakPoint = 1199;
			$(".vertical-counter, .counter, .progress-bar, .pie-chart-style-01, .attractive-hover, .splitting-animation, .section-dark, footer, [data-anime], [data-fancy-text]").each(function () {
				$(this).appear().trigger("resize");
			});
			// progress-bar-start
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