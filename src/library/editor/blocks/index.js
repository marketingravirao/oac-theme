/**
 * Knowledge Library blocks: editor UI. Every block is rendered on the site by its PHP template
 * (inc/knowledge-library/blocks/<name>/render.php); only inner paragraphs are saved as HTML.
 */
import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, Button, Notice } from '@wordpress/components';
import { Field, MediaField, moveItem } from '../fields';

import myth from '../../../../inc/knowledge-library/blocks/myth/block.json';
import section from '../../../../inc/knowledge-library/blocks/section/block.json';
import figure from '../../../../inc/knowledge-library/blocks/figure/block.json';
import gallery from '../../../../inc/knowledge-library/blocks/gallery/block.json';
import table from '../../../../inc/knowledge-library/blocks/table/block.json';
import trio from '../../../../inc/knowledge-library/blocks/trio/block.json';
import note from '../../../../inc/knowledge-library/blocks/note/block.json';
import sources from '../../../../inc/knowledge-library/blocks/sources/block.json';
import invite from '../../../../inc/knowledge-library/blocks/invite/block.json';

const PARAGRAPHS = [ 'core/paragraph' ];
const saveNothing = () => null;
const saveInner = () => <InnerBlocks.Content />;

/** Credit fields shared by figures, gallery pictures and the science note picture. */
function CreditFields( { values, onChange } ) {
	return (
		<>
			<Field values={ values } onChange={ onChange } name="credit" label="Credit (short line under the picture)" />
			<Field values={ values } onChange={ onChange } name="creditFull" label="Full credit (enlarged view)" help="Leave empty to use the short credit." />
			<Field values={ values } onChange={ onChange } name="licence" label="Licence (e.g. CC BY-SA 3.0)" />
			<Field values={ values } onChange={ onChange } name="licenceUrl" label="Licence link" />
			<Field values={ values } onChange={ onChange } name="source" label="Source link" />
		</>
	);
}

/* ---------- Myth ---------- */
registerBlockType( myth, {
	edit( { attributes: a, setAttributes } ) {
		const props = useBlockProps( { className: 'oac-lib-edit oac-lib-edit--dark' } );
		return (
			<>
				<InspectorControls>
					<PanelBody title="Myth">
						<Field values={ a } onChange={ setAttributes } name="deva" label="Devanagari (e.g. शिशुमार)" />
						<Field values={ a } onChange={ setAttributes } name="eyebrow" label="Eyebrow" />
						<MediaField
							label="Niche figure"
							id={ a.imageId }
							url={ a.imageUrl }
							onSelect={ ( m ) => setAttributes( { imageId: m.id, imageUrl: m.url, imageAlt: a.imageAlt || m.alt } ) }
							onRemove={ () => setAttributes( { imageId: 0, imageUrl: '' } ) }
						/>
						<Field values={ a } onChange={ setAttributes } name="imageAlt" label="Figure description (alt)" type="textarea" />
						<Field values={ a } onChange={ setAttributes } name="caption" label="Caption under the niche" type="textarea" />
					</PanelBody>
					<PanelBody title="Why this figure, sources" initialOpen={ false }>
						<Field values={ a } onChange={ setAttributes } name="whyTitle" label="Box title" />
						<Field values={ a } onChange={ setAttributes } name="sources" label="Sources" type="textarea" />
						<Field values={ a } onChange={ setAttributes } name="storyLabel" label="Full story: label" />
						<Field values={ a } onChange={ setAttributes } name="storyText" label="Full story: text" type="textarea" />
						<Field values={ a } onChange={ setAttributes } name="storyUrl" label="Full story: address" help="Shown as a link only once that article is published." />
					</PanelBody>
				</InspectorControls>
				<div { ...props }>
					<p className="oac-lib-edit__eyebrow">
						{ a.deva } <em>{ a.eyebrow }</em> · Myth (opening section)
					</p>
					<RichText tagName="h2" value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder="Title, e.g. Shishumara, the Dolphin of the Sky" allowedFormats={ [ 'core/italic' ] } />
					<RichText tagName="p" className="oac-lib-edit__lead" value={ a.lead } onChange={ ( lead ) => setAttributes( { lead } ) } placeholder="Lead paragraph" allowedFormats={ [ 'core/italic', 'core/link' ] } />
					<InnerBlocks allowedBlocks={ PARAGRAPHS } template={ [ [ 'core/paragraph', { placeholder: 'The story…' } ] ] } />
					<div className="oac-lib-edit__box">
						<strong>{ a.whyTitle }</strong>
						<RichText tagName="p" value={ a.whyText } onChange={ ( whyText ) => setAttributes( { whyText } ) } placeholder="Why this figure…" allowedFormats={ [ 'core/italic', 'core/link' ] } />
					</div>
				</div>
			</>
		);
	},
	save: saveInner,
} );

