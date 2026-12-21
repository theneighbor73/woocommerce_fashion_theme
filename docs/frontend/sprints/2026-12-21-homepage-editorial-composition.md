# Homepage collection and brand editorial

## Goal

Combine the collection and brand story in one native pattern. Let merchants reorder the two section groups. Align the story image with the first collection image for two columns and the second for three or four.

## Implementation

The combined pattern includes the two existing patterns as editable groups. The theme front page uses it by default. Adjacent sections in saved homepage templates receive the same visual alignment. On phones the editorial image and copy stack. Four collection cards use two columns below 1100px.

## Review

Preview at http://localhost:8084/. The database contains a saved homepage template, so the preview uses the adjacent section compatibility styles. Browser measurements at 1440px confirmed the saved two-column image edge matches the first card. Temporary browser copies of cards confirmed the third and fourth card layouts match the second edge, including reversed section order. At 390px the page had no horizontal overflow and the editorial layout stacked.

The saved template has not been changed. In Site Editor, replace the two separate sections with the combined pattern to move them together as a group. Native editor insertion and saving remain unverified.

## Checks

PHP syntax and Git whitespace checks passed. Browser checks used the dedicated preview. Owner review remains pending.
