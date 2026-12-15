<?php
/**
 * Ontdek het interieur: the sections of the page. Texts and photos: inc/content/ontdek.php (edited in WordPress).
 *
 * Generated from html-backup/ontdek-het-interieur.html by design-data/tools/build-theme.js.
 */
defined( 'ABSPATH' ) || exit;
?>

  <?php /* Hero */ ?>
  <section class="od-hero" aria-labelledby="pageTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:53.09%;width:52.5%;height:53.82%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-6.91%;width:54.5%;height:53.82%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:13.09%;width:42.5%;height:59.81%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-6.91%;width:32.5%;height:41.82%">
    </div>
    <div class="od-hero__text">
      <nav class="crumbs" aria-label="Kruimelpad">
        <ol>
          <li><a href="<?php echo esc_url( limitless_url( 'home' ) ); ?>" aria-label="Home"><span class="i i--home" aria-hidden="true"></span></a></li>
          <li aria-current="page"><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></li>
        </ol>
      </nav>
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'ontdek_hero_titel' ); ?></h1>
      <p class="od-hero__lead"><?php limitless_text( 'ontdek_hero_tekst' ); ?></p>
      <div class="od-switch" role="group" aria-label="Kies een uitvoering" data-od-switch>
        <button type="button" aria-pressed="true" data-version="1"><?php limitless_text( 'ontdek_hero_knop' ); ?></button>
        <button type="button" aria-pressed="false" data-version="2"><?php limitless_text( 'ontdek_hero_knop_2' ); ?></button>
      </div>
    </div>

    <div class="od-stage" data-od>
      <?php /* Hero */ ?>
      <span class="od-anchor" id="zithoek" data-spot="6"></span>
      <span class="od-anchor" id="eettafel" data-spot="6"></span>
      <span class="od-anchor" id="keuken" data-spot="1"></span>

      <img class="od-stage__img" <?php limitless_image( 'ontdek_beeld_1' ); ?> fetchpriority="high" data-od-img data-src-1="<?php echo esc_url( limitless_image_url( 'ontdek_beeld_1' ) ); ?>" data-src-2="<?php echo esc_url( limitless_image_url( 'ontdek_beeld_2' ) ); ?>">
      <?php if ( ! limitless_has_image( 'ontdek_beeld_1' ) ) : ?><p class="od-tag"><?php echo esc_html( 'Tijdelijk beeld · render volgt' ); ?></p><?php endif; ?>
      <p class="sr-only" aria-live="polite" data-od-status></p>

      <ul class="od-pins" aria-label="Punten in deze ruimte">
        <?php limitless_room_pins( 'ontdek_punten' ); ?>
      </ul>
    </div>
  </section>

  <?php /* Alle punten in deze ruimte */ ?>
  <section class="section section--light is-light section--raster od-points" aria-labelledby="pointsTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <h2 class="h2" id="pointsTitle" data-reveal><?php limitless_title( 'ontdek_alle_punten_in_deze_ruimte_titel' ); ?></h2>
      <ol class="od-cards" data-carousel="punten" data-reveal>
        <?php limitless_room_cards( 'ontdek_punten' ); ?>
      </ol>
      <div class="carousel-ctrl" data-carousel-ctrl="punten">
        <button type="button" data-prev aria-label="Vorig punt"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgend punt"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php limitless_showroom( 'ontdek_showroomblok_titel' ); ?>

