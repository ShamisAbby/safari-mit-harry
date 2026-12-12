# Deployment

Pushing to `main` deploys to https://safarimitharry.com automatically
(`.github/workflows/deploy.yml`, FTPS upload of changed files only).

## One-time setup
FTP host `77.37.37.66`, user `u713307449.safarimitharry.com`, folder `./` (the FTP account opens directly in public_html) are set in the workflow.
Add one repository secret: GitHub → Settings → Secrets and variables → Actions → New repository secret
→ name `FTP_PASSWORD`, value = the FTP password (hPanel → Files → FTP Accounts → Change FTP password).

## Never uploaded (server-only)
`.env`, `database/*.sqlite*`, `storage/app`, `storage/framework`, `storage/logs`,
`bootstrap/cache`, `vendor/`, `node_modules/`, source images/packages.

## After changing…
- **CSS/JS (resources/)**: run `npm run build` locally and commit `public/build`.
- **composer.json**: dependencies are not uploaded; update `vendor/` on the server via SSH (`composer install --no-dev`).
- **migrations**: run `php artisan migrate --force` on the server (SSH).
- **config/**: if config is cached on the server, run `php artisan config:clear`.
