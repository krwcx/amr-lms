/** Amr LMS Lesson/Topic Video handler
 * Used when a Lesson or Topic contains an embed video ans allows
 */
if (typeof amrlms_video_data !== 'undefined') {
	if (typeof amrlms_video_data.video_debug === 'undefined') {
		amrlms_video_data.video_debug = '1';
	}

	if (amrlms_video_data.video_debug === '1') {
		console.log('DEBUG: amrlms_video_data[%o]', amrlms_video_data);
	}

	// Missing forEach on NodeList for IE11
	if (window.NodeList && !NodeList.prototype.forEach) {
		NodeList.prototype.forEach = Array.prototype.forEach;
	}

	var al_video_players = {};
	var al_video_state = false;
	var al_video_watch_interval = 2500;
	var al_watchPlayers_interval_id = false;

	if (amrlms_video_data.videos_found_provider == 'youtube') {
		function onYouTubeIframeAPIReady() {
			if (
				document.querySelectorAll(
					'.al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] iframe'
				).length
			) {
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'YOUTUBE: calling AmrLms_disable_assets(true)'
					);
				}
				AmrLms_disable_assets(true);
				AmrLms_watchPlayers();

				document
					.querySelectorAll(
						'.al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] video'
					)
					.forEach(function (element, index) {
						if (amrlms_video_data.video_debug === '1') {
							console.log(
								'YOUTUBE: index[%o] element[%o]',
								index,
								element
							);
						}

						var element_key = 'al-video-player-' + index;
						var element_id = element.getAttribute('id');
						if (
							typeof element_id === 'undefined' ||
							element_id == null ||
							element_id == ''
						) {
							element_id = element_key;
							element.setAttribute('id', element_id);
						}

						// We set our own attribute.
						element.setAttribute(
							'data-amrlms-video',
							element_key
						);

						al_video_players[element_key] = {};
						al_video_players[element_key].player_key = element_key;
						al_video_players[element_key].player_type =
							amrlms_video_data.videos_found_provider;
						al_video_players[element_key].player_id = element_id;
						al_video_players[element_key].player_wrapper =
							element.closest('.al-video');
						if (
							typeof al_video_players[element_key]
								.player_wrapper !== 'undefined'
						) {
							al_video_players[element_key].player_cookie_key =
								al_video_players[
									element_key
								].player_wrapper.getAttribute(
									'data-video-cookie-key'
								);
						} else {
							al_video_players[element_key].player_cookie_key =
								'';
						}
						al_video_players[element_key].player_cookie_values =
							AmrLms_Video_Progress_initSettings(
								al_video_players[element_key]
							);
						al_video_players[element_key].seek_guard =
							AmrLms_Video_Progress_createSeekGuard(
								al_video_players[element_key]
							);
						al_video_players[element_key].player = new YT.Player(
							element_id,
							{
								events: {
									onReady: AmrLms_YT_onPlayerReady,
									onStateChange:
										AmrLms_YT_onPlayerStateChange,
									onPlaybackRateChange:
										AmrLms_YT_onPlaybackRateChange,
								},
							}
						);
					});
			}
		}

		function AmrLms_YT_onPlayerReady(event) {
			if (amrlms_video_data.video_debug === '1') {
				console.log(
					'YOUTUBE: in AmrLms_YT_onPlayerReady: event.target[%o]',
					event.target
				);
			}
			var al_video_player = AmrLms_get_player_from_target(
				event.target
			);

			// YouTube has no seek event, so the position is checked several times a second.
			al_video_player.seek_guard_interval_id = setInterval(function () {
				var player_state = al_video_player.player.getPlayerState();

				/*
				 * Seeking a video that has not started makes YouTube try to play it, which the browser can block, and
				 * the player never settles. A position moved before playback is caught once the video plays.
				 */
				if (
					player_state == YT.PlayerState.UNSTARTED || // cspell:disable-line -- UNSTARTED is a valid state.
					player_state == YT.PlayerState.CUED
				) {
					return;
				}

				AmrLms_Video_Progress_guardPosition(
					al_video_player,
					al_video_player.player.getCurrentTime()
				);
			}, 250);

			if (amrlms_video_data.video_track_time === '1') {
				var user_video_time = AmrLms_Video_Progress_getSetting(
					al_video_player,
					'video_time'
				);
				if (typeof user_video_time === 'undefined') {
					user_video_time = 0;
				}

				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'YOUTUBE: in AmrLms_YT_onPlayerReady: start user_video_time: [%o]',
						user_video_time
					);
				}
				//event.target.seekTo( user_video_time );
			}

			if (amrlms_video_data.videos_auto_start == true) {
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'YOUTUBE: in AmrLms_YT_onPlayerReady: autostart enabled: calling playVideo()'
					);
				}
				event.target.mute();
				event.target.playVideo();
			} else {
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'YOUTUBE: in AmrLms_YT_onPlayerReady: calling pauseVideo()'
					);
				}
				var videoID =
					al_video_player.player.playerInfo.videoData.video_id;
				//event.target.pauseVideo();
				event.target.cueVideoById({
					videoId: videoID,
					startSeconds: user_video_time,
				});
			}
		}

		function AmrLms_YT_onPlayerStateChange(event) {
			var al_video_player = AmrLms_get_player_from_target(
				event.target
			);

			var player_state = event.target.getPlayerState();

			if (player_state == YT.PlayerState.PLAYING) {
				al_video_player.seek_guard.play(Date.now());
			} else if (player_state != YT.PlayerState.ENDED) {
				al_video_player.seek_guard.pause(Date.now());
			}

			if (player_state == YT.PlayerState.UNSTARTED) { // cspell:disable-line -- UNSTARTED is a valid state.
				//if (amrlms_video_data.video_debug === '1') {
				//	console.log('YOUTUBE: Video has not started[%o]', player_state);
				//}
			} else if (player_state == YT.PlayerState.ENDED) {
				if (amrlms_video_data.video_debug === '1') {
					console.log('YOUTUBE: Video has ended[%o]', player_state);
				}

				/*
				 * Checked before pausing the guard, so the time played since the last check still counts.
				 * getCurrentTime() returns the target of the last seekTo() call, so the end is reported as the duration.
				 */
				var reached_end = AmrLms_Video_Progress_guardPosition(
					al_video_player,
					event.target.getDuration()
				);

				al_video_player.seek_guard.pause(Date.now());

				if (!reached_end) {
					return;
				}

				clearInterval(al_video_player.seek_guard_interval_id);

				if (amrlms_video_data.video_debug === '1') {
					console.log("YOUTUBE: setting 'video_state' to 'complete'");
				}
				AmrLms_Video_Progress_setSetting(
					al_video_player,
					'video_state',
					'complete'
				);

				// When the video ends we re-enable the form button.
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'YOUTUBE: calling AmrLms_disable_assets(false)'
					);
				}
				AmrLms_disable_assets(false);

				// Stop watching players.
				AmrLms_watchPlayersEnd();
			} else if (player_state == YT.PlayerState.PLAYING) {
				if (amrlms_video_data.video_debug === '1') {
					console.log('YOUTUBE: Video is playing');
				}
				AmrLms_Video_Progress_setSetting(
					al_video_player,
					'video_state',
					'play'
				);
			} else if (player_state == YT.PlayerState.PAUSED) {
				if (amrlms_video_data.video_debug === '1') {
					console.log('YOUTUBE: Video is paused');
				}
				AmrLms_Video_Progress_setSetting(
					al_video_player,
					'video_state',
					'pause'
				);
			} else if (player_state == YT.PlayerState.BUFFERING) {
				//if (amrlms_video_data.video_debug === '1') {
				//	console.log('YOUTUBE: Video is buffering');
				//}
			} else if (player_state == YT.PlayerState.CUED) {
				//if (amrlms_video_data.video_debug === '1') {
				//	console.log('YOUTUBE: Video is queued');
				//}
			}
		}

		/**
		 * Passes a YouTube player's new playback rate to its seek guard.
		 *
		 * @since 5.3.2
		 *
		 * @param {Object} event The YouTube player event.
		 *
		 * @return {void}
		 */
		function AmrLms_YT_onPlaybackRateChange(event) {
			AmrLms_get_player_from_target(
				event.target
			).seek_guard.setRate(event.data, Date.now());
		}
	} else if (amrlms_video_data.videos_found_provider == 'vimeo') {
		jQuery(function () {
			if (amrlms_video_data.video_debug === '1') {
				console.log('VIMEO: init');
			}

			if (typeof Vimeo === 'undefined') {
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'VIMEO: Error: Vimeo element not found. This is need for the video API.'
					);
				}
			} else if (amrlms_video_data.video_debug === '1') {
				console.log('VIMEO: Vimeo element found');
			}

			if (
				document.querySelectorAll(
					'.al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] video'
				).length
			) {
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'VIMEO: calling AmrLms_disable_assets(true)'
					);
				}
				AmrLms_disable_assets(true);
				AmrLms_watchPlayers();

				document
					.querySelectorAll(
						'.al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] video'
					)
					.forEach(function (element, index) {
						var element_key = 'al-video-player-' + index;
						var element_id = element.getAttribute('id');
						if (
							typeof element_id === 'undefined' ||
							element_id == ''
						) {
							element_id = element_key;
							element.setAttribute('id', element_id);
						}

						// We set our own attribute.
						element.setAttribute(
							'data-amrlms-video',
							element_key
						);

						al_video_players[element_key] = {};
						al_video_players[element_key].player_key = element_key;
						al_video_players[element_key].player_type =
							amrlms_video_data.videos_found_provider;
						al_video_players[element_key].player_id = element_id;
						al_video_players[element_key].player_wrapper =
							element.closest('.al-video');
						if (
							typeof al_video_players[element_key]
								.player_wrapper !== 'undefined'
						) {
							al_video_players[element_key].player_cookie_key =
								al_video_players[
									element_key
								].player_wrapper.getAttribute(
									'data-video-cookie-key'
								);
						} else {
							al_video_players[element_key].player_cookie_key =
								'';
						}
						al_video_players[element_key].player_cookie_values =
							AmrLms_Video_Progress_initSettings(
								al_video_players[element_key]
							);
						al_video_players[element_key].player = new Vimeo.Player(
							element
						);
						al_video_players[element_key].seek_guard =
							AmrLms_Video_Progress_createSeekGuard(
								al_video_players[element_key]
							);
						al_video_players[element_key].video_paused = true;
						al_video_players[element_key].video_buffering = false;

						if (
							typeof al_video_players[element_key] !== 'undefined'
						) {
							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'VIMEO: player[%o]',
									al_video_players[element_key]
								);
							}

							al_video_players[element_key].player
								.ready()
								.then(function () {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log('VIMEO: ready video!');
										console.log(
											'VIMEO: element_key[%o] al_video_players[%o]',
											element_key,
											al_video_players
										);
									}

									if (
										amrlms_video_data.video_track_time ===
										'1'
									) {
										var user_minutes =
											AmrLms_Video_Progress_getSetting(
												al_video_players[element_key],
												'video_time'
											);
										if (
											typeof user_minutes === 'undefined'
										) {
											user_minutes = 0;
										}
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'VIMEO: start user_minutes: [%o]',
												user_minutes
											);
										}

										al_video_players[
											element_key
										].player.setCurrentTime(user_minutes);
									}

									if (
										amrlms_video_data.videos_auto_start ==
										true
									) {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'VIMEO: auto_start enabled.'
											);
											console.log(
												'VIMEO: calling video play()'
											);
										}
										//al_video_players[element_key]['player'].mute();
										al_video_players[
											element_key
										].player.play();
									}
								});

							al_video_players[element_key].player.on(
								'play',
								function (something) {
									al_video_players[element_key].video_paused = false;

									if (
										!al_video_players[element_key]
											.video_buffering
									) {
										al_video_players[
											element_key
										].seek_guard.play(Date.now());
									}

									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'VIMEO: playing the video.'
										);
									}
								}
							);

							al_video_players[element_key].player.on(
								'pause',
								function (something) {
									al_video_players[element_key].video_paused = true;
									al_video_players[
										element_key
									].seek_guard.pause(Date.now());

									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log('VIMEO: paused the video.');
									}
								}
							);

							// A stall sends no pause event, and the time it lasts must not count as playback.
							al_video_players[element_key].player.on(
								'bufferstart', // cspell:disable-line -- Vimeo event name.
								function () {
									al_video_players[element_key].video_buffering = true;
									al_video_players[
										element_key
									].seek_guard.pause(Date.now());
								}
							);

							al_video_players[element_key].player.on(
								'bufferend', // cspell:disable-line -- Vimeo event name.
								function () {
									al_video_players[element_key].video_buffering = false;

									if (
										!al_video_players[element_key].video_paused
									) {
										al_video_players[
											element_key
										].seek_guard.play(Date.now());
									}
								}
							);

							al_video_players[element_key].player.on(
								'timeupdate',
								function (data) {
									AmrLms_Video_Progress_guardPosition(
										al_video_players[element_key],
										data.seconds
									);
								}
							);

							al_video_players[element_key].player.on(
								'seeking',
								function (data) {
									AmrLms_Video_Progress_guardPosition(
										al_video_players[element_key],
										data.seconds
									);
								}
							);

							al_video_players[element_key].player.on(
								'playbackratechange', // cspell:disable-line -- Vimeo event name.
								function (data) {
									al_video_players[
										element_key
									].seek_guard.setRate(
										data.playbackRate,
										Date.now()
									);
								}
							);

							al_video_players[element_key].player.on(
								'ended',
								function (data) {
									if (
										!AmrLms_Video_Progress_guardPosition(
											al_video_players[element_key],
											data.duration
										)
									) {
										return;
									}

									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											"YOUTUBE: setting 'video_state' to 'complete'"
										);
									}
									AmrLms_Video_Progress_setSetting(
										al_video_players[element_key],
										'video_state',
										'complete'
									);

									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'VIMEO: calling AmrLms_disable_assets(false)'
										);
									}
									AmrLms_disable_assets(false);

									// Stop watching players.
									AmrLms_watchPlayersEnd();
								}
							);
						}
					});
			}
		});
	} else if (amrlms_video_data.videos_found_provider == 'wistia') {
		jQuery(function () {
			if (amrlms_video_data.video_debug === '1') {
				console.log('WISTIA: init');
			}

			if (
				document.querySelectorAll(
					'.al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] video'
				).length
			) {
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'WISTIA: calling AmrLms_disable_assets(true)'
					);
				}
				AmrLms_disable_assets(true);
				AmrLms_watchPlayers();

				window._wq = window._wq || [];

				document
					.querySelectorAll(
						'.al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] video'
					)
					.forEach(function (element, index) {
						var element_key = 'al-video-player-' + index;
						var element_id = element.getAttribute(
							'data-amrlms-video-wistia-id'
						);
						if (
							typeof element_id === 'undefined' ||
							element_id == ''
						) {
							element_id = element_key;
							element.setAttribute('id', element_id);
						}
						element.setAttribute(
							'data-amrlms-video',
							element_key
						);

						al_video_players[element_key] = {};
						al_video_players[element_key].player_key = element_key;
						al_video_players[element_key].player_type =
							amrlms_video_data.videos_found_provider;
						al_video_players[element_key].player_id = element_id;
						al_video_players[element_key].player_wrapper =
							element.closest('.al-video');
						if (
							typeof al_video_players[element_key]
								.player_wrapper !== 'undefined'
						) {
							al_video_players[element_key].player_cookie_key =
								al_video_players[
									element_key
								].player_wrapper.getAttribute(
									'data-video-cookie-key'
								);
						} else {
							al_video_players[element_key].player_cookie_key =
								'';
						}
						al_video_players[element_key].player_cookie_values =
							AmrLms_Video_Progress_initSettings(
								al_video_players[element_key]
							);

						_wq.push({
							id: element_id,
							onReady: function (video) {
								al_video_players[element_key].player = video;
								if (amrlms_video_data.video_debug === '1') {
									console.log(
										'WISTIA: in onReady video[%o]',
										video
									);
								}

								al_video_players[element_key].player.on(
									'play',
									function () {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'WISTIA: video started event'
											);
										}

										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												"WISTIA: setting 'video_state' to 'play'"
											);
										}
										AmrLms_Video_Progress_setSetting(
											al_video_players[element_key],
											'video_state',
											'play'
										);
									}
								);

								al_video_players[element_key].player.on(
									'pause',
									function () {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'WISTIA: video paused event'
											);
										}

										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												"WISTIA: setting 'video_state' to 'pause'"
											);
										}
										AmrLms_Video_Progress_setSetting(
											al_video_players[element_key],
											'video_state',
											'pause'
										);
									}
								);

								al_video_players[element_key].player.on(
									'end',
									function () {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'WISTIA: video ended event'
											);
										}

										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												"WISTIA: setting 'video_state' to 'complete'"
											);
										}
										AmrLms_Video_Progress_setSetting(
											al_video_players[element_key],
											'video_state',
											'complete'
										);

										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'WISTIA: calling AmrLms_disable_assets(false)'
											);
										}
										AmrLms_disable_assets(false);

										// Stop watching players.
										AmrLms_watchPlayersEnd();

										return video.unbind;
									}
								);

								if (
									amrlms_video_data.video_track_time ===
									'1'
								) {
									var user_minutes =
										AmrLms_Video_Progress_getSetting(
											al_video_players[element_key],
											'video_time'
										);
									if (typeof user_minutes === 'undefined') {
										user_minutes = 0;
									}

									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'WISTIA: start user_minutes: [%o]',
											user_minutes
										);
									}

									// Set start position in video.
									video.time(user_minutes);
								}

								if (
									amrlms_video_data.videos_auto_start ==
									true
								) {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'WISTIA: auto-start enabled: calling video.play()'
										);
									}
									video.play();

									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											"WISTIA: setting 'video_state' to 'play'"
										);
									}
									AmrLms_Video_Progress_setSetting(
										al_video_players[element_key],
										'video_state',
										'play'
									);
								}
							},
						});
					});
			}
		});
	} else if (amrlms_video_data.videos_found_provider == 'vooplayer') {
		jQuery(function () {
			if (
				document.querySelectorAll(
					'.al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] video'
				).length
			) {
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'VOOPLAYER: calling AmrLms_disable_assets(true)'
					);
				}
				AmrLms_disable_assets(true);
				AmrLms_watchPlayers();

				document
					.querySelectorAll(
						'.al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] video'
					)
					.forEach(function (element, index) {
						var element_key = 'al-video-player-' + index;
						var element_id = element.getAttribute('id');
						if (
							typeof element_id === 'undefined' ||
							element_id == ''
						) {
							element_id = element_key;
							element.setAttribute('id', element_id);
						}

						// We set our own attribute.
						element.setAttribute(
							'data-amrlms-video',
							element_key
						);

						al_video_players[element_key] = {};
						al_video_players[element_key].player_key = element_key;
						al_video_players[element_key].player_type =
							amrlms_video_data.videos_found_provider;
						al_video_players[element_key].player_id = element_id;
						al_video_players[element_key].player_wrapper =
							element.closest('.al-video');
						if (
							typeof al_video_players[element_key]
								.player_wrapper !== 'undefined'
						) {
							al_video_players[element_key].player_cookie_key =
								al_video_players[
									element_key
								].player_wrapper.getAttribute(
									'data-video-cookie-key'
								);
						} else {
							al_video_players[element_key].player_cookie_key =
								'';
						}
						al_video_players[element_key].player_cookie_values =
							AmrLms_Video_Progress_initSettings(
								al_video_players[element_key]
							);
						al_video_players[element_key].player = element;

						var vooPlayerID = element.getAttribute('data-playerid');
						if (amrlms_video_data.video_debug === '1') {
							console.log(
								'VOOPLAYER: vooPlayerID[%o]',
								vooPlayerID
							);
						}

						if (typeof vooPlayerID !== 'undefined') {
							al_video_players[element_key].vooPlayerID =
								vooPlayerID;

							document.addEventListener(
								'vooPlayerReady',
								al_vooPlayerReady,
								false
							);
							function al_vooPlayerReady(event) {
								if (amrlms_video_data.video_debug === '1') {
									console.log(
										'VOOPLAYER: vooPlayerReady [%o]',
										event
									);
								}

								// See https://app.vooplayer.com/docs/api/#vooPlayerReady for event examples.

								if (
									typeof event.detail.video !== 'undefined' &&
									event.detail.video.length > 0
								) {
									if (
										amrlms_video_data.video_track_time ===
										'1'
									) {
										let user_minutes =
											AmrLms_Video_Progress_getSetting(
												al_video_players[element_key],
												'video_time'
											);
										if (
											typeof user_minutes === 'undefined'
										) {
											user_minutes = 0;
										}

										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'VOOPLAYER: start user_minutes: [%o]',
												user_minutes
											);
										}

										let user_minutes_array = [];
										user_minutes_array.push(user_minutes);

										// Set start position in video.
										vooAPI(
											event.detail.video,
											'currentTime',
											user_minutes_array
										);
									}

									if (
										amrlms_video_data.videos_auto_start ==
										true
									) {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'VOOPLAYER: auto-start enabled'
											);
										}
										vooAPI(event.detail.video, 'play');
									}

									if (
										amrlms_video_data.videos_show_controls ==
										true
									) {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'VOOPLAYER: videos_show_controls enabled'
											);
										}
										vooAPI(
											event.detail.video,
											'showControls'
										);
									} else {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'VOOPLAYER: videos_show_controls disabled'
											);
										}
										vooAPI(
											event.detail.video,
											'hideControls'
										);
									}

									vooAPI(
										event.detail.video,
										'onEnded',
										null,
										vooPlayer_onEnded
									);
									vooAPI(
										event.detail.video,
										'onPlay',
										null,
										vooPlayer_onPlay
									);
									vooAPI(
										event.detail.video,
										'onPause',
										null,
										vooPlayer_onPause
									);
								}
							}

							function vooPlayer_onEnded() {
								if (amrlms_video_data.video_debug === '1') {
									console.log(
										"VOOPLAYER: setting 'video_state' to 'complete'"
									);
								}
								AmrLms_Video_Progress_setSetting(
									al_video_players[element_key],
									'video_state',
									'complete'
								);

								if (amrlms_video_data.video_debug === '1') {
									console.log(
										'VOOPLAYER: calling AmrLms_disable_assets(false)'
									);
								}
								AmrLms_disable_assets(false);

								// Stop watching players.
								AmrLms_watchPlayersEnd();
							}

							function vooPlayer_onPlay() {
								if (amrlms_video_data.video_debug === '1') {
									console.log('VOOPLAYER: onPlay');
								}
								if (amrlms_video_data.video_debug === '1') {
									console.log(
										"VOOPLAYER: setting 'video_state' to 'play'"
									);
								}
								AmrLms_Video_Progress_setSetting(
									al_video_players[element_key],
									'video_state',
									'play'
								);
							}

							function vooPlayer_onPause() {
								if (amrlms_video_data.video_debug === '1') {
									console.log('VOOPLAYER: onPause');
								}
								if (amrlms_video_data.video_debug === '1') {
									console.log(
										"VOOPLAYER: setting 'video_state' to 'pause'"
									);
								}
								AmrLms_Video_Progress_setSetting(
									al_video_players[element_key],
									'video_state',
									'pause'
								);
							}
						}
					});
			}
		});
	} else if (amrlms_video_data.videos_found_provider == 'local') {
		jQuery(function () {
			if (amrlms_video_data.video_debug === '1') {
				console.log('LOCAL: init');
			}

			if (
				document.querySelectorAll(
					'.al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] video'
				).length
			) {
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'LOCAL: calling AmrLms_disable_assets(true)'
					);
				}
				AmrLms_disable_assets(true);
				AmrLms_watchPlayers();

				document
					.querySelectorAll(
						'.al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] video'
					)
					.forEach(function (element, index) {
						var element_key = 'al-video-player-' + index;
						var element_id = element.getAttribute('id');
						if (
							typeof element_id === 'undefined' ||
							element_id == ''
						) {
							element_id = element_key;
							element.setAttribute('id', element_id);
						}

						// We set our own attribute.
						element.setAttribute(
							'data-amrlms-video',
							element_key
						);

						al_video_players[element_key] = {};
						al_video_players[element_key].player_key = element_key;
						al_video_players[element_key].player_type =
							amrlms_video_data.videos_found_provider;
						al_video_players[element_key].player_id = element_id;
						al_video_players[element_key].player_wrapper =
							element.closest('.al-video');
						if (
							typeof al_video_players[element_key]
								.player_wrapper !== 'undefined'
						) {
							al_video_players[element_key].player_cookie_key =
								al_video_players[
									element_key
								].player_wrapper.getAttribute(
									'data-video-cookie-key'
								);
						} else {
							al_video_players[element_key].player_cookie_key =
								'';
						}
						al_video_players[element_key].player_cookie_values =
							AmrLms_Video_Progress_initSettings(
								al_video_players[element_key]
							);
						al_video_players[element_key].player = element;

						if (amrlms_video_data.video_track_time === '1') {
							var user_minutes =
								AmrLms_Video_Progress_getSetting(
									al_video_players[element_key],
									'video_time'
								);
							if (typeof user_minutes === 'undefined') {
								user_minutes = 0;
							}

							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'LOCAL: start user_minutes: [%o]',
									user_minutes
								);
							}
							al_video_players[element_key].player.currentTime =
								user_minutes;
						}

						if (amrlms_video_data.videos_auto_start === '1') {
							if (amrlms_video_data.video_debug === '1') {
								console.log('LOCAL: playing video');
							}
							al_video_players[element_key].player.muted = true;
							al_video_players[element_key].player.play();

							if (amrlms_video_data.video_debug === '1') {
								console.log(
									"LOCAL: setting 'video_state' to 'play'"
								);
							}
							AmrLms_Video_Progress_setSetting(
								al_video_players[element_key],
								'video_state',
								'play'
							);
						}

						al_video_players[element_key].player.onended =
							function (e) {
								if (amrlms_video_data.video_debug === '1') {
									console.log('LOCAL: video ended');
								}

								if (amrlms_video_data.video_debug === '1') {
									console.log(
										"LOCAL: setting 'video_state' to 'complete'"
									);
								}
								AmrLms_Video_Progress_setSetting(
									al_video_players[element_key],
									'video_state',
									'complete'
								);

								if (amrlms_video_data.video_debug === '1') {
									console.log(
										'LOCAL: calling AmrLms_disable_assets(false)'
									);
								}
								AmrLms_disable_assets(false);

								// Stop watching players.
								AmrLms_watchPlayersEnd();
							};
					});
			}
		});
	} else if (amrlms_video_data.videos_found_provider === 'bunny') {
		// Bunny CDN.
		jQuery(function () {
			if (amrlms_video_data.video_debug === '1') {
				console.log('Bunny: init');
			}

			if (
				document.querySelectorAll(
					'.al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
						amrlms_video_data.videos_found_provider +
						'"] video'
				).length
			) {
				if (amrlms_video_data.video_debug === '1') {
					console.log(
						'Bunny: calling AmrLms_disable_assets(true)'
					);
				}
				AmrLms_disable_assets(true);
				AmrLms_watchPlayers();

				document
					.querySelectorAll(
						'.al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] iframe, .al-video[data-video-progression="true"][data-video-provider="' +
							amrlms_video_data.videos_found_provider +
							'"] video'
					)
					.forEach(function (element, index) {
						var element_key = 'al-video-player-' + index;
						var element_id = element.getAttribute('id');
						if (
							typeof element_id === 'undefined' ||
							element_id === ''
						) {
							element_id = element_key;
							element.setAttribute('id', element_id);
						}

						// We set our own attribute.
						element.setAttribute(
							'data-amrlms-video',
							element_key
						);

						al_video_players[element_key] = {};
						al_video_players[element_key].player_key = element_key;
						al_video_players[element_key].player_type =
							amrlms_video_data.videos_found_provider;
						al_video_players[element_key].player_id = element_id;
						al_video_players[element_key].player_wrapper =
							element.closest('.al-video');
						if (
							typeof al_video_players[element_key]
								.player_wrapper !== 'undefined'
						) {
							al_video_players[element_key].player_cookie_key =
								al_video_players[
									element_key
								].player_wrapper.getAttribute(
									'data-video-cookie-key'
								);
						} else {
							al_video_players[element_key].player_cookie_key =
								'';
						}
						al_video_players[element_key].player_cookie_values =
							AmrLms_Video_Progress_initSettings(
								al_video_players[element_key]
							);
						al_video_players[element_key].player = element;

						if (amrlms_video_data.video_track_time === '1') {
							var user_minutes =
								AmrLms_Video_Progress_getSetting(
									al_video_players[element_key],
									'video_time'
								);
							if (typeof user_minutes === 'undefined') {
								user_minutes = 0;
							}

							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'Bunny: start user_minutes: [%o]',
									user_minutes
								);
							}
							al_video_players[element_key].player.currentTime =
								user_minutes;
						}

						if (amrlms_video_data.videos_auto_start === '1') {
							if (amrlms_video_data.video_debug === '1') {
								console.log('Bunny: playing video');
							}
							al_video_players[element_key].player.muted = true;
							al_video_players[element_key].player.play();

							if (amrlms_video_data.video_debug === '1') {
								console.log(
									"Bunny: setting 'video_state' to 'play'"
								);
							}
							AmrLms_Video_Progress_setSetting(
								al_video_players[element_key],
								'video_state',
								'play'
							);
						}

						al_video_players[element_key].player.onended =
							function (e) {
								if (amrlms_video_data.video_debug === '1') {
									console.log('Bunny: video ended');
								}

								if (amrlms_video_data.video_debug === '1') {
									console.log(
										"Bunny: setting 'video_state' to 'complete'"
									);
								}
								AmrLms_Video_Progress_setSetting(
									al_video_players[element_key],
									'video_state',
									'complete'
								);

								if (amrlms_video_data.video_debug === '1') {
									console.log(
										'Bunny: calling AmrLms_disable_assets(false)'
									);
								}
								AmrLms_disable_assets(false);

								// Stop watching players.
								AmrLms_watchPlayersEnd();
							};
					});
			}
		});
	}
}

