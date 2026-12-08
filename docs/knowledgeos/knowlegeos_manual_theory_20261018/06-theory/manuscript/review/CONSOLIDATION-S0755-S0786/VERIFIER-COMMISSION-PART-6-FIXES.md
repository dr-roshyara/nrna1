# Consolidation S0755–S0786, stage 2 Part 6 fix round: settlement verifier (commission)

*2026-12-08. Rulebook v1.7 §6.5 item 2 (`03-methodology/RULEBOOK-v1.7.md`, in force). Instruction: `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**. Authority: the Principal's decisions 2026-12-08T12:44:47Z (Q3: your list is narrowed to each edit's home and reading, and you state that you read everything listed), 13:36:40Z (P1–P3: K-C items only), 15:04:53Z (the missed A1 lines to Part 6's fix round, by a rerun search), 15:09:06Z ("breaks A1" lines keep A1-recognized; P6-03 and P6-05 take A1-as-form), 17:48:30Z (Part 6's report accepted) and 17:49:32Z (the 96 listed rows only; a bare "A1" used as a citation stays; the verdict-shaped remainder carried; P6-143–P6-146 included).*

## Independence
You are not the editor (the Professor), not the author of any wording you verify (the Professors, the readers, the integration reviewer, the verifiers of Parts 1–6), not a reader or the integration reviewer of this consolidation, and you have verified no other Part or window. You are a fresh session. Independence here is process independence.

## State
The fix round is **committed** (`4034ed62c`), after the GE's gate passed (`4422f6561`, corrected `dbf11c926`). Before anything else, compute the sha256 of each file in the table with one `sha256sum` command naming each file by its full literal path, and compare; if any differs, say so and stop.

| File | sha256 |
|---|---|
| `06-theory/manuscript/BOOK-OUTLINE.md` | `7eb03781adf4b0023666d6d15d9360f60bbb822c30e2b17db3d819971d8fa41c` |
| `06-theory/manuscript/SUMMARIES/08.SUMMARY.md` | `7032ea97ebf9fad9043064bd7a8ec449a48425356a5f64641778c90fbbce5f71` |
| `06-theory/manuscript/chapter_03/03.09-what-executes.md` | `e29494514110cbd17d717733f4f719cea3f211ecb819cfc698b0beee5c280c28` |
| `06-theory/manuscript/chapter_03/03.99-change-log.md` | `27cdd683bd89df4f58e1121868ff70b621750c5592a3754f4e1858ed00613c20` |
| `06-theory/manuscript/chapter_08/08.00-index.md` | `bebe9e57e84002729ae208f19eef78cbabf495e843ce85ea14411559b6db31c0` |
| `06-theory/manuscript/chapter_08/08.06-independence-of-a-check.md` | `4bedf685cf1bc2f936e7407af24081fd92defd555e408f4289ed9c999ae3103b` |
| `06-theory/manuscript/chapter_08/08.105-three-book-extractions-as-review-lenses-and-a-restart-that-separates-participation-from-identity.md` | `98cbeae44ca29b0094b1fcb546eb26a12e20f709be291d61afd7d56dce74d830` |
| `06-theory/manuscript/chapter_08/08.106-two-book-extractions-and-an-integration-kernel-candidates-without-the-act-that-confers-standing.md` | `95f9cf1416695c77cabb63c95923ac7c4d73c694265d31cfe450737d7703be4e` |
| `06-theory/manuscript/chapter_08/08.117-retrieval-as-access-not-authority-human-authority-as-a-content-of-grants-and-one-utterance-recorded-as-two-acts.md` | `d9181f3963fce3149c71267ad4671e5dd807d36565ca72774f275e7800e4fb7b` |
| `06-theory/manuscript/chapter_08/08.120-a-verdict-is-not-a-decision-evidence-as-a-status-an-observation-acquires-and-absence-kept-from-non-existence.md` | `f38cfee9350d694ae7db3e4981ee9c7cd1a60535b1cc437ebc46c9ab7ab04fe8` |
| `06-theory/manuscript/chapter_08/08.123-a-small-constitutional-boundary-agreed-standing-derived-from-determinations-and-admission-as-authority-diverge-and-relational-identity-prescribed.md` | `c0ea5831a7b8cd657db0750411de7dbf9e81318b411e86eec65ef31dc0b549c9` |
| `06-theory/manuscript/chapter_08/08.126-a-typed-epistemic-state-vector-against-a-record-that-stores-no-state-governance-kept-non-probabilistic-agreed-and-models-as-entities-with-no-kind.md` | `720cf60e928f9f785a3652e21d1242c171dee2b6010539b97a87e1735d4c6a8d` |
| `06-theory/manuscript/chapter_08/08.127-authoritative-observed-inferred-kept-apart-agreed-smoothing-as-a-past-valid-time-at-a-later-cut-and-an-inference-ladder-that-accepts-without-an-act.md` | `12c139dc9955aa69a1a225509937e9435f9a7e90dabd815aa9a09c51b396bcd9` |
| `06-theory/manuscript/chapter_08/08.128-a-kernel-that-answers-before-inference-agreed-in-form-the-grant-as-authority-agreed-and-assessment-kept-apart-from-construction-and-decision.md` | `2f2e6312fc43be814c55ff8f8c4b31a857b4bd0d79419292a40ef5e800ad94d2` |
| `06-theory/manuscript/chapter_08/08.129-missing-prerequisites-against-typed-absences-agreed-in-part-context-in-the-key-against-a-governed-identifier-and-inference-kept-from-decision-with-an-accept-that-reaches-knowledge-without-an-act.md` | `87613cbe999507ced1f7c2647fd6f305b2cd5b5f146d6745330afb5165a4b3b1` |
| `06-theory/manuscript/chapter_08/08.130-a-constituted-problem-against-a-question-s-arguments-derived-structure-kept-from-the-record-agreed-and-method-not-authority-agreed-with-loss-margin-and-acceptance-outside-d.md` | `2ca967e8875971433f59d47e5ceb28af8b650c438709e7616ee54774fb2c08c5` |
| `06-theory/manuscript/chapter_08/08.134-knowledge-as-a-time-indexed-state-agreed-in-form-content-kept-from-authority-agreed-and-a-system-that-represents-its-own-boundary-agreed-in-direction-with-u.md` | `38ceaa385e4714655ff180f4894e136d55a428730a7696f0b4ec4fa8f8d30621` |
| `06-theory/manuscript/chapter_08/08.141-absence-states-and-information-measures-against-the-record-the-kernel-is-not-knowledge-agreed-in-direction-and-a-duplicate-counted-once.md` | `4c02f047a30f6305eae51e9777dd860f5e08cebecf7963cb6a1e013f81474475` |
| `06-theory/manuscript/chapter_08/08.142-a-minimal-record-any-regime-can-run-over-agreed-in-direction-a-truth-oracle-and-a-possible-worlds-kernel-a-divergence-and-unknown-split-in-form.md` | `4fc8dfe8fa3810684b67a86f3101b12b8df7886319fac2907e8ff51fa29fd287` |
| `06-theory/manuscript/chapter_08/08.143-kernel-preserves-regimes-reason-agreed-in-direction-with-a-kernel-that-also-evaluates-a-preservation-substrate-in-part-and-epistemic-attestation-in-form.md` | `46c91cc8a9d075341809442273478a72ea5b8fbc8efd4bbec4cef53215dd4825` |
| `06-theory/manuscript/chapter_08/08.145-status-functions-against-acts-under-grants-constitutive-speech-agreed-with-c1-constitute-knowledge-as-capacity-with-no-counterpart-and-a-corpus-that-records-no-links.md` | `5172f4ab4dab5980818c6e8ceb6619b99fbbdbcece01f834256699e54513204b` |
| `06-theory/manuscript/chapter_08/08.146-a-status-ladder-advanced-only-by-recorded-acts-agreed-with-a1-a-surviving-hypothesis-still-a-hypothesis-and-classification-kept-apart-from-its-sources.md` | `5fc3623ab69277fa2f46e0357ff94b929844372b6123e7316e123f9ddfcbc520` |
| `06-theory/manuscript/chapter_08/08.154-a-census-and-a-contradiction-map-status-only-by-a-recorded-act-agreed-five-refutations-one-voice-plurality-kept-from-contradiction-agreed-and-a-critique-asking-for-a-mathematical-core.md` | `b63e0c3e14d1ad1993ca2daa53bdb2c9290dd77d1950aa51850e17eb3cc3e2bb` |
| `06-theory/manuscript/chapter_08/08.178-an-instruction-that-a-finding-is-never-a-stop-condition-and-a-review-of-a-textbook-analysis-knowledge-as-an-attribution-and-a-kernel-by-intersection-that-is-not-placement.md` | `273cb0ad64e52d5422dac99eb0b7fdfd258ef47386058d346877aa21f87409c7` |
| `06-theory/manuscript/chapter_08/08.36-a-validation-layer-is-not-acceptance-and-a-strong-candidate-dropped-without-reason.md` | `dc730f8d508a6e27d8efec7053228a54005e6f7a382ed67175893f84dd696016` |
| `06-theory/manuscript/chapter_08/08.37-status-from-a-warrant-would-be-standing-from-evidence-and-a-verdict-engine-returns-to-the-kernel.md` | `fa73fa9c2393ae5323fa8c4be1311e438bf07d65c887d4209a6c38e5f9df7ed1` |
| `06-theory/manuscript/chapter_08/08.38-reliability-is-not-standing-one-chain-carries-four-axes-and-authority-has-three-meanings.md` | `3a4ca5fc9b009d223fd151db2109fd7a9f7f954a20179fb9fc430976937c6541` |
| `06-theory/manuscript/chapter_08/08.40-typed-absence-is-the-missing-reason-vocabulary-for-F-and-knowledgeos-does-not-own-authority.md` | `2936b9c8de1056be714491c095ede6254dc6996b13db896e37aae1315727df42` |
| `06-theory/manuscript/chapter_08/08.42-eleven-negations-have-no-floor-and-a-verification-law-would-make-justification-a-condition-of-standing.md` | `24f30b51b76b146562b31982da3a9b2f49ba0da0292bd0e16ebfb522b510561d` |
| `06-theory/manuscript/chapter_08/08.43-an-amendment-that-may-only-strengthen-and-a-gate-that-admits-without-a-recorded-act.md` | `612d18828dd31e1031ff7149ae762458969888dc96ae37f93553db4851e7014f` |
| `06-theory/manuscript/chapter_08/08.44-an-advisers-plan-recorded-as-convergence-and-an-engine-that-recognises-authority.md` | `6b1180e80ee4ee98c80af784d24147f7c73ca78455ab3aceed3bd659ef293116` |
| `06-theory/manuscript/chapter_08/08.45-the-assistants-words-recorded-as-the-hpas-and-a-closure-passed-by-reclassification.md` | `5b8e0c7f0a9f65cf54134f38ca68245fd6bf6b50df50c770920f4fad13a362b1` |
| `06-theory/manuscript/chapter_08/08.47-the-admitting-act-is-the-advisers-opening-sentence-and-the-missing-half-is-the-positive-one.md` | `2a164ec0395f67b9d8bda57815e82ccb078e255957591832e95ed2ce988b7114` |
| `06-theory/manuscript/chapter_08/08.48-a-truth-layer-proposed-and-withdrawn-and-a-bounded-context-that-is-a-subject.md` | `91dd0273c188635d58ecb8542dc8ac5d8d26124e91fd47eeea4ae1f920c9f32a` |
| `06-theory/manuscript/chapter_08/08.49-a-system-that-grows-wisdom-has-no-actor-and-authority-as-the-claimant.md` | `9d739098f46314cbfa3a4ea283245efd5cfc6dc796a51f392ba367399fa15c01` |
| `06-theory/manuscript/chapter_08/08.50-wisdom-as-a-process-and-a-producer-that-registers-its-own-adoption.md` | `329fa16da255d26a67c815404db99e820e6b90d702aaa850bf6450a56724c5ee` |
| `06-theory/manuscript/chapter_08/08.52-zero-as-self-limitation-six-families-from-one-lineage-and-a-gate-passed-by-the-producers-sentence.md` | `2b19a4708f34635a9793997ec8f92732e26d2c7f9c4258fdd49ceddc99cb100e` |
| `06-theory/manuscript/chapter_08/08.63-the-smallest-coherent-knowledgeos-asked-without-a-pool-and-estimates-withdrawn-as-unmeasured.md` | `2ef6a49674060c29cf74d587da27fab6907a7568694b90f714bfd70968e26e0e` |
| `06-theory/manuscript/chapter_08/08.64-a-kernel-declared-complete-projections-called-viable-and-a-reported-benchmark-that-refuted-its-own-grammar.md` | `ace1cacdaf3f47b2a6b0902fdc1516e1698df208e45aed082ce272a910da08d8` |
| `06-theory/manuscript/chapter_08/08.65-semantic-accuracy-is-not-epistemic-correctness-and-a-projection-rejected-by-the-next-answer.md` | `5ed9bc31fe11f8ed818afa3a5fa05c6d98abf4328906b5b52845c6c2f329c7ba` |
| `06-theory/manuscript/chapter_08/08.84-a-second-adviser-takes-the-first-advisers-sentence-as-the-users-and-weighs-evidence-by-number.md` | `9fde018894becd318a0b5ed09e33ff8d13b839631f6066d4e3a37530274356ff` |
| `06-theory/manuscript/chapter_08/08.99-change-log.md` | `35b8cb8b4d85555218ad2abcdaea0977ee73eb5ee178a00313e28dcbc5f36636` |
| `06-theory/manuscript/chapter_09/09.09-is-trust-a-primitive.md` | `f64c169971753177d8d1fb6b522c2423e410fd121ec18e2f88355a3b5cbf0f2e` |
| `06-theory/manuscript/chapter_09/09.99-change-log.md` | `1438a786dcf8ebd0703072cbc652c6cc575868f4aa86e6b079ece35ae7d3a00a` |
| `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/SETTLEMENT-DIFF-PART-6-FIXES.txt` | `0e8504d888b9195fb391ad27ac6c8b94c156cf219eb74aeb11ed6c27e32abd2f` |
| `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-6.md` | `065cd4c036e0bb6b0b0b0615dc2f6feb4c06b7f1de10abc639f8f3714110163f` |

For the before-text use `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/SETTLEMENT-DIFF-PART-6-FIXES.txt`, whose "-" lines are the text before the fix round. **Scope:** the 96 rows P6-51–P6-146 of `STAGE2-PART-6-RERUN-LIST.md` §3 (91 edits, 5 non-edits), the verifier's F5, F6 and F7 (both sites), and the record `STAGE2-PART-6.md` §7. All are K-C.

## Files you may open: only these, and you must read all of them
All paths are under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/`.
1. **Method:** `03-methodology/RULEBOOK-v1.7.md` at §4 (with L159 whole) and §6.5; `03-methodology/REVIEWER-INSTRUCTIONS.md`, section **Settlement verification**, whole.
2. **The list and the record:** `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-6-RERUN-LIST.md`, whole; `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-6.md` §7 (L157 to the end), whole; `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/SETTLEMENT-DIFF-PART-6-FIXES.txt`, whole and untruncated, in pages with the Read tool (offset and limit).
3. **The fixes' source:** `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-6.md` at "Exact fixes" (F5, F6) and `06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-SUPPLEMENT-PART-6.md` at (b) (F7).
4. **The homes of the readings:** `06-theory/manuscript/chapter_01/01.06-nothing-but-an-act-confers.md` (whole: the readings of A1) and `06-theory/manuscript/chapter_09/09.12-evaluator-inputs.md` (§9.12.4, L55–64).
5. **Each row's own line and claim:** for each row, its file (in the State table) at the row's line, and the claim (numbered header and whole body) that holds it; where the line is in a .1, .3, front-matter, index, map, summary or outline row, that block or row whole together with the claim it restates, opened by its full path found through `06-theory/manuscript/chapter_08/08.00-index.md` by `grep -F`.
6. **The change-log rows:** `06-theory/manuscript/chapter_03/03.99-change-log.md` L9, `06-theory/manuscript/chapter_08/08.99-change-log.md` L521 and `06-theory/manuscript/chapter_09/09.99-change-log.md` L232, whole.
7. **Tools**, each by its full path, writing only to your session scratchpad: `tmp/tools/claim_copies_check.py`, `tmp/tools/inbound_citations.py` (with `--root` the lane root) and `tmp/tools/line_ref_check.py`. You may open each file:line those tools list.

