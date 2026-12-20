# Action Text Link

## Insert and edit

1. Open a page or template in the Site Editor.
2. Open the block inserter and browse **Design → Action Text Link**. The entry uses the Button icon.
3. Insert it, edit the linked label and arrow, and use the link control to set the destination.
4. Save the page or template and refresh the storefront.

The inserted paragraph also supports the native text and typography controls where available. Reset individual block choices with their native reset controls. The Action Text Link pattern remains available in the Patterns inserter.

## Implementation

The theme registers an inserter variation of `core/paragraph` through `get_block_type_variations` in `inc/block-variations.php`. The variation supplies the Design category, Button icon, linked text and `alice-action-text-link` class. The theme stylesheet supplies the underline, target size, hover and focus treatments. Previously saved blocks using the former style class remain supported.

The owner confirmed the editor insertion works as intended. Storefront checks verified the homepage links and destinations at desktop and mobile widths. Color and font saves and resets were not separately confirmed in this review.
