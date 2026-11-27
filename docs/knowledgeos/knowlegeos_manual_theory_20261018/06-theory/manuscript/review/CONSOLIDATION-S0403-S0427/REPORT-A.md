CONSOLIDATION S0403–S0427: REPORT A

Reviewer A. Scope: Ch. 0 (all ten files plus `TODO.md`) and Ch. 1 `01.00`–`01.12` of the frozen copy `BOOK-UNDER-REVIEW/`, the concepts homed there, R2 on these sections, and R3 for every correction I propose.

## Summary (15 lines)
1. Corpus citations in Ch. 0 and §1.1–§1.12 hold up well. I checked about 150 cited lines from 32 allowed sources and found two misattributions: A-02 and A-03.
2. The quote tool matched 74 quotes and missed none. It only parses the form `"…" [Snnnn Lx]`, so quotes in the `[Src: S… L…]` form were checked by hand.
3. One contradiction remains (A-01, high). §0.6 L12 still says "an act is valid only if a recorded human decision covers it". §1.2 (de jure vs recognized standing), §1.6 (recognition depends on the record; the act's existence does not) and DB-1 replaced that reading, and §0.6 carries no note saying so.
4. Stale pointers (A-04): "§9.15 L1–L10" is cited in §1.2 L53 and §1.12 L23, but §9.15 now runs to L1–L11.
5. SEQ order (A-06): "standing" is used throughout Ch. 0 with forward pointers only. It is first defined in §1.2.
6. Labels (A-08): the label rule in §1.0 does not cover the §9.12 evaluator inputs. This matters because "I11" (the actor–holder link) sits next to I-11(GKC) and I-11(RO), and the W-01 misreading turned on that link.
7. R1 (register home check): 0 flags.
8. R2: 5 tier-A and about 175 tier-D candidates. All were judged; none is a defect needing repair.
9. Concepts: 18 rows judged. No status change is proposed. Roles are proposed for every row. The copy's register has no `role` column yet (13 columns).
10. No summary of Ch. 0 or Ch. 1 exists in the copy. The WI index (K3) does not say when a rotated chapter's summary falls due, so I cannot decide from the files I was given whether one is owed now.
11. Most background sources of Ch. 0–1 are not on the allowed list (Charter, DevConst, GKC, PKSM, the RQ-002 files, DG01) or are on the "never" list (`docs/knowledge_tranfer/*`: EP01, GA, TR, DR-AB, SI, V3, AG, DR, PC and others). Claims resting only on them were not checked against their sources.
12. Code claims (`Verdict.php`, `config-guard.sh`, `design-check.sh`) were not checked; those files are not on my list.
13. Ch. 0 and Ch. 1 contain no use of "identity link" or "meaning-identity". §1.10 (I-0, claim identity) and §1.2 L89 are the item-identity home that W-01's misread lines may point to (out of scope; for C/D).
14. Largest risk: A-01. A foundational definition in Ch. 0 contradicts a settled split, and §1.17 L34 (reviewer B's section) leans on it.
15. Nothing I found is critical.

**Process independence:** this was process independence, not personal independence. I wrote none of the reviewed text and saw no other reviewer's report.

## Findings

| ID | Section | Finding | Severity | Evidence | Correction | R3 lines | Resolved when |
|---|---|---|---|---|---|---|---|
| A-01 | §0.6 L12 (and L14) | Stale contradiction. §0.6 L12 says "An act is **valid** only if a recorded human decision covers it". §1.2 L12–15 defines de jure standing as what valid acts have made of a claim "whether or not they are recorded", and says recognized standing diverges "for an act that is real but not yet recorded". §1.6 L31 says the act's existence does not depend on its record (§1.13.1). §1.6 L21 records DB-1: A1 is A1-recognized. §1.12-2 says the record is not the act. §0.6 L16's revision box covers the standing/lifecycle split only, not this. | high | The copy's lines as cited. §9.13.2 L95 fixes ι = (b) for the kernel only; §1.17.2 L42. | Replace "valid" with "recognized (A1-recognized, §1.6; DB-1)". Add: validity further needs grant scope and period (§1.6 refined item 2; §9.13), and the record is not the act (§1.12-2). Add to L14: "the kernel's evaluator fixes ι = (b) (§9.13); reserved decision 4 stays open for the organisation (§1.17.2)." | §0.6 is cited (section-only) in 11 lines. §1.17 L34 ("explicit: a recorded act … part of validity under every reading (Ch. 0 §0.6)"): **re-check**, same reading, reviewer B's section. §1.2 L40: consistent once corrected. No change: §0.4 L3, §1.1 L39, §8.23 L22/L73/L75, §8.31 L22/L46, THEORY-MAP L131, §1.99 L54 (log). | §0.6 restated, and §1.17 L34 checked against it. |
| A-02 | §0.5 L57 ("A fourth reading") | Misattribution. S0023 L168 calls **N-10** an "adopted stance". N-10 is "no orchestrator, workflow engine, state machine … only after operational evidence". In S0019, N-10 is "Orchestrators, workflow engines, state machines" (L90), while "governance defined by automation" is **N-6** (L86). S0023 never classifies "governance precedes automation". Only S0013 L40 links that principle to the "N-10 bar". §5.1 L63 reads S0023 L168 correctly. | normal | S0023 L168; S0019 L86, L90; S0013 L40 | Restate: "S0023 calls N-10, Reference Architecture §1's evidence bar on software machinery, an 'adopted stance' [L168]. It does not classify this principle, which is S0019's N-6 (L86); S0013 L40 links the principle to the 'N-10 bar'." The conclusion "candidate (RC-32) stands" is unaffected. | §5.1 L63: correct, no change. §1.0 L25 ("S0013's 'N-10 bar', §0.5"): no change. §2.10 L26: no N-10 claim seen, no change. §10.5 L169 ("A N-10" is a review ID): unrelated. | §0.5 L57 restated. |
| A-03 | §0.2 L51 | Attribution: "(MQ-1, D-5 of S0017's docket)". D-5 is defined in the ARB decision docket, S0023 L45–50 ("Package 2 — D-5 · Ratify the enacted mission"). S0017 L83 only mentions "D-5 pending". | normal | S0023 L45, L49–50; S0017 L83 | Change to "D-5 of the ARB decision docket (S0023 L45–50; pending in S0017 L83)". | Register CON-0025 basis ("D-5 of S0017"): **correct the same way**. §0.2 L53, L73 and TODO T0-14 cite CON-0025 only: no change. | Text and register row corrected. |
| A-04 | §1.2 L53; §1.12 L23 | Stale pointer: "§9.15 L1–L10". §9.15 L197 now lists L1–L11 (L11 added at turn 8). L1 is split into L1a and L1b. §9.15 L204 itself records the restatement "was … L1–L10". | normal | §9.15 L148–159, L197, L204 | Change to "§9.15, legitimacy assumptions L1–L11 (occurrence: L1–L3)". | Search hits: §8.15 L115 and §8.17 L47 carry the same staleness (out of scope; one line below). §9.15 L204: no change. R3 on "1.12-2" found 0 inbound. | Both lines updated. |
| A-05 | §0.9 Q5 (L7) | The answer overstates. Q5 asks whether **the corpus** states (T) and whether it fixes §0.8's weak points. The answer reports the **book's** own assumption, and §0.8 L23 says the sources do not state (T). It also omits (R), and leaves weak points 1–3 unanswered. | normal | §0.5 L25–38; §0.8 L23–27 | Replace with: "Not found in the sources read. The book assumes (T), (T′) and (R) (§0.5). I-4, I-5, I-8 and I-10 stay underived. Weak points 1–3: open (§0.8)." | §0.9 is cited in 5 lines, none citing Q5 (§5.4 L51 cites Q3; Ch. 3 TODO SEQ-0015 and BOOK-OUTLINE L85 cite Q2): no change. | Q5's answer restated. |
| A-06 | Ch. 0 SEQ: §0.1 L27, §0.2 L23, §0.4 L3–6 | "Standing" and "standing transition, by act" are used before they are introduced. "Act" is formalised only in §0.6, and "standing" only in Ch. 1 §1.2. The uses are flagged forward pointers, so this is a declared forward reference, not a hidden one. | normal | the lines cited | At first use (§0.1 L27), gloss "standing: what the organisation currently treats a claim as; changed only by acts (Ch. 1 §1.2)". | §0.4 is cited (section-only) by THEORY-MAP L61 and BOOK-OUTLINE L12: no change. | Gloss added. |
| A-07 | §1.6; register CON-0021, CON-0022 | The register places both concepts at "the kinds of change are currently in Ch. 1 §1.6". §1.6 presents only governance-act and evidential progression (CON-0019, CON-0020, CON-0163). Work-execution and composite progression appear only as "all four" (L46), untagged. | normal | §1.6 L37–46; register rows 22–23; S0018 L63–64 | Either add one line each in §1.6 with tags, or set the register location to "none in the text yet". | §4.00 L3 and Ch. 4 TODO T4-01 (concept citations): no change. | Location consistent. |
| A-08 | §1.0 L25 (label rule) | The rule qualifies I-n by source document but does not cover the §9.12 evaluator inputs I1–I15. "I11" (actor–holder link, §9.12 L29) differs from I-11(GKC) and I-11(RO) only by a hyphen. That is the label at the centre of W-01. | normal | §9.12 L29; search "\bI11\b": 11 sections | Add: "I1–I15 without a hyphen are §9.12's evaluator inputs, never invariants. I11 is the actor–holder link." | Not a claim, so R3 does not apply. The 11 "I11" sections need no change. | Rule extended. |

## Concepts

All verdicts are "kept". No status change is proposed. Roles follow W8.

| ID | Verdict | Role | Evidence |
|---|---|---|---|
| CON-0016 authority (provenance × standing) | kept PROVISIONAL | core | S0018 L94; used as a primitive in §9.19.5 L192, §10.2 L82, §10.3 L81 |
| CON-0017 provenance | kept INVALID | core | S0018 L79–80; S0022 L87–88 (generated and derived overlap); §10.3 L147 |
| CON-0018 standing | kept INVALID | core | three senses confirmed (S0018 L46, L81–83, L105); §10.1 row 1 |
| CON-0019 governance-act progression | kept VALIDATED | supporting/notation | S0018 L61, L67. This is the estate's name; A1 (§1.6, DB-1) is the core home. |
| CON-0020 evidential progression | kept INVALID | record of the estate | S0018 L62; superseded by CON-0163 |
| CON-0163 cannot be decreed | kept PROVISIONAL | supporting/lens | S0018 L62, L67–68; not cited in Ch. 9 or Ch. 10 |
| CON-0021, CON-0022 | kept INVALID | record of the estate | S0018 L63–64; location finding A-07 |
| CON-0024 mission vs constraint | kept INVALID | application | S0019 L27, L163 |
| CON-0025 enacted mission | kept INVALID | application | S0019 L29–31; S0032 L63, L139; basis needs A-03 |
| CON-0026 authority system | kept PROVISIONAL | application | S0019 L100–107 |
| CON-0027, CON-0028 | kept INVALID | application | S0019 L23–29, L42, L58, L173 |
| CON-0044 external authority | kept INVALID | supporting/lens | S0022 L27, L113–117, L123 |
| CON-0051 platform-cost metric | kept INVALID | application | S0023 L20–21, L32 |
| CON-0076 three conditions | kept PROVISIONAL | supporting/lens (core if §5.3 C2 counts as a settled result) | S0028 L142 |
| CON-0084 runtime adapter | kept INVALID | application | S0031 L104–118; S0034 L28; S0011 L141 |
| CON-0186 generative reading | kept PROVISIONAL (first review) | application | S0028 L32, L149 (n = 0) |

CON-0054 is homed at §1.14.1 (root acts), so it belongs to reviewer B.

## R2 (`--scope 00,01.00-01.12`)

| Word | Judgement |
|---|---|
| KT-8 | Defined in prose (§0.6 L14; §1.0 L27). OK. |
| LA-4 | GA's label, glossed by the quote at §1.8 L27. OK. Suggest writing "GA's LA-4". |
| AD-1 | §1.9 L55 glosses it as the semantic owner TR names. Weak but adequate. TR cannot be opened. |
| KBI-1 | Glossed as "a recorded absence" (cited-only), §0.9 L8. OK. |
| PB-004 | Quoted from the source (S0010 L54). OK. |
| Tier D, defined at or near the flagged line (false positives) | authority-body, authority-field, authority-pair (§1.2 L83–87); well-founded, currency (§0.1 L27–28); keys, granted, earned (§1.6 L35–44); relied (§1.3 L12); nest (§1.11 L79); human-made (§1.6 L48); throw-away (§0.7 step 4); layered (§0.2 L16); engineering-side (§0.5 L59); back-flow (§1.8 table); companion (§1.6 L27). |
| Tier D, every other listed word | The other words the tool listed (colon, condemn, flowed, …, keep) are ordinary English in their plain sense. They include canonicity, codification, unnumbered, slot, retrospective, schema, specification and pilot, which are used in the source's or the book's evident sense. No definition is owed. |

Limit: `--no-corpus` was used as the note directs, so tier A could not test absence from the corpus.

## Coverage of sections

| Section | Coverage |
|---|---|
| §0.0–§0.9, Ch. 0 `TODO.md` | Read in full |
| §1.0–§1.12 | Read in full |
| Ch. 2, Ch. 9, Ch. 10 | Only the lines that Ch. 0–1 point to (§2.8.8 E-table; §9.12 L20–40; §9.15 L148–204; §9.16 R2; §9.18 L24–69; §9.13 L95; §10.1 L14, L54) |

Window coverage: not applicable to Ch. 0–1.

## Out of scope (one line each)
- §8.15 L115 and §8.17 L47 also cite "L1–L10" (same staleness as A-04).
- §1.17 L34 (reviewer B) relies on §0.6's validity reading (see A-01).
- W-01: my files have no misread lines. §1.10 (I-0, scoped) is the home for item identity.
- WI index and decision record: no difference noticed in the parts I read.

## Limits
- I did not open the background sources or the E-S records, which are outside my list.
- Code claims are unverified.
- The R2 tool read the copy's THEORY-MAP and register, and the R3 tool printed lines from the copy's `BOOK-OUTLINE.md`. These were tool reads of the copy, not the working files.

## Files opened (all by full path; no globs, no recursive search, no git)
- Commission folder: `COMMISSION-A.md`, `REVIEWER-NOTE.md`, `SCOPE.md`.
- Instructions: `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`, `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- Copy, Ch. 0: `00.00`–`00.09` and `TODO.md`.
- Copy, Ch. 1: `01.00`–`01.12`.
- Copy, other sections, by sed or grep on named lines: `02.08`; `09.08`; `09.09`; `09.12`; `09.13`; `09.15`; `09.16`; `09.18`; `09.19` L192; `10.01`; `10.02` L82; `10.03` L81 and L147; `05.01` L63; `02.10` L26; `08.15` L115; `08.17` L47; `10.05` L169; `01.17` L42.
- Copy, other files: `CONCEPT-REGISTER.tsv`, read by python; `tmp/tools/book_search.py`, header read.
- Lane tools, header lines read: `undefined_terms.py`, `corpus_quote_check.py`, `inbound_citations.py`.
- `CORPUS-ALLOWED.tsv`.
- Corpus sources, specific lines via a scratch script that resolves paths from the allowed list: S0001–S0019, S0021–S0028, S0031, S0032, S0034, S0038, S0090, S0095.
- grep on three named corpus files: S0017 (D-5), S0019 (N-rows, "candidate"), S0022 ("discharge").
- Files in item 5: none reached. Tool outputs were persisted to harness result files outside the repository.

## Commands run
- `book_search.py` on the copy: "^# ", "^#", ".", CON-0163, "CON-0044|external authority", CON-0016, CON-0017/0018, CON-0076, CON-0186, CON-0019, CON-0026, "reason condition|ι \(", "\bI-11\b", "\bI11\b", "N-10|adopted stance", "L1–L10", "S0017's docket".
- `test -f` on Ch. 0's `TODO.md` and `00.99`.
- `wc -l` on the 23 section files.
- R1: `register_home_check.py --root <copy>`.
- R2: `undefined_terms.py --root <copy> --no-corpus --scope 00,01.00-01.12`.
- `corpus_quote_check.py` on the 24 Ch. 0–1 files of the copy.
- R3: `inbound_citations.py --root <copy> "§0.6" "§0.5" CON-0025 "1.12-2" "§0.9" "§0.4" CON-0021 CON-0022`.
- grep and sed on the copy lines listed above.
- awk and grep on the allowed list.
- The scratch scripts `lines.py` and the register extract, kept in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/cons-a` (`r1.txt`, `r2.txt`, `r3.txt`, `quotes.txt`, `concepts.txt`, `heads*.txt`, `all.txt`).
