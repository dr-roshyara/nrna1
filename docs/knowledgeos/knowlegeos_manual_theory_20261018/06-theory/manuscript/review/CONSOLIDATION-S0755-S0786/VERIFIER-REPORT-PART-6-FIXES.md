S0755–S0786 PART 6 FIX-ROUND VERIFIER REPORT

**Starting context.** I am a fresh session, a verifier by process independence only. I am not the editor, an author of any wording judged, a reader or the integration reviewer, and I verified no other Part. My starting context was the commission, the system and project instruction files shown to me, and nothing else. I used no project rule to judge any row. I opened no corpus file and no file under `00-access/`. I ran no git command.

**State check.** One `sha256sum` command (naming 11 files by full literal path) and a second (naming the other 35). Every hash equals the commission's table: 46 of 46, including the diff file (0e8504d8…), STAGE2-PART-6.md (065cd4c0…) and the three change logs. No stop.

**Limits you must read first (see the Reading statement).**
- I did not open every row's claim whole. For each row I read its line before and after in the diff, with three lines of context.
- I opened claim bodies or blocks only at §8.37 L34–54 and L94–101, §8.42 L36–53, §8.130 L86–91, §8.145 L1–12, §8.138 L54–57, and the A1 lines of §8.146 (by search).
- I did not run `line_ref_check.py`.
- I therefore do not end with "read everything listed".
- My judgements stand on the lines as the diff shows them, the homes §1.6 and §9.12 L59, and the mechanical identity check below.

**Mechanical identity check** (my own script over the diff and the rerun list, outside the repository). The same script on the diff file's "−" and "+" lines also yields the checks below.
- All 91 edits (P6-51–P6-146 minus the 5 non-edits) carry an annotation `*(consolidation S0755–S0786, P6-nn: was "…")*`.
- Each row's "Intended" string occurs in the changed line and is followed at once by its annotation.
- Each row's "Now" string occurs in the old ("−") line.
- Each annotation's "was" words are an exact substring of the old line.
- For 82 changed lines, replacing the "Intended" string by the "Now" string and deleting the annotations gives the old line again, modulo whitespace. Nothing else on those lines changed. 82 lines carry the 91 edits.
- 86 lines changed in all. The other four are the F5/F6/F7 sites (P6-03, P6-05, P6-07, P6-49). P6-07 and P6-49 differ from their old lines only in the dropped inner asterisks, as F7 gives.
- Limit: this checks strings. It is not a fidelity judgement.

**Legend for the table**
- S = the search I ran for counter-evidence. It has three parts: (a) the mechanical identity check; (b) a read of the line and its hunk for other "A1", "standing" or reading words on the same line, none changed; (c) the homes §1.6 and §9.12 L59, plus the sibling lines in the diff that use the same wording. Not exhaustive.
- Reading rule applied: A1-recognized is the default, including "breaks", "against" and "contradicts" (decision 15:09:06Z). A1-as-form is for what D's record shows. A1-de-jure only where a norm is weighed against another norm or an "ought" is stated. By that rule no row needs A1-de-jure.
- L = layout note (see "Layout pattern" below). The "was" words are exact and the meaning is intact, but they carry inner asterisks.

## Sites table

