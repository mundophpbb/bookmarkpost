<?php
/**
 *
 * Bookmark Post. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Mundo phpBB <https://mundophpbb.com.br>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace mundophpbb\bookmarkpost\migrations;

class m2_ucp_module extends \phpbb\db\migration\migration
{
	/**
	 * @return array
	 */
	public static function depends_on()
	{
		return array('\mundophpbb\bookmarkpost\migrations\m1_schema');
	}

	/**
	 * @return array
	 */
	public function update_data()
	{
		return array(
			array('module.add', array(
				'ucp',
				'UCP_MAIN',
				array(
					'module_basename'	=> '\mundophpbb\bookmarkpost\ucp\bookmarks_module',
					'modes'				=> array('list'),
				),
			)),
		);
	}
}
