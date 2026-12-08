# TRIAL-8196 delta-verification plan (preparation only)

*Governance Engineer (nrna1-ba), 2026-12-08, under the Principal Reviewer's instruction pasted by the Principal and recorded at 2026-12-08T23:18:07Z (`afa7418b0`). **Preparation only:** nothing here has been sent or run. The trial entries (`dc3360b0d`), the report (`df8d23f07`), the inventory (`4ab095ee2`, sha256 89b285aa…) and V-01–V-45 (`63997aa88`) are unchanged.*

Labels: **[V]** verified by the GE against a file or commit · **[I]** the GE's interpretation · **[U]** unresolved question · **[R]** the GE's recommendation. Line numbers "F L…" refer to the final `TRIAL-ENTRIES.md` at `dc3360b0d`.

## 1. The GE's analysis of the Principal Reviewer's assessment

**Where I agree, and follow it:**
- The trial executed and is informative, but AC2–AC5 rest in part on final states nobody independently checked. "Met at completion" in my report was the GE's tally, not verification. The stricter grading (AC2–AC4 provisional, AC5 open, AC6 qualified) is the honest one.
- A loop that finds errors but never checks the fixes is incomplete. A targeted delta check, not a repeat of the trial, is the right size.
- The weakness is routing and home-finding (prior-work retrieval, open-question tracing), not the Source Record / Claim Entry split. Define the minimum retrieval capability before building anything.
- The shared scratch folder must not recur. Sameness of model gives process independence, not model independence. The effort figures support no throughput claim.
- **My report's lists do not agree.**
  - §3 names B1r1, five entries and E151/E152.
  - §7 adds E151–E161, E062r2 and the ten replacements.
  - **Both are incomplete [V]:** neither names the 8 revised content items' full set with the concept-tag edits, the 2 narrowed edges, the 3 withdrawals, E154, the count change in R-016 or the two errata.
  - §2 below is the reconciled list.

**Where I disagree, and why (I implement the plan without these parts):**
1. **What V-02's dispute is about.**
   - **[V]** The disputed object is not a source passage. It is two statements in the register:
     - the S0733 source record, F L352: "It differs from Part A in three places (RI-S0733-37, RI-S0733-38).";
     - RI-S0733-37's claim, F L948: "Part B departs from Part A twice: (i) … (ii) …".
   - The source (S0733 L1514–1965) bears only on how many departures exist. Since R-012–R-014, the register itself counts five (R-016: "count corrected to five").
   - **[I] Two consequences:**
     - The verifier's five categories were made for source and comparison differences, and may not fit an internal inconsistency of the register. The commission should allow "none of the five fits", with a reason.
     - For AC5 the question is no longer only "error or interpretation". It is also: if it was an error, has R-016's count to five corrected it, or does the inconsistency between L352 and L948 remain? Both lines still stand, unchanged, by append-only.
   - I set this out in the bundle (§3) and leave it to the verifier and then to the Principal.
2. **"Separate permitted-file mounts"** cannot be provided in this environment [V].
   - Subagents share the GE's file system and permission layer.
   - What I can do:
     - a separate working directory outside the GE's scratch folder;
     - a commission that forbids everything else;
     - the permission layer, which did stop two incidents;
     - the audit of the tool record afterwards.
   - That is procedural plus audit, not technical isolation, and the plan says so rather than claiming a mount.
3. **The other open disagreements.**
   - The reviewer limits the AC5 question to V-02. **[V]** R-040, R-041 and R-047 are also open.
   - They do not bear on AC5: the verifier classified V-22 and V-28 as partially verified or differences of interpretation, not confirmed errors.
   - R-047 can be settled by reading one heading line.
   - **[R]** Include R-047, and optionally R-040 and R-041, as cheap checks. The Principal decides; they are marked optional in §5.
4. **Why REVIEWER-INSTRUCTIONS.md was not read (§4).**
   - The reviewer frames it as instructions possibly "omitted". **[V]** The verifier's agent definition puts the commission first in its binding order. My Stage 1 commission listed only the five sources, and the approved package did not list the file for Stage 2.
   - So the verifier followed the binding order; the cause is the commission's design, which is mine.

## 2. Reconciled list of every change made after V-01–V-45 (none independently re-verified) [V]

From the 40 "corrected" revision lines and the corrections inside 3 of the 4 "disagreement open" lines (R-016, R-040, R-041). Every item below is unverified.

