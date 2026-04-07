<?php
/**
 * QR Tab Plugin
 *
 * Injects a QR Code tab into the MODX manager resource editor
 * for resources whose template ID is listed in the qrtab.template_ids setting.
 *
 * Events: OnDocFormPrerender
 *
 * @package qrtab
 * @var modX $modx
 * @var array $scriptProperties
 */

if ($modx->event->name !== 'OnDocFormPrerender') return;

/* Get the resource being edited */
$resource = $modx->getOption('resource', $scriptProperties);
if (!$resource || !is_object($resource)) return;

/* Check template against allowed list */
$templateIds = $modx->getOption('qrtab.template_ids', null, '');
if (empty($templateIds)) return;

$allowed = array_map('trim', explode(',', $templateIds));
$allowed = array_filter($allowed, 'strlen');
$currentTemplate = (string) $resource->get('template');

if (!in_array($currentTemplate, $allowed, true)) return;

/* Load lexicon */
$modx->lexicon->load('qrtab:default');

/* Build the full live URL for this resource */
$resourceId = $resource->get('id');
$liveUrl = $modx->makeUrl($resourceId, '', '', 'full');

/* Gather settings */
$assetsUrl = $modx->getOption('qrtab.assets_url', null,
    $modx->getOption('assets_url') . 'components/qrtab/');
$connectorUrl = $assetsUrl . 'connector.php';

$config = array(
    'assetsUrl'    => $assetsUrl,
    'connectorUrl' => $connectorUrl,
    'resourceId'   => $resourceId,
    'liveUrl'      => $liveUrl,
    'qrSize'       => (int) $modx->getOption('qrtab.qr_size', null, 800),
    'qrPrefix'     => $modx->getOption('qrtab.qr_prefix', null, 'qrcode'),
);

/* Inject configuration and scripts */
$configJson = json_encode($config, JSON_UNESCAPED_SLASHES);

$modx->regClientStartupHTMLBlock("
<script>
    var QRTab = QRTab || {};
    QRTab.config = {$configJson};
</script>
");

$modx->regClientStartupScript($assetsUrl . 'js/mgr/qrtab.tab.js');
