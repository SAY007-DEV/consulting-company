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
class BdevsAboutBeauty extends \Elementor\Widget_Base {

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
      return 'bdevs-about-beauty';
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
      return __( 'About Beauty', 'bdevs-elementor' );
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
      return [ 'beauty-elementor' ];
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
            'label' => esc_html__( 'About', 'bdevs-elementor' ),
         ]  
      );

      $this->add_control(
         'chose_style',
         [
            'label'     => esc_html__( 'Select Style', 'bdevs-elementor' ),
            'type'      => Controls_Manager::SELECT,
            'options'   => [
               'style_1' => esc_html__( 'Home Page', 'bdevs-elementor' ),
               'style_2' => esc_html__( 'About Page', 'bdevs-elementor' ),
            ],
            'default'   => 'style_1',
         ]
      );

      $this->add_control(
         'featured_image_1',
         [
            'label'   => esc_html__( 'Featured Image 1', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
         'featured_image_2',
         [
            'label'   => esc_html__( 'Featured Image 2', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_1']
            ],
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
         'shape_image',
         [
            'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_1']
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
         'shape_image_3',
         [
            'label'   => esc_html__( 'Shape Image 3', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'count',
         [
            'label'       => __( 'Count', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('25%', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
         'text',
         [
            'label'       => __( 'Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('OFF', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
            ],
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
               'condition' => [
                    'chose_style' => ['style_1']
                ],
           ]
       );

       $this->add_control(
           'btn_link',
           [
               'label' => esc_html__( 'Button Link', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
               'condition' => [
                    'chose_style' => ['style_1']
                ],
           ]
       );

       $this->add_control(
           'video',
           [
               'label' => esc_html__( 'Link Video', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXTAREA,
               'placeholder' => 'https://your-link.com',
               'condition' => [
                    'chose_style' => ['style_1']
                ],
           ]
       );

       $this->add_control(
           'video_text',
           [
               'label' => esc_html__( 'Video Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Watch About Salon', 'bdevs-elementor' ),
               'label_block' => true,
               'condition' => [
                    'chose_style' => ['style_1']
                ],
           ]
       );

      $this->add_control(
         'bottom_image',
         [
            'label'   => esc_html__( 'Bottom Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'bottom_text',
         [
            'label'       => __( 'Bottom Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Bottom Text', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_2']
            ],
         ]
      );

      $this->end_controls_section();

      $this->start_controls_section(
         'section_content_heading3',
         [
            'label' => esc_html__( 'Box', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_2']
            ],
         ]  
      );

      $this->add_control(
         'transparent_text',
         [
            'label'       => __( 'Transparent Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('20', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

      $this->add_control(
         'ex_text',
         [
            'label'       => __( 'Experience Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Years of<br> experience', 'bdevs-elementor'),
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
         'count_2',
         [
            'label'       => __( 'Count', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('15', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

      $this->add_control(
         'suffix',
         [
            'label'       => __( 'Suffix', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('K', 'bdevs-elementor'),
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
         'section_content_heading2',
         [
            'label' => esc_html__( 'About List', 'bdevs-elementor' ),
         ]  
      );

      $this->add_control(
            'about_list',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                  [
                     'name'    => 'icon_image',
                     'label'   => esc_html__('Icon Image', 'bdevs-elementor' ),
                     'type'    => Controls_Manager::MEDIA,
                     'dynamic' => [ 'active' => true ],
                     'default'     => esc_html__( '' , 'bdevs-elementor' ),
                  ],
                 [
                     'name' => 'title',
                     'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'default' => 'Title',
                     'label_block' => true,
                 ],
                ],
                'default' => [],
                'title_field' => '{{{ title }}}',
            ]
      );

      $this->end_controls_section();

      /** 
      *  Layout section 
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

      $this->add_control(
         'show_box',
         [
            'label'   => esc_html__( 'Show Box (About Page)', 'bdevs-elementor' ),
            'type'    => Controls_Manager::SWITCHER,
            'default' => 'yes',
         ]
      );

      $this->end_controls_section();

   }

   public function render() {
      $settings  = $this->get_settings_for_display();
      extract($settings); ?>
      <?php if( $chose_style == 'style_1' ): ?>
      <div class="tp-about-area-start pt-100 pb-70">
         <div class="container container-1230">
            <div class="row gx-24 align-items-center">
               <div class="col-lg-6">
                  <div class="tp-about-salon-thumb-wrap p-relative">
                     <?php if (!empty($settings['featured_image_1']['url'])): ?>
                     <div data-parallax='{"y": 40, "smoothness": 20}'>
                        <img class="tp-about-salon-thumb" src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="">
                     </div>
                     <?php endif; ?>
                     <?php if (!empty($settings['featured_image_2']['url'])): ?>
                     <img class="tp-about-salon-flower rotate-infinite-2 tp-round-100 d-none d-sm-block" src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
                     <?php endif; ?>
                     <?php if (!empty($settings['text']) || !empty($settings['count']) || !empty($settings['shape_image']['url'])) : ?>
                     <div class="tp-about-salon-offer" data-parallax='{"y": -40, "smoothness": 20}'>
                        <div class="d-inline-block p-relative">
                           <?php if (!empty($settings['shape_image']['url'])): ?>
                           <img class="rotate-infinite tp-round-100" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
                           <?php endif; ?>
                           <div class="text-center tp-about-salon-offer-content">
                              <?php if (!empty($settings['count'])) : ?>
                              <h2 class="tp-ff-yeseva fw-400 fs-65 fs-xs-45 ls-m-5 tp-text-theme-3 mb-0 lh-1"><?php print wp_kses_post($settings['count']); ?></h2>
                              <?php endif; ?>
                              <?php if (!empty($settings['text'])) : ?>
                              <span class="tp-ff-yeseva fw-400 fs-26 ls-1 text-uppercase tp-text-common-sky lh-1"><?php print wp_kses_post($settings['text']); ?></span>
                              <?php endif; ?>
                           </div>
                        </div>
                     </div>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-about-salon-content ml-30 mr-100 mb-20" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-ff-roboto fw-700 fs-16 tp-text-theme-3 ls-0 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-yeseva mb-35 fw-400 fs-50 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['about_list'])) : ?>
                     <div class="tp-about-salon-feature-list mb-25 d-flex align-items-center flex-wrap">
                        <?php $i=0;
                           foreach ( $settings['about_list'] as $item ) :
                           $i++;
                        ?>
                        <?php if($i % 2== 1){ ?>
                        <span class="tp-ff-yeseva mb-10 fw-400 mr-30 fs-18 tp-round-10 tp-bg-common-white tp-text-common-sky d-flex align-items-center">
                           <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
                           <?php echo wp_kses_post($item['title']); ?></span>
                        <?php }else{ ?>
                        <span class="tp-ff-yeseva mb-10 fw-400 fs-18 tp-round-10 tp-bg-common-white tp-text-common-sky d-flex align-items-center">
                           <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
                           <?php echo wp_kses_post($item['title']); ?></span>
                        <?php } ?>
                        <?php endforeach; ?>
                     </div>
                     <?php endif; ?>
                     <?php if (!empty($settings['description'])) : ?>
                     <p class="tp-ff-roboto fs-16 tp-text-grey-11 lh-30 ls-0 mb-45"><?php print wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                     <div class="d-flex align-items-center flex-wrap">
                        <?php if (!empty($settings['btn_text'])) : ?>
                        <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text mr-30 mb-20 fs-16 bg-hover-black p-relative tp-round-10 d-inline-block hover-text-white tp-bg-theme-3 tp-text-common-white fw-500 tp-ff-roboto lh-26">
                           <span class="tp-btn-salon-lg">
                              <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
                           </span>
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($settings['video'])) : ?>
                        <div class="d-flex align-items-center mb-20">
                           <a class="tp-about-salon-video popup-video d-inline-block text-center mr-15"
                              href="<?php print wp_kses_post($settings['video']); ?>">
                              <span class="tp-text-common-sky fs-12"><i class="fa-sharp fa-solid fa-play"></i></span>
                           </a>
                           <span class="tp-ff-roboto fw-500 fs-16 tp-text-common-sky"><?php print wp_kses_post($settings['video_text']); ?> </span>
                        </div>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
         <?php elseif( $chose_style == 'style_2' ): ?>
         <div class="tp-about-area pb-110 p-relative">
            <?php if (!empty($settings['shape_image_1']['url'])): ?>
            <div  class="tp-price-salon-shape tp-about-salon-2-shape-3 p-absolute">
               <img data-parallax='{"y": -300, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
            </div>
            <?php endif; ?>
            <div class="container container-1230">
               <div class="row gx-24 align-items-center">
                  <div class="col-lg-6 mb-30">
                     <div class="tp-about-salon-2-thumb p-relative pl-80 pr-80">
                        <?php if (!empty($settings['featured_image']['url'])): ?>
                        <img class="tp-round-6 p-relative z-index-1 w-100" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="details">
                        <?php endif; ?>
                        <?php if (!empty($settings['shape_image_2']['url'])): ?>
                        <div class="tp-about-salon-2-shape p-absolute d-none d-sm-block">
                           <img data-parallax='{"y": 60, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
                        </div>
                        <?php endif; ?>
                        <?php if ( $settings['show_box'] ) : ?>
                        <div class="tp-testimonial-cpr-2-shape fix tp-about-salon-count text-center tp-bg-common-white tp-round-10 p-absolute z-index-2" data-parallax='{"y": -60, "smoothness": 20}'>
                           <h3 class="tp-about-salon-transparent-text tp-ff-jakarta ls-m-2 text-uppercase"><?php print wp_kses_post($settings['transparent_text']); ?></h3>
                           <p class="tp-ff-roboto fw-500 tp-text-theme-3 lh-22 d-block"><?php print wp_kses_post($settings['ex_text']); ?></p> 
                           <div class="counter-style-01 mb-5 d-flex align-items-center justify-content-center">
                               <?php if (!empty($settings['client_image']['url'])): ?>
                               <img class="tes-img mr-5" src="<?php echo wp_kses_post($settings['client_image']['url']); ?>" alt="">
                               <?php endif; ?>
                               <div class="d-inline-block mr-15">
                                   <span class="fw-700 lh-110-per vertical-counter tp-text-common-sky text-uppercase mb-0 ls-m-4 d-inline-flex fs-44 fs-sm-30 tp-ff-roboto" data-text="<?php print wp_kses_post($settings['suffix']); ?>" data-to="<?php print wp_kses_post($settings['count_2']); ?>"></span>
                               </div>
                           </div>
                           <p class="tp-ff-roboto fw-500 fs-17 ls-m-2 tp-text-grey-11"><i class="mr-5 fa-sharp fa-solid fa-star"></i><?php print wp_kses_post($settings['client_text']); ?> </p>
                       </div>
                       <?php endif; ?>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="tp-about-salon-content mb-30 mr-45" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <?php if (!empty($settings['shape_image_3']['url'])): ?>
                        <span class="tp-about-salon-emoji d-block text-center tp-bg-theme-3 rounded-circle mb-30">
                           <img src="<?php echo wp_kses_post($settings['shape_image_3']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($settings['subtitle'])) : ?>
                        <span class="tp-ff-roboto fw-700 fs-16 tp-text-theme-3 ls-0 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])) : ?>
                        <h2 class="tp-ff-yeseva mb-30 fw-400 fs-50 fs-xs-40 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($settings['description'])) : ?>
                        <p class="tp-ff-roboto fs-16 tp-text-grey-11 lh-30 ls-0 mb-35"><?php print wp_kses_post($settings['description']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($settings['about_list'])) : ?>
                        <div class="tp-about-salon-feature-list mb-25 d-flex align-items-center flex-wrap">

                           <?php $i=0;
                              foreach ( $settings['about_list'] as $item ) :
                              $i++;
                           ?>
                           <?php if($i % 2== 1){ ?>
                           <span class="tp-ff-yeseva mb-10 fw-400 mr-30 fs-18 tp-round-10 tp-bg-common-white tp-text-common-sky d-flex align-items-center">
                              <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
                              <?php echo wp_kses_post($item['title']); ?></span>
                           <?php }else{ ?>
                           <span class="tp-ff-yeseva mb-10 fw-400 fs-18 tp-round-10 tp-bg-common-white tp-text-common-sky d-flex align-items-center">
                              <img src="<?php print wp_kses_post($item['icon_image']['url']); ?>" alt="">
                              <?php echo wp_kses_post($item['title']); ?></span>
                           <?php } ?>
                           <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['bottom_text'])) : ?>
                        <span class="tp-ff-roboto fs-16 tp-text-grey-11 d-flex align-items-center">
                           <?php if (!empty($settings['bottom_image']['url'])): ?>
                           <img class="mr-10" src="<?php echo wp_kses_post($settings['bottom_image']['url']); ?>" alt="">
                           <?php endif; ?>
                           <?php print wp_kses_post($settings['bottom_text']); ?>
                        </span>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <?php endif; ?>
         <?php if (is_admin())
         { ?>
            <script type="text/javascript">
               $(".vertical-counter").each(function () {
                  var _this = $(this),
                     counterValue = _this.attr("data-to"),
                     individualValue = counterValue.toString().split(""),
                     valueLength = counterValue.length;
                  for (var i = 0; i < valueLength; i++) {
                     _this.append('<span class="vertical-counter-number"><ul><li>0</li><li>1</li><li>2</li><li>3</li><li>4</li><li>5</li><li>6</li><li>7</li><li>8</li><li>9</li></ul></span>');
                  }
                  _this.find(".vertical-counter-number").each(function (index) {
                     $(this).attr("data-to", individualValue[index]);
                  });
               });
            
               if ($(".vertical-counter").length) {
                  function calculateHeight() {
                     $(".vertical-counter").each(function () {
                        var _this = $(this),
                           divHeight = _this.find(".vertical-counter-number").find("li").height();
                        $(this).height(divHeight);
                     });
                  }
                  calculateHeight();

                  $(window).on('resize', function(){
                     calculateHeight();
                  })

                  $(document).on("appear", ".vertical-counter", function (e) {
                     if (!$(this).hasClass("appear")) {
                        $(this).addClass("appear");
                        if ($(window).scrollTop() + getWindowHeight() >= $(".vertical-counter").offset().top) {
                           $(this).find(".vertical-counter-number").each(function () {
                              var _this = $(this),
                                 value = _this.attr("data-to");
                              if (value <= 9) {
                                 anime({ targets: this.querySelector("ul"), translateY: [0, `${-value * 10}%`], duration: 2000, easing: "easeOutCubic" });
                              }
                           });
                        }
                     }
                  });
                  $('a[data-bs-toggle="tab"]').on("shown.bs.tab", function (e) {
                     let hrefT = $(this).attr("href");
                     let activeTabPane = $(`${hrefT}`);
                     activeTabPane.find(".vertical-counter").each(function () {
                        var _this = $(this),
                           value = _this.attr("data-to"),
                           divHeight = _this.find("li").height();
                        _this.height(divHeight);
                        if (value <= 9) {
                           _this.find("ul").css({ transform: "translateY(-" + value * 10 + "%)" });
                        }
                     });
                  });
               }
            </script>
         <?php }  ?>
   <?php
   }

}