| Row | Reading named | Claim read (line, via diff) | Judgement | Phrase | Counter-evidence | Reason / fix |
|---|---|---|---|---|---|---|
| P6-51 | recognized | BOOK-OUTLINE L151, the row for §8.6 C6 | faithful | "an instance of A1-recognized" | S | §8.6 C6's own Ded reads "from A1-recognized"; kernel-candidate mark kept |
| P6-52 | recognized | 08.SUMMARY L280, §8.145 C1 line | faithful | "agreed with A1-recognized … for standing" | S | "for standing" and "(DB-1)" kept; label only |
| P6-53 | recognized | summary L282, §8.145 C3 line | faithful | "a status ladder by recorded acts, agreed with A1-recognized" | S | "no grant named, so in part against Q1's authorization" kept |
| P6-54 | recognized | summary L284, §8.146 C1 line | faithful | "The act rule agreed with A1-recognized" | S | qualifiers kept |
| P6-55 | recognized | summary L284 | faithful | "read as strict a condition CE*'s sufficiency lacks, consistent with A1-recognized" | S, L | the strictness condition kept |
| P6-56 | recognized | index row 8.134 (L149), C1 text | faithful | "re-evaluation with no act (A1-recognized" | S | a ground cited for a verdict; default |
| P6-57 | recognized | same index row, C2 text | faithful | "a preference among sources of knowledge, against A1-recognized for standing" | S | "against" is covered by the 15:09:06Z decision; "for standing" kept |
| P6-58 | recognized | same row, C3 text | faithful | "divergence if so read (A1-recognized" | S | conditional kept |
| P6-59 | recognized | index row 8.145 (L160) | faithful | "agreed with A1-recognized" | S | label only |
| P6-60 | recognized | §8.6 C6 header (L80) | faithful | "an instance of A1-recognized" | S | body Ded already reads A1-recognized (§1.6) |
| P6-61 | as-form | §8.106 L93, S0405 epistemology item | **faithful in part** | "within D every standing change is labelled by a recorded act (A1-as-form)", for "within D standing reads only recorded acts" | S; §1.6 A1-as-form ("every standing change in the record is labelled"); §9.12 L59, L64 | The old words say what the evaluator reads (acts only, so reliability is "Q4's open input" on the same line). The new words say how changes are labelled. This is a different proposition, not a label. As-form is defensible for a line about D's record. The contrast the line draws, acts and not reliability, is no longer stated. Optional F1 keeps the old words and names the reading |
| P6-62 | recognized | §8.117 .1 item 1 (L41) | faithful | "In the book, recognized standing comes from an authorized act (A1-recognized)" | S | "and presupposes neither support nor truth" kept; the "was" gives the old words exactly. The flag on L41 is carried (see Dispositions) |
| P6-63 | recognized | §8.120 L56 | faithful | "(§8.40 C3; A1-recognized" | S, L | "kernel records authority and does not decide it" kept |
| P6-64 | recognized | §8.123 L77 | faithful | "(§8.40 C3; A1-recognized" | S | "against the book's rule" kept |
| P6-65 | recognized | §8.126 L61 | faithful | "agrees with A1-recognized (an authorised body's act)" | S | agreement kept |
| P6-66 | recognized | §8.127 L74 | faithful | "which is A1-recognized *(…)*'s separation" | S, L | the annotation splits "A1" from "'s separation", so it reads awkwardly. Meaning kept. The "was" words carry a stray ")*". Optional F3 |
| P6-67 | recognized | §8.127 L85 | faithful | "if it is, it agrees with A1-recognized" | S | conditional kept |
| P6-68 | recognized | §8.128 L83 header bullet | faithful | "agreement through Q1 and A1-recognized" | S, L | the "was" words carry "**" inside a bold span. Rendering breaks. Optional F4 |
| P6-69 | recognized | §8.128 L83 | faithful | "not from recency (Q1; A1-recognized" | S | the line states A1's content; label only is acceptable |
| P6-70 | recognized | §8.128 L102 | faithful | "under A1-recognized they confer nothing" | S, L | "divergence if the labels are read as conferring standing" kept. "was" carries "**" and an inner "*(…)*". Optional F5 |
| P6-71 | recognized | §8.128 L108 | faithful | "agrees with A1-recognized where governance's decision is a recorded act" | S | condition kept |
| P6-72 | recognized | §8.129 L78 | faithful | "only an authorised act changes recognized standing (A1-recognized)" | S | "if it changes standing, *divergence*" kept |
| P6-73 | recognized | §8.129 L126 | faithful | "*agreement* with A1-recognized" | S, L | conditional "if it is" kept |
| P6-74 | recognized | §8.129 L131 | faithful | "under A1-recognized it confers nothing" | S | |
| P6-75 | recognized | §8.130 L63 | faithful | "a decision has recognized standing only as a recorded, authorised act (A1-recognized)" | S | "and evidence never has standing (§8.06 C6)" kept |
| P6-76 | recognized | §8.130 L80 | faithful | "agree with A1-recognized" | S | "for standing" scope kept |
| P6-77 | recognized | §8.130 L81 | faithful | "corresponds to recognized standing only by an act (A1-recognized)" | S | |
| P6-78 | recognized | §8.130 L84 | faithful | "agrees with A1-recognized where governance's act is recorded" | S | |
| P6-79 | recognized | §8.130 L86 | faithful | "*divergence if it confers standing* (A1-recognized" | S, L | conditional kept |
| P6-80 | recognized | §8.130 L87 | faithful | "*agreement with A1-recognized … if the decision is a recorded act*" | S, L | the italic span is cut by the nested annotation. Meaning kept |
| P6-81 | recognized | §8.130 L88 | faithful | "*confers nothing* (A1-recognized" | S, L | |
| P6-82 | non-edit | §8.130 L89 | **supported** | "a selection among mechanisms that confers no standing is outside D" | S: the line has no "A1" (read in the diff) | no A1 reading to attach |
| P6-83 | recognized | §8.130 L90 | faithful | "agrees with A1-recognized if the decision is a recorded act" | S | |
| P6-84 | recognized | §8.130 L91 | faithful | "*divergence if it confers standing* (A1-recognized" | S, L | |
| P6-85 | recognized | §8.130 L95 | faithful | "*agreement with A1-recognized … if adoption is a recorded act*" | S, L | |
| P6-86 | recognized | §8.134 L48, home-list cell of the C2 row | faithful | "§8.33 C3; A1-recognized; §8.120 C1" | S | this cell is a bare citation list. The sibling rows L47 and L49 keep bare "A1", so the table is mixed. The row is on the list. Not a fidelity defect |
| P6-87 | recognized | §8.134 L48, relation cell | faithful | "sources of knowledge with a preference order, against A1-recognized for standing" | S | "for standing, no counterpart for the class" kept |
| P6-88 | recognized | §8.134 C2 header (L83) | faithful | "against A1-recognized for standing" | S | all of C2's qualifiers kept |
| P6-89 | recognized | §8.134 L99, bullet | faithful | "against A1-recognized for standing; no counterpart for the class" | S, L | "was" carries "**" opened and never closed. Optional F6. The quotation of §8.37 L99 on the same line is carried with P6-90 |
| P6-90 | non-edit | §8.134 L99, the quotation | **supported** | "for standing it does not (A1)" (§8.37 L99) | I read §8.37 L99: the words are there ("*Ded:* for standing it does not (A1)") | a quotation changes only with its source. The carry list names it |
| P6-91 | non-edit | §8.138 L56 | **supported** | "an assessment as 'an act performed under a regime' … against A1's act" | read in full: "A1's act" and "A1's sense" name the act; no standing claim | same under every reading |
| P6-92 | recognized | §8.141 C3 header (L113) | faithful | "agreed in direction with A1-recognized" | S, L | "in direction" kept. "was" carries "**C3." inside the bold header, so the bold span breaks. Optional F7 |
| P6-93 | recognized | §8.142 L96 | faithful | "met by the generic clauses and A1-recognized" | S | "*Agreement in direction.*" kept |
| P6-94 | recognized | §8.143 L70 | faithful | "by fixed rules (A1-recognized)" | S, L | §9.12 L59 "CE evaluates A1-recognized from the record" fits |
| P6-95 | recognized | §8.145 L58, home-table row C3 | faithful | "agreed with A1-recognized, no grant named (in part against Q1's authorization)" | S | the flag on this row is carried (see Dispositions) |
| P6-96 | recognized | §8.145 C1 header (L70) | faithful | "agreed with A1-recognized for standing" | S | |
| P6-97 | recognized | §8.145 C3 header (L104) | faithful | "a status ladder by recorded acts, agreed with A1-recognized" | S | |
| P6-98 | recognized | §8.145 L112 | faithful | "*(agreement with A1-recognized" | S, L | "was" carries "**" and a nested "*(…)*". Optional F8 |
| P6-99 | recognized | §8.145 L112 | faithful | "agrees with A1-recognized, which requires a recorded act (§1.6; §9.12 L59)" | S | matches §9.12 L59 |
| P6-100 | recognized | §8.145 L112 | faithful | "*Agreed with A1-recognized; in part against Q1.*" | S, L | |
| P6-101 | recognized | §8.146 C1 header (L36) | faithful | "consistent with A1-recognized" | S | |
| P6-102 | recognized | §8.146 L37 | faithful | "mapped at §8.145 C3 (A1-recognized" | S, L | |
| P6-103 | recognized | §8.146 L39 | faithful | "a divergence from CE*'s sufficiency, not from A1-recognized, which is a necessity rule (§9.12 L59)" | S, L | §9.12 L59 supports the necessity reading |
| P6-104 | recognized | §8.146 C2 header (L42) | faithful | "agreed with A1-recognized and §8.120 C1" | S | |
| P6-105 | recognized | §8.154 L41 | faithful | quoted: "a status ladder by recorded acts, agreed with A1-recognized" | S, L | the quotation now matches §8.145 C3's new header, so it is better than before |
| P6-106 | recognized | §8.154 L41 | faithful | "*As §8.145 C3: agreed with A1-recognized, in part against Q1's authorization" | S, L | |
| P6-107 | recognized | §8.178 L39 | faithful | "a preference order against A1-recognized for standing" | S, L | "In part" kept |
| P6-108 | recognized | §8.36 C1 header (L38) | faithful | "Ded against A1-recognized and ARCH-INV-1" | S | |
| P6-109 | recognized | §8.37 C1 header (L37) | faithful | "Ded against A1-recognized" | S | |
| P6-110 | non-edit | §8.37 L42 | **supported** | "breaks A1-recognized, only an act confers recognized standing" | read in the file: already A1-recognized (Part 5, P5-05) | |
| P6-111 | recognized | §8.37 L129 | faithful | "it keeps A1-recognized" | S | "is a choice for the Principal" kept |
| P6-112 | recognized | §8.38 C1 header (L38) | faithful | "Ded against A1-recognized" | S | |
| P6-113 | recognized | §8.38 L55 | faithful | "keeps A1-recognized" | S | |
| P6-114 | recognized | §8.38 C8 header (L130) | faithful | "Ded against A1-recognized" | S | |
| P6-115 | recognized | §8.38 L155 | faithful | "keeps A1-recognized" | S | |
| P6-116 | recognized | §8.40 C3 header (L59) | faithful | "Ded against A1-recognized and the roles law" | S | |
| P6-117 | recognized | §8.40 L63 | faithful | "the conclusion rests on A1-recognized and the roles law" | S | consistent with the preceding bullet "Only an act confers recognized standing (A1-recognized)" |
| P6-118 | recognized | §8.42 C2 header (L47) | faithful | "Ded against A1-recognized" | S | |
| P6-119 | non-edit | §8.42 L50 | **supported** | "breaks A1-recognized, only an act confers recognized standing (§1.6)" | read in the file: already A1-recognized (Part 5, P5-07) | |
| P6-120 | recognized | §8.42 L51 | faithful | "keeps A1-recognized" | S, L | "was" carries "**". Optional F9 |
| P6-121 | recognized | §8.42 L72 | faithful | "a freeze stated in prose binds no later act (A1-recognized" | S | prose is not an act, so it carries no recognized standing change; not a norm weighed against a norm |
| P6-122 | recognized | §8.42 L77 | faithful | "*Agreement* with A1-recognized, §1.13 and ARCH-INV-1's estate form" | S, L | |
| P6-123 | recognized | §8.43 C3 header (L58) | faithful | "Ded against A1-recognized and decision C1" | S | |
| P6-124 | recognized | §8.43 L63 | faithful | "Then A1-recognized is kept" | S | |
| P6-125 | recognized | §8.44 C3 header (L59) | faithful | "Ded against A1-recognized and S0241 Art 1.3, Art 3.2" | S | |
| P6-126 | recognized | §8.45 C3 header (L52) | faithful | "Ded against A1-recognized, per axis" | S | |
| P6-127 | recognized | §8.47 L61 | faithful | "reading (i) of §8.42 C2, against A1-recognized" | S | matches §8.42 C2 (i) |
| P6-128 | recognized | §8.48 L77 | faithful | "recognized standing is who acted (A1-recognized;" | S | the annotation sits before "§8.46 C4)" and reads awkwardly |
| P6-129 | recognized | §8.49 C1 header (L32) | faithful | "Int against A1-recognized, promise (b)" | S | |
| P6-130 | recognized | §8.49 L36 | faithful | "against A1-recognized, only a recorded act of a holder of a grant changes recognized standing" | S | next bullet (ii) "agrees with A1" is bare; carried |
| P6-131 | recognized | §8.49 L50 | faithful | "(ii) no weight for standing: against A1-recognized" | S | |
| P6-132 | recognized | §8.50 C1 header (L34) | faithful | "Int against A1-recognized" | S | |
| P6-133 | recognized | §8.52 L58 | faithful | "(b) as **standing**: against A1-recognized and (c2)" | S, L | "was" carries "**" and "*(…)*". Optional F10 |
| P6-134 | recognized | §8.63 L80 | faithful | "A guard on adoption "keeps A1-recognized"" | S | |
| P6-135 | recognized | §8.63 C4 header (L108) | faithful | "Int against A1-recognized" | S | |
| P6-136 | recognized | §8.63 L175 | faithful | "a guard keeps A1-recognized" | S | |
| P6-137 | recognized | §8.64 C4 header (L139) | faithful | "Int against A1-recognized" | S | |
| P6-138 | recognized | §8.64 L152 | faithful | "which is against A1-recognized" | S | |
| P6-139 | recognized | §8.65 C3 header (L113) | faithful | "Int against A1-recognized" | S | |
| P6-140 | recognized | §8.65 L120 | faithful | "while under A1-recognized standing needs a recorded act" | S | |
| P6-141 | recognized | §8.65 L120 | faithful | "Under the first it is against A1-recognized" | S | |
| P6-142 | recognized | §8.84 L21 | faithful | "a change of standing with no act, against A1-recognized" | S, L | "was" carries "**". Optional F11 |
| P6-143 | recognized | §3.9 L130 | faithful | "This contradicts A1-recognized." | S | pattern added by the Professor; the 15:09:06Z decision covers it. The lead-in says "A1 (either reading, Ch. 1 §1.6…)" and reading 1 says "consistent with A1". The narrowing is inside the decided shape |
| P6-144 | recognized | index L53, row 8.37 | faithful | "(value function breaks A1-recognized;" | S | consistent with §8.37 L42 and §8.42 C2 (i) |
| P6-145 | recognized | §8.38 L54 | faithful | "(standing computed from reliability): breaks A1-recognized;" | S | |
| P6-146 | recognized | §8.44 L63 | faithful | "Then it breaks A1-recognized and S0241 Art 3.2" | S | |

