<?php
/** Build editable core blocks for previews, pages and template parts. */
defined( 'ABSPATH' ) || exit;

function musico_get_starter_sites() {
	$sites  = musico_starter_briefs();
	$labels = musico_starter_labels();
	foreach ( $sites as $key => &$site ) {
		$base = 'musico/collection-' . $key . '-';
		$site['home']   = $base . 'home';
		$site['header'] = $base . 'header';
		$site['footer'] = $base . 'footer';
		foreach ( array( 'catalog', 'story', 'contact' ) as $role ) {
			$site['pages'][ $role ] = array( 'title' => $labels[ $role ], 'pattern' => $base . $role );
		}
	}
	return $sites;
}

function musico_starter_group( $class, $inside, $anchor = '', $wide = false ) {
	$attrs = array( 'className' => $class, 'layout' => array( 'type' => 'default' ) );
	if ( $wide ) {
		$attrs['align'] = 'full';
	}
	if ( $anchor ) {
		$attrs['anchor'] = $anchor;
	}
	return '<!-- wp:group ' . serialize_block_attributes( $attrs ) . ' --><div class="wp-block-group ' .
		( $wide ? 'alignfull ' : '' ) . esc_attr( $class ) . '"' . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) .
		'>' . $inside . '</div><!-- /wp:group -->';
}

function musico_starter_text( $value, $level = 0, $class = '' ) {
	$tag   = $level ? 'h' . $level : 'p';
	$block = $level ? 'heading' : 'paragraph';
	$attrs = array();
	if ( $level && 2 !== $level ) {
		$attrs['level'] = $level;
	}
	if ( $class ) {
		$attrs['className'] = $class;
	}
	$classes = trim( ( $level ? 'wp-block-heading ' : '' ) . $class );
	$text = str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), esc_html( $value ) );
	return '<!-- wp:' . $block . ( $attrs ? ' ' . serialize_block_attributes( $attrs ) : '' ) . ' --><' . $tag .
		( $classes ? ' class="' . esc_attr( $classes ) . '"' : '' ) . '>' . $text . '</' . $tag . '><!-- /wp:' . $block . ' -->';
}

function musico_starter_image( $photo ) {
	$url = get_parent_theme_file_uri( 'assets/images/' . $photo[0] );
	return '<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="' .
		esc_url( $url ) . '" alt="' . esc_attr( $photo[1] ) . '"/></figure><!-- /wp:image -->';
}

function musico_starter_link( $label, $target ) {
	return '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' .
		esc_url( $target ) . '">' . str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), esc_html( $label ) ) .
		'</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
}

function musico_starter_section( $site, $role ) {
	$labels = musico_starter_labels();
	$photos = $site['photos'];
	$class  = 'cl-site cl-' . $site['design'] . ' cl-' . $role . ' cl-site-' . $site['key'];
	$button = musico_starter_link( $site['cta'], '#cl-action' );
	$label  = musico_starter_text( $site['title'], 0, 'cl-label' );
	$front  = ! empty( $site['one_page'] );
	$level  = $front ? 2 : 1;

	if ( 'header' === $role || 'footer' === $role ) {
		$name = '<!-- wp:site-logo {"width":52,"shouldSyncIcon":false} /--><!-- wp:site-title {"level":0} /-->';
		$bar  = musico_starter_group( 'cl-brand', $name );
		if ( 'header' === $role ) {
			$bar .= '<!-- wp:navigation {"overlayMenu":"mobile"} /-->' . $button;
		} else {
			$bar .= musico_starter_text( $site['headline'] ) . musico_starter_link( $labels['catalog'], '#cl-catalog' );
		}
		return musico_starter_group( $class, $bar, '', true );
	}

	if ( 'home' === $role ) {
		$copy = $label . musico_starter_text( $site['headline'], 1 ) . musico_starter_text( $site['summary'] ) . $button;
		$hero = musico_starter_group( 'cl-hero', musico_starter_group( 'cl-copy', $copy ) . musico_starter_image( $photos[0] ) );
		$hero .= musico_home_features( $site );
		if ( ! $front ) {
			$intro = musico_starter_text( $labels['catalog'], 2 ) . musico_starter_cards( $site, 3 ) .
				musico_starter_link( $labels['catalog'], '#cl-catalog' );
			$story = musico_starter_group( 'cl-feature', musico_starter_image( $photos[4] ) .
				musico_starter_group( 'cl-copy', musico_starter_text( $site['heading'], 2 ) .
					musico_starter_text( $site['body'] ) . musico_starter_link( $labels['story'], '#cl-story' ) ) );
			$cards = musico_starter_group( 'cl-panel', $intro );
			$hero .= in_array( $site['design'], array( 'journal', 'immersive', 'coast' ), true ) ? $story . $cards : $cards . $story;
		}
		return musico_starter_group( $class, $hero, 'cl-front', true );
	}

	if ( 'catalog' === $role ) {
		$content = musico_starter_text( $labels['catalog'], $level ) . musico_starter_cards( $site, $level + 1 );
		$content = apply_filters( 'musico_starter_catalog', $content, $site );
		$content .= musico_catalog_features( $site ) . $button;
	} elseif ( 'story' === $role ) {
		$copy = musico_starter_text( $site['heading'], $level ) . musico_starter_text( $site['body'] ) . $button;
		$content = musico_starter_group( 'cl-feature', musico_starter_image( $photos[4] ) . musico_starter_group( 'cl-copy', $copy ) );
		$content .= musico_starter_group( 'cl-strip', musico_starter_image( $photos[5] ) . musico_starter_image( $photos[0] ) );
	} else {
		$copy = musico_starter_text( $site['cta'], $level ) . musico_starter_text( $labels['notice'] );
		$form = '<!-- wp:shortcode -->' . $labels['form'] . '<!-- /wp:shortcode -->';
		$content = musico_starter_group( 'cl-feature', musico_starter_group( 'cl-copy', $copy . musico_starter_image( $photos[5] ) ) .
			musico_starter_group( 'cl-form', $form ) );
	}
	return musico_starter_group( $class, $content, 'cl-' . $role, true );
}

function musico_starter_cards( $site, $level ) {
	$cards = '';
	foreach ( $site['items'] as $index => $item ) {
		$cards .= musico_starter_group( 'cl-card', musico_starter_image( $site['photos'][ $index + 1 ] ) .
			musico_starter_text( $item[0], $level, 'cl-item' ) . musico_starter_text( $item[1] ) );
	}
	return musico_starter_group( 'cl-cards', $cards );
}

function musico_register_starter_sections() {
	static $registered = false;
	if ( $registered ) {
		return;
	}
	$registered = true;
	foreach ( musico_get_starter_sites() as $site ) {
		foreach ( array( 'header', 'footer', 'home', 'catalog', 'story', 'contact' ) as $role ) {
			$pattern = $site[ $role ] ?? $site['pages'][ $role ]['pattern'];
			register_block_pattern( $pattern, array(
				'title'    => $site['title'] . ' / ' . ( $site['pages'][ $role ]['title'] ?? $role ),
				'inserter' => false,
				'content'  => musico_starter_section( $site, $role ),
			) );
		}
	}
}
