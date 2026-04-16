<footer id="site-footer" class="site-footer" role="contentinfo">
	<div class="container">

		<!-- Footer columns -->
		<div class="site-footer__columns">

			<!-- Brand column -->
			<div class="site-footer__brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-footer__brand-name" rel="home">
					<?php
					if ( has_custom_logo() ) {
						// Render logo with white filter via CSS
						the_custom_logo();
					}
					?>
					<?php bloginfo( 'name' ); ?>
				</a>
				<p class="site-footer__tagline">
					<?php echo esc_html( servora_footer_tagline() ); ?>
				</p>
			</div><!-- .site-footer__brand -->

			<!-- Navigation column -->
			<div class="site-footer__col">
				<h6 class="site-footer__col-title"><?php esc_html_e( 'Company', 'servora' ); ?></h6>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( [
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'site-footer__nav',
						'fallback_cb'    => false,
						'depth'          => 1,
					] );
				} else {
					?>
					<ul class="site-footer__nav">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'servora' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Services', 'servora' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'About Us', 'servora' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Blog', 'servora' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Contact', 'servora' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div><!-- .site-footer__col -->

			<!-- Contact column -->
			<div class="site-footer__col">
				<h6 class="site-footer__col-title"><?php esc_html_e( 'Contact', 'servora' ); ?></h6>
				<div class="site-footer__contact">
					<?php
					$phone   = servora_phone();
					$email   = servora_email();
					$address = servora_address();

					if ( $phone ) :
						$phone_clean = preg_replace( '/[^0-9+]/', '', $phone );
					?>
					<a href="tel:<?php echo esc_attr( $phone_clean ); ?>" class="site-footer__contact-item">
						<?php echo esc_html( $phone ); ?>
					</a>
					<?php endif; ?>

					<?php if ( $email ) : ?>
					<a href="mailto:<?php echo esc_attr( $email ); ?>" class="site-footer__contact-item">
						<?php echo esc_html( $email ); ?>
					</a>
					<?php endif; ?>

					<?php if ( $address ) : ?>
					<span class="site-footer__contact-item">
						<?php echo esc_html( $address ); ?>
					</span>
					<?php endif; ?>
				</div>
			</div><!-- .site-footer__col -->

		</div><!-- .site-footer__columns -->

		<!-- Widgets area (optional) -->
		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
		<div class="site-footer__widgets">
			<?php dynamic_sidebar( 'footer-1' ); ?>
		</div>
		<?php endif; ?>

		<hr class="site-footer__divider">

		<!-- Bottom bar -->
		<div class="site-footer__bottom">
			<p class="site-footer__copyright">
				<?php echo servora_copyright_text(); ?>
			</p>
			<p class="site-footer__legal">
				<a href="#"><?php esc_html_e( 'Privacy Policy', 'servora' ); ?></a>
				&nbsp;&middot;&nbsp;
				<a href="#"><?php esc_html_e( 'Terms of Service', 'servora' ); ?></a>
			</p>
		</div><!-- .site-footer__bottom -->

	</div><!-- .container -->
</footer><!-- #site-footer -->
