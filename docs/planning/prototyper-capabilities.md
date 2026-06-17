# Prototyper capabilities — Coop LLM context

> Auto-generated from [starters/catalog.yaml](../../../starters/catalog.yaml).
> Regenerate: `~/projects/prototyper/scripts/build-coop-capabilities.sh`

_Generated: 2026-06-17_

Agents and the intake LLM use this file to scope friend ideas to what the factory can build.

## Factory summary

Prototyper is a PoC factory: Laravel, Go, React, Expo, Wails, and Terraform starters.
Typical PoCs ship in weeks as vertical slices — not production SaaS at scale.

## Runnable stacks

### `laravel-kit`

| Field | Value |
|-------|-------|
| Kind | template |
| Stack | laravel, php, sqlite, blade, vite |
| Description | Empty Laravel PoC shell with docs, CI, and generic auth placeholder |
| Auth | session (local) |
| Port / UI | 8000 /app |
| Teams RBAC | no |

### `php-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | laravel, php, sqlite, blade, bootstrap |
| Description | Laravel multi-team RBAC, local email/password auth, invite onboarding |
| Pairs with | native-android-starter |
| Auth | session (local) |
| Port / UI | 8000 /app |
| Teams RBAC | yes |

### `php-cognito-managed-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | laravel, php, sqlite, blade, cognito |
| Description | php-starter + Cognito managed login (/oauth2/authorize, defiant cookies) |
| Pairs with | react-cognito-managed-starter |
| Auth | cognito-managed (oauth-code) |
| Port / UI | 8000 /app |
| Teams RBAC | yes |

### `php-cognito-hosted-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | laravel, php, sqlite, blade, cognito |
| Description | php-starter + Cognito Hosted UI (/login, /signup, /app/auth/redirect), CLI OAuth, Bearer API auth, demo sync |
| Pairs with | react-cognito-hosted-starter, go-cognito-hosted-sync-starter, go-bash-shell-cli-starter |
| Auth | cognito-hosted (oauth-code, bearer-sync, oauth-code-pkce-cli) |
| Port / UI | 8000 /app |
| Teams RBAC | yes |

### `go-starter-basic`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, chi, sqlite |
| Description | Email/password JWT cookie API (register, login, profile, password) |
| Pairs with | react-starter, native-android-api |
| Auth | jwt-cookie (local) |
| Port / UI | 8080  |
| Teams RBAC | no |

### `go-facm-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, chi, sqlite |
| Description | FACM — feature flags (4 types), evaluate/record audit, Phase B contests (docs-first stub) |
| Pairs with | go-starter-basic, go-cognito-hosted-starter, go-cognito-managed-starter |
| Auth | sidecar (jwt-bearer-trust) |
| Port / UI | 8090  |
| Teams RBAC | no |

### `go-cognito-managed-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, chi, sqlite, cognito |
| Description | Cognito OAuth code + defiant session cookies (JWT, UserID, X-User-Context) |
| Pairs with | react-cognito-managed-starter, php-cognito-managed-starter |
| Auth | cognito-managed (oauth-code) |
| Port / UI | 8080  |

