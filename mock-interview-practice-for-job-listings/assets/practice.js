/* Opens the practice page under a button. Nothing is loaded from the service before a visitor presses it. */
( function () {
	'use strict';

	var frames = [];

	/* Some job plugins and page builders keep the text of a job outside of the post. Then it comes from the page around the button. */
	function textAround( box ) {
		var node = box.closest( 'article, main, [role="main"]' ) || box.parentElement;
		while ( node && node !== document.body && node.innerText.length < 400 ) {
			node = node.parentElement;
		}
		return node && node !== document.body ? node.innerText.slice( 0, 8000 ) : '';
	}

	function address( data ) {
		var query = '?look=' + ( data.look === 'dark' ? 'dark' : 'light' ) + '&utm_source=wordpress&utm_medium=plugin';
		if ( data.questions && data.questions.length ) {
			return data.url + '/embed/interview-practice' + query + '#' + data.questions.map( function ( question ) {
				return 'ask=' + encodeURIComponent( question );
			} ).join( '&' );
		}
		if ( data.ad || data.title ) {
			return data.url + '/embed/job-interview' + query + '#title=' + encodeURIComponent( data.title ) + '&ad=' + encodeURIComponent( data.ad );
		}
		return data.url + '/embed/interview-practice' + query + ( data.field ? '&for=' + encodeURIComponent( data.field ) : '' );
	}

	function open( box, place ) {
		var data = JSON.parse( box.getAttribute( 'data-mipjl' ) );
		var frame = document.createElement( 'iframe' );
		if ( data.title && data.ad.length < 200 ) {
			data.ad = textAround( box ) || data.ad;
		}
		frame.title = data.name;
		frame.allow = 'microphone; clipboard-write';
		frame.src = address( data );
		place.appendChild( frame );
		frames.push( { frame: frame, origin: new URL( data.url ).origin } );
	}

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '.mipjl-button' ) : null;
		var box = button ? button.closest( '[data-mipjl]' ) : null;
		var place = box ? box.querySelector( '.mipjl-place' ) : null;
		if ( ! place ) {
			return;
		}
		if ( ! place.firstChild ) {
			open( box, place );
		}
		place.hidden = ! place.hidden;
		button.setAttribute( 'aria-expanded', String( ! place.hidden ) );
	} );

	window.addEventListener( 'message', function ( event ) {
		frames.forEach( function ( known ) {
			if ( event.source === known.frame.contentWindow && event.origin === known.origin && event.data && event.data.type === 'interview-practice:height' ) {
				known.frame.style.height = Math.min( 4000, Math.max( 320, Math.ceil( Number( event.data.height ) || 0 ) ) ) + 'px';
			}
		} );
	} );
}() );
