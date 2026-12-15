<?php
/**
 * Footer. Content: Website-instellingen → Footer, Contact and Openingstijden.
 */
defined( 'ABSPATH' ) || exit;
?>
<footer class="footer">
  <div class="glows" aria-hidden="true">
    <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/foot-f1.svg' ) ); ?>" alt="" style="left:-5.56%;top:-8.43%;width:47.11%;height:76.87%">
    <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/foot-f2.svg' ) ); ?>" alt="" style="left:28.44%;top:21.56%;width:47.11%;height:86.87%">
    <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/foot-f3.svg' ) ); ?>" alt="" style="left:58.44%;top:-8.43%;width:47.11%;height:71.87%">
    <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/foot-f4.svg' ) ); ?>" alt="" style="left:72.44%;top:41.57%;width:33.11%;height:66.86%">
    <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/foot-f5.svg' ) ); ?>" alt="" style="left:8.44%;top:46.56%;width:41.11%;height:61.87%">
  </div>
  <div class="footer__frame corners">
    <p class="footer__tag"><?php limitless_site_text( 'footer_slogan' ); ?><span class="accent">.</span></p>
    <div class="footer__cols">
      <div>
        <h2><?php limitless_site_text( 'footer_bedrijf' ); ?></h2>
        <address class="footer__addr"><?php limitless_address( true ); ?></address>
        <a class="footer__phone" href="<?php echo esc_url( limitless_tel_url() ); ?>"><?php limitless_site_text( 'telefoon' ); ?></a>
        <p class="footer__hours"><?php limitless_site_text( 'open_footer' ); ?></p>
        <div class="socials">
          <?php foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'pinterest' => 'Pinterest' ) as $social => $name ) : ?>
          <a href="<?php echo esc_url( limitless_site( $social ) ); ?>" rel="noopener" target="_blank" aria-label="<?php echo esc_attr( $name ); ?>"><span class="i i--<?php echo esc_attr( $social ); ?>" aria-hidden="true"></span></a>
          <?php endforeach; ?>
        </div>
      </div>
      <nav aria-labelledby="fOntdekken">
        <h2 id="fOntdekken"><?php limitless_site_text( 'footer_links_titel' ); ?></h2>
        <ul>
          <?php limitless_link_items( limitless_site_rows( 'footer_links' ) ); ?>
        </ul>
      </nav>
      <nav aria-labelledby="fDiensten">
        <h2 id="fDiensten"><?php limitless_site_text( 'footer_diensten_titel' ); ?></h2>
        <ul>
          <?php foreach ( limitless_services() as $service ) : ?>
          <li><a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['name'] ); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <nav aria-labelledby="fContact">
        <h2 id="fContact"><?php limitless_site_text( 'footer_contact_titel' ); ?></h2>
        <ul>
          <?php limitless_link_items( limitless_site_rows( 'footer_contact' ) ); ?>
          <li><a href="<?php echo esc_url( limitless_whatsapp_url() ); ?>" rel="noopener" target="_blank">WhatsApp</a></li>
        </ul>
      </nav>
    </div>
    <div class="footer__bottom">
      <p><?php echo esc_html( str_replace( '{jaar}', wp_date( 'Y' ), limitless_site( 'footer_copyright' ) ) ); ?></p>
      <p class="footer__legal"><a href="<?php echo esc_url( limitless_legal_url( 'privacy' ) ); ?>"><?php limitless_site_text( 'privacy_naam' ); ?></a><a href="<?php echo esc_url( limitless_legal_url( 'cookies' ) ); ?>"><?php limitless_site_text( 'cookies_naam' ); ?></a></p>
      <a class="totop" href="#main" aria-label="Terug naar boven" data-totop><span class="i i--up" aria-hidden="true"></span></a>
    </div>
  </div>
  <p class="footer__word" aria-hidden="true">LIMITLESS INTERIORS</p>
</footer>
