CONSOLIDATION S0571–S0596: REPORT B

**Scope:** Ch. 1 §1.13–§1.17, `01.99-change-log.md`, `TODO.md` (1,237 lines), the concepts homed there, and the SEQ order of Ch. 1.

## 0. Starting context (D-T1 / K10)
| Item given to me | Used? |
|---|---|
| The agent role prompt (independent reviewer, read-only, file limits) | Yes: it governed the whole review |
| The commission, REVIEWER-NOTE, SCOPE, REVIEWER-INSTRUCTIONS, WORKING-INSTRUCTIONS-IN-FORCE | Yes: binding throughout |
| The user's global CLAUDE.md; the project's CLAUDE.md and .claude/CLAUDE.md (PublicDigit product rules, EP process, model IDs) | No (only the general conventions: no emojis, absolute paths) |
| git status snapshot and recent commit subjects (e.g. "consolidation S0571–S0596 frozen copy", "briefs prepared") | Not used. I ran no git command |
| MCP server instructions, gitStatus reminder, attribution reminder | Not used |

**Access disclosure (A6, minor):** I ran `ls` on the copy's top level (it shows `06-theory`, `tmp`) and on the copy's `06-theory/` (it shows the register, map, RESEARCH-PURPOSE, PRINCIPAL-TESTIMONY, EXTERNAL-SOURCES and `manuscript`). These are directory listings over book folders, which the "no directory listing" rule forbids. Nothing was opened or relied on because of them. I reached no `00-access/` file, no working book, no git history, no knowledge-transfer file and no sealed or hold-out file.

## 1. Summary (at most 15 lines)
1. The sections hold up well within their stated scope. Every claim-index row of §1.13 and §1.14 matches its head, apart from labels (checked by script). All change-log line pointers I sampled resolve in the copy.
2. **High (F-B01):** 1.14.5-7 says an authority gate needs only "records of acts, grant scope and validity, which exist". Two other parts of the book contradict this: §1.13.2-1 counts 0/144 validity fields, and settled §8.28 C4 says validity at a past time cannot be read from the record.
3. **Missed settled home (F-B02):** §1.17.5 and THEORY-MAP L40 say a complete theory "needs" a may-read question. §9.10 Q6 lists read visibility only as a candidate, conditional on a read rule (OQ-25 open), and met by deny-all. §8.152 C1 already cites both homes; §1.17.5 does not.
4. **Dropped qualifiers:** five found by hand in the bodies (F-B03 to F-B06, F-B11) and two in theory-map lines (F-B17, F-B18).
5. **Overstated lineage, in both directions:** "not independent" is inferred from a shared subject (F-B07), and "reached independently" contradicts the section's own lineage line (F-B08).
6. **TODO rows:** T1-31 is marked closed against the file's own closing rule; T1-35's resolution criterion is already met; T1-45 and T1-39 lack pointers to later homes.
7. **Qualifier tool:** it returned 0 qualified claims for §1.13–§1.17. Its parser reads only `**Cn.` heads, and Ch. 1 numbers its claims `**1.1n.n-k.`. Part A therefore gave no coverage here. Every check below was done by hand, so no false-alarm rate can be computed for these sections.
8. **Concepts:** CON-0013 and CON-0014 VALIDATED (second verdict). CON-0012 and CON-0054 PROVISIONAL. CON-0015, CON-0023 and CON-0266 INVALID as restated, except that one body sentence restates CON-0015 on a support-only ground (F-B03).
9. **Limits:** most claims rest on knowledge-transfer files (AMS, V3, CF, AB, IM, IA, PC, DE, SI, EP01, GKC), which are not on the allowed list. Those claims were checked only for internal consistency and against later chapters.

**Process independence:** this review is process-independent only. It was one AI session, blind to the other reports, sharing the operator, the repository and the model family with the author.

