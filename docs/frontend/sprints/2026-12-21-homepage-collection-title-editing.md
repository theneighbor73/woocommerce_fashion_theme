# Homepage collection title editing

## Goal

Make the native Heading color control for homepage collection cards predictable in the Site Editor and on the storefront.

## Scope and decisions

- Base: `origin/dev` at `be187f4` (includes merged PR #163).
- Isolated preview: http://localhost:8081/ with its own database and uploads; editor at http://localhost:8081/wp-admin/site-editor.php.
- Affected route: homepage collection section. Native per-block Heading text color and native reset are in scope.
- Owner clarified that the first three image titles use the native Canvas color because their images are dark. Show titles over those images in the editor so the existing light text stays readable. A separate editor reading surface is unnecessary. The owner operates Site Editor saves and resets.
- Preserve the reviewed storefront image, card layout, heading placement, and default color. Any change to shopper-facing design requires a separate frontend sprint before merchant wiring.

## Initial inspection

- The collection pattern uses core Image and Heading blocks within native Columns. Each card Heading has `homepage-collection-title`.
- `front-page.css` overlays the Heading on the storefront, but several card sizing selectors require `body.home`, which the Site Editor canvas lacks.
- The default Heading color is declared directly in `front-page.css`; native preset color class precedence needs rendered verification.
- No Site Editor changes have been saved in the isolated preview yet. Save, storefront, editor, and reset results remain unverified.

## Verification and feedback

The isolated preview already contains the first three Heading blocks with `has-canvas-color has-text-color`; their computed storefront color is `rgb(249, 248, 246)` and they overlay the images. The fourth title has no text-color override and computes to `rgb(34, 34, 34)`. These values were present in the cloned preview before this sprint's owner action. The owner reported that the titles looked good in the editor, then identified that the section was much too small there.

With owner-authorized read-only login, the agent inspected the Front Page template in the port-8081 Site Editor. At 1622 × 900, the editor grid was 760 px wide with 172 px cards while the same preview's storefront grid was 1558 px wide with 378 px cards. The editor was applying its constrained 760 px content width and missing the storefront's `body.home` grid rules. Scoped editor CSS now gives the grid a 1558 px width, four 378 px cards, and 707 px image height; the storefront images are 736 px tall at that viewport. The Canvas-colored first title appears inside its image with transparent background. At 780 px, the editor uses the same 732 px two-column grid and 358 × 477 px cards as the storefront.

The owner accepted the enlarged editor section on 2026-12-21. Native reset remains pending. No Site Editor content or setting was changed by the agent. The technical mapping is in the UI Implementation Guide. The owner requested no merchant guide entry for this straightforward control.

The owner then requested a parent Group containing a separate editable Group for each image/title pair. The owner explicitly kept agent Site Editor access read-only, so the theme pattern source was updated without changing WordPress content. The source pattern now parses as `Collection cards` Group → three named card Groups → Image and Heading. The Front Page template has no saved override (`source: theme`, `wp_id: 0`), so the new structure appears in its read-only block tree. Existing saved Columns remain supported by the CSS. WordPress's content-only mode for unsynced patterns hides nested Groups from List View even though they are present; owner decision on whether to disable that mode is pending.

The owner approved exposing the Groups. `inc/theme-setup.php` now sets `disableContentOnlyForUnsyncedPatterns` for the Site Editor context. A read-only editor inspection confirmed the setting is `true` and the parent and three child Groups now have `default` editing mode instead of `disabled`. Expanding List View showed `Collection cards` with `Everyday layers card`, `New season card`, and `Made for every day card` beneath it. No Site Editor content was changed or saved by the agent. Other unsynced Site Editor patterns also expose their nested blocks by the owner's decision.

The owner accepted the grouping and requested matching default colors. The first two cards use the native Canvas preset and retain a Canvas CSS fallback after a local color reset. The third uses the default dark text. WordPress parsed all three Heading blocks as valid. Native save and reset behavior has not been exercised by the agent.
