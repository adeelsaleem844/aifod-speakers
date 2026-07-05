/**
 * AIFOD Speakers — organization filter (AJAX) + Book a Meeting modal.
 *
 * Expects the `aifodData` object localized from PHP:
 * { ajaxUrl, filterNonce, bookingNonce, i18n: {...} }
 */
( function () {
	'use strict';

	if ( typeof window.aifodData === 'undefined' ) {
		return;
	}

	var data = window.aifodData;
	var grid = document.getElementById( 'aifod-speaker-grid' );

	/* ---------------------------------------------------------------------
	 * Feature A — server-side organization filter via admin-ajax.php
	 * ------------------------------------------------------------------- */
	var filterSelect = document.getElementById( 'aifod-org-filter' );
	var statusEl = document.getElementById( 'aifod-filter-status' );

	function setStatus( message ) {
		if ( statusEl ) {
			statusEl.textContent = message || '';
		}
	}

	if ( filterSelect && grid ) {
		filterSelect.addEventListener( 'change', function () {
			var body = new URLSearchParams();
			body.append( 'action', 'aifod_filter_speakers' );
			body.append( 'nonce', data.filterNonce );
			body.append( 'organization', filterSelect.value );

			grid.classList.add( 'is-loading' );
			grid.setAttribute( 'aria-busy', 'true' );
			setStatus( data.i18n.loading );

			fetch( data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString()
			} )
				.then( function ( response ) {
					if ( ! response.ok ) {
						throw new Error( 'HTTP ' + response.status );
					}
					return response.json();
				} )
				.then( function ( json ) {
					if ( ! json || ! json.success ) {
						throw new Error( 'Bad response' );
					}
					if ( json.data.count > 0 ) {
						grid.innerHTML = json.data.html;
						setStatus( '' );
					} else {
						grid.innerHTML = '';
						setStatus( data.i18n.noResults );
					}
				} )
				.catch( function () {
					setStatus( data.i18n.error );
				} )
				.finally( function () {
					grid.classList.remove( 'is-loading' );
					grid.removeAttribute( 'aria-busy' );
				} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * Feature B — Book a Meeting modal
	 * ------------------------------------------------------------------- */
	var modal = document.getElementById( 'aifod-booking-modal' );

	if ( ! modal ) {
		return;
	}

	var form = modal.querySelector( '#aifod-booking-form' );
	var speakerLabel = modal.querySelector( '#aifod-booking-speaker-name' );
	var speakerInput = form.querySelector( 'input[name="speaker_id"]' );
	var nameInput = form.querySelector( 'input[name="visitor_name"]' );
	var emailInput = form.querySelector( 'input[name="visitor_email"]' );
	var feedbackEl = modal.querySelector( '#aifod-booking-feedback' );
	var submitBtn = form.querySelector( 'button[type="submit"]' );
	var lastTrigger = null;

	function openModal( speakerId, speakerName ) {
		speakerInput.value = speakerId;
		speakerLabel.textContent = speakerName;
		feedbackEl.textContent = '';
		feedbackEl.className = 'booking-modal__feedback';
		form.reset();
		speakerInput.value = speakerId; // reset() clears hidden inputs' current value attr changes
		form.hidden = false;
		submitBtn.disabled = false;
		modal.hidden = false;
		document.body.classList.add( 'aifod-modal-open' );
		nameInput.focus();
	}

	function closeModal() {
		modal.hidden = true;
		document.body.classList.remove( 'aifod-modal-open' );
		if ( lastTrigger ) {
			lastTrigger.focus();
			lastTrigger = null;
		}
	}

	// Buttons live inside cards that get re-rendered by the filter — delegate.
	document.addEventListener( 'click', function ( event ) {
		var trigger = event.target.closest( '.speaker-card__book' );
		if ( trigger ) {
			lastTrigger = trigger;
			openModal( trigger.getAttribute( 'data-speaker-id' ), trigger.getAttribute( 'data-speaker-name' ) );
			return;
		}
		if ( event.target.closest( '[data-aifod-close]' ) || event.target === modal ) {
			closeModal();
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && ! modal.hidden ) {
			closeModal();
		}
	} );

	function showFeedback( message, isError ) {
		feedbackEl.textContent = message;
		feedbackEl.className = 'booking-modal__feedback ' +
			( isError ? 'booking-modal__feedback--error' : 'booking-modal__feedback--success' );
	}

	form.addEventListener( 'submit', function ( event ) {
		event.preventDefault();

		var body = new URLSearchParams();
		body.append( 'action', 'aifod_submit_booking' );
		body.append( 'nonce', data.bookingNonce );
		body.append( 'speaker_id', speakerInput.value );
		body.append( 'visitor_name', nameInput.value );
		body.append( 'visitor_email', emailInput.value );

		submitBtn.disabled = true;
		showFeedback( data.i18n.sending, false );

		fetch( data.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: body.toString()
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( json ) {
				if ( json && json.success ) {
					form.hidden = true;
					showFeedback( json.data.message, false );
				} else {
					var message = json && json.data && json.data.message ? json.data.message : data.i18n.error;
					showFeedback( message, true );
					submitBtn.disabled = false;
				}
			} )
			.catch( function () {
				showFeedback( data.i18n.error, true );
				submitBtn.disabled = false;
			} );
	} );
}() );
