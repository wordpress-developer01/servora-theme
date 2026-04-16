<header id="site-header" class="site-header" role="banner">
	<div class="container">
		<div class="site-header__inner">

			<!-- Brand: logo + site name -->
			<div class="site-header__brand-col">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__brand" rel="home">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					}
					?>
					<span class="site-title<?php echo has_custom_logo() ? ' screen-reader-text' : ''; ?>">
						<?php bloginfo( 'name' ); ?>
					</span>
				</a>
			</div><!-- .site-header__brand-col -->

			<!-- Right side: nav + phone + CTA -->
			<div class="site-header__right">

				<!-- Primary navigation -->
				<?php get_template_part( 'template-parts/navigation/primary-nav' ); ?>

				<!-- Phone + CTA -->
				<div class="site-header__actions">
					<?php
					$phone = servora_phone();
					if ( $phone ) :
						$phone_number = preg_replace( '/[^0-9+]/', '', $phone );
					?>
					<a href="tel:<?php echo esc_attr( $phone_number ); ?>" class="header-phone hide-on-mobile">
						<?php echo esc_html( $phone ); ?>
					</a>
					<?php endif; ?>

					<a href="<?php echo esc_url( servora_header_cta_url() ); ?>" class="btn btn-primary header-cta">
						<?php echo esc_html( servora_header_cta_text() ); ?>
					</a>
				</div><!-- .site-header__actions -->

				<!-- Mobile hamburger -->
				<button class="menu-toggle" id="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'servora' ); ?>">
					<span class="hamburger" aria-hidden="true">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</button>

			</div><!-- .site-header__right -->

		</div><!-- .site-header__inner -->
	</div><!-- .container -->
</header><!-- #site-header -->
