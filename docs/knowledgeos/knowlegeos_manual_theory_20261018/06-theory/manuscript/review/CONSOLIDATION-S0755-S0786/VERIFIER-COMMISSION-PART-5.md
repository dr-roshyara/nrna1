# Consolidation S0755–S0786, stage 2 Part 5: settlement verifier (commission)

*2026-12-08. Rulebook v1.7 §6.5 item 2 (`03-methodology/RULEBOOK-v1.7.md`, in force): one verifier for each stage-2 Part, on Sonnet, and no second verifier. Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Authority: the Principal's decisions 2026-12-08T05:58:31Z (the settlement proposal approved, its Part 5), 12:44:47Z (Q3: your list is narrowed to each edit's source, home and finding, and you state that you read everything listed), 13:36:40Z (P1–P3: the verifier judges conceptual (K-C) items only) and 13:53:16Z (Q2: an add-on to Part 5's fix round, not for you).*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professors, readers A, E, E2, G, H and S, the integration reviewer, the verifiers of Parts 1–4), not a reader or the integration reviewer of this consolidation, and you have verified no other Part or window. You are a fresh session. Independence here is process independence.

## State
Part 5 is **committed** (`cb8a42f5b`), after the GE's gate passed (`97678bf9a`, corrected `2e830a887`). Part 4's verifier fixes (`8f9ba5d0f`) then changed `08.203` (L29, L34), `08.204` (L38) and `08.99-change-log.md` (one row appended): those changes are **not Part 5's** and are not judged. The table gives each file of Part 5's commit as it stands now; before anything else, compute the sha256 of each and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/CONCEPT-REGISTER.tsv` | `0c1772ba60520089fed458ab6b809c1d41231e5c340c55b7b53d6d3dd2a7715f` |
| `06-theory/THEORY-MAP.md` | `cf6522b428f52acb1dd4b698200f9227c500cc40405be4c4e95b5799ad5b0654` |
| `06-theory/manuscript/BOOK-OUTLINE.md` | `0f7ef9b3af30bb0578bc51a187a3cb7df00150ff63dcfa98591ecb67aacc6970` |
| `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` | `dff38931f53d994b898c59e5e92db768b239bb1a0f9b37a6864891d3f9a7c0e1` |
| `06-theory/manuscript/chapter_02/02.08-scope-silence-and-three-valued-applicability.md` | `7df2a51085693287c8a62358e774bb8d02f6221c05a5d7a18e0e19ef2f31ef63` |
| `06-theory/manuscript/chapter_02/02.11-exceptions-and-the-rule-lifecycle.md` | `3c58326bf7960999f2254d2ecd20b197db7db6880eaaa76bc37016ece99cdc59` |
| `06-theory/manuscript/chapter_03/03.05-ontology-layers.md` | `55f7fba6b9a14208d43176733722eb01c078a6051720b4b56df0e49d2b88e604` |
| `06-theory/manuscript/chapter_03/03.99-change-log.md` | `6bc6eadeb7012a018912a5ab393fa4d056fc8c89a67dc1421d8d6fdef73f0a06` |
| `06-theory/manuscript/chapter_05/05.01-decision-docket.md` | `647cf697454ffe4594e293d73d7a8d24da567d12c3f6096a2eaf8b63d4dc7e64` |
| `06-theory/manuscript/chapter_05/05.99-change-log.md` | `519895e153fd0f931a59a226a21fd21ac5b95b78b9c9af13cf9266468cd50114` |
| `06-theory/manuscript/chapter_08/08.00-index.md` | `e3d2e81647a24b08256f1155c63da863075de29a867778b78ffeaf7c89e4205b` |
| `06-theory/manuscript/chapter_08/08.06-independence-of-a-check.md` | `97f31f71c6423fc8fcf7e45c0c868bfbca75297365e4ecb52a64d387f9b03ea5` |
| `06-theory/manuscript/chapter_08/08.107-a-decision-right-read-against-the-grant-a-lens-stress-test-that-adds-no-entity-and-two-more-integrations.md` | `9c8f7ad2ccda9e81a99a90f8e91379edf85aeb174118e62ef0bbd9bb5e53e4e8` |
| `06-theory/manuscript/chapter_08/08.117-retrieval-as-access-not-authority-human-authority-as-a-content-of-grants-and-one-utterance-recorded-as-two-acts.md` | `e980adc2f4b9d3700dc37af67fb4a73bffa843c4aee118e9bd539efde06fc87c` |
| `06-theory/manuscript/chapter_08/08.120-a-verdict-is-not-a-decision-evidence-as-a-status-an-observation-acquires-and-absence-kept-from-non-existence.md` | `d1d5117d6f4ef823c463fcc72ba2507f621f94ac63f353efe2d6402831c54877` |
| `06-theory/manuscript/chapter_08/08.127-authoritative-observed-inferred-kept-apart-agreed-smoothing-as-a-past-valid-time-at-a-later-cut-and-an-inference-ladder-that-accepts-without-an-act.md` | `f3c323838662ba54e8d0806b3fb77edf952452945737c43930c64e1c1adc6251` |
| `06-theory/manuscript/chapter_08/08.131-the-record-as-sufficient-state-against-a-present-state-summary-transitions-as-appends-agreed-and-one-estimated-knowledge-state-against-standing-and-class-kept-apart.md` | `e5d840caed6b9d27891af7031546b51282a7ea9f025eb8a43fb425dcac0642a0` |
| `06-theory/manuscript/chapter_08/08.134-knowledge-as-a-time-indexed-state-agreed-in-form-content-kept-from-authority-agreed-and-a-system-that-represents-its-own-boundary-agreed-in-direction-with-u.md` | `8f2cbe19a7bc8a1f33c96130130a94df7aae3989ca06ffd7038ff13d7f64024a` |
| `06-theory/manuscript/chapter_08/08.142-a-minimal-record-any-regime-can-run-over-agreed-in-direction-a-truth-oracle-and-a-possible-worlds-kernel-a-divergence-and-unknown-split-in-form.md` | `e506e8a89856e0d4f686af471889525570a0edb677bce2b94e20edbf76e8e192` |
| `06-theory/manuscript/chapter_08/08.144-epistemic-state-dynamics-against-a-record-of-entries-change-kinds-mapped-to-append-no-kind-and-withdrawal-a-reconstruction-invariant-in-form-and-per-agent-states-against-one-standing.md` | `2d89a5b43fa87e5cf61004a41b051c82b33cde136c41d49e2e99b09daa77fe4e` |
| `06-theory/manuscript/chapter_08/08.146-a-status-ladder-advanced-only-by-recorded-acts-agreed-with-a1-a-surviving-hypothesis-still-a-hypothesis-and-classification-kept-apart-from-its-sources.md` | `8573ca4d549fe30b33a71236d71c61fff048d83be3764f557c1e54dd948a2558` |
| `06-theory/manuscript/chapter_08/08.159-definition-before-mathematics-agreed-in-direction-settled-in-a-conversation-not-by-an-act-and-a-core-whose-gaps-the-book-has-read.md` | `bf4442c2a54d75e75b01d8c89e623a72097dd1c57fb2c6566041f82677825df9` |
| `06-theory/manuscript/chapter_08/08.19-acknowledged-is-not-recorded-and-the-anchor-must-guard-the-destructive-act.md` | `215d2ce6e97f87144074fcfd2e7e71d6ac6651a8e4fc659714ad801ec261c791` |
| `06-theory/manuscript/chapter_08/08.190-a-full-thread-counted-with-its-copies-decision-sufficiency-kept-from-knowledge-completeness-two-orders-on-knowledge-states-and-an-owners-decision-an-act.md` | `b7318c313c0903078c87b8f8716a2cb59961514bfe01cb66752e73712e664f0d` |
| `06-theory/manuscript/chapter_08/08.202-a-knowledge-atom-an-assertion-truth-kept-from-truth-assessment-evidence-relative-to-a-proposition-and-an-epistemic-state-in-several-components.md` | `7f03a722b59b54e68e8b0ca015ae94416f4fc8240c09dffc2416c22885b0bca8` |
| `06-theory/manuscript/chapter_08/08.203-proposition-equality-kept-from-assertion-equality-conflict-not-contradiction-update-not-overwrite-and-a-knowledge-state-that-contains-its-own-history.md` | `97959ce45b9cdc30366e9ec2bf85436d119a767727cead229fd2f14fd08d16b9` |
| `06-theory/manuscript/chapter_08/08.204-knowledge-a-typed-model-not-a-ladder-a-knowledge-state-relative-to-its-knower-a-type-system-that-uses-inclusion-for-components-and-coherence-kept-from-conflict-freedom.md` | `7d3e1e4efd0397178d736daa5b6c8dfc8b4e75b7f2f154af9372a2eaa21a8942` |
| `06-theory/manuscript/chapter_08/08.22-a-replacement-conforms-to-the-specification-not-the-incumbent.md` | `5c7b4eb71a141b796cab72f887ac9c05e86def29494ca7c85c4defe2cd28c5bb` |
| `06-theory/manuscript/chapter_08/08.23-authority-is-assigned-not-looked-up-and-storage-is-not-identity.md` | `07682df36218aab26725dcd0f214854ff078ced9df6457e686e8d2cee26e688a` |
| `06-theory/manuscript/chapter_08/08.32-what-the-estate-cannot-evaluate-the-book-takes-as-input.md` | `c1fe834b99663c64ea621137f952fb45fd1df07ae337d41418ad42d845a676e1` |
| `06-theory/manuscript/chapter_08/08.33-a-new-item-is-not-unknown-and-lenses-from-one-line-are-one-voice.md` | `0706972a23b3f0ac7322da1aa5c2ee4011e4f56863a01154221fe26d8deb21d0` |
| `06-theory/manuscript/chapter_08/08.36-a-validation-layer-is-not-acceptance-and-a-strong-candidate-dropped-without-reason.md` | `de2ed5de493e5b05d74f54844e53f6841f7e8af6c3ff49a29d04f00d4c07204c` |
| `06-theory/manuscript/chapter_08/08.37-status-from-a-warrant-would-be-standing-from-evidence-and-a-verdict-engine-returns-to-the-kernel.md` | `f31d3cbd4ec9b1a210a6ca1ae84bca0a5478831eee91d3e8ae2af2b43a2f0830` |
| `06-theory/manuscript/chapter_08/08.38-reliability-is-not-standing-one-chain-carries-four-axes-and-authority-has-three-meanings.md` | `5489e4b6cd82b6218ba1bb6e63e817eb6f4ddf86058374f4f1195e2067d5fdbc` |
| `06-theory/manuscript/chapter_08/08.41-the-commissioning-words-are-the-advisers-and-the-recorded-act-outranks-the-prose.md` | `9f2a1b8ebee25d1272ef17298b0286f246b129a4f534df4e9dbadc4bc98b1ec2` |
| `06-theory/manuscript/chapter_08/08.42-eleven-negations-have-no-floor-and-a-verification-law-would-make-justification-a-condition-of-standing.md` | `3c4bc517dea9e7f5c4d7ef9d00623aae1c21687948f63d2ea7670714e1129948` |
| `06-theory/manuscript/chapter_08/08.99-change-log.md` | `2074f0cf0d28e812c67d8e338845235d1649314d108fc84ec048b13041583351` |
| `06-theory/manuscript/chapter_08/TODO.md` | `a096cab0fe8c6aa2ee7ac4767622985b044eb6947fb2fc854cfb726530812855` |
| `06-theory/manuscript/chapter_09/09.06-boundary-test-authority-recording.md` | `915afb3cfec08dc115ef5e5cbfadabdaf483a05ee4553ca13e6576ce0bd1d7d4` |
| `06-theory/manuscript/chapter_09/09.07-boundary-test-the-evaluator.md` | `971882138b5f55286641956d543a4a80626fa3de3c070f2f510ffdf0db01cf7c` |
| `06-theory/manuscript/chapter_09/09.08-is-history-a-primitive.md` | `b628a55d187306fd6fd55d8009c4e098cbe82bde807e3cfa7438011523b3cc87` |
| `06-theory/manuscript/chapter_09/09.99-change-log.md` | `ec975d871847c4919558a0ac078027cc4e384c3e579428176679c962300cccfe` |
| `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/SETTLEMENT-DIFF-PART-5.txt` | `0466b279e611496aa350359cab934ee0083f9dd9c2ab494eedb2fa51f638de00` |
| `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-5.md` | `14b3c930e5b56f1f41437d12c2fe09374f6209ba095c7f231032ce9d94c8883b` |

For the before-text use `SETTLEMENT-DIFF-PART-5.txt`, whose "-" lines are the text before Part 5. **Scope:** the 44 K-C items P5-01–P5-44 of the record's §1 and §6. The K-P and K-F items of §0.2 are batched: they are **not judged**. The §6.5 found sites (50 A1 lines) are **not judged**: they are Part 6's.

## Files you may open: only these, and you must read all of them
1. **Method:** `03-methodology/RULEBOOK-v1.7.md` at §4, §6.5 and L150–211; `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**, whole.
2. **The change record:** `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-5.md`, whole, and `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/SETTLEMENT-DIFF-PART-5.txt`, whole.
3. **The homes of A1, A-07 and A-01:** `06-theory/manuscript/chapter_01/01.06-nothing-but-an-act-confers.md` (whole: the readings of A1), `06-theory/manuscript/chapter_01/01.02-authority-is-two-things-provenance.md` (L53 and L86), `06-theory/manuscript/chapter_01/01.09-how-a-principle-becomes-real.md` (L51), `06-theory/manuscript/chapter_01/01.13-authority-as-a-recorded-reference.md` (the companion grant premise), `06-theory/manuscript/chapter_01/01.14-state-is-not-authority-roles.md` (L362), `06-theory/manuscript/chapter_09/09.12-evaluator-inputs.md` (L59), `06-theory/manuscript/chapter_09/09.15-the-trust-boundary.md` (L65).
4. **The findings, at their entries only:** `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REPORT-A.md` (A-01, A-03, A-07), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REPORT-H.md` (T11, T19), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/REPORT-S.md` (F1, F3, F4, F5), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-1.md` (F6–F8, F10–F12), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-2.md` (F17, O1, O2), `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-1.md` (rows #1, #4, #5, #7) and `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-4.md` §1 (the rows P5-37–P5-44 name, for their intended strings).
5. **The other homes the items cite:** `06-theory/manuscript/chapter_08/08.17-adopted-is-not-verified-and-the-record-must-outlast-prose.md`, `06-theory/manuscript/chapter_08/08.151-measurement-results-with-a-status-truth-assessments-not-truth-scale-types-regime-relative-and-projection-as-conditional-expectation-a-homonym.md` (C1), `06-theory/manuscript/chapter_08/08.153-a-relational-core-and-structure-adding-regimes-agreed-in-direction-for-a-discrete-record-knows-and-epistemic-states-with-no-counterpart-factivity-an-invariant-d-cannot-own-and-a-reconstruction-ledger.md` (.3 L58), `06-theory/CONCEPT-REGISTER.tsv` (CON-0080, CON-0082, CON-0083, CON-0260), and each claim header of §8.144 C2, §8.146 C1, §8.159 C2, §8.107 C1, §8.22 C9, §8.23 C2, §8.190 C3, §8.202–§8.204 that an item restates, opened by its full path found through `06-theory/manuscript/chapter_08/08.00-index.md` by `grep -F`.
6. **Sources:** the sources `REPORT-S.md` cites for F1, F3, F4 and F5, at the lines it gives, located **only** through `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.
7. **Tools**, each by its full path, writing only to your session scratchpad: `tmp/tools/line_ref_check.py`, `tmp/tools/claim_copies_check.py`, `tmp/tools/inbound_citations.py` (with `--root` the lane root, `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018`) and `tmp/tools/mechanical_checks.py`. You may open each file:line those tools list.

## Never
- `00-access/`.
- no `git` command of any kind (no log, show, diff, blame, archive or commit listing).
- The other readers' reports: `REPORT-B.md`, `REPORT-D.md`, `REPORT-D2.md`, and their SHA256 files.
- The readers' and the integration's commissions (`COMMISSION-*.md`, `INTEGRATION-COMMISSION.md`), `SCOPE.md`, `REVIEWER-NOTE.md`, `C3-TERMS.tsv`, `QUALIFIER-PART-A.txt`, `DISPATCH-RECORD-PROFESSOR.md`, `READER-USAGE-PROFESSOR.tsv`, and any `HANDOVER-*.md`.
- Any other review folder or file in one, except the files of Parts 1, 2 and 4 named above, at the entries named. Nothing of Part 6.
- `02-FILES.jsonl`; the decision record.
- Any corpus file not reached through `CORPUS-ALLOWED.tsv`, any source listed in `EXCLUDED-CORPUS.tsv` at the lane root, and any `…-duplicate.md` copy.
- These sources: S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249, S0414, S0422, S0434, S0447, S0458, S0461, S0478, S0487, S0489, S0491, S0531–S0533, S0537–S0551, S0584, S0631, S0681, S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722, S0713's second file, S0732, S0742, S0756, S0762 and S2444.
- **No glob, no recursive search, no directory listing** over corpus or book folders, even where a glob would match only allowed files. **Find filenames by fixed-string search (`grep -F`), never by a regex.** No `cd`; no path, value or command output held in or built from a shell variable or loop variable; **no loops, even empty ones**. A file you may not open, you may not search.
- Edit nothing.
- No corpus or book text to any outside service.
- Persons by role, never by name.

## Task
- **Each K-C item** P5-01, P5-02, P5-03, P5-04, P5-05, P5-06, P5-07, P5-08, P5-09, P5-10, P5-11, P5-12, P5-13, P5-14, P5-15, P5-16, P5-17, P5-18, P5-19, P5-20, P5-21, P5-22, P5-23, P5-24, P5-25, P5-26, P5-27, P5-28, P5-29, P5-30, P5-31, P5-32, P5-33, P5-34, P5-35, P5-36, P5-37, P5-38, P5-39, P5-40, P5-41, P5-42, P5-43, P5-44: judge **faithful**, **faithful in part** or **not faithful** at each site.
  - Quote the phrase you read. Search for counter-evidence and record the terms or lines searched, what you found, and the limit of the search.
  - Does the edit represent its home accurately, and keep qualifications, scope, labels, conditions, modals and relationships?
  - **The readings.** For each A1 site, is the reading named (A1-recognized, A1-as-form, A1-de-jure; §1.6 and §9.12 L59) the one the line's own claim needs? A line about what the record's form shows needs A1-as-form; a line about who may change recognized standing needs A1-recognized; a norm needs A1-de-jure.
  - Check every quotation and every line number an edit adds or changes against its line.
- **P5-01, the one change of verdict.** §2.11 L29 loses its [Ded] because §1.9 L51 now decides only the sufficient half. Judge whether the new wording follows §1.9 L51 and A's finding exactly, and whether "Not decided by the criterion" is the right label.
- **Items applied by default** (P5-15 at §8.120 L53; P5-22 at §8.146 L36): judge them like the others.
- **The Professor's deviations (record §6.3):** say whether each is stated as it is, and whether P5-33's removed tail and P5-35's dropped verb keep their claim. You judge the record, not acceptance.
- **The flag dispositions (record §6.6):** rerun `claim_copies_check.py` on the changed sections; say whether each disposition of a flag on a changed line is **supported**. Any copy that reads as a stronger agreement than its claim: list it as a **promotion candidate**; do not fix it.
- **The §6.5 found sites:** say only whether the record lists the search and its result; the sites are Part 6's and not judged.
- **Part 4's later fixes** (`8f9ba5d0f`): not judged; say only whether they touch any Part 5 site.
- **The batch items are not judged** (§0.2's K-P and K-F).
- **R3:** run `inbound_citations.py` on §8.190 C3, §8.159 C2, §8.107 C1, §8.144 C2, §8.22 C9 and §8.23 C2; name any line outside the Part that restates a corrected K-C wording and has no disposition.
- **The gate and the commit:** say whether the record (§6.7) states the gate's pass and the commit as your files show it.
- **Read everything listed.** You must read everything listed, and you state, in the reading statement, what you read of each listed item. If you do not read an item, the report is not accepted.
- **Exact wording, in one round.** You judge **fidelity, never the finding**, and never severity. For any item not faithful or faithful in part, give the exact wording that would make it faithful, as an old string (copied from the file as it now stands, long enough to occur once in that file) and a new string, labelled F1, F2, …, with its file. Mark any optional fix as optional. Edits must stay within one line. Write each fix in the form **Fn.** `path` (Lnn), then "- Old: `…`" and "- New: `…`" on their own lines.

## Report
Begin "S0755–S0786 PART 5 VERIFIER REPORT". Open with your starting context and the State check. Then:
- **Edits table:** edit # · finding · source or home read · judgement · phrase · counter-evidence search · reason / exact fix. Write each row's number alone in its first cell (for example "#7").
- **VERIFY-FIRST table:** finding · defect exists (yes / no / in part) · evidence.
- **Restatements:** each place that does not carry its claim's wording, with the exact fix; then the places outside the Part's sites.
- **Dispositions table:** item · supported / not supported · phrase · reason (including the record's own account and the commit order).
- **R3:** your disposition.
- **Exact fixes:** F1, F2, … each with its file, old string and new string.
- **Summary:** counts (edits judged; faithful; faithful in part; not faithful; dispositions not supported).
- **Reading statement:** for each file and passage listed under "Files you may open", say read whole, read in part (which lines), or not read. If any listed item is not read, the report is not accepted (the Principal's decision 12:44:47Z).
- **Your own deviations:** any command that did not name each file by its full path written out literally, or any file opened outside the list; "none" if none.

End with **every file you opened and every search and command you ran**. Deliver the report once, as text. The Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-5.md`, with its sha256.
