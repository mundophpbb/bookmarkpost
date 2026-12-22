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

class bookmarks_module
{
	/** @var string */
	public $u_action;

	/** @var string */
	public $tpl_name;

	/** @var string */
	public $page_title;

	/**
	 * @param string	$id
	 * @param string	$mode
	 * @return void
	 */
	public function main($id, $mode)
	{
		global $phpbb_container;

		$this->tpl_name = '@mundophpbb_bookmarkpost/ucp_bookmarkpost_list';
		$this->page_title = 'UCP_BOOKMARKPOST';

		$phpbb_container->get('mundophpbb.bookmarkpost.controller.ucp_list')->display($this->u_action);
	}
}
