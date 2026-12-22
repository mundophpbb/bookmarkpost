<?php
/**
 *
 * Bookmark Post. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Mundo phpBB <https://mundophpbb.com.br>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace mundophpbb\bookmarkpost\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Shows the bookmark button on posts and the indicators on the forum and
 * topic lists, and keeps the bookmarks table clean.
 */
class listener implements EventSubscriberInterface
{
	/** @var \phpbb\language\language */
	protected $language;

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

	/** @var array	Bookmarked posts of the topic page being built (post id => true) */
	protected $page_marks = array();

	/** @var array	Bookmark totals of the topics being listed (topic id => total) */
	protected $topic_totals = array();

	/** @var array|null	Bookmark totals per forum, loaded on first use */
	protected $forum_totals;

	/**
	 * @param \phpbb\language\language						$language
	 * @param \phpbb\template\template						$template
	 * @param \phpbb\user									$user
	 * @param \mundophpbb\bookmarkpost\service\store		$store
	 * @param \mundophpbb\bookmarkpost\service\gatekeeper	$gatekeeper
	 * @param \mundophpbb\bookmarkpost\service\urls			$urls
	 */
	public function __construct(\phpbb\language\language $language, \phpbb\template\template $template, \phpbb\user $user, \mundophpbb\bookmarkpost\service\store $store, \mundophpbb\bookmarkpost\service\gatekeeper $gatekeeper, \mundophpbb\bookmarkpost\service\urls $urls)
	{
		$this->language = $language;
		$this->template = $template;
		$this->user = $user;
		$this->store = $store;
		$this->gatekeeper = $gatekeeper;
		$this->urls = $urls;
	}

	/**
	 * @return array
	 */
	public static function getSubscribedEvents()
	{
		return array(
			'core.viewtopic_modify_post_data'			=> 'load_page_marks',
			'core.viewtopic_modify_post_row'			=> 'add_post_button',
			'core.viewforum_modify_topics_data'			=> 'load_topic_totals',
			'core.viewforum_modify_topicrow'			=> 'add_topic_indicator',
			'core.display_forums_modify_template_vars'	=> 'add_forum_indicator',
			'core.delete_posts_after'					=> 'forget_deleted_posts',
			'core.delete_user_after'					=> 'forget_deleted_users',
		);
	}

	/**
	 * One query per topic page: which of its posts has the member bookmarked?
	 *
	 * @param \phpbb\event\data	$event
	 * @return void
	 */
	public function load_page_marks($event)
	{
		if (!$this->gatekeeper->is_member())
		{
			return;
		}

		$this->language->add_lang('common', 'mundophpbb/bookmarkpost');
		$this->page_marks = array_fill_keys($this->store->among($this->user->data['user_id'], (array) $event['post_list']), true);
		$this->template->assign_var('S_BOOKMARKPOST', true);
	}

	/**
	 * @param \phpbb\event\data	$event
	 * @return void
	 */
	public function add_post_button($event)
	{
		if (!$this->gatekeeper->is_member())
		{
			return;
		}

		$post_id = (int) $event['row']['post_id'];
		$marked = isset($this->page_marks[$post_id]);

		$event['post_row'] = array_merge($event['post_row'], array(
			'S_BOOKMARKPOST_MARKED'	=> $marked,
			'U_BOOKMARKPOST_TOGGLE'	=> $this->urls->toggle($post_id, !$marked),
		));
	}

	/**
	 * One query per forum page: how many posts has the member bookmarked in each listed topic?
	 *
	 * @param \phpbb\event\data	$event
	 * @return void
	 */
	public function load_topic_totals($event)
	{
		if (!$this->gatekeeper->is_member())
		{
			return;
		}

		$this->language->add_lang('common', 'mundophpbb/bookmarkpost');
		$this->topic_totals = $this->store->totals_for_topics($this->user->data['user_id'], (array) $event['topic_list']);
	}

	/**
	 * @param \phpbb\event\data	$event
	 * @return void
	 */
	public function add_topic_indicator($event)
	{
		$topic_id = (int) $event['row']['topic_id'];

		if (!empty($this->topic_totals[$topic_id]))
		{
			$event['topic_row'] = array_merge($event['topic_row'], array(
				'BOOKMARKPOST_TOTAL'	=> $this->language->lang('BOOKMARKPOST_IN_TOPIC', $this->topic_totals[$topic_id]),
			));
		}
	}

	/**
	 * A forum row also stands for the subforums below it, so its total
	 * includes every open forum inside its branch of the forum tree.
	 *
	 * @param \phpbb\event\data	$event
	 * @return void
	 */
	public function add_forum_indicator($event)
	{
		if (!$this->gatekeeper->is_member())
		{
			return;
		}

		if ($this->forum_totals === null)
		{
			$this->language->add_lang('common', 'mundophpbb/bookmarkpost');
			$this->forum_totals = array_intersect_key(
				$this->store->totals_for_forums($this->user->data['user_id']),
				array_flip($this->gatekeeper->open_forum_ids())
			);
		}

		if (!$this->forum_totals || !isset($event['row']['left_id'], $event['row']['right_id']))
		{
			return;
		}

		$total = 0;
		foreach ($this->forum_totals as $forum)
		{
			if ($forum['left_id'] >= $event['row']['left_id'] && $forum['left_id'] <= $event['row']['right_id'])
			{
				$total += $forum['total'];
			}
		}

		if ($total)
		{
			$event['forum_row'] = array_merge($event['forum_row'], array(
				'BOOKMARKPOST_TOTAL'	=> $this->language->lang('BOOKMARKPOST_IN_FORUM', $total),
			));
		}
	}

	/**
	 * @param \phpbb\event\data	$event
	 * @return void
	 */
	public function forget_deleted_posts($event)
	{
		$this->store->forget_posts((array) $event['post_ids']);
	}

	/**
	 * @param \phpbb\event\data	$event
	 * @return void
	 */
	public function forget_deleted_users($event)
	{
		$this->store->forget_users((array) $event['user_ids']);
	}
}
