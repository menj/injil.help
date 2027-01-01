<?php
/**
 * Starter content: creates the site's pages on theme activation, and on demand
 * from Appearance > Theme Options > Content. After a theme update, and from the
 * "Update all pages" button, existing pages are rewritten from the theme's text.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

require_once get_stylesheet_directory() . '/inc/images.php';

require_once get_stylesheet_directory() . '/inc/starter-content-pages.php';

/**
 * Convert the compact page markup to blocks.
 *
 * "## " heading, "### " sub-heading, "- " list item, "> " quote, "[fig] file | alt | caption" an image from assets/images/journal/, "@consensus|@minority|@islamic"
 * claim label, "[toc]" the contents list, anything else a paragraph. Blank lines are ignored. Inline
 * "{{fn:text}}" becomes a numbered footnote; the notes are listed at the end, or at a "[notes]"
 * token as a reference apparatus. "[basmala]" the Basmala in calligraphy, "[v]" opens a numbered verse and "[qS:A]" marks a Qur'anic
 * verse; "[bible]" ... "[/bible]" wraps a gospel section for the Bible layout; "[p.classes] text"
 * is a paragraph with those classes.
 * A list item may start with [agree], [beyond], [unclear], [conflict] or
 * [notneeded] to show a colour-coded status badge.
 */
