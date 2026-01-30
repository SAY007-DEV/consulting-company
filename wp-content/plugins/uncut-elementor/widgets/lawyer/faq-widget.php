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
class BdevsFAQLawyer extends \Elementor\Widget_Base {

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
		return 'bdevs-faq-lawyer';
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
		return __( 'FAQ Lawyer', 'bdevs-elementor' );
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
		return [ 'lawyer-elementor' ];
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
			'bg_image',
			[
				'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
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
            'default'      => __('15K', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

      $this->add_control(
         'client_text',
         [
            'label'       => __( 'Client Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Successful business clients', 'bdevs-elementor'),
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

		$this->add_control(
         'show_box',
         [
            'label'   => esc_html__( 'Show Box', 'bdevs-elementor' ),
            'type'    => Controls_Manager::SWITCHER,
            'default' => 'yes',
         ]
      );

		$this->end_controls_section();

	}

	public function render() {

		$settings  = $this->get_settings_for_display();
		extract($settings);
		?>
		<div class="tp-faq-area fix tp-bg-theme-2 p-relative">
         <div class="tp-faq-lwr-left-thumb bg-position d-flex align-items-end justify-content-end jarallax">
         	<div class="jarallax-img" style="background-image: url('<?php echo esc_url($settings['bg_image']['url']); ?>');
         		background-size: cover;
    background-repeat: no-repeat;
    background-position: center center;">
    </div>
         	<?php if ( $settings['show_box'] ) : ?>
            <div class="tp-faq-lwr-expe-wrap tp-bg-common-white tp-round-10">
               <div class="d-flex align-items-center justify-content-center">
               	<?php if (!empty($settings['client_image']['url'])): ?>
                  <img class="mr-15" src="<?php echo wp_kses_post($settings['client_image']['url']); ?>" alt="thumb">
                  <?php endif; ?>
                  <h3 class="tp-ff-body fs-44 ls-m-2 text-uppercase tp-text-common-green"><?php print wp_kses_post($settings['count']); ?></h3>
               </div>
               <div class="d-flex align-items-center justify-content-center">
                  <p class="mb-0 tp-text-grey-7 fs-17 fw-500 ls-m-2"><i class="fa-sharp fa-solid fa-star tp-text-common-apricot"></i> <?php print wp_kses_post($settings['client_text']); ?></p>
               </div>
            </div>
            <?php endif; ?>
         </div>
         <div class="container container-1230">
            <div class="row gx-24 justify-content-end">
               <div class="col-lg-5">
                  <div class="tp-faq-lwr-content pt-135 pb-135">
                     <div data-anime='{ "el": "childs", "translateX": [30, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     	<?php if (!empty($settings['subtitle'])) : ?>
                        <span class="fw-600 tp-text-common-apricot mb-20 lh-1"><?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])) : ?>
                        <h2 class="tp-ff-dmserif tp-text-common-white fs-50 fs-lg-43 fw-400 ls-m-1 mb-30"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                     </div>
                     <div class="tp-faq-lwr-wrap-accordion" >
                        <div class="accordion" id="accordionExample" data-anime='{ "el": "childs", "translateX": [30, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        	<?php $i=0;
                             foreach ( $settings['tabs'] as $item ) : 
                             $i++;
                        	?>
                        	<?php if( wp_kses_post($item['chose_style']) == '1'): ?> 
                        	<div class="accordion-items">
                              <h2 class="accordion-header">
                                 <button class="accordion-buttons collapsed tp-ff-body fw-600 fs-20 ls-m-2 tp-text-common-white" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                    <?php print wp_kses_post($item['question']); ?>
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
                           <div class="accordion-items">
                              <h2 class="accordion-header">
                                 <button class="accordion-buttons tp-ff-body fw-600 fs-20 ls-m-2 tp-text-common-white" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" aria-controls="collapse<?php echo $i; ?>">
                                    <?php print wp_kses_post($item['question']); ?>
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
      	<?php if (is_admin())
		  	{ ?>
			<script type="text/javascript">
				$("[data-background").each(function () {
					$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
				});
			</script>
		<?php }  ?>
	<?php
	}

}