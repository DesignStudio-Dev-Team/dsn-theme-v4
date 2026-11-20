/**
 * Theme Options admin page + Location/Page edit screens + Menus screen:
 * tab switching, color field sync, and the various add/remove-row
 * repeaters. No framework — plain JS only.
 *
 * One dependency this file genuinely can't remove: the "Select Image" /
 * "Select Video" buttons open WordPress core's media library modal
 * (`wp.media`), which is built on Backbone.js and requires jQuery — that's
 * WordPress's own dependency chain (triggered by `wp_enqueue_media()` in
 * PHP), not something this file asks for. This file itself never touches
 * jQuery directly; it only calls `wp.media(...)`, the same as any other
 * plain-JS code would.
 */
( function () {
	'use strict';

	function safeInit( fn ) {
		try {
			fn();
		} catch ( err ) {
			if ( window.console && console.error ) {
				console.error( 'DSN admin JS error in ' + fn.name + ':', err );
			}
		}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		[
			initColorFields,
			initTabs,
			initHoursRepeaters,
			initNavMenuImagePicker,
			initMenuImageRepeaters,
			initMenuMediaTypeToggle,
			initSplitPageMediaPickers,
			initSplitPageMediaTypeToggle,
			initSlideRepeaters,
			initSocialLinksRepeater,
			initPromoMessageRepeaters,
			initLocationRepeaters,
			initTypographyPreview,
			initNotificationPreview,
			initNotificationBgTypeToggle,
			initProductReserveOverrideToggle,
			initNotificationBgColorPreset,
			initFontFamilyPreview,
			initDragReorder,
			initShopPickerRepeaters,
			initProductSpecsRepeater
		].forEach( safeInit );
	} );

	/**
	 * Color fields: a native <input type="color"> swatch paired with the
	 * existing hex text input, kept in sync both ways. This replaces
	 * WordPress's wp-color-picker widget (which is jQuery/Iris-based) with
	 * something that needs no library at all — the color-picking UI itself
	 * is the browser's own native color dialog.
	 *
	 * Event-delegated on `document` (rather than binding to each pair found
	 * at page load) so color fields inside a dynamically-added slide/social
	 * link/location row work immediately too, with no extra binding needed
	 * when a row is cloned.
	 */
	function initColorFields() {
		var hexPattern = /^#[0-9a-fA-F]{6}$/;

		document.addEventListener( 'input', function ( e ) {
			if ( e.target.classList.contains( 'dsn-color-swatch' ) ) {
				var textInput = e.target.parentElement ? e.target.parentElement.querySelector( '.dsn-color-field' ) : null;
				if ( textInput ) {
					textInput.value = e.target.value;
				}
				return;
			}

			if ( e.target.classList.contains( 'dsn-color-field' ) ) {
				var swatch = e.target.parentElement ? e.target.parentElement.querySelector( '.dsn-color-swatch' ) : null;
				if ( swatch && hexPattern.test( e.target.value ) ) {
					swatch.value = e.target.value;
				}
			}
		} );
	}

	/**
	 * Theme Options tabs (General / Header / Homepage Hero / Footer / Colors).
	 */
	function initTabs() {
		var tabs = document.querySelectorAll( '.dsn-tabs .nav-tab' );
		if ( ! tabs.length ) {
			return;
		}
		var panels = document.querySelectorAll( '.dsn-tab-panel' );

		function activate( tab ) {
			tabs.forEach( function ( t ) {
				t.classList.remove( 'nav-tab-active' );
			} );
			tab.classList.add( 'nav-tab-active' );

			panels.forEach( function ( panel ) {
				panel.style.display = 'none';
			} );
			var targetPanel = document.getElementById( tab.getAttribute( 'data-tab' ) );
			if ( targetPanel ) {
				targetPanel.style.display = '';
			}
		}

		tabs.forEach( function ( tab ) {
			tab.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				activate( tab );
			} );
		} );

		// Deep-link support — e.g. the Notification Bar edit page's "Back
		// to Notifications" link points at #tab-notifications, and Save
		// (below) round-trips the active tab through the same hash, so
		// landing back here reopens whichever tab was active instead of
		// always defaulting to General.
		if ( window.location.hash ) {
			var hashTab = document.querySelector( '.dsn-tabs .nav-tab[data-tab="' + window.location.hash.slice( 1 ) + '"]' );
			if ( hashTab ) {
				activate( hashTab );
			}
		}

		// Carry the active tab through the Settings API's own save/redirect
		// round trip: options.php redirects back to whatever URL is in the
		// _wp_http_referer hidden field (added by settings_fields()), and a
		// hash on THAT redirect target is one of the few request details a
		// server-side redirect can still hand back to the browser — appending
		// it here just before submit is what the "Deep-link support" block
		// above then reads on the resulting page load.
		var form = document.querySelector( '.dsn-options-wrap form[action="options.php"]' );
		var refererField = form ? form.querySelector( 'input[name="_wp_http_referer"]' ) : null;
		if ( form && refererField ) {
			form.addEventListener( 'submit', function () {
				var activeTab = document.querySelector( '.dsn-tabs .nav-tab-active' );
				if ( ! activeTab ) {
					return;
				}
				refererField.value = refererField.value.split( '#' )[ 0 ] + '#' + activeTab.getAttribute( 'data-tab' );
			} );
		}
	}

	/**
	 * Day/time hours repeater: "+ Add Row" clones a hidden <template> row
	 * into the list; each row's remove button deletes it (or, if it's the
	 * last row left, just clears its inputs instead of leaving zero rows).
	 * Works for every repeater on the page — Theme Options General tab and
	 * each row of the Locations repeater (see initLocationRepeaters) both
	 * use the same markup.
	 *
	 * Event-delegated on `document` (rather than binding to each repeater
	 * found at page load) so an hours repeater nested inside a
	 * dynamically-added Location row works immediately too, same reasoning
	 * as initColorFields.
	 */
	function initHoursRepeaters() {
		document.addEventListener( 'click', function ( e ) {
			var addBtn = e.target.closest( '[data-hours-add]' );
			if ( addBtn ) {
				var repeater = addBtn.closest( '[data-hours-repeater]' );
				if ( ! repeater ) {
					return;
				}
				var rowsContainer = repeater.querySelector( '.dsn-hours-repeater-rows' );
				var template = repeater.querySelector( '[data-hours-row-template]' );
				if ( ! rowsContainer || ! template || ! template.content ) {
					return;
				}
				rowsContainer.appendChild( template.content.cloneNode( true ) );
				var newRow = rowsContainer.lastElementChild;
				var firstInput = newRow ? newRow.querySelector( 'input' ) : null;
				if ( firstInput ) {
					firstInput.focus();
				}
				return;
			}

			var removeBtn = e.target.closest( '[data-hours-remove]' );
			if ( ! removeBtn ) {
				return;
			}
			var row = removeBtn.closest( '[data-hours-row]' );
			var rowsContainer2 = removeBtn.closest( '.dsn-hours-repeater-rows' );
			if ( ! row || ! rowsContainer2 ) {
				return;
			}
			if ( rowsContainer2.children.length > 1 ) {
				row.remove();
			} else {
				row.querySelectorAll( 'input' ).forEach( function ( input ) {
					input.value = '';
				} );
			}
		} );
	}

	/**
	 * Image picker for the "Image" field added to each nav menu item
	 * (Appearance → Menus). Event delegation on `document` rather than
	 * binding to elements found on page load, because nav-menus.php adds
	 * new menu items via AJAX — a menu item added after the page loads
	 * needs its picker buttons to work too, and delegation covers that
	 * automatically without re-binding anything.
	 */
	function initNavMenuImagePicker() {
		if ( 'undefined' === typeof wp || ! wp.media ) {
			return;
		}

		document.addEventListener( 'click', function ( e ) {
			var selectBtn = e.target.closest( '.dsn-menu-image-select' );
			if ( selectBtn ) {
				e.preventDefault();
				var wrapper = selectBtn.closest( '.dsn-menu-image-picker' );
				if ( ! wrapper ) {
					return;
				}
				var preview = wrapper.querySelector( '.dsn-menu-image-preview' );
				var input   = wrapper.querySelector( '.dsn-menu-image-id' );
				var remove  = wrapper.querySelector( '.dsn-menu-image-remove' );
				var strings = window.dsnAdminOptionsStrings || {};

				var frame = wp.media( {
					title: strings.selectImageTitle || 'Select Image',
					button: { text: strings.selectImageButton || 'Use this image' },
					multiple: false
				} );

				// A brand new frame instance shouldn't inherit whatever was
				// selected in a previous frame (e.g. for a different row's
				// picker) — explicitly clear it on open rather than trusting
				// it starts empty, since accepting an already-highlighted
				// attachment without deliberately picking a new one is a
				// plausible way a row could end up with the wrong image.
				frame.on( 'open', function () {
					frame.state().get( 'selection' ).reset();
				} );

				frame.on( 'select', function () {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					var previewUrl = ( attachment.sizes && attachment.sizes.thumbnail )
						? attachment.sizes.thumbnail.url
						: attachment.url;

					if ( input ) {
						input.value = attachment.id;
					}
					if ( preview ) {
						preview.setAttribute( 'src', previewUrl );
						preview.style.display = 'inline-block';
					}
					if ( remove ) {
						remove.style.display = '';
					}
				} );

				frame.open();
				return;
			}

			var removeBtn = e.target.closest( '.dsn-menu-image-remove' );
			if ( removeBtn ) {
				e.preventDefault();
				var removeWrapper = removeBtn.closest( '.dsn-menu-image-picker' );
				if ( ! removeWrapper ) {
					return;
				}
				var idInput  = removeWrapper.querySelector( '.dsn-menu-image-id' );
				var previewEl = removeWrapper.querySelector( '.dsn-menu-image-preview' );
				if ( idInput ) {
					idInput.value = '';
				}
				if ( previewEl ) {
					previewEl.style.display = 'none';
					previewEl.setAttribute( 'src', '' );
				}
				removeBtn.style.display = 'none';
			}
		} );
	}

	/**
	 * Per-menu-item images repeater ("+ Add Image" / remove row) — each row
	 * is its own .dsn-menu-image-picker, already handled unmodified by
	 * initNavMenuImagePicker() above (it doesn't care whether its hidden
	 * input posts as a scalar or one entry of a `[]` array). Same
	 * event-delegated add/remove pattern as initSlideRepeaters, scoped to
	 * `.dsn-menu-images-repeater` so it works independently for however
	 * many menu items are open on the page at once, added dynamically by
	 * nav-menus.php's own AJAX or not.
	 */
	function initMenuImageRepeaters() {
		document.addEventListener( 'click', function ( e ) {
			var addBtn = e.target.closest( '[data-menu-images-add]' );
			if ( addBtn ) {
				var repeater = addBtn.closest( '[data-menu-images-repeater]' );
				if ( ! repeater ) {
					return;
				}
				var rowsContainer = repeater.querySelector( '.dsn-menu-images-repeater-rows' );
				var template = repeater.querySelector( '[data-menu-images-row-template]' );
				if ( ! rowsContainer || ! template || ! template.content ) {
					return;
				}
				var newRow = template.content.cloneNode( true );
				// Explicitly blank the new row's own picker state rather than
				// trusting the cloned markup's value="0" attribute as-is —
				// belt-and-suspenders against a new row ever starting out
				// showing a previous row's image (e.g. a leftover selection
				// on a media modal that's reused rather than recreated).
				var newInput = newRow.querySelector( '.dsn-menu-image-id' );
				var newPreview = newRow.querySelector( '.dsn-menu-image-preview' );
				var newRemove = newRow.querySelector( '.dsn-menu-image-remove' );
				if ( newInput ) {
					newInput.value = '';
				}
				if ( newPreview ) {
					newPreview.style.display = 'none';
					newPreview.setAttribute( 'src', '' );
				}
				if ( newRemove ) {
					newRemove.style.display = 'none';
				}
				rowsContainer.appendChild( newRow );
				return;
			}

			var removeBtn = e.target.closest( '[data-menu-image-row-remove]' );
			if ( ! removeBtn ) {
				return;
			}
			var row = removeBtn.closest( '[data-menu-image-row]' );
			var rowsContainer2 = removeBtn.closest( '.dsn-menu-images-repeater-rows' );
			if ( ! row || ! rowsContainer2 ) {
				return;
			}
			if ( rowsContainer2.children.length > 1 ) {
				row.remove();
			} else {
				// Last row left — clear its image instead of leaving zero rows.
				var idInput = row.querySelector( '.dsn-menu-image-id' );
				var previewEl = row.querySelector( '.dsn-menu-image-preview' );
				var removeImgBtn = row.querySelector( '.dsn-menu-image-remove' );
				if ( idInput ) {
					idInput.value = '';
				}
				if ( previewEl ) {
					previewEl.style.display = 'none';
					previewEl.setAttribute( 'src', '' );
				}
				if ( removeImgBtn ) {
					removeImgBtn.style.display = 'none';
				}
			}
		} );
	}

	/**
	 * Per-menu-item media type toggle (Image(s) vs Video, in each menu
	 * item's own custom fields). Deliberately its OWN data attribute/class
	 * pair — data-dsn-menu-media-type-radio / .dsn-menu-media-row — rather
	 * than reusing the Homepage Hero's data-dsn-media-type-radio /
	 * .dsn-split-media-row (initSplitPageMediaTypeToggle() below): that one
	 * queries ALL matching rows/radios on the page with no scoping, which
	 * is fine when there's exactly one such toggle on the page (Hero tab,
	 * a single post's Split Page meta box) but would be wrong here, where
	 * many menu items each need their own independent toggle — scoped to
	 * the specific item's own .dsn-menu-media-group instead.
	 */
	function initMenuMediaTypeToggle() {
		function updateVisibility( group ) {
			var checked = group.querySelector( '[data-dsn-menu-media-type-radio]:checked' );
			var selected = checked ? checked.value : 'image';
			group.querySelectorAll( '.dsn-menu-media-row' ).forEach( function ( row ) {
				row.style.display = row.getAttribute( 'data-media-type' ) === selected ? '' : 'none';
			} );
		}

		document.addEventListener( 'change', function ( e ) {
			if ( ! e.target.matches( '[data-dsn-menu-media-type-radio]' ) ) {
				return;
			}
			var group = e.target.closest( '.dsn-menu-media-group' );
			if ( group ) {
				updateVisibility( group );
			}
		} );
	}

	/**
	 * Image/video picker for the "Interest Form Content" meta box and the
	 * Homepage Hero tab: one picker for a background/logo/slide image, one
	 * for video, all sharing this same generic handler via the
	 * `.dsn-media-picker` wrapper's data-media-type attribute — image
	 * pickers preview a thumbnail, video pickers show the filename instead
	 * (there's no simple inline video thumbnail to grab from the media
	 * library the way there is for images).
	 */
	function initSplitPageMediaPickers() {
		if ( 'undefined' === typeof wp || ! wp.media ) {
			return;
		}

		document.addEventListener( 'click', function ( e ) {
			var selectBtn = e.target.closest( '.dsn-media-select' );
			if ( selectBtn ) {
				e.preventDefault();
				var wrapper = selectBtn.closest( '.dsn-media-picker' );
				if ( ! wrapper ) {
					return;
				}
				var mediaType   = wrapper.getAttribute( 'data-media-type' );
				var input       = wrapper.querySelector( '.dsn-media-id' );
				var remove      = wrapper.querySelector( '.dsn-media-remove' );
				var imgPreview  = wrapper.querySelector( '.dsn-media-preview' );
				var fileLabel   = wrapper.querySelector( '.dsn-media-filename' );
				var strings     = window.dsnAdminOptionsStrings || {};

				var frame = wp.media( {
					title: 'video' === mediaType
						? ( strings.selectVideoTitle || 'Select Video' )
						: ( strings.selectImageTitle || 'Select Image' ),
					button: { text: strings.selectImageButton || 'Use this' },
					multiple: false,
					library: { type: 'video' === mediaType ? 'video' : 'image' }
				} );

				frame.on( 'select', function () {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					if ( input ) {
						input.value = attachment.id;
					}

					if ( 'video' === mediaType ) {
						if ( fileLabel ) {
							fileLabel.textContent = attachment.filename || attachment.title || '';
						}
					} else if ( imgPreview ) {
						var previewUrl = ( attachment.sizes && attachment.sizes.thumbnail )
							? attachment.sizes.thumbnail.url
							: attachment.url;
						imgPreview.setAttribute( 'src', previewUrl );
						imgPreview.style.display = 'inline-block';
					}
					if ( remove ) {
						remove.style.display = '';
					}
					// Lets anything watching this picker (e.g.
					// initNotificationPreview()'s Image-type live preview)
					// react immediately — wp.media's own selection doesn't
					// otherwise fire a normal DOM event.
					if ( input ) {
						input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
					}
				} );

				frame.open();
				return;
			}

			var removeBtn = e.target.closest( '.dsn-media-remove' );
			if ( removeBtn ) {
				e.preventDefault();
				var removeWrapper = removeBtn.closest( '.dsn-media-picker' );
				if ( ! removeWrapper ) {
					return;
				}
				var idInput   = removeWrapper.querySelector( '.dsn-media-id' );
				var previewEl = removeWrapper.querySelector( '.dsn-media-preview' );
				var fileEl    = removeWrapper.querySelector( '.dsn-media-filename' );
				if ( idInput ) {
					idInput.value = '';
					idInput.dispatchEvent( new Event( 'change', { bubbles: true } ) );
				}
				if ( previewEl ) {
					previewEl.style.display = 'none';
					previewEl.setAttribute( 'src', '' );
				}
				if ( fileEl ) {
					fileEl.textContent = '';
				}
				removeBtn.style.display = 'none';
			}
		} );
	}

	/**
	 * Shows only the Image row or the Video row in the "Interest Form
	 * Content" meta box and the Homepage Hero tab, matching whichever
	 * Media Type radio is checked — showing both at once is confusing
	 * since only one is ever actually used.
	 */
	function initSplitPageMediaTypeToggle() {
		var radios = document.querySelectorAll( '[data-dsn-media-type-radio]' );
		if ( ! radios.length ) {
			return;
		}

		function updateVisibility() {
			var checked  = Array.prototype.filter.call( radios, function ( r ) {
				return r.checked;
			} )[0];
			var selected = checked ? checked.value : null;

			document.querySelectorAll( '.dsn-split-media-row' ).forEach( function ( row ) {
				row.style.display = row.getAttribute( 'data-media-type' ) === selected ? '' : 'none';
			} );
		}

		radios.forEach( function ( radio ) {
			radio.addEventListener( 'change', updateVisibility );
		} );
		updateVisibility();
	}

	/**
	 * Typography tab: each element/breakpoint row's three dropdowns (Font
	 * Size, Font Weight, Line Height — all sharing the .dsn-typo-select
	 * class) live-update that row's own Preview cell as they're changed, so
	 * an admin can see the effect immediately instead of only after saving
	 * and reloading the front end. Event-delegated on `document` for the
	 * same reason as the other repeaters here — no per-row binding needed.
	 */
	function initTypographyPreview() {
		document.addEventListener( 'change', function ( e ) {
			if ( ! e.target.classList.contains( 'dsn-typo-select' ) ) {
				return;
			}
			var row = e.target.closest( 'tr' );
			if ( ! row ) {
				return;
			}
			var preview = row.querySelector( '[data-typo-preview]' );
			var selects = row.querySelectorAll( '.dsn-typo-select' );
			if ( ! preview || selects.length < 3 ) {
				return;
			}
			// Column order is fixed (Size, Weight, Line Height — see
			// dsn_render_options_page()'s Typography tab), so position is a
			// reliable way to tell the three dropdowns apart here.
			preview.style.fontSize   = selects[0].value || '';
			preview.style.fontWeight = selects[1].value || '';
			preview.style.lineHeight = selects[2].value || '';
		} );
	}

	/**
	 * Typography tab's Font Family selects (Display/Body): a sample-text
	 * preview next to each one, live-updated to the selected font as soon
	 * as it's picked. Since these are Google Fonts, the admin page doesn't
	 * have them loaded by default (only whatever's currently saved gets
	 * enqueued on the front end) — this lazily injects a <link> for
	 * whichever font is selected, once each, the first time it's needed,
	 * so switching between options doesn't re-fetch anything already
	 * loaded. DSN_FONT_DATA (localized inline, see the Typography tab
	 * markup) maps each option value to its Google Fonts URL fragment and
	 * CSS font-family value.
	 */
	function initFontFamilyPreview() {
		if ( 'undefined' === typeof window.DSN_FONT_DATA ) {
			return;
		}
		var loadedFonts = {};

		function ensureFontLoaded( key ) {
			var font = window.DSN_FONT_DATA[ key ];
			if ( ! font || loadedFonts[ key ] ) {
				return;
			}
			loadedFonts[ key ] = true;
			var link = document.createElement( 'link' );
			link.rel = 'stylesheet';
			link.href = 'https://fonts.googleapis.com/css2?family=' + font.google + '&display=swap';
			document.head.appendChild( link );
		}

		function updatePreview( select ) {
			var preview = select.parentElement ? select.parentElement.querySelector( '[data-font-preview]' ) : null;
			if ( ! preview ) {
				return;
			}
			var font = window.DSN_FONT_DATA[ select.value ];
			if ( ! font ) {
				return;
			}
			ensureFontLoaded( select.value );
			preview.style.fontFamily = font.family;
		}

		document.querySelectorAll( '[data-font-family-select]' ).forEach( function ( select ) {
			updatePreview( select );
			select.addEventListener( 'change', function () {
				updatePreview( select );
			} );
		} );
	}

	/**
	 * Live styled preview inside each notification bar row (the colored
	 * strip visible whether the row's <details> is open or closed — see
	 * dsn_notification_repeater_row_html()) — kept in sync with the
	 * Message/Link/Colors/Text Size fields as they're edited. Matches
	 * fields by name suffix (e.g. "[message]") rather than needing extra
	 * data attributes on every input, so this doesn't have to change if
	 * a field's exact name prefix/index does.
	 */
	function initNotificationPreview() {
		var TEXT_SIZES = { small: '12px', normal: '14px', large: '18px' };

		function fieldValue( row, suffix ) {
			var el = row.querySelector( '[name$="' + suffix + '"]' );
			if ( ! el ) {
				return '';
			}
			return 'checkbox' === el.type ? ( el.checked ? '1' : '0' ) : el.value;
		}

		function updatePreview( row ) {
			var preview = row.querySelector( '[data-notification-preview]' );
			if ( ! preview ) {
				return;
			}

			var color   = fieldValue( row, '[text_color]' ) || '#ffffff';
			var size    = TEXT_SIZES[ fieldValue( row, '[text_size]' ) ] || TEXT_SIZES.normal;
			var message = fieldValue( row, '[message]' );
			var linkText   = fieldValue( row, '[link_text]' );
			var asButton   = '1' === fieldValue( row, '[link_as_button]' );
			var buttonColor = fieldValue( row, '[button_color]' ) || '#c1481f';
			var buttonTextColor = fieldValue( row, '[button_text_color]' ) || '#ffffff';

			// Clear every previous type's styling before applying the
			// current one — otherwise switching from, say, Gradient back
			// to Color could leave a stale background-image showing
			// through, since setting one background-* longhand doesn't
			// reset the others.
			preview.style.background = '';
			preview.style.backgroundImage = '';
			preview.className = preview.className.replace( /\bdsn-notif-texture-\S+/g, '' );

			var bgType = fieldValue( row, '[bg_type]' ) || 'color';
			if ( 'gradient' === bgType ) {
				var c1 = fieldValue( row, '[gradient_color_1]' ) || '#c1481f';
				var c2 = fieldValue( row, '[gradient_color_2]' ) || '#9c3a17';
				var directionMap = { right: 'to right', left: 'to left', bottom: 'to bottom', diagonal: '135deg' };
				var direction = directionMap[ fieldValue( row, '[gradient_direction]' ) ] || 'to right';
				preview.style.backgroundImage = 'linear-gradient(' + direction + ',' + c1 + ',' + c2 + ')';
			} else if ( 'texture' === bgType ) {
				preview.style.background = fieldValue( row, '[bg_color]' ) || '#c1481f';
				preview.className += ' dsn-notif-texture-' + ( fieldValue( row, '[bg_texture]' ) || 'dots' );
			} else if ( 'image' === bgType ) {
				var desktopPreviewImg = row.querySelector( '[data-notification-bg-image="desktop"] .dsn-media-preview' );
				var imgSrc = desktopPreviewImg && desktopPreviewImg.style.display !== 'none' ? desktopPreviewImg.getAttribute( 'src' ) : '';
				if ( imgSrc ) {
					preview.style.backgroundImage = 'url(' + imgSrc + ')';
					preview.style.backgroundSize = 'cover';
					preview.style.backgroundPosition = 'center';
				} else {
					preview.style.background = '#c1481f';
				}
			} else {
				preview.style.background = fieldValue( row, '[bg_color]' ) || '#c1481f';
			}

			preview.style.color = color;

			var textEl = preview.querySelector( '[data-notification-preview-text]' );
			if ( textEl ) {
				var previewStrings = window.dsnAdminOptionsStrings || {};
				textEl.textContent = message || previewStrings.notificationPreviewPlaceholder || 'Your message will appear here';
				textEl.style.fontSize = size;
			}

			var linkEl = preview.querySelector( '[data-notification-preview-link]' );
			if ( linkEl ) {
				linkEl.textContent = linkText;
				linkEl.hidden = ! ( linkText && ! asButton );
			}

			var buttonEl = preview.querySelector( '[data-notification-preview-button]' );
			if ( buttonEl ) {
				buttonEl.textContent = linkText;
				buttonEl.style.backgroundColor = buttonColor;
				buttonEl.style.color = buttonTextColor;
				buttonEl.hidden = ! ( linkText && asButton );
			}
		}

		document.addEventListener( 'input', function ( e ) {
			var row = e.target.closest( '[data-notification-row]' );
			if ( row ) {
				updatePreview( row );
			}
		} );
		document.addEventListener( 'change', function ( e ) {
			var row = e.target.closest( '[data-notification-row]' );
			if ( row ) {
				updatePreview( row );
			}
		} );

		document.querySelectorAll( '[data-notification-row]' ).forEach( updatePreview );
	}

	/**
	 * Shows only the field group matching a notification row's selected
	 * Background Type radio (Color/Texture share one group, since Texture
	 * layers its pattern on top of that same Background Color field) —
	 * same event-delegated, data-attribute-driven approach as
	 * initSplitPageMediaTypeToggle(), generalized to allow a row matching
	 * more than one type at once via a space-separated list.
	 */
	function initNotificationBgTypeToggle() {
		function updateVisibility( row ) {
			var checked = row.querySelector( '[data-notification-bg-type-radio]:checked' );
			var selected = checked ? checked.value : 'color';
			row.querySelectorAll( '[data-bg-type]' ).forEach( function ( el ) {
				var types = el.getAttribute( 'data-bg-type' ).split( ' ' );
				el.style.display = types.indexOf( selected ) !== -1 ? '' : 'none';
			} );
		}

		document.addEventListener( 'change', function ( e ) {
			if ( ! e.target.matches( '[data-notification-bg-type-radio]' ) ) {
				return;
			}
			var row = e.target.closest( '[data-notification-row]' );
			if ( row ) {
				updateVisibility( row );
			}
		} );

		document.querySelectorAll( '[data-notification-row]' ).forEach( updateVisibility );
	}

	/**
	 * Product edit screen → "Reserve Drawer" meta box (inc/product-reserve-meta.php):
	 * shows/hides the custom shortcode/heading/description fields based on
	 * the "Use a different form..." checkbox, same show-only-when-relevant
	 * pattern as initNotificationBgTypeToggle() above.
	 */
	function initProductReserveOverrideToggle() {
		var toggle = document.querySelector( '[data-reserve-override-toggle]' );
		var fields = document.querySelectorAll( '[data-reserve-override-fields]' );
		if ( ! toggle || ! fields.length ) {
			return;
		}

		function updateVisibility() {
			fields.forEach( function ( row ) {
				row.style.display = toggle.checked ? '' : 'none';
			} );
		}

		toggle.addEventListener( 'change', updateVisibility );
		updateVisibility();
	}

	/**
	 * The Background Color quick-pick dropdown (dsn_get_notification_color_presets())
	 * next to a notification row's swatch/hex pair — picking one just fills
	 * that swatch/hex field in (which itself then keeps them in sync, via
	 * initColorFields()); the dropdown's own value is never saved.
	 * "Custom…" (an empty value) intentionally does nothing, so it's safe
	 * to pick when picking on the dropdown was just to open it.
	 */
	function initNotificationBgColorPreset() {
		document.addEventListener( 'change', function ( e ) {
			if ( ! e.target.matches( '[data-notification-color-preset]' ) ) {
				return;
			}
			if ( ! e.target.value ) {
				return;
			}
			var wrap = e.target.parentElement;
			if ( ! wrap ) {
				return;
			}
			var swatch = wrap.querySelector( '.dsn-color-swatch' );
			var hexField = wrap.querySelector( '.dsn-color-field' );
			if ( swatch ) {
				swatch.value = e.target.value;
			}
			if ( hexField ) {
				hexField.value = e.target.value;
				hexField.dispatchEvent( new Event( 'input', { bubbles: true } ) ); // Updates the live preview too.
			}
		} );
	}

	/**
	 * Drag-to-reorder for the Notification Bars and Locations repeaters —
	 * grab a row by its ⠿ handle to move it up or down the list. Plain
	 * DOM reordering is all this needs: both repeaters post each row as
	 * its own indexed sub-array (name="...[7][message]" etc, whatever
	 * index it happened to get when added), and the sanitizers
	 * (dsn_sanitize_notification_rows()/dsn_sanitize_location_rows())
	 * just `foreach` over whatever PHP hands them — which follows
	 * submission order (i.e. this DOM order), not the numbers in the
	 * field names — so there's nothing to renumber after a drop.
	 *
	 * The row itself only becomes draggable="true" while the pointer is
	 * down on its handle (toggled on mousedown/dragend) rather than being
	 * permanently draggable — otherwise dragging inside the row's own text
	 * inputs (the location Name field, sitting right in the header) would
	 * fight with native text selection.
	 */
	function initDragReorder() {
		function setUp( containerSelector, rowSelector, handleSelector ) {
			document.querySelectorAll( containerSelector ).forEach( function ( container ) {
				var dragging = null;

				container.addEventListener( 'mousedown', function ( e ) {
					var handle = e.target.closest( handleSelector );
					if ( ! handle ) {
						return;
					}
					var row = handle.closest( rowSelector );
					if ( row ) {
						row.draggable = true;
					}
				} );

				function resetDraggable() {
					container.querySelectorAll( rowSelector ).forEach( function ( row ) {
						row.draggable = false;
					} );
				}

				container.addEventListener( 'dragstart', function ( e ) {
					var row = e.target.closest( rowSelector );
					if ( ! row ) {
						return;
					}
					dragging = row;
					row.classList.add( 'dsn-repeater-row-dragging' );
					e.dataTransfer.effectAllowed = 'move';
					try {
						e.dataTransfer.setData( 'text/plain', '' );
					} catch ( err ) {
						// Some browsers require this call to succeed for
						// drag to work at all; ignore failures elsewhere.
					}
				} );

				container.addEventListener( 'dragover', function ( e ) {
					if ( ! dragging ) {
						return;
					}
					e.preventDefault();
					var target = e.target.closest( rowSelector + ', .dsn-location-group-heading' );
					if ( ! target || target === dragging ) {
						return;
					}
					var rect = target.getBoundingClientRect();
					var after = e.clientY > rect.top + rect.height / 2;
					container.insertBefore( dragging, after ? target.nextSibling : target );
				} );

				container.addEventListener( 'dragend', function () {
					if ( dragging ) {
						dragging.classList.remove( 'dsn-repeater-row-dragging' );
					}
					dragging = null;
					resetDraggable();
				} );
			} );
		}

		setUp( '.dsn-location-repeater-rows', '[data-location-row]', '[data-location-drag-handle]' );
		setUp( '.dsn-shop-picker-rows', '[data-shop-picker-row]', '[data-shop-picker-drag-handle]' );
	}

	/**
	 * Hero slider repeater ("+ Add Slide" / remove) in the Theme Options
	 * Homepage Hero tab. Event-delegated on `document` — rather than
	 * finding the button/rows once at page load and binding directly to
	 * those specific nodes — so it keeps working even if something else
	 * touches this part of the page after load (and so there's nothing to
	 * accidentally get out of sync between the initial rows and ones added
	 * later). The image picker inside each row is already delegated too
	 * (see initSplitPageMediaPickers), so a newly-added row's picker works
	 * immediately with no extra binding here.
	 */
	function initSlideRepeaters() {
		document.addEventListener( 'click', function ( e ) {
			var addBtn = e.target.closest( '[data-slide-add]' );
			if ( addBtn ) {
				var repeater = addBtn.closest( '[data-slide-repeater]' );
				if ( ! repeater ) {
					return;
				}
				var rowsContainer = repeater.querySelector( '.dsn-slide-repeater-rows' );
				var template = repeater.querySelector( '[data-slide-row-template]' );
				if ( rowsContainer && template && template.content ) {
					rowsContainer.appendChild( template.content.cloneNode( true ) );
				}
				return;
			}

			var removeBtn = e.target.closest( '[data-slide-remove]' );
			if ( ! removeBtn ) {
				return;
			}
			var row = removeBtn.closest( '[data-slide-row]' );
			var rowsContainer2 = removeBtn.closest( '.dsn-slide-repeater-rows' );
			if ( ! row || ! rowsContainer2 ) {
				return;
			}
			if ( rowsContainer2.children.length > 1 ) {
				row.remove();
			} else {
				// Last row left — clear it instead of leaving zero rows.
				row.querySelectorAll( 'input[type="url"]' ).forEach( function ( input ) {
					input.value = '';
				} );
				row.querySelectorAll( '.dsn-media-id' ).forEach( function ( input ) {
					input.value = '';
				} );
				row.querySelectorAll( '.dsn-media-preview' ).forEach( function ( img ) {
					img.style.display = 'none';
					img.setAttribute( 'src', '' );
				} );
				row.querySelectorAll( '.dsn-media-remove' ).forEach( function ( btn ) {
					btn.style.display = 'none';
				} );
			}
		} );
	}

	/**
	 * Social Links repeater (Theme Theme Settings → General). Same event-delegated
	 * add/remove pattern as initSlideRepeaters — each row is a network
	 * select + a URL field, both parallel arrays, no checkboxes to worry
	 * about misaligning.
	 */
	function initSocialLinksRepeater() {
		document.addEventListener( 'click', function ( e ) {
			var addBtn = e.target.closest( '[data-social-add]' );
			if ( addBtn ) {
				var repeater = addBtn.closest( '[data-social-repeater]' );
				if ( ! repeater ) {
					return;
				}
				var rowsContainer = repeater.querySelector( '.dsn-social-repeater-rows' );
				var template = repeater.querySelector( '[data-social-row-template]' );
				if ( rowsContainer && template && template.content ) {
					rowsContainer.appendChild( template.content.cloneNode( true ) );
				}
				return;
			}

			var removeBtn = e.target.closest( '[data-social-remove]' );
			if ( ! removeBtn ) {
				return;
			}
			var row = removeBtn.closest( '[data-social-row]' );
			var rowsContainer2 = removeBtn.closest( '.dsn-social-repeater-rows' );
			if ( ! row || ! rowsContainer2 ) {
				return;
			}
			if ( rowsContainer2.children.length > 1 ) {
				row.remove();
			} else {
				// Last row left — clear its URL instead of leaving zero rows
				// (the sanitizer drops any row with an empty URL anyway).
				row.querySelectorAll( 'input[type="url"]' ).forEach( function ( input ) {
					input.value = '';
				} );
			}
		} );
	}

	/**
	 * Shop page "Shop Settings" meta box: the "Categories Grid" and
	 * "Featured Products" pickers (page-templates/shop.php's meta box, see
	 * dsn_shop_render_picker() in inc/shop-page-meta.php) — add/remove a
	 * <select> row. Reordering is handled separately, by adding
	 * '.dsn-shop-picker-rows' to initDragReorder()'s generic drag setup.
	 * Same event-delegated add/remove pattern as initSocialLinksRepeater;
	 * each row is a single <select>, so — like that repeater — there's no
	 * index to fix up on add/remove/reorder, just a flat `field[]` array.
	 */
	function initShopPickerRepeaters() {
		document.addEventListener( 'click', function ( e ) {
			var addBtn = e.target.closest( '[data-shop-picker-add]' );
			if ( addBtn ) {
				var picker = addBtn.closest( '[data-shop-picker]' );
				if ( ! picker ) {
					return;
				}
				var rowsContainer = picker.querySelector( '[data-shop-picker-rows]' );
				var template = picker.querySelector( '[data-shop-picker-row-template]' );
				if ( rowsContainer && template && template.content ) {
					rowsContainer.appendChild( template.content.cloneNode( true ) );
					// The new row's <select class="wc-enhanced-select"> isn't
					// a searchable select2 yet — only WooCommerce's own JS
					// (loaded on this screen by dsn_shop_admin_enqueue_assets()
					// in inc/shop-page-meta.php) knows how to turn it into
					// one, listening for this same event it fires itself on
					// page load. jQuery only because that event is jQuery's
					// custom-event system, which is what WooCommerce's script
					// listens on — not used anywhere else in this file.
					if ( window.jQuery ) {
						window.jQuery( document.body ).trigger( 'wc-enhanced-select-init' );
					}
				}
				return;
			}

			var removeBtn = e.target.closest( '[data-shop-picker-remove]' );
			if ( ! removeBtn ) {
				return;
			}
			var row = removeBtn.closest( '[data-shop-picker-row]' );
			var rowsContainer2 = removeBtn.closest( '[data-shop-picker-rows]' );
			if ( ! row || ! rowsContainer2 ) {
				return;
			}
			if ( rowsContainer2.children.length > 1 ) {
				row.remove();
			} else {
				// Last row left — reset its selection instead of leaving
				// zero rows (an unselected "— Select —" row is dropped by
				// the sanitizer anyway).
				var select = row.querySelector( 'select' );
				if ( select ) {
					select.value = '0';
				}
			}
		} );
	}

	/**
	 * Promotional messages repeater (Theme Theme Settings → General →
	 * Promotional Message Bar). Same event-delegated add/remove pattern as
	 * initSlideRepeaters — each row is just a single text field.
	 */
	function initPromoMessageRepeaters() {
		document.addEventListener( 'click', function ( e ) {
			var addBtn = e.target.closest( '[data-promo-message-add]' );
			if ( addBtn ) {
				var repeater = addBtn.closest( '[data-promo-message-repeater]' );
				if ( ! repeater ) {
					return;
				}
				var rowsContainer = repeater.querySelector( '.dsn-promo-message-repeater-rows' );
				var template = repeater.querySelector( '[data-promo-message-row-template]' );
				if ( ! rowsContainer || ! template || ! template.content ) {
					return;
				}
				rowsContainer.appendChild( template.content.cloneNode( true ) );
				var newRow = rowsContainer.lastElementChild;
				var firstInput = newRow ? newRow.querySelector( 'input' ) : null;
				if ( firstInput ) {
					firstInput.focus();
				}
				return;
			}

			var removeBtn = e.target.closest( '[data-promo-message-remove]' );
			if ( ! removeBtn ) {
				return;
			}
			var row = removeBtn.closest( '[data-promo-message-row]' );
			var rowsContainer2 = removeBtn.closest( '.dsn-promo-message-repeater-rows' );
			if ( ! row || ! rowsContainer2 ) {
				return;
			}
			if ( rowsContainer2.children.length > 1 ) {
				row.remove();
			} else {
				// Last row left — clear it instead of leaving zero rows.
				row.querySelectorAll( 'input' ).forEach( function ( input ) {
					input.value = '';
				} );
			}
		} );
	}

	/**
	 * Locations repeater (Theme Theme Settings → Locations). Same event-delegated
	 * add/remove pattern as initSlideRepeaters, with one extra
	 * wrinkle: each location row nests its own hours repeater (a
	 * <template data-hours-row-template> living inside the location's own
	 * <template data-location-row-template>). A nested <template>'s content
	 * lives in its own inert DocumentFragment — querySelectorAll on the
	 * outer clone does NOT reach inside it — so replacing "__INDEX__" only
	 * at the top level would leave the hours repeater's own "+ Add Row"
	 * template permanently broken (still literally "__INDEX__") for any
	 * location added after page load. replaceIndexInFragmentNames() walks
	 * into nested <template>s explicitly to fix that too.
	 */
	function initLocationRepeaters() {
		var locationRowCounter = 0;

		function replaceIndexInFragmentNames( root, oldToken, newToken ) {
			root.querySelectorAll( '[name]' ).forEach( function ( field ) {
				field.setAttribute( 'name', field.getAttribute( 'name' ).split( oldToken ).join( newToken ) );
			} );
			root.querySelectorAll( 'template' ).forEach( function ( nested ) {
				if ( nested.content ) {
					replaceIndexInFragmentNames( nested.content, oldToken, newToken );
				}
			} );
		}

		document.addEventListener( 'click', function ( e ) {
			var addBtn = e.target.closest( '[data-location-add]' );
			if ( addBtn ) {
				var repeater = addBtn.closest( '[data-location-repeater]' );
				if ( ! repeater ) {
					return;
				}
				var rowsContainer = repeater.querySelector( '.dsn-location-repeater-rows' );
				var template = repeater.querySelector( '[data-location-row-template]' );
				if ( ! rowsContainer || ! template || ! template.content ) {
					return;
				}

				var newIndex = 'new-' + ( locationRowCounter++ );
				var fragment = template.content.cloneNode( true );
				replaceIndexInFragmentNames( fragment, '__INDEX__', newIndex );
				rowsContainer.appendChild( fragment );
				return;
			}

			var removeBtn = e.target.closest( '[data-location-remove]' );
			if ( ! removeBtn ) {
				return;
			}
			var row = removeBtn.closest( '[data-location-row]' );
			var rowsContainer2 = removeBtn.closest( '.dsn-location-repeater-rows' );
			if ( ! row || ! rowsContainer2 ) {
				return;
			}
			if ( rowsContainer2.children.length > 1 ) {
				row.remove();
			} else {
				// Last location left — clear its own fields instead of
				// leaving zero rows. Its nested hours rows are left as-is;
				// if every other field is blank too, the server-side
				// sanitizer drops the whole row anyway (see
				// dsn_sanitize_location_rows()), so stale hours data here
				// never actually gets saved.
				row.querySelectorAll( '.dsn-location-row-header input[type="text"], .dsn-location-row-grid input' ).forEach( function ( input ) {
					input.value = '';
				} );
			}
		} );
	}

	/**
	 * Product "Specifications" repeater (Product edit screen → Specifications
	 * meta box). Same event-delegated add/remove pattern as the other
	 * repeaters above, but simpler: no active toggle and no "always leave one
	 * row" rule — the server already drops fully-blank rows on save (see
	 * dsn_save_product_specs_meta() in inc/product-specs-meta.php), so
	 * removing the last row here and saving is just as valid as leaving it.
	 */
	function initProductSpecsRepeater() {
		var specsRowCounter = 0;

		document.addEventListener( 'click', function ( e ) {
			var addBtn = e.target.closest( '[data-specs-add]' );
			if ( addBtn ) {
				var repeater = addBtn.closest( '[data-specs-repeater]' );
				if ( ! repeater ) {
					return;
				}
				var rowsContainer = repeater.querySelector( '.dsn-specs-repeater-rows' );
				var template = repeater.querySelector( '[data-specs-row-template]' );
				if ( ! rowsContainer || ! template || ! template.content ) {
					return;
				}

				var newIndex = 'new-' + ( specsRowCounter++ );
				var fragment = template.content.cloneNode( true );
				fragment.querySelectorAll( '[name]' ).forEach( function ( field ) {
					field.setAttribute( 'name', field.getAttribute( 'name' ).replace( '__INDEX__', newIndex ) );
				} );
				rowsContainer.appendChild( fragment );
				return;
			}

			var removeBtn = e.target.closest( '[data-specs-remove]' );
			if ( ! removeBtn ) {
				return;
			}
			var row = removeBtn.closest( '[data-specs-row]' );
			if ( row ) {
				row.remove();
			}
		} );
	}
} )();
