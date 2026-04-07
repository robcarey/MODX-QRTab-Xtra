<?php
/**
 * QR Tab - System Settings transport data
 * Returns an array of modSystemSetting objects ready for packaging.
 * @package qrtab
 * @var modX $modx
 */

$settings = array();

// ── General ──────────────────────────────────────────────────────────────────

$settings['template_ids'] = $modx->newObject('modSystemSetting');
$settings['template_ids']->fromArray(array(
    'key'       => 'qrtab.template_ids',
    'value'     => '',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab',
), '', true, true);

$settings['output_path'] = $modx->newObject('modSystemSetting');
$settings['output_path']->fromArray(array(
    'key'       => 'qrtab.output_path',
    'value'     => 'assets/components/qrtab/generated/',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab',
), '', true, true);

$settings['error_correction'] = $modx->newObject('modSystemSetting');
$settings['error_correction']->fromArray(array(
    'key'       => 'qrtab.error_correction',
    'value'     => 'M',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab',
), '', true, true);

// ── QR Code Appearance ───────────────────────────────────────────────────────

$settings['qr_bg_color'] = $modx->newObject('modSystemSetting');
$settings['qr_bg_color']->fromArray(array(
    'key'       => 'qrtab.qr_bg_color',
    'value'     => '#FFFFFF',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_qrcode',
), '', true, true);

$settings['qr_pattern_color'] = $modx->newObject('modSystemSetting');
$settings['qr_pattern_color']->fromArray(array(
    'key'       => 'qrtab.qr_pattern_color',
    'value'     => '#000000',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_qrcode',
), '', true, true);

$settings['qr_finder_border_color'] = $modx->newObject('modSystemSetting');
$settings['qr_finder_border_color']->fromArray(array(
    'key'       => 'qrtab.qr_finder_border_color',
    'value'     => '#000000',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_qrcode',
), '', true, true);

$settings['qr_finder_eye_color'] = $modx->newObject('modSystemSetting');
$settings['qr_finder_eye_color']->fromArray(array(
    'key'       => 'qrtab.qr_finder_eye_color',
    'value'     => '#000000',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_qrcode',
), '', true, true);

$settings['qr_logo_file'] = $modx->newObject('modSystemSetting');
$settings['qr_logo_file']->fromArray(array(
    'key'       => 'qrtab.qr_logo_file',
    'value'     => '',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_qrcode',
), '', true, true);

$settings['qr_prefix'] = $modx->newObject('modSystemSetting');
$settings['qr_prefix']->fromArray(array(
    'key'       => 'qrtab.qr_prefix',
    'value'     => 'qrcode',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_qrcode',
), '', true, true);

$settings['qr_size'] = $modx->newObject('modSystemSetting');
$settings['qr_size']->fromArray(array(
    'key'       => 'qrtab.qr_size',
    'value'     => '800',
    'xtype'     => 'numberfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_qrcode',
), '', true, true);

// ── QR Code Style ────────────────────────────────────────────────────────────

$settings['qr_dot_style'] = $modx->newObject('modSystemSetting');
$settings['qr_dot_style']->fromArray(array(
    'key'       => 'qrtab.qr_dot_style',
    'value'     => 'square',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_style',
), '', true, true);

$settings['qr_dot_radius'] = $modx->newObject('modSystemSetting');
$settings['qr_dot_radius']->fromArray(array(
    'key'       => 'qrtab.qr_dot_radius',
    'value'     => '0.45',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_style',
), '', true, true);

$settings['qr_connect_paths'] = $modx->newObject('modSystemSetting');
$settings['qr_connect_paths']->fromArray(array(
    'key'       => 'qrtab.qr_connect_paths',
    'value'     => '0',
    'xtype'     => 'combo-boolean',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_style',
), '', true, true);

$settings['qr_draw_light_modules'] = $modx->newObject('modSystemSetting');
$settings['qr_draw_light_modules']->fromArray(array(
    'key'       => 'qrtab.qr_draw_light_modules',
    'value'     => '1',
    'xtype'     => 'combo-boolean',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_style',
), '', true, true);

$settings['qr_quiet_zone'] = $modx->newObject('modSystemSetting');
$settings['qr_quiet_zone']->fromArray(array(
    'key'       => 'qrtab.qr_quiet_zone',
    'value'     => '2',
    'xtype'     => 'numberfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_style',
), '', true, true);

$settings['qr_anti_alias'] = $modx->newObject('modSystemSetting');
$settings['qr_anti_alias']->fromArray(array(
    'key'       => 'qrtab.qr_anti_alias',
    'value'     => 'circle',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_style',
), '', true, true);

$settings['qr_svg_defs'] = $modx->newObject('modSystemSetting');
$settings['qr_svg_defs']->fromArray(array(
    'key'       => 'qrtab.qr_svg_defs',
    'value'     => '',
    'xtype'     => 'textarea',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_style',
), '', true, true);

// ── Gradient ─────────────────────────────────────────────────────────────────

$settings['qr_gradient_enabled'] = $modx->newObject('modSystemSetting');
$settings['qr_gradient_enabled']->fromArray(array(
    'key'       => 'qrtab.qr_gradient_enabled',
    'value'     => '0',
    'xtype'     => 'combo-boolean',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_gradient',
), '', true, true);

$settings['qr_gradient_start'] = $modx->newObject('modSystemSetting');
$settings['qr_gradient_start']->fromArray(array(
    'key'       => 'qrtab.qr_gradient_start',
    'value'     => '#000000',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_gradient',
), '', true, true);

$settings['qr_gradient_end'] = $modx->newObject('modSystemSetting');
$settings['qr_gradient_end']->fromArray(array(
    'key'       => 'qrtab.qr_gradient_end',
    'value'     => '#333333',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_gradient',
), '', true, true);

$settings['qr_gradient_direction'] = $modx->newObject('modSystemSetting');
$settings['qr_gradient_direction']->fromArray(array(
    'key'       => 'qrtab.qr_gradient_direction',
    'value'     => 'diagonal',
    'xtype'     => 'textfield',
    'namespace' => PKG_NAMESPACE,
    'area'      => 'qrtab_gradient',
), '', true, true);

return $settings;
