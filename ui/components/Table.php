<?php
/**
 * Data table (.asp-table) with numeric and mono cells and an empty state.
 *
 * @package ArtSpeak_Framework
 */

declare( strict_types=1 );

namespace ArtSpeak\Framework\UI;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Table {

	/**
	 * Columns: key => label, or key => array( 'label' => string, 'num' => bool, 'mono' => bool ).
	 * Rows: list of key => scalar. Cell text is escaped; pass trusted HTML only through the
	 * 'html' key of a row array( key => array( 'html' => string ) ) after escaping it yourself.
	 *
	 * @param array<string, string|array<string, mixed>> $columns
	 * @param array<int, array<string, mixed>>           $rows
	 */
	public static function render( array $columns, array $rows, string $empty = '', string $caption = '' ): void {
		if ( ! $rows && '' !== $empty ) {
			echo '<p class="asp-empty">' . esc_html( $empty ) . '</p>';
			return;
		}
		echo '<div class="asp-table-wrap"><table class="asp-table asp-table--stack">';
		if ( '' !== $caption ) {
			echo '<caption class="screen-reader-text">' . esc_html( $caption ) . '</caption>';
		}
		echo '<thead><tr>';
		foreach ( $columns as $col ) {
			$col = is_array( $col ) ? $col : array( 'label' => $col );
			printf(
				'<th scope="col"%s>%s</th>',
				! empty( $col['num'] ) ? ' class="is-num"' : '',
				esc_html( (string) ( $col['label'] ?? '' ) )
			);
		}
		echo '</tr></thead><tbody>';
		foreach ( $rows as $row ) {
			echo '<tr>';
			foreach ( $columns as $key => $col ) {
				$col  = is_array( $col ) ? $col : array();
				$cell = $row[ $key ] ?? '';
				$html = is_array( $cell ) && isset( $cell['html'] ) ? (string) $cell['html'] : esc_html( is_scalar( $cell ) ? (string) $cell : '' );
				if ( ! empty( $col['mono'] ) ) {
					$html = '<span class="asp-table__mono">' . $html . '</span>';
				}
				$label = is_array( $columns[ $key ] ) ? (string) ( $columns[ $key ]['label'] ?? '' ) : (string) $columns[ $key ];
				printf( '<td%s data-label="%s">%s</td>', ! empty( $col['num'] ) ? ' class="is-num"' : '', esc_attr( $label ), $html ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
			}
			echo '</tr>';
		}
		echo '</tbody></table></div>';
	}

	/** Open a group of actions inside a table cell. */
	public static function actions_open(): void {
		echo '<div class="asp-table__actions">';
	}

	public static function actions_close(): void {
		echo '</div>';
	}

}
