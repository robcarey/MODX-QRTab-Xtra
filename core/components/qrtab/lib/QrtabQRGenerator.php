<?php
/**
 * QR Tab - QR Code Generator
 *
 * Wraps the chillerlan/php-qrcode library to produce branded QR codes
 * with custom finder-pattern colours and optional centred logo.
 *
 * @package qrtab
 */

require_once __DIR__ . '/vendor/autoload.php';

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Data\QRMatrix;

class QrtabQRGenerator
{
    /** @var modX */
    protected $modx;

    /** @var int QR image dimension in pixels (square) */
    protected $size = 800;

    /** @var string|null Hex background colour, null = transparent */
    protected $bgColor = '#FFFFFF';

    /** @var string Hex colour for data/timing/alignment/format/version modules */
    protected $patternColor = '#000000';

    /** @var string Hex colour for the outer border of the three finder patterns */
    protected $finderBorderColor = '#000000';

    /** @var string Hex colour for the 3×3 centre eye of the finder patterns */
    protected $finderEyeColor = '#000000';

    /** @var string Relative server path to a square SVG logo file (or empty) */
    protected $logoFile = '';

    /** @var string Filename prefix for generated files */
    protected $prefix = 'qrcode';

    /** @var bool Whether to draw modules as circles */
    protected $circularModules = false;

    /** @var float Circle radius when using circular modules (0.1–0.5) */
    protected $circleRadius = 0.45;

    /** @var bool Whether to connect SVG paths */
    protected $connectPaths = false;

    /** @var bool Whether to draw light (background) modules */
    protected $drawLightModules = true;

    /** @var int Quiet zone size in modules */
    protected $quietzoneSize = 2;

    /** @var string Custom SVG defs markup */
    protected $svgDefs = '';

    /** @var string Anti-aliasing mode: always, circle, square, never */
    protected $antiAlias = 'circle';

    /** @var bool Whether gradient mode is enabled */
    protected $gradientEnabled = false;

    /** @var string Gradient start colour */
    protected $gradientStart = '#000000';

    /** @var string Gradient end colour */
    protected $gradientEnd = '#333333';

    /** @var string Gradient direction: diagonal, horizontal, vertical, radial */
    protected $gradientDirection = 'diagonal';

    /** @var string Absolute path to the output directory */
    protected $outputDir;

    /** @var string Web-accessible URL to the output directory */
    protected $outputUrl;

    /**
     * @param modX $modx
     */
    public function __construct($modx)
    {
        $this->modx = $modx;
        $this->loadSettings();
    }