function AmrLms_watchPlayers() {
	al_watchPlayers_interval_id = setInterval(function () {
		if (document.hasFocus()) {
			al_video_state = 'focus';
		} else {
			al_video_state = 'blur';
		}

		if (Object.keys(al_video_players).length !== 0) {
			for (var al_video_key in al_video_players) {
				if (al_video_players.hasOwnProperty(al_video_key)) {
					al_video_player = al_video_players[al_video_key];

					if (typeof al_video_player.player !== 'undefined') {
						// Track User video time.
						//if (amrlms_video_data.video_track_time === '1') {

						if (al_video_player.player_type === 'youtube') {
							var video_duration =
								al_video_player.player.getDuration();
							if (typeof video_duration !== 'undefined') {
								if (amrlms_video_data.video_debug === '1') {
									console.log(
										'YOUTUBE: video duration: [%o]',
										video_duration
									);
								}
								AmrLms_Video_Progress_setSetting(
									al_video_player,
									'video_duration',
									video_duration
								);
							}

							var user_time =
								al_video_player.player.getCurrentTime();
							if (amrlms_video_data.video_debug === '1') {
								console.log('YOUTUBE: seconds[%o]', user_time);
							}

							// The saved time is where the video resumes, so a seek the guard has not undone yet must not reach it.
							AmrLms_Video_Progress_setSetting(
								al_video_player,
								'video_time',
								Math.min(
									user_time,
									al_video_player.seek_guard.getWatched()
								)
							);
						} else if (al_video_player.player_type === 'vimeo') {
							al_video_player.player
								.getPaused()
								.then(function (video_paused_state) {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'VIMEO: video_paused_state[%o]',
											video_paused_state
										);
									}
									if (video_paused_state == true) {
										AmrLms_Video_Progress_setSetting(
											al_video_player,
											'video_state',
											'pause'
										);
									} else {
										AmrLms_Video_Progress_setSetting(
											al_video_player,
											'video_state',
											'play'
										);
									}
								});

							// Update Video duration.
							al_video_player.player
								.getDuration()
								.then(function (video_duration) {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'VIMEO: video_duration[%o]',
											video_duration
										);
									}
									AmrLms_Video_Progress_setSetting(
										al_video_player,
										'video_duration',
										video_duration
									);
								});

							// Update user's Video progress minutes.
							al_video_player.player
								.getCurrentTime()
								.then(function (seconds) {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'VIMEO: seconds[%o]',
											seconds
										);
									}

									// The saved time is where the video resumes, so a seek the guard has not undone yet must not reach it.
									AmrLms_Video_Progress_setSetting(
										al_video_player,
										'video_time',
										Math.min(
											seconds,
											al_video_player.seek_guard.getWatched()
										)
									);
								});
						} else if (al_video_player.player_type === 'wistia') {
							var video_duration =
								al_video_player.player.duration();
							if (typeof video_duration !== 'undefined') {
								if (amrlms_video_data.video_debug === '1') {
									console.log(
										'WISTIA: video duration: [%o]',
										video_duration
									);
								}
								AmrLms_Video_Progress_setSetting(
									al_video_player,
									'video_duration',
									video_duration
								);
							}

							var video_user_time = al_video_player.player.time();
							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'WISTIA: video user_time: [%o]',
									video_user_time
								);
							}
							AmrLms_Video_Progress_setSetting(
								al_video_player,
								'video_time',
								video_user_time
							);
						} else if (
							al_video_player.player_type === 'vooplayer'
						) {
							if (al_video_player.vooPlayerID !== 'undefined') {
								function getCurrentTimeCallback(event) {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'VOOPLAYER: video user_time: [%o]',
											event.returnValue
										);
									}
									AmrLms_Video_Progress_setSetting(
										al_video_player,
										'video_time',
										event.returnValue
									);
								}
								vooAPI(
									al_video_player.vooPlayerID,
									'getCurrentTime',
									[],
									getCurrentTimeCallback
								);
							}
						} else if (al_video_player.player_type === 'local') {
							var has_ended = al_video_player.player.ended;
							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'LOCAL: has_ended: [%o]',
									has_ended
								);
							}

							if (al_video_player.player.ended) {
								var video_state = 'complete';
							} else if (al_video_player.player.paused) {
								var video_state = 'pause';
							} else {
								var video_state = 'play';
							}

							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'LOCAL: video_state: [%o]',
									video_state
								);
							}
							AmrLms_Video_Progress_setSetting(
								al_video_player,
								'video_state',
								video_state
							);

							var video_duration =
								al_video_player.player.duration;
							if (typeof video_duration !== 'undefined') {
								if (amrlms_video_data.video_debug === '1') {
									console.log(
										'LOCAL: video duration: [%o]',
										video_duration
									);
								}
								AmrLms_Video_Progress_setSetting(
									al_video_player,
									'video_duration',
									video_duration
								);
							}

							var user_video_time =
								al_video_player.player.currentTime;
							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'LOCAL: user_video_time: [%o]',
									user_video_time
								);
							}
							AmrLms_Video_Progress_setSetting(
								al_video_player,
								'video_time',
								user_video_time
							);
						} else if (al_video_player.player_type === 'bunny') {
							var has_ended = al_video_player.player.ended;
							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'Bunny: has_ended: [%o]',
									has_ended
								);
							}

							if (al_video_player.player.ended) {
								var video_state = 'complete';
							} else if (al_video_player.player.paused) {
								var video_state = 'pause';
							} else {
								var video_state = 'play';
							}

							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'Bunny: video_state: [%o]',
									video_state
								);
							}
							AmrLms_Video_Progress_setSetting(
								al_video_player,
								'video_state',
								video_state
							);

							var video_duration =
								al_video_player.player.duration;
							if (typeof video_duration !== 'undefined') {
								if (amrlms_video_data.video_debug === '1') {
									console.log(
										'Bunny: video duration: [%o]',
										video_duration
									);
								}
								AmrLms_Video_Progress_setSetting(
									al_video_player,
									'video_duration',
									video_duration
								);
							}

							var user_video_time =
								al_video_player.player.currentTime;
							if (amrlms_video_data.video_debug === '1') {
								console.log(
									'Bunny: user_video_time: [%o]',
									user_video_time
								);
							}
							AmrLms_Video_Progress_setSetting(
								al_video_player,
								'video_time',
								user_video_time
							);
						}
						//}

						//
						if (amrlms_video_data.video_focus_pause === '1') {
							if (al_video_player.player_type == 'youtube') {
								if (al_video_state === 'focus') {
									if (
										amrlms_video_data.videos_show_controls !==
											'1' &&
										amrlms_video_data.videos_auto_start ===
											'1'
									) {
										if (
											amrlms_video_data.video_debug !==
											'1'
										) {
											console.log(
												'YOUTUBE: Focus: calling playVideo()'
											);
										}
										al_video_player.player.playVideo();
									}
								} else if (al_video_state === 'blur') {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'YOUTUBE: Blur: calling pauseVideo()'
										);
									}
									al_video_player.player.pauseVideo();
								}
							} else if (
								al_video_player.player_type === 'vimeo'
							) {
								if (al_video_state === 'focus') {
									if (
										amrlms_video_data.videos_show_controls !=
										true
									) {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'VIMEO: Focus: calling playVideo()'
											);
										}
										al_video_player.player.play();
									}
								} else if (al_video_state === 'blur') {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'VIMEO: Blur: calling pauseVideo()'
										);
									}
									al_video_player.player.pause();
								}
							} else if (
								al_video_player.player_type === 'wistia'
							) {
								if (al_video_state === 'focus') {
									if (
										amrlms_video_data.videos_show_controls !=
										true
									) {
										//if (amrlms_video_data.video_debug === '1') {
										//	console.log('WISTIA: Blur: calling play()');
										//}
										//al_video_player['player'].play();
									}
								} else if (al_video_state === 'blur') {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'WISTIA: Blur: calling pause()'
										);
									}
									al_video_player.player.pause();
								}
							} else if (
								al_video_player.player_type === 'vooplayer'
							) {
								if (
									al_video_player.vooPlayerID !== 'undefined'
								) {
									if (al_video_state === 'focus') {
										if (
											amrlms_video_data.videos_show_controls !=
											true
										) {
											if (
												amrlms_video_data.video_debug ===
												'1'
											) {
												console.log(
													'VOOPLAYER: Blur: calling play()'
												);
											}
											vooAPI(
												al_video_player.vooPlayerID,
												'play'
											);
										}
									} else if (al_video_state === 'blur') {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'VOOPLAYER: Blur: calling pause()'
											);
										}
										vooAPI(
											al_video_player.vooPlayerID,
											'pause'
										);
									}
								}
							} else if (
								al_video_player.player_type === 'local'
							) {
								if (al_video_state === 'focus') {
									if (
										amrlms_video_data.videos_show_controls !=
										true
									) {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'LOCAL: Focus: calling playVideo()'
											);
										}
										al_video_player.player.play();
									}
								} else if (al_video_state === 'blur') {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'LOCAL: Blur: calling pauseVideo()'
										);
									}
									al_video_player.player.pause();
								}
							} else if (
								al_video_player.player_type === 'bunny'
							) {
								if (al_video_state === 'focus') {
									if (
										amrlms_video_data.videos_show_controls !=
										true
									) {
										if (
											amrlms_video_data.video_debug ===
											'1'
										) {
											console.log(
												'Bunny: Focus: calling playVideo()'
											);
										}
										al_video_player.player.play();
									}
								} else if (al_video_state === 'blur') {
									if (
										amrlms_video_data.video_debug === '1'
									) {
										console.log(
											'Bunny: Blur: calling pauseVideo()'
										);
									}
									al_video_player.player.pause();
								}
							}
						}
					}
				}
			}
		}
	}, al_video_watch_interval);
}

