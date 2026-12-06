<?php
/**
 * Title: About Page
 * Slug: dharmacopoeia/about-page
 * Categories: dharmacopoeia, about
 * Keywords: about, bio, calligraphy
 * Post Types: page
 * Description: Two-column About page: introduction, "About me" bio and signature beside the Nichiyo calligraphy.
 *
 * @package Dharmacopoeia
 */
?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"50%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}}} -->
<p style="line-height:1.8"><?php echo esc_html__( 'Dharmacopoeia came about because I think that the name is just an astoundingly clever play on words and how could I not do something with that? But, in reality, it is merely the thoughts and reflections of one person on how Buddhism fits into my daily life.', 'dharmacopoeia' ); ?><br><?php echo esc_html__( 'I hope others find it interesting, enjoyable and/or helpful.', 'dharmacopoeia' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"letterSpacing":"0.12em","textTransform":"uppercase","fontWeight":"600"},"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"textColor":"accent","fontSize":"small","fontFamily":"body"} -->
<h2 class="wp-block-heading has-accent-color has-text-color has-body-font-family has-small-font-size" style="margin-top:var(--wp--preset--spacing--50);font-weight:600;letter-spacing:0.12em;text-transform:uppercase"><?php echo esc_html__( 'About me', 'dharmacopoeia' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.85"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="line-height:1.85"><?php
printf(
	/* translators: %s: link to the Bright Dawn Center of Oneness Buddhism */
	esc_html__( 'I am a Buddhist Lay Minister with the %s. A core part of the philosophy of that program is that it defines a “lay minister” as someone who maintains a perpetual student identity rather than an accomplished teacher or scholar status, which suits me well. I was first introduced to Buddhism in 1992 and inducted as a Lay Minister in 2010. Since then I have studied/not-studied and practiced/not-practiced off and on with great regularity!', 'dharmacopoeia' ),
	'<a href="https://brightdawn.org/lay-ministry-program/">' . esc_html__( 'Bright Dawn Center of Oneness Buddhism', 'dharmacopoeia' ) . '</a>'
);
?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"}},"textColor":"accent","fontSize":"medium"} -->
<p class="has-accent-color has-text-color has-medium-font-size" style="font-style:italic"><?php echo esc_html__( '— Dave Nichiyo Abatangelo', 'dharmacopoeia' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"center"} -->
<figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/calligraphy-nichiyo.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Brush calligraphy of the Japanese characters 日陽 (Nichiyo) on handmade paper', 'dharmacopoeia' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
