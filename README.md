# Gallery Random 1.1.0

The gallery preserves Media Library alt text, including empty decorative alternatives. The caption follows the image control in reading order. When the optional Privacy Policy & Terms of Use plugin is active, the gallery focus script keeps keyboard controls clear of its fixed banner. While a gallery control has visible focus, the banner can scroll within half the viewport height. Test both Tab directions with the banner open.

On desktop the hero minimum height scales from 34rem to 64rem to accommodate 3:2 photos in the 60% image column. Check the crop at 1920px and 2560px. Taller text can still expand the row.

At widths up to 900 CSS pixels the open caption occupies its own grid row between the image and text. Check 320px reflow, long unbroken text, the 520px and 900px breakpoints, and keyboard focus around the 44px minimum caption button when changing the layout.

Only published items with an empty post password are eligible. Both the ID query and the final lookup exclude protected posts. The renderer checks the result before reading content or registering personalization and retries once with refreshed IDs if the selection is stale.

Displays a random hero from published `gallery_rendom_item` posts. Use the Gallery Random block or `[gallery_random]`. Legacy block and shortcode names remain supported.

Set shared text, buttons, focal position, and colors under **Settings > Gallery Random**. Blank item fields inherit the matching defaults. Captions come from the featured image's Media Library caption.

## GitHub updates

Install the 1.1.0 production ZIP once on sites running 1.0.27 or earlier. Leave the plugin active. WordPress schedules and caches the checks in its network update transient. No token, extra cron job or custom auto-update policy is required.

For each release, match the plugin header, version constant and readmes. Mark a stable release on `lwangdu/gallery-random` as latest, tag it `vX.Y.Z`, and attach `gallery-random-X.Y.Z-production.zip` with the top-level directory `gallery-random/`. Include `github-updates.php`. The updater ignores drafts, prereleases, source archives and missing or mismatched assets. It checks the ZIP against the SHA-256 digest provided by GitHub. This detects corrupt downloads but does not independently authenticate the release author.

## Development

`gallery-rendom.php` contains registration, settings, metadata, caching, and shared server rendering. Files in `assets/` are directly served source files; this plugin has no package manager or generated build step. The block editor script registers both block names, exposes the existing heading-level attribute, and saves no static markup.

Each rendered hero has unique accessibility IDs, including when multiple instances select the same item. The item-ID transient is invalidated before permanent deletion, while WordPress can still identify the post type. The title stylesheet uses the configured title color.

Run the standalone checks:

```sh
php tests/content-defaults.php
php tests/content-defaults.php --legacy-modules
php tests/content-defaults.php --modules
php tests/content-defaults.php --modules --late
node tests/block-registration.js
php -l gallery-rendom.php
node --check assets/gallery-random-memory.js
node --check assets/gallery-random-block.js
git diff --check
```

These isolated tests do not replace WordPress or browser testing. Use WordPress Coding Standards when available. Package the root runtime PHP files, `readme.txt`, and `assets/`; exclude tests, agent guidance, Git metadata, and development files.

Both block names use WordPress wrapper attributes. The shortcode preserves the surrounding post context. The caption module uses withSyncEvent on WordPress 6.8 and newer. Earlier versions and block themes rendering their first caption after wp_head use the classic script with the same translated labels.

Caption behavior and Interactivity API directives are only enabled for instances with a caption; both script-module and legacy script paths are covered by the tests. The shared WordPress runtime may still load if another block needs it. Random selection reuses the normalized cached IDs and allows sparse array keys after excluding the previous item, avoiding unnecessary normalization and reindexing copies. WordPress's existing responsive image output is preserved for tall hero crops.

Settings use prefixed WordPress options; the published item list uses the `gallery_rendom_item_ids` transient. Color-reset notices use short-lived per-user transients. With Privacy Policy & Terms of Use enabled, the Functional script writes gallery_rendom_last_item for one day. Register that exact cookie as Functional for withdrawal cleanup. PHP ignores the previous ID without current Functional consent or when respected Sec-GPC is active. Without the integration the gallery remains random and creates no cookie. Update checks use the public GitHub API. Uninstall removes settings and the item-ID transient while retaining editorial posts and Media Library captions.
