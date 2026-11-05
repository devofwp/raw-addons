/**
 * Header & Footer template settings: search pages / posts and keep a list of chosen ones.
 * Uses the editor-only post search (raw_addons_select2_object_search).
 */
( function ( $ ) {
	'use strict';

	const settings = window.rawAddonsBuilder || {};

	$( function () {
		const $wrap = $( '.raw-hf-posts' );
		if ( ! $wrap.length ) {
			return;
		}

		const $search = $wrap.find( '#raw-hf-search' );
		const $results = $wrap.find( '.raw-hf-results' );
		const $chosen = $wrap.find( '.raw-hf-chosen' );
		let timer = null;
		let request = null;

		const chosenIds = () => $chosen.find( 'input' ).map( ( i, el ) => String( el.value ) ).get();

		const addChip = ( id, text ) => {
			if ( chosenIds().includes( String( id ) ) ) {
				return;
			}
			const $li = $( '<li/>' );
			$( '<input type="hidden" name="raw_addons_hf[choose_post][]" />' ).val( id ).appendTo( $li );
			$( '<span/>' ).text( text ).appendTo( $li );
			$( '<button type="button" class="button-link raw-hf-remove">&times;</button>' )
				.attr( 'aria-label', settings.remove || 'Remove' )
				.appendTo( $li );
			$chosen.append( $li );
		};

		const showResults = ( items ) => {
			$results.empty();
			if ( ! items.length ) {
				$( '<li/>' ).text( settings.noResult || 'Nothing found.' ).attr( 'aria-disabled', 'true' ).appendTo( $results );
			}
			items.forEach( ( item ) => {
				$( '<li tabindex="0" role="option"/>' ).text( item.text ).data( 'id', item.id ).appendTo( $results );
			} );
			$results.prop( 'hidden', false );
		};

		$search.on( 'input', function () {
			const term = this.value.trim();
			clearTimeout( timer );
			if ( term.length < 2 ) {
				$results.prop( 'hidden', true ).empty();
				return;
			}
			timer = setTimeout( () => {
				if ( request ) {
					request.abort();
				}
				request = $.post( settings.ajaxUrl, {
					action: 'raw_addons_select2_object_search',
					nonce: settings.nonce,
					source_name: 'post_type',
					post_type: 'any',
					search: term,
					page: 1,
				} ).done( ( res ) => showResults( ( res && res.results ) || [] ) );
			}, 300 );
		} );

		const pick = ( $item ) => {
			if ( $item.attr( 'aria-disabled' ) ) {
				return;
			}
			addChip( $item.data( 'id' ), $item.text() );
			$results.prop( 'hidden', true ).empty();
			$search.val( '' ).trigger( 'focus' );
		};

		$results.on( 'click', 'li', function () {
			pick( $( this ) );
		} );
		$results.on( 'keydown', 'li', function ( e ) {
			if ( 'Enter' === e.key || ' ' === e.key ) {
				e.preventDefault();
				pick( $( this ) );
			}
		} );

		// Enter in the search box must not submit the post form.
		$search.on( 'keydown', function ( e ) {
			if ( 'Enter' === e.key ) {
				e.preventDefault();
				$results.find( 'li[tabindex]' ).first().trigger( 'focus' );
			}
		} );

		$chosen.on( 'click', '.raw-hf-remove', function () {
			$( this ).closest( 'li' ).remove();
		} );
	} );
}( jQuery ) );
