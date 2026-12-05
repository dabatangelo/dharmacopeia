<?php
/**
 * Title: Quote Band
 * Slug: dharmacopoeia/quote
 * Categories: dharmacopoeia, text
 * Keywords: quote, testimonial
 * Description: Centered italic quote on the sand surface color.
 *
 * @package Dharmacopoeia
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:quote {"textAlign":"center"} -->
<blockquote class="wp-block-quote has-text-align-center"><!-- wp:paragraph -->
<p><?php echo esc_html__( '“What time is it? You mean now?”', 'dharmacopoeia' ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html__( '— Yogi Berra', 'dharmacopoeia' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group -->
