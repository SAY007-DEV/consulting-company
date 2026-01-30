<?php
/**
 * Plugin Name: Uncut Elementor
 * Description: Create unlimited widgets with Elementor Page Builder.
 * Plugin URI:  http://bdevs.net/plugins/bdevs-elementor/
 * Version:     1.0.0
 * Author:      Nasir Uddin Mandal
 * Author URI:  http://bdevs.net
 * Text Domain: bdevs-elementor
 * Domain Path: /languages/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Bdevs Elementor Class
 *
 * The main class that initiates and runs the plugin.
 *
 * @since 1.0.0
 */
final class BdevsElementor {

	/**
	 * Plugin Version
	 *
	 * @since 1.0.0
	 *
	 * @var string The plugin version.
	 */
	const VERSION = '1.0.0';

	/**
	 * Minimum Elementor Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum Elementor version required to run the plugin.
	 */
	const MINIMUM_ELEMENTOR_VERSION = '2.0.0';

	/**
	 * Minimum PHP Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum PHP version required to run the plugin.
	 */
	const MINIMUM_PHP_VERSION = '5.5';

	/**
	 * Instance
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 * @static
	 *
	 * @var BdevsElementor The single instance of the class.
	 */
	private static $_instance = null;

	/**
	 * Instance
	 *
	 * Ensures only one instance of the class is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 * @static
	 *
	 * @return BdevsElementor An instance of the class.
	 */
	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;

	}

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function __construct() {

		add_action( 'init', [ $this, 'i18n' ] );
		add_action( 'plugins_loaded', [ $this, 'init' ] );

	}

	/**
	 * Load Textdomain
	 *
	 * Load plugin localization files.
	 *
	 * Fired by `init` action hook.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function i18n() {

		load_plugin_textdomain( 'bdevs-elementor' );

	}

	/**
	 * Initialize the plugin
	 *
	 * Load the plugin only after Elementor (and other plugins) are loaded.
	 * Checks for basic plugin requirements, if one check fail don't continue,
	 * if all check have passed load the files required to run the plugin.
	 *
	 * Fired by `plugins_loaded` action hook.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function init() {

		// Check if Elementor installed and activated
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		// Check for required Elementor version
		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return;
		}

		// Check for required PHP version
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}

		add_action( 'elementor/init', [ $this, 'add_elementor_category' ], 1 );

		// Add Plugin actions
		add_action( 'elementor/frontend/after_register_scripts', [ $this, 'register_frontend_scripts' ], 10 );

		// Register Widget Styles
		add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'register_frontend_styles' ] );

		add_action( 'elementor/widgets/widgets_registered', [ $this, 'init_widgets' ] );

		// Register controls
		//add_action( 'elementor/controls/controls_registered', [ $this, 'register_controls' ] );
	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have Elementor installed or activated.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_missing_main_plugin() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'bdevs-elementor' ),
			'<strong>' . esc_html__( 'Uncut Elementor', 'bdevs-elementor' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'bdevs-elementor' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );

	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required Elementor version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_elementor_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'bdevs-elementor' ),
			'<strong>' . esc_html__( 'Uncut Elementor', 'bdevs-elementor' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'bdevs-elementor' ) . '</strong>',
			 self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );

	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required PHP version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_php_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: PHP 3: Required PHP version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'bdevs-elementor' ),
			'<strong>' . esc_html__( 'Uncut Elementor', 'bdevs-elementor' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'bdevs-elementor' ) . '</strong>',
			 self::MINIMUM_PHP_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );

	}

	/**
	 * Add Elementor category.
	 */
	public function add_elementor_category() {
		\Elementor\Plugin::instance()->elements_manager->add_category('medical-elementor',
	      	array(
					'title' => __( 'Medical', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

		\Elementor\Plugin::instance()->elements_manager->add_category('corporate-elementor',
	      	array(
					'title' => __( 'Corporate', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

	    \Elementor\Plugin::instance()->elements_manager->add_category('beauty-elementor',
	      	array(
					'title' => __( 'Beauty Salon', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

	    \Elementor\Plugin::instance()->elements_manager->add_category('pizza-elementor',
	      	array(
					'title' => __( 'Pizza', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

	    \Elementor\Plugin::instance()->elements_manager->add_category('lawyer-elementor',
	      	array(
					'title' => __( 'Lawyer', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

	    \Elementor\Plugin::instance()->elements_manager->add_category('currency-elementor',
	      	array(
					'title' => __( 'Currency', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

	    \Elementor\Plugin::instance()->elements_manager->add_category('charity-elementor',
	      	array(
					'title' => __( 'Charity', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

	    \Elementor\Plugin::instance()->elements_manager->add_category('it-solution-elementor',
	      	array(
					'title' => __( 'IT Solution', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

	    \Elementor\Plugin::instance()->elements_manager->add_category('digital-elementor',
	      	array(
					'title' => __( 'Digital Agency', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

	    \Elementor\Plugin::instance()->elements_manager->add_category('showcase-carousel-elementor',
	      	array(
					'title' => __( 'Showcase Carousel', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );

	    \Elementor\Plugin::instance()->elements_manager->add_category('content-elementor',
	      	array(
					'title' => __( 'Content Post Type', 'bdevs-elementor' ),
					'icon'  => 'fa fa-plug',
	      	) 
	    );
	}

	/**
	* Register Frontend Scripts
	*
	*/
	public function register_frontend_scripts() {
	wp_register_script( 'bdevs-elementor', plugin_dir_url( __FILE__ ) . 'assets/js/bdevs-elementor.js', array( 'jquery' ), self::VERSION );
	}

	/**
	* Register Frontend styles
	*
	*/
	public function register_frontend_styles() {
	wp_register_style( 'bdevs-elementor', plugin_dir_url( __FILE__ ) . 'assets/css/bdevs-elementor.css', self::VERSION );
	}




	/**
	 * Init Widgets
	 *
	 * Include widgets files and register them
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function init_widgets() {

		// Include Widget files

		// Medical
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/hero-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/benefit-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/about-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/whychoose-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/counter-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/features-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/team-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/banner-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/about-author-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/testimonial-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/service-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/form-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/experience-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/author-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/faq-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/timetable-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/cta-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/medical/contact-widget.php';

		// Corporate
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/hero-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/about-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/features-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/cta-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/service-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/whychoose-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/pricing-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/faq-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/team-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/brand-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/video-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/testimonial-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/blog-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/banner-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/about-author-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/benefit-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/portfolio-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/process-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/contact-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/map-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/corporate/form-widget.php';

		// Beauty
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/hero-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/features-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/about-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/offer-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/pricing-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/testimonial-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/team-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/service-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/faq-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/brand-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/contact-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/about-author-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/cta-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/banner-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/video-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/whychoose-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/gallery-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/beauty/form-widget.php';

		// Pizza
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/hero-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/features-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/about-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/cta-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/service-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/pricing-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/whychoose-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/testimonial-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/menu-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/gallery-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/banner-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/timeline-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/team-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/process-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/faq-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/map-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/pizza/contact-widget.php';

		// Lawyer
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/hero-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/features-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/about-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/counter-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/service-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/whychoose-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/faq-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/team-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/testimonial-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/blog-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/cta-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/map-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/banner-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/video-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/brand-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/contact-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/lawyer/form-widget.php';

		// Currency
		require_once plugin_dir_path( __FILE__ ) . 'widgets/currency/hero-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/currency/service-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/currency/about-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/currency/features-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/currency/whychoose-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/currency/testimonial-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/currency/pricing-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/currency/download-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/currency/offer-slider-widget.php';

		// Charity
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/hero-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/about-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/features-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/project-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/work-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/award-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/slide-text-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/blog-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/banner-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/video-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/gallery-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/team-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/contact-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/form-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/charity/map-widget.php';

		// IT Solution
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/hero-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/brand-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/about-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/process-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/service-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/video-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/testimonial-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/cta-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/blog-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/features-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/banner-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/counter-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/portfolio-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/portfolio2-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/team-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/contact-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/it-solution/map-widget.php';

		// Digital Agency
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/hero-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/brand-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/about-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/service-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/counter-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/pricing-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/portfolio2-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/provide-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/faq-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/cta-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/features-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/testimonial-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/process-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/banner-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/team-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/contact-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/portfolio-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/digital/form-widget.php';

		// Portfolio Showcase Carousel
		require_once plugin_dir_path( __FILE__ ) . 'widgets/showcase-carousel/portfolio-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/showcase-carousel/banner-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/showcase-carousel/cta-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/showcase-carousel/contact-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/showcase-carousel/contact-portfolio-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/showcase-carousel/form-widget.php';

		// Other Section
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/blockquote-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/image-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/heading-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/text-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/gallery-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/portfolio-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/service-it-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/form-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/list-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/skill-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/award-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/faq-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/portfolio-it-area-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/portfolio-it-carousel-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/portfolio-it-card-widget.php';
		require_once plugin_dir_path( __FILE__ ) . 'widgets/content/portfolio-it-share-widget.php';

		// Register widget

		// Medical

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeroMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBenefitMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutAuthorMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsWhyChooseMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCounterMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFeaturesMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTeamMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBannerMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTestimonialMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsServiceMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFormMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsExperienceMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAuthorMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFAQMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTimetableMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCTAMedical() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactMedical() );

		// Corporate

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeroCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFeaturesCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCTACorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsWhyChooseCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsServiceCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPricingCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFAQCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBrandCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsVideoCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTeamCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTestimonialCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBlogCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBannerCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutAuthorCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBenefitCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolioCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsProcessCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsMapCorporate() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFormCorporate() );

		// Beauty

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeroBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFeaturesBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsServicesBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsOfferBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPricingBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTestimonialBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTeamBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFAQBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBrandBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutAuthorBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCTABeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBannerBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsVideoBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsWhyChooseBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsGalleryBeauty() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFormBeauty() );

		// Pizza

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeroPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFeaturesPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCTAPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsServicesPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPricingPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsWhyChoosePizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTestimonialPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsMenuPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsGalleryPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBannerPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTimelinePizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTeamPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsProcessPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFAQPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsMapPizza() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactPizza() );

		// Lawyer

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeroLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFeaturesLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCounterLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsServicesLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsWhyChooseLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFAQLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTeamLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTestimonialLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBlogLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCTALawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsMapLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBannerLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsVideoLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBrandLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactLawyer() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFormLawyer() );

		// Currency

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeroCurrency() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsServicesCurrency() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutCurrency() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFeaturesCurrency() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsWhyChooseCurrency() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTestimonialCurrency() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPricingCurrency() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsDownloadCurrency() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsOfferSliderCurrency() );

		// Charity

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeroCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFeaturesCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsProjectCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsWorkCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAwardCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsSlideTextCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBlogCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBannerCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsVideoCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsGalleryCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTeamCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFormCharity() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsMapCharity() );

		// IT Solution

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeroITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBrandITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsProcessITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsServicesITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFeaturesITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolio2ITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsVideoITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTestimonialITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCTAITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBlogITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBannerITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCounterITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolioITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTeamITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactITSolution() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsMapITSolution() );

		// Digital Agency

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeroDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBrandDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAboutDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsServicesDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCounterDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPricingDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolio2Digital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsProvideDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFAQDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCTADigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFeaturesDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTestimonialDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsProcessDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBannerDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTeamDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolioDigital() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFormDigital() );

		// Portfolio Showcase Carousel

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolioShowcase() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBannerShowcase() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsCTAShowcase() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactShowcase() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsContactPortfolioShowcase() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFormShowcase() );

		// Other Section

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsBlockquoteContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsImageContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsHeadingContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsTextContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsServiceITContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFormContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsListContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsGalleryContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolioContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsAwardContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsSkillBarContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsFAQContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolioITAreaContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolioITCarouselContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolioITCardContent() );

		\Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \BdevsElementor\Widget\BdevsPortfolioITShareContent() );
	
	}

	/** 
	 * register_controls description
	 * @return [type] [description]
	 */
	public function register_controls() {

		$controls_manager = \Elementor\Plugin::$instance->controls_manager;
		$controls_manager->register_control( 'slider-widget', new Test_Control1() );
	
	}

	/**
	 * Prints the Elementor Page content.
	 */
	public static function get_content( $id = 0 ) {
		if ( class_exists( '\ElementorPro\Plugin' ) ) {
			echo do_shortcode( '[elementor-template id="' . $id . '"]' );
		} else {
			echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id );
		}
	}

}

BdevsElementor::instance();
