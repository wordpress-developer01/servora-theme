<?php
/**
 * The front page template.
 *
 * Displays the full homepage with all sections:
 * Hero → Services → Trust Bar → Testimonials → FAQ → CTA
 *
 * @package ServoraClassic
 */

get_header();
?>

<?php get_template_part( 'template-parts/sections/hero' ); ?>

<?php get_template_part( 'template-parts/sections/services' ); ?>

<?php get_template_part( 'template-parts/sections/trust-bar' ); ?>

<?php get_template_part( 'template-parts/sections/testimonials' ); ?>

<?php get_template_part( 'template-parts/sections/faq' ); ?>

<?php get_template_part( 'template-parts/sections/cta' ); ?>

<?php
get_footer();
