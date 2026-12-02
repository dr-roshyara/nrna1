C166 W1 REVIEW REPORT

Window C166, §8.160 (S0614–S0619). Transition review, step 2, Rulebook v1.5. The independence here is of process only: I did not write the draft, I wrote my step-1 inventory blind, and I am a model of the same family as the Professor.

## Starting-context disclosure (D-T1)
- **Instruction files:** the user-global CLAUDE.md, the project CLAUDE.md and the project .claude/CLAUDE.md (PublicDigit engineering process). **Not used.**
- **Reviewer agent system prompt:** read-only; report every file and command. **Used** as a constraint throughout.
- **Repository state (git status, branch election-flow-updated):** this showed C166 `STAGE-EVENTS.tsv` as modified. **Not used.** I read that file as the brief allows, on disk.
- **Recent commit subjects shown:** these included b9f709621, the C166 draft committed before step 1. **Not used**; I made no git call.
- **MCP server instructions:** **not used.**
- **The coordinator's step-2 message:** used to locate this brief.
- **My saved inventory:** re-read first. Its sha256 matches `SHA256-STEP1-W1.txt` (`4a2db0ba…48ae`).
- **Order deviation (disclosed):** I saw CHECK-REPORT's QC summary ("0 flags") before I hand-checked the index row and the map line. The hand check was done in full regardless.
- **Access deviation (minor, A6):** at the consulted files (S0364, S0365, S0366, S0367, S0368) I read a few lines of context around the named lines. Some of those lines are named only by §8.89–§8.92, not by §8.160, §8.158, §8.162 C2 or an X-2 row (S0365 L428–442, L1000–1003, L1801–1804, L1840–1845; S0366 L9–21; S0364 L615–619). Every finding below that uses such a line also rests on the book's own settled quotation of it (cited in the evidence column). All files are allowed corpus already read in order.

