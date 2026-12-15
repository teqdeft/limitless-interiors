<?php
/**
 * Projecten: the editable fields, with the design's content as default. An empty field shows the default.
 *
 * Generated from html-backup/projecten.html by design-data/tools/build-theme.js.
 */
defined( 'ABSPATH' ) || exit;

return array(
	'projecten_hero_foto' => array(
		'tab' => 'Hero',
		'type' => 'image',
		'label' => 'Foto · Eettafel met marmeren blad, grijze stoelen en een amber…',
		'default' => 'img/pj-hero2.jpg',
		'alt' => 'Eettafel met marmeren blad, grijze stoelen en een amberkleurige glazen vaas',
		'size' => array( 1920, 1040 ),
	),
	'projecten_hero_titel' => array( 'tab' => 'Hero', 'type' => 'text', 'label' => 'Hoofdtitel · Projecten', 'default' => 'Projecten' ),
	'projecten_hero_tekst' => array(
		'tab' => 'Hero',
		'type' => 'text',
		'label' => 'Tekst · Echte projecten, met wat we deden.',
		'default' => 'Echte projecten, met wat we deden.',
	),
	'projecten_uitgelicht' => array(
		'tab' => 'Hero',
		'type' => 'post',
		'label' => 'Uitgelicht project (kaart in de hero)',
		'default' => '',
		'post_type' => 'project',
		'instructions' => 'Leeg = geen kaart.',
	),
	'projecten_reviews_label' => array( 'tab' => 'Reviews', 'type' => 'text', 'label' => 'Label boven de titel · Ervaringen', 'default' => 'Ervaringen' ),
	'projecten_reviews_link' => array( 'tab' => 'Reviews', 'type' => 'text', 'label' => 'Linktekst · Alle reviews op Google', 'default' => 'Alle reviews op Google' ),
	'projecten_showroomblok_titel' => array(
		'tab' => 'Showroomblok',
		'type' => 'title',
		'label' => 'Titel van het showroomblok',
		'default' => 'Zelf zoiets in *gedachten*?',
		'instructions' => 'De andere teksten van dit blok staan bij Website-instellingen → Showroomblok.',
	),
	'projecten_overzicht' => array(
		'tab' => 'Projectoverzicht',
		'type' => 'posts',
		'label' => 'Grote projecten',
		'default' => array(),
		'post_type' => 'project',
		'instructions' => 'Deze projecten staan groot onder elkaar. Sleep om de volgorde te wijzigen.',
	),
	'projecten_strook' => array(
		'tab' => 'Meer projecten',
		'type' => 'posts',
		'label' => 'Projecten in de strook',
		'default' => array(),
		'post_type' => 'project',
		'instructions' => 'Deze projecten staan als kaart naast elkaar.',
	),
);
