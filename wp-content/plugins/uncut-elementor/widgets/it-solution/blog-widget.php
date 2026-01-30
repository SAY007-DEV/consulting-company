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
class BdevsBlogITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-blog-it-solution';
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
		return __( 'Blog IT Solution', 'bdevs-elementor' );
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
		return [ 'it-solution-elementor' ];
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-blog-area pt-100 pb-110">
            <div class="container container-1230">
               <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
            	  <?php $i=0;
			            $args = new \WP_Query(array(   
			                        'post_type' => 'post', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $i++;
			            $uncut_redux_demo = get_option('redux_demo');
		          	?>
		          	<?php $featured_image_6 = get_post_meta(get_the_ID(),'_cmb_featured_image_6', true); ?>
		          	<?php $blog_it_excerpt = get_post_meta(get_the_ID(),'_cmb_blog_it_excerpt', true); ?>
                  <div class="col-xl-4 col-lg-6">
                     <div class="tp-blog-it-item tp-img-hover mb-30">
                        <div class="row">
                           <?php if (wp_get_attachment_url($featured_image_6) !='')  { ?>
                           <div class="col-lg-6 col-md-6 col-sm-6">
                              <div class="tp-blog-it-thumb tp-round-4 fix">
                                 <a href="<?php the_permalink(); ?>"><img class="tp-round-4 tp-img-hover-inner fix w-100" src="<?php echo wp_get_attachment_url($featured_image_6);?>" alt="blog"></a>
                              </div>
                           </div>
                           <?php }else{?>
                           <div class="col-lg-6 col-md-6 col-sm-6">
                              <div class="tp-blog-it-thumb tp-round-4 fix">
                                 <a href="<?php the_permalink(); ?>"><img class="tp-round-4 tp-img-hover-inner fix w-100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/it-solution/blog/blog.jpg" alt="blog"></a>
                              </div>
                           </div>
                           <?php } ?>
                           <div class="col-lg-6 col-md-6 col-sm-6">
                              <div class="tp-blog-it-content p-relative h-100">
	                                 <?php 
										$categories = get_the_category();
										if ( ! empty( $categories ) ) {
											$links = array();
											foreach ( $categories as $category ) {
												$link = sprintf(
													'<a class="tp-blog-it-tag mb-20 tp-ff-inter fw-500 fs-14 tp-text-theme-4 d-inline-block tp-round-4 lh-1" href="%1$s">%2$s</a>',
													esc_url( get_category_link( $category->term_id ) ),
													esc_html( $category->name )
												);
												$links[] = $link;
											}
											echo implode( ', ', $links ); 
										}
										?>
                                 <h3 class="tp-ff-grotesk fs-20 ls-m-2 tp-text-common-black"><a href="<?php the_permalink(); ?>" class="underline-black"><?php the_title(); ?></a></h3>
                                 <?php if (!empty($blog_it_excerpt)) { ?>
			                        <p class="tp-ff-inter tp-text-grey-4 lh-22"><?php echo wp_kses_post($blog_it_excerpt);?></p>
			                        <?php } ?>
                                 <a class="tp-blog-it-btn" href="<?php the_permalink(); ?>">
                                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M6.36397 19.0923L19.0919 6.36436" stroke="#00B956" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                       <path d="M6.36397 6.36377H19.0919V19.0917" stroke="#00B956" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php endwhile; ?>
               </div>
            </div>
         </div>
         <?php elseif( $chose_style == 'style_2' ): ?>
         <div class="tp-blog-area tp-bg-common-conifer pt-140 pb-140">
	         <div class="container container-1230">
	            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	            	<?php $i=0;
			            $args = new \WP_Query(array(   
			                        'post_type' => 'post', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $i++;
			            $uncut_redux_demo = get_option('redux_demo');
		          	?>
		          	<?php $featured_image_7 = get_post_meta(get_the_ID(),'_cmb_featured_image_7', true); ?>
	               <div class="col-xl-4 col-lg-6 col-md-6">
	                  <div class="tp-blog-it-2-item tp-round-4 tp-transition tp-img-hover hover-bg-white mb-30">
	                  	<?php if (wp_get_attachment_url($featured_image_7) !='')  { ?>
	                     <div class="thumb tp-round-4 mb-25 fix p-relative">
	                        <a href="<?php the_permalink(); ?>"><img class="w-100 tp-round-4 tp-img-hover-inner" src="<?php echo wp_get_attachment_url($featured_image_7);?>" alt=""></a>
	                     </div>
	                     <?php } ?>
	                     <div class="tp-blog-it-content mb-25 p-relative h-100">
	                        <div>
	                           <?php 
											$categories = get_the_category();
											if ( ! empty( $categories ) ) {
												$links = array();
												foreach ( $categories as $category ) {
													$link = sprintf(
														'<a class="tp-blog-it-tag mb-10 hover-text-white hover-bg-theme-4 tp-ff-inter fw-500 fs-12 tp-text-grey-4 ls-m-2 d-inline-block tp-round-4 lh-1" href="%1$s">%2$s</a>',
														esc_url( get_category_link( $category->term_id ) ),
														esc_html( $category->name )
													);
													$links[] = $link;
												}
												echo implode( ', ', $links ); 
											}
										?>
	                        </div>
	                        <h3 class="tp-ff-grotesk fs-20 lh-28 fw-600 ls-m-2 tp-text-common-black"><a href="<?php the_permalink(); ?>" class="underline-black"><?php the_title(); ?></a></h3>
	                     </div>
	                     <div class="d-flex justify-content-between align-items-center">
	                        <div class="d-flex align-items-center mr-20">
	                           <?php echo get_avatar(get_the_author_meta('user_email'),$size='40', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=40' );?>
	                           <div>
	                              <span class="tp-ff-inter d-block fw-600 fs-15 tp-text-common-black lh-1"><?php the_author_posts_link(); ?></span>
	                              <span class="lh-1 fs-14 tp-text-grey-4"><?php the_time(get_option('date_format')); ?></span>
	                           </div>
	                        </div>
	                        <span class="tp-ff-inter fs-14 tp-text-grey-4">
	                           <svg width="16" height="14" class="mb3" viewBox="0 0 16 14" fill="none" xmlns="http://www.w3.org/2000/svg">
	                              <path d="M10.6915 7.00397C10.6915 8.43962 9.53142 9.59974 8.09577 9.59974C6.66012 9.59974 5.5 8.43962 5.5 7.00397C5.5 5.56832 6.66012 4.4082 8.09577 4.4082C9.53142 4.4082 10.6915 5.56832 10.6915 7.00397Z" stroke="#5E566A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
	                              <path d="M8.09486 13C10.6544 13 13.0399 11.4918 14.7003 8.88157C15.3529 7.85921 15.3529 6.14078 14.7003 5.11843C13.0399 2.50816 10.6544 1 8.09486 1C5.53535 1 3.14985 2.50816 1.48943 5.11843C0.836858 6.14078 0.836858 7.85921 1.48943 8.88157C3.14985 11.4918 5.53535 13 8.09486 13Z" stroke="#5E566A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
	                           </svg>
	                           <?php echo uncut_get_post_views(get_the_ID()); ?>
	                        </span>
	                     </div>
	                  </div>
	               </div>
	               <?php endwhile; ?>
	            </div>
	         </div>
	      </div>
         <?php endif; ?>
	<?php
	}

}