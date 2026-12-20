/**
 * Slide-in menu for phones and tablets.
 */
( function () {
	var toggle = document.querySelector( '.pt-menu-toggle' );
	var nav = document.getElementById( 'pt-nav' );
	var backdrop = document.querySelector( '.pt-nav-backdrop' );
	if ( ! toggle || ! nav ) {
		return;
	}
	if ( backdrop ) {
		backdrop.hidden = false;
	}

	function isDrawer() {
		return window.getComputedStyle( toggle ).display !== 'none';
	}

	function focusables() {
		return Array.prototype.slice.call( nav.querySelectorAll( 'a[href], button:not([disabled])' ) );
	}

	function setOpen( open, returnFocus ) {
		nav.classList.toggle( 'is-open', open );
		if ( backdrop ) {
			backdrop.classList.toggle( 'is-open', open );
		}
		document.body.classList.toggle( 'pt-menu-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		sync();
		if ( open ) {
			var first = nav.querySelector( '.pt-menu-close' ) || focusables()[ 0 ];
			if ( first ) {
				first.focus();
			}
		} else if ( returnFocus ) {
			toggle.focus();
		}
	}

	// Keep the closed drawer out of the tab order and screen readers.
	function sync() {
		var hide = isDrawer() && ! nav.classList.contains( 'is-open' );
		if ( 'inert' in nav ) {
			nav.inert = hide;
		}
		if ( hide ) {
			nav.setAttribute( 'aria-hidden', 'true' );
		} else {
			nav.removeAttribute( 'aria-hidden' );
		}
		if ( ! isDrawer() && nav.classList.contains( 'is-open' ) ) {
			setOpen( false, false );
		}
	}

	toggle.addEventListener( 'click', function () {
		setOpen( ! nav.classList.contains( 'is-open' ), true );
	} );

	document.querySelectorAll( '[data-pt-close]' ).forEach( function ( el ) {
		el.addEventListener( 'click', function () {
			setOpen( false, true );
		} );
	} );

	nav.addEventListener( 'click', function ( e ) {
		if ( e.target.closest( 'a[href]' ) && isDrawer() ) {
			setOpen( false, false );
		}
	} );

	document.addEventListener( 'keydown', function ( e ) {
		if ( ! nav.classList.contains( 'is-open' ) ) {
			return;
		}
		if ( 'Escape' === e.key ) {
			setOpen( false, true );
			return;
		}
		if ( 'Tab' === e.key ) {
			var items = focusables();
			var first = items[ 0 ];
			var last = items[ items.length - 1 ];
			if ( e.shiftKey && document.activeElement === first ) {
				e.preventDefault();
				last.focus();
			} else if ( ! e.shiftKey && document.activeElement === last ) {
				e.preventDefault();
				first.focus();
			}
		}
	} );

	window.addEventListener( 'resize', sync );
	sync();
} )();
