if (
	typeof amrlms_admin_settings_data !== 'undefined' &&
	typeof amrlms_admin_settings_data.json !== 'undefined'
) {
	amrlms_admin_settings_data = amrlms_admin_settings_data.json.replace(
		/&quot;/g,
		'"'
	);
	amrlms_admin_settings_data = jQuery.parseJSON(
		amrlms_admin_settings_data
	);
} else {
	amrlms_admin_settings_data = {};
}

jQuery(function () {
	amrlms_course_edit_page_billing_cycle_javascript();

	if (
		jQuery('.amrlms_options .amrlms_option_input select[data-al-select2="1"]')
			.length
	) {
		jQuery(
			'.amrlms_options .amrlms_option_input select[data-al-select2="1"]'
		).each(function (idx, item) {
			const parent_al_select = jQuery(item).parent('span.al-select');
			if (typeof parent_al_select !== 'undefined') {
				jQuery(parent_al_select).addClass('al-select2');
			}

			const select2_args = amrlms_get_base_select2_args();

			let placeholder = jQuery(item).attr('placeholder');
			if (typeof placeholder === 'undefined' || placeholder === '') {
				placeholder = jQuery("option[value='']", item).text();
			}
			if (typeof placeholder === 'undefined' || placeholder === '') {
				placeholder = 'Select an option';
			}
			select2_args.placeholder = placeholder;

			select2_args.ajax = amrlms_settings_select2_ajax(item);
			jQuery(item).select2(select2_args);
		});
	}

	if (
		jQuery(
			'body.edit-php .tablenav.top select[data-al-select2="1"], body.users-php .tablenav.top select[data-al-select2="1"]'
		).length
	) {
		jQuery(
			'body.edit-php .tablenav.top select[data-al-select2="1"], body.users-php .tablenav.top select[data-al-select2="1"]'
		).each(function (idx, item) {
			const select2_args = amrlms_get_base_select2_args();

			let placeholder = jQuery(item).attr('placeholder');
			if (typeof placeholder === 'undefined' || placeholder === '') {
				placeholder = jQuery("option[value='']", item).text();
			}
			if (typeof placeholder === 'undefined' || placeholder === '') {
				placeholder = 'Select an option';
			}
			select2_args.placeholder = placeholder;

			select2_args.ajax = amrlms_listing_select2_ajax(item);
			jQuery(item).select2(select2_args);
		});
	}

	/**
	 * Populate Select2 dropdowns with data
	 *
	 * @param  action
	 * @param  el
	 * @return {{url, dataType: string, method: string, delay: number, data: data, processResults: processResults}}
	 */
	function amrlms_listing_select2_ajax(el) {
		const listing_nonce =
			jQuery('#al-listing-nonce').data('al-listing-nonce');
		if (typeof listing_nonce === 'undefined' || listing_nonce === '') {
			return null;
		}

		const selector_query_data = jQuery(el).data('al-selector-query-data');
		if (
			typeof selector_query_data === 'undefined' ||
			selector_query_data === ''
		) {
			return null;
		}

		if (
			typeof selector_query_data.selector_key === 'undefined' ||
			selector_query_data.selector_key === ''
		) {
			return null;
		}

		// Trigger change when the selector is cleared.
		jQuery(el).on('select2:unselect', function (e) {
			jQuery(el).trigger('change');
		});

		return {
			url: amrlms_admin_settings_data.ajaxurl,
			dataType: 'json',
			method: 'post',
			delay: 1500,
			cache: true,
			data(params) {
				const query_data = {};
				query_data.selector_key = selector_query_data.selector_key;
				query_data.selector_filters = {};

				// We need to get the values from our related filters.
				if (
					typeof selector_query_data.selector_filters !== 'undefined'
				) {
					jQuery.each(
						selector_query_data.selector_filters,
						function (idx, selector_filter) {
							if (selector_filter !== '') {
								if (
									jQuery(
										'body.edit-php .tablenav.top select[data-al-selector-nonce="' +
											selector_filter +
											'"], body.users-php .tablenav.top select[data-al-selector-nonce="' +
											selector_filter +
											'"]'
									).length
								) {
									const selector_filter_value = jQuery(
										'body.edit-php .tablenav.top select[data-al-selector-nonce="' +
											selector_filter +
											'"], body.users-php .tablenav.top select[data-al-selector-nonce="' +
											selector_filter +
											'"]'
									).val();
									query_data.selector_filters[
										selector_filter
									] = selector_filter_value;
								}
							}
						}
					);
				}

				return {
					action: 'amrlms_listing_select2_query',
					listing_nonce,
					query_data: query_data || '',
					search: params.term || '',
					page: params.page || 1,
				};
			},
			processResults(response, params) {
				params.page = params.page || 1;

				return {
					results: response.items,
					pagination: {
						more: params.page < response.total_pages,
					},
				};
			},
		};
	}

	/**
	 * Handle color picker settings fields.
	 */
	if (
		jQuery(
			'.amrlms_input_type_colorpicker .amrlms-section-field-colorpicker'
		).length
	) {
		jQuery(
			'.amrlms_input_type_colorpicker .amrlms-section-field-colorpicker'
		).wpColorPicker();
	}

	/**
	 * Handle the combination Select + Button field type actions.
	 */
	if (jQuery('.amrlms_options .amrlms_input_type_select-edit-delete').length) {
		jQuery('.amrlms_options .amrlms_input_type_select-edit-delete').each(
			function (idx, item) {
				const item_spinner = jQuery(item).find('.spinner');
				item_spinner.css('float', 'none');

				jQuery(item)
					.find('select')
					.on('change', function (e) {
						const select_val = jQuery(item).find('select').val();

						// Hide any previous update message.
						jQuery(item).find('.message').hide();

						if (select_val.length) {
							const select_text = jQuery(item)
								.find('select option:selected')
								.text();
							jQuery(item)
								.find('input[type="text"]')
								.val(select_text);
							jQuery(item)
								.find('input[type="text"]')
								.attr('disabled', false);
							jQuery(item)
								.find('input[type="button"]')
								.attr('disabled', false);
						} else {
							jQuery(item).find('input[type="text"]').val('');
							jQuery(item)
								.find('input[type="button"]')
								.attr('disabled', true);
							jQuery(item)
								.find('input[type="text"]')
								.attr('disabled', true);
						}
					});

				jQuery(item)
					.find('input[type="button"]')
					.on('click', function (e) {
						const fieal_action = jQuery(e.currentTarget).data(
							'action'
						);
						const fieal_value = jQuery(item).find('select').val();
						const updated_text = jQuery(item)
							.find('input[type="text"]')
							.val();

						const post_data = jQuery(item)
							.find('.ajax_data')
							.data('ajax');
						if (typeof post_data !== 'undefined') {
							post_data.fieal_action = fieal_action;
							post_data.fieal_value = fieal_value;
							post_data.fieal_text = updated_text;

							item_spinner.css('visibility', 'visible');

							jQuery.ajax({
								type: 'POST',
								url: ajaxurl,
								dataType: 'json',
								cache: false,
								data: post_data,
								error(jqXHR, textStatus, errorThrown) {},
								success(reply_data) {
									item_spinner.css('visibility', 'hidden');

									if (
										typeof reply_data.status !==
											'undefined' &&
										reply_data.status === true
									) {
										if (fieal_action == 'update') {
											jQuery(item)
												.find(
													'select option[value="' +
														fieal_value +
														'"]'
												)
												.text(updated_text);
										} else if (fieal_action == 'delete') {
											jQuery(item)
												.find(
													'select option[value="' +
														fieal_value +
														'"]'
												)
												.remove();
										}

										jQuery(item).find('select').val('');
										jQuery(item)
											.find('input[type="text"]')
											.val('');
									}

									if (
										typeof reply_data.message !==
										'undefined'
									) {
										jQuery(item)
											.find('.message')
											.html(reply_data.message);
										jQuery(item)
											.find('.message')
											.show()
											.fadeOut(3000);
									}
								},
							});
						}
					});
			}
		);
	}

	/**
	 * Handle Media Upload setting fields.
	 */
	if (
		jQuery('.amrlms_options .amrlms-section-field-media-upload_wrapper')
			.length
	) {
		jQuery(
			'.amrlms_options .amrlms-section-field-media-upload_wrapper'
		).each(function (idx, item) {
			const media_upload_field = jQuery(item).find(
				'.amrlms-section-field-media-upload'
			);
			const media_preview_field = jQuery(item).find('img.image-preview');

			jQuery(item)
				.find('input[type="button"].image-upload-button')
				.on('click', function (e) {
					e.preventDefault();
					let file_frame;

					// If the media frame already exists, reopen it.
					if (file_frame) {
						// Open frame
						file_frame.open();
						return;
					}

					// Create the media frame.
					file_frame = wp.media.frames.file_frame = wp.media({
						title: 'Select a image to upload',
						button: {
							text: 'Use this image',
						},
						multiple: false, // Set to true to allow multiple files to be selected
					});

					// When an image is selected, run a callback.
					file_frame.on('select', function () {
						// We set multiple to false so only get one image from the uploader
						attachment = file_frame
							.state()
							.get('selection')
							.first()
							.toJSON();

						// Do something with attachment.id and/or attachment.url here
						jQuery(media_preview_field)
							.attr('src', attachment.url)
							.css('width', 'auto');
						jQuery(media_upload_field).val(attachment.id);
					});

					// Finally, open the modal
					file_frame.open();
				});

			jQuery(item)
				.find('input[type="button"].image-remove-button')
				.on('click', function (e) {
					e.preventDefault();
					jQuery(media_upload_field).val('');
					const default_image_url =
						jQuery(media_preview_field).data('default');
					if (typeof default_image_url !== 'undefined') {
						jQuery(media_preview_field).attr(
							'src',
							default_image_url
						);
					} else {
						jQuery(media_preview_field).attr('src', '');
					}
				});
		});
	}

	/**
	 * On the Course Settings metabox. If it contains no items we remove the metabox.
	 */
	if (
		!jQuery(
			'body.post-type-amrlms-courses #amrlms-courses.postbox .inside .amrlms_input'
		).length
	) {
		jQuery('body.post-type-amrlms-courses #amrlms-courses.postbox').remove();
	}

	/**
	 * On the Lesson Settings metabox. If it contains no items we remove the metabox.
	 */
	if (
		!jQuery(
			'body.post-type-amrlms-lessons #amrlms-lessons.postbox .inside .amrlms_input'
		).length
	) {
		jQuery('body.post-type-amrlms-lessons #amrlms-lessons.postbox').remove();
	}

	/**
	 * On the Lesson Settings metabox. If it contains no items we remove the metabox.
	 */
	if (
		!jQuery(
			'body.post-type-amrlms-topic #amrlms-topic.postbox .inside .amrlms_input'
		).length
	) {
		jQuery('body.post-type-amrlms-topic #amrlms-topic.postbox').remove();
	}

	/**
	 * On the Quiz Settings metabox. If it contains no items we remove the metabox.
	 */
	if (
		!jQuery(
			'body.post-type-amrlms-quiz #amrlms-quiz.postbox .inside .amrlms_input'
		).length
	) {
		jQuery('body.post-type-amrlms-quiz #amrlms-quiz.postbox').remove();
	}

	/**
	 * On the Question Settings metabox. If it contains no items we remove the metabox.
	 */
	if (
		!jQuery(
			'body.post-type-amrlms-question #amrlms-question.postbox .inside .amrlms_input'
		).length
	) {
		jQuery('body.post-type-amrlms-question #amrlms-question.postbox').remove();
	}

	/**
	 * For the checkbox-switch can have dual labels. One for the 'on' state and one for the
	 * 'off' state. This piece of code hooks into the change early event and swaps the labels.
	 */
	jQuery('.amrlms_options').on(
		'al_setting_switch_changed_early',
		function (event) {
			if (
				jQuery(event.al_trigger_data.element).hasClass(
					'amrlms-section-field-checkbox-switch'
				)
			) {
				const al_switch_wrapper = jQuery(
					event.al_trigger_data.element
				).parents('.al-switch-wrapper');
				if (
					typeof al_switch_wrapper !== 'undefined' &&
					jQuery('span.label-text-multiple', al_switch_wrapper).length
				) {
					// cspell:disable-line -- too many CSS related references.
					jQuery('span.label-text-multiple', al_switch_wrapper)
						.find('.al-label-text')
						.hide(); // cspell:disable-line -- too many CSS related references.
					if ('checked' === event.al_trigger_data.state) {
						const switch_val = jQuery(
							event.al_trigger_data.element
						).val();
						jQuery('span.label-text-multiple', al_switch_wrapper)
							.find('.al-label-text-' + switch_val)
							.show(); // cspell:disable-line -- too many CSS related references.
					} else {
						jQuery('span.label-text-multiple', al_switch_wrapper)
							.find('span.al-label-text-')
							.show(); // cspell:disable-line -- too many CSS related references.
					}
				}
			}
		}
	);

	/**
	 * Handle Settings fields switch open/close state change logic.
	 */
	if (
		jQuery('.amrlms_options input.amrlms-section-field-checkbox-switch')
			.length
	) {
		jQuery(
			'.amrlms_options input.amrlms-section-field-checkbox-switch'
		).each(function (idx, item) {
			jQuery(item).on('click', function (e) {
				const is_inverted =
					jQuery(e.currentTarget).data('inverted') === 1;

				checked_state = is_inverted ? 'checked' : 'unchecked';
				if (jQuery(e.currentTarget).is(':checked')) {
					checked_state = is_inverted ? 'unchecked' : 'checked';
				}

				const trigger_data = {
					type: 'al_setting_switch_changed_early',
					element: e.currentTarget,
					class: settings_sub_trigger_class,
					state: checked_state,
				};

				jQuery('.amrlms_options').trigger({
					type: 'al_setting_switch_changed_early',
					al_trigger_data: trigger_data,
				});

				var settings_sub_trigger_class = jQuery(e.currentTarget).data(
					'settings-sub-trigger'
				);
				if (
					typeof settings_sub_trigger_class !== 'undefined' &&
					jQuery('.amrlms_options .' + settings_sub_trigger_class)
						.length
				) {
					trigger_data.type = 'al_setting_switch_sub_changed_late';

					if ('checked' === checked_state) {
						jQuery(
							'.amrlms_options .' + settings_sub_trigger_class
						).slideDown(500, function () {
							jQuery(
								'.amrlms_options .' + settings_sub_trigger_class
							).removeClass('al-settings-sub-state-closed');
							jQuery(
								'.amrlms_options .' + settings_sub_trigger_class
							).addClass('al-settings-sub-state-open');

							jQuery('.amrlms_options').trigger({
								type: trigger_data.type,
								al_trigger_data: trigger_data,
							});
						});
					} else {
						jQuery(
							'.amrlms_options .' + settings_sub_trigger_class
						).slideUp(400, function () {
							jQuery(
								'.amrlms_options .' + settings_sub_trigger_class
							).addClass('al-settings-sub-state-closed');
							jQuery(
								'.amrlms_options .' + settings_sub_trigger_class
							).removeClass('al-settings-sub-state-open');

							jQuery('.amrlms_options').trigger({
								type: trigger_data.type,
								al_trigger_data: trigger_data,
							});
						});
					}
				}
				const settings_inner_trigger_class = jQuery(
					e.currentTarget
				).data('settings-inner-trigger');
				if (
					typeof settings_inner_trigger_class !== 'undefined' &&
					jQuery('.amrlms_options .' + settings_inner_trigger_class)
						.length
				) {
					trigger_data.type = 'al_setting_switch_inner_changed_late';

					if ('checked' === checked_state) {
						jQuery(
							'.amrlms_options .' + settings_inner_trigger_class
						).slideDown(500, function () {
							jQuery(
								'.amrlms_options .' + settings_inner_trigger_class
							).removeClass('al-settings-inner-state-closed');
							jQuery(
								'.amrlms_options .' + settings_inner_trigger_class
							).addClass('al-settings-inner-state-open');

							jQuery('.amrlms_options').trigger({
								type: trigger_data.type,
								al_trigger_data: trigger_data,
							});
						});
					} else {
						jQuery(
							'.amrlms_options .' + settings_inner_trigger_class
						).slideUp(400, function () {
							jQuery(
								'.amrlms_options .' + settings_inner_trigger_class
							).addClass('al-settings-inner-state-closed');
							jQuery(
								'.amrlms_options .' + settings_inner_trigger_class
							).removeClass('al-settings-inner-state-open');

							jQuery('.amrlms_options').trigger({
								type: trigger_data.type,
								al_trigger_data: trigger_data,
							});
						});
					}
				}
				//e.preventDefault();
				e.stopPropagation();
			});
		});
	}

	/**
	 * Handle Settings fields select state change logic.
	 */
	if (jQuery('.amrlms_options select.amrlms-section-field-select').length) {
		jQuery('.amrlms_options select.amrlms-section-field-select').each(
			function (idx, item) {
				jQuery(item).on('change', function (e) {
					let select_val = jQuery(e.currentTarget).val();
					if (
						typeof select_val === 'undefined' ||
						'-1' == select_val
					) {
						select_val = '';
					}

					const trigger_data = {
						element: e.currentTarget,
						state: 'open',
						value: select_val,
					};

					const settings_sub_trigger_class = jQuery(
						e.currentTarget
					).data('settings-sub-trigger');
					if (
						typeof settings_sub_trigger_class !== 'undefined' &&
						'' !== settings_sub_trigger_class
					) {
						trigger_data.class = settings_inner_trigger_class;
						trigger_data.type =
							'al_setting_select_sub_changed_early';

						if (
							jQuery(
								'.amrlms_options .' + settings_sub_trigger_class
							).length
						) {
							trigger_data.state = 'closed';

							// First we need to close any open items
							jQuery(
								'.amrlms_options .' + settings_sub_trigger_class
							).each(function (idx, item) {
								jQuery(item).slideUp('fast', function () {
									jQuery(item).removeClass(
										'al-settings-sub-state-open'
									);
									jQuery(item).addClass(
										'al-settings-sub-state-closed'
									);

									jQuery('.amrlms_options').trigger({
										type: trigger_data.type,
										al_trigger_data: trigger_data,
									});
								});
							});
						}

						if ('' !== select_val) {
							//settings_sub_trigger_class = settings_sub_trigger_class + '_'+select_val;
							if (
								jQuery(
									'.amrlms_options .' +
										settings_sub_trigger_class
								).length
							) {
								trigger_data.class = settings_sub_trigger_class;
								jQuery('.amrlms_options').trigger({
									type: trigger_data.type,
									al_trigger_data: trigger_data,
								});

								trigger_data.type =
									'al_setting_switch_sub_changed_late';
								trigger_data.state = 'open';

								jQuery(
									'.amrlms_options .' +
										settings_sub_trigger_class
								).slideDown(500, function () {
									jQuery(
										'.amrlms_options .' +
											settings_sub_trigger_class
									).removeClass(
										'al-settings-sub-state-closed'
									);
									jQuery(
										'.amrlms_options .' +
											settings_sub_trigger_class
									).addClass('al-settings-sub-state-open');

									jQuery('.amrlms_options').trigger({
										type: trigger_data.type,
										al_trigger_data: trigger_data,
									});
								});
							}
						}
					}

					var settings_inner_trigger_class = jQuery(
						e.currentTarget
					).data('settings-inner-trigger');
					if (
						typeof settings_inner_trigger_class !== 'undefined' &&
						'' !== settings_inner_trigger_class
					) {
						trigger_data.class = settings_inner_trigger_class;

						// First we need to close any open items
						const parent_fieldset = jQuery(e.currentTarget).parents(
							'.amrlms_option_div'
						)[0];
						if (typeof parent_fieldset !== 'undefined') {
							jQuery(
								'.al-settings-inner-state-open',
								parent_fieldset
							).each(function (idx, item) {
								jQuery(item).slideUp('fast', function () {
									jQuery(item).removeClass(
										'al-settings-inner-state-open'
									);
									jQuery(item).addClass(
										'al-settings-inner-state-closed'
									);

									trigger_data.type =
										'al_setting_switch_sub_changed_late';
									trigger_data.state = 'closed';

									jQuery('.amrlms_options').trigger({
										type: 'al_setting_select_changed_early',
										al_trigger_data: trigger_data,
									});
								});
							});
						}

						settings_inner_trigger_class =
							settings_inner_trigger_class + '_' + select_val;

						if (
							jQuery(
								'.amrlms_options .' + settings_inner_trigger_class
							).length
						) {
							trigger_data.type =
								'al_setting_switch_inner_changed_early';
							trigger_data.state = 'open';

							jQuery('.amrlms_options').trigger({
								type: trigger_data.type,
								al_trigger_data: trigger_data,
							});

							trigger_data.type =
								'al_setting_switch_inner_changed_late';
							jQuery(
								'.amrlms_options .' + settings_inner_trigger_class
							).slideDown(500, function () {
								jQuery(
									'.amrlms_options .' +
										settings_inner_trigger_class
								).removeClass('al-settings-inner-state-closed');
								jQuery(
									'.amrlms_options .' +
										settings_inner_trigger_class
								).addClass('al-settings-inner-state-open');

								jQuery('.amrlms_options').trigger({
									type: trigger_data.type,
									al_trigger_data: trigger_data,
								});
							});
						}
					}

					//e.preventDefault();
					e.stopPropagation();
				});
			}
		);
	}

	/**
	 * Handle Settings fields radio open/close state change logic.
	 */
	if (jQuery('.amrlms_options input.amrlms-section-field-radio').length) {
		jQuery('.amrlms_options input.amrlms-section-field-radio').each(
			function (idx, item) {
				jQuery(item).on('click', function (e) {
					// First we need to close any open items
					const parent_fieldset = jQuery(e.currentTarget).parents(
						'fieldset'
					)[0];
					if (typeof parent_fieldset !== 'undefined') {
						jQuery(
							'.al-settings-inner-state-open',
							parent_fieldset
						).each(function (idx, item) {
							jQuery(item).slideUp('fast', function () {
								jQuery(item).removeClass(
									'al-settings-inner-state-open'
								);
								jQuery(item).addClass(
									'al-settings-inner-state-closed'
								);

								jQuery('.amrlms_options').trigger({
									type: 'al_setting_radio_changed_early',
									al_trigger_data: {
										type: 'al_setting_changed',
										element: item,
										class: '',
										state: 'unchecked',
									},
								});
							});
						});
					}

					const settings_sub_trigger_class = jQuery(item).data(
						'settings-inner-trigger'
					);
					if (
						typeof settings_sub_trigger_class !== 'undefined' &&
						jQuery('.amrlms_options .' + settings_sub_trigger_class)
							.length
					) {
						checked_state = 'unchecked';
						if (jQuery(e.currentTarget).is(':checked')) {
							checked_state = 'checked';
						}

						const trigger_data = {
							type: 'al_setting_radio_inner_changed_early',
							element: e.currentTarget,
							class: settings_sub_trigger_class,
							state: checked_state,
						};
						jQuery('.amrlms_options').trigger({
							type: 'al_setting_changed_early',
							al_trigger_data: trigger_data,
						});

						trigger_data.type =
							'al_setting_radio_inner_changed_later';
						if ('checked' === checked_state) {
							jQuery(
								'.amrlms_options .' + settings_sub_trigger_class
							).slideDown(500, function () {
								jQuery(
									'.amrlms_options .' +
										settings_sub_trigger_class
								).removeClass('al-settings-inner-state-closed');
								jQuery(
									'.amrlms_options .' +
										settings_sub_trigger_class
								).addClass('al-settings-inner-state-open');

								jQuery('.amrlms_options').trigger({
									type: trigger_data.type,
									al_trigger_data: trigger_data,
								});
							});
						} else {
							jQuery(
								'.amrlms_options .' + settings_sub_trigger_class
							).slideUp(400, function () {
								jQuery(
									'.amrlms_options .' +
										settings_sub_trigger_class
								).removeClass('al-settings-inner-state-open');
								jQuery(
									'.amrlms_options .' +
										settings_sub_trigger_class
								).addClass('al-settings-inner-state-closed');

								jQuery('.amrlms_options').trigger({
									type: trigger_data.type,
									al_trigger_data: trigger_data,
								});
							});
						}
					}
					//e.preventDefault();
					e.stopPropagation();
				});
			}
		);
	}

	/**
	 * Advanced Settings inline fields toggle.
	 */
	/*
	if (jQuery('.amrlms_options .al-settings-sub-advanced a.al-settings-sub-advanced-trigger').length) {
		jQuery('.amrlms_options .al-settings-sub-advanced a.al-settings-sub-advanced-trigger').each(function (idx, item) {
			jQuery(item).on( 'click', function (e) {
				var parent_div = jQuery(e.currentTarget).parent('div.al-settings-sub-advanced');
				if (parent_div !== undefined) {
					var advanced_inner = jQuery('div.al-settings-sub-advanced-inner', parent_div);
					if (advanced_inner !== undefined) {
						jQuery(advanced_inner).slideToggle(500, function () {
						});
					}
				}
			});
		});
	}
	*/

	/**
	 * Used on the Quiz Result Messages expand/collapse.
	 */
	if (jQuery('.amrlms_options #resultList li .expand-arrow').length) {
		jQuery('.amrlms_options #resultList li .expand-arrow').each(function (
			idx,
			item
		) {
			jQuery(item).on('click', function (e) {
				const parent_li = jQuery(e.currentTarget).parents('li');
				if (parent_li !== undefined) {
					const div_resultEditor = jQuery('.resultEditor', parent_li);
					if (div_resultEditor !== undefined) {
						if (
							jQuery(e.currentTarget).hasClass(
								'expand-arrow-down'
							)
						) {
							jQuery(e.currentTarget).addClass('expand-arrow-up');
							jQuery(e.currentTarget).removeClass(
								'expand-arrow-down'
							);
							jQuery(div_resultEditor).slideDown(400);
						} else {
							jQuery(e.currentTarget).addClass(
								'expand-arrow-down'
							);
							jQuery(e.currentTarget).removeClass(
								'expand-arrow-up'
							);

							jQuery(div_resultEditor).slideUp(500);
						}
					}
				}
			});
		});
	}

	/**
	 * Handle coordination between three checkbox-switch elements. Only one can
	 * be active. When one is active the other two are disabled and show tooltip
	 * messages.
	 */
	var amrlms_settings_track_items = {};
	if (jQuery('body.post-type-amrlms-lessons .amrlms_options').length) {
		amrlms_settings_track_items = {
			'amrlms-lesson-display-content-settings_lesson_video_enabled':
				'',
			'amrlms-lesson-display-content-settings_lesson_assignment_upload':
				'',
			'amrlms-lesson-display-content-settings_forced_lesson_time_enabled':
				'',
		};
		amrlms_update_radio_tracked_items();
	}

	if (jQuery('body.post-type-amrlms-topic .amrlms_options').length) {
		var amrlms_settings_track_items = {
			'amrlms-topic-display-content-settings_lesson_video_enabled': '',
			'amrlms-topic-display-content-settings_lesson_assignment_upload':
				'',
			'amrlms-topic-display-content-settings_forced_lesson_time_enabled':
				'',
		};
		amrlms_update_radio_tracked_items();
	}

	jQuery('.amrlms_options').on(
		'al_setting_switch_changed_early',
		function (event) {
			amrlms_update_radio_tracked_items();
		}
	);

	function amrlms_update_radio_tracked_items() {
		let checked_count = 0;
		if (!jQuery.isEmptyObject(amrlms_settings_track_items)) {
			jQuery.each(
				amrlms_settings_track_items,
				function (item_id, value) {
					if (jQuery('.amrlms_options input#' + item_id).length) {
						if (
							jQuery('.amrlms_options input#' + item_id).is(
								':checked'
							)
						) {
							amrlms_settings_track_items[item_id] = true;
							checked_count += 1;
						} else {
							amrlms_settings_track_items[item_id] = false;
						}
					}
				}
			);

			if (checked_count > 0) {
				jQuery.each(
					amrlms_settings_track_items,
					function (item_id, value) {
						if (value !== true) {
							jQuery('#' + item_id).attr('disabled', 'disabled');
							jQuery('#' + item_id)
								.parent('.al-switch')
								.addClass('-disabled');
						}
					}
				);
			} else {
				jQuery.each(
					amrlms_settings_track_items,
					function (item_id, value) {
						if (value !== true) {
							jQuery('#' + item_id).attr('disabled', false);
							jQuery('#' + item_id)
								.parent('.al-switch')
								.removeClass('-disabled');
						}
					}
				);
			}
		}
	}

	/**
	 * Handle the Lessons selector on the Topic edit screen when the Course selector is changed.
	 */

	jQuery(
		'body.post-type-amrlms-topic .amrlms_options select#amrlms-topic-access-settings_course'
	).on('change', function () {
		if (window.amrlms_topic_lesson == undefined) {
			window.amrlms_topic_lesson = jQuery(
				'body.post-type-amrlms-topic .amrlms_options select#amrlms-topic-access-settings_lesson'
			).val();
		}

		const course_val = jQuery(
			'body.post-type-amrlms-topic .amrlms_options select#amrlms-topic-access-settings_course'
		).val();
		if (
			typeof course_val === 'undefined' ||
			course_val === null ||
			course_val === ''
		) {
			jQuery(
				'body.post-type-amrlms-topic .amrlms_options select#amrlms-topic-access-settings_lesson'
			).html('');
			return null;
		}

		const data = {
			action: 'select_a_lesson',
			course_id: jQuery(this).val(),
		};

		if (
			jQuery(
				'body.post-type-amrlms-topic .amrlms_options select#amrlms-topic-access-settings_lesson'
			).length
		) {
			if (window.amrlms_topic_lesson != '') {
				const lesson_selector_nonce = jQuery(
					'body.post-type-amrlms-topic .amrlms_options select#amrlms-topic-access-settings_lesson'
				).data('al_selector_nonce');
				if (typeof lesson_selector_nonce !== 'undefined') {
					data.al_selector_nonce = lesson_selector_nonce;
				}
				const lesson_selector_default = jQuery(
					'body.post-type-amrlms-topic .amrlms_options select#amrlms-topic-access-settings_lesson'
				).data('al_selector_default');
				if (typeof lesson_selector_default !== 'undefined') {
					data.al_selector_default = lesson_selector_default;
				}
				jQuery.post(
					ajaxurl,
					data,
					function (json) {
						window.response = json;
						html = ''; //'<option value="0">' + amrlms_data.select_a_lesson_lang + '</option>';
						jQuery.each(json.opt, function (i, opt) {
							if (opt.key != '' && opt.key != '0') {
								selected =
									opt.key == window.amrlms_topic_lesson
										? 'selected=selected'
										: '';
								html +=
									"<option value='" +
									opt.key +
									"' " +
									selected +
									'>' +
									opt.value +
									'</option>';
							}
						});
						jQuery(
							'body.post-type-amrlms-topic .amrlms_options select#amrlms-topic-access-settings_lesson'
						).html(html);
					},
					'json'
				);
			}
		}
	});

	/**
	 * Handle the Lessons selector on the Topic edit screen when the Course selector is changed.
	 */
	jQuery(
		'body.post-type-amrlms-quiz .amrlms_options select#amrlms-quiz-access-settings_course'
	).on('change', function () {
		if (window.amrlms_quiz_lesson == undefined) {
			window.amrlms_quiz_lesson = jQuery(
				'body.post-type-amrlms-quiz .amrlms_options select#amrlms-quiz-access-settings_lesson'
			).val();
		}

		const course_val = jQuery(
			'body.post-type-amrlms-quiz .amrlms_options select#amrlms-quiz-access-settings_course'
		).val();
		if (
			typeof course_val === 'undefined' ||
			course_val === null ||
			course_val === ''
		) {
			jQuery(
				'body.post-type-amrlms-quiz .amrlms_options select#amrlms-quiz-access-settings_lesson'
			).html('');
			return null;
		}
		const data = {
			action: 'select_a_lesson_or_topic',
			course_id: jQuery(this).val(),
		};

		if (
			jQuery(
				'body.post-type-amrlms-quiz .amrlms_options select#amrlms-quiz-access-settings_lesson'
			).length
		) {
			const lesson_selector_nonce = jQuery(
				'body.post-type-amrlms-quiz .amrlms_options select#amrlms-quiz-access-settings_lesson'
			).data('al_selector_nonce');
			if (typeof lesson_selector_nonce !== 'undefined') {
				data.al_selector_nonce = lesson_selector_nonce;
			}

			const lesson_selector_default = jQuery(
				'body.post-type-amrlms-quiz .amrlms_options select#amrlms-quiz-access-settings_lesson'
			).data('al_selector_default');
			if (typeof lesson_selector_default !== 'undefined') {
				data.al_selector_default = lesson_selector_default;
			}
			jQuery.post(
				ajaxurl,
				data,
				function (json) {
					window.response = json;
					html = ''; //'<option value="0">' + amrlms_data.select_a_lesson_lang + '</option>';
					jQuery.each(json.opt, function (i, opt) {
						if (opt.key != '' && opt.key != '0') {
							selected =
								opt.key == window.amrlms_quiz_lesson
									? 'selected=selected'
									: '';
							html +=
								"<option value='" +
								opt.key +
								"' " +
								selected +
								'>' +
								opt.value +
								'</option>';
						}
					});
					jQuery(
						'body.post-type-amrlms-quiz .amrlms_options select#amrlms-quiz-access-settings_lesson'
					).html(html);
				},
				'json'
			);
		}
	});

	/**
	 * Handle the Quiz Run Once Cookie Selector.
	 */
	if (
		jQuery('select#amrlms-quiz-progress-settings_quizRunOnceType').length
	) {
		jQuery('select#amrlms-quiz-progress-settings_quizRunOnceType').on(
			'change',
			function () {
				const select_val = jQuery(this).val();

				// Always hide this.
				jQuery(
					'#amrlms-quiz-progress-settings_quizRunOnceCookie_field'
				).hide();

				// If value is '2' for Logged in users only then no cookie is used.
				// So hide the cookie field.
				if (select_val == 2) {
					jQuery(
						'#amrlms-quiz-progress-settings_quiz_reset_cookies_field'
					).hide();
				} else {
					jQuery(
						'#amrlms-quiz-progress-settings_quiz_reset_cookies_field'
					).show();
				}
			}
		);
		jQuery(
			'select#amrlms-quiz-progress-settings_quizRunOnceType'
		).change();
	}

	/**
	 * Handle Settings Themes select state change logic.
	 */
	if (
		jQuery(
			'.amrlms_options select#amrlms_settings_courses_themes_active_theme'
		).length
	) {
		jQuery(
			'.amrlms_options select#amrlms_settings_courses_themes_active_theme'
		).each(function (idx, item) {
			jQuery(item).on('change', function (e) {
				let select_theme_val = jQuery(e.currentTarget).val();

				// If a theme inherits settings from another theme then we need to change the select value to the parent theme.
				if (
					amrlms_admin_settings_data.themes_inheriting_settings[
						select_theme_val
					] !== undefined
				) {
					select_theme_val =
						amrlms_admin_settings_data
							.themes_inheriting_settings[select_theme_val];
				}

				jQuery(
					'.amrlms_options .al-theme-settings-section-state-open'
				).slideUp(500, function () {
					jQuery(this).removeClass(
						'al-theme-settings-section-state-open'
					);
					jQuery(this).addClass(
						'al-theme-settings-section-state-closed'
					);
				});

				if (select_theme_val !== '') {
					jQuery(
						'.amrlms_options .al-theme-settings-section-' +
							select_theme_val
					).slideDown(500, function () {
						jQuery(this).removeClass(
							'al-theme-settings-section-state-closed'
						);
						jQuery(this).addClass(
							'al-theme-settings-section-state-open'
						);
					});
				}

				e.stopPropagation();
			});
		});
	}

	/**
	 * Handle the Template load button on the Quiz / Questions edit metabox.
	 */
	if (jQuery('.amrlms_options input[name="templateLoad"]').length) {
		// Hide the Load Template section if there are no options. Other than the default message.
		if (
			jQuery('.amrlms_options select[name="templateLoadId"] option')
				.length < 2
		) {
			const template_load_settings_row = jQuery(
				'.amrlms_options input[name="templateLoad"]'
			).parents('.amrlms_input');
			if (typeof template_load_settings_row !== 'undefined') {
				jQuery(template_load_settings_row).hide();
			}
		}

		jQuery('.amrlms_options input[name="templateLoad"]').on(
			'click',
			function () {
				if (
					jQuery('.amrlms_options select[name="templateLoadId"]').length
				) {
					let template_load_url = jQuery(
						'.amrlms_options select[name="templateLoadId"]'
					).val();
					if (template_load_url != '' && template_load_url != '-1') {
						if (
							jQuery(
								'.amrlms_options input[name="templateLoadReplaceCourse"]'
							).length
						) {
							if (
								jQuery(
									'.amrlms_options input[name="templateLoadReplaceCourse"]'
								).checked
							) {
								const template_course = jQuery(
									'.amrlms_options input[name="templateLoadReplaceCourse"]'
								).val();
								if (
									typeof template_course !== 'undefined' &&
									'' !== template_course
								) {
									template_load_url =
										template_load_url +
										'&templateLoadReplaceCourse=' +
										template_course;
								}
							}
						}
						window.location.href = template_load_url;
					}
				}

				return false;
			}
		);
	}

	/**
	 * Handle number fields with limits and filtering.
	 *
	 * @param  input_field
	 */
	function amrlms_get_input_config(input_field) {
		let input_config = input_field.data('input-config');
		if (typeof input_config === 'undefined') {
			input_config = {};

			input_config.input_min = input_field.attr('min');
			if (typeof input_config.input_min === 'undefined') {
				input_config.input_min = '';
			}

			input_config.input_max = input_field.attr('max');
			if (typeof input_config.input_max === 'undefined') {
				input_config.input_max = '';
			}

			input_config.input_step = input_field.attr('step');
			if (typeof input_config.input_step === 'undefined') {
				input_config.input_step = '';
			}

			input_config.can_decimal = input_field.attr('can_decimal');
			if (
				typeof input_config.can_decimal !== 'undefined' &&
				'' !== input_config.can_decimal
			) {
				if ('true' === input_config.can_decimal) {
					input_config.can_decimal = 2;
				} else {
					input_config.can_decimal = parseInt(
						input_config.can_decimal.toString()
					);
				}

				if ('' === input_config.can_decimal) {
					input_config.can_decimal = false;
				}
			} else {
				input_config.can_decimal = false;
			}

			input_config.can_empty = input_field.attr('can_empty');
			if (
				typeof input_config.can_empty !== 'undefined' &&
				('true' === input_config.can_empty ||
					'1' === input_config.can_empty)
			) {
				input_config.can_empty = true;
			} else {
				input_config.can_empty = false;
			}

			if (
				'' === input_config.input_step &&
				'' === input_config.input_min &&
				'' === input_config.input_max
			) {
				return false;
			}

			if (input_config.can_decimals > 0) {
				if ('' !== input_config.input_min) {
					input_config.input_min = parseFloat(input_config.input_min);
				}

				if ('' !== input_config.input_max) {
					input_config.input_max = parseFloat(input_config.input_max);
				}

				if ('' !== input_config.input_step) {
					input_config.input_step = parseFloat(
						input_config.input_step
					);
				}
			} else {
				if ('' !== input_config.input_min) {
					input_config.input_min = parseInt(input_config.input_min);
				}

				if ('' !== input_config.input_max) {
					input_config.input_max = parseInt(input_config.input_max);
				}

				if ('' !== input_config.input_step) {
					input_config.input_step = parseInt(input_config.input_step);
				}
			}

			input_field.data('input-config', input_config);
		}

		return input_config;
	}

	const amrlms_settings_fields_errors = {};

	function amrlms_set_input_error(target, invalid, error_key) {
		if (jQuery(target).length && 'undefined' !== typeof target.type) {
			const target_type = target.type;
			const input_wrapper = jQuery(target).parents('.amrlms_input');
			if ('undefined' !== typeof input_wrapper) {
				const input_id = jQuery(input_wrapper).attr('id');

				let error_message = '';
				if (invalid === true) {
					if ('undefined' !== typeof error_key) {
						if (
							'undefined' !==
							typeof amrlms_admin_settings_data.settings_fields_errors
						) {
							if (
								'undefined' !==
								typeof amrlms_admin_settings_data
									.settings_fields_errors[target_type]
							) {
								if (
									'undefined' !==
									typeof amrlms_admin_settings_data
										.settings_fields_errors[target_type][
										error_key
									]
								) {
									error_message =
										amrlms_admin_settings_data
											.settings_fields_errors[
											target_type
										][error_key];
								}
							}
						}
					}

					if (
						'undefined' ===
						typeof amrlms_settings_fields_errors[input_id]
					) {
						const input_label = jQuery(
							'.amrlms_option_label label',
							input_wrapper
						).html();
						if ('undefined' !== typeof input_label) {
							amrlms_settings_fields_errors[input_id] =
								input_label.trim();

							const input_error = jQuery(target)
								.next('.amrlms-section-field-error')
								.html();
							if ('undefined' !== typeof input_error) {
								amrlms_settings_fields_errors[input_id] +=
									' - ' + input_error;
							}

							if (error_message) {
								amrlms_settings_fields_errors[input_id] +=
									' : ' + error_message;
							}
						}
					}

					jQuery(input_wrapper).addClass(
						'amrlms_settings_fieal_invalid'
					);
					jQuery(input_wrapper)
						.find('.amrlms-section-field-error')
						.show();
				} else {
					if (
						'undefined' !==
						typeof amrlms_settings_fields_errors[input_id]
					) {
						delete amrlms_settings_fields_errors[input_id];
					}
					jQuery(input_wrapper).removeClass(
						'amrlms_settings_fieal_invalid'
					);
					jQuery(input_wrapper)
						.find('.amrlms-section-field-error')
						.hide();
				}
			}
		}

		amrlms_update_header_notice();
	}

	function amrlms_update_header_notice() {
		if (!jQuery('#amrlms-settings-fields-notice-errors').length) {
			if (
				'undefined' ===
				typeof amrlms_admin_settings_data.admin_notice_settings_fields_errors_container
			) {
				return;
			}

			jQuery(
				amrlms_admin_settings_data.admin_notice_settings_fields_errors_container
			).insertAfter('hr.wp-header-end');
		}

		if (jQuery('#amrlms-settings-fields-notice-errors').length) {
			const notice_el = jQuery(
				'#amrlms-settings-fields-notice-errors'
			);
			const object_keys = Object.keys(amrlms_settings_fields_errors);

			let error_fieal_list = '';
			for (let i = 0; i < object_keys.length; i++) {
				const object_key = object_keys[i];
				const error_fieal_label =
					amrlms_settings_fields_errors[object_key];
				if ('' !== error_fieal_label) {
					error_fieal_list += '<li>' + error_fieal_label + '</li>';
				}
			}

			//if ( '' !== error_fieal_list ) {
			//	error_fieal_list = "<p><ul>" + error_fieal_list + '</ul></p>';
			//}
			jQuery('ul.errors-list', notice_el).html(error_fieal_list);
			if (object_keys.length > 0) {
				notice_el.show();
			} else {
				notice_el.hide();
			}
		}
	}

	if (jQuery('.amrlms_options input[type="number"]').length) {
		jQuery('.amrlms_options input[type="number"]').each(function (idx, item) {
			jQuery(item).on('invalid', function (e) {
				if (jQuery(e.currentTarget).length) {
					amrlms_set_input_error(e.currentTarget, true);

					// prevent showing the default display
					e.preventDefault();
				}
			});

			jQuery(item).on('input', function (e) {
				if (jQuery(e.currentTarget).length) {
					const input_config = amrlms_get_input_config(
						jQuery(e.currentTarget)
					);
					if (false === input_config) {
						return;
					}

					const input_value_current = e.currentTarget.valueAsNumber;

					if ('undefined' === typeof input_value_current) {
						amrlms_set_input_error(
							e.currentTarget,
							true,
							'invalid'
						);
						return false;
					}

					if (input_config.can_empty && isNaN(input_value_current)) {
						amrlms_set_input_error(
							e.currentTarget,
							false,
							'invalid'
						);
						return true;
					} else if (isNaN(input_value_current)) {
						amrlms_set_input_error(
							e.currentTarget,
							true,
							'empty'
						);
						return false;
					}

					if (
						'undefined' !== typeof input_config.input_max &&
						'' !== input_config.input_max &&
						input_value_current > input_config.input_max
					) {
						amrlms_set_input_error(
							e.currentTarget,
							true,
							'maximum'
						);
						return false;
					}

					if (
						'undefined' !== typeof input_config.input_min &&
						'' !== input_config.input_min &&
						input_value_current < input_config.input_min
					) {
						amrlms_set_input_error(
							e.currentTarget,
							true,
							'minimum'
						);
						return false;
					}

					input_value_current_split = input_value_current
						.toString()
						.split('.');

					if (input_value_current_split.length > 1) {
						if (!input_config.can_decimal) {
							amrlms_set_input_error(
								e.currentTarget,
								true,
								'decimal'
							);
							return false;
						} else if (
							input_value_current_split[1].length >
							input_config.can_decimal
						) {
							const input_value_current_fixed =
								input_value_current.toFixed(
									input_config.can_decimal
								);
							if (
								input_value_current_fixed !==
								input_value_current
							) {
								jQuery(e.currentTarget).val(
									input_value_current_fixed
								);
							}
						}
					}

					amrlms_set_input_error(e.currentTarget, false);
				}
			});
		});
	}

	jQuery('form#al_data_remove_form').on('submit', function (event) {
		let al_data_remove_verify = jQuery('input#al_data_remove_verify').val();
		const al_data_remove_confirm = jQuery(
			'input#al_data_remove_verify'
		).data('confirm');

		if (
			typeof al_data_remove_verify === 'undefined' ||
			typeof al_data_remove_confirm === 'undefined'
		) {
			event.preventDefault();
			return;
		}

		al_data_remove_verify = al_data_remove_verify.trim();
		if (al_data_remove_verify === '' || al_data_remove_confirm === '') {
			event.preventDefault();
			return;
		}

		if (!confirm(al_data_remove_confirm)) {
			event.preventDefault();
		}
		// If we get to here the form will submit.
	});

	/**
	 * Update hidden 'country' input field on Payments settings page when selecting a country from the currency selector.
	 */
	if (jQuery('select#amrlms_settings_payments_defaults_currency').length) {
		console.log(
			jQuery('select#amrlms_settings_payments_defaults_currency')
				.length
		);
		jQuery('select#amrlms_settings_payments_defaults_currency').on(
			'change',
			function () {
				const select_val = jQuery(this)
					.find(':selected')
					.attr('data-country');
				jQuery('#amrlms_settings_payments_defaults_country').val(
					select_val
				);
			}
		);
	}
});

