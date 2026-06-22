=== Breadcrux ===
Contributors: ajexosi
Tags: breadcrumbs, navigation, elementor, gutenberg, seo
Requires at least: 5.8
Tested up to: 7.0
Requires PHP: 7.0
Stable tag: 1.2.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight breadcrumb trail (Home > Category > Post) for posts, pages, and custom post types. Works with both Elementor and the block editor.

== Description ==

Breadcrux adds a clean, lightweight breadcrumb trail to your site. It works as both an **Elementor widget** and a **Gutenberg block**, so you can use whichever editor you prefer.

It automatically builds the trail based on the page being viewed — for example `Home > Category > Post` on a single post — and it supports custom post types and custom taxonomies (including those created with tools like JetEngine).

**Features**

* Works as an Elementor widget and a Gutenberg block.
* Automatic trail for posts, pages, custom post types, category / tag / custom taxonomy archives, author, search, and 404 pages.
* Custom post type and custom taxonomy support, with automatic taxonomy detection.
* Optional "Show Post Type Name" segment that links to the post type archive.
* Optional "Show Category / Taxonomy" segment.
* Hierarchical taxonomies show the full parent chain.
* Choosable separator (icon in Elementor, character in the block editor).
* Independent color controls for links, category, post type, current item, and separator (Elementor); native color and typography supports (block editor).
* Lightweight: the stylesheet only loads on pages where the breadcrumb is used.
* Outputs an accessible `<nav aria-label="Breadcrumb">` element.

This plugin works with Elementor and the WordPress block editor but is not affiliated with or endorsed by Elementor or any third party. "Elementor" and "JetEngine" are trademarks of their respective owners and are referenced only to describe compatibility.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/breadcrux` directory, or install the plugin through the Plugins screen in WordPress.
2. Activate the plugin through the Plugins screen.
3. **Block editor:** add the "Breadcrumbs" block to any post, page, or template.
4. **Elementor:** edit with Elementor, search for the "Breadcrumb" widget, and drag it onto the page or into your single-post template.

== Frequently Asked Questions ==

= My custom taxonomy term does not show. What do I do? =

By default the plugin auto-detects the first public taxonomy attached to the post type. If your post type has more than one taxonomy, enter the exact taxonomy slug in the "Taxonomy Slug" field to force the one you want. Also make sure the post actually has a term assigned.

= Does it support custom post types? =

Yes. On a single custom post type entry it can show the post type name (linking to its archive) followed by the taxonomy term and the post title.

= Why do the separator and home icons not appear in Elementor? =

Those icons use Font Awesome, which Elementor loads by default. If your setup disables it, the icons will not render.

= Does the breadcrumb preview fully in the block editor? =

The trail depends on the page being viewed on the front end, so the editor preview may be partial. The front-end output is always accurate.

== Changelog ==

= 1.2.2 =
* Lengthened the internal code prefix for stronger uniqueness.

= 1.2.1 =
* Hardened output escaping (all output now passes through wp_kses) and input sanitization.

= 1.2.0 =
* Added a Gutenberg block in addition to the Elementor widget.
* Added a "Show Category / Taxonomy" toggle.
* Refactored the trail logic into a shared engine used by both editors.
* Prepared the plugin for the WordPress.org repository (licensing, readme, prefixing).

= 1.1.0 =
* Added custom post type and custom taxonomy support with auto-detection.
* Added a "Show Post Type Name" toggle and a "Post Type Color" control.

= 1.0.0 =
* Initial release: Elementor breadcrumb widget with color and separator-icon controls.

== Upgrade Notice ==

= 1.2.0 =
Adds Gutenberg support and a category toggle. Safe to update.
