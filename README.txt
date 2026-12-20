MONAD ELECTROTECH  |  DRUPAL 11
Installation and editing guide

This package contains a complete unconfigured Drupal 11.5.1 distribution with
dependencies, the Monad Electrotech module and the Monad Sublime+ child theme.
Use it for a fresh site. Keep your current website running until review is complete.
The module sets the site name, front page and default theme and creates 24 records.
Do not enable it on a populated Drupal installation.

INSTALL ON A STAGING HOST
1. Use a Drupal 11 capable PHP host with a new empty database. Local tests used
   PHP 8.4 and SQLite. For production check your host's Drupal requirements at
   https://www.drupal.org/docs/getting-started/system-requirements
2. Unzip the package and point the web server's document root to the web
   directory inside it. Preserve dotfiles including .htaccess. Use a server
   configured for Drupal clean URLs. Keep this README outside the web root.
3. Visit the staging URL. Choose English and the Standard installation profile.
   Enter the new database details and create your administrator account.
4. Sign in. Open Extend at /admin/modules and enable Monad Electrotech.
   The bundled theme activates automatically. Clear caches at
   /admin/config/development/performance if needed. Visit the home page.
5. Review the Drupal status report, available security updates and the site's
   trusted host settings before launch. Use HTTPS and backups. Check who may
   administer the site, review retention for enquiries and add your privacy
   notice. Keep Drupal and its dependencies updated.

EDIT CONTENT
Open /admin/content. Filter by the Monad content type and click Edit.
Use /node/add to add products, clients, guides, services or FAQs.
Save published changes to update the shared website. Use the catalogue links
for the public product pages. Drupal's generic node view is separate.
Product URL keys should be unique, e.g. buck-mini. Choose Buck converter or
Boost converter to include an item in the correct listing. Enter technical
details as Label:Value on separate lines. Add one application per line.
The product URL is /products/ followed by the URL key.
News uses /news/ followed by its URL key. Separate sections with a blank line
and use Heading|Paragraph in each. Use the optional Image field for photos.
Add client records only with approval. The fallback groups disappear when
the first client is published. Preserve the original home, about, optical-meter-reader
and ac-dc-adapter URL keys because the layout references them.
Landing content 'home' controls the first two headline lines and introduction.
Other layout labels, navigation and styling live in the module's Twig and CSS.

ADMINISTRATION
Staff login is /user/login. Administrators can review enquiries under
/admin/content/monad-quotes. The form stores messages in the database.
There is no outgoing email integration. Browser-only edits and enquiries from
the previous site are not included. No passwords or test records are included.

REVIEW
The product descriptions are illustrative and need confirmed model data.
Review the artwork, 3D model, FAQs and process with your team before launch.
The main artwork comes from your supplied reference image with embedded labels.
The custom files are in web/modules/custom/monad and web/themes/custom/monad_plus.
The 3D source and third-party licence notices are in the module's assets folder.
Rebuild model.js with esbuild using the bundled view.source.txt as a JavaScript
entry and three 0.180.0. Fonts and the 3D runtime are served locally.

TESTS
A fresh copy was installed locally using the Standard profile. HTTP tests covered
home, catalogue, category filters, four products, news, a guide, services, about,
search and quote submission. The inbox denied anonymous access. Visual parity
and performance on your production host remain to be checked.
