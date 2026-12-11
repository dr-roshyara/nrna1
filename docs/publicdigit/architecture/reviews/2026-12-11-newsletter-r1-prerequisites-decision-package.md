# Newsletter R1 prerequisites: the final decision package (C-1, O-1, G-1)

- **Commissioned by:** the Principal's reviewer's final review "Principal review — PublicDigit Session A" (2026-12-11), Parts A–G.
- **Planning and evidence only.** No code, tests, configuration, migration, merge, push, worktree removal or cleanup. Implementation, when authorised, is **strict TDD first**: a recorded failing behavioural test before any production code.
- **Business frame (unchanged):** Membership → **Newsletter R1** (a designated editor creates a root-level newsletter, sees the draft, sends it to the eligible audience) → Membership Forum. No segmentation, scheduling, generic permission engine or production delivery.

## 0. FINAL PACKAGE — Rev 3 (2026-12-11, after the Principal's review of this package) — supersedes §I and §J
*Commissioned by "Principal commission — Newsletter R1 final decision package" (Parts A–I). Sections A–H below are the earlier evidence and stay as history; where they differ, §0 wins.*

### 0.1 Latest repository state (Part A; verified read-only)
- **HEAD (`election-flow-updated`) = `c6fb81829`** (shell checks), parent **`2cd401196`** (final reviews applied), parent `28cf1e24f`. Both are ancestors of HEAD; **no commit after `c6fb81829` touched the three plans or this package**; none had uncommitted edits before this revision.
- **Plans at `c6fb81829`:** C-1 Rev 2.4.9, O-1 Rev 1.5.1, G-1 Rev 2.5.1. **Revised by this package:** **C-1 → Rev 2.4.10**, **G-1 → Rev 2.6**, **O-1 unchanged (Rev 1.5.1)**; new backlog stub **PBDIGIT-450**. The commit carrying this revision is named in the session log.
- Other sessions' uncommitted entries (`git status`) are untouched.

### 0.2 Disagreements with the Principal's review (stated first)
**None in substance.** Four refinements:
1. **Q-G1-3 (c) is accepted, with its cost made explicit:** it needs a new part type and an **internal, unpublished** Governance series-status answer. G-1 cannot add those without breaking its own stop condition, so they become **PBDIGIT-450**. Under (c), G-1a and G-1c must also require an established, not-ended series. That is **a new authority condition (D-158 :55) the Principal records with the decision**. G-1b is independent of it and may go first.
2. **`%e`/`%E`:** presented as an explicit decision, **Q-C1-13**. I recommend admitting them, with a runtime check (L8). Keeping them refused is equally safe.
3. **Generic arrays:** rather than validating array contents, **D-20 allowlists the types a public input may have** (scalars, `self`/`static`, Communication Domain classes and enums, `TenantId`; `array` only as a return type), and every Domain class is `final`. Collections enter as typed variadics, which PHP enforces. C-1b needs no new class for this.
4. **"An ended series gets no positive answer"** can be shown by design and by a planted-fault test (G-T11), not by a live case. In R1 nothing can end a series: there is no ending part (Q-G1-9 (a)), and no R1 source defines an end for the root unit (`RootUnitIdentity` carries none).

### 0.3 C-1 final decision table (PBDIGIT-446, Rev 2.4.10)
| Q | Recommendation | Evidence |
|---|---|---|
| Q-C1-10 | (i) exact allowlist, **129 functions** | Appendix A = 129 distinct names, Appendix B = 129 active rows (re-counted at `c6fb81829`); **L6** binds the tests to Appendix B at run time. No test exists yet, because none is written before the C-1a GO |
| Q-C1-11 | (a) no date class in the Domain; D-20 kept and **extended: a type allowlist for every public input and `final` Domain classes**; collections as typed variadics | The claim is narrowed honestly: F10 (b) bans *naming* date classes, D-20 bans *generic* public inputs, and neither tracks object flow. Non-public members and closure parameters are a stated limit |
| Q-C1-12 | (a) no `iterator_to_array`, no `ctype_*`; literal `'UTF-8'` for `mb_*` (L7); named sort flags only; a statically checked `sprintf`/`vsprintf` grammar; PCRE without `/u` a stated limit | earlier probes (§B) |
| **Q-C1-13** (new) | **(a) admit `e`, `E`** (exact, case-sensitive); (b) keep them refused | probe below; **L8** re-proves it at run time |

