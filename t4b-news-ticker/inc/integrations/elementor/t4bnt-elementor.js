/*!
 * T4B News Ticker - Elementor Editor Preview Handler
 * v1.5.0 - 20 December, 2026
 */
(function ($) {
	'use strict';

	function initT4bntWidget($scope) {
		var $lists = $scope.find('ul[data-t4bnt-config]');
		if (!$lists.length) {
			return;
		}

		$lists.each(function () {
			var $ul = $(this);
			if ($ul.hasClass('t4bnt-initialized')) {
				return;
			}

			var config = $ul.data('t4bnt-config');
			if (!config || typeof config !== 'object') {
				return;
			}

			if (config.mode === 'scroll' && typeof $.fn.liScroll === 'function') {
				$ul.addClass('t4bnt-initialized').liScroll({
					travelocity: parseFloat(config.speed) || 0.05,
					showControls: config.control === 'on'
				});
			} else if (config.mode !== 'scroll' && typeof $.fn.ticker === 'function') {
				$ul.addClass('t4bnt-initialized').ticker({
					speed: parseFloat(config.speed) || 0.10,
					titleText: config.title || '',
					displayType: config.effect || 'reveal',
					pauseOnItems: parseInt(config.timeout, 10) || 2000
				});
			}
		});
	}

	$(window).on('elementor/frontend/init', function () {
		if (typeof elementorFrontend !== 'undefined' && elementorFrontend.hooks) {
			elementorFrontend.hooks.addAction(
				'frontend/element_ready/t4bnt_news_ticker.default',
				initT4bntWidget
			);
		}
	});
})(jQuery);
