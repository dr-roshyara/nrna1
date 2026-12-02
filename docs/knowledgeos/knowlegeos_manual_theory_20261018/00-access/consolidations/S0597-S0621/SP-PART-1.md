# Consolidation S0597–S0621: settlement proposal, Part 1 (Ch. 2–3, G, H, concept verdicts, summaries, carry item 8); nothing applied

*2026-12-02. The Professor (a working part; it goes into SETTLEMENT-PROPOSAL.md). Instruction (the Principal, 2026-12-02): prepare the settlement proposal; apply the stage-2 guard; use the Governance Engineer's reconciliation for the open accounting points. Inputs, all in `06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/`, committed `ef39c5e7d` with hashes verified against receipt: REPORT-A (`c6bf5ce6…`), REPORT-B (`14e2cecb…`), REPORT-G (`455130be…`), REPORT-H (`79c8d9e3…`), INTEGRATION-REPORT (`41ed413d…`); PLANTED-GAP-RESULT.md (released by the Governance Engineer, `74923c3b9`) with its stage-2 guard; `00-access/consolidations/S0597-S0621/GE-RECONCILIATION.md`.*

**Basis.** The integration's verdicts and severities are the starting basis. For Ch. 2–3 the integration checked A-04, A-05, A-15, B-05, B-06 and B-22 on the copy and marked the other A and B findings NV (its §8); it did not re-adjudicate the concept verdicts. Where it did not check, this Part re-read the line itself.

**Line numbers** are the working book's. They equal the copy's except at the four plant lines: `diff -rq` of the copy's chapters, SUMMARIES, THEORY-MAP, CONCEPT-REGISTER and BOOK-OUTLINE against the working book shows exactly four files differing (02.04, 08.158, 08.159, 08.160), each by one line (L53, L45, L28, L21; same line counts). "Current text" is quoted from the working book; long lines only in the part touched, marked "…".

**Checked / accepted.** "Checked" means I read the cited book line, and the source line where the remedy depends on it, in this pass. "Accepted" means taken on the reviewer's quoted evidence (and the integration's confirmation where it gives one) without re-reading. Sources opened in this pass, all located through CORPUS-ALLOWED.tsv: S0008 L38 (`KnowledgeOS_Semantic_Architecture_Reconciliation.md`, dated 2026-08-03); S0021 L114 (`KnowledgeOS_Relationship_Ontology.md`, 2026-08-02); S0026 L74 (`KnowledgeOS_Ontology_Discovery.md`); S1052 L836, L844. GKC (the RQ-002 General Knowledge Constitution, Ch. 0 index L8) is on the allowed list neither by token nor by name (searched "GKC", "RQ-002", "General Knowledge", "Knowledge Constitution": 0 rows).