function injil_help_markup_to_blocks( $lines ) {
	// The words the markup adds to a page are kept with the other builder words in inc/data/text.json.
	$labels = array();
	foreach ( array( 'consensus', 'minority', 'islamic' ) as $key ) {
		$labels[ $key ] = injil_help_text( 'markup', $key );
	}
	$status = array();
	foreach ( array( 'agree', 'beyond', 'unclear', 'conflict', 'notneeded' ) as $key ) {
		$status[ $key ] = injil_help_text( 'markup', $key );
	}
	$out    = '';
	$notes  = array();
	$list   = array();
	// Replace {{fn:...}} with a numbered superscript link and collect the note.
	$flushed  = 0; // notes already printed by an earlier [notes] token on this page
	$verse    = 0; // "[v]" verse breaks, numbered per page
	$quran    = array(); // Qur'an verses already anchored on this page
	$footnote = function ( $text ) use ( &$notes, &$flushed, &$verse, &$quran ) {
		// "[v]" opens a numbered verse; "[qS:A]" marks a Qur'anic verse by chapter and verse;
		// "[s:N]" numbers saying N of the Gospel of Thomas, at #saying-N.
		$text = preg_replace( '/\[s:(\d+)\]/', '<span class="ih-v" id="saying-$1">$1</span>', $text );
		$text = preg_replace_callback(
			'/\[v\]/',
			function () use ( &$verse ) {
				$verse++;
				return '<span class="ih-v" id="v' . $verse . '">' . $verse . '</span>';
			},
			$text
		);
		$text = preg_replace_callback(
			'/\[q(\d+):(\d+)\]/',
			function ( $m ) use ( &$quran ) {
				// A verse quoted twice on a page is anchored where it first appears.
				$id = 'q' . $m[1] . '-' . $m[2];
				$at = isset( $quran[ $id ] ) ? '' : ' id="' . $id . '"';
				$quran[ $id ] = true;
				return '<span class="ih-v ih-vq"' . $at . '>' . $m[1] . ':' . $m[2] . '</span>';
			},
			$text
		);
		return preg_replace_callback(
			'/\{\{fn:(.*?)\}\}/s',
			function ( $m ) use ( &$notes, &$flushed ) {
				$notes[] = trim( $m[1] );
				$n       = $flushed + count( $notes );
				return sprintf( '<sup class="ih-fnref"><a href="#fn-%1$d" id="fnref-%1$d">%1$d</a></sup>', $n );
			},
			$text
		);
	};
	// The collected notes as an ordered list: with the "Notes" heading at the end of a page, or, for the
	// "[notes]" token, as a reference apparatus at the foot of the text, numbered on from the last list.
	$print_notes = function ( $heading ) use ( &$out, &$notes, &$flushed ) {
		if ( ! $notes ) {
			return;
		}
		$start = $flushed + 1;
		$class = $heading ? 'ih-footnotes' : 'ih-footnotes ih-apparatus';
		if ( $heading ) {
			$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\" id=\"notes\">" . esc_html( injil_help_text( 'markup', 'notes_heading' ) ) . "</h2>\n<!-- /wp:heading -->\n";
		}
		$out .= '<!-- wp:list {"ordered":true' . ( $start > 1 ? ',"start":' . $start : '' ) . ',"className":"' . $class . '"} -->' . "\n" . '<ol' . ( $start > 1 ? ' start="' . $start . '"' : '' ) . ' class="wp-block-list ' . $class . '">';
		foreach ( $notes as $i => $note ) {
			$n    = $flushed + $i + 1;
			$out .= sprintf( "<!-- wp:list-item -->\n<li id=\"fn-%1\$d\">%2\$s <a href=\"#fnref-%1\$d\" aria-label=\"%3\$s\">↩</a></li>\n<!-- /wp:list-item -->", $n, wp_kses_post( $note ), esc_attr( injil_help_text( 'markup', 'note_back' ) ) );
		}
		$out     .= "</ol>\n<!-- /wp:list -->\n";
		$flushed += count( $notes );
		$notes    = array();
	};
	$flush  = function () use ( &$out, &$list, &$notes, $status, &$footnote ) {
		if ( ! $list ) {
			return;
		}
		$out .= "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
		foreach ( $list as $item ) {
			$class = '';
			$badge = '';
			if ( preg_match( '/^\[(agree|beyond|unclear|conflict|notneeded)\]\s*/', $item, $m ) ) {
				$class = 'ih-s ih-s-' . $m[1];
				$badge = '<span class="ih-badge">' . esc_html( $status[ $m[1] ] ) . '</span> ';
				$item  = substr( $item, strlen( $m[0] ) );
			}
			// A numbered item takes its number first, ahead of the badge, as a verse does.
			$lead = '';
			if ( 0 === strpos( $item, '[v]' ) ) {
				$lead = $footnote( '[v]' );
				$item = substr( $item, 3 );
			}
			$item = $lead . $badge . wp_kses_post( $footnote( $item ) );
			if ( $class ) {
				$out .= '<!-- wp:list-item {"className":"' . $class . "\"} -->\n<li class=\"" . $class . '">' . $item . "</li>\n<!-- /wp:list-item -->";
			} else {
				$out .= "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->";
			}
		}
		$out .= "</ul>\n<!-- /wp:list -->\n";
		$list = array();
	};

	$question = '';
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( 0 === strpos( $line, '- ' ) ) {
			$list[] = substr( $line, 2 );
			continue;
		}
		$flush();
		// "? Question" followed by its answer paragraph renders as a collapsible FAQ entry, which the structured data collects as FAQPage.
		if ( '' !== $question ) {
			$out .= '<!-- wp:details {"className":"is-style-faq"} -->' . "\n" . '<details class="wp-block-details is-style-faq"><summary>' . wp_kses_post( $question ) . "</summary><!-- wp:paragraph -->\n<p>" . wp_kses_post( $footnote( $line ) ) . "</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n";
			$question = '';
			continue;
		}
		if ( 0 === strpos( $line, '? ' ) ) {
			$question = substr( $line, 2 );
			continue;
		}
		// "[details] Title" ... "[/details]" folds the lines between into a collapsible block.
		if ( 0 === strpos( $line, '[details] ' ) ) {
			$out .= '<!-- wp:details {"className":"is-style-fold"} -->' . "\n" . '<details class="wp-block-details is-style-fold"><summary>' . wp_kses_post( $footnote( substr( $line, 10 ) ) ) . "</summary>\n";
			continue;
		}
		if ( '[/details]' === $line ) {
			$out .= "</details>\n<!-- /wp:details -->\n";
			continue;
		}
		// "[bible]" ... "[/bible]" wraps the text of a gospel section in the block the Bible layout styles.
		if ( '[bible]' === $line ) {
			$out .= '<!-- wp:group {"className":"ih-bible","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group ih-bible">';
			continue;
		}
		if ( '[/bible]' === $line ) {
			$out .= "</div>\n<!-- /wp:group -->\n";
			continue;
		}
		// "[basmala]" is the Basmala in calligraphy (assets/images/basmala.svg), drawn in the page colour through a mask.
		if ( '[basmala]' === $line ) {
			$out .= "<!-- wp:paragraph {\"className\":\"ih-basmala\"} -->\n<p class=\"ih-basmala\" role=\"img\" aria-label=\"" . esc_attr( injil_help_text( 'markup', 'basmala' ) ) . "\"></p>\n<!-- /wp:paragraph -->\n";
			continue;
		}
		// "[pull] sentence" is a pullquote: a sentence of the article, word for word (inc/pullquote.php).
		if ( 0 === strpos( $line, '[pull] ' ) ) {
			$out .= injil_help_pullquote_block( substr( $line, 7 ) );
			continue;
		}
		// "[notes]" prints the notes collected so far as a reference apparatus at this point.
		if ( '[notes]' === $line ) {
			$print_notes( false );
			continue;
		}
		// "[p.class-names] text" is a paragraph with those classes.
		if ( preg_match( '/^\[p\.([a-z0-9 -]+)\]\s*(.*)$/s', $line, $m ) ) {
			$out .= '<!-- wp:paragraph {"className":"' . esc_attr( $m[1] ) . '"} -->' . "\n<p class=\"" . esc_attr( $m[1] ) . '">' . wp_kses_post( $footnote( $m[2] ) ) . "</p>\n<!-- /wp:paragraph -->\n";
			continue;
		}
		if ( 0 === strpos( $line, '### ' ) ) {
			$out .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">" . wp_kses_post( $footnote( substr( $line, 4 ) ) ) . "</h3>\n<!-- /wp:heading -->\n";
		} elseif ( 0 === strpos( $line, '## ' ) ) {
			$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . wp_kses_post( $footnote( substr( $line, 3 ) ) ) . "</h2>\n<!-- /wp:heading -->\n";
		} elseif ( 0 === strpos( $line, '[fig] ' ) ) {
			// "[fig] file | alt | caption": an image in assets/images/journal/, with its width and height.
			$parts = array_map( 'trim', explode( '|', substr( $line, 6 ), 3 ) );
			$path  = get_stylesheet_directory() . '/assets/images/journal/' . basename( $parts[0] );
			$size  = is_readable( $path ) ? getimagesize( $path ) : false;
			if ( $size && 3 === count( $parts ) ) {
				$src  = get_stylesheet_directory_uri() . '/assets/images/journal/' . rawurlencode( basename( $parts[0] ) );
				$out .= "<!-- wp:image {\"sizeSlug\":\"large\",\"className\":\"ih-fig\"} -->\n<figure class=\"wp-block-image size-large ih-fig\"><img src=\"" . esc_url( $src ) . '" alt="' . esc_attr( $parts[1] ) . '" width="' . (int) $size[0] . '" height="' . (int) $size[1] . '" loading="lazy" decoding="async"/><figcaption class="wp-element-caption">' . wp_kses_post( $parts[2] ) . "</figcaption></figure>\n<!-- /wp:image -->\n";
			}
		} elseif ( 0 === strpos( $line, '> ' ) ) {
			$out .= "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>" . wp_kses_post( $footnote( substr( $line, 2 ) ) ) . "</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->\n";
		} elseif ( preg_match( '/^@(consensus|minority|islamic)$/', $line, $m ) ) {
			$out .= '<!-- wp:paragraph {"className":"is-style-label-' . $m[1] . "\"} -->\n<p class=\"is-style-label-" . $m[1] . '">' . esc_html( $labels[ $m[1] ] ) . "</p>\n<!-- /wp:paragraph -->\n";
		} elseif ( '[page-list]' === $line ) {
			$out .= "<!-- wp:page-list /-->\n";
		} elseif ( '[synoptic]' === $line ) {
			$out .= "<!-- wp:shortcode -->\n[synoptic_parallels]\n<!-- /wp:shortcode -->\n";
		} elseif ( '[toc]' === $line ) {
			$out .= "<!-- wp:shortcode -->\n[auto_toc]\n<!-- /wp:shortcode -->\n";
		} else {
			$out .= "<!-- wp:paragraph -->\n<p>" . wp_kses_post( $footnote( $line ) ) . "</p>\n<!-- /wp:paragraph -->\n";
		}
	}
	$flush();
	$print_notes( true );
	return $out;
}

/** Block content for one page definition, or '' when its pattern is missing. */
function injil_help_page_content( $def ) {
	if ( ! empty( $def['pattern'] ) ) {
		$pattern = injil_help_pattern_file( $def['pattern'] );
		return $pattern ? injil_help_add_page_image( $def['path'], $pattern['content'] . injil_help_related_blocks( $def, $pattern['content'] ), true ) : '';
	}
	$content = injil_help_markup_to_blocks( $def['body'] ?? array() );
	return injil_help_add_page_image( $def['path'], $content . injil_help_related_blocks( $def, $content ), false );
}