**`sprintf` grammar (exact):** the format must be a single `String_` node, matched against `%[argnum$][flags incl. 'c][width|*][.precision|.*]spec`, with `%%` consumed. `spec` is matched **case-sensitively**:
- **allowed:** `b c d o s u x X F h H`, plus `e E` only under Q-C1-13 (a);
- **refused:** `f g G` and **any other character** (`%D` and `%K` raise `ValueError: Unknown format specifier` in PHP 8.5.11).

**Probe (PHP 8.5.11; `sprintf` and `vsprintf` identical; value 1234.5, format `%.2<c>` for each conversion `<c>`; script SHA-256 `0c739ab8a1b7fd7803b08e497b635a1d0f413e121998c05e58bd703296d13345`, scratch file, output reproduced here):**

| Locale | e | E | f | F | g | G | h | H |
|---|---|---|---|---|---|---|---|---|
| `C` | 1.23e+3 | 1.23E+3 | 1234.50 | 1234.50 | 1.2e+3 | 1.2E+3 | 1.2e+3 | 1.2E+3 |
| `de_DE.UTF-8` | 1.23e+3 | 1.23E+3 | **1234,50** | 1234.50 | **1,2e+3** | **1,2E+3** | 1.2e+3 | 1.2E+3 |
| `de_DE.ISO-8859-1` | 1.23e+3 | 1.23E+3 | **1234,50** | 1234.50 | **1,2e+3** | **1,2E+3** | 1.2e+3 | 1.2E+3 |

Also locale-free under `de_DE.UTF-8`: `%.2e` of −0.000123 = `-1.23e-4`; `%10.3E` = ` 1.000E+20`; `%1$.2e` = `2.50e+0`; `%'*12.2e` = `*****3.25e+0`.

**The resulting test changes (to be written only after the GO):**
- **L8:** every admitted floating conversion is byte-identical under the three locales, and `f` differs (the control); a missing locale is a failure, never a skip.
- **CE-12:** `%D`, `%i`, `%g`, `%.2G` are violations; `%e`/`%E` are violations until Q-C1-13 (a); each negative case asserts the reported rule and conversion, so a parser error cannot pass as a detection.

### 0.4 O-1 final decision table (PBDIGIT-448, Rev 1.5.1 — unchanged)
| Q | Recommendation | Evidence |
|---|---|---|
| Q-O1-1 | **YES:** `NotEstablished` when no time zone is stored; the clock is not read; no PHP or system fallback | plan §4/§4a; tests O-T1 … O-T11 (PostgreSQL routing and tenant isolation on the harness) |
| Q-O1-2 | **(b):** C-2 lists the types it first imports | **verified:** the O-1 file allowlist (plan line 93) says "`published-language.json` (modify **only if Q-O1-2 (a)**)", and every other mention is conditional or historical. O-1 lists nothing under (b) |

