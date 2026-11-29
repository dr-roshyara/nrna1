# G1.5 adjudication table: two-way diff of the R7 annex draft against the R7 verifier path (H2 step 3), v2

v2 written 2026-10-01 under G-LOG-0110, fork H, by the H2 step-3 diff worker. It revises v1 (commit `52b589ee5`) after review `G15-REVIEW` (READY-WITH-FIXES); the change log is in §5. ⚠ authority: generated. **This table decides nothing.**

**How to read it.**
- Every "proposal" is a PROPOSAL for the human at G1.5. **If the human is silent on a row, its PROPOSAL is the default.**
- Rows marked DECIDED restate G1 (package v4.1 §3 H1/H3/H5, §4) and are not re-opened.
- Coupled rows are listed in §1a.

## 0. Header

### 0.1 Inputs

Paths are relative to `docs/knowledgeos/chronological-read/` (CR).

| abbrev | input | sha256 |
|---|---|---|
| AD | `audit-p3b/canary-diag/annex/ANNEX-DRAFT.md`. Table between the R7-ANNEX markers, lines 55-258; cited `AD:<file line>` | `27991658690706cb7c415e03db0465a7dd328f607eac52a43f806dd3d07a1154` |
| PKG | `audit-p3b/20260930_S5-CANARY-EVALUATION-DECISION.md` v4.1 (§3 H1, H3, H5; §4) | `2cfc26320c9f93ededdd71474d0cf06fefc57d2bdc69c28cadd008d4869360f8` |
| INV | `audit-p3b/canary-diag/FIELD-INVENTORY.md` (rows 1-85, reverse R-1…R-13) | `7829f5ccb4751b85768ccf88e310c95c218cd89948f3720ad486670f9687c8b9` |
| REV-F | `audit-p3b/canary-diag/INVENTORY-REVIEW-F.md` | `c7ebdd7ea5423ada9ba4a04ff5f333aa28303e3266b4c1984fb3843e1addc6a5` |
| XK | `audit-p3b/canary-diag/tools/extract_keys.py` | `c6434cdd38491ceb24b7f1dd64428eb0fd9a4b12b6d605d1a708ec2137506492` |
| XK-out | extract_keys run over the 8 reached files exported from HEAD `117d9fa40`: 1,012 lines, 340 distinct literals. Kept in the worker scratchpad, not committed | `f3fcfee9d4b9c2d7a313cf8ae0c4315e2b3acc009a918436c3d076d6d35c10bf` |
| code | `scripts/` at committed HEAD `117d9fa40`, read via `git show HEAD:<path>` | (git blobs at HEAD) |
| R7A-reg | `prompts/20260926_2400_p3b-agent-contract-r7-addendum.md`, lines 270-343 only: the REGISTRY table and the fact-kind and claim-id lists that U:76-110 loads at run time | `7b68cbc914b9af9edce100b116864aee2f137cd511f2c816a532ec52eebd6d79` (= U:25 `ADDENDUM_SHA256`) |
| REV-G15 | the G15 review (orchestrator scratchpad, `G15-REVIEW.md`); its findings are addressed in §5 | — |

**Code baseline.**
- v1 diffed against `8fdf25dcd`. v2 diffs against HEAD `117d9fa40`.
- The only code change between the two is H1(a) in `p3b_s5_r7_evidence.py`, which removes the ack-token equality (formerly E:138-141).
- XK-out against the v1 run (1,015 lines, sha `8924630a…`): it loses exactly three `record_violations` literals (`ack_tokens`, one `WHOLE-FILE` comparison, one `complete` subscript).
- **E line numbers are HEAD `117d9fa40` numbers.** They shift by −1 before the removed block and by −3 after it.
- Uncommitted H1(b) builder edits sit in the worktree, in `p3b_s5_r7_verify.py`, `p3b_s5_r7_witness.py`, `p3b_s5_r7_universe.py`, `p3b_s5_r7_orchestrate.py` and tests. They are not committed and are not used here.

**Code abbreviations** (as in INV):

| abbrev | file |
|---|---|
| V | `p3b_s5_verify.py` |
| VR7 | `p3b_s5_r7_verify.py` |
| U | `p3b_s5_r7_universe.py` |
| E | `p3b_s5_r7_evidence.py` |
| C | `p3b_s5_r7_reconstruction.py` |
| W | `p3b_s5_r7_witness.py` |
| r5 / r6 | `p3b_s5_r5.py` / `p3b_s5_r6.py` |
| cm | `p3b_s5_common.py` |
| pr | `p3b_s5_prepare.py` |
| orch | `p3b_s5_r7_orchestrate.py` |

### 0.2 Method

1. **Annex side.** Every row of AD's table (200 rows), AD §4 open rows, and O-FRR-facts.
2. **Code side, static.** XK-out: every `.get`, subscript and comparison literal in the functions reached from `verify_r7` and `p3b_s5_verify.verify` (rev7 branch).
3. **Code side, dynamic.** These sources were read directly:
   - the REGISTRY and CONSUMER tables (R7A-reg), with the discriminators U:118-136 and the placeholder grammar U:104-110;
   - `ENUMS` and `SCHEMA` at pr:88-158, imported by V (exact key sets V:478, 922, 981; `shape()` V:247-249);
   - the f-string keys U:58-59, V:576, V:786 and the claim ids U:331-376;
   - the hard-coded key sets V:565, 688, 762; E:23-25; r5:40-41; r6:40, 45;
   - the agent-reachable assembly refusals orch:594-611 and 684-703.
4. **Assignment.** Every function on the call graph confirmed by INV and REV-F was read at HEAD. The XK literals served as a checklist: each is assigned to an AD row or to a row here.
5. **Direction A** (code ⊄ annex): every code requirement was located in AD. **Direction B** (annex ⊄ code): every STATED AD rule was located in the code. INV R-1…R-13 were re-verified.
6. **Read discipline.**
   - No corpus byte, 02-FILES content, slice, view, ledger run output, archive or hold-out set was read or scanned, count-only included.
   - The guard ran before every command.
   - No identifiers are printed: S-ids appear only as `S####`.

**Option vocabulary.**

| option | meaning |
|---|---|
| CONTRACT-WINS | The code changes to the contract text. For Direction B, this means the code adds the check. |
| CODE-WINS | The contract gains the code's rule. The exact text is given. |
| DROP | Neither enforces it. The rule is removed, or declared not an acceptance predicate. |
| AUTHORING | No contract text exists. The human picks a value; the code's behaviour is the default. |
| EXPOSE | A CODE-WINS variant: a value the agent cannot know is first put into its inputs (prompt or slice). |

**H4 note.** Under PKG H4, every enforced key and rule must be in the annex. DROP of an enforced rule therefore also removes the code check.

## 1. Human rows (G1.5 decisions)

