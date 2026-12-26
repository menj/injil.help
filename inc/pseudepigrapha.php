<?php
/**
 * Pseudepigrapha and other early writings (3.69.0): numbered and anchor linked like the gospel's
 * verses and like Bible references.
 *
 * In the 27 sections each passage woven in from the Gospel of Thomas, the infancy gospels, the early
 * writings and the substitution witnesses takes the next verse number of its page and an anchor named
 * after its source (#thomas-79, #infancy-james-4, #1-clement-13-2). On the two pages of the Gospel of
 * Thomas each saying is numbered at #saying-N. A citation in running text or a note then links to the
 * passage: a saying of Thomas to its translation, the others to the section that carries them, and
 * not at all where the site does not carry the passage. tests/pseudepigrapha-test.php checks it.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** An anchor name for a passage label such as "Epistle of the Apostles 29." from a data set. */
function injil_help_pseud_slug( string $set, string $label ): string {
	$slug = trim( (string) preg_replace( '/[^a-z0-9]+/', '-', strtolower( wp_strip_all_tags( $label ) ) ), '-' );
	return ( 'infancy' === $set ? 'infancy-' : '' ) . $slug;
}

/**
 * The lines woven into one section, each list item given a verse number and an anchor, and a saying
 * of Thomas linked to its translation.
 *
 * @param array<int,string> $lines Page-markup lines of one data set.
 * @param string            $set   The data set: thomas, early-writings, infancy or substitution.
 * @param array<string,int> $used  Anchors already on the page.
 * @return array<int,string>
 */
function injil_help_pseud_number_lines( array $lines, string $set, array &$used ): array {
	foreach ( $lines as &$line ) {
		if ( ! preg_match( '/^(- (?:\[(?:agree|beyond|unclear|conflict|notneeded)\]\s*)?)<strong>(.*?)<\/strong>(.*)$/s', (string) $line, $m ) ) {
			continue;
		}
		$id          = injil_help_pseud_slug( $set, $m[2] );
		$used[ $id ] = ( $used[ $id ] ?? 0 ) + 1;
		if ( $used[ $id ] > 1 ) {
			$id .= '-' . $used[ $id ];
		}
		$label = $m[2];
		if ( 'thomas' === $set && preg_match( '/^Thomas (\d{1,3})\b/', $label, $n ) ) {
			$label = '<a href="/gospels/thomas/sayings/#saying-' . (int) $n[1] . '">' . $label . '</a>';
		}
		$line = $m[1] . '[v]<span id="' . $id . '"></span><strong>' . $label . '</strong>' . $m[3];
	}
	unset( $line );
	return $lines;
}

/** Where the passages other than Thomas's sayings stand: "work|chapter" => URL path with anchor. */
function injil_help_pseud_map(): array {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = array();
	foreach ( array( 'infancy', 'early-writings' ) as $set ) {
		foreach ( (array) injil_help_data_file( $set ) as $section => $lines ) {
			foreach ( (array) $lines as $line ) {
				if ( ! preg_match( '/^- (?:\[[a-z]+\]\s*)?<strong>(.*?)<\/strong>/', (string) $line, $m ) ) {
					continue;
				}
				$label = rtrim( wp_strip_all_tags( $m[1] ), '.' );
				$url   = '/' . injil_help_gospel_section_path( (int) $section ) . '/#' . injil_help_pseud_slug( $set, $m[1] );
				if ( 'infancy' === $set && preg_match( '/^(James|Thomas) ([\d, -]+)/', $label, $p ) ) {
					// "Thomas 9, 10, 16-18" carries each of those chapters.
					foreach ( explode( ',', $p[2] ) as $part ) {
						$range = array_map( 'intval', explode( '-', trim( $part ) ) );
						for ( $c = $range[0]; $c > 0 && $c <= ( $range[1] ?? $range[0] ); $c++ ) {
							$map += array( 'Infancy ' . $p[1] . '|' . $c => $url );
						}
					}
				} elseif ( preg_match( '/^((?:1 )?Clement|(?:Epistle of )?Barnabas|Didache) (\d+:\d+)/', $label, $p ) ) {
					$map += array( str_replace( 'Epistle of ', '', $p[1] ) . '|' . $p[2] => $url );
				} elseif ( preg_match( '/^Epistle of the Apostles (\d+)/', $label, $p ) ) {
					$map += array( 'Apostles|' . $p[1] => $url );
				}
			}
		}
	}
	return $map;
}

