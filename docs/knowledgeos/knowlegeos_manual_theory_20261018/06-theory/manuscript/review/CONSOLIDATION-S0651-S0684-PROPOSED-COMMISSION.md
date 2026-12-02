# Consolidation S0651–S0684: proposed commission (for the Principal's decision)

*2026-12-02. The Professor, under the Principal's decision "C193 Resumption and S0651–S0684 Consolidation Preparation" §3: "After C193 has been fully settled, submit the proposed consolidation commission to the Principal. Do not start consolidation before the Principal authorises it." **This is a proposal. Nothing in it is started, frozen or dispatched.** Rulebook v1.5 §12 governs; where this differs from it or from the decision record, those win. Modelled on `CONSOLIDATION-S0622-S0647/SCOPE.md`; the structure is proposed, the design choices are the Principal's.*

## 1. Why it is due

`close_source.py --position`: "consolidation gate: 25 of 25 read in order since the last settled consolidation (S0647); DUE". Reading position S0684; S0685 refused and not to be read without a separate authorisation. Windows C186–C193 are all settled:

| Window | Sources | Section | Settled |
|---|---|---|---|
| C186 | S0651–S0653 | §8.180 | `6db4afb5c` |
| C187 | S0654–S0656 | §8.181 | `d1d6c6186` |
| C188 | S0659 | §8.182 | `b86e6e46c` |
| C189 | S0662–S0663 | §8.183 | `f288d4d53` |
| C190 | S0666, S0669–S0672 | §8.184 | `54a8a74d8` |
| C191 | S0673–S0677 | §8.185 | `735450b91` |
| C192 | S0678–S0680, S0682 | §8.186 | `b8e49b7d5` |
| C193 | S0683 (a copy, counted once), S0684 | §8.187 | `1d47e11ff` (fresh reviewer W2) |

Not read, unopened: S0657, S0658, S0660, S0661, S0664, S0665, S0667, S0668 (`EXCLUDED-CORPUS.tsv`); S0681 (on neither list; status open with the Principal).

## 2. Proposed scope

### 2.1 Sections
- **Rotation (proposed, by the BOOK-OUTLINE rotation order):** **Ch. 6 and Ch. 8 §8.00–§8.30**, the fourth cycle (last reviewed in full at S0478–S0502; the previous consolidation rotated Ch. 4 and Ch. 5). *For the Principal to confirm.*
- **Written in this span:** `chapter_08/08.180-…` to `chapter_08/08.187-…`, in full; their index rows (`08.00-index.md` L195–202); the change-log rows naming them (`08.99-change-log.md` L298–305); THEORY-MAP window lines C186–C193 (L354–361) and the counts line.
- **Passages changed by the span's settlements outside §8.180–§8.187:** R3 edits only fell inside the span's sections (C190's settlement rewrote §8.186 C1; C192's carry and settlement touched §8.187); to be confirmed by a search before the freeze.
- **Items carried:** `review/CARRY-TO-S0651-ONWARD.md` items 1–13, each stated in the commission that owns it, as at S0622–S0647.
- **Chapter summaries** (K3): `08.SUMMARY.md` (a block for this span, to be written before the freeze) and `06.SUMMARY.md` with the rotation.
- **SEQ order** of the rotated chapters and §8.180–§8.187.

### 2.2 Concepts
- Homed in Ch. 6 and §8.00–§8.30 (by `book_location` in the frozen register): a verdict each, second and independent for the VALIDATED; INVALID checked as restated.
- Homed in §8.180–§8.187: none ("no new concept" in every window). Concepts cited there (CON-0012, CON-0080, CON-0081, CON-0141, CON-0156 among them) checked for correct use only.

### 2.3 Coverage basis
The eight window folders' step-1 inventories: `STEP1-INVENTORY-W1.md` for C186–C192; **for C193, `STEP1-INVENTORY-W2.md` only** (W1's inventory belongs to the interrupted execution and is not evidence, by the Principal's decision).

### 2.4 Sources
S0651–S0684 in index order, allowed ones only (not the excluded files; not S0681). The never-open list unchanged. No reading past S0684.

### 2.5 Review design (proposed, as carry item 1)
Every part one full reader; §8.180–§8.187 each read by a second reader, blind to the first, on a different model; every reviewer applies the qualifier check Parts A and B; an integration review; X-2 rows of the span's settlements reviewed by the integration; then a settlement proposal for the Principal.

## 3. Matters for the Principal before the commission can run

**Blocking (the commission cannot be fixed without them):**
1. Authorisation to open the consolidation, and the rotation (Ch. 6 and §8.00–§8.30, or another choice).
2. The review design (§2.5): the second blind reader on a different model, and the budget.

**Not blocking (carried as open; the consolidation records evidence and decides none of them):**
- the topic of §8.178 (reached directly at §8.186 C3; as input at §8.186 C1, C4 and §8.187 C4);
- the warrant fork (§8.106 C2; T9-20), reached as input at §8.185, §8.186, §8.187;
- the fork on S0393's removal (§8.175 C2), not reached in this span;
- THEORY-MAP L268, not reached;
- T8-09 (a), T9-04, T10-11 (touched), and T5-08, T9-15, F13a (touched or input at §8.187);
- S0681's status (on neither list). It does not block: the span's sources are fixed without it. Should the Principal rule it allowed, it would be an unread source of this span and would need its own authorisation.

## 4. Not proposed

No change to Rulebook v1.5 or the reading method; no v1.6; no widening of scope; no reading past S0684.
