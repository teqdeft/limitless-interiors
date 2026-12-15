<?php
/**
 * The fields of a review (post type Reviews). The title of the post is the name of the customer.
 */
defined( 'ABSPATH' ) || exit;

return array(
	'review_tekst'   => array( 'tab' => 'Review', 'type' => 'textarea', 'label' => 'Tekst van de review', 'instructions' => 'Twee of drie zinnen past het mooist.' ),
	'review_plaats'  => array( 'tab' => 'Review', 'type' => 'text', 'label' => 'Plaats', 'width' => 50 ),
	'review_sterren' => array( 'tab' => 'Review', 'type' => 'select', 'label' => 'Sterren', 'default' => '5', 'choices' => array( '5' => '5', '4' => '4', '3' => '3', '2' => '2', '1' => '1' ), 'width' => 50 ),
);
