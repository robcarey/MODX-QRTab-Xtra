# Changelog

## Version 1.0.0-pl (2026-04-07)

Initial public release.

### Features

- **Server-side QR generation** using the bundled [chillerlan/php-qrcode](https://github.com/chillerlan/php-qrcode) library — no external APIs required
- **Dual output formats** — vector SVG and rasterised PNG with one-click download buttons
- **Branded QR codes** — custom colours for background, data pattern, finder border, and finder eye
- **Centre logo overlay** — embed an SVG, PNG, or JPG logo; error correction auto-elevates to High
- **Circular dot style** — choose between square and circle modules with adjustable radius
- **Gradient fills** — linear (diagonal, horizontal, vertical) or radial gradients on data modules
- **Anti-aliasing control** — smooth or crisp rendering per dot style
- **Quiet zone control** — configurable margin from 0 to 10 modules
- **Custom SVG defs** — inject arbitrary SVG markup for advanced styling
- **Smart caching** — QR codes are only regenerated when the resource URL changes; existing codes are served instantly on tab activation
- **Force regenerate** — manual button bypasses cache for on-demand refresh
- **Configurable output** — custom file prefix, output directory, and pixel dimensions (200-2000px)
- **Template filtering** — QR Code tab only appears on resources using specified template IDs

### Technical

- Plugin event: `OnDocFormPrerender`
- 21 system settings across 4 areas (`qrtab`, `qrtab_qrcode`, `qrtab_style`, `qrtab_gradient`)
- Full English lexicon with descriptive setting labels
- SVG-to-PNG conversion via `sharp-cli` with GD fallback
- Requires MODX Revolution 2.6+, PHP 7.2+
- Optional: `ext-gd` (PNG), `ext-imagick` (SVG logo rasterisation)