function AmrLms_watchPlayersEnd() {
	if (typeof al_watchPlayers_interval_id !== 'undefined') {
		if (amrlms_video_data.video_debug === '1') {
			console.log(
				'Stop Watching Players: interval ID: [%o]',
				al_watchPlayers_interval_id
			);
		}
		clearInterval(al_watchPlayers_interval_id);
	}
}

function AmrLms_disable_assets(status) {
	if (
		jQuery('form.amrlms-mark-complete .amrlms_mark_complete_button')
			.length
	) {
		if (amrlms_video_data.videos_hide_complete_button == true) {
			jQuery(
				'form.amrlms-mark-complete .amrlms_mark_complete_button'
			).hide();
		} else {
			jQuery(
				'form.amrlms-mark-complete .amrlms_mark_complete_button'
			).attr('disabled', status);

			// Show AMR LMS Modern tooltip if the button is disabled.

			const tooltip_selector =
				'.al-navigation__progress-mark-complete .al-tooltip__text';

			if (jQuery(tooltip_selector).length) {
				if (status) {
					jQuery(tooltip_selector).show();
				} else {
					jQuery(tooltip_selector).hide();
				}
			}
		}

		// If we enabled the button 'status' is false and auto-complete is true then submit the form.
		if (amrlms_video_data.videos_auto_complete == true) {
			if (status == false) {
				var auto_complete_delay = parseInt(
					amrlms_video_data.videos_auto_complete_delay
				);
				//console.log('auto_complete_delay[%o]', auto_complete_delay);

				if (auto_complete_delay > 0) {
					if (
						amrlms_video_data.videos_auto_complete_delay_message !=
						''
					) {
						var timer_html = jQuery(
							amrlms_video_data.videos_auto_complete_delay_message
						).insertAfter(
							'form.amrlms-mark-complete .amrlms_mark_complete_button'
						);
					}

					var counter = auto_complete_delay;

					timer_id = setInterval(function () {
						counter--;
						if (counter < 1) {
							clearInterval(timer_id);

							//if ( typeof timer_html !== 'undefined' ) {
							//	jQuery('span', timer_html).html('XXX');
							//}
							jQuery('form.amrlms-mark-complete')[0].submit();
						} else if (typeof timer_html !== 'undefined') {
							jQuery('span', timer_html).html(counter);
						}
					}, 1000);
				} else {
					jQuery('form.amrlms-mark-complete')[0].submit();
				}
			}
		}
	}

	if (amrlms_video_data.videos_shown == 'BEFORE') {
		const topicsListSelector = jQuery('.al-accordion__header').length
			? '.al-accordion__header,.al-accordion__content'
			: '#amrlms_lesson_topics_list';
		const quizzesListSelector = jQuery('.al-accordion__header').length
			? '.al-accordion__header,.al-accordion__content'
			: '#amrlms_quizzes';

		if (status == true) {
			jQuery(topicsListSelector).hide();
			jQuery(quizzesListSelector).hide();
		} else {
			jQuery(topicsListSelector).slideDown();
			jQuery(quizzesListSelector).slideDown();
		}
	}

	jQuery(document).ready(function () {
		jQuery(document).trigger('amrlms_video_disable_assets', [status]);
	});
}