### 0.5 G-1 final decision table (PBDIGIT-447, Rev 2.6)
| Q | Recommendation |
|---|---|
| Q-G1-1 | (b) the root unit through Governance's `OrganisationRootUnit` port → Organisation's published `RootUnitIdentity`; the caller cannot choose a unit |
| Q-G1-2 | (a) D-161 labels plus the scope statement (K-4 does the audience, Governance the rule) |
| **Q-G1-3** | **(c) a separate series-establishment decision** (PBDIGIT-450). Under (c), G-1a and G-1c answer Authorised only for a designated editor of a series that is **established and not ended** at the root on d (G-T11). (a) is possible only as an explicit recorded interpretation or amendment of **D-158 :28, :55, :64** |
| Q-G1-3 implementation | (a1) a shared designation evaluation **internal to Governance** (unpublished, no second authority owner), consumed by K-5 and G-1c; K-5's contract and behaviour are unchanged (G-T1, G-T9 (i)); nothing is delegated through the send act |
| Q-G1-4 | extend D-433 Q-6: editor tenures' and designations' `PersonRef` is Identity's organisation-scoped R (`OrganisationPersonRef`, a 32-hex string, opaque to Governance), not `ContextPersonRef` |
| Q-G1-5 | (c) in-file F2/F3/F7 corrections; the remainder in PBDIGIT-449 |
| Q-G1-6 | (b) C-2 lists the types (D-408) |
| Q-G1-7 | (a) malformed input throws before any read. Four separate outcomes: malformed → exception; well-formed but unauthorised → NotAuthorised; cannot establish → Unknown; infrastructure failure → propagates |
| Q-G1-8 | (a) a Governance port plus an Infrastructure adapter |
| Q-G1-9 | (a) no closing operation in R1; Communication invents none |

### 0.6 Exact unresolved business questions (for the Principal)
1. **Q-G1-3:** (c), which means PBDIGIT-450 first, or (a), which needs an explicit, recorded D-158 interpretation for R1.
2. **Under (c), the new authority condition:** "send and draft require an established, not-ended series" (D-158 :55). Confirm it with Q-G1-3.
3. **Q-C1-13:** admit `%e`/`%E` (a) or keep them refused (b).
4. **Q-G1-4:** the D-433 Q-6 extension, a ruling about Identity's reference.
4a. **Under (c), the send authority changes meaning (RV6-2):** ADR §2 item 5 says "sending is authorised by K-5 `sendNewsletter` at send time (D-367)". Under (c), `NewsletterSendAuthority` answers K-5 ∧ series established and not ended, so its answer differs from K-5's for an ended or unestablished series. The signature is unchanged, so D-548 holds, but **ADR §2 item 5 and D-367 are refined**, and the Principal must record that refinement explicitly. **C-2 constraint:** Communication consumes only `NewsletterSendAuthority`/`NewsletterEditorDesignation`, never K-5 directly (`CONSUMER_ALLOWLIST`).
5. All other rows of §0.3–§0.5, as recommended.

### 0.7 Source reconciliation (D-408 / D-158 / D-361 / D-433 / D-548 / S-7)
- **D-408** governs *Governance answer types*: the first importer lists them, and no Domain type is ever listed.
- **S-7 Q-6/§8 (approved by D-548)** apply the same pattern to all R1 contracts, with **C-2 listing** the O-1, G-1 and K-4 types it imports.
- **D-548** also keeps D-408 (Q-12 (a)), gives designation and authority to Governance (Q-13 (b)), and withdrew Q-13 (a), echoed by **ADR §4**: no series operation is authorised through `sendNewsletter`.
- **D-158 (accepted)** names two acts, a series decision and an editor designation, and says a series ends by decision or with its unit, never by its editor.
- **D-361** defines the designation part (person, series, unit). It *refers to* a series and does not establish one.
- **D-60/D-58** gate sending on a committee designation.
- **The blueprint rev 3 §5.1 row is PROPOSED** and is not authority.
- **D-433 Q-6** fixes R for the founding registrar's path only, hence Q-G1-4.
- **ADR §2 item 5 / D-367** ("sending is authorised by K-5 `sendNewsletter` at send time") are refined under Q-G1-3 (c) only by an explicit Principal decision (§0.6 item 4a).
- **Nothing in this package amends any of these.** A change to D-408, S-7 or D-158 needs an explicit Principal decision.

### 0.8 Cross-plan DDD and hexagonal assessment (Part F)
**Ownership:**

