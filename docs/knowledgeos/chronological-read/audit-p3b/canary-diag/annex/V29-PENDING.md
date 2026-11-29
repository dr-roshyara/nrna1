# v2.9 text: items carried from engineering reviews (G1, G-LOG-0110)

Items the v2.9 addendum text must contain, collected during engineering. Each names its source.

| # | Item | Source |
|---|---|---|
| P-1 | Cause-mapping entry for the new string `R7-W W5 batch: <path> ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers` (class to be pre-registered; candidate S or D, since it indicates post-assembly tampering or an orchestrator defect) | H1AB-REVIEW M1; package v4.1 H3 "cause mapping" |
| P-2 | W5 text: the assembled batch is bound by the witness (assembly files = hashes printed at the last ASSEMBLED and FINAL-VALIDATED markers, checked at verify time), replacing the agent-attested S3-LINT binding. State the trust: the printed hashes are as honest as the orchestrator's marker command (same trust as units-validated and freeze-final) | H1(b) commit `51b5223f0`; H1AB-REVIEW §4 observation |
| P-3 | Optional engineering: compare the run-file input hashes printed at ASSEMBLED with the live run files at verify time (as already done for UNIT files) | H1AB-REVIEW M2 (optional) |
| P-4 | R7:630 reworded: acknowledgement tokens are checked on the reader trailer only; no agent field | H1(a) commit `117d9fa40` |
| P-5 | Contract text for H1(c): remove the claim-evidence file and K-key (R7:247), amend W6 wording (R7:69), R7:130 (run id of refs), R7:492 (permitted writes); state the verifier-side search, the codes and their precedence (RUN-NOT-READING listed but unreachable), the `claim_matches` report key (sanitized), and the known weak spot (timeline and d4/d5 claims with empty `fields`) | H1(c) `63b385a7c`; H1C-REVIEW §7 |
| P-6 | Document: `states[sid]` is per source, last reading run wins (inherited, unchanged) | H1C-REVIEW §1 |
| P-7 | State that the R6 claim-evidence and S3-LINT paths remain R6-only (p3b_s5_r6*.py untouched) | H1C-REVIEW §4 |
| P-8 | Pre-existing: an unhashable `fact_id` (list/dict) raises in `facts_index`; covered by H3 parse robustness (row 68) | H1C-REVIEW §3 |
| P-9 | Cause-mapping entries: the R7-E `[PARSE]` family (malformed JSON line, not UTF-8, record/fact not an object, non-scalar source_id/fact_id, facts or pair_evidence_checks not a list, malformed pair check) = retirable agent failures; R7-U `stage2_dispositions[*].hit_key` untyped = a non-copied anchor carrying an S-id (own cause, distinct from a genuinely untyped location); the tool-artifact refusal (`MalformedToolArtifact`) = class S, non-retirable | H3HKP-REVIEW §3 |
| P-10 | Document: [PARSE] failures sit in the E predicate, which is cleared to U when the transcript archive is absent (W = U, E = U by design); and "record i" counts parsed records, not file lines | H3HKP-REVIEW finding 6 |
| P-11 | Docstring nit: r7_evidence module text still says "agent READ-LOG"; the READ-LOG is reader-written (tool artifact) | H3HKP-REVIEW §2 |

## Resolution of the v2.9 draft's OPEN items (orchestrator, 2026-10-01)

| OPEN | Resolution |
|---|---|
| 1, 2 | filled at the merge (group C): the v2.9 sha, the adopting G-LOG and the pinned v2.8 verifier commit |
| 3 | decided by package v4.1 H1 (G-LOG-0110): `later_*` lists are candidates, filtered by verifier-derived precedence; T74's expected result changes accordingly (group B2) |
| 4, 5, 7, 10, 11 | engineering details, fixed by the implementing group and listed in v2.9 before G3 |
| 6 | row 4 (adopted) is enforced: a SYNTHESIS run's permitted writes exclude file-reading-records.jsonl (a residual write is W8) — group B5 |
| 8 | PROPOSED class S for the W5 assembly-binding string (post-assembly tampering or orchestrator defect); binding only through the human's G3 approval of the v2.9 text |
| 9 | PROPOSED class A2 for the [PARSE] family (the existing "R7-E except W6" row); binding only through G3 |

