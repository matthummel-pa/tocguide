/**
 * Registers the Table of Contents block from block.json metadata.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-registration/
 * @see https://developer.wordpress.org/block-editor/getting-started/fundamentals/block-json/
 */
import { registerBlockType } from '@wordpress/blocks';
import { SVG, Path, Rect, Circle } from '@wordpress/primitives';

import './style.scss';
import './editor.scss';

import Edit from './edit';
import save from './save';
import metadata from './block.json';

const icon = (
	<SVG xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
		<Rect x="2" y="2" width="20" height="20" rx="4.5" fill="#a3e635" />
		<Path
			d="M6 7.6h12M10.4 7.6v5a3.8 3.8 0 0 0 3.8 3.8h2"
			fill="none"
			stroke="#081527"
			strokeWidth="3.1"
			strokeLinecap="round"
			strokeLinejoin="round"
		/>
		<Circle cx="16.8" cy="16.4" r="2.7" fill="#1650b8" />
		<Circle cx="16.8" cy="16.4" r="1" fill="#ffffff" />
	</SVG>
);

registerBlockType( metadata, {
	icon,
	edit: Edit,
	save,
} );
