<?php
/**
 *
 * Bookmark Post. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Mundo phpBB <https://mundophpbb.com.br>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace mundophpbb\bookmarkpost\ucp;

class bookmarks_info
{
	/**
	 * @return array
	 */
	public function module()
	{
		return array(
			'filename'	=> '\mundophpbb\bookmarkpost\ucp\bookmarks_module',
			'title'		=> 'UCP_BOOKMARKPOST',
			'modes'		=> array(
				'list'	=> array(
					'title'	=> 'UCP_BOOKMARKPOST',
					'auth'	=> 'ext_mundophpbb/bookmarkpost',
					'cat'	=> array('UCP_MAIN'),
				),
			),
		);
	}
}
