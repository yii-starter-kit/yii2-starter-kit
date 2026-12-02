# Installation

This page covers both routes: the Docker stack, which is what the project is developed and tested
on, and a manual installation on a web server you manage. Runtime settings are documented in
[configuration.md](configuration.md).

## Requirements

| Requirement | Notes |
| --- | --- |
| PHP 8.4 or newer | `ext-intl` and `ext-gd` are declared in `composer.json`; `pdo_mysql`, `fileinfo` and `zip` are required at runtime |
| MySQL 8.4 or newer | The test suite uses a second database on the same server |
| Node.js 24 or newer | Asset builds |
| Composer 2 | Creating and updating the project |
| Docker with Compose v2 | Only for the Docker route |

If you use [taskctl](https://github.com/taskctl/taskctl) instead of `make`, the pipelines in
`taskctl.yaml` do the same work.

## Docker installation

1. Install Docker with Compose v2.
2. Create the project:

    ```bash
    composer create-project yii2-starter-kit/yii2-starter-kit myproject.com
    cd myproject.com
    ```

    Cloning the repository works as well.

3. Create the environment file and start everything:

    ```bash
    make env     # write .env from .env.dist
    make build   # start the containers, run migrations, build assets
    ```

4. Open [http://yii2-starter-kit.localhost](http://yii2-starter-kit.localhost).

The stack publishes these endpoints:

| Service | URL or address | Notes |
| --- | --- | --- |
| frontend | http://yii2-starter-kit.localhost | |
| backend | http://backend.yii2-starter-kit.localhost | |
| api | http://api.yii2-starter-kit.localhost | Swagger UI at the root |
| storage | http://storage.yii2-starter-kit.localhost | Signed Glide image URLs, served under `/cache/...` |
| Mailpit | http://localhost:8025 | Catches every message the application sends |
| MySQL | `127.0.0.1:3306` | Database `yii2-starter-kit`, application user `ysk_dbu` / `ysk_pass`, root user `root` / `root` |

Useful commands:

```bash
make logs                             # follow the container logs
make down                             # stop the stack, which also discards the database
make build                            # recreate the schema and rebuild assets
docker compose exec console bash      # shell inside the console container
docker compose exec console php console/yii help
```

Console commands run with `docker compose exec console php console/yii <command>`. See
[console.md](console.md) for the full list.

### Hostnames

The stack answers on four `*.localhost` names. Many systems resolve them to `127.0.0.1` without
configuration. If `getent hosts yii2-starter-kit.localhost` prints nothing, add them to
`/etc/hosts`:

```text
127.0.0.1 yii2-starter-kit.localhost backend.yii2-starter-kit.localhost api.yii2-starter-kit.localhost storage.yii2-starter-kit.localhost
```

### Database data

MySQL keeps its data in an anonymous volume mounted at `/var/lib/mysql`. `make down` removes the
container, and the next `make up` starts MySQL on a new, empty volume, so the schema and your data
are gone. Run `make build` to create the schema again.

The old volume is not deleted, it is only left unreferenced, so repeated down and up cycles
accumulate volumes. `docker volume prune` removes the ones no container uses, together with their
data. This is also how you start from a clean database.

## Manual installation

Use this route when the application has to run without Docker, for example on a shared host.

1. Install the PHP and Node dependencies:

    ```bash
    composer install
    npm ci
    ```

2. Create the environment file:

    ```bash
    make env
    ```

3. Edit `.env`. At minimum set `DB_DSN`, `DB_USERNAME` and `DB_PASSWORD`, and keep the host names
   in `*_HOST_INFO` in sync with the domains your web server answers on. Every variable is listed
   in [configuration.md](configuration.md).

4. Prepare the application. This writes the cookie validation keys, makes the `runtime` and `web`
   directories writable, runs the database and RBAC migrations, and seeds the default accounts:

    ```bash
    php console/yii app/setup
    ```

5. Build the frontend assets:

    ```bash
    npm run build
    ```

6. Point your web server at the four document roots: `frontend/web`, `backend/web`, `api/web` and
   `storage/web`.

### Web server configuration

`docker/nginx/vhost.conf` is written for the Docker stack: it resolves upstreams through Docker's
embedded DNS and uses compose service names. Adapt these lines before using it elsewhere:

- remove `resolver 127.0.0.11`;
- replace `fastcgi_pass $<name>_upstream` with your PHP-FPM socket, for example
  `fastcgi_pass unix:/run/php/php8.4-fpm.sock;`;
- point `root` at your checkout instead of `/app`.

Keep the PHP rules of the storage server when you adapt the file. Uploaded files live in
`storage/web/source` and must never run as scripts:

- nginx: in the storage `server` block only `location = /index.php` is passed to PHP-FPM, and
  `location ~ \.php$` answers 403 for any other script. Do not replace the exact location with a
  generic `\.php$` one.
- Apache: `storage/web/source/.htaccess` turns script handling off for that directory and denies
  access to files with script extensions. Apache has to read it, so the directory needs
  `AllowOverride` with at least `Options` and `FileInfo` (`AllowOverride All` works). Without
  them Apache answers 500 for files in `storage/web/source`, which fails closed. The file is
  tracked even though the rest of the directory is gitignored.
- Other servers: run PHP only for `storage/web/index.php`.

## Gii and the debug toolbar

On a development setup (`YII_ENV=dev`, `YII_DEBUG=true`) Gii is available at `/gii` on the
frontend and the backend, and the debug toolbar is loaded on both. Both are limited by client
address through `DEBUG_ALLOWED_IPS` in `.env`. By default that is loopback and the private
ranges, which covers the Docker stack, so they open from the host browser without any change. On
the backend you also have to be signed in.

Change the list when you reach the application from another address, for example a development
server on your network that is not in a private range:

```ini
DEBUG_ALLOWED_IPS=127.0.0.1,::1,203.0.113.7
```

Entries can be exact addresses, `*` prefixes or CIDR ranges. A client outside the list gets a 403.
Setting the variable to an empty value allows nobody. See
[configuration.md](configuration.md#gii-and-the-debug-toolbar) for the details, and keep
`YII_ENV=prod` and `YII_DEBUG=false` on production.

Behind a reverse proxy or load balancer on a private network, every request appears to come from
the proxy's private address, so the default list does not keep Gii and the toolbar private on such
hosts. Narrow `DEBUG_ALLOWED_IPS` to the addresses you actually use, or turn off development mode,
in that case.

## Single domain installation

The default setup uses one subdomain per application. To serve everything from one host, change the
URL pairs in `.env`. `.env.dist` already contains this block, commented out:

```ini
FRONTEND_HOST_INFO=http://yii2-starter-kit.localhost
FRONTEND_BASE_URL=/
BACKEND_HOST_INFO=http://yii2-starter-kit.localhost
BACKEND_BASE_URL=/backend/web
STORAGE_HOST_INFO=http://yii2-starter-kit.localhost
STORAGE_BASE_URL=/storage/web
```

Save the file. The applications read `.env` on each request, so the change takes effect without a
restart, and they are reachable at `/`, `/backend/web` and `/storage/web` on the same host. Avoid
reloading with `make down`, which discards the database.

Then adjust the web server. `docker/nginx/vhost_single_domain.conf` is the reference
configuration. It serves only the public `web` directories and runs only the entry scripts as PHP:

- the frontend is served from `root /app/frontend/web` at `/`, with `/index.php` as its entry
  script;
- the backend and the storage application are served under `/backend/web/` and `/storage/web/`,
  each with its own `index.php` entry script;
- everything else under `/backend` and `/storage` answers 404, and so does any other `.php` file
  anywhere. Configuration, runtime files, `vendor` and the other directories of the checkout are
  not reachable;
- dot-files, such as `.env` and `.htaccess`, are denied.

Open the backend at `/backend/web/`, with the trailing slash. Glide image URLs use the
`/storage/web/cache/` prefix, which matches `STORAGE_BASE_URL=/storage/web`.

Adapt these parts of the file:

- the paths are Docker-oriented: `root /app/frontend/web` for the server and `root /app` in the
  backend and storage locations. Point them at your checkout;
- the `php-fpm` upstream at the end of the file still names the retired `app` service
  (`server app:9000`), so replace it with your PHP-FPM socket or with a service that runs PHP-FPM
  with the checkout mounted at `/app`, for example `frontend:9000` in the Docker stack. The
  Docker stack does not mount this file, so you wire it in yourself;
- it does not serve the API. If you need the API on the same host, set `API_HOST_INFO` to that
  host with an `API_BASE_URL` prefix and add the matching location block, restricted to the
  API's `web` directory and entry script in the same way.

Apply the same rules to any other server you write: PHP runs for the three entry scripts only,
and only the `web` directories are served. The storage notes under
[Web server configuration](#web-server-configuration) apply here as well.

## Demo data

`app/demo-data` inserts random categories and articles, which is handy for a first look at the
frontend:

```bash
php console/yii app/demo-data 50
```

The argument is the number of categories and of articles, and it defaults to `10`. In Docker:

```bash
docker compose exec console php console/yii app/demo-data 50
```

## Default accounts

The seed migration `common/migrations/db/m150725_192740_seed_data.php` creates three accounts:

| Username | Password | Role |
| --- | --- | --- |
| `webmaster` | `webmaster` | `administrator` |
| `manager` | `manager` | `manager` |
| `user` | `user` | `user` |

Change or delete them before deploying to production.

