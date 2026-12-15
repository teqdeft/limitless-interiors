<?php
/**
 * Werkwijze: the sections of the page. Texts and photos: inc/content/werkwijze.php (edited in WordPress).
 *
 * Generated from html-backup/werkwijze.html by design-data/tools/build-theme.js.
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
          <li aria-current="page"><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></li>
        </ol>
      </nav>
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'werkwijze_hero_titel' ); ?></h1>
      <p class="sp-hero__lead"><?php limitless_text( 'werkwijze_hero_tekst' ); ?></p>
      <div class="btn-row btn-row--stack">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
      </div>
      <?php limitless_rating(); ?>
    </div>
    <div class="sp-hero__photo">
      <img fetchpriority="high" <?php limitless_image( 'werkwijze_hero_foto' ); ?>>
    </div>
  </section>

  <?php /* Zes stappen */ ?>
  <section class="section section--light is-light section--raster section--ww" aria-labelledby="stepsTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap ww">
      <div class="ww__side">
        <p class="eyebrow"><?php limitless_text( 'werkwijze_zes_stappen_label' ); ?></p>
        <h2 class="h2" id="stepsTitle"><?php limitless_title( 'werkwijze_zes_stappen_titel' ); ?></h2>
        <nav class="ww__index" aria-label="De zes stappen">
          <ol>
            <li><a href="#stap-1" aria-current="step" data-ww-link><span class="ww__n">01</span><span><?php limitless_text( 'werkwijze_zes_stappen_tekst' ); ?></span></a></li>
            <li><a href="#stap-2" data-ww-link><span class="ww__n">02</span><span><?php limitless_text( 'werkwijze_zes_stappen_tekst_2' ); ?></span></a></li>
            <li><a href="#stap-3" data-ww-link><span class="ww__n">03</span><span><?php limitless_text( 'werkwijze_zes_stappen_tekst_3' ); ?></span></a></li>
            <li><a href="#stap-4" data-ww-link><span class="ww__n">04</span><span><?php limitless_text( 'werkwijze_zes_stappen_tekst_4' ); ?></span></a></li>
            <li><a href="#stap-5" data-ww-link><span class="ww__n">05</span><span><?php limitless_text( 'werkwijze_zes_stappen_tekst_5' ); ?></span></a></li>
            <li><a href="#stap-6" data-ww-link><span class="ww__n">06</span><span><?php limitless_text( 'werkwijze_zes_stappen_tekst_6' ); ?></span></a></li>
          </ol>
        </nav>
      </div>
      <div class="ww__main">
        <ol class="ww__cards" data-carousel="ww">
          <li class="wwc" id="stap-1" data-reveal>
            <img loading="lazy" <?php limitless_image( 'werkwijze_zes_stappen_foto' ); ?>>
            <div class="wwc__body">
              <h3><?php limitless_text( 'werkwijze_zes_stappen_kop' ); ?><span class="accent">.</span></h3>
              <div class="wwc__row">
                <span class="wwc__num">01</span>
                <div class="wwc__text">
                  <p><?php limitless_text( 'werkwijze_zes_stappen_tekst_7' ); ?></p>
                  <p class="wwc__pill"><?php limitless_text( 'werkwijze_zes_stappen_tekst_8' ); ?></p>
                  <p class="wwc__note"><?php limitless_text( 'werkwijze_zes_stappen_tekst_9' ); ?></p>
                </div>
              </div>
            </div>
          </li>
          <li class="wwc" id="stap-2" data-reveal>
            <img loading="lazy" <?php limitless_image( 'werkwijze_zes_stappen_foto_2' ); ?>>
            <div class="wwc__body">
              <h3><?php limitless_text( 'werkwijze_zes_stappen_kop_2' ); ?><span class="accent">.</span></h3>
              <div class="wwc__row">
                <span class="wwc__num">02</span>
                <div class="wwc__text">
                  <p><?php limitless_text( 'werkwijze_zes_stappen_tekst_10' ); ?></p>
                  <p class="wwc__pill"><?php limitless_text( 'werkwijze_zes_stappen_tekst_11' ); ?></p>
                  <p class="wwc__note"><?php limitless_text( 'werkwijze_zes_stappen_tekst_12' ); ?></p>
                </div>
              </div>
            </div>
          </li>
          <li class="wwc" id="stap-3" data-reveal>
            <img loading="lazy" <?php limitless_image( 'werkwijze_zes_stappen_foto_3' ); ?>>
            <div class="wwc__body">
              <h3><?php limitless_text( 'werkwijze_zes_stappen_kop_3' ); ?><span class="accent">.</span></h3>
              <div class="wwc__row">
                <span class="wwc__num">03</span>
                <div class="wwc__text">
                  <p><?php limitless_text( 'werkwijze_zes_stappen_tekst_13' ); ?></p>
                  <p class="wwc__pill wwc__pill--wij"><?php limitless_text( 'werkwijze_zes_stappen_tekst_14' ); ?></p>
                </div>
              </div>
            </div>
          </li>
          <li class="wwc" id="stap-4" data-reveal>
            <img loading="lazy" <?php limitless_image( 'werkwijze_zes_stappen_foto_4' ); ?>>
            <div class="wwc__body">
              <h3><?php limitless_text( 'werkwijze_zes_stappen_kop_4' ); ?><span class="accent">.</span></h3>
              <div class="wwc__row">
                <span class="wwc__num">04</span>
                <div class="wwc__text">
                  <p><?php limitless_text( 'werkwijze_zes_stappen_tekst_15' ); ?></p>
                  <p class="wwc__pill wwc__pill--wij"><?php limitless_text( 'werkwijze_zes_stappen_tekst_16' ); ?></p>
                  <p class="wwc__note"><?php limitless_text( 'werkwijze_zes_stappen_tekst_17' ); ?></p>
                </div>
              </div>
            </div>
          </li>
          <li class="wwc" id="stap-5" data-reveal>
            <img loading="lazy" <?php limitless_image( 'werkwijze_zes_stappen_foto_5' ); ?>>
            <div class="wwc__body">
              <h3><?php limitless_text( 'werkwijze_zes_stappen_kop_5' ); ?><span class="accent">.</span></h3>
              <div class="wwc__row">
                <span class="wwc__num">05</span>
                <div class="wwc__text">
                  <p><?php limitless_text( 'werkwijze_zes_stappen_tekst_18' ); ?></p>
                  <p class="wwc__pill wwc__pill--wij"><?php limitless_text( 'werkwijze_zes_stappen_tekst_19' ); ?></p>
                </div>
              </div>
            </div>
          </li>
          <li class="wwc" id="stap-6" data-reveal>
            <img loading="lazy" <?php limitless_image( 'werkwijze_zes_stappen_foto_6' ); ?>>
            <div class="wwc__body">
              <h3><?php limitless_text( 'werkwijze_zes_stappen_kop_6' ); ?><span class="accent">.</span></h3>
              <div class="wwc__row">
                <span class="wwc__num">06</span>
                <div class="wwc__text">
                  <p><?php limitless_text( 'werkwijze_zes_stappen_tekst_20' ); ?></p>
                  <p class="wwc__pill wwc__pill--wij"><?php limitless_text( 'werkwijze_zes_stappen_tekst_21' ); ?></p>
                  <p class="wwc__note"><?php limitless_text( 'werkwijze_zes_stappen_tekst_22' ); ?></p>
                </div>
              </div>
            </div>
          </li>
        </ol>
        <div class="carousel-ctrl" data-carousel-ctrl="ww">
          <button type="button" data-prev aria-label="Vorige stap"><span class="i i--prev" aria-hidden="true"></span></button>
          <div class="progress" aria-hidden="true"><span></span></div>
          <button type="button" data-next aria-label="Volgende stap"><span class="i i--next" aria-hidden="true"></span></button>
        </div>
      </div>
    </div>
  </section>

  <?php /* Foto */ ?>
  <div class="band-photo">
    <img loading="lazy" <?php limitless_image( 'werkwijze_foto_foto' ); ?>>
  </div>

  <?php /* Veelgestelde vragen */ ?>
  <section class="section section--light is-light section--raster" aria-labelledby="faqTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap faq">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'werkwijze_veelgestelde_vragen_label' ); ?></p>
        <h2 class="h2" id="faqTitle"><?php limitless_text( 'werkwijze_veelgestelde_vragen_titel' ); ?><span class="accent">.</span></h2>
      </div>
      <div class="faq__list" data-reveal>
        <?php limitless_faq( 'werkwijze_veelgestelde_vragen_vragen' ); ?>
      </div>
    </div>
  </section>

  <?php limitless_showroom( 'werkwijze_showroomblok_titel' ); ?>

