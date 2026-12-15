<?php
/**
 * 3D-ontwerp en lichtplan: the sections of the page. Texts and photos: inc/content/ontwerp.php (edited in WordPress).
 *
 * Generated from html-backup/3d-ontwerp-lichtplan.html by design-data/tools/build-theme.js.
 */
defined( 'ABSPATH' ) || exit;
?>

  <?php /* Hero */ ?>
  <section class="sp-hero" aria-labelledby="pageTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/sp-a1.svg' ) ); ?>" alt="" style="left:-12.5%;top:49.53%;width:65%;height:60.93%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/sp-a2.svg' ) ); ?>" alt="" style="left:25.5%;top:-10.47%;width:67%;height:60.93%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/sp-a3.svg' ) ); ?>" alt="" style="left:11.5%;top:9.53%;width:55%;height:66.93%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/sp-a4.svg' ) ); ?>" alt="" style="left:-12.5%;top:-10.47%;width:45%;height:48.93%">
    </div>
    <div class="sp-hero__text">
      <nav class="crumbs" aria-label="Kruimelpad">
        <ol>
          <li><a href="<?php echo esc_url( limitless_url( 'home' ) ); ?>" aria-label="Home"><span class="i i--home" aria-hidden="true"></span></a></li>
          <li><a href="<?php echo esc_url( limitless_url( 'diensten' ) ); ?>">Diensten</a></li>
          <li aria-current="page"><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></li>
        </ol>
      </nav>
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'ontwerp_hero_titel' ); ?><span class="accent">.</span></h1>
      <p class="sp-hero__lead"><?php limitless_text( 'ontwerp_hero_tekst' ); ?></p>
      <div class="btn-row btn-row--stack">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
      </div>
    </div>
    <div class="sp-hero__photo">
      <img fetchpriority="high" <?php limitless_image( 'ontwerp_hero_foto' ); ?>>
    </div>
  </section>

  <?php /* Band */ ?>
  <div class="bands bands--one" aria-label="Kort over ons">
    <div class="band band--a">
      <ul class="band__track" data-marquee><?php limitless_band( limitless_site_rows( 'band' ) ); ?></ul>
    </div>
  </div>

  <?php /* Advies en ontwerp */ ?>
  <section class="section section--light is-light section--raster sec-adv" aria-labelledby="advTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <h2 class="h2 adv__title" id="advTitle" data-reveal><?php limitless_title( 'ontwerp_advies_en_ontwerp_titel' ); ?><span class="accent">.</span></h2>
      <ul class="pcards adv-cards" data-carousel="advies">
        <li class="pcard" data-reveal>
          <div class="adv-cards__photo corners"><img loading="lazy" <?php limitless_image( 'ontwerp_advies_en_ontwerp_foto' ); ?>></div>
          <h3 class="h3"><?php limitless_text( 'ontwerp_advies_en_ontwerp_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'ontwerp_advies_en_ontwerp_tekst' ); ?></p>
        </li>
        <li class="pcard" data-reveal>
          <div class="adv-cards__photo corners"><?php if ( limitless_has_image( 'ontwerp_advies_en_ontwerp_foto_2' ) ) : ?><img class="lim-photo" <?php limitless_image( 'ontwerp_advies_en_ontwerp_foto_2' ); ?> loading="lazy"><?php else : ?><div class="ph"><span>Foto volgt: 3D-interieurontwerp</span></div><?php endif; ?></div>
          <h3 class="h3"><?php limitless_text( 'ontwerp_advies_en_ontwerp_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'ontwerp_advies_en_ontwerp_tekst_2' ); ?></p>
        </li>
        <li class="pcard" data-reveal>
          <div class="adv-cards__photo corners"><img loading="lazy" <?php limitless_image( 'ontwerp_advies_en_ontwerp_foto_3' ); ?>></div>
          <h3 class="h3"><?php limitless_text( 'ontwerp_advies_en_ontwerp_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'ontwerp_advies_en_ontwerp_tekst_3' ); ?></p>
        </li>
      </ul>
      <div class="carousel-ctrl" data-carousel-ctrl="advies">
        <button type="button" data-prev aria-label="Vorige"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Eerst zien */ ?>
  <section class="section section--dark sec-zien" aria-labelledby="zienTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:52.4%;width:52.5%;height:55.2%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-7.6%;width:54.5%;height:55.2%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:12.4%;width:42.5%;height:61.2%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-7.6%;width:32.5%;height:43.2%">
    </div>
    <div class="wrap">
      <div class="zien__head" data-reveal>
        <div>
          <p class="eyebrow"><?php limitless_text( 'ontwerp_eerst_zien_label' ); ?></p>
          <h2 class="h2" id="zienTitle"><?php limitless_title( 'ontwerp_eerst_zien_titel' ); ?><span class="accent">.</span></h2>
        </div>
        <p><?php limitless_text( 'ontwerp_eerst_zien_tekst' ); ?></p>
      </div>
      <div class="compare-frame corners" data-reveal>
        <div class="compare" data-compare>
          <img class="compare__photo" loading="lazy" <?php limitless_image( 'ontwerp_eerst_zien_foto' ); ?>>
          <div class="compare__render">
            <?php if ( limitless_has_image( 'ontwerp_eerst_zien_foto_2' ) ) : ?><img class="lim-photo" <?php limitless_image( 'ontwerp_eerst_zien_foto_2' ); ?> loading="lazy"><?php else : ?><div class="ph ph--dark"><span>Foto volgt: 3D-render van dezelfde ruimte</span></div><?php endif; ?>
          </div>
          <input class="compare__range" type="range" min="0" max="100" value="50" aria-label="Vergelijk de 3D-render met de foto van de afgewerkte ruimte">
          <span class="compare__handle" aria-hidden="true"><span class="compare__knob">↔</span></span>
        </div>
      </div>
    </div>
  </section>

  <?php /* Lichtplan */ ?>
  <section class="teaser teaser--lp" aria-labelledby="lpTitle">
    <img class="teaser__bg" loading="lazy" <?php limitless_image( 'ontwerp_lichtplan_foto' ); ?>>
    <div class="teaser__panel" data-reveal>
      <p class="eyebrow"><?php limitless_text( 'ontwerp_lichtplan_label' ); ?></p>
      <h2 class="h2" id="lpTitle"><?php limitless_title( 'ontwerp_lichtplan_titel' ); ?><span class="accent">.</span></h2>
      <p><?php limitless_text( 'ontwerp_lichtplan_tekst' ); ?></p>
    </div>
  </section>

  <?php /* Prijs */ ?>
  <section class="section section--light is-light section--raster sec-dprijs" aria-labelledby="prijsTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap dprijs">
      <h2 class="h2" id="prijsTitle" data-reveal><?php limitless_title( 'ontwerp_prijs_titel' ); ?></h2>
      <div class="dprijs__body" data-reveal>
        <p class="dprijs__sub"><?php limitless_text( 'ontwerp_prijs_tekst' ); ?></p>
        <p><?php limitless_text( 'ontwerp_prijs_tekst_2' ); ?></p>
      </div>
    </div>
  </section>

  <?php /* Veelgestelde vragen */ ?>
  <section class="section section--light is-light section--raster" aria-labelledby="faqTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap faq">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'ontwerp_veelgestelde_vragen_label' ); ?></p>
        <h2 class="h2" id="faqTitle"><?php limitless_text( 'ontwerp_veelgestelde_vragen_titel' ); ?><span class="accent">.</span></h2>
      </div>
      <div class="faq__list" data-reveal>
        <?php limitless_faq( 'ontwerp_veelgestelde_vragen_vragen' ); ?>
      </div>
    </div>
  </section>

  <?php limitless_showroom( 'ontwerp_showroomblok_titel' ); ?>