| Context | Owns |
|---|---|
| Organisation | time and calendar (O-1), the root identity, the audience (K-4), contact facts |
| Membership | membership facts and standing, exposed through K-4 |
| Governance | authority, designation, participation, and (under (c)) series establishment |
| Communication | the Series *operational record*, Issues, snapshots, opt-outs, deliveries |

**Boundaries:**
- No duplicated membership, authority or organisational-time logic. Under (c), Communication never combines Governance facts: the composition happens inside Governance.
- No cross-context persistence.
- No cross-context Domain imports: guarded by C-1a for Communication and by D-297's purity test for Governance.
- Ports live in the Application layer; adapters live in Infrastructure.
- Publication (listing) and consumer admission (`CONSUMER_ALLOWLIST`) are two distinct acts in C-2.

**Sequencing:**
- C-2 stays blocked until O-1 and **all of G-1** are implemented, independently reviewed and accepted.
- Under (c), it also waits for **PBDIGIT-450**.

### 0.9 Strict TDD readiness (Part G)
**C-1a, O-1 and G-1b (and G-1a/c after PBDIGIT-450)** each have, in their plans:
- a behavioural RED before any production code, with the exact command, exit status and failing assertion recorded;
- the minimum GREEN, and refactoring only while green;
- positive and negative controls, and planted faults;
- regression baselines (C-1: the 67 earlier cases and Architecture failures compared by name; G-1: G-T1/G-T9 (i) for K-5);
- runtime evidence: C-1 L5–L8 with `php -v`/`php -m`/`locale -a`; O-1 and G-1 PostgreSQL through the isolated harness;
- an exact file allowlist and stop conditions.

Reviewed data changes (publication lists) claim no RED. **No test has been run or claimed for any of these slices.** PBDIGIT-450 has no plan yet.

### 0.10 Worktree status (Part H; read-only)
- **The four `/tmp/…/scratchpad/m1/` worktrees** (`wt-base`, `wt-f1-m1t4`, `wt-f2-b0t4`, `wt-f3-m1t6`):
  - their directories are absent;
  - `git worktree list --porcelain` marks each one "**prunable** — gitdir file points to non-existent location";
  - their metadata is in `.git/worktrees/{wt-base, wt-f1-m1t4, wt-f2-b0t4, wt-f3-m1t6}`, all at `d1726a8da`.
- **`git worktree prune --dry-run --verbose`** (read-only, exit 0) would remove exactly those four metadata entries and nothing else.
- **`nrna1-m1-f4-b0t5` and `nrna1-m1-f5-m1t8`** (next to the repository, detached at `d1726a8da`) are **untouched**, and will not be removed without a separate decision.
- **Nothing was pruned, removed or cleaned.**

### 0.11 Proposed Principal decision record (one D-number at recording; next free D-551)
> **D-551 (proposed wording):**
> - **C-1:** Q-C1-10 (i) 129; Q-C1-11 (a) with D-20 as amended (no public `array`/`iterable` input); Q-C1-12 (a); Q-C1-13 (a) [or (b)].
> - **O-1:** Q-O1-1 YES; Q-O1-2 (b).
> - **G-1:** Q-G1-1 (b); Q-G1-2 (a); **Q-G1-3 (c)**, with the condition that send and draft require an established, not-ended series — **send authority = K-5 `sendNewsletter` ∧ series established and not ended (refining ADR §2 item 5 / D-367); Communication never consumes K-5 directly**, and PBDIGIT-450 planned first [or (a), with the recorded D-158 interpretation]; implementation (a1), internal to Governance; Q-G1-4 the D-433 Q-6 extension; Q-G1-5 (c); Q-G1-6 (b); Q-G1-7 (a); Q-G1-8 (a); Q-G1-9 (a).
> - **None of this is an implementation GO.**
> - **Separate GOs:**
>   - C-1a; O-1; G-1b; the PBDIGIT-450 plan;
>   - then G-1a/c;
>   - C-1b after C-1a's acceptance;
>   - C-2 after O-1, G-1 and PBDIGIT-450 are accepted.
> - **Cleanup** (the prune of four stale entries; the two M-1 worktrees) is a separate decision.

