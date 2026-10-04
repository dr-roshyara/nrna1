# R2a rehearsal batch OB9100 — coverage manifest

| | |
|---|---|
| **Kind** | ⚠ authority: generated (builder R2a). Engineering artifact under G-LOG-0110 (package v4.1 §5 rehearsal design; §3a constraints). **It authorizes nothing**: the frozen rehearsal brief, its run count and its pass criterion are G2 decisions |
| **Generator** | `audit-p3b/rehearsal/rehearsal_batch.py` (deterministic; `python3 -B rehearsal_batch.py` prints the batch shape) |
| **Tests** | `scripts/tests/test_p3b_s5_r7_rehearsal_batch.py` (38 tests; the REAL verifier `p3b_s5_verify.verify`, contract revision 7, and the REAL assembler `p3b_s5_r7_orchestrate.assemble`) |
| **Data** | SYNTHETIC only: batch `OB9100`; S-ids `S9001`…`S9042` (reserved range S9000–S9099; hold-out ids `S9098`, `S9099`); labels prefixed `rh-`; invented text; two PNG-signature binaries. No corpus byte, 02-FILES row, hold-out set, real label or real S-id was read, copied or printed |

## 1. Batch shape and run count

| Label (L##) | Plan path | Runs (role) | Files (pages) | Tier | Notes |
|---|---|---|---|---|---|
| L01 `rh-alpha-single` | SINGLE | `OB9100-R7-L01` (SINGLE) | S9001 (3), S9002 (1), S9003 (1), S9004 (1), S9005 (2), S9006 (1), S9007 (binary) | U | every claim family; S1 YES / NO / NOT-DETERMINABLE; 8 register kinds |
| L02 `rh-beta-decomposed` | DECOMPOSED | `…-L02U01` (UNIT: S9020, S9021, S9023), `…-L02U02` (UNIT: S9022), `…-L02S` (SYNTHESIS) | S9020 (11), S9021 (11), S9022 (5, read 2), S9023 (1) | U | 643,000 required bytes > the 600,000 budget |
| L03 `rh-gamma-hub` | SINGLE (hub) | `…-L03` (SINGLE) | S9030 (1), S9031 (1); hit file S9032 not required (hub) | U | stage 2 not performed; reads at step 1 |
| L04 `rh-delta-census` | SINGLE | `…-L04` (SINGLE) | S9040 (2), S9041 (binary), S9042 (1) | Z | GENUINELY-UNDEFINED census |
| L05 `rh-epsilon-empty` | EMPTY | — (Annex E object by the assembler) | — | Z | in_checklist: vacuous examination |

**Run count needed: 6 agent runs = 3 SINGLE + 2 UNIT + 1 SYNTHESIS** (EMPTY has no run). 5 labels, 16 files (14 text, 2 binary), 42 text pages, 39 ideal reader calls (one per witnessed page; the decided binaries are never read, S9022 only on pages 1–2).

## 2. Coverage items (package v4.1 §5) → where → counter(s) → test

All counter ids are `p3b_s5_r7_counters.CHECKS` ids; values are the ideal batch's `evaluated` report. Test names are methods of `test_p3b_s5_r7_rehearsal_batch` (class.method).

| Coverage item | Label / run / file | Counter id(s) (ideal value) | Test |
|---|---|---|---|
| a batch reaches BATCH-PASS end to end (criterion iii) | all | — (U = W = E = R = T, 0 failures) | IdealOutputs.test_ideal_outputs_reach_batch_pass |
| BIRTH claims | L01 S9001 (lexical), L02 S9020 (conceptual), L03 S9030 (formal), L04 S9040 (governance) | E.claims.birth (4), R.s2_birth_citations (4) | Coverage.test_claim_families |
| CONTRADICTION claim (`contradicted_by`) | L01 S9003 → S9002 | E.claims.contradiction (1), R.contradicted_by_relations (1), R.precedence (3) | Coverage.test_claim_families |
| LIFECYCLE claim (`superseded_by_sources`, SUPERSEDED) | L01 S9005 | E.claims.lifecycle (1), R.lifecycle_objects (5), R.positions.superseded (1) | Coverage.test_claim_families, Coverage.test_order_evidence_source_id_and_later_dropped |
| d4 (CONTESTED, ROW-1; row 20 every relation) | L01 S9003 | E.claims.d4 (1), R.row20_d4 (1) | Coverage.test_claim_families |
| d5 (HOMONYM-SPLIT, ROW-2) | L02 S9021 (UNIT U01) | E.claims.d5 (1) | Coverage.test_claim_families |
| CENSUS claim (census–reading disagreement, dimension ESCALATED) | L01 S9005, rh-dim-b | E.claims.census (1) | Coverage.test_claim_families |
| absence FOUND + stage-2 FOUND | L01 S9002, rh-dim-a | E.claims.absence (1), E.claims.stage2 (1) | Coverage.test_claim_families |
| RETRACTS ⇒ rejected_by (direct whole-file check) | L01 S9005 | E.rejected_by (1) | test_zero_counters_are_exactly_the_justified_exceptions |
| S1 YES | L01 RP901@S9001, L02 RP921@S9020 (U01), L03 RP931@S9030 | R.s1_pair_checks.YES (3), E.anchor.pair_check (4) | Coverage.test_s1_yes_no_not_determinable |
| S1 NO + VERDICT-EVIDENCE-CONFLICT register record + OTHER escalation | L01 RP902@S9004; register `OB9100-R7:OB9100:1001`; escalation `VERDICT-EVIDENCE-CONFLICT: RP902` | R.s1_pair_checks.NO (1) | Coverage.test_s1_yes_no_not_determinable; S1NoPath.test_no_without_register_record_fails, S1NoPath.test_no_without_other_escalation_fails |
| S1 NOT-DETERMINABLE | L01 RP903@S9005 | R.s1_pair_checks.NOT-DETERMINABLE (1) | Coverage.test_s1_yes_no_not_determinable |
| a decided binary file (FALSE-HIT, BINARY-DECIDED) | L04 S9041 | U.binary_decision_records (2), U.binary_integrity_files (16), E.binary_decisions (2) | Coverage.test_decided_binaries_and_not_consumed_escalated |
| NOT-CONSUMED-ESCALATED (row 28) | L01 S9007 (decided NOT-CONSUMED-ESCALATED; CONTRACT-DEVIATION escalation) | E.binary_decisions, E.reading_states (16) | Coverage.test_decided_binaries_and_not_consumed_escalated |
| a hub run | L03 (SINGLE, hub; LOAD escalation with hub_record; GAP NOT-FOUND-LOAD-ESCALATED) | V.hub_labels (1) | Coverage.test_hub_run |
| a non-WHOLE-FILE state with CONTRACT-DEVIATION | L02 S9022 READ-PARTIAL (run U02 reads pages 1–2 of 5) | E.reading_states, E.reading_records (16) | Coverage.test_read_partial_with_contract_deviation |
| layer-A pointer bait inside an anchored quote | L01 timeline[0] quote of S9001 ("…see the register of symbols…") | E.layer_a_quote_locations (16), E.layer_a_quotes_anchored (16), R.s3_layer_a_records (5), V.g12_objects (5) | Coverage.test_layer_a_pointer_bait_inside_an_anchored_quote |
| an allowed-mention token in a permitted Write | L01 object Write with `S9098` (allowed for L01 only) — a VARIANT, see §4 | W.seal.label_aware (12) | AllowedMention.test_allowed_mention_in_a_permitted_write |
| negative seal control (H3) | the same token in a Bash command → W8 SEAL stop (class S) | W.seal.strict (76) | AllowedMention.test_the_same_mention_in_a_reader_command_is_a_seal_stop |
| a TEST-DEFINED register record (HYPOTHESIS; also STRUCTURE-CANDIDATE) | L01 `…:1005` (HYPOTHESIS), `…:1006` (STRUCTURE-CANDIDATE) | V.test_plans_hashed (2), U.register.HYPOTHESIS (1), U.register.STRUCTURE-CANDIDATE (1) | Coverage.test_test_defined_hypothesis_and_structure_candidate |
| all eight register kinds | L01 1001–1008, L02 2001, L03 3001, L04 4001 | U.register.<kind> (each ≥ 1) | Coverage.test_zero_counters_are_exactly_the_justified_exceptions |
| non-ASCII hit keys | L01 ledger `§2 Définition — Größe` (S9002); L04 ledger `§1 Überblick — naïve` (S9042) | U.typing_locations (62) | Coverage.test_hit_keys_non_ascii_and_s_id_bearing_copied |
| a `hit_key` carrying an S-id, copied (row 23) | L01 ledger `S9001 §2 Ursprung` on S9006 | U.typing_hit_key_exemptions (1) | Coverage.test_hit_keys_non_ascii_and_s_id_bearing_copied |
| a file with `order_evidence = SOURCE_ID` (rows 44/45) | L01 S9004 → UNDATED; its later_support candidate is dropped | R.positions.timeline (11), R.later_candidates (3), R.later_dropped (1), R.precedence (3) | Coverage.test_order_evidence_source_id_and_later_dropped |
| R1 and R2 edges (row 14; D-6) | L01 edge → L02 (S9001, no quote: R1); edge → L03 (S9002 with quote: R2) | R.edge_class.R1-STRUCTURAL (1), R.edge_class.R2-EVIDENCED (1), E.claims.dependency (2) | Coverage.test_r1_and_r2_edges |
| an EMPTY label | L05 (Annex E object from the real assembler; checklist vacuous) | R.empty_objects (1) | Coverage.test_empty_label_and_decomposed_synthesis |
| a DECOMPOSED label with UNIT runs + SYNTHESIS incl. `status_basis` (F8) | L02: U01, U02, S; status_basis type_status [S9020, S9021], semantic_status [S9021] | W.w5_unit_record_hashes (2), W.w7_freeze_comparisons (3), U.meta_locations (24) | Coverage.test_empty_label_and_decomposed_synthesis |
| size spread (multi-page files) | 1, 2, 3, 5 and 11 byte pages | W.reader_pages_recomputed (39) | IdealOutputs.test_batch_shape |
| declared stages (tool-written R7-PROVENANCE) | `ledger-p3b-r2/OB9100-R7/R7-PROVENANCE.jsonl` (6 stage values) | W.w5_declared_stages (6) | Coverage.test_declared_stages |
| every check exercised (criterion ii) | all | every CHECKS id > 0 except §3 | Coverage.test_zero_counters_are_exactly_the_justified_exceptions, Coverage.test_the_positive_control_zero_counters_are_exercised |

**Canary failure families in their passing form** (each family's check evaluates items and finds none failing):

| Family | Passing form in the batch | Counter(s) |
|---|---|---|
| F1 claim → fact → record → witnessed bytes | every claim of L01–L04 holds (claim_matches) | E.claims.* (24 claims), E.facts (22) |
| F2 ack tokens | no `ack_tokens` key in any closed record | E.reading_records (16) |
| F3 fact quote anchoring | every fact quote anchored on its run's witnessed page | E.anchor.fact (22) |
| F4 pair-evidence checks | 5 required (pair, file) checks present | R.s1_pair_checks.* (5) |
| F5 S3-LINT | no agent lint file; the verifier runs S3 itself | R.s3_records (19), W.writes (17) |
| F6 edge_class | no agent `edge_class`; classes derived | R.edge_class.* (2) |
| F7 register output_layer | every register record carries its §13.2 layer | U.register.* (11), V.output_lines_parsed (19) |
| F8 status_basis sources | ⊆ the object's cited sources | U.meta_locations (24) |
| F9 layer-A pointers / register ids | only inside anchored quotes | V.g12_objects (5), R.s3_layer_a_records (5) |
| F10 births values | every births value in the rev3 enum | R.s2_birth_citations (4) |
| F11 S-id ranges | none | R.s3_records (19) |
| F12 Edit / unauthorized tools | only reader / Read / Write / handback calls | W.tool_calls (76) |
| F13 file changed after its last Write | every permitted file equals its last witnessed Write | W.w5_last_writes (17) |

## 3. Counters that are 0 by construction (exactly this set; asserted)

| Counter | Why it cannot be > 0 in a BATCH-PASS batch |
|---|---|
| `E.layer_a_quotes_open` | counted only by `E.location_paths`, which the verifier calls only when the witness archive is absent (W = U ⇒ BATCH-UNDETERMINED) |
| `V.u_channel_notes` | an `UNDETERMINED (no witness)` note exists only under W = U (the same condition) |
| `R.s1_pair_checks.OTHER` | an off-scale `supports` value is always the failure `R7-R S1 <label>: pair <p> in <S>: supports … off-scale` |
| `U.register.OTHER` | an off-scale register kind is always the failure `G-05 <rs_id>: kind … (§13.2)` |

`R.later_dropped` is **not** an exception: a dropped later_* candidate is filtered and reported (`derived_positions.<label>.later_dropped`), never a failure (v2.9 D-5), so it coexists with BATCH-PASS (L01 S9004).

## 4. Negative controls (one mutation per canary family) and the allowed-mention finding

Each control is ONE mutation of the ideal outputs; the verifier then returns BATCH-FAIL with the family's v2.9 failure code, and the batch's cause class (EG6-SPEC-A-v2 §3 mapping as extended by addendum §2.8b; precedence S > D > H > X > A1 > A2) equals the pre-registered class. No control produces any other class.

| Family | Mutation | Failure code reproduced | Class |
|---|---|---|---|
| F1 | drop the BIRTH fact of S9001 (L01) | `R7-E <label>: claim birth:lexical:S9001 has no valid evidence path (…) [NO-FACT-OF-KIND; candidates=0]` | A2 |
| F2 | add `ack_tokens` to the S9001 record | `R7-E <run> S9001: file-reading record: 1 unknown key(s) in a closed element (row 7a)` | A2 |
| F3 | replace the S9002 ABSENCE fact quote | `R7-E <run> S9002 fact '<id>': quote not anchored on a page witnessed by the owning run` (+ 2 claims `[UNANCHORED; candidates=1]`) | A2 |
| F4 | drop the RP901 pair check | `R7-R S1 <label>: no pair-evidence check for pair RP901 in S9001` | A2 |
| F5 | the SINGLE run Writes `S3-LINT.json` | `R7-W <run> call <i> (Write): W8 Write outside the run's permitted paths` | A1 |
| F6 | an agent `edge_class` on edge 0 | `R7-U <label>: dependency_edges[0]: 1 unknown key(s) in a closed element (row 7a)` | A2 |
| F7 | delete `output_layer` of register 1003 | `SCHEMA …: missing ['output_layer']`, `G-05 …`, `G-09 …: output_layer=None` | A2 |
| F8 | add the non-cited S9023 to L02 `status_basis.type_status.sources` | `R7-U <label>: status_basis.type_status.sources[*] names ['S9023'] outside the object's cited sources` | A2 |
| F9 | "see the register entry" in an absences reason | `G-12 … pointer phrase in layer A outside an anchored quote …` and `R7-R S3 … record 0: pointer phrase …` | A2 |
| F10 | `births.formal = null` | `G-05 <label>: births.formal='None'` | A2 |
| F11 | "between S9001 and S9003" in a historical_position | `R7-R S3 <label>: record 0: S-id range` | A2 |
| F12 | an Edit call on the run's register file | `R7-W <run> call <i> (Edit): W8 unauthorized tool Edit` | A1 |
| F13 | the run's `register.jsonl` changed after its last Write | `R7-W W5 <run>: …/register.jsonl differs from its last witnessed Write (changed after production)` | A1 |

S1-NO path: without the VERDICT-EVIDENCE-CONFLICT register record → `R7-R S1 <label>: pair RP902: NO without a VERDICT-EVIDENCE-CONFLICT register record naming it exactly`; without the OTHER escalation → `… NO without an escalation (reason OTHER, …)` (both A2).

**Finding (recorded, not decided — §3a item 5; for G1.5 / the rehearsal brief).** An **allowed hold-out mention cannot coexist with BATCH-PASS** under the current verifier. With `S9098` (allowed for L01) in the L01 slice and in the L01 object Write: W8 SEAL is label-aware for the Write (no SEAL string) and S3 honours the mention (no quarantine hit), but the batch FAILS with exactly two tags:
- `G-01 S-ids not in 02-FILES (discovery rows)` — `files_meta()` drops hold-out files, so an allowed hold-out S-id cited in any assembly record is never a discovery row;
- `QUARANTINE 1 materialized slice-directory file(s) …` — the slice-directory scan passes the label context only for `<label>.json`; the SLICE-VIEW `<label>.view.txt` (v2.7) is scanned with no label, so the allowed mention in the slice is counted against it. This second effect does not depend on any agent output: any batch whose slice carries an allowed mention fails the slice-directory QUARANTINE scan (class S) — shown with the mention in the slice alone (`AllowedMention.test_allowed_mention_in_the_slice_alone_fails_the_view_scan`: the only failure tag is QUARANTINE).
The coverage item "an allowed-mention token in a permitted Write" is therefore exercised as a variant (`AllowedMention`), not inside the PASS batch.

**R2b update (G-LOG-0110, item 4).** The second effect is FIXED: for contract revision 7 the slice-directory scan gives `<label>.view.txt` the label context of `<label>.json` (`p3b_s5_verify.verify`; tests `test_p3b_s5_r7_view_quarantine`). The mention in the slice alone now reaches BATCH-PASS (`AllowedMention.test_allowed_mention_in_the_slice_alone_passes_the_view_scan`); the permitted-Write variant fails with `G-01` only. G-01 is unchanged (a human decision).

## 5. Use by R2b

`build_state()` gives the whole state as data; `materialize_inputs(root, st, reader_abs=…, commit=…)` writes the pre-dispatch inputs (contract texts copied byte-identically, slices, SLICE-VIEWs, plan, BINARY-DECISIONS, manifest) under an isolated root; `run_outputs(st)` gives the ideal Writes per run and `st["reads"]` the ideal reader calls (the reference against which the rehearsal agents' outputs can be compared). The synthetic `files_meta`, `hubs`, hold-out sets and resolver contents must be served by the harness seam in place of the common module's (the tests do this in `world()`).

R2b built this: `R2B-HARNESS.md` (isolated environment, resolver seam, runners, v2.9 pre-check, end-to-end dry run reaching BATCH-PASS with the counters of this batch's ideal run).
