<?php
get_header();
$path = oac_learning_path();
?>
<main id="main" class="home-page">
<?php
// Section order follows design/homepage (2026-12-17 export). Markup lives in template-parts/sections/home/.
foreach ( array( 'hero', 'path', 'tradition', 'library', 'learn', 'daivajna', 'teacher', 'videos', 'how', 'certificate', 'mission', 'contact' ) as $section ) {
	get_template_part( 'template-parts/sections/home/' . $section, null, compact( 'path' ) );
}
?>
</main>
<?php
get_footer();