    /**
     * Read QR-related system settings from MODX.
     */
    protected function loadSettings()
    {
        $basePath  = $this->modx->getOption('base_path');
        $baseUrl   = $this->modx->getOption('site_url');
        $outputRel = $this->modx->getOption('qrtab.output_path', null,
            'assets/components/qrtab/generated/');
        $outputRel = rtrim($outputRel, '/') . '/';

        $this->outputDir = $basePath . $outputRel;
        $this->outputUrl = $baseUrl . $outputRel;

        $this->prefix            = $this->modx->getOption('qrtab.qr_prefix', null, 'qrcode');
        $this->size              = (int) $this->modx->getOption('qrtab.qr_size', null, 800);
        $this->bgColor           = $this->modx->getOption('qrtab.qr_bg_color', null, '#FFFFFF');
        $this->patternColor      = $this->modx->getOption('qrtab.qr_pattern_color', null, '#000000');
        $this->finderBorderColor = $this->modx->getOption('qrtab.qr_finder_border_color', null, '#000000');
        $this->finderEyeColor    = $this->modx->getOption('qrtab.qr_finder_eye_color', null, '#000000');
        $this->logoFile          = $this->modx->getOption('qrtab.qr_logo_file', null, '');

        // Style settings (v5 features)
        $dotStyle = strtolower($this->modx->getOption('qrtab.qr_dot_style', null, 'square'));
        $this->circularModules   = ($dotStyle === 'circle');
        $this->circleRadius      = (float) $this->modx->getOption('qrtab.qr_dot_radius', null, 0.45);
        $this->circleRadius      = max(0.1, min(0.5, $this->circleRadius));
        $this->connectPaths      = (bool) $this->modx->getOption('qrtab.qr_connect_paths', null, false);
        $this->drawLightModules  = (bool) $this->modx->getOption('qrtab.qr_draw_light_modules', null, true);
        $this->quietzoneSize     = (int) $this->modx->getOption('qrtab.qr_quiet_zone', null, 2);
        $this->quietzoneSize     = max(0, min(10, $this->quietzoneSize));
        $this->svgDefs           = $this->modx->getOption('qrtab.qr_svg_defs', null, '');
        $this->antiAlias         = strtolower($this->modx->getOption('qrtab.qr_anti_alias', null, 'circle'));

        // Gradient settings
        $this->gradientEnabled   = (bool) $this->modx->getOption('qrtab.qr_gradient_enabled', null, false);
        $this->gradientStart     = $this->modx->getOption('qrtab.qr_gradient_start', null, '#000000');
        $this->gradientEnd       = $this->modx->getOption('qrtab.qr_gradient_end', null, '#333333');
        $this->gradientDirection = strtolower($this->modx->getOption('qrtab.qr_gradient_direction', null, 'diagonal'));

        // Enforce fallback to black for empty colour values
        if (empty($this->patternColor))      $this->patternColor      = '#000000';
        if (empty($this->finderBorderColor)) $this->finderBorderColor = '#000000';
        if (empty($this->finderEyeColor))    $this->finderEyeColor    = '#000000';

        // Empty background = transparent (stored as null internally)
        if (empty($this->bgColor)) {
            $this->bgColor = null;
        }
    }

    // ── Public API ───────────────────────────────────────────────────────────────

    /**
     * Generate SVG and PNG QR code files for a given URL and resource ID.
     *
     * @param  string $url        Full resource URL to encode
     * @param  int    $resourceId MODX resource ID
     * @return array  {svg_url, png_url, svg_content}
     */
    public function generate($url, $resourceId)
    {
        $this->ensureOutputDir();

        $svgPath = $this->getSvgPath($resourceId);
        $pngPath = $this->getPngPath($resourceId);

        // Render SVG (the single authoritative output)
        $this->_logoModules = 0;
        $svgContent = $this->renderSVG($url, true);
        file_put_contents($svgPath, $svgContent);

        // Convert SVG to PNG via Node sharp-cli (pixel-perfect match)
        $pngUrl = '';
        $pngConverted = $this->convertSvgToPng($svgPath, $pngPath, $this->size);
        if ($pngConverted) {
            $pngUrl = $this->outputUrl . $this->getFilename($resourceId, 'png');
        }

        // Write sidecar file with the URL used for this generation
        $this->saveUrlFile($url, $resourceId);

        return [
            'svg_url'     => $this->outputUrl . $this->getFilename($resourceId, 'svg'),
            'png_url'     => $pngUrl,
            'svg_content' => $svgContent,
        ];
    }

    /**
     * Check whether QR files already exist for a resource.
     */
    public function filesExist($resourceId)
    {
        return file_exists($this->getSvgPath($resourceId));
    }

    /**
     * Delete existing QR files for a resource.
     */
    public function deleteFiles($resourceId)
    {
        $svg = $this->getSvgPath($resourceId);
        $png = $this->getPngPath($resourceId);
        $url = $this->getUrlFilePath($resourceId);
        if (file_exists($svg)) @unlink($svg);
        if (file_exists($png)) @unlink($png);
        if (file_exists($url)) @unlink($url);
    }

