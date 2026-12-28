import { sanitizeTitle } from './slug';

/**
 * Collect core/heading blocks in document order for the editor preview.
 *
 * @param {Array} blocks Parsed editor blocks.
 * @return {Array} Heading objects in document order.
 */
export function collectHeadings( blocks ) {
	const headings = [];
	const used = {};

	const uniqueSlug = ( text ) => {
		const base = sanitizeTitle( text ) || 'section';
		let slug = base;
		let i = 2;
		while ( used[ slug ] ) {
			slug = `${ base }-${ i }`;
			i += 1;
		}
		used[ slug ] = true;
		return slug;
	};

	const skip = ( block ) => {
		const extra = ( block?.attributes?.className || '' ).toLowerCase();
		return extra.includes( 'no-toc' ) || extra.includes( 'tocguide-skip' );
	};

	const walk = ( inner ) => {
		( inner || [] ).forEach( ( block ) => {
			if ( block.name === 'core/heading' && ! skip( block ) ) {
				const raw = block.attributes?.content || '';
				const text = String( raw )
					.replace( /<[^>]+>/g, '' )
					.replace( /&nbsp;/g, ' ' )
					.trim();
				if ( text ) {
					const level = block.attributes?.level || 2;
					const slug = String( block.attributes?.anchor || '' );
					if ( slug ) {
						used[ slug ] = true;
					}
					headings.push( { level, text, slug } );
				}
			}
			if ( block.innerBlocks?.length ) {
				walk( block.innerBlocks );
			}
		} );
	};

	walk( blocks );

	// Custom anchors are all known now, so generated slugs can avoid them.
	return headings.map( ( heading ) => ( {
		...heading,
		slug: heading.slug || uniqueSlug( heading.text ),
	} ) );
}

/**
 * Keep selected levels and collapse them to sequential depths.
 *
 * @param {Array} headings Collected heading objects.
 * @param {Array} levels   Heading levels to keep (e.g. [ 2, 3 ]).
 * @return {Array} Filtered headings with normalized sequential depths.
 */
export function filterAndNormalize( headings, levels ) {
	const filtered = headings.filter( ( heading ) =>
		levels.includes( heading.level )
	);
	const present = [
		...new Set( filtered.map( ( heading ) => heading.level ) ),
	].sort( ( a, b ) => a - b );
	const map = {};
	present.forEach( ( level, index ) => {
		map[ level ] = index + 1;
	} );
	return filtered.map( ( heading ) => ( {
		...heading,
		level: map[ heading.level ],
	} ) );
}

const ROMAN = [
	[ 'M', 1000 ],
	[ 'CM', 900 ],
	[ 'D', 500 ],
	[ 'CD', 400 ],
	[ 'C', 100 ],
	[ 'XC', 90 ],
	[ 'L', 50 ],
	[ 'XL', 40 ],
	[ 'X', 10 ],
	[ 'IX', 9 ],
	[ 'V', 5 ],
	[ 'IV', 4 ],
	[ 'I', 1 ],
];

/**
 * Write a count as a number, letter, or Roman numeral, as PHP does.
 *
 * @param {number} count  Count, starting at 1.
 * @param {string} format Numbering attribute.
 * @return {string} Label.
 */
function formatCount( count, format ) {
	let label = '';
	if ( format.endsWith( '-alpha' ) ) {
		// A to Z, then AA, AB, and so on.
		for ( let n = count; n > 0; n = Math.floor( ( n - 1 ) / 26 ) ) {
			label = String.fromCharCode( 65 + ( ( n - 1 ) % 26 ) ) + label;
		}
	} else if ( format.endsWith( '-roman' ) ) {
		let rest = count;
		ROMAN.forEach( ( [ numeral, value ] ) => {
			label += numeral.repeat( Math.floor( rest / value ) );
			rest %= value;
		} );
	} else {
		return String( count );
	}
	return format.startsWith( 'lower' ) ? label.toLowerCase() : label;
}

/**
 * Marker label for one row in a nested preview list.
 *
 * @param {number}  index               Zero-based index among siblings.
 * @param {string}  parentMarker        Parent nested label, or ''.
 * @param {Object}  options
 * @param {boolean} options.ordered
 * @param {string}  options.numbering
 * @param {boolean} options.hideMarkers
 * @return {string} Empty, "bullet", or a label such as "1.2", "B", or "iv".
 */
export function itemMarker( index, parentMarker, options ) {
	const ordered = !! options.ordered;
	const numbering = options.numbering || 'default';
	const hideMarkers = !! options.hideMarkers;
	const nested = ordered && numbering === 'nested';
	if ( hideMarkers && ! nested ) {
		return '';
	}
	if ( ! ordered ) {
		return 'bullet';
	}
	const n = formatCount( index + 1, numbering );
	if ( nested && parentMarker ) {
		return `${ parentMarker }.${ n }`;
	}
	return n;
}
