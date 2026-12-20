/*!
 * T4B News Ticker - Admin JavaScript
 *
 * Implements tabbable JavaScript functionality, allowing users to switch between 
 * different sections within the plugin settings page using tabs.
 * Uses localStorage to remember the active tab, so the plugin interface maintains 
 * the user's last tab state even after a page reload or revisit.
 *
 * T4B News Ticker v1.5.0 - 20 December, 2026
 * by @realwebcare - https://www.realwebcare.com/
 */
jQuery(function ($) {
	"use strict";

	// Switches option sections
	$('.group').hide();
	var t4bnt_activetab = '';
	if (typeof (localStorage) != 'undefined') {
		t4bnt_activetab = localStorage.getItem("t4bnt_activetab");
	}
	//if url has section id as hash then set it as active or override the current local storage value
	if (window.location.hash) {
		t4bnt_activetab = window.location.hash;
		if (typeof (localStorage) != 'undefined') {
			localStorage.setItem("t4bnt_activetab", t4bnt_activetab);
		}
	}
	if (t4bnt_activetab != '' && $(t4bnt_activetab).length) {
		$(t4bnt_activetab).fadeIn();
	} else {
		$('.group:first').fadeIn();
	}
	$('.group .collapsed').each(function () {
		$(this).find('input:checked').parent().parent().parent().nextAll().each(
			function () {
				if ($(this).hasClass('last')) {
					$(this).removeClass('hidden');
					return false;
				}
				$(this).filter('.hidden').removeClass('hidden');
			});
	});
	if (t4bnt_activetab != '' && $(t4bnt_activetab + '-tab').length) {
		$(t4bnt_activetab + '-tab').addClass('nav-tab-active');
	}
	else {
		$('.nav-tab-wrapper a:first').addClass('nav-tab-active');
	}
	$('.t4bnt-notice .t4bnt-close-icon').on('click', function (e) {
		$(this).closest('.t4bnt-notice').fadeOut(300, function () {
			$(this).remove();
		});
	});
	$('.nav-tab-wrapper a').on('click', function (evt) {
		$('.nav-tab-wrapper a').removeClass('nav-tab-active');
		$(this).addClass('nav-tab-active').trigger('blur');
		var clicked_group = $(this).attr('href');
		if (typeof (localStorage) != 'undefined') {
			localStorage.setItem("t4bnt_activetab", $(this).attr('href'));
		}
		$('.group').hide();
		$(clicked_group).fadeIn();
		evt.preventDefault();
	});
	$('body').on('click', '.wpsa-browse', function (event) {
		event.preventDefault();
		var self = $(this);
		// Create the media frame.
		var file_frame = wp.media.frames.file_frame = wp.media({
			title: self.data('uploader_title'),
			button: {
				text: self.data('uploader_button_text'),
			},
			multiple: false
		});
		file_frame.on('select', function () {
			var attachment = file_frame.state().get('selection').first().toJSON();
			self.prev('.wpsa-url').val(attachment.url).trigger('change');
		});
		// Finally, open the modal
		file_frame.open();
	});

	// Plugin various options toggling
	var selected_effect = $("select[id='t4bnt_advance[ticker_effect]'] option:selected").val();

	$('.ticker_fadetime, .scroll_control, .scroll_speed, .reveal_speed').hide();
	if (selected_effect === 'slide' || selected_effect === 'fade') {$('.ticker_fadetime').show();}
	if (selected_effect === 'scroll') {$('.scroll_control, .scroll_speed').show();}
	if (selected_effect === 'ticker') {$('.reveal_speed, .ticker_fadetime').show();}

	$("select[id='t4bnt_advance[ticker_effect]']").on('change', function () {
		var effect = $(this).val();

		if (effect === 'slide' || effect === 'fade') {
			$('.scroll_control, .scroll_speed, .reveal_speed').fadeOut();
			$('.ticker_fadetime').fadeIn();
		}
		if (effect === 'ticker') {
			$('.scroll_control, .scroll_speed').fadeOut();
			$('.reveal_speed, .ticker_fadetime').fadeIn();
		}
		if (effect === 'scroll') {
			$('.ticker_fadetime, .reveal_speed').fadeOut();
			$('.scroll_control, .scroll_speed').fadeIn();
		}
	});

	var selected_tickerType = $(".ticker_type input[type='radio']:checked").val();

	$('.ticker_cat, .ticker_tag, .ticker_custom, .ticker_postno, .ticker_order, .ticker_order_by, .title_length').hide();

	if (selected_tickerType === 'category') {
		$('.ticker_cat, .ticker_postno, .ticker_order, .ticker_order_by, .title_length').show();
	}
	if (selected_tickerType === 'tag') {
		$('.ticker_tag, .ticker_postno, .ticker_order, .ticker_order_by, .title_length').show();
	}
	if (selected_tickerType === 'custom') {
		$('.ticker_custom').show();
	}

	$(".ticker_type input[type='radio']").on('change', function () {
		var tickerType = $(".ticker_type input[type='radio']:checked").val();

		if (tickerType === 'category') {
			$('.ticker_tag, .ticker_custom').fadeOut();
			$('.ticker_cat, .ticker_postno, .ticker_order, .ticker_order_by, .title_length').fadeIn();
		}
		if (tickerType === 'tag') {
			$('.ticker_cat, .ticker_custom').fadeOut();
			$('.ticker_tag, .ticker_postno, .ticker_order, .ticker_order_by, .title_length').fadeIn();
		}
		if (tickerType === 'custom') {
			$('.ticker_cat, .ticker_tag, .ticker_postno, .ticker_order, .ticker_order_by, .title_length').fadeOut();
			$('.ticker_custom').fadeIn();
		}
	});

	// Delegated tag list toggle and insertion (replaces inline onclick handlers)
	$(document).on('click', '.t4bnt-toggle-tags', function () {
		var targetId = $(this).data('target');
		if (targetId) {
			var $target = $('#' + targetId);
			$target.toggle();
		}
	});

	$(document).on('click', '.t4bnt-tag-item', function () {
		var inputId = $(this).data('input');
		var tagName = $(this).data('tag');
		if (!inputId || typeof tagName === 'undefined') {
			return;
		}
		var $input = $('#' + inputId);
		if ($input.length) {
			var currentVal = $input.val();
			var sep = currentVal !== '' ? ', ' : '';
			$input.val(currentVal + sep + tagName);
		}
	});

	$(".copy-tooltip").on('click', function () {
		var shortcode = "[t4b-ticker]"; // Define the shortcode to copy
		var $tooltip = $("#t4bntTooltip");

		var showCopied = function () {
			$tooltip.text("Copied!");
			setTimeout(function () {
				$tooltip.text("Click to Copy Shortcode!");
			}, 2000);
		};

		var fallbackCopy = function () {
			var tempInput = $("<input>");
			$("body").append(tempInput);
			tempInput.val(shortcode).trigger('select');
			document.execCommand("copy");
			tempInput.remove();
			showCopied();
		};

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(shortcode).then(showCopied).catch(fallbackCopy);
		} else {
			fallbackCopy();
		}
	});
});