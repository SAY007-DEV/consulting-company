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
class BdevsBlockquoteContent extends \Elementor\Widget_Base {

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
		return 'bdevs-blockquote-content';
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
		return __( 'Blockquote Content Single', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Blockquote widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-blockquote';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Blockquote widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'content-elementor' ];
	}

	public function get_keywords() {
		return [ 'blockquote' ];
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
				'label' => esc_html__( 'Blockquote', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1' => esc_html__( 'IT Solution', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Corporate', 'bdevs-elementor' ),
					'style_3' => esc_html__( 'Digital', 'bdevs-elementor' ),
					'style_4' => esc_html__( 'Lawyer', 'bdevs-elementor' ),
					'style_5' => esc_html__( 'Beauty Salon', 'bdevs-elementor' ),
					'style_6' => esc_html__( 'Blog Single', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
			'quote_image',
			[
				'label'   => esc_html__( 'Quote Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'quote',
			[
				'label'       => __( 'Quote', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'		=> __('This is quote...', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'author',
			[
				'label'       => __( 'Author', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Author', 'bdevs-elementor'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'info',
			[
				'label'       => __( 'Info', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'		=> __('Info', 'bdevs-elementor'),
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="d-flex mb-50">
			<?php if (!empty($settings['quote_image']['url'])): ?>
			<span class="mr-30">
            	<img src="<?php echo wp_kses_post($settings['quote_image']['url']); ?>" alt="quote">
            </span>
            <?php endif; ?>
           <div>
              <h5 class="tp-ff-grotesk fw-500 fs-24 ls-m-2 tp-text-common-black mb-15"><?php print wp_kses_post($settings['quote']); ?></h5>
              <span class="tp-ff-inter fw-500 fs-17 ls-m-2 tp-text-grey-4"><?php print wp_kses_post($settings['author']); ?></span>
           </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="d-flex mb-50">
      	<?php if (!empty($settings['quote_image']['url'])): ?>
			<span class="mr-30">
         	<img src="<?php echo wp_kses_post($settings['quote_image']['url']); ?>" alt="quote">
         </span>
         <?php endif; ?>
         <div>
            <h5 class="tp-ff-jakarta fw-500 fs-24 ls-m-2 tp-text-common-black-3 mb-15"><?php print wp_kses_post($settings['quote']); ?></h5>
            <span class="tp-ff-jakarta fw-500 fs-17 ls-m-2 tp-text-grey-3"><?php print wp_kses_post($settings['author']); ?></span>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_3' ): ?>
      <div class="tp-service-digi-qoute tp-bg-common-whitest tp-round-10 d-flex pt-30 pb-30 pr-30 pl-35 mb-70">
      	<?php if (!empty($settings['quote_image']['url'])): ?>
         <img class="mr-50" src="<?php echo wp_kses_post($settings['quote_image']['url']); ?>" alt="">
         <?php endif; ?>
         <div>
            <p class="lh-26 fw-500 ls-m-2"><?php print wp_kses_post($settings['quote']); ?></p>
            <div class="d-block d-sm-flex align-items-center">
               <span class="d-inline-block fs-18 fw-700 tp-text-common-black"><?php print wp_kses_post($settings['author']); ?></span>
               <span class="d-inline-block fs-18 fw-700 tp-text-common-black ml-10 mr-10">|</span>
               <span> <?php print wp_kses_post($settings['info']); ?></span>
            </div>
         </div>
      </div>
   	<?php elseif( $chose_style == 'style_4' ): ?>
   	<div class="tp-blog-lwr-sidebar-qoute d-flex tp-round-10 mb-50">
   		 <?php if (!empty($settings['quote_image']['url'])): ?>
   		 <span class="mr-30 icon">
         	  <img src="<?php echo wp_kses_post($settings['quote_image']['url']); ?>" alt="quote">
          </span>
          <?php endif; ?>
          <div>
             <h5 class="tp-ff-dmserif fw-400 fs-24 fs-sm-20 tp-text-theme-2 lh-147-per ls-m-2 mb-15"><?php print wp_kses_post($settings['quote']); ?></h5>
             <span class="fs-17 fw-500 tp-text-grey-7"><?php print wp_kses_post($settings['author']); ?></span>
          </div>
      </div>
      <?php elseif( $chose_style == 'style_5' ): ?>
      <div class="d-flex mb-50">
      	<?php if (!empty($settings['quote_image']['url'])): ?>
			<span class="mr-30">
         	<img src="<?php echo wp_kses_post($settings['quote_image']['url']); ?>" alt="quote">
         </span>
         <?php endif; ?>
         <div>
            <h5 class="tp-ff-yeseva title fw-400 fs-22 ls-m-1 tp-text-common-sky mb-15"><?php print wp_kses_post($settings['quote']); ?></h5>
            <span class="tp-ff-roboto tp-text-grey-11 fs-16"><?php print wp_kses_post($settings['author']); ?></span>
         </div>
      </div>
   	<?php elseif( $chose_style == 'style_6' ): ?>
   	<div class="tp-postbox-cpr-blockquote tp-bg-grey-6 d-flex tp-round-10 mb-50">
         <?php if (!empty($settings['quote_image']['url'])): ?>
   		 <span class="mr-30 icon">
         	  <img src="<?php echo wp_kses_post($settings['quote_image']['url']); ?>" alt="quote">
          </span>
          <?php endif; ?>
         <div>
            <h5 class="tp-ff-jakarta fw-500 fs-31 fs-sm-20 ls-m-2 tp-text-common-black-3 lh-147-per mb-20"><?php print wp_kses_post($settings['quote']); ?></h5>
            <div class="d-flex align-content-center">
               <span class="tp-ff-jakarta fs-18 fs-sm-16 ls-m-2 fw-600 tp-text-common-black-3"><?php print wp_kses_post($settings['author']); ?></span>
               <span class="dvdr ml-10 mr-10"></span>
               <span class="tp-ff-jakarta fs-14 tp-text-grey-3"><?php print wp_kses_post($settings['info']); ?></span>
            </div>
         </div>
      </div>
      <?php endif; ?>
	<?php
	}

}