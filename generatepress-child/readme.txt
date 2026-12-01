Gawoori GeneratePress Child — Newspaper Edition 2.0.0

A responsive newspaper-style GeneratePress child theme for Gawoori, featuring
editorial grids, featured stories, category sections, dark mode, and a
customizable footer.

INSTALLATION
1. Install the GeneratePress parent theme.
2. Upload this generatepress-child directory to wp-content/themes/.
3. Activate Gawoori GeneratePress Child under Appearance > Themes.
4. Assign your existing navigation menu to the primary menu location.
5. Clear your WordPress, hosting, and CDN caches after updating the files.

No frontend build step or Node.js dependencies are required.

LAYOUTS
- Homepage: one central lead story, four briefs, and two supporting stories.
- Category sections: two four-column grids, a feature story, and a carousel.
- Latest posts: a paginated article list with a sidebar.
- Matching article, archive, search, standard page, and 404 templates.
- Responsive menu drawer, RSS links, and a reader-controlled dark mode.
- Existing featured images are used when available. Posts without a featured
  image display their category name; the theme does not source images itself.

HOMEPAGE CATEGORIES
The preferred category slugs are defined in gawoori_editorial_categories()
in functions.php. The homepage uses the first four populated matches.
Update this list when adapting the theme to a different site.

FOOTER
The footer displays a site introduction, recent posts, tags, authors, and RSS.
Configure these widget areas under Appearance > Widgets:
- gawoori-footer-about: replace the default Gawoori introduction.
- gawoori-footer-connect: add a newsletter form, social links, or other blocks.

Assign footer links to the gawoori-footer menu location. If no footer menu is
assigned, the configured WordPress privacy policy link is displayed instead.
Newsletter services and social accounts are not connected automatically.

ADVERTISING
The existing widget area IDs are retained:
- gawoori-ad-header: below the header.
- gawoori-ad-content: the homepage ad placement.
- gawoori-ad-article: single-post content only (AdSense In-article units).
- gawoori-ad-sidebar: the article and homepage sidebar.

Empty areas are hidden from visitors. Administrators see placement previews.
The single-post content ad is inserted after the fourth paragraph, or appended
to shorter articles.

DEPENDENCIES
- GeneratePress is required and is not included in this package.
- Oswald, Merriweather, Noto Sans KR, and Noto Serif KR load from Google Fonts.
- Compatible Post Views Counter functions enable view counts and view-based
  popular posts. Without them, popular posts are selected by comment count.

SOURCE
https://github.com/hanbrandon/the-fox-news-wordpress-theme

This is Gawoori's GeneratePress child theme, inspired by a newspaper-style
layout. It does not include the commercial Fox theme.
Uploading theme files does not replace the WordPress database or content.
GitHub Actions deploys child-theme changes on main to Hostinger. Each deployment
backs up the live child theme outside the web root before synchronizing files.
See the repository README for deployment settings and rollback instructions.
