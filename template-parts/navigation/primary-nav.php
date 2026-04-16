<nav id="site-navigation" class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'servora' ); ?>">
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( [
			'theme_location'  => 'primary',
			'menu_id'         => 'primary-menu',
			'container'       => false,
			'menu_class'      => 'primary-nav__list',
			'fallback_cb'     => false,
			'items_wrap'      => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
			'depth'           => 3,
		] );
	} else {
		// Fallback menu when no menu is assigned
		?>
		<ul id="primary-menu" class="primary-nav__list" role="list">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'servora' ); ?></a></li>
			<li><a href="#"><?php esc_html_e( 'Services', 'servora' ); ?></a></li>
			<li><a href="#"><?php esc_html_e( 'About', 'servora' ); ?></a></li>
			<li><a href="#"><?php esc_html_e( 'Contact', 'servora' ); ?></a></li>
		</ul>
		<?php
	}
	?>
</nav><!-- #site-navigation -->
