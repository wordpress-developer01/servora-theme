/**
 * Servora Classic — Navigation JS
 *
 * Handles:
 *   - Mobile hamburger toggle
 *   - Keyboard accessibility (Escape to close, trap focus)
 *   - Body scroll lock when mobile menu is open
 *   - Dropdown submenu support via keyboard
 *   - Sticky header shadow on scroll
 */

( function () {
	'use strict';

	/* ── Elements ───────────────────────────────────────────────────── */

	const toggle    = document.getElementById( 'menu-toggle' );
	const nav       = document.getElementById( 'site-navigation' );
	const header    = document.getElementById( 'site-header' );
	const body      = document.body;

	if ( ! toggle || ! nav ) {
		return;
	}

	/* ── State ──────────────────────────────────────────────────────── */

	let isOpen = false;

	/* ── Open / close helpers ───────────────────────────────────────── */

	function openMenu() {
		isOpen = true;
		toggle.setAttribute( 'aria-expanded', 'true' );
		toggle.classList.add( 'is-active' );
		nav.classList.add( 'is-open' );
		body.style.overflow = 'hidden'; // scroll lock
		nav.focus();
	}

	function closeMenu() {
		isOpen = false;
		toggle.setAttribute( 'aria-expanded', 'false' );
		toggle.classList.remove( 'is-active' );
		nav.classList.remove( 'is-open' );
		body.style.overflow = '';
		toggle.focus();
	}

	function toggleMenu() {
		if ( isOpen ) {
			closeMenu();
		} else {
			openMenu();
		}
	}

	/* ── Toggle button click ────────────────────────────────────────── */

	toggle.addEventListener( 'click', toggleMenu );

	/* ── Escape key closes menu ─────────────────────────────────────── */

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && isOpen ) {
			closeMenu();
		}
	} );

	/* ── Click outside closes menu ──────────────────────────────────── */

	document.addEventListener( 'click', function ( e ) {
		if ( isOpen && ! nav.contains( e.target ) && e.target !== toggle && ! toggle.contains( e.target ) ) {
			closeMenu();
		}
	} );

	/* ── Close on desktop resize ────────────────────────────────────── */

	window.addEventListener( 'resize', function () {
		if ( window.innerWidth > 900 && isOpen ) {
			closeMenu();
		}
	} );

	/* ── Keyboard navigation for dropdown submenus ──────────────────── */

	const navLinks = nav.querySelectorAll( 'a, button' );

	navLinks.forEach( function ( link ) {
		link.addEventListener( 'keydown', function ( e ) {
			const parentLi = link.closest( 'li' );
			const subMenu  = parentLi ? parentLi.querySelector( '.sub-menu' ) : null;

			if ( ! subMenu ) {
				return;
			}

			// Arrow down or Enter opens submenu
			if ( e.key === 'ArrowDown' || ( e.key === 'Enter' && subMenu ) ) {
				e.preventDefault();
				subMenu.style.display = 'flex';
				const firstLink = subMenu.querySelector( 'a' );
				if ( firstLink ) {
					firstLink.focus();
				}
			}
		} );
	} );

	// Escape closes submenu from within
	nav.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			const openSubmenus = nav.querySelectorAll( '.sub-menu[style*="display"]' );
			openSubmenus.forEach( function ( sm ) {
				sm.style.display = '';
			} );
			const activeLink = nav.querySelector( 'a:focus' );
			if ( activeLink ) {
				const parentLink = activeLink.closest( 'li' ).parentElement.closest( 'li' );
				if ( parentLink ) {
					const parentAnchor = parentLink.querySelector( ':scope > a' );
					if ( parentAnchor ) {
						parentAnchor.focus();
					}
				}
			}
		}
	} );

	/* ── Sticky header: add shadow class on scroll ──────────────────── */

	if ( header ) {
		const onScroll = function () {
			if ( window.scrollY > 10 ) {
				header.classList.add( 'is-scrolled' );
			} else {
				header.classList.remove( 'is-scrolled' );
			}
		};

		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll(); // run once on load
	}

} )();
