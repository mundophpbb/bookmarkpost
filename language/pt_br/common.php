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
	'BOOKMARKPOST_MARK'		=> 'Favoritar esta mensagem',
	'BOOKMARKPOST_UNMARK'	=> 'Tirar esta mensagem dos favoritos',
	'BOOKMARKPOST_ADDED'	=> 'A mensagem foi adicionada às suas mensagens favoritas.',
	'BOOKMARKPOST_REMOVED'	=> 'A mensagem foi retirada das suas mensagens favoritas.',

	'BOOKMARKPOST_POST_NOT_FOUND'	=> 'A mensagem solicitada não existe.',
	'BOOKMARKPOST_BACK_TO_POST'		=> '%sVoltar à mensagem%s',
	'BOOKMARKPOST_GO_TO_LIST'		=> '%sVer suas mensagens favoritas%s',

	'BOOKMARKPOST_IN_TOPIC'	=> array(
		1	=> 'Você favoritou %d mensagem neste tópico',
		2	=> 'Você favoritou %d mensagens neste tópico',
	),
	'BOOKMARKPOST_IN_FORUM'	=> array(
		1	=> 'Você favoritou %d mensagem neste fórum',
		2	=> 'Você favoritou %d mensagens neste fórum',
	),
));
