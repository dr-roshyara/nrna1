# Theory turn 3: the independence of A_T — the research question and its disproof conditions

*Written 2026-11-28 by the Professor, under the commission `03-methodology/COMMISSION-AT-INDEPENDENCE-THEORY-TURN-PROPOSED-20261128.md`, issued by the Principal as option (a).*
- *Dispatched by the Principal, 2026-11-28: "Theory turn 3 (independence of A_T), as written in 03-methodology/COMMISSION-AT-INDEPENDENCE-THEORY-TURN-PROPOSED-20261128.md: commit the research question first; for each member of A_T and each step law held in A_T, give an independence model or a derivation, or mark it open with what was tried, including the three candidate dependences of §9.22 L168; at most 8 sources by logged search; three blind-first reviewers (two kos-lane-reviewer on different models, one kos-theory-reviewer; none on an outside service); nothing is removed from A_T, and any derived member is reported for my decision; origin stays a premise. Run it alongside reading: before each window record 'independent of turn 3' or 'waits on turn 3'. Report when it settles."*
- *Working instructions in force: `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md` (W10 for reading alongside). Rulebook v1.4 §12b: the research question and its disproof conditions first.*

*Process disclosure.* Before writing this file the Professor read the commission and these anchors: §9.22 L58 (A_T), L69 (P-axiom's test), L112–150 (the laws marked against Req), L151, L158–168; §9.1 L86–100 (C6, the kernel type: the deleting record and the forge); §9.11 L77–82 (P-loss); §9.11.3 L36–70 (the laws). **No model has been written or run, and no section has been drafted.** This file is committed before either. **Sources:** none from the corpus is planned (a book-only turn, as turns 1 and 2). If one is needed, it is found by logged search (at most 8), read whole as `topic-full`, and this file is amended first.

## 1. The question

> **For each member of A_T, and for each step law held in A_T: is there an independence model — a system meeting Req (per state) and every other member, but not this one? Where there is none, from which members does it follow, and by what derivation?**

**The members, as the book states them (to be checked at the turn's first step; a member found mis-stated is reported, not silently repaired):**
1. **append-or-tombstone**, the transition map (§9.20.4, Th1 step 7);
2. **origin** (§9.1 L96; a premise, not decided);
3. **P-loss**: a loss entry keeps the identities of the acts the removed entries consumed (§9.11 L77);
4. **the guard set**, as decided per law (F36);
and **the step laws held in A_T** (Req per state, decided 2026-11-27; §9.22 L18, L160): **law 7** (H1′), **law 8** (I-1(GKC)), **law 10a** (positions only grow), and **law 6's edit ban**; with **law 4a** (the recorder never grants; C on origin) and **law 2 across steps** (C on the origin premise) where the named candidates need them.

**The three named candidate dependences** (§9.22 L168), each to get an outcome: **law 8 with law 7**; **law 10a from law 7, in Th1's form**; **law 4a's entry half with law 2**.

## 2. Deliverable

- **A table, one row per member:** the member; its outcome — **independent** (with its model), **derived** (with its derivation and premises), or **open** (with what was tried); its home in the book; its label (Ded for a derivation, *model* for a constructed counterexample, Int where a law's wording must be read).
- Each independence model stated precisely enough to check, as a small state space with its transitions; encoded and run with `tmp/tools/ce_model.py` (or a small checker in the turn folder) where it can be, with the output cited.

## 3. Disproof conditions

- **An independence claim is refuted by** a derivation of the member from the other members within P (with Req per state).
- **A dependence claim is refuted by** an independence model: a system meeting Req per state and every other member, and not this one.
- **A model is refuted by** a step of it that breaks a member it claims to meet, or a Req item it claims to meet; or by a mis-statement of the member it claims to break.
- **"Open" is honest only if** what was tried is stated (which models, which derivation attempts) and why each failed.

## 4. Limits (binding)

- **Nothing is removed from A_T by this turn.** A member shown derived is reported with its consequence **for the Principal's decision** (the precedent of 2026-11-27, Req's call identity).
- **Origin stays a premise.** The turn may show what follows if origin is dropped, but does not decide it.
- No new primitive and no change to Req; P-field's test (D-05) is not run here.
- **Reading continues** under W10: before each window the Professor records "independent of turn 3" or "waits on turn 3" (a window waits only if its draft would rely on A_T's membership).

## 5. Done when

Every member has an outcome; the three reviewers' findings are settled; §9 carries the result (a new section §9.23 and R3 notes on §9.22, §9.1, §9.11, RESEARCH-PURPOSE L46 and TODO T9-03).
