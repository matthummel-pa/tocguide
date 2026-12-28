import { itemMarker } from '../../src/headings';

const mark = ( n, numbering ) =>
	itemMarker( n - 1, '', { ordered: true, numbering } );

describe( 'itemMarker', () => {
	it.each( [
		[ 4, 'default', '4' ],
		[ 1, 'upper-alpha', 'A' ],
		[ 26, 'lower-alpha', 'z' ],
		[ 27, 'upper-alpha', 'AA' ],
		[ 52, 'lower-alpha', 'az' ],
		[ 53, 'upper-alpha', 'BA' ],
		[ 4, 'lower-roman', 'iv' ],
		[ 49, 'upper-roman', 'XLIX' ],
	] )( 'writes %i as %s', ( n, numbering, label ) => {
		expect( mark( n, numbering ) ).toBe( label );
	} );

	it( 'keeps bullets when the list is not numbered', () => {
		expect( itemMarker( 0, '', { numbering: 'upper-alpha' } ) ).toBe(
			'bullet'
		);
	} );
} );