    /**
     * Check whether regeneration is needed for a resource.
     *
     * Returns true if the QR files don't exist or the URL has changed
     * since last generation.
     *
     * @param  string $url        Current full URL for the resource
     * @param  int    $resourceId MODX resource ID
     * @return bool
     */
    public function needsRegeneration($url, $resourceId)
    {
        if (!$this->filesExist($resourceId)) {
            return true;
        }

        $urlFile = $this->getUrlFilePath($resourceId);
        if (!file_exists($urlFile)) {
            return true;
        }

        $storedUrl = trim(file_get_contents($urlFile));
        return ($storedUrl !== $url);
    }

    /**
     * Save the URL used for generation to the sidecar file.
     *
     * @param string $url
     * @param int    $resourceId
     */
    public function saveUrlFile($url, $resourceId)
    {
        $this->ensureOutputDir();
        file_put_contents($this->getUrlFilePath($resourceId), $url);
    }

    /**
     * Return URLs to existing files (without regenerating).
     */
    public function getFileUrls($resourceId)
    {
        return [
            'svg_url' => $this->outputUrl . $this->getFilename($resourceId, 'svg'),
            'png_url' => $this->outputUrl . $this->getFilename($resourceId, 'png'),
        ];
    }

    /**
     * Read the SVG content of an already-generated file.
     */
    public function getSvgContent($resourceId)
    {
        $path = $this->getSvgPath($resourceId);
        return file_exists($path) ? file_get_contents($path) : '';
    }

    // ── SVG Rendering ────────────────────────────────────────────────────────────

    /**
     * Generate a QR code as an SVG string.
     */
    protected function renderSVG($url, $autoDetect = false)
    {
        $hasLogo     = $this->hasLogo();
        $eccLevel    = $hasLogo ? QRCode::ECC_H : QRCode::ECC_M;
        $lightColor  = $this->bgColor ?? 'transparent';

        // Gradient overrides (SVG only — PNG uses solid colours)
        $svgPatternColor = $this->patternColor;
        $svgConnectPaths = $this->connectPaths;
        $svgDefs         = $this->svgDefs;

        if ($this->gradientEnabled) {
            $svgPatternColor = 'url(#qrtab-grad)';
            $svgConnectPaths = true;
            $svgDefs         = $this->buildGradientDef();
        }

        // Determine shape-rendering mode based on anti-alias setting
        $useSmooth = ($this->antiAlias === 'always')
            || ($this->antiAlias === 'circle' && $this->circularModules)
            || ($this->antiAlias === 'square' && !$this->circularModules);
        $this->_shapeRendering = $useSmooth ? 'geometricPrecision' : 'crispEdges';

        // Build svgDefs: default style + gradient/user defs
        $defs = '<style>rect{shape-rendering:' . $this->_shapeRendering . '}</style>';
        if (!empty($svgDefs)) {
            $defs .= $svgDefs;
        }

        // Module types to keep as squares when circular mode is active
        $keepSquare = [];
        if ($this->circularModules) {
            $keepSquare = [
                QRMatrix::M_FINDER,
                QRMatrix::M_FINDER_DARK,
                QRMatrix::M_FINDER_DOT,
                QRMatrix::M_FINDER_DOT_LIGHT,
                QRMatrix::M_ALIGNMENT,
                QRMatrix::M_ALIGNMENT_DARK,
                QRMatrix::M_SEPARATOR,
                QRMatrix::M_SEPARATOR_DARK,
            ];
        }

        $optionsArray = [
            'version'              => $autoDetect ? QRCode::VERSION_AUTO : $this->_detectedVersion,
            'eccLevel'             => $eccLevel,
            'outputType'           => QRCode::OUTPUT_MARKUP_SVG,
            'addQuietzone'         => true,
            'quietzoneSize'        => $this->quietzoneSize,
            'imageBase64'          => false,
            'svgOpacity'           => 1.0,
            'svgDefs'              => $defs,
            'cssClass'             => '',
            'markupDark'           => $svgPatternColor,
            'markupLight'          => $lightColor,
            'drawLightModules'     => $this->drawLightModules,
            'drawCircularModules'  => $this->circularModules,
            'circleRadius'         => $this->circleRadius,
            'keepAsSquare'         => $keepSquare,
            'connectPaths'         => $svgConnectPaths,
            'moduleValues'         => $this->getSvgModuleValues($lightColor, $svgPatternColor),
        ];

        // No addLogoSpace — we overlay our own logo on top after rendering
        $options = new QROptions($optionsArray);
        $qrcode = new QRCode($options);
        $svg = $qrcode->render($url);

        // Extract the actual module count from Chillerlan's native viewBox
        $moduleCount = 0;
        if (preg_match('/viewBox="0 0 (\d+) (\d+)"/', $svg, $vbMatch)) {
            $moduleCount = (int) $vbMatch[1];
        }

        // Store detected values for PNG to reuse
        if ($autoDetect && $moduleCount > 0) {
            $this->_detectedSize = $moduleCount;
            $this->_detectedVersion = (int) (($moduleCount - (2 * $this->quietzoneSize) - 17) / 4);
            // Recalculate logo modules based on ACTUAL version
            if ($hasLogo) {
                $actualQrSize = $this->_detectedVersion * 4 + 17;
                $lm = (int) floor(sqrt(0.18 * $actualQrSize * $actualQrSize));
                if ($lm % 2 === 0) $lm--;
                $this->_logoModules = max(5, $lm);
            }
        }

        // Rewrite SVG dimensions to set explicit width/height for display
        $svg = $this->rewriteSvgDimensions($svg, $moduleCount);

        if ($hasLogo) {
            $svg = $this->embedLogoInSvg($svg, $moduleCount, $this->_logoModules);
        }

        return $svg;
    }