/**
 * The "Read next" row under a page's content: the pages named in the definition's "related"
 * list (the builders and inc/data/related.json), linked by their titles. Content that already
 * ends in its own "ih-next" aside (the section indexes) gets no second row.
 */
function injil_help_related_blocks( $def, $content = '' ) {
	if ( empty( $def['related'] ) || false !== strpos( $content, 'ih-aside ih-next' ) ) {
		return '';
	}
	static $titles = null;
	if ( null === $titles ) {
		$titles = array();
		foreach ( injil_help_starter_pages() as $p ) {
			$titles[ $p['path'] ] = $p['title'];
		}
	}
	$links = array();
	foreach ( (array) $def['related'] as $path ) {
		if ( is_string( $path ) && $path !== $def['path'] && isset( $titles[ $path ] ) ) {
			$links[] = '<a href="/' . esc_attr( $path ) . '/">' . esc_html( $titles[ $path ] ) . '</a>';
		}
	}
	if ( ! $links ) {
		return '';
	}
	return "\n<!-- wp:group {\"className\":\"ih-aside ih-next\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group ih-aside ih-next\"><!-- wp:paragraph {\"className\":\"ih-k\"} -->\n<p class=\"ih-k\">" . esc_html( injil_help_text( 'related', 'label' ) ) . "</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>" . implode( ' · ', $links ) . "</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->";
}

/**
 * Every URL on the site is made of words (/gospel-according-to-islam/john-baptist/,
 * /quran/commentaries/birth-of-jesus/tabari-part-two/), as the Google SEO Starter Guide asks.
 * Versions up to 3.5 numbered the gospel sections and the commentary parts and put the verse
 * numbers in the group slugs; populate() renames those existing pages in place (see
 * injil_help_adopt_former_page()), so no page is duplicated, and injil_help_redirect_former() sends
 * every old URL to the new one with a 301. Paths listed in inc/data/slug-history.json are also
 * redirected (injil_help_redirect_moved_page()).
 */
const INJIL_HELP_RULES = '5'; // bump when the rewrite rules change; populate() flushes when the stored value differs

/**
 * A page that an earlier version published under one of the definition's "former" paths (a numeric
 * slug, a group slug with verse numbers, or a copy WordPress renamed "2-2") is moved to its present
 * path: the slug and the parent change, the ID, the edits and the featured image stay. Returns the
 * moved page or null.
 */
function injil_help_adopt_former_page( $def ) {
	foreach ( (array) ( $def['former'] ?? array() ) as $old ) {
		$page = injil_help_repair_former_slug( $old );
		if ( ! $page ) {
			continue;
		}
		$parts  = explode( '/', $def['path'] );
		$slug   = array_pop( $parts );
		$parent = $parts ? injil_help_find_page( implode( '/', $parts ) ) : null;
		if ( $parts && ! $parent ) {
			return null;
		}
		wp_update_post(
			array(
				'ID'          => $page->ID,
				'post_name'   => $slug,
				'post_parent' => $parent ? $parent->ID : 0,
			)
		);
		clean_post_cache( $page->ID );
		$moved = injil_help_find_page( $def['path'] );
		if ( $moved ) {
			injil_help_clear_former_copies( $def, $moved->ID );
			return $moved;
		}
	}
	return null;
}

/**
 * Once a page sits at its present path, no copy may stay public under a former path or under a
 * WordPress "-2" slug of either: unedited copies are binned, edited ones are made drafts, so their
 * text is kept and their URLs redirect.
 */
function injil_help_clear_former_copies( $def, $keep_id ) {
	foreach ( array_merge( (array) ( $def['former'] ?? array() ), array( $def['path'] ) ) as $path ) {
		injil_help_repair_former_slug( $path, (int) $keep_id );
	}
}

/**
 * A page that moved (inc/data/slug-history.json: /about-the-author/ in 3.8.2, the paths without
 * "the", "a" and "an" in 3.11.0) answers its old address with a 301 to the new one, so links and
 * search results carry over. Only requests that would otherwise be a 404 are looked up.
 */
function injil_help_redirect_moved_page() {
	if ( ! is_404() ) {
		return;
	}
	$path = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- compared with a fixed list, never printed
	$home = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' !== trim( $home, '/' ) && 0 === strpos( $path, $home ) ) {
		$path = substr( $path, strlen( $home ) );
	}
	$new = injil_help_slug_history_resolve( rawurldecode( $path ) );
	if ( '' === $new ) {
		return;
	}
	$status = 301;
	if ( ! injil_help_find_page( $new ) ) {
		// The update renames pages a few at a time: a parent can have moved before its child. Until the
		// child moves too, send the visitor to wherever it stands now, and only for now (302).
		$now = '';
		foreach ( injil_help_slug_history_by_path()[ $new ] ?? array() as $old ) {
			if ( injil_help_find_page( $old ) ) {
				$now = $old;
				break;
			}
		}
		if ( '' === $now ) {
			return;
		}
		$new    = $now;
		$status = 302;
	}
	$query = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- passed through esc_url_raw by wp_safe_redirect
	wp_safe_redirect( home_url( '/' . $new . '/' ) . ( '' !== $query ? '?' . $query : '' ), $status );
	exit;
}
add_action( 'template_redirect', 'injil_help_redirect_moved_page', 9 ); // before redirect_canonical() guesses at a 404 (priority 10)

/**
 * Find the page published at $path, or at a copy WordPress renamed "{slug}-2", "{slug}-3" (versions
 * before 3.5.1 made such copies when a slug was taken). The copy to keep is the oldest edited one,
 * or the oldest of all when none was edited; it gets the plain slug back so that
 * injil_help_adopt_former_page() can move it on. The other copies are binned when unedited and made
 * drafts when edited. With $keep_id (the page already at its present path) every copy is surplus
 * and null is returned. Returns the kept page or null.
 */
