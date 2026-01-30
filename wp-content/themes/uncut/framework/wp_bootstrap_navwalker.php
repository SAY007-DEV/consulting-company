<?php

/**
 * Class Name: wp_bootstrap_navwalker
 * GitHub URI: https://github.com/twittem/wp-bootstrap-navwalker
 * Description: A custom WordPress nav walker class to implement the Bootstrap 3 navigation style in a custom theme using the WordPress built in menu manager.
 * Version: 2.0.4
 * Author: Edward McIntyre - @twittem
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 */

class Uncut_Wp_Bootstrap_Navwalker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );

		if ( isset($args->has_mega_menu) && $args->has_mega_menu === true && $depth === 0 ) {
			$output .= "\n$indent<div class=\"tp-submenu submenu tp-main-mega-menu\">\n";
			$output .= "<div class=\"tp-menu-fullwidth\">\n";
			$output .= "<div class=\"tp-homemenu-wrapper\">\n";
			$output .= "<div class=\"row gx-24 row-cols-xl-5 row-cols-md-2 row-cols-2\">\n";
		} else {
			$output .= "\n$indent<ul role=\"menu\" class=\"tp-submenu submenu\">\n";
		}
	}

	public function end_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );

		if ( isset($args->has_mega_menu) && $args->has_mega_menu === true && $depth === 0 ) {
			$output .= "</div></div></div></div>\n";
		} else {
			$output .= "$indent</ul>\n";
		}
	}

	public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$is_mega = in_array('mega-menu', $classes);
		$has_children = in_array('menu-item-has-children', $classes);
		$is_active = in_array('current-menu-item', $classes) || in_array('current-menu-parent', $classes) || in_array('current_page_parent', $classes);

		// Class cho <li>
		$class_names = '';
		if ( $is_mega ) $class_names .= ' mega-menu';
		if ( $has_children ) $class_names .= ' has-dropdown';

		$class_names = trim( $class_names );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id_attr = 'menu-item-' . $item->ID;
		$id_attr = ' id="' . esc_attr( $id_attr ) . '"';

		$output .= $indent . '<li' . $id_attr . $class_names . '>';

		$atts = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';

		// Gán class cho <a>
		$link_class = '';
		if ( $is_active ) {
			$link_class .= 'active';
		}
		$atts['class'] = trim( $link_class );

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$output .= '<a' . $attributes . '><span>' . esc_html( $title ) . '</span></a>';

		// Mega menu HTML
		if ( $is_mega && $depth === 0 ) {
			$args->mega_menu = true;
			ob_start();
			if ( is_active_sidebar('mega_menu_widgets') ) {
				dynamic_sidebar('mega_menu_widgets');
			}
			$output .= '<div class="tp-submenu submenu tp-main-mega-menu">';
			$output .= '<div class="tp-menu-fullwidth">';
			$output .= '<div class="tp-homemenu-wrapper">';
			$output .= '<div class="row gx-24 row-cols-xl-5 row-cols-md-2 row-cols-2">';
			$output .= ob_get_clean();
			$output .= '</div></div></div></div>';
		}

		$args->has_mega_menu = ( $is_mega && $depth === 0 );
	}

	public function end_el( &$output, $item, $depth = 0, $args = array() ) {
		$output .= "</li>\n";
	}

	public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {
		if ( ! $element ) return;

		$id_field = $this->db_fields['id'];
		if ( is_object( $args[0] ) ) {
			$args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
		}

		parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
	}

	public static function fallback( $args ) {
		if ( current_user_can( 'manage_options' ) ) {
			$fb_output = '';

			if ( $args['container'] ) {
				$fb_output .= '<' . $args['container'];
				if ( $args['container_id'] ) $fb_output .= ' id="' . esc_attr($args['container_id']) . '"';
				if ( $args['container_class'] ) $fb_output .= ' class="' . esc_attr($args['container_class']) . '"';
				$fb_output .= '>';
			}

			$fb_output .= '<ul';
			if ( $args['menu_id'] ) $fb_output .= ' id="' . esc_attr($args['menu_id']) . '"';
			if ( $args['menu_class'] ) $fb_output .= ' class="' . esc_attr($args['menu_class']) . '"';
			$fb_output .= '>';
			$fb_output .= '<li><a href="' . admin_url( 'nav-menus.php' ) . '">Add a menu</a></li>';
			$fb_output .= '</ul>';

			if ( $args['container'] ) $fb_output .= '</' . $args['container'] . '>';

			echo wp_kses_post($fb_output);
		}
	}
}


