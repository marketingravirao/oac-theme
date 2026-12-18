/**
 * Knowledge Library migration, step 1 (runs locally, Node + jsdom from the theme's node_modules).
 * Reads the design export (design/knowledge-library/…) and writes, for every article folder,
 * <out>/articles/<slug>.json (block content + meta + terms) and copies the pictures to <out>/media/.
 * Step 2 is `wp oac-library import <out>` on the server (inc/knowledge-library/cli.php).
 *
 * Usage: node tools/knowledge-library/convert.cjs <design library-page-dev folder> <out folder>
 */
const fs = require( 'fs' );
const path = require( 'path' );
const crypto = require( 'crypto' );
const { JSDOM } = require( 'jsdom' );

const [ , , SRC, OUT ] = process.argv;
if ( ! SRC || ! OUT ) {
	console.error( 'Usage: node convert.cjs <library-page-dev folder> <out folder>' );
	process.exit( 1 );
}
const ARTICLES = path.join( SRC, 'articles-of-knowledge-lib' );
const HOME = path.join( SRC, 'design-of-knowledge-article-page', 'index.html' );
fs.mkdirSync( path.join( OUT, 'articles' ), { recursive: true } );
fs.mkdirSync( path.join( OUT, 'media' ), { recursive: true } );

const COURSES = { 'Predictive Astrologer': 'predictive-astrologer', 'Professional Astrologer': 'professional-astrologer', 'Master of Astrology': 'master-of-astrology', 'Guru of Astrology': 'guru-of-astrology' };
const LEVEL_SLUG = { 1: 'predictive-astrologer', 2: 'professional-astrologer', 3: 'master-of-astrology', 4: 'guru-of-astrology' };
const TOPIC_BY_NAME = {
	'Foundations of Jyotisha': 'foundations', 'Celestial Wisdom': 'celestial-wisdom', 'The 27 Nakshatras': 'nakshatras',
	'Myths & Sacred Stories': 'myths', 'The Art of Prediction': 'art-of-prediction', 'Branches of Jyotisha': 'branches',
	'The Path of the Astrologer': 'path-of-the-astrologer', 'Texts, Sages & Tradition': 'texts-sages-tradition', 'The Language of Jyotisha': 'language-of-jyotisha',
};

/* ---------- media: copied once, referenced as @@ID:file@@ / @@URL:file@@ ---------- */
const media = {};
function useMedia( dir, src ) {
	if ( ! src ) {
		return null;
	}
	const file = path.basename( src.split( '?' )[ 0 ] );
	const from = path.join( dir, src );
	if ( ! fs.existsSync( from ) ) {
		console.warn( '  ! missing picture', from );
		return null;
	}
	const hash = crypto.createHash( 'sha1' ).update( fs.readFileSync( from ) ).digest( 'hex' ).slice( 0, 10 );
	// The same name can hold different pictures in different article folders: those get the hash in their name.
	let name = file;
	if ( media[ file ] && media[ file ] !== hash ) {
		const ext = path.extname( file );
		name = `${ path.basename( file, ext ) }-${ hash }${ ext }`;
	}
	if ( ! media[ name ] ) {
		media[ name ] = hash;
		fs.copyFileSync( from, path.join( OUT, 'media', name ) );
	}
	return name;
}
const ID = ( file ) => ( file ? `@@ID:${ file }@@` : 0 );
const URL_ = ( file ) => ( file ? `@@URL:${ file }@@` : '' );

