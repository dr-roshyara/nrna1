# C207 (S0768–S0773): settlement

*2026-12-05 (UTC). The Professor: session nrna1-12, a fresh session continuing from `06-theory/HANDOVER-S0768.md`. Rulebook v1.7; X-7 continued with a series break at C206 (20:00:22Z); the consolidation interval 30 (`review/CONSOLIDATION-INTERVAL.tsv`). The GE: session nrna1-ba. Input: `REVIEW-W1.md` (sha256 `4b894841ad1c3962df809ca1cc1554167f9133bf3d19c5dbc30bd2b12332c3cb`, `SHA256-REVIEW-W1.txt`; saved verbatim by `save_handback.py` from W1's transcript, not retyped), after W1's blind inventory `STEP1-INVENTORY-W1.md` (sha256 `b73f7c2a28186e26c2bec6240ff35ca1a805b06e609859fa3fa624f0e6a36ed1`). Draft: `a3a598d75` (hash from the commit's own output).*

**Status: settled** (W1-01–W1-15; verified by V1 (`VERIFIER-REPORT-V1.md`, sha256 `7518ac9a2e3cba8d4fe8ed8ec69f45bdab57e470d112a15dd29f5b19650484a4`, Sonnet, one verifier under Rulebook v1.7 §6.5 control 2; commission `VERIFIER-COMMISSION-V1.md`, the GE's, `2a6eefa39`): 48 rows, 39 faithful, 9 faithful in part, 0 not faithful; V1's required exact fixes (F1 and F2 in two places each, F3–F5, F6 in two places, F7–F10) applied in its wording, with the optional F11–F16, F14b and F14c (§9), checked by the GE's string check `check_c207_v1_fixes.py` (committed RED `921fb6e25`), no further verification). The verifier was other than the Professor (the editor) and other than reviewer W1. Under the Principal's working practice (1) (issued by 2026-12-03T19:04:20Z, an upper bound), settled status lines are written only in the settlement commit itself.

**Git reliance (question 11 of the step-2 brief; the Principal's decision 2026-12-04T18:03:40Z).** W1 confirmed, with evidence, that §8.201 relies on nothing from git (REVIEW-W1, Appendix C): a grep of §8.201 for git, commit, hashes and dates matched only "Gita", the L3 date and the L25 stamps; the L3 date traced to W10 L3 and WINDOW-NOTES L3; the L3 line counts to `wc` on disk (S0768 1,110 newlines, 1,111 lines by the reading tool's numbering, its last line without a newline); the L25 stamps to the filenames on `CORPUS-ALLOWED.tsv`; "settled" to index rows 212–215 and the settlement status lines; the repeat (L20) to WINDOW-NOTES L9; the STAGE-EVENTS hash underlies nothing in §8.201. The settlement adds no git-derived content to §8.201: the change-log row alone names the draft by the hash taken from the commit's own output.

**Project-rule influence (D-T1, K10):** none found. W1 disclosed its starting context (its role text; the CLAUDE.md files; a git-status snapshot and five commit subjects, including the draft's, which carries no outcome; MCP instructions and the attribution reminder; the dispatch; its step-1 inventory) and used none of it for content.

**Files changed by this settlement** (before and after: `SETTLEMENT-DIFF.txt`, `diff -u` of before-copies taken before the first edit, §7; no git history used):
- `chapter_08/08.201-…md` (§8.201; title restated, filename kept; status line L5);
- `chapter_08/08.00-index.md` (the index row of §8.201 only, file line 216);
- `THEORY-MAP.md` (line 375, the window line, and line 599, the C207 annotation of the open-fork line only);
- `chapter_08/08.99-change-log.md` (C207 row appended, L498);
- `review/C207-S0768-S0773/W10-DEPENDENCY.md` (one appended note) and `WINDOW-NOTES.md` (one sentence corrected on the CC disposition of .1 item 4; three paragraphs added: the settlement deviation, W1's access, the times);
- `review/C207-S0768-S0773/STAGE-EVENTS.tsv` (rows appended).

New in the window folder: this file, `SETTLEMENT-DIFF.txt`, `CHECK-REPORT-SETTLEMENT.md`, `R3-SETTLEMENT.txt`, `EXTRA-QUESTIONS-STEP2.txt`, `BRIEF-W1-STEP1.md`, `BRIEF-W1-STEP2.md`, `COPY-LIST-STEP2.txt`, `STEP1-INVENTORY-W1.md`, `SHA256-STEP1-W1.txt`, `REVIEW-W1.md`, `SHA256-REVIEW-W1.txt`. `CHECK-REPORT.md` was overwritten by a settlement run (§7). `chapter_08/TODO.md` unchanged (a before-copy was taken; not edited: the dimension hierarchy is recorded as an open question in §8.201.4, not as a T8 entry).

**How the edits were made.** Every edit to the book is a single editor edit (Edit tool), an exact-match replacement whose old string occurs once, applied one by one. No script, regex, pattern or sweep edited the book. The window records and the change log were appended to by `printf >>` with the literal path; WINDOW-NOTES by two editor edits.

## 1. Dispositions

All 15 findings accepted, each checked before acceptance against the lines it names: S0768 L400–421 (L419 "but can itself **be expressed by statements**"), L1039–1050, L1001–1005, L1057–1059; S0769 L216–232, L789–792, L954–958, L1365–1377; S0770 L434–437; S0771 L125–130, L248–253, L353–363, L373–383; S0772 L255–259; S0773 L1–8, L380–390; the homes §8.192 C2 (L38, "consistent with the composition, not derived from it"; the phrase "motivated, not derived" W1 also gives is not in §8.192 and is not used), §8.198 (no "reading discipline" in the file: the draft's phrase was unsupported), §8.200 C4 (L65: M_t withdrawn, "the candidates moved to Lord").

| W-nn | Sev | Class (reviewer's) | Disposition | Resolved where |
|---|---|---|---|---|
| W1-01 | high | missed home | accepted | C3 header and *Termination and Zero*; title; .6 (new item); index; map 375 (E-01, E-18, E-19, E-21, E-38, I-3, M-1) |
| W1-02 | high | other | accepted | C1 header and *Relationship*; title; .1 item 1; .4 challenge C1; .6 item 1; index; map 375 (E-01, E-03, E-08, E-11, E-33, E-36, I-1, M-1) |
| W1-03 | high | other | accepted | C2 header and *Lord and the chain of sets*; .2 (v) withdrawn; title; .4 challenge C2; index; map 375 (E-01, E-05, E-12, E-14, E-33, I-2, M-1) |
| W1-04 | high | home misapplied or source narrowed | accepted | C4 header and *Ownership and replaceability*; .1 item 4; .4 fork entry and challenge C4; .6 item 5; title; index; map 375, 599 (E-01, E-04, E-24, E-27, E-28, E-29, E-30, E-34, E-37, I-3, M-1, M-2) |
| W1-05 | high | dropped qualifier | accepted | C4 header and body; .1 item 4; title; index; map 375, 599; WINDOW-NOTES CC disposition (E-01, E-04, E-24, E-26, E-37, I-3, M-1, M-2, N-2) |
| W1-06 | normal | home misapplied or source narrowed | accepted | C3 header and *Parsing produces no knowledge* (S0771 L363 cited, not L355, where the line stands); title; index; map 375 (with §8.65 C2's qualification restored) (E-01, E-17, E-20, I-2, M-1) |
| W1-07 | normal | missed home | accepted, wording narrowed | C1 header and *Dimension, value, statement*; title; .1 item 1; index; map 375 (§8.192 C2's own words only) (E-01, E-03, E-08, E-09, I-1, M-1) |
| W1-08 | normal | other | accepted | index row; title (the definition a refinement of §8.192 C1) (E-01, I-1, M-1) |
| W1-09 | normal | other | accepted | .2 (xvii)–(xix); Across; C3 *Termination and Zero*, *Kinds kept apart* (E-06, E-07, E-21, E-22) |
| W1-10 | normal | other | accepted | C1 header and *Origin of dimensions* (rival reading; contribution); .4 new entry; index; map 375 (E-08, E-10, E-31, I-1, M-1) |
| W1-11 | normal | other | accepted | .4 S-18 entry; index; map 375 (E-32, I-4, M-1) |
| W1-12 | normal | other (role tag) | accepted | C4 role tags; .5 split into two lines (E-25, E-35) |
| W1-13 | normal | home misapplied or source narrowed | accepted | C2 header and *A capability; the Sārathi* (§8.191 C3) (E-13, E-15) |
| W1-14 | normal | overstated lineage | accepted | C3 *Lineage*; .2 Across (E-07, E-23) |
| W1-15 | normal | other (record) | accepted | W10 appended note (N-1) |

## 2. Change record (§6.5 (1))

Tags: E-nn §8.201; I-n the index row of §8.201 (file line 216); M-n THEORY-MAP lines 375 and 599; N-n other files. Origin "W1" where W1's correction is followed in substance and wording; "W1 (substance); Professor (wording)" where the wording is the Professor's; "Professor" where the edit is the Professor's own. Lines are those of the settled text. Rewritten in this table form at the GE's request (23:09:09Z); the bullet list it replaces carried the same tags E-01–E-38, E-23 among them (C3 *Lineage*), and no tag is renumbered.

| Tag | Finding | What and where | Origin | Read before editing | Qualifier carried |
|---|---|---|---|---|---|
| E-01 | W1-08; W1-07; W1-02; W1-03; W1-06; W1-01; W1-04; W1-05 | Title (L1): "a dimension "a semantic axis" a refinement within the line (§8.192 C1), with Dimension ≠ Statement ≠ Value a restatement within the line, asserted, not derived (§8.192 C2; §8.199 C4)"; "the third part's relationship check not instantiated by its own example, its formula not expressing its requirement [Ded, from the file's own terms]"; "D^known ⊆ D^candidate ⊆ D^possible ⊆ 𝒟 asserted, not derived, holding if the known dimensions are the adopted ones and observation expands the candidates [Int]"; "Parsing ≠ Observation ≠ Knowledge a refinement within the line of Semantic parsing ≠ Epistemic validation (§8.191 C4), with §8.65 C2's qualification, adding dimension discovery between parse and knowledge"; "S0771's Zero a source of candidate dimensions against S0767's Zero, which names an unrepresented dimension only as a known candidate (§8.200 C4), a tension within the line [Int]"; "KnowledgeOS owning semantic reconstruction with parsers replaceable, a design candidate, not adopted, the parser compatible with both branches of the open fork of the semantic interpreter (§8.70 C5), the capability "a core KnowledgeOS responsibility" against S0310's compiler outside the core (§8.65 C5), the fork open [Int]" (three edits) | W1 (substance); Professor (wording) | as E-08, E-12, E-17, E-19, E-24 | "asserted, not derived"; "[Ded, from the file's own terms]"; "[Int]"; "not adopted" |
| E-02 | status | Status line (L5): "**drafted** (window C207; reviewed W1; settlement edits applied, awaiting verifier V1)" | Professor | — | — |
| E-03 | W1-07; W1-02 | .1 item 1 (L9): "where it is stated, not derived"; "that does not say what the check requires" | W1 (substance); Professor (wording) | §8.192 L38 | "stated, not derived" |
| E-04 | W1-05; W1-04 | .1 item 4 (L12): "**The files propose that the system own this work, while the parsers stay replaceable; a proposal, not adopted.**"; "For the parser these files fit either answer; for the reconstruction itself they say it is a core responsibility of KnowledgeOS, where an earlier file kept the interpreter outside the core. The question stays open." | W1 (substance); Professor (wording) | S0773 L1–8 | "a proposal, not adopted" |
| E-05 | W1-03 | .2 Tensions (v) (L24): "Withdrawn at settlement (W1-03): S0769's D^known ⊆ D^candidate (L1137–1143) is no tension with its example; "observation can recursively expand the candidate set" (L1369)." | W1 | S0769 L1365–1377 | — |
| E-06 | W1-09 | .2 Tensions (xvii)–(xix) (L24): Moral_Obligation by Lord (S0769 L791) and from D_Zero (S0771 L250–252); "effectively **semantic dimensions of an event or statement**" (S0770 L436) against SemanticRole ≠ CandidateDimension ≠ Dimension (S0771 L1048–1056); seven sources with D_O (S0769 L559–642) against six without it (S0771 L129) | W1 | S0769 L789–792; S0770 L434–437; S0771 L125–130, L248–253 | — |
| E-07 | W1-14; W1-09 | .2 Across (L25): "S0771 formalises an analysis it does not name ("I have read the analysis.", L5), S0770's by content"; "Across the files the assignments of a dimension to its source and of a role to a dimension differ ((xvii)–(xix))." (two edits) | W1 (substance); Professor (wording) | S0771 L1–12 | "by content" |
| E-08 | W1-07; W1-02; W1-10 | C1 header (L29): "asserted, not derived, as §8.192 C2 holds for S0713 ("consistent with the composition, not derived from it")"; "not instantiated by its own example: its formula asks one D and one V for both participants and the example gives two dimensions and two values; the formula, met by any value the two participants share and not naming the relationship type, does not express the requirement it states [Ded, from the file's own terms]; the verdict "not reducible to statements" (L1049) compatible with the requirement on the file's own distinction, a relationship expressible by statements but ≠ Statement (L404–421) [Int]"; "or values as the leaves of sub-dimensions on a rival reading, the hierarchy itself an open question (.4)" (two edits) | W1 (substance); Professor (wording) | S0768 L400–421, L1039–1050; §8.192 L38 | "asserted, not derived"; "[Ded, from the file's own terms]"; "[Int]" |
| E-09 | W1-07 | C1 *Dimension, value, statement* (L31): "as there, the distinction is asserted, not derived (§8.192 C2: "consistent with the composition, not derived from it")" | W1 (substance); Professor (wording) | §8.192 L38 | "asserted, not derived" |
| E-10 | W1-10 | C1 *Origin of dimensions* (L33): "A rival reading, a tree of sub-dimensions whose leaves are values, removes the tension for the leaves but not for Elder, a value of Status (L845) and a leaf of Social_Relationship (L996). The hierarchy itself, "Dimensions can form hierarchies." (L1001) and "The space of dimensions has structure. It is not just a flat set." (L1005), left open by the file (L1059), is a contribution with no home in the book; recorded as an open question (.4)." | W1 (substance); Professor (wording) | S0768 L1001–1005, L1057–1059 | — |
| E-11 | W1-02 | C1 *Relationship* (L36): "The formula is met by any value the two participants share, and Relationship_Type does not occur in it, so it does not express the requirement it states [Ded, from the file's own terms]. The verdict … is compatible with the requirement on the file's own distinction, a relationship ≠ Statement "but can itself **be expressed by statements**" (L419): expressible, not reducible [Int]" (was "denies what the requirement asserts") | W1 | S0768 L400–421, L1039–1050 | "[Ded, from the file's own terms]"; "[Int]" |
| E-12 | W1-03 | C2 header (L41): "asserted, not derived: it follows if the known dimensions are the adopted ones (L954–958), the candidate set expanded by observation (L1369–1375), and the file's example, Relationship_To_Arjuna observed and not represented (L218–230; L254; L1082), is no instance against it [Int]" (was "against the file's own Relationship_To_Arjuna … a tension within the file") | W1 | S0769 L216–232, L954–958, L1365–1377 | "asserted, not derived"; "[Int]" |
| E-13 | W1-13 | C2 header (L41): "the book mapping dimension discovery as a pipeline, parsing a proposal (§8.191 C3)" (was ""capability" a function of the system (§8.198 C1)") | W1 | §8.198 (no "reading discipline"); §8.191 C3 (header) | "a proposal" |
| E-14 | W1-03 | C2 *Lord and the chain of sets* (L46): "It follows if the known dimensions are the adopted ones, drawn from the candidates (L954–958), and "observation can recursively expand the candidate set" (L1369; Refine, L1375). … is observed and not represented, so not known, and is no instance against it. The inclusion is asserted, not derived (.2, (v), withdrawn at settlement)." | W1 | as E-12 | "asserted, not derived" |
| E-15 | W1-13 | C2 *A capability; the Sārathi* (L48): "the book maps dimension discovery as a pipeline, parsing a proposal (§8.191 C3)" | W1 | as E-13 | "a proposal" |
| E-16 | W1 Appendix E (first point) | C2 *Part 2* (L49): "a relationship whose value the Knower already held" (was "a dimension the Knower already held") | W1 | S0769 L776–779 | — |
| E-17 | W1-06 | C3 header (L54): "a refinement within the line of S0711's … adding dimension discovery between parse and knowledge and observation as what validates (S0770 L195; S0771 L363) … [Int]" (was "a restatement within the line") | W1 | S0771 L353–363 | "[Int]" |
| E-18 | W1-01 | C3 header (L54): "where Zero is S0767's, naming an unrepresented dimension only as a known candidate (§8.200 C4)" | W1 (substance); Professor (wording) | §8.200 L65 | "where Zero is S0767's" |
| E-19 | W1-01 | C3 header (L54): "Invariant 4's Z(K) → Candidates and D_Zero's Moral_Obligation, "Zero detects unrepresented dimension" (L129; L250–252; L379), against S0767's Zero, which names an unrepresented dimension only as a known candidate, the candidates moved to Lord (§8.200 C4), and against S0769's Lord suggesting Moral_Obligation (S0769 L791), a tension within the line [Int]" | W1 | S0771 L125–130, L248–253, L373–383; S0769 L789–792; §8.200 L65 | "[Int]" |
| E-20 | W1-06 | C3 *Parsing produces no knowledge* (L56): "and "Discovery produces candidates. Validation requires observation/investigation." (L363): *a refinement within the line* … adding dimension discovery between parse and knowledge and observation as what validates" | W1 | S0771 L353–363 | — |
| E-21 | W1-01 | C3 *Termination and Zero* (L60): "Where Zero is S0767's, naming an unrepresented dimension only as a known candidate (§8.200 C4), Z(K_t) = ∅ means no known gap"; "Invariant 4 also makes Zero a source of candidates, Z(K) → Candidates (L379) … *a tension within the line* (.2, (xvii)). The termination reading above holds for S0767's Zero, not for S0771's." (two edits) | W1 | as E-19 | "holds for S0767's Zero, not for S0771's" |
| E-22 | W1-09 | C3 *Kinds kept apart; the statement* (L62): "against the window's own questions "effectively **semantic dimensions of an event or statement**" (S0770 L436) (.2, (xviii))" | W1 | S0770 L434–437 | — |
| E-23 | W1-14 | C3 *Lineage* (L64): "S0771 formalises an analysis it does not name ("I have read the analysis.", L5), which matches S0770's by content, a presumption of shared lineage, and its reply answers "the two uploaded analyses" (L886), by content S0771's own first two parts." (was "S0771 formalises S0770's analysis and answers it.") | W1 | S0771 L1–12, L880–888 | "by content"; "a presumption" |
| E-24 | W1-04; W1-05 | C4 header (L67): "a design candidate, not adopted, … for the parser compatible with both branches … nearest S0321's normalizer, "the replaceable mechanism behind" a stable port (§8.70 C5); for the interpreter capability, Reconstruct(Q, C, K) → S (S0773 L188), "a core KnowledgeOS responsibility" (S0773 L5) and a "Native KnowledgeOS capability" (S0773 L386; …), against S0310's compiler outside the core, "**not being KnowledgeOS itself**" (§8.65 C5), a design candidate, not adopted; whether "core" means a core domain is not stated; the fork stays open [Int]" (was "whether in its core or a supporting context not stated") | W1 | S0773 L1–8, L380–390; S0772 L255–259; §8.65 L156–170; map L599 (C77) | "not adopted"; "[Int]" |
| E-25 | W1-12 | C4 role tags (L67): "the recommendation table, application, to the adviser's design candidates; the Rust sketches, supporting device (example)" | W1 | role criteria (rule A) | — |
| E-26 | W1-05 | C4 *Ownership and replaceability* (L69): "The files propose that KnowledgeOS own the semantic reconstruction capability, a design candidate, *not adopted*" | W1 | — | "not adopted" |
| E-27 | W1-04 | C4 *Ownership and replaceability* (L69): "the fork, as §8.70 C5 holds, concerns the interpreter M(E, C), not the replaceable normalizer. For the interpreter capability … the files take a side: "the semantic reconstruction capability as a core KnowledgeOS responsibility" (S0773 L5) … argued from Zero's and the Sārathi's work, which "cannot sensibly belong to an external parser" (S0772 L218–251) … a design candidate, *not adopted*. Whether "core" means a core domain in the DDD sense is not stated. The fork stays open." | W1 (substance); Professor (wording) | as E-24; S0772 L218–251 | "not adopted"; "not stated" |
| E-28 | W1-04 (quotation) | C4 header (L67): "(S0773 L386; "native KnowledgeOS capabilities", S0772 L259)" | Professor | S0772 L255–259 | — |
| E-29 | W1-04 (quotation) | C4 *Ownership and replaceability* (L69): as E-28 | Professor | as E-28 | — |
| E-30 | W1-04 | .4 open fork (L83): "the reconstruction capability as "a core KnowledgeOS responsibility" (S0773 L5), against S0310's outside the core, a design candidate, not adopted (C4). Input; not decided." | W1 | as E-24 | "not adopted"; "not decided" |
| E-31 | W1-10 | .4 new entry (L84): "**Dimension hierarchies** (S0768 L258–265, L985–1005; open at L1059) … No home in the book; input, not homed here." | W1 (substance); Professor (wording) | as E-10 | "input" |
| E-32 | W1-11 | .4 S-18 (L88): "U(Q) uniting a tree, a role set and a lookup (S0771 L718), 𝓜 applied to a tree (L781) and S0773's ∈ and ⊂ for one relation (L27, L41, L362, L376) (C3, C4). Input." | W1 | — | "Input" |
| E-33 | W1-02; W1-03 | .4 challenges C1, C2 (L90): second rival for C1 "granted: the contradiction first drawn is withdrawn; it needed the hidden premise that expressible means reducible, which the file denies"; C2 "granted: the file states it … the tension first drawn is withdrawn; the inclusion stays asserted, not derived" | W1 | as E-08, E-12 | "asserted, not derived" |
| E-34 | W1-04; W1 §3 (𝓜) | .4 challenge C4 and 𝓜 (L90): "granted in part … not granted as a decision … The first record … is withdrawn."; "𝓜 … on the premise 𝒯 ≠ 𝒦_roles (L50; L771; L781), valid as written; not challenged at the draft, checked by W1." | W1 (substance); Professor (wording) | as E-24 | "not granted as a decision" |
| E-35 | W1-12 | .5 (L98–99): two lines, "The Rust sketches and Tree-sitter (S0773 L411–690): implementation technology, supporting device (example)" and "The recommendation table (S0773 L692–719): application, to the adviser's design candidates; home C4 (LLM ≠ Knowledge)." | W1 | — | — |
| E-36 | W1-02 | .6 item 1 (L103): "and the formula does not express the requirement" (was "and its verdict denies the requirement") | W1 | as E-11 | "[Ded, from the file's own terms]" |
| E-37 | W1-04; W1-05 | .6 item 5 (L107): "they leave the parser's deployment open and propose the capability as a core responsibility, a design candidate, not adopted" | W1 | as E-24 | "not adopted" |
| E-38 | W1-01 | .6 new item (L108): "that S0771's termination at Z(K_t) = ∅ reads as "no known gap" with S0771's own Zero; it does only with S0767's" | W1 | as E-19 | "[Int]" |
| I-1 | status; W1-08; W1-07; W1-02; W1-10 | Index row: "**drafted**, reviewed W1; settlement edits applied, awaiting verifier V1"; "a dimension "a semantic axis" a refinement within the line (§8.192 C1); Dimension ≠ Statement ≠ Value a restatement within the line, asserted, not derived"; "not instantiated by its own example, its formula not expressing its requirement [Ded, …]"; "dimension hierarchies an open question, no home" | W1 (substance); Professor (wording) | as E-01 | as home |
| I-2 | W1-03; W1-06 | Index row: "asserted, not derived, holding if the known dimensions are the adopted ones and observation expands the candidates [Int]"; "a refinement within the line …, adding dimension discovery between parse and knowledge" | W1 | — | as home |
| I-3 | W1-01; W1-04; W1-05 | Index row: "S0771's Zero a source of candidates against S0767's, which names only known candidates (§8.200 C4), a tension within the line, the termination reading conditioned on S0767's Zero [Int]"; "a design candidate, not adopted, … the capability "a core KnowledgeOS responsibility" (S0773 L5) against S0310's outside the core (§8.65 C5), the fork open [Int]" | W1 | — | "not adopted"; "[Int]" |
| I-4 | W1-11 | Index row inputs: "S-18" | W1 | — | — |
| M-1 | status; W1-01–W1-08; W1-10; W1-11 | Map 375: as I-1–I-4, shortened; "with §8.65 C2's qualification (§8.191 C4)" restored (W1-06) | W1 (substance); Professor (wording) | — | as home |
| M-2 | W1-04; W1-05 | Map 599 (C207 annotation): "the semantic-reconstruction capability, Reconstruct(Q, C, K) → S, they call "a core KnowledgeOS responsibility" (S0773 L5), against S0310's outside the core; a design candidate, not adopted; whether "core" means a core domain not stated; the fork open." | W1 | as E-24 | "not adopted" |
| N-1 | W1-15 | W10: appended note (the fork not forecast; homes reached and not forecast) | W1 | — | — |
| N-2 | W1-05 (Part B); record | WINDOW-NOTES: the CC disposition of .1 item 4 corrected; paragraphs added on the settlement deviation, W1's access and the times | W1 (substance); Professor (wording) | REVIEW-W1 Appendix A, D, F | — |
| N-3 | change log | `08.99-change-log.md` L498: C207 row appended ("drafted; awaiting its fidelity verifier V1") | Professor (C206 form) | — | — |
| N-4 | record | STAGE-EVENTS: rows before, settle-edits (recording time with bounds), r3, check-settlement, commit-settlement, and the tool's own "check" rows | Professor | — | — |

## 3. Non-edit dispositions

- **W1's concept verdicts** recorded as its verdicts: no new concept; C1's contradiction half INVALID as stated, repaired by E-01, E-03, E-08, E-11, E-36; C2's chain-of-sets tension INVALID as stated, repaired by E-05, E-12, E-14, E-33; C3's Invariant 4 mapping incomplete and its restatement call, repaired by E-17–E-21; C4's fork mapping INVALID as stated, repaired by E-24, E-26, E-27, E-30, E-34, E-37, M-2; the Invariant 3 and 𝓜 [Ded] and the statement-as-output tension VALIDATED.
- **W1's coverage** (§4): 85 items, 66 COVERED; MISSING 6: S0768 #10 (E-10, E-31), S0771 #3 (E-06 (xix)), S0771 #13 (E-19, E-21); S0768 #11 (L932, a statement about another's status), #14 (the order L729–745) and S0769 #12 (the Zero heuristic "conflict → incomplete dimension") recorded here, not added: the first is input to σ (§8.199 C4), already the home of the statement's status in C1; the second is the order S0768 sets out for Question 2 (L729–745); §8.200 C1 does not state S0763's sequence, so whether it restates it is not checked here; the third is a heuristic of Part 2, recorded with its siblings as a design candidate in C2 *Part 2*. DISTORTED 4, repaired (S0768 #12 by W1-02's edits; S0769 #8 by W1-03's; S0772 #7 by W1-04's; S0771 #1 by W1-06's).
- **W1's Appendix E**, second and third points: S0768's Q_0 → O_0 → D_new → Q_1 stays in .2 (in direction with Lord's candidates, already C1); S0771 L204's "me / I" is the merged referent .2 (vii) records. No edit.
- **W1's QC and CC observations** (Appendix A): QC sees one qualified claim (C3) of four, as at C205 and C206; the CC flags name C3's qualifiers at sites that are C4's; the tool found none of the hand-found drops. A tool observation; recorded, not ruled on.
- **W1's R2 judgement** (59 tier-D at the draft, none needing a definition): recorded; the settled text's tier D is 70 (§5).
- **W1's Limits**, recorded and not acted on: RULEBOOK-v1.7 read L1–191 at step 1 and L1–281 at step 2; homes by header or excerpt; `SUMMARIES/08.SUMMARY.md`, READ-LOG and START-TIMES not on its list; no lane tool run (sources not on the copy list); quotations checked by its own scratch script.
- **No question for the Principal** from W1.

## 4. R3 (`inbound_citations.py`, per claim "§8.201 C1"–"C4"; output `R3-SETTLEMENT.txt`)

Run 2026-12-05T23:06:07Z, after the change-log row. Claim citations: C1–C3 none; C4 one, the map's open-fork line (L599), updated by hand (M-2). Section-only: map line 375 (M-1) and the change-log row L498 (N-3). The index row of §8.201 is updated by hand (I-1–I-4). The remaining hits are rows of the concepts the claims cite, not citations of §8.201.

## 5. Checks on the settled text (`CHECK-REPORT-SETTLEMENT.md`, run 2026-12-05T23:06:45Z after the last edit to §8.201)

R1 0; R2 tier A/B/C 0, tier D 70; Q 0; M 186 resolved / 0 unresolved; T 0.
- **QC:** 1 qualified claim (C3), 6 flags: H C3 "only" (header; the condition on S0767's Zero, a pointer); V C3 "not shown" (L64, the lineage verdict); R C3 "only" at map 375, twice (the map line restates neither the termination reading nor the Zero segment with "only": it names the tension and S0767's Zero, the condition carried by "against S0767's (§8.200 C4)"); R C3 "in direction" and "only" at map 599 (C4's annotation of the open fork, not C3).
- **L:** 11 flags, every one a pairing false alarm or a span: the nine of the draft (WINDOW-NOTES) and two new from the settlement in .2: "suitable for a long-running KnowledgeOS service" (its own L424 directly after) and "effectively **semantic dimensions of an event or statement**" (its own S0770 L436 directly after).
- **CC (16 flags)**, dispositioned flag by flag: status L5 (the status line); .1 L9–L12 (items on C1, C2 and C4 carry their own qualifiers after E-03, E-04; item 3 on C3 carries "not adopted"; none restates the termination or Zero segment); .5 L94, L96, L97, L99 (device lines, no claim restated); .6 L105–L109 (each restates a C3 or C4 segment with its own qualifier or none needed: L109, the termination, carries "only with S0767's"); map 375 and 599 (as QC). Advisory; Part B stays the verifier's.
- **Section quote check** (`section_quote_check.py --section 08.201 --sources …`): on inspection, spans between two quotations and quotations of the book, among them "consistent with the composition, not derived from it" (§8.192 C2, new with E-08, E-09). No source quotation unmatched.

## 6. Measures

Findings 15 (high 5, normal 10, critical 0; R 3, N 12; role-tag findings 1); accepted 15 (W1-07 narrowed to the home's own words; W1-06's line given as L363). Edits E 38, I 4, M 2, N 4. Under X-7: six sources, 5,840 lines, read and settled in one Professor session (nrna1-12), the first after the series break.

## 7. Deviations

**Before-copies.** Taken before the first settlement edit, at 2026-12-05T22:59:14Z, by literal full path into the session scratchpad (`c207-before/`), with sha256: §8.201 `7d12f7d81699…`, index `1ae975020b5f…`, map `beb34f5059bf…`, change log `0a5a40588594…`, TODO `d75ff4f0bb6e…`, W10 `7e1bb718edda…`, WINDOW-NOTES `3826b90d1265…`, STAGE-EVENTS `aaa83d606171…`. `SETTLEMENT-DIFF.txt` is an ordinary comparison of those copies with the files after the edits (TODO unchanged, no hunk).

**The Professor's deviations in this settlement (nrna1-12).**
1. One command named §8.192's file with a glob (`chapter_08/08.192-*.md`), while checking W1-07. The harness's permission classifier refused it; it did not run and nothing was read. The filename was then taken from the index by fixed-string search and named in full. Reported to the GE.
2. The first check run after the edits (23:05:21Z) wrote to `CHECK-REPORT.md`, the draft's report, committed with the draft; it now holds that settlement run. The draft's report as it stood is in the draft commit, which this settlement does not read; the settled run is `CHECK-REPORT-SETTLEMENT.md` (23:06:45Z). C206 kept the two apart; this did not. Reported to the GE.
3. The settle-edits row carries its recording time, with the event's bounds stated in the row. The upper bound, the first settlement check run at 23:05:21Z, holds for every file but the change log, whose row was appended at 23:05:57Z (its modification time in `SETTLEMENT-DIFF.txt`); V1 found the bound as first written not supported (its §4, §7(c)), and the row is corrected in place by F9 (§9).
4. **The report's file name (the GE's request, 23:09:09Z).** W1's step-2 report was saved as `REVIEW-W1.md`; the rule and the GE's tools expect `REVIEW-REPORT-W1.md`. The GE asked for a `git mv`. The harness's permission classifier refused the `git mv` (it did not run; nothing changed), and the commission allows no git command but commits of the Professor's own records. The Professor did not seek another way to the rename; the file stands as `REVIEW-W1.md`, content and sha256 unchanged. Reported to the GE; the route is for the GE and the Principal. **Decided:** the Principal's addendum 2026-12-06T05:00:02Z (`0d2a97240`; the GE's check `68b2995ea`), verbatim "Keep the name (Recommended)": `REVIEW-W1.md` keeps its name for this one case, content and sha256 unchanged; no git operation; later windows use `REVIEW-REPORT-W1.md`.
5. **§2's form.** §2 was first written as a bullet list; at the GE's request (S2 found "0 tags") it is rewritten as the C205/C206 table, with the tags unchanged, and §1's "Resolved where" names each finding's tags. E-23 (C3 *Lineage*, W1-14) was in the list; it is a row of the table.
No git command except the draft commit; no `cd`; no path in a shell or loop variable; no listing of a folder; `02-FILES.jsonl` and `EXCLUDED-CORPUS.tsv` not opened.

**Before W10** (recorded there and in WINDOW-NOTES): one `sed` naming `CORPUS-ALLOWED.tsv` at a wrong path, nothing read.

**W1's access**, as W1 reports it (REVIEW-W1 Appendix F; WINDOW-NOTES): an unused `S=/dev/null;` (a path in a shell variable, unused) and two no-op assignments or loops, a loop over line ranges and S-IDs with every path literal, a scratch file in the session scratchpad; a grep of `COPY-LIST-STEP2.txt` (named in the brief, not under "Allowed"); S0711 L30–34 and S0766 L349–352 read, earlier sources at lines §8.201 cites, as the brief allows. For the GE; not ruled on here.

**Tool observations.** (a) `window_briefs.py`'s step-2 brief gives a copy example with a loop variable and `$SCR`, a path held in a shell variable, against the full-path rule the dispatch states. (b) `window_briefs.py` reads git (commit times of settlements) to list the changed theory, as at C206. (c) `window_checks.py` appends a "check" row to STAGE-EVENTS at each run, its text naming `CHECK-REPORT` whatever `--out` names. (d) `save_handback.py` found two candidates for each hand-back (the dispatch's quotation of the marker and the report) and kept the longer, the report.

**Times (W1's observation D).** The stamps in START-TIMES and READ-LOG are the tools' own recordings at each start and close; W1's step 1 ran 22:43:24Z–22:46:13Z as recorded. They are measured, not estimated. For the GE; not ruled on here.

**V1's own deviations**, as V1 reports them (VERIFIER-REPORT-V1 §8): two of its commands began with a shell variable assignment (`B=x;` and a second); the harness's permission classifier refused both before they ran, nothing was read or written, and V1 reissued both without a variable. Its other commands named literal full paths (`sed`, `grep`, `cut`/`head`/`tail`, one `python3 -I -c` reading only `SETTLEMENT-DIFF.txt`); no `cd`, glob, git, listing or recursive search. For the GE; not ruled on here.

**The Professor's deviation while applying V1's fixes (nrna1-12; recorded after `62d842285`, as the GE agreed).** At 2026-12-06T05:21:18Z one command held a timestamp, not a path, in a shell variable (`T=$(date …)`, then `echo`). It printed the time and nothing else, and no record row uses it; the v1-fixes row's time is from a fresh `date -u`. Reported to the GE; not ruled on here.

**F9 edits a row in place.** V1's F9 corrects the settle-edits row of STAGE-EVENTS in place (row 19), not by an appended row; applied in V1's exact wording, as the GE's check tests it. Recorded as a change to an existing record row; the GE noted it and did not rule on it.

## 8. For the GE

Handed to V1 at `70d1d0b6e` and `06b22dc35`. V1's report and the GE's RED checks are at `921fb6e25`; V1's fixes and the settled status lines are in the settlement commit that follows (§9). No question for the Principal arises from V1's report; V1's deviations and the open "rule (A)" point (§9) are reported for the GE's records.

## 9. Verifier V1 and its fixes

**V1** (`VERIFIER-REPORT-V1.md`, sha256 `7518ac9a2e3cba8d4fe8ed8ec69f45bdab57e470d112a15dd29f5b19650484a4`, `SHA256-VERIFIER-V1.txt`; saved by the GE verbatim from V1's transcript): 48 rows (E 38, I 4, M 2, N 4); 39 faithful, 9 faithful in part (E-03, E-08, E-09, E-11, E-13, E-15, E-33 with required fixes; E-10, E-38 with optional ones), 0 not faithful.

**Before-copies for V1's fixes**, taken 2026-12-06T05:16:35Z, after the GE's RED commit and before the first fix, by literal full path into the session scratchpad (`c207-before-v1/`), with sha256: §8.201 `72ba8a27e1fb…`, index `7d057603cfbe…`, map `b06f150a648a…`, change log `a0b8331ae32f…`, SETTLEMENT `c2a9d5f5faf5…`, WINDOW-NOTES `3683dd9adf36…`, STAGE-EVENTS `9d9ec5e0c50e…`. `SETTLEMENT-DIFF-V1.txt` is `diff -u` of those copies with the files after the fixes.

**Required fixes, applied in V1's exact wording** (each by one editor edit whose old string occurred once):
- F1 (two places, §8.201 C1 *Relationship* and .4): S0768 L419 for L418.
- F2 (two places, this file's E-11 row and §1): L419 for L418.
- F3 (.1 item 1): "for one of them, S0713, it is consistent with a composition and not derived from it, under the reading §8.192 C2 states".
- F4 (C1 header): "under its stated reading".
- F5 (C1 *Dimension, value, statement*): §8.192 C2's reading and "the reply motivates it by the contradiction case and does not derive it".
- F6 (two places, the C2 header and *A capability; the Sārathi*): §8.191 C3's own objects (semantic parser, extraction pipeline, dimension resolver), parsing a proposal under §8.56 C1's reading (a). The words were confirmed in §8.191 L49 (named through the index) before use.
- F7 (.4 challenge, C2): "if they are the adopted ones".
- F8 (WINDOW-NOTES, *Unhomed*): dimension hierarchies recorded as an open question in §8.201.4.
- F9 (STAGE-EVENTS row 19): the bound for the change log, 23:05:57Z. §7 item 3 says the same.
- F10 (§3, S0768 #14): the order S0768 sets out for Question 2; whether it restates S0763's is not checked.

**V1's two "not supported" dispositions and their resolution:**
- §3, S0768 #14 "restates S0763's order (§8.200 C1)": not supported; resolved by F10.
- §7(c), the settle-edits bounds: not supported for the change-log row; resolved by F9 and §7 item 3.

**Optional fixes, all applied in V1's wording:**
- F11 (.6, "it does with S0767's").
- F12 (C1 *Origin of dimensions*, Elder a value under two dimensions [Int]).
- F13 (two places, .4: "which the file's own distinction (L415–419) does not make"; "the deduction valid as written (the formula itself ill-typed, C3)").
- F14 (C2 *Part 2*: Heuristic 6, S0769 L732, against conflict kept for an act, §8.189 C4 [Int]).
  - Before use, S0769 L732 was read ("Conflicting information → Incomplete dimension.").
  - §8.189 C4's header was read ("conflict preserved and the owner deciding", by the index filename).
  - V1's note calls "(L627)" a placeholder, but its old string holds no L627 (the GE's point (2)); the old and new strings were applied as given.
- F14b (§1, "to §8.201: the change-log row alone").
- F14c (§7, W1's access: the loop with literal paths and the scratch file).
- F15 (C3 header, S0770 L209; read before use: "Those require observation/evidence/context.").
- F16 (title, "whether "core" means a core domain not stated").

**Not fixed, as V1 judged:** R-f (the title, index and map scope of "asserted, not derived (§8.192 C2; §8.199 C4)", carried by C1's header after F4), R-i (the .4 T8-13 (e) pointer), and the I-3/index carriage of "core" (R-h fixed in the title by F16 only). §5's CC note on .6 L109 ("only with S0767's") describes the run of 23:06:45Z; after F11 the item reads "with S0767's".

**V1's open reliance point on W1-12's "rule (A)":**
- V1 finds no "rule (A)" in RULEBOOK-v1.7 by fixed-string search, and W1 did not open the role-criteria file. Whether the label came from the C204–C206 settlements W1 read is not shown.
- The edit that follows (E-25, E-35) is faithful to the role criteria either way (criteria 2 and 3).
- The label "rule A" in E-25's "Read before editing" cell names nothing in the role file. The commission `2a6eefa39` gives the criteria; the cell is left as written, and this note records the point.
- Not ruled on here; for the GE.

**After the fixes:**
- R3 was rerun for C1 and C2, as V1 recommends (`R3-V1-FIXES.txt`, 05:19:29Z). Claim citations: 0 for each. Section-only: the index row (L216) and map line 375, both settled by hand in this commit.
- `window_checks.py` was run into `CHECK-REPORT-V1-FIXES.md` (05:20:09Z; the earlier reports are not overwritten): R1 0; R2 tier A/B/C 0, tier D 70; Q 0; M 190 resolved / 0 unresolved; T 0.
  - QC: the same 6 flags as §5.
  - L: the same 11 pairing false alarms.
  - CC: 17 flags, the 16 of §5 and change-log L498, the V1 summary in the C207 row, which names fixes and restates no C3 segment.
- `section_quote_check.py`: the one new unmatched string, "→ Knowledge Identity", is a quotation of the book (§8.191 L49, L53) carried by F6.
- The GE's `check_c207_v1_fixes.py`: 14/14 pass.

**Settled status lines** (written in this commit only):
- §8.201 L5, naming `VERIFIER-REPORT-V1.md`;
- the index row of §8.201 (L216);
- THEORY-MAP line 375;
- the change-log C207 row (L498), with a summary of V1's fixes appended;
- this file's head.
