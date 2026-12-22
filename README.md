# Bookmark Post

A phpBB 3.3 extension that lets members bookmark individual posts.

- A star button on every post adds or removes the bookmark (with or without JavaScript).
- User Control Panel > Overview > Post bookmarks lists the bookmarked posts, most recent first, and removes the ticked ones.
- A star on the forum list and on the topic list shows where the member has bookmarked posts.
- Bookmarks are private. Guests and search engine sessions have no bookmarks.
- Languages: English and Brazilian Portuguese. Style: prosilver.

## Requirements

- phpBB 3.3.0 or later (3.3.x)
- PHP 7.1.3 or later

## Installation

1. Copy the `mundophpbb/bookmarkpost` folder to `ext/mundophpbb/bookmarkpost` on your board.
2. Go to ACP > Customise > Manage extensions and enable Bookmark Post.

## Updating from 1.x

Version 2.0.0 is a new code base. Disable version 1.x (do not delete its data), delete the folder
`ext/mundophpbb/bookmarkpost`, copy the new folder and enable the extension. The bookmarks saved by
1.x are copied to the new table (`bookmarkpost_marks`) when the extension is enabled. The table of
1.x (`post_bookmarks`) is not changed and can be dropped by hand afterwards.

## Uninstalling

Disable the extension and, to remove its table and UCP page too, use "Delete data".

## License

[GNU General Public License, version 2](license.txt)
