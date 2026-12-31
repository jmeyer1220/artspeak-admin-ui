<?php
/**
 * Deferred, version-aware loader for vendored copies of artspeak-admin-ui.
 *
 * Multiple ArtSpeak plugins can each bundle a copy of this kit and call:
 *
 *   require_once __DIR__ . '/vendor/artspeak-admin-ui/ui/register.php';
 *   artspeak_admin_ui_register(
 *       plugin_dir_path( __FILE__ ) . 'vendor/artspeak-admin-ui/',
 *       plugin_dir_url( __FILE__ ) . 'vendor/artspeak-admin-ui/'
 *   );
 *
 * Registration collects every candidate and loads the newest version once on
 * `plugins_loaded` (priority 5), avoiding duplicate-class fatals.
 *
 * @package ArtSpeak_Framework
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'artspeak_admin_ui_register' ) ) {

	/**
	 * Register a bundled copy of artspeak-admin-ui as a candidate.
	 *
	 * @param string $path    Absolute filesystem path to the kit root (contains ui/ and assets/).
	 * @param string $url     Public URL to the kit root.
	 * @param string $version Optional semver string. Defaults to the kit's VERSION file.
	 */
	function artspeak_admin_ui_register( string $path, string $url, string $version = '' ): void {
		$path = rtrim( $path, '/\\' ) . '/';
		$url  = rtrim( $url, '/' ) . '/';

		if ( '' === $version ) {
			$ver_file = $path . 'VERSION';
			if ( is_readable( $ver_file ) ) {
				$version = trim( (string) file_get_contents( $ver_file ) );
			}
		}
		if ( '' === $version ) {
			$version = '0.0.0';
		}

		if ( ! isset( $GLOBALS['artspeak_admin_ui_candidates'] ) || ! is_array( $GLOBALS['artspeak_admin_ui_candidates'] ) ) {
			$GLOBALS['artspeak_admin_ui_candidates'] = array();
		}

		$GLOBALS['artspeak_admin_ui_candidates'][] = array(
			'version' => $version,
			'path'    => $path,
			'url'     => $url,
		);

		if ( function_exists( 'did_action' ) && did_action( 'plugins_loaded' ) ) {
			artspeak_admin_ui_boot();
			return;
		}

		if ( empty( $GLOBALS['artspeak_admin_ui_hooked'] ) && function_exists( 'add_action' ) ) {
			$GLOBALS['artspeak_admin_ui_hooked'] = true;
			add_action( 'plugins_loaded', 'artspeak_admin_ui_boot', 5 );
		}
	}

	/**
	 * Boot the highest-version registered candidate (or reuse an already-loaded copy).
	 */
	function artspeak_admin_ui_boot(): bool {
		if ( class_exists( '\\ArtSpeak\\Framework\\UI\\Panel', false ) && class_exists( '\\ArtSpeak\\Framework\\UI\\Table', false ) && class_exists( '\\ArtSpeak\\Framework\\UI\\ChoiceField', false ) && class_exists( '\\ArtSpeak\\Framework\\UI\\Button', false ) && class_exists( '\\ArtSpeak\\Framework\\UI\\Badge', false ) && class_exists( '\\ArtSpeak\\Framework\\UI\\Link', false ) && class_exists( '\\ArtSpeak\\Framework\\UI\\Notice', false ) ) {
			artspeak_admin_ui_hook_assets();
			return true;
		}

		$candidates = $GLOBALS['artspeak_admin_ui_candidates'] ?? array();
		if ( ! is_array( $candidates ) || array() === $candidates ) {
			return false;
		}

		$winner = null;
		foreach ( $candidates as $candidate ) {
			if ( ! is_array( $candidate ) || empty( $candidate['path'] ) ) {
				continue;
			}
			$loader = $candidate['path'] . 'ui/load.php';
			if ( ! is_readable( $loader ) ) {
				continue;
			}
			if ( null === $winner || version_compare( (string) $candidate['version'], (string) $winner['version'], '>' ) ) {
				$winner = $candidate;
			}
		}

		if ( null === $winner ) {
			return false;
		}

		if ( ! defined( 'ARTSPEAK_FRAMEWORK_PATH' ) ) {
			define( 'ARTSPEAK_FRAMEWORK_PATH', (string) $winner['path'] );
		}
		if ( ! defined( 'ARTSPEAK_FRAMEWORK_URL' ) ) {
			define( 'ARTSPEAK_FRAMEWORK_URL', (string) $winner['url'] );
		}
		if ( ! defined( 'ARTSPEAK_ADMIN_UI_VERSION' ) ) {
			define( 'ARTSPEAK_ADMIN_UI_VERSION', (string) $winner['version'] );
		}
		if ( ! defined( 'ARTSPEAK_FRAMEWORK_VERSION' ) ) {
			define( 'ARTSPEAK_FRAMEWORK_VERSION', (string) $winner['version'] );
		}

		$GLOBALS['artspeak_admin_ui_loaded'] = $winner;

		require_once (string) $winner['path'] . 'ui/load.php';

		if ( class_exists( '\\ArtSpeak\\Framework\\UI\\Panel', false ) ) {
			artspeak_admin_ui_hook_assets();
			return true;
		}

		return false;
	}

	/**
	 * Hook Panel asset enqueueing and body class once.
	 */
	function artspeak_admin_ui_hook_assets(): void {
		if ( ! empty( $GLOBALS['artspeak_admin_ui_assets_hooked'] ) ) {
			return;
		}
		if ( ! function_exists( 'add_action' ) || ! function_exists( 'add_filter' ) ) {
			return;
		}
		$GLOBALS['artspeak_admin_ui_assets_hooked'] = true;
		add_action( 'admin_enqueue_scripts', array( '\\ArtSpeak\\Framework\\UI\\Panel', 'enqueue' ) );
		add_filter( 'admin_body_class', array( '\\ArtSpeak\\Framework\\UI\\Panel', 'body_class' ) );
	}

	/**
	 * Return the version string of the loaded kit, or '' if not loaded via this loader.
	 */
	function artspeak_admin_ui_version(): string {
		if ( isset( $GLOBALS['artspeak_admin_ui_loaded']['version'] ) ) {
			return (string) $GLOBALS['artspeak_admin_ui_loaded']['version'];
		}
		return defined( 'ARTSPEAK_ADMIN_UI_VERSION' ) ? (string) ARTSPEAK_ADMIN_UI_VERSION : '';
	}
}
