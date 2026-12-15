<?php
/**
 * Page not found. Texts: Website-instellingen → 404.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>

  <section class="e404" aria-labelledby="pageTitle">
    <div class="glows" aria-hidden="true">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a1.svg' ) ); ?>" alt="" style="left:-6.25%;top:50%;width:52.5%;height:60%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a2.svg' ) ); ?>" alt="" style="left:31.75%;top:-10%;width:54.5%;height:60%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a3.svg' ) ); ?>" alt="" style="left:17.75%;top:10%;width:42.5%;height:66%">
      <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/aurora-a4.svg' ) ); ?>" alt="" style="left:-6.25%;top:-10%;width:32.5%;height:48%">
    </div>

    <div class="e404__stage">
      <img class="e404__ghost" src="<?php echo esc_url( limitless_asset( 'icons/logo-mark-ghost.svg' ) ); ?>" alt="" aria-hidden="true">
      <span class="e404__four e404__four--l" aria-hidden="true">4<img class="e404__arrow" src="<?php echo esc_url( limitless_asset( 'icons/arrow-big-se.svg' ) ); ?>" alt=""></span>
      <span class="e404__zero" aria-hidden="true"></span>

      <div class="e404__card">
        <img class="e404__mark" src="<?php echo esc_url( limitless_asset( 'icons/logo-mark-dark.svg' ) ); ?>" alt="" aria-hidden="true" width="32" height="57">
        <p class="e404__code">404</p>
        <h1 class="e404__title" id="pageTitle"><?php limitless_title( 'site_404_titel', 'e404__accent' ); ?></h1>
        <p class="e404__text"><?php limitless_site_text( '404_tekst' ); ?></p>
        <ul class="e404__links">
          <li><a class="e404-link e404-link--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="e404-link__arr" aria-hidden="true"><span class="i i--arrow"></span></span></a></li>
          <?php foreach ( array( 'diensten', 'projecten' ) as $limitless_key ) : ?>
          <li><a class="e404-link" href="<?php echo esc_url( limitless_url( $limitless_key ) ); ?>"><?php echo esc_html( limitless_page_name( $limitless_key ) ); ?> <span class="e404-link__arr" aria-hidden="true"><span class="i i--arrow"></span></span></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <span class="e404__four e404__four--r" aria-hidden="true">4<img class="e404__arrow" src="<?php echo esc_url( limitless_asset( 'icons/arrow-big-nw.svg' ) ); ?>" alt=""></span>
    </div>
  </section>
<?php
get_footer();
