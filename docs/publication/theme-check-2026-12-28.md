# WordPress Theme Check — 2026-12-28

Theme Check ran against the installed `linciel` theme through WP-CLI before the asset replacement in PR #292. Image-size findings below describe the previous assets; rerun against the proposed package before release.

Command: `wp theme-check run linciel`

## Findings

| Severity | Finding |
| --- | --- |
| Required | `style.css` is missing `License` and `License URI` header fields. |
| Required | Multiple text domains were detected: `alice-theme`, `linciel`, and `woocommerce`. Theme Check reports this as incompatible with WordPress.org language packs. |
| Required | A spelling/capitalization check flagged the `docker compose ... wordpress` command in `toolkit.md` at line 106. This appears to be a false positive: `wordpress` is the Docker Compose service name, not prose. |
| Recommended | `Requires PHP` includes a patch version (`8.3.30`). |
| Recommended | `Tested up to` includes a patch version (`7.1.4`). |
| Info | `Tags` is missing or empty in `style.css`. |
| Warning | `assets/images/editorial-hero-image-gallery/desktop-hero-image1.png` is 736.3 KB. |
| Warning | `assets/images/editorial-hero-image-gallery/desktop-hero-image2.png` is 603.9 KB. |
| Warning | `screenshot.png` is 1.6 MB. |

## Command notes

`wp theme check linciel` is not supported by the installed WP-CLI. The installed command is `wp theme-check run linciel`.