/**
 * Function to GET the browser cookie by name.
 *
 * @since 3.2
 * @param string cookie_name Name of cookie. Required.
 * @param cookie_name
 * @param default_value
 * @param string cookie_name Name of cookie. Optional.
 * @return mixed cookie_values.
 */
function AmrLms_Video_Progress_getCookie(cookie_name, default_value) {
	if (cookie_name != '') {
		cookie_values = Cookies.get(cookie_name, {
			expires: amrlms_video_data.video_track_expires,
			domain: amrlms_video_data.video_track_domain,
		});
		if (typeof cookie_values === 'undefined') {
			if (typeof default_value !== 'undefined') {
				cookie_values = default_value;
			}
		} else if (cookie_values !== '') {
			cookie_values = JSON.parse(cookie_values);
		}
		return cookie_values;
	}
}

/**
 * Function to SET the browser cookie by name.
 *
 * @since 3.2
 * @param string cookie_name   Name of cookie.
 * @param cookie_name
 * @param cookie_values
 * @param Mixed  cookie_values Value(s) of cookie.
 */
function AmrLms_Video_Progress_setCookie(cookie_name, cookie_values) {
	if (cookie_name != '' && typeof cookie_values !== 'undefined') {
		if (amrlms_video_data.video_debug === '1') {
			//console.log('video_track_expires[%o]', Number(amrlms_video_data.video_track_expires));
			console.log(
				'AmrLms_Video_Progress_setCookie: cookie_name[%o] cookie_values[%o]',
				cookie_name,
				cookie_values
			);
		}

		Cookies.set(cookie_name, JSON.stringify(cookie_values), {
			expires: Number(amrlms_video_data.video_track_expires),
			domain: amrlms_video_data.video_track_domain,
			path: amrlms_video_data.video_track_path,
		});
	}
}

