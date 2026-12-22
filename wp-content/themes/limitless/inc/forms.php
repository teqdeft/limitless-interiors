<?php
/**
 * The two forms of the design, as Contact Form 7 forms (Contact → Contactformulieren):
 *   terugbellen      the "Bel me terug" window on every page
 *   showroombezoek   "Plan je showroombezoek" on the page Showroom en contact
 *
 * The forms are made once with the markup of the design. After that they are edited in Contact Form 7: texts, fields,
 * mail and messages. The templates print them with limitless_form( 'key' ). After sending, assets/js/wp.js goes to the
 * page "Bedankt".
 */

defined( 'ABSPATH' ) || exit;

/** Where the forms are sent (the address on the contact page). */
const LIMITLESS_FORM_EMAIL = 'info@limitless-interiors.com';

/** The forms: title, element id, form template and mail. */
function limitless_forms() {
	$button = fn( $label, $class ) => '<button class="btn btn--primary ' . $class . '" type="submit">' . $label . ' <span class="i i--arrow" aria-hidden="true"></span></button>';
	$field  = fn( $label, $tag ) => "<div class=\"field\">\n  {$label}\n  {$tag}\n</div>";

	return array(
		'terugbellen' => array(
			'title' => 'Bel me terug (venster op elke pagina)',
			'id'    => 'terugbellen',
			'form'  => implode(
				"\n",
				array(
					$field( '<label for="cbName">Naam <span>*</span></label>', '[text* naam id:cbName autocomplete:name maxlength:100 placeholder "Je naam"]' ),
					$field( '<label for="cbPhone">Telefoonnummer <span>*</span></label>', '[tel* telefoon id:cbPhone autocomplete:tel maxlength:30 placeholder "06 12 34 56 78"]' ),
					'<div class="field">',
					'  <fieldset>',
					'    <legend>Wanneer kunnen we je het beste bellen?</legend>',
					'    <div class="daypart">[radio moment use_label_element default:3 "Ochtend" "Middag" "Maakt niet uit"]</div>',
					'  </fieldset>',
					'</div>',
					$button( 'Bel me terug', 'callback__submit' ),
				)
			),
			'mail'  => array(
				'subject'   => 'Terugbelverzoek van [naam]',
				'recipient' => LIMITLESS_FORM_EMAIL,
				'body'      => "Terugbelverzoek via de website.\n\nNaam: [naam]\nTelefoon: [telefoon]\nBeste moment: [moment]\n\n-- \nVerstuurd via [_url]",
				'headers'   => '',
			),
		),
		'showroombezoek' => array(
			'title' => 'Plan je showroombezoek (Showroom en contact)',
			'id'    => 'showroombezoek',
			'form'  => implode(
				"\n",
				array(
					'<div class="afs-step">',
					'  <span class="afs-step__num" aria-hidden="true">1</span>',
					'  <div>',
					'    <h3 class="afs-step__title"><span class="sr-only">Stap 1: </span>Je gegevens</h3>',
					'    <p class="afs-step__sub">Zodat we je kunnen terugbellen.</p>',
					'  </div>',
					'</div>',
					'<p class="afs__req">Velden met <span aria-hidden="true">*</span> zijn verplicht.</p>',
					'<div class="afs__grid">',
					$field( '<label for="vVoornaam">Voornaam of voorletters <span aria-hidden="true">*</span></label>', '[text* voornaam id:vVoornaam autocomplete:given-name maxlength:100 placeholder "Je voornaam"]' ),
					$field( '<label for="vAchternaam">Achternaam <span aria-hidden="true">*</span></label>', '[text* achternaam id:vAchternaam autocomplete:family-name maxlength:100 placeholder "Je achternaam"]' ),
					$field( '<label for="vEmail">E-mail <span aria-hidden="true">*</span></label>', '[email* email id:vEmail autocomplete:email maxlength:150 placeholder "naam@voorbeeld.nl"]' ),
					$field( '<label for="vTelefoon">Telefoonnummer <span aria-hidden="true">*</span></label>', '[tel* telefoon id:vTelefoon autocomplete:tel maxlength:30 placeholder "06 12 34 56 78"]' ),
					'</div>',
					'<div class="afs-step afs-step--2">',
					'  <span class="afs-step__num" aria-hidden="true">2</span>',
					'  <div>',
					'    <h3 class="afs-step__title"><span class="sr-only">Stap 2: </span>Je bezoek</h3>',
					'    <p class="afs-step__sub">Waar gaat het om, en wanneer past het jou?</p>',
					'  </div>',
					'</div>',
					$field( '<label for="vOnderwerp">Waar gaat het om?</label>', '[select onderwerp id:vOnderwerp first_as_label "Kies een dienst of product" "Keukens" "Kasten op maat" "Complete interieurs" "Vloeren, wanden en traprenovatie" "Meubels, accessoires en raamdecoratie" "Badkamers" "3D-ontwerp en lichtplan" "Iets anders"]' ),
					'<div class="field">',
					'  <fieldset aria-describedby="vDatumHelp">',
					'    <legend>Voorkeursdata</legend>',
					'    <p class="afs__help" id="vDatumHelp">Kies de dagen en het dagdeel die jou passen. We bellen je om de afspraak vast te zetten.</p>',
					'    <div class="daypart afs__days" role="group" aria-label="Dagen">[checkbox dagen use_label_element "ma|maandag" "di|dinsdag" "wo|woensdag" "do|donderdag" "vr|vrijdag" "za|zaterdag" "zo|zondag"]</div>',
					'    <div class="daypart afs__daypart" role="group" aria-label="Dagdeel">[checkbox dagdeel exclusive use_label_element "Ochtend" "Middag" "Maakt niet uit"]</div>',
					'  </fieldset>',
					'</div>',
					$field( '<label for="vBericht">Bericht <span class="afs__opt">optioneel</span></label>', '[textarea bericht id:vBericht x4 maxlength:3000 placeholder "Vertel kort wat je zoekt"]' ),
					$button( 'Verstuur aanvraag', 'afs__submit' ),
					'<p class="afs__after">Na het versturen zie je een bevestiging. Limitless bevestigt de afspraak zelf, persoonlijk.</p>',
				)
			),
			'mail'  => array(
				'subject'   => 'Aanvraag showroombezoek van [voornaam] [achternaam]',
				'recipient' => LIMITLESS_FORM_EMAIL,
				'body'      => "Aanvraag voor een showroombezoek via de website.\n\nNaam: [voornaam] [achternaam]\nE-mail: [email]\nTelefoon: [telefoon]\n\nOnderwerp: [onderwerp]\nVoorkeursdagen: [dagen]\nDagdeel: [dagdeel]\n\nBericht: [bericht]\n\n-- \nVerstuurd via [_url]",
				'headers'   => 'Reply-To: [voornaam] [achternaam] <[email]>',
			),
			// "Je krijgt direct een bevestiging": a copy for the visitor
			'reply' => array(
				'subject'   => 'We hebben je aanvraag ontvangen',
				'recipient' => '[email]',
				'body'      => "Hallo [voornaam],\n\nBedankt voor je aanvraag voor een showroombezoek. Binnen één werkdag bellen we je om de afspraak vast te zetten.\n\nDit heb je ingevuld:\nTelefoon: [telefoon]\nOnderwerp: [onderwerp]\nVoorkeursdagen: [dagen]\nDagdeel: [dagdeel]\n\nGroet,\nLimitless Interiors\n" . limitless_site( 'straat' ) . ', ' . limitless_site( 'plaats' ) . "\n" . limitless_site( 'telefoon' ),
				'headers'   => 'Reply-To: ' . LIMITLESS_FORM_EMAIL,
			),
		),
	);
}

