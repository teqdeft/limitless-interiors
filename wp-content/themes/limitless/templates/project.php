<?php
/**
 * A project page. The fields are in inc/content/project.php; a part without content is left out.
 */
defined( 'ABSPATH' ) || exit;

$project_id = get_queried_object_id();
$card       = limitless_project( $project_id );
$next       = limitless_next_project( $project_id );
$gallery    = array();
foreach ( limitless_rows( 'project_galerij' ) as $row ) {
	$photo = limitless_attachment( (int) $row['foto'] );
	if ( $photo ) {
		$gallery[] = array( 'photo' => $photo, 'size' => $row['formaat'] ? $row['formaat'] : 'third', 'rooms' => array_filter( (array) $row['ruimtes'] ) );
	}
}
$used  = $gallery ? array_merge( ...array_column( $gallery, 'rooms' ) ) : array();
$rooms = array_intersect_key( limitless_project_rooms(), array_flip( $used ) );
$large = count( $gallery ) > 5;

/** One chapter's number, title and text. */
$chapter = function ( $n, $wrap = false ) {
	?>
          <p class="ch__num"><?php echo esc_html( sprintf( '%02d', $n ) ); ?></p>
          <h2 class="h2 ch__title"><?php limitless_title( "project_h{$n}_titel" ); ?><span class="accent">.</span></h2>
	<?php
	echo $wrap ? '</div>' : '';
	echo '<p class="ch__text">';
	limitless_text( "project_h{$n}_tekst" );
	echo '</p>';
};
$has   = fn( $n ) => '' !== trim( limitless_value( "project_h{$n}_tekst" ) );
$story = array_filter( array( 1, 2, 3, 4 ), $has ) || limitless_has_image( 'project_breed_foto' );
?>

  <?php /* Hero */ ?>
  <section class="cs-hero" aria-labelledby="pageTitle">
    <?php if ( limitless_has_image( 'project_hero_foto' ) ) : ?><img class="cs-hero__bg" <?php limitless_image( 'project_hero_foto' ); ?> fetchpriority="high"><?php endif; ?>
    <div class="cs-hero__in">
      <nav class="crumbs" aria-label="Kruimelpad">
        <ol>
          <li><a href="<?php echo esc_url( limitless_url( 'home' ) ); ?>" aria-label="Home"><span class="i i--home" aria-hidden="true"></span></a></li>
          <li><a href="<?php echo esc_url( limitless_url( 'projecten' ) ); ?>"><?php echo esc_html( limitless_page_name( 'projecten' ) ); ?></a></li>
          <li aria-current="page"><?php echo esc_html( get_the_title( $project_id ) ); ?></li>
        </ol>
      </nav>
      <div class="cs-hero__foot">
        <h1 class="h1 cs-hero__title" id="pageTitle"><?php echo limitless_accent( $card['h1'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
        <p class="cs-hero__lead"><?php limitless_text( 'project_hero_tekst' ); ?></p>
        <?php
        $facts = limitless_rows( 'project_feiten' );
        if ( $facts ) :
            ?>
        <dl class="facts">
          <?php foreach ( $facts as $fact ) : ?>
          <div>
            <dt><?php echo esc_html( $fact['naam'] ); ?></dt>
            <dd><?php echo esc_html( $fact['waarde'] ); ?></dd>
          </div>
          <?php endforeach; ?>
        </dl>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php /* Het verhaal: vraag, plan, uitvoering, resultaat */ ?>
  <?php if ( $story ) : ?>
  <section class="section section--light is-light section--raster story" aria-label="Het verhaal van dit project">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">

    <?php if ( $has( 1 ) ) : ?>
    <div class="wrap">
      <div class="ch ch--1">
        <div class="ch__body" data-reveal>
          <?php $chapter( 1 ); ?>
        </div>
        <?php if ( limitless_has_image( 'project_h1_foto' ) ) : ?>
        <figure class="ch__photo">
          <img <?php limitless_image( 'project_h1_foto' ); ?> loading="lazy">
          <?php limitless_spot_labels( 'project_h1_labels' ); ?>
        </figure>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if ( limitless_has_image( 'project_breed_foto' ) ) : ?>
    <figure class="story__wide">
      <img <?php limitless_image( 'project_breed_foto' ); ?> loading="lazy">
      <?php limitless_spot_labels( 'project_breed_labels' ); ?>
    </figure>
    <?php endif; ?>

    <div class="wrap">
      <?php if ( $has( 2 ) ) : ?>
      <div class="ch ch--2">
        <?php if ( limitless_has_image( 'project_h2_foto' ) ) : ?>
        <div class="ch__media">
          <img class="ch__main" <?php limitless_image( 'project_h2_foto' ); ?> loading="lazy">
          <?php if ( limitless_has_image( 'project_h2_inzet' ) ) : ?><img class="ch__inset" <?php limitless_image( 'project_h2_inzet' ); ?> loading="lazy" data-reveal><?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="ch__body" data-reveal>
          <?php $chapter( 2 ); ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ( $has( 3 ) ) : ?>
      <div class="ch ch--3" data-reveal>
        <div>
          <?php $chapter( 3, true ); ?>
      </div>
      <?php endif; ?>

      <?php if ( $has( 4 ) ) : ?>
      <div class="ch ch--4" data-reveal>
        <?php $chapter( 4 ); ?>
      </div>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php
  if ( $card['before'] ) : /* Voor en na */
      $before = limitless_image_data( 'project_voor' );
      $after  = limitless_image_data( 'project_na' );
      ?>
  <section class="section section--dark vn" aria-labelledby="vnTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:52.49%;width:52.5%;height:55.02%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-7.51%;width:54.5%;height:55.02%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:12.49%;width:42.5%;height:61.02%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-7.51%;width:32.5%;height:43.02%">
    </div>
    <div class="wrap">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'project_vn_label' ); ?></p>
        <h2 class="h2" id="vnTitle"><?php limitless_title( 'project_vn_titel' ); ?></h2>
      </div>
      <div class="vn__box" data-compare>
        <img class="vn__img" <?php echo limitless_image_attributes( $after, 'Na: ' . mb_strtolower( mb_substr( $after['alt'], 0, 1 ) ) . mb_substr( $after['alt'], 1 ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy">
        <span class="vn__tag vn__tag--na" aria-hidden="true">Na</span>
        <div class="vn__voor">
          <img class="vn__img" <?php echo limitless_image_attributes( $before, 'Voor: ' . mb_strtolower( mb_substr( $before['alt'], 0, 1 ) ) . mb_substr( $before['alt'], 1 ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy">
          <span class="vn__tag" aria-hidden="true">Voor</span>
        </div>
        <input class="vn__range" type="range" min="0" max="100" value="50" aria-label="Schuif tussen de foto van voor en na de verbouwing" aria-valuetext="50% voor, 50% na">
        <span class="vn__line" aria-hidden="true"><span class="vn__handle"></span></span>
      </div>
      <div class="vn__btns" role="group" aria-label="Toon de hele foto">
        <button type="button" data-compare-to="100" aria-pressed="false">Voor</button>
        <button type="button" data-compare-to="0" aria-pressed="false">Na</button>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( '' !== limitless_value( 'project_quote' ) ) : /* Quote */ ?>
  <section class="squote" aria-label="Wat de bewoners zeggen">
    <?php if ( limitless_has_image( 'project_quote_foto' ) ) : ?><img class="squote__bg" <?php limitless_image( 'project_quote_foto' ); ?> loading="lazy"><?php endif; ?>
    <figure class="squote__in" data-reveal>
      <span class="squote__mark" aria-hidden="true">“</span>
      <blockquote><p><?php limitless_text( 'project_quote' ); ?></p></blockquote>
      <figcaption><?php limitless_text( 'project_quote_naam' ); ?></figcaption>
    </figure>
  </section>
  <?php endif; ?>

  <?php /* Fotogalerij */ ?>
  <section class="section section--light is-light gal<?php echo $large ? ' gal--more' : ''; ?>" aria-labelledby="galTitle" data-filter-gallery>
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <h2 class="sr-only" id="galTitle">Foto’s van dit project</h2>
      <?php if ( count( $rooms ) > 1 ) : ?>
      <div class="ftabs" role="group" aria-label="Foto’s filteren op ruimte">
        <button type="button" data-filter="all" aria-pressed="true">Alle foto’s</button>
        <?php foreach ( $rooms as $room => $name ) : ?>
        <button type="button" data-filter="<?php echo esc_attr( $room ); ?>" aria-pressed="false"><?php echo esc_html( $name ); ?></button>
        <?php endforeach; ?>
      </div>
      <p class="sr-only" aria-live="polite" data-filter-status></p>
      <?php endif; ?>
      <?php if ( $gallery ) : ?>
      <ul class="gal__grid" aria-label="Foto’s">
        <?php foreach ( $gallery as $item ) : ?>
        <li class="gal__item gal__item--<?php echo esc_attr( $item['size'] ); ?>" data-cat="<?php echo esc_attr( implode( ' ', $item['rooms'] ) ); ?>"><img <?php echo limitless_image_attributes( $item['photo'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy"></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <ul class="gal__links">
        <?php
        foreach ( array_filter( array_map( 'limitless_link', limitless_rows( 'project_links' ) ) ) as $gallery_link ) :
            ?>
        <li><a href="<?php echo esc_url( $gallery_link['url'] ); ?>"><?php echo esc_html( $gallery_link['name'] ); ?> <span class="i i--arrow" aria-hidden="true"></span></a></li>
        <?php endforeach; ?>
        <li><a href="<?php echo esc_url( limitless_url( 'projecten' ) ); ?>">Bekijk alle projecten <span class="i i--arrow" aria-hidden="true"></span></a></li>
      </ul>
    </div>
  </section>

  <?php
  if ( $next ) : /* Volgend project */
      $next_card  = limitless_project( $next->ID );
      $next_photo = limitless_project_photo( $next->ID, 'volgende' );
      ?>
  <section class="nextp" aria-labelledby="nextTitle">
    <?php if ( $next_photo ) : ?><img class="nextp__bg" <?php echo limitless_image_attributes( $next_photo, '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy"><?php endif; ?>
    <div class="nextp__in" data-reveal>
      <p class="nextp__label">Volgend project</p>
      <h2 class="h2 nextp__title" id="nextTitle"><?php echo limitless_accent( $next_card['h1'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
      <a class="nextp__go" href="<?php echo esc_url( $next_card['url'] ); ?>" aria-label="<?php echo esc_attr( 'Bekijk het project: ' . rtrim( limitless_plain( $next_card['h1'] ), '.' ) ); ?>"><span class="i i--go" aria-hidden="true"></span></a>
    </div>
  </section>
  <?php endif; ?>

  <?php limitless_showroom( 'project_showroomblok_titel', array( 'tall' => $large ) ); ?>