class Uncut4_Wp_Bootstrap_Navwalker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );

		if ( isset($args->has_mega_menu) && $args->has_mega_menu === true && $depth === 0 ) {
			$output .= "\n$indent<div class=\"tp-submenu submenu tp-main-mega-menu\">\n";
			$output .= "<div class=\"tp-menu-fullwidth\">\n";
			$output .= "<div class=\"tp-homemenu-wrapper\">\n";
			$output .= "<div class=\"row gx-24 row-cols-2\">\n";
		} else {
			$output .= "\n$indent<ul role=\"menu\" class=\"tp-submenu submenu\">\n";
		}
	}

	public function end_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );

		if ( isset($args->has_mega_menu) && $args->has_mega_menu === true && $depth === 0 ) {
			$output .= "</div></div></div></div>\n";
		} else {
			$output .= "$indent</ul>\n";
		}
	}

	public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$is_mega = in_array('mega-menu', $classes);
		$has_children = in_array('menu-item-has-children', $classes);
		$is_active = in_array('current-menu-item', $classes) || in_array('current-menu-parent', $classes) || in_array('current_page_parent', $classes);

		$class_names = '';
		if ( $is_mega ) $class_names .= ' mega-menu';
		if ( $has_children ) $class_names .= ' has-dropdown';
		if ( $is_active ) $class_names .= '';

		$class_names = trim( $class_names );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id_attr = 'menu-item-' . $item->ID;
		$id_attr = ' id="' . esc_attr( $id_attr ) . '"';

		$output .= $indent . '<li' . $id_attr . $class_names . '>';

		$atts = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';
		$atts['class']  = '';

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$output .= '<a' . $attributes . '><span>' . esc_html( $title ) . '</span></a>';

		// Nếu là mega-menu và cấp 0: chèn mega menu từ sidebar widget
		if ( $is_mega && $depth === 0 ) {
			$args->mega_menu = true;
			ob_start();
			if ( is_active_sidebar('mega_menu_widgets') ) {
				dynamic_sidebar('mega_menu_widgets');
			}
			$output .= '<div class="tp-submenu submenu tp-main-mega-menu">';
			$output .= '<div class="tp-menu-fullwidth">';
			$output .= '<div class="tp-homemenu-wrapper">';
			$output .= '<div class="row gx-24 row-cols-2">';
			$output .= ob_get_clean();
			$output .= '</div></div></div></div>';
		}
		if ( $is_mega && $depth === 0 ) {
		    $args->has_mega_menu = true; // Đánh dấu là mega menu
		} else {
		    $args->has_mega_menu = false;
		}
	}

	public function end_el( &$output, $item, $depth = 0, $args = array() ) {
		$output .= "</li>\n";
	}

	public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {
		if ( ! $element ) return;

		$id_field = $this->db_fields['id'];
		if ( is_object( $args[0] ) ) {
			$args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
		}

		parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
	}

	public static function fallback( $args ) {
		if ( current_user_can( 'manage_options' ) ) {
			$fb_output = '';

			if ( $args['container'] ) {
				$fb_output .= '<' . $args['container'];
				if ( $args['container_id'] ) $fb_output .= ' id="' . esc_attr($args['container_id']) . '"';
				if ( $args['container_class'] ) $fb_output .= ' class="' . esc_attr($args['container_class']) . '"';
				$fb_output .= '>';
			}

			$fb_output .= '<ul';
			if ( $args['menu_id'] ) $fb_output .= ' id="' . esc_attr($args['menu_id']) . '"';
			if ( $args['menu_class'] ) $fb_output .= ' class="' . esc_attr($args['menu_class']) . '"';
			$fb_output .= '>';
			$fb_output .= '<li><a href="' . admin_url( 'nav-menus.php' ) . '">Add a menu</a></li>';
			$fb_output .= '</ul>';

			if ( $args['container'] ) $fb_output .= '</' . $args['container'] . '>';

			echo wp_kses_post($fb_output);
		}
	}
}


