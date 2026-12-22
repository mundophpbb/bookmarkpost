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

use phpbb\exception\http_exception;
use Symfony\Component\HttpFoundation\JsonResponse;

/**
 * Adds or removes the bookmark of one post.
 */
class toggle
{
	/** @var \phpbb\controller\helper */
	protected $helper;

	/** @var \phpbb\language\language */
	protected $language;

	/** @var \phpbb\request\request_interface */
	protected $request;

	/** @var \phpbb\user */
	protected $user;

	/** @var \mundophpbb\bookmarkpost\service\store */
	protected $store;

	/** @var \mundophpbb\bookmarkpost\service\gatekeeper */
	protected $gatekeeper;

	/** @var \mundophpbb\bookmarkpost\service\urls */
	protected $urls;

	/**
	 * @param \phpbb\controller\helper						$helper
	 * @param \phpbb\language\language						$language
	 * @param \phpbb\request\request_interface				$request
	 * @param \phpbb\user									$user
	 * @param \mundophpbb\bookmarkpost\service\store		$store
	 * @param \mundophpbb\bookmarkpost\service\gatekeeper	$gatekeeper
	 * @param \mundophpbb\bookmarkpost\service\urls			$urls
	 */
	public function __construct(\phpbb\controller\helper $helper, \phpbb\language\language $language, \phpbb\request\request_interface $request, \phpbb\user $user, \mundophpbb\bookmarkpost\service\store $store, \mundophpbb\bookmarkpost\service\gatekeeper $gatekeeper, \mundophpbb\bookmarkpost\service\urls $urls)
	{
		$this->helper = $helper;
		$this->language = $language;
		$this->request = $request;
		$this->user = $user;
		$this->store = $store;
		$this->gatekeeper = $gatekeeper;
		$this->urls = $urls;
	}

	/**
	 * @param string	$mode		add or remove
	 * @param int		$post_id
	 * @return \Symfony\Component\HttpFoundation\Response
	 * @throws http_exception
	 */
	public function handle($mode, $post_id)
	{
		$post_id = (int) $post_id;
		$this->language->add_lang('common', 'mundophpbb/bookmarkpost');

		if (!$this->gatekeeper->is_member())
		{
			throw new http_exception(403, 'LOGIN_REQUIRED');
		}

		// The request changes data, so it must come from a link phpBB built for this member
		if (!check_link_hash($this->request->variable('hash', ''), $this->urls->hash_name($post_id)))
		{
			throw new http_exception(403, 'FORM_INVALID');
		}

		$user_id = (int) $this->user->data['user_id'];

		if ($mode === 'add')
		{
			// Only posts the member can see may be bookmarked
			$this->gatekeeper->require_post($post_id);
			$this->store->add($user_id, $post_id);
			$marked = true;
		}
		else
		{
			// Removing one's own bookmark is always allowed, also after the post became unavailable
			$this->store->remove($user_id, array($post_id));
			$marked = false;
		}

		$text = $this->language->lang($marked ? 'BOOKMARKPOST_ADDED' : 'BOOKMARKPOST_REMOVED');

		if ($this->request->is_ajax())
		{
			return new JsonResponse(array(
				'MESSAGE_TITLE'	=> $this->language->lang('INFORMATION'),
				'MESSAGE_TEXT'	=> $text,
				'REFRESH_DATA'	=> array('time' => 3),
				'bookmarkpost'	=> array(
					'marked'	=> $marked,
					'url'		=> $this->urls->toggle($post_id, !$marked, false),
					'label'		=> $this->language->lang($marked ? 'BOOKMARKPOST_UNMARK' : 'BOOKMARKPOST_MARK'),
				),
			));
		}

		$text .= '<br /><br />' . $this->language->lang('BOOKMARKPOST_BACK_TO_POST', '<a href="' . $this->urls->post($post_id) . '">', '</a>');
		$text .= '<br /><br />' . $this->language->lang('BOOKMARKPOST_GO_TO_LIST', '<a href="' . $this->urls->ucp_list() . '">', '</a>');

		return $this->helper->message($text);
	}
}
