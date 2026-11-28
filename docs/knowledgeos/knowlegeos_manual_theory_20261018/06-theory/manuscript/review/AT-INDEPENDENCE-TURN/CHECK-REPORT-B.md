AT-INDEPENDENCE CHECK REPORT B

Scope: §9.23.5 items 1–3 only, with §9.23 read whole for context. Verdicts: item 1 holds with a correction; item 2 holds with a correction; item 3 holds with a correction. I did not see reviewers A's and C's models (M-Wforge, forge_evid); item 3 rests on my own check. Process independence only.

**Summary**
1. Item 1: the arithmetic of the two readings is right. Two corrections: under the second reading origin's whole record half for acts follows from AoT (not only the entry half), and Th1's text favours the first reading only weakly (it is a function of (ρ, x), which the forge also is). The "standing" half of origin does fail as stated over 𝒮 = R (§9.13 L122, L129).
2. Item 2: the record-label form of law 2 follows from AoT without origin. Needs four premises written out (§9.16 R5's conditions, "Φ reads only acts", the evidence sink property, and the stutter ρ′ = ρ). Origin is needed only for the faithful-label form.
3. Item 3: no member of A_T as stated, G8, the recorder or the status fields refuse a kernel-made evidence entry (G8 has no provenance clause; recorder and status mark, never refuse).
4. The gap is conditional on the same reading choice as item 1. Under "appends the entry the input carries" the forged evidence entry breaks AoT. §9.23.5 item 3 should say so; it states the gap unconditionally.
5. Items 1 and 3 are one issue: which reading of AoT the book holds decides both whether origin is independent and whether the evidence gap exists. §9.23.5 should link them and put the choice to the Principal.

**Item 1: origin's two readings. Verdict: holds with a correction.**
- Evidence:
  - Th1 step 7 (§9.20 L78): "each accepted input appends an entry or tombstones an earlier one by a recorded removal". The wording is "an entry", and the transition map is "a function of (ρ, x) alone". A forge appending an entry determined by ρ is also such a function. So the text favours reading 1 (Int), but not strongly.
  - On reading 1 the forge keeps AoT and origin is independent.
  - On reading 2, I ran the settled `at_models.py` with a reading-2 AoT (the new entry must be the one the input carries): M-forge breaks it (AoT-2 ✗; every other member ✓ except origin).
  - Under reading 2 more than "the entry half" follows. Th1 also tombstones only by a recorded removal naming its target, so origin's record half for acts follows from AoT, not only the entry half.
  - Counterpoint: §9.10 L110 (the accepted act is in the record at one position) and G-kind appenders (§9.19.4 L160, "adds an entry of kind i") suit reading 2. So it is the Principal's call, not only Int.
- Standing half: §9.1 L96 reads "acts and standing change only on an input that carries an act, and only for what that act names". Over 𝒮 = R the claim holds:
  - an ending or annulment of a grant names the grant. By §9.13 L122 (basis tests endings and annulments of the grant) and L129 (current-authority requires every cited grant of the adoption to be intact), it changes the current authority of items whose adoptions cite that grant. The act does not name those items.
  - Standing is derived over R (Th1 step 1), so origin's content is its record half.
- Correction: say "origin's whole record half, for acts, follows from AoT under reading 2". Say Th1's text favours reading 1 weakly and that §9.10 L110 and G-kind point the other way. Put the choice to the Principal beside Question G.

**Item 2: law 2 across steps from AoT without origin. Verdict: holds with a correction.**
- Derivation of the record-label form (a change of any CE* value needs a newly recorded act entry):
  1. By AoT, a step appends entries or tombstones one (§9.20 L78).
  2. CE* is a function of the record and the stated inputs (Th1 step 1, §9.20 L72).
  3. A tombstone changes no value (§9.16 L349: "values unchanged; marks added", under the two conditions at L346–348).
  4. Φ and current-authority read only acts (§9.13 L122, L129).
  5. So a value change needs an appended act entry, which is the label.
  6. The forge's own entry is such an act entry, so the form holds for it.
- Model check (my step-1 exhaustive model): law 2 in that form is derived from AoT alone; minimal premises {AoT}, {origin}, {10a-prefix, edit ban}. This is form only, scope ≤2 entries.
- Origin is needed only for the faithful-label form (the act is the input's own and names what it changes): the forge meets the record-label form and breaks the faithful one.
- Corrections:
  - State the four premises: §9.16 R5's two conditions (the required-fields reading; position and integrity kept; K5, L346–348); "Φ reads only acts" (the kinds Φ reads are acts; W entries are read only for their own atoms, §9.18.6 (c1), and the sink property rests on Ded from (c1)–(c5) with an empirical check on a sample, §9.18 L227); the stutter ρ′ = ρ (no change); one appended entry or several is immaterial (the label is "some newly recorded act entry").
  - Mark "(Int)" on "Φ reads only acts" for transfers and designations: they are read by guards and marks, not values (§9.13 L39, L48).
  - The R3 note on §9.22 row 2 (L112) is right to add.

**Item 3: the gap. Verdict: holds with a correction.**
- Members as stated:
  - AoT: an append (reading 1).
  - Origin: covers acts only (§9.21 L12, L58; §9.10 L115, "an evidence entry is not an act in A1's sense"). Its standing half is vacuous for evidence entries, which change no standing (§9.18.6 results 1–2).
  - P-loss: untouched (no tombstone).
  - Guard set: the single-use guard concerns consumptions and uses; (c3) keeps W entries off single-use grants and the forger just avoids them.
- Run (settled `at_models.py`, scratch copy): a kernel-made evidence entry (by_input false, input act none) meets AoT, P-loss, the use guard, laws 6, 7, 8 and 10a, and origin (acts only); with a reading-2 AoT it fails AoT. The model encodes the use guard only; G8 is not encoded, so G8 is checked from text below.
- G8 (§9.18.5, L179–184) refuses: a missing or invalid polarity; a withdrawal whose target is not an earlier evidence entry; a restoration not citing its withdrawal; a W entry on a single-use grant; any entry failing a generic clause. None looks at provenance. Producer authority is not checked at append: "append_W evaluates no authority"; unauthorized producers are accepted, shown and not counted (§9.18.5 (iv), L155–158, L187). A kernel entry naming an authorised producer as actor would count as live (§9.18.5 g1, L194), and attribution is a world assumption (§9.8 H4; §9.15 R2).
- Recorder and status (§9.13 L50–51): present on every kind, status ∈ {signed-as-actor, signed-as-other, unsigned}, "unsigned" allowed. A mismatch is marked, not refused. These fields make an entry's origin visible only if the kernel records them truthfully, which is a K5 assumption. Nothing refuses.
- The kernel attestation (§9.13 L48) says the kernel accepted the entry, not who produced it.
- Corrections:
  - The gap is conditional: "meets every member as stated" holds on AoT reading 1; on reading 2 the forged evidence entry breaks AoT, and the gap closes. Say so.
  - State that nothing already refuses it, with the line cites above. The recorder and status fields only mark.
  - For the Principal (as §9.23.5 item 3 says): whether origin or another member should cover evidence entries, together with the reading choice of item 1.

**Not verified.** Reviewers A's M-Wforge and C's forge_evid (their files were not allowed). The model checks are form only, small scope (ids ≤3, ≤2 entries), not proofs of generality.

**Files opened.** Under /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/ (W):
- 06-theory/manuscript/review/AT-INDEPENDENCE-TURN/BRIEF-CHECK.md
- 06-theory/manuscript/chapter_09/09.23-the-independence-of-a-t.md
- 06-theory/manuscript/chapter_09/09.18-evidence-in-the-record.md
- 06-theory/manuscript/review/AT-INDEPENDENCE-TURN/SETTLEMENT.md
- 06-theory/manuscript/review/AT-INDEPENDENCE-TURN/at_models.py (settled version)
- From earlier in this run and read again by line only where cited: §9.13 (L1–262 and L326–339), §9.20, §9.1, §9.10, §9.16 (L345–369), §9.21 (L1–130), §9.22, §9.8, §9.11, §9.19 (L160–259), and my own STEP1-ANSWER-B.md (L1–30).

**Files copied.** at_models.py (settled) to /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/t3-B/at_models_settled_copy.py.

**Commands run (all in the t3-B scratch directory).**
- `cp` of at_models.py to at_models_settled_copy.py.
- Created check3.py by heredoc.
- `python3 -I check3.py`.
- `python3 -I an.py strict.pkl | grep -E "^L2"` (my earlier step-1 exhaustive model output).

**Searches.** None beyond reading the files. No git history, no other reviewers' files.
