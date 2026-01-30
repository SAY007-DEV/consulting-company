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
class BdevsAboutLawyer extends \Elementor\Widget_Base {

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
      return 'bdevs-about-lawyer';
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
      return __( 'About Lawyer', 'bdevs-elementor' );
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
      return [ 'lawyer-elementor' ];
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
         'shape_image',
         [
            'label'   => esc_html__( 'Shape Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

      $this->add_control(
         'featured_image_1',
         [
            'label'   => esc_html__( 'Featured Image 1', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

      $this->add_control(
         'featured_image_2',
         [
            'label'   => esc_html__( 'Featured Image 2', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

      $this->add_control(
         'featured_image_3',
         [
            'label'   => esc_html__( 'Featured Image 3', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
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

      $this->end_controls_section();

      $this->start_controls_section(
         'section_content_layout2',
         [
            'label' => esc_html__( 'List Items', 'bdevs-elementor' ),
         ]
      );

      $this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Left Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                 [
                     'name' => 'list_item',
                     'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'default' => 'Text',
                     'label_block' => true,
                 ],
                ],
                'default' => [],
                'title_field' => '{{{ list_item }}}',
            ]
      );

      $this->add_control(
            'tabs2',
            [
                'label' => esc_html__( 'Right Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                 [
                     'name' => 'list_item_2',
                     'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'default' => 'Text',
                     'label_block' => true,
                 ],
                ],
                'default' => [],
                'title_field' => '{{{ list_item_2 }}}',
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

      $this->end_controls_section();

   }

   public function render() {
      $settings  = $this->get_settings_for_display();
      extract($settings); ?>
      <?php if( $chose_style == 'style_1' ): ?>
      <div class="tp-about-area pb-110">
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-xl-7 col-lg-6">
                  <div class="tp-about-lwr-left mr-80 p-relative z-index-1 mb-30">
                     <?php if (!empty($settings['shape_image']['url'])): ?>
                     <img class="tp-about-lwr-shape p-absolute d-none d-sm-block updown" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
                     <?php endif; ?>
                     <div class="row">
                        <?php if (!empty($settings['featured_image_1']['url'])): ?>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="tp-about-lwr-thumb mr-30">
                              <img class="w-100 tp-round-10" data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="">
                           </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['featured_image_2']['url'])): ?>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="tp-about-lwr-thumb ml-25 mt-30">
                              <img class="w-100 tp-round-10" data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
                           </div>
                        </div>
                        <?php endif; ?>
                     </div>
                     <?php if (!empty($settings['featured_image_3']['url'])): ?>
                     <div class="tp-about-lwr-thumb-3 ml-125 mr-175">
                        <img class="w-100 tp-round-10" data-parallax='{"y": 50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_3']['url']); ?>" alt="about">
                     </div>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-xl-5 col-lg-6">
                  <div class="tp-about-lwr-content mt-20 mb-20"  data-anime='{ "el": "childs", "translateX": [30, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php if (!empty($settings['subtitle'])): ?>
                     <span class="fw-600 tp-text-common-apricot mb-20 lh-1"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])): ?>
                     <h2 class="tp-ff-dmserif tp-text-theme-2 fs-50 fw-400 ls-m-1 mb-20"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['description'])): ?>
                     <p class="tp-text-grey-7 ls-0 mb-30"><?php print wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                     <?php if (!empty($settings['tabs']) || !empty($settings['tabs2'])): ?>
                     <div class="row mb-35">
                        <div class="col-lg-6 col-md-4 col-sm-6">
                           <div class="tp-about-lwr-list">
                              <ul>
                                 <?php
                                    foreach ( $settings['tabs'] as $item ) : 
                                 ?>
                                 <li><i class="fa-sharp fa-solid fa-angle-right"></i><?php print wp_kses_post($item['list_item']); ?></li>
                                 <?php endforeach; ?>
                              </ul>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-4 col-sm-6">
                           <div class="tp-about-lwr-list">
                              <ul>
                                 <?php
                                    foreach ( $settings['tabs2'] as $item ) : 
                                 ?>
                                 <li><i class="fa-sharp fa-solid fa-angle-right"></i><?php print wp_kses_post($item['list_item_2']); ?></li>
                                 <?php endforeach; ?>
                              </ul>
                           </div>
                        </div>
                     </div>
                     <?php endif; ?>
                     <div class="tp-hero-lwr-btn">
                        <?php if (!empty($settings['btn_text'])): ?>
                        <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-lwr-xl mb-10 mr-25 d-inline-block lh-0 tp-round-6 fs-16 tp-bg-theme-2 ls-0 tp-btn-switch-animation tp-text-common-white hover-text-white fw-500">
                           <span class="d-flex align-items-center justify-content-center">
                              <span class="btn-text"> <?php print wp_kses_post($settings['btn_text']); ?></span>
                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                              <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                           </span> 
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($settings['phone'])): ?>
                        <a href="<?php print wp_kses_post($settings['link_phone']); ?>" class="fw-500 mb-10 d-inline-block fs-16 tp-text-theme-2 ls-0">
                           <?php if (!empty($settings['icon_image']['url'])): ?>
                           <span class="mr-5">
                              <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                           </span>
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
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-about-area pb-100 pt-140">
         <div class="container container-1230">
            <div class="row gx-24">
               <div class="col-lg-6">
                  <div class="tp-about-lwr-left mr-80 p-relative z-index-1 mb-30">
                     <div class="row">
                        <div class="col-lg-9 col-md-8 col-sm-9">
                           <div class="tp-about-lwr-2-thumb p-relative">
                              <?php if (!empty($settings['shape_image']['url'])): ?>
                              <span class="tp-about-lwr-2-shape p-absolute rounded-circle tp-bg-common-apricot d-inline-block text-center" data-parallax='{"y": -50, "smoothness": 30}'>
                                 <img src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
                              </span>
                              <?php endif; ?>
                              <?php if (!empty($settings['featured_image_1']['url'])): ?>
                              <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="">
                              <?php endif; ?>
                              <?php if (!empty($settings['featured_image_2']['url'])): ?>
                              <div class="tp-about-lwr-2-thumb-1 float-end">
                                 <img class="w-100 tp-round-10" data-parallax='{"y": -50, "smoothness": 30}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
                              </div>
                              <?php endif; ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-about-lwr-content mt-40 mb-20">
                     <div data-anime='{ "el": "childs", "translateX": [30, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <?php if (!empty($settings['subtitle'])): ?>
                        <span class="fw-600 tp-text-common-apricot d-inline-block mb-15 lh-1"><?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])): ?>
                        <h2 class="tp-ff-dmserif tp-text-theme-2 fs-50 fs-xs-40 lh-1 fw-400 ls-m-1 mb-25"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                     </div>
                     <div class="tp-about-lwr-2-list" data-anime='{ "el": "childs", "translateX": [30, 0], "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <?php if (!empty($settings['description'])): ?>
                        <p class="tp-text-grey-7 ls-0 mb-30"><?php print wp_kses_post($settings['description']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($settings['tabs']) || !empty($settings['tabs2'])): ?>
                        <div class="row mb-35">
                           <div class="col-lg-6 col-md-4 col-sm-6">
                              <div class="tp-about-lwr-list">
                                 <ul>
                                    <?php
                                       foreach ( $settings['tabs'] as $item ) : 
                                    ?>
                                    <li><i class="fa-sharp fa-solid fa-angle-right"></i><?php print wp_kses_post($item['list_item']); ?></li>
                                    <?php endforeach; ?>
                                 </ul>
                              </div>
                           </div>
                           <div class="col-lg-6 col-md-4 col-sm-6">
                              <div class="tp-about-lwr-list">
                                 <ul>
                                    <?php
                                       foreach ( $settings['tabs2'] as $item ) : 
                                    ?>
                                    <li><i class="fa-sharp fa-solid fa-angle-right"></i><?php print wp_kses_post($item['list_item_2']); ?></li>
                                    <?php endforeach; ?>
                                 </ul>
                              </div>
                           </div>
                        </div>
                        <?php endif; ?>
                        <div class="tp-hero-lwr-btn">
                           <?php if (!empty($settings['btn_text'])): ?>
                           <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-lwr-xl mb-10 mr-25 d-inline-block lh-0 tp-round-6 fs-16 tp-bg-theme-2 ls-0 tp-btn-switch-animation tp-text-common-white hover-text-white fw-500">
                              <span class="d-flex align-items-center justify-content-center">
                                 <span class="btn-text"> <?php print wp_kses_post($settings['btn_text']); ?></span>
                                 <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                                 <span class="btn-icon"><i class="fa-sharp fa-solid fa-angle-right"></i></span>
                              </span> 
                           </a>
                           <?php endif; ?>
                           <?php if (!empty($settings['phone'])): ?>
                           <a href="<?php print wp_kses_post($settings['link_phone']); ?>" class="fw-500 mb-10 d-inline-block fs-16 tp-text-theme-2 ls-0">
                              <?php if (!empty($settings['icon_image']['url'])): ?>
                              <span class="mr-5">
                                 <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                              </span>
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