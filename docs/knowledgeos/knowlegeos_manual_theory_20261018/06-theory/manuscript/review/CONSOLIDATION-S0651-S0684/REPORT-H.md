CONSOLIDATION S0651–S0684: REPORT H

**Starting-context disclosure (D-T1)**
- Instruction files given to me: the user's global CLAUDE.md (notes on the Anthropic SDK and models), the project CLAUDE.md (the Public Digit voting platform) and `.claude/CLAUDE.md` (engineering process, EP rules, session logs). I did not use them for the review. Their read-only and no-commit rules match my role anyway.
- Repository state shown to me: a git status snapshot (branch `election-flow-updated`, many modified and untracked files) and five recent commit subjects (consolidation S0651–S0684 frozen copy, access record, brief check; v1.6 fourth correction round). Not used. I ran no git command.
- Other injected text: the reviewer agent definition (role, read-only, fixed limits), which I used throughout. MCP server instructions (artifacts, docs, meetings, data, easel) and a commit-attribution reminder: not used. The dispatch message (commission path, copy, scratch directory, which tool to run): used.

**Process independence:** I worked from the commission, the reviewer note, the reviewer instructions, SCOPE, C3-TERMS and the frozen copy only. I saw no other reviewer's report and no window review material. This is process independence, not personal independence.

### Summary (≤15 lines)
1. **Concordance.** The copy holds its own tool, and its ROOT resolves to `BOOK-UNDER-REVIEW` (verified in the tool's source). The run searched 321 files and listed 674 lines. For T07–T13 that is 286+17+15+33+23+7+12 = **393 lines**, matching the count at preparation.
2. **Coverage.** I judged all 393 lines, with no sampling. Each was read in a window of ±300 characters around every match, and more widely where a line was unclear.
3. **One inconsistent use of T07, high on the evidence-class checklist:** §8.14 C5 L57 glosses the estate's NOT ATTESTED as "(insufficient evidence, the book's U)". §8.142 C2 (reading 7) and the checklist ("insufficient evidence is not U", §9.18 L70) exclude this. It also reads a recorded homonym (§9.18 L94, L317) as agreement with U. Nothing depends on the gloss, so I rate it normal.
4. **One inconsistent use of T08 (a dropped qualifier):** §8.166 C3 L54 says "reconstructibility in form for Req's answers (§8.144 C2)". It drops "only" and §8.144 C2's conditions: given recorded versions, except after a recorded loss, open for covers and the link (T10-11).
5. **Three ambiguous uses of T07:**
   - §8.35 L119 calls "not attested" a status "for content". §8.33 C1 and §8.36 L23 give content no value.
   - §8.37 L58 maps a verdict engine's UNKNOWN to "not attested" without §8.142 C2's zero-evidence limit.
   - The register text of CON-0221 (L222) uses NOT ATTESTED in the estate's sense (unresolved, U-like) with no mark. Yet CON-0221 is cited at least six times as the authority for "U is never shown as 'not attested'" (g1's sense).
