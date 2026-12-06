# Dharmacopoeia theme: rules for editing

A custom WordPress **block theme** (Full Site Editing) for Dharmacopoeia:
a calm, warm, minimalist editorial site. Follow these rules for every
change so the design stays consistent and every template remains editable
in the Site Editor without block validation errors.

## Design tokens (source of truth: `theme.json`)

Never hard-code hex values, font names or pixel sizes in templates, parts,
patterns or CSS. Use the preset slugs below (in block attributes) or their
CSS variables (in `style.css`).

### Colors

| Role | Slug | Hex | CSS variable |
|---|---|---|---|
| Background | `base` | `#F2EAD4` | `var(--wp--preset--color--base)` |
| Surface / cards / quote band / footer | `surface` | `#EBD9B1` | `var(--wp--preset--color--surface)` |
| Primary text | `contrast` | `#3A2E1F` | `var(--wp--preset--color--contrast)` |
| Brand / headings / dark band | `brand` | `#2B1F13` | `var(--wp--preset--color--brand)` |
| Muted text (meta, nav, captions) | `muted` | `#6B5A3E` | `var(--wp--preset--color--muted)` |
| Accent (links, buttons, labels) | `accent` | `#7A5A1E` | `var(--wp--preset--color--accent)` |
| Accent hover | `accent-dark` | `#5C4214` | `var(--wp--preset--color--accent-dark)` |
| Light text (on hero / dark band) | `light` | `#FAF6EC` | `var(--wp--preset--color--light)` |

Gradient: `hero-overlay` (dark brown, transparent at top → 75% at bottom),
used on the hero cover so light text stays readable.

**Contrast (WCAG AA, 4.5:1 minimum for text). Approved pairs:**
contrast/brand/muted/accent on `base` or `surface`; `light` on `brand`,
on `accent` (buttons) and on the hero overlay. Do **not** put `muted` or
`accent` text on `brand`, or `light` text on `base`/`surface`. Check any
new pair before using it.

### Typography

| Use | Font | Slug | Weights |
|---|---|---|---|
| Headings, site title, hero | Cormorant Garamond | `heading` | 500, 600, 500 italic |
| Body, navigation, buttons, quote | Source Sans 3 (variable) | `body` | 200–900, normal + italic |

- Fonts are **self-hosted** `.woff2` files in `assets/fonts/`, registered
  via `fontFace` in `theme.json`. Never load Google Fonts or other CDNs.
  To add a weight, add the file and a `fontFace` entry (include `OFL.txt`).
- Headings: weight 500, line height 1.15, color `brand`.
- Body: line height 1.65.
- Buttons: uppercase, letter-spacing 0.12em, weight 600, size `small`, square corners.
- Labels (categories, cite): 0.75rem, uppercase, letter-spacing 0.12em.

**Font sizes (fluid):**

| Slug | Size |
|---|---|
| `small` | 0.875rem (fixed) |
| `medium` | 1.0625rem (fixed, body) |
| `large` | 1.25 → 1.5rem |
| `x-large` | 1.75 → 2.5rem (h2, quote) |
| `xx-large` | 2.5 → 3.75rem (h1) |
| `display` | 2.75 → 6rem (hero title only) |

### Layout and spacing

- Content width **760px** (reading), wide width **1200px** (grids, header, footer).
- Spacing presets: `20` 0.5rem · `30` 1rem · `40` clamp(1.25–2rem) ·
  `50` clamp(2–3.5rem) · `60` clamp(3–6rem) · `70` clamp(4.5–9rem).
  Use them as `var:preset|spacing|50` in block attributes.
- Sections use vertical padding `60`; page `main` uses `50` top / `60` bottom.

## Strict Gutenberg block markup rules

Every template, part and pattern must be valid, native block markup that
exactly matches what the block editor would save. Invalid markup shows
"This block contains unexpected or invalid content" in the editor.

1. **Only core blocks.** No `core/html` / Custom HTML blocks, no raw HTML
   outside block comments, no shortcodes.
2. **Every block is wrapped in comments.** `<!-- wp:name {attrs} -->` …
   `<!-- /wp:name -->`. Dynamic blocks with no inner content are
   self-closing: `<!-- wp:site-title {"level":0} /-->`. Every opening
   comment has a matching closing comment, properly nested.
3. **Attributes are valid JSON** (double quotes, no trailing commas), and
   the HTML must reflect them exactly. When an attribute adds a class or
   inline style, the saved HTML must contain it, for example:
   - `"backgroundColor":"surface"` → `has-surface-background-color has-background`
   - `"textColor":"light"` → `has-light-color has-text-color`
   - `"fontSize":"large"` → `has-large-font-size`
   - `"align":"wide"` → `alignwide`
   - `"style":{"spacing":{"padding":{"top":"var:preset|spacing|50"}}}` →
     `style="padding-top:var(--wp--preset--spacing--50)"`
   - `"textAlign":"center"` (heading/quote) or `"align":"center"`
     (paragraph) → `has-text-align-center`
4. **Copy proven markup.** When adding a block type, copy its markup from an
   existing file in this theme, or build it in the Site Editor and copy it
   from the Code editor (⋮ → Code editor). Don't write static block HTML
   from memory.
