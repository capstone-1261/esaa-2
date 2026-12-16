<p align="center"><img src=".github/vkm-logo.svg" alt="Team VKM" width="240"></p>

# ESAA WordPress theme (esaa-2)

A custom WordPress theme for the **Edmonton Students' Advocacy Association (ESAA)**, a student-led advocacy group
working for a better future in education. Built by **Team VKM** (Victor, Khue and Martin) for the NAIT Digital Media &
IT Web Capstone, Fall 2026, and chosen by ESAA as their website.

**Status:** handed over to ESAA in December 2026. The students no longer maintain it. This README is for developers
who want to fork the theme, run it locally, or deploy their own copy.

---

## Contents

1. [Features](#features)
2. [Requirements](#requirements)
3. [Install the theme on a WordPress site](#install-the-theme-on-a-wordpress-site)
4. [Run it locally](#run-it-locally)
5. [How the theme is organised](#how-the-theme-is-organised)
6. [Content model](#content-model)
7. [Making changes](#making-changes)
8. [Deploy with GitHub Actions](#deploy-with-github-actions)
9. [Not included](#not-included)
10. [Credits and license](#credits-and-license)

---

## Features

- **Hybrid classic theme:** PHP templates for every layout, `theme.json` for design tokens only (colours, fonts,
  spacing, type scale). Not a block theme, no page builder and no Site Editor templates.
- **No build step:** plain PHP, CSS and vanilla JavaScript. Nothing to compile, so it runs on any shared host.
- **Custom content types:** Events, Zines, Interviews, Past Events and Execs, with fields from Advanced Custom Fields
  (free).
- **Events** show upcoming dates only, soonest first; each event drops off the day after it happens.
- **Articles hub** with Zines (PDF downloads), Interviews (YouTube embeds) and Past Events write-ups.
- **Site search** across events, articles and pages, with a type label on each result.
- **Contact form** without a plugin: validation, a nonce and a honeypot field, sent with `wp_mail()`.
- **Execs** choose whether their name and email appear on the Contact Us page (opt-in).
- **Accessibility:** built toward WCAG 2.1 AA: contrast-checked colours, visible focus, keyboard menus, skip link,
  reduced-motion support, and a scrolling banner that pauses and stops by itself.
- **Self-hosted fonts** (no Google Fonts requests) and AVIF images through the Modern Image Formats plugin.

## Requirements

| | Version |
|---|---|
| WordPress | 6.5 or newer (tested up to 7.1) |
| PHP | 8.1 or newer (developed on 8.5) |
| [Advanced Custom Fields](https://wordpress.org/plugins/advanced-custom-fields/) (free) | **Required.** Without it, event dates, bylines and exec details are empty and an admin notice appears. |
| [Modern Image Formats](https://wordpress.org/plugins/webp-uploads/) | Optional. Converts uploads to AVIF. |

## Install the theme on a WordPress site

1. Copy the repository into `wp-content/themes/esaa-2/` (clone it there, or download the ZIP and rename the folder).
   **Keep the folder name `esaa-2`.** WordPress stores Customizer settings and menu locations under the folder name,
   so renaming it later loses them.
2. Install and activate **Advanced Custom Fields**. The field groups load automatically from `acf-json/`.
3. Activate the theme in **Appearance > Themes** (it is listed as "ESAAxVKM").
4. Create these pages. The slugs matter, because each one has its own template:

   | Page | Slug | Template |
   |---|---|---|
   | Home | any | `front-page.php` (set it in **Settings > Reading > Your homepage displays > A static page**) |
   | About Us | `about-us` | `page-about-us.php` |
   | Articles | `articles` | `page-articles.php` |
   | Contact Us | `contact-us` | `page-contact-us.php` |
   | Privacy Policy | any | `page.php` (select it in **Settings > Privacy**; the footer link appears once it is published) |

5. Build two menus in **Appearance > Menus** and assign them to **Primary navigation** and **Footer quick links**.
   A menu item pointing at the Contact Us page is styled as a button automatically.
6. Upload the logo in **Appearance > Customize > Site Identity**.
7. Fill in **Appearance > Customize > ESAA settings**: footer blurb, contact email, where contact form messages go,
   Instagram link, banner slogans, and the intro line for each listing page.

Permalinks for the custom post types are rebuilt automatically the first time the theme loads, so you don't need to
re-save **Settings > Permalinks**.

## Run it locally

We used [LocalWP](https://localwp.com/). Any local WordPress setup works.

1. In LocalWP, create a site (we named ours `esaa-vkm`). Choose **Custom** and match your host: we used PHP 8.5,
   Apache and MariaDB 10.11 to mirror Hostinger.
2. Clone the theme into the site's themes folder:

   ```bash
   cd "<your site>/app/public/wp-content/themes"
   git clone https://github.com/capstone-1261/esaa-2.git
   ```

   (Fork it first and clone your fork if you plan to push changes.)
3. Follow [Install the theme](#install-the-theme-on-a-wordpress-site) above.
4. To work with real content, export the live site with **All-in-One WP Migration** and import it into your local
   site. This replaces the local database, including users.

LocalWP sends all email to its built-in Mailpit inbox (**Tools > Mailpit**), so contact form tests never reach a real
inbox.

## How the theme is organised

```
style.css              Theme header only (name, version, requirements). No styles here.
functions.php          Theme supports, menus, CSS and JS loading, then loads inc/*.
theme.json            Design tokens: colours, fonts, spacing, type scale. No layout settings.
front-page.php, page-*.php, archive-*.php, single-*.php, search.php, 404.php, page.php, index.php
                       Page templates (WordPress picks the most specific one for each URL).
header.php, footer.php, searchform.php
template-parts/        Cards (event, zine, article, exec, contact), pagination, breadcrumbs, call to action.
inc/
  post-types.php       Registers the five content types and their URLs.
  queries.php          What listing pages show: upcoming events only, 12 per page, search scope.
  acf.php              Safe field access (esaa_field), the missing-ACF notice, admin guards.
  customizer.php       Appearance > Customize > ESAA settings.
  contact-form.php     Contact Us form handling and email.
  template-tags.php    Date and card helpers used in templates.
  navigation.php       Adds the button style to the Contact Us menu item.
  icons.php            Inlines SVG icons from assets/icons/.
acf-json/              ACF field groups, one JSON file per group (kept in Git).
assets/
  css/                 base, header, footer, breadcrumbs, articles and components (loaded on every page)
  css/pages/           One file per template, loaded only on that template (see below).
  js/                  navigation.js (menus and search panel), slogan-banner.js, what-we-do.js
  fonts/               Self-hosted .woff2 files.
  icons/, images/      SVG icons, the logo, card decorations.
```

**Per-template CSS:** `functions.php` looks for `assets/css/pages/<template file name>.css` and loads it only on pages
that use that template. For example `archive-event.php` gets `assets/css/pages/archive-event.css`. To style a new
template, create the matching file; nothing else to register.

**Design tokens:** use the `theme.json` values through CSS custom properties, for example
`var(--wp--preset--color--navy)`, `var(--wp--preset--spacing--24)` and `var(--wp--preset--font-size--step-1)`.
Colours named "decoration only" in `theme.json` fail contrast as text; don't use them for text.

**Cache busting:** every stylesheet and script is versioned with its file's modified time, so visitors get changes as
soon as the files are uploaded.

## Content model

| Type | Admin menu | Public URL | Fields (ACF) |
|---|---|---|---|
| Event | Events | `/events/`, `/events/<name>/` | Date, start time, location name, address. Description in the editor, poster as the featured image. |
| Zine | Zines | `/articles/zines/` | Byline, PDF file. Cover as the featured image. |
| Interview | Interviews | `/articles/interviews/` | YouTube URL, interview date. |
| Past Event | Past Events | `/articles/past-events/` | Byline. Write-up and photos in the editor. |
| Exec | Execs | none (shown on About Us and Contact Us) | Grade, school, email, show on Contact Us, quote. Bio in the editor, photo as the featured image, order in Page Attributes. |

The Home and About Us pages also have their own field groups (hero, buttons, mission and vision, What We Do tiles), so
ESAA edits those sections as fields instead of blocks.

## Making changes

- **Branches and pull requests:** branch from `main`, keep each pull request to one change, merge when reviewed.
- **Commit messages:** [Conventional Commits](https://www.conventionalcommits.org/), for example
  `fix: stop the menu overlapping the logo on mobile`.
- **Code style:** [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/). Prefix PHP
  functions with `esaa_`; the text domain is `esaa`.
- **ACF field groups:** edit them only on a local site. ACF writes each change to `acf-json/`, which you commit. The
  field group editor is hidden on any site whose environment type isn't `local` (LocalWP sets this for you), because
  edits made on a live site would be overwritten by the next deploy.
- **Changing a post type's URL:** update `inc/post-types.php`, then raise `ESAA_REWRITE_VERSION` at the top of that
  file so every site rebuilds its permalinks once.
- **Releases:** bump `Version:` in `style.css` (minor for new features, patch for fixes).

## Deploy with GitHub Actions

`.github/workflows/deploy.yml` uploads the theme over FTP every time `main` changes, and you can also run it by hand
from the **Actions** tab. It only uploads files that changed since the last run. Until you add the FTP details below,
the workflow skips the upload with a notice instead of failing.

### 1. Make an FTP login for the theme folder

On **Hostinger:** open hPanel, choose the website, then **Files > FTP Accounts**. Create an FTP account whose
directory is the theme folder, for example `public_html/wp-content/themes/esaa-2`. Note the FTP host (shown on the same
page), the username and the password.

On **another host:** any FTP account that can write to `wp-content/themes/esaa-2/` works.

### 2. Add the details to GitHub

In your repository, open **Settings > Secrets and variables > Actions**.

| Name | Type | Value |
|---|---|---|
| `FTP_SERVER` | Secret | The FTP host, for example `ftp.example.com` or the server IP. |
| `FTP_USERNAME` | Secret | The FTP account's username. |
| `FTP_PASSWORD` | Secret | The FTP account's password. |
| `FTP_SERVER_DIR` | Variable (optional) | The theme folder as the FTP account sees it, ending in a slash, for example `public_html/wp-content/themes/esaa-2/`. Leave it out if the FTP account opens straight into the theme folder (step 1). |

Never put these values in a file in the repository.

### 3. Turn on Actions and deploy

1. If you forked the repo, open the **Actions** tab and enable workflows (GitHub turns them off in forks).
2. Push to `main`, or open **Actions > Deploy theme over FTP > Run workflow**.
3. The first run uploads every file; later runs only send what changed. The action keeps a
   `.ftp-deploy-sync-state.json` file in the theme folder on the server to track this. Don't delete it, or the next
   run uploads everything again.
4. On the site, activate the theme and install ACF if they aren't already (see
   [Install the theme](#install-the-theme-on-a-wordpress-site)).

To stop deploying, delete the `FTP_SERVER` secret: the workflow then skips the upload.

## Not included

ESAA's project brief listed a few features that weren't built, because the details for them weren't provided during
the project. The site was built from what ESAA communicated to the team and from their Instagram page. These would be
good next steps for a fork:

- A student art and photography gallery.
- An optional RSVP or registration link on events.
- A resources section with links to outside organizations and support services.
- An exec role or title field (execs currently show grade and school).
- Search engine meta descriptions (the theme outputs page titles only; an SEO plugin can add the rest).

## Credits and license

- **Team VKM:** Victor, Khue and Martin, NAIT Digital Media & IT, Web Capstone, Fall 2026.
- **Fonts:** Anton, Cabin and Covered By Your Grace, from Google Fonts, under the SIL Open Font License 1.1.
- **Icons:** from [SVG Repo](https://www.svgrepo.com/), under each collection's own license (CC BY 4.0, MIT, Apache 2.0,
  MPL 2.0, SIL OFL 1.1 or public domain). Sources, authors and licenses for every icon: `assets/icons/LICENSES.md`.

### License

Copyright (C) 2026 Edmonton Students' Advocacy Association. Under the project agreement between NAIT and ESAA, the
copyright in this theme belongs to ESAA.

The theme's code (PHP, CSS, JavaScript and `theme.json`) is licensed under the
[GNU General Public License v2 or later](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html), the same license as
WordPress. The full text is in [`LICENSE`](LICENSE). You may use, change and share it under those terms; if you share a
changed version, it must stay under the GPL too.

Not covered by the GPL:

- **ESAA's name, logo and site content** belong to ESAA. Replace them in your fork.
- **The Team VKM logo** in `.github/` belongs to Team VKM.
- **Fonts and icons** keep their own licenses, listed above and in `assets/icons/LICENSES.md`.
