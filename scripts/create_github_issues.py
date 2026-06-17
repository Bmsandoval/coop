#!/usr/bin/env python3
"""Bootstrap Bmsandoval/coop milestones, labels, and v0.0.0–v0.3.0 issue queue."""
from __future__ import annotations

import json
import subprocess
import sys

REPO = "Bmsandoval/coop"

LABELS = {
    "release": ("Parent issue for a version release", "1D76DB"),
    "poc": ("PoC v0.x work", "F9D0C4"),
    "enhancement": ("New feature", "a2eeef"),
    "documentation": ("Documentation", "0075ca"),
    "planning": ("Planning and workflow", "FBCA04"),
    "tdd": ("Expect test-first delivery", "C2E0C6"),
    "bug": ("Something broken", "d73a4a"),
}

MILESTONES = [
    ("v0.0.0", "Planning shell + repo conventions"),
    ("v0.0.1", "Cognito auth smoke + CI green"),
    ("v0.1.0", "Disclaimer + LLM intake + submission persistence"),
    ("v0.2.0", "Submitter tracker (list + detail)"),
    ("v0.3.0", "Maintainer admin + artifacts + timeline"),
]

PARENTS = [
    ("v0.0.0", "v0.0.0 — Coop planning shell", "planning", [
        "Scaffold Coop from php-cognito-hosted-starter",
        "Author product-vision, phases, data-model",
        "Author terms-disclaimer + prototyper-capabilities",
        "HANDOFF + poc-release-index + meta ideas link",
    ]),
    ("v0.1.0", "v0.1.0 — Idea intake", "poc", [
        "Terms acceptance gate before intake",
        "LLM chat endpoint + Blade UI",
        "Structured finalize + IdeaSubmission model",
        "PHPUnit: intake happy path",
    ]),
    ("v0.2.0", "v0.2.0 — Submission tracker", "poc", [
        "My submissions list",
        "Submission detail page",
    ]),
    ("v0.3.0", "v0.3.0 — Maintainer ops", "poc", [
        "Maintainer middleware + admin list",
        "Status updates + artifacts CRUD",
        "Ideator export command (optional)",
    ]),
]

