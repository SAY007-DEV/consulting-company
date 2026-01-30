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
class BdevsTeamLawyer extends \Elementor\Widget_Base {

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
		return 'bdevs-team-lawyer';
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
		return __( 'Team Lawyer', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Team Lawyer widget icon.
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
	 * Retrieve the list of categories the Bdevs Team Lawyer widget belongs to.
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
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	        ]
	    );

	    $this->add_control(
	        'bottom_text',
	        [
	            'label' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'We’re here to provide support and guidance you need.', 'bdevs-elementor' ),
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
               'default' => esc_html__( 'Let’s Contact', 'bdevs-elementor' ),
               'label_block' => true,
               'condition' => [
	                 'chose_style' => ['style_1']
	            ],
           ]
       );

       $this->add_control(
           'link_text',
           [
               'label' => esc_html__( 'Link Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
               'condition' => [
	                 'chose_style' => ['style_1']
	            ],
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
		$wp_query = new \WP_Query(array('post_type' => 'Lawyer', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-team-area-start pt-135 pb-120 tp-bg-grey-8">
	         <div class="container container-1230">
	         	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])): ?>
	            <div class="row gx-24">
	               <div class="col-12">
	                  <div class="tp-team-lwr-title-wrap text-center mb-50"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="fw-600 tp-text-common-apricot mb-20 d-inline-block lh-1"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-dmserif tp-text-theme-2 fs-50 lh-1 fw-400 ls-m-1 mb-20"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	            <?php endif; ?>
	            <div class="row" data-anime='{ "el": "childs", "perspective": [900, 1200], "scaleY": [1.1, 1], "rotateY": [-30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	            	<?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'Lawyer', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		          	?>
		          	<?php $lawyer_facebook = get_post_meta(get_the_ID(),'_cmb_lawyer_facebook', true); ?>
					<?php $lawyer_vimeo = get_post_meta(get_the_ID(),'_cmb_lawyer_vimeo', true); ?>
					<?php $lawyer_linkedin = get_post_meta(get_the_ID(),'_cmb_lawyer_linkedin', true); ?>
					<?php $lawyer_x = get_post_meta(get_the_ID(),'_cmb_lawyer_x', true); ?>
					<?php $lawyer_job = get_post_meta(get_the_ID(),'_cmb_lawyer_job', true); ?>
					<?php $lawyer_image_2 = get_post_meta(get_the_ID(),'_cmb_lawyer_image_2', true); ?>
	               	<div class="col-lg-3 col-md-6 col-sm-6">
	                  <div class="tp-team-lwr-wrap tp-img-hover mb-30">
	                     <div class="tp-team-lwr-thumb tp-round-10 p-relative fix mb-20">
	                     	<?php if (wp_get_attachment_url($lawyer_image_2) !='')  { ?>
	                        <a href="<?php the_permalink(); ?>"><img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo wp_get_attachment_url($lawyer_image_2);?>" alt="team"></a>
	                        <?php } ?>
	                        <div class="tp-team-lwr-content p-absolute">
	                           <h3 class="tp-ff-dmserif fw-400 fs-24 tp-text-common-white ls-0 mb-0"><a class="underline-white" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	                           <?php if (!empty($lawyer_job)) : ?>
	                           <span class="tp-text-rgba-1"><?php echo esc_html($lawyer_job); ?></span>
	                           <?php endif; ?>
	                        </div>
	                     </div>
	                     <div class="tp-footer-digi-sicial tp-team-lwr-social text-center">
	                     	<?php if (!empty($lawyer_facebook)) : ?>
                           <a href="<?php echo esc_url($lawyer_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($lawyer_vimeo)) : ?>
                           <a href="<?php echo esc_url($lawyer_vimeo); ?>"><i class="fa-brands fa-vimeo-v"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($lawyer_linkedin)) : ?>
                           <a href="<?php echo esc_url($lawyer_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($lawyer_x)) : ?>
                           <a href="<?php echo esc_url($lawyer_x); ?>">
                              <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
	                              <path d="M9.33161 6.77486L15.1688 0H13.7856L8.71722 5.8826L4.66907 0H0L6.12155 8.89546L0 16H1.38336L6.73581 9.78785L11.0109 16H15.68L9.33148 6.77486H9.33187H9.33161ZM7.43696 8.97374L6.81669 8.088L1.88171 1.03969H4.00634L7.98902 6.72789L8.60929 7.61362L13.7863 15.0074H11.6616L7.43709 8.974V8.97361L7.43696 8.97374Z" fill="currentColor" />
	                           </svg>
                           </a>
                           <?php endif; ?>
	                     </div>
	                  </div>
	               	</div>
	               	<?php endwhile;
					    wp_reset_postdata(); 
				   	?>
				   	<?php if (!empty($settings['bottom_text']) || !empty($settings['text_link'])): ?>
	               <div class="col-12">
	                  <div class="text-center pt-25">
	                     <p class="tp-text-grey-7"><?php echo wp_kses_post($settings['bottom_text']); ?> <a href="<?php echo wp_kses_post($settings['link_text']); ?>" class="tp-text-theme-2 fw-500 underline-black hover-text-black"><?php echo wp_kses_post($settings['text_link']); ?></a></p>
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	         </div>
	    </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-team-area-start pt-135 pb-50">
	        <div class="container container-1230">
	           <div class="row gx-24" data-anime='{ "el": "childs", "perspective": [900, 1200], "scaleY": [1.1, 1], "rotateY": [-30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	           	  <?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'Lawyer', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		          	?>
		          	<?php $lawyer_facebook = get_post_meta(get_the_ID(),'_cmb_lawyer_facebook', true); ?>
					<?php $lawyer_vimeo = get_post_meta(get_the_ID(),'_cmb_lawyer_vimeo', true); ?>
					<?php $lawyer_linkedin = get_post_meta(get_the_ID(),'_cmb_lawyer_linkedin', true); ?>
					<?php $lawyer_x = get_post_meta(get_the_ID(),'_cmb_lawyer_x', true); ?>
					<?php $lawyer_job = get_post_meta(get_the_ID(),'_cmb_lawyer_job', true); ?>
					<?php $lawyer_image_2 = get_post_meta(get_the_ID(),'_cmb_lawyer_image_2', true); ?>
					<div class="col-lg-3 col-md-6 col-sm-6">
	                  <div class="tp-team-lwr-wrap tp-img-hover mb-60">
	                     <div class="tp-team-lwr-thumb tp-round-10 p-relative fix mb-20">
	                     	<?php if (wp_get_attachment_url($lawyer_image_2) !='')  { ?>
	                        <img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo wp_get_attachment_url($lawyer_image_2);?>" alt="team">
	                        <?php } ?>
	                        <div class="tp-team-lwr-content p-absolute">
	                           <h3 class="tp-ff-dmserif fw-400 fs-24 tp-text-common-white ls-0 mb-0"><a class="underline-white" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	                           <?php if (!empty($lawyer_job)) : ?>
	                           <span class="tp-text-rgba-1"><?php echo esc_html($lawyer_job); ?></span>
	                           <?php endif; ?>
	                        </div>
	                     </div>
	                     <div class="tp-footer-digi-sicial tp-team-lwr-social text-center">
	                     	<?php if (!empty($lawyer_facebook)) : ?>
                           <a href="<?php echo esc_url($lawyer_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($lawyer_vimeo)) : ?>
                           <a href="<?php echo esc_url($lawyer_vimeo); ?>"><i class="fa-brands fa-vimeo-v"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($lawyer_linkedin)) : ?>
                           <a href="<?php echo esc_url($lawyer_linkedin); ?>"><i class="fa-brands fa-linkedin-in"></i></a>
                           <?php endif; ?>
                           <?php if (!empty($lawyer_x)) : ?>
                           <a href="<?php echo esc_url($lawyer_x); ?>">
                              <svg width="13" height="13" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
	                              <path d="M9.33161 6.77486L15.1688 0H13.7856L8.71722 5.8826L4.66907 0H0L6.12155 8.89546L0 16H1.38336L6.73581 9.78785L11.0109 16H15.68L9.33148 6.77486H9.33187H9.33161ZM7.43696 8.97374L6.81669 8.088L1.88171 1.03969H4.00634L7.98902 6.72789L8.60929 7.61362L13.7863 15.0074H11.6616L7.43709 8.974V8.97361L7.43696 8.97374Z" fill="currentColor" />
	                           </svg>
                           </a>
                           <?php endif; ?>
	                     </div>
	                  </div>
	               	</div>
	              <?php endwhile;
					    wp_reset_postdata(); 
				   	?>
	           </div>
	        </div>
	     </div>
	    <?php endif; ?>
	<?php
	}

}