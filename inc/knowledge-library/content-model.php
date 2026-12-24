<?php
/**
 * Knowledge Library: post type, taxonomies, meta and URLs.
 * URLs: /knowledge-library/ (home), /knowledge-library/<section>/<article>/,
 * children under their parent: /knowledge-library/disciplines/the-27-nakshatras/jyeshtha/.
 */
defined( 'ABSPATH' ) || exit;

function oac_library_register_content() {
	register_post_type( OAC_LIBRARY_TYPE, array(
		'labels' => array(
			'name' => 'Knowledge Library',
			'singular_name' => 'Library Article',
			'menu_name' => 'Knowledge Library',
			'all_items' => 'All Articles',
			'add_new' => 'Add Article',
			'add_new_item' => 'Add New Article',
			'edit_item' => 'Edit Article',
			'new_item' => 'New Article',
			'view_item' => 'View Article',
			'view_items' => 'View Library',
			'search_items' => 'Search Articles',
			'not_found' => 'No articles found',
			'parent_item_colon' => 'Parent article:',
		),
		'description' => 'Articles of the Knowledge Library.',
		'public' => true,
		'show_in_rest' => true,
		'hierarchical' => true,
		'menu_icon' => 'dashicons-book-alt',
		'menu_position' => 21,
		'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes', 'custom-fields' ),
		'has_archive' => OAC_LIBRARY_BASE,
		// URLs are built below; core rules would ignore the section.
		'rewrite' => false,
		'query_var' => OAC_LIBRARY_TYPE,
		'template' => array(
			array( 'oac-library/myth' ),
			array( 'oac-library/section' ),
			array( 'core/paragraph' ),
			array( 'oac-library/sources' ),
			array( 'oac-library/invite' ),
		),
	) );

	$common = array(
		'public' => false,
		'publicly_queryable' => false,
		'show_ui' => true,
		'show_in_rest' => true,
		'show_admin_column' => true,
		'rewrite' => false,
		'query_var' => false,
	);
	register_taxonomy( 'library_topic', OAC_LIBRARY_TYPE, $common + array(
		'labels' => array( 'name' => 'Topics', 'singular_name' => 'Topic', 'add_new_item' => 'Add Topic', 'edit_item' => 'Edit Topic', 'search_items' => 'Search Topics' ),
		'hierarchical' => true,
		'sort' => true,
		'description' => 'The topics of the Library home. The first topic is the article’s main topic (breadcrumb and card label).',
	) );
	register_taxonomy( 'library_section', OAC_LIBRARY_TYPE, $common + array(
		'labels' => array( 'name' => 'URL Sections', 'singular_name' => 'URL Section', 'add_new_item' => 'Add Section', 'edit_item' => 'Edit Section' ),
		'hierarchical' => true,
		'description' => 'The part of the address after /knowledge-library/, e.g. disciplines.',
	) );
	register_taxonomy( 'library_course', OAC_LIBRARY_TYPE, $common + array(
		'labels' => array( 'name' => 'Courses', 'singular_name' => 'Course', 'add_new_item' => 'Add Course', 'edit_item' => 'Edit Course' ),
		'hierarchical' => true,
		'sort' => true,
		'description' => 'The course(s) in which the article is studied. Students of these courses can read it.',
	) );
	register_taxonomy( 'library_term', OAC_LIBRARY_TYPE, $common + array(
		'labels' => array( 'name' => 'Key Terms', 'singular_name' => 'Key Term', 'add_new_item' => 'Add Key Term', 'edit_item' => 'Edit Key Term', 'search_items' => 'Search Key Terms', 'separate_items_with_commas' => 'Key terms, in the order they appear' ),
		'hierarchical' => false,
		'sort' => true,
		'description' => 'Sanskrit key terms. The description is the definition shown on the article.',
	) );

	foreach ( oac_library_term_fields() as $taxonomy => $fields ) {
		foreach ( $fields as $key => $field ) {
			register_term_meta( $taxonomy, $key, array(
				'type' => 'lib_level' === $key || 'lib_order' === $key ? 'integer' : 'string',
				'single' => true,
				'show_in_rest' => true,
				'sanitize_callback' => 'lib_level' === $key || 'lib_order' === $key ? 'absint' : 'sanitize_text_field',
			) );
		}
	}

	foreach ( oac_library_meta_fields() as $key => $schema ) {
		$args = array(
			'single' => true,
			'type' => $schema['type'],
			'default' => $schema['default'] ?? null,
			'show_in_rest' => isset( $schema['rest'] ) ? array( 'schema' => $schema['rest'] ) : true,
			'auth_callback' => static function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		);
		if ( isset( $schema['sanitize'] ) ) {
			$args['sanitize_callback'] = $schema['sanitize'];
		}
		register_post_meta( OAC_LIBRARY_TYPE, $key, $args );
	}
}
add_action( 'init', 'oac_library_register_content', 9 );

