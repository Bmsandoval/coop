# PoC current state — Coop

_Last updated: 2026-06-16_

## Snapshot

| Area | State |
|------|--------|
| **Codebase** | Scaffolded from php-cognito-hosted-starter; teams/RBAC + Cognito Hosted UI intact |
| **Coop domain** | Not implemented — planning docs only |
| **LLM intake** | Specified in [llm-intake.md](./llm-intake.md) |
| **Tracker / admin** | Specified in [product-phases.md](./product-phases.md) |
| **GitHub** | [Bmsandoval/coop](https://github.com/Bmsandoval/coop) — issues [#1](https://github.com/Bmsandoval/coop/issues/1)–[#18](https://github.com/Bmsandoval/coop/issues/18) |
| **Deploy** | Local dev only; hub-prod deferred to MVP |

## What works today (inherited from starter)

- Cognito Hosted UI login/register/callback
- Session auth + Bearer API auth
- Multi-team RBAC shell at `/app`
- PHPUnit + CI workflow template
- `make setup`, `make test`, `make serve`

## Next implementation target

**v0.0.1** — Cognito smoke + CI green on `develop`, then **v0.1.0** intake sub-issues per [poc-release-index.md](./poc-release-index.md).

## Blockers

- `[MAINTAINER: define interest terms]` in [terms-disclaimer.md](./terms-disclaimer.md) before legal copy is final
- LLM provider API keys for local dev (not required for planning shell)