/* ---------- block serialisation, as WordPress does it ---------- */
function attrsJson( attrs ) {
	const clean = Object.fromEntries( Object.entries( attrs ).filter( ( [ , v ] ) => v !== '' && v !== null && v !== undefined && ! ( Array.isArray( v ) && ! v.length ) ) );
	if ( ! Object.keys( clean ).length ) {
		return '';
	}
	return (
		' ' +
		JSON.stringify( clean )
			.replace( /--/g, '\\u002d\\u002d' )
			.replace( /</g, '\\u003c' )
			.replace( />/g, '\\u003e' )
			.replace( /&/g, '\\u0026' )
			.replace( /\\"/g, '\\u0022' )
	);
}
const block = ( name, attrs = {}, inner = null ) =>
	inner === null ? `<!-- wp:${ name }${ attrsJson( attrs ) } /-->` : `<!-- wp:${ name }${ attrsJson( attrs ) } -->\n${ inner }\n<!-- /wp:${ name } -->`;
const paragraph = ( html ) => block( 'paragraph', {}, `<p>${ html }</p>` );

/** Inline HTML of the design: design classes renamed, “coming soon” spans turned into links (the site unlinks unpublished pages). */
function inline( html ) {
	return ( html || '' )
		.replace( /<span([^>]*?)\sdata-href="([^"]*)"([^>]*)>([\s\S]*?)<\/span>/g, '<a href="$2">$4</a>' )
		.replace( /class="deva"/g, 'class="library-deva"' )
		.replace( /\s+/g, ' ' )
		.trim();
}
const text = ( el ) => ( el ? el.textContent.replace( /\s+/g, ' ' ).trim() : '' );

/** Short credit line: “Credit · <a license>Licence</a> · <a>Source</a>”. */
function credit( small ) {
	const out = { credit: '', licence: '', licenceUrl: '', source: '' };
	if ( ! small ) {
		return out;
	}
	small.querySelectorAll( 'a' ).forEach( ( a ) => {
		if ( /license/.test( a.getAttribute( 'rel' ) || '' ) ) {
			out.licence = text( a );
			out.licenceUrl = a.getAttribute( 'href' );
		} else if ( text( a ) === 'Source' ) {
			out.source = a.getAttribute( 'href' );
		}
	} );
	const clone = small.cloneNode( true );
	clone.querySelectorAll( 'a' ).forEach( ( a ) => a.remove() );
	out.credit = text( clone ).replace( /(\s*·\s*)+$/, '' ).replace( /^(\s*·\s*)+/, '' );
	return out;
}
function fullCredit( zcr, licence ) {
	return licence && zcr && zcr.endsWith( ' · ' + licence ) ? zcr.slice( 0, -( licence.length + 3 ) ) : zcr || '';
}
function figNote( small ) {
	return text( small ).replace( /^Fig\.\s*\d+\s*(·\s*)?/, '' );
}

/* ---------- the Library home: cards, featured, stories ---------- */
const home = new JSDOM( fs.readFileSync( HOME, 'utf8' ) ).window.document;
const homeImg = path.dirname( HOME );
const cards = {};
home.querySelectorAll( '.lx-all .lx-card' ).forEach( ( li ) => {
	const url = li.querySelector( 'a' ).getAttribute( 'href' );
	cards[ url ] = {
		title: li.dataset.title || text( li.querySelector( 'h3' ) ),
		topics: li.dataset.topic.split( /\s+/ ),
		levels: li.dataset.level.split( /\s+/ ).map( Number ),
		access: li.dataset.access,
		order: Number( li.dataset.order ),
		keywords: li.dataset.terms,
		excerpt: text( li.querySelector( 'p' ) ),
		niche: useMedia( homeImg, li.querySelector( 'img' )?.getAttribute( 'src' ) ),
	};
} );
const featured = [ ...home.querySelectorAll( '#featured + .lx-grid .lx-card a' ) ].map( ( a ) => a.getAttribute( 'href' ) );

/*
 * Pages delivered after the home page have no card there. Their card is built from the page
 * itself (rubric from the breadcrumb, homepage figure from the myth niche) and from what the
 * other pages say about them in “Read Next” (short text and figure).
 */
