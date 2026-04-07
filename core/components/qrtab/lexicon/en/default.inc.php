<?php
/**
 * QR Tab - Default English Lexicon
 * @package qrtab
 */

// General
$_lang['qrtab']                     = 'QR Tab';
$_lang['qrtab.tab_title']           = 'QR Code';
$_lang['qrtab.desc']                = 'Generates a QR code for the live URL of this resource.';

// Tab UI
$_lang['qrtab.full_url']            = 'Resource URL';
$_lang['qrtab.download_svg']        = 'Download SVG';
$_lang['qrtab.download_png']        = 'Download PNG';
$_lang['qrtab.regenerate']          = 'Regenerate';
$_lang['qrtab.generating']          = 'Generating QR Code...';
$_lang['qrtab.error']               = 'An error occurred generating the QR code.';
$_lang['qrtab.saved']               = 'QR code files saved successfully.';
$_lang['qrtab.save_error']          = 'Failed to save QR code files.';
$_lang['qrtab.no_url']              = 'Cannot generate QR code: resource has no live URL.';

// System Setting Names
$_lang['setting_qrtab.template_ids']           = 'Template IDs';
$_lang['setting_qrtab.template_ids_desc']      = 'A comma-separated list of MODX template IDs on which the QR Code tab will appear when editing a resource. For example: "1,3,5" will show the QR tab only on resources assigned to templates with IDs 1, 3, or 5. Leave empty to disable the QR tab on all resources.';

$_lang['setting_qrtab.qr_bg_color']            = 'QR Code Background Colour';
$_lang['setting_qrtab.qr_bg_color_desc']       = 'Background colour of the QR code as a hex value (e.g. #FFFFFF for white, #F0F0F0 for light grey). Leave this field empty for a transparent background. Note: transparent backgrounds may reduce scannability on dark surfaces — white or a light colour is recommended for best results. Default: #FFFFFF (white).';

$_lang['setting_qrtab.qr_pattern_color']       = 'Default Pattern Colour';
$_lang['setting_qrtab.qr_pattern_color_desc']  = 'The main colour used for the data modules (small squares) that make up the QR code pattern, as well as timing, alignment, and format modules. Enter a hex colour value (e.g. #000000 for black, #3A4B5C for dark blue-grey). If left empty, falls back to #000000 (black). Default: #000000.';

$_lang['setting_qrtab.qr_finder_border_color']       = 'Finder Pattern Border Colour';
$_lang['setting_qrtab.qr_finder_border_color_desc']  = 'Colour of the outer border ring of the three large finder squares located in the top-left, top-right, and bottom-left corners of the QR code. This is the outermost dark ring of each finder pattern. Enter a hex colour value. If left empty, falls back to #000000 (black). Default: #000000. Tip: use the same colour as the default pattern for a standard look, or a different colour for a branded appearance.';

$_lang['setting_qrtab.qr_finder_eye_color']       = 'Finder Pattern Eye Colour';
$_lang['setting_qrtab.qr_finder_eye_color_desc']  = 'Colour of the small solid square (the "eye") at the centre of each of the three finder patterns. This is the innermost 3×3 module block inside the finder squares. Enter a hex colour value. If left empty, falls back to #000000 (black). Default: #000000. Tip: a contrasting colour here (e.g. a brand accent colour) can add a branded look while keeping the code scannable.';

$_lang['setting_qrtab.qr_logo_file']              = 'QR Code Centre Logo';
$_lang['setting_qrtab.qr_logo_file_desc']          = 'Relative path (from the MODX base) to an optional logo image that will be rendered centered within the QR code. The image is drawn at the maximum safe size that the QR error-correction can recover from (approximately 18% of the code area). SVG format recommended. Example: "content/images/qrcode/qr-logo.svg". Leave empty for no logo overlay.';

$_lang['setting_qrtab.qr_prefix']              = 'QR Code Filename Prefix';
$_lang['setting_qrtab.qr_prefix_desc']         = 'The prefix used at the beginning of every generated QR code filename. The final filename format is: {prefix}-{resource_id}.{extension}. For example, with prefix "qrcode" and resource ID 42, the generated files will be named "qrcode-42.svg" and "qrcode-42.png". Only alphanumeric characters, hyphens, and underscores are allowed. Default: "qrcode".';

$_lang['setting_qrtab.qr_size']               = 'QR Code Size (px)';
$_lang['setting_qrtab.qr_size_desc']           = 'Width and height of the generated QR code image in pixels. QR codes are always square so only one dimension is needed. This value controls both the SVG viewBox dimensions and the PNG pixel size. Default: 800. Recommended range: 200–2000. Larger sizes produce higher-resolution images suitable for print.';

$_lang['setting_qrtab.output_path']            = 'Generated Files Output Path';
$_lang['setting_qrtab.output_path_desc']       = 'Relative path (from the MODX base) to the directory where generated QR code image files (SVG and PNG) will be saved. The directory will be created automatically if it does not exist. Must include a trailing slash. Default: "assets/components/qrtab/generated/".';

