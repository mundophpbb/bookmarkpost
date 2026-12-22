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
	'BOOKMARKPOST_LIST_EXPLAIN'	=> 'Estas são as mensagens que você favoritou, das mais recentes para as mais antigas. Para retirar favoritos, marque-os e use o botão abaixo da lista.',
	'BOOKMARKPOST_LIST_EMPTY'	=> 'Você ainda não favoritou nenhuma mensagem. Use a estrela de uma mensagem para favoritá-la.',
	'BOOKMARKPOST_TOTAL'		=> array(
		1	=> '%d mensagem favorita',
		2	=> '%d mensagens favoritas',
	),
	'BOOKMARKPOST_IN_TOPIC_FORUM'	=> 'em %1$s, %2$s',
	'BOOKMARKPOST_MARKED_ON'		=> 'Favoritada em %s',

	'BOOKMARKPOST_REMOVE_MARKED'	=> 'Retirar os favoritos marcados',
	'BOOKMARKPOST_NONE_MARKED'		=> 'Você não marcou nenhuma mensagem favorita.',
	'BOOKMARKPOST_REMOVE_MARKED_CONFIRM'	=> array(
		1	=> 'Deseja mesmo retirar %d mensagem dos favoritos?',
		2	=> 'Deseja mesmo retirar %d mensagens dos favoritos?',
	),
	'BOOKMARKPOST_REMOVED_MARKED'	=> array(
		1	=> '%d mensagem foi retirada dos favoritos.',
		2	=> '%d mensagens foram retiradas dos favoritos.',
	),
	'BOOKMARKPOST_BACK_TO_LIST'		=> '%sVoltar às suas mensagens favoritas%s',
));
