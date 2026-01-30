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
class BdevsContactCharity extends \Elementor\Widget_Base {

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
		return 'bdevs-contact-charity';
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
		return __( 'Contact Charity', 'bdevs-elementor' );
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
		return [ 'charity-elementor' ];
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
	         'featured_image',
	         [
	            'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	         ]
	    );

	    $this->add_control(
	         'shape_image_1',
	         [
	            'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	         ]
	    );

	    $this->add_control(
	         'shape_image_2',
	         [
	            'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	         ]
	    );

	    $this->add_control(
	         'shape_image_3',
	         [
	            'label'   => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
	            'type'    => Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
	            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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
	           'text_underline',
	           [
	               'label' => esc_html__( 'Text Underline', 'bdevs-elementor' ),
	               'type' => \Elementor\Controls_Manager::TEXT,
	               'default' => esc_html__( 'Underline', 'bdevs-elementor' ),
	               'label_block' => true,
	           ]
	    );

	    $this->add_control(
	         'description',
	         [
	            'label'       => __( 'Description', 'bdevs-elementor' ),
	            'type'        => Controls_Manager::TEXTAREA,
	            'default'      => __('Write your short description 1 here.', 'bdevs-elementor'),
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
					'name'        => 'chose_style',
					'label'       => esc_html__( 'Select Type', 'bdevs-elementor' ),
					'type'        => Controls_Manager::SELECT,
					'dynamic'     => [ 'active' => true ],
					'options'   => [
							'1' => esc_html__( 'Normal Text', 'bdevs-elementor' ),
							'2'  => esc_html__( 'With Icon Image', 'bdevs-elementor' ),
							'3'  => esc_html__( 'Text Underline', 'bdevs-elementor' ),
						],
						'default'   => '1',
					'label_block' => true,
				],
				[
					'name'    => 'icon_image',
					'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
					'type'    => Controls_Manager::MEDIA,
					'dynamic' => [ 'active' => true ],
					'default'     => esc_html__( '' , 'bdevs-elementor' ),
					'condition' => [
			            'chose_style' => '2',
			        ],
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
               ],
             ],
             'default' => [],
             'title_field' => '{{{ contact_info }}}',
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
		<div class="tp-contact-area pt-110 pb-80 p-relative">
			 <?php if (!empty($settings['shape_image_1']['url'])): ?>
	         <img class="tp-contact-crt-shape-3 p-absolute d-none d-xl-block"  data-parallax='{"y": -300, "smoothness": 30}' src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
	         <?php endif; ?>
	         <div class="container container-1230">
	            <div class="row gx-24 align-items-center">
	               <div class="col-lg-6">
	                  <div class="tp-contact-crt-thumb p-relative">
	                  	 <?php if (!empty($settings['featured_image']['url'])): ?>
	                     <div class="atropos" data-atropos>
	                        <div class="atropos-scale">
	                           <div class="atropos-rotate">
	                              <div class="atropos-inner">
	                                 <img class="w-100 pr-30"  data-atropos-offset="1" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
	                              </div> 
	                           </div>
	                        </div>
	                    </div>
	                    <?php endif; ?>
	                    <?php if (!empty($settings['shape_image_2']['url'])): ?>
	                    <img class="tp-contact-crt-shape p-absolute"  data-parallax='{"y": -100, "smoothness": 30}' src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
	                    <?php endif; ?>
	                    <?php if (!empty($settings['shape_image_3']['url'])): ?>
	                    <img class="tp-contact-crt-shape-2 p-absolute"  data-parallax='{"y": 100, "smoothness": 30}' src="<?php echo wp_kses_post($settings['shape_image_3']['url']); ?>" alt="">
	                    <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-lg-6">
	                  <div class="tp-contact-crt-content ml-100 mr-100" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
	                     <h2 class="tp-ff-libre fw-700 mb-25 fs-40 ls-m-1 tp-text-common-black-2"><?php echo wp_kses_post($settings['title']); ?>
	                     	<?php if (!empty($settings['text_underline'])) : ?>
	                        <span class="title-underline">
	                           <svg width="145" height="15" viewBox="0 0 145 15" fill="none" xmlns="http://www.w3.org/2000/svg">
	                              <path fill-rule="evenodd" clip-rule="evenodd" d="M0.264924 14.9966C47.4457 4.3766 94.9821 3.22026 141.797 9.81808C142.726 9.94945 144.108 8.81146 144.223 7.05592C144.34 5.26818 143.044 3.86426 142.112 3.71676C94.9457 -3.7761 47.5923 0.255328 0.190245 14.0472C-0.111048 14.1352 -0.0307319 15.0634 0.264924 14.9966Z" fill="#FCB006" />
	                           </svg>
	                           <?php echo wp_kses_post($settings['text_underline']); ?>
	                        </span>
	                        <?php endif; ?>
	                     </h2>
	                     <?php if (!empty($settings['description'])) : ?>
	                     <p class="tp-text-grey-4 tp-ff-open ls-0 lh-30 mb-30"><?php echo wp_kses_post($settings['description']); ?></p>
	                     <?php endif; ?>
	                     <?php 
			               	foreach ($settings['tabs'] as $item) :
		               	 ?>
		               	 <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
	                     <a href="<?php echo wp_kses_post($item['contact_link']); ?>" class="tp-ff-open fw-600 fs-18 tp-text-common-black-2 lh-30 d-block mb-25"><?php echo wp_kses_post($item['contact_info']); ?></a>
	                     <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	                     <a href="<?php echo wp_kses_post($item['contact_link']); ?>" class="tp-ff-open fw-600 mb-10 fs-16 tp-text-theme-4 d-block">
	                     	<?php if (!empty($item['icon_image']['url'])) : ?>
	                        <span>
	                           <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
	                        </span>
	                        <?php endif; ?>
	                        <?php echo wp_kses_post($item['contact_info']); ?>
	                     </a>
	                     <?php elseif( wp_kses_post($item['chose_style']) == '3'): ?>
	                     <a href="<?php echo wp_kses_post($item['contact_link']); ?>" class="tp-ff-open hover-text-theme-4 ls-m-2 text-decoration-underline tp-text-grey-4"><?php echo wp_kses_post($item['contact_info']); ?></a>
	                 	 <?php endif; ?>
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