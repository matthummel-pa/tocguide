/**
 * The same slug PHP's sanitize_title() makes, so notes written in the editor
 * match the heading on the published page. Both are tested against
 * tests/fixtures/slugs.json.
 */

/**
 * Accent map from WordPress itself, because it depends on the site language:
 * "ü" becomes "ue" on a German site and "u" elsewhere.
 *
 * @return {Object<string, string>} Accented text to plain text.
 */
const accents = () =>
	( typeof window !== 'undefined' && window.tocguideEditor?.accents ) || {};

/**
 * @param {string} text Text in NFC form.
 * @return {string} Text without accents.
 */
const removeAccents = ( text ) => {
	const map = accents();
	// Catalan is the only language with a rule for more than one character.
	const start = map[ 'l·l' ] ? text.replaceAll( 'l·l', map[ 'l·l' ] ) : text;
	return Array.from(
		start,
		( character ) => map[ character ] ?? character
	).join( '' );
};

// Characters sanitize_title_with_dashes() drops, and those it turns into "-".
const DROPPED =
	/[\u00a1\u00a9\u00ab\u00ad\u00ae\u00b0\u00b4\u00bb\u00bf\u02ca\u2018-\u201f\u2022\u2026\u2039\u203a\u2122\u200b-\u200f\u202a-\u202e\ufeff\ufffc]|\u0300|\u0301|\u0304|\u030c|\u0341/g;
const DASHED = /[\u00a0\u2000-\u200a\u2011\u2013\u2014\u2028\u2029\u202f/]/g;

const MAX_LENGTH = 200;

/**
 * Percent-encode non-ASCII characters, stopping before the length limit.
 *
 * @param {string} text Text to encode.
 * @return {string} ASCII text.
 */
const encode = ( text ) => {
	let out = '';
	for ( const character of text ) {
		const next =
			character.charCodeAt( 0 ) < 128
				? character
				: encodeURIComponent( character ).toLowerCase();
		if ( out.length + next.length > MAX_LENGTH ) {
			break;
		}
		out += next;
	}
	return out;
};

/**
 * @param {string} text Heading text. HTML entities are allowed.
 * @return {string} Slug, or '' when nothing usable is left.
 */
export const sanitizeTitle = ( text ) =>
	encode(
		removeAccents( String( text ).normalize( 'NFC' ) )
			.replace( /%(?![a-f0-9]{2})/gi, '' )
			.toLowerCase()
	)
		.replace( /%[a-f0-9]{2}(?:%[a-f0-9]{2})*/g, ( octets ) => {
			try {
				return encodeURIComponent(
					decodeURIComponent( octets )
						.replace( DROPPED, '' )
						.replace( DASHED, '-' )
						.replace( /\u00d7/g, 'x' )
				).toLowerCase();
			} catch {
				return octets;
			}
		} )
		.replace( /&(?:nbsp|ndash|mdash|#8209|#160|#8211|#8212);|\//g, '-' )
		.replace( /&.+?;/g, '' )
		.replace( /\./g, '-' )
		.replace( /[^%a-z0-9 _-]/g, '' )
		.replace( /\s+/g, '-' )
		.replace( /-+/g, '-' )
		.replace( /^-|-$/g, '' );