/** Link the citations of one run of text. $sayings says whether a bare "saying 3" means Thomas. */
function injil_help_pseud_text( string $text, bool $sayings ): string {
	$link = static function ( string $href, string $words, string $title ): string {
		return '<a class="ih-bibleref ih-pseudref" href="' . esc_url( home_url( $href ) ) . '" title="' . esc_attr( $title ) . '">' . $words . '</a>';
	};
	$list = '\d{1,3}(?:-\d{1,3})?(?:(?:, | and )\d{1,3}(?:-\d{1,3})?)*';
	$pat  = '/\b(?:(?<infancy>Infancy Gospel of (?:James|Thomas)|Protevangelium of James) (?<ch>\d{1,2})'
		. '|(?<work>1 Clement|(?:Epistle of )?Barnabas|Didache) (?<ref>\d{1,2}:\d{1,2})'
		. '|Epistle of the Apostles (?<ap>\d{1,2})'
		. '|(?<th>(?<!Infancy )(?<!Infancy Gospel of )Thomas,? (?:sayings? )?' . ( $sayings ? '|[Ss]ayings? ' : '' ) . ')(?<nums>' . $list . '))(?![\d:])/u';
	return (string) preg_replace_callback(
		$pat,
		static function ( $m ) use ( $link ) {
			if ( ! empty( $m['nums'] ) ) {
				// Each number of "Thomas 27, 36 and 63" is its own link; the first takes the word too.
				$first = true;
				return (string) preg_replace_callback(
					'/(\d+)(-\d+)?/',
					static function ( $n ) use ( $m, $link, &$first ) {
						$words = ( $first ? $m['th'] : '' ) . $n[0];
						$first = false;
						$s     = (int) $n[1];
						return $s >= 1 && $s <= 114 ? $link( '/gospels/thomas/sayings/#saying-' . $s, $words, 'Gospel of Thomas, saying ' . $s ) : $words;
					},
					$m['nums']
				);
			}
			if ( ! empty( $m['infancy'] ) ) {
				$key = ( str_ends_with( $m['infancy'], 'Thomas' ) ? 'Infancy Thomas' : 'Infancy James' ) . '|' . $m['ch'];
			} elseif ( ! empty( $m['work'] ) ) {
				$key = str_replace( 'Epistle of ', '', $m['work'] ) . '|' . $m['ref'];
			} else {
				$key = 'Apostles|' . $m['ap'];
			}
			$map = injil_help_pseud_map();
			return isset( $map[ $key ] ) ? $link( $map[ $key ], $m[0], $m[0] ) : $m[0];
		},
		$text
	);
}

/** Link the citations in rendered content, outside links, headings, labels and the gospel text. */
function injil_help_pseud_apply( string $content ): string {
	if ( '' === $content || ! preg_match( '/\d/', $content ) ) {
		return $content;
	}
	$pieces = preg_split( '/(<!--.*?-->|<[^>]+>)/s', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $pieces ) {
		return $content;
	}
	$sayings = str_contains( $content, 'Thomas' );
	$stack   = array();
	$void    = array( 'br', 'img', 'hr', 'wbr', 'input', 'source', 'meta', 'link', 'col', 'area', 'embed', 'track' );
	$out     = '';
	foreach ( $pieces as $piece ) {
		if ( '' === $piece ) {
			continue;
		}
		if ( '<' === $piece[0] ) {
			if ( preg_match( '#^<(/?)([a-zA-Z][a-zA-Z0-9]*)#', $piece, $m ) ) {
				$tag = strtolower( $m[2] );
				if ( '/' === $m[1] ) {
					for ( $i = count( $stack ) - 1; $i >= 0; $i-- ) {
						if ( $stack[ $i ] === $tag ) {
							array_splice( $stack, $i );
							break;
						}
					}
				} elseif ( ! in_array( $tag, $void, true ) && '/' !== substr( $piece, -2, 1 ) && ( $stack || 'strong' === $tag || injil_help_bibleref_forbids( $tag, $piece ) ) ) {
					// <strong> is the label of a passage itself, linked where it is built.
					$stack[] = $tag;
				}
			}
			$out .= $piece;
			continue;
		}
		$out .= $stack ? $piece : injil_help_pseud_text( $piece, $sayings );
	}
	return $out;
}

/* Priority 17: after the Bible references (16), under the same setting and conditions. */
add_filter(
	'the_content',
	static function ( $content ) {
		if ( ! is_string( $content ) || ! injil_help_bibleref_wanted() ) {
			return $content;
		}
		$out = injil_help_pseud_apply( $content );
		if ( $out !== $content ) {
			wp_enqueue_style( 'injil-help-bibleref', get_stylesheet_directory_uri() . '/assets/css/bibleref.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		}
		return $out;
	},
	17
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
