# Backlog — MVP (`v1.x`)

Work **not** in the current issue queue. Break items into milestones when promoting to GitHub issues.

**Vision:** [planning/product-vision.md](./planning/product-vision.md)

## PoC themes (`v0.x`) — file as issues first

- Email notification to maintainer on new submission
- Email notification to friend on status change
- Public read-only gallery of `shipped` ideas (no auth)

## MVP themes (`v1.x`)

### Platform & quality

- hub-prod deploy ([porting guide](../../../infra/docs/porting-a-poc-to-hub-prod.md))
- LLM API keys via SSM (`HUB_SSM_*` pattern)
- S3 screenshot uploads + CloudFront URLs
- Cognito group `coop-maintainer` instead of email allowlist
- Staging environment + full test suite on MySQL

### Product

- Submission search and filters for maintainer
- Comment thread on submissions (friend ↔ maintainer)
- Link submission → spawned prototype repo (auto-fill from scaffold)
- Regenerate capabilities doc in CI when factory catalog changes
