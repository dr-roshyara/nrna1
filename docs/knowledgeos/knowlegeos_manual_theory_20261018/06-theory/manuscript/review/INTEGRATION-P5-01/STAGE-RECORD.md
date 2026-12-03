# P5 integration unit 01: stage record

*2026-12-03. The P5 writer (a fork of the Professor's session), under `BRIEF.md` (`bcbf69416`). No corpus source opened; nothing in the book edited (chapters, indexes, THEORY-MAP, register, outline unchanged).*

## 1. Produced

| File | Content |
|---|---|
| `SECTION-MAP.tsv` | 175 rows, §8.12–§8.187 (§8.99 does not exist). Basis: the section's 08.00 index row (first 150 characters after the window line), read with its claim phrases |
| `PRIMITIVES.tsv` | 13 rows: the 11 named candidates of BOOK-OUTLINE §1 and the two of its "candidates added by the corpus" row (Visibility, Standing). Statuses copied from the register by script |
| `PART-II.md` | one short subsection per primitive, every statement cited; missing items listed, not written |

**Counts per Part** (a section may map to more than one): I 8 · II 54 · III 32 · IV 59 · V 45 · VI 9 · App. A 10 · App. B 1.

**Primitive states:** holds 1 (Relationships); provisional 10 (Knowledge object and identity, Lifecycle, Authority, Evidence, Policy, History, Visibility, Standing, Trust, Requirement / contract); missing 2 (Application, Conflict over claims); mostly refuted 0. Independence: no row has a tested model; three name one separation shown by a claim (Lifecycle and Standing by §8.88 C1; Authority by §8.33 C2, §8.31 C1; Relationships by CON-0064), the rest "not tested".

## 2. Acceptance checks

Before (RED):
```
FAIL SECTION-MAP.tsv: missing
FAIL PRIMITIVES.tsv: missing
p5_integration_check: 2 failure(s)
```
After (GREEN): `p5_integration_check: 0 failure(s)` (exit 0). The checker's own tests: 19, OK. The checker and its tests were not modified.

## 3. Deviations and judgements

- **D-1 (map basis):** the basis column quotes the index row's opening, not each claim header; the claim headers were not grepped section by section (the index rows carry the claims' phrases). The reviewer should judge fit on the headers where a row is ambiguous.
- **D-2 (Authority's state):** BOOK-OUTLINE §1 marks Authority ✓ "(CON-0016, scoped)"; the register holds CON-0016 PROVISIONAL. Under "no upgrade" the row is **provisional**, though VALIDATED concepts (CON-0019, CON-0191) are listed. The outline mark looks stale; a proposal, not an edit: reconcile BOOK-OUTLINE §1's Authority mark at the next consolidation of Ch. 1.
- **D-3 (missing rows with related concepts):** Application and Conflict over claims are "—" in the outline; they are kept **missing** with `concept_ids` none, and related concepts (CON-0193, CON-0194; CON-0115, CON-0237) named in notes only, so that listing them does not raise the state.
- **D-4 (provisional rows with VALIDATED concepts):** Lifecycle (CON-0107), Evidence (CON-0068, CON-0271), Policy (CON-0063, CON-0117), History (CON-0177) list VALIDATED concepts but stay provisional, as the outline marks them; these concepts are rules about the primitive or records of the estate, not the primitive itself.
- **D-5 (Standing):** CON-0150 placed under Standing as content assessment vs provenance binding; A's one-reviewer VALIDATED verdict at S0651–S0684 is not adopted (register PROVISIONAL).
- **D-6 (Policy's locations):** §2.0a (what counts as a rule) is not cited, because the checker resolves §N.M to numbered section files only; §2.1, §2.2, §2.8–§2.11 cited.

## 4. Not decided (for the reviewer and the Professor)

1. **Further candidates seen in §8.12–§8.187, not added as rows:** ownership and its three roles (§8.16, CON-0230); role read from the record (§8.24); absence and kinds of unknown (§8.40, §8.148, CON-0212). Each could be a primitive, a law or an input; adding a row would be a theory claim beyond this unit.
2. **Multi-part mappings:** 43 sections carry two parts; the primary-part order (first listed) is the writer's judgement.
3. **App. B:** only §8.96 (KnowledgeClaim as owner rejected) is mapped there; many sections record "what does not hold", which App. B gathers from every section anyway (TARGET-TOC).
4. **§8.178:** mapped V and A (the §8.178 topic pending with the Principal); not resolved here.

## 5. Proposals (not applied)

- BOOK-OUTLINE §1: Authority's ✓ against CON-0016 PROVISIONAL (D-2).
- TARGET-TOC Part III/IV/V "existing sections" columns could cite this map once settled.

## 6. Review

Blind review R-01–R-23 settled: `REVIEW-SETTLEMENT.md` (22 applied, R-17 rejected; final check 0 failures). PART-II.md, PRIMITIVES.tsv (16 index rows) and SECTION-MAP.tsv revised there; §1–§5 above describe the pre-review state.
