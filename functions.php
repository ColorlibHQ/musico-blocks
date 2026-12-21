<?php
/** Native site editing, optional starter setup and Colorlib updates. */
defined( 'ABSPATH' ) || exit;
const MUSICO_VERSION = '1.0.1';
const MUSICO_SETUP_FLAG = 'musico_front_page_created';

add_action( 'after_setup_theme', static function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
} );
add_action( 'wp_enqueue_scripts', static function () {
	wp_enqueue_style( 'musico', get_stylesheet_uri(), array(), MUSICO_VERSION );
} );
require get_parent_theme_file_path( 'inc/updates.php' );
require get_parent_theme_file_path( 'inc/enquiry.php' );
require get_parent_theme_file_path( 'inc/starter-core.php' );
require get_parent_theme_file_path( 'inc/starter-content.php' );
require get_parent_theme_file_path( 'inc/starter-layouts.php' );
require get_parent_theme_file_path( 'inc/starter-setup.php' );
require get_parent_theme_file_path( 'inc/starter-screen.php' );

add_filter( 'musico_enquiry_fields', static function ( $fields ) {
	unset( $fields['company'] );
	$choices = musico_starter_item_names();
	if ( $choices ) {
		$fields = array( 'interest' => array(
			'label' => musico_starter_labels()['item'], 'type' => 'select', 'required' => false, 'options' => $choices,
		) ) + $fields;
	}
	return $fields;
} );
require get_parent_theme_file_path( 'inc/features.php' );

require get_parent_theme_file_path( 'inc/showcase.php' );
