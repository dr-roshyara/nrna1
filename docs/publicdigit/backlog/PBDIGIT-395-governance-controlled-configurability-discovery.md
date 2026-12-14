# PBDIGIT-395: Governance discovery: controlled configurability and constitutional rules

**Status:** PROPOSED · not authorised (its own status: NEW) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-19) · **Context:** Governance (strategic) · **Kind:** strategic discovery · **Not authorised.** Nothing here is decided.
**Source:** the Principal's brainstorming in `docs/publicdigit/architecture/brainstorming/governence/` (five AI-assisted conversations, 2026-11-18; untracked; **not authoritative**, EKP rule: AI-generated knowledge is never authoritative without human review).

## Principal direction (2026-11-20, product direction only)
**Option C — Hybrid:** developers define the supported rule types; organisations adopt their own rules; authorised representatives record them through structured forms; Governance evaluates deterministically; no AI interpretation; human verification where legitimacy cannot be established automatically. *Not* an accepted architecture decision and *not* an implementation authorisation. Proposal: `docs/publicdigit/architecture/reviews/2026-11-20-governance-rule-catalogue-proposal.md` (five rule types; questions Q-RC-1 … Q-RC-5).

**Decided since:** **D-338** (2026-11-21, Q-RC-1 option A): rule-making competence is the fifth rule type; scope is a property of every rule. Q-RC-2 … Q-RC-5 open. Discovery stays open (not Done).

## The idea (as brainstormed, not ratified)
- PublicDigit defines a **finite, central catalogue** of governance rules and permitted options (e.g. how a district committee is established; committee term; who amends the constitution; delegation).
- Each organisation adopts options in a **Governance Profile**, versioned and immutable once approved; changes need a formal decision of the body the constitution names (not assumed to be the "highest committee").
- Governance evaluates acts against the **profile version that applied at the time**; history is never re-judged by a later version.
- Storage direction: PostgreSQL (relational + JSONB), append-only decision history, original documents in object storage, YAML only as export.
- "Architect for the long term, implement the smallest useful version first" (progressive governance architecture).
- Preliminary choices noted in the brainstorm: P-1 catalogue owned by PublicDigit (A), P-2 one profile per organisation (A), P-3 changed only by the constitutionally authorised highest body (A). **Discovery inputs, not decisions.**
- Open question raised there: draft → submit → approve → activate for profile changes.

## Why a discovery first
It touches accepted decisions: D-157 (Governance design), D-291 (no authority by default), D-300 (competence basis), D-202 (what a recorded decision must explain), and the S3-1d AuthorityCheck design. The brainstorm itself excludes changes to S3-1b, S3-1c and S3-1d.

## Distinctions to keep (found while reading)
- The brainstorm's **"Governance Decision Log"** (formal decisions about the profile, with their authority) is **not** S3-1c's **DecisionLog** (D-216 / GD-12: the ordered log of every Governance recording with `governanceClosedThrough`). Same words, different things.
- "Audit records the activity" assumes an Audit consumer, which does not exist (PBDIGIT-391, D-333).
- Authorisation (may this user press the button) ≠ Governance authority (does a legitimate basis exist): consistent with D-291.

## Next
A Principal decision on whether and when to run the discovery (after S3-1c / S3-1d, or earlier as design-only).

## Traceability
Brainstorming folder above · D-157, D-202, D-216, D-291, D-300, D-333 · PBDIGIT-389, PBDIGIT-391.
