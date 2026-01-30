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
class BdevsTeamMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-team-medical';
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
		return __( 'Team Medical', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Team Medical widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-person';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Team Medical widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'medical-elementor' ];
	}

	public function get_keywords() {
		return [ 'team' ];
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
				'label' => esc_html__( 'Team', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1' => esc_html__( 'Style 1', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Style 2', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
	        'subtitle',
	        [
	            'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
                    'chose_style' => ['style_1']
                ],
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
			'btn_text',
			[
				'label'       => __( 'Button Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Button', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_1']
                ],
			]
		);

		$this->add_control(
	        'btn_link',
	        [
	            'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
	            'condition' => [
                    'chose_style' => ['style_1']
                ],
	        ]
	    );

	    $this->add_control(
	        'bottom_image',
	        [
	            'label' => esc_html__( 'Bottom Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'bottom_text',
	        [
	            'label' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Every life are more important. They work from their heart.', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

		$this->add_control(
			'post_number',
			[
				'label'     => esc_html__( 'Team Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your count', 'bdevs-elementor' ),
				'default'   => '4',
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
				'default'   => 'asc',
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
		$wp_query = new \WP_Query(array('post_type' => 'DoctorMedical', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-team-area pt-110 pb-120">
	         <div class="container-1230 container">
	            <div class="row gx-24 align-items-end mb-25"  data-anime='{ "el": "childs", "translateY": [15, 0], "translateX": [-15, 0], "opacity": [0,1], "duration": 500, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	               <div class="col-lg-8">
	                  <div class="tp-work-title-wrap mb-25">
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="tp-ff-poppins fw-600 tp-text-theme-1 d-inline-block mb-15 lh-1"><?php print esc_html($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-poppins tp-text-common-black-4 fs-50 fw-600 ls-m-2 lh-110-per"><?php print esc_html($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php if (!empty($settings['btn_text'])): ?>
	               <div class="col-lg-4">
	                  <div class="tp-work-med-btn-wrap text-end mb-30">
	                     <a class="tp-work-med-btn fs-16 fw-500  ls-m-2 lh-26 tp-text-theme-1" href="<?php echo wp_kses_post($settings['btn_link']); ?>"><?php print esc_html($settings['btn_text']); ?></a>
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	            <div class="row gx-24"  data-anime='{ "el": "childs", "translateY": [15, 0], "translateX": [-15, 0], "opacity": [0,1], "duration": 500, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	            	<?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'DoctorMedical', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		          	?>
		          	<?php $doctor_facebook = get_post_meta(get_the_ID(),'_cmb_doctor_facebook', true); ?>
					<?php $doctor_vimeo = get_post_meta(get_the_ID(),'_cmb_doctor_vimeo', true); ?>
					<?php $doctor_linkedin = get_post_meta(get_the_ID(),'_cmb_doctor_linkedin', true); ?>
					<?php $doctor_x = get_post_meta(get_the_ID(),'_cmb_doctor_x', true); ?>
					<?php $doctor_job = get_post_meta(get_the_ID(),'_cmb_doctor_job', true); ?>
	               <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
	                  <div class="tp-team-digi-item tp-team-med-item tp-img-hover text-center mb-30">
	                     <div class="fix tp-round-6 p-relative mb-15">
	                     	<?php if( has_post_thumbnail() ) { ?>
	                        <img class="w-100 tp-round-6 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="team">
	                        <?php } ?>
	                        <span class="tp-team-med-overly"></span>
	                        <div class="tp-team-digi-sicial d-flex tp-bg-common-white">
	                        	<?php if (!empty($doctor_facebook)) : ?>
	                            <a href="<?php echo esc_url($doctor_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
		                        <?php endif; ?>
		                        <?php if (!empty($doctor_vimeo)) : ?>
		                        <a href="<?php echo esc_url($doctor_vimeo); ?>"><i class="fa-brands fa-vimeo-v"></i></a>
		                        <?php endif; ?>
		                        <?php if (!empty($doctor_linkedin)) : ?>
		                        <a href="<?php echo esc_url($doctor_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
		                        <?php endif; ?>
		                        <?php if (!empty($doctor_x)) : ?>
		                        <a href="<?php echo esc_url($doctor_x); ?>">
		                              <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
		                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M5.25954 0.646484H0.588257L6.12678 7.92395L0.942558 14.0288H3.33782L7.25882 9.41152L10.7405 13.9864H15.4118L9.71235 6.49747L9.72244 6.51039L14.6297 0.731499H12.2345L8.59022 5.02298L5.25954 0.646484ZM3.16672 1.921H4.62096L12.8333 12.7118H11.3791L3.16672 1.921Z" fill="currentColor"/>
		                              </svg>
		                        </a>
		                        <?php endif; ?>
	                        </div>
	                     </div>
	                     <div class="tp-team-digi-content">
	                        <h6 class="tp-ff-poppins fw-500 fs-22 ls-m-2 tp-text-common-black-4 mb-0"><a class="underline-black" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
	                        <?php if (!empty($doctor_job)) : ?>
	                        <span class="tp-ff-roboto tp-text-grey-9"><?php echo esc_html($doctor_job); ?></span>
	                        <?php endif; ?>
	                     </div>
	                  </div>
	               </div>
	               <?php endwhile;
					    wp_reset_postdata(); 
					?>
					<?php if (!empty($settings['bottom_text'])): ?>
	               <div class="col-12">
	                  <div class="text-center pt-25">
	                     <p class="tp-ff-poppins fw-500 fs-16 ls-m-2 tp-text-grey-9">
	                     	<?php if (!empty($settings['bottom_image']['url'])): ?>
					        <img src="<?php echo esc_url($settings['bottom_image']['url']); ?>" alt="">
						    <?php endif; ?>
	                      	<?php echo esc_html($settings['bottom_text']); ?></p>
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	         </div>
	      </div>
	      <?php elseif( $chose_style == 'style_2' ): ?>
	      <div class="tp-team-area pb-120">
         <div class="container-1230 container">
         	<?php if (!empty($settings['title'])): ?>
            <div class="row gx-24 align-items-end mb-25">
               <div class="col-lg-12">
                  <div class="tp-work-title-wrap mb-25 text-center" data-anime='{"el": "childs", "translateY": [15, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="tp-ff-poppins tp-text-common-black-4 fs-50 fs-md-45 fw-600 ls-m-2 lh-110-per"><?php print esc_html($settings['title']); ?></h2>
                  </div>
               </div>
            </div>
            <?php endif; ?>
            <div class="row gx-24" data-anime='{"el": "childs", "translateY": [15, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
            	<?php 
		            $args = new \WP_Query(array(   
		                        'post_type' => 'DoctorMedical', 
		                    ));  
		            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
		            $uncut_redux_demo = get_option('redux_demo');
	          	?>
	          	<?php $doctor_facebook = get_post_meta(get_the_ID(),'_cmb_doctor_facebook', true); ?>
				<?php $doctor_vimeo = get_post_meta(get_the_ID(),'_cmb_doctor_vimeo', true); ?>
				<?php $doctor_linkedin = get_post_meta(get_the_ID(),'_cmb_doctor_linkedin', true); ?>
				<?php $doctor_x = get_post_meta(get_the_ID(),'_cmb_doctor_x', true); ?>
				<?php $doctor_job = get_post_meta(get_the_ID(),'_cmb_doctor_job', true); ?>
               <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                  <div class="tp-team-digi-item tp-team-med-item tp-img-hover text-center mb-30">
                     <div class="fix tp-round-6 p-relative mb-15">
                     	<?php if( has_post_thumbnail() ) { ?>
                        <img class="w-100 tp-round-6 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="team">
                        <?php } ?>
                        <span class="tp-team-med-overly"></span>
                        <div class="tp-team-digi-sicial d-flex tp-bg-common-white">
                        	<?php if (!empty($doctor_facebook)) : ?>
                            <a href="<?php echo esc_url($doctor_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
	                        <?php endif; ?>
	                        <?php if (!empty($doctor_vimeo)) : ?>
	                        <a href="<?php echo esc_url($doctor_vimeo); ?>"><i class="fa-brands fa-vimeo-v"></i></a>
	                        <?php endif; ?>
	                        <?php if (!empty($doctor_linkedin)) : ?>
	                        <a href="<?php echo esc_url($doctor_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
	                        <?php endif; ?>
	                        <?php if (!empty($doctor_x)) : ?>
	                        <a href="<?php echo esc_url($doctor_x); ?>">
	                              <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M5.25954 0.646484H0.588257L6.12678 7.92395L0.942558 14.0288H3.33782L7.25882 9.41152L10.7405 13.9864H15.4118L9.71235 6.49747L9.72244 6.51039L14.6297 0.731499H12.2345L8.59022 5.02298L5.25954 0.646484ZM3.16672 1.921H4.62096L12.8333 12.7118H11.3791L3.16672 1.921Z" fill="currentColor"/>
	                              </svg>
	                        </a>
	                        <?php endif; ?>
                        </div>
                     </div>
                     <div class="tp-team-digi-content">
                 		<h6 class="tp-ff-poppins fw-500 fs-22 ls-m-2 tp-text-common-black-4 mb-0"><a class="underline-black" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
                        <?php if (!empty($doctor_job)) : ?>
                        <span class="tp-ff-roboto tp-text-grey-9"><?php echo esc_html($doctor_job); ?></span>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <?php endwhile;
				    wp_reset_postdata(); 
				?>
				<?php if (!empty($settings['bottom_text'])): ?>
               <div class="col-12">
                  <div class="text-center pt-25">
                     <p class="tp-ff-poppins fw-500 fs-16 ls-m-2 tp-text-grey-9">
                     	<?php if (!empty($settings['bottom_image']['url'])): ?>
				        <img src="<?php echo esc_url($settings['bottom_image']['url']); ?>" alt="">
					    <?php endif; ?>
                      	<?php echo esc_html($settings['bottom_text']); ?></p>
                  </div>
               </div>
               <?php endif; ?>
            </div>
         </div>
      </div>
	      <?php endif; ?>
	<?php
	}

}