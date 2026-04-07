<?php
/**
 * QR Tab - Transport Package Builder
 *
 * Usage (browser): build.page.html -> click "Build MODX 2.x"
 * Usage (CLI):     php _build/build.transport.php
 *
 * Vehicle install ORDER matters:
 *   1. Category       (object vehicle)
 *   2. Namespace      (object vehicle)
 *   3. System settings (object vehicles)
 *   4. Core files     (file vehicle)
 *   5. Assets files   (file vehicle)
 *   6. Plugin         (object vehicle — resolvers run here, AFTER files exist)
 *
 * @package qrtab
 */

// ── Target version ─────────────────────────────────────────────────────────────
$isCli   = (php_sapi_name() === 'cli');
$modxVer = 2;

if ($isCli) {
    foreach ($argv as $arg) {
        if ($arg === '--v3') { $modxVer = 3; break; }
    }
} else {
    $modxVer = isset($_GET['modx_ver']) ? (int) $_GET['modx_ver'] : 2;
    header('Content-Type: text/html; charset=utf-8');
    if (ob_get_level()) ob_end_flush();
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><style>
body{background:#0d1117;color:#c9d1d9;font:13px/1.7 "Courier New",monospace;margin:0;padding:16px;}
</style></head><body><pre>';
    flush();
}

if ($modxVer === 3) {
    echo "MODX 3.x build not yet implemented.\n";
    if (!$isCli) echo '</pre></body></html>';
    exit(0);
}

// ── Bootstrap ─────────────────────────────────────────────────────────────────
ini_set('display_errors', 1);
error_reporting(E_ALL);

$modxRoot = realpath(dirname(__FILE__) . '/../../') . DIRECTORY_SEPARATOR;
if (!file_exists($modxRoot . 'config.core.php')) {
    die('ERROR: config.core.php not found at ' . $modxRoot);
}

require_once $modxRoot . 'config.core.php';
require_once MODX_CORE_PATH . 'model/modx/modx.class.php';

$modx = new modX();
$modx->initialize('mgr');
$modx->setLogLevel(modX::LOG_LEVEL_INFO);
$modx->setLogTarget('ECHO');
flush();

echo "\n=======================================================\n";
echo " QR Tab — Building MODX 2.x Transport Package\n";
echo "=======================================================\n\n";

require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'build.config.php';

require_once MODX_CORE_PATH . 'model/modx/transport/modtransportpackage.class.php';
if (!class_exists('modPackageBuilder')) {
    require_once MODX_CORE_PATH . 'model/modx/transport/modpackagebuilder.class.php';
}

$builder = new modPackageBuilder($modx);
$builder->createPackage(PKG_NAME_LOWER, PKG_VERSION, PKG_RELEASE);

echo "Package: " . PKG_NAME . " " . PKG_VERSION . "-" . PKG_RELEASE . "\n\n";

// ── 1. Namespace ──────────────────────────────────────────────────────────────
echo "Adding namespace...\n";
$namespace = $modx->newObject('modNamespace');
$namespace->set('name',        PKG_NAMESPACE);
$namespace->set('path',        '{core_path}components/' . PKG_NAME_LOWER . '/');
$namespace->set('assets_path', '{assets_path}components/' . PKG_NAME_LOWER . '/');

$builder->putVehicle($builder->createVehicle($namespace, array(
    xPDOTransport::UNIQUE_KEY    => 'name',
    xPDOTransport::UPDATE_OBJECT => true,
    xPDOTransport::PRESERVE_KEYS => true,
)));

// ── 3. System Settings ────────────────────────────────────────────────────────
echo "Adding system settings...\n";
$settings = include BUILD_PATH . 'data' . DIRECTORY_SEPARATOR . 'transport.settings.php';
foreach ($settings as $setting) {
    $builder->putVehicle($builder->createVehicle($setting, array(
        xPDOTransport::UNIQUE_KEY    => 'key',
        xPDOTransport::UPDATE_OBJECT => false,
        xPDOTransport::PRESERVE_KEYS => true,
    )));
}

// ── 4. Core files ─────────────────────────────────────────────────────────────
echo "Adding core files...\n";
$builder->putVehicle($builder->createVehicle(
    array(
        'source' => CORE_PATH,
        'target' => "return MODX_CORE_PATH . 'components/';",
    ),
    array('vehicle_class' => 'xPDOFileVehicle')
));

// ── 5. Assets files ───────────────────────────────────────────────────────────
echo "Adding assets files...\n";
$builder->putVehicle($builder->createVehicle(
    array(
        'source' => PKG_ROOT . 'assets' . DIRECTORY_SEPARATOR . 'components' . DIRECTORY_SEPARATOR . PKG_NAME_LOWER . DIRECTORY_SEPARATOR,
        'target' => "return MODX_ASSETS_PATH . 'components/';",
    ),
    array('vehicle_class' => 'xPDOFileVehicle')
));

// ── 6. Category + Plugin (with resolvers) ───────────────────────────────────
// The plugin is a RELATED_OBJECT on the category vehicle so that MODX
// assigns the correct category ID at install time. Resolvers are attached
// to the category vehicle — they run on BOTH install and uninstall.
echo "Adding category + plugin (with resolvers)...\n";

$category = $modx->newObject('modCategory');
$category->set('category', 'QR-Tab');

// Build the plugin object
$plugin = $modx->newObject('modPlugin');
$plugin->set('name',        'QRTab');
$plugin->set('description', 'Renders a QR Code tab on configured resource templates in the MODX manager.');
$plugin->set('static',      false);
$plugin->set('property_preprocess', false);

// Strip opening PHP tag — MODX wraps plugincode in <?php automatically
$pluginCode = file_get_contents(CORE_PATH . 'elements/plugins/qrtab.plugin.php');
$pluginCode = preg_replace('/^<\?php\s*/', '', $pluginCode);
$plugin->set('plugincode', $pluginCode);

$event = $modx->newObject('modPluginEvent');
$event->set('event',       'OnDocFormPrerender');
$event->set('priority',    0);
$event->set('propertyset', 0);
$pluginEvents = array($event);
$plugin->addMany($pluginEvents, 'PluginEvents');

// Add the plugin as a related object on the category
$plugins = array($plugin);
$category->addMany($plugins, 'Plugins');

$categoryVehicle = $builder->createVehicle($category, array(
    xPDOTransport::UNIQUE_KEY    => 'category',
    xPDOTransport::UPDATE_OBJECT => true,
    xPDOTransport::PRESERVE_KEYS => false,
    xPDOTransport::RELATED_OBJECTS => true,
    xPDOTransport::RELATED_OBJECT_ATTRIBUTES => array(
        'Plugins' => array(
            xPDOTransport::UNIQUE_KEY    => 'name',
            xPDOTransport::UPDATE_OBJECT => true,
            xPDOTransport::PRESERVE_KEYS => false,
            xPDOTransport::RELATED_OBJECTS => true,
            xPDOTransport::RELATED_OBJECT_ATTRIBUTES => array(
                'PluginEvents' => array(
                    xPDOTransport::UNIQUE_KEY    => array('pluginid', 'event'),
                    xPDOTransport::PRESERVE_KEYS => true,
                    xPDOTransport::UPDATE_OBJECT => true,
                ),
            ),
        ),
    ),
));

// Resolver: config.core.php + output directory
$categoryVehicle->resolve('php', array('source' => BUILD_PATH . 'resolvers' . DIRECTORY_SEPARATOR . 'resolve.config.php'));
$builder->putVehicle($categoryVehicle);

// ── Package attributes ────────────────────────────────────────────────────────
$builder->setPackageAttributes(array(
    'changelog' => file_exists(CORE_PATH . 'docs/changelog.txt') ? file_get_contents(CORE_PATH . 'docs/changelog.txt') : '',
    'license'   => file_exists(CORE_PATH . 'docs/license.txt')   ? file_get_contents(CORE_PATH . 'docs/license.txt')   : 'MIT',
    'readme'    => file_exists(CORE_PATH . 'docs/readme.txt')    ? file_get_contents(CORE_PATH . 'docs/readme.txt')    : PKG_NAME . ' ' . PKG_VERSION,
));

// ── Pack ──────────────────────────────────────────────────────────────────────
echo "\nPacking...\n";
$builder->pack();

$packageName  = PKG_NAME_LOWER . '-' . PKG_VERSION . '-' . PKG_RELEASE . '.transport.zip';
$packagesPath = MODX_CORE_PATH . 'packages' . DIRECTORY_SEPARATOR;

// ── Write version.json ───────────────────────────────────────────────────────
$versionJsonPath = PKG_ROOT . 'version.json';
$versionJson     = json_encode(array(
    'name'    => PKG_NAME,
    'version' => PKG_VERSION . '-' . PKG_RELEASE,
), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";

if (file_put_contents($versionJsonPath, $versionJson) !== false) {
    echo "\nversion.json updated: " . PKG_VERSION . "-" . PKG_RELEASE . "\n";
} else {
    echo "\nWARNING: Could not write version.json\n";
}

// ── Auto-increment patch for next build ───────────────────────────────────────
$nextPatch       = $pkg_version_patch + 1;
$versionFilePath = BUILD_PATH . 'version.inc.php';
$versionContent  = <<<PHP
<?php
/**
 * QR Tab — Current package version
 * Auto-updated by build.transport.php after each successful build.
 * Edit major/minor/release manually; patch increments automatically.
 */
\$pkg_version_major = {$pkg_version_major};
\$pkg_version_minor = {$pkg_version_minor};
\$pkg_version_patch = {$nextPatch};
\$pkg_release       = '{$pkg_release}';
PHP;

if (file_put_contents($versionFilePath, $versionContent) !== false) {
    echo "version.inc.php updated: " . PKG_VERSION . " -> "
        . $pkg_version_major . '.' . $pkg_version_minor . '.' . $nextPatch . " (next build)\n";
} else {
    echo "\nWARNING: Could not write version.inc.php\n";
}

echo "\n=======================================================\n";
echo " Done! Built: " . PKG_VERSION . "-" . PKG_RELEASE . "\n";
echo " File: " . $packagesPath . $packageName . "\n";
echo "=======================================================\n";

if (!$isCli) echo '</pre></body></html>';