/** Term meta edited on the term screens. */
function oac_library_term_fields() {
	return array(
		'library_topic' => array(
			'lib_deva' => 'Devanagari (e.g. खगोल)',
			'lib_gloss' => 'Gloss (e.g. Khagola, the celestial sphere)',
			'lib_order' => 'Order on the Library home',
			'lib_intro' => 'Intro on the topic page (also its meta description)',
		),
		'library_course' => array(
			'lib_level' => 'Level (1–4)',
		),
		'library_term' => array(
			'lib_deva' => 'Devanagari',
		),
		'library_section' => array(),
	);
}

/** Post meta of an article, all edited in the “Library article” sidebar panel. */
function oac_library_meta_fields() {
	$text = array( 'type' => 'string', 'default' => '', 'sanitize' => 'sanitize_text_field' );
	$long = array( 'type' => 'string', 'default' => '', 'sanitize' => 'oac_library_sanitize_inline' );
	$int = array( 'type' => 'integer', 'default' => 0, 'sanitize' => 'absint' );
	$ids = array(
		'type' => 'array',
		'default' => array(),
		'rest' => array( 'type' => 'array', 'items' => array( 'type' => 'integer' ) ),
		'sanitize' => static function ( $value ) {
			return array_values( array_filter( array_map( 'absint', (array) $value ) ) );
		},
	);
	return array(
		'lib_subtitle' => $text,
		'lib_card_title' => $text,
		'lib_title_deva' => $text,
		'lib_lead' => $long,
		'lib_access' => array( 'type' => 'string', 'default' => 'course', 'sanitize' => static function ( $v ) {
			return 'free' === $v ? 'free' : 'course';
		} ),
		'lib_featured' => array( 'type' => 'boolean', 'default' => false ),
		'lib_read_minutes' => $int,
		'lib_keywords' => $text,
		'lib_header' => array( 'type' => 'string', 'default' => 'sky', 'sanitize' => static function ( $v ) {
			return in_array( $v, array( 'sky', 'diagram', 'photo' ), true ) ? $v : 'sky';
		} ),
		'lib_header_svg' => array( 'type' => 'string', 'default' => '', 'sanitize' => 'oac_library_sanitize_svg' ),
		'lib_header_label' => $text,
		'lib_header_position' => $text,
		'lib_header_image' => $int,
		'lib_header_image_position' => $text,
		'lib_header_labels' => array(
			'type' => 'array',
			'default' => array(),
			'rest' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'object',
					'properties' => array(
						'deva' => array( 'type' => 'string' ),
						'text' => array( 'type' => 'string' ),
						'left' => array( 'type' => 'string' ),
						'top' => array( 'type' => 'string' ),
					),
				),
			),
		),
		'lib_header_credit' => $long,
		'lib_plaque_deva' => $text,
		'lib_plaque_text' => $text,
		'lib_niche' => $int,
		'lib_niche_shape' => array( 'type' => 'string', 'default' => 'arch', 'sanitize' => static function ( $v ) {
			return 'square' === $v ? 'square' : 'arch';
		} ),
		'lib_lessons' => $text,
		'lib_course_intro' => $long,
		'lib_terms_intro' => $long,
		'lib_related' => $ids,
		'lib_related_intro' => $long,
		'lib_also' => $ids,
		'lib_story_source' => $text,
		'lib_story_text' => $long,
		'lib_seo_title' => $text,
		'lib_seo_description' => $text,
	);
}

