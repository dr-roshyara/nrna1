# PBDIGIT-450 — Governance: the committee decision establishing a newsletter series (backlog; NOT PLANNED, NOT AUTHORISED)

**Status:** PROPOSED · plan Rev 1.4 accepted (D-552 GO-4 (i)); implementation GO-4 (ii) not given *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

- **Status:** **required by D-551** (Q-G1-3 (c); a prerequisite of G-1a and G-1c). **Plan:** `docs/plans/20261211-1549-pbdigit450-governance-newsletter-series-establishment-plan.md` (Rev 1.3; Rev 1 and Rev 1.2 independently reviewed, both REVISE and applied). Not authorised for implementation: a separate GO after the Principal accepts the plan. Strict TDD first. *(Created 2026-12-11 as a stub from G-1 Rev 2.6.)*
- **Origin:** `docs/plans/20261210-1830-pbdigit447-g1-governance-newsletter-authority-and-participation-plan.md` §4, §9 Q-G1-3, §19 PR6-1/PR6-2.
- **Business need:** D-158 (accepted, `docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md` :28, :55, :64) — "a committee decides to publish a series … **and** designates its editor at a sitting"; the series "exists only by a recorded committee decision (D-58)", has its scope unit and audience rule, and "ends when its scope unit ends … or by decision". Today `PartType` has no series part (`create-office`, `appoint`, `end-term`, `designate-editor`, `designate-moderator`, `attest-register-package`).

## Minimum scope (to be planned, not decided here)
1. A resolution part type establishing a newsletter series: series reference, scope unit (R1: the root unit only), and capacities (R1: none beyond members, D-351 (3)); recorded at a sitting, with D-361-style defined fields and recording-time validation.
2. A Governance Application answer — **internal and unpublished** (never listed in `published-language.json`, never admitted by Communication), consumed only by G-1a/G-1c inside Governance: "is series S established and not ended at unit U on day d" → established / not established / ended / unknown — tenant-isolated (Rule 9).
3. The end conditions: the scope unit ending (the root unit has none today) and — only if separately decided — a series-ending part (G-1 Q-G1-9 (a): none in R1). A test seam for a planted end, used by G-1's G-T11.

## Not in scope
Communication; segmentation; non-root scopes; extra capacities; a series-ending decision; any change to K-5 or to `designate-editor`'s rules (whether a designation must reference an established series at recording time is an open question for the plan).

## Open questions for the plan
- Recording-time check (designation refused without an established series) versus answer-time composition only (G-1 Rev 2.6 uses answer-time composition).
- Whether `create-office` (which also names series and unit) must be preceded by or combined with the establishment part.
