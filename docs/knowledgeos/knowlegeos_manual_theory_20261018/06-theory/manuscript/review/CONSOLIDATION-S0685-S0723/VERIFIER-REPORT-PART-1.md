S0685–S0723 PART 1 VERIFIER REPORT

Verifier for stage 2, Part 1 (Rulebook v1.6 §6.5 control 2). Commission: `06-theory/manuscript/review/CONSOLIDATION-S0685-S0723/VERIFIER-COMMISSION-PART-1.md`. Lane root: `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/`. Date: 2026-12-04.

## 0. Starting context, independence, State check

**Independence.** I am a fresh session. I am not the Professor, not reader A, not any other reader and not the integration reviewer. I have verified no other Part.

**What I was shown before starting.** None of it showed any outcome of this settlement's verification. I used none of it for any judgement.
- **Instruction files:**
  - the user's global CLAUDE.md (Anthropic SDK notes);
  - the project CLAUDE.md (description of the voting platform);
  - `.claude/CLAUDE.md` (EP/EKS process; duties to keep session logs, CONTEXT, plans and commits). I did not follow those duties: they conflict with my read-only role.
- **Repository state:** a git-status snapshot. It lists the 12 modified Part 1 book files as uncommitted.
- **Recent commit subjects:** "consolidation S0685-S0723 stage-2 Part 1 verifier commission", "GE check of the Part 1 verifier commission …", and the GE session-log line saying the verifier was commissioned and dispatched.
- **Injected text:**
  - MCP server instructions and the commit-attribution reminder (not used);
  - a SessionStart hook block after the context compaction, with MEMORY/CONTEXT headings and a line from today's session log. That line says Part 1 is ready from the Professor, gives the record's sha256 prefix 92405e6c…, and says the verifier was dispatched.
- **Session continuity:** my session was compacted once, mid-task. I resumed from my own summary and scratch files. No other agent's work entered.

**State check: PASS.** All 13 sha256 values match the commission table exactly:
- CONCEPT-REGISTER a6c88ef3…
- THEORY-MAP df926fe4…
- 09.SUMMARY f8c075e5…
- 09.00 64a4980c…
- 09.01 2ca3dbea…
- 09.04 2da233e8…
- 09.05 8d66df89…
- 09.06 4d4456c4…
- 09.07 418f79e7…
- 09.08 57a8bee6…
- 09.09 a4bf918b…
- 09.99 08a840de…
- STAGE2-PART-1 92405e6c…

**Diff against the frozen copy (BOOK-UNDER-REVIEW).** The changed lines are exactly those in record §0:
- index L3, L11, L15, L17–19, L40–41, plus one inserted line (now L42);
- 09.01 L92, L113;
- 09.04 L54;
- 09.05 L51;
- 09.06 L188;
- 09.07 L15, L32, L94, L111, L120, L133;
- 09.08 L15–16, L50;
- 09.09 L40, L42, L118;
- 09.SUMMARY L8, L16, L18–19;
- map L180, L431–433;
- 09.99: one row appended (L124);
- register: 46 cells in 30 rows (reviewed 30, history 7, meaning 5, role 3, sources 1). No status cell changed. All 279 rows parse with 14 columns.

There are no edits outside the record.

## 1. Edits table

Columns: # · finding · source/home read · judgement · phrase read · counter-evidence search (limit) · reason / exact fix.

**#1 · A-03 · §9.1 L92, L94, L98, L120 (result 8) · FAITHFUL.**
- Phrase: "(𝒮, X, M, G, I_S, I_T, I_R, out, Req), with out the reply map of result 8".
- Search: fixed string "(𝒮, X, M, G" across the R3 lines; "(s, x, m(s, x))" in 09.21. Only §9.20 L24 restates the old tuple (deferred to Part 3). 09.21 L40's "(s, x, m(s, x))" is §9.1 L94's step triple, not the type tuple. Limit: explicit citations plus the named files only.
- Reason: result 8 (L120) defines out : 𝒮 × X → Reply. The tuple now names it.

**#2 · A-04 · §9.1 L101–113 · FAITHFUL.**
- Phrase: "Condition (ii) cannot be dropped from these conditions … not that every restoration of C3 needs it".
- Search: "necessary", "only inside", "unless" in the R3 lines. Several restatements still read result 5 as necessary (§3 below). Limit: the R3 output plus named files.
- Reason: clear_used shows non-redundancy within the sufficient set only.