**Tiers:**
- **Tier 1** closes a criterion directly.
- **Tier 2** covers the relation corrections (AC4/AC5).
- **Tier 3** is mechanical.

**Shared source references for Table A.** Supporting source lines are as cited in each revision line. Where the references cover a whole table, they are given here:
- **Rows A1–A3:** S0731 L71, L118, L124, L180, L192.
- **Rows A4–A5:** S0733 L381, L1596–1606, L1626–1636, L1675–1689.

| # | Item (F L…) | Original finding / item | Original state | Professor's change (revision line) | AC | Tier |
|---|---|---|---|---|---|---|
| A1 | RI-S0731-18 (F L1865) + E155 (L1869) | I-S0731-20 | no entry; RI-S0731-5 lists both forms without a tension | new Int entry: ideal state = "the Knower itself" (L118) against "the Knower's perspective on Ω" (L124) (R-001) | AC3, AC4 | 1 |
| A2 | RI-S0731-19 (L1876) + E156 (L1880) | I-S0731-22 | E017 only (resolve/preserve) | new entry: Ω equated with the Knower's perspective (L192) against L124 (R-002) | AC3, AC4 | 1 |
| A3 | RI-S0731-20 (L1887) + E157, E158 (L1892–1893); F-T1 (a) | I-S0731-23 | not recorded | new entry: L71 implies system = Knower (R-003) | AC3, AC4 | 1 |
| A4 | RI-S0733-39 (L1918) + E159 (L1922) | I-S0733-38 (V-02) | not recorded | Part B grades Fact and Reason "Newly defined" (L1598, L1628) (R-013) | AC3, AC4 | 1 |
| A5 | RI-S0733-40 (L1928) + E160, E161 (L1933–1934) | I-S0733-43 (V-02) | not recorded | Truth = "Correspondence with reality" (L1686) (R-014) | AC3, AC4 | 1 |
| A6 | E151 (L2037) | I-S0734-27; V-32 | no edge | RI-S0734-24 `alternative` → RI-S0733-20 (R-057) | AC3, AC4 | 1 |
| A7 | E152 (L2041) | I-S0735-15; V-32 | no edge | RI-S0735-2 `alternative` → RI-S0731-17 (R-058) | AC3, AC4 | 1 |
| A8 | B1r1 (L1914) | V-02 rationale | B1 "otherwise no claim: a digest" (F L377) | revised rationale naming RI-S0733-37–40 and RI-S0733-10 (R-012) | AC2 | 1 |
| A9 | R-016 (L1939): count to five | V-02 count | L352 "three places"; L948 "twice" | count corrected to five; the inconsistency itself disputed | AC5 | 1 |
| A10 | RI-S0733-3r1 (L2056) [Ded, under that premise] | V-35 | inference without its premise | premise stated (R-062) | AC6 | 1 |
| A11 | RI-S0734-20r1 (L2052) | V-34 | "suggests legitimate yet weak" | assessment revised (R-061) | AC6 | 1 |
| A12 | RI-S0734-28r1 (L2060) | V-36 | "not independent" | revised: not shown sufficient; dependence alone not decisive (R-063) | AC6 | 1 |

**Relation corrections (Tier 2; AC4/AC5).** Source references are as cited in each revision line.

| # | Item (F L…) | Finding | Change |
|---|---|---|---|
| B1 | E062r1 (L1979), E062r2 (L1980) | V-17 | E062 → §8.190 C3 restatement; new `alternative` → CON-0156 (R-033) |
| B2 | E055r1 (L1984), E094r1 (L1988) | V-18 | locator §8.195 C3 → C2 (R-034, R-035) |
| B3 | E091r1 (L1992) and the CON-0241 removal | V-19 | §2.4 part → `extension`; CON-0241 removed (R-036, R-037) |
| B4 | E050 withdrawn (E050r1, L1973) | V-15 | no replacement (R-030) |
| B5 | E096 withdrawn | V-20 | CON-0064 removed from RI-S0734-11, -12 (R-038) |
| B6 | E145 withdrawn (E145r1, L1998) | V-21 | note only (R-039) |
| B7 | E014r1, E049r1 (narrowed) | V-16 | target §8.189 C4 only (R-031, R-032) |
| B8 | E026r1 (L2002), E124r1 (L2006) | V-22 | target → §8.193.2 L20; disagreement open (R-040, R-041) |
| B9 | E047r1 (L2012) | V-25 | `alternative` → CON-0217 (R-044) |
| B10 | E076r1 (L2016) | V-26 | → §8.190 C4 (R-045) |
| B11 | E092r1 (L2020) | V-27 | adds "not well posed" (R-046) |
| B12 | E119r1 (L2025) | V-29 | reason revised (R-048) |
| B13 | E153 (L2045) | V-23, V-32 | RI-S0731-2 `restatement` → §8.195 C1 (R-042, R-059, erratum R-105) |
| B14 | E154 (L1903) | I-S0734-33 | RI-S0734-12 `contradiction` → RI-S0733-31 (status label) (R-007) |
| B15 | Concept tags | V-15, V-31 | CON-0237 removed from RI-S0733-15, -16, RI-S0731-8, -9 (R-030, erratum R-106); CON-0001, CON-0086, CON-0228 removed; CON-0109 annotated INVALID (R-053–R-056) |
| B16 | RI-S0731-2r1 (L1951), RI-S0731-3r1 (L1955) | V-08, V-09 | own words / assessment revised (R-023, R-024) |
| B17 | RI-S0734-9r1 (L1964) | V-12 | claim restated as the source's question (R-027) |

