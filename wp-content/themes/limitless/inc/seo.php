<?php
/**
 * Document title and meta description.
 *
 * The designed titles and descriptions are in inc/templates.php. With Yoast SEO active, Yoast prints the tags and its
 * own fields are the place to edit them; the theme only supplies the designed text for a page where the Yoast field is
 * empty. Without Yoast the theme prints the title and the description itself.
 *
 * The page "Bedankt" stays out of the search engines; projects without a page of their own stay out of the sitemap.
 */

defined( 'ABSPATH' ) || exit;

const LIMITLESS_BRAND = 'Limitless Interiors';

function limitless_yoast_active() {
	return defined( 'WPSEO_VERSION' );
}

/** The designed title and description of the page being shown: [ title, description ], empty when there is none. */
function limitless_seo() {
	$key   = limitless_current_key();
	$pages = limitless_templates();
	if ( '404' === $key ) {
		return array( 'Pagina niet gevonden · ' . LIMITLESS_BRAND, '' );
	}
	if ( 'project' === $key ) {
		$id = get_queried_object_id();
		return array(
			rtrim( limitless_plain( limitless_project( $id )['h1'] ), '.' ) . ' · Project · ' . LIMITLESS_BRAND,
			limitless_plain( limitless_with_project( $id, fn() => limitless_value( 'project_hero_tekst' ) ) ),
		);
	}
	if ( isset( $pages[ $key ] ) ) {
		return array( $pages[ $key ]['seo_title'], $pages[ $key ]['seo_desc'] );
	}
	if ( is_singular() ) {
		return array( wp_strip_all_tags( get_the_title( get_queried_object_id() ) ) . ' · ' . LIMITLESS_BRAND, '' );
	}
	return array( '', '' );
}

/** A title or description typed in Yoast's fields ('title' | 'metadesc'); '' when empty. */
function limitless_seo_own( $field ) {
	return is_singular() ? trim( (string) get_post_meta( get_queried_object_id(), '_yoast_wpseo_' . $field, true ) ) : '';
}

/* ---------- Without Yoast ---------- */

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( limitless_yoast_active() || is_feed() ) {
			return $title;
		}
		$own = limitless_seo_own( 'title' );
		return $own ? $own : ( limitless_seo()[0] ? limitless_seo()[0] : $title );
	}
);
add_filter( 'document_title_separator', fn() => '·' );
add_filter(
	'document_title_parts',
	function ( $parts ) {
		unset( $parts['tagline'] );
		$parts['site'] = LIMITLESS_BRAND;
		return $parts;
	}
);
add_action(
	'wp_head',
	function () {
		if ( limitless_yoast_active() ) {
			return;
		}
		$own  = limitless_seo_own( 'metadesc' );
		$text = $own ? $own : limitless_seo()[1];
		if ( $text ) {
			printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $text ) );
		}
	},
	1
);

/* ---------- With Yoast ---------- */

foreach ( array( 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title' ) as $limitless_hook ) {
	add_filter(
		$limitless_hook,
		function ( $title ) {
			$designed = limitless_seo_own( 'title' ) ? '' : limitless_seo()[0];
			return $designed ? $designed : $title;
		}
	);
}
foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ) as $limitless_hook ) {
	add_filter( $limitless_hook, fn( $text ) => '' !== trim( (string) $text ) ? $text : limitless_seo()[1] );
}
add_filter( 'wpseo_opengraph_site_name', fn() => LIMITLESS_BRAND );
add_filter(
	'wpseo_schema_webpage',
	function ( $data ) {
		$designed = limitless_seo_own( 'title' ) ? '' : limitless_seo()[0];
		if ( $designed && isset( $data['name'] ) ) {
			$data['name'] = $designed;
		}
		return $data;
	}
);

/* ---------- Search engines ---------- */

function limitless_is_hidden_page() {
	return 'bedankt' === limitless_current_key();
}
add_filter( 'wp_robots', fn( $robots ) => limitless_is_hidden_page() ? array( 'noindex' => true, 'follow' => true ) : $robots );
add_filter( 'wpseo_robots', fn( $robots ) => limitless_is_hidden_page() ? 'noindex, follow' : $robots );

/** Pages and projects that do not belong in a sitemap. */
function limitless_hidden_ids() {
	return array_filter( array_merge( array( limitless_page_id( 'bedankt' ) ), limitless_projects_without_page() ) );
}
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', fn( $ids ) => array_merge( (array) $ids, limitless_hidden_ids() ) );
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args ) {
		$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), limitless_hidden_ids() ); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams
		return $args;
	}
);