**Rows where "standing" became "recognized standing"** (P6-62, P6-72, P6-75, P6-77, P6-128, P6-130): the line still says what its claim says. Other qualifications, scope, conditions and modals are kept; this follows from the whole-line identity check.

**Rows that needed another reading by the rule:** none. P6-61 is the only row where I question the wording. The wording of P6-61 changes what the line says. The reading named for it is within the decided rule. I did not find a row that, by the rule, needs A1-de-jure.

**Non-edits.** All five are right. P6-82 (no A1 on the line), P6-90 (quotation of §8.37 L99), P6-91 (names the act only), P6-110 and P6-119 (already A1-recognized).

## F5, F6, F7 and the record's §7

- **F5 (P6-05, §8.105 L43):** applied as the report gives it. The old string is replaced by "In S0399 evidence defeats; in D every standing change is labelled by a recorded act (A1-as-form)." The annotation carries the old words exactly. The surrounding line is intact (diff L117). The line reads correctly.
- **F6 (P6-03, index L120):** applied as given: "defeat by evidence not in D, in D every standing change is labelled by a recorded act (C2; A1-as-form)", with its annotation (diff L73). Reads correctly.
- **F7, both sites:** applied.
  - §8.106 L96: `was "disagree for D on change: standing changes only at recorded acts."`
  - §9.09 L57: `was "Ded (from A1): only an act confers standing (§1.6), and an assessment is not an act."`
  - Both have the inner asterisks dropped. The edited text is unchanged. The change-log rows record F7 (08.99 L521 and 09.99 L232).
