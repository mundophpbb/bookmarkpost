<?php
/**
 *
 * Bookmark Post. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Mundo phpBB <https://mundophpbb.com.br>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace mundophpbb\bookmarkpost\service;

/**
 * Reads and writes the post bookmarks table.
 */
class store
{
	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var string */
	protected $marks_table;

	/** @var string */
	protected $posts_table;

	/** @var string */
	protected $forums_table;

	/**
	 * @param \phpbb\db\driver\driver_interface	$db
	 * @param string							$marks_table
	 * @param string							$posts_table
	 * @param string							$forums_table
	 */
	public function __construct(\phpbb\db\driver\driver_interface $db, $marks_table, $posts_table, $forums_table)
	{
		$this->db = $db;
		$this->marks_table = $marks_table;
		$this->posts_table = $posts_table;
		$this->forums_table = $forums_table;
	}

	/**
	 * Name of the bookmarks table, for callers that build their own queries.
	 *
	 * @return string
	 */
	public function table()
	{
		return $this->marks_table;
	}

	/**
	 * Is this post bookmarked by this member?
	 *
	 * @param int	$user_id
	 * @param int	$post_id
	 * @return bool
	 */
	public function has($user_id, $post_id)
	{
		return count($this->among($user_id, array($post_id))) > 0;
	}

	/**
	 * Which of the given posts has this member bookmarked?
	 *
	 * @param int	$user_id
	 * @param array	$post_ids
	 * @return array	Post ids
	 */
	public function among($user_id, array $post_ids)
	{
		$post_ids = array_map('intval', $post_ids);
		if (!$post_ids)
		{
			return array();
		}

		$found = array();
		$sql = 'SELECT post_id
			FROM ' . $this->marks_table . '
			WHERE user_id = ' . (int) $user_id . '
				AND ' . $this->db->sql_in_set('post_id', $post_ids);
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$found[] = (int) $row['post_id'];
		}
		$this->db->sql_freeresult($result);

		return $found;
	}

	/**
	 * Bookmark a post. Doing it twice is harmless.
	 *
	 * @param int	$user_id
	 * @param int	$post_id
	 * @return void
	 */
	public function add($user_id, $post_id)
	{
		if ($this->has($user_id, $post_id))
		{
			return;
		}

		$sql = 'INSERT INTO ' . $this->marks_table . ' ' . $this->db->sql_build_array('INSERT', array(
			'user_id'	=> (int) $user_id,
			'post_id'	=> (int) $post_id,
			'mark_time'	=> time(),
		));

		// Two requests for the same post can arrive together (double click):
		// the primary key refuses the second row, and that is the wanted result.
		$this->db->sql_return_on_error(true);
		$this->db->sql_query($sql);
		$this->db->sql_return_on_error(false);
	}

	/**
	 * Remove bookmarks of one member.
	 *
	 * @param int	$user_id
	 * @param array	$post_ids
	 * @return void
	 */
	public function remove($user_id, array $post_ids)
	{
		$post_ids = array_map('intval', $post_ids);
		if (!$post_ids)
		{
			return;
		}

		$sql = 'DELETE FROM ' . $this->marks_table . '
			WHERE user_id = ' . (int) $user_id . '
				AND ' . $this->db->sql_in_set('post_id', $post_ids);
		$this->db->sql_query($sql);
	}

	/**
	 * Remove every bookmark that belongs to the given members.
	 *
	 * @param array	$user_ids
	 * @return void
	 */
	public function forget_users(array $user_ids)
	{
		$user_ids = array_map('intval', $user_ids);
		if ($user_ids)
		{
			$this->db->sql_query('DELETE FROM ' . $this->marks_table . ' WHERE ' . $this->db->sql_in_set('user_id', $user_ids));
		}
	}

	/**
	 * Remove every bookmark that points to the given posts.
	 *
	 * @param array	$post_ids
	 * @return void
	 */
	public function forget_posts(array $post_ids)
	{
		$post_ids = array_map('intval', $post_ids);
		if ($post_ids)
		{
			$this->db->sql_query('DELETE FROM ' . $this->marks_table . ' WHERE ' . $this->db->sql_in_set('post_id', $post_ids));
		}
	}

	/**
	 * Number of approved posts this member has bookmarked in each of the given topics.
	 *
	 * @param int	$user_id
	 * @param array	$topic_ids
	 * @return array	topic id => number of bookmarked posts
	 */
	public function totals_for_topics($user_id, array $topic_ids)
	{
		$topic_ids = array_map('intval', $topic_ids);
		if (!$topic_ids)
		{
			return array();
		}

		$totals = array();
		$sql = 'SELECT p.topic_id, COUNT(m.post_id) AS total
			FROM ' . $this->marks_table . ' m, ' . $this->posts_table . ' p
			WHERE m.user_id = ' . (int) $user_id . '
				AND p.post_id = m.post_id
				AND p.post_visibility = ' . ITEM_APPROVED . '
				AND ' . $this->db->sql_in_set('p.topic_id', $topic_ids) . '
			GROUP BY p.topic_id';
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$totals[(int) $row['topic_id']] = (int) $row['total'];
		}
		$this->db->sql_freeresult($result);

		return $totals;
	}

	/**
	 * Number of approved posts this member has bookmarked in each forum.
	 *
	 * @param int	$user_id
	 * @return array	forum id => array('left_id' => position in the forum tree, 'total' => number of bookmarked posts)
	 */
	public function totals_for_forums($user_id)
	{
		$totals = array();
		$sql = 'SELECT f.forum_id, f.left_id, COUNT(m.post_id) AS total
			FROM ' . $this->marks_table . ' m, ' . $this->posts_table . ' p, ' . $this->forums_table . ' f
			WHERE m.user_id = ' . (int) $user_id . '
				AND p.post_id = m.post_id
				AND p.post_visibility = ' . ITEM_APPROVED . '
				AND f.forum_id = p.forum_id
			GROUP BY f.forum_id, f.left_id';
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$totals[(int) $row['forum_id']] = array(
				'left_id'	=> (int) $row['left_id'],
				'total'		=> (int) $row['total'],
			);
		}
		$this->db->sql_freeresult($result);

		return $totals;
	}
}
