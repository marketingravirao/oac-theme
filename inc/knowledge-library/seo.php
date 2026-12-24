<?php
/**
 * Knowledge Library SEO: title, description, canonical, Open Graph and JSON-LD
 * (CollectionPage + ItemList on the home, Article + BreadcrumbList on articles,
 * with the paywall markup for course articles).
 */
defined( 'ABSPATH' ) || exit;

const OAC_LIBRARY_HOME_TITLE = 'Knowledge Library | Vedic Astrology & Jyotisha Articles';
const OAC_LIBRARY_HOME_DESCRIPTION = 'Explore Vedic astrology through articles on nakshatras, planetary wisdom, classical texts, sacred stories and traditional methods of prediction.';

function oac_library_is_home() {
	return is_post_type_archive( OAC_LIBRARY_TYPE );
}

function oac_library_title( $post ) {
	$post = get_post( $post );
	$seo = trim( (string) get_post_meta( $post->ID, 'lib_seo_title', true ) );
	if ( $seo ) {
		return $seo;
	}
	$subtitle = trim( (string) get_post_meta( $post->ID, 'lib_subtitle', true ) );
	return get_the_title( $post ) . ( $subtitle ? ': ' . $subtitle : '' );
}

function oac_library_description( $post ) {
	$post = get_post( $post );
	$seo = trim( (string) get_post_meta( $post->ID, 'lib_seo_description', true ) );
	return $seo ?: wp_strip_all_tags( get_the_excerpt( $post ) );
}

function oac_library_document_title( $title ) {
	if ( oac_library_is_home() ) {
		return OAC_LIBRARY_HOME_TITLE;
	}
	if ( oac_library_is_rubric() ) {
		return html_entity_decode( oac_library_current_rubric()->name ) . ' | Knowledge Library';
	}
	if ( is_singular( OAC_LIBRARY_TYPE ) ) {
		return wp_strip_all_tags( oac_library_title( get_queried_object() ) );
	}
	return $title;
}
add_filter( 'pre_get_document_title', 'oac_library_document_title', 20 );

