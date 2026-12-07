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

## Publishing to staging (Hostinger)

Two parts: a one-time full copy of the local site (content + files), then
automatic theme deploys from GitHub.

### 1. One-time full copy: LocalWP → staging

This replaces everything on staging with your local site.

1. On the **local** site, install **All-in-One WP Migration** (Plugins → Add New).
2. All-in-One WP Migration → **Export** → *Find/Replace*: leave it; the import
   rewrites URLs for you. Export to **File** and download the `.wpress` file.
3. Log in to the **staging** site's dashboard (hPanel → WordPress → Staging →
   *Dashboard*), install the same plugin, then **Import** the `.wpress` file.
   If it's over the upload limit, upload it via hPanel's File Manager into
   `wp-content/ai1wm-backups/` and restore from **Backups** instead.
4. After import, log in again with your **local** admin username/password,
   then go to Settings → Permalinks and click **Save** twice.

Because the theme is linked into LocalWP (a junction), the export leaves
the theme folder out, and staging shows a blank page until the theme is
there. After importing, run the *Deploy to staging* workflow (part 2), or
upload a zip of `themes/dharmacopoeia` in Appearance → Themes → Add New
Theme → Upload Theme.

Repeat this whenever you want staging's content to match local again.
It overwrites staging's database, so don't edit content on staging that you
want to keep.

### 2. Automatic theme deploys: GitHub → staging

`.github/workflows/deploy-staging.yml` copies `themes/dharmacopoeia` (and any
custom plugins) to staging over SSH on every push to `main`, or on demand
from the repository's **Actions** tab → *Deploy to staging* → *Run workflow*.

One-time setup:

1. **Turn on SSH**: hPanel → Advanced → **SSH Access** → enable. Note the
   IP, port (usually `65002`) and username (`u…`).
2. **Make a deploy key** on your PC (PowerShell):

   ```powershell
   ssh-keygen -t ed25519 -f "$HOME\.ssh\hostinger_deploy" -N '""' -C "github-deploy"
   ```

   In hPanel → SSH Access → **SSH keys**, add the contents of
   `hostinger_deploy.pub`.
3. **Find the staging path**: hPanel → File Manager, open the staging site's
   folder and copy the full path of its `wp-content` folder, e.g.
   `/home/u123456789/domains/example.com/public_html/staging/wp-content`.
   Or connect with `ssh -p 65002 u…@IP` and run `pwd` inside it.
4. **Add GitHub secrets**: repository → Settings → Secrets and variables →
   Actions → *New repository secret*:

   | Name | Value |
   |---|---|
   | `STAGING_SSH_HOST` | server IP |
   | `STAGING_SSH_PORT` | `65002` |
   | `STAGING_SSH_USER` | `u…` username |
   | `STAGING_SSH_KEY` | whole contents of `hostinger_deploy` (the private file, no `.pub`) |
   | `STAGING_WP_CONTENT` | path from step 3 |

5. Run the workflow once from the Actions tab and check staging.

Note: theme changes made in Appearance → Editor on staging live in staging's
database and override the theme files. Make design changes locally and
commit them instead.
