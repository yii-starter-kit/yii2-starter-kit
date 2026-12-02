# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [5.0.2] - 2026-12-02

A hardening release. Read "Upgrading from 5.0.1 to 5.0.2" in
`docs/upgrade-5.0.md` before deploying: it lists the new environment variable,
the web server changes to copy into your own configuration, and a check to run
on existing uploads.

### Added

- `DEBUG_ALLOWED_IPS` decides which addresses may open Gii and the debug
  toolbar. It takes IPs, `*` prefixes or CIDR ranges, and defaults to loopback
  and private networks (`127.0.0.1,::1,10.*,172.16.0.0/12,192.168.*`), so the
  Docker setup keeps working. An empty value allows nobody. Behind a reverse
  proxy on a private network, narrow it.
- `file/storage/upload-image`, an images-only upload action, now used for
  article thumbnails and carousel images.
- Release automation: `make changelog`, `make release` and `make tag`, with
  commit messages and pull request titles linted by commitlint in CI.
- `AGENTS.md` as the single instructions file for coding agents, a policy for
  AI-assisted contributions, the ADR format in `docs/adr/`, and a trust model
  and report requirements in `SECURITY.md`.

### Changed

- The backend `rbac` module and its menu are for administrators only. The rule
  is enforced by the backend access rules and by the module itself.
- Uploads are checked against allow-lists in `common\validators\UploadRules`.
  Thumbnails, carousel images, editor images and avatars accept jpg, jpeg, png,
  gif and webp, with the content type checked as well. Attachments also accept
  pdf, office documents, txt, csv and zip. Every upload action now requires the
  CSRF token; the bundled widgets send it, custom upload clients must send
  `X-CSRF-Token`.
- The backend file manager is rooted at `storage/web/source` instead of
  `storage/web`. It accepts only the attachment types, refuses executable and
  hidden file names, and no longer extracts archives.
- The storage nginx server runs only `storage/web/index.php`; any other `.php`
  file under storage is refused. `storage/web/source/.htaccess` does the same on
  Apache and needs `AllowOverride` to include `Options` and `FileInfo`.
- `docker/nginx/vhost_single_domain.conf` serves only `frontend/web`,
  `backend/web` and `storage/web`. The rest of the project tree, including
  runtime logs, configuration and `vendor/`, returns 404.
- The backend no longer opens the debug toolbar's routes to guests.
- Article and page `view` values must be plain view names
  (`^[a-z0-9_-]+$`). A stored value that does not match renders the default
  view.
- Article attachments can be downloaded only while their article is published.

### Fixed

- Backend pages printed some user-controlled text without encoding it: the
  widget text, menu and carousel grids, the log detail page, the timeline and
  the user menu. All of it is encoded now.
- `/content/page/create` in the backend failed because its view did not exist.
- Dependency updates: `symfony/http-foundation` 7.4.25 and `symfony/yaml`
  8.1.13; `cross-spawn`, `serialize-javascript` and `terser` in the frontend
  build.
- The release tag pattern is anchored and the signing checklist in the pull
  request template is corrected.
- `docs/testing.md` and `AGENTS.md` showed `codecept run <app>`, which does not
  work with the root configuration. They now use
  `codecept run -c tests/<app> <suite>`. The backend unit suite boots again.

## [5.0.1] - 2026-10-22

### Added

- `SECURITY.md`, with private vulnerability reporting enabled so a report does
  not have to start as a public issue.
- `.editorconfig`, and a `packageManager` pin so npm uses the version the
  lockfile was generated with.
- CI now runs `composer validate --strict` and `composer audit --locked`, so an
  unbound constraint or a new advisory fails the build instead of shipping.

### Changed

- Patch-level dependency updates: `yiisoft/yii2-debug` 2.1.28,
  `yiisoft/yii2-bootstrap4` 2.0.12, `yiisoft/yii2-gii` 2.2.7,
  `vlucas/phpdotenv` 5.7.0 and `yii-starter-kit/sitemaped` 2.0.2.
- `yiisoft/yii2-debug` moved to `require-dev`. It is only loaded when
  `YII_DEBUG` is on, so production installs no longer ship the debugger.
- `asofter/yii2-imperavi-redactor` is pinned to `dev-master` instead of the
  unbound `>=0.0.3@dev`, which lets `composer validate --strict` pass.
- `axllent/mailpit` is pinned to `v1.31.6` instead of `latest`, and
  `node_modules` / `vendor` are excluded from the Docker build context.
- The quickstart no longer passes `--ignore-platform-reqs` to
  `composer create-project`. It was a Heroku-era workaround and hid genuine
  platform mismatches behind a package that then failed at runtime.

### Fixed

- Runtime PHP settings now actually reach the containers. The old
  `docker/php/php.ini` was only consumed by `docker/php/Dockerfile`, which
  `docker-compose.yml` never built, so most of its values were inert. It also
  duplicated the base image's `conf.d/base.ini`, which already sets the
  timezone, `expose_php`, `cgi.fix_pathinfo`, the `upload_progress` mitigation
  for CVE-2026-109619 and a tuned OPcache block.
- Uploads are no longer capped at the image default of 60M. `memory_limit`,
  `upload_max_filesize` and `post_max_size` are raised together so the
  CVE-2026-109618 invariant still holds: a request body stays below
  `memory_limit`.
- nginx no longer caps request bodies at 32m (16m on the backend) while PHP
  accepts 512m; the limit now matches `post_max_size`, which previously meant
  large uploads were rejected before PHP ever saw them.
