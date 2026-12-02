# Architecture decision records

An architecture decision record (ADR) explains why the code is shaped the way it is, so nobody
has to rediscover the reasoning or quietly undo it. Each record covers one decision that outlives
the pull request that made it.

## When to write one

Write an ADR when a change:

- picks one approach over a reasonable alternative that a later contributor might switch back to;
- adds, removes or replaces a framework-level dependency or tool;
- changes something users or other code rely on: configuration keys, console commands, API
  responses, the layout of the Docker stack;
- sets a rule that the code or CI cannot enforce.

Bug fixes, routine upgrades and anything the commit message already explains do not need one.

## How

1. Copy [0000-template.md](0000-template.md) to `NNNN-short-slug.md`, numbered one after the
   highest existing record. Keep it to one page.
2. Commit it in the pull request that implements the decision, with status `proposed`. It
   becomes `accepted` when the pull request is merged.
3. Do not rewrite an accepted record. To change a decision, write a new record, set the old
   one's status to `superseded by NNNN` and link the two both ways.
4. Add the record to the index below.

## Index

| ADR | Decision | Status |
| --- | --- | --- |
| [0001](0001-agent-workflow.md) | AI agent instructions and spec-driven work | proposed |
| [0002](0002-advisories-without-cves.md) | Security advisories without CVEs | proposed |