- **Record §7**
  - States the narrower de jure ground (§7.1: only lines that weigh A1 as a norm against another norm, or say what ought to be; "breaks" and "violates" keep A1-recognized; P6-01 and P6-02 stand). I cannot check P6-01/02 themselves.
  - Corrects the cite "entry 52a" to Rulebook §4 L159 for a change log's "before" text, plus a hand check of the "after" cells (§7.2). Rulebook L159 reads "a change log's "before" text is not a copy".
  - States its deviations (§7.3) and its carry list (§7.6 and §7.3 item 4).
  - The counts are right as far as I can show them: 91 replacements on 82 lines (my script); 95 in all (91 + F5, F6 and 2 × F7).
  - I did not check the statement that entry 52a is a METHOD-VERSIONS entry.

## Dispositions table

| Item | Verdict | Phrase | Reason |
|---|---|---|---|
| 18 flags on 08.99 L521 (C1, C2, C3 of §§8.106 to 8.178) | supported | "a change log's "before" text is not a copy" (Rulebook §4 L159) | I reran `claim_copies_check.py` on the 38 sections: 1055 flags, as the record says, exit 1. The flags on changed lines are 21: 18 at change-log L521, 3 elsewhere. The "after" cell of L521 (diff L824) names the readings applied and quotes only "in D every standing change is labelled by a recorded act" from §8.105/index; none of the flagged claims' verdicts is restated |
| §8.117 .1 L41, C1 "in part" (carried) | supported | "In the book, recognized standing comes from an authorized act" | the old line (diff "−") already lacked "in part"; the edit changed only the label |
| §8.134 L48, C3 "in direction" (carried) | supported | the C2 row's text | the old line lacked it as well; the flag is lexical overlap |
| §8.145 L58, C1 "only" (carried) | supported | "agreed with A1-recognized, no grant named" | the old line lacked it as well |
| Change-log "after" cells, 03.99 L9, 08.99 L521, 09.99 L232 (read whole in the diff) | supported | "This contradicts A1-recognized."; "the Part 6 verifier's F7, layout" | none restates a flagged claim's verdict. §3.9 has no qualified claim (the tool says "none") |
| The five non-edits | supported | see the table | |
| §7.2 cite correction | supported | "Rulebook §4 L159" | the text of L159 says it |
| Tool findings carried: §8.42 L38 "§4.4" | supported as not Part 6's | "S0239 §4.4:" | the string is the name of a source's own section, so the reference tool finds nothing to resolve. §3.9 L118 not read (corpus) |