/** Dutch messages for both forms. */
function limitless_form_messages() {
	$failed = 'Versturen is niet gelukt. Probeer het later opnieuw of bel ons op ' . limitless_site( 'telefoon' ) . '.';
	return array(
		'mail_sent_ok'     => 'Bedankt, we hebben je aanvraag ontvangen.',
		'mail_sent_ng'     => $failed,
		'validation_error' => 'Niet alle velden zijn goed ingevuld. Kijk de velden met een melding na.',
		'spam'             => $failed,
		'invalid_required' => 'Vul dit veld in.',
		'invalid_too_long' => 'Deze tekst is te lang.',
		'invalid_too_short' => 'Deze tekst is te kort.',
		'invalid_email'    => 'Vul een geldig e-mailadres in, bijvoorbeeld naam@voorbeeld.nl.',
		'invalid_tel'      => 'Vul een geldig telefoonnummer in, bijvoorbeeld 06 12 34 56 78.',
	);
}

/** Create the forms that do not exist yet (once; after that they belong to Contact Form 7). */
function limitless_seed_forms() {
	if ( ! function_exists( 'wpcf7_save_contact_form' ) ) {
		return;
	}
	$ids     = (array) get_option( 'limitless_forms', array() );
	$changed = false;
	foreach ( limitless_forms() as $key => $def ) {
		if ( ! empty( $ids[ $key ] ) ) {
			continue; // made before: a form the editor deleted stays deleted
		}
		$form = wpcf7_save_contact_form(
			array(
				'title'               => $def['title'],
				'locale'              => 'nl_NL',
				'form'                => $def['form'],
				'mail'                => limitless_form_mail( $def['mail'] ),
				'mail_2'              => isset( $def['reply'] ) ? limitless_form_mail( $def['reply'] ) : array( 'active' => false ),
				'messages'            => array_merge( array_map( fn( $m ) => $m['default'], wpcf7_messages() ), limitless_form_messages() ),
				'additional_settings' => '',
			)
		);
		if ( $form ) {
			$ids[ $key ] = $form->id();
			$changed     = true;
		}
	}
	if ( $changed ) {
		update_option( 'limitless_forms', $ids );
	}
}

/** A mail of a form, as Contact Form 7 saves it. Lines with only empty fields are left out. */
function limitless_form_mail( $mail ) {
	return array(
		'active'             => true,
		'subject'            => $mail['subject'],
		'sender'             => '[_site_title] <wordpress@' . limitless_form_domain() . '>',
		'recipient'          => $mail['recipient'],
		'body'               => $mail['body'],
		'additional_headers' => $mail['headers'],
		'attachments'        => '',
		'use_html'           => false,
		'exclude_blank'      => true,
	);
}

