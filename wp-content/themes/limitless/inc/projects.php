<?php
/**
 * Projects: a post type. Every project is a card; a project with "Dit project heeft een eigen pagina" on also has a
 * page at /projecten/<name>/ (templates/project.php). The fields are in inc/content/project.php.
 */

defined( 'ABSPATH' ) || exit;

const LIMITLESS_PROJECT_TYPE = 'project';

function limitless_register_projects() {
	register_post_type(
		LIMITLESS_PROJECT_TYPE,
		array(
			'labels'          => array(
				'name'               => 'Projecten',
				'singular_name'      => 'Project',
				'add_new'            => 'Nieuw project',
				'add_new_item'       => 'Nieuw project',
				'edit_item'          => 'Project bewerken',
				'new_item'           => 'Nieuw project',
				'view_item'          => 'Project bekijken',
				'search_items'       => 'Projecten zoeken',
				'not_found'          => 'Geen projecten gevonden',
				'not_found_in_trash' => 'Geen projecten in de prullenbak',
				'all_items'          => 'Alle projecten',
				'menu_name'          => 'Projecten',
			),
			'public'          => true,
			'has_archive'     => false,
			'rewrite'         => array( 'slug' => 'projecten', 'with_front' => false ),
			'menu_position'   => 20,
			'menu_icon'       => 'dashicons-format-gallery',
			'supports'        => array( 'title', 'page-attributes', 'revisions' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'limitless_register_projects' );

/** The rooms of the gallery filter, in the order of the buttons. */
function limitless_project_rooms() {
	return array(
		'woonkamer' => 'Woonkamer',
		'eethoek'   => 'Eethoek',
		'keuken'    => 'Keuken',
		'slaapkamer' => 'Slaapkamer',
		'badkamer'  => 'Badkamer',
		'hal'       => 'Hal en trap',
		'werkkamer' => 'Werkkamer',
		'vloeren'   => 'Vloeren',
		'wanden'    => 'Wanden',
	);
}

/** Runs $get with the fields of one project. */
function limitless_with_project( $id, $get ) {
	return limitless_with( array( 'project', (int) $id ), $get );
}

/** What the cards show of a project. */
function limitless_project( $id ) {
	static $cards = array();
	if ( ! isset( $cards[ $id ] ) ) {
		$cards[ $id ] = limitless_with_project(
			$id,
			function () use ( $id ) {
				$name = html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' );
				$page = (bool) limitless_saved( $id, 'project_eigen_pagina' );
				return array(
					'id'     => $id,
					'title'  => limitless_value( 'project_titel' ) ? limitless_value( 'project_titel' ) : $name,
					'place'  => limitless_value( 'project_plaats' ) ? limitless_value( 'project_plaats' ) : $name,
					'meta'   => limitless_value( 'project_meta' ),
					'text'   => limitless_value( 'project_tekst' ),
					'h1'     => limitless_value( 'project_hero_titel' ) ? limitless_value( 'project_hero_titel' ) : $name,
					'url'    => $page ? get_permalink( $id ) : '',
					'before' => limitless_has_image( 'project_voor' ) && limitless_has_image( 'project_na' ),
				);
			}
		);
	}
	return $cards[ $id ];
}

/** A photo of a project for one place on the site, or the best other one it has. Null = no photo yet. */
function limitless_project_photo( $id, $place ) {
	$order = array(
		'home'       => array( 'home', 'overzicht', 'strook' ),
		'overzicht'  => array( 'overzicht', 'home' ),
		'strook'     => array( 'strook', 'overzicht', 'home' ),
		'uitgelicht' => array( 'uitgelicht', 'overzicht', 'home' ),
		'volgende'   => array( 'volgende' ),
		'inzet'      => array( 'inzet' ),
	);
	foreach ( $order[ $place ] as $name ) {
		$photo = limitless_attachment( (int) limitless_saved( $id, 'project_foto_' . $name ) );
		if ( $photo ) {
			return $photo;
		}
	}
	return in_array( $place, array( 'overzicht', 'volgende' ), true ) ? limitless_attachment( (int) limitless_saved( $id, 'project_hero_foto' ) ) : null;
}

/** All published projects in the order of the list; $with_page: only those with a page of their own. */
function limitless_projects( $with_page = false ) {
	static $posts = null;
	if ( null === $posts ) {
		$posts = get_posts( array( 'post_type' => LIMITLESS_PROJECT_TYPE, 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
	}
	return $with_page ? array_values( array_filter( $posts, fn( $p ) => (bool) limitless_saved( $p->ID, 'project_eigen_pagina' ) ) ) : $posts;
}

/** Link to a project by its slug, for links in the fixed parts of the design; the overview when it has no page. */
function limitless_project_url( $slug ) {
	$post = get_page_by_path( $slug, OBJECT, LIMITLESS_PROJECT_TYPE );
	$url  = $post && 'publish' === $post->post_status ? limitless_project( $post->ID )['url'] : '';
	return $url ? $url : limitless_url( 'projecten' );
}

/* ---------- Cards ---------- */

/** Home: three cards that open. Without a choice: the first three projects. */
function limitless_home_projects( $field ) {
	$posts = limitless_picked( $field );
	$posts = $posts ? $posts : array_slice( limitless_projects(), 0, 3 );
	foreach ( $posts as $i => $post ) {
		$card  = limitless_project( $post->ID );
		$photo = limitless_project_photo( $post->ID, 'home' );
		?>
<article class="project corners<?php echo 0 === $i ? ' is-active' : ''; ?>">
          <div class="project__media"><?php if ( $photo ) : ?><img <?php echo limitless_image_attributes( $photo ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy"><?php else : ?><div class="project__ph">Foto volgt: project <?php echo esc_html( $card['place'] ); ?></div><?php endif; ?></div>
          <div class="project__body">
            <h3 class="project__title"><?php echo esc_html( $card['place'] ); ?></h3>
            <div class="project__more"><div>
              <p class="h3"><?php echo esc_html( $card['title'] ); ?><span class="accent">.</span></p>
              <p><?php echo esc_html( $card['text'] ); ?></p>
              <a class="btn btn--outline" href="<?php echo esc_url( $card['url'] ? $card['url'] : limitless_url( 'projecten' ) ); ?>"><?php echo $card['url'] ? 'Bekijk het project' : 'Bekijk alle projecten'; ?> <span class="i i--arrow" aria-hidden="true"></span></a>
            </div></div>
          </div>
          <button class="project__open" type="button" aria-label="<?php echo esc_attr( 'Toon project ' . $card['place'] ); ?>"></button>
          <span class="project__plus" aria-hidden="true"></span>
        </article>
		<?php
	}
}

/** Projecten: the card in the hero. Without a choice: the first project with a page. */
function limitless_project_feature( $field ) {
	$posts = limitless_picked( $field );
	$posts = $posts ? $posts : limitless_projects( true );
	if ( ! $posts ) {
		return;
	}
	$card  = limitless_project( $posts[0]->ID );
	$photo = limitless_project_photo( $posts[0]->ID, 'uitgelicht' );
	?>
<a class="pj-feat" href="<?php echo esc_url( $card['url'] ? $card['url'] : limitless_url( 'projecten' ) ); ?>">
          <?php if ( $photo ) : ?><img <?php echo limitless_image_attributes( $photo, '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php endif; ?>
          <span class="pj-feat__body">
            <span class="pj-feat__label">Uitgelicht project</span>
            <span class="pj-feat__title"><?php echo esc_html( $card['title'] ); ?><span class="accent">.</span></span>
            <span class="pj-feat__meta"><?php echo esc_html( $card['meta'] ); ?></span>
          </span>
          <span class="pj-feat__arr" aria-hidden="true"><span class="i i--arrow"></span></span>
        </a>
	<?php
}

/** Projecten: the big projects, photo left and right in turn. Without a choice: all projects with a page. */
function limitless_project_rows( $field ) {
	$posts = limitless_picked( $field );
	$posts = $posts ? $posts : limitless_projects( true );
	foreach ( $posts as $i => $post ) {
		$n     = $i + 1;
		$card  = limitless_project( $post->ID );
		$photo = limitless_project_photo( $post->ID, 'overzicht' );
		$inset = limitless_project_photo( $post->ID, 'inzet' );
		?>

      <article class="pj-row<?php echo $i % 2 ? ' pj-row--flip' : ''; ?>" aria-labelledby="pj<?php echo (int) $n; ?>Title">
        <div class="pj-row__media">
          <div class="pj-row__photo corners" data-reveal>
            <?php if ( $photo ) : ?><img <?php echo limitless_image_attributes( $photo ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy"><?php else : ?><div class="ph lim-ph"><span>Foto volgt: <?php echo esc_html( $card['place'] ); ?></span></div><?php endif; ?>
          </div>
          <?php if ( $inset ) : ?><img class="pj-row__inset" <?php echo limitless_image_attributes( $inset ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy" data-reveal><?php endif; ?>
        </div>
        <div class="pj-row__text">
          <p class="pj-row__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $n ) ); ?></p>
          <div data-reveal>
            <h3 class="pj-row__title" id="pj<?php echo (int) $n; ?>Title"><?php echo esc_html( $card['title'] ); ?><span class="accent">.</span></h3>
            <p class="pj-row__meta"><?php echo esc_html( $card['meta'] ); ?><?php echo $card['before'] ? ' <span class="tag-vn">Voor en na</span>' : ''; ?></p>
            <?php if ( $card['url'] ) : ?><a class="pj-link" href="<?php echo esc_url( $card['url'] ); ?>">Bekijk het project<span class="sr-only">: <?php echo esc_html( $card['title'] . ', ' . $card['place'] ); ?></span></a><?php endif; ?>
          </div>
        </div>
      </article>
		<?php
	}
}

/** Projecten: the strip with small cards. Without a choice: the projects without a page. */
function limitless_project_strip( $field ) {
	$posts = limitless_picked( $field );
	if ( ! $posts ) {
		$posts = array_filter( limitless_projects(), fn( $p ) => ! limitless_project( $p->ID )['url'] );
	}
	foreach ( $posts as $post ) {
		$card  = limitless_project( $post->ID );
		$photo = limitless_project_photo( $post->ID, 'strook' );
		$title = esc_html( $card['title'] ) . ( str_starts_with( $card['title'], '[' ) ? '.' : '<span class="accent">.</span>' ); // "[...]": still to fill in
		if ( $card['url'] ) {
			$title = '<a class="lim-cover" href="' . esc_url( $card['url'] ) . '">' . $title . '</a>';
		}
		?>
<li class="pcard2<?php echo $photo ? '' : ' pcard2--ph'; ?>">
          <?php if ( $photo ) : ?><img <?php echo limitless_image_attributes( $photo ); // phpcs:ignore WordPress.Security.EscapeOutput ?> loading="lazy"><?php else : ?><span class="pcard2__ph">Foto volgt</span><?php endif; ?>
          <div class="pcard2__body">
            <h3 class="pcard2__title"><?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above ?></h3>
            <p><?php echo esc_html( $card['meta'] ); ?></p>
          </div>
        </li>
		<?php
	}
}

/* ---------- Project page ---------- */

/** The next project: the chosen one, else the next project with a page. Null when there is no other. */
function limitless_next_project( $id ) {
	$picked = limitless_with_project( $id, fn() => limitless_picked( 'project_volgende' ) );
	if ( $picked && (int) $picked[0]->ID !== (int) $id && limitless_project( $picked[0]->ID )['url'] ) {
		return $picked[0];
	}
	$posts = limitless_projects( true );
	$ids   = array_map( fn( $p ) => (int) $p->ID, $posts );
	$at    = array_search( (int) $id, $ids, true );
	$next  = false === $at ? ( $posts[0] ?? null ) : $posts[ ( $at + 1 ) % count( $posts ) ];
	return $next && (int) $next->ID !== (int) $id ? $next : null;
}

/** The material labels on a photo. */
function limitless_spot_labels( $field ) {
	$rows = array_filter( limitless_rows( $field ), fn( $row ) => '' !== trim( (string) $row['tekst'] ) );
	if ( ! $rows ) {
		return;
	}
	echo '<ul class="hots" aria-label="Materialen op deze foto">';
	foreach ( $rows as $row ) {
		$right = ! empty( $row['rechts'] );
		printf(
			'<li class="hot%s" style="--x:%s%%;--y:%s%%"><span class="hot__dot" aria-hidden="true"></span><span class="hot__label%s">%s</span></li>',
			$right ? ' hot--rt' : '',
			(float) $row['x'],
			(float) $row['y'],
			$right || mb_strlen( $row['tekst'] ) < 24 ? '' : ' hot__label--wrap', // a long label left of the dot runs over two lines on a phone
			esc_html( $row['tekst'] )
		);
	}
	echo '</ul>';
}

/** A project without a page of its own: go to the overview (editors can still see a preview). */
function limitless_project_redirect() {
	if ( is_singular( LIMITLESS_PROJECT_TYPE ) && ! is_preview() && ! limitless_saved( get_queried_object_id(), 'project_eigen_pagina' ) ) {
		wp_safe_redirect( limitless_url( 'projecten' ), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'limitless_project_redirect' );

/** Ids of the projects without a page of their own (left out of the sitemaps). */
function limitless_projects_without_page() {
	return array_values( array_map( fn( $p ) => (int) $p->ID, array_filter( limitless_projects(), fn( $p ) => ! limitless_saved( $p->ID, 'project_eigen_pagina' ) ) ) );
}

/* ---------- Admin list ---------- */

add_filter(
	'manage_' . LIMITLESS_PROJECT_TYPE . '_posts_columns',
	function ( $columns ) {
		return array( 'cb' => $columns['cb'], 'title' => 'Project', 'kaart' => 'Titel op de kaarten', 'pagina' => 'Eigen pagina', 'volgorde' => 'Volgorde' );
	}
);
add_action(
	'manage_' . LIMITLESS_PROJECT_TYPE . '_posts_custom_column',
	function ( $column, $id ) {
		if ( 'kaart' === $column ) {
			echo esc_html( (string) get_post_meta( $id, 'project_titel', true ) );
		} elseif ( 'pagina' === $column ) {
			echo get_post_meta( $id, 'project_eigen_pagina', true ) ? 'Ja' : 'Nee, alleen een kaart';
		} elseif ( 'volgorde' === $column ) {
			echo (int) get_post_field( 'menu_order', $id );
		}
	},
	10,
	2
);
/** The order of the website in the admin list too. */
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() && $query->is_main_query() && in_array( $query->get( 'post_type' ), array( LIMITLESS_PROJECT_TYPE, 'review' ), true ) && ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
		}
	}
);
