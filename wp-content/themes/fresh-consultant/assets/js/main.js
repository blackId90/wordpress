/**
 * Fresh Consultant front-end behaviour.
 *
 * Progressive enhancement only: every feature keeps working without this file.
 *
 * @package Fresh_Consultant
 */

var fcState = {
	overlay: null,
	searchToggle: null,
};

var fcToastTimer = null;

/**
 * List focusable controls inside a container.
 *
 * @param {HTMLElement} root Container element.
 * @return {NodeList} Focusable elements.
 */
function fcFocusable( root ) {
	return root.querySelectorAll(
		'a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
	);
}

/**
 * Close the search overlay and restore focus.
 */
function fcCloseSearch() {
	if ( ! fcState.overlay || ! fcState.searchToggle ) {
		return;
	}
	fcState.overlay.hidden = true;
	fcState.searchToggle.setAttribute( 'aria-expanded', 'false' );
	fcState.searchToggle.focus();
}

/**
 * Toggle the search overlay.
 */
function fcOnSearchToggle() {
	var overlay = fcState.overlay;
	var toggle  = fcState.searchToggle;
	var opening = overlay.hidden;

	overlay.hidden = ! opening;
	toggle.setAttribute( 'aria-expanded', opening ? 'true' : 'false' );

	if ( opening ) {
		var field = overlay.querySelector( 'input[type="search"]' );
		if ( field ) {
			field.focus();
		}
	}
}

/**
 * Handle Escape and a simple focus trap inside the overlay.
 *
 * @param {KeyboardEvent} event Keydown event.
 */
function fcOnOverlayKeydown( event ) {
	if ( fcState.overlay.hidden ) {
		return;
	}

	if ( 'Escape' === event.key ) {
		event.preventDefault();
		fcCloseSearch();
		return;
	}

	if ( 'Tab' !== event.key ) {
		return;
	}

	var items = fcFocusable( fcState.overlay );
	if ( ! items.length ) {
		return;
	}

	var first = items[ 0 ];
	var last  = items[ items.length - 1 ];

	if ( event.shiftKey && document.activeElement === first ) {
		event.preventDefault();
		last.focus();
	} else if ( ! event.shiftKey && document.activeElement === last ) {
		event.preventDefault();
		first.focus();
	}
}

/**
 * Initialise the search overlay.
 */
function fcInitSearch() {
	fcState.searchToggle = document.querySelector( '.fc-search-toggle' );
	fcState.overlay      = document.getElementById( 'fc-search-overlay' );

	if ( ! fcState.searchToggle || ! fcState.overlay ) {
		return;
	}

	fcState.searchToggle.addEventListener( 'click', fcOnSearchToggle );
	fcState.overlay.addEventListener( 'keydown', fcOnOverlayKeydown );

	var close = fcState.overlay.querySelector( '.fc-search-overlay__close' );
	if ( close ) {
		close.addEventListener( 'click', fcCloseSearch );
	}
}

/**
 * Toggle the mobile navigation.
 */
function fcOnNavToggle() {
	var button = document.querySelector( '.fc-nav__toggle' );
	var nav    = document.querySelector( '.fc-nav' );

	if ( ! button || ! nav ) {
		return;
	}

	var open = 'true' === button.getAttribute( 'aria-expanded' );
	button.setAttribute( 'aria-expanded', open ? 'false' : 'true' );
	nav.classList.toggle( 'is-open', ! open );
}

/**
 * Initialise the mobile navigation.
 */
function fcInitNav() {
	var button = document.querySelector( '.fc-nav__toggle' );

	if ( ! button ) {
		return;
	}

	button.addEventListener( 'click', fcOnNavToggle );
}

/**
 * Set the filter status text.
 *
 * @param {HTMLFormElement} form Filter form.
 * @param {string}          text Status text.
 */
function fcFilterStatus( form, text ) {
	var status = form.querySelector( '.fc-filter__status' );
	if ( status ) {
		status.textContent = text;
	}
}