**#3 · A-16 · §9.4 L54; S0049 L114–130 (allowed list; hash matches) · FAITHFUL. Wording beyond A's.**
- Phrase: "[S0049 L121] … Governance pen [S0049 L126] … storage co-location [S0049 L127] … neither channel is enforced (CON-0102)".
- Search: I read S0049 L119–127. L121 has "Verified … read only transitions[] and grants[]". L126 has "held today by policy only". L127 has "dischargeable by one stated constraint". corpus_quote_check finds 20 quotes in 09.04 with 0 not found. Limit: S0049 only.
- Reason: the Professor added the verbatim quotations and split the two channels. They match the source, and "latent" is kept.

**#4 · A-19 · §9.5 L51; §2.8 L261–262; CON-0082, CON-0083 · FAITHFUL.**
- Phrase: "E9 and E10 candidates, provisional, CON-0082, CON-0083; Ch. 2 §2.8.8".
- Search: register status of both rows is PROVISIONAL. Limit: §2.8 L240–290.
- Observation, outside the edit: E8 is unmarked at the source too. This predates the edit; no action.

**#5 · A-15 · §9.6 L122, L126, L188, L216; REPORT-A A-15 · FAITHFUL. Wording beyond A's.**
- Phrase: "given an injective content-derived act identity (K2; Analysis 2 step 1)".
- Search: "injective" in 09.06. The full premise (L122/L126) reads "injective on acts, or acts with identical read fields are stipulated to be one act". Limit: 09.06 only.
- Reason: conservative (it states the first disjunct), and the step pointer leads to the full premise.
- **Change-record inaccuracy:** record §6 and the origin column say "injective" is the Professor's. It is A's own text (REPORT-A L34). Only the step pointer is the Professor's.
- Optional: "(K2, or acts with identical read fields stipulated to be one act; Analysis 2 step 1)".

**#6 · A-11 · §9.7 L15; §8.6 C3 L62 (S0091 L715, allowed; hash matches) · FAITHFUL.**
- Phrase: "*A further line, not shown independent of §1.14.1's* (shared origin not excluded …)".
- Source: S0091 L715, "must NOT be counted as independent corroboration".
- Reason: uses the Rulebook form "not shown independent".

**#7 · A-01 · §9.7 L32, L86, L94, L133; REPORT-A A-01 · FAITHFUL IN PART.**
- Phrase: "what is shown, under step 4's premise …, is that each needs a common, versioned value; without that premise, only that the applications compute the same function on the records held".
- Search: "K3", "K5" in 09.07. L94 and L133 carry "under K3, K5"; A's proposed text included them. Limit: 09.07.
- Reason: L32 drops K3 and the stipulation K5, which result 4 rests on.
- **Exact fix (L32):** "what is shown, under K3 and the stipulation K5 and under step 4's premise (each choice's disagreements persist whatever the other choices are), is that each needs a common, versioned value; without that premise, only that the applications compute the same function on the records held".

**#8 · A-01 · §9.7 L86, L94 · FAITHFUL.**
- Phrase: "and under step 4's premise (… L86) … without that premise only extensional equality follows".
- Reason: matches L86. "with §1.10's premise" is slightly ambiguous but acceptable.

**#9 · A-01 · §9.7 L111 · FAITHFUL. Wording beyond A's.**
- Phrase: "step 4 (under that step's premise, L86)".
- The Professor added the L86 pointer, which is correct.

**#10 · A-11 · §9.7 L120 · FAITHFUL. Wording beyond A's.**
- Phrase: "(Src; Int; a line not shown independent of §1.14.1's)".
- The Professor kept the parenthesis with the Rulebook form instead of dropping it.

**#11 · A-01 · §9.7 L133 · FAITHFUL.**
- Phrase: "Under K3, K5 and step 4's premise (L86)" plus the fallback.

**#12 · A-11 · §9.8 L15, L16 · FAITHFUL.**
- Phrase: "a further line not shown independent … §8.6 C3, CON-0127".

