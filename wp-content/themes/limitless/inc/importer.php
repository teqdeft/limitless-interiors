<?php
/**
 * Weergave → Limitless instellen: fills a new WordPress with the website. It
 *   - creates the pages with their templates, sets the front page and the permalinks;
 *   - puts the photos of the projects and galleries in the media library;
 *   - creates the first projects, the review cards and the two forms;
 *   - creates empty drafts for the privacy statement and the cookie policy.
 * Running it again only adds what is missing; it never changes content that is already there. It also runs once when
 * the theme is activated.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Runs the setup. Returns a list of [ part, name, status ] rows.
 *
 * One at a time: right after the theme is activated, a visitor or WordPress's own background request could start it a
 * second time, and that would make everything double. The second one waits, and then finds that nothing is missing.
 */
function limitless_run_setup( $only_first_time = false ) {
	global $wpdb;
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 600 ); // the photos get their thumbnails
	}
	$lock = substr( 'limitless_setup_' . md5( DB_NAME . $wpdb->prefix ), 0, 60 );
	if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK( %s, %d )', $lock, $only_first_time ? 0 : 300 ) ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return array( array( 'Instellen', 'Limitless', 'is al bezig, probeer het over een minuut opnieuw' ) );
	}
	wp_cache_flush(); // what the other one made
	limitless_page_ids( true );
	$report = $only_first_time && get_option( 'limitless_setup_done' ) ? array() : limitless_setup_steps();
	$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK( %s )', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	return $report;
}

function limitless_setup_steps() {
	$report = array_merge(
		limitless_setup_pages(),
		limitless_setup_photos(),
		limitless_setup_projects(),
		limitless_setup_reviews(),
		limitless_setup_legal()
	);
	limitless_seed_forms();
	$forms    = count( array_filter( (array) get_option( 'limitless_forms', array() ) ) );
	$report[] = array( 'Formulieren', 'Contact Form 7', $forms ? "$forms formulieren" : 'activeer eerst Contact Form 7 en voer dit opnieuw uit' );
	// the pretty addresses: the rules in WordPress, and .htaccess where the server lets WordPress write it
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	limitless_register_projects(); // again: in a new WordPress it was registered before the permalinks were switched on
	flush_rewrite_rules();
	update_option( 'limitless_setup_done', LIMITLESS_VERSION );
	return $report;
}

/* ---------- Pages ---------- */

function limitless_setup_pages() {
	$report = array();
	foreach ( limitless_templates() as $key => $page ) {
		$id = limitless_page_id( $key );
		if ( $id && 'trash' !== get_post_status( $id ) ) {
			$report[] = array( 'Pagina', $page['title'], 'bestond al' );
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $page['title'],
				'post_name'   => $page['slug'],
				'meta_input'  => $page['template'] ? array( '_wp_page_template' => $page['template'] ) : array(),
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			$report[] = array( 'Pagina', $page['title'], 'kon niet worden aangemaakt' );
			continue;
		}
		if ( 'home' === $key ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
		$report[] = array( 'Pagina', $page['title'], 'aangemaakt' );
	}
	limitless_page_ids( true );

	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		$report[] = array( 'Instelling', 'Permalinks', '/%postname%/' );
	}
	return $report;
}

/* ---------- Photos ---------- */