/* ---------- Section ---------- */
registerBlockType( section, {
	edit( { attributes: a, setAttributes } ) {
		const props = useBlockProps( { className: 'oac-lib-edit oac-lib-edit--section' } );
		return (
			<>
				<InspectorControls>
					<PanelBody title="Section">
						<Field values={ a } onChange={ setAttributes } name="deva" label="Inscription (Devanagari word above the heading)" />
						<Field values={ a } onChange={ setAttributes } name="tocLabel" label="Short label in the contents strip" />
						<Field values={ a } onChange={ setAttributes } name="anchor" label="Anchor (address after #)" help="Leave empty to make it from the heading." />
					</PanelBody>
				</InspectorControls>
				<div { ...props }>
					<p className="oac-lib-edit__divider">✦ { a.deva || '—' } ✦</p>
					<RichText tagName="h2" value={ a.heading } onChange={ ( heading ) => setAttributes( { heading } ) } placeholder="Section heading" allowedFormats={ [ 'core/italic' ] } />
				</div>
			</>
		);
	},
	save: saveNothing,
} );

/* ---------- Figure ---------- */
registerBlockType( figure, {
	edit( { attributes: a, setAttributes } ) {
		const props = useBlockProps( { className: 'oac-lib-edit oac-lib-edit--figure' + ( a.off ? ' is-off' : '' ) } );
		let preview;
		if ( a.kind === 'diagram' ) {
			preview = <div className="oac-lib-edit__frame" dangerouslySetInnerHTML={ { __html: a.svg || '<p>Paste the SVG drawing in the sidebar.</p>' } } />;
		} else if ( a.kind === 'video' ) {
			preview = <div className="oac-lib-edit__frame">{ a.url ? <video src={ a.url } poster={ a.poster } muted controls /> : <p>Choose a video.</p> }</div>;
		} else if ( a.kind === 'slot' || ! a.url ) {
			preview = <div className="oac-lib-edit__frame oac-lib-edit__frame--slot">{ a.slotText || 'Picture to come' }</div>;
		} else {
			preview = <div className={ 'oac-lib-edit__frame oac-lib-edit__frame--' + a.frame }><img src={ a.url } alt={ a.alt } /></div>;
		}
		return (
			<>
				<InspectorControls>
					<PanelBody title="Figure">
						<Field
							values={ a }
							onChange={ setAttributes }
							name="kind"
							label="Kind"
							type="select"
							options={ [
								{ label: 'Photograph or picture', value: 'photo' },
								{ label: 'Diagram (SVG drawing on the night sky)', value: 'diagram' },
								{ label: 'Video', value: 'video' },
								{ label: 'Empty slot (picture to come)', value: 'slot' },
							] }
						/>
						{ ( a.kind === 'photo' || a.kind === 'video' ) && (
							<MediaField
								label={ a.kind === 'video' ? 'Video (MP4)' : 'Picture' }
								allowedTypes={ a.kind === 'video' ? [ 'video' ] : [ 'image' ] }
								id={ a.mediaId }
								url={ a.url }
								onSelect={ ( m ) => setAttributes( { mediaId: m.id, url: m.url, alt: a.alt || m.alt } ) }
								onRemove={ () => setAttributes( { mediaId: 0, url: '' } ) }
							/>
						) }
						{ a.kind === 'video' && (
							<MediaField label="Poster image" id={ a.posterId } url={ a.poster } onSelect={ ( m ) => setAttributes( { posterId: m.id, poster: m.url } ) } onRemove={ () => setAttributes( { posterId: 0, poster: '' } ) } />
						) }
						{ a.kind === 'photo' && (
							<>
								<Field
									values={ a }
									onChange={ setAttributes }
									name="frame"
									label="Fit in the frame"
									type="select"
									options={ [
										{ label: 'Fill the 3:2 frame (crop)', value: 'cover' },
										{ label: 'Whole picture on black', value: 'contain' },
										{ label: 'Natural height, no frame crop', value: 'natural' },
									] }
								/>
								<Field values={ a } onChange={ setAttributes } name="zoom" label="Can be enlarged (lightbox)" type="toggle" />
							</>
						) }
						{ a.kind === 'diagram' && (
							<>
								<Field values={ a } onChange={ setAttributes } name="svg" label="SVG drawing" type="textarea" rows={ 8 } />
								<Field values={ a } onChange={ setAttributes } name="label" label="Description for screen readers" />
							</>
						) }
						{ a.kind === 'slot' && <Field values={ a } onChange={ setAttributes } name="slotText" label="Slot text" /> }
						{ a.kind !== 'diagram' && <Field values={ a } onChange={ setAttributes } name="alt" label="Description (alt)" type="textarea" /> }
						<Field values={ a } onChange={ setAttributes } name="note" label="After “Fig. N ·” (e.g. Photograph · 2010)" />
						<Field values={ a } onChange={ setAttributes } name="off" label="Hide this figure (numbers close up)" type="toggle" />
					</PanelBody>
					{ a.kind !== 'diagram' && (
						<PanelBody title="Credit" initialOpen={ false }>
							<CreditFields values={ a } onChange={ setAttributes } />
						</PanelBody>
					) }
				</InspectorControls>
				<figure { ...props }>
					{ a.off && <Notice status="warning" isDismissible={ false }>Hidden on the site.</Notice> }
					{ preview }
					<small className="oac-lib-edit__label">Fig. · { a.note }</small>
					<RichText tagName="b" value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder="Figure title" allowedFormats={ [ 'core/italic' ] } />
					<RichText tagName="p" value={ a.caption } onChange={ ( caption ) => setAttributes( { caption } ) } placeholder="Caption" allowedFormats={ [ 'core/italic', 'core/link' ] } />
				</figure>
			</>
		);
	},
	save: saveNothing,
} );

