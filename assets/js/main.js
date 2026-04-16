/**
 * Servora Classic — Main JS
 *
 * General site scripts:
 *   - Smooth scroll for anchor links
 *   - FAQ accordion (details/summary enhancement)
 *   - Scroll-triggered fade-in animations (IntersectionObserver)
 *   - Form enhancement: disable submit on send
 */

( function () {
	'use strict';

	/* ── DOMContentLoaded guard ─────────────────────────────────────── */

	document.addEventListener( 'DOMContentLoaded', function () {

		initSmoothScroll();
		initScrollAnimations();
		initFormGuard();

	} );

	/* ── Smooth scroll for hash links ───────────────────────────────── */

	function initSmoothScroll() {
		document.querySelectorAll( 'a[href^="#"]' ).forEach( function ( anchor ) {
			anchor.addEventListener( 'click', function ( e ) {
				const href   = anchor.getAttribute( 'href' );
				const target = href.length > 1 ? document.querySelector( href ) : null;

				if ( target ) {
					e.preventDefault();
					const headerEl = document.getElementById( 'site-header' );
					const offset   = headerEl ? headerEl.offsetHeight + 16 : 80;
					const top      = target.getBoundingClientRect().top + window.scrollY - offset;

					window.scrollTo( { top: top, behavior: 'smooth' } );

					// Update focus for accessibility
					target.setAttribute( 'tabindex', '-1' );
					target.focus( { preventScroll: true } );
				}
			} );
		} );
	}

	/* ── Scroll-triggered animations ───────────────────────────────── */

	function initScrollAnimations() {
		if ( ! ( 'IntersectionObserver' in window ) ) {
			return;
		}

		const style = document.createElement( 'style' );
		style.textContent = [
			'.servora-animate { opacity: 0; transform: translateY(20px); transition: opacity 500ms ease, transform 500ms ease; }',
			'.servora-animate.is-visible { opacity: 1; transform: translateY(0); }',
		].join( '\n' );
		document.head.appendChild( style );

		// Animate cards and section headers
		const targets = document.querySelectorAll(
			'.servora-card, .section-header, .trust-stat, .faq-item, .cta-section__inner > *'
		);

		targets.forEach( function ( el ) {
			el.classList.add( 'servora-animate' );
		} );

		const observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						// Stagger by index within parent
						const siblings = Array.from( entry.target.parentElement.querySelectorAll( '.servora-animate' ) );
						const index    = siblings.indexOf( entry.target );
						entry.target.style.transitionDelay = ( index * 80 ) + 'ms';
						entry.target.classList.add( 'is-visible' );
						observer.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
		);

		targets.forEach( function ( el ) {
			observer.observe( el );
		} );
	}

	/* ── Form submit guard ──────────────────────────────────────────── */

	function initFormGuard() {
		document.querySelectorAll( 'form' ).forEach( function ( form ) {
			form.addEventListener( 'submit', function () {
				const submitBtn = form.querySelector( '[type="submit"]' );
				if ( submitBtn ) {
					submitBtn.disabled    = true;
					submitBtn.textContent = submitBtn.dataset.sendingText || 'Sending…';
				}
			} );
		} );
	}

} )();