/**
 * Function to DELETE the browser cookie by name.
 *
 * @since 3.2
 * @param cookie_name
 * @param string cookie_name   Name of cookie.
 */
function AmrLms_Video_Progress_deleteCookie(cookie_name) {
	if (cookie_name != '') {
		Cookies.remove(cookie_name);
	}
}

/**
 * Function to initialize the al_video_player settings.
 *
 * @since 3.2
 * @param al_video_player
 * @param Object al_player AMR LMS Player instance.
 */
function AmrLms_Video_Progress_initSettings(al_video_player) {
	if (
		typeof al_video_player !== 'undefined' &&
		typeof al_video_player.player_cookie_key !== 'undefined' &&
		al_video_player.player_cookie_key !== ''
	) {
		cookie_values = AmrLms_Video_Progress_getCookie(
			al_video_player.player_cookie_key,
			{}
		);

		var _changed = false;
		if (typeof cookie_values.video_time === 'undefined') {
			cookie_values.video_time = 0;
			_changed = true;
		}

		if (typeof cookie_values.video_state === 'undefined') {
			cookie_values.video_state = '';
			_changed = true;
		}

		if (_changed == true) {
			AmrLms_Video_Progress_setCookie(
				al_video_player.player_cookie_key,
				cookie_values
			);
		}

		return cookie_values;
	}
}

