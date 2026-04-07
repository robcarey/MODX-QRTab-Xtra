<?php
/**
 * QR Tab - Build Configuration
 *
 * Directory layout (relative to MODX root):
 *   _qrtab/_build/             <- this file lives here
 *   _qrtab/core/components/qrtab/
 *   _qrtab/assets/components/qrtab/
 *
 * MODX root is two levels up from this file:
 *   _build/ -> _qrtab/ -> [modx root]
 */

// ── Package metadata ─────────────────────────────────────────────────────────
define('PKG_NAME',       'QR Tab');
define('PKG_NAME_LOWER', 'qrtab');
define('PKG_NAMESPACE',  'qrtab');

// Version is managed in version.inc.php and auto-incremented by the build script.
require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'version.inc.php';
define('PKG_VERSION', $pkg_version_major . '.' . $pkg_version_minor . '.' . $pkg_version_patch);
define('PKG_RELEASE', $pkg_release);

// ── Directory paths ───────────────────────────────────────────────────────────
// Absolute path to the _qrtab/ root
define('PKG_ROOT',    realpath(dirname(__FILE__) . DIRECTORY_SEPARATOR . '..') . DIRECTORY_SEPARATOR);

// Absolute path to the MODX installation root
define('MODX_ROOT',   realpath(PKG_ROOT . '..') . DIRECTORY_SEPARATOR);

// Build directory
define('BUILD_PATH',  PKG_ROOT . '_build' . DIRECTORY_SEPARATOR);

// Source trees that will be copied into the transport package
define('CORE_PATH',   PKG_ROOT . 'core'   . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . PKG_NAME_LOWER . DIRECTORY_SEPARATOR);
define('ASSETS_PATH', PKG_ROOT . 'assets' . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . PKG_NAME_LOWER . DIRECTORY_SEPARATOR);
