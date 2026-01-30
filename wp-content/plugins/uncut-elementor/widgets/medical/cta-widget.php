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
class BdevsCTAMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-cta-medical';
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
		return __( 'CTA Medical', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Benefit widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-call-to-action';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Benefit widget belongs to.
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
		return [ 'cta' ];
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
				'label' => esc_html__( 'Call To Action', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'phone_image',
			[
				'label'   => esc_html__( 'Phone Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'phone_label',
			[
				'label'       => __( 'Phone Label', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Call us directly', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'phone',
			[
				'label'       => __( 'Phone', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('+(1) 224 676 7430', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

	    $this->add_control(
	        'link_phone',
	        [
	            'label' => esc_html__( 'Link Phone', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => 'tel:+(1) 224 676 7430',
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
			'email_image',
			[
				'label'   => esc_html__( 'Email Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'email_label',
			[
				'label'       => __( 'Email Label', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Need Support?', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'email',
			[
				'label'       => __( 'Email', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('info@gmail.com', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

	    $this->add_control(
	        'link_email',
	        [
	            'label' => esc_html__( 'Link Email', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => 'mailto:info@gmail.com',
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
	        'btn_text',
	        [
	            'label' => esc_html__( 'Button Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Button', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'btn_link',
	        [
	            'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'placeholder' => 'https://your-link.com',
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
		<div class="tp-cta-med-area tp-bg-grey-10 pt-65 pb-25">
	        <div class="container container-1230">
	            <div class="row gx-24" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
	               <div class="col-lg-6">
	                  <div class="tp-cta-med-info d-flex flex-wrap mb-20">
	                     <div class="d-flex align-items-center mb-15 mr-60">
	                     	<?php if (!empty($settings['phone_image']['url'])): ?>
	                        <span class="icon rounded-circle text-center mr-15 tp-bg-common-white d-inline-block">
	                           <img src="<?php echo wp_kses_post($settings['phone_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <div>
	                           <?php if (!empty($settings['phone_label'])) : ?>
	                           <span class="tp-ff-poppins fs-14 tp-text-grey-9 d-block"><?php echo wp_kses_post($settings['phone_label']); ?></span>
	                           <?php endif; ?>
	                           <a href="<?php echo wp_kses_post($settings['link_phone']); ?>" class="tp-ff-poppins fw-500 hover-text-black ls-m-2 tp-text-common-black-4 underline-black"><?php echo wp_kses_post($settings['phone']); ?></a>
	                        </div>
	                     </div>
	                     <div class="d-flex align-items-center mb-15">
	                     	<?php if (!empty($settings['email_image']['url'])): ?>
	                        <span class="icon rounded-circle text-center mr-15 tp-bg-common-white d-inline-block">
	                           <img src="<?php echo wp_kses_post($settings['email_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <div>
	                           <?php if (!empty($settings['email_label'])) : ?>
	                           <span class="tp-ff-poppins fs-14 tp-text-grey-9 d-block"><?php echo wp_kses_post($settings['email_label']); ?></span>
	                           <?php endif; ?>
	                           <a href="<?php echo wp_kses_post($settings['link_email']); ?>" class="tp-ff-poppins fw-500 hover-text-black ls-m-2 tp-text-common-black-4 underline-black"><?php echo wp_kses_post($settings['email']); ?></a>
	                        </div>
	                     </div>
	                  </div>
	               </div>
	               <div class="col-lg-6">
	                  <div class="tp-cta-med-content mb-20 d-flex flex-wrap justify-content-between">
	                  	 <?php if (!empty($settings['description'])) : ?>
	                     <p class="tp-ff-roboto tp-text-grey-9 lh-30 mb-10"><?php echo wp_kses_post($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['btn_text'])) : ?>
	                     <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text mb-10 btn-lg bg-hover-black p-relative tp-round-100 d-inline-block hover-text-white tp-bg-theme-1 tp-text-common-white fw-500 tp-ff-poppins lh-26 ls-m-2">
	                        <span>
	                           <span class="btn-double-text" data-text="<?php echo wp_kses_post($settings['btn_text']); ?>"><?php echo wp_kses_post($settings['btn_text']); ?></span>
	                        </span>
	                     </a>
	                     <?php endif; ?>
	                  </div>
	               </div>
	            </div>
	        </div>
	    </div>
      	<?php if (is_admin())
		  	{ ?>
		<script type="text/javascript">
		</script>
	  	<?php }  ?>
	<?php
	}

}