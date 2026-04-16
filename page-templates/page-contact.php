<?php
/**
 * Template Name: Contact / Get a Quote
 *
 * Dedicated contact and quote request page.
 * Includes contact info column + quote request form column.
 *
 * @package ServoraClassic
 */

get_header();
?>

<div class="page-header">
	<div class="container">
		<p class="servora-label"><?php esc_html_e( 'Get in Touch', 'servora' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p style="color:var(--color-neutral-300);font-size:var(--font-size-lg);max-width:520px;margin:var(--spacing-4) 0 0;">
			<?php esc_html_e( 'Tell us about your project and we\'ll get back to you with a free, no-obligation quote within 2 hours.', 'servora' ); ?>
		</p>
	</div>
</div>

<section class="contact-section servora-section">
	<div class="container">
		<div class="contact-grid">

			<!-- Left: Contact info -->
			<div class="contact-info">

				<h2 class="contact-info__title"><?php esc_html_e( 'Contact Information', 'servora' ); ?></h2>

				<ul class="contact-info__list">

					<?php $phone = servora_phone(); if ( $phone ) : $clean = preg_replace( '/[^0-9+]/', '', $phone ); ?>
					<li class="contact-info__item">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.37h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6 6l1.27-.83a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
						<div>
							<strong><?php esc_html_e( 'Phone', 'servora' ); ?></strong><br>
							<a href="tel:<?php echo esc_attr( $clean ); ?>"><?php echo esc_html( $phone ); ?></a>
						</div>
					</li>
					<?php endif; ?>

					<?php $email = servora_email(); if ( $email ) : ?>
					<li class="contact-info__item">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
						<div>
							<strong><?php esc_html_e( 'Email', 'servora' ); ?></strong><br>
							<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
						</div>
					</li>
					<?php endif; ?>

					<?php $address = servora_address(); if ( $address ) : ?>
					<li class="contact-info__item">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						<div>
							<strong><?php esc_html_e( 'Address', 'servora' ); ?></strong><br>
							<?php echo esc_html( $address ); ?>
						</div>
					</li>
					<?php endif; ?>

					<li class="contact-info__item">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
						<div>
							<strong><?php esc_html_e( 'Business Hours', 'servora' ); ?></strong><br>
							<?php esc_html_e( 'Mon–Fri: 7:00 AM – 7:00 PM', 'servora' ); ?><br>
							<?php esc_html_e( 'Sat–Sun: 8:00 AM – 5:00 PM', 'servora' ); ?>
						</div>
					</li>

				</ul>

				<!-- Emergency callout -->
				<div style="background:var(--color-primary);border-radius:var(--radius-xl);padding:var(--spacing-6);">
					<p style="color:var(--color-accent);font-size:var(--font-size-xs);font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin:0 0 var(--spacing-2);"><?php esc_html_e( 'Emergency Service', 'servora' ); ?></p>
					<p style="color:var(--color-white);font-size:var(--font-size-lg);font-weight:700;margin:0 0 var(--spacing-2);"><?php esc_html_e( 'Available 24/7', 'servora' ); ?></p>
					<p style="color:var(--color-neutral-300);font-size:var(--font-size-sm);margin:0 0 var(--spacing-5);line-height:1.6;"><?php esc_html_e( 'For urgent situations, call us any time. Our emergency response team is always on standby.', 'servora' ); ?></p>
					<?php if ( $phone ) : ?>
					<a href="tel:<?php echo esc_attr( $clean ); ?>" class="btn btn-primary" style="width:100%;justify-content:center;">
						<?php printf( esc_html__( 'Call %s', 'servora' ), esc_html( $phone ) ); ?>
					</a>
					<?php endif; ?>
				</div>

			</div><!-- .contact-info -->

			<!-- Right: Quote form -->
			<div class="contact-form-card">
				<h2><?php esc_html_e( 'Request a Free Quote', 'servora' ); ?></h2>

				<?php
				/* If a WP form plugin shortcode is added to the page content, render it here.
				   Otherwise we display a clean native HTML form as a demo placeholder. */
				while ( have_posts() ) :
					the_post();
					$content = get_the_content();
				endwhile;

				if ( trim( $content ) ) :
					echo apply_filters( 'the_content', wp_kses_post( $content ) );
				else :
				?>
				<form class="servora-quote-form" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">

					<div class="form-row">
						<div class="form-group">
							<label for="qf-name"><?php esc_html_e( 'Full Name', 'servora' ); ?> <span aria-hidden="true">*</span></label>
							<input type="text" id="qf-name" name="qf_name" placeholder="<?php esc_attr_e( 'Jane Smith', 'servora' ); ?>" required>
						</div>
						<div class="form-group">
							<label for="qf-phone"><?php esc_html_e( 'Phone Number', 'servora' ); ?> <span aria-hidden="true">*</span></label>
							<input type="tel" id="qf-phone" name="qf_phone" placeholder="<?php esc_attr_e( '(555) 000-0000', 'servora' ); ?>" required>
						</div>
					</div>

					<div class="form-group">
						<label for="qf-email"><?php esc_html_e( 'Email Address', 'servora' ); ?></label>
						<input type="email" id="qf-email" name="qf_email" placeholder="<?php esc_attr_e( 'jane@example.com', 'servora' ); ?>">
					</div>

					<div class="form-group">
						<label for="qf-service"><?php esc_html_e( 'Service Needed', 'servora' ); ?> <span aria-hidden="true">*</span></label>
						<select id="qf-service" name="qf_service" required>
							<option value=""><?php esc_html_e( 'Select a service…', 'servora' ); ?></option>
							<option value="repairs"><?php esc_html_e( 'Repairs &amp; Maintenance', 'servora' ); ?></option>
							<option value="installation"><?php esc_html_e( 'Installation', 'servora' ); ?></option>
							<option value="inspection"><?php esc_html_e( 'Inspection &amp; Assessment', 'servora' ); ?></option>
							<option value="emergency"><?php esc_html_e( 'Emergency Service', 'servora' ); ?></option>
							<option value="other"><?php esc_html_e( 'Other', 'servora' ); ?></option>
						</select>
					</div>

					<div class="form-group">
						<label for="qf-message"><?php esc_html_e( 'Tell Us About Your Project', 'servora' ); ?></label>
						<textarea id="qf-message" name="qf_message" rows="5" placeholder="<?php esc_attr_e( 'Describe the work needed, location, preferred timing…', 'servora' ); ?>"></textarea>
					</div>

					<?php wp_nonce_field( 'servora_quote_form', 'servora_quote_nonce' ); ?>

					<button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding-block:1rem;">
						<?php esc_html_e( 'Send My Quote Request', 'servora' ); ?>
					</button>

					<p style="font-size:var(--font-size-xs);color:var(--color-neutral-mid);text-align:center;margin-top:var(--spacing-3);margin-bottom:0;">
						<?php esc_html_e( 'We typically respond within 2 business hours. No obligation — just a free estimate.', 'servora' ); ?>
					</p>

				</form>
				<?php endif; ?>

			</div><!-- .contact-form-card -->

		</div><!-- .contact-grid -->
	</div><!-- .container -->
</section>

<?php get_footer(); ?>
