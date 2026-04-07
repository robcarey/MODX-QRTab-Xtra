<?php
/**
 * QR Tab Connector
 * @package qrtab
 */
require_once dirname(__FILE__) . '/config.core.php';
require_once MODX_CORE_PATH . 'config/' . MODX_CONFIG_KEY . '.inc.php';
require_once MODX_CONNECTORS_PATH . 'index.php';

$corePath = $modx->getOption('qrtab.core_path', null,
    $modx->getOption('core_path') . 'components/qrtab/');

$modx->lexicon->load('qrtab:default');

$modx->request->handleRequest(array(
    'processors_path' => $corePath . 'processors/',
    'location'        => '',
));
