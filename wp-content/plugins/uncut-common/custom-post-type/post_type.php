<?php

function create_Category3_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

  $labels = array(
    'name' => __( 'Category Portfolio', 'uncut' ),
    'singular_name' => __( 'Category', 'uncut' ),
    'search_items' =>  __( 'Search Category','uncut' ),
    'all_items' => __( 'All Category','uncut' ),
    'parent_item' => __( 'Parent Category','uncut' ),
    'parent_item_colon' => __( 'Parent Category:','uncut' ),
    'edit_item' => __( 'Edit Category','uncut' ), 
    'update_item' => __( 'Update Category','uncut' ),
    'add_new_item' => __( 'Add New Category','uncut' ),
    'new_item_name' => __( 'New Category Name','uncut' ),
    'menu_name' => __( 'Category','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('category3',array('PortfolioShowcase'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'category3' ),
  ));

}

add_action( 'init', 'register_uncut_DoctorMedical' );
function register_uncut_DoctorMedical() {
    
$labels = array( 
    'name' => __( 'Doctor Medical', 'uncut' ),
    'singular_name' => __( 'Doctor Medical', 'uncut' ),
    'add_new' => __( 'Add New Doctor Medical', 'uncut' ),
    'add_new_item' => __( 'Add New Doctor Medical', 'uncut' ),
    'edit_item' => __( 'Edit Doctor Medical', 'uncut' ),
    'new_item' => __( 'New Doctor Medical', 'uncut' ),
    'view_item' => __( 'View Doctor Medical', 'uncut' ),
    'search_items' => __( 'Search Doctor Medical', 'uncut' ),
    'not_found' => __( 'No Doctor Medical found', 'uncut' ),
    'not_found_in_trash' => __( 'No Doctor Medical found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Doctor Medical:', 'uncut' ),
    'menu_name' => __( 'Doctor Medical', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Doctor Medical',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'DoctorMedical', 'Type2'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-groups', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'DoctorMedical', $args );
}

add_action( 'init', 'create_Type2_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type2_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type2',array('DoctorMedical'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type2' ),
  ));

}

add_action( 'init', 'register_uncut_TeamCorporate' );
function register_uncut_TeamCorporate() {
    
$labels = array( 
    'name' => __( 'Team Corporate', 'uncut' ),
    'singular_name' => __( 'Team Corporate', 'uncut' ),
    'add_new' => __( 'Add New Team Corporate', 'uncut' ),
    'add_new_item' => __( 'Add New Team Corporate', 'uncut' ),
    'edit_item' => __( 'Edit Team Corporate', 'uncut' ),
    'new_item' => __( 'New Team Corporate', 'uncut' ),
    'view_item' => __( 'View Team Corporate', 'uncut' ),
    'search_items' => __( 'Search Team Corporate', 'uncut' ),
    'not_found' => __( 'No Team Corporate found', 'uncut' ),
    'not_found_in_trash' => __( 'No Team Corporate found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Team Corporate:', 'uncut' ),
    'menu_name' => __( 'Team Corporate', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Team Corporate',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'TeamCorporate', 'Type33'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-groups', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'TeamCorporate', $args );
}

add_action( 'init', 'create_Type33_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type33_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type33',array('TeamCorporate'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type33' ),
  ));

}

add_action( 'init', 'register_uncut_ServiceCorporate' );
function register_uncut_ServiceCorporate() {
    
$labels = array( 
    'name' => __( 'Service Corporate', 'uncut' ),
    'singular_name' => __( 'Service Corporate', 'uncut' ),
    'add_new' => __( 'Add New Service Corporate', 'uncut' ),
    'add_new_item' => __( 'Add New Service Corporate', 'uncut' ),
    'edit_item' => __( 'Edit Service Corporate', 'uncut' ),
    'new_item' => __( 'New Service Corporate', 'uncut' ),
    'view_item' => __( 'View Service Corporate', 'uncut' ),
    'search_items' => __( 'Search Service Corporate', 'uncut' ),
    'not_found' => __( 'No Service Corporate found', 'uncut' ),
    'not_found_in_trash' => __( 'No Service Corporate found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Service Corporate:', 'uncut' ),
    'menu_name' => __( 'Service Corporate', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Service Corporate',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'ServiceCorporate', 'Type3'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-book', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'ServiceCorporate', $args );
}

add_action( 'init', 'create_Type3_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type3_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type3',array('ServiceCorporate'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type3' ),
  ));

}

