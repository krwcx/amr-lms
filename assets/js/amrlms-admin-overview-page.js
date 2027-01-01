if ( 'undefined' === typeof window.amrlms ) {

	/**
	 * @namespace amrlms
	 */
	window.amrlms = {};
}

if ( 'undefined' === typeof window.amrlms.admin ) {

	/**
	 * @namespace amrlms.admin
	 */
	window.amrlms.admin = {};
}

/**
 * @namespace amrlms.admin.overview
 */
window.amrlms.admin.overview = {

	toggleAccordion: function( e ) {
		if ( 'BUTTON' === e.target.tagName && e.target.classList.contains( 'al-bootcamp__accordion--toggle' ) ||
			'SPAN' === e.target.tagName && e.target.classList.contains( 'al-bootcamp__accordion--toggle-indicator' ) ) {
			e.preventDefault();

			var parentAccordionItem = e.target.closest( '.al-bootcamp__accordion--single' );
			if ( ! parentAccordionItem ) {
				return;
			}

			var toggle = parentAccordionItem.querySelector( '.al-bootcamp__accordion--toggle' );
			if ( ! toggle ) {
				return;
			}

			var ariaSelected = ( 'true' === toggle.getAttribute( 'aria-selected' ) );
			var accordionContent = parentAccordionItem.querySelector( '.al-bootcamp__accordion--content' );

			toggle.setAttribute( 'aria-selected', ! ariaSelected );
			toggle.setAttribute( 'aria-expanded', ! ariaSelected );
			accordionContent.setAttribute( 'aria-hidden', ariaSelected );

			if ( 'true' === toggle.getAttribute( 'aria-selected' ) ) {
				this.maybeLoadVideos( parentAccordionItem );
			}
		}
	},
	openFirstIncompleteAccordionPanel() {
		var accordionPanels = document.querySelectorAll( '.al-bootcamp__accordion--single' );
		var incompletePanels = [];
		accordionPanels.forEach( function( panel ) {
			if ( panel.classList.contains( '-completed' ) ) {
				// Change button text.
				var markCompleteButton = panel.querySelector('.al-bootcamp__mark-complete--toggle' );
				if ( markCompleteButton && markCompleteButton.innerHTML !== AmrLmsOverviewPageData['mark_incomplete'] ) {
					markCompleteButton.innerHTML = AmrLmsOverviewPageData['mark_incomplete'];
				};
				return;
			}
			incompletePanels.push( panel );
		});

		if ( incompletePanels.length == 0 ) {
			return;
		}

		var toggle = incompletePanels[0].querySelector('.al-bootcamp__accordion--toggle');
		var accordionContent = incompletePanels[0].querySelector( '.al-bootcamp__accordion--content' );

		if ( ! toggle || ! accordionContent ) {
			return;
		}

		toggle.setAttribute( 'aria-selected', 'true' );
		toggle.setAttribute( 'aria-expanded', 'true' );
		accordionContent.setAttribute( 'aria-hidden', 'false' );
		accordionContent.focus();

		this.maybeLoadVideos( incompletePanels[0] );
	},
	maybeLoadVideos: function( accordion ) {
		var iframes = accordion.querySelectorAll( '.al-bootcamp__embed iframe' );

		if ( ! iframes ) {
			return;
		}

		iframes.forEach( function( iframe ) {
			if ( ! iframe.dataset.src ) {
				return;
			}
			iframe.setAttribute( 'src', iframe.dataset.src );
		});
	},
	toggleBootcamp: function( e ) {
		if ( 'BUTTON' === e.target.tagName && e.target.classList.contains( 'al-bootcamp--toggle' ) ) {
			e.preventDefault();

			var divToToggle = document.querySelector( '.al-bootcamp' );
			var showBootcampButton = document.getElementById( 'al-bootcamp--show' );

			if ( divToToggle && showBootcampButton ) {
				if ( e.target.id === 'al-bootcamp--hide' ) {
					divToToggle.style.display = 'none';
					showBootcampButton.style.display = 'block';
				}

				if ( e.target.id === 'al-bootcamp--show' ) {
					divToToggle.style.display = 'block';
					showBootcampButton.style.display = 'none';
				}

				this.saveToggleBootcampState( e, divToToggle );
				scroll( 0, 0 );
			}
		}
	},
	saveToggleBootcampState: function( e, toggle ) {
		if ( ! toggle ) {
			return;
		}
		var toggleState = toggle.style.display === 'none' ? 'hide' : 'show';
		var ajaxRequest = new XMLHttpRequest();
		ajaxRequest.open('POST', window.ajaxurl, true);
		ajaxRequest.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
		ajaxRequest.onerror = function() {
			console.log( 'Ajax request failed.' );
		};
		ajaxRequest.send( 'action=save_bootcamp_toggle_state&nonce=' + e.target.dataset.nonce + '&state=' + toggleState );
	},
	markComplete: function( e ) {
			if ( 'BUTTON' === e.target.tagName && ( e.target.classList.contains( 'al-bootcamp__mark-complete--toggle' ) || e.target.classList.contains( 'al-bootcamp__mark-complete--toggle-indicator' ) ) ) {
				e.preventDefault();

				var classToToggle = e.target.closest( '.al-bootcamp__accordion--single' );
				if ( classToToggle ) {
					classToToggle.classList.contains( '-completed' ) ?
					classToToggle.classList.remove( '-completed' ) :
					classToToggle.classList.add( '-completed' );
				}

				// Change button text.
				markCompleteButton = classToToggle.querySelector( '.al-bootcamp__mark-complete--toggle' );
				AmrLmsOverviewPageData['mark_complete'] === markCompleteButton.innerHTML ?
						markCompleteButton.innerHTML = AmrLmsOverviewPageData['mark_incomplete'] :
						markCompleteButton.innerHTML = AmrLmsOverviewPageData['mark_complete'];

				this.saveMarkCompleteState( e.target, classToToggle.classList.contains( '-completed' ) );

				// Collapse the section when it is marked complete.
				if ( classToToggle.classList.contains( '-completed' ) ) {
					this.collapseAccordion( e );
					this.openFirstIncompleteAccordionPanel();
				}
			}
	},
	saveMarkCompleteState: function( section, state ) {
		var ajaxRequest = new XMLHttpRequest();
		ajaxRequest.open( 'POST', window.ajaxurl, true );
		ajaxRequest.setRequestHeader( 'Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8' );
		ajaxRequest.onerror = function() {
			console.log( 'Ajax request failed.' );
		};
		ajaxRequest.send( 'action=save_bootcamp_mark_complete_state&nonce=' + section.dataset.nonce + '&id=' + section.dataset.id + '&state=' + state );
	},
	collapseAccordion: function( e ) {
		var parentAccordionItem = e.target.closest( '.al-bootcamp__accordion--single' );
		if  ( ! parentAccordionItem ) {
			return;
		}

		var toggle = parentAccordionItem.querySelector( '.al-bootcamp__accordion--toggle' );
		if ( ! toggle ) {
			return;
		}

		// Prevent unnecessary DOM manipulation.
		if ( 'false' === toggle.getAttribute( 'aria-selected' ) ) {
			return;
		}

		var accordionContent = parentAccordionItem.querySelector( '.al-bootcamp__accordion--content' );
		toggle.setAttribute( 'aria-selected', 'false' );
		toggle.setAttribute( 'aria-expanded', 'false' );
		accordionContent.setAttribute( 'aria-hidden', 'true' );
	},
	maybeDisplayShowBootcampButton: function() {
		var showBootcampButton = document.getElementById( 'al-bootcamp--show' );
		var bootcampVisibility = document.querySelector( '.al-bootcamp' );

		if ( showBootcampButton && bootcampVisibility ) {
			bootcampVisibility.style.display === 'block' ? showBootcampButton.style.display = 'none' : showBootcampButton.style.display = 'block';
		}
	},
	searchSupportSite: function( e ) {
		if ( 'FORM' === e.target.tagName && e.target.id === 'al-overview--search-documentation-form' ) {
			e.preventDefault();

			var searchTerm = document.getElementById( 'al-overview--search-term' );
			if ( searchTerm && searchTerm.value.length > 3 ) {
				window.open( 'https://www.amrlms.com/support/docs/?s=' + searchTerm.value, '_blank' );
			}
		}
	},
	eventListeners: function() {
			document.querySelector( '.al-bootcamp' ).addEventListener( 'click', amrlms.admin.overview.toggleAccordion.bind( amrlms.admin.overview ) );
			document.querySelector( 'body' ).addEventListener( 'click', amrlms.admin.overview.toggleBootcamp.bind( amrlms.admin.overview ) );
			document.querySelector( 'body' ).addEventListener( 'click', amrlms.admin.overview.markComplete.bind( amrlms.admin.overview ) );
			document.querySelector( 'body' ).addEventListener( 'submit', amrlms.admin.overview.searchSupportSite.bind( amrlms.admin.overview ) );
	}
};

document.addEventListener( 'DOMContentLoaded', amrlms.admin.overview.eventListeners );
document.addEventListener( 'DOMContentLoaded', amrlms.admin.overview.openFirstIncompleteAccordionPanel.bind( amrlms.admin.overview ) );
document.addEventListener( 'DOMContentLoaded', amrlms.admin.overview.maybeDisplayShowBootcampButton.bind( amrlms.admin.overview ) );
