# LLM intake design — Coop

Specification for the guided idea chat at `/app/intake`. Implementation belongs to **v0.1.0** sub-issues — do not code without an active issue.

## Goals

- Help friends articulate an app idea in plain language
- Ask **clarifying questions** until the idea is concrete enough to scope
- Map features to **Prototyper capabilities** ([prototyper-capabilities.md](./prototyper-capabilities.md))
- **Icebox** features the factory cannot reasonably do in a PoC
- Suggest **future** features and **pivots** (similar/adjacent apps)
- Produce a **structured JSON** artifact on finalize

Coop is **not** ideator: no word-salad, news-radar, or random entropy modes for friends.

## System prompt inputs (server-side only)

Load on every chat request:

1. **`docs/planning/prototyper-capabilities.md`** — regenerate when `starters/catalog.yaml` changes
2. **Role block** — friendly facilitator; never promise shipping dates or equity
3. **Behavior rules:**
   - Ask 1–2 clarifying questions per turn when the idea is vague
   - Every feature must map to a catalog `starter id`, `pairs_with` stack, or be marked iceboxed with reason
   - No generic "Uber for X" — push toward a specific user, workflow, and data model
   - Offer 1–3 pivots when the core idea is strong but the first framing is too broad
4. **Terms reminder** — user already accepted v1; do not re-litigate legal terms in chat

## Provider configuration

Env-driven (no vendor hard-coded):

| Variable | Purpose |
|----------|---------|
| `LLM_PROVIDER` | `openai` or `anthropic` |
| `OPENAI_API_KEY` | OpenAI API key |
| `OPENAI_MODEL` | e.g. `gpt-4o-mini` |
| `ANTHROPIC_API_KEY` | Anthropic API key |
| `ANTHROPIC_MODEL` | e.g. `claude-sonnet-4-20250514` |

hub-prod MVP: keys via SSM ([infra/docs/secrets.md](../../../infra/docs/secrets.md) pattern).

## API surface (PoC)

| Method | Path | Auth | Notes |
|--------|------|------|-------|
| GET | `/app/intake` | session | Landing + chat UI; redirect if terms not accepted |
| POST | `/app/intake/terms` | session | Record `terms_acceptances` for current version |
| POST | `/app/intake/messages` | session | Send user message; stream or return assistant reply |
| POST | `/app/intake/finalize` | session | Run extraction pass; persist submission + features |

Rate limit: Laravel `throttle:30,1` on message endpoint (adjust in issue).

## Conversation storage

During draft:

- Persist messages in `idea_submissions.conversation_json` as array of `{role, content, at}`
- Create draft row on first message after terms acceptance
- `status = draft` until finalize

## Finalize output contract

The finalize pass (extra LLM call or tool output) must validate against this schema:

```json
{
  "title": "Short product name",
  "summary": "2–4 sentences: who, problem, core workflow",
  "recommended_starter": "php-cognito-hosted-starter",
  "in_scope_features": [
    {"title": "Feature name", "notes": "Why in scope for PoC factory"}
  ],
  "iceboxed_features": [
    {"title": "Feature name", "reason": "Why not feasible now"}
  ],
  "suggested_features": [
    {"title": "Feature name", "phase": "future|mvp"}
  ],
  "pivots": [
    {"title": "Pivot name", "relationship": "similar|adjacent", "notes": "Why consider"}
  ]
}
```

Map to `idea_features` rows by `kind`. Set `submitted_at`, `status = submitted`, create `idea_status_events` row (`null → submitted`).

## PHPUnit strategy (v0.1.0)

- Mock LLM client interface; no live API in CI
- Test: terms gate blocks chat
- Test: finalize persists features for all kinds
- Test: submitter cannot read another user's submission

## Anti-patterns (reject in prompt)

- "Build me the next Facebook"
- Features requiring dedicated mobile hardware, on-device ML training, or bank-grade compliance unless explicitly iceboxed
- Promising the friend a production SLA

## Ideator boundary

- Friend never sees ideator scripts or ledger
- Maintainer export (v0.3.0) copies structured fields into `idea-ledger.py add-idea` — see [data-model.md](./data-model.md)
