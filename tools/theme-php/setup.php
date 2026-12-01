<?php
/** Theme supports, menus, assets, URL helpers and Customizer settings. */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array(
		'primary' => 'Main menu',
		'footer'  => 'Footer menu',
	) );
} );

/* ---------- Assets ---------- */
add_action( 'wp_enqueue_scripts', function () {
	$css = SIMPLIIGENCE_DIR . '/assets/css/styles.css';
	$js  = SIMPLIIGENCE_DIR . '/assets/js/main.js';
	wp_enqueue_style( 'simpliigence', SIMPLIIGENCE_URI . '/assets/css/styles.css', array(), (string) filemtime( $css ) );
	wp_add_inline_style( 'simpliigence', simpliigence_inline_css() );
	wp_enqueue_script( 'simpliigence', SIMPLIIGENCE_URI . '/assets/js/main.js', array(), (string) filemtime( $js ), array(
		'in_footer' => false,
		'strategy'  => 'defer',
	) );
} );

/** Small additions the static site did not need: custom logo image, honeypot, WP menu classes, notices. */
function simpliigence_inline_css() {
	return '.logo__img{height:40px;width:auto;max-width:220px}.hp{position:absolute!important;left:-9999px;width:1px;height:1px;overflow:hidden}'
		. '.form__status{display:block;margin-bottom:22px}.form__status.is-error{background:rgba(229,138,138,.1);border:1px solid rgba(229,138,138,.35);color:#F4C2C2}'
		. '.entry-content a{color:var(--sky);text-decoration:underline}.entry-content h2,.entry-content h3{margin-top:12px}.entry-content ul{list-style:disc;padding-left:1.25em}.entry-content ol{list-style:decimal;padding-left:1.25em}';
}

/* Fonts are preloaded so headings never flash in a fallback face. */
add_action( 'wp_head', function () {
	foreach ( array( 'inter-latin.woff2', 'source-sans-3-latin.woff2' ) as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( SIMPLIIGENCE_URI . '/assets/fonts/' . $f ) );
	}
	echo '<meta name="theme-color" content="#050B17">' . "\n" . '<meta name="color-scheme" content="dark">' . "\n";
	echo '<script>document.documentElement.classList.add("js")</script>' . "\n";
}, 1 );

/* Theme icon used until a Site Icon is set in Customize -> Site Identity. */
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	$u = SIMPLIIGENCE_URI . '/assets/img/';
	echo '<link rel="icon" href="' . esc_url( $u . 'favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $u . 'favicon-32.png' ) . '" sizes="32x32" type="image/png">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $u . 'apple-touch-icon.png' ) . '">' . "\n";
}, 2 );

/* ---------- URL helpers ---------- */
function simpliigence_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

function simpliigence_privacy_url() {
	$url = get_privacy_policy_url();
	return $url ? $url : simpliigence_page_url( 'privacy-policy' );
}

/* ---------- Menus ---------- */
/**
 * Renders a menu with the same markup as the design. Until a menu is assigned under
 * Appearance -> Menus, the document's links are used (Home, About Us, Contact[, Privacy Policy]).
 */
function simpliigence_menu( $location ) {
	$items = array();
	$locs  = get_nav_menu_locations();
	if ( ! empty( $locs[ $location ] ) ) {
		$menu_items = wp_get_nav_menu_items( $locs[ $location ] );
		if ( $menu_items ) {
			foreach ( $menu_items as $mi ) {
				if ( 0 === (int) $mi->menu_item_parent ) {
					$items[] = array( $mi->title, $mi->url, (int) $mi->object_id === get_queried_object_id() && 'post_type' === $mi->type );
				}
			}
		}
	}
	if ( ! $items ) {
		$items = array(
			array( 'Home', home_url( '/' ), is_front_page() ),
			array( 'About Us', simpliigence_page_url( 'about-us' ), is_page( 'about-us' ) ),
			array( 'Contact', simpliigence_page_url( 'contact' ), is_page( 'contact' ) ),
		);
		if ( 'footer' === $location ) {
			$items[] = array( 'Privacy Policy', simpliigence_privacy_url(), false );
		}
	}

	if ( 'primary' === $location ) {
		echo '<ul class="nav__links" id="nav-links">';
		foreach ( $items as $it ) {
			printf( '<li><a class="nav__link" href="%s"%s>%s</a></li>', esc_url( $it[1] ), $it[2] ? ' aria-current="page"' : '', esc_html( $it[0] ) );
		}
		echo '</ul>';
	} else {
		echo '<ul>';
		foreach ( $items as $it ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $it[1] ), esc_html( $it[0] ) );
		}
		echo '</ul>';
	}
}

/* ---------- Customizer: where contact form emails go ---------- */
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'simpliigence', array(
		'title'    => 'Simpliigence Settings',
		'priority' => 30,
	) );
	$wp_customize->add_setting( 'simpliigence_form_to', array(
		'default'           => 'finance_ops@simpliigencesolutions.com',
		'sanitize_callback' => 'sanitize_email',
	) );
	$wp_customize->add_control( 'simpliigence_form_to', array(
		'label'       => 'Contact form: send enquiries to',
		'description' => 'Email address that receives messages sent from the Contact page form.',
		'section'     => 'simpliigence',
		'type'        => 'email',
	) );
} );