const readNext = {};
for ( const folder of fs.readdirSync( ARTICLES ).sort() ) {
	const file = path.join( ARTICLES, folder, 'index.html' );
	if ( ! fs.existsSync( file ) ) {
		continue;
	}
	const doc = new JSDOM( fs.readFileSync( file, 'utf8' ) ).window.document;
	doc.querySelectorAll( '#related .lb-rel' ).forEach( ( el ) => {
		const url = el.getAttribute( 'href' ) || el.dataset.href || '';
		const img = el.querySelector( 'img' );
		if ( url && ! readNext[ url ] && ! el.querySelector( '.nk-sq' ) ) {
			readNext[ url ] = { text: text( el.querySelector( 'p' ) ), src: img ? path.join( ARTICLES, folder, img.getAttribute( 'src' ) ) : '' };
		}
	} );
}
let nextOrder = Math.max( -1, ...Object.values( cards ).map( ( c ) => c.order ) ) + 1;
function cardFromPage( doc, dir, url ) {
	const rubric = ( doc.querySelector( '.crumbs a[href*="/knowledge-library/#"]' )?.getAttribute( 'href' ) || '' ).split( '#' )[ 1 ];
	const known = readNext[ url ] || {};
	const nicheSrc = known.src || ( doc.querySelector( '#myth .lb-niche img' ) ? path.join( dir, doc.querySelector( '#myth .lb-niche img' ).getAttribute( 'src' ) ) : '' );
	return {
		topics: rubric ? [ rubric ] : [],
		levels: [],
		access: 'course',
		order: nextOrder++,
		keywords: '',
		excerpt: known.text || doc.querySelector( 'meta[name=description]' )?.getAttribute( 'content' ) || '',
		niche: nicheSrc ? useMedia( path.dirname( nicheSrc ), path.basename( nicheSrc ) ) : null,
	};
}

// The design asks for a “Read the full myth” line on pages delivered before that scheme.
const FULL_MYTH = {
	'/knowledge-library/disciplines/vimshottari-dasha/': { url: '/knowledge-library/mythology/samudra-manthana/', title: 'The Churning of the Ocean' },
};
const stories = {};
home.querySelectorAll( '.lx-story' ).forEach( ( a ) => {
	stories[ a.getAttribute( 'href' ) ] = { source: text( a.querySelector( '.lx-stx small' ) ), text: text( a.querySelector( '.lx-stx p' ) ) };
} );

/* ---------- article body → blocks ---------- */
function figureBlock( fig, dir ) {
	const cap = fig.querySelector( ':scope > figcaption' );
	const base = {
		note: figNote( cap?.querySelector( 'small' ) ),
		title: inline( cap?.querySelector( 'b' )?.innerHTML ),
		caption: inline( cap?.querySelector( 'span' )?.innerHTML ),
	};
	if ( fig.classList.contains( 'lb-gal' ) ) {
		const items = [ ...fig.querySelectorAll( '.lb-gal-track > li' ) ].map( ( li ) => {
			const z = li.querySelector( '.lb-frame' );
			const img = z.querySelector( 'img' );
			const c = credit( li.querySelector( '.lb-cr' ) );
			const p = li.querySelector( 'p' ).cloneNode( true );
			p.querySelector( 'i' )?.remove();
			const file = useMedia( dir, img.getAttribute( 'src' ) );
			return { id: ID( file ), url: URL_( file ), alt: img.getAttribute( 'alt' ) || '', caption: inline( p.innerHTML ), ...c, creditFull: fullCredit( z.dataset.zcr, c.licence ), contain: li.classList.contains( 'lb-contain' ) };
		} );
		const gc = ( fig.getAttribute( 'style' ) || '' ).match( /--gc:\s*(\d)/ );
		return block( 'oac-library/gallery', { columns: gc ? Number( gc[ 1 ] ) : 2, ...base, items } );
	}
	const frame = fig.querySelector( '.lb-frame' );
	const c = credit( fig.querySelector( ':scope > .lb-cr' ) );
	if ( frame.classList.contains( 'lb-dia' ) ) {
		return block( 'oac-library/figure', { kind: 'diagram', svg: frame.querySelector( 'svg' ).outerHTML, label: frame.getAttribute( 'aria-label' ) || '', ...base } );
	}
	const video = frame.querySelector( 'video' );
	if ( video ) {
		const file = useMedia( dir, video.querySelector( 'source' ).getAttribute( 'src' ) );
		const poster = useMedia( dir, video.getAttribute( 'poster' ) );
		return block( 'oac-library/figure', { kind: 'video', mediaId: ID( file ), url: URL_( file ), posterId: ID( poster ), poster: URL_( poster ), alt: video.getAttribute( 'aria-label' ) || '', ...c, ...base } );
	}
	const img = frame.querySelector( 'img' );
	if ( ! img ) {
		return block( 'oac-library/figure', { kind: 'slot', slotText: text( frame ), ...base } );
	}
	const file = useMedia( dir, img.getAttribute( 'src' ) );
	return block( 'oac-library/figure', {
		kind: 'photo',
		mediaId: ID( file ),
		url: URL_( file ),
		alt: img.getAttribute( 'alt' ) || '',
		frame: fig.classList.contains( 'lb-contain' ) ? 'contain' : fig.classList.contains( 'lb-natural' ) ? 'natural' : 'cover',
		zoom: frame.classList.contains( 'lb-z' ),
		...c,
		creditFull: fullCredit( frame.dataset.zcr, c.licence ),
		...base,
	} );
}