## Never
- `00-access/`.
- no `git` command of any kind (no log, show, diff, blame, archive or commit listing).
- The other readers' reports: `REPORT-B.md`, `REPORT-D.md`, `REPORT-D2.md`, and their SHA256 files.
- `VERIFIER-REPORT-PART-5.md`, `VERIFIER-SUPPLEMENT-PART-5.md`, `VERIFIER-SUPPLEMENT-2-PART-5.md`, and every verifier report or supplement other than the two passages of item 3.
- The readers' and the integration's commissions (`COMMISSION-*.md`, `INTEGRATION-COMMISSION.md`), `SCOPE.md`, `REVIEWER-NOTE.md`, `C3-TERMS.tsv`, `QUALIFIER-PART-A.txt`, `DISPATCH-RECORD-PROFESSOR.md`, `READER-USAGE-PROFESSOR.tsv`, and any `HANDOVER-*.md`.
- Any other review folder or file in one.
- `02-FILES.jsonl`; the decision record.
- Any corpus file: the fix round cites no source, so you open none. Any source listed in `EXCLUDED-CORPUS.tsv` at the lane root, and any `…-duplicate.md` copy.
- These sources: S0155, S0156, S0157, S0161, S0170, S0174, S0233, S0249, S0414, S0422, S0434, S0447, S0458, S0461, S0478, S0487, S0489, S0491, S0531–S0533, S0537–S0551, S0584, S0631, S0681, S0689, S0690, S0701, S0702, S0705, S0714, S0717, S0722, S0713's second file, S0732, S0742, S0756, S0762 and S2444.
- **No glob, no recursive search, no directory listing** over corpus or book folders. **Find filenames by fixed-string search (`grep -F`), never by a regex.** No `cd`; no path, value or command output held in or built from a shell variable or loop variable; **no loops, even empty ones**. A file you may not open, you may not search.
- Edit nothing.
- No corpus or book text to any outside service.
- Persons by role, never by name.