## Findings
| W1-nn | Sev | R/N | §10 class | Claim | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|---|
| W1-01 | high | N | home misapplied or source narrowed | C2, the bullet "A word, or an agent"; .6 bullet 4; title; .1 item 3 | S0366 (A) does not object to the kernel as agent. It makes the domain perform the status change: "the domain's assertion … it creates the *status*" (L11, quoted at §8.90 C1); "The domain performs *status assignment*, not content transformation" (L17); "large enough to **perform the complete admission act**" (L225). It objects only to *content* transformation. So both (A) answers (S0365 L667, S0366 L11/L17) put the step in the domain. The dispute about the agent is between those two (A)s on one side and S0365 (B) (L1601) plus the book (§8.89 C1; §8.90 C1 (i)) on the other. | On the files, S0618 Part 3 holds for F011/F012: they differ on content versus status, not on the agent. Restate the bullet: "the agent dispute is (B)'s and the book's against both (A) answers". Withdraw .6 bullet 4. Restate the title, .1 item 3, the index row and the map. | §8.160 L1, L11, L36, L40, L64; index L175; THEORY-MAP L334 |
| W1-02 | high | R | missed home | C2, Part 1, "Agreed" | "Consistency boundary" was held as a position, not only listed and set aside. S0365 (A)'s interim "Most Supported Hypothesis: Kernel as Consistency Boundary" (L432) is recorded at §8.89.3 (iii). S0368 (A) states "one aggregate consistency boundary" as its verdict (L293; §8.92 C1, lineage; S0617 L90–93). | Change to "agreed in part": holds for "decision"; "consistency" was a position taken in the line (interim in S0365 (A), a verdict in S0368 (A)). | L37; .6 L63 |
| W1-03 | high | N | missed home | C2's S0619 bullet and its "tally" bullet; the reconciliation with §8.158 C3 | S0619's corpus-level result is neither reconstructed in .2 nor judged. Its claims: "no disagreement to reconcile … division of labour" (L45), and "far less genuine disagreement than its surface suggests" (L51). Settled homes count against both: §8.158 C3 ("the change of position is real": S0364 L617, "a significant refinement of our previous model"; the F007/F008 opposition stands); §8.102 C2 ("Within D the dilemma is open, not dissolved"); and S0617 L75, L79–80 (Admission vs Lifecycle). | **Reconciliation:** the two readings do not conflict. (i) Different questions: agreed in direction (§8.160). (ii) One conversation, by prompts in succession [Int] (§8.88 lineage; §8.158 C3); "one prompt" not shown. (iii) "Reversal" not shown (S0619, agreed), and "no change of position" not shown either (S0364 L617): it is a refinement within one line. (iv) Who owns the later transitions stays open (§8.102 C2). Add S0619 L45 and L51 to .2. Judge L51 as Int from three dissolutions by one author (L67, one voice), contradicted in part by §8.158 C3 and §8.102 C2. Add a .6 line for L45. | L41, L43; .1 L12; index L175; map L334; §8.158 L52 (pointer) |
| W1-04 | high | N | other (Ded premise) | C2, the coverage gap [Ded], "Agreed" | The premise "a criterion whose scope is admission decides nothing about a later transition" is false for F009's criterion. That criterion reads "…during admission, and nothing more" (§8.158.2, S0611 L73), so it decides, negatively, that the kernel owns no later transition. "Incomplete" assumes the criterion ought to govern the whole lifecycle, which S0619's own L31 denies ("would then belong to the lifecycle but not to the Kernel"). Proof-step check: inadequate, premise missing. | Restate: the gap is that nothing assigns an owner to the post-admission transitions (§8.102 C2, open), not that F009's criterion is incomplete. Mark the reasoning a sketch, or state the premise. | L36, L42; index L175 |
| W1-05 | normal | R | missed home | C1, the S0616 bullet | Per §8.91 lineage, (A)'s "pervasive UNRESOLVED … are the commission's wording, not independent findings". The commission reads "Where evidence is insufficient, say UNRESOLVED" (S0365 L1844, quoted there). S0616's "single most important … more defensible" (L42–46) rests on that. | Cite §8.91 lineage: a conditional instruction followed, not an independent finding. S0368 (A), answering the same commission, did not follow it everywhere (§8.92 lineage). | L32 |
| W1-06 | normal | R | home misapplied or source narrowed | C2, "a vocabulary problem (L58) is not shown" | S0618 L56–58 concerns the whole set, not only F011/F012. The book already finds that S0367 (A)'s three models (three of S0618's six positions) "list the same six owned concepts … differ in name and in the wording of their invariants" (§8.91.3). Together with W1-01 that gives two instances that support L58. | "A vocabulary problem: shown in part (§8.91.3; and F011/F012, W1-01)". | L40; .6 L64 |
| W1-07 | normal | R | overstated lineage | Title; C2 header; .1 item 2; index; map: "every position an answer to one prompt" | The prompt behind S0363 (A), S0365 (A) and S0366 (A) "is not shown" (§8.90 lineage; §8.89 lineage); "one prompt" is the book's Int, from shared headings. C2's body says "answers, not independent positions" (L38), where the header and index say "not shown independent" (Part B: outside the qualifier). The draft faults S0619's "one prompt" as not shown while asserting its own "one prompt" without [Int]. | Carry "[Int]" on "one prompt". Write "not shown independent" in the body. Keep "one conversation" as the shown factor. | L1, L10, L36, L38; index L175; map L334 |
| W1-08 | normal | R | other (fidelity) | .6 bullet 3 | It attributes "independent rival formulations" to S0618 L76. S0618 claims no independence ("a handful … some of which may be the same position", L56), and S0616 L86–87 already disclaims it. | Withdraw the bullet, or restate it as the book's own addition (C2). | L63 |
| W1-09 | normal | R | other (fidelity) | C1 header; title; .1 item 1; index: "the replies of S0366–S0368 … called 'the project's'" | S0615 calls S0366's second part "P6 CRITIQUE" (L15), not "the project's". Only S0616 (L17, L52) and S0617 (L15, L95) use "project" (.6 bullet 2 is right). Also "Everything S0614 quotes is (A)'s" (L30) is contradicted by the next sentence: S0614 L18 quotes (B)'s heading (S0365 L951). | Scope "the project's" to S0616 and S0617. Write "everything but the heading". | L1, L9, L29, L30; index L175 |
| W1-10 | normal | R | dropped qualifier | C2 header: "consistency and coherence untested, agreed" | The body says "*Agreed in direction; not decided*" (index: "agreed in direction"). The book also holds evidence the bullet does not use: S0365 (B) asks "What **consistency** invariant…" of (A)'s coherence invariant (L1002, quoted at §8.89 C2), and the commission's question is "smallest consistency boundary" (S0365 L1803, §8.91 lineage). The conversation uses the two words for one concern. | Carry "in direction" in the header. Add these two data points to the bullet and to .4. | L36, L39, L48 |
| W1-11 | normal | N | missed home | S0619's same-altitude test and its "three dissolutions" (L49, L57, L67); the [Ded] "a question asserts nothing" | §8.156 C2 settles S2-F008 (S0598) and S2-F011 (S0601), the two prior dissolutions: "a proposal and an observation … not contradictory, agreed [Ded]"; "two altitudes, agreed". §8.156 C3 and T8-06 cover a type match before contradiction or counting. Both the question-versus-assertion [Ded] and S0618's "option counted as a position" (L5, L62, Lens 9) are instances. WINDOW-NOTES says "no earlier home found"; §8.160 does not cite §8.156, and T8-06 is marked independent in W10. | Cite §8.156 C2–C3. Add the two instances to T8-06 and list T8-06 in .4. Correct the W10 record. | L42–44; .4; Ch. 8 TODO L16 |
| W1-12 | normal | R | missed home | C1, S0617's "fifth sense of projection" | The register already holds this sense: CON-0134, "derived projection never stored (as stated)", INVALID (derived state folded from the log). Projection homonyms: CON-0033 (INVALID), CON-0045, CON-0047. | Cite CON-0134 and its status. S0368/S0617's "does not need to manage states" is that reading, refuted as stated. | L33 |
| W1-13 | normal | R | missed home | C1, the S0615 bullet ("two equilibria") | §8.90 C1, "(A) against itself (W-05)": S0366 (A)'s "complete act" (L225) contradicts its own L141. §8.158 C1: S0363 (A)'s equilibrium is disputed inside its own file. | Add both. | L31 |
| W1-14 | normal | R | other (unhomed not recorded) | S0615 Finding 6 (L117–124) | "history isn't just an audit log" re-reaches T8-07's History ≠ Provenance ≠ Audit Log, by way of S0366 (B)'s "epistemic memory" (§8.90.3). It is not mapped, and T8-07 is not updated. | Map it in C1 and add it to T8-07's evidence. | Ch. 8 TODO L17 |
| W1-15 | normal | R | other (TODO/W10) | .4 says T0-03b is reached; T0-07 and F6 are not named | The Ch. 0 TODO T0-03b row was not updated (cf. C164 W1-16). S0615 Q2 and S0617 L57–61 (states enumerated or derived) reach T0-07 and F6. | Update the T0-03b row. Name T0-07 and F6 in .4 and W10. | Ch. 0 TODO L28, L32 |
| W1-16 | normal | N | other (role tag) | C2: the [Ded]s tagged "supporting/viewpoint" | A viewpoint is "a reading of a source that produced no new result" (role criteria L28). A [Ded] about a source's criterion or pair is Rulebook §4's known gap: "supporting (no sub-type fits)" (C164 W2-16). | Retag, and list it for the criteria's next revision. | L36 |
| W1-17 | normal | R | other (administration) | L3 header; W10; pointers | (i) L3 says §8.156 and §8.157 are cited as settled and §8.159 as a draft; none of them is cited in the body or the references. (ii) W10 marks §8.158 "independent; input only", yet C2 cites §8.158 C1 (draft) as a home. That still holds against v2 via §8.87 lineage. (iii) "(draft, in review)" pointers to §8.158 are now stale. (iv) C2's citation of §8.158 C3's "one conversation" drops its "[Int]". | Correct L3, W10, the pointers, and carry [Int]. | L3, L34, L41, L44; map L334 |
| W1-18 | normal | R | other (extraction) | 8.160.2 against my inventory | **Missing:** S0614 L114–118 (coherence invariants undefined; `KnowledgeCreated` "culmination" against "completion"), L70 (versus KCON-016, homed at §8.157); S0615 L130–131 (the kernel inside the aggregate); S0616 L76/L117 (history completeness), L63–65; S0617 reporting only the L255 side of S0368's own/not-own table (L43–44; §8.92 C3). **Source defects not recorded:** S0616 L42–43, "five documents in thirteen minutes (110950 → 113410)", which is 24 min 20 s by filename stamps; L86's "six of the eight" (seven fall within 112155–113410); L105, "independent-of-each-other" alongside a shared lineage. .2 repeats L42's figure without qualification. | Add the missing items. List the source slips in .5 as relied on by nothing. | L19–24; .5 |
| W1-19 | normal | N | home misapplied | C1 and WINDOW-NOTES: the preserve/perform asymmetry "homed in direction" | Its content (machinery outside) is homed. Its proposed use as "a reusable exclusion test" (S0614 L74) is not: it classifies by kind of verb, which the book's three separate boundary tests keep apart (RESEARCH-PURPOSE tests 1–2; the relocation test §9.18 L273, cited at §8.90 C4). A refuse-all kernel also passes it. | Map the test to those homes, or record it in the TODO as unhomed. | L30; WINDOW-NOTES L25 |
| W1-20 | normal | R | dropped qualifier | Part B, C1 and C2 bodies | C1: "the same question 'verbatim' (L17) agrees with … 'two answers to one commission'" is unqualified, while the header has the shared-prompt notes "agreed in direction". C2 Part 4: "agreed with a recorded shared factor" stands against the bullet's own verdict, "Agreed in direction". | Carry the qualifiers. | L33, L38 |
| W1-21 | normal | N | dropped qualifier (restricting phrase) | Title; map; index: "a question that contradicts nothing" | The body restricts it: "*Not a contradiction candidate in that form*". The map also drops "(A) against itself [Int]". S0614 calls the pair "a tension" (L104); the [Ded] refutes only "contradiction", and the cross-file tension (S0361 (C) asserts, S0365 (A) asks) stands just as the in-file one does. "in that form" is outside the K12 set and is reported under Rulebook §4. | Carry "in that form". Keep the tension as a tension. | L1, L44, L66; index L175; map L334 |

