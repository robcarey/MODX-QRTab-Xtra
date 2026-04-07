<?php
/**
 * QR Tab - Generate Processor
 *
 * Uses chillerlan/php-qrcode via QrtabQRGenerator to produce
 * server-side SVG and PNG QR code files.
 *
 * @package qrtab
 */
class QRTabGenerateProcessor extends modProcessor
{
    public function checkPermissions()
    {
        return $this->modx->hasPermission('save_document');
    }

    public function process()
    {
        $resourceId = (int) $this->getProperty('resource_id', 0);
        if ($resourceId < 1) {
            return $this->failure($this->modx->lexicon('qrtab.error'));
        }

        $resource = $this->modx->getObject('modResource', $resourceId);
        if (!$resource) {
            return $this->failure($this->modx->lexicon('qrtab.error'));
        }

        $liveUrl = $this->modx->makeUrl($resourceId, '', '', 'full');
        if (empty($liveUrl)) {
            return $this->failure($this->modx->lexicon('qrtab.no_url'));
        }

        $corePath = $this->modx->getOption('qrtab.core_path', null,
            $this->modx->getOption('core_path') . 'components/qrtab/');

        require_once $corePath . 'lib/QrtabQRGenerator.php';

        try {
            $generator = new QrtabQRGenerator($this->modx);
            $force = (bool) $this->getProperty('force', false);

            // Skip generation if files exist and URL hasn't changed
            if (!$force && !$generator->needsRegeneration($liveUrl, $resourceId)) {
                $result = $generator->getFileUrls($resourceId);
                $result['svg_content'] = $generator->getSvgContent($resourceId);
                $result['cached'] = true;
                return $this->success('', $result);
            }

            $result = $generator->generate($liveUrl, $resourceId);
        } catch (\Exception $e) {
            $this->modx->log(\modX::LOG_LEVEL_ERROR, '[QRTab] Generation failed: ' . $e->getMessage());
            return $this->failure($this->modx->lexicon('qrtab.save_error'));
        }

        return $this->success('', $result);
    }
}

return 'QRTabGenerateProcessor';