SUBS = [
    ("v0.0.0", "Scaffold Coop from php-cognito-hosted-starter", "documentation", [
        "User story: As a maintainer I have a Coop repo cloned from php-cognito-hosted-starter with correct identity.",
        "",
        "Acceptance criteria:",
        "- [ ] `prototypes/coop` runs locally (`make setup`, `make serve`)",
        "- [ ] `AGENTS.md` and `README.md` describe Coop (not starter)",
        "- [ ] `composer.json` name is `bmsandoval/coop`",
        "- [ ] Default branch is `develop`",
        "",
        "Target release: v0.0.0",
    ]),
    ("v0.0.0", "Author product-vision, phases, data-model", "documentation", [
        "User story: As an agent I can read strategy docs and know what Coop builds.",
        "",
        "Acceptance criteria:",
        "- [ ] `docs/planning/product-vision.md` filled with personas and success criteria",
        "- [ ] `docs/planning/product-phases.md` maps v0.0.0–v0.3.0",
        "- [ ] `docs/planning/data-model.md` documents entities and status lifecycle",
        "",
        "Target release: v0.0.0",
    ]),
    ("v0.0.0", "Author terms-disclaimer + prototyper-capabilities", "documentation", [
        "User story: As a friend I see versioned terms; as an LLM I know factory limits.",
        "",
        "Acceptance criteria:",
        "- [ ] `docs/planning/terms-disclaimer.md` at version v1",
        "- [ ] `docs/planning/prototyper-capabilities.md` generated from catalog",
        "- [ ] `scripts/build-coop-capabilities.sh` exists in prototyper factory",
        "",
        "Target release: v0.0.0",
    ]),
    ("v0.0.0", "HANDOFF + poc-release-index + meta ideas link", "documentation", [
        "User story: As a new session I can read HANDOFF and the factory index points to Coop.",
        "",
        "Acceptance criteria:",
        "- [ ] `HANDOFF.md` reflects planning shell state",
        "- [ ] `docs/planning/poc-release-index.md` lists release map",
        "- [ ] `prototyper/docs/ideas.md` links to Coop",
        "",
        "Target release: v0.0.0",
    ]),
    ("v0.0.1", "Cognito auth smoke + CI green on develop", "enhancement", [
        "User story: As a friend I can sign in with Cognito; CI passes on develop.",
        "",
        "Acceptance criteria:",
        "- [ ] Login/register/callback smoke test documented or automated",
        "- [ ] GitHub Actions CI green on `develop`",
        "- [ ] Remote repo pushed with `develop` as default branch",
        "",
        "Target release: v0.0.1",
    ]),
    ("v0.1.0", "Terms acceptance gate before intake", "enhancement", [
        "User story: As a friend I must accept terms before the LLM chat starts.",
        "",
        "Acceptance criteria:",
        "- [ ] No intake chat without `terms_acceptances` for current version",
        "- [ ] Checkbox UI on intake landing with link to terms doc",
        "- [ ] Audit row stores user_id, terms_version, accepted_at",
        "",
        "Target release: v0.1.0",
    ]),
    ("v0.1.0", "LLM chat endpoint + Blade UI", "enhancement", [
        "User story: As a friend I describe my idea in a guided chat.",
        "",
        "Acceptance criteria:",
        "- [ ] `GET /app/intake` shows chat UI after terms accepted",
        "- [ ] `POST /app/intake/messages` throttled; persists conversation_json on draft",
        "- [ ] System prompt loads prototyper-capabilities.md",
        "",
        "Target release: v0.1.0",
    ]),
    ("v0.1.0", "Structured finalize + IdeaSubmission model", "enhancement", [
        "User story: As a friend I finalize my idea into structured features and pivots.",
        "",
        "Acceptance criteria:",
        "- [ ] Migrations for idea_submissions, idea_features, terms_acceptances",
        "- [ ] Finalize validates JSON contract from llm-intake.md",
        "- [ ] Creates rows for in_scope, iceboxed, suggested, pivot kinds",
        "- [ ] Sets status=submitted and submitted_at",
        "",
        "Target release: v0.1.0",
    ]),
    ("v0.1.0", "PHPUnit: intake happy path", "tdd", [
        "User story: As a maintainer CI catches regressions in the intake flow.",
        "",
        "Acceptance criteria:",
        "- [ ] Test: accept terms → mock LLM → finalize → DB rows exist",
        "- [ ] Test: terms gate blocks chat without acceptance",
        "- [ ] `make test` green in CI",
        "",
        "Target release: v0.1.0",
    ]),
    ("v0.2.0", "My submissions list", "enhancement", [
        "User story: As a friend I see all my submitted ideas and their status.",
        "",
        "Acceptance criteria:",
        "- [ ] `GET /app/submissions` lists only current user's rows",
        "- [ ] Status badges for each lifecycle state",
        "- [ ] Sorted by submitted_at descending",
        "",
        "Target release: v0.2.0",
    ]),
    ("v0.2.0", "Submission detail page", "enhancement", [
        "User story: As a friend I open one submission and see features, pivots, and links.",
        "",
        "Acceptance criteria:",
        "- [ ] `GET /app/submissions/{id}` authorized to owner only",
        "- [ ] Features grouped by kind; pivots section visible",
        "- [ ] Artifacts section (empty state when none)",
        "- [ ] Status timeline from idea_status_events when present",
        "",
        "Target release: v0.2.0",
    ]),
    ("v0.3.0", "Maintainer middleware + admin list", "enhancement", [
        "User story: As a maintainer I see all friend submissions.",
        "",
        "Acceptance criteria:",
        "- [ ] `COOP_MAINTAINER_EMAILS` gates admin routes",
        "- [ ] `GET /app/admin/submissions` lists all submissions",
        "- [ ] Non-maintainers receive 403 on admin paths",
        "",
        "Target release: v0.3.0",
    ]),
    ("v0.3.0", "Status updates + artifacts CRUD", "enhancement", [
        "User story: As a maintainer I update status and attach demo links/screenshots.",
        "",
        "Acceptance criteria:",
        "- [ ] Status changes create idea_status_events rows",
        "- [ ] Maintainer can add link/repo/demo/screenshot artifacts",
        "- [ ] Friend sees updates on submission detail page",
        "",
        "Target release: v0.3.0",
    ]),
    ("v0.3.0", "Ideator export command (optional)", "enhancement", [
        "User story: As a maintainer I export a submission to the ideator ledger format.",
        "",
        "Acceptance criteria:",
        "- [ ] Artisan command prints `idea-ledger.py add-idea` arguments",
        "- [ ] Runs dedupe-check guidance or wrapper",
        "- [ ] Documented in HANDOFF.md",
        "",
        "Target release: v0.3.0",
    ]),
]