$_lang['setting_qrtab.error_correction']       = 'Error Correction Level';
$_lang['setting_qrtab.error_correction_desc']  = 'The Reed-Solomon error correction level for the QR code. Higher levels allow more of the code to be obscured (e.g. by a center logo) while remaining scannable. Acceptable values: "L" (Low, ~7% recovery), "M" (Medium, ~15%), "Q" (Quartile, ~25%), "H" (High, ~30%). When a centre logo is configured, "H" is used automatically. Default: "M".';

// Style Settings (area: qrtab_style)
$_lang['setting_qrtab.qr_dot_style']              = 'Module Dot Style';
$_lang['setting_qrtab.qr_dot_style_desc']         = 'Shape of the individual data modules (dots) in the QR code. Options: "square" (standard rectangular modules) or "circle" (rounded dots for a modern, softer look). When set to "circle", the finder patterns (large corner squares) and alignment patterns are kept as squares for reliable scanning. Default: "square".';

$_lang['setting_qrtab.qr_dot_radius']             = 'Circle Dot Radius';
$_lang['setting_qrtab.qr_dot_radius_desc']        = 'Controls the size of circular dots when Module Dot Style is set to "circle". Enter a decimal value between 0.1 and 0.5. Smaller values create dots with more whitespace between them (airy feel); larger values create tightly packed dots. Examples: 0.3 = small dots with gaps, 0.45 = default snug fit, 0.5 = dots touch edges (maximum density). Has no effect when dot style is "square". Default: 0.45.';

$_lang['setting_qrtab.qr_connect_paths']          = 'Connect SVG Paths';
$_lang['setting_qrtab.qr_connect_paths_desc']     = 'When enabled, adjacent SVG module paths of the same colour are merged into single connected paths. This prevents hairline rendering glitches between modules in some SVG viewers and is required for gradient fills to display correctly. Enable this if you are using custom SVG gradient definitions. Default: No.';

$_lang['setting_qrtab.qr_draw_light_modules']     = 'Draw Light Modules';
$_lang['setting_qrtab.qr_draw_light_modules_desc'] = 'Whether to render the light (background) modules as visible elements. When enabled, every module position is drawn — both dark and light. When disabled, only the dark (data) modules are rendered, and the background shows through wherever there would normally be a light module. Disabling this creates a cleaner look when using a transparent background. Default: Yes.';

$_lang['setting_qrtab.qr_quiet_zone']             = 'Quiet Zone Size';
$_lang['setting_qrtab.qr_quiet_zone_desc']        = 'Width of the blank margin (quiet zone) around the QR code, measured in modules. The QR specification recommends a minimum of 4 modules, but smaller values work in most scanning environments. Set to 0 for no margin (edge-to-edge). Default: 2. Range: 0–10.';

$_lang['setting_qrtab.qr_anti_alias']              = 'Anti-Aliasing';
$_lang['setting_qrtab.qr_anti_alias_desc']        = 'Controls smooth edge rendering (anti-aliasing) on QR code modules. Options: "circle" (smooth edges only when dot style is circle — recommended), "square" (smooth edges only when dot style is square), "always" (smooth edges regardless of dot style), "never" (crisp pixel-perfect edges always). Anti-aliasing makes circular dots look smoother but can make square modules appear slightly soft. Default: "circle".';

$_lang['setting_qrtab.qr_svg_defs']               = 'Custom SVG Defs (Advanced)';
$_lang['setting_qrtab.qr_svg_defs_desc']          = 'Advanced: raw SVG markup injected inside the defs element of generated SVGs. Most users should use the Gradient settings instead — this is for power users who want full control over SVG definitions (custom patterns, radial gradients, filters, etc.). When the Gradient feature is enabled, it takes priority over anything set here.';

// Gradient Settings (area: qrtab_gradient)
$_lang['setting_qrtab.qr_gradient_enabled']        = 'Use Gradient';
$_lang['setting_qrtab.qr_gradient_enabled_desc']   = 'Enable gradient fill on QR code data modules. When set to Yes, the Start Colour and End Colour below are used to create a smooth gradient across the QR pattern, automatically overriding the Default Pattern Colour setting. Path connecting is also handled automatically. Set to No to use the standard solid-colour pattern. Default: No.';

$_lang['setting_qrtab.qr_gradient_start']          = 'Gradient Start Colour';
$_lang['setting_qrtab.qr_gradient_start_desc']     = 'The starting colour of the gradient fill. Enter a hex colour value (e.g. #3a4b5c for dark blue-grey, #000000 for black). This is the colour at the beginning of the gradient direction. Default: #000000.';

$_lang['setting_qrtab.qr_gradient_end']            = 'Gradient End Colour';
$_lang['setting_qrtab.qr_gradient_end_desc']       = 'The ending colour of the gradient fill. Enter a hex colour value (e.g. #feb100 for amber, #0066CC for blue). This is the colour at the end of the gradient direction. Default: #333333.';

$_lang['setting_qrtab.qr_gradient_direction']      = 'Gradient Direction';
$_lang['setting_qrtab.qr_gradient_direction_desc'] = 'The direction of the gradient flow across the QR code. Options: "diagonal" (top-left to bottom-right), "horizontal" (left to right), "vertical" (top to bottom), "radial" (centre outward). Default: "diagonal".';
