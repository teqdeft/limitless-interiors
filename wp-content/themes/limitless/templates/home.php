<?php
/**
 * Home: the sections of the page. Texts and photos: inc/content/home.php (edited in WordPress).
 *
 * Generated from html-backup/index.html by design-data/tools/build-theme.js.
 */
defined( 'ABSPATH' ) || exit;
?>

  <?php /* Hero */ ?>
  <section class="hero" aria-labelledby="heroTitle">
    <img class="hero__bg" fetchpriority="high" <?php limitless_image( 'home_hero_foto' ); ?>>
    <div class="hero__scrim" aria-hidden="true"></div>
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/hero-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:49.56%;width:52.5%;height:60.88%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/hero-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-10.44%;width:54.5%;height:60.88%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/hero-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:9.56%;width:42.5%;height:66.88%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/hero-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-10.44%;width:32.5%;height:48.88%">
    </div>
    <div class="hero__light" aria-hidden="true"></div>

    <div class="hero__inner">
      <div class="hero__main">
        <p class="eyebrow"><?php limitless_text( 'home_hero_label' ); ?></p>
        <h1 class="h1" id="heroTitle"><?php limitless_title( 'home_hero_titel' ); ?><span class="accent">.</span></h1>
        <p class="hero__lead"><?php limitless_text( 'home_hero_tekst' ); ?></p>
        <div class="btn-row btn-row--stack">
          <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
          <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
        </div>

        <div class="hero__quick">
          <p class="hero__quick-label" id="quickLabel"><?php limitless_text( 'home_hero_tekst_2' ); ?></p>
          <ul class="chips" aria-labelledby="quickLabel">
            <li><a class="chip" href="<?php echo esc_url( limitless_url( 'keukens' ) ); ?>"><?php limitless_text( 'home_hero_link' ); ?></a></li>
            <li><a class="chip" href="<?php echo esc_url( limitless_url( 'kasten' ) ); ?>"><?php limitless_text( 'home_hero_link_2' ); ?></a></li>
            <li><a class="chip" href="<?php echo esc_url( limitless_url( 'vloeren' ) ); ?>"><?php limitless_text( 'home_hero_link_3' ); ?></a></li>
            <li><a class="chip" href="<?php echo esc_url( limitless_url( 'badkamers' ) ); ?>"><?php limitless_text( 'home_hero_link_4' ); ?></a></li>
            <li><a class="chip" href="<?php echo esc_url( limitless_url( 'interieurs' ) ); ?>"><?php limitless_text( 'home_hero_link_5' ); ?></a></li>
          </ul>
          <?php limitless_rating(); ?>
        </div>
      </div>

      <div class="materials" data-accordion>
        <p class="materials__label"><?php limitless_text( 'home_hero_tekst_3' ); ?></p>
        <div class="materials__row">
          <button class="mat is-active" type="button" aria-pressed="true">
            <img <?php limitless_image( 'home_hero_foto_2' ); ?>>
            <span class="mat__text"><span class="mat__name"><?php limitless_text( 'home_hero_tekst_4' ); ?></span><span class="mat__spec"><?php limitless_text( 'home_hero_tekst_5' ); ?></span></span>
          </button>
          <button class="mat" type="button" aria-pressed="false">
            <img <?php limitless_image( 'home_hero_foto_3' ); ?>>
            <span class="mat__text"><span class="mat__name"><?php limitless_text( 'home_hero_tekst_6' ); ?></span><span class="mat__spec"><?php limitless_text( 'home_hero_tekst_7' ); ?></span></span>
          </button>
          <button class="mat" type="button" aria-pressed="false">
            <img <?php limitless_image( 'home_hero_foto_4' ); ?>>
            <span class="mat__text"><span class="mat__name"><?php limitless_text( 'home_hero_tekst_8' ); ?></span><span class="mat__spec"><?php limitless_text( 'home_hero_tekst_9' ); ?></span></span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <?php /* Bands */ ?>
  <div class="bands" aria-label="Kort over ons">
    <div class="band band--a">
      <ul class="band__track" data-marquee><?php limitless_band( limitless_site_rows( 'band' ) ); ?></ul>
    </div>
    <div class="band band--b">
      <ul class="band__track" data-marquee><?php limitless_band_links( limitless_services() ); ?></ul>
    </div>
  </div>

  <?php /* Wat we doen */ ?>
  <section class="section section--bark" aria-labelledby="watTitle">
    <div class="wrap">
      <div class="section-head" data-reveal>
        <div>
          <p class="eyebrow"><?php limitless_text( 'home_wat_we_doen_label' ); ?></p>
          <h2 class="h2" id="watTitle"><?php limitless_title( 'home_wat_we_doen_titel' ); ?></h2>
        </div>
        <p class="section-head__intro"><?php limitless_text( 'home_wat_we_doen_tekst' ); ?></p>
      </div>

      <div class="svc-cards" data-carousel="svcCards">
        <article class="svc-card corners" data-tabs>
          <div class="svc-card__stage">
            <div class="svc-card__view svc-card__view--sketch is-active" id="kk-schets" role="tabpanel" aria-label="Schets">
              <img src="<?php echo esc_url( limitless_asset( 'icons/schets-keuken.svg' ) ); ?>" alt="Lijnschets van een keuken met eiland en hoge kasten" width="586" height="420">
            </div>
            <div class="svc-card__view" id="kk-object" role="tabpanel" aria-label="Object" hidden>
              <img loading="lazy" <?php limitless_image( 'home_wat_we_doen_foto' ); ?>>
            </div>
            <div class="svc-card__view" id="kk-ruimte" role="tabpanel" aria-label="In de ruimte" hidden>
              <img loading="lazy" <?php limitless_image( 'home_wat_we_doen_foto_2' ); ?>>
            </div>
            <div class="tabs" role="tablist" aria-label="Weergave keukens">
              <button type="button" role="tab" aria-selected="true" aria-controls="kk-schets">Schets</button>
              <button type="button" role="tab" aria-selected="false" aria-controls="kk-object" tabindex="-1">Object</button>
              <button type="button" role="tab" aria-selected="false" aria-controls="kk-ruimte" tabindex="-1">In de ruimte</button>
            </div>
          </div>
          <div class="svc-card__body">
            <div>
              <h3 class="h3"><?php limitless_text( 'home_wat_we_doen_kop' ); ?><span class="accent">.</span></h3>
              <p><?php limitless_text( 'home_wat_we_doen_tekst_2' ); ?></p>
            </div>
            <a class="btn btn--outline" href="<?php echo esc_url( limitless_url( 'keukens' ) ); ?>"><?php limitless_text( 'home_wat_we_doen_knop' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
          </div>
        </article>

        <article class="svc-card corners" data-tabs>
          <div class="svc-card__stage">
            <div class="svc-card__view svc-card__view--sketch is-active" id="ks-schets" role="tabpanel" aria-label="Schets">
              <img src="<?php echo esc_url( limitless_asset( 'icons/schets-kast.svg' ) ); ?>" alt="Lijnschets van een kastenwand op maat" width="586" height="420">
            </div>
            <div class="svc-card__view" id="ks-object" role="tabpanel" aria-label="Object" hidden>
              <img loading="lazy" <?php limitless_image( 'home_wat_we_doen_foto_3' ); ?>>
            </div>
            <div class="svc-card__view" id="ks-ruimte" role="tabpanel" aria-label="In de ruimte" hidden>
              <img loading="lazy" <?php limitless_image( 'home_wat_we_doen_foto_4' ); ?>>
            </div>
            <div class="tabs" role="tablist" aria-label="Weergave kasten op maat">
              <button type="button" role="tab" aria-selected="true" aria-controls="ks-schets">Schets</button>
              <button type="button" role="tab" aria-selected="false" aria-controls="ks-object" tabindex="-1">Object</button>
              <button type="button" role="tab" aria-selected="false" aria-controls="ks-ruimte" tabindex="-1">In de ruimte</button>
            </div>
          </div>
          <div class="svc-card__body">
            <div>
              <h3 class="h3"><?php limitless_text( 'home_wat_we_doen_kop_2' ); ?><span class="accent">.</span></h3>
              <p><?php limitless_text( 'home_wat_we_doen_tekst_3' ); ?></p>
            </div>
            <a class="btn btn--outline" href="<?php echo esc_url( limitless_url( 'kasten' ) ); ?>"><?php limitless_text( 'home_wat_we_doen_knop_2' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
          </div>
        </article>
      </div>
      <div class="carousel-ctrl" data-carousel-ctrl="svcCards">
        <button type="button" data-prev aria-label="Vorige dienst"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende dienst"><span class="i i--next" aria-hidden="true"></span></button>
      </div>

      <div class="svc-more" data-svc>
        <ul class="svc-list" data-carousel="svcList">
          <li class="svc-item is-active">
            <a class="svc-item__link" href="<?php echo esc_url( limitless_url( 'interieurs' ) ); ?>">
              <span class="svc-item__head"><span class="svc-item__num">03</span><span class="svc-item__title"><?php limitless_text( 'home_wat_we_doen_tekst_4' ); ?></span></span>
              <span class="svc-media">
                <img loading="lazy" <?php limitless_image( 'home_wat_we_doen_foto_5' ); ?>>
                <span class="svc-media__cap"><span class="h3"><?php limitless_text( 'home_wat_we_doen_kop_3' ); ?><span class="accent">.</span></span><span class="svc-media__text"><?php limitless_text( 'home_wat_we_doen_tekst_5' ); ?></span></span>
              </span>
            </a>
          </li>
          <li class="svc-item">
            <a class="svc-item__link" href="<?php echo esc_url( limitless_url( 'vloeren' ) ); ?>">
              <span class="svc-item__head"><span class="svc-item__num">04</span><span class="svc-item__title"><?php limitless_text( 'home_wat_we_doen_tekst_6' ); ?></span></span>
              <span class="svc-media">
                <img loading="lazy" <?php limitless_image( 'home_wat_we_doen_foto_6' ); ?>>
                <span class="svc-media__cap"><span class="h3"><?php limitless_text( 'home_wat_we_doen_kop_4' ); ?><span class="accent">.</span></span><span class="svc-media__text"><?php limitless_text( 'home_wat_we_doen_tekst_7' ); ?></span></span>
              </span>
            </a>
          </li>
          <li class="svc-item">
            <a class="svc-item__link" href="<?php echo esc_url( limitless_url( 'meubels' ) ); ?>">
              <span class="svc-item__head"><span class="svc-item__num">05</span><span class="svc-item__title"><?php limitless_text( 'home_wat_we_doen_tekst_8' ); ?></span></span>
              <span class="svc-media">
                <img loading="lazy" <?php limitless_image( 'home_wat_we_doen_foto_7' ); ?>>
                <span class="svc-media__cap"><span class="h3"><?php limitless_text( 'home_wat_we_doen_kop_5' ); ?><span class="accent">.</span></span><span class="svc-media__text"><?php limitless_text( 'home_wat_we_doen_tekst_9' ); ?></span></span>
              </span>
            </a>
          </li>
          <li class="svc-item">
            <a class="svc-item__link" href="<?php echo esc_url( limitless_url( 'badkamers' ) ); ?>">
              <span class="svc-item__head"><span class="svc-item__num">06</span><span class="svc-item__title"><?php limitless_text( 'home_wat_we_doen_tekst_10' ); ?></span></span>
              <span class="svc-media">
                <?php if ( limitless_has_image( 'home_wat_we_doen_foto_8' ) ) : ?><img class="lim-photo" <?php limitless_image( 'home_wat_we_doen_foto_8' ); ?> loading="lazy"><?php else : ?><span class="svc-media__ph">Foto volgt</span><?php endif; ?>
                <span class="svc-media__cap"><span class="h3"><?php limitless_text( 'home_wat_we_doen_kop_6' ); ?><span class="accent">.</span></span><span class="svc-media__text"><?php limitless_text( 'home_wat_we_doen_tekst_11' ); ?></span></span>
              </span>
            </a>
          </li>
          <li class="svc-item">
            <a class="svc-item__link" href="<?php echo esc_url( limitless_url( 'ontwerp' ) ); ?>">
              <span class="svc-item__head"><span class="svc-item__num">07</span><span class="svc-item__title"><?php limitless_text( 'home_wat_we_doen_tekst_12' ); ?></span></span>
              <span class="svc-media">
                <?php if ( limitless_has_image( 'home_wat_we_doen_foto_9' ) ) : ?><img class="lim-photo" <?php limitless_image( 'home_wat_we_doen_foto_9' ); ?> loading="lazy"><?php else : ?><span class="svc-media__ph">Foto volgt</span><?php endif; ?>
                <span class="svc-media__cap"><span class="h3"><?php limitless_text( 'home_wat_we_doen_kop_7' ); ?><span class="accent">.</span></span><span class="svc-media__text"><?php limitless_text( 'home_wat_we_doen_tekst_13' ); ?></span></span>
              </span>
            </a>
          </li>
        </ul>
        <div class="svc-pane corners" aria-hidden="true"></div>
        <div class="carousel-ctrl" data-carousel-ctrl="svcList">
          <button type="button" data-prev aria-label="Vorige dienst"><span class="i i--prev" aria-hidden="true"></span></button>
          <div class="progress" aria-hidden="true"><span></span></div>
          <button type="button" data-next aria-label="Volgende dienst"><span class="i i--next" aria-hidden="true"></span></button>
        </div>
        <div class="svc-more__all">
          <a class="btn btn--outline" href="<?php echo esc_url( limitless_url( 'diensten' ) ); ?>"><?php limitless_text( 'home_wat_we_doen_knop_3' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        </div>
      </div>
    </div>
  </section>

  <?php /* Tien partijen */ ?>
  <section class="section section--dark section--why" aria-labelledby="whyTitle">
    <div class="wrap why">
      <div class="why__text" data-reveal>
        <p class="eyebrow"><?php limitless_text( 'home_tien_partijen_label' ); ?></p>
        <h2 class="h2" id="whyTitle"><?php limitless_title( 'home_tien_partijen_titel' ); ?></h2>
        <p><?php limitless_text( 'home_tien_partijen_tekst' ); ?></p>
      </div>
      <ol class="why__list">
        <li data-reveal>
          <span class="why__num">01</span>
          <div>
            <h3 class="h3"><?php limitless_text( 'home_tien_partijen_kop' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'home_tien_partijen_tekst_2' ); ?></p>
          </div>
        </li>
        <li data-reveal>
          <span class="why__num">02</span>
          <div>
            <h3 class="h3"><?php limitless_text( 'home_tien_partijen_kop_2' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'home_tien_partijen_tekst_3' ); ?></p>
          </div>
        </li>
        <li data-reveal>
          <span class="why__num">03</span>
          <div>
            <h3 class="h3"><?php limitless_text( 'home_tien_partijen_kop_3' ); ?><span class="accent">.</span></h3>
            <p><?php limitless_text( 'home_tien_partijen_tekst_4' ); ?></p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <?php /* Zo gaat het */ ?>
  <section class="section section--warm" aria-labelledby="stepsTitle" style="--pb:69">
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
        <p class="eyebrow"><?php limitless_text( 'home_zo_gaat_het_label' ); ?></p>
        <h2 class="h2" id="stepsTitle"><?php limitless_text( 'home_zo_gaat_het_titel' ); ?><span class="accent">.</span></h2>
      </div>
      <ol class="steps" data-carousel="steps">
        <li class="step" data-reveal>
          <span class="step__num">01</span>
          <h3 class="h3"><?php limitless_text( 'home_zo_gaat_het_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'home_zo_gaat_het_tekst' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">02</span>
          <h3 class="h3"><?php limitless_text( 'home_zo_gaat_het_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'home_zo_gaat_het_tekst_2' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">03</span>
          <h3 class="h3"><?php limitless_text( 'home_zo_gaat_het_kop_3' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'home_zo_gaat_het_tekst_3' ); ?></p>
        </li>
        <li class="step" data-reveal>
          <span class="step__num">04</span>
          <h3 class="h3"><?php limitless_text( 'home_zo_gaat_het_kop_4' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'home_zo_gaat_het_tekst_4' ); ?></p>
        </li>
      </ol>
      <div class="carousel-ctrl" data-carousel-ctrl="steps">
        <button type="button" data-prev aria-label="Vorige stap"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende stap"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Klik door een interieur */ ?>
  <section class="section section--light is-light section--tour" aria-labelledby="tourTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap wrap--wide tour-head">
      <div class="section-head" data-reveal>
        <div>
          <p class="eyebrow"><?php limitless_text( 'home_klik_door_een_interieur_label' ); ?></p>
          <h2 class="h2" id="tourTitle"><?php limitless_title( 'home_klik_door_een_interieur_titel' ); ?></h2>
        </div>
        <p class="section-head__intro"><?php limitless_text( 'home_klik_door_een_interieur_tekst' ); ?></p>
      </div>
    </div>

    <div class="tour" data-tour>
      <div class="tour__side">
        <p class="eyebrow"><?php limitless_text( 'home_klik_door_een_interieur_label_2' ); ?></p>
        <h3 class="h2"><?php limitless_text( 'home_klik_door_een_interieur_titel_2' ); ?></h3>
        <p><?php limitless_text( 'home_klik_door_een_interieur_tekst_2' ); ?></p>
        <ul class="spots">
          <li>
            <a class="spot" href="<?php echo esc_url( limitless_url( 'ontdek', 'zithoek' ) ); ?>" data-spot="1">
              <span class="spot__num">01</span>
              <span><span class="spot__title"><?php limitless_text( 'home_klik_door_een_interieur_tekst_3' ); ?></span><span class="spot__sub"><?php limitless_text( 'home_klik_door_een_interieur_tekst_4' ); ?></span></span>
              <img loading="lazy" <?php limitless_image( 'home_klik_door_een_interieur_foto' ); ?>>
            </a>
          </li>
          <li>
            <a class="spot" href="<?php echo esc_url( limitless_url( 'ontdek', 'eettafel' ) ); ?>" data-spot="2">
              <span class="spot__num">02</span>
              <span><span class="spot__title"><?php limitless_text( 'home_klik_door_een_interieur_tekst_5' ); ?></span><span class="spot__sub"><?php limitless_text( 'home_klik_door_een_interieur_tekst_6' ); ?></span></span>
              <img loading="lazy" <?php limitless_image( 'home_klik_door_een_interieur_foto_2' ); ?>>
            </a>
          </li>
          <li>
            <a class="spot" href="<?php echo esc_url( limitless_url( 'ontdek', 'keuken' ) ); ?>" data-spot="3">
              <span class="spot__num">03</span>
              <span><span class="spot__title"><?php limitless_text( 'home_klik_door_een_interieur_tekst_7' ); ?></span><span class="spot__sub"><?php limitless_text( 'home_klik_door_een_interieur_tekst_8' ); ?></span></span>
              <img loading="lazy" <?php limitless_image( 'home_klik_door_een_interieur_foto_3' ); ?>>
            </a>
          </li>
        </ul>
        <p class="tour__note"><?php limitless_text( 'home_klik_door_een_interieur_tekst_9' ); ?></p>
      </div>

      <div class="tour__map">
        <span class="tour__tag">Bovenaanzicht</span>
        <div class="plan corners">
          <div class="plan__layer plan__walls"><img src="<?php echo esc_url( limitless_asset( 'icons/plan-walls.svg' ) ); ?>" alt=""></div>
          <div class="plan__layer plan__zones"><img src="<?php echo esc_url( limitless_asset( 'icons/plan-zones.svg' ) ); ?>" alt=""></div>
          <div class="plan__layer plan__furn"><img src="<?php echo esc_url( limitless_asset( 'icons/plan-furniture.svg' ) ); ?>" alt=""></div>
          <p class="plan__caption"><?php limitless_text( 'home_klik_door_een_interieur_tekst_10' ); ?></p>
          <a class="pin pin--1" href="<?php echo esc_url( limitless_url( 'ontdek', 'zithoek' ) ); ?>" data-spot="1" aria-label="Kijkhoek 01: Zithoek">01</a>
          <a class="pin pin--2" href="<?php echo esc_url( limitless_url( 'ontdek', 'eettafel' ) ); ?>" data-spot="2" aria-label="Kijkhoek 02: Eettafel">02</a>
          <a class="pin pin--3" href="<?php echo esc_url( limitless_url( 'ontdek', 'keuken' ) ); ?>" data-spot="3" aria-label="Kijkhoek 03: Keuken">03</a>
        </div>
      </div>
    </div>

    <div class="tour-cta">
      <a class="btn btn--deep" href="<?php echo esc_url( limitless_url( 'ontdek' ) ); ?>"><?php limitless_text( 'home_klik_door_een_interieur_knop' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
    </div>
  </section>

  <?php /* Projecten */ ?>
  <section class="section section--dark" aria-labelledby="projTitle" style="--pb:-17">
    <div class="wrap projects-wrap">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'home_projecten_label' ); ?></p>
        <h2 class="h2" id="projTitle"><?php limitless_title( 'home_projecten_titel' ); ?><span class="accent">.</span></h2>
      </div>
      <p class="pick"><?php limitless_text( 'home_projecten_tekst' ); ?></p>

      <div class="projects" data-projects data-carousel="projects">
        <?php limitless_home_projects( 'home_projecten' ); ?>
      </div>
      <div class="carousel-ctrl" data-carousel-ctrl="projects">
        <button type="button" data-prev aria-label="Vorig project"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgend project"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
      <p class="projects-all"><a class="text-link" href="<?php echo esc_url( limitless_url( 'projecten' ) ); ?>"><?php limitless_text( 'home_projecten_link' ); ?></a></p>
    </div>
  </section>

  <?php /* Keuzes */ ?>
  <section class="section section--light is-light section--choices" aria-labelledby="choicesTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap choices">
      <div data-reveal>
        <p class="eyebrow" id="choicesTitle"><?php limitless_text( 'home_keuzes_label' ); ?></p>
        <figure>
          <blockquote class="h2 quote"><?php limitless_title( 'home_keuzes_titel' ); ?></blockquote>
          <figcaption class="quote__src"><?php limitless_text( 'home_keuzes_tekst' ); ?></figcaption>
        </figure>
        <dl class="specs">
          <div><dt><?php limitless_text( 'home_keuzes_kenmerk' ); ?></dt><dd><?php limitless_text( 'home_keuzes_waarde' ); ?></dd></div>
          <div><dt><?php limitless_text( 'home_keuzes_kenmerk_2' ); ?></dt><dd><?php limitless_text( 'home_keuzes_waarde_2' ); ?></dd></div>
        </dl>
        <p class="choices__text"><?php limitless_text( 'home_keuzes_tekst_2' ); ?></p>
      </div>
      <div class="choices__photo corners" data-reveal>
        <img loading="lazy" <?php limitless_image( 'home_keuzes_foto' ); ?>>
      </div>
    </div>
  </section>

  <?php /* Reviews */ ?>
  <section class="section section--bark section--reviews" aria-labelledby="revTitle">
    <div class="wrap wrap--wide reviews" data-reviews>
      <div class="reviews__intro" data-reveal>
        <img src="<?php echo esc_url( limitless_asset( 'icons/google-lg.svg' ) ); ?>" alt="" width="30" height="30">
        <p class="eyebrow"><?php limitless_text( 'home_reviews_label' ); ?></p>
        <h2 class="h2" id="revTitle"><?php limitless_reviews_title(); ?></h2>
        <a class="text-link" href="<?php echo esc_url( limitless_site( 'google_url' ) ); ?>" rel="noopener" target="_blank"><?php limitless_text( 'home_reviews_link' ); ?></a>
      </div>
      <div class="reviews__track" tabindex="0" aria-label="Reviews">
        <?php limitless_review_cards(); ?>
      </div>
      <div class="reviews__ctrl">
        <div class="segments" aria-hidden="true"></div>
        <div class="reviews__btns">
          <button type="button" data-prev>Vorige</button>
          <button type="button" data-next>Volgende</button>
        </div>
      </div>
    </div>
  </section>

  <?php limitless_showroom( 'home_showroomblok_titel', array( 'route' => true ) ); ?>

