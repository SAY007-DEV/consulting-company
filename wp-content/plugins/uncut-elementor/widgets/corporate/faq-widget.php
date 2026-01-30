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
class BdevsFAQCorporate extends \Elementor\Widget_Base {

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
		return 'bdevs-faq-corporate';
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
		return __( 'FAQ Corporate', 'bdevs-elementor' );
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
		return [ 'corporate-elementor' ];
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
			'chose_style',
			[
				'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_1'  => esc_html__( 'Home Page', 'bdevs-elementor' ),
					'style_2' => esc_html__( 'Service Pages', 'bdevs-elementor' ),
					'style_3' => esc_html__( 'Pricing Pages', 'bdevs-elementor' ),
				],
				'default'   => 'style_1',
			]
		);

		$this->add_control(
			'featured_image',
			[
				'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_2']
            ],
			]
		);

		$this->add_control(
			'shape_image_1',
			[
				'label'   => esc_html__( 'Shape Image 1', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_2']
            ],
			]
		);

		$this->add_control(
			'shape_image_2',
			[
				'label'   => esc_html__( 'Shape Image 2', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
                    'chose_style' => ['style_2']
                ],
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
		<?php if( $chose_style == 'style_1' ): ?>
		<div class="tp-faq-area pt-140 pb-80">
	         <div class="container container-1230">
	            <div class="row">
	               <div class="col-lg-7">
	                  <div class="tp-faq-cpr-title mb-30" data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                  	 <?php if (!empty($settings['subtitle'])) : ?>
	                     <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print wp_kses_post($settings['subtitle']); ?></span>
	                     <?php endif; ?>
	                     <?php if (!empty($settings['title'])) : ?>
	                     <h2 class="tp-ff-jakarta fs-36 fw-600 ls-m-4 tp-text-common-black-3 lh-117-per"><?php print wp_kses_post($settings['title']); ?></h2>
	                     <?php endif; ?>
	                  </div>
	               </div>
	               <div class="col-lg-5">
	                  <div class="tp-faq-digi-wrap tp-faq-cpr-wrap mb-30"  data-anime='{ "translateX": [-50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
	                     <div class="tp-faq-digi-wrap-accordion">
	                        <div class="accordion" id="accordionExample">
	                        	<?php $i=0;
	                                foreach ( $settings['tabs'] as $item ) : 
	                                $i++;
	                           	?>
							   		<?php if( wp_kses_post($item['chose_style']) == '1'): ?> 
	                           <div class="accordion-items">
	                              <h2 class="accordion-header tp-ff-jakarta fs-20 lh-1">
	                                 <button class="accordion-buttons collapsed fw-600" type="button" data-bs-toggle="collapse"
	                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
	                                    <?php print wp_kses_post($item['question']); ?>
	                                    <span class="accordion-icon"></span>
	                                 </button>
	                              </h2>
	                              <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse"
	                                 data-bs-parent="#accordionExample">
	                                 <div class="accordion-body">
	                                    <p class="fs-17 tp-text-grey-3 tp-ff-jakarta">
	                                       <?php print wp_kses_post($item['answer']); ?>
	                                    </p>
	                                 </div>
	                              </div>
	                           </div>
	                           <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
	                           <div class="accordion-items">
	                              <h2 class="accordion-header tp-ff-jakarta fs-20 lh-1">
	                                 <button class="accordion-buttons fw-600" type="button" data-bs-toggle="collapse"
	                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
	                                    <?php print wp_kses_post($item['question']); ?>
	                                    <span class="accordion-icon"></span>
	                                 </button>
	                              </h2>
	                              <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse show"
	                                 data-bs-parent="#accordionExample">
	                                 <div class="accordion-body">
	                                    <p class="fs-17 tp-text-grey-3 tp-ff-jakarta">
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
	               </div>
	            </div>
	         </div>
	      </div>
	    <?php elseif( $chose_style == 'style_2' ): ?>
	    <div class="tp-faq-area p-relative z-index-1 fix pt-120 pb-80">
         <div class="tp-faq-cpr-dot">
            <span class="updown"></span>
            <span class="left-right"></span>
            <span class="updown"></span>
            <span class="left-right"></span>
            <span class="updown"></span>
         </div>
         <div class="container container-1230">
            <div class="row align-items-center">
               <div class="col-lg-6">
                  <div class="tp-faq-cpr-thumb p-relative mb-30 mr-20">
                     <div class="atropos" data-atropos>
                        <div class="atropos-scale">
                            <div class="atropos-rotate">
                                <div class="atropos-inner text-center w-100 overflow-visible">
                                    <div data-atropos-offset="-5">
                                    	<?php if (!empty($settings['featured_image']['url'])): ?>
                                       <img class="w-100" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="faq">
                                       <?php endif; ?>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                     <?php if (!empty($settings['shape_image_1']['url'])): ?>
                     <img class="tp-faq-cpr-shape p-absolute updown" src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
                     <?php endif; ?>
                     <?php if (!empty($settings['shape_image_2']['url'])): ?>
                     <img class="tp-faq-cpr-shape-2 p-absolute left-right" src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-faq-digi-wrap tp-faq-cpr-wrap mb-30">
                     <div class="tp-faq-title-wrap mb-50" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     	<?php if (!empty($settings['subtitle'])) : ?>
                        <span class="tp-cpr-section-subtitle mb-20 d-inline-block tp-round-17 tp-text-common-pisces fw-700 fs-14 ls-2 tp-ff-jakarta"><?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])) : ?>
                        <h2 class="tp-ff-jakarta fs-58 fs-xs-35 lh-1 ls-m-4 tp-text-common-black-3"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                     </div>
                     <div class="tp-faq-digi-wrap-accordion">
                        <div class="accordion" id="accordionExample" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        	<?php $i=0;
                             foreach ( $settings['tabs'] as $item ) : 
                             $i++;
                        	?>
                        	<?php if( wp_kses_post($item['chose_style']) == '1'): ?> 
                           <div class="accordion-items">
                              <h2 class="accordion-header tp-ff-jakarta fs-20 lh-1">
                                 <button class="accordion-buttons collapsed fw-600" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                    <?php print wp_kses_post($item['question']); ?>
                                    <span class="accordion-icon"></span>
                                 </button>
                              </h2>
                              <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse"
                                 data-bs-parent="#accordionExample">
                                 <div class="accordion-body">
                                    <p class="fs-17 tp-text-grey-3 tp-ff-jakarta">
                                       <?php print wp_kses_post($item['answer']); ?>
                                    </p>
                                 </div>
                              </div>
                           </div>
                           <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                           <div class="accordion-items">
                              <h2 class="accordion-header tp-ff-jakarta fs-20 lh-1">
                                 <button class="accordion-buttons fw-600" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                    <?php print wp_kses_post($item['question']); ?>
                                    <span class="accordion-icon"></span>
                                 </button>
                              </h2>
                              <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse show"
                                 data-bs-parent="#accordionExample">
                                 <div class="accordion-body">
                                    <p class="fs-17 tp-text-grey-3 tp-ff-jakarta">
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
               </div>
            </div>
         </div>
      </div>
   	<?php elseif( $chose_style == 'style_3' ): ?>
   	<div class="tp-faq-area pt-135 pb-130">
         <div class="container container-1230">
            <div class="row justify-content-center">
               <div class="col-lg-8">
                  <div class="tp-faq-digi-wrap tp-custom-accordion">
                  	<?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-jakarta text-center fs-60 fs-lg-50 fs-sm-45 fs-xs-35 lh-1 ls-m-4 mb-60 tp-text-common-black-3"><?php print wp_kses_post($settings['title']); ?></h2>
                  	<?php endif; ?>
                     <div class="tp-faq-digi-wrap-accordion tp-faq-cpr-2-wrap">
                        <div class="accordion" id="accordionExample"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        	<?php $i=0;
                             foreach ( $settings['tabs'] as $item ) : 
                             $i++;
                        	?>
                        	<?php if( wp_kses_post($item['chose_style']) == '1'): ?> 
                        	<div class="accordion-items mb-10">
                              <h2 class="accordion-header tp-ff-body fw-600 fs-20 lh-16">
                                 <button class="accordion-buttons collapsed fw-600" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                    <?php print wp_kses_post($item['question']); ?>
                                    <span class="accordion-icon"></span>
                                 </button>
                              </h2>
                              <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse"
                                 data-bs-parent="#accordionExample">
                                 <div class="accordion-body">
                                    <p>
                                       <?php print wp_kses_post($item['answer']); ?>
                                    </p>
                                 </div>
                              </div>
                           </div>
                           <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                           <div class="accordion-items tp-faq-active mb-10">
                              <h2 class="accordion-header tp-ff-body fw-600 fs-20 lh-16">
                                 <button class="accordion-buttons fw-600" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                    <?php print wp_kses_post($item['question']); ?>
                                    <span class="accordion-icon"></span>
                                 </button>
                              </h2>
                              <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse show"
                                 data-bs-parent="#accordionExample">
                                 <div class="accordion-body">
                                    <p>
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
               </div>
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