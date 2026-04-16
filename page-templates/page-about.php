<?php
/**
 * Template Name: About Us
 *
 * Company story, values, team, and trust metrics.
 *
 * @package ServoraClassic
 */

get_header();
?>

<div class="page-header">
	<div class="container">
		<p class="servora-label"><?php esc_html_e( 'Our Story', 'servora' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p style="color:var(--color-neutral-300);font-size:var(--font-size-lg);max-width:540px;margin:var(--spacing-4) 0 0;">
			<?php esc_html_e( 'A local team built on trust, craftsmanship, and a genuine commitment to getting it right.', 'servora' ); ?>
		</p>
	</div>
</div>

<!-- About intro -->
<section style="background-color:var(--color-surface);">
	<div class="container">
		<div class="about-intro">

			<!-- Story copy -->
			<div>
				<?php
				while ( have_posts() ) :
					the_post();
					$content = get_the_content();
				endwhile;

				if ( trim( $content ) ) :
					echo '<div class="entry-content">' . apply_filters( 'the_content', wp_kses_post( $content ) ) . '</div>';
				else :
				?>
				<p class="servora-label"><?php esc_html_e( 'Who We Are', 'servora' ); ?></p>
				<h2><?php esc_html_e( 'Trusted Service, Local Knowledge', 'servora' ); ?></h2>
				<p style="color:var(--color-neutral-mid);font-size:var(--font-size-lg);line-height:1.7;margin-bottom:var(--spacing-6);">
					<?php esc_html_e( 'We started as a small local operation in 2012 with a simple goal: provide the kind of service we\'d want for our own homes. Today, with a team of 40+ certified professionals, that same commitment drives every job we take on.', 'servora' ); ?>
				</p>
				<p style="color:var(--color-neutral-mid);line-height:1.7;margin-bottom:var(--spacing-8);">
					<?php esc_html_e( 'We\'re fully licensed and insured, and every technician passes thorough background checks and ongoing training. We don\'t cut corners — and we never leave a job until you\'re completely satisfied.', 'servora' ); ?>
				</p>
				<a href="<?php echo esc_url( servora_hero_cta_url() ); ?>" class="btn btn-primary">
					<?php esc_html_e( 'Get a Free Quote', 'servora' ); ?>
				</a>
				<?php endif; ?>
			</div>

			<!-- Image placeholder -->
			<div class="about-intro__image">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'servora-card', [ 'alt' => get_the_title() ] ); ?>
				<?php else : ?>
					<div class="about-intro__image-placeholder">
						<svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--color-neutral-mid)" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
						<p style="margin-top:var(--spacing-3);"><?php esc_html_e( 'Add a featured image', 'servora' ); ?></p>
					</div>
				<?php endif; ?>
			</div>

		</div><!-- .about-intro -->

		<!-- Company values -->
		<div class="about-values">

			<?php
			$values = [
				[
					'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>',
					'title' => __( 'Licensed &amp; Insured', 'servora' ),
					'desc'  => __( 'Every technician is fully licensed, bonded, and covered by comprehensive liability insurance.', 'servora' ),
				],
				[
					'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
					'title' => __( 'Transparent Pricing', 'servora' ),
					'desc'  => __( 'Upfront quotes with no hidden fees. The price we quote is the price you pay — every time.', 'servora' ),
				],
				[
					'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
					'title' => __( '100% Satisfaction', 'servora' ),
					'desc'  => __( 'We stand behind every job with a full satisfaction guarantee. We don\'t stop until it\'s right.', 'servora' ),
				],
				[
					'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
					'title' => __( 'On Time, Every Time', 'servora' ),
					'desc'  => __( 'We respect your schedule. Tight arrival windows, proactive communication, and zero no-shows.', 'servora' ),
				],
				[
					'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
					'title' => __( 'Background-Checked Team', 'servora' ),
					'desc'  => __( 'All technicians pass thorough background checks and undergo ongoing skills training.', 'servora' ),
				],
				[
					'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
					'title' => __( '24/7 Emergency Response', 'servora' ),
					'desc'  => __( 'Urgent situations don\'t keep business hours. Our emergency team is always available when you need us.', 'servora' ),
				],
			];

			foreach ( $values as $value ) :
			?>
			<div class="about-value-card">
				<span class="servora-demo-icon" aria-hidden="true">
					<?php echo $value['icon']; ?>
				</span>
				<div>
					<h3><?php echo wp_kses_post( $value['title'] ); ?></h3>
					<p><?php echo esc_html( $value['desc'] ); ?></p>
				</div>
			</div>
			<?php endforeach; ?>

		</div><!-- .about-values -->

	</div><!-- .container -->
</section>

<!-- Trust stats -->
<?php get_template_part( 'template-parts/sections/trust-bar' ); ?>

<!-- Team section -->
<section class="team-section servora-section">
	<div class="container">

		<div class="section-header">
			<p class="servora-label"><?php esc_html_e( 'Our People', 'servora' ); ?></p>
			<h2><?php esc_html_e( 'Meet the Team', 'servora' ); ?></h2>
			<p><?php esc_html_e( 'Experienced professionals who take pride in their craft and genuinely care about the quality of their work.', 'servora' ); ?></p>
		</div>

		<div class="team-grid">

			<?php
			$team = [
				[ 'name' => 'Michael Torres',  'role' => __( 'Founder &amp; Lead Technician', 'servora' ), 'bio' => __( '15+ years in the trade. Michael built the company on the principle that honest, quality work is the only kind worth doing.', 'servora' ) ],
				[ 'name' => 'Rachel Kim',       'role' => __( 'Operations Manager', 'servora' ),            'bio' => __( 'Keeps the team running like clockwork. Rachel handles scheduling, logistics, and makes sure every client gets a seamless experience.', 'servora' ) ],
				[ 'name' => 'David Okafor',     'role' => __( 'Senior Technician', 'servora' ),             'bio' => __( 'Certified specialist with expertise in complex installs and commercial projects. Trusted by hundreds of repeat clients.', 'servora' ) ],
			];
			foreach ( $team as $member ) :
			?>
			<div class="team-card">
				<div class="team-card__avatar">
					<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--color-neutral-mid)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
				</div>
				<p class="team-card__name"><?php echo esc_html( $member['name'] ); ?></p>
				<p class="team-card__role"><?php echo wp_kses_post( $member['role'] ); ?></p>
				<p class="team-card__bio"><?php echo esc_html( $member['bio'] ); ?></p>
			</div>
			<?php endforeach; ?>

		</div><!-- .team-grid -->

	</div><!-- .container -->
</section>

<!-- CTA -->
<?php get_template_part( 'template-parts/sections/cta' ); ?>

<?php get_footer(); ?>
