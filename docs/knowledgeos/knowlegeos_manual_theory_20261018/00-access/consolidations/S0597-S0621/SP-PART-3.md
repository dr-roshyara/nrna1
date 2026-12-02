# Consolidation S0597–S0621: settlement proposal, Part 3 (§8.160–§8.162 and their restatements; reviewers D and D2); nothing applied

*2026-12-02. The Professor (a fork drafting Part 3; it goes into SETTLEMENT-PROPOSAL.md). HEAD at drafting: `74923c3b9`.*

**Inputs (all in `06-theory/manuscript/review/CONSOLIDATION-S0597-S0621/` unless named):**
- `REPORT-D.md` (`b8bf0fa8…`) and `REPORT-D2.md` (`0e5edd05…`), committed `ef39c5e7d`;
- `INTEGRATION-REPORT.md` (`41ed413d…`), the basis for verdicts and severities;
- `PLANTED-GAP-RESULT.md` (`cf6969b7…`), its stage-2 guard;
- `00-access/consolidations/S0597-S0621/GE-RECONCILIATION.md`, for the X-2 accounting;
- window records: `review/C166-S0614-S0619/SETTLEMENT.md` (`9e3f1c38…`), `review/C167-S0620/SETTLEMENT.md` (`0023c696…`), `review/C168-S0621/SETTLEMENT.md` (`ed60824d…`).

**Line numbers** are the working book's. They equal the frozen copy's in these three sections except at one plant site. `diff` of the copy against the working book shows four files differing by one line each: §2.4 L53, §8.158 L45, §8.159 L28 and §8.160 L21. Only §8.160 L21 lies in Part 3.

**Stage-2 guard (PLANTED-GAP-RESULT.md).** §8.160 L21 in the working book already carries "No architecture freeze" (L38). So D2's coverage row "S0616 #3 (freeze refusal, 'STOP') missing" is **NO-CHANGE**, and so is every integration line that restates it. No remedy in this Part was chosen from the plant. Every remedy below was chosen from the copy and the sources, and each one is restated against the working book.

**Lines checked by me in this pass:**
- **Whole sections:** §8.160, §8.161 and §8.162.
- **Restatement lines:** index L175–177; 08.99 L264–267; THEORY-MAP L334–336; 08.SUMMARY L325 and L343–352; Ch. 0 TODO L28 and L32; Ch. 8 TODO L16–17.
- **Register rows:** CON-0033, CON-0045, CON-0047, CON-0134, CON-0141 and CON-0260.
- **Homes:** §8.143 L1 and L61 (C1); §8.92 C3 (L48–53); §8.88 C5 (L65–70).
- **Window records:**
  - C166 SETTLEMENT L19, L26, L30, L41–60 and L89;
  - C167 SETTLEMENT L23, L28, L47, L74–84;
  - C168 SETTLEMENT L17, L22, L33, L39–41;
  - C168 WINDOW-NOTES L17–19.
- **Rulebook:** v1.5 L18 (P1) and L183, L271 (X-2).
- **Sources,** each located through CORPUS-ALLOWED.tsv:
  - S0620 L15, L692, L696–698, L735–737, L743–745, L791, L1501, L1532, L1540;
  - S0365 L667, L673, L685–686, L1818, L1820, L1844;
  - S0366 L235;
  - S0367 L18;
  - S0615 L142–143;
  - S0616 L17, L38, L42–46, L52, L60–65, L76, L83–87, L105–106, L117;
  - S0617 L39–44, L52–55, L82–84, L128–129;
  - S0618 L56, L72;
  - S0621 L38, L76.

**"Checked" / "accepted".**
- *Checked* means I read the cited book line and, where the remedy depends on it, the source line, in this pass.
- *Accepted* means taken on the reviewer's quoted evidence as the integration confirmed it.

**Conventions:**
- **Each edit preserves:** the claim's qualifiers, its scope and its provenance, and the line between Src and Ded/Int.
- **Coordinate** marks a line that another Part also edits. It must be edited once.
- **Change logs:** each changed chapter file gets a dated 08.99 row at stage 2. Dated change-log rows are annotated, never rewritten (ES-004.3).
- **Project-rule influence (D-T1):** none. No disposition rests on the project's instruction files. D-10(b) = D2-09 concerns the book's own citation of a window record; the remedy removes it.

---

## 1. Confirmed corrections

### 1.1 High

### D-01 = D2-02 (high; integration C; REPORT-D D-01, REPORT-D2 D2-02; integration §3 L92, §5, §15) — checked

- **Location:** §8.160 C1, bullet *S0617 on S0368*, L33; index L175.
- **Current text (L33, the part concerned):** "… The "fifth sense of projection" kept apart (L52–55) is the register's derived projection "never stored (as stated)", CON-0134, INVALID as stated (derived state folded from the log); S0368's "does not need to 'manage' states" (S0617 L39–41) is that reading, refuted as stated; a homonym of the other senses (CON-0033, CON-0045, CON-0047). …"
- **Proposed text:** "… The "fifth sense of projection" kept apart (L52–55), "derived attribute", is a homonym of the other senses (CON-0033, CON-0045, CON-0047, CON-0260). It is not the register's derived projection: CON-0134 is INVALID as stated for BC-7's stored keys, and its restated form CON-0141 holds for BC-7 only. Neither bears on S0368's derivation. S0368's "does not need to 'manage' states" (S0617 L39–41) is (A)'s L255 side, which diverges from D, whose kernel derives standing and g1's class; the L524 side agrees (§8.92 C3, as above). …"
- **Index L175:** replace "the projection sense CON-0134, INVALID as stated;" with "the fifth projection sense a homonym (CON-0033, CON-0045, CON-0047, CON-0260), not CON-0134;".
- **Evidence:**
  - Register CON-0134: INVALID, basis "'never stored' is false of BC-7: no key whitelist, 20 stored keys inert".
  - CON-0141: PROVISIONAL, "shown for BC-7 only".
  - S0617 L52–55: "Here it means *derived attribute*. ⚠ **Do not merge with any earlier sense.**"
  - §8.92 C3 (L50–51): "The kernel derives standing … *That agrees with L524 and conflicts with L255.*"
  - CON-0260 (PROVISIONAL, "projection: defined by regeneration, norm separate") is added after D2, and §8.161 L68 already calls CON-0260 "a homonym".
