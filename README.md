# Breadcrux

A lightweight breadcrumb trail (`Home > Category > Post`) for WordPress. Works as **both an Elementor widget and a Gutenberg block**, and supports custom post types and custom taxonomies (including those built with tools like JetEngine).

## Features

- One plugin, two editors: Elementor widget **and** Gutenberg block.
- Automatic trail for posts, pages, custom post types, category / tag / custom-taxonomy archives, author, search, and 404.
- Custom taxonomy support with automatic detection (or set a slug to force one).
- Hierarchical taxonomies show the full parent chain.
- Optional **Show Post Type Name** segment (links to the post type archive).
- Optional **Show Category / Taxonomy** segment.
- Selectable separator — icon in Elementor, character in the block editor.
- Independent colors for links, category, post type, current item, and separator (Elementor); native color and typography supports (block).
- Lightweight: stylesheet loads only where the breadcrumb is used.
- Accessible `<nav aria-label="Breadcrumb">` output.

## Installation

### From a release zip
1. Download the latest zip.
2. In WordPress: **Plugins → Add New → Upload Plugin**, choose the zip, install, and activate.

### From source
Clone into your plugins directory:

```bash
cd wp-content/plugins
git clone https://github.com/awaissadiq99/breadcrux.git
```

Then activate it from the Plugins screen. There is **no build step** — the block editor script is plain JavaScript using the global `wp` object.

## Usage

- **Block editor:** add the **Breadcrumbs** block to a post, page, or template; configure it in the block sidebar.
- **Elementor:** edit with Elementor, search for the **Breadcrumb** widget, and drop it into a page or single-post template.

## Development notes

- `includes/class-bcrux-breadcrumb.php` — shared engine that builds and renders the trail (used by both editors).
- `widgets/class-bcrux-elementor-widget.php` — the Elementor widget.
- `blocks/breadcrumbs/` — the Gutenberg block (`block.json` + no-build `block.js`).
- `assets/breadcrumb.css` — layout-only styles.

## License

GPLv2 or later. See [LICENSE](LICENSE).

## Author

[Web Crucials](https://www.webcrucials.com)
