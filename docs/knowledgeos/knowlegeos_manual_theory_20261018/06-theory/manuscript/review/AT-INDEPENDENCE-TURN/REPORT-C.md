AT-INDEPENDENCE REVIEW REPORT C

*Reviewer C (kos-theory-reviewer), step 2, after re-reading my own saved step-1 answer and no other reviewer's. Independence here is process independence (a fresh AI session), not personal independence.*

## Summary (10 lines)

1. **Critical.** The draft makes AoT "independent only through its granularity, which G-kind decides". It also claims AoT and {6, 7, 10a} are mutually derivable. Both rest on "one entry per input is G-kind, decided (§9.21)", and the book says the opposite: G and batching are unfixed (U3 (b), §9.21 L22, L126, L140), and "one input carries one act" holds only on the origin premise and for acts only (§9.21 L12). The draft's own M-double breaks AoT alone, so AoT is **independent**, as my step 1 found.
2. Origin is restated beyond its home: it now covers every entry and has dropped its "standing" half. Yet §9.23.2 says "No member was found mis-stated". At least four members are mis-stated.
3. Law 2 across steps does not need origin: AoT plus §9.16 R5 gives it. §9.23.5 contradicts §9.23.4: law 2 holds in M-forge.
4. Basis (ii) carries law 6, which law 7 already gives (H1′'s "No entry is changed", §9.8 L36). Without G-kind, basis (ii) does not give AoT.
5. Two encoding defects in `at_models.py`. ploss() ignores deletions, so the table's P-loss ✓ for M-erase is wrong. The single-use guard ignores tombstoned uses, against §9.13 v13 (L45).
6. These hold and match my step 1: origin independent (M-forge); the guard set independent; laws 7, 10a and 6 and P-loss derived from AoT with D's tombstone clause; law 8 from law 7; candidates 1 and 2 as stated.

## Findings

| ID | Sev. | Row / line | Finding | Evidence | Correction | R3 lines |
|---|---|---|---|---|---|---|
| C-01 | **critical** | §9.23.2 (ii); §9.23.3 row T1; §9.23.6 bullets 1–2; §9.23.1 item 3 | "One entry per input is G-kind, decided (§9.21)" is false. Everything that dismisses M-double ("not a system of P") rests on it: AoT's "derived" outcome, "AoT's granularity, which G-kind already decides", and the mutual derivability | §9.21 L22 "G and batching unfixed (U3 (b))"; L126 "U3 stays decided (b)"; L140 "G now has its own question"; §9.19.9 L398 U3 (b); §9.21 L12 "one input carries one act" only "if the kernel's origin rule holds" and "covers acts only. Evidence entries … are outside it". The draft's own run: M-double breaks only AoT. My probe: one adoption plus an evid entry under the input's act also breaks only AoT and meets the draft's origin | T1: **independent** (model M-double; also the evid variant, and my step-1 forge_evid). Mutual derivability holds **only** with a one-entry-per-input premise, which is undecided and is the Principal's (Question G / U3) | §9.22 L58, L168; §9.21 L12, L22, L126; §9.19.9 L398 |
| C-02 | high | §9.23.2 T2; §9.23.2 "No member was found mis-stated" | Origin is re-stated. The draft's version says "every new entry records the input's own act" and drops the "standing" half. Its home (§9.1 L93, L96) is about acts and standing. Evidence entries are "not an act in A1's sense" (§9.10 O2; §9.18 L222). Under the draft's origin an O2 input with no act can change nothing (at_models L44), so either O2's EF fails or evidence is read as acts | §9.1 L93, L96; §9.21 L12; code L41–44 | Record the restatement as the Professor's reading of a premise the Principal has not decided. State both forms: acts-only as stated; over R for every entry. Mark which steps use which. The standing half is derived over 𝒮 = R (§9.20.4 L88), so say so | §9.1 L96; §9.22 L58; §9.21 L12 |
| C-03 | high | §9.23.4 (3); §9.23.5 bullet 1 | Law 2 across steps is derived "from origin with AoT (uses origin)", but origin is not needed. With AoT, every value change comes from the one appended entry, a tombstone changes no value (§9.16 R5), and Φ reads only acts. §9.23.5 then says law 2 fails once M-forge is in P, while §9.23.4 (3) says law 2 holds in M-forge | My step-1 Ded. apply_unrecorded: origin as stated holds and law 2 fails, so origin without AoT does not suffice. at_models.py does not encode law 2 at all | Law 2 (record-label form): derived from AoT + R5, no origin. Only a faithful-label reading needs origin. Delete "and law 2 across steps fail" from §9.23.5 | §9.22 L112 (row 2); §9.11 row 2 |
| C-04 | high | §9.23.6 basis (ii) | (ii) is not irredundant: law 6 follows from law 7, since H1′ says "No entry is changed" (§9.8 L36). The draft's own law7() counts an in-place field change as a removal (L74), so in its run 7 ✓ ⇒ 6 ✓ on every model. Also, (ii) does not give AoT (C-01). One more countermodel, conditional on idempotent acceptance being a step: a re-presented removal act tombstones its target later. It meets the draft's origin, 6, 7, 10a, P-loss and guard, and breaks only AoT (probe) | §9.8 L36; at_models L74; probe P2 | (ii) → {7, 10a, origin, guards}, plus a one-entry-per-input premise **if** AoT is to be a theorem. Without that premise, AoT stays an axiom in both bases | §9.22 L160, L168 |
| C-05 | high | §9.23.3 table, row M-erase, P-loss cell | ploss() checks only tombstoned consumptions (L51–53), so the erasure of a consumption reads ✓. In fact H shrinks: {a0} → ∅ (probe P1). M-erase is exactly §9.11 L77's case | probe: "M-erase: H before {'a0'} H after set() ploss() says True" | Make P-loss "H(ρ) ⊆ H(ρ′)". The M-erase cell becomes ✗. The 8-vs-7 conclusion is unaffected (pairwise) | §9.11 L77 |
| C-06 | high | at_models L57–62 (guard); row T4 | The single-use guard counts only uses that are not tombstoned. §9.13 v13: "every recorded use counts, whatever its value now", and a tombstone keeps every required field (L60). Under the encoded guard, "consume, tombstone, consume again" passes every condition (probe), so the encoded P-loss does no work. The encoded guard is not the decided one | §9.13 L45, L60; probe "reuse after tombstone: guard True AoT True origin True ploss True" | Count tombstoned uses. M-reuse still stands as T4's model | §9.13 L45 |
| C-07 | normal | §9.23.2 L10a | The home is mis-stated. §9.8 L37's H2 is about two orders, with τ non-decreasing along positions; "positions only grow" is not in it. τ is no field of D (§9.13 L110; C-15). The reading actually used is §9.22 row 10a's "stable prefix" | §9.8 L37; §9.13 L110; §9.22 L122 | Cite §9.22 L122 and §9.20.4 L96 as the home; report the H2 mismatch | §9.11 row 10a |
| C-08 | normal | §9.23.2 L7 | The draft's statement of law 7 omits H1′'s "No entry is changed" (§9.8 L36), which its code encodes (L74). This hides 7 ⇒ 6 | §9.8 L36 | Restore the clause | — |
| C-09 | normal | §9.23.2 T3; row T3 | The P-loss derivation is the book's own already ("P-loss follows …", §9.16 R5 L353; R6 L363), and the draft does not cite it. Listing P-loss in A_T (§9.22 L58) misstates its status | §9.16 L353, L363; §9.13 L334 | Cite it; report it as a mis-statement of status | §9.22 L58 |
| C-10 | normal | §9.23.2 T4; row T4; §9.23.6 "Open" | The guard set's extent: refusal of unauthorized removals (§9.13 L47, v9), owner and transfer checks (v10–v12), designation guards (v19–v20) and G8 come from outside F36. Law 18 (i) concerns held acts, which are not a kind of D (§9.16 L192), so it is NE, not "not examined". The citation guard equals P_S (§9.13 L63) | as cited | Restate the extent; mark law 18 (i) NE | §9.11 L96 |
| C-11 | normal | at_models L79–85 (law 8) | law8() lets any entry vanish whenever the input carries any act, recorded or not, naming the entry or not. That is weaker than "without a recorded act" | code | Require a recorded act naming the entry | — |
| C-12 | normal | §9.23.2 T1 | Two things are left unresolved. O1's idempotent acceptance (ρ′ = ρ, §9.10 L109) against "every accepted input appends one entry"; and whether a tombstone can come in a step after its removal act (§9.13 L62 is silent). T1 also folds D's tombstone clause into AoT's condition (aot() L33), while note (i) says that clause sits outside AoT | §9.10 L109; §9.13 L62 | State whether a duplicate is a refusal; fix the reading of the tombstone step; keep D's clause outside AoT, or say it is inside | — |
| C-13 | normal | §9.23.3 header | The models check neither membership of D nor Req/EF (L9: "not computed"). M-renumber also breaks origin, so it is pairwise only | code L9; run | Say "pairwise" where it applies; state the limit | — |
| C-14 | normal (self) | my step-1 §0 item 5 | My short sha for at_indep.py ("c4382f17…71db0") has the wrong suffix. The full hash in my file list is correct (c4382f17…cde688d542, i.e. ending …7ca) | STEP1-ANSWER-C L13 vs L113 | Use the full hash | — |

## Verdicts

| Row | Draft | Verdict |
|---|---|---|
| T2 origin, independent (M-forge) | independent | **VALIDATED**, under either form of origin |
| T4 guard set, independent | independent (one guard) | **VALIDATED** as a set; the guard encoding needs correcting (C-06) |
| T1 AoT, "independent only through granularity; otherwise derived" | derived given G-kind | **INVALID** as stated (C-01). Independent: M-double, the evid variant, and the re-presented-removal probe (C-04) |
| L7, derived from AoT | derived | **VALIDATED** |
| L8, derived from law 7 (one way) | derived | **VALIDATED** (M-erase for 8 ⇏ 7) |
| L10a, derived from AoT, not from law 7 | derived | **VALIDATED** (M-renumber pairwise; my swap model) |
| L6, derived from AoT | derived | **VALIDATED**; also derived from law 7, which is omitted (C-04) |
| T3 P-loss, derived from AoT + D's tombstone clause | derived | **VALIDATED**; one model cell is wrong (C-05); the citation is missing (C-09) |
| Candidate 1 (8 with 7) | one way | **VALIDATED** |
| Candidate 2 (10a from 7 in Th1's form) | from AoT, not 7 | **VALIDATED** |
| Candidate 3 (4a entry half with law 2) | neither gives the other; both from origin | "Neither from the other": **VALIDATED**. "Law 2 from origin": **INVALID** (C-03); 4a's entry half from origin is valid |
| §9.23.6 bases | two bases, mutual dependence | **INVALID** as stated (C-01, C-04). Presents U3 as decided, which is the Principal's |

## Where my step 1 and the draft differ

- **AoT:** I am right (independent). The book leaves G undecided.
- **Law 2:** I am right (no origin needed), and the draft's own §9.23.4 (3) agrees.
- **Origin's scope:** the draft silently widened it. The book's form (acts only, §9.21 L12) is the member.
- **Basis (ii):** law 6 is redundant. I said so in step 1; the draft missed it.
- **Two-step tombstone:** my step-1 version broke the draft's stronger origin. The re-presented-removal variant does not (C-04, conditional on idempotent acceptance being a step).
- **Elsewhere** we agree.

## Limits

- I did not run `tmp/tools/inbound_citations.py`, because this brief does not list tmp/tools. The R3 lines above were gathered by reading, not by the tool.
- The owner, transfer and designation guards were not modelled. The probes are form only.

## Files opened (under W = docs/knowledgeos/knowlegeos_manual_theory_20261018/)

- Read whole: `06-theory/manuscript/review/AT-INDEPENDENCE-TURN/BRIEF-STEP2.md`; `…/RESEARCH-QUESTION.md`; `…/STEP1-ANSWER-C.md` (my own); `06-theory/manuscript/chapter_09/09.23-the-independence-of-a-t.md`; `…/AT-INDEPENDENCE-TURN/at_models.py`, through its scratch copy.
- Read in part: `chapter_09/09.21-…output-forms.md` (grep); `chapter_09/09.13-the-evaluator.md` (L330–338).
- Relied on from my step-1 reading, not reopened: §9.8, §9.10, §9.11, §9.13, §9.16, §9.18, §9.19, §9.20, §9.22.

## Files copied

`…/AT-INDEPENDENCE-TURN/at_models.py` → `<scratch>/t3-C/at_models_copy.py` (sha256 242c4f628bccf21f3c1869c0a993a66af27ba195abc5d74818f91736cc98a08f).

## Commands and searches run

1. `cp` of at_models.py to scratch, `sha256sum`, `cat -n`, `python3 -I at_models_copy.py`.
2. `grep -n -E "G-kind|G-act|G-coarse|batch|Question G|U3"` on 09.21.
3. `sed -n 330,338p` on 09.13.
4. Wrote `<scratch>/t3-C/probe_step2.py` (sha256 f78fc3d6cd691db178d0a16553a852bdd7a253d9b584d4d84c856b77839b6071) and ran `python3 -I probe_step2.py at_models_copy.py`. It loads the copy's definitions and checks: H under M-erase; reuse after a tombstone; a later tombstone on a re-presented removal; an act plus an evid entry.
5. `sha256sum probe_step2.py`.

No command was refused. No git command was run, and nothing in the repository was edited.

Scratch: /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/scratchpad/t3-C/
