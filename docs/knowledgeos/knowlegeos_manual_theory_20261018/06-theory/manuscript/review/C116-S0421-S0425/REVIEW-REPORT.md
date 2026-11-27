C116 REVIEW REPORT

Window reviewer W (Opus). Transition review, step 2, of §8.110 (draft). Independence here is process independence, not personal independence. Before starting I re-read my saved inventory; its sha256, 8d65e2d1…846046f, matches SHA256-STEP1.txt.

I did not find §8.110 using C115's W-01 misreading anywhere: it never uses "identity link", and identity is handled as "not reached" or "no kind" throughout.

## Findings

| W | Sev | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C1 table: "admit, refuse" in D | In the dossier, admission is of a *candidate* into authoritative state: "KnowledgeCore Admission Boundary" (S0421 L76) and CANDIDATE → ADMISSION / REFUSAL → AUTHORITATIVE KNOWLEDGE STATE (L717–728). The table maps it to entry acceptance at the append guard instead. Settled text says the kernel "does not admit (a claim)" (§8.93 C1, W-05; §8.90 C1 (i)), and admission has three senses (§8.95 C4). | Split the row. Sense (a), accepting an entry, is D's. Sense (b), admitting a claim to standing, is an authorized adopt act, which the kernel records and evaluates but does not perform. "Four of six" then holds only in sense (a). | 08.00 L125; 08.99 L153 |
| W-02 | high | N | C1: what the kernel does that the dossier does not list | The dossier's kernel only has dispositions, and "Everything that produces … conclusions … or selections is a mechanism at a port" (L76). D's kernel also evaluates: "the kernel must answer questions of standing" (§9.10 L29), and g1's class is computed "in the kernel" (§9.10 L75, U2). A refuse-all or empty kernel satisfies the dossier's formulation, which is exactly RESEARCH-PURPOSE L41's warning about a kernel with no required capability. C1 tests only the first sentence of L76. | Add the converse direction: the baseline has no required capability (no "must-do"), and its second sentence would place CE* and g1 outside the kernel, against U2 and Q1. Say the baseline is met vacuously by the trivial kernels, as §8.109 C1 does for the variance test. | same |
| W-03 | high | N | C2, title, index row, C1's "relate" row: "a premise of **D**" | Evidence entries are kinds of D_W, not D_S (§9.18 L107, L130). An unqualified "D" means D_S (§9.15 L197). C115 W-07 corrected exactly this. | Write "a premise of D_W" in the title, the C2 heading, the home table, C2's first bullet, C1's "relate" row and the index row. | 08.00 L125; 08.99 L153 |
| W-04 | high | N | C2: "The book has not posed it … not as a defect"; §8.110.4 "For the map: none new" | The book already names the falsifier: "Disproved by: a class that needs a third polarity, or an object other than an item" (§9.18 L133). Req states per-item evidence in so many words: Q4's grade "equals the grading rule applied to k's evidence entries" (§9.10 L73), and its scope is per instance or per claim depending on F37 (L71). | Restate C2: per-item evidence is stated, not derived, in Q4 (L73) and in D_W's kind (§9.18 L130). S0425's holism is a candidate case for §9.18 L133's falsifier. Route it as an open question (§9.18.5 (i), T9-14). | same; THEORY-MAP (new line at settlement) |
| W-05 | high | N | C2: "Evidence bearing on many items is many entries (§8.93 C5, Scenario G)" | Scenario G is about evidence that supports each of 100 claims (§8.93 C5). S0425's case is evidence that constrains a set jointly without picking out one member (L15, L29–39). Counterexample: E refutes C1 ∧ C2 ∧ C3 but no single one of them. In D_W, recording "refutes" on each item makes g1 show each as "refuted" (§9.18.5 class rule), which is false. Recording nothing loses E. | Restrict the Scenario G sentence to evidence that bears on each item separately. For joint evidence, record the case as a meeting of §9.18 L133's falsifier, conditional on the domain needing it (open). | same |
| W-06 | normal | N | §8.110.5: answer to the rival | The conclusion (not derived from the domain) holds. But the rival is right that Q4 names "k's evidence entries" (L73), so the per-item framing is written into Req rather than derived from it. "Sufficient for Req" is trivial, because Req presupposes per-item evidence. My own rival: per-item *outputs* do not force per-item *inputs*. An entry about a set could feed per-item classes, so per-item entries are neither derived from Req nor necessary for it. | Rate the answer "adequate in conclusion; premise location missing". Add the stronger rival. | — |
| W-07 | high | N | C1 open questions: "authorities conflict … U with a reason, §9.15 G6"; §8.110.1 "conflict stays visible" | G6 and U cover conflicting acts on one item (annulment cycles, ties). Two authorities adopting conflicting items both stand: "an earlier adoption stays current unless revoked; the conflict itself is Q5's matter" (§9.13 L96). There is no counterpart for a conflict between claims (§8.102 C4; §8.109.3 L69, C115 W-06). §8.110.3 L63 already restricts this correctly for Test H. | Split as L63 does, and narrow the plain-language sentence. | 08.00 L125 |
| W-08 | normal | N | C1 open questions: "withdrawal reversible" | The dossier's withdrawal is of a claim (NC-22, L672; scenario 13, L1019), but the answer uses withdrawal of reliance on evidence (a homonym). The claim-level counterpart, revocation, can be undone only by annulment, which voids from the start (§9.13 L82). The pointer is also off: restoration is §9.18 L113, not L112. | Mark the homonym and move the claim case to "open / no kind". | — |
| W-09 | normal | N | C1 open questions: "Who assigns identity? (no field; T9-14)" listed as answered | This is not built rather than answered (§8.95 C3; §9.13 L52). T9-14 is about the version and the bearer, and identity through change (cf. C115 W-09). | Move it to "open in the book too", with homes §8.95 C3 and §9.13 L52. | — |
| W-10 | normal | N | C1: "Authority a separate context again" (Obs) | The dossier's "CORE LAW" sits under KNOWLEDGEOS beside SUPPORTING SYSTEMS (L622–638), not inside KnowledgeCore. Authority sits above the kernel as an input in L101–127 and inside the KnowledgeOS box in L724. The pattern of §8.106 and §8.108 (inside the kernel candidate, owner outside) appears only if "core law" is read as the kernel. | Relabel as Int and name the three placements. | — |
| W-11 | normal | N | C1: "assign" and "relate" not built | "Assign" does not say what is assigned (L76, L120); reading it as the identifier is Int, and reading it as status gives "derived, not assigned" (§9.20 Th3). "Relate" is built in part: the dossier's EVIDENCE LINK (L722) corresponds to D_W's `about` (§9.18 L111), and citations relate entries (§9.13 L54). JUSTIFICATION LINK has no counterpart (§8.106 C2). The seventh verb, "preserve" (L120), is omitted. | State the reading; make "relate" "in part"; give the count as dependent on the reading. | 08.00 L125 |
| W-12 | normal | N | Role tag of C1 | The open-questions part maps a list of questions, not a named design candidate, so criterion 2 does not apply: supporting/viewpoint. The dispositions table rightly stays application, as §8.106 C1 and §8.108 C1 do. The index row gives no role for C2. | Split C1's role; add C2's role to the index row. | 08.00 L125 |
| W-13 | normal | R | Role tags, §8.110.3 L56 and L71 | Each line reports *and* maps (to §8.93 C5 and §8.89 C4) but is tagged "record" only. The tie rule splits such lines. | Tag as "record; mapping supporting/viewpoint". | — |
| W-14 | normal | R | §8.110.3 L59: Nyāya default trust | Only the standing axis is mapped. C113 W-10 settled default trust per axis: standing, evidence, content (§8.107.3 L88). "Reviewable when reasons for doubt arise" (S0421 L359) is about content, which is left to the consumer. The quotation "Nyāya: default trust … trust is reviewable" is not verbatim and is not marked "in meaning". | Map all three axes; mark the quotation "in meaning". | — |
| W-15 | normal | R | §8.110.3 L79: home §9.13 R3 | R3 is about self-supporting grants. Whether the rules validate themselves is R4: the regress is located at root acts and at the acts that set θ, which are not admitted (§9.13 L52). | Change the home to §9.13 R4, with §8.91 C5 (ii). | — |
| W-16 | normal | R | §8.110.3 L63: tests B and C "not reached" | B and C are prohibitions. D meets them vacuously for items, since no operation derives item identity. *Entry* identity is derived from fields (§9.16 L93), and entries that are identical in every field are one entry (§9.13 L38). Tests E, F, I and K are not mapped. | Restate; add the entry case; map E (F means "not recognized"), F (A_T), I (content not read) and K (vacuous). | — |
| W-17 | normal | N | C2's homes and omissions | "The kernel decides … not where revision belongs (§8.89 C4)": C4 is about truth, and the right homes are C1 = constitute and §9.15 G2 / §8.93 C1. Also missing: S0425's own answer, "local epistemic accountability" (L421); S0421's opposite use of holism (L313–321); and §8.107.3 L76, where S0408's underdetermination of X is a different thesis from underdetermination of where revision falls (a homonym). | Re-home, and add the three items. | — |
| W-18 | normal | R | Plain-language item 2: "a review of a book on language and reference" | S0425 names no book. That phrase is the book's name for S0408's subject (§8.107 L6). Checked: none of eight phrases S0425 attributes to the review appear in S0408 (a search miss is a miss, no more), so "not S0408" holds. The Q-lens entered the book through S0408, in the same adviser line (§8.33 C3). | Write "an unnamed review"; note the shared line with S0408. | — |
| W-19 | normal | R | Lineage L7 and §8.110.3 L70: "the dossier did the opposite" | S0424's chain allows cross-book synthesis after per-book reports (L1250–1254), and the dossier is such a synthesis. What actually conflicts is the dossier's claim of convergence ("repeatedly converge", L98) against S0424 L796–814. | Narrow the statement to the convergence claim. | — |
| W-20 | normal | R | Coverage | Not used: (a) the two epistemic-state lists differ (S0421 L230–237 vs S0424 L666–674; more evidence for T0-07); (b) the dossier's internal placements (justification is in the L723 box but not in core law; reasoning appears both upstream and downstream, L709 and L738); (c) S0425's Zero assumptions 2–3 (L463–464); (d) S0425's citation markers appear to have been stripped (trailing blanks), so its attributions cannot be traced. | Add one line each, or report them. | — |

