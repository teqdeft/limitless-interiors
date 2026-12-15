<?php
/**
 * The "Bel me terug" window, opened by every [data-callback-open] button. The form is made in Contact Form 7.
 */
defined( 'ABSPATH' ) || exit;
?>
<dialog class="callback" id="callback" aria-labelledby="cbTitle">
  <div class="callback__aurora" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
  <button class="callback__close" type="button" aria-label="Sluiten" data-callback-close><span class="i i--close" aria-hidden="true"></span></button>
  <h2 class="h2" id="cbTitle"><?php limitless_title( 'site_terugbel_titel' ); ?></h2>
  <p class="callback__lead"><?php limitless_site_text( 'terugbel_tekst' ); ?></p>
  <?php limitless_form( 'terugbellen' ); ?>
  <p class="callback__alt">Liever zelf bellen? <a href="<?php echo esc_url( limitless_tel_url() ); ?>"><?php limitless_site_text( 'telefoon' ); ?></a> of stuur een <a href="<?php echo esc_url( limitless_whatsapp_url() ); ?>" rel="noopener" target="_blank">WhatsApp</a>.</p>
</dialog>