/** Inline text with simple emphasis and links. */
function oac_library_sanitize_inline( $value ) {
	return wp_kses( (string) $value, array(
		'i' => array(), 'em' => array(), 'b' => array(), 'strong' => array(), 'br' => array(),
		'a' => array( 'href' => true, 'rel' => true, 'target' => true ),
		'span' => array( 'class' => true, 'lang' => true ),
	) );
}

/** SVG drawings (header window, diagrams): only drawing elements, no scripts or event handlers. */
function oac_library_svg_allowed() {
	$common = array_fill_keys( array(
		'class', 'id', 'style', 'fill', 'fill-opacity', 'fill-rule', 'stroke', 'stroke-width', 'stroke-opacity', 'stroke-linecap',
		'stroke-linejoin', 'stroke-dasharray', 'stroke-dashoffset', 'opacity', 'transform', 'filter', 'mask', 'clip-path',
		'font-size', 'font-family', 'font-style', 'font-weight', 'letter-spacing', 'text-anchor', 'dominant-baseline', 'paint-order',
		'x', 'y', 'x1', 'y1', 'x2', 'y2', 'dx', 'dy', 'cx', 'cy', 'r', 'rx', 'ry', 'd', 'points', 'width', 'height',
		'href', 'xlink:href', 'marker-start', 'marker-mid', 'marker-end', 'lang', 'aria-hidden', 'role', 'aria-label',
	), true );
	$tags = array(
		'svg' => array( 'viewbox' => true, 'viewBox' => true, 'preserveaspectratio' => true, 'preserveAspectRatio' => true, 'xmlns' => true, 'xmlns:xlink' => true, 'focusable' => true ),
		'g' => array(), 'defs' => array(), 'title' => array(), 'desc' => array(), 'path' => array(), 'circle' => array(), 'ellipse' => array(),
		'line' => array(), 'polyline' => array(), 'polygon' => array(), 'rect' => array(), 'use' => array(),
		'text' => array( 'textLength' => true, 'lengthAdjust' => true ),
		'tspan' => array(), 'textpath' => array( 'startoffset' => true, 'startOffset' => true, 'method' => true, 'spacing' => true, 'side' => true ),
		'textPath' => array( 'startoffset' => true, 'startOffset' => true ),
		'marker' => array( 'refx' => true, 'refX' => true, 'refy' => true, 'refY' => true, 'markerwidth' => true, 'markerWidth' => true, 'markerheight' => true, 'markerHeight' => true, 'orient' => true, 'markerunits' => true, 'markerUnits' => true, 'viewbox' => true, 'viewBox' => true ),
		'lineargradient' => array( 'gradientunits' => true, 'gradientUnits' => true, 'gradienttransform' => true, 'gradientTransform' => true, 'spreadmethod' => true ),
		'linearGradient' => array( 'gradientunits' => true, 'gradientUnits' => true, 'gradienttransform' => true, 'gradientTransform' => true ),
		'radialgradient' => array( 'gradientunits' => true, 'gradientUnits' => true, 'fx' => true, 'fy' => true, 'gradienttransform' => true, 'gradientTransform' => true ),
		'radialGradient' => array( 'gradientunits' => true, 'gradientUnits' => true, 'fx' => true, 'fy' => true, 'gradienttransform' => true, 'gradientTransform' => true ),
		'stop' => array( 'offset' => true, 'stop-color' => true, 'stop-opacity' => true ),
		'filter' => array( 'filterunits' => true, 'filterUnits' => true ),
		'fegaussianblur' => array( 'stddeviation' => true, 'stdDeviation' => true, 'in' => true, 'result' => true ),
		'feGaussianBlur' => array( 'stddeviation' => true, 'stdDeviation' => true, 'in' => true, 'result' => true ),
		'femerge' => array(), 'feMerge' => array(), 'femergenode' => array( 'in' => true ), 'feMergeNode' => array( 'in' => true ),
		'clippath' => array(), 'clipPath' => array(), 'mask' => array( 'maskunits' => true, 'maskUnits' => true ),
		'pattern' => array( 'patternunits' => true, 'patternUnits' => true ), 'symbol' => array( 'viewbox' => true, 'viewBox' => true ),
	);
	foreach ( $tags as $tag => $attrs ) {
		$tags[ $tag ] = $attrs + $common;
	}
	return $tags;
}

