<?php
/**
 * SEO: page titles, meta descriptions, social tags and structured data.
 * If Yoast SEO or Rank Math is active, titles/descriptions/social tags are left to the plugin
 * and only the company details (address, hours, GSTIN) are added as structured data.
 */
defined( 'ABSPATH' ) || exit;

function simpliigence_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/** Titles and descriptions use the content document's own wording. */
function simpliigence_seo_meta() {
	if ( is_front_page() ) {
		return array(
			'Get Salesforce licensing right from the start. | Simpliigence Solutions',
			'We help businesses figure out which Salesforce licences they need, how many to buy, and how to keep them working for the business year after year.',
		);
	}
	if ( is_page( 'about-us' ) || is_page_template( 'page-about-us.php' ) ) {
		return array(
			'About Us | We make Salesforce licensing simple | Simpliigence Solutions',
			'Simpliigence Solutions is a Bengaluru-based company focused on Salesforce licensing. We help businesses choose, buy and manage their Salesforce licences with clarity and confidence.',
		);
	}
	if ( is_page( 'contact' ) || is_page_template( 'page-contact.php' ) ) {
		return array(
			"Contact | We'd love to hear from you | Simpliigence Solutions",
			"Share a few details and we'll get back to you within one business day.",
		);
	}
	if ( is_singular() ) {
		$excerpt = has_excerpt() ? get_the_excerpt() : '';
		return array( single_post_title( '', false ) . ' | Simpliigence Solutions', $excerpt );
	}
	return array( '', '' );
}

add_filter( 'pre_get_document_title', function ( $title ) {
	if ( simpliigence_seo_plugin_active() ) {
		return $title;
	}
	$meta = simpliigence_seo_meta();
	return $meta[0] ? $meta[0] : $title;
}, 20 );

add_action( 'wp_head', function () {
	$org_id = home_url( '/#organization' );
	$og     = SIMPLIIGENCE_URI . '/assets/img/og-image.png';
	$logo   = has_custom_logo() ? wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : SIMPLIIGENCE_URI . '/assets/img/logo.svg';

	if ( ! simpliigence_seo_plugin_active() ) {
		list( $title, $desc ) = simpliigence_seo_meta();
		$title = $title ? $title : wp_get_document_title();
		$url   = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : home_url( add_query_arg( array() ) ) );
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		$tags = array(
			'og:type'        => 'website',
			'og:site_name'   => 'Simpliigence Solutions',
			'og:locale'      => 'en_IN',
			'og:title'       => $title,
			'og:description' => $desc,
			'og:url'         => $url,
			'og:image'       => $og,
			'og:image:width' => '1200',
			'og:image:height'=> '630',
			'og:image:alt'   => 'Simpliigence Solutions · Salesforce licensing, simplified',
		);
		foreach ( $tags as $k => $v ) {
			if ( '' !== $v ) {
				echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
			}
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
		if ( $desc ) {
			echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		echo '<meta name="twitter:image" content="' . esc_url( $og ) . '">' . "\n";
	}

	$org = array(
		'@type'     => 'ProfessionalService',
		'@id'       => $org_id,
		'name'      => 'Simpliigence Solutions',
		'legalName' => 'Simpliigence Solutions Private Limited',
		'url'       => home_url( '/' ),
		'logo'      => $logo,
		'image'     => $og,
		'description' => 'Simpliigence Solutions is a Bengaluru-based company focused on Salesforce licensing. We help businesses choose, buy and manage their Salesforce licences with clarity and confidence.',
		'email'     => 'finance_ops@simpliigencesolutions.com',
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'No. 161, 10th Main, 8th Cross, Indiranagar',
			'addressLocality' => 'Bengaluru',
			'addressRegion'   => 'Karnataka',
			'postalCode'      => '560038',
			'addressCountry'  => 'IN',
		),
		'areaServed' => 'IN',
		'openingHoursSpecification' => array( array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
			'opens'     => '09:30',
			'closes'    => '18:30',
		) ),
		'taxID'      => '29ABVCS6351H1ZL',
		'knowsAbout' => array( 'Salesforce licence selection, planning, procurement, renewals and ongoing management' ),
	);
	$graph = array( $org );

	if ( ! simpliigence_seo_plugin_active() ) {
		$graph[] = array(
			'@type'      => 'WebSite',
			'@id'        => home_url( '/#website' ),
			'url'        => home_url( '/' ),
			'name'       => 'Simpliigence Solutions',
			'publisher'  => array( '@id' => $org_id ),
			'inLanguage' => 'en-IN',
		);
		if ( is_singular() ) {
			$type = 'WebPage';
			if ( is_page( 'about-us' ) ) {
				$type = 'AboutPage';
			} elseif ( is_page( 'contact' ) ) {
				$type = 'ContactPage';
			}
			$graph[] = array(
				'@type'      => $type,
				'@id'        => get_permalink() . '#webpage',
				'url'        => is_front_page() ? home_url( '/' ) : get_permalink(),
				'name'       => wp_get_document_title(),
				'isPartOf'   => array( '@id' => home_url( '/#website' ) ),
				'about'      => array( '@id' => $org_id ),
				'inLanguage' => 'en-IN',
			);
			if ( ! is_front_page() ) {
				$graph[] = array(
					'@type'           => 'BreadcrumbList',
					'itemListElement' => array(
						array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
						array( '@type' => 'ListItem', 'position' => 2, 'name' => get_the_title(), 'item' => get_permalink() ),
					),
				);
			}
		}
		if ( is_front_page() ) {
			$offers = array();
			foreach ( array(
				'Choosing the right licences'         => 'We start with your goals and processes, then match them to the editions, add-ons and user types that fit. You get a clear recommendation and the reasons behind it.',
				'Planning the right numbers'          => 'We look at roles, responsibilities and usage to work out how many licences you need, and where a lower-cost licence type does the job just as well.',
				'Buying and renewing with confidence' => 'From first purchase to adding seats and renewals, we handle the process and keep key dates on the calendar well ahead of time.',
				'Keeping licences in good shape'      => 'As people join, move or leave, we keep assignments up to date and share regular insights on usage, so you always know where things stand.',
			) as $name => $d ) {
				$offers[] = array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => $name, 'description' => $d ) );
			}
			$graph[] = array(
				'@type'           => 'Service',
				'name'            => 'How we help',
				'serviceType'     => 'Salesforce licensing',
				'provider'        => array( '@id' => $org_id ),
				'areaServed'      => 'IN',
				'hasOfferCatalog' => array( '@type' => 'OfferCatalog', 'name' => 'How we help', 'itemListElement' => $offers ),
			);
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 5 );

/* Keep the Privacy Policy page out of search results until its text has been added. */
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page() && (int) get_option( 'wp_page_for_privacy_policy' ) === get_queried_object_id() && '' === trim( (string) get_post_field( 'post_content', get_queried_object_id() ) ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
} );

/* Built-in XML sitemap (/wp-sitemap.xml): pages only, no author archives. */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	return array_intersect_key( $types, array( 'page' => true ) );
} );
add_filter( 'wp_sitemaps_taxonomies', '__return_empty_array' );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( 'page' === $post_type && $privacy && '' === trim( (string) get_post_field( 'post_content', $privacy ) ) ) {
		$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), array( $privacy ) );
	}
	return $args;
}, 10, 2 );