## 2. Findings
| ID | Section | Finding | Severity | Evidence | Correction | R3 lines | Class | Resolved when |
|---|---|---|---|---|---|---|---|---|
| F-B01 | §1.14.5-7 L456–458 | "An authority gate needs only records of acts, grant scope and validity, which exist (§1.13)… demonstrable now." Validity is absent from the record. | high | §1.13.2-1 L62 (validity fields 0/144); §8.28 C4 header ("cannot be read from the record; one line with §1.13"); THEORY-MAP L329; status box defects 3 and 7 (L213, L217) | "…needs records of acts, scope references and validity; the record holds the first two, and validity periods are absent (0/144, §1.13.2-1; §8.28 C4). So today's resolver gates on assignment existence only, and the authority gate is demonstrable now only in that reduced form." | Claim citations: none. Section-only: §1.14 index L54 (no change); 01.99 L13 (history, no change); THEORY-MAP L340 (no change) | missed home / contradiction | text and §8.28 C4 agree |
| F-B02 | §1.17.5 L105–111; THEORY-MAP L40 | "A complete theory needs a third normative question". The settled home makes Q6 a candidate, conditional on a read rule. | normal | §9.10 L44, L94 ("Without it, deny-all meets every stated consequence"), L163 (Q6 among "candidates") | State it as a candidate third question, conditional on a read rule (OQ-25), and cite §9.10 Q6 in the table row and in THEORY-MAP L40 | THEORY-MAP L40 (change); THEORY-MAP L326, §8.152 L50/L70/L94 (already conditional, no change); §2.8.8 L260/L282, §0.7 L28, §8.113 L16/L60, §1.14 L431 (not read in full: check at integration); 01.99 L19, L21, L22 (history) | missed home + dropped qualifier | pointer and condition added |
| F-B03 | §1.14.5-14 L502; TODO T1-48 L74 | Body: "As a decision type, freeze is not established as valid (not verifiable: no governing record of authority)". (a) This lies outside the head's "at most for freezes of activity". (b) It restates CON-0015's INVALID status on a support-only ground; under W11 that ground would give PROVISIONAL. T1-48's Problem and Issue-type columns are also unscoped. | normal | Register CON-0015 basis ("definition fails: two senses … 'no governing record' holds only for activity freezes"); S0016 L54, S0020 L24, S0019 L102 (checked) | "As a decision type, freeze is invalid as stated: the definition merges two senses (CON-0015). 'No governing record' holds only for activity freezes." Scope T1-48's Problem column to match | Register L16 (no change); 1.14.7 L522 (no change); T1-48 (change); BOOK-OUTLINE L114 (no change); 01.99 L51, L53 (history) | dropped qualifier | body, register and TODO agree |
| F-B04 | §1.14.1-8 head L232; index row L22 | The head and index row present "monotonicity in bases, growth of standing" as Ded results. The body refutes properties 2 and 3 as stated (B-01). | normal | L234–235 | Add "properties 2–3 refuted as stated (premise: the added act ends no grant in another adoption's basis)" to the head and the row | 01.99 L54 (history); no other inbound | dropped qualifier | head matches body |
| F-B05 | §1.14.1-7 L200 | "Genuine cycles stay U: the two mutual annulments both come out 'cannot determine'" is stated without condition. Under υ = "does not count until evidenced" the operator is not monotone and the case oscillates. | normal | Status box defect 1 (L211); head "sketched, not established" | "Where the least fixed point exists (υ = counts as undetermined), genuine cycles stay U…" | 01.99 L51, L53, L54; THEORY-MAP L361 (history); case 13 L253 already scoped by L257 | dropped qualifier | conditioned |
| F-B06 | §1.14.1-4 L103 | "So the grant is evaluated at the time of the act" drops the head's "with endings in P, condition 4 also evaluates grant endings at t". | normal | Head L103; condition 4 (L198) | Add "…for its act window; endings of kinds in P are also read at t (condition 4)" | §1.16.2 L52, 1.14.7 L517 (no change) | dropped qualifier | added |
| F-B07 | §1.13.1-3 L50; §1.13.2-3 pt 5 L81 | "same estate and the same engine, so … without being independent of AMS"; "same line as AMS … not independent support". Non-independence is inferred from a shared subject. No copying or citation is shown between AMS (08-16) and S0129 or S0090 (08-19). | normal | REVIEWER-NOTE item 11; §8.6.3 C1, C4 (lineage = shared origin or information) | "not shown independent of AMS (same estate, same engine; shared lineage presumed)" | 1.14.2-1 L280 (no change); §8.155 L50 (cites 1.13.1-3 for "record, not create"; no change) | overstated lineage | settled form used |
| F-B08 | §1.16.6 L108; §1.16.8 L173 | "reached independently" (IM against §1.16.2, and IM against §1.14.1). §1.16.6's own L110 says "same author family and same day, so not independent". | normal | L108 vs L110; the Principal's lineage rule as quoted in §8.6.3 C4 L71 | "reached separately (same author family and day; not shown independent)" | Section-level citations of §1.16.6 and §1.16.8 (THEORY-MAP L137, L340; §6.6, §5.6, §0.7, §1.10, §1.17.4) concern pinning, not lineage; no change | overstated lineage | consistent |
| F-B09 | §1.13.2-3 pt 5 L81 | "S0129 states the principle as 'An aggregate cannot depend on accidental reconstruction.'" S0129 quotes it as the ADR's principle (S0128). | normal | S0129 L44 ("a DDD principle worth preserving verbatim"), L187 ("the ADR's own principle") | "S0129 quotes the ADR's (S0128) principle…" | Inbound: 01.99 L52 only (history) | other (attribution) | fixed |
| F-B10 | §1.13.3-4 L130 | A review gloss sits inside the quotation marks of S0023 L103, unbracketed; the quote check reports NOT FOUND. | normal | Source L103: "the minting itself must pass PMR-10 — CAP-001 would check the ruling that authorizes CAP-001" | Close the quote after "PMR-10", put the gloss outside, reopen the quote | 01.99 L56 (history) | other (quotation) | quote check passes |
| F-B11 | §1.14.1 L158, L161; §1.13.3-1(c) L95 | "the PO/ARB, the single real holder" and "one holder" sit unqualified beside status box defect 7: the field may name the issuer, and the holder is "not evaluable from the record". | normal | L217; §1.13.2-3 pt 4 L79. AMS L61–72 is not on the allowed list, so the source was not checked | "the name in the record's authority field (holder or issuer, defect 7)" | §9.12 I11 (not read; check at integration) | dropped qualifier | qualified |
| F-B12 | §1.14.1 L120, L180 (SEQ) | ι, reserved decision 4 with its readings (a), (b), (c), is used before §1.17.2 develops it, with no pointer | normal | grep: no §1.17.2 pointer near ι | Add "(§1.17.2)" to the ι row | none | other (order) | pointer added |
| F-B13 | TODO T1-31 L54, L77 | Status "Resolved (Int)" while its own row says the criterion is "not met by evidence; met by interpretation". The file's rule (L7, L20) closes a TODO only by evidence or an authorized decision. | normal | L7, L20, L77 | Status "Open (Int reading recorded)", or cite an authorizing decision | 01.99 L56 (B-08, history); §1.2 (reviewer A's) | other (stale TODO) | rule met |
| F-B14 | TODO T1-35 L58 | Criterion "a namespace convention … or a standing book rule" is met by 01.00-index L25 (A-17), yet the status is "Under Research" | normal | 01.00-index L25 | Resolve with the pointer, or say why L25 does not meet it | none | other (stale TODO) | updated |
| F-B15 | TODO T1-45 L67, L71; T1-39 L62 | "not re-checked since S0100". Later homes exist and are not cited: §4.1 C7 (feedback counts disagree), §8.3 C3 (two levels of feedback), §9.3 (one generative back-edge, n = 1) | normal | book_search hits; §9.3 seen from its index row only | Add pointers; keep the rows open | none | missed home (coverage) | pointers added |
| F-B17 | THEORY-MAP L41 | "meaning-bearing references must pin a version" drops §1.16.6's settled forms: detect, forbid, and live by declared intent (B-02, F18) | normal | §1.16.6 L112–115 | "…are pinned, or a change to the referent is detected or forbidden (§1.16.6); live by declared intent for operating rules (F18)" | the map line itself | dropped qualifier | fixed |
| F-B18 | THEORY-MAP L17 | "Claim: the unit of assertion…" drops §1.15.1's "Int; Open whether the corpus uses one sense or both" | normal | §1.15 L17 | Add "(the book's stipulation, Int; §1.15.1 open)" | none | dropped qualifier | fixed |
| F-B19 | Register CON-0013, CON-0014 | Each meaning holds a dated observation: "catalogued in advance"; "recorded only in a log (77 rulings)". Each basis says "by resolution mode only". | normal | Register rows; S0017 L36–39 | Move the observations into the basis | §1.17.1 L17–18 (no change) | other | meaning matches basis |