add_action( 'init', 'register_uncut_ServiceBeauty' );
function register_uncut_ServiceBeauty() {
    
$labels = array( 
    'name' => __( 'Service Beauty', 'uncut' ),
    'singular_name' => __( 'Service Beauty', 'uncut' ),
    'add_new' => __( 'Add New Service Beauty', 'uncut' ),
    'add_new_item' => __( 'Add New Service Beauty', 'uncut' ),
    'edit_item' => __( 'Edit Service Beauty', 'uncut' ),
    'new_item' => __( 'New Service Beauty', 'uncut' ),
    'view_item' => __( 'View Service Beauty', 'uncut' ),
    'search_items' => __( 'Search Service Beauty', 'uncut' ),
    'not_found' => __( 'No Service Beauty found', 'uncut' ),
    'not_found_in_trash' => __( 'No Service Beauty found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Service Beauty:', 'uncut' ),
    'menu_name' => __( 'Service Beauty', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Service Beauty',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'ServiceBeauty', 'Type44'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-book', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'ServiceBeauty', $args );
}

add_action( 'init', 'create_Type44_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type44_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type44',array('ServiceBeauty'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type44' ),
  ));

}

add_action( 'init', 'register_uncut_SalonExpert' );
function register_uncut_SalonExpert() {
    
$labels = array( 
    'name' => __( 'Salon Expert', 'uncut' ),
    'singular_name' => __( 'Salon Expert', 'uncut' ),
    'add_new' => __( 'Add New Salon Expert', 'uncut' ),
    'add_new_item' => __( 'Add New Salon Expert', 'uncut' ),
    'edit_item' => __( 'Edit Salon Expert', 'uncut' ),
    'new_item' => __( 'New Salon Expert', 'uncut' ),
    'view_item' => __( 'View Salon Expert', 'uncut' ),
    'search_items' => __( 'Search Salon Expert', 'uncut' ),
    'not_found' => __( 'No Salon Expert found', 'uncut' ),
    'not_found_in_trash' => __( 'No Salon Expert found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Salon Expert:', 'uncut' ),
    'menu_name' => __( 'Salon Expert', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Salon Expert',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'SalonExpert', 'Type4'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-groups', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'SalonExpert', $args );
}

add_action( 'init', 'create_Type4_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type4_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type4',array('SalonExpert'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type4' ),
  ));

}

add_action( 'init', 'register_uncut_ChefPizza' );
function register_uncut_ChefPizza() {
    
$labels = array( 
    'name' => __( 'Chef Pizza', 'uncut' ),
    'singular_name' => __( 'Chef Pizza', 'uncut' ),
    'add_new' => __( 'Add New Chef Pizza', 'uncut' ),
    'add_new_item' => __( 'Add New Chef Pizza', 'uncut' ),
    'edit_item' => __( 'Edit Chef Pizza', 'uncut' ),
    'new_item' => __( 'New Chef Pizza', 'uncut' ),
    'view_item' => __( 'View Chef Pizza', 'uncut' ),
    'search_items' => __( 'Search Chef Pizza', 'uncut' ),
    'not_found' => __( 'No Chef Pizza found', 'uncut' ),
    'not_found_in_trash' => __( 'No Chef Pizza found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Chef Pizza:', 'uncut' ),
    'menu_name' => __( 'Chef Pizza', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Chef Pizza',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'ChefPizza', 'Type5'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-groups', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'ChefPizza', $args );
}

add_action( 'init', 'create_Type5_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type5_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type5',array('ChefPizza'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type5' ),
  ));

}

add_action( 'init', 'register_uncut_Lawyer' );
function register_uncut_Lawyer() {
    
$labels = array( 
    'name' => __( 'Lawyer', 'uncut' ),
    'singular_name' => __( 'Lawyer', 'uncut' ),
    'add_new' => __( 'Add New Lawyer', 'uncut' ),
    'add_new_item' => __( 'Add New Lawyer', 'uncut' ),
    'edit_item' => __( 'Edit Lawyer', 'uncut' ),
    'new_item' => __( 'New Lawyer', 'uncut' ),
    'view_item' => __( 'View Lawyer', 'uncut' ),
    'search_items' => __( 'Search Lawyer', 'uncut' ),
    'not_found' => __( 'No Lawyer found', 'uncut' ),
    'not_found_in_trash' => __( 'No Lawyer found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Lawyer:', 'uncut' ),
    'menu_name' => __( 'Lawyer', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Lawyer',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'Lawyer', 'Type6'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-groups', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'Lawyer', $args );
}

add_action( 'init', 'create_Type6_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type6_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type6',array('Lawyer'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type6' ),
  ));

}