/** Blend modes are used by some diagrams (Vargas); harmless, but not on the core list of safe CSS. */
function oac_library_safe_css( $properties ) {
	$properties[] = 'mix-blend-mode';
	$properties[] = 'paint-order';
	return $properties;
}
add_filter( 'safe_style_css', 'oac_library_safe_css' );

function oac_library_sanitize_svg( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	// kses lower-cases attribute names; SVG needs viewBox and friends in camelCase.
	$clean = wp_kses( $value, oac_library_svg_allowed() );
	$camel = array( 'viewbox', 'preserveaspectratio', 'stddeviation', 'refx', 'refy', 'markerwidth', 'markerheight', 'markerunits', 'startoffset', 'gradientunits', 'gradienttransform', 'textlength', 'lengthadjust', 'filterunits', 'patternunits', 'maskunits', 'lineargradient', 'radialgradient', 'textpath', 'fegaussianblur', 'clippath', 'femerge', 'femergenode', 'spreadmethod' );
	$fixed = array( 'viewBox', 'preserveAspectRatio', 'stdDeviation', 'refX', 'refY', 'markerWidth', 'markerHeight', 'markerUnits', 'startOffset', 'gradientUnits', 'gradientTransform', 'textLength', 'lengthAdjust', 'filterUnits', 'patternUnits', 'maskUnits', 'linearGradient', 'radialGradient', 'textPath', 'feGaussianBlur', 'clipPath', 'feMerge', 'feMergeNode', 'spreadMethod' );
	foreach ( $camel as $i => $lower ) {
		$clean = preg_replace( '/(<\/?|\s)' . $lower . '(?=[\s=>\/])/', '$1' . $fixed[ $i ], $clean );
	}
	return $clean;
}

/* ---------- URLs ---------- */

/** Slugs of the topics that have a rubric page (/knowledge-library/<topic>/). */
function oac_library_rubric_slugs() {
	return array_keys( oac_library_topic_extras() );
}

function oac_library_rewrite_rules() {
	$base = OAC_LIBRARY_BASE;
	add_rewrite_rule( '^' . $base . '/?$', 'index.php?post_type=' . OAC_LIBRARY_TYPE, 'top' );
	// Rubric pages come before the article rules: /knowledge-library/foundations/ is the Foundations topic,
	// the Foundations article stays at /knowledge-library/disciplines/foundations/.
	$rubrics = implode( '|', array_map( 'preg_quote', oac_library_rubric_slugs() ) );
	add_rewrite_rule( '^' . $base . '/(' . $rubrics . ')/?$', 'index.php?oac_library_rubric=$matches[1]', 'top' );
	add_rewrite_rule( '^' . $base . '/[^/]+/(.+?)/?$', 'index.php?' . OAC_LIBRARY_TYPE . '=$matches[1]', 'top' );
	add_rewrite_rule( '^' . $base . '/([^/]+)/?$', 'index.php?' . OAC_LIBRARY_TYPE . '=$matches[1]', 'top' );
}
add_action( 'init', 'oac_library_rewrite_rules', 10 );