function injil_help_repair_former_slug( $path, $keep_id = 0 ) {
	$parts = explode( '/', $path );
	$slug  = array_pop( $parts );
	if ( '' === $slug ) {
		return null;
	}
	$parent = $parts ? injil_help_find_page( implode( '/', $parts ) ) : null;
	if ( $parts && ! $parent ) {
		return null;
	}
	$ids = get_posts(
		array(
			'post_type'        => 'page',
			'post_parent'      => $parent ? $parent->ID : 0,
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'orderby'          => 'ID',
			'order'            => 'ASC',
			'fields'           => 'ids',
			'suppress_filters' => true,
		)
	);
	$copies = array();
	foreach ( $ids as $id ) {
		if ( (int) $id !== $keep_id && preg_match( '/^' . preg_quote( $slug, '/' ) . '(-\d+)?$/', (string) get_post_field( 'post_name', $id ) ) ) {
			// A copy without the theme's hash was not written by the theme: treat it as edited (draft, never the bin).
			$copies[ (int) $id ] = '' === (string) get_post_meta( $id, INJIL_HELP_HASH_META, true ) || injil_help_page_is_edited( get_post( $id ) );
		}
	}
	if ( ! $copies ) {
		return null;
	}
	$keep = 0;
	if ( ! $keep_id ) {
		$edited = array_keys( array_filter( $copies ) );
		$keep   = $edited ? (int) $edited[0] : (int) array_key_first( $copies );
	}
	foreach ( $copies as $id => $is_edited ) {
		if ( $id === $keep ) {
			continue;
		}
		if ( $is_edited ) {
			wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
		} else {
			wp_trash_post( $id );
		}
	}
	if ( ! $keep ) {
		return null;
	}
	if ( $slug !== get_post_field( 'post_name', $keep ) ) {
		wp_update_post( array( 'ID' => $keep, 'post_name' => $slug ) );
		clean_post_cache( $keep );
	}
	$page = get_post( $keep );
	return $page && $slug === $page->post_name ? $page : null;
}

/** Every former path of a starter page, mapped to its present path. Cached per theme version. */
function injil_help_former_map() {
	$key   = 'injil_help_former_map';
	// The map is built from the data files. An FTP upload writes the PHP before the data, so a map
	// built in between lacks every page whose data had not landed (1 November 2026: the commentary
	// pages, while inc/data/tafsir/ was still uploading). The key carries the files' sizes and times,
	// so the map is rebuilt as soon as the data changes, within the same version.
	$ver   = INJIL_HELP_VERSION . ':' . injil_help_data_fingerprint();
	$cache = get_transient( $key );
	if ( is_array( $cache ) && ( $cache['ver'] ?? '' ) === $ver ) {
		return $cache['map'];
	}
	$map = array();
	foreach ( injil_help_starter_pages() as $def ) {
		foreach ( (array) ( $def['former'] ?? array() ) as $old ) {
			$map[ trim( $old, '/' ) ] = trim( $def['path'], '/' );
		}
	}
	foreach ( injil_help_starter_pages() as $def ) {
		unset( $map[ trim( $def['path'], '/' ) ] ); // a present path is never redirected
	}
	if ( $map ) {
		set_transient( $key, array( 'ver' => $ver, 'map' => $map ), WEEK_IN_SECONDS );
	}
	return $map;
}

/**
 * A short fingerprint of the JSON files the page list is built from: their names, sizes and times.
 *
 * @return string
 */