function AmrLms_Video_Progress_setSetting(
	al_video_player,
	player_setting_key,
	player_setting_value
) {
	if (
		typeof al_video_player !== 'undefined' &&
		typeof al_video_player.player_cookie_key !== 'undefined' &&
		al_video_player.player_cookie_key !== ''
	) {
		cookie_values = AmrLms_Video_Progress_getCookie(
			al_video_player.player_cookie_key,
			{}
		);

		var _changed = false;

		if (
			player_setting_key == 'video_time' ||
			player_setting_key == 'video_duration'
		) {
			player_setting_value = parseInt(player_setting_value);
		}

		if (
			player_setting_key === 'video_state' &&
			cookie_values[player_setting_key] === 'complete'
		) {
			console.log('DEBUG: Video is already complete');
		} else if (cookie_values[player_setting_key] !== player_setting_value) {
			cookie_values[player_setting_key] = player_setting_value;
			_changed = true;
		}

		if (
			typeof cookie_values[player_setting_key] === 'undefined' ||
			cookie_values[player_setting_key] !== player_setting_value
		) {
			cookie_values[player_setting_key] = player_setting_value;
			_changed = true;
		}

		if (_changed == true) {
			AmrLms_Video_Progress_setCookie(
				al_video_player.player_cookie_key,
				cookie_values
			);
		}
	}
}