/* ---------- Gallery ---------- */
const EMPTY_PICTURE = { id: 0, url: '', alt: '', caption: '', credit: '', creditFull: '', source: '', licence: '', licenceUrl: '', contain: false };

registerBlockType( gallery, {
	edit( { attributes: a, setAttributes } ) {
		const props = useBlockProps( { className: 'oac-lib-edit oac-lib-edit--gallery' + ( a.off ? ' is-off' : '' ) } );
		const items = a.items || [];
		const setItem = ( index, patch ) => setAttributes( { items: items.map( ( item, i ) => ( i === index ? { ...item, ...patch } : item ) ) } );
		return (
			<>
				<InspectorControls>
					<PanelBody title="Gallery">
						<Field values={ a } onChange={ setAttributes } name="columns" label="Columns on a computer" type="number" />
						<Field values={ a } onChange={ setAttributes } name="note" label="After “Fig. N ·”" />
						<Field values={ a } onChange={ setAttributes } name="off" label="Hide this figure" type="toggle" />
					</PanelBody>
					{ items.map( ( item, i ) => (
						<PanelBody key={ i } title={ `Picture ${ String.fromCharCode( 97 + i ) }` } initialOpen={ false }>
							<MediaField label="Picture" id={ item.id } url={ item.url } onSelect={ ( m ) => setItem( i, { id: m.id, url: m.url, alt: item.alt || m.alt } ) } />
							<Field values={ item } onChange={ ( p ) => setItem( i, p ) } name="caption" label="Caption" />
							<Field values={ item } onChange={ ( p ) => setItem( i, p ) } name="alt" label="Description (alt)" type="textarea" />
							<Field values={ item } onChange={ ( p ) => setItem( i, p ) } name="contain" label="Whole picture on black" type="toggle" />
							<CreditFields values={ item } onChange={ ( p ) => setItem( i, p ) } />
							<Button variant="secondary" onClick={ () => setAttributes( { items: moveItem( items, i, -1 ) } ) }>Move up</Button>{ ' ' }
							<Button variant="secondary" onClick={ () => setAttributes( { items: moveItem( items, i, 1 ) } ) }>Move down</Button>{ ' ' }
							<Button variant="link" isDestructive onClick={ () => setAttributes( { items: items.filter( ( x, j ) => j !== i ) } ) }>Remove</Button>
						</PanelBody>
					) ) }
					<PanelBody>
						<Button variant="primary" onClick={ () => setAttributes( { items: [ ...items, { ...EMPTY_PICTURE } ] } ) }>Add picture</Button>
					</PanelBody>
				</InspectorControls>
				<figure { ...props }>
					<ul className="oac-lib-edit__gallery" style={ { gridTemplateColumns: `repeat(${ a.columns || 2 }, 1fr)` } }>
						{ items.map( ( item, i ) => (
							<li key={ i }>
								{ item.url ? <img src={ item.url } alt={ item.alt } /> : <span>Choose a picture in the sidebar</span> }
								<small>{ String.fromCharCode( 97 + i ) } { item.caption }</small>
							</li>
						) ) }
					</ul>
					<small className="oac-lib-edit__label">Fig. · { a.note }</small>
					<RichText tagName="b" value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder="Gallery title" allowedFormats={ [ 'core/italic' ] } />
					<RichText tagName="p" value={ a.caption } onChange={ ( caption ) => setAttributes( { caption } ) } placeholder="Caption" allowedFormats={ [ 'core/italic', 'core/link' ] } />
				</figure>
			</>
		);
	},
	save: saveNothing,
} );

