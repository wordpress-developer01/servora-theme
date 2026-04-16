<section class="services-section servora-section" id="services" aria-labelledby="services-heading">
	<div class="container">

		<div class="section-header">
			<p class="servora-label"><?php esc_html_e( 'What We Do', 'servora' ); ?></p>
			<h2 id="services-heading"><?php esc_html_e( 'Our Core Services', 'servora' ); ?></h2>
			<p><?php esc_html_e( 'Everything you need under one roof — delivered by certified professionals with years of hands-on experience.', 'servora' ); ?></p>
		</div>

		<div class="services-grid">

			<!-- Service card 1 -->
			<?php get_template_part( 'template-parts/components/card-service', null, [
				'icon'        => 'wrench',
				'title'       => __( 'Repairs &amp; Maintenance', 'servora' ),
				'description' => __( 'Fast and reliable repairs handled by licensed technicians. We fix it right the first time, guaranteed.', 'servora' ),
				'link_text'   => __( 'Learn more →', 'servora' ),
				'link_url'    => '#',
			] ); ?>

			<!-- Service card 2 -->
			<?php get_template_part( 'template-parts/components/card-service', null, [
				'icon'        => 'home',
				'title'       => __( 'Home Improvement', 'servora' ),
				'description' => __( 'Transform your space with professional installation, remodeling, and finishing services tailored to your needs.', 'servora' ),
				'link_text'   => __( 'Learn more →', 'servora' ),
				'link_url'    => '#',
			] ); ?>

			<!-- Service card 3 -->
			<?php get_template_part( 'template-parts/components/card-service', null, [
				'icon'        => 'emergency',
				'title'       => __( 'Emergency Services', 'servora' ),
				'description' => __( 'Available 24/7 for urgent situations. Our rapid-response team is always ready to handle any emergency.', 'servora' ),
				'link_text'   => __( 'Learn more →', 'servora' ),
				'link_url'    => '#',
			] ); ?>

		</div><!-- .services-grid -->

	</div><!-- .container -->
</section>
