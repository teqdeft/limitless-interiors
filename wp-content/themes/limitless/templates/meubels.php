<?php
/**
 * Meubels, accessoires en raamdecoratie: the sections of the page. Texts and photos: inc/content/meubels.php (edited in WordPress).
 *
 * Generated from html-backup/meubels-accessoires-raamdecoratie.html by design-data/tools/build-theme.js.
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
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'meubels_hero_titel' ); ?></h1>
      <p class="sp-hero__lead"><?php limitless_text( 'meubels_hero_tekst' ); ?></p>
      <div class="btn-row btn-row--stack">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
      </div>
      <?php limitless_rating(); ?>
    </div>
    <div class="sp-hero__photo">
      <img fetchpriority="high" <?php limitless_image( 'meubels_hero_foto' ); ?>>
    </div>
  </section>

  <?php /* Band */ ?>
  <div class="bands bands--one" aria-label="Kort over ons">
    <div class="band band--a">
      <ul class="band__track" data-marquee><?php limitless_band( limitless_site_rows( 'band' ) ); ?></ul>
    </div>
  </div>

  <div class="anchored">
    <?php /* Op deze pagina */ ?>
    <nav class="anchors" aria-label="Op deze pagina" data-anchors>
      <ul class="anchors__list">
        <li><a href="#raamdecoratie"><?php limitless_text( 'meubels_op_deze_pagina_link' ); ?></a></li>
        <li><a href="#meubels"><?php limitless_text( 'meubels_op_deze_pagina_link_2' ); ?></a></li>
        <li><a href="#accessoires"><?php limitless_text( 'meubels_op_deze_pagina_link_3' ); ?></a></li>
      </ul>
    </nav>

    <?php /* Raamdecoratie */ ?>
    <section class="section section--light is-light section--raster sec-raam" id="raamdecoratie" aria-labelledby="raamTitle">
      <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
      <div class="wrap">
        <div class="split raam-split" style="--split-photo:37.5%;--split-ratio:490.3/535.4;--split-ratio-m:342/373">
          <div class="split__photo corners" data-reveal>
            <img loading="lazy" <?php limitless_image( 'meubels_raamdecoratie_foto' ); ?>>
          </div>
          <div class="split__body">
            <div data-reveal>
              <p class="eyebrow"><?php limitless_text( 'meubels_raamdecoratie_label' ); ?></p>
              <h2 class="h2" id="raamTitle"><?php limitless_text( 'meubels_raamdecoratie_titel' ); ?><br class="br-md"> <?php limitless_text( 'meubels_raamdecoratie_titel_2' ); ?> <span class="accent"><?php limitless_text( 'meubels_raamdecoratie_tekst' ); ?></span> <?php limitless_text( 'meubels_raamdecoratie_titel_3' ); ?><span class="accent">.</span></h2>
            </div>
            <p data-reveal><?php limitless_text( 'meubels_raamdecoratie_tekst_2' ); ?></p>
            <ol class="numgrid" data-reveal>
              <li><?php limitless_text( 'meubels_raamdecoratie_punt' ); ?></li>
              <li><?php limitless_text( 'meubels_raamdecoratie_punt_2' ); ?></li>
              <li><?php limitless_text( 'meubels_raamdecoratie_punt_3' ); ?></li>
              <li><?php limitless_text( 'meubels_raamdecoratie_punt_4' ); ?></li>
              <li><?php limitless_text( 'meubels_raamdecoratie_punt_5' ); ?></li>
              <li><?php limitless_text( 'meubels_raamdecoratie_punt_6' ); ?></li>
            </ol>
          </div>
        </div>

        <p class="brands-label" id="raamMerken"><?php limitless_text( 'meubels_raamdecoratie_tekst_3' ); ?></p>
        <ul class="brands brands--sm" aria-labelledby="raamMerken" data-reveal><?php limitless_logos( 'meubels_logos', 'small' ); ?></ul>
      </div>
    </section>

    <?php /* Meubels */ ?>
    <section class="section section--dark sec-meub" id="meubels" aria-labelledby="meubTitle">
      <div class="glows" aria-hidden="true">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:50.67%;width:52.5%;height:58.66%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-9.33%;width:54.5%;height:58.66%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:10.67%;width:42.5%;height:64.66%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-9.33%;width:32.5%;height:46.66%">
      </div>
      <div class="wrap meub">
        <div class="meub__text">
          <div data-reveal>
            <p class="eyebrow"><?php limitless_text( 'meubels_meubels_label' ); ?></p>
            <h2 class="h2" id="meubTitle"><?php limitless_title( 'meubels_meubels_titel' ); ?><span class="accent">.</span></h2>
          </div>
          <p data-reveal><?php limitless_text( 'meubels_meubels_tekst' ); ?></p>
          <p class="sqm" data-reveal><span class="sqm__num"><?php limitless_text( 'meubels_meubels_tekst_2' ); ?></span><span class="sqm__unit"><?php limitless_text( 'meubels_meubels_tekst_3' ); ?></span><span class="sqm__en"><?php limitless_text( 'meubels_meubels_tekst_4' ); ?></span><span class="sqm__num"><?php limitless_text( 'meubels_meubels_tekst_5' ); ?></span><span class="sqm__unit"><?php limitless_text( 'meubels_meubels_tekst_6' ); ?></span></p>
        </div>
        <div class="meub__photo corners" data-reveal>
          <img loading="lazy" <?php limitless_image( 'meubels_meubels_foto' ); ?>>
        </div>
      </div>
    </section>

    <?php /* Foto */ ?>
    <figure class="band-photo">
      <img loading="lazy" <?php limitless_image( 'meubels_foto_foto' ); ?>>
    </figure>

    <?php /* Accessoires */ ?>
    <section class="section section--light is-light section--raster sec-acc" id="accessoires" aria-labelledby="accTitle">
      <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
      <div class="wrap acc">
        <div class="acc__text">
          <div data-reveal>
            <p class="eyebrow"><?php limitless_text( 'meubels_accessoires_label' ); ?></p>
            <h2 class="h2" id="accTitle"><?php limitless_title( 'meubels_accessoires_titel' ); ?><span class="accent">.</span></h2>
          </div>
          <p class="acc__lead" data-reveal><?php limitless_text( 'meubels_accessoires_tekst' ); ?></p>
          <p class="acc__label" id="accLijst" data-reveal><?php limitless_text( 'meubels_accessoires_tekst_2' ); ?></p>
          <ul class="pluslist" aria-labelledby="accLijst" data-reveal>
            <li><?php limitless_text( 'meubels_accessoires_punt' ); ?></li>
            <li><?php limitless_text( 'meubels_accessoires_punt_2' ); ?></li>
            <li><?php limitless_text( 'meubels_accessoires_punt_3' ); ?></li>
            <li><?php limitless_text( 'meubels_accessoires_punt_4' ); ?></li>
            <li><?php limitless_text( 'meubels_accessoires_punt_5' ); ?></li>
          </ul>
        </div>
        <div class="acc__photos">
          <div class="acc__photo acc__photo--main corners" data-reveal>
            <img loading="lazy" <?php limitless_image( 'meubels_accessoires_foto' ); ?>>
          </div>
          <div class="acc__photo corners" data-reveal>
            <img loading="lazy" <?php limitless_image( 'meubels_accessoires_foto_2' ); ?>>
          </div>
          <div class="acc__photo corners" data-reveal>
            <img loading="lazy" <?php limitless_image( 'meubels_accessoires_foto_3' ); ?>>
          </div>
        </div>
      </div>
    </section>

    <?php /* Veelgestelde vragen */ ?>
    <section class="section section--light is-light section--raster" id="vragen" aria-labelledby="faqTitle">
      <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
      <div class="wrap faq">
        <div data-reveal>
          <p class="eyebrow"><?php limitless_text( 'meubels_veelgestelde_vragen_label' ); ?></p>
          <h2 class="h2" id="faqTitle"><?php limitless_text( 'meubels_veelgestelde_vragen_titel' ); ?><span class="accent">.</span></h2>
        </div>
        <div class="faq__list" data-reveal>
        <?php limitless_faq( 'meubels_veelgestelde_vragen_vragen' ); ?>
      </div>
      </div>
    </section>
  </div>

  <?php limitless_showroom( 'meubels_showroomblok_titel' ); ?>

