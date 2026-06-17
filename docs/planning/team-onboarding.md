# Team onboarding (PoC `v0.6.0`)

Product language: **team**. Storage: existing `organizations` table (one row = one team tenant).

## Principles

| Rule | Detail |
|------|--------|
| **One signup path** | No separate “team lead” registration route. Same account signup for everyone. |
| **Optional invite on signup** | `invite_code` field is optional. If present and valid, user joins that team as **employee** on the membership. |
| **After login** | User may **create** a team (becomes **manager** on that team) or **join** with an invite code. |
| **Many teams per account** | A user can belong to zero, one, or many teams via `team_memberships`. Role is **per team** (manager vs employee). |
| **Active team** | PoC uses `users.current_organization_id` (or session) so commission data stays scoped to the team the user is working in. Switch teams from the app shell. |

## Team membership ≠ employee roster

| | Team membership | Employee roster |
|---|-----------------|-----------------|
| **Purpose** | App access; manager vs employee on a team | Commission earner for imports, plans, payouts |
| **Created** | Invite signup, join code, create team | Manager adds via **Employee roster** |
| **Table** | `team_memberships` | `employee_profiles` |

Invite join does **not** add someone to the roster. The employee dashboard needs a roster row with `user_id` linked to their login — see [poc-current-state.md](./poc-current-state.md).

## Out of scope (PoC → MVP)

See [backlog.md](../backlog.md): invite rotation/revocation, multiple teams per org hierarchy, org-level admin separate from team lead, email invites, auto-provision roster on invite (tracked in [ideas.md](../ideas.md)).

## Implementation notes

- Migrate off `users.organization_id` + global `users.role` → `team_memberships` pivot with `role` per row.
- Keep `organizations.invite_code` (unique) for join flows.
- Registration and JSON `/register` drop required `organization_slug`; add optional `invite_code`.
