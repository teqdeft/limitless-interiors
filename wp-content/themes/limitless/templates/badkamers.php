<?php
/**
 * Badkamers: the sections of the page. Texts and photos: inc/content/badkamers.php (edited in WordPress).
 *
 * Generated from html-backup/badkamers.html by design-data/tools/build-theme.js.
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
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'badkamers_hero_titel' ); ?><span class="accent">.</span></h1>
      <p class="sp-hero__lead"><?php limitless_text( 'badkamers_hero_tekst' ); ?></p>
      <p class="badge"><span class="tick"><span class="i i--check" aria-hidden="true"></span></span><?php limitless_text( 'badkamers_hero_tekst_2' ); ?></p>
      <div class="btn-row btn-row--stack">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
      </div>
      <?php limitless_rating(); ?>
    </div>
    <div class="sp-hero__photo">
      <?php if ( limitless_has_image( 'badkamers_hero_foto' ) ) : ?><img class="lim-photo" <?php limitless_image( 'badkamers_hero_foto' ); ?> loading="lazy"><?php else : ?><div class="ph ph--dark"><span>Foto volgt: badkamer uit eigen project</span></div><?php endif; ?>
    </div>
  </section>

  <?php /* Band */ ?>
  <div class="bands bands--one" aria-label="Kort over ons">
    <div class="band band--a">
      <ul class="band__track" data-marquee><?php limitless_band( limitless_site_rows( 'band' ) ); ?></ul>
    </div>
  </div>

  <?php /* Wat we leveren */ ?>
  <section class="section section--light is-light section--raster sec-lever" aria-labelledby="leverTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <h2 class="h2" id="leverTitle" data-reveal><?php limitless_title( 'badkamers_wat_we_leveren_titel' ); ?></h2>
      <ul class="wlist" data-carousel="lever">
        <li data-reveal>
          <span class="wlist__num">01</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_wat_we_leveren_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_wat_we_leveren_tekst' ); ?></p>
        </li>
        <li data-reveal>
          <span class="wlist__num">02</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_wat_we_leveren_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_wat_we_leveren_tekst_2' ); ?></p>
        </li>
        <li data-reveal>
          <span class="wlist__num">03</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_wat_we_leveren_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_wat_we_leveren_tekst_3' ); ?></p>
        </li>
        <li data-reveal>
          <span class="wlist__num">04</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_wat_we_leveren_kop_4' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_wat_we_leveren_tekst_4' ); ?></p>
        </li>
        <li data-reveal>
          <span class="wlist__num">05</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_wat_we_leveren_kop_5' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_wat_we_leveren_tekst_5' ); ?></p>
        </li>
        <li data-reveal>
          <span class="wlist__num">06</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_wat_we_leveren_kop_6' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_wat_we_leveren_tekst_6' ); ?></p>
        </li>
      </ul>
      <div class="carousel-ctrl" data-carousel-ctrl="lever">
        <button type="button" data-prev aria-label="Vorige"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Foto */ ?>
  <div class="band-photo<?php echo limitless_has_image( 'badkamers_foto_foto' ) ? '' : ' band-photo--ph'; ?>"><?php if ( limitless_has_image( 'badkamers_foto_foto' ) ) : ?><img class="lim-photo" <?php limitless_image( 'badkamers_foto_foto' ); ?> loading="lazy"><?php else : ?>
    <span>Foto volgt: badkamer uit eigen project, liggend</span>
  <?php endif; ?></div>

  <?php /* Zo gaat het */ ?>
  <section class="section section--warm sec-steps" aria-labelledby="stepsTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w1.svg' ) ); ?>" alt="" style="left:-4.86%;top:-8.37%;width:41.72%;height:76.75%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w2.svg' ) ); ?>" alt="" style="left:25.14%;top:1.63%;width:47.72%;height:96.75%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w3.svg' ) ); ?>" alt="" style="left:57.14%;top:-8.37%;width:45.72%;height:66.75%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w4.svg' ) ); ?>" alt="" style="left:73.14%;top:36.63%;width:31.72%;height:71.75%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w5.svg' ) ); ?>" alt="" style="left:3.14%;top:46.63%;width:43.72%;height:61.75%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w6.svg' ) ); ?>" alt="" style="left:41.14%;top:-8.37%;width:35.72%;height:51.75%">
    </div>
    <div class="wrap">
      <h2 class="h2" id="stepsTitle" data-reveal><?php limitless_title( 'badkamers_zo_gaat_het_titel' ); ?><span class="accent">.</span></h2>
      <ol class="steps steps--5" data-carousel="steps">
        <li class="step" data-reveal>
          <span class="step__num">01</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_zo_gaat_het_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_zo_gaat_het_tekst' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">02</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_zo_gaat_het_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_zo_gaat_het_tekst_2' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">03</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_zo_gaat_het_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_zo_gaat_het_tekst_3' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">04</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_zo_gaat_het_kop_4' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_zo_gaat_het_tekst_4' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">05</span>
          <h3 class="h3"><?php limitless_text( 'badkamers_zo_gaat_het_kop_5' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'badkamers_zo_gaat_het_tekst_5' ); ?></p>
        </li>
      </ol>
      <div class="carousel-ctrl" data-carousel-ctrl="steps">
        <button type="button" data-prev aria-label="Vorige stap"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende stap"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Prijs */ ?>
  <section class="section section--light is-light section--raster sec-bprijs" aria-labelledby="prijsTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <div data-reveal>
        <h2 class="h2" id="prijsTitle"><?php limitless_title( 'badkamers_prijs_titel' ); ?></h2>
        <p class="bprijs__sub"><?php limitless_title( 'badkamers_prijs_tekst' ); ?></p>
      </div>
      <div class="bprijs__cols" data-reveal>
        <p><?php limitless_text( 'badkamers_prijs_tekst_2' ); ?></p>
        <p><?php limitless_text( 'badkamers_prijs_tekst_3' ); ?></p>
      </div>
    </div>
  </section>

  <?php /* Veelgestelde vragen */ ?>
  <section class="section section--light is-light section--raster" aria-labelledby="faqTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap faq">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'badkamers_veelgestelde_vragen_label' ); ?></p>
        <h2 class="h2" id="faqTitle"><?php limitless_text( 'badkamers_veelgestelde_vragen_titel' ); ?><span class="accent">.</span></h2>
      </div>
      <div class="faq__list" data-reveal>
        <?php limitless_faq( 'badkamers_veelgestelde_vragen_vragen' ); ?>
      </div>
    </div>
  </section>

  <?php limitless_showroom( 'badkamers_showroomblok_titel' ); ?>