**Counts:** R 14 (W1-02, 05, 06, 07, 08, 09, 10, 12, 13, 14, 15, 17, 18, 20); N 7 (W1-01, 03, 04, 11, 16, 19, 21). High 4, normal 17. Role-tag findings: 1 (W1-16). By §10 class: missed home 6; home misapplied or source narrowed 3; dropped qualifier 3; overstated lineage 1; other 8.

## Qualifier check, Part B
- **C1** (qualifiers "in part", "in direction"):
  - **Inside:** L30 shared-prompt note "agrees in direction"; L30 the sixteen exclusions "agree in direction"; L31 the composite "agrees in direction"; L31 "agreed in form only"; L31 the equilibria "agree in direction"; L32 "holds for (A)'s evidence"; L32 the statuses "have the book's form"; L33 the S0617 boundary "is the book's boundary"; L33 the inconsistency "agrees in direction".
  - **Outside:** L33 "agrees with … 'two answers to one commission'" (W1-20); L33 projection "agrees with the book's derived value", unqualified, against a home stated INVALID (W1-12).
  - **Existence statement contradicted:** L30 "Everything S0614 quotes is (A)'s" (W1-09).
- **C2** (qualifiers "in direction", "not shown", "only", [Ded], [Int]):
  - **Inside:** L38 verdict "Agreed in direction; not shown independent"; L39 "agrees in direction"; L40 "For that record, agreed"; L41 both verdicts; L43; L44.
  - **Outside:** L37 "Agreed" (W1-02); L38 "agreed with a recorded shared factor" (W1-20); L38 "not independent positions" (W1-07); header "untested, agreed" against the body "in direction" (W1-10); L41 "§8.158 C3 … one conversation" without [Int] (W1-17).
