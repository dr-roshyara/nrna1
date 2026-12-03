# D-491: DRAFT, AWAITING PRINCIPAL CONFIRMATION. Correction cycle: S-5 Step 5 Rev 1.4/1.4.1 and MEM-12 Rev 2.2/2.3

**Status: DECIDED, see D-491 in the register (§11.288).** The Principal confirmed it on 2026-12-03 ("Record D-491 as drafted with today's answers"), with P-5′ = option A and MP:35 accepted. The text below is the draft as it was put to the Principal, kept unchanged.

*Original status line:* **DRAFT.** It is not entered in the decision register.

**Prepared by:** Session A (the plans' author, so **not independent**), 2026-12-03.

## 1. Existing accepted decisions this cycle relies on (unchanged)
- D-442 (order: S-5 → MEM-12 → S-7).
- D-489 (Step 5 gates S5G-1 … S5G-9; Q-A … Q-E).
- D-490:
  - S-5: S5G-7 attribution; the broader `outcome-unknown` trigger; one `end(failed, own-store-failure)` attempt; a lost lock is never a store failure.
  - MEM-12: INV-K owned by Organisation (establishment and preservation); the routed read-only check; M1-T1 dropped; B0 T-4/T-5 reused with planted faults; M1-T6 routed only; least-privilege guard scope; PQ-1 … PQ-8.

## 2. Review reports of this cycle
- Committed: `…/2026-12-03-pbdigit433-s5-step5-plan-rev1-3-focused-check.md` (`48b3e7deb`), ACCEPT WITH CORRECTIONS (F13-1 … F13-7).
- Committed: `…/2026-12-03-mem12-standing-read-plan-rev2-1-focused-review.md` (`ea0672ba3`), ACCEPT WITH CONDITIONS (M21R-1 … M21R-8).
- **Not yet committed (awaiting authorisation):** `…/2026-12-03-pbdigit433-s5-step5-plan-rev1-4-short-check.md`, ACCEPT WITH CORRECTIONS (F14-1, F14-2); `…/2026-12-03-mem12-standing-read-plan-rev2-2-short-check.md`, ACCEPT WITH CORRECTIONS (M22R-1 … M22R-5).

## 3. Principal decisions proposed for this cycle (to confirm)
| # | Proposed decision | Source |
|---|---|---|
| P-1 | A lock lost during **any** `end(failed)` attempt throws a **new `ImportLockLost`** with the **original** exception as `previous`; **the secondary lock-loss exception's message is carried in the new message** (its own `previous` chain is not kept); never `ImportRunEndFailed`; no further state transition | the Principal's instruction of 2026-12-03 ("Principal decision to preserve"); checked compatible with the existing types (Rev 1.4 §C.2 item 6) |
| P-2 | Rev 1.4 (`8d3621564`), **Rev 1.4.1** (`779e0559f`; F14-1, F14-2), Rev 2.2 (`cb71061bd`) and **Rev 2.3** (`e21120fcf`; M22R-1 … M22R-5) authorised as text-only corrections | the instructions of 2026-12-03 |
| P-3 | M1-T8's property is **"no Membership fact, membership, command or C1 event change; only `closed_through` advances"**, asserted explicitly. It holds only while the closer uses `NoDueScheduledResignations`; switching to `ScheduledResignationExecutor` must re-examine A-9 criterion 4 | the same instruction (M21R-1) |
| P-4 | B0 T-4's planted fault lives in `RoutedMemberRepository::findByHolder` only and **opens organisation A's database explicitly** (establish with A's locator, a repository on that connection, release); RED at `:653` in the B iteration; a planted fault must fail its test **at the named assertion** | the instructions (M21R-2, M22R-1) |
| P-5 | *(withdrawn: Rev 2.2's substituted-source arrangement rested on a wrong premise; the real source returns `false`, M22R-2)* | — |
| **P-5′ (new decision; changes D-490's M1-T6 direction)** | **Option (A):** no new M1-T6 test; the fault "organisation check removed" is planted against the existing **B0 T-4**, all production bindings real, RED at **`MembershipThroughRoutingTest.php`:660**. *Alternative (B): a new M1-T6 with all production bindings real, duplicating :659–660.* **Until confirmed, Rev 2.3 keeps (B).** | the Principal reviewer's recommendation of 2026-12-03 ("for your confirmation"); the short check (M22R-2) |
| P-8 | M1-T8's GREEN must show the routed path was reached and the boundary advanced **exactly**: `closed_through` equals the call's scripted reading and is strictly greater than before; complete answers with `closedThrough` = that reading; per-organisation items; τ defined from the scripted readings | the instruction (M22R-3) |
| P-6 | M1-T6 and M1-T8 are added to `MembershipThroughRoutingTest.php` (its existing routed fixture); no support file | the same instruction (M21R-5) |
| P-7 | The INV-K establishment and preservation inventories are the repeatable searches stated in Rev 2.2 §7.3; INV-K is "expected to hold", not proven | the same instruction (M21R-6) |

## 4. Corrections made as editorial or specification changes (no decision content)
- **S-5:** F13-1 (the lock-loss rule referenced everywhere; §F rows), F13-2 (body edits propagated), F13-4 to F13-7 (Rev 1.4 §P); **F14-1** (the §G F11-6 test bullet's four outcomes) and **F14-2** (the §H edited-file list) (Rev 1.4.1).
- **MEM-12:** M21R-3, M21R-7, M21R-8 (Rev 2.2 §22); **M22R-4** (the table set is Membership's tables plus `outbox_events`), **M22R-5** (the harness), and the corrected M1-T6 premise (Rev 2.3 §23).

## 5. Still open
- **P-5′ / G-M1T6:** M1-T6 option (A) or (B).
- **MP:35:** record A-9's owner as "MEM-12 + K-4" (MEM-12 §14).
- **Approval of both plans:** after the short checks of Rev 1.4.1 and Rev 2.3. **Neither plan authorises implementation by itself.**
- **Slice 5.1:** its own separate go.

## 6. Not authorised by this draft or by D-491 as proposed
- any implementation (S-5 slices, MEM-12 M-1, K-4, guards, Newsletter, Forum);
- production migration; real imports; real newsletter sending;
- push, merge, deployment.
