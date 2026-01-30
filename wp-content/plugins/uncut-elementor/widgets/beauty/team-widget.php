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
class BdevsTeamBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-team-beauty';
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
		return __( 'Team Beauty', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Team Beauty widget icon.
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
	 * Retrieve the list of categories the Bdevs Team Beauty widget belongs to.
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
				'label'     => esc_html__( 'Select Column', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'1'  => esc_html__( '4 Columns', 'bdevs-elementor' ),
					'2' => esc_html__( '3 Columns', 'bdevs-elementor' ),
					'3' => esc_html__( '2 Columns', 'bdevs-elementor' ),
				],
				'default'   => '1',
			]
		);

		$this->add_control(
	        'shape_image',
	        [
	            'label' => esc_html__( 'Shape Image', 'bdevs-elementor' ),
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
	            'label_block' => true,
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
		$wp_query = new \WP_Query(array('post_type' => 'SalonExpert', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<div class="tp-team-area p-relative pt-135">
			 <?php if (!empty($settings['shape_image']['url'])): ?>
	         <div class="tp-team-salon-shape">
	            <img data-parallax='{"y": 300, "smoothness": 30}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
	         </div>
	         <?php endif; ?>
	         <div class="container container-1230">
	         	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])): ?>
	            <div class="row gx-24">
	               <div class="col-lg-12">
	                  <div class="tp-team-section-title text-center mb-50" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="tp-ff-roboto fw-700 fs-16 tp-text-theme-3 ls-0 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-yeseva mb-35 fw-400 fs-50 fs-xs-40 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	            <?php endif; ?>
	            <div class="row" data-anime='{ "el": "childs", "willchange": "transform", "translateY": [30, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateY": [-30, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
	            	<?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'SalonExpert', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		          	?>
		          	<?php $salon_job = get_post_meta(get_the_ID(),'_cmb_salon_job', true); ?>
					<?php $salon_link_phone = get_post_meta(get_the_ID(),'_cmb_salon_link_phone', true); ?>
					<?php $salon_facebook = get_post_meta(get_the_ID(),'_cmb_salon_facebook', true); ?>
					<?php $salon_linkedin = get_post_meta(get_the_ID(),'_cmb_salon_linkedin', true); ?>
					<?php $salon_x = get_post_meta(get_the_ID(),'_cmb_salon_x', true); ?>
					<?php if( $chose_style == '1' ): ?>
	               	<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
	               	<?php elseif( $chose_style == '2' ): ?>
	               	<div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
	               	<?php elseif( $chose_style == '3' ): ?>
	               	<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
	               	<?php endif; ?>
	                  <div class="tp-team-digi-item tp-team-med-item tp-team-salon-item tp-img-hover text-center mb-30">
	                     <div class="fix tp-round-10 p-relative mb-30">
	                     	<?php if( has_post_thumbnail() ) { ?>
	                        <img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="team">
	                        <?php } ?>
	                        <span class="tp-team-med-overly"></span>
	                        <div class="tp-team-digi-sicial d-flex tp-bg-common-white">
	                           <?php if (!empty($salon_facebook)) : ?>
	                           <a href="<?php echo esc_url($salon_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
	                           <?php endif; ?>
	                           <?php if (!empty($salon_linkedin)) : ?>
	                           <a href="<?php echo esc_url($salon_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
	                           <?php endif; ?>
	                           <?php if (!empty($salon_x)) : ?>
	                           <a href="<?php echo esc_url($salon_x); ?>">
	                              <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M5.25954 0.646484H0.588257L6.12678 7.92395L0.942558 14.0288H3.33782L7.25882 9.41152L10.7405 13.9864H15.4118L9.71235 6.49747L9.72244 6.51039L14.6297 0.731499H12.2345L8.59022 5.02298L5.25954 0.646484ZM3.16672 1.921H4.62096L12.8333 12.7118H11.3791L3.16672 1.921Z" fill="currentColor"/>
	                              </svg>
	                           </a>
	                           <?php endif; ?>
	                        </div>
	                        <?php if (!empty($salon_link_phone)) : ?>
	                        <div class="tp-team-salon-call">
	                           <a href="<?php echo esc_attr($salon_link_phone); ?>">
	                              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                 <path d="M12.4959 7.00035C12.1519 7.00035 11.8799 6.72035 11.8799 6.38435C11.8799 6.08835 11.5839 5.47236 11.0879 4.93636C10.5999 4.41636 10.0639 4.11236 9.61594 4.11236C9.27194 4.11236 8.99994 3.83237 8.99994 3.49637C8.99994 3.16037 9.27994 2.88037 9.61594 2.88037C10.4159 2.88037 11.2559 3.31237 11.9919 4.08836C12.6799 4.81636 13.1199 5.72036 13.1199 6.37635C13.1199 6.72035 12.8399 7.00035 12.4959 7.00035Z" fill="white" />
	                                 <path d="M15.3837 6.99996C15.0397 6.99996 14.7677 6.71996 14.7677 6.38396C14.7677 3.54398 12.4557 1.23999 9.62375 1.23999C9.27975 1.23999 9.00775 0.959995 9.00775 0.623997C9.00775 0.287998 9.27975 0 9.61575 0C13.1357 0 15.9997 2.86398 15.9997 6.38396C15.9997 6.71996 15.7197 6.99996 15.3837 6.99996Z" fill="white" />
	                                 <path d="M7.83196 9.76795L5.21597 12.3839C4.92797 12.1279 4.64797 11.8639 4.37598 11.5919C3.55198 10.7599 2.80798 9.88795 2.14399 8.97595C1.48799 8.06396 0.959995 7.15196 0.575997 6.24797C0.191999 5.33597 0 4.46398 0 3.63198C0 3.08798 0.0959994 2.56799 0.287998 2.08799C0.479997 1.59999 0.783996 1.15199 1.20799 0.751996C1.71999 0.247999 2.27999 0 2.87198 0C3.09598 0 3.31998 0.0479998 3.51998 0.143999C3.72798 0.239999 3.91198 0.383998 4.05598 0.591997L5.91197 3.20798C6.05597 3.40798 6.15997 3.59198 6.23197 3.76798C6.30396 3.93598 6.34397 4.10398 6.34397 4.25598C6.34397 4.44798 6.28797 4.63997 6.17597 4.82397C6.07197 5.00797 5.91997 5.19997 5.72797 5.39197L5.11997 6.02397C5.03197 6.11197 4.99197 6.21597 4.99197 6.34397C4.99197 6.40797 4.99997 6.46396 5.01597 6.52796C5.03997 6.59196 5.06397 6.63996 5.07997 6.68796C5.22397 6.95196 5.47197 7.29596 5.82397 7.71196C6.18397 8.12796 6.56796 8.55195 6.98396 8.97595C7.27196 9.25595 7.55196 9.52795 7.83196 9.76795Z" fill="white" />
	                                 <path d="M15.9756 13.0641C15.9756 13.2881 15.9356 13.5201 15.8556 13.7441C15.8316 13.8081 15.8076 13.8721 15.7756 13.9361C15.6396 14.2241 15.4636 14.4961 15.2316 14.7521C14.8396 15.184 14.4076 15.496 13.9196 15.696C13.9116 15.696 13.9036 15.704 13.8956 15.704C13.4236 15.896 12.9116 16 12.3596 16C11.5436 16 10.6716 15.808 9.75163 15.416C8.83163 15.0241 7.91164 14.4961 6.99965 13.8321C6.68765 13.6001 6.37565 13.3681 6.07965 13.1201L8.69564 10.5041C8.91963 10.6721 9.11963 10.8001 9.28763 10.8881C9.32763 10.9041 9.37563 10.9281 9.43163 10.9521C9.49563 10.9761 9.55963 10.9841 9.63163 10.9841C9.76763 10.9841 9.87163 10.9361 9.95963 10.8481L10.5676 10.2481C10.7676 10.0481 10.9596 9.89608 11.1436 9.80008C11.3276 9.68808 11.5116 9.63208 11.7116 9.63208C11.8636 9.63208 12.0236 9.66408 12.1996 9.73608C12.3756 9.80808 12.5596 9.91208 12.7596 10.0481L15.4076 11.9281C15.6156 12.0721 15.7596 12.2401 15.8476 12.4401C15.9276 12.6401 15.9756 12.8401 15.9756 13.0641Z" fill="white" />
	                              </svg>
	                           </a>
	                        </div>
	                        <?php endif; ?>
	                     </div>
	                     <div class="tp-team-digi-content">
	                        <h6 class="tp-ff-yeseva fw-400 fs-22 ls-m-1 tp-text-common-sky mb-0"><a class="underline-black" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
	                        <?php if (!empty($salon_job)) : ?>
	                        <span class="tp-ff-roboto tp-text-grey-11"><?php echo esc_html($salon_job); ?></span>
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
	                     <p class="tp-ff-roboto fw-500 fs-16 ls-0 tp-text-grey-11">
	                     	<?php if (!empty($settings['bottom_image']['url'])): ?>
					        <img src="<?php echo esc_url($settings['bottom_image']['url']); ?>" alt="">
						    <?php endif; ?>
	                      	<?php echo wp_kses_post($settings['bottom_text']); ?></p>
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	         </div>
	      </div>
	<?php
	}

}