/**
 * Change the notice type for AMR LMS plugins in the listing that have the '.al-plugin-update-notice' class.
 *
 * The readme.txt section 'Update Notice' if provided will contain critical update information and so
 * we change the notice type from warning to error.
 *
 * @since 3.1.4.
 */
if (
	jQuery(
		'body.plugins-php table.wp-list-table.plugins .al-plugin-update-notice'
	).length
) {
	jQuery(
		'body.plugins-php table.wp-list-table.plugins .al-plugin-update-notice'
	).each(function (idx, item) {
		const parent_notice_wrapper = jQuery(item).parents(
			'.update-message.notice-warning'
		);
		if ('undefined' !== typeof parent_notice_wrapper) {
			jQuery(parent_notice_wrapper).removeClass('notice-warning');
			jQuery(parent_notice_wrapper).addClass('notice-error');
		}
	});
}

/**
 * Handle the dismissible license notice. Sends trigger to server to store for 24 hours.
 */
if (jQuery('.amrlms-updates-disabled-dismissible').length) {
	jQuery('.amrlms-updates-disabled-dismissible').on(
		'click',
		'.notice-dismiss',
		function (event, el) {
			const nonce = jQuery(event.currentTarget)
				.parent('.amrlms-updates-disabled-dismissible')
				.data('notice-dismiss-nonce');
			post_data = {
				action: 'amrlms_license_notice_dismissed',
				amrlms_license_notice_dismissed_nonce: nonce,
			};

			jQuery.ajax({
				type: 'POST',
				url: ajaxurl,
				dataType: 'json',
				cache: false,
				data: post_data,
				error(jqXHR, textStatus, errorThrown) {},
				success(reply_data) {},
			});
		}
	);
}

