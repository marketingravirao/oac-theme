<?php get_header(); ?>
<main id="home">
	<?php
	get_template_part( 'template-parts/sections/home/hero' );
	get_template_part( 'template-parts/sections/home/courses' );
	get_template_part( 'template-parts/sections/home/tradition' );
	get_template_part( 'template-parts/sections/home/learn' );
	get_template_part( 'template-parts/sections/home/teacher' );
	get_template_part( 'template-parts/sections/home/how' );
	get_template_part( 'template-parts/sections/home/certificate' );
	get_template_part( 'template-parts/sections/home/mission' );
	get_template_part( 'template-parts/sections/home/contact' );
	?>
</main>
<?php get_footer(); ?>