# Security Policy

## Supported versions

| Version | Supported |
|---|---|
| 5.0.x | Yes |
| < 5.0 | No |

Only the latest 5.x release receives security fixes. Older branches are
expected to be migrated; see [`docs/upgrade-5.0.md`](docs/upgrade-5.0.md).

## Reporting a vulnerability

Please **do not** open a public issue for a security problem.

Use GitHub's private reporting form instead:

<https://github.com/yii-starter-kit/yii2-starter-kit/security/advisories/new>

That opens a private advisory visible only to the maintainers, where a fix can
be prepared before anything becomes public. The maintainer
who receives the report is Victor Gonzalez, [victor@vgr.cl](mailto:victor@vgr.cl).

A report must include:

- the release tag it was reproduced on (for example `5.0.1`) and how it was
  installed (Docker, Composer, archive),
- the PHP version,
- confirmation that it reproduces with `YII_ENV=prod` and `YII_DEBUG=false`,
- the role of the attacker (anonymous, `user`, `manager` or `administrator`),
- a working proof of concept: the exact requests or steps, and what they
  achieve that the attacker's role should not allow.

Reports without a working proof of concept, such as raw scanner or AI tool
output, are closed without further review.

Expect an acknowledgement within a few days. Once a fix is ready it is released
as a patch version, and you are credited in the advisory unless you prefer
otherwise.

## Triage, severity and advisories

- Maintainers decide whether a report is valid and set its severity with
  CVSS 3.1. The severity chosen in the report form is not kept.
- A confirmed vulnerability is fixed in a patch release and then published as a
  GitHub security advisory, identified by its GHSA ID. The project does not
  request CVEs; see [ADR 0002](docs/adr/0002-advisories-without-cves.md).
- Reports that are out of scope, duplicates of an open or published advisory,
  or not reproducible on a supported release are closed without an advisory or
  credit, with a link to the section of this policy that applies.
- Accounts that repeatedly submit out-of-scope reports may be blocked from the
  organisation.

## Scope

This project is an application template. Vulnerabilities in the code of this
repository, with its documented production configuration, are in scope.
Security issues in the framework and its libraries should be reported
upstream, though a note here is welcome if this template needs to change its
defaults or pin a fixed version.

### Trust model

| Role | Trusted to |
|---|---|
| anonymous, `user` | nothing beyond their own account and content |
| `manager` | manage content in the backend (articles, pages, widgets, files); not users, roles or system settings |
| `administrator` | everything, including running code on the server |

In scope, for example: an anonymous visitor or a `user` reaching the backend
or another user's data, a `manager` gaining `administrator` rights or managing
users and roles, and injection or file handling flaws reachable by an
untrusted role.

### Out of scope

- Anything that needs `YII_ENV=dev` or `YII_DEBUG=true`, including the Gii
  and Debug modules. These settings are for local development only; see
  [`docs/configuration.md`](docs/configuration.md).
- Actions by an `administrator`, including code execution through backend
  features. Administrators are fully trusted.
- HTML or script that a `manager` puts into content the backend is meant to
  render as HTML (articles, pages, text widgets), unless it reaches a role
  that does not see that content by design.
- The seeded demo accounts and their passwords, the sample `.env.dist`
  values, and any other default the installation guide tells you to change.
- Known vulnerabilities in dependencies. These are tracked by Dependabot and
  CI (see below); report them upstream.
- Versions that are not supported (see the table above).
- Missing hardening without a demonstrated impact, such as security headers,
  rate limiting, cookie flags or version disclosure.
- Issues in a deployment, server or Docker setup other than the one shipped
  in this repository.

## Code of conduct

Reports about how people behave in the project, rather than about the code, follow the
[code of conduct](CODE_OF_CONDUCT.md).

## Dependency updates

Dependency advisories are monitored through Dependabot
(`.github/dependabot.yml`), and CI fails on `composer audit` and
`npm audit --audit-level=high`.