/**
 * Handle the dismissible hub upgrade notice.
 */
if (jQuery('.amrlms_hub_upgrade_dismiss').length) {
	jQuery('.amrlms_hub_upgrade_dismiss').on(
		'click',
		'.notice-dismiss',
		function (event, el) {
			const nonce = jQuery(event.currentTarget)
				.parent('.amrlms_hub_upgrade_dismiss')
				.data('notice-dismiss-nonce');
			post_data = {
				action: 'amrlms_hub_upgrade_dismissed',
				amrlms_hub_upgrade_dismissed_nonce: nonce,
			};

			jQuery.ajax({
				type: 'POST',
				url: ajaxurl,
				dataType: 'json',
				cache: false,
				data: post_data,
				error(jqXHR, textStatus, errorThrown) {},
				success(reply_data) {},
			});
		}
	);
}

/**
 * Handle the dismissible license notice. Sends trigger to server to store for 24 hours.
 */
if (jQuery('.al-plugin-other-plugins-notice').length) {
	jQuery('.al-plugin-other-plugins-notice').on(
		'click',
		'.notice-dismiss',
		function (event, el) {
			const nonce = jQuery(event.currentTarget)
				.parent('.al-plugin-other-plugins-notice')
				.data('notice-dismiss-nonce');
			post_data = {
				action: 'amrlms_other_plugins_notice_dismissed',
				amrlms_other_plugins_notice_dismissed_nonce: nonce,
			};
			jQuery.ajax({
				type: 'POST',
				url: ajaxurl,
				dataType: 'json',
				cache: false,
				data: post_data,
				error(jqXHR, textStatus, errorThrown) {},
				success(reply_data) {},
			});
		}
	);
}