function injil_help_data_fingerprint() {
	$dir   = get_stylesheet_directory() . '/inc/data/';
	$files = array_merge( (array) glob( $dir . '*.json' ), (array) glob( $dir . 'pages/*.json' ), (array) glob( $dir . 'tafsir/*.json' ) );
	$sig   = '';
	foreach ( $files as $file ) {
		// Size, modification and change times and the inode: an upload that replaces a file gives it a
		// new inode or change time even when the size and the second of the modification time match.
		// Reading the files' bytes on every request would cost more than the map saves.
		$st   = @stat( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- a file removed between glob and stat counts as empty.
		$sig .= basename( (string) $file ) . ':' . ( $st ? $st['size'] . ':' . $st['mtime'] . ':' . $st['ctime'] . ':' . $st['ino'] : '0' ) . ';';
	}
	return substr( md5( $sig ), 0, 12 );
}

/**
 * The present path for an address of the commentaries in an earlier scheme, read from the groups
 * and works in inc/data/commentaries.json alone, so it holds while the commentary texts are absent
 * or half uploaded. Covers the group slugs of 3.5 and earlier, which carried the verse numbers
 * ("az-zukhruf-57-65"), with or without a work and a part number ("tabari/2"), and the numbered
 * parts under a present group. Returns null for any other path.
 *
 * @param string $path A path without slashes at either end.
 * @return string|null
 */
function injil_help_former_commentary_target( $path ) {
	$base = 'quran/commentaries';
	if ( ! preg_match( '#^' . preg_quote( $base, '#' ) . '/([a-z0-9-]+)(?:/([a-z-]+?)(?:-(\d+))?(?:/(\d+)(?:-\d+)?)?)?$#', (string) $path, $m ) ) {
		return null;
	}
	$group = null;
	$old   = false;
	// The segment as written, then without a WordPress copy suffix ("az-zukhruf-57-65-2"). The old
	// slugs end in verse numbers themselves, so the exact match is tried first.
	$names = array( $m[1] );
	if ( preg_match( '#^(.+)-\d+$#', $m[1], $copy ) ) {
		$names[] = $copy[1];
	}
	foreach ( $names as $name ) {
		foreach ( injil_help_tafsir_groups() as $slug => $g ) {
			if ( (string) ( $g['former'] ?? '' ) === $name ) {
				$group = $slug;
				$old   = true;
				break 2;
			}
			if ( $slug === $name ) {
				$group = $slug;
				$old   = $name !== $m[1]; // a copy of a present group page is a former address
				break 2;
			}
		}
	}
	if ( null === $group ) {
		return null;
	}
	$work = $m[2] ?? '';
	if ( '' === $work ) {
		return $old ? $base . '/' . $group : null;
	}
	if ( ! isset( injil_help_tafsir_works()[ $work ] ) ) {
		// An unknown work under an old group goes to the group; under a present group it is a real 404.
		return $old ? $base . '/' . $group : null;
	}
	$part = (int) ( $m[4] ?? 0 );
	if ( ! $old && $part < 1 && empty( $m[3] ) ) {
		return null; // a present work page: nothing to send on
	}
	return injil_help_tafsir_part_path( $base, $group, $work, max( 1, $part ) );
}

/**
 * Send the URL of an earlier version to the page's present address with a 301: a former path, its
 * WordPress copies ("/gospel-according-to-islam/1-2/", "/tabari/2-3/"), a "-2" copy of a present
 * path, and any address under a former path ("/quran/commentaries/al-imran-33-64/tabari/6/" goes to
 * the Tabari page of that group). Runs before WordPress reads "/2/" as page two of the parent.
 */
function injil_help_redirect_former() {
	if ( is_admin() || is_preview() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$home = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path . '/', $home . '/' ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}
	$path = strtolower( rawurldecode( $path ) );
	if ( '' === $path ) {
		return;
	}
	$page = get_page_by_path( $path, OBJECT, 'page' );
	if ( $page && 'publish' === $page->post_status ) {
		return;
	}
	$map    = injil_help_former_map();
	$target = $map[ $path ] ?? null;
	if ( null === $target && preg_match( '#^(.+?)-\d+$#', $path, $m ) ) {
		$target = $map[ $m[1] ] ?? null;
		if ( null === $target && injil_help_find_page( $m[1] ) ) {
			$target = $m[1];
		}
	}
	// A commentary address of an earlier scheme, read from the groups and works themselves, so it
	// resolves even when the map was built without the commentary texts.
	if ( null === $target ) {
		$target = injil_help_former_commentary_target( $path );
	}
	if ( null === $target && is_404() ) {
		$parts = explode( '/', $path );
		while ( count( $parts ) > 1 && null === $target ) {
			array_pop( $parts );
			$up     = implode( '/', $parts );
			$target = $map[ $up ] ?? injil_help_former_commentary_target( $up );
		}
	}
	// A 301 is cached for good, so it is only sent once the page stands at its present address. While an
	// update is still moving pages, injil_help_redirect_moved_page() sends the visitor on with a 302.
	$found = null === $target ? null : injil_help_find_page( $target );
	if ( $found && 'publish' === $found->post_status ) {
		wp_safe_redirect( home_url( '/' . $target . '/' ), 301 );
		exit;
	}
	// The target is missing, a draft or private: the update writes pages a few at a time. Until it
	// is published, a former address that would answer 404 goes for now (302) to the nearest
	// published page above the target, such as the group or work page of a commentary. An address
	// under no former path is left to WordPress.
	if ( null === $target || ! is_404() ) {
		return;
	}
	$near = injil_help_published_ancestor( $target, $map );
	if ( '' !== $near ) {
		wp_safe_redirect( home_url( '/' . $near . '/' ), 302 );
		exit;
	}
}

/**
 * The nearest published page above a path, or '': each shorter path in turn, as it stands or as
 * the former map sends it on. The front page is never the answer; a visitor sent there from a
 * deep link would not know why.
 *
 * @param string $path A path without slashes at either end.
 * @param array  $map  injil_help_former_map().
 * @return string
 */
function injil_help_published_ancestor( $path, $map ) {
	$parts = explode( '/', trim( (string) $path, '/' ) );
	while ( count( $parts ) > 1 ) {
		array_pop( $parts );
		$up = implode( '/', $parts );
		foreach ( array_unique( array( $up, $map[ $up ] ?? $up ) ) as $candidate ) {
			$page = injil_help_find_page( $candidate );
			if ( $page && 'publish' === $page->post_status ) {
				return $candidate;
			}
		}
	}
	return '';
}
add_action( 'template_redirect', 'injil_help_redirect_former', 1 );

function injil_help_find_page( $path ) {
	$page = get_page_by_path( $path, OBJECT, 'page' );
	return $page && 'trash' !== $page->post_status ? $page : null;
}

const INJIL_HELP_HASH_META  = '_injil_help_hash'; // md5 of the content the theme wrote
const INJIL_HELP_PATH_META  = '_injil_help_path'; // the path the theme gave the page when it wrote it (from 3.38.5)
const INJIL_HELP_HEAD_META  = '_injil_help_head'; // md5 of the title and excerpt it wrote (from 3.6.1; absent on older pages)

/** The hash of a page's title and excerpt as the theme wrote them. */
function injil_help_head_hash( $title, $excerpt ) {
	return md5( (string) $title . "\n" . (string) $excerpt );
}

/** Record what the theme wrote, so a later edit to the content, the title or the excerpt is detected. */
function injil_help_stamp_page( $id, $content, $title, $excerpt ) {
	update_post_meta( $id, INJIL_HELP_PATH_META, get_page_uri( $id ) ); // where the theme put it, so a page the owner moved is never taken for a dropped one
	update_post_meta( $id, INJIL_HELP_HASH_META, md5( $content ) );
	update_post_meta( $id, INJIL_HELP_HEAD_META, injil_help_head_hash( $title, $excerpt ) );
}

/**
 * True when a starter page or Journal post may hold the owner's work, so the version-change runs
 * must keep it: it carries no content hash (the theme never stamped it, so nothing proves it is
 * the theme's text), or its content differs from that hash, or its title or excerpt differs from
 * the head hash. Pages written before 3.6.1 carry no head hash, so for them only the content counts
 * until the theme rewrites them. "Update all pages from the theme" passes $force and still writes them.
 */
function injil_help_page_is_edited( $post ) {
	$hash = (string) get_post_meta( $post->ID, INJIL_HELP_HASH_META, true );
	if ( '' === $hash || $hash !== md5( $post->post_content ) ) {
		return true;
	}
	$head = get_post_meta( $post->ID, INJIL_HELP_HEAD_META, true );
	return $hash && $head && $head !== injil_help_head_hash( $post->post_title, $post->post_excerpt );
}

/**
 * The ID of the privacy page WordPress drafted on install when it is what stands at the
 * definition's path, or 0. It is the page named in wp_page_for_privacy_policy, still a draft, never
 * written by the theme (no hash) and never edited since WordPress made it, so a privacy draft the
 * owner wrote or changed is left alone.
 *
 * @param WP_Post $page The page at the definition's path.
 * @param array   $def  The page definition.
 * @return int
 */
function injil_help_installer_draft( $page, $def ) {
	if ( 'privacy-policy' !== $def['path'] || 'draft' !== $page->post_status || (int) get_option( 'wp_page_for_privacy_policy' ) !== (int) $page->ID ) {
		return 0;
	}
	if ( $page->post_modified_gmt !== $page->post_date_gmt ) {
		return 0; // edited since the installer made it: the owner's draft
	}
	if ( '' !== (string) get_post_meta( $page->ID, INJIL_HELP_HASH_META, true ) ) {
		return 0; // the theme wrote it and someone made it a draft since: their choice stands
	}
	return (int) $page->ID;
}

/**
 * Write one starter page. Returns what happened: "created", "updated", "unchanged" (the stored
 * text already matches, or the page exists and $overwrite is off), "kept" (edited since the
 * theme wrote it, and $force is off) or "failed". With $overwrite, an existing page is rewritten
 * from the theme's text (title, content, excerpt) without a revision; each page the theme writes
 * carries a hash of that content, which is how an edit is detected.
 */
function injil_help_populate_page( $order, $def, $overwrite = false, $force = false ) {
	$existing = injil_help_find_page( $def['path'] );
	// The privacy page WordPress drafts on install holds the slug "privacy-policy". The theme never
	// wrote it, so it is filled in and published below; as a draft it answers 404.
	$adopt = $existing ? injil_help_installer_draft( $existing, $def ) : 0;
	if ( $adopt ) {
		$existing = null;
	} elseif ( ! $existing ) {
		$existing = injil_help_adopt_former_page( $def );
	} else {
		injil_help_clear_former_copies( $def, $existing->ID );
	}
	if ( $existing && ! $overwrite ) {
		// Record where the theme put a page it wrote, for pages written before 3.38.5.
		if ( '' !== (string) get_post_meta( $existing->ID, INJIL_HELP_HASH_META, true ) && '' === (string) get_post_meta( $existing->ID, INJIL_HELP_PATH_META, true ) && get_page_uri( $existing ) === $def['path'] ) {
			update_post_meta( $existing->ID, INJIL_HELP_PATH_META, $def['path'] );
		}
		return 'unchanged';
	}
	$content = injil_help_page_content( $def );
	if ( '' === $content ) {
		return 'failed';
	}
	$excerpt = $def['excerpt'] ?? '';
	if ( $existing ) {
		// Read the page again, past the cache, just before the edit check: building the content can
		// take a moment, and an edit saved in another tab meanwhile must be seen, not overwritten.
		clean_post_cache( $existing->ID );
		$existing = get_post( $existing->ID );
		if ( ! $existing ) {
			return 'failed';
		}
		if ( $existing->post_title === $def['title'] && $existing->post_content === $content && $existing->post_excerpt === $excerpt ) {
			return 'unchanged';
		}
		if ( ! $force && injil_help_page_is_edited( $existing ) ) {
			return 'kept';
		}
		$done = wp_update_post(
			wp_slash(
				array(
					'ID'           => $existing->ID,
					'post_title'   => $def['title'],
					'post_content' => $content,
					'post_excerpt' => $excerpt,
				)
			)
		);
		if ( $done && ! is_wp_error( $done ) ) {
			injil_help_stamp_page( $existing->ID, $content, $def['title'], $excerpt );
			injil_help_log( $def['title'], $force ? __( 'restored to the theme\'s text', 'injil-help' ) : __( 'took the theme\'s new text', 'injil-help' ) );
			return 'updated';
		}
		return 'failed';
	}
	$parts  = explode( '/', $def['path'] );
	$slug   = array_pop( $parts );
	$parent = $parts ? injil_help_find_page( implode( '/', $parts ) ) : null;

	// The privacy page WordPress drafts for new sites is filled in rather than duplicated.
	$id = $adopt;
	if ( ! $id && 'privacy-policy' === $def['path'] ) {
		$id = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( $id && 'draft' !== get_post_status( $id ) ) {
			$id = 0;
		}
	}

	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $def['title'],
		'post_name'    => $slug,
		'post_parent'  => $parent ? $parent->ID : 0,
		'post_content' => $content,
		'post_excerpt' => $excerpt,
		'menu_order'   => $order,
	);
	if ( $id ) {
		$args['ID'] = $id;
		$done       = wp_update_post( wp_slash( $args ) );
		if ( ! $done || is_wp_error( $done ) ) {
			$id = 0;
		}
	} else {
		$id = wp_insert_post( wp_slash( $args ) );
	}
	if ( $id && ! is_wp_error( $id ) ) {
		if ( ! empty( $def['template'] ) ) {
			update_post_meta( $id, '_wp_page_template', $def['template'] );
		}
		injil_help_stamp_page( $id, $content, $def['title'], $excerpt );
		injil_help_log( $def['title'], __( 'created', 'injil-help' ) );
		return 'created';
	}
	return 'failed';
}

