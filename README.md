# Limitless Interiors – WordPress site

This folder is the complete WordPress site for Limitless Interiors (Dutch, built from the Figma file
**Limitless Interiors - web design**): WordPress core, Contact Form 7 and the custom theme
`wp-content/themes/limitless`.

Not in the repository: `wp-config.php` (database password and keys), `.htaccess`, `wp-content/uploads/` (media),
logs, and the plugins that are installed on each server (see below). The theme's setup creates the pages, projects,
photos and forms, so a fresh install needs no database import.

## What's in it

| Path | What it is |
| --- | --- |
| `wp-admin/`, `wp-includes/`, `*.php` | WordPress core (7.1.5) with the Dutch translation |
| `wp-content/plugins/contact-form-7/` | Contact Form 7, for the two forms |
| `wp-content/themes/limitless/` | The custom theme (see below) |
| `html-backup/` | The static HTML site, the source of the theme (local only) |
| `design-data/` | Figma data and the build tools (local only) |
| `dist/limitless.zip` | The theme as an uploadable zip (local only) |

### Plugins to install on each server

| Plugin | Needed for |
| --- | --- |
| Advanced Custom Fields **PRO** | Editing the texts, photos and lists. Paid, so it is not in this repository: use your own licence. Without it the site still works and shows the saved content, but the fields cannot be edited. |
| Yoast SEO | Search engine titles, descriptions and the sitemap. Optional: without it the theme prints the titles and descriptions. |
| Classic Editor | A simple editor for the text pages. Optional. |
| WP Migrate | Moving the database between servers. Optional. |

## Install

1. Put the files on a server with PHP 8.0 or newer (tested on 8.3) and create an empty MySQL/MariaDB database.
2. Copy `wp-config-sample.php` to `wp-config.php`, fill in the database details and new keys
   (https://api.wordpress.org/secret-key/1.1/salt/), then open the site and run the WordPress installer (language: Nederlands).
3. Plugins → install and activate **ACF PRO** and the others above, and activate **Contact Form 7**.
4. Weergave → Thema's → activate **Limitless Interiors**. The setup runs once by itself: 15 pages, the projects, the photos, five
   review cards, the two forms, and drafts for the privacy statement and cookie policy.
5. If something is missing (for example because Contact Form 7 was activated later): **Weergave → Limitless instellen →
   Uitvoeren**. It only adds what is missing and never changes existing content.
6. Instellingen → Permalinks → save once if the pages give a 404 (writes `.htaccess`).
7. When the site goes live: Instellingen → Lezen → untick "Zoekmachines ontmoedigen".

To install only the theme on an existing WordPress, upload `dist/limitless.zip` under Weergave → Thema's → Nieuw thema
toevoegen → Thema uploaden (use SFTP if the host's upload limit is lower than the zip).

### Local (XAMPP)

- XAMPP serves this folder at http://localhost/limitless-interiors/ (admin: `/wp-admin/`).
- `php design-data/tools/wp-install.php install` and `php design-data/tools/wp-install.php setup` install the site from the command line.
- E-mails are not sent locally; a local-only plugin saves them in `wp-content/uploads/limitless-mail/`.

## Editing the website

| Where | What |
| --- | --- |
| Pagina's → a page | All texts, photos and lists of that page, in one tab per section |
| Projecten | The projects: card, own page (on/off), story, photos, labels and gallery |
| Reviews | The review cards |
| Website-instellingen | Phone, e-mail, address, opening hours, menu, services, footer, showroom block, 404 page |
| Contact | The forms: recipient, e-mail texts and messages |

- `*word*` in a title gives the accent colour.
- An emptied text shows the original text from the design again.
- A photo's description (alt text) is edited in the media library.
- Links between pages follow the page, not its address: pages can be renamed or moved.

## Pages

| Page | URL | Content |
| --- | --- | --- |
| Home | `/` | `templates/home.php` |
| Diensten | `/diensten/` | `templates/diensten.php` |
| Keukens | `/keukens/` | `templates/keukens.php` |
| Kasten op maat | `/kasten-op-maat/` | `templates/kasten.php` |
| Complete interieurs | `/complete-interieurs/` | `templates/interieurs.php` |
| Vloeren, wanden en traprenovatie | `/vloeren-wanden-traprenovatie/` | `templates/vloeren.php` |
| Meubels, accessoires en raamdecoratie | `/meubels-accessoires-raamdecoratie/` | `templates/meubels.php` |
| Badkamers | `/badkamers/` | `templates/badkamers.php` |
| 3D-ontwerp en lichtplan | `/3d-ontwerp-lichtplan/` | `templates/ontwerp.php` |
| Projecten | `/projecten/` | `templates/projecten.php` |
| A project | `/projecten/<project>/` | `templates/project.php` |
| Werkwijze | `/werkwijze/` | `templates/werkwijze.php` |
| Over ons | `/over-ons/` | `templates/over.php` |
| Showroom en contact | `/showroom-en-contact/` | `templates/showroom.php` |
| Ontdek het interieur | `/ontdek-het-interieur/` | `templates/ontdek.php` |
| Bedankt | `/bedankt/` | `templates/bedankt.php` (after sending a form; not in search engines) |
| Pagina niet gevonden | – | `404.php` |

## Theme structure

| Path (in `wp-content/themes/limitless/`) | What it is |
| --- | --- |
| `templates/` | The design's markup per page, with the shared header, footer and call-back window |
| `page-templates/`, `front-page.php`, `single-project.php` | Thin WordPress templates that load the above |
| `index.php`, `page.php`, `404.php` | Text pages and the 404 page |
| `inc/templates.php` | Page list: title, address, template, styles, scripts, search engine texts |
| `inc/content/` | The fields of each page with the design's texts and photos as default |
| `inc/fields.php`, `inc/acf.php` | Reading the fields, and the edit screens in ACF |
| `inc/projects.php`, `inc/reviews.php` | Projects and reviews |
| `inc/blocks.php`, `inc/menu.php` | Parts used on several pages, and the links in menu and footer |
| `inc/forms.php` | The two forms (Contact Form 7) |
| `inc/importer.php`, `inc/seeds/` | Weergave → Limitless instellen, and the first projects |
| `inc/seo.php`, `inc/assets.php` | Search engine texts; styles and scripts |
| `assets/` | CSS, JavaScript, photos and icons; `wp.css` and `wp.js` hold the WordPress-only parts |

`templates/`, `page-templates/`, `inc/content/` and `assets/` are generated from the HTML site with
`node design-data/tools/build-theme.js`; the shared files are in `design-data/tools/theme-src/`. Change them there, not in
the theme folder, because the next build overwrites the theme. `node design-data/tools/compare.js` compares the local
WordPress with the HTML site.

## Still to fill in

- Texts in square brackets come from the design and wait for real content: reviews, some project cards, material names and prices.
- Photos marked "Foto volgt" / "Cut-out volgt".
- The privacy statement and the cookie policy (drafts; the footer links to them once they are published).
- The address of the English website (Website-instellingen → Algemeen); until then "EN" does not lead anywhere.
- Mail: check the sender and recipient of both forms on the live server, and use SMTP if mails do not arrive.
- Google Fonts are loaded from Google. Host them on the own server if that is preferred for privacy.