/** The design's photos in the media library: file in assets/ => attachment id. */
function limitless_photo_ids( $refresh = false ) {
	static $ids = null;
	if ( null === $ids || $refresh ) {
		global $wpdb;
		$rows = $wpdb->get_results( "SELECT m.meta_value AS file, MIN( m.post_id ) AS id FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id AND p.post_type = 'attachment' WHERE m.meta_key = '_limitless_asset' GROUP BY m.meta_value" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$ids  = array_map( 'intval', array_column( $rows, 'id', 'file' ) );
	}
	return $ids;
}

/** The photos that have to be in the media library: those in galleries and in the projects. File => alt text. */
function limitless_setup_photo_list() {
	$photos = array();
	foreach ( array_keys( limitless_templates() ) as $key ) {
		foreach ( limitless_content( $key ) as $def ) {
			if ( 'gallery' === $def['type'] ) {
				$photos += array_column( $def['default'], 'alt', 'file' );
			}
		}
	}
	foreach ( limitless_project_seeds() as $seed ) {
		$photos += $seed['photos'];
	}
	return $photos;
}

function limitless_setup_photos() {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$known  = limitless_photo_ids( true );
	$added  = 0;
	$failed = array();
	$sizes  = fn( $all ) => array_intersect_key( $all, array_flip( array( 'thumbnail', 'medium' ) ) ); // the site uses the full photo
	add_filter( 'intermediate_image_sizes_advanced', $sizes );
	add_filter( 'big_image_size_threshold', '__return_false' );
	foreach ( limitless_setup_photo_list() as $file => $alt ) {
		if ( isset( $known[ $file ] ) ) {
			continue;
		}
		$source = LIMITLESS_DIR . '/assets/' . $file;
		$upload = file_exists( $source ) ? wp_upload_bits( basename( $file ), null, file_get_contents( $source ) ) : array( 'error' => true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! empty( $upload['error'] ) ) {
			$failed[] = basename( $file );
			continue;
		}
		$type = wp_check_filetype( $upload['file'] );
		$id   = wp_insert_attachment(
			array(
				'post_mime_type' => $type['type'],
				'post_title'     => preg_replace( '/\.\w+$/', '', basename( $file ) ),
				'post_status'    => 'inherit',
				'meta_input'     => array( '_limitless_asset' => $file, '_wp_attachment_image_alt' => $alt ),
			),
			$upload['file']
		);
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		++$added;
	}
	remove_filter( 'intermediate_image_sizes_advanced', $sizes );
	remove_filter( 'big_image_size_threshold', '__return_false' );
	limitless_photo_ids( true );
	$report = array( array( 'Foto\'s', 'Mediabibliotheek', $added ? "$added toegevoegd" : 'waren er al' ) );
	if ( $failed ) {
		$report[] = array( 'Foto\'s', implode( ', ', $failed ), 'niet gelukt' );
	}
	return $report;
}

/* ---------- Saving fields ---------- */

/**
 * Saves a field in the way ACF does (the value, and the key of the field next to it), so it can be edited in ACF and
 * this works before ACF is active.
 */
function limitless_save( $post_id, $name, $value, $def, $key = '' ) {
	$key  = $key ? $key : 'field_' . $name;
	$subs = limitless_sub_fields( $def );
	if ( $subs ) {
		$rows = array_values( $value );
		foreach ( $rows as $i => $row ) {
			foreach ( $subs as $sub => $sub_def ) {
				limitless_save( $post_id, "{$name}_{$i}_{$sub}", $row[ $sub ] ?? '', $sub_def, "{$key}__{$sub}" );
			}
		}
		$value = count( $rows );
	} elseif ( 'image' === $def['type'] && is_string( $value ) ) {
		$value = limitless_photo_ids()[ $value ] ?? '';
	} elseif ( in_array( $def['type'], array( 'page' ), true ) && is_string( $value ) && '' !== $value ) {
		$value = limitless_page_id( $value );
	} elseif ( is_array( $value ) ) {
		$value = array_map( 'strval', $value ); // ACF saves ids and choices as text
	}
	update_post_meta( $post_id, $name, wp_slash( $value ) );
	update_post_meta( $post_id, '_' . $name, $key );
}

/* ---------- Projects ---------- */

/** The projects of the design (generated from the HTML site). */
function limitless_project_seeds() {
	return require LIMITLESS_DIR . '/inc/seeds/projects.php';
}

function limitless_setup_projects() {
	if ( get_option( 'limitless_projects_seeded' ) ) {
		return array( array( 'Projecten', 'Projecten', 'waren er al' ) );
	}
	$fields = limitless_content( 'project' );
	$ids    = array();
	foreach ( limitless_project_seeds() as $i => $seed ) {
		$id = wp_insert_post(
			array(
				'post_type'   => LIMITLESS_PROJECT_TYPE,
				'post_status' => 'publish',
				'post_title'  => $seed['name'],
				'post_name'   => $seed['slug'],
				'menu_order'  => ( $i + 1 ) * 10,
				'meta_input'  => $seed['seo'],
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$ids[ $seed['slug'] ] = $id;
		foreach ( $seed['fields'] as $name => $value ) {
			limitless_save( $id, $name, $value, $fields[ $name ] );
		}
	}
	// which projects the pages show, as in the design
	$show = array(
		'home'      => array( 'home_projecten' => array( 'capelle-aan-den-ijssel', 'nieuwbouwwoning-utrecht', 'den-haag' ) ),
		'projecten' => array(
			'projecten_uitgelicht' => 'capelle-aan-den-ijssel',
			'projecten_overzicht'  => array( 'capelle-aan-den-ijssel', 'nieuwbouwwoning-utrecht' ),
			'projecten_strook'     => array( 'rotterdam', 'vianen', 'projectkaart-1', 'projectkaart-2', 'projectkaart-3' ),
		),
	);
	foreach ( $show as $key => $choices ) {
		$page_id = limitless_page_id( $key );
		foreach ( $page_id ? $choices : array() as $name => $slugs ) {
			if ( null === limitless_saved( $page_id, $name ) ) {
				$value = is_array( $slugs ) ? array_values( array_intersect_key( $ids, array_flip( $slugs ) ) ) : ( $ids[ $slugs ] ?? '' );
				limitless_save( $page_id, $name, $value, limitless_content( $key )[ $name ] );
			}
		}
	}
	update_option( 'limitless_projects_seeded', 1 );
	return array( array( 'Projecten', 'Projecten', count( $ids ) . ' aangemaakt' ) );
}

/* ---------- Reviews ---------- */

/** Five cards to fill in: the design has no real review texts yet. */
function limitless_setup_reviews() {
	if ( get_option( 'limitless_reviews_seeded' ) ) {
		return array( array( 'Reviews', 'Reviews', 'waren er al' ) );
	}
	$fields = limitless_content( 'review' );
	for ( $i = 1; $i <= 5; $i++ ) {
		$id = wp_insert_post( array( 'post_type' => LIMITLESS_REVIEW_TYPE, 'post_status' => 'publish', 'post_title' => '[Voornaam]', 'post_name' => 'review-' . $i, 'menu_order' => $i * 10 ) );
		if ( $id && ! is_wp_error( $id ) ) {
			limitless_save( $id, 'review_tekst', '[Echte reviewtekst uit Google, ingekort tot twee of drie zinnen.]', $fields['review_tekst'] );
			limitless_save( $id, 'review_plaats', '[plaats]', $fields['review_plaats'] );
			limitless_save( $id, 'review_sterren', '5', $fields['review_sterren'] );
		}
	}
	update_option( 'limitless_reviews_seeded', 1 );
	return array( array( 'Reviews', 'Reviews', '5 kaarten om in te vullen' ) );
}

/* ---------- Privacy and cookies ---------- */

function limitless_setup_legal() {
	$report = array();
	foreach ( array( 'privacy' => 'Privacyverklaring', 'cookies' => 'Cookiebeleid' ) as $name => $title ) {
		$option = "options_site_{$name}_pagina";
		if ( get_option( $option ) ) {
			$report[] = array( 'Pagina', $title, 'bestond al' );
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'draft', 'post_title' => $title, 'post_name' => sanitize_title( $title ) ) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_option( $option, (string) $id, true );
			update_option( '_' . $option, "field_site_{$name}_pagina", true );
			if ( 'privacy' === $name ) {
				update_option( 'wp_page_for_privacy_policy', $id );
			}
			$report[] = array( 'Pagina', $title, 'concept aangemaakt, de tekst moet nog worden ingevuld' );
		}
	}
	return $report;
}

/* ---------- Admin page ---------- */

add_action(
	'admin_menu',
	function () {
		add_theme_page( 'Limitless instellen', 'Limitless instellen', 'manage_options', 'limitless-setup', 'limitless_setup_page' );
	}
);

function limitless_setup_page() {
	$report = array();
	if ( isset( $_POST['limitless_setup'] ) && check_admin_referer( 'limitless_setup' ) && current_user_can( 'manage_options' ) ) {
		$report = limitless_run_setup();
	}
	?>
	<div class="wrap">
		<h1>Limitless instellen</h1>
		<p>Hiermee maak je in een nieuwe WordPress de pagina's, projecten, reviewkaarten en formulieren van de website aan. Opnieuw uitvoeren kan altijd: alleen wat ontbreekt wordt toegevoegd, bestaande inhoud blijft zoals die is.</p>
		<form method="post">
			<?php wp_nonce_field( 'limitless_setup' ); ?>
			<p><button class="button button-primary" name="limitless_setup" value="1">Uitvoeren</button></p>
		</form>
		<?php if ( $report ) : ?>
		<table class="widefat striped" style="max-width:820px">
			<thead><tr><th>Onderdeel</th><th>Naam</th><th>Resultaat</th></tr></thead>
			<tbody>
			<?php foreach ( $report as $row ) : ?>
				<tr><td><?php echo esc_html( $row[0] ); ?></td><td><?php echo esc_html( $row[1] ); ?></td><td><?php echo esc_html( $row[2] ); ?></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php endif; ?>
	</div>
	<?php
}

/** Once, when the theme is activated. */
add_action(
	'after_switch_theme',
	function () {
		if ( ! get_option( 'limitless_setup_done' ) ) {
			limitless_run_setup( true );
		}
	}
);
