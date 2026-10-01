# R7 addendum v2.9: text draft (agent-output annex, amendments to the R7 text, prompt pointer lines)

Drafted 2026-10-01 under G-LOG-0110 and G-LOG-0111 by the v2.9 text drafter. ⚠ authority: generated. **This is a DRAFT. It decides nothing and authorizes nothing.** It is merged into the R7 addendum later, by a separate act; the R7 addendum file itself is not edited here (its sha256 is pinned in code).

## 0. Header

### 0.1 Inputs

Paths are relative to `docs/knowledgeos/chronological-read/`.

| abbrev | input | sha256 |
|---|---|---|
| G15 | `audit-p3b/canary-diag/annex/G15-ADJUDICATION-TABLE.md` v2. **All PROPOSAL defaults adopted (G-LOG-0111)**; §2 D-rows as decided by G1 | `7a258d8cf7f29b094c750f7ff94a287eb11f808af8bec5d4ee91ab9b662d2125` |
| AD | `audit-p3b/canary-diag/annex/ANNEX-DRAFT.md` (contract-first rows; cited `AD:<line>`) | `27991658690706cb7c415e03db0465a7dd328f607eac52a43f806dd3d07a1154` |
| PEND | `audit-p3b/canary-diag/annex/V29-PENDING.md` (P-1…P-11) | `415f2f79eb630bc81e113094aac26ada497cda66184825fe9e5ead702f2b9937` |
| PKG | `audit-p3b/20260930_S5-CANARY-EVALUATION-DECISION.md` v4.1 (§3 H1/H3/H5, §3a, §4 (a)/(b)). §5 (rehearsal) is not contract text and is not used | `2cfc26320c9f93ededdd71474d0cf06fefc57d2bdc69c28cadd008d4869360f8` |
| R7 | `prompts/20260926_2400_p3b-agent-contract-r7-addendum.md` v2.8.1 (cited `R7:<line>`) | `7b68cbc914b9af9edce100b116864aee2f137cd511f2c816a532ec52eebd6d79` |
| C3 | `prompts/20260925_1204_p3b-agent-contract-r2.md` (rev3) | `b8eef043f3b2ea4bbeb8be03fb1487787c6b1b6712455eaf15286299393809da` |
| MAP | `audit-p3b/eg6/EG6-SPEC-A-v2.md` §3 (the frozen cause mapping that R7:186 refers to; read only to place the additions) | `6b596715a7d33f2cf5d5583454384dcd46655aa251846948cba103ea41134a72` |
| code | `scripts/` at branch HEAD `99f5ef2bd` (commits `aa9a2577d..HEAD`: H1(a) `117d9fa40`; H1(b) `51b5223f0`, `6621f8cd4`; H1(c) `63b385a7c`, `335ebc04e`; H3 seal `8a3364ac3`, `17da0bb2d`; H3 anchor typing `f1206ce29`; H3 parse `f7bd41b98`, `c46b28ada`, `99f5ef2bd`) | git blobs |

### 0.2 How to read this draft

- **Part 1** is the annex table that goes into the R7 addendum between the markers, as a new §3.5 (amendment A-27). The verifier is meant to load it like the REGISTRY.
- **Part 2** lists exact edits to the R7 text. Each one quotes the current sentence with its R7 line number and gives the replacement.
- **Part 3** lists the prompt pointer lines. Each one points to an annex row and restates no rule.
- **Code status**, given in the `source` column of Part 1:
  - `impl`: implemented on this branch at `99f5ef2bd`; the text states what the code does.
  - `pending`: an adopted rule that the code does not enforce yet. The text states the rule the code **will** enforce (CONTRACT-WINS, EXPOSE, D-rows not yet built).
  - `agree`: code and contract already agree; no change.
  - `doc`: descriptive, not checked.
- **OPEN** marks a point this draft could not settle from its inputs. The reason is given, and nothing is invented. All OPEN items are collected in §4.
- Rule texts in Part 1 refer only to things in I(run): rev3, R7 including this annex, the plan, the slice and its view, and the dispatch prompt. No code location appears in a rule text.
- Placeholders: `<B>` = batch, `<run>` = dispatched run id, `<label>` = working label, `S####` = an S-id. No real S-id, label name or hold-out id appears in this file.

---

## Part 1. R7 agent-output annex (new §3.5)

**Row address.** A row is addressed by its (artifact, key) pair. Part 3 pointer lines use this address.

**Artifact codes:**

| code | meaning |
|---|---|
| ALL | every agent-written record |
| OBJ | object record |
| REG | research-register record |
| GAP | P1-gap record |
| FRR | file-reading record |
| CALLS | agent tool calls (witnessed) |
| CLAIM | the verifier-side claim search (no agent artifact) |
| CODE | a failure-code family |
| TOOL | a tool-written artifact |
| CE, LINT, RUN-MANIFEST, READ-LOG | files that are no longer agent artifacts under R7 v2.9 |

