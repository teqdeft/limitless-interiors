<?php
/**
 * Editable content.
 *
 * The templates print their texts and photos through these functions, by field name:
 *
 *   limitless_text( 'keukens_hero_tekst' );     plain text
 *   limitless_title( 'keukens_hero_titel' );    text in which *words between stars* get the accent colour
 *   limitless_html( '…' );                      text with simple markup (strong, em, br, links)
 *   limitless_image( 'keukens_hero_foto' );     the src, alt and size attributes of an <img>
 *   limitless_rows( '…' );                      the rows of a list
 *
 * The fields and the design's content are in inc/content/<page>.php; inc/acf.php turns them into ACF fields. The
 * values are read straight from the database in the way ACF stores them, so the site does not need ACF to show its
 * content, only to edit it. An empty text or photo shows the design's; a list shows the design's rows until it is saved.
 *
 * limitless_render() sets which page (or the Website-instellingen) the fields belong to while it prints a template.
 */

defined( 'ABSPATH' ) || exit;

/** The fields of a content file (a page key, 'site' or 'project'): name => definition. */
function limitless_content( $group ) {
	static $groups = array();
	if ( ! isset( $groups[ $group ] ) ) {
		$file             = LIMITLESS_DIR . '/inc/content/' . sanitize_file_name( $group ) . '.php';
		$groups[ $group ] = file_exists( $file ) ? require $file : array();
	}
	return $groups[ $group ];
}

/** Prints templates/<key>.php with the fields of the page being shown. */
function limitless_render( $key ) {
	$file = LIMITLESS_DIR . '/templates/' . sanitize_file_name( $key ) . '.php';
	if ( ! file_exists( $file ) ) {
		return;
	}
	$context = 0 === strpos( $key, 'site-' ) ? array( 'site', 'option' ) : array( $key, limitless_preview_id( get_queried_object_id() ) );
	limitless_with(
		$context,
		function () use ( $file ) {
			include $file;
		}
	);
}

/** Runs $print with the fields of another group and store (a post id, or 'option'). */
function limitless_with( $context, $print ) {
	$previous                     = $GLOBALS['limitless_context'] ?? null;
	$GLOBALS['limitless_context'] = $context;
	$result                       = $print();
	$GLOBALS['limitless_context'] = $previous;
	return $result;
}

/** In a preview: the revision with the fields that are not published yet. */
function limitless_preview_id( $id ) {
	return is_preview() && function_exists( 'acf_get_valid_post_id' ) ? (int) acf_get_valid_post_id( $id ) : (int) $id;
}

/** Definition and store (post id or 'option') of a field. */
function limitless_field( $name ) {
	if ( 0 === strpos( $name, 'site_' ) ) {
		return array( limitless_content( 'site' )[ $name ] ?? array(), 'option' );
	}
	list( $group, $store ) = $GLOBALS['limitless_context'] ?? array( '', 0 );
	return array( $group ? ( limitless_content( $group )[ $name ] ?? array() ) : array(), $store );
}

/**
 * The saved value of a field, or null when it was never saved. $store: a post id, or 'option' for the
 * Website-instellingen (all of them are read in one query).
 */
function limitless_saved( $store, $name ) {
	static $options = null;
	if ( 'option' === $store ) {
		if ( null === $options ) {
			global $wpdb;
			$options = array();
			$rows    = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'options\\\\_site\\\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			foreach ( (array) $rows as $row ) {
				$options[ substr( $row->option_name, 8 ) ] = maybe_unserialize( $row->option_value );
			}
		}
		return $options[ $name ] ?? null;
	}
	if ( ! $store || ! metadata_exists( 'post', (int) $store, $name ) ) {
		return null;
	}
	return get_post_meta( (int) $store, $name, true );
}

/** Text of a field: the saved text, or the design's when it is empty. */
function limitless_value( $name ) {
	list( $def, $store ) = limitless_field( $name );
	$value               = limitless_saved( $store, $name );
	if ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
		return (string) $value;
	}
	$default = $def['default'] ?? '';
	return is_scalar( $default ) ? (string) $default : '';
}

