<?php
/**
 * Inline status notice (.asp-notice) for results and errors shown inside a kit screen.
 *
 * @package ArtSpeak_Framework
 */

declare( strict_types=1 );

namespace ArtSpeak\Framework\UI;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Notice {

	/**
	 * @param array<string, mixed> $args text, tone (success|info|warning|error). Errors are announced
	 *                                   with role="alert"; other tones use role="status".
	 */
	public static function render( array $args ): void {
		$tones = array( 'success', 'info', 'warning', 'error' );
		$tone  = (string) ( $args['tone'] ?? 'info' );
		$tone  = in_array( $tone, $tones, true ) ? $tone : 'info';
		$text  = (string) ( $args['text'] ?? '' );
		if ( '' === $text ) {
			return;
		}
		printf(
			'<div class="asp-notice asp-notice--%s" role="%s"><p>%s</p></div>',
			esc_attr( $tone ),
			'error' === $tone ? 'alert' : 'status',
			esc_html( $text )
		);
	}
}
