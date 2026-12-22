<?php
/**
 * Styles, scripts and icons.
 *
 * On every page: assets/css/style.css, assets/css/wp.css, assets/js/main.js and assets/js/wp.js.
 * Per page: the stylesheet and script in inc/templates.php (assets/css/pages, assets/js/pages).
 */

defined( 'ABSPATH' ) || exit;

/** Version of a theme file: its modification time, so browsers load a changed file again after an update. */
function limitless_asset_version( $file ) {
	$path = LIMITLESS_DIR . '/assets/' . $file;
	return file_exists( $path ) ? (string) filemtime( $path ) : LIMITLESS_VERSION;
}

function limitless_style( $handle, $file, $deps = array() ) {
	wp_enqueue_style( $handle, limitless_asset( $file ), $deps, limitless_asset_version( $file ) );
}

function limitless_script( $handle, $file, $deps = array() ) {
	wp_enqueue_script( $handle, limitless_asset( $file ), $deps, limitless_asset_version( $file ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}

/** The stylesheet and script of the page being shown: [ css, js ], without extension. */
function limitless_page_files() {
	$key   = limitless_current_key();
	$pages = limitless_templates();
	if ( 'project' === $key || '404' === $key ) {
		return array( $key, 'project' === $key ? 'project' : '' );
	}
	return isset( $pages[ $key ] ) ? array( $pages[ $key ]['css'], $pages[ $key ]['js'] ) : array( '', '' );
}

function limitless_assets() {
	list( $css, $js ) = limitless_page_files();

	wp_enqueue_style( 'limitless-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Outfit:wght@500;600&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters
	limitless_style( 'limitless', 'css/style.css', array( 'limitless-fonts' ) );
	if ( $css ) {
		limitless_style( 'limitless-page', "css/pages/{$css}.css", array( 'limitless' ) );
	}
	limitless_style( 'limitless-wp', 'css/wp.css', array( 'limitless' ) );

	limitless_script( 'limitless', 'js/main.js' );
	if ( $js ) {
		limitless_script( 'limitless-page', "js/pages/{$js}.js", array( 'limitless' ) );
	}
	limitless_script( 'limitless-wp', 'js/wp.js', array( 'limitless' ) );
	$data = array(
		'contactUrl' => limitless_url( 'showroom' ),
		'thanksUrl'  => limitless_url( 'bedankt' ),
	);
	wp_add_inline_script( 'limitless', 'window.limitless = ' . wp_json_encode( $data ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'limitless_assets' );

/** The designed pages have no blocks: leave out the block styles there. Text pages keep them. */
function limitless_block_styles() {
	if ( limitless_current_key() ) {
		foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles' ) as $handle ) {
			wp_dequeue_style( $handle );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'limitless_block_styles', 100 );

/** No emoji script: the texts of the site do not need it. */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
	}
);

/** Connect to the font server early, as in the HTML site. */
add_filter(
	'wp_resource_hints',
	function ( $urls, $type ) {
		if ( 'preconnect' === $type ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);

/** Favicon: the logo mark on a dark square. A site icon set in WordPress takes precedence. */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( limitless_asset( 'icons/favicon.svg' ) . '?v=2' ) );
			printf( '<link rel="icon" href="%s" type="image/png" sizes="192x192">' . "\n", esc_url( limitless_asset( 'icons/favicon-192.png' ) . '?v=2' ) );
			printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( limitless_asset( 'icons/apple-touch-icon.png' ) . '?v=2' ) );
		}
	},
	5
);
add_action(
	'do_faviconico',
	function () {
		if ( ! has_site_icon() ) {
			wp_safe_redirect( limitless_asset( 'icons/favicon-192.png' ) . '?v=2' );
			exit;
		}
	}
);
