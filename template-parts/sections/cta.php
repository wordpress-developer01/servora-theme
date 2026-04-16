<section class="cta-section servora-section" id="contact" aria-labelledby="cta-heading">
	<div class="container">
		<div class="cta-section__inner">

			<h2 id="cta-heading"><?php esc_html_e( 'Ready to Get Started?', 'servora' ); ?></h2>

			<p class="cta-section__sub">
				<?php esc_html_e( 'Get a free, no-obligation quote today. Our team typically responds within 2 hours during business hours.', 'servora' ); ?>
			</p>

			<div class="cta-section__buttons">
				<a href="<?php echo esc_url( servora_hero_cta_url() ); ?>" class="btn btn-white">
					<?php esc_html_e( 'Request a Free Quote', 'servora' ); ?>
				</a>
				<?php
				$phone = servora_phone();
				if ( $phone ) :
					$phone_clean = preg_replace( '/[^0-9+]/', '', $phone );
				?>
				<a href="tel:<?php echo esc_attr( $phone_clean ); ?>" class="btn btn-outline">
					<?php echo esc_html( 'Call ' . $phone ); ?>
				</a>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
