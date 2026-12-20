/*!
 * liScroll 1.1 updated by @davetayls
 * 
 * 2007-2009 Gian Carlo Mingati
 * Dual licensed under the MIT and GPL licenses:
 * http://www.opensource.org/licenses/mit-license.php
 * http://www.gnu.org/licenses/gpl.html
 *
 * Modified by @realwebcare v1.3.1
 * T4B News Ticker v1.5.0 - 20 December, 2026
 * by @realwebcare - https://www.realwebcare.com/
 */
(function ($) {
	$.fn.liScroll = function (settings) {

		settings = $.extend({
			travelocity: 0.05,
			showControls: false
		}, settings);

		return this.each(function () {
			var strip = this,
				$strip = $(strip);

			$strip.addClass("newsticker");
			var $stripItems = $strip.find("li");

			var stripWidth = 0,
				$tickercontainer = $strip.closest('.tickercontainer'),
				paused = false,
				containerWidth = $strip.parent().parent().width(); //a.k.a. 'mask' width

			var currentItemIndex = function () {
				var index = 0,
					currentLeft = parseInt($strip.css("left")),
					accumulatedWidth = 0;

				if (currentLeft > 0) {
					return 0;
				} else {
					$strip.find("li").each(function (i) {
						if (currentLeft == (0 - accumulatedWidth)) {
							index = i;
							return false;
						}
						accumulatedWidth += $(this).width();
						if (currentLeft > (0 - accumulatedWidth)) {
							index = i;
							return false;
						}
						return true;
					});
				}
				return index;
			};

			var next = function () {
				pause();
				var index = currentItemIndex();
				if (index >= $stripItems.length - 1) {
					$strip.css("left", "0px");
				} else {
					var $itm = $stripItems.eq(index + 1);
					$strip.css("left", (0 - $itm.position().left) + "px");
				}
			};
			var pause = function () {
				$strip.stop();
				$tickercontainer
					.removeClass("t4bScroll-playing")
					.addClass("t4bScroll-paused");
				paused = true;
			};
			var previous = function () {
				pause();
				var index = currentItemIndex(),
					$itm = null;

				if (index == 0) {
					$itm = $stripItems.eq($stripItems.length - 1);
				} else {
					$itm = $stripItems.eq(index - 1);
				}
				$strip.css("left", (0 - $itm.position().left) + "px");
			};
			var play = function () {
				var offset = $strip.offset(),
					residualSpace = offset.left + stripWidth,
					residualTime = residualSpace / settings.travelocity;

				scrollnews(residualSpace, residualTime);
				$tickercontainer
					.addClass("t4bScroll-playing")
					.removeClass("t4bScroll-paused");
				paused = false;
			};
			var togglePlay = function () {
				if (paused) {
					play();
				} else {
					pause();
				}
				updatePlayButton();
			};

			var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			var svgPrev = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="14" height="14" aria-hidden="true" focusable="false"><path fill="currentColor" d="M13 4l-6 6 6 6V4z"/></svg>';
			var svgNext = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="14" height="14" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7 4l6 6-6 6V4z"/></svg>';
			var svgPause = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="14" height="14" aria-hidden="true" focusable="false"><path fill="currentColor" d="M5 4h3.5v12H5V4zm6.5 0H15v12h-3.5V4z"/></svg>';
			var svgPlay = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="14" height="14" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6 4l10 6-10 6V4z"/></svg>';

			var updatePlayButton = function () {
				if (!$pause || !$pause.length) {
					return;
				}
				if (paused) {
					$pause.attr('aria-label', 'Play ticker').html(svgPlay);
				} else {
					$pause.attr('aria-label', 'Pause ticker').html(svgPause);
				}
			};

			var $pause;

			if (settings.showControls) {
				var $controlsContainer = $('<div class="t4bScroll-controls"></div>')
					.appendTo($tickercontainer);

				$('<button type="button" class="t4bScroll-prev" aria-label="Previous item">' + svgPrev + '</button>')
					.appendTo($controlsContainer)
					.on('click', function () {
						previous.call($strip);
						updatePlayButton();
					});

				$pause = $('<button type="button" class="t4bScroll-role" aria-label="Pause ticker">' + svgPause + '</button>')
					.appendTo($controlsContainer)
					.on('click', function () {
						togglePlay.call($strip);
					});

				$('<button type="button" class="t4bScroll-next" aria-label="Next item">' + svgNext + '</button>')
					.appendTo($controlsContainer)
					.on('click', function () {
						next.call($strip);
						updatePlayButton();
					});
			}

			// calculate full width
			$strip.width(10000); // temporary width to prevent inline elements wrapping to initial width of ul
			$stripItems.each(function () {
				stripWidth += $(this).outerWidth(true);
			});

			if (settings.showControls) {
				$tickercontainer.find('.ticker-mask').css('width', '92%');
			}

			$strip.width(stripWidth * $stripItems.length);

			/*thanks to Scott Waye*/
			var totalTravel = stripWidth + containerWidth,
				defTiming = totalTravel / settings.travelocity;

			function scrollnews(spazio, tempo) {
				$strip.animate(
					{left: '-=' + spazio},
					tempo,
					"linear",
					function () {
						$strip.css("left", containerWidth);
						scrollnews(totalTravel, defTiming);
					}
				);
			}

			if (prefersReducedMotion) {
				paused = true;
				$strip.css('left', '0px');
				$tickercontainer.addClass("t4bScroll-paused").removeClass("t4bScroll-playing");
			} else {
				scrollnews(totalTravel, defTiming);
				$tickercontainer.addClass("t4bScroll-playing");
			}

			updatePlayButton();
			/* On Mouse Over */
			$strip.on('mouseenter', function () {
				$(this).stop();
			}).on('mouseleave', function () {
				if (!paused) {
					var offset = $(this).offset();
					var residualSpace = offset.left + stripWidth;
					var residualTime = residualSpace / settings.travelocity;
					scrollnews(residualSpace, residualTime);
				}
			});

			$stripItems.on('mouseenter', function () {
				if (paused && !prefersReducedMotion) {
					var offset = $(this).offset();
					var residualSpace = offset.left + stripWidth;
					var residualTime = residualSpace / settings.travelocity;
					scrollnews(residualSpace, residualTime);
				}
			}).on('mouseleave', function () {
				if (paused) {
					pause();
				}
			});
		});
	};
})(jQuery);