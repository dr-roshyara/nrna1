# Consolidation S0571–S0596: settlement proposal (for the Principal's review; nothing applied)

*2026-12-01. The Professor. On the Principal's instruction of 2026-12-01 ("prepare the settlement proposal for S0571–S0596"), with the integration report `06deaa0b9` accepted as the basis.*

**Inputs (sha256 in `06-theory/manuscript/review/CONSOLIDATION-S0571-S0596/`):** REPORT-A `31fc5abf1d62…`, REPORT-B `980c73fc309b…`, REPORT-C `6424c871cc48…`, REPORT-C2 `ff2d5889babd…`, REPORT-D `68df22b0df1d…`, REPORT-D2 `c30da7646af5…`, REPORT-G `16c50c5c5843…`, REPORT-H `d8ec270905be…`, INTEGRATION-REPORT `d313425057d8…`. Also the window records of C157–C161 and the Governance Engineer's record `03-methodology/PROPOSAL-EXTRACTION-EFFICIENCY-20261130.md` §15–§16.

**Line numbers** are the working book's. These equal the frozen copy's: `diff -rq` of the copy's manuscript, THEORY-MAP and CONCEPT-REGISTER against the working book gave no difference, at the start of drafting.

**How this proposal was made.** Three parts were drafted from the reviewer reports, the source text and the book. Each part re-read the cited book lines and source lines, and marks every item "checked" or "accepted on reviewer evidence". The Professor wrote this file: the scope summary, the coordination of overlaps, §3, §4, §5 and §6.

| File | Contents |
|---|---|
| `SP-PART-1.md` | Ch. 0–1 (A, B); G; H; concept verdicts; CON-0186; the three follow-up checks |
| `SP-PART-2.md` | §8.151–§8.153 (C, C2); INT-01; INT-02; block 11 for these sections |
| `SP-PART-3.md` | §8.154–§8.155 (D, D2); the four settlement-introduced defects (corrections, and evidence in its §3) |
| `TRACEABILITY.tsv` | one row per finding, or per partial finding: ID · severity · reviewer report reference · integration reference · source location · book location · disposition · proposal reference · R3 lines |

**Project-rule influence (D-T1):** none. No disposition rests on the project's CLAUDE.md, the methodology freeze, or the EP/EKS rules.

