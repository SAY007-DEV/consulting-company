<?php
/**
 * ReduxFramework Sample Config File
 * For full documentation, please visit: http://devs.redux.io/
 *
 * @package Redux Framework
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Redux' ) ) {
	return;
}

// This is your option name where all the Redux data is stored.
$opt_name = 'redux_demo';  // YOU MUST CHANGE THIS.  DO NOT USE 'redux_demo' IN YOUR PROJECT!!!

// Uncomment to disable demo mode.
/* Redux::disable_demo(); */  // phpcs:ignore Squiz.PHP.CommentedOutCode

$dir = __DIR__ . DIRECTORY_SEPARATOR;

/*
 * --> Used within different fields. Simply examples. Search for ACTUAL DECLARATION for field examples
 */

// Background Patterns Reader.
$sample_patterns_path = Redux_Core::$dir . '../sample/patterns/';
$sample_patterns_url  = Redux_Core::$url . '../sample/patterns/';
$sample_patterns      = array();

if ( is_dir( $sample_patterns_path ) ) {
	$sample_patterns_dir = opendir( $sample_patterns_path );

	if ( $sample_patterns_dir ) {

		// phpcs:ignore WordPress.CodeAnalysis.AssignmentInCondition
		while ( false !== ( $sample_patterns_file = readdir( $sample_patterns_dir ) ) ) {
			if ( stristr( $sample_patterns_file, '.png' ) !== false || stristr( $sample_patterns_file, '.jpg' ) !== false ) {
				$name              = explode( '.', $sample_patterns_file );
				$name              = str_replace( '.' . end( $name ), '', $sample_patterns_file );
				$sample_patterns[] = array(
					'alt' => $name,
					'img' => $sample_patterns_url . $sample_patterns_file,
				);
			}
		}
	}
}

// Used to except HTML tags in description arguments where esc_html would remove.
$kses_exceptions = array(
	'a'      => array(
		'href' => array(),
	),
	'strong' => array(),
	'br'     => array(),
	'code'   => array(),
);

/*
 * ---> BEGIN ARGUMENTS
 */

/**
 * All the possible arguments for Redux.
 * For full documentation on arguments, please refer to: https://devs.redux.io/core/arguments/
 */
$theme = wp_get_theme(); // For use with some settings. Not necessary.

// TYPICAL -> Change these values as you need/desire.
$args = array(
	// This is where your data is stored in the database and also becomes your global variable name.
	'opt_name'                  => $opt_name,

	// Name that appears at the top of your panel.
	'display_name'              => $theme->get( 'Name' ),

	// Version that appears at the top of your panel.
	'display_version'           => $theme->get( 'Version' ),

	// Specify if the admin menu should appear or not. Options: menu or submenu (Under appearance only).
	'menu_type'                 => 'menu',

	// Show the sections below the admin menu item or not.
	'allow_sub_menu'            => true,

	// The text to appear in the admin menu.
	'menu_title'                => esc_html__( 'Uncut Options', 'your-textdomain-here' ),

	// The text to appear on the page title.
	'page_title'                => esc_html__( 'Uncut Options', 'your-textdomain-here' ),

	// Disable to create your own Google fonts loader.
	'disable_google_fonts_link' => false,

	// Show the panel pages on the admin bar.
	'admin_bar'                 => true,

	// Icon for the admin bar menu.
	'admin_bar_icon'            => 'dashicons-portfolio',

	// Priority for the admin bar menu.
	'admin_bar_priority'        => 50,

	// Sets a different name for your global variable other than the opt_name.
	'global_variable'           => $opt_name,

	// Show the time the page took to load, etc. (forced on while on localhost or when WP_DEBUG is enabled).
	'dev_mode'                  => true,

	// Enable basic customizer support.
	'customizer'                => false,

	// Allow the panel to open expanded.
	'open_expanded'             => false,

	// Disable the save warning when a user changes a field.
	'disable_save_warn'         => false,

	// Order where the menu appears in the admin area. If there is any conflict, something will not show. Warning.
	'page_priority'             => 90,

	// For a full list of options, visit: http://codex.wordpress.org/Function_Reference/add_submenu_page#Parameters.
	'page_parent'               => 'themes.php',

	// Permissions needed to access the options panel.
	'page_permissions'          => 'manage_options',

	// Specify a custom URL to an icon.
	'menu_icon'                 => '',

	// Force your panel to always open to a specific tab (by id).
	'last_tab'                  => '',

	// Icon displayed in the admin panel next to your menu_title.
	'page_icon'                 => 'icon-themes',

	// Page slug used to denote the panel, will be based off page title, then menu title, then opt_name if not provided.
	'page_slug'                 => $opt_name,

	// On load save the defaults to DB before user clicks save.
	'save_defaults'             => true,

	// Display the default value next to each field when not set to the default value.
	'default_show'              => false,

	// What to print by the field's title if the value shown is default.
	'default_mark'              => '*',

	// Shows the Import/Export panel when not used as a field.
	'show_import_export'        => true,

	// The time transients will expire when the 'database' arg is set.
	'transient_time'            => 60 * MINUTE_IN_SECONDS,

	// Global shut-off for dynamic CSS output by the framework. Will also disable google fonts output.
	'output'                    => true,

	// Allows dynamic CSS to be generated for customizer and google fonts,
	// but stops the dynamic CSS from going to the page head.
	'output_tag'                => true,

	// Disable the footer credit of Redux. Please leave if you can help it.
	'footer_credit'             => '',

	// If you prefer not to use the CDN for ACE Editor.
	// You may download the Redux Vendor Support plugin to run locally or embed it in your code.
	'use_cdn'                   => true,

	// Set the theme of the option panel.  Use 'wp' to use a more modern style, default is classic.
	'admin_theme'               => 'wp',

	// Enable or disable flyout menus when hovering over a menu with submenus.
	'flyout_submenus'           => true,

	// Mode to display fonts (auto|block|swap|fallback|optional)
	// See: https://developer.mozilla.org/en-US/docs/Web/CSS/@font-face/font-display.
	'font_display'              => 'swap',

	// HINTS.
	'hints'                     => array(
		'icon'          => 'el el-question-sign',
		'icon_position' => 'right',
		'icon_color'    => 'lightgray',
		'icon_size'     => 'normal',
		'tip_style'     => array(
			'color'   => 'red',
			'shadow'  => true,
			'rounded' => false,
			'style'   => '',
		),
		'tip_position'  => array(
			'my' => 'top left',
			'at' => 'bottom right',
		),
		'tip_effect'    => array(
			'show' => array(
				'effect'   => 'slide',
				'duration' => '500',
				'event'    => 'mouseover',
			),
			'hide' => array(
				'effect'   => 'slide',
				'duration' => '500',
				'event'    => 'click mouseleave',
			),
		),
	),

	// FUTURE -> Not in use yet, but reserved or partially implemented. Use at your own risk.
	// Possible: options, theme_mods, theme_mods_expanded, transient. Not fully functional, warning!
	'database'                  => '',
	'network_admin'             => true,
	'search'                    => true,
);


