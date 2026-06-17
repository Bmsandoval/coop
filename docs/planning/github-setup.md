# GitHub setup — Coop

**Repo:** `Bmsandoval/coop` · **Default branch:** `develop`

## Milestones

| Milestone | Theme |
|-----------|--------|
| `v0.0.0` | Planning shell + repo conventions |
| `v0.0.1` | Cognito auth smoke + CI |
| `v0.1.0` | Disclaimer + LLM intake + persistence |
| `v0.2.0` | Submitter tracker |
| `v0.3.0` | Maintainer admin + artifacts |

Create via `gh api` or GitHub UI when bootstrapping the repo.

## Labels

| Label | Color hint | Use |
|-------|------------|-----|
| `release` | — | Parent release issues |
| `poc` | — | PoC (`v0.x`) work |
| `enhancement` | — | Feature sub-issues |
| `documentation` | — | Docs-only |
| `planning` | — | Workflow, milestones |
| `tdd` | — | Test-first delivery |
| `bug` | — | Defects |

## Branch default

```bash
cd ~/projects/prototyper/prototypes/coop
git checkout -b develop
git push -u origin develop
```

Set default branch to `develop` in GitHub repo Settings.

## First PR pattern

1. Parent issue `v0.0.0 — Coop planning shell`
2. Sub-issues under each milestone (see [poc-release-index.md](./poc-release-index.md))
3. `gh issue develop <N> --name issue-<N>-<slug> --checkout --base develop`

## Remote

```bash
git remote add origin git@github.com:Bmsandoval/coop.git
```
