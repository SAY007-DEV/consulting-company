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
class BdevsContactShowcase extends \Elementor\Widget_Base {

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
		return 'bdevs-contact-showcase';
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
		return __( 'Contact Showcase', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Contact widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-headphones';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Contact widget belongs to.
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
		return [ 'contact', 'carousel' ];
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
				'label' => esc_html__( 'Contact', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
         'subtitle',
         [
            'label'       => __( 'Subtitle', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Subtitle', 'bdevs-elementor'),
            'label_block' => true,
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

	   $this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout2',
			[
				'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
         'tabs',
         [
             'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
             'type' => Controls_Manager::REPEATER,
             'fields' => [
					[
						'name'    => 'icon_image',
						'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
					],
					[
	                'name' => 'bg_color',
	                'label' => esc_html__( 'Icon Background Color', 'bdevs-elementor' ),
	                'type' => \Elementor\Controls_Manager::COLOR,
	                'default' => '#c8f7fd',
	            ],
	            [
	                'name' => 'contact_label',
	                'label' => esc_html__( 'Contact Label', 'bdevs-elementor' ),
	                'type' => \Elementor\Controls_Manager::TEXT,
	                'default' => 'Contact Label',
	                'label_block' => true,
	            ],
               [
	                'name' => 'contact_info',
	                'label' => esc_html__( 'Contact Info', 'bdevs-elementor' ),
	                'type' => \Elementor\Controls_Manager::TEXTAREA,
	                'default' => 'Contact Info',
	            ],
               [
                  'name' => 'contact_link',
                  'label' => esc_html__( 'Contact Link', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'placeholder' => 'https://your-link.com',
			        	'label_block' => true,
               ],
             ],
             'default' => [],
             'title_field' => '{{{ contact_label }}}',
         ]
     	);

     	$this->add_control(
         'tabs2',
         [
             'label' => esc_html__( 'Contact Tags', 'bdevs-elementor' ),
             'type' => Controls_Manager::REPEATER,
             'fields' => [
               [
	                'name' => 'tag',
	                'label' => esc_html__( 'Tag', 'bdevs-elementor' ),
	                'type' => \Elementor\Controls_Manager::TEXT,
	                'default' => 'Tag',
	                'label_block' => true,
	            ],
               [
                  'name' => 'tag_link',
                  'label' => esc_html__( 'Tag Link', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'placeholder' => 'https://your-link.com',
			        	'label_block' => true,
               ],
             ],
             'default' => [],
             'title_field' => '{{{ tag }}}',
         ]
     	);

      $this->end_controls_section();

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
		extract($settings);
		?>
		<div class="tp-hero-area tp-hero-digi-bg-2 tp-hero-digi-space-5 p-relative fix">
	         <div class="container">
	            <div class="row">
	               <div class="col-lg-9">
	                  <div class="tp-hero-digi-content-3 mb-0" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	<?php if (!empty($settings['subtitle'])): ?>
	                     <div class="d-block">
	                        <span class="tp-digi-section-subtitle mb-20 fw-500 tp-text-common-black"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     </div>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])): ?>
	                     <h2 class="lh-1 fs-60 fs-lg-43 fs-xs-40 mb-70 d-inline-block"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['tabs2'])): ?>
	                     <div class="tp-contact-digi-tag">
	                     	<?php $i=0;
	                     		foreach ($settings['tabs2'] as $item) : 
	                     		$i++;
                     		?>
                     		<?php if($i == 1){ ?>
	                        <a href="<?php print wp_kses_post($item['tag_link']); ?>" class="active d-inline-block fs-14 fw-600 ls-m-2 tp-text-common-black tp-bg-common-mint tp-round-6"><?php print wp_kses_post($item['tag']); ?></a>
	                     	<?php }else{ ?>
	                     	<a href="<?php print wp_kses_post($item['tag_link']); ?>" class="d-inline-block fs-14 fw-600 ls-m-2 tp-text-common-black tp-bg-common-mint tp-round-6"><?php print wp_kses_post($item['tag']); ?></a>
	                     	<?php } ?>
	                        <?php endforeach; ?>
	                     </div>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-lg-3">
	                  <div class="tp-contact-digi-info" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                  	<?php 
	                  		$total = count($settings['tabs']);
	                  		$i = 0;
                            	foreach ( $settings['tabs'] as $item ) : 
                          	$i++;
                          	$mb_class = ($i === $total) ? '' : 'mb-20';
	            	  	 	?>
	                     <div class="tp-contact-digi-info-item <?php echo esc_attr($mb_class); ?>">
	                        <div class="d-flex align-items-center">
	                           <?php if (!empty($item['icon_image']['url'])): ?>
	                           <span class="tp-contact-digi-icon d-inline-block text-center rounded-circle mr-15" style="background: <?php print wp_kses_post($item['bg_color']); ?>;">
	                              <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                           </span>
	                           <?php endif; ?>
	                           <div>
	                           	<?php if (!empty($item['contact_label'])): ?>
	                              <span class="d-block text-uppercase fw-600 fs-12 lh-1"> <?php print wp_kses_post($item['contact_label']); ?></span>
	                              <?php endif; ?>
	                              <a class="tp-text-common-black fw-600 ls-m-2 underline-black hover-text-black" href="<?php print wp_kses_post($item['contact_link']); ?>"> <?php print wp_kses_post($item['contact_info']); ?></a>
	                           </div>
	                        </div>
	                     </div>
	                     <?php endforeach; ?>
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