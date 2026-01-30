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
class BdevsAboutDigital extends \Elementor\Widget_Base {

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
      return 'bdevs-about-digital';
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
      return __( 'About Digital', 'bdevs-elementor' );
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
      return [ 'digital-elementor' ];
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
            'condition' => [
                 'chose_style' => ['style_2']
            ],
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
         'client_image',
         [
            'label'   => esc_html__( 'Client Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
         'client_text',
         [
            'label'       => __( 'Client Text', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Connect More People', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
         'rate_count',
         [
            'label'       => __( 'Rate Count', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('4.9*', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
         'author',
         [
            'label'       => __( 'Author', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Liza Olivers', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->add_control(
         'info',
         [
            'label'       => __( 'Info', 'bdevs-elementor' ),
            'type'        => Controls_Manager::TEXT,
            'default'      => __('Developer', 'bdevs-elementor'),
            'label_block' => true,
            'condition' => [
                 'chose_style' => ['style_1']
            ],
         ]
      );

      $this->end_controls_section();

      $this->start_controls_section(
         'section_content_heading3',
         [
            'label' => esc_html__( 'Feature List', 'bdevs-elementor' ),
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
                  'name'    => 'icon_image',
                  'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
                  'type'    => Controls_Manager::MEDIA,
                  'dynamic' => [ 'active' => true ],
                  'default'     => esc_html__( '' , 'bdevs-elementor' ),
               ],
               [
                  'name' => 'bg_color',
                  'label' => esc_html__( 'Icon Background Color', 'bdevs-elementor' ),
                  'type' => Controls_Manager::COLOR,
                  'default' => '#ebfeb2',
               ],
               [
                  'name' => 'title',
                  'label' => esc_html__( 'Title', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'default' => 'Title',
                  'label_block' => true,
               ],
               [
                  'name' => 'description',
                  'label' => esc_html__( 'Description', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXTAREA,
                  'default' => 'Write your description here.',
               ],
             ],
             'default' => [],
             'title_field' => '{{{ title }}}',
         ]
      );

      $this->end_controls_section();

      $this->start_controls_section(
         'section_content_heading5',
         [
            'label' => esc_html__( 'Skills', 'bdevs-elementor' ),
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
                  'name' => 'bg_color_2',
                  'label' => esc_html__( 'Skill Bar Background Color', 'bdevs-elementor' ),
                  'type' => Controls_Manager::COLOR,
                  'default' => '#c8f7fd',
               ],
               [
                  'name' => 'skill_title',
                  'label' => esc_html__( 'Skill Title', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => 'Skill Title',
                  'label_block' => true,
               ],
               [
                  'name' => 'skill_percent',
                  'label' => esc_html__( 'Skill Percent', 'bdevs-elementor' ),
                  'type' => Controls_Manager::TEXT,
                  'default' => '100',
                  'label_block' => true,
               ],
             ],
             'default' => [],
             'title_field' => '{{{ skill_title }}}',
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
      <div class="tp-about-area pb-120">
         <div class="container">
            <div class="row">
               <div class="col-xxl-6 col-xl-7 col-lg-8 col-12">
                  <div class="mb-55" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php if (!empty($settings['subtitle'])): ?>
                     <span class="tp-digi-section-subtitle mb-25 fw-600 tp-text-common-black"><?php echo wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])): ?>
                     <h2 class="lh-1 fs-60 fs-lg-45"><?php echo wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                  </div>                                                   
               </div>
            </div>
            <div class="row">
               <div class="col-lg-4 col-md-5">
                  <div class="tp-about-digi-pepole-wrap mb-30" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php if (!empty($settings['btn_text'])): ?>
                     <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="mb-110 tp-btn-lg tp-round-10 fs-16 tp-bg-theme-primary tp-text-common-black fw-600 d-inline-block tp-btn-switch-animation">
                        <span class="d-flex align-items-center justify-content-center">
                           <span class="btn-text"><?php echo wp_kses_post($settings['btn_text']); ?></span>
                           <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                           <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                       </span> 
                     </a>
                     <?php endif; ?>
                     <div class="d-flex align-items-center mb-25">
                        <?php if (!empty($settings['client_image']['url'])): ?>
                        <img class="mr-10" src="<?php echo wp_kses_post($settings['client_image']['url']); ?>" alt="user">
                        <?php endif; ?>
                        <?php if (!empty($settings['client_text'])): ?>
                        <p class="fw-500 lh-16 tp-text-grey-1 fs-14 mb-0"><?php echo wp_kses_post($settings['client_text']); ?></p>
                        <?php endif; ?>
                     </div>
                     <div class="d-flex mb-55">
                        <?php if (!empty($settings['rate_count'])): ?>
                        <h5 class="fs-26 lh-1 tp-text-theme-primary"><?php echo wp_kses_post($settings['rate_count']); ?></h5>
                        <?php endif; ?>
                        <div class="tp-about-digi-border">
                           <?php if (!empty($settings['author'])): ?>
                           <h6 class="fs-20 mb-0 tp-ff-body"><?php echo wp_kses_post($settings['author']); ?></h6>
                           <?php endif; ?>
                           <?php if (!empty($settings['info'])): ?>
                           <span class="d-inline-block"><?php echo wp_kses_post($settings['info']); ?></span>
                           <?php endif; ?>
                        </div>
                     </div>
                     <?php if (!empty($settings['shape_image']['url'])): ?>
                     <div class="tp-about-digi-shape text-end">
                        <img class="tp-round-10 p-relative z-index-1" src="<?php echo esc_url($settings['shape_image']['url']); ?>" alt="">
                     </div>
                     <?php endif; ?>
                  </div>
               </div>
               <?php if (!empty($settings['featured_image']['url'])): ?>
               <div class="col-lg-4 col-md-7">
                  <div class="tp-about-digi-thumb tp-img-hover mb-30">
                     <div class="fix tp-round-10">
                        <img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="thumb">
                     </div>
                  </div>
               </div>
               <?php endif; ?>
               <?php if (!empty($settings['tabs'])): ?>
               <div class="col-lg-4">
                  <div class="tp-about-digi-work-list ml-80"  data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php  
                        foreach ($settings['tabs'] as $item) :
                     ?>
                     <div class="d-flex mb-25">
                        <?php if (!empty($item['icon_image']['url'])) : ?>
                        <span class="tp-about-digi-work-icon mr-25" style="background: <?php print wp_kses_post($item['bg_color']); ?>;">
                           <img src="<?php echo esc_url($item['icon_image']['url']); ?>" alt="">
                        </span>
                        <?php endif; ?>
                        <div class="tp-item">
                           <h5 class="fs-24 tp-ff-body"><?php print wp_kses_post($item['title']); ?></h5>
                           <p class="fw-500 fs-14 tp-text-grey-1 lh-22"><?php print wp_kses_post($item['description']); ?></p>
                        </div>
                     </div>
                     <?php endforeach; ?>
                  </div>
               </div>
               <?php endif; ?>
            </div>
         </div>
      </div>
      <?php elseif( $chose_style == 'style_2' ): ?>
      <div class="tp-about-area pt-150 pb-125">
         <div class="container">
            <div class="row">
               <div class="col-lg-6">
                  <div class="tp-about-2-digi-thumb p-relative">
                     <?php if (!empty($settings['featured_image']['url'])): ?>
                     <img class="w-100 tp-round-10" src="<?php echo esc_url($settings['featured_image']['url']); ?>" alt="">
                     <?php endif; ?>
                     <?php if (!empty($settings['shape_image']['url'])): ?>
                     <img class="about-shape-2" data-parallax='{"y": -40, "smoothness": 20}' src="<?php echo esc_url($settings['shape_image']['url']); ?>" alt="">
                     <?php endif; ?>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="tp-about-digi-content-2 mb-30" data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1200,1200], "scale": [1.05, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                     <?php if (!empty($settings['subtitle'])): ?>
                     <span class="tp-digi-section-subtitle mb-20 fw-600 tp-text-common-black"><?php echo wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])): ?>
                     <h2 class="lh-1 fs-60 fs-lg-45 mb-25 fs-xl-55"><?php echo wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                     <?php if (!empty($settings['description'])): ?>
                     <p class="lh-26 ls-1 mb-35"><?php echo wp_kses_post($settings['description']); ?></p>
                     <?php endif; ?>
                     <?php if (!empty($settings['tabs2'])): ?>
                     <div class="tp-about-3-progress-wrapper fix mb-55" >
                        <?php 
                            $total = count($settings['tabs2']);
                            $i = 0;
                            foreach ( $settings['tabs2'] as $item ) : 
                                $i++;
                                $mb_class = ($i === $total) ? '' : 'mb-30';
                        ?>
                        <div class="tp-about-single-progress <?php echo esc_attr($mb_class); ?>">
                           <h5 class="tp-about-progress-title fw-500 fs-15 tp-text-common-black tp-ff-body mb-10"><?php print wp_kses_post($item['skill_title']); ?></h5>
                           <div class="tp-about-progress">
                              <div class="progress-bar" style="background-color: <?php print wp_kses_post($item['bg_color_2']); ?>;" role="progressbar" aria-valuenow="<?php print wp_kses_post($item['skill_percent']); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Value for results">
                                 <span class="tp-text-common-black fw-500 fs-14 tp-bg-common-white"><?php print wp_kses_post($item['skill_percent']); ?></span>
                              </div>
                           </div>
                        </div>
                        <?php endforeach; ?>
                     </div>
                     <?php endif; ?>
                     <?php if (!empty($settings['btn_text'])): ?>
                     <div class="tp-about-digi-btn">
                        <a href="<?php echo wp_kses_post($settings['btn_link']); ?>" class="tp-btn-lg tp-round-10 fs-16 tp-bg-theme-primary tp-text-common-black fw-600 d-inline-block tp-btn-switch-animation">
                           <span class="d-flex align-items-center justify-content-center">
                              <span class="btn-text"><?php echo wp_kses_post($settings['btn_text']); ?></span>
                              <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                              <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                          </span> 
                        </a>
                     </div>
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
            var animeBreakPoint = 1199;
            $(".vertical-counter, .counter, .progress-bar, .pie-chart-style-01, .attractive-hover, .splitting-animation, .section-dark, footer, [data-anime], [data-fancy-text]").each(function () {
               $(this).appear().trigger("resize");
            });
            if ($(".progress-bar").length) {
               $(document).on("appear", ".progress-bar", function (e) {
                  if (!$(this).hasClass("appear")) {
                     $(this).addClass("appear");
                     var total = $(this).attr("aria-valuenow"),
                        delay = 300;
                     $(this).animate(
                        { width: total + "%" },
                        {
                           duration: delay,
                           easing: "swing",
                           progress: function (animation, progress, msRemaining) {
                              var counter = Number(total * progress);
                           },
                        }
                     );
                  }
               });
            }
         </script>
      <?php }  ?>
   <?php
   }

}