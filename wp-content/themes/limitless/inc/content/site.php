<?php
/**
 * Website-instellingen: the content that is the same on every page, with the design's content as default.
 * An empty text shows the default; a list shows the default rows until it is saved.
 */
defined( 'ABSPATH' ) || exit;

$page_note = 'De naam die in het menu staat. Leeg = de titel van de pagina.';

return array(

	/* ---------- Algemeen ---------- */
	'site_topbalk_links' => array( 'tab' => 'Algemeen', 'type' => 'text', 'label' => 'Bovenste balk, links', 'default' => 'We design the world you want to live in.' ),
	'site_topbalk_rechts' => array(
		'tab' => 'Algemeen', 'type' => 'rich', 'label' => 'Bovenste balk, rechts',
		'default' => 'Showroom Rijswijk · woensdag en zaterdag open van 10.00 tot 16.00, andere dagen <a href="/showroom-en-contact/#afspraak">op afspraak</a>',
	),
	'site_cta_bezoek' => array( 'tab' => 'Algemeen', 'type' => 'text', 'label' => 'Knop naar het afspraakformulier', 'default' => 'Plan je showroombezoek', 'instructions' => 'Deze tekst staat op alle knoppen naar het formulier.', 'width' => 50 ),
	'site_cta_terugbellen' => array( 'tab' => 'Algemeen', 'type' => 'text', 'label' => 'Knop voor terugbellen', 'default' => 'Bel me terug', 'width' => 50 ),
	'site_band' => array( 'tab' => 'Algemeen', 'type' => 'list', 'label' => 'Lopende band met korte feiten', 'default' => array( 'Ontwerp, levering en montage', 'Showroom circa 280 m²', 'Reactie binnen één werkdag' ) ),
	'site_en_url' => array( 'tab' => 'Algemeen', 'type' => 'url', 'label' => 'Link naar de Engelse website', 'default' => '', 'instructions' => 'Zolang dit leeg is, staat er wel EN in het menu maar doet de link nog niets.' ),

	/* ---------- Menu ---------- */
	'site_menu' => array(
		'tab' => 'Menu', 'type' => 'rows', 'label' => 'Hoofdmenu', 'layout' => 'table', 'button' => 'Menu-item toevoegen',
		'instructions' => '"Diensten" staat altijd vooraan, met het uitklapmenu van de diensten hieronder.',
		'sub' => array(
			'pagina' => array( 'type' => 'page', 'label' => 'Pagina' ),
			'naam'   => array( 'type' => 'text', 'label' => 'Naam in het menu', 'instructions' => $page_note ),
		),
		'default' => array(
			array( 'pagina' => 'projecten', 'naam' => '' ),
			array( 'pagina' => 'werkwijze', 'naam' => '' ),
			array( 'pagina' => 'over', 'naam' => '' ),
			array( 'pagina' => 'showroom', 'naam' => '' ),
		),
	),
	'site_diensten_label' => array( 'tab' => 'Menu', 'type' => 'text', 'label' => 'Uitklapmenu: label', 'default' => 'Alles voor jouw interieur', 'width' => 33 ),
	'site_diensten_titel' => array( 'tab' => 'Menu', 'type' => 'title', 'label' => 'Uitklapmenu: titel', 'default' => 'Wat we *doen.*', 'width' => 33 ),
	'site_diensten_link' => array( 'tab' => 'Menu', 'type' => 'text', 'label' => 'Uitklapmenu: link naar Diensten', 'default' => 'Bekijk alle diensten', 'width' => 33 ),
	'site_diensten_tekst' => array( 'tab' => 'Menu', 'type' => 'text', 'label' => 'Uitklapmenu: tekst', 'default' => 'Alles voor je interieur, van één onderdeel tot een compleet project.' ),
	'site_diensten' => array(
		'tab' => 'Menu', 'type' => 'rows', 'label' => 'Diensten', 'button' => 'Dienst toevoegen',
		'instructions' => 'Deze lijst staat in het uitklapmenu, het mobiele menu, de footer en de lopende band op de homepage.',
		'sub' => array(
			'pagina' => array( 'type' => 'page', 'label' => 'Pagina', 'width' => 30 ),
			'naam'   => array( 'type' => 'text', 'label' => 'Naam', 'width' => 30, 'instructions' => 'Leeg = de titel van de pagina.' ),
			'tekst'  => array( 'type' => 'textarea', 'label' => 'Tekst in het uitklapmenu', 'width' => 40 ),
			'beeld'  => array( 'type' => 'image', 'label' => 'Vrijstaand beeld', 'instructions' => 'Uitgesneden beeld (png of webp met transparante achtergrond). Zonder beeld staat er "Cut-out volgt".' ),
		),
		'default' => array(
			array( 'pagina' => 'keukens', 'naam' => '', 'tekst' => 'Op maat ontworpen, geleverd en gemonteerd. Van indeling en werkblad tot apparatuur.', 'beeld' => '' ),
			array( 'pagina' => 'kasten', 'naam' => '', 'tekst' => 'Van inbouwkast en tv-meubel tot een complete kledingkamer of inloopkast.', 'beeld' => '' ),
			array( 'pagina' => 'interieurs', 'naam' => '', 'tekst' => 'Interieurontwerp en realisatie, in één plan.', 'beeld' => '' ),
			array( 'pagina' => 'vloeren', 'naam' => '', 'tekst' => 'PVC, laminaat, parket, microcement, stucwerk, behang en traprenovatie.', 'beeld' => '' ),
			array( 'pagina' => 'meubels', 'naam' => '', 'tekst' => 'De laatste laag, volledig afgestemd op jouw interieur en wensen.', 'beeld' => '' ),
			array( 'pagina' => 'badkamers', 'naam' => '', 'tekst' => 'Een nieuwe badkamer, als apart project of als deel van je verbouwing.', 'beeld' => '' ),
			array( 'pagina' => 'ontwerp', 'naam' => '', 'tekst' => 'Advies in de showroom is gratis. Een 3D-ontwerp of lichtplan kan erbij.', 'beeld' => '' ),
		),
	),

	/* ---------- Contact ---------- */
	'site_telefoon' => array( 'tab' => 'Contact', 'type' => 'text', 'label' => 'Telefoon', 'default' => '+31 70 214 6889', 'width' => 33 ),
	'site_whatsapp' => array( 'tab' => 'Contact', 'type' => 'text', 'label' => 'WhatsApp', 'default' => '+31 6 48 75 20 12', 'width' => 33 ),
	'site_email' => array( 'tab' => 'Contact', 'type' => 'text', 'label' => 'E-mail', 'default' => 'info@limitless-interiors.com', 'width' => 33, 'instructions' => 'Waar de formulieren naartoe gaan, stel je in bij Contact (Contact Form 7).' ),
	'site_straat' => array( 'tab' => 'Contact', 'type' => 'text', 'label' => 'Straat en huisnummer', 'default' => 'Frijdastraat 10-B', 'width' => 50 ),
	'site_plaats' => array( 'tab' => 'Contact', 'type' => 'text', 'label' => 'Postcode en plaats', 'default' => '2288 EX Rijswijk', 'width' => 50 ),
	'site_kaart_url' => array( 'tab' => 'Contact', 'type' => 'url', 'label' => 'Link van het adres (Google Maps)', 'default' => 'https://www.google.com/maps/search/?api=1&query=Frijdastraat+10-B+2288+EX+Rijswijk', 'width' => 50 ),
	'site_route_url' => array( 'tab' => 'Contact', 'type' => 'url', 'label' => 'Link van de knop voor de route', 'default' => 'https://www.google.com/maps/dir/?api=1&destination=Frijdastraat+10-B%2C+2288+EX+Rijswijk', 'width' => 50 ),
	'site_instagram' => array( 'tab' => 'Contact', 'type' => 'url', 'label' => 'Instagram', 'default' => 'https://www.instagram.com/', 'width' => 50 ),
	'site_facebook' => array( 'tab' => 'Contact', 'type' => 'url', 'label' => 'Facebook', 'default' => 'https://www.facebook.com/', 'width' => 50 ),
	'site_tiktok' => array( 'tab' => 'Contact', 'type' => 'url', 'label' => 'TikTok', 'default' => 'https://www.tiktok.com/', 'width' => 50 ),
	'site_pinterest' => array( 'tab' => 'Contact', 'type' => 'url', 'label' => 'Pinterest', 'default' => 'https://www.pinterest.com/', 'width' => 50 ),

	/* ---------- Openingstijden ---------- */
	'site_uren_1' => array( 'tab' => 'Openingstijden', 'type' => 'text', 'label' => 'Maandag', 'default' => 'op afspraak', 'width' => 25 ),
	'site_uren_2' => array( 'tab' => 'Openingstijden', 'type' => 'text', 'label' => 'Dinsdag', 'default' => 'op afspraak', 'width' => 25 ),
	'site_uren_3' => array( 'tab' => 'Openingstijden', 'type' => 'text', 'label' => 'Woensdag', 'default' => '10.00 tot 16.00', 'width' => 25 ),
	'site_uren_4' => array( 'tab' => 'Openingstijden', 'type' => 'text', 'label' => 'Donderdag', 'default' => 'op afspraak', 'width' => 25 ),
	'site_uren_5' => array( 'tab' => 'Openingstijden', 'type' => 'text', 'label' => 'Vrijdag', 'default' => 'op afspraak', 'width' => 25 ),
	'site_uren_6' => array( 'tab' => 'Openingstijden', 'type' => 'text', 'label' => 'Zaterdag', 'default' => '10.00 tot 16.00', 'width' => 25 ),
	'site_uren_0' => array( 'tab' => 'Openingstijden', 'type' => 'text', 'label' => 'Zondag', 'default' => 'op afspraak', 'width' => 25 ),
	'site_open_kort' => array( 'tab' => 'Openingstijden', 'type' => 'textarea', 'label' => 'Korte tekst in het showroomblok', 'default' => "Woensdag en zaterdag van 10.00 tot 16.00.\nAndere dagen op afspraak." ),
	'site_open_footer' => array( 'tab' => 'Openingstijden', 'type' => 'textarea', 'label' => 'Korte tekst in de footer', 'default' => 'Woensdag en zaterdag open van 10.00 tot 16.00. Andere dagen op afspraak.', 'instructions' => 'De tijden staan ook in de bovenste balk: zie Algemeen.' ),

	/* ---------- Google-reviews ---------- */
	'site_google_score' => array( 'tab' => 'Google-reviews', 'type' => 'text', 'label' => 'Gemiddelde score', 'default' => '5,0', 'width' => 25 ),
	'site_google_aantal' => array( 'tab' => 'Google-reviews', 'type' => 'text', 'label' => 'Aantal reviews', 'default' => '26', 'width' => 25 ),
	'site_google_url' => array( 'tab' => 'Google-reviews', 'type' => 'url', 'label' => 'Link naar de reviews', 'default' => 'https://www.google.com/maps/search/Limitless+Interiors+Rijswijk', 'width' => 50 ),
	'site_reviews_titel' => array( 'tab' => 'Google-reviews', 'type' => 'title', 'label' => 'Titel van het blok met reviews', 'default' => '{aantal} Google-reviews, gemiddeld *{score}.*', 'instructions' => '{aantal} en {score} worden vervangen door de getallen hierboven. De reviews zelf staan in het menu bij Reviews.' ),

	/* ---------- Showroomblok ---------- */
	'site_showroom_foto' => array( 'tab' => 'Showroomblok', 'type' => 'image', 'label' => 'Foto', 'default' => 'img/hero-kasten-cognac.jpg', 'alt' => 'Showroom in Rijswijk met kastenwanden in cognackleur' ),
	'site_showroom_label' => array( 'tab' => 'Showroomblok', 'type' => 'text', 'label' => 'Label boven de titel', 'default' => 'Showroom Rijswijk', 'instructions' => 'De titel van het blok staat bij elke pagina zelf.' ),
	'site_showroom_tekst' => array( 'tab' => 'Showroomblok', 'type' => 'textarea', 'label' => 'Tekst', 'default' => 'Circa 280 m² keukens, kasten, vloeren en materialen om je te inspireren. Je bent welkom op afspraak, ook als je nog niet precies weet wat je wilt.' ),
	'site_showroom_punten' => array( 'tab' => 'Showroomblok', 'type' => 'list', 'label' => 'Punten met een vinkje', 'default' => array( 'Gratis advies in de showroom', 'Gratis parkeren voor de deur', 'Reactie binnen één werkdag' ) ),
	'site_showroom_route' => array( 'tab' => 'Showroomblok', 'type' => 'text', 'label' => 'Tweede knop op de homepage', 'default' => 'Route en parkeren' ),
	'site_host_foto' => array( 'tab' => 'Showroomblok', 'type' => 'image', 'label' => 'Gastvrouw: foto', 'default' => 'img/jovana.png', 'alt' => 'Jovana', 'size' => array( 480, 600 ) ),
	'site_host_naam' => array( 'tab' => 'Showroomblok', 'type' => 'text', 'label' => 'Gastvrouw: naam', 'default' => 'Jovana', 'width' => 30 ),
	'site_host_tekst' => array( 'tab' => 'Showroomblok', 'type' => 'text', 'label' => 'Gastvrouw: tekst', 'default' => 'Ontvangt je in de showroom en denkt graag met je mee.', 'width' => 70 ),

	/* ---------- Footer ---------- */
	'site_footer_slogan' => array( 'tab' => 'Footer', 'type' => 'text', 'label' => 'Slogan', 'default' => 'We design the world you want to live in' ),
	'site_footer_bedrijf' => array( 'tab' => 'Footer', 'type' => 'text', 'label' => 'Titel eerste kolom', 'default' => 'Limitless Interiors', 'width' => 50 ),
	'site_footer_diensten_titel' => array( 'tab' => 'Footer', 'type' => 'text', 'label' => 'Titel kolom met diensten', 'default' => 'Diensten', 'width' => 50, 'instructions' => 'De diensten zelf staan bij Menu.' ),
	'site_footer_links_titel' => array( 'tab' => 'Footer', 'type' => 'text', 'label' => 'Titel tweede kolom', 'default' => 'Ontdekken' ),
	'site_footer_links' => array(
		'tab' => 'Footer', 'type' => 'rows', 'label' => 'Links tweede kolom', 'layout' => 'table', 'button' => 'Link toevoegen',
		'sub' => limitless_link_fields(),
		'default' => array(
			array( 'naam' => '', 'pagina' => 'diensten', 'anker' => '', 'url' => '' ),
			array( 'naam' => '', 'pagina' => 'projecten', 'anker' => '', 'url' => '' ),
			array( 'naam' => '', 'pagina' => 'werkwijze', 'anker' => '', 'url' => '' ),
			array( 'naam' => '', 'pagina' => 'over', 'anker' => '', 'url' => '' ),
			array( 'naam' => 'Klik door een interieur', 'pagina' => 'ontdek', 'anker' => '', 'url' => '' ),
		),
	),
	'site_footer_contact_titel' => array( 'tab' => 'Footer', 'type' => 'text', 'label' => 'Titel vierde kolom', 'default' => 'Bezoek en contact' ),
	'site_footer_contact' => array(
		'tab' => 'Footer', 'type' => 'rows', 'label' => 'Links vierde kolom', 'layout' => 'table', 'button' => 'Link toevoegen',
		'instructions' => 'Onder deze links staat altijd WhatsApp, met het nummer van het tabblad Contact.',
		'sub' => limitless_link_fields(),
		'default' => array(
			array( 'naam' => '', 'pagina' => 'showroom', 'anker' => '', 'url' => '' ),
			array( 'naam' => 'Plan je showroombezoek', 'pagina' => 'showroom', 'anker' => 'afspraak', 'url' => '' ),
			array( 'naam' => 'Stuur ons een bericht', 'pagina' => 'showroom', 'anker' => 'bericht', 'url' => '' ),
		),
	),
	'site_footer_copyright' => array( 'tab' => 'Footer', 'type' => 'text', 'label' => 'Copyrightregel', 'default' => '© {jaar} Limitless Interiors', 'instructions' => '{jaar} wordt het huidige jaar.' ),
	'site_privacy_naam' => array( 'tab' => 'Footer', 'type' => 'text', 'label' => 'Privacy: naam van de link', 'default' => 'Privacyverklaring', 'width' => 50 ),
	'site_privacy_pagina' => array( 'tab' => 'Footer', 'type' => 'page', 'label' => 'Privacy: pagina', 'default' => '', 'width' => 50, 'instructions' => 'De link werkt zodra de pagina gepubliceerd is.' ),
	'site_cookies_naam' => array( 'tab' => 'Footer', 'type' => 'text', 'label' => 'Cookies: naam van de link', 'default' => 'Cookiebeleid en instellingen', 'width' => 50 ),
	'site_cookies_pagina' => array( 'tab' => 'Footer', 'type' => 'page', 'label' => 'Cookies: pagina', 'default' => '', 'width' => 50, 'instructions' => 'De link werkt zodra de pagina gepubliceerd is.' ),

	/* ---------- Bel me terug ---------- */
	'site_terugbel_titel' => array( 'tab' => 'Bel me terug', 'type' => 'title', 'label' => 'Titel van het venster', 'default' => 'Bel me *terug*.' ),
	'site_terugbel_tekst' => array( 'tab' => 'Bel me terug', 'type' => 'text', 'label' => 'Tekst', 'default' => 'Laat je naam en nummer achter. We bellen je binnen één werkdag.', 'instructions' => 'De velden van het formulier staan in het menu bij Contact (Contact Form 7).' ),

	/* ---------- 404 ---------- */
	'site_404_titel' => array( 'tab' => '404', 'type' => 'title', 'label' => 'Titel', 'default' => 'Deze pagina bestaat niet *(meer)*.' ),
	'site_404_tekst' => array( 'tab' => '404', 'type' => 'textarea', 'label' => 'Tekst', 'default' => 'Misschien is hij verhuisd. Hiermee kom je verder:' ),
);
