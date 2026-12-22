<?php
/**
 * Keukens: the sections of the page. Texts and photos: inc/content/keukens.php (edited in WordPress).
 *
 * Generated from html-backup/keukens.html by design-data/tools/build-theme.js.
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
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'keukens_hero_titel' ); ?><span class="accent">.</span></h1>
      <p class="sp-hero__lead"><?php limitless_text( 'keukens_hero_tekst' ); ?></p>
      <p class="badge"><span class="tick"><span class="i i--check" aria-hidden="true"></span></span><?php limitless_text( 'keukens_hero_tekst_2' ); ?></p>
      <div class="btn-row btn-row--stack">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
      </div>
      <?php limitless_rating(); ?>
    </div>
    <div class="sp-hero__photo">
      <img fetchpriority="high" <?php limitless_image( 'keukens_hero_foto' ); ?>>
    </div>
  </section>

  <?php /* Band */ ?>
  <div class="bands bands--one" aria-label="Kort over ons">
    <div class="band band--a">
      <ul class="band__track" data-marquee><?php limitless_band( limitless_site_rows( 'band' ) ); ?></ul>
    </div>
  </div>

  <?php /* Alles uit één hand */ ?>
  <section class="section section--dark" aria-labelledby="leverTitle">
    <div class="wrap split">
      <div class="split__photo corners" data-reveal>
        <img loading="lazy" <?php limitless_image( 'keukens_alles_uit_een_hand_foto' ); ?>>
      </div>
      <div class="split__body">
        <div data-reveal>
          <p class="eyebrow"><?php limitless_text( 'keukens_alles_uit_een_hand_label' ); ?></p>
          <h2 class="h2 mw-560" id="leverTitle"><?php limitless_title( 'keukens_alles_uit_een_hand_titel' ); ?><span class="accent">.</span></h2>
        </div>
        <p data-reveal><?php limitless_text( 'keukens_alles_uit_een_hand_tekst' ); ?></p>
        <ul class="feats" data-carousel="lever">
          <li>
            <span class="num-tag">01</span>
            <h3 class="h3"><?php limitless_text( 'keukens_alles_uit_een_hand_kop' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'keukens_alles_uit_een_hand_tekst_2' ); ?></p>
          </li>
          <li>
            <span class="num-tag">02</span>
            <h3 class="h3"><?php limitless_text( 'keukens_alles_uit_een_hand_kop_2' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'keukens_alles_uit_een_hand_tekst_3' ); ?></p>
          </li>
          <li>
            <span class="num-tag">03</span>
            <h3 class="h3"><?php limitless_text( 'keukens_alles_uit_een_hand_kop_3' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'keukens_alles_uit_een_hand_tekst_4' ); ?></p>
          </li>
          <li>
            <span class="num-tag">04</span>
            <h3 class="h3"><?php limitless_text( 'keukens_alles_uit_een_hand_kop_4' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'keukens_alles_uit_een_hand_tekst_5' ); ?></p>
          </li>
          <li>
            <span class="num-tag">05</span>
            <h3 class="h3"><?php limitless_text( 'keukens_alles_uit_een_hand_kop_5' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'keukens_alles_uit_een_hand_tekst_6' ); ?></p>
          </li>
          <li>
            <span class="num-tag">06</span>
            <h3 class="h3"><?php limitless_text( 'keukens_alles_uit_een_hand_kop_6' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'keukens_alles_uit_een_hand_tekst_7' ); ?></p>
          </li>
        </ul>
        <div class="carousel-ctrl" data-carousel-ctrl="lever">
          <button type="button" data-prev aria-label="Vorige"><span class="i i--prev" aria-hidden="true"></span></button>
          <div class="progress" aria-hidden="true"><span></span></div>
          <button type="button" data-next aria-label="Volgende"><span class="i i--next" aria-hidden="true"></span></button>
        </div>
      </div>
    </div>
  </section>

  <?php /* De keuzes die het verschil maken */ ?>
  <section class="section section--light is-light section--raster" aria-labelledby="keuzesTitle" style="--pb:16">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <div class="sp-head" data-reveal>
        <div>
          <p class="eyebrow"><?php limitless_text( 'keukens_de_keuzes_die_het_verschil_maken_label' ); ?></p>
          <h2 class="h2" id="keuzesTitle"><?php limitless_title( 'keukens_de_keuzes_die_het_verschil_maken_titel' ); ?><span class="accent">.</span></h2>
        </div>
        <p><?php limitless_text( 'keukens_de_keuzes_die_het_verschil_maken_tekst' ); ?></p>
      </div>
      <ul class="pcards" data-carousel="keuzes">
        <li class="pcard" data-reveal>
          <img loading="lazy" <?php limitless_image( 'keukens_de_keuzes_die_het_verschil_maken_foto' ); ?>>
          <h3 class="h3"><?php limitless_text( 'keukens_de_keuzes_die_het_verschil_maken_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'keukens_de_keuzes_die_het_verschil_maken_tekst_2' ); ?></p>
        </li>
        <li class="pcard" data-reveal>
          <img loading="lazy" <?php limitless_image( 'keukens_de_keuzes_die_het_verschil_maken_foto_2' ); ?>>
          <h3 class="h3"><?php limitless_text( 'keukens_de_keuzes_die_het_verschil_maken_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'keukens_de_keuzes_die_het_verschil_maken_tekst_3' ); ?></p>
        </li>
        <li class="pcard" data-reveal>
          <img loading="lazy" <?php limitless_image( 'keukens_de_keuzes_die_het_verschil_maken_foto_3' ); ?>>
          <h3 class="h3"><?php limitless_text( 'keukens_de_keuzes_die_het_verschil_maken_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'keukens_de_keuzes_die_het_verschil_maken_tekst_4' ); ?></p>
        </li>
      </ul>
      <div class="carousel-ctrl" data-carousel-ctrl="keuzes">
        <button type="button" data-prev aria-label="Vorige"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Stijlen */ ?>
  <section class="section section--bark" aria-labelledby="stijlTitle" style="--pb:26">
    <div class="wrap wrap--wide">
      <div class="sp-head" data-reveal>
        <div>
          <p class="eyebrow"><?php limitless_text( 'keukens_stijlen_label' ); ?></p>
          <h2 class="h2" id="stijlTitle"><?php limitless_title( 'keukens_stijlen_titel' ); ?></h2>
        </div>
        <p><?php limitless_text( 'keukens_stijlen_tekst' ); ?></p>
      </div>
      <ul class="scards" data-carousel="stijl">
        <li class="scard corners" data-reveal>
          <div class="scard__in">
            <img loading="lazy" <?php limitless_image( 'keukens_stijlen_foto' ); ?>>
            <h3><?php limitless_text( 'keukens_stijlen_kop' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'keukens_stijlen_tekst_2' ); ?></p>
          </div>
        </li>
        <li class="scard corners" data-reveal>
          <div class="scard__in">
            <img loading="lazy" <?php limitless_image( 'keukens_stijlen_foto_2' ); ?>>
            <h3><?php limitless_text( 'keukens_stijlen_kop_2' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'keukens_stijlen_tekst_3' ); ?></p>
          </div>
        </li>
        <li class="scard corners" data-reveal>
          <div class="scard__in">
            <img loading="lazy" <?php limitless_image( 'keukens_stijlen_foto_3' ); ?>>
            <h3><?php limitless_text( 'keukens_stijlen_kop_3' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'keukens_stijlen_tekst_4' ); ?></p>
          </div>
        </li>
      </ul>
      <div class="carousel-ctrl" data-carousel-ctrl="stijl">
        <button type="button" data-prev aria-label="Vorige stijl"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende stijl"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Febal Casa */ ?>
  <section class="section section--dark section--compact" aria-labelledby="febalTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:51.08%;width:52.5%;height:57.85%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-8.92%;width:54.5%;height:57.85%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:11.07%;width:42.5%;height:63.85%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-8.92%;width:32.5%;height:45.85%">
    </div>
    <div class="wrap split split--center" style="--split-photo:calc(46.7% - 12 * var(--fl));--split-ratio:610.6/763.2;--split-ratio-m:342/267">
      <div class="split__photo corners" data-reveal>
        <img loading="lazy" <?php limitless_image( 'keukens_febal_casa_foto' ); ?>>
      </div>
      <div class="split__body">
        <div data-reveal>
          <p class="eyebrow"><?php limitless_text( 'keukens_febal_casa_label' ); ?></p>
          <h2 class="h2" id="febalTitle"><?php limitless_title( 'keukens_febal_casa_titel' ); ?></h2>
        </div>
        <p class="sub" data-reveal><?php limitless_text( 'keukens_febal_casa_tekst' ); ?></p>
        <ol class="numlist">
          <li data-reveal>
            <span class="num-tag">01</span>
            <div>
              <h3><?php limitless_text( 'keukens_febal_casa_kop' ); ?></h3>
              <p><?php limitless_text( 'keukens_febal_casa_tekst_2' ); ?></p>
            </div>
          </li>
          <li data-reveal>
            <span class="num-tag">02</span>
            <div>
              <h3><?php limitless_text( 'keukens_febal_casa_kop_2' ); ?></h3>
              <p><?php limitless_text( 'keukens_febal_casa_tekst_3' ); ?></p>
            </div>
          </li>
          <li data-reveal>
            <span class="num-tag">03</span>
            <div>
              <h3><?php limitless_text( 'keukens_febal_casa_kop_3' ); ?></h3>
              <p><?php limitless_text( 'keukens_febal_casa_tekst_4' ); ?></p>
            </div>
          </li>
        </ol>
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
      </div>
    </div>
  </section>

  <?php /* Apparatuur */ ?>
  <section class="section section--light is-light section--raster section--compact" aria-labelledby="appTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'keukens_apparatuur_label' ); ?></p>
        <h2 class="h2" id="appTitle"><?php limitless_title( 'keukens_apparatuur_titel' ); ?></h2>
      </div>
      <ul class="brands" data-reveal><?php limitless_logos( 'keukens_logos', 'large' ); ?></ul>
    </div>
  </section>

  <?php /* Prijs */ ?>
  <section class="section section--dark" aria-labelledby="prijsTitle">
    <div class="glows" aria-hidden="true" style="opacity:.7">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:47.22%;width:52.5%;height:65.56%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-12.78%;width:54.5%;height:65.56%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:7.23%;width:42.5%;height:71.55%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-12.78%;width:32.5%;height:53.55%">
    </div>
    <div class="wrap price">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'keukens_prijs_label' ); ?></p>
        <h2 class="h2" id="prijsTitle"><?php limitless_title( 'keukens_prijs_titel' ); ?></h2>
        <p class="price__range">
          <span class="price__amount"><small>€</small><?php limitless_text( 'keukens_prijs_tekst' ); ?></span>
          <span class="price__to"><?php limitless_text( 'keukens_prijs_tekst_2' ); ?></span>
          <span class="price__amount"><small>€</small><?php limitless_text( 'keukens_prijs_tekst_3' ); ?></span>
        </p>
      </div>
      <div class="price__grid" data-reveal>
        <div>
          <p class="price__label"><?php limitless_text( 'keukens_prijs_tekst_4' ); ?></p>
          <p><?php limitless_text( 'keukens_prijs_tekst_5' ); ?></p>
        </div>
        <div class="price__side">
          <ul class="tags" aria-label="Waar de prijs van afhangt"><?php foreach ( limitless_rows( 'keukens_prijs_lijst' ) as $text ) : ?><li><?php echo esc_html( $text ); ?></li><?php endforeach; ?></ul>
          <p class="check-line"><span class="tick"><span class="i i--check" aria-hidden="true"></span></span><?php limitless_text( 'keukens_prijs_tekst_6' ); ?></p>
          <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        </div>
      </div>
    </div>
  </section>

  <?php /* Zo gaat het */ ?>
  <section class="section section--warm" aria-labelledby="stepsTitle" style="--pb:-9">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w1.svg' ) ); ?>" alt="" style="left:-4.86%;top:-10.05%;width:41.72%;height:80.11%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w2.svg' ) ); ?>" alt="" style="left:25.14%;top:-0.06%;width:47.72%;height:100.11%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w3.svg' ) ); ?>" alt="" style="left:57.14%;top:-10.05%;width:45.72%;height:70.11%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w4.svg' ) ); ?>" alt="" style="left:73.14%;top:34.94%;width:31.72%;height:75.11%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w5.svg' ) ); ?>" alt="" style="left:3.14%;top:44.95%;width:43.72%;height:65.12%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w6.svg' ) ); ?>" alt="" style="left:41.14%;top:-10.05%;width:35.72%;height:55.11%">
    </div>
    <div class="wrap">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'keukens_zo_gaat_het_label' ); ?></p>
        <h2 class="h2 mw-880" id="stepsTitle"><?php limitless_title( 'keukens_zo_gaat_het_titel' ); ?></h2>
      </div>
      <ol class="steps steps--5" data-carousel="steps">
        <li class="step" data-reveal>
          <span class="step__num">01</span>
          <h3 class="h3"><?php limitless_text( 'keukens_zo_gaat_het_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'keukens_zo_gaat_het_tekst' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">02</span>
          <h3 class="h3"><?php limitless_text( 'keukens_zo_gaat_het_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'keukens_zo_gaat_het_tekst_2' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">03</span>
          <h3 class="h3"><?php limitless_text( 'keukens_zo_gaat_het_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'keukens_zo_gaat_het_tekst_3' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">04</span>
          <h3 class="h3"><?php limitless_text( 'keukens_zo_gaat_het_kop_4' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'keukens_zo_gaat_het_tekst_4' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">05</span>
          <h3 class="h3"><?php limitless_text( 'keukens_zo_gaat_het_kop_5' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'keukens_zo_gaat_het_tekst_5' ); ?></p>
        </li>
      </ol>
      <div class="carousel-ctrl" data-carousel-ctrl="steps">
        <button type="button" data-prev aria-label="Vorige stap"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende stap"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Uit de praktijk */ ?>
  <section class="teaser" aria-labelledby="teaserTitle" data-gallery>
    <?php limitless_thumb_main( 'keukens_praktijk_fotos' ); ?>
    <div class="teaser__panel" data-reveal>
      <p class="eyebrow"><?php limitless_text( 'keukens_uit_de_praktijk_label' ); ?></p>
      <h2 class="h2" id="teaserTitle"><?php limitless_title( 'keukens_uit_de_praktijk_titel' ); ?></h2>
      <p><?php limitless_text( 'keukens_uit_de_praktijk_tekst' ); ?></p>
      <a class="text-link" href="<?php echo esc_url( limitless_url( 'projecten' ) ); ?>"><?php limitless_text( 'keukens_uit_de_praktijk_link' ); ?></a>
      <div class="thumbs" role="group" aria-label="Foto's van dit project"><?php limitless_thumbs( 'keukens_praktijk_fotos' ); ?></div>
    </div>
  </section>

  <?php /* Veelgestelde vragen */ ?>
  <section class="section section--light is-light section--raster" aria-labelledby="faqTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap faq">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'keukens_veelgestelde_vragen_label' ); ?></p>
        <h2 class="h2" id="faqTitle"><?php limitless_text( 'keukens_veelgestelde_vragen_titel' ); ?><span class="accent">.</span></h2>
      </div>
      <div class="faq__list" data-reveal>
        <?php limitless_faq( 'keukens_veelgestelde_vragen_vragen' ); ?>
      </div>
    </div>
  </section>

  <?php limitless_showroom( 'keukens_showroomblok_titel' ); ?>

