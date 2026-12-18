<?php
/**
 * Knowledge Library migration, step 2: `wp oac-library import <folder>`.
 * The folder comes from tools/knowledge-library/convert.cjs (articles/*.json + media/*).
 * Safe to run again: pictures and articles are found by their source and updated, not duplicated.
 */
defined( 'ABSPATH' ) || exit;

class OAC_Library_CLI {

	/** @var array<string, array{0:int,1:string}> file => [attachment id, url] */
	private $media = array();

	/**
	 * Imports the converted articles, publishes them and links Read Next / Also in the Library.
	 * Articles that are referenced but not in the folder are created as drafts (shown without a link).
	 *
	 * ## OPTIONS
	 *
	 * <folder>
	 * : Output folder of convert.cjs.
	 *
	 * [--status=<status>]
	 * : Status of the imported articles.
	 * ---
	 * default: publish
	 * options:
	 *   - publish
	 *   - draft
	 * ---
	 *
	 * @when after_wp_load
	 */
	public function import( $args, $assoc ) {
		$dir = rtrim( $args[0], '/\\' );
		if ( ! is_dir( $dir . '/articles' ) || ! is_dir( $dir . '/media' ) ) {
			WP_CLI::error( 'Not a converter folder: ' . $dir );
		}
		$status = $assoc['status'] ?? 'publish';
		// The text carries SVG drawings and data attributes; the importer runs as the site, not as a user.
		kses_remove_filters();
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		delete_option( 'oac_library_seeded' );
		oac_library_seed_terms();

		foreach ( glob( $dir . '/media/*' ) as $file ) {
			$this->media[ basename( $file ) ] = $this->attachment( $file );
		}
		WP_CLI::log( count( $this->media ) . ' pictures and videos ready.' );

		$articles = array();
		foreach ( glob( $dir . '/articles/*.json' ) as $file ) {
			$data = json_decode( file_get_contents( $file ), true );
			if ( ! $data ) {
				WP_CLI::warning( 'Unreadable: ' . $file );
				continue;
			}
			$articles[ $data['url'] ] = $data;
		}
		// Parents first, so children find them.
		uasort( $articles, static function ( $a, $b ) {
			return strlen( $a['parent'] ) <=> strlen( $b['parent'] );
		} );

		$ids = array();
		foreach ( $articles as $url => $data ) {
			$ids[ $url ] = $this->article( $data, $status );
			WP_CLI::log( sprintf( '%s  %s  (#%d)', $status, $url, $ids[ $url ] ) );
		}
		foreach ( $articles as $url => $data ) {
			$related = array_map( function ( $item ) use ( $ids ) {
				return $ids[ $item['url'] ] ?? $this->stub( $item );
			}, $data['related'] );
			$also = array_map( function ( $item ) use ( $ids ) {
				return $ids[ $item['url'] ] ?? $this->stub( $item );
			}, $data['also'] );
			update_post_meta( $ids[ $url ], 'lib_related', array_values( array_filter( $related ) ) );
			update_post_meta( $ids[ $url ], 'lib_also', array_values( array_filter( $also ) ) );
		}
		flush_rewrite_rules( false );
		WP_CLI::success( count( $ids ) . ' articles imported.' );
	}

