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
class BdevsPortfolio2Digital extends \Elementor\Widget_Base {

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
		return 'bdevs-portfolio2-digital';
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
		return __( 'Portfolio Digital', 'bdevs-elementor' );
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
		return [ 'digital-elementor' ];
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
					'style_1'  => esc_html__( 'Style 1', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Style 2', 'bdevs-elementor' ),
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
	         'button_all',
	         [
	            'label'       => __( 'Button All', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXT,
	            'default' => esc_html__( 'All', 'bdevs-elementor' ),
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
				'default'   => '6',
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
		$wp_query = new \WP_Query(array('post_type' => 'PortfolioDigital', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-portfolio-area tp-whitest-bg pt-150 pb-120">
         <div class="container">
         	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])): ?>
            <div class="row">
               <div class="col-lg-12">
                  <div class="text-center mb-60" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])): ?>
                     <span class="tp-digi-section-subtitle mb-25 fw-600 tp-text-common-black"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])): ?>
                     <h2 class="lh-1 fs-60 fs-lg-45"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                  </div>                                                   
               </div>
            </div>
         	<?php endif; ?>
            <div class="row" data-anime='{ "el": "childs", "translateY": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
            	<?php 
	                $args = new \WP_Query(array(   
	                            'post_type' => 'PortfolioDigital', 
	                        ));  
	                while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
	            ?>
	            <?php if( $column_style == '1' ): ?>
               <div class="col-xl-3 col-lg-6 col-md-6">
               <?php elseif( $column_style == '2' ): ?>
               <div class="col-xl-4 col-lg-6 col-md-6">
               <?php endif; ?>
                  <div class="tp-portfolio-digi-wrap tp-fade-up-hover fix tp-img-hover p-relative tp-round-10 mb-30">
                  	<?php if( has_post_thumbnail() ) { ?>
                     <a class="fix" href="<?php the_permalink(); ?>">
                        <img class="w-100 tp-round-10 tp-img-hover-inner-up" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
                     </a>
                     <?php } ?>
                     <div class="tp-portfolio-digi-content tp-round-10 text-center tp-bg-common-white">
                        <a href="<?php the_permalink(); ?>">
                           <span class="tp-fade-up-15 fw-600 fs-22 ls-m-2 tp-text-common-black"><?php the_title(); ?></span>
                           <span class="tp-fade-up-15 fw-500 ml-15 mr-15">-</span>
                           <span class="tp-fade-up-10 fw-500">
                           	<?php 
										$terms = get_the_terms( get_the_ID(), 'category9' );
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
               </div>
               <?php
				    	endwhile;
				    	wp_reset_postdata();
					?>
            </div>
         </div>
      </div>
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
								$categories = get_terms('Type88');   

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
	                            'post_type' => 'PortfolioDigital', 
	                        ));  
	                while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
	                $cates = get_the_terms(get_the_ID(),'Type99');

	                    $cate_name ='';

	                    $cate_slug = '';

	                    foreach((array)$cates as $cate){

	                        $cate_name .= $cate->name.'  ' ;

	                        $cate_slug .= $cate->slug .' '; 

	                } 
	            ?>
	            <?php $portfoliodigital_excerpt = get_post_meta(get_the_ID(),'_cmb_portfoliodigital_excerpt', true); ?>
	            <?php if( $column_style == '1' ): ?>
               <div class="col-lg-3 col-md-6 grid-item <?php echo esc_attr($cate_slug);?>">
               <?php elseif( $column_style == '2' ): ?>
               <div class="col-lg-4 col-md-6 grid-item <?php echo esc_attr($cate_slug);?>">
               <?php endif; ?>
                  <div class="tp-portfolio-digi-grid-item tp-img-hover tp-round-6 mb-40">
                  	<?php if( has_post_thumbnail() ) { ?>
                  	<div class="fix tp-round-6 mb-20">
                        <a href="<?php the_permalink(); ?>"><img class="tp-img-hover-inner tp-round-6 w-100" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt=""></a>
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
                        <h3 class="fs-24 tp-ff-body mb-15"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <?php if (!empty($portfoliodigital_excerpt)) : ?>
                        <p class="fs-14"><?php echo html_entity_decode(esc_attr($portfoliodigital_excerpt));?></p>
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
		</script>
	  	<?php }  ?>
	<?php
	}

}