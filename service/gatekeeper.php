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

use phpbb\exception\http_exception;

/**
 * Decides which posts and forums the current member is allowed to see,
 * with the same rules phpBB applies before it shows a post.
 */
class gatekeeper
{
	/** @var \phpbb\auth\auth */
	protected $auth;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\user */
	protected $user;

	/** @var \phpbb\content_visibility */
	protected $content_visibility;

	/** @var string */
	protected $posts_table;

	/** @var string */
	protected $forums_table;

	/** @var string */
	protected $forums_access_table;

	/** @var array|null	Cached result of open_forum_ids() */
	protected $open_forums;

	/**
	 * @param \phpbb\auth\auth					$auth
	 * @param \phpbb\db\driver\driver_interface	$db
	 * @param \phpbb\user						$user
	 * @param \phpbb\content_visibility			$content_visibility
	 * @param string							$posts_table
	 * @param string							$forums_table
	 * @param string							$forums_access_table
	 */
	public function __construct(\phpbb\auth\auth $auth, \phpbb\db\driver\driver_interface $db, \phpbb\user $user, \phpbb\content_visibility $content_visibility, $posts_table, $forums_table, $forums_access_table)
	{
		$this->auth = $auth;
		$this->db = $db;
		$this->user = $user;
		$this->content_visibility = $content_visibility;
		$this->posts_table = $posts_table;
		$this->forums_table = $forums_table;
		$this->forums_access_table = $forums_access_table;
	}

	/**
	 * Only registered members own bookmarks. Guests and search engine
	 * sessions (which run under a bot account) are not registered.
	 *
	 * @return bool
	 */
	public function is_member()
	{
		return !empty($this->user->data['is_registered']) && empty($this->user->data['is_bot']);
	}

	/**
	 * Forums the member may read and, when a forum has a password,
	 * has unlocked in the current session.
	 *
	 * @return array	Forum ids
	 */
	public function open_forum_ids()
	{
		if ($this->open_forums !== null)
		{
			return $this->open_forums;
		}

		$readable = array_map('intval', array_keys($this->auth->acl_getf('f_read', true)));

		$locked = array();
		$sql = 'SELECT f.forum_id, f.forum_password, fa.user_id
			FROM ' . $this->forums_table . ' f
			LEFT JOIN ' . $this->forums_access_table . " fa
				ON (fa.forum_id = f.forum_id
					AND fa.session_id = '" . $this->db->sql_escape($this->user->session_id) . "')";
		$result = $this->db->sql_query($sql);
		while ($row = $this->db->sql_fetchrow($result))
		{
			if ($row['forum_password'] && $row['user_id'] != $this->user->data['user_id'])
			{
				$locked[] = (int) $row['forum_id'];
			}
		}
		$this->db->sql_freeresult($result);

		$this->open_forums = array_values(array_diff($readable, $locked));

		return $this->open_forums;
	}

	/**
	 * SQL condition that limits a posts query to what the member may see.
	 *
	 * @param string	$alias	Alias of the posts table, with the dot
	 * @return string
	 */
	public function visible_posts_sql($alias)
	{
		return $this->content_visibility->get_forums_visibility_sql('post', $this->open_forum_ids(), $alias);
	}

	/**
	 * Find a post the member is allowed to see.
	 *
	 * @param int	$post_id
	 * @return array	post_id, topic_id and forum_id of the post
	 * @throws http_exception	404 when the post does not exist for this member, 403 when the forum is closed to them
	 */
	public function require_post($post_id)
	{
		$sql = 'SELECT post_id, topic_id, forum_id, poster_id, post_visibility
			FROM ' . $this->posts_table . '
			WHERE post_id = ' . (int) $post_id;
		$result = $this->db->sql_query($sql);
		$post = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$post)
		{
			throw new http_exception(404, 'BOOKMARKPOST_POST_NOT_FOUND');
		}

		if (!in_array((int) $post['forum_id'], $this->open_forum_ids(), true))
		{
			throw new http_exception(403, 'SORRY_AUTH_READ');
		}

		// A post waiting for approval or a soft deleted post does not exist
		// for members who cannot see it in the topic
		if (!$this->content_visibility->is_visible('post', (int) $post['forum_id'], $post))
		{
			throw new http_exception(404, 'BOOKMARKPOST_POST_NOT_FOUND');
		}

		return array(
			'post_id'	=> (int) $post['post_id'],
			'topic_id'	=> (int) $post['topic_id'],
			'forum_id'	=> (int) $post['forum_id'],
		);
	}
}