	/** Uploads a file once (found again by its name). Returns [id, url]. */
	private function attachment( $path ) {
		$name = basename( $path );
		$found = get_posts( array(
			'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 1, 'fields' => 'ids',
			'meta_key' => '_oac_library_file', 'meta_value' => $name,
		) );
		if ( $found ) {
			return array( (int) $found[0], wp_get_attachment_url( $found[0] ) );
		}
		$is_svg = 'svg' === strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
		if ( $is_svg ) {
			// Only for this upload, and only a drawing without scripts (the design's diagrams).
			if ( preg_match( '/<script|\son\w+\s*=|javascript:|<foreignObject/i', file_get_contents( $path ) ) ) {
				WP_CLI::error( $name . ': the SVG contains scripts; not uploaded.' );
			}
			$allow = static function ( $mimes ) {
				$mimes['svg'] = 'image/svg+xml';
				return $mimes;
			};
			$check = static function ( $data, $file, $filename ) {
				return 'svg' === strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) ) ? array( 'ext' => 'svg', 'type' => 'image/svg+xml', 'proper_filename' => false ) : $data;
			};
			add_filter( 'upload_mimes', $allow );
			add_filter( 'wp_check_filetype_and_ext', $check, 10, 3 );
		}
		$tmp = wp_tempnam( $name );
		copy( $path, $tmp );
		$id = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), 0, preg_replace( '/[-_]+/', ' ', pathinfo( $name, PATHINFO_FILENAME ) ) );
		if ( $is_svg ) {
			remove_filter( 'upload_mimes', $allow );
			remove_filter( 'wp_check_filetype_and_ext', $check, 10 );
		}
		if ( is_wp_error( $id ) ) {
			@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			WP_CLI::error( $name . ': ' . $id->get_error_message() );
		}
		update_post_meta( $id, '_oac_library_file', $name );
		return array( (int) $id, wp_get_attachment_url( $id ) );
	}

	/** Replaces the converter's @@ID:file@@ and @@URL:file@@ placeholders. */
	private function fill( $value ) {
		if ( is_array( $value ) ) {
			return array_map( array( $this, 'fill' ), $value );
		}
		if ( ! is_string( $value ) ) {
			return $value;
		}
		if ( preg_match( '/^@@ID:(.+)@@$/', $value, $m ) ) {
			return $this->media[ $m[1] ][0] ?? 0;
		}
		$value = preg_replace_callback( '/"@@ID:(.+?)@@"/', function ( $m ) {
			return (string) ( $this->media[ $m[1] ][0] ?? 0 );
		}, $value );
		return preg_replace_callback( '/@@URL:(.+?)@@/', function ( $m ) {
			return $this->media[ $m[1] ][1] ?? '';
		}, $value );
	}

	/** The article with this address, if it exists in any status. */
	private function find( $url ) {
		$segments = array_values( array_filter( explode( '/', trim( wp_parse_url( $url, PHP_URL_PATH ), '/' ) ) ) );
		if ( count( $segments ) < 2 ) {
			return null;
		}
		$found = get_posts( array(
			'post_type' => OAC_LIBRARY_TYPE, 'post_status' => 'any', 'posts_per_page' => 1,
			'meta_key' => '_oac_library_url', 'meta_value' => '/' . implode( '/', $segments ) . '/',
		) );
		return $found ? $found[0] : null;
	}

	private function article( $data, $status ) {
		$existing = $this->find( $data['url'] );
		$parent = 0;
		if ( $data['parent'] ) {
			$parent_post = get_page_by_path( $data['parent'], OBJECT, OAC_LIBRARY_TYPE );
			$parent = $parent_post ? $parent_post->ID : 0;
		}
		$date = gmdate( 'Y-m-d H:i:s', strtotime( '2026-12-01 09:00:00 +' . (int) $data['order'] . ' days' ) );
		$post = array(
			'ID' => $existing ? $existing->ID : 0,
			'post_type' => OAC_LIBRARY_TYPE,
			'post_status' => $status,
			'post_title' => $data['title'],
			'post_name' => $data['slug'],
			'post_parent' => $parent,
			'post_excerpt' => $data['excerpt'],
			'post_content' => $this->fill( $data['content'] ),
			'post_date' => $date,
			'post_date_gmt' => get_gmt_from_date( $date ),
			'menu_order' => (int) $data['order'],
			'comment_status' => 'closed',
			'ping_status' => 'closed',
		);
		$id = wp_insert_post( wp_slash( $post ), true );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $data['url'] . ': ' . $id->get_error_message() );
		}
		update_post_meta( $id, '_oac_library_url', $data['url'] );
		delete_post_meta( $id, '_oac_library_stub' );

		if ( $data['section'] ) {
			wp_set_object_terms( $id, $data['section'], 'library_section' );
		}
		wp_set_object_terms( $id, $data['topics'], 'library_topic' );
		wp_set_object_terms( $id, $data['courses'], 'library_course' );
		$term_ids = array();
		foreach ( $data['terms'] as $term ) {
			$term_ids[] = $this->key_term( $term );
		}
		wp_set_object_terms( $id, array_filter( $term_ids ), 'library_term' );

		foreach ( $this->fill( $data['meta'] ) as $key => $value ) {
			update_post_meta( $id, $key, wp_slash( $value ) );
		}
		if ( ! empty( $data['thumbnail'] ) && isset( $this->media[ $data['thumbnail'] ] ) ) {
			set_post_thumbnail( $id, $this->media[ $data['thumbnail'] ][0] );
		}
		return $id;
	}

	/** A key term, created once; its definition and Devanagari kept up to date. */
	private function key_term( $term ) {
		$slug = $term['slug'] ?: sanitize_title( $term['name'] );
		$found = get_term_by( 'slug', $slug, 'library_term' );
		if ( $found ) {
			wp_update_term( $found->term_id, 'library_term', wp_slash( array( 'name' => $term['name'], 'description' => $term['definition'] ) ) );
			$id = $found->term_id;
		} else {
			$made = wp_insert_term( $term['name'], 'library_term', wp_slash( array( 'slug' => $slug, 'description' => $term['definition'] ) ) );
			if ( is_wp_error( $made ) ) {
				WP_CLI::warning( $term['name'] . ': ' . $made->get_error_message() );
				return 0;
			}
			$id = $made['term_id'];
		}
		update_term_meta( $id, 'lib_deva', $term['deva'] );
		return (int) $id;
	}

	/** A referenced article that is not written yet: a draft with its card data, shown without a link. */
	private function stub( $item ) {
		$existing = $this->find( $item['url'] );
		if ( $existing ) {
			$id = $existing->ID;
		} else {
			$segments = array_values( array_filter( explode( '/', trim( $item['url'], '/' ) ) ) );
			$id = wp_insert_post( wp_slash( array(
				'post_type' => OAC_LIBRARY_TYPE,
				'post_status' => 'draft',
				'post_title' => $item['title'],
				'post_name' => end( $segments ),
				'post_excerpt' => $item['text'] ?? '',
			) ), true );
			if ( is_wp_error( $id ) ) {
				WP_CLI::warning( $item['url'] . ': ' . $id->get_error_message() );
				return 0;
			}
			update_post_meta( $id, '_oac_library_url', '/' . implode( '/', $segments ) . '/' );
			update_post_meta( $id, '_oac_library_stub', 1 );
			if ( count( $segments ) > 2 ) {
				wp_set_object_terms( $id, $segments[1], 'library_section' );
			}
			WP_CLI::log( 'draft    ' . $item['url'] . '  (#' . $id . ', not written yet)' );
		}
		if ( ! get_post_meta( $id, '_oac_library_stub', true ) ) {
			return $id;
		}
		// Fill what the referencing articles know about it.
		if ( ! empty( $item['topic'] ) && ! wp_get_object_terms( $id, 'library_topic', array( 'fields' => 'ids' ) ) ) {
			wp_set_object_terms( $id, $item['topic'], 'library_topic' );
		}
		if ( ! empty( $item['deva'] ) ) {
			update_post_meta( $id, 'lib_title_deva', $item['deva'] );
		}
		if ( ! empty( $item['niche'] ) && isset( $this->media[ $item['niche'] ] ) ) {
			update_post_meta( $id, 'lib_niche', $this->media[ $item['niche'] ][0] );
		}
		if ( ! empty( $item['shape'] ) ) {
			update_post_meta( $id, 'lib_niche_shape', $item['shape'] );
		}
		if ( ! empty( $item['text'] ) && ! get_post_field( 'post_excerpt', $id ) ) {
			wp_update_post( wp_slash( array( 'ID' => $id, 'post_excerpt' => $item['text'] ) ) );
		}
		return $id;
	}
}

WP_CLI::add_command( 'oac-library', 'OAC_Library_CLI' );