/** Our own canonical replaces the core one on articles. */
function oac_library_head_setup() {
	if ( is_singular( OAC_LIBRARY_TYPE ) ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
}
add_action( 'template_redirect', 'oac_library_head_setup' );

function oac_library_json_ld( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

function oac_library_organization() {
	return array(
		'@type' => 'Organization',
		'name' => 'Online Astrology Classes',
		'url' => home_url( '/' ),
		'logo' => array( '@type' => 'ImageObject', 'url' => get_theme_file_uri( '/assets/images/oac-logo.png' ) ),
	);
}

function oac_library_head() {
	if ( oac_library_is_rubric() ) {
		oac_library_rubric_head();
		return;
	}
	if ( ! oac_library_is_home() && ! is_singular( OAC_LIBRARY_TYPE ) ) {
		return;
	}
	$home = oac_library_is_home();
	$post = $home ? null : get_queried_object();
	$title = $home ? OAC_LIBRARY_HOME_TITLE : wp_strip_all_tags( oac_library_title( $post ) );
	$description = $home ? OAC_LIBRARY_HOME_DESCRIPTION : oac_library_description( $post );
	$url = $home ? oac_library_home_url() : get_permalink( $post );
	$image = $home ? get_theme_file_uri( '/assets/images/library/og-knowledge-library.jpg' ) : ( get_the_post_thumbnail_url( $post, 'full' ) ?: get_theme_file_uri( '/assets/images/library/og-knowledge-library.jpg' ) );

	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
	printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
	$og = array(
		'og:type' => $home ? 'website' : 'article',
		'og:site_name' => 'Online Astrology Classes',
		'og:title' => $title,
		'og:description' => $description,
		'og:url' => $url,
		'og:locale' => 'en_GB',
		'og:image' => $image,
		'og:image:alt' => $title,
	);
	foreach ( $og as $property => $content ) {
		printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";

	$crumbs = array(
		array( 'Home', home_url( '/' ) ),
		array( 'Knowledge Library', oac_library_home_url() ),
	);

	if ( $home ) {
		$items = array();
		global $wp_query;
		foreach ( $wp_query->posts as $i => $article ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink( $article ), 'name' => get_the_title( $article ) );
		}
		oac_library_json_ld( array(
			'@context' => 'https://schema.org',
			'@type' => 'CollectionPage',
			'name' => 'Knowledge Library',
			'description' => $description,
			'url' => $url,
			'inLanguage' => 'en-GB',
			'isPartOf' => array( '@type' => 'WebSite', 'name' => 'Online Astrology Classes', 'url' => home_url( '/' ) ),
			'mainEntity' => array( '@type' => 'ItemList', 'itemListElement' => $items ),
		) );
	} else {
		$topics = oac_library_topics_of( $post );
		if ( $topics ) {
			$crumbs[] = array( html_entity_decode( $topics[0]->name ), oac_library_topic_url( $topics[0] ) );
		}
		foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
			if ( oac_library_is_live( $ancestor ) ) {
				$crumbs[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
			}
		}
		$crumbs[] = array( get_the_title( $post ), $url );
		$article = array(
			'@context' => 'https://schema.org',
			'@type' => 'Article',
			'headline' => $title,
			'description' => $description,
			'inLanguage' => 'en-GB',
			'url' => $url,
			'mainEntityOfPage' => $url,
			'image' => $image,
			'datePublished' => get_post_time( 'c', true, $post ),
			'dateModified' => get_post_modified_time( 'c', true, $post ),
			'author' => array( '@type' => 'Organization', 'name' => 'Online Astrology Classes', 'url' => home_url( '/' ) ),
			'publisher' => oac_library_organization(),
		);
		if ( $topics ) {
			$article['articleSection'] = html_entity_decode( $topics[0]->name );
		}
		if ( ! oac_library_is_free( $post ) ) {
			$article['isAccessibleForFree'] = false;
			$article['hasPart'] = array( '@type' => 'WebPageElement', 'isAccessibleForFree' => false, 'cssSelector' => '.library-text__members' );
		}
		oac_library_json_ld( $article );
	}

	$list = array();
	foreach ( $crumbs as $i => $crumb ) {
		$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb[0], 'item' => $crumb[1] );
	}
	oac_library_json_ld( array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list ) );
}
add_action( 'wp_head', 'oac_library_head', 5 );

/** Rubric page: title, description (the intro line), canonical, Open Graph, CollectionPage + ItemList + BreadcrumbList. */
function oac_library_rubric_head() {
	$topic = oac_library_current_rubric();
	$name = html_entity_decode( $topic->name );
	$title = $name . ' | Knowledge Library';
	$description = oac_library_topic_intro( $topic );
	$url = oac_library_topic_url( $topic );
	$image = get_theme_file_uri( '/assets/images/library/og-knowledge-library.jpg' );

	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
	printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
	$og = array(
		'og:type' => 'website',
		'og:site_name' => 'Online Astrology Classes',
		'og:title' => $title,
		'og:description' => $description,
		'og:url' => $url,
		'og:locale' => 'en_GB',
		'og:image' => $image,
		'og:image:alt' => $title,
	);
	foreach ( $og as $property => $content ) {
		printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";

	$items = array();
	foreach ( oac_library_topic_articles( $topic ) as $i => $article ) {
		$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'url' => get_permalink( $article ), 'name' => get_the_title( $article ) );
	}
	oac_library_json_ld( array(
		'@context' => 'https://schema.org',
		'@type' => 'CollectionPage',
		'name' => $name,
		'description' => $description,
		'url' => $url,
		'inLanguage' => 'en-GB',
		'isPartOf' => array( '@type' => 'WebSite', 'name' => 'Online Astrology Classes', 'url' => home_url( '/' ) ),
		'mainEntity' => array( '@type' => 'ItemList', 'numberOfItems' => count( $items ), 'itemListElement' => $items ),
	) );
	oac_library_json_ld( array(
		'@context' => 'https://schema.org',
		'@type' => 'BreadcrumbList',
		'itemListElement' => array(
			array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
			array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Knowledge Library', 'item' => oac_library_home_url() ),
			array( '@type' => 'ListItem', 'position' => 3, 'name' => $name, 'item' => $url ),
		),
	) );
}