### `go-cognito-hosted-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, chi, sqlite, cognito |
| Description | Cognito Hosted UI URLs + token exchange (stardate PR |
| Pairs with | react-cognito-hosted-starter, php-cognito-hosted-starter |
| Auth | cognito-hosted (oauth-code) |
| Port / UI | 8080  |

### `go-cognito-hosted-starter-hardened`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, chi, sqlite, cognito |
| Description | Hardened Cognito Hosted UI — POST token exchange, CSRF, encrypted refresh, OAuth state binding |
| Pairs with | react-cognito-hosted-starter |
| Auth | cognito-hosted (oauth-code) |
| Port / UI | 8080  |

### `go-cognito-hosted-sync-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, chi, sqlite, cognito |
| Description | go-cognito-hosted-starter + /api/v1/sync (Bearer or cookie auth, demo items entity) |
| Pairs with | go-wails-desktop-cognito-hosted-starter |
| Auth | cognito-hosted (oauth-code, bearer-sync) |
| Port / UI | 8080  |

### `go-bash-shell-cli-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, cobra, sqlite, cognito, bash-shell-cli |
| Description | Bash-friendly Go CLI — shell profile + cs alias, CLI-only Cognito OAuth, demo items sync |
| Pairs with | go-cognito-hosted-sync-starter |
| Auth | cognito-hosted (oauth-code-pkce, bearer-sync) |
| Teams RBAC | no |

### `wails-desktop-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, wails, vanilla-js, sqlite, cgo |
| Description | macOS menubar app — global hotkey toggle, tray, active-Space window, SQLite settings + demo CRUD |
| Pairs with | — |
| Auth | none (local) |
| Teams RBAC | no |

### `wails-react-desktop-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, wails, react, vite, typescript, sqlite, cgo |
| Description | macOS menubar app — React + Vite frontend, global hotkey, tray, SQLite demo CRUD, react-shareables PoC |
| Pairs with | react-shareables |
| Auth | none (local) |
| Teams RBAC | no |

### `go-wails-desktop-cognito-hosted-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | go, wails, vanilla-js, sqlite, cgo, cognito |
| Description | macOS menubar app — Cognito Hosted UI, Keychain session, local SQLite + cloud sync (/api/v1/sync) |
| Pairs with | go-cognito-hosted-sync-starter |
| Auth | cognito-hosted (oauth-code-pkce, bearer-sync) |
| Teams RBAC | no |

### `react-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | vite, react, bootstrap |
| Description | Web shell via @prototypes/native-core/web; optional go-starter-basic API auth |
| Pairs with | go-starter-basic |
| Auth | pluggable (local, api) |
| Port / UI | 5173 /app |

### `react-cognito-managed-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | vite, react, bootstrap, cognito |
| Description | Cognito managed login SPA; no password forms |
| Pairs with | go-cognito-managed-starter |
| Auth | cognito-managed (oauth-code) |
| Port / UI | 5173  |

### `react-cognito-hosted-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | vite, react, bootstrap, cognito |
| Description | Cognito Hosted UI SPA (VITE_COGNITO_* client-side URLs) |
| Pairs with | go-cognito-hosted-starter |
| Auth | cognito-hosted (oauth-code) |
| Port / UI | 5173  |

### `native-ios-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | expo, react-native, typescript |
| Description | iOS shell; auth from native-core (local or api) |
| Pairs with | php-starter, go-starter-basic |
| Auth | pluggable (local, api) |

### `native-ios-cognito-hosted-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | expo, react-native, typescript, cognito, watchos |
| Description | iOS shell; Cognito Hosted UI via WebBrowser + Bearer token; Apple Watch auth bridge demo |
| Pairs with | go-cognito-hosted-starter |
| Auth | cognito-hosted (oauth-code, bearer-api, watchconnectivity-bridge) |

### `native-android-cognito-hosted-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | expo, react-native, typescript, cognito |
| Description | Android shell; Cognito Hosted UI via WebBrowser + Bearer token (Expo Go redirect support) |
| Pairs with | go-cognito-hosted-starter |
| Auth | cognito-hosted (oauth-code) |

### `native-android-starter`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | expo, react-native, typescript |
| Description | Android shell; php-starter-parity auth via native-core |
| Pairs with | php-starter |
| Auth | pluggable (local, api) |

### `native-android-api`

| Field | Value |
|-------|-------|
| Kind | app |
| Stack | expo, react-native, typescript |
| Description | Android shell wired to go-starter-basic API routes |
| Pairs with | go-starter-basic |
| Auth | api (api) |

### `native-core`

| Field | Value |
|-------|-------|
| Kind | package |
| Stack | react-native, expo, vite-web-entry |
| Description | Shared auth, theme, forms, SharedModulePoC for iOS/Android/web shells |
| Notes | Keep as file: dependency in spawned apps. When moving a shell to prototypes/, use the same relative path (../packages/native-core) or publish/link via workspace. |

### `react-shareables`

| Field | Value |
|-------|-------|
| Kind | package |
| Stack | react, react-native, cognito-hosted |
| Description | Shared Cognito Hosted URL builders + ShareablesPoC for web and Expo shells |
| Notes | Own git repo — submodule as react-shareables/ in standalone PoCs (see scripts/add-react-shareables-submodule.sh). In the factory monorepo use file:../react-shareables. |

## Auth modes (pick one per PoC)

| Mode | Starters | Use when |
|------|----------|----------|
| Local email/password | php-starter, go-starter-basic | Internal tools, fastest local dev |
| Cognito managed (`/oauth2/authorize`) | php/go/react cognito-managed | Custom login UX in SPA |
| Cognito Hosted UI (`/login`) | php/go/react cognito-hosted | Hosted login pages, mobile shells |
| Bearer + sync | go-cognito-hosted-sync-starter | Offline-first mobile/desktop |

## Infra tiers

| Tier | When | Notes |
|------|------|-------|
| Local SQLite | PoC dev | Default for Laravel starters |
| hub-prod Fargate | Proven PoCs | Shared Aurora + Cognito + ALB — see infra/docs/porting-a-poc-to-hub-prod.md |
| Lambda / Bref (planned) | Experimental apps | ~$0 idle — starters/ROADMAP.md stage 1–2 |

## Pairing matrix (common stacks)

| Product shape | Suggested pair |
|---------------|----------------|
| Laravel web app | php-starter or php-cognito-hosted-starter |
| Laravel + React SPA | php-cognito-hosted + react-cognito-hosted |
| Go API + React | go-starter-basic + react-starter |
| Go API + Cognito + React | go-cognito-hosted + react-cognito-hosted |
| Mobile (Expo) + API | native-android/ios-cognito-hosted + go-cognito-hosted |
| Desktop (Wails) | go-wails-desktop-cognito-hosted-starter |
| CLI tool | go-bash-shell-cli-starter |

## Explicit out of scope (icebox by default)

Mark these as **iceboxed** unless the friend accepts a multi-month MVP, not a PoC:

- PCI-DSS payment processing, card vaulting, or marketplace escrow
- HIPAA / regulated health records as system of record
- Real-time multiplayer games or sub-50ms latency requirements
- On-device ML training or custom hardware integrations
- Blockchain, tokenomics, or DeFi core flows
- Mass-market social network at Facebook/Twitter scale
- Full ERP replacement (SAP/NetSuite parity)
- Legal advice engines presented as authoritative (compliance copilots need human review)

When in doubt: **scope to a thin vertical slice** mappable to one starter id + one `pairs_with` frontend.

## Intake LLM rules (reminder)

1. Every in-scope feature must cite a starter id or stack pair from this doc.
2. Icebox features need a plain-language reason.
3. Suggest 1–3 pivots when the idea is strong but overweight.
4. Do not promise ship dates, equity, or revenue share.
