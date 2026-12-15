<?php
/**
 * Text input, search, or lined glossary textarea.
 *
 * @package ArtSpeak_Framework
 */

declare( strict_types=1 );

namespace ArtSpeak\Framework\UI;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class TextField {

	/**
	 * @param array<string, mixed> $args type, id, name, value, placeholder, class
	 */
	public static function render( array $args ): void {
		$type        = (string) ( $args['type'] ?? 'text' );
		$id          = (string) ( $args['id'] ?? '' );
		$name        = (string) ( $args['name'] ?? '' );
		$value       = (string) ( $args['value'] ?? '' );
		$placeholder = (string) ( $args['placeholder'] ?? '' );

		if ( 'textarea' === $type || 'glossary' === $type ) {
			$wrap    = 'glossary' === $type;
			$compact = ! empty( $args['compact'] );
			if ( $wrap ) {
				printf( '<div class="%s">', esc_attr( $compact ? 'asp-glossary asp-glossary--compact' : 'asp-glossary' ) );
			}
			printf(
				'<textarea%s%s%s>%s</textarea>',
				'' !== $id ? ' id="' . esc_attr( $id ) . '"' : '',
				'' !== $name ? ' name="' . esc_attr( $name ) . '"' : '',
				'' !== $placeholder ? ' placeholder="' . esc_attr( $placeholder ) . '"' : '',
				esc_textarea( $value )
			);
			if ( $wrap ) {
				echo '</div>';
			}
			return;
		}

		$input_type = in_array( $type, array( 'search', 'text', 'url', 'email' ), true ) ? $type : 'text';
		$class      = (string) ( $args['class'] ?? ( 'search' === $input_type ? '' : '' ) );
		printf(
			'<input type="%s"%s%s%s%s value="%s" />',
			esc_attr( $input_type ),
			'' !== $id ? ' id="' . esc_attr( $id ) . '"' : '',
			'' !== $name ? ' name="' . esc_attr( $name ) . '"' : '',
			'' !== $class ? ' class="' . esc_attr( $class ) . '"' : '',
			'' !== $placeholder ? ' placeholder="' . esc_attr( $placeholder ) . '"' : '',
			esc_attr( $value )
		);
	}
}
