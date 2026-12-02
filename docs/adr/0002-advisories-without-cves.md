# 0002. Security advisories without CVEs

- **Status:** proposed
- **Date:** 2026-12-02
- **Issue:** #TBD

## Context
`SECURITY.md` promised to request a CVE for every confirmed vulnerability fixed in a release.
The project had never requested one, and 5.0.2 was the first release where the promise would
have applied: seven reports, all fixed in that release.

A CVE adds an identifier in the CVE/NVD system and puts the issue in front of scanners and
distributors that only read CVEs. It also starts a process the project does not control: CNA
handling, NVD scoring, and attention that can be out of proportion for an application template.
This package is installed with `composer create-project`, so the installed copy is the user's own
application. `composer audit` and Dependabot do not flag it as a dependency either way. People
learn about a fix from the advisory, the release notes and the upgrade guide.

A published GitHub security advisory already gives each issue a permanent GHSA ID, a public
record of the affected and patched versions, credit for the reporter, and possible inclusion in
the GitHub Advisory Database.

## Options considered
- **Request a CVE for every confirmed vulnerability:** the policy as written. More reach to
  CVE-only tooling, at the cost of the process above for every report. Rejected.
- **No public advisory, changelog only:** users of older releases get no clear signal to
  upgrade, and reporters get no record of their work. Rejected.
- **Publish GitHub security advisories without CVEs:** chosen.

## Decision
We publish every confirmed, fixed vulnerability as a GitHub security advisory with its CVSS 3.1
severity, the affected and patched versions, and credit for the reporter. We do not request CVEs.
The GHSA ID is the project's identifier for the issue in release notes and documentation.

## Consequences
- Releases with security fixes need no CVE request step: tag the release, then publish the
  advisories.
- Tools that only read CVEs will not list these issues. Users who rely on such tools must follow
  the repository's advisories or release notes.
- A reporter who wants a CVE can ask a CNA themselves. The project does not request one for them.
- Changing this needs a new ADR that supersedes this one, and an update to `SECURITY.md`.
