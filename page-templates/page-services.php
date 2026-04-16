<?php
/**
 * Template Name: Services Overview
 *
 * Full services listing page with intro, service cards, trust section,
 * and a closing CTA banner.
 *
 * @package ServoraClassic
 */

get_header();
?>

<div class="page-header">
	<div class="container">
		<p class="servora-label"><?php esc_html_e( 'What We Offer', 'servora' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p style="color:var(--color-neutral-300);font-size:var(--font-size-lg);max-width:580px;margin:var(--spacing-4) 0 0;">
			<?php esc_html_e( 'From routine maintenance to complete installations — every service is handled by licensed professionals with transparent, upfront pricing.', 'servora' ); ?>
		</p>
	</div>
</div>

<!-- Services grid -->
<section class="servora-section" style="background-color:var(--color-surface);">
	<div class="container">

		<?php
		while ( have_posts() ) :
			the_post();
			$content = get_the_content();
		endwhile;

		if ( trim( $content ) ) :
			echo '<div class="entry-content">' . apply_filters( 'the_content', wp_kses_post( $content ) ) . '</div>';
		endif;
		?>

		<div class="services-list">

			<?php
			$services = [
				[
					'icon'  => 'wrench',
					'title' => __( 'Repairs &amp; Maintenance', 'servora' ),
					'desc'  => __( 'Fast, reliable repairs by licensed technicians. We fix it right the first time, guaranteed. Available same-day for urgent issues.', 'servora' ),
					'price' => __( 'From $85/hr', 'servora' ),
				],
				[
					'icon'  => 'home',
					'title' => __( 'Home Improvement', 'servora' ),
					'desc'  => __( 'Transform your space with professional installation, remodeling, and finishing services — delivered on time and within budget.', 'servora' ),
					'price' => __( 'Free estimate', 'servora' ),
				],
				[
					'icon'  => 'emergency',
					'title' => __( 'Emergency Services', 'servora' ),
					'desc'  => __( 'Available 24/7 for urgent situations. Our rapid-response team is on standby and can be on-site within 1–2 hours.', 'servora' ),
					'price' => __( 'Call for rate', 'servora' ),
				],
				[
					'icon'  => 'clean',
					'title' => __( 'Cleaning &amp; Upkeep', 'servora' ),
					'desc'  => __( 'Regular maintenance plans to keep your property in top condition year-round. Weekly, fortnightly, or monthly options available.', 'servora' ),
					'price' => __( 'From $120/visit', 'servora' ),
				],
				[
					'icon'  => 'star',
					'title' => __( 'Premium Installations', 'servora' ),
					'desc'  => __( 'New fixtures, appliances, systems, and equipment installed correctly from the start. Full warranty on parts and labour.', 'servora' ),
					'price' => __( 'Free quote', 'servora' ),
				],
				[
					'icon'  => 'grid',
					'title' => __( 'Commercial Services', 'servora' ),
					'desc'  => __( 'Serving offices, retail, restaurants, and property managers. Flexible scheduling, volume pricing, and dedicated account managers.', 'servora' ),
					'price' => __( 'Custom pricing', 'servora' ),
				],
			];

			$icons = [
				'wrench'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
				'home'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
				'emergency' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
				'clean'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h18M3 6h18M3 18h18"/><circle cx="7" cy="6" r="1" fill="currentColor" stroke="none"/><circle cx="7" cy="12" r="1" fill="currentColor" stroke="none"/><circle cx="7" cy="18" r="1" fill="currentColor" stroke="none"/></svg>',
				'star'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
				'grid'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/></svg>',
			];

			foreach ( $services as $service ) :
			?>
			<div class="service-list-card">
				<span class="servora-demo-icon" aria-hidden="true">
					<?php echo $icons[ $service['icon'] ] ?? $icons['wrench']; ?>
				</span>
				<div class="service-list-card__body">
					<h3><?php echo wp_kses_post( $service['title'] ); ?></h3>
					<p><?php echo esc_html( $service['desc'] ); ?></p>
					<p style="margin-top:var(--spacing-3);font-weight:700;color:var(--color-accent);font-size:var(--font-size-sm);">
						<?php echo esc_html( $service['price'] ); ?>
					</p>
				</div>
			</div>
			<?php endforeach; ?>

		</div><!-- .services-list -->

	</div><!-- .container -->
</section>

<!-- Trust section -->
<?php get_template_part( 'template-parts/sections/trust-bar' ); ?>

<!-- CTA -->
<?php get_template_part( 'template-parts/sections/cta' ); ?>

<?php get_footer(); ?>
