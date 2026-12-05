# Dharmacopoeia

Code for the Dharmacopoeia WordPress site: a custom block theme, plus room
for custom plugins.

This repository mirrors WordPress's `wp-content` folder. It holds only our
own code. WordPress itself, `wp-config.php`, uploads and the database are
**not** in Git (see `.gitignore`). Pages and posts are edited in the
WordPress dashboard and live in the database.

## Structure

```
themes/dharmacopoeia/     The custom block theme
  style.css               Theme header (name, version) + small CSS extras
  theme.json              Colors, fonts, spacing, layout widths, block styles
  functions.php           PHP hooks (styles, pattern category)
  templates/              Page templates (index, single, page, archive, search, 404)
  parts/                  Reusable header and footer
  patterns/               Ready-made block layouts (e.g. hero banner)
plugins/                  Custom plugins (whitelist each one in .gitignore)
.wp-env.json              Local development config for @wordpress/env
```

## Local development

**Option A – LocalWP (easiest):** install [LocalWP](https://localwp.com),
create a site, then copy or symlink `themes/dharmacopoeia` into that
site's `wp-content/themes/` folder and activate it under
Appearance → Themes.

**Option B – wp-env (needs Docker and Node.js):**

```bash
npx @wordpress/env start
```

Then open http://localhost:8888 (admin: http://localhost:8888/wp-admin,
user `admin`, password `password`). Stop with `npx @wordpress/env stop`.

## Editing the theme

- Change colors, fonts and spacing in `theme.json`.
- Edit layouts visually in Appearance → Editor. Changes made there are
  saved to the database, not to these files. To bring them back into Git,
  use the Create Block Theme plugin's "Save changes to theme" option, then
  commit.
- Bump `Version` in `style.css` when you release changes.

## Deploying

Upload `themes/dharmacopoeia` to the server's `wp-content/themes/`, or
connect this repository to a host that deploys from GitHub.