class Uncut2_Wp_Bootstrap_Navwalker extends Walker_Nav_Menu {

	/**
	 * @see Walker::start_lvl()
	 * @since 3.0.0
	 *
	 * @param string $output Passed by reference. Used to append additional content.
	 * @param int $depth Depth of page. Used for padding.
	 */
	public function start_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );
		$output .= "\n$indent<ul role=\"menu\" class=\"\">\n";
	}

	/**
	 * @see Walker::start_el()
	 * @since 3.0.0
	 *
	 * @param string $output Passed by reference. Used to append additional content.
	 * @param object $item Menu item data object.
	 * @param int $depth Depth of menu item. Used for padding.
	 * @param int $current_page Menu item ID.
	 * @param object $args
	 */
	public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
    $indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

    $custom_classes = array_diff($item->classes, [
        'menu-item', 'menu-item-type-custom', 'menu-item-object-custom',
        'menu-item-has-children', 'current-menu-item',
        'current-menu-parent', 'current_page_parent'
    ]);

    $slug = !empty($custom_classes) ? sanitize_title($custom_classes[0]) : sanitize_title($item->title);

    $classes = ['tmenu'];

    if (in_array('menu-item-has-children', $item->classes)) {
        $classes[] = 'position-relative';
    }

    if (in_array('current-menu-item', $item->classes) || in_array('current-menu-parent', $item->classes) || in_array('current_page_parent', $item->classes)) {
        $classes[] = 'active';
    }

    $class_names = join(' ', array_filter($classes));
    $output .= $indent . '<li class="' . esc_attr($class_names) . '">';

    $link_class = implode(' ', array_map('esc_attr', $custom_classes));

    $atts = array();
    $atts['href']   = $item->url ?? '#';
    $atts['class']  = $link_class;
    $atts['title']  = !empty($item->title) ? $item->title : '';
    $atts['target'] = !empty($item->target) ? $item->target : '';
    $atts['rel']    = !empty($item->xfn) ? $item->xfn : '';

    $attributes = '';
    foreach ($atts as $attr => $value) {
        if (!empty($value)) {
            $value = ($attr === 'href') ? esc_attr($value) : esc_attr($value);
            $attributes .= ' ' . $attr . '="' . $value . '"';
        }
    }

    // === Lấy ảnh từ custom field ACF ===
    $icon_url = !empty($item->description) ? esc_url($item->description) : '';
    $icon_html = $icon_url ? '<span class="mr-15"><img src="' . esc_url($icon_url) . '" alt="icon"></span>' : '';
	$title = apply_filters('the_title', $item->title, $item->ID);
	$title_html = '<span class="ls-m-2 fs-17 tp-ff-inter">' . esc_html($title) . '</span>';
	$output .= '<a' . $attributes . '>' . $icon_html . $title_html . '</a>';
}

	/**
	 * Traverse elements to create list from elements.
	 *
	 * Display one element if the element doesn't have any children otherwise,
	 * display the element and its children. Will only traverse up to the max
	 * depth and no ignore elements under that depth.
	 *
	 * This method shouldn't be called directly, use the walk() method instead.
	 *
	 * @see Walker::start_el()
	 * @since 2.5.0
	 *
	 * @param object $element Data object
	 * @param array $children_elements List of elements to continue traversing.
	 * @param int $max_depth Max depth to traverse.
	 * @param int $depth Depth of current element.
	 * @param array $args
	 * @param string $output Passed by reference. Used to append additional content.
	 * @return null Null on failure with no changes to parameters.
	 */
	public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {
        if ( ! $element )
            return;

        $id_field = $this->db_fields['id'];

        // Display this element.
        if ( is_object( $args[0] ) )
           $args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );

        parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
    }

	/**
	 * Menu Fallback
	 * =============
	 * If this function is assigned to the wp_nav_menu's fallback_cb variable
	 * and a manu has not been assigned to the theme location in the WordPress
	 * menu manager the function with display nothing to a non-logged in user,
	 * and will add a link to the WordPress menu manager if logged in as an admin.
	 *
	 * @param array $args passed from the wp_nav_menu function.
	 *
	 */
	public static function fallback( $args ) {
		if ( current_user_can( 'manage_options' ) ) {

			extract( $args );

			$fb_output = null;

			if ( $container ) {
				$fb_output = '<' . $container;

				if ( $container_id )
					$fb_output .= ' id="' . $container_id . '"';

				if ( $container_class )
					$fb_output .= ' class="' . $container_class . '"';

				$fb_output .= '>';
			}

			$fb_output .= '<ul';

			if ( $menu_id )
				$fb_output .= ' id="' . $menu_id . '"';

			if ( $menu_class )
				$fb_output .= ' class="' . $menu_class . '"';

			$fb_output .= '>';
			$fb_output .= '<li><a href="' . admin_url( 'nav-menus.php' ) . '">Add a menu</a></li>';
			$fb_output .= '</ul>';

			if ( $container )
				$fb_output .= '</' . $container . '>';

			echo wp_specialchars_decode(esc_attr($fb_output));
		}
	}
}