**Kept apart throughout:**
- confirmed corrections (§1 and the Parts' §1);
- rejected, downgraded and no-change items (§2 and the Parts' §2);
- open questions (§7);
- proposed method changes (§3.2 and §5.2–§5.4, proposals only);
- evidence limitations (§8).

## 0. Scope and counts

Dispositions in `TRACEABILITY.tsv` for the three Parts (173 rows; partial findings are split into rows such as F-09a/F-09b). Six more rows (part "main") hold the record items of §4: four APPLY, one NO-CHANGE, one OPEN.

| Disposition | Part 1 (Ch. 0–1, G, H) | Part 2 (§8.151–§8.153) | Part 3 (§8.154–§8.155) | Total |
|---|---|---|---|---|
| APPLY | 55 | 23 | 27 | 105 |
| APPLY-MODIFIED | 4 | 10 | 11 | 25 |
| DOWNGRADED-APPLY | 0 | 3 | 0 | 3 |
| REJECTED | 0 | 11 | 7 | 18 |
| NO-CHANGE | 7 | 2 | 3 | 12 |
| OPEN | 7 | 2 | 1 | 10 |

The Principal's named items, and where each is handled:

| Item | Where |
|---|---|
| Highs A-01, A-02, F-B01 | Part 1 §1 (A-02 needs a choice of remedy: §7 Q1) |
| High D-01 = D2-01 | Part 3 §1.1 |
| INT-01, INT-02 | Part 2 §1; INT-02 is coordinated in §1.2 below |
| INT-03, INT-04 and the other check-15 record gaps | §4 below |
| Confirmed Ch. 0–1 findings (A-01–A-25, F-B01–F-B19; F-B16 does not exist in REPORT-B) | Part 1 §1 |
| Follow-ups T1-52, §9.8, §9.12 I11 | Part 1 (resolved by search; §1.3 below) |
| CON-0186 resting on one reviewer | Part 1 §3 Q2; §7 Q2 below |

## 1. Confirmed corrections

### 1.1 Where they are

The corrections are in the Parts' §1. Each block gives the location, the current text quoted from the book, the proposed text, the evidence and reasoning, the R3 lines with their dispositions, and the change-log row needed. The four highs:

| ID | Location (summary) | Remedy (summary; full text in the Part) | Evidence |
|---|---|---|---|
| A-01 | 00.02 L9, 00.07 L33, §1.8 L29 (with the table at L66–76) | Attribute "zero formal" to GA, with its own unit, beside S0014's "≈2 formal"; otherwise drop "formal" (APPLY-MODIFIED) | integration §2, checked; Part 1 |
| A-02 | Register CON-0020 history; §1.6 L42 | The stated INVALID reason conflicts with §1.6 L42 and CON-0163. (a) cite the demonstration, (b) regrade under W11, or (c) another remedy: **Principal's choice, §7 Q1** | integration §2, checked; Part 1 |
| F-B01 | 01.14 L456–458 | Scope the "validity … exist" statement to §1.13.2-1's 0/144 and §8.28 C4 (APPLY-MODIFIED) | integration §2, checked; Part 1 |
| D-01 = D2-01 | §8.155 C1 (the S0589 mapping) | Re-home: S0589's means of expression to "no kind or field in D" (§8.148 C3); its value absence to "not attested" (§9.18 L69). The agreement level "in direction" is the Professor's addition: §7 Q9 | §8.148 L31, L35; S0589 L33; integration §2; Part 3 §1.1 |

### 1.2 Coordination of overlapping edits (decided here; it supersedes the Parts where they differ)

1. **08.SUMMARY L299 (block 11 preface).** Part 2 has INT-02 and C-11/F-03; Part 3 has D2-15. **One edit**, to the lineage sentence only. Proposed text, from "Lineage:" to the semicolon before "S0579":
   > "Lineage: one adviser line runs through S0572–S0573, S0575–S0576, S0578 (its reply) and S0581, continuing S0565–S0569. It is one voice where the record shows it (S0578's reply restating S0575–S0576; S0581 revising its "previous position") and elsewhere not shown independent, a presumption of shared lineage. S0574, a review in another format answering v0.2's notation, counts with S0572–S0573, where they agree, as one line. S0583 and S0586 are the estate's own non-authoritative classification effort, with S0552 and S0570 named as companions; S0571 and S0577 are placed with it by the book's readings (§8.151.2; §8.152.2);"

   The rest of L299 is unchanged.
   - Evidence: Part 2 (INT-02, C-11/F-03: §8.151.2 L43, L49; S0581 L1–9; S0578's restatement); Part 3 (D2-15: S0586 L6).
2. **08.SUMMARY L303–313 (bullets for §8.151–§8.153).** Part 2's texts govern, including its role marks, which are taken from each section header's role parenthesis. Part 3's generic role marks for L305, L306, L309, L312 and L313 (D-14 (c)) are **withdrawn for these lines**. Two of Part 3's edits survive, merged into Part 2's text: D-14 (a) "for measures outside D" at L306, and D-14 (b) "for meaning" at L312.
   - Part 2 has no new mark for L313 (§8.153 bullet 2, "counted once (C2)"). Part 3's "(C2, record)" is kept there, because §8.153 C2's header role is "record".
3. **08.SUMMARY L315 onward (bullets for §8.154–§8.155).** Part 3's texts govern.
4. **Index rows L166–L170 and THEORY-MAP L325–L329.** Each line takes the union of the edits proposed for it, as one edit per line:
   - index L166 and map L325: C-02/C-03, C-04, F-08 (Part 2);
   - L167 and L326: C-09, C-11/F-03, F-09a;
   - L168 and L327: C-15 (optional clause);
   - L169 and L328: D-05 title only, D-09, D-11, D2-14, D2-15;
   - L170 and L329: D-02, D-06, D-08, D-09, D-13, D2-04, D2-06.
5. **The gate count (D-13)** is deleted at §8.155 L3, index L170 and map L329. Map L505, the counts line, stays.
6. **Where a Part goes beyond the integration.** Each case is marked in the Part and listed in §7; none is applied silently:
   - C-09: the same edit also proposed at §8.152's C1 header and title (Part 2);
   - F-14: a new sentence in §8.153.2 (Part 2, Q4);
   - C-14: the removal-test result tagged "supporting, no sub-type";
   - A-03: 01.06 L46 added to R3 (Part 1);
   - A-02 under (b): the 01.06 L42 tag would change (Part 1);
   - D-17: re-homed to §8.120 C3 alone (Part 3);
   - D-12: window numbers replaced by section homes (Part 3);
   - D-01: the level "in direction";
   - D2-15: the S0571/S0577 placement moved into C1 (Part 3).

### 1.3 Follow-up checks (the integration's open R3 items), resolved by search on the working book (Part 1)

| Item | Finding | Disposition |
|---|---|---|
| T1-52 (A-16) | The Problem column states the source's senses of "standing" and agrees with the register; only the row's header carries the stale reason | NO-CHANGE to the column; the header takes A-16's tag change (01.02 L76) |
| §9.8 "S0129's principle is result 6" (F-B09) | §9.8 attributes only "History ≠ Reconstruction Guess" to S0129, which matches S0129 L102 | NO-CHANGE at §9.8; at 01.13 L81, name that principle instead of the ambiguous "S0129's principle" (with F-B09) |
| §9.12 I11 (F-B11) | It reads "actor–holder link undefined (defects 5, 7)" and holds no "single real holder" | NO-CHANGE |

## 2. Rejected, downgraded, no change

Each is listed with its reason in the Parts' §2: Part 1 §2 (L549–570), Part 2 §2 (L507–531), Part 3 §2 (L427–459). By ID:

- **Downgraded, high to normal, then applied (3):**
  - C-01: S0511's home is §8.139 C2, and no result rests on it.
  - C-15 = F-15: the divergence type is already settled at §8.143 C1 and §8.153 C1, and no result changes.
  - C-16 = F-01: the header's "in part" stays true.
- **Rejected whole (5):**
  - C-20: VALID-0 and "sort" are glossed.
  - C-21: house style.
  - F-04: the lineage sense is supported by §8.151.2.
  - F-11 (a)–(d): omissions in headers are information; (d) is consistent.
  - D2-05: misquotes S0590 L31, which says "stance".
- **Rejected in part (13 rows):**
  - F-05: the administration point (it is evidence).
  - F-09: the "in part" half ("mapped" claims no agreement).
  - F-16: the "for every X" point.
  - F-17: the retag to "application".
  - D-09: "schema not read", "for S0590's table" and the §8.143 conditional (not overstated).
  - D-13: the status-line part (house style).
  - D-15 (c): an [Int] lineage reading is not a source report.
  - D2-06: the evidence-entry part.
  - D2-17: the hidden-premise part.
  - D2-18: "right for unequal totals" and "in direction" on S0596's typing (omissions, not drops).
  - D2-21: the administrative W-items.
- **No change (12 rows):**
  - the three follow-ups (§1.3);
  - G's ambiguous uses;
  - §8.148 L39;
  - the Th1 drift beyond §8.130 L81;
  - the concepts where only the reviewed column changes;
  - map L329 "unclear" (stays true);
  - D-05's index and map (they state no agreement);
  - the other R3 lines marked "stays true" in the integration §4.
- **Not a finding (integration §5):** B's "§1.13.1 C1" at 01.99 L25 is a history row.

## 3. Settlement-introduced defects in §8.155, and a proportionate check (input for Rulebook v1.5)

### 3.1 Evidence (facts only; detail in Part 3 §3)

- **The four defects and their corrections:**
  - D-01 (W1-03): a home misapplied, the "kept from" inversion.
  - D-02 (W2-09): the qualification of §1.13.2-2/-3 dropped.
  - D-06 (W2-01): §2.7's "Int … not verified" mark and decoding caveat dropped.
  - D-16 (W2-02): S0592 L28 misstated.

  The corrections are in Part 3 §1.
- **Common facts (Part 3 §3.1):**
  - All four entered through correction text that the window reviewer proposed and the settlement accepted. In D-01 the settlement sentence inverted the reviewer's pointer.
  - In three of the four, the newly cited home or source line is not on the settlement's list of homes read. In the fourth (§2.7 L19) the home was read, but its label was not carried.
  - R3 at the window checks only inbound citations of the section, never the outbound citations a settlement edit adds.
  - `window_checks.py` resolves references and quotations; it does not judge whether a home says what is attributed to it.
  - All four were found by both consolidation reviewers, D and D2.
- **Base rate (Part 3 §3.2, approximate):** 51 of the 100 settlement items in C157–C161 introduced or changed a book citation or home. In C161, 4 of its 16 such items carry a confirmed defect.
- **Not established for C157–C160.** The reviewers' S/D field marks about 42 of the confirmed §8.151–§8.155 findings as lying in settlement-written text, against about 18 in draft text. Only the four above are confirmed by the integration as *introduced* by a settlement edit (§12). The S/D field is not reliable enough to raise that count: D2 marked every finding S by default (§6 E-4), and without git history the draft text is unavailable.

### 3.2 Proposal (input only; not adopted, not applied)

A **settlement-edit check**, sized to the edits that add or change an outbound citation, which is about half of the settlement items:

1. **Read before citing.** For every settlement item that adds or re-homes a citation, the settlement records, against the item, the cited home's or source's line as read at the edit. One quoted phrase is enough. An item with no recorded read is not accepted. This targets D-01, D-02 and D-16.
2. **Carry the home's own qualification.** When the cited home carries a qualifier or a label (Int, Hyp, "in part", "on condition", "not verified"), the settlement text carries it, or says why it does not apply. This targets D-02 and D-06. It is the qualifier rule (K12) applied to the home instead of the header.
3. **Outbound R3.** The window's R3 step adds one line per new outbound citation: "home says X; the new text says Y; consistent / not". This is about 3 lines per window at C161's rate (16 items over 28), and is done by hand.
4. **Reviewer-wording caution.** A reviewer's proposed correction text is a proposal, not a quotation. The settlement checks it against the home like any draft text. All four defects were adopted from reviewer wording.
5. **Not proposed:** a second step-2 review of every settlement. That would cost about one more reviewer per window for a defect rate measured on one window. The four defects were caught at the consolidation, which is the existing safeguard.

**What would show it works:** at the next consolidation, the count of confirmed defects introduced by a settlement edit, among settlement items that add a citation. The comparison is C161's 4 of 16. One span is not enough to decide.

**Limitations:** the evidence comes from one window, C161, and the base rate is a reading of one-line dispositions. Whether C157–C160 had such defects is unknown (D-03, D-11 and D-17 have no established origin).

## 4. K8 and record corrections (check 15 and other confirmed record defects)

*The five sequencing deviations (C157–C161) stay recorded as deviations. Nothing below reclassifies any of them as compliant; the corrections make the records say what the stamps support, and no more. Window records are corrected by a dated annotation under the existing line (ES-004.3: history is annotated, not rewritten); the original wording stays readable.*

### 4.1 C157: deviation label and effect (integration §13, check 15, C157)

- **Location:** `review/C157-S0571-S0574/WINDOW-NOTES.md` L6 (the "Order of work" item); no "Order of work against K8" item exists, unlike C158 L14, C159 L14, C160 L14, C161 L13.
- **Current text (L6):** "**Order of work:** step-1 dispatched at once (blind); the Professor read the four sources, closed them, ran the earlier-use search and made his notes. **The step-1 inventory arrived before the draft was written** (it was saved first, sha256 in SHA256-STEP1.txt); the draft follows the Professor's notes made before its arrival, and nothing in the draft was taken from the inventory. Disclosed so the reviewer can judge the independence of step 2."
- **Proposed addition (new item after L6, dated):** "- **Order of work against K8 (consolidation S0571–S0596, settlement 2026-12-01; integration check 15):** a deviation. Step 1 was dispatched before the sources were read (17:52:09Z, reading 17:51:57Z–17:53:20Z), and the inventory arrived (17:55:11Z) inside the drafting interval (last close 17:53:20Z to the first CHECK-REPORT 17:57:34Z), before the draft was written or committed. K8's order is read, draft and commit, then dispatch. **Effect:** the draft's independence from the inventory rests on the Professor's statement only (W-20); no draft stamp exists, and the record cannot establish what the draft took from the inventory. The step-2 comparison of this window is therefore not independent evidence for §8.151. Remedy at the time: none; §8.151 was reviewed whole at this consolidation by two blind reviewers (C, C2), who did not use the inventory."
- **Evidence:** STAGE-EVENTS.tsv (C157), rows step1 dispatch, reading, inventory, check; SETTLEMENT W-20 ("The independence claim rests on the Professor's statement only"); integration §13 C157 row ("Not labelled as a K8 deviation, and its effect is not stated").
- **R3:** C157 SETTLEMENT W-20 (stays true; the new item cites it); HANDOVER-S0597.md's list of deviations (check: it names C157 as a deviation, wording consistent); 08.99 row for §8.151 (no process claim; not affected).

### 4.2 C159: missing draft/inventory stamp (INT-04)

- **Location:** `review/C159-S0578-S0582/WINDOW-NOTES.md` L6 and STAGE-EVENTS.tsv row "inventory received and saved (draft already written)" (18:06:52Z).
- **Current text (L6):** "**Order of work:** step 1 dispatched before reading; the draft was written **before** the step-1 inventory arrived (it arrived while the rows and checks were being made)."
- **Proposed annotation (dated, under L6):** "*(consolidation S0571–S0596, INT-04:)* no machine stamp supports this order. The first CHECK-REPORT (18:07:05Z) is 13 s after the inventory was saved (18:06:52Z), and the reading stamps are batched (W-14). "Draft already written" in STAGE-EVENTS is the Professor's statement, entered by hand. The order is stated, not shown."
- **STAGE-EVENTS.tsv:** append, never edit, one row: `settle-cons	annotation: the "draft already written" of 18:06:52Z is unstamped (INT-04); no draft event exists	<time of stage 2>`.
- **Evidence:** STAGE-EVENTS (C159); integration §13 C159 row.
- **R3:** C159 L14 (the K8 deviation: stays true); SETTLEMENT W-14 (stays true); HANDOVER-S0597 (check its C159 wording; if it says the draft preceded the inventory as a fact, the same annotation).

### 4.3 C161: contradictory notes (INT-03)

- **Location:** `review/C161-S0587-S0596/WINDOW-NOTES.md` L13 against L6 and STAGE-EVENTS.
- **Current text (L13):** "**Order of work against K8 (W2-13; the Principal, 2026-12-01):** the draft was written before step 1 was dispatched, but committed after dispatch (`d6c37280f`); K8's order is read, draft and commit, then dispatch. Recorded as a deviation."
- **What the stamps say:** last close 18:16:33Z; step 1 dispatched 18:16:50Z (17 s later); draft event 18:18:51Z (hand-entered); W1 inventory 18:19:00Z (9 s after the draft event); W2 18:19:11Z. L6 ("The draft was written and checked before either inventory arrived") is consistent with the stamps; L13's "written before step 1 was dispatched" is not.
- **Proposed annotation (dated, under L13):** "*(consolidation S0571–S0596, INT-03, correction:)* "written before step 1 was dispatched" is wrong against the stamps: the draft event (18:18:51Z) is after the dispatch (18:16:50Z). The supportable statement is L6's: written after dispatch and before either inventory arrived, by a 9 s margin on a hand-entered stamp. The deviation stands, and is larger than L13 stated: the draft was neither written nor committed before dispatch."
- **Evidence:** STAGE-EVENTS (C161); integration §13 C161 row.
- **R3:** C161 L6 (stays true; add "(margin 9 s, hand-entered stamp)"); SETTLEMENT W2-13 (stays true); HANDOVER-S0597 (check the C161 sentence).

### 4.4 C160: primed-items list incomplete ("all three K4", D2-16)

- **Location:** `review/C160-S0583-S0586/WINDOW-NOTES.md` L6 (the list "Items in §8.154 that the inventory also lists, and that may have been primed by it: …").
- **Current text (the list):** "the census's count slips (L8, L9, L54, L73, L250, L315), the four-not-five K4 refutations, the ratio-scale and continuity overstatements of S0585, the emptiness of S0585's weaker inverse claim, logic in both core and regime, and the S0581/S0585 time order."
- **Proposed annotation (dated, under L6):** "*(consolidation S0571–S0596, check 15 and D2-16:)* the list is incomplete. Inventory A (L163) also has "T-1 field 6: 'all three K4' against four documents listed", which inventory B has too; §8.154 carries it among the slips (§8.154 L49, W-15), and it is wrong against S0586 L42, which lists three documents, all K4. Whether the item came from inventory A, from the draft's own reading, or from W-15 cannot be determined from the record (integration §12). Its correction is D2-16."
- **Evidence:** inventory A L163 (read at C160, quoted now by grep); S0586 L42 (integration §2, D2-16, checked by the integration); integration §13 C160 row; §12.
- **R3:** §8.154 L49 (the D2-16 text correction, Part 3); C160 SETTLEMENT W-15 (annotate: the slip list it extended carries a non-slip; Part 3); the inventory-B sha256 (verified by the integration, unaffected).
- **Not changed:** the C160 statements that inventory B was commissioned after the draft commit and saved unopened remain the Professor's statements; the integration could not establish them without git history (§13). They are kept as statements, not upgraded.

### 4.5 C158: no correction

Recorded with its effect; a machine stamp (CHECK-REPORT 18:02:18Z before the inventory at 18:02:40Z) supports the draft preceding the inventory (integration §13). The deviation (not committed before dispatch) stays recorded. No change.

### 4.6 Other confirmed record defects (cross-references; the text is in the Parts)

| ID | Record | Disposition | Where |
|---|---|---|---|
| C-17 | 08.99 L249 lacks W-09, W-15, W-16, W-17, W-21 | APPLY | Part 2 |
| D-20 | §8.154: "seven documents" count (S0586 L58–59) | APPLY-MODIFIED | Part 3 |
| D-23 | THEORY-MAP L504 stale beside L505 | APPLY (mark superseded) | Part 3 |
| D-24 | 08.99 L254 against L255 (slug) | APPLY | Part 3 |
| D2-21 | C161 SETTLEMENT markers (W2-03 missing at C3; W2-12 listed at C1 without marker) | APPLY-MODIFIED | Part 3 |
| D-13 | the gate count "25 of 25" in §8.155 L3, index L170, map L329 (barred by HANDOVER §2) | APPLY-MODIFIED | Part 3 |
| WORKING-INSTRUCTIONS header | "Updated 2026-11-29" while holding 2026-12-01 rows (D, H; integration §15, "noticed, not resolved") | **OPEN, not a book defect**: the file belongs to the methodology, which the Principal's instruction bars from change here. Recorded for the Principal / Governance Engineer. | — |

## 5. Qualifier check (K12, Part A): proposed improvements (proposal only; nothing changed)

*Evidence first (5.1), then the proposal (5.2–5.4). The tool, `window_checks.py`, the reviewer instructions and the methodology are unchanged. Any change needs the Principal's approval and is measured as in 5.4.*

### 5.1 Evidence (from the reports and the integration §8)

| Reviewer (model) | Flags disposed | Confirmed by the reviewer | Rate (false alarms) |
|---|---|---|---|
| C (opus) | 47 | 1 | 46/47 |
| C2 (sonnet) | 35 by its table (its text says 33 / 9 / 24) | 7 | 28/35 |
| D (opus) | 12 | 3 | 9/12 |
| D2 (sonnet) | 12 | 4 | 8/12 |
| A, B | 0 (no claim parsed in Ch. 0–1) | — | not measurable |
| H | 96 on §8.144–§8.147, none on its task lines | — | not disposed |
| **Integrated, unique** | **59** | **4** | **55/59 (93%)** |

Four flags confirmed after integration: §8.152 C1 R at 08.152:54 ("conditionally", C-08); §8.154 C1 H (D-04); §8.154 C1 R at index L169 and at map L328 ("in part", D-09).

**False-alarm causes, from the reviewers' dispositions** (REPORT-C §6 L119–151; REPORT-C2 §6 L108–130; REPORT-D §4 L107–117; REPORT-D2 §6 L125–135). Counts are approximate (several rows carry more than one flag):

| Cause | Kinds | Examples | Share (approx.) |
|---|---|---|---|
| F1 pointer or inheritance: the citing line says "as §X Cn" or "the corrections, as §X Cn", so it carries the qualifier by reference | R, C | C: 08.153:56, 08.154:48, 08.153:47; C2 L114, L120 | ~15 |
| F2 homonym or another part of the claim cited (the line uses the claim for a different sense or for an unqualified segment) | C, R | C: 08.152:76, 08.153:57, 08.152:45; C2 L111, L116, L121 | ~14 |
| F3 segment not restated: two shared content words matched a restatement that covers a different segment | R | C: index:167, map:326, map:325, map:327; C2 L119, L128; D2 L134–135 | ~10 |
| F4 the key sits inside a quoted source phrase ("only on a ratio scale"), not a book qualifier | H, R | D L110–111; D2 L128; C L128 | ~4 |
| F5 the verdict paraphrases or the body carries the qualifier (H flags on body text the tool does not read as verdict) | H | C L119–121, L129–130, L136, L143, L149; C2 L108–109, L112, L117, L124, L127 | ~12 |
| F6 V flags: the header omits an item the body scopes ("information" by design, but counted as a flag) | V | C L134, L137, L141, L144; D L107, L114–115; D2 L125, L132–133 | ~9 |
| F7 omission, not overstatement: the restatement leaves the qualified agreement out and claims nothing unqualified | R | D L112–113, L116–117; D2 L134 | ~5 |

**Misses (drops found by hand that the tool did not flag; integration §8):** F-08 (index, map, title, block 11); §8.154's title "agreed"; D-11 ("in part", side A); D-08 ("unclear"); D2-04 ("within T10-11"); D2-14 (kernel-only scope); D-14 (two drops in block 11); F-09 (map "in form"); D-09 (dropped [Int] labels); H-06–H-09, H-11 (block 10); A-19, A-20, F-B17, F-B18 (Ch. 0–1); INT-02 (a lineage drop in block 11); and, from S0528–S0570, the index row L159 (the Governance Engineer). **Miss causes:** M1 Ch. 0–1 heads (`**1.14.1-4.`) not parsed; M2 summary-block bullets that do not name the section, and title lines (L1), not read; M3 qualifiers outside the key list (scope phrases: "within T10-11", "of the kernel corpus", "unclear", "for S0590's table"); M4 truth-label drops ([Int], [Hyp]) not checked; M5 lineage qualifiers ("not shown independent", "one line where it agrees") read only as "not shown", and paraphrased in summaries.

### 5.2 Proposed changes, by reliability

**(a) Can be automated reliably (lexical or structural, testable on a synthetic book):**
1. **Coverage, M1:** parse every claim-head form the book uses (`**Cn.`, `**1.1n.n-k.`, `**T1-nn`-style rows if they carry a qualifier), with a test per form.
2. **Coverage, M2:** read each section's title line (L1) and the summary-block bullets mapped to the section by the block's own heading or bullet order (`08.SUMMARY` block N ↔ sections listed in its preface), not only lines that name "§X".
3. **Coverage, M4:** a label check: a header segment labelled [Int]/[Hyp]/Int step restated without the label in an index row, map line, title or block bullet (flag kind L).
4. **F1 suppression:** do not flag a citing line whose citation is in pointer form ("as §X Cn", "§X Cn's …", "(§X Cn)" with no restated predicate); list such lines as "pointer" in an information table, not as flags.
5. **F4 suppression:** ignore keys inside quotation marks or inside a quoted-source span ("…" (Snnnn Lnn)).
6. **F6 separation:** report V items in a separate information table, never in the flag count.

**(b) Can be automated only as a ranking aid (heuristic; needs measurement before trust):**
7. **F3:** require overlap with the segment's distinctive words (e.g. three shared content words, or words not shared with the claim's other segments) before an R flag; rank, do not suppress.
8. **F2:** mark citations whose surrounding words match the claim's homonym note (CON-0260-type notes) as "homonym?" rather than C.
9. **M3:** an extended key list (scope phrases: "within", "of the … corpus", "unclear", "for <named table/field>") behind a switch, reported in a separate table until its false-alarm rate is measured.

**(c) Must stay a manual reviewer step (the tool cannot judge it):**
- Part B, the claim's body against its header and its homes (meaning, not words).
- F5 and F7: whether a paraphrase keeps the scope, and whether an omission overstates.
- M5: lineage qualifiers and their paraphrases.
- **The hand check of every index row, map line, title line and summary-block bullet in scope stays mandatory whatever the tool reports**, including a tool result of 0 flags. A tool result never closes a check.

### 5.3 What the false-alarm rate does and does not show

- A 93% false-alarm rate is a cost to the reviewers (59 unique flags, 106 dispositions for 4 confirmations), not a safety failure: every flag was disposed.
- The safety risk is recall, not precision. 4 confirmed flags against about 25 hand-found drops in the same sections is a recall of roughly 15–20% (integration §8; approximate, because a hand-found drop can span several lines). Reducing false alarms must not be bought with lower recall.
- The reviewer counts disagree with the integration (C2 confirmed 7, D2 4, while the integration confirmed 4 unique overall). So a reviewer's "confirmed" disposition is itself noisy, and measurement should use the integrated disposition.

### 5.4 How to measure without weakening the manual safeguard

1. **A frozen labelled set:** the 59 unique flags of §8.151–§8.155 with the integration's dispositions (§8), plus the list of hand-found drops above as the recall set, all on the frozen copy `BOOK-UNDER-REVIEW` (01ca8f464). Kept with the tool's tests and never edited after.
2. **Report per kind (H, R, C, L) precision and recall on the frozen set** for every tool version. A change is acceptable only if recall on the hand-found set does not fall, and the per-kind precision is shown.
3. **Order in the reviewer step (proposal for the Principal):** the reviewer does the hand check of restatements before reading the tool output, then disposes of the flags, and records which drops the tool also found. This keeps the hand check independent of the tool, and gives a recall measure at every consolidation.
4. **A planted-gap probe, where the Governance Engineer runs one:** one planted qualifier drop in a restatement the tool covers and one it does not, to show the tool's limits stay visible.
5. **No count from the tool enters a gate.** QC stays an information line in `window_checks.py`, not a pass/fail control, until the Principal decides otherwise on measured evidence.

## 6. P-3 and L-3 (b): evidence added (not restated)

**Recorded already, cited, not restated:** the Governance Engineer's record, `03-methodology/PROPOSAL-EXTRACTION-EFFICIENCY-20261130.md` §15 (pilot C152–C156) and §16 (P-3, fresh session C157–C161, including the consolidation evidence paragraph: 68 residual findings, 5.5 per 1,000 lines, the class counts, and the four settlement-introduced defects); and the paired-review table of `INTEGRATION-REPORT.md` §3 (21 both / 27 first only / 20 second only).

**Evidence not in those records, with limitations:**

| # | Evidence | Source | Limitation |
|---|---|---|---|
| E-1 | **Severity calibration across the pair:** three high ratings were lowered to normal by the integration: two from the first reviewer (C-01, C-15) and one from the second (F-01). One high (D-01 = D2-01) was raised by both members independently and confirmed. | integration §2, §3 | One span; the integration is one reviewer on the first reviewer's model family. |
| E-2 | **The two models disposed of the qualifier flags differently:** the sonnet reviewers confirmed 7 of 35 (C2) and 4 of 12 (D2); the opus reviewers 1 of 47 (C) and 3 of 12 (D). After integration, 4 unique flags stand. The second model's confirmations include more that the integration rejected. | §5.1 above; integration §8 | Small numbers; the flags differ in part between the pair members; the integration's model is the first reviewer's. |
| E-3 | **Rejections by reviewer:** C 2 (C-20, C-21); C2 2 whole (F-04, F-11) plus parts of F-05, F-09, F-16, F-17; D none whole (parts of D-09, D-13, D-15); D2 1 whole (D2-05, a misquotation of S0590 L31) plus parts of D2-06, D2-17, D2-18, D2-21. | integration §2 | Partial rejections counted by item, not weighted. |
| E-4 | **Field accuracy of the second model:** D2 marked all its findings as settlement text by default (two corrected to draft); C2 had F-12 and F-13 S/D swapped and an internal count inconsistency (33/9/24 against its table's 35/7/28). The first reviewers had one field correction (C-15 S/D) between them. | integration §8, §12 | Record fields, not findings; no effect on any correction. |
| E-5 | **Where the residual defects arose:** of the four settlement-introduced defects (§8.155), all came from window-settlement re-homings answering a window finding, none from drafting. (Base rate in Part 3, §3.) | integration §2, §12; Part 3 §3 | One window (C161); the base rate of re-homing edits is small. |

**Reading (Int, not a recommendation):** E-1 and E-3 are consistent with the integration acting as a real filter on both pair members; E-2 and E-4 suggest the second model is useful for recall (20 second-only confirmed findings) but needs the integration for calibration. None of this changes the Governance Engineer's verdict or adds a recommendation for Rulebook v1.5; it is offered as evidence only.

## 7. Open questions (for the Principal; not dispositions)

1. **A-02 (CON-0020).** Choose the remedy.
   - (a) Cite the demonstration. Not available: no reviewer and no search found a source showing that re-analysis or staleness lowers standing.
   - (b) Regrade to PROVISIONAL under W11. Recommended in Part 1.
   - (c) Another remedy.

   Caution: W11 also says "refuted readings stay INVALID". The 2026-10-19 register entry calls the clause "refuted" but cites no source. Part 1 reads it as unsupported, not as refuted. If the Principal reads it as a recorded refutation, (b) does not apply. Under (b), the tag at 01.06 L42 changes too.
2. **CON-0186 rests on one reviewer (A).**
   - (a) Apply VALIDATED (as a target), recording "one reviewer (A)" in the basis and reviewed columns. Recommended in Part 1: REVIEWER-INSTRUCTIONS L121–125 allow one reviewer's verdict, and the scope is narrow.
   - (b) Hold at PROVISIONAL until the next Ch. 1 rotation.
   - (c) A short second check now, on S0028 L32, L39 and L149 only.
3. **Role criteria (C-14).** There is no sub-type for a [Ded] result about D, or about a source's own table. The question is for Rulebook v1.5; meanwhile the result is tagged "supporting (no sub-type fits)".
4. **Per-source form risk (C2; integration §10).** Cross-source contradictions are left to "Across". This is input to v1.5; no correction is proposed.
5. **Index rows and status lines (D-13, rest).** May they carry review designations (a second blind inventory, W1/W2, W-ranges)? HANDOVER-S0571 bars only gate counts and pilot labels.
6. **D-12.** Replace "windows C35 and C38" with section homes (§8.28; §8.31), as proposed, or move them verbatim into C2?
7. **D-15 (a).** The application tag for S0585's tiered recommendations: apply it ("accepted, arguable"), or leave it for the role-criteria review?
8. **F-14.** Keep the proposed sentence at §8.153.2, which gives C3's new citation its reconstruction, or drop it and cite S0580 L154–157 directly?
9. **D-01 level.** The proposal maps S0589's split "in direction" with the book's no-field / "not attested" distinction. The integration gave no level.
10. **S0526's home (C-01).** §8.143 C1 was not re-read for the non-redundant test. If the test is homed elsewhere in §8.143, the pointer becomes "(§8.143)" with no claim number.
11. **H's CON-0221 count, 40 against 43.** Unreconciled. Recount at the §8.15 rotation; H's 20/20 sample is unaffected. H's observation that the register row is wider than §8.15's "M4 only" is carried to the same rotation.
12. **Carried, outside this span** (one line each; none confirmed as a finding of this span):
    - 09.00 row 9.15 (L1–L8 against L1–L11);
    - §6.04 L41 ("independent exercise");
    - §9.13 L35;
    - THEORY-MAP L324 ("one voice");
    - §8.145 C3's unscoped "unlinked corpus" (D2-14).

    Part 1 recommends applying BOOK-OUTLINE L31 (§1.7's "unless") with A-13, as a pure restatement.
13. **WORKING-INSTRUCTIONS-IN-FORCE header.** It says "Updated 2026-11-29" but holds rows dated 2026-12-01. It is a methodology file, outside this settlement; for the Governance Engineer.
14. **The method proposals of §3.2 and §5.2–§5.4.** These are for Rulebook v1.5 or a separate decision. None is adopted here.

## 8. Evidence limitations

- **Accepted on reviewer evidence, not re-read.** Each Part marks such items "acc." in its blocks and lists them in its §4 or §5. In the integration, these are A-05–A-09, A-11, A-14–A-18, A-21–A-25, and F-B06, F-B09, F-B11, F-B12, F-B14, F-B15, F-B17 and F-B18. Concept verdicts not re-checked: integration §7.
- **Proposed texts written from partial reads.** Seven items must have their line read in full before they are applied (Part 1 §3 Q7):
  - A-22: the F1 gloss;
  - A-24: 00.03 L81 and 01.06 L51;
  - A-14: the head of 1.12-1;
  - A-13: §9.20 L137;
  - F-B15: §9.3;
  - H-12: the insertion point;
  - A-16: the ten CON-0018 lines.
- **F-B02's R3 lines were read by no one:** §2.8.8 L260, L282; §0.7 L28; §8.113 L16, L60; §1.14 L431. They are to be read when F-B02 is applied (Part 1 §3 Q5).
- **Not read whole at the consolidation:**
  - C did not read S0574, S0579, S0580, S0582 or S0189 whole.
  - C2 read cited lines only.
  - D read S0581 in part.
  - The integration verified only some of the homes the reviewers listed as unverified (§15).
- **No git history was used.** Draft texts, commit order and the C160 statements (inventory B commissioned after the draft commit, and saved unopened) remain the Professor's statements (§4.4).
- **Counts are approximate.** This applies to the false-alarm causes (§5.1), the settlement-edit base rate (§3.1), and the S/D origin counts.
- **One span; same model family.** The integration reviewer is of the author's model family. The paired reviews show process independence, not model independence, except for C2 and D2.

## 9. Traceability

`TRACEABILITY.tsv` (this folder) has one row per finding or partial finding. Its columns are: part, ID, severity, reviewer report reference, integration reference, source location, book location, disposition, proposal reference and R3 lines.
- Every ID in the integration §2 tables for A, B, C, C2, D, D2, G and H appears in it.
- INT-01 and INT-02 are in Part 2's rows.
- INT-03, INT-04 and the other check-15 record items are rows with part "main" (§4 of this file).
- The per-part files `TRACE-PART-1.tsv`, `TRACE-PART-2.tsv` and `TRACE-PART-3.tsv` are the sources of the merged table.

**Stop.** Nothing is applied to the book. The consolidation is not settled, the tool and `window_checks.py` are unchanged, and no rulebook or instruction change is made. Stage 2 follows only on the Principal's approval, with the answers to §7.
