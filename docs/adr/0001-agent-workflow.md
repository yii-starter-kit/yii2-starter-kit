# 0001. AI agent instructions and spec-driven work

- **Status:** proposed
- **Date:** 2026-12-02

## Context
Maintainers and contributors use AI coding agents (Claude Code, Copilot, Codex, Cursor and
others). Each tool looks for its own instructions file, and tool-side memories stay on one
machine, so project knowledge drifts between tools and people. Most contributions arrive from
forks as an issue followed by a pull request, and external contributors cannot be expected to
follow a maintainer's personal tooling.

## Options considered
- **One instructions file per tool** (`CLAUDE.md`, `.github/copilot-instructions.md`, ...): each
  file drifts from the others, and every new tool adds another file. Rejected.
- **Committing specs and plans to the repository:** a public record of the reasoning, but
  progress and review notes are noise in the history, and contributors from forks would not
  follow the format. Rejected.
- **One `AGENTS.md`, issues as public specs, local specs for maintainers:** chosen.

## Decision
- `AGENTS.md` at the repository root is the single instructions file for agents. `CLAUDE.md`
  contains only `@AGENTS.md`. No other per-tool instruction files are added.
- `AGENTS.md` holds project facts: stack, verified commands, standards, boundaries and traps.
  Contribution rules stay in `CONTRIBUTING.md` and `docs/development-workflow.md`, and
  `AGENTS.md` links to them instead of repeating them.
- The public specification of a change is its GitHub issue. The pull request links the issue.
- Maintainers may plan work locally in `specs/<YYYY-MM-DD>-<slug>/` (`spec.md`, `plan.md`,
  `progress.md`, `review.md`). `specs/` is gitignored and never required from contributors.
- Decisions that outlive a single change are recorded in `docs/adr/` and committed with the pull
  request that makes them.
- Tool-side auto-memory is not relied upon. A trap worth keeping goes into `AGENTS.md`.

## Consequences
- Any agent that reads `AGENTS.md` gets the same commands and conventions, whoever runs it.
- The public history carries issues, pull requests and ADRs, not agent working files.
- Local plans are not visible to other maintainers. When a plan matters to them, its summary goes
  into the issue.