---

## A. Source state (verified 2026-12-11)
- **Branch and HEAD:** `election-flow-updated` at `6163859e2` before this package.
- **The three plans at that commit:** C-1 Rev 2.4.7, O-1 Rev 1.4, G-1 Rev 2.4 — exactly the versions the reviewer read. None had uncommitted edits.
- **Revised by this package:** C-1 → **Rev 2.4.8**, O-1 → **Rev 1.5**, G-1 → **Rev 2.5** (§B–§D).
- **Other sessions:** 93 uncommitted entries, untouched.

## B. C-1 (PBDIGIT-446) — `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` Rev 2.4.8
- **The allowlist:** 138 functions at Rev 2.4.7 (Appendix A = Appendix B, 0 mismatches, nothing newer than PHP 8.3) — confirmed by the reviewer.
- **Q-C1-11 (a), no date class in the Domain:** recommended. The honest boundary: the guard bans **naming** date classes and date operations; it cannot see a date object hidden in a generic input. **D-20** (new) closes that route for C-1b's own code: every Domain public parameter, return and property is typed and never untyped, `mixed`, `object` or `iterable`, with temporal values as `int` epoch µs or `Y-m-d` strings in owned value objects, tested by `DomainTypingTest`.
- **Purity probes (Q-C1-12, new), PHP 8.5.11:**

  | Probe | Result |
  |---|---|
  | `iterator_to_array(new It())` where `It::getIterator()` echoes | **user code ran** |
  | `ctype_alpha("\xE9")` | **true** under `de_DE.ISO-8859-1`, **false** under `C` |
  | `mb_strlen('é')` | **2** with an ISO-8859-1 default encoding; **1** with an explicit `'UTF-8'` |
  | `sprintf('%.1f', 1.5)` | **`1,5`** under `de_DE.UTF-8`; `%F` gives `1.5` |
  | `strtolower`, `ucfirst` | locale-free since PHP 8.2 |

  **Recommendation (a):**
  - remove `iterator_to_array` and the 8 `ctype_*` functions — **129 functions**;
  - F10 (i): every `mb_*` call passes a literal encoding; `sprintf`/`vsprintf` take a literal format without `%e`/`%f`/`%g`; `SORT_LOCALE_STRING` is refused;
  - PCRE classes without `/u` are a stated limit;
  - new case CE-12.

  C-1b needs none of the removed functions.
- **Final reviews (2026-12-11), all ACCEPT WITH CONDITIONS, applied:**
  - **C-1 → Rev 2.4.9:** FC1-1, callable references to argument-conditioned functions, closed; plus the sort-flag rule, the `sprintf` grammar, `mb_*` `'UTF-8'` literals, the D-20 narrowing and the limits text.
  - **O-1 → Rev 1.5.1:** D-408 binds Governance types; O-1's allocation rests on S-7 Q-6/§8.
  - **G-1 → Rev 2.5.1:** closing (Q-G1-9: no closing in R1 — D-158 has a series end by committee decision); (a2) conflicts with ADR §4, so **(a1) is now recommended**; **D-158, the accepted Newsletter design, names a series decision separate from the editor designation, so Q-G1-3 (a) is an R1 reading and (c) the faithful one — the Principal must rule**.
- **The guard's enforcement in combination** (F1–F11, CE-1 … CE-12; complete for callable references since Rev 2.4.9, FC1-9) covers:
  - dynamic function and method calls;
  - callable strings and arrays;
  - first-class callables;
  - callable positions and higher-order functions;
  - spread arguments;
  - namespaced fallback;
  - application, vendor and unknown function origins;
  - forbidden constructs;
  - class references and types;
  - runtime extensions (L5, L6).
