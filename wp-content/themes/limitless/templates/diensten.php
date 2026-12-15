<?php
/**
 * Diensten: the sections of the page. Texts and photos: inc/content/diensten.php (edited in WordPress).
 *
 * Generated from html-backup/diensten.html by design-data/tools/build-theme.js.
 */
defined( 'ABSPATH' ) || exit;
?>

  <?php /* Hero */ ?>
  <section class="hero-center" aria-labelledby="pageTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:53.7%;width:52.5%;height:52.6%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-6.3%;width:54.5%;height:52.6%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:13.7%;width:42.5%;height:58.6%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-6.3%;width:32.5%;height:40.6%">
    </div>
    <div class="hero-center__text">
      <nav class="crumbs" aria-label="Kruimelpad">
        <ol>
          <li><a href="<?php echo esc_url( limitless_url( 'home' ) ); ?>" aria-label="Home"><span class="i i--home" aria-hidden="true"></span></a></li>
          <li aria-current="page"><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></li>
        </ol>
      </nav>
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'diensten_hero_titel' ); ?><span class="accent">.</span></h1>
      <p class="hero-center__lead"><?php limitless_text( 'diensten_hero_tekst' ); ?></p>
      <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
    </div>
    <div class="hero-center__photo">
      <img fetchpriority="high" <?php limitless_image( 'diensten_hero_foto' ); ?>>
    </div>
  </section>

  <?php /* Band */ ?>
  <div class="bands bands--one" aria-label="Kort over ons">
    <div class="band band--a">
      <ul class="band__track" data-marquee><?php limitless_band( limitless_site_rows( 'band' ) ); ?></ul>
    </div>
  </div>

  <?php /* Onze diensten */ ?>
  <section class="section section--light is-light section--raster section--services" aria-labelledby="dienstenTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <h2 class="h2" id="dienstenTitle" data-reveal><?php limitless_text( 'diensten_onze_diensten_titel' ); ?><span class="accent">.</span></h2>
      <ul class="services" data-carousel="diensten">
        <li class="service">
          <span class="service__num">01</span>
          <h3 class="service__title"><?php limitless_text( 'diensten_onze_diensten_kop' ); ?></h3>
          <div class="service__body">
            <p><?php limitless_text( 'diensten_onze_diensten_tekst' ); ?></p>
            <a class="text-link" href="<?php echo esc_url( limitless_url( 'keukens' ) ); ?>"><?php limitless_text( 'diensten_onze_diensten_link' ); ?></a>
          </div>
          <div class="service__photo corners"><img loading="lazy" <?php limitless_image( 'diensten_onze_diensten_foto' ); ?>></div>
        </li>
        <li class="service">
          <span class="service__num">02</span>
          <h3 class="service__title"><?php limitless_text( 'diensten_onze_diensten_kop_2' ); ?></h3>
          <div class="service__body">
            <p><?php limitless_text( 'diensten_onze_diensten_tekst_2' ); ?></p>
            <a class="text-link" href="<?php echo esc_url( limitless_url( 'kasten' ) ); ?>"><?php limitless_text( 'diensten_onze_diensten_link_2' ); ?></a>
          </div>
          <div class="service__photo corners"><img loading="lazy" <?php limitless_image( 'diensten_onze_diensten_foto_2' ); ?>></div>
        </li>
        <li class="service">
          <span class="service__num">03</span>
          <h3 class="service__title"><?php limitless_text( 'diensten_onze_diensten_kop_3' ); ?></h3>
          <div class="service__body">
            <p><?php limitless_text( 'diensten_onze_diensten_tekst_3' ); ?></p>
            <a class="text-link" href="<?php echo esc_url( limitless_url( 'interieurs' ) ); ?>"><?php limitless_text( 'diensten_onze_diensten_link_3' ); ?></a>
          </div>
          <div class="service__photo corners"><img loading="lazy" <?php limitless_image( 'diensten_onze_diensten_foto_3' ); ?>></div>
        </li>
        <li class="service">
          <span class="service__num">04</span>
          <h3 class="service__title"><?php limitless_text( 'diensten_onze_diensten_kop_4' ); ?></h3>
          <div class="service__body">
            <p><?php limitless_text( 'diensten_onze_diensten_tekst_4' ); ?></p>
            <a class="text-link" href="<?php echo esc_url( limitless_url( 'vloeren' ) ); ?>"><?php limitless_text( 'diensten_onze_diensten_link_4' ); ?></a>
          </div>
          <div class="service__photo corners"><img loading="lazy" <?php limitless_image( 'diensten_onze_diensten_foto_4' ); ?>></div>
        </li>
        <li class="service">
          <span class="service__num">05</span>
          <h3 class="service__title"><?php limitless_text( 'diensten_onze_diensten_kop_5' ); ?></h3>
          <div class="service__body">
            <p><?php limitless_text( 'diensten_onze_diensten_tekst_5' ); ?></p>
            <a class="text-link" href="<?php echo esc_url( limitless_url( 'meubels' ) ); ?>"><?php limitless_text( 'diensten_onze_diensten_link_5' ); ?></a>
          </div>
          <div class="service__photo corners"><img loading="lazy" <?php limitless_image( 'diensten_onze_diensten_foto_5' ); ?>></div>
        </li>
        <li class="service">
          <span class="service__num">06</span>
          <h3 class="service__title"><?php limitless_text( 'diensten_onze_diensten_kop_6' ); ?></h3>
          <div class="service__body">
            <p><?php limitless_text( 'diensten_onze_diensten_tekst_6' ); ?></p>
            <a class="text-link" href="<?php echo esc_url( limitless_url( 'badkamers' ) ); ?>"><?php limitless_text( 'diensten_onze_diensten_link_6' ); ?></a>
          </div>
          <div class="service__photo corners"><?php if ( limitless_has_image( 'diensten_onze_diensten_foto_6' ) ) : ?><img class="lim-photo" <?php limitless_image( 'diensten_onze_diensten_foto_6' ); ?> loading="lazy"><?php else : ?><span class="service__ph">Foto volgt</span><?php endif; ?></div>
        </li>
        <li class="service">
          <span class="service__num">07</span>
          <h3 class="service__title"><?php limitless_text( 'diensten_onze_diensten_kop_7' ); ?></h3>
          <div class="service__body">
            <p><?php limitless_text( 'diensten_onze_diensten_tekst_7' ); ?></p>
            <a class="text-link" href="<?php echo esc_url( limitless_url( 'ontwerp' ) ); ?>"><?php limitless_text( 'diensten_onze_diensten_link_7' ); ?></a>
          </div>
          <div class="service__photo corners"><?php if ( limitless_has_image( 'diensten_onze_diensten_foto_7' ) ) : ?><img class="lim-photo" <?php limitless_image( 'diensten_onze_diensten_foto_7' ); ?> loading="lazy"><?php else : ?><span class="service__ph">Foto volgt</span><?php endif; ?></div>
        </li>
      </ul>
      <div class="carousel-ctrl" data-carousel-ctrl="diensten">
        <button type="button" data-prev aria-label="Vorige dienst"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende dienst"><span class="i i--next" aria-hidden="true"></span></button>
      </div>

      <div class="nudge corners" data-reveal>
        <div class="glows" aria-hidden="true">
          <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/wide-a1.svg' ) ); ?>" alt="" style="left:-4.59%;top:32.73%;width:49.18%;height:94.55%">
          <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/wide-a2.svg' ) ); ?>" alt="" style="left:33.41%;top:-27.27%;width:51.18%;height:94.55%">
          <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/wide-a3.svg' ) ); ?>" alt="" style="left:19.41%;top:-7.27%;width:39.17%;height:100.55%">
          <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/wide-a4.svg' ) ); ?>" alt="" style="left:-4.59%;top:-27.27%;width:29.18%;height:82.55%">
        </div>
        <img class="nudge__photo" loading="lazy" <?php limitless_image( 'diensten_onze_diensten_foto_8' ); ?>>
        <div class="nudge__text">
          <h3 class="h2"><?php limitless_title( 'diensten_onze_diensten_titel_2' ); ?></h3>
          <p><?php limitless_text( 'diensten_onze_diensten_tekst_8' ); ?></p>
        </div>
        <a class="btn btn--deep" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
      </div>
    </div>
  </section>

  <?php /* Foto */ ?>
  <div class="band-photo" data-reveal>
    <img loading="lazy" <?php limitless_image( 'diensten_foto_foto' ); ?>>
  </div>

  <?php /* Los of compleet */ ?>
  <section class="section section--dark section--duo" aria-labelledby="losTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:51.86%;width:52.5%;height:56.27%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-8.14%;width:54.5%;height:56.27%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:11.86%;width:42.5%;height:62.28%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-8.14%;width:32.5%;height:44.28%">
    </div>
    <div class="wrap">
      <h2 class="h2" id="losTitle" data-reveal><?php limitless_title( 'diensten_los_of_compleet_titel' ); ?></h2>
      <div class="duo">
        <article class="duo__item" data-reveal>
          <div class="duo__photo corners"><img loading="lazy" <?php limitless_image( 'diensten_los_of_compleet_foto' ); ?>></div>
          <span class="num-tag">01</span>
          <h3 class="duo__title"><?php limitless_text( 'diensten_los_of_compleet_kop' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'diensten_los_of_compleet_tekst' ); ?></p>
          <p class="duo__note"><?php limitless_text( 'diensten_los_of_compleet_tekst_2' ); ?></p>
        </article>
        <article class="duo__item" data-reveal>
          <div class="duo__photo corners"><img loading="lazy" <?php limitless_image( 'diensten_los_of_compleet_foto_2' ); ?>></div>
          <span class="num-tag">02</span>
          <h3 class="duo__title"><?php limitless_text( 'diensten_los_of_compleet_kop_2' ); ?><span class="accent">.</span></h3>
          <p><?php limitless_text( 'diensten_los_of_compleet_tekst_3' ); ?></p>
          <a class="text-link duo__link" href="<?php echo esc_url( limitless_url( 'interieurs' ) ); ?>"><?php limitless_text( 'diensten_los_of_compleet_link' ); ?></a>
        </article>
      </div>
    </div>
  </section>

  <?php limitless_showroom( 'diensten_showroomblok_titel' ); ?>