5. **Cover block (WordPress 7.x):** the `<img class="wp-block-cover__image-background">`
   comes *before* the `<span class="wp-block-cover__background ...">`, and a
   cover with an image + gradient needs the class
   `wp-block-cover__gradient-background`. See `patterns/hero.php`.
6. **Use presets, not values**, in attributes: `"textColor":"muted"` not
   `"style":{"color":{"text":"#6B5A3E"}}`.
7. **Semantic landmarks:** headers use
   `<!-- wp:template-part {"slug":"header","area":"header","tagName":"header"} /-->`,
   footers `tagName":"footer"`, and each template has exactly one
   `<!-- wp:group {"tagName":"main", ...} -->` → `<main class="wp-block-group">`.
   One `h1` per page.
8. **Templates are plain HTML; PHP lives in patterns.** Anything needing
   PHP (theme image URLs, translatable text, the current year) goes in a
   pattern in `patterns/`, included with `<!-- wp:pattern {"slug":"dharmacopoeia/NAME"} /-->`.
   Escape output: `esc_url()`, `esc_html__()`, `esc_attr__()`, text domain
   `dharmacopoeia`. Theme images: `get_theme_file_uri( 'assets/images/...' )`.
9. **Pattern headers** need `Title`, `Slug` (`dharmacopoeia/...`) and
   `Categories` (include `dharmacopoeia`). Use `Inserter: no` for patterns
   that only exist to fill a template part (like the footer).

## File map

```
theme.json         Tokens, element/block styles, template parts, custom templates
style.css          Theme header + minimal scoped CSS (only what theme.json can't do)
functions.php      Enqueue style.css (front + editor), pattern category
templates/         front-page, home (Writings), index, archive, search, single, page, page-about, page-shop, 404
parts/             header (opaque), header-transparent (home), footer (→ footer pattern)
patterns/          hero, quote, featured-posts, about-snippet, about-page, newsletter, footer
assets/fonts/      Self-hosted woff2 + OFL licenses
assets/images/     hero.webp, logo.png, calligraphy-nichiyo.webp
```

- **Home** uses `header-transparent` (with class `site-header--transparent`,
  positioned over the hero by `style.css`). All other templates use `header`.
- **About page:** `page-about.html` is used automatically for the page with
  slug `about`. Its h1 (the page title) is visually hidden with the
  `screen-reader-text` class; the visible content is the page's own
  content, built from the `about-page` pattern (intro, "About me", signature,
  Nichiyo calligraphy). `tools/apply-about-page.php` copies the pattern into
  the About page (previous content kept as a revision). After that, edit the
  text in the page editor, not in the pattern.
- `post-content` blocks in templates use `"align":"wide"` with a constrained
  layout, so ordinary content stays 760px while wide blocks (columns,
  images) can reach 1200px. Keep this when adding templates.
- **Post listings** (Writings `home.html`, `index`, `archive`, `search`) use
  a **list layout**: `post-template` with class `post-list`; each post is a
  Columns block `post-row` with a 40% `post-row__media` column (featured
  image, 3:2) and a 60% `post-row__text` column: category → title
  (x-large) → date → excerpt (45 words, `"moreText":"Read more"`). Columns
  stack on phones. `style.css` adds a thin rule between posts and hides the
  image column when a post has no featured image.
- **Recent writings** on the home page (`patterns/featured-posts.php`) is a
  3-column grid of cards: classes `post-card` / `post-card__body`, order
  image → category → title → date → excerpt (24 words, Read more).
  `style.css` makes cards equal height with the button pinned to the bottom.
- The Read more link is styled as a small outline button in `style.css`.
- The **logo** is the Site Logo block (set in Site Identity). Over the hero,
  CSS turns it light; don't add a second logo image.
- The header menu is the `Primary` navigation menu (created by
  `tools/setup-site.php`). Footer links are inline in `patterns/footer.php`.
- **Newsletter** button links to `/contact/` until a provider is chosen;
  then replace the Buttons block in `patterns/newsletter.php` with the
  provider's block.
- **Shop:** `page-shop.html` is a placeholder template. When WooCommerce is
  installed, style its block templates with these same tokens.

## CSS rules (`style.css`)

- Add CSS only when `theme.json` cannot do it. Scope every rule to a theme
  class (`.site-header--transparent …`) or a specific block class.
- Use preset variables only; no hex values, no `!important` (except the
  reduced-motion rule and the post-row flex-basis override, which must beat
  the column's inline style).
- Keep visible focus styles and the `prefers-reduced-motion` rule.

## Before committing

1. `php -l` every changed PHP file; check `theme.json` is valid JSON.
2. Open each changed template/part in Appearance → Editor: no
   "unexpected or invalid content" warnings.
3. Check the page at desktop and phone widths (about 390px wide), including
   the mobile menu.
4. Bump `Version` in `style.css` for releases.

Changes made visually in the Site Editor are saved to the database, not to
these files. To bring them into Git, use the Create Block Theme plugin
("Save changes to theme"), then review the diff against these rules.
