<?php
/**
 * Accessible checkbox styled as an asp- toggle.
 *
 * @package ArtSpeak_Framework
 */

declare( strict_types=1 );

namespace ArtSpeak\Framework\UI;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ToggleField {

	public static function render( string $id, bool $on, string $class = '', string $aria = '' ): void {
		$classes = trim( 'asp-toggle__input ' . $class );
		echo '<label class="asp-toggle">';
		printf(
			'<input class="%s" type="checkbox" data-rule-id="%s"%s%s />',
			esc_attr( $classes ),
			esc_attr( $id ),
			$on ? ' checked' : '',
			'' !== $aria ? ' aria-label="' . esc_attr( sprintf( __( 'Enable %s', 'artspeak-framework' ), $aria ) ) . '"' : ''
		);
		echo '<span class="asp-toggle__track" aria-hidden="true"></span>';
		echo '</label>';
	}
}