// ADMIN BAR LINKS -> Setup custom links in the admin bar menu as external items.
// PLEASE CHANGE THESE SETTINGS IN YOUR THEME BEFORE RELEASING YOUR PRODUCT!!
// If these are left unchanged, they will not display in your panel!
$args['admin_bar_links'][] = array(
	'id'    => 'redux-docs',
	'href'  => '//devs.redux.io/',
	'title' => __( 'Documentation', 'your-textdomain-here' ),
);

$args['admin_bar_links'][] = array(
	'id'    => 'redux-support',
	'href'  => '//github.com/ReduxFramework/redux-framework/issues',
	'title' => __( 'Support', 'your-textdomain-here' ),
);

// SOCIAL ICONS -> Setup custom links in the footer for quick links in your panel footer icons.
// PLEASE CHANGE THESE SETTINGS IN YOUR THEME BEFORE RELEASING YOUR PRODUCT!!
// If these are left unchanged, they will not display in your panel!
$args['share_icons'][] = array(
	'url'   => '//github.com/ReduxFramework/ReduxFramework',
	'title' => 'Visit us on GitHub',
	'icon'  => 'el el-github',
);
$args['share_icons'][] = array(
	'url'   => '//www.facebook.com/pages/Redux-Framework/243141545850368',
	'title' => 'Like us on Facebook',
	'icon'  => 'el el-facebook',
);
$args['share_icons'][] = array(
	'url'   => '//twitter.com/reduxframework',
	'title' => 'Follow us on Twitter',
	'icon'  => 'el el-twitter',
);
$args['share_icons'][] = array(
	'url'   => '//www.linkedin.com/company/redux-framework',
	'title' => 'Find us on LinkedIn',
	'icon'  => 'el el-linkedin',
);

// Panel Intro text -> before the form.
if ( ! isset( $args['global_variable'] ) || false !== $args['global_variable'] ) {
	if ( ! empty( $args['global_variable'] ) ) {
		$v = $args['global_variable'];
	} else {
		$v = str_replace( '-', '_', $args['opt_name'] );
	}

	// translators:  Panel opt_name.
	$args['intro_text'] = '<p>' . sprintf( esc_html__( 'Did you know that Redux sets a global variable for you? To access any of your saved options from within your code you can use your global variable: $%1$s', 'your-textdomain-here' ), '<strong>' . $v . '</strong>' ) . '<p>';
} else {
	$args['intro_text'] = '<p>' . esc_html__( 'This text is displayed above the options panel. It isn\'t required, but more info is always better! The intro_text field accepts all HTML.', 'your-textdomain-here' ) . '</p>';
}

// Add content after the form.
$args['footer_text'] = '<p>' . esc_html__( 'This text is displayed below the options panel. It isn\'t required, but more info is always better! The footer_text field accepts all HTML.', 'your-textdomain-here' ) . '</p>';

Redux::set_args( $opt_name, $args );

/*
 * ---> END ARGUMENTS
 */

/*
 * ---> START HELP TABS
 */
$help_tabs = array(
	array(
		'id'      => 'redux-help-tab-1',
		'title'   => esc_html__( 'Theme Information 1', 'your-textdomain-here' ),
		'content' => '<p>' . esc_html__( 'This is the tab content, HTML is allowed.', 'your-textdomain-here' ) . '</p>',
	),
	array(
		'id'      => 'redux-help-tab-2',
		'title'   => esc_html__( 'Theme Information 2', 'your-textdomain-here' ),
		'content' => '<p>' . esc_html__( 'This is the tab content, HTML is allowed.', 'your-textdomain-here' ) . '</p>',
	),
);
Redux::set_help_tab( $opt_name, $help_tabs );

// Set the help sidebar.
$content = '<p>' . esc_html__( 'This is the sidebar content, HTML is allowed.', 'your-textdomain-here' ) . '</p>';

Redux::set_help_sidebar( $opt_name, $content );

/*
 * <--- END HELP TABS
 */