**Counts:** 20 findings (R = 7, N = 13); 6 high, 14 normal, none critical; 2 role-tag findings (W-12, W-13).

## Verdicts

- **C1: PROVISIONAL.** The rows for "record" and "retain", and "no semantic content" for D, are valid. "Admit" holds only in sense (a) (W-01). The converse mapping is missing (W-02). The open-questions list is misclassified in part (W-07 to W-09).
- **C2: PROVISIONAL.**
  - "Per-item evidence is built into D_W by construction and is not derived from the central question" is VALIDATED, scoped to D_W (W-03).
  - "Not posed by the book; unanswered, not a defect" is INVALID as stated: §9.18 L133 names the falsifier, and the joint-refutation case meets it if the domain needs it (W-04, W-05).
- **§8.110.3, by source:**
  - S0421/S0423: correct, except W-14 and W-16.
  - S0423 being the same text: VALIDATED by my own comparison (799 against 799 normalized lines, 0 differences; step 1).
  - S0424: correct, except W-13 and W-19.
  - S0425: correct, except W-15 and W-18. The distinction from S0408 is VALIDATED.
- **Decisions:** I found nothing presented as decided that is actually the Principal's to decide.

## Coverage

Against my inventory:
- **Covered:** baseline (items 1–2), NC register, tests, status layers, open questions, reading policy, S0424 items 1–3, 8–9, 11–12, and S0425 items 1–12.
- **Missing:** the converse capability gap (W-02); the two-way use of holism (W-17); S0425's local-accountability answer (W-17); the state-list drift; the dossier's internal inconsistencies (W-20).
- **Distorted:** "admit" (W-01), "withdrawal" (W-08), the reach of Scenario G (W-05).