function bodyBlocks( article, dir, tocLabels ) {
	const out = [];
	let deva = '';
	for ( const el of article.children ) {
		const cls = el.classList;
		if ( cls.contains( 'lb-ins' ) ) {
			deva = text( el );
		} else if ( el.tagName === 'H2' ) {
			out.push( block( 'oac-library/section', { heading: inline( el.innerHTML ), anchor: el.id, deva, tocLabel: tocLabels[ el.id ] || '' } ) );
			deva = '';
		} else if ( el.tagName === 'H3' ) {
			out.push( block( 'heading', { level: 3 }, `<h3 class="wp-block-heading"${ el.id ? ` id="${ el.id }"` : '' }>${ inline( el.innerHTML ) }</h3>` ) );
		} else if ( el.tagName === 'P' ) {
			out.push( paragraph( inline( el.innerHTML ) ) );
		} else if ( el.tagName === 'FIGURE' && cls.contains( 'lb-tbl' ) ) {
			out.push( block( 'oac-library/table', { label: text( el.querySelector( '.lb-tbl-h small' ) ), title: inline( el.querySelector( '.lb-tbl-h b' )?.innerHTML ), html: el.querySelector( 'table' ).outerHTML.replace( /\s*\n\s*/g, '' ), note: inline( el.querySelector( '.lb-tbl-n' )?.innerHTML ) } ) );
		} else if ( el.tagName === 'FIGURE' ) {
			out.push( figureBlock( el, dir ) );
		} else if ( cls.contains( 'lb-trio' ) ) {
			out.push( block( 'oac-library/trio', {
				label: text( el.querySelector( '.lb-trio-h small' ) ),
				title: inline( el.querySelector( '.lb-trio-h h4' ).innerHTML ),
				items: [ ...el.querySelectorAll( '.c-tab' ) ].map( ( li ) => ( { question: text( li.querySelector( 'small' ) ), deva: text( li.querySelector( '.deva' ) ), name: text( li.querySelector( 'p' ) ), gloss: text( li.querySelector( 'em' ) ) } ) ),
				note: inline( el.querySelector( '.lb-trio-n' )?.innerHTML ),
			} ) );
		} else if ( cls.contains( 'lb-note' ) ) {
			const fig = el.querySelector( '.lb-note-fig' );
			const attrs = { deva: text( el.querySelector( '.lb-note-h .deva' ) ), label: text( el.querySelector( '.lb-note-h small' ) ), title: inline( el.querySelector( 'h4' ).innerHTML ) };
			if ( fig ) {
				const z = fig.querySelector( '.lb-note-img' );
				const img = z.querySelector( 'img' );
				const c = credit( fig.querySelector( '.lb-cr' ) );
				const file = useMedia( dir, img.getAttribute( 'src' ) );
				Object.assign( attrs, { imageId: ID( file ), imageUrl: URL_( file ), imageAlt: img.getAttribute( 'alt' ) || '', imageCaption: inline( fig.querySelector( 'figcaption' )?.innerHTML ), ...c, creditFull: fullCredit( z.dataset.zcr, c.licence ) } );
				if ( z.classList.contains( 'nk-natural' ) ) {
					attrs.imageNatural = true;
				}
			}
			const src = el.querySelector( '.lb-note-src' );
			if ( src ) {
				const clone = src.cloneNode( true );
				clone.querySelector( 'span' )?.remove();
				attrs.sources = inline( clone.innerHTML );
			}
			const paras = [ ...el.querySelectorAll( ':scope > p:not(.lb-note-src)' ) ].map( ( p ) => paragraph( inline( p.innerHTML ) ) );
			out.push( block( 'oac-library/note', attrs, paras.join( '\n\n' ) ) );
		} else if ( cls.contains( 'lb-refs' ) ) {
			const items = [ ...el.querySelectorAll( 'li' ) ].map( ( li ) => block( 'list-item', {}, `<li>${ inline( li.innerHTML ) }</li>` ) ).join( '\n\n' );
			out.push( block( 'oac-library/sources', { title: text( el.querySelector( 'h3' ) ), footnoted: cls.contains( 'lb-refs-f' ) || undefined }, block( 'list', {}, `<ul class="wp-block-list">${ items }</ul>` ) ) );
		} else if ( el.tagName === 'UL' || el.tagName === 'OL' ) {
			// Lists in the text: Five Facts (numbered panels) and Points of Note (star bullets).
			const style = { 'nk-five': 'library-five', 'nk-list': 'library-points' };
			const className = [ ...cls ].map( ( c ) => style[ c ] ).filter( Boolean ).join( ' ' );
			const tag = el.tagName.toLowerCase();
			const items = [ ...el.children ].map( ( li ) => block( 'list-item', {}, `<li>${ inline( li.innerHTML ) }</li>` ) ).join( '\n\n' );
			const attrs = { ordered: tag === 'ol' || undefined, className: className || undefined };
			out.push( block( 'list', attrs, `<${ tag } class="wp-block-list${ className ? ' ' + className : '' }">${ items }</${ tag }>` ) );
		} else {
			console.warn( '  ! unknown body element', el.tagName, el.className );
		}
	}
	return out;
}

