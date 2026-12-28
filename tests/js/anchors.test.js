import { headingFor } from '../../src/anchors';

const reach = ( id, href ) => {
	document.body.innerHTML = '<h2></h2><a></a>';
	document.querySelector( 'h2' ).id = id;
	const link = document.querySelector( 'a' );
	link.setAttribute( 'href', href );
	return headingFor( link ) === document.querySelector( 'h2' );
};

describe( 'headingFor', () => {
	it.each( [
		[ 'plain id', 'alpha', '#alpha' ],
		[ 'encoded id', '%e6%97%a5', '#%e6%97%a5' ],
		[ 'decoded id', '日', '#%e6%97%a5' ],
		[ 'stray percent sign', '50%off', '#50%off' ],
	] )( 'finds a heading with a %s', ( label, id, href ) => {
		expect( reach( id, href ) ).toBe( true );
	} );

	it( 'returns null instead of throwing when nothing matches', () => {
		expect( reach( 'other', '#50%off' ) ).toBe( false );
	} );
} );