/* ---------- Table ---------- */
registerBlockType( table, {
	edit( { attributes: a, setAttributes } ) {
		const props = useBlockProps( { className: 'oac-lib-edit oac-lib-edit--table' } );
		return (
			<>
				<InspectorControls>
					<PanelBody title="Table">
						<Field values={ a } onChange={ setAttributes } name="label" label="Label (small capitals)" />
						<Field values={ a } onChange={ setAttributes } name="note" label="Note under the table" type="textarea" />
						<Field values={ a } onChange={ setAttributes } name="html" label="Table HTML" type="textarea" rows={ 12 } help="A <table> with <thead> and <tbody>. Give each body cell data-l=&quot;Column name&quot; for the phone layout." />
					</PanelBody>
				</InspectorControls>
				<figure { ...props }>
					<small className="oac-lib-edit__label">{ a.label }</small>
					<RichText tagName="b" value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder="Table title" allowedFormats={ [ 'core/italic' ] } />
					<div className="oac-lib-edit__table" dangerouslySetInnerHTML={ { __html: a.html || '<p>Paste the table in the sidebar.</p>' } } />
				</figure>
			</>
		);
	},
	save: saveNothing,
} );

/* ---------- Three tablets ---------- */
registerBlockType( trio, {
	edit( { attributes: a, setAttributes } ) {
		const props = useBlockProps( { className: 'oac-lib-edit oac-lib-edit--trio' } );
		const items = a.items && a.items.length ? a.items : [ {}, {}, {} ];
		const setItem = ( index, patch ) => setAttributes( { items: items.map( ( item, i ) => ( i === index ? { ...item, ...patch } : item ) ) } );
		return (
			<>
				<InspectorControls>
					<PanelBody title="Three tablets">
						<Field values={ a } onChange={ setAttributes } name="label" label="Label" />
						<Field values={ a } onChange={ setAttributes } name="note" label="Note" type="textarea" />
					</PanelBody>
					{ items.map( ( item, i ) => (
						<PanelBody key={ i } title={ `Tablet ${ i + 1 }` } initialOpen={ false }>
							<Field values={ item } onChange={ ( p ) => setItem( i, p ) } name="question" label="Question" />
							<Field values={ item } onChange={ ( p ) => setItem( i, p ) } name="deva" label="Devanagari" />
							<Field values={ item } onChange={ ( p ) => setItem( i, p ) } name="name" label="Name" />
							<Field values={ item } onChange={ ( p ) => setItem( i, p ) } name="gloss" label="Meaning" />
						</PanelBody>
					) ) }
				</InspectorControls>
				<aside { ...props }>
					<small className="oac-lib-edit__label">{ a.label }</small>
					<RichText tagName="h4" value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder="Title" />
					<ol className="oac-lib-edit__trio">
						{ items.map( ( item, i ) => (
							<li key={ i }>
								<small>{ item.question }</small>
								<strong>{ item.deva }</strong>
								<span>{ item.name }</span>
								<em>{ item.gloss }</em>
							</li>
						) ) }
					</ol>
				</aside>
			</>
		);
	},
	save: saveNothing,
} );