/**
 * What runs once after the last page is written: permalinks, rewrite rules, the version stamp.
 * The version is stamped only when every page was written ($complete), so a run in which a page
 * failed (a missing or malformed data file) is retried on the next admin screen load.
 */
function injil_help_populate_finish( $complete = true ) {
	// Pretty permalinks are required for the section URLs. Pages need no new rewrite rules, so flush only when the structure changed.
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		flush_rewrite_rules();
	}
	// Flush once when the theme's rewrite rules change (3.6.0 removed the rules for the numeric slugs).
	if ( get_option( 'injil_help_rules' ) !== INJIL_HELP_RULES ) {
		flush_rewrite_rules();
		update_option( 'injil_help_rules', INJIL_HELP_RULES, false );
	}
	if ( $complete ) {
		update_option( 'injil_help_populated', INJIL_HELP_VERSION );
		// The data the run read, so a JSON file uploaded after the stamp (an FTP upload in progress) brings one more run.
		update_option( 'injil_help_populated_data', injil_help_data_fingerprint(), false );
		// Superseded and dropped items go to the Trash unless edited, unless a guard stops removals (inc/supersede.php).
		if ( function_exists( 'injil_help_retire_run' ) ) {
			injil_help_retire_run();
		}
	}
	delete_option( 'injil_help_featured' ); // the featured-image pass runs again on the next admin loads
}

/** An empty tally of what a run did. */
function injil_help_populate_tally() {
	return array(
		'created'   => 0,
		'updated'   => 0,
		'unchanged' => 0,
		'kept'      => 0,
		'failed'    => 0,
	);
}

/**
 * Write the starter pages from $offset onward until they are all done or $seconds have passed
 * (0 for no limit), so that no single request runs into PHP's time limit. Returns
 * array( 'next' => the offset to carry on from, or -1 when finished; 'total' => pages; 'tally';
 * 'busy' => true when another request holds the lock ). The last step runs injil_help_populate_finish().
 */