class uncut3_Wp_Bootstrap_Navwalker extends Walker_Nav_Menu {

	/**
	 * @see Walker::start_lvl()
	 * @since 3.0.0
	 *
	 * @param string $output Passed by reference. Used to append additional content.
	 * @param int $depth Depth of page. Used for padding.
	 */
	public function start_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat( "\t", $depth );
		$output .= "\n$indent<ul role=\"menu\" class=\"\">\n";
	}

	/**
	 * @see Walker::start_el()
	 * @since 3.0.0
	 *
	 * @param string $output Passed by reference. Used to append additional content.
	 * @param object $item Menu item data object.
	 * @param int $depth Depth of menu item. Used for padding.
	 * @param int $current_page Menu item ID.
	 * @param object $args
	 */
	public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		/**
		 * Dividers, Headers or Disabled
		 * =============================
		 * Determine whether the item is a Divider, Header, Disabled or regular
		 * menu item. To prevent errors we use the strcasecmp() function to so a
		 * comparison that is not case sensitive. The strcasecmp() function returns
		 * a 0 if the strings are equal.
		 */
		if ( strcasecmp( $item->attr_title, 'divider' ) == 0 && $depth === 1 ) {
			$output .= $indent . '<li role="presentation" class="divider">';
		} else if ( strcasecmp( $item->title, 'divider') == 0 && $depth === 1 ) {
			$output .= $indent . '<li role="presentation" class="divider">';
		} else if ( strcasecmp( $item->attr_title, 'dropdown-header') == 0 && $depth === 1 ) {
			$output .= $indent . '<li role="presentation" class="dropdown-header">' . esc_attr( $item->title );
		} else if ( strcasecmp($item->attr_title, 'disabled' ) == 0 ) {
			$output .= $indent . '<li role="presentation" class="disabled"><a href="#">' . esc_attr( $item->title ) . '</a>';
		} else {

			$class_names = $value = '';

			$classes = empty( $item->classes ) ? array() : (array) $item->classes;
			$classes[] = 'd-inline-block pl-45 mb-15 menu-item-' . $item->ID;

			$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args ) );

			if ( $args->has_children )
				$class_names .= ' init-menu dropdown'; 

			if ( in_array( 'current-menu-item', $classes ) )
				$class_names .= ' active';
			if ( in_array( 'current_page_parent', $classes ) )
				$class_names .= ' active';
			if ( in_array( 'current-menu-parent', $classes ) )
				$class_names .= ' active';

			$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

			$id = apply_filters( 'nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args );
			$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

			$output .= $indent . '<li' . $id . $value . $class_names .'>';

			$atts = array();
			$atts['title']  = ! empty( $item->title )	? $item->title	: '';
			$atts['class']  = 'text-color d-inline-block text-uppercase';
			$atts['target'] = ! empty( $item->target )	? $item->target	: '';
			$atts['rel']    = ! empty( $item->xfn )		? $item->xfn	: '';
			$atts['href'] = ! empty( $item->url ) ? $item->url : '';
			// If item has_children add atts to a. 
			// dropdown-toggle
			if ( $args->has_children && $depth === 0 ) {
				$atts['class']			= ''; 
			}

			$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args );

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( ! empty( $value ) ) {
					$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}

			$item_output = $args->before;

			/*
			 * Glyphicons
			 * ===========
			 * Since the the menu item is NOT a Divider or Header we check the see
			 * if there is a value in the attr_title property. If the attr_title
			 * property is NOT null we apply it as the class name for the glyphicon.
			 */
			if ( ! empty( $item->attr_title ) )
				$item_output .= '<a class="'.esc_attr( $item->attr_title ).'" '. $attributes .'>';
			else
				$item_output .= '<a  '. $attributes .'>';


			$item_output .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
			$item_output .= ( $args->has_children && 0 === $depth ) ? ' </a>' : '</a>';
			$item_output .= $args->after;

			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
		}
	}

	/**
	 * Traverse elements to create list from elements.
	 *
	 * Display one element if the element doesn't have any children otherwise,
	 * display the element and its children. Will only traverse up to the max
	 * depth and no ignore elements under that depth.
	 *
	 * This method shouldn't be called directly, use the walk() method instead.
	 *
	 * @see Walker::start_el()
	 * @since 2.5.0
	 *
	 * @param object $element Data object
	 * @param array $children_elements List of elements to continue traversing.
	 * @param int $max_depth Max depth to traverse.
	 * @param int $depth Depth of current element.
	 * @param array $args
	 * @param string $output Passed by reference. Used to append additional content.
	 * @return null Null on failure with no changes to parameters.
	 */
	public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {
        if ( ! $element )
            return;

        $id_field = $this->db_fields['id'];

        // Display this element.
        if ( is_object( $args[0] ) )
           $args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );

        parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
    }

	/**
	 * Menu Fallback
	 * =============
	 * If this function is assigned to the wp_nav_menu's fallback_cb variable
	 * and a manu has not been assigned to the theme location in the WordPress
	 * menu manager the function with display nothing to a non-logged in user,
	 * and will add a link to the WordPress menu manager if logged in as an admin.
	 *
	 * @param array $args passed from the wp_nav_menu function.
	 *
	 */
	public static function fallback( $args ) {
		if ( current_user_can( 'manage_options' ) ) {

			extract( $args );

			$fb_output = null;

			if ( $container ) {
				$fb_output = '<' . $container;

				if ( $container_id )
					$fb_output .= ' id="' . $container_id . '"';

				if ( $container_class )
					$fb_output .= ' class="' . $container_class . '"';

				$fb_output .= '>';
			}

			$fb_output .= '<ul';

			if ( $menu_id )
				$fb_output .= ' id="' . $menu_id . '"';

			if ( $menu_class )
				$fb_output .= ' class="' . $menu_class . '"';

			$fb_output .= '>';
			$fb_output .= '<li><a href="' . admin_url( 'nav-menus.php' ) . '">Add a menu</a></li>';
			$fb_output .= '</ul>';

			if ( $container )
				$fb_output .= '</' . $container . '>';

			echo wp_specialchars_decode(esc_attr($fb_output));
		}
	}
}