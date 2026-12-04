# PBDIGIT-430 — use record of briefing `4ce54c9348a24f35a44103536981a3a2` (EKS-118 E-5 Step 4)

Session O-430. This records how I used each briefing item; it is not a judgement of the briefing's quality (that is E-6).
Needs log: `00-knowledge-needs-log.md` (entries #). Briefing: `01-briefing.md`. Commits: RED `020291b21`, GREEN `c15539b53`, evidence `cecb2abc8`.

## 1. Items used (chain: item → question → reasoning changed → consequence)

| Item | Question it answered (log #) | Reasoning or decision it changed | Consequence |
|---|---|---|---|
| **D-452** (Q-E2) | #22: must the fix keep some zone known for other code? | Before the briefing I had looked only at `isKnown`'s direct callers (#7). I had not followed `localDateOf`'s callers. The authority adapter computes its day through `localDateOf` in `Etc/GMT+12`, and that passes through the `isKnown` guard (`PhpIanaZoneRules.php:57` after GREEN, `:44` before). The design gained decision 5 ("`Etc/GMT+12` must stay known"; plan §Design decisions). The **code** did not change because of it: `Etc/GMT+12` constructs, so the intersection keeps it. | `tests/Unit/…/PhpIanaZoneRulesTest.php:70` (the assertion, in RED `020291b21`); plan decision 5. Cross-checked against the code: `GovernanceFoundingRegistrarCalendarAuthority.php:43`. |
| **D-452** (D-S2 (a)) | #23: what happens when the zone rules are unusable during the authority check? | It confirmed that the fix's side effect, a stored non-zone id now giving the named `ZoneRulesUnusable` instead of an unnamed `DateInvalidTimeZoneException`, is the behaviour the authority check expects ("propagate"). So no change to the authority adapter was needed and none was made. | No code change. Plan decision 6; scope "out of scope: the handlers, the query". |
| **Verification references** (11 Architecture tests) | #25, #29: which Architecture tests constrain this file; do they pass? | It added 10 tests to my explicit check list (I knew only `OrganisationCalendarConversionGuardTest` before, #8). It changed what I ran explicitly, not the design. They are also in the full Architecture suite, which the commission required anyway. | `15-architecture-suite.txt` (all 11 OK, run one by one). |

## 2. Items answering needs I had already answered before the briefing (not credited again)

| Item | My earlier answer | Note |
|---|---|---|
| D-369 | #24 ← `PhpIanaZoneRules.php:18` ("No default zone, no UTC substitute"), known before the briefing | It confirmed the rule only. I read the source row (`…conventions.md:2325`). |
| D-426 | #24, same | It confirmed that a non-date answer is never defaulted. No consequence. |
| D-356 (by reference) | #8 ← `OrganisationCalendarConversionGuardTest.php:26,83-87`, known before the briefing | The guard test was the operative constraint; the item only names the decision. |
| D-239 | #9 ← read in the decision record before the briefing | The briefing's extract covers only the ownership lines. |
| D-375 (by reference) | Known from the adapter docblock (`PhpIanaZoneRules.php:15`) and the existing year-range test | Not touched by this change. |
| D-288 | #1 ← D-499 (4) and the commission (no production) | Consistent with dev/test only. No consequence. |

## 3. Items read and not needed (and why)

- **D-75, D-101, D-102, D-103, D-354, D-392, D-413, D-446, D-447** (person, affiliation, member number, contact): this change touches no person data.
- **D-148, D-381, D-376, D-377, D-433** (registrar, calendar authority, no change command): `isKnown` is below the authority. The establish handler's order (authority → shape → `isKnown`) is unchanged.
- **D-233** (routing contract), **D-418** (the organisation database clock): the adapter uses neither.
- **D-280** (root unit identity), **D-388, D-389** (import): unrelated.
- **D-371, D-372, D-373, D-378** (established existence): unrelated to zone identifiers.
- **D-374, D-379** (calendar answers only from establishment; forward-only changes): they govern the aggregate and query, not zone validity.
- **By reference, not opened:** D-179, D-278, D-335, D-339, D-391, D-408, D-416, D-453. Their titles in the record are not about zone validity; D-453 is the conversion-guard basis already covered by #8.
- **Gaps G-1 … G-4:** noted. G-3 ("decisions not cited in the code are outside this package") is the relevant one; see §4.

## 4. What the briefing got wrong or left out (for this task)

- **Left out: the decisions that actually define this task.** D-471 and D-499 (the decision for the fix: "accepts only identifiers `\DateTimeZone` can construct") are not in the briefing. Nor is **D-424** (P2 accepted, including "PHP's IANA zone rules with `ZoneRulesUnusable`"). This matches gap G-3 (selection by code citation): `PhpIanaZoneRules.php` cites D-239, D-375 and R2-3, not D-424, D-471 or D-499. I had these from the commission and my own reading (#1, #10).
- **Left out: plan-level rules.** R2-3 (`isKnown` silent; `ZoneRulesUnusable` with one warning in Infrastructure; plan `20261127-1139-…` lines 102, 579) and review P2-10 b (tzdb fixed-offset zones are accepted) bind this change directly (#3, #4). They live in a plan, not the decision record, so they are outside the package (consistent with G-4's description of plan substance).
- **Left out: the exact-text rule** (no case folding; test `PhpIanaZoneRulesTest.php:44`). This was the constraint that shaped the fix (intersection, not construction alone; #5). It is in a docblock and a test, not a decision.
- **Not wrong, but not task-shaped:** 30 critical items for the whole Organisation context, of which one (D-452) changed anything here. The `--task` text did not visibly narrow the selection.
- **Nothing found to be wrong.** The extracts I checked against their sources (D-452 `:2808`, D-369 `:2325`) are verbatim.

## 5. How the authority shown affected my treatment

- The package header says "index, not authority; … not approved; act not verified by EKS". So I treated every item as a **pointer**, and read the source row of each item I relied on (D-452, D-369) before using it.
- Each item's "Authority: as the row states it" line let me see that D-452 is a Principal approval ("Approve all as recommended"), so I treated its Q-E2 consequence (`Etc/GMT+12` must stay usable) as binding. D-102's note "a provisional working direction, not a ratified decision" was visible but irrelevant here.
- The notice "absent from the extract does not mean inapplicable" was borne out: the binding rules for this change (R2-3, exact text, D-499) were all absent and came from my own reading.

## 6. EKS contribution record (copied unedited from the briefing)

- **Contribution:** briefing `4ce54c9348a24f35a44103536981a3a2` at repository commit `475c2adc0abe403d4a32b00465b5d2ea79fb0e79`
- **Delivery status:** briefing (prepared and printed)
- **Scope:** context `organisation`; app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php -> organisation (code_path app/Contexts/Organisation)
- **Supplied:** 30 critical item(s): D-75, D-101, D-102, D-103, D-148, D-233, D-239, D-280, D-288, D-354, D-369, D-371, D-372, D-373, D-374, D-376, D-377, D-378, D-379, D-381, D-388, D-389, D-392, D-413, D-418, D-426, D-433, D-446, D-447, D-452; 10 by reference: D-179, D-278, D-335, D-339, D-356, D-375, D-391, D-408, D-416, D-453; 11 verification reference(s)
- **Sources and authority:** package `organisation-governing-knowledge` (PKG-ORGANISATION-GOVERNING-PILOT), status: reviewed; index, not authority; display-only ARB act R-104 in engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md; not approved; act not verified by EKS. Being marked critical does not make a decision authoritative; each item's authority is as its source states it.
- **Limitations:** 0 conflict(s) and 4 gap(s) (listed above). Absent from the extract does not mean inapplicable.

This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

**EKS hook reminders received:** none during this session (the SessionStart hook was an index and pointer injection, recorded in the needs log (a)).
