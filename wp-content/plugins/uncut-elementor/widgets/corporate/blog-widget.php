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
class BdevsBlogCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-blog-corporate';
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
		return __( 'Blog Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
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
					'style_1' => esc_html__( 'Home Page', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Blog Pages', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label'       => __( 'Subtitle', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Subtitle', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_1']
                ],
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Title', 'bdevs-elementor'),
				'label_block' => true,
				'condition' => [
                    'chose_style' => ['style_1']
                ],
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
		<div class="tp-blog-area pt-140 pb-110">
	         <div class="container container-1230">
	            <div class="row">
	               <?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
	               <div class="col-lg-12">
	                  <div class="tp-blog-cpr-title mb-55" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])) : ?>
	                     <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-jakarta fs-58 fs-sm-45 lh-1 ls-m-4 tp-text-common-black-3"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <?php endif; ?>
	               <?php $i=0;
			            $args = new \WP_Query(array(   
			                        'post_type' => 'post', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $i++;
			            $uncut_redux_demo = get_option('redux_demo');
		          	?>
	               <div class="col-xl-4 col-lg-6 col-md-6" data-anime='{ "translateX": [<?php $i*(-50) + 100; ?>, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  <div class="tp-blog-cpr-item tp-round-10 tp-img-hover p-relative mb-30">
	                     	<?php 
								$categories = get_the_category();
								if ( ! empty( $categories ) ) {
									$links = array();
									foreach ( $categories as $category ) {
										$link = sprintf(
											'<a class="tp-blog-cpr-tag tp-ff-jakarta z-index-2 fw-600 tp-round-20 tp-bg-common-white d-inline-block fs-14 text-uppercase tp-text-common-black-3" href="%1$s">%2$s</a>',
											esc_url( get_category_link( $category->term_id ) ),
											esc_html( $category->name )
										);
										$links[] = $link;
									}
									echo implode( ', ', $links ); 
								}
							?>
                         <?php if( has_post_thumbnail() ) { ?>
	                     <div class="tp-blog-cpr-thumb tp-round-6 fix">
	                        <img class="w-100 tp-round-6 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="blog">
	                     </div>
	                     <?php }else{ ?>
	                     <div class="tp-blog-cpr-thumb tp-round-6 fix">
	                        <img class="w-100 tp-round-6 tp-img-hover-inner" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/blog/blog-1.jpg" alt="blog">
	                     </div>
	                     <?php } ?>
	                     <div class="tp-blog-cpr-content">
	                        <h3 class="tp-ff-jakarta fw-600 mb-30 fs-22 ls-m-2 lh-26 tp-text-common-black-3"><a href="<?php the_permalink(); ?>" class="underline-black"><?php the_title(); ?></a></h3>
	                        <div class="d-flex align-items-center justify-content-between">
	                           <div class="d-flex align-items-center">
	                              <?php echo get_avatar(get_the_author_meta('user_email'),$size='30', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=30' );?>
	                              <span class="tp-ff-jakarta fw-500 fs-14 tp-text-common-black-3"><?php the_author_posts_link(); ?></span>
	                           </div>
	                           <span class="tp-ff-jakarta fw-500 fs-14 tp-text-common-black-3"><i class="fa-regular fa-clock"></i> <?php the_time(get_option('date_format')); ?></span>
	                        </div>
	                     </div>
	                  </div>
	               </div>
	               <?php endwhile; ?>
	            </div> 
	         </div>
	      </div>
	      <?php elseif( $chose_style == 'style_2' ): ?>
	      <div class="tp-blog-area pt-140 pb-140">
	         <div class="container container-1230">
	            <div class="row" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	            	<?php
						$paged = (get_query_var('paged')) ? get_query_var('paged') : ((get_query_var('page')) ? get_query_var('page') : 1);

						$query = new \WP_Query(array(
						    'post_type'      => 'post',
						    'posts_per_page' => 6,
						    'paged'          => $paged,
						));

						$i = 0;
						if ($query->have_posts()) :
						    while ($query->have_posts()) : $query->the_post();
					        $i++;
					        $uncut_redux_demo = get_option('redux_demo');
					?>
	               <div class="col-xl-4 col-lg-6 col-md-6">
	                  <div class="tp-blog-cpr-item tp-round-10 tp-img-hover p-relative mb-40">
	                     	<?php 
								$categories = get_the_category();
								if ( ! empty( $categories ) ) {
									$links = array();
									foreach ( $categories as $category ) {
										$link = sprintf(
											'<a class="tp-blog-cpr-tag tp-ff-jakarta z-index-2 fw-600 tp-round-20 tp-bg-common-white d-inline-block fs-14 text-uppercase tp-text-common-black-3" href="%1$s">%2$s</a>',
											esc_url( get_category_link( $category->term_id ) ),
											esc_html( $category->name )
										);
										$links[] = $link;
									}
									echo implode( ', ', $links ); 
								}
							?>
	                     <?php if( has_post_thumbnail() ) { ?>
	                     <div class="tp-blog-cpr-thumb tp-round-6 fix">
	                        <img class="w-100 tp-round-6 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="blog">
	                     </div>
	                     <?php }else{ ?>
	                     <div class="tp-blog-cpr-thumb tp-round-6 fix">
	                        <img class="w-100 tp-round-6 tp-img-hover-inner" src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/corporate/blog/blog-1.jpg" alt="blog">
	                     </div>
	                     <?php } ?>
	                     <div class="tp-blog-cpr-content">
	                        <h3 class="tp-ff-jakarta fw-600 mb-30 fs-22 ls-m-2 lh-26 tp-text-common-black-3"><a href="<?php the_permalink(); ?>" class="underline-black"><?php the_title(); ?></a></h3>
	                        <div class="d-flex align-items-center justify-content-between">
	                           <div class="d-flex align-items-center">
	                              <?php echo get_avatar(get_the_author_meta('user_email'),$size='30', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=30' );?>
	                              <span class="tp-ff-jakarta fw-500 fs-14 tp-text-common-black-3"><?php the_author_posts_link(); ?></span>
	                           </div>
	                           <span class="tp-ff-jakarta fw-500 fs-14 tp-text-common-black-3"><i class="fa-regular fa-clock"></i> <?php the_time(get_option('date_format')); ?></span>
	                        </div>
	                     </div>
	                  </div>
	               </div>
	               <?php
					    endwhile;
					    wp_reset_postdata();
					endif;
					?>
	               <div class="col-12">
	                  <div class="tp-pagenation text-center mt-25">
	                     <nav>
	                        <?php
					            $pagination = array(
					                'base'      => str_replace(999999999, '%#%', get_pagenum_link(999999999)),
					                'format'    => '',
					                'current'   => max(1, get_query_var('paged')),
					                'total'     => $query->max_num_pages,
					                'prev_text' => wp_specialchars_decode('<i class="fa-sharp fa-solid fa-arrow-left-long"></i> Prev',ENT_QUOTES),
	                                'next_text' => wp_specialchars_decode('Next <i class="fa-sharp fa-solid fa-arrow-right-long"></i>',ENT_QUOTES),
					                'type'      => 'list',
					                'end_size'  => 3,
					                'mid_size'  => 3,
					            );

					            $paginate_links = paginate_links($pagination);
					            if ($paginate_links) {
					                echo str_replace("<ul class='page-numbers'>", '<ul class="pagination list-wrap">', $paginate_links);
					            }
				            ?> 
	                     </nav>
	                  </div>
	               </div>
	            </div> 
	         </div>
	      </div>
	      <?php endif; ?>
	<?php
	}

}