add_action( 'init', 'register_uncut_PractiseLawyer' );
function register_uncut_PractiseLawyer() {
    
$labels = array( 
    'name' => __( 'Service Lawyer', 'uncut' ),
    'singular_name' => __( 'Service Lawyer', 'uncut' ),
    'add_new' => __( 'Add New Service Lawyer', 'uncut' ),
    'add_new_item' => __( 'Add New Service Lawyer', 'uncut' ),
    'edit_item' => __( 'Edit Service Lawyer', 'uncut' ),
    'new_item' => __( 'New Service Lawyer', 'uncut' ),
    'view_item' => __( 'View Service Lawyer', 'uncut' ),
    'search_items' => __( 'Search Service Lawyer', 'uncut' ),
    'not_found' => __( 'No Service Lawyer found', 'uncut' ),
    'not_found_in_trash' => __( 'No Service Lawyer found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Service Lawyer:', 'uncut' ),
    'menu_name' => __( 'Service Lawyer', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Service Lawyer',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'PractiseLawyer', 'Type66'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-book', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'PractiseLawyer', $args );
}

add_action( 'init', 'create_Type66_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type66_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type66',array('PractiseLawyer'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type66' ),
  ));

}

add_action( 'init', 'register_uncut_VolunteerCharity' );
function register_uncut_VolunteerCharity() {
    
$labels = array( 
    'name' => __( 'Volunteer Charity', 'uncut' ),
    'singular_name' => __( 'Volunteer Charity', 'uncut' ),
    'add_new' => __( 'Add New Volunteer Charity', 'uncut' ),
    'add_new_item' => __( 'Add New Volunteer Charity', 'uncut' ),
    'edit_item' => __( 'Edit Volunteer Charity', 'uncut' ),
    'new_item' => __( 'New Volunteer Charity', 'uncut' ),
    'view_item' => __( 'View Volunteer Charity', 'uncut' ),
    'search_items' => __( 'Search Volunteer Charity', 'uncut' ),
    'not_found' => __( 'No Volunteer Charity found', 'uncut' ),
    'not_found_in_trash' => __( 'No Volunteer Charity found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Volunteer Charity:', 'uncut' ),
    'menu_name' => __( 'Volunteer Charity', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Volunteer Charity',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'VolunteerCharity', 'Type7'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-groups', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'VolunteerCharity', $args );
}

add_action( 'init', 'create_Type7_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type7_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type7',array('VolunteerCharity'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type7' ),
  ));

}

add_action( 'init', 'register_uncut_CausesCharity' );
function register_uncut_CausesCharity() {
    
$labels = array( 
    'name' => __( 'Causes Charity', 'uncut' ),
    'singular_name' => __( 'Causes Charity', 'uncut' ),
    'add_new' => __( 'Add New Causes Charity', 'uncut' ),
    'add_new_item' => __( 'Add New Causes Charity', 'uncut' ),
    'edit_item' => __( 'Edit Causes Charity', 'uncut' ),
    'new_item' => __( 'New Causes Charity', 'uncut' ),
    'view_item' => __( 'View Causes Charity', 'uncut' ),
    'search_items' => __( 'Search Causes Charity', 'uncut' ),
    'not_found' => __( 'No Causes Charity found', 'uncut' ),
    'not_found_in_trash' => __( 'No Causes Charity found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Causes Charity:', 'uncut' ),
    'menu_name' => __( 'Causes Charity', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Causes Charity',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'CausesCharity', 'Type77', 'category7'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-book', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'CausesCharity', $args );
}

add_action( 'init', 'create_Type77_hierarchical_taxonomy', 0 );

add_action( 'init', 'create_Category7_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type77_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type77',array('CausesCharity'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type77' ),
  ));

}

function create_Category7_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

  $labels = array(
    'name' => __( 'Category Causes', 'uncut' ),
    'singular_name' => __( 'Category', 'uncut' ),
    'search_items' =>  __( 'Search Category','uncut' ),
    'all_items' => __( 'All Category','uncut' ),
    'parent_item' => __( 'Parent Category','uncut' ),
    'parent_item_colon' => __( 'Parent Category:','uncut' ),
    'edit_item' => __( 'Edit Category','uncut' ), 
    'update_item' => __( 'Update Category','uncut' ),
    'add_new_item' => __( 'Add New Category','uncut' ),
    'new_item_name' => __( 'New Category Name','uncut' ),
    'menu_name' => __( 'Category','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('category7',array('Causes'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'category7' ),
  ));

}