**Carry list:** the record lists the verdict-shaped bare "A1" remainder, §1.13 L48, §8.37 L99 with P6-90, the quotation at §3.9 L118 and "§4.4" at §8.42 L38 (§7.3 item 4 and §7.6). All five are covered.

## R3

I ran `inbound_citations.py --root` on the 21 claims whose header changed. The result is 328 claim-citing lines, 0 concept-citing lines and 1302 section-only lines, as the record says.

- I read for lines that restate the changed header wording with a bare "A1" and carry no disposition.
- One line: §8.145 L4 (the front-matter list, the line "institutional facts depending on recognised rules, agreed in direction with A1, "authorized knowledge" in form with standing"). It restates §8.141 C3's header, which now reads "agreed in direction with A1-recognized". Disposition: R3 line with no disposition. It is the verdict shape, so I put it under promotion candidates.
- Another: §8.146 L57 ("consistent with A1"), which restates C1's header, now "consistent with A1-recognized". It sits in 8.146.4 (open questions), which is neither a home nor a copy.
- No other citing line restates a header with a bare "A1" in the 200-character window the tool prints. The lines are truncated, so that is not exhaustive.
- Index rows and summary lines that restate the changed headers carry the new label in the lines I read.

## Promotion candidates (bare "A1" with a reading needed; not fixed)

