C118 REVIEW REPORT

Window reviewer W (Opus), transition review, step 2 of §8.112 (draft) and its index row. Independence here means process independence: I wrote neither the draft nor the briefs. It is not personal independence.

**Correction to my own step 1.** I reported S0429 as 3,375 lines (the Read tool's count). That was wrong. `wc -l` gives 3374, and `tail -c` shows the file ends with `\n`. The Read tool shows an empty line after the final newline. The brief's 3,374 and §8.112's "3,374" are correct.

## Findings

| W-nn | Severity | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C1, Validity and Context rows: "D's validity is a grant's period (I3)"; "per-claim validity conditions: **no field**"; §8.112.1 "scope and a validity period exist for grants and evidence"; §8.112.5 "a claim … carries no scope of its own in D" | I3 is "the **validity of c as set by the act**" (§9.12 L21), not a grant's period; a grant's period is I4. The adoption kind has the fields "item, scope, act time, validity" (§9.13 L30), and current-authority reads "t in y's validity ∧ covers(scope(y), x)" (§9.13 L129). So each adoption of a claim carries a validity period and a scope, and CE* reads both. §0.1 L26–28 lists four senses of "valid" and makes "current" (standing ∧ t in validity) and "well-founded" the core pair. S0429's "inference remains warranted" (L1968) is nearest to well-founded. Ch. 2 §2.8.4a L114 names canon scope as a dimension of a claim. RESEARCH-PURPOSE's central question ("which knowledge is valid") uses the word. | Restate. Validity: the homonym holds only **in part**. S0429's validity spans §0.1's currency sense (the adoption's validity, I3) and its well-founded sense (g1's class). Context: **in part**, through the adoption's scope read via covers (covers itself undefined, I10) and canon scope. Two of the ten ValidityContext dimensions (temporal scope, system scope) have counterparts; the other conditions (constraints, model assumptions, method, purpose of the claim) have **no field**. Repair §8.112.1 item 1 and the §8.112.5 answer to match. | §8.112 L12, L19, L33, L34, L40, L95; 08.00-index L127; 08.99 L158 (section only) |
| W-02 | high | N | C1 and §8.112.5: Ch. 2 §2.8.6 named as "the book's own admission test for a dimension"; "Whether a claim needs a condition field is an application question" | §2.8.6 L128 says the scope-dimension test is "for dimensions of a rule's scope; distinct from Ch. 3 §3.2's **meta-model dimension test**, for dimensions of a knowledge item". Ch. 3 §3.2 L11 says the same. Under D-05 (2026-11-28), a field of the record is tested by P-field (§9.22 L67, L164). Under deliverable 1 option (ii), a per-claim condition field read by CE* would be a primitive (kernel) question. Calling it "an application question" settles the boundary test without running it. | Name P-field (D-05) for a field of the record, and Ch. 3 §3.2 for a dimension of a knowledge item. Keep §2.8.6 only for conditions read as a rule's scope. Replace "an application question" with "a boundary question, open". The three tests (necessary; kernel must provide; application could) apply. | §8.112 L40, L95 |
| W-03 | high | N | C3: "ELIGIBILITY … **stays** a candidate's self-report"; "*agreement with CON-0127*"; the title and index row "no longer asks for PASS" | S0381 offered "ELIGIBLE / NOT ELIGIBLE / UNDETERMINED" (S0381 L114, L215). S0428 drops UNDETERMINED (L45). §8.97 C3 records the estate's own rule that eligibility "cannot exceed independence" (S0375 L84). A binary ELIGIBLE therefore puts back the positive value the INDEPENDENCE line removed. | Record this as a change over time: the positive verdict moved from INDEPENDENCE to a binary ELIGIBILITY. The agreement with CON-0127 holds for the INDEPENDENCE line only. "ELIGIBLE" can at most mean "not refuted on the bars" (§8.97 C3; §8.98 C1). Restate the title and index row as "no longer asks for PASS on independence". | §8.112 L1 (title), L14, L21, L55; 08.00-index L127 |
| W-04 | high | N | C2, its title and the index row: "read by polarity only"; "g1 reads only polarity and liveness" | g1's class is computed "for an item and a purpose" and is a function of the purpose asked and the rule version g (§9.18 L55–60). A withdrawal of reliance is purpose-scoped (L112, L121). A withdrawal counts only if its actor holds a grant over the entry's scope (L194). G7 notes that g1's inputs extend Q4's by the purpose (L82). So D_W already makes the evidence class depend on the reader's context and method. That is an in-part counterpart to S0429's "E, C, M, I → supports X" (L1102–1108) and to its Russell-chicken claim. What has no field is the *producer's* context, model and method. | Restate: in D the producer's polarity carries no conditions, while the class derived from it depends on the purpose and on the rule version g. That is an **in-part agreement** with L1076/L1918. The warrant fork concerns the producer's side only. | §8.112 L13, L20, L44, L47; 08.00-index L127 |
| W-05 | normal | N | C2: "the candidate of L1146 is met in D_W trivially" | The constraint is a "must-never", and a kernel that reads no evidence meets it vacuously (REVIEWER-INSTRUCTIONS on trivial solutions; the same pattern in §8.109 C1 and §8.110 C1). On the source's own sense, the displayed class "supported" is evidence read apart from its conditions, which is the source's target. | Say "met **vacuously** (the §8.109 C1 pattern)". Add the rival: on the source's sense the invariant is not met within D, and the duty falls on the display and consumers (§9.18 L176; PL-14). | §8.112 L47 |
| W-06 | normal | R | C2: "the evidence entry is the producer's judgement, stated, not derived (§8.110 C2)" | §8.110 C2 states that *per-item* evidence is stated, not derived. It does not concern the producer's judgement. The home for that is §9.18 L111 ("a recorded claim … by a named producer") and §8.109 C1 (interpretation provenance, in part). | Re-home the sentence to §9.18 L111 and §8.109 C1. | §8.112 L47 |
| W-07 | normal | R | C2: an interpretive undecidedness enters standing "**only** as a U through an undefined covers pair (§8.109 C1)" | §8.109 C1 says covers is "one cause". Standing's unrecorded inputs are covers, θ and the actor–holder link I11 (§9.18 L58; §8.109 C1). | Replace "only … through covers" with "for example, through an unrecorded input such as covers". | §8.112 L49 |
| W-08 | normal | N | C1 Status row and §8.112.3 line 1: S0429's observed / inferred / validated homed at T0-07 | T0-07 concerns the eight lifecycle states, Candidate … Archived (Ch. 0 TODO L32). The book's own evidence-status dimension is CON-0005 (Ch. 3 §3.1: observed · inferred · hypothesized, PROVISIONAL). The "source kind not carried" point is G7's (§9.18 L76, L82). The header lists CON-0005, but the body never uses it. | Home the list at CON-0005 and G7. Keep T0-07 for lifecycle lists only. | §8.112 L36, L67 |
| W-09 | normal | R | C1 Relation row: "cited bases, the issuance chain and covers"; home "§9.13 R2 (d)" | covers(B, x) is an **undefined** input (I10, §9.12 L28), not a relation the record holds. §9.13 R2 (d) gives the causes of U and is not a home for relations. | List the cited bases, the issuance chain (I4) and the evidence `about` as what the record relates. Note covers as an unrecorded input. Drop R2 (d). | §8.112 L12, L35 |
| W-10 | normal | R | C3: L27 (a fresh UUID is not independence; the child-session flag) and L50 (O-6) treated without their earlier records; the flag called "one more factor" | The same recorder (`5928b9f9`) said both in S0427 L70–78 and S0410 L15–23, which §8.111.3 and §8.108.3 already record. The flag is a signal about the process-lineage factor, not a tenth factor (§8.06 C1; CON-0125's nine factors). | Cite §8.111.3 and §8.108.3 ("restated by the same recorder"). Call the flag "a signal that does not discriminate on process lineage". | §8.112 L57, L59 |
| W-11 | normal | N | C1: "A kernel list of eight" | S0429 gives four different sets: eight concepts (L2824–2831); what "KnowledgeOS preserves" (L3127–3133, with history and adjudication, without Relation, Status and Transition); ten candidates (L3341–3350); eight relationships (L3356–3366, including challenged_by and derived_by). §8.106 C1 recorded this kind of drift (W-18). The KnowledgeTransition fields quoted at C1 L38 omit "changed conditions" and "new state" (L2945, L2947). | Add a drift line (record, Obs). Complete the field list or mark it as partial. | §8.112 L25, L38 |
| W-12 | normal | N | §8.112.1 item 1: "proposes that every claim carry the conditions" | The source narrows its own claim: "complex-system knowledge is condition-structured", not "all knowledge is contextual" (L3156–3160). It then generalises in the axiom (L1968) and the final principle (L3370). | Record the source's internal scope tension (W step 1 (a)). Qualify "every claim". | §8.112 L19 |
| W-13 | normal | N (role tag) | Index row: C3 tagged "supporting/viewpoint" | The C3 heading splits the role: the report is a record of the estate, the mapping is supporting/viewpoint (L52). STEP8 says the same. | Bring the index row into line with the heading. | 08.00-index L127 |
| W-14 | normal | N (role tag) | C2: a single tag, "supporting/viewpoint" | C2 contains an "S0429 (record)" report (L45). By W8 §2's tie rule and §8.112.3's own preamble, report and mapping are split, as C1 and C3 are. | "roles: the report, record of the estate; the mapping, supporting/viewpoint". | §8.112 L44 |
| W-15 | normal | R | C3: "The recorder now describes the tool's behaviour as the **intended** model" | S0428 L50 states the effect ("your lane becomes active at appointment"). "Intent" is S0410's word ("the documented business intent", §8.108 C2, S0410 L69). | "The recorder states the effect to the candidate in advance". | §8.112 L59 |
| W-16 | normal | R | §8.112.3, S0428: missing line | The separation candidate / eligible / authorized: "not appointed, not registered, and not authorized" (L14) and a fixed "CURRENT AUTHORIZATION: NOT AUTHORIZED" (L47). It restates S0381 L237–239 (§8.100 C4). | Add one line: record; mapping to §8.100 C4 and §8.111 C2 (eligibility has no kind in D); *restated*. | §8.112 L83–86 |

**Counts:**
- 16 findings: R 6 (W-06, W-07, W-09, W-10, W-15, W-16) and N 10.
- 2 role-tag findings (W-13, W-14).
- Critical 0, high 4 (W-01 to W-04).
- No source defect counts.

## Verdicts

- **C1:** **INVALID as stated** (W-01): "D's validity is a grant's period" and "per-claim validity conditions: no field" are false for the adoption's validity and scope. The repaired index (in part; the homonym in part; P-field) would be VALIDATED within the estate and D. The rest of the table is VALIDATED apart from W-08 and W-09. "Not a new concept" is VALIDATED.
- **C2:**
  - **VALIDATED:** D_W does not interpret evidence; the warrant fork is the producer's context, model and method (consistent with §8.37 C1 and §8.106 C2); one voice (S0426 L1 and L39 against S0429 L1, L3274–3276, the shared lens set and the "frozen Kernel"; the THEORY-MAP line, D-11).
  - **PROVISIONAL:** "read by polarity only" and "met trivially" (W-04, W-05).
- **C3:**
  - **VALIDATED:** declare before orienting; disclosure; the participation search keyed to one label (CON-0120); O-6 does not decide §8.108 C2's two readings (that question stays the PO/ARB's, §8.78 C2).
  - **INVALID as stated:** "ELIGIBILITY stays …" and the unqualified agreement with CON-0127 (W-03).
- **§8.112.3, S0429:** VALIDATED, line by line, against the cited lines and homes. Exceptions: line 1's home (W-08), and the appendix notes.
- **§8.112.3, S0428:** VALIDATED; one line missing (W-16).

## Checks

- **Quote check (by hand):** every quotation marked verbatim matches S0428 and S0429: L2834, L1962, L1968, L3332, L1146, L1148, L1102–1108, L2971–2975, and S0428 L8, L16, L27, L43, L45, L50. The L27 quotation drops the source's bold on "disclose it and do not treat …"; the words are exact. Paraphrases are marked "in meaning".
- **Line references:** all checked against `sed` numbering, which agrees with the Read tool to L3374.
- **Mechanical checks (K7):** 405 references resolved, 0 unresolved, 0 duplicate section numbers. This matches STEP8.
- **R2:** **not run**. `undefined_terms.py` reads `CORPUS-ALLOWED.tsv`, which is not on the copy list.
- **R3:** run for §8.112 C1–C3. The only inbound line is 08.99 L158 (section only). The index row L127 cites "8.112" without §, so the tool does not find it.

## Coverage against my step-1 inventory

**S0428:**
- COVERED: items 2, 3, 4, 5, 7, 8, 10, 12, 13.
- MISSING: item 1, the status separation (W-16, R); item 6, identity from the runtime only (appendix).
- JUSTIFIABLY EXCLUDED: items 9 and 11.
- My point that Governance cannot staff the role from its own subagents is already in the book (§8.76 C4, S0337 L56; §8.97 C2, S0374 L8: "exists only when the PO/ARB starts a new session"). No claim is needed: JUSTIFIABLY EXCLUDED.

**S0429:**
- COVERED: items 4, 6, 7, 8, 9, 10, 11, 14, 15.
- DISTORTED: item 2 (W-01); item 1's scope (W-12).
- COVERED, mapping incomplete: item 3 (W-04).
- JUSTIFIABLY EXCLUDED (reported; D relates no two claims): items 5, 12, and 13 in part (Perspective, relation attributes L505–518, emergence).

**Tensions (a)–(h):**
- (a) belongs in the book (W-12).
- (d) belongs (W-11).
- (g) is covered by the lineage paragraph.
- (h) is covered in part.
- (b), (c), (e) are source defects; the book needs none of them.
- (f) is an optional note on the four-kinds line.

**New topic or fork:** none. W-02 is a boundary question for the existing open items.

## Summary

1. §8.112 is reliable on lineage, quotations, one voice and most of the one-line mappings.
2. The largest defect is C1's central negative: claims in D do carry a validity period and a scope, on the adoption act, and CE* reads both (W-01).
3. The test named for a condition field is the wrong one. Under D-05 it is P-field, or Ch. 3 §3.2 (W-02).
4. In C3, the PASS left the INDEPENDENCE line and moved into a binary ELIGIBILITY (W-03).
5. C2 omits that g1's class already depends on the purpose and on the rule version g (W-04).
6. Nothing in §8.112 conflicts with the consolidation's changes: "the identity link" is not used, and §8.111 C1's split, §8.104 C3 and T9-24 are respected.
7. None of the findings is critical, and none requires a question to the Principal.

## Appendix (lower priority)

- §8.112.3, Zero line: "unavailable in principle has no E-kind of its own". E6 (a)/(b) (§2.8.8 L258) is the nearest kind, and it should be named.
- "Possibility space … application concepts … (supporting/lens)": "application" used here in the kernel/application sense next to a role tag reads as a role. Use a different word.
- The lineage could note that S0429 uses S0393's four-layer architecture (L2773–2858), as §8.111 notes for S0426. That adds to the evidence for one voice.
- L31's prefix rule ("a `claude-code-session:` prefix never matches") is a further case of a search keyed to one label (CON-0120).
- I could not check THEMES row 15: THEMES.md is not on the allowed list.

## Files opened
Under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/` (W):
- `06-theory/manuscript/review/C118-S0428-S0429/`: BRIEF-W-STEP2.md, COPY-LIST-STEP2.txt, STEP1-INVENTORY.md, STEP8-AND-CHECKS.md, STAGE-TIMES.md
- `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`
- Chapter 8, read whole: 08.112-…, 08.106-…, 08.110-…, 08.111-…
- Read in part: `chapter_00/00.01-the-problem.md` (L20–34); `chapter_02/02.08-…` (L1–190, L245–289); `chapter_09/09.18-…` (L47–86, L105–214); `chapter_09/09.13-…` (L187–208)
- Read by grep or sed only:
  - Chapter 8: 08.00-index, 08.97-…, 08.76-…, 08.06-…, 08.100-…, 08.108-…, 08.78-…, 08.101-…, 08.37-…, 08.40-…, 08.38-…, 08.88-…, 08.109-…
  - Chapter 9: 09.10-…, 09.12-…, 09.16-…, 09.20-…, 09.22-…, TODO.md
  - Other chapters: chapter_03/03.01-…, chapter_03/03.02-…, chapter_01/01.02-…, chapter_00/TODO.md
  - 06-theory files: CONCEPT-REGISTER.tsv, THEORY-MAP.md, RESEARCH-PURPOSE.md (L1–45)

Outside W:
- Sources: S0429 (`docs/knowledgeos/brainstorming/kernel/20260824-013721-…`, by `wc`, `tail`, `sed`, `sha256sum`, python); S0381 (`docs/knowledgeos/reviews/2026-08-23-KOS-OPERATING-MODEL-001-AMENDMENT-001-VERIFIER-CANDIDATE-DECLARATION-prompt.md`, grep); S0426 (`docs/knowledgeos/brainstorming/kernel/20260824-013116-logitica-…`, sed and grep).
- `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (one grep for S0381, S0410, S0426, S0428 and S0429).
- S0410 was located on the allowed list but not opened.

## Commands and searches run
1. `grep -nE` for the five S-IDs, plus `head -2`, on CORPUS-ALLOWED.tsv.
2. `wc -l`, `tail -c 20 | od -c` and `sha256sum` on S0429.
3. `python3 -I` scan of S0429 for line-separator characters, and `sed -n` of sample lines: no unusual separators; 3,375 elements, the last one empty.
4. `sed -n` of S0429 lines 1, 3, 7, 81, 82, 134, 300, 700, 1000, 1146, 1148, 1962, 1968, 2005, 2009, 2821, 2834, 2864 and 3332, plus a BOM and control-character scan.
5. The copy loop over COPY-LIST-STEP2.txt into `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/c118-w/root/` (277 files, each by its own path). No other scratch files were written.
6. On the scratch copy:
   - `undefined_terms.py --help`: failed, because CORPUS-ALLOWED.tsv is not on the copy list; not run further.
   - `inbound_citations.py --help`, then `--root . "§8.112 C1" "§8.112 C2" "§8.112 C3"`.
   - `mechanical_checks.py --help`, then `--files <08.112> <08.00-index>`.
   - `sed -n '1,40p'` of `inbound_citations.py`.
7. In the working book: `grep -n` for "8.112" in 08.00-index; `wc -l` on six Chapter 8 files; `sed -n` and `grep -n` for the lines and claim headings listed under "Files opened"; `grep` of the register for CON-0005, CON-0120, CON-0125, CON-0127 and CON-0151; `grep` of THEORY-MAP for "warrant"; `grep -no "CON-0…"` on §8.112; `grep` of the Ch. 0 and Ch. 9 TODOs for T0-07 and T9-18.
8. On S0381: `wc -l` and `grep -n` for PASS, ELIGIB, `!=`, subagent and AUTHORIZ.
9. On S0426: `wc -l`, `sed -n '1,12p;37,41p'`, and `grep -n` for lineage markers.

Nothing else: no git, no globs, no recursive search, no directory listing. Nothing in the repository was changed, and no text went to any outside service.
