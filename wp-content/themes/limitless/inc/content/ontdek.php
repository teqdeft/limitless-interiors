<?php
/**
 * Ontdek het interieur: the editable fields, with the design's content as default. An empty field shows the default.
 *
 * Generated from html-backup/ontdek-het-interieur.html by design-data/tools/build-theme.js.
 */
defined( 'ABSPATH' ) || exit;

return array(
	'ontdek_hero_titel' => array( 'tab' => 'Hero', 'type' => 'title', 'label' => 'Hoofdtitel · Ontdek het interieur.', 'default' => 'Ontdek het *interieur.*' ),
	'ontdek_hero_tekst' => array(
		'tab' => 'Hero',
		'type' => 'textarea',
		'label' => 'Tekst · Alles in deze ruimte komt bij ons vandaan. Bekijk dezel…',
		'default' => 'Alles in deze ruimte komt bij ons vandaan. Bekijk dezelfde ruimte in twee uitvoeringen, en zie per onderdeel wat het is en wat het kost.',
	),
	'ontdek_hero_knop' => array( 'tab' => 'Hero', 'type' => 'text', 'label' => 'Knoptekst · Uitvoering 1', 'default' => 'Uitvoering 1' ),
	'ontdek_hero_knop_2' => array( 'tab' => 'Hero', 'type' => 'text', 'label' => 'Knoptekst · Uitvoering 2', 'default' => 'Uitvoering 2' ),
	'ontdek_beeld_1' => array(
		'tab' => 'Hero',
		'type' => 'image',
		'label' => 'Beeld uitvoering 1',
		'default' => 'img/ontdek-render-tijdelijk.jpg',
		'alt' => 'Woonkamer met een lichte hoekbank, sierkussens en een glazen salontafel met een gouden onderstel',
		'size' => array( 1744, 980 ),
		'instructions' => 'Zodra hier een eigen beeld staat, verdwijnt het label "Tijdelijk beeld".',
	),
	'ontdek_beeld_2' => array(
		'tab' => 'Hero',
		'type' => 'image',
		'label' => 'Beeld uitvoering 2',
		'default' => 'img/ontdek-render-tijdelijk.jpg',
		'alt' => 'Woonkamer met een lichte hoekbank, sierkussens en een glazen salontafel met een gouden onderstel',
	),
	'ontdek_alle_punten_in_deze_ruimte_titel' => array(
		'tab' => 'Alle punten in deze ruimte',
		'type' => 'title',
		'label' => 'Titel · Alle punten in deze ruimte.',
		'default' => 'Alle punten in deze *ruimte.*',
	),
	'ontdek_showroomblok_titel' => array(
		'tab' => 'Showroomblok',
		'type' => 'title',
		'label' => 'Titel van het showroomblok',
		'default' => 'Dit interieur *in het echt* zien?',
		'instructions' => 'De andere teksten van dit blok staan bij Website-instellingen → Showroomblok.',
	),
	'ontdek_punten' => array(
		'tab' => 'Punten in de ruimte',
		'type' => 'spots',
		'label' => 'Punten',
		'default' => array(
			array(
				'titel' => 'Keuken',
				'tekst' => 'Lichte fronten en een natuurstenen werkblad.',
				'prijs_product' => '',
				'prijs_montage' => '',
				'x' => 22,
				'y' => 58,
				'pagina' => 'keukens',
				'linktekst' => 'Keukens',
			),
			array(
				'titel' => 'Kastenwand',
				'tekst' => 'Greeploos, met zijpanelen van 25 mm.',
				'prijs_product' => '',
				'prijs_montage' => '',
				'x' => 40,
				'y' => 38,
				'pagina' => 'kasten',
				'linktekst' => 'Kasten op maat',
			),
			array(
				'titel' => 'Visgraatvloer',
				'tekst' => 'PVC, twee dagen geacclimatiseerd.',
				'prijs_product' => '',
				'prijs_montage' => '',
				'x' => 50,
				'y' => 88,
				'pagina' => 'vloeren',
				'linktekst' => 'Vloeren, wanden en traprenovatie',
			),
			array(
				'titel' => 'Gordijnen',
				'tekst' => 'Wave-plooi in een stof die mooi valt.',
				'prijs_product' => '',
				'prijs_montage' => '',
				'x' => 92,
				'y' => 30,
				'pagina' => 'meubels',
				'linktekst' => 'Raamdecoratie',
			),
			array(
				'titel' => 'Lichtplan',
				'tekst' => 'Indirect licht in een verlaagd plafond.',
				'prijs_product' => '',
				'prijs_montage' => '',
				'x' => 66,
				'y' => 14,
				'pagina' => 'ontwerp',
				'linktekst' => '3D-ontwerp en lichtplan',
			),
			array(
				'titel' => 'Bank en eettafel',
				'tekst' => 'Gekozen bij de rest van het interieur.',
				'prijs_product' => '',
				'prijs_montage' => '',
				'x' => 76,
				'y' => 66,
				'pagina' => 'meubels',
				'linktekst' => 'Meubels',
			),
		),
		'instructions' => 'De plek op de foto is in procenten: X vanaf links, Y vanaf boven. Zonder prijs staat er "€[...]".',
	),
);
