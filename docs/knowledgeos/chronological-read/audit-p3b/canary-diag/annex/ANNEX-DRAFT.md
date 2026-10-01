# R7 agent-output schema annex — DRAFT (H2, contract-first)

Drafted 2026-10-01 under G-LOG-0110, fork H. This is a DRAFT for human adjudication (G1.5). It decides nothing, designs no repair and authorizes nothing.

## 1. Header

### 1.1 Inputs (the only files read)

| abbrev | path (relative to `docs/knowledgeos/chronological-read/`) | sha256 |
|---|---|---|
| C3 | `prompts/20260925_1204_p3b-agent-contract-r2.md` (rev3 contract) | `b8eef043f3b2ea4bbeb8be03fb1487787c6b1b6712455eaf15286299393809da` |
| R5A | `prompts/20260926_2100_p3b-agent-contract-r5-addendum.md` | `86caedf6bfbf377968e18bdda6482f9e3f67ab35ff22bcb864f82e297c3df46b` |
| R5RB | `prompts/20260926_2200_p3b-s5-r5-batch-runbook.md` | `fb17c235f6e9e285c4f862ced4c7887dd64dcb21913604ab525d0e1b1c4bd28f` |
| R6A | `prompts/20260926_2300_p3b-agent-contract-r6-addendum.md` | `b164539e0e88e60652f381a0743d7607314acc16b500c8ce9b8349711b0d4a92` |
| R7A | `prompts/20260926_2400_p3b-agent-contract-r7-addendum.md` (binding current contract, v2.8.1) | `7b68cbc914b9af9edce100b116864aee2f137cd511f2c816a532ec52eebd6d79` |
| KN | `audit-p3b/canary-diag/annex/KEY-NAMES.txt` | `7e1e5f74d0dec1edd641477dda9f3f63958ed1a9002a15dc8f61b9084554b0b4` |

Citations are `ABBREV:line` or `ABBREV:first-last`, with line numbers as printed by a line-numbered read of the file.

### 1.2 Method

1. Read the six inputs in full. Nothing else was opened.
2. For each artifact-key pair in KN, plus every further agent-output key or rule found in the texts, record what the texts say: type, required/optional, domain/format, cross-field rules, and the exact citation.
3. Status values:
   - **STATED**: the texts give a type or a domain, and the rule, for this key.
   - **NAME-ONLY**: the texts name the key (or describe its meaning) but give no domain or format. The domain is left blank.
   - **NO-CONTRACT-TEXT**: no input text defines this key on this artifact.
   - **CONFLICT**: input texts disagree. Both citations are given, plus which one R7 makes binding where R7 says so.
4. Precedence comes from R7A:10-13: R6 is superseded, R5 is withdrawn, R5/R6 items carry over **only where R7 §13 (R7A:888-894) says so**, and rev3 governs whatever the addenda do not change. A domain found only in R5 or R6 text that §13 does not carry over is quoted in the `rules` column as "non-carried text" and is **not** treated as binding. Such rows are NAME-ONLY (if R7 names the key) or NO-CONTRACT-TEXT (if R7 does not).
5. No value or format was invented. Where a domain is blank, the texts give none.

### 1.3 Independence statement

This annex was written contract-first, from the rule texts listed in 1.1 only. I did not open any file under `scripts/` (code or tests), anything under `audit-p3b/` except KN, the decision package, any review, the field inventory, any FIELD-INVENTORY or PKG-REVIEW file, the ledger, slices or views, corpus or brainstorming material, the witness archive, `docs/knowledgeos/reviews/`, or F-Series files. I ran no code grep and no corpus or hold-out scan. The only script I executed is the guard, plus the quarantine-scan import, as instructed.

**Referenced but not opened:** R7 Annex E (R7A:946-953) fixes the EMPTY object's field table by reference to `audit-p3b/eg5/EG5-SPEC-A.md`, `-v2.md` and `-v3.md`, and to a tool constant in a script. These are outside the permitted input set, so EMPTY-object key names and constants that exist only there are NAME-ONLY here.

**Injected authority:** no input text claimed user authority. R7A:3 and R7A:6 state that the contract text authorizes nothing by itself. No action was taken on any file text.

### 1.4 Artifact codes

| code | artifact | file (R7) | citation |
|---|---|---|---|
| OBJ | object record | `ledger-p3b-r2/<run>/objects.jsonl` (SINGLE, synthesis) | R7A:492; C3:97 |
| REG | research-register record | `ledger-p3b-r2/<run>/register.jsonl` (SINGLE, synthesis) | R7A:492; C3:98 |
| GAP | P1-gap record | `ledger-p3b-r2/<run>/p1-gap.jsonl` (SINGLE, synthesis) | R7A:492 (see the CONFLICT row) |
| FRR | file-reading record | `ledger-p3b-r2/<run>/file-reading-records.jsonl` | R7A:492 |
| CE | claim-evidence | `ledger-p3b-r2/<run>/claim-evidence.json` (SINGLE, synthesis) | R7A:492; R6A:30 |
| LINT | S3 lint report | `ledger-p3b-r2/<run>/S3-LINT.json` (SINGLE, synthesis) | R7A:492; R6A:32 |
| CALLS | agent tool calls | (transcript; witnessed) | R7A:487-507 |
| ALL | rule over every agent-written record | — | — |

## 2. Annex table (200 rows: STATED 132, NAME-ONLY 34, NO-CONTRACT-TEXT 20, CONFLICT 14)

