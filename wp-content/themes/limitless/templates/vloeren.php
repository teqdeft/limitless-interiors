<?php
/**
 * Vloeren, wanden en traprenovatie: the sections of the page. Texts and photos: inc/content/vloeren.php (edited in WordPress).
 *
 * Generated from html-backup/vloeren-wanden-traprenovatie.html by design-data/tools/build-theme.js.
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
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'vloeren_hero_titel' ); ?><span class="accent">.</span></h1>
      <p class="sp-hero__lead"><?php limitless_text( 'vloeren_hero_tekst' ); ?></p>
      <div class="btn-row btn-row--stack">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
      </div>
      <?php limitless_rating(); ?>
    </div>
    <div class="sp-hero__photo">
      <img fetchpriority="high" <?php limitless_image( 'vloeren_hero_foto' ); ?>>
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
        <li><a href="#vloeren"><?php limitless_text( 'vloeren_op_deze_pagina_link' ); ?></a></li>
        <li><a href="#wanden"><?php limitless_text( 'vloeren_op_deze_pagina_link_2' ); ?></a></li>
        <li><a href="#trap"><?php limitless_text( 'vloeren_op_deze_pagina_link_3' ); ?></a></li>
        <li><a href="#voorbereiding"><?php limitless_text( 'vloeren_op_deze_pagina_link_4' ); ?></a></li>
        <li><a href="#prijs"><?php limitless_text( 'vloeren_op_deze_pagina_link_5' ); ?></a></li>
        <li><a href="#vragen"><?php limitless_text( 'vloeren_op_deze_pagina_link_6' ); ?></a></li>
      </ul>
    </nav>

    <?php /* Vloeren */ ?>
    <section class="section section--light is-light section--raster sec-vloer" id="vloeren" aria-labelledby="vloerTitle">
      <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
      <div class="wrap">
        <h2 class="h2" id="vloerTitle" data-reveal><?php limitless_title( 'vloeren_vloeren_titel' ); ?><span class="accent">.</span></h2>
        <ul class="pcards pcards--framed" data-carousel="vloer">
          <li class="pcard" data-reveal>
            <div class="pcard__photo corners"><img loading="lazy" <?php limitless_image( 'vloeren_vloeren_foto' ); ?>></div>
            <h3 class="h3"><?php limitless_text( 'vloeren_vloeren_kop' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'vloeren_vloeren_tekst' ); ?></p>
          </li>
          <li class="pcard" data-reveal>
            <div class="pcard__photo corners"><?php if ( limitless_has_image( 'vloeren_vloeren_foto_2' ) ) : ?><img class="lim-photo" <?php limitless_image( 'vloeren_vloeren_foto_2' ); ?> loading="lazy"><?php else : ?><div class="ph"><span>Foto volgt: microcement of gietvloer</span></div><?php endif; ?></div>
            <h3 class="h3"><?php limitless_text( 'vloeren_vloeren_kop_2' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'vloeren_vloeren_tekst_2' ); ?></p>
          </li>
          <li class="pcard" data-reveal>
            <div class="pcard__photo corners"><img loading="lazy" <?php limitless_image( 'vloeren_vloeren_foto_3' ); ?>></div>
            <h3 class="h3"><?php limitless_text( 'vloeren_vloeren_kop_3' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'vloeren_vloeren_tekst_3' ); ?></p>
          </li>
        </ul>
        <div class="carousel-ctrl" data-carousel-ctrl="vloer">
          <button type="button" data-prev aria-label="Vorige"><span class="i i--prev" aria-hidden="true"></span></button>
          <div class="progress" aria-hidden="true"><span></span></div>
          <button type="button" data-next aria-label="Volgende"><span class="i i--next" aria-hidden="true"></span></button>
        </div>
        <p class="brands-label" id="vloerMerken"><?php limitless_text( 'vloeren_vloeren_tekst_4' ); ?></p>
        <ul class="brands brands--sm" aria-labelledby="vloerMerken" data-reveal><?php limitless_logos( 'vloeren_logos', 'small' ); ?></ul>
      </div>
    </section>

    <?php /* Foto */ ?>
    <figure class="band-photo">
      <img loading="lazy" <?php limitless_image( 'vloeren_foto_foto' ); ?>>
<?php if ( ! limitless_has_image( 'vloeren_foto_foto' ) ) : ?>
      <span class="hotspot hotspot--m-end" style="left:32%;top:72%" aria-hidden="true"><span class="hotspot__label">PVC-vloer</span><span class="hotspot__dot"></span></span>
