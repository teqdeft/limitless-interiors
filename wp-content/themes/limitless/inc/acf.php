<?php
/**
 * The fields in the editor (ACF Pro): one group per page with a tab per section, the "Website-instellingen" page, and
 * the fields of a project. They are made from inc/content/*.php, so there is nothing to set up in ACF itself.
 *
 * Only registered in the admin: the site reads the saved values itself (inc/fields.php).
 */

defined( 'ABSPATH' ) || exit;

const LIMITLESS_SETTINGS_SLUG = 'limitless-website';

function limitless_acf_ready() {
	return function_exists( 'acf_add_local_field_group' ) && function_exists( 'acf_add_options_page' );
}

function limitless_acf_register() {
	if ( ! limitless_acf_ready() || ( ! is_admin() && 'cli' !== PHP_SAPI ) ) {
		return;
	}
	acf_add_options_page(
		array(
			'page_title'      => 'Website-instellingen',
			'menu_title'      => 'Website-instellingen',
			'menu_slug'       => LIMITLESS_SETTINGS_SLUG,
			'capability'      => 'edit_pages',
			'position'        => 3,
			'icon_url'        => 'dashicons-admin-home',
			'update_button'   => 'Opslaan',
			'updated_message' => 'Instellingen opgeslagen',
		)
	);
	limitless_acf_group( 'site', 'Website-instellingen', array( 'options_page', LIMITLESS_SETTINGS_SLUG ) );
	limitless_acf_group( 'project', 'Project', array( 'post_type', LIMITLESS_PROJECT_TYPE ) );
	limitless_acf_group( 'review', 'Review', array( 'post_type', LIMITLESS_REVIEW_TYPE ) );
	foreach ( limitless_templates() as $key => $page ) {
		limitless_acf_group( $key, $page['title'], 'home' === $key ? array( 'page_type', 'front_page' ) : array( 'page_template', $page['template'] ) );
	}
}
add_action( 'acf/init', 'limitless_acf_register' );

/**
 * A list or gallery that was never saved shows the design's rows in the editor, as it does on the website. (Texts have
 * the design's text as ACF default value.) Without this, saving a page would save its lists as empty.
 */
function limitless_acf_default_rows( $value, $post_id, $field ) {
	$name = (string) ( $field['name'] ?? '' );
	$def  = limitless_content( (string) strstr( $name, '_', true ) )[ $name ] ?? null;
	if ( ! $def || empty( $def['default'] ) || ! is_array( $def['default'] ) ) {
		return $value;
	}
	$store = is_numeric( $post_id ) ? (int) $post_id : 'option';
	if ( null !== limitless_saved( $store, $name ) ) {
		return $value;
	}
	if ( 'gallery' === $def['type'] ) {
		$ids = limitless_photo_ids();
		return array_values( array_filter( array_map( fn( $photo ) => $ids[ $photo['file'] ] ?? 0, $def['default'] ) ) );
	}
	$rows = array();
	foreach ( $def['default'] as $row ) {
		$out = array();
		foreach ( limitless_sub_fields( $def ) as $sub => $sub_def ) {
			$cell = 'list' === $def['type'] ? $row : ( $row[ $sub ] ?? '' );
			if ( 'page' === $sub_def['type'] && $cell ) {
				$cell = limitless_target_id( $cell );
			}
			$out[ $field['key'] . '__' . $sub ] = $cell;
		}
		$rows[] = $out;
	}
	return $rows;
}
add_filter( 'acf/load_value', 'limitless_acf_default_rows', 20, 3 );

