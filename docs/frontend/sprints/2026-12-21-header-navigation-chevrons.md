# Header navigation chevrons

**State:** Owner review

**Scope:** Shared storefront header, automatic product categories and merchant navigation. Keep existing submenu behavior and mobile navigation.

**Problem:** Repeated chevrons beside parent labels crowd the navigation row. The owner supplied a desktop example showing arrows beside Men, Women and About.

## Focused refinement

Remove the decorative chevron from top-level links. Check the desktop row with parent and leaf links, hover and keyboard access to submenus, and the mobile menu. Keep native navigation and saved header compositions intact.

## Rendered review

[Storefront preview](http://localhost:8081/) on `codex/190-header-navigation-chevrons`. Draft [PR #191](https://github.com/theneighbor73/woocommerce_fashion_theme/pull/191) is ready for visual review.

At 1440px, Men, Women and About show no chevrons and Blog remains a plain link. Hover opens the Men panel. Keyboard focus on Women exposes its submenu and Tab reaches Dresses. At 390px, the navigation disclosure opens and the nested links remain visible without chevrons. The header stylesheet loads from the preview port. Physical devices were not tested.
