# Customize Linciel in the Site Editor

## Plan for a full product archive

Shop, product category and product tag archives show up to **26 products per page**. Every **ninth product card** (the 9th, 18th and so on) uses Linciel’s larger editorial presentation. This placement is part of the theme’s archive layout and has no merchant setting to customize it.

The archive design looks best with a substantial catalog. Aim for **at least 26 published products** in the archive you want to feature so its first page can fill the intended layout. With only about 1–10 products in an archive, the page can look sparse and may never show an editorial card.

The archive filter drawer supports **Price, Color, Size and Material** only. Other product attributes will not appear as archive filters. Use **color swatches for the Color attribute** where possible: Linciel shows those colors on product cards in the storefront. Image swatches can make other suitable product options more visual. Text-only options remain available.

## Adjust typography by appearance

Linciel uses WordPress's native Styles controls. Save a change in the Site Editor, then refresh the storefront to see it. A font choice made for one block takes precedence over the sitewide choice for that block.

Open **Appearance → Editor → Styles → Blocks & Elements**. Choose the block and then its style variation under **Style Variations**. Adjust Typography, save, and refresh the storefront.

| Block         | Style variation                                     | Where to look                                                          |
| ------------- | --------------------------------------------------- | ---------------------------------------------------------------------- |
| Title         | Card titles                                         | Product and blog cards                                                 |
| Title         | Page titles, Search result titles, Editorial titles | Main page titles, search results, and editorial headlines respectively |
| Navigation    | Header navigation                                   | Header menu and category links                                         |
| Paragraph     | Supporting copy, Eyebrow                            | Blog excerpts and footer description, or short uppercase lead-ins      |
| Product Price | Card price, Detail price                            | Product cards or the single product purchase area                      |

For ordinary reading text, use **Styles → Typography → Text**. To restore a variation setting, open that same variation, reset the individual typography control where available, and save. For a one-off change, select the block in its page or template and use its Typography controls. Clear the local choice to return to the shared setting. Check the affected pages after saving.

## Adjust shared layout and spacing

Open **Appearance → Editor → Styles → Layout**. Adjust Content width for readable content, Wide width for shared wide containers, or Block spacing for the default gap between blocks. Save and refresh a page or article to check the result. Local block spacing can take precedence.

For section spacing or page margins, open **Styles → Blocks & Elements → Group**, then choose the named entry under **Style Variations**.

- **Section spacing** uses Padding → Top and Bottom for the shared vertical space around standard sections.
- **Page margins** uses Padding → Left and Right for the shared horizontal inset. Keep the sides linked for centered layouts.

Save and check the homepage and shop at desktop and mobile widths. Product grid gaps and specialized component spacing remain independent. To restore a setting, reopen the same Layout control or Group style variation, reset the changed control, and save. The theme's responsive defaults return when the shared override is cleared.

## Change the display and body typefaces

1. Open **Appearance → Editor → Styles** in your WordPress dashboard.
2. To use a font of your own, open **Typography → Manage fonts** and upload its font file through the WordPress Font Library. Add each available style, such as regular and italic, that you want WordPress to use. The font then appears in the Font picker.
3. For Linciel's display typeface, open **Blocks & Elements → All headings → Typography → Font**. Choose the font for prominent headings.
4. For Linciel's body typeface, return to **Styles → Typography → Text → Font**. Choose the font for reading text, labels, product titles, and smaller headings.
5. Choose **Review changes**, then **Save**. Refresh the storefront. Check the homepage heading and introductory text, plus a product page or the shop, to see both choices together.

Linciel includes Cormorant Garamond and Plus Jakarta Sans as its default fonts. Your uploaded fonts belong to the WordPress site and are not added to the Linciel theme files.

### Change one block

Select a block in the editor and use its **Typography → Font** control when that block supports font selection. Save the page or template. That block's font choice takes precedence over the sitewide role. Use the block's native reset control to return it to the sitewide choice.

### Return to a default font

Open the same **Text** or **All headings** Styles section, use its native **Font** reset, then save. Reset each section separately if you changed both. Refresh the storefront to confirm the default typeface has returned. Resetting a sitewide choice does not remove a font you uploaded to the Font Library.

## Change the color palette

