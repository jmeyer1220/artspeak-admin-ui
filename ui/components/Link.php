<?php
/**
 * Quiet navigation link (.asp-link).
 *
 * @package ArtSpeak_Framework
 */

declare( strict_types=1 );

namespace ArtSpeak\Framework\UI;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Link {

	/** @param array<string, mixed> $args label, href, aria */
	public static function render( array $args ): void {
		$aria = (string) ( $args['aria'] ?? '' );
		printf(
			'<a class="asp-link" href="%s"%s>%s</a>',
			esc_url( (string) ( $args['href'] ?? '' ) ),
			'' !== $aria ? ' aria-label="' . esc_attr( $aria ) . '"' : '',
			esc_html( (string) ( $args['label'] ?? '' ) )
		);
	}
}
