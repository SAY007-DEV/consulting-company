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
class BdevsFAQBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-faq-beauty';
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
		return __( 'FAQ Beauty', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs FAQ widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-help-o';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs FAQ widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'beauty-elementor' ];
	}

	public function get_keywords() {
		return [ 'faq', 'carousel' ];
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
				'label' => esc_html__( 'FAQ', 'bdevs-elementor' ),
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
			'shape_image',
			[
				'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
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
            'default'      => __('Write your short description here.', 'bdevs-elementor'),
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
	        'btn_image',
	        [
	            'label' => esc_html__( 'Button Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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

		$this->start_controls_section(
			'section_content_layout2',
			[
				'label' => esc_html__( 'FAQ Items', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Items', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'        => 'chose_style',
						'label'       => esc_html__( 'Select Style', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( 'Normal', 'bdevs-elementor' ),
								'2'  => esc_html__( 'Active', 'bdevs-elementor' ),
							],
							'default'   => '1',
						'label_block' => true,
					],
					[
						'name'        => 'question',
						'label'       => esc_html__( 'Question', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Question' , 'bdevs-elementor' ),
						'label_block' => true,
					],
					[
						'name'        => 'answer',
						'label'       => esc_html__( 'Answer', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Answer' , 'bdevs-elementor' ),
						'label_block' => true,
					],
					
				],
				'default' => [],
            	'title_field' => '{{{ question }}}',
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
				'description'  => 'Use align to match po
				sition',
				'default'      => 'left',
			]
		);

		$this->end_controls_section();

	}

	public function render() {

		$settings  = $this->get_settings_for_display();
		extract($settings);
		?>
		<div class="tp-faq-area fix p-relative pb-110 pt-125">
			<?php if (!empty($settings['shape_image']['url'])): ?>
         <img class="tp-faq-salon-shape" data-parallax='{"y": 300, "smoothness": 30}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
         <?php endif; ?>
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-lg-6">
                  <div class="tp-faq-salon-thumb mr-95 mb-30" data-anime='{ "el": "childs", "translateY": [-20, 0], "perspective": [500,1200], "scale": [1.05, 1], "rotateY": [20, 0], "opacity": [0,1], "duration": 800, "delay": 100, "staggervalue": 200, "easing": "easeOutQuad" }'>
                     <div class="atropos" data-atropos>
                        <div class="atropos-scale">
                            <div class="atropos-rotate">
                                <div class="atropos-inner text-center w-100 overflow-visible">
                                    <div data-atropos-offset="-5">
                                    	<?php if (!empty($settings['featured_image']['url'])): ?>
                                       <img class="tp-round-6 w-100" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
                                       <?php endif; ?>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-faq-salon-content mb-30" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <div class="tp-team-section-title mb-15">
                     	<?php if (!empty($settings['subtitle'])) : ?>
                        <span class="tp-ff-roboto fw-700 fs-16 tp-text-theme-3 ls-0 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])) : ?>
                        <h2 class="tp-ff-yeseva mb-25 fw-400 fs-50 fs-xs-40 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($settings['description'])) : ?>
                        <p class="tp-ff-roboto tp-text-grey-11 lh-30"><?php print wp_kses_post($settings['description']); ?></p>
                        <?php endif; ?>
                     </div>
                     <div class="tp-faq-digi-wrap tp-faq-salon-wrap mb-30">
                        <div class="tp-faq-digi-wrap-accordion">
                           <div class="accordion" id="accordionExample">
                           	<?php $i=0;
                                foreach ( $settings['tabs'] as $item ) : 
                                $i++;
                           	?>
                           	<?php if( wp_kses_post($item['chose_style']) == '1'): ?> 
                              <div class="accordion-items">
                                 <h2 class="accordion-header tp-ff-roboto fw-600 fs-20 lh-16 tp-text-common-sky">
                                    <button class="accordion-buttons collapsed fw-600" type="button" data-bs-toggle="collapse"
                                       data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                       <?php print wp_kses_post($item['question']); ?>
                                       <span class="accordion-icon"></span>
                                    </button>
                                 </h2>
                                 <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                       <p class="tp-ff-roboto tp-text-grey-11 lh-26">
                                          <?php print wp_kses_post($item['answer']); ?>
                                       </p>
                                    </div>
                                 </div>
                              </div>
                              <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                              <div class="accordion-items">
                                 <h2 class="accordion-header tp-ff-roboto fw-600 fs-20 lh-16 tp-text-common-sky">
                                    <button class="accordion-buttons fw-600" type="button" data-bs-toggle="collapse"
                                       data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                       <?php print wp_kses_post($item['question']); ?>
                                       <span class="accordion-icon"></span>
                                    </button>
                                 </h2>
                                 <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse show"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                       <p class="tp-ff-roboto tp-text-grey-11 lh-26">
                                          <?php print wp_kses_post($item['answer']); ?>
                                       </p>
                                    </div>
                                 </div>
                              </div>
                              <?php endif; ?>
                              <?php endforeach; ?>
                           </div>
                        </div>
                     </div>
                     <?php if (!empty($settings['btn_text'])) : ?>
                     <div class="tp-faq-salon-btn">
                        <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text fs-16 bg-hover-black p-relative tp-round-10 d-inline-block hover-text-white tp-bg-theme-3 tp-text-common-white fw-500 tp-ff-roboto lh-26">
                           <span class="tp-btn-salon-lg">
                           	<?php if (!empty($settings['btn_image']['url'])): ?>
                              <span class="mr-5">
                                 <img src="<?php echo wp_kses_post($settings['btn_image']['url']); ?>" alt="">
                              </span>
                              <?php endif; ?>
                              <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
                           </span>
                        </a>
                     </div>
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