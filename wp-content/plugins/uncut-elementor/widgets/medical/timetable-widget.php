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
class BdevsTimetableMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-timetable-medical';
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
		return __( 'Timetable Medical', 'bdevs-elementor' );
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
		return 'eicon-table-of-contents';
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
		return [ 'medical-elementor' ];
	}

	public function get_keywords() {
		return [ 'timetable', 'carousel' ];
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
				'label' => esc_html__( 'Timetable', 'bdevs-elementor' ),
			]
		);	

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Row Title', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'fields' => [
					[
						'name'        => 'row_title',
						'label'       => esc_html__( 'Row Title', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Title' , 'bdevs-elementor' ),
						'label_block' => true,
					],
					
				],
				'default' => [],
            	'title_field' => '{{{ row_title }}}',
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
		    'chose_style',
		    [
		        'label' => esc_html__( 'Select Type', 'bdevs-elementor' ),
		        'type' => \Elementor\Controls_Manager::SELECT,
		        
		        'options' => [
		            'Time' => esc_html__( 'Time', 'bdevs-elementor' ),
		            'Scheduled' => esc_html__( 'Scheduled', 'bdevs-elementor' ),
		            'Available' => esc_html__( 'Available', 'bdevs-elementor' ),
		        ],
		        'default' => 'Scheduled',
		        'label_block' => true,
		    ]
		);

		$repeater->add_control(
			'time',
			[
				'label'       => __( 'Time', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Time', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => 'Time',
		        ],
			]
		);

		$repeater->add_control(
			'tab_image',
			[
				'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
		            'chose_style' => 'Scheduled',
		        ],
			]
		);

		$repeater->add_control(
			'name',
			[
				'label'       => __( 'Name', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Name', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => 'Scheduled',
		        ],
			]
		);

		$repeater->add_control(
			'info',
			[
				'label'       => __( 'Info', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Info', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => 'Scheduled',
		        ],
			]
		);

		$repeater->add_control(
			'phone',
			[
				'label'       => __( 'Phone', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Phone', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => 'Scheduled',
		        ],
			]
		);

		$repeater->add_control(
			'link_phone',
			[
				'label'       => __( 'Link Phone', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'tel:', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => 'Scheduled',
		        ],
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'       => __( 'Description', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => __( 'Write your short description here.', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => 'Scheduled',
		      ],
			]
		);

		$repeater->add_control(
			'icon_image',
			[
				'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
				'condition' => [
		            'chose_style' => 'Scheduled',
		        ],
			]
		);

		$repeater->add_control(
			'text_link',
			[
				'label'       => __( 'Text Link', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Text', 'bdevs-elementor' ),
				'label_block' => true,
				'condition' => [
		            'chose_style' => 'Scheduled',
		        ],
			]
		);

		$repeater->add_control(
			'link_text',
			[
				'label'       => __( 'Link Text', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => 'https://your-link.com',
				'condition' => [
		            'chose_style' => 'Scheduled',
		        ],
			]
		);

		$repeater2 = new \Elementor\Repeater();

		$repeater2->add_control(
		    'list_item',
		    [
		        'label' => esc_html__( 'Table Info', 'bdevs-elementor' ),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => $repeater->get_controls(),
		        'title_field' => '{{chose_style}}',
		    ]
		);

		$this->add_control(
		    'tabs2',
		    [
		        'label' => esc_html__( 'Table Info', 'bdevs-elementor' ),
		        'type' => \Elementor\Controls_Manager::REPEATER,
		        'fields' => $repeater2->get_controls(),
		        'title_field' => esc_html__( 'Row', 'bdevs-elementor' ),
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
		<div class="tp-timetable-area pt-140 pb-140">
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-12">
                  <div class="time-schedule-scroll">
                     <div class="time-schedule-min-width">
                        <div class="time-schedule alt-font event-style-02">
                           <div class="time-table">
                           	<?php 
	                             foreach ( $settings['tabs'] as $item ) : 
	                        	?>
                              <div class="time-table-box day border-color-gray">
                                 <div class="inner-box justify-content-center align-items-center">
                                    <span class="tp-ff-poppins fw-500 fs-16 ls-m-1 tp-text-common-black-4"><?php print wp_kses_post($item['row_title']); ?></span>
                                 </div>
                              </div>
                              <?php endforeach; ?>
                           </div>
                           <?php 
                             foreach ( $settings['tabs2'] as $item ) : 
                        	?>
                           <div class="time-table">
                           	<?php
											foreach ( $item['list_item'] as $list ) :
						   	 		?>
                           	<?php if( wp_kses_post($list['chose_style']) == 'Time'): ?>
                              <div class="time-table-box name-box border-color-gray">
                                 <div class="inner-box">
                                    <div class="tp-ff-roboto fw-400 fs-16 tp-text-grey-1"><?php echo wp_kses_post($list['time']); ?></div>
                                 </div>
                              </div>
                              <?php elseif( wp_kses_post($list['chose_style']) == 'Scheduled'): ?>
                              <div class="time-table-box name-box border-color-gray">
                                 <div class="inner-box">
                                 	<?php if (!empty($list['tab_image']['url'])) : ?>
                                    <img class="rounded-circle" src="<?php print wp_kses_post($list['tab_image']['url']); ?>" alt="">
                                    <?php endif; ?>
                                    <div class="fs-14 fw-400 tp-ff-roboto tp-text-grey-9"><?php echo wp_kses_post($list['name']); ?></div>
                                    <span class="fw-500 fs-16 tp-ff-roboto tp-text-common-black-4"><?php echo wp_kses_post($list['info']); ?></span>
                                 </div>
                                 <div class="hover-detail text-start tp-bg-common-white">
                                    <div class="hover-detail-inner">
                                       <div class="d-flex">
                                       	<?php if (!empty($list['tab_image']['url'])) : ?>
                                          <span class="mr-10">
                                             <img class="rounded-circle" src="<?php print wp_kses_post($list['tab_image']['url']); ?>" alt="">
                                          </span>
                                          <?php endif; ?>
                                          <div>
                                             <span class="fw-500 d-block lh-1 fs-16 tp-text-common-black-4 tp-ff-roboto"><?php echo wp_kses_post($list['name']); ?></span>
                                             <?php if (!empty($list['phone'])) : ?>
                                             <a href="<?php echo wp_kses_post($list['link_phone']); ?>" class="d-block tp-ff-poppins fs-14 tp-text-grey-9 fw-400 mb-10">
                                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                   <path d="M12.8152 10.6923C12.8152 10.9023 12.7685 11.1182 12.6693 11.3282C12.5702 11.5382 12.4419 11.7365 12.2727 11.9232C11.9869 12.2382 11.6718 12.4657 11.316 12.6115C10.966 12.7573 10.5869 12.8332 10.1785 12.8332C9.58352 12.8332 8.94768 12.6932 8.27685 12.4073C7.60602 12.1215 6.93518 11.7365 6.27018 11.2523C5.59935 10.7623 4.96352 10.2198 4.35685 9.619C3.75602 9.01234 3.21352 8.3765 2.72935 7.7115C2.25102 7.0465 1.86602 6.3815 1.58602 5.72234C1.30602 5.05734 1.16602 4.4215 1.16602 3.81484C1.16602 3.41817 1.23602 3.039 1.37602 2.689C1.51602 2.33317 1.73768 2.0065 2.04685 1.71484C2.42018 1.34734 2.82852 1.1665 3.26018 1.1665C3.42352 1.1665 3.58685 1.2015 3.73268 1.2715C3.88435 1.3415 4.01852 1.4465 4.12352 1.59817L5.47685 3.50567C5.58185 3.6515 5.65768 3.78567 5.71018 3.914C5.76268 4.0365 5.79185 4.159 5.79185 4.26984C5.79185 4.40984 5.75102 4.54984 5.66935 4.684C5.59352 4.81817 5.48268 4.95817 5.34268 5.09817L4.89935 5.559C4.83518 5.62317 4.80602 5.699 4.80602 5.79234C4.80602 5.839 4.81185 5.87984 4.82352 5.9265C4.84102 5.97317 4.85852 6.00817 4.87018 6.04317C4.97518 6.23567 5.15602 6.4865 5.41268 6.78984C5.67518 7.09317 5.95518 7.40234 6.25852 7.7115C6.57352 8.02067 6.87685 8.3065 7.18602 8.569C7.48935 8.82567 7.74018 9.00067 7.93852 9.10567C7.96768 9.11734 8.00268 9.13484 8.04352 9.15234C8.09018 9.16984 8.13685 9.17567 8.18935 9.17567C8.28852 9.17567 8.36435 9.14067 8.42852 9.0765L8.87185 8.639C9.01768 8.49317 9.15768 8.38234 9.29185 8.31234C9.42602 8.23067 9.56018 8.18984 9.70602 8.18984C9.81685 8.18984 9.93352 8.21317 10.0618 8.26567C10.1902 8.31817 10.3244 8.394 10.4702 8.49317L12.401 9.864C12.5527 9.969 12.6577 10.0915 12.7218 10.2373C12.7802 10.3832 12.8152 10.529 12.8152 10.6923Z" stroke="#8885A6" stroke-width="1.5" stroke-miterlimit="10" />
                                                   <path d="M9.44922 4.55H12.2492M9.44922 4.55V1.75V4.55Z" stroke="#8885A6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                   </svg>
                                                <span class="underline-black hover-text-black"><?php echo wp_kses_post($list['phone']); ?></span>
                                             </a>
                                             <?php endif; ?>
                                          </div>
                                       </div>
                                       <span class="tp-process-med-border d-block w-100 mt-5 pb-15"></span>
                                       <?php if (!empty($list['description'])) : ?>
                                       <p class="fs-14 tp-ff-roboto tp-text-grey-9 lh-18"><?php echo wp_kses_post($list['description']); ?></p>
                                       <?php endif; ?>
                                       <a href="<?php echo wp_kses_post($list['link_text']); ?>" class="tp-ff-poppins fw-500 fs-16 ls-m-2 tp-text-theme-1">
                                       	<?php if (!empty($list['icon_image']['url'])) : ?>
                                          <img src="<?php echo wp_kses_post($list['icon_image']['url']); ?>" alt="">
                                          <?php endif; ?>
                                       	<span class="text-decoration-underline"><?php echo wp_kses_post($list['text_link']); ?></span>
                                       </a>
                                    </div>
                                 </div>
                              </div>
                           	<?php elseif( wp_kses_post($list['chose_style']) == 'Available'): ?>
                              <div class="time-table-box name-box border-color-gray"></div>
                           	<?php endif; ?>
                           	<?php endforeach; ?>
                           </div>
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
		</script>
		<?php }  ?>
	<?php
	}

}