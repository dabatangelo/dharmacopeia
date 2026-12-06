# Dharmacopoeia

Code for the Dharmacopoeia WordPress site: a custom block theme, plus room
for custom plugins.

This repository mirrors WordPress's `wp-content` folder and holds only our
own code. WordPress itself, `wp-config.php`, uploads and the database are
**not** in Git (see `.gitignore`). Pages and posts are edited in the
WordPress dashboard and live in the database.

## Structure

```
themes/dharmacopoeia/   The custom block theme (see its CLAUDE.md for design rules)
tools/setup-site.php    One-time site setup: pages, menu, logo, front page
tools/apply-about-page.php  Fill the About page with the theme's About layout
plugins/                Custom plugins (whitelist each one in .gitignore)
.wp-env.json            Optional Docker-based local environment (@wordpress/env)
```

## Local development (LocalWP on Windows)

1. Clone this repository, e.g. to `C:\Users\YOU\dharmacopoeia`.
2. Link the theme into your LocalWP site (PowerShell, no admin needed;
   adjust the site folder name):

   ```powershell
   New-Item -ItemType Junction -Path "$HOME\Local Sites\SITE-FOLDER\app\public\wp-content\themes\dharmacopoeia" -Target "$HOME\dharmacopoeia\themes\dharmacopoeia"
   ```

3. In LocalWP, right-click the site → **Open site shell**, then run:

   ```
   wp eval-file "C:\Users\YOU\dharmacopoeia\tools\setup-site.php" samples
   ```

   This activates the theme, creates the Home, Writings, About and Contact
   pages, sets the front page, imports the logo and builds the menu. Leave
   off `samples` if you don't want three placeholder posts. It's safe to
   run again.

## Editing the theme

- Design tokens (colors, fonts, sizes, spacing) live in
  `themes/dharmacopoeia/theme.json`. Rules for consistent edits are in
  `themes/dharmacopoeia/CLAUDE.md`.
- Edits made in Appearance → Editor are saved to the database, not to these
  files. Use the Create Block Theme plugin's "Save changes to theme" to
  bring them back into Git.

## Deploying

Upload `themes/dharmacopoeia` to the server's `wp-content/themes/`, or
connect this repository to a host that deploys from GitHub. Then run
`tools/setup-site.php` once on the server (most hosts offer WP-CLI), or
create the pages and menu by hand.
