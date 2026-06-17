# Product phases — Coop

| Phase | Versioning | Goal |
|-------|------------|------|
| **Shell** | `v0.0.0` | Docs, `AGENTS.md`, `HANDOFF.md`, GitHub queue, identity |
| **Foundation** | `v0.0.1` | Cognito auth smoke + CI green in coop clone |
| **Intake** | `v0.1.0` | Disclaimer gate, LLM chat, structured submit |
| **Tracker** | `v0.2.0` | Friend-facing list + detail views |
| **Maintainer ops** | `v0.3.0` | Admin status, artifacts, timeline, ideator export |
| **MVP** | `v1.x` | hub-prod deploy, email notifications, S3 screenshots |
| **Beyond** | `v2+` | See [icebox.md](../icebox.md) |

**North star:** [product-vision.md](./product-vision.md)

**Naming:** Call spike work **PoC** (`poc` label). Reserve **MVP** for `v1.x`.

## v0.0.0 — Planning shell

- [ ] Product vision, phases, data model, terms, capabilities doc
- [ ] `AGENTS.md`, `HANDOFF.md`, poc-release-index
- [ ] GitHub milestones + parent/sub issues
- [ ] Meta link in factory `docs/ideas.md`

## v0.0.1 — Foundation

- [ ] Cognito login/register/callback smoke test
- [ ] CI green on `develop`
- [ ] Default branch `develop` on remote

## v0.1.0 — Idea intake

- [ ] Terms acceptance gate (no chat without audit row)
- [ ] LLM chat UI + throttled API
- [ ] Structured finalize → `idea_submissions` + `idea_features`
- [ ] PHPUnit happy path with mocked LLM

## v0.2.0 — Submission tracker

- [ ] `/app/submissions` — own rows only, status badges
- [ ] `/app/submissions/{id}` — features by kind, pivots, artifacts (read-only)

## v0.3.0 — Maintainer ops

- [ ] Maintainer middleware (`COOP_MAINTAINER_EMAILS`)
- [ ] Admin list + status updates + artifact CRUD
- [ ] Status event timeline
- [ ] Optional: `coop:export-ideator` artisan command

## PoC complete when

`v0.3.0` release epic is done and [product-vision.md](./product-vision.md) success criteria are met.

## MVP complete when

Items in [backlog.md](../backlog.md) are delivered under `v1.x` (hub-prod, email, production LLM secrets via SSM).

## Database strategy

| Phase | Engine | Purpose |
|-------|--------|---------|
| **PoC** (`v0.x`) | **SQLite** | Zero-setup local dev; tests use in-memory SQLite |
| **MVP** (`v1.x`) | **MySQL** | hub-prod Aurora; `DB_CONNECTION=mysql` in `.env` |

**Rules:**

- Laravel migrations + Eloquent only — one path for both engines.
- Keep migrations portable (avoid engine-specific SQL).
- Run migrations and tests against **MySQL** at least once before MVP ships.
