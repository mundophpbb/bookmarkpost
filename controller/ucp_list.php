<?php
/**
 *
 * Bookmark Post. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Mundo phpBB <https://mundophpbb.com.br>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace mundophpbb\bookmarkpost\controller;

/**
 * The "Post bookmarks" page of the User Control Panel.
 */
class ucp_list
{
	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\language\language */
	protected $language;

	/** @var \phpbb\pagination */
	protected $pagination;

	/** @var \phpbb\request\request_interface */
	protected $request;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var \mundophpbb\bookmarkpost\service\store */
	protected $store;

	/** @var \mundophpbb\bookmarkpost\service\gatekeeper */
	protected $gatekeeper;

	/** @var \mundophpbb\bookmarkpost\service\urls */
	protected $urls;

	/**
	 * @param \phpbb\config\config							$config
	 * @param \phpbb\db\driver\driver_interface				$db
	 * @param \phpbb\language\language						$language
	 * @param \phpbb\pagination								$pagination
	 * @param \phpbb\request\request_interface				$request
	 * @param \phpbb\template\template						$template
	 * @param \phpbb\user									$user
	 * @param \mundophpbb\bookmarkpost\service\store		$store
	 * @param \mundophpbb\bookmarkpost\service\gatekeeper	$gatekeeper
	 * @param \mundophpbb\bookmarkpost\service\urls			$urls
	 */
	public function __construct(\phpbb\config\config $config, \phpbb\db\driver\driver_interface $db, \phpbb\language\language $language, \phpbb\pagination $pagination, \phpbb\request\request_interface $request, \phpbb\template\template $template, \phpbb\user $user, \mundophpbb\bookmarkpost\service\store $store, \mundophpbb\bookmarkpost\service\gatekeeper $gatekeeper, \mundophpbb\bookmarkpost\service\urls $urls)
	{
		$this->config = $config;
		$this->db = $db;
		$this->language = $language;
		$this->pagination = $pagination;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->store = $store;
		$this->gatekeeper = $gatekeeper;
		$this->urls = $urls;
	}

	/**
	 * @param string	$u_action	Address of the UCP page
	 * @return void
	 */
	public function display($u_action)
	{
		$this->language->add_lang('ucp_list', 'mundophpbb/bookmarkpost');

		$user_id = (int) $this->user->data['user_id'];

		if ($this->request->is_set_post('bookmarkpost_remove'))
		{
			$this->remove_marked($user_id, $u_action);
		}

		$per_page = max(1, (int) $this->config['topics_per_page']);
		$sql_ary = array(
			'FROM'	=> array(
				$this->store->table()	=> 'm',
				POSTS_TABLE				=> 'p',
				TOPICS_TABLE			=> 't',
				FORUMS_TABLE			=> 'f',
			),
			'WHERE'	=> 'm.user_id = ' . (int) $user_id . '
				AND p.post_id = m.post_id
				AND t.topic_id = p.topic_id
				AND f.forum_id = p.forum_id
				AND ' . $this->gatekeeper->visible_posts_sql('p.'),
		);

		$sql = $this->db->sql_build_query('SELECT', array_merge($sql_ary, array('SELECT' => 'COUNT(m.post_id) AS total')));
		$result = $this->db->sql_query($sql);
		$total = (int) $this->db->sql_fetchfield('total');
		$this->db->sql_freeresult($result);

		$start = $this->pagination->validate_start($this->request->variable('start', 0), $per_page, $total);

		$sql = $this->db->sql_build_query('SELECT', array_merge($sql_ary, array(
			'SELECT'	=> 'm.mark_time, p.post_id, p.post_subject, p.post_time, p.poster_id, p.post_username,
				t.topic_title, f.forum_id, f.forum_name, u.username, u.user_colour',
			'LEFT_JOIN'	=> array(
				array(
					'FROM'	=> array(USERS_TABLE => 'u'),
					'ON'	=> 'u.user_id = p.poster_id',
				),
			),
			'ORDER_BY'	=> 'm.mark_time DESC, m.post_id DESC',
		)));
		$result = $this->db->sql_query_limit($sql, $per_page, $start);
		while ($row = $this->db->sql_fetchrow($result))
		{
			$subject = ($row['post_subject'] !== '') ? $row['post_subject'] : $row['topic_title'];

			$this->template->assign_block_vars('bookmarkpost', array(
				'POST_ID'		=> (int) $row['post_id'],
				'SUBJECT'		=> censor_text($subject),
				'TOPIC_TITLE'	=> censor_text($row['topic_title']),
				'FORUM_NAME'	=> $row['forum_name'],
				'AUTHOR'		=> get_username_string('full', $row['poster_id'], (string) $row['username'], (string) $row['user_colour'], $row['post_username']),
				'POST_TIME'		=> $this->user->format_date($row['post_time']),
				'MARK_TIME'		=> $this->user->format_date($row['mark_time']),
				'U_POST'		=> $this->urls->post($row['post_id']),
				'U_FORUM'		=> $this->urls->forum($row['forum_id']),
			));
		}
		$this->db->sql_freeresult($result);

		$this->pagination->generate_template_pagination($u_action, 'pagination', 'start', $total, $per_page, $start);

		$this->template->assign_vars(array(
			'BOOKMARKPOST_TOTAL'	=> $this->language->lang('BOOKMARKPOST_TOTAL', $total),
			'S_BOOKMARKPOST_ACTION'	=> $u_action,
		));
	}

	/**
	 * Remove the bookmarks ticked in the list, after the member confirmed.
	 *
	 * @param int		$user_id
	 * @param string	$u_action
	 * @return void
	 */
	protected function remove_marked($user_id, $u_action)
	{
		$post_ids = array_unique(array_map('intval', $this->request->variable('mark', array(0))));
		$back = '<br /><br />' . $this->language->lang('BOOKMARKPOST_BACK_TO_LIST', '<a href="' . $u_action . '">', '</a>');

		if (!$post_ids)
		{
			trigger_error($this->language->lang('BOOKMARKPOST_NONE_MARKED') . $back, E_USER_WARNING);
		}

		if (confirm_box(true))
		{
			$this->store->remove($user_id, $post_ids);

			meta_refresh(3, $u_action);
			trigger_error($this->language->lang('BOOKMARKPOST_REMOVED_MARKED', count($post_ids)) . $back);
		}

		confirm_box(false, $this->language->lang('BOOKMARKPOST_REMOVE_MARKED_CONFIRM', count($post_ids)), build_hidden_fields(array(
			'bookmarkpost_remove'	=> 1,
			'mark'					=> $post_ids,
		)));
	}
}
