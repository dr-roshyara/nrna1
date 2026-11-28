C119 REVIEW REPORT

Window reviewer W (Opus), transition review, step 2. Before step 2 I re-read my saved inventory and confirmed its sha256 matches `SHA256-STEP1.txt` (8c9bb290…666d). Independence here is process independence, not personal independence: I share a model family with the corpus's authors.

## 1. Assessment
- **C3 and §8.113.3 are reliable in direction.** Their book homes resolve: 89 § references resolved, 0 unresolved, 0 duplicate section numbers. All verbatim quotes are exact except one.
- **C1 restates the warrant reading correctly, but goes too far twice:**
  - its paraphrase of the settled evidence-class rule g1 drops the "surely live" and "possibly live" qualifiers, which makes one conclusion false;
  - it presents as settled a choice that the book (§8.111 C1) leaves to the Principal.
- **Largest risk: three unqualified claims.**
  - C2's "D never infers identity" has a counterexample inside D.
  - C4's "a new member changes the primitive set" holds only if the member enters D's record.
  - C3's "agreement" with the estate's fallback skips the fallback's stated precondition.

## 2. Findings

| W-nn | Sev. | R/N | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| W-01 | high | N | C1: "As a requirement (L3715), the family of guard decided against … *Not open in the book*" | T9-20 decided a guard on **adoption**, i.e. on standing (§9.18 L221; THEORY-MAP L483). §8.111 C1 L28 sets the precedent of two readings: *as a display rule* a stricter grade "would be a new version g of g1, which is the Principal's to decide"; *as an admission guard* it falls under T9-20. A rule that a support counts toward g1 only if it names its bridge is the first reading, so it is open and belongs to the Principal. | Split as §8.111 C1 does: the admission-guard reading is decided (T9-20); the W-side reading (a new version g) is the Principal's choice and still open. Delete "Not open in the book". | §8.00 L128 (index row "as a requirement the guard family decided against"); §8.99 L159 |
| W-02 | high | N | C1: "g1 is existential: an item is supported once some support is live and no refutation is live … so agreeing entries do not raise the class" | The settled rule says "some support **surely** live and no refutation **possibly** live" (§8.111 C1 L28; §9.18 L146, T9-17 (b)). Counterexample: one support that is only possibly live, with no refutation, gives U. Adding a second support that is surely live gives "supported". So an agreeing entry can lift the class from U to supported. | Quote g1 with its qualifiers. Restate the conclusion as: "agreeing entries add no grade; a further support can only resolve a U". Keep "independence not carried". | §8.00 L128; §8.99 L159 |
| W-03 | normal | N | C1: coherence across independent representations | S0430 assumes that ADR, code, tests and runtime are independent (L3579, L924) without checking. The book's lineage rule says a copied source adds nothing (CON-0128; §8.6 C4; §8.106.3 L61: "one generating lineage is not independent support"). C1 records only that D has no counterpart. | Add: *disagreement* with the source's premise. Documentation derived from code shares its lineage (CON-0128). | — |
| W-04 | high | N | C2: "D never infers identity"; plain language: "The book's record never infers sameness"; "*Agreement in effect, by absence*" | (a) D **derives act identity from fields** (§9.16 L93; §9.6 K2). §8.109's own lineage notes "the book derives *entry* identity from fields". (b) Calling it "agreement by absence" hides a vacuous pass: an empty kernel or a refuse-all kernel also never infers identity. This is exactly §8.109 C1's "met vacuously … not reached". | Retitle: "item identity and meaning-identity are not decided in D (not reached; met vacuously); entry identity is derived from recorded fields, not from behaviour". Name the pass vacuous, as §8.109 C1 does. | §8.00 L128 ("identity never inferred in D"); §8.99 L159 |
| W-05 | high | R | C3: "S0431 enters the STOP … which is the fallback S0427 L35 described. *Agreement*" | S0427 L35 says the act is "`84e5c1f7`'s own. **If that session is unavailable**, Governance can record the `STOP` **on the human's direction** … a disclosed fallback, not the default." S0431 states neither condition. Its human act is "Start independent re-verification" (L13). It reactivates the same session at seq 10 (L35) and asks it for "no further work". | Change to "agreement in form": the fallback was used while its precondition (the session unavailable) is not stated, and the direction is read from option 1 (S0431 L13). | — |
| W-06 | normal | R | C3 title and Int: "in form, a declared transcription (signed-as-other)" | Signed-as-other means the entry "verifies under a key bound to another party" (§9.15 L50, L104). The estate's entries are unsigned: identities are "self-declared and NOT attestable" (§9.15 L105). Whether the recorder is the signing party is kept open (§9.13 L51; R6). By what the record shows, seq 9 is *unsigned, recorder ≠ actor*, which rests on L1a and L1b. The trust conclusion stands; only the mode label is wrong. | Change to "a declared transcription in practice (§9.15 L110); in D's modes unsigned with recorder ≠ actor (L105); signed-as-other only if the transcriber's key verifies it". | title L1; §8.113 L23; §8.00 L128 |
| W-07 | normal | R | §8.113.5, C3 challenge answer | The answer is **inadequate: a premise is missing.** It does not meet the book's own rule that a transcription "records an act that was given and may not be supplied by the transcriber" (S0095 L141, §9.15 L212). S0431 says the lane "never recorded its own STOP" (L19); what the lane gave was a completion report, not a STOP. | State the premise: the completion report is read as the actor's affirmation of the STOP's content (the affirmation branch), and the STOP's form is supplied under the fallback (W-05). | — |
| W-08 | normal | R | C3: "Four bars (L45) against S0428's five … *Change within one day*" | S0431 L43 describes the **same** prompt (S0428, as §8.113's own lineage says) as carrying "the four bars". The prompt lists five; the fifth is PO/ARB at S0428 L25. This is an inconsistency within one recorder's account of one file, not a change over time. | Restate as: "record inconsistency (Obs): S0431 says four; the prompt lists five". | — |
| W-09 | normal | R | C3: "restates §8.06 C1–C2 (a check cannot share the producer's lineage)" | §8.06 C2 is differential testing. The matching point is §8.06 C1's scope-authorship factor: "independent of the implementation — yes; independent of the commission — no" (S0164 L1789). S0431's fourth bar, "the Governance process that scoped this repair", is that factor. | Home: §8.06 C1 (scope authorship). | — |
| W-10 | high | N | C4: "'a new member changes contents, not extent' is, in the book's terms, a change of the primitive set" | (a) This holds only if the member enters D's record as a field or a kind. C-18's options with no amendment (S0432 L38: EvidenceLink, History, infrastructure, out of scope) add nothing to D; History is already Q2's record. (b) D's kinds are act kinds (§9.13.2), so "kinds-like aggregates" is asserted, not argued. (c) Three items are left out: the hidden premise at L25 (the new member is not itself an aggregate), the tension between L10 and L21 (port obligations are inside the extent, yet the ACL obligation is "outside the boundary"), and S0392 (B) L786, "not make Kernel synonymous with the aggregate" (§8.102). | Make it conditional: "if the member were added to D as a field or kind". Name (b) and (c) as record observations. | §8.00 L128 ("in D a new field changes the primitive set") |
| W-11 | normal | N | C4: "a law version is a property of the act" agrees with §1.17.5 L131 | In D the rule version is a query input u (§9.10 L33), and no act kind has a version field (§9.13 L28–31). | Agreement with Ch. 1's reading; in D, only in part. | — |
| W-12 | normal | R | §8.113.3, S0431 | Missing from the section: (1) "CLOSED" in the title and §2 (L1, L15) against the fold's "`implementation` `ACTIVE` (as predecessor only)" (L37). (2) The sticky STOPPED state that only a CONTINUATION exits (L29), which restates §8.77 C3's R3 note (S0348). S0431 L37 also supplies what that note says is "not reported": the lane's state after the STOP. (3) "`verification` `HANDED_OFF`" (L37) with no appointment and so no receiver. | Add one line each, plus an R3 note on §8.77 C3. | §8.77 L76 |
| W-13 | normal | R | §8.113.3, S0430 | Missing from the section: (1) incoherence "should produce an observation, not be silently reconciled" (L987–1012). Against §8.37 C4 and §8.36 C4 (ii), where a conflict between non-rule items is "neither recorded nor reported", this is a disagreement. (2) Four status vocabularies that do not match one another (L1370–1382, L2077–2087, L2236–2243, L2259–2283): the same drift §8.112 noted for S0429 (C118 W-11). (3) Invariance testing (L1761–1781). (4) The maturity progression (L1960–1976). | Add lines; mark (1) as *disagreement* and (2) as drift (Obs). | — |
| W-14 | normal | N | Lineage, homonyms | Within this window, S0430's "Kernel" (a set of minimal concepts, L2023, L3040) and S0432's "Kernel" (aggregates plus a gate, L9) are two of the four senses at §10.1 L28 / §8.103 L66. S0430's "organizational invariance" (sameness across substrates) is not an invariant in the DDD sense. | Add both to the homonym list. | — |
| W-15 | normal | N | Role tags C1, C2 | Each is tagged "supporting/viewpoint" only, though each carries a source report (a record of the estate). §8.112 C2 was split for exactly this (C118 W-14). | Tag as: "the report, record of the estate; the mapping, supporting/viewpoint". | §8.00 L128 |
| W-16 | normal | R | Index row | C3 and C4 are tagged "application" without the split given in their headings (C118 W-13). | Split the tags in the row. | §8.00 L128 |
| W-17 | normal | R | §8.113.3, kernel-list line (L77) | The mapping ("as §8.112 C1's index") carries no role. In §8.112 C1 the same mapping is "application, to one design candidate". | Add the role "application". | — |
| W-18 | normal | R | C3 roles | C3's restatements (§8.06 C1, §8.100 C4, §8.06 from the other side) are supporting/viewpoint: they could be dropped without any core claim changing. They are not application. | Split the role tag. | — |
| W-19 | normal | R | §8.113.3 L76, quote | "not necessarily a linear lifecycle" is not verbatim. S0430 L2286 reads "not necessarily **be** a linear lifecycle". | Correct the quote or mark it "in meaning". | — |
| W-20 | normal | R | Lineage, the earlier-use correction | (1) The register row CON-0193 also lists S0431 as evidence. (2) "§9.15 L8" does not give the read section "L12–24"; L217 does. | Add CON-0193 to the earlier uses; cite L217 for L12–24. | — |
| W-21 | normal | R | STAGE-TIMES record (K5) | The title "C119 (S0430, S0432)" omits S0431. The drafting interval, 05:50:17–05:53:54 (3 min 37 s), is labelled "read + draft" for 3,945 lines read whole. | Correct the title. Say what the interval measures. | — |

**Counts:** 21 findings, 0 critical and 5 high (W-01, W-02, W-04, W-05, W-10). By R/N: **R = 13** (W-05 to W-09, W-12, W-13, W-16 to W-21) and **N = 8** (W-01 to W-04, W-10, W-11, W-14, W-15). **Role-tag findings: 4** (W-15 to W-18).

## 3. Verdicts
- **C1: PROVISIONAL.** The warrant-fork reading holds. It needs W-01 (two readings) and W-02 (g1's qualifiers).
- **C2: INVALID as stated, because of the unqualified "never" (W-04).** Narrowed to item identity and meaning-identity, and named a vacuous pass, it is VALIDATED as a restatement of §8.109 C1.
- **C3: PROVISIONAL.** The trust reading (L1b, plus L1a in the affirmation branch) holds; the mode label (W-06), the fallback agreement (W-05) and the bars (W-08) need correction.
- **C4: PROVISIONAL.** Conditional, not unconditional (W-10, W-11).
- **§8.113.3, S0430: VALIDATED** line by line, apart from W-17 and W-19; coverage gaps in W-13.
- **§8.113.3, S0431: PROVISIONAL** (W-12).
- **§8.113.3, S0432: VALIDATED.**

## 4. Coverage against my inventory
- **COVERED:**
  - S0430 items 1–9, 11, 12 (in part), 13 (the ladder only), 14–16;
  - S0431 items 1–4, 6, 7, 9, 10, 11 (as reported);
  - S0432 items 1–3 and 5–8.
- **JUSTIFIABLY EXCLUDED:** the Wave tables and orderings, which belong to the estate's adjudication.
- **DISTORTED:**
  - S0430 item 10 (independence; W-02, W-03);
  - S0431 L43 against S0428 (W-08);
  - the fallback (W-05).
- **MISSING:**
  - S0430's status vocabularies, incoherence → observation, and invariance testing (W-13);
  - S0431's CLOSED against ACTIVE, STOPPED and HANDED_OFF (W-12);
  - S0432's hidden premise at L25 and the tension between L10 and L21 (W-10 (c)).
- **No new topic or fork.** For the open warrant fork, W-01 adds the W-side "version g" reading as a sub-option; it is not new, being §8.111 C1's.
- **Lineage:** the one-voice reading of S0430 is supported by S0430 itself (L1, L3656, L3753). The disclosed reading-order deviation has no effect on content, since S0432 does not depend on S0431.

## 5. Summary
1. §8.113 adds no concept. Its mappings are mostly sound and well homed.
2. Three claims are stronger than their evidence: C2's "never" (W-04), C4's primitive change (W-10), and C3's "agreement" with the estate's fallback (W-05).
3. C1 misstates g1's modal qualifiers (W-02), and closes a version-g question that belongs to the Principal (W-01).
4. Role tags repeat the split defects already found in C118 (W-15 to W-18).
5. The S0431 omissions (W-12) supply facts §8.77 C3's R3 note says are unreported.
6. No critical finding; no question for the Principal beyond W-01, which is already the Principal's under U2.

## Appendix and limits
- **R2** (`undefined_terms.py --no-corpus --scope 08.113`): 0 tier-A candidates in scope; 54 tier D in scope, judged one by one.
  - "iswherethe" and "stateabout" are tokens produced from the quoted damaged source text, not book terms.
  - "extent", "bridging"/"bridge" and "coherence" are source terms, defined in place (L24, C1).
  - "meaning-identity" and "warrant" are defined elsewhere (§8.109, §8.37).
  - The rest are ordinary words. No R2 defect.
- **K7** (`mechanical_checks.py --files` on the scratch copy of §8.113): 89 resolved, 0 unresolved, 0 duplicates. STEP8 records 74; the difference comes from text added since.
- **R3** (`inbound_citations.py` on §8.113 C1–C4): one section-level citation only (§8.99 L159), plus the index row §8.00 L128.
- **Quote check by hand:** 34 quoted strings in §8.113 checked with `grep -F` against S0430, S0431 and S0432. All exact except W-19. "Same behavior ≠ same meaning" renders a code block spread over lines L432–434; acceptable.
- **Not read:** the role proposal (I relied on the brief's summary of the criteria), S0429, and the four copy-list corpus files S0410, S0413, S0424 and S0426. Those four are on `COPY-LIST-STEP2.txt` but not among the files the brief lets me open, so I neither copied nor opened them. Please reconcile the two lists.
- **Deviations (disclosed):**
  1. I first ran the four tools with `--help` on the scratch copy. `undefined_terms.py` has no help mode, so it ran without `--no-corpus`. Its REPO path resolved to the scratch copy, so it could read only the copied allowed list and the copied S0427 and S0428. It printed nothing in that call, and I used nothing from it. My attempt to stop the run with `pkill` exited with code 144.
  2. I did not fully check §1.14.4-12, §8.104 C2, §8.26 C3, §8.20 C13, §8.98 C2 or §8.38 C6 beyond their heading lines.

## Files opened
- …/review/C119-S0430-S0432/BRIEF-W-STEP2.md; STEP8-AND-CHECKS.md; STAGE-TIMES.md; COPY-LIST-STEP2.txt (wc, cat, sed); SHA256-STEP1.txt; STEP1-INVENTORY.md (sha256, L1–30 and its headings)
- …/06-theory/manuscript/chapter_08/08.113-….md (whole); 08.112-….md (whole); 08.00-index.md (grep, row L128)
- Excerpts by sed or grep:
  - chapter_09: 09.13 (L28–32, L48–54, L127–131, grep), 09.15 (L8, L46–52, L98–132, L210–220, grep, headings), 09.18 (L55–60, L111–112, L140–152, grep, headings), 09.10 (L33, grep), 09.12 (L29, grep), 09.16 (L93), 09.22 (§9.22.6);
  - chapter_08: 08.77 (grep, L76–80), 08.106 (grep), 08.109 (grep), 08.111 (grep), 08.37 (grep), 08.88 (grep), 08.102 (L25–32, grep), 08.103 (L66, grep), 08.100 (L64–73, grep), 08.06 (L32–40, grep), 08.20, 08.108, 08.101, 08.38, 08.98 (heading greps);
  - chapter_01: 01.02 (head, grep), 01.05 (head), 01.14 (grep), 01.17 (L131, grep).
- 06-theory/THEORY-MAP.md (grep "warrant"); 06-theory/CONCEPT-REGISTER.tsv (grep CON-0128, CON-0193); chapter_09/TODO.md (grep T9-20)
- Corpus, for checking: S0430, S0431 and S0432 (`grep -F` quote checks, `sed -n 2286p` of S0430); S0427 (L30–40, grep); S0428 (L19–27, grep)
- CORPUS-ALLOWED.tsv: only `grep -n -F` for named filenames and `grep -P "\tS042[89]\t"`
- Scratch: /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/c119-w/c119-w-r2.txt; the copy is under …/scratchpad/c119-w/copy/

## Commands and searches run
1. `wc -l`, `cat`, `sha256sum` on the C119 folder files; `grep -c .` and `grep -n -v "chapter_"` on the copy list; `sed -n` on copy-list lines.
2. `wc -l` on §8.112, §8.113 and §8.00; `grep -n "08.113\|8\.113"` in §8.00.
3. The `sed` and `grep` calls listed above on the named book files (each by full path).
4. `grep -n -F` for eight source filenames, and `grep -n -P` for S0428 and S0429, in CORPUS-ALLOWED.tsv.
5. A copy loop over COPY-LIST-STEP2.txt, one file at a time, skipping four corpus files: 275 files copied.
6. `python3 -I <tool> --help` for undefined_terms, mechanical_checks, inbound_citations and quote_anchor_check (the deviation above); `pkill -f` on the undefined_terms run; `pgrep`.
7. `grep` on the scratch copies of undefined_terms.py, mechanical_checks.py and inbound_citations.py (reading their usage).
8. `undefined_terms.py --no-corpus --scope 08.113` → c119-w-r2.txt; `mechanical_checks.py --files <scratch §8.113>`; `inbound_citations.py "§8.113 C1" "§8.113 C2" "§8.113 C3" "§8.113 C4" "§8.113"`.
9. An earlier-use search: `grep -n -E "S0430|S0432|S0431"` over each copied 06-theory file named in the copy list, file by file.
10. Quote checks with `grep -n -F` of 34 strings against S0430, S0431 and S0432.
11. No git commands, no globs, no recursive search, no outside service; nothing edited.