- §8.145 L4: "agreed in direction with A1" (restates §8.141 C3).
- §8.146 L57: "consistent with A1".
- §8.146 L38 ("A1 needs a recorded act") and L44 ("agrees with A1:") beside the edited C1/C2 headers.
- §8.37 L43: "so A1 holds", beside L42 and L129 (P6-110, P6-111), which carry A1-recognized.
- §8.49, the bullet after L36: "(ii) … then the text agrees with A1", beside P6-130.
- §8.43, C5 line: "*Agreement* with A1, §1.13 and decision C1", beside P6-122, which carries A1-recognized.
- §8.63 L118: "Under A1 its standing needs an act".
- §8.66 L55: "which comes from a recorded act (A1)".
- §8.134 L183: "it is §8.40 C3 and A1". This is a citation, not a verdict.
- The carry list already names the verdict-shaped bare "A1" remainder in general. These lines are what I met, not all of them.

## Layout pattern (observation, normal severity, optional fixes)

- 24 "was" annotations carry inner asterisks: P6-55, 63, 66, 68, 70, 73, 79, 80, 81, 84, 85, 89, 92, 94, 98, 100, 102, 103, 106, 107, 120, 122, 133, 142.
- Nine carry "**" (P6-63, 68, 70, 89, 92, 98, 120, 133, 142). P6-66 carries a stray ")*" and P6-63, 70 and 133 also carry ")*".
- F7 removed exactly this from P6-07 and P6-49. The new rows have the same fault.
- The words are exact. This is not a fidelity failure. It can break the bold and italic spans (P6-68, 89, 92 in a bold header).
- I give fixes for the ten worst sites (F2–F11). The other 14 have only inner "*" pairs; same cure, not given.
- Each F2–F11 shortens only the "was" words, so no line reference or quotation is added.

## Exact fixes

All paths under `06-theory/manuscript/chapter_08/`.

**F1 (optional).** `08.106-two-book-extractions-and-an-integration-kernel-candidates-without-the-act-that-confers-standing.md` (L93)
- Old: `within D every standing change is labelled by a recorded act (A1-as-form) *(consolidation S0755–S0786, P6-61: was "within D standing reads only recorded acts")*`
- New: `within D standing reads only recorded acts (A1-recognized, §9.12 L59) *(consolidation S0755–S0786, P6-61: was "within D standing reads only recorded acts")*`
- The line cited, §9.12 L59, holds "CE evaluates A1-recognized from the record". This choice rests on the question whether the line is about the evaluator or the record; the Principal's rule should decide it.

**F2 (optional, layout).** `08.120-a-verdict-is-not-a-decision-evidence-as-a-status-an-observation-acquires-and-absence-kept-from-non-existence.md` (L56)
- Old: `*(consolidation S0755–S0786, P6-63: was "  - **Values: the content of an authorised act** *(re-homed at review, W-06)*. The kernel records authority and does not decide it (§8.40 C3; A1")*`
- New: `*(consolidation S0755–S0786, P6-63: was "The kernel records authority and does not decide it (§8.40 C3; A1")*`

**F3 (optional, layout).** `08.127-authoritative-observed-inferred-kept-apart-agreed-smoothing-as-a-past-valid-time-at-a-later-cut-and-an-inference-ladder-that-accepts-without-an-act.md` (L74)
- Old: `*(consolidation S0755–S0786, P6-66: was "W-07)*. S0467's chain (L1363–1371) keeps a candidate apart from knowledge, which is A1")*`
- New: `*(consolidation S0755–S0786, P6-66: was "which is A1")*`

**F4 (optional, layout).** `08.128-a-kernel-that-answers-before-inference-agreed-in-form-the-grant-as-authority-agreed-and-assessment-kept-apart-from-construction-and-decision.md` (L83)
- Old: `*(consolidation S0755–S0786, P6-68: was "  - **No "latest therefore authoritative": agreement through Q1 and A1")*`
- New: `*(consolidation S0755–S0786, P6-68: was "agreement through Q1 and A1")*`

