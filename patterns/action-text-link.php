<?php
/**
 * Title: Action Text Link
 * Slug: alice-theme/action-text-link
 * Categories: call-to-action, text
 * Description: A quiet navigation link with an arrow. Edit the text and destination to suit the section.
 * Keywords: link, action, navigation
 * Text Domain: alice-theme
 *
 * @package Alice
 */
?>
<!-- wp:paragraph {"className":"is-style-alice-action-text-link"} -->
<p class="is-style-alice-action-text-link"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Explore more', 'alice-theme' ); ?> →</a></p>
<!-- /wp:paragraph -->
