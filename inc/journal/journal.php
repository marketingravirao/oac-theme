<?php
/**
 * The Journal: one post type for the articles that used to be split between the blog (posts)
 * and News. URLs: /journal/, /journal/<slug>/, /journal/category/<slug>/, /journal/tag/<slug>/.
 * Old blog and news addresses redirect here (see oac_journal_redirect_legacy()).
 */

defined( 'ABSPATH' ) || exit;

const OAC_JOURNAL_TYPE = 'journal';

require_once __DIR__ . '/landing.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/cli.php';
}

function oac_journal_register() {
	register_taxonomy(
		'journal_category',
		OAC_JOURNAL_TYPE,
		array(
			'labels' => array(
				'name' => __( 'Journal Categories', 'oac-theme' ),
				'singular_name' => __( 'Journal Category', 'oac-theme' ),
				'menu_name' => __( 'Categories', 'oac-theme' ),
				'all_items' => __( 'All Categories', 'oac-theme' ),
				'edit_item' => __( 'Edit Category', 'oac-theme' ),
				'add_new_item' => __( 'Add New Category', 'oac-theme' ),
			),
			'hierarchical' => true,
			'public' => true,
			'show_in_rest' => true,
			'show_admin_column' => true,
			'rewrite' => array( 'slug' => 'journal/category', 'with_front' => false, 'hierarchical' => true ),
		)
	);

	register_taxonomy(
		'journal_tag',
		OAC_JOURNAL_TYPE,
		array(
			'labels' => array(
				'name' => __( 'Journal Tags', 'oac-theme' ),
				'singular_name' => __( 'Journal Tag', 'oac-theme' ),
				'menu_name' => __( 'Tags', 'oac-theme' ),
				'all_items' => __( 'All Tags', 'oac-theme' ),
				'edit_item' => __( 'Edit Tag', 'oac-theme' ),
				'add_new_item' => __( 'Add New Tag', 'oac-theme' ),
			),
			'hierarchical' => false,
			'public' => true,
			'show_in_rest' => true,
			'show_admin_column' => true,
			'rewrite' => array( 'slug' => 'journal/tag', 'with_front' => false ),
		)
	);

	register_post_type(
		OAC_JOURNAL_TYPE,
		array(
			'labels' => array(
				'name' => __( 'Journal', 'oac-theme' ),
				'singular_name' => __( 'Journal Article', 'oac-theme' ),
				'add_new' => __( 'Add Article', 'oac-theme' ),
				'add_new_item' => __( 'Add New Journal Article', 'oac-theme' ),
				'edit_item' => __( 'Edit Journal Article', 'oac-theme' ),
				'new_item' => __( 'New Journal Article', 'oac-theme' ),
				'view_item' => __( 'View Article', 'oac-theme' ),
				'view_items' => __( 'View Journal', 'oac-theme' ),
				'search_items' => __( 'Search Journal', 'oac-theme' ),
				'all_items' => __( 'All Articles', 'oac-theme' ),
				'not_found' => __( 'No articles found.', 'oac-theme' ),
				'menu_name' => __( 'Journal', 'oac-theme' ),
			),
			'public' => true,
			'has_archive' => 'journal',
			'show_in_rest' => true,
			'show_in_nav_menus' => true,
			'menu_icon' => 'dashicons-welcome-write-blog',
			'menu_position' => 5,
			'rewrite' => array( 'slug' => 'journal', 'with_front' => false ),
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions', 'comments', 'custom-fields' ),
		)
	);
}
add_action( 'init', 'oac_journal_register' );

/**
 * Articles have no attachment sub-pages. Without those rules, journal/<x>/<y>/ is free for the
 * category and tag pages (journal/category/<slug>/, journal/tag/<slug>/), whatever the rule order.
 */
function oac_journal_rewrite_rules( $rules ) {
	foreach ( $rules as $match => $query ) {
		if ( false !== strpos( $query, 'attachment=' ) ) {
			unset( $rules[ $match ] );
		}
	}
	return $rules;
}
add_filter( 'journal_rewrite_rules', 'oac_journal_rewrite_rules' );

/** /journal/all/: every published article, newest first, nine a page (school news left out). */
function oac_journal_all_rules() {
	add_rewrite_rule( '^journal/all/?$', 'index.php?post_type=' . OAC_JOURNAL_TYPE . '&oac_journal_all=1', 'top' );
	add_rewrite_rule( '^journal/all/page/([0-9]+)/?$', 'index.php?post_type=' . OAC_JOURNAL_TYPE . '&oac_journal_all=1&paged=$matches[1]', 'top' );
}
add_action( 'init', 'oac_journal_all_rules' );

