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
class BdevsTeamCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-team-corporate';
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
		return __( 'Team Corporate', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Team teamcorporate widget icon.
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
	 * Retrieve the list of categories the Bdevs Team teamcorporate widget belongs to.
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
         'title',
         [
            'label'       => __( 'Title', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Title', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

      $this->add_control(
         'btn_text',
         [
            'label'       => __( 'Button Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('View', 'bdevs-elementor'),
            'label_block' => true,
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
		$wp_query = new \WP_Query(array('post_type' => 'TeamCorporate', 'posts_per_page' => $settings['post_number'],'orderby' => $settings['orderby'], 'order' => $settings['orderpost'],));
		extract($settings);
		?>
		<div class="tp-team-area pb-95">
         <div class="container container-1230">
         	<?php if (!empty($settings['title'])): ?>
            <div class="row">
               <div class="col-12">
                  <div class="text-center mb-60"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="tp-ff-jakarta fs-60 fs-lg-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-black-3"><?php print wp_kses_post($settings['title']); ?></h2>
                  </div>
               </div>
            </div>
            <?php endif; ?>  
            <div class="row" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 150, "easing": "easeOutQuad" }'>
               <?php 
			            $args = new \WP_Query(array(   
			                        'post_type' => 'TeamCorporate', 
			                    ));  
			            while ($wp_query -> have_posts()) : $wp_query -> the_post(); 
			            $uncut_redux_demo = get_option('redux_demo');
		         ?>
		         <?php $teamcorporate_facebook = get_post_meta(get_the_ID(),'_cmb_teamcorporate_facebook', true); ?>
					<?php $teamcorporate_linkedin = get_post_meta(get_the_ID(),'_cmb_teamcorporate_linkedin', true); ?>
					<?php $teamcorporate_vimeo = get_post_meta(get_the_ID(),'_cmb_teamcorporate_vimeo', true); ?>
					<?php $teamcorporate_x = get_post_meta(get_the_ID(),'_cmb_teamcorporate_x', true); ?>
					<?php $teamcorporate_job = get_post_meta(get_the_ID(),'_cmb_teamcorporate_job', true); ?>
					<?php if( $chose_style == 'style_1' ): ?>
               <div class="col-lg-3 col-md-6 col-sm-6">
               <?php elseif( $chose_style == 'style_2' ): ?>
               <div class="col-lg-4 col-md-6 col-sm-6">
               <?php elseif( $chose_style == 'style_3' ): ?>
               <div class="col-lg-6 col-md-6 col-sm-6">
               <?php endif; ?>
                  <div class="tp-team-cpr-thumb mb-30 tp-fade-up-hover fix tp-img-hover mb-30">
                     <div class="tp-team-cpr-inner fix mb-20 tp-round-10 p-relative">
                     	<?php if( has_post_thumbnail() ) { ?>
                        <img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="team">
                        <?php } ?>
                        <div class="tp-team-cpr-social d-flex align-items-center justify-content-between">
                        	<?php if (!empty($settings['btn_text'])): ?>
                        	<a class="tp-team-cpr-link tp-fade-up-15 tp-ff-manrope fw-700 fs-12 text-uppercase text-white" href="<?php the_permalink(); ?>"><?php print wp_kses_post($settings['btn_text']); ?> <i class="fa-regular fa-arrow-up-right"></i></a>
                        	<?php endif; ?>
                        	<?php if (!empty($teamcorporate_facebook)) : ?>
                           <a class="tp-team-cpr-link-2 tp-fade-up-10" href="<?php echo esc_url($teamcorporate_facebook); ?>"><i class="fa-brands fa-facebook-f"></i></a>
                           <?php endif; ?>
                        </div>
                     </div>
                     <div class="tp-team-cpr-content">
                     	<?php if (!empty($teamcorporate_job)) : ?>
                        <span class="tp-ff-jakarta fs-14 fw-500 "><?php echo esc_html($teamcorporate_job); ?></span>
                        <?php endif; ?>
                        <h3 class="tp-ff-jakarta tp-text-common-black-3 fs-24 ls-m-2"><a class="underline-black" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                     </div>
                  </div>
               </div>
               <?php endwhile; ?>
            </div>
         </div>
      </div>
   </div>
	<?php
	}

}