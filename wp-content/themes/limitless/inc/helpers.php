<?php
/**
 * Helpers used by the templates: page lookup, links between pages, asset and phone URLs.
 */

defined( 'ABSPATH' ) || exit;

/** Key of the Limitless page being shown ("home", "keukens", "project", ...), or '' for anything else. */
function limitless_current_key() {
	if ( is_front_page() && is_page() ) {
		return 'home';
	}
	if ( is_singular( LIMITLESS_PROJECT_TYPE ) ) {
		return 'project';
	}
	if ( is_404() ) {
		return '404';
	}
	return is_page() ? limitless_key_for_page( get_queried_object_id() ) : '';
}

/** The Limitless key of a WordPress page: the front page, or a page with a Limitless template. Else ''. */
function limitless_key_for_page( $id ) {
	if ( ! $id ) {
		return '';
	}
	if ( (int) get_option( 'page_on_front' ) === (int) $id ) {
		return 'home';
	}
	$template = (string) get_page_template_slug( $id );
	foreach ( limitless_templates() as $key => $page ) {
		if ( $page['template'] && $template === $page['template'] ) {
			return $key;
		}
	}
	return '';
}

/**
 * The WordPress pages that use a Limitless template: key => page id. Published pages win. Looked up once per request;
 * call with true after adding pages.
 */
function limitless_page_ids( $refresh = false ) {
	static $ids = null;
	if ( null !== $ids && ! $refresh ) {
		return $ids;
	}
	$ids   = array();
	$pages = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => array( 'publish', 'private', 'draft', 'pending', 'future' ),
			'numberposts' => -1,
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'     => 'ID',
			'order'       => 'ASC',
		)
	);
	foreach ( $pages as $page ) {
		$key = limitless_key_for_page( $page->ID );
		if ( $key && ( empty( $ids[ $key ] ) || ( 'publish' === $page->post_status && 'publish' !== get_post_status( $ids[ $key ] ) ) ) ) {
			$ids[ $key ] = $page->ID;
		}
	}
	$front = (int) get_option( 'page_on_front' );
	if ( $front ) {
		$ids['home'] = $front;
	}
	return $ids;
}

/** Id of the WordPress page for a key, or 0. */
function limitless_page_id( $key ) {
	$ids = limitless_page_ids();
	return (int) ( $ids[ $key ] ?? 0 );
}

/** URL of a page by key, optionally with a #fragment. Follows the page, so a changed slug keeps working. */
function limitless_url( $key, $fragment = '' ) {
	$url = home_url( '/' );
	if ( 'home' !== $key ) {
		$id    = limitless_page_id( $key );
		$pages = limitless_templates();
		if ( $id ) {
			$url = get_permalink( $id );
		} elseif ( isset( $pages[ $key ] ) ) {
			$url = home_url( '/' . $pages[ $key ]['slug'] . '/' );
		}
	}
	return $fragment ? $url . '#' . $fragment : $url;
}

/** Name of a page by key: its title in WordPress, else the design's. */
function limitless_page_name( $key ) {
	$id    = limitless_page_id( $key );
	$pages = limitless_templates();
	return $id ? get_the_title( $id ) : ( $pages[ $key ]['title'] ?? '' );
}

/**
 * URL of a link target in a field: $page is a page or post id, or a Limitless key in the design's defaults.
 * With only an anchor it points at the page being shown.
 */
function limitless_target_url( $page, $anchor = '' ) {
	$anchor = trim( (string) $anchor, "# \t" );
	if ( is_numeric( $page ) && (int) $page ) {
		$url = (string) get_permalink( (int) $page );
		return $anchor ? $url . '#' . $anchor : $url;
	}
	return $page ? limitless_url( (string) $page, $anchor ) : '#' . $anchor;
}

/** Page id of a link target (an id, or a Limitless key in the design's defaults). */
function limitless_target_id( $page ) {
	return is_numeric( $page ) ? (int) $page : limitless_page_id( (string) $page );
}

/** URL of the page being shown, without query string (for the language switch). */
function limitless_current_url() {
	return is_singular() ? (string) get_permalink( get_queried_object_id() ) : home_url( '/' );
}

/** URL of a file in the theme's assets folder, e.g. limitless_asset( 'img/hero-bank.jpg' ). */
function limitless_asset( $path ) {
	return LIMITLESS_URI . '/assets/' . ltrim( $path, '/' );
}

/** Digits of a phone number with the country code: "+31 70 214 6889" and "070 214 6889" become 31702146889. */
function limitless_phone_digits( $number ) {
	$digits = preg_replace( '/\D/', '', (string) $number );
	if ( 0 === strpos( $digits, '00' ) ) {
		return substr( $digits, 2 );
	}
	return 0 === strpos( $digits, '0' ) ? '31' . substr( $digits, 1 ) : $digits;
}

function limitless_tel_url() {
	return 'tel:+' . limitless_phone_digits( limitless_site( 'telefoon' ) );
}

function limitless_whatsapp_url() {
	return 'https://wa.me/' . limitless_phone_digits( limitless_site( 'whatsapp' ) );
}
