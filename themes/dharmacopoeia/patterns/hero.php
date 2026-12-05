<?php
/**
 * Title: Hero
 * Slug: dharmacopoeia/hero
 * Categories: dharmacopoeia, banner, featured
 * Keywords: hero, cover, intro
 * Description: Full-width hero image with large title, tagline and outlined button.
 *
 * @package Dharmacopoeia
 */

$dharmacopoeia_hero = esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) );
?>
<!-- wp:cover {"url":"<?php echo $dharmacopoeia_hero; ?>","dimRatio":100,"gradient":"hero-overlay","focalPoint":{"x":0.55,"y":0.45},"minHeight":88,"minHeightUnit":"vh","isDark":true,"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-cover alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60);min-height:88vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo $dharmacopoeia_hero; ?>" style="object-position:55% 45%" data-object-fit="cover" data-object-position="55% 45%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-hero-overlay-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"640px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1,"textColor":"light","fontSize":"display"} -->
<h1 class="wp-block-heading has-light-color has-text-color has-display-font-size"><?php echo esc_html_x( 'Dharmacopoeia', 'Hero title', 'dharmacopoeia' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"light","fontSize":"large"} -->
<p class="has-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'nothing ain\'t so bad', 'Hero tagline', 'dharmacopoeia' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"textColor":"light","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-light-color has-text-color wp-element-button" href="/writings/"><?php echo esc_html_x( 'Begin reading', 'Hero button', 'dharmacopoeia' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