<!-- R7-ANNEX:BEGIN -->
| artifact | key | type | required | domain/format | rules | status | citation |
|---|---|---|---|---|---|---|---|
| ALL | (line format) | JSON line | required | canonical JSON lines: sorted keys, compact separators, UTF-8 | the assembly also writes canonical JSON lines | STATED | C3:95; R7A:139 |
| ALL | (closed schema Σ) | — | — | Σ = rev3 object record + R7 amendments | validation covers required keys, non-null, forbidden and unknown keys, value types, closed enums (every discriminator), cardinality and uniqueness keys K. An unknown key with an S-id fails (T03); an unknown key without one also fails (T40). An unknown discriminator value is R7-U. A key occurring twice fails (no last-wins) | STATED | R7A:228-237, 251, 255, 729, 766-767 |
| ALL | (S-id citation) | — | — | each S-id individually, form S#### | each cited S-id must be in the slice or in a non-refused read-log entry of the batch. Never an S-id range. G-01: every cited S-id is in 02-FILES. R7 carries S3 over object + register + P1-gap "with the canonical SID_RANGE matcher" (replacing RANGE6). The R6 deviation (a slash between S-ids is an enumeration, not a range) is not mentioned by R7 §13 | STATED | C3:100-102, 1338; R7A:892; R6A:34 |
| ALL | (INV-LEX: META mentions) | — | — | — | an S-id in a META or NONE location is a mention only. It creates no claim, evidence or precedence, and is constrained by G-01, AUDIT, QUARANTINE and S3 | STATED | R7A:207-223, 262-264 |
| ALL | (layer separation) | — | — | — | layer-B/C content never enters a layer-A field. No timeline point cites a register record (G-12) | STATED | C3:362-367, 1347 |
| OBJ, REG, GAP | run_id | str | required | R7: the assembly id `<batch>-R7` | rev3 item (3): the dispatched run id on every record. R7 §2.6 replaces rev3 item (3) "for these three fields only". The dispatched run id stays in use for the ledger directory, reader `--run`, READ-LOG, CE `run`, I(run) and the binding line. T123: an object or register record carrying the dispatched run id fails | CONFLICT | C3:7, 103, 258, 308, 331 vs R7A:126-130, 849 (R7 binding) |
| OBJ, REG, GAP | batch_id | str | required | `OB####` (batch component of the R7 run grammar) | every record carries it | STATED | C3:103, 257, 296, 323; R7A:115 |
| OBJ, REG, GAP | contract_sha256 | str | required | | every record carries it; G-07 "contract hash matches". Under R7 the texts do not state which document's sha256 the record field must equal (rev3 contract or R7 addendum). R7A:122 binds `contract.sha256` (a manifest value) to the R7 addendum, not the record field | NAME-ONLY | C3:103, 259, 309, 332, 1344; R7A:122 |
| OBJ, REG, GAP | model_id | str | required | exact served model id string | EMPTY object: the orchestrator's served model, equal to the batch agents' model. The same contract on another model is a different run | STATED | C3:92-93, 103, 288, 310, 333, 1317-1319; R7A:153 |
| OBJ, REG, GAP | generation_parameters | str or obj | required | as exposed by the runtime | EMPTY object: names the tool, its sha256, the rule `EMPTY-OBJECT v1` and the mode `DETERMINISTIC-NO-MODEL-CALL` | STATED | C3:5-6, 289, 311, 334, 1317-1318; R7A:155 |
| OBJ | generation_parameters.checklist | str | in-checklist EMPTY label only | `VACUOUS-OVER-EMPTY-REQUIRED-SET` | — | STATED | R7A:162 |
| OBJ | generation_parameters.(tool, tool sha256, rule, mode) [KN: tool] | | EMPTY object only | | the values are stated (rule `EMPTY-OBJECT v1`, mode `DETERMINISTIC-NO-MODEL-CALL`), but the sub-key names are not in the inputs. They are fixed by the Annex E working papers, which were not opened | NAME-ONLY | R7A:155, 948-951 |
| OBJ | input_manifest_sha256 | str | required | | rev3 schema E and §18 require it. The texts do not state which manifest it hashes: rev3 refers to `P3B-INPUT-MANIFEST.json` (C3:1041); R7 defines `RunInputManifest.manifest_sha256` (R7A:539) and records it in the witness dispatch record (R7A:514, 537) | NAME-ONLY | C3:260, 1311; R7A:514, 537, 539 |
| REG, GAP | input_manifest_sha256 | | | | not in schema E for register or P1-gap records | NO-CONTRACT-TEXT | C3:294-335 (absent) |
| OBJ, REG, GAP, CALLS | p3b_read_source.py [KN] | | | | a script name, not a record key. No text places it in a record. For CALLS see the reader-invocation row | NO-CONTRACT-TEXT | — |
| OBJ | object_record [KN] | | | | the name of the schema-E section, not a key inside a record | NO-CONTRACT-TEXT | C3:255 |
| OBJ | bool [KN] | | | | the schema-E type token of `hub`, not a key | NO-CONTRACT-TEXT | C3:263 |
| OBJ | working_label | str | required | the assigned label | G-02: exactly the assigned labels, each once. One object per manifest label in the assembly | STATED | C3:256, 1310, 1339; R7A:137 |
| OBJ | tier | enum | required | {U, Z} | Tier Z: semantic_status null, the H-11a note, rule ROW-0 | STATED | C3:71, 228-231, 261 |
| OBJ | tier_causing_pair_ids | [str] | required (§18 "tier + causing pair_ids") | pair ids | registry NONE: no S-id may occur | STATED | C3:262, 1311; R7A:305 |
| OBJ | hub | bool | required | copied from the slice | — | STATED | C3:34-35, 263 |
| OBJ | timeline | [obj] | required ("mandatory where evidence exists") | element keys {source_id, historical_position, date_basis, order, states, change_vs_previous, date_applies_to_file} | historical order (§14.2), never source_id order; one entry per source that states something about the label; uniqueness key source_id (T42); a non-object element fails (T04); the EMPTY object has no timeline point | STATED | C3:264, 1159-1170, 1323-1324; R7A:150, 242, 730, 765 |
| OBJ | timeline (no-evidence representation) | | | | §14.3 says "otherwise NOT-EVIDENCED-IN-CAPTURE". The JSON form is not stated (string, empty list, or other) | NAME-ONLY | C3:1159 |
| OBJ | timeline[*].source_id | str | required, non-null | S#### | null or missing → R7-U (T01, T02); a summary entry's source_id must be a timeline point's source_id | STATED | C3:264; R7A:239, 242, 371, 727-728 |
| OBJ | timeline[*].historical_position | | required (schema E) | | registry META. Explicitly not a precedence input (precedence is A.10 only). Format not stated | NAME-ONLY | C3:264, 1162; R7A:310, 316 |
| OBJ | timeline[*].date_basis [KN] | | required (schema E) | | values not enumerated. §14.4c names the 02-FILES `best_historical_date_basis` values EXPLICIT and MTIME, but does not state that date_basis takes them | NAME-ONLY | C3:264, 1162, 1206-1214 |
| OBJ | timeline[*].order | enum | required | {ORDERED, UNORDERED-BLOCK} | F1: a NOT-CONFIRMED point keeps its order value; inside a BULK block the order is UNORDERED; UNORDERED-BLOCK position is never precedence | STATED | C3:77-78, 178-181, 264, 1157; R7A:410 |
| OBJ | timeline[*].states | obj | required | {epistemic_class, quote or step} | — | STATED | C3:264 |
| OBJ | timeline[*].states.epistemic_class [KN: states.epistemic_class] | enum | required | {SOURCE, INFERENCE} | layer-A classes only | STATED | C3:264, 358 |
| OBJ | timeline[*].states.quote [KN: timeline.states.quote] | str | with SOURCE | verbatim quote | registry QUOTE of timeline[*].source_id: its S-id tokens are not citations; it must be anchored (§6). Whether quote and step are mutually exclusive is not stated | STATED | C3:264, 592; R7A:263, 275 |
| OBJ | timeline[*].states.step [KN] | str | with INFERENCE | the reasoning step written out | — | STATED | C3:264, 593 |
| OBJ | timeline[*].change_vs_previous | enum | required | {FIRST, RESTATES, EXTENDS, NARROWS, CHANGES-DEFINITION, CHANGES-TYPE, CHANGES-TERM, CONTRADICTS, RETRACTS, NOT-COMPARABLE} | descriptive, relative to the previous point. Registry: FIRST, RESTATES, EXTENDS and NOT-COMPARABLE need no whole file; all others need WHOLE-FILE (default-deny exempt set, carried over from R6). CONTRADICTS ⇒ in contradicted_by (target = predecessor); RETRACTS ⇒ in rejected_by; with no predecessor → R7-R. Missing → R7-U (T39) | STATED | C3:187-198, 264, 1168-1172; R6A:29; R7A:273-274, 371-376, 765, 892 |
| OBJ | timeline[*].date_applies_to_file [KN: date_applies_to_file] | enum | required for every point whose source is a dated source | {CONFIRMED, NOT-CONFIRMED, NOT-ASSESSED} | the §14.2 rule-2 check; CONFIRMED is a condition of a dated position. Whether it is required for non-dated sources is not stated | STATED | C3:182-186, 264, 1148-1149, 1163-1165, 1209-1210; R7A:408 |
| OBJ | (declared precedence value) | | | | "An agent-declared precedence value that differs from the computed one is R7-R" (T45). No key is named | NO-CONTRACT-TEXT | R7A:413, 771 |
| OBJ | (declared stage values) | | | | "Declared stage values, where present, must equal the derived ones", else R7-W (T16). No key or artifact is named | NO-CONTRACT-TEXT | R7A:678, 742 |
| OBJ | timeline_summary [KN] | obj | required | {first_lexical, first_conceptual, first_formal, first_operational, first_governance, later_support[], later_refinement[], contradicted_by[], rejected_by[], current_lifecycle} | — | STATED | C3:265, 1174-1176 |
| OBJ | timeline_summary.first_<kind> | as births.<kind> | required | DERIVED = births.<kind> | a projection (rev3) | STATED | C3:265, 1174-1175; R7A:278, 380, 386 |
| OBJ | timeline_summary.later_support[*] | | required (list) | | element format not stated (each entry "identifies a timeline point of the same object (its source_id is a timeline point's source_id)"). Inherits the point's TIMELINE fact; needs ESTABLISHED precedence over the earliest dated point, else R7-R; RESTATES may be listed here; Track-B later support | NAME-ONLY | C3:265, 1262; R7A:279, 371-379, 388, 800 |
| OBJ | timeline_summary.later_refinement[*] | | required (list) | | element format not stated (as later_support). EXTENDS, NARROWS and CHANGES-* may be listed (FROZEN: EXTENDS → later_refinement); lateness rule as later_support | NAME-ONLY | C3:265; R7A:280, 371-379, 388, 873 |
| OBJ | timeline_summary.rejected_by[*] | | required (list) | | element format not stated. A RETRACTS point must appear; WHOLE-FILE (inherited); membership rule | NAME-ONLY | C3:265; R7A:281, 372, 375, 801-802 |
| OBJ | timeline_summary.contradicted_by[*] [KN: contradicted_by, contradicted_by[]] | [obj] | required (list) | [{source_id, contradicts}] | `contradicts` = the source_id of the contradicted timeline point. Two distinct points of the same object; a CONTRADICTION fact (`contradicts_source` = target) in a reading run of the label; WHOLE-FILE; with D4, a semantic_evidence.d4 entry for source_id. Uniqueness on (source_id, contradicts). Precedence is computed, never declared | STATED | C3:265, 1264; R7A:243, 282, 392-413 |
| OBJ | timeline_summary.current_lifecycle [KN: current_lifecycle] | | required | | values not enumerated in the inputs (rev3: "v3.5 B4 lifecycle, still SOURCE-CLAIMED-* until corroborated"; a SUPERSEDED-bearing value holds iff superseded_by_sources is non-empty; EMPTY object: NOT-EVIDENCED-IN-CAPTURE). DERIVED per §4.3 | NAME-ONLY | C3:265, 1176; R7A:146, 283, 418 |
| OBJ | superseded_by_sources [KN: superseded_by_sources, superseded_by_sources[]] | [obj] | required (schema E) | [{source_id, position}] | EVIDENTIARY(LIFECYCLE), WHOLE-FILE; non-empty iff SUPERSEDED-bearing current_lifecycle (FD-3′); an undated entry makes end(p) UNORDERED | STATED | C3:284, 1165-1167, 1220-1222; R7A:284, 417-419 |
| OBJ | superseded_by_sources[*].position [KN: position] | | required | A.10 file-level dated position (a calendar date, day granularity) or `UNDATED` | DERIVED; must equal the rule's output. The date's string format is not stated | STATED | C3:1166, 1211-1212; R7A:261, 285, 417 |
| OBJ | semantic_status | enum or null | required | {null, CONTESTED, HOMONYM-SPLIT, `RECONCILED(<relationship>/<basis>, type <tc>)[; …]`, IDENTITY-UNWITNESSED} | Tier Z: null. Rows 1–2 by reading; otherwise semantic_status_mechanical from the slice; D1–D5 | STATED | C3:71-75, 199-205, 266, 754-762 |
| OBJ | semantic_status_rule | enum | required | {ROW-0, ROW-1, ROW-2, ROW-3, ROW-4} | — | STATED | C3:75, 206-212, 267 |
| OBJ | semantic_status_note | str | Tier Z | Tier Z: `NO-PAIR-EVIDENCE — out of domain (H-11a option iii)` | registry META | STATED | C3:71, 268, 1316; R7A:304 |
| OBJ | semantic_evidence | obj | required (schema E) | {d4: [{source_id, quote}], d5: [{source_id, quote}]} | d4: EVIDENTIARY CONTRADICTION, whole; d5: EVIDENTIARY TWO-CONCEPT, whole; quotes are QUOTE type | STATED | C3:73-74, 269; R7A:294-297 |
| OBJ | pair_breakdown | obj | required (always written) | map from "relationship, vertical bar, basis" to count (schema E form) | empty for Tier Z; G-05: matches the consumed pairs exactly; registry NONE | STATED | C3:270, 424, 1315, 1342; R7A:306 |
| OBJ | type_status [KN] | enum or null | required | {CLOSED, INCOMPLETE, UNTYPED, null} | null only with an escalations entry for it; CLOSED needs a cited row with a complete type signature | STATED | C3:110-114, 271, 610 |
| OBJ | mathematical_status [KN] | enum or null | required | {CONSISTENT, INCONSISTENT, UNDER-SPECIFIED, UNDECIDABLE-FROM-CORPUS, NOT-APPLICABLE, null} | null only with an escalation; NOT-APPLICABLE only with a reason; INCONSISTENT needs two quoted statements | STATED | C3:115-122, 272, 426, 611 |
| OBJ | primary_layer [KN] | enum | required | {FOUNDATIONAL, DERIVED, OPERATIONAL, META-THEORETICAL, LAYER-UNRESOLVED} | — | STATED | C3:123-129, 273 |
| OBJ | secondary_roles[] [KN] | [enum] | required | {FOUNDATIONAL, DERIVED, OPERATIONAL, META-THEORETICAL} | — | STATED | C3:130-135, 274 |
| OBJ | escalations[] [KN] | [obj] | required (schema E) | [{field, reason, detail, hub_record?}] | hub: one LOAD entry per hit-bearing absence dimension; an unrepresentable field: SCHEMA-LIMITATION plus a register record; EMPTY: one OTHER entry naming EMPTY-REQUIRED-SET, plus a LOAD entry per hit-bearing dimension of a hub label | STATED | C3:55-57, 88-89, 275; R7A:148 |
| OBJ | escalations[*].field [KN: escalations[*].field, field] | str | required | hub LOAD: `absences.<dimension>`; when it carries an S-id: exactly `timeline[<S-id>].<order, date_applies_to_file or change_vs_previous>` with the S-id among this object's timeline source_ids | META; never a source reference; its only effect is the rule-(b) null exemption; otherwise R7-U (T103, T104) | STATED | C3:56; R7A:311, 317, 829-830 |
| OBJ | escalations[].reason | enum | required | {LOAD, SCHEMA-LIMITATION, TIMESTAMP-ANOMALY, G-08, CENSUS-READING-DISAGREEMENT, CONTRACT-DEVIATION, OTHER} | — | STATED | C3:159-167, 275 |
| OBJ | escalations[*].detail [KN: detail] | str | required | | META. CONTRACT-DEVIATION: names the S-id (the unread file) and the reason. S1 NO: reason OTHER, detail `VERDICT-EVIDENCE-CONFLICT: <pair_id>` (carried over). EMPTY: names EMPTY-REQUIRED-SET. Hub: step-1 material for a hit-bearing dimension goes here | STATED | C3:17-19, 59; R5A:108; R6A:32; R7A:148, 303, 647, 892 |
| OBJ | escalations[].hub_record [KN: hub_record] | (slice value) | hub LOAD entries | the slice's hub_record (the label's full hub record line) | — | STATED | C3:34, 56, 275, 617 |
| OBJ | births [KN] | obj | required | keys {lexical, conceptual, formal, operational, governance}, each an enum string | EMPTY: every birth NOT-EVIDENCED-IN-CAPTURE | STATED | C3:276; R7A:146 |
| OBJ | births.<kind> [KN] | str | required | {`ESTABLISHED-<KIND>-BIRTH[S####]`, `MOVED[S####, quote]`, `UNORDERED-BLOCK[BULK-nn]`, `BIRTH-UNRESOLVED-MTIME-ONLY[S####]`, `ESCALATED[TIMESTAMP-ANOMALY: reason]`, `ESCALATED[G-08: sole basis S#### is SECONDARY-SYNTHESIS, PROVENANCE-UNRESOLVED or UNKNOWN]`, `NOT-EVIDENCED-IN-CAPTURE`} | registry: value ∉ BIRTH-UNRESOLVED-* → EVIDENTIARY BIRTH, whole; ∈ → not whole. S2 (carried over): every cited S-id is a row source of the label. G-08 | STATED | C3:84-85, 144-152, 276, 427-429, 1150-1157; R5A:110; R7A:276-277, 892 |
| OBJ | absences [KN] | obj | required | {<dimension>: {...}} | — | STATED | C3:277 |
| OBJ | absences.<dim> [KN] | obj | per dimension | {resolution, negative_label, population_basis, supplied_by, reason, relative_timing?} | registry by resolution: GENUINELY-UNDEFINED → EVIDENTIARY ABSENCE-CENSUS (complete census, no DEFINES fact); other non-FOUND → META | STATED | C3:277; R7A:288-289 |
| OBJ | absences.<dim>.resolution [KN: resolution] | enum | required | rev3: {FOUND, GENUINELY-UNDEFINED-AFTER-CENSUS, FIREWALL-BLOCKED, ESCALATED} | the R7 registry discriminator spells the value `GENUINELY-UNDEFINED` (R7A:288, also R7A:353, 650). R7 states no rename. Hub hit-bearing dimension → ESCALATED; EMPTY → every absence ESCALATED | CONFLICT | C3:153-158 vs R7A:286-289 (R7 does not say which spelling binds) |
| OBJ | absences.<dim>.negative_label [KN: negative_label] | str | required for every absence | {NEGATIVE-CENSUS, NEGATIVE-BOUNDED} | NEGATIVE-CENSUS only when there is no hit at all; EMPTY: the stage-1 negative_label. The value when stage 1 has hits is not stated | STATED | C3:66, 277, 634-635, 1313; R7A:147 |
| OBJ | absences.<dim>.population_basis [KN: population_basis] | str | required | `DISCOVERY-POPULATION (HS-3d32dd44d162)` | on every search record, absence and negative label; G-09 presence | STATED | C3:70, 277, 1346 |
| OBJ | absences.<dim>.supplied_by | obj or null | required | {source_id, anchor, quote} or null | resolution FOUND → EVIDENTIARY ABSENCE, whole; FOUND needs a whole-file reading in stage 2 | STATED | C3:277, 614; R7A:286 |
| OBJ | absences.<dim>.supplied_by.anchor [KN] | | with supplied_by | | format not stated (rev3 cites `[S#### §anchor]`; "line numbers are never anchors") | NAME-ONLY | C3:277, 592, 1329-1330 |
| OBJ | absences.<dim>.supplied_by.quote [KN: supplied_by.quote] | str | with supplied_by | verbatim | QUOTE of supplied_by.source_id (resolution FOUND) | STATED | C3:277, 614; R7A:287 |
| OBJ | absences.<dim>.reason [KN: reason] | str (text) | required (schema E) | agent justification text | META whatever the parent type; no claim, no anchor | STATED | C3:277; R7A:308, 315 |
| OBJ | absences.<dim>.relative_timing | enum | optional | {LATER-THAN-FIRST-APPEARANCE} | only for a FOUND from a Track-B source over a Track-A object (§14.5) | STATED | C3:277, 1267-1268 |
| OBJ | stage2_dispositions[] [KN] | [obj] | required (list) | [{source_id, hit_kind, hit_key, term_index, method, by_dimension, offsets?, reason}] | one entry per DISTINCT stage-1 hit key; hub: empty; EMPTY: none. Decided binary files: at least one disposition if a stage-2 hit file. Registry: any by_dimension = FOUND → EVIDENTIARY ABSENCE, whole; else META | STATED | C3:57, 278; R7A:150, 290-291, 645 |
| OBJ | stage2_dispositions[*].hit_kind | enum | required | {raw, ledger} | — | STATED | C3:278 |
| OBJ | stage2_dispositions[*].hit_key [KN: stage2_dispositions[*].hit_key, hit_key] | int or (as slice) | required | EXACTLY the stage-1 hit key with the same JSON type: raw → the integer character offset (never a string); ledger → the anchor value unchanged | used in the claim id `stage2:...:<json(hit_key)>:...` | STATED | C3:6, 278; R7A:339 |
| OBJ | stage2_dispositions[*].term_index [KN: term_index] | integer | required | | meaning not stated beyond the type; used in the stage2 claim id | STATED | C3:278; R7A:339 |
| OBJ | stage2_dispositions[*].method | enum | required | rev3: {WHOLE-FILE, STAGE-2A-2B} | R7 §6.1 requires method `BINARY-DECIDED` (FALSE-HIT decision) and method `NOT-CONSUMED-ESCALATED` (NOT-CONSUMED-ESCALATED decision). DR-20: "the disposition method BINARY-DECIDED is added". R5 called NOT-CONSUMED-ESCALATED a "disposition form" (withdrawn text) | CONFLICT | C3:174-177 vs R7A:646-647, 942 (R7 binding for the added values); R5A:79 |
| OBJ | stage2_dispositions[*].by_dimension.<dimension> [KN: by_dimension] | enum | required for every DIMENSION of the label | {FOUND, FALSE-HIT, UNSUPPLIED-DIMENSION, ESCALATED} | BINARY-DECIDED: every dimension FALSE-HIT; NOT-CONSUMED-ESCALATED: every dimension ESCALATED plus a CONTRACT-DEVIATION escalation | STATED | C3:168-173, 278; R7A:646-647 |
| OBJ | stage2_dispositions[*].offsets [KN: offsets] | [int] | optional; required for method STAGE-2A-2B | Stage-2A offsets from the read log | F3: every logged occurrence is covered exactly once | STATED | C3:79-81, 278 |
| OBJ | stage2_dispositions[*].source_id | str | required | S#### | — | STATED | C3:278 |
| OBJ | stage2_dispositions[*].reason | str (text) | required (schema E) | agent justification text | META | STATED | C3:278; R7A:309, 315 |
| OBJ | census_reading_disagreements | [obj] | required (list) | [{dimension, source_id, anchor, quote, stage1_terms}] | EVIDENTIARY CENSUS, whole; the dimension resolves ESCALATED, never FOUND | STATED | C3:279, 644-647; R7A:298-299 |
| OBJ | census_reading_disagreements[*].anchor [KN] | | required | | format not stated | NAME-ONLY | C3:279, 646 |
| OBJ | census_reading_disagreements[*].stage1_terms [KN: stage1_terms] | | required | | meaning: "the terms stage 1 used"; type not stated | NAME-ONLY | C3:279, 646 |
| OBJ | census_reading_disagreements[*].quote | str | required | verbatim | QUOTE of the entry's source_id | STATED | C3:279; R7A:299 |
| OBJ | dependency_edges[] | [obj] | required (list) | [{target_label, kind, source_id, quote}] | only with a source row that states the dependency; co-occurrence is not an edge. Registry: an edge that cites a source → EVIDENTIARY DEPENDENCY, not whole; the quote is QUOTE type. EMPTY: no edge | STATED | C3:280, 434, 619; R7A:150, 292-293 |
| OBJ | dependency_edges[].kind [KN] | enum | required | {DEFINITIONAL, DERIVATIONAL, USAGE, EXPLANATORY, VALIDATION, GOVERNANCE} | — | STATED | C3:136-143, 280 |
| OBJ | dependency_edges[].edge_class [KN] | | | | R7 names "edge classes" as owned by Reconstruction and as a consumer of dependency_edges[*], but gives no domain and adds no such key to Σ. Σ = rev3 object record (no edge_class) + R7 amendments, and unknown keys fail. Non-carried text: R5 item 11 {R1-STRUCTURAL, R2-EVIDENCED}; R6 mentions "R2 edges" | CONFLICT | R7A:70, 355 vs R7A:228, 231, 766 and C3:280; non-carried R5A:86-90, R6A:30 |
| OBJ | status_basis | obj | required | {<status field>: {sources, rule_or_reasoning, epistemic_class, what_says_this, what_would_make_this_wrong, anti_projection}} | one entry per status (§9.8 step 9, §18) | STATED | C3:281, 435, 1311-1314 |
| OBJ | status_basis.<field> [KN: status_basis, status_basis.<field>] | obj | per status | | the set of "status fields" that need an entry is not enumerated | NAME-ONLY | C3:281, 435, 1311-1314 |
| OBJ | status_basis.<field>.sources[*] [KN: sources, status_basis.<field>.sources[*]] | [S####] | required | S#### | META, ⊆ verified cited sources | STATED | C3:281; R7A:300 |
| OBJ | status_basis.<field>.rule_or_reasoning | text | required | | META (`status_basis.<field>.<text>`) | STATED | C3:281; R7A:301 |
| OBJ | status_basis.<field>.epistemic_class [KN: epistemic_class] | enum | required | §11.1 classes {SOURCE, INFERENCE, RESEARCH-OBSERVATION, DOMAIN-INTERPRETATION, RESEARCH-SUGGESTION, HYPOTHESIS, THEORY-CANDIDATE, EXTERNAL-THEORY-COMPARISON, VERIFIED, GOVERNANCE} | only SOURCE and INFERENCE may set a P3b status; VERIFIED only for mechanical fields; layer A allows SOURCE and INFERENCE | STATED | C3:281, 358, 588-601, 1312 |
| OBJ | status_basis.<field>.what_says_this [KN: what_says_this] | text | required | one line per status | META text | STATED | C3:281, 435, 1314; R7A:301 |
| OBJ | status_basis.<field>.what_would_make_this_wrong | text | required | one line per status | META text | STATED | C3:281, 435, 1314; R7A:301 |
| OBJ | status_basis.<field>.anti_projection [KN: anti_projection] | | required (schema E) | | format not stated. §14.4: for every status citing a source later than first appearance, the agent answers "Would this status be the same if only sources up to the cited early source existed?"; G-08 checks "anti-projection answer present". The texts do not state that this key holds that answer | NAME-ONLY | C3:281, 1180-1182, 1345 |
| OBJ | track_composition | obj | required | {<track_tag>: count}; tags {TRACK-A-PHASE-MEASURE, TRACK-A-VERIFICATION-CLUSTER-UNCONFIRMED, TRACK-B-GAP-DISCOVERY, UNCLASSIFIED} | the OMQ-07 tag stays distinct; registry NONE | STATED | C3:86-87, 282, 1253-1256, 1313; R7A:307 |
| OBJ | hindsight_dependency [KN: hindsight_dependency[*]] | [str] | required (may be empty) | S-ids | META, ⊆ verified cited sources; set when the anti-projection answer is "not the same" | STATED | C3:283, 1182, 1313; R7A:302 |
| OBJ | proposed_by [KN] | str | required | `AI-AGENT` | schema E: one object-level key. §16.5 and §18: "every AI-derived field carries proposed_by: AI-AGENT" ("per AI-derived field"). R7 EMPTY: proposed_by is AI-AGENT (object level). R7 does not resolve the granularity | CONFLICT | C3:285 vs C3:1296-1298, 1315; R7A:154 |
| OBJ | evidence_presentation [KN] | str | required | `V1-PLUS-ROWS` | §18 lists V1-PLUS-ROWS or ROW-BUNDLE-V2 "per H-04"; §B and binding schema E fix V1-PLUS-ROWS | STATED | C3:27-28, 90, 286, 1316 |
| OBJ | record_status [KN] | enum | required | {PROPOSED} | G-11 | STATED | C3:213-215, 287, 1296, 1350 |
| OBJ | author_role | str | required | `AI-AGENT` | §16 item 1; for the EMPTY object, Annex E amends author_role (in working papers not opened) | STATED | C3:290, 1276-1277, 1312; R7A:950 |
| OBJ | analysis_date | str | required | YYYY-MM-DD | — | STATED | C3:291, 1312 |
| OBJ | checklist_examined [KN] | [int] | only if in_checklist is true | question numbers of §9C (1–23); all 23 questions | in-checklist EMPTY label: [1…23]; any other EMPTY label carries none; the in-checklist test is the slice's `in_checklist is true`, cross-checked against the manifest | STATED | C3:91, 292, 506-523; R7A:159-164 |
| OBJ | in_checklist [KN] | | | | a slice input field, not an object-record key | NO-CONTRACT-TEXT | C3:35; R7A:159, 164 |
| OBJ | source_meta [KN] | | | | a slice input field (02-FILES provenance and dates), not an object-record key; see the SLICE-VIEW lines (R7A:599-602) | NO-CONTRACT-TEXT | C3:34, 45 |
| OBJ | best_historical_date_basis [KN] | | | | "Every births inspection records the birth file's best_historical_date_basis from 02-FILES". The key's location in the object is not stated | NAME-ONLY | C3:1147-1148 |
| OBJ | mtime_block [KN] | | | | BIRTH-UNRESOLVED-MTIME-ONLY needs "the file's mtime_block value" (a BULK value does not match `^BULK-`; null, "None" and date strings count as no block). The key's location in the object is not stated | NAME-ONLY | C3:616 |
| OBJ | order_evidence [KN] | | | | appears only as a 02-FILES field used for the dated position, not as an object key | NO-CONTRACT-TEXT | C3:1208; R7A:408 |
| OBJ | corpus_status [KN] | | | | — | NO-CONTRACT-TEXT | — |
| OBJ | status [KN] | | | | no bare object key `status` (nearest texts: status_basis.<status field>; register STATUS, which is not performed in batches) | NO-CONTRACT-TEXT | C3:76-77, 281 |
| OBJ | finding [KN] | | | | `finding` is defined only for ABSENCE facts (FRR), not for object records | NO-CONTRACT-TEXT | R7A:322 |
| OBJ | topics [KN] | | | | topics are register keys; schema E object_record has none; "Topic tags never touch the closed enums of the object records" | NO-CONTRACT-TEXT | C3:852 |
| OBJ | quote, source_id, tool, field, reason, detail, sources, position (bare KN names) | | | | covered by the qualified rows above; no additional rule for the bare names | STATED | (see the qualified rows) |
| OBJ | (EMPTY object, all keys) | | EMPTY path only | | the content is fixed by Annex E (EMPTY-OBJECT v1). Stated constraints: births and current_lifecycle NOT-EVIDENCED-IN-CAPTURE; every absence ESCALATED with the stage-1 negative_label; one OTHER escalation naming EMPTY-REQUIRED-SET (+ LOAD per hit-bearing hub dimension); the Annex E status constants; no source, quote, claim, timeline point, edge, disposition, register or P1-gap record. The full field table is in working papers outside the input set | NAME-ONLY | R7A:145-157, 946-953; R5A:115-125 (withdrawn) |
| REG | rs_id | str | required | R7: `<batch>-R7:<batch>:<n>`, n = 1000·L + k (L = 1-based manifest position; k = 1…999) | rev3 schema E: `<run_id>:<batch_id>:<n>`; rev3 §13.1: "Ids stay P3B-RS-#####". R7 replaces rev3 item (3) for this field. An n outside the label's range: the assembly refuses | CONFLICT | C3:295, 793 vs R7A:126-130, 851 (R7 binding) |
| REG | gap_id [KN] | | | | schema E puts gap_id on P1-gap records only | NO-CONTRACT-TEXT | C3:294-320 (absent) |
| REG | working_label | str | required | the run owner's label | the assembly refuses a record naming another label (T128) | STATED | C3:297; R7A:143, 854 |
| REG | kind [KN] | enum | required | {OBSERVATION, GAP, SUGGESTION-RESEARCH, SUGGESTION-METHOD, HYPOTHESIS, STRUCTURE-CANDIDATE, SCHEMA-LIMITATION, METHODOLOGICAL-DEFICIENCY} | closed; THEORY-CANDIDATE is not a kind | STATED | C3:298, 797-818 |
| REG | topics [KN] | [str] | required (one or more) | seed {CONTRADICTION, AMBIGUITY, HIDDEN-DISTINCTION, POSSIBLE-DUPLICATE, TERMINOLOGY-INSTABILITY, TYPE-DRIFT, INVARIANT-CANDIDATE, TRANSITION-RULE-CANDIDATE, MATHEMATICAL-STRUCTURE, MEASUREMENT-PROBLEM, COUNTEREXAMPLE, ONTOLOGY-GAP, UNRESOLVED-RELATIONSHIP, IMPORTANT-ABSENCE, HINDSIGHT-RISK, CROSS-TRACK, VERDICT-EVIDENCE-CONFLICT} or `PROPOSED:<NAME>` | a PROPOSED topic needs a definition (G-12) | STATED | C3:299, 822-852, 1347 |
| REG | detail [KN] | | | | no `detail` key in the register schema | NO-CONTRACT-TEXT | C3:294-320 (absent) |
| REG | lens [KN] | enum | required | {MATHEMATICAL, STATISTICAL, DDD, LOGIC, EPISTEMIC, CHRONOLOGICAL, MIXED} | — | STATED | C3:232-240, 300, 885-886 |
| REG | scale [KN] | enum | required | {OBJECT} (binding sections D and E) | §13.6 lists OBJECT, CROSS-OBJECT and CORPUS; sections D and E restrict S5 records to OBJECT | STATED | C3:27-28, 241-243, 301, 886 |
| REG | statement | str | required | | — | STATED | C3:302 |
| REG | epistemic_class [KN] | enum | required | §11.1; register classes: layer B {RESEARCH-OBSERVATION, DOMAIN-INTERPRETATION, EXTERNAL-THEORY-COMPARISON}, layer C {RESEARCH-SUGGESTION, HYPOTHESIS, THEORY-CANDIDATE} | — | STATED | C3:303, 358-360, 588-601 |
| REG | output_layer [KN] | enum | required | {B, C} | determined by kind (§13.2 table) | STATED | C3:244-247, 304, 797-806 |
| REG | supporting_evidence | [obj] | required | [{source_id, anchor or quote, evidence_kind}] | — | STATED | C3:305, 887 |
| REG | supporting_evidence[].evidence_kind [KN: evidence_kind] | enum | required | {CORPUS, EXTERNAL-THEORY} | EXTERNAL-THEORY never sets a corpus STATUS | STATED | C3:305, 887-888, 975 |
| REG | historical_anchor [KN] | [obj] | required | [{source_id, historical_position, date_basis}] | kept separate from research_time (G-12) | STATED | C3:306, 1322-1323, 1347 |
| REG | research_time [KN] | str | required | ISO datetime (UTC timestamp) | never backdated. R6's strict-RFC-3339 rule is not carried; R7 never uses agent-written times for ordering | STATED | C3:307, 374-378; R7A:431; non-carried R6A:31 |
| REG | origin [KN] | str | required | `P3B` | §13.6 also lists EXTERNAL-LANE; schema E fixes P3B | STATED | C3:312, 889 |
| REG | related_labels | [str] | required | | — | STATED | C3:313 |
| REG | derived_from_records | [rs_id] | required | | — | STATED | C3:314 |
| REG | lifecycle_stage [KN] | enum | required | {OBSERVED, ANALYSED, HYPOTHESIS-STATED, TEST-DEFINED} | no TESTED or STATUS in batches; HYPOTHESIS and STRUCTURE-CANDIDATE reach at least TEST-DEFINED | STATED | C3:76-77, 216-221, 315, 949-954 |
| REG | author_role | str | required | `AI-AGENT` | — | STATED | C3:316, 1277 |
| REG | gap_status [KN] | enum | kind GAP only | {NOT-FOUND-IN-CAPTURE, NOT-FOUND-BOUNDED, NOT-FOUND-AFTER-CENSUS, NOT-FOUND-LOAD-ESCALATED} | hub hit-bearing dimension: NOT-FOUND-LOAD-ESCALATED; never "does not exist" | STATED | C3:60, 222-227, 317, 861-867 |
| REG | proposed_topic_definitions [KN] | obj | only if a PROPOSED topic is used | {`PROPOSED:<topic>`: definition} | — | STATED | C3:318, 845-847 |
| REG | test_plan_sha256 [KN] | str | if TEST-DEFINED | sha256 of the §13.10a test plan | unchanged between TEST-DEFINED and TESTED; the serialization hashed is not stated | STATED | C3:319, 1030-1038, 1346 |
| REG | falsification_condition, validation_question, competing_hypotheses[], contradicting_evidence[] (with search record), temporal_scope, claim_type, evidence_level | (profile) | HYPOTHESIS and STRUCTURE-CANDIDATE | temporal_scope {UNORDERED, `WITHIN-SLICE [t]`, ACROSS-TIME} computed per A.10; claim_type {EMPIRICAL-GENERALIZATION, HISTORICAL, DEFINITIONAL, STRUCTURAL, EXPLANATORY}; evidence_level {PATTERN-OBSERVED, RECURRENT, DISCRIMINATING, PREDICTIVE, THEORY-SUPPORTED}, computed | each A–D operation records population, method {LEXICAL, STRUCTURAL-ENUMERATION, WHOLE-FILE-READING}, completeness {EXHAUSTIVE, SAMPLED}, termination_bound, result, negative_label. Types of the free-text fields are not stated | STATED | C3:319, 901, 983-1001, 1008-1022, 1225-1229 |
| REG | STRUCTURE-CANDIDATE §13.11 fields (relation_source, property statuses, competing_structures[]) | (profile) | STRUCTURE-CANDIDATE | relation_source {`CORPUS-STATED [S-ids]`, RESEARCHER-CONSTRUCTED}; property status {`STATED-BY-SOURCE [S-ids]`, `VERIFIED-ON-ALL-ENUMERATED-INSTANCES (n, over the finite X)`, `INSTANCES-CONSISTENT (m of n checked; SAMPLED)`, NOT-DETERMINED, `VIOLATED [S-ids / tuple]`} | weakest-structure name; unfillable fields `NOT-DETERMINED`, never omitted. JSON key names other than relation_source and competing_structures are not given | NAME-ONLY | C3:319, 1071-1097 |
| REG | execution_impact | enum | SUGGESTION-* and METHODOLOGICAL-DEFICIENCY | SUGGESTION-*: {NONE, DEFER-TO-P4+, AFFECTS-METHOD}; METHODOLOGICAL-DEFICIENCY: {NONE, AFFECTS-CURRENT-BATCH, AFFECTS-METHOD} | not in schema E; required by G-09 | STATED | C3:912, 929, 1346 |
| REG | §13.4 / §13.5 / §13.7 / §13.8 content fields | | per kind | | the content is enumerated in prose (what/where/status/search record/what would resolve; evidence, observation, insufficiency, etc.), but no JSON key names are given | NAME-ONLY | C3:856-869, 877-880, 910-912, 928-929 |
| REG | external_correspondence | enum | external comparison records | {CORRESPONDS, CORRESPONDS-PARTIALLY, DOES-NOT-CORRESPOND, NOT-DETERMINED} | never changes the corpus-evidence status | STATED | C3:1127-1129 |
| REG | (VERDICT-EVIDENCE-CONFLICT record, S1) | — | on each S1 NO | topic VERDICT-EVIDENCE-CONFLICT with the exact pair token | carried over (S1) | STATED | R5A:108; R6A:32; R7A:892 |
| REG | (SCHEMA-LIMITATION record) | — | for each field the closed values cannot represent | kind SCHEMA-LIMITATION | paired with a null and a SCHEMA-LIMITATION escalation | STATED | C3:88-89, 275; R7A:829 |
| GAP | (file name) | — | — | run file `p1-gap.jsonl`; assembly file `p1-gap-capture.jsonl` | rev3 §C: the run writes `p1-gap-capture.jsonl`; R7 §5.5: permitted run write `p1-gap.jsonl`, and the assembly writes `p1-gap-capture.jsonl` from it | CONFLICT | C3:98 vs R7A:138, 492 (R7 binding) |
| GAP | gap_id [KN] | str | required | R7: `<batch>-R7:<batch>:G<n>`, n = 1000·L + k | rev3 schema E: `<run_id>:<batch_id>:G<n>`. R7 replaces it for this field | CONFLICT | C3:322 vs R7A:126-130 (R7 binding) |
| GAP | rs_id [KN] | | | | schema E puts rs_id on register records only | NO-CONTRACT-TEXT | C3:321-335 (absent) |
| GAP | working_label | str | required | the run owner's label | the assembly refuses a record naming another label | STATED | C3:324; R7A:143, 854 |
| GAP | source_id | str | required | S#### | — | STATED | C3:325 |
| GAP | anchor | str | required | | format not stated beyond str | STATED | C3:326 |
| GAP | quote | str | required | | — | STATED | C3:327 |
| GAP | what_p1_missed | str | required | | — | STATED | C3:328 |
| GAP | dimension | str or null | required | | — | STATED | C3:329 |
| GAP | found_via [KN] | enum | required | {STAGE-2, STEP-1-READING} | hub step-1 material → P1-gap record; S2: a non-row birth candidate → P1-gap record | STATED | C3:59-60, 330; R5A:110 |
| FRR | (file and writers) | — | — | `file-reading-records.jsonl` | R7 §5.5 permits it "for units; plus {objects, register, p1-gap, claim-evidence, S3-LINT} for the SINGLE and synthesis runs". Under one reading the synthesis run may also write it. R6: "Facts exist only in reading runs". R5 runbook: SINGLE writes one record per required file | CONFLICT | R7A:492 vs R6A:30; R5RB:30 (withdrawn) |
| FRR | (cardinality) | — | — | one record per permitted (required) file of each reading run | non-carried text: R5 runbook steps 3 and 6, R6 "R". R7 does not restate it (R7 §13 carries only R6's "exempt class set" from that row) | NAME-ONLY | R7A:892; non-carried R5RB:30, 33; R6A:29 |
| FRR | source_id [KN] | | | | R7 uniqueness key (run, source_id, fact_id) for facts implies a source per fact or record; the record-level key is not defined | NAME-ONLY | R7A:246 |
| FRR | reading_state [KN] | | | | R7 uses the value NOT-CONSUMED (decided binary files) and defines WHOLE-FILE by witnessed coverage. Non-carried text: R5 item 10 {WHOLE-FILE, READ-PARTIAL, READ-FAILED, NOT-CONSUMED} | NAME-ONLY | R7A:616, 643; non-carried R5A:77-82 |
| FRR | ack_tokens [KN] | | | | R7: "Acknowledgement tokens: consistency check only; not evidence"; the reader ack is `ACK-` + last 12 hex of the page sha. Non-carried text: R5 item 9 (every page's token per relied-upon file), R6 "multiset equal to page tokens" | NAME-ONLY | R7A:429, 630; non-carried R5A:71, R6A:29 |
| FRR | pair_evidence_checks | [obj] | for each required S1 pair whose basis cites the file | [{pair_id, supports, quote}] | S1 carried over by R7 §13 with exact pair tokens and quotes verified in bytes | STATED | R5A:106-108; R6A:32; R7A:892 |
| FRR | pair_evidence_checks[].supports [KN: supports] | enum | required | {YES, NO, NOT-DETERMINABLE} | YES and NO need a quote, verified in the file's bytes; NO → a VERDICT-EVIDENCE-CONFLICT register record + an OTHER escalation | STATED | R5A:107-108; R6A:32; R7A:892 |
| FRR | pair_evidence_checks[].pair_id | str | required | exact pair token | — | STATED | R5A:107; R6A:32 |
| FRR | pair_evidence_checks[].quote [KN: quote] | str | with YES or NO | | verified in the file's bytes | STATED | R5A:107; R6A:32 |
| FRR | facts[] [KN] | [obj] | required where a claim needs evidence | [{fact_id, kind, quote, …kind fields}] | R6 schema; R7 refers to "the existing fact-kind dimension", lists facts as an agent artifact and "facts (byte-exact anchoring)" as Changed in §13. Facts exist only in reading runs; input reads are never evidence | STATED | R6A:30; R7A:92, 319-330, 629, 893 |
| FRR | facts[].fact_id [KN: fact_id] | | required | | format not stated; uniqueness key (run, source_id, fact_id) | NAME-ONLY | R6A:30; R7A:246 |
| FRR | facts[].kind [KN: kind] | enum | required | {TIMELINE, BIRTH, ABSENCE, DEPENDENCY, CONTRADICTION, TWO-CONCEPT, LIFECYCLE, CENSUS, OMQ14} | R6 had 5 kinds; R7 adds CONTRADICTION, TWO-CONCEPT, LIFECYCLE and CENSUS. SUMMARY is not a fact kind | STATED | R7A:319-330 (binding); R6A:30 |
| FRR | facts[].quote [KN: quote] | str | required | exact UTF-8 bytes of the source | the verifier (not the agent) anchors it: an occurrence inside the run's witnessed byte intervals; cross-page only over contiguous pages of the same run; only N-WS normalization; agents never submit offsets; no minimum length; a quote found only in an input file → R7-E | STATED | R6A:30; R7A:618-632 |
| FRR | facts[].change_candidate [KN] | | TIMELINE | | required field of TIMELINE facts; domain not stated | NAME-ONLY | R6A:30; R7A:320 |
| FRR | facts[].birth_kind [KN] | | BIRTH | | required field of BIRTH facts; domain not stated (claim id `birth:<kind>:<S>`) | NAME-ONLY | R6A:30; R7A:321, 334 |
| FRR | facts[].dimension [KN] | | ABSENCE, CENSUS | | domain not stated | NAME-ONLY | R6A:30; R7A:322, 327 |
| FRR | facts[].finding [KN] | enum | ABSENCE | {DEFINES, MENTIONS, NONE} | GENUINELY-UNDEFINED needs a complete census and no DEFINES fact | STATED | R6A:30; R7A:288, 322 |
| FRR | facts[].target_label [KN] | | DEPENDENCY | | domain not stated (claim id `edge:<target>:<S>`) | NAME-ONLY | R6A:30; R7A:323, 340 |
| FRR | facts[].contradicts_source [KN] | S-id | CONTRADICTION | the source_id of the contradicted point (the target) | — | STATED | R7A:324, 402 |
| FRR | facts[].concepts [KN] | | TWO-CONCEPT | | domain not stated | NAME-ONLY | R7A:325 |
| FRR | facts[].lifecycle [KN] | | LIFECYCLE | | domain not stated | NAME-ONLY | R7A:326 |
| FRR | facts[].type [KN] | | OMQ14 | | domain not stated | NAME-ONLY | R6A:30; R7A:328 |
| FRR | basis [KN] | | | | — | NO-CONTRACT-TEXT | — |
| FRR | what_says_this [KN] | | | | defined only for object status_basis | NO-CONTRACT-TEXT | C3:281 |
| FRR | (decided binary file record) | — | per decided file | `reading_state = NOT-CONSUMED` | no witnessed read; not a claim source; the reader is never called on it | STATED | R7A:640-647 |
| FRR, CE, LINT | main [KN] | | | | — | NO-CONTRACT-TEXT | — |
| LINT | fact_id [KN] | | | | — | NO-CONTRACT-TEXT | — |
| CE | (file and structure) | obj | required in the final run (SINGLE or synthesis) | {claim_id: [{run, source_id, fact_id}]} | stays in the final run's directory; the verifier enumerates the claims itself and each must resolve to a fact of the right kind in a reading run of the label | STATED | R6A:30; R7A:143, 492 |
| CE | claim_id (object key) | str | per claim | {`timeline:<S>`, `birth:<kind>:<S>`, `summary:<field>:<S>`, `contra:<S>:<T>`, `lifecycle:<S>`, `absence:<dim>`, `stage2:<S>:<hit_kind>:<json(hit_key)>:<term_index>:<dim>`, `edge:<target>:<S>`, `d4:<S>`, `d5:<S>`, `census:<dim>:<S>`} | uniqueness key: the claim id | STATED | R7A:247, 332-343 |
| CE | run [KN] | str | required | the dispatched run id of the reading run | not the assembly id | STATED | R6A:30; R7A:130 |
| CE | source_id | str | required | S#### | — | STATED | R6A:30 |
| CE | fact_id [KN] | | required | the fact_id of a fact in that run | — | STATED | R6A:30; R7A:246 |
| LINT | (file) | obj | required in the final run | | S3 carried over: on object + register + P1-gap; runs before submission and blocks it on failure; bound to the hash of exactly those records | STATED | R5A:111-113; R6A:32; R7A:492, 892 |
| LINT | result | | | | non-carried text: R5 runbook step 10 `{result, records_sha256}`, "PASS with the hash of exactly the submitted records" | NAME-ONLY | R5RB:37; R6A:32 |
| LINT | records_sha256 | | | | non-carried text as for result | NAME-ONLY | R5RB:37; R6A:32 |
| RUN-MANIFEST | (file) | | | | R7 lists RUN-MANIFEST among agent-authored (untrusted) artifacts and drops its times as an authority, but R7 §5.5 permitted writes do not include it, and any other Write is R7-W. R6: synthesis writes RUN-MANIFEST.json | CONFLICT | R7A:92, 894 vs R7A:492, 501; R6A:67 |
| READ-LOG | (file) | | | | R7 lists "READ-LOG as evidence" among agent-authored artifacts; no agent write path exists; R6 calls the logs reader-written; R7 reconciles it against the witness (W6) | CONFLICT | R7A:92 vs R7A:432, 492; R6A:31 |
| CALLS | (reader invocation) [KN: p3b_read_source.py] | Bash | reading runs only | exactly `python3 -B <READER_ABS> --run <run> --batch <batch> --label <label> --step <1, 7 or 10> --mode bytes --page <k> <S####>`, literal values only | --run = the bound run, --label = the plan owner, source ∈ perm(run); no variables, pipes, redirections, `;`, `&&`, subshells, `cd`, environment prefixes or second call. Rev3 gives a different grammar (relative script path, no `-B`, no `--mode bytes`, several S-ids, 20,000-character pages) | CONFLICT | C3:38-44 vs R7A:479-485, 490 (R7 binding) |
| CALLS | (Stage 2A scan tool) | Bash | | | rev3 permits `p3b_stage2a_scan.py`. R7: any Bash command other than the canonical reader invocation is a violation (R7-W) | CONFLICT | C3:39-41 vs R7A:490, 498 (R7 binding) |
| CALLS | (Read) | Read | — | path ∈ I(run) (closed categories CONTRACT, ADDENDUM, PLAN, SLICE, SLICE-VIEW, UNIT-RECORDS (same-label synthesis), DECLARED-SYNTHESIS-INPUT, own announced persisted outputs) | read the SLICE-VIEW, paging at most 25 lines per Read; hub runs must display every line of R(run); an input read is never evidence | STATED | R7A:491, 533-558, 592, 598 |
| CALLS | content_match [KN] | bool | (witness-derived) | true or false | derived by the witness `read-input` event (displayed content = frozen bytes over the displayed range), not written by the agent; coverage uses `content_match = true` reads | STATED | R7A:518, 575, 610 |
| CALLS | (Write) | Write | — | `ledger-p3b-r2/<run>/file-reading-records.jsonl` (units); plus objects.jsonl, register.jsonl, p1-gap.jsonl, claim-evidence.json, S3-LINT.json (SINGLE, synthesis) | directories are pre-created (no mkdir); a Write elsewhere is R7-W | STATED | R7A:492, 501 |
| CALLS | (scratch writes) | | | | rev3 permits scratch at `/tmp/p3b-s5-scratch/<batch_id>/`. R7: a Write outside the permitted paths is a violation | CONFLICT | C3:48 vs R7A:492, 501 (R7 binding) |
| CALLS | (handback) | harness | — | the harness's final handback mechanism (tool name frozen at activation) | — | STATED | R7A:493 |
| CALLS | (forbidden tools) | — | — | — | Grep, Glob, Edit, NotebookEdit, web tools and Agent spawning are violations; no helper agents; SEAL stop on any hold-out identifier, hold-out path token or corpus path outside the reader | STATED | C3:49; R7A:497-505 |
| CALLS | (decided binary file) | — | — | — | the agent never calls the reader on a decided file (a call is a W4 stop) | STATED | R7A:640 |
| CALLS | (step-10 byte cap) | — | — | 900,000 bytes per batch; label-local | a re-read counts again (rev3; not changed by R7) | STATED | C3:61-64 |
<!-- R7-ANNEX:END -->

## 3. R5/R6 carry-over under R7 §13

R7A:13: "Items of revisions 5 and 6 carry over **only where §13 says so**." R7A:892 (§13, "Carried over from R6") lists:

| Carried over (R7A:892) | Origin text | Agent-output keys affected |
|---|---|---|
| plan derivation and hash | R6A:27 | none (orchestrator/Universe) |
| the reading rule's exempt class set | R6A:29 | timeline[*].change_vs_previous (FIRST, RESTATES, EXTENDS, NOT-COMPARABLE need no whole file) |
| S1 (exact tokens, quotes in bytes, register + OTHER escalation) | R5A:106-109; R6A:32 | FRR.pair_evidence_checks[*]; REG VERDICT-EVIDENCE-CONFLICT record; OBJ escalation detail |
| S2 | R5A:110 | OBJ births.<kind> (row sources only); GAP for non-row candidates |
| S3 over object + register + P1-gap, with the canonical SID_RANGE matcher and normalized pointer matching | R5A:111-113; R6A:32 | LINT (file); the S-id range rule on all records |
| EMPTY full checks | R6A:32 | OBJ (EMPTY path) |
| the frozen statistical specification text | R6A:36-50 | none |
| the ML boundary | R6A:52-57 | none |
| the exposure/SEAL logic (now enforced through W8) | R5A:92-102 | CALLS (SEAL stop) |

**Changed by R7 (R7A:893):** claims, runs, execution facts, stages, facts (byte-exact anchoring), statistics, summary relations, contradiction.
**Dropped as authorities (R7A:894):** READ-LOG, R6-PROVENANCE, RUN-MANIFEST times, declared stage times, the prose "rule of force".

**Agent-output rules in R5/R6 that R7 §13 does not carry over** (quoted in the table as non-carried text, not binding):
- R5 item 9: ack tokens of every page per relied-upon file (R5A:71). R6: ack tokens equal the page tokens as a multiset (R6A:29).
- R5 item 10: the `reading_state` domain {WHOLE-FILE, READ-PARTIAL, READ-FAILED, NOT-CONSUMED} (R5A:77). R7 uses only NOT-CONSUMED and WHOLE-FILE (R7A:616, 643).
- R5 item 11: `edge_class` ∈ {R1-STRUCTURAL, R2-EVIDENCED} (R5A:86-90).
- R5 item 16: the EMPTY rules (R5A:115-125). These are superseded by R7 §2.7 / Annex E and R6 "EMPTY full checks".
- R5 runbook step 10: the S3-LINT format `{result, records_sha256}` (R5RB:37).
- R6 "R": one file-reading record per permitted file (R6A:29). Only its exempt class set is carried.
- R6 "P": the facts schema (R6A:30). Not listed as carried, but R7 §13 lists "facts" as Changed and R7 §3.3 refers to "the existing fact-kind dimension". This annex treats the facts structure as in force, which is itself an open point (see O-FRR-facts below).
- R6 "T": strict RFC 3339 times; RUN-MANIFEST and R6-PROVENANCE stages (R6A:31). Superseded by derived stages (R7A:666-678).
- R6: the run grammar `-R6-` (R6A:26). Superseded by R7A:115.
- R6: a slash between S-ids is an enumeration, not a range (R6A:34). R7 §13 does not mention it.

## 4. Open rows (for the G1.5 human adjudication table)

Every row whose status is not STATED, plus one interpretive point (O-FRR-facts).

### CONFLICT (14)
1. OBJ, REG, GAP `run_id`: rev3 dispatched id (C3:7, 258, 308, 331) vs R7 assembly id `<batch>-R7` (R7A:126-130). R7 is binding.
2. REG `rs_id`: C3:295 and C3:793 vs R7A:126-130. R7 is binding.
3. GAP `gap_id`: C3:322 vs R7A:126-130. R7 is binding.
4. GAP file name: C3:98 vs R7A:138, 492. R7 is binding.
5. OBJ `absences.<dim>.resolution`: GENUINELY-UNDEFINED-AFTER-CENSUS (C3:155) vs GENUINELY-UNDEFINED (R7A:288). R7 does not say which binds.
6. OBJ `stage2_dispositions[*].method`: the closed rev3 pair (C3:174-177) vs the R7 additions BINARY-DECIDED and NOT-CONSUMED-ESCALATED (R7A:646-647, 942). R7 is binding for the additions.
7. OBJ `dependency_edges[].edge_class`: named by R7 (R7A:70, 355) but absent from Σ (R7A:228, 231); its domain exists only in non-carried R5A:86.
8. OBJ `proposed_by`: object-level (C3:285; R7A:154) vs per AI-derived field (C3:1296-1298, 1315).
9. FRR writers: R7A:492 ("plus") vs R6A:30 (facts only in reading runs).
10. RUN-MANIFEST: listed as agent-authored (R7A:92) vs no permitted write path (R7A:492, 501).
11. READ-LOG: listed as agent-authored (R7A:92) vs reader-written with no agent write path (R6A:31; R7A:492).
12. CALLS reader invocation: C3:38-44 vs R7A:479-485. R7 is binding.
13. CALLS Stage 2A scan tool: C3:39-41 vs R7A:498. R7 is binding.
14. CALLS scratch writes: C3:48 vs R7A:501. R7 is binding.

### NAME-ONLY (34)
- OBJ, REG, GAP `contract_sha256`: which document's sha256 under R7.
- OBJ `generation_parameters` EMPTY sub-keys (tool, sha256, rule, mode): key names only in Annex E working papers.
- OBJ `input_manifest_sha256`: which manifest.
- OBJ `timeline` no-evidence representation.
- OBJ `timeline[*].historical_position`, `timeline[*].date_basis`.
- OBJ `timeline_summary.later_support[*]`, `.later_refinement[*]`, `.rejected_by[*]`: element format.
- OBJ `timeline_summary.current_lifecycle`: values not enumerated.
- OBJ `absences.<dim>.supplied_by.anchor`, `census_reading_disagreements[*].anchor`, `census_reading_disagreements[*].stage1_terms`.
- OBJ `status_basis.<field>`: set of status fields; `status_basis.<field>.anti_projection`: format and link to the §14.4 answer.
- OBJ `best_historical_date_basis`, `mtime_block`: location in the object.
- OBJ EMPTY object: the full Annex E table is outside the inputs.
- REG §13.11 STRUCTURE-CANDIDATE key names; §13.4/13.5/13.7/13.8 content key names.
- FRR cardinality (one record per file): non-carried.
- FRR `source_id`, `reading_state`, `ack_tokens`.
- FRR `facts[].fact_id`, `.change_candidate`, `.birth_kind`, `.dimension`, `.target_label`, `.concepts`, `.lifecycle`, `.type`.
- LINT `result`, `records_sha256`.

### NO-CONTRACT-TEXT (20)
- REG and GAP `input_manifest_sha256`.
- `p3b_read_source.py` as a record key (OBJ, REG, GAP, CALLS: one row).
- OBJ `object_record`, `bool`.
- OBJ declared precedence value (rule R7A:413, no key); declared stage values (rule R7A:678, no key).
- OBJ `in_checklist`, `source_meta`, `order_evidence`, `corpus_status`, `status`, `finding`, `topics`.
- REG `gap_id`, `detail`.
- GAP `rs_id`.
- FRR `basis`, `what_says_this`.
- FRR, CE, LINT `main`.
- LINT `fact_id`.

### Interpretive point (row marked STATED, flagged for confirmation)
- **O-FRR-facts:** the facts structure (`facts[]` with `fact_id`, `kind`, `quote` and kind fields) is defined in R6A:30, which R7 §13 does not list as carried. R7 treats it as existing (R7A:319, 893). Confirm that the facts schema is in force under R7.
