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
class BdevsPortfolio2ITSolution extends \Elementor\Widget_Base {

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
		return 'bdevs-portfolio2-it-solution';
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
		return __( 'Portfolio IT Solution', 'bdevs-elementor' );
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
		return [ 'it-solution-elementor' ];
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
         	'description',
         	[
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your short description here.', 'bdevs-elementor'),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
         	]
      	);

		$this->add_control(
	        'btn_text',
	        [
	            'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button', 'bdevs-elementor' ),
	            'label_block' => true,
	            'condition' => [
	                 'chose_style' => ['style_1']
	            ],
	        ]
	   	);

	   	$this->add_control(
	         'btn_link',
	         [
	            'label'       => __( 'Button Link', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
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
		$wp_query = new \WP_Query(array('post_type' => 'PortfolioITSolution', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-portfolio-area pt-135 pb-160">
			<?php if (!empty($settings['subtitle']) || !empty($settings['title']) || !empty($settings['description']) || !empty($settings['btn_text'])) : ?>
            <div class="container container-1230">
               <div class="row gx-24 align-items-end mb-25" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  <div class="col-lg-5">
                     <div class="tp-section-title-wrap mb-30">
                     	<?php if (!empty($settings['subtitle'])) : ?>
                        <span class="mb-15 d-inline-block tp-text-theme-4 fw-600 fs-16 ls-2 tp-ff-inter"><?php print wp_kses_post($settings['subtitle']); ?> </span>
                        <?php endif; ?>
                        <h2 class="tp-ff-grotesk fs-50 fs-lg-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-black"><?php print wp_kses_post($settings['title']); ?></h2>
                     </div>
                  </div>
                  <?php if (!empty($settings['description'])) : ?>
                  <div class="col-lg-4">
                     <div class="tp-section-it-para mb-30 ml-40">      
                        <p class="tp-text-grey-4 fs-17 ls-m-0 lh-26"><?php print wp_kses_post($settings['description']); ?></p>
                     </div>
                  </div>
                  <?php endif; ?>
                  <?php if (!empty($settings['btn_text'])) : ?>
                  <div class="col-lg-3">
                     <div class="tp-portfolio-it-btn text-end mb-30">
                        <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text tp-btn-it-border-2 fs-16 hover-bg-theme-4 p-relative tp-round-4 d-inline-block hover-text-white tp-text-common-black fw-500 tp-ff-grotesk ls-m-2 lh-26">
                           <span class="tp-btn-it-xl">
                              <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
                           </span>
                        </a>
                     </div>
                  </div>
                  <?php endif; ?>
               </div>
            </div>
            <?php endif; ?>
            <div class="container-fluid container-1630">
               <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [30, 0], "rotateX":[30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
               		<?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'PortfolioITSolution', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		         	?>
	                <div class="col-xl-3 col-lg-6 col-md-6">
	                    <div class="tp-portfolio-it-item tp-transition tp-round-10 p-relative tp-img-hover  mb-30">
	                    	<?php if( has_post_thumbnail() ) { ?>
	                        <div class="tp-portfolio-it-thumb fix tp-round-10">
	                           <img class="tp-round-10 tp-img-hover-inner-up w-100" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
	                        </div>
	                        <?php } ?>
	                        <div class="tp-portfolio-it-content p-absolute">
	                          <div>
	                           <span class="tp-portfolio-it-cetagory tp-bg-theme-4 tp-ff-grotesk fw-500 fs-16 ls-m-2 tp-text-common-white d-inline-block">
		                           	<?php 
												$terms = get_the_terms( get_the_ID(), 'category8' );
												if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
												    $names = array();
												    foreach ( $terms as $term ) {
												        $names[] = esc_html( $term->name );
												    }
												    echo implode( ', ', $names );
												}
												?>
		                       </span>
	                          </div>
	                           <span class="tp-portfolio-it-title tp-bg-common-white tp-ff-grotesk fw-500 fs-22 ls-m-2 tp-text-common-black d-inline-block"><a href="<?php the_permalink(); ?>" class="hover-text-theme-4"><?php the_title(); ?></a></span>
	                        </div>
	                    </div>
	                </div>
	                <?php endwhile; wp_reset_postdata(); ?>
               </div>
            </div>
        </div>
        <?php elseif( $chose_style == 'style_2' ): ?>
        <div class="tp-portfolio-grid-area tp-portfolio-it-grid pt-145 pb-110">
        <div class="container container-1230">
           <div class="row gx-24">
              <div class="col-lg-12">
                 <div class="tp-portfolio-tab-btn-list masonary-menu mb-30 text-center">
                    <button class="tp-portfolio-digi-tab-btn active"  data-filter="*">
                       <?php print wp_kses_post($settings['button_all']); ?>                                                                          
                    </button>
                    <?php 
					$categories = get_terms('Type88');   

					foreach( (array)$categories as $categorie ){

					    $cat_name = $categorie->name;
					    $cat_slug = $categorie->slug;
					    $cat_count = $categorie->count; 
					?>
                    <button class="tp-portfolio-digi-tab-btn" data-filter=".<?php echo esc_attr($cat_slug);?>">
                        <?php echo esc_attr($cat_name);?>
                       <span class="count"><?php echo esc_html($cat_count); ?></span>
                    </button>
                	<?php } ?>
                 </div>
              </div>
           </div>
           <div class="row grid">
           		<?php 
	                $args = new \WP_Query(array(   
	                            'post_type' => 'PortfolioITSolution', 
	                        ));  
	                while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
	                $cates = get_the_terms(get_the_ID(),'Type88');

	                    $cate_name ='';

	                    $cate_slug = '';

	                    foreach((array)$cates as $cate){

	                        $cate_name .= $cate->name.'  ' ;

	                        $cate_slug .= $cate->slug .' '; 

	                } 
	            ?>
                <div class="col-lg-4 col-md-6 grid-item <?php echo esc_attr($cate_slug);?>">
                    <div class="tp-portfolio-it-item tp-transition tp-round-10 p-relative tp-img-hover  mb-30">
                        <div class="tp-portfolio-it-thumb fix tp-round-10 p-relative">
                        	<?php if( has_post_thumbnail() ) { ?>
	                        <a href="<?php the_permalink(); ?>">
	                           <img class="tp-round-10 tp-img-hover-inner-up w-100" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
	                        </a>
	                        <?php } ?>
                           <div class="tp-portfolio-it-grid-popup">
                              <a href="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" class="popup-image">
                                 <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.1667 8.33341H0.833333C0.377778 8.33341 0 7.95564 0 7.50008C0 7.04453 0.377778 6.66675 0.833333 6.66675H14.1667C14.6222 6.66675 15 7.04453 15 7.50008C15 7.95564 14.6222 8.33341 14.1667 8.33341Z" fill="currentColor"/>
                                    <path d="M7.4974 15C7.04184 15 6.66406 14.6222 6.66406 14.1667V0.833333C6.66406 0.377778 7.04184 0 7.4974 0C7.95295 0 8.33073 0.377778 8.33073 0.833333V14.1667C8.33073 14.6222 7.95295 15 7.4974 15Z" fill="currentColor"/>
                                 </svg>                                    
                              </a>
                           </div>
                        </div>
                        <div class="tp-portfolio-it-content p-absolute">
                          <div>
                           <span class="tp-portfolio-it-cetagory tp-bg-theme-4 tp-ff-grotesk fw-500 fs-16 ls-m-2 tp-text-common-white d-inline-block">
	                           <?php 
								$terms = get_the_terms( get_the_ID(), 'category8' );
								if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
								    $names = array();
								    foreach ( $terms as $term ) {
								        $names[] = esc_html( $term->name );
								    }
								    echo implode( ', ', $names );
								}
								?>
	                       </span>
                          </div>
                           <span class="tp-portfolio-it-title tp-bg-common-white tp-ff-grotesk fw-500 fs-22 ls-m-2 tp-text-common-black d-inline-block"><a href="<?php the_permalink(); ?>" class="hover-text-theme-4"><?php the_title(); ?></a></span>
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