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
	'BOOKMARKPOST_LIST_EXPLAIN'	=> 'These are the posts you bookmarked, most recently bookmarked first. To remove bookmarks, tick them and use the button below the list.',
	'BOOKMARKPOST_LIST_EMPTY'	=> 'You have not bookmarked any posts yet. Use the star on a post to bookmark it.',
	'BOOKMARKPOST_TOTAL'		=> array(
		1	=> '%d bookmarked post',
		2	=> '%d bookmarked posts',
	),
	'BOOKMARKPOST_IN_TOPIC_FORUM'	=> 'in %1$s, %2$s',
	'BOOKMARKPOST_MARKED_ON'		=> 'Bookmarked on %s',

	'BOOKMARKPOST_REMOVE_MARKED'	=> 'Remove ticked bookmarks',
	'BOOKMARKPOST_NONE_MARKED'		=> 'You did not tick any post bookmark.',
	'BOOKMARKPOST_REMOVE_MARKED_CONFIRM'	=> array(
		1	=> 'Do you really want to remove %d post bookmark?',
		2	=> 'Do you really want to remove %d post bookmarks?',
	),
	'BOOKMARKPOST_REMOVED_MARKED'	=> array(
		1	=> '%d post bookmark was removed.',
		2	=> '%d post bookmarks were removed.',
	),
	'BOOKMARKPOST_BACK_TO_LIST'		=> '%sReturn to your post bookmarks%s',
));