/* ---------- one article ---------- */
function convert( folder ) {
	const dir = path.join( ARTICLES, folder );
	const doc = new JSDOM( fs.readFileSync( path.join( dir, 'index.html' ), 'utf8' ) ).window.document;
	const q = ( s ) => doc.querySelector( s );
	const canonical = q( 'link[rel=canonical]' ).getAttribute( 'href' );
	const url = new URL( canonical ).pathname;
	const segments = url.split( '/' ).filter( Boolean );
	const card = cards[ url ] || cardFromPage( doc, dir, url );
	if ( ! cards[ url ] ) {
		console.warn( '  · card built from the page (not on the Library home):', card.topics.join( ' ' ), '#' + card.order );
	}

	// header
	const h1 = q( '.ph h1' );
	const subtitle = text( h1.querySelector( '.lb-h1s' ) );
	const titleNode = h1.cloneNode( true );
	titleNode.querySelectorAll( 'span' ).forEach( ( s ) => s.remove() );
	const win = q( '.ph-win' );
	const header = {
		lib_header_position: ( ( win?.getAttribute( 'style' ) || '' ).match( /--bp:\s*([^;"]+)/ ) || [] )[ 1 ] || '',
		lib_header_label: q( '.ph-fit' )?.getAttribute( 'aria-label' ) || '',
		lib_plaque_deva: text( q( '.ph-plq .deva' ) ),
		lib_plaque_text: text( q( '.ph-plq b' ) ),
	};
	const photo = win?.querySelector( 'img.ph-photo' );
	const svg = win?.querySelector( 'svg' );
	if ( photo ) {
		const file = useMedia( dir, photo.getAttribute( 'src' ) );
		Object.assign( header, {
			lib_header: 'photo',
			lib_header_image: ID( file ),
			lib_header_image_position: ( ( photo.getAttribute( 'style' ) || '' ).match( /object-position:\s*([^;"]+)/ ) || [] )[ 1 ] || '',
			lib_header_labels: [ ...win.querySelectorAll( '.ph-lbl' ) ].map( ( l ) => {
				const st = l.getAttribute( 'style' ) || '';
				return { deva: text( l.querySelector( '.deva' ) ), text: text( l.querySelector( 'i' ) ), left: ( st.match( /left:\s*([^;]+)/ ) || [] )[ 1 ] || '0', top: ( st.match( /top:\s*([^;]+)/ ) || [] )[ 1 ] || '0' };
			} ),
			lib_header_credit: inline( q( '.ph-pcr' )?.innerHTML ),
		} );
	} else if ( svg ) {
		header.lib_header = 'diagram';
		header.lib_header_svg = svg.outerHTML;
	} else {
		header.lib_header = 'sky';
	}

	// contents strip labels
	const toc = {};
	doc.querySelectorAll( '.lb-toc a' ).forEach( ( a ) => ( toc[ a.getAttribute( 'href' ).slice( 1 ) ] = text( a ) ) );

	// myth
	const blocks = [];
	const myth = q( '#myth' );
	if ( myth ) {
		const img = myth.querySelector( '.lb-niche img' );
		const file = useMedia( dir, img?.getAttribute( 'src' ) );
		const attrs = {
			deva: text( myth.querySelector( '.lb-eye .deva' ) ),
			eyebrow: text( myth.querySelector( '.lb-eye em' ) ),
			title: inline( myth.querySelector( 'h2' ).innerHTML ),
			lead: inline( myth.querySelector( '.lb-lead' )?.innerHTML ),
			imageId: ID( file ),
			imageUrl: URL_( file ),
			imageAlt: img?.getAttribute( 'alt' ) || '',
			caption: inline( myth.querySelector( '.lb-niche figcaption' )?.innerHTML ),
			whyTitle: text( myth.querySelector( '.lb-why h3' ) ),
			whyText: inline( myth.querySelector( '.lb-why p' )?.innerHTML ),
		};
		myth.querySelectorAll( '.lb-story > .lb-src' ).forEach( ( p ) => {
			const label = text( p.querySelector( 'span' ) );
			const clone = p.cloneNode( true );
			clone.querySelector( 'span' )?.remove();
			if ( label === 'Sources' ) {
				attrs.sources = inline( clone.innerHTML );
			} else {
				const link = clone.querySelector( 'a' );
				attrs.storyLabel = label;
				attrs.storyUrl = p.dataset.href || link?.getAttribute( 'href' ) || '';
				attrs.storyText = link ? inline( link.innerHTML ) : inline( clone.innerHTML );
			}
		} );
		if ( ! attrs.storyUrl && FULL_MYTH[ url ] ) {
			Object.assign( attrs, { storyLabel: 'Read the full myth', storyUrl: FULL_MYTH[ url ].url, storyText: FULL_MYTH[ url ].title } );
		}
		const paras = [ ...myth.querySelectorAll( '.lb-story > p:not(.lb-lead):not(.lb-src)' ) ].map( ( p ) => paragraph( inline( p.innerHTML ) ) );
		blocks.push( block( 'oac-library/myth', attrs, paras.join( '\n\n' ) ) );
	}

	blocks.push( ...bodyBlocks( q( 'article.lb-text' ), dir, toc ) );

	const invite = q( '.lb-invite' );
	if ( invite ) {
		const btn = invite.querySelector( '.btn' );
		const lk = invite.querySelector( '.lk' );
		blocks.push( block( 'oac-library/invite', {
			deva: text( invite.querySelector( '.deva' ) ),
			line: inline( invite.querySelector( '.lb-inv-line' )?.innerHTML ),
			note: inline( invite.querySelector( '.mut' )?.innerHTML ),
			buttonLabel: text( btn ),
			buttonUrl: btn?.getAttribute( 'href' ) || '',
			linkLabel: text( lk ),
			linkUrl: lk?.getAttribute( 'href' ) || '',
		} ) );
	}

	// key terms
	const terms = [ ...doc.querySelectorAll( '.lb-terms .lb-term' ) ].map( ( t ) => ( {
		slug: ( t.getAttribute( 'href' ) || t.dataset.href || '' ).split( '#' )[ 1 ] || '',
		name: text( t.querySelector( '.lb-tw b' ) ),
		deva: text( t.querySelector( '.lb-tw .deva' ) ),
		definition: text( t.querySelector( '.lb-td' ) ),
	} ) );

	// where it is studied
	const courseName = text( q( '#course .c-folio h3' ) );
	const on = [ ...doc.querySelectorAll( '#course .lb-les li' ) ].map( ( li, i ) => ( li.classList.contains( 'on' ) ? i + 1 : 0 ) ).filter( Boolean );
	const ranges = [];
	on.forEach( ( n ) => {
		const last = ranges[ ranges.length - 1 ];
		if ( last && last[ 1 ] === n - 1 ) {
			last[ 1 ] = n;
		} else {
			ranges.push( [ n, n ] );
		}
	} );

	// read next
	const dirFor = ( el ) => el.getAttribute( 'href' ) || el.dataset.href || '';
	const related = [ ...doc.querySelectorAll( '#related .lb-rel' ) ].map( ( el ) => {
		const img = el.querySelector( 'img' );
		return { url: dirFor( el ), title: text( el.querySelector( 'h3' ) ), deva: text( el.querySelector( '.deva' ) ), text: text( el.querySelector( 'p' ) ), niche: useMedia( dir, img?.getAttribute( 'src' ) ), shape: el.querySelector( '.nk-sq' ) ? 'square' : '' };
	} );
	const also = [ ...doc.querySelectorAll( '#related .lb-also li > *' ) ].map( ( el ) => ( { url: dirFor( el ), title: text( el.querySelector( 'b' ) ), topic: TOPIC_BY_NAME[ text( el.querySelector( 'small' ) ) ] || '' } ) );

	const og = q( 'meta[property="og:image"]' )?.getAttribute( 'content' ) || '';
	const ogFile = og ? useMedia( dir, 'img/' + path.basename( og ) ) : null;
	const read = ( text( q( '.ph .marks' ) ).match( /(\d+)\s*min read/ ) || [] )[ 1 ];
	const levelCourses = ( card.levels || [] ).map( ( l ) => LEVEL_SLUG[ l ] );
	const courses = COURSES[ courseName ] ? [ COURSES[ courseName ], ...levelCourses.filter( ( c ) => c !== COURSES[ courseName ] ) ] : levelCourses;
	const intro = ( id ) => text( q( `#${ id }` )?.closest( '.c-center, .library-heading' )?.querySelector( '.c-intro' ) || q( `#${ id } .c-intro` ) );

	return {
		source: folder,
		url,
		slug: segments[ segments.length - 1 ],
		section: segments.length > 2 ? segments[ 1 ] : '',
		parent: segments.length > 3 ? segments[ segments.length - 2 ] : '',
		title: text( titleNode ).replace( /:\s*$/, '' ),
		excerpt: card.excerpt || '',
		order: card.order ?? 0,
		topics: card.topics || [],
		courses,
		terms,
		thumbnail: ogFile,
		meta: {
			lib_subtitle: subtitle,
			lib_title_deva: text( q( '.lb-h1d' ) ),
			lib_lead: inline( q( '.ph-sub' )?.innerHTML ),
			lib_access: card.access || 'course',
			lib_featured: featured.includes( url ),
			lib_card_title: card.title && card.title !== text( titleNode ).replace( /:\s*$/, '' ) ? card.title : '',
			lib_read_minutes: read ? Number( read ) : 0,
			lib_keywords: card.keywords || '',
			...header,
			lib_niche: ID( card.niche ),
			lib_lessons: ranges.map( ( [ a, b ] ) => ( a === b ? `${ a }` : `${ a }-${ b }` ) ).join( ', ' ),
			lib_course_intro: text( q( '#course .c-intro' ) ),
			lib_terms_intro: text( q( '#terms .c-intro' ) ),
			lib_related_intro: text( q( '#related .c-intro' ) ),
			lib_story_source: stories[ url ]?.source || ( card.topics?.includes( 'myths' ) && /^From /.test( text( q( '#myth .lb-eye em' ) ) ) ? text( q( '#myth .lb-eye em' ) ) : '' ),
			lib_story_text: stories[ url ]?.text || '',
			lib_seo_title: text( q( 'title' ) ),
			lib_seo_description: q( 'meta[name=description]' )?.getAttribute( 'content' ) || '',
		},
		related,
		also,
		content: blocks.join( '\n\n' ),
	};
}

const summary = [];
for ( const folder of fs.readdirSync( ARTICLES ).sort() ) {
	if ( ! fs.existsSync( path.join( ARTICLES, folder, 'index.html' ) ) ) {
		continue;
	}
	console.log( '·', folder );
	const data = convert( folder );
	fs.writeFileSync( path.join( OUT, 'articles', data.slug + '.json' ), JSON.stringify( data, null, 1 ) );
	summary.push( `${ data.slug } | ${ data.url } | ${ data.topics.join( ' ' ) } | ${ data.courses.join( ' ' ) } | ${ data.meta.lib_access } | ${ data.meta.lib_header } | blocks ${ ( data.content.match( /<!-- wp:oac-library/g ) || [] ).length } | terms ${ data.terms.length } | related ${ data.related.length }+${ data.also.length }` );
}
console.log( summary.join( '\n' ) );
console.log( 'media files:', Object.keys( media ).length );