## Task
- **Each row** P6-51, P6-52, P6-53, P6-54, P6-55, P6-56, P6-57, P6-58, P6-59, P6-60, P6-61, P6-62, P6-63, P6-64, P6-65, P6-66, P6-67, P6-68, P6-69, P6-70, P6-71, P6-72, P6-73, P6-74, P6-75, P6-76, P6-77, P6-78, P6-79, P6-80, P6-81, P6-82, P6-83, P6-84, P6-85, P6-86, P6-87, P6-88, P6-89, P6-90, P6-91, P6-92, P6-93, P6-94, P6-95, P6-96, P6-97, P6-98, P6-99, P6-100, P6-101, P6-102, P6-103, P6-104, P6-105, P6-106, P6-107, P6-108, P6-109, P6-110, P6-111, P6-112, P6-113, P6-114, P6-115, P6-116, P6-117, P6-118, P6-119, P6-120, P6-121, P6-122, P6-123, P6-124, P6-125, P6-126, P6-127, P6-128, P6-129, P6-130, P6-131, P6-132, P6-133, P6-134, P6-135, P6-136, P6-137, P6-138, P6-139, P6-140, P6-141, P6-142, P6-143, P6-144, P6-145, P6-146: judge **faithful**, **faithful in part** or **not faithful**.
  - Quote the phrase you read, and record what you searched for counter-evidence and its limit.
  - **The reading.** Is the reading the row names (A1-recognized, A1-as-form; §1.6 and §9.12 L59) the one the line's own claim needs, under the Principal's rule: A1-recognized is the default, including a line that says a design breaks or contradicts the book's rule; A1-as-form for a line about what D's record shows; A1-de-jure only for a line that weighs A1 as a norm against another norm or says what ought to be? Name any row that, by that rule, needs another reading.
  - Where "standing" became "recognized standing", does the line still say what its claim says? Does the edit keep the line's other qualifications, scope, conditions and modals, and does its "was" annotation give the old words exactly?
  - **P6-61** (the as-form wording, as P6-07 and F5) and **P6-62** (the label added) change more than the label: judge their wording.
  - **P6-143–P6-146** come from a pattern the Professor added ("breaks A1" / "contradicts A1"): judge them like the others.