    // ── PNG Rendering ────────────────────────────────────────────────────────────

    /**
     * Generate a QR code as raw PNG data.
     */
    protected function renderPNG($url)
    {
        $hasLogo     = $this->hasLogo();
        $eccLevel    = $hasLogo ? QRCode::ECC_H : QRCode::ECC_M;
        $moduleCount = $this->_detectedSize;
        $version     = (int) $this->_detectedVersion;

        $scale = max(1, (int) ceil($this->size / $moduleCount));

        $isTransparent = ($this->bgColor === null);
        $bgRgb = $this->hexToRgb($this->bgColor ?? '#FFFFFF');

        // Module types to keep as squares when circular mode is active
        $keepSquare = [];
        if ($this->circularModules) {
            $keepSquare = [
                QRMatrix::M_FINDER,
                QRMatrix::M_FINDER_DARK,
                QRMatrix::M_FINDER_DOT,
                QRMatrix::M_FINDER_DOT_LIGHT,
                QRMatrix::M_ALIGNMENT,
                QRMatrix::M_ALIGNMENT_DARK,
                QRMatrix::M_SEPARATOR,
                QRMatrix::M_SEPARATOR_DARK,
            ];
        }

        $optionsArray = [
            'version'              => $version,
            'eccLevel'             => $eccLevel,
            'outputType'           => QRCode::OUTPUT_IMAGE_PNG,
            'addQuietzone'         => true,
            'quietzoneSize'        => $this->quietzoneSize,
            'scale'                => $scale,
            'imageBase64'          => false,
            'imageTransparent'     => $isTransparent,
            'imageTransparencyBG'  => $bgRgb,
            'pngCompression'       => 9,
            'drawLightModules'     => $this->drawLightModules,
            'drawCircularModules'  => $this->circularModules,
            'circleRadius'         => $this->circleRadius,
            'keepAsSquare'         => $keepSquare,
            'connectPaths'         => $this->connectPaths,
            'returnResource'       => true,
            'moduleValues'         => $this->getPngModuleValues($bgRgb),
        ];

        // No addLogoSpace — we overlay our own logo on top after rendering
        $options = new QROptions($optionsArray);
        $qrcode = new QRCode($options);
        $gdImage = $qrcode->render($url);

        // Resize to exact target dimensions using actual rendered image size
        $actualW = imagesx($gdImage);
        $actualH = imagesy($gdImage);
        if ($actualW !== $this->size || $actualH !== $this->size) {
            $resized = imagecreatetruecolor($this->size, $this->size);
            if ($isTransparent) {
                imagesavealpha($resized, true);
                $trans = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefill($resized, 0, 0, $trans);
            }
            imagecopyresampled($resized, $gdImage, 0, 0, 0, 0, $this->size, $this->size, $actualW, $actualH);
            imagedestroy($gdImage);
            $gdImage = $resized;
        }

        if ($hasLogo) {
            $gdImage = $this->overlayLogoOnPng($gdImage, $moduleCount);
        }

        ob_start();
        imagepng($gdImage, null, 9);
        $pngData = ob_get_clean();
        imagedestroy($gdImage);

        return $pngData;
    }