/** Plain text. Prints escaped; line breaks typed in a longer text are kept. */
function limitless_text( $name ) {
	echo nl2br( esc_html( trim( limitless_value( $name ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/** Text with *words between stars* in the accent colour. */
function limitless_title( $name, $class = 'accent' ) {
	echo limitless_accent( limitless_value( $name ), $class ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/** Escapes a text and gives *words between stars* the accent colour. */
function limitless_accent( $text, $class = 'accent' ) {
	$html = nl2br( esc_html( trim( (string) $text ) ) );
	return preg_replace( '/\*([^*]+)\*/u', '<span class="' . esc_attr( $class ) . '">$1</span>', $html );
}

/** A title without its stars, for places that take plain text. */
function limitless_plain( $text ) {
	return trim( preg_replace( '/\s+/u', ' ', str_replace( '*', '', (string) $text ) ) );
}

/** Text with simple markup. */
function limitless_html( $name ) {
	echo limitless_markup( limitless_value( $name ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/** Cleans markup from a field. A link to "/keukens/" works on every domain, also when the site is in a subfolder. */
function limitless_markup( $html ) {
	$html = preg_replace( '~href="/(?!/)~', 'href="' . esc_url( home_url( '/' ) ), (string) $html );
	return wp_kses_post( $html );
}

/** A text of the Website-instellingen (name without "site_"). */
function limitless_site( $name ) {
	return limitless_value( 'site_' . $name );
}

function limitless_site_text( $name ) {
	limitless_text( 'site_' . $name );
}

/** The rows of a list of the Website-instellingen. */
function limitless_site_rows( $name ) {
	return limitless_rows( 'site_' . $name );
}

/* ---------- Lists ---------- */

/**
 * The rows of a list field, in order. A list of texts gives strings, the others arrays with the sub fields.
 * Until the list is saved it has the design's rows; a list the editor emptied stays empty.
 */
function limitless_rows( $name ) {
	list( $def, $store ) = limitless_field( $name );
	$count               = limitless_saved( $store, $name );
	if ( null === $count ) {
		return (array) ( $def['default'] ?? array() );
	}
	$out = array();
	foreach ( limitless_read_rows( $store, $name, (int) $count, limitless_sub_fields( $def ) ) as $row ) {
		if ( 'list' === $def['type'] ) {
			$text = trim( (string) $row['text'] );
			if ( '' !== $text ) {
				$out[] = $text;
			}
		} elseif ( array_filter( $row ) ) {
			$out[] = $row;
		}
	}
	return $out;
}

/** Reads repeater rows the way ACF stores them: <name>_<row>_<sub field>. */
function limitless_read_rows( $store, $name, $count, $subs ) {
	$rows = array();
	for ( $i = 0; $i < $count; $i++ ) {
		$row = array();
		foreach ( $subs as $sub => $sub_def ) {
			$value = limitless_saved( $store, "{$name}_{$i}_{$sub}" );
			if ( 'rows' === $sub_def['type'] ) {
				$value = limitless_read_rows( $store, "{$name}_{$i}_{$sub}", (int) $value, $sub_def['sub'] );
			}
			$row[ $sub ] = null === $value ? '' : $value;
		}
		$rows[] = $row;
	}
	return $rows;
}

/** The sub fields of a list: those in its definition, or those of its type. */
function limitless_sub_fields( $def ) {
	if ( ! empty( $def['sub'] ) ) {
		return $def['sub'];
	}
	$types = array(
		'list'  => array( 'text' => array( 'type' => 'text', 'label' => 'Tekst' ) ),
		'faq'   => array(
			'vraag'    => array( 'type' => 'text', 'label' => 'Vraag' ),
			'antwoord' => array( 'type' => 'textarea', 'label' => 'Antwoord', 'instructions' => 'Een lege regel begint een nieuwe alinea.' ),
		),
		'spots' => array(
			'titel'         => array( 'type' => 'text', 'label' => 'Naam', 'width' => 40 ),
			'tekst'         => array( 'type' => 'text', 'label' => 'Tekst', 'width' => 60 ),
			'prijs_product' => array( 'type' => 'text', 'label' => 'Prijs product', 'width' => 25, 'instructions' => 'Bijvoorbeeld €1.250' ),
			'prijs_montage' => array( 'type' => 'text', 'label' => 'Prijs montage', 'width' => 25, 'instructions' => 'Bijvoorbeeld €250' ),
			'x'             => array( 'type' => 'percent', 'label' => 'X', 'width' => 25, 'instructions' => '% vanaf links' ),
			'y'             => array( 'type' => 'percent', 'label' => 'Y', 'width' => 25, 'instructions' => '% vanaf boven' ),
			'pagina'        => array( 'type' => 'page', 'label' => 'Link naar', 'width' => 50 ),
			'linktekst'     => array( 'type' => 'text', 'label' => 'Linktekst', 'width' => 50 ),
		),
	);
	return $types[ $def['type'] ?? '' ] ?? array();
}

/** The published posts picked in a field, in the picked order. */
function limitless_picked( $name ) {
	list( , $store ) = limitless_field( $name );
	$ids             = array_filter( array_map( 'intval', (array) limitless_saved( $store, $name ) ) );
	return array_values( array_filter( array_map( 'get_post', $ids ), fn( $p ) => $p && 'publish' === $p->post_status ) );
}

/* ---------- Photos ---------- */

/** A photo from the media library: url, size and alt text; null when there is none. */
function limitless_attachment( $id ) {
	$src = $id ? wp_get_attachment_image_src( (int) $id, 'full' ) : false;
	if ( ! $src ) {
		return null;
	}
	return array(
		'url'  => $src[0],
		'size' => $src[1] && $src[2] ? array( (int) $src[1], (int) $src[2] ) : null,
		'alt'  => trim( (string) get_post_meta( (int) $id, '_wp_attachment_image_alt', true ) ),
	);
}

/** Whether the editor chose a photo for this field. */
function limitless_has_image( $name ) {
	list( , $store ) = limitless_field( $name );
	return null !== limitless_attachment( (int) limitless_saved( $store, $name ) );
}

/** The photo of a field: the chosen one, else the design's. A photo that is only decoration keeps an empty alt text. */
function limitless_image_data( $name ) {
	list( $def, $store ) = limitless_field( $name );
	$photo               = limitless_attachment( (int) limitless_saved( $store, $name ) );
	if ( ! $photo ) {
		$file = (string) ( $def['default'] ?? '' );
		return array(
			'url'  => $file ? limitless_asset( $file ) : '',
			'size' => $def['size'] ?? null,
			'alt'  => $def['alt'] ?? '',
		);
	}
	if ( isset( $def['alt'] ) && '' === $def['alt'] ) {
		$photo['alt'] = '';
	}
	return $photo;
}

function limitless_image_url( $name ) {
	return limitless_image_data( $name )['url'];
}

/** Prints the src, alt, width and height attributes of a field's photo. */
function limitless_image( $name, $alt = null ) {
	echo limitless_image_attributes( limitless_image_data( $name ), $alt ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/** The attributes of an <img> for a photo (url, alt, size), escaped. */
function limitless_image_attributes( $photo, $alt = null ) {
	$out = sprintf( 'src="%s" alt="%s"', esc_url( $photo['url'] ), esc_attr( null === $alt ? $photo['alt'] : $alt ) );
	if ( ! empty( $photo['size'] ) ) {
		$out .= sprintf( ' width="%d" height="%d"', $photo['size'][0], $photo['size'][1] );
	}
	return $out;
}

/**
 * The photos of a gallery field: url, alt, size. An empty gallery has the design's photos. A photo that
 * came from the design (see inc/importer.php) keeps the size it has there.
 */
function limitless_gallery( $name ) {
	list( $def, $store ) = limitless_field( $name );
	$ids                 = limitless_saved( $store, $name );
	$design              = (array) ( $def['default'] ?? array() );
	if ( ! $ids ) {
		return array_map( fn( $p ) => array( 'url' => limitless_asset( $p['file'] ) ) + $p, $design );
	}
	$design = array_column( $design, null, 'file' );
	$out    = array();
	foreach ( array_filter( array_map( 'intval', (array) $ids ) ) as $id ) {
		$photo = limitless_attachment( $id );
		if ( $photo ) {
			$own   = $design[ (string) get_post_meta( $id, '_limitless_asset', true ) ] ?? array();
			$out[] = array_merge( $photo, array_intersect_key( $own, array( 'size' => 1, 'w' => 1 ) ) );
		}
	}
	return $out;
}