1. Open **Appearance → Editor → Styles → Colors → Edit palette**.
2. Under **Theme**, open **⋮ → Edit colors**. Select an existing color and enter your preferred value. Canvas controls the palette surface used by cards and other sections.
3. Choose **Done**, then **Save** and refresh the storefront. Check the shop, a product page and the footer. Review text, focus and button states against their backgrounds.
4. To restore the theme palette, return to the Theme palette menu and choose **Reset colors**. Save and refresh. Reapply any colors you want to keep.

Keep text and its background sufficiently distinct. In particular, check the label on dark-surface buttons when choosing a brand accent. Individual block color choices can override the sitewide palette appearance.

## Change the site background

1. Open **Styles → Background** and choose a color. You can use a palette color.
2. Save and refresh the storefront. The page background changes while sections and cards with their own colors retain those colors.
3. To restore the default background, use the reset control in **Background**, then save and refresh. Reset the palette separately if you also want its original colors.

## Add product cards to a page

1. Open the page in **Appearance → Editor → Pages**, or create a page and open it in the editor.
2. Add a **Product Collection** block and choose the collection you want, such as Featured Products, New Arrivals, On Sale Products, or Hand-Picked Products.
3. Keep the collection's **Product Template** with the native Product Image, Product Title, and Product Price blocks. Linciel applies its shared card design to Product Collection cards across the storefront.
4. Set the collection query and pagination for the page. For a simple collection, Linciel works best with **Products per page: 4**, **Columns: 4**, **Responsive: on**, and **Max pages to show: 0**. These settings are recommendations; choose the values that fit your page.
5. Save and view the page at phone and desktop widths. Product links, prices, and collection results remain managed by WooCommerce.

## Insert an Action Text Link

1. Open the page or template in the Site Editor.
2. Open the block inserter and browse **Design → Action Text Link**. Look for the Button icon.
3. Insert the block, edit its linked label and arrow, and use the link control to set the destination.
4. Save the page or template and refresh the storefront.

The inserted paragraph supports native text and typography controls where available. Reset individual choices using the block's reset controls.

## Choose a button style

Select the individual Button block inside Buttons and open **Styles**. Choose a style that matches the action and its background. Save your changes and check the storefront on the matching surface.

| Style             | Use                                                                                           |
| ----------------- | --------------------------------------------------------------------------------------------- |
| Primary — Light   | The main action on a light surface, such as Shop the collection.                              |
| Secondary — Light | A supporting action on a light surface. Its background is transparent at rest.                |
| Primary — Dark    | The main action on a dark surface. Use a stable dark background.                              |
| Secondary — Dark  | A supporting action on a dark surface. Its background is transparent at rest.                 |
| Sub-primary       | An optional filled supporting style with a Primary fill at rest and Muted text fill on hover. |
| Sub-secondary     | An optional filled supporting style with a Muted text fill at rest and Primary fill on hover. |

Both Sub styles use Canvas labels and light gold on focus and press. Sub-secondary has a visible keyboard-focus outline. Keep the editorial hero’s Primary — Light choice when it already serves the main action.

Style selection changes the button appearance. Set the surrounding section’s background separately. Edit the label and link on the Button block. The theme palette and body typeface supply the shared colors and typography. Use the native block reset to remove local overrides when needed.

## Add links to the header navigation

1. Open **Appearance → Editor → Navigation**.
2. Create a menu named exactly **Header Navigation Menu**, or open the existing menu with that name.
3. Add and reorder links. Nest a link under a parent to show it in the dropdown.
4. Save the menu and refresh the storefront. Linciel adds these links after the automatic WooCommerce product categories.

The default header finds the published menu by its exact name. You do not need to edit or save the Header template. Renaming the menu, removing it, or leaving it empty returns the header to categories only. Restore the exact name and save a menu with links to bring them back. Avoid duplicate menus with this name because Linciel uses the oldest published match.

Product categories remain managed in WooCommerce. To change their names or hierarchy, edit **Products → Categories**.

The **Custom HTML** block in the Header provides the cart link on checkout. The Mini-Cart is hidden there. Keep the HTML block in the header so the checkout cart link remains available.

## Promote sale products

Use these storefront routes in a campaign or navigation link:

- **All sale products:** `/shop/sales/`
- **Sale products in one category:** `/product-category/{category}/sales/`, for example `/product-category/dresses/sales/`
- **Sale products with one tag:** `/product-tag/{tag}/sales/`, for example `/product-tag/summer/sales/`