/*
 * ---> START SECTIONS
 */
 // -> START Basic Fields
			Redux::setSection($opt_name, array(
                'icon' => 'el-icon-cogs',
                'title' => __('General Settings', 'uncut'),
                'fields' => array(  
                    array(
                        'id' => 'favicon',
                        'type' => 'media',
                        'url' => true,
                        'title' => __('Favicon Upload', 'uncut'),
                        'compiler' => 'true',
                        //'mode' => false, // Can be set to false to allow any media type, or can also be set to any mime type.
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your Favicon.', 'uncut'),
                        'default' => ''
                    ),  
 
                    array(
                        'id' => 'home_text',
                        'type' => 'text',
                        'title' => __('Home Text', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Home'
                    ),
                    
                )
            ));

            Redux::setSection($opt_name, array(
                'icon' => ' el-icon-credit-card',
                'id'    => 'header2_settings',
                'title' => __('Header Settings', 'uncut'),
                'fields' => array(  

                    array(
                        'id' => 'header_offcanvas_title',
                        'type' => 'text',
                        'title' => __('Header Offcanvas Title', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Hello There!'
                    ), 

                    array(
                        'id' => 'header_offcanvas_description',
                        'type' => 'textarea',
                        'title' => __('Header Offcanvas Description', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'
                    ), 

                    array(
                        'id' => 'header_offcanvas_contact_title',
                        'type' => 'text',
                        'title' => __('Header Offcanvas Contact Title', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Information'
                    ), 

                    array(
                        'id' => 'header_offcanvas_phone',
                        'type' => 'text',
                        'title' => __('Header Offcanvas Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '+ 4 20 7700 1007'
                    ), 

                    array(
                        'id' => 'header_offcanvas_link_phone',
                        'type' => 'text',
                        'title' => __('Header Offcanvas Link Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'tel:+ 4 20 7700 1007'
                    ), 

                    array(
                        'id' => 'header_offcanvas_email',
                        'type' => 'text',
                        'title' => __('Header Offcanvas Email', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'hello@brizmo.com'
                    ), 

                    array(
                        'id' => 'header_offcanvas_link_email',
                        'type' => 'text',
                        'title' => __('Header Offcanvas Link Email', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'mailto:hello@brizmo.com'
                    ), 

                    array(
                        'id' => 'header_offcanvas_location',
                        'type' => 'text',
                        'title' => __('Header Offcanvas Location', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Avenue de Roma 158b, Lisbon'
                    ), 

                    array(
                        'id' => 'header_offcanvas_link_location',
                        'type' => 'textarea',
                        'title' => __('Header Offcanvas Link Location', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
						'id'       		=> 'header_offcanvas_social',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Header Offcanvas Social', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

                    array(
                        'id' => 'header_offcanvas_social_title',
                        'type' => 'text',
                        'title' => __('Header Offcanvas Social Title', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Follow Us'
                    ), 

                    array(
			            'id'            => 'social_links',
			            'type'          => 'repeater',
			            'title'         => esc_html__( 'Header Social Network', 'uncut' ),
			            'group_values'  => true,
			            'fields'        => array(
			                array(
			                    'id'          => 'text-field',
			                    'type'        => 'text',
			                    'title'       => esc_html__( 'Social Network', 'uncut' ),
			                    'placeholder' => esc_html__( 'Ex: Facebook', 'uncut' ),
			                ),
			                array(
			                    'id'          => 'link-field',
			                    'type'        => 'text',
			                    'title'       => esc_html__( 'URL', 'uncut' ),
			                    'placeholder' => esc_html__( 'https://...', 'uncut' ),
			                ),
			                array(
					            'id'          => 'icon-image',
					            'type'        => 'media',
					            'title'       => esc_html__( 'Icon Image', 'uncut' ),
					            'url'         => true,
					            'desc'        => esc_html__( 'Upload icon image instead of using class', 'uncut' ),
					        ),
			            ),
			        ),
                )
            ));

            Redux::setSection($opt_name, array(
			    'title' => __('Header Medical', 'uncut'),
			    'id' => 'header_medical',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_medical',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_offcanvas_medical',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_medical_phone',
                        'type' => 'text',
                        'title' => __('Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '123 456 4890'
                    ), 

                    array(
                        'id' => 'header_medical_link_phone',
                        'type' => 'text',
                        'title' => __('Link Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'tel:123 456 4890'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Header Corporate', 'uncut'),
			    'id' => 'header_corporate',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_corporate',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_corporate_white',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo White', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_corporate_button',
                        'type' => 'text',
                        'title' => __('Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Free consultation'
                    ), 

                    array(
                        'id' => 'header_corporate_link_button',
                        'type' => 'text',
                        'title' => __('Link Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'logo_offcanvas_corporate',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
						'id'       		=> 'header_corporate_popup',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Header Home Corporate Pop-up', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

                    array(
                        'id' => 'header_corporate_popup_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Pop-up Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your pop-up image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_corporate_popup_icon_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Pop-up Icon Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your pop-up image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_corporate_popup_title',
                        'type' => 'text',
                        'title' => __('Pop-up Title', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Keep in touch with us'
                    ), 

                    array(
                        'id' => 'header_corporate_popup_description',
                        'type' => 'textarea',
                        'title' => __('Pop-up Description', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 

                    array(
                        'id' => 'header_corporate_popup_button',
                        'type' => 'text',
                        'title' => __('Pop-up Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Get started now'
                    ), 

                    array(
                        'id' => 'header_corporate_popup_link_button',
                        'type' => 'text',
                        'title' => __('Pop-up Link Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Header Beauty Salon', 'uncut'),
			    'id' => 'header_beauty',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_beauty',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_beauty_phone',
                        'type' => 'text',
                        'title' => __('Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '123 456 4890'
                    ), 

                    array(
                        'id' => 'header_beauty_link_phone',
                        'type' => 'text',
                        'title' => __('Link Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'tel:123 456 4890'
                    ), 

                    array(
                        'id' => 'logo_offcanvas_beauty',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
						'id'       		=> 'header_beauty_popup',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Header Home Beauty Pop-up', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

                    array(
                        'id' => 'header_beauty_popup_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Pop-up Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your pop-up image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_beauty_popup_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Pop-up Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your pop-up image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_beauty_popup_description',
                        'type' => 'textarea',
                        'title' => __('Pop-up Description', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 

                    array(
                        'id' => 'header_beauty_popup_title',
                        'type' => 'text',
                        'title' => __('Pop-up Title', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '25% OFF'
                    ), 

                    array(
                        'id' => 'header_beauty_popup_subtitle',
                        'type' => 'text',
                        'title' => __('Pop-up Subtitle', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'LIMITTED OFFER'
                    ), 

                    array(
                        'id' => 'header_beauty_popup_button',
                        'type' => 'text',
                        'title' => __('Pop-up Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Book an Appointment'
                    ), 

                    array(
                        'id' => 'header_beauty_popup_link_button',
                        'type' => 'text',
                        'title' => __('Pop-up Link Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_beauty_popup_bottom_text',
                        'type' => 'text',
                        'title' => __('Pop-up Bottom Text', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Don’t show this popup again'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Header Pizza', 'uncut'),
			    'id' => 'header_pizza',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_pizza',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_pizza_white',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo White', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_offcanvas_pizza',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_pizza_button',
                        'type' => 'text',
                        'title' => __('Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'ORDER ONLINE'
                    ), 

                    array(
                        'id' => 'header_pizza_link_button',
                        'type' => 'text',
                        'title' => __('Link Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_pizza_phone',
                        'type' => 'text',
                        'title' => __('Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '+(415) 555‑0132'
                    ), 

                    array(
                        'id' => 'header_pizza_link_phone',
                        'type' => 'text',
                        'title' => __('Link Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'tel:+(415) 555‑0132'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Header Lawyer', 'uncut'),
			    'id' => 'header_lawyer',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_lawyer',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_offcanvas_lawyer',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_lawyer_button',
                        'type' => 'text',
                        'title' => __('Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Send Message'
                    ), 

                    array(
                        'id' => 'header_lawyer_link_button',
                        'type' => 'text',
                        'title' => __('Link Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_lawyer_phone',
                        'type' => 'text',
                        'title' => __('Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '999 2365 4656'
                    ), 

                    array(
                        'id' => 'header_lawyer_link_phone',
                        'type' => 'text',
                        'title' => __('Link Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'tel:999 2365 4656'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Header Crypto Currency', 'uncut'),
			    'id' => 'header_currency',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_currency',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_offcanvas_currency',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_currency_button',
                        'type' => 'text',
                        'title' => __('Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Register Now'
                    ), 

                    array(
                        'id' => 'header_currency_link_button',
                        'type' => 'text',
                        'title' => __('Link Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Header Charity', 'uncut'),
			    'id' => 'header_charity',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_charity',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_offcanvas_charity',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_charity_button',
                        'type' => 'text',
                        'title' => __('Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Lets Talk'
                    ), 

                    array(
                        'id' => 'header_charity_link_button',
                        'type' => 'text',
                        'title' => __('Link Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_charity_phone',
                        'type' => 'text',
                        'title' => __('Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '123 456 4890'
                    ), 

                    array(
                        'id' => 'header_charity_link_phone',
                        'type' => 'text',
                        'title' => __('Link Phone', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'tel:123 456 4890'
                    ), 

                    array(
                        'id' => 'header_charity_greeting',
                        'type' => 'text',
                        'title' => __('Greeting', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Fight for causes and save the world.'
                    ), 

                    array(
                        'id' => 'header_charity_text_link',
                        'type' => 'text',
                        'title' => __('Text Link', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Read Stories'
                    ), 

                    array(
                        'id' => 'header_charity_link_text',
                        'type' => 'text',
                        'title' => __('Link Text', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_charity_facebook',
                        'type' => 'text',
                        'title' => __('Link Facebook', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_charity_vimeo',
                        'type' => 'text',
                        'title' => __('Link Vimeo', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_charity_linkedin',
                        'type' => 'text',
                        'title' => __('Link Linkedin', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_charity_x',
                        'type' => 'text',
                        'title' => __('Link X', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Header IT Solution', 'uncut'),
			    'id' => 'header_itsolution',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_it',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_it_white',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo White', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_offcanvas_it',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_it_button',
                        'type' => 'text',
                        'title' => __('Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Contact Us'
                    ), 

                    array(
                        'id' => 'header_it_link_button',
                        'type' => 'text',
                        'title' => __('Link Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Header Digital', 'uncut'),
			    'id' => 'header_digital',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_digital',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_offcanvas_digital',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'header_digital_button',
                        'type' => 'text',
                        'title' => __('Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Get Started'
                    ), 

                    array(
                        'id' => 'header_digital_link_button',
                        'type' => 'text',
                        'title' => __('Link Button', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ),

                    array(
                        'id' => 'header_greeting_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Greeting Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ), 

                    array(
                        'id' => 'header_digital_greeting',
                        'type' => 'textarea',
                        'title' => __('Greeting', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Write your greeting'
                    ), 

                    array(
						'id'       		=> 'header_digital_lang',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Header Digital Languages', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

					array(
                        'id' => 'header_digital_facebook',
                        'type' => 'text',
                        'title' => __('Link Facebook', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_digital_x',
                        'type' => 'text',
                        'title' => __('Link X', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_digital_instagram',
                        'type' => 'text',
                        'title' => __('Link Instagram', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
                        'id' => 'header_digital_pinterest',
                        'type' => 'text',
                        'title' => __('Link Pinterest', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 

                    array(
						'id'       		=> 'header_digital_popup',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Header Digital Pop-up', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

					array(
                        'id' => 'header_digital_popup_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Pop-up Image', 'uncut'),
                        'compiler' => 'true',
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ), 

                    array(
                        'id' => 'header_digital_popup_form',
                        'type' => 'text',
                        'title' => __('Contact Form', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '#'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Header Showcase', 'uncut'),
			    'id' => 'header_showcase',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'logo_showcase',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_showcase_white',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo White', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'logo_offcanvas_showcase',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Logo Offcanvas', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),
			    )
			));

			Redux::setSection($opt_name, array(
                'icon' => ' el-icon-credit-card',
                'title' => __('Footer Settings', 'uncut'),
                'fields' => array(
                	array(
                        'id' => 'footer_facebook',
                        'type' => 'text',
                        'title' => __('Footer Link Facebook', 'uncut'),
                        'default' => 'https://www.facebook.com/'
                    ), 

                    array(
                        'id' => 'footer_x',
                        'type' => 'text',
                        'title' => __('Footer Link X', 'uncut'),
                        'default' => 'https://www.x.com/'
                    ), 

                    array(
                        'id' => 'footer_linkedin',
                        'type' => 'text',
                        'title' => __('Footer Link Linkedin', 'uncut'),
                        'default' => 'https://www.linkedin.com/'
                    ), 

                    array(
                        'id' => 'footer_vimeo',
                        'type' => 'text',
                        'title' => __('Footer Link Vimeo', 'uncut'),
                        'default' => 'https://www.vimeo.com/'
                    ), 
                )
            ));

            Redux::setSection($opt_name, array(
			    'title' => __('Footer Medical Settings', 'uncut'),
			    'id' => 'footer_medical',
			    'subsection' => true,
			    'fields' => array(
                    array(
                        'id' => 'footer_logo_medical',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Footer Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_medical_text',
                        'type' => 'textarea',
                        'title' => __('Footer Text', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your text here.'
                    ), 

                    array(
                        'id' => 'footer_medical_description',
                        'type' => 'textarea',
                        'title' => __('Footer Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Footer Corporate Settings', 'uncut'),
			    'id' => 'footer_corporate',
			    'subsection' => true,
			    'fields' => array(
			    	array(
						'id'       		=> 'footer_corporate_animation',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Footer Corporate Animation', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

                    array(
                        'id' => 'footer_logo_corporate',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Footer Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_corporate_text',
                        'type' => 'textarea',
                        'title' => __('Footer Text', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your text here.'
                    ), 

                    array(
                        'id' => 'footer_corporate_form',
                        'type' => 'textarea',
                        'title' => __('Footer Form', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => ''
                    ), 

                    array(
                        'id' => 'footer_corporate_description',
                        'type' => 'textarea',
                        'title' => __('Footer Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Footer Beauty Settings', 'uncut'),
			    'id' => 'footer_beauty',
			    'subsection' => true,
			    'fields' => array(
                    array(
                        'id' => 'footer_beauty_bg',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Background Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_beauty_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_logo_beauty',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Footer Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_beauty_text',
                        'type' => 'textarea',
                        'title' => __('Footer Text', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your text here.'
                    ), 

                    array(
                        'id' => 'footer_beauty_description',
                        'type' => 'textarea',
                        'title' => __('Footer Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Footer Pizza Settings', 'uncut'),
			    'id' => 'footer_pizza',
			    'subsection' => true,
			    'fields' => array(

			    	array(
                        'id' => 'footer_pizza_bg',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Background Image Home Page', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_pizza_bg_2',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Background Image Other Page', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_pizza_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_pizza_shape_image_2',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Shape Image 2', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_logo_pizza',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Footer Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_pizza_text',
                        'type' => 'textarea',
                        'title' => __('Footer Text', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your text here.'
                    ), 

                    array(
                        'id' => 'footer_pizza_description',
                        'type' => 'textarea',
                        'title' => __('Footer Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Footer Lawyer Settings', 'uncut'),
			    'id' => 'footer_lawyer',
			    'subsection' => true,
			    'fields' => array(
                    array(
                        'id' => 'footer_logo_lawyer',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Footer Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_lawyer_text',
                        'type' => 'textarea',
                        'title' => __('Footer Text', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your text here.'
                    ), 

                    array(
                        'id' => 'footer_lawyer_description',
                        'type' => 'textarea',
                        'title' => __('Footer Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Footer Crypto Currency Settings', 'uncut'),
			    'id' => 'footer_currency',
			    'subsection' => true,
			    'fields' => array(
                    array(
                        'id' => 'footer_currency_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_logo_currency',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Footer Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_currency_form',
                        'type' => 'textarea',
                        'title' => __('Footer Form', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => ''
                    ), 

                    array(
                        'id' => 'footer_currency_description',
                        'type' => 'textarea',
                        'title' => __('Footer Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Footer Charity Settings', 'uncut'),
			    'id' => 'footer_charity',
			    'subsection' => true,
			    'fields' => array(
                    array(
                        'id' => 'footer_charity_bg',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Background Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_charity_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_logo_charity',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Footer Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_charity_description',
                        'type' => 'textarea',
                        'title' => __('Footer Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Footer IT Solution Settings', 'uncut'),
			    'id' => 'footer_it',
			    'subsection' => true,
			    'fields' => array(

                    array(
                        'id' => 'footer_logo_it',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Footer Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_it_text',
                        'type' => 'textarea',
                        'title' => __('Footer Text', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your text here.'
                    ), 

                    array(
                        'id' => 'footer_it_description',
                        'type' => 'textarea',
                        'title' => __('Footer Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Footer Digital & Showcase Settings', 'uncut'),
			    'id' => 'footer_digital',
			    'subsection' => true,
			    'fields' => array(

                    array(
                        'id' => 'footer_logo_digital',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Footer Logo', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your logo image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'footer_digital_form_title',
                        'type' => 'text',
                        'title' => __('Form Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Form Title'
                    ), 

                    array(
                        'id' => 'footer_digital_form',
                        'type' => 'textarea',
                        'title' => __('Footer Form', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => ''
                    ), 

                    array(
                        'id' => 'footer_digital_description',
                        'type' => 'textarea',
                        'title' => __('Footer Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
                'icon' => ' el-icon-user',
                'id'    => 'team_settings',
                'title' => __('Team Settings', 'uncut'),
                'fields' => array(  
                )
            ));

            Redux::setSection($opt_name, array(
			    'title' => __('Doctor Medical Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'doctor_medical',
			    'fields' => array(
			    	array(
                        'id' => 'doctor_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Doctor Details Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'doctor_details_title',
                        'type' => 'text',
                        'title' => __('Doctor Details Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Doctor Details'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Team Corporate Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'team_corporate',
			    'fields' => array(
			    	array(
                        'id' => 'team_corporate_details_banner_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Team Corporate Details Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'team_corporate_details_title',
                        'type' => 'text',
                        'title' => __('Team Corporate Details Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Team Details'
                    ), 
                    array(
                        'id' => 'team_corporate_details_subtitle',
                        'type' => 'text',
                        'title' => __('Team Corporate Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Meet our fantastic team.'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Salon Expert Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'salon_expert',
			    'fields' => array(
			    	array(
                        'id' => 'salon_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Salon Expert Details Background Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'salon_details_featured_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Salon Expert Details Banner Featured Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
			    	array(
                        'id' => 'salon_details_shape_image_1',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Salon Expert Details Shape Image 1', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'salon_details_shape_image_2',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Salon Expert Details Shape Image 2', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'salon_details_shape_image_3',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Salon Expert Details Shape Image 3', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'salon_details_subtitle',
                        'type' => 'text',
                        'title' => __('Salon Expert Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Our salon expert'
                    ), 
                    array(
                        'id' => 'salon_details_title',
                        'type' => 'text',
                        'title' => __('Salon Expert Details Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Team Details'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Chefs Pizza Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'chef_pizza',
			    'fields' => array(
			    	array(
                        'id' => 'chef_details_background_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Chef Details Background Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
			    	array(
                        'id' => 'chef_details_shape_image_1',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Chef Details Shape Image 1', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'chef_details_shape_image_2',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Chef Details Shape Image 2', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'chef_details_title',
                        'type' => 'text',
                        'title' => __('Chef Details Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Chef Details'
                    ), 
                    array(
                        'id' => 'chef_details_subtitle',
                        'type' => 'text',
                        'title' => __('Chef Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Huge experience chefs we have'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Volunteer Charity Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'volunteer_charity',
			    'fields' => array(
			    	array(
                        'id' => 'volunteer_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Volunteer Details Background Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
			    	array(
                        'id' => 'volunteer_details_featured_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Volunteer Details Featured Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'volunteer_details_shape_image_1',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Volunteer Details Shape Image 1', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'volunteer_details_shape_image_2',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Volunteer Details Shape Image 2', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'volunteer_details_shape_image_3',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Volunteer Details Shape Image 3', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'volunteer_details_shape_image_4',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Volunteer Details Shape Image 4', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'volunteer_details_title',
                        'type' => 'text',
                        'title' => __('Volunteer Details Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Volunteer Details'
                    ), 
                    array(
                        'id' => 'volunteer_details_subtitle',
                        'type' => 'text',
                        'title' => __('Volunteer Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'We should help who need really help!'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Lawyer Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'lawyer',
			    'fields' => array(
                    array(
                        'id' => 'lawyer_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Lawyer Details Background Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'lawyer_details_title',
                        'type' => 'text',
                        'title' => __('Lawyer Details Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Single lawyers'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Team IT Solution Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'team_it',
			    'fields' => array(
			    	array(
                        'id' => 'teamit_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Team IT Solution Details Background Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'teamit_details_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Team IT Solution Details Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'teamit_details_title',
                        'type' => 'text',
                        'title' => __('Team IT Solution Details Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Team Details'
                    ), 
                    array(
                        'id' => 'teamit_details_subtitle',
                        'type' => 'textarea',
                        'title' => __('Team IT Solution Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'We should help who need really help!'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Team Digital Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'team_digital',
			    'fields' => array(
                    array(
                        'id' => 'teamdigital_details_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Team Digital Details Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'teamdigital_details_subtitle',
                        'type' => 'text',
                        'title' => __('Team Digital Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Our team members'
                    ), 
                    array(
                        'id' => 'teamdigital_details_title',
                        'type' => 'text',
                        'title' => __('Team Digital Details Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Team details'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
                'icon' => ' el-icon-credit-card',
                'id'    => 'service_settings',
                'title' => __('Service Settings', 'uncut'),
                'fields' => array(  
                )
            ));

			Redux::setSection($opt_name, array(
			    'title' => __('Service Corporate Settings', 'uncut'),
			    'id' => 'service_corporate',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'service_corporate_details_banner_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service Corporate Details Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'service_corporate_details_subtitle',
                        'type' => 'textarea',
                        'title' => __('Service Corporate Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => ''
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Service Beauty Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'service_beauty',
			    'fields' => array(
			    	array(
                        'id' => 'service_salon_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service Beauty Details Background Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'service_salon_details_featured_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service Beauty Details Banner Featured Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
			    	array(
                        'id' => 'service_salon_details_shape_image_1',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service Beauty Details Shape Image 1', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'service_salon_details_shape_image_2',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service Beauty Details Shape Image 2', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'service_salon_details_shape_image_3',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service Beauty Details Shape Image 3', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'service_salon_details_subtitle',
                        'type' => 'text',
                        'title' => __('Service Beauty Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'OUR SERVICE'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Service Lawyer Settings', 'uncut'),
			    'id' => 'service_lawyer',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'service_lawyer_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service Lawyer Details Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Causes Charity Settings', 'uncut'),
			    'subsection' => true,
			    'id' => 'causes_charity',
			    'fields' => array(
			    	array(
                        'id' => 'causes_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Causes Details Background Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
			    	array(
                        'id' => 'causes_details_featured_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Causes Details Featured Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'causes_details_shape_image_1',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Causes Details Shape Image 1', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'causes_details_shape_image_2',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Causes Details Shape Image 2', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'causes_details_shape_image_3',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Causes Details Shape Image 3', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'causes_details_shape_image_4',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Causes Details Shape Image 4', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'causes_details_subtitle',
                        'type' => 'text',
                        'title' => __('Causes Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'We should help who need really help!'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Service IT Solution Settings', 'uncut'),
			    'id' => 'service_itsolution',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'serviceit_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service IT Solution Details Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'serviceit_details_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service IT Solution Details Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'serviceit_details_subtitle',
                        'type' => 'textarea',
                        'title' => __('Service IT Solution Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => ''
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Service Digital Settings', 'uncut'),
			    'id' => 'service_digital',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'service_digital_details_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Service Digital Details Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'service_digital_details_title',
                        'type' => 'text',
                        'title' => __('Service Digital Details Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Service details'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
                'icon' => ' el-icon-credit-card',
                'id'    => 'portfolio_settings',
                'title' => __('Portfolio Settings', 'uncut'),
                'fields' => array(  
                )
            ));

            Redux::setSection($opt_name, array(
			    'title' => __('Portfolio IT Solution Settings', 'uncut'),
			    'id' => 'portfolio_itsolution',
			    'subsection' => true,
			    'fields' => array(
			    	array(
                        'id' => 'portfolioit_details_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Portfolio IT Solution Details Background Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'portfolioit_details_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Portfolio IT Solution Details Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'portfolioit_details_description',
                        'type' => 'textarea',
                        'title' => __('Portfolio IT Solution Details Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Write your description here.'
                    ), 
                    array(
                        'id' => 'portfolioit_cat_text',
                        'type' => 'text',
                        'title' => __('Portfolio IT Solution Category Text', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Category:'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Portfolio Digital Settings', 'uncut'),
			    'id' => 'portfolio_digital',
			    'subsection' => true,
			    'fields' => array(
                    array(
                        'id' => 'portfolio_digital_details_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Portfolio Digital Details Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'portfolio_digital_details_subtitle',
                        'type' => 'text',
                        'title' => __('Portfolio Digital Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Portfolio details'
                    ), 
                    array(
                        'id' => 'portfolio_digital_type_label',
                        'type' => 'text',
                        'title' => __('Portfolio Digital Type Label', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Project Type:'
                    ), 
                    array(
                        'id' => 'portfolio_digital_cat_label',
                        'type' => 'text',
                        'title' => __('Portfolio Digital Category Label', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Role:'
                    ), 
                    array(
                        'id' => 'portfolio_digital_share_label',
                        'type' => 'text',
                        'title' => __('Portfolio Digital Share Label', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Share:'
                    ), 
			    )
			));

			Redux::setSection($opt_name, array(
			    'title' => __('Portfolio Showcase Settings', 'uncut'),
			    'id' => 'portfolio_showcase',
			    'subsection' => true,
			    'fields' => array(
                    array(
                        'id' => 'portfolio_showcase_details_shape_image',
                        'type' => 'media',
                        'url' => true,	
                        'title' => __('Portfolio Showcase Details Shape Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),
                    array(
                        'id' => 'portfolio_showcase_details_subtitle',
                        'type' => 'text',
                        'title' => __('Portfolio Showcase Details Subtitle', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Portfolio details'
                    ), 
                    array(
                        'id' => 'portfolio_showcase_type_label',
                        'type' => 'text',
                        'title' => __('Portfolio Showcase Type Label', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Project Type:'
                    ), 
                    array(
                        'id' => 'portfolio_showcase_cat_label',
                        'type' => 'text',
                        'title' => __('Portfolio Showcase Category Label', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Role:'
                    ), 
                    array(
                        'id' => 'portfolio_showcase_share_label',
                        'type' => 'text',
                        'title' => __('Portfolio Showcase Share Label', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Share:'
                    ), 
			    )
			));
            
            Redux::setSection($opt_name, array(
                'icon' => 'el-icon-list',
                'title' => __('Blog Settings', 'uncut'),
                'fields' => array(
                	array(
                        'id' => 'blog_details_banner_image',
                        'type' => 'media',
                        'url' => true,
                        'title' => __('Blog Details Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'blog_banner_image',
                        'type' => 'media',
                        'url' => true,
                        'title' => __('Blog Banner Image', 'uncut'),
                        'compiler' => 'true',
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => 'blog_title',
                        'type' => 'text',
                        'title' => __('Blog Title', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Blog'
                    ),

                    array(
                        'id' => 'blog_subtitle',
                        'type' => 'text',
                        'title' => __('Blog Subtitle', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Latest articles from our blog post'
                    ),

                    array(
						'id'       		=> 'blog_animation',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Blog Animation', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

                    array(
						'id'       		=> 'blog_tag_share',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Blog Tag & Share', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

					array(
						'id'       		=> 'blog_author',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Blog Author', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

                    array(
						'id'       		=> 'blog_related',
						'type'     		=> 'switch',
						'title'    		=> esc_html__( 'Switch Blog Related', 'uncut' ),
						'on'	   		=> esc_html__( 'Show', 'uncut' ),
						'off'	   		=> esc_html__( 'Hide', 'uncut' ),
						'default'  		=> true,
						'compiler'		=> true,
					),

					array(
                        'id' => 'blog_related_title',
                        'type' => 'text',
                        'title' => __('Blog Related Title', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'You may also like!'
                    ),
                    
                    array(
                        'id' => 'blog_excerpt',
                        'type' => 'text',
                        'title' => __('Blog custom excerpt length', 'uncut'),
                        'subtitle' => __('Input Blog custom excerpt length', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '30'
                    ),

                    array(
                        'id' => 'read_more',
                        'type' => 'text',
                        'title' => __('Read More', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Read More'
                    ),

                )
            ));
            
            Redux::setSection($opt_name, array(
                'icon' => 'el-icon-graph',
                'title' => __('404 Settings', 'uncut'),
                'fields' => array(
                	array(
                        'id' => '404_banner_image',
                        'type' => 'media',
                        'url' => true,
                        'title' => __('404 Banner Image', 'uncut'),
                        'compiler' => 'true',
                        //'mode' => false, // Can be set to false to allow any media type, or can also be set to any mime type.
                        'desc' => __('', 'uncut'),
                        'subtitle' => __('Upload your image', 'uncut'),
                        'default' => ''
                    ),

                    array(
                        'id' => '404_heading',
                        'type' => 'text',
                        'title' => __('404 Banner Heading', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '404 Page'
                    ),

                    array(
                        'id' => '404_title',
                        'type' => 'text',
                        'title' => __('404 Title', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'OOPS! Nothing Was Found'
                    ),

                    array(
                        'id' => '404_description',
                        'type' => 'textarea',
                        'title' => __('404 Description', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => '404 Description'
                    ),

                    array(
                        'id' => '404_button',
                        'type' => 'text',
                        'title' => __('404 Button', 'uncut'),
                        'subtitle' => __('', 'uncut'),
                        'desc' => __('', 'uncut'),
                        'default' => 'Back To Home'
                    ),
                 )
            ));
            
            Redux::setSection($opt_name, array(
                'icon' => 'el-icon-website',
                'title' => __('Styling Options', 'uncut'),
                'fields' => array(
                )
            ));

/**
 * Raw README
 */
if ( file_exists( $dir . '/../README.md' ) ) {
	$section = array(
		'icon'   => 'el el-list-alt',
		'title'  => esc_html__( 'Documentation', 'your-textdomain-here' ),
		'fields' => array(
			array(
				'id'           => 'opt-raw-documentation',
				'type'         => 'raw',
				'markdown'     => true,
				'content_path' => __DIR__ . '/../README.md', // FULL PATH, not relative, please.
			),
		),
	);

	Redux::set_section( $opt_name, $section );
}

Redux::set_section(
	$opt_name,
	array(
		'icon'            => 'el el-list-alt',
		'title'           => esc_html__( 'Customizer Only', 'your-textdomain-here' ),
		'desc'            => '<p class="description">' . esc_html__( 'This Section should be visible only in Customizer', 'your-textdomain-here' ) . '</p>',
		'customizer_only' => true,
		'fields'          => array(
			array(
				'id'              => 'opt-customizer-only',
				'type'            => 'select',
				'title'           => esc_html__( 'Customizer Only Option', 'your-textdomain-here' ),
				'subtitle'        => esc_html__( 'The subtitle is NOT visible in customizer', 'your-textdomain-here' ),
				'desc'            => esc_html__( 'The field desc is NOT visible in customizer.', 'your-textdomain-here' ),
				'customizer_only' => true,
				'options'         => array(
					'1' => esc_html__( 'Opt 1', 'your-textdomain-here' ),
					'2' => esc_html__( 'Opt 2', 'your-textdomain-here' ),
					'3' => esc_html__( 'Opt 3', 'your-textdomain-here' ),
				),
				'default'         => '2',
			),
		),
	)
);

/*
 * <--- END SECTIONS
 */

/*
 * YOU MUST PREFIX THE FUNCTIONS BELOW AND ACTION FUNCTION CALLS OR OTHER CONFIGS MAY OVERRIDE YOUR CODE.
 */

/*
 * --> Action hook examples.
 */

// Function to test the compiler hook and demo CSS output.
// Above 10 is a priority, but 2 is necessary to include the dynamically generated CSS to be sent to the function.
// add_filter('redux/options/' . $opt_name . '/compiler', 'compiler_action', 10, 3);
//
// Change the arguments after they've been declared, but before the panel is created.
// add_filter('redux/options/' . $opt_name . '/args', 'change_arguments' );
//
// Change the default value of a field after it's been set, but before it's been used.
// add_filter('redux/options/' . $opt_name . '/defaults', 'change_defaults' );
//
// Dynamically add a section.
// It can be also used to modify sections/fields.
// add_filter('redux/options/' . $opt_name . '/sections', 'dynamic_section');
// .
if ( ! function_exists( 'compiler_action' ) ) {
	/**
	 * This is a test function that will let you see when the compiler hook occurs.
	 * It only runs if a field's value has changed and compiler=>true is set.
	 *
	 * @param array  $options        Options values.
	 * @param string $css            Compiler selector CSS values  compiler => array( CSS SELECTORS ).
	 * @param array  $changed_values Any values changed since last save.
	 */
	function compiler_action( array $options, string $css, array $changed_values ) {
		echo '<h1>The compiler hook has run!</h1>';
		echo '<pre>';
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions
		print_r( $changed_values ); // Values that have changed since the last save.
		// echo '<br/>';
		// print_r($options); //Option values.
		// echo '<br/>';
		// print_r($css); // Compiler selector CSS values compiler => array( CSS SELECTORS ).
		echo '</pre>';
	}
}

if ( ! function_exists( 'redux_validate_callback_function' ) ) {
	/**
	 * Custom function for the callback validation referenced above
	 *
	 * @param array $field          Field array.
	 * @param mixed $value          New value.
	 * @param mixed $existing_value Existing value.
	 *
	 * @return array
	 */
	function redux_validate_callback_function( array $field, $value, $existing_value ): array {
		$error   = false;
		$warning = false;

		// Do your validation.
		if ( 1 === (int) $value ) {
			$error = true;
			$value = $existing_value;
		} elseif ( 2 === (int) $value ) {
			$warning = true;
			$value   = $existing_value;
		}

		$return['value'] = $value;

		if ( true === $error ) {
			$field['msg']    = 'your custom error message';
			$return['error'] = $field;
		}

		if ( true === $warning ) {
			$field['msg']      = 'your custom warning message';
			$return['warning'] = $field;
		}

		return $return;
	}
}


if ( ! function_exists( 'dynamic_section' ) ) {
	/**
	 * Custom function for filtering the section array.
	 * Good for child themes to override or add to the sections.
	 * Simply include this function in the child themes functions.php file.
	 * NOTE: the defined constants for URLs and directories will NOT be available at this point in a child theme,
	 * so you must use get_template_directory_uri() if you want to use any of the built-in icons.
	 *
	 * @param array $sections Section array.
	 *
	 * @return array
	 */
	function dynamic_section( array $sections ): array {
		$sections[] = array(
			'title'  => esc_html__( 'Section via hook', 'your-textdomain-here' ),
			'desc'   => '<p class="description">' . esc_html__( 'This is a section created by adding a filter to the sections array. Can be used by child themes to add/remove sections from the options.', 'your-textdomain-here' ) . '</p>',
			'icon'   => 'el el-paper-clip',

			// Leave this as a blank section, no options just some intro text set above.
			'fields' => array(),
		);

		return $sections;
	}
}

if ( ! function_exists( 'change_arguments' ) ) {
	/**
	 * Filter hook for filtering the args.
	 * Good for child themes to override or add to the args array.
	 * It can also be used in other functions.
	 *
	 * @param array $args Global arguments array.
	 *
	 * @return array
	 */
	function change_arguments( array $args ): array {
		$args['dev_mode'] = true;

		return $args;
	}
}

if ( ! function_exists( 'change_defaults' ) ) {
	/**
	 * Filter hook for filtering the default value of any given field. Very useful in development mode.
	 *
	 * @param array $defaults Default value array.
	 *
	 * @return array
	 */
	function change_defaults( array $defaults ): array {
		$defaults['str_replace'] = esc_html__( 'Testing filter hook!', 'your-textdomain-here' );

		return $defaults;
	}
}

if ( ! function_exists( 'redux_custom_sanitize' ) ) {
	/**
	 * Function to be used if the field sanitizes argument.
	 * Return value MUST be formatted or cleaned text to display.
	 *
	 * @param string $value Value to evaluate or clean.  Required.
	 *
	 * @return string
	 */
	function redux_custom_sanitize( string $value ): string {
		$return = '';

		foreach ( explode( ' ', $value ) as $w ) {
			foreach ( str_split( $w ) as $k => $v ) {
				if ( ( $k + 1 ) % 2 !== 0 && ctype_alpha( $v ) ) {
					$return .= mb_strtoupper( $v );
				} else {
					$return .= $v;
				}
			}

			$return .= ' ';
		}

		return $return;
	}
}
