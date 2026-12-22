<?php
/**
 * wp oac-journal migrate [--dry-run]
 *
 * Moves every blog post (post) and every News article (news) into the Journal, in place: the
 * same post IDs, so content, dates, featured images, authors, comments and custom fields stay.
 * Categories and tags are copied to the Journal's own taxonomies (same names, slugs, descriptions
 * and parents); a News article's category (custom field _oac_news_category) becomes a Journal
 * category. Menu items for the blog page and News become one “Journal” item, and the old blog page
 * is set to draft. Safe to run again: what has moved is not touched twice.
 */

defined( 'ABSPATH' ) || exit;

class OAC_Journal_CLI {

	private $dry = false;

	/**
	 * Move blog posts and News into the Journal.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : List what would move without changing anything.
	 */
	public function migrate( $args, $assoc ) {
		$this->dry = ! empty( $assoc['dry-run'] );
		global $wpdb;

		// The news post type is gone from the theme; its rows are still in the database.
		$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ( 'post', 'news' ) AND post_status NOT IN ( 'auto-draft', 'inherit', 'trash' ) ORDER BY post_date ASC" );
		if ( ! $ids ) {
			WP_CLI::log( 'No blog posts or News articles left to move.' );
		}
		$moved = 0;
		foreach ( $ids as $id ) {
			$moved += $this->move( (int) $id ) ? 1 : 0;
		}
		$this->menus();
		$this->blog_page();
		if ( ! $this->dry ) {
			flush_rewrite_rules( false );
		}
		WP_CLI::success( ( $this->dry ? 'Dry run: would move ' : 'Moved ' ) . $moved . ' articles into the Journal.' );
	}

	private function move( $id ) {
		global $wpdb;
		$post = get_post( $id );
		$from = $post->post_type;
		$old_url = 'news' === $from ? home_url( '/news/' . $post->post_name . '/' ) : get_permalink( $post );

		// Slugs must stay unique inside the Journal.
		$slug = $post->post_name;
		if ( $slug && get_posts( array( 'post_type' => OAC_JOURNAL_TYPE, 'name' => $slug, 'post_status' => 'any', 'fields' => 'ids', 'posts_per_page' => 1 ) ) ) {
			$slug = wp_unique_post_slug( $slug, $id, $post->post_status, OAC_JOURNAL_TYPE, 0 );
		}

		// Terms to carry over.
		$categories = array();
		$tags = array();
		if ( 'post' === $from ) {
			foreach ( wp_get_object_terms( $id, 'category' ) as $term ) {
				if ( 'uncategorized' !== $term->slug ) {
					$categories[] = $term;
				}
			}
			$tags = wp_get_object_terms( $id, 'post_tag' );
		} else {
			$name = trim( (string) get_post_meta( $id, '_oac_news_category', true ) );
			if ( '' !== $name ) {
				$categories[] = (object) array( 'name' => $name, 'slug' => sanitize_title( $name ), 'description' => '', 'parent' => 0, 'taxonomy' => '' );
			}
		}

		WP_CLI::log( sprintf(
			'%s  %-5s #%d  %s  →  journal/%s  [%s | %d tags]',
			$this->dry ? 'would move' : 'move',
			$from,
			$id,
			wp_parse_url( $old_url, PHP_URL_PATH ),
			$slug,
			implode( ', ', wp_list_pluck( $categories, 'name' ) ) ?: 'no category',
			count( $tags )
		) );
		if ( $this->dry ) {
			return true;
		}

		$wpdb->update( $wpdb->posts, array( 'post_type' => OAC_JOURNAL_TYPE, 'post_name' => $slug ), array( 'ID' => $id ) );
		clean_post_cache( $id );
		update_post_meta( $id, '_oac_journal_from', $from );
		update_post_meta( $id, '_oac_journal_old_url', $old_url );

		$category_ids = array();
		foreach ( $categories as $term ) {
			$category_ids[] = $this->copy_term( $term, 'journal_category' );
		}
		$tag_ids = array();
		foreach ( $tags as $term ) {
			$tag_ids[] = $this->copy_term( $term, 'journal_tag' );
		}
		wp_set_object_terms( $id, array_values( array_filter( $category_ids ) ), 'journal_category' );
		wp_set_object_terms( $id, array_values( array_filter( $tag_ids ) ), 'journal_tag' );
		if ( 'post' === $from ) {
			wp_delete_object_term_relationships( $id, array( 'category', 'post_tag' ) );
		} else {
			delete_post_meta( $id, '_oac_news_category' );
		}
		return true;
	}