function oac_library_maybe_flush_rules() {
	$version = 'library-2';
	if ( get_option( 'oac_library_rewrite' ) !== $version ) {
		flush_rewrite_rules( false );
		update_option( 'oac_library_rewrite', $version );
	}
}
add_action( 'init', 'oac_library_maybe_flush_rules', 99 );

/** The article's URL section slug ('' when none). */
function oac_library_section( $post ) {
	$terms = get_the_terms( $post, 'library_section' );
	return $terms && ! is_wp_error( $terms ) ? $terms[0]->slug : '';
}

function oac_library_permalink( $link, $post ) {
	if ( OAC_LIBRARY_TYPE !== $post->post_type || ! get_option( 'permalink_structure' ) || '' === $post->post_name ) {
		return $link;
	}
	if ( in_array( $post->post_status, array( 'draft', 'pending', 'auto-draft', 'future' ), true ) && ! $post->post_name ) {
		return $link;
	}
	$path = get_page_uri( $post );
	$section = oac_library_section( $post );
	return home_url( user_trailingslashit( OAC_LIBRARY_BASE . '/' . ( $section ? $section . '/' : '' ) . $path ) );
}
add_filter( 'post_type_link', 'oac_library_permalink', 10, 2 );

function oac_library_archive_link( $link, $post_type ) {
	return OAC_LIBRARY_TYPE === $post_type ? home_url( user_trailingslashit( OAC_LIBRARY_BASE ) ) : $link;
}
add_filter( 'post_type_archive_link', 'oac_library_archive_link', 10, 2 );

function oac_library_home_url( $hash = '' ) {
	return home_url( user_trailingslashit( OAC_LIBRARY_BASE ) ) . ( $hash ? '#' . $hash : '' );
}

function oac_library_query_vars( $vars ) {
	$vars[] = 'oac_library_rubric';
	return $vars;
}
add_filter( 'query_vars', 'oac_library_query_vars' );

/** The address of a topic's rubric page; the Library home filter when the topic has none. */
function oac_library_topic_url( $topic ) {
	$slug = is_object( $topic ) ? $topic->slug : (string) $topic;
	if ( in_array( $slug, oac_library_rubric_slugs(), true ) ) {
		return home_url( user_trailingslashit( OAC_LIBRARY_BASE . '/' . $slug ) );
	}
	return oac_library_home_url( $slug );
}

/** The topic term of the rubric page being viewed, or null. */
function oac_library_current_rubric() {
	$slug = get_query_var( 'oac_library_rubric' );
	if ( ! $slug || ! in_array( $slug, oac_library_rubric_slugs(), true ) ) {
		return null;
	}
	$term = get_term_by( 'slug', $slug, 'library_topic' );
	return $term && ! is_wp_error( $term ) ? $term : null;
}

function oac_library_is_rubric() {
	return (bool) oac_library_current_rubric();
}

/** Intro line of a topic: the term field, or the text from the design. */
function oac_library_topic_intro( $topic ) {
	$intro = trim( (string) get_term_meta( $topic->term_id, 'lib_intro', true ) );
	if ( '' === $intro ) {
		$intro = oac_library_topic_extras()[ $topic->slug ][0] ?? $topic->description;
	}
	return $intro;
}

/** Figure of a topic card (theme artwork). */
function oac_library_topic_image( $topic ) {
	$file = oac_library_topic_extras()[ $topic->slug ][1] ?? '';
	return $file ? get_theme_file_uri( '/assets/images/' . $file ) : '';
}