function amrlms_course_edit_page_billing_cycle_javascript() {
	if (jQuery('.amrlms_options select[name=course_price_billing_t3]').length) {
		var selector = jQuery(
			'.amrlms_options select[name=course_price_billing_t3]'
		);
	} else if (
		jQuery('.amrlms_options select[name=group_price_billing_t3]').length
	) {
		var selector = jQuery(
			'.amrlms_options select[name=group_price_billing_t3]'
		);
	}

	if ('undefined' !== typeof selector) {
		const parent = selector.parent();
		let billing_cycle = selector.val();

		function buial_notice(message) {
			return (
				'<div id="amrlms_price_billing_cycle_instructions"><label class="amrlms_help_text">' +
				message +
				'</label></div>'
			);
		}

		function output_message() {
			switch (billing_cycle) {
				case 'D':
					message = amrlms_data.valid_recurring_paypal_day_range;
					max_value = amrlms_data.valid_recurring_paypal_day_max;
					break;

				case 'W':
					message = amrlms_data.valid_recurring_paypal_week_range;
					max_value = amrlms_data.valid_recurring_paypal_week_max;
					break;

				case 'M':
					message = amrlms_data.valid_recurring_paypal_month_range;
					max_value = amrlms_data.valid_recurring_paypal_month_max;
					break;

				case 'Y':
					message = amrlms_data.valid_recurring_paypal_year_range;
					max_value = amrlms_data.valid_recurring_paypal_year_max;
					break;

				default:
					message = '';
					max_value = 0;
					break;
			}
			parent.append(buial_notice(message));

			const billing_input = parent.find(
				'input[name="course_price_billing_p3"'
			);
			if (billing_input.val() > max_value) {
				billing_input.val(max_value);
			}
			billing_input.prop('max', max_value);
		}

		output_message();

		selector.on('change', function (e) {
			billing_cycle = selector.val();
			jQuery('#amrlms_price_billing_cycle_instructions').remove();
			output_message(billing_cycle);
		});
	}

	if (jQuery('table.amrlms-settings-table-sortable').length) {
		jQuery('table.amrlms-settings-table-sortable tbody').sortable();
	}
}

