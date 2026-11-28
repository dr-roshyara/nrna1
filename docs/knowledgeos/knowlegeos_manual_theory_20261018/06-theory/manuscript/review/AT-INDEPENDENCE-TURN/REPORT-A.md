AT-INDEPENDENCE REVIEW REPORT A

*Reviewer A (kos-lane-reviewer, Opus), step 2, topic review. Process independence: my step-1 answer (STEP1-ANSWER-A.md) was written and saved before I saw the draft. I opened no other reviewer's file. W = /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/ ; scratch = /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/t3-A/*

## Summary (at most 10 lines)

1. **The draft's append-or-tombstone (AoT) row is wrong (critical).** The draft says AoT is "independent only through its granularity, which G-kind decides; otherwise derived". But G-kind is not decided: §9.21 L22 and L45 keep G and batching open (U3 (b)). Three models meet origin, G-kind's one-entry-per-input, D's tombstone clause and laws 6, 7, 8 and 10a, and still break AoT. One of them breaks AoT alone under the draft's own predicates (M-late, run5).
2. **So basis (ii) of §9.23.6 is not a basis.** AoT is not a theorem of {6, 7, 10a, origin, guard set}. Law 6 also follows from law 7 when law 7 is stated as in §9.8 L36.
3. **Most other outcomes stand:** origin independent, on the "appends one entry" reading of AoT; the guard set independent; laws 7, 8, 10a and 6, and P-loss, derived from AoT. Each stands with the corrections below.
4. **The draft says "No member was found mis-stated". That does not hold:**
   - origin's "standing" half fails over 𝒮 = R;
   - origin covers acts only, and the draft's T2 silently extends it to every entry;
   - law 10a's home is cited wrongly (§9.8 H2 does not say it);
   - AoT conflicts with O1's idempotent acceptance;
   - the guard set's extent is not stated.
5. **Law 2 across steps does not need origin.** The draft's own forge argument shows it (§9.23.4 item 3), and §9.23.5 contradicts that item.
6. **The excluded models use origin without marking it.** For acts, one-entry-per-input comes from origin (§9.21 L47–56), not from G-kind.

## Findings