- **The non-edits** (the five rows the list marks non-edit): is "non-edit" right for each line?
- **F5, F6 and F7:** are they applied as the report and the supplement give them, and does each line still read correctly?
- **The record's §7:** say whether it states the narrower de jure ground (lines that weigh A1 as a norm or say what "ought" to be), the correction of the cite "entry 52a" (Rulebook §4 L159 for a change log's "before" text, and the hand check of the "after" cells), its deviations and its carry list as they are.
- **The flag dispositions (record §7):** rerun `claim_copies_check.py` on the changed sections; say whether each disposition of a flag on a changed line is **supported**; for the "carried" ones, whether the qualifiers were already absent before the fix round (from the diff's "-" lines); for the change-log rows, read the "after" cells by hand.
- **The carry list:** say only whether the record lists it (the verdict-shaped bare "A1" remainder, §1.13 L48, §8.37 L99 with P6-90, the quotation at §3.9 L118, "§4.4" at §8.42 L38). Any A1 line without a reading that you meet and that the carry list does not cover: list it as a **promotion candidate**; do not fix it.
- **R3:** for the rows whose line is a claim header (find them from the claims you read), run `inbound_citations.py` on those claims; name any line outside the fix round that restates the changed wording and has no disposition.
- **The gate and the commit:** say whether the record states the gate's pass as your files show it.
- **Read everything listed.** You must read everything listed, and state, in the reading statement, what you read of each listed item. If you do not read an item, the report is not accepted.
- **Exact wording, in one round.** You judge **fidelity, never the finding**, and never severity. For any row not faithful or faithful in part, give the exact wording that would make it faithful: an old string (copied from the file as it now stands, long enough to occur once in that file) and a new string, labelled F1, F2, …, with its file. Mark any optional fix as optional. Edits stay within one line. Write each fix in the form **Fn.** `path` (Lnn), then "- Old: `…`" and "- New: `…`" on their own lines.

## Report
Begin "S0755–S0786 PART 6 FIX-ROUND VERIFIER REPORT". Open with your starting context and the State check. Then:
- **Sites table:** row ID · reading named · claim read · judgement · phrase · counter-evidence search · reason / exact fix. Write each row's ID alone in its first cell (for example "P6-61").
- **F5, F6, F7** and **the record's §7:** your judgement of each.
- **Dispositions table:** item · supported / not supported · phrase · reason.
- **R3:** your disposition.
- **Promotion candidates.**
- **Exact fixes:** F1, F2, … each with its file, old string and new string.
- **Summary:** counts (rows judged; faithful; faithful in part; not faithful; dispositions not supported).
- **Reading statement:** for each file and passage listed under "Files you may open", say read whole, read in part (which lines), or not read; end with the words "read everything listed" if, and only if, you did.
- **Your own deviations:** any command that did not name each file by its full path written out literally, any loop, `cd` or shell variable, or any file opened outside the list; "none" if none.

End with **every file you opened and every search and command you ran**. Deliver the report once, as text. The Governance Engineer saves it verbatim as `VERIFIER-REPORT-PART-6-FIXES.md`, with its sha256.
