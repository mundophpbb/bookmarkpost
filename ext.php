<?php
/**
 *
 * Bookmark Post. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Mundo phpBB <https://mundophpbb.com.br>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace mundophpbb\bookmarkpost;

class ext extends \phpbb\extension\base
{
	/**
	 * The extension needs phpBB 3.3.0 or later (and therefore PHP 7.1.3 or later).
	 *
	 * @return bool
	 */
	public function is_enableable()
	{
		return phpbb_version_compare(PHPBB_VERSION, '3.3.0', '>=') && phpbb_version_compare(PHPBB_VERSION, '4.0.0-dev', '<');
	}
}
