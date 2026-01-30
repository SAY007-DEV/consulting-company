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
class BdevsBlogCharity extends \Elementor\Widget_Base {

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
		return 'bdevs-blog-charity';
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
		return __( 'Blog Charity', 'bdevs-elementor' );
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
		return [ 'charity-elementor' ];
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
		<div class="tp-blog-area tp-blog-crt-spacing bg-position p-relative pt-185 pb-100" data-background="<?php echo esc_url($settings['bg_image']['url']); ?>"> 
			 <?php if (!empty($settings['shape_image_1']['url'])): ?>
	         <img class="tp-blog-crt-shape p-absolute" src="<?php echo esc_url($settings['shape_image_1']['url']); ?>" alt="">
	         <?php endif; ?>
	         <?php if (!empty($settings['shape_image_2']['url'])): ?>
	         <img class="tp-blog-crt-shape-2 p-absolute" data-parallax='{"y": 300, "smoothness": 30}' src="<?php echo esc_url($settings['shape_image_2']['url']); ?>" alt="">
	         <?php endif; ?>
	         <?php if (!empty($settings['shape_image_3']['url'])): ?>
	         <img class="tp-blog-crt-shape-3 p-absolute" src="<?php echo esc_url($settings['shape_image_3']['url']); ?>" alt="">
	         <?php endif; ?>
	         <div class="container container-1230">
	            <div class="row gx-24">
	               <div class="col-lg-12">
	                  <div class="mb-55 tp-service-section-title text-center">
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="tp-ff-open fw-600 fs-18 tp-text-theme-4 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <h2 class="tp-ff-libre fs-40 ls-m-1 tp-text-common-black-2"><?php print wp_kses_post($settings['title']); ?>
	                     	<?php if (!empty($settings['text_underline'])): ?>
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
	            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
	            	<?php $i=0;
			            $args = new \WP_Query(array(   
			                        'post_type' => 'post', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $i++;
			            $uncut_redux_demo = get_option('redux_demo');
		          	?>
		          	<?php $featured_image_5 = get_post_meta(get_the_ID(),'_cmb_featured_image_5', true); ?>
		          	<?php $blog_charity_excerpt = get_post_meta(get_the_ID(),'_cmb_blog_charity_excerpt', true); ?>
	               <div class="col-lg-4 col-md-6">
	                  <div class="tp-blog-crt-wrap tp-img-hover mb-30">
	                     <div class="tp-blog-crt-thumb fix tp-round-6 mb-35 p-relative">
                        	<?php if (wp_get_attachment_url($featured_image_5) !='')  { ?>
                        	<img class="tp-round-6 tp-img-hover-inner-up w-100" src="<?php echo wp_get_attachment_url($featured_image_5);?>" alt="">
                        	<?php }else{?>
                        	<img class="tp-round-6 tp-img-hover-inner-up w-100" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/charity/blog/thumb.jpg" alt="">
                        	<?php } ?>
		                        <?php 
								$categories = get_the_category();
								if ( ! empty( $categories ) ) {
									$links = array();
									foreach ( $categories as $category ) {
										$link = sprintf(
											'<a class="tp-blog-crt-cetagory z-index-10 tp-transition tp-bg-common-yellow p-absolute tp-round-4 tp-ff-open fw-600 fs-14 d-inline-block ls-m-1 tp-text-common-black-2" href="%1$s">%2$s</a>',
											esc_url( get_category_link( $category->term_id ) ),
											esc_html( $category->name )
										);
										$links[] = $link;
									}
									echo implode( ', ', $links ); 
								}
								?>
	                     </div>
	                     <div>
	                        <h3 class="tp-ff-libre fs-20 ls-m-2 tp-text-common-black-2 lh-26 mb-15"><a class="underline-black" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	                        <?php if (!empty($blog_charity_excerpt)) { ?>
                         	<p class="tp-ff-open tp-text-grey-4 lh-26 ls-0"><?php echo wp_kses_post($blog_charity_excerpt);?></p>
                         	<?php } ?>
	                     </div>
	                  </div>
	               </div>
	               <?php endwhile; ?>
	            </div>
	         </div>
	      </div>
	      <?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
			$("[data-background").each(function () {
				$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
			});
		</script>
	  	<?php }  ?>
	<?php
	}

}