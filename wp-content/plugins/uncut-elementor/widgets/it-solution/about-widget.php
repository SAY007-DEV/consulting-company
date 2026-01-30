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
class BdevsAboutITSolution extends \Elementor\Widget_Base {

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
      return 'bdevs-about-it-solution';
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
      return __( 'About IT Solution', 'bdevs-elementor' );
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
      return [ 'it-solution-elementor' ];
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
           'count',
           [
               'label' => esc_html__( 'Count', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => '99%',
               'label_block' => true,
               'condition' => [
                 'chose_style' => ['style_1']
               ],
           ]
       );

       $this->add_control(
           'box_text',
           [
               'label' => esc_html__( 'Box Text', 'bdevs-elementor' ),
               'type' => \Elementor\Controls_Manager::TEXT,
               'default' => esc_html__( 'Success rate', 'bdevs-elementor' ),
               'label_block' => true,
               'condition' => [
                 'chose_style' => ['style_1']
               ],
           ]
      ); 

      $this->add_control(
         'btn_text',
         [
            'label'       => __( 'Button Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Button', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
              'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'btn_link',
         [
            'label'       => __( 'Button Link', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'placeholder' => 'https://your-link.com',
            'condition' => [
              'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'text_link',
         [
            'label'       => __( 'Text Link', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Text', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
              'chose_style' => ['style_2']
            ],
         ]
      );

      $this->add_control(
         'link_text',
         [
            'label'       => __( 'Link Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXTAREA,
            'placeholder' => 'https://your-link.com',
            'condition' => [
              'chose_style' => ['style_2']
            ],
         ]
      );

      $this->end_controls_section();

      $this->start_controls_section(
         'section_content_layout2',
         [
            'label' => esc_html__( 'List Items', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
            'tabs',
            [
                'label' => esc_html__( 'Items', 'bdevs-elementor' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                 [
                     'name' => 'percent_1',
                     'label' => esc_html__( 'Percent 1', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXT,
                     'default' => '80',
                     'label_block' => true,
                 ],
                 [
                     'name' => 'text_1',
                     'label' => esc_html__( 'Text 1', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXT,
                     'default' => 'Text 1',
                     'label_block' => true,
                 ],
                 [
                     'name' => 'percent_2',
                     'label' => esc_html__( 'Percent 2', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXT,
                     'default' => '90',
                     'label_block' => true,
                 ],
                 [
                     'name' => 'text_2',
                     'label' => esc_html__( 'Text 2', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXT,
                     'default' => 'Text 2',
                     'label_block' => true,
                 ],
                ],
                'default' => [],
            ]
      );

      $this->end_controls_section();

      $this->start_controls_section(
         'section_content_layout3',
         [
            'label' => esc_html__( 'List Items', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_2']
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
                     'name' => 'list_item',
                     'label' => esc_html__( 'List Item', 'bdevs-elementor' ),
                     'type' => Controls_Manager::TEXT,
                     'default' => 'List Item',
                     'label_block' => true,
                 ],
                ],
                'title_field' => '{{{ list_item }}}',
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
      <div class="tp-about-area pt-135 pb-110">
         <div class="container-1230 container">
            <div class="row align-items-center">
               <div class="col-lg-6">
                  <div class="tp-about-it-thumb-wrap mb-30">
                     <div class="tp-about-it-thumb p-relative">
                        <?php if (!empty($settings['featured_image_1']['url'])): ?>
                        <img class="w-100 tp-round-4" data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="thumb">
                        <?php endif; ?>
                        <?php if (!empty($settings['icon_image']['url']) || !empty($settings['count']) || !empty($settings['box_text'])): ?>
                        <div class="tp-about-it-shape tp-round-4 tp-bg-common-white d-inline-block">
                           <div class="d-flex align-items-center">
                              <?php if (!empty($settings['icon_image']['url'])): ?>
                              <span class="icon tp-bg-theme-4 mr-20 tp-round-100 text-center d-inline-block">
                                 <img src="<?php echo wp_kses_post($settings['icon_image']['url']); ?>" alt="">
                              </span>
                              <?php endif; ?>
                              <div>
                                 <h5 class="tp-ff-grotesk fw-500 fs-28 ls-m-2 mb-0 tp-text-black-2 lh-1"><?php print wp_kses_post($settings['count']); ?></h5>
                                 <span class="tp-ff-inter ls-m-2 tp-text-grey-4"><?php print wp_kses_post($settings['box_text']); ?></span>
                              </div>
                           </div>
                        </div>
                        <?php endif; ?>
                     </div>
                     <div class="tp-about-it-thumb-2 p-relative z-index-1 pl-170 mr-80">
                        <?php if (!empty($settings['shape_image']['url'])): ?>
                        <img class="tp-about-it-star p-absolute d-none d-sm-block rotate-infinite-2" src="<?php echo wp_kses_post($settings['shape_image']['url']); ?>" alt="">
                        <?php endif; ?>
                        <?php if (!empty($settings['featured_image_2']['url'])): ?>
                        <img class="w-100 tp-round-4" data-parallax='{"y": -50, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="thumb">
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-about-cpr-content mb-30" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php if (!empty($settings['subtitle'])): ?>
                     <span class="mb-15 d-inline-block tp-text-theme-4 fw-600 fs-16 ls-2 tp-ff-inter"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <h2 class="tp-ff-grotesk fs-50 fs-lg-45 fs-xs-35 lh-1 ls-m-3 tp-text-common-black-3 mb-25"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php if (!empty($settings['description'])): ?>
                     <p class="tp-text-grey-3 mb-40 lh-30 tp-ff-inter fs-16"><?php print wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                     <?php if (!empty($settings['tabs'])): ?>
                     <?php
                         foreach ( $settings['tabs'] as $item ) : 
                     ?>
                     <div class="tp-about-it-wrapper d-flex align-items-center">

                        <div class="tp-about-it-quality mr-60 pr-60 tp-about-it-quality-2  d-flex align-items-center">
                           <span class="pie-chart-style-01 p-relative d-flex align-items-center justify-content-center text-center" data-line-width="4" data-percent="<?php print wp_kses_post($item['percent_1']); ?>" data-track-color="#25284026" data-start-color="#00B956" data-end-color="#00B956">
                              <span class="percent d-flex align-items-center justify-content-center tp-ff-grotesk fs-20 ls-m-2 tp-text-theme-4 fw-500"></span>
                           </span>
                           <h3 class="tp-about-it-quality-title ml-15 tp-ff-grotesk fw-500 fs-18 ls-m-2 tp-text-common-black"><?php print wp_kses_post($item['text_1']); ?></h3>
                        </div>

                        <div class="tp-about-it-quality d-flex align-items-center">
                           <span class="pie-chart-style-01 p-relative d-flex align-items-center justify-content-center text-center" data-line-width="4" data-percent="<?php print wp_kses_post($item['percent_2']); ?>" data-track-color="#25284026" data-start-color="#00B956" data-end-color="#00B956">
                              <span class="percent d-flex align-items-center justify-content-center tp-ff-grotesk fs-20 ls-m-2 tp-text-theme-4 fw-500"></span>
                           </span>
                           <h3 class="tp-about-it-title ml-15 tp-ff-grotesk fw-500 fs-18 ls-m-2 tp-text-common-black"><?php print wp_kses_post($item['text_2']); ?></h3>
                        </div>
                     </div> 
                     <?php endforeach; ?>
                     <?php endif; ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-about-area-start pb-100">
         <div class="container container-1230">
            <div class="row gx-24 align-items-center">
               <div class="col-xl-7 col-lg-6">
                  <div class="tp-about-it-2-thumb-wrap mr-75 p-relative mb-40">
                     <?php if (!empty($settings['featured_image_1']['url'])): ?>
                     <div class="atropos" data-atropos>
                        <div class="atropos-scale">
                           <div class="atropos-rotate">
                              <div class="atropos-inner">
                                 <img class="w-100" src="<?php echo wp_kses_post($settings['featured_image_1']['url']); ?>" alt="thumb">
                              </div> 
                           </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($settings['featured_image_2']['url'])): ?>
                     <img class="rounded-circle tp-about-it-2-thumb p-absolute" data-parallax='{"y": -100, "smoothness": 20}' src="<?php echo wp_kses_post($settings['featured_image_2']['url']); ?>" alt="thumb">
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-xl-5 col-lg-6">
                  <div class="tp-about-cpr-content tp-about-it-2-content mb-30" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php if (!empty($settings['subtitle'])): ?>
                     <span class="mb-15 d-inline-block tp-text-theme-4 fw-600 fs-16 ls-2 tp-ff-inter"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])): ?>
                     <h2 class="tp-ff-grotesk fs-50 fs-lg-45 fs-xs-35 lh-1 ls-m-3 tp-text-common-black-3 mb-25"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['description'])): ?>
                     <p class="tp-text-grey-3 mb-40 ls-0 lh-30 tp-ff-inter fs-16"><?php print wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                     <?php if (!empty($settings['tabs2'])): ?>
                     <div class="tp-about-it-2-list mb-40">
                        <div class="row row-cols-sm-2 row-cols-1">
                           <?php
                               foreach ( $settings['tabs2'] as $item ) : 
                           ?>
                           <div class="col">
                              <span class="tp-ff-grotesk fw-500 fs-16 ls-m-2 tp-text-common-black"><i class="fa-sharp fa-solid fa-check"></i><?php print wp_kses_post($item['list_item']); ?></span>
                           </div>
                           <?php endforeach; ?>
                        </div>
                     </div>
                     <?php endif; ?>
                     <div class="d-sm-flex align-items-center">
                        <?php if (!empty($settings['btn_text'])): ?>
                        <div class="d-inline-block mr-30 mb-10">
                           <a href="<?php print wp_kses_post($settings['btn_link']); ?>" class="tp-btn-switch-text fs-16 tp-bg-theme-4 p-relative tp-round-4 d-inline-block hover-text-white tp-text-common-white fw-500 tp-ff-grotesk ls-m-2 lh-26">
                              <span class="tp-btn-it-md">
                                 <span class="btn-double-text" data-text="<?php print wp_kses_post($settings['btn_text']); ?>"><?php print wp_kses_post($settings['btn_text']); ?></span>
                              </span>
                           </a>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($settings['text_link'])): ?>
                        <a href="<?php print wp_kses_post($settings['link_text']); ?>" class="tp-ff-grotesk mb-10 d-inline-block fw-500 ls-m-2 text-decoration-underline tp-text-common-black"><?php print wp_kses_post($settings['text_link']); ?></a>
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