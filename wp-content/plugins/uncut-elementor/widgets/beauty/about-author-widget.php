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
class BdevsAboutAuthorBeauty extends \Elementor\Widget_Base {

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
      return 'bdevs-about-author-beauty';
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
      return __( 'About Author Beauty', 'bdevs-elementor' );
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
      return [ 'about-author' ];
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
            'label' => esc_html__( 'About Author', 'bdevs-elementor' ),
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
                 'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'client_image',
         [
            'label'   => esc_html__( 'Client Image', 'bdevs-elementor' ),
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
            'default'      => __('4k+', 'bdevs-elementor'),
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
            'condition' => [
                 'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'text_img',
         [
            'label'       => __( 'Text Image', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Text Image', 'bdevs-elementor'),
            'label_block' => true,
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
         'icon_image',
         [
            'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
         'text',
         [
            'label'       => __( 'Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Text', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
            ],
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
         'author_image',
         [
            'label'   => esc_html__( 'Author Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

      $this->add_control(
         'author',
         [
            'label'       => __( 'Author', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Author', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

      $this->add_control(
         'info',
         [
            'label'       => __( 'Info', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Info', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
         'social_icon',
         [
            'label'       => __( 'Social Icon', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('fa-facebook-f', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'link_social',
         [
            'label'       => __( 'Link Social', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('https://www.facebook.com/', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_2']
            ],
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
      <div class="tp-about-area pb-100 pt-140 p-relative">
         <div class="container-1230 container">
            <div class="row gx-24">
               <div class="col-lg-6 mb-30">
                  <div class="tp-process-med-thumb tp-process-salon-thumb p-relative mr-80" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php if (!empty($settings['featured_image']['url'])): ?>
                     <img class="w-100 thumb tp-round-6" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="thumb">
                     <?php endif; ?>
                     <div class="patients p-absolute">
                        <?php if (!empty($settings['count'])) : ?>
                        <h3 class="tp-ff-poppins fw-600 mb-0 fs-60 ls-m-4 tp-text-common-white"><?php print wp_kses_post($settings['count']); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($settings['text_img'])) : ?>
                        <span class="tp-ff-roboto fs-18 tp-text-common-white lh-24"><?php print wp_kses_post($settings['text_img']); ?></span>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 d-flex align-items-center">
                  <div class="tp-process-med-content mr-80 mb-30" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-text-theme-3 fw-600 mb-20 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-yeseva fw-400 mb-20 fs-50 fs-xs-40 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['text'])) : ?>
                     <div class="d-flex">
                        <?php if (!empty($settings['icon_image']['url'])): ?>
                        <span class="mr-20 mt-5">
                           <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                        <p class="tp-text-grey-11 tp-ff-roboto ls-0 lh-30 mb-10"><?php print wp_kses_post($settings['text']); ?></p>
                     </div>
                     <?php endif; ?>
                     <?php if (!empty($settings['description'])) : ?>
                     <p class="tp-text-grey-11 tp-ff-roboto ls-0 lh-30 mb-35"><?php print wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                     <span class="tp-process-med-border d-block w-100"></span>
                     <div class="d-flex align-items-center pt-45">
                        <?php if (!empty($settings['author_image']['url'])): ?>
                        <img class="rounded-circle mr-15" src="<?php echo wp_kses_post($settings['author_image']['url']); ?>" alt="">
                        <?php endif; ?>
                        <div class="info">
                           <h5 class="tp-ff-yeseva tp-text-common-sky fw-400 ls-m-2 fs-20 lh-1 mb-5"><?php print wp_kses_post($settings['author']); ?></h5>
                           <span class="tp-ff-roboto tp-text-grey-11 fs-16"><?php print wp_kses_post($settings['info']); ?></span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-testimonial-area p-relative pt-45 pb-110 fix">
         <?php if (!empty($settings['shape_image']['url'])): ?>
         <img class="tp-testimonial-salon-green-leaf" data-parallax='{"x": 50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
         <?php endif; ?>
         <div class="container container-1230">
             <div class="row align-items-end">
                 <div class="col-lg-6">
                     <div class="tp-testimonial-cpr-thumb mr-70 mb-30 p-relative" data-anime='{ "el": "childs", "translateX": [-20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                         <?php if (!empty($settings['featured_image']['url'])): ?>
                         <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="tes">
                         <?php endif; ?>
                         <div class="tp-testimonial-cpr-2-shape tp-bg-common-white tp-round-10 p-absolute">
                             <div class="counter-style-01 mb-5 d-flex align-items-center justify-content-center">
                                 <?php if (!empty($settings['client_image']['url'])): ?>
                                 <img class="tes-img mr-5" src="<?php echo wp_kses_post($settings['client_image']['url']); ?>" alt="">
                                 <?php endif; ?>
                                 <div class="d-inline-block mr-15">
                                     <span class="vertical-counter fw-700 lh-110-per tp-round-10 tp-text-theme-3 text-uppercase mb-0 ls-m-4 d-inline-flex fs-44 fs-sm-30 tp-ff-roboto" data-text="<?php print wp_kses_post($settings['suffix']); ?>" data-to="<?php print wp_kses_post($settings['count']); ?>"></span>
                                 </div>
                             </div>
                             <?php if (!empty($settings['text_img'])) : ?>
                             <p class="tp-ff-poppins fw-500 fs-17 ls-m-2 tp-text-grey-11"><i class="mr-5 fa-sharp fa-solid fa-star"></i><?php print wp_kses_post($settings['text_img']); ?> </p>
                             <?php endif; ?>
                         </div>
                     </div>
                 </div>
                 <div class="col-lg-6">
                     <div class="tp-testimonial-cpr-2-content mb-55" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <?php if (!empty($settings['subtitle'])) : ?>
                        <span class="tp-text-theme-3 fw-600 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])) : ?>
                        <h2 class="tp-ff-yeseva fw-400 mb-20 fs-50 fs-xs-45 ls-m-2 tp-text-common-sky lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($settings['description'])) : ?>
                         <p class="tp-text-grey-11 mb-45 lh-30 tp-ff-poppins fs-16"><?php print wp_kses_post($settings['description']); ?></p>
                         <?php endif; ?>
                         <div class="tp-testimonial-cpr-2-user">
                             <?php if (!empty($settings['author_image']['url'])): ?>
                             <img class="rounded-circle" src="<?php echo wp_kses_post($settings['author_image']['url']); ?>" alt="user">
                             <?php endif; ?>
                             <?php if (!empty($settings['social_icon'])) : ?>
                             <a class="tp-bg-theme-3 d-inline-block text-center rounded-circle tp-text-common-white hover-text-white fs-18 mr-10" href="<?php print wp_kses_post($settings['link_social']); ?>"><i class="fa-brands <?php print wp_kses_post($settings['social_icon']); ?>"></i></a>
                             <?php endif; ?>
                             <span class="tp-ff-poppins fw-600 fs-18 ls-m-2 tp-text-common-sky"><?php print wp_kses_post($settings['author']); ?></span>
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