add_action( 'init', 'register_uncut_TeamITSolution' );
function register_uncut_TeamITSolution() {
    
$labels = array( 
    'name' => __( 'Team IT Solution', 'uncut' ),
    'singular_name' => __( 'Team IT Solution', 'uncut' ),
    'add_new' => __( 'Add New Team IT Solution', 'uncut' ),
    'add_new_item' => __( 'Add New Team IT Solution', 'uncut' ),
    'edit_item' => __( 'Edit Team IT Solution', 'uncut' ),
    'new_item' => __( 'New Team IT Solution', 'uncut' ),
    'view_item' => __( 'View Team IT Solution', 'uncut' ),
    'search_items' => __( 'Search Team IT Solution', 'uncut' ),
    'not_found' => __( 'No Team IT Solution found', 'uncut' ),
    'not_found_in_trash' => __( 'No Team IT Solution found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Team IT Solution:', 'uncut' ),
    'menu_name' => __( 'Team IT Solution', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Team IT Solution',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'TeamITSolution', 'Type8'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-groups', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'TeamITSolution', $args );
}

add_action( 'init', 'create_Type8_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type8_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type8',array('TeamITSolution'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type8' ),
  ));

}

add_action( 'init', 'register_uncut_PortfolioITSolution' );
function register_uncut_PortfolioITSolution() {
    
$labels = array( 
    'name' => __( 'Portfolio IT Solution', 'uncut' ),
    'singular_name' => __( 'Portfolio IT Solution', 'uncut' ),
    'add_new' => __( 'Add New Portfolio IT Solution', 'uncut' ),
    'add_new_item' => __( 'Add New Portfolio IT Solution', 'uncut' ),
    'edit_item' => __( 'Edit Portfolio IT Solution', 'uncut' ),
    'new_item' => __( 'New Portfolio IT Solution', 'uncut' ),
    'view_item' => __( 'View Portfolio IT Solution', 'uncut' ),
    'search_items' => __( 'Search Portfolio IT Solution', 'uncut' ),
    'not_found' => __( 'No Portfolio IT Solution found', 'uncut' ),
    'not_found_in_trash' => __( 'No Portfolio IT Solution found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Portfolio IT Solution:', 'uncut' ),
    'menu_name' => __( 'Portfolio IT Solution', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Portfolio IT Solution',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'PortfolioITSolution', 'Type88', 'category8' ),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-book', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'PortfolioITSolution', $args );
}

add_action( 'init', 'create_Type88_hierarchical_taxonomy', 0 );

add_action( 'init', 'create_Category8_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type88_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type88',array('PortfolioITSolution'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type88' ),
  ));

}

function create_Category8_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

  $labels = array(
    'name' => __( 'Category Portfolio', 'uncut' ),
    'singular_name' => __( 'Category', 'uncut' ),
    'search_items' =>  __( 'Search Category','uncut' ),
    'all_items' => __( 'All Category','uncut' ),
    'parent_item' => __( 'Parent Category','uncut' ),
    'parent_item_colon' => __( 'Parent Category:','uncut' ),
    'edit_item' => __( 'Edit Category','uncut' ), 
    'update_item' => __( 'Update Category','uncut' ),
    'add_new_item' => __( 'Add New Category','uncut' ),
    'new_item_name' => __( 'New Category Name','uncut' ),
    'menu_name' => __( 'Category','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('category8',array('PortfolioITSolution'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'category8' ),
  ));

}

add_action( 'init', 'register_uncut_ServiceITSolution' );
function register_uncut_ServiceITSolution() {
    
$labels = array( 
    'name' => __( 'Service IT Solution', 'uncut' ),
    'singular_name' => __( 'Service IT Solution', 'uncut' ),
    'add_new' => __( 'Add New Service IT Solution', 'uncut' ),
    'add_new_item' => __( 'Add New Service IT Solution', 'uncut' ),
    'edit_item' => __( 'Edit Service IT Solution', 'uncut' ),
    'new_item' => __( 'New Service IT Solution', 'uncut' ),
    'view_item' => __( 'View Service IT Solution', 'uncut' ),
    'search_items' => __( 'Search Service IT Solution', 'uncut' ),
    'not_found' => __( 'No Service IT Solution found', 'uncut' ),
    'not_found_in_trash' => __( 'No Service IT Solution found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Service IT Solution:', 'uncut' ),
    'menu_name' => __( 'Service IT Solution', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Service IT Solution',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'ServiceITSolution', 'Type888', 'category88' ),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-book', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'ServiceITSolution', $args );
}

add_action( 'init', 'create_Type888_hierarchical_taxonomy', 0 );

add_action( 'init', 'create_category88_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type888_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type888',array('ServiceITSolution'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type888' ),
  ));

}

