# EKS-107 — Testing-database execution policy for AI sessions (open policy question; not authorised)

- **Raised:** 2026-11-29.
- **Source:**
  - EKS-104 Gate 1.5, F-1 and F-5;
  - the Principal's review of Gate 1.5 ("Testing environment safety must be explicit … rather than being inferred from the command text");
  - PD-104-3 and PD-104-6 ("Testing workflow remains unresolved").
- **Class:** policy (owner: the Principal); AI runtime.
- **Status:** **OPEN · NOT AUTHORISED.** No mechanism is to be built until the policy is decided.

## Problem
After Gate 1.6, every destructive database command is blocked: by the hook, which has no exemption, and partly by the deny list. The written instructions do not agree with that.

| Source | Says |
|---|---|
| `CLAUDE.md` (Database Testing Best Practices) | recommends `php artisan migrate:refresh --env=testing` for a manual testing reset |
| `.claude/settings.json` `permissions.deny` | `Bash(php artisan migrate:refresh*)` refuses that command [D] |
| The DB-safety hook (Gate 1.6) | blocks it; no testing exemption |
| The sanctioned path today | `php artisan test` (RefreshDatabase) |

## Questions for the Principal
- **Q-1:** Is `php artisan test` (RefreshDatabase) the only sanctioned way for an AI session to touch a test database?
- **Q-2:** If not, what **demonstrably isolated** mechanism is acceptable? For example, a dedicated script that checks the resolved connection and database before acting, rather than a token in the command text.
- **Q-3:** Should the CLAUDE.md line be corrected so that instructions, deny list and hook agree? That is a CLAUDE.md binding change, which needs its own approval.

## Boundary
No exemption may be reintroduced into the DB-safety hook as text matching (PD-104-1).

## Traceability
EKS-104 Gate 1.5 F-1, F-5; PD-104-1, PD-104-3, PD-104-6.
