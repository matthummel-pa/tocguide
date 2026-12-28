/**
 * TOCguide docs site: copy buttons and the "you are here" marker in the
 * documentation outline. Every page reads fine without it.
 */
( function () {
	const status = document.createElement( 'div' );
	status.setAttribute( 'role', 'status' );
	status.style.cssText =
		'position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)';
	document.body.append( status );

	// The clipboard API needs a secure context, so skip the buttons without it.
	if ( navigator.clipboard ) {
		document.querySelectorAll( 'pre' ).forEach( ( pre ) => {
			const box = document.createElement( 'div' );
			box.className = 'code';
			pre.replaceWith( box );

			const button = document.createElement( 'button' );
			button.type = 'button';
			button.className = 'copy';
			button.textContent = 'Copy';
			button.setAttribute( 'aria-label', 'Copy code' );
			box.append( pre, button );

			button.addEventListener( 'click', async () => {
				let message = 'Copied';
				try {
					await navigator.clipboard.writeText(
						pre.textContent.trim()
					);
				} catch {
					message = 'Press Ctrl+C';
					pre.ownerDocument.defaultView
						.getSelection()
						.selectAllChildren( pre );
				}
				button.textContent = message;
				status.textContent = message;
				setTimeout( () => {
					button.textContent = 'Copy';
					status.textContent = '';
				}, 2000 );
			} );
		} );
	}

	const toc = document.querySelector( '.toc details' );
	if ( ! toc ) {
		return;
	}

	// The outline is open beside the text and folded above it on small screens.
	const small = window.matchMedia( '(max-width: 960px)' );
	const fold = () => {
		toc.open = ! small.matches;
	};
	fold();
	small.addEventListener( 'change', fold );
	toc.addEventListener( 'click', ( event ) => {
		if ( small.matches && event.target.closest( 'a' ) ) {
			toc.open = false;
		}
	} );

	const links = new Map();
	toc.querySelectorAll( 'a' ).forEach( ( link ) => {
		const target = document.getElementById( link.hash.slice( 1 ) );
		if ( target ) {
			links.set( target, link );
		}
	} );

	let current;
	const mark = () => {
		let next;
		links.forEach( ( link, target ) => {
			if ( target.getBoundingClientRect().top < 140 ) {
				next = link;
			}
		} );
		if ( next === current ) {
			return;
		}
		if ( current ) {
			current.removeAttribute( 'aria-current' );
		}
		if ( next ) {
			next.setAttribute( 'aria-current', 'location' );
		}
		current = next;
	};
	const observer = new window.IntersectionObserver( mark, {
		rootMargin: '-139px 0px 0px 0px',
	} );
	links.forEach( ( link, target ) => observer.observe( target ) );
	mark();
} )();