| P-12 | Annex must NAME the field for rev3 §13.10a's structural "X as a mechanical definition" (rev3 names none, :1034, :1047-1052) and add it to the verifier's optional hashed test-plan fields | B1-REVIEW finding 1; B1 fix (d) |
| P-13 | Annex/"Changed" text: the agent-facing schema string `p3b_s5_prepare.py:152` (= rev3:319) still lists `test_plan_sha256 (if TEST-DEFINED)`; under v2.9 the field is verifier-derived and no longer an agent field (scope: HYPOTHESIS and STRUCTURE-CANDIDATE only, rev3 :319, :901, :954). The code string is not edited because it may feed frozen slices | B1-REVIEW finding 3 |
| P-14 | Annex: persisted `later_*` lists are agent CANDIDATES; the verifier reports the entries it drops (report key `derived_positions.later_dropped`); downstream readers (audit, §21) subtract them | B2-REVIEW finding 2 |
| P-15 | PROPOSAL for G3 (rule change, not engineering): a minimum anchored-quote length (a 1-character quote anchors almost anywhere); value to be stated in v2.9 for the human's approval | B2-REVIEW finding 3 |
| P-16 | Cause-mapping: B2's new/reworded strings (row 14, 17, 19, 20, D-5, D-6) and the two removed R7 strings (lateness; position ≠ derived) must be reflected in the §2.8b mapping | B2 report; B2-REVIEW finding 6 |
| P-17 | Scope note: the agent-output annex governs AGENT-authored records; the tool-written Annex E EMPTY object keeps its frozen `author_role` (EMPTY-OBJECT v1); the verifier fails that role on a non-EMPTY label | B3 fix `00d4e163a` |
| P-18 | Reconcile in the merge (group C): (i) `superseded_by_sources` stays {source_id, position-optional-ignored} (row 7a does not list it; row 22 says the agent stops writing position) — correct the v2.9 draft's "closed {source_id}"; (ii) row 7a implemented as "unknown key fails"; the draft's required-key columns are verified by the two-way reachability test; (iii) external_correspondence required-ness; (iv) PROPOSED:<NAME> grammar and empty topics list; (v) cause-mapping registration of all B3 strings (OPEN-7) | B3 report open points |
| P-19 | G-01 at R7: an F-id is allowed only inside an anchored quote at the six locations (same strip as row 11b); rev3's G-01 "no F-ids in layer A" is unchanged as a rule — only its quote exemption is narrowed (stricter). For G3 approval as part of the v2.9 text | B4-REVIEW finding 6; `b99560f17` |
| P-20 | Verdict semantics: with no witness (W = U), anchoring-dependent layer-A findings (S3/G-12 pointer phrases, G-12 register statements, G-01 F-ids at the six quote locations) are U notes `UNDETERMINED (no witness): …`, never F; register ids, S-id ranges, quarantine stay F | B4-REVIEW finding 1; `b99560f17` |
| P-21 | Open (not engineered): homoglyphs and U+2011 in pointer phrases; "owning run" read as any reading run of the label (as quote_violations); state in v2.9 or decide at G3 | B4 reports |
| P-22 | `audit-p3b/impl/canary_precheck_v28.py` is historical (v2.8 evidence tool) and no longer runs on this branch (prepare now requires a served model id). It is NOT edited; a new v2.9 pre-check tool is written with the rehearsal/canary briefs | B5-REVIEW MATERIAL-1 |
| P-23 | Ordering guard (group C): `prepare` refuses unless the frozen addendum contains the §3.5 annex and the R7-ANNEX markers, so B5 prompts can never be dispatched against the pre-v2.9 text | B5-REVIEW MINOR-2 |
| P-24 | Operator briefs (rehearsal, canary) must pass `--model-id` to `prepare` | B5 report |
