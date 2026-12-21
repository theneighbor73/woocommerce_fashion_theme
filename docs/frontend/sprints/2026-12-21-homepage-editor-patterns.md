# Homepage patterns in the Site Editor

## Goal

Repair the combined and individual patterns from #178 / PR #179 in the Site Editor, preserving the approved storefront composition.

## Scope and findings

The isolated preview reproduces the saved individual sections and combined group from the development database. The canvas has no `body.home`. The standalone editorial inner Group uses native flex, and the paired rules previously applied to the whole canvas. The editor viewport also changes when the sidebar takes space.

## Review

Use the isolated Site Editor at http://localhost:8081/wp-admin/site-editor.php. Check insertion, reordering and saved output for the combined pattern and separate sections. At a 1284px editor canvas, browser inspection confirmed both the individual and combined sections use a grid with an 808px image and 396px copy column. The editor canvas is 484px wide in the smaller browser window and stacks the sections. Native insertion, save and reset review remain pending.
