<?php
/**
 * Bedankt: the sections of the page. Texts and photos: inc/content/bedankt.php (edited in WordPress).
 *
 * Generated from html-backup/bedankt.html by design-data/tools/build-theme.js.
 */
defined( 'ABSPATH' ) || exit;
?>

  <?php /* Bedankt */ ?>
  <section class="bd" aria-labelledby="pageTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:51.21%;width:52.5%;height:57.58%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-8.79%;width:54.5%;height:57.58%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:11.21%;width:42.5%;height:63.57%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-8.79%;width:32.5%;height:45.58%">
    </div>

    <div class="bd__grid">
      <div class="bd__main">
        <div class="bd__badge" aria-hidden="true"><span><span class="i i--check"></span></span></div>
        <h1 class="h1" id="pageTitle"><?php limitless_title( 'bedankt_bedankt_titel' ); ?></h1>
        <p class="bd__lead"><?php limitless_text( 'bedankt_bedankt_tekst' ); ?></p>

        <h2 class="eyebrow bd__eyebrow" id="stepsTitle"><?php limitless_text( 'bedankt_bedankt_titel_2' ); ?></h2>
        <ol class="bd-steps" aria-labelledby="stepsTitle">
          <li class="is-done">
            <h3><?php limitless_text( 'bedankt_bedankt_kop' ); ?></h3>
            <p><?php limitless_text( 'bedankt_bedankt_tekst_2' ); ?></p>
          </li>
          <li>
            <h3><?php limitless_text( 'bedankt_bedankt_kop_2' ); ?></h3>
            <p><?php limitless_text( 'bedankt_bedankt_tekst_3' ); ?></p>
          </li>
          <li>
            <h3><?php limitless_text( 'bedankt_bedankt_kop_3' ); ?></h3>
            <p><?php limitless_text( 'bedankt_bedankt_tekst_4' ); ?></p>
          </li>
        </ol>
      </div>

      <div class="bd__side">
        <div class="bd-host">
          <img <?php limitless_image( 'bedankt_bedankt_foto' ); ?>>
          <div class="bd-host__text">
            <p class="bd-host__label"><?php limitless_text( 'bedankt_bedankt_tekst_5' ); ?></p>
            <p class="bd-host__name"><?php limitless_text( 'bedankt_bedankt_tekst_6' ); ?></p>
            <p class="bd-host__intro"><?php limitless_text( 'bedankt_bedankt_tekst_7' ); ?></p>
            <p class="bd-host__address"><?php limitless_address( false ); ?></p>
          </div>
        </div>

        <ul class="bd-links" aria-label="In de tussentijd">
          <li>
            <a class="bd-link" href="<?php echo esc_url( limitless_url( 'projecten' ) ); ?>">
              <img loading="lazy" <?php limitless_image( 'bedankt_bedankt_foto_2' ); ?>>
              <span class="bd-link__body">
                <span class="bd-link__text">
                  <span class="bd-link__eyebrow"><?php limitless_text( 'bedankt_bedankt_tekst_8' ); ?></span>
                  <span class="bd-link__title"><?php limitless_text( 'bedankt_bedankt_tekst_9' ); ?></span>
                  <span class="bd-link__desc"><?php limitless_text( 'bedankt_bedankt_tekst_10' ); ?></span>
                </span>
                <span class="bd-link__arr" aria-hidden="true"><span class="i i--arrow"></span></span>
              </span>
            </a>
          </li>
          <li>
            <a class="bd-link" href="<?php echo esc_url( limitless_url( 'ontdek' ) ); ?>">
              <img loading="lazy" <?php limitless_image( 'bedankt_bedankt_foto_3' ); ?>>
              <span class="bd-link__body">
                <span class="bd-link__text">
                  <span class="bd-link__eyebrow"><?php limitless_text( 'bedankt_bedankt_tekst_11' ); ?></span>
                  <span class="bd-link__title"><?php limitless_text( 'bedankt_bedankt_tekst_12' ); ?></span>
                  <span class="bd-link__desc"><?php limitless_text( 'bedankt_bedankt_tekst_13' ); ?></span>
                </span>
                <span class="bd-link__arr" aria-hidden="true"><span class="i i--arrow"></span></span>
              </span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </section>

