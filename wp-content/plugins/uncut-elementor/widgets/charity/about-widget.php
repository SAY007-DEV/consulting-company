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
class BdevsAboutCharity extends \Elementor\Widget_Base {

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
      return 'bdevs-about-charity';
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
      return __( 'About Charity', 'bdevs-elementor' );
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
      return [ 'charity-elementor' ];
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
         'featured_image_3',
         [
            'label'   => esc_html__( 'Featured Image 3', 'bdevs-elementor' ),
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
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
         'img_text',
         [
            'label'       => __( 'Image Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Image Text', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
            ],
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
         'icon_image',
         [
            'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

      $this->add_control(
         'description_1',
         [
            'label'       => __( 'Description 1', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Write your short description 1 here.', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

      $this->add_control(
         'description_2',
         [
            'label'       => __( 'Description 2', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'default'      => __('Write your short description 2 here.', 'bdevs-elementor'),
            'label_block' => true,
         ]
      );

      $this->add_control(
         'bottom_image',
         [
            'label'   => esc_html__( 'Bottom Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

      $this->add_control(
           'bottom_text',
           [
               'label' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Bottom Text', 'bdevs-elementor' ),
               'label_block' => true,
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
      <div class="tp-about-area pb-100 pt-140 p-relative">
         <div class="container-1230 container">
            <div class="row gx-24">
               <div class="col-lg-6 mb-30">
                  <div class="atropos" data-atropos>
                     <div class="atropos-scale">
                        <div class="atropos-rotate">
                           <div class="atropos-inner">
                              <div class="tp-process-med-thumb tp-process-salon-thumb p-relative mr-80">
                                 <?php if (!empty($settings['featured_image']['url'])): ?>
                                 <img class="w-100 thumb tp-round-6" data-atropos-offset="1" src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="thumb">
                                 <?php endif; ?>
                                 <div class="patients p-absolute">
                                    <?php if (!empty($settings['count'])): ?>
                                    <h3 class="tp-ff-libre fw-700 mb-0 fs-60 ls-m-2 tp-text-common-white"><?php echo wp_kses_post($settings['count']); ?></h3>
                                    <?php endif; ?>
                                    <?php if (!empty($settings['img_text'])): ?>
                                    <span class="tp-ff-open fs-18 tp-text-common-white lh-22"><?php echo wp_kses_post($settings['img_text']); ?></span>
                                    <?php endif; ?>
                                 </div>
                              </div>
                           </div> 
                        </div>
                     </div>
                 </div>
               </div>
               <div class="col-lg-6 d-flex align-items-center">
                  <div class="tp-process-med-content mb-30" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="tp-ff-libre fw-700 mb-40 fs-40 ls-m-1 tp-text-common-black-2"><?php echo wp_kses_post($settings['title']); ?>  <span class="title-underline">
                           <?php if (!empty($settings['text_underline'])): ?>
                           <svg width="145" height="15" viewBox="0 0 145 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" clip-rule="evenodd" d="M0.264924 14.9966C47.4457 4.3766 94.9821 3.22026 141.797 9.81808C142.726 9.94945 144.108 8.81146 144.223 7.05592C144.34 5.26818 143.044 3.86426 142.112 3.71676C94.9457 -3.7761 47.5923 0.255328 0.190245 14.0472C-0.111048 14.1352 -0.0307319 15.0634 0.264924 14.9966Z" fill="#FCB006" />
                           </svg>
                           <?php echo wp_kses_post($settings['text_underline']); ?> 
                           <?php endif; ?>
                        </span>
                     </h2>
                     <div class="tp-about-crt-para mr-80">
                        <div class="d-flex">
                           <?php if (!empty($settings['icon_image']['url'])): ?>
                           <span class="mr-20 mt-5">
                               <img src="<?php echo esc_url($settings['icon_image']['url']); ?>" alt="">
                           </span>
                           <?php endif; ?>
                           <?php if (!empty($settings['description_1'])): ?>
                           <p class="tp-text-grey-4 tp-ff-open ls-0 lh-26 fw-500 mb-10"><?php echo wp_kses_post($settings['description_1']); ?></p>
                           <?php endif; ?>
                        </div>
                        <?php if (!empty($settings['description_2'])): ?>
                        <p class="tp-text-grey-4 tp-ff-open ls-0 lh-26 mb-35"><?php echo wp_kses_post($settings['description_2']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($settings['bottom_text'])): ?>
                        <span class="tp-process-med-border d-block w-100"></span>
                        <div class="d-flex align-items-center pt-45">
                           <?php if (!empty($settings['bottom_image']['url'])): ?>
                           <span class="mr-25">
                              <img src="<?php echo esc_url($settings['bottom_image']['url']); ?>" alt="">
                           </span>
                           <?php endif; ?>
                           <h5 class="tp-ff-libre tp-text-common-black-2 fw-700 ls-m-2 fs-24 lh-1 mb-0"><?php echo wp_kses_post($settings['bottom_text']); ?></h5>
                        </div>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-about-area pb-110 pt-70 p-relative">
         <div class="container-1230 container">
            <div class="row gx-24">
               <div class="col-xxl-7 col-xl-6 col-lg-6">
                  <div class="tp-about-lwr-left tp-about-med-left mr-80 mb-30">
                     <div class="row">
                        <?php if (!empty($settings['featured_image_1']['url'])): ?>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="tp-about-lwr-thumb mr-30">
                              <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="">
                           </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['featured_image_2']['url'])): ?>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="tp-about-lwr-thumb ml-25 mt-70">
                              <img class="w-100 tp-round-10" src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="">
                           </div>
                        </div>
                        <?php endif; ?>
                     </div>
                     <?php if (!empty($settings['featured_image_3']['url'])): ?>
                     <div class="tp-about-lwr-thumb-3 ml-125 mr-175">
                        <img class="w-100 tp-round-10" data-parallax='{"y": -60, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_3']['url']); ?>" alt="about">
                     </div>
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-xxl-5 col-xl-6 col-lg-6 d-flex align-items-center">
                  <div class="tp-process-med-content tp-about-crt-content mb-30" data-anime='{ "el": "childs", "translateX": [20, 0], "opacity": [0,1], "duration": 600, "delay": 300, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <h2 class="tp-ff-libre fw-700 mb-40 fs-40 fs-xs-35 ls-m-1 tp-text-common-black-2"><?php echo wp_kses_post($settings['title']); ?>  
                        <?php if (!empty($settings['text_underline'])): ?>
                        <span class="title-underline">
                           <svg width="145" height="15" viewBox="0 0 145 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" clip-rule="evenodd" d="M0.264924 14.9966C47.4457 4.3766 94.9821 3.22026 141.797 9.81808C142.726 9.94945 144.108 8.81146 144.223 7.05592C144.34 5.26818 143.044 3.86426 142.112 3.71676C94.9457 -3.7761 47.5923 0.255328 0.190245 14.0472C-0.111048 14.1352 -0.0307319 15.0634 0.264924 14.9966Z" fill="#FCB006" />
                           </svg>
                           <?php echo wp_kses_post($settings['text_underline']); ?> 
                           
                        </span>
                        <?php endif; ?>
                     </h2>
                     <div class="tp-about-crt-para">
                        <div class="d-flex">
                           <?php if (!empty($settings['icon_image']['url'])): ?>
                           <span class="mr-20 mt-5">
                               <img src="<?php echo esc_url($settings['icon_image']['url']); ?>" alt="">
                           </span>
                           <?php endif; ?>
                           <?php if (!empty($settings['description_1'])): ?>
                           <p class="tp-text-grey-4 tp-ff-open ls-0 lh-30 mb-10"><?php echo wp_kses_post($settings['description_1']); ?></p>
                           <?php endif; ?>
                        </div>
                        <?php if (!empty($settings['description_2'])): ?>
                        <p class="tp-text-grey-4 tp-ff-open ls-0 lh-30 mb-35"><?php echo wp_kses_post($settings['description_2']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($settings['bottom_text'])): ?>
                        <span class="tp-process-med-border d-block w-100"></span>
                        <div class="d-flex align-items-center pt-45">
                           <?php if (!empty($settings['bottom_image']['url'])): ?>
                           <span class="mr-25">
                              <img src="<?php echo esc_url($settings['bottom_image']['url']); ?>" alt="">
                           </span>
                           <?php endif; ?>
                           <h5 class="tp-ff-libre tp-text-common-black-2 fw-700 ls-m-2 fs-24 lh-1 mb-0"><?php echo wp_kses_post($settings['bottom_text']); ?></h5>
                        </div>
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
         </script>
      <?php }  ?>
   <?php
   }

}