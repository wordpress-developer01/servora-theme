<?php
/**
 * Servora Classic — Template Tags
 *
 * Reusable template output functions (tags) used in template files.
 *
 * @package ServoraClassic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Outputs post meta (date, author, categories).
 *
 * @param bool $show_author Whether to show author.
 * @param bool $show_cats   Whether to show categories.
 */
function servora_post_meta( bool $show_author = true, bool $show_cats = true ): void {
	echo '<div class="post-meta">';

	// Date
	printf(
		'<time class="post-meta__date" datetime="%s">%s</time>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() )
	);

	// Author
	if ( $show_author ) {
		printf(
			'<span class="post-meta__author">%s %s</span>',
			esc_html__( 'By', 'servora' ),
			esc_html( get_the_author() )
		);
	}

	// Categories
	if ( $show_cats && has_category() ) {
		$cats = get_the_category_list( ', ' );
		printf( '<span class="post-meta__cats">%s</span>', $cats );
	}

	echo '</div>';
}

/**
 * Outputs the post thumbnail with a link wrapper.
 *
 * @param string $size  Image size.
 * @param string $class Extra CSS class.
 */
function servora_post_thumbnail( string $size = 'servora-card', string $class = 'post-card__thumbnail' ): void {
	if ( ! has_post_thumbnail() ) {
		return;
	}
	echo '<div class="' . esc_attr( $class ) . '">';
	echo '<a href="' . esc_url( get_permalink() ) . '" tabindex="-1" aria-hidden="true">';
	the_post_thumbnail( $size );
	echo '</a>';
	echo '</div>';
}

/**
 * Renders a section eyebrow label.
 *
 * @param string $text  Label text.
 * @param string $align CSS text-align value.
 */
function servora_label( string $text, string $align = 'center' ): void {
	printf(
		'<p class="servora-label" style="text-align:%s;">%s</p>',
		esc_attr( $align ),
		esc_html( $text )
	);
}

/**
 * Renders the site logo or site title fallback.
 *
 * @param bool $linked Whether to wrap in a link.
 */
function servora_site_branding( bool $linked = true ): void {
	$logo     = get_custom_logo();
	$name     = get_bloginfo( 'name' );
	$home_url = home_url( '/' );

	echo '<div class="site-header__brand-wrap">';

	if ( $linked ) {
		printf( '<a href="%s" class="site-header__brand" rel="home">', esc_url( $home_url ) );
	}

	if ( $logo ) {
		echo $logo;
	}

	printf(
		'<span class="site-title%s">%s</span>',
		$logo ? ' screen-reader-text' : '',
		esc_html( $name )
	);

	if ( $linked ) {
		echo '</a>';
	}

	echo '</div>';
}

/**
 * Outputs the breadcrumb trail (simple, no plugin required).
 */
function servora_breadcrumbs(): void {
	if ( is_front_page() ) {
		return;
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'servora' ) . '">';
	echo '<ol class="breadcrumbs__list">';

	printf(
		'<li class="breadcrumbs__item"><a href="%s">%s</a></li>',
		esc_url( home_url( '/' ) ),
		esc_html__( 'Home', 'servora' )
	);

	if ( is_category() ) {
		printf( '<li class="breadcrumbs__item">%s</li>', esc_html( single_cat_title( '', false ) ) );
	} elseif ( is_tag() ) {
		printf( '<li class="breadcrumbs__item">%s</li>', esc_html( single_tag_title( '', false ) ) );
	} elseif ( is_author() ) {
		printf( '<li class="breadcrumbs__item">%s</li>', esc_html( get_the_author() ) );
	} elseif ( is_date() ) {
		printf( '<li class="breadcrumbs__item">%s</li>', esc_html( get_the_date() ) );
	} elseif ( is_page() && ! is_front_page() ) {
		global $post;
		if ( $post->post_parent ) {
			$ancestors = get_post_ancestors( $post->ID );
			$ancestors = array_reverse( $ancestors );
			foreach ( $ancestors as $ancestor ) {
				printf(
					'<li class="breadcrumbs__item"><a href="%s">%s</a></li>',
					esc_url( get_permalink( $ancestor ) ),
					esc_html( get_the_title( $ancestor ) )
				);
			}
		}
		printf( '<li class="breadcrumbs__item">%s</li>', esc_html( get_the_title() ) );
	} elseif ( is_singular() ) {
		$cats = get_the_category();
		if ( $cats ) {
			printf(
				'<li class="breadcrumbs__item"><a href="%s">%s</a></li>',
				esc_url( get_category_link( $cats[0]->term_id ) ),
				esc_html( $cats[0]->name )
			);
		}
		printf( '<li class="breadcrumbs__item">%s</li>', esc_html( get_the_title() ) );
	} elseif ( is_search() ) {
		printf(
			'<li class="breadcrumbs__item">%s &ldquo;%s&rdquo;</li>',
			esc_html__( 'Search results for:', 'servora' ),
			esc_html( get_search_query() )
		);
	} elseif ( is_404() ) {
		printf( '<li class="breadcrumbs__item">%s</li>', esc_html__( '404 Not Found', 'servora' ) );
	}

	echo '</ol>';
	echo '</nav>';
}
