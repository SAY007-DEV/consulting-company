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
class BdevsServicesLawyer extends \Elementor\Widget_Base {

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
		return 'bdevs-service-lawyer';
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
		return __( 'Services Lawyer', 'bdevs-elementor' );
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
		return 'eicon-site-identity';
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
		return [ 'lawyer-elementor' ];
	}

	public function get_keywords() {
		return [ 'services' ];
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
				'label' => esc_html__( 'Services', 'bdevs-elementor' ),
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
           'btn_text',
           [
               'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Button', 'bdevs-elementor' ),
               'label_block' => true,
           ]
       );

		$this->add_control(
			'post_number',
			[
				'label'     => esc_html__( 'Service Count', 'bdevs-elementor' ),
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
		$wp_query = new \WP_Query(array('post_type' => 'PractiseLawyer', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-work-area tp-bg-grey-8 pt-135 pb-115">
         <div class="container container-1230">
         	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
            <div class="row gx-24">
               <div class="col-12">
                  <div class="tp-work-lwr-title-wrap text-center mb-60" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="fw-600 tp-text-common-apricot mb-20 lh-1"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-dmserif tp-text-theme-2 fs-50 fw-400 ls-m-1 mb-20"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
            <?php endif; ?>
            <div class="row gx-0 tp-work-lwr-border"  data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
            	<?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'PractiseLawyer', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		         ?>
		         <?php $practise_lawyer_featured_image_2 = get_post_meta(get_the_ID(),'_cmb_practise_lawyer_featured_image_2', true); ?>
		         <?php $practise_lawyer_excerpt = get_post_meta(get_the_ID(),'_cmb_practise_lawyer_excerpt', true); ?>
               <div class="col-lg-4 col-md-6">
                  <div class="tp-work-lwr-item tp-img-hover mb-30">
                  	<?php if (wp_get_attachment_url($practise_lawyer_featured_image_2) !='')  { ?>
                     <div class="fix tp-round-6 mb-25">
                        <a href="<?php the_permalink(); ?>"><img class="w-100 tp-round-6 tp-img-hover-inner-up" src="<?php echo wp_get_attachment_url($practise_lawyer_featured_image_2);?>" alt="work"></a>
                     </div>
                     <?php } ?>
                     <div class="tp-work-lwr-conent">
                        <h4 class="tp-ff-dmserif fw-400 fs-26 tp-text-theme-2"><a class="underline-lwr" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                        <?php if (!empty($practise_lawyer_excerpt)) { ?>
                        <p class="tp-text-grey-7 mb-30"><?php echo html_entity_decode(esc_attr($practise_lawyer_excerpt));?></p>
                        <?php } ?>
                        <?php if (!empty($settings['btn_text'])) : ?>
                        <a href="<?php the_permalink(); ?>" class="tp-btn-switch-animation ml-5 d-inline-block fw-500 tp-text-theme-2">
                           <span class="d-flex align-items-center justify-content-center">
                              <span class="btn-text"> <?php print wp_kses_post($settings['btn_text']); ?></span>
                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                           </span> 
                        </a>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <?php endwhile; ?>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-service-area pt-140 pb-80">
        <div class="container container-1230">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                		<?php 
				            $args = new \WP_Query(array(   
				                        'post_type' => 'PractiseLawyer', 
				                    ));  
				            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
				            $uncut_redux_demo = get_option('redux_demo');
			         	?>
			         	<?php $practise_icon_image = get_post_meta(get_the_ID(),'_cmb_practise_icon_image', true); ?>
		         		<?php $practise_lawyer_excerpt = get_post_meta(get_the_ID(),'_cmb_practise_lawyer_excerpt', true); ?>
                    	<div class="tp-service-lwr-2-wrap mb-60 tp-img-hover top-sticky">
                    		<?php if( has_post_thumbnail() ) { ?>
                        <div class="fix tp-round-10">
                            <a href="<?php the_permalink(); ?>"><img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="service"></a>
                        </div>
                        <?php } ?>
                        <div class="tp-service-lwr-2-content p-absolute d-flex">
                        	 <?php if (wp_get_attachment_url($practise_icon_image) !='')  { ?>
                            <span class="mr-30">
                                <img src="<?php echo wp_get_attachment_url($practise_icon_image);?>" alt="">
                            </span>
                            <?php } ?>
                            <div>
                                <h3 class="tp-ff-dmserif fw-400 fs-26 ls-m-1 tp-text-common-white"><a class="underline-white" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <?php if (!empty($practise_lawyer_excerpt)) { ?>
                                <p class="tp-text-grey-5 mb-20"><?php echo html_entity_decode(esc_attr($practise_lawyer_excerpt));?></p>
                                <?php } ?>
                                <a href="<?php the_permalink(); ?>" class="tp-btn-switch-animation ml-5 d-inline-block fw-500 tp-text-common-white hover-text-white">
                                    <span class="d-flex align-items-center justify-content-center">
                                        <span class="btn-text"><?php print wp_kses_post($settings['btn_text']); ?></span>
                                        <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                                        <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                                    </span> 
                                </a>
                            </div>
                        </div>
                    	</div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
      </div>
      <?php endif; ?>
      <?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
				var slider = new Swiper('.tp-service-salon-slide', {
					slidesPerView: 1,
					speed: 700,
					spaceBetween: 24,
					loop: true,
					navigation: {
						nextEl: ".tp-service-salon-next",
						prevEl: ".tp-service-salon-prev",
					},
					autoplay: {
						delay: 4000,
					  },
					breakpoints: {
						'1400': {
							slidesPerView: 3,
						},
						'1200': {
							slidesPerView: 3,
						},
						'991': {
							slidesPerView: 2,
						},
						'768': {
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
      
	<?php
	}

}