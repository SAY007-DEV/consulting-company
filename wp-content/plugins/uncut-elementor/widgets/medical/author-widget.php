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
class BdevsAuthorMedical extends \Elementor\Widget_Base {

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
		return 'bdevs-author-medical';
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
		return __( 'Author Medical', 'bdevs-elementor' );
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
		return 'eicon-person';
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
		return [ 'author' ];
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
	        'section_content',
	        [
	            'label' => esc_html__( 'Author', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'featured_image',
	        [
	            'label' => esc_html__( 'Featured Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'icon_image',
	        [
	            'label' => esc_html__( 'Box Icon Image', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::MEDIA,
	            'dynamic' => [ 'active' => true ],
				'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'count',
	        [
	            'label' => esc_html__( 'Box Count', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( '120', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'box_text',
	        [
	            'label' => esc_html__( 'Box Text', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Operation done', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'subtitle',
	        [
	            'label' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'Subtitle', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'title',
	        [
	            'label' => esc_html__( 'Title', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Title', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );   

	    $this->add_control(
	        'description',
	        [
	            'label' => esc_html__( 'Description', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXTAREA,
	            'default' => esc_html__( 'Write your short description here.', 'bdevs-elementor' ),
	        ]
	    );

	    $this->add_control(
	        'phone',
	        [
	            'label' => esc_html__( 'Phone', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( '+ 123 456 7890', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'link_phone',
	        [
	            'label' => esc_html__( 'Link Phone', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'tel:+ 123 456 7890', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'email',
	        [
	            'label' => esc_html__( 'Email', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'jenifer@contact.com', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->add_control(
	        'link_email',
	        [
	            'label' => esc_html__( 'Link Email', 'bdevs-elementor' ),
	            'type' => \Elementor\Controls_Manager::TEXT,
	            'default' => esc_html__( 'mailto:jenifer@contact.com', 'bdevs-elementor' ),
	            'label_block' => true,
	        ]
	    );

	    $this->end_controls_section();

	    $this->start_controls_section(
			'section_content_layout3',
			[
				'label' => esc_html__( 'Social Network', 'bdevs-elementor' ),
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
						'label'       => esc_html__( 'Select Type', 'bdevs-elementor' ),
						'type'        => Controls_Manager::SELECT,
						'dynamic'     => [ 'active' => true ],
						'options'   => [
								'1' => esc_html__( 'Icon Class', 'bdevs-elementor' ),
								'2'  => esc_html__( 'Icon Image', 'bdevs-elementor' ),
							],
							'default'   => '1',
						'label_block' => true,
					],
					[
						'name'    => 'icon_image',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => esc_html__( '' , 'bdevs-elementor' ),
						'condition' => [
		                    'chose_style' => ['2']
		                ],
					],
	                [
	                    'name' => 'icon',
	                    'label' => esc_html__( 'Icon Class', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXT,
	                    'default' => 'fa-facebook-f',
	                    'label_block' => true,
	                    'condition' => [
		                    'chose_style' => ['1']
		                ],
	                ],
	                [
	                    'name' => 'link_social',
	                    'label' => esc_html__( 'Link Social', 'bdevs-elementor' ),
	                    'type' => Controls_Manager::TEXTAREA,
	                    'placeholder' => 'https://your-link.com',
	                ],
                ],
                'title_field' => '{{{ icon }}}',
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
		<div class="tp-team-details pb-95 pt-140 p-relative">
         <div class="container-1230 container">
            <div class="row gx-24">
               <div class="col-lg-6 mb-30" data-anime='{ "translateX": [-50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                  <div class="atropos" data-atropos>
                     <div class="atropos-scale">
                         <div class="atropos-rotate">
                             <div class="atropos-inner text-center w-100 overflow-visible">
                                 <div data-atropos-offset="-5">
                                    <div class="tp-team-med-details-thumb p-relative h-100 mr-40">
                                       <?php if (!empty($settings['featured_image']['url'])) : ?>
                                       <img class="w-100 thumb tp-round-6" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="thumb">
                                       <?php endif; ?>
                                       <?php if (!empty($settings['icon_image']['url']) || !empty($settings['count']) || !empty($settings['box_text'])) :?>
                                       <div class="complite-operation p-absolute tp-round-10 text-center">
                                       	  <?php if (!empty($settings['icon_image']['url'])) : ?>
                                          <span class="icon mb-15 tp-bg-theme-1 text-center rounded-circle d-inline-block">
                                             <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                                          </span>
                                          <?php endif; ?>
                                          <h3 class="tp-ff-poppins fw-600 mb-0 fs-48 ls-m-4 tp-text-common-white"><?php echo wp_kses_post($settings['count']); ?></h3>
                                          <span class="tp-ff-roboto fs-16 tp-text-common-white"><?php echo wp_kses_post($settings['box_text']); ?></span>
                                       </div>
                                       <?php endif; ?>
                                    </div>
                                 </div>
                             </div> 
                         </div>
                     </div>
                 </div>
               </div>
               <div class="col-lg-6"  data-anime='{ "translateX": [50, 0], "opacity": [0,1], "duration": 1200, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                  <div class="tp-team-med-details-content ml-40 tp-round-10 mb-30">
                     <div class="tp-team-med-details-title">
                     	<?php if (!empty($settings['subtitle'])) : ?>
                        <span class="tp-ff-roboto fs-18 tp-text-grey-1 mb-5 d-inline-block"><?php echo wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])) : ?>
                        <h3 class="tp-ff-poppins fw-500 fs-36 fs-xs-30 ls-m-2 tp-text-common-black-4 mb-30"><?php echo wp_kses_post($settings['title']); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($settings['description'])) : ?>
                        <p class="tp-ff-roboto tp-text-grey-1 ls-0"><?php echo wp_kses_post($settings['description']); ?></p>
                        <?php endif; ?>
                     </div>
                     <div class="tp-bg-grey-10 tp-team-med-details-social p-relative">
                        <span class="tp-team-med-details-tringle">
                           <svg width="26" height="23" viewBox="0 0 26 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M13 23L25.9904 0.5H0.00961876L13 23Z" fill="white" />
                            </svg>
                        </span>
                        <?php if (!empty($settings['phone'])) : ?>
                        <span class="d-block mb-15">
                           <a href="<?php echo wp_kses_post($settings['link_phone']); ?>" class="tp-ff-poppins fs-18 ls-m-1 tp-text-common-black-4">
                              <svg class="mr-10" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M11 1C11 1 13.1999 1.19999 15.9998 3.9999C18.7997 6.79981 18.9997 8.99973 18.9997 8.99973" stroke="#6C60DC" stroke-width="1.5" stroke-linecap="round" />
                                 <path d="M11.208 4.53467C11.208 4.53467 12.1979 4.8175 13.6828 6.30238C15.1677 7.78725 15.4505 8.77716 15.4505 8.77716" stroke="#6C60DC" stroke-width="1.5" stroke-linecap="round" />
                                 <path d="M1.00655 6.93344C0.934217 8.84152 1.41711 12.0819 4.66758 15.3324C5.45176 16.1166 6.23536 16.7397 6.9998 17.2327M2.53775 3.93769C3.93066 2.54479 6.153 2.73193 7.03739 4.31662L7.68638 5.47951C8.27206 6.52895 8.03695 7.90565 7.11451 8.82809C7.1145 8.82809 7.1145 8.82809 7.1145 8.8281C7.11439 8.82821 5.99571 9.9471 8.02428 11.9757C10.0522 14.0036 11.171 12.8863 11.1719 12.8854C11.1719 12.8854 11.1719 12.8854 11.1719 12.8854C12.0943 11.963 13.471 11.7279 14.5204 12.3136L15.6833 12.9626C17.268 13.8469 17.4552 16.0693 16.0623 17.4622C15.2253 18.2992 14.2 18.9504 13.0665 18.9934C12.2525 19.0243 11.196 18.9541 9.9997 18.611" stroke="#6C60DC" stroke-width="1.5" stroke-linecap="round" />
                              </svg>
                              <?php echo wp_kses_post($settings['phone']); ?></a>
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($settings['email'])) : ?>
                        <span class="d-block">
                           <a href="<?php echo wp_kses_post($settings['link_email']); ?>" class="tp-ff-poppins fs-18 ls-m-1 tp-text-common-black-4">
                              <svg class="mr-10" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M6.8 9.99937C6.8 10.2203 6.62091 10.3994 6.4 10.3994C6.17909 10.3994 6 10.2203 6 9.99937C6 9.77845 6.17909 9.59937 6.4 9.59937C6.62091 9.59937 6.8 9.77845 6.8 9.99937ZM10.4 9.99937C10.4 10.2203 10.2209 10.3994 10 10.3994C9.77909 10.3994 9.6 10.2203 9.6 9.99937C9.6 9.77845 9.77909 9.59937 10 9.59937C10.2209 9.59937 10.4 9.77845 10.4 9.99937ZM14 9.99937C14 10.2203 13.8209 10.3994 13.6 10.3994C13.3791 10.3994 13.2 10.2203 13.2 9.99937C13.2 9.77845 13.3791 9.59937 13.6 9.59937C13.8209 9.59937 14 9.77845 14 9.99937Z" fill="#072032" stroke="#6C60DC" />
                                 <path d="M14.5 2.20404C13.1762 1.43827 11.6393 1 10 1C5.02944 1 1 5.02944 1 10C1 11.4397 1.33805 12.8005 1.93912 14.0072C2.09884 14.3279 2.15201 14.6945 2.05941 15.0406L1.52336 17.044C1.29066 17.9137 2.08631 18.7093 2.95601 18.4766L4.95945 17.9406C5.30554 17.848 5.67209 17.9012 5.99278 18.0609C7.19953 18.6619 8.56029 19 10 19C14.9706 19 19 14.9706 19 10C19 8.36071 18.5617 6.82378 17.796 5.5" stroke="#6C60DC" stroke-width="1.5" stroke-linecap="round" />
                              </svg>
                              <?php echo wp_kses_post($settings['email']); ?></a>
                        </span>
                        <?php endif; ?>
                        <span class="tp-process-med-border d-block w-100 mt-35 pb-35"></span>
                        <?php if (!empty($settings['tabs'])) : ?>
                        <div class="tp-footer-digi-sicial tp-team-lwr-social">
                           <?php
		                       foreach ( $settings['tabs'] as $item ) : 
		                   ?>
		                   <?php if( wp_kses_post($item['chose_style']) == '1'): ?>
                           <a href="<?php print wp_kses_post($item['link_social']); ?>"><i class="fa-brands <?php print wp_kses_post($item['icon']); ?>"></i></a>
                           <?php elseif( wp_kses_post($item['chose_style']) == '2'): ?>
                           <a href="<?php print wp_kses_post($item['link_social']); ?>">
                              <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
                           </a>
                           <?php endif; ?>
                           <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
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