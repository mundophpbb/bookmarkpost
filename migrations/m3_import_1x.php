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

/**
 * Boards that used Bookmark Post 1.x keep their bookmarks: the rows of the
 * 1.x table are copied to the new table and the 1.x UCP page, whose code no
 * longer exists, is removed. The 1.x table itself is left untouched.
 */
class m3_import_1x extends \phpbb\db\migration\migration
{
	/**
	 * @return array
	 */
	public static function depends_on()
	{
		return array('\mundophpbb\bookmarkpost\migrations\m2_ucp_module');
	}

	/**
	 * @return array
	 */
	public function update_data()
	{
		return array(
			array('custom', array(array($this, 'copy_1x_bookmarks'))),
			array('if', array(
				array('module.exists', array('ucp', 'UCP_MAIN', 'UCP_POST_BOOKMARKS_TITLE')),
				array('module.remove', array('ucp', 'UCP_MAIN', 'UCP_POST_BOOKMARKS_TITLE')),
			)),
		);
	}

	/**
	 * @return void
	 */
	public function copy_1x_bookmarks()
	{
		$old_table = $this->table_prefix . 'post_bookmarks';
		$new_table = $this->table_prefix . 'bookmarkpost_marks';

		if (!$this->db_tools->sql_table_exists($old_table)
			|| !$this->db_tools->sql_column_exists($old_table, 'post_id')
			|| !$this->db_tools->sql_column_exists($old_table, 'user_id'))
		{
			return;
		}

		$known = array();
		$sql = 'SELECT user_id, post_id
			FROM ' . $new_table;
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$known[(int) $row['user_id'] . ':' . (int) $row['post_id']] = true;
		}
		$this->db->sql_freeresult($result);

		$rows = array();
		$now = time();
		$sql = 'SELECT user_id, post_id
			FROM ' . $old_table;
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$key = (int) $row['user_id'] . ':' . (int) $row['post_id'];
			if (!isset($known[$key]))
			{
				$known[$key] = true;
				$rows[] = array(
					'user_id'	=> (int) $row['user_id'],
					'post_id'	=> (int) $row['post_id'],
					'mark_time'	=> $now,
				);
			}
		}
		$this->db->sql_freeresult($result);

		foreach (array_chunk($rows, 500) as $chunk)
		{
			$this->db->sql_multi_insert($new_table, $chunk);
		}
	}
}
