<?php
defined( 'ABSPATH' ) || exit;
/** Editable, niche-specific sections, rendered during import only. */
function musico_home_features( $site ) {
	$inside = '';
	$i = array_search( $site['key'], array_keys( musico_starter_briefs() ), true );
	$inside = musico_recording( $i );
	return $inside ? musico_starter_group( 'cl-extra', $inside ) : '';
}
function musico_catalog_features( $site ) {
	$inside = '';
	$offset = array_search( $site['key'], array_keys( musico_starter_briefs() ), true );
	foreach ( $site['items'] as $i => $item ) {
		$inside .= musico_starter_text( $item[0], 3 ) . musico_recording( ( $offset + $i ) % 6 );
	}
	return $inside ? musico_starter_group( 'cl-extra', $inside ) : '';
}
function musico_recording( $i ) {
	$src = esc_url( get_parent_theme_file_uri( 'assets/audio/' . ( 1 + $i ) . '.mp3' ) );
	return '<!-- wp:audio --><figure class="wp-block-audio"><audio controls src="' . $src . '"></audio></figure><!-- /wp:audio -->';
}