**F5 (optional, layout).** same file as F4 (L102)
- Old: `*(consolidation S0755–S0786, P6-70: was "  - **Status labels and a selection with no act** *(added at review, W-02)*. S0469's "KnowledgeOS fact", "ADOPT" and "methodological knowledge" (L1224, L1304, L1373, L1486, L1608, L2351) are assigned by the adviser with no act; under A1")*`
- New: `*(consolidation S0755–S0786, P6-70: was "are assigned by the adviser with no act; under A1")*`

**F6 (optional, layout).** `08.134-knowledge-as-a-time-indexed-state-agreed-in-form-content-kept-from-authority-agreed-and-a-system-that-represents-its-own-boundary-agreed-in-direction-with-u.md` (L99)
- Old: `*(consolidation S0755–S0786, P6-89: was "  - **Sources of knowledge with a preference order: against A1")*`
- New: `*(consolidation S0755–S0786, P6-89: was "against A1")*`

**F7 (optional, layout).** `08.141-absence-states-and-information-measures-against-the-record-the-kernel-is-not-knowledge-agreed-in-direction-and-a-duplicate-counted-once.md` (L113)
- Old: `*(consolidation S0755–S0786, P6-92: was "**C3. Institutional facts depending on recognised rules, agreed in direction with A1")*`
- New: `*(consolidation S0755–S0786, P6-92: was "agreed in direction with A1")*`

**F8 (optional, layout).** `08.145-status-functions-against-acts-under-grants-constitutive-speech-agreed-with-c1-constitute-knowledge-as-capacity-with-no-counterpart-and-a-corpus-that-records-no-links.md` (L112)
- Old: `*(consolidation S0755–S0786, P6-98: was "acts** *(agreement with A1")*`
- New: `*(consolidation S0755–S0786, P6-98: was "agreement with A1")*`

**F9 (optional, layout).** `08.42-eleven-negations-have-no-floor-and-a-verification-law-would-make-justification-a-condition-of-standing.md` (L51)
- Old: `*(consolidation S0755–S0786, P6-120: was "  - **(ii) a guard on adoption** (an adoption is refused unless it cites a justification path): keeps A1")*`
- New: `*(consolidation S0755–S0786, P6-120: was "a justification path): keeps A1")*`

**F10 (optional, layout).** `08.52-zero-as-self-limitation-six-families-from-one-lineage-and-a-gate-passed-by-the-producers-sentence.md` (L58)
- Old: `*(consolidation S0755–S0786, P6-133: was "the kernel's class; consolidation S0503–S0527, C-02)*; (b) as **standing**: against A1")*`
- New: `*(consolidation S0755–S0786, P6-133: was "(b) as standing: against A1")*`

**F11 (optional, layout).** `08.84-a-second-adviser-takes-the-first-advisers-sentence-as-the-users-and-weighs-evidence-by-number.md` (L21)
- Old: `*(consolidation S0755–S0786, P6-142: was "outweighs the other's by half again, and it multiplies evidence weight by 1.2 when the author is in an authority register.** The first is a change of standing with no act, against A1")*`
- New: `*(consolidation S0755–S0786, P6-142: was "a change of standing with no act, against A1")*`

## The gate and the commit

- The record (§7 header and §7.6) states that the gate was committed RED at `4422f6561` on base `7ae51926d` and passed G0–G8 on the working tree before the commit.
- The commission says it passed at `4422f6561`, corrected at `dbf11c926`.
- The record does not mention the correction `dbf11c926`. It says the gate's output at HEAD is "in my report to the GE", not in the record.
- I cannot see the gate or its output. I state only that the record's statement matches the commission's, without the correction.

## Summary

- Rows judged: 96 (91 edits, 5 non-edits).
- Edits: 90 faithful, 1 faithful in part (P6-61), 0 not faithful.
- Non-edits: 5 supported.
- Dispositions: all supported (18 change-log flags, 3 carried flags, the cite correction, the carried tool findings, the three change-log "after" cells); 0 not supported.
- Optional layout fixes: F2–F11 for 10 sites; F1 optional for P6-61.
- R3: two restating lines found with no disposition (§8.145 L4, §8.146 L57), both bare "A1".
- F5, F6, F7 applied as given.
- My judgements rest on the limits stated at the top. A reader who needs the claim bodies read whole for every row should treat this as incomplete.

## Reading statement

