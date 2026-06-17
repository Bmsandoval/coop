# Prototype conversion checklist — Coop

**Catalog entry:** `php-cognito-hosted-starter` (derived)  
**Playbook:** [Converting starters to prototypes](../../docs/converting-starters-to-prototypes.md)

## 1. Identity

- [x] Repo name and directory chosen (`prototypes/coop`)
- [x] `AGENTS.md` — Coop title, `Bmsandoval/coop`
- [x] `README.md` — product name and quick start
- [x] `composer.json` renamed to `bmsandoval/coop`

## 2. Environment

- [ ] `.env` created from `.env.example` (never commit `.env`)
- [ ] Callback URLs match Cognito app client
- [ ] CORS / `ALLOWED_ORIGIN` matches SPA origin (if stacked SPA later)

## 3. Bootstrap

- [ ] `make setup`, `key:generate`, `migrate`
- [ ] Health check: `/up` returns OK

## 4. Docs

- [x] `docs/planning/product-vision.md` filled in
- [x] `docs/planning/product-phases.md` — PoC vs MVP scope
- [x] GitHub milestones / issues created — [Bmsandoval/coop](https://github.com/Bmsandoval/coop)

## 5. Auth smoke test

- [ ] Cognito login completes — issue [#9](https://github.com/Bmsandoval/coop/issues/9)
- [ ] Session present at `/app`
- [ ] Logout clears session

## 6. Git

- [x] `git init` + remote `origin`
- [x] Branch `develop`
- [x] `.gitignore` covers vendor, node_modules, .env

## 7. Agent handoff

- [x] `AGENTS.md` + `HANDOFF.md` list milestone and next issues
- [ ] Open **prototypes/coop** in Cursor for implementation work

---

**Starter-specific notes:** Callback path is `/app/auth/redirect` (Hosted UI). Coop domain (intake, tracker) builds on top — see [docs/planning/product-phases.md](./docs/planning/product-phases.md).
