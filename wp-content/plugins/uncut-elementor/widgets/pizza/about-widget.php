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
class BdevsAboutPizza extends \Elementor\Widget_Base {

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
      return 'bdevs-about-pizza';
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
      return __( 'About Pizza', 'bdevs-elementor' );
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
      return [ 'pizza-elementor' ];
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
               'style_1' => esc_html__( 'Style 1', 'bdevs-elementor' ),
               'style_2' => esc_html__( 'Style 2', 'bdevs-elementor' ),
               'style_3' => esc_html__( 'Style 3', 'bdevs-elementor' ),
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
                 'chose_style' => ['style_1']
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
                 'chose_style' => ['style_1']
            ],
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
                 'chose_style' => ['style_2']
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
                 'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'shape_text',
         [
            'label'       => __( 'Shape Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Text', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'shape_image_3',
         [
            'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_3']
            ],
         ]
      );

      $this->add_control(
         'featured_image_3',
         [
            'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_3']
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

       $this->add_control(
         'icon_image',
         [
            'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

       $this->add_control(
           'phone',
           [
               'label' => esc_html__( 'Phone Number', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => '+999 23564 7649',
               'label_block' => true,
           ]
       );

       $this->add_control(
           'link_phone',
           [
               'label' => esc_html__( 'Link Phone', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'tel:+999 23564 7649', 'bdevs-elementor' ),
               'label_block' => true,
           ]
      ); 

      $this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                 [
                     'name' => 'list_item',
                     'label' => esc_html__( 'List Item', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'default' => 'List Item',
                     'label_block' => true,
                 ],
                ],
                'default' => [],
                'title_field' => '{{{ list_item }}}',
            ]
      );

      $this->end_controls_section();

      $this->start_controls_section(
         'section_content_heading2',
         [
            'label' => esc_html__( 'Counter List', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]  
      );

      $this->add_control(
            'tabs2',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                 [
                     'name' => 'text',
                     'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXT,
                     'default' => 'Text',
                     'label_block' => true,
                 ],
                 [
                     'name' => 'count',
                     'label' => esc_html__( 'Count', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXT,
                     'default' => '17',
                     'label_block' => true,
                 ],
                 [
                     'name' => 'suffix',
                     'label' => esc_html__( 'Suffix', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXT,
                     'default' => '+',
                     'label_block' => true,
                 ],
                ],
                'default' => [],
                'title_field' => '{{{ text }}}',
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
      <div class="tp-about-area pb-60">
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-lg-6">
                  <div class="tp-about-pizza-content mb-30" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <div class="tp-pizza-title-wrap">
                        <?php if (!empty($settings['subtitle'])): ?>
                        <span class="mb-20 d-inline-block tp-text-theme-5 fw-600 fs-16 ls-2 tp-ff-roboto"><i class="fa-sharp fa-solid fa-minus"></i> <?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])): ?>
                        <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2 mb-15"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($settings['description'])): ?>
                        <p class="tp-text-grey-3 mb-30 ls-2 lh-30 tp-ff-roboto fs-16"><?php print wp_kses_post($settings['description']); ?></p>
                        <?php endif; ?>
                     </div>
                     <?php if (!empty($settings['tabs'])) : ?>
                     <div class="tp-about-pizza-list mb-55">
                        <ul>
                           <?php
                              foreach ( $settings['tabs'] as $item ) : 
                           ?>
                           <li><?php print wp_kses_post($item['list_item']); ?></li>
                           <?php endforeach; ?>
                        </ul>
                     </div>
                     <?php endif; ?>
                     <div class="d-sm-flex align-items-center">
                        <?php if (!empty($settings['btn_text'])): ?>
                        <div class="d-inline-block mr-30 mb-10">
                           <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text tp-bg-theme-5 fs-18 p-relative tp-round-5 d-inline-block tp-text-common-white hover-text-white fw-400 tp-ff-staat ls-6 lh-1 text-uppercase">
                              <span class="tp-btn-pizza-xl">
                                 <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
                              </span>
                           </a>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['phone'])): ?>
                        <a href="<?php print wp_kses_post($settings['link_phone']); ?>" class="tp-ff-staat mb-10 d-inline-block fw-400 ls-6 fs-18 tp-text-common-black-2">
                           <?php if (!empty($settings['icon_image']['url'])): ?>
                           <img class="mr-5" src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                           <?php endif; ?>
                           <?php print wp_kses_post($settings['phone']); ?>
                        </a>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="row align-items-center">
                     <div class="col-lg-8 col-md-8">
                        <div class="tp-about-pizza-thumb p-relative mb-30">
                           <?php if (!empty($settings['shape_image_1']['url']) || !empty($settings['shape_image_2']['url'])): ?>
                           <div class="tp-about-pizza-shape p-relative tp-bg-common-white rounded-circle" data-parallax='{"y": -180, "smoothness": 20}'>
                              <?php if (!empty($settings['shape_image_1']['url'])): ?>
                              <img class="rotate-infinite-2" src="<?php echo wp_kses_post($settings['shape_image_1']['url']); ?>" alt="">
                              <?php endif; ?>
                              <?php if (!empty($settings['shape_image_2']['url'])): ?>
                              <img class="pizza" src="<?php echo wp_kses_post($settings['shape_image_2']['url']); ?>" alt="">
                              <?php endif; ?>
                           </div>
                           <?php endif; ?>
                           <?php if (!empty($settings['featured_image']['url'])): ?>
                           <img class="images w-100 tp-round-6" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
                           <?php endif; ?>
                        </div>
                     </div>
                     <?php if (!empty($settings['tabs2'])) : ?>
                     <div class="col-lg-4 col-md-4">
                        <div class="tp-about-pizza-count counter-style-01 ml-50">
                           <?php
                                 foreach ( $settings['tabs2'] as $item ) : 
                           ?>
                           <div class="tp-counter-it-content mb-45">
                              <span class="vertical-counter d-inline-flex tp-ff-staat fw-400 fs-60 tp-text-theme-5 lh-1 ls-2 mb-0" data-text="<?php print wp_kses_post($item['suffix']); ?>" data-to="<?php print wp_kses_post($item['count']); ?>"></span>
                              <span class="subtitle d-inline-block tp-ff-roboto tp-text-grey-3 fw-400"><?php print wp_kses_post($item['text']); ?></span>
                          </div>
                          <?php endforeach; ?>
                        </div>
                     </div>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
         <?php elseif( $chose_style == 'style_2' ): ?>
         <div class="tp-chose-pizza-area fix tp-chose-pizza-2-wrap pb-160">
            <div class="container container-1230">
               <div class="row">
                  <div class="col-lg-7">
                     <div class="tp-chose-pizza-thumb p-relative mr-70 mb-40"  data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <?php if (!empty($settings['shape_text'])): ?>
                        <div class="tp-hero-pizza-round p-absolute z-index-7">
                           <span class="tp-hero-pizza-round-text p-relative text-center rounded-circle tp-bg-common-lime tp-ff-staat fw-400 fs-36 lh-1 ls-m-2 tp-text-common-black-2">
                              <span class="d-inline-block mt-45 ls-4"><?php print wp_kses_post($settings['shape_text']); ?></span>
                           </span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['featured_image_1']['url'])): ?>
                        <img class="tp-round-6" data-parallax='{"y": -50, "smoothness": 20}'  src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="">
                        <?php endif; ?>
                        <?php if (!empty($settings['featured_image_2']['url'])): ?>
                        <img class="tp-chose-pizza-thumb-2 f-right tp-round-6" data-parallax='{"y": 50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
                        <?php endif; ?>
                     </div>
                  </div>
                  <div class="col-lg-5">
                     <div class="tp-about-pizza-content mb-30" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <div class="tp-pizza-title-wrap">
                           <?php if (!empty($settings['subtitle'])): ?>
                           <span class="mb-20 d-inline-block tp-text-theme-5 fw-600 fs-16 ls-2 tp-ff-roboto"><i class="fa-sharp fa-solid fa-minus"></i> <?php print wp_kses_post($settings['subtitle']); ?></span>
                           <?php endif; ?>
                           <?php if (!empty($settings['title'])): ?>
                           <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2 mb-15"><?php print wp_kses_post($settings['title']); ?></h2>
                           <?php endif; ?>
                           <?php if (!empty($settings['description'])): ?>
                           <p class="tp-text-grey-3 mb-30 ls-2 lh-30 tp-ff-roboto fs-16"><?php print wp_kses_post($settings['description']); ?></p>
                           <?php endif; ?>
                        </div>
                        <?php if (!empty($settings['tabs'])) : ?>
                        <div class="tp-about-pizza-list mb-55">
                           <ul>
                              <?php
                                 foreach ( $settings['tabs'] as $item ) : 
                              ?>
                              <li><?php print wp_kses_post($item['list_item']); ?></li>
                              <?php endforeach; ?>
                           </ul>
                        </div>
                        <?php endif; ?>
                        <div class="d-sm-flex flex-wrap align-items-center">
                           <?php if (!empty($settings['btn_text'])): ?>
                           <div class="d-inline-block mr-30 mb-10">
                              <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text tp-bg-theme-5 fs-18 p-relative tp-round-5 d-inline-block tp-text-common-white hover-text-white fw-400 tp-ff-staat ls-6 lh-1 text-uppercase">
                                 <span class="tp-btn-pizza-xl">
                                    <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
                                 </span>
                              </a>
                           </div>
                           <?php endif; ?>
                           <?php if (!empty($settings['phone'])): ?>
                           <a href="<?php print wp_kses_post($settings['link_phone']); ?>" class="tp-ff-staat mb-10 d-inline-block fw-400 ls-6 fs-18 tp-text-common-black-2">
                              <?php if (!empty($settings['icon_image']['url'])): ?>
                              <img class="mr-5" src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                              <?php endif; ?>
                              <?php print wp_kses_post($settings['phone']); ?>
                           </a>
                           <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <?php elseif( $chose_style == 'style_3' ): ?>
         <div class="tp-about-pizza-area fix tp-about-pizza-3-wrap fix pt-160">
            <div class="container container-1230">
               <div class="row align-items-center">
                  <div class="col-lg-6">
                     <div class="tp-about-pizza-3-thumb p-relative" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <?php if (!empty($settings['shape_image_3']['url'])): ?>
                        <img class="tp-about-pizza-3-shape d-none d-sm-block rounded-circle" src="<?php echo wp_kses_post($settings['shape_image_3']['url']); ?>" alt="">
                        <?php endif; ?>
                        <?php if (!empty($settings['featured_image_3']['url'])): ?>
                        <img class="tp-about-pizza-3-shape-2 f-right tp-round-6 p-relative z-index-1 mb-40" data-parallax='{"y": -40, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_3']['url']); ?>" alt="">
                        <?php endif; ?>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="tp-about-pizza-content mb-30 ml-70" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <div class="tp-pizza-title-wrap">
                           <?php if (!empty($settings['subtitle'])): ?>
                           <span class="mb-20 d-inline-block tp-text-theme-5 fw-600 fs-16 ls-2 tp-ff-roboto"><i class="fa-sharp fa-solid fa-minus"></i> <?php print wp_kses_post($settings['subtitle']); ?></span>
                           <?php endif; ?>
                           <?php if (!empty($settings['title'])): ?>
                           <h2 class="tp-ff-staat fs-60 fs-lg-55 fs-xs-45 fw-400 lh-1 ls-2 tp-text-common-black-2 mb-15"><?php print wp_kses_post($settings['title']); ?></h2>
                           <?php endif; ?>
                           <?php if (!empty($settings['description'])): ?>
                           <p class="tp-text-grey-3 mb-30 ls-2 lh-30 tp-ff-roboto fs-16"><?php print wp_kses_post($settings['description']); ?></p>
                           <?php endif; ?>
                        </div>
                        <?php if (!empty($settings['tabs'])) : ?>
                        <div class="tp-about-pizza-list mb-55">
                           <ul>
                              <?php
                                 foreach ( $settings['tabs'] as $item ) : 
                              ?>
                              <li><?php print wp_kses_post($item['list_item']); ?></li>
                              <?php endforeach; ?>
                           </ul>
                        </div>
                        <?php endif; ?>
                        <div class="d-sm-flex flex-wrap align-items-center">
                           <?php if (!empty($settings['btn_text'])): ?>
                           <div class="d-inline-block mr-30 mb-10">
                              <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text tp-bg-theme-5 fs-18 p-relative tp-round-5 d-inline-block tp-text-common-white hover-text-white fw-400 tp-ff-staat ls-6 lh-1 text-uppercase">
                                 <span class="tp-btn-pizza-xl">
                                    <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
                                 </span>
                              </a>
                           </div>
                           <?php endif; ?>
                           <?php if (!empty($settings['phone'])): ?>
                           <a href="<?php print wp_kses_post($settings['link_phone']); ?>" class="tp-ff-staat mb-10 d-inline-block fw-400 ls-6 fs-18 tp-text-common-black-2">
                              <?php if (!empty($settings['icon_image']['url'])): ?>
                              <img class="mr-5" src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                              <?php endif; ?>
                              <?php print wp_kses_post($settings['phone']); ?>
                           </a>
                           <?php endif; ?>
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