- **Scope freeze:** C-1a is frozen at Rev 2.4.8, assuming Q-C1-11 (a) and Q-C1-12 (a).

## C. O-1 (PBDIGIT-448) — `docs/plans/20261210-1830-pbdigit448-o1-organisation-published-now-plan.md` Rev 1.5
- **The design is confirmed:**
  - `now()` reads Organisation's existing `OrganisationClock` (the database's `clock_timestamp()`) on the routed connection;
  - the time-zone history is read **first**;
  - a missing zone gives `NotEstablished`, and the clock is not read;
  - there is no PHP or system fallback;
  - an unusable zone or one not yet in effect is not consulted by `now()` — the consumer's `localDateAt` refuses explicitly;
  - tenant isolation (O-T6) and the PostgreSQL routing tests (O-T7, O-T7b) are in place.
- **Q-O1-2 — the source settles it (see §E):** S-7's §8 C-2 row and Q-6 (approved by D-548) give the listing to C-2, **applying D-408's first-importer pattern** — D-408's own text covers the Governance answer types, so it binds G-1 directly and O-1 only through S-7 Q-6 (FO1-1). Option (a) would amend S-7 §8/Q-6, not D-408's text. **The recommendation changes to (b): keep the accepted allocation; O-1 lists nothing.** Provider publication, option (a), remains possible only as an **explicit amendment** of D-408 and S-7 Q-6/§8.

## D. G-1 (PBDIGIT-447) — `docs/plans/20261210-1830-pbdigit447-g1-governance-newsletter-authority-and-participation-plan.md` Rev 2.5
- **Root unit:** reached through Governance's `OrganisationRootUnit` port; the Infrastructure adapter calls the published `RootUnitIdentity`; the Application layer has no Organisation dependency (D-297's purity test).
- **K-5 unchanged:** (a2) gives two published names for one evaluation, stated in both docblocks; G-T9 adds regression protection and proves the two answer identically.
- **The reference is R:** Identity's organisation-scoped `OrganisationPersonRef`, crossing as a string; **not** `ContextPersonRef`.
- **Q-G1-5 (c):** F2/F3/F7 fixed in the files G-1 already edits; the rest is in PBDIGIT-449.
- **Q-G1-7:** malformed input, negative answers, unknown answers and infrastructure failures are each handled distinctly.
- **Tests:** G-T1 … G-T10 under strict TDD.
- **Q-G1-6:** **recommendation changed to (b)** — C-2, the first importer, lists the types, as D-408 decides. (a) only as an explicit amendment.
- **Q-G1-3 and blueprint §5.1:** see §E. On the source, a designate-editor part is a committee decision at a sitting naming the series and its unit, so for R1 (no non-member capacities) **it satisfies row 1**. This is an interpretation for the Principal to confirm.

## E. Exact source evidence for the open questions
| Source | Exact wording | Bears on |
|---|---|---|
| **D-408** (register) | "(PD-6, Option B) No Governance published-language baseline change in S-2a-2. **The first context to import the Governance answer types (S-4 or S-5) lists them in `published-language.json` in its own slice.** The A-3 ratchet enforces that at the first import. **No Governance Domain type is ever listed.**" | Q-O1-2, Q-G1-6 → first-importer listing |
| **D-548** (register) | "Q-6 only Application published types listed, never Domain types"; "Q-12 **(a)** a separate Governance story G-1 (proposed PBDIGIT-447) before C-2, **D-408 kept**"; "Q-13 **(b)** Governance owns designation and authority" | Q-G1-6; G-1's existence |
| **S-7 Q-6** | "only Application `Published` / `PublishedLanguage` types: `RootUnitIdentity` …, `AuthorityAnswer`/`AuthorityVerdict` …; K-4 (…), the calendar (`OrganisationCalendarQuery`, `LocalDateAnswer`, `CalendarRefusal`), the contact read (…), and Q-12's new Governance entries and answers; never a Domain type" — "the exact list fixed in each slice" | Q-O1-2, Q-G1-6 |
| **S-7 §8 C-2 row** | "… the listing (Q-6) …" | listing belongs to C-2 |
| **D-433 Q-6** | "The founding registrar's Governance `PersonRef` **is** Identity's R (its 32-hex value) for this path (cf. D-113)." | Q-G1-4: proposed extension to editor tenures and designations, with the same R that K-4 returns |
| **Blueprint rev 3 §5.1 row 1** (status: **PROPOSED, revision 3**) | "a series exists, **created by a committee decision at a sitting, naming scope unit and any non-member capacities**" — contract "series creation: AuthorityCheck (D-58, D-60)" — refusal "no decision → no series" | Q-G1-3 |
| **D-60** | "Who may send newsletters is decided by the committee in a meeting (a decision at a sitting)." | Q-G1-3 |
| **D-361** | "A designate-editor resolution part states, as defined fields, **the person designated, the newsletter series and the unit**. They are checked when the resolution is recorded … Not general action-type matching (D-300 option B stays undecided)" | Q-G1-3: the designation is a recorded committee decision naming series and unit |

