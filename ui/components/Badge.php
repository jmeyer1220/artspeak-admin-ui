<?php
/**
 * Status badge (.asp-pill) for active, neutral, warning and error states.
 *
 * @package ArtSpeak_Framework
 */

declare( strict_types=1 );

namespace ArtSpeak\Framework\UI;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Badge {

	/** @param array<string, mixed> $args label, tone (neutral|success|warning|error) */
	public static function render( array $args ): void {
		$tones = array(
			'neutral' => 'asp-pill--neutral',
			'success' => 'warn',
			'warning' => 'info',
			'error'   => 'fix',
		);
		$tone  = (string) ( $args['tone'] ?? 'neutral' );
		$class = $tones[ $tone ] ?? $tones['neutral'];
		printf(
			'<span class="asp-pill %s">%s</span>',
			esc_attr( $class ),
			esc_html( (string) ( $args['label'] ?? '' ) )
		);
	}
}
