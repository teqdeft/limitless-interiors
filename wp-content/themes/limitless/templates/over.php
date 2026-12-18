<?php
/**
 * Over ons: the sections of the page. Texts and photos: inc/content/over.php (edited in WordPress).
 *
 * Generated from html-backup/over-ons.html by design-data/tools/build-theme.js.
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
      <h1 class="h1" id="pageTitle"><?php limitless_title( 'over_hero_titel' ); ?></h1>
      <p class="sp-hero__lead"><?php limitless_text( 'over_hero_tekst' ); ?></p>
      <div class="btn-row btn-row--stack">
        <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
        <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
      </div>
      <?php limitless_rating(); ?>
    </div>
    <div class="sp-hero__photo">
      <img fetchpriority="high" <?php limitless_image( 'over_hero_foto' ); ?>>
    </div>
  </section>

  <?php /* De mensen */ ?>
  <section class="section section--light is-light section--raster section--ppl" aria-labelledby="pplTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap">
      <div data-reveal>
        <p class="eyebrow"><?php limitless_text( 'over_de_mensen_label' ); ?></p>
        <h2 class="h2" id="pplTitle"><?php limitless_title( 'over_de_mensen_titel' ); ?></h2>
      </div>
      <ul class="ppl" data-carousel="ppl">
        <li class="person" data-reveal>
          <div class="person__photo person__photo--cut">
            <img loading="lazy" <?php limitless_image( 'over_de_mensen_foto' ); ?>>
          </div>
          <p class="person__num">01</p>
          <h3 class="person__name"><?php limitless_text( 'over_de_mensen_kop' ); ?><span class="accent">.</span></h3>
          <p class="person__text"><?php limitless_text( 'over_de_mensen_tekst' ); ?></p>
        </li>
        <li class="person" data-reveal>
          <div class="person__photo<?php echo limitless_has_image( 'over_de_mensen_foto_2' ) ? '' : ' person__photo--ph'; ?>"><?php if ( limitless_has_image( 'over_de_mensen_foto_2' ) ) : ?><img class="lim-photo" <?php limitless_image( 'over_de_mensen_foto_2' ); ?> loading="lazy"><?php else : ?>
            <p>Foto volgt: Aleks op de bouw</p>
          <?php endif; ?></div>
          <p class="person__num">02</p>
          <h3 class="person__name"><?php limitless_text( 'over_de_mensen_kop_2' ); ?><span class="accent">.</span></h3>
          <p class="person__text"><?php limitless_text( 'over_de_mensen_tekst_2' ); ?></p>
        </li>
        <li class="person" data-reveal>
          <div class="person__photo<?php echo limitless_has_image( 'over_de_mensen_foto_3' ) ? '' : ' person__photo--ph'; ?>"><?php if ( limitless_has_image( 'over_de_mensen_foto_3' ) ) : ?><img class="lim-photo" <?php limitless_image( 'over_de_mensen_foto_3' ); ?> loading="lazy"><?php else : ?>
            <p>Foto volgt: het team</p>
          <?php endif; ?></div>
          <p class="person__num">03</p>
          <h3 class="person__name"><?php limitless_text( 'over_de_mensen_kop_3' ); ?><span class="accent">.</span></h3>
          <p class="person__text"><?php limitless_text( 'over_de_mensen_tekst_3' ); ?></p>
        </li>
      </ul>
      <div class="carousel-ctrl" data-carousel-ctrl="ppl">
        <button type="button" data-prev aria-label="Vorige persoon"><span class="i i--prev" aria-hidden="true"></span></button>
        <div class="progress" aria-hidden="true"><span></span></div>
        <button type="button" data-next aria-label="Volgende persoon"><span class="i i--next" aria-hidden="true"></span></button>
      </div>
    </div>
  </section>

  <?php /* Het verhaal */ ?>
  <section class="story" aria-labelledby="storyLabel">
    <div class="story__photo">
      <img loading="lazy" <?php limitless_image( 'over_het_verhaal_foto' ); ?>>
      <blockquote class="story__quote">
        <p><?php limitless_title( 'over_het_verhaal_tekst' ); ?></p>
      </blockquote>
    </div>
    <div class="story__body" data-tabs>
      <div class="story__glows" aria-hidden="true">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/verhaal-a1.svg' ) ); ?>" alt="" style="left:-12.5%;top:51.45%;width:65%;height:57.1%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/verhaal-a2.svg' ) ); ?>" alt="" style="left:25.5%;top:-8.55%;width:67%;height:57.1%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/verhaal-a3.svg' ) ); ?>" alt="" style="left:11.5%;top:11.45%;width:55%;height:63.1%">
        <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/verhaal-a4.svg' ) ); ?>" alt="" style="left:-12.5%;top:-8.55%;width:45%;height:45.1%">
      </div>
      <p class="eyebrow" id="storyLabel"><?php limitless_text( 'over_het_verhaal_label' ); ?></p>
      <div class="story__tabs" role="tablist" aria-label="Kies wiens verhaal je leest">
        <button type="button" role="tab" id="tab-jovana" aria-selected="true" aria-controls="verhaal-jovana"><?php limitless_text( 'over_het_verhaal_knop' ); ?></button>
        <button type="button" role="tab" id="tab-aleks" aria-selected="false" aria-controls="verhaal-aleks" tabindex="-1"><?php limitless_text( 'over_het_verhaal_knop_2' ); ?></button>
      </div>
      <div class="story__panels">
      <div class="story__panel is-active" id="verhaal-jovana" role="tabpanel" aria-labelledby="tab-jovana" tabindex="0">
        <h2 class="h2"><?php limitless_title( 'over_het_verhaal_titel' ); ?></h2>
        <p><?php limitless_text( 'over_het_verhaal_tekst_2' ); ?></p>
        <p><?php limitless_text( 'over_het_verhaal_tekst_3' ); ?></p>
        <p><?php limitless_text( 'over_het_verhaal_tekst_4' ); ?></p>
        <p><?php limitless_text( 'over_het_verhaal_tekst_5' ); ?></p>
        <div class="story__sign">
          <p class="story__name"><?php limitless_text( 'over_het_verhaal_tekst_6' ); ?></p>
          <p><?php limitless_text( 'over_het_verhaal_tekst_7' ); ?></p>
        </div>
      </div>
      <div class="story__panel" id="verhaal-aleks" role="tabpanel" aria-labelledby="tab-aleks" tabindex="0">
        <h2 class="h2"><?php limitless_title( 'over_het_verhaal_titel_2' ); ?></h2>
        <p><?php limitless_text( 'over_het_verhaal_tekst_8' ); ?></p>
        <p><?php limitless_text( 'over_het_verhaal_tekst_9' ); ?></p>
        <div class="story__sign">
          <p class="story__name"><?php limitless_text( 'over_het_verhaal_tekst_10' ); ?></p>
          <p><?php limitless_text( 'over_het_verhaal_tekst_11' ); ?></p>
        </div>
      </div>
      </div>
    </div>
  </section>

  <?php /* Meer dan een mooi ontwerp */ ?>
  <section class="stand" aria-labelledby="standTitle">
    <div class="stand__body">
      <h2 class="h2" id="standTitle" data-reveal><?php limitless_title( 'over_meer_dan_een_mooi_ontwerp_titel' ); ?></h2>
      <ol class="stand__list">
        <li data-reveal>
          <span class="stand__num" aria-hidden="true">01</span>
          <div>
            <h3><?php limitless_text( 'over_meer_dan_een_mooi_ontwerp_kop' ); ?></h3>
            <p><?php limitless_text( 'over_meer_dan_een_mooi_ontwerp_tekst' ); ?></p>
          </div>
        </li>
        <li data-reveal>
          <span class="stand__num" aria-hidden="true">02</span>
          <div>
            <h3><?php limitless_text( 'over_meer_dan_een_mooi_ontwerp_kop_2' ); ?></h3>
            <p><?php limitless_text( 'over_meer_dan_een_mooi_ontwerp_tekst_2' ); ?></p>
          </div>
        </li>
        <li data-reveal>
          <span class="stand__num" aria-hidden="true">03</span>
          <div>
            <h3><?php limitless_text( 'over_meer_dan_een_mooi_ontwerp_kop_3' ); ?></h3>
            <p><?php limitless_text( 'over_meer_dan_een_mooi_ontwerp_tekst_3' ); ?></p>
          </div>
        </li>
      </ol>
    </div>
    <div class="stand__photo">
      <img loading="lazy" <?php limitless_image( 'over_meer_dan_een_mooi_ontwerp_foto' ); ?>>
    </div>
  </section>

  <?php /* Reviews */ ?>
  <section class="section section--light is-light section--raster section--reviews section--rv-light" aria-labelledby="revTitle">
    <img class="glow glow--al" src="<?php echo esc_url( limitless_asset( 'icons/glow-light.svg' ) ); ?>" alt="" aria-hidden="true">
    <div class="wrap wrap--wide reviews" data-reviews>
      <div class="reviews__intro" data-reveal>
        <img src="<?php echo esc_url( limitless_asset( 'icons/google-lg.svg' ) ); ?>" alt="" width="30" height="30">
        <p class="eyebrow"><?php limitless_text( 'over_reviews_label' ); ?></p>
        <h2 class="h2" id="revTitle"><?php limitless_reviews_title(); ?></h2>
        <a class="text-link" href="<?php echo esc_url( limitless_site( 'google_url' ) ); ?>" rel="noopener" target="_blank"><?php limitless_text( 'over_reviews_link' ); ?></a>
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

  <?php limitless_showroom( 'over_showroomblok_titel' ); ?>

