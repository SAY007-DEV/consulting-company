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
class BdevsBlogLawyer extends \Elementor\Widget_Base {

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
		return 'bdevs-blog-lawyer';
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
		return __( 'Blog Lawyer', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Blog widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-post-content';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Blog widget belongs to.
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
		return [ 'Blog' ];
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
				'label' => esc_html__( 'Blog', 'bdevs-elementor' ),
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
         'icon_image',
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
               'default' => 'Committed to providing solutions for negotiation support',
           ]
       );

		$this->add_control(
			'post_number',
			[
				'label'     => esc_html__( 'Post Count', 'bdevs-elementor' ),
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
		$wp_query = new \WP_Query(array('post_type' => 'post', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<div class="tp-blog-area pt-135 pb-120">
	         <div class="container container-1230">
	         	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])): ?>
	            <div class="row gx-24">
	               <div class="col-lg-12">
	                  <div class="tp-blog-lwr-title-wrap text-center mb-50" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="fw-600 tp-text-common-apricot mb-10 d-inline-block lh-1"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-dmserif tp-text-theme-2 fs-50 fw-400 lh-1 ls-m-1 mb-25"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	            <?php endif; ?>
	            <div class="row">
	            	<?php $i=0;
			            $args = new \WP_Query(array(   
			                        'post_type' => 'post', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $i++;
			            $uncut_redux_demo = get_option('redux_demo');
		          	?>
		          	<?php $featured_image_4 = get_post_meta(get_the_ID(),'_cmb_featured_image_4', true); ?>
		          	<?php $blog_lawyer_excerpt = get_post_meta(get_the_ID(),'_cmb_blog_lawyer_excerpt', true); ?>
	           	   <?php if($i==2){ ?>
	               <div class="col-lg-4 col-md-6 mb-30" data-anime='{ "translateX": [0, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  <div class="tp-blog-lwr-thumb tp-round-10 p-relative tp-img-hover fix h-100">
	                  	 <?php if (wp_get_attachment_url($featured_image_4) !='')  { ?>
	                     <img class="w-100 tp-round-10 h-100 tp-img-hover-inner" src="<?php echo wp_get_attachment_url($featured_image_4);?>" alt="thumb">
	                     <?php }else{?>
	                     <img class="w-100 tp-round-10 h-100 tp-img-hover-inner" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/lawyer/blog/thumb.jpg" alt="thumb">
	                     <?php } ?>
	                     <div class="tp-blog-lwr-thumb-content p-absolute">
	                        <h4 class="tp-ff-body fw-600 fs-600 ls-m-2 tp-text-common-white lh-28 mb-20"><a class="underline-white" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
	                        <a href="<?php the_permalink(); ?>" class="tp-btn-lwr-lg d-inline-block lh-0 tp-round-6 fs-16 tp-text-theme-2 ls-0 tp-btn-switch-animation tp-bg-common-white hover-text-black fw-500">
	                           <span class="d-flex align-items-center justify-content-center">
	                              <span class="btn-text"> 
		                           	<?php if(isset($uncut_redux_demo['read_more'])){?>
                                    <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['read_more']));?>
                                    <?php }else{?>
                                    <?php echo esc_html__( 'Read More', 'uncut' );?>
                                	<?php } ?>
		                       	  </span>
	                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                          </span> 
	                        </a>
	                     </div>
	                  </div>
	               </div>
	           	   <?php }else{ ?>
	               <div class="col-lg-4 col-md-6 mb-30" data-anime='{ "translateX": [-50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  <div class="tp-blog-lwr-wrap tp-round-10 h-100">
	                     <div class="d-flex align-items-center mb-20">
	                        <span class="mr-5">
	                           <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
	                              <path d="M15.5625 9.9375C15.5625 13.56 12.6225 16.5 9 16.5C5.3775 16.5 2.4375 13.56 2.4375 9.9375C2.4375 6.315 5.3775 3.375 9 3.375C12.6225 3.375 15.5625 6.315 15.5625 9.9375Z" stroke="#898D95" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
	                              <path d="M9 6V9.75" stroke="#898D95" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
	                              <path d="M6.75 1.5H11.25" stroke="#898D95" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
	                           </svg>
	                        </span>
	                        <span class="tp-text-grey-7"><?php the_time(get_option('date_format')); ?> </span>
	                     </div>
	                     <h3 class="tp-ff-body fw-600 fs-24 ls-m-2 tp-text-theme-2 mb-15"><a class="underline-lwr" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	                     <?php if (!empty($blog_lawyer_excerpt)) { ?>
                         <p class="tp-text-grey-7 lh-26 mb-30"><?php echo wp_kses_post($blog_lawyer_excerpt);?></p>
                         <?php } ?>
	                     <a href="<?php the_permalink(); ?>" class="tp-btn-switch-animation ml-5 d-inline-block fw-500 tp-text-theme-2">
	                        <span class="d-flex align-items-center justify-content-center">
	                           <span class="btn-text"> 
		                           <?php if(isset($uncut_redux_demo['read_more'])){?>
                                    <?php echo wp_specialchars_decode(esc_attr($uncut_redux_demo['read_more']));?>
                                    <?php }else{?>
                                    <?php echo esc_html__( 'Read More', 'uncut' );?>
                                	<?php } ?>
		                       </span>
	                           <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                           <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
	                        </span> 
	                     </a>
	                  </div>
	               </div>
	           	   <?php } ?>
	               <?php endwhile; ?>
	               <?php if (!empty($settings['bottom_text'])): ?>
	               <div class="col-12">
	                  <div class="text-center pt-35">
	                     <p class="tp-ff-dmserif text-italic fs-20 tp-text-theme-2 d-flex justify-content-center">
	                     	<?php if (!empty($settings['icon_image']['url'])): ?>
	                        <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
	                        <?php endif; ?>
	                        <?php print wp_kses_post($settings['bottom_text']); ?>
	                     </p>
	                  </div>
	               </div>
	               <?php endif; ?>
	            </div>
	         </div>
	      </div>
	<?php
	}

}