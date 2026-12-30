<?php
/**
 * Loader tests for ui/register.php (deferred version selection and duplicate-class guard).
 *
 * Run: php tests/loader-test.php
 */

declare( strict_types=1 );

define( 'ABSPATH', __DIR__ . '/' );

$hooks = array();
$did_plugins_loaded = false;

function add_action( string $tag, $cb, int $prio = 10 ): void {
	global $hooks;
	$hooks[ $tag ][ $prio ][] = $cb;
}
function add_filter( string $tag, $cb, int $prio = 10 ): void {
	add_action( $tag, $cb, $prio );
}
function did_action( string $tag ): int {
	global $did_plugins_loaded;
	return ( 'plugins_loaded' === $tag && $did_plugins_loaded ) ? 1 : 0;
}
function esc_html( string $s ): string { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( string $s ): string { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( string $s ): string { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function __( string $s ): string { return $s; }

$root = dirname( __DIR__ );
require_once $root . '/ui/register.php';

$pass = 0;
$fail = 0;
$assert = function ( bool $ok, string $label ) use ( &$pass, &$fail ): void {
	if ( $ok ) {
		$pass++;
	} else {
		$fail++;
		fwrite( STDERR, "FAIL: {$label}\n" );
	}
};

// Create a fake older kit copy in /tmp so we can verify version selection.
$old_dir = sys_get_temp_dir() . '/asp-old-kit-' . getmypid();
@mkdir( $old_dir . '/ui', 0777, true );
file_put_contents( $old_dir . '/VERSION', "0.1.0\n" );
file_put_contents( $old_dir . '/ui/load.php', "<?php throw new RuntimeException('older kit should not load');\n" );

// Register older first, then newer (real kit 0.2.0).
artspeak_admin_ui_register( $old_dir, 'https://example.test/old/' );
artspeak_admin_ui_register( $root, 'https://example.test/new/' );

$assert( ! class_exists( '\\ArtSpeak\\Framework\\UI\\Panel', false ), 'kit is deferred until plugins_loaded' );
$assert( isset( $hooks['plugins_loaded'][5] ), 'boot hooked on plugins_loaded:5' );

// Fire plugins_loaded:5
$did_plugins_loaded = true;
foreach ( $hooks['plugins_loaded'][5] as $cb ) {
	call_user_func( $cb );
}

$assert( class_exists( '\\ArtSpeak\\Framework\\UI\\Panel', false ), 'Panel loaded from newest candidate' );
$assert( ARTSPEAK_FRAMEWORK_PATH === rtrim( $root, '/' ) . '/', 'ARTSPEAK_FRAMEWORK_PATH points to newest candidate' );
$assert( ARTSPEAK_FRAMEWORK_URL === 'https://example.test/new/', 'ARTSPEAK_FRAMEWORK_URL points to newest candidate' );
$assert( artspeak_admin_ui_version() === '0.3.0', 'artspeak_admin_ui_version returns 0.3.0' );
$assert( isset( $hooks['admin_enqueue_scripts'][10] ) && count( $hooks['admin_enqueue_scripts'][10] ) === 1, 'enqueue hooked once' );
$assert( isset( $hooks['admin_body_class'][10] ) && count( $hooks['admin_body_class'][10] ) === 1, 'body_class hooked once' );

// Registering another copy after boot must not fatal or double-hook.
artspeak_admin_ui_register( $old_dir, 'https://example.test/old2/', '0.0.5' );
$assert( count( $hooks['admin_enqueue_scripts'][10] ) === 1, 'enqueue still hooked once after late register' );

// Direct require of ui/load.php must be a no-op when Panel already exists.
require $root . '/ui/load.php';
$assert( true, 're-requiring ui/load.php did not fatal' );

// Test Panel::masthead()
ob_start();
\ArtSpeak\Framework\UI\Panel::masthead( array(
	'product' => 'Haven Content',
	'kicker'  => 'site model',
	'nav'     => array(
		array( 'id' => 'setup', 'label' => 'Setup', 'url' => 'admin.php?page=haven-site' ),
		array( 'id' => 'org', 'label' => 'Organization', 'url' => 'admin.php?page=ak-haven-organization' ),
	),
	'current' => 'org',
) );
$mh = ob_get_clean();
$assert( str_contains( $mh, 'asp-masthead' ) && str_contains( $mh, 'Haven Content' ) && str_contains( $mh, 'is-active' ), 'Panel::masthead renders masthead and active tab' );

// Cleanup temp dir
@unlink( $old_dir . '/ui/load.php' );
@unlink( $old_dir . '/VERSION' );
@rmdir( $old_dir . '/ui' );
@rmdir( $old_dir );

echo "loader-test: {$pass} passed, {$fail} failed\n";
exit( $fail > 0 ? 1 : 0 );