6. **T09–T13:** every use is consistent with its home or qualified. T10 (CON-0156's case against a change of evidence) is applied cleanly in §8.182, §8.184 and §8.187, with both readings of "identified" or "discovered" kept.
7. **False positives:** 49, all in T07. They are the estate's NOT ATTESTED (independence or authorship, "cannot be established"; CON-0127, CON-0196, S0103, S0105), the ordinary verb "attested", or a source's own "INSUFFICIENT EVIDENCE" state or verdict.
8. **Qualifier restatements (adapted Part B):** two are outside (items 3 and 4 above). All restatements of §8.143 C1, §8.142 C2 reading 7, §8.180 C1, CON-0156, §8.178 C2 and §8.184 C3 in §8.180–§8.187, the index rows, the map lines and SUMMARY block 14 are inside.
9. **Lineage and standing:** no use of my terms states lineage or an adviser's standing beyond its cited evidence.
10. **Not done:** I opened no corpus source. Both corrections change the book's gloss, not its report of the source. R1, R2, the mechanical checks and the qualifier tool were not run, because my commission names no sections.
11. **Two process slips, listed at the end:** four directory listings of the copy's `chapter_08` folder (piped to grep to find one filename each) and two wildcard reads of §8.35 and §8.166 in the copy. Both broke the "no globs / no listing" rule. Everything they reached is inside the copy.

### Table 1: Concordance
| Term | Lines listed | Judged | Consistent | Ambiguous | Inconsistent | Qualified | False positives |
|---|---|---|---|---|---|---|---|
| T07 not attested / insufficient evidence | 286 | 286 | 214 | 3 | 1 | 19 | 49 |
| T08 in form for Req's answers | 17 | 17 | 15 | 0 | 1 | 1 | 0 |
| T09 closed elements | 15 | 15 | 15 | 0 | 0 | 0 | 0 |
| T10 CON-0156's case | 33 | 33 | 31 | 0 | 0 | 2 | 0 |
| T11 intersection of regime requirements | 23 | 23 | 23 | 0 | 0 | 0 | 0 |
| T12 checkable, not enforced | 7 | 7 | 7 | 0 | 0 | 0 | 0 |
| T13 question family / task equivalence | 12 | 12 | 12 | 0 | 0 | 0 | 0 |
| **Total** | **393** | **393** | 357 | 3 | 2 | 22 | 49 |

**T07 lines by class** (file prefix:line):
- **Inconsistent:** 08.14:57.
- **Ambiguous:** 08.35:119, 08.37:58, CONCEPT-REGISTER:222.
- **Qualified** (states its own sense or records the homonym):
  - 08.00:28; 08.12:64, :135, :200; 08.14:59; 08.91:71;
  - 09.00:41; 09.15:214; 09.18:94, :304, :317;
  - 10.05:33, :139, :360; 10.99:23; chapter_10/TODO:26;
  - CONCEPT-REGISTER:199, :202, :213.
- **False positives:**
  - A source's own "insufficient evidence" verdict or state: 04.03:45; 08.03:9, :14, :18; 08.66:70; 08.88:19, :39; 08.91:20, :25, :87; 08.124:45; 08.129:19, :104; 08.132:34, :89; 08.136:74; 08.143:80; 08.183:20.
  - The estate's NOT ATTESTED or attestation sense: 08.06:56; 08.11:24, :28; 08.12:25, :56, :63, :67, :87, :88, :185; 08.13:79; 08.15:90, :107; 08.20:226; 08.23:114; 08.29:48; 08.30:60; 08.71:92; 08.76:93; 08.97:51; 08.98:36; THEORY-MAP:151, :392; CONCEPT-REGISTER:128, :181, :196, :197.
  - The ordinary verb "attested": 08.18:17, :92, :191; 08.33:113.
- All other T07 lines are consistent with §9.18 L69–70 and §8.142 C2.

**Other terms:**
- T08: qualified 08.187:38 ("a readiness determination, content, is not a Req answer"). The inconsistent use is in Table 2.
- T10: qualified 08.10:35 (the homonym "FALSE as of now" against "superseded, not disproven") and 08.11:57 ("CON-0156's sense applied to a commit").

### Table 2: Inconsistent uses
**H-01 (normal) · `chapter_08/08.14-a-historical-claim-is-not-falsified-by-later-acts.md:57` · T07**
- Current text: "A present receipt that cannot be bound to its session is NOT ATTESTED (insufficient evidence, the book's U), never MISSING …"
- What is wrong: the gloss equates insufficient evidence with U, which §8.142 C2 (reading 7) and §9.18 L70 exclude. It also reads the estate's homonym as the book's U, where §9.18 L94 says only "closer to the class U".
- Correction: replace the parenthesis with "(the source's sense: the binding cannot be established; a homonym of g1's class "not attested", closer to the class U as an unresolved input, §9.18 L94)".
- Note text: *(Restated at the consolidation S0651–S0684, H-01: the gloss "insufficient evidence, the book's U" equated insufficient evidence with U, which §8.142 C2 (reading 7) and §9.18 L70 exclude; S0114's NOT ATTESTED is the estate's sense, recorded as a homonym at §9.18 L94, L317.)*
- R3 (`inbound_citations "§8.14 C5"`): 11 claim citers, 17 concept citers, 56 section-only. None restates the gloss.
  - The ones that bear on the sentence are §9.18 L94 and L317 (they already record the homonym; unaffected) and CONCEPT-REGISTER L213 (CON-0212: "an unbindable present record is NOT ATTESTED, not missing"; no U gloss, so unaffected, though the same homonym mark could be added).
  - 08.00-index L30 (§8.14 row): R3 lists it as a CON-0212 citer. I checked it for an ATTESTED or "insufficient" gloss and found none.
- The source report (S0114 L34) is unchanged. I did not open the source.

**H-02 (normal) · `chapter_08/08.166-…md:54` · T08**
- Current text: "reconstructibility in form for Req's answers (§8.144 C2)".
- What is wrong: it drops "only" and §8.144 C2's header conditions. The same section's L59 carries "in form for Req's answers only".
- Correction: "reconstructibility in form for Req's answers only, given recorded versions and inputs accepted by a recorded step, except after a recorded loss (§8.144 C2; §8.143 C1; T10-11, open)".
- Note text: *(Restated at the consolidation S0651–S0684, H-02: §8.144 C2's conditions and §8.143 C1's "only" carried, as L59 of this section carries them.)*
- R3 (`inbound_citations "§8.166 C3"`): the claim citers are §8.168 L1, L31, L39 (the removal-test circularity) and §8.171 L39 (the kernel below knowledge spaces). None restates the reconstructibility clause, so all are unaffected. The 15 section-only lines (index L195; change log L281, L296; §8.168, §8.169, §8.170, §8.171, §8.180; THEORY-MAP L340, L354) are listed, not affected.

**H-03 (ambiguous; recommendation, not a correction) · CONCEPT-REGISTER.tsv:222 (CON-0221) · T07**
- The register text, "must not convert NOT ATTESTED into PROVEN or COMPLIANT", uses the estate's sense, unmarked. Its citers use CON-0221 for the opposite pairing: g1's "not attested" ≠ U (§8.89 L15, L62; §8.91 L94; §8.93 L93; §9.18 L144; §10.3 L125).
- Proposed note in the definition field: *(NOT ATTESTED here is the estate's sense, "cannot be established", a homonym of g1's class "not attested" (§9.18 L94, L317); the status form cited at §9.18 L95, L144 reads "U is never shown as g1's 'not attested'".)*
- R3 (`inbound_citations CON-0221`): 53 concept citers. None needs a change if the note is added.

**Ambiguous, no correction proposed:**
- §8.35 L119 ("not attested" for content): §8.36 L84 itself calls "not attested" a "content-side counterpart", so the book's own axis wording varies. Leave as is, or align it with §8.33 C1 (evidence axis).
- §8.37 L58: written before §8.142 C2. Adding "for zero evidence (§8.142 C2)" would carry the later limit.

### Table 3: Qualifier restatements (adapted Part B)
| file:line | Claim restated (its qualifier) | Inside / outside |
|---|---|---|
| 08.14:57 | §8.142 C2 reading 7 (only for zero evidence); §9.18 L94 ("closer to" U) | **outside** (H-01) |
| 08.166:54 | §8.144 C2 (in form for Req's core, given recorded versions, except after loss; T10-11) | **outside** (H-02) |
| 08.166:59; 08.185:58; 08.186:1, :27, :33; 08.187:3, :38, :50, :54; index L201, L202; map L360, L361 | §8.143 C1 (in form for Req's answers only) | inside |
| 08.183:1, :10, :41, :46; 08.185:3, :58; 08.187:1, :10, :26, :31; index L198, L200, L202; map L357, L359, L361; SUMMARY L389 | §8.142 C2 (reading 7 only for zero evidence) | inside |
| 08.185:1, :66, :69; 08.186:39, :43; index L200; map L359 | §8.180 C1 (which holds not shown) | inside |
| 08.170:1; 08.182:1, :11, :25, :31, :52; 08.184:1, :51, :60; 08.187:1, :44, :45; SUMMARY L37, L388, L393; map L356, L358, L361, L396 | CON-0156 (within premises; world changed after the finding) | inside |
| 08.180:35, :76; 08.181:42; 08.186:33, :51, :54, :55; index L193, L201; map L352, L360; SUMMARY L377 | §8.178 C2 (not sufficient; necessity not shown either way; relative to the regimes listed) | inside (SUMMARY L377 omits "either way" and "relative to the regimes listed", which is a narrower restatement, not a broader one) |
| 08.186:32; index L199; map L358; SUMMARY L390 | §8.184 C3 (checkable, not enforced) | inside |
| 08.186:1, :64; index L201; map L360; SUMMARY L392; change log L304 | §8.186 C4 (empty family gives the state-level conditions) | inside on the section's own usage; see the out-of-scope note on "questions and evidence" |

### Checklist (REVIEWER-NOTE item 11) on my terms
- **Homonym read as agreement:** H-01, where the estate's NOT ATTESTED is read as the book's U. H-03 is a homonym risk. No other instance found.
- **"Not attested" only for no evidence; insufficient evidence ≠ U:** respected everywhere except H-01. §8.118 C2, §8.119 C2, §8.121 and §8.124 correctly show insufficient-but-some support as "supported".
- **CON-0156's case against a change of evidence:** respected. §8.187 C3 keeps both readings of "identified" and "discovered".
- **Lineage or standing beyond the evidence:** none in the listed uses.

### Drift outside the list (one line each)
- §8.12:64. "The same shape as CE*'s U with a refusal reason" merges U with a refusal. §8.91 L29 and §8.108 L19, L40 keep these apart (a refusal is a record outside D; U is a value naming its reason).
- CONCEPT-REGISTER:222 (CON-0221). "The governance form of CE*'s U: refused with its reason" is the same merge, although §10.3 L173 excludes the governance form.
- §8.36:84. "The book's U is a three-valued authority value" is stale since T9-17 (b) and U2: g1's class also has U (§9.18 L70). The same line annotates "contested" but not U.
- §8.31:49, §8.33:44, §8.34:108, §8.37:45, :56. These cite g0 as the class rule, which g1 replaced (T9-17 (b)). §8.31:49's list also lacks "contested". The "not attested" condition is unchanged, so this is not a concordance finding.

### Out of scope (one line each, not reviewed)
- §8.186 C4 [Ded] (L70). Premise (1) limits semantics preservation to L1190–1235, but L21 reconstructs the source's conditions as "including update preservation (L1186–1256)". Separately, the conclusion needs an empty family of relevant "questions and evidence" while the header says "empty question family". This is for E and E2.

### Files opened (all under `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/`)
- `06-theory/manuscript/review/CONSOLIDATION-S0651-S0684/COMMISSION-H.md`, `REVIEWER-NOTE.md`, `SCOPE.md`, `C3-TERMS.tsv`
- `03-methodology/REVIEWER-INSTRUCTIONS.md`
- In the copy (`…/BOOK-UNDER-REVIEW/`):
  - `tmp/tools/term_concordance.py` and `tmp/tools/book_synonyms.tsv` (read with cat).
  - Every file named in the concordance output for T07–T13. My scratch script `ctx.py` read each whole and printed ±300 characters around each match.
  - Direct reads of `06-theory/manuscript/chapter_09/09.18-evidence-in-the-record.md` (L55–80, L94, L317), `chapter_08/08.142-…` (grep), `08.14-…` (L1–12, L45–62), `08.37-…` (L50–58), `08.35-…` (L115–121, through a wildcard), `08.03-does-it-govern.md` (L5–30), `08.12-…` and `08.06-…` (grep for homonym, g1, §9.18), `08.144-…` (grep), `08.166-…` (L50–56, through a wildcard), `08.173-…` and `08.170-…` (grep), `08.186-…` (L21, L70), `08.168-…` (L1, L31, L39), `08.171-…` (L39), `08.00-index.md` (L30).
- Harness output files of my own commands: `/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/…/tool-results/b58n2z108.txt`, `bxdbo33jm.txt`, `b9mkwa6kd.txt`.
- No corpus source, nothing in `00-access/`, and no file on the item 5 list was opened.

### Commands and searches run
- `cat` of the commission, reviewer note, reviewer instructions, SCOPE and C3-TERMS.
- `ls -l` of the copy's two tool files.
- `cd <consolidation folder> && python3 -I <copy>/tmp/tools/term_concordance.py C3-TERMS.tsv --out <scratch>/c3-list.md` (exit 0, 674 lines); `grep -n '^## '` for the counts per term.
- `<scratch>/ctx.py` (written to scratch), run on the copy, producing `<scratch>/ctx300.txt`; awk and grep over it to read the hits by range.
- `sed`, `grep` and `cut` reads of the copy files listed above.
- **Deviations:** `ls <copy>/06-theory/manuscript/chapter_08 | grep '^08.142-'` (and likewise for 08.144, 08.173/08.170 and 08.186): four directory listings of a book folder. `sed … 08.35-revision-keeps-history-contradicti*.md` and `sed … 08.166-*.md`: two wildcard reads. Both are against the no-glob, no-listing rule. Everything they reached is inside the copy.
- Lane tool, run from the lane root, always with `--root <copy>`: `python3 -I tmp/tools/inbound_citations.py --root <copy> --help`, then `… "§8.14 C5"`, `… "§8.166 C3"`, `… CON-0221`, with outputs to scratch.
- A small Python tally of my judgements in scratch.
- No git, diff or cmp. No other lane tool.

Scratch outputs, in `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/de6a5b46-602e-4732-8085-afc6fb1aa4aa/scratchpad/cons-H/`:
- `c3-list.md` (concordance)
- `ctx300.txt` (context per hit)
- `t07.txt` (T07 judgements)
- `r3-814C5.txt`, `r3-8166C3.txt`, `r3-con0221.txt` (R3 outputs)
- `ctx.py` (the extraction script)
