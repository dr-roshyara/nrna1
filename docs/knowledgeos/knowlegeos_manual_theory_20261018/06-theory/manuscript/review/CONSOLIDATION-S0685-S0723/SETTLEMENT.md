# Consolidation S0685–S0723: settlement

*2026-12-04. The Professor (session nrna1-e6). Rulebook v1.6, its first consolidation; v1.6 §10 (settlement verification) and §6.5 (change records). No planted-gap test; stage 2 on the working book in Parts, one verifier per Part, each Part committed only after its verifier's judgements were resolved. No source after S0723 was opened (§3).*

**Inputs:**
- Reports REPORT-A, -B, -C, -D, -D2, -E, -G, -H (`1c2386280`) and INTEGRATION-REPORT (`59b7d0e3c`, sha256 `835728b5…137c`), each with its sha256 file in this folder; verified independently by the Governance Engineer (GE-CHECK-BRIEFS.md § Reports received, `4c227874d`; Part A correction `954381de0`).
- The settlement proposal `SETTLEMENT-PROPOSAL.md` with `TRACEABILITY.tsv` (sha256 in `SHA256-SETTLEMENT-PROPOSAL.txt`).
- The stage-2 records `STAGE2-PART-1.md`, `STAGE2-PART-2.md` (Parts 2 and 3 merged) and `STAGE2-PART-4.md`, and the verifier reports `VERIFIER-REPORT-PART-1.md`, `-PART-1-V2.md`, `-PART-2.md`, `-PART-4.md`, with their commissions.
- The dispatch record `00-access/consolidations/S0685-S0723/DISPATCH-RECORD.md` (models, times and harness usage).

**The Principal's decisions (verbatim where the record holds the words):**
- 2026-12-04T13:49:20Z (record `d9e72d487`): "Q1 yes. Q2 option (ii). Q3 keep PROVISIONAL for CON-0183 and CON-0270, recording A's verdicts. Q4 mark [Int], keep PROVISIONAL. Q5 X-1 continues; reading resumes at S0724 under v1.7, once it is synchronised and activated."
- 14:35:17Z: Parts 2 and 3 of proposal §11 merged into one Part (relayed by the Governance Engineer).
- 14:48:21Z (record `77549a531`): one verifier per settlement Part, on Sonnet; what the verifier does not accept goes to the Principal with its exact fix; no second verifier.
- 15:33:04Z (record `5905e024f`): "Part 2: apply all of the verifier's exact fixes (its §8, items 1–10) in one batch; the two Ch. 10 lines are carried; for #12 the Professor may instead cite a supporting passage." The Part 4 go: "Part 4 may start now on its own files; map and register edits wait until Part 2 commits; commits stay in sequence." T13: "T13 (Ch. 9 and Part 4), and the held B-16 and C-10: option (c), carried unapplied, with the reason that the moves would shift cited lines."
- 16:17:56Z (record `892b2731e`): "Part 4: apply the verifier's exact fixes, items 1–9, in one batch; item 8 by option (b); item 10 record-only."

| Q | Answer | Applied |
|---|---|---|
| Q1 | dispositions approved as proposed, including the nine highs, the rejection of D2-12 (T22) and the stage-2 Parts | Parts 1, 2, 4 |
| Q2 | option (ii): Ch. 9's codes are reader codes, kept out of the measures §10 compares; the Ch. 9 findings still count as findings | §6 |
| Q3 | CON-0183 and CON-0270 stay PROVISIONAL; A's VALIDATED verdicts recorded | Part 1 (register reviewed cells) |
| Q4 | CON-0082 ("readable") and CON-0083 ("only by search") marked [Int] in their meanings; PROVISIONAL kept | Part 4 |
| Q5 | X-1 continues; reading resumes at S0724 under Rulebook v1.7, once it is synchronised and activated | §10 |

**Project-rule influence (D-T1):** none.

## 1. Applied (stage 2, working book)

Three Parts in sequence, one writer (the Professor), each with one verifier commissioned by the Governance Engineer and a string check the Governance Engineer wrote before the fixes. Every edit in place in the sections (no cited line moved), except where a record names an appended line. Changed sites carry "consolidation S0685–S0723" and their finding ID, or are named in their change-log rows.