    // ── Module Value Maps ────────────────────────────────────────────────────────

    protected function getSvgModuleValues($lightColor, $dark = null)
    {
        $dark    = $dark ?? $this->patternColor;
        $light   = $lightColor;
        $fBorder = $this->finderBorderColor;
        $fEye    = $this->finderEyeColor;

        return [
            QRMatrix::M_NULL             => $light,
            QRMatrix::M_DARKMODULE_LIGHT => $light,
            QRMatrix::M_DATA             => $light,
            QRMatrix::M_FINDER           => $light,
            QRMatrix::M_SEPARATOR        => $light,
            QRMatrix::M_ALIGNMENT        => $light,
            QRMatrix::M_TIMING           => $light,
            QRMatrix::M_FORMAT           => $light,
            QRMatrix::M_VERSION          => $light,
            QRMatrix::M_QUIETZONE        => $light,
            QRMatrix::M_LOGO             => $light,
            QRMatrix::M_FINDER_DOT_LIGHT => $light,
            QRMatrix::M_DARKMODULE       => $dark,
            QRMatrix::M_DATA_DARK        => $dark,
            QRMatrix::M_FINDER_DARK      => $fBorder,
            QRMatrix::M_ALIGNMENT_DARK   => $dark,
            QRMatrix::M_TIMING_DARK      => $dark,
            QRMatrix::M_FORMAT_DARK      => $dark,
            QRMatrix::M_VERSION_DARK     => $dark,
            QRMatrix::M_QUIETZONE_DARK   => $dark,
            QRMatrix::M_LOGO_DARK        => $dark,
            QRMatrix::M_FINDER_DOT       => $fEye,
            QRMatrix::M_SEPARATOR_DARK   => $light,
        ];
    }

    protected function getPngModuleValues($bgRgb)
    {
        // For PNG, use gradient start colour as solid fallback when gradient is enabled
        $darkHex = ($this->gradientEnabled) ? $this->gradientStart : $this->patternColor;
        $dark    = $this->hexToRgb($darkHex);
        $light   = $bgRgb;
        $fBorder = $this->hexToRgb($this->finderBorderColor);
        $fEye    = $this->hexToRgb($this->finderEyeColor);

        return [
            QRMatrix::M_NULL             => $light,
            QRMatrix::M_DARKMODULE_LIGHT => $light,
            QRMatrix::M_DATA             => $light,
            QRMatrix::M_FINDER           => $light,
            QRMatrix::M_SEPARATOR        => $light,
            QRMatrix::M_ALIGNMENT        => $light,
            QRMatrix::M_TIMING           => $light,
            QRMatrix::M_FORMAT           => $light,
            QRMatrix::M_VERSION          => $light,
            QRMatrix::M_QUIETZONE        => $light,
            QRMatrix::M_LOGO             => $light,
            QRMatrix::M_FINDER_DOT_LIGHT => $light,
            QRMatrix::M_DARKMODULE       => $dark,
            QRMatrix::M_DATA_DARK        => $dark,
            QRMatrix::M_FINDER_DARK      => $fBorder,
            QRMatrix::M_ALIGNMENT_DARK   => $dark,
            QRMatrix::M_TIMING_DARK      => $dark,
            QRMatrix::M_FORMAT_DARK      => $dark,
            QRMatrix::M_VERSION_DARK     => $dark,
            QRMatrix::M_QUIETZONE_DARK   => $dark,
            QRMatrix::M_LOGO_DARK        => $dark,
            QRMatrix::M_FINDER_DOT       => $fEye,
            QRMatrix::M_SEPARATOR_DARK   => $light,
        ];
    }

