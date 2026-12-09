---
name: wordpress-asset-versioning-cache-busting
description: Defines safe file-modification-based cache-busting and asset enqueueing rules for CSS and JavaScript in this project.
---

# Asset Versioning and Cache Busting

## When to use

Use this skill when registering or changing theme CSS or JavaScript assets in PHP.

## Guidance sources

Check the [Project Tracker](../../../docs/07.project-tracker.md) for current work and the relevant [UI Implementation Guide](../../../docs/frontend/09.ui-implementation-guide.md) entry for any slice-specific asset decision. [Technical Constraints](../../../docs/constraints/05.technical-constraints.md) defines asset locations and loading; [Design Foundations](../../../docs/frontend/design-system-reference.html) and [UI Tokens](../../../docs/frontend/08.ui-tokens.md) guide the styles and behavior the assets support. Follow [PHP and HTML Writing](../php-html-writing/SKILL.md) for PHP safety and project conventions.

These project documents are authoritative. Follow them if this skill conflicts with them and flag the conflict for correction.

## Asset rules

- Use file modification time as the version for each registered theme CSS or JavaScript asset. If the file is absent or `filemtime()` fails, fall back to the active theme version. Do not hardcode a version in an enqueue call, pass `null` or `false`, or use `time()` or `rand()` in production enqueue logic.

Use the existing asset registration module and PHP organization defined in Technical Constraints; do not add an `inc/` directory solely to match examples from other projects.

### Shared version helper

Use one helper alongside the asset registration code (currently `inc/assets.php`) for resolving versions. Match the project's `alice_theme_` function prefix:

```php
/**
 * Get a theme asset version from its modification time, with a theme-version fallback.
 *
 * @param string $relative_path Theme-relative path such as 'assets/css/theme.css'.
 * @return string
 */
function alice_theme_get_asset_version( $relative_path ) {
	$filepath = get_theme_file_path( $relative_path );

	if ( file_exists( $filepath ) ) {
		$modified = filemtime( $filepath );
		if ( false !== $modified ) {
			return (string) $modified;
		}
	}

	$theme_version = wp_get_theme()->get( 'Version' );

	return is_string( $theme_version ) && '' !== $theme_version ? $theme_version : '0.1.0';
}
```

## Before finishing

Confirm asset paths and dependency order, modification-time versioning and its fallback behavior, and that loading remains within the theme's presentation boundary. Verify affected frontend assets on localhost using the approved tools. Record applicable existing checks and mark authenticated Site Editor behavior unverified.
