<?php
/**
 * Self-test for the footnote rule: one footnote number to one statement. No data file may carry two
 * footnote markers side by side, in the {{fn:…}} form or the [^n] form. Run: php tests/footnote-rule-test.php
 *
 * Exit code 0 on success.
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

$bad   = array();
$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( dirname( __DIR__ ) . '/inc/data', FilesystemIterator::SKIP_DOTS ) );
foreach ( $files as $f ) {
	if ( 'json' !== $f->getExtension() ) {
		continue;
	}
	$text = file_get_contents( $f->getPathname() );
	if ( preg_match_all( '/\}\}(?:\\\\n|\s)*\{\{fn:|\[\^[^\]]+\](?:\\\\n|\s)*\[\^[^\]]+\]/', $text, $m, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m[0] as $hit ) {
			$bad[] = substr( $f->getPathname(), strlen( dirname( __DIR__ ) ) + 1 ) . ' line ' . ( substr_count( $text, "\n", 0, $hit[1] ) + 1 );
		}
	}
}
if ( $bad ) {
	fwrite( STDERR, "Stacked footnote markers (merge them into one note):\n  " . implode( "\n  ", $bad ) . "\n" );
	exit( 1 );
}
echo "Footnote rule: no stacked markers.\n";
