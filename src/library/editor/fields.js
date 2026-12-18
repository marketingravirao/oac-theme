/**
 * Small field helpers shared by the Library blocks and the sidebar panel.
 */
import {
	TextControl,
	TextareaControl,
	ToggleControl,
	SelectControl,
	Button,
	BaseControl,
} from '@wordpress/components';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';

/** A text, textarea, toggle or select bound to one key of an object (block attributes or post meta). */
export function Field( { values, onChange, name, label, type = 'text', options, help, rows } ) {
	const value = values[ name ];
	const set = ( next ) => onChange( { [ name ]: next } );
	if ( type === 'toggle' ) {
		return <ToggleControl __nextHasNoMarginBottom label={ label } help={ help } checked={ !! value } onChange={ set } />;
	}
	if ( type === 'select' ) {
		return <SelectControl __nextHasNoMarginBottom __next40pxDefaultSize label={ label } help={ help } value={ value } options={ options } onChange={ set } />;
	}
	if ( type === 'textarea' ) {
		return <TextareaControl __nextHasNoMarginBottom label={ label } help={ help } value={ value || '' } rows={ rows || 3 } onChange={ set } />;
	}
	if ( type === 'number' ) {
		return <TextControl __nextHasNoMarginBottom __next40pxDefaultSize type="number" label={ label } help={ help } value={ value || '' } onChange={ ( v ) => set( parseInt( v, 10 ) || 0 ) } />;
	}
	return <TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ label } help={ help } value={ value || '' } onChange={ set } />;
}

/** Pick or replace a file from the Media Library. Calls onSelect( { id, url, alt } ). */
export function MediaField( { label, id, url, onSelect, onRemove, allowedTypes = [ 'image' ], help } ) {
	return (
		<BaseControl __nextHasNoMarginBottom label={ label } help={ help }>
			<div className="oac-lib-media">
				{ url && allowedTypes.includes( 'image' ) && <img src={ url } alt="" /> }
				{ url && ! allowedTypes.includes( 'image' ) && <code>{ url.split( '/' ).pop() }</code> }
				<MediaUploadCheck>
					<MediaUpload
						allowedTypes={ allowedTypes }
						value={ id }
						onSelect={ ( media ) => onSelect( { id: media.id, url: media.url, alt: media.alt || '' } ) }
						render={ ( { open } ) => (
							<Button variant="secondary" onClick={ open }>
								{ url ? 'Replace' : 'Choose' }
							</Button>
						) }
					/>
				</MediaUploadCheck>
				{ url && onRemove && (
					<Button variant="link" isDestructive onClick={ onRemove }>
						Remove
					</Button>
				) }
			</div>
		</BaseControl>
	);
}

/** Moves an item of a list up or down, or removes it. */
export function moveItem( list, index, step ) {
	const next = [ ...list ];
	const target = index + step;
	if ( target < 0 || target >= next.length ) {
		return next;
	}
	[ next[ index ], next[ target ] ] = [ next[ target ], next[ index ] ];
	return next;
}