**Mechanical (Tier 3).**
- C1: RI-S0734-5r1 (L1960), the quotation corrected to "We don't yet know" (V-11, R-026).
- C2: R-025, the "notation slip" note withdrawn (V-10).
- C3: R-019, the premise of "first occurrence in index order" stated (V-04).

**Totals [V]:**
- 5 new entries;
- 12 new edges (E151–E161, E062r2);
- 10 replacement edges (E026r1, E047r1, E055r1, E062r1, E076r1, E091r1, E092r1, E094r1, E119r1, E124r1);
- 2 narrowed (E014r1, E049r1);
- 3 withdrawn (E050, E096, E145);
- 8 revised content items (RI-S0731-2r1, RI-S0731-3r1, RI-S0733-3r1, RI-S0734-5r1, RI-S0734-9r1, RI-S0734-20r1, RI-S0734-28r1, B1r1);
- concept-tag edits on 9 entries and one annotation;
- the count change in R-016;
- two errata (R-105, R-106).

## 3. V-02 evidence bundle [V]

| Element | Exact text and location |
|---|---|
| Source record of S0733 (F L352) | "It differs from Part A in three places (RI-S0733-37, RI-S0733-38)." |
| RI-S0733-37 claim (F L948) | "Part B departs from Part A twice: (i) its revised knowledge … (L1716–1721), and its insight at L1622 … (ii) it presents the Knower lens as a third lens … (L1880–1881, L1911–1917) …" |
| RI-S0733-38 claim (F L964) | "Knowledge ≠ Action: 'Knowledge is not sufficient for action. Action requires **decision** and **will**' (L1693–1701)", Sources: "Part B only; 'will' is not in Part A" |
| Original part-map row B1 (F L377) | "RI-S0733-37, -38 for its departures; otherwise **no claim**: a digest of L1–1512 …" |
| V-02 (`VERIFIER-REPORT.md` L226–232) | "The source record says Part B 'differs from Part A in three places' (L352 of the register). RI-S0733-37 says 'twice'. The register is inconsistent with itself." · "Classification: confirmed source-fidelity error in the rationale and the count." |
| Professor R-012 (F L1912) | rationale: "accepted"; B1r1 |
| Professor R-016 (F L1939) | "I disagree that the two are inconsistent. The record names the three places as RI-S0733-37 and RI-S0733-38. RI-S0733-37's 'twice' covers its own (i) and (ii), and RI-S0733-38 is the third. The count is now out of date, however: with RI-S0733-39 and RI-S0733-40, Part B departs in five places." · Disposition: "disagreement open on the inconsistency (both positions kept); count corrected to five." |
| Source passages | S0733 L1513 (separator); Part B departures at L1598, L1628 (Fact, Reason "Newly defined"), L1622 and L1716–1721 (knowledge), L1664–1669 (short definitions), L1686 (Truth), L1693–1701 ("will"), L1854, L1880–1881, L1911–1917 (Knower lens); Part A comparators L381, L1227, L1365–1367, L921–953 |
| Counting rule | [V] none exists. The schema extract (D1, D2) and the package define no rule for counting a part's departures. [U] Without a rule, "departs twice" (unqualified, in one entry) and "three places" (across two entries) can each be read as correct; that is the question for the verifier |

