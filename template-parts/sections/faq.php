<section class="faq-section servora-section" id="faq" aria-labelledby="faq-heading">
	<div class="container">

		<div class="faq-layout">

			<!-- Left column: heading + CTA -->
			<div class="faq-section__sidebar">
				<p class="servora-label" style="text-align:left;"><?php esc_html_e( 'FAQ', 'servora' ); ?></p>
				<h2 id="faq-heading"><?php esc_html_e( 'Frequently Asked Questions', 'servora' ); ?></h2>
				<p style="color:var(--color-neutral-mid); font-size:var(--font-size-sm); line-height:1.7;">
					<?php esc_html_e( "Can't find the answer you're looking for? Our team is happy to help.", 'servora' ); ?>
				</p>
				<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ?: '#contact' ); ?>" class="btn btn-primary" style="margin-top: 1rem;">
					<?php esc_html_e( 'Contact Us', 'servora' ); ?>
				</a>
			</div>

			<!-- Right column: Q&A list -->
			<div class="faq-section__content">
				<div class="faq-list">

					<details class="faq-item">
						<summary class="faq-question"><?php esc_html_e( 'How quickly can you respond to a service request?', 'servora' ); ?></summary>
						<div class="faq-answer">
							<p><?php esc_html_e( 'For standard requests, we typically schedule within 24-48 hours. For emergency services, our response team can be on-site within 1-2 hours depending on your location.', 'servora' ); ?></p>
						</div>
					</details>

					<details class="faq-item">
						<summary class="faq-question"><?php esc_html_e( 'Are your technicians licensed and insured?', 'servora' ); ?></summary>
						<div class="faq-answer">
							<p><?php esc_html_e( 'Absolutely. All our technicians are fully licensed, bonded, and carry comprehensive insurance. We\'re happy to provide certificates of insurance upon request.', 'servora' ); ?></p>
						</div>
					</details>

					<details class="faq-item">
						<summary class="faq-question"><?php esc_html_e( 'Do you offer any service guarantees?', 'servora' ); ?></summary>
						<div class="faq-answer">
							<p><?php esc_html_e( 'Yes — we stand behind every job with a 100% satisfaction guarantee. If you\'re not completely satisfied with our work, we\'ll make it right at no additional cost.', 'servora' ); ?></p>
						</div>
					</details>

					<details class="faq-item">
						<summary class="faq-question"><?php esc_html_e( 'How are your prices determined?', 'servora' ); ?></summary>
						<div class="faq-answer">
							<p><?php esc_html_e( 'We provide upfront, transparent quotes before any work begins. No hidden fees, no surprises. The price we quote is the price you pay.', 'servora' ); ?></p>
						</div>
					</details>

					<details class="faq-item">
						<summary class="faq-question"><?php esc_html_e( 'Do I need to be home during the service?', 'servora' ); ?></summary>
						<div class="faq-answer">
							<p><?php esc_html_e( 'No — many of our regular clients leave a key or door code. You\'ll receive a notification when the team arrives and again when the job is done.', 'servora' ); ?></p>
						</div>
					</details>

				</div><!-- .faq-list -->
			</div><!-- .faq-section__content -->

		</div><!-- .faq-layout -->

	</div><!-- .container -->
</section>
