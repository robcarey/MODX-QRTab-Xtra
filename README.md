# QR Tab for MODX Revolution

![Version](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2Frobcarey%2FMODX-QRTab-Xtra%2Fmaster%2Fversion.json&query=%24.version&label=version&color=blue)
![PHP](https://img.shields.io/badge/PHP-7.2%2B-purple)
![MODX](https://img.shields.io/badge/MODX-2.6%2B-green)
![License](https://img.shields.io/badge/license-MIT-brightgreen)

A MODX Extra that adds a **QR Code** tab to the manager resource editor, generating fully scannable, branded QR codes for any resource's live URL — entirely server-side with no external API dependencies.

## Screenshots

### QR Code Tab — Branded with Custom Colours and Logo
![QR Code Tab with branded colours](screenshots/example-code-1.png)
*Custom finder pattern colours (gold border, blue eye), centre logo overlay, and standard square dot style.*

### QR Code Tab — Blue Pattern with Logo
![QR Code Tab with blue pattern](screenshots/example-code-3.png)
*Single-colour pattern with centre logo overlay and default square modules.*

### System Settings
![System Settings](screenshots/system-settings.png)
*21 configurable settings across four areas for full control over QR code appearance.*

## Features

- **Server-side generation** — uses the bundled [chillerlan/php-qrcode](https://github.com/chillerlan/php-qrcode) library; no external APIs
- **Dual output** — vector SVG and rasterised PNG with one-click download
- **Branded colours** — independent control over background, data pattern, finder border, and finder eye
- **Centre logo overlay** — SVG, PNG, or JPG; error correction auto-elevates to High
- **Dot styles** — square or circular modules with adjustable radius
- **Gradient fills** — diagonal, horizontal, vertical, or radial
- **Anti-aliasing** — smooth or crisp rendering per dot style
- **Smart caching** — skips regeneration when the resource URL is unchanged
- **Force regenerate** — manual button bypasses cache at any time
- **Configurable output** — custom file prefix, output directory, and pixel dimensions (200–2000px)
- **Template filtering** — tab only appears on resources using specified template IDs

## Requirements

| Requirement | Details |
|---|---|
| MODX Revolution | 2.6+ |
| PHP | 7.2+ (8.x recommended) |
| ext-gd | Optional — required for PNG generation |
| ext-imagick | Optional — for SVG logo rasterisation in PNG output |
| Node.js + sharp-cli | Optional — high-quality SVG-to-PNG conversion (falls back to GD) |

## Installation

1. Download the transport package from the [Releases](https://github.com/robcarey/MODX-QRTab-Xtra/releases) page
2. Upload and install via **Package Manager** in the MODX manager
3. Set `qrtab.template_ids` in **System Settings** to the template IDs where you want the QR Code tab (e.g. `1,3,5`)

## Configuration

All settings are in **System Settings** under the `qrtab` namespace.

### General Settings

| Setting | Key | Default | Description |
|---|---|---|---|
| Template IDs | `qrtab.template_ids` | *(empty)* | Comma-separated template IDs to show the tab on |
| Output Path | `qrtab.output_path` | `assets/components/qrtab/generated/` | Directory for generated QR files |
| Error Correction | `qrtab.error_correction` | `M` | EC level: L / M / Q / H (auto-elevated to H with logo) |

### QR Code Appearance

| Setting | Key | Default | Description |
|---|---|---|---|
| Background Colour | `qrtab.qr_bg_color` | `#FFFFFF` | Leave empty for transparent |
| Pattern Colour | `qrtab.qr_pattern_color` | `#000000` | Colour for data modules |
| Finder Border Colour | `qrtab.qr_finder_border_color` | `#000000` | Outer border of the three finder patterns |
| Finder Eye Colour | `qrtab.qr_finder_eye_color` | `#000000` | Centre 3x3 eye of each finder pattern |
| Logo File | `qrtab.qr_logo_file` | *(empty)* | Relative path to centre logo (SVG recommended) |
| Filename Prefix | `qrtab.qr_prefix` | `qrcode` | Prefix for generated filenames |
| Output Size | `qrtab.qr_size` | `800` | Pixel dimensions (square) |

### Style Settings

| Setting | Key | Default | Description |
|---|---|---|---|
| Dot Style | `qrtab.qr_dot_style` | `square` | `square` or `circle` |
| Dot Radius | `qrtab.qr_dot_radius` | `0.45` | Circle radius 0.1–0.5 (circle style only) |
| Connect Paths | `qrtab.qr_connect_paths` | `No` | Merge adjacent SVG paths |
| Draw Light Modules | `qrtab.qr_draw_light_modules` | `Yes` | Render background modules |
| Quiet Zone | `qrtab.qr_quiet_zone` | `2` | Margin in modules (0–10) |
| Anti-Alias | `qrtab.qr_anti_alias` | `circle` | `always` / `circle` / `square` / `never` |
| SVG Defs | `qrtab.qr_svg_defs` | *(empty)* | Custom SVG `<defs>` markup |

### Gradient Settings

| Setting | Key | Default | Description |
|---|---|---|---|
| Gradient Enabled | `qrtab.qr_gradient_enabled` | `No` | Enable gradient fill on data modules |
| Gradient Start | `qrtab.qr_gradient_start` | `#000000` | Start colour |
| Gradient End | `qrtab.qr_gradient_end` | `#333333` | End colour |
| Gradient Direction | `qrtab.qr_gradient_direction` | `diagonal` | `diagonal` / `horizontal` / `vertical` / `radial` |

## Usage

### Generating a QR Code

1. Edit any resource that uses a template listed in `qrtab.template_ids`
2. Click the **QR Code** tab
3. The QR code generates automatically on first visit (or serves the cached version if the URL hasn't changed)
4. Use **Download SVG** or **Download PNG** to save the file
5. Click **Regenerate** to force a fresh build at any time

### Smart Caching

QR Tab tracks the URL used to generate each QR code. When you open the tab, it compares the current resource URL against the last generated URL:

- **URL unchanged** — the existing QR code is displayed instantly (no regeneration)
- **URL changed** (e.g. after editing the resource alias) — the QR code is automatically regenerated
- **Regenerate button** — always forces a fresh build regardless of cache state

### Branded QR Codes

Customise your QR codes through System Settings:

- Set **finder border** and **finder eye** colours independently for distinctive branding
- Add a **centre logo** (SVG recommended for best quality at any size)
- Choose **circular dots** for a modern look
- Apply **gradient fills** for subtle colour transitions
- Generated files are saved to the output path as `{prefix}-{resource_id}.svg` and `.png`

## Third-Party Libraries

QR code generation powered by [chillerlan/php-qrcode](https://github.com/chillerlan/php-qrcode) (bundled, MIT / Apache 2.0).

## License

[MIT License](LICENSE) - Copyright (c) 2026 Rob Carey