- nginx no longer refuses to start with `host not found in upstream` while a
  PHP container is being recreated. Upstreams are resolved through Docker's
  embedded DNS at request time, so a missing backend answers 502 until it comes
  back instead of putting nginx into a restart loop.
- The `db` service has a health check and the application containers wait for
  it, so Yii no longer boots against a MySQL server that is still starting.
- `LINK_ASSETS=false` was silently ignored: `env()` returns strings and
  `"false"` is truthy, so asset symlinking stayed on. The flag is now parsed
  with `filter_var(..., FILTER_VALIDATE_BOOLEAN)`.
- `DB_CHARSET` fell back to `utf8`, MySQL's deprecated 3-byte alias, when the
  variable was missing. The default is `utf8mb4`.
- Removed `common/components/log/NotFoundTarget.php`. It was never registered
  in any log config and its `export()` was never implemented.
- Dropped unused imports across the API, backend, frontend and RBAC code,
  including a leftover `yii\imagine\Image` from the Intervention 3 migration,
  and fixed a `master` link in the API Swagger block.
- Documentation: `docs/installation.md` pointed at `docker/vhost.conf` (the file
  lives in `docker/nginx/`) and at `archive/master.zip`, and documented a
  `STORAGE_HOST_INFP` env key that does not exist. The Vagrant notes and the
  unused `com_dotnet` extension are gone, the required extension list now
  matches what the application actually needs, and the README no longer
  advertises the retired demo site.

### Removed

- The Heroku deployment path: `Procfile`, `deploy/heroku/`, the `compile`
  Composer script and the `heroku:compile` taskctl task. It carried a dead
  `mailcatcher` SMTP host and `herokuapp.com` URLs, and no demo site is
  published any more.
- `docker/php/Dockerfile`, `docker/php/php.ini`, `docker/php/www.conf` and
  `docker/php/install-composer.sh`. The custom image was never referenced by
  `docker-compose.yml`, and everything it added (Composer, OPcache, Xdebug, gd,
  intl, zip, pdo_mysql) already ships in `yiisoftware/yii2-php:8.4-fpm-latest`.

## [5.0.0] - 2026-10-22

### Security

- **PHP 8.4 is now required.** PHP 8.0 reached end of life in August 2023 and
  cannot receive fixes for CVE-2026-109618 and CVE-2026-109619 (critical,
  unauthenticated remote code execution). The runtime is now PHP 8.4.27 or
  8.5.12 and newer.
- Updated `yiisoft/yii2` to 2.0.55, `yiisoft/yii2-authclient` to 2.2.19,
  `yiisoft/yii2-queue` to 2.3.8 and `symfony/process` to 7.4, clearing all
  Composer security advisories (`composer audit` reports none).
- Replaced the abandoned `trntv/yii2-glide` with the maintained
  `yii-starter-kit/yii2-glide` 2.0, which upgrades Flysystem to 3, Glide to 3
  and Intervention Image to 3.
- Updated `studio-42/elfinder` to 2.1.70.
- Replaced the unmaintained Mailcatcher with Mailpit.
- Rebuilt the frontend toolchain on webpack 5 and Babel 7. `npm audit` went
  from 114 vulnerabilities (31 critical) to zero.

### Added

- CI matrix for PHP 8.4 and 8.5 with MySQL 8.4.
- A `Frontend assets` CI job that runs `npm ci`, `npm audit --audit-level=high`
  and `npm run build` on Node 24.
- `docker/php/php-app.ini`, applied to every application container, which
  disables `display_errors` and excludes deprecation notices from output.
- `common/components/filesystem/Filesystem`, a compatibility shim for
  `yii2-file-kit` 2.2.0 until it adopts the Flysystem 3 `writeStream()` array
  signature.
- `docs/upgrade-5.0.md`, a migration guide for 4.x projects.

### Changed

- Minimum PHP version is `^8.4` (previously `>=7.4 || ^8.0`).
- Docker base images use `yiisoftware/yii2-php:8.4-fpm-latest`, MySQL 8.4 and
  Node 24.
- `docker/mysql/config.cnf` no longer uses options removed in MySQL 8.4.
- Glide, Flysystem and Intervention Image integrations were migrated to their
  current major versions.
- All Docker tooling now uses `docker compose` (Compose v2). The stale `app`
  and `webpacker` service names in `taskctl.yaml` were corrected to `console`
  and `node`.
- `npm install` was replaced by `npm ci` in automation and documentation.
- Mailpit UI is exposed on port 8025, and `SMTP_HOST` defaults to `mailpit`.

### Removed

- Support for PHP 7.4, 8.0, 8.1, 8.2 and 8.3.
- `trntv/yii2-glide`, Mailcatcher, webpack 4, Babel 6, `url-loader`,
  `file-loader`, `uglifyjs-webpack-plugin` and
  `optimize-css-assets-webpack-plugin`.

### Fixed

- PHP 8.4 deprecation notices from legacy dependencies no longer leak into
  HTTP responses and break headers.
- MySQL 8.4 startup no longer fails on removed server options.
- The Codeception 5 test harness now generates actors and loads bootstrap files
  correctly (`actor`, top-level `bootstrap`, per-suite `configFile`).
- Acceptance suites: the post-login redirect resolves to a real route, and the
  duplicated `on missingTranslation` handler no longer crashes the error page.
- `package-lock.json` was regenerated. The committed file contained duplicate
  `dependencies` keys and invalid JSON, which made `npm ci` impossible.
