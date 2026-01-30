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
class BdevsAboutAuthorMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-aboutauthor-medical';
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
		return __( 'About Author Medical', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs About widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-favorite';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs About widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'medical-elementor' ];
	}

	public function get_keywords() {
		return [ 'about' ];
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
				'label' => esc_html__( 'About Author', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'featured_image',
			[
				'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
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
			'icon_image',
			[
				'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'description_1',
			[
				'label'       => __( 'Description 1', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Write your short description 1 here.', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'description_2',
			[
				'label'       => __( 'Description 2', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Write your short description 2 here.', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'author_image',
			[
				'label'   => esc_html__( 'Author Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'author',
			[
				'label'       => __( 'Author', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Jennifer Catlin', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'author_info',
			[
				'label'       => __( 'Author Info', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Neurologist', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'count',
			[
				'label'       => __( 'Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('4k+', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'text',
			[
				'label'       => __( 'Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Happy patients
                                             worldwide', 'bdevs-elementor'),
				'label_block' => true,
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
		extract($settings); ?>
		<div class="tp-about-area pb-100 pt-140 p-relative">
         	<div class="container-1230 container">
	            <div class="row gx-24">
	               <div class="col-lg-6 mb-30">
	                  <div class="atropos" data-atropos>
	                     <div class="atropos-scale">
	                         <div class="atropos-rotate">
	                             <div class="atropos-inner text-center w-100 overflow-visible">
	                                 <div data-atropos-offset="-5">
	                                    <div class="tp-process-med-thumb p-relative h-100 mr-80">
	                                       <?php if (!empty($settings['featured_image']['url'])): ?>
	                                       <img class="w-100 thumb tp-round-6" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="thumb">
	                                       <?php endif; ?>
	                                       <div class="patients p-absolute">
	                                          <h3 class="tp-ff-poppins fw-600 mb-0 fs-60 ls-m-4 tp-text-common-white"><?php print wp_kses_post($settings['count']); ?></h3>
	                                          <span class="tp-ff-roboto fs-18 tp-text-common-white lh-24"><?php print wp_kses_post($settings['text']); ?></span>
	                                       </div>
	                                    </div>
	                                 </div>
	                             </div> 
	                         </div>
	                     </div>
	                 </div>
	               </div>
	               <div class="col-lg-6 d-flex align-items-center">
	                  <div class="tp-process-med-content mr-90 mb-30" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])): ?>
	                     <span class="tp-ff-poppins fw-600 tp-text-theme-1 d-inline-block mb-15 lh-1"><?php print esc_html($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="tp-ff-poppins tp-text-common-black-4 fs-50 fs-xl-42 fs-xs-35 fw-600 ls-m-2 lh-110-per mb-30"><?php print esc_html($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['description_1'])): ?>
	                     <div class="d-flex">
	                     	<?php if (!empty($settings['icon_image']['url'])): ?>
	                        <span class="mr-20 mt-5">
	                           <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <p class="tp-text-grey-9 tp-ff-roboto ls-0 lh-30 mb-10"><?php print esc_html($settings['description_1']); ?></p>
	                     </div>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['description_2'])): ?>
	                     <p class="tp-text-grey-9 tp-ff-roboto ls-0 lh-30 mb-35"><?php print esc_html($settings['description_2']); ?></p>
	                     <?php endif; ?>
	                     <span class="tp-process-med-border d-block w-100"></span>
	                     <div class="d-flex align-items-center pt-45">
	                     	<?php if (!empty($settings['author_image']['url'])): ?>
	                        <img class="rounded-circle mr-15" src="<?php echo wp_kses_post($settings['author_image']['url']); ?>" alt="">
	                        <?php endif; ?>
	                        <div class="info">
	                           <h5 class="tp-ff-poppins tp-text-common-black-4 fw-500 ls-m-2 fs-20 lh-1 mb-5"><?php print esc_html($settings['author']); ?></h5>
	                           <span class="tp-ff-roboto tp-text-grey-9 fs-16"><?php print esc_html($settings['author_info']); ?></span>
	                        </div>
	                     </div>
	                  </div>
	               </div>
	            </div>
	        </div>
	    </div>
	<?php
	}

}