    // ── Logo Helpers ─────────────────────────────────────────────────────────────

    protected function hasLogo()
    {
        if (empty($this->logoFile)) {
            return false;
        }
        $absPath = $this->resolveLogoPath();
        return !empty($absPath) && file_exists($absPath);
    }

    protected function resolveLogoPath()
    {
        if (empty($this->logoFile)) {
            return '';
        }
        $basePath = $this->modx->getOption('base_path', null, MODX_BASE_PATH);
        return rtrim($basePath, '/') . '/' . ltrim($this->logoFile, '/');
    }

    protected function calculateLogoModules($matrix)
    {
        $version = $matrix->version();
        // v5 returns a Version object; v4 returns int — coerce to int
        $versionNum = is_object($version) ? $version->getVersionNumber() : (int) $version;
        $qrSize  = $versionNum * 4 + 17;
        $modules = (int) floor(sqrt(0.18 * $qrSize * $qrSize));
        if ($modules % 2 === 0) {
            $modules--;
        }
        return max(5, $modules);
    }

    protected function embedLogoInSvg($svg, $moduleCount, $logoModules)
    {
        $logoPath = $this->resolveLogoPath();
        if (!file_exists($logoPath)) {
            return $svg;
        }

        $logoSvg = file_get_contents($logoPath);
        if (empty($logoSvg)) {
            return $svg;
        }

        // Background rect: full logoModules (odd number, snaps to module grid)
        $bgW = $logoModules;
        $bgH = $logoModules;
        $bgX = ($moduleCount - $bgW) / 2;
        $bgY = ($moduleCount - $bgH) / 2;

        // Inner logo: 1 whole module padding each side (no fractional modules)
        $innerX = $bgX + 1;
        $innerY = $bgY + 1;
        $innerW = $bgW - 2;
        $innerH = $bgH - 2;

        $innerContent = $this->extractSvgInnerContent($logoSvg);
        $logoViewBox  = $this->extractSvgViewBox($logoSvg);

        if (!empty($innerContent)) {
            $logoGroup .= '<svg x="' . $innerX . '" y="' . $innerY . '" ';
            $logoGroup .= 'width="' . $innerW . '" height="' . $innerH . '" ';
            if (!empty($logoViewBox)) {
                $logoGroup .= 'viewBox="' . $logoViewBox . '" ';
            }
            $logoGroup .= 'preserveAspectRatio="xMidYMid meet">';
            $logoGroup .= $innerContent;
            $logoGroup .= '</svg>';
        }

        $svg = str_replace('</svg>', $logoGroup . '</svg>', $svg);

        return $svg;
    }