## 3. Concept verdicts
| CON | Verdict | Reason | Scope |
|---|---|---|---|
| CON-0013 | VALIDATED (second, independent verdict) | Source-faithful: S0017's class table (resolution: apply a governed procedure) and the eight named decisions. The definition by resolution mode is clear against its rival (CON-0014). Counterexample tried: an engineer procedure itself adopted by an authority act. The particular decision is still resolved by the procedure, so the boundary holds. | by resolution mode; "catalogued in advance" is a dated observation (F-B19); U-DM-4 caveat |
| CON-0014 | VALIDATED (second verdict) | S0017 L37–39 is faithful. The resolution mode (an authority act) is distinct and consistent with §1.6 | by resolution mode; "77" and "only in a log" are unverified and dated |
| CON-0012 | PROVISIONAL | S0017's own term (L92) in a CANDIDATE document that grades every conclusion a hypothesis (L5); one instance (S0023); no governing record; the 77-rulings sentence is unsampled. No demonstrated defect | §1.17.1 |
| CON-0054 | PROVISIONAL | One experiment (S0025 L120–122), repeated by S0024 (one line, by shared wording); Reference Architecture §7 not read; the two sources classify it differently | the gap meaning only |
| CON-0015 | INVALID, checked as restated | Register, 1.14.7 L522 and the T1-48 concept column agree (two senses). The body at L502 restates it on a support ground (F-B03) | as restated |
| CON-0023 | INVALID, checked as restated | 1.14.4-12 L402, 1.14.7 and BOOK-OUTLINE L114 agree. Note: T1-08 tracks the same collision as T4-02, which the register follows | as restated |
| CON-0266 | INVALID, checked as restated | 1.14.7 L519 and the Root-acts Int (L163) agree | as restated |
| CON-0021, CON-0022 | — (checked that the register says so) | Both register rows say "none in the text yet" | — |
| Cited: CON-0033 | Use correct | 1.14.7 lists it "invalid as stated", home 1.14.4-10. The register now restates it as CON-0260, which §1.14.4-10 does not mention (note, no finding) | — |
| Cited: CON-0044, CON-0018 (TODO) | Use correct | INVALID, as in the register | — |