New topic for the map: **joint (set-level) evidence against D_W's per-item `about`**. It is an instance of §9.18.5 (i)'s falsifier, open on whether the domain needs it.

## Summary

1. §8.110 reads the dossier against the book fairly in most one-line items. Its two claims are both at risk.
2. In C1, "four of six" counts the dossier's admission of a candidate as the append guard's acceptance of an entry. That is a homonym the book settled at §8.93 C1.
3. C1 also misses the larger mismatch: the dossier's kernel has no evaluator and is satisfied by the refuse-all kernel.
4. C2 repeats C115 W-07's D-versus-D_W slip.
5. C2 says the book has not posed the holism question, but §9.18 L133 names the falsifier and Q4 (L73) states per-item evidence.
6. A concrete case (one piece of evidence refuting a conjunction) shows D_W either distorts that evidence or loses it. That turns "unanswered" into an open question about whether the domain needs set-level evidence.
7. Three open-question answers overstate what the book settles (conflicts between authorities, withdrawal, who assigns identity).
8. The role tags are mostly right; C1's open-questions part and two report-and-map lines need splitting.
9. The largest risk is that the book records the premise behind its evidence model as "not posed" when the book itself already names how to falsify it.

## Files opened (full paths)

- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C116-S0421-S0425/BRIEF-W-STEP2.md`
- `…/review/C116-S0421-S0425/STEP1-INVENTORY.md`, `…/STEP8-AND-CHECKS.md`, `…/SHA256-STEP1.txt` (via `cat`), `…/COPY-LIST-STEP2.txt`
- `…/06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`
- `…/06-theory/manuscript/chapter_08/08.110-…md` (whole), `08.109-…md` (whole), `08.00-index.md` (grep), `08.93-…md` (L37–46, L75–82), `08.88-…md` (L37–47), `08.95-…md` (L42–55), `08.89-…md` (L54–58), `08.106-…md` (C1), `08.108-…md` (C1), `08.91-…md` (C5), `08.107-…md` (grep)
- `…/chapter_09/09.13-the-evaluator.md` (whole), `09.10-required-capabilities.md` (L28–36, L66–90, grep), `09.18-evidence-in-the-record.md` (headings, L100–200, grep), `09.15-the-trust-boundary.md` (grep), `09.22-…md` (grep), `09.19-…md` (grep), `chapter_09/TODO.md` (grep)
- `…/06-theory/THEORY-MAP.md` (grep), `…/06-theory/RESEARCH-PURPOSE.md` (grep)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (awk for S0408, S0420, S0422)
- S0408 `docs/knowledgeos/brainstorming/kernel/20260824-002503-quine-word-and-object-stress-test-of-multi-lens-method.md` (wc, L1–12, grep for 9 phrases); S0420 `…/20260824-010352-brainstorming-phase-closure-recommendation-and-synthesis-dossier.md` (L1–14)
- Scratch: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/c116-w/copy/…` (274 files from the copy list); `c116-w-r2.txt`, `c116-w-r3.txt`; the step-1 S0423 text
- Tool sources read: `undefined_terms.py`, `inbound_citations.py` (headers)
- A tool output file from my first command (the copy-list listing), saved by the harness outside the repository.

