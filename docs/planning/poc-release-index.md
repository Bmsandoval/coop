# PoC release index — Coop

GitHub **parent issues** (label `release`) are the source of truth. Every sub-issue includes **Target release** in the body.

| Release | Theme | Parent |
|---------|--------|--------|
| v0.0.0 | Planning shell + repo conventions | _file when GitHub repo created_ |
| v0.0.1 | Cognito auth smoke + CI green | _file when GitHub repo created_ |
| v0.1.0 | Disclaimer + LLM intake + submission persistence | _file when GitHub repo created_ |
| v0.2.0 | Submitter tracker (list + detail) | _file when GitHub repo created_ |
| v0.3.0 | Maintainer admin + artifacts + timeline | _file when GitHub repo created_ |

PoC → MVP: [backlog.md](../backlog.md). Far future: [icebox.md](../icebox.md).

## Sub-issue map (planned)

### v0.0.0

1. Scaffold Coop from php-cognito-hosted-starter
2. Author product-vision, phases, data-model
3. Author terms-disclaimer + prototyper-capabilities
4. HANDOFF + poc-release-index + meta ideas link

### v0.1.0

5. Terms acceptance gate before intake
6. LLM chat endpoint + Blade UI
7. Structured finalize + IdeaSubmission model
8. PHPUnit: intake happy path

### v0.2.0

9. My submissions list
10. Submission detail page

### v0.3.0

11. Maintainer middleware + admin list
12. Status updates + artifacts CRUD
13. Ideator export command (optional)

Update parent issue checklists and issue numbers after `gh issue create` runs.
