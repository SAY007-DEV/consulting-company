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
class BdevsGalleryBeauty extends \Elementor\Widget_Base {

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
		return 'bdevs-gallery-beauty';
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
		return __( 'Gallery Beauty', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Gallery widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-gallery-masonry';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Gallery widget belongs to.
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
		return [ 'gallery' ];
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
				'label' => esc_html__( 'Gallery', 'Bdevs-elementor' ),
			]	
		);

		$this->add_control(
         'bg_image',
         [
            'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
            'type'    => Controls_Manager::MEDIA,
            'dynamic' => [ 'active' => true ],
            'description' => esc_html__( 'Add image from here', 'bdevs-elementor' ),
         ]
      );

		$this->add_control(
		    'subtitle',
		    [
		        'label'       => esc_html__('Subtitle', 'bdevs-elementor'),
		        'type'        => \Elementor\Controls_Manager::TEXT,
		        'default'     => esc_html__('Subtitle', 'bdevs-elementor'),
		        'label_block' => true,
		    ]
		);

		$this->add_control(
		    'title',
		    [
		        'label'       => esc_html__('Title', 'bdevs-elementor'),
		        'type'        => \Elementor\Controls_Manager::TEXTAREA,
		        'default'     => esc_html__('Title', 'bdevs-elementor'),
		    ]
		);

		$this->add_control(
		    'gallery_prefix_text',
		    [
		        'label'       => esc_html__('Prefix Text', 'bdevs-elementor'),
		        'type'        => \Elementor\Controls_Manager::TEXT,
		        'default'     => esc_html__('Our nearly 8,000 committed', 'bdevs-elementor'),
		        'label_block' => true,
		    ]
		);

		$this->add_control(
		    'text_link',
		    [
		        'label'       => esc_html__('Text Link', 'bdevs-elementor'),
		        'type'        => \Elementor\Controls_Manager::TEXT,
		        'default'     => esc_html__('staff members', 'bdevs-elementor'),
		        'label_block' => true,
		    ]
		);

		$this->add_control(
		    'link_text',
		    [
		        'label'       => esc_html__('Link Text', 'bdevs-elementor'),
		        'type'        => \Elementor\Controls_Manager::TEXTAREA,
		        'placeholder' => 'https://your-link.com',
		    ]
		);

		$this->add_control(
		    'gallery_suffix_text',
		    [
		        'label'       => esc_html__('Suffix Text', 'bdevs-elementor'),
		        'type'        => \Elementor\Controls_Manager::TEXT,
		        'default'     => esc_html__('are ready to help.', 'bdevs-elementor'),
		        'label_block' => true,
		    ]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_heading2',
			[
				'label' => esc_html__( 'Gallery Items', 'Bdevs-elementor' ),
			]	
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
		    'image',
		    [
		        'label'   => esc_html__('Gallery Image', 'bdevs-elementor'),
		        'type'    => \Elementor\Controls_Manager::MEDIA,
		        'default' => [
		            'url' => \Elementor\Utils::get_placeholder_image_src(),
		        ],
		    ]
		);

		$this->add_control(
		    'gallery_items',
		    [
		        'label'       => esc_html__('Gallery Images', 'bdevs-elementor'),
		        'type'        => \Elementor\Controls_Manager::REPEATER,
		        'fields'      => $repeater->get_controls(),
		        'title_field' => '{{{ image.url }}}',
		        'default'     => [],
		    ]
		);

		$this->end_controls_section();

		/** 
		*	Layout section 
		**/
		$this->start_controls_section(
			'section_content_layout',
			[
				'label' => esc_html__( 'Layout', 'Bdevs-elementor' ),
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Alignment', 'Bdevs-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'Bdevs-elementor' ),
						'icon'  => 'fa fa-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'Bdevs-elementor' ),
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
		<div class="tp-gellary-area pb-120 fix bg-position pt-135" data-background="<?php echo wp_kses_post($settings['bg_image']['url']); ?>">
         <div class="container-fluid">
            <div class="row gx-14">
            	<?php if (!empty($settings['subtitle']) || !empty($settings['title'])) : ?>
               <div class="col-12">
                  <div class="tp-gallery-title text-center mb-70" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                  	<?php if (!empty($settings['subtitle'])) : ?>
                     <span class="tp-text-theme-3 fw-600 mb-15 d-inline-block"><?php print wp_kses_post($settings['subtitle']); ?></span>
                     <?php endif; ?>
                     <?php if (!empty($settings['title'])) : ?>
                     <h2 class="tp-ff-yeseva fw-400 fs-50 fs-xs-40 ls-m-2 tp-text-common-white lh-1"><?php print wp_kses_post($settings['title']); ?></h2>
                     <?php endif; ?>
                  </div>
               </div>
               <?php endif; ?>
               <?php
					$gallery_items = $settings['gallery_items'];
					?>

					<div class="col-12">
					   <div class="row" data-anime='{ "el": "childs", "translateY": [30, 0], "scale":[0.8,1], "opacity": [0,1], "duration": 500, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>

					      <?php if (!empty($gallery_items)) :
					         foreach (array_chunk($gallery_items, 4) as $group) :
					            $img1 = $group[0] ?? null;
					            $img2 = $group[1] ?? null;
					            $img3 = $group[2] ?? null;
					            $img4 = $group[3] ?? null;
					      ?>

					      <div class="col-lg-3 col-md-6 col-sm-6">
					         <?php foreach ([$img1, $img2] as $img) :
					            if (empty($img['image']['url'])) continue;
					            $url = esc_url($img['image']['url']);
					         ?>
					            <div class="tp-gellary-salon-thumb fix tp-round-10 tp-img-hover p-relative mb-15">
					               <a class="popup-image" href="<?php echo $url; ?>">
					                  <img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo $url; ?>" alt="">
					                  <div class="tp-gellary-icon p-absolute">
					                     <span>
	                                    <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                       <path d="M43.4858 40.8956L32.5516 29.9614C35.5313 26.3171 36.9963 21.667 36.6436 16.9729C36.2909 12.2788 34.1475 7.89983 30.6567 4.74174C27.1659 1.58365 22.5949 -0.111923 17.889 0.00573837C13.1831 0.1234 8.70249 2.04529 5.37389 5.37389C2.04529 8.70249 0.1234 13.1831 0.00573837 17.889C-0.111923 22.5949 1.58365 27.1659 4.74174 30.6567C7.89983 34.1475 12.2788 36.2909 16.9729 36.6436C21.667 36.9963 26.3171 35.5313 29.9614 32.5516L40.8956 43.4858C41.2411 43.8195 41.7038 44.0041 42.1841 43.9999C42.6644 43.9958 43.1238 43.8031 43.4635 43.4635C43.8031 43.1238 43.9958 42.6644 43.9999 42.1841C44.0041 41.7038 43.8195 41.2411 43.4858 40.8956ZM18.3769 33.0315C15.4785 33.0315 12.6452 32.1721 10.2352 30.5618C7.8253 28.9515 5.94698 26.6628 4.83781 23.985C3.72863 21.3072 3.43842 18.3607 4.00387 15.5179C4.56933 12.6752 5.96504 10.064 8.01453 8.01453C10.064 5.96504 12.6752 4.56933 15.5179 4.00387C18.3607 3.43842 21.3072 3.72863 23.985 4.83781C26.6628 5.94698 28.9515 7.8253 30.5618 10.2352C32.1721 12.6452 33.0315 15.4785 33.0315 18.3769C33.0272 22.2622 31.4818 25.9872 28.7345 28.7345C25.9872 31.4818 22.2622 33.0272 18.3769 33.0315Z" fill="white" />
	                                     </svg>
	                                 </span>
					                  </div>
					               </a>
					            </div>
					         <?php endforeach; ?>
					      </div>

					      <?php if (!empty($img3['image']['url'])) : ?>
					         <div class="col-lg-3 col-md-6 col-sm-6">
					            <div class="tp-gellary-salon-thumb fix tp-round-10 tp-img-hover p-relative mb-15">
					               <a class="popup-image" href="<?php echo esc_url($img3['image']['url']); ?>">
					                  <img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo esc_url($img3['image']['url']); ?>" alt="">
					                  <div class="tp-gellary-icon p-absolute">
					                     <span>
	                                    <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                       <path d="M43.4858 40.8956L32.5516 29.9614C35.5313 26.3171 36.9963 21.667 36.6436 16.9729C36.2909 12.2788 34.1475 7.89983 30.6567 4.74174C27.1659 1.58365 22.5949 -0.111923 17.889 0.00573837C13.1831 0.1234 8.70249 2.04529 5.37389 5.37389C2.04529 8.70249 0.1234 13.1831 0.00573837 17.889C-0.111923 22.5949 1.58365 27.1659 4.74174 30.6567C7.89983 34.1475 12.2788 36.2909 16.9729 36.6436C21.667 36.9963 26.3171 35.5313 29.9614 32.5516L40.8956 43.4858C41.2411 43.8195 41.7038 44.0041 42.1841 43.9999C42.6644 43.9958 43.1238 43.8031 43.4635 43.4635C43.8031 43.1238 43.9958 42.6644 43.9999 42.1841C44.0041 41.7038 43.8195 41.2411 43.4858 40.8956ZM18.3769 33.0315C15.4785 33.0315 12.6452 32.1721 10.2352 30.5618C7.8253 28.9515 5.94698 26.6628 4.83781 23.985C3.72863 21.3072 3.43842 18.3607 4.00387 15.5179C4.56933 12.6752 5.96504 10.064 8.01453 8.01453C10.064 5.96504 12.6752 4.56933 15.5179 4.00387C18.3607 3.43842 21.3072 3.72863 23.985 4.83781C26.6628 5.94698 28.9515 7.8253 30.5618 10.2352C32.1721 12.6452 33.0315 15.4785 33.0315 18.3769C33.0272 22.2622 31.4818 25.9872 28.7345 28.7345C25.9872 31.4818 22.2622 33.0272 18.3769 33.0315Z" fill="white" />
	                                     </svg>
	                                 </span>
					                  </div>
					               </a>
					            </div>
					         </div>
					      <?php endif; ?>

					      <?php if (!empty($img4['image']['url'])) : ?>
					         <div class="col-lg-6">
					            <div class="tp-gellary-salon-thumb fix tp-round-10 tp-img-hover p-relative mb-15">
					               <a class="popup-image" href="<?php echo esc_url($img4['image']['url']); ?>">
					                  <img class="w-100 tp-round-10 tp-img-hover-inner" src="<?php echo esc_url($img4['image']['url']); ?>" alt="">
					                  <div class="tp-gellary-icon p-absolute">
					                     <span>
	                                    <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
	                                       <path d="M43.4858 40.8956L32.5516 29.9614C35.5313 26.3171 36.9963 21.667 36.6436 16.9729C36.2909 12.2788 34.1475 7.89983 30.6567 4.74174C27.1659 1.58365 22.5949 -0.111923 17.889 0.00573837C13.1831 0.1234 8.70249 2.04529 5.37389 5.37389C2.04529 8.70249 0.1234 13.1831 0.00573837 17.889C-0.111923 22.5949 1.58365 27.1659 4.74174 30.6567C7.89983 34.1475 12.2788 36.2909 16.9729 36.6436C21.667 36.9963 26.3171 35.5313 29.9614 32.5516L40.8956 43.4858C41.2411 43.8195 41.7038 44.0041 42.1841 43.9999C42.6644 43.9958 43.1238 43.8031 43.4635 43.4635C43.8031 43.1238 43.9958 42.6644 43.9999 42.1841C44.0041 41.7038 43.8195 41.2411 43.4858 40.8956ZM18.3769 33.0315C15.4785 33.0315 12.6452 32.1721 10.2352 30.5618C7.8253 28.9515 5.94698 26.6628 4.83781 23.985C3.72863 21.3072 3.43842 18.3607 4.00387 15.5179C4.56933 12.6752 5.96504 10.064 8.01453 8.01453C10.064 5.96504 12.6752 4.56933 15.5179 4.00387C18.3607 3.43842 21.3072 3.72863 23.985 4.83781C26.6628 5.94698 28.9515 7.8253 30.5618 10.2352C32.1721 12.6452 33.0315 15.4785 33.0315 18.3769C33.0272 22.2622 31.4818 25.9872 28.7345 28.7345C25.9872 31.4818 22.2622 33.0272 18.3769 33.0315Z" fill="white" />
	                                     </svg>
	                                 </span>
					                  </div>
					               </a>
					            </div>
					         </div>
					      <?php endif; ?>

					      <?php endforeach; endif; ?>

					      <?php if (!empty($settings['gallery_prefix_text']) || !empty($settings['gallery_suffix_text'])) : ?>
					      <div class="col-12">
					         <div class="text-center pt-50">
					            <p class="tp-ff-roboto fs-18 tp-text-common-white">
					               <?php print wp_kses_post($settings['gallery_prefix_text']); ?>  
					               <?php if (!empty($settings['text_link'])) : ?>
					               <a href="<?php print wp_kses_post($settings['link_text']); ?>" class="tp-text-theme-3 hover-text-theme-3"><?php print wp_kses_post($settings['text_link']); ?></a> 
					               <?php endif; ?>
					               <?php print wp_kses_post($settings['gallery_suffix_text']); ?>
					            </p>
					         </div>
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
			$("[data-background").each(function () {
				$(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
			});
		</script>
		<?php }  ?>
	<?php
	}

}