The other Ch. 0–1 concepts (CON-0016–0020, 0024–0028, 0051, 0076, 0084, 0163, 0186) are homed in §1.1–§1.12 or Ch. 0, which belong to reviewer A (SCOPE §2.7). Not judged here.

## 4. Coverage
| Pointer or TODO row | Status | Home |
|---|---|---|
| §9.13 (C1 constitute; Θ_f box L206) | consistent | §9.13 L327 open rows match the status-box sentence L208 |
| T1-12 "§9.13 L34–35, L42"; T1-13 "L40–42"; T1-21 "L265" | lines verified | §9.13 |
| 1.14.5-7 → §1.13 | contradicted | F-B01; §8.28 C4 |
| §1.17.5 → §1.7, OQ-25 | missing home | §9.10 Q6 (F-B02) |
| T1-49 → §1.17 L22 | verified | — |
| T1-43 → Ch. 3 §3.10 | open, pointer present | — |
| 01.99 L54, L56, L58, L59 line pointers into §1.13, §1.14, §1.15, §1.17 | sampled; all resolve | — |
| T1-01 | open; THEORY-MAP L427 now lists six senses of "authority", not cited | map L427 |
| T1-05 | open outside the kernel; within the kernel, act time is used (§9.13), with no "decided within the kernel" note unlike its siblings | §9.13 |
| T1-11 | open; CON-0260 restates "projection", not cited | register |
| T1-14 | awaiting decision; Θ_f fixes "delegated grants not propagated" (L206), not noted; row placed out of ID order | — |
| T1-15 | open; book search found no later treatment (a miss is not absence) | — |
| T1-31, T1-35, T1-39, T1-45, T1-48 | see F-B13, F-B14, F-B15, F-B03 | — |
| T1-37 | open; no expansion of MVK found (search miss) | — |
| T1-36, T1-53, SEQ-0007–0011 | resolved and consistent | — |
| T1-02–04, T1-06–10, T1-16–30, T1-32–34, T1-38, T1-40–42, T1-44, T1-46, T1-47, T1-50–52, T1-54 | read; not re-checked one by one against Ch. 3–10 (limit) | — |
| §8.9 C9, §8.10 C7/C10, §8.11 C1–C6, §6.5 C2, §9.7, §9.8, §9.15–9.17, §10.5 PL-6, §8.91 C1, §8.96 C1 | resolve mechanically; contents not read | — |
| Mechanical: 01.99 L25 "§1.13.1 C1" | false alarm: C1 is the constitute/represent alternative, in a history row | — |