| ID | Sev. | Row / line | Finding | Evidence | Correction | R3 lines (citing the corrected claim) |
|---|---|---|---|---|---|---|
| A-01 | **critical** | §9.23.3 T1 row (L45); §9.23.6 L66–69; §9.23.1 L8–9 | **AoT is independent; it is not derived "given G-kind, D's tombstone clause and origin".** Three models break AoT and keep every other member:<br>**(a) M-late:** an earlier removal r of e is already recorded. A later input whose act names e (an annulment) tombstones e, citing r. This meets origin (e is named), law 7 (tombstoned, removed_by set), laws 6, 8 and 10a, P-loss and the guard, with one entry per input, and breaks AoT only.<br>**(b) M-acceptdrop:** an accepted new act, with ρ′ = ρ.<br>**(c) M-Wdouble:** one input appends two W entries. Origin covers acts only (§9.21 L12, L58), so origin holds. | `ext_models.py` / run5: M-late breaks AoT only under at_models.py's own predicates; M-acceptdrop breaks AoT only. My step 1: run2 and run3 (bounded check, 0 other counterexamples). The derivation sketch (L45) never fixes **when** a tombstone may be made, and never requires that an accepted act be recorded | Outcome "independent", with M-late as the model, and with M-acceptdrop and M-Wdouble as the reading-dependent ones. The derivation holds only with three extra premises: (i) a tombstone is made only in its removal's own step; (ii) an accepted act is recorded (O1's text, not Req's formal form); (iii) origin covers W entries. State them, or withdraw the mutual derivability | §9.23 L8–9, L45, L62, L66–69, L71; §9.22 L58 |
| A-02 | **high** | §9.23.2 L24 (ii); L9 ("one entry per input (decided)"); L45; L66 | **G-kind is presented as decided. It is not.** "G and batching unfixed (U3 (b))" (§9.21 L22). "G is fixed by the book only up to case-split regrouping … A decision" (§9.21 L45). For acts, one entry per input is **derived from origin**, which is a premise and not decided (§9.21 L47–56, L63). For W entries it is undecided (§9.21 L58, L63) | §9.21 L22, L45, L51, L58, L63 | Replace "G-kind, decided" with "origin (premise), for acts; undecided for W". Mark this as a use of origin. M-double (L129) is then excluded by origin, under §9.21 L54's reading. The draft's origin predicate passes M-double, so the encoding disagrees with §9.21 | §9.23 L9, L24, L45, L66 |
| A-03 | high | §9.23.4 item 3 (L56); §9.23.5 L60 | **Law 2 across steps does not need origin.** Item 3 says the forge satisfies law 2. §9.23.5 says that under the forge "law 2 across steps fail[s]". The two statements contradict each other. Law 2 in record form follows from AoT, or from laws 6 and 7: every change to an earlier entry is a tombstone by a recorded act, and every new entry is an act that labels its own effect | §9.23 L56 vs L60; my step 1 §3 (law 2 follows from TM and L7_F30, 0 counterexamples) | "Law 2 across steps: derived from AoT (Ded; no use of origin)". Strike law 2 from §9.23.5 L60. §9.22 row 2 ("C across steps, on the origin premise", L112) needs an R3 note | §9.22 L112; §9.23 L56, L60 |
| A-04 | high | §9.23.2 T2 (L16) and L24 "No member was found mis-stated" | **Origin is mis-stated, and was silently repaired.**<br>(a) §9.1 L96 reads "acts **and standing** change … only for what that act names". Over 𝒮 = R, standing is derived. An annulment or ending of g changes the current authority of items whose adoptions cite g, and the act does not name them (§9.13 L122, L129).<br>(b) Origin covers acts only (§9.21 L12, L58). The draft's predicate requires every new entry to carry the input's act, so it covers W entries too. Under the book's origin, **M-Wforge** (the kernel makes an evidence entry) meets every member of A_T, AoT included | run5: M-Wforge breaks no member except the draft's widened origin. at_models.py L41 | Report both. Give origin's home statement and the record form (§9.21 L12) separately. Record that no member of A_T as stated excludes kernel-made W entries (an omission; for the Principal) | §9.1 L96; §9.22 L14, L58; §9.21 L12 |
| A-05 | high | §9.23.6 L69 basis (ii) | **Basis (ii) is not a basis:** AoT does not follow (A-01). It is also redundant: law 6's edit ban follows from law 7 in its §9.8 L36 form ("No entry is changed"). It follows even under the draft's own law7 encoding, which treats an untombstoned field change as a removal (M-amend breaks both). P-loss also follows from law 7 once F30's tombstone (every D-required field kept, §9.13 L60) is part of it | at_models.py L74; my step 1 (L7_F30 ⟹ L6e and L7_F30 ⟹ P-loss, 0 counterexamples) | Restate the bases. Basis (i) {AoT, origin, guard set} is correct, with origin independent only on the loose AoT reading (A-06). Present no basis (ii) unless A-01's premises are added | §9.23 L69–70 |
| A-06 | normal | T1 (L15); M-forge row (L43) | **AoT's wording decides origin's status.** Under "appends one entry", the forge keeps AoT and origin is independent (the draft's reading). Under "appends the entry the input carries", the forge breaks AoT too, and origin (for acts) follows from AoT. Th1 step 7 says "appends an entry" (§9.20 L78) | my step 1, rows TM and Origin | State the reading. Mark origin's independence as conditional on it | §9.23 L43, L66 |
| A-07 | normal | T1 (L15); M-idem | **AoT as stated conflicts with O1's idempotent acceptance.** "Every accepted input appends one entry", but re-presenting an act already recorded is accepted and "changes nothing" (§9.10 L109) | run5: M-idem fails AoT | Read AoT modulo stuttering on an act already present, or classify idempotent acceptance as a refusal | §9.10 L109; §9.20 L78 |
| A-08 | normal | L10a home (L21) | **§9.8 H2 does not state "positions only grow".** §9.8 L37: "τ does not decrease along positions". The wording exists only in §9.11 L44 ("H2: positions only grow (§9.8)") and §9.20 L96. Also, "only grow" has a weak reading (positions do not decrease) that allows inserting entries mid-record | grep "grow": hits only in §9.11 L44 and §9.20 L96 | Home: §9.11 L44, citing §9.8 L37 as related. Fix the strong reading as Int | §9.11 L44; §9.20 L96 |
| A-09 | normal | L6 home (L22) | §9.22 L113 is row 3 (A1-as-fact). Row 6 is L117. H1′'s "No entry is changed" (§9.8 L36) is a second home of the edit ban | sed L111–119 of §9.22 | Cite §9.22 L117 and §9.8 L36 | §9.23 L22 |
| A-10 | normal | T3 (L17); P-loss row (L50) | **The book already derives P-loss:** "P-loss follows for kinds whose required fields carry what they consumed" (§9.16 L353), and "P-loss follows from tombstones (R5)" (L363). The draft presents the derivation without citing them. The draft's predicate checks only tombstoned consumptions. Under §9.11 L77's "H never shrinks", M-erase breaks P-loss; the table marks ✓ | run5: P-loss(H) fails on M-erase | Cite §9.16 R5. Correct the M-erase cell, or state the narrower reading | §9.16 L353, L363 |
| A-11 | normal | T4 (L18); M-reuse; BASE | (a) **The guard set's extent is not stated.** Law 18 (i) is NE (held acts are not a kind of D, §9.16 L192), so its independence cannot be shown. The non-F36 append guards (removal T, owner, transfer, designation) are not settled as in or out.<br>(b) **The model's guard counts only live consumptions.** The decided rule counts every recorded use, whatever its value (§9.16 L264).<br>(c) **BASE is outside D.** It consumes a grant not marked single-use, and D admits consumption of single-use grants only (§9.13 L44, v14). So "Req per state by construction" is not literally met; no D membership is checked | run5: M-reuse-after-tomb passes the draft's guard and fails the v8 guard | (a) list the guards; (b) use the v8 rule; (c) mark a0 single-use and check D. Outcomes unchanged | §9.13 L44; §9.16 L264 |

## Verdicts per row of §9.23.3

| Row | Verdict | Reason (scope) |
|---|---|---|
| T2 origin, independent (M-forge) | **VALIDATED, conditional** | Holds under AoT read as "appends one entry". Under "the input's entry" it is derived for acts (A-06). Mis-statement to report (A-04) |
| T4 guard set, independent (single-use) | **VALIDATED** for single use | The model needs repair (A-11). The other guards are open |
| T1 AoT, "independent only through granularity; otherwise derived" | **INVALID** | M-late, M-acceptdrop and M-Wdouble (A-01). G-kind is not decided (A-02) |
| L7, derived from AoT | **VALIDATED** | — |
| L8, derived from law 7 | **VALIDATED** | On the Int reading of "silently"; M-erase separates the two |
| L10a, derived from AoT; not from law 7 | **VALIDATED** | Premise: a tombstone keeps its position. Home mis-cited (A-08) |
| L6, derived from AoT | **VALIDATED** | Also derived from law 7 in §9.8's form (A-05, A-09) |
| T3 P-loss, derived | **VALIDATED** | Cite §9.16 R5; M-erase cell (A-10) |

## Verdicts per named candidate (§9.23.4)

| Candidate | Verdict |
|---|---|
| 1. Law 8 with law 7: 7 ⟹ 8, not the converse | **VALIDATED**; agrees with my step 1 |
| 2. Law 10a from Th1's form, not from law 7 alone | **VALIDATED**; agrees with my step 1 (M-renumber ≈ my M-ins) |
| 3. Law 4a and law 2: neither from the other | **VALIDATED** |
| 3. "Both from origin" | **INVALID for law 2** (A-03); VALIDATED for law 4a's entry half |

## Where my step-1 answer and the draft differ

- **AoT:** my step 1 is right (independent). M-late reproduces inside the draft's own encoding.
- **Law 2 and origin:** my step 1 is right (no origin needed), on the draft's own forge argument.
- **Mis-statements:** my step 1 is right. Origin's standing half, origin's scope, the AoT wording and the law 10a home are each checked against their lines.
- **Agreement:** origin's conditional independence; the guard set; laws 7, 8, 10a and 6 derived; P-loss derived; candidates 1, 2 and 3a.
- **Naming clash:** my step 1's "M-drop" (accept-and-drop) is not the draft's M-drop (a field-dropping tombstone).

## Limits

- The models check form only. run5 extends the Professor's own predicates; it adds no D semantics.
- I did not run `tmp/tools/inbound_citations.py`, because `tmp/tools` is not on this step's open list. The R3 column lists the lines I found by reading.
- Not opened at this step: 09.00, 09.99, TODO, RESEARCH-PURPOSE, THEORY-MAP, the register, 01.14.

## Files opened, copied; commands and searches run

**Opened (Read):**
- W/06-theory/manuscript/review/AT-INDEPENDENCE-TURN/BRIEF-STEP2.md
- W/06-theory/manuscript/review/AT-INDEPENDENCE-TURN/STEP1-ANSWER-A.md
- W/06-theory/manuscript/chapter_09/09.23-the-independence-of-a-t.md
- W/06-theory/manuscript/review/AT-INDEPENDENCE-TURN/RESEARCH-QUESTION.md
- W/06-theory/manuscript/review/AT-INDEPENDENCE-TURN/at_models.py
- W/06-theory/manuscript/chapter_09/09.21-the-interface-granularity-batching-and-output-forms.md (L1–75)

Files opened at step 1 and relied on here from my notes: 09.01, 09.08, 09.10, 09.11, 09.13, 09.16, 09.20, 09.22, 00.05, 01.06.

**Copied:** at_models.py → scratch/at_models_copy.py.

**Commands:**
1. `wc -l` on STEP1-ANSWER-A.md, RESEARCH-QUESTION.md, at_models.py and 09.23 (each by full path).
2. `cp` at_models.py to scratch, then `python3 -I at_models_copy.py`.
3. `sed -n '111,119p'` on 09.22 (cut to 80 columns).
4. `sed -n '330,338p'` on 09.13.
5. `grep -n -i "grow"` on 09.08, 09.11 and 09.20 (each by full path).
6. Wrote scratch/ext_models.py and ran it with `python3 -I`; output in run5.txt.

No git, glob, listing or recursive search. Nothing in the repository was edited.
