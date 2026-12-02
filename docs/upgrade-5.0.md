# Upgrading from 4.x to 5.0

5.0 is a major release: PHP 8.0 is end-of-life and is affected by
CVE-2026-109618 and CVE-2026-109619 (critical, unauthenticated remote code
execution). Upgrading PHP is the fix, so the minimum supported version is now
PHP 8.4.

## 1. PHP

- Require PHP 8.4.27+ or 8.5.12+ (or a distribution build with the CVE fixes
  backported).
- Update `composer.json`:

  ```json
  "require": {
      "php": "^8.4"
  }
  ```

- Run `composer update`.

If you deploy with Docker, pull the new images (`8.4-fpm-latest`). Note that the
plain `yiisoftware/yii2-php:8.4-fpm` tag can lag behind security releases; use
`8.4-fpm-latest`.

## 2. Dependencies

The following upgrades are required and involve code changes:

| Package | 4.x | 5.0 |
|---|---|---|
| `yiisoft/yii2` | 2.0.46 | ^2.0.55 |
| `yiisoft/yii2-authclient` | 2.2.13 | ^2.2.15 |
| `yiisoft/yii2-queue` | 2.3.4 | ^2.3.8 |
| `symfony/process` | ^4.0 | ^7.4 |
| `yii2-starter-kit/yii2-file-kit` | 2.1 | ^2.2 |
| `trntv/yii2-glide` | 1.2 | replaced by `yii-starter-kit/yii2-glide:^2.0` |
| `league/flysystem` | 1.x | 3.x |
| `intervention/image` | 2.x | 3.x |

### Glide

Replace the package and update the class namespaces:

- `trntv\glide\components\Glide` becomes `YiiStarterKit\glide\components\Glide`
- `trntv\glide\controllers\GlideController` becomes
  `YiiStarterKit\glide\controllers\GlideController`

Configuration keys (`sourcePath`, `cachePath`, `signKey`, `maxImageSize`,
`urlManager`) are unchanged.

### Flysystem 3

- `League\Flysystem\Adapter\Local` becomes
  `League\Flysystem\Local\LocalFilesystemAdapter`.
- `Filesystem::put()`, `get()`, `has()` and similar calls are now
  `write()`, `read()` and `fileExists()`. `readStream()` and `writeStream()`
  are available.
- `League\Flysystem\File` no longer exists. File metadata comes from the
  filesystem: `fileSize()`, `mimeType()`.
- `yii2-file-kit` events expose `filesystem` and `path`; the old `file`
  property is gone.

`yii2-file-kit` 2.2.0 still passes a `League\Flysystem\Config` object to
`writeStream()`. This release ships
`common/components/filesystem/Filesystem` to bridge that until upstream is
fixed. Keep it if you use `LocalFlysystemBuilder`.

### Intervention Image 3

- `ImageManagerStatic::make()` becomes `ImageManager::gd()->read()`.
- `fit()` becomes `cover()` (or `scale()` / `resize()` depending on intent).
- `encode()` returns an `EncodedImage`; cast it to string before writing.

## 3. Database

MySQL 8.4 removed the `skip-character-set-client-handshake` and
`default_authentication_plugin` options. Remove them from your MySQL
configuration. `caching_sha2_password` (the 8.4 default) is supported by PHP
mysqlnd.

## 4. Frontend build

- Node.js 24+ is required.
- The build moved from webpack 4 / Babel 6 to webpack 5 / Babel 7. Use
  `npm ci` instead of `npm install`, then `npm run build`.
- `url-loader` and `file-loader` were replaced by webpack asset modules.
- `package-lock.json` was regenerated. If you maintain your own lockfile,
  regenerate it from `package.json`.

## 5. Docker

- Use `docker compose` (Compose v2). The `version:` key is obsolete.
- Mailcatcher was replaced by Mailpit. The UI is available on
  `http://localhost:8025`, and `SMTP_HOST` is now `mailpit`.
- Service names used by `taskctl` and Composer scripts are `console` and
  `node`. Update any private scripts that still reference `app` or
  `webpacker`.

## 6. Tests

The test suite now follows Codeception 5 conventions:

- Suite files use `actor:` instead of `class_name:`.
- `bootstrap: _bootstrap.php` is a top-level setting.
- The Yii2 module requires `configFile` in every suite.
- Acceptance suites use `/<app>/web/index-test.php/site/index` as `homeUrl`
  so login redirects work with the built-in PHP server.

Run `vendor/bin/codecept build` after updating suite configuration.

# Upgrading from 5.0.1 to 5.0.2