function AmrLms_Video_Progress_getSetting(
	al_video_player,
	player_setting_key
) {
	if (
		typeof al_video_player !== 'undefined' &&
		typeof al_video_player.player_cookie_key !== 'undefined' &&
		al_video_player.player_cookie_key !== ''
	) {
		cookie_values = AmrLms_Video_Progress_getCookie(
			al_video_player.player_cookie_key,
			{}
		);

		if (typeof cookie_values[player_setting_key] !== 'undefined') {
			return cookie_values[player_setting_key];
		}
	}
}

/**
 * Get the al_video_player instance from the event_target.
 *
 * @since 3.2
 * @param event_target
 * @param Object event_target Object from the event.
 * @return Object al_video_player instance or null.
 */
function AmrLms_get_player_from_target(event_target) {
	if (
		typeof event_target !== 'undefined' &&
		Object.keys(al_video_players).length !== 0
	) {
		for (var al_video_key in al_video_players) {
			if (al_video_players.hasOwnProperty(al_video_key)) {
				al_video_player = al_video_players[al_video_key];
				if (al_video_player.player === event_target) {
					return al_video_player;
				}
			}
		}
	}
}

/**
 * Creates the seek guard for a player, starting from the saved position when the step tracks it.
 * When Prevent Video Skipping is off, the guard allows every position.
 *
 * @since 5.3.2
 *
 * @param {Object} al_video_player The al_video_player instance.
 *
 * @return {Object} The seek guard.
 */
function AmrLms_Video_Progress_createSeekGuard(al_video_player) {
	if (amrlms_video_data.video_prevent_skipping !== '1') {
		return window.amrlms.videoProgression.createDisabledSeekGuard();
	}

	var watched = 0;

	if (amrlms_video_data.video_track_time === '1') {
		watched =
			parseInt(
				AmrLms_Video_Progress_getSetting(al_video_player, 'video_time')
			) || 0;
	}

	return window.amrlms.videoProgression.createSeekGuard(watched);
}

/**
 * Sends a player back to the furthest point watched when it reports a position past it.
 *
 * @since 5.3.2
 *
 * @param {Object} al_video_player The al_video_player instance.
 * @param {number} seconds         Position the player reported, in seconds.
 *
 * @return {boolean} Whether the position was allowed.
 */
function AmrLms_Video_Progress_guardPosition(al_video_player, seconds) {
	var position = al_video_player.seek_guard.report(seconds, Date.now());

	if (position === null) {
		return true;
	}

	if (al_video_player.player_type === 'youtube') {
		al_video_player.player.seekTo(position, true);
	} else {
		al_video_player.player.setCurrentTime(position);
	}

	return false;
}
