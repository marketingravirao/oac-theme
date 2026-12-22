<?php
/**
 * Complete Path: the courses that "Enrol in Complete Path" on the home page puts in the cart.
 * Chosen under Courses → Complete Path. The price shown is the sum of the courses' own
 * current prices from OAC Commerce, so it always equals what the cart will charge.
 */
defined( 'ABSPATH' ) || exit;

const OAC_COMPLETE_PATH_OPTION = 'oac_complete_path_courses';

/** IDs of the chosen courses (published only). Until the setting is saved: the four levels of the path. */
function oac_complete_path_ids() {
	$ids = get_option( OAC_COMPLETE_PATH_OPTION, null );
	if ( ! is_array( $ids ) ) {
		$ids = array();
		foreach ( oac_learning_path() as $card ) {
			$course = get_page_by_path( $card['slug'], OBJECT, 'course' );
			if ( $course ) {
				$ids[] = $course->ID;
			}
		}
	}
	return array_values( array_unique( array_filter( array_map( 'absint', $ids ), static function ( $id ) {
		return $id && 'course' === get_post_type( $id ) && 'publish' === get_post_status( $id );
	} ) ) );
}

/**
 * The chosen courses that are on sale now, and their total in paise.
 * A course without a current price is left out of both, so the price and the cart always match.
 */
function oac_complete_path() {
	$ids = array();
	$total = 0;
	foreach ( oac_complete_path_ids() as $id ) {
		$data = oac_course_data( $id );
		$amount = $data['amount_minor'] ?? null;
		if ( empty( $data['available'] ) || ! is_numeric( $amount ) || (int) $amount < 1 ) {
			continue;
		}
		$ids[] = $id;
		$total += (int) $amount;
	}
	return array(
		'ids' => $ids,
		'total_minor' => $total,
		'url' => $ids ? add_query_arg( 'oac_post', implode( ',', $ids ), home_url( '/cart/' ) ) : '',
	);
}

function oac_format_inr( $minor ) {
	return '₹' . number_format( $minor / 100, $minor % 100 ? 2 : 0 );
}

/* ---------- admin: Courses → Complete Path ---------- */

function oac_complete_path_sanitize( $value ) {
	$ids = array_map( 'absint', is_array( $value ) ? $value : array() );
	return array_values( array_unique( array_filter( $ids, static function ( $id ) {
		return $id && 'course' === get_post_type( $id );
	} ) ) );
}

function oac_complete_path_register_setting() {
	register_setting( 'oac_complete_path', OAC_COMPLETE_PATH_OPTION, array(
		'type' => 'array',
		'default' => null,
		'sanitize_callback' => 'oac_complete_path_sanitize',
		'show_in_rest' => false,
	) );
}
add_action( 'admin_init', 'oac_complete_path_register_setting' );

function oac_complete_path_menu() {
	$parent = post_type_exists( 'course' ) ? 'edit.php?post_type=course' : 'themes.php';
	add_submenu_page( $parent, 'Complete Path', 'Complete Path', 'manage_options', 'oac-complete-path', 'oac_complete_path_page' );
}
add_action( 'admin_menu', 'oac_complete_path_menu', 20 );

function oac_complete_path_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Access denied.', '', array( 'response' => 403 ) );
	}
	$chosen = oac_complete_path_ids();
	$courses = get_posts( array(
		'post_type' => 'course',
		'post_status' => 'publish',
		'numberposts' => -1,
		'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	) );
	$path = oac_complete_path();
	?>
	<div class="wrap">
		<h1>Complete Path</h1>
		<p>Choose the courses that <strong>Enrol in Complete Path</strong> on the home page adds to the cart. The price shown there is the sum of these courses’ current prices, the same amounts the cart charges.</p>
		<?php settings_errors(); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'oac_complete_path' ); ?>
			<table class="widefat striped" style="max-width:720px">
				<thead><tr><th style="width:2em"></th><th>Course</th><th>Current price</th></tr></thead>
				<tbody>
				<?php foreach ( $courses as $course ) : ?>
					<?php $data = oac_course_data( $course->ID ); ?>
					<tr>
						<td><input type="checkbox" id="oac-cp-<?php echo (int) $course->ID; ?>" name="<?php echo esc_attr( OAC_COMPLETE_PATH_OPTION ); ?>[]" value="<?php echo (int) $course->ID; ?>" <?php checked( in_array( $course->ID, $chosen, true ) ); ?>></td>
						<td><label for="oac-cp-<?php echo (int) $course->ID; ?>"><?php echo esc_html( get_the_title( $course ) ); ?></label></td>
						<td><?php echo empty( $data['available'] ) ? '<em>Not on sale: left out of the button and price</em>' : esc_html( oac_format_inr( (int) $data['amount_minor'] ) ); ?></td>
					</tr>
				<?php endforeach; ?>
				<?php if ( ! $courses ) : ?>
					<tr><td colspan="3">No published courses.</td></tr>
				<?php endif; ?>
				</tbody>
			</table>
			<p><strong>Total now:</strong> <?php echo $path['ids'] ? esc_html( oac_format_inr( $path['total_minor'] ) . ' for ' . count( $path['ids'] ) . ' course' . ( 1 === count( $path['ids'] ) ? '' : 's' ) ) : 'no course on sale; the Complete Path block shows no button.'; ?></p>
			<?php submit_button( 'Save Complete Path' ); ?>
		</form>
	</div>
	<?php
}