| Part | Commit | Scope | Verifier (report commit) | Verifier's result | Resolved |
|---|---|---|---|---|---|
| 1 | `73b4d0415` | Ch. 9 §9.00–§9.09 (A); index L3–L19, L38–L43; 09.SUMMARY L1–L20; register (seven rows); map L141, L180, L431–L433 | first `a547dc555`; second `0c4fb54a5` | first: 44 edits, 41 faithful, 3 in part; second: #45–#58, 12 faithful, 2 in part | in part rows applied as revision 2; the GE's string check F1–F4 PASS |
| 2 (Parts 2 and 3 merged) | `4f1223e6b` | §9.10–§9.23 and chapter_09/TODO.md (B, C, E; N-01, N-02; routed A-03, A-04, A-12); index L20–L33, L45–L46; 09.SUMMARY L21–L45; register (41 cells in 20 rows); map L141 (by R3), L550, L567, L569, L570, L572 | `fd5375681` (Sonnet) | 82 rows: 74 faithful, 8 in part, 0 not faithful; VERIFY-FIRST 42 exist, 3 in part | the verifier's exact fixes in one batch (15:33:04Z); #78 as CSV-doubled quotes, the GE's test corrected; string check 16/16 PASS |
| 4 | `4d87879f7` | §8.188–§8.194 (D, D2, G, H; I-01–I-32), §8.173 L28, E-12 at §8.191; index L204–L207; 08.SUMMARY rows 14, 15 and block 15; TODO T8-12, T8-13; map L362–L366, L368, L552; passages 02.08 L261–L262, 05.04 L4, L66, L86, L91, L94, L97; register CON-0082, CON-0083; WINDOW-NOTES C194–C200 | `d010b8089` (Sonnet) | 0 not faithful; 5 in part (I-07, I-13, I-19, I-21, I-25); VERIFY-FIRST I-17 confirmed, faithful | items 1–9 in one batch, item 8 option (b), item 10 record-only (16:17:56Z); string check 15/15 PASS |

**The highs (nine), all applied:** I-01 (CON-0156 for a later, non-retroactive act, within its premises; Part 4), A-01, A-02 (Part 1), B-01, C-01, C-02, E-01, E-05, E-06 (Part 2).

**R3:** Part 1, 327 lines; Part 2, 259 concept lines, three edits by R3 (map L141, index L28, §9.19 L383); Part 4, 1,560 lines, seven edits by R3 (§8.189 L23, L28; §8.193 L56; §8.194 L63, L64; index L206, L207) and §8.189 L32 at item 8. Every output line dispositioned in its Part's record.

**Deviations named in the records (none changes a disposition):** Part 1, revision 2 for #54, #56; Part 2, #78 (the register's CSV quoting, STAGE2-PART-2 §7) and the verifier wording carried without markers at six lines (their 09.99 rows name them); Part 4, I-13's scope, I-14's citations kept (A7), I-21's one account, I-23's quotation made faithful, I-25's §9.19.8 L386, item 8's form "(§3.10) (CON-0098, provisional)" and §8.189 L32 by R3 (accepted by the Governance Engineer as within option (b), reported to the Principal).

## 2. No change, rejected, carried

- **Rejected:** D2-12 (T22: BOOK-OUTLINE L222's key is the rotation's nominal position, in the form of L212–L221); D F14, D F15, D F16, D2-01, D2-13, D2-14, D2-15, G-06 (T30, the integration's reasons).
- **No edit (history or fixed records):** 08.99 L318 (the I-01 correction recorded in row L324); C3-TERMS.tsv T09 column 4 (see §4).
- **Carried unapplied, T13 option (c):** the header-history moves in §9.10–§9.16 and §8.188–§8.194; B-16 (a references row for S0969 in §9.13); C-10 (three references rows in §9.17).
- **Kept by decision of the record:** C-15 (SEQ order of §9.10–§9.23; each forward use flagged).
- Everything else carried is in `review/CARRY-TO-S0724-ONWARD.md`.

## 3. Sources and access

- **No source after S0723 opened by the Professor.** The readers' and verifiers' own opens are as each report's "files opened" section states (SCOPE.md item 14: anchors in Ch. 9 to later allowed sources may be checked by their reader); this settlement does not re-verify them.
- **Not opened in the span:** S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722 and S0713's second file (not on the allowed list; each window record gives its reason); the files of `EXCLUDED-CORPUS.tsv` (S0694, S0697–S0700, S0704).
- **Verifier access disclosures:** the Part 2 verifier disclosed three denied listings or globs; the Part 4 verifier listed directories to resolve file names, which its commission forbade, and states no finding depends on it. Both reported to the Principal by the Governance Engineer.
- **The Professor's reads at stage 2:** the sources named in each Part's "Read" column (S0094, S0164, S0687, S0715, S0718, S0721, S0723 and others as listed), through `02-FILES.jsonl`; no excluded or unlisted source.

## 4. T52: the C3-TERMS correction

`C3-TERMS.tsv` is the Professor's preparation file for readers G and H, fixed with the review record. Its row T09, column 4, carries the misreading that I-01 corrected: that a normative reference changed by an act is not CON-0156's case. **The file is not edited.** The correct reading, as applied at §8.188 C1 and its restatements: a normative reference changed by a later, non-retroactive act is also CON-0156's case for the earlier determination, within its premises (the finding's record-relative time fixed; no act retroactive); the two acts are related by I-7's link, never an edit; "superseded" in CON-0156's sense names the changed world, not that link (§8.10 C2, homonym note). CON-0156's own case is an adoption decision (S0094 L75–81).

## 5. Checks (working book, after each Part)

