# Gawoori Newspaper Theme

A newspaper-style WordPress child theme built on **GeneratePress** for [Gawoori](https://gawoori.net/). It pairs a bold masthead, condensed headlines, serif body text, and fine column rules with layouts driven by existing WordPress posts and categories.

The design takes inspiration from The Fox Newspaper demo. This repository contains Gawoori's GeneratePress child theme; it does not include the commercial Fox theme or the GeneratePress parent theme.

## Features

- **Editorial homepage:** one central lead story, four brief stories on the left, and two supporting stories on the right.
- **Category sections:** two four-column news grids, a large feature story, and an image carousel.
- **Article layouts:** centered headlines, featured images when available, readable body text, author details, tags, comments, and previous/next navigation.
- **Consistent templates:** category, tag, author, date, search, standard page, blog index, and 404 views.
- **Responsive navigation:** a sticky masthead, a menu drawer, search, and RSS links.
- **Light and dark modes:** the reader's selection is saved in their browser.
- **Four-column footer:** site introduction, recent posts, tags, authors, and configurable widget areas.
- **Optional advertising:** header, article, and sidebar placements using WordPress widgets.
- **Image fallbacks:** posts without featured images display their category name.
- **Keyboard support:** visible focus styles, a skip link, Escape-to-close controls, and reduced-motion support.

## Requirements

- A working WordPress installation.
- The [GeneratePress](https://wordpress.org/themes/generatepress/) parent theme installed in `wp-content/themes/generatepress/`.

No Node.js dependencies, bundler, or frontend build step are required.

## Installation

1. Download or clone this repository.
2. Install the GeneratePress parent theme if it is not already installed.
3. Copy **only** the `generatepress-child` directory into your site's `wp-content/themes/` directory.
4. In WordPress, open **Appearance → Themes** and activate **Gawoori GeneratePress Child**.
5. Assign your navigation menu to the primary menu location under **Appearance → Menus**.
6. Clear any WordPress, hosting, or CDN cache after replacing the theme files.

For installation through **Appearance → Themes → Add New → Upload Theme**, first create a ZIP containing the `generatepress-child/` folder. GitHub's repository ZIP includes an extra outer directory, so it should not be uploaded directly as a theme package.

## Configuration

### Branding and menus

The masthead uses the site title and tagline from **Settings → General**. The footer introduction includes Gawoori-specific text, which can be replaced through the footer introduction widget area.

If no primary menu is assigned, the theme lists populated categories from its preferred category list. Assign a separate menu to the **푸터 메뉴** (Footer menu) location for footer links. Otherwise, the footer displays the privacy policy link configured in WordPress, when available.

### Homepage content

The homepage automatically selects the seven most recent published posts for the lead section. It also displays category sections and a paginated latest-post list.

Category selection is defined in `gawoori_editorial_categories()` in [`functions.php`](generatepress-child/functions.php). The preferred slugs are `stock`, `crypto`, `wordpress`, `coding`, `javascript`, `technology`, `shopify`, and `health-2`. Only categories with published posts are included; the homepage uses the first four matches.

The first two category sections display up to four articles each. The third displays one large feature, and the fourth displays up to four carousel slides. Adjust the preferred slugs when adapting the theme to another site.

### Footer widgets

Configure these areas under **Appearance → Widgets**:

| Widget area | Purpose |
| --- | --- |
| `gawoori-footer-about` — 푸터 — 소개 | Replace the default site introduction. |
| `gawoori-footer-connect` — 푸터 — 구독 / 소셜 | Add your own newsletter form, social links, or other blocks. |

Newsletter subscriptions require a working form or service integration supplied through the widget area. The theme does not connect to an email marketing service automatically.

### Advertising

| Widget area | Placement |
| --- | --- |
| `gawoori-ad-header` | Below the header. |
| `gawoori-ad-content` | Within single-post content and in the homepage ad placement. |
| `gawoori-ad-sidebar` | In the article and homepage sidebar. |

Empty ad areas are hidden from visitors. Administrators can see placement placeholders. On single posts, the content ad is inserted after the fourth paragraph, or appended when the article is shorter.

### Images and popularity

Use WordPress's **Featured image** setting to add article photography. Existing featured images are used directly; no images are downloaded, generated, or uploaded automatically.

When compatible Post Views Counter functions are available, the theme displays view counts and uses them for popular posts. Otherwise, it selects popular posts by comment count.

### Typography

The theme loads **Oswald**, **Merriweather**, **Noto Sans KR**, and **Noto Serif KR** from Google Fonts. The CSS includes fallback font families for when these fonts are unavailable.

## Repository structure

```text
generatepress-child/
├── assets/newspaper.js     # Menu drawer, color mode, and carousel controls
├── inc/newspaper.php       # Shared cards, metadata, sidebars, and widget setup
├── header.php              # Masthead and navigation
├── footer.php              # Footer widgets and site information
├── front-page.php          # Editorial homepage
├── single.php              # Article template
├── archive.php             # Shared listing layout
├── category.php            # Category listing entry point
├── index.php               # Blog listing fallback
├── search.php              # Search results entry point
├── searchform.php          # Search form
├── page.php                # Standard page template
├── 404.php                 # Not-found page
├── functions.php           # Assets, category selection, images, and advertising
├── style.css               # Theme metadata and responsive styles
└── readme.txt              # Installation notes included in the theme package
```

## Deployment status

This repository contains theme files only. Pushing a commit to GitHub does not update the live WordPress site. Automatic deployment to Hostinger has not been configured.

Local backup archives, installation ZIP files, preview images, and environment files are excluded from version control. Deploy only `generatepress-child/` to the matching child-theme directory on the server.
