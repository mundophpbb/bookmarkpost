/**
 * Bookmark Post. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Mundo phpBB <https://mundophpbb.com.br>
 * @license GNU General Public License, version 2 (GPL-2.0)
 */

(function($) {

'use strict';

/**
 * After the server answered a click on the star of a post: point the
 * button to the opposite action and swap its icon and label.
 */
phpbb.addAjaxCallback('mundophpbb_bookmarkpost.toggle', function(response) {
	var state = response.bookmarkpost;

	if (!state) {
		return;
	}

	var $button = $(this);

	$button
		.attr('href', state.url)
		.attr('title', state.label)
		.toggleClass('bookmarkpost-on', state.marked);
	$button.find('.icon')
		.toggleClass('fa-star', state.marked)
		.toggleClass('fa-star-o', !state.marked);
	$button.find('.sr-only').text(state.label);
});

})(jQuery);
