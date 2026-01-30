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
class BdevsAboutCurrency extends \Elementor\Widget_Base {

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
      return 'bdevs-about-currency';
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
      return __( 'About Currency', 'bdevs-elementor' );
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
      return [ 'currency-elementor' ];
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
         'featured_image',
         [
            'label'   => esc_html__( 'Featured Image', 'bdevs-elementor' ),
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

      $this->end_controls_section();

      $this->start_controls_section(
         'section_content_heading2',
         [
            'label' => esc_html__( 'Feature List', 'bdevs-elementor' ),
         ]  
      );

      $this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                  [
                     'name'    => 'icon_image',
                     'label'   => esc_html__( 'Image', 'bdevs-elementor' ),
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
                  [
                     'name' => 'text',
                     'label' => esc_html__( 'Text', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXTAREA,
                     'default' => 'Text',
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

      $this->end_controls_section();

   }

   public function render() {
      $settings  = $this->get_settings_for_display();
      extract($settings); ?>
         <div id="about" class="tp-about-area tp-currency-bg pb-110">
            <div class="container container-1230">
               <div class="row gx-24 align-items-center">
                  <div class="col-lg-6">
                     <div class="tp-about-cpc-thumb mb-30">
                        <?php if (!empty($settings['featured_image']['url'])): ?>
                        <img data-parallax='{"y": 70, "smoothness": 30}' src="<?php echo wp_kses_post($settings['featured_image']['url']); ?>" alt="">
                        <?php endif; ?>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="tp-about-cpc-content mb-30" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <?php if (!empty($settings['subtitle'])): ?>
                        <span class="tp-section-cpc-subtitle tp-round-4 mb-20 tp-ff-poppins fw-600 tp-text-common-greyish d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($settings['title'])): ?>
                        <h2 class="tp-ff-poppins tp-text-common-white fs-50 fs-lg-45 fw-600 ls-m-2 mb-20"><?php print wp_kses_post($settings['title']); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($settings['description'])): ?>
                        <p class="tp-text-rgba-3 para tp-ff-roboto ls-0 lh-30 mb-30"><?php print wp_kses_post($settings['description']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($settings['tabs'])): ?>
                        <div class="tp-about-med-list mb-50">
                           <ul>
                              <?php
                                 $total = count($settings['tabs']);
                                 $i=0;
                                 foreach ( $settings['tabs'] as $item ) : 
                                 $i++;
                                 $mb_class = ($i === $total) ? '' : 'mb-15';
                              ?>
                              <li>
                                 <div class="d-flex align-items-center dvdr <?php echo esc_attr($mb_class); ?>">
                                    <?php if (!empty($item['icon_image']['url'])): ?>
                                    <span class="icon rounded-circle text-center mr-15">
                                       <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                                    </span>
                                    <?php endif; ?>
                                    <h5 class="tp-ff-poppins fw-500 fs-18 ls-m-2 tp-text-common-white lh-22"><?php print wp_kses_post($item['title']); ?></h5>
                                 </div>
                                 <?php if (!empty($item['text'])) : ?>
                                 <p class="tp-text-rgba-3 tp-ff-roboto ls-0 lh-24"><?php print wp_kses_post($item['text']); ?></p>
                                 <?php endif; ?>
                              </li>
                              <?php endforeach; ?>
                           </ul>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['btn_text'])): ?>
                        <div class="tp-about-med-btn-wrap d-flex flex-wrap">
                           <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-cpc-lg tp-btn-gradient tp-btn-gradient-cpc tp-btn-switch-animation tp-round-4 fs-16 ls-m-2 tp-text-common-white hover-text-white fw-500 d-inline-block text-center tp-ff-poppins">
                              <?php print wp_kses_post($settings['btn_text']); ?>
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