/**
 * Replace section markup after a successful filter request.
 *
 * @param {Object}          data Response data.
 * @param {HTMLFormElement} form Filter form.
 */
function fcApplyFilter( data, form ) {
	var targets = [
		[ 'fc-section-sert', data.html_sert ],
		[ 'fc-section-non', data.html_non ],
		[ 'fc-pagination-sert', data.pag_sert ],
		[ 'fc-pagination-non', data.pag_non ],
	];

	targets.forEach(
		function ( pair ) {
			var el = document.getElementById( pair[ 0 ] );
			if ( el ) {
					el.innerHTML = pair[ 1 ];
			}
		}
	);

	var params = new URLSearchParams( new FormData( form ) );
	params.delete( 'nonce' );
	params.delete( 'action' );
	params.delete( 'sert_paged' );
	params.delete( 'non_paged' );

	Array.from( params.keys() ).forEach(
		function ( key ) {
			if ( '' === params.get( key ) ) {
					params.delete( key );
			}
		}
	);

	params.set( 'sert_paged', '1' );
	params.set( 'non_paged', '1' );

	var url    = new URL( window.location.href );
	url.search = params.toString();
	window.history.pushState( {}, '', url );
}

/**
 * Handle filter form submit through the AJAX endpoint.
 *
 * @param {SubmitEvent} event Submit event.
 */
function fcOnFilterSubmit( event ) {
	event.preventDefault();

	var form     = event.currentTarget;
	var data     = new FormData( form );
	var endpoint = form.getAttribute( 'data-fc-ajax' );

	data.set( 'action', 'fc_filter' );
	data.set( 'sert_paged', '1' );
	data.set( 'non_paged', '1' );
	fcFilterStatus( form, 'Memuat...' );

	window.fetch(
		endpoint,
		{
			method: 'POST',
			credentials: 'same-origin',
			body: data,
		}
	)
		.then(
			function ( response ) {
				if ( ! response.ok ) {
						throw new Error( 'request failed' );
				}
				return response.json();
			}
		)
		.then(
			function ( result ) {
				if ( ! result || ! result.success || ! result.data ) {
						throw new Error( 'invalid response' );
				}
				fcApplyFilter( result.data, form );
				fcFilterStatus( form, '' );
			}
		)
		.catch(
			function () {
				fcFilterStatus( form, '' );
				form.submit();
			}
		);
}

/**
 * Initialise the AJAX filter.
 */
function fcInitFilter() {
	var form = document.getElementById( 'fc-filter-form' );

	if ( ! form || ! window.fetch || ! window.URLSearchParams ) {
		return;
	}

	form.addEventListener( 'submit', fcOnFilterSubmit );
}

/**
 * Toggle one accordion panel.
 *
 * @param {HTMLButtonElement} trigger Trigger button.
 */
function fcToggleAccordion( trigger ) {
	var panelId = trigger.getAttribute( 'aria-controls' );
	var panel   = panelId ? document.getElementById( panelId ) : null;

	if ( ! panel ) {
		return;
	}

	var expanded = 'true' === trigger.getAttribute( 'aria-expanded' );
	trigger.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
	panel.hidden = expanded;
}

/**
 * Initialise the curriculum accordion.
 */
function fcInitAccordion() {
	var roots = document.querySelectorAll( '[data-fc-accordion]' );

	Array.prototype.forEach.call(
		roots,
		function ( root ) {
			var triggers = root.querySelectorAll( '.fc-accordion__trigger' );

			Array.prototype.forEach.call(
				triggers,
				function ( trigger, index ) {
					var panelId = trigger.getAttribute( 'aria-controls' );
					var panel   = panelId ? document.getElementById( panelId ) : null;

					if ( panel && index > 0 ) {
						panel.hidden = true;
						trigger.setAttribute( 'aria-expanded', 'false' );
					}

					trigger.addEventListener(
						'click',
						function () {
							fcToggleAccordion( trigger );
						}
					);
				}
			);
		}
	);
}

