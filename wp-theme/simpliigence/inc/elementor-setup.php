<?php
/**
 * Elementor integration:
 * - loads the Simpliigence widgets,
 * - pre-builds Home, About Us and Contact as Elementor pages (once, and never over existing Elementor content),
 * - keeps Elementor from adding Google Fonts or its default colours/fonts on top of the design.
 * Without Elementor the theme still shows every page with the same design and wording.
 */
defined( 'ABSPATH' ) || exit;

function simpliigence_elementor_active() {
	return did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' );
}

add_action( 'elementor/init', function () {
	require_once SIMPLIIGENCE_DIR . '/inc/elementor-widgets.php';
} );

/** True when the current page should be rendered from Elementor's content. */
function simpliigence_is_elementor_page() {
	if ( ! simpliigence_elementor_active() ) {
		return false;
	}
	$id     = get_queried_object_id();
	$plugin = \Elementor\Plugin::$instance;
	if ( $plugin->preview && $plugin->preview->is_preview_mode() ) {
		return true;
	}
	$doc = $id ? $plugin->documents->get( $id ) : null;
	return $doc && $doc->is_built_with_elementor();
}

/* Theme supplies its own fonts and colours. */
add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );

/* ---------- Pre-built pages ---------- */

function simpliigence_el_id() {
	return substr( md5( wp_generate_uuid4() ), 0, 7 );
}

function simpliigence_el_repeater( $items ) {
	return array_map( function ( $it ) {
		return array( '_id' => simpliigence_el_id() ) + $it;
	}, $items );
}

/** One full-width, padding-free container (or section/column on older Elementor) per widget. */
function simpliigence_el_wrap( $widget, $settings ) {
	$w = array(
		'id'         => simpliigence_el_id(),
		'elType'     => 'widget',
		'widgetType' => $widget,
		'settings'   => $settings,
		'elements'   => array(),
	);
	$zero = array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true );
	$containers = \Elementor\Plugin::$instance->experiments->is_feature_active( 'container' );
	if ( $containers ) {
		return array(
			'id'       => simpliigence_el_id(),
			'elType'   => 'container',
			'isInner'  => false,
			'settings' => array(
				'content_width' => 'full',
				'padding'       => $zero,
				'flex_gap'      => array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ),
				'css_classes'   => 'sg-wrap e-no-lazyload',
			),
			'elements' => array( $w ),
		);
	}
	return array(
		'id'       => simpliigence_el_id(),
		'elType'   => 'section',
		'isInner'  => false,
		'settings' => array( 'layout' => 'full_width', 'gap' => 'no', 'css_classes' => 'sg-wrap e-no-lazyload' ),
		'elements' => array( array(
			'id'       => simpliigence_el_id(),
			'elType'   => 'column',
			'isInner'  => false,
			'settings' => array( '_column_size' => 100, 'padding' => $zero ),
			'elements' => array( $w ),
		) ),
	);
}

function simpliigence_el_link( $url ) {
	return array( 'url' => $url, 'is_external' => '', 'nofollow' => '' );
}

