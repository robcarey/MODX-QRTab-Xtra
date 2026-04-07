<?php
/**
 * QR Tab - Config Resolver
 *
 * Creates the config.core.php file in the assets connector directory
 * and ensures the generated output directory exists.
 *
 * @package qrtab
 * @var xPDOObject $object
 */
if ($object->xpdo) {
    $modx =& $object->xpdo;

    switch ($options[xPDOTransport::PACKAGE_ACTION]) {
        case xPDOTransport::ACTION_INSTALL:
        case xPDOTransport::ACTION_UPGRADE:
            /* Create config.core.php for the connector */
            $assetsPath = MODX_ASSETS_PATH . 'components/qrtab/';
            $configFile = $assetsPath . 'config.core.php';

            /* Always write config.core.php with the target site's paths */
            $content = '<?php' . "\n"
                . "define('MODX_CORE_PATH', '" . MODX_CORE_PATH . "');\n"
                . "define('MODX_CONFIG_KEY', '" . MODX_CONFIG_KEY . "');\n";
            @file_put_contents($configFile, $content);
            $modx->log(modX::LOG_LEVEL_INFO, '[QRTab] Written config.core.php');

            /* Ensure generated output directory exists */
            $outputPath = $modx->getOption('qrtab.output_path', null,
                'assets/components/qrtab/generated/');
            $fullOutputPath = MODX_BASE_PATH . $outputPath;
            if (!is_dir($fullOutputPath)) {
                @mkdir($fullOutputPath, 0755, true);
                $modx->log(modX::LOG_LEVEL_INFO, '[QRTab] Created output directory: ' . $fullOutputPath);
            }
            break;

        case xPDOTransport::ACTION_UNINSTALL:
            /* Optionally clean up config.core.php */
            $configFile = MODX_ASSETS_PATH . 'components/qrtab/config.core.php';
            if (file_exists($configFile)) {
                @unlink($configFile);
            }
            break;
    }
}
return true;
