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

class m1_schema extends \phpbb\db\migration\migration
{
	/**
	 * @return bool
	 */
	public function effectively_installed()
	{
		return $this->db_tools->sql_table_exists($this->table_prefix . 'bookmarkpost_marks');
	}

	/**
	 * @return array
	 */
	public static function depends_on()
	{
		return array('\phpbb\db\migration\data\v330\v330');
	}

	/**
	 * @return array
	 */
	public function update_schema()
	{
		return array(
			'add_tables'	=> array(
				$this->table_prefix . 'bookmarkpost_marks'	=> array(
					'COLUMNS'		=> array(
						'user_id'	=> array('UINT', 0),
						'post_id'	=> array('UINT', 0),
						'mark_time'	=> array('TIMESTAMP', 0),
					),
					'PRIMARY_KEY'	=> array('user_id', 'post_id'),
					'KEYS'			=> array(
						'post_id'	=> array('INDEX', 'post_id'),
					),
				),
			),
		);
	}

	/**
	 * @return array
	 */
	public function revert_schema()
	{
		return array(
			'drop_tables'	=> array(
				$this->table_prefix . 'bookmarkpost_marks',
			),
		);
	}
}
