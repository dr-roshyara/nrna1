# Part 4 worksheet (preparation only; no book edits yet)

*The Professor, 2026-12-04, while the Part 2 verifier runs. Sites are read from INTEGRATION-REPORT §1. "Blocked" means the site is in a file Part 2 changed (THEORY-MAP, CONCEPT-REGISTER): it waits for the Part 2 verifier report and commit (the GE, 15:10Z).*

| Item | Source readers | Sites | Files | Blocked until Part 2 commits |
|---|---|---|---|---|
| I-01 | H (F-H1) | §8.188 C1 L35; spreads to §8.188 L29, §8.189 L51 and L54, index L204, map L363, change-log L318, C3-TERMS T09 col 4 | 08.00 index; 08.99; C3-TERMS (review record); THEORY-MAP; §8.188–§8.194 sections | yes (map) |
| I-02 | D F4, D2-06, H F-H4 | §8.192 L60, L62; §8.193 L46 | §8.188–§8.194 sections | no |
| I-03 | D F5, G-04 | §8.192 L1; map L366; summary L405 | 08.SUMMARY; THEORY-MAP; §8.188–§8.194 sections | yes (map) |
| I-04 | D F3, D2-04 | map L368; §8.194 L1 title | THEORY-MAP; §8.188–§8.194 sections | yes (map) |
| I-05 | D F7 | summary L405 | 08.SUMMARY | no |
| I-06 | D F8 | summary L404 [Int]; L407 [Ded, restated] | 08.SUMMARY | no |
| I-07 | D F9 | map L362; summary L402 | 08.SUMMARY; THEORY-MAP | yes (map) |
| I-08 | D F6 | §8.188 (as D locates it) | §8.188–§8.194 sections | no |
| I-09 | D F10, D2-08 | TODO8 L22, T8-12 | chapter_08/TODO | no |
| I-10 | D F11 | §8.193 C1 | §8.188–§8.194 sections | no |
| I-11 | D F12 | §8.188, S0687 | §8.188–§8.194 sections | no |
| I-12 | D F13 | §8.194, S0723 | §8.188–§8.194 sections | no |
| I-13 | D F1, D2-10 (Ch. 9: B-17, C-17) | e.g. §8.192 L60 "36.7% … measured; WINDOW-NOTES"; §8.194 L5 commit hash; §8.189 L61 "C43" | §8.188–§8.194 sections | no |
| I-14 | D F2 | §8.189 (the textbook author); §8.192 and map L366 (the translation philosopher) | THEORY-MAP; §8.188–§8.194 sections | yes (map) |
| I-15 | D F17 | change-log L318, L323 | 08.99 | no |
| I-16 | D2-02 | §8.190 L12; map L364 | THEORY-MAP; §8.188–§8.194 sections | yes (map) |
| I-17 | D2-03 | §8.190 | §8.188–§8.194 sections | no |
| I-18 | D2-05, H F-H7 | §8.190 L1; summary L404; map L364 | 08.SUMMARY; THEORY-MAP; §8.188–§8.194 sections | yes (map) |
| I-19 | D2-07 | §8.188 L60; §8.189 L27; §8.190 L50; index L205 | 08.00 index; §8.188–§8.194 sections | no |
| I-20 | D2-09 | E9/E10 lines | E9/E10 lines (to locate) | no |
| I-21 | D2-11, D2-12 | records | records / inventories | no |
| I-22 | D2-16, G-03, G-02 (G-05 noted) | §8.188 .1 item 4; §8.188 L12; map L366 "a percentage"; §8.190 L11 "in direction" | THEORY-MAP; §8.188–§8.194 sections | yes (map) |
| I-23 | H F-H2 | §8.192 C3 header (24 claim-level citers) | §8.188–§8.194 sections | no |
| I-24 | H F-H3 | §8.191 L1; map L365 | THEORY-MAP; §8.188–§8.194 sections | yes (map) |
| I-25 | H F-H5 | §8.193/§8.194, minimum substrate | §8.188–§8.194 sections | no |
| I-26 | H F-H6 | §8.192 L63, Rule 5 "Superseded ≠ False" | §8.188–§8.194 sections | no |
| I-27 | H F-H8 | §8.173 L28 | §8.173 | no |
| I-28 | D2 coverage | C194, S0691 inventory [I]12 | records / inventories | no |
| I-29 | D2 coverage | S0688 item 7 | to locate | no |
| I-30 | D2 coverage | C197 inventory [I]13 | records / inventories | no |
| I-31 | D2 coverage | C197 inventory L122, table "Partition of D*" | records / inventories | no |
| I-32 | D2 coverage | C198 inventory [I]15 | records / inventories | no |

**Also in Part 4 (proposal §11):** map L552; 02.08 L261–L262; 05.04 L4, L66, L91, L94, L97; register L83–L84 (blocked: register); 08.SUMMARY rows 14 and 15; WINDOW-NOTES annotations C194–C200; Q4 for CON-0082 and CON-0083 [Int] (register: blocked); routed from Part 2: E-12 at §8.191 L39, L42, L46.

**Order once Part 2 is committed:** VERIFY-FIRST each item against the copy and its home → edits (sections, index, 08.99, summary, TODO first; map and register after the Part 2 commit) → R3 → checks → STAGE2-PART-4.md → the GE.

