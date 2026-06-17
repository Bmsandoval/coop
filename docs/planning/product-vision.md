# Product vision — Coop

> Friend-facing intake for app ideas — scoped to what the Prototyper factory can actually build.

## Problem

| Pain | Today |
|------|--------|
| Friends have app ideas but no structured way to pitch them | Ideas arrive as DMs, voice memos, half-formed texts |
| Ideas often assume stacks or features the factory cannot ship quickly | Misaligned expectations; wasted conversation |
| No attribution or lifecycle visibility | Submitter cannot see if/when an idea becomes a prototype |
| Legal ambiguity around who owns what if a prototype ships | Need explicit, versioned consent before intake |

## Solution

**Coop** is a Cognito-authenticated web app where friends:

1. Accept versioned **terms** (including partial interest if Bryan prototypes the idea)
2. Describe an app idea in a **guided LLM chat** that knows Prototyper capabilities
3. Receive a structured outcome: in-scope features, iceboxed items, future suggestions, and **pivots**
4. **Submit** the idea with attribution (who, when)
5. **Track** status, links, screenshots, and built features over time

Coop is the **friend-facing front door**. The maintainer-only [ideator](../../../ideator/) workshop remains for internal prompt entropy and ledger ratings.

## Personas

| Persona | Goal |
|---------|------|
| **Friend (submitter)** | Pitch an idea, understand what is feasible, track progress |
| **Maintainer (Bryan)** | Review submissions, update status, add demo links/screenshots, export to ideator or spawn a PoC |
| **Future: public visitor** | MVP — read-only gallery of shipped ideas (backlog) |

## Out of scope (PoC)

- Payment processing, revenue-share accounting, or binding equity terms
- Fully automated prototype spawning from a submission
- Public ideator modes (word-salad, news-radar) exposed to friends
- Native mobile apps (web-first PoC)
- HIPAA, PCI, or regulated-industry compliance claims

## Success (PoC complete)

A user can:

1. Sign in via Cognito Hosted UI
2. Accept terms v1 before starting intake
3. Complete an LLM-guided intake session that produces structured features (in-scope, iceboxed, suggested, pivots)
4. Submit the idea with attribution stored in the database
5. View **My submissions** with status badges
6. Open a submission detail page showing summary, features by kind, pivots, and maintainer-added links/screenshots (when present)

Maintainer can:

7. View all submissions, update status, add artifacts, and see a status timeline

## References

- Factory: [prototyper/AGENTS.md](../../../AGENTS.md)
- Capabilities digest: [prototyper-capabilities.md](./prototyper-capabilities.md)
- Intake LLM contract: [llm-intake.md](./llm-intake.md)
- Data model: [data-model.md](./data-model.md)
- Terms: [terms-disclaimer.md](./terms-disclaimer.md)
