# Coop — Handoff

_Path: `prototyper/prototypes/coop/`_

_Last updated: 2026-06-16_

Friend-facing **app idea intake and tracker** for the Prototyper factory. Cognito-authenticated friends pitch ideas via LLM-guided chat, accept terms, and track submission lifecycle.

**Repo:** `Bmsandoval/coop` · **Derived from:** `php-cognito-hosted-starter`

---

## Why this exists

Friends say "I want an app that does X" but there is no structured intake aligned with what Prototyper can actually build. **Coop** is the friend-facing front door:

- LLM helps clarify, scope, icebox, and suggest pivots
- Disclaimer captures partial interest if Bryan prototypes the idea
- Tracker shows status, features, links, and screenshots over time

**Not Coop:** [ideator/](../../ideator/) — maintainer-only prompt workshop and local SQLite ledger.

---

## What works today

### Inherited from php-cognito-hosted-starter

- Cognito Hosted UI: `/app/login`, `/app/register`, `/app/auth/redirect`
- Session + Bearer API auth
- Multi-team RBAC shell at `/app`
- Demo sync API (`/api/v1/sync`) — **not Coop domain**; may remove later
- `make setup`, `make test`, `make serve`

### Planning package (v0.0.0)

- [product-vision.md](./docs/planning/product-vision.md), [product-phases.md](./docs/planning/product-phases.md), [data-model.md](./docs/planning/data-model.md)
- [llm-intake.md](./docs/planning/llm-intake.md), [terms-disclaimer.md](./docs/planning/terms-disclaimer.md)
- [prototyper-capabilities.md](./docs/planning/prototyper-capabilities.md) — generated from catalog
- [AGENTS.md](./AGENTS.md), GitHub issue queue (when repo created)

---

## What does NOT exist yet

| Gap | Target release |
|-----|----------------|
| Terms acceptance gate + intake chat | v0.1.0 |
| `idea_submissions` / `idea_features` migrations | v0.1.0 |
| Friend tracker (`/app/submissions`) | v0.2.0 |
| Maintainer admin + artifacts | v0.3.0 |
| LLM provider wired in `.env` | v0.1.0 |
| hub-prod deploy | v1.x MVP |
| Email notifications | v1.x backlog |

---

## Key env vars

| Variable | Purpose |
|----------|---------|
| `APP_KEY`, `APP_URL` | Laravel |
| `COGNITO_*` | Hosted UI auth (from starter) |
| `LLM_PROVIDER` | `openai` or `anthropic` |
| `OPENAI_API_KEY` / `ANTHROPIC_API_KEY` | LLM (v0.1.0+) |
| `COOP_MAINTAINER_EMAILS` | Comma-separated admin allowlist (v0.3.0) |
| `COOP_TERMS_VERSION` | Current disclaimer version (default `v1`) |

---

## Commands

```bash
cd ~/projects/prototyper/prototypes/coop
cp .env.example .env   # Cognito + APP_KEY
make setup
make test
make serve             # http://127.0.0.1:8000/app
```

Regenerate capability digest:

```bash
~/projects/prototyper/scripts/build-coop-capabilities.sh
```

---

## Maintainer gates

Do not merge PRs or cut releases unless explicitly asked.

Do not implement Coop domain code without an active GitHub sub-issue.

---

## Next sub-issues (after GitHub bootstrap)

1. **[#9](https://github.com/Bmsandoval/coop/issues/9)** — Cognito auth smoke + CI green on `develop` (v0.0.1)
2. **[#10](https://github.com/Bmsandoval/coop/issues/10)** — Terms acceptance gate before intake (v0.1.0)
3. **[#11](https://github.com/Bmsandoval/coop/issues/11)** — LLM chat endpoint + Blade UI (v0.1.0)

See [poc-release-index.md](./docs/planning/poc-release-index.md) for full map (issues [#1](https://github.com/Bmsandoval/coop/issues/1)–[#18](https://github.com/Bmsandoval/coop/issues/18)).

---

## Open items

- `[MAINTAINER: define interest terms]` in [terms-disclaimer.md](./docs/planning/terms-disclaimer.md) — replace placeholder before legal finalization

---

## Factory links

- [prototyper/AGENTS.md](../../AGENTS.md)
- [starters/catalog.yaml](../../starters/catalog.yaml)
- [infra/docs/porting-a-poc-to-hub-prod.md](../../infra/docs/porting-a-poc-to-hub-prod.md)
