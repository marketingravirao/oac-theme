<?php
/**
 * Live Sessions calendar on the Our Courses page. Sessions are entered under OAC Commerce → Live Sessions
 * (plugin: includes/class-sessions.php). assets/js/course-sessions.js draws the month calendar in the
 * visitor's own time zone and asks the plugin for the Zoom link when it may be shown. Without JavaScript
 * the list of upcoming sessions below is shown, in each session's own time zone.
 */
defined( 'ABSPATH' ) || exit;

$sessions = class_exists( '\OAC\Commerce\Sessions' ) ? \OAC\Commerce\Sessions::calendar() : array();
$whatsapp = 'https://wa.me/918799310000';
$upcoming = array_values( array_filter( $sessions, static fn( $s ) => $s['end'] >= time() && ! $s['cancelled'] ) );
$config = array(
	'sessions' => $sessions,
	'now'      => time(),
	'calendar' => rest_url( 'oac-commerce/v1/sessions/calendar' ),
	'join'     => rest_url( 'oac-commerce/v1/sessions/join' ),
	'page'     => get_post_type_archive_link( 'course' ) ?: home_url( '/our-courses/' ),
	'early'    => 30,
	'whatsapp' => $whatsapp,
);
?>
<section class="c-sec c-light" id="live-sessions" aria-labelledby="live-sessions-title">
<div class="wrap lx-fr">
<div class="lx-hd"><span class="deva" lang="sa">सत्सङ्ग</span><em class="oc-en">Satsanga · learning together</em>
<h2 id="live-sessions-title">Live <i>Sessions</i></h2>
<p>Alongside the recorded lessons, Dr. Ravi Rao meets students live on Zoom on chosen days each month: classes, questions and answers, and chart readings. Find a date, add it to your calendar, and join from your computer, tablet or phone.</p></div>
<div class="ls" data-live-sessions>
<script type="application/json" data-live-sessions-config><?php echo wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
<div class="ls-cal" data-ls-calendar hidden></div>
<div class="ls-list" data-ls-list aria-live="polite">
<?php if ( $upcoming ) : ?>
<h3 class="ls-list-h">Upcoming sessions</h3>
<ol class="ls-items">
<?php foreach ( array_slice( $upcoming, 0, 6 ) as $s ) :
	$zone = new DateTimeZone( $s['timezone'] );
	$start = ( new DateTimeImmutable( '@' . $s['start'] ) )->setTimezone( $zone );
	$end = ( new DateTimeImmutable( '@' . $s['end'] ) )->setTimezone( $zone );
	?>
<li class="ls-item">
<div class="ls-date"><b><?php echo esc_html( $start->format( 'j' ) ); ?></b><span><?php echo esc_html( $start->format( 'M' ) ); ?></span></div>
<div class="ls-body">
<?php if ( $s['kind'] ) : ?><small class="ls-kind"><?php echo esc_html( $s['kind'] ); ?></small><?php endif; ?>
<h4><?php echo esc_html( $s['title'] ); ?></h4>
<p class="ls-when"><?php echo esc_html( $start->format( 'l j F Y, g:i a' ) . ' to ' . $end->format( 'g:i a T' ) ); ?></p>
<?php if ( $s['description'] ) : ?><p class="ls-desc"><?php echo nl2br( esc_html( $s['description'] ) ); ?></p><?php endif; ?>
</div></li>
<?php endforeach; ?>
</ol>
<?php else : ?>
<div class="ls-empty">
<h3>The next dates are being planned</h3>
<p>New live sessions are announced here first. Write to us on WhatsApp and we will tell you when the next one is set.</p>
<a class="lk" href="<?php echo esc_url( $whatsapp ); ?>">Ask about the next session</a></div>
<?php endif; ?>
</div>
</div>
<ol class="ls-steps">
<li><b>Choose a date</b>Dates with a session are marked with a star. Times are shown in your own time zone.</li>
<li><b>Add it to your calendar</b>Save the session to Google Calendar, Apple Calendar or Outlook, so you have a reminder.</li>
<li><b>Join on Zoom</b>The “Join on Zoom” button appears here 30 minutes before the start. Zoom works in the app or in your browser.</li>
<li><b>Come prepared</b>Have your birth date, time and place to hand, and note your questions for Dr. Ravi Rao in advance.</li></ol>
<p class="ls-note">For some sessions the joining link is sent to registered participants instead; the session says so. Questions about a session? <a class="lk" href="<?php echo esc_url( $whatsapp ); ?>">Write to us on WhatsApp</a></p>
</div></section>
