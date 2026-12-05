<?php
/**
 * Title: Newsletter Signup
 * Slug: dharmacopoeia/newsletter
 * Categories: dharmacopoeia, call-to-action
 * Keywords: newsletter, subscribe, email, signup
 * Description: Dark call-to-action band. The button is a placeholder until a newsletter provider's block replaces it.
 *
 * @package Dharmacopoeia
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"elements":{"link":{"color":{"text":"var:preset|color|light"}}}},"backgroundColor":"brand","textColor":"light","layout":{"type":"constrained","contentSize":"600px"}} -->
<div class="wp-block-group alignfull has-light-color has-brand-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center","textColor":"light"} -->
<h2 class="wp-block-heading has-text-align-center has-light-color has-text-color"><?php echo esc_html__( 'Letters, now and then', 'dharmacopoeia' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'New writings, delivered quietly to your inbox. No noise, no hurry.', 'dharmacopoeia' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"textColor":"light","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-light-color has-text-color wp-element-button" href="/contact/"><?php echo esc_html__( 'Subscribe', 'dharmacopoeia' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