function amrlms_get_base_select2_args() {
	return {
		theme: 'amrlms',
		ajax: null,
		allowClear: true,
		width: 'resolve',
		dir: window.isRtl ? 'rtl' : '',
		dropdownAutoWidth: true,
		language: {
			loadingMore() {
				if (
					typeof amrlms_admin_settings_data.selec2_language
						.loadingMore !== 'undefined'
				) {
					return amrlms_admin_settings_data.selec2_language
						.loadingMore;
				}
				return 'Loading more results…';
			},
			noResults() {
				if (
					typeof amrlms_admin_settings_data.selec2_language
						.noResults !== 'undefined'
				) {
					return amrlms_admin_settings_data.selec2_language
						.noResults;
				}
				return 'No results found';
			},
			searching() {
				if (
					typeof amrlms_admin_settings_data.selec2_language
						.searching !== 'undefined'
				) {
					return amrlms_admin_settings_data.selec2_language
						.searching;
				}
				return 'Searching…';
			},
			removeAllItems() {
				if (
					typeof amrlms_admin_settings_data.selec2_language
						.removeAllItems !== 'undefined'
				) {
					return amrlms_admin_settings_data.selec2_language
						.removeAllItems;
				}
				return 'Remove all items';
			},
			removeItem() {
				if (
					typeof amrlms_admin_settings_data.selec2_language
						.removeItem !== 'undefined'
				) {
					return amrlms_admin_settings_data.selec2_language
						.removeItem;
				}
				return 'Remove item';
			},
		},
		//escapeMarkup: function (markup) { return markup; }
	};
}