	/** The Journal term matching a blog term (same slug), made if missing; parents come along. */
	private function copy_term( $term, $taxonomy ) {
		$found = get_term_by( 'slug', $term->slug, $taxonomy );
		if ( $found ) {
			return (int) $found->term_id;
		}
		$parent = 0;
		if ( ! empty( $term->parent ) && $term->taxonomy ) {
			$parent_term = get_term( $term->parent, $term->taxonomy );
			if ( $parent_term && ! is_wp_error( $parent_term ) ) {
				$parent = $this->copy_term( $parent_term, $taxonomy );
			}
		}
		$made = wp_insert_term( $term->name, $taxonomy, array( 'slug' => $term->slug, 'description' => $term->description, 'parent' => $parent ) );
		if ( is_wp_error( $made ) ) {
			WP_CLI::warning( $term->name . ': ' . $made->get_error_message() );
			return 0;
		}
		return (int) $made['term_id'];
	}

	/** In every menu: the blog page item becomes “Journal”, News items go (or become Journal if there is no blog item). */
	private function menus() {
		$journal = get_post_type_archive_link( OAC_JOURNAL_TYPE );
		$blog_page = (int) get_option( 'page_for_posts' );
		foreach ( wp_get_nav_menus() as $menu ) {
			$items = wp_get_nav_menu_items( $menu->term_id, array( 'post_status' => 'any' ) ) ?: array();
			$journal_item = 0;
			$news_items = array();
			foreach ( $items as $item ) {
				$path = trim( (string) wp_parse_url( $item->url, PHP_URL_PATH ), '/' );
				$is_blog = ( 'post_type' === $item->type && $blog_page && (int) $item->object_id === $blog_page ) || in_array( $path, array( 'our-blog', 'blog' ), true ) || ( 'post_type_archive' === $item->type && 'journal' === $item->object );
				$is_news = 'news' === $path || ( 'post_type_archive' === $item->type && 'news' === $item->object );
				if ( $is_blog && ! $journal_item ) {
					$journal_item = $item;
				} elseif ( $is_news || $is_blog ) {
					$news_items[] = $item;
				}
			}
			if ( ! $journal_item && $news_items ) {
				$journal_item = array_shift( $news_items );
			}
			if ( $journal_item ) {
				WP_CLI::log( sprintf( '%s menu “%s”: “%s” → Journal', $this->dry ? 'would set' : 'set', $menu->name, $journal_item->title ) );
				if ( ! $this->dry ) {
					wp_update_nav_menu_item(
						$menu->term_id,
						$journal_item->ID,
						array(
							'menu-item-title' => 'Journal',
							'menu-item-type' => 'post_type_archive',
							'menu-item-object' => OAC_JOURNAL_TYPE,
							'menu-item-url' => $journal,
							'menu-item-status' => 'publish',
							'menu-item-position' => $journal_item->menu_order,
							'menu-item-parent-id' => $journal_item->menu_item_parent,
							'menu-item-classes' => implode( ' ', array_filter( (array) $journal_item->classes ) ),
						)
					);
				}
			}
			foreach ( $news_items as $item ) {
				WP_CLI::log( sprintf( '%s menu “%s”: remove “%s”', $this->dry ? 'would edit' : 'edit', $menu->name, $item->title ) );
				if ( ! $this->dry ) {
					wp_delete_post( $item->ID, true );
				}
			}
		}
	}

