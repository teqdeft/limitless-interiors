<?php
/**
 * Reviews: a post type with the name of the customer as title. The reviews are shown on the home page, Projecten and
 * Over ons, in the order of the list in the admin. They have no page of their own.
 */

defined( 'ABSPATH' ) || exit;

const LIMITLESS_REVIEW_TYPE = 'review';

function limitless_register_reviews() {
	register_post_type(
		LIMITLESS_REVIEW_TYPE,
		array(
			'labels'          => array(
				'name'               => 'Reviews',
				'singular_name'      => 'Review',
				'add_new'            => 'Nieuwe review',
				'add_new_item'       => 'Nieuwe review',
				'edit_item'          => 'Review bewerken',
				'new_item'           => 'Nieuwe review',
				'search_items'       => 'Reviews zoeken',
				'not_found'          => 'Geen reviews gevonden',
				'not_found_in_trash' => 'Geen reviews in de prullenbak',
				'all_items'          => 'Alle reviews',
				'menu_name'          => 'Reviews',
			),
			'public'          => false,
			'show_ui'         => true,
			'menu_position'   => 21,
			'menu_icon'       => 'dashicons-star-filled',
			'supports'        => array( 'title', 'page-attributes' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'limitless_register_reviews' );

function limitless_reviews() {
	return get_posts( array( 'post_type' => LIMITLESS_REVIEW_TYPE, 'numberposts' => 30, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'ASC', 'ID' => 'ASC' ) ) );
}

/** The review cards. */
function limitless_review_cards() {
	foreach ( limitless_reviews() as $post ) {
		$text  = trim( (string) get_post_meta( $post->ID, 'review_tekst', true ) );
		$place = trim( (string) get_post_meta( $post->ID, 'review_plaats', true ) );
		$stars = (int) get_post_meta( $post->ID, 'review_sterren', true );
		$stars = $stars ? max( 1, min( 5, $stars ) ) : 5;
		if ( '' === $text ) {
			continue;
		}
		?>
<figure class="review corners">
          <p class="review__stars" role="img" aria-label="<?php echo esc_attr( "$stars van 5 sterren" ); ?>"><?php echo str_repeat( '<span>★</span>', $stars ) . str_repeat( '<span>☆</span>', 5 - $stars ); // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup ?></p>
          <blockquote><?php echo nl2br( esc_html( $text ) ); ?></blockquote>
          <figcaption><?php echo esc_html( $post->post_title . ( '' !== $place ? ', ' . $place : '' ) ); ?></figcaption>
        </figure>
		<?php
	}
}

/** Admin list: show the text and the order. */
add_filter(
	'manage_' . LIMITLESS_REVIEW_TYPE . '_posts_columns',
	function ( $columns ) {
		return array( 'cb' => $columns['cb'], 'title' => 'Naam', 'review_tekst' => 'Review', 'volgorde' => 'Volgorde' );
	}
);
add_action(
	'manage_' . LIMITLESS_REVIEW_TYPE . '_posts_custom_column',
	function ( $column, $id ) {
		if ( 'review_tekst' === $column ) {
			echo esc_html( wp_trim_words( (string) get_post_meta( $id, 'review_tekst', true ), 20 ) );
		} elseif ( 'volgorde' === $column ) {
			echo (int) get_post_field( 'menu_order', $id );
		}
	},
	10,
	2
);
