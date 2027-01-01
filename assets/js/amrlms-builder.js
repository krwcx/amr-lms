jQuery( function( $ ) {
	//"use strict";
	var course_id = 0;
	var al_typenow = '';
	var cb_form_unsaved = false;
	var builder_items_count = 0;
	var builder_items_points = 0;

	var al_builder_new_step_ajax_pid = '';

	var touch = ( 'ontouchstart' in window ) || window.DocumentTouch && document instanceof DocumentTouch;
	var touchEvent = touch ? 'touchstart' : 'hover';

	if ( jQuery( '#amrlms_builder_box_wrap' ).length ) {
		course_id = jQuery( '#amrlms_builder_box_wrap' ).data( 'al-course-id' );
		al_typenow = jQuery( '#amrlms_builder_box_wrap' ).data( 'al-typenow' );
	}

	if ( jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).length ) {
		// set the first selector set to open by default.
		jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container' ).each( function( index, item ) {
			if ( index == 0 ) {
				jQuery( '.amrlms-selector-post-listing', item ).slideDown( 'slow', function() {
					jQuery( '.amrlms-selector-header .al-course-builder-action-show-hide', item ).removeClass( 'al-course-builder-action-show' );
					jQuery( '.amrlms-selector-header .al-course-builder-action-show-hide', item ).addClass( 'al-course-builder-action-hide' );
				} );
			} else {
				jQuery( '.amrlms-selector-post-listing', item ).hide();
				jQuery( '.amrlms-selector-header .al-course-builder-action-show-hide', item ).addClass( 'al-course-builder-action-show' );
				jQuery( '.amrlms-selector-header .al-course-builder-action-show-hide', item ).removeClass( 'al-course-builder-action-hide' );
			}

			// Since we are looping the selectors we initialize the disabled items
			var selector_type = jQuery( item ).data( 'al-type' );
			if ( typeof selector_type !== 'undefined' ) {
				selector_update_disabled_items( selector_type );
				selector_update_empty( selector_type );
			}
		} );

		//course_builder_box_wrap_resize();
		/*
		function course_builder_box_wrap_resize( e ) {
			jQuery( window ).resize(function() {
				console.log('in resize');

				//var al_course_builder_box_wrap_width = jQuery( '#amrlms_builder_box_wrap' ).width();
				//console.log('al_course_builder_box_wrap_width[%o]', al_course_builder_box_wrap_width);
				//if ( al_course_builder_box_wrap_width < 500 ) {
				//	jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).css( 'width', '40%' );
				//	jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).css( 'width', 'calc(60% - 5px)' );
				//} else {
				//	jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).css( 'width', '30%' );
				//	jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).css( 'width', 'calc(70% - 5px)' );
				//}

				// First we want to adjust the column widths of the selectors and step items.
				//var al_course_builder_box_wrap_width = jQuery( '#amrlms_builder_box_wrap' ).width();
				//console.log('al_course_builder_box_wrap_width[%o]', al_course_builder_box_wrap_width);

				//var al_course_builder_selectors_width = jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).outerWidth();
				//console.log('al_course_builder_selectors_width[%o]', al_course_builder_selectors_width);

				//var new_Width = al_course_builder_box_wrap_width - al_course_builder_selectors_width;
				//console.log('new_Width[%o]', new_Width);

				//jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).width(new_Width-25);

				// trigger resize on any edit title elements
				//course_builder_resize_title_edit();
			});
		}
		*/
		//jQuery( document ).trigger( 'resize' );

		jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).on( 'click', '.al-course-builder-action-show-hide', selector_show_hide );
		function selector_show_hide( event, action ) {
			event.stopImmediatePropagation();

			var parent_title_el = jQuery( event.currentTarget ).parents( 'h3' );
			var parent_items_el = jQuery( parent_title_el ).parent();
			var post_listing = jQuery( parent_items_el ).find( '.amrlms-selector-post-listing' );

			if ( ( typeof action === 'undefined' ) || ( ( action != 'open' ) && ( action != 'close' ) ) ) {
				if ( jQuery( post_listing ).is( ':visible' ) ) {
					action = 'close';
				} else {
					action = 'open';
				}
			}

			if ( action == 'open' ) {
				jQuery( post_listing ).slideDown( 'slow', function() {
					jQuery( event.currentTarget ).removeClass( 'al-course-builder-action-show' );
					jQuery( event.currentTarget ).addClass( 'al-course-builder-action-hide' );
				} );
			} else {
				jQuery( post_listing ).slideUp( 'slow', function() {
					jQuery( event.currentTarget ).addClass( 'al-course-builder-action-show' );
					jQuery( event.currentTarget ).removeClass( 'al-course-builder-action-hide' );
				} );
			}
		}

		jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).on( 'click', 'li', selector_click_item );
		function selector_click_item( event ) {
			var selector_container = selector_get_type_from_item( event.currentTarget );
			if ( jQuery( event.currentTarget ).hasClass( 'al-disabled' ) ) {
				jQuery( event.currentTarget ).removeClass( 'al-selected' );
			} else if ( jQuery( event.currentTarget ).hasClass( 'al-selected' ) ) {
				jQuery( event.currentTarget ).removeClass( 'al-selected' );
			} else {
				jQuery( event.currentTarget ).addClass( 'al-selected' );
			}
		}

		jQuery( '#amrlms_builder_box_wrap' ).on( 'click', '.amrlms_selectors .pager-info button', selector_pager_click );
		function selector_pager_click( e ) {
			e.stopImmediatePropagation();
			var selector_container = jQuery( e.currentTarget ).parents( '.amrlms-selector-container' );

			if ( typeof selector_container !== 'undefined' ) {
				var selector_type = jQuery( selector_container ).data( 'al-type' );
				if ( typeof selector_type !== 'undefined' ) {
					var selector_paged = jQuery( e.currentTarget ).data( 'page' );
					if ( typeof selector_type === 'undefined' ) {
						selector_paged = 1;
					}

					selector_pager_process( selector_paged, selector_type, selector_container );
				}
			}
			return false;
		}

		function selector_pager_process( selector_paged, selector_type, selector_container ) {
			var post_data = {
				action: 'amrlms_builder_selector_pager',
				builder_data: get_builder_asset_post_data(),
				builder_query_args: {
					post_type: selector_type,
					paged: selector_paged,
				},
			};

			jQuery.ajax( {
				type: 'POST',
				url: ajaxurl,
				dataType: 'json',
				cache: false,
				data: post_data,
				error: function( jqXHR, textStatus, errorThrown ) {
					//console.log('init: error HTTP Status['+jqXHR.status+'] '+errorThrown);
				},
				success: function( reply_data ) {
					if ( typeof reply_data !== 'undefined' ) {
						if ( typeof reply_data.selector_pager !== 'undefined' ) {
							jQuery( '.pager-info', selector_container ).html( reply_data.selector_pager );
						}

						if ( typeof reply_data.selector_rows !== 'undefined' ) {
							jQuery( 'ul.amrlms-selector-post-listing', selector_container ).html( reply_data.selector_rows );
							jQuery( 'ul.amrlms-selector-post-listing li', selector_container ).draggable( draggable_objects[selector_type] );

							selector_update_disabled_items( selector_type );
						}
					}
				},
			} );
		}

		if ( jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-search input' ).length ) {
			// Hold reference to our interval loop for key press
			var search_interval_ref;

			// Set time for .25 seconds. 1/4 of a second.
			var search_timeout = 250;

			var search_el = null;

			var search_value = '';
			var search_width = null;

			// Activate logic on fucus.
			jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-search input' ).on( 'focus', function( e ) {
				var selector_container = jQuery( e.currentTarget ).parents( '.amrlms-selector-container' );
				if ( typeof selector_container !== 'undefined' ) {
					var selector_type = jQuery( selector_container ).data( 'al-type' );
					if ( typeof selector_type !== 'undefined' ) {
						search_el = jQuery( this );

						search_width = search_el.width();
						console.log( 'search_width[%o]', search_width );

						jQuery( '.amrlms-selector-pager', selector_container ).hide();
						jQuery( '.amrlms-selector-search', selector_container ).width( '100%' );

						search_interval_ref = setInterval( function() {
							var search_value_tmp = search_el.val();

							// If search was cleared we need to reset the display to show the regular non-search items
							if ( ( search_value_tmp.length == 0 ) && ( search_value != search_value_tmp ) ) {
								// Here clear the search results and show the normal lis of items.
								search_value = search_value_tmp;
								selector_search( selector_container, search_value );
							} else if ( ( search_value_tmp.length >= 3 ) && ( search_value != search_value_tmp ) ) {
								search_value = search_value_tmp;
								selector_search( selector_container, search_value );
							}

							if ( ! search_el.is( ':focus' ) ) {
								clearInterval( search_interval_ref );
								jQuery( '.amrlms-selector-pager', selector_container ).show();
								jQuery( '.amrlms-selector-search', selector_container ).width( search_width + 'px' );
							}
						}, search_timeout );
					}
				}
			} );
		}
	}

	function selector_search( selector_container, search_value ) {
		if ( ( typeof selector_container !== 'undefined' ) && ( typeof search_value !== 'undefined' ) ) {
			var selector_type = jQuery( selector_container ).data( 'al-type' );
			if ( typeof selector_type !== 'undefined' ) {
				var post_data = {
					action: 'amrlms_builder_selector_search',
					builder_data: get_builder_asset_post_data(),
					builder_query_args: {
						post_type: selector_type,
						paged: 1,
						s: search_value,
					},
				};

				jQuery.ajax( {
					type: 'POST',
					url: ajaxurl,
					dataType: 'json',
					cache: false,
					data: post_data,
					error: function( jqXHR, textStatus, errorThrown ) {
						//console.log('init: error HTTP Status['+jqXHR.status+'] '+errorThrown);
					},
					success: function( reply_data ) {
						if ( typeof reply_data !== 'undefined' ) {
							if ( typeof reply_data.selector_rows !== 'undefined' ) {
								jQuery( 'ul.amrlms-selector-post-listing', selector_container ).html( reply_data.selector_rows );
								jQuery( 'ul.amrlms-selector-post-listing li', selector_container ).draggable( draggable_objects[selector_type] );

								selector_update_disabled_items( selector_type );
							}
						}
					},
				} );
			}
		}
	}

	function buial_html_element_map( ) {
		var builder_items = new Object();

		if ( jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .al-course-builder-lesson-items' ).length ) {
			jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .al-course-builder-lesson-items' ).children().each( function( lesson_item_idx, lesson_item ) {
				var lesson_id = jQuery( lesson_item ).data( 'al-id' );

				builder_items_count += 1;
				builder_items['amrlms-lessons:' + lesson_id.toString()] = {};

				jQuery( '.al-course-builder-lesson-topic-items', lesson_item ).children().each( function( topic_item_idx, topic_item ) {
					var topic_id = jQuery( topic_item ).data( 'al-id' );

					builder_items_count += 1;
					builder_items['amrlms-lessons:' + lesson_id.toString()]['amrlms-topic:' + topic_id.toString()] = {};

					jQuery( '.al-course-builder-topic-quiz-items', topic_item ).children().each( function( topic_quiz_item_idx, topic_quiz_item ) {
						var topic_quiz_id = jQuery( topic_quiz_item ).data( 'al-id' );
						builder_items['amrlms-lessons:' + lesson_id.toString()]['amrlms-topic:' + topic_id.toString()]['amrlms-quiz:' + topic_quiz_id.toString()] = {};
					} );
				} );

				jQuery( '.al-course-builder-lesson-quiz-items', lesson_item ).children().each( function( lesson_quiz_item_idx, lesson_quiz_item ) {
					var lesson_quiz_id = jQuery( lesson_quiz_item ).data( 'al-id' );
					builder_items['amrlms-lessons:' + lesson_id.toString()]['amrlms-quiz:' + lesson_quiz_id.toString()] = {};
				} );
			} );

			var has_global_quizzes = false;
			jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .al-course-builder-course-quiz-items' ).children().each( function( quiz_item_idx, quiz_item ) {
				var quiz_id = jQuery( quiz_item ).data( 'al-id' );
				has_global_quizzes = true;
				builder_items['amrlms-quiz:' + quiz_id.toString()] = {};
			} );

			if ( has_global_quizzes == true ) {
				builder_items_count += 1;
			}
		} else if ( jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .al-course-builder-question-items' ).length ) {
			jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .al-course-builder-question-items' ).children().each( function( question_item_idx, question_item ) {
				var question_id = jQuery( question_item ).data( 'al-id' );
				var points = jQuery( '.al-course-builder-points', question_item ).data( 'al-points' );

				builder_items_points = parseFloat( builder_items_points ) + parseFloat( points );

				builder_items_count += 1;
				builder_items['amrlms-question:' + question_id.toString()] = {};
			} );
		}
		return builder_items;
	}

	// The following taken from https://jsfiddle.net/KyleMit/Geupm/2/
	/////////////////////////////////////////////////////////////////
	var draggable_objects = [];

	draggable_objects['amrlms-lessons'] = {
		cancel: '.al-disabled',
		handle: '.al-course-builder-action-lesson-move',
		connectToSortable: '#amrlms_builder_box_wrap .al-course-builder-lesson-items',
		helper: function() {
			var selected = jQuery( '#amrlms-selector-post-listing-amrlms-lessons li.al-selected' );

			if ( selected.length === 0 ) {
				selected = $( this );
			}

			return al_course_builder_draggable_helper( selected );
		},
	};

	draggable_objects['amrlms-topic'] = {
		cancel: '.al-disabled',
		handle: '.al-course-builder-action-topic-move',
		connectToSortable: '#amrlms_builder_box_wrap .al-course-builder-topic-items',
		//cursor: 'move',
		helper: function() {
			var selected = jQuery( '#amrlms-selector-post-listing-amrlms-topic li.al-selected' );
			if ( selected.length === 0 ) {
				selected = $( this );
			}

			return al_course_builder_draggable_helper( selected );
		},
	};

	draggable_objects['amrlms-quiz'] = {
		cancel: '.al-disabled',
		handle: '.al-course-builder-action-quiz-move',
		connectToSortable: '#amrlms_builder_box_wrap .al-course-builder-quiz-items',
		//cursor: 'move',
		helper: function() {
			var selected = jQuery( '#amrlms-selector-post-listing-amrlms-quiz li.al-selected' );
			if ( selected.length === 0 ) {
				selected = $( this );
			}
			return al_course_builder_draggable_helper( selected );
		},
	};

	draggable_objects['amrlms-question'] = {
		cancel: '.al-disabled',
		handle: '.al-course-builder-action-question-move',
		connectToSortable: '#amrlms_builder_box_wrap .al-course-builder-question-items',
		//cursor: 'move',
		helper: function() {
			var selected = jQuery( '#amrlms-selector-post-listing-amrlms-question li.al-selected' );
			if ( selected.length === 0 ) {
				selected = $( this );
			}
			return al_course_builder_draggable_helper( selected );
		},
	};

	// Common helper function for the draggable objects.
	function al_course_builder_draggable_helper( selected ) {
		var container = $( '<div/>' ).attr( 'id', 'al-selector-draggable-group' );

		if ( ( typeof selected !== 'undefined' ) && ( selected.length ) ) {
			var max_width = 0;
			jQuery( selected ).each( function( selected_idx, selected_el ) {
				//console.log('selected_el[%o]', selected_el );
				jQuery( '.al-course-builder-sub-actions', selected_el ).hide();
				var el_width = jQuery( selected_el ).outerWidth();
				if ( el_width > max_width ) {
					max_width = el_width;
				}
			} );

			container.css( 'list-style', 'none' );
			container.css( 'width', max_width + 'px' );
			container.append( selected.clone() );
		}
		return container;
	}

	var sortable_objects = [];

	sortable_objects['amrlms-lessons'] = {
		//containment: "#amrlms_builder_box_wrap",
		items: '> div.al-course-builder-lesson-item',
		handle: '.al-course-builder-action-lesson-move',
		tolerance: 'pointer',
		opacity: 0.7,
		revert: 300,
		delay: 150,
		dropOnEmpty: true,
		placeholder: 'movable-placeholder',
		start: function( e, ui ) {
			ui.placeholder.height( ui.helper.outerHeight() );
			jQuery( 'li', ui.helper ).css( 'clear', 'both' );
			jQuery( 'span.al-course-builder-sub-actions', ui.helper ).hide();
		},
		stop: function( event, ui ) {
			var element_id = jQuery( ui.item ).attr( 'id' );

			if ( element_id == 'al-selector-draggable-group' ) {
				var new_lessons = '';

				var al_selected = jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-lessons' ).data( 'al-selected' );
				if ( typeof al_selected === 'undefined' ) {
					al_selected = [];
				}

				ui.item.children( 'li' ).each( function( ) {
					var inner_el = this;

					var element_al_id = jQuery( inner_el ).data( 'al-id' );
					al_selected.push( parseInt( element_al_id ) );

					jQuery( 'span.al-course-builder-sub-actions', inner_el ).hide();

					new_lessons = new_lessons + '<div id="al-course-builder-lesson-item-' + element_al_id + '" class="al-course-builder-item al-course-builder-lesson-item" data-al-type="amrlms-lessons" data-al-id="' + element_al_id + '">' + jQuery( inner_el ).html() + '</div>';

					if ( typeof element_al_id !== 'undefined' ) {
						selector_set_item_disabled( 'amrlms-lessons', element_al_id, true );
						selector_set_item_selected( 'amrlms-lessons', element_al_id, false );
					}
				} );
				jQuery( ui.item ).replaceWith( new_lessons );

				// after the Lesson(s) added we reset the jQuery UI sortable logic to include the new child items
				jQuery( '#amrlms_builder_box_wrap .al-course-builder-topic-items' ).sortable( sortable_objects['amrlms-topic'] );
				jQuery( '#amrlms_builder_box_wrap .al-course-builder-quiz-items' ).sortable( sortable_objects['amrlms-quiz'] );

				al_selected = jQuery.unique( al_selected );
				jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-lessons' ).data( 'al-selected', al_selected );

				update_builder_items_element();
			} else {
				jQuery( 'span.al-course-builder-sub-actions', ui.item ).hide();
				update_builder_items_element();
			}
		},
	};

	sortable_objects['amrlms-topic'] = {
		//containment: "#amrlms_builder_box_wrap",
		items: '> div.al-course-builder-topic-item',
		handle: '.al-course-builder-action-topic-move',
		connectWith: '.al-course-builder-topic-items',
		placeholder: 'movable-placeholder',
		tolerance: 'pointer',
		opacity: 0.7,
		revert: 300,
		delay: 150,
		dropOnEmpty: true,
		start: function( e, ui ) {
			ui.placeholder.height( ui.helper.outerHeight() );
			ui.placeholder.width( '100%' );
			jQuery( 'span.al-course-builder-sub-actions', ui.helper ).hide();

			//console.log('ui.item[%o]', ui.item );

			//var parent_builder_item = jQuery( ui.item ).parents('.al-course-builder-item').first();
			//console.log('parent_builder_item[%o]', parent_builder_item );
			//if ( typeof al_selected === 'undefined' ) {
			//	var parent_id_start = jQuery( parent_builder_item ).attr('id');
			//	console.log('parent_id_start[%o]', parent_id_start );
			//}
		},
		stop: function( event, ui ) {
			var element_id = jQuery( ui.item ).attr( 'id' );
			if ( element_id == 'al-selector-draggable-group' ) {
				var new_lessons = '';
				var al_selected = jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-topic' ).data( 'al-selected' );
				if ( typeof al_selected === 'undefined' ) {
					al_selected = [];
				}

				ui.item.children( 'li' ).each( function( ) {
					var inner_el = this;

					var element_al_id = jQuery( inner_el ).data( 'al-id' );
					al_selected.push( parseInt( element_al_id ) );

					jQuery( 'span.al-course-builder-sub-actions', inner_el ).hide();

					new_lessons = new_lessons + '<div id="al-course-builder-topic-item-' + element_al_id + '" class="al-course-builder-item al-course-builder-topic-item" data-al-type="amrlms-topic" data-al-id="' + element_al_id + '">' + jQuery( inner_el ).html() + '</div>';

					if ( typeof element_al_id !== 'undefined' ) {
						selector_set_item_disabled( 'amrlms-topic', element_al_id, true );
						jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-topic li#al-post-' + element_al_id ).removeClass( 'al-selected' );
					}
				} );
				jQuery( ui.item ).replaceWith( new_lessons );

				// after the Lesson(s) added we reset the jQuery UI sortable logic to include the new child items
				jQuery( '#amrlms_builder_box_wrap .al-course-builder-quiz-items' ).sortable( sortable_objects['amrlms-quiz'] );

				al_selected = jQuery.unique( al_selected );
				jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-topic' ).data( 'al-selected', al_selected );

				update_builder_items_element();
			} else {
				jQuery( ui.item ).addClass( 'al-course-builder-item-update' );

				//var parent_builder_item = jQuery( ui.item ).parents('.al-course-builder-item').first();
				//console.log('parent_builder_item[%o]', parent_builder_item );
				//if ( typeof al_selected === 'undefined' ) {
				//	var parent_id_end = jQuery( parent_builder_item ).attr('id');
				//	console.log('parent_id_end[%o]', parent_id_end );
				//}

				jQuery( 'span.al-course-builder-sub-actions', ui.item ).hide();
				update_builder_items_element();
			}
		},
	};

	sortable_objects['amrlms-quiz'] = {
		//containment: "#amrlms_builder_box_wrap",
		items: '> div.al-course-builder-quiz-item',
		handle: '.al-course-builder-action-quiz-move',
		connectWith: '.al-course-builder-quiz-items',
		placeholder: 'movable-placeholder',
		tolerance: 'pointer',
		opacity: 0.7,
		revert: 300,
		delay: 150,
		dropOnEmpty: true,
		start: function( e, ui ) {
			ui.placeholder.height( ui.helper.outerHeight() );
			ui.placeholder.width( '100%' );
			jQuery( 'span.al-course-builder-sub-actions', ui.helper ).hide();
		},
		stop: function( event, ui ) {
			var element_id = jQuery( ui.item ).attr( 'id' );
			if ( element_id == 'al-selector-draggable-group' ) {
				var new_lessons = '';
				var al_selected = jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-quiz' ).data( 'al-selected' );
				if ( typeof al_selected === 'undefined' ) {
					al_selected = [];
				}

				ui.item.children( 'li' ).each( function( ) {
					var inner_el = this;

					var element_al_id = jQuery( inner_el ).data( 'al-id' );
					al_selected.push( parseInt( element_al_id ) );

					jQuery( 'span.al-course-builder-sub-actions', inner_el ).hide();

					new_lessons = new_lessons + '<div id="al-course-builder-quiz-item-' + element_al_id + '" class="al-course-builder-item al-course-builder-quiz-item" data-al-type="amrlms-quiz" data-al-id="' + element_al_id + '">' + jQuery( inner_el ).html() + '</div>';

					if ( typeof element_al_id !== 'undefined' ) {
						selector_set_item_disabled( 'amrlms-quiz', element_al_id, true );
						jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-quiz li#al-post-' + element_al_id ).removeClass( 'al-selected' );
					}
				} );
				jQuery( ui.item ).replaceWith( new_lessons );

				al_selected = jQuery.unique( al_selected );
				jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-quiz' ).data( 'al-selected', al_selected );
				update_builder_items_element();
			} else if ( element_id == 'al-draggable-builder-group' ) {
				ui.item.children( 'div' ).each( function( ) {
					var inner_el = this;
					jQuery( inner_el ).removeClass( 'al-selected' );
				} );
			} else {
				jQuery( ui.item ).addClass( 'al-course-builder-item-update' );
				jQuery( 'span.al-course-builder-sub-actions', ui.item ).hide();
				update_builder_items_element();
			}
		},
	};

	sortable_objects['amrlms-question'] = {
		//containment: "#amrlms_builder_box_wrap",
		items: '> div.al-course-builder-question-item',
		handle: '.al-course-builder-action-question-move',
		connectWith: '.al-course-builder-question-items',
		placeholder: 'movable-placeholder',
		tolerance: 'pointer',
		opacity: 0.7,
		revert: 300,
		delay: 150,
		dropOnEmpty: true,
		start: function( e, ui ) {
			ui.placeholder.height( ui.helper.outerHeight() );
			ui.placeholder.width( '100%' );
			jQuery( 'span.al-course-builder-sub-actions', ui.helper ).hide();
		},
		stop: function( event, ui ) {
			var element_id = jQuery( ui.item ).attr( 'id' );
			if ( element_id == 'al-selector-draggable-group' ) {
				var new_lessons = '';
				var al_selected = jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-question' ).data( 'al-selected' );
				if ( typeof al_selected === 'undefined' ) {
					al_selected = [];
				}

				ui.item.children( 'li' ).each( function() {
					var inner_el = this;

					var element_al_id = jQuery( inner_el ).data( 'al-id' );
					al_selected.push( parseInt( element_al_id ) );

					jQuery( 'span.al-course-builder-sub-actions', inner_el ).hide();

					new_lessons = new_lessons + '<div id="al-course-builder-question-item-' + element_al_id + '" class="al-course-builder-item al-course-builder-question-item" data-al-type="amrlms-question" data-al-id="' + element_al_id + '">' + jQuery( inner_el ).html() + '</div>';

					if ( typeof element_al_id !== 'undefined' ) {
						selector_set_item_disabled( 'amrlms-question', element_al_id, true );
						jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-question li#al-post-' + element_al_id ).removeClass( 'al-selected' );
					}
				} );
				jQuery( ui.item ).replaceWith( new_lessons );

				al_selected = jQuery.unique( al_selected );
				jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-amrlms-question' ).data( 'al-selected', al_selected );
				update_builder_items_element();
			} else if ( element_id == 'al-draggable-builder-group' ) {
				ui.item.children( 'div' ).each( function() {
					var inner_el = this;
					jQuery( inner_el ).removeClass( 'al-selected' );
				} );
			} else {
				jQuery( ui.item ).addClass( 'al-course-builder-item-update' );
				jQuery( 'span.al-course-builder-sub-actions', ui.item ).hide();
				update_builder_items_element();
			}
		},
	};

	// Draggable / Sortable Lessons
	jQuery( '#amrlms_builder_box_wrap .amrlms_selectors ul#amrlms-selector-post-listing-amrlms-lessons li' ).draggable( draggable_objects['amrlms-lessons'] );
	jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .al-course-builder-lesson-items' ).sortable( sortable_objects['amrlms-lessons'] );

	// Draggable / Sortable Topics
	jQuery( '#amrlms_builder_box_wrap .amrlms_selectors ul#amrlms-selector-post-listing-amrlms-topic li' ).draggable( draggable_objects['amrlms-topic'] );
	jQuery( '#amrlms_builder_box_wrap .al-course-builder-topic-items' ).sortable( sortable_objects['amrlms-topic'] );

	// Draggable / Sortable Quizzes
	jQuery( '#amrlms_builder_box_wrap .amrlms_selectors ul#amrlms-selector-post-listing-amrlms-quiz li' ).draggable( draggable_objects['amrlms-quiz'] );
	jQuery( '#amrlms_builder_box_wrap .al-course-builder-quiz-items' ).sortable( sortable_objects['amrlms-quiz'] );

	// Draggable / Sortable Questions
	jQuery( '#amrlms_builder_box_wrap .amrlms_selectors ul#amrlms-selector-post-listing-amrlms-question li' ).draggable( draggable_objects['amrlms-question'] );
	jQuery( '#amrlms_builder_box_wrap .al-course-builder-question-items' ).sortable( sortable_objects['amrlms-question'] );

	function update_builder_items_element() {
		cb_form_unsaved = true;

		builder_items_count = 0;
		builder_items_points = 0;

		var builder_elements = buial_html_element_map();
		jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .amrlms_builder_items_total .amrlms_builder_items_total_value' ).html( builder_items_count );

		jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .amrlms_builder_points_total_value' ).html( builder_items_points );

		var builder_elements_str = JSON.stringify( builder_elements );
		if ( 'amrlms-courses' == al_typenow ) {
			jQuery( '#amrlms_builder_box_wrap input#amrlms_builder_data' ).val( builder_elements_str );
		} else if ( 'amrlms-quiz' == al_typenow ) {
			jQuery( '#amrlms_builder_box_wrap input#amrlms_builder_data' ).val( builder_elements_str );
		}
	}

	jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).on( 'click', '.al-course-builder-action-show-hide', show_hide_sub_elements );
	function show_hide_sub_elements( e, action ) {
		e.stopImmediatePropagation();

		var builder_item = jQuery( e.currentTarget ).parents( '.al-course-builder-item' ).first();
		var closest_sub_items = jQuery( builder_item ).find( '.al-course-builder-sub-items' ).first();

		if ( ( typeof action === 'undefined' ) || ( ( action != 'open' ) && ( action != 'close' ) ) ) {
			if ( jQuery( closest_sub_items ).is( ':visible' ) ) {
				action = 'close';
			} else {
				action = 'open';
			}
		}

		if ( action == 'open' ) {
			jQuery( closest_sub_items ).slideDown( 'slow', function() {
				jQuery( e.currentTarget ).removeClass( 'al-course-builder-action-show' );
				jQuery( e.currentTarget ).addClass( 'al-course-builder-action-hide' );
			} );
		} else {
			jQuery( closest_sub_items ).slideUp( 'slow', function() {
				jQuery( e.currentTarget ).addClass( 'al-course-builder-action-show' );
				jQuery( e.currentTarget ).removeClass( 'al-course-builder-action-hide' );
			} );
		}
	}

	jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).on( 'click', '.al-course-builder-action-remove', builder_remove_element );

	function builder_remove_element( event ) {
		var remove_item = jQuery( event.currentTarget ).closest( '.al-course-builder-item' );
		if ( ( typeof remove_item === 'undefined' ) || ( remove_item === '' ) ) {
			return;
		}

		var remove_item_id = jQuery( remove_item ).attr( 'data-al-id' );
		var remove_item_type = jQuery( remove_item ).attr( 'data-al-type' );

		var confirm_title = get_builder_asset_message( 'confirm_remove_' + remove_item_type );
		if ( confirm_title === '' ) {
			confirm_title = 'Confirm delete';
		}

		// Be nice and add the title to the confirm popup
		var remove_item_title = jQuery( 'span.al-course-builder-title-text', remove_item ).html();
		if ( remove_item_title !== '' ) {
			confirm_title += '\r\n\r\n' + remove_item_title;
		}

		if ( confirm( confirm_title ) ) {
			var chial_items = jQuery( remove_item ).find( '.al-course-builder-item' );
			if ( typeof chial_items !== 'undefined' ) {
				jQuery( chial_items ).each( function( chial_item_idx, chial_item ) {
					var item_type = jQuery( chial_item ).attr( 'data-al-type' );
					var item_id = jQuery( chial_item ).attr( 'data-al-id' );
					if ( ( typeof item_type !== 'undefined' ) && ( typeof item_id !== 'undefined' ) ) {
						selector_set_item_disabled( item_type, item_id, false );
					}
				} );
			}

			selector_set_item_disabled( remove_item_type, remove_item_id, false );

			// Finally remove DOM element
			jQuery( remove_item ).remove();

			update_builder_items_element();
		}
	}

	jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).on( 'click', '.al-course-builder-action-trash', builder_trash_element );
	function builder_trash_element( event ) {
		var trash_item = jQuery( event.currentTarget ).closest( 'li' );
		if ( ( typeof trash_item === 'undefined' ) || ( trash_item === '' ) ) {
			return;
		}

		var trash_item_id = jQuery( trash_item ).attr( 'data-al-id' );
		var trash_item_type = jQuery( trash_item ).attr( 'data-al-type' );

		var confirm_title = get_builder_asset_message( 'confirm_trash_' + trash_item_type );
		if ( confirm_title === '' ) {
			confirm_title = 'Confirm delete';
		}

		// Be nice and add the title to the confirm popup
		var trash_item_title = jQuery( 'span.al-course-builder-title-text', trash_item ).html();
		if ( trash_item_title !== '' ) {
			confirm_title += '\r\n\r\n' + trash_item_title;
		}

		if ( confirm( confirm_title ) ) {
			jQuery( trash_item ).remove();
			selector_update_empty( trash_item_type );

			var post_data = {
				action: 'amrlms_builder_selector_step_trash',
				builder_data: get_builder_asset_post_data(),
				builder_query_args: {
					post_id: trash_item_id,
					post_type: trash_item_type,
				},
			};

			jQuery.ajax( {
				type: 'POST',
				url: ajaxurl,
				dataType: 'json',
				cache: false,
				data: post_data,
				error: function( jqXHR, textStatus, errorThrown ) {
					//console.log('init: error HTTP Status['+jqXHR.status+'] '+errorThrown);
				},
				success: function( reply_data ) {
					if ( typeof reply_data !== 'undefined' ) {
						if ( reply_data.status === true ) {

						}
					}
				},
			} );
		}
	}

	// Simple handler to show when changes have been made
	window.onbeforeunload = function() {
		if ( ( typeof amrlms_builder_assets[al_typenow].post_data.builder_editor !== 'undefined' ) && ( amrlms_builder_assets[al_typenow].post_data.builder_editor === 'classic' ) ) {
			if ( cb_form_unsaved === true ) {
				var amrlms_unload_message = get_builder_asset_message( 'amrlms_unload_message' );
				if ( ( typeof amrlms_unload_message !== 'undefined' ) && ( amrlms_unload_message !== '' ) ) {
					return amrlms_unload_message;
				}
			}
		}
	};

	// If we are submitting the form then don't show the warning.
	var parent_form = jQuery( '#amrlms_builder_box_wrap' ).parents( 'form' );
	if ( typeof parent_form !== 'undefined' ) {
		jQuery( parent_form ).on( 'submit', function() {
			cb_form_unsaved = false;
		} );
	}

	if ( touchEvent == 'hover' ) {
		jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).on( 'mouseover', '.al-course-builder-actions', builder_step_show_element_actions );
		jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).on( 'mouseleave', '.al-course-builder-actions', builder_step_hide_element_actions );

		jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).on( 'mouseover', '.al-course-builder-actions', builder_step_show_element_actions );
		jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).on( 'mouseleave', '.al-course-builder-actions', builder_step_hide_element_actions );
	} else if ( touchEvent == 'touchstart' ) {
		jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).on( 'click', '.al-course-builder-actions', builder_step_show_element_actions );
		jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).on( 'click', '.al-course-builder-actions', builder_step_show_element_actions );
	}

	function builder_step_show_element_actions( event ) {
		event.stopImmediatePropagation();

		var element_move_action = jQuery( event.currentTarget );
		var sub_actions = jQuery( '.al-course-builder-sub-actions', element_move_action );
		if ( typeof sub_actions !== 'undefined' ) {
			// We need to check if the element is being dragged. If it is being dragged it will have
			// a parent container div#al-selector-draggable-group in that case we hide the sub-actions.
			var parent_id = jQuery( element_move_action ).closest( 'div#al-selector-draggable-group' ).attr( 'id' );
			if ( typeof parent_id === 'undefined' ) {
				if ( jQuery( sub_actions ).is( ':visible' ) ) {
					if ( touchEvent == 'touchstart' ) {
						//jQuery( sub_actions ).hide( 'slide', {direction: 'left'}, 150);
						jQuery( sub_actions ).hide();
					}
				} else {
					// First hide all visible sub-action elements
					if ( touchEvent == 'touchstart' ) {
						jQuery( '#amrlms_builder_box_wrap .al-course-builder-sub-actions' ).hide();
					}

					var pos = jQuery( element_move_action ).position();
			    	var width = jQuery( element_move_action ).outerWidth();
			    	var sub_actions_width = jQuery( sub_actions ).outerWidth();

					if ( jQuery( 'body' ).hasClass( 'rtl' ) ) {
						var position_left = ( pos.left - sub_actions_width + 5 ) + 'px';
					} else {
						var position_left = ( pos.left + width ) + 'px';
					}

					jQuery( sub_actions ).css( {
						'background-color': '#B8B8B8',
						height: '20px',
						position: 'absolute',
						top: pos.top + 'px',
						left: position_left,
					} ).show();
					//}).show( 'slide', {direction: 'left'}, 600);
				}
			}
		}
	}

	function builder_step_hide_element_actions( event ) {
		var element_move_action = jQuery( event.currentTarget );
		var sub_actions = jQuery( '.al-course-builder-sub-actions', element_move_action );
		if ( typeof sub_actions !== 'undefined' ) {
			//jQuery( sub_actions ).hide( 'slide', {direction: 'left'}, 600);
			jQuery( sub_actions ).hide();
		}
	}

	jQuery( '#amrlms_builder_box_wrap' ).on( 'mouseover', '.al-course-builder-title', builder_edit_title_show_pencil );
	jQuery( '#amrlms_builder_box_wrap' ).on( 'mouseleave', '.al-course-builder-title', builder_edit_title_hide_pencil );
	function builder_edit_title_show_pencil( event ) {
		event.stopImmediatePropagation();

		var show_pencil = true;

		// Disable showing the pencil on disabled items.
		var parent_el = jQuery( event.currentTarget ).closest( '.al-course-builder-item' )[0];
		if ( typeof parent_el !== 'undefined' ) {
			if ( jQuery( parent_el ).hasClass( 'al-disabled' ) ) {
				show_pencil = false;
			}

			if ( jQuery( parent_el ).hasClass( 'al-course-builder-title-edit' ) ) {
				show_pencil = false;
			}

			if ( show_pencil == true ) {
				jQuery( '.al-course-builder-edit-title-pencil', event.currentTarget ).show();
			}
		}
	}

	function builder_edit_title_hide_pencil( event ) {
		event.stopImmediatePropagation();
		jQuery( '.al-course-builder-edit-title-pencil', event.currentTarget ).hide();
	}

	jQuery( '#amrlms_builder_box_wrap' ).on( 'click', '.al-course-builder-title', builder_edit_title );
	function builder_edit_title( event ) {
		event.stopImmediatePropagation();

		var title_el = event.currentTarget;

		var parent_el = jQuery( title_el ).parents( '.al-course-builder-item' );
		if ( typeof parent_el !== 'undefined' ) {
			if ( jQuery( parent_el ).hasClass( 'al-disabled' ) ) {
				return;
			}
			if ( jQuery( parent_el ).hasClass( 'al-course-builder-title-edit' ) ) {
				return;
			}
			jQuery( parent_el ).addClass( 'al-course-builder-title-edit' );

			if ( jQuery( parent_el ).hasClass( 'al-selected' ) ) {
				jQuery( parent_el ).removeClass( 'al-selected' );
			}

			//jQuery( parent_el ).addClass('al-course-builder-title-edit');

			// Hide the actions menu when editing title. This prevents moving the element also yields more space
			jQuery( '.al-course-builder-actions', parent_el ).hide();

			var title_org = jQuery( '.al-course-builder-title-text', title_el ).html();

			//jQuery( '.al-course-builder-title-text', title_el ).html( '<input style="width:'+parent_el_width+'px" type="text" value="'+title_org+'" />' );
			jQuery( '.al-course-builder-title-text', title_el ).html( '<input type="text" value="' + title_org + '" />' );

			jQuery( '.al-course-builder-title-text input', title_el ).focus();
			jQuery( '.al-course-builder-title-text input', title_el ).select();

			jQuery( '.al-course-builder-edit-title-pencil', title_el ).hide();
			jQuery( '.al-course-builder-edit-title-ok', title_el ).show();
			jQuery( '.al-course-builder-edit-title-cancel', title_el ).show();

			jQuery( title_el ).on( 'click', '.al-course-builder-edit-title-ok', function( event_confirm ) {
				handle_title_save( event_confirm );
			} );

			jQuery( title_el ).on( 'keypress', ':focus', function( event_confirm ) {
				if ( event_confirm.keyCode == 13 ) {
					handle_title_save( event_confirm );
				}
			} );

			function handle_title_save( event_confirm ) {
				event_confirm.stopImmediatePropagation();

				var parent_el = jQuery( event_confirm.currentTarget ).parents( '.al-course-builder-item' );

				jQuery( parent_el ).removeClass( 'al-course-builder-title-edit' );
				var title_new = jQuery( '.al-course-builder-title-text input', title_el ).val();

				jQuery( '.al-course-builder-title-text input', title_el ).remove();
				jQuery( '.al-course-builder-edit-title-ok', title_el ).hide();
				jQuery( '.al-course-builder-edit-title-cancel', title_el ).hide();

				// Re-show the actions menu
				jQuery( '.al-course-builder-actions', parent_el ).show();

				if ( ( title_new != '' ) && ( title_new != title_org ) ) {
					jQuery( '.al-course-builder-title-text', title_el ).html( title_new );

					// Update our original title value with the new title.
					title_org = title_new;

					var parent_el = jQuery( title_el ).parents( '.al-course-builder-item' );
					if ( typeof parent_el !== 'undefined' ) {
						var step_id = jQuery( parent_el ).data( 'al-id' );
						var step_type = jQuery( parent_el ).data( 'al-type' );

						var post_data = {
							action: 'amrlms_builder_selector_step_title',
							builder_data: get_builder_asset_post_data(),
							builder_query_args: {
								new_title: title_new,
								post_id: step_id,
								post_type: step_type,
							},
						};
						console.log( 'post_data[%o]', post_data );

						jQuery.ajax( {
							type: 'POST',
							url: ajaxurl,
							dataType: 'json',
							cache: false,
							data: post_data,
							error: function( jqXHR, textStatus, errorThrown ) {
								//console.log('init: error HTTP Status['+jqXHR.status+'] '+errorThrown);
							},
							success: function( reply_data ) {
								if ( ( typeof reply_data.status !== 'undefined' ) && ( reply_data.status === true ) ) {
									var selector_item = jQuery( '#amrlms_builder_box_wrap .amrlms_selectors li#al-post-' + step_id );
									jQuery( '.al-course-builder-title-text', selector_item ).html( title_new );

									//var builder_item = jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items div#al-course-builder-lesson-item-'+step_id );
									var builder_item = jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items #al-post-' + step_id );
									jQuery( '.al-course-builder-title-text', builder_item ).first().html( title_new );
								}
							},
						} );
					}
				} else {
					jQuery( '.al-course-builder-title-text', title_el ).html( title_org );
				}
			}

			jQuery( title_el ).on( 'click', '.al-course-builder-edit-title-cancel', function( event_cancel ) {
				event_cancel.stopImmediatePropagation();

				var parent_el = jQuery( event_cancel.currentTarget ).parents( '.al-course-builder-item' );

				jQuery( parent_el ).removeClass( 'al-course-builder-title-edit' );
				jQuery( '.al-course-builder-title-text input', title_el ).remove();
				jQuery( '.al-course-builder-edit-title-ok', title_el ).hide();
				jQuery( '.al-course-builder-edit-title-cancel', title_el ).hide();

				// Re-show the actions menu
				jQuery( '.al-course-builder-actions', parent_el ).show();

				if ( jQuery( '.al-course-builder-action-show-hide', parent_el ).length ) {
					var selector_container = course_buider_get_parent_selector_container( parent_el ); // cspell:disable-line
					if ( ( typeof selector_container !== 'undefined' ) && ( jQuery( selector_container ).hasClass( 'amrlms_builder_items' ) ) ) {
						jQuery( '.al-course-builder-action-show-hide', parent_el ).show();
					}
				}
				jQuery( '.al-course-builder-title-text', title_el ).html( title_org );
			} );
		}
	}

	// Utility function. We need to see if an element is on the left or right side of CB.
	function course_buider_get_parent_selector_container( el ) { // cspell:disable-line
		if ( typeof el !== 'undefined' ) {
			var selector_container = jQuery( el ).closest( '.amrlms_selectors' );
			if ( ( typeof selector_container !== 'undefined' ) && ( selector_container.length > 0 ) ) {
				return selector_container[0];
			}
			var builder_container = jQuery( el ).closest( '.amrlms_builder_items' );
			if ( ( typeof builder_container !== 'undefined' ) && ( builder_container.length > 0 ) ) {
				return builder_container[0];
			}
		}
	}

	function selector_update_disabled_items( selector_type, disabled_ids ) {
		if ( selector_type !== '' ) {
			var selector_container = jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container[data-al-type="' + selector_type + '"]' );
			if ( typeof selector_container !== 'undefined' ) {
				var selected_items = jQuery( selector_container ).data( 'al-selected' );

				if ( ( typeof selected_items !== 'undefined' ) && ( selected_items.length ) ) {
					jQuery.each( selected_items, function( index, value ) {
						selector_set_item_disabled( selector_type, value, true );
					} );
				}
			}
		}
	}

	function selector_update_empty( selector_type ) {
		if ( selector_type !== '' ) {
			var selector_container = jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container[data-al-type="' + selector_type + '"]' );

			if ( jQuery( 'ul#amrlms-selector-post-listing-' + selector_type + ' li', selector_container ).length ) {
				jQuery( '.amrlms-selector-pager', selector_container ).show();
				jQuery( '.amrlms-selector-search', selector_container ).show();
			} else {
				jQuery( '.amrlms-selector-pager', selector_container ).hide();
				jQuery( '.amrlms-selector-search', selector_container ).hide();
			}
		}
	}

	function selector_set_item_disabled( selector_type, selected_id, disabled ) {
		if ( ( selector_type !== '' ) && ( selected_id !== '' ) ) {
			var disabled_items = jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-' + selector_type ).data( 'al-selected' );
			if ( typeof disabled_items === 'undefined' ) {
				disabled_items = [];
			}

			var changed = false;
			if ( disabled === true ) {
				jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-' + selector_type + ' ul.amrlms-selector-post-listing li[data-al-id="' + selected_id + '"]' ).addClass( 'al-disabled' );
				if ( disabled_items.indexOf( parseInt( selected_id ) ) === -1 ) {
					disabled_items.push( parseInt( selected_id ) );
					changed = true;
				}
			} else {
				jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-' + selector_type + ' ul.amrlms-selector-post-listing li[data-al-id="' + selected_id + '"]' ).removeClass( 'al-disabled' );
				disabled_items = disabled_items.filter( function( e ) {
					return e !== parseInt( selected_id );
				} );
				changed = true;
			}
			if ( changed == true ) {
				jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-' + selector_type ).data( 'al-selected', disabled_items );
			}
		}
	}

	function selector_set_item_selected( selector_type, selected_id, selected ) {
		if ( ( selector_type !== '' ) || ( selected_id !== '' ) ) {
			if ( selected === true ) {
				jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-' + selector_type + ' ul.amrlms-selector-post-listing li[data-al-id="' + selected_id + '"]' ).addClass( 'al-selected' );
			} else {
				jQuery( '#amrlms_builder_box_wrap .amrlms_selectors .amrlms-selector-container-' + selector_type + ' ul.amrlms-selector-post-listing li[data-al-id="' + selected_id + '"]' ).removeClass( 'al-selected' );
			}
		}
	}

	function selector_get_type_from_item( el ) {
		if ( el !== '' ) {
			var selector_container = jQuery( el ).closest( '.amrlms-selector-container' );
			if ( typeof selector_container !== 'undefined' ) {
				var selector_type = jQuery( selector_container ).data( 'al-type' );
				return selector_type;
			}
		}
	}

	jQuery( '.amrlms_selectors' ).on( 'click', '.al-course-builder-action-add', builder_add_new_step );
	function builder_add_new_step( event ) {
		event.stopImmediatePropagation();

		// Check to ensure we are not adding too quickly. This will show the spinner.
		if ( ! jQuery( event.currentTarget ).hasClass( 'al-course-builder-action-add-pending' ) ) {
			jQuery( event.currentTarget ).addClass( 'al-course-builder-action-add-pending' );

			var selector_container = jQuery( event.currentTarget ).closest( '.amrlms-selector-container' );
			if ( typeof selector_container !== 'undefined' ) {
				var selector_show_hide = jQuery( selector_container ).find( '.al-course-builder-action-show-hide' );
				if ( jQuery( selector_show_hide ).hasClass( 'al-course-builder-action-show' ) ) {
					jQuery( '.al-course-builder-action-show-hide', selector_container ).trigger( 'click', [ 'open' ] );
				}

				var selector_type = jQuery( selector_container ).data( 'al-type' );
				if ( typeof selector_type !== 'undefined' ) {
					var d = new Date();
					var n = d.getTime();
					var new_item_id = 'new-step-' + n;

					var first_item = jQuery( '.amrlms-row-placeholder li', selector_container ).clone();
					//console.log('first_item[%o]', first_item);

					jQuery( first_item ).attr( 'id', new_item_id );
					jQuery( first_item ).attr( 'data-al-id', '' );
					jQuery( first_item ).removeClass( 'al-disabled' );
					jQuery( first_item ).removeClass( 'al-selected' );
					jQuery( first_item ).removeClass( 'al-course-builder-title-edit' );
					jQuery( first_item ).addClass( 'al-new-step' );

					var title_el = jQuery( '.al-course-builder-header .al-course-builder-title', first_item );
					if ( jQuery( title_el ).hasClass( 'al-course-builder-title-edit' ) ) {
						if ( jQuery( 'input[type="text"]', title_el ).length ) {
							jQuery( 'input[type="text"]', title_el ).remove();
						}
					}

					jQuery( '#amrlms_builder_box_wrap .amrlms_selectors ul#amrlms-selector-post-listing-' + selector_type ).prepend( first_item );
					jQuery( '#amrlms_builder_box_wrap .amrlms_selectors ul#amrlms-selector-post-listing-' + selector_type + ' li' ).draggable( draggable_objects[selector_type] );
					jQuery( '#amrlms_builder_box_wrap #' + new_item_id + ' .al-course-builder-title-text' ).trigger( 'click' );

					selector_update_empty( selector_type );

					builder_trigger_new_steps_ajax( );

					// now hide the spinner
					jQuery( event.currentTarget ).removeClass( 'al-course-builder-action-add-pending' );
				}
			}
		}
	}

	function builder_trigger_new_steps_ajax( ) {
		if ( al_builder_new_step_ajax_pid == '' ) {
			if ( jQuery( '#amrlms_builder_box_wrap .al-new-step' ).length ) {
				var new_items_set = {};

				//jQuery( '#amrlms_builder_box_wrap .al-new-step' ).slice(0, 2).each( function( item_idx, item_el ) {
				jQuery( '#amrlms_builder_box_wrap .al-new-step' ).each( function( item_idx, item_el ) {
					var new_item = {};
					new_item.item_id = jQuery( item_el ).attr( 'id' );
					new_item.post_type = jQuery( item_el ).data( 'al-type' );

					if ( jQuery( 'input[type="text"]', item_el ).length ) {
						new_item.post_title = jQuery( 'input[type="text"]', item_el ).val();
					} else {
						new_item.post_title = jQuery( '.al-course-builder-title-text', item_el ).val();
					}
					new_items_set[new_item.item_id] = new_item;
				} );

				if ( Object.keys( new_items_set ).length > 0 ) {
					var post_data = {
						action: 'amrlms_builder_selector_step_new',
						builder_data: get_builder_asset_post_data(),
						builder_query_args: {
							new_steps: new_items_set,
						},
					};

					al_builder_new_step_ajax_pid = jQuery.ajax( {
						type: 'POST',
						url: ajaxurl,
						dataType: 'json',
						cache: false,
						data: post_data,
						error: function( jqXHR, textStatus, errorThrown ) {
							//console.log('init: error HTTP Status['+jqXHR.status+'] '+errorThrown);
						},
						success: function( reply_data ) {
							if ( typeof reply_data !== 'undefined' ) {
								if ( typeof reply_data.new_steps !== 'undefined' ) {
									jQuery.each( reply_data.new_steps, function( oal_step_id, new_step_set ) {
										if ( jQuery( '#amrlms_builder_box_wrap #' + oal_step_id ).length ) {
											if ( jQuery( '#amrlms_builder_box_wrap #' + oal_step_id ).hasClass( 'al-new-step' ) ) {
												jQuery( '#amrlms_builder_box_wrap #' + oal_step_id ).removeClass( 'al-new-step' );
												jQuery( '#amrlms_builder_box_wrap #' + oal_step_id ).attr( 'data-al-id', new_step_set.post_id );
												jQuery( '#amrlms_builder_box_wrap #' + oal_step_id + ' a.al-course-builder-action-view' ).attr( 'href', new_step_set.view_url.replace( /&amp;/g, '&' ) );
												jQuery( '#amrlms_builder_box_wrap #' + oal_step_id + ' a.al-course-builder-action-edit' ).attr( 'href', new_step_set.edit_url.replace( /&amp;/g, '&' ) );
												jQuery( '#amrlms_builder_box_wrap #' + oal_step_id ).attr( 'id', 'al-post-' + new_step_set.post_id );
											}
										}
									} );
								}
							}
							al_builder_new_step_ajax_pid = '';
							builder_trigger_new_steps_ajax();
						},
					} );
				}
			}
		}
	}

	function get_builder_asset_message( message_key ) {
		if ( typeof amrlms_builder_assets[al_typenow].messages !== 'undefined' ) {
			if ( ( typeof message_key !== 'undefined' ) && ( typeof amrlms_builder_assets[al_typenow].messages[message_key] !== 'undefined' ) ) {
				return amrlms_builder_assets[al_typenow].messages[message_key];
			}
			return amrlms_builder_assets[al_typenow].messages;
		}
	}

	function get_builder_asset_post_data( data_key ) {
		if ( typeof amrlms_builder_assets[al_typenow].post_data !== 'undefined' ) {
			if ( ( typeof data_key !== 'undefined' ) && ( typeof amrlms_builder_assets[al_typenow].post_data[data_key] !== 'undefined' ) ) {
				return amrlms_builder_assets[al_typenow].post_data[data_key];
			}
			return amrlms_builder_assets[al_typenow].post_data;
		}
	}

	jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).on( 'click', '.al-show-all', builder_show_all_selectors );
	function builder_show_all_selectors( event ) {
		jQuery( '#amrlms_builder_box_wrap .amrlms_selectors h3.amrlms-selector-header .al-course-builder-action-show-hide' ).trigger( 'click', [ 'open' ] );
	}

	jQuery( '#amrlms_builder_box_wrap .amrlms_selectors' ).on( 'click', '.al-hide-all', builder_hide_all_selectors );
	function builder_hide_all_selectors( event ) {
		jQuery( '#amrlms_builder_box_wrap .amrlms_selectors h3.amrlms-selector-header .al-course-builder-action-show-hide' ).trigger( 'click', [ 'close' ] );
	}

	jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).on( 'click', '.al-show-all', builder_show_all_builders );
	function builder_show_all_builders( event ) {
		jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .al-course-builder-action-show-hide' ).trigger( 'click', [ 'open' ] );
	}

	jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items' ).on( 'click', '.al-hide-all', builder_hide_all_builders );
	function builder_hide_all_builders( event ) {
		jQuery( '#amrlms_builder_box_wrap .amrlms_builder_items .al-course-builder-action-show-hide' ).trigger( 'click', [ 'close' ] );
	}

	// Enf of functions
} );
