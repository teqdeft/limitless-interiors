<?php
/**
 * Parts that several pages share: showroom block, Google rating, bands, check lists, FAQ, photo rows, opening hours.
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Showroom block and contact details (Website-instellingen) ---------- */

/**
 * The showroom block at the end of a page. $title_field: the page's own title field. Options: 'route' (a button to the
 * route instead of "Bel me terug"), 'tall' (a taller photo).
 */
function limitless_showroom( $title_field, $options = array() ) {
	$title = limitless_accent( limitless_value( $title_field ) );
	$route = ! empty( $options['route'] );
	$tall  = ! empty( $options['tall'] );
	?>
  <section class="showroom<?php echo $tall ? ' showroom--tall' : ''; ?>" aria-labelledby="showTitle">
    <div class="showroom__photo">
      <img <?php limitless_image( 'site_showroom_foto' ); ?> loading="lazy">
    </div>
    <div class="showroom__body">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_site_text( 'showroom_label' ); ?></p>
        <h2 class="h2" id="showTitle"><?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
      </div>
      <p><?php limitless_site_text( 'showroom_tekst' ); ?></p>
      <ul class="checks">
        <?php limitless_checks(); ?>
      </ul>
      <div class="showroom__info">
        <div>
          <h3>Adres</h3>
          <address><a href="<?php echo esc_url( limitless_site( 'kaart_url' ) ); ?>" rel="noopener" target="_blank"><?php limitless_address( true ); ?></a></address>
        </div>
        <div>
          <h3>Open</h3>
          <p><?php limitless_site_text( 'open_kort' ); ?></p>
        </div>
      </div>
      <div class="btn-row">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <?php if ( $route ) : ?>
        <a class="btn btn--outline" href="<?php echo esc_url( limitless_url( 'showroom', 'route' ) ); ?>"><?php limitless_site_text( 'showroom_route' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <?php else : ?>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
        <?php endif; ?>
      </div>
      <div class="host">
        <div class="glows" aria-hidden="true">
          <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/card-a1.svg' ) ); ?>" alt="" style="left:-7.05%;top:41.44%;width:54.11%;height:77.12%">
          <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/card-a2.svg' ) ); ?>" alt="" style="left:30.95%;top:-18.56%;width:56.1%;height:77.12%">
          <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/card-a3.svg' ) ); ?>" alt="" style="left:16.94%;top:1.44%;width:44.1%;height:83.11%">
          <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/card-a4.svg' ) ); ?>" alt="" style="left:-7.05%;top:-18.56%;width:34.1%;height:65.1%">
        </div>
        <img <?php limitless_image( 'site_host_foto' ); ?> loading="lazy">
        <div class="host__text">
          <p class="host__name"><?php limitless_site_text( 'host_naam' ); ?></p>
          <p><?php limitless_site_text( 'host_tekst' ); ?></p>
        </div>
      </div>
    </div>
  </section>
	<?php
}

/** The address on two lines, or on one with a comma. */
function limitless_address( $two_lines ) {
	echo esc_html( limitless_site( 'straat' ) ) . ( $two_lines ? '<br>' : ', ' ) . esc_html( limitless_site( 'plaats' ) );
}

/** The showroom's points with a tick, as list items. */
function limitless_checks() {
	foreach ( limitless_site_rows( 'showroom_punten' ) as $text ) {
		echo '<li><span class="tick"><span class="i i--check" aria-hidden="true"></span></span>' . esc_html( $text ) . "</li>\n";
	}
}

/** The opening hours of the week, as rows of a <dl>. The page script marks today. */
function limitless_hours() {
	$days = array( 1 => 'Maandag', 2 => 'Dinsdag', 3 => 'Woensdag', 4 => 'Donderdag', 5 => 'Vrijdag', 6 => 'Zaterdag', 0 => 'Zondag' );
	foreach ( $days as $day => $name ) {
		printf( "<div data-day=\"%d\"><dt>%s</dt><dd>%s</dd></div>\n", (int) $day, esc_html( $name ), esc_html( limitless_site( 'uren_' . $day ) ) );
	}
}

/* ---------- Google rating ---------- */

/** "5,0 uit 26 Google-reviews". */
function limitless_rating() {
	?>
<p class="rating">
        <img src="<?php echo esc_url( limitless_asset( 'icons/google.svg' ) ); ?>" alt="" width="18" height="18">
        <span><strong><?php limitless_site_text( 'google_score' ); ?></strong> uit <a href="<?php echo esc_url( limitless_site( 'google_url' ) ); ?>" rel="noopener" target="_blank"><?php limitless_site_text( 'google_aantal' ); ?> Google-reviews</a></span>
      </p>
	<?php
}

/** Title of the reviews section, with the numbers filled in. */
function limitless_reviews_title() {
	$numbers = array( '{aantal}' => limitless_site( 'google_aantal' ), '{score}' => limitless_site( 'google_score' ) );
	echo limitless_accent( strtr( limitless_site( 'reviews_titel' ), $numbers ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/* ---------- Lists ---------- */

/** The items of a moving band. */
function limitless_band( $texts ) {
	foreach ( $texts as $text ) {
		echo '<li class="band__item">' . esc_html( $text ) . "</li>\n";
	}
}

/** Items of a marquee band that link to a page; $links: rows with name and url, as limitless_services() gives them. */
function limitless_band_links( $links ) {
	foreach ( $links as $link ) {
		printf( "<li class=\"band__item\"><a href=\"%s\">%s</a></li>\n", esc_url( $link['url'] ), esc_html( $link['name'] ) );
	}
}

/** Questions and answers; the first one is open. */
function limitless_faq( $name ) {
	foreach ( limitless_rows( $name ) as $i => $row ) {
		$paragraphs = array_filter( array_map( 'trim', preg_split( '/\R\s*\R/', (string) $row['antwoord'] ) ) );
		echo '<details name="faq"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $row['vraag'] ) . '</summary><div class="faq__answer">';
		foreach ( $paragraphs as $paragraph ) {
			echo '<p>' . nl2br( limitless_markup( $paragraph ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo "</div></details>\n";
	}
}

/* ---------- Photo rows ---------- */

/** The photos of a gallery field as list items. $attributes: extra attributes for the images (fixed text). */
function limitless_gallery_items( $name, $attributes = '' ) {
	foreach ( limitless_gallery( $name ) as $photo ) {
		echo '<li><img ' . limitless_image_attributes( $photo ) . ' loading="lazy"' . ( $attributes ? ' ' . $attributes : '' ) . "></li>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/** Number of photos in a gallery field, with a leading zero. */
function limitless_gallery_count( $name ) {
	return str_pad( (string) count( limitless_gallery( $name ) ), 2, '0', STR_PAD_LEFT );
}

/**
 * A row of brand logos. The design gives every logo the same visual weight: the surface of the logo is (nearly) the
 * same, so wide logos are lower. A logo added later gets its size in the same way.
 */
function limitless_logos( $name, $size ) {
	foreach ( limitless_gallery( $name ) as $logo ) {
		$ratio = ! empty( $logo['size'] ) ? $logo['size'][0] / $logo['size'][1] : 3;
		$style = '';
		if ( 'small' === $size ) {
			$style = sprintf( ' style="--w:%s"', esc_attr( $logo['w'] ?? round( min( 120, 43.5 * sqrt( $ratio ) ), 1 ) ) );
		} elseif ( empty( $logo['size'] ) || $logo['size'][0] > 200 ) {
			$width        = (int) round( min( 178, 68 * sqrt( $ratio ) ) );
			$logo['size'] = array( $width, (int) round( $width / $ratio ) );
		}
		echo '<li><img ' . limitless_image_attributes( $logo ) . $style . " loading=\"lazy\"></li>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/** The big photo of a photo switcher (the first of the gallery)... */
function limitless_thumb_main( $name ) {
	$photos = limitless_gallery( $name );
	if ( $photos ) {
		echo '<img class="teaser__bg" ' . limitless_image_attributes( $photos[0] ) . ' loading="lazy" data-gallery-main>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/** ...and the buttons to change it. */
function limitless_thumbs( $name ) {
	$photos = limitless_gallery( $name );
	foreach ( count( $photos ) > 1 ? $photos : array() as $i => $photo ) {
		printf(
			'<button type="button" aria-pressed="%1$s" aria-label="%2$s" data-src="%3$s" data-alt="%4$s"><img src="%3$s" alt="" loading="lazy"></button>' . "\n",
			0 === $i ? 'true' : 'false',
			esc_attr( sprintf( 'Foto %d: %s', $i + 1, $photo['alt'] ) ),
			esc_url( $photo['url'] ),
			esc_attr( $photo['alt'] )
		);
	}
}

/* ---------- Ontdek het interieur: the points in the room ---------- */

/** The prices of a point. Without a price it says that it will follow. */
function limitless_spot_prices( $spot ) {
	$out = '<dl class="od-prices">';
	foreach ( array( 'Product' => 'prijs_product', 'Montage' => 'prijs_montage' ) as $label => $sub ) {
		$price = trim( (string) ( $spot[ $sub ] ?? '' ) );
		$out  .= '<div><dt>' . $label . '</dt><dd>' . ( '' !== $price ? esc_html( $price ) : '<span aria-hidden="true">€[...]</span><span class="sr-only">Prijs volgt</span>' ) . '</dd></div>';
	}
	return $out . '</dl>';
}

function limitless_spot_link( $spot ) {
	if ( empty( $spot['pagina'] ) ) {
		return '';
	}
	$name = trim( (string) $spot['linktekst'] );
	$name = '' !== $name ? $name : get_the_title( limitless_target_id( $spot['pagina'] ) );
	return '<a class="od-link" href="' . esc_url( limitless_target_url( $spot['pagina'] ) ) . '">' . esc_html( $name ) . ' <span aria-hidden="true">→</span></a>';
}

/** The numbered pins on the photo, each with its own window. */
function limitless_room_pins( $name ) {
	foreach ( limitless_rows( $name ) as $i => $spot ) {
		$n = $i + 1;
		?>
<li class="od-spot" style="--x:<?php echo (float) $spot['x']; ?>%;--y:<?php echo (float) $spot['y']; ?>%">
          <button class="od-pin" type="button" aria-expanded="false" aria-controls="od-pop-<?php echo (int) $n; ?>" aria-label="<?php echo esc_attr( "Punt $n: " . $spot['titel'] ); ?>" data-spot="<?php echo (int) $n; ?>"><?php echo (int) $n; ?></button>
          <div class="od-pop" id="od-pop-<?php echo (int) $n; ?>" role="group" aria-labelledby="od-pop-<?php echo (int) $n; ?>-t" hidden>
            <button class="od-pop__close" type="button" aria-label="Sluiten" data-od-close>×</button>
            <p class="od-pop__num"><?php echo esc_html( sprintf( '%02d', $n ) ); ?></p>
            <p class="od-pop__title" id="od-pop-<?php echo (int) $n; ?>-t"><?php echo esc_html( $spot['titel'] ); ?></p>
            <p class="od-pop__text"><?php echo esc_html( $spot['tekst'] ); ?></p>
            <?php echo limitless_spot_prices( $spot ) . limitless_spot_link( $spot ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          </div>
        </li>
		<?php
	}
}

/** The same points as cards under the photo. */
function limitless_room_cards( $name ) {
	foreach ( limitless_rows( $name ) as $i => $spot ) {
		?>
<li class="od-card" data-spot="<?php echo (int) $i + 1; ?>">
          <span class="od-card__num" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
          <h3 class="h3"><?php echo esc_html( $spot['titel'] ); ?><span class="accent">.</span></h3>
          <p class="od-card__text"><?php echo esc_html( $spot['tekst'] ); ?></p>
          <?php echo limitless_spot_prices( $spot ) . limitless_spot_link( $spot ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        </li>
		<?php
	}
}
