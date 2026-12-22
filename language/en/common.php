<?php
/**
 *
 * Bookmark Post. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Mundo phpBB <https://mundophpbb.com.br>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(
	'BOOKMARKPOST_MARK'		=> 'Bookmark this post',
	'BOOKMARKPOST_UNMARK'	=> 'Remove the bookmark from this post',
	'BOOKMARKPOST_ADDED'	=> 'The post was added to your post bookmarks.',
	'BOOKMARKPOST_REMOVED'	=> 'The post was removed from your post bookmarks.',

	'BOOKMARKPOST_POST_NOT_FOUND'	=> 'The requested post does not exist.',
	'BOOKMARKPOST_BACK_TO_POST'		=> '%sReturn to the post%s',
	'BOOKMARKPOST_GO_TO_LIST'		=> '%sView your post bookmarks%s',

	'BOOKMARKPOST_IN_TOPIC'	=> array(
		1	=> 'You bookmarked %d post in this topic',
		2	=> 'You bookmarked %d posts in this topic',
	),
	'BOOKMARKPOST_IN_FORUM'	=> array(
		1	=> 'You bookmarked %d post in this forum',
		2	=> 'You bookmarked %d posts in this forum',
	),
));
