<?php
/**
 * Template Name: Blank (No Header/Footer)
 *
 * Renders page content with no site header or footer.
 * Useful for landing pages, standalone forms, or custom layouts.
 *
 * @package ServoraClassic
 */

// Minimal <head> without full theme header
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'no-header no-footer' ); ?>>
<?php wp_body_open(); ?>

<main id="main" class="site-main" style="min-height:100vh;">
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="entry-content">
			<?php the_content(); ?>
		</div>
	<?php endwhile; ?>
</main>

<?php wp_footer(); ?>
</body>
</html>
