/**
 * Find the heading an outline link points to.
 *
 * Generated ids for non-Latin headings are percent-encoded text, so the raw
 * value is tried first. Decoding is a fallback, and a stray "%" in a custom
 * anchor must not throw.
 *
 * @param {HTMLElement} link Outline link with an `href` of `#id`.
 * @return {HTMLElement|null} The heading, if it is on this page.
 */
export const headingFor = ( link ) => {
	const id = ( link.getAttribute( 'href' ) || '' ).replace( /^#/, '' );
	if ( ! id ) {
		return null;
	}
	const heading = document.getElementById( id );
	if ( heading ) {
		return heading;
	}
	try {
		return document.getElementById( decodeURIComponent( id ) );
	} catch {
		return null;
	}
};