function create_Category88_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

  $labels = array(
    'name' => __( 'Category Service', 'uncut' ),
    'singular_name' => __( 'Category', 'uncut' ),
    'search_items' =>  __( 'Search Category','uncut' ),
    'all_items' => __( 'All Category','uncut' ),
    'parent_item' => __( 'Parent Category','uncut' ),
    'parent_item_colon' => __( 'Parent Category:','uncut' ),
    'edit_item' => __( 'Edit Category','uncut' ), 
    'update_item' => __( 'Update Category','uncut' ),
    'add_new_item' => __( 'Add New Category','uncut' ),
    'new_item_name' => __( 'New Category Name','uncut' ),
    'menu_name' => __( 'Category','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('category88',array('ServiceITSolution'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'category88' ),
  ));

}

add_action( 'init', 'register_uncut_TeamDigital' );
function register_uncut_TeamDigital() {
    
$labels = array( 
    'name' => __( 'Team Digital', 'uncut' ),
    'singular_name' => __( 'Team Digital', 'uncut' ),
    'add_new' => __( 'Add New Team Digital', 'uncut' ),
    'add_new_item' => __( 'Add New Team Digital', 'uncut' ),
    'edit_item' => __( 'Edit Team Digital', 'uncut' ),
    'new_item' => __( 'New Team Digital', 'uncut' ),
    'view_item' => __( 'View Team Digital', 'uncut' ),
    'search_items' => __( 'Search Team Digital', 'uncut' ),
    'not_found' => __( 'No Team Digital found', 'uncut' ),
    'not_found_in_trash' => __( 'No Team Digital found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Team Digital:', 'uncut' ),
    'menu_name' => __( 'Team Digital', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Team Digital',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'TeamDigital', 'Type9'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-groups', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'TeamDigital', $args );
}

add_action( 'init', 'create_Type9_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type9_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type9',array('TeamDigital'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type9' ),
  ));

}

add_action( 'init', 'register_uncut_PortfolioDigital' );
function register_uncut_PortfolioDigital() {
    
$labels = array( 
    'name' => __( 'Portfolio Digital', 'uncut' ),
    'singular_name' => __( 'Portfolio Digital', 'uncut' ),
    'add_new' => __( 'Add New Portfolio Digital', 'uncut' ),
    'add_new_item' => __( 'Add New Portfolio Digital', 'uncut' ),
    'edit_item' => __( 'Edit Portfolio Digital', 'uncut' ),
    'new_item' => __( 'New Portfolio Digital', 'uncut' ),
    'view_item' => __( 'View Portfolio Digital', 'uncut' ),
    'search_items' => __( 'Search Portfolio Digital', 'uncut' ),
    'not_found' => __( 'No Portfolio Digital found', 'uncut' ),
    'not_found_in_trash' => __( 'No Portfolio Digital found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Portfolio Digital:', 'uncut' ),
    'menu_name' => __( 'Portfolio Digital', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Portfolio Digital',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'PortfolioDigital', 'Type99', 'category9'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-book', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'PortfolioDigital', $args );
}

add_action( 'init', 'create_Type99_hierarchical_taxonomy', 0 );

add_action( 'init', 'create_category9_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type99_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type99',array('PortfolioDigital'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type99' ),
  ));

}

function create_Category9_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

  $labels = array(
    'name' => __( 'Category Portfolio', 'uncut' ),
    'singular_name' => __( 'Category', 'uncut' ),
    'search_items' =>  __( 'Search Category','uncut' ),
    'all_items' => __( 'All Category','uncut' ),
    'parent_item' => __( 'Parent Category','uncut' ),
    'parent_item_colon' => __( 'Parent Category:','uncut' ),
    'edit_item' => __( 'Edit Category','uncut' ), 
    'update_item' => __( 'Update Category','uncut' ),
    'add_new_item' => __( 'Add New Category','uncut' ),
    'new_item_name' => __( 'New Category Name','uncut' ),
    'menu_name' => __( 'Category','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('category9',array('PortfolioDigital'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'category9' ),
  ));

}

