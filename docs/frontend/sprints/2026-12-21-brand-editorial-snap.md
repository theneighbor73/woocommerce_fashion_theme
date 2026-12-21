# Brand editorial viewport snap

## Goal

Restore the brand editorial viewport snap on the homepage, including when the collection and editorial patterns share a group. Collection photography stays in portrait and scrolls naturally.

## Reference

The earlier preview at http://localhost:8081/ shows a sticky editorial stage at 800 × 513. Current paired styles reset the stage to static positioning and the scroll script only finds direct children of the homepage.

## Scope

Restore the editorial stage and include nested editorial sections in the existing scroll enhancement. Preserve reduced motion and narrow screen behavior. Review the dedicated preview with the owner.

## Review

Preview http://localhost:8082/. At 800 × 513, the editorial stage is sticky and the scroll adjustment settles its top at 24px against a 24px margin. The collection stage is static. A temporary browser grouping also preserved sticky editorial and static collection behavior.

The preview uses current shared store data. Narrow screens and reduced motion retain natural scrolling. Owner review is pending.

## Spacing refinement

The reference at port 8081 uses a 32px gap at 1920 × 1080. The paired layout added both a flex gap and a section margin. Use the responsive layout margin once between the sections. The preview now measures 32px at the same viewport and retains the sticky editorial stage and the second card alignment.

## Copy width refinement

At four columns the editorial copy occupied one column while the image occupied two. The copy now spans the remaining columns, with the existing prose width limit. At 1920 × 1080 its rendered width increased from 452px to 796px.
