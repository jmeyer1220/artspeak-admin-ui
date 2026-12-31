<?php
/**
 * Load asp- UI components safely (per-class guard so newer 0.2.0 components
 * still load even if an older plugin already defined Panel/Section).
 *
 * @package ArtSpeak_Framework
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

foreach (
	array(
		'Panel'       => 'Panel.php',
		'Tab'         => 'Tab.php',
		'Tabs'        => 'Tabs.php',
		'Section'     => 'Section.php',
		'FieldGroup'  => 'FieldGroup.php',
		'SelectField' => 'SelectField.php',
		'TextField'   => 'TextField.php',
		'ToggleField' => 'ToggleField.php',
		'ChoiceField' => 'ChoiceField.php',
		'Button'      => 'Button.php',
		'Table'       => 'Table.php',
		'Progress'    => 'Progress.php',
		'Diff'        => 'Diff.php',
		'Badge'       => 'Badge.php',
		'Link'        => 'Link.php',
		'Notice'      => 'Notice.php',
		'Dialog'      => 'Dialog.php',
	) as $artspeak_ui_class => $artspeak_ui_file
) {
	if ( ! class_exists( '\\ArtSpeak\\Framework\\UI\\' . $artspeak_ui_class, false ) ) {
		require_once __DIR__ . '/components/' . $artspeak_ui_file;
	}
}