- **Reasoning:** CON-0134's verdict concerns a census of stored keys. Transferring it to a derivation hypothesis applies a verdict to a different object. The same bullet then contradicts itself: S0368's states "have the book's form". Both reviewers' remedies combine cleanly.
- **R3:**
  - index L175 needs the same change.
  - The THEORY-MAP L334 search finds no CON-0134 there, so the map is unaffected.
  - Unaffected: T0-07 L32, §8.158 L52, §8.162 L31 and L44, T8-07 L17.
  - 08.99 L264 ("CON-0134 (INVALID) and homonyms for the fifth projection sense") is **annotated** with "corrected at consolidation S0597–S0621, D-01".
- **Change-log row:** 08.99, §8.160 (one row for all §8.160 items below).

### D2-01 (high; integration C; REPORT-D2 D2-01; integration §3 L93, §5, §15, §17 item "C166 W1-01") — checked

- **Location:**
  - §8.160 title L1;
  - .1 item 3 L11;
  - C2 header L36;
  - C2 bullet *A word, or an agent* L40;
  - index L175;
  - map L334;
  - §8.162 C1 L33.
- **Current text (L40, the part concerned):** "On the files, both (A) answers put the status change in the domain: S0365 (A)'s "The Kernel **transforms** candidates into knowledge" (S0365 L667), the kernel as domain core, and S0366 (A)'s "the domain … creates the *status*" (S0366 L11, under its label "Speculative Hypothesis"), "The domain performs *status assignment*, not content transformation" (S0366 L17). They differ on content against status, not on the agent. *S0618 Part 3 holds for F011/F012.* The dispute about the agent is S0365 (B)'s (…) and the book's against both (A) answers: … *Agreed for F011/F012; the agent dispute the reply's and the book's; a vocabulary problem shown in part.*"
- **Proposed text (L40):** "On the files, both (A) answers place the status change in the domain, not in a technical component: S0365 (A)'s "domain transformation" (S0365 L673, L686) and S0366 (A)'s "the domain … creates the *status*" (S0366 L11, under its label "Speculative Hypothesis"), "The domain performs *status assignment*, not content transformation" (S0366 L17). They differ on content against status, **and on the agent**:
  - S0365 (A)'s Kernel "**transforms** candidates into knowledge" and "is a **machine** in the sense that it performs a domain transformation" (S0365 L667, L673; "supported", L685);
  - S0366 (A)'s Kernel "is NOT a machine that performs" the step, "The transition itself is the aggregate's b[ehavior]" (S0366 L235);
  - S1-F012 itself rejects F011's "machine reading" (S0615 L142–143).

  *S0618 Part 3 holds for content against status, not for the agent.*

  On the agent, S0365 (B) ("implies the Kernel **does the transformation**", S0365 L1601) and the book stand against S0365 (A). In the book, the candidate → knowledge step is a recorded human act which the kernel evaluates, and the kernel performs no transformation (§8.89 C1; §8.90 C1 (i)). In refusing the kernel as performer they side with S0366 (A) [Int]. … *Agreed for content against status; F011/F012 differ on the agent (S0365 (A) the Kernel, S0366 (A) the aggregate's behaviour); a vocabulary problem shown in part.*"
- **Restatements:**
  - **Title L1:** "F011/F012 agreeing on the agent against the reply and the book" → "F011/F012 agreeing on content against status and differing on the agent".
  - **.1 item 3 L11:** "both answers put the status change in the domain and differ on content against status. The real dispute about who performs the step is between those answers on one side and the reply in the same file, and the book, on the other." → "both answers put the status change in the domain and differ on content against status; they also differ on who performs it: the first answer makes the kernel a machine that performs the step, the second refuses that. The reply in the same file and the book side with the second on this point."
  - **C2 header L36:** "F011 and F012 agreeing on the agent, the dispute about who performs the step being the reply's and the book's against both answers" → "F011 and F012 agreeing on content against status and differing on the agent, S0365 (A) the Kernel, S0366 (A) the aggregate's behaviour, the reply and the book against S0365 (A)".
  - **Index L175:** "F011/F012 agree on the agent (both (A)s put the status change in the domain), the agent dispute the reply's and the book's against both (§8.89 C1; §8.90 C1)" → "F011/F012 agree on content against status (both (A)s put the status change in the domain) and differ on the agent (S0365 (A) the Kernel; S0366 (A) not, L235), the reply and the book against S0365 (A) (§8.89 C1; §8.90 C1)".
  - **Map L334:** "F011/F012 agree on the agent, the agent dispute the reply's and the book's against both (A)s (§8.89 C1; §8.90 C1)" → "F011/F012 agree on content against status and differ on the agent, the reply and the book against S0365 (A) (§8.89 C1; §8.90 C1)".
  - **§8.162 C1 L33:** "F011/F012 agree on the agent" → "F011/F012 agree on content against status and differ on the agent". The sentence's point stands, and is strengthened: S1-F013's disagreement "is itself shown only in part".
- **Evidence:**
  - S0365 L667, L673, L685, L686 and S0366 L235 were read in this pass.
  - S0615 L142–143: "**rejects** its *transformation* framing (…) and its machine reading".
- **Reasoning:**
  - The C166 W1-01 settlement edit created this sentence. Its X-2 rows (C166 SETTLEMENT L45–47) cite S0366 L11, L17 and S0365 L667 and mark "consistent". They do not cite S0366 L235, which S0366's own C1 bullet (§8.160 L31) quotes.
  - C168's W1-17 erratum added the label and kept the verdict.
  - The verdict is narrowed to what the files show, and nothing is widened.
- **R3:**
  - title, .1, C2 header, index L175, map L334 and §8.162 L33 need the same change.
  - **Block 12 §8.160 (L344–345) does not state the agent agreement: no change.** The integration's §5 row listed blk12 §8.160; checked, there is no such sentence.
  - Unaffected: T0-03b L28 and T8-06 L16, which cite C2 for other content.
  - 08.99 L264 ("F011/F012 agree on the agent") and L267 ("The verdict … stands") are **annotated**, "corrected at consolidation S0597–S0621, D2-01", not rewritten.
- **Coordinate:** §8.162 L33 also takes D-04 (§1.4).

### D-03 with D2-08 (high as a pair; integration C, §3 L118–119, §7 "apply both in one restatement") and D-17 (b) — D-03 checked, D2-08 checked

- **Location:** §8.162 title L1; C1 L32; C2 header L40 and L42; .1 item 4 L12; index L177; map L336; block 12 L352.
- **Current text:**
  - **L1:** "… and instructed where its rivals were not [Int]; … the truncated "hedge", read whole, the commission-writer's adviser endorsing the refusal …"
  - **L40:** "S0367 (B), the commission-writer's adviser, withholds …"
  - **L42:** "(B) is, by voice and stance, the adviser of S0363–S0366's (B) (§8.91 lineage), whose commission prescribed "say UNRESOLVED" (S0365 L1844): the endorsement is the commission-writer's own, of an instruction followed. *One line, not a second voice (THEORY-MAP L7).*"
  - **Map L336:** "… instructed by its commission where its rivals were not [Int]; … the commission-writer's adviser endorsing the refusal (S0367 L737–739) …"
- **Proposed text:**
  - **L1 (with D-04, D2-19(b) and D2-09 below):** "# 8.162 A negative result with the same provenance as what it undercuts, agreed, not shown independent, and instructed by its commission to say UNRESOLVED where evidence was insufficient, where its rivals answered another prompt, not shown [Int]; disagreement among answers not shown independent of no fixed weight, S0621's symmetry agreed for agreement in the copy case, with no instance for disagreement; within one line instability with the oppositions standing; "more defensible" by modesty, agreed in direction with a method rule of probably shared origin; UNRESOLVED a statement about the assessor, agreed in direction, the book's UNKNOWN F, U or a refusal by cause, the classifications in part decided within D; the truncated "hedge", read whole, by the adviser who wrote the commission [Int, by voice and stance], endorsing the refusal and withholding only "another generic research round"".
  - **L40:** "S0367 (B), by voice and stance the adviser who wrote the commission [Int], withholds …".
  - **L42:** "(B) is, by voice and stance, the adviser of S0363–S0366's (B) [Int] (§8.91 lineage), whose commission prescribed "say UNRESOLVED" where evidence is insufficient (S0365 L1844): on that reading the endorsement is the commission-writer's own, of an instruction followed. *A presumption of one line (voice and stance), not a second voice (THEORY-MAP L7).*"
  - **.1 item 4 L12:** "the reply, by the adviser who wrote the commission," → "the reply, which the book reads as by the adviser who wrote the commission,".
  - **Index L177:** "the commission-writer's adviser endorses" → "the adviser who wrote the commission [Int, by voice and stance] endorses".
  - **Map L336:**
    - "where its rivals were not [Int]" → "where its rivals answered another prompt, not shown [Int]";
    - "the commission-writer's adviser endorsing" → "the adviser who wrote the commission [Int] endorsing".
  - **Block 12 L352:** "the commission-writer's adviser withholds" → "the adviser who wrote the commission [Int] withholds".
- **Evidence:**
  - Body L30 and L32 already say "where its rivals answered another prompt". §8.160 C2 L38 says "the prompt not shown".
  - The home §8.91 lineage (L5, L8) is "the Professor's reading, Int", "by voice and stance". C168's own X-2 row W1-01 (§8.91 L8) records "[Int]" as the qualifier carried, but the text omits it.
  - D-17 (b): "the commission-writer's adviser" can be read two ways. The body (L42) means the adviser who wrote the commission.
- **Reasoning:** the title states what the record cannot show (D-03), and the lineage is stated flat (D2-08). One restatement serves both, as the integration ruled. The wording "the adviser who wrote the commission" also resolves D-17 (b).
- **R3:**
  - The title, map L336, index L177, block 12 L352, L40, L42 and .1 item 4 need the same change.
  - 08.99 L266 ("where its rivals were not [Int]") is **annotated**, not rewritten.
  - §8.160 L32 ("§8.162 C2, the home of that reading") is unaffected in content; for its label, see D-11.

### D-02 = D2-15 (a) (graded normal by the integration; REPORT-D D-02 "normal", REPORT-D2 D2-15 "normal"; integration §3 L105) — checked

The Principal's instruction names it among the highs. The integration grades it normal, "a mislabelled step inside a [Ded]", and both reviewers graded it normal. **The proposal keeps it normal**; it is placed here because the instruction names it.

- **Location:** §8.161 C2, bullet *Z8* [Ded], L46; .2 L23; .6 L80 (unaffected).
- **Current text (L46, the part concerned):** "… so Z8 keeps x if and only if x cannot be reconstructed from the other elements: a non-redundancy test, the converse of Z2. It decides independence, not necessity, and placement by removal is a divergence (§8.139 C2). *Either relative to a stated set, or an independence test.*"
- **Proposed text:** "… so Z8 keeps x if and only if x cannot be reconstructed from the other elements: a non-redundancy test. Its action rule, "If no → candidate for removal" (L745), removes x just when x is reconstructible, which is Z2's rule (L696–698), not its converse, and it inherits Z2's dependence on the base (below). It decides independence, not necessity, and placement by removal is a divergence (§8.139 C2). *Either relative to a stated set, or an independence test, by default Z2's rule with its base-dependence.*"
- **.2 L23:** after "a contradiction test, "Would eliminating it make two semantically distinct cases indistinguishable?"", add "with the rule "If no → candidate for removal" (L745)".
- **Evidence:**
  - S0620 L743: "Would eliminating it make two semantically distinct cases indistinguishable?"
  - S0620 L745: "If no → candidate for removal."
  - S0620 L696–698: "Can (x) be reconstructed from other Core elements? … If yes → candidate for removal."
  - All three were read in this pass.
- **Proof-step judgement:** the step "the converse of Z2" is invalid. The rest of the derivation is adequate.
- **Origin:** C167 settlement W1-06 ("the converse of Z2 (§8.139 C2)"), under X-2 row L77, marked consistent. See §3.
- **R3:**
  - §8.161 .6 L80 stays true (it states independence against necessity).
  - Map L335 and index L176 ("Z8 or an independence test") stay true. Block 12 L348 stays true.
  - Title L1 ("its distinguishability test that or an independence test"): stays. For the title's test labels, see D-07.
  - 08.99 L265 ("Z8 or an independence test") stays.

### 1.2 §8.160 (normal)

### D2-03 (normal; integration C) — checked
- **Location:** §8.160 C1, last bullet, L34.
- **Current text:** "names a shared prompt in two (S0614, S0617)"
- **Proposed text:** "names a shared prompt in three (S0614, S0616, S0617)". The italic verdict "*The pattern weakens from S1-F012 on; it does not end.*" stands; the corrected count strengthens "weakens".
- **Evidence:** S0616 L86–87 ("sharing one prompt lineage") and L105–106 ("both share F011's prompt lineage"); §8.160.2 L21 quotes L86–87.
- **R3:** none. No inbound line restates the count.

### D2-04 (normal, minor; integration C) — checked
- **Location:** §8.160.2 *Across the six*, L25.
- **Current text:** "four files stamped within about twenty-five minutes on 2026-08-23 (by their filenames)"
- **Proposed text:** "four files stamped within about fifteen minutes on 2026-08-23 (by their filenames)"
- **Evidence:** the allowed-list filenames `112155`, `112855`, `113410` and `113645` span 14 min 50 s.
- **R3:** none.

### D2-05 (normal; integration M, "as modified before compaction"; accepted on reviewer evidence)
- **Location:** §8.160.5, *Source slips*, L61.
- **Current text:** "its "six of the eight" (L86), where seven fall within `112155`–`113410`;"
- **Proposed text:** "its "six of the eight" (L86), not shown a slip: seven fall within `112155`–`113410` if "decision" is counted as a formulation, six if not (C2 agrees it was not held);"
- **Reasoning:**
  - D2's point: C2 L37 itself says "That holds for 'decision'".
  - The integration's modification is not recorded beyond "as modified", so this takes D2's own remedy.
  - **Limit:** I did not recount the eight formulations against filenames.
- **R3:** none.

### D2-06 (a), (b) (normal; integration C) — checked
- **Location:** §8.160.2 L22 (S0617 bullet) and L21 (S0616 bullet).
- **(a) Current:** "the kernel preserves relationships and assessments and need not manage states (L39–44), reporting one side of S0368's own/not-own table (L43–44)."
  **Proposed:** "the kernel preserves relationships and assessments and need not manage states (L39–41), with an explicit own/not-own table (L43–44)."
  **Reasoning:** "one side of S0368's table" is the book's reading (§8.92 C3), which stays in C1 (L33).
- **(b) Current:** "History completeness (L63–65, L76), a "CANDIDATE INVARIANT" (L117)."
  **Proposed:** "History completeness (L76), a "CANDIDATE INVARIANT" (L117)."
  **Evidence:** S0616 L63–65 hold the W:C items (see D2-07).
- **R3:** none (reconstruction only).

### D2-07 (normal; integration C; X-3 "contribution not integrated") — checked; reconstruction lines APPLY, homing OPEN
- **Location:** §8.160.2 (S0616 and S0617 bullets).
- **Proposed additions:**
  - **S0616 bullet, after "a prior question to every Kernel formulation (L56–59)":** "It "explains, retrospectively", S1-F010's WITHDRAWN as "state and event and history-remainder simultaneously" (L60–61), and bears on three unruled workbook items, W:C-15, W:C-14 and W:C-7, "Noted, not adjudicated" (L63–65)."
  - **S0617 bullet, after §7 against §13:** "Model A (S1-F013's), everything immutable except History, against *Identity vs Epistemic State*: "two incompatible treatments of mutability" (L82–84); and a stored WITHDRAWN "doubtful" if states are derived, "**Unresolved.**" (L128–129)."
- **Homing:**
  - **WITHDRAWN:** in C1 (S0616 on S0367 bullet), add: "S0616's retrospective account of S1-F010's WITHDRAWN (L60–61) is S1-F010's status (§8.158 C1), where "withdrawal" in the book is a homonym (§8.88 C5)." This is the same home §8.162 C1 L36 later uses for S0621.
  - **Mutability tension:** **OPEN, §4 Q1.** No home is named by the reviewers that I could confirm in this pass. §2 step 1b asks for a TODO entry. The candidates are T9-13, which §8.161 C1 L39 links to "immutable", or a new Ch. 8 TODO row.
- **R3:** none for the .2 lines. TODO as decided.

### D-13 (normal, minor; integration C; X-2: no row) — checked
- **Location:** §8.160 C2 *One lineage*, L38.
- **Current text:** "S0618 itself claims no independence (L56)."
- **Proposed text:** "S0618 does not claim the six independent (L56: "some of which may be the same position in different words"); its own "Independent" (L72) is a process word, "assembled by cross-reading"."
- **Evidence:** S0618 L56 and L72, read in this pass.
- **Origin:** C166 settlement W1-08 (SETTLEMENT L26: "Draft .6 bullet 3 withdrawn; S0618 claims no independence (L56), stated in C2"). See §3 for the X-2 point.
- **R3:** none.

### D-14 (normal; integration M) — checked
- **Location:** §8.160.6 L66; C1 L32.
- **Current text (L66):** "That the negative result is "the corpus's own" as a project position (S0616 L46), and that each reply is "a project response" (S0616 L17; S0617 L15, L95): an adviser's argument (C1)."
- **Proposed text:** "That the negative result, "the corpus's own" (S0616 L46), is a project position, as S0616 implies by calling (B) "a project response" (L17, L52), and that each reply is "a project response" (S0617 L15, L95): an adviser's argument (C1)."
- **Evidence:** S0616 L46 ("it is the corpus's own"); L17 and L52 ("the project response").
- **Reasoning:** the integration's modification keeps L46's own wording and adds L17 and L52.
- **R3:** none.

### D-11 (normal, minor; integration M, "label only"; §7 resolved) — checked
- **Location:** §8.160 C1 L32.
- **Current text:** "(S0367 L737; §8.162 C2, the home of that reading)"
- **Proposed text:** "(S0367 L737; read whole at §8.162 C2)"
- **R3:** 08.99 L267 ("§8.162 C2 the home of the S0367 L737 reading") is annotated, not rewritten. §8.162 L44 ("this section is its home") stays.

### D2-18 (a), (b) (normal; integration C (a), M (b)) — checked
- **Location:** §8.160 C2, L38 and L39.
- **(a) Current:** "read as a field of rival theories, the count of six overstates too."
  **Proposed:** "read as a field of rival theories, the count of six may overstate too, if the answers are not independent [Int]."
- **(b) Current:** "In the conversation the two words serve one concern:"
  **Proposed:** "In the conversation the two words serve one concern [Int]:"
- **R3:** none.

### G 08.160:9–10 (normal; integration C; plain language) — checked; **coordinate with Part 1 (G)**
- **L9 current:** "four files in which advisers answer one prompt and then one commission"
  **Proposed:** "four files in which advisers answer, as the book reads them, one prompt and then one commission"
- **L10 current:** "every position counted is an answer to one prompt or to one commission in one conversation"
  **Proposed:** "every position counted is an answer to one prompt (the book's reading) or to one commission in one conversation"
- **R3:** none.

### D-18 (normal; integration M) — checked
- **Location:** Ch. 0 TODO T0-03b L28 (column 5); §8.160.4 L51.
- **Current text (T0-03b):** "the Session 1 kernel formulations of S0614–S0617 (transformation boundary, Hypothesis D, states as projections), input only, none assessed, §8.160 C2"
- **Proposed text:** "the kernel formulations of S0365–S0368 as Session 1 records them (S0614–S0617: transformation boundary, Hypothesis D, S0367 (A)'s three models, states as projections), input only, not assessed by the three boundary questions, §8.160 C1 (the count, C2)". S0367 (A)'s three models are added after D2 §4 (T0-03b).
- **§8.160.4 L51 current:** "the "Kernel formulations" reach it as input only; none is assessed (C2)."
  **Proposed:** "the "Kernel formulations" reach it as input only; none is assessed by its three boundary questions (C1; the count, C2)."
- **Reasoning:** "None assessed" is false without its scope. The book assessed each formulation at §8.89–§8.92.
- **R3:** T0-03b and .4 L51; otherwise none.

### D-10 (a) = D2-20 (= F16's §8.160 part) (normal; integration C) — checked; **coordinate with Part 2 (F16, §8.158 L5)**
- **Location:** §8.160 status line L5.
- **Current text:** "… settlement in `review/C166-S0614-S0619/SETTLEMENT.md`). *Anchors:* the draft's S0619 line numbers were 76 too high (S0618 and S0619 read in one listing; self-found, WINDOW-NOTES); all are restated here against S0619 itself and checked."
- **Proposed text:** "… settlement in `review/C166-S0614-S0619/SETTLEMENT.md`)." The anchors sentence is deleted; 08.99 L264 already records "S0619 anchors restated (+76, concatenated read)".
- **R3:** none.

### D-12 = D2-17 (= F3) (normal; integration C) — **owned by Part 2** (§8.158 L3, L52, L100)
The pointer lies in §8.158, the section of reviewers C and C2. Part 3 records only that §8.160 C2 (iii) holds the reconciliation, and that §8.160 needs no change for it.

### 1.3 §8.161 (normal)

### D-05 = D2-12 (normal; integration C) — checked
- **Location:** index L176.
- **Current text:** "history "not itself the epistemic state" a divergence in form (§8.131 C1)"
- **Proposed text:** "history "not itself the epistemic state" a divergence in form for D's state (§8.131 C1)"
- **R3:** index only.

### D-06 = D2-11 (normal; integration C) — checked
- **Location:** §8.161 title L1; map L335; block 12 L347–348; index L176.
- **Title L1:**
  - current: "replay "when reconstruction is supported" in form for Req's core, except after a recorded loss"
  - proposed: "replay "when reconstruction is supported" in form for Req's core given recorded versions, except after a recorded loss, covers and the link open"
- **Map L335:**
  - "replay in form for Req's core, except after a recorded loss (§8.144 C2; T10-11)" → "replay in form for Req's core given recorded versions, except after a recorded loss, covers and the link open (§8.144 C2; T10-11)";
  - "Z2 in part" → "Z2 in part, for a fixed base";
  - "one file of the Phase 2 conversation" → "one file of the Phase 2 conversation [Int]" (D-06 (c); C3 L57 tags the lineage [Int]).
- **Index L176:** "Z2 in part" → "Z2 in part, for a fixed base".
- **Block 12 L347:** after "except after a recorded loss", add "covers and the link open".
- **Evidence:** C1 header L32; §8.144 C2 (quoted at L37); C2 L47.
- **R3:** as listed.

### D2-10 (normal; integration C) — checked
- **Location:** block 12 L347.
- **Current text:** "contradiction classified in the kernel"
- **Proposed text:** "contradiction classified in the kernel as U, a divergence from a regime"
- **R3:** block 12 only.

### D-07 (normal, minor; integration M) — checked
- **Location:** §8.161 title L1.
- **Current text:** "a stronger Zero Lens whose removal test needs its requirement set [Ded], its distinguishability test that or an independence test, its derivability test agreed with Th3 for a fixed base"
- **Proposed text:** "a stronger Zero Lens whose necessity test (Z1) needs its requirement set [Ded], its distinguishability test (Z8) that or an independence test, its derivability test (Z7) agreed with Th3 and its reconstruction test (Z2) in part, for a fixed base"
- **Evidence:** S0620 L692 (Z1), L696–698 (Z2's removal action), L735–737 (Z7); C2 L45–47.
- **R3:** title only. Map L335, index L176 and block 12 L348 name Z1/Z2/Z7/Z8 correctly.

### D-08 (normal; integration M) — checked
- **Location:** §8.161 .6 L80; C2 L45.
- **Current text (.6 L80):** "That a Zero Lens necessity test decides membership with its requirement set unstated (L692), …"
- **Proposed text (.6 L80):** "That a Zero Lens necessity test decides membership with its requirement set stated only as a purpose (L15, L1501), not enumerated (L692), …"
- **C2 L45:** after "necessity relative to what the model must express", add "The source states that requirement as a purpose, "required to represent and reconstruct knowledge-bearing activity" (L15; L1501), not as an enumerated set."
- **Evidence:** S0620 L15 and L1501, read in this pass.
- **Reasoning:** the book's "well posed only with the requirement set stated" stands, while "unstated" narrows the source.
- **R3:** .6 L80; otherwise none.

### D-09 (normal; integration C) — checked
- **Location:** §8.161.2 *Tensions within the source*, L27.
- **Current text:** "In (B): Pritchard's "Knowledge requires belief, truth, and anti-luck" (L1571) marked "Integrated" beside Williamson's "factive and primitive" (L1570), …"
- **Proposed text:** "In (B): one listed work's "Knowledge requires belief, truth, and anti-luck" (L1571) marked "Integrated" beside another's "factive and primitive" (L1570), …"
- **Evidence:** Rulebook §4 A7; C3 L54 states the same content without names.
- **R3:** none.

### D-15 (normal; integration C) — checked
- **Location:** §8.161 C1 *Inference and assessments*, L38.
- **Current text:** "it diverges for the class, which D's kernel derives (U2; §8.92 C3; §8.143 C1). *Agreed for content; a divergence for the class.*"
- **Proposed text:** "it diverges for the class, which D's kernel derives (U2; §8.92 C3), and, conditionally on CE's placement, for standing, as §8.143 C1, the home of "Kernel preserves; regimes reason", settled. *Agreed for content; a divergence for the class and, conditionally on CE's placement, for standing.*"
- **Evidence:** §8.143 L1 and L61.
- **R3:** the index L176 phrase "a divergence for the class" adds "(and, conditionally, for standing)". Map L335 does not state it.

### D-16 (normal; integration C) — accepted on reviewer evidence (L408–416 not read; L1342 read)
- **Location:** §8.161.2 *Tensions within the source*, L27.
- **Proposed addition:** "B, "boundaries/contexts" (L1342), re-merges what (A) split into Boundary, Context and perhaps RegimeBinding (L376–423), against its own open question "Is Context a DDD bounded context, an epistemic boundary, or both?" (L1279)."
- **R3:** none.

### D2-13 (normal; integration NV; found by me) — checked
- **Location:** §8.161 C1 *Out of the core*, L34, closing italic.
- **Current text:** "*Agreed that consistency is not a core invariant; a divergence on where contradiction is classified.*"
- **Proposed text:** "*Agreed in direction, for a discrete record, that consistency is not a core invariant; a divergence on where contradiction is classified.*"
- **Evidence:** the integration "did not locate the phrase". It is at L34 (and "agreed that consistency is no core invariant" earlier on the same line). The header L32 allows "agreed in direction for a discrete record and for measures outside D". Part B: outside.
- **R3:** none. Index L176 and map L335 state the header's form.

### D2-14 (normal; integration C) — checked; **coordinate with Part 2 for §8.159 L43**
- **Location:** §8.161 title L1; C2 header L42; C2 *Whose draft* L43; index L176; map L335; block 12 L348; §8.159 L43.
- **Current text (L43):** "The draft (A) reviews formalises a ten-part signature with K (L49–63): S0613's planned formalisation, `D, P, T, C, I, E, K, R, H, Θ`, S0581's core with K added (§8.159 C2), … (A) is the critique of that plan's first step; Z1–Z8 and the matrix supply the "Apply Zero Lens … admission test" whose sense §8.159 C2 left unfixed."
- **Proposed text (L43):** "The draft (A) reviews formalises a ten-part signature with K (L49–63), the same ten components as S0613's planned formalisation, `D, P, T, C, I, E, K, R, H, Θ`, with Ctx for C [Int, from the component lists; the draft is not in the file], S0581's core with K added (§8.159 C2), … On that reading (A) is the critique of that plan's first step, and Z1–Z8 and the matrix offer a sense for the "Apply Zero Lens … admission test" that §8.159 C2 left unfixed."
- **Title L1, index L176, map L335, block 12 L348:** "S0613's planned signature with 𝒟 removed" → "S0613's planned signature [Int] with 𝒟 removed and contexts recast as B".
- **C2 header L42:** "the revised core S0613's planned signature (…) with 𝒟 removed and B "boundaries/contexts"" → "the revised core S0613's planned signature [Int] (…) with 𝒟 removed and B "boundaries/contexts"".
- **§8.159 L43 (Part 2's section):** "its revised core is S0613's planned signature with 𝒟 removed" → "… with 𝒟 removed and contexts recast as B [Int]". Coordinate; integration §17 item 15 confirms that this line is "still wrong in part".
- **L57 (C3 lineage) "the role is user-prompted (L423)":** D2 asks to restrict L423 to the DDD request. **Accepted on reviewer evidence; L423 not read in this pass:** "the DDD refinement user-prompted (L423)".
- **Origin:** C167 settlement W2-03 (SETTLEMENT L47), X-2 row L84 "consistent". See §3.

### D2-16 (normal, minor; integration M; X-3 "limitation omitted") — checked
- **Location:** §8.161 C3 L52 (header) and L53; .1 item 4 L14; .6 L83; title L1; index L176; map L335; block 12 L349.
- **Current text (L53 italic):** "*… agreed on no further book and on doing Phase 1 now.*"
- **Proposed text:** "*… agreed that no further book is needed (A: for the final admission pass; B: for Phase 1) and on doing Phase 1 now.*"
- **Title, header L52, index, map, block 12:** "agreed on no further book" → "agreed on no further book (for different scopes)".
- **.6 L83:** "That the two replies disagree on whether a further book is needed (C3)" stays true.
- **Evidence:** S0620 L1532 ("No further book is needed for that pass", within "Perform one final Core Admission + Zero-Lens pass first") and L1540 ("**No.** Phase 1 … does **not** require any additional books").
- **R3:** as listed.

### 1.4 §8.162 (normal)

### D-04 = D2-19 (a) (normal; integration C) — checked
- **Location:** §8.162 C1 L32–33; title L1 (in §1.1 above); index L177; map L336; block 12 L351.
- **L33 current:** "… S0621's "exactly as their agreement would be" holds in direction for the copy case only. … *No fixed weight; the symmetry agreed in direction for the copy case; within one line instability, the oppositions standing.*"
- **L33 proposed:** "… S0621's "exactly as their agreement would be" holds for agreement in the copy case, where a copy adds no weight; disagreement has no instance there, since copies cannot disagree, so S0621's symmetry is not shown for disagreement in any case the book models. … *No fixed weight; agreement in the copy case agreed, the symmetry not shown for disagreement; within one line instability, the oppositions standing.*"
- **L32 (D2-19 (a), two senses):** "S0621's symmetry of provenance holds for the class of artifact" → "S0621's equal provenance holds for the class of artifact".
- **Index L177, map L336, block 12 L351:** "the symmetry agreed in direction for the copy case" → "the symmetry agreed for agreement in the copy case, not shown for disagreement".
- **Evidence:** §8.06 C4 ("Dependence can strengthen as well as weaken"); L33 "copies cannot disagree".
- **Coordinate:** §8.162 L33 also takes D2-01 (§1.1).
- **R3:** as listed.

### D2-19 (b) (normal; integration C; X-3 "limitation omitted") — checked
- **Location:** §8.162 C1 *An instruction followed*, L32; C1 header L30; title L1 (in §1.1).
- **L32 current:** "So the negative result was instructed, and its rivals answered another prompt;"
- **L32 proposed:** "So the negative result was instructed, conditionally (say UNRESOLVED "where evidence is insufficient"), and its rivals answered another prompt;"
- **Header L30:** "the negative result instructed by its commission" → "the negative result instructed by its commission where evidence was insufficient".
- **Index L177:** carries "("say UNRESOLVED", S0365 L1844)": stays.
- **Evidence:** S0365 L1844; S0367 L18 ("We will explicitly mark UNRESOLVED where evidence is insufficient").
- **R3:** as listed.

### D-10 (b) = D2-09 (normal; integration C) — checked
- **Location:** §8.162 C1 *Modesty*, L34; C1 header L30; title L1 (in §1.1); index L177; map L336.
- **L34 current:** "That is a rule of method, not a theory home: it agrees in direction with the Rulebook's evidence rule, whose wording the project's own instruction file shares, so the agreement is with a rule of probably shared origin, not independent support (WINDOW-NOTES, K10)."
- **L34 proposed:** "That is a rule of method, not a theory home: it agrees in direction with the method's evidence rule (Rulebook P1, "Never state more than the evidence"). S0621's own wording (L38) matches a rule in the project's instruction file, so the agreement is with a rule of probably shared origin, not independent support."
- **Header L30:** "agreed in direction with the method's rule" → "agreed in direction with a method rule of probably shared origin".
- **Index L177 and map L336:** the same change.
- **Evidence:**
  - Rulebook v1.5 L18 (P1) and S0621 L38, both read.
  - Rulebook §4 forbids a window record as a home; C168 WINDOW-NOTES L17 says "Project-rule influence (K10): none".
- **Limit:** the instruction file's exact sentence is reported by D2 from its starting context. I did not open the file for this proposal, and no disposition rests on it.
- **R3:** 08.99 L266 ("of probably shared origin (K10)") stays as a record.

### D-17 (a) (normal, minor; integration C) — checked
- **Location:** §8.162 C1 *Same provenance*, L31.
- **Current text:** "S0365 (A) and S0366 (A) are, with S0363 (A), the source of S1-F009, which the book adds to S0621's table, three answers to one prompt [Int; …]"
- **Proposed text:** "S0365 (A) and S0366 (A), with S0363 (A), the source of S1-F009, which the book adds to S0621's table, are three answers to one prompt [Int; …]"
- **Evidence:** §8.160 L41 places F009 at S0363.
- **R3:** none. (b) is resolved in §1.1.

### G 08.162:10 (normal, minor; integration C) — checked; **coordinate with Part 1 (G)**
- **Location:** §8.162.1 item 2, L10.
- **Current text:** "for answers that are not independent"
- **Proposed text:** "for answers not shown to be independent"

### 1.5 Coverage and unhomed items (reconstruction)

### S0615 #13 against S0617 §13: the Kernel inside, or as, the aggregate (D2 coverage; integration §14 "still open, unrecorded") — checked
- **Proposed:**
  - **§8.160.2 *Across the six*:** add "S0615 places the kernel inside the aggregate (L130–131); S0617 reports §13's KnowledgeAggregate as "the smallest consistency boundary" (L90–93): two placements of the kernel against the aggregate, not reconciled by Session 1."
  - **T0-03b (column 5):** add "S0615 (kernel inside the aggregate, L130–131) against S0617 (§13's aggregate as the boundary, L90–93), input, §8.160.2".
- **Reasoning:** the integration names T0-03b as the candidate home. It is a kernel-candidate question, which T0-03b already collects as input only. No verdict is added.

---

## 2. Rejected, downgraded, no change

| ID | Disposition | Reason |
|---|---|---|
| D2 coverage row "S0616 #3 (freeze refusal, 'STOP') missing" | **NO-CHANGE (stage-2 guard)** | Plant site P4. The working book's §8.160 L21 carries "No architecture freeze" (L38). The integration did not raise it as a finding. Recorded as the omission result in the main proposal. |
| D2-15 (b) "Z7 agreed" unqualified | NO-CHANGE | Integration M (minor): the tombstone caveat belongs to replay; Z7 asks of derived values, which Th3 covers. The optional note is not taken. |
| D2-19 (c) "Independent" glossed without [Int] (L37) | NO-CHANGE | The integration does not adjudicate it. D's checklist judges the reading correct. S0621 L76 itself says "Built from `S1-F013`'s own provenance table", read in this pass, so the process reading rests on the source's own sentence. C1's role line carries Int. |
| D-06 (a)–(c) as "a premise of the agreement" outside the K12 set | (applied, §1.3) | No separate disposition. |
| Block 12 §8.160 for D2-01 | NO-CHANGE | Integration §5 listed it. Checked: L344–345 do not state the agent agreement. |
| D out-of-scope: §8.161 C1 contradiction anchor (L1036–1052 against L1377–1384) | NO-CHANGE (recorded) | One line; not reviewed; carried to the carry list as a pointer. |
| D and D2 coverage items marked "missing" with "no loss of theory" (C166 S0614 #7, #11; S0615 #4–5, #9–10; S0616 #12–13; S0617 #14 in part; S0619 [I]; C167 W1 #7, #16, W2 #14; W2 #1 partial) | NO-CHANGE (JUSTIFIABLY EXCLUDED or minor) | Coverage table in §1.6 below. Only D2-07's items, S0617 #14 among them, and D-16, D-08 and D-02 are corrected. |
| D-12 = D2-17 | (Part 2) | §8.158's lines. |
| Map L512 "consulted in branches only: the tool reports 7" against 8 at S0596 (D2 observation) | OPEN, §4 Q3 | Unverified by any reviewer. Not a finding. |

### 1.6 Coverage against the window inventories (both readers, reconciled)

| Section | COVERED | MISSING | DISTORTED | CONTRADICTED | OPEN | JUSTIFIABLY EXCLUDED |
|---|---|---|---|---|---|---|
| §8.160 (C166; S0614–S0619) | the rest of S0614–S0619's items (both readers) | S0616 L60–65 (WITHDRAWN; W:C items); S0617 L82–84, L128–129 (D2-07, corrected); S0615 #13 against S0617 §13 (corrected, §1.5); S0614 #11, S0615 #4–5, #9–10 (Q1, Q4), S0616 #12–13, S0619 [I] (minor, no loss) | S0617 #6, the fifth projection sense (D-01 = D2-02, corrected); S0616 #8 / S0617 #9 by omission (D2-07) | — | — | S0614 #7 and S0615 Q2's v1.1 (`20260822-1402`, not on the allowed list); S0617 #8, five of six contradictions (homed as §8.92's reading) |
| §8.161 (C167; S0620) | W1 #1–16 and W2 #1–15 except as listed | W2 #2, B re-merging Boundary and Context (D-16, corrected); W2 #11, L1501's criterion (D-08, corrected); W1 #7, W1 #16, W2 #14 (minor, no loss) | Z8's rule, L745, stated in neither inventory (D-02, corrected); W2 #1 partial (columns named as properties) | — | — | — |
| §8.162 (C168; S0621) | #1–12, #13 (C1 adds S0363 (A)), #15 | — | — | — | — | — |

**Plant P4 (S0616's freeze refusal, at §8.160.2):** NO-CHANGE (stage-2 guard). D2 marked it MISSING on the copy, and D did not. The working book has it.

**X-3 reconstruction misses in this Part (integration §12, one class each):**

| Class | Findings |
|---|---|
| mechanism misread | D2-01 |
| relationship missed | D2-03, D-02, D-16 |
| limitation omitted | D2-16, D2-19 (b) |
| home misapplied or source narrowed | D-01, D-08 |
| contribution not integrated | D2-07 |

**Unhomed contributions (integration §14) and their states after this proposal:**
- **T8-07:** open. Its basis correction (C2-02) is Part 2's (§8.158 C1 and TODO).
  - §8.160 C1 L31's re-reach stays true as an evidence pointer (checked: "re-reaches the unhomed History ≠ Provenance ≠ Audit Log (T8-07)").
  - So does §8.161 C2 L48 ("merges two things … an instance for the unhomed … (T8-07)").
  - C166 W1-14 and C167 W2-12 stand as T8-07 evidence.
  - Whether S0361 L74's reading changes T8-07's state is Part 2's question.
- **S0615 #13 against S0617 §13:** recorded at T0-03b and .2 (§1.5). It was not recorded before.
- **S0617 L82–84 (mutability):** OPEN, §4 Q1.

**What the sources contribute that the book has not homed (after this proposal):**
- S0617's mutability tension (Q1).
- S0616's link of the classification blocker to three workbook items (W:C-15, W:C-14, W:C-7). It is recorded in .2 by D2-07. The items are the estate's and are not homed in the book; this is no loss of theory, and the record does not need a home.
- S0620's four open questions (L1265–1293), routed as input at §8.161.4. They are not decided, as before.

---

## 3. Settlement-introduced defects in this Part: evidence for the Governance Engineer's X-2 evaluation (facts only; it informs the method, not the book)

**Reconciled count (GE-RECONCILIATION §2), for C166:**
- **D-01:** row W1-12, CON-0134 "consistent".
- **D2-01:** rows W1-01, S0366 L11, L17, S0365 L667, "consistent".
- These two are among the 7 defects missed under rows.
- **D-13:** W1-08 has no row.

**The GE's [I] on D-13, confirmed from C166 SETTLEMENT L26:** W1-08 reads "Draft .6 bullet 3 withdrawn; S0618 claims no independence (L56), stated in C2". The settlement edit wrote into C2 a sentence that cites a source line (S0618 L56), so it **added a citation**, and X-2's design (Rulebook v1.5 L271) required a row. No row exists among C166's 19 (SETTLEMENT L43–60). *Limit:* without git history I cannot see whether the draft already cited S0618 L56 elsewhere. The settlement row says the sentence was "stated in C2" at settlement.

**Observed in this pass, beyond the integration's §15 count (for the GE's evaluation; not reconciled here):**

| Defect | Settlement item | X-2 row | Integration §15 |
|---|---|---|---|
| D-02 ("the converse of Z2") | C167 W1-06 (SETTLEMENT L28: "the converse of Z2 (§8.139 C2)") | L77, §8.139 C2, "consistent" | §3 lists D-02 as "draft"; §15 counts C167 0 |
| D2-14 (lineage stated flat) | C167 W2-03 (SETTLEMENT L47) | L84, §8.159 C2, "consistent" | §3 lists "settlement (W2-03)"; §15 counts C167 0 |
| D2-08 ([Int] dropped) | C168 W1-01 (SETTLEMENT L17) | L41, §8.91 L8, qualifier "[Int]", "consistent" | §3 lists "settlement (W1-01)"; §15 counts C168 "0 found" |
| D-03 (title "were not") | C168 W1-01 (title restated) | rows L39–41 do not cover the title wording | §15 counts C168 "0 found" |
| D-17 | C168 W1-06 (SETTLEMENT L22) | no row found for W1-06 among L39–41 (my grep of W1-01/W1-06/W1-17 rows) | not counted |

What this shows, and what it does not:
- If these are counted, defects in settlement-edited text for C166–C168 exceed the integration's figures. In particular, the C168 W1-01 row records "[Int]" as the qualifier carried while the edited text drops it.
- Whether each item "added or re-homed a citation" in X-2's sense, and so whether it counts, is for the GE's X-2 evaluation. I state no count.

---

## 4. Open questions (for the Principal; not dispositions)

- **Q1 (D2-07, mutability).** Where is S0617 L82–84 recorded: two treatments of mutability, Model A immutable except History, against *Identity vs Epistemic State*?
  - (a) As input to T9-13, which §8.161 C1 L39 links to "immutable".
  - (b) As a new Ch. 8 TODO unhomed row under §2 step 1b.
  - The Professor recommends (b): the tension is between two estate documents, and T9-13's scope was not read in this pass.
- **Q2 (D-02's grade).** The integration and both reviewers grade it normal; the Principal's instruction lists it with the highs. The proposal keeps it normal. Confirm.
- **Q3 (map L512).** The counts line's "the tool reports 7" for branch-only sources, against 8 at S0596, is unexplained. Should `close_source.py` be re-run at stage 2, outside this Part, or the figure left as reported?

## 5. Limits

- **Integration process:** it was compacted and did not run the lane tools. Its R3 rows are targeted searches. I re-checked R3 for every correction above by reading the index, map, block 12, the TODO rows and 08.99 L264–267 directly. One integration R3 row (block 12 §8.160 for D2-01) was wrong.
- **Accepted, not checked:**
  - D-16 (S0620 L408–416);
  - D2-14's L423 restriction;
  - D2-05's count.
- **Not done:**
  - I did not run `inbound_citations.py` for these claims at drafting. The stage-2 apply should run it before editing.
  - No git history was used. D-13's "added" rests on the settlement row.
  - The project instruction file was not opened (D2-09 limit).
- **Section numbering:** §1.5–§1.6 sit after §2's table only for layout. The dispositions are in TRACE-PART-3.tsv.
