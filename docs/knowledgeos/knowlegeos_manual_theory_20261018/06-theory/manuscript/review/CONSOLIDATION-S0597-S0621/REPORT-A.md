CONSOLIDATION S0597–S0621: REPORT A

**Starting-context disclosure (D-T1)**
- **Instruction files shown to me:** a user-global CLAUDE.md (notes on SDKs and models), the project CLAUDE.md (a voting-platform overview) and `.claude/CLAUDE.md` (engineering process, editing policy, session rules). I did not use any of them for review content. I followed only their general read-only and no-outside-service limits, which match my role.
- **Repository state shown to me:** a git status snapshot. It names some files, among them a `00-access/…/TIME-TABLE.tsv` path. I did not use it and opened none of those files.
- **Recent commit subjects shown to me:** five `docs(knowledgeos)` subjects. Not used.
- **Other injected text:** a commit-attribution reminder (not used, since I made no commits) and environment information (used only for the scratch path).
- **Used:** the reviewer role prompt, the dispatch message, COMMISSION-A, REVIEWER-NOTE, SCOPE and REVIEWER-INSTRUCTIONS.
- **Not opened:** RULEBOOK-v1.5.md. The commission says it is in force but does not require me to open it, so I note no differences between it and the decision record.

## Summary (≤15 lines)
1. I read all of Ch. 2 in full (15 files, 929 lines). The formal core is sound: the conflict definitions in §2.3 (a)–(e), partition soundness in §2.6, three-valued applicability in §2.8.4 and the gate rule in §2.9.
2. I reproduced the computations myself rather than taking the book's word for them: the global-versus-pointwise counterexample, the overlap counts (6/125 and 60/625, corrected rule 0) and the containment counts (625 pairs, 70 wrong under steps 1–2, 0 under steps 1–3).
3. **Two high findings, both contradictions between sections:**
   - A-01: §2.0 says machines hold "rules in the RM-1 sense" (the design checks and the linter's traceability obligations). §2.10, and §2.0's own norm/rule convention, say machine checks carry no recorded authority, so they are norms, not shown to be rules.
   - A-02: §2.8.4a and THEORY-MAP L50 forbid precedence among jointly binding obligations. §2.5, as settled at S0278–S0302 (A-F6), keeps precedence enacted by the competent authority. The map line also keeps the "compete for one output" wording that A-F5 withdrew.
4. **Normal findings:**
   - §2.3 (d)'s class list is stale against §9.14 v5 (it needs "principal" up- and down-sets and the closed-threshold premise).
   - Dangling pointer §2.15 in §2.4 (should be §2.5).
   - §2.4's heading "A conflict that is real" contradicts its own RC-66a.
   - Two lineage overstatements (§2.5 L19, §2.9 L84) and one sentence outside its qualifier (§2.5 L28).
   - Dropped qualifiers in THEORY-MAP L53–55 and in four summary statements.
   - The index's order note is incomplete.
   - Five "the ARB …" sentences lack the as-recorded marker.
   - Stale TODO marks.
   - A chapter-level limit: most Ch. 2 sources sit in `docs/knowledge_tranfer/`, which no review may open.
5. **Concept verdicts:**
   - CON-0056 and CON-0063: VALIDATED (second, independent verdicts), within scope.
   - CON-0034, CON-0040, CON-0055, CON-0061, CON-0062, CON-0082, CON-0083: PROVISIONAL.
6. **Tools:** the qualifier tool gives 0 flags because Ch. 2 has no Cn claim headers and 02.00a falls outside its file pattern. Every index row and map line was checked by hand, and Part B was done claim by claim.
7. **Process independence:** this is process independence, not personal independence. I saw no other reviewer's report, and I share a model lineage with the book's author.

## Findings
| ID | § | finding | sev | evidence | correction | R3 lines | class | resolved when |
|---|---|---|---|---|---|---|---|---|
| A-01 | §2.0 L50–52; §2.10 L9, L18 | "Other running mechanisms *do* hold machine-read rules in the RM-1 sense: the design checks…; the per-kind traceability obligations enforced by the document linter." This conflicts with three things. (1) §2.0 L46: a rule is a norm whose authority part names a recorded act. (2) §2.10 L7: machine checks "carry none of these. Anyone who can edit a configuration file can change them". (3) §2.2 L46: ownership is not authority, yet §2.10 L18 rests the linter rules on "owned". If the lint rules were RM-1 rules and lint-enforced, §2.10 L9 ("the only authority boundary enforced by machine is the reserved-verdict rule") would also fail. | high | text of the three sections | §2.0 L50: "…hold machine-read **norms of RM-1's form** (fixed obligation, scope, allow-lists as exceptions); whether any is a rule depends on a recorded adopting act, which §2.10 finds absent for machine checks." Align §2.10 L18 ("owned" ≠ authorized). | §9.14 L87 (uses the trace-link obligation as an example of form, Int): unaffected. BOOK-OUTLINE L17: unaffected. §2.9 L22–28: unaffected. | home misapplied | §2.0, §2.10 L9/L18 consistent |
| A-02 | §2.8.4a item 2 (L116–120); THEORY-MAP L50 | §2.8.4a says "jointly binding obligations… (precedence forbidden; report the conflict)". §2.5 L17 (A-F6) says enacted precedence by the competent authority "stands under A1", and I-10's voiding is an instance among independent obligations (§2.5 L28). Map L50 says "precedence is allowed **only** among alternatives competing for one output". That drops §2.5's scope and keeps the phrase A-F5 withdrew. | high | §2.5 L17, L28; §2.8.4a L120; map L50 | §2.8.4a: "…(an author's order at rest forbidden; report the conflict; precedence enacted by the competent authority is a resolution by act, §2.5)". Map L50: "Author-assigned priority numbers are rejected; ordering is a legitimate tie-break among selectors (§2.8.4a); precedence enacted by the competent authority is a resolution by act (§2.5)." | §2.5 L11 (ground 2): consistent. §1.11 L46 ("not to rank"): consistent. §3.1 L44: consistent with §2.5. §9.14 L41 uses the withdrawn wording (out of scope, one line below). | dropped qualifier | both lines carry §2.5's scope |
| A-03 | §2.3 (d) L69–70 | The class list is stale against §9.14 v5 and CON-0192. (1) "some partial orders (not product orders or trees)": v5 keeps h = 2 only for order intervals and **principal** up- and down-sets; general up- and down-sets have h ≥ 4 (§9.14 L170, check 9). (2) "thresholds together with forbidden interior values" needs "with closed thresholds, or on a discrete order" (§9.14 L157); on a dense order with only strict thresholds, h = 2. | normal | §9.14 L13, L157, L170; register CON-0192 (v5) | "…some partial orders (general up- and down-sets of product orders and trees, h ≥ 4; their order intervals and principal up- and down-sets keep h = 2)…; thresholds with a forbidden interior value, with closed thresholds or on a discrete order (§9.14 R5 (c))" | register CON-0192, §9.00 index L24, §9.14: the source, unaffected. Map L48: no class list, unaffected. | dropped qualifier (stale) | text matches v5 |
| A-04 | §2.4 L53 | "must be reported unresolved (§2.15)": there is no §2.15 in the copy (mechanical check; book search finds only this line). The same sentence cites §2.5, which states "reports the conflict unresolved". The pointer is stale, not missing content. | normal | mech.txt; §2.5 L3 | "(§2.5)" | none cites L53 (20 section-only lines for §2.4, none affected) | other | pointer resolves |
| A-05 | §2.4 L48 | The heading "**A conflict that is real**" contradicts the section's RC-66a bullet ("a candidate conflict, limited to one region"), CON-0062's PROVISIONAL status, and SEQ-0004. | normal | §2.4 L48–53; register CON-0062 | "A candidate conflict: two closed vocabularies (S0025; RC-66, RC-66a)" | CON-0062 register L63, T2-12, SEQ-0004/5, §8.01 L34 ("collide"), §1.10 L19/22: unaffected. Change log L30 ("a real conflict") is a closed historical log: leave it. | dropped qualifier | heading carries RC-66a |
| A-06 | §2.5 L19 | "traced to two documents independently (`Round39-MC`, `Round47-00`)". "Independently" is the source's word (S0021 L114). Neither document has been read (§2.5 L29), so independence is not shown. | normal | S0021 L114 | "…traced by S0021 to two documents, 'independently' in its words (not shown; neither read)" | Round47-00 occurs only here; register CON-0040: unaffected | overstated lineage | qualified |
| A-07 | §2.9 L84 | "S0008's definition and S0021's finding are one line of evidence, not two" is stated flatly. The parenthesis concedes that no ground is stated. Ground does exist: S0021 is dated 2026-08-02 and S0008 2026-08-03 (allowed list), and S0008 L38 calls DP-n "the discovered layer". The settled form is "not shown independent; a presumption of shared lineage". | normal | allowed-list dates; S0008 L38; S0021 L32 | "S0008 and S0021 are not shown independent: one programme a day apart, and S0008 L38 restates S0021's discovery ('the discovered layer'), a presumption of shared lineage" | Ch. 1 change log L60 records the S0478–S0502 edit of this line; the Professor should note that this amends a settled line | overstated lineage | restated |
| A-08 | §2.5 L28 | "only the part that cannot be jointly met is lost" is stated without qualification. It holds only on the narrow reading of L24; on the wider reading (L25), voidness reaches beyond the region. | normal | §2.5 L24–25 | "on the narrow reading, only the part…" | Map L59: already qualified, unaffected | dropped qualifier | qualified |
| A-09 | THEORY-MAP L53–55 | Qualifiers are dropped: (1) the containment chain is stated as fact, but it is "Src (inferred)" and the ARB's "a CANDIDATE RELATIONSHIP… not an adopted universal law" (§2.8.2 L29, §2.8.6 L189), with ⊆ allowed only under the equality condition; (2) SC-2 is given without "ruled, Track B, as recorded in SC"; (3) "E1–E8" without "E8 Hyp". | normal | §2.8.2, §2.8.3 L53, §2.8.8 L260 | add "(inferred; a candidate relationship, no adopted standing)", "(Track B, as SC records)", "E1–E7, E8 (Hyp)" | map lines only | dropped qualifier | map carries qualifiers |
| A-10 | 02.SUMMARY | Four statements drop qualifiers (table below). | normal | — | restate as listed | nothing cites the summary (K3) | dropped qualifier | at K3 check |
| A-11 | 02.00-index L24 | The Order note lists four forward premises as if complete. Two more are premises used before they are introduced: §2.6 L11 uses SC-2 and ⊥ (§2.8.3–§2.8.4), and §2.7 L17 uses the guard principle (§2.8.7). §2.4 L23 also leans on §2.9's reading (ii). Each is pointed and none is circular. | normal | the lines cited | add the three to the note | index only | other (SEQ) | note complete |
| A-12 | §2.4 L20, L32; §2.8.2 L29; §2.8.6 L189; §2.9 L12 | "The ARB set out / adds / later called / refined / reframed" is stated as an act. §2.0 L3 and §2.8.3/§2.8.6 L124 mark such rulings "as RS/SC/SD records; the act not seen" (the C23 rule). These five lines relay V3, SD and RS without that marker. | normal | §2.0 L3 | add "(as V3/SD/RS records; the act is not seen)" | none | other (standing) | marked |
| A-13 | TODO SEQ-0001; T2-04 | SEQ-0001 says "CON-0084 ✓ as a definition", but the register says PROVISIONAL (re-graded at S0428–S0452, C-04; map L499; BOOK-OUTLINE L122), so the mark is stale. T2-04 says the "mapping written (Ch. 3 §3.1)… not yet reviewed"; §3.1 was in scope at the S0428–S0452 rotation, so the wording may be stale. **Not confirmed (Ch. 3 is reviewer B's).** | normal | register; map L499 | SEQ-0001: "CON-0084 PROVISIONAL (definition)". T2-04: state whether S0428–S0452 judged the mapping. | TODO only | other (stale) | rows current |
| A-14 | 02.00-index L4–11 | RM, RS, SC, SD, EV, GA, V3, CF, AB, IM, IA, PC, DR, DE, AG, SI and AMS all sit in `docs/knowledge_tranfer/`, which SCOPE §2.4 lists as never to be opened. Every [RM…]–[AMS…] anchor is therefore unverifiable by any review. The index does not say so; only §2.0 L30 and §2.10 L24 note it locally. | normal | SCOPE §2.4 | index note: "these sources lie outside the allowed list; their anchors are not reviewable" | none | other | noted |
| A-15 | §2.8.7 L234 | The heading says "under one condition", but the body gives two (positive enumeration **and** a flat dimension) plus the "all"-symbol limit. | normal | L234–236 | "under two conditions" | none | dropped qualifier | — |
| A-16 | 02.99 L23–31 | Rows L23–31 have two cells in a three-column table; L27 (2026-10-18) follows 2026-10-19 rows; L27 says "CON-0034 invalid", now PROVISIONAL. The log is closed (L31). | normal | — | leave; optionally one note "statuses as of entry" | none | other | Professor's choice |

## Concept verdicts
| CON | verdict | reason | scope |
|---|---|---|---|
| CON-0056 | VALIDATED (second, independent verdict) | S0024 L48–58 rates responsibilities at L2 (Verification, Engineering Governance) with enforcement ⛔, and L84–86 says "Not one responsibility is enforcing". One mature-rated and unenforced case is enough for a non-implication. The L72 correction concerns runtime controls, not responsibilities. | One generated assessment and its own ratings; levels L0–L4 undefined (SEQ-0002) |
| CON-0063 | VALIDATED (second, independent verdict) | It follows from §2.11's necessary condition (adopted ∧ t ∈ validity). Both senses of "deferred" fail it, if postponed effect means validity has not started (RS L144, "when it binds"). §9.13 CE* only adds conditions. S0025 L74 fidelity ✓. | Book derivation; the source rule's record not seen |
| CON-0034 | PROVISIONAL | S0021 L32, L33, L44, L106, L166 and S0008 L38 fidelity ✓; RO-1 undecided; the catalog is quoted only by example; lineage per A-07 | — |
| CON-0040 | PROVISIONAL | S0021 L114, S0022 L66 and S0034 L70 fidelity ✓; the attribution to Round39-MC is consistent with S0034 L66–70; "independently" is not shown (A-06) | one constitution |
| CON-0055 | PROVISIONAL | S0024 L72–80 and S0043 L44–52 fidelity ✓; kinds by effect, counts by mechanism; the gate's membership is unshown | — |
| CON-0061 | PROVISIONAL | S0025 L144 and L147 fidelity ✓; no deferral record read; who decides that the trigger fired is open | — |
| CON-0062 | PROVISIONAL | S0025 L72 and L143 fidelity ✓; standing and scope-by-actor open; heading per A-05 | — |
| CON-0082 | PROVISIONAL | S0721 L449–490 (NO_EVIDENCE ≠ INVALID_EVIDENCE; Evidence ≠ ∅, Validity = false) ✓; kind-of-nothing test open (§5.4 C4) | — |
| CON-0083 | PROVISIONAL | S0721 L294–330 ✓; which dimension set is meant is open | — |
| Cited: CON-0092 | used correctly (§2.10 L44) | matches the register (running + a block; ask is not a block) | — |
| Cited: CON-0192 | partly stale (A-03) | the v5 qualification is missing | — |
| Cited: CON-0084 | stale mark in TODO (A-13) | — | — |

## Coverage (pointers, TODO, change log)
| item | status | home / evidence |
|---|---|---|
| mechanical refs: 296 resolved, 5 unresolved | §2.15 = finding A-04; §2.8.5 ×4 (02.08 L247; 02.99 L7–9) = intended historical numbering, explained in 02.08 L247 and 02.99 L9 | mech.txt |
| content spot-checks (sample, not all 296) | match: Ch. 1 §1.9 Decision B; §1.14.4 P-8; §1.14.5 legislator ≠ evaluator; Ch. 3 §3.1 L40; §3.2 meta-model test; §3.6 chain; §3.9 C4 (ask does not block); §9.13 CE*; §9.14 (stale, A-03) | book_search hits |
| T2-01 decision conflict | still open; partial home in §1.14.1 L141 | — |
| T2-02 NOT_APPLICABLE | still open; homonyms in §8.151 C1, §8.95 C6 and §8.129 C1 are other objects, not PC's sense | — |
| T2-03 | still open | — |
| T2-04 | open; wording possibly stale (A-13) | §3.1 |
| T2-05 | open; partly addressed in §8.8 C1 | §8.8 L20, L43 |
| T2-06 | resolved as to definition (S0008 L38 ✓) | §2.9 |
| T2-07, T2-08, T2-09, T2-11, T2-12 | open; concept column carries the R3 re-grade | — |
| T2-10 | open in part | — |
| T2-13, T2-14 | open | — |
| SEQ-0001 | resolved; "✓" is stale (A-13) | §1.5 |
| SEQ-0002 | open (S0024 uses L0–L2 without defining them) | S0024 L48–58 |
| SEQ-0003 to SEQ-0006 | resolved | — |
| change-log rows | historical; A-16 | — |

## Summary statements (02.SUMMARY.md)
| statement | verdict |
|---|---|
| L5, L8, L9, L10, L14, L16, L17, L20, L23, L26, L28 | restate |
| L13 §2.3 | restates (pairwise wording, then says (d) supersedes it) |
| L15 §2.5 | drops a qualifier: CON-0040's meaning holds for one constitution; the reading "is read as…" is Int |
| L21 containment | drops qualifiers: "inferred / candidate relationship, no adopted standing"; "narrower" is SC's strict ⊂, which the book replaced by ⊆ (§2.8.2 L29) |
| L22 SC-2 | drops a qualifier: the unknown ≠ non-applicability invariant is a **candidate** (§2.8.3 L53) |
| L27 §2.10 | drops a qualifier: the enforced items are tool permissions, not rules (§2.10 L3, L42); also the A-F10 qualification on "edited in place" |

## Qualifier check
**Part A (tool).** `qualifier_check.py --section 02.01 … 02.11`: 0 qualified claims and 0 flags. The reason is that Ch. 2 has no "**Cn.**" headers. `--section 02.00a` fails: the name is outside the tool's `NN.MM-` pattern. So there are no flags to dispose of, and the tool cannot measure anything on this chapter.

**Hand check of index rows and theory-map lines.**
- Index rows L32–43: the §2.10 title omits the rules/permissions qualification (same issue as A-10 L27); the others hold.
- Map L47, L48, L51, L52, L56, L57, L58 and L59 hold.
- L50, L53, L54 and L55: findings A-02 and A-09. The tool found none of these drops.

**Part B (body).** Claims whose headings carry a restrictive qualifier:
| claim | body sentence (quoted) | inside / outside |
|---|---|---|
| §2.3 (a) "holds only for a restricted language" | "It is decidable when applicability and effects are written in a decidable logic"; "It is **not decidable in general**"; "RM's UNKNOWN value … is **logically necessary** whenever the language is expressive or the solver is bounded" | inside (all three) |
| §2.3 (b) "covers only part of deontic conflict" | "RM's definition **misses this class**"; "a permission overlapping a prohibition is legitimate iff it is an authorized exception"; "Final definition…: … their **mandatory** effects cannot be jointly satisfied" | inside |
| §2.3 (d) "Monotone on the common region" | "Outside the common region a superset may not conflict" | inside |
| §2.3 (d) "When pairs do suffice (… within its scope …)" | "It fails for: … some partial orders (not product orders or trees)" | outside the home's v5 qualifier (A-03) |
| §2.4 "Int: a candidate conflict, limited to one region" | "both can be obeyed at once except where a case calls for INCONCLUSIVE or PASS AFTER CORRECTION"; "If none of these dissolves it, the remainder is a genuine conflict" | inside; the heading at L48 is outside (A-05) |
| §2.5 "author-assigned ranks only" | "Both grounds exclude a rank set by a rule's author"; "numeric priorities set by authors are rejected; enacted precedence … stands" | inside; §2.8.4a L120 and map L50 are outside (A-02) |
| §2.5 "on the narrow reading bounded by the conflict region" | "voids the lower rule on the region only"; "only the part that cannot be jointly met is lost" (L28) | first inside; second outside (A-08) |
| §2.8.2 "With one condition" | "an exception whose scope equals its rule's scope must be made by the rule's own authority" | inside |
| §2.8.7 Idea 2 "and where it does not" | "It is not robust to false claims of the safe value"; "Status: Ded, one running case (n = 1)" | inside |
| §2.8.7 "under one condition" | "EV's claim holds if scope is written by positive enumeration over a flat dimension" | inside as a scope; the heading understates the conditions (A-15) |
| §2.9 "ruled RM-2 in part" | "RM-2 approves the *need* … and defers its vocabulary"; "The ARB reframed this 'defect' as two concepts" | first inside; second inside by the chapter convention, but missing the as-recorded marker (A-12) |
| §2.9 "obligation side only" | "Proven conflicts arise only between mandatory effects" | inside |
| §2.9 "Override … defined only for blocking gates" | "it means something only where the gate actually blocks" | inside |
| §2.9 "OQ-24 … not settled" | "Both stay open"; "conditionally on premise P-E (not adopted)" | inside |

## Checklist (REVIEWER-NOTE item 11)
| claim | missed home or overstated lineage | evidence |
|---|---|---|
| §2.3 (e) liveness and §2.8.8 E3/E6 | no missed home: they agree with §8.31 C2 ("an artificial UNKNOWN is a defect") and §8.91 C6 | §8.31 L68–74 |
| §2.5 L19 | overstated lineage | A-06 |
| §2.9 L84 | overstated lineage | A-07 |
| §2.10 L44 (S0043, S0024, S0008 as one line) | supported: an identical table, the same day (S0043 L48–52 = S0024 L76–78), the copy case of §8.06 C4 | — |
| §2.1 L21, §2.8.4 L110 | settled form used ("not shown independent"; "plausibly … same lineage") | — |
| standing (§2.4, §2.8, §2.9 "the ARB …") | A-12 | — |
| anchors to allowed sources (S0003, S0005, S0007, S0008, S0014, S0015, S0016, S0020, S0021, S0022, S0023, S0024, S0025, S0034, S0043, S0044, S0078, S0102, S0721) | all checked line by line and match. The quote tool reports every S-ID quotation found (11 found, 0 not found). | — |

## R2 (`--scope 02`; 124 tier-D candidates, 0 tier A in scope)
- **Ordinary English, no finding (each judged):** exponential, million, thumb, severe, clearest, compose, specificity, organised, obeyed, apparent, cheap, earn, fired, isolated, distinguishable, plausibly, confused, implied, coarser, inline, expired, mature, chose, comparing, addresse/distinguishe (tool fold artefacts), authorise, logs, land, widen, hide, whenever, described, hypothetical, numeric, proved, wider, important, issued, fifth, fully, short, arise, keys, nobody, strongly, refer, reporting, edited, useful, covered, differently, proven, meant, fall, weaker, empirical, recommend, universal, checking, instead, prove, lies, organisation, missed, opposite, smallest, programme, adding, people, standard, scale, declare, assistant, fourth, resolve, machine, cost, called, finite, govern, treat, share, comparison, built, beside, until, plain, above, once, place, changed, rest, because, keep, agree.
- **Technical, glossed or standard where used, no finding:**
  - logic terms: polynomial-time, alternation, quantifier, satisfiability, negation, computable, pairwise, intersection, axiom (A1, Ch. 1), coherence, safety, hierarchy (in their context);
  - glossed in the chapter: partitioning (§2.6), loophole (§2.8.6), determinacy, disjointness, licensing (defined §2.8.8 L282 before its §2.9 use), approver (§2.11 L11), formalization, profile (app-profile, §2.8.6), annotation and rank (§2.5 L13), author-assigned, foundation (Ch. 0), exploratory (Track B, §2.0), manufacture (heading), necessity.
- **design-policy:** defined at §2.9 L76 (DP-n), two lines before the heading use; no finding.
- **For information, first used outside scope:** KT-8 (used §2.4 L18, §2.8.8 L286; background note, not defined in the book; noted), PMR-10 (glossed at §2.10 L26), RK-1 (change log).

## R3
Run for §2.0, §2.3, §2.4, §2.5, §2.8.2, §2.8.4a, §2.8.6, §2.8.7, §2.9, §2.10, CON-0034, CON-0040, CON-0062, CON-0084 and CON-0192. Each inbound line has its disposition in the findings table. Lines not named there are section-only citations that the corrections leave unaffected.

## SEQ order of Ch. 2
§2.0 → §2.11 follows the index. §2.8.5 is absent by renumbering, which is explained. Forward premises are all pointed, and none is circular. The index note is incomplete (A-11).

## Coverage of sections
All 15 Ch. 2 files and `02.SUMMARY.md` were read in full.

## Out-of-scope observations (one line each)
- §9.14 L41 keeps "Placement rules that compete for one output", the wording A-F5 withdrew.
- §8.31 C2's "Not new" cites §8.30 C1 but not §2.3 (e), which states the same liveness requirement.

## Limits
- I could not check anchors in `docs/knowledge_tranfer/` sources (never-open list), nor the repository-file checks (`scripts/…`, `config/app.php`, `docs/knowledge/schema/`).
- I checked a sample of the cross-chapter pointers for content, not all of them.
- A-13 (T2-04) is unconfirmed.
- I did not open RULEBOOK-v1.5.md.

## Files opened, commands and searches
**Files read:**
- COMMISSION-A.md, REVIEWER-NOTE.md, SCOPE.md (this folder); `03-methodology/REVIEWER-INSTRUCTIONS.md`; `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- In the copy, `06-theory/manuscript/chapter_02/`: 02.00-index, 02.00a, 02.01–02.11, 02.99, TODO.
- In the copy: `SUMMARIES/02.SUMMARY.md`; THEORY-MAP.md (grep, L29–60); CONCEPT-REGISTER.tsv (grep rows).
- Partial reads in the copy:
  - 09.14 (grep, L80–100, L155–175);
  - 08.06 (grep, L32–40, L55–73), 08.31 (L53–75, grep), 08.91 (L86–96);
  - 08.00-index (grep), 08.151, 08.129, 08.95 (grep NOT_APPLICABLE);
  - 09.13, 09.15, 09.16, 08.08 (T2 context);
  - 03.01 L38–42, 03.06 (grep), 01.11 L46, 08.112 L34.
- Lane tool sources, headers only: qualifier_check.py, undefined_terms.py, inbound_citations.py, conflict_minimality_check.py.
- CORPUS-ALLOWED.tsv.
- Corpus, by the lines cited:
  - S0025 L72, L74, L143–147;
  - S0021 L32, L33, L44, L106, L114, L166;
  - S0022 L66; S0034 L55–72;
  - S0024 L48–58, L66–90, L202 (and grep L0–L4);
  - S0008 L1–12, L25, L38, L67; S0021 L1–12;
  - S0005 L19, L100; S0003 L39, L42; S0007 L35; S0020 L100; S0015 L33; S0014 L36; S0016 L45–46;
  - S0043 L44–52; S0023 L102, L114;
  - S0721 L294–335, L435–500;
  - grep on S0078 (OQ-12), S0044 (RD-7), S0102.

**Commands** (all with `--root <copy>`; outputs in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/71a8c7a9-1fb5-468e-a645-129958bf1c39/scratchpad/cons0597-a`):
- `qualifier_check.py`: a first call `--section 2.0…` failed (format); then 02.01–02.11 (qual.txt) and 02.00a (fails, pattern).
- `undefined_terms.py --no-corpus --scope 02` (r2.txt).
- `mechanical_checks.py --files <15 Ch. 2 files>` (mech.txt).
- `corpus_quote_check.py <13 files>` (quote.txt).
- `register_home_check.py` (r1.txt: 0 flags).
- `inbound_citations.py` (r3.txt, r3b.txt).
- `conflict_minimality_check.py` (all assertions passed).
- My own `check_overlap.py` (scratch).
- `book_search.py`: `--help`; "§2\.15\b", "§1\.15"; "E1.E8|…"; "^## 8\.06…", "^## 8\.31", "^## 8\.91", "^## 9\.13"; "Decision B", legislator/evaluator, meta-model test, "do not block", "P-8"; NOT_APPLICABLE, T2 rows, decision conflict, void-overrid, ab initio; §2.8.4a, precedence wording, "A conflict that is real", Round47-00.
- `test -e` on named candidate paths in the copy; `wc -l` on the 15 named Ch. 2 files; `sha256sum` on scratch outputs.

**Not opened:** no file in `00-access/`, no working book file, no git history or diff, and no file on the never list. No globs or recursive searches.
