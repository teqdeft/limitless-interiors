<?php
/**
 * Top bar, header with the Diensten dropdown, and the mobile menu. Content: Website-instellingen → Algemeen and Menu.
 */
defined( 'ABSPATH' ) || exit;

$shown    = is_singular() ? get_queried_object_id() : 0;
if ( is_singular( LIMITLESS_PROJECT_TYPE ) ) {
	$shown = limitless_page_id( 'projecten' ); // a project belongs to "Projecten" in the menu
}
$services = limitless_services();
$menu     = limitless_menu();
$overview = limitless_page_id( 'diensten' );
$in_group = $shown && $shown === $overview;
$active   = 0; // the service shown in the dropdown: the page being shown, else the first
foreach ( $services as $i => $service ) {
	if ( $shown && $service['id'] === $shown ) {
		$active   = $i;
		$in_group = true;
	}
}
$here = fn( $id ) => $shown && $id === $shown ? ' aria-current="page"' : '';
?>
<?php /* Topbar */ ?>
<div class="topbar">
  <p class="topbar__tagline"><?php limitless_site_text( 'topbalk_links' ); ?></p>
  <p><?php limitless_html( 'site_topbalk_rechts' ); ?></p>
</div>

<?php /* Header */ ?>
<header class="site-header" id="siteHeader">
  <div class="site-header__bar">
    <a class="logo" href="<?php echo esc_url( limitless_url( 'home' ) ); ?>" aria-label="Limitless Interiors, naar de homepage">
      <img class="logo__mark" src="<?php echo esc_url( limitless_asset( 'icons/logo-mark.svg' ) ); ?>" alt="" width="20" height="34">
      <img class="logo__word" src="<?php echo esc_url( limitless_asset( 'icons/logo-wordmark.svg' ) ); ?>" alt="" width="118" height="28">
      <img class="logo__word logo__word--sm" src="<?php echo esc_url( limitless_asset( 'icons/logo-wordmark-sm.svg' ) ); ?>" alt="" width="104" height="28">
    </a>

    <nav class="nav" aria-label="Hoofdmenu">
      <button class="nav__link<?php echo $in_group ? ' is-current' : ''; ?>" type="button" aria-expanded="false" aria-controls="dienstenMenu" data-dd-toggle>
        <?php echo esc_html( limitless_page_name( 'diensten' ) ); ?> <span class="i i--chevron" aria-hidden="true"></span>
      </button>
      <?php foreach ( $menu as $item ) : ?>
      <a class="nav__link" href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $here( $item['id'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $item['name'] ); ?></a>
      <?php endforeach; ?>
    </nav>

    <?php limitless_lang(); ?>

    <a class="btn btn--primary btn--sm site-header__cta" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>">
      <?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span>
    </a>

    <button class="burger" type="button" aria-expanded="false" aria-controls="mobileMenu" aria-label="Menu openen" data-menu-toggle>
      <span class="burger__lines" aria-hidden="true"></span>
    </button>
  </div>

  <?php /* Diensten dropdown (desktop) */ ?>
  <div class="dd" id="dienstenMenu" data-dd>
    <div class="dd__intro">
      <p class="eyebrow"><?php limitless_site_text( 'diensten_label' ); ?></p>
      <p class="h2" style="margin-top:20px"><?php limitless_title( 'site_diensten_titel' ); ?></p>
      <p><?php limitless_site_text( 'diensten_tekst' ); ?></p>
      <a class="dd__all" href="<?php echo esc_url( limitless_url( 'diensten' ) ); ?>"><?php limitless_site_text( 'diensten_link' ); ?></a>
    </div>
    <ul class="dd__list">
      <?php foreach ( $services as $i => $service ) : ?>
      <li><a class="dd__item<?php echo $i === $active ? ' is-active' : ''; ?>" href="<?php echo esc_url( $service['url'] ); ?>"<?php echo $here( $service['id'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> data-title="<?php echo esc_attr( $service['name'] ); ?>" data-text="<?php echo esc_attr( $service['text'] ); ?>"<?php echo $service['image'] ? ' data-image="' . esc_url( $service['image']['url'] ) . '"' : ''; ?>><?php echo esc_html( $service['name'] ); ?></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="dd__preview" aria-live="polite">
      <?php
      $service = $services[ $active ] ?? array( 'name' => '', 'text' => '', 'image' => null );
      $cutouts = array_filter( array_column( $services, 'image' ) );
      ?>
      <div class="dd__cut<?php echo $service['image'] ? ' has-image' : ''; ?>"><span>Cut-out volgt: <span data-dd-name><?php echo esc_html( $service['name'] ); ?></span></span><?php if ( $cutouts ) : // assets/js/wp.js shows the picture of the service under the mouse ?><img class="lim-cut" src="<?php echo esc_url( ( $service['image'] ? $service['image'] : reset( $cutouts ) )['url'] ); ?>" alt="" loading="lazy" data-dd-image><?php endif; ?></div>
      <p class="h3"><span data-dd-title><?php echo esc_html( $service['name'] ); ?></span><span class="accent">.</span></p>
      <p data-dd-text><?php echo esc_html( $service['text'] ); ?></p>
    </div>
  </div>
</header>

<?php /* Mobile / tablet menu */ ?>
<div class="mmenu" id="mobileMenu" data-menu aria-label="Menu" role="dialog" aria-modal="true">
  <div class="glows" aria-hidden="true">
    <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/menu-a1.svg' ) ); ?>" alt="" style="left:-30%;top:48%;width:110%;height:62%">
    <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/menu-a2.svg' ) ); ?>" alt="" style="left:30%;top:-8%;width:110%;height:60%">
    <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/menu-a3.svg' ) ); ?>" alt="" style="left:5%;top:18%;width:90%;height:64%">
    <img class="glow" src="<?php echo esc_url( limitless_asset( 'icons/menu-a4.svg' ) ); ?>" alt="" style="left:-30%;top:-8%;width:70%;height:46%">
  </div>
  <div class="mmenu__inner">
    <div class="mmenu__group">
      <div class="mmenu__row">
        <a class="mmenu__big" href="<?php echo esc_url( limitless_url( 'diensten' ) ); ?>"<?php echo $here( $overview ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( limitless_page_name( 'diensten' ) ); ?></a>
        <button class="mmenu__toggle" type="button" aria-expanded="false" aria-controls="mmenuSub" aria-label="Diensten uitklappen"></button>
      </div>
      <div class="mmenu__sub" id="mmenuSub" hidden>
        <?php foreach ( $services as $service ) : ?>
        <a href="<?php echo esc_url( $service['url'] ); ?>"<?php echo $here( $service['id'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $service['name'] ); ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <ul class="mmenu__list">
      <?php foreach ( $menu as $item ) : ?>
      <li><a class="mmenu__big" href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $here( $item['id'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $item['name'] ); ?></a></li>
      <?php endforeach; ?>
    </ul>
    <?php limitless_lang(); ?>
    <div class="mmenu__ctas">
      <a class="btn btn--primary" href="<?php echo esc_url( limitless_url( 'showroom', 'afspraak' ) ); ?>"><?php limitless_site_text( 'cta_bezoek' ); ?> <span class="i i--arrow" aria-hidden="true"></span></a>
      <button class="btn btn--outline" type="button" data-callback-open><?php limitless_site_text( 'cta_terugbellen' ); ?> <span class="i i--arrow" aria-hidden="true"></span></button>
    </div>
    <p class="mmenu__contact"><a href="<?php echo esc_url( limitless_tel_url() ); ?>"><?php limitless_site_text( 'telefoon' ); ?></a> · <a href="<?php echo esc_url( limitless_whatsapp_url() ); ?>">WhatsApp</a></p>
  </div>
</div>
