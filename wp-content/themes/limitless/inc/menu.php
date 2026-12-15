<?php
/**
 * Menu, services and footer links, from Website-instellingen → Menu and Footer.
 */

defined( 'ABSPATH' ) || exit;

/** Sub fields of a list of links (inc/content/site.php). */
function limitless_link_fields() {
	return array(
		'naam'   => array( 'type' => 'text', 'label' => 'Naam', 'instructions' => 'Leeg = de titel van de pagina' ),
		'pagina' => array( 'type' => 'page', 'label' => 'Pagina' ),
		'anker'  => array( 'type' => 'text', 'label' => 'Plek op de pagina', 'instructions' => 'Optioneel, bijvoorbeeld afspraak' ),
		'url'    => array( 'type' => 'url', 'label' => 'Of een ander adres', 'instructions' => 'Voor een link naar een andere website' ),
	);
}

/** A row with a page and a name as [ id, name, url ]; null when the page is gone or not published. */
function limitless_link( $row ) {
	if ( ! empty( $row['url'] ) ) {
		return array( 'id' => 0, 'name' => $row['naam'] ? $row['naam'] : $row['url'], 'url' => $row['url'], 'external' => true );
	}
	$id = limitless_target_id( $row['pagina'] ?? '' );
	if ( ! $id || 'publish' !== get_post_status( $id ) ) {
		return null;
	}
	$name = trim( (string) ( $row['naam'] ?? '' ) );
	return array(
		'id'       => $id,
		'name'     => '' !== $name ? $name : html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
		'url'      => limitless_target_url( $id, $row['anker'] ?? '' ),
		'external' => false,
	);
}

/** The items of the main menu, after "Diensten". */
function limitless_menu() {
	return array_values( array_filter( array_map( 'limitless_link', limitless_site_rows( 'menu' ) ) ) );
}

/** The services: id, name, url, text and cut-out picture. Used in the menus, the footer and the band on the home page. */
function limitless_services() {
	static $services = null;
	if ( null === $services ) {
		$services = array();
		foreach ( limitless_site_rows( 'diensten' ) as $row ) {
			$link = limitless_link( $row );
			if ( $link ) {
				$services[] = $link + array( 'text' => trim( (string) $row['tekst'] ), 'image' => limitless_attachment( (int) $row['beeld'] ) );
			}
		}
	}
	return $services;
}

function limitless_service_names() {
	return array_column( limitless_services(), 'name' );
}

/** Prints links as list items. */
function limitless_link_items( $rows ) {
	foreach ( array_filter( array_map( 'limitless_link', $rows ) ) as $link ) {
		printf( "<li><a href=\"%s\"%s>%s</a></li>\n", esc_url( $link['url'] ), $link['external'] ? ' rel="noopener" target="_blank"' : '', esc_html( $link['name'] ) );
	}
}

/** Language switch. English is a separate website; its address is in Website-instellingen → Algemeen. */
function limitless_lang() {
	$english = limitless_site( 'en_url' );
	?>
<div class="lang" aria-label="Taal">
      <a href="<?php echo esc_url( limitless_current_url() ); ?>" lang="nl" aria-current="true">NL</a>
      <a href="<?php echo $english ? esc_url( $english ) : '#'; ?>" lang="en" hreflang="en">EN</a>
    </div>
	<?php
}

/** URL of the privacy or cookie page ('privacy' | 'cookies'); '#' until that page is published. */
function limitless_legal_url( $name ) {
	$id = (int) limitless_saved( 'option', "site_{$name}_pagina" );
	return $id && 'publish' === get_post_status( $id ) ? (string) get_permalink( $id ) : '#';
}
