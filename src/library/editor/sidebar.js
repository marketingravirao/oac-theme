/**
 * “Library article” panels in the document sidebar: card and access, page header, course and
 * related articles, search engines. All values are post meta registered in content-model.php.
 */
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { useSelect } from '@wordpress/data';
import { useEntityProp, store as coreStore } from '@wordpress/core-data';
import { store as editorStore } from '@wordpress/editor';
import { FormTokenField, Button, BaseControl } from '@wordpress/components';
import { Field, MediaField, moveItem } from './fields';

const TYPE = 'library_article';

function useMeta() {
	const [ meta, setMeta ] = useEntityProp( 'postType', TYPE, 'meta' );
	return [ meta || {}, ( patch ) => setMeta( { ...meta, ...patch } ) ];
}

function useMediaUrl( id ) {
	return useSelect( ( select ) => ( id ? select( coreStore ).getMedia( id )?.source_url : '' ), [ id ] );
}

/** Pick Library articles by title (drafts included: they show without a link until published). */
function ArticlePicker( { label, ids, onChange, help } ) {
	const currentId = useSelect( ( select ) => select( editorStore ).getCurrentPostId(), [] );
	const articles = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', TYPE, {
				per_page: -1,
				status: [ 'publish', 'draft', 'pending', 'future', 'private' ],
				_fields: 'id,title,status',
				orderby: 'title',
				order: 'asc',
			} ) || [],
		[]
	);
	const name = ( a ) => ( a.title?.raw || a.title?.rendered || `#${ a.id }` ) + ( a.status === 'publish' ? '' : ` (${ a.status })` );
	const byId = Object.fromEntries( articles.map( ( a ) => [ a.id, a ] ) );
	const byName = Object.fromEntries( articles.map( ( a ) => [ name( a ), a.id ] ) );
	return (
		<FormTokenField
			__nextHasNoMarginBottom
			__next40pxDefaultSize
			label={ label }
			value={ ( ids || [] ).map( ( id ) => ( byId[ id ] ? name( byId[ id ] ) : `#${ id }` ) ) }
			suggestions={ articles.filter( ( a ) => a.id !== currentId ).map( name ) }
			onChange={ ( tokens ) => onChange( tokens.map( ( t ) => byName[ t ] || parseInt( String( t ).replace( '#', '' ), 10 ) ).filter( Boolean ) ) }
			__experimentalShowHowTo={ false }
			help={ help }
		/>
	);
}

function StarLabels( { labels, onChange } ) {
	const list = labels || [];
	const set = ( i, patch ) => onChange( list.map( ( l, j ) => ( j === i ? { ...l, ...patch } : l ) ) );
	return (
		<BaseControl __nextHasNoMarginBottom label="Star labels on the photograph">
			{ list.map( ( l, i ) => (
				<div key={ i } className="oac-lib-labels">
					<Field values={ l } onChange={ ( p ) => set( i, p ) } name="deva" label="Devanagari" />
					<Field values={ l } onChange={ ( p ) => set( i, p ) } name="text" label="Name" />
					<Field values={ l } onChange={ ( p ) => set( i, p ) } name="left" label="From the left (e.g. 48%)" />
					<Field values={ l } onChange={ ( p ) => set( i, p ) } name="top" label="From the top (e.g. 15%)" />
					<Button variant="secondary" onClick={ () => onChange( moveItem( list, i, -1 ) ) }>Up</Button>{ ' ' }
					<Button variant="link" isDestructive onClick={ () => onChange( list.filter( ( x, j ) => j !== i ) ) }>Remove</Button>
				</div>
			) ) }
			<Button variant="secondary" onClick={ () => onChange( [ ...list, { deva: '', text: '', left: '50%', top: '50%' } ] ) }>Add label</Button>
		</BaseControl>
	);
}