add_action( 'init', 'register_uncut_ServiceDigital' );
function register_uncut_ServiceDigital() {
    
$labels = array( 
    'name' => __( 'Service Digital', 'uncut' ),
    'singular_name' => __( 'Service Digital', 'uncut' ),
    'add_new' => __( 'Add New Service Digital', 'uncut' ),
    'add_new_item' => __( 'Add New Service Digital', 'uncut' ),
    'edit_item' => __( 'Edit Service Digital', 'uncut' ),
    'new_item' => __( 'New Service Digital', 'uncut' ),
    'view_item' => __( 'View Service Digital', 'uncut' ),
    'search_items' => __( 'Search Service Digital', 'uncut' ),
    'not_found' => __( 'No Service Digital found', 'uncut' ),
    'not_found_in_trash' => __( 'No Service Digital found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Service Digital:', 'uncut' ),
    'menu_name' => __( 'Service Digital', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Service Digital',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'ServiceDigital', 'Type999'),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-book', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'ServiceDigital', $args );
}

add_action( 'init', 'create_Type999_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type999_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type999',array('ServiceDigital'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type999' ),
  ));

}

add_action( 'init', 'register_uncut_PortfolioShowcase' );
function register_uncut_PortfolioShowcase() {
    
$labels = array( 
    'name' => __( 'Portfolio Showcase', 'uncut' ),
    'singular_name' => __( 'Portfolio Showcase', 'uncut' ),
    'add_new' => __( 'Add New Portfolio Showcase', 'uncut' ),
    'add_new_item' => __( 'Add New Portfolio Showcase', 'uncut' ),
    'edit_item' => __( 'Edit Portfolio Showcase', 'uncut' ),
    'new_item' => __( 'New Portfolio Showcase', 'uncut' ),
    'view_item' => __( 'View Portfolio Showcase', 'uncut' ),
    'search_items' => __( 'Search Portfolio Showcase', 'uncut' ),
    'not_found' => __( 'No Portfolio Showcase found', 'uncut' ),
    'not_found_in_trash' => __( 'No Portfolio Showcase found in Trash', 'uncut' ),
    'parent_item_colon' => __( 'Parent Portfolio Showcase:', 'uncut' ),
    'menu_name' => __( 'Portfolio Showcase', 'uncut' ),
);

$args = array( 
    'labels' => $labels,
    'hierarchical' => true,
    'description' => 'List Portfolio',
    'supports' => array( 'title', 'editor', 'thumbnail', 'comments'),
    'taxonomies' => array( 'PortfolioShowcase', 'Type', 'category3' ),
    'public' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_position' => 5,
    'menu_icon' => 'dashicons-portfolio', 
    'show_in_nav_menus' => true,
    'publicly_queryable' => true,
    'exclude_from_search' => false,
    'has_archive' => true,
    'query_var' => true,
    'can_export' => true,
    'rewrite' => true,
    'capability_type' => 'post'
);

register_post_type( 'PortfolioShowcase', $args );
}

add_action( 'init', 'create_Type_hierarchical_taxonomy', 0 );

add_action( 'init', 'create_Category3_hierarchical_taxonomy', 0 );

//create a custom taxonomy name it Skillss for your posts

function create_Type_hierarchical_taxonomy() {

// Add new taxonomy, make it hierarchical like Skills
//first do the translations part for GUI

$labels = array(
    'name' => __( 'Type', 'uncut' ),
    'singular_name' => __( 'Type', 'uncut' ),
    'search_items' =>  __( 'Search Type','uncut' ),
    'all_items' => __( 'All Type','uncut' ),
    'parent_item' => __( 'Parent Type','uncut' ),
    'parent_item_colon' => __( 'Parent Type:','uncut' ),
    'edit_item' => __( 'Edit Type','uncut' ), 
    'update_item' => __( 'Update Type','uncut' ),
    'add_new_item' => __( 'Add New Type','uncut' ),
    'new_item_name' => __( 'New Type Name','uncut' ),
    'menu_name' => __( 'Type','uncut' ),
  );     

// Now register the taxonomy

  register_taxonomy('Type',array('PortfolioShowcase'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'show_admin_column' => true,
    'query_var' => true,
    'rewrite' => array( 'slug' => 'Type' ),
  ));

}

?>