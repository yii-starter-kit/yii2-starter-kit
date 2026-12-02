# Testing

The suite runs on Codeception 5 and covers five applications: `api`, `backend`, `common`,
`console` and `frontend`.

## Automated

```bash
make test         # in Docker, the same command CI runs
make test-local   # against a MySQL server you run on the host
```

`make test` creates the `yii2-starter-kit-test` database, runs `codecept build`, applies the
migrations to the test database and runs the suite. `make test-local` assumes a test database
matching `TEST_DB_DSN`, `TEST_DB_USERNAME` and `TEST_DB_PASSWORD` already exists.

The acceptance suites talk to a web server on `127.0.0.1:8080`, which neither target starts. Start
it once in another shell, or the four acceptance tests fail with `Failed to connect to 127.0.0.1
port 8080`:

```bash
docker compose exec console php -S 127.0.0.1:8080 -t /app
```

CI and `taskctl docker:tests` start that server themselves, which is why a pull request passes
without this extra step.

Alternatives:

```bash
taskctl docker:tests
composer run-script docker:tests
```

`composer run-script docker:tests` leaves the acceptance web server in the foreground, so run the
suite from a second terminal.

## Manual

1. Start the containers:

    ```bash
    docker compose up -d
    ```

2. Create the test database:

    ```bash
    docker compose exec db mysql -uroot -proot -e "CREATE DATABASE IF NOT EXISTS \`yii2-starter-kit-test\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
    ```

3. Build the actor classes:

    ```bash
    docker compose exec console ./vendor/bin/codecept build
    ```

4. Prepare the test application:

    ```bash
    docker compose exec console php tests/bin/yii app/setup --interactive=0
    ```

5. Start the web server the acceptance suites talk to, and leave it running:

    ```bash
    docker compose exec console php -S 127.0.0.1:8080 -t /app
    ```

6. Run the suite from another terminal:

    ```bash
    docker compose exec console vendor/bin/codecept run
    ```

The root `codeception.yml` includes one configuration per application, so a suite is selected with
`-c tests/<app>` and the suite name. The form `codecept run <app> [<Test>]` does not work. Run one
suite, or one test of a suite, like this:

```bash
docker compose exec console vendor/bin/codecept run -c tests/backend functional
docker compose exec console vendor/bin/codecept run -c tests/frontend functional ArticleCest
docker compose exec console vendor/bin/codecept run -c tests/common unit UploadRulesTest
```

`<Test>` is a test class name, with or without `.php`. These suites exist:

| Application | Suites |
| --- | --- |
| `api` | `functional` |
| `backend` | `unit`, `functional`, `acceptance` |
| `common` | `unit` |
| `console` | `unit` (no tests yet) |
| `frontend` | `unit` (no tests yet), `functional`, `acceptance` |

The acceptance suites need the web server from step 5 above. Functional tests and the unit tests
that touch the database share one test database, so do not run two Codeception processes at the
same time.

Failures, screenshots and reports land in `tests/_output`.