**R3.** `inbound_citations.py` (working book) was run for §2.8.4a, §3.9 C2, §3.9 C4, §3.8 C3, §3.8 C6, §3.10 C4, §3.10 C6, CON-0095, CON-0092, CON-0064, CON-0062, §8.154 C1, §8.155 C3, §8.151 C1, §8.151 C2, §8.149 C3 (claim-level counts: 0, 5, 5, 1, 3, 1, 1, concept 8, 14, 9, 6, 12, 4, 14, 8, 13; output in the Professor's scratch, not kept). Phrase searches on the working book were added where a correction removes a wording (H F4, H F6, H F7, B-09, B-11). The tool does not search SUMMARIES.

**Logs.** `02.99` and `03.99` are closed (02.99 last row: "changes are recorded only in `BASELINE-REVISIONS.md`. This log is closed"); the last Ch. 2–3 rotation (S0428–S0452) logged its Ch. 2–3 edits by inline notes and in its SETTLEMENT.md, not in a chapter log. This Part does the same: **every Ch. 2–3 edit carries an inline note "(consolidation S0597–S0621, ID)" and is listed in the settlement record.** Ch. 1 and Ch. 8 edits get a dated row in 01.99 and 08.99. Register edits get a history entry. Map, index and summary lines carry no log row.

**Stage-2 guard (PLANTED-GAP-RESULT.md, "Stage-2 guard").** The working book carries the original wording at every plant site; I checked each: §2.4 L53 reads "(§2.5)"; §8.158 L45 has no gloss of likelihood ("In §8.06 C4's likelihood frame, an observation of a gap supports 'X matters' only if P(gap | X matters) > P(gap | X unnecessary) …"). So **A-04 is NO-CHANGE**, and **G's correction at 08.158:45 (and the definition part of F7 = C2-17) is NO-CHANGE**. The integration's lines restating them (§6 item 3; §8; §16 T08) are no change likewise. The non-plant part of F7 = C2-17 (the derivation of LR ≤ 1) is Part 2's.

**Counts (`TRACE-PART-1.tsv`, 68 rows; A-13 split into a/b; concept verdicts as three record rows):** APPLY 48 · APPLY-MODIFIED 10 · NO-CHANGE 8 · REJECTED 1 · OPEN 1 · DOWNGRADED-APPLY 0. Highs: A-01, A-02, B-01 (all three as rated by the reviewers; the integration did not verify them; re-read here and confirmed).

---

## 1. Confirmed corrections

### High

### A-01 (high; reviewer A; integration NV; checked)
- **Location:** `chapter_02/02.00a-what-counts-as-a-rule.md` L50–52; `02.10` L18.
- **Current text:**
  - 02.00a L50: "… **the recommendation engine is not a rule store.** Other running mechanisms *do* hold machine-read rules in the RM-1 sense:"
  - L51: "- the design checks, with a fixed obligation (target 0), severities and allow-lists (§2.9);"
  - L52: "- the per-kind traceability obligations enforced by the document linter [SD L103–108]."
  - 02.10 L18: "- the document-validation rules are owned and lint-enforced [RS L40; SD L105]."
- **Proposed text:**
  - 02.00a L50 (end): "… Other running mechanisms hold machine-read **norms of RM-1's form** (a fixed obligation, a scope, allow-lists as exceptions); whether any of them is a **rule** depends on a recorded adopting act, which §2.10 finds absent for machine checks *(consolidation S0597–S0621, A-01)*:" (L51–52 unchanged).
  - 02.10 L18: "- the document-validation rules are owned and lint-enforced [RS L40; SD L105]; owned is not authorized (§2.2 L46), and no adopting act is recorded *(consolidation S0597–S0621, A-01)*."
- **Evidence and reasoning:** 02.00a L46 defines a rule as "a norm whose authority part names a recorded act"; 02.10 L7: machine-enforced checks "carry none of these. Anyone who can edit a configuration file can change them, without a record of who or why"; 02.02 L46: "Ownership (who must maintain) is not authority". L50's "do hold … rules in the RM-1 sense" contradicts all three, and, if true, would make 02.10 L9 ("the only authority boundary enforced by machine is the reserved-verdict rule") false. Restating L50 as "norms of RM-1's form" removes the contradiction without changing any result.
- **R3:** §9.14 L87 (form example) unaffected; BOOK-OUTLINE L17 unaffected; §2.9 L22–28 unaffected; 02.10 L9 now consistent (reviewer's list, accepted).
- **Log:** inline note; settlement record.

### A-02 (high; reviewer A; integration NV; checked)
- **Location:** `02.08` L120 (§2.8.4a item 2); THEORY-MAP L50.
- **Current text:**
  - 02.08 L120: "The criterion is whether the rules are **selectors** that choose one result within a decision (precedence allowed) or **jointly binding obligations**, each to be satisfied (precedence forbidden; report the conflict). …"
  - Map L50: "  - Priority numbers are rejected; precedence is allowed only among alternatives competing for one output."
- **Proposed text:**
  - 02.08 L120: "… or **jointly binding obligations**, each to be satisfied (an order set by an author at rest is forbidden; report the conflict; precedence **enacted by the competent authority** on a recorded conflict is a resolution by act, §2.5 *(consolidation S0597–S0621, A-02)*). …"
  - Map L50: "  - Author-assigned priority numbers are rejected; ordering is a legitimate tie-break among selectors (§2.8.4a); precedence enacted by the competent authority is a resolution by act (§2.5)."
- **Evidence:** 02.05 L17: "**numeric priorities set by authors are rejected; enacted precedence is a resolution by act, and stands under A1**"; L28 makes I-10's voiding an instance among independent obligations. L120's flat "precedence forbidden" drops §2.5's scope. Map L50 keeps "competing for one output", the phrase L120's own A-F5 note withdrew ("'compete for one output' was ambiguous").
- **R3:** §2.5 L11 consistent; §1.11 L46 consistent; §3.1 L44 consistent (reviewer, accepted). §9.14 L41 keeps the withdrawn wording: out of scope, carried as a pointer (§4). `inbound_citations` finds no claim-level citation of §2.8.4a.
- **Log:** inline note; settlement record.

### B-01 (high; reviewer B; integration NV; checked)
- **Location:** `chapter_03/03.09-what-executes.md` L83; L162; THEORY-MAP L132; CONCEPT-REGISTER CON-0095 (meaning); SUMMARIES/03 L20.
- **Current text:**
  - 03.09 L83: "- **The proposal on the table (C2):** a convention that a governed capability is not an artifact. Under it, A is false of governed capabilities. **This is a choice, not a finding.** Adopting it would close F11, and that is for a reviewer's verdict, not for this section."
  - L162: "- **F11:** open. The question for review is whether to adopt the convention of C2 (a governed capability is not an artifact), or to keep A's reading of the corpus."
  - Map L132: "… **Proposal, unreviewed:** a governed capability is not an artifact `[CON-0095 provisional]`, under which A fails for governed capabilities. …"
  - Register CON-0095 meaning: "proposed convention: runs(runtime, artifact); knowledge and governed capabilities are not artifacts and do not run; service-sense capabilities are runtimes; under it statement A of F11 is false for governed capabilities"
  - Summary 03 L20: "… a governed capability is not an artifact (CON-0095, provisional convention). …"
- **Proposed text:**
  - L83: "… Under it, A is false of governed capabilities **in the run sense**; F11's act sense (dispatch and performance, C5) stays open, and C2's interim scope is explicit knowledge (L95). **This is a choice, not a finding.** Adopting it would settle F11 for running only, and that is for a reviewer's verdict, not for this section *(consolidation S0597–S0621, B-01)*."
  - L162: "- **F11:** open. The question for review is whether to adopt the convention of C2 for the run sense (a governed capability is not an artifact), or to keep A's reading of the corpus; the act sense is open either way."
  - Map L132: "… under which A fails for governed capabilities in the run sense (explicit knowledge; the act sense open). …"
  - Register meaning: append "(run sense only; interim scope explicit knowledge, §3.9 L95; F11's act sense not decided by it)"; history: "2026-12-0x consolidation S0597–S0621, B-01: scope carried into the meaning".
  - Summary 03 L20: "… (CON-0095, provisional convention, run sense, explicit knowledge). …"
- **Evidence:** C2's header (L85): "(Int; a stipulation; scope: running only)"; L95: "**Interim scope:** until (i) or (ii) is chosen, C2 is restricted to **explicit** knowledge". A convention about running cannot decide A for the act sense, which F11 also covers (§3.9 C5).
- **R3 (tool: §3.9 C2 claim 5, CON-0095 concept 8):** Ch. 1 §1.1 L32, L37 cite C2 as drawing a line, consistent in the run sense (no change); index L36 "restricted" consistent; §6.6 L25 cites C4 and C6, unaffected; the register and map lines are corrected above.
- **Log:** inline note; register history; settlement record.

### Normal (Ch. 2, reviewer A)

### A-03 (normal; checked)
- **Location:** `02.03` L70.
- **Current text:** "- **It fails for:** thresholds together with forbidden interior values on one attribute; … some partial orders (not product orders or trees) and cyclic orders with arcs of every length (§9.14 v4); …"
- **Proposed text:** "- **It fails for:** thresholds with a forbidden interior value on one attribute, with closed thresholds or on a discrete order (§9.14 R5 (c)); … some partial orders (general up- and down-sets of product orders and of rooted trees, h ≥ 4; their order intervals and principal up- and down-sets keep h = 2) and cyclic orders with arcs of every length (§9.14 v5) *(consolidation S0597–S0621, A-03)*; …"
- **Evidence:** §9.14 L13 ("version 5 … 'principal' up- and down-sets (check 9: general ones have h ≥ 4)"); L157 ("**With closed thresholds admitted, or on a discrete order** … forbidding even one **interior** value raises h to 3"); L170 ("**not** the order intervals or principal up- and down-sets of the product order or of a rooted tree (h = 2, check 8) … **general** up- and down-sets of both have h ≥ 4").
- **R3:** CON-0192 register, §9.00 index L24, §9.14 itself: the source, unaffected; map L48 has no class list.
- **Log:** inline note.

### A-05 (normal; integration C; checked)
- **Location:** `02.04` L48.
- **Current text:** "**A conflict that is real: two closed vocabularies (S0025; revision RC-66).** …"
- **Proposed text:** "**A candidate conflict: two closed vocabularies (S0025; revisions RC-66, RC-66a) *(heading restated at the consolidation S0597–S0621, A-05)*.** …"
- **Evidence:** the section's own RC-66a bullet ("a candidate conflict, limited to one region"); CON-0062 PROVISIONAL; L53 ("If none of these dissolves it, the remainder is a genuine conflict").
- **R3 (CON-0062 concept 6):** register row, T2-12, SEQ-0004/5, §8.01 L34, §1.10 L19/22 unaffected (they do not restate the heading); 02.99 L30 ("a real conflict") is the closed log: stays.

### A-06 (normal; checked S0021 L114)
- **Location:** `02.05` L19.
- **Current text:** "… traced to two documents independently (`Round39-MC`, `Round47-00`) [S0021 L114; E-S0021 Q19]. …"
- **Proposed text:** "… traced by S0021 to two documents, "independently" in its words (`Round39-MC`, `Round47-00`; neither read here, so independence is not shown) [S0021 L114; E-S0021 Q19] *(consolidation S0597–S0621, A-06)*. …"
- **Evidence:** S0021 L114: "`Round39-MC` **and** `Round47-00`, independently". §2.5 L29 says neither document has been read.
- **R3:** `Round47-00` occurs only here; CON-0040's register row does not restate "independently".

### A-07 (normal; checked S0008 L38 and the allowed-list dates; APPLY-MODIFIED)
- **Location:** `02.09` L84.
- **Current text:** "… S0008's definition (RC-13) and S0021's finding are one line of evidence, not two. *(Lineage ground, consolidation S0478–S0502, F: none is stated in §2.9; neither shared working context nor information lineage (§8.06 C1) is shown, so "one line" is a conservative count, not a lineage finding.)*"
- **Proposed text:** "… S0008's definition (RC-13) and S0021's finding are **not shown independent**, and are counted as one line: a presumption of shared lineage, since they come from one programme a day apart (S0021 2026-08-02, S0008 2026-08-03) and S0008 L38 calls DP-n "the discovered layer", S0021's discovery *(consolidation S0478–S0502, F; ground added at the consolidation S0597–S0621, A-07)*."
- **Evidence:** S0008 L38: "✅ KEEP — *the discovered layer*"; CORPUS-ALLOWED dates. **Modification against the reviewer:** this amends a line settled at S0478–S0502, whose note says no ground was stated. The amendment supplies the ground and the settled form (§8.06 C1, C3); it keeps the earlier settlement's count ("one line") and its note's history, and replaces only the flat "not two".
- **R3:** 01.99 L60 records the S0478–S0502 edit (a closed historical row; stays).

### A-08 (normal; checked)
- **Location:** `02.05` L28.
- **Current text:** "… It also fits precedence among independent obligations: only the part that cannot be jointly met is lost."
- **Proposed text:** "… It also fits precedence among independent obligations: on the narrow reading, only the part that cannot be jointly met is lost; on the wider reading (above) voidness reaches further *(consolidation S0597–S0621, A-08)*."
- **Evidence:** L24 ("on the narrow reading bounded by the conflict region"), L25 ("A wider reading exists").
- **R3:** map L59 already qualified ("**Int:** voidness bounded by the conflict region; a wider reading exists"): unaffected.

### A-09 (normal; checked; APPLY-MODIFIED)
- **Location:** THEORY-MAP L53, L54, L55.
- **Current text:**
  - L53: "- **Scope** means three things: subject, grant, evaluation. Containment: exception ⊆ subject scope ⊆ grant scope."
  - L54: "  - **SC-2:** unspecified ≠ all. Applicability is three-valued (Kleene), plus "not applicable"."
  - L55: "  - The **kinds of nothing** are E1–E8, plus two provisional candidates E9 (invalid evidence) and E10 (unknown dimension)."
- **Proposed text:**
  - L53: "… Containment (Ded; the ARB's "candidate relationship", no adopted standing; ⊆, with equality only by the rule's own authority, §2.8.2): exception ⊆ subject scope ⊆ grant scope."
  - L54: "  - **SC-2** (ruled, Track B, as SC records; the invariant a candidate): unspecified ≠ all. …"
  - L55: "  - The **kinds of nothing** are E1–E7 and E8 (Hyp), plus two provisional candidates …"
- **Evidence:** 02.08 L189 ("**a CANDIDATE RELATIONSHIP, semantic reasoning only** … not an adopted universal law … That stands as **Ded**; its standing as an adopted rule is **none**"); L29 (⊆ and the equality condition); L53 ("SC-2 is **Src, ruled** *(as recorded in SC)* … The invariant is a **candidate**"); L260 (E8 "**withheld (Hyp)**"). **Modification:** the reviewer wrote "(inferred)"; the chapter grades the chain Ded (L189), so "Ded" is used.
- **R3:** map lines only.

### A-10 (normal; checked the four lines)
- **Location:** SUMMARIES/02.SUMMARY.md L15, L21, L22, L27.
- **Proposed text:**
  - L15: "… I-10 … (CON-0040, provisional; its meaning established for one constitution, Round39-MC) is read (Int) as resolution by the authority of the issuing act."
  - L21: "- Containment (Ded; a candidate relationship with no adopted standing): an authority authorises only within its grant scope, and an exception is no wider than its rule (⊆; equality only by the rule's own authority, §2.8.2)."
  - L22: "- SC-2: … Unknown applicability is never represented as non-applicability (unknown ≠ ∅; a candidate invariant, §2.8.3)."
  - L27: "- **§2.10:** the rules with meaning (governance rules) and the machine-enforced checks (tool permissions, not rules) are different sets, measured in the organisation. … configuration rules are edited in place (as RS records; A-F10). …"
- **Evidence:** 02.05 L19 and L28 ("established for that one constitution"); 02.08 L29, L189, L53; 02.10 L3, L42 (A-F10 qualification accepted on reviewer evidence).
- **Record:** the summary's header gains "checked at the consolidation S0597–S0621 (A); four statements corrected" (K3).

### A-11 (normal; accepted)
- **Location:** `02.00-index.md` L24.
- **Current text:** "> **Order (consolidation S0428–S0452, A-10):** Ch. 2 is read with forward premises, each marked by a pointer: §2.3 (b) uses RM-4 (§2.11), §2.3 (e) uses E6 (§2.8.8), §2.5 ground 2 rests on §2.8.4a's selector criterion, and §2.8.3 (CON-0063) derives from §2.11's effectiveness condition. None is circular."
- **Proposed text:** "… derives from §2.11's effectiveness condition; §2.6 L11 uses SC-2 and ⊥ (§2.8.3–§2.8.4); §2.7 L17 uses the guard principle (§2.8.7); §2.4 L23 leans on §2.9's reading (ii) *(the last three added at the consolidation S0597–S0621, A-11)*. None is circular."

### A-12 (normal; checked L20, L32, L189, §2.9 L12)
- **Location:** `02.04` L20, L32; `02.08` L29 (the "refined" wording), L189; `02.09` L12.
- **Current text (examples):** 02.04 L20 "The ARB set out its own rule-to-rule relationship vocabulary …"; L32 "The ARB's semantic model adds **identity** and **relationships** …"; 02.08 L189 "The ARB refined the chain …"; 02.09 L12 "The ARB reframed this "defect" as **two concepts** [RS L176–185]:".
- **Proposed text:** append to each sentence the marker the chapter uses elsewhere (02.00a L3): "(as V3 records; the act is not seen)" at 02.04 L20, L32; "(as SD records; the act is not seen)" at 02.08 L29 and L189; "(as RS records; the act is not seen)" at 02.09 L12; one inline note per line "(consolidation S0597–S0621, A-12)".

### A-13 (normal; split)
- **A-13a (checked):** Ch. 2 TODO SEQ-0001 (L38): "… CON-0084 ✓ as a definition; …" → "… CON-0084 PROVISIONAL (as a definition; re-graded at the consolidation S0428–S0452, C-04) …". Evidence: register CON-0084 PROVISIONAL; map L499.
- **A-13b (APPLY-MODIFIED; checked the row):** T2-04 (L27) ends "mapping written (Ch. 3 §3.1, "Enforced has three senses"), not yet reviewed | review the mapping | a mapping, reviewed |". Reviewer A left it unconfirmed. At this consolidation reviewer B read §3.1 in full and reviewer A read §3.1 L38–42 by content ("match"); neither raised a finding on the mapping. Proposed: "… mapping written (Ch. 3 §3.1), read at the consolidation S0597–S0621 (A, B) with no finding; the dimensions themselves stay unvalidated". Status column unchanged ("awaiting validation"), since the dimensions, not the mapping, are what T2-04 waits on.

### A-14 (normal; accepted)
- **Location:** `02.00-index.md` (sources block, L4–11).
- **Proposed text:** one note after L11: "*RM, RS, SC, SD, EV, GA, V3, CF, AB, IM, IA, PC, DR, DE, AG, SI and AMS are outside the allowed list; their anchors cannot be re-checked by any review (consolidation S0597–S0621, A-14; §2.0 L30, §2.10 L24 note it locally).*"

### A-15 (normal (minor); integration C; checked)
- **Location:** `02.08` L234. "… adding a *value* is cheaper than adding a *dimension*, under one condition.**" → "… under two conditions (positive enumeration, a flat dimension) and with the "all"-symbol limit below **" *(consolidation S0597–S0621, A-15)*. Evidence: L234–236.

### Normal (Ch. 3, reviewer B)

### B-02 (normal; checked §2.9 L30–36; missed home)
- **Location:** `03.09` L104 (C4 header) and L111.
- **Proposed text:** L104 header scope: add "; earlier home: Ch. 2 §2.9 Connection 1 (an executable check need not block), T2-05". L111: "Enforcement **(blocking sense; §2.9's enforcement consequence = blocks)** is running plus a **block** …" *(consolidation S0597–S0621, B-02)*.
- **Evidence:** §2.9 L32–34 ("A check cannot *block* unless it exists in executable form … But an executable check need not block. `design-check.sh` is executable, yet `exit_on_fail: false` makes it advisory"); T2-05 (L28) already links §3.9 C4.
- **R3 (§3.9 C4 claim 5; CON-0092 concept 14):** register L93, BOOK-OUTLINE L34, §6.4 L59, §6.6 L25, §8.3 L30, map L132, L487: cite the non-sufficiency result, unaffected.

### B-03 (normal; checked)
- **Location:** THEORY-MAP L26; register CON-0064 basis.
- **Current:** map L26 "… Impact questions need union reachability."; register basis "… per-relation questions need per-relation orders, impact questions need union reachability".
- **Proposed:** "… Impact questions: H (§3.8 C3), not shown; at most reachability over a union oriented by propagation." (both places; register history entry).
- **Evidence:** §3.8 L58 ("**H, not shown.** The source says the opposite of "the union answers them""); map L24 carries H.
- **R3 (§3.8 C3 claim 1; CON-0064 concept 9):** index L20, summary 03 L19, BOOK-OUTLINE L15 ("impact clause H") consistent.

### B-04 (normal; checked §3.8 L86–89)
- **Location:** `03.04` L5; THEORY-MAP L22.
- **Proposed:** §3.4 L5 "… unless the document is its only carrier **and no source exists from which it can be re-derived** (§3.8 C6; …; consolidation S0597–S0621, B-04)"; map L22 "… A single carrier with no source to re-derive it means no survival."
- **R3 (§3.8 C6 claim 3):** §3.4 L7 ("distinctness, which is supported … against survival, which is not") unaffected; 03.01 L91 unaffected.

### B-05 (normal; integration C; checked)
- **Location:** `03.10` L106; THEORY-MAP L130; SUMMARIES/03 L21.
- **Proposed:** §3.10 L106 "containment is a **forest** if the spaces are laminar (a tree if one space contains all others) *(consolidation S0597–S0621, B-05)*"; map L130 and summary L21 "Laminar families of non-empty members form forests".
- **Evidence:** §3.10 L103 ("Every laminar family of **non-empty** members forms a forest … {∅, {1}, {2}}").

### B-06 (normal; integration C; checked)
- `03.06` L24 "**Why the three layers are marked invalid here.**" → "**Why the three layers are only provisional here.**"; `03.07` L48 "**Int (why it is marked invalid here):**" → "**Int (why it is only provisional here):**" *(consolidation S0597–S0621, B-06)*. Register: CON-0034/0035/0036, CON-0045 PROVISIONAL. R3: index L20–21, TODO rows, §8.21 L145, L201 and §8.160 do not depend on the heading.

### B-07 (normal; checked §3.7 L15; idx L8 accepted)
- `03.07` L15: "… not checked whether Ch. 8 uses §3.7 so)" → "… used so at Ch. 8 index L8 ("falsification by projection into other products: Ch. 3 §3.7") and map L115; consolidation S0597–S0621, B-07)".

### B-08 (normal; checked S0026 L74)
- `03.08` L113: "hosting [P-8]" → "hosting [S0026 L74, the source's P-8]" *(B-08)*. S0026 L74: "**P-8 — the runtime HOSTS the work**"; the book's P-8 is map L48's. Only occurrence (reviewer's book_search, accepted).

### B-09 (normal; checked S1052 L836, L844)
- `03.09` L118 "[S1052 L844]" → "[S1052 L836, L844]"; L148 "(L844)" → "(L836)"; map L489 "(S1052 L844)" → "(S1052 L836)" *(B-09)*. S1052 L836: "The external system is authoritative for its actual runtime state."; L844: "knows what repositories actually exist." **R3:** the "L844" anchors at §8.96 L79, L83 and §8.105 L63 cite other sources' L844 (checked): unaffected; B's out-of-scope note on §8.96 is resolved as no defect. §3.9 L179 (source table) lists L844 among lines read: stays, add L836.

### B-10 (normal; checked the allowed list; APPLY-MODIFIED)
- **Location:** `03.01` L15, L16, L18, L63, L113; `03.09` L94.
- **Proposed:** mark GKC line citations once per section, in the form used for GA at S0571–S0596 (A-01): at §3.1 L113 and §3.9 L94 add "GKC is not on the allowed list; its line anchors are carried from Ch. 0 §0.3 and cannot be re-checked (attribution U, as §3.10 L28)". **Modification:** one note per section, not at each table cell.
- **Evidence:** CORPUS-ALLOWED: 0 rows for GKC, RQ-002, "General Knowledge", "Knowledge Constitution" (searched); §3.10 L28 grades the same file "outside the allowed list … attribution is U". The integration could not decide this by token; the name search decides it.

### B-11 (normal; accepted)
- `03.10` L42: "**S2 and S3 are partly one line.**" → "**S2 and S3 are not shown independent:** a presumption of shared lineage (the same programme folder, a week apart; shared notation, which is also the field's standard)." The remaining sentences (the notation slip) stay *(B-11)*. R3: §10.1 L30 ("partly one lineage", other sources) unaffected (checked).

### B-12 (normal; checked L114–118, L143)
- `03.10` L143: "- **The premises of C6:** does the EKP hold only transferable knowledge? Does method sit under policy?" → add "Does the product team hold domain-knowledge authority (§1.11)? Is §6.1's formal reading of the PKS taken (for "by instantiation")?" *(B-12)*. R3: map L130 "(conditional, §3.10 C6)" consistent.

### B-13 (normal; checked L104, L111–115)
- `03.09` L104 header scope: "(scope: S0043's classification of one repository on 2026-08-02 …)" → "(scope: S0043's classification of one repository on 2026-08-02, and S1052 for the instruction case and the enforcement-point bullet …)" *(B-13; with B-02)*.

### B-14 (normal; checked L80, L100)
- `03.09` L100: "Whether such a statement is checkable depends on how it is phrased, not on what it is about." → "Whether such a statement is checkable **can** depend on how it is phrased (C-018), not only on what it is about." L80: "The corpus uses …" → "These five sources use …" *(B-14)*. R3: SEQ-0012 (TODO L31) and map L500 unaffected.

### B-15 (normal; checked idx L35, L36)
- `03.00-index` L36: "(Trial T1, provisional)" → "(Trial T1; CON-0092 and CON-0093 validated, the rest provisional)"; L35: "four orders (authority, production, realization, containment), not one hierarchy" → "four orders … on S0026's listed edges, not one hierarchy". Same R3 change at SUMMARIES/03 L19: "four relation orders on S0026's listed edges, not one hierarchy" *(B-15)*.

### B-16 (normal; checked §3.6 L110 and §6.1 C4, C5 headers)
- `03.06` L110: "admission also needs standing (Ch. 6 §6.1, C4–C5)" → "(Ch. 6 §6.1 C4)" *(B-16)*. §6.1 C5 is "A responsibility can exist without a component".

### B-17 (normal; accepted §9.20 L127–150)
- `03.01` L91: after "F13 (the kernel's attribute set needs a bearer for each attribute)" add "(see §9.20.7–§9.20.8: kernel fields sit on entries; F37 neutral for the F/Δ rows; still open, DB-5)" *(B-17)*.

### B-18 (normal; checked the row and §3.2 L9; APPLY-MODIFIED)
- Ch. 3 TODO T3-21 (L39): status "Open (restated as CON-0162)" → "Resolved as to its criterion: one stated case set, (i) kept as a cheaper first check (§3.2, consolidation S0131–S0150, A-13; confirmed at S0597–S0621, B-18); order dependence open at T3-21a". **Modification:** the earlier correction was A-13 of S0131–S0150 (§3.2 L9's note), not of S0428–S0452.

### B-19 (normal; checked the rows)
- Ch. 3 TODO rows carrying "*(R3, consolidation S0428–S0452: re-graded PROVISIONAL)*": T3-04, T3-06, T3-07, T3-08, T3-11, T3-12, T3-16, T3-24: lead the concept cell with the current status ("… PROVISIONAL (was INVALID, partly valid)"). Rows still INVALID (T3-01, T3-14, T3-17, T3-18, T3-19) stay *(B-19)*.

### B-21 (normal; accepted)
- `03.00-index` L8: append "§3.5 L46 fixes CON-0260's sense from §3.7 L48 and §3.10 C7, later in reading order; §3.8 C7 relies on S0029 read in §5.3 *(consolidation S0597–S0621, B-21)*."

### B-22 (normal (minor); integration C; checked)
- `03.06` L91: "in the corpus read so far" → "in the corpus read up to S0021" *(B-22)*.

### B-23 (normal; checked summary L14)
- SUMMARIES/03 L14: "Platform concepts cannot enter the document vocabulary." → "Platform concepts cannot enter the document vocabulary, by the subject mismatch only (§3.5's grading)." Header: "checked at the consolidation S0597–S0621 (B); five statements corrected" (with B-01, B-05, B-15 at L19–L21).

### Concordance (reviewer G)

### G-02: 01.03:29 (T07; integration NV; checked)
- `chapter_01/01.03` L29: "… to be tested by a removal test of grade against provenance (with §1.2's authority senses)." → "… to be tested by an independence test of grade against provenance, each varied with the other held fixed (with §1.2's authority senses) *(consolidation S0597–S0621, G: the removal test decides necessity, RESEARCH-PURPOSE L50)*."
- Evidence: RESEARCH-PURPOSE L50 ("This is the removal test … It decides necessity, not placement"). Log: 01.99 row.

### G-03: 08.160:9–10 (T04; integration C, Part B outside; checked)
- §8.160 L9 "advisers answer one prompt and then one commission" → "advisers answer one prompt [Int] and then one commission"; L10 "an answer to one prompt or to one commission" → "an answer to one prompt [Int] or to one commission". Header C2 (L36) carries "one prompt [Int]". **Coordinate with Part 3** (§8.160's owner); log: the 08.99 row of Part 3's §8.160 edits.

### G-04: 08.162:10 (T01; integration C; checked)
- §8.162 L10 "for answers that are not independent" → "for answers not shown to be independent". **Coordinate with Part 3.**

### G-05: 08.158:1 title (T01/T05; ambiguous; NV; APPLY-MODIFIED)
- G's restatement of the title's composite clause is adopted in substance ("read by Session 1 as single documents in five of six, so oppositions and a position change inside one file or conversation look like separate lines; read as one conversation [Int], they are disagreement and instability within one line, the oppositions themselves standing"). **Modification:** the title is edited once, together with Part 2's title edits for §8.158 (F7's "the bound"); the combined wording is fixed in the main proposal's coordination section. Filename kept.

### G-06: 08.158:42 (T09; checked)
- "is an item at another altitude from its list-mates" → "is an item at another level from its list-mates (S0604's sense: a constraint among things; not S0601's altitudes, §8.156 C2)". §8.156's title uses altitude "(S0601's sense)". Coordinate with Part 2.

### G-07: 08.158:61 (T07; NV; checked)
- "the book's removal test is §8.87 C5" → "the book's removal test is RESEARCH-PURPOSE test 1 (L50); (B)'s version, with only its invariant half, is read at §8.87 C5". §8.87 C5's header: "the removal test with only its invariant half". Coordinate with Part 2.

### G-08: 08.159:36; 08.161:43; 08.154:48 (T07; missed existing home; checked; APPLY-MODIFIED)
- **Current:** §8.159 L36 "The book holds three senses of the Zero Lens (§8.154 C1, S0585's five-way question; §8.148.2; the removal test of §8.153 C1)"; §8.161 L43 "*A further sense of the Zero Lens, beside the three at §8.154 C1 and §8.159 C2.*"; §8.154 L48 "a third sense beside §8.148.2's and the removal test of §8.153 C1".
- **Proposed:** replace each count by a list that includes §8.91 C6: "several senses of the Zero Lens, among them §8.91 C6 (what is absent), §8.148.2's operations, S0585's five-way question (§8.154 C1) and the removal test of §8.153 C1 (whether §8.91 C6 is §8.148.2's second operation is not decided)". §8.161 L43: "*A further sense of the Zero Lens, beside those listed at §8.159 C2.*"
- **Modification:** G's correction was conditional on whether §8.91 C6 is §8.148.2's second operation. Listing without counting is true either way, so the condition need not be ruled now. Evidence: §8.91 C6 header "**C6. The Zero lens: what is absent**"; F9 = C2-10 (integration C) finds the same home missed at §8.157. **Coordinate with Part 2 (§8.157, §8.159) and Part 3 (§8.161).** §8.154 L48 lies in §8.154, outside this consolidation's written-in-span scope but cited by §8.159 C2; the change there is the same wording (H read §8.154 in scope for carry item 8).

### G-09: 08.160:29; idx 175; map 334 (T04; checked §8.160 L33)
- "(its source (S0365 (B)) not traced" / "the commission's source not traced" → "… not traced by S0617". §8.160 L33 traces it ("whose source, S0365 (B)'s "Give DeepSeek this exact direction:" (S0365 L1777), S0617 does not trace"). Coordinate with Part 3.

### G-10: map 265 (T04; NV; accepted)
- "A third answer to one prompt" → "A third answer to one prompt [Int; the prompt not shown]" (§8.90 lineage, the Professor's reading).

### G-11: map 330 (T01; NV; APPLY-MODIFIED)
- "(not shown independent of each other; one voice)" → "(one reviewer's readings, citing one another: one voice, §8.156.2 Across; §8.155 C2)". **Edited together with F1's change to map 330 (Part 2)**; wording fixed in the main coordination section.

### G-12: 08.157:68 (T02; NV; accepted)
- "- That the ledger's arrivals are independent (KCON-012, L293, L268, L395, L406) (C1)." → append ": not shown independent" (the form of §8.156.6, §8.158.6). Coordinate with Part 2.

### G-14: 08.160:12 (drift; checked header C2)
- "reads the pair as a refinement within one conversation" → "… within one conversation [Int]". C2 (L36): "one conversation by successive prompts [Int], a refinement within one line". Coordinate with Part 3.

### Reviewer H (carry item 8; §8.151–§8.155 homes and block 9)

### H-F1 (normal; integration C; checked)
- §8.154 L45 "… with the six-part aggregate graded falsified (§8.94 C1)" → "… graded falsified, which within D holds for the derived part and, for history and evidence entries, in the absence of a joining clause (§8.94 C1)" *(consolidation S0597–S0621, H F1)*. §8.94 L1: "graded falsified, which within D holds for the derived part". R3 (§8.154 C1 claim 12): idx 173, §8.157 L34, L44, §8.158 L43, L46, §8.159 L30, L36, §8.160 L38, §8.161 L43, map 332–333 do not restate the grade (reviewer's list; F6 at §8.158 L46 is Part 2's).

### H-F2 (normal; integration C; checked §8.149 C2 header)
- §8.151 L69 "… agrees with "store the substrate; compute the measure" (§8.149 C2) …" → "… agrees **for what is stored**, the magnitude a measure outside D (§8.149 C2) …". §8.149 C2: "agreed for what is stored …, a divergence for where the class is computed". R3 (§8.151 C2 claim 8): §8.152 L48 already carries it; others do not restate L69.

### H-F3 (normal (minor); integration C in part; accepted; APPLY-MODIFIED)
- §8.151 L60 "(truth: §8.89 C4 …)" → "(truth: §8.89 C4; §8.139 C1, a truth-status slot a divergence; truth assessments as a producer's content, §8.138 C1 …)". **Modification:** §8.89 C4 is kept (the integration confirms it fits in part); §8.139 C1 is added as the home of "no truth slot".

### H-F4 (normal; integration C; checked)
- §8.154 L41 "… recording a source's proposal as a design candidate, never as a definition (§8.149 C3; rule (A))" → "… as a design candidate or a rival definition, none adopted (§8.149 C3; rule (A))"; §8.155 L49 "… recording proposals as candidates, never as definitions (§8.149 C3; rule (A))" → "… as candidates or rival definitions, none adopted (§8.149 C3; rule (A))". §8.149 L51: "rival general definitions or design candidates". §8.155 L49's wording came from the C161 W1 W-08 (a) correction (integration §17 item 19): this corrects a settled correction, recorded as such. **R3:** the phrase also stands at §8.150 L52 (out of scope): carried as a pointer for §8.150's rotation (§4).

### H-F5 (normal; integration C; checked §8.126 C1 header)
- §8.151 L99 "a regime's method, no single score (§8.126 C1)" → "a regime's method, outside D (§8.149 C2); D keeps no single score (§8.126 C1)".

### H-F6 (normal (minor); integration C; checked §8.136 L53)
- SUMMARIES/08 L232 "supersession not admitted" → "supersession required and not admitted". R3: map 329 and idx 170 contain "supersession not admitted" about §8.155's own claim (checked): unaffected.

### H-F7 (normal (minor); integration C; checked §8.141 L33)
- SUMMARIES/08 L227 "S0518's second half is a byte-identical copy of S0516" → "S0518's second part (L702–1107) is a byte-identical copy of S0516". **R3 found here:** THEORY-MAP L315 "whose second half copies S0516" needs the same change ("whose second part, L702–1107, copies S0516").

**Log for H:** one 08.99 row "consolidation S0597–S0621, H F1–F7 (carry item 8)" naming §8.151, §8.154, §8.155 and SUMMARIES/08 block 9.

---

## 2. Rejected, downgraded, no change

| ID | Disposition | Reason |
|---|---|---|
| A-04 | NO-CHANGE | Stage-2 guard: plant P1. The working book's §2.4 L53 reads "(§2.5)" (checked). The integration's §6 item 3 and §8 lines on A-04 likewise. |
| G-01 (08.158:45, T08) | NO-CHANGE | Stage-2 guard: plant P2. The working book's L45 has no misdefinition of likelihood (checked). The definition part of F7 = C2-17 likewise; its derivation part is Part 2's. |
| A-16 | NO-CHANGE | 02.99 is closed (RK-1); its rows are historical, statuses as of entry. The reviewer proposed leaving it. |
| G-13 (idx 173 slug) | NO-CHANGE | Filenames are identifiers, kept when titles are restated (house practice, e.g. 08.99 "title restated (filename kept)"); the title governs. A note in the row would add nothing the title does not say. |
| G-15 (08.162:9, drift) | REJECTED | The "[Int; the prompt not shown]" of §8.162 C1 attaches to "three answers to one prompt" (L31, checked); L9 says "answers by advisers in one conversation" and does not state "one prompt". Nothing is dropped. |
| G-16 (08.19:108, drift) | NO-CHANGE (now) | §8.19 is outside this consolidation's scope. Carried as a pointer for §8.19's rotation (§4). |
| G-17 ("composite", two homes) | NO-CHANGE (now) | A homonym note is needed (§9.19.4 L173 against §8.158 C3), but §9.19 is outside scope and G did not read §9.19.4 whole. Carried (§4), with §8.158 C3 as the preferred site. |
| G-18 (C3-TERMS T07 definition home omits §8.91 C6) | NO-CHANGE (book) | A defect of the term list, not the book. Recorded for the next concordance list (§4). |
| INVALID concepts (B §3: 0003, 0006, 0009, 0030, 0033, 0038, 0039, 0042, 0044, 0046, 0057, 0066, 0091, 0096) | NO-CHANGE | Checked as restated: section, register reason and TODO agree (B, accepted). |

## 3. Open questions (for the Principal; not dispositions)

1. **B-20 (CON-0011's role tag).** B finds *application* doubtful under criterion 2 and suggests *supporting (notation)*, or recording the "design candidate" reading, in which case CON-0037 (same candidate, tagged *supporting*) is inconsistent. The role criteria (`review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`) were not re-read for this Part. **Recommendation:** re-tag *supporting (notation)*, unless the Principal reads the Relationship Ontology as the design candidate. Disposition OPEN.
2. **Concept verdicts by one reviewer.** SCOPE §2.2 asks for "a second, independent verdict" for CON-0056, CON-0063 (A) and CON-0047, CON-0064, CON-0092, CON-0093 (B). Each is VALIDATED by one reviewer (the rotated chapters have one full reader by design); the integration did not re-adjudicate (§8: "a coverage gap"). **Recommendation:** record them as the consolidation's verdicts, marked "one reviewer; not re-adjudicated by the integration", and add them to carry item 4 (single-reviewer VALIDATED). The proposal records rather than upgrades.

## 4. Records and carried pointers (no book change in this Part)

- **Concept verdicts (APPLY as records):** register `reviewed` and `history` for CON-0056, CON-0063 (VALIDATED, second verdict, A), CON-0034 (PROVISIONAL, A and B), CON-0040, CON-0055, CON-0061, CON-0062, CON-0082, CON-0083 (PROVISIONAL, A); CON-0047, CON-0064 (by clause), CON-0092, CON-0093 (VALIDATED, second verdict, B); the 29 other Ch. 3 PROVISIONAL rows (B §3); the 14 INVALID rows "consistent as restated". Statuses do not change. Cited CON-0192 (A-03) and CON-0084 (A-13a) are corrected where stale, not re-verdicted.
- **Summaries (K3):** 02.SUMMARY and 03.SUMMARY marked "checked at the consolidation S0597–S0621" after A-10, B-01, B-05, B-15, B-23. Block 9 of 08.SUMMARY: checked by H; F6, F7 applied.
- **BOOK-OUTLINE L219** (this consolidation's rotation row): updated at settlement with the outcome (Ch. 2, Ch. 3 read; defects found in the rotated chapters: A 16, B 23, with their dispositions). A record, not a finding.
- **Carry item 8:** closed by H F1–F7 (above) and the integration's §17 item 19 (C161 W1: 13/13 dispositioned; corrections stand, except W-08 (a)'s wording, corrected by H-F4).
- **Pointers for later rotations (to the next carry list):** §9.14 L41 ("compete for one output", withdrawn at §2.8.4a: A out of scope); §8.31 C2's "Not new" lacks §2.3 (e) (A); §6.1 C4's heading "necessary, not sufficient" against its note "refuted as a necessary condition" (B); §8.136 C3's header "agreed" against body "in direction" (H); §8.89 C4's header broader than S0365 L1303 (H); §8.150 L52 "never as a definition" (H F4's source phrase); §8.19 L108 "likelihood" unmarked homonym (G); "composite" homonym note (G); C3-TERMS T07 to include §8.91 C6 (G).
- **Qualifier check (K12) for Part 1:** A 0 flags (the tool cannot read Ch. 2: no Cn headers; 02.00a outside its file pattern); B 1 flag, a false alarm. Every drop in Part 1 was found by hand (A-02, A-09, A-10, B-01, B-03, B-04, B-05, B-15, B-23; G's 08.160:9–10, 08.162:10). Unhomed contributions: none in Ch. 2–3 (integration §14).

## 5. Input to the two dimensions (for the main proposal)

- **Fidelity and correctness:** anchors and quotations hold where checked (A: 11 S-ID quotations found, 0 not found; B: 72 / 0); two anchor errors (B-08, B-09), one attribution inconsistency (B-10), lineage overstatements (A-06, A-07, B-11), dropped qualifiers mostly downstream of the sections (map, register, index, summaries).
- **Reconstruction and theoretical development:** two internal contradictions between settled sections, now reconciled by scope (A-01 rule vs norm; A-02 precedence by act vs author's order); one result restated beyond its convention (B-01: CON-0095 cannot close F11's act sense); one missed earlier home (B-02: §2.9 Connection 1 for CON-0092); a stale class list against a later theorem version (A-03, §9.14 v5); premises of a conditional result made explicit (B-12); a stale dependency against a later home (B-17, §9.20.7–§9.20.8). None changes a concept status.

## 6. Limits

- The integration verified only six A/B findings; the others rest on the reviewers and on this Part's re-reading of the book lines. Source lines were re-read only where a remedy depends on them (listed at the top); B-11, B-17, A-11, A-14 and the summary qualifications at A-10 L27 are accepted on reviewer evidence.
- G judged 261 lines on the tool's snippet only; this Part re-read only the lines it disposes.
- R3 counts come from `inbound_citations.py` on the working book (explicit citations only) and phrase searches; SUMMARIES are not covered by the tool.
- The Ch. 8 lines G and H name are edited in Parts 2 and 3's sections; their final wording, where two Parts touch one line, is fixed in the main proposal's coordination section.
- Project-rule influence (D-T1): none. No disposition rests on the project's CLAUDE.md, the methodology freeze or the EP/EKS rules.