/**
 * Highlight the detail tab for the section in view.
 */
function fcInitTabs() {
	var links = document.querySelectorAll( '.fc-detail-tabs__link[href^="#"]' );

	if ( ! links.length || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	var setActive = function ( active ) {
		Array.prototype.forEach.call(
			links,
			function ( link ) {
				var on = link === active;
				link.classList.toggle( 'is-active', on );

				if ( on ) {
					link.setAttribute( 'aria-current', 'true' );
				} else {
					link.removeAttribute( 'aria-current' );
				}
			}
		);
	};

	var observer = new IntersectionObserver(
		function ( entries ) {
			entries.forEach(
				function ( entry ) {
					if ( ! entry.isIntersecting ) {
						return;
					}

					Array.prototype.forEach.call(
						links,
						function ( link ) {
							if ( '#' + entry.target.id === link.getAttribute( 'href' ) ) {
								setActive( link );
							}
						}
					);
				}
			);
		},
		{ rootMargin: '-140px 0px -55% 0px', threshold: 0 }
	);

	Array.prototype.forEach.call(
		links,
		function ( link ) {
			var section = document.getElementById( link.getAttribute( 'href' ).slice( 1 ) );

			if ( ! section ) {
				return;
			}

			observer.observe( section );
			link.addEventListener(
				'click',
				function () {
					setActive( link );
				}
			);
		}
	);
}

/**
 * Show one wizard step and hide the rest.
 *
 * @param {HTMLFormElement} form Wizard form.
 * @param {number}          step Step number.
 */
function fcWizardShow( form, step ) {
	var steps = form.querySelectorAll( '[data-fc-step]' );

	Array.prototype.forEach.call(
		steps,
		function ( el ) {
			el.hidden = Number( el.getAttribute( 'data-fc-step' ) ) !== step;
		}
	);
}

/**
 * Remove the inline error from a field.
 *
 * @param {HTMLElement} field Field element.
 */
function fcWizardClearError( field ) {
	var wrapper = field.closest( '.fc-field' );

	field.removeAttribute( 'aria-invalid' );
	field.removeAttribute( 'aria-describedby' );

	if ( ! wrapper ) {
		return;
	}

	wrapper.classList.remove( 'has-error' );
	var error = wrapper.querySelector( '.fc-form-error' );

	if ( error ) {
		error.remove();
	}
}

/**
 * Add an inline error to a field.
 *
 * @param {HTMLElement} field   Field element.
 * @param {string}      message Error text.
 */
function fcWizardShowError( field, message ) {
	var wrapper = field.closest( '.fc-field' );

	if ( ! wrapper ) {
		return;
	}

	fcWizardClearError( field );

	var error         = document.createElement( 'p' );
	error.className   = 'fc-form-error';
	error.id          = ( field.id || field.name ) + '-error';
	error.textContent = message;

	wrapper.appendChild( error );
	wrapper.classList.add( 'has-error' );
	field.setAttribute( 'aria-invalid', 'true' );
	field.setAttribute( 'aria-describedby', error.id );
}

/**
 * Validate every visible field inside one step.
 *
 * @param {HTMLFormElement} form Wizard form.
 * @param {number}          step Step number.
 * @return {boolean} True when the step is valid.
 */
function fcWizardValidateStep( form, step ) {
	var current = form.querySelector( '[data-fc-step="' + step + '"]' );

	if ( ! current ) {
		return true;
	}

	var fields = current.querySelectorAll( '.fc-field__input' );
	var valid  = true;
	var first  = null;

	Array.prototype.forEach.call(
		fields,
		function ( field ) {
			fcWizardClearError( field );

			if ( field.checkValidity() ) {
				return;
			}

			fcWizardShowError( field, field.validationMessage );
			valid = false;

			if ( ! first ) {
				first = field;
			}
		}
	);

	if ( first && first.offsetParent !== null ) {
		first.focus();
	}

	return valid;
}

/**
 * Validate all steps and return the first invalid step.
 *
 * @param {HTMLFormElement} form Wizard form.
 * @return {number} Step number, or 0 when all are valid.
 */
function fcWizardValidateAll( form ) {
	var steps = form.querySelectorAll( '[data-fc-step]' );
	var total = steps.length;

	for ( var i = 0; i < total; i++ ) {
		var step = Number( steps[ i ].getAttribute( 'data-fc-step' ) );

		if ( ! fcWizardValidateStep( form, step ) ) {
			return step;
		}
	}

	return 0;
}

/**
 * Fill the review step from the current form values.
 *
 * @param {HTMLFormElement} form Wizard form.
 */
function fcWizardSummary( form ) {
	var target = form.querySelector( '[data-fc-summary]' );

	if ( ! target ) {
		return;
	}

	target.textContent = '';

	Array.prototype.forEach.call(
		form.querySelectorAll( '.fc-field__input' ),
		function ( field ) {
			if ( ! field.name || 'fc_website' === field.name ) {
				return;
			}

			var wrapper = field.closest( '.fc-field' );
			var labelEl = wrapper ? wrapper.querySelector( '.fc-field__label' ) : null;
			var label   = labelEl ? labelEl.textContent.replace( '*', '' ).trim() : field.name;
			var value   = field.value ? String( field.value ).trim() : '';

			if ( '' === value ) {
				value = '—';
			}

			var dt         = document.createElement( 'dt' );
			dt.textContent = label;

			var dd         = document.createElement( 'dd' );
			dd.textContent = value;

			target.appendChild( dt );
			target.appendChild( dd );
		}
	);
}

/**
 * Show a toast message.
 *
 * @param {string} message Message text.
 * @param {string} type    `success` or `error`.
 */
function fcWizardToast( message, type ) {
	var toast = document.querySelector( '[data-fc-toast]' );

	if ( ! toast ) {
		return;
	}

	toast.textContent = message;
	toast.className   = 'fc-toast fc-toast--' + type;
	toast.hidden      = false;

	window.clearTimeout( fcToastTimer );
	fcToastTimer = window.setTimeout(
		function () {
			toast.hidden = true;
		},
		4000
	);
}

/**
 * Render server validation errors next to their fields.
 *
 * @param {HTMLFormElement} form   Wizard form.
 * @param {Object}          errors Field name => message.
 */
function fcWizardShowErrors( form, errors ) {
	var firstStep = 0;

	Object.keys( errors ).forEach(
		function ( name ) {
			var field = form.querySelector( '[name="' + name + '"]' );

			if ( ! field ) {
				return;
			}

			fcWizardShowError( field, errors[ name ] );

			var step = field.closest( '[data-fc-step]' );
			var num  = step ? Number( step.getAttribute( 'data-fc-step' ) ) : 0;

			if ( ! firstStep && num ) {
				firstStep = num;
			}
		}
	);

	if ( ! firstStep ) {
		return;
	}

	fcWizardShow( form, firstStep );

	var focus = form.querySelector( '[data-fc-step="' + firstStep + '"] .fc-field.has-error .fc-field__input' );
	if ( focus ) {
		focus.focus();
	}
}

/**
 * Submit the wizard through AJAX.
 *
 * @param {HTMLFormElement} form Wizard form.
 */
function fcWizardSubmit( form ) {
	var endpoint = form.getAttribute( 'data-fc-ajax' );
	var submit   = form.querySelector( '[type="submit"]' );
	var data     = new FormData( form );

	data.set( 'action', 'fc_pendaftaran' );

	if ( submit ) {
		submit.disabled = true;
	}

	window.fetch(
		endpoint,
		{
			method: 'POST',
			credentials: 'same-origin',
			body: data,
		}
	)
		.then(
			function ( response ) {
				return response.json().then(
					function ( body ) {
						return { ok: response.ok, body: body };
					}
				);
			}
		)
		.then(
			function ( result ) {
				if ( result.body && result.body.success && result.body.data ) {
					form.hidden = true;

					var success = document.querySelector( '[data-fc-success]' );
					if ( success ) {
						success.hidden = false;
					}

					fcWizardToast( result.body.data.message || 'Pendaftaran berhasil dikirim.', 'success' );
					return;
				}

				var payload = result.body && result.body.data ? result.body.data : {};
				var errors  = payload.errors || {};

				if ( Object.keys( errors ).length ) {
					fcWizardShowErrors( form, errors );
				}

				fcWizardToast( payload.message || 'Pendaftaran gagal. Periksa kembali data Anda.', 'error' );

				if ( submit ) {
					submit.disabled = false;
				}
			}
		)
		.catch(
			function () {
				if ( submit ) {
					submit.disabled = false;
				}
				fcWizardToast( 'Koneksi gagal. Coba lagi.', 'error' );
			}
		);
}

/**
 * Initialise the registration wizard.
 */
function fcInitWizard() {
	var form = document.querySelector( '[data-fc-wizard]' );

	if ( ! form || ! window.fetch || ! window.FormData ) {
		return;
	}

	var steps   = form.querySelectorAll( '[data-fc-step]' );
	var step    = 1;
	var maxStep = 0;

	Array.prototype.forEach.call(
		steps,
		function ( el, index ) {
			maxStep = Math.max( maxStep, Number( el.getAttribute( 'data-fc-step' ) ) || 0 );

			if ( index > 0 ) {
				el.hidden = true;
			}
		}
	);

	Array.prototype.forEach.call(
		form.querySelectorAll( '[data-fc-next]' ),
		function ( button ) {
			button.addEventListener(
				'click',
				function () {
					if ( ! fcWizardValidateStep( form, step ) ) {
						return;
					}

					step = Math.min( maxStep, step + 1 );

					if ( step === maxStep ) {
						fcWizardSummary( form );
					}

					fcWizardShow( form, step );
				}
			);
		}
	);

	Array.prototype.forEach.call(
		form.querySelectorAll( '[data-fc-prev]' ),
		function ( button ) {
			button.addEventListener(
				'click',
				function () {
					step = Math.max( 1, step - 1 );
					fcWizardShow( form, step );
				}
			);
		}
	);

	form.addEventListener(
		'submit',
		function ( event ) {
			event.preventDefault();

			var invalid = fcWizardValidateAll( form );

			if ( invalid ) {
				step = invalid;
				fcWizardShow( form, step );

				var focus = form.querySelector( '[data-fc-step="' + step + '"] .fc-field.has-error .fc-field__input' );
				if ( focus ) {
					focus.focus();
				}

				return;
			}

			fcWizardSummary( form );
			fcWizardSubmit( form );
		}
	);
}

/**
 * Reveal sections as they enter the viewport.
 */
function fcInitReveal() {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	if ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var targets = document.querySelectorAll( '.fc-section, .fc-detail-section, .fc-filter__form' );

	if ( ! targets.length ) {
		return;
	}

	var observer = new IntersectionObserver(
		function ( entries ) {
			entries.forEach(
				function ( entry ) {
					if ( ! entry.isIntersecting ) {
						return;
					}

					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				}
			);
		},
		{ threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
	);

	Array.prototype.forEach.call(
		targets,
		function ( target, index ) {
			target.classList.add( 'fc-reveal' );
			target.style.transitionDelay = ( Math.min( index % 6, 5 ) * 40 ) + 'ms';
			observer.observe( target );
		}
	);
}

/**
 * Boot front-end behaviour.
 */
function fcBoot() {
	fcInitSearch();
	fcInitNav();
	fcInitFilter();
	fcInitAccordion();
	fcInitTabs();
	fcInitWizard();
	fcInitReveal();
}

window.FC = {
	init: fcBoot,
};

document.addEventListener( 'DOMContentLoaded', fcBoot );