## Commands and searches

1. `cat SHA256-STEP1.txt`; `sha256sum STEP1-INVENTORY.md`; `wc -l` on the step files; `cat COPY-LIST-STEP2.txt`; `grep -nE` on that output to find chapter paths.
2. `wc -l` on the cited sections; `grep -n "^\*\*C[0-9]"` on 08.93, 08.88, 08.95 and 08.89; `sed -n` and `awk` reads of the claims listed above.
3. `grep -n` on 09.18 for headings, "an object other than an item" and the Result line; on 09.10 for Q4/Q5, scope and observable consequences; on 09.15 for K1/G6 and unqualified "D"; on 09.22 for A_T and headings; on 09.19 for the 9.19.6 heading; on TODO.md for T9-14 and T9-17; on 08.107 for default trust, S0408 and underdetermination; on 08.00 for 8.110; on THEORY-MAP for C116; on RESEARCH-PURPOSE for the central question and deliverables.
4. `awk` on CORPUS-ALLOWED.tsv for S0408, S0420 and S0422 (S0422 absent). On S0408: `wc -l`, `grep -c .`, `sed -n 1,12p`, and `grep -n -i` for 9 phrases (8 of S0425's phrases plus "1,087"). On S0420: `wc -l`, `sed -n 1,14p`.
5. Copied the files in COPY-LIST-STEP2.txt one by one into `…/c116-w/copy` (274 files; 08.111 is not on the list).
6. `python3 -I undefined_terms.py --help` failed: it needs CORPUS-ALLOWED.tsv in the copy, which is not on the list, so I did not copy it. Then `python3 -I undefined_terms.py --no-corpus --scope 08.110` ran: tier A 0; tier D candidates are ordinary words, plus "claim-local" and "holism", which should be defined once in §8.110 (appendix).
7. `python3 -I inbound_citations.py "§8.110 C1" "§8.110 C2" "§8.89 C4" "§9.15 G6"` on the copy. §8.110 C1 and C2 are cited section-only by 08.99 L153; the index row 08.00 L125 was found by reading.
8. No git commands, no globs, no recursive searches, no directory listings, no edits.

## Appendix (lower priority)

- §8.110.3 L56 quotes "Stop reading for now"; the source has lower case (L10).
- R2: "claim-local" (title, L89) and "holism" (L1, L43) are used without a definition.
- §8.110 cites C115's settlement commit hash. This is fine, but A1 forbids reviewers from checking it, and I did not.
