/**
 * Style editor on the settings page.
 *
 * The fields are the plugin's normal settings, so saving is a normal form post.
 * The preview frame shows a real page: WordPress renders it with the unsaved
 * settings (see TOCguide_Preview). Colors, type, and spacing are then painted
 * straight onto it, and it reloads only when the outline's HTML has to change.
 *
 * Vanilla JS, no build step required.
 */
( function () {
	'use strict';

	const text = window.tocguideEditorText || {};
	const admin = window.tocguideAdmin || {};
	const OPTION = 'tocguide_settings';
	const BLUE = '#1d5fd6';

	// Settings the starting points, undo, and "Back to saved" may change.
	const OTHER_KEYS = [
		'auto_style',
		'exclude_theme_styles',
		'auto_insert',
		'auto_ordered',
		'auto_numbering',
		'auto_hide_markers',
	];
	// Settings that paintOutline() applies without reloading the frame.
	const PAINTED = [ 'auto_style', 'auto_compact', 'focus_style' ];

	const LOOKS = {
		'built-in': {},
		blue: { design_accent_color: BLUE },
		card: {
			auto_style: 'card',
			design_accent_color: BLUE,
			design_border_radius: '16px',
			auto_ordered: '1',
		},
		quiet: {
			auto_style: 'underline',
			design_accent_color: BLUE,
			design_item_gap: '8px',
			auto_hide_markers: '1',
		},
	};

	const $ = function ( id ) {
		return document.getElementById( 'tocguide-editor-' + id );
	};

	document.addEventListener( 'DOMContentLoaded', function () {
		const form = document.querySelector( '.tocguide-admin__form' );
		const panel = document.getElementById( 'tocguide-section-design' );
		const frame = $( 'frame' );
		const sender = $( 'send' );
		if ( ! form || ! panel || ! frame || ! sender ) {
			return;
		}

		const mirrors = panel.querySelectorAll( '[data-tocguide-mirror]' );
		const ranges = panel.querySelectorAll( '[data-tocguide-range]' );
		mirrors.forEach( function ( mirror ) {
			OTHER_KEYS.push( mirror.dataset.tocguideMirror );
		} );

		const fields = function ( key ) {
			return Array.from(
				form.querySelectorAll( `[name="${ OPTION }[${ key }]"]` )
			);
		};
		const keys = Array.from(
			panel.querySelectorAll( `[name^="${ OPTION }[design_"]` )
		)
			.map( function ( field ) {
				return field.name.slice( OPTION.length + 1, -1 );
			} )
			.concat( Array.from( new Set( OTHER_KEYS ) ) );

		const read = function ( key ) {
			const list = fields( key );
			if ( list[ 0 ] && 'checkbox' === list[ 0 ].type ) {
				return list[ 0 ].checked ? '1' : '';
			}
			const field =
				list.length > 1
					? list.find( function ( option ) {
							return option.checked;
					  } )
					: list[ 0 ];
			return field ? field.value : '';
		};
		const write = function ( key, value ) {
			fields( key ).forEach( function ( field ) {
				if ( 'checkbox' === field.type ) {
					field.checked = '1' === value;
				} else if ( 'radio' === field.type ) {
					field.checked = field.value === value;
				} else if ( field.value !== value ) {
					field.value = value;
					// Lets a color field update its swatch.
					field.dispatchEvent( new Event( 'input' ) );
				}
			} );
		};
		const snapshot = function () {
			return JSON.stringify( keys.map( read ) );
		};

		/**
		 * The form as it would be posted.
		 *
		 * @return {Array<Array<string>>} Setting name and value pairs.
		 */
		const entries = function () {
			return Array.from( new FormData( form ).entries() ).filter(
				function ( entry ) {
					return entry[ 0 ].startsWith( OPTION + '[' );
				}
			);
		};
		const isPainted = function ( name ) {
			const key = name.slice( OPTION.length + 1, -1 );
			return key.startsWith( 'design_' ) || PAINTED.includes( key );
		};
		const shapeOf = function ( list ) {
			return JSON.stringify(
				list.filter( function ( entry ) {
					return ! isPainted( entry[ 0 ] );
				} )
			);
		};

		const savedEntries = entries();
		const savedForm = JSON.stringify( savedEntries );
		const saved = snapshot();
		let committed = saved;
		let past = [];
		let next = [];
		let shape = null;
		let comparing = false;
		let scroll = 0;
		let reloadTimer = 0;
		let frameTimer = 0;
		let loading = false;

		// ── Preview frame ────────────────────────────────────────────────

		const frameDocument = function () {
			try {
				const doc = frame.contentDocument;
				return doc &&
					doc.body &&
					doc.body.classList.contains( 'tocguide-previewing' )
					? doc
					: null;
			} catch {
				return null; // Blocked by the browser, or another site.
			}
		};
		const outlines = function ( doc ) {
			return doc.querySelectorAll(
				'nav.wp-block-tocguide-table-of-contents'
			);
		};
		const isSample = function () {
			return '1' === $( 'page' ).selectedOptions[ 0 ].dataset.sample;
		};

		const load = function () {
			const doc = frameDocument();
			if ( doc && ! loading ) {
				scroll = frame.contentWindow.scrollY;
			}
			loading = true;
			try {
				// A close button pressed in the preview should not stick.
				Object.keys( window.sessionStorage ).forEach( function ( key ) {
					if ( key.startsWith( 'tocguide-' ) ) {
						window.sessionStorage.removeItem( key );
					}
				} );
			} catch {
				// Storage may be blocked.
			}
			const list = comparing ? savedEntries : entries();
			shape = comparing ? null : shapeOf( list );
			sender.action = $( 'page' ).value;
			sender.replaceChildren();
			list.concat( [ [ 'tocguide_preview', text.nonce ] ] ).forEach(
				function ( entry ) {
					const input = document.createElement( 'input' );
					input.type = 'hidden';
					input.name = entry[ 0 ];
					input.value = entry[ 1 ];
					sender.append( input );
				}
			);
			sender.submit();
		};

		const paint = function () {
			const doc = frameDocument();
			if ( ! doc || comparing ) {
				return;
			}
			const own = doc.body.classList.contains( 'tocguide-preview-own' );
			outlines( doc ).forEach( function ( nav ) {
				admin.paintOutline( nav, own );
			} );
		};

		// ── Contrast ─────────────────────────────────────────────────────

		const pen = document
			.createElement( 'canvas' )
			.getContext( '2d', { willReadFrequently: true } );
		const luminance = function () {
			const rgb = Array.from( pen.getImageData( 0, 0, 1, 1 ).data )
				.slice( 0, 3 )
				.map( function ( channel ) {
					const v = channel / 255;
					return v <= 0.04045
						? v / 12.92
						: Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
				} );
			return 0.2126 * rgb[ 0 ] + 0.7152 * rgb[ 1 ] + 0.0722 * rgb[ 2 ];
		};
		const ratio = function ( element ) {
			const view = element.ownerDocument.defaultView;
			const layers = [ '#fff' ];
			for ( let node = element; node; node = node.parentElement ) {
				layers.splice(
					1,
					0,
					view.getComputedStyle( node ).backgroundColor
				);
			}
			const fill = function ( color ) {
				pen.fillStyle = color;
				pen.fillRect( 0, 0, 1, 1 );
			};
			layers.forEach( fill );
			const back = luminance();
			fill( view.getComputedStyle( element ).color );
			const front = luminance();
			return (
				( Math.max( back, front ) + 0.05 ) /
				( Math.min( back, front ) + 0.05 )
			);
		};
		const showContrast = function ( nav ) {
			const out = [];
			const add = function ( label, element ) {
				if ( element ) {
					out.push( [ label, ratio( element ) ] );
				}
			};
			const link = nav.querySelector( '.tocguide__link' );
			add(
				text.title,
				nav.querySelector(
					'.tocguide__title:not(.tocguide__visually-hidden)'
				)
			);
			if ( link ) {
				const active = link.classList.contains( 'is-active' );
				link.classList.remove( 'is-active' );
				add( text.links, link );
				if ( nav.classList.contains( 'has-scroll-spy' ) ) {
					link.classList.add( 'is-active' );
					add( text.current, link );
				}
				link.classList.toggle( 'is-active', active );
			}
			add(
				text.numbers,
				nav.querySelector(
					'.tocguide__marker:not(.tocguide__marker--bullet)'
				)
			);
			$( 'contrast' ).replaceChildren(
				text.contrast,
				...out.map( function ( item ) {
					const pass = item[ 1 ] >= 4.5;
					const span = document.createElement( 'span' );
					const result = document.createElement( 'strong' );
					result.className = pass ? 'is-pass' : 'is-low';
					result.textContent =
						( Math.floor( item[ 1 ] * 10 ) / 10 ).toFixed( 1 ) +
						' ' +
						( pass ? text.pass : text.low );
					span.append( item[ 0 ] + ' ', result );
					return span;
				} )
			);
		};

		const report = function () {
			const doc = frameDocument();
			const nav = doc && outlines( doc )[ 0 ];
			let note = '';
			if ( ! doc ) {
				note = text.failed;
			} else if ( ! nav ) {
				note = text.noOutline;
			} else if ( comparing ) {
				note = text.comparing;
			} else if (
				doc.body.classList.contains( 'tocguide-preview-own' )
			) {
				note = text.own;
			}
			if ( $( 'note' ).textContent !== note ) {
				$( 'note' ).textContent = note;
			}
			$( 'contrast' ).replaceChildren();
			if ( nav ) {
				showContrast( nav );
			}
		};

		const fit = function () {
			const hold = $( 'hold' );
			const pressed = panel.querySelector(
				'[data-tocguide-width][aria-pressed="true"]'
			);
			const width = parseInt( pressed.dataset.tocguideWidth, 10 );
			const scale = Math.min( 1, hold.clientWidth / width );
			frame.style.width = width + 'px';
			frame.style.height = hold.clientHeight / scale + 'px';
			frame.style.transform = `scale(${ scale })`;
			frame.style.left =
				Math.max( 0, ( hold.clientWidth - width * scale ) / 2 ) + 'px';
		};

		frame.addEventListener( 'load', function () {
			if ( panel.hidden ) {
				return;
			}
			const doc = frameDocument();
			if ( ! doc && ! loading ) {
				return; // The empty frame, before the first request.
			}
			loading = false;
			if ( doc ) {
				doc.body.classList.toggle(
					'is-dark',
					'true' === $( 'dark' ).getAttribute( 'aria-pressed' )
				);
				frame.contentWindow.scrollTo( 0, scroll );
				// Stay on the preview: only links within the page work.
				doc.addEventListener(
					'click',
					function ( event ) {
						const link = event.target.closest( 'a[href]' );
						if (
							link &&
							! link.getAttribute( 'href' ).startsWith( '#' )
						) {
							event.preventDefault();
						}
					},
					true
				);
				doc.addEventListener(
					'submit',
					function ( event ) {
						event.preventDefault();
					},
					true
				);
			}
			paint();
			report();
		} );

		// ── Controls ─────────────────────────────────────────────────────

		const syncControls = function () {
			mirrors.forEach( function ( mirror ) {
				const value = read( mirror.dataset.tocguideMirror );
				if ( 'checkbox' === mirror.type ) {
					mirror.checked = '1' === value;
				} else {
					mirror.value = value;
				}
			} );

			let markers = 'bullets';
			const numbering = read( 'auto_numbering' );
			if ( 'nested' === numbering ) {
				markers = 'nested';
			} else if ( read( 'auto_hide_markers' ) ) {
				markers = 'none';
			} else if ( 'default' !== numbering ) {
				markers = numbering;
			} else if ( read( 'auto_ordered' ) ) {
				markers = 'numbers';
			}
			$( 'markers' ).value = markers;

			ranges.forEach( function ( range ) {
				const field = document.getElementById(
					range.dataset.tocguideRange
				);
				const value =
					admin.normalizeLength(
						field.value,
						field.dataset.tocguideLength
					) || '';
				let number = parseFloat( value );
				if ( value.includes( 'em' ) && 'px' === range.dataset.unit ) {
					number *= 16;
				}
				range.value = isNaN( number ) ? range.dataset.base : number;
				range.setAttribute( 'aria-valuetext', value || text.builtIn );
			} );

			let note = '';
			if ( ! read( 'design_border_fill' ) ) {
				if ( 'fixed-left' === read( 'auto_insert' ) ) {
					note = text.docked;
				} else if (
					[ 'minimal', 'underline', 'card' ].includes(
						read( 'auto_style' )
					)
				) {
					note = text.noBorder;
				}
			}
			$( 'border-note' ).textContent = note;
		};

		const syncState = function () {
			const now = snapshot();
			const dirty = JSON.stringify( entries() ) !== savedForm;
			$( 'undo' ).disabled = ! past.length && now === committed;
			$( 'redo' ).disabled = ! next.length;
			$( 'revert' ).disabled = now === saved;
			$( 'state' ).textContent = dirty ? text.unsaved : text.saved;
			$( 'compare' ).setAttribute( 'aria-pressed', String( comparing ) );
		};

		/**
		 * Bring the preview and the controls in line with the form.
		 */
		const refresh = function () {
			syncControls();
			syncState();
			if ( panel.hidden ) {
				return;
			}
			if ( comparing || shapeOf( entries() ) !== shape ) {
				window.clearTimeout( reloadTimer );
				reloadTimer = window.setTimeout( load, comparing ? 0 : 200 );
				return;
			}
			if ( ! loading ) {
				paint();
				window.clearTimeout( frameTimer );
				frameTimer = window.setTimeout( report, 150 );
			}
		};

		const commit = function () {
			const now = snapshot();
			if ( now !== committed ) {
				past.push( committed );
				past = past.slice( -50 );
				next = [];
				committed = now;
			}
		};
		const restore = function ( state ) {
			JSON.parse( state ).forEach( function ( value, index ) {
				write( keys[ index ], value );
			} );
			committed = snapshot();
			comparing = false;
			// Other parts of the page listen for this.
			form.dispatchEvent( new Event( 'input' ) );
		};
		const step = function ( from, to ) {
			if ( from.length ) {
				to.push( snapshot() );
				restore( from.pop() );
			}
		};

		form.addEventListener( 'input', function () {
			comparing = false;
			refresh();
		} );
		form.addEventListener( 'change', function () {
			commit();
			refresh();
		} );

		// "input" runs before the form's own listener, which copies the settings
		// back to these controls.
		mirrors.forEach( function ( mirror ) {
			mirror.addEventListener( 'input', function () {
				const key = mirror.dataset.tocguideMirror;
				write(
					key,
					'checkbox' === mirror.type
						? ( mirror.checked && '1' ) || ''
						: mirror.value
				);
				const field = fields( key )[ 0 ];
				if ( 'checkbox' === field.type ) {
					// Shows or hides the options that depend on it.
					field.dispatchEvent( new Event( 'change' ) );
				}
				comparing = false;
			} );
		} );
		$( 'markers' ).addEventListener( 'input', function ( event ) {
			const choice = event.target.value;
			const plain = [ 'bullets', 'numbers', 'none' ].includes( choice );
			write(
				'auto_ordered',
				'bullets' === choice || 'none' === choice ? '' : '1'
			);
			write( 'auto_numbering', plain ? 'default' : choice );
			write( 'auto_hide_markers', 'none' === choice ? '1' : '' );
			comparing = false;
		} );
		ranges.forEach( function ( range ) {
			range.addEventListener( 'input', function () {
				document.getElementById( range.dataset.tocguideRange ).value =
					range.value + range.dataset.unit;
			} );
		} );

		panel.addEventListener( 'click', function ( event ) {
			const button = event.target.closest( 'button' );
			if ( ! button ) {
				return;
			}
			if ( button.dataset.tocguideLook ) {
				commit();
				const before = snapshot();
				const look = LOOKS[ button.dataset.tocguideLook ];
				keys.forEach( function ( key ) {
					if ( key.startsWith( 'design_' ) || look[ key ] ) {
						write( key, look[ key ] || '' );
					}
				} );
				write( 'auto_style', look.auto_style || 'default' );
				write( 'auto_ordered', look.auto_ordered || '' );
				write( 'auto_numbering', 'default' );
				write( 'auto_hide_markers', look.auto_hide_markers || '' );
				if ( snapshot() !== before ) {
					past.push( before );
					next = [];
				}
				restore( snapshot() );
			} else if ( button.dataset.tocguideWidth ) {
				panel
					.querySelectorAll( '[data-tocguide-width]' )
					.forEach( function ( other ) {
						other.setAttribute(
							'aria-pressed',
							String( other === button )
						);
					} );
				fit();
			}
		} );
		$( 'undo' ).addEventListener( 'click', function () {
			commit();
			step( past, next );
		} );
		$( 'redo' ).addEventListener( 'click', function () {
			step( next, past );
		} );
		$( 'revert' ).addEventListener( 'click', function () {
			commit();
			past.push( snapshot() );
			next = [];
			restore( saved );
		} );
		$( 'compare' ).addEventListener( 'click', function () {
			comparing = ! comparing;
			refresh();
		} );
		$( 'dark' ).addEventListener( 'click', function ( event ) {
			const on = 'true' !== event.target.getAttribute( 'aria-pressed' );
			event.target.setAttribute( 'aria-pressed', String( on ) );
			const doc = frameDocument();
			if ( doc ) {
				doc.body.classList.toggle( 'is-dark', on );
				report();
			}
		} );
		$( 'page' ).addEventListener( 'change', function ( event ) {
			event.stopPropagation();
			scroll = 0;
			$( 'dark' ).hidden = ! isSample();
			loading = true;
			load();
		} );

		// ── Start ────────────────────────────────────────────────────────

		const open = function () {
			if ( ! panel.hidden ) {
				fit();
				refresh();
			}
		};
		syncControls();
		syncState();
		new window.ResizeObserver( function () {
			if ( ! panel.hidden ) {
				fit();
			}
		} ).observe( $( 'hold' ) );
		document.addEventListener( 'tocguide-section', open );
		open();
	} );
} )();
