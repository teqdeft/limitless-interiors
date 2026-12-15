<?php
/**
 * The fields of a project (post type Projecten). The texts of the first projects are filled in by the setup
 * (inc/seeds/projects.php); a new project starts empty, and a part of the page that is empty is left out.
 */
defined( 'ABSPATH' ) || exit;

$spots = array(
	'tab' => 'Verhaal', 'type' => 'rows', 'layout' => 'table', 'button' => 'Label toevoegen',
	'instructions' => 'De plek op de foto is in procenten. Valt het label op een telefoon buiten de foto, zet dan "Rechts van de stip" aan.',
	'sub' => array(
		'tekst'  => array( 'type' => 'text', 'label' => 'Tekst' ),
		'x'      => array( 'type' => 'percent', 'label' => 'X, vanaf links' ),
		'y'      => array( 'type' => 'percent', 'label' => 'Y, vanaf boven' ),
		'rechts' => array( 'type' => 'bool', 'label' => 'Rechts van de stip' ),
	),
	'default' => array(),
);

return array(

	/* ---------- Kaart ---------- */
	'project_titel' => array( 'tab' => 'Kaart', 'type' => 'text', 'label' => 'Titel op de kaarten', 'instructions' => 'Bijvoorbeeld "Warm en tijdloos interieur". Leeg = de naam van het project hierboven.', 'width' => 50 ),
	'project_plaats' => array( 'tab' => 'Kaart', 'type' => 'text', 'label' => 'Plaats', 'instructions' => 'Staat groot op de kaart op de homepage.', 'width' => 50 ),
	'project_meta' => array( 'tab' => 'Kaart', 'type' => 'text', 'label' => 'Regel onder de titel', 'instructions' => 'Bijvoorbeeld "Utrecht · compleet interieur".', 'width' => 50 ),
	'project_tekst' => array( 'tab' => 'Kaart', 'type' => 'text', 'label' => 'Korte tekst op de homepage', 'width' => 50 ),
	'project_eigen_pagina' => array( 'tab' => 'Kaart', 'type' => 'bool', 'label' => 'Dit project heeft een eigen pagina', 'default' => 0, 'instructions' => 'Uit = alleen een kaart, zonder link. Zet dit aan als de andere tabbladen gevuld zijn.' ),
	'project_foto_overzicht' => array( 'tab' => 'Kaart', 'type' => 'image', 'label' => 'Foto op de pagina Projecten', 'instructions' => 'Wordt ook gebruikt op de andere plekken als daar geen foto is gekozen.', 'width' => 33 ),
	'project_foto_inzet' => array( 'tab' => 'Kaart', 'type' => 'image', 'label' => 'Kleine foto ernaast (optioneel)', 'width' => 33 ),
	'project_foto_home' => array( 'tab' => 'Kaart', 'type' => 'image', 'label' => 'Foto op de homepage', 'width' => 33 ),
	'project_foto_strook' => array( 'tab' => 'Kaart', 'type' => 'image', 'label' => 'Staande foto in de strook "Meer projecten"', 'width' => 33 ),
	'project_foto_uitgelicht' => array( 'tab' => 'Kaart', 'type' => 'image', 'label' => 'Kleine foto als uitgelicht project', 'width' => 33 ),
	'project_foto_volgende' => array( 'tab' => 'Kaart', 'type' => 'image', 'label' => 'Brede foto als "Volgend project"', 'width' => 33 ),

	/* ---------- Hero ---------- */
	'project_hero_foto' => array( 'tab' => 'Hero', 'type' => 'image', 'label' => 'Foto' ),
	'project_hero_titel' => array( 'tab' => 'Hero', 'type' => 'title', 'label' => 'Hoofdtitel', 'instructions' => 'Leeg = de naam van het project.' ),
	'project_hero_tekst' => array( 'tab' => 'Hero', 'type' => 'textarea', 'label' => 'Tekst' ),
	'project_feiten' => array(
		'tab' => 'Hero', 'type' => 'rows', 'label' => 'Feiten', 'layout' => 'table', 'button' => 'Feit toevoegen', 'default' => array(),
		'sub' => array(
			'naam'   => array( 'type' => 'text', 'label' => 'Wat', 'instructions' => 'Bijvoorbeeld Plaats' ),
			'waarde' => array( 'type' => 'text', 'label' => 'Tekst' ),
		),
	),

	/* ---------- Verhaal ---------- */
	'project_h1_titel' => array( 'tab' => 'Verhaal', 'type' => 'title', 'label' => '01: titel', 'default' => 'De vraag', 'width' => 30 ),
	'project_h1_tekst' => array( 'tab' => 'Verhaal', 'type' => 'textarea', 'label' => '01: tekst', 'width' => 70 ),
	'project_h1_foto' => array( 'tab' => 'Verhaal', 'type' => 'image', 'label' => '01: staande foto' ),
	'project_h1_labels' => array( 'label' => '01: labels op de foto' ) + $spots,
	'project_breed_foto' => array( 'tab' => 'Verhaal', 'type' => 'image', 'label' => 'Foto over de hele breedte' ),
	'project_breed_labels' => array( 'label' => 'Labels op de brede foto' ) + $spots,
	'project_h2_titel' => array( 'tab' => 'Verhaal', 'type' => 'title', 'label' => '02: titel', 'default' => 'Het plan', 'width' => 30 ),
	'project_h2_tekst' => array( 'tab' => 'Verhaal', 'type' => 'textarea', 'label' => '02: tekst', 'width' => 70 ),
	'project_h2_foto' => array( 'tab' => 'Verhaal', 'type' => 'image', 'label' => '02: foto', 'width' => 50 ),
	'project_h2_inzet' => array( 'tab' => 'Verhaal', 'type' => 'image', 'label' => '02: kleine foto erover', 'width' => 50 ),
	'project_h3_titel' => array( 'tab' => 'Verhaal', 'type' => 'title', 'label' => '03: titel', 'default' => 'De uitvoering', 'width' => 30 ),
	'project_h3_tekst' => array( 'tab' => 'Verhaal', 'type' => 'textarea', 'label' => '03: tekst', 'width' => 70 ),
	'project_h4_titel' => array( 'tab' => 'Verhaal', 'type' => 'title', 'label' => '04: titel', 'default' => 'Het resultaat', 'width' => 30 ),
	'project_h4_tekst' => array( 'tab' => 'Verhaal', 'type' => 'textarea', 'label' => '04: tekst', 'width' => 70 ),

	/* ---------- Voor en na ---------- */
	'project_voor' => array( 'tab' => 'Voor en na', 'type' => 'image', 'label' => 'Foto van voor de verbouwing', 'instructions' => 'Dit onderdeel staat op de pagina zodra beide foto\'s gekozen zijn. De kaart krijgt dan ook het label "Voor en na".', 'width' => 50 ),
	'project_na' => array( 'tab' => 'Voor en na', 'type' => 'image', 'label' => 'Foto van na de verbouwing', 'instructions' => 'Liefst vanaf dezelfde plek genomen.', 'width' => 50 ),
	'project_vn_label' => array( 'tab' => 'Voor en na', 'type' => 'text', 'label' => 'Label boven de titel', 'default' => 'Voor en na', 'width' => 50 ),
	'project_vn_titel' => array( 'tab' => 'Voor en na', 'type' => 'title', 'label' => 'Titel', 'default' => 'Zo zag het er *eerst* uit*.*', 'width' => 50 ),

	/* ---------- Quote ---------- */
	'project_quote' => array( 'tab' => 'Quote', 'type' => 'textarea', 'label' => 'Wat de bewoners zeggen' ),
	'project_quote_naam' => array( 'tab' => 'Quote', 'type' => 'text', 'label' => 'Naam en plaats' ),
	'project_quote_foto' => array( 'tab' => 'Quote', 'type' => 'image', 'label' => 'Foto op de achtergrond', 'alt' => '' ),

	/* ---------- Galerij ---------- */
	'project_galerij' => array(
		'tab' => 'Galerij', 'type' => 'rows', 'label' => 'Foto\'s', 'layout' => 'table', 'button' => 'Foto toevoegen', 'default' => array(),
		'instructions' => 'Vul steeds hele rijen, bijvoorbeeld 1 x groot met 4 x smal ernaast, of 3 x een derde.',
		'sub' => array(
			'foto'    => array( 'type' => 'image', 'label' => 'Foto' ),
			'formaat' => array(
				'type' => 'select', 'label' => 'Formaat', 'default' => 'third',
				'choices' => array(
					'big'   => 'Groot (half, twee rijen hoog)',
					'half'  => 'Half',
					'q'     => 'Smal (een kwart)',
					'full'  => 'Hele breedte',
					'third' => 'Een derde',
					'tall'  => 'Een derde, staand',
				),
			),
			'ruimtes' => array( 'type' => 'checks', 'label' => 'Filter', 'instructions' => 'Onder welke knoppen staat deze foto?', 'choices' => limitless_project_rooms() ),
		),
	),
	'project_links' => array(
		'tab' => 'Galerij', 'type' => 'rows', 'label' => 'Links onder de galerij', 'layout' => 'table', 'button' => 'Link toevoegen', 'default' => array(),
		'instructions' => 'Onder deze links staat altijd "Bekijk alle projecten".',
		'sub' => array(
			'pagina' => array( 'type' => 'page', 'label' => 'Pagina' ),
			'naam'   => array( 'type' => 'text', 'label' => 'Naam', 'instructions' => 'Leeg = de titel van de pagina' ),
		),
	),

	/* ---------- Onderaan ---------- */
	'project_volgende' => array( 'tab' => 'Onderaan', 'type' => 'post', 'post_type' => LIMITLESS_PROJECT_TYPE, 'label' => 'Volgend project', 'instructions' => 'Leeg = het volgende project met een eigen pagina.' ),
	'project_showroomblok_titel' => array( 'tab' => 'Onderaan', 'type' => 'title', 'label' => 'Titel van het showroomblok', 'default' => 'Ook zo’n *interieur*?', 'instructions' => 'De andere teksten van dit blok staan bij Website-instellingen → Showroomblok.' ),
);
