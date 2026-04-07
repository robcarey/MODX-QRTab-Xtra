QR Tab for MODX Revolution
====================================

QR Tab adds a "QR Code" tab to the MODX manager resource editor. When editing
a resource that uses one of the configured templates, a new tab appears with a
server-generated, fully scannable QR code of the resource's live URL.

QR codes are produced server-side using the chillerlan/php-qrcode library,
giving you precise control over colours, finder patterns, and logo embedding
without relying on any external API.


Features
--------
- Server-side QR generation via chillerlan/php-qrcode (bundled)
- Vector SVG and rasterised PNG output with one-click download
- Branded QR codes: custom pattern, finder border, and finder eye colours
- Optional centre logo overlay (SVG recommended; PNG/JPG also supported)
- Configurable pixel dimensions for print-ready output (default: 800px)
- Error correction auto-elevates to High when a logo is present
- Circular or square dot styles with adjustable radius
- Gradient fills: diagonal, horizontal, vertical, or radial
- Anti-aliasing control for crisp or smooth rendering
- Custom SVG defs injection for advanced styling
- Smart caching: QR codes are only regenerated when the resource URL changes
- Manual regenerate button to force a fresh build at any time
- Files saved to a configurable output path with customisable filename prefix


System Settings (namespace: qrtab)
-----------------------------------
General (area: qrtab):
  qrtab.template_ids            Comma-separated template IDs to show the tab on
  qrtab.output_path             Where generated files are saved (default: assets/components/qrtab/generated/)
  qrtab.error_correction        EC level: L / M / Q / H (default: M; auto-elevated to H with logo)

QR Code Appearance (area: qrtab_qrcode):
  qrtab.qr_bg_color             Background colour (default: #FFFFFF; leave empty for transparent)
  qrtab.qr_pattern_color        Data module colour (default: #000000)
  qrtab.qr_finder_border_color  Finder pattern outer border colour (default: #000000)
  qrtab.qr_finder_eye_color     Finder pattern centre eye colour (default: #000000)
  qrtab.qr_logo_file            Relative path to centre logo image (empty = no logo)
  qrtab.qr_prefix               Filename prefix (default: qrcode)
  qrtab.qr_size                 Output dimension in pixels (default: 800)

Style (area: qrtab_style):
  qrtab.qr_dot_style            Module shape: square or circle (default: square)
  qrtab.qr_dot_radius           Circle radius 0.1-0.5 (default: 0.45; only applies to circle style)
  qrtab.qr_connect_paths        Merge adjacent SVG paths (default: No)
  qrtab.qr_draw_light_modules   Render background modules (default: Yes)
  qrtab.qr_quiet_zone           Quiet zone margin in modules, 0-10 (default: 2)
  qrtab.qr_anti_alias           Smoothing mode: always / circle / square / never (default: circle)
  qrtab.qr_svg_defs             Custom SVG <defs> markup for advanced styling

Gradient (area: qrtab_gradient):
  qrtab.qr_gradient_enabled     Enable gradient fill on data modules (default: No)
  qrtab.qr_gradient_start       Gradient start colour (default: #000000)
  qrtab.qr_gradient_end         Gradient end colour (default: #333333)
  qrtab.qr_gradient_direction   Direction: diagonal / horizontal / vertical / radial (default: diagonal)


Requirements
------------
- MODX Revolution 2.6+
- PHP 7.2+ (8.x recommended)
- ext-gd for PNG generation (optional; SVG always works)
- ext-imagick for SVG logo rasterisation in PNG output (optional)
- Node.js with sharp-cli for high-quality SVG-to-PNG conversion (optional; falls back to GD)


Installation
------------
1. Upload the transport package via Package Manager
2. Install the package
3. Set qrtab.template_ids to your desired template IDs (e.g. "1,3,5")
4. Edit a resource using one of those templates -- the QR Code tab appears
5. Customise colours, style, and logo via System Settings > qrtab namespace


How It Works
------------
When you open a resource editor with a matching template, the plugin injects a
"QR Code" tab. On first activation the tab requests server-side generation. The
processor checks whether a QR code already exists for that resource and whether
the resource URL has changed since the last generation. If the URL is unchanged,
the existing QR code is served instantly without regeneration. If the URL has
changed (e.g. after an alias edit), the QR code is automatically regenerated.
The Regenerate button always forces a fresh build regardless of cache state.


Credits
-------
QR code generation powered by chillerlan/php-qrcode
https://github.com/chillerlan/php-qrcode
