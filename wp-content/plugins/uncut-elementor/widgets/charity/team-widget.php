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
class BdevsTeamCharity extends \Elementor\Widget_Base {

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
		return 'bdevs-team-charity';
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
		return __( 'Team Charity', 'bdevs-elementor' );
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
		return 'eicon-person';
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
               'style_1' => esc_html__( '4 Columns', 'bdevs-elementor' ),
               'style_2' => esc_html__( '3 Columns', 'bdevs-elementor' ),
               'style_3' => esc_html__( '2 Columns', 'bdevs-elementor' ),
            ],
            'default'   => 'style_1',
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
		$wp_query = new \WP_Query(array('post_type' => 'VolunteerCharity', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<div class="tp-team-area pb-90 pt-105">
         <div class="container-1230 container">
            <div class="row gx-24" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            	<?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'VolunteerCharity', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		         ?>
		         <?php $volunteer_facebook = get_post_meta(get_the_ID(),'_cmb_volunteer_facebook', true); ?>
					<?php $volunteer_linkedin = get_post_meta(get_the_ID(),'_cmb_volunteer_linkedin', true); ?>
					<?php $volunteer_vimeo = get_post_meta(get_the_ID(),'_cmb_volunteer_vimeo', true); ?>
					<?php $volunteer_x = get_post_meta(get_the_ID(),'_cmb_volunteer_x', true); ?>
					<?php $volunteer_job = get_post_meta(get_the_ID(),'_cmb_volunteer_job', true); ?>
					<?php if( $chose_style == 'style_1' ): ?>
               <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
               <?php elseif( $chose_style == 'style_2' ): ?>
               <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
               <?php elseif( $chose_style == 'style_3' ): ?>
               <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
               <?php endif; ?>
                  <div class="tp-team-digi-item tp-team-med-item tp-team-crt-item tp-img-hover text-center mb-40">
                     <div class="fix tp-round-6 p-relative mb-25">
                     	<?php if( has_post_thumbnail() ) { ?>
                        <img class="w-100 tp-round-6 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="team">
                        <?php } ?>
                        <img class="tp-service-crt-line-shape" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/service/service-2/vector.png" alt="">
                        <span class="tp-team-med-overly"></span>
                        <div class="tp-team-digi-sicial d-flex">
                        	<?php if (!empty($volunteer_facebook)) : ?>
                           <a href="<?php echo esc_url($volunteer_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($volunteer_vimeo)) : ?>
                           <a href="<?php echo esc_url($volunteer_vimeo); ?>"><i class="fa-brands fa-vimeo-v"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($volunteer_linkedin)) : ?>
                           <a href="<?php echo esc_url($volunteer_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($volunteer_x)) : ?>
                           <a href="<?php echo esc_url($volunteer_x); ?>">
                              <svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M5.25954 0.646484H0.588257L6.12678 7.92395L0.942558 14.0288H3.33782L7.25882 9.41152L10.7405 13.9864H15.4118L9.71235 6.49747L9.72244 6.51039L14.6297 0.731499H12.2345L8.59022 5.02298L5.25954 0.646484ZM3.16672 1.921H4.62096L12.8333 12.7118H11.3791L3.16672 1.921Z" fill="currentColor"/>
                              </svg>
                           </a>
                           <?php endif; ?>
                        </div>
                     </div>
                     <div class="tp-team-digi-content p-relative">
                        <span class="tp-team-crt-share text-center tp-bg-theme-4 tp-round-100 d-inline-block p-absolute">
                           <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11.1016 9.07812C10.2911 9.07812 9.57685 9.47682 9.12825 10.0831L5.24973 8.09714C5.31412 7.87765 5.35938 7.65018 5.35938 7.41016C5.35938 7.0846 5.29263 6.7751 5.17732 6.49042L9.23636 4.04786C9.68808 4.578 10.352 4.92188 11.1016 4.92188C12.4586 4.92188 13.5625 3.81798 13.5625 2.46094C13.5625 1.10389 12.4586 0 11.1016 0C9.74452 0 8.64062 1.10389 8.64062 2.46094C8.64062 2.77367 8.70502 3.07032 8.81185 3.34573L4.74072 5.79545C4.28939 5.28106 3.635 4.94922 2.89844 4.94922C1.54139 4.94922 0.4375 6.05311 0.4375 7.41016C0.4375 8.7672 1.54139 9.87109 2.89844 9.87109C3.7223 9.87109 4.44858 9.46069 4.89549 8.83734L8.76124 10.8169C8.69004 11.0467 8.64062 11.2861 8.64062 11.5391C8.64062 12.8961 9.74452 14 11.1016 14C12.4586 14 13.5625 12.8961 13.5625 11.5391C13.5625 10.182 12.4586 9.07812 11.1016 9.07812Z" fill="white" />
                           </svg>
                        </span>
                        <h6 class="tp-ff-libre fw-700 fs-20 ls-m-1 tp-text-common-black-2 mb-0"><a class="underline-black" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
                        <?php if (!empty($volunteer_job)) : ?>
                        <span class="tp-ff-open tp-text-grey-4"><?php echo esc_html($volunteer_job); ?></span>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
            	<?php endwhile; ?>
            </div>
         </div>
      </div>
	<?php
	}

}