function oac_journal_query_vars( $vars ) {
	$vars[] = 'oac_journal_all';
	return $vars;
}
add_filter( 'query_vars', 'oac_journal_query_vars' );

/** New rewrite rules are written once per version of them. */
function oac_journal_flush_rules() {
	if ( 'journal-4' !== get_option( 'oac_journal_rewrite' ) ) {
		flush_rewrite_rules( false );
		update_option( 'oac_journal_rewrite', 'journal-4' );
	}
}
add_action( 'init', 'oac_journal_flush_rules', 99 );

/** Articles are written in the Journal only: the core Posts screens are hidden. */
function oac_journal_hide_posts() {
	remove_menu_page( 'edit.php' );
}
add_action( 'admin_menu', 'oac_journal_hide_posts' );

function oac_journal_hide_new_post( $admin_bar ) {
	$admin_bar->remove_node( 'new-post' );
}
add_action( 'admin_bar_menu', 'oac_journal_hide_new_post', 999 );

/**
 * Nine cards a page (three full rows). Page one of the Journal shows only the Latest Posts
 * (OAC_JOURNAL_LATEST, see landing.php), so later pages start after them.
 */
const OAC_JOURNAL_PER_PAGE = 9;

function oac_journal_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_tax( array( 'journal_category', 'journal_tag' ) ) ) {
		$query->set( 'posts_per_page', OAC_JOURNAL_PER_PAGE );
	} elseif ( $query->is_post_type_archive( OAC_JOURNAL_TYPE ) && $query->get( 'oac_journal_all' ) ) {
		$query->set( 'tax_query', oac_journal_no_news() );
		$query->set( 'posts_per_page', OAC_JOURNAL_PER_PAGE );
	} elseif ( $query->is_post_type_archive( OAC_JOURNAL_TYPE ) ) {
		$paged = max( 1, (int) $query->get( 'paged' ) );
		// School news (The Courtyard) has its own block on the landing page and its own rubric page.
		$query->set( 'tax_query', oac_journal_no_news() );
		$query->set( 'posts_per_page', 1 === $paged ? OAC_JOURNAL_LATEST : OAC_JOURNAL_PER_PAGE );
		if ( $paged > 1 ) {
			$query->set( 'offset', OAC_JOURNAL_LATEST + OAC_JOURNAL_PER_PAGE * ( $paged - 2 ) );
		}
	}
}
add_action( 'pre_get_posts', 'oac_journal_query' );

/** With the Latest Posts on page one, the page count is 1 + the rest in nines. */
function oac_journal_found_posts( $found, $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( OAC_JOURNAL_TYPE ) || $query->get( 'oac_journal_all' ) ) {
		return $found;
	}
	$pages = 1 + (int) ceil( max( 0, $found - OAC_JOURNAL_LATEST ) / OAC_JOURNAL_PER_PAGE );
	// WordPress divides found_posts by this page's posts_per_page to get the page count.
	return $pages * (int) $query->get( 'posts_per_page' );
}
add_filter( 'found_posts', 'oac_journal_found_posts', 10, 2 );

function oac_journal_is_page() {
	return is_post_type_archive( OAC_JOURNAL_TYPE ) || is_singular( OAC_JOURNAL_TYPE ) || is_tax( array( 'journal_category', 'journal_tag' ) );
}

function oac_journal_body_class( $classes ) {
	if ( oac_journal_is_page() ) {
		$classes[] = 'journal-body';
	}
	return $classes;
}
add_filter( 'body_class', 'oac_journal_body_class' );

/**
 * Old addresses of the blog and of News move to the Journal for good (301):
 * /blog/<slug>/, /news/<slug>/, /<slug>/ of a moved article, /blog/, /news/, /our-blog/,
 * /blog/category/<slug>/ and /blog/tag/<slug>/ (and the same without /blog).
 */