- `register_home_check.py`: 254 rows with a section home, **0 flags**, 5 untagged; 278 concept rows, 14 fields each (csv).
- `mechanical_checks.py --files`: Part 2, 17 files, unresolved 12 (the same 12 pre-existing forms before and after); Part 4, 13 files, unresolved 1 (the same before and after); duplicate section numbers 0.
- `corpus_quote_check.py`: Part 2, §9.10–§9.23, 74 found, 0 not found; Part 4, 02.08 and 05.04, 19 found, 0 not found. *Limit:* Ch. 8's "(Snnnn Lx)" and "(Lnnn)" quotations are not parsed by the tool (D F16); the quotations Part 4 added were checked by hand.
- `close_source.py --position` (read-only, before this record): position S0723; next S0724; gate 25 of 25 since S0684, due. With this file the gate counts from S0723.

## 6. Settlement verification (v1.6 §10) and coding

- **Lower bound, as the integration measured it (proposal §8):** 4, or 5 with I-04, confirmed defects lie in text that a verifier of C194–C200 had judged faithful: C195 I-01 (in part), C196 I-17, C197 I-24, C200 I-12 (I-04 probable). C194, C198, C199: 0.
- **Stage-2 verification:** across the three Parts' verifiers, 0 edits not faithful; the in-part rows were resolved by the Principal's batch decisions (§1).
- **Q2 option (ii):** the integration's Ch. 9 codes are reader codes and are kept out of the measures §10 compares; Ch. 9's findings are counted as findings only.

## 7. K11: tokens

Harness usage as reported at each completion; the figures are as the harness gives them, not verified; the Professor's own session is not measured here.

| Run | Model (requested) | Tokens | Tool uses | Duration |
|---|---|---|---|---|
| Reader A | session default | 305,689 | 72 | 841 s |
| Reader B | session default | 342,226 | 73 | 858 s |
| Reader C | session default | 300,848 | 55 | 660 s |
| Reader D | session default | 122,439 | 77 | 840 s (one context compaction reported) |
| Reader D2 | Sonnet | 403,118 | 56 | 781 s |
| Reader E | session default | 307,793 | 57 | 839 s |
| Reader G | session default | 334,532 | 39 | 526 s |
| Reader H | session default | 237,654 | 44 | 585 s |
| **Readers** | | **2,354,299** | | |
| Integration | session default | 84,773 | 102 | 1,152 s (one context compaction reported) |
| Verifier Part 1, first | (GE's commission) | 97,998 | 61 | 828 s |
| Verifier Part 1, second | (GE's commission) | 249,766 | 45 | 502 s |
| Verifier Part 2 (merged) | Sonnet | 431,970 | 129 | 1,246 s |
| Verifier Part 4 | Sonnet | 317,940 | 122 | 1,040 s |
| **Verifiers** | | **1,097,674** | | |
| **Total measured** | | **3,536,746** | | |

*Sources:* DISPATCH-RECORD.md (readers and integration); the Governance Engineer's usage records (verifiers). Where a run reports a context compaction, the harness figure may not cover the whole run.

## 8. K5

- **Findings dispositioned:** 135 reviewer findings in 52 rows, plus N-01 and N-02 (proposal §0); every APPLY and APPLY-MODIFIED row applied; the six VERIFY-FIRST rows verified before editing (Part 1 13/13; Part 2 42 exist, 3 in part; Part 4 I-17 confirmed).
- **Qualifier tool (proposal §7):** 559 flags, 0 confirmed by any reader; every confirmed dropped qualifier found by hand; the tool parses only "**Cn." headers (18 of 23 Ch. 9 sections unparsed).
- **Model conformance:** D2 dispatched on Sonnet, the others on the session default; the two later verifiers on Sonnet; a dispatch record, not verified.
- **Concordance:** readers G (T01–T08) and H (T09–T18); I-01, the span's high, came from H.

## 9. Developments and the development agenda

**Developments:** the span's [Ded] results confirmed in substance, with two corrected at stage 2: I-01 (CON-0156's scope for act-caused changes) and I-17 (⪯_det a preorder on states, a partial order on the Det-sets).

**Agenda, for the Professor's synthesis and the Principal's priorities (proposal §9):**
1. T8-12, the ideal state: one concept or several (normative reference, complete description, K*), with T8-13 (a), (c) and the three senses of completeness.
2. CON-0156 for act-caused changes (I-01).
3. E1 and E2 routing into T9-15 (I-23).
4. ⪯_det on states (I-17).
5. The naming paradox, UnknownDimension(D) (I-32; E10 limit 1).
6. "Only by search" (CON-0083) and "readable" (CON-0082) as the book's readings (Q4).
7. L-mono's premise, a Req-meeting system over D (E-05).
8. §9.7 step 4's premise (A-01).
9. B1's lifting rule (B-01; F37).
10. The senses of "kernel candidate" (A-13, B-18).
11. T9-26, origin over R beyond AoT (b).

## 10. Carried; reading

`review/CARRY-TO-S0724-ONWARD.md`. **Q5:** X-1 continues; reading resumes at S0724 under Rulebook v1.7, once it is synchronised and activated. The handover is `06-theory/HANDOVER-S0724.md`.