**#13 · A-06 · §9.8 L50, L68, L98 · FAITHFUL. Wording beyond A's.**
- Phrase: "θ(u) is fixed by a stated meta-evaluator or root for policy items (F31, L68)".
- Reason: proof step 3 uses F31 (L68, L98). The Professor added the L68 anchor, which is correct.

**#14 · A-05 · §9.9 L40, L44 · FAITHFUL.**
- Phrase: "a versioned policy f_{x,u} of the relying party x".
- Reason: matches L44's f_{x,u}.

**#15 · A-05 · §9.9 L42, L44 · FAITHFUL.**
- Phrase: "or outcomes be **accepted by x** under f_{x,u} (a premise)".
- Reason: matches L44's "accepted by x".

**#16 · A-12 · §9.9 L118; 08.00 row 8.166; 08.166 header and C2–C3 · FAITHFUL.**
- Phrase: "S0630 has since been read too, at §8.166 C2–C3 (window C172)".
- Reason: 08.166's header gives C172, and its candidate table is in C3.

**#17 · A-12 · 09.00 L3 · FAITHFUL.**
- Reason: as #16.

**#18 · A-10 · 09.00 L11 · FAITHFUL** for its own change ("(closed reading)", twice).
- The same line still carries the A-04 defect; see §3.

**#19 · A-09 · 09.00 L15; CON-0118, CON-0270 · FAITHFUL.**
- Phrase: "a two-valued response cannot fire on an undecidable condition … (CON-0270, provisional)".

**#20 · A-01, A-02 · 09.00 L17; §9.7 whole · FAITHFUL.**
- Phrase: "result 4 under K3, K5 and step 4's premise".
- Record clarity only: the old S0201 annotation in this row now refers to a phrase the row no longer contains.

**#21 · A-07 · 09.00 L18; §9.8 L50 (Lemma D) · FAITHFUL.**
- Phrase: "conditional (CE*, F26, F31), for cuts crossing no recorded loss that drops identities".

**#22 · A-08 · 09.00 L19; §9.9 · FAITHFUL.**
- Phrase: "trust in a source (T-a) as an assessment".

**#23 · A-14 · 09.00 L40; §9.7.4 · FAITHFUL.**
- K5's home is §9.7.4.

**#24 · A-13 · 09.00 L41; §9.1 L92; §9.6 L75 (§9.6.2) · FAITHFUL. Wording beyond A's.**
- Phrase: "§9.1 C6, an instance of the type tested by Kernel′; §9.6.2, a capability that is necessary and not delegable".
- The Professor added "tested by Kernel′". This is consistent with §9.1 C6 and §9.6 L74.

**#25 · A-14 · new 09.00 line after L41; §9.19, §9.12, §9.11 L77, §9.16 L343, L353 · FAITHFUL IN PART. Wording beyond A's.**
- Phrase: "P-loss (§9.11 L77; derived at §9.16 R5; used at §9.8 L118)".
- Search: "P-loss" in 09.16. L353 reads "P-loss follows for kinds whose required fields carry what they consumed (§9.11 R1), once such a kind is admitted". Limit: 09.16 L343, L353.
- Reason: "derived at §9.16 R5" drops R5's condition. The EF and A1 entries are faithful.
- **Exact fix:** "P-loss (§9.11 L77; derived at §9.16 R5 for kinds whose required fields carry what they consumed, once such a kind is admitted, L353; used at §9.8 L118)".

**#26 · A-10 · 09.SUMMARY L8 · FAITHFUL.**
- Phrase: "closed reading; CON-0100 INVALID as the kernel type; C6 (CON-0183) provisional".

**#27 · A-01, A-02 · 09.SUMMARY L16 · FAITHFUL.**
- "The values shown to change answers" is narrower than result 4. This predates the edit and is not an overstatement.

**#28 · A-07 · 09.SUMMARY L18 · FAITHFUL.**

**#29 · A-08 · 09.SUMMARY L19 · FAITHFUL.**

**#30 · A-10 · THEORY-MAP L180 · FAITHFUL IN PART.**
- A-10 counted two occurrences in the map. The second, "existence by one check holds for state and transition invariants and fails for trace invariants…", has no closed reading.
- **Exact fix:** "existence by one check holds, under the closed reading, for state and transition invariants and fails for trace invariants…" (combine this with the A-04 fix in §3).