| # | artifact.key | annex status + citation | code behaviour (file:line, HEAD) | decided by G1? | options | proposal (default if silent) |
|---|---|---|---|---|---|---|
| 1 | OBJ/REG/GAP `run_id`, REG `rs_id`, GAP `gap_id`, GAP run file name, CALLS reader grammar, CALLS scratch dir (rev3 vs R7 supersession) | CONFLICT (R7 binding) AD:63, 171, 201, 202, 248, 253; rev3 "Ids stay P3B-RS-#####" (AD:171) | Implements the R7 side only:<br>• `run_id` = `<B>-R7` (V:333-334, 511)<br>• `rs_id` fullmatch `<B>-R7:<B>:\d+` (V:929); `gap_id` `…:G\d+` (V:988)<br>• n range 1000·L+1…+999 refused at assembly (orch:696-703, R11)<br>• the agent writes `p1-gap.jsonl` (U:55); the verifier reads the assembled `p1-gap-capture.jsonl` (V:404); a run-dir capture file is ignored (orch:705-706)<br>• canonical reader U:701-704<br>• a Write outside the permitted paths → W8 (W:319-330) | no | CODE-WINS / CONTRACT-WINS (revert to rev3: not viable, R7 binding) | **PROPOSAL CODE-WINS.** "Under R7, rev3 schema-E id formats, §C file names, the §A.4 scratch directory and the §A.1 reader grammar are replaced by R7 §2.6 / §5.4 / §5.5; rev3 text on them does not apply." Reason: the code already equals binding R7; only the supersession line is missing. |
| 2 | OBJ `absences.<dim>.resolution` spelling | CONFLICT AD:120 | The closed enum has only `GENUINELY-UNDEFINED-AFTER-CENSUS` (pr:98; V:770-771, 784, 812-814). The registry discriminator and census check use a prefix test (U:128-132; E:259) | no | CODE-WINS / CONTRACT-WINS (rename) | **PROPOSAL CODE-WINS.** "The value is `GENUINELY-UNDEFINED-AFTER-CENSUS`; the R7 registry's `GENUINELY-UNDEFINED` names the prefix class." Reason: R7 states no rename; the code accepts exactly the binding rev3 literal. |
| 3 | OBJ `proposed_by` granularity | CONFLICT AD:154 | One object-level key, `AI-AGENT` (V:518-520). The top-level key set is closed (V:491-497) | no | CODE-WINS / CONTRACT-WINS (per-field keys) | **PROPOSAL CODE-WINS.** "`proposed_by: AI-AGENT` is one object-level key; it satisfies rev3 §16.5/§18 for every AI-derived field of the record." Reason: per-field keys would break the closed set and add no observation. |
| 4 | FRR written by a SYNTHESIS run | CONFLICT AD:211 | `FINAL_WRITES` includes FRR for SYNTHESIS (U:55-56, 696-698). The verifier loads FRR only from reading runs (VR7:171, 183-189), so a synthesis FRR is silently ignored | no | CODE-WINS (state "ignored") / CONTRACT-WINS (drop FRR from SYNTHESIS writes → W8) | **PROPOSAL CODE-WINS.** "Only reading runs (UNIT, SINGLE) write file-reading records and facts; a SYNTHESIS run writes none (the verifier reads records from reading runs only)." Reason: matches R6A:30 and the code. The W8 tightening can ride on the H1 `FINAL_WRITES` edit. |
| 5 | RUN-MANIFEST and READ-LOG listed among agent-authored artifacts | CONFLICT AD:246, 247 (R7A:92 vs no write path) | No agent write path (U:55-56, 696-698). The READ-LOG is reader-written and only reconciled against the witness (E:270-281). RUN-MANIFEST is not read on the R7 path (the r6 temporal checks are rev 6 only) | no | CODE-WINS / DROP | **PROPOSAL CODE-WINS.** Amend R7A:92: "Under R7 the agent writes neither file: the READ-LOG is written by the reader and RUN-MANIFEST is not used. The READ-LOG **remains non-authoritative (untrusted)**: it is only reconciled against the witness (W6) and is never evidence." Reason: R7A:92 is wrong about the writer, and the trust level must not rise. |
| 6 | OBJ/REG/GAP `model_id` literal, and the **model-id knowability gap** | STATED "exact served model id string", AD:66 | Must be one of two literals, `claude-opus-5-5` or `claude-opus-5-5[1m]` (V:111, 126-127, 514-515, 956, 991). The assembly refuses an object whose `model_id` ≠ the orchestrator's `--model-id` (orch:686-687, R10).<br>**Gap:** rev3 names the model and says the context variants "are the same model" (rev3 template pr:252-253). The dispatch prompt (orch:230-262) and the slice carry no served-id field. The agent therefore cannot know which literal R10 expects, and a wrong guess is a Refused assembly | no | EXPOSE (prompt/slice carries the served id; annex states the equality) / CONTRACT-WINS (R10 compares the model family: either literal passes) / CODE-WINS (equality stated only): **not satisfiable**, not offered as a default | **PROPOSAL EXPOSE.** The dispatch prompt carries one line "model_id: <served id>" (an H5-compatible pointer line). The annex states "`model_id` is exactly that string, one of `claude-opus-5-5`, `claude-opus-5-5[1m]`". CONTRACT-WINS at R10 is an alternative of equal standing. Reason: the equality is satisfiable only if the value is in I(run) or the prompt. |
| 7a | ALL closed schema Σ: elements whose key set AD states | STATED AD:59 (unknown key fails, T40; R7:228-234, 766). Element key sets at AD:79, 85, 98, 105, 123, 137, 141, 144, 182, 184, 216, 220 | **Closed today:** object top level (V:491-497), timeline point (V:565-569), escalation (V:528), disposition (V:688, 696), `absences.<dim>` (V:762, 767), `semantic_evidence` (V:629), `births` (V:585), `timeline_summary` ⊆ (U:254), `contradicted_by[*]` (U:268), `superseded_by_sources[*]` (U:277), GAP record (V:986).<br>**Open today** (an extra key passes unless it carries an S-id, which is R7-U by typing): `dependency_edges[*]`, d4/d5 entries, census entries, `status_basis.<field>`, `supplied_by`, `states`, REG `supporting_evidence[*]` and `historical_anchor[*]`, FRR record, fact, pair check | no | CONTRACT-WINS (close each element whose key set AD states) / CODE-WINS (annex declares them open) | **PROPOSAL CONTRACT-WINS.** Close these elements:<br>• `dependency_edges[*]` = {target_label, kind, source_id, quote}<br>• d4/d5 entry = {source_id, quote}<br>• census entry = {dimension, source_id, anchor, quote, stage1_terms}<br>• `supplied_by` = {source_id, anchor, quote}<br>• `states` ⊆ {epistemic_class, quote, step}<br>• `status_basis.<field>` = {sources, rule_or_reasoning, epistemic_class, what_says_this, what_would_make_this_wrong, anti_projection}<br>• REG `supporting_evidence[*]` ⊆ {source_id, anchor, quote, evidence_kind}<br>• REG `historical_anchor[*]` = {source_id, historical_position, date_basis}<br>• FRR record = {source_id, reading_state, facts, pair_evidence_checks}<br>• fact = {fact_id, kind, quote} ∪ its kind fields (E:23-25)<br>• pair check = {pair_id, supports, quote}<br>**Each closure is a predicate change, listed under "Changed" (§4).** Reason: the rule is binding, satisfiable from the stated key sets, and closes a free side channel. Coupled: D-6, row 22, row 36. |
| 7b | REG record top level open; forbidden keys `status`/`STATUS`/`corpus_status` | STATED AD:59; NO-CONTRACT-TEXT AD:165-166 | The REG record checks only for missing keys (V:931). `status`/`STATUS`/`corpus_status` are forbidden on OBJ and REG (V:521-522, 958-959) | no | CODE-WINS (REG open until row 29 is decided) / CONTRACT-WINS (close REG now) | **PROPOSAL CODE-WINS.** "The register record is open until its content keys are named (row 29); `status`, `STATUS`, `corpus_status` are forbidden in object and register records." Reason: closing REG is unsatisfiable while row 29 is open. Re-decide after row 29. |
| 8 | FRR (and any agent JSON) duplicate keys | STATED AD:59 ("no last-wins") | OBJ/REG/GAP: the assembly refuses duplicate keys (orch:594-611, R4). FRR lines go through bare `json.loads` (VR7:55-59), so the last value wins | no (H3 parse robustness covers malformed JSON only) | CONTRACT-WINS / CODE-WINS (state FRR last-wins) | **PROPOSAL CONTRACT-WINS.** Parse FRR with the R4 no-duplicate hook; a duplicate → BATCH-FAIL with a pre-registered code. Reason: FRR is evidence-bearing; the change fits the H3 parse fix. |
| 9 | ALL S-id range phrasings | STATED AD:60 | `SID_RANGE`/`SID_BETWEEN` run after `_range_norm` (`\u` decoding, NFKC, Cf removed, dash folding). Separators: dashes, two or more dots, to/through/thru/until/till/bis/up to, `between/from S#### and/to S####`, an abbreviated second id (cm:166-195). Not ranges: `/`, `:`, arrows (cm:172-173). Applied to OBJ+REG+GAP (C:160-164) | no | CODE-WINS / CONTRACT-WINS (narrow the matcher) | **PROPOSAL CODE-WINS.** Annex text: "Forbidden anywhere in a record: two S-ids joined by a dash, two or more dots, or the words to/through/thru/until/till/bis/up to, and 'between/from S#### and/to S####' (also with an abbreviated second id). Enumerate with ', ' or '/'; '/', ':' and arrows are not ranges." Reason: a sound, agent-satisfiable lexical rule. |
| 10 | OBJ layer-A pointer phrase list (G-12 and S3) | STATED in prose only, AD:62 | Two live regexes:<br>• G-12 `POINTER` on the quote-stripped object (V:108-109, 610-614)<br>• S3 `POINTER7` on the whole object (C:34-35, 165-168)<br>Only G-12 has `register (OBSERVATION\|GAP\|…)`. Only S3 has `rs-id`/`rs id`, `research-register` and `cf. register`.<br>rsid forms: G-12 has `[<run>:]<B>:<n>` (V:611), searched on the **full** text (V:612). S3 has the same plus `<B>#<n>` (**C:159 only**).<br>Also: the `research_time` key ban (V:615) and the ≥ 40-character register-statement rule (V:617-620) | no (PKG H2 step 7 names it a CONTRACT-WINS candidate) | CODE-WINS (state the union; V and C load one list) / CONTRACT-WINS (one narrower adjudicated list) / DROP | **PROPOSAL CODE-WINS.** The annex states one phrase list = POINTER ∪ POINTER7 (case-insensitive, whitespace-normalized); the rsid forms `[<run>:]<B>:<n>` and `<B>#<n>`, both on the full text; the `research_time` key ban; and the 40-character statement rule. Coupled with rows 11 and 11b: the union adds `register (OBSERVATION\|…)` to S3. |
| 11 | OBJ S3 pointer scan over verbatim quotes | AD:61 (QUOTE-typed locations are mentions only); no text on lint scope | S3 scans the whole body, quotes included (C:165-168). A quote that reproduces a source phrase matching the list is an unavoidable S3 failure. REV-F finding 10 counts 31 of 2,734 files for POINTER7 alone (counts reused, not re-run); the row-10 union is uncounted.<br>The six anchored quote locations (E:178-202): `timeline[*].states.quote`, FOUND `absences.<dim>.supplied_by.quote`, `dependency_edges[*].quote`, `semantic_evidence.d4[*].quote`, `semantic_evidence.d5[*].quote`, `census_reading_disagreements[*].quote` | no | CONTRACT-WINS (strip only anchored quotes) / CODE-WINS (annex forbids such quotes): **unsatisfiable when the source carries the phrase**, more so with row 10's union / DROP | **PROPOSAL CONTRACT-WINS, restricted.**<br>• The S3 layer-A pointer test ignores **only** values at the six anchored quote locations, and only where E's anchoring accepts the quote.<br>• Every other `quote` key (open or unregistered elements, non-FOUND `supplied_by`, …) stays scanned.<br>• S-id ranges, quarantine and the rsid forms stay on the full text.<br>Reason: removes an unsatisfiable rule without opening a pointer channel under an unanchored `quote` key. |
| 11b | OBJ G-12 `strip_quotes` hole (new) | STATED AD:62 (layer separation) | `strip_quotes` blanks **every** key named `quote`, at any depth, anchored or not (V:188-193). G-12's POINTER test and its register-statement substring test run on that stripped object (V:610, 612, 617-620). Pointer or register text under an unanchored `quote` key therefore escapes G-12; today only S3's whole-body scan catches it | no | CONTRACT-WINS (G-12 uses the same restricted strip as row 11) / CODE-WINS (state the hole; not acceptable for a binding rule) | **PROPOSAL CONTRACT-WINS.** G-12 strips only anchored quotes at the six locations, as in row 11. Reason: keeps layer separation intact once row 11 narrows S3. |
| 12 | OBJ `timeline` with no evidence | NAME-ONLY AD:80 | Must be a list (V:498-501; U:228-230). An empty list passes; there is no string form | no | AUTHORING | **PROPOSAL AUTHORING, default `timeline: []`.** "NOT-EVIDENCED-IN-CAPTURE is carried by `births` and `current_lifecycle`." Reason: the only form the code accepts. |
| 13a | Position narratives: OBJ `timeline[*].historical_position` and `timeline[*].date_basis`; REG `historical_anchor[*].historical_position` and `date_basis` | NAME-ONLY AD:82, 83; REG keys STATED without a domain, AD:184 | Presence only: the timeline point needs both keys (V:565-569); REG `historical_anchor` must be truthy (V:976). Typing: `historical_position` is META (R7A:310); `date_basis` is untyped until the H3 META row (D-11) | partly (D-11: typing only) | AUTHORING | **PROPOSAL AUTHORING, default "free non-empty string; not a precedence input; S-ids allowed only where a META row exists (after D-11)".** |
| 13b | Anchors: `supplied_by.anchor`, `census_reading_disagreements[*].anchor`, GAP `anchor`, REG `supporting_evidence[*].anchor` | NAME-ONLY AD:124, 138; STATED as str AD:206; AD:182 | A FOUND `supplied_by.anchor` must be truthy (V:796). The others are unchecked | partly (D-11) | AUTHORING | **PROPOSAL AUTHORING, default "free non-empty string naming a heading or §-anchor; line numbers are never anchors (rev3:1329-1330); not checked beyond presence".** |
| 13c | `census_reading_disagreements[*].stage1_terms` | NAME-ONLY AD:139 | Unchecked; untyped (D-11) | partly (D-11) | AUTHORING | **PROPOSAL AUTHORING, default "list of the stage-1 term strings, as in the slice LABEL-HITS `terms`; not checked".** |
| 13d | FRR fact fields `change_candidate` (TIMELINE), `concepts` (TWO-CONCEPT), `type` (OMQ14) | NAME-ONLY AD:224, 230, 232 | Truthy only (E:148). No claim reads them | no | AUTHORING / DROP (field not required) | **PROPOSAL AUTHORING, default "free non-empty string".** Reason: the code needs only truthiness; DROP would change E:23-25. |
| 14 | OBJ `timeline[*].states.quote` / `.step` by class | STATED AD:85-88 | Only `epistemic_class` ∈ {SOURCE, INFERENCE} is checked (V:570-572). A quote is anchored if present (E:182-184). `step` is never read | no | CONTRACT-WINS / CODE-WINS ("not checked") / DROP | **PROPOSAL CONTRACT-WINS.** "SOURCE ⇒ non-empty `quote`; INFERENCE ⇒ non-empty `step`; not mutually exclusive." Reason: binding schema-E rule; satisfiable. |
| 15 | OBJ `timeline[*].date_applies_to_file` scope | STATED AD:90 (the non-dated scope is unstated) | Required on every point and in the enum; null only with a rule-(b) escalation (V:573-578). It gates ESTABLISHED births (V:594) and dated positions (C:45) | no (H1 keeps it attested) | CODE-WINS / CONTRACT-WINS (optional for undated) | **PROPOSAL CODE-WINS.** "Every timeline point carries `date_applies_to_file` (NOT-ASSESSED where the question does not arise)." |
| 16 | OBJ "declared stage values" | NO-CONTRACT-TEXT AD:92 | Read only from the orchestrator-written `R7-PROVENANCE.jsonl` (VR7:129; W:237-241). No agent key | no | CODE-WINS / DROP | **PROPOSAL CODE-WINS.** "Declared stage values are tool-written (R7-PROVENANCE); agents declare none." |
| 17 | OBJ `timeline_summary` key presence | STATED AD:93 (all 10 keys) | Only ⊆ is checked (U:254-255). A missing list defaults to empty (U:257, 262; C:79-100). `first_<kind>` is compared only if present (C:83) | no | CONTRACT-WINS (exact key set) / CODE-WINS (keys optional) | **PROPOSAL CONTRACT-WINS.** Require exactly the 10 keys. Reason: binding schema E; satisfiable. |
| 18 | OBJ `timeline_summary` element formats: `first_<kind>`, `later_support[*]`, `later_refinement[*]`, `rejected_by[*]` | NAME-ONLY AD:95-97; DERIVED AD:94 | `later_*` and `rejected_by` are lists of unique bare S-id strings (U:256-261), each a timeline point (C:85-88). `later_support` takes only RESTATES points; `later_refinement` only EXTENDS/NARROWS/CHANGES-* (C:89-95, FD-1′b frozen). `first_<kind>` must have the same S-id set as `births.<kind>` (C:82-84) | partly (lateness: D-5) | CODE-WINS | **PROPOSAL CODE-WINS.** "`later_support`, `later_refinement`, `rejected_by`: JSON lists of unique S-id strings, each a `timeline[*].source_id` of this object; `later_support` ⊆ RESTATES points, `later_refinement` ⊆ EXTENDS/NARROWS/CHANGES-* points. `first_<kind>`: copy `births.<kind>` (compared on its S-ids)." |
| 19 | OBJ `rejected_by` WHOLE-FILE (INV R-2) | STATED AD:97 (registry `whole = yes`, R7A:281) | No SUMMARY claim (U:331-333). Whole-file force comes only from the referenced point's class (U:338-339). A non-RETRACTS member on a non-whole file passes | no | CONTRACT-WINS (direct check) / CODE-WINS (`rejected_by` ⊆ RETRACTS points) | **PROPOSAL CONTRACT-WINS.** A **direct** check: each `rejected_by` member's source has reading state WHOLE-FILE and complete coverage. Reason: the registry row says `whole = yes`; T76 (R7:802) is unenforced. Coupled with row 40: the direct check needs no `summary:` claim id. Only an implementation through claim enumeration forces row 40 = CONTRACT-WINS. |
| 20 | OBJ CONTESTED-via-D4 per relation (INV R-3) | STATED AD:98 (R7:404: "an entry for `source_id`") | Checked only under ROW-1, and only that **some** contradicting source has a d4 entry (C:108-111) | no | CONTRACT-WINS ("every entry") / CODE-WINS (state the weaker rule; a **predicate relaxation**, listed under "Changed") | **PROPOSAL CONTRACT-WINS.** "If `semantic_status` is CONTESTED with ROW-1, every `contradicted_by[*].source_id` has a `semantic_evidence.d4` entry." Reason: binding R7:404; a one-line change at C:108-110. The two options stand equal; CODE-WINS would relax the predicate. |
| 21 | OBJ `timeline_summary.current_lifecycle` values | NAME-ONLY AD:99 (PKG H2 step 4: `SUPERSEDED` is an authoring case) | No enum. The only rule: the string contains `SUPERSEDED` ⇔ `superseded_by_sources` is non-empty (C:125-128). Typed DERIVED (R7A:283) | no | AUTHORING | **PROPOSAL AUTHORING, default "free string; the substring `SUPERSEDED` appears iff `superseded_by_sources` is non-empty".** The human may fix the v3.5 B4 list. |
| 22 | OBJ `superseded_by_sources[*].position` after H1 | STATED AD:101 (DERIVED; format unstated) | Exact keys {source_id, position} (U:276-278). `position` must equal the A.10 file test, ISO `YYYY-MM-DD` or `UNDATED` (C:39-53, 129-132; cm:305-313). That test needs `order_evidence`, which the slice lacks (INV 44/45) | partly. H1 makes precedence and position verifier-side, and its "agent residual" omits `position`, so this may already be decided. The row is kept because H1 does not say whether the key stays | CONTRACT-WINS (element = {source_id}; the verifier derives and reports `position`) / CODE-WINS (the agent copies an exposed value) | **PROPOSAL CONTRACT-WINS.** Reason: the value cannot be computed from I(run); consistent with H1 (D-5). Coupled with 7a. |
| 23 | OBJ `births.<kind>` S2 token scope | STATED AD:117 ("every **cited** S-id is a row source") | S2 checks every S-id token of the value (r5:452-455 via C:186-189), including a MOVED quote and the ESCALATED reason text. Under INV-LEX, quote S-ids are not citations | partly (H3 item 4 limits **claims** to `birth_basis()`, U:340-343; S2 is not named) | CONTRACT-WINS (S2 over `birth_basis()` plus the G-08-named id) / CODE-WINS ("every token") | **PROPOSAL CONTRACT-WINS**, aligned with D-11.<br>**Residual S-ids are still constrained** (MOVED quote, TIMESTAMP-ANOMALY reason):<br>• AUDIT: in the slice or witnessed reads (V:1001-1007)<br>• G-01: in 02-FILES (V:1008-1010)<br>• QUARANTINE (V:1032-1042)<br>• S3 ranges (C:160-164)<br>• typing: the `births.<kind>` registry row covers the whole value<br>They do not become unchecked. |
| 24a | Slice-copy equalities: OBJ `tier`, `absences.<dim>.negative_label`, ROW-0/3/4 value and note, LOAD `hub_record` | STATED without the equality, AD:76, 121, 102-104, 115 | • `tier` = slice tier (V:549-550)<br>• `negative_label` = the slice DIMENSION search-record value, whatever it is (V:777-778)<br>• ROW-0 (Tier U) value and note, and ROW-3/4 value = slice `semantic_status_mechanical` (V:636-642)<br>• `hub_record` = the slice line, as an object or a JSON string (V:789, 1123) | no | CODE-WINS | **PROPOSAL CODE-WINS.** "`tier`, `negative_label`, the ROW-0/3/4 value and note, and `hub_record` are copied from the slice fields of the same meaning." |
| 24b | Slice-only names: `best_historical_date_basis`, `mtime_block`, `order_evidence`, `source_meta`, `in_checklist` | NAME-ONLY AD:162-163; NO-CONTRACT-TEXT AD:160-161, 164 | BIRTH-UNRESOLVED-MTIME-ONLY reads the slice `source_meta` fields (V:596-600). `in_checklist` is a slice field (V:505). An object key with any of these names fails the closed set (V:493-497) | no | CODE-WINS | **PROPOSAL CODE-WINS.** "These are slice fields the agent inspects, never object keys." |
| 25 | OBJ `absences.<dim>.supplied_by` under a non-FOUND resolution; extra keys in d4/d5 entries | no AD text (AD:123 says "obj or null") | The registry types `supplied_by` only under `resolution = FOUND` (R7A:286-287). Elsewhere an S-id in it is untyped → R7-U (U:155-175, 198-218, 293-296). An extra S-id-bearing key in a d4/d5 entry → R7-U (E:193-195 reads only source_id and quote) | partly (D-11 covers free-text fields only) | CODE-WINS / CONTRACT-WINS (META rows for these too) | **PROPOSAL CODE-WINS.** "`supplied_by` is null unless the resolution is FOUND."<br>For d4/d5:<br>• **if 7a = CONTRACT-WINS**, the {source_id, quote} closure covers it<br>• **if 7a = CODE-WINS**, the annex says "d4/d5 entries require source_id and quote; any further key must carry no S-id (else R7-U)"<br>Reason: every annex sentence then has a check (H4). |
| 26 | OBJ GENUINELY-UNDEFINED "complete census" | STATED AD:119/227 (term undefined; REV-F 9) | Three conditions are enforced:<br>• every file of the label's reading runs is WHOLE-FILE, except conforming FALSE-HIT decided files<br>• no witnessed ABSENCE fact with `finding` DEFINES exists for the dimension (E:256-266)<br>• every stage-2 value of the dimension is FALSE-HIT or UNSUPPLIED-DIMENSION, with dispositions present (V:812-815) | no | CODE-WINS | **PROPOSAL CODE-WINS.** State the three conditions as the definition. |
| 27 | OBJ `stage2_dispositions`: `term_index` meaning, `hit_key` copy, method for incompletely read hit files | type only, AD:131; AD:130; method CONFLICT AD:132 (enum: D-12) | • Key = (source_id, hit_kind, `json.dumps(hit_key)`, term_index), matching the slice LABEL-HITS `[key, term_index]` pairs exactly once (V:666-674, 698-699, 751-753)<br>• WHOLE-FILE, or any non-ESCALATED value, needs complete coverage (V:881-882)<br>• A stage-2 hit file with no step-1/7 read fails G-04, unless it is a conforming decided binary (V:852-857)<br>• NOT-CONSUMED-ESCALATED: every dimension ESCALATED, plus a CONTRACT-DEVIATION naming the file (V:718-723) | partly (D-9, D-12) | CODE-WINS / CONTRACT-WINS (G-04 accepts an unread file with a named CONTRACT-DEVIATION) | **PROPOSAL CODE-WINS.** "`hit_key` and `term_index` are copied from the slice LABEL-HITS entry. Method WHOLE-FILE requires every page read; otherwise use NOT-CONSUMED-ESCALATED. A stage-2 hit file must be read (at least one page at step 1 or 7) unless decided." |
| 28 | OBJ `status_basis` required field set; `anti_projection` | NAME-ONLY AD:145, 151 | No required set. Each entry is a dict with a truthy `anti_projection` (V:604-606). Keys containing `.` are path-normalized (U:178-187) | no | AUTHORING | **PROPOSAL AUTHORING, default "no entry required; each entry present has a non-empty `anti_projection` string answering the §14.4 question".** The human may enumerate the status fields. |
| 29 | REG content and profile key names (§13.4/13.5/13.7/13.8, §13.11) | NAME-ONLY AD:195, 197 | Not checked: REG is open (V:931). Only the 7 PROFILE keys are required (V:100-101, 962-967) | no | AUTHORING | **PROPOSAL AUTHORING, default "free additional keys; only the 7 profile keys required".** The choice here decides 7b. |
| 30a | OBJ `status_basis` text fields are scalar strings | AD:147-150 (text; type unstated) | Enforced only through typing: `<text>` matches one key segment, so a list or object under a text field is R7-U **only if it carries an S-id** (U:104-110, 289-303) | no | CONTRACT-WINS (str type check) / CODE-WINS (state "checked only via typing") | **PROPOSAL CONTRACT-WINS**, together with 7a: `rule_or_reasoning`, `what_says_this` and `what_would_make_this_wrong` must be strings. Reason: one closed rule, checked whether or not an S-id is present. |
| 30b | "⊆ verified cited sources" (`status_basis.*.sources`, `hindsight_dependency`) | AD:146, 153 (term undefined, INV 20) | = the sources of the verifier-enumerated claims of the object (U:312, 319-322; U:331-376) | partly (D-11 changes the birth claims) | CODE-WINS | **PROPOSAL CODE-WINS.** "Every S-id in `status_basis.*.sources` and `hindsight_dependency` must be the source of a claim of this object: a timeline point, a birth basis, a `contradicted_by` or `superseded_by_sources` source, a FOUND `supplied_by` or stage-2 FOUND source, an edge source, a d4/d5 entry, or a census entry." |
| 31a | `status_basis.<field>.epistemic_class` domain | STATED AD:148 (only SOURCE/INFERENCE may set a P3b status; VERIFIED only for mechanical fields) | Fails only on 4 layer-B/C classes (V:104, 607-608). Every other string passes | no | CONTRACT-WINS / CODE-WINS ("only layer-B/C rejected") | **PROPOSAL CONTRACT-WINS.** "∈ {SOURCE, INFERENCE}; VERIFIED only on entries for slice-copied mechanical fields (`tier`, `pair_breakdown`, `hub`, ROW-0/3/4 `semantic_status`); everything else fails." Reason: the stated rule; the mechanical list is an observable set. |
| 31b | REG `epistemic_class` domain | STATED AD:180 (6 layer-B/C classes) | Any §11.1 class passes (V:947-948) | no | CONTRACT-WINS / CODE-WINS | **PROPOSAL CONTRACT-WINS.** ∈ the 6 layer-B/C classes. |
| 31c | FRR fact `finding`, `birth_kind` domains | STATED AD:227; AD:225 (via the claim id) | Truthy only (E:148). The scale checks at r6:167-170 are R6-only | no | CONTRACT-WINS / CODE-WINS | **PROPOSAL CONTRACT-WINS.** `finding` ∈ {DEFINES, MENTIONS, NONE}; `birth_kind` ∈ the 5 lower-case kinds. |
| 31d | OBJ `track_composition` tags | STATED AD:152 | Never read (registry NONE only) | no | CONTRACT-WINS / DROP | **PROPOSAL CONTRACT-WINS.** Keys ∈ the 4 tags; values are non-negative integers. |
| 32a | REG `topics` closure | STATED AD:175 (seed set ∪ `PROPOSED:<NAME>`) | Only the `PROPOSED:` definitions are checked (V:972-975), plus VERDICT-EVIDENCE-CONFLICT on S1 NO (r6:282) | no | CONTRACT-WINS / DROP | **PROPOSAL CONTRACT-WINS.** Each topic ∈ the seed set, or matches `PROPOSED:<NAME>`. |
| 32b | REG profile enums: `claim_type`, `external_correspondence`, `relation_source`, §13.11 property statuses | STATED AD:194, 198; forms NAME-ONLY AD:195 | Presence only (V:965), or unchecked | no | CONTRACT-WINS / DROP | **PROPOSAL CONTRACT-WINS** for `claim_type` and `external_correspondence` (literal enums). `relation_source` and the property statuses wait for row 29's key names. |
| 32c | REG `execution_impact` | STATED AD:196 (G-09) | Note only (V:968-969) | no | CONTRACT-WINS / CODE-WINS ("reported only") | **PROPOSAL CONTRACT-WINS.** Required for the SUGGESTION-* and METHODOLOGICAL-DEFICIENCY kinds, in its per-kind enum. |
| 32d | REG `supporting_evidence[*]` anchor-or-quote | STATED AD:182 | Only `evidence_kind` is checked (V:951-954) | no | CONTRACT-WINS / CODE-WINS | **PROPOSAL CONTRACT-WINS.** `source_id` plus at least one of `anchor`, `quote`. |
| 32e | REG `derived_from_records` form | STATED AD:188 ([rs_id]) | List shape only | no | CONTRACT-WINS / CODE-WINS | **PROPOSAL CONTRACT-WINS.** Each element matches the batch rs_id grammar (V:929). |
| 33 | REG computed profile fields `temporal_scope`, `evidence_level` | STATED AD:194 ("computed per A.10") | Presence only (V:965) | no | DROP (as agent-computed values) / CONTRACT-WINS (verifier derives them) | **PROPOSAL DROP** of the "computed per A.10" obligation: the fields stay descriptive and unchecked, and the annex says so. Reason: A.10 needs `order_evidence`, which is outside I(run); derivation would be new design beyond G1. |
| 34 | OBJ/REG scalar formats (INV R-8): `analysis_date`, `research_time`, `author_role`, `generation_parameters` | STATED AD:158, 185, 157, 190, 67 | `analysis_date` and `author_role`: `str` only (V:498-501). `research_time`: truthy only (V:976). `generation_parameters`: presence only (V:512, 956) | no | CONTRACT-WINS / DROP | **PROPOSAL CONTRACT-WINS.** Check the date fullmatch, the ISO-8601 datetime parse, `author_role == "AI-AGENT"`, and str-or-object. |
| 35 | ALL canonical JSON line format (INV R-7) | STATED AD:58 | Lenient parse (V:224-234; orch:605). The assembly canonicalizes (orch:708) | no | CODE-WINS / CONTRACT-WINS | **PROPOSAL CODE-WINS.** "Each line is one JSON object (UTF-8, no duplicate keys, no NaN/Infinity); the assembly canonicalizes." |
| 36a | FRR record layout, cardinality, facts schema in force (O-FRR-facts) | NAME-ONLY AD:212, 213; O-FRR-facts AD:342; STATED AD:220 | Exactly one record per permitted file, keyed `source_id` (E:126-128). `facts[]` and `pair_evidence_checks[]` live in the record (E:139-151; C:140-145) | no (H1 removes only ack_tokens and CE) | CODE-WINS | **PROPOSAL CODE-WINS.** "File-reading record = {source_id, reading_state, facts[], pair_evidence_checks[]}, exactly one per permitted file of the reading run; the facts schema (R6 P, as changed by R7 §3.3) is in force." |
| 36b | FRR `reading_state` domain | NAME-ONLY AD:214 | ∈ {WHOLE-FILE, READ-PARTIAL, READ-FAILED, NOT-CONSUMED} (r5:40; E:132-134). WHOLE-FILE needs coverage (E:135-136) | no | CODE-WINS | **PROPOSAL CODE-WINS.** State the 4-value domain and the coverage condition. |
| 36c | FRR fact equality fields | NAME-ONLY AD:225, 226, 228, 231; STATED AD:222, 229 | `kind` ∈ 9 kinds, with its fields truthy (E:23-25, 143-149); quote anchored on the owning run's pages (E:150-151).<br>Claim equalities (U:340-375; E:165-167):<br>• BIRTH `birth_kind` = the lower-case births key<br>• ABSENCE `dimension` = the dimension, and `finding` = DEFINES<br>• DEPENDENCY `target_label` = the edge's<br>• CONTRADICTION `contradicts_source` = the target<br>• LIFECYCLE `lifecycle` = `SUPERSEDED`<br>• CENSUS `dimension` = the entry's | no | CODE-WINS | **PROPOSAL CODE-WINS.** State the equalities verbatim. |
| 36d | FRR `fact_id` type | NAME-ONLY AD:221 | Non-null, unique per record, any hashable value (E:139-141) | no | CODE-WINS / CONTRACT-WINS (string only) | **PROPOSAL CODE-WINS.** "`fact_id`: a JSON string or integer, unique within its record." |
| 37 | FRR `pair_evidence_checks[*].quote` anchoring (INV R-10) | STATED AD:217, 219 vs R7A:618-622 | Matched anywhere in the whole file, whitespace-collapsed (r6:148-149, 278-280) | no | CONTRACT-WINS (anchor on the owning run's witnessed pages, E:84-105) / CODE-WINS | **PROPOSAL CONTRACT-WINS.** Reason: under R7, unwitnessed bytes are never evidence. |
| 38a | Step-10 cap of 900,000 bytes and label locality (INV R-12) | STATED AD:257 | Alerts only (V:909-916, 1057-1061) | no | CODE-WINS ("alert") / CONTRACT-WINS (predicate) | **PROPOSAL CODE-WINS.** The annex marks them "alert, not a predicate". |
| 38b | SLICE-VIEW at most 25 lines per Read (INV R-6) | STATED AD:250 | Unchecked (W:289-301) | no | CODE-WINS ("guidance") / CONTRACT-WINS | **PROPOSAL CODE-WINS.** "Guidance, not a predicate." |
| 38c | §11.2 minimum evidence (INV R-11) | STATED AD:107-108 | Unchecked (audit, rev3 §21) | no | CODE-WINS ("audit") / CONTRACT-WINS | **PROPOSAL CODE-WINS.** "Audit criterion (§21), not a predicate." |
| 38d | `end(p)` / UNORDERED marking (INV R-5) | STATED AD:100 | Not computed | no | DROP / CONTRACT-WINS (compute) | **PROPOSAL DROP.** No agent obligation and no consumer. |
| 38e | Timeline list in historical order; one point per stating source | STATED AD:79 | The predecessor is the previous **list** element (C:70-80). Historical order and completeness are unchecked | no | CODE-WINS / CONTRACT-WINS | **PROPOSAL CODE-WINS.** "The predecessor of a point is the previous list element; historical order and completeness are audited." |
| 39a | CALLS predicates absent from AD | not in AD | • ≥ 1 non-handback call; the final run must Write (W:209-212, 434-435)<br>• final bytes = last witnessed Write (W5, W:338-341)<br>• a refused, denied or malformed reader call (including page > n) is a stop (W:358-370)<br>• no reader call in a synthesis run (W:350-351)<br>• hub runs: no step-7 read; step-10 hub reads only of step-1 files (V:836-842)<br>• hub P1-gap records never STAGE-2 (V:996)<br>The reader-after-last-Write rule is D-13 | arguably follows from H4 (every enforced rule must be in the annex) | CODE-WINS / CONTRACT-WINS per item (the code drops the check; H4 forbids keeping a check that is not in the annex) | **PROPOSAL CODE-WINS.** One annex row per item, citing R7A (INV rows 33, 79, 82, 85 mark them SPECIFIED). |
| 39b | Reading-coverage and provenance predicates absent from AD | not in AD | • FOUND needs a FOUND hit disposition, a step-1/7 whole read and a PRIMARY source (V:799-805)<br>• ESTABLISHED needs a CONFIRMED point (V:594-595)<br>• G-08 PRIMARY for births and for CONTESTED d4 (V:591-593, 601-603, 648-651)<br>• OMQ-14 row sources read whole, or named in a CONTRACT-DEVIATION (V:900-908) | arguably follows from H4 | CODE-WINS / CONTRACT-WINS per item | **PROPOSAL CODE-WINS.** Annex rows citing rev3 (INV rows 17, 30, 34). |
| 39c | D-23 Track-B rules | only `relative_timing` in AD (AD:127) | V:808-811, 817-833 | arguably follows from H4 | CODE-WINS / CONTRACT-WINS | **PROPOSAL CODE-WINS.** Annex rows citing rev3 §14.5 (INV 32). |
| 39d | G-01 F-id and FIREWALL-LIMITED rules | only the S-id part in AD (AD:60) | No F-id outside a quote (V:622-624). No FIREWALL-LIMITED file as evidence (V:1011-1030) | arguably follows from H4 | CODE-WINS / CONTRACT-WINS | **PROPOSAL CODE-WINS.** Annex row citing rev3:1338 (INV 39). |
| 40 | Claim id `summary:<field>:<S>` (INV R-1) | STATED R7A:335 (via AD:239) | Never enumerated. SUMMARY entries inherit the point's TIMELINE claim (U:331-333) | partly (H1 makes claim ids verifier-internal) | CODE-WINS / CONTRACT-WINS (enumerate summary claims) | **PROPOSAL CODE-WINS.** Delete the id from the claim-id list; R7A:330 already states the inheritance. Coupled with row 19 (§1a). |

**Option counts (§1, 64 rows):**

| option | count | rows |
|---|---|---|
| CODE-WINS | 31 | 1-5, 7b, 9, 10, 15, 16, 18, 24a, 24b, 25-27, 30b, 35, 36a-36d, 38a-38c, 38e, 39a-39d, 40 |
| EXPOSE | 1 | 6 |
| CONTRACT-WINS | 22 | 7a, 8, 11, 11b, 14, 17, 19, 20, 22, 23, 30a, 31a-31d, 32a-32e, 34, 37 |
| AUTHORING | 8 | 12, 13a-13d, 21, 28, 29 |
| DROP | 2 | 33, 38d |

## 1a. Dependencies between rows

| rows | coupling |
|---|---|
| 10 ↔ 11 ↔ 11b | Row 10's union adds `register (OBSERVATION\|…)` to S3. If row 11 = CODE-WINS ("forbid such quotes"), the rule is unsatisfiable whenever a quote must carry a pointer phrase. 11b goes with 11 = CONTRACT-WINS (one strip rule for both checks). rsid forms stay on the full text in both checks. |
| 19 ↔ 40 | If row 19 = CONTRACT-WINS is implemented through claim enumeration, row 40 must be CONTRACT-WINS. The proposed direct check leaves row 40 free. |
| 7a ↔ 25 ↔ 29 ↔ 7b ↔ 30a | Row 25's d4/d5 sentence depends on 7a. Row 7b stays open until row 29 names the REG keys, then is re-decided. 30a's type check rides with 7a. |
| 7a ↔ 22 ↔ D-6 | The 7a closures assume that `position` leaves the agent key set (row 22 = CONTRACT-WINS) and that the agent writes no `edge_class` (D-6). If row 22 = CODE-WINS, `superseded_by_sources` keeps {source_id, position}. |
| 13a-13c ↔ D-11 | The H3 META rows decide whether S-ids may appear in these free-text fields; rows 13a-13c decide only the value domain. |
| 22 ↔ D-5 | Row 22 is the residue of H1 "precedence and position". If the human reads H1 as already removing `position`, row 22 closes as DECIDED. |
| 23 ↔ D-11 | The S2 scope follows the H3 birth-basis enumeration. |
| 39a ↔ D-13 | W5 "final bytes = last witnessed Write" is in 39a. "No reader call after the last Write" is in D-13. |

## 2. DECIDED by G1 (no human row; listed for the reachability test)

| D | artifact.key | annex status + citation | code behaviour (file:line) | G1 item | consequence for the annex |
|---|---|---|---|---|---|
| D-1 | FRR `ack_tokens` | NAME-ONLY AD:215 | The equality check (E:138-141 at `8fdf25dcd`) is **already removed** at HEAD `117d9fa40` (H1(a)). Reader-trailer ACK = f(page sha) stays checked (W:382-383) | H1 "ack tokens (51)" | no agent key; reword R7:630 |
| D-2 | LINT file, `result`, `records_sha256`; CALLS write-list entry | STATED AD:243; NAME-ONLY AD:244-245; AD:252 | VR7:205-207; `FINAL_WRITES` U:55-56 | H1 "S3-LINT (67)" | delete the LINT rows; the write list follows `permitted_writes` |
| D-3 | CE file, `claim_id`, `run`, `source_id`, `fact_id`; `json(hit_key)`/`ensure_ascii`; duplicate claim ids (INV R-9); synthesis-run claim `run` (INV 66) | STATED AD:238-242 | VR7:193; E:155-174; U:360; orch:126 | H1 claim-evidence + "Claim-evidence search"; H3 "Synthesis run id" moot | delete the CE rows; amend R7:247, R7:69, R7:130, R7:492 |
| D-4 | OBJ/REG/GAP `contract_sha256`; OBJ `input_manifest_sha256` | NAME-ONLY AD:65, 70 | V:511-513, 955, 990; slice V:367-370 | H1 "contract/manifest shas (3)". **EXPOSE ("copy both values from the slice fields") is the decided branch.** PKG lists removal by an annex row only as an alternative, not chosen here | fix the R7:122 wording. REG/GAP `input_manifest_sha256` (AD:71) is absent in both annex and code |
| D-5 | OBJ precedence; `later_*` lateness; agent-declared precedence (T45, INV R-4) | STATED AD:95-96; NO-CONTRACT-TEXT AD:91 | C:56-59, 96-101; no declared field (U:268-269) | H1 "precedence and position (44, 45)" | R7A:413/T45 becomes vacuous ("Changed"); residue → row 22 |
| D-6 | OBJ `dependency_edges[].edge_class` | CONFLICT AD:143 | r5:352-364 via C:186-189 | H1 "edge_class (14)" | the agent writes none (the 7a closure excludes it) |
| D-7 | REG `test_plan_sha256` | STATED AD:193 | V:970-971 | H1 "test_plan_sha256 (74)" | leaves the agent's required fields ("Changed") |
| D-8 | CALLS/records SEAL with allowed mentions; record QUARANTINE | STATED AD:255; AD:61 | W:265-270 vs C:169-172; V:1032-1042 | H3 "Seal asymmetry (F3)" | — |
| D-9 | OBJ `stage2_dispositions[*].hit_key` typing | STATED AD:130 | U:155-218 | H3 "Must-copy anchor typing (23)" | the copy rule → row 27 |
| D-10 | ALL malformed agent JSON | STATED AD:58 | VR7:55-66; V:1188 | H3 "Parse robustness (68)" | duplicate keys → row 8 |
| D-11 | OBJ birth-claim enumeration; META rows for `states.step`, `date_basis`, `supplied_by.anchor`, census `anchor`/`stage1_terms` | STATED AD:117; NAME-ONLY AD:83, 124, 138, 139 | U:340-343; U:289-303 | H3 "Birth-claim enumeration (18) and untyped free-text fields (22)" | domains → rows 13a-13c; residue → row 25; S2 → row 23 |
| D-12 | OBJ `stage2_dispositions[*].method` enum | CONFLICT AD:132 | pr:102; V:715-716 | H3 "Method enum (28/29)". **Follows from it:** `offsets` (AD:134; F3 V:735-746) and the Stage-2A scan tool (AD:249) leave the R7 annex | — |
| D-13 | CALLS: Edit/MultiEdit forbidden; Read only within EOF; no reader call after the last Write (SINGLE) | STATED AD:255 (Edit); not in AD (EOF, last-Write) | W:331-335; W:82-92, 296-298; W:409-413, 432-433 | H5 "Prompt". **Follows from it:** the wording "last Write of any permitted file" (code W:411-412; INV 84 / REV-F 11) | annex rows in the code's form |
| D-14 | (no key) new failure codes | — | — | H3 "Cause mapping (G7)" | every §1 CONTRACT-WINS row needs a pre-registered cause class |

## 3. Direction B (annex rules the code does not check, or checks differently)

| source | annex rule | code | where handled |
|---|---|---|---|
| INV R-1 | `summary:` claim id | never enumerated | row 40 |
| INV R-2 | `rejected_by` WHOLE-FILE | only via the point's class | row 19 |
| INV R-3 | D4 entry per CONTESTED relation | ROW-1 only, and only some relation | row 20 |
| INV R-4 | declared precedence → R7-R | no such field | D-5 |
| INV R-5 | `end(p)` UNORDERED | not computed | row 38d |
| INV R-6 | SLICE-VIEW ≤ 25 lines | unchecked | row 38b |
| INV R-7 | canonical JSON lines | lenient parse; the assembly canonicalizes | row 35 |
| INV R-8 | date and time formats | presence only | row 34 |
| INV R-9 | duplicate claim id fails | last-wins | D-3 (moot) |
| INV R-10 | S1 quotes in bytes / Wr(S) | whole file, whitespace-collapsed | row 37 |
| INV R-11 | §11.2 minimum evidence | audit only | row 38c |
| INV R-12 | step-10 cap and locality | alerts only | row 38a |
| INV R-13 | CONTRACT-DEVIATION names the unread file | enforced at E:205-216 and V:719-723 | **agreement**, no row |
| B-1 | Σ: unknown keys fail in every element | sub-elements open | rows 7a, 7b |
| B-2 | no duplicate keys | FRR last-wins | row 8 |
| B-3 | quote/step by class | unchecked | row 14 |
| B-4 | all `timeline_summary` keys | subset only | row 17 |
| B-5 | closed enums AD:148, 180, 227, 225, 152 | unchecked or partial | rows 31a-31d |
| B-6 | REG enums and forms AD:175, 194, 196, 198, 182, 188 | unchecked | rows 32a-32e, 33 |
| B-7 | `author_role`, `generation_parameters` | str or presence only | row 34 |
| B-8 | timeline historical order; one point per source | list order only | row 38e |
| B-9 | declared stage values | tool-written provenance only | row 16 |
| B-10 | layer separation (AD:62) vs G-12 `strip_quotes` | every `quote` key blanked | row 11b |
| B-11 | text fields scalar (AD:147-150) | only via S-id typing | row 30a |

## 4. Coverage statement

**Why the diff should be complete.**
- **Annex side.** All 200 AD rows were walked. The 68 non-STATED rows each land in §1, in §2, or in the "no disagreement" list below. STATED rows were checked for a matching code check.
- **Code side.** All 1,012 XK-out literals (340 distinct) were assigned to one of:
  - an AD row;
  - a §1 or §2 row;
  - an excluded class: manifest, plan, slice, witness, transcript, READ-LOG, binary-decision or orchestrator data; report and bookkeeping keys; or the tool-written EMPTY object.
- **Dynamic sources** were read in full: R7A:270-311, the U discriminators, pr ENUMS/SCHEMA, the f-string keys, the hard-coded key sets and the assembly refusals.
- **Cross-checks.** INV rows 1-85, R-1…R-13 and REV-F findings 1-11 each map to an AD agreement, a §1 row or a D item. REV-G15 found no missing disagreement beyond the two added in v2 (row 11b, and the knowability gap in row 6).

**No disagreement, so no row:**
- REG/GAP `input_manifest_sha256`: absent in both annex and code.
- KN non-keys, which are either not keys or rejected by closed sets: `p3b_read_source.py`, `object_record`, `bool`, `main`, LINT `fact_id`, FRR `basis`/`what_says_this` (read from slice pairs, r6:263), REG `gap_id`/`detail`, GAP `rs_id`, OBJ `finding`/`topics` (AD:167-168).
- `checklist_examined`, `hub`, `pair_breakdown`, `tier_causing_pair_ids`, the escalation shape and reasons, the rule-(b) self-reference, the SCHEMA-LIMITATION pairing, the semantic ROW-1/2 rules, `relative_timing`, `found_via` and the hub GAP rules.
- REG kind, output_layer, lens, scale, origin, lifecycle_stage, gap_status and PROPOSED definitions.
- GAP's 13-key set; the decided-binary B-form (E:219-253 = R7A:640-651); R-13; the W8 tool classes; the I(run) Read rule.
- The EMPTY rows (AD:68-69, 170): tool-authored (orch:526-567).

**What could still be missed.**
1. **Branch semantics.** XK lists literals, not control flow. A rule carried only by a computed value with no literal is found only by reading, so a reading error is possible.
2. **Code outside the confirmed call graph** is assumed inert (for example `contradiction_precedence`, C:115-119). Of the orchestrator, only the assembly and the prompt were read.
3. **Harness behaviour.** The `content_match` truncation question (INV) needs the witness to settle.
4. **Uncommitted edits.** The H1(b) builder work changes verify, witness, universe and orchestrate lines. The H4 two-way reachability test must be re-run on the post-engineering commit.
5. **Annex E working papers** were not available to AD (AD:36). The EMPTY constants are unverified, but they are tool-authored.
6. **Judgement.** The grouping and the proposals are the worker's own. The option set per row is complete; regrouping does not change which disagreements exist.

## 5. Change log v1 → v2 (REV-G15 findings)

| finding | change |
|---|---|
| M1 (row 11) | Row 11 now strips only values at the six anchored quote locations that E's anchoring accepts. Every other `quote` stays scanned; ranges, quarantine and rsid stay on the full text. New row 11b covers the same G-12 `strip_quotes` hole (V:188-193, 610-620). |
| M2 (row 6) | The default is now EXPOSE (served id printed in the prompt). CONTRACT-WINS (R10 compares the family) is the alternative. Plain CODE-WINS equality is marked unsatisfiable and is not a default. The knowability gap is stated in the row. |
| M3 (row 7) | Split into 7a (CONTRACT-WINS: close every element whose key set AD states; each closure listed as a predicate change) and 7b (REG open until row 29; forbidden keys). |
| m4 | Row 25 is now conditional on 7a. Row 30 is split into 30a (CONTRACT-WINS str check, with 7a) and 30b (definition). |
| m5 | Row 11's CODE-WINS option is flagged unsatisfiable, especially with row 10's union. Row 10's cite is fixed: `<B>#<n>` is at C:159 only, and G-12 keeps rsid on the full text (V:612). |
| m6 | Row 20 now proposes CONTRACT-WINS ("every entry"). CODE-WINS is kept as an equal option, marked as a predicate relaxation. |
| m7 | Row 5 wording now keeps the READ-LOG non-authoritative and reconciled only. The 19↔40 coupling is added in row 19, row 40 and §1a. |
| m8 | Row 31a's domain is now {SOURCE, INFERENCE}, with VERIFIED only for slice-copied mechanical fields. |
| m9 | Row 23 now lists what still constrains residual S-ids (AUDIT, G-01, QUARANTINE, S3 ranges, typing). |
| usability | The header states that each PROPOSAL is the default if the human is silent. §1a dependencies added. Rows 13, 24, 31, 32, 36, 38 and 39 split into sub-choices. D-4 now says EXPOSE is the decided branch; D-12 and D-13 consequences are marked "follows from". Row 39's plain DROP is replaced by "CONTRACT-WINS per item (code drops the check)", in line with H4. Row 22 notes it may already be decided. |
| baseline | HEAD `117d9fa40`: D-1 now records the ack check as removed; E citations renumbered; XK-out re-run (1,012 lines, sha `f3fcfee9…`). |