**[U] What the verifier must decide:**
1. Was the initial pair L352/L948 inconsistent, and under what reading?
2. Is it a source-fidelity error, a comparison error, a difference of interpretation, insufficient evidence, an unresolved disagreement, or a register inconsistency that none of the five fits?
3. Was it corrected by R-016, given that L352 and L948 stand?

**The Principal decides** what the classification means for AC5.

## 4. The reviewer instructions the verifier did not read [V], [I]

**Facts [V]:**
- The agent definition (`.claude/agents/kos-lane-reviewer.md`) binds, in this order:
  1. the commission, with its file list;
  2. `03-methodology/REVIEWER-INSTRUCTIONS.md`;
  3. a REVIEWER-NOTE.
- The Stage 1 commission (`caf1fbc67`) permitted only the five sources. The approved package's Stage 2 list did not include the instructions file. The verifier said so in Stage 1 and did not open it.
- The file (202 lines, last changed `084ad53b2`, 2026-12-04) is written for reviewing **book sections** (modes: transition, topic, consolidation, settlement verification, extraction check). It does not define the trial's register checks; the package does (SF, CMP, LOG, FORM, EMP, NOV and its outcomes).

**What was unavailable, and its possible effect [I]:**

| Instruction (REVIEWER-INSTRUCTIONS.md) | Stage 1 effect | Stage 2 effect |
|---|---|---|
| Step 1 categories, incl. "changes over time", "domain rules, invariants and boundaries", and Rulebook §2 step 1a's list (knowledge carried by a table, schema, count or omission) | The commission set the categories. The inventory covered ideas, arguments, assumptions, methods, conclusions, alternatives, contradictions and open questions; "invariants" and "carried by a table/count" were not asked. Possible small coverage effect, not measurable now | — |
| Step 1 length (~10–15 lines a source, ranked) | Not followed: the inventory has 137 items. More coverage, no ranking. The commission governed | — |
| Step 2: "an existing settled home missed or its qualification dropped; home misapplied or source narrowed" | — | **The material one.** The verifier checked the edges the Professor made, not homes the Professor missed. The routing losses the GE later found against §8.196 (report §4.4) are exactly what this check targets. Not reading it plausibly contributed to their going unfound |
| Proof checking with a proof-step table; "a sketch is reported as a sketch" | — | The verifier's LOG findings give reasons but no step tables. Possible depth effect on V-33–V-43 |
| Homonym reporting (ubiquitous language) | — | Done anyway (V-15, V-19, V-31) |
| "Independence is process independence … Say so in one line" | not stated | not stated |
| Verdicts VALIDATED / INVALID / PROVISIONAL, severity, coding, report length | — | Not applicable: the package's outcome scale governed |
| "Never treat a search miss as absence" | — | Respected (V-45) |

No compliance with the file is claimed for either stage.

**[R] For the delta verifier:**
- List the file and require it to be read in full.
- State that the commission's checks and outcome scale govern where the two differ, and that the Step 2 "settled home missed or qualification dropped" check applies to the delta items.
- The file holds no §8.196 content, so blindness is not affected.

## 5. Proposed verifier commission (NOT SENT; requires the Principal's authorisation)

**Mechanics:**
- **Recipient:** a fresh `kos-lane-reviewer` session (read-only). Its report is returned as text, written unchanged to `06-theory/manuscript/review/TRIAL-8196/DELTA-VERIFIER-REPORT.md` and fingerprinted.
- **Working directory:** `/tmp/claude-1891886374/delta-verifier-8196/`, created empty by the GE before sending. It is not the GE's scratch folder.
- **Model, optional [R]:** the agent definition runs on Opus. The Principal may choose Sonnet for some model diversity (still one family). **The Principal decides.**