Replace `{category}` or `{tag}` with the product term's URL slug. Each route uses the matching Product Catalog archive layout and keeps its filters, result count, sorting and pagination scoped to products on sale within that archive. These are storefront routes, not Page templates to assign in the Site Editor.

## Use the editorial templates

Create or edit a Page. In **Page settings → Template**, choose **Editorial Content** for editorial story chapters or **Editorial Landing Page** for the hero, collection and brand sections, products and recent posts. Enter the page title and preview the page; it appears as the introduction’s H1.

**Editorial Content** includes the Editorial Page Introduction, Editorial Story — Wide Opening, Editorial Story — Portrait Chapter and an ordinary content example. **Editorial Landing Page** includes the Editorial Page Introduction, Editorial Landing Hero, Collection and Brand Editorial, Styled Product Collection, Recent Posts and the ordinary content example. Recent Posts shows published blog posts; products come from the WooCommerce product collection. The ordinary content example demonstrates a heading, paragraph, image, list and longer paragraph at the single-post reading width. Add ordinary page blocks in the Page editor; remove or replace the example in a custom template when it is no longer needed.

Pages assigned to the same template share its layout and sections. To give one page a different design, create a custom template from an editorial preset:

1. Open **Appearance → Editor → Templates → Add template → Custom template** and enter a name.
2. In **Choose a pattern**, select **Editorial Content** or **Editorial Landing Page**. WordPress inserts the starting layout, including the header, footer and Post Content block.
3. Edit the sections, images and text. Keep Post Content if you want ordinary blocks from the Page editor to appear.
4. Save the template, then open the intended Page and select the new template under **Page settings → Template**. Save and preview.

Pages assigned to that custom template share its changes. To use a different layout on another page, create another template from a preset. If WordPress offers **Duplicate** in template actions, you can also copy an already customized template.

The introduction’s eyebrow and description are template content, so edit a custom template for page-specific wording. Product and post collections stay dynamic. Saved template customizations keep their own blocks when theme patterns change. To use an updated example, insert a fresh **Editorial Ordinary Content Example** in the copied template and remove the old example after preserving edits. Existing pages may show duplicate sections after switching templates; review their Page content and remove redundant blocks or use a custom template.

## Edit editorial story chapters

**Editorial Story — Portrait Chapter** and **Editorial Story — Wide Opening** work in pages using **Editorial Content** and custom templates copied from **Editorial Content**. Insert either pattern in the template or Page content as needed.

1. In **List View**, select the chapter’s outer **Group** and open **Styles**.
2. For Portrait, choose **Image left** or **Image right**. For Wide Opening, choose **Heading left** or **Heading right**.
3. Save and preview. Use the native **Default** style to clear the placement choice.

The placement style controls the desktop arrangement. The image and heading keep their reading order when the layout stacks.

## Align text in a block

Select a Heading or Paragraph and use **Align text** in its toolbar. Choose left, center or right and save the Page or template. For right-aligned Portrait text, the label, heading and paragraphs share the copy column's right edge. Select the block's native reset control to clear its alignment where available.

Unsynced patterns in the Page and Post editor expose native block controls. Select the text block inside the pattern to change its alignment.

## Keep header navigation within three levels

Product category nesting and Header Navigation menu nesting share the header navigation layout. Keep the combined hierarchy to **three levels total** (top level plus up to two nested levels). Deeper hierarchies may display or behave incorrectly.

## Edit the collection and brand editorial sections

Use these sections in the **Front-page** template, **Editorial Landing Page** template or a custom template copied from it. Changes to a template appear on every page assigned to it; use a custom copy when one page needs its own sections.

1. Open **Appearance → Editor → Templates** and select **Editorial Landing Page** or the custom template copied from it. Select the section area, open the block inserter, and choose **Patterns**.
2. Search for **Collection and Brand Editorial** to insert both sections together. Use **Collection Features** and **Brand Editorial Feature** when you want to insert either section separately. Avoid adding both the combined pattern and its individual sections unless you want duplicates.
3. In **List View**, expand the combined Group to select or reorder its two sections. Edit the images, headings, links and copy using the native blocks. Keep the two sections under the same parent to share their image alignment.
4. Save the template and review a page that uses it. Use the native reset control on a block setting to clear a local choice where available. The owner confirmed reset works in the Site Editor.

Keep the Collection Features pattern to **two, three or four pictures**. Its layout is designed for those counts; adding more can make the section look unbalanced.

Pattern insertions are editable copies. Changes to one copy do not update other insertions.