## F. Cross-plan DDD and hexagonal review
| Concern | Owner | Plan | Consistent? |
|---|---|---|---|
| The organisation's current instant | Organisation | O-1 | yes |
| The organisation-local date | Organisation | existing `localDateAt` | yes |
| The root unit | Organisation (`RootUnitIdentity`) | G-1 reaches it through its own port | yes (D-297 kept) |
| The factual member audience | Organisation (K-4) | consumed in C-2 | yes |
| Membership standing | Membership | via K-4's raw intervals | yes — no duplication |
| Designation, send authority, participation rule | Governance | G-1 | yes — Communication decides nothing |
| Series, issues, snapshots, deliveries, opt-outs | Communication | C-1b | yes |
| Publication versus admission | provider creates; **the first importer (C-2) lists** (D-408); Communication admits separately | O-1 (b), G-1 (b), C-1 Q-C1-2 | **yes, after this package's correction** |
| Time conversion | C-2's adapters: τ (O-1) → `localDateAt` → (y, m, d) → `GovernanceDays::dayOf` → Governance day | — | recorded for C-2 |
| Cross-context persistence | none | all | yes |

**No duplicated authority or membership logic. C-2 stays blocked until O-1 and G-1 are implemented, independently reviewed and accepted.**

## G. Strict TDD readiness
| Plan | Rule | RED classes | Ready? |
|---|---|---|---|
| C-1a | execution rule §7: a recorded RED before any scan logic; RED-0 against the C-0 guard; a stub-based RED; every existing assertion kept, remapped or inverted (declared) | behavioural; planted faults; L5/L6 runtime checks | yes, after the final review |
| C-1b | §8.2: one invariant at a time (D-1 … D-20); no class-existence REDs | behavioural | after C-1a's acceptance |
| O-1 | §6: O-T1 … O-T10 behavioural; O-T11 regression; O-T8 only under (a) | stated per test | yes, after the final review |
| G-1 | §6: G-T1 … G-T10 behavioural; G-T9 (i) regression; G-T8 only under (a) | stated per test | yes, after the final review and the decisions |

## H. Read-only worktree inventory (repeated in full, 2026-12-11)
**Six** M-1 worktrees, not four: two more lie next to the repository. All six:
- are detached at **`d1726a8da`** (parent `77df28e9c`), with no branch;
- are **ancestors of `election-flow-updated`**;
- are used by **no process** (checked through `/proc/*/cwd`);
- are **1.7 GB each**.