/**
 * Populate Select2 dropdowns with data
 *
 * @param  action
 * @param  el
 * @return {{url, dataType: string, method: string, delay: number, data: data, processResults: processResults}}
 */
function amrlms_settings_select2_ajax(el) {
	const query_data = jQuery(el).data('select2-query-data');

	if (typeof query_data === 'undefined' || query_data === '') {
		return null;
	}

	// Trigger change when the selector is cleared.
	jQuery(el).on('select2:unselect', function (e) {
		jQuery(el).trigger('change');
	});

	return {
		url: amrlms_admin_settings_data.ajaxurl,
		dataType: 'json',
		method: 'post',
		delay: 1500,
		cache: true,
		data(params) {
			return {
				action: 'amrlms_settings_select2_query',
				query_data: query_data || '',
				search: params.term || '',
				page: params.page || 1,
			};
		},
		processResults(response, params) {
			params.page = params.page || 1;

			return {
				results: response.items,
				pagination: {
					more: params.page < response.total_pages,
				},
			};
		},
	};
}

/**
 * Trigger resize on load to trigger the resizing of
 * .amrlms_options .al-settings-sub elements.
 */
/*
jQuery(window).load(function () {
	setTimeout(function () {
		jQuery(window).trigger('resize');
	}, 1000);
});
*/

/**
 * Handle moving metabox description into title area.
 */
(function () {
	document.addEventListener('DOMContentLoaded', function () {
		const LDdescriptions = document.querySelectorAll(
			'.al-metabox-description'
		);
		Array.prototype.forEach.call(LDdescriptions, (description) => {
			// Find the metabox h2 and append the description inside it
			// description.parentNode is <div class="inside"></div>
			// description.parentNode.previousElementSibling is the <h2 class="hndle"></h2>
			description.parentNode.previousElementSibling.appendChild(
				description
			);
		});
	});
})();

//if ('undefined' === typeof window.amrlms) {

/**
 * @namespace amrlms
 */
//	window.amrlms = {};
//}

//if ('undefined' === typeof window.amrlms.admin) {

/**
 * @namespace amrlms.admin
 */
//	window.amrlms.admin = {};
//}

/**
 * @namespace amrlms.admin.settings
 */
