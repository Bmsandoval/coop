# Agent instructions — Coop

**Repo:** `Bmsandoval/coop` · **Integration branch:** `develop` (no `main`) · **Remote:** `git@github.com:Bmsandoval/coop.git`

**Path:** `~/projects/prototyper/prototypes/coop` (monorepo) or standalone clone

## Session handoff (read every new session)

### Where we are

| Item | Status |
|------|--------|
| **Planning shell (v0.0.0)** | Docs, `AGENTS.md`, `HANDOFF.md`, GitHub queue |
| **Application code** | Laravel + Cognito from php-cognito-hosted-starter; Coop domain not yet implemented |
| **Product direction** | [product-vision.md](./docs/planning/product-vision.md) |
| **Work queue** | GitHub issues — one sub-issue per PR |

### What to build next

Work **one sub-issue per PR**. Confirm milestone + sub-issue with the maintainer before coding. See [poc-release-index.md](./docs/planning/poc-release-index.md).

### Product rules

- **North star** — [product-vision.md](./docs/planning/product-vision.md)
- **Disclaimer first** — no LLM chat without `terms_acceptances` for current [terms-disclaimer.md](./docs/planning/terms-disclaimer.md) version
- **Attribution** — every finalized submission must store `user_id` + `submitted_at`
- **PoC ≠ MVP** — do not implement [backlog.md](./docs/backlog.md) or [icebox.md](./docs/icebox.md) without filed issues
- **Scope** — ideas in [ideas.md](./docs/ideas.md) need issues before code
- **Coop ≠ ideator** — do not expose ideator modes to friends; maintainer export only (v0.3.0)

### LLM intake rules

- Load [prototyper-capabilities.md](./docs/planning/prototyper-capabilities.md) before editing prompts or intake code
- Regenerate capabilities when factory [catalog.yaml](../../starters/catalog.yaml) changes: `~/projects/prototyper/scripts/build-coop-capabilities.sh`
- Follow output contract in [llm-intake.md](./docs/planning/llm-intake.md)
- Map features to starter ids or mark **iceboxed** with reason; always suggest **pivots** when useful
- Never promise ship dates, equity, or binding revenue share in prompts or UI

### Roles

| Role | Access |
|------|--------|
| **Friend** | Own submissions, intake chat, tracker (read-only artifacts) |
| **Maintainer** | All submissions, status updates, artifacts — gated by `COOP_MAINTAINER_EMAILS` (PoC) |

### Commands

```bash
make help
make setup
make db-reset
make test
make serve         # http://127.0.0.1:8000/app
```

Regenerate capability digest:

```bash
~/projects/prototyper/scripts/build-coop-capabilities.sh
```

---

## Development workflow (required)

Follow **[docs/planning/prototype-workflow.md](./docs/planning/prototype-workflow.md)** — shared planning-first, issue-driven process.

Templates: [docs/planning/issue-pr-workflow.md](./docs/planning/issue-pr-workflow.md).

```bash
gh issue list --repo Bmsandoval/coop --state open
```

**Maintainer gates:** never merge PRs or cut releases unless explicitly asked. Never implement from docs/backlog/ideas without an open sub-issue.

### Implementation (TDD when possible)

1. `gh issue develop <N> --name issue-<N>-<slug> --checkout --base develop`
2. Failing PHPUnit test for acceptance criteria
3. Implement until green; `make test`
4. PR to `develop`: first line `- Resolves Bmsandoval/coop#<N>`
5. Ask for review — **do not merge**

---

## Documentation map

| Path | Content |
|------|---------|
| [HANDOFF.md](./HANDOFF.md) | Current state, gaps, next issues |
| [docs/planning/prototype-workflow.md](./docs/planning/prototype-workflow.md) | Process — planning, issues, branches, PRs |
| [docs/planning/product-vision.md](./docs/planning/product-vision.md) | North star |
| [docs/planning/product-phases.md](./docs/planning/product-phases.md) | PoC (`v0.x`) vs MVP (`v1.x`) |
| [docs/planning/data-model.md](./docs/planning/data-model.md) | Submissions, features, disclaimer audit |
| [docs/planning/llm-intake.md](./docs/planning/llm-intake.md) | Chat UX + JSON contract |
| [docs/planning/prototyper-capabilities.md](./docs/planning/prototyper-capabilities.md) | Factory capability digest (generated) |
| [docs/planning/terms-disclaimer.md](./docs/planning/terms-disclaimer.md) | Versioned legal copy |
| [docs/planning/poc-release-index.md](./docs/planning/poc-release-index.md) | Release epic index |
| [docs/backlog.md](./docs/backlog.md) | PoC → MVP (not yet issued) |
| [docs/icebox.md](./docs/icebox.md) | Far future |
| [docs/ideas.md](./docs/ideas.md) | Informal suggestions |

## Stack (PoC)

| Area | Choice |
|------|--------|
| Backend | **Laravel 13** (PHP 8.4+) |
| Auth | **Cognito Hosted UI** (php-cognito-hosted-starter) |
| DB (PoC) | **SQLite** |
| DB (MVP) | **MySQL** (hub-prod Aurora) |
| LLM | Env-driven OpenAI or Anthropic ([llm-intake.md](./docs/planning/llm-intake.md)) |
| Tests | **PHPUnit** — TDD for intake and tracker |
| UI | Blade at `/app` — Bootstrap + League Spartan + Phosphor |

## Factory reference

| Path | Use for |
|------|---------|
| [prototyper/AGENTS.md](../../AGENTS.md) | Factory meta rules |
| [ideator/AGENTS.md](../../ideator/AGENTS.md) | Maintainer workshop (not friend UI) |
| [starters/catalog.yaml](../../starters/catalog.yaml) | Starter metadata source |
| [scripts/scaffold-laravel.sh](../../scripts/scaffold-laravel.sh) | Spawn approved ideas |
| [docs/converting-starters-to-prototypes.md](../../docs/converting-starters-to-prototypes.md) | Clone playbook |

Canonical workflow source: [Prototyper `docs/prototype-workflow.md`](https://github.com/Bmsandoval/prototyper/blob/main/docs/prototype-workflow.md). Re-sync with `prototyper/scripts/sync-prototype-workflow.sh` after workflow updates.