function simpliigence_el_pages() {
	$c = simpliigence_content();
	$h = $c['hero'];
	$cta = function ( $k ) use ( $c ) {
		return array( 'title' => $c[ $k ]['title'], 'text' => $c[ $k ]['text'], 'btn_text' => $c[ $k ]['btn_text'], 'btn_link' => simpliigence_el_link( $c[ $k ]['btn_link'] ) );
	};
	$hero = function ( $k ) use ( $c ) {
		return array( 'eyebrow' => $c[ $k ]['eyebrow'], 'title' => $c[ $k ]['title'], 'title_highlight' => $c[ $k ]['title_highlight'], 'text' => $c[ $k ]['text'] );
	};
	return array(
		'home' => array(
			simpliigence_el_wrap( 'sg-hero', array(
				'eyebrow' => $h['eyebrow'], 'title' => $h['title'], 'title_highlight' => $h['title_highlight'], 'text' => $h['text'],
				'btn1_text' => $h['btn1_text'], 'btn1_link' => simpliigence_el_link( $h['btn1_link'] ),
				'btn2_text' => $h['btn2_text'], 'btn2_link' => simpliigence_el_link( $h['btn2_link'] ),
				'highlights' => simpliigence_el_repeater( $h['highlights'] ), 'show_visual' => 'yes',
			) ),
			simpliigence_el_wrap( 'sg-statement', $c['statement'] ),
			simpliigence_el_wrap( 'sg-cards', array( 'title' => $c['cards']['title'], 'anchor' => $c['cards']['anchor'], 'items' => simpliigence_el_repeater( $c['cards']['items'] ) ) ),
			simpliigence_el_wrap( 'sg-steps', array( 'title' => $c['steps']['title'], 'items' => simpliigence_el_repeater( $c['steps']['items'] ) ) ),
			simpliigence_el_wrap( 'sg-band', array( 'title' => $c['band']['title'], 'text' => $c['band']['text'], 'icon1' => 'layers', 'icon2' => 'swap', 'icon3' => 'headset' ) ),
			simpliigence_el_wrap( 'sg-cta', $cta( 'cta_home' ) ),
		),
		'about-us' => array(
			simpliigence_el_wrap( 'sg-page-hero', $hero( 'about_hero' ) ),
			simpliigence_el_wrap( 'sg-split', $c['split'] ),
			simpliigence_el_wrap( 'sg-principles', array( 'title' => $c['principles']['title'], 'items' => simpliigence_el_repeater( $c['principles']['items'] ) ) ),
			simpliigence_el_wrap( 'sg-facts', array( 'title' => $c['facts']['title'], 'items' => simpliigence_el_repeater( $c['facts']['items'] ) ) ),
			simpliigence_el_wrap( 'sg-cta', $cta( 'cta_about' ) ),
		),
		'contact' => array(
			simpliigence_el_wrap( 'sg-page-hero', $hero( 'contact_hero' ) ),
			simpliigence_el_wrap( 'sg-contact', $c['contact'] ),
		),
	);
}

/**
 * Builds the three pages in Elementor. Runs once, the first time wp-admin loads with Elementor active.
 * A page that already has Elementor content is left untouched.
 */
function simpliigence_elementor_build_pages( $force = false ) {
	if ( ! simpliigence_elementor_active() ) {
		return 0;
	}
	if ( ! $force && get_option( 'simpliigence_elementor_built' ) ) {
		return 0;
	}
	$built = 0;
	foreach ( simpliigence_el_pages() as $slug => $data ) {
		$id = 'home' === $slug ? (int) get_option( 'page_on_front' ) : 0;
		if ( ! $id ) {
			$page = get_page_by_path( $slug, OBJECT, 'page' );
			$id   = $page ? (int) $page->ID : 0;
		}
		if ( ! $id ) {
			$id = simpliigence_ensure_page( $slug, 'about-us' === $slug ? 'About Us' : ucfirst( $slug ) );
		}
		if ( ! $id || get_post_meta( $id, '_elementor_data', true ) ) {
			continue;
		}
		update_post_meta( $id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '' );
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		update_post_meta( $id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
		// Keep the theme's header/footer: use the default (theme) page template, not Elementor Canvas.
		delete_post_meta( $id, '_wp_page_template' );
		if ( 'about-us' === $slug ) {
			update_post_meta( $id, '_wp_page_template', 'page-about-us.php' );
		} elseif ( 'contact' === $slug ) {
			update_post_meta( $id, '_wp_page_template', 'page-contact.php' );
		}
		$built++;
	}
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'elementor_cpt_support', array_values( array_unique( array_merge( (array) get_option( 'elementor_cpt_support', array( 'page', 'post' ) ), array( 'page' ) ) ) ) );
	update_option( 'simpliigence_elementor_built', SIMPLIIGENCE_VERSION );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return $built;
}

add_action( 'admin_init', function () {
	if ( current_user_can( 'edit_pages' ) ) {
		simpliigence_elementor_build_pages();
	}
}, 20 );

/* After a theme update, clear Elementor's cached CSS and widget output so the new version shows at once. */
add_action( 'init', function () {
	if ( ! simpliigence_elementor_active() || get_option( 'simpliigence_el_cache_version' ) === SIMPLIIGENCE_VERSION ) {
		return;
	}
	if ( isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'simpliigence_el_cache_version', SIMPLIIGENCE_VERSION );
}, 20 );

/* ---------- Admin notices ---------- */
add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	if ( ! simpliigence_elementor_active() ) {
		$url = admin_url( 'plugin-install.php?s=elementor&tab=search&type=term' );
		echo '<div class="notice notice-info"><p><strong>Simpliigence theme:</strong> install and activate the free <a href="' . esc_url( $url ) . '">Elementor</a> plugin to edit the Home, About Us and Contact pages visually. The pages are set up for you automatically once it is active.</p></div>';
	}
} );
