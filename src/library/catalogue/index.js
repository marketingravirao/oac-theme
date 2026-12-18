/**
 * Library home catalogue: search (title, key terms and card text), Topic, Course and Access filters
 * that combine, Newest / A to Z, the article count, and a topic chosen from the address
 * (/knowledge-library/#celestial-wisdom) or from the topic tiles.
 * The server renders the same cards first (archive-library_article.php); this replaces them.
 */
import { createRoot, useEffect, useMemo, useState } from '@wordpress/element';

const ACCESS = [
	{ value: '', label: 'All' },
	{ value: 'free', label: 'Free to Read' },
	{ value: 'course', label: 'Included with a course' },
];

function Arch( { image } ) {
	return (
		<div className="library-arch">
			<div className="library-arch__slot">{ image && <img className="library-arch__figure" src={ image } alt="" loading="lazy" decoding="async" /> }</div>
		</div>
	);
}

function Badge( { card } ) {
	if ( card.access === 'free' ) {
		return <span className="library-badge library-badge--free">Free to Read</span>;
	}
	return card.mine ? (
		<span className="library-badge library-badge--mine">In your course</span>
	) : (
		<span className="library-badge library-badge--locked">Included with the course</span>
	);
}

function Card( { card } ) {
	return (
		<li className={ 'library-card' + ( card.mine ? ' library-card--mine' : '' ) }>
			<a className="library-card__link" href={ card.url }>
				<div className="library-card__thumb">
					<Arch image={ card.image } />
				</div>
				<div className="library-card__body">
					<small className="library-card__topic">{ card.topicName }</small>
					<h3 className="library-card__title">{ card.title }</h3>
					<p className="library-card__text">{ card.excerpt }</p>
					<div className="library-card__meta">
						<span className="library-card__level">{ card.levelLine }</span>
						<Badge card={ card } />
					</div>
				</div>
			</a>
		</li>
	);
}

function Chips( { label, name, options, value, onChange } ) {
	return (
		<div className="library-catalogue__row">
			<span className="library-catalogue__label">{ label }</span>
			{ options.map( ( option ) => {
				const on = value === option.value;
				return (
					<button
						key={ option.value || 'all' }
						type="button"
						className={ 'library-chip' + ( on ? ' library-chip--on' : '' ) }
						aria-pressed={ on }
						data-filter={ name }
						onClick={ () => onChange( option.value ) }
					>
						{ option.label }
					</button>
				);
			} ) }
		</div>
	);
}

const topicFromHash = ( topics ) => {
	const hash = decodeURIComponent( window.location.hash.slice( 1 ) );
	return topics.some( ( t ) => t.slug === hash ) ? hash : null;
};

function Catalogue( { data } ) {
	const { cards, topics, courses } = data;
	const [ query, setQuery ] = useState( '' );
	const [ topic, setTopic ] = useState( () => topicFromHash( topics ) || '' );
	const [ level, setLevel ] = useState( '' );
	const [ access, setAccess ] = useState( '' );
	const [ sort, setSort ] = useState( 'new' );

	// A topic in the address (from a breadcrumb or a tile) selects that topic and shows the catalogue.
	useEffect( () => {
		const fromHash = () => {
			const found = topicFromHash( topics );
			if ( found ) {
				setTopic( found );
				document.getElementById( 'all' )?.scrollIntoView();
			}
		};
		const onTile = ( event ) => {
			const tile = event.target.closest( '[data-library-topic]' );
			if ( ! tile ) {
				return;
			}
			event.preventDefault();
			window.history.replaceState( null, '', '#' + tile.dataset.libraryTopic );
			fromHash();
		};
		if ( topicFromHash( topics ) ) {
			document.getElementById( 'all' )?.scrollIntoView();
		}
		window.addEventListener( 'hashchange', fromHash );
		document.addEventListener( 'click', onTile );
		return () => {
			window.removeEventListener( 'hashchange', fromHash );
			document.removeEventListener( 'click', onTile );
		};
	}, [ topics ] );

	const shown = useMemo( () => {
		const q = query.trim().toLowerCase();
		const list = cards.filter(
			( c ) =>
				( ! topic || c.topics.includes( topic ) ) &&
				( ! level || c.levels.includes( Number( level ) ) ) &&
				( ! access || c.access === access ) &&
				( ! q || [ c.title, c.terms, c.topicName, c.excerpt, c.levelLine ].join( ' ' ).toLowerCase().includes( q ) )
		);
		return list.sort( ( a, b ) => ( sort === 'az' ? a.title.localeCompare( b.title ) : b.date - a.date ) );
	}, [ cards, query, topic, level, access, sort ] );

	return (
		<>
			<div className="library-catalogue__tools">
				<label className="library-catalogue__search">
					<span className="library-sr">Search articles and Sanskrit terms</span>
					<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" strokeWidth="1.6" aria-hidden="true">
						<circle cx="8.5" cy="8.5" r="6" />
						<path d="m13 13 5 5" />
					</svg>
					<input type="search" placeholder="Search by title or term: Lagna, Rahu, Tithi…" autoComplete="off" value={ query } onChange={ ( e ) => setQuery( e.target.value ) } />
				</label>
				<label className="library-catalogue__sort">
					<span>Sort</span>
					<select value={ sort } onChange={ ( e ) => setSort( e.target.value ) }>
						<option value="new">Newest first</option>
						<option value="az">A to Z</option>
					</select>
				</label>
			</div>
			<div className="library-catalogue__filters" role="group" aria-label="Filter the articles">
				<Chips label="Topic" name="topic" value={ topic } onChange={ setTopic } options={ [ { value: '', label: 'All topics' }, ...topics.map( ( t ) => ( { value: t.slug, label: t.name } ) ) ] } />
				<Chips label="Course" name="level" value={ level } onChange={ setLevel } options={ [ { value: '', label: 'All courses' }, ...courses.map( ( c ) => ( { value: String( c.level ), label: c.name } ) ) ] } />
				<Chips label="Access" name="access" value={ access } onChange={ setAccess } options={ ACCESS } />
			</div>
			<p className="library-catalogue__count" aria-live="polite">
				{ shown.length } { shown.length === 1 ? 'article' : 'articles' }
			</p>
			<ul className="library-grid">
				{ shown.map( ( card ) => (
					<Card key={ card.id } card={ card } />
				) ) }
			</ul>
			{ ! shown.length && (
				<p className="library-catalogue__none">
					{ /* A topic with no written articles yet (its card still shows on the Library page). */ }
					{ topic && ! cards.some( ( c ) => c.topics.includes( topic ) ) ? 'Articles in preparation.' : 'No article matches yet. Try another word or clear the filters.' }
				</p>
			) }
		</>
	);
}

const mount = document.getElementById( 'library-catalogue' );
const source = document.getElementById( 'library-catalogue-data' );
if ( mount && source ) {
	createRoot( mount ).render( <Catalogue data={ JSON.parse( source.textContent ) } /> );
}
