# Data model — Coop

PoC schema for idea intake, disclaimer audit, and lifecycle tracking. Maps to Laravel migrations under `v0.1.0`+ sub-issues — **do not implement without a filed issue**.

## Entities

### `users` (existing starter)

Cognito-backed user from php-cognito-hosted-starter. Key fields: `id`, `email`, `ext_id` (Cognito `sub`).

### `terms_acceptances`

Audit trail for disclaimer consent.

| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | |
| `user_id` | FK → users | Who accepted |
| `terms_version` | string | e.g. `v1` — matches [terms-disclaimer.md](./terms-disclaimer.md) |
| `accepted_at` | timestamp | UTC |
| `submission_id` | FK → idea_submissions, nullable | Set when acceptance is tied to a specific intake session |

**Rule:** No LLM chat until the user has a row for the **current** `terms_version`. Re-prompt when terms bump version.

### `idea_submissions`

One row per pitched idea (draft or submitted).

| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | |
| `user_id` | FK → users | Attribution — who came up with it |
| `status` | enum | See lifecycle below |
| `title` | string, nullable until finalize | |
| `summary` | text, nullable until finalize | Plain-language pitch |
| `recommended_starter_id` | string, nullable | Catalog id e.g. `php-cognito-hosted-starter` |
| `conversation_json` | json | Full chat transcript for maintainer review |
| `created_at` | timestamp | When intake session started |
| `submitted_at` | timestamp, nullable | When user finalized |

### `idea_features`

Structured output from LLM finalize pass.

| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | |
| `submission_id` | FK → idea_submissions | |
| `kind` | enum | `in_scope`, `iceboxed`, `suggested`, `pivot` |
| `title` | string | Short feature or pivot name |
| `description` | text | Notes, reason (especially for iceboxed) |
| `sort_order` | int | Display order within kind |

For `pivot` rows, store relationship in `description` prefix or dedicated JSON in description: `similar:` / `adjacent:`.

### `idea_artifacts`

Links and screenshots maintainer (or system) attaches to a submission.

| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | |
| `submission_id` | FK → idea_submissions | |
| `kind` | enum | `link`, `screenshot`, `repo`, `demo` |
| `url` | string | HTTPS URL or storage path |
| `label` | string | Human label e.g. "GitHub repo", "v0.1 demo" |
| `uploaded_by` | FK → users | Maintainer who added it |
| `created_at` | timestamp | |

PoC: screenshots may use `storage/app/public` paths; MVP: S3 via hub-prod.

### `idea_status_events`

Timeline for status changes (visible to friend on detail page).

| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | |
| `submission_id` | FK → idea_submissions | |
| `from_status` | string, nullable | null on create |
| `to_status` | string | |
| `note` | text, nullable | Maintainer comment shown to submitter |
| `created_by` | FK → users | |
| `created_at` | timestamp | |

## Status lifecycle

```
draft → submitted → in_review → prototyping → shipped
                              ↘ declined
                              ↘ parked
```

| Status | Meaning |
|--------|---------|
| `draft` | Intake in progress; not yet finalized |
| `submitted` | Friend finalized; awaiting maintainer |
| `in_review` | Maintainer evaluating feasibility / dedupe |
| `prototyping` | Spawned or active PoC work |
| `shipped` | Demo/repo linked; idea realized |
| `declined` | Not pursuing (with optional note) |
| `parked` | Interesting but not now (icebox at product level) |

## Authorization rules

| Action | Friend | Maintainer |
|--------|--------|------------|
| Create draft submission | own user | — |
| Chat / finalize | own draft | — |
| List submissions | own rows | all rows |
| View detail | own submission | any |
| Update status / artifacts | — | yes |
| Export to ideator | — | yes |

Maintainer gate (PoC): `COOP_MAINTAINER_EMAILS` comma-separated allowlist matched against `users.email`. MVP: Cognito group claim.

## Indexes (implementation hint)

- `idea_submissions(user_id, status)`
- `idea_submissions(submitted_at DESC)`
- `idea_features(submission_id, kind, sort_order)`
- `terms_acceptances(user_id, terms_version)` unique

## Ideator export mapping

When maintainer runs export (v0.3.0), map submission → ideator ledger:

| Coop field | ideator `add-idea` flag |
|------------|----------------------|
| `summary` (problem slice) | `--problem` |
| `recommended_starter_id` + in_scope titles | `--approach` |
| pivot / differentiator from LLM | `--differentiator` |
| `coop`, submitter email, submission id | `--tags` |

Run `ideator/scripts/idea-ledger.py dedupe-check` before adding.