<?php endif; ?>
    </figure>

    <?php /* Wanden */ ?>
    <section class="section section--light is-light section--raster sec-wand" id="wanden" aria-labelledby="wandTitle">
      <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
      <div class="wrap">
        <h2 class="h2" id="wandTitle" data-reveal><?php limitless_title( 'vloeren_wanden_titel' ); ?></h2>
        <ul class="pcards pcards--framed" data-carousel="wand">
          <li class="pcard" data-reveal>
            <div class="pcard__photo corners"><?php if ( limitless_has_image( 'vloeren_wanden_foto' ) ) : ?><img class="lim-photo" <?php limitless_image( 'vloeren_wanden_foto' ); ?> loading="lazy"><?php else : ?><div class="ph"><span>Foto volgt: stucwerk</span></div><?php endif; ?></div>
            <h3 class="h3"><?php limitless_text( 'vloeren_wanden_kop' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'vloeren_wanden_tekst' ); ?></p>
          </li>
          <li class="pcard" data-reveal>
            <div class="pcard__photo corners"><?php if ( limitless_has_image( 'vloeren_wanden_foto_2' ) ) : ?><img class="lim-photo" <?php limitless_image( 'vloeren_wanden_foto_2' ); ?> loading="lazy"><?php else : ?><div class="ph"><span>Foto volgt: schilder- en spuitwerk</span></div><?php endif; ?></div>
            <h3 class="h3"><?php limitless_text( 'vloeren_wanden_kop_2' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'vloeren_wanden_tekst_2' ); ?></p>
          </li>
          <li class="pcard" data-reveal>
            <div class="pcard__photo corners"><img loading="lazy" <?php limitless_image( 'vloeren_wanden_foto_3' ); ?>></div>
            <h3 class="h3"><?php limitless_text( 'vloeren_wanden_kop_3' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'vloeren_wanden_tekst_3' ); ?></p>
          </li>
        </ul>
        <div class="carousel-ctrl" data-carousel-ctrl="wand">
          <button type="button" data-prev aria-label="Vorige"><span class="i i--prev" aria-hidden="true"></span></button>
          <div class="progress" aria-hidden="true"><span></span></div>
          <button type="button" data-next aria-label="Volgende"><span class="i i--next" aria-hidden="true"></span></button>
        </div>

        <div class="split wand-split" style="--split-photo:40.2%;--split-ratio:526/578.6;--split-ratio-m:342/376.2">
          <div class="split__photo corners" data-reveal>
            <img loading="lazy" <?php limitless_image( 'vloeren_wanden_foto_4' ); ?>>
<?php if ( ! limitless_has_image( 'vloeren_wanden_foto_4' ) ) : ?>
            <span class="hotspot" style="left:67.9%;top:27.6%" aria-hidden="true"><span class="hotspot__label">Behang</span><span class="hotspot__dot"></span></span>
            <span class="hotspot" style="left:46.4%;top:68.2%" aria-hidden="true"><span class="hotspot__label">Sierlijsten</span><span class="hotspot__dot"></span></span>
<?php endif; ?>
          </div>
          <div class="split__body">
            <div class="ruled">
              <div class="ruled__item" data-reveal>
                <h3><?php limitless_text( 'vloeren_wanden_kop_4' ); ?><span class="accent">.</span></h3>
                <p><?php limitless_text( 'vloeren_wanden_tekst_4' ); ?></p>
              </div>
              <div class="ruled__item" data-reveal>
                <h3><?php limitless_text( 'vloeren_wanden_kop_5' ); ?><span class="accent">.</span></h3>
                <p><?php limitless_text( 'vloeren_wanden_tekst_5' ); ?></p>
              </div>
            </div>
          </div>
        </div>

        <p class="brands-label" id="wandMerken"><?php limitless_text( 'vloeren_wanden_tekst_6' ); ?></p>
        <ul class="brands brands--sm" aria-labelledby="wandMerken" data-reveal><?php limitless_logos( 'vloeren_logos_2', 'small' ); ?></ul>
      </div>
    </section>

    <?php /* Trap */ ?>
    <section class="section section--light is-light section--raster sec-trap" id="trap" aria-labelledby="trapTitle">
      <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
      <div class="wrap split split--center" style="--split-ratio:508.8/381.6;--split-ratio-m:4/3">
        <div class="split__photo corners" data-reveal>
          <?php if ( limitless_has_image( 'vloeren_trap_foto' ) ) : ?><img class="lim-photo" <?php limitless_image( 'vloeren_trap_foto' ); ?> loading="lazy"><?php else : ?><div class="ph"><span>Foto volgt: traprenovatie</span></div><?php endif; ?>
        </div>
        <div class="split__body">
          <div data-reveal>
            <p class="eyebrow"><?php limitless_text( 'vloeren_trap_label' ); ?></p>
            <h2 class="h2" id="trapTitle"><?php limitless_title( 'vloeren_trap_titel' ); ?><span class="accent">.</span></h2>
          </div>
          <p data-reveal><?php limitless_text( 'vloeren_trap_tekst' ); ?></p>
        </div>
      </div>
    </section>

    <?php /* Voorbereiding */ ?>
    <section class="section section--dark sec-prep" id="voorbereiding" aria-labelledby="prepTitle">
      <div class="glows" aria-hidden="true">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:52.34%;width:52.5%;height:55.33%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-7.66%;width:54.5%;height:55.33%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:12.34%;width:42.5%;height:61.33%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-7.66%;width:32.5%;height:43.33%">
      </div>
      <div class="wrap cols2">
        <div class="prep__intro" data-reveal>
          <h2 class="h2 mw-560" id="prepTitle"><?php limitless_title( 'vloeren_voorbereiding_titel' ); ?><span class="accent">.</span></h2>
          <p class="prep__sub"><?php limitless_text( 'vloeren_voorbereiding_tekst' ); ?></p>
          <p class="days"><span class="days__num">2</span> <span class="days__unit"><?php limitless_text( 'vloeren_voorbereiding_tekst_2' ); ?></span></p>
        </div>
        <div class="prep__stack">
          <p class="prep__caption" id="opbouwTitle" data-reveal><?php limitless_text( 'vloeren_voorbereiding_tekst_3' ); ?></p>
          <ul class="layers" aria-labelledby="opbouwTitle">
            <li data-reveal>
              <img class="layers__img" src="<?php echo esc_url( limitless_asset( 'img/opb-plint.png' ) ); ?>" alt="" width="756" height="168" loading="lazy">
              <div class="layers__txt"><span class="layers__num">06</span><div><h3><?php limitless_text( 'vloeren_voorbereiding_kop' ); ?></h3><p><?php limitless_text( 'vloeren_voorbereiding_tekst_4' ); ?></p></div></div>
            </li>
            <li data-reveal>
              <img class="layers__img" src="<?php echo esc_url( limitless_asset( 'img/opb-pvc.png' ) ); ?>" alt="" width="756" height="340" loading="lazy">
              <div class="layers__txt"><span class="layers__num">05</span><div><h3><?php limitless_text( 'vloeren_voorbereiding_kop_2' ); ?></h3><p><?php limitless_text( 'vloeren_voorbereiding_tekst_5' ); ?></p></div></div>
            </li>
            <li data-reveal>
              <img class="layers__img" src="<?php echo esc_url( limitless_asset( 'img/opb-lijm.png' ) ); ?>" alt="" width="756" height="340" loading="lazy">
              <div class="layers__txt"><span class="layers__num">04</span><div><h3><?php limitless_text( 'vloeren_voorbereiding_kop_3' ); ?></h3><p><?php limitless_text( 'vloeren_voorbereiding_tekst_6' ); ?></p></div></div>
            </li>
            <li data-reveal>
              <img class="layers__img" src="<?php echo esc_url( limitless_asset( 'img/opb-egaline.png' ) ); ?>" alt="" width="756" height="340" loading="lazy">
              <div class="layers__txt"><span class="layers__num">03</span><div><h3><?php limitless_text( 'vloeren_voorbereiding_kop_4' ); ?></h3><p><?php limitless_text( 'vloeren_voorbereiding_tekst_7' ); ?></p></div></div>
            </li>
            <li data-reveal>
              <img class="layers__img" src="<?php echo esc_url( limitless_asset( 'img/opb-primer.png' ) ); ?>" alt="" width="756" height="340" loading="lazy">
              <div class="layers__txt"><span class="layers__num">02</span><div><h3><?php limitless_text( 'vloeren_voorbereiding_kop_5' ); ?></h3><p><?php limitless_text( 'vloeren_voorbereiding_tekst_8' ); ?></p></div></div>
            </li>
            <li data-reveal>
              <img class="layers__img" src="<?php echo esc_url( limitless_asset( 'img/opb-ond.png' ) ); ?>" alt="" width="756" height="340" loading="lazy">
              <div class="layers__txt"><span class="layers__num">01</span><div><h3><?php limitless_text( 'vloeren_voorbereiding_kop_6' ); ?></h3><p><?php limitless_text( 'vloeren_voorbereiding_tekst_9' ); ?></p></div></div>
            </li>
          </ul>
          <p class="prep__note" data-reveal><?php limitless_text( 'vloeren_voorbereiding_tekst_10' ); ?></p>
        </div>
      </div>
    </section>

    <?php /* Prijs */ ?>
    <section class="section section--light is-light section--raster sec-prijs" id="prijs" aria-labelledby="prijsTitle">
      <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
      <div class="wrap cols2">
        <h2 class="h2" id="prijsTitle" data-reveal><?php limitless_title( 'vloeren_prijs_titel' ); ?></h2>
        <div class="cols2__body" data-reveal>
          <p class="lead-m"><?php limitless_text( 'vloeren_prijs_tekst' ); ?></p>
          <p><?php limitless_text( 'vloeren_prijs_tekst_2' ); ?></p>
        </div>
      </div>
    </section>

    <?php /* Veelgestelde vragen */ ?>
    <section class="section section--light is-light section--raster" id="vragen" aria-labelledby="faqTitle">
      <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
      <div class="wrap faq">
        <div data-reveal>
          <p class="eyebrow"><?php limitless_text( 'vloeren_veelgestelde_vragen_label' ); ?></p>
          <h2 class="h2" id="faqTitle"><?php limitless_text( 'vloeren_veelgestelde_vragen_titel' ); ?><span class="accent">.</span></h2>
        </div>
        <div class="faq__list" data-reveal>
        <?php limitless_faq( 'vloeren_veelgestelde_vragen_vragen' ); ?>
      </div>
      </div>
    </section>
  </div>

  <?php limitless_showroom( 'vloeren_showroomblok_titel' ); ?>