**#31 · A-18 · map L431; §9.7 L131 · FAITHFUL.**
- Phrase: "restricted at turn 4: CE* on D for Θ_f is a function".

**#32 · A-15 · map L432; §9.6 L122, L216 · FAITHFUL.**
- Phrase: "K2, unless K4".

**#33 · A-01 · map L433 · FAITHFUL.**
- It carries step 4's premise.

**#34 · A-01 · CON-0173 meaning · FAITHFUL.**
- It carries the premise and the fallback.
- The register *term* cell is unedited and carries no premise. It is a short label, so this is an observation only.

**#35 · A-01 · CON-0138 meaning; §9.7 result 4 · FAITHFUL. Wording beyond A's.**
- The Professor added the enumeration "definition, coverage relation, root and the policy values shown to change answers". It is consistent with §9.7 L133.

**#36 · A-03 · CON-0183 meaning · FAITHFUL.**

**#37 · A-05 · CON-0160 meaning · FAITHFUL.**
- It carries f_{x,u}, "accepted by x" and "(a premise)".

**#38 · A-16 · CON-0269 meaning, sources · FAITHFUL.**
- S0049 L119–127 covers L121, L126 and L127.

**#39 · A-17a · CON-0269 role · FAITHFUL.**

**#40 · A-17a · CON-0270 role · FAITHFUL.**
- For #39 and #40, I did not check the role criteria file: it lies in another review folder, which the commission forbids.

**#41 · A-17b · CON-0117 role, meaning; CON-0105 precedent · FAITHFUL.**
- Same limit on the criteria file.

**#42 · history cells of 7 rows · FAITHFUL.**
- One dated entry each, describing the change made.

**#43 · T50 · reviewed column, 30 rows · FAITHFUL.**
- Search: a Python comparison of A's 30 verdicts against the reviewed cells. All match exactly and follow the pattern. The status column is unchanged.

**#44 · T51 / Q3 · CON-0183, CON-0270 · FAITHFUL.**
- Phrase: "VALIDATED (reviewer A …); register PROVISIONAL kept (the Principal, Q3, 2026-12-04)". Status is PROVISIONAL.

