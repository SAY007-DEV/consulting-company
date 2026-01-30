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
class BdevsPortfolioShowcase extends \Elementor\Widget_Base {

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
		return 'bdevs-portfolio-showcase';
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
		return __( 'Portfolio Showcase', 'bdevs-elementor' );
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
		return [ 'showcase-carousel-elementor' ];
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
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1'  => esc_html__( 'Carousel', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Grid', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
			'column_style',
			[
				'label'     => esc_html__( 'Column Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'1'  => esc_html__( '4 Columns', 'bdevs-elementor' ),
					'2' => esc_html__( '3 Columns', 'bdevs-elementor' ),
				],
				'default'   => '2',
				'condition' => [
                 'chose_style' => ['style_2']
            ],
			]
		);

	   $this->add_control(
	         'button_all',
	         [
	            'label'       => __( 'Button All', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default' => esc_html__( 'Show All', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_2']
	            ],
	         ]
	    );

	    $this->add_control(
			'post_number',
			[
				'label'     => esc_html__( 'Portfolio Count', 'bdevs-elementor' ),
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
		$wp_query = new \WP_Query(array('post_type' => 'PortfolioShowcase', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-hero-port-slider-area tp-bg-common-black">
         <div class="container-fluid">
             <div class="row">
                 <div class="swiper-container tp-hero-port-slide">
                     <div class="swiper-wrapper">
                     	<?php 
				                $args = new \WP_Query(array(   
				                            'post_type' => 'PortfolioShowcase', 
				                        ));  
				                while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
				            ?>
                        <div class="swiper-slide tp-portfolio-digi-wrap tp-hero-port-item tp-fade-up-hover p-relative bg-position" data-background="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>">
                           <div class="tp-portfolio-digi-content tp-round-10 text-center tp-bg-common-white">
                              <a href="<?php the_permalink(); ?>">
                                 <span class="tp-fade-up-15 fw-600 fs-22 ls-m-2 tp-text-common-black"><?php the_title(); ?></span>
                                 <span class="tp-fade-up-15 fw-500 ml-15 mr-15">-</span>
                                 <span class="tp-fade-up-10 fw-500">
	                                 <?php 
												$terms = get_the_terms( get_the_ID(), 'category3' );
												if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
												    $names = array();
												    foreach ( $terms as $term ) {
												        $names[] = esc_html( $term->name );
												    }
												    echo implode( ', ', $names );
												}
												?>
	                              </span>
                              </a>
                           </div>
                        </div>
                        <?php
							    	endwhile;
							    	wp_reset_postdata();
								?>
                     </div>
                     <span class="tp-hero-port-pagination"></span>
                 </div>
             </div>
         </div>
     </div>
     <?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
			var port_slider = new Swiper('.tp-hero-port-slide', {
				freemode: false,
		        autoplay: {
		            delay: 3000,
		            disableOnInteraction: false,
		        },
				mousewheel: {
					invert: true,
				  },
				keyboard: {
					enabled: true,
					onlyInViewport: true,
				},
				pagination: {
					el: ".tp-hero-port-pagination",
					dynamicBullets: true,
					clickable: true,
				},
				breakpoints: {
					'1400': {
						slidesPerView: 4,
					},
					'1200': {
						slidesPerView: 3,
					},
					'991': {
						slidesPerView: 2,
					},
					'576': {
						slidesPerView: 1,
					},
					'0': {
						slidesPerView: 1,
					},
				},
			});
		</script>
	  	<?php }  ?>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-portfolio-grid-area pt-150 pb-110">
         <div class="container">
            <div class="row">
               <div class="col-lg-12">
                  <div class="tp-portfolio-tab-btn-list masonary-menu mb-60 text-center">
                     <button class="tp-portfolio-digi-tab-btn active"  data-filter="*">
                        <?php print wp_kses_post($settings['button_all']); ?>                                                                          
                     </button>
                     <?php 
								$categories = get_terms('Type');   

								foreach( (array)$categories as $categorie ){

								    $cat_name = $categorie->name;
								    $cat_slug = $categorie->slug;
							?>
                    	<button class="tp-portfolio-digi-tab-btn" data-filter=".<?php echo esc_attr($cat_slug);?>">
                        <?php echo esc_attr($cat_name);?>
                    	</button>
                		<?php } ?>
                  </div>
               </div>
            </div>
            <div class="row grid">
            	<?php 
	                $args = new \WP_Query(array(   
	                            'post_type' => 'PortfolioShowcase', 
	                        ));  
	                while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
	                $cates = get_the_terms(get_the_ID(),'Type');

	                    $cate_name ='';

	                    $cate_slug = '';

	                    foreach((array)$cates as $cate){

	                        $cate_name .= $cate->name.'  ' ;

	                        $cate_slug .= $cate->slug .' '; 

	                } 
	            ?>
	            <?php $portfolioshowcase_excerpt = get_post_meta(get_the_ID(),'_cmb_portfolioshowcase_excerpt', true); ?>
	            <?php $portfolioshowcase_title = get_post_meta(get_the_ID(),'_cmb_portfolioshowcase_title', true); ?>
	            <?php $portfolio_showcase_image = get_post_meta(get_the_ID(),'_cmb_portfolio_showcase_image', true); ?>
	            <?php if( $column_style == '1' ): ?>
               <div class="col-lg-3 col-md-6 grid-item <?php echo esc_attr($cate_slug);?>">
               <?php elseif( $column_style == '2' ): ?>
               <div class="col-lg-4 col-md-6 grid-item <?php echo esc_attr($cate_slug);?>">
               <?php endif; ?>
                  <div class="tp-portfolio-digi-grid-item tp-img-hover tp-round-6 mb-40">
                  	<?php if (wp_get_attachment_url($portfolio_showcase_image) !='')  { ?>
                     <div class="fix tp-round-6 mb-20">
                        <a href="<?php the_permalink(); ?>"><img class="tp-img-hover-inner tp-round-6 w-100" src="<?php echo wp_get_attachment_url($portfolio_showcase_image);?>" alt="portfolio"></a>
                     </div>
                     <?php } ?>
                     <div class="ml-30 mr-30 pb-5">
                        <div class="d-flex fs-14 fw-500 ls-m-2 text-uppercase">
                           <?php 
									$terms = get_the_terms( get_the_ID(), 'category9' );
									if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
									    $count = count($terms);
									    $i = 0;
									    foreach ( $terms as $term ) {
									        $i++;
									        $name = esc_html( $term->name );
									        $class = ($i < $count) ? 'mr-5' : '';
									        $comma = ($i < $count) ? ',' : '';
									        echo '<span class="' . $class . '">' . $name . $comma . '</span>';
									    }
									}
									?>
                        </div>
                        <?php if (!empty($portfolioshowcase_title)) : ?>
                        <h3 class="fs-24 tp-ff-body mb-15"><a class="underline-black" href="<?php the_permalink(); ?>"><?php echo html_entity_decode(esc_attr($portfolioshowcase_title));?></a></h3>
                        <?php endif; ?>
                        <?php if (!empty($portfolioshowcase_excerpt)) : ?>
                        <p class="fs-14"><?php echo html_entity_decode(esc_attr($portfolioshowcase_excerpt));?></p>
                     	<?php endif; ?>
                     </div>
                  </div>
               </div>
               <?php
				    	endwhile;
				    	wp_reset_postdata();
					?>
            </div>
         </div>
      </div>
      <?php endif; ?>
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