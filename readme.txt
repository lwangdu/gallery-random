=== Gallery Random ===
Contributors: Lobsang Wangdu
Tags: gallery, random gallery, images
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Displays one randomized full-width hero image with title, description, buttons, and a hidden caption opened from an info icon.

== Usage ==
1. Activate Gallery Random.
2. Go to Gallery Random in wp-admin.
3. Add a Gallery Random Item for each image.
4. Set the image as the Featured Image.
5. Set shared content under Settings > Gallery Random. Leave item fields blank to inherit, or enter per-image overrides. On an item, select Use the default gallery title for this item when its WordPress post title should be ignored. Edit the featured image's Caption in the WordPress Media Library.
6. Add this shortcode to a page or post. Each page load displays one random published gallery item without a password. Blocks and shortcodes skip password-protected items for all visitors, including editors. If no eligible items exist, the gallery displays nothing.

[gallery_random]

The hyphen shortcode also works:

[gallery-random]

The original misspelled shortcodes are kept as compatibility aliases for existing content:

[gallery_rendom]

[gallery-rendom]

You can also add the Gallery Random block in the block editor. The block uses the same renderer as the shortcode so front-end output stays consistent.

The block's settings sidebar lets you select a heading level from H1 through H6. Existing blocks using the original misspelled name remain editable. Multiple galleries on one page have independent caption controls and accessibility references.

== Settings ==
Go to Settings > Gallery Random (also available under Gallery Random > Settings) to set the default title, description, focal position, and primary/secondary button text and URLs. Each blank item field inherits its matching default. An item's excerpt takes priority over its editor content; when both are blank, the default description is used. Descriptions retain the existing 32-word display limit. Select Use plugin default for an item's focal position; existing explicit positions remain overrides. Buttons appear only when their resolved text and URL are both present.

The same page controls the text area background, title color, description color, and button colors with six-digit hex values such as #004a89 or 004a89. Reset to Default Colors changes colors only, leaving shared content untouched.

== Captions ==
Captions use the featured image's standard WordPress Media Library Caption field and remain hidden until the info button is activated. No caption means no info button. There is no shared caption default or custom caption meta box. Old custom captions remain stored but are no longer displayed: copy any you want to keep into the appropriate image's Media Library Caption field. Shared images use the same caption wherever selected.

== GitHub updates ==
For sites running 1.0.27 or earlier, upload gallery-random-1.1.0-production.zip once under Plugins > Add New Plugin > Upload Plugin and choose Replace current with uploaded. Keep Gallery Random active. When a newer stable release is available, use Update now under Plugins > Installed Plugins or select Gallery Random under Dashboard > Updates. WordPress controls automatic updates.

== External services ==
During WordPress plugin update checks the server requests the latest public release from https://api.github.com/repos/lwangdu/gallery-random/releases/latest. GitHub receives the server IP and HTTP request headers. The metadata request contains no gallery content or settings. When updating, WordPress downloads the production ZIP from GitHub and its release asset hosts. The plugin checks its SHA-256 checksum before installation. No GitHub account or token is required.
GitHub terms: https://docs.github.com/en/site-policy/github-terms/github-terms-of-service
GitHub privacy: https://docs.github.com/en/site-policy/privacy-policies/github-general-privacy-statement

== Privacy ==
The gallery displays without cookies. With Privacy Policy & Terms of Use enabled and Functional consent granted, it remembers the last displayed gallery item ID for one day to avoid immediate repeats. Add gallery_rendom_last_item as Functional in the cookie inventory for automatic removal on withdrawal.

== Caching ==
Caption JavaScript loads only when a displayed gallery has a caption. Random selection reuses the normalized cached IDs without extra normalization and reindexing copies. The original responsive image behavior is preserved for tall hero crops.

The shortcode defines DONOTCACHEPAGE during render and stores the published Gallery Random item ID list in a transient that is cleared when items are saved, trashed, untrashed, or deleted. Some full-page cache plugins decide whether to cache before shortcode rendering, so pages that use Gallery Random may still need to be excluded manually in the active cache plugin.

== Uninstall ==
Deleting the plugin removes its color settings, content defaults, and transient cache. Gallery Random Item posts and Media Library captions are left in place because they are editorial content.

== Changelog ==
= 1.1.0 =
* Add WordPress dashboard updates from stable GitHub releases and verify production ZIP checksums before installation.

= 1.0.27 =
* Keep the hero full width in constrained WordPress block layouts.
* Show more of the top and bottom of landscape photos on wide desktop screens by scaling the hero height with the image width.
* Fix caption controls on older WordPress versions, use translated labels, preserve the surrounding post in custom loops, and apply custom block classes.
* Preserve Media Library alt text, align caption reading order with the mobile layout, associate color instructions with their fields, and keep gallery keyboard focus visible alongside the privacy banner.
* Describe meaningful images in the Media Library Alt Text field. Leave it empty for decorative images. Review the destination of each gallery button under Settings > Gallery Random.
* Fit narrow screens, scale the heading, and enlarge the caption button. On screens up to 900px wide, captions expand below the image.
* Exclude password-protected items from blocks and shortcodes, including previously cached selections. Clear any full-page or CDN caches after upgrading to discard previously rendered pages.

= 1.0.26 =
* Validate gallery labels, links, focal positions and consent input. Declare the existing GPL license in the plugin header.
* Require Functional consent to remember the previous gallery selection.
* Skip caption JavaScript for captionless galleries and reduce array copying during random selection.
* Improve block editor compatibility with current preview exports, proper block wrappers, and editable legacy blocks.
* Use unique accessibility IDs for each gallery instance.
* Apply the configured title color in the gallery stylesheet.
* Clear the item cache before permanent deletion so deleted items cannot remain in the cached selection list.