function injil_help_populate_step( $overwrite, $force, $offset, $seconds, $tally = null ) {
	$tally = is_array( $tally ) ? array_merge( injil_help_populate_tally(), array_intersect_key( $tally, injil_help_populate_tally() ) ) : injil_help_populate_tally();

	// add_option() is an atomic insert, so only one request can take the lock; a lock older than two minutes is stale.
	if ( ! add_option( 'injil_help_populating', time(), '', false ) ) {
		if ( time() - (int) get_option( 'injil_help_populating' ) < 2 * MINUTE_IN_SECONDS ) {
			return array( 'next' => (int) $offset, 'total' => 0, 'tally' => $tally, 'busy' => true );
		}
		update_option( 'injil_help_populating', time(), false );
	}

	// No page definitions (a missing or malformed data file): do nothing and do not record the version, so the run is retried.
	$pages = array_values( injil_help_starter_pages() );
	$total = count( $pages );
	if ( ! $total ) {
		delete_option( 'injil_help_populating' );
		return array( 'next' => -1, 'total' => 0, 'tally' => $tally, 'busy' => false );
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( $seconds ? $seconds + 60 : 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- not every host allows it
	}
	$start = microtime( true );
	add_filter( 'wp_revisions_to_keep', '__return_zero', 99 );
	$GLOBALS['injil_help_seeding'] = true; // the spam gate exempts the theme's own page writing (injil_help_sec_is_seeded())
	$i = max( 0, (int) $offset );
	while ( $i < $total ) {
		$result = injil_help_populate_page( $i, $pages[ $i ], $overwrite, $force );
		++$tally[ $result ];
		++$i;
		if ( $seconds && microtime( true ) - $start >= $seconds ) {
			break;
		}
	}
	remove_filter( 'wp_revisions_to_keep', '__return_zero', 99 );
	$GLOBALS['injil_help_seeding'] = false;

	$next = $i >= $total ? -1 : $i;
	if ( -1 === $next ) {
		injil_help_populate_finish( 0 === $tally['failed'] );
	}
	delete_option( 'injil_help_populating' );
	return array( 'next' => $next, 'total' => $total, 'tally' => $tally, 'busy' => false );
}

/**
 * Create every missing page, or with $overwrite rewrite every page (keeping edited ones unless
 * $force), in one request with no time limit. Returns the number created or rewritten.
 */
function injil_help_populate( $overwrite = false, $force = false ) {
	$run = injil_help_populate_step( $overwrite, $force, 0, 0 );
	return $run['busy'] ? 0 : $run['tally']['created'] + $run['tally']['updated'];
}

/**
 * The background job that writes the pages after activation and after a theme update, a few
 * seconds per admin screen load until it is done. Option injil_help_populate_job:
 * { overwrite, offset, total, tally, version }.
 */
function injil_help_populate_job_start( $overwrite ) {
	update_option(
		'injil_help_populate_job',
		array(
			'overwrite' => (bool) $overwrite,
			'offset'    => 0,
			'total'     => 0,
			'tally'     => injil_help_populate_tally(),
			'version'   => INJIL_HELP_VERSION,
		),
		false
	);
}

/** Run the background job for up to $seconds. When it finishes, its report is kept for one notice. */
function injil_help_populate_job_run( $seconds = 20 ) {
	$job = get_option( 'injil_help_populate_job' );
	if ( ! is_array( $job ) ) {
		return;
	}
	// A job begun under another version holds an offset into that version's page list, which pages added since have shifted: start again from the first page.
	if ( ( $job['version'] ?? '' ) !== INJIL_HELP_VERSION ) {
		injil_help_populate_job_start( true );
		$job = get_option( 'injil_help_populate_job' );
	}
	$run =injil_help_populate_step( ! empty( $job['overwrite'] ), false, (int) $job['offset'], $seconds, $job['tally'] ?? null );
	if ( ! empty( $run['busy'] ) ) {
		return;
	}
	if ( -1 === $run['next'] ) {
		delete_option( 'injil_help_populate_job' );
		if ( ! $run['total'] ) {
			return; // no page definitions could be read: nothing was done, so there is nothing to report, and the next load tries again
		}
		set_transient(
			'injil_help_populate_report',
			array(
				'tally'   => $run['tally'],
				'total'   => $run['total'],
				'version' => $job['version'] ?? INJIL_HELP_VERSION,
				'auto'    => ! empty( $job['overwrite'] ) ? 'update' : 'install',
			),
			DAY_IN_SECONDS
		);
		return;
	}
	$job['offset'] = $run['next'];
	$job['tally']  = $run['tally'];
	$job['total']  = $run['total'];
	update_option( 'injil_help_populate_job', $job, false );
}

/** One sentence on what a run did: "3 pages created, 12 pages updated, 158 already up to date, 3 kept because you edited them." */
function injil_help_populate_summary( $tally ) {
	$tally = array_merge( injil_help_populate_tally(), (array) $tally );
	$parts = array();
	if ( $tally['created'] ) {
		/* translators: %d: number of pages */
		$parts[] = sprintf( _n( '%d page created', '%d pages created', $tally['created'], 'injil-help' ), $tally['created'] );
	}
	if ( $tally['updated'] ) {
		/* translators: %d: number of pages */
		$parts[] = sprintf( _n( '%d page updated', '%d pages updated', $tally['updated'], 'injil-help' ), $tally['updated'] );
	}
	if ( $tally['unchanged'] ) {
		/* translators: %d: number of pages */
		$parts[] = sprintf( _n( '%d already up to date', '%d already up to date', $tally['unchanged'], 'injil-help' ), $tally['unchanged'] );
	}
	if ( $tally['kept'] ) {
		/* translators: %d: number of pages */
		$parts[] = sprintf( _n( '%d kept because you edited it', '%d kept because you edited them', $tally['kept'], 'injil-help' ), $tally['kept'] );
	}
	if ( $tally['failed'] ) {
		/* translators: %d: number of pages */
		$parts[] = sprintf( _n( '%d could not be written', '%d could not be written', $tally['failed'], 'injil-help' ), $tally['failed'] );
	}
	// What the retirement did, once (inc/supersede.php).
	$retired = function_exists( 'injil_help_retire_run' ) ? get_transient( 'injil_help_retire_report' ) : false;
	if ( is_array( $retired ) ) {
		if ( ! empty( $retired['trashed'] ) ) {
			/* translators: %d: number of items */
			$parts[] = sprintf( __( '%d moved to the Trash (replaced or no longer in the theme)', 'injil-help' ), count( $retired['trashed'] ) );
		}
		if ( ! empty( $retired['kept'] ) ) {
			/* translators: %d: number of items */
			$parts[] = sprintf( _n( '%d no longer in the theme, kept because you edited it', '%d no longer in the theme, kept because you edited them', count( $retired['kept'] ), 'injil-help' ), count( $retired['kept'] ) );
		}
		if ( ! empty( $retired['failed'] ) ) {
			/* translators: %d: number of items */
			$parts[] = sprintf( __( '%d could not be moved to the Trash', 'injil-help' ), count( $retired['failed'] ) );
		}
		delete_transient( 'injil_help_retire_report' );
	}
	return $parts ? ucfirst( implode( ', ', $parts ) ) . '.' : __( 'Nothing to do.', 'injil-help' );
}

/**
 * A new WordPress site ships a "Hello world!" post, a "Sample Page" and a sample
 * comment, and the tagline "Just another WordPress site". On first activation
 * the three are moved to the bin (if they were never edited) and the tagline is
 * replaced, so nothing from the installer reaches a visitor.
 */
function injil_help_remove_sample_content() {
	foreach ( array( 'post' => 'hello-world', 'page' => 'sample-page' ) as $type => $slug ) {
		$sample = get_page_by_path( $slug, OBJECT, $type );
		if ( $sample && 'trash' !== $sample->post_status && $sample->post_modified_gmt === $sample->post_date_gmt ) {
			wp_trash_post( $sample->ID );
		}
	}
	foreach ( get_comments( array( 'author_email' => 'wapuu@wordpress.example', 'status' => 'approve' ) ) as $comment ) {
		wp_trash_comment( $comment );
	}
	if ( 'Just another WordPress site' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', injil_help_text( 'site', 'tagline' ) );
	}
}

add_action(
	'after_switch_theme',
	function () {
		if ( ! get_option( 'injil_help_populated' ) && ! get_option( 'injil_help_populate_job' ) ) {
			injil_help_remove_sample_content();
			injil_help_populate_job_start( false );
			injil_help_populate_job_run();
		}
		injil_help_journal_maybe_seed(); // the Journal posts, with their fixed dates (inc/journal.php)
	}
);

/**
 * After a theme update, rewrite the starter pages from the new text: once per version, a few
 * seconds on each admin screen load by someone who can edit theme options until all are done.
 * Pages edited since the theme wrote them are kept; Theme Options > Content lists them and its
 * "Update all pages" button rewrites them too. A run in which a page could not be written
 * leaves the version unstamped and is retried, the first run after activation included.
 * The stamp also holds a fingerprint of inc/data/: when a data file changes after the run
 * (the new functions.php reached the server before the JSON it goes with), the job runs again.
 * Admin-ajax requests are left alone, so the button's own batches are never slowed by the
 * background job.
 */
add_action(
	'admin_init',
	function () {
		if ( wp_doing_ajax() || ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		if ( ! get_option( 'injil_help_populate_job' ) ) {
			$done = get_option( 'injil_help_populated' );
			if ( $done && ! version_compare( (string) $done, INJIL_HELP_VERSION, '<' ) && get_option( 'injil_help_populated_data' ) === injil_help_data_fingerprint() ) {
				return;
			}
			// No version yet: the first run did not finish, so create what is missing. An older version: rewrite what changed.
			injil_help_populate_job_start( (bool) $done );
		}
		injil_help_populate_job_run();
	}
);

/** Tell the editor what the background job is doing, and what it did once it is done. */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		$link = '<a href="' . esc_url( admin_url( 'themes.php?page=injil-help-options#content' ) ) . '">' . esc_html__( 'Theme Options › Content', 'injil-help' ) . '</a>';
		$job  = get_option( 'injil_help_populate_job' );
		if ( is_array( $job ) && ! empty( $job['total'] ) ) {
			printf(
				'<div class="notice notice-info"><p>%s</p></div>',
				wp_kses_post(
					sprintf(
						/* translators: 1: pages done, 2: pages in all, 3: link to the Content tab */
						__( 'The Injil is writing its pages: %1$d of %2$d done. It carries on as you move between admin screens; %3$s shows the list.', 'injil-help' ),
						(int) $job['offset'],
						(int) $job['total'],
						$link
					)
				)
			);
			return;
		}
		$report = get_transient( 'injil_help_populate_report' );
		if ( ! is_array( $report ) ) {
			return;
		}
		delete_transient( 'injil_help_populate_report' );
		$head = 'install' === $report['auto']
			/* translators: %s: theme version */
			? sprintf( __( 'The Injil %s has set up the site.', 'injil-help' ), $report['version'] )
			/* translators: %s: theme version */
			: sprintf( __( 'The Injil %s has brought the pages up to date.', 'injil-help' ), $report['version'] );
		printf(
			'<div class="notice notice-success is-dismissible"><p><strong>%1$s</strong> %2$s %3$s</p></div>',
			esc_html( $head ),
			esc_html( injil_help_populate_summary( $report['tally'] ) ),
			wp_kses_post( $link )
		);
	}
);

