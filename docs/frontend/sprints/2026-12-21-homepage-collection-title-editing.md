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

The isolated preview already contains the first three Heading blocks with `has-canvas-color has-text-color`; their computed storefront color is `rgb(249, 248, 246)` and they overlay the images. The fourth title has no text-color override and computes to `rgb(34, 34, 34)`. These values were present in the cloned preview before this sprint's owner action. Editor overlay and native reset remain unverified.