	/**
	 * Create the six rubrics of the Jyotirmaya design (journal_category), or bring their names
	 * and descriptions in line with oac_journal_rubrics(). Safe to run again.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : List what would change without changing anything.
	 */
	public function rubrics( $args, $assoc ) {
		$dry = ! empty( $assoc['dry-run'] );
		$renamed = array_flip( oac_journal_renamed_rubrics() );
		foreach ( oac_journal_rubrics() as $slug => $rubric ) {
			$term = get_term_by( 'slug', $slug, 'journal_category' );
			if ( ! $term && isset( $renamed[ $slug ] ) ) {
				// A rubric that was renamed: the term under its old slug gets the new name and slug.
				$term = get_term_by( 'slug', $renamed[ $slug ], 'journal_category' );
			}
			$fields = array( 'name' => $rubric[0], 'slug' => $slug, 'description' => $rubric[3] . '.' );
			if ( $term && $slug === $term->slug && oac_journal_term_name( $term ) === $rubric[0] && $term->description === $fields['description'] ) {
				WP_CLI::log( 'ok      ' . $slug );
				continue;
			}
			WP_CLI::log( ( $term ? 'update  ' . ( $slug === $term->slug ? '' : $term->slug . ' → ' ) : 'create  ' ) . $slug . ( $dry ? ' (dry run)' : '' ) );
			if ( $dry ) {
				continue;
			}
			$result = $term ? wp_update_term( $term->term_id, 'journal_category', $fields ) : wp_insert_term( $rubric[0], 'journal_category', $fields );
			if ( is_wp_error( $result ) ) {
				WP_CLI::warning( $slug . ': ' . $result->get_error_message() );
			}
		}
		WP_CLI::success( $dry ? 'Dry run done.' : 'Rubrics ready.' );
	}

	/**
	 * Take down the twelve Journal posts of the old design (set to draft, not deleted) and delete
	 * the seven old categories. Their addresses then redirect to /journal/ (301).
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : List what would change without changing anything.
	 *
	 * @subcommand retire-old
	 */
	public function retire_old( $args, $assoc ) {
		$dry = ! empty( $assoc['dry-run'] );
		$slugs = array(
			'lunar-observatories-global-network', 'exoplanet-atmosphere-signatures', 'solar-weather-air-travel',
			'vedic-vastu-building-orientation', 'ark-sky-preservation', 'gravitational-wave-global-observation',
			'learn-vedic-astrology-online-course-rashis', 'watching-200-astrology-videos-still-couldnt-predict',
			'destiny-number-numerology-success-timing', 'date-of-birth-numerology-inner-personality',
			'medical-astrology-why-health-events-are-timed-not-random', 'marriage-matching-horary-astrology',
		);
		foreach ( $slugs as $slug ) {
			$found = get_posts( array( 'post_type' => OAC_JOURNAL_TYPE, 'name' => $slug, 'post_status' => 'publish', 'posts_per_page' => 1 ) );
			if ( ! $found ) {
				WP_CLI::log( 'not published  ' . $slug );
				continue;
			}
			WP_CLI::log( 'draft          ' . $slug . ( $dry ? ' (dry run)' : '' ) );
			if ( ! $dry ) {
				wp_update_post( array( 'ID' => $found[0]->ID, 'post_status' => 'draft' ) );
			}
		}
		$terms = array( 'astrology-insights', 'astronomy-news', 'international-astronomy', 'observatory-news', 'solar-science', 'space-research', 'vastu-architecture' );
		foreach ( $terms as $slug ) {
			$term = get_term_by( 'slug', $slug, 'journal_category' );
			if ( ! $term ) {
				WP_CLI::log( 'no category    ' . $slug );
				continue;
			}
			WP_CLI::log( 'delete term    ' . $slug . ( $dry ? ' (dry run)' : '' ) );
			if ( ! $dry ) {
				wp_delete_term( $term->term_id, 'journal_category' );
			}
		}
		WP_CLI::success( $dry ? 'Dry run done.' : 'Old Journal content retired.' );
	}

	/** The old blog page (Settings → Reading → Posts page) is no longer used: draft, and unset. */
	private function blog_page() {
		$page = (int) get_option( 'page_for_posts' );
		if ( ! $page ) {
			return;
		}
		WP_CLI::log( sprintf( '%s the blog page “%s” (#%d): draft, /%s/ redirects to /journal/', $this->dry ? 'would retire' : 'retire', get_the_title( $page ), $page, get_post_field( 'post_name', $page ) ) );
		if ( ! $this->dry ) {
			update_option( 'page_for_posts', 0 );
			wp_update_post( array( 'ID' => $page, 'post_status' => 'draft' ) );
		}
	}
}

WP_CLI::add_command( 'oac-journal', 'OAC_Journal_CLI' );