- **Commission:** read whole.
- **Rulebook v1.7:** I read L151–210 only (§4 whole, including L159, and §6 through §6.5). Not read: the rest of the rulebook.
- **REVIEWER-INSTRUCTIONS.md:** read whole.
- **STAGE2-PART-6-RERUN-LIST.md:** read whole.
- **STAGE2-PART-6.md:** L157 to the end, read whole.
- **SETTLEMENT-DIFF-PART-6-FIXES.txt:** read whole, 846 lines, in pages with the Read tool. I also parsed it with my own script.
- **VERIFIER-REPORT-PART-6.md:** L127–171 only ("Exact fixes" to the reading statement).
- **VERIFIER-SUPPLEMENT-PART-6.md:** L83–130 ("(b)" to the end).
- **01.06-nothing-but-an-act-confers.md:** read whole.
- **09.12-evaluator-inputs.md:** L55–64.
- **Each row's line and claim:** each row's changed line read in the diff with its hunk context (all 96 rows). Claim bodies opened whole: none. Passages read in the files: §8.37 L34–54 and L94–101; §8.42 L36–53; §8.130 L86–91; §8.145 L1–12; §8.138 L54–57; grep of the A1 lines of §8.146. I did not search `08.00-index.md` for each claim.
- **The change-log rows (03.99 L9, 08.99 L521, 09.99 L232):** read whole as lines in the diff. I did not open the three files.
- **Tools:** `claim_copies_check.py` run on all 38 touched sections (output in my scratchpad). `inbound_citations.py --root` run on the 21 claims. `line_ref_check.py` not run, since the fix round adds no line reference.
- **sha256:** all 46 files of the State table checked.
- I do not end this statement with the words "read everything listed", because I did not.

## Your own deviations (mine)

- My first Bash command began with `cd /tmp`, a `cd`.
- Later commands began with `cd` into my scratchpad, five times.
- One command contained an empty shell-variable assignment (`R=;`).
- I used pipes with `head`, `cut`, `awk`, `sort` and `sed`.
- I used `grep -E` (a regex) on allowed files and on my own scratch output, not only fixed strings. It was a content search, not a filename search.
- I ran my own Python scripts from the scratchpad (`chk.py`, `chk2.py`, and inline `python3 -` scripts). They read the diff file and the rerun list, and wrote only to the scratchpad.
- I made a scratch folder with `mkdir -p`.
- I opened no file outside the list. The §8.138 file was found through `grep -F` on `08.00-index.md`.
- No git command. Nothing in the repository was edited.

## Files opened and commands run

**Opened with the Read tool**
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/CONSOLIDATION-S0755-S0786/VERIFIER-COMMISSION-PART-6-FIXES.md`
- `…/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-6-RERUN-LIST.md`
- `…/review/CONSOLIDATION-S0755-S0786/STAGE2-PART-6.md` (L157 on)
- `…/review/CONSOLIDATION-S0755-S0786/SETTLEMENT-DIFF-PART-6-FIXES.txt` (five pages)
- `…/03-methodology/REVIEWER-INSTRUCTIONS.md`
- `…/03-methodology/RULEBOOK-v1.7.md` (L151–210)
- `…/review/CONSOLIDATION-S0755-S0786/VERIFIER-REPORT-PART-6.md` (L127–171)
- `…/review/CONSOLIDATION-S0755-S0786/VERIFIER-SUPPLEMENT-PART-6.md` (L83–130)
- `…/chapter_01/01.06-nothing-but-an-act-confers.md`
- `…/chapter_09/09.12-evaluator-inputs.md` (L55–64)
- `…/chapter_08/08.130-…-outside-d.md` (L86–91)
- `…/chapter_08/08.37-…-returns-to-the-kernel.md` (L34–54, L94–101)
- `…/chapter_08/08.138-evaluations-relative-to-a-context-…-books-map.md` (L54–57)
- `…/chapter_08/08.42-…-condition-of-standing.md` (L36–53)
- `…/chapter_08/08.145-…-records-no-links.md` (L1–12)

**Commands**
- `sha256sum` on 11 files, then on 35 files (all by full literal path).
- `wc -l` on the diff, REVIEWER-INSTRUCTIONS and the rulebook.
- `grep -n -F "Exact fixes"` on the Part 6 report, and `grep -n -F "(b)"` on the supplement.
- `wc -l` on both.
- `python3 -I …/tmp/tools/claim_copies_check.py --root … --section …` for the 38 sections, to the scratchpad.
- `python3 -I …/tmp/tools/inbound_citations.py --root …` for the 21 claims, to the scratchpad.
- The `--help` text of the three tools.
- `grep -n -F "| 8.138 |"` on `08.00-index.md`.
- `grep` searches in my scratch outputs (`copies.md`, `inbound.md`).
- `grep -n -E` on `08.146-…` and `08.145-…` for "A1".
- My Python scripts `chk.py` and `chk2.py` in the scratchpad (`/tmp/claude-1891886374/s/725670629544/scratchpad/`), and inline Python for the checks above.
