<section class="testimonials-section servora-section" aria-labelledby="testimonials-heading">
	<div class="container">

		<div class="section-header">
			<p class="servora-label"><?php esc_html_e( 'Customer Reviews', 'servora' ); ?></p>
			<h2 id="testimonials-heading"><?php esc_html_e( 'What Our Clients Say', 'servora' ); ?></h2>
			<p><?php esc_html_e( 'Real feedback from real customers who trust us with their homes and businesses.', 'servora' ); ?></p>
		</div>

		<div class="testimonials-grid">

			<?php get_template_part( 'template-parts/components/card-testimonial', null, [
				'quote'  => __( '"The team arrived on time, worked efficiently, and left everything spotless. I couldn\'t be happier with the results — highly recommend!"', 'servora' ),
				'author' => 'Sarah M.',
				'role'   => __( 'Homeowner, Chicago', 'servora' ),
			] ); ?>

			<?php get_template_part( 'template-parts/components/card-testimonial', null, [
				'quote'  => __( '"Professional from start to finish. They explained every step of the process and the final result exceeded my expectations. Will definitely use again."', 'servora' ),
				'author' => 'James R.',
				'role'   => __( 'Small Business Owner, Austin', 'servora' ),
			] ); ?>

			<?php get_template_part( 'template-parts/components/card-testimonial', null, [
				'quote'  => __( '"Called them for an emergency and they were at my door within the hour. Friendly, knowledgeable, and fair pricing. This is my go-to service company now."', 'servora' ),
				'author' => 'Linda K.',
				'role'   => __( 'Property Manager, Denver', 'servora' ),
			] ); ?>

		</div><!-- .testimonials-grid -->

	</div><!-- .container -->
</section>