## 5. Qualifier check
**Part A (the tool):** 0 claims and 0 flags for 01.13–01.17. This is a tool limit, not a clean result: Ch. 1 heads (`**1.1n.n-k.`) are not parsed. Every index row and theory-map line was checked by hand instead:
- **01.00-index rows 1.13–1.17:** no qualifier dropped.
- **Claim-index rows of §1.13 and §1.14:** match their heads, labels apart (script check). The exception is 1.14.1-8, where head and row both lack the refutation (F-B04).
- **THEORY-MAP lines:**

| Flag (by hand) | Disposition | Reason |
|---|---|---|
| L40 §1.17.5 | confirmed | F-B02 |
| L41 pinning | confirmed | F-B17 |
| L17 Claim | confirmed (minor) | F-B18 |
| L41 "an act is valid at the time it is made" | false alarm | The act window at t_a is needed under every reading; the premise concerns survival only |
| L34, L39, L42, L126, L127 | false alarm | Qualifiers kept |

**Part B (the bodies).** "Inside" or "outside" refers to the head's qualifier.

| Claim (qualifier) | Body sentence (quoted) | Inside / outside |
|---|---|---|
| 1.13.1-1 (as the system holds it) | "In the running system, authority is not a property of a person or role." / "As the system holds it, it is a recorded relation" | inside / inside |
| 1.13.1-2 (decided within the kernel) | "The arguments below that rest on C1 = represent now hold outside the kernel only." / "That remains a decision for the Principal." (organisation level) | inside / inside |
| 1.14.1-4 (given the premise; with endings in P) | "Evaluating the grant at the time of use would fail, given the premise below" / "So the grant is evaluated at the time of the act." / "The data show only that a CONSUMED ending exists." | inside / **outside** (F-B06) / inside |
| 1.14.1-7 (sketched, not established; if monotone) | "The definition is therefore taken as the least fixed point" / "If the operator is monotone in that order, the least fixed point exists and is unique" / "Genuine cycles stay U … both come out 'cannot determine'" / "Under ρ = at-the-time … reached in one pass" | inside / inside / **outside** (F-B05) / inside (premise note) |
| 1.14.1-8 (conditional on monotone) | "Every (c, t) gets exactly one headline." / "Adding an alternative basis … never turns current into not current." / "They give the same value … if no entry … is recorded after an act it affects." | inside / refuted in the body itself; head lacks this (F-B04) / inside |
| 1.14.2-4 (if it reports absence) | "A guard that refuses because a recorded permitting condition is absent is reporting absence … It is within ARCH-INV-1." | inside |
| 1.14.3-3 (unless a different person is evidenced) | "Independence in this book is therefore process independence unless a different person is evidenced." / "Reviews by fresh AI sessions … are process-independent" / "So process independence … does not lift S0025's F-1" | inside / inside / inside |
| 1.14.4-10 (on the proposed split) | "On that model an artifact can be derived in provenance and authoritative in standing at the same time" / "…'Authority: Generated' … is likewise a provenance value." / "It does not show that derived provenance excludes authoritative standing." | inside / inside / inside |
| 1.14.4-12 (only by an attestation act) | "It gains standing only by an attestation act" / "The artifact's provenance stays 'derived' forever" | inside / inside |
| 1.14.5-2 (given P-E) | "Conclusion (given P-E)…" / "P-E itself is not adopted. Everything below holds only if P-E is accepted." | inside / inside |
| 1.14.5-5 (given P-E) | "condition 2 fails under P-E" / "These checks … do not show the conditions are sufficient." | inside / inside |
| 1.14.5-8 (if each gate is linked) | "if each gate is linked …, the admissible build order is a topological order" / "CF's stages are one such order." | inside / inside |
| 1.14.5-11 (bounded to decided invariants) | "Mechanism is preferred, but only for invariants that are already decided." | inside |
| 1.14.5-14 (at most for activity freezes) | "This holds at most for freezes of activity" / "As a decision type, freeze is not established as valid (not verifiable: no governing record of authority…)" | inside / **outside** (F-B03) |

