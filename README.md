# Coop

Friend-facing **app idea intake and tracker** for the [Prototyper](https://github.com/Bmsandoval/prototyper) factory.

Friends sign in with Cognito, accept a terms disclaimer, refine an idea with an LLM grounded in factory capabilities, and track submission status (links, screenshots, features, pivots).

**Repo:** `Bmsandoval/coop` · **Integration branch:** `develop`

## Stack

| Area | Choice |
|------|--------|
| Backend | Laravel 13 (PHP 8.4+) |
| Auth | Cognito Hosted UI (from php-cognito-hosted-starter) |
| DB (PoC) | SQLite |
| UI | Blade + Bootstrap |

## Quick start

```bash
cd ~/projects/prototyper/prototypes/coop
cp .env.example .env   # Cognito + APP_KEY
make setup
make test
make serve             # http://127.0.0.1:8000/app
```

## Docs

| Path | Content |
|------|---------|
| [AGENTS.md](./AGENTS.md) | Agent session handoff + product rules |
| [HANDOFF.md](./HANDOFF.md) | Current state and gaps |
| [docs/planning/product-vision.md](./docs/planning/product-vision.md) | North star |
| [docs/planning/data-model.md](./docs/planning/data-model.md) | Submissions, features, disclaimer audit |

## Factory reference

Spawned from [php-cognito-hosted-starter](../starters/php-cognito-hosted-starter/). Capability context for the intake LLM: [docs/planning/prototyper-capabilities.md](./docs/planning/prototyper-capabilities.md) (regenerate via [scripts/build-coop-capabilities.sh](../../scripts/build-coop-capabilities.sh)).