# Part 4 VERIFY-FIRST log (read-only, against the copy; the GE's go 2026-12-04 for read-only checks)

## I-17 (VERIFY-FIRST; D2-03): ⪯_det
- Copy §8.190 L43 premise (1): K = (D, Det), Det ⊆ D × V, D a finite set of recognised dimensions; premise (3): "K ⪯_det K′ iff Det ⊆ Det′, a partial order".
- Check: take K = (D, Det), K′ = (D′, Det) with D ≠ D′ and Det ⊆ D ∩ D′ × V. Then Det ⊆ Det both ways, so K ⪯_det K′ and K′ ⪯_det K with K ≠ K′: not antisymmetric on states. ⪯_det is a preorder on states; a partial order on the Det-sets (⊆), and on states only where D is fixed by Det. **CONFIRMED.** Steps (a)–(c) use only ⊆ on Det-sets and are unaffected (as D2 states).
- Restating "partial order" on states: §8.190 L43 (home); 08.00 L205; §8.194 L53; map L364 ("one a preorder", blocked: map). No restatement: §8.193 L32, L67 (preorder by dimensions only); §8.190 L1 title ("two orders").
- Proposed (D2): "a partial order on the Det-sets, and on states only if D is fixed by Det; otherwise two preorders".

## I-01 (high; T01): re-read in the copy
- Sites present as listed: §8.188 L29, L35 ("A normative reference changed by a new act is *not* CON-0156's case"); §8.189 L51, L54; index L204; map L363 (blocked: map); 08.99 L318 (history: new row, no edit). Register CON-0156 (VALIDATED): "a later act that changes the world supersedes the question … Premises: s fixed; no act retroactive". **CONFIRMED** (as proposal §2). Target wording: TRACEABILITY T01 resolved_when.

## Site checks against the copy (every other item)
| Item | Result |
|---|---|
| I-02 | present: §8.192 L60, L62; §8.193 L46 cite "Kernel preserves; regimes reason" (§8.143 C1) without its divergences |
| I-03 | present: §8.192 L1 "in direction with E10's licence (§2.8.8)" without E10's status (map L366 blocked; summary L405) |
| I-04 | present: §8.194 L1 "K_t ≠ Ω … [Ded]" without "under the stated reading"; L48 carries it (map L368 blocked) |
| I-05 | present: 08.SUMMARY L405 "agreed" |
| I-06 | present: 08.SUMMARY L404, L407 (labels to compare line by line with the homes at edit time) |
| I-07 | present: 08.SUMMARY L402 has no "sound extraction assumed" (D F9; map L362 blocked) |
| I-08 | §8.188 L1, L29, L31 carry "(CON-0080, provisional)"; D F6's exact site still to locate before editing |
| I-09 | present: TODO8 L22 T8-12 |
| I-10 | present: §8.193 L1, L9, L19 "the Lord" without §8.10 C2's homonym note |
| I-11 | §8.188 L21 quotes L211 "#2 and #3 will be much more important…"; source hedges ("might … operationally", "I suspect") to check in S0687 at edit time |
| I-12 | §8.194: no "metaphor" (the omission itself); S0723 L985 to read at edit time |
| I-13 | present: §8.192 L60 "36.7% …"; §8.194 L5 commit hash and paths; §8.189 L61 "as narrowed at C43"; §8.192 L40 "(the GE's check, 2026-12-03)" |
| I-14 | present: §8.189 L57 "Pritchard's textbook" (subject use); §8.192 "the Quine synthesis" is the source's own title (eponymous? decide at edit time against A7) |
| I-15 | present: 08.99 L318, L323 (field counts to count at edit time) |
| I-16 | present: §8.190 L12 "the two are not comparable" (unconditional) |
| I-17 | **VERIFY-FIRST: CONFIRMED** (see above) |
| I-18 | §8.190 L1 (title), summary L404, map L364 (blocked): premise of reading (a), to compare with C3 at edit time |
| I-19 | present: §8.188 L60 "not yet read in order"; §8.189 L27 "CON-0098, not yet reviewed"; §8.190 L50 and index L205 "not yet assessed" (staleness to check against later windows) |
| I-20 | present: §8.188 L12, L52, L53 "only found by search" (L52/L53 quote CON-0083; L12 the book's reading unmarked) |
| I-22 | present: §8.188 L12 (.1 item 4: drops "in direction" and which set is meant, D2-16); §8.190 L11 (G-05, settlement text); map L366 (blocked) |
| I-23 | present: §8.192 L1 "examined and absent input to T9-15"; L21 "searched for and absent" (header C3 to read at edit time) |
| I-24 | present: §8.191 L1 "a divergence" without "within D" (map L365 blocked) |
| I-25 | **site differs from the integration's "§8.193/§8.194"**: H F-H5 gives §8.189 L38, L46, L65; the copy also has it at §8.189 L1, L12; index L204; map L363 (blocked). Present as H states |
| I-26 | present: §8.192 L63 Rule 5 "Superseded ≠ False" without CON-0156 |
| I-27 | present: §8.173 L28 "is CON-0156's case (§8.170 C1)" without "within its premises" (H F-H8) |
| I-28–I-32 | TODO rows only (proposal §6.1); no claim edits |
