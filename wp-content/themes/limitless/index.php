<?php
/**
 * Text pages (privacy statement, cookie policy) and a fallback for anything without its own template.
 */
defined( 'ABSPATH' ) || exit;
if ( is_singular() ) {
	$limitless_title = single_post_title( '', false );
} elseif ( is_search() ) {
	/* translators: %s: search query */
	$limitless_title = sprintf( __( 'Zoeken: %s', 'limitless' ), get_search_query( false ) );
} else {
	$limitless_title = wp_strip_all_tags( get_the_archive_title() );
}
get_header();
?>

  <section class="lim-head" aria-labelledby="pageTitle">
    <div class="wrap">
      <nav class="crumbs" aria-label="Kruimelpad">
        <ol>
          <li><a href="<?php echo esc_url( limitless_url( 'home' ) ); ?>" aria-label="Home"><span class="i i--home" aria-hidden="true"></span></a></li>
          <li aria-current="page"><?php echo esc_html( $limitless_title ); ?></li>
        </ol>
      </nav>
      <h1 class="h1" id="pageTitle"><?php echo esc_html( $limitless_title ); ?><span class="accent">.</span></h1>
    </div>
  </section>

  <section class="section section--light is-light section--raster">
    <div class="wrap lim-text">
      <?php
      if ( have_posts() ) {
          while ( have_posts() ) {
              the_post();
              if ( is_singular() ) {
                  the_content();
              } else {
                  echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
                  the_excerpt();
              }
          }
          the_posts_pagination();
      } else {
          echo '<p>' . esc_html__( 'Niets gevonden.', 'limitless' ) . '</p>';
      }
      ?>
    </div>
  </section>
<?php
get_footer();