- **Index row (by hand):** drops [Int] on "one prompt" (W1-07), drops "in that form" (W1-21), and scopes "the project's" too widely (W1-09).
- **Map line L334 (by hand):** the same, plus a stale "(draft)" and the missing "(A) against itself [Int]".
- **QC flag dispositions:** the tool reported 0 flags, so there is nothing to dispose of. CHECK-REPORT's QC result is **not adequate as a safeguard**: the tool found none of the five hand-found drops (W1-07, 10, 17, 20, 21).

## Other checks
- **Anchors:** I checked by hand every S0614–S0618 anchor in §8.160; all hold. All 11 entries of the S0619 correction table (+76) match S0619 itself (L11, L19–22, L31, L33, L37–41, L45, L49, L53, L57, L61–63, L67). The S0365, S0366, S0367 and S0368 anchors I read hold. The exception is meaning: S0366 L17 does not support "object to exactly that" (W1-01).
- **Composites, file by file:** S0365 (B) missed (correct as drafted). S0366 recognised at ~346, the start of the lens, against the book's 332 (in part, correct). S0367 (B) at ~711 against 737, and (C) missed (correct). S0368 exact.
- **Lineage:** "two answers to one commission" is within its evidence (S0365 L1803 matches word for word). "One prompt" for S0363/S0365/S0366 is Int (W1-07). "An adviser's, not the project's" is within THEORY-MAP L7, except for the S0366 scope (W1-09).
- **§8.158 citations against v2:** C1's last bullet ("five of six") holds. The C2 S0619 bullet holds in substance but needs [Int] and the reconciliation in W1-03. The F008 bullet's "§8.158 C1, draft" holds via §8.87 lineage.
- **§8.162 C2 pointer:** S0367 L737 declines "another generic research round", and L739 and L1474 endorse the refusal to decide. This confirms C1's "endorsed by an adviser" and .6 bullet 2. No change to §8.160's verdict. S0616's truncated L17 quote could be noted.
- **X-2, C164 rows W2-02 to W2-13:** all consistent against their homes: §8.70 L47; §8.86 L54, L63, L65, L67; §8.87 L52, L55; §8.88 L11, L27, L41, L48, L56; §8.89 L5; §8.102 L5; §9.15 L239; §10.1 L28. Two notes, no finding. W2-10's "index L11" is §8.88's homes table, not the chapter index. W2-08 leaves out §8.86 C5 L67's "F-1…F-5 and OQ-5 are reported, not shown".
- **Administration:**
  - WINDOW-NOTES checked: 745 lines matches `wc`; gate 23 after this window, 25 at C168; the reading deviation is consistent with STAGE-EVENTS (all reading stamps fall within 38 s, so no interval measures reading); K10 "none" is not contradicted.
  - D-05: not reached, and nothing depends on it.
  - T0-03b: reached, but its TODO row is not updated (W1-15).
  - T8-06: reached and not recorded (W1-11).
  - Nothing contradicts D-05, T0-03b or T8-06.
