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
 * Builds the links used by the extension.
 */
class urls
{
	/** @var \phpbb\controller\helper */
	protected $helper;

	/** @var string */
	protected $root_path;

	/** @var string */
	protected $php_ext;

	/**
	 * @param \phpbb\controller\helper	$helper
	 * @param string					$root_path
	 * @param string					$php_ext
	 */
	public function __construct(\phpbb\controller\helper $helper, $root_path, $php_ext)
	{
		$this->helper = $helper;
		$this->root_path = $root_path;
		$this->php_ext = $php_ext;
	}

	/**
	 * Name of the link hash of one post. The hash itself also depends on the
	 * member, so a link built for one member does nothing for another.
	 *
	 * @param int	$post_id
	 * @return string
	 */
	public function hash_name($post_id)
	{
		return 'mundophpbb_bookmarkpost_' . (int) $post_id;
	}

	/**
	 * Link that adds or removes the bookmark of a post.
	 *
	 * @param int	$post_id
	 * @param bool	$add		True for the link that adds the bookmark
	 * @param bool	$html		True when the link goes into HTML (&amp;), false for JSON
	 * @return string
	 */
	public function toggle($post_id, $add, $html = true)
	{
		return $this->helper->route('mundophpbb_bookmarkpost_toggle', array(
			'mode'		=> $add ? 'add' : 'remove',
			'post_id'	=> (int) $post_id,
			'hash'		=> generate_link_hash($this->hash_name($post_id)),
		), $html);
	}

	/**
	 * Link to a post inside its topic.
	 *
	 * @param int	$post_id
	 * @return string
	 */
	public function post($post_id)
	{
		return append_sid($this->root_path . 'viewtopic.' . $this->php_ext, 'p=' . (int) $post_id) . '#p' . (int) $post_id;
	}

	/**
	 * Link to a forum.
	 *
	 * @param int	$forum_id
	 * @return string
	 */
	public function forum($forum_id)
	{
		return append_sid($this->root_path . 'viewforum.' . $this->php_ext, 'f=' . (int) $forum_id);
	}

	/**
	 * Link to the member's list of bookmarked posts in the UCP.
	 *
	 * @return string
	 */
	public function ucp_list()
	{
		return append_sid($this->root_path . 'ucp.' . $this->php_ext, 'i=-mundophpbb-bookmarkpost-ucp-bookmarks_module&amp;mode=list');
	}
}
