# Terms & disclaimer — Coop

**Current version:** `v1`  
**Effective:** 2026-06-16

Store this version string in `terms_acceptances.terms_version`. Bump version and require re-acceptance when material terms change.

---

## Idea submission terms (v1)

By checking **I agree** and submitting an app idea through Coop, you acknowledge and agree to the following:

### 1. Purpose

Coop helps you describe an app idea and understand what Bryan's **Prototyper** factory might realistically build as a proof-of-concept (PoC). It is **not** a contract to build your idea, nor a guarantee of delivery, timeline, or funding.

### 2. Attribution

Coop records **who** submitted an idea and **when** it was tracked in the system. Your account (Cognito identity and email) is linked to your submissions.

### 3. Partial interest if a prototype is created

If Bryan chooses to create a prototype based on your submission (in whole or in part), you agree that:

- Bryan retains the right to **use, modify, combine, and ship** the idea as part of his prototyping work and related products.
- You are **not** granted ownership of the prototype codebase, infrastructure, or factory tooling Bryan uses to build it.
- **[MAINTAINER: define interest terms]** — e.g. non-exclusive license to Bryan to prototype; optional informal credit ("idea from …"); no revenue share unless separately agreed in writing.
- Your submission may be **combined with other ideas**, factory patterns, or Bryan's prior work.

### 4. No confidential relationship (PoC)

Unless Bryan explicitly marks a submission as confidential in writing, submissions are treated as **informal pitches**, not under NDA. Do not submit trade secrets you cannot risk being discussed or adapted.

### 5. LLM-assisted intake

Your conversation may be processed by a third-party LLM provider (configured by the maintainer). Do not include passwords, financial account numbers, or highly sensitive personal data in the chat.

### 6. Changes

When these terms change, the version number will increment. You must accept the new version before starting a new intake session.

---

## UI copy (short form)

Display above the checkbox on the intake landing page:

> By continuing, you agree to the [Idea Submission Terms](./terms-disclaimer.md). If Bryan builds a prototype from your idea, he may use and adapt it as described in those terms.

Checkbox label: **I agree to the Idea Submission Terms (v1)**

---

## Maintainer checklist when editing terms

1. Increment `terms_version` (e.g. `v1` → `v2`)
2. Update this file with effective date
3. Update short UI copy version reference
4. File a sub-issue if acceptance flow or storage needs code changes