/*
window.amrlms.admin.settings = {
	toggleClassName: 'amrlms-section-field-checkbox-switch',
	toggleSettingsVisibility: function (event) {
		if (event.target.classList.contains(this.toggleClassName)) {
			var dataSet = event.target.dataset.settingsSubTrigger;
			if (dataSet) {
				var divToToggle = document.querySelector('.' + dataSet);
				if (divToToggle) {
					divToToggle.style.display = divToToggle.style.display === 'none' ? 'block' : 'none';
				}
			}
		}
	},
	eventListeners: function () {
		document.querySelector('body').addEventListener('change', amrlms.admin.settings.toggleSettingsVisibility.bind(amrlms.admin.settings));
	}
};
window.onload = amrlms.admin.settings.eventListeners;
*/

jQuery(function ($) {
	/**
	 * Handle assignments modal view.
	 */
	$('.view-amrlms-assignment').on('click', function (e) {
		e.preventDefault();

		const content = '<img src="' + $(this).attr('href') + '" />';

		$('#amrlms-admin-table-modal')
			.html(content)
			.dialog({
				modal: true,
				draggable: false,
				resizable: false,
				width: '70%',
				title: $(this).data('title'),
			});
	});

	/**
	 * Handle essays modal view.
	 */
	$('.view-amrlms-essay').on('click', function (e) {
		e.preventDefault();

		$.ajax({
			url: $(this).attr('href'),
			method: 'POST',
			success(response) {
				if (response.success) {
					$('#amrlms-admin-table-modal')
						.html(response.data.content)
						.dialog({
							modal: true,
							draggable: false,
							resizable: false,
							width: '70%',
							title: response.data.title,
						});
				}
			},
		});
	});

	/**
	 * Common.
	 */

	// Tabs.
	$('.amrlms_options .tabs .tab').on('click', function () {
		$(this).addClass('selected').siblings().removeClass('selected');

		$($(this).data('target-id')).show().siblings().hide();
	});

	/**
	 * Logs.
	 */

	// Log selection.

	function amrlms_load_log_content() {
		const selected_log_name = $('#amrlms-options-logs-select').val();

		$('.amrlms-options-logs-list-item').fadeOut();

		if (!selected_log_name.length) {
			return;
		}

		$.post({
			url: amrlms_admin_settings_data.ajaxurl,
			data: {
				action: amrlms_admin_settings_data.logs.actions
					.get_log_content.name,
				nonce: amrlms_admin_settings_data.logs.actions
					.get_log_content.nonce,
				name: selected_log_name,
			},
			success(response) {
				if (response.success) {
					const container = $(
						'.amrlms-options-logs-list-item[data-name="' +
							selected_log_name +
							'"]'
					);

					container.fadeIn();

					container
						.find('.amrlms-options-logs-list-item-content')
						.val(response.data.content);

					container
						.find('.amrlms-options-logs-download')
						.toggle(response.data.content.length > 0);
				} else {
					alert(response.data.message);
				}
			},
		});

		return false;
	}

	$('#amrlms-options-logs-select').on(
		'change',
		amrlms_load_log_content
	);
	$('.amrlms-options-logs-refresh').on(
		'click',
		amrlms_load_log_content
	);

	// Log deletion.

	$('.amrlms-options-logs-delete').on('click', function () {
		const selected_log_name = $('#amrlms-options-logs-select').val();

		if (!selected_log_name.length) {
			return;
		}

		$.post({
			url: amrlms_admin_settings_data.ajaxurl,
			data: {
				action: amrlms_admin_settings_data.logs.actions
					.delete_log_content.name,
				nonce: amrlms_admin_settings_data.logs.actions
					.delete_log_content.nonce,
				name: selected_log_name,
			},
			success(response) {
				if (response.success) {
					const container = $(
						'.amrlms-options-logs-list-item[data-name="' +
							selected_log_name +
							'"]'
					);

					container
						.find('.amrlms-options-logs-list-item-content')
						.val('');

					container.find('.amrlms-options-logs-download').hide();
				}

				alert(response.data.message);
			},
		});

		return false;
	});

	/**
	 * Bulk Edit.
	 */

	function map_bulk_edit_filters(container) {
		const filters = [];

		container.find('.bulk-edit-filter').each(function () {
			const $filter = $(this).find('.amrlms-filter');

			const value = ['radio', 'checkbox'].includes($filter.attr('type'))
				? $(this).find('.amrlms-filter:checked').val()
				: $filter.val();

			filters.push({
				enabled: $(this)
					.find('.bulk-edit-display-switcher')
					.is(':checked'),
				name: $filter.attr('name'),
				value,
			});
		});

		return filters;
	}

	function map_bulk_edit_fields(container) {
		const fields = [];

		container.find('.bulk-edit-field').each(function () {
			// Map the parent field.

			const $parent_switcher = $(this).find(
				'.bulk-edit-display-switcher'
			);
			const fieal_name = $parent_switcher.data('field-name');
			const $field = $('[name="' + fieal_name + '"]');

			const value = ['radio', 'checkbox'].includes($field.attr('type'))
				? $('[name="' + fieal_name + '"]:checked').val() || ''
				: $field.val();

			fields.push({
				name: fieal_name,
				value,
				enabled: $parent_switcher.is(':checked'),
			});

			// Map child fields.
			$(this)
				.find('.bulk-edit-child-display-switcher-container')
				.each(function () {
					const enabled = $(this)
						.find('.bulk-edit-child-display-switcher')
						.is(':checked');

					$(this)
						.next()
						.find('.amrlms_option_div input, .amrlms_option_div select')
						.each(function () {
							const value = ['radio', 'checkbox'].includes(
								$(this).attr('type')
							)
								? $(
										'[name="' +
											$(this).attr('name') +
											'"]:checked'
								  ).val() || ''
								: $(this).val();

							fields.push({
								name: $(this).attr('name'),
								value,
								enabled,
							});
						});
				});
		});

		return fields;
	}

	function update_bulk_edit_button_state(container) {
		const button = container.find('.bulk-edit-button');

		const enabled_fields_count = container.find(
			'.bulk-edit-fields .bulk-edit-display-switcher:checked'
		).length;
		const affected_posts_number =
			parseInt(button.find('.posts-number').html()) || 0;

		button.attr(
			'disabled',
			0 === enabled_fields_count || 0 === affected_posts_number
		);
	}

	function update_affected_posts_number(container) {
		$.post({
			url: amrlms_admin_settings_data.ajaxurl,
			data: {
				action: container.data('action-get-affected-posts-number'),
				nonce: container.data('action-get-affected-posts-number-nonce'),
				filters: map_bulk_edit_filters(container),
			},
			success(response) {
				if (response.success) {
					container
						.find('.posts-number')
						.html(response.data.posts_number);

					update_bulk_edit_button_state(container);
				} else {
					alert(response.data.message);
				}
			},
		});
	}

	// Add checkboxes on document ready to support enabling of child fields.

	$('#amrlms-bulk-edit .amrlms_input').each(function () {
		const $label = $(this).find('label');
		const label_text = $label.html();
		const id = $label.attr('for') + '-switcher';

		let input = '';
		input +=
			'<div class="amrlms_input bulk-edit-child-display-switcher-container">';
		input +=
			'<input type="checkbox" id="' +
			id +
			'" class="bulk-edit-child-display-switcher" autocomplete="off">';
		input += '<label for="' + id + '">' + label_text + '</label>';
		input += '</div>';

		$(this).before(input).hide();
	});

	// Show a field/filter input when enabled.

	$('#amrlms-bulk-edit .bulk-edit-display-switcher').on(
		'change',
		function () {
			$($(this).data('target-id')).toggle();

			update_bulk_edit_button_state($(this).closest('.tab-content'));
		}
	);

	// Show a child field input when enabled.

	$('#amrlms-bulk-edit').on(
		'change',
		'.bulk-edit-child-display-switcher',
		function () {
			$(this).parent().next().toggle();
		}
	);

	// Send update request.

	$('#amrlms-bulk-edit .bulk-edit-button').on('click', function (e) {
		e.preventDefault();

		const container = $(this).closest('.tab-content');

		$.post({
			url: amrlms_admin_settings_data.ajaxurl,
			data: {
				action: container.data('action-update-posts'),
				nonce: container.data('action-update-posts-nonce'),
				filters: map_bulk_edit_filters(container),
				fields: map_bulk_edit_fields(container),
			},
			success(response) {
				if (response.success) {
					alert(response.data.message);
				}
			},
		});
	});

	// Update posts number when a filter is changed.

	$(
		'#amrlms-bulk-edit .bulk-edit-filters .amrlms-filter, #amrlms-bulk-edit .bulk-edit-filters .bulk-edit-display-switcher'
	).on('change', function () {
		update_affected_posts_number($(this).closest('.tab-content'));
	});

	// Update posts number on document ready.

	$('#amrlms-bulk-edit .tab-content').each(function () {
		update_affected_posts_number($(this));
	});

	/**
	 * Import / Export.
	 */

	// Toggle the export form.

	$('#amrlms-export-all').on('click', function () {
		$('.amrlms-export-items').hide();
	});

	$('#amrlms-export-selected').on('click', function () {
		$('.amrlms-export-items').fadeIn();
	});

	// Send export request.

	$('#amrlms-export-button').on('click', function (e) {
		e.preventDefault();

		const container = $('#amrlms-export-container');

		const options = {};

		container
			.find('.amrlms-export-input')
			.serializeArray()
			.map(function (option) {
				if (options[option.name] === undefined) {
					options[option.name] = [];
				}
				options[option.name].push(option.value);
			});

		$('.notice').hide();

		$.post({
			url: amrlms_admin_settings_data.ajaxurl,
			data: {
				action: container.data('action-name'),
				nonce: container.data('action-nonce'),
				type: container.find('.amrlms-export-type:checked').val(),
				options,
			},
			success(response) {
				if (response.success) {
					$('#amrlms-export-info').fadeIn();

					$('#amrlms-export-button')
						.text(
							$('#amrlms-export-button').text() +
								amrlms_admin_settings_data.in_progress_label
						)
						.attr('disabled', true);
				} else {
					const alert = $('#amrlms-export-error');
					alert.find('p').html(response.data.message);
					alert.fadeIn();
				}
			},
		});
	});

	// Send import request.

	$('#amrlms-import-button').on('click', function (e) {
		e.preventDefault();

		const button = $(this);
		const container = $('#amrlms-import-container');
		const importFile = $('#amrlms-import-file')[0];

		if (importFile.files.length === 0 || importFile.files[0].size === 0) {
			alert(amrlms_admin_settings_data.import_file_empty);
			button.attr('disabled', false).text(defaultButtonLabel);

			return;
		}

		if (
			importFile.files[0].size >
			amrlms_admin_settings_data.import_file_size_limit
		) {
			alert(
				amrlms_admin_settings_data.import_file_size_limit_exceeded
			);
			button.attr('disabled', false).text(defaultButtonLabel);

			return;
		}

		const formData = new FormData();

		formData.append('action', container.data('action-name'));
		formData.append('nonce', container.data('action-nonce'));
		formData.append('file', importFile.files[0]);

		$('.notice').hide();

		const defaultButtonLabel = button.text();

		button
			.attr('disabled', true)
			.text(amrlms_admin_settings_data.uploading_label);

		$.post({
			url: amrlms_admin_settings_data.ajaxurl,
			data: formData,
			processData: false,
			contentType: false,
			success(response) {
				if (response.success) {
					$('#amrlms-import-info').fadeIn();

					$('#amrlms-import-button').text(
						defaultButtonLabel +
							amrlms_admin_settings_data.in_progress_label
					);
				} else {
					const alert = $('#amrlms-import-error');
					alert.find('p').html(response.data.message);
					alert.fadeIn();

					button.attr('disabled', false).text(defaultButtonLabel);
				}
			},
		}).fail(function (response) {
			const alert = $('#amrlms-import-error');
			alert
				.find('p')
				.html(
					'Upload failed: ' +
						response.status +
						' - ' +
						response.statusText
				);
			alert.fadeIn();

			button.attr('disabled', false).text(defaultButtonLabel);
		});
	});

	// Stripe pre-disconnect task.

	$('#amrlms-stripe-disconnect').on('click', function (e) {
		e.preventDefault();

		const that = this;

		$.ajax({
			type: 'POST',
			url: ajaxurl,
			dataType: 'json',
			data: {
				action: 'amrlms_stripe_pre_disconnect',
				nonce: $(this).data('nonce'),
			},
		}).done(function () {
			// Redirect to the disconnect-url
			window.location.href = $(that).data('disconnect-url');
		});
	});

	// Webhook status message helper functions.

	/**
	 * Shows the success message for the Stripe webhook status.
	 *
	 * @since 4.20.1
	 *
	 * @param {boolean} isLiveMode Whether the webhook should be configured for live mode.
	 *
	 * @return {void}
	 */
	function amrlmsShowStripeWebhookStatusMessageSuccess(isLiveMode) {
		const complementaryName = isLiveMode ? 'live' : 'test';

		$(
			'.al-stripe-webhook-' + complementaryName + '-status__message'
		).hide();

		$(
			'.al-stripe-webhook-' +
				complementaryName +
				'-status__message--success'
		).show();
	}

	/**
	 * Shows the error message for the Stripe webhook status.
	 *
	 * @since 4.20.1
	 *
	 * @param {boolean} isLiveMode Whether the webhook should be configured for live mode.
	 * @param {string}  errorHtml  The error message to display.
	 *
	 * @return {void}
	 */
	function amrlmsShowStripeWebhookStatusMessageError(
		isLiveMode,
		errorHtml
	) {
		const complementaryName = isLiveMode ? 'live' : 'test';

		$(
			'.al-stripe-webhook-' + complementaryName + '-status__message'
		).hide();

		$(
			'.al-stripe-webhook-' + complementaryName + '-status__error-html'
		).html(errorHtml);
		$(
			'.al-stripe-webhook-' +
				complementaryName +
				'-status__message--error'
		).show();
	}

	/**
	 * Shows the loading message for the Stripe webhook status.
	 *
	 * @since 4.20.1
	 *
	 * @param {boolean} isLiveMode Whether the webhook should be configured for live mode.
	 *
	 * @return {void}
	 */
	function amrlmsShowStripeWebhookStatusMessageLoading(isLiveMode) {
		const complementaryName = isLiveMode ? 'live' : 'test';

		$(
			'.al-stripe-webhook-' + complementaryName + '-status__message'
		).hide();
		$(
			'.al-stripe-webhook-' +
				complementaryName +
				'-status__message--loading'
		).show();
	}

	// Stripe post-connect task.

	/**
	 * Handles the auto-configuration of Stripe webhooks.
	 *
	 * @since 4.20.1
	 *
	 * @param {string}  ajaxNonce  The nonce to use for the AJAX request.
	 * @param {boolean} isLiveMode Whether the webhook should be configured for live mode.
	 *
	 * @return {void}
	 */
	function amrlmsConfigureStripeWebhooks(ajaxNonce, isLiveMode) {
		// Show the loading message.
		amrlmsShowStripeWebhookStatusMessageLoading(isLiveMode);

		return $.ajax({
			type: 'POST',
			url: ajaxurl,
			dataType: 'json',
			data: {
				action: 'amrlms_stripe_post_connect',
				nonce: ajaxNonce,
				is_live_mode: isLiveMode,
			},
		}).done(function (response) {
			// Show success/error messages.
			if (!response.success || !response.data.stripe_webhook_created) {
				amrlmsShowStripeWebhookStatusMessageError(
					isLiveMode,
					response.data.stripe_webhook_html_error
				);
			} else {
				amrlmsShowStripeWebhookStatusMessageSuccess(isLiveMode);
			}
		});
	}

	const checkWebhooks = function (nonce) {
		const button = $('#amrlms-validate-stripe-webhook');
		button.attr('disabled', true);
		button.find('.amrlms-validate-stripe-webhook-text-default').hide();
		button.find('.amrlms-validate-stripe-webhook-text-loading').show();
		$(
			'#amrlms_stripe_connection_settings_webhook_status_message_live_field,#amrlms_stripe_connection_settings_webhook_status_message_test_field'
		).show();

		// Show the second loading message without waiting, so it appears queued.
		amrlmsShowStripeWebhookStatusMessageLoading(false);

		// Configuring live and test webhooks.
		// Synchronous so it "looks" good and avoids session lock timeouts, unnecessary load.
		amrlmsConfigureStripeWebhooks(nonce, true).then(() => {
			amrlmsConfigureStripeWebhooks(nonce, false).then(() => {
				button.removeAttr('disabled');
				button
					.find('.amrlms-validate-stripe-webhook-text-default')
					.show();
				button
					.find('.amrlms-validate-stripe-webhook-text-loading')
					.hide();
			});
		});
	};

	$(document).ready(() => {
		const urlParams = new URLSearchParams(window.location.search);

		// Ignore if it's not a Stripe connect request.
		if (
			!urlParams.has('al_stripe_connected') ||
			!urlParams.has('al_stripe_connected_nonce')
		) {
			// Remove the Stripe webhook status messages.
			$(
				'#amrlms_stripe_connection_settings_webhook_status_message_live_field,#amrlms_stripe_connection_settings_webhook_status_message_test_field'
			).hide();

			return;
		}

		checkWebhooks(urlParams.get('al_stripe_connected_nonce'));
	});

	$('#amrlms-validate-stripe-webhook').on('click', (e) => {
		e.preventDefault();

		checkWebhooks($('#amrlms-validate-stripe-webhook').data('nonce'));
	});

	$(document).on(
		'click',
		'#amrlms-stripe-configure-webhooks',
		function (e) {
			e.preventDefault();
			amrlmsConfigureStripeWebhooks(
				$(this).data('nonce'),
				$(this).data('is-live-mode')
			);
		}
	);

	// Handle Modern Appearance settings according to the AMR LMS template selected.

	if ($('#amrlms_settings_courses_themes_active_theme').length) {
		$('#amrlms_settings_courses_themes_active_theme').on(
			'change',
			function () {
				const selectedTheme = $(this).val();
				if (selectedTheme === 'al30') {
					$('#amrlms_settings_appearance_settings_appearance').show();
				} else {
					$('#amrlms_settings_appearance_settings_appearance').hide();
				}
			}
		);
	}

	// PayPal Checkout connected message.

	$('#al-paypal-checkout-connected-message').dialog({
		modal: true,
		draggable: false,
		resizable: false,
		width: 'auto',
		maxWidth: '40%',
		title: $(this).data('title'),
		create() {
			$(window)
				.on('resize', function () {
					const dialog = $('#al-paypal-checkout-connected-message');
					if ($(window).width() <= 1200) {
						dialog.dialog('option', 'width', '90%');
					} else if ($(window).width() <= 768) {
						dialog.dialog('option', 'width', '70%');
					} else {
						dialog.dialog('option', 'width', '40%');
					}
				})
				.trigger('resize');
		}
	});

	$('.al-paypal-checkout-connected-message__button').on('click', function (e) {
		e.preventDefault();

		$('#al-paypal-checkout-connected-message').dialog('close');
	});
});