function LibraryPanels() {
	const postType = useSelect( ( select ) => select( editorStore ).getCurrentPostType(), [] );
	const [ meta, setMeta ] = useMeta();
	const nicheUrl = useMediaUrl( meta.lib_niche );
	const headerUrl = useMediaUrl( meta.lib_header_image );
	if ( postType !== TYPE ) {
		return null;
	}
	const f = { values: meta, onChange: setMeta };
	return (
		<>
			<PluginDocumentSettingPanel name="oac-library-card" title="Library: article and card">
				<Field { ...f } name="lib_subtitle" label="Subtitle (after the title)" />
				<Field { ...f } name="lib_card_title" label="Card title on the Library home (empty: the article title)" />
				<Field { ...f } name="lib_title_deva" label="Title in Devanagari" />
				<Field { ...f } name="lib_lead" label="Lead under the title" type="textarea" rows={ 4 } />
				<Field
					{ ...f }
					name="lib_access"
					label="Access"
					type="select"
					options={ [
						{ label: 'Included with the course (students of its course read it in full)', value: 'course' },
						{ label: 'Free to read', value: 'free' },
					] }
					help="The courses are chosen in the Courses panel."
				/>
				<Field { ...f } name="lib_featured" label="Featured on the Library home" type="toggle" />
				<MediaField label="Niche figure (cards, Read Next)" id={ meta.lib_niche } url={ nicheUrl } onSelect={ ( m ) => setMeta( { lib_niche: m.id } ) } onRemove={ () => setMeta( { lib_niche: 0 } ) } />
				<Field
					{ ...f }
					name="lib_niche_shape"
					label="Figure frame in Read Next"
					type="select"
					options={ [
						{ label: 'Arch (homepage figure)', value: 'arch' },
						{ label: 'Square (nakshatra illustration)', value: 'square' },
					] }
				/>
				<Field { ...f } name="lib_keywords" label="Search words" help="Extra words the catalogue search should find (key terms are included automatically)." />
				<Field { ...f } name="lib_read_minutes" label="Minutes to read" type="number" help="0 = counted from the text." />
				<Field { ...f } name="lib_story_source" label="Story card: source line" help="For Myths & Sacred Stories, e.g. From the Bhagavata Purana." />
				<Field { ...f } name="lib_story_text" label="Story card: text" type="textarea" />
			</PluginDocumentSettingPanel>

			<PluginDocumentSettingPanel name="oac-library-header" title="Library: page header">
				<Field
					{ ...f }
					name="lib_header"
					label="Arched window"
					type="select"
					options={ [
						{ label: 'Night sky', value: 'sky' },
						{ label: 'Diagram on the night sky (SVG)', value: 'diagram' },
						{ label: 'Photograph', value: 'photo' },
					] }
				/>
				{ meta.lib_header === 'diagram' && <Field { ...f } name="lib_header_svg" label="SVG drawing (440 × 560)" type="textarea" rows={ 6 } /> }
				{ meta.lib_header !== 'photo' && <Field { ...f } name="lib_header_position" label="Sky position (e.g. 42% 40%)" /> }
				{ meta.lib_header === 'photo' && (
					<>
						<MediaField label="Photograph" id={ meta.lib_header_image } url={ headerUrl } onSelect={ ( m ) => setMeta( { lib_header_image: m.id } ) } onRemove={ () => setMeta( { lib_header_image: 0 } ) } />
						<Field { ...f } name="lib_header_image_position" label="Photo position (e.g. 50% 56%)" />
						<StarLabels labels={ meta.lib_header_labels } onChange={ ( v ) => setMeta( { lib_header_labels: v } ) } />
						<Field { ...f } name="lib_header_credit" label="Photo credit (links allowed)" />
					</>
				) }
				<Field { ...f } name="lib_header_label" label="Window description (screen readers)" />
				<Field { ...f } name="lib_plaque_deva" label="Plaque: Devanagari" />
				<Field { ...f } name="lib_plaque_text" label="Plaque: meaning" />
			</PluginDocumentSettingPanel>

			<PluginDocumentSettingPanel name="oac-library-course" title="Library: course and related">
				<Field { ...f } name="lib_course_intro" label="“Where It Is Studied” introduction" type="textarea" />
				<Field { ...f } name="lib_lessons" label="Lessons to highlight (e.g. 1-3, 5)" />
				<Field { ...f } name="lib_terms_intro" label="Key Terms introduction" type="textarea" help="The key terms themselves are chosen in the Key Terms panel, in order." />
				<ArticlePicker label="Read Next (niches)" ids={ meta.lib_related } onChange={ ( v ) => setMeta( { lib_related: v } ) } help="Unpublished articles show without a link." />
				<Field { ...f } name="lib_related_intro" label="Read Next introduction" />
				<ArticlePicker label="Also in the Library" ids={ meta.lib_also } onChange={ ( v ) => setMeta( { lib_also: v } ) } />
			</PluginDocumentSettingPanel>

			<PluginDocumentSettingPanel name="oac-library-seo" title="Library: search engines">
				<Field { ...f } name="lib_seo_title" label="Title tag" help="Empty: “Title: Subtitle”." />
				<Field { ...f } name="lib_seo_description" label="Meta description" type="textarea" help="Empty: the excerpt. The featured image is the sharing image." />
			</PluginDocumentSettingPanel>
		</>
	);
}

registerPlugin( 'oac-library-panels', { render: LibraryPanels } );