    protected function overlayLogoOnPng($gdImage, $moduleCount)
    {
        $logoPath = $this->resolveLogoPath();
        if (!file_exists($logoPath)) {
            return $gdImage;
        }

        $logoModules = $this->_logoModules;

        // Use actual image dimensions for pixel calculations
        $imgSize     = imagesx($gdImage);
        $pxPerModule = $imgSize / $moduleCount;

        // Background rect is 2 modules wider than the logo space on each side
        // Background rect: same size as SVG logo area
        $bgPxSize   = (int) round($logoModules * $pxPerModule);
        $bgPxX      = (int) round(($imgSize - $bgPxSize) / 2);
        $bgPxY      = $bgPxX;

        $bgFill = $this->bgColor ?? '#FFFFFF';
        $bgRgb  = $this->hexToRgb($bgFill);
        $bgGd   = imagecolorallocate($gdImage, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
        imagefilledrectangle($gdImage, $bgPxX, $bgPxY, $bgPxX + $bgPxSize - 1, $bgPxY + $bgPxSize - 1, $bgGd);

        // Logo itself is inset with 0.5-module padding on each side (matches SVG)
        $pad       = (int) round(0.5 * $pxPerModule);
        $innerSize = $bgPxSize - ($pad * 2);
        $innerX    = $bgPxX + $pad;
        $innerY    = $bgPxY + $pad;

        $logoGd = $this->rasterizeSvgForPng($logoPath, $innerSize);
        if ($logoGd !== null) {
            $srcW = imagesx($logoGd);
            $srcH = imagesy($logoGd);
            imagecopyresampled($gdImage, $logoGd, $innerX, $innerY, 0, 0, $innerSize, $innerSize, $srcW, $srcH);
            imagedestroy($logoGd);
        }

        return $gdImage;
    }

    /**
     * Attempt to rasterise an SVG logo for PNG overlay.
     *
     * @return resource|\GdImage|null
     */
    protected function rasterizeSvgForPng($svgPath, $targetSize)
    {
        if (extension_loaded('imagick')) {
            try {
                $im = new \Imagick();
                $im->setResolution(300, 300);
                $im->readImage($svgPath);
                $im->setImageFormat('png32');
                $im->resizeImage($targetSize, $targetSize, \Imagick::FILTER_LANCZOS, 1);
                $im->setImageBackgroundColor('transparent');

                $tmpFile = tempnam(sys_get_temp_dir(), 'qrtab_logo_');
                $im->writeImage('png32:' . $tmpFile);
                $im->clear();
                $im->destroy();

                $gd = imagecreatefrompng($tmpFile);
                @unlink($tmpFile);
                if ($gd !== false) {
                    imagesavealpha($gd, true);
                    return $gd;
                }
            } catch (\Exception $e) {
                $this->modx->log(\modX::LOG_LEVEL_WARN, '[QRTab] Imagick SVG rasterize failed: ' . $e->getMessage());
            }
        }

        $pngFallback = preg_replace('/\.svg$/i', '.png', $svgPath);
        if (file_exists($pngFallback)) {
            $gd = imagecreatefrompng($pngFallback);
            if ($gd !== false) {
                imagesavealpha($gd, true);
                return $gd;
            }
        }

        return null;
    }

    // ── SVG → PNG Conversion ────────────────────────────────────────────────────

    /**
     * Convert an SVG file to PNG using Node sharp-cli.
     * Falls back gracefully if Node/sharp is not available.
     *
     * @return bool True on success
     */
    protected function convertSvgToPng($svgPath, $pngPath, $size)
    {
        $svgPath = str_replace('\\', '/', $svgPath);
        $pngPath = str_replace('\\', '/', $pngPath);

        $cmd = sprintf(
            'npx sharp-cli -i %s -o %s -- resize %d %d 2>&1',
            escapeshellarg($svgPath),
            escapeshellarg($pngPath),
            $size,
            $size
        );

        exec($cmd, $output, $exitCode);

        if ($exitCode !== 0 || !file_exists($pngPath)) {
            $this->modx->log(\modX::LOG_LEVEL_ERROR,
                '[QRTab] SVG→PNG conversion failed (exit ' . $exitCode . '): ' . implode(' ', $output));
            return false;
        }

        return true;
    }

    // ── SVG Parsing Helpers ──────────────────────────────────────────────────────

    protected function extractSvgInnerContent($svgString)
    {
        $svgString = preg_replace('/<\?xml[^?]*\?>/', '', $svgString);
        $svgString = preg_replace('/<!--.*?-->/s', '', $svgString);
        if (preg_match('/<svg[^>]*>(.*)<\/svg>/is', $svgString, $m)) {
            return trim($m[1]);
        }
        return '';
    }

    protected function extractSvgViewBox($svgString)
    {
        if (preg_match('/<svg[^>]*viewBox=["\']([^"\']+)["\'][^>]*>/i', $svgString, $m)) {
            return $m[1];
        }
        return '';
    }

    protected function rewriteSvgDimensions($svg, $moduleCount)
    {
        // Preserve Chillerlan's native viewBox, just add explicit width/height
        // and shape-rendering for crisp display
        $svg = preg_replace(
            '/<svg\s+xmlns/',
            '<svg width="' . $this->size . '" height="' . $this->size . '" shape-rendering="' . $this->_shapeRendering . '" xmlns',
            $svg,
            1
        );

        // Remove empty defs blocks
        $svg = preg_replace('/<defs>\s*<\/defs>\s*/', '', $svg);

        return $svg;
    }

    // ── File Path Helpers ────────────────────────────────────────────────────────

    protected function getFilename($resourceId, $ext)
    {
        $prefix = preg_replace('/[^a-zA-Z0-9_-]/', '', $this->prefix);
        if (empty($prefix)) $prefix = 'qrcode';
        return $prefix . '-' . $resourceId . '.' . $ext;
    }

    protected function getSvgPath($resourceId)
    {
        return $this->outputDir . $this->getFilename($resourceId, 'svg');
    }

    protected function getPngPath($resourceId)
    {
        return $this->outputDir . $this->getFilename($resourceId, 'png');
    }

    protected function getUrlFilePath($resourceId)
    {
        return $this->outputDir . $resourceId . '.txt';
    }

    protected function ensureOutputDir()
    {
        if (!is_dir($this->outputDir)) {
            mkdir($this->outputDir, 0775, true);
        }
    }

    // ── Gradient Helpers ────────────────────────────────────────────────────────

    /**
     * Build an SVG gradient definition from the simple settings.
     */
    protected function buildGradientDef()
    {
        $start = htmlspecialchars($this->gradientStart, ENT_QUOTES);
        $end   = htmlspecialchars($this->gradientEnd, ENT_QUOTES);

        if ($this->gradientDirection === 'radial') {
            return '<radialGradient id="qrtab-grad" cx="50%" cy="50%" r="50%">'
                 . '<stop offset="0%" stop-color="' . $start . '"/>'
                 . '<stop offset="100%" stop-color="' . $end . '"/>'
                 . '</radialGradient>';
        }

        // Linear gradient directions
        switch ($this->gradientDirection) {
            case 'horizontal':
                $x1 = '0'; $y1 = '0'; $x2 = '1'; $y2 = '0';
                break;
            case 'vertical':
                $x1 = '0'; $y1 = '0'; $x2 = '0'; $y2 = '1';
                break;
            case 'diagonal':
            default:
                $x1 = '0'; $y1 = '0'; $x2 = '1'; $y2 = '1';
                break;
        }

        return '<linearGradient id="qrtab-grad" x1="' . $x1 . '" y1="' . $y1
             . '" x2="' . $x2 . '" y2="' . $y2 . '">'
             . '<stop offset="0%" stop-color="' . $start . '"/>'
             . '<stop offset="100%" stop-color="' . $end . '"/>'
             . '</linearGradient>';
    }

    // ── Colour Helpers ───────────────────────────────────────────────────────────

    protected function hexToRgb($hex)
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        return [
            (int) hexdec(substr($hex, 0, 2)),
            (int) hexdec(substr($hex, 2, 2)),
            (int) hexdec(substr($hex, 4, 2)),
        ];
    }
}
