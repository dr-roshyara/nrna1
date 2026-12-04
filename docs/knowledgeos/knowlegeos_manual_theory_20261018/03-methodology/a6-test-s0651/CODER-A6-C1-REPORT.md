# Coder A6 C1: report

## Starting context

- Coder C1, running on opus (Claude Opus 5.5), in a fresh subagent context. The spawning agent gave me the lane root, the commission path, and the two files I could write. Before this task I had seen no earlier codes, sheets or reconciliations.
- My context also held the harness's standing instructions: the repository CLAUDE.md files and the user's global CLAUDE.md. None of these held S0651 codes or A6 material.
- I applied A6 as if it were in force, as §2 of the commission asks.

## Files opened, and searches run

All paths are relative to the lane root. All access was read-only, through Read and Bash (`cat`, `grep`, `sed -n`).

1. `03-methodology/a6-test-s0651/COMMISSION-A6.md`: read in full.
2. `03-methodology/a6-test-s0651/ITEMS-A6.tsv`: read in full (`cat`).
3. `03-methodology/a6-test-s0651/CODING-SHEET-TEMPLATE-A6.tsv`: read in full (`cat`).
4. `grep -n "Severity:" 03-methodology/REVIEWER-INSTRUCTIONS.md`: this located L181. I then read L181–195 (`sed -n`). That covers the Severity bullet and its sub-bullets, and it ran a few lines past them, into the next bullets ("The Professor may keep reading…", "Running measure…", "Never:"). I did not use those lines.
5. `grep -n "Codes for findings\|^## 10\|^## 6" 03-methodology/RULEBOOK-v1.7.md`: this located the §6 and §10 headings and the "Codes for findings" bullet (L233). I then read L233–244 (`sed -n`). That range also printed the other "Codes for findings" bullets (class, reconstruction-miss class, consequence, responsibility, aspects, detected by), the X-4/X-5 line, and the start of the closing-checklist and records bullets. They printed only because I read the whole block. I used only the `location` and `severity` bullets.
6. I did not open §6.5 (F4). No item raises a missing premise, so I did not need its rule.
7. I wrote `CODING-A6-C1.tsv` with a short local Python script (stdin heredoc). It checked that every row has four tab-separated fields: 11 lines, including the header.

I opened nothing in §4. I used no git history and no web, and I sent nothing to any outside service.

## Items I found hard, and why

- **22 and 136 (severity):** both are ".6" entries with the same Settlement ("T4-07 rewritten (deviation 5)"). In each, the claim already carries the correct content: in 22, C4 [Ded]; in 136, the challenge at L79. Sub-bullet 3 (the tail rule) points to normal. Sub-bullet 1 could point to high, because each entry states a refutation or verdict that is stronger than, or different from, what is shown. I could not tell from the item what T4-07 is, or whether rewriting it changed any claim's verdict. I chose normal for both, for consistency, and I gave the reason for high in each row.
- **105 (location and severity):** the defects stand in the reconstruction (§8.182.2) and in a plain-language item (.1 item 3). The Settlement also edited "§8.181 C1", which the evidence does not cite. I coded the location from the evidence: reconstruction or coverage. For severity, (b), a dropped hedge, and (c), a restatement at odds with C1, could be read as high: an unsupported generalisation or a contradiction. I chose normal under sub-bullet 3 and the restatement example in sub-bullet 2, because C1 is quoted as carrying the right qualification.
- **46 and 69 (severity):** both are reconstruction omissions. I chose high under the material-omission exception in sub-bullet 3. In 46, the omitted tension weakens the evidence for D-11, and the Settlement records "D-21 weakens D-11". In 69, the omitted item is a cross-source contradiction on the definition of equivalence, which the inventory lists. Normal also fits each one, because the settlements only recorded tensions. I gave that reason too.
- **136 (location):** the defect stood in the .6 entry and in the filename/title, which is a restatement. I coded tail. The Boundary codes a defect in a .6 copy as tail, and the .6 entry is the site the finding names first.

## Commission parts I could not follow

- None materially. The only deviation is the one in items 4 and 5 of the file list above: my `sed -n` ranges printed lines next to the permitted bullets. I did not use them for coding.
