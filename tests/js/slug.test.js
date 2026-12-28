import fixtures from '../fixtures/slugs.json';
import { sanitizeTitle } from '../../src/slug';
import { collectHeadings } from '../../src/headings';

const heading = ( content, anchor ) => ( {
	name: 'core/heading',
	attributes: { content, anchor, level: 2 },
	innerBlocks: [],
} );

describe.each( Object.entries( fixtures ) )(
	'sanitizeTitle in %s',
	( locale, { accents, slugs } ) => {
		beforeAll( () => {
			window.tocguideEditor = { accents };
		} );
		afterAll( () => {
			delete window.tocguideEditor;
		} );

		it.each( Object.entries( slugs ) )(
			'matches PHP for "%s"',
			( text, slug ) => {
				expect( sanitizeTitle( text ) ).toBe( slug );
			}
		);
	}
);

describe( 'collectHeadings', () => {
	it( 'reserves custom anchors before generating slugs', () => {
		const slugs = collectHeadings( [
			heading( 'Intro' ),
			heading( 'Custom', 'intro' ),
			heading( '???' ),
		] ).map( ( { slug } ) => slug );
		expect( slugs ).toEqual( [ 'intro-2', 'intro', 'section' ] );
	} );
} );
