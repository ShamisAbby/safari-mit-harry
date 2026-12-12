# Deployment

Pushing to `main` deploys to https://safarimitharry.com automatically
(`.github/workflows/deploy.yml`, FTPS upload of changed files only).

## One-time setup: repository secrets
GitHub → Settings → Secrets and variables → Actions → New repository secret:

| Secret | Value |
|---|---|
| `FTP_SERVER` | FTP host from hPanel → Files → FTP Accounts (e.g. `ftp.safarimitharry.com` or the IP shown) |
| `FTP_USERNAME` | FTP username from the same page (e.g. `u713307449` or `u713307449.safarimitharry.com`) |
| `FTP_PASSWORD` | That FTP account's password |
| `FTP_SERVER_DIR` | *(optional)* folder of the site as seen from FTP, ending in `/`. Default: `domains/safarimitharry.com/public_html/`. If the FTP account opens directly in public_html, set it to `./` |

## Never uploaded (server-only)
`.env`, `database/*.sqlite*`, `storage/app`, `storage/framework`, `storage/logs`,
`bootstrap/cache`, `vendor/`, `node_modules/`, source images/packages.

## After changing…
- **CSS/JS (resources/)**: run `npm run build` locally and commit `public/build`.
- **composer.json**: dependencies are not uploaded; update `vendor/` on the server via SSH (`composer install --no-dev`).
- **migrations**: run `php artisan migrate --force` on the server (SSH).
- **config/**: if config is cached on the server, run `php artisan config:clear`.