/* ---------- Science note ---------- */
registerBlockType( note, {
	edit( { attributes: a, setAttributes } ) {
		const props = useBlockProps( { className: 'oac-lib-edit oac-lib-edit--dark oac-lib-edit--note' } );
		return (
			<>
				<InspectorControls>
					<PanelBody title="Science note">
						<Field values={ a } onChange={ setAttributes } name="deva" label="Devanagari" />
						<Field values={ a } onChange={ setAttributes } name="label" label="Label" />
						<Field values={ a } onChange={ setAttributes } name="sources" label="Sources" type="textarea" />
					</PanelBody>
					<PanelBody title="Picture" initialOpen={ false }>
						<MediaField
							label="Picture (optional)"
							id={ a.imageId }
							url={ a.imageUrl }
							onSelect={ ( m ) => setAttributes( { imageId: m.id, imageUrl: m.url, imageAlt: a.imageAlt || m.alt } ) }
							onRemove={ () => setAttributes( { imageId: 0, imageUrl: '' } ) }
						/>
						<Field values={ a } onChange={ setAttributes } name="imageAlt" label="Description (alt)" type="textarea" />
						<Field values={ a } onChange={ setAttributes } name="imageCaption" label="Caption" type="textarea" />
						<Field values={ a } onChange={ setAttributes } name="imageNatural" label="Show the whole picture (natural height, no 3:2 crop)" type="toggle" />
						<CreditFields values={ a } onChange={ setAttributes } />
					</PanelBody>
				</InspectorControls>
				<aside { ...props }>
					<p className="oac-lib-edit__eyebrow">
						{ a.deva } · { a.label }
					</p>
					<RichText tagName="h4" value={ a.title } onChange={ ( title ) => setAttributes( { title } ) } placeholder="Title" allowedFormats={ [ 'core/italic' ] } />
					{ a.imageUrl && <img className="oac-lib-edit__note-image" src={ a.imageUrl } alt={ a.imageAlt } /> }
					<InnerBlocks allowedBlocks={ PARAGRAPHS } template={ [ [ 'core/paragraph', { placeholder: 'The explanation…' } ] ] } />
				</aside>
			</>
		);
	},
	save: saveInner,
} );

/* ---------- Sources ---------- */
registerBlockType( sources, {
	edit( { attributes: a, setAttributes } ) {
		const props = useBlockProps( { className: 'oac-lib-edit oac-lib-edit--sources' } );
		return (
			<>
				<InspectorControls>
					<PanelBody title="Sources">
						<Field values={ a } onChange={ setAttributes } name="title" label="Title" />
						<Field values={ a } onChange={ setAttributes } name="footnoted" label="Full references (smaller type)" type="toggle" />
					</PanelBody>
				</InspectorControls>
				<div { ...props }>
					<h3>{ a.title }</h3>
					<InnerBlocks allowedBlocks={ [ 'core/list' ] } template={ [ [ 'core/list' ] ] } />
				</div>
			</>
		);
	},
	save: saveInner,
} );

/* ---------- Invitation ---------- */
registerBlockType( invite, {
	edit( { attributes: a, setAttributes } ) {
		const props = useBlockProps( { className: 'oac-lib-edit oac-lib-edit--dark oac-lib-edit--invite' } );
		return (
			<>
				<InspectorControls>
					<PanelBody title="Invitation">
						<Field values={ a } onChange={ setAttributes } name="deva" label="Devanagari" />
						<Field values={ a } onChange={ setAttributes } name="note" label="Small line" />
						<Field values={ a } onChange={ setAttributes } name="buttonLabel" label="Button label" help="Empty: “Enrol in <the article’s course>”." />
						<Field values={ a } onChange={ setAttributes } name="buttonUrl" label="Button address" help="Empty: the course page, #enrol." />
						<Field values={ a } onChange={ setAttributes } name="linkLabel" label="Second link label" />
						<Field values={ a } onChange={ setAttributes } name="linkUrl" label="Second link address" />
					</PanelBody>
				</InspectorControls>
				<aside { ...props }>
					<p className="oac-lib-edit__eyebrow">{ a.deva } · Invitation to enrol</p>
					<RichText tagName="p" className="oac-lib-edit__lead" value={ a.line } onChange={ ( line ) => setAttributes( { line } ) } placeholder="One inviting sentence" allowedFormats={ [ 'core/italic' ] } />
					<p>{ a.note }</p>
				</aside>
			</>
		);
	},
	save: saveNothing,
} );
