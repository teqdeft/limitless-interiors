<?php
/**
 * Projecten: the sections of the page. Texts and photos: inc/content/projecten.php (edited in WordPress).
 *
 * Generated from html-backup/projecten.html by design-data/tools/build-theme.js.
 */
defined( 'ABSPATH' ) || exit;
?>

  <?php /* Hero */ ?>
  <section class="pj-hero" aria-labelledby="pageTitle">
    <img class="pj-hero__bg" fetchpriority="high" <?php limitless_image( 'projecten_hero_foto' ); ?>>
    <div class="pj-hero__in">
      <nav class="crumbs" aria-label="Kruimelpad">
        <ol>
          <li><a href="<?php echo esc_url( limitless_url( 'home' ) ); ?>" aria-label="Home"><span class="i i--home" aria-hidden="true"></span></a></li>
          <li aria-current="page"><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></li>
        </ol>
      </nav>
      <div class="pj-hero__foot">
        <div class="pj-hero__text">
          <h1 class="h1" id="pageTitle"><?php limitless_text( 'projecten_hero_titel' ); ?><span class="accent">.</span></h1>
          <p class="pj-hero__lead"><?php limitless_text( 'projecten_hero_tekst' ); ?></p>
        </div>
        <?php limitless_project_feature( 'projecten_uitgelicht' ); ?>
      </div>
    </div>
    <span class="scroll-hint" aria-hidden="true">Scroll</span>
  </section>

  <?php /* Projectoverzicht */ ?>
  <section class="section section--light is-light section--raster pj-list" aria-labelledby="listTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <h2 class="sr-only" id="listTitle">Onze projecten</h2>
      <?php limitless_project_rows( 'projecten_overzicht' ); ?>
    </div>
  </section>

  <?php /* Meer projecten */ ?>
  <section class="section section--bark strook" aria-labelledby="strookTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:50.01%;width:52.5%;height:59.98%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-9.99%;width:54.5%;height:59.98%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:10.01%;width:42.5%;height:65.98%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-9.99%;width:32.5%;height:47.98%">
    </div>
    <div class="wrap">
      <h2 class="sr-only" id="strookTitle">Meer projecten</h2>
      <ul class="strook__track" data-carousel="strook" tabindex="0" aria-label="Meer projecten"><?php limitless_project_strip( 'projecten_strook' ); ?></ul>
      <div class="carousel-ctrl strook__ctrl" data-carousel-ctrl="strook">
        <button type="button" data-prev aria-label="Vorige projecten"><span class="i i--chev-prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende projecten"><span class="i i--chev-next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Reviews */ ?>
  <section class="section section--light is-light section--raster section--reviews pj-reviews" aria-labelledby="revTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap wrap--wide reviews" data-reviews>
      <div class="reviews__intro" data-reveal>
        <img src="<?php echo esc_url( limitless_asset( 'icons/google-lg.svg' ) ); ?>" alt="" width="30" height="30">
        <p class="eyebrow"><?php limitless_text( 'projecten_reviews_label' ); ?></p>
        <h2 class="h2" id="revTitle"><?php limitless_reviews_title(); ?></h2>
        <a class="text-link" href="<?php echo esc_url( limitless_site( 'google_url' ) ); ?>" rel="noopener" target="_blank"><?php limitless_text( 'projecten_reviews_link' ); ?></a>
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

  <?php limitless_showroom( 'projecten_showroomblok_titel' ); ?>