/** Published articles of a topic (main or secondary), newest first. */
function oac_library_topic_articles( $topic ) {
	return get_posts( array(
		'post_type' => OAC_LIBRARY_TYPE,
		'post_status' => 'publish',
		'has_password' => false,
		'numberposts' => -1,
		'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ),
		'tax_query' => array( array( 'taxonomy' => 'library_topic', 'field' => 'term_id', 'terms' => $topic->term_id ) ),
	) );
}

/** A rubric request renders the rubric template (a 404 if the topic is gone). */
function oac_library_rubric_template( $template ) {
	if ( ! get_query_var( 'oac_library_rubric' ) ) {
		return $template;
	}
	if ( ! oac_library_is_rubric() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		return get_404_template();
	}
	return get_theme_file_path( 'library-rubric.php' );
}
add_filter( 'template_include', 'oac_library_rubric_template' );

/** A rubric page is a real page: the main query loads nothing, and WordPress does not call it a 404. */
function oac_library_rubric_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->get( 'oac_library_rubric' ) ) {
		$query->set( 'posts_per_page', 1 );
		$query->set( 'no_found_rows', true );
		$query->set( 'post_type', OAC_LIBRARY_TYPE );
		$query->is_home = false;
	}
}
add_action( 'pre_get_posts', 'oac_library_rubric_query' );

function oac_library_rubric_not_404( $preempt, $query ) {
	return $query->get( 'oac_library_rubric' ) && oac_library_is_rubric() ? true : $preempt;
}
add_filter( 'pre_handle_404', 'oac_library_rubric_not_404', 10, 2 );

/** One address per article: a wrong or missing section redirects to the real one. */
function oac_library_canonical_redirect() {
	if ( ! is_singular( OAC_LIBRARY_TYPE ) || is_preview() ) {
		return;
	}
	$want = wp_parse_url( get_permalink(), PHP_URL_PATH );
	$have = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	if ( $want && $have && untrailingslashit( $want ) !== untrailingslashit( $have ) ) {
		wp_safe_redirect( get_permalink(), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'oac_library_canonical_redirect' );

/** Library home shows every published article; no paging. */
function oac_library_archive_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( OAC_LIBRARY_TYPE ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', array( 'date' => 'DESC', 'ID' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'oac_library_archive_query' );

/* ---------- term meta fields on the term screens ---------- */

function oac_library_term_form_add( $taxonomy ) {
	foreach ( oac_library_term_fields()[ $taxonomy ] ?? array() as $key => $label ) {
		printf( '<div class="form-field"><label for="%1$s">%2$s</label><input type="text" name="%1$s" id="%1$s" value=""></div>', esc_attr( $key ), esc_html( $label ) );
	}
	wp_nonce_field( 'oac_library_term', 'oac_library_term_nonce' );
}

function oac_library_term_form_edit( $term, $taxonomy ) {
	foreach ( oac_library_term_fields()[ $taxonomy ] ?? array() as $key => $label ) {
		printf( '<tr class="form-field"><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="text" name="%1$s" id="%1$s" value="%3$s"></td></tr>', esc_attr( $key ), esc_html( $label ), esc_attr( get_term_meta( $term->term_id, $key, true ) ) );
	}
	wp_nonce_field( 'oac_library_term', 'oac_library_term_nonce' );
}

function oac_library_term_save( $term_id, $tt_id, $taxonomy ) {
	if ( ! isset( $_POST['oac_library_term_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['oac_library_term_nonce'] ), 'oac_library_term' ) || ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	foreach ( array_keys( oac_library_term_fields()[ $taxonomy ] ?? array() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_term_meta( $term_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}

foreach ( array_keys( oac_library_term_fields() ) as $oac_library_tax ) {
	add_action( $oac_library_tax . '_add_form_fields', 'oac_library_term_form_add' );
	add_action( $oac_library_tax . '_edit_form_fields', 'oac_library_term_form_edit', 10, 2 );
}
unset( $oac_library_tax );
add_action( 'created_term', 'oac_library_term_save', 10, 3 );
add_action( 'edited_term', 'oac_library_term_save', 10, 3 );
