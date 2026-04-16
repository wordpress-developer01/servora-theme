<section class="hero-section servora-section" id="hero" aria-labelledby="hero-heading">
	<div class="container">
		<div class="hero-section__inner">

			<!-- Left column: copy + CTAs -->
			<div class="hero-section__copy">

				<p class="servora-label"><?php echo esc_html( servora_hero_label() ); ?></p>

				<h1 id="hero-heading">
					<?php echo wp_kses_post( servora_hero_heading() ); ?>
				</h1>

				<p class="hero-section__sub">
					<?php echo esc_html( servora_hero_subtext() ); ?>
				</p>

				<div class="hero-section__buttons">
					<a href="<?php echo esc_url( servora_hero_cta_url() ); ?>" class="btn btn-primary">
						<?php echo esc_html( servora_hero_cta_text() ); ?>
					</a>
					<a href="<?php echo esc_url( servora_hero_cta2_url() ); ?>" class="btn btn-outline">
						<?php echo esc_html( servora_hero_cta2_text() ); ?>
					</a>
				</div>

				<div class="hero-section__trust">
					<?php
					$trust_items = [
						__( 'Same-day availability', 'servora' ),
						__( 'No hidden fees', 'servora' ),
						__( '5-star rated service', 'servora' ),
					];
					foreach ( $trust_items as $item ) :
					?>
					<span class="hero-trust-pill">
						<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
						<?php echo esc_html( $item ); ?>
					</span>
					<?php endforeach; ?>
				</div>

			</div><!-- .hero-section__copy -->

			<!-- Right column: trust panel -->
			<div class="hero-section__panel" aria-label="<?php esc_attr_e( 'Why choose us', 'servora' ); ?>">

				<p class="hero-panel__label"><?php esc_html_e( 'Why Customers Choose Us', 'servora' ); ?></p>

				<ul class="hero-panel__list">
					<?php
					$reasons = [
						__( 'Licensed, bonded &amp; fully insured', 'servora' ),
						__( 'Upfront pricing — no surprise charges', 'servora' ),
						__( '100% satisfaction guarantee on every job', 'servora' ),
						__( 'Background-checked, trained technicians', 'servora' ),
						__( 'Rapid response — emergency service available', 'servora' ),
					];
					foreach ( $reasons as $reason ) :
					?>
					<li class="hero-panel__item">
						<svg class="hero-panel__check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
						<span><?php echo wp_kses_post( $reason ); ?></span>
					</li>
					<?php endforeach; ?>
				</ul>

				<div class="hero-panel__rating">
					<span class="hero-panel__stars" aria-label="<?php esc_attr_e( '5 stars', 'servora' ); ?>">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
					<div class="hero-panel__rating-text">
						<strong><?php esc_html_e( '4.9 / 5 rating', 'servora' ); ?></strong>
						<span><?php esc_html_e( 'Based on 3,200+ verified reviews', 'servora' ); ?></span>
					</div>
				</div>

				<a href="<?php echo esc_url( servora_hero_cta_url() ); ?>" class="btn btn-primary hero-panel__cta">
					<?php echo esc_html( servora_hero_cta_text() ); ?>
				</a>

			</div><!-- .hero-section__panel -->

		</div><!-- .hero-section__inner -->
	</div><!-- .container -->
</section>
