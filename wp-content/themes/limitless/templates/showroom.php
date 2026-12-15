<?php
/**
 * Showroom en contact: the sections of the page. Texts and photos: inc/content/showroom.php (edited in WordPress).
 *
 * Generated from html-backup/showroom-en-contact.html by design-data/tools/build-theme.js.
 */
defined( 'ABSPATH' ) || exit;
?>

  <?php /* Hero */ ?>
  <section class="sr-hero" aria-labelledby="pageTitle">
    <img class="sr-hero__bg" fetchpriority="high" <?php limitless_image( 'showroom_hero_foto' ); ?>>
    <div class="sr-hero__scrim" aria-hidden="true"></div>
    <div class="sr-hero__inner">
      <nav class="crumbs" aria-label="Kruimelpad">
        <ol>
          <li><a href="<?php echo esc_url( limitless_url( 'home' ) ); ?>" aria-label="Home"><span class="i i--home" aria-hidden="true"></span></a></li>
          <li aria-current="page"><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></li>
        </ol>
      </nav>
      <div class="sr-hero__main">
        <h1 class="h1" id="pageTitle"><?php limitless_title( 'showroom_hero_titel' ); ?></h1>
        <p class="sr-hero__lead"><?php limitless_text( 'showroom_hero_tekst' ); ?></p>
        <?php limitless_rating(); ?>
      </div>
      <div class="visit">
        <p class="visit__label"><?php limitless_text( 'showroom_hero_tekst_2' ); ?></p>
        <p class="visit__addr"><?php limitless_address( true ); ?></p>
        <p class="visit__status"><span class="visit__dot" aria-hidden="true"></span><?php limitless_text( 'showroom_hero_tekst_3' ); ?></p>
        <p class="visit__hours"><?php limitless_text( 'showroom_hero_tekst_4' ); ?></p>
        <a class="btn btn--primary" href="#afspraak"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
      </div>
    </div>
  </section>

  <?php /* In de showroom */ ?>
  <section class="section section--light is-light section--raster sw" aria-labelledby="swTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <p class="eyebrow"><?php limitless_text( 'showroom_in_de_showroom_label' ); ?></p>
      <h2 class="h2" id="swTitle"><?php limitless_title( 'showroom_in_de_showroom_titel' ); ?></h2>
      <ul class="sw-cards" data-carousel="sw">
        <li class="sw-card" data-reveal>
          <div class="sw-card__photo corners"><img loading="lazy" <?php limitless_image( 'showroom_in_de_showroom_foto' ); ?>></div>
          <p class="sw-card__num">01</p>
          <h3 class="sw-card__title"><?php limitless_text( 'showroom_in_de_showroom_kop' ); ?><span class="accent">.</span></h3>
          <p class="sw-card__text"><?php limitless_text( 'showroom_in_de_showroom_tekst' ); ?></p>
        </li>
        <li class="sw-card" data-reveal>
          <div class="sw-card__photo corners"><img loading="lazy" <?php limitless_image( 'showroom_in_de_showroom_foto_2' ); ?>></div>
          <p class="sw-card__num">02</p>
          <h3 class="sw-card__title"><?php limitless_text( 'showroom_in_de_showroom_kop_2' ); ?><span class="accent">.</span></h3>
          <p class="sw-card__text"><?php limitless_text( 'showroom_in_de_showroom_tekst_2' ); ?></p>
        </li>
        <li class="sw-card" data-reveal>
          <div class="sw-card__photo corners"><img loading="lazy" <?php limitless_image( 'showroom_in_de_showroom_foto_3' ); ?>></div>
          <p class="sw-card__num">03</p>
          <h3 class="sw-card__title"><?php limitless_text( 'showroom_in_de_showroom_kop_3' ); ?><span class="accent">.</span></h3>
          <p class="sw-card__text"><?php limitless_text( 'showroom_in_de_showroom_tekst_3' ); ?></p>
        </li>
        <li class="sw-card" data-reveal>
          <div class="sw-card__photo corners"><img loading="lazy" <?php limitless_image( 'showroom_in_de_showroom_foto_4' ); ?>></div>
          <p class="sw-card__num">04</p>
          <h3 class="sw-card__title"><?php limitless_text( 'showroom_in_de_showroom_kop_4' ); ?><span class="accent">.</span></h3>
          <p class="sw-card__text"><?php limitless_text( 'showroom_in_de_showroom_tekst_4' ); ?></p>
        </li>
      </ul>
      <div class="carousel-ctrl" data-carousel-ctrl="sw">
        <button type="button" data-prev aria-label="Vorige kaart"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende kaart"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Galerij */ ?>
  <section class="galw" id="galerij" aria-labelledby="galTitle" data-galw>
    <div class="galw__pin">
      <div class="glows" aria-hidden="true">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/galerij-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:49.89%;width:52.5%;height:60.21%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/galerij-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-10.11%;width:54.5%;height:60.21%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/galerij-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:9.89%;width:42.5%;height:66.21%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/galerij-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-10.11%;width:32.5%;height:48.21%">
      </div>
      <div class="wrap galw__head">
        <h2 class="eyebrow" id="galTitle"><?php limitless_text( 'showroom_galerij_titel' ); ?></h2>
        <p class="galw__count" aria-hidden="true"><span data-galw-current>01</span> / <?php echo esc_html( limitless_gallery_count( 'showroom_galerij_fotos' ) ); ?></p>
      </div>
      <div class="galw__rail">
        <div class="galw__track" tabindex="0" role="region" aria-label="Foto's van de showroom. Gebruik de pijltjestoetsen om te bladeren." data-galw-track>
          <ul class="galw__list"><?php limitless_gallery_items( 'showroom_galerij_fotos', 'draggable="false"' ); ?></ul>
        </div>
      </div>
      <div class="wrap galw__ctrl">
        <button type="button" data-galw-prev aria-label="Vorige foto" disabled><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="galw__progress" aria-hidden="true"><span></span></div>
        <button type="button" data-galw-next aria-label="Volgende foto"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Afspraak */ ?>
  <section class="afs" id="afspraak" aria-labelledby="afsTitle">
    <div class="afs__info">
      <div class="glows" aria-hidden="true">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/afspraak-a1.svg' ) ); ?>" alt="" style="left:-13.77%;top:54.04%;width:67.53%;height:51.92%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/afspraak-a2.svg' ) ); ?>" alt="" style="left:24.14%;top:-5.96%;width:69.53%;height:51.92%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/afspraak-a3.svg' ) ); ?>" alt="" style="left:10.23%;top:14.04%;width:57.53%;height:57.92%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/afspraak-a4.svg' ) ); ?>" alt="" style="left:-13.77%;top:-5.96%;width:47.54%;height:39.92%">
      </div>
      <p class="eyebrow"><?php limitless_text( 'showroom_afspraak_label' ); ?></p>
      <h2 class="h2" id="afsTitle"><?php limitless_title( 'showroom_afspraak_titel' ); ?></h2>
      <p class="afs__lead"><?php limitless_text( 'showroom_afspraak_tekst' ); ?></p>
      <ul class="checks afs__checks"><?php limitless_checks(); ?></ul>

      <div class="afs__block" id="bericht">
        <h3 class="afs__label"><?php limitless_text( 'showroom_afspraak_kop' ); ?></h3>
        <ul class="direct">
          <li>
            <a class="direct__row" href="<?php echo esc_url( limitless_tel_url() ); ?>">
              <span class="direct__key"><?php limitless_text( 'showroom_afspraak_tekst_2' ); ?></span>
              <span class="direct__val"><?php limitless_site_text( 'telefoon' ); ?></span>
              <span class="direct__go" aria-hidden="true"><span class="i i--arrow"></span></span>
            </a>
          </li>
          <li>
            <a class="direct__row" href="<?php echo esc_url( limitless_whatsapp_url() ); ?>" rel="noopener" target="_blank">
              <span class="direct__key"><?php limitless_text( 'showroom_afspraak_tekst_3' ); ?></span>
              <span class="direct__val"><?php limitless_site_text( 'whatsapp' ); ?></span>
              <span class="direct__go" aria-hidden="true"><span class="i i--arrow"></span></span>
            </a>
          </li>
          <li>
            <a class="direct__row" href="<?php echo esc_url( 'mailto:' . limitless_site( 'email' ) ); ?>">
              <span class="direct__key"><?php limitless_text( 'showroom_afspraak_tekst_4' ); ?></span>
              <span class="direct__val"><?php limitless_site_text( 'email' ); ?></span>
              <span class="direct__go" aria-hidden="true"><span class="i i--arrow"></span></span>
            </a>
          </li>
        </ul>
      </div>

      <div class="afs__block afs__block--route" id="route">
        <h3 class="afs__label"><?php limitless_text( 'showroom_afspraak_kop_2' ); ?></h3>
        <p class="afs__addr"><?php limitless_address( false ); ?></p>
        <p class="afs__note"><?php limitless_text( 'showroom_afspraak_tekst_5' ); ?></p>
        <a class="text-link afs__route" href="<?php echo esc_url( limitless_site( 'route_url' ) ); ?>" rel="noopener" target="_blank"><?php limitless_text( 'showroom_afspraak_link' ); ?></a>
        <h4 class="sr-only">Openingstijden</h4>
        <dl class="hours" data-hours>
          <?php limitless_hours(); ?>
        </dl>
      </div>

      <div class="host-mini">
        <img <?php limitless_image( 'site_host_foto', '' ); ?> loading="lazy">
        <div>
          <p class="host-mini__name"><?php limitless_site_text( 'host_naam' ); ?></p>
          <p class="host-mini__text"><?php limitless_site_text( 'host_tekst' ); ?></p>
        </div>
      </div>
    </div>

    <div class="afs__form">
      <?php limitless_form( 'showroombezoek' ); ?>
    </div>
  </section>

  <?php /* Werkgebied */ ?>
  <section class="wg" id="werkgebied" aria-labelledby="wgTitle">
    <div class="wg__map" data-wg-map>
      <div class="wg__layer">
        <div class="wg__zoom" data-wg-zoom>
          <img loading="lazy" <?php limitless_image( 'showroom_werkgebied_foto' ); ?>>
          <span class="wg__reg wg__reg--outer" aria-hidden="true"></span>
          <span class="wg__reg" aria-hidden="true"></span>
        </div>
        <p class="wg__pin"><span class="wg__dot" aria-hidden="true"></span><span class="wg__tag"><?php limitless_text( 'showroom_werkgebied_tekst' ); ?></span></p>
      </div>
      <div class="wg__ctrl">
        <button type="button" data-wg-in aria-label="Kaart inzoomen">+</button>
        <button type="button" data-wg-out aria-label="Kaart uitzoomen" disabled>&minus;</button>
      </div>
      <p class="wg__credit">&copy; OpenStreetMap-bijdragers</p>
    </div>
    <div class="wg__card" data-reveal>
      <p class="eyebrow"><?php limitless_text( 'showroom_werkgebied_label' ); ?></p>
      <h2 class="h2" id="wgTitle"><?php limitless_title( 'showroom_werkgebied_titel' ); ?></h2>
      <p class="wg__lead"><?php limitless_text( 'showroom_werkgebied_tekst_2' ); ?></p>
      <h3 class="wg__label" id="wgPlaces"><?php limitless_text( 'showroom_werkgebied_kop' ); ?></h3>
      <ul class="wg__places" aria-labelledby="wgPlaces"><?php foreach ( limitless_rows( 'showroom_werkgebied_lijst' ) as $text ) : ?><li><?php echo esc_html( $text ); ?></li><?php endforeach; ?></ul>
      <p class="wg__more"><?php limitless_text( 'showroom_werkgebied_tekst_3' ); ?></p>
    </div>
  </section>

  <?php /* Merken */ ?>
  <section class="section section--light is-light mk" id="merken" aria-labelledby="mkTitle">
    <div class="wrap">
      <p class="eyebrow"><?php limitless_text( 'showroom_merken_label' ); ?></p>
      <h2 class="h2" id="mkTitle"><?php limitless_title( 'showroom_merken_titel' ); ?></h2>
      <ul class="mk__grid"><?php limitless_gallery_items( 'showroom_merken_logos' ); ?>
        <li class="mk__more"><?php limitless_text( 'showroom_merken_punt' ); ?></li>
      </ul>
    </div>
  </section>

