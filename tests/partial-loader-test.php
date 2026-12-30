<?php
/**
 * Newer components must load when an older kit already loaded some of the classes.
 * Run: php tests/partial-loader-test.php
 */
declare( strict_types=1 );
define( 'ABSPATH', __DIR__ . '/' );
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }

$root = dirname( __DIR__ );
foreach ( array( 'Panel', 'Table', 'ChoiceField', 'Button' ) as $class ) {
	require $root . '/ui/components/' . $class . '.php';
}
require $root . '/ui/register.php';
artspeak_admin_ui_register( $root, 'https://example.test/new/' );
artspeak_admin_ui_boot();
artspeak_admin_ui_boot();

$checks = array(
	'Badge loads after partial kit' => class_exists( '\\ArtSpeak\\Framework\\UI\\Badge', false ),
	'Link loads after partial kit'  => class_exists( '\\ArtSpeak\\Framework\\UI\\Link', false ),
	'Table actions available'       => method_exists( '\\ArtSpeak\\Framework\\UI\\Table', 'actions_open' ),
);
$fail = 0;
foreach ( $checks as $name => $ok ) {
	if ( ! $ok ) { $fail++; fwrite( STDERR, "FAIL: $name\n" ); }
}
printf( "partial-loader-test: %d passed, %d failed\n", count( $checks ) - $fail, $fail );
exit( $fail ? 1 : 0 );
