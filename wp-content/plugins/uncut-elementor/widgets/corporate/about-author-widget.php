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
class BdevsAboutAuthorCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-aboutauthor-corporate';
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
		return __( 'About Author Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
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
			'description',
			[
				'label'       => __( 'Description', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('Write your short description here.', 'bdevs-elementor'),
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
			'icon_class',
			[
				'label'       => __( 'Icon Class', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('fa-facebook-f', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'link_social',
			[
				'label'       => __( 'Link Social', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('https://www.facebook.com/', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'author',
			[
				'label'       => __( 'Author', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Harshal Mitra', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'client_image',
			[
				'label'   => esc_html__( 'Client Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'count',
			[
				'label'       => __( 'Count', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('15', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'suffix',
			[
				'label'       => __( 'Suffix', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('K', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'client_text',
			[
				'label'       => __( 'Client Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Successful business clients', 'bdevs-elementor'),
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
		<div class="tp-testimonial-area pt-120 pb-110">
            <div class="container container-1230">
                <div class="row align-items-end">
                    <div class="col-lg-6">
                        <div class="tp-testimonial-cpr-thumb mr-80 mb-30 p-relative">
                            <div class="atropos" data-atropos>
                                <div class="atropos-scale">
                                    <div class="atropos-rotate">
                                        <div class="atropos-inner">
                                            <div data-atropos-offset="-5">
                                            	<?php if (!empty($settings['featured_image']['url'])): ?>
                                                <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="tes">
                                                <?php endif; ?>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <?php if (!empty($settings['client_text'])  || !empty($settings['client_image']['url']) ): ?>
                            <div class="tp-testimonial-cpr-2-shape tp-bg-common-white tp-round-10 p-absolute" data-parallax='{"y": -100, "smoothness": 20}'>
                                <div class="counter-style-01 mb-5 d-flex align-items-center justify-content-center">
                                	<?php if (!empty($settings['client_image']['url'])): ?>
                                    <img class="tes-img mr-5" src="<?php echo wp_kses_post($settings['client_image']['url']); ?>" alt="">
                                    <?php endif; ?>
                                    <div class="d-inline-block mr-15">
                                        <span class="vertical-counter fw-700 lh-110-per tp-text-common-black-3 text-uppercase mb-0 ls-m-4 d-inline-flex fs-44 fs-sm-30 tp-ff-jakarta" data-text="<?php echo wp_kses_post($settings['suffix']); ?>" data-to="<?php echo wp_kses_post($settings['count']); ?>"></span>
                                    </div>
                                </div>
                                <?php if (!empty($settings['client_text'])): ?>
                                <p class="tp-ff-jakarta fw-500 fs-17 ls-m-2 tp-text-grey-3 text-center"><i class="mr-5 fa-sharp fa-solid fa-star"></i><?php echo wp_kses_post($settings['client_text']); ?> </p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="tp-testimonial-cpr-2-content mb-55" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        	<?php if (!empty($settings['subtitle'])): ?>
                            <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print wp_kses_post($settings['subtitle']); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($settings['title'])): ?>
                            <h2 class="tp-ff-jakarta fs-58 fs-lg-45 fs-xs-35 lh-1 ls-m-4 tp-text-common-black-3 mb-30"><?php print wp_kses_post($settings['title']); ?></h2>
                            <?php endif; ?>
                            <?php if (!empty($settings['description'])): ?>
                            <p class="tp-text-grey-3 mb-45 lh-32 tp-ff-jakarta fs-17"><?php print wp_kses_post($settings['description']); ?></p>
                            <?php endif; ?>
                            <div class="tp-testimonial-cpr-2-user">
                            	<?php if (!empty($settings['author_image']['url'])): ?>
                                <img class="rounded-circle" src="<?php echo wp_kses_post($settings['author_image']['url']); ?>" alt="user">
                                <?php endif; ?>
                                <?php if (!empty($settings['icon_class'])): ?>
                                <a class="tp-bg-common-pisces d-inline-block text-center rounded-circle tp-text-common-white hover-text-white fs-18 mr-10" href="<?php echo wp_kses_post($settings['link_social']); ?>">
                                	<i class="fa-brands <?php echo wp_kses_post($settings['icon_class']); ?>"></i>
                                </a>
                                <?php endif; ?>
                                <span class="tp-ff-jakarta fw-600 fs-17 ls-m-2 tp-text-common-black-3"><?php print wp_kses_post($settings['author']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	<?php
	}

}