def gh(*args: str) -> str:
    r = subprocess.run(["gh", *args], capture_output=True, text=True)
    if r.returncode != 0:
        raise RuntimeError(f"gh failed ({' '.join(args)}): {r.stderr.strip()}")
    return (r.stdout or "").strip()


def ensure_labels() -> None:
    existing = {
        line.split("\t", 1)[0]
        for line in gh("label", "list", "--repo", REPO, "--limit", "100").splitlines()
        if line
    }
    for name, (desc, color) in LABELS.items():
        if name not in existing:
            subprocess.run(
                ["gh", "label", "create", name, "--repo", REPO, "--description", desc, "--color", color],
                check=True,
            )


def ensure_milestones() -> dict[str, int]:
    existing = {
        m["title"]: m["number"]
        for m in json.loads(gh("api", f"repos/{REPO}/milestones", "--paginate"))
    }
    out: dict[str, int] = {}
    for title, desc in MILESTONES:
        if title in existing:
            out[title] = existing[title]
        else:
            payload = json.loads(
                gh("api", f"repos/{REPO}/milestones", "-f", f"title={title}", "-f", f"description={desc}")
            )
            out[title] = payload["number"]
    return out


def create_issue(title: str, body: str, milestone: str, labels: list[str], ms_map: dict[str, int]) -> int:
    args = [
        "issue", "create", "--repo", REPO,
        "--title", title,
        "--body", body,
        "--milestone", milestone,
    ]
    for label in labels:
        args.extend(["--label", label])
    url = gh(*args)
    num = int(url.rstrip("/").split("/")[-1])
    return num


def main() -> None:
    ms_map = ensure_milestones()
    ensure_labels()

    parent_nums: dict[str, int] = {}
    sub_nums: list[tuple[str, str, int]] = []

    for ms, title, label, checklist in PARENTS:
        body_lines = [
            f"Release epic for **{ms}**.",
            "",
            "## Sub-issues",
            "",
        ]
        body_lines.extend(f"- [ ] {item}" for item in checklist)
        body_lines.append("")
        body_lines.append(f"Target release: {ms}")
        num = create_issue(title, "\n".join(body_lines), ms, ["release", label], ms_map)
        parent_nums[ms] = num
        print(f"Parent #{num}: {title}")

    for ms, title, label, body_lines in SUBS:
        num = create_issue(title, "\n".join(body_lines), ms, [label, "poc" if ms != "v0.0.0" else label], ms_map)
        sub_nums.append((ms, title, num))
        print(f"Sub #{num}: {title} ({ms})")

    print("\n--- Summary ---")
    for ms, num in parent_nums.items():
        print(f"{ms} parent: #{num}")
    print("\nSub-issues:")
    for ms, title, num in sub_nums:
        print(f"  #{num} [{ms}] {title}")


if __name__ == "__main__":
    main()