function oac_journal_redirect_legacy() {
	// The blog's own category and tag pages: empty now, so they go to the Journal's.
	if ( is_category() || is_tag() ) {
		$old = get_queried_object();
		$term = $old ? get_term_by( 'slug', $old->slug, is_category() ? 'journal_category' : 'journal_tag' ) : null;
		wp_safe_redirect( $term ? get_term_link( $term ) : get_post_type_archive_link( OAC_JOURNAL_TYPE ), 301 );
		exit;
	}
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	$home_path = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $home_path && 0 === strpos( $path, $home_path . '/' ) ) {
		$path = substr( $path, strlen( $home_path ) + 1 );
	}
	$path = preg_replace( '~/page/(\d+)$~', '', $path );
	$target = '';

	if ( in_array( $path, array( 'blog', 'news', 'our-blog', 'blogs' ), true ) ) {
		$target = get_post_type_archive_link( OAC_JOURNAL_TYPE );
	} elseif ( preg_match( '~^(?:blog/)?(category|tag)/(?:.+/)?([^/]+)$~', $path, $m ) ) {
		$term = get_term_by( 'slug', sanitize_title( $m[2] ), 'category' === $m[1] ? 'journal_category' : 'journal_tag' );
		$target = $term ? get_term_link( $term ) : get_post_type_archive_link( OAC_JOURNAL_TYPE );
	} elseif ( preg_match( '~^(?:(?:blog|news)/)?([^/]+)$~', $path, $m ) ) {
		$found = get_posts(
			array(
				'post_type' => OAC_JOURNAL_TYPE,
				'name' => sanitize_title( $m[1] ),
				'post_status' => 'publish',
				'posts_per_page' => 1,
				'fields' => 'ids',
			)
		);
		if ( $found ) {
			$target = get_permalink( $found[0] );
		} elseif ( 0 === strpos( $path, 'blog/' ) || 0 === strpos( $path, 'news/' ) ) {
			$target = get_post_type_archive_link( OAC_JOURNAL_TYPE );
		}
	} elseif ( 0 === strpos( $path, 'journal/' ) ) {
		// Retired posts and categories of the old Journal (see `wp oac-journal retire-old`).
		$target = get_post_type_archive_link( OAC_JOURNAL_TYPE );
	}

	if ( $target && ! is_wp_error( $target ) ) {
		wp_safe_redirect( $target, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'oac_journal_redirect_legacy', 5 );

/* ---------- helpers for the templates ---------- */

function oac_journal_read_minutes( $post = null ) {
	$words = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', $post ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/** The first category of an article (the one shown on its card), or null. */
function oac_journal_primary_category( $post = null ) {
	$terms = get_the_terms( $post, 'journal_category' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

function oac_journal_excerpt( $post = null, $words = 26 ) {
	$post = get_post( $post );
	$text = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $text ) ), $words );
}

/** A tax_query that leaves out school news (The Courtyard). */
function oac_journal_no_news() {
	return array( array( 'taxonomy' => 'journal_category', 'field' => 'slug', 'terms' => OAC_JOURNAL_NEWS, 'operator' => 'NOT IN' ) );
}

/**
 * Articles to read next: those chosen in the post's Read Next field (jr_next, slugs in order),
 * then the same rubric, then the newest; only published articles, never school news.
 */
function oac_journal_related( $post, $count = 3 ) {
	$post = get_post( $post );
	$ids = array();
	foreach ( preg_split( '/\R/', (string) get_post_meta( $post->ID, 'jr_next', true ) ) as $slug ) {
		$slug = sanitize_title( $slug );
		if ( $slug && count( $ids ) < $count ) {
			$ids = array_merge( $ids, get_posts( array(
				'post_type' => OAC_JOURNAL_TYPE,
				'name' => $slug,
				'posts_per_page' => 1,
				'fields' => 'ids',
				'post__not_in' => array_merge( array( $post->ID ), $ids ),
				'tax_query' => oac_journal_no_news(),
			) ) );
		}
	}
	$category = oac_journal_primary_category( $post );
	if ( count( $ids ) < $count && $category && OAC_JOURNAL_NEWS !== $category->slug ) {
		$ids = array_merge( $ids, get_posts(
			array(
				'post_type' => OAC_JOURNAL_TYPE,
				'posts_per_page' => $count - count( $ids ),
				'post__not_in' => array_merge( array( $post->ID ), $ids ),
				'fields' => 'ids',
				'tax_query' => array( array( 'taxonomy' => 'journal_category', 'terms' => $category->term_id ) ),
			)
		) );
	}
	if ( count( $ids ) < $count ) {
		$ids = array_merge(
			$ids,
			get_posts(
				array(
					'post_type' => OAC_JOURNAL_TYPE,
					'posts_per_page' => $count - count( $ids ),
					'post__not_in' => array_merge( array( $post->ID ), $ids ),
					'fields' => 'ids',
					'tax_query' => oac_journal_no_news(),
				)
			)
		);
	}
	return array_map( 'get_post', $ids );
}

/** A term name as text: WordPress stores “&” in term names as “&amp;”. */
function oac_journal_term_name( $term ) {
	return wp_specialchars_decode( $term->name, ENT_QUOTES );
}

/** On an article or a category/tag page, the Journal menu item is the current one, as on the Journal itself. */
function oac_journal_menu_current( $classes, $item ) {
	if ( ( is_singular( OAC_JOURNAL_TYPE ) || is_tax( array( 'journal_category', 'journal_tag' ) ) )
		&& 'post_type_archive' === $item->type && OAC_JOURNAL_TYPE === $item->object ) {
		$classes[] = 'current-menu-item';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'oac_journal_menu_current', 10, 2 );