/** The forms are made when an administrator is in the admin (also when Contact Form 7 is activated later), or by the setup. */
add_action( 'admin_init', 'limitless_seed_forms', 40 );

/**
 * Bring a form made by an earlier version of the theme in line with the design: a placeholder in every field and a
 * list for "Waar gaat het om?". Runs once. Only a tag that is still exactly as the theme made it is replaced, so a
 * field the editor changed in Contact Form 7 stays as it is.
 */
function limitless_upgrade_forms() {
	if ( (int) get_option( 'limitless_forms_rev', 1 ) >= 2 || ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}
	$ids  = (array) get_option( 'limitless_forms', array() );
	$form = empty( $ids['showroombezoek'] ) ? null : WPCF7_ContactForm::get_instance( $ids['showroombezoek'] );
	if ( $form ) {
		$old = $form->prop( 'form' );
		$new = strtr(
			$old,
			array(
			'[text* voornaam id:vVoornaam autocomplete:given-name maxlength:100]'
				=> '[text* voornaam id:vVoornaam autocomplete:given-name maxlength:100 placeholder "Je voornaam"]',
			'[text* achternaam id:vAchternaam autocomplete:family-name maxlength:100]'
				=> '[text* achternaam id:vAchternaam autocomplete:family-name maxlength:100 placeholder "Je achternaam"]',
			'[email* email id:vEmail autocomplete:email maxlength:150]'
				=> '[email* email id:vEmail autocomplete:email maxlength:150 placeholder "naam@voorbeeld.nl"]',
			'[tel* telefoon id:vTelefoon autocomplete:tel maxlength:30]'
				=> '[tel* telefoon id:vTelefoon autocomplete:tel maxlength:30 placeholder "06 12 34 56 78"]',
			'[text onderwerp id:vOnderwerp autocomplete:off maxlength:200]'
				=> '[select onderwerp id:vOnderwerp first_as_label "Kies een dienst of product" "Keukens" "Kasten op maat" "Complete interieurs" "Vloeren, wanden en traprenovatie" "Meubels, accessoires en raamdecoratie" "Badkamers" "3D-ontwerp en lichtplan" "Iets anders"]',
			'[textarea bericht id:vBericht x4 maxlength:3000]'
				=> '[textarea bericht id:vBericht x4 maxlength:3000 placeholder "Vertel kort wat je zoekt"]',
			)
		);
		if ( $new !== $old ) {
			$form->set_properties( array( 'form' => $new ) );
			$form->save();
		}
	}
	update_option( 'limitless_forms_rev', 2 );
}
add_action( 'init', 'limitless_upgrade_forms', 99 );

/** The site's domain without "www.", for the sender address. */
function limitless_form_domain() {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	return preg_replace( '/^www\./', '', $host ? $host : 'localhost' );
}

/** Print a form (by key). */
function limitless_form( $key ) {
	$ids  = (array) get_option( 'limitless_forms', array() );
	$form = ! empty( $ids[ $key ] ) && function_exists( 'wpcf7_contact_form' ) ? wpcf7_contact_form( (int) $ids[ $key ] ) : null;
	if ( ! $form ) {
		// Without Contact Form 7 there is still a way to get in touch.
		echo '<p class="lim-noform">Stuur een e-mail naar <a class="text-link" href="' . esc_url( 'mailto:' . limitless_site( 'email' ) ) . '">' . esc_html( limitless_site( 'email' ) ) . '</a>.</p>';
		return;
	}
	if ( function_exists( 'wpcf7_enqueue_scripts' ) ) {
		wpcf7_enqueue_scripts();
	}
	echo do_shortcode( sprintf( '[contact-form-7 id="%d" html_id="%s" html_class="lim-form" html_title="%s"]', $form->id(), esc_attr( $key ), esc_attr( trim( preg_replace( '/[\\[\\]"]|\\(.*$/', '', $form->title() ) ) ) ) );
}

// Contact Form 7's script only where limitless_form() prints a form, its styles are in wp.css, and no extra <p>/<br>.
add_filter( 'wpcf7_load_js', '__return_false' );
add_filter( 'wpcf7_load_css', '__return_false' );
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/** The days are buttons with "ma", "di", ...: give a screen reader the whole word. */
function limitless_form_elements( $html ) {
	$days = array( 'ma' => 'maandag', 'di' => 'dinsdag', 'wo' => 'woensdag', 'do' => 'donderdag', 'vr' => 'vrijdag', 'za' => 'zaterdag', 'zo' => 'zondag' );
	return preg_replace_callback(
		'/<input type="checkbox" name="dagen\[\]" value="(\w+)"/',
		fn( $m ) => $m[0] . ( isset( $days[ $m[1] ] ) ? ' aria-label="' . $days[ $m[1] ] . '"' : '' ),
		$html
	);
}
add_filter( 'wpcf7_form_elements', 'limitless_form_elements' );
