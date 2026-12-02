# Yii 2 Starter Kit

Yii 2 application template with `frontend`, `backend`, `api`, `console` and `storage` apps, a
Docker stack and a Codeception suite. Contributor rules: [CONTRIBUTING.md](CONTRIBUTING.md) and
[docs/development-workflow.md](docs/development-workflow.md).

## Stack
- PHP `^8.4` (CI runs 8.4 and 8.5), Yii `^2.0.55`, MySQL 8.4
- Bootstrap 5 (`yiisoft/yii2-bootstrap5`), AdminLTE 4 in the backend
- Node 24, webpack 5, LESS
- Codeception 5, Docker Compose v2 (`yiisoftware/yii2-php:8.4-fpm-latest`, Mailpit)

## Commands
- Install: `make install`, then `make build` for the Docker stack, migrations and assets
- Test (all): `make test` (Docker) or `make test-local` (local MySQL). Acceptance suites need
  `docker compose exec console php -S 127.0.0.1:8080 -t /app` running first
- Test (filtered): `docker compose exec console vendor/bin/codecept run -c tests/<app> <suite> [<Test>]`
  (e.g. `-c tests/backend functional LoginCept`). The root `codeception.yml` uses `include:`, so
  `codecept run <app>` fails. Suites share one test database: never run two at once
- Lint: `make lint`; everything a pull request must pass: `make verify`
- Code checks: `docker compose exec console composer <script>` with `lint` (PHP syntax; not the same
  as `make lint`), `static` (PHPStan level 2, no baseline), `cs` (PHPCS, `Yii2` ruleset; not clean
  yet) and `cs-fix` (phpcbf). `make verify` does not run them
- Assets: `npm run build`, `npm run watch`; all targets: `make help`

## Standards
- PSR-12 and Yii 2 conventions; `.editorconfig` for whitespace.
- PHPStan's level only goes up. Never add a baseline, `ignoreErrors` or ignore comments.
- Configuration reads the environment through `common\helpers\Env`. There are no global helper
  functions.
- Conventional Commits, enforced by `commitlint.config.js`: lower-case scope, header up to 100
  characters. Commits on `main` are signed.
- Branches: `feat/`, `fix/`, `chore/`, `docs/`, `ci/`.
- The version lives in the git tag only. Never add a `version` field to `composer.json` or
  `package.json`.
- `docs/` describes the code: update the page when the behaviour it documents changes.

## Boundaries
- Never: commit `.env`, push to `main`, or edit `CHANGELOG.md` outside a release pull request.
- Ask first: adding, removing or upgrading Composer or npm packages; migrations; CI workflows;
  `docker-compose.yml` services.

## Traps
- `docker/php/php-app.ini` is a file bind mount. After replacing the file, run
  `docker compose up -d --force-recreate <service>`. Do not repeat settings the base image
  already sets (listed in the file header).
- Recreating `console` kills the acceptance server (`cURL error 7`). `nginx` resolves upstreams
  once at startup, so recreate it last.
- Codeception 5 suites use `actor:`, not `class_name:`. Acceptance configs must not `require`
  `functional.php`: `ArrayHelper::merge` corrupts the callbacks.
- Yii 2.0.55 `['like', $col, $val, false]` disables escaping, not case sensitivity.
- `shivammathur/cache-extensions` has no `v2` tag; stay on `@v1`.

## Workflow
- Non-trivial changes start with a GitHub issue; the pull request links it.
- Decisions go in `docs/adr/`. Maintainers' local specs live in `specs/<date>-<slug>/`
  (gitignored), see [ADR 0001](docs/adr/0001-agent-workflow.md).