- **R2:** I judged all 11 tier-D words in CHECK-REPORT (inflated, recognised, minute, missed, claimed, device, perform, called, contradict, replie[s], plain). All are ordinary words in their ordinary sense. "Contradict" is defined where it is used (C2's [Ded]) and "device" is the role-criteria term. No finding.
- **R3:** by fixed-string grep over the files I opened. Inbound lines: THEORY-MAP L334 and L336; Ch. 8 index L175; §8.158 L3, L52 and L100; §8.162 L3, L29, L39, L40 and L62. Only L334, L175 and §8.158 L52 are affected by the corrections above.

## Verdicts
- **C1:** PROVISIONAL. Its core holds: records of the estate, no new evidence, composites recognised in part, an adviser's rather than the project's, two answers to one commission. Corrections W1-05, 09, 12, 13, 14 and 20 are pending.
- **C2:** split.
  - Part 1 "agreed": INVALID as stated; agreed in part (W1-02).
  - Lineage "further": PROVISIONAL; needs [Int] (W1-07).
  - Consistency and coherence: PROVISIONAL (W1-10).
  - "Word or agent": INVALID as stated (W1-01).
  - S0619 scope difference: VALIDATED within scope (the questions differ; "one prompt" not shown), with the reconciliation in W1-03.
  - Coverage gap [Ded]: INVALID as stated, premise missing (W1-04).
  - F008 ↔ F011 [Ded]: VALIDATED within its premise (contradiction between propositions), for "in that form" only; the [Int] relocating the tension is PROVISIONAL (W1-21).

## Coverage
Against my inventory:
- **Covered:** most items for S0614–S0618.
- **Missing:** S0619 L45, L51 and L67 (W1-03); S0617's dilemma set against S0619 (W1-03); S0614 L114–118; S0615 L130–131 and L117–124 (W1-14); S0616 L76; S0616's source slips (W1-18).
- **Distorted:** S0618 Part 3 and L58 (W1-01, W1-06).
- **Justifiably excluded:** v1.1 (not on the allowed list); W:C-* (not readable).

## Summary
1. §8.160's records of the estate are mostly faithful, and its anchors hold except S0619's, whose recorded correction table is right.
2. The largest defect is the "word or agent" reversal of S0618 Part 3. S0366 (A) puts the status change in the domain, so the agent dispute is the (B) adviser's and the book's against both (A)s (W1-01).
3. "Consistency boundary" was a position held in the line (§8.89.3 (iii); §8.92), so Part 1 is agreed in part (W1-02).
4. The coverage-gap [Ded] has a false premise (W1-04).
5. The reconciliation with §8.158 C3: different questions, one conversation [Int] by successive prompts, a refinement rather than a reversal, and lifecycle ownership open (§8.102 C2). S0619's "no disagreement to reconcile" and "far less disagreement" are not shown (W1-03).
6. Missed homes are §8.156 C2–C3 and T8-06, §8.91 lineage, §8.91.3, CON-0134 and §8.90 C1. The one-prompt [Int] is dropped throughout.
7. The QC tool found none of the five qualifier drops.

## Limits
- I did not run R1, R2, Q, M, QC, T or `inbound_citations.py`; I made no scratch copy. The tool results are CHECK-REPORT's, reported, not shown.
- I read the homes at the cited lines and headers only. I read §8.89–§8.92 and §8.158 whole.
- I did not open §8.06, §8.154, §8.155 or §8.157 beyond the claim headers and register rows named above, and I did not open §9.20 at all.
- v1.1 and READ-LOG were not opened (not allowed).

## Files opened
- **This window's review folder (`06-theory/manuscript/review/C166-S0614-S0619/`):** `BRIEF-W1-STEP2.md`; `STEP1-INVENTORY-W1.md`; `SHA256-STEP1-W1.txt` (cat); `W10-DEPENDENCY.md`; `WINDOW-NOTES.md`; `STAGE-EVENTS.tsv`; `CHECK-REPORT.md` (all cat); `COPY-LIST-STEP2.txt` (`wc` only).
- **Other review records:** `review/C164-S0603-S0612/SETTLEMENT.md`; `review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md` (grep).
- **Chapter 8 sections:** §8.160 (whole); §8.158 (whole); §8.89, §8.90, §8.91, §8.92 (whole); §8.88 L1–6 and L11, L27, L41, L48, L56; §8.102 L1–40; §8.86 L54, L63, L65, L67; §8.87 L52, L55; §8.70 L47; §8.06 (claim headers by grep); §8.156 L1–5 and claim headers; §8.162 (grep for "8.160").
- **Other book files:** `chapter_08/08.00-index.md` (grep, L175); `chapter_08/TODO.md`; `chapter_00/TODO.md` (grep T0-03b, T0-07); `chapter_09/09.00-index.md` and `chapter_10/10.00-index.md` (grep); §9.15 L239; §10.1 L28 (grep); `THEORY-MAP.md` (L1–12, grep C166, D-05, 8.160); `CONCEPT-REGISTER.tsv` (grep CON-0127, CON-0033, CON-0134, "projection"); `BOOK-OUTLINE.md` (grep "8.160", no hit).
- **Corpus, located through `CORPUS-ALLOWED.tsv` by fixed-string grep per S-ID:**
  - S0365: L254–270, 297–300, 321–325, 428–442, 655–673, 862–868, 886–934, 938–958, 1000–1003, 1083–1086, 1599–1602, 1775–1779, 1801–1804, 1840–1845, 1848–1852.
  - S0366: L9–21, 223–227, 233–237, 280–284, 297–301, 329–334, 344–350.
  - S0367: L12–16, 734–741, 1472–1481.
  - S0368: L242–258, 522–526, 583–588.
  - S0364: L615–619.
  - S0614–S0619 were not re-read; I relied on my saved inventory and the step-1 reading.
- `03-methodology/REVIEWER-INSTRUCTIONS.md` and `RULEBOOK-v1.5.md` were read at step 1 in this session and not re-opened.

## Commands and searches
- `wc -l` on the C166 review files, §8.160, the cited Ch. 8 homes and TODO; `sha256sum` of the inventory.
- `cat -n` of W10-DEPENDENCY.md, WINDOW-NOTES.md, STAGE-EVENTS.tsv and CHECK-REPORT.md.
- `grep -n -E` for section rows in `08.00-index.md`; `sed -n 175p`.
- `grep -n -F` "C166", "D-05" and "8.160" in THEORY-MAP.md, and "8.160" in the named files.
- `grep -P` for the S-IDs in CORPUS-ALLOWED.tsv.
- `sed -n` at the corpus lines listed above.
- `grep -n -F '8.160'` in §8.162.
- `grep` of the role proposal; of the §8.06 headers and CON-0127; of the register rows; of the Ch. 0 TODO; of §8.156's headers.
- `sed` of §9.15 L239; `grep -F` of §10.1.

No globs, no recursive search, no directory listing, no git command, no scratch files, no edits, nothing sent to an outside service.
