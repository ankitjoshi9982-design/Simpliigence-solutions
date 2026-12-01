<?php
/**
 * One-time setup when the theme is activated:
 * creates the Home, About Us and Contact pages (skipping any that already exist),
 * publishes the Privacy Policy page, sets the static front page, pretty permalinks and both menus.
 * Nothing is overwritten on later activations.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'simpliigence_activate' );

function simpliigence_ensure_page( $slug, $title, $template = '' ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $page ) {
		if ( 'publish' !== $page->post_status && 'trash' !== $page->post_status ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish' ) );
		}
		return (int) $page->ID;
	}
	$id = wp_insert_post( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'post_title'     => $title,
		'post_name'      => $slug,
		'post_content'   => '',
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	) );
	if ( $id && ! is_wp_error( $id ) && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return is_wp_error( $id ) ? 0 : (int) $id;
}

function simpliigence_activate() {
	if ( get_option( 'simpliigence_setup_done' ) ) {
		return;
	}

	$home    = simpliigence_ensure_page( 'home', 'Home' );
	$about   = simpliigence_ensure_page( 'about-us', 'About Us', 'page-about-us.php' );
	$contact = simpliigence_ensure_page( 'contact', 'Contact', 'page-contact.php' );

	// Privacy Policy: use WordPress's own privacy page. New installs create it as a draft filled with
	// WordPress's suggested template text, which is not the company's policy, so that text is cleared.
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	$p       = $privacy ? get_post( $privacy ) : null;
	if ( ! $p || 'trash' === $p->post_status ) {
		$privacy = simpliigence_ensure_page( 'privacy-policy', 'Privacy Policy' );
		update_option( 'wp_page_for_privacy_policy', $privacy );
	} else {
		$update = array( 'ID' => $privacy, 'post_status' => 'publish' );
		if ( false !== strpos( $p->post_content, 'Suggested text:' ) ) {
			$update['post_content'] = '';
		}
		wp_update_post( $update );
	}

	// Static front page
	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
	}

	// Pretty permalinks (/about-us/) if the site is still on the default ?p=123 style
	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();

	// Menus
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$menus     = array(
		'primary' => array( 'Main menu', array( $home => 'Home', $about => 'About Us', $contact => 'Contact' ) ),
		'footer'  => array( 'Footer menu', array( $home => 'Home', $about => 'About Us', $contact => 'Contact', $privacy => 'Privacy Policy' ) ),
	);
	foreach ( $menus as $loc => $def ) {
		if ( ! empty( $locations[ $loc ] ) ) {
			continue;
		}
		$existing = wp_get_nav_menu_object( $def[0] );
		$menu_id  = $existing ? (int) $existing->term_id : wp_create_nav_menu( $def[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		if ( ! $existing ) {
			foreach ( $def[1] as $page_id => $label ) {
				if ( ! $page_id ) {
					continue;
				}
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => $label,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page_id,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				) );
			}
		}
		$locations[ $loc ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	update_option( 'simpliigence_setup_done', SIMPLIIGENCE_VERSION );
}
