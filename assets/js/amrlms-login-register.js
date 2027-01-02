/**
 * Amr LMS login / registration widget.
 *
 * Handles the Login / Register form switch of the `[al-login-register]`
 * shortcode.
 *
 * @since 5.5.0
 */
( function () {
	'use strict';

	/**
	 * Activates a panel of a login / registration widget.
	 *
	 * @param {HTMLElement} widget Widget root.
	 * @param {string}      form   Form to show: login or register.
	 */
	function activate( widget, form ) {
		const active = 'register' === form ? 'register' : 'login';

		widget.setAttribute( 'data-active', active );

		widget.querySelectorAll( '.al-lr__switch-btn' ).forEach( ( button ) => {
			button.setAttribute( 'aria-selected', button.getAttribute( 'data-form' ) === active ? 'true' : 'false' );
		} );

		widget.querySelectorAll( '.al-lr__panel' ).forEach( ( panel ) => {
			if ( panel.classList.contains( 'al-lr__panel--' + active ) ) {
				panel.removeAttribute( 'hidden' );
			} else {
				panel.setAttribute( 'hidden', 'hidden' );
			}
		} );
	}

	/**
	 * Initializes every login / register widget on the page.
	 */
	function init() {
		document.querySelectorAll( '.al-lr' ).forEach( ( widget ) => {
			widget.querySelectorAll( '.al-lr__switch-btn' ).forEach( ( button ) => {
				button.addEventListener( 'click', ( event ) => {
					event.preventDefault();
					activate( widget, button.getAttribute( 'data-form' ) );
				} );
			} );

			activate( widget, widget.getAttribute( 'data-active' ) || 'login' );
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