5.0.2 is a hardening release for the backend, uploads and the development tools. Most changes need
no action, but check the points below if you changed the defaults, run your own web server
configuration, or post to the upload endpoints from custom code.

## 1. Gii and the debug toolbar

- Add `DEBUG_ALLOWED_IPS` to your `.env`. Copy the line and its comment from `.env.dist`:

  ```ini
  DEBUG_ALLOWED_IPS=127.0.0.1,::1,10.*,172.16.0.0/12,192.168.*
  ```

  It is a comma-separated list of addresses, `*` prefixes or CIDR ranges. Gii and the debug
  toolbar used to accept every client address; they now answer 403 to clients outside the list.
  A missing variable uses the default above, which covers loopback, private ranges and the Docker
  networks. A variable that is set but empty allows nobody.
- The backend no longer lets guests open the debug routes, so the toolbar does not load on the
  backend login page.

See [configuration.md](configuration.md#gii-and-the-debug-toolbar).

## 2. Uploads

- A new `file/storage/upload-image` action accepts images only (`jpg`, `jpeg`, `png`, `gif`,
  `webp`, checked by extension and MIME type). The article thumbnail, the carousel item image,
  `file/storage/upload-imperavi` and the backend and frontend avatar uploads use the image list.
  Custom forms that post images to `file/storage/upload` should switch to `upload-image`.
- `file/storage/upload` keeps serving article attachments, now restricted to the images plus
  `pdf`, `doc`, `docx`, `xls`, `xlsx`, `ppt`, `pptx`, `odt`, `ods`, `odp`, `txt`, `csv` and `zip`.
  Other files fail validation and are not stored. Both lists are defined in
  `common\validators\UploadRules`; if you need another type, extend that class.
- Every upload action now checks the CSRF token. The upload widgets and the editor send it
  already. `upload-imperavi` needs the token in the editor's `uploadImageFields` option, as in
  `backend/modules/content/views/article/_form.php`. Custom upload clients must send the
  `X-CSRF-Token` header, or the `_csrf` form field; requests without it get a 400.
- If you declare your own `UploadAction`, set `validationRules` and `disableCsrf => false`.
  The defaults of the library accept any file and skip the CSRF check.

## 3. File manager

The file manager (`file/manager`) is rooted at `storage/web/source` instead of `storage/web`. It
accepts only the attachment types above, refuses to create, rename or upload files with an
executable extension (`php`, `phtml`, `phar`, `php3` to `php8`, `pht`, `phps`, `shtml`,
`htaccess`) and dot-files, and the `extract` command is disabled.

## 4. Backend access and content

- The backend `rbac` module and its menu entry are available to `administrator` only. Users with
  only the `manager` role get a 403 for every `rbac/*` route and no longer see the menu entry.
- The `view` field of articles and pages accepts only a bare view name matching
  `^[a-z0-9_-]+$`; empty still means the default view. Values already stored that do not match
  are ignored and the default view is rendered. Fix such rows when you find them.
- Attachments of articles that are not published return 404 on the frontend.
- The backend grids and the log detail page encode user-provided text.

## 5. Web server configuration

If you use your own nginx or Apache configuration, copy the changes from the repository:

- `docker/nginx/vhost.conf`, storage server: only `location = /index.php` goes to PHP-FPM, and
  `location ~ \.php$ { return 403; }` refuses any other script.
- `docker/nginx/vhost_single_domain.conf` is rewritten. The frontend is served from
  `root /app/frontend/web`, only `/backend/web/` and `/storage/web/` are served for the other two
  applications, everything else under `/backend` and `/storage` and any other `.php` file answers
  404, and dot-files are denied. Previously the whole checkout was the document root for static
  files. The frontend entry script is now `/index.php`. Replace the `php-fpm` upstream, which still
  names the retired `app` service.
- `storage/web/source/.htaccess` is new. On Apache, allow it to be read: the directory needs
  `AllowOverride` with `Options` and `FileInfo` (or `All`), otherwise Apache answers 500 for
  files in it.

See [installation.md](installation.md#web-server-configuration).

## 6. Check your storage

Uploads accepted by earlier releases are not rechecked. Look for files with script extensions in
`storage/web/source` and remove those you did not put there:

```bash
find storage/web/source -type f \( -iname '*.php*' -o -iname '*.phtml' -o -iname '*.phar' \
    -o -iname '*.pht' -o -iname '*.phps' -o -iname '*.shtml' -o -iname '.htaccess' \)
```

`storage/web/source/.htaccess` itself is expected in the list. Also review `file_storage_item` for
rows that point at such files.