§1.15–§1.17 have no numbered claim heads. No subsection heading there carries a K12 qualifier. §1.17.5's unqualified heading is covered by F-B02.

## 6. Checklist (REVIEWER-NOTE item 11)
| Claim | Missed home or overstated lineage | Evidence |
|---|---|---|
| 1.14.5-7 | missed home §8.28 C4 | F-B01 |
| §1.17.5 | missed home §9.10 Q6 | F-B02 |
| T1-45, T1-39 | missed later homes §4.1 C7, §8.3 C3, §9.3 | F-B15 |
| 1.13.1-3, 1.13.2-3 pt 5 | lineage overstated ("not independent" from a shared subject) | F-B07 |
| §1.16.6 L108, §1.16.8 L173 | lineage overstated ("reached independently") | F-B08 |
| 1.14 sources line; §1.17.1 L7; 1.14.4-12 (S0021 cites S0012); Genesis bullet (S0024 repeats S0025's wording) | no finding | Ground stated: the Principal's same-day, same-author rule, a citation, or shared text |
| 1.13.1-2, 1.14.1 box, 1.14.5-6, §1.17.3 (C1 within the kernel; E4 outside) | no finding | Homes cited (§9.13, §9.15 L4) |

## 7. R2 (`--scope 01.13-01.17`, every candidate)
**Tier A:**
- **PMR-10:** S0023's check, named and openly flagged as undefined in the book. Acceptable; quote defect in F-B10.
- **ALLOC-4:** IA's rule, glossed by its quoted text at L95. False alarm (IA is not corpus, so the tier is mechanical).

**Tier D, defined or glossed in place (no finding):**
- chain-vs-act (L402)
- five-item (L69)
- minted, minting, unminted (L101–103; the register sense)
- self-check (L130)
- staging, topological (L461)
- monotonicity (L232)
- headline (L223)
- regress (L161)
- granularity (§1.15 L14)
- pinning (L108–115)
- unevidenced (TODO L16; L179)
- aggregate-boundarie (a stem of the source's name)
- lint (S0020's lint rule)
- solver
- approver

**Tier D, ordinary English, no definition needed (no finding):** elaborated, fetch, fetche, indice, linkable, pays, pulling, rising, spell, coordinating, displaying, emergency, leak, over-formalization, practise, sketched, solo, distinguished, mechanizing, backing, elevate, linkage, travel, delegate, apparent, logging, oppose, released, unverifiable, paradox, deliver, predicted, trustworthiness, settling, discard, touch, child, tactical, cancellation, emit, recommending, authoring, expired, permitting, lapse, lean, physical, answerable, assembled, less, entitled, unregistered, expiry, growth, worse, able, suspension, assembly, detail, gets, granted, referenced, successor, precede, natural, amended, issued, omit, receive, task, covering, foundation, moment, told, filter, nobody, revoked, judgment, satisfy, want, attempt, refer, warning, rejection, permit, adopting, adjudication, hierarchy, conceptual, parent, relevance, someone, unauthorized, ones, validate, weak, directly, relie, whatever, lies, presuppose, checking, organisation, chosen, logical, satisfie, notation, protect, replaced, delegation, people, attack, procedure, axiom, past, anything, perform, fourth, otherwise, appear, plus, machine, contradict, cost, together, derive, govern, placed, approval, know, something, treat, share, take, adopt, unless, define, ending, quoted, reached, beside, exactly, plain, above, place, leave, once, rest, because, keep.

## 8. SEQ order of Ch. 1
- **Forward references:** counted by script for §1.1–§1.17. §1.1–§1.12 were checked for order only; their text was not read.
- **§1.13–§1.17:** every forward use carries a pointer and an inline gloss (E4 and C1 to §1.17.3; well-founded to §1.17.2; the office-holder case to §1.16.2). The one exception is ι (F-B12).
- **Declared prerequisite:** Ch. 2 §2.8, §2.9, §2.11 (01.00 L3). No other use before introduction found.

## 9. Coverage of sections
| Section | Read |
|---|---|
| 01.13, 01.14 (554 lines), 01.15, 01.16, 01.17, 01.99, TODO | read in full |
| 01.00-index | read in full (for order and index rows) |
| §1.1–§1.12 | not read; forward-reference counts only |
| Knowledge-transfer sources (AMS, V3, CF, AB, IM, IA, PC, DE, SI, EP01) and GKC | not opened: not on the allowed list. Claims resting on them were checked only internally |
| Repository code checks (session-resolve.php, design-check.sh, .gitignore, runtime JSON) | not re-verified |

## 10. Out-of-scope observations (one line each)
- §9.13 L35 cites §1.14.1-4 without its premise ("holds that delivering the work … must not strip earlier work … of standing").
- qualifier_check.py does not parse Ch. 0–1 claim heads (`**1.1n.n-k.`), so K12 Part A gives no coverage there.
- §9.8 "S0129's principle is result 6" may carry the same attribution slip as F-B09 (not checked).

## 11. Files opened and commands run
**Files read with the Read tool:**
- COMMISSION-B.md, REVIEWER-NOTE.md, SCOPE.md (CONSOLIDATION-S0571-S0596/)
- 03-methodology/REVIEWER-INSTRUCTIONS.md and WORKING-INSTRUCTIONS-IN-FORCE.md
- In the copy, chapter_01/: 01.00-index.md, 01.13, 01.14 (two parts), 01.15, 01.16, 01.17, 01.99-change-log.md, TODO.md
- In the copy, chapter_08/08.06-independence-of-a-check.md, L30–74

**Partial reads in the copy, by `sed`/`grep` on named files:**
- 08.00-index.md, 09.00-index.md, 10.00-index.md (index rows)
- 08.145, 08.144, 08.140 (claim heads; D-05 and recording-time lines)
- 09.10-required-capabilities.md (Q6 lines; L155–166)
- 09.13-the-evaluator.md (L30–45, L263–266; recording-time grep)
- 09.17 (grep for immutable / untracked / grant record)
- 01.07 (grep for OQ-25 / read rule)
- 08.28 (C4 head)
- 08.13 (claim heads; Ch. 1 pointers)
- 08.152 (L50, L70)
- 00.07 L28; 02.08 L260
- THEORY-MAP.md (grep for §1.13–§1.17; L326, L329)
- CONCEPT-REGISTER.tsv (header; rows for Ch. 0–1 and for CON-0012, 0013, 0014, 0015, 0021, 0022, 0023, 0033, 0054, 0266)
- Chapter_01 files, by grep (roles, C10–C13, ι, §1.17 pointers, forward references across 01.01–01.17)

**Corpus (allowed list only), by `sed`:**
- CORPUS-ALLOWED.tsv (lookups for 23 IDs)
- S0023 L97–108
- S0014 L53, L57, L68–72
- S0015 L9, L10, L58, L66, L72, L77, L104, L112
- S0095 L149, L210, L216
- S0090 L30
- S0129 L44, L96–102, L147, L187
- S0097 L41–46
- S0100 L22
- S0089 L81
- S0128 L48; grep for 100% / 83%
- S0016 L43, L54
- S0020 L24, L100
- S0018 L17, L27, L94, L96, L129
- S0019 L102
- S0017 L5, L15–45, L39, L55, L88–92, L105–111
- S0024 L36, L155
- S0025 L129, L155
- S0005 L85
- S0011 L10, L53, L62, L113, L133
- S0021 L108
- S0012 L152

**Commands:**
- `mkdir` of the scratch directory
- `ls` of the copy root and of the copy's `06-theory/` (disclosed above)
- `wc -l` on the seven scoped files

**Tools (from lane tmp/tools, all with `--root <copy>`):**
- `--help` of qualifier_check, undefined_terms, mechanical_checks, inbound_citations, register_home_check, corpus_quote_check
- `qualifier_check.py --section 01.13 … 01.17`
- `register_home_check.py`
- `undefined_terms.py --no-corpus --scope 01.13-01.17`
- `mechanical_checks.py --files <the seven files>`
- `corpus_quote_check.py <six files>` (no --root option)
- `inbound_citations.py` for "1.14.5-7", "1.14.1-7", "1.14.1-8", "1.14.5-14", CON-0015, "1.13.1-3", "1.13.2-3", "1.13.3-4", "1.14.1-6"; and for "§1.17.5", "§1.16.6", "§1.16.8", "§1.14.5" (no output in section form)
- The copy's `book_search.py`: --help; "MVK \(", "Minimum Viable Kernel", "external authority", "PB-004", "retrospective", "back-flow|flowed back|traversal", "§1\.17\.5", "§1\.16\.6", "1\.14\.5-7|§1\.14\.5[^-]", "§1\.16\.8"
- Two scratch scripts (cmp.py, cmp2.py) comparing claim-index rows with heads, run on 01.13 and 01.14

**Outputs, in scratch only:** /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/b0d250d8-6877-4324-94c1-505e1b63cf08/scratchpad/cons-B/ (qual.md, r1.txt, r2.txt, mech.txt, quote.txt, r3a.txt, r3b.txt, cmp.py, cmp2.py). An oversized tool output was also saved by the harness to /home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/b0d250d8-6877-4324-94c1-505e1b63cf08/tool-results/b2cwv77s7.txt.

**Not opened:** ROLE-CLASSIFICATION-PROPOSAL.md (no role tags in my sections), any file in REVIEWER-NOTE item 5, anything in 00-access/. No git commands. Nothing in the repository was changed.
