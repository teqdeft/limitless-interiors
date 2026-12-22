<?php
/**
 * Kasten op maat: the sections of the page. Texts and photos: inc/content/kasten.php (edited in WordPress).
 *
 * Generated from html-backup/kasten-op-maat.html by design-data/tools/build-theme.js.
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
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'kasten_hero_titel' ); ?><span class="accent">.</span></h1>
      <p class="sp-hero__lead"><?php limitless_text( 'kasten_hero_tekst' ); ?></p>
      <div class="btn-row btn-row--stack">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
      </div>
      <?php limitless_rating(); ?>
    </div>
    <div class="sp-hero__photo">
      <img fetchpriority="high" <?php limitless_image( 'kasten_hero_foto' ); ?>>
    </div>
  </section>

  <?php /* Band */ ?>
  <div class="bands bands--one" aria-label="Kort over ons">
    <div class="band band--a">
      <ul class="band__track" data-marquee><?php limitless_band( limitless_site_rows( 'band' ) ); ?></ul>
    </div>
  </div>

  <?php /* Welke kast zoek je? */ ?>
  <section class="section section--light is-light section--raster" aria-labelledby="kastTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <h2 class="h2" id="kastTitle" data-reveal><?php limitless_title( 'kasten_welke_kast_zoek_je_titel' ); ?></h2>
      <ul class="pcards pcards--4" data-carousel="kasten">
        <li class="pcard" data-reveal>
          <div class="pcard__photo corners"><img loading="lazy" <?php limitless_image( 'kasten_welke_kast_zoek_je_foto' ); ?>></div>
          <h3 class="h3"><?php limitless_text( 'kasten_welke_kast_zoek_je_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'kasten_welke_kast_zoek_je_tekst' ); ?></p>
        </li>
        <li class="pcard" data-reveal>
          <div class="pcard__photo corners"><img loading="lazy" <?php limitless_image( 'kasten_welke_kast_zoek_je_foto_2' ); ?>></div>
          <h3 class="h3"><?php limitless_text( 'kasten_welke_kast_zoek_je_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'kasten_welke_kast_zoek_je_tekst_2' ); ?></p>
        </li>
        <li class="pcard" data-reveal>
          <div class="pcard__photo corners"><img loading="lazy" <?php limitless_image( 'kasten_welke_kast_zoek_je_foto_3' ); ?>></div>
          <h3 class="h3"><?php limitless_text( 'kasten_welke_kast_zoek_je_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'kasten_welke_kast_zoek_je_tekst_3' ); ?></p>
        </li>
        <li class="pcard" data-reveal>
          <div class="pcard__photo corners"><img loading="lazy" <?php limitless_image( 'kasten_welke_kast_zoek_je_foto_4' ); ?>></div>
          <h3 class="h3"><?php limitless_text( 'kasten_welke_kast_zoek_je_kop_4' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'kasten_welke_kast_zoek_je_tekst_4' ); ?></p>
        </li>
      </ul>
      <div class="carousel-ctrl" data-carousel-ctrl="kasten">
        <button type="button" data-prev aria-label="Vorige"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Waar het verschil zit */ ?>
  <section class="section section--dark section--vs" aria-labelledby="vsTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:51.82%;width:52.5%;height:56.36%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-8.18%;width:54.5%;height:56.36%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:11.82%;width:42.5%;height:62.36%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-8.18%;width:32.5%;height:44.36%">
    </div>
    <div class="wrap vs">
      <div class="vs__intro" data-reveal>
        <p class="eyebrow"><?php limitless_text( 'kasten_waar_het_verschil_zit_label' ); ?></p>
        <h2 class="h2" id="vsTitle"><?php limitless_title( 'kasten_waar_het_verschil_zit_titel' ); ?><span class="accent">.</span></h2>
        <p class="vs__lead"><?php limitless_text( 'kasten_waar_het_verschil_zit_tekst' ); ?></p>
        <p class="vs__fig"><span class="vs__num"><?php limitless_text( 'kasten_waar_het_verschil_zit_tekst_2' ); ?></span> <span class="vs__unit"><?php limitless_text( 'kasten_waar_het_verschil_zit_tekst_3' ); ?></span></p>
        <p class="vs__cap"><?php limitless_text( 'kasten_waar_het_verschil_zit_tekst_4' ); ?></p>
      </div>
      <ol class="vs__list" data-reveal>
        <li>
          <span class="num-tag">01</span>
          <div>
            <h3 class="h3"><?php limitless_text( 'kasten_waar_het_verschil_zit_kop' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'kasten_waar_het_verschil_zit_tekst_5' ); ?></p>
          </div>
        </li>
        <li>
          <span class="num-tag">02</span>
          <div>
            <h3 class="h3"><?php limitless_text( 'kasten_waar_het_verschil_zit_kop_2' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'kasten_waar_het_verschil_zit_tekst_6' ); ?></p>
          </div>
        </li>
        <li>
          <span class="num-tag">03</span>
          <div>
            <h3 class="h3"><?php limitless_text( 'kasten_waar_het_verschil_zit_kop_3' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'kasten_waar_het_verschil_zit_tekst_7' ); ?></p>
          </div>
        </li>
        <li>
          <span class="num-tag">04</span>
          <div>
            <h3 class="h3"><?php limitless_text( 'kasten_waar_het_verschil_zit_kop_4' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'kasten_waar_het_verschil_zit_tekst_8' ); ?></p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <?php /* Fotoband */ ?>
  <div class="band-photo" data-reveal>
    <img loading="lazy" <?php limitless_image( 'kasten_fotoband_foto' ); ?>>
  </div>

  <?php /* Prijs */ ?>
  <section class="section section--light is-light section--raster section--kprijs" aria-labelledby="prijsTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap kprijs">
      <div class="kprijs__text" data-reveal>
        <p class="eyebrow"><?php limitless_text( 'kasten_prijs_label' ); ?></p>
        <h2 class="h2" id="prijsTitle"><?php limitless_title( 'kasten_prijs_titel' ); ?></h2>
        <p><?php limitless_text( 'kasten_prijs_tekst' ); ?></p>
      </div>
      <ol class="factors" data-reveal>
        <li><span class="num-tag">01</span><h3 class="factors__title"><?php limitless_text( 'kasten_prijs_kop' ); ?></h3></li>
        <li><span class="num-tag">02</span><h3 class="factors__title"><?php limitless_text( 'kasten_prijs_kop_2' ); ?></h3></li>
        <li><span class="num-tag">03</span><h3 class="factors__title"><?php limitless_text( 'kasten_prijs_kop_3' ); ?></h3><p><?php limitless_text( 'kasten_prijs_tekst_2' ); ?></p></li>
        <li><span class="num-tag">04</span><h3 class="factors__title"><?php limitless_text( 'kasten_prijs_kop_4' ); ?></h3><p><?php limitless_text( 'kasten_prijs_tekst_3' ); ?></p></li>
      </ol>
    </div>
  </section>

  <?php /* Zo gaat het */ ?>
  <section class="section section--warm" aria-labelledby="stepsTitle" style="--pb:-7">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w1.svg' ) ); ?>" alt="" style="left:-4.86%;top:-10.64%;width:41.72%;height:81.27%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w2.svg' ) ); ?>" alt="" style="left:25.14%;top:-0.64%;width:47.72%;height:101.28%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w3.svg' ) ); ?>" alt="" style="left:57.14%;top:-10.64%;width:45.72%;height:71.27%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w4.svg' ) ); ?>" alt="" style="left:73.14%;top:34.37%;width:31.72%;height:76.27%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w5.svg' ) ); ?>" alt="" style="left:3.14%;top:44.36%;width:43.72%;height:66.27%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w6.svg' ) ); ?>" alt="" style="left:41.14%;top:-10.64%;width:35.72%;height:56.27%">
    </div>
    <div class="wrap">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'kasten_zo_gaat_het_label' ); ?></p>
        <h2 class="h2" id="stepsTitle"><?php limitless_title( 'kasten_zo_gaat_het_titel' ); ?></h2>
      </div>
      <ol class="steps steps--5" data-carousel="steps">
        <li class="step" data-reveal>
          <span class="step__num">01</span>
          <h3 class="h3"><?php limitless_text( 'kasten_zo_gaat_het_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'kasten_zo_gaat_het_tekst' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">02</span>
          <h3 class="h3"><?php limitless_text( 'kasten_zo_gaat_het_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'kasten_zo_gaat_het_tekst_2' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">03</span>
          <h3 class="h3"><?php limitless_text( 'kasten_zo_gaat_het_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'kasten_zo_gaat_het_tekst_3' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">04</span>
          <h3 class="h3"><?php limitless_text( 'kasten_zo_gaat_het_kop_4' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'kasten_zo_gaat_het_tekst_4' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">05</span>
          <h3 class="h3"><?php limitless_text( 'kasten_zo_gaat_het_kop_5' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'kasten_zo_gaat_het_tekst_5' ); ?></p>
        </li>
      </ol>
      <div class="carousel-ctrl" data-carousel-ctrl="steps">
        <button type="button" data-prev aria-label="Vorige stap"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende stap"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Uit de praktijk: Utrecht */ ?>
  <section class="section section--dark section--pblok" aria-labelledby="utrTitle">
    <div class="wrap pblok">
      <div class="pblok__text" data-reveal>
        <p class="eyebrow"><?php limitless_text( 'kasten_uit_de_praktijk_utrecht_label' ); ?></p>
        <h2 class="h2" id="utrTitle"><?php limitless_title( 'kasten_uit_de_praktijk_utrecht_titel' ); ?></h2>
        <p class="pblok__lead"><?php limitless_text( 'kasten_uit_de_praktijk_utrecht_tekst' ); ?></p>
        <dl class="pblok__facts">
          <div><dt><?php limitless_text( 'kasten_uit_de_praktijk_utrecht_kenmerk' ); ?></dt><dd><?php limitless_text( 'kasten_uit_de_praktijk_utrecht_waarde' ); ?></dd></div>
          <div><dt><?php limitless_text( 'kasten_uit_de_praktijk_utrecht_kenmerk_2' ); ?></dt><dd><?php limitless_text( 'kasten_uit_de_praktijk_utrecht_waarde_2' ); ?></dd></div>
          <div><dt><?php limitless_text( 'kasten_uit_de_praktijk_utrecht_kenmerk_3' ); ?></dt><dd><?php limitless_text( 'kasten_uit_de_praktijk_utrecht_waarde_3' ); ?></dd></div>
        </dl>
        <a class="btn btn--outline" href="<?php echo esc_url( limitless_project_url( 'nieuwbouwwoning-utrecht' ) ); ?>"><?php limitless_text( 'kasten_uit_de_praktijk_utrecht_knop' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
      </div>
      <div class="pblok__photos" data-reveal>
        <div class="pblok__big corners"><?php if ( limitless_has_image( 'kasten_uit_de_praktijk_utrecht_foto' ) ) : ?><img class="lim-photo" <?php limitless_image( 'kasten_uit_de_praktijk_utrecht_foto' ); ?> loading="lazy"><?php else : ?><p class="pblok__ph">Foto volgt: inbouwkast, Utrecht</p><?php endif; ?></div>
        <?php if ( limitless_has_image( 'kasten_uit_de_praktijk_utrecht_foto_2' ) ) : ?><img class="lim-photo" <?php limitless_image( 'kasten_uit_de_praktijk_utrecht_foto_2' ); ?> loading="lazy"><?php else : ?><p class="pblok__ph">Foto volgt: detail</p><?php endif; ?>
        <?php if ( limitless_has_image( 'kasten_uit_de_praktijk_utrecht_foto_3' ) ) : ?><img class="lim-photo" <?php limitless_image( 'kasten_uit_de_praktijk_utrecht_foto_3' ); ?> loading="lazy"><?php else : ?><p class="pblok__ph">Foto volgt: overzicht woning</p><?php endif; ?>
      </div>
    </div>
  </section>

  <?php /* Veelgestelde vragen */ ?>
  <section class="section section--light is-light section--raster" aria-labelledby="faqTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap faq">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'kasten_veelgestelde_vragen_label' ); ?></p>
        <h2 class="h2" id="faqTitle"><?php limitless_text( 'kasten_veelgestelde_vragen_titel' ); ?><span class="accent">.</span></h2>
      </div>
      <div class="faq__list" data-reveal>
        <?php limitless_faq( 'kasten_veelgestelde_vragen_vragen' ); ?>
      </div>
    </div>
  </section>

  <?php limitless_showroom( 'kasten_showroomblok_titel' ); ?>