/**
 * The Content tab's buttons. With JavaScript they call injil_help_populate_batch over admin-ajax,
 * a few seconds per request, and show the progress; without it the link runs the whole job in
 * one request. Either way the screen comes back with the result at the top. "Update all pages"
 * passes overwrite=1 and rewrites edited pages too.
 */
function injil_help_populate_redirect( $mode, $tally ) {
	$args = array(
		'page'    => 'injil-help-options',
		'ih_done' => $mode,
	);
	foreach ( array_merge( injil_help_populate_tally(), (array) $tally ) as $k => $v ) {
		$args[ 'ih_' . $k ] = (int) $v;
	}
	return add_query_arg( $args, admin_url( 'themes.php' ) ) . '#content';
}

add_action(
	'admin_post_injil_help_populate',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'injil-help' ), 403 );
		}
		check_admin_referer( 'injil_help_populate' );
		$overwrite = ! empty( $_GET['overwrite'] );
		$run       = injil_help_populate_step( $overwrite, $overwrite, 0, 0 );
		if ( ! $run['busy'] ) {
			delete_option( 'injil_help_populate_job' ); // a full run supersedes any background job
		}
		wp_safe_redirect( injil_help_populate_redirect( $run['busy'] ? 'busy' : ( $overwrite ? 'update' : 'create' ), $run['tally'] ) );
		exit;
	}
);

add_action(
	'wp_ajax_injil_help_populate_batch',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You do not have permission to do this.', 'injil-help' ) ), 403 );
		}
		check_ajax_referer( 'injil_help_populate', 'nonce' );
		$overwrite = ! empty( $_POST['overwrite'] );
		$offset    = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
		$tally     = array();
		foreach ( array_keys( injil_help_populate_tally() ) as $k ) {
			$tally[ $k ] = isset( $_POST['tally'][ $k ] ) ? absint( $_POST['tally'][ $k ] ) : 0;
		}
		$run = injil_help_populate_step( $overwrite, $overwrite, $offset, 12, $tally );
		if ( -1 === $run['next'] && ! $run['busy'] ) {
			delete_option( 'injil_help_populate_job' ); // a full run supersedes any background job
		}
		$run['redirect'] = -1 === $run['next'] ? injil_help_populate_redirect( $overwrite ? 'update' : 'create', $run['tally'] ) : '';
		wp_send_json_success( $run );
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
