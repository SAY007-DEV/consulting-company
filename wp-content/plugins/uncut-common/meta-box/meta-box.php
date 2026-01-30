<?php
/**
 * Plugin Name: Meta Box
 * Plugin URI:  https://metabox.io
 * Description: Create custom meta boxes and custom fields in WordPress.
 * Version:     5.3.3
 * Author:      MetaBox.io
 * Author URI:  https://metabox.io
 * License:     GPL2+
 * Text Domain: meta-box
 * Domain Path: /languages/
 *
 * @package Meta Box
 */

if ( defined( 'ABSPATH' ) && ! defined( 'RWMB_VER' ) ) {
	register_activation_hook( __FILE__, 'rwmb_check_php_version' );

	/**
	 * Display notice for old PHP version.
	 */
	function rwmb_check_php_version() {
		if ( version_compare( phpversion(), '5.3', '<' ) ) {
			die( esc_html__( 'Meta Box requires PHP version 5.3+. Please contact your host to upgrade.', 'meta-box' ) );
		}
	}




	require_once dirname( __FILE__ ) . '/inc/loader.php';
	$rwmb_loader = new RWMB_Loader();
	$rwmb_loader->init();


	add_filter( 'rwmb_meta_boxes', function ( $meta_boxes ) {

	$prefix = '_cmb_';


  // Open Code
    
    $meta_boxes[] = array(

        'id'         => 'post_setting',

        'title'      => 'Post Setting',

        'pages'      => array('post'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(

                'name' => 'Featured Image 2',

                'desc' => 'Import the image to display in sidebar of blog sidebar',

                'id'   => $prefix . 'featured_image_2',

                'type'    => 'single_image',

            ),

            array(

                'name' => 'Featured Image 3',

                'desc' => 'Import the image to display in blog sidebar',

                'id'   => $prefix . 'featured_image_3',

                'type'    => 'single_image',

            ),

            array(

                'name' => 'Featured Image 4',

                'desc' => 'Import the image to display in lawyer page',

                'id'   => $prefix . 'featured_image_4',

                'type'    => 'single_image',

            ),

            array(

                'name' => 'Featured Image 5',

                'desc' => 'Import the image to display in charity page',

                'id'   => $prefix . 'featured_image_5',

                'type'    => 'single_image',

            ),

            array(

                'name' => 'Featured Image 6',

                'desc' => 'Import the image to display in it solution home page',

                'id'   => $prefix . 'featured_image_6',

                'type'    => 'single_image',

            ),

            array(

                'name' => 'Featured Image 7',

                'desc' => 'Import the image to display in it solution blog page',

                'id'   => $prefix . 'featured_image_7',

                'type'    => 'single_image',

            ),

            array(

                'name' => 'Link Share Facebook',

                'id'   => $prefix . 'link_facebook_share',

                'type'    => 'text',

            ),

            array(

                'name' => 'Link Share X',

                'id'   => $prefix . 'link_x_share',

                'type'    => 'text',

            ),

            array(

                'name' => 'Link Share Linkedin',

                'id'   => $prefix . 'link_linkedin_share',

                'type'    => 'text',

            ),

            array(

                'name' => 'Link Instagram Share',

                'id'   => $prefix . 'link_instagram_share',

                'type'    => 'text',

            ),

            array(

                'name' => 'Link Youtube Share',

                'id'   => $prefix . 'link_youtube_share',

                'type'    => 'text',

            ),

            array(

                'name' => 'Link Video',

                'id'   => $prefix . 'video_link',

                'type'    => 'textarea',

            ),

            array(

                'name' => 'Blog Lawyer Excerpt',

                'desc' => 'Show in blog lawyer section',

                'id'   => $prefix . 'blog_lawyer_excerpt',

                'type'    => 'textarea',

            ),

            array(

                'name' => 'Blog Charity Excerpt',

                'desc' => 'Show in blog charity section',

                'id'   => $prefix . 'blog_charity_excerpt',

                'type'    => 'textarea',

            ),

            array(

                'name' => 'Blog IT Solution Excerpt',

                'desc' => 'Show in blog it solution section',

                'id'   => $prefix . 'blog_it_excerpt',

                'type'    => 'textarea',

            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'doctormedical_setting',

        'title'      => 'Doctor Medical Setting',

        'pages'      => array('DoctorMedical'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Job',
                'id'   => $prefix . 'doctor_job',
                'type'    => 'text',
            ),

            array(
                'name' => 'Description',
                'id'   => $prefix . 'doctor_description',
                'type'    => 'textarea',
            ),

            array(
                'name' => 'Phone',
                'id'   => $prefix . 'doctor_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Phone',
                'id'   => $prefix . 'doctor_link_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Email',
                'id'   => $prefix . 'doctor_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Email',
                'id'   => $prefix . 'doctor_link_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Facebook',
                'id'   => $prefix . 'doctor_facebook',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Vimeo',
                'id'   => $prefix . 'doctor_vimeo',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Linkedin',
                'id'   => $prefix . 'doctor_linkedin',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link X',
                'id'   => $prefix . 'doctor_x',
                'type'    => 'text',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'salonexpert_setting',

        'title'      => 'Salon Expert Setting',

        'pages'      => array('SalonExpert'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Job',
                'id'   => $prefix . 'salon_job',
                'type'    => 'text',
            ),

            array(
                'name' => 'Description',
                'id'   => $prefix . 'salon_description',
                'type'    => 'textarea',
            ),

            array(
                'name' => 'Phone',
                'id'   => $prefix . 'salon_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Phone',
                'id'   => $prefix . 'salon_link_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Email',
                'id'   => $prefix . 'salon_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Email',
                'id'   => $prefix . 'salon_link_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Facebook',
                'id'   => $prefix . 'salon_facebook',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Linkedin',
                'id'   => $prefix . 'salon_linkedin',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link X',
                'id'   => $prefix . 'salon_x',
                'type'    => 'text',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'portfolio_setting',

        'title'      => 'Portfolio Setting',

        'pages'      => array('portfolio'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name'          => 'Choose Style',

                'type'          => 'select',

                'id'            => $prefix . 'portfolio_style',

                'default'       => '1',

                'options'       => [
                    '1'        => 'Light',
                    '2'        => 'Dark',
                ]
            ),

            array(

                'name' => 'Featured Image 2 (In Popup Modal)',

                'desc' => 'Import the image to display in the popup modal portfolio',

                'id'   => $prefix . 'portfolio_image_2',

                'type'    => 'single_image',

            ),

            array(

                'name' => 'Portfolio Content (In Popup Modal)',

                'desc'    => 'Enter the content to display in the popup modal portfolio',

                'id'   => $prefix . 'portfolio_content',

                'type'    => 'wysiwyg',

            ),

            array(

                'name' => 'Link Share Facebook (In Popup Modal)',

                'id'   => $prefix . 'portfolio_facebook_share',

                'type'    => 'text',

            ),

            array(

                'name' => 'Link Share Linkedin (In Popup Modal)',

                'id'   => $prefix . 'portfolio_linkedin_share',

                'type'    => 'text',

            ),

            array(

                'name' => 'Link Instagram Share (In Popup Modal)',

                'id'   => $prefix . 'portfolio_instagram_share',

                'type'    => 'text',

            ),

            array(

                'name' => 'Link Youtube Share (In Popup Modal)',

                'id'   => $prefix . 'portfolio_youtube_share',

                'type'    => 'text',

            ),

            array(

                'name' => 'Portfolio Details Sidebar (In Popup Modal)',

                'desc'    => 'Enter the details sidebar to display in the popup modal portfolio',

                'id'   => $prefix . 'portfolio_details_sidebar',

                'type'    => 'wysiwyg',

            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'chefpizza_setting',

        'title'      => 'Chef Pizza Setting',

        'pages'      => array('ChefPizza'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Job',
                'id'   => $prefix . 'chef_job',
                'type'    => 'text',
            ),

            array(
                'name' => 'Description',
                'id'   => $prefix . 'chef_description',
                'type'    => 'textarea',
            ),

            array(
                'name' => 'Phone',
                'id'   => $prefix . 'chef_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Phone',
                'id'   => $prefix . 'chef_link_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Email',
                'id'   => $prefix . 'chef_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Email',
                'id'   => $prefix . 'chef_link_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Facebook',
                'id'   => $prefix . 'chef_facebook',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Vimeo',
                'id'   => $prefix . 'chef_vimeo',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Linkedin',
                'id'   => $prefix . 'chef_linkedin',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link X',
                'id'   => $prefix . 'chef_x',
                'type'    => 'text',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'teamcorporate_setting',

        'title'      => 'Team Corporate Setting',

        'pages'      => array('TeamCorporate'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Job',
                'id'   => $prefix . 'teamcorporate_job',
                'type'    => 'text',
            ),

            array(
                'name' => 'Description',
                'id'   => $prefix . 'teamcorporate_description',
                'type'    => 'textarea',
            ),

            array(
                'name' => 'Phone',
                'id'   => $prefix . 'teamcorporate_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Phone',
                'id'   => $prefix . 'teamcorporate_link_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Email',
                'id'   => $prefix . 'teamcorporate_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Email',
                'id'   => $prefix . 'teamcorporate_link_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Facebook',
                'id'   => $prefix . 'teamcorporate_facebook',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Vimeo',
                'id'   => $prefix . 'teamcorporate_vimeo',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Linkedin',
                'id'   => $prefix . 'teamcorporate_linkedin',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link X',
                'id'   => $prefix . 'teamcorporate_x',
                'type'    => 'text',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'lawyer_setting',

        'title'      => 'Lawyer Setting',

        'pages'      => array('Lawyer'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(

                'name' => 'Featured Image 2',

                'desc' => 'Import the image to display in the lawyer team section',

                'id'   => $prefix . 'lawyer_image_2',

                'type'    => 'single_image',

            ),

            array(
                'name' => 'Job',
                'id'   => $prefix . 'lawyer_job',
                'type'    => 'text',
            ),

            array(
                'name' => 'Description',
                'id'   => $prefix . 'lawyer_description',
                'type'    => 'textarea',
            ),

            array(
                'name' => 'Phone',
                'id'   => $prefix . 'lawyer_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Phone',
                'id'   => $prefix . 'lawyer_link_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Email',
                'id'   => $prefix . 'lawyer_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Email',
                'id'   => $prefix . 'lawyer_link_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Facebook',
                'id'   => $prefix . 'lawyer_facebook',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Vimeo',
                'id'   => $prefix . 'lawyer_vimeo',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Linkedin',
                'id'   => $prefix . 'lawyer_linkedin',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link X',
                'id'   => $prefix . 'lawyer_x',
                'type'    => 'text',
            ),

            array(
                'name' => 'Rate',
                'id'   => $prefix . 'lawyer_rate',
                'type'    => 'text',
            ),

            array(
                'name' => 'Button Text',
                'id'   => $prefix . 'lawyer_button',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Button',
                'id'   => $prefix . 'lawyer_link_button',
                'type'    => 'text',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'volunteercharity_setting',

        'title'      => 'Volunteer Charity Setting',

        'pages'      => array('VolunteerCharity'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Job',
                'id'   => $prefix . 'volunteer_job',
                'type'    => 'text',
            ),

            array(
                'name' => 'Description',
                'id'   => $prefix . 'volunteer_description',
                'type'    => 'textarea',
            ),

            array(
                'name' => 'Phone',
                'id'   => $prefix . 'volunteer_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Phone',
                'id'   => $prefix . 'volunteer_link_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Email',
                'id'   => $prefix . 'volunteer_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Email',
                'id'   => $prefix . 'volunteer_link_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Facebook',
                'id'   => $prefix . 'volunteer_facebook',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Vimeo',
                'id'   => $prefix . 'volunteer_vimeo',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Linkedin',
                'id'   => $prefix . 'volunteer_linkedin',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link X',
                'id'   => $prefix . 'volunteer_x',
                'type'    => 'text',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'teamitsolution_setting',

        'title'      => 'Team IT Solution Setting',

        'pages'      => array('TeamITSolution'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Job',
                'id'   => $prefix . 'teamit_job',
                'type'    => 'text',
            ),

            array(
                'name' => 'Description',
                'id'   => $prefix . 'teamit_description',
                'type'    => 'textarea',
            ),

            array(
                'name' => 'Phone',
                'id'   => $prefix . 'teamit_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Phone',
                'id'   => $prefix . 'teamit_link_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Email',
                'id'   => $prefix . 'teamit_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Email',
                'id'   => $prefix . 'teamit_link_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Facebook',
                'id'   => $prefix . 'teamit_facebook',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Vimeo',
                'id'   => $prefix . 'teamit_vimeo',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Linkedin',
                'id'   => $prefix . 'teamit_linkedin',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link X',
                'id'   => $prefix . 'teamit_x',
                'type'    => 'text',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'teamdigital_setting',

        'title'      => 'Team Digital Setting',

        'pages'      => array('TeamDigital'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Job',
                'id'   => $prefix . 'teamdigital_job',
                'type'    => 'text',
            ),

            array(
                'name' => 'Description',
                'id'   => $prefix . 'teamdigital_description',
                'type'    => 'textarea',
            ),

            array(
                'name' => 'Phone',
                'id'   => $prefix . 'teamdigital_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Phone',
                'id'   => $prefix . 'teamdigital_link_phone',
                'type'    => 'text',
            ),

            array(
                'name' => 'Email',
                'id'   => $prefix . 'teamdigital_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Email',
                'id'   => $prefix . 'teamdigital_link_email',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Facebook',
                'id'   => $prefix . 'teamdigital_facebook',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Vimeo',
                'id'   => $prefix . 'teamdigital_vimeo',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link Linkedin',
                'id'   => $prefix . 'teamdigital_linkedin',
                'type'    => 'text',
            ),

            array(
                'name' => 'Link X',
                'id'   => $prefix . 'teamdigital_x',
                'type'    => 'text',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'practiselawyer_setting',

        'title'      => 'Practise Lawyer Setting',

        'pages'      => array('PractiseLawyer'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(

                'name' => 'Featured Image 2',

                'desc' => 'Import the image to display service section in lawyer home page',

                'id'   => $prefix . 'practise_lawyer_featured_image_2',

                'type'    => 'single_image',

            ),

            array(

                'name' => 'Icon Image',

                'desc' => 'Import the icon image to display service section in lawyer service page',

                'id'   => $prefix . 'practise_icon_image',

                'type'    => 'single_image',

            ),

            array(
                'name' => 'Excerpt',

                'desc' => 'Enter the excerpt to display service section in lawyer home page',

                'id'   => $prefix . 'practise_lawyer_excerpt',

                'type'    => 'textarea',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'causescharity_setting',

        'title'      => 'Causes Charity Setting',

        'pages'      => array('CausesCharity'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Raised',

                'desc' => 'Enter the raised',

                'id'   => $prefix . 'causes_charity_raised',

                'type'    => 'text',
            ),

            array(
                'name' => 'Goal',

                'desc' => 'Enter the goal',

                'id'   => $prefix . 'causes_charity_goal',

                'type'    => 'text',
            ),

            array(
                'name' => 'Excerpt',

                'desc' => 'Enter the excerpt to display in causes section',

                'id'   => $prefix . 'causes_charity_excerpt',

                'type'    => 'textarea',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'serviceitsolution_setting',

        'title'      => 'Services IT Solution Setting',

        'pages'      => array('ServiceITSolution'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Icon Image',

                'desc' => 'Import the icon image to display in the service section',

                'id'   => $prefix . 'service_it_icon_image',

                'type'    => 'single_image',
            ),

            array(
                'name' => 'Excerpt',

                'desc' => 'Enter the excerpt to display in services section',

                'id'   => $prefix . 'service_it_excerpt',

                'type'    => 'textarea',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'portfoliodigital_setting',

        'title'      => 'Portfolio Digital Setting',

        'pages'      => array('PortfolioDigital'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Description',

                'desc' => 'Enter the description here.',

                'id'   => $prefix . 'portfoliodigital_description',

                'type'    => 'textarea',
            ),

            array(
                'name' => 'Label 3',

                'id'   => $prefix . 'portfoliodigital_label',

                'type'    => 'text',
            ),

            array(
                'name' => 'Info 3',

                'id'   => $prefix . 'portfoliodigital_info',

                'type'    => 'text',
            ),

            array(
                'name' => 'Link Share Facebook',

                'id'   => $prefix . 'portfoliodigital_facebook',

                'type'    => 'text',
            ),

            array(
                'name' => 'Link Share Linkedin',

                'id'   => $prefix . 'portfoliodigital_linkedin',

                'type'    => 'text',
            ),

            array(
                'name' => 'Link Share X',

                'id'   => $prefix . 'portfoliodigital_x',

                'type'    => 'text',
            ),

            array(
                'name' => 'Excerpt',

                'desc' => 'Enter the excerpt to display in portfolio section',

                'id'   => $prefix . 'portfoliodigital_excerpt',

                'type'    => 'textarea',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'portfolioit_setting',

        'title'      => 'Portfolio IT Solution Setting',

        'pages'      => array('PortfolioITSolution'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Label 1',

                'desc' => 'Enter the label text',

                'id'   => $prefix . 'portfolioit_label_1',

                'type'    => 'text',
            ),
            array(
                'name' => 'Info 1',

                'desc' => 'Enter the info text',

                'id'   => $prefix . 'portfolioit_info_1',

                'type'    => 'text',
            ),
            array(
                'name' => 'Label 2',

                'desc' => 'Enter the label text',

                'id'   => $prefix . 'portfolioit_label_2',

                'type'    => 'text',
            ),
            array(
                'name' => 'Info 2',

                'desc' => 'Enter the info text',

                'id'   => $prefix . 'portfolioit_info_2',

                'type'    => 'text',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'portfolioshowcase_setting',

        'title'      => 'Portfolio Showcase Setting',

        'pages'      => array('PortfolioShowcase'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Description',

                'desc' => 'Enter the description here.',

                'id'   => $prefix . 'portfolioshowcase_description',

                'type'    => 'textarea',
            ),

            array(
                'name' => 'Label 3',

                'id'   => $prefix . 'portfolioshowcase_label',

                'type'    => 'text',
            ),

            array(
                'name' => 'Info 3',

                'id'   => $prefix . 'portfolioshowcase_info',

                'type'    => 'text',
            ),

            array(
                'name' => 'Link Share Facebook',

                'id'   => $prefix . 'portfolioshowcase_facebook',

                'type'    => 'text',
            ),

            array(
                'name' => 'Link Share Linkedin',

                'id'   => $prefix . 'portfolioshowcase_linkedin',

                'type'    => 'text',
            ),

            array(
                'name' => 'Link Share X',

                'id'   => $prefix . 'portfolioshowcase_x',

                'type'    => 'text',
            ),

            array(
                'name' => 'Title 2',

                'desc' => 'Enter the title to display in portfolio page',

                'id'   => $prefix . 'portfolioshowcase_title',

                'type'    => 'text',
            ),

            array(
                'name' => 'Featured Image 2',

                'desc' => 'Import the image to display in the portfolio page',

                'id'   => $prefix . 'portfolio_showcase_image',

                'type'    => 'single_image',
            ),

            array(
                'name' => 'Excerpt',

                'desc' => 'Enter the excerpt to display in portfolio page',

                'id'   => $prefix . 'portfolioshowcase_excerpt',

                'type'    => 'textarea',
            ),
        )

    );

    $meta_boxes[] = array(

        'id'         => 'servicedigital_setting',

        'title'      => 'Service Digital Setting',

        'pages'      => array('ServiceDigital'), // Post type

        'context'    => 'normal',

        'priority'   => 'high',

        'show_names' => true, // Show field names on the left

        //'show_on'    => array( 'key' => 'id', 'value' => array( 2, ), ), // Specific post IDs to display this metabox

        'fields' => array(

            array(
                'name' => 'Excerpt',

                'desc' => 'Enter the excerpt to display in service section',

                'id'   => $prefix . 'servicedigital_excerpt',

                'type'    => 'textarea',
            ),
        )

    );

    
// End Code

    return $meta_boxes;
});
}