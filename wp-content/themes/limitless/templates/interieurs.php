<?php
/**
 * Complete interieurs: the sections of the page. Texts and photos: inc/content/interieurs.php (edited in WordPress).
 *
 * Generated from html-backup/complete-interieurs.html by design-data/tools/build-theme.js.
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
      <p class="eyebrow"><?php limitless_text( 'interieurs_hero_label' ); ?></p>
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'interieurs_hero_titel' ); ?><span class="accent">.</span></h1>
      <p class="sp-hero__lead"><?php limitless_text( 'interieurs_hero_tekst' ); ?></p>
      <div class="btn-row btn-row--stack">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
      </div>
      <?php limitless_rating(); ?>
    </div>
    <div class="sp-hero__photo">
      <img fetchpriority="high" <?php limitless_image( 'interieurs_hero_foto' ); ?>>
    </div>
  </section>

  <?php /* Band */ ?>
  <div class="bands bands--one" aria-label="Kort over ons">
    <div class="band band--a">
      <ul class="band__track" data-marquee><?php limitless_band( limitless_site_rows( 'band' ) ); ?></ul>
    </div>
  </div>

  <?php /* Wat we op elkaar afstemmen */ ?>
  <section class="section section--light is-light section--raster" aria-labelledby="afstTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <h2 class="h2" id="afstTitle" data-reveal><?php limitless_title( 'interieurs_wat_we_op_elkaar_afstemmen_titel' ); ?></h2>
      <ol class="afst" data-carousel="afst">
        <li class="afst__item" data-reveal>
          <span class="num-tag">01</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_tekst' ); ?></p>
        </li>
        <li class="afst__item" data-reveal>
          <span class="num-tag">02</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_tekst_2' ); ?></p>
        </li>
        <li class="afst__item" data-reveal>
          <span class="num-tag">03</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_tekst_3' ); ?></p>
        </li>
        <li class="afst__item" data-reveal>
          <span class="num-tag">04</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_kop_4' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_tekst_4' ); ?></p>
        </li>
        <li class="afst__item" data-reveal>
          <span class="num-tag">05</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_kop_5' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_tekst_5' ); ?></p>
        </li>
        <li class="afst__item" data-reveal>
          <span class="num-tag">06</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_kop_6' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_wat_we_op_elkaar_afstemmen_tekst_6' ); ?></p>
        </li>
      </ol>
      <div class="carousel-ctrl" data-carousel-ctrl="afst">
        <button type="button" data-prev aria-label="Vorige"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Fotoband */ ?>
  <div class="band-photo" data-reveal>
    <img loading="lazy" <?php limitless_image( 'interieurs_fotoband_foto' ); ?>>
  </div>

  <?php /* Zo gaat het */ ?>
  <section class="section section--warm section--cisteps" aria-labelledby="stepsTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w1.svg' ) ); ?>" alt="" style="left:-4.86%;top:-10.38%;width:41.72%;height:80.76%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w2.svg' ) ); ?>" alt="" style="left:25.14%;top:-0.39%;width:47.72%;height:100.76%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w3.svg' ) ); ?>" alt="" style="left:57.14%;top:-10.38%;width:45.72%;height:70.75%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w4.svg' ) ); ?>" alt="" style="left:73.14%;top:34.62%;width:31.72%;height:75.76%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w5.svg' ) ); ?>" alt="" style="left:3.14%;top:44.61%;width:43.72%;height:65.75%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/warm-w6.svg' ) ); ?>" alt="" style="left:41.14%;top:-10.38%;width:35.72%;height:55.74%">
    </div>
    <div class="wrap">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'interieurs_zo_gaat_het_label' ); ?></p>
        <h2 class="h2" id="stepsTitle"><?php limitless_title( 'interieurs_zo_gaat_het_titel' ); ?></h2>
      </div>
      <ol class="steps steps--5" data-carousel="steps">
        <li class="step" data-reveal>
          <span class="step__num">01</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_zo_gaat_het_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_zo_gaat_het_tekst' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">02</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_zo_gaat_het_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_zo_gaat_het_tekst_2' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">03</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_zo_gaat_het_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_zo_gaat_het_tekst_3' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">04</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_zo_gaat_het_kop_4' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_zo_gaat_het_tekst_4' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">05</span>
          <h3 class="h3"><?php limitless_text( 'interieurs_zo_gaat_het_kop_5' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'interieurs_zo_gaat_het_tekst_5' ); ?></p>
        </li>
      </ol>
      <div class="carousel-ctrl" data-carousel-ctrl="steps">
        <button type="button" data-prev aria-label="Vorige stap"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende stap"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Project: Utrecht */ ?>
  <section class="section section--dark section--pblok" aria-labelledby="utrTitle">
    <div class="wrap pblok">
      <div class="pblok__text" data-reveal>
        <p class="eyebrow"><?php limitless_text( 'interieurs_project_utrecht_label' ); ?></p>
        <h2 class="h2" id="utrTitle"><?php limitless_title( 'interieurs_project_utrecht_titel' ); ?></h2>
        <p class="pblok__lead"><?php limitless_text( 'interieurs_project_utrecht_tekst' ); ?></p>
        <dl class="pblok__facts">
          <div><dt><?php limitless_text( 'interieurs_project_utrecht_kenmerk' ); ?></dt><dd><?php limitless_text( 'interieurs_project_utrecht_waarde' ); ?></dd></div>
          <div><dt><?php limitless_text( 'interieurs_project_utrecht_kenmerk_2' ); ?></dt><dd><?php limitless_text( 'interieurs_project_utrecht_waarde_2' ); ?></dd></div>
          <div><dt><?php limitless_text( 'interieurs_project_utrecht_kenmerk_3' ); ?></dt><dd><?php limitless_text( 'interieurs_project_utrecht_waarde_3' ); ?></dd></div>
        </dl>
        <a class="btn btn--outline" href="<?php echo esc_url( limitless_project_url( 'nieuwbouwwoning-utrecht' ) ); ?>"><?php limitless_text( 'interieurs_project_utrecht_knop' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
      </div>
      <div class="pblok__photos" data-reveal>
        <div class="pblok__big corners"><?php if ( limitless_has_image( 'interieurs_project_utrecht_foto' ) ) : ?><img class="lim-photo" <?php limitless_image( 'interieurs_project_utrecht_foto' ); ?> loading="lazy"><?php else : ?><p class="pblok__ph">Foto volgt: inbouwkast, Utrecht</p><?php endif; ?></div>
        <?php if ( limitless_has_image( 'interieurs_project_utrecht_foto_2' ) ) : ?><img class="lim-photo" <?php limitless_image( 'interieurs_project_utrecht_foto_2' ); ?> loading="lazy"><?php else : ?><p class="pblok__ph">Foto volgt: detail</p><?php endif; ?>
        <?php if ( limitless_has_image( 'interieurs_project_utrecht_foto_3' ) ) : ?><img class="lim-photo" <?php limitless_image( 'interieurs_project_utrecht_foto_3' ); ?> loading="lazy"><?php else : ?><p class="pblok__ph">Foto volgt: overzicht woning</p><?php endif; ?>
      </div>
    </div>
  </section>


  <?php /* Klik door een interieur */ ?>
  <section class="section section--light is-light section--raster section--tour" aria-labelledby="tourTitle" style="--pt:40">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap wrap--wide tour-head">
      <div class="section-head" data-reveal>
        <div>
          <p class="eyebrow"><?php limitless_text( 'interieurs_klik_door_een_interieur_label' ); ?></p>
          <h2 class="h2" id="tourTitle"><?php limitless_title( 'interieurs_klik_door_een_interieur_titel' ); ?></h2>
        </div>
        <p class="section-head__intro"><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst' ); ?></p>
      </div>
    </div>

    <div class="tour" data-tour>
      <div class="tour__side">
        <p class="eyebrow"><?php limitless_text( 'interieurs_klik_door_een_interieur_label_2' ); ?></p>
        <h3 class="h2"><?php limitless_text( 'interieurs_klik_door_een_interieur_titel_2' ); ?></h3>
        <p><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst_2' ); ?></p>
        <ul class="spots">
          <li>
            <a class="spot" href="<?php echo esc_url( limitless_url( 'ontdek', 'zithoek' ) ); ?>" data-spot="1">
              <span class="spot__num">01</span>
              <span><span class="spot__title"><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst_3' ); ?></span><span class="spot__sub"><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst_4' ); ?></span></span>
              <img loading="lazy" <?php limitless_image( 'interieurs_klik_door_een_interieur_foto' ); ?>>
            </a>
          </li>
          <li>
            <a class="spot" href="<?php echo esc_url( limitless_url( 'ontdek', 'eettafel' ) ); ?>" data-spot="2">
              <span class="spot__num">02</span>
              <span><span class="spot__title"><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst_5' ); ?></span><span class="spot__sub"><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst_6' ); ?></span></span>
              <img loading="lazy" <?php limitless_image( 'interieurs_klik_door_een_interieur_foto_2' ); ?>>
            </a>
          </li>
          <li>
            <a class="spot" href="<?php echo esc_url( limitless_url( 'ontdek', 'keuken' ) ); ?>" data-spot="3">
              <span class="spot__num">03</span>
              <span><span class="spot__title"><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst_7' ); ?></span><span class="spot__sub"><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst_8' ); ?></span></span>
              <img loading="lazy" <?php limitless_image( 'interieurs_klik_door_een_interieur_foto_3' ); ?>>
            </a>
          </li>
        </ul>
        <p class="tour__note"><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst_9' ); ?></p>
      </div>

      <div class="tour__map">
        <span class="tour__tag">Bovenaanzicht</span>
        <div class="plan corners">
          <div class="plan__layer plan__walls"><img src="<?php echo esc_url( limitless_asset( 'icons/plan-walls.svg' ) ); ?>" alt=""></div>
          <div class="plan__layer plan__zones"><img src="<?php echo esc_url( limitless_asset( 'icons/plan-zones.svg' ) ); ?>" alt=""></div>
          <div class="plan__layer plan__furn"><img src="<?php echo esc_url( limitless_asset( 'icons/plan-furniture.svg' ) ); ?>" alt=""></div>
          <p class="plan__caption"><?php limitless_text( 'interieurs_klik_door_een_interieur_tekst_10' ); ?></p>
          <a class="pin pin--1" href="<?php echo esc_url( limitless_url( 'ontdek', 'zithoek' ) ); ?>" data-spot="1" aria-label="Kijkhoek 01: Zithoek">01</a>
          <a class="pin pin--2" href="<?php echo esc_url( limitless_url( 'ontdek', 'eettafel' ) ); ?>" data-spot="2" aria-label="Kijkhoek 02: Eettafel">02</a>
          <a class="pin pin--3" href="<?php echo esc_url( limitless_url( 'ontdek', 'keuken' ) ); ?>" data-spot="3" aria-label="Kijkhoek 03: Keuken">03</a>
        </div>
      </div>
    </div>

    <div class="tour-cta">
      <a class="btn btn--deep" href="<?php echo esc_url( limitless_url( 'ontdek' ) ); ?>"><?php limitless_text( 'interieurs_klik_door_een_interieur_knop' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
    </div>
  </section>

  <?php /* Prijs */ ?>
  <section class="section section--light is-light section--raster section--cprijs" aria-labelledby="prijsTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap cprijs">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'interieurs_prijs_label' ); ?></p>
        <h2 class="h2" id="prijsTitle"><?php limitless_title( 'interieurs_prijs_titel' ); ?></h2>
      </div>
      <div class="cprijs__aside" data-reveal>
        <p class="cprijs__sub"><?php limitless_text( 'interieurs_prijs_tekst' ); ?></p>
        <p><?php limitless_text( 'interieurs_prijs_tekst_2' ); ?></p>
      </div>
    </div>
  </section>

  <?php /* Veelgestelde vragen */ ?>
  <section class="section section--light is-light section--raster" aria-labelledby="faqTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap faq">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'interieurs_veelgestelde_vragen_label' ); ?></p>
        <h2 class="h2" id="faqTitle"><?php limitless_text( 'interieurs_veelgestelde_vragen_titel' ); ?><span class="accent">.</span></h2>
      </div>
      <div class="faq__list" data-reveal>
        <?php limitless_faq( 'interieurs_veelgestelde_vragen_vragen' ); ?>
      </div>
    </div>
  </section>

  <?php limitless_showroom( 'interieurs_showroomblok_titel' ); ?>