| Worktree | `git status --porcelain=v2` | Content check |
|---|---|---|
| `/tmp/…/scratchpad/m1/wt-base` | `.M bootstrap/cache/services.php` | `services.php` differs from the target: a regenerated framework cache, not authored work |
| `/tmp/…/scratchpad/m1/wt-f1-m1t4` | `.M tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php`; `? tests/Unit/Contexts/Membership/Application/Organisational/CoverageKnownAtAnswerTest.php` | both **byte-identical** to the target |
| `/tmp/…/scratchpad/m1/wt-f2-b0t4`, `wt-f3-m1t6` | the two test files + `services.php` | tests byte-identical; `services.php` a cache |
| `/home/…/nrna1-m1-f4-b0t5`, `nrna1-m1-f5-m1t8` | the two test files + `services.php` | tests byte-identical; `services.php` a cache |

- **The earlier failure:** the previous inventory's final `du -sh /tmp/claude-1891886374` exited 1 because some sub-paths were unreadable, though it printed a total. The per-worktree sizes, repeated here, succeeded.
- **Not done:** no removal, `rm`, `git clean`, branch deletion or rewrite. **Cleanup needs a separate Principal GO** (it would need `git worktree remove --force` because of the uncommitted copies).

## I. Decision register — recommendations (not recorded decisions) — *superseded by §0.11 (Rev 3)*
| Plan | Question | Recommendation | Note |
|---|---|---|---|
| C-1 | Q-C1-1 … Q-C1-9 | as proposed | the reviewer concurs |
| C-1 | Q-C1-10 | (i) exact allowlist | **129** if Q-C1-12 (a); 138 if (b) |
| C-1 | Q-C1-11 | (a) no date class in the Domain | limit stated; D-20 |
| C-1 | **Q-C1-12** (new) | (a) remove `iterator_to_array` and `ctype_*`; F10 (i) | probe evidence §B |
| O-1 | Q-O1-1 | YES — `NotEstablished`, clock not read | |
| O-1 | Q-O1-2 | **(b) — keep D-408 / S-7: C-2 lists** | **changed from (a)** after reading D-408 |
| G-1 | Q-G1-1 | (b) root unit through the port | |
| G-1 | Q-G1-2 | (a) D-161 labels + scope statement | |
| G-1 | Q-G1-3 | **(a) as an explicit R1 reading of D-158** (root only, no extra capacities); **(c) a separate series decision is the faithful reading** and becomes necessary before non-root scopes; implementation **(a1)** (changed from (a2): ADR §4 rejects authorising series operations through the send act) | **D-158 (accepted) names two acts** — the Principal rules |
| G-1 | **Q-G1-9** (new) | **(a) no closing in R1** — D-158: a series ends by committee decision or when its scope unit ends, never by its editor; no part type exists | consistent with C-1 Q-C1-7 |
| G-1 | Q-G1-4 | extend D-433 Q-6: editors' `PersonRef` = the R K-4 returns | |
| G-1 | Q-G1-5 | (c) in-file fixes; rest PBDIGIT-449 | |
| G-1 | Q-G1-6 | **(b) — keep D-408: C-2 lists** | **changed from (a)** |
| G-1 | Q-G1-7 | (a) | |
| G-1 | Q-G1-8 | (a) port + adapter | |
| — | worktree cleanup | a separate GO | inventory §H |

**Unresolved and awaiting the Principal:** all of the above, and especially the Q-G1-3 interpretation and the two publication reversals.

## J. The implementation sequence after the decisions — *superseded by §0.8/§0.11 (Rev 3)*
1. Final focused independent reviews of C-1 Rev 2.4.8, O-1 Rev 1.5 and G-1 Rev 2.5 (commissioned with this package).
2. The Principal's decision round, recorded as a D-number.
3. **Separate GOs, in parallel where independent:** C-1a; O-1; G-1. Each runs in its own worktree, strict TDD first, followed by an independent review and the Principal's acceptance.
4. The C-1b GO, after C-1a's acceptance.
5. The C-2 plan (series, draft, send; lists and admits the O-1/G-1/K-4 types it imports, per D-408), after O-1 and G-1 are accepted.
6. Then C-3 (delivery), C-4 (opt-out) and C-5 (end to end), each with its own plan or GO.
