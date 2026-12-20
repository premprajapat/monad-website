# Monad Electrotech

Drupal 11 website with a custom product catalogue, enquiry form and Sublime+ child theme. Keep this repository private. Review the terms in `license/` before sharing.

## Prepare a fresh checkout

Use Python 3, Composer 2 and a PHP environment compatible with the locked Drupal release. From the repository root run

```sh
python3 restore-theme.py
composer install --working-dir=web --no-dev --prefer-dist
```

On Windows use `py -3 restore-theme.py` for the first command. The script checks and joins the bundled theme parts and extracts them into `web/themes/contrib/`. Composer restores Drupal core and vendor libraries.

Serve only `web/`. Follow [README.txt](README.txt) from step 3 with a new database and the English Standard profile. Enabling Monad Electrotech seeds content and changes the homepage and active theme. For an existing site read [START-HERE.txt](START-HERE.txt) first. Check for Drupal security updates before deployment.

## Development

- Edit the module and frontend assets in `web/modules/custom/monad/`.
- Edit the active child theme in `web/themes/custom/monad_plus/`. The earlier standalone theme is in `web/themes/custom/monad_design/`.
- The extracted parent theme is ignored. Keep design changes in the child theme.
- Keep database credentials, uploaded files and database backups outside Git.