/** Registers the fields of a content file, with a tab for each section. */
function limitless_acf_group( $group, $title, $rule ) {
	$fields = array();
	$tab    = null;
	foreach ( limitless_content( $group ) as $name => $def ) {
		if ( $def['tab'] !== $tab ) {
			$tab      = $def['tab'];
			$fields[] = array( 'key' => 'field_' . $group . '_tab_' . sanitize_title( $tab ), 'label' => $tab, 'name' => '', 'type' => 'tab', 'placement' => 'top' );
		}
		$fields[] = limitless_acf_field( 'field_' . $name, $name, $def );
	}
	acf_add_local_field_group(
		array(
			'key'                   => 'group_limitless_' . $group,
			'title'                 => $title,
			'fields'                => $fields,
			'location'              => array( array( array( 'param' => $rule[0], 'operator' => '==', 'value' => $rule[1] ) ) ),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => 'site' === $group ? '' : array( 'the_content', 'excerpt', 'discussion', 'comments', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
			'active'                => true,
		)
	);
}

/** One field of inc/content as an ACF field. */
function limitless_acf_field( $key, $name, $def ) {
	$default = $def['default'] ?? '';
	$base    = array(
		'key'          => $key,
		'name'         => $name,
		'label'        => $def['label'],
		'instructions' => $def['instructions'] ?? '',
		'wrapper'      => array( 'width' => $def['width'] ?? '' ),
	);
	$note = fn( $text ) => trim( $base['instructions'] . ' ' . $text );

	switch ( $def['type'] ) {
		case 'title':
			return array( 'type' => 'text', 'default_value' => $default, 'instructions' => $note( 'Woorden tussen *sterretjes* krijgen de accentkleur.' ) ) + $base;
		case 'textarea':
			return array( 'type' => 'textarea', 'default_value' => $default, 'rows' => 3, 'new_lines' => '' ) + $base;
		case 'rich':
			return array( 'type' => 'textarea', 'default_value' => $default, 'rows' => 3, 'new_lines' => '', 'instructions' => $note( 'Eenvoudige opmaak is toegestaan: <strong>, <em>, <br> en links.' ) ) + $base;
		case 'url':
			return array( 'type' => 'url', 'default_value' => $default ) + $base;
		case 'percent':
			return array( 'type' => 'number', 'min' => 0, 'max' => 100, 'append' => '%' ) + $base;
		case 'bool':
			return array( 'type' => 'true_false', 'default_value' => $default, 'ui' => 1 ) + $base;
		case 'select':
			return array( 'type' => 'select', 'choices' => $def['choices'], 'default_value' => $default ) + $base;
		case 'checks':
			return array( 'type' => 'checkbox', 'choices' => $def['choices'], 'layout' => 'horizontal' ) + $base;
		case 'page':
			return array( 'type' => 'post_object', 'post_type' => array( 'page', LIMITLESS_PROJECT_TYPE ), 'return_format' => 'id', 'allow_null' => 1, 'ui' => 1 ) + $base;
		case 'post':
			return array( 'type' => 'post_object', 'post_type' => array( $def['post_type'] ), 'return_format' => 'id', 'allow_null' => 1, 'ui' => 1 ) + $base;
		case 'posts':
			return array( 'type' => 'relationship', 'post_type' => array( $def['post_type'] ), 'filters' => array( 'search' ), 'return_format' => 'id' ) + $base;
		case 'image':
			$thumb = $default ? 'Leeg = de foto van het ontwerp:<br><img src="' . esc_url( limitless_asset( $default ) ) . '" alt="" style="max-width:160px;max-height:100px;margin-top:6px;border-radius:3px">' : '';
			return array( 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'instructions' => $note( $thumb ) ) + $base;
		case 'gallery':
			return array( 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'insert' => 'append' ) + $base;
		case 'list':
		case 'faq':
		case 'spots':
		case 'rows':
			$subs = array();
			foreach ( limitless_sub_fields( $def ) as $sub => $sub_def ) {
				$subs[] = limitless_acf_field( $key . '__' . $sub, $sub, $sub_def );
			}
			return array( 'type' => 'repeater', 'layout' => $def['layout'] ?? ( 'list' === $def['type'] ? 'table' : 'block' ), 'button_label' => $def['button'] ?? 'Regel toevoegen', 'sub_fields' => $subs ) + $base;
	}
	return array( 'type' => 'text', 'default_value' => $default ) + $base;
}

/** Without ACF Pro the site works, but its texts and photos cannot be edited: say so. */
function limitless_acf_notice() {
	if ( ! limitless_acf_ready() && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-warning"><p>De teksten en foto\'s van de website bewerk je met de plugin <strong>Advanced Custom Fields Pro</strong>. Installeer en activeer die plugin om de velden te zien.</p></div>';
	}
}
add_action( 'admin_notices', 'limitless_acf_notice' );