> You are an independent verifier in a delta verification of TRIAL-8196, a trial of a research-register design for the KnowledgeOS manual-theory lane. You did not write the work you check, and you took no part in the trial. This is not a repeat of the trial: check only the items named below.
>
> **Read first, in full:** `…/03-methodology/REVIEWER-INSTRUCTIONS.md`. Where it differs from this commission, this commission's checks and outcomes govern. Its Step 2 check "an existing settled home missed or its qualification dropped; home misapplied or source narrowed" applies to every relation item below.
>
> **You may open only:**
> - the five sources S0731, S0733, S0734, S0735, S0736 (full paths as in the trial commission);
> - `…/06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md` (final state `dc3360b0d`);
> - `…/VERIFIER-REPORT.md` (V-01–V-45);
> - `…/INVENTORY.md`, read only for items I-S0731-20, -22, -23, I-S0733-38, -43, I-S0734-27, I-S0735-15;
> - `…/TRIAL-8196/BOOK-FROZEN-B/` with its `tmp/tools/book_search.py`;
> - `…/TRIAL-8196/SCHEMA-D1-D2.md`.
>
> **Open nothing else:** not the live book, not the trial report, not any record, log, plan or `00-access` file, not git history. Use only the working directory `/tmp/claude-1891886374/delta-verifier-8196/` for any scratch file. Your tool record will be audited.
>
> **Do not:** edit any file in the repository; settle disagreements for the Principal; write theory; reconcile differences. Do not set out to find an error, and do not set out to defend the Professor: test both positions.
>
> **Checks** (item numbers as in the GE's plan, §2, which is reproduced below):
> 1. **AC2:** B1r1. Do the boundary and the revised rationale hold against S0733 L1513–1965 read whole?
> 2. **AC3:** for each of the seven inventory items, is it now represented adequately (A1–A7)? The existence of an entry or edge is not proof. Give one outcome per item.
> 3. **AC4/AC5:** for each relation item B1–B17 and each new edge E151–E161 and E062r2, check SF against the source and CMP against the frozen copy. Check each withdrawal: was a true relation lost?
> 4. **AC5, V-02:** with the evidence bundle below, classify the matter as one of:
>    1. confirmed source-fidelity error;
>    2. confirmed comparison error;
>    3. difference of interpretation;
>    4. insufficient evidence to decide;
>    5. unresolved disagreement;
>    6. or say that none fits, and why.
>
>    State the counting reading you use. Say whether R-016's count to five corrects whatever error you find, given that L352 and L948 stand unchanged.
> 5. **AC6:** LOG on the new or revised deductions: RI-S0733-3r1 [Ded, under that premise], RI-S0734-20r1, RI-S0734-28r1, and any deduction you find in A1–A12. Give a step table for each. Do not extend LOG to all prose.
> 6. **Optional, only if the Principal includes it:** R-047 (read frozen §8.155 L1); R-040 and R-041 (frozen §8.193 L20, L37, L43).
>
> **For each check:** name its object; give one outcome (supported within the stated scope · unsupported by the presented evidence · reasoning or derivation invalid · contradicted by identified evidence · inconclusive · partially verified); give the scope and what was not checked. Number findings D-01, D-02, …. Begin your reply with "# DELTA-VERIFIER-REPORT". End with counts by check and outcome, one line on independence (process, not model), and every file opened and command run.

*(When sent, the commission will reproduce the plan's §2 tables and §3 bundle verbatim beneath it, with full paths in place of "…".)*

## 6. Criteria affected, and what evidence would close each

| AC | Current state | Evidence that would close it | Who decides |
|---|---|---|---|
| AC2 | provisional: B1r1 unverified | check 1 supported (or a finding the Professor answers) | Principal |
| AC3 | provisional: 7 dispositions tallied by the GE | check 2: each of A1–A7 supported; any not, a finding | Principal |
| AC4 | provisional: GE's comparison the only assessment | check 3, plus the reviewer-instruction home check on the relation items. [U] The GE's §8.196 comparison itself stays unverified; the commission does not ask the verifier to read §8.196 | Principal |
| AC5 | open: V-02 | check 4's classification and its view on R-016 | **The Principal decides** whether the result meets AC5 |
| AC6 | qualified: labelled deductions checked; new ones not | check 5 | Principal |

AC1, AC7 and AC8 are unaffected. AC7 will be rechecked mechanically after any further response: an append-only prefix.

**What happens after:**
- If a delta finding needs a Professor response, that needs the Principal's separate approval.
- The GE then updates the criterion evidence and the unresolved list in a new file, without changing the report.

## 7. Stop

**[R] Prepared, not acted on.** The following have not been done:
- no commission sent and no verifier or Professor session started;
- the working directory is not yet created;
- the trial entries, the report, the inventory and V-01–V-45 are unchanged;
- AC5 and the trial's outcome are not declared;
- the register has no authority;
- no Rulebook or canonical theory is changed;
- the hold on S0755–S0786 stands, and S0787 is closed.

**The Principal decides:**
1. whether to authorise the delta verification as proposed;
2. whether to include the optional R-040, R-041 and R-047 checks;
3. which model the verifier runs on;
4. afterwards, the Stage B decision.