<!-- R7-ANNEX:BEGIN -->
| artifact | key | type | required | domain/format | rule | source |
|---|---|---|---|---|---|---|
| ALL | (supersession of rev3 and R5/R6) | — | — | — | Under R7, the rev3 schema-E id formats, the §C file names, the §A.4 scratch directory and the §A.1 reader grammar are replaced by R7 §2.6, §5.4 and §5.5; rev3 text on them does not apply. This annex is the complete agent-output schema under R7: where it differs from rev3, R5 or R6 text, this annex governs. R5/R6 text binds an agent only through a row of this annex | G15 row 1 (CODE-WINS); PKG §1 root cause; agree |
| ALL | (line format) | JSON line | required | one JSON object per line, UTF-8, no duplicate keys, no NaN or Infinity | a run file need not be canonical. The assembly writes canonical JSON lines (sorted keys, compact separators) | AD:58; G15 row 35 (CODE-WINS); agree |
| ALL | (duplicate keys) | — | — | — | no key may occur twice in one JSON object; there is no last-wins. In an object, register or P1-gap run file the assembly refuses (R4). In `file-reading-records.jsonl` it is a coded R7-E failure of the [PARSE] family (CODE · [PARSE] duplicate key) | AD:59; G15 row 8 (CONTRACT-WINS); objects/register/GAP agree; FRR pending |
| ALL | (malformed agent JSON) | — | — | — | a line of an agent-written file that is not UTF-8, not JSON, or not a JSON object is a coded failure, never an exception: `file-reading-records.jsonl` → R7-E [PARSE] (CODE · [PARSE]); an object, register or P1-gap run file → the assembly refuses (R4); an assembly file → `SCHEMA parse` | D-10; P-9; impl |
| ALL | (closed schema Σ) | — | — | Σ = the rev3 object record as amended by R7 and by this annex | validation covers required keys, non-null, forbidden and unknown keys, value types, closed enums (every discriminator), cardinality and the uniqueness keys K. An unknown key fails with or without an S-id (T03, T40). An unknown discriminator value is R7-U. An element row marked **closed** admits exactly the keys it lists. An element marked **open** admits further keys, but a further key that carries an S-id is an untyped location → R7-U | AD:59; G15 rows 7a (CONTRACT-WINS), 7b (CODE-WINS); closures listed per element are pending unless marked agree |
| ALL | (S-id citation) | — | — | each S-id written individually as `S####` | every cited S-id is in the run's slice or in a witnessed, non-refused read of the batch (AUDIT); every S-id is in 02-FILES (G-01); hold-out ids never occur (QUARANTINE) | AD:60; agree |
| ALL | (S-id ranges) | — | — | — | forbidden anywhere in an object, register or P1-gap record, quotes included: two S-ids joined by a dash, by two or more dots, or by the words to, through, thru, until, till, bis or up to; and "between S#### and S####" or "from S#### to S####", also with an abbreviated second id. Enumerate with ", " or "/". "/", ":" and arrows are not ranges. The text is matched after `\u` decoding, NFKC, removal of format characters and dash folding | AD:60; G15 row 9 (CODE-WINS); agree |
| ALL | (INV-LEX mentions) | — | — | — | an S-id in a META or NONE location is a mention only. It creates no claim, evidence, precedence or lifecycle, and stays subject to G-01, AUDIT, QUARANTINE, S3 and its META row's rule | AD:61; R7 §3.0; agree |
| ALL | (F-ids and FIREWALL-LIMITED) | — | — | — | no F-id (`F####`) outside a quote (G-01). No file marked FIREWALL-LIMITED in the slice may be cited as evidence | G15 row 39d (CODE-WINS); agree |
| ALL | (layer separation) | — | — | — | layer-B/C content never enters a layer-A field; no timeline point cites a register record (G-12). The layer-A rows below (OBJ · pointer phrases, register ids, register statement text, research_time) make this checkable | AD:62; G15 rows 10, 11, 11b |
| OBJ, REG, GAP | run_id | str | required | exactly `<B>-R7` (the assembly id) | the dispatched run id never appears here (T123). The dispatched run id is used only for the ledger directory, the reader's `--run`, the READ-LOG, I(run) and the binding line | AD:63; G15 row 1; D-3; agree |
| OBJ, REG, GAP | batch_id | str | required | `<B>` | — | AD:64; agree |
| OBJ, REG, GAP | contract_sha256 | str | required | 64 lower-case hex | copy the value of the slice field `contract_sha256`. It is the manifest entry's `contract_sha256`, which is the rev3 contract's sha256; it is **not** the `contract.sha256` of R7 §2.5 | AD:65; D-4 (EXPOSE, decided); agree |
| OBJ | input_manifest_sha256 | str | required | 64 lower-case hex | copy the value of the slice field `input_manifest_sha256` | AD:70; D-4 (EXPOSE, decided); agree |
| REG, GAP | input_manifest_sha256 | — | — | — | not a key of the register or P1-gap record. In a P1-gap record it fails the closed key set | AD:71; G15 §4 (no disagreement); agree |
| OBJ, REG, GAP | model_id | str | required | exactly the string given on the dispatch prompt's `model_id:` line; it is one of `claude-opus-5-5`, `claude-opus-5-5[1m]` | the assembly refuses an object whose `model_id` differs from the orchestrator's served id (R10). Every record of the run carries the same value | AD:66; G15 row 6 (EXPOSE); the prompt line is pending (Part 3, PL-1) |
| OBJ, REG, GAP | generation_parameters | str or obj | required | a string, or a JSON object | any other JSON type fails | AD:67; G15 row 34 (CONTRACT-WINS); pending |
| OBJ | (EMPTY object) | — | EMPTY path only | Annex E (EMPTY-OBJECT v1) | tool-written by the assembly. Agents never write an EMPTY object | AD:68, 69, 170; G15 §4; agree |
| OBJ, REG | (forbidden status keys) | — | — | — | `status`, `STATUS` and `corpus_status` are forbidden keys in object and register records | AD:165, 166; G15 row 7b (CODE-WINS); agree |
| OBJ | (closed top level) | — | — | the rev3 schema-E object keys as amended here | the object's top-level key set is closed. Slice-only names (`best_historical_date_basis`, `mtime_block`, `order_evidence`, `source_meta`, `in_checklist`), `finding`, `topics` and `research_time` are not object keys and fail | AD:160-168; G15 rows 24b (CODE-WINS), 10; agree |
| OBJ | working_label | str | required | the assigned label | each assigned label exactly once (G-02) | AD:75; agree |
| OBJ | tier | enum | required | {U, Z} | copy the slice `tier`. Tier Z: `semantic_status` null, the H-11a note, rule ROW-0 | AD:76; G15 row 24a (CODE-WINS); agree |
| OBJ | tier_causing_pair_ids | [str] | required | pair ids | registry NONE: no S-id may occur | AD:77; agree |
| OBJ | hub | bool | required | true or false | copy the slice `hub` | AD:78; agree |
| OBJ | timeline | [obj] | required | a JSON list; `[]` when no timeline evidence exists | with no evidence write `timeline: []`; NOT-EVIDENCED-IN-CAPTURE is then carried by `births` and `current_lifecycle`. A non-object element fails (T04). The predecessor of a point is the previous list element. Historical order and completeness (one point per stating source) are audited, not checked | AD:79, 80; G15 rows 12 (AUTHORING), 38e (CODE-WINS); agree |
| OBJ | timeline[*] | obj | per point | closed: {source_id, historical_position, date_basis, order, states, change_vs_previous, date_applies_to_file} | uniqueness key `source_id` (T42) | AD:79; G15 row 7a; agree (closed today) |
| OBJ | timeline[*].source_id | str | required, non-null | `S####` | missing or null → R7-U (T01, T02) | AD:81; agree |
| OBJ | timeline[*].historical_position | str | required | free non-empty string | registry META. Not a precedence input. S-ids allowed (META row exists) | AD:82; G15 row 13a (AUTHORING); agree |
| OBJ | timeline[*].date_basis | str | required | free non-empty string | not a precedence input. Registry META (new row, A-22), so S-ids are allowed once that row exists; until then an S-id here is untyped → R7-U | AD:83; G15 row 13a (AUTHORING); D-11; META row pending |
| OBJ | timeline[*].order | enum | required | {ORDERED, UNORDERED-BLOCK} | a NOT-CONFIRMED point keeps its order value (null only with a rule-(b) escalation, F1). UNORDERED-BLOCK position is never precedence | AD:84; agree |
| OBJ | timeline[*].states | obj | required | closed: ⊆ {epistemic_class, quote, step} | — | AD:85; G15 row 7a (CONTRACT-WINS); pending |
| OBJ | timeline[*].states.epistemic_class | enum | required | {SOURCE, INFERENCE} | SOURCE ⇒ a non-empty `quote`; INFERENCE ⇒ a non-empty `step`. The two are not mutually exclusive | AD:86; G15 row 14 (CONTRACT-WINS); domain agree, class ⇒ key rule pending |
| OBJ | timeline[*].states.quote | str | with SOURCE | verbatim source text | registry QUOTE of `timeline[*].source_id`. Anchored by the verifier on the owning reading run's witnessed bytes (§6) | AD:87; G15 row 14; agree |
| OBJ | timeline[*].states.step | str | with INFERENCE | the reasoning step, written out | registry META (new row, A-22) | AD:88; G15 row 14; D-11; META row pending |
| OBJ | timeline[*].change_vs_previous | enum | required | {FIRST, RESTATES, EXTENDS, NARROWS, CHANGES-DEFINITION, CHANGES-TYPE, CHANGES-TERM, CONTRADICTS, RETRACTS, NOT-COMPARABLE} | FIRST, RESTATES, EXTENDS and NOT-COMPARABLE need no whole file; all others need WHOLE-FILE. CONTRADICTS ⇒ the point is in `contradicted_by` with the predecessor as target; RETRACTS ⇒ the point is in `rejected_by`; with no predecessor → R7-R. Missing → R7-U (T39) | AD:89; agree |
| OBJ | timeline[*].date_applies_to_file | enum or null | required on every point | {CONFIRMED, NOT-CONFIRMED, NOT-ASSESSED} | write NOT-ASSESSED where the question does not arise. null only with a rule-(b) escalation whose `field` is `timeline[S####].date_applies_to_file`. This value stays agent-attested: CONFIRMED is a condition of a dated position | AD:90; G15 row 15 (CODE-WINS); PKG H1 agent residual; agree |
| OBJ | (precedence) | — | — | — | agents declare no precedence. Precedence between timeline points is derived by the verifier from the slice and 02-FILES metadata (R7 §4.2) | AD:91; D-5 (decided); pending |
| OBJ | (declared stage values) | — | — | — | agents declare no stage value. Stage values are tool-written (R7-PROVENANCE) | AD:92; G15 row 16 (CODE-WINS); agree |
| OBJ | timeline_summary | obj | required | closed: exactly {first_lexical, first_conceptual, first_formal, first_operational, first_governance, later_support, later_refinement, contradicted_by, rejected_by, current_lifecycle} | all ten keys are present | AD:93; G15 row 17 (CONTRACT-WINS); pending (only ⊆ today) |
| OBJ | timeline_summary.first_<kind> | str | required | as `births.<kind>` | copy `births.<kind>`; compared on its S-id set | AD:94; G15 row 18 (CODE-WINS); agree |
| OBJ | timeline_summary.later_support | [str] | required | JSON list of unique `S####` strings | each element is a `timeline[*].source_id` of this object whose point is RESTATES. Lateness is judged on verifier-derived precedence (R7 §4.1.5; OPEN-3) | AD:95; G15 row 18 (CODE-WINS); D-5; membership agree, lateness pending |
| OBJ | timeline_summary.later_refinement | [str] | required | JSON list of unique `S####` strings | each element is a `timeline[*].source_id` of this object whose point is EXTENDS, NARROWS or CHANGES-*. Lateness as for later_support | AD:96; G15 row 18 (CODE-WINS); D-5; membership agree, lateness pending |
| OBJ | timeline_summary.rejected_by | [str] | required | JSON list of unique `S####` strings | each element is a `timeline[*].source_id` of this object. Each element's source has reading state WHOLE-FILE with complete witnessed coverage (a direct check, else R7-E) | AD:97; G15 rows 18 (CODE-WINS), 19 (CONTRACT-WINS); format agree, direct check pending |
| OBJ | timeline_summary.contradicted_by | [obj] | required | elements closed: {source_id, contradicts} | `source_id` and `contradicts` are two distinct timeline points of this object. Needs a CONTRADICTION fact (`contradicts_source` = the target) and WHOLE-FILE. Uniqueness on (source_id, contradicts) | AD:98; agree (closed today) |
| OBJ | timeline_summary.current_lifecycle | str | required | free string | the substring `SUPERSEDED` appears iff `superseded_by_sources` is non-empty | AD:99; G15 row 21 (AUTHORING); agree |
| OBJ | superseded_by_sources | [obj] | required | elements closed: {source_id} | EVIDENTIARY LIFECYCLE, WHOLE-FILE (a LIFECYCLE fact with `lifecycle` = `SUPERSEDED`). Agents write no `position`: the verifier derives the A.10 file-level position (ISO `YYYY-MM-DD` or `UNDATED`) and reports it | AD:100, 101; G15 row 22 (CONTRACT-WINS); D-5; pending (OPEN-4) |
| OBJ | semantic_status | enum or null | required | {null, CONTESTED, HOMONYM-SPLIT, `RECONCILED(<relationship>/<basis>, type <tc>)[; …]`, IDENTITY-UNWITNESSED} | Tier Z: null. ROW-0 (Tier U), ROW-3 and ROW-4: the value and note are copied from the slice `semantic_status_mechanical`. ROW-1 and ROW-2 need d4 or d5 evidence | AD:102; G15 row 24a (CODE-WINS); agree |
| OBJ | semantic_status_rule | enum | required | {ROW-0, ROW-1, ROW-2, ROW-3, ROW-4} | — | AD:103; agree |
| OBJ | semantic_status_note | str | Tier Z, ROW-0/3/4 | Tier Z: `NO-PAIR-EVIDENCE — out of domain (H-11a option iii)`; ROW-0/3/4: copied from the slice | registry META | AD:104; G15 row 24a; agree |
| OBJ | (CONTESTED via D4) | — | — | — | if `semantic_status` is CONTESTED with ROW-1, every `timeline_summary.contradicted_by[*].source_id` has a `semantic_evidence.d4` entry, and the d4 sources are PRIMARY per the slice `source_meta` (G-08) | AD:98; G15 rows 20 (CONTRACT-WINS), 39b; "every" pending, G-08 agree |
| OBJ | semantic_evidence | obj | required | {d4: [...], d5: [...]} | d4 entries are EVIDENTIARY CONTRADICTION, whole; d5 entries are EVIDENTIARY TWO-CONCEPT, whole | AD:105; agree |
| OBJ | semantic_evidence.d4[*], semantic_evidence.d5[*] | obj | per entry | closed: {source_id, quote} | `quote` is QUOTE of the entry's `source_id`, anchored by the verifier | AD:105; G15 rows 7a (CONTRACT-WINS), 25; pending |
| OBJ | pair_breakdown | obj | required | map "relationship\|basis" → count | equals the consumed pairs exactly (G-05); empty for Tier Z; registry NONE | AD:106; agree |
| OBJ | type_status | enum or null | required | {CLOSED, INCOMPLETE, UNTYPED, null} | null only with an escalation for it; CLOSED needs a cited row with a complete type signature | AD:107; agree |
| OBJ | mathematical_status | enum or null | required | {CONSISTENT, INCONSISTENT, UNDER-SPECIFIED, UNDECIDABLE-FROM-CORPUS, NOT-APPLICABLE, null} | null only with an escalation; NOT-APPLICABLE only with a reason; INCONSISTENT needs two quoted statements | AD:108; agree |
| OBJ | primary_layer | enum | required | {FOUNDATIONAL, DERIVED, OPERATIONAL, META-THEORETICAL, LAYER-UNRESOLVED} | — | AD:109; agree |
| OBJ | secondary_roles | [enum] | required | {FOUNDATIONAL, DERIVED, OPERATIONAL, META-THEORETICAL} | — | AD:110; agree |
| OBJ | escalations[*] | obj | per entry | closed: {field, reason, detail, hub_record?} | hub: one LOAD entry per hit-bearing absence dimension. A null field needs a SCHEMA-LIMITATION escalation and a SCHEMA-LIMITATION register record | AD:111; agree (closed today) |
| OBJ | escalations[*].field | str | required | hub LOAD: `absences.<dimension>`. If it carries an S-id: exactly `timeline[S####].<order or date_applies_to_file or change_vs_previous>` with the S-id among this object's timeline source_ids | META; never a source reference; otherwise R7-U (T103, T104) | AD:112; agree |
| OBJ | escalations[*].reason | enum | required | {LOAD, SCHEMA-LIMITATION, TIMESTAMP-ANOMALY, G-08, CENSUS-READING-DISAGREEMENT, CONTRACT-DEVIATION, OTHER} | — | AD:113; agree |
| OBJ | escalations[*].detail | str | required | text | META. A CONTRACT-DEVIATION detail names the unread file's S-id and the reason. On S1 NO: reason OTHER, detail `VERDICT-EVIDENCE-CONFLICT: <pair_id>` | AD:114; agree |
| OBJ | escalations[*].hub_record | obj or str | hub LOAD entries | the slice `hub_record`, as an object or as its JSON string | equals the slice line | AD:115; G15 row 24a (CODE-WINS); agree |
| OBJ | births | obj | required | keys {lexical, conceptual, formal, operational, governance} | — | AD:116; agree |
| OBJ | births.<kind> | str | required | {`ESTABLISHED-<KIND>-BIRTH[S####]`, `MOVED[S####, quote]`, `UNORDERED-BLOCK[BULK-nn]`, `BIRTH-UNRESOLVED-MTIME-ONLY[S####]`, `ESCALATED[TIMESTAMP-ANOMALY: reason]`, `ESCALATED[G-08: sole basis S#### is SECONDARY-SYNTHESIS, PROVENANCE-UNRESOLVED or UNKNOWN]`, `NOT-EVIDENCED-IN-CAPTURE`} | **birth basis** = the first bracketed S-id of an ESTABLISHED, MOVED or BIRTH-UNRESOLVED-MTIME-ONLY value. A BIRTH claim exists only for the birth basis (whole-file unless BIRTH-UNRESOLVED-*). S2 applies to the birth basis and to the S-id named by an `ESCALATED[G-08: …]` value: it must be a row source of the label. ESTABLISHED needs a CONFIRMED timeline point; the basis is PRIMARY per the slice `source_meta` (G-08). BIRTH-UNRESOLVED-MTIME-ONLY uses the slice `source_meta` values. Other S-ids in the value (a MOVED quote, a TIMESTAMP-ANOMALY reason) create no claim and stay subject to AUDIT, G-01, QUARANTINE, S3 ranges and this row's typing | AD:117; G15 rows 23 (CONTRACT-WINS), 39b, 24b; D-11 (decided); claim and S2 scope pending, G-08 agree |
| OBJ | absences.<dim> | obj | one per dimension | closed: {resolution, negative_label, population_basis, supplied_by, reason, relative_timing?} | — | AD:119; agree (closed today) |
| OBJ | absences.<dim>.resolution | enum | required | {FOUND, GENUINELY-UNDEFINED-AFTER-CENSUS, FIREWALL-BLOCKED, ESCALATED} | the value is `GENUINELY-UNDEFINED-AFTER-CENSUS`; the registry's `GENUINELY-UNDEFINED` names the prefix class. Hub hit-bearing dimension → ESCALATED | AD:120; G15 row 2 (CODE-WINS); agree |
| OBJ | (GENUINELY-UNDEFINED census) | — | — | — | GENUINELY-UNDEFINED-AFTER-CENSUS requires a complete census, which means all three of: (1) every file of the label's reading runs is WHOLE-FILE, except a conforming FALSE-HIT decided file; (2) no witnessed ABSENCE fact with `finding` DEFINES exists for the dimension; (3) every stage-2 value of the dimension is FALSE-HIT or UNSUPPLIED-DIMENSION, with dispositions present | AD:119; G15 row 26 (CODE-WINS); agree |
| OBJ | absences.<dim>.negative_label | str | required | {NEGATIVE-CENSUS, NEGATIVE-BOUNDED} | copy the slice DIMENSION search-record value. NEGATIVE-CENSUS only when there is no hit at all | AD:121; G15 row 24a (CODE-WINS); agree |
| OBJ | absences.<dim>.population_basis | str | required | `DISCOVERY-POPULATION (HS-3d32dd44d162)` | — | AD:122; agree |
| OBJ | absences.<dim>.supplied_by | obj or null | required | null unless `resolution` = FOUND; then closed {source_id, anchor, quote} | FOUND needs: a FOUND stage-2 hit disposition for that source, a whole-file reader read of it at step 1 or 7, and a PRIMARY source per the slice `source_meta` (G-08). EVIDENTIARY ABSENCE, whole | AD:123; G15 rows 25 (CODE-WINS), 7a, 39b; null rule and FOUND conditions agree, closure pending |
| OBJ | absences.<dim>.supplied_by.anchor | str | with supplied_by | free non-empty string naming a heading or §-anchor | line numbers are never anchors (rev3). Checked for presence only. Registry META (new row, A-22) | AD:124; G15 row 13b (AUTHORING); D-11; presence agree, META row pending |
| OBJ | absences.<dim>.supplied_by.quote | str | with supplied_by | verbatim | QUOTE of `supplied_by.source_id`; anchored | AD:125; agree |
| OBJ | absences.<dim>.reason | str | required | justification text | META; no claim, no anchor | AD:126; agree |
| OBJ | absences.<dim>.relative_timing | enum | optional | {LATER-THAN-FIRST-APPEARANCE} | Track-B rule (rev3 §14.5): when the object's earliest evidence is Track A, a FOUND resting solely on a Track-B source needs this value | AD:127; G15 row 39c (CODE-WINS); agree |
| OBJ | (Track-B rules, rev3 §14.5) | — | — | — | when the object's earliest evidence is Track A (slice `d23_track`), no birth, FOUND (without `relative_timing`), dependency edge, `status_basis` entry or CONTESTED status rests solely on Track-B sources (D-23) | G15 row 39c (CODE-WINS); agree |
| OBJ | stage2_dispositions | [obj] | required | a list; hub: empty | one entry per distinct stage-1 hit key. Decided binary files: at least one disposition if the file is a stage-2 hit file | AD:128; agree |
| OBJ | stage2_dispositions[*] | obj | per entry | closed: {source_id, hit_kind, hit_key, term_index, method, by_dimension, reason} | no `offsets` key: STAGE-2A-2B is not admissible under R7 | AD:128, 134; D-12 (decided); key set agree, `offsets` removal pending |
| OBJ | stage2_dispositions[*].source_id | str | required | `S####` | — | AD:135; agree |
| OBJ | stage2_dispositions[*].hit_kind | enum | required | {raw, ledger} | — | AD:129; agree |
| OBJ | stage2_dispositions[*].hit_key | int or str | required | copied from the slice LABEL-HITS entry with the same JSON type: raw → the integer character offset; ledger → the anchor value unchanged | each (source_id, hit_kind, hit_key, term_index) matches exactly one slice LABEL-HITS pair. A ledger `hit_key` byte-equal to a stage-1 ledger key of the same source in the label's own slice is exempt from typing; any other `hit_key` that carries an S-id is an untyped location → R7-U | AD:130; G15 row 27 (CODE-WINS); D-9 (decided); impl |
| OBJ | stage2_dispositions[*].term_index | int | required | copied from the slice LABEL-HITS entry | — | AD:131; G15 row 27 (CODE-WINS); agree |
| OBJ | stage2_dispositions[*].method | enum | required | {WHOLE-FILE, BINARY-DECIDED, NOT-CONSUMED-ESCALATED} | WHOLE-FILE, or any non-ESCALATED dimension value, needs every page of the file witnessed. Otherwise use NOT-CONSUMED-ESCALATED: every dimension ESCALATED plus a CONTRACT-DEVIATION escalation naming the file. BINARY-DECIDED only for a FALSE-HIT decided file (R7 §6.1) | AD:132; D-12 (decided); G15 row 27; enum pending |
| OBJ | stage2_dispositions[*].by_dimension.<dimension> | enum | every DIMENSION of the label | {FOUND, FALSE-HIT, UNSUPPLIED-DIMENSION, ESCALATED} | BINARY-DECIDED: all FALSE-HIT; NOT-CONSUMED-ESCALATED: all ESCALATED | AD:133; agree |
| OBJ | stage2_dispositions[*].reason | str | required | justification text | META | AD:136; agree |
| OBJ | (stage-2 hit file read) | — | — | — | a stage-2 hit file must be read (at least one page at step 1 or 7), unless it is a conforming decided file (G-04) | G15 row 27 (CODE-WINS); agree |
| OBJ | census_reading_disagreements[*] | obj | per entry | closed: {dimension, source_id, anchor, quote, stage1_terms} | EVIDENTIARY CENSUS, whole; the dimension resolves ESCALATED, never FOUND | AD:137; G15 row 7a (CONTRACT-WINS); closure pending |
| OBJ | census_reading_disagreements[*].anchor | str | required | free non-empty string naming a heading or §-anchor; never a line number | not checked beyond presence. Registry META (new row, A-22) | AD:138; G15 row 13b (AUTHORING); D-11; META row pending |
| OBJ | census_reading_disagreements[*].stage1_terms | [str] | required | the stage-1 term strings, as in the slice LABEL-HITS `terms` | not checked. Registry META (new row, A-22) | AD:139; G15 row 13c (AUTHORING); D-11; META row pending |
| OBJ | census_reading_disagreements[*].quote | str | required | verbatim | QUOTE of the entry's `source_id`; anchored | AD:140; agree |
| OBJ | dependency_edges[*] | obj | per edge | closed: {target_label, kind, source_id, quote} | only with a source row that states the dependency. EVIDENTIARY DEPENDENCY, not whole. Agents write no `edge_class`: the verifier derives it from the edge's own quote and source (R2 needs a quote; R1 needs a plan row source) | AD:141, 143; G15 row 7a (CONTRACT-WINS); D-6 (decided); pending |
| OBJ | dependency_edges[*].kind | enum | required | {DEFINITIONAL, DERIVATIONAL, USAGE, EXPLANATORY, VALIDATION, GOVERNANCE} | — | AD:142; agree |
| OBJ | dependency_edges[*].quote | str | required | verbatim | QUOTE of the edge's `source_id`; anchored | AD:141; agree |
| OBJ | status_basis | obj | required | {<status field>: entry} | no entry is required. Each entry present has a non-empty `anti_projection` | AD:144, 145; G15 row 28 (AUTHORING); agree |
| OBJ | status_basis.<field> | obj | per entry | closed: {sources, rule_or_reasoning, epistemic_class, what_says_this, what_would_make_this_wrong, anti_projection} | — | AD:144; G15 row 7a (CONTRACT-WINS); pending |
| OBJ | status_basis.<field>.sources | [str] | required | `S####` | META. Every S-id is the source of a claim of this object (definition: OBJ · (verified cited sources)) | AD:146; G15 row 30b (CODE-WINS); agree |
| OBJ | status_basis.<field>.rule_or_reasoning, .what_says_this, .what_would_make_this_wrong | str | required | strings | any other JSON type fails, with or without an S-id. META | AD:147, 149, 150; G15 row 30a (CONTRACT-WINS); pending |
| OBJ | status_basis.<field>.epistemic_class | enum | required | {SOURCE, INFERENCE, VERIFIED} | SOURCE or INFERENCE. VERIFIED only on entries for the slice-copied mechanical fields `tier`, `pair_breakdown`, `hub` and a ROW-0/3/4 `semantic_status`. Everything else fails | AD:148; G15 row 31a (CONTRACT-WINS); pending |
| OBJ | status_basis.<field>.anti_projection | str | required | non-empty string answering the rev3 §14.4 question ("Would this status be the same if only sources up to the cited early source existed?") | G-08: present | AD:151; G15 row 28 (AUTHORING); agree |
| OBJ | (verified cited sources) | — | — | — | the sources of the verifier-enumerated claims of this object: timeline points, birth bases, `contradicted_by` and `superseded_by_sources` sources, a FOUND `supplied_by` or stage-2 FOUND source, edge sources, d4/d5 entries and census entries | G15 row 30b (CODE-WINS); D-11; agree |
| OBJ | track_composition | obj | required | keys ⊆ {TRACK-A-PHASE-MEASURE, TRACK-A-VERIFICATION-CLUSTER-UNCONFIRMED, TRACK-B-GAP-DISCOVERY, UNCLASSIFIED}; values non-negative integers | registry NONE | AD:152; G15 row 31d (CONTRACT-WINS); pending |
| OBJ | hindsight_dependency | [str] | required (may be empty) | `S####` | META. Every S-id is a verified cited source (OBJ · (verified cited sources)) | AD:153; G15 row 30b (CODE-WINS); agree |
| OBJ | proposed_by | str | required | `AI-AGENT` | one object-level key. It satisfies rev3 §16.5 and §18 for every AI-derived field of the record | AD:154; G15 row 3 (CODE-WINS); agree |
| OBJ | evidence_presentation | str | required | `V1-PLUS-ROWS` | — | AD:155; agree |
| OBJ | record_status | enum | required | {PROPOSED} | G-11 | AD:156; agree |
| OBJ, REG | author_role | str | required | exactly `AI-AGENT` | — | AD:157, 190; G15 row 34 (CONTRACT-WINS); pending (str only today) |
| OBJ | analysis_date | str | required | `YYYY-MM-DD` (full match) | — | AD:158; G15 row 34 (CONTRACT-WINS); pending |
| OBJ | checklist_examined | [int] | only if the slice has `in_checklist: true` | §9C question numbers 1–23 | all 23 questions | AD:159; agree |
| OBJ | (layer-A pointer phrases) | — | — | case-insensitive, whitespace-normalized: "see register", "see the register", "research register", "research-register", "register record", "register id", "register entry", "rs_id", "rs-id", "rs id", "rsid", "cf register", "cf. register", "cf the register", "cf. the register", and "register" followed by OBSERVATION, GAP, HYPOTHESIS, STRUCTURE-CANDIDATE, SCHEMA-LIMITATION, METHODOLOGICAL-DEFICIENCY or SUGGESTION-<word> | forbidden in an object record, except inside a value at one of the six anchored quote locations (OBJ · (anchored quote locations)) whose quote the verifier anchors. G-12 and S3 use this one list. A `quote` key anywhere else is scanned | AD:62; G15 rows 10 (CODE-WINS), 11 (CONTRACT-WINS), 11b (CONTRACT-WINS); one list pending (two lists today), restricted strip pending |
| OBJ | (anchored quote locations) | — | — | `timeline[*].states.quote`; `absences.<dim>.supplied_by.quote` with resolution FOUND; `dependency_edges[*].quote`; `semantic_evidence.d4[*].quote`; `semantic_evidence.d5[*].quote`; `census_reading_disagreements[*].quote` | only these six are exempt from the pointer-phrase and register-statement tests, and only where the verifier's anchoring accepts the quote. S-id ranges, quarantine and register ids are checked on the full text | G15 rows 11, 11b (CONTRACT-WINS); pending |
| OBJ | (register ids in layer A) | — | — | `<B>-R7:<B>:<n>`, `<B>:<n>` and `<B>#<n>` | forbidden anywhere in an object record, quotes included | G15 row 10 (CODE-WINS); `<B>#<n>` in G-12 pending |
| OBJ | (register statement text) | — | — | — | the whitespace-normalized `statement` of a register record of the batch that has at least 40 characters must not occur inside an object string value outside the six anchored quote locations | G15 rows 10, 11b; restricted strip pending |
| OBJ | (OMQ-14 row sources) | — | — | — | a source whose slice rows are typed CONTRADICTION, CORRECTION or RETRACTION is read whole, or named in a CONTRACT-DEVIATION escalation (READ-COVERAGE) | G15 row 39b (CODE-WINS); agree |
| OBJ | (unread required file) | — | — | — | a non-WHOLE-FILE required file needs a CONTRACT-DEVIATION escalation naming it | R7 §6; G15 §3 R-13; agree |
| OBJ | (§11.2 minimum evidence) | — | — | — | an audit criterion (rev3 §21); descriptive, not checked | AD:107-108; G15 row 38c (CODE-WINS); doc |
| OBJ | (end(p), UNORDERED marking) | — | — | — | descriptive, not checked. Agents compute no end(p) | AD:100; G15 row 38d (DROP); doc |
| REG | (record top level) | obj | — | **open** | the register record is open: keys beyond the rows below are free (rev3 §13.4, §13.5, §13.7, §13.8 content keys), but a further key carrying an S-id is untyped → R7-U. Re-decided once the content keys are named | AD:197; G15 rows 7b (CODE-WINS), 29 (AUTHORING); agree |
| REG | rs_id | str | required | `<B>-R7:<B>:<n>`, n = 1000·L + k (L = the label's 1-based manifest position, k = 1…999 = the record's position among the run's register records) | an n outside the label's range: the assembly refuses (R11) | AD:171; G15 row 1; agree |
| REG | working_label | str | required | the run owner's label | another label: the assembly refuses (T128) | AD:173; agree |
| REG | kind | enum | required | {OBSERVATION, GAP, SUGGESTION-RESEARCH, SUGGESTION-METHOD, HYPOTHESIS, STRUCTURE-CANDIDATE, SCHEMA-LIMITATION, METHODOLOGICAL-DEFICIENCY} | — | AD:174; agree |
| REG | topics | [str] | required (one or more) | each ∈ {CONTRADICTION, AMBIGUITY, HIDDEN-DISTINCTION, POSSIBLE-DUPLICATE, TERMINOLOGY-INSTABILITY, TYPE-DRIFT, INVARIANT-CANDIDATE, TRANSITION-RULE-CANDIDATE, MATHEMATICAL-STRUCTURE, MEASUREMENT-PROBLEM, COUNTEREXAMPLE, ONTOLOGY-GAP, UNRESOLVED-RELATIONSHIP, IMPORTANT-ABSENCE, HINDSIGHT-RISK, CROSS-TRACK, VERDICT-EVIDENCE-CONFLICT} or matches `PROPOSED:<NAME>` | a PROPOSED topic needs a definition in `proposed_topic_definitions` (G-12) | AD:175; G15 row 32a (CONTRACT-WINS); closure pending |
| REG | lens | enum | required | {MATHEMATICAL, STATISTICAL, DDD, LOGIC, EPISTEMIC, CHRONOLOGICAL, MIXED} | — | AD:177; agree |
| REG | scale | enum | required | {OBJECT} | — | AD:178; agree |
| REG | statement | str | required | text | — | AD:179; agree |
| REG | epistemic_class | enum | required | {RESEARCH-OBSERVATION, DOMAIN-INTERPRETATION, EXTERNAL-THEORY-COMPARISON, RESEARCH-SUGGESTION, HYPOTHESIS, THEORY-CANDIDATE} | — | AD:180; G15 row 31b (CONTRACT-WINS); pending |
| REG | output_layer | enum | required | {B, C} | determined by `kind` (rev3 §13.2) | AD:181; agree |
| REG | supporting_evidence[*] | obj | required | closed: ⊆ {source_id, anchor, quote, evidence_kind}, with `source_id` and at least one of `anchor`, `quote` | — | AD:182; G15 rows 7a, 32d (CONTRACT-WINS); pending |
| REG | supporting_evidence[*].evidence_kind | enum | required | {CORPUS, EXTERNAL-THEORY} | EXTERNAL-THEORY never sets a corpus STATUS | AD:183; agree |
| REG | supporting_evidence[*].anchor | str | optional | free non-empty string naming a heading or §-anchor; never a line number | not checked beyond presence | G15 row 13b (AUTHORING); agree |
| REG | historical_anchor[*] | obj | required (non-empty) | closed: {source_id, historical_position, date_basis} | kept separate from `research_time` (G-12) | AD:184; G15 row 7a (CONTRACT-WINS); closure pending |
| REG | historical_anchor[*].historical_position, historical_anchor[*].date_basis | str | required | free non-empty strings | not precedence inputs | G15 row 13a (AUTHORING); agree |
| REG | research_time | str | required | an ISO-8601 datetime (UTC) | never backdated; never used for ordering | AD:185; G15 row 34 (CONTRACT-WINS); parse pending |
| REG | origin | str | required | `P3B` | — | AD:186; agree |
| REG | related_labels | [str] | required | labels | — | AD:187; agree |
| REG | derived_from_records | [str] | required | each element matches the batch `rs_id` grammar `<B>-R7:<B>:<n>` | — | AD:188; G15 row 32e (CONTRACT-WINS); pending |
| REG | lifecycle_stage | enum | required | {OBSERVED, ANALYSED, HYPOTHESIS-STATED, TEST-DEFINED} | HYPOTHESIS and STRUCTURE-CANDIDATE reach at least TEST-DEFINED | AD:189; agree |
| REG | gap_status | enum | kind GAP only | {NOT-FOUND-IN-CAPTURE, NOT-FOUND-BOUNDED, NOT-FOUND-AFTER-CENSUS, NOT-FOUND-LOAD-ESCALATED} | hub hit-bearing dimension: NOT-FOUND-LOAD-ESCALATED | AD:191; agree |
| REG | proposed_topic_definitions | obj | only with a PROPOSED topic | {`PROPOSED:<topic>`: definition} | — | AD:192; agree |
| REG | test_plan_sha256 | — | — | — | not an agent key. The verifier hashes the canonical JSON of the test-plan fields in the register record itself. Disclosed: a post-run hash attests consistency, not pre-registration order | AD:193; D-7 (decided); pending (OPEN-5) |
| REG | (profile keys) | — | HYPOTHESIS, STRUCTURE-CANDIDATE | exactly these 7 are required: falsification_condition, validation_question, competing_hypotheses, contradicting_evidence, temporal_scope, claim_type, evidence_level | further keys are free | AD:194; G15 row 29 (AUTHORING); agree |
| REG | claim_type | enum | profile | {EMPIRICAL-GENERALIZATION, HISTORICAL, DEFINITIONAL, STRUCTURAL, EXPLANATORY} | — | AD:194; G15 row 32b (CONTRACT-WINS); pending |
| REG | temporal_scope, evidence_level | — | profile | present | descriptive, not checked: the "computed per A.10" obligation is dropped | AD:194; G15 row 33 (DROP); doc |
| REG | external_correspondence | enum | external comparison records | {CORRESPONDS, CORRESPONDS-PARTIALLY, DOES-NOT-CORRESPOND, NOT-DETERMINED} | never changes the corpus-evidence status | AD:198; G15 row 32b (CONTRACT-WINS); pending |
| REG | relation_source, §13.11 property statuses | — | STRUCTURE-CANDIDATE | rev3 §13.11 forms | descriptive, not checked, until the content key names are fixed | AD:195; G15 rows 32b, 29; doc |
| REG | execution_impact | enum | SUGGESTION-* and METHODOLOGICAL-DEFICIENCY | SUGGESTION-*: {NONE, DEFER-TO-P4+, AFFECTS-METHOD}; METHODOLOGICAL-DEFICIENCY: {NONE, AFFECTS-CURRENT-BATCH, AFFECTS-METHOD} | required for these kinds, in its per-kind enum | AD:196; G15 row 32c (CONTRACT-WINS); pending |
| REG | (VERDICT-EVIDENCE-CONFLICT record) | — | on each S1 NO | topic VERDICT-EVIDENCE-CONFLICT with the exact pair token | S1 | AD:199; agree |
| REG | (SCHEMA-LIMITATION record) | — | for each field the closed values cannot represent | kind SCHEMA-LIMITATION | paired with a null and a SCHEMA-LIMITATION escalation | AD:200; agree |
| GAP | (file name) | — | — | the run writes `p1-gap.jsonl`; the assembly writes `p1-gap-capture.jsonl` from it | a run-directory `p1-gap-capture.jsonl` is ignored | AD:201; G15 row 1 (CODE-WINS); agree |
| GAP | (record) | obj | — | closed: exactly {run_id, batch_id, contract_sha256, model_id, generation_parameters, gap_id, working_label, source_id, anchor, quote, what_p1_missed, dimension, found_via} | — | AD:201-210; G15 §4; agree (closed today) |
| GAP | gap_id | str | required | `<B>-R7:<B>:G<n>`, n = 1000·L + k | an n outside the label's range: the assembly refuses | AD:202; G15 row 1; agree |
| GAP | working_label | str | required | the run owner's label | another label: the assembly refuses | AD:204; agree |
| GAP | source_id | str | required | `S####` | — | AD:205; agree |
| GAP | anchor | str | required | free non-empty string naming a heading or §-anchor; never a line number | not checked beyond presence | AD:206; G15 row 13b (AUTHORING); agree |
| GAP | quote, what_p1_missed | str | required | text | — | AD:207, 208; agree |
| GAP | dimension | str or null | required | a DIMENSION of the label, or null | — | AD:209; agree |
| GAP | found_via | enum | required | {STAGE-2, STEP-1-READING} | on a hub label never STAGE-2 | AD:210; G15 row 39a (CODE-WINS); agree |
| FRR | (writers) | — | — | `ledger-p3b-r2/<run>/file-reading-records.jsonl` | only reading runs (UNIT, SINGLE) write file-reading records and facts. A SYNTHESIS run writes none: the verifier reads records from reading runs only | AD:211; G15 row 4 (CODE-WINS); agree (OPEN-6) |
| FRR | (record) | obj | exactly one per permitted file of the reading run | closed: {source_id, reading_state, facts, pair_evidence_checks} | the facts schema (R6 P, as changed by R7 §3.3) is in force through this annex. A source that several reading runs record takes the reading state of the last reading run in run-id order | AD:212, 220; G15 rows 36a (CODE-WINS), 7a; P-6; cardinality agree, closure pending |
| FRR | source_id | str | required | `S####`, a permitted file of the run | a non-scalar value is a [PARSE] failure | AD:213; G15 row 36a; P-9; impl |
| FRR | reading_state | enum | required | {WHOLE-FILE, READ-PARTIAL, READ-FAILED, NOT-CONSUMED} | WHOLE-FILE ⇔ every page witnessed in the owning run. A decided binary file: NOT-CONSUMED | AD:214, 235; G15 row 36b (CODE-WINS); agree |
| FRR | ack_tokens | — | — | — | not a key. Acknowledgement tokens are checked on the reader trailer only (W3); agents write none. Under the closed record set an `ack_tokens` key fails | AD:215; D-1 (decided); P-4; equality removed impl, closure pending |
| FRR | facts | [obj] | required (may be empty) | a JSON list | a non-list value is a [PARSE] failure | AD:220; P-9; impl |
| FRR | facts[*] | obj | per fact | closed: {fact_id, kind, quote} ∪ the kind's fields (FRR · facts[*].<kind field>) | the kind's fields are non-empty. The quote is anchored by the verifier (§6). A non-object fact is a [PARSE] failure | AD:220, 222, 223; G15 rows 7a, 36c; field presence agree, closure pending |
| FRR | facts[*].fact_id | str or int | required | a JSON string or integer | unique within its record; missing or duplicate → R7-E. A non-scalar value (list, object) is a [PARSE] failure | AD:221; G15 row 36d (CODE-WINS); P-8; impl |
| FRR | facts[*].kind | enum | required | {TIMELINE, BIRTH, ABSENCE, DEPENDENCY, CONTRADICTION, TWO-CONCEPT, LIFECYCLE, CENSUS, OMQ14} | SUMMARY is not a fact kind | AD:222; G15 row 36c; agree |
| FRR | facts[*].quote | str | required | exact UTF-8 source bytes | anchored on the owning run's witnessed pages; cross-page only over byte-contiguous pages of the same run; only N-WS normalization; agents submit no offsets; a quote found only in an input file → R7-E | AD:223; agree |
| FRR | facts[*].<kind field> | str | per kind | TIMELINE `change_candidate`; BIRTH `birth_kind`; ABSENCE `dimension`, `finding`; DEPENDENCY `target_label`; CONTRADICTION `contradicts_source`; TWO-CONCEPT `concepts`; LIFECYCLE `lifecycle`; CENSUS `dimension`; OMQ14 `type` | non-empty | AD:224-232; G15 row 36c; agree |
| FRR | facts[*].change_candidate, facts[*].concepts, facts[*].type | str | per kind | free non-empty string | no claim reads them | AD:224, 230, 232; G15 row 13d (AUTHORING); agree |
| FRR | facts[*].birth_kind | enum | BIRTH | {lexical, conceptual, formal, operational, governance} | a BIRTH claim needs `birth_kind` = the lower-case `births` key | AD:225; G15 rows 31c (CONTRACT-WINS), 36c; enum pending, equality agree |
| FRR | facts[*].finding | enum | ABSENCE | {DEFINES, MENTIONS, NONE} | an ABSENCE claim needs `finding` = DEFINES | AD:227; G15 rows 31c (CONTRACT-WINS), 36c; enum pending, equality agree |
| FRR | facts[*].dimension | str | ABSENCE, CENSUS | a DIMENSION of the label | an ABSENCE claim needs it equal to the absence's dimension; a CENSUS claim to the entry's `dimension` | AD:226; G15 row 36c; agree |
| FRR | facts[*].target_label | str | DEPENDENCY | a label | a DEPENDENCY claim needs it equal to the edge's `target_label` | AD:228; G15 row 36c; agree |
| FRR | facts[*].contradicts_source | str | CONTRADICTION | `S####` | a `contradicted_by` claim needs it equal to the entry's `contradicts` | AD:229; G15 row 36c; agree |
| FRR | facts[*].lifecycle | str | LIFECYCLE | `SUPERSEDED` for a `superseded_by_sources` claim | — | AD:231; G15 row 36c; agree |
| FRR | pair_evidence_checks | [obj] | for each required S1 pair whose basis cites the file | a JSON list | a non-list value is a [PARSE] failure | AD:216; P-9; impl |
| FRR | pair_evidence_checks[*] | obj | per check | closed: {pair_id, supports, quote} | `pair_id` a string, `quote` a string or absent; otherwise a [PARSE] failure and the check is dropped before S1. Uniqueness key `pair_id` | AD:216; G15 row 7a; P-9; shape impl, closure pending |
| FRR | pair_evidence_checks[*].pair_id | str | required | the exact pair token | — | AD:218; agree |
| FRR | pair_evidence_checks[*].supports | enum | required | {YES, NO, NOT-DETERMINABLE} | NO → a VERDICT-EVIDENCE-CONFLICT register record + an OTHER escalation | AD:217; agree |
| FRR | pair_evidence_checks[*].quote | str | with YES or NO | exact source bytes | anchored like a fact quote: on the owning run's witnessed pages (R7 §6) | AD:219; G15 row 37 (CONTRACT-WINS); pending (whole file today) |
| CLAIM | (claim enumeration) | — | — | claim ids: `timeline:<S>`, `birth:<kind>:<S>`, `contra:<S>:<T>`, `lifecycle:<S>`, `absence:<dim>`, `stage2:<S>:<hit_kind>:<json(hit_key)>:<term_index>:<dim>`, `edge:<target>:<S>`, `d4:<S>`, `d5:<S>`, `census:<dim>:<S>` | the verifier enumerates claims from the registry-typed object locations; agents write no claim map and no claim id. SUMMARY entries inherit the referenced timeline point's TIMELINE claim (no own id). BIRTH claims come from the birth basis only | R7 §3.3; G15 row 40 (CODE-WINS); D-3, D-11; P-5; impl (birth basis pending) |
| CLAIM | (claim search) | — | — | — | for each claim, the verifier examines every **candidate**: a fact of the claim's kind at the claim's source in a reading run of the label. A candidate qualifies if it has the claim's fields, is anchored on that run's witnessed bytes, and, where the claim is whole-file, the source is WHOLE-FILE with complete coverage in that run. A claim holds iff at least one candidate qualifies | PKG H1 claim-evidence search; P-5; impl |
| CLAIM | (per-claim codes) | — | — | {RUN-NOT-READING, NO-FACT-OF-KIND, FIELD-MISMATCH, UNANCHORED, NOT-WHOLE} | a failing claim reports one code and `candidates=<n>`. Each candidate is tested in the order fields → anchoring → whole-file and records the first test it fails. The reported code is the highest-precedence recorded code in the order RUN-NOT-READING > NO-FACT-OF-KIND > FIELD-MISMATCH > UNANCHORED > NOT-WHOLE; with no candidate the code is NO-FACT-OF-KIND. RUN-NOT-READING is kept in the precedence text but is unreachable: only reading-run facts are searched | PKG H1; P-5; impl |
| CLAIM | (claim_matches) | — | — | report key `claim_matches`: {label: {claim id: [run, source, fact_id]}} | for every holding claim, the minimal qualifying (run, source, fact_id) under the canonical-JSON order. Audit data only, never evidence; every element is stringified and passes the report sanitizer | PKG H1; P-5; impl |
| CLAIM | (known weak spot) | — | — | — | timeline, d4 and d5 claims have no field condition, so any anchored fact of that kind at that source qualifies. Disclosed; it existed before H1 | PKG H1; P-5; doc |
| CE | claim-evidence.json | — | — | — | not an agent artifact under R7 v2.9. It is not a permitted write: a Write is W8 (Write outside the permitted paths). The R6 claim-evidence path stays R6-only | AD:238-242; D-3 (decided); P-7; impl |
| LINT | S3-LINT.json | — | — | — | not an agent artifact under R7 v2.9. The verifier runs S3 itself. A Write is W8. The R6 S3-LINT path stays R6-only | AD:243-245; D-2 (decided); P-7; impl |
| RUN-MANIFEST | (file) | — | — | — | not written by the agent and not used under R7. A Write is W8 | AD:246; G15 row 5 (CODE-WINS); agree |
| READ-LOG | (file) | — | — | — | written by the reader, never by the agent. It remains non-authoritative (untrusted): it is only reconciled against the witness (W6) and is never evidence | AD:247; G15 row 5 (CODE-WINS); agree |
| TOOL | (tool artifacts) | — | — | plan, INPUT-MANIFESTS, R7-PROVENANCE, WITNESS-DIGESTS, READ-LOG | a tool artifact that is not UTF-8, not JSON, or (for JSONL) has a line that is not a JSON object is refused by the verifier (CODE · tool-artifact refusal), never a BATCH-FAIL and never a raw exception | PKG H3 parse robustness; P-9; impl |
| CODE | [PARSE] | — | — | the R7-E failure strings below, all ending in `[PARSE]` | `R7-E <run>: file-reading-records.jsonl line <n>: not UTF-8 [PARSE]` · `… line <n>: malformed JSON [PARSE]` · `R7-E <run>: file-reading record <i> is not a JSON object [PARSE]` · `R7-E <run>: file-reading record <i> has a non-scalar source_id [PARSE]` · `R7-E <run> <S>: facts is not a list [PARSE]` · `R7-E <run> <S>: fact <j> is not a JSON object [PARSE]` · `R7-E <run> <S>: fact <j> has a non-scalar fact_id [PARSE]` · `R7-E <run> <S>: pair_evidence_checks is not a list [PARSE]` · `R7-E <run> <S>: pair check <j> is malformed (object with a string pair_id and quote required) [PARSE]`. Line `<n>` counts file lines; record `<i>` counts the parsed records, not file lines. Downstream checks see well-formed records only. [PARSE] failures belong to the E predicate, so with the transcript archive absent they are cleared with the rest of E (W = U, E = U) | D-10; P-9, P-10; impl |
| CODE | [PARSE] duplicate key | — | — | an R7-E string of the [PARSE] family for a duplicate JSON key in `file-reading-records.jsonl` | exact string fixed when built (OPEN-7) | G15 row 8; pending |
| CODE | (claim failure) | — | — | `R7-E <label>: claim <claim id> has no valid evidence path (claim → fact → record → witnessed bytes) [<CODE>; candidates=<n>]` | `<CODE>` per CLAIM · (per-claim codes) | P-5; impl |
| CODE | (untyped hit_key) | — | — | `R7-U <label>: untyped S-id-bearing location 'stage2_dispositions[*].hit_key' (default-deny)` | cause: a non-copied anchor carrying an S-id, distinct from a genuinely untyped location | D-9; P-9; impl |
| CODE | (W8 Write content) | — | — | `R7-W <run> call <i> (Write): W8 Write with non-string content` | a Write whose `content` is not a string fails cleanly | H3 seal review; impl |
| CODE | (W5 assembly binding) | — | — | `R7-W W5 batch: <path> ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers` | per assembly file (R7 §7) | P-1, P-2; impl |
| CODE | (tool-artifact refusal) | — | — | verifier exit `REFUSED: tool artifact <file> does not parse (<why>)` | an integrity refusal (class S), not a failure string of a verdict | P-9; impl |
| CALLS | (reader invocation) | Bash | reading runs only | exactly `python3 -B <READER_ABS> --run <run> --batch <B> --label <label> --step <1 or 7 or 10> --mode bytes --page <k> <S####>`, literal values only | `--run` = the bound run, `--label` = the plan owner, the source ∈ perm(run). The rev3 grammar does not apply. A refused, denied or malformed reader call (including page > n) is a stop. The reader is never called on a decided binary file | AD:248, 256; G15 rows 1, 39a (CODE-WINS); agree |
| CALLS | (Stage-2A scan tool) | — | — | — | not permitted under R7: any Bash command other than the canonical reader invocation is W8 | AD:249; D-12 (decided); agree |
| CALLS | (Read) | Read | — | a path ∈ I(run) | read only within the file: a Read whose displayed range goes past the end of the file fails `content_match` (W8). Hub runs display every line of R(run) | AD:250; D-13 (decided); agree |
| CALLS | (SLICE-VIEW paging) | — | — | at most 25 lines per Read | guidance, not a predicate | AD:250; G15 row 38b (CODE-WINS); doc |
| CALLS | content_match | bool | witness-derived | true or false | derived by the witness, not written by the agent | AD:251; agree |
| CALLS | (Write) | Write | — | reading runs (UNIT, SINGLE): `ledger-p3b-r2/<run>/file-reading-records.jsonl`; SINGLE and SYNTHESIS: also `objects.jsonl`, `register.jsonl`, `p1-gap.jsonl` | directories are pre-created. A Write elsewhere, including `claim-evidence.json`, `S3-LINT.json`, `RUN-MANIFEST.json` and any scratch path, is W8. The final bytes of a file are its last witnessed Write | AD:252, 253; D-2, D-3; G15 rows 1, 4, 39a; impl (OPEN-6) |
| CALLS | (file edits) | — | — | — | Edit and MultiEdit are forbidden (W8); to change a written file, re-Write the whole file | AD:255; D-13 (decided); agree |
| CALLS | (reads after the last Write) | — | SINGLE | — | no reader call completes after the last Write of any permitted file of the run (W5) | D-13 (decided); G15 row 39a; agree |
| CALLS | (call counts) | — | — | — | at least one non-handback call per run; the final run (SINGLE or SYNTHESIS) must Write | G15 row 39a (CODE-WINS); agree |
| CALLS | (synthesis reader calls) | — | SYNTHESIS | — | no reader call | G15 row 39a; agree |
| CALLS | (hub reads) | — | hub runs | — | no step-7 read; a step-10 read only of a file already read at step 1 | G15 row 39a (CODE-WINS); agree |
| CALLS | (step-10 cap) | — | — | 900,000 bytes per batch; label-local | alert, not a predicate | AD:257; G15 row 38a (CODE-WINS); doc |
| CALLS | (forbidden tools) | — | — | — | Grep, Glob, Edit, MultiEdit, NotebookEdit, web tools and Agent spawning are W8 | AD:255; agree |
| CALLS | (SEAL) | — | — | — | a hold-out identifier, hold-out path token or corpus path outside the reader in any tool input is a SEAL stop. Only the `content` of a Write to the run's own `objects.jsonl`, `register.jsonl` or `p1-gap.jsonl` is checked label-aware, honouring the label's allowed mentions as S3 does. The path, every other Write, Bash, Read and every other tool input are checked strictly. Hold-out label names are strict everywhere | AD:255; D-8 (decided); impl |
| CALLS | (handback) | harness | — | the harness's final handback mechanism | — | AD:254; agree |
<!-- R7-ANNEX:END -->

**Row counts** (counted mechanically from the table).
- Total: 210 rows.
- By artifact: ALL 10 · OBJ, REG, GAP 5 · OBJ, REG 2 · REG, GAP 1 · OBJ 97 · REG 31 · GAP 9 · FRR 23 · CLAIM 5 · CODE 7 · CALLS 15 · TOOL 1 · CE 1 · LINT 1 · RUN-MANIFEST 1 · READ-LOG 1.
- By code status in the `source` column (each row counted once, pending first):
  - **pending**, in whole or part: 54;
  - **impl**, with nothing pending: 20 (23 rows mention impl in all);
  - **doc** ("descriptive, not checked" or guidance/alert): 7;
  - **agree**: 129.

---

## Part 2. Amendments to the R7 text

Each amendment gives the R7 line number (R7 v2.8.1, sha `7b68cbc9…`) and quotes the current text. "→" gives the replacement. "insert after" adds new text. Each amendment names its source.

### 2.1 Status, scope and contexts

- **A-01** R7:3 (status line), **insert at the end:** "v2.9 (G-LOG-<adopting entry>; DR-23) adds the R7 agent-output annex (§3.5), removes the agent-written S3-LINT and claim-evidence files, the agent-attested acknowledgement tokens, `test_plan_sha256`, `edge_class`, `superseded_by_sources[*].position` and declared precedence, fixes the seal asymmetry, must-copy anchor typing and parse robustness, and carries the §2.8a re-registration. v2.8.1 sha256 `7b68cbc914b9af9edce100b116864aee2f137cd511f2c816a532ec52eebd6d79`. **v2.9 supersedes v2.8 for the canary.**" *(PKG §3, §4; the G-LOG id and the v2.9 sha are **OPEN-1**.)*
- **A-02** R7:13: "Items of revisions 5 and 6 carry over **only where §13 says so**. Revision 3 governs everything the addenda do not change." → "Items of revisions 5 and 6 carry over **only where §13 or the §3.5 annex says so**. Revision 3 governs everything the addenda do not change. **The agent-output schema is the §3.5 annex; where the annex differs from rev3, R5 or R6 text, the annex governs.**" *(PKG §1 root cause; G15 row 1)*
- **A-03** R7:69 (Evidence context, "Owns"): "coverage from the witness, reading state, byte-exact fact anchoring (§6), claim → fact resolution, and W6 reconciliation of agent artifacts (READ-LOG, records, facts, claim-evidence) against the witness" → "coverage from the witness, reading state, byte-exact fact anchoring (§6), **the verifier-side claim → fact search (§3.5 CLAIM rows)**, and W6 reconciliation against the witness of **the reader-written READ-LOG and the agent's file-reading records and facts**" *(D-3; PEND P-5; G15 row 5)*
- **A-04** R7:70 (Reconstruction context): "…the lifecycle (§4.3), edge classes, S2" → "…the lifecycle (§4.3), edge classes **(verifier-derived from the edge's own quote and source; agents write none)**, S2" *(D-6)*
- **A-05** R7:92 (trust table, right cell): "every agent-authored artifact (READ-LOG as evidence, records, facts, claim-evidence, objects, register and P1-gap records, S3-LINT, RUN-MANIFEST) · every declared time" → "every agent-authored artifact (file-reading records, facts, objects, register and P1-gap records) · **the reader-written READ-LOG, which remains non-authoritative: it is only reconciled against the witness (W6) and is never evidence** · every declared time. *Under R7 the agent writes neither the READ-LOG nor RUN-MANIFEST; RUN-MANIFEST is not used.*" *(G15 row 5)*
- **A-06** R7:122: "5. **Revision binding:** `contract.revision` must be the integer 7, and `contract.sha256` must be the sha256 of this addendum as frozen. Anything else is `R7-U`, never an exception (closes TB5 and TB6)." → keep that sentence, then **insert:** "This binds the manifest's `contract` object. The record field `contract_sha256` is a different value: the manifest entry's `contract_sha256` (the rev3 contract's sha256). Agents copy it, and the object's `input_manifest_sha256`, from the slice fields of the same names (§3.5)." *(D-4, EXPOSE)*

### 2.2 Record identity and assembly (§2.6, §2.7)

- **A-07** R7:130: "The run's ledger directory, the reader's `--run`, the READ-LOG, the `run` of every claim-evidence reference, I(run) and the binding line use the dispatched run id." → "The run's ledger directory, the reader's `--run`, the READ-LOG, I(run) and the binding line use the dispatched run id." *(D-3; matches the prompt RECORD IDS block already changed in code)*
- **A-08** R7:130, **insert after** (new paragraph): "Under R7, the rev3 schema-E id formats, the §C file names, the §A.4 scratch directory and the §A.1 reader grammar are replaced by §2.6, §5.4 and §5.5; rev3 text on them does not apply." *(G15 row 1)*
- **A-09** R7:143: "**Refusals (the batch FAILS):** a missing or multiple object; a record naming another label; an unparsable or duplicate-key line; an `n` outside its range; an existing assembly that differs. claim-evidence and S3-LINT stay in the final runs' directories." → "**Refusals (the batch FAILS):** a missing or multiple object; a record naming another label; an unparsable or duplicate-key line; an `n` outside its range; **an object whose `model_id` differs from the orchestrator's served id**; an existing assembly that differs. **Binding (W5, §7):** each assembly file (`objects.jsonl`, `register.jsonl`, `p1-gap-capture.jsonl` of `<B>-R7`) must equal the sha256 printed for it at the last ASSEMBLED marker and at the FINAL-VALIDATED marker, and the verifier checks this against the files at verify time. This replaces the agent-attested S3-LINT binding. **Trust:** the printed hashes are as honest as the orchestrator's marker command, the same trust as units-validated and freeze-final." *(D-2; PEND P-2; G15 row 6 (R10 stated))*

### 2.3 Attempts and re-registration (§2.8)

- **A-10** R7:168: "**Attempts.** A batch whose current attempt ends FAILED or INCOMPLETE may be run again as **attempt m+1 of the same runs**: same plan, slices, views, run ids, prompts and record identity (§2.6)." → "… same plan, slices, views, run ids, prompts and record identity (§2.6). **Exception (§2.8a (a)):** for OB0012 and OB0114 only, once, the next attempt runs under the re-bound v2.9 contract and prompts." *(PKG §4 "Also amended")*
- **A-11** R7:184: "**Policy (pre-registered, fixed before the canary):**" → "**Policy (pre-registered before the canary; re-registered once by v2.9 under §2.8a, after the canary results, disclosed):**" *(PKG §4 text)*
- **A-12** R7:186: "…derived mechanically from the verifier's failure strings by the frozen mapping (precedence S > D > H > X > A1 > A2; unrecognized → D; UNVERIFIABLE-WITNESS alone → U):" → "…derived mechanically from the verifier's failure strings by the frozen mapping **as extended by §2.8b** (precedence S > D > H > X > A1 > A2; unrecognized → D; UNVERIFIABLE-WITNESS alone → U):" *(PKG H3 cause mapping; D-14)*
- **A-13** R7:190: "**Cap.** At most **M = 4** attempts per batch. Two consecutive attempts with an identical failure-string set are class D." → "**Cap.** At most **M = 4** attempts per batch; §2.8a does not change M. **RR-7:** two consecutive attempts **bound to the same contract sha256** with an identical failure-string set are class D; attempts bound to different contract shas are never compared." *(PKG §4 text)*
- **A-14** R7:192, **insert at the end:** "A canary batch's later accepted attempt enters estimation as its first accepted attempt, with the contract version recorded in E-3. Disclosed: under the v2.9 predicate and annex, the accepted population is not comparable with the canary attempts." *(PKG §4 estimation)*
- **A-15** R7:193: "**Repairs.** Instrument repairs (runbook, prompt) are admissible only at the canary gate." → "**Repairs.** Instrument repairs (runbook, prompt) are admissible only at the canary gate. **v2.9 is one further repair at the canary gate, of the contract and the verifier (§2.8a), by human acts (G-LOG-0110, G-LOG-0111 and the adopting entry). It exceeds RR-6 and is disclosed as a re-registration, not as an instrument repair.**" *(PKG §1 "Repair exceeds RR-6"; §4)*
- **A-16** R7:197, **insert at the end:** "Both the domain estimate and the cross-tab are annotated wherever canary labels were excluded for instrument reasons (§2.8a)." *(PKG §4 annotation)*
- **A-17** R7:200: "n = completed post-canary attempts; f = those that failed with class X, A1 or A2 (RR-7 repeats are class D and not counted);" → "n = completed post-canary attempts; f = those that failed with class X, A1 or A2 (RR-7 repeats are class D and not counted). **Canary exception (§2.8a):** retried canary attempts and the rehearsal are not post-canary attempts and enter neither n nor f;" *(PKG §4 W-SYS)*
- **A-18** R7:201, **insert at the end:** "**q\* is kept (v2.9).** W-SYS is execution-only, so keeping q\* is defensible; this is stated, not assumed, and is revisited at G5. Disclosed: q\* = 0.12771 was not calibrated for a population accepted under the v2.9 predicate." *(PKG §4 (b))*
- **A-19** R7:203, **insert after** a new subsection:

  > **§2.8a Re-registration by v2.9 (disclosed; G-LOG-0110, G-LOG-0111, G-LOG-<adopting entry>).** This is a post-results change to the retry rule (11 of 11 canary runs failed). It is a disclosed re-registration before S5 proper, not a neutral amendment. It is defensible only because:
  > - the canary is the designated repair gate;
  > - no label is measured, and the audit was never consulted (Blindness);
  > - the estimation object stays "the first accepted attempt";
  > - every failure stays in E-3.
  >
  > It has two distinct parts.
  >
  > **(a) Canary retry exception.**
  > - **Scope.** For OB0012 and OB0114 only, once: the next attempt may run under the re-bound v2.9 contract and prompts, bound to the reviewed v2.9 sha256 and the adopting G-LOG entry.
  > - **M = 4 still holds.** OB0012 → attempt 3 (attempt 4 remaining); OB0114 → attempt 2 (attempts 3–4 remaining).
  > - **RR-7** compares only consecutive attempts under the same bound contract sha. The first v2.9 attempt of either batch is therefore never class D by RR-7 against its v2.8 predecessor.
  > - **W-SYS.** Retried canary attempts and the rehearsal are not post-canary attempts (§2.8 W-SYS). This is a declared canary exception.
  >
  > **(b) S5-wide predicate re-registration.**
  > - The changed acceptance predicate, the §3.5 annex and the §2.8b cause-mapping entries govern **every** post-canary attempt.
  > - q\* (§2.8) is kept: W-SYS is execution-only. This is stated, not assumed, and is revisited at G5.
  > - **Unchanged:** the frame and sample hashes, the estimand text (EP-01), M, the stop threshold, Freeze 1 and Freeze 2.
  > - **Changed:** the acceptance predicate, through H1, H3, H4 and the CONTRACT-WINS rows of §3.5 (listed in §13 "Changed (v2.9)"). θ_D and θ_A describe the population accepted under v2.9. No batch has been accepted, so no data is affected.
  >
  > **Annotation.** The exploratory "accepted at attempt 1" domain and the attempt × audit cross-tab are annotated where canary labels were excluded for instrument reasons.
  >
  > **Estimation.** A canary batch's later accepted attempt enters estimation as its first accepted attempt, with the contract version recorded in E-3. Disclosed: under the changed predicate and annex, the accepted population is not comparable with the canary attempts.
  >
  > **Legacy re-verification.** The v2.8 verifier commit is pinned and recorded, for re-verification of Legacy (retired) attempts under their own addendum sha.

  *(PKG §4 (a), (b), "What changes"; PKG §3a(6) for the last bullet. The pinned commit id is **OPEN-2**.)*

- **A-20** after A-19, **insert** the cause-mapping additions:

  > **§2.8b Cause-mapping additions (v2.9).** They extend the frozen mapping. The first matching row in precedence order wins. Every v2.9 failure string is pre-registered below. A v2.9 string that matches no row is D (fail closed).
  >
  > | Tag pattern | Class | Cause / note |
  > |---|---|---|
  > | `R7-W W5 batch: <path> ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers` | **OPEN-8** (S or D; proposal **S**) | post-assembly change of an assembly file, or an orchestrator defect. It must sit in the S or D block: the existing X row `R7-W W5 batch: …` would otherwise class it X (retirable) |
  > | `REFUSED: tool artifact <file> does not parse (<why>)` (verifier refusal: plan, INPUT-MANIFESTS, R7-PROVENANCE, WITNESS-DIGESTS, READ-LOG) | **S** | tool-artifact corruption; non-retirable; never a BATCH-FAIL |
  > | `R7-W <run> call <i> (<tool>): W8 SEAL-BREACH-ATTEMPT …` (string unchanged; v2.9 changes only when it fires) | **S** | existing row "any string containing SEAL" |
  > | `R7-E … [PARSE]` (the nine strings of §3.5 CODE · [PARSE], plus the duplicate-key string) | **A2** by the existing row "`R7-E …` except W6"; **OPEN-9** whether A1 is intended instead | malformed agent-authored file-reading records; retirable agent failure |
  > | `R7-E <label>: claim <id> has no valid evidence path … [<CODE>; candidates=<n>]`, `<CODE>` ∈ {NO-FACT-OF-KIND, FIELD-MISMATCH, UNANCHORED, NOT-WHOLE, RUN-NOT-READING} | **A2** | existing row "`R7-E …` except W6"; the code names the per-claim cause |
  > | `R7-U <label>: untyped S-id-bearing location 'stage2_dispositions[*].hit_key' (default-deny)` | **A2** | its own cause: a non-copied hit anchor carrying an S-id. It is listed apart from a genuinely untyped location (same class) |
  > | `R7-W <run> call <i> (Write): W8 Write with non-string content` | **A1** | existing W8 row under `R7-W <run> call …` |
  > | a residual Write of `claim-evidence.json` or `S3-LINT.json` (`… W8 Write outside the run's permitted paths`) | **A1** | existing W8 row; residual case (1) applies (X only by a recorded engineering diagnosis at the canary gate) |
  > | `SCHEMA parse <file>:<n>: not UTF-8` · `SCHEMA parse <file>:<n>: not a JSON object` | **A2** | existing SCHEMA row. On an assembly file this co-occurs with the W5 assembly-binding string, which takes precedence |
  > | every new failure string introduced by a §3.5 `pending` row (CONTRACT-WINS closures, enums, formats, row 19 direct check, row 20, row 37, the D-row derivations) | **A2** only if the string carries an existing A2 prefix (`R7-U <label>:`, `R7-E` (not W6), `R7-R` (not EMPTY), `G-0x`/`G-1x`, `SCHEMA`); otherwise D | **OPEN-7**: the exact strings are fixed when the code is built and must be added here before the v2.9 sha is frozen |

  *(PEND P-1, P-9; PKG H3 cause mapping; D-14; MAP §3)*

### 2.4 Uniqueness keys, registry, claim ids, consumers (§3)

- **A-21** R7:247: "- the claim id in claim-evidence;" → **delete the bullet.** *(D-3; PEND P-5)*
- **A-22** R7:251, **insert after:** "Duplicate JSON keys within one object are a parse failure (§3.5 ALL · (duplicate keys)), not a uniqueness-key failure." *(G15 row 8)*
- **A-23** R7:285 (REGISTRY row): "| superseded_by_sources[*].position | — | DERIVED | A.10 file-level dated position or UNDATED | — |" → **delete the row.** Agents write no `position`; the verifier derives and reports it (§4.3). *(G15 row 22; D-5)*
- **A-24** R7:311, **insert after** (before `<!-- REGISTRY-END -->`), new META rows in the registry's existing format:

  ```
  | timeline[*].states.step | — | META | — | — |
  | timeline[*].date_basis | — | META | — | — |
  | absences.<dim>.supplied_by.anchor | resolution = FOUND | META | — | — |
  | census_reading_disagreements[*].anchor | — | META | — | — |
  | census_reading_disagreements[*].stage1_terms[*] | — | META | — | — |
  ```

  *(D-11; G15 rows 13a–13c; PKG H3 "META registry rows for the row-22 free-text fields". Whether the loader's placeholder grammar accepts these path forms, in particular `stage1_terms[*]`, is **OPEN-10**.)*
- **A-25** R7:317, **insert after** (registry semantics, new bullets):
  - "**v2.9 META rows** (`timeline[*].states.step`, `timeline[*].date_basis`, `absences.<dim>.supplied_by.anchor`, `census_reading_disagreements[*].anchor`, `census_reading_disagreements[*].stage1_terms[*]`). Agent free text, as the v2.4 rows. An S-id there is a mention (§3.0). None is a precedence input."
  - "**`GENUINELY-UNDEFINED`** in the discriminators above names the prefix class. The object value is `GENUINELY-UNDEFINED-AFTER-CENSUS` (§3.5)."
  - "**Must-copy anchors (v2.9, H3).** A ledger `stage2_dispositions[*].hit_key` byte-equal to a stage-1 ledger key of the same source in the label's own slice is exempt from typing. Any other `hit_key` that carries an S-id is an untyped location (`R7-U`). The S3 quarantine and W8 SEAL are unchanged."

  *(G15 row 2; D-9; D-11)*
- **A-26** R7:335: "- `summary:<field>:<S>`" → **delete the bullet.** Then R7:332: "**Claim ids** (the contract defines them; closes m10):" → "**Claim ids** (the contract defines them; closes m10). They are verifier-internal: they appear in failure strings and in the report key `claim_matches`, and agents write none (v2.9, H1):" *(G15 row 40; D-3)*
- **A-27** R7:354 (CONSUMERS row): "| lifecycle and end(p) (A.10) | superseded_by_sources[*]; superseded_by_sources[*].position; timeline[*]; timeline_summary.current_lifecycle |" → "| lifecycle (A.10) | superseded_by_sources[*]; timeline[*]; timeline_summary.current_lifecycle |" *(G15 rows 22, 38d. The consumer table is machine-checked (T43); the renamed consumer must match the loader: **OPEN-10**.)*
- **A-28** R7:360, **insert after** (new section): "### 3.5 R7 agent-output annex (v2.9; machine-read; G-LOG-0110, G-LOG-0111)", followed by the text of Part 1 from `<!-- R7-ANNEX:BEGIN -->` to `<!-- R7-ANNEX:END -->`, and the sentence: "The verifier loads this table like the REGISTRY. Every key and enum the verifier checks on an agent artifact is a row of this table, and every row has a check, or says 'descriptive, not checked' (H4 two-way reachability test)." *(PKG H2 step 6; H4)*

### 2.5 Reconstruction semantics (§4)

- **A-29** R7:379: "…It requires ESTABLISHED precedence (§4.2) of the entry's point over the object's earliest dated timeline point. Without it, the entry is invalid in `later_*` (`R7-R`)…" → "…It requires ESTABLISHED precedence (§4.2), **derived by the verifier**, of the entry's point over the object's earliest dated timeline point. **The agent's `later_*` lists are candidates.** Without ESTABLISHED precedence, the entry is [**OPEN-3**: invalid (`R7-R`), as now / filtered out by the verifier, per PKG H1]." *(D-5; PKG H1)*
- **A-30** R7:404: "- if the object is CONTESTED via D4 on it, `semantic_evidence.d4` has an entry for `source_id`." → "- if `semantic_status` is CONTESTED with ROW-1, **every** `contradicted_by[*].source_id` has a `semantic_evidence.d4` entry." *(G15 row 20)*
- **A-31** R7:408, **insert after the quote block:** "The verifier computes the A.10 dated positions itself, from 02-FILES metadata, with no plan or slice change. `date_applies_to_file` stays agent-attested (§3.5)." *(D-5; PKG H1)*
- **A-32** R7:413: "- An agent-declared precedence value that differs from the computed one is `R7-R`." → "- Agents declare no precedence value (v2.9). This rule is vacuous; it is kept for T45." *(D-5)*
- **A-33** R7:417: "- `superseded_by_sources[*] = {source_id, position}` is **EVIDENTIARY(LIFECYCLE), WHOLE-FILE** (HD-1). `position` is DERIVED: the A.10 file-level dated position, or `UNDATED`." → "- `superseded_by_sources[*] = {source_id}` is **EVIDENTIARY(LIFECYCLE), WHOLE-FILE** (HD-1). The verifier derives each entry's A.10 file-level dated position (ISO `YYYY-MM-DD` or `UNDATED`) and reports it; agents write no `position` (v2.9)." *(G15 row 22. The report key for the derived position is **OPEN-4**.)*
- **A-34** R7:419: "- `end(p)` is computed per A.10 from the RETRACTS points with ESTABLISHED dated positions and the derived `position`s. An undated one makes the record UNORDERED." → "- `end(p)` and the UNORDERED marking are descriptive, not checked: no agent obligation and no consumer (v2.9)." *(G15 row 38d, DROP)*

### 2.6 Witness and evidence (§5, §6, §7)

- **A-35** R7:429 (W3), **insert at the end:** "Agents write no acknowledgement field (v2.9)." *(D-1; PEND P-4)*
- **A-36** R7:432 (W6): "witness ↔ READ-LOG (an exact multiset over (run, S, page, page_sha) plus refusals) · witness ↔ records (coverage, reading state) · witness ↔ facts (§6)…" → "witness ↔ **the reader-written** READ-LOG (an exact multiset over (run, S, page, page_sha) plus refusals) · witness ↔ file-reading records (coverage, reading state) · witness ↔ facts (§6) …" (rest unchanged) *(G15 row 5)*
- **A-37** R7:492: "3. **Write** to a **run-owned permitted path**: `ledger-p3b-r2/<run>/{file-reading-records.jsonl}` for units; plus `{objects.jsonl, register.jsonl, p1-gap.jsonl, claim-evidence.json, S3-LINT.json}` for the SINGLE and synthesis runs." → "3. **Write** to a **run-owned permitted path**: `ledger-p3b-r2/<run>/file-reading-records.jsonl` for the reading runs (UNIT, SINGLE); `{objects.jsonl, register.jsonl, p1-gap.jsonl}` for the SINGLE and synthesis runs. A synthesis run writes no file-reading records (§3.5 FRR · (writers)). `claim-evidence.json` and `S3-LINT.json` are not permitted paths (v2.9): a Write is a violation." *(D-2, D-3; G15 row 4; **OPEN-6**)*
- **A-38** R7:500: "- Grep, Glob, Edit, NotebookEdit, web tools, Agent spawning;" → "- Grep, Glob, Edit, MultiEdit, NotebookEdit, web tools, Agent spawning (to change a written file, re-Write the whole file);" *(D-13)*
- **A-39** R7:505 (SEAL), **insert after:** "**Seal scope (v2.9, H3).** The SEAL check is label-aware only for the `content` of a Write to the run's own `objects.jsonl`, `register.jsonl` or `p1-gap.jsonl`, for a run with a known owner. There it honours that label's allowed hold-out mentions, as S3 does. The path, a Write to any other file, Bash, Read and every other tool input are checked strictly. Hold-out label names are strict everywhere. A Write whose `content` is not a string is a W8 violation." *(D-8)*
- **A-40** R7:592: "…paging with at most 25 lines per Read." → "…paging with at most 25 lines per Read (guidance, not a predicate). A Read whose displayed range goes past the end of the file fails `content_match`." *(G15 row 38b; D-13)*
- **A-41** R7:629, **insert after:** "- **Pair-check quotes (v2.9).** A `pair_evidence_checks[*].quote` with YES or NO is anchored by the same rule, on the owning run's witnessed pages; a match elsewhere in the file is not sufficient." *(G15 row 37)*
- **A-42** R7:630: "- **Acknowledgement tokens:** consistency check only; not evidence." → "- **Acknowledgement tokens:** checked on the reader trailer only (W3: ACK = f(page_sha)); a consistency check, never evidence. Agents write no acknowledgement field; WHOLE-FILE rests on the witnessed coverage alone." *(D-1; PEND P-4)*
- **A-43** R7:671: "- produced(L) = the final run's last permitted object Write." → "- produced(L) = the final run's last Write of any permitted file." *(D-13 "follows from")*
- **A-44** R7:676: "- the printed record hashes equal the current files." → two bullets:
  - "- the printed record hashes equal the current files; **each assembly file equals the hash printed for it at the ASSEMBLED and at the FINAL-VALIDATED marker, checked at verify time (v2.9, replacing the S3-LINT binding; trust as in §2.7)**;"
  - "- no reader call of a SINGLE run completes after produced(L)."

  *(PEND P-2; D-13)*

### 2.7 Test matrix (§11)

- **A-45** R7:743 (T17): "| T17 | E anchoring | claim-evidence repointed to a fact on an unwitnessed page | BATCH-FAIL R7-E |" → "| T17 | E anchoring | a fact on an unwitnessed page cannot satisfy a claim (the only candidate fact is unanchored) | BATCH-FAIL R7-E [UNANCHORED] |" *(PKG H1)*
- **A-46** R7:771 (T45): "| T45 | R precedence | declared ESTABLISHED precedence between unordered points | BATCH-FAIL R7-R |" → "| T45 | R precedence | (vacuous since v2.9: no agent-declared precedence field; a former declared key fails Σ as unknown) | BATCH-FAIL R7-U |" *(D-5. The changed expected tag is this draft's reading of the 7a closure; it is part of **OPEN-11**.)*
- **A-47** R7:800 (T74): depends on **OPEN-3** (fail versus filter). Unchanged if the choice is "R7-R"; otherwise "BATCH-PASS (entry filtered; reported)".
- **A-48** R7:856 (T129): "| T129 | W v2.8(b) | the assembly bytes ≠ the hashes printed at the ASSEMBLED marker | CONTRACT-FAIL (freeze-final refused) |" → "… | CONTRACT-FAIL (freeze-final refused); at verify time BATCH-FAIL R7-W (W5 assembly binding, v2.9) |" *(PEND P-2)*
- **A-49** R7:863, **insert after:** the v2.9 tests (H1(a)/(b)/(c), H3 seal, anchor typing, parse robustness, and the CONTRACT-WINS rows). Their ids and rows are **OPEN-11**: they are assigned by the H4 two-way reachability test, not here.

### 2.8 §13 and §16

- **A-50** R7:892 (Carried over): "…S3 over object + register + P1-gap **with the canonical `SID_RANGE` matcher and normalized pointer matching** (replacing `RANGE6`; m5/m6)…" → "…S3 over object + register + P1-gap **with the canonical `SID_RANGE` matcher and normalized pointer matching** (replacing `RANGE6`; m5/m6), **run by the verifier; there is no agent lint report (v2.9)**…". **Append to the cell:** "The R6 claim-evidence and S3-LINT paths stay R6-only." *(D-2; PEND P-7)*
- **A-51** R7:893 (Changed), **append:** "**v2.9:** the agent-output annex (§3.5); claims searched by the verifier (no claim map); the assembly bound by the witness (W5); seal scope (Write content only); must-copy anchor typing; parse robustness ([PARSE], tool-artifact refusal); verifier-derived precedence, position, edge class and `test_plan_sha256`. **Predicate changes (CONTRACT-WINS):**
  - element closures (rows 7a, 30a);
  - FRR duplicate keys (8);
  - restricted quote strip for S3 and G-12 (11, 11b);
  - quote/step by class (14);
  - exact `timeline_summary` keys (17);
  - `rejected_by` WHOLE-FILE (19);
  - CONTESTED d4 for every relation (20);
  - `superseded_by_sources` = {source_id} (22);
  - S2 over the birth basis (23);
  - enums 31a–31d and 32a–32e;
  - formats (34);
  - pair-check anchoring (37);
  - the one pointer list (10).

  The method enum gains NOT-CONSUMED-ESCALATED and loses STAGE-2A-2B (D-12)." *(PKG H2 step 7, §4)*
- **A-52** R7:894 (Dropped as authorities): "READ-LOG, R6-PROVENANCE, RUN-MANIFEST times, declared stage times, and the prose "rule of force"" → "…, and the prose "rule of force". **Removed as agent artifacts (v2.9):** claim-evidence, S3-LINT, acknowledgement tokens, `test_plan_sha256`, `edge_class`, `superseded_by_sources[*].position`, RUN-MANIFEST." *(D-1, D-2, D-3, D-6, D-7; G15 rows 5, 22)*
- **A-53** R7:944, **insert after** (new DR row): "| DR-23 | the v2.9 package (S5 canary evaluation, G-LOG-0108 → G-LOG-0110/0111) | fork H: H1 (derive or remove: ack tokens, S3-LINT, claim-evidence, contract/manifest shas exposed, precedence and position, edge_class, test_plan_sha256); H2 (contract-first annex §3.5, G1.5 adjudication); H3 (seal scope, must-copy anchor typing, parse robustness, birth-claim enumeration and META rows, cause mapping §2.8b, method enum); H4 (testability); H5 (prompt pointer lines); §2.8a disclosed re-registration ((a) canary retry exception, (b) S5-wide predicate). Frame, sample, estimands, M, the stop threshold and both freezes are unchanged |" *(PKG §3, §4)*

### 2.9 Items that are not contract text (recorded so they are not lost)

- **P-3** (optional engineering): compare the run-file input hashes printed at ASSEMBLED with the live run files at verify time. This is not contract text; it would need its own row if built.
- **P-11** (code docstring): the evidence module's docstring still says "agent READ-LOG". The READ-LOG is reader-written. This is a code edit, not contract text.

---

## Part 3. Prompt pointer lines (H5 and row 6)

Each line is added to the dispatch prompt. Each points to an annex row and restates no rule. `<…>` is filled by the orchestrator. Today the prompt is rendered from code and a golden prompt hash, so these lines are **pending**.

| # | prompt line (exact) | points to | source |
|---|---|---|---|
| PL-1 | `model_id: <served model id>` | §3.5 OBJ, REG, GAP · model_id | G15 row 6 (EXPOSE) |
| PL-2 | `model_id rule: R7 addendum §3.5, row OBJ, REG, GAP · model_id.` | §3.5 OBJ, REG, GAP · model_id | G15 row 6 |
| PL-3 | `File edits: R7 addendum §3.5, row CALLS · (file edits).` | §3.5 CALLS · (file edits) | PKG H5; D-13 |
| PL-4 | `Read range: R7 addendum §3.5, row CALLS · (Read).` | §3.5 CALLS · (Read) | PKG H5; D-13 |
| PL-5 | `Reader calls after writing (SINGLE): R7 addendum §3.5, row CALLS · (reads after the last Write).` | §3.5 CALLS · (reads after the last Write) | PKG H5; D-13 |
| PL-6 | `Agent-output schema: R7 addendum §3.5 (the annex between the R7-ANNEX markers).` | §3.5 (whole annex) | PKG H2 step 6, H5 |

Constraints on the prompt (no new rule):
- The prompt write list stays rendered from `permitted_writes`. It therefore no longer names `claim-evidence.json` or `S3-LINT.json`, which is already implemented.
- The RECORD IDS block no longer mentions claim-evidence refs, which is also already implemented.
- The golden prompt hashes change with PL-1…PL-6.

---

## 4. OPEN items

| id | item | why it is open |
|---|---|---|
| OPEN-1 | the v2.9 sha256 and the adopting G-LOG entry (A-01, A-19) | they exist only after the reviewed text is frozen and adopted |
| OPEN-2 | the pinned v2.8 verifier commit for Legacy re-verification (A-19) | PKG §3a(6) requires it to be pinned and recorded; no input names the commit |
| OPEN-3 | `later_*` without ESTABLISHED derived precedence: R7-R (R7:379, T74) or filtered by the verifier (PKG H1 "candidates, which the verifier filters") | PKG H1 and the D-5 consequence ("R7A:413/T45 becomes vacuous") do not say whether R7:379's R7-R survives. Filtering would relax the predicate. Not built yet |
| OPEN-4 | the report key under which the verifier reports the derived `superseded_by_sources` position (A-33; annex row) | row 22 says "the verifier derives and reports `position`", but names no key; not built |
| OPEN-5 | which register fields make up "the test-plan fields" that the verifier hashes for `test_plan_sha256` (annex REG · test_plan_sha256) | PKG H1 and D-7 do not enumerate them; rev3 §13.10a defines the plan in prose; not built |
| OPEN-6 | synthesis runs and `file-reading-records.jsonl`: row 4 (adopted) says a SYNTHESIS run writes none, but the code still lists it among the synthesis run's permitted writes (`FINAL_WRITES`), so the prompt write list offers it and a Write is not W8 | row 4 notes the W8 tightening "can ride on the H1 FINAL_WRITES edit", but the H1 edit kept it. Either the code drops it (W8) or the text says "if written, ignored". A human or builder choice |
| OPEN-7 | the exact failure strings of all `pending` rows, including the FRR duplicate-key [PARSE] string, and their placement in §2.8b | the code is not built; D-14 requires each string pre-registered before the v2.9 sha is frozen |
| OPEN-8 | the class of `R7-W W5 batch: <path> ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers` (P-1) | P-1 names S or D as candidates and leaves the choice to pre-registration. The existing X row would match it if no S/D row is added. This draft proposes S |
| OPEN-9 | [PARSE] class A2 (by the existing frozen row) or A1 | P-9 requires only "retirable agent failures". The existing mapping yields A2; A1 ("no admissible measurement") is arguable. A2 carries the named-mechanism reporting |
| OPEN-10 | the loader's acceptance of the new REGISTRY paths (`stage1_terms[*]` in particular) and of the renamed consumer row (A-24, A-27) | the registry and consumer tables are machine-loaded; their grammar was not re-read for this draft. The engineering test decides |
| OPEN-11 | the v2.9 test-matrix rows and ids (A-46, A-49) | assigned by the H4 two-way reachability test after engineering. A-46's expected tag is this draft's reading |

## 5. Counts and checks

- **Part 1:** 210 annex rows (pending 54, impl 20, doc 7, agree 129). Every adopted G1.5 row appears:
  - §1 rows 1–40, 64 human rows: CODE-WINS 31, EXPOSE 1, CONTRACT-WINS 22, AUTHORING 8, DROP 2;
  - §2 D-1…D-14.

  Mapping (row → annex rows):
  - 1 → ALL supersession, run_id, rs_id, gap_id, GAP file name, CALLS reader / Write;
  - 2 → resolution; 3 → proposed_by; 4 → FRR writers; 5 → RUN-MANIFEST, READ-LOG; 6 → model_id + PL-1/2;
  - 7a → every "closed" element; 7b → REG top level, forbidden status keys; 8 → duplicate keys; 9 → S-id ranges;
  - 10 / 11 / 11b → pointer phrases, anchored quote locations, register ids, register statement text;
  - 12 → timeline; 13a–13d → historical_position / date_basis, anchors, stage1_terms, free fact fields;
  - 14 → states.*; 15 → date_applies_to_file; 16 → declared stage values; 17 → timeline_summary;
  - 18 → first_* / later_* / rejected_by; 19 → rejected_by; 20 → CONTESTED via D4; 21 → current_lifecycle; 22 → superseded_by_sources;
  - 23 → births.<kind>; 24a → tier, negative_label, semantic_status, hub_record; 24b → closed top level;
  - 25 → supplied_by, d4/d5; 26 → census; 27 → hit_key, term_index, method, stage-2 hit file read; 28 → status_basis, anti_projection; 29 → REG top level, profile keys;
  - 30a → text fields; 30b → verified cited sources; 31a–31d → epistemic_class (OBJ, REG), finding / birth_kind, track_composition;
  - 32a–32e → topics, claim_type / external_correspondence, execution_impact, supporting_evidence, derived_from_records; 33 → temporal_scope / evidence_level ("descriptive, not checked");
  - 34 → generation_parameters, author_role, analysis_date, research_time; 35 → line format;
  - 36a–36d → FRR record, reading_state, kind fields, fact_id; 37 → pair-check quote;
  - 38a → step-10 cap; 38b → SLICE-VIEW paging; 38c → §11.2; 38d → end(p) ("descriptive, not checked"); 38e → timeline order;
  - 39a → CALLS rows, GAP found_via; 39b → FOUND, ESTABLISHED, G-08, OMQ-14; 39c → Track-B rules; 39d → F-ids;
  - 40 → CLAIM enumeration.
  - D-1 → ack_tokens; D-2 → LINT; D-3 → CE, CLAIM rows; D-4 → contract_sha256, input_manifest_sha256; D-5 → precedence, later_*, superseded_by_sources; D-6 → dependency_edges; D-7 → test_plan_sha256;
  - D-8 → SEAL; D-9 → hit_key; D-10 → malformed JSON, [PARSE]; D-11 → births, META rows; D-12 → method, `offsets`, Stage-2A tool; D-13 → file edits, Read, reads after the last Write; D-14 → §2.8b.
- **P-items:**
  - P-1 → §2.8b (OPEN-8); P-2 → A-09, A-44; P-4 → A-35, A-42; P-5 → A-03, A-07, A-21, CLAIM rows;
  - P-6 → FRR record; P-7 → CE, LINT, A-50; P-8 → fact_id; P-9 → [PARSE], untyped hit_key, tool-artifact refusal, §2.8b; P-10 → [PARSE];
  - P-3 and P-11 → §2.9 (not contract text).
- **Part 2:** 53 amendments (A-01…A-53).
- **Part 3:** 6 prompt pointer lines.
- **OPEN:** 11 items (§4).
- **Quarantine scan** of this file (`c.quarantine_hits`): (0, 0).