**Counts:** 44 edits. 41 faithful, 3 faithful in part (#7, #25, #30), 0 not faithful. Of the eight edits beyond A's wording (#3, #5, #9, #10, #13, #24, #25, #35), seven are faithful and #25 is faithful in part.

## 2. VERIFY-FIRST table

Every defect exists (yes):
- **A-03:** the tuple at frozen L92 lacked out, while L98 and L120 (result 8) define replies and out.
- **A-04:** frozen L113 read "Condition (ii) is necessary", but clear_used shows non-redundancy only. Result 5 gives sufficient conditions (S0201 A-01).
- **A-05:** the L44 formula uses f_{x,u} and "accepted by x", but frozen (iv) had f_u and (vi) had adjudication only.
- **A-06:** Lemma D's frozen premise list lacked F31, which proof step 3 needs (L68, L98).
- **A-11:** "counted as one further line" and "two lines of support", while shared origin is not excluded. §8.6 C3 L62 quotes S0091 L715, "must NOT be counted as independent corroboration".
- **A-12:** S0630 has been read at §8.166 (window C172); its candidate table is in C3. "Beyond the reading position" was stale.
- **A-13:** there are two senses: §9.1 L92 (an instance of the type) and §9.6 L75 ("only if necessary and not delegable").
- **A-15:** frozen row (C) dropped K2 and injectivity, which §9.6 L122, L126 and L216 carry.
- **A-16:** S0049 L121 verifies the present holding. L126 (the Governance pen, "held today by policy only") and L127 (storage co-location) are two channels, which the copy had merged.
- **A-18:** frozen map L431 lacked the turn-4 restriction recorded at §9.7 L131.
- **A-19:** §2.8 L261–262 mark E9 and E10 "(candidate, provisional)", and CON-0082 and CON-0083 are PROVISIONAL. The copy listed them unmarked.
- **A-17a:** the CON-0269 and CON-0270 role cells were empty in the copy.
- **A-17b:** CON-0117's meaning maps the report to §0.7 and §1.16.6 (supporting/example), beside the estate record; CON-0105 is the split precedent. Limit: I could not check the role criteria file (another review folder, forbidden).

## 3. Restatements that do not carry their claim's wording

Each item gives the location, the defect and the exact fix.

**A-04 (result 5 gives sufficient conditions; it does not state a necessary one).**
1. **09.00 L11:** "and for trace invariants only through an append-only history variable".
   - Fix: "and for trace invariants when carried by an append-only history variable (C6 result 5, sufficient conditions)".
2. **§9.1 L40:** "fails for trace invariants unless they are carried by a history variable that is empty at s₀, never shrinks, and is read and written by every mechanism that consumes acts".
   - Fix: "fails for trace invariants in general (result 4), and holds again for trace invariants carried by a history variable that is empty at s₀, never shrinks, and is read and written by every mechanism that consumes acts (result 5: sufficient conditions, of which (ii) cannot be dropped)".
3. **THEORY-MAP L180:** the same "unless" form.
   - Fix (with #30): "…existence by one check holds, under the closed reading, for state and transition invariants, fails for trace invariants in general, and holds again when a history variable carries them that is empty at s₀, never shrinks, and is read and written by every act-consuming mechanism (sufficient conditions)…".
4. **§9.11 L27 and L43** (Part 2 files): "for H only inside C6 result 5's class" and "only inside result 5's class".
   - Fix: delete "only", giving "inside C6 result 5's class (sufficient)". For Part 2 or the carry list.
5. **Pre-existing, opposite direction** (they deny result 5): **THEORY-MAP L161** (F17: "and only for state and transition invariants (§9.1 C6)") and **BOOK-OUTLINE L169** ("existence by one check only for state and transition invariants").
   - Fix for both: "…holds under the closed reading for state and transition invariants, and for trace invariants only inside result 5's sufficient conditions (§9.1 C6 results 3–5)". Carry candidates; neither is among Part 1's approved lines.

**A-01 (result 4 rests on step 4's premise).**
6. **§9.6 L41:** "only if they share one versioned evaluation rule and value set".
   - Fix: append "(under §9.7 step 4's premise; without it, only the same evaluator function on the records held)".
7. **§9.6 L133 (step 6):** "So CE is delegable only under a common, versioned rule and value set … (§9.7, Analysis 2 step 4)".
   - Fix: "…only under a common, versioned rule and value set (under §9.7 step 4's premise, L86; without it, only the same evaluator function on the records held) …".
8. **§9.6 L215 (item 2):** "What follows is a common, versioned rule".
   - Fix: "What follows, under §9.7 step 4's premise, is a common, versioned rule (without it, only the same evaluator function on the records held)".
9. **THEORY-MAP L141 (F22):** "CE is delegable only under a common, versioned rule over a shared or mergeable record".
   - Fix: insert "(under §9.7 step 4's premise)" after "versioned rule".
   - Note: the record listed L141 as not edited for A-13. It separately carries this A-01 premise drop.
- §9.6 L243 and L255 and §9.7 L165 are dated history entries reporting earlier conclusions. They are not restatements requiring a change.

**A-06 (Lemma D's premises).**
10. **§9.8.1 L22 (plain language):** "State history can be computed from the record if the record has some properties…".
    - Fix: append "…given a defined evaluator (CE* on D, for Θ_f), the order at ties (F26) and a root fixing the policy in force (F31)".

**A-05 (premise (vi)).**
11. **§9.9 L123 (result 2):** "(vi) is adjudication".
    - Fix: "(vi) is adjudication or acceptance by x under f_{x,u}, whose adjudication regress ends at a root set by an act (F34)".
12. **§9.9.1 L22:** "but only if someone the system accepts says which past outcomes were correct".
    - Fix: append "or the relying party accepts them under its own policy (a premise)".
13. **THEORY-MAP L396:** "hidden premises named (faithful outcome records; adjudication, whose root is F34)".
    - Fix: "…(faithful outcome records; adjudication, whose root is F34, or acceptance by x under f_{x,u})". Not among the approved lines; carry.

**A-09.**
14. **CON-0270 term cell:** "a response needs a detectable, owned state (restricted)" still carries CON-0118's form.
    - Fix: "a two-valued response cannot fire on an undecidable condition (restricted form of CON-0118)".

**A-01, observation only.** The CON-0173 term "evaluator values need a common, versioned value" carries no premise. It is a short label, and the meaning cell carries the premise.

## 4. Dispositions table

Each item gives the verdict, the phrase read and the reason.
- **A-17c CARRIED: supported.** TRACEABILITY says "CARRY (c)"; integration carry item 5 says "add D2-14 and A-17"; the reviewed cell records it.
- **A-12 TODO half deferred to Part 3: supported.** TODO.md is a Part 3 file under proposal §11.
- **§9.20 L24 deferred to Part 3: supported.** "The kernel type (𝒮, X, M, G, I_S, I_T, I_R, Req)": the tuple without out, confirmed at R3 #53 and #173. It is a Part 3 file.
- **A-11 anchor: supported.** The quotation is at §8.6 L62 (S0091 L715), not at A's "L68".
- **Register L143 (CON-0142) not edited: supported.** CON-0142 is an INVALID as-stated row, and Rulebook §4 says "restated form gets its own CON-ID".
- **Map L379 not edited: supported.** The text states the restricted form and lacks only the CON-0270 tag. It is outside the approved lines; carried.
- **Map L141 not edited (A-13): supported** for A-13. It carries a separate A-01 defect (§3 item 9).
- **Index line shift: supported.** One line was inserted after L41; the old L42 is now L43.
- **T50: supported.** All 30 of A's verdicts are copied as A gave them, in the S0597–S0647 pattern, and no status changed.
- **T51: supported.** CON-0183 and CON-0270 keep status PROVISIONAL, and A's VALIDATED is recorded with "register PROVISIONAL kept (the Principal, Q3, 2026-12-04)".
- **09.99 form question: DOES NOT MEET.**
  - The rule (v1.6 §6.5 item 1): "Before and after are kept in the chapter's change log (§4) where the edited text has an open one; for a closed change log, the map, the index, summaries, the register and TODO rows, the change record itself holds them."
  - Chapter 9's change log is open, so the before and after of the 16 section-text edits must be in 09.99. Row L124 lists the sites and points to STAGE2-PART-1 §2 for before and after. The precedent rows (2026-12-01, 2026-12-03) predate v1.6, which applies from S0685.
  - For the index, summary, map and register edits, the change record suffices under the rule's second clause.
  - **Exact fix:** add to 09.99 one row per section-text edit, giving the verbatim before (in the column "Note removed from the prose (verbatim)") and after ("Now reads"), copied from STAGE2-PART-1 §2a. The edits are §9.1 L92 and L113; §9.4 L54; §9.5 L51; §9.6 L188; §9.7 L15, L32, L94, L111, L120 and L133; §9.8 L15, L16 and L50; and §9.9 L40, L42 and L118. If the #7, #25 and #30 fixes are applied, the "Now reads" column for §9.7 L32 must carry the fixed text. (The #25 and #30 sites are not chapter text, so the change record holds them.)

## 5. R3

**Rerun.** I ran `inbound_citations.py` with one claim per argument: "§9.1 C6", CON-0183, CON-0173, CON-0138, CON-0160, CON-0177, CON-0269, CON-0270, CON-0117, then "§9.4 C4".
- It gives 323 lines: the record's 315, all matching file:line, plus 8 new lines.
- All 8 new lines point at 09.99 L124: CON-0183, CON-0173, CON-0138, CON-0160, CON-0269, CON-0270, CON-0117 and §9.1 C6. That row is this settlement's own change-log row. Disposition: no restatement; the row records the change.

**Disposition of the 315.** I extracted every line by its own path, scanned it, and read the hits in context. The 161 §9.1 C6 lines were then read as whole lines (scratch file cite91.txt).
- **Supported:** every line except the four below.
  - Most cite §9.1 C6, or §9.1, as a home for: the kernel type in prose; input origin; "refusal is not a step"; result 1's faithful-label assumption; result 7's observers; result 8's replies; or the step triple of L94.
  - The §9.4 C4 lines (§8.05 L54, BOOK-OUTLINE L33, index L14, map L378) are consistent with the corrected text.
  - The CON-0177 lines (§8.131, §8.166, §8.168, map) cite the conditional decomposition correctly.
  - The CON-0117 lines are consistent.
  - The CON-0173 lines in Ch. 10 and at §9.20 L65 are already qualified or cite L86. §8.104 L64 cites the value only.
- **Not supported: #50, #51 (§9.11 L27, L43) and #66, #180 (map L180).** The record disposed of them as "no change". They state result 5's conditions as necessary ("only inside", "unless"). See §3 items 1–4.
- **Supported in part: CON-0160 #214 (map L396).** The disposition "names hidden premises" holds, but the acceptance disjunct is missing (§3 item 13).

**The record's pattern disposition of the 161 §9.1 C6 lines.**
- **The tuple half holds.** Only §9.20 L24 restates the type tuple. 09.21 L40's "(s, x, m(s, x))" is §9.1 L94's step triple and names replies separately.
- **The "(ii) necessary" half does not fully hold.** The pattern caught only the literal "necessary". It missed paraphrases of result 5 as necessary: #50, #51, #66 and #180.
- **The pattern does not test for the opposite error.** Map L161 (#65) and BOOK-OUTLINE L169 (#69) deny result 5 ("only for state and transition invariants"). This is pre-existing, and the record's stated pattern is literally true for them. I list them as carry candidates (§3 item 5), not as unsupported dispositions.
- **Limit:** R3 finds explicit citations only. Uncited paraphrases (e.g. §9.1 L40, §9.6 L41, L215, §9.8.1 L22, §9.9.1 L22) were found by reading the edited sections and fixed-string searches in named files, not by R3.

**Mechanical checks (record §5), rerun by me on the working book.** These are tool outputs; the tools judge presence, not meaning.
- `register_home_check.py`: 254 rows with a section home; flags 0 (H1–H4 0); 5 untagged. Matches the record.
- `mechanical_checks.py --files` (09.00, 09.01, 09.04–09.09, 09.SUMMARY): refs resolved 591, unresolved 0; dups 0. Matches the record's "after".
- `corpus_quote_check.py` (09.04–09.09): 20, 12, 14, 15, 20 and 13 found; 0 not found. Matches the record.
- I did not rerun the copy ("before") figures; those are reported, not shown.

## 6. Summary

- **State check:** PASS (13 of 13).
- **Edits:** 44 in total. 41 faithful, 3 faithful in part (#7, #25, #30), 0 not faithful. Exact fixes are given above.
- **Beyond A's wording:** 8 edits. 7 faithful; #25 faithful in part.
- **VERIFY-FIRST:** 13 findings; the defect exists in 13 of 13.
- **Restatements not carrying their claim:** 14 numbered items in §3 (15 places, counting map L161 and BOOK-OUTLINE L169 separately).
  - Within Part 1 files: 09.00 L11; §9.1 L40; map L180; §9.6 L41, L133 and L215; map L141; §9.8.1 L22; §9.9 L123; §9.9.1 L22; and the CON-0270 term.
  - Outside, for carry or Part 2: §9.11 L27 and L43; map L396; map L161 and BOOK-OUTLINE L169 (pre-existing).
- **Non-edit dispositions:** 8 of 8 supported. T50 and T51 supported. 09.99 question: does not meet.
- **R3:** 315 of 315 read or disposed of, plus 8 new lines at 09.99 L124. 4 record dispositions not supported (#50, #51, #66, #180) and 1 supported in part (#214). The 161-line pattern disposition holds for the tuple but not fully for "(ii) necessary".
- **Change-record inaccuracy:** 1 (#5: "injective" is A's wording, not the Professor's).
- **Access limit:** I could not check the role criteria file for #39–#41; it is in a forbidden review folder.

## 7. Files opened, searches and commands run

**Read tool** (paths relative to the lane root unless absolute):
- the commission (VERIFIER-COMMISSION-PART-1.md);
- 03-methodology/REVIEWER-INSTRUCTIONS.md (whole);
- 03-methodology/RULEBOOK-v1.6.md (whole, in two reads);
- STAGE2-PART-1.md (whole, in several reads; one read failed on the token limit and was redone in smaller parts);
- REPORT-A.md (whole);
- INTEGRATION-REPORT.md L120–279;
- chapter_09: 09.00-index (whole), 09.01 (L1–149), 09.04, 09.05, 09.07, 09.08, 09.09 (whole);
- scratch: /tmp/claude-1891886374/s/344914960976/scratchpad/verifier-part1/cite91.txt.

**Bash** (read-only; outputs only to /tmp/claude-1891886374/s/344914960976/scratchpad/verifier-part1/):
- **Setup and state:** mkdir of the scratch directory; sha256sum of the 13 State files; wc -l of the method and record files.
- **Records:**
  - grep of TRACEABILITY.tsv rows (header, T34–T38, T50, T51);
  - grep of SETTLEMENT-PROPOSAL headings; sed of SETTLEMENT-PROPOSAL L46–124 and L286–331;
  - grep of INTEGRATION-REPORT A-lines; grep and sed of INTEGRATION-REPORT L355–380;
  - grep of STAGE2-PART-1 for headings, the §5 tool names, "(s, x, m(s, x))" and "09.21"; sed of STAGE2-PART-1 L39–99 and L140–147.
- **Frozen copy and register:**
  - diff of the 12 changed files against BOOK-UNDER-REVIEW (line ranges);
  - a Python csv cell comparison of the register (working against copy);
  - a Python check of the 30 reviewed verdicts against REPORT-A and of the status column;
  - Python prints of register rows CON-0082, 0083, 0105, 0117, 0118, 0127, 0160, 0269, 0270 and the cells changed.
- **Corpus:** grep of docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv for S0049, S0050 and S0091; sha256sum and awk of S0049 L114–130 (docs/knowledgeos/reviews/2026-08-16-KOS-ATTR-ARCH-001-rev3-independent-architecture-review.md) and S0091 L711–717 (docs/knowledgeos/architecture/2026-08-18-KOS-AIP04-DISCOVERY-001-adr-aip-04-capability-discovery-proposal.md).
- **Ch. 2:** grep -F of chapter_02/02.00-index for 2.8; awk of 02.08-scope-silence-and-three-valued-applicability.md L240–290.
- **Ch. 8:**
  - grep -F of chapter_08/08.00-index for "| 8.166 |" and "| 8.6 |";
  - awk and grep of 08.166 (header L1–8, C-headings, L52–60);
  - awk of 08.06-independence-of-a-check.md L50–75.
- **Ch. 9:**
  - awk of 09.06 L40–230;
  - awk of 09.11 L27, 43, 77, 82, 109; 09.12 L62; 09.16 L343, 353; 09.19 L80, 394; 09.20 L24; 09.21 L40 (grep -F); 09.01 L92, L94, L120;
  - awk of 09.SUMMARY L1–22;
  - awk of THEORY-MAP L138, 139, 141, 143, 155, 158, 160, 161, 180, 372, 378, 379, 386, 396, 418, 428–435;
  - awk of 09.99 L1–6 and L118–124.
- **A denied command:** a grep for "versioned" over `chapter_09/09.0[0-9]-*.md` (a glob) was denied by the permission system and did not run. I reran it naming each file explicitly (grep -F 'versioned').
- **R3:**
  - `python3 -I tmp/tools/inbound_citations.py --help`;
  - `python3 -I tmp/tools/inbound_citations.py "§9.1 C6" CON-0183 CON-0173 CON-0138 CON-0160 CON-0177 CON-0269 CON-0270 CON-0117 > r3a.txt`;
  - `… "§9.4 C4" > r3b.txt`;
  - a Python comparison with the record's §4a table; extraction of the full text of each line by its own path to r3lines.txt; pattern scans (necessary, only inside, unless, (𝒮, X, M, G, versioned, adjudicat, accepted by x) and context prints; extraction of the §9.1 citation contexts to cite91.txt.
- **Mechanical tools** (help, then runs):
  - `register_home_check.py` (to rhc.txt);
  - `mechanical_checks.py --files` with the 9 named files (to mc.txt; --reviews not used);
  - `corpus_quote_check.py` with 09.04–09.09 (to cqc.txt).
  - My first attempt used tmp/tools under the repository root, where the tools do not exist; I reran from the lane root.
- **Not used:** no git commands and no outside services. Nothing in 00-access/, no other review folder, no other reader's report, QUALIFIER-PART-A.txt or DISPATCH-RECORD.md was opened. No non-allowed source was opened. corpus_quote_check resolved corpus paths itself